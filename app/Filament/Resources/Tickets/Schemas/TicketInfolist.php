<?php

namespace App\Filament\Resources\Tickets\Schemas;

use App\Models\Ticket;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\HtmlString;

class TicketInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                // 1. بيانات التيكت والعميل (6 خانات = سطرين × 3 أعمدة)
                Section::make('Ticket & Client Information')
                    ->columns(3)
                    ->schema([
                        TextEntry::make('ticket_number')
                            ->label('Ticket Number')
                            ->copyable()
                            ->weight('bold'),

                        TextEntry::make('project_name')
                            ->label('Project Name'),

                        TextEntry::make('item_ids')
                            ->label('Unit ID')
                            ->copyable()
                            ->placeholder('-'),

                        TextEntry::make('client_name')
                            ->label('Client Name')
                            ->placeholder('-'),

                        TextEntry::make('client_code')
                            ->label('Client Code')
                            ->copyable()
                            ->placeholder('-'),

                        TextEntry::make('channel.name')
                            ->label('Channel')
                            ->badge()
                            ->color('info')
                            ->placeholder('-'),
                    ]),

                // 2. التصنيف والتوجيه والـ SLA
                Section::make('Classification & Routing')
                    ->columns(3)
                    ->schema([
                        TextEntry::make('communication_type')
                            ->label('Communication Type')
                            ->badge()
                            ->color(fn(?string $state): string => match ($state) {
                                'Inbound' => 'warning',
                                'Outbound' => 'info',
                                default => 'gray',
                            }),

                        TextEntry::make('type.name')
                            ->label('Type')
                            ->placeholder('-'),

                        TextEntry::make('department.name')
                            ->label('Department')
                            ->badge()
                            ->color('warning'),

                        TextEntry::make('departmentCategory.category.name')
                            ->label('Category')
                            ->placeholder('-'),

                        TextEntry::make('sub_category')
                            ->label('Sub Category')
                            ->badge()
                            ->visible(fn(Ticket $record): bool => !empty($record->sub_category)),

                        TextEntry::make('priority.name')
                            ->label('Priority')
                            ->badge()
                            ->color(fn(?string $state): string => match ($state) {
                                'Urgent' => 'danger',
                                'High' => 'warning',
                                'Normal' => 'info',
                                default => 'gray',
                            }),

                        TextEntry::make('status.name')
                            ->label('Status')
                            ->badge()
                            ->color(fn(?string $state): string => match ($state) {
                                'Open' => 'info',
                                'In-progress' => 'warning',
                                'Solved', 'Closed', 'Approved' => 'success',
                                'Cancelled', 'Wrong Entry' => 'danger',
                                default => 'gray',
                            }),

                        TextEntry::make('assignee.name')
                            ->label('Assigned To')
                            ->placeholder('Unassigned'),

                        TextEntry::make('follow_up_date')
                            ->label('Follow Up Date')
                            ->date('d M Y')
                            ->placeholder('-'),

                        TextEntry::make('sla_due_at')
                            ->label('SLA Due Date')
                            ->dateTime('d M Y H:i')
                            ->color(fn(Ticket $record): string => $record->sla_due_at && $record->sla_due_at->isPast() && !$record->closed_at ? 'danger' : 'gray')
                            ->placeholder('-'),

                        TextEntry::make('creator.name')
                            ->label('Created By')
                            ->placeholder('-'),

                        TextEntry::make('created_at')
                            ->label('Created At')
                            ->dateTime('d M Y H:i'),

                        TextEntry::make('closed_at')
                            ->label('Closed At')
                            ->dateTime('d M Y H:i')
                            ->visible(fn(Ticket $record): bool => filled($record->closed_at)),
                    ]),

                // 3. الملخص والمرفقات (بعرض الصفحة بالكامل)
                Section::make('Details & Attachments')
                    ->columnSpanFull()
                    ->schema([
                        TextEntry::make('summary')
                            ->label('Summary')
                            ->placeholder('No summary provided')
                            ->columnSpanFull(),
                        TextEntry::make('attachments')
                            ->label('Attachments')
                            ->state(function (Ticket $record): ?HtmlString {
                                $files = array_values(array_filter(Arr::wrap($record->attachments)));

                                if (empty($files)) {
                                    return null;
                                }

                                $links = collect($files)->map(function (string $path, int $index) use ($record): string {
                                    $url = e(route('tickets.attachments.show', ['ticket' => $record->id, 'index' => $index]));
                                    $name = e(basename($path));

                                    return "<a href=\"{$url}\" target=\"_blank\" class=\"inline-flex items-center gap-1 rounded-md bg-gray-100 dark:bg-gray-800 px-2.5 py-1 text-xs font-medium text-primary-600 dark:text-primary-400 hover:underline\">📎 {$name}</a>";
                                })->implode(' ');

                                return new HtmlString("<div class=\"flex flex-wrap gap-2\">{$links}</div>");
                            })
                            ->placeholder('No attachments')
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}