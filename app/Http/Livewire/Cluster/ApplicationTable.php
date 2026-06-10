<?php

namespace App\Http\Livewire\Cluster;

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

    public $perm_prefix = "clusterco:applications:";
    public $className = Application::class;
    public $updateRoute = "clusterco.applications.update";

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
        ];

    }   

    public array $bulkActions = [
        'mapExpert' => 'Map Expert',
    ];

    public function mapExpert()
    {
        $this->emit('openModal', 'cluster.map-expert', [
            'applications' => $this->selected
        ]);
    }

    public function columns(): array
    {
        return [
            Column::make('Startup', 'startup_name')->searchable()->sortable(),
            Column::make('Program', 'type')->searchable()->sortable(),
            Column::make('Cohort', 'cohort.name')->searchable()->sortable(),
            Column::make('Status', 'status')->searchable()->sortable(),

           
        ];
    }
    

      public function viewItem($id){
        return redirect()->route('cluster.applications.show', [$id]);
    }

 public function query(): Builder
{
    $district = auth()->user()->district;
    if (!$district) {
        return Application::query()->whereRaw('1 = 0');
    }

   return Application::query()

    ->where('district', $district)

    ->when($this->status, fn ($q) =>
        $q->where('status', $this->status)
    )

    ->when($this->type, fn ($q) =>
        $q->where('type', $this->type)
    );
}

}
