<?php

namespace App\Filament\Resources\Tickets\RelationManagers;

use App\Filament\Resources\Tasks\Tables\TasksTable;
use App\Filament\Resources\Tasks\TaskResource;
use App\Models\Task;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class TasksRelationManager extends RelationManager
{
    protected static string $relationship = 'tasks';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('task_number')
                    ->default(fn () => 'TSK-' . now()->format('Ymd') . '-' . strtoupper(Str::random(2)))
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->readOnly(),

                Select::make('department_id')
                    ->label('Department')
                    ->relationship('department', 'name', fn ($query) => $query->where('is_active', true))
                    ->searchable()
                    ->preload()
                    ->required(),

                Select::make('priority_id')
                    ->relationship('priority', 'name')
                    ->required(),

                Select::make('status')
                    ->options([
                        'in_progress' => 'In Progress',
                        'pending_cs_review' => 'Pending CS Review',
                        'closed' => 'Closed',
                    ])
                    ->default('in_progress')
                    ->required(),

                DatePicker::make('due_date')
                    ->label('Due Date (SLA)')
                    ->default(function () {
                        $slaDays = $this->getOwnerRecord()->departmentCategory?->task_sla_days ?? 3;

                        return now()->addWeekdays($slaDays)->toDateString();
                    }),

                Select::make('assigned_to')
                    ->relationship('assignee', 'name')
                    ->searchable()
                    ->preload(),

                TextInput::make('subject')
                    ->required()
                    ->columnSpanFull(),

                Textarea::make('description')
                    ->rows(3)
                    ->columnSpanFull(),

                FileUpload::make('attachments')
                    ->multiple()
                    ->disk('public')
                    ->directory('tasks-attachments')
                    ->downloadable()
                    ->openable()
                    ->columnSpanFull(),

                Hidden::make('user_id')
                    ->default(fn () => auth()->id()),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('subject')
            ->columns([
                TextColumn::make('task_number')
                    ->searchable()
                    ->copyable(),

                TextColumn::make('department.name')
                    ->label('Current Dept')
                    ->badge(),

                TextColumn::make('subject')
                    ->limit(30)
                    ->tooltip(fn (Task $record) => $record->subject),

                TextColumn::make('status')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'in_progress' => 'In Progress',
                        'pending_cs_review' => 'Pending CS Review',
                        'closed' => 'Closed',
                        default => $state,
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'in_progress' => 'warning',
                        'pending_cs_review' => 'info',
                        'closed' => 'success',
                        default => 'gray',
                    }),

                TextColumn::make('replies_count')
                    ->counts('replies')
                    ->label('Replies')
                    ->badge()
                    ->color('gray'),

                TextColumn::make('due_date')
                    ->date('d M Y')
                    ->color(fn (Task $record) => $record->due_date && $record->due_date->isPast() && $record->status !== 'closed' ? 'danger' : 'gray')
                    ->sortable(),
            ])
            ->headerActions([
                CreateAction::make(),
            ])
            ->recordActions([
                Action::make('replies')
                    ->label('Replies')
                    ->icon('heroicon-o-chat-bubble-left-right')
                    ->color('gray')
                    ->modalHeading(fn (Task $record) => "Task Timeline — {$record->task_number}")
                    ->modalSubmitAction(false)
                    ->modalContent(fn (Task $record) => view('filament.tasks.replies-timeline', [
                        'replies' => $record->replies()
                            ->with(['user', 'fromDepartment', 'nextDepartment'])
                            ->latest()
                            ->get(),
                    ])),

                TasksTable::reviewAction(),

                Action::make('open_full')
                    ->label('Open Task')
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->url(fn (Task $record) => TaskResource::getUrl('view', ['record' => $record])),

                EditAction::make(),
                DeleteAction::make(),
            ])
            ->defaultSort('created_at', 'desc');
    }
}