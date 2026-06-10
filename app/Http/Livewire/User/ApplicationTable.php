<?php

namespace App\Http\Livewire\User;

use App\Helpers\HashHelper;
use App\Models\Application;
use App\Models\User;
use App\Traits\ActionTrait;
use App\Traits\DeleteItem;
use App\Traits\UpdateItem;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Rappasoft\LaravelLivewireTables\Views\Filter;

class ApplicationTable extends DataTableComponent
{
    use ActionTrait, AuthorizesRequests, DeleteItem, UpdateItem;

    public $status, $type, $cohort;

    protected $queryString = ['status', 'type', 'cohort'];

    public $perm_prefix = "user:applications:";
    public $className = Application::class;
    public $updateRoute = "user.applications.update";

    protected $listeners = [
        'confirmDelete',
        'cancelDelete',
    ];

    public function mount(){

        $this->actions = [
            [
                "label" => "Show",
                "perms" => "view",
                "icon" => "eye",
                "action" => "viewItem",
            ]
        ];

    }   

    public function viewItem($hid){
        return redirect()->route('user.application.view', ['application' => $hid]);
    }

    public function columns(): array
    {
        return [
            Column::make('Startup', 'startup_name')->searchable()->sortable(),
            Column::make('Program', 'type')->searchable()->sortable(),
            Column::make('Cohort', 'cohort.name')->searchable()->sortable(),
            Column::make('Experts', 'comments')->format(function($value){
                $html = "<div>";

                foreach($value as $comment){
                    $html .= "<div>{$comment->expert->name}</div>";
                }

                $html.= "</div>";

                return $html;
            })->asHtml(),
            Column::make('Created At')->searchable()->sortable(),
            Column::make('Status')->searchable()->sortable(),

        ];
    }
    
    public function query(): Builder
    {
        return Application::query()->where('user_id', auth()->user()->id);
    }

}
