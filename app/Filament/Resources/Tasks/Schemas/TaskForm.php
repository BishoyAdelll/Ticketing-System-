<?php

namespace App\Filament\Resources\Tasks\Schemas;

use App\Models\Ticket;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class TaskForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Task Information')
                    ->columns(3)
                    ->schema([
                        TextInput::make('task_number')
                            ->default(fn () => 'TSK-' . now()->format('Ymd') . '-' . strtoupper(Str::random(2)))
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->readOnly(),

                        Select::make('ticket_id')
                            ->label('Ticket')
                            ->relationship('ticket', 'ticket_number')
                            ->searchable()
                            ->preload()
                            ->live()
                            ->afterStateUpdated(function ($state, Get $get, Set $set) {
                                if (! $state) {
                                    return;
                                }

                                $ticket = Ticket::with('departmentCategory')->find($state);
                                if (! $ticket) {
                                    return;
                                }

                                $slaDays = $ticket->departmentCategory?->task_sla_days ?? 3;
                                $set('due_date', now()->addWeekdays($slaDays)->toDateString());

                                if (! $get('department_id') && $ticket->department_id) {
                                    $set('department_id', $ticket->department_id);
                                }
                            })
                            ->required(),

                        Select::make('department_id')
                            ->label('Current Department')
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

                        Select::make('assigned_to')
                            ->label('Assigned To')
                            ->relationship('assignee', 'name')
                            ->searchable()
                            ->preload(),

                        DatePicker::make('due_date')
                            ->label('Due Date (SLA)')
                            ->default(fn () => now()->addWeekdays(3)->toDateString()),

                        Hidden::make('user_id')
                            ->default(fn () => auth()->id()),
                    ]),

                Section::make('Content & Attachments')
                    ->schema([
                        TextInput::make('subject')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),

                        Textarea::make('description')
                            ->rows(4)
                            ->columnSpanFull(),

                        FileUpload::make('attachments')
                            ->multiple()
                            ->disk('public')
                            ->directory('tasks-attachments')
                            ->downloadable()
                            ->openable()
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}