<?php

namespace App\Http\Livewire\Admin\Cluster;

use App\Models\User;
use App\Traits\ActionTrait;
use App\Traits\DeleteItem;
use App\Traits\UpdateItem;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;

class ClusterTable extends DataTableComponent
{
    use ActionTrait, AuthorizesRequests, DeleteItem, UpdateItem;

    public $perm_prefix = "admin:cluster:";
    public $className = User::class;
    public $updateRoute = "admin.cluster.update";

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
            Column::make('Name')->searchable()->sortable(),
            Column::make('Email')->searchable()->sortable(),
            Column::make('Designation')->searchable()->sortable(),
            Column::make('Organisation')->searchable()->sortable(),
            Column::make('District')->searchable()->sortable(),
            

        ];
    }

    public function query(): Builder
    {
        return User::query()->where('type', 'cluster');
    }

}
