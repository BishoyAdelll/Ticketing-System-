<?php

namespace App\Filament\Resources\Tasks\Tables;

use App\Filament\Resources\Tickets\TicketResource;
use App\Models\Department;
use App\Models\Task;
use App\Models\TaskReply;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class TasksTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with(['ticket', 'department', 'priority', 'assignee']))
            ->columns([
                TextColumn::make('task_number')
                    ->searchable()
                    ->sortable()
                    ->copyable(),

                TextColumn::make('ticket.ticket_number')
                    ->label('Ticket')
                    ->searchable()
                    ->color('primary')
                    ->url(fn (Task $record) => $record->ticket_id
                        ? TicketResource::getUrl('view', ['record' => $record->ticket_id])
                        : null),

                TextColumn::make('ticket.client_name')
                    ->label('Client')
                    ->searchable()
                    ->toggleable(),

                TextColumn::make('department.name')
                    ->label('Department')
                    ->badge()
                    ->sortable(),

                TextColumn::make('subject')
                    ->limit(30)
                    ->tooltip(fn (Task $record) => $record->subject)
                    ->searchable(),

                TextColumn::make('priority.name')
                    ->badge()
                    ->color(fn (?string $state): string => match ($state) {
                        'Urgent' => 'danger',
                        'High' => 'warning',
                        'Normal' => 'info',
                        default => 'gray',
                    }),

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
                    ->label('Due Date')
                    ->date('d M Y')
                    ->color(fn (Task $record) => $record->due_date && $record->due_date->isPast() && $record->status !== 'closed' ? 'danger' : 'gray')
                    ->sortable(),

                TextColumn::make('assignee.name')
                    ->label('Assigned To')
                    ->placeholder('-')
                    ->toggleable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'in_progress' => 'In Progress',
                        'pending_cs_review' => 'Pending CS Review',
                        'closed' => 'Closed',
                    ]),

                SelectFilter::make('department_id')
                    ->label('Department')
                    ->relationship('department', 'name'),

                SelectFilter::make('priority_id')
                    ->label('Priority')
                    ->relationship('priority', 'name'),

                Filter::make('overdue')
                    ->label('Overdue Only')
                    ->query(fn (Builder $query) => $query
                        ->where('status', '!=', 'closed')
                        ->whereDate('due_date', '<', today())),
            ])
            ->recordActions([
                ViewAction::make(),
                static::reviewAction(),
                EditAction::make(),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function reviewAction(): Action
    {
        return Action::make('review')
            ->label('CS Decision')
            ->icon('heroicon-o-check-badge')
            ->color('info')
            ->visible(fn (Task $record) => $record->status !== 'closed')
            ->schema([
                Radio::make('decision')
                    ->label('Action')
                    ->options([
                        'close' => 'Close Task (Reply is sufficient)',
                        'transfer' => 'Transfer to Next Department',
                        'return' => 'Return to Same Department',
                    ])
                    ->default('close')
                    ->live()
                    ->required(),

                Select::make('next_department_id')
                    ->label('Next Department')
                    ->options(fn (Task $record) => Department::where('is_active', true)
                        ->where('id', '!=', $record->department_id)
                        ->pluck('name', 'id'))
                    ->searchable()
                    ->visible(fn (Get $get) => $get('decision') === 'transfer')
                    ->required(fn (Get $get) => $get('decision') === 'transfer'),

                Textarea::make('reply_notes')
                    ->label('CS Notes / Instructions')
                    ->rows(3)
                    ->required(),
            ])
            ->action(function (Task $record, array $data) {
                $oldDepartmentId = $record->department_id;
                $decision = $data['decision'];

                if ($decision === 'close') {
                    $newStatus = 'closed';
                    $nextDeptId = null;

                    $record->update([
                        'status' => $newStatus,
                        'closed_at' => now(),
                    ]);
                } elseif ($decision === 'transfer') {
                    $newStatus = 'in_progress';
                    $nextDeptId = (int) $data['next_department_id'];

                    $record->update([
                        'department_id' => $nextDeptId,
                        'status' => $newStatus,
                    ]);
                } else {
                    $newStatus = 'in_progress';
                    $nextDeptId = null;

                    $record->update([
                        'status' => $newStatus,
                    ]);
                }

                TaskReply::create([
                    'task_id' => $record->id,
                    'user_id' => auth()->id(),
                    'from_department_id' => $oldDepartmentId,
                    'next_department_id' => $nextDeptId,
                    'status' => $newStatus,
                    'reply_notes' => $data['reply_notes'],
                ]);

                // TODO (Email step): لو decision !== 'close' ابعت إيميل عبر TaskNotificationService

                Notification::make()
                    ->title(match ($decision) {
                        'close' => 'Task closed successfully',
                        'transfer' => 'Task transferred to next department',
                        default => 'Task returned to department',
                    })
                    ->success()
                    ->send();
            });
    }
}