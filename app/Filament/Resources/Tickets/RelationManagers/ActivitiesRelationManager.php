<?php

namespace App\Filament\Resources\Tickets\RelationManagers;

use App\Models\Channel;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ActivitiesRelationManager extends RelationManager
{
    protected static string $relationship = 'activities';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('communication_type')
                    ->options([
                        'Inbound' => 'Inbound',
                        'Outbound' => 'Outbound',
                    ])
                    ->required(),

                Select::make('communication_channel')
                    ->label('Channel')
                    ->options(fn (): array => Channel::query()->pluck('name', 'name')->toArray())
                    ->searchable()
                    ->required(),

                DateTimePicker::make('activity_time')
                    ->default(now())
                    ->required(),

                TextInput::make('outcome')
                    ->placeholder('e.g., Client informed, No answer...'),

                TextInput::make('summary')
                    ->required()
                    ->columnSpanFull(),

                Textarea::make('description')
                    ->rows(3)
                    ->columnSpanFull(),

                FileUpload::make('attachments')
                    ->multiple()
                    ->disk('public')
                    ->directory('activities-attachments')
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
            ->recordTitleAttribute('summary')
            ->columns([
                TextColumn::make('activity_time')
                    ->dateTime('d M Y H:i')
                    ->sortable(),

                TextColumn::make('communication_type')
                    ->badge(),

                TextColumn::make('communication_channel')
                    ->label('Channel')
                    ->badge()
                    ->color('info'),

                TextColumn::make('summary')
                    ->limit(35)
                    ->searchable(),

                TextColumn::make('outcome')
                    ->placeholder('-'),

                TextColumn::make('user.name')
                    ->label('Logged By')
                    ->placeholder('-'),
            ])
            ->filters([
                SelectFilter::make('communication_type')
                    ->options([
                        'Inbound' => 'Inbound',
                        'Outbound' => 'Outbound',
                    ]),
            ])
            ->headerActions([
                CreateAction::make(),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->defaultSort('activity_time', 'desc');
    }
}