<?php

namespace App\Http\Livewire\Admin\Role;

use App\Models\Role;
use App\Traits\ActionTrait;
use App\Traits\DeleteItem;
use App\Traits\UpdateItem;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;

class RoleTable extends DataTableComponent
{
    use ActionTrait, AuthorizesRequests, DeleteItem, UpdateItem;

    public $perm_prefix = "admin:roles:";
    public $className = Role::class;
    public $updateRoute = "admin.roles.update";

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
            Column::make('type')->searchable()->sortable(),
            Column::make('description')->searchable()->sortable(),

        ];
    }

    public function query(): Builder
    {
        return Role::query();
    }

}
