<?php

namespace App\Http\Livewire\Admin\Application;

use App\Exports\ApplicationExport;
use App\Helpers\HashHelper;
use App\Models\Application;
use App\Traits\ActionTrait;
use App\Traits\DeleteItem;
use App\Traits\TableSelect;
use App\Traits\UpdateItem;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Maatwebsite\Excel\Facades\Excel;
use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Rappasoft\LaravelLivewireTables\Views\Filter;

class ApplicationTable extends DataTableComponent
{
    use ActionTrait, AuthorizesRequests, DeleteItem, UpdateItem, TableSelect;

    // Filters
    public $status, $type, $cohort, $district,$sector;

    protected $queryString = ['status', 'type', 'cohort', 'district','sector', 'filters'];

    public bool $columnSelect = true;

    public $perm_prefix = "admin:applications:";
    public $className = Application::class;
    public $updateRoute = "admin.applications.update";

    protected $listeners = [
        'confirmDelete',
        'cancelDelete',
        'refresh' => '$refresh'
    ];

    public function mount()
    {
        $this->actions = [
            [
                "label" => "Show",
                "perms" => "view",
                "icon" => "eye",
                "action" => "viewItem",
            ]
        ];
    }

    public array $bulkActions = [
        'mapCohort' => 'Map Cohort',
        'mapExpert' => 'Map Expert',
        'export' => 'Export'
    ];

    public function export()
    {
        return Excel::download(
            new ApplicationExport($this->selectedItems()),
            'applications.xlsx'
        );
    }

    public function mapCohort()
    {
        $this->emit('openModal', 'admin.application.map-cohort', [
            'applications' => $this->selected
        ]);
    }

    public function mapExpert()
    {
        $this->emit('openModal', 'admin.application.map-expert', [
            'applications' => $this->selected
        ]);
    }

    public function viewItem($id)
    {
        return redirect()->route('admin.applications.show', [$id]);
    }

    public function columns(): array
    {
        return [
            Column::make('Name', 'name')->searchable()->sortable()->selected(),
            Column::make('Email', 'email')->searchable()->sortable()->selected(),
            Column::make('Startup', 'startup_name')->searchable()->sortable()->selected(),
            Column::make('Program', 'type')->searchable()->sortable()->selected(),

           

            Column::make('District', 'district')->searchable()->sortable()->selected(),

            Column::make('Cohort', 'cohort.name')->searchable()->sortable(),

            Column::make('Experts', 'comments')
                ->format(function ($value) {
                    $html = "<div>";
                    foreach ($value as $comment) {
                        $html .= "<div>{$comment->expert->name}</div>";
                    }
                    $html .= "</div>";
                    return $html;
                })
                ->asHtml(),

Column::make('Score', 'score')->sortable(),
            Column::make('Created At')->sortable(),
            Column::make('Status', 'status')->searchable()->sortable()->selected(),
            

Column::make('Sector')
    ->format(function ($value, $column, $row) {

        if (!$row) {
            return '-';
        }

        $evaluation = $row->evaluation ?? [];

        if (is_string($evaluation)) {
            $evaluation = json_decode($evaluation, true);
        }

        return $evaluation['sector'] ?? '-';

    })
    ->sortable(),




        ];
    }

    

public function query(): Builder
{
    $query = Application::query()
        ->with(['comments.expert', 'cohort'])

        ->when($this->status, fn ($q) =>
            $q->where('status', $this->status)
        )

        ->when($this->type, fn ($q) =>
            $q->where('type', $this->type)
        )

        ->when($this->cohort, fn ($q) =>
            $q->where('cohort_id', HashHelper::DecodeId('cohort', $this->cohort))
        )

        ->when($this->district, fn ($q) =>
            $q->where('district', $this->district)
        )
       ->when($this->sector, fn ($q) =>
    $q->where('evaluation->sector', $this->sector)
);
    // 👇 apply score filter BEFORE pagination
    if ($this->getFilter('score_range')) {
        $value = (int) $this->getFilter('score_range');

        // fetch all → filter → return ids
        $ids = $query->get()
            ->filter(fn ($item) => $item->score >= $value)
            ->pluck('_id')
            ->toArray();

        $query->whereIn('_id', $ids);
    }

    return $query;
}


public function filters(): array
{
    return [
        'score_range' => Filter::make('Score')
            ->select([
                '' => 'All',
                '80' => '80 and Above',
                '60' => '60 and Above',
                '40' => '40 and Above',
            ]),
    ];
}


public function rows()
{
    $rows = parent::rows();

    if ($this->getFilter('score_range')) {
        $value = (int) $this->getFilter('score_range');

        $rows = $rows->filter(function ($item) use ($value) {
            return $item->score >= $value;
        });
    }

    return $rows;
}

}