<?php

namespace App\Http\Livewire\Expert;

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

    public $perm_prefix = "expert:applications:";
    public $className = Application::class;
    public $updateRoute = "expert.applications.update";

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
            ],
            // [
            //     "label" => "Milestones",
            //     "perms" => "view",
            //     "icon" => "eye",
            //     "action" => "milestone",
            // ]
        ];

    }   

    public function milestone($id){
        return redirect()->route('expert.milestones.show', [$id]);
    }

    public function viewItem($id){
        return redirect()->route('expert.applications.show', [$id]);
    }

    public function columns(): array
    {
        return [
            Column::make('Startup', 'startup_name')->searchable()->sortable(),
            Column::make('Program', 'type')->searchable()->sortable(),
            Column::make('Cohort', 'cohort.name')->searchable()->sortable(),
            // Column::make('Created At')->searchable()->sortable(),
            Column::make('Status', 'comments')->format(function($value){
                $comment = $value->where('expert_id', auth()->user()->id)->first();
                return $comment->status ?? 'pending';
            })->searchable()->sortable(),

        ];
    }
    
    public function query(): Builder
    {
        return Application::query()->whereHas('comments', function($q){
            return $q->where('expert_id', auth()->user()->id);
        });
    }

}
