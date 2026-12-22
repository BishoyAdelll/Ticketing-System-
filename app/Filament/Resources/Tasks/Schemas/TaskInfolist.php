<?php

namespace App\Filament\Resources\Tasks\Schemas;

use App\Filament\Resources\Tickets\TicketResource;
use App\Models\Task;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class TaskInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Ticket Context')
                    ->columns(4)
                    ->schema([
                        TextEntry::make('ticket.ticket_number')
                            ->label('Ticket Number')
                            ->weight('bold')
                            ->color('primary')
                            ->url(fn (Task $record) => $record->ticket_id
                                ? TicketResource::getUrl('view', ['record' => $record->ticket_id])
                                : null),

                        TextEntry::make('ticket.project_name')
                            ->label('Project')
                            ->placeholder('-'),

                        TextEntry::make('ticket.client_name')
                            ->label('Client')
                            ->placeholder('-'),

                        TextEntry::make('ticket.client_code')
                            ->label('Client Code')
                            ->placeholder('-'),
                    ]),

                Section::make('Task Details')
                    ->columns(3)
                    ->schema([
                        TextEntry::make('task_number')->copyable()->weight('bold'),
                        TextEntry::make('department.name')->label('Current Department')->badge(),
                        TextEntry::make('priority.name')
                            ->badge()
                            ->color(fn (?string $state): string => match ($state) {
                                'Urgent' => 'danger',
                                'High' => 'warning',
                                'Normal' => 'info',
                                default => 'gray',
                            }),

                        TextEntry::make('status')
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

                        TextEntry::make('due_date')
                            ->label('Due Date (SLA)')
                            ->date('d M Y')
                            ->color(fn (Task $record) => $record->due_date && $record->due_date->isPast() && $record->status !== 'closed' ? 'danger' : 'gray')
                            ->placeholder('-'),

                        TextEntry::make('assignee.name')->label('Assigned To')->placeholder('Unassigned'),
                        TextEntry::make('creator.name')->label('Created By')->placeholder('-'),
                        TextEntry::make('created_at')->label('Created At')->dateTime('d M Y H:i'),
                        TextEntry::make('closed_at')->label('Closed At')->dateTime('d M Y H:i')->placeholder('-'),

                        TextEntry::make('subject')->columnSpanFull()->weight('semibold'),
                        TextEntry::make('description')->placeholder('No description provided')->columnSpanFull(),
                    ]),
            ]);
    }
}