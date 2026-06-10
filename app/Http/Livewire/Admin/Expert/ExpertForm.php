<?php

namespace App\Http\Livewire\Admin\Expert;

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
            'perm_prefix' => "admin:experts:",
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
                        'mentor' => 'Mentor',
                        'investor' => 'Investor',
                        'industry' => 'Industry',
                        'institution' => 'Institution Mentor',
                        'evaluator' => 'Evaluator'
                    ])->required(),
                     Select::make('district')
                        ->options([
                            'Thiruvananthapuram' => 'Thiruvananthapuram',
                            'Kollam' => 'Kollam',
                            'Pathanamthitta' => 'Pathanamthitta',
                            'Alappuzha' => 'Alappuzha',
                            'Kottayam' => 'Kottayam',
                            'Idukki' => 'Idukki',
                            'Ernakulam' => 'Ernakulam',
                            'Thrissur' => 'Thrissur',
                            'Palakkad' => 'Palakkad',
                            'Malappuram' => 'Malappuram',
                            'Kozhikode' => 'Kozhikode',
                            'Wayanad' => 'Wayanad',
                            'Kannur' => 'Kannur',
                            'Kasaragod' => 'Kasaragod',
                        ])
                        ->required(),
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
        $this->model->status = "active";

    }

    public function saveAndStayResponse()
    {
        return redirect()->route('admin.experts.update', [$this->model->hid]);
    }

    public function saveAndGoBackResponse()
    {
        return redirect()->route('admin.experts');
    }

}
