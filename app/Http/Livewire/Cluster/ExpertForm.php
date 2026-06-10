<?php

namespace App\Http\Livewire\Cluster;

use App\Models\Role;
use App\Models\User;
use App\Traits\ActionTrait;
use App\Traits\FilamentTrait;
use Filament\Forms\Components\BelongsToSelect;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Livewire\Component;

class ExpertForm extends Component implements HasForms
{
    use ActionTrait, FilamentTrait, InteractsWithForms;

    public function mount(?User $model)
    {
        $this->fill([
            'formTitle' => trans('global.create').' | Expert',
            'model_type' =>  User::class,
            'perm_prefix' => "clusterco:expertadd:",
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
                    TextInput::make('email')->required()->email()->unique(ignorable: $this->model),
                    TextInput::make('phone')->nullable()->numeric(),
                    TextInput::make('designation')->required(),
                    TextInput::make('organisation')->required(),
                    Select::make('expert_type')->options([
                        'evaluator' => 'Evaluator'
                    ])->required(),
                    TextInput::make('district')
                        ->disabled()
                        ->dehydrated()
                        ->required()
                        ->afterStateHydrated(function ($component, $state) {

                            if (blank($state)) {
                                $component->state(auth()->user()->district);
                            }

                        }),
                ])
        ];
    }

    protected function getFormModel(){
        return $this->_generate_form_model();
    }

    public function beforeCreate($data){
        $role = Role::firstOrCreate(['name' => 'expert']);
        $this->model->role_id = $role->id;
        $this->model->type = "expert";
        $this->model->status = "pending";

    }

    public function saveAndStayResponse()
    {
        return redirect()->route('cluster.experts.update', [$this->model->hid]);
    }

    public function saveAndGoBackResponse()
    {
        return redirect()->route('cluster.experts');
    }

}
