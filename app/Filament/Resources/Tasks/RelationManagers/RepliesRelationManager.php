<?php

namespace App\Filament\Resources\Tasks\RelationManagers;

use App\Models\TaskReply;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class RepliesRelationManager extends RelationManager
{
    protected static string $relationship = 'replies';

    protected static ?string $title = 'Replies & Transfers';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('from_department_id')
                    ->label('From Department')
                    ->relationship('fromDepartment', 'name')
                    ->default(fn () => $this->getOwnerRecord()->department_id)
                    ->searchable()
                    ->preload(),

                Select::make('next_department_id')
                    ->label('Next Department (optional)')
                    ->relationship('nextDepartment', 'name')
                    ->searchable()
                    ->preload(),

                Select::make('status')
                    ->options([
                        'in_progress' => 'In Progress',
                        'pending_cs_review' => 'Pending CS Review',
                        'closed' => 'Closed',
                    ])
                    ->default(fn () => $this->getOwnerRecord()->status),

                TextInput::make('replied_by_name')
                    ->label('External Name (if no user)')
                    ->maxLength(255),

                Textarea::make('reply_notes')
                    ->label('Reply / Notes')
                    ->rows(4)
                    ->required()
                    ->columnSpanFull(),

                FileUpload::make('attachments')
                    ->multiple()
                    ->disk('public')
                    ->directory('task-replies-attachments')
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
            ->recordTitleAttribute('reply_notes')
            ->columns([
                TextColumn::make('created_at')
                    ->label('Date')
                    ->dateTime('d M Y H:i')
                    ->sortable(),

                TextColumn::make('replied_by')
                    ->label('By')
                    ->state(fn (TaskReply $record): string => $record->user?->name
                        ? "{$record->user->name} (CS)"
                        : ($record->replied_by_name ?? 'External')),

                TextColumn::make('fromDepartment.name')
                    ->label('From')
                    ->badge()
                    ->color('gray')
                    ->placeholder('-'),

                TextColumn::make('nextDepartment.name')
                    ->label('Transferred To')
                    ->badge()
                    ->color('info')
                    ->placeholder('-'),

                TextColumn::make('status')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => $state ? ucfirst(str_replace('_', ' ', $state)) : '-')
                    ->color(fn (?string $state): string => match ($state) {
                        'in_progress' => 'warning',
                        'pending_cs_review' => 'info',
                        'closed' => 'success',
                        default => 'gray',
                    }),

                TextColumn::make('reply_notes')
                    ->label('Notes')
                    ->limit(45)
                    ->tooltip(fn (TaskReply $record) => $record->reply_notes),
            ])
            ->headerActions([
                CreateAction::make(),
            ])
            ->recordActions([
                ViewAction::make(),
                DeleteAction::make(),
            ])
            ->defaultSort('created_at', 'desc');
    }
}