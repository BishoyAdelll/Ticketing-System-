<?php

namespace App\Filament\Resources\Tickets\Schemas;

use App\Models\DepartmentCategory;
use App\Models\ErpContractedSaleView;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class TicketForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Ticket & Client Information')
                    ->columns(3)
                    ->schema([
                        TextInput::make('ticket_number')
                            ->default(fn() => 'TKT-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4)))
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->readOnly(),

                        Select::make('project_name')
                            ->label('Project name')
                            ->options(fn(): array => ErpContractedSaleView::getProjects())
                            ->searchable()
                            ->live()
                            ->afterStateUpdated(function (Set $set) {
                                $set('unit_id', null);
                                $set('client_code', null);
                                $set('client_name', null);
                            })
                            ->required(),
                        Select::make('item_ids')
                            ->label('Unit id')
                            ->options(function (Get $get): array {
                                $project = $get('project_name');

                                if (blank($project)) {
                                    return [];
                                }

                                return Cache::remember('erp_units_' . md5($project), now()->addMinutes(15), function () use ($project) {
                                    $options = [];

                                    foreach (ErpContractedSaleView::getUnitsByProject($project, onlyActive: false) as $row) {
                                        // الاحتفاظ بأول صف لكل وحدة (النشط أو الأحدث)
                                        if (isset($options[$row->ITEMID])) {
                                            continue;
                                        }

                                        $suffix = ((float) $row->net_val <= 0) ? ' [Net: 0]' : '';
                                        $options[$row->ITEMID] = "{$row->ITEMID} — {$row->NAME}{$suffix}";
                                    }

                                    return $options;
                                });
                            })
                            ->searchable()
                            ->live()
                            ->disabled(fn(Get $get): bool => blank($get('project_name')))
                            ->placeholder(fn(Get $get): string => blank($get('project_name')) ? 'Select project first' : 'Select an option')
                            ->afterStateUpdated(function (?string $state, Get $get, Set $set) {
                                $project = $get('project_name');

                                if (blank($state) || blank($project)) {
                                    $set('client_code', null);
                                    $set('client_name', null);

                                    return;
                                }

                                $unit = ErpContractedSaleView::findClientByUnit($project, $state);

                                $set('client_code', $unit?->ORDERACCOUNT);
                                $set('client_name', $unit?->NAME);
                            })
                            ->required(),


                        TextInput::make('client_name')
                            ->label('Client Name')
                            ->readOnly()
                            ->dehydrated(),

                        TextInput::make('client_code')
                            ->label('Client Code')
                            ->readOnly()
                            ->dehydrated(),

                        Select::make('channel_id')
                            ->relationship('channel', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),
                    ]),

                Section::make('Classification & Routing')
                    ->columns(3)
                    ->schema([
                        Select::make('communication_type')
                            ->options([
                                'Inbound' => 'Inbound',
                                'Outbound' => 'Outbound',
                            ])
                            ->required(),
                        Select::make('type_id')
                            ->relationship('type', 'name')
                            ->required(),

                        Select::make('department_id')
                            ->relationship('department', 'name')
                            ->searchable()
                            ->preload()
                            ->live()
                            ->afterStateUpdated(fn(Set $set) => $set('department_category_id', null))
                            ->required(),

                        Select::make('department_category_id')
                            ->label('Category')
                            ->options(function (Get $get) {
                                $deptId = $get('department_id');
                                if (!$deptId) {
                                    return [];
                                }

                                return DepartmentCategory::with('category')
                                    ->where('department_id', $deptId)
                                    ->get()
                                    ->pluck('category.name', 'id');
                            })
                            ->searchable()
                            ->live()
                            ->afterStateUpdated(function ($state, Set $set) {
                                if ($state) {
                                    $deptCat = DepartmentCategory::find($state);
                                    if ($deptCat) {
                                        $set('sla_due_at', now()->addWeekdays($deptCat->ticket_sla_days)->format('Y-m-d H:i:s'));
                                    }
                                }
                            })
                            ->required(),

                        Select::make('priority_id')
                            ->relationship('priority', 'name')
                            ->required(),

                        Select::make('status_id')
                            ->relationship('status', 'name')
                            ->required(),

                        Select::make('assigned_to')
                            ->relationship('assignee', 'name')
                            ->searchable()
                            ->preload(),

                        DatePicker::make('follow_up_date'),

                        DateTimePicker::make('sla_due_at')
                            ->label('SLA Due Date')
                            ->readOnly(),

                        Hidden::make('ticket_creator')
                            ->default(fn() => auth()->id()),
                    ]),

                Section::make('Details & Attachments')
                    ->schema([
                        Textarea::make('summary')
                            ->rows(3)
                            ->columnSpanFull(),

                        FileUpload::make('attachments')
                            ->multiple()
                            ->directory('tickets-attachments')
                            ->downloadable()
                            ->openable()
                            // ->disk('public')
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}