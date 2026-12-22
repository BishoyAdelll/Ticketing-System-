<?php

namespace App\Filament\Resources\Tasks\Pages;

use App\Filament\Resources\Tasks\TaskResource;
use App\Models\Task;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListTasks extends ListRecords
{
    protected static string $resource = TaskResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }

    public function getTabs(): array
    {
        return [
            'all' => Tab::make('All'),

            'pending_cs_review' => Tab::make('Pending CS Review')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', 'pending_cs_review'))
                ->badge(Task::where('status', 'pending_cs_review')->count())
                ->badgeColor('info'),

            'in_progress' => Tab::make('In Progress')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', 'in_progress'))
                ->badge(Task::where('status', 'in_progress')->count())
                ->badgeColor('warning'),

            'overdue' => Tab::make('Overdue')
                ->modifyQueryUsing(fn (Builder $query) => $query
                    ->where('status', '!=', 'closed')
                    ->whereDate('due_date', '<', today()))
                ->badge(Task::where('status', '!=', 'closed')->whereDate('due_date', '<', today())->count())
                ->badgeColor('danger'),

            'closed' => Tab::make('Closed')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', 'closed')),
        ];
    }
}