<?php

namespace App\Http\Livewire\Cluster;

use App\Models\User;
use App\Traits\ActionTrait;
use App\Traits\DeleteItem;
use App\Traits\UpdateItem;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;

class ExpertTable extends DataTableComponent
{
    use ActionTrait, AuthorizesRequests, DeleteItem, UpdateItem;

    public $perm_prefix = "clusterco:expertadd:";
    public $className = User::class;
    public $updateRoute = "cluster.experts.update";
    public bool $columnSelect = true;

    protected $listeners = [
        'confirmDelete',
        'cancelDelete',
    ];

    public function mount(){

        $this->actions = [
            [
                "label" => "Edit",
                "perms" => "update",
                "icon" => "edit",
                "action" => "updateItem",
            ],
            [
                "label" => "Delete",
                "perms" => "delete",
                "icon" => "delete",
                "action" => "deleteItem",
            ]
        ];

    }   

    public function columns(): array
    {
         return [
            Column::make('Name')->searchable()->sortable()->selected(),
            Column::make('Email')->searchable()->sortable()->selected(),
            Column::make('Designation')->searchable()->sortable()->selected(),
            Column::make('Organisation')->searchable()->sortable()->selected(),
            Column::make('Expert Type')->searchable()->sortable(),
            Column::make('District')->searchable()->sortable(),
            Column::make('Status')->searchable()->sortable(),

        ];
    }

    public function query(): Builder
    {
        $district = auth()->user()->district;

        return User::query()

            ->where('type', 'expert')

            ->where('district', $district);
    }

}
