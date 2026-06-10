<?php

namespace App\Http\Livewire\Admin\Cohort;

use App\Models\Cohort;
use App\Traits\ActionTrait;
use App\Traits\FilamentTrait;
use Filament\Forms\Components\BelongsToSelect;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Livewire\Component;

class CohortForm extends Component implements HasForms
{
    use ActionTrait, FilamentTrait, InteractsWithForms;

    public function mount(?Cohort $model)
    {
        $this->fill([
            'formTitle' => trans('global.create').' | Cohort',
            'model_type' =>  Cohort::class,
            'perm_prefix' => "admin:cohorts:",
        ]);

        $this->mount_form($model);
        
        $this->actions = [
            [
                "label" => "Back",
                "perms" => "view",
                "icon" => "back",
                "action" => "saveAndGoBackResponse",
                "class" => "bg-yellow-400 text-white"
            ],
        ];

    }

    protected function getFormSchema(): array 
    {
        return [
            Grid::make()
                ->schema([
                    TextInput::make('name')->required(),
                    Select::make('type')->options([
                        'f0' => 'F0',
                        'f1' => 'F1',
                        'f2' => 'F2',
                        'f3' => 'F3',
                    ]),
                    Select::make('status')->options([
                        'ongoing' => 'ongoing',
                        'completed' => 'completed',
                        'cancelled' => 'cancelled'
                    ])
                ])
        ];
    }

    protected function getFormModel(){
        return $this->_generate_form_model();
    }

    public function saveAndStayResponse()
    {
        return redirect()->route('admin.cohorts.update', [$this->model->hid]);
    }

    public function saveAndGoBackResponse()
    {
        return redirect()->route('admin.cohorts');
    }

}
