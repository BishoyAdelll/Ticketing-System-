<?php

namespace App\Filament\Resources\Departments\RelationManagers;

use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Validation\Rules\Unique;

class DepartmentCategoriesRelationManager extends RelationManager
{
    protected static string $relationship = 'departmentCategories';

    protected static ?string $title = 'Categories & SLA';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('category_id')
                    ->label('Category')
                    ->relationship('category', 'name')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->unique(
                        table: 'department_categories',
                        column: 'category_id',
                        ignoreRecord: true,
                        modifyRuleUsing: fn (Unique $rule) => $rule->where('department_id', $this->getOwnerRecord()->id)
                    )
                    ->createOptionForm([
                        TextInput::make('name')->required()->unique('categories', 'name'),
                        ColorPicker::make('color'),
                        TextInput::make('icon')->placeholder('heroicon-o-tag'),
                    ])
                    ->columnSpanFull(),

                TextInput::make('task_sla_days')
                    ->label('Task SLA')
                    ->numeric()
                    ->default(3)
                    ->minValue(1)
                    ->suffix('working days')
                    ->required(),

                TextInput::make('ticket_sla_days')
                    ->label('Ticket SLA')
                    ->numeric()
                    ->default(5)
                    ->minValue(1)
                    ->suffix('working days')
                    ->required(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('id')
            ->columns([
                TextColumn::make('category.name')
                    ->label('Category')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('task_sla_days')
                    ->label('Task SLA')
                    ->suffix(' days')
                    ->sortable(),

                TextColumn::make('ticket_sla_days')
                    ->label('Ticket SLA')
                    ->suffix(' days')
                    ->sortable(),
            ])
            ->headerActions([
                CreateAction::make(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }
}