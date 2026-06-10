<?php

namespace App\Http\Livewire\Expert;

use App\Models\Application;
use App\Models\Milestone;
use App\Notifications\MilestoneNotification;
use App\Traits\ActionTrait;
use App\Traits\FilamentTrait;
use Filament\Forms\Components\BelongsToSelect;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Livewire\Component;
use LivewireUI\Modal\ModalComponent;

class MilestoneForm extends ModalComponent implements HasForms
{
    use ActionTrait, FilamentTrait, InteractsWithForms;

    public $application;

    public function mount(Application $application, ?Milestone $model)
    {

        $this->application = $application;

        $this->model = $model;
        
        $this->fill([
            'formTitle' => trans('global.create').' | Milestone',
            'model_type' =>  Milestone::class,
            'perm_prefix' => "expert:milestones:",
            'backTitle' => false
        ]);

        $this->mount_form($model);
        
        $this->actions = [
            [
                "label" => "Close",
                "perms" => "view",
                "icon" => "x",
                "action" => "saveAndGoBackResponse",
                "class" => "bg-yellow-400 text-white"
            ],
        ];

    }

    protected function getFormSchema(): array 
    {
        return [
            TextInput::make('name')->required(),
            Grid::make()->schema([
                DatePicker::make('start')->required(),
                DatePicker::make('end')->required(),
            ]),
            Textarea::make('detail')->required()
        ];
    }

    public function beforeCreate($data){
        $this->model->application_id = $this->application->id;
    }

    public function afterCreate($data)
    {
        // Notify applicant
        $this->application->user->notify(new MilestoneNotification($this->application));
    }
  

    protected function getFormModel(){
        return $this->_generate_form_model();
    }

    public function saveAndStayResponse()
    {
        $this->emit('refreshComponent');
        $this->closeModal();
    }

    public function saveAndGoBackResponse()
    {
        $this->emit('refreshComponent');
        $this->closeModal();
    }

}
