<?php

namespace App\Http\Livewire\Admin\Cohort;

use App\Models\Cohort;
use App\Traits\ActionTrait;
use App\Traits\DeleteItem;
use App\Traits\UpdateItem;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;

class CohortTable extends DataTableComponent
{
    use ActionTrait, AuthorizesRequests, DeleteItem, UpdateItem;

    public $perm_prefix = "admin:cohorts:";
    public $className = Cohort::class;
    public $updateRoute = "admin.cohorts.update";

    protected $listeners = [
        'confirmDelete',
        'cancelDelete',
    ];

    public function mount(){

        $this->actions = [
            [
                "label" => "View",
                "perms" => "view",
                "icon" => "eye",
                "action" => "viewItem",
            ],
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

    public function viewItem($id){
        return redirect()->route('admin.applications.list', ['cohort' => $id]);
    }

    public function columns(): array
    {
        return [
            Column::make('Name')->searchable()->sortable(),
            Column::make('FFS', 'type')->searchable()->sortable(),
            Column::make('Status')->searchable()->sortable(),
        ];
    }

    public function query(): Builder
    {
        return Cohort::query();
    }

}
