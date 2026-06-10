<?php

namespace App\Http\Livewire\Admin\User;

use App\Models\User;
use App\Traits\ActionTrait;
use App\Traits\DeleteItem;
use App\Traits\UpdateItem;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;

class UserTable extends DataTableComponent
{
    use ActionTrait, AuthorizesRequests, DeleteItem, UpdateItem;

    public $perm_prefix = "admin:users:";
    public $className = User::class;
    public $updateRoute = "admin.users.update";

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
            Column::make('Role', 'role.name')->searchable()->sortable(),

        ];
    }

    public function query(): Builder
    {
        return User::query();
    }

}
