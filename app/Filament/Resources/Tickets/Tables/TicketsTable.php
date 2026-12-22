<?php

namespace App\Filament\Resources\Tickets\Tables;

use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class TicketsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('ticket_number')
                    ->searchable()
                    ->sortable()
                    ->copyable(),

                TextColumn::make('client_name')
                    ->searchable(),

                TextColumn::make('project_name')
                    ->searchable()
                    ->toggleable(),

                TextColumn::make('department.name')
                    ->badge()
                    ->sortable(),

                TextColumn::make('departmentCategory.category.name')
                    ->label('Category')
                    ->limit(25),

                TextColumn::make('priority.name')
                    ->badge()
                    ->color(fn (?string $state): string => match ($state) {
                        'Urgent' => 'danger',
                        'High' => 'warning',
                        'Normal' => 'info',
                        default => 'gray',
                    }),

                TextColumn::make('status.name')
                    ->badge()
                    ->color(fn (?string $state): string => match ($state) {
                        'Open' => 'info',
                        'In-progress' => 'warning',
                        'Solved', 'Closed', 'Approved' => 'success',
                        'Cancelled', 'Wrong Entry' => 'danger',
                        default => 'gray',
                    }),

                TextColumn::make('sla_due_at')
                    ->label('SLA Due')
                    ->dateTime('d M Y')
                    ->color(fn ($record) => $record->sla_due_at && $record->sla_due_at->isPast() && ! $record->closed_at ? 'danger' : 'gray')
                    ->sortable(),

                TextColumn::make('assignee.name')
                    ->label('Assigned To')
                    ->toggleable(),
            ])
            ->filters([
                SelectFilter::make('department_id')->relationship('department', 'name')->label('Department'),
                SelectFilter::make('status_id')->relationship('status', 'name')->label('Status'),
                SelectFilter::make('priority_id')->relationship('priority', 'name')->label('Priority'),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->defaultSort('created_at', 'desc');
    }
}