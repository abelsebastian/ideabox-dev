<?php

namespace App\Http\Livewire\Admin\Expert;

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

    public $perm_prefix = "admin:experts:";
    public $className = User::class;
    public $updateRoute = "admin.experts.update";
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
Column::make('Status')
    ->format(function ($value, $column, $row) {

        $isActive = $row->status === 'active';

        return '
            <a
                href="'.route('admin.experts.status', $row->id).'"
                class="inline-block px-1 rounded-md py-1  text-white text-[10px] font-bold '.(
                    $isActive
                        ? 'bg-green-500'
                        : 'bg-yellow-500'
                ).'"
            >
                '.($isActive ? 'Active' : 'Pending').'
            </a>
        ';
    })
    ->asHtml(),
            

        ];
    }

    public function query(): Builder
    {
        return User::query()->where('type', 'expert');
    }

}
