<?php

namespace App\Http\Livewire\Admin\Application;

use App\Helpers\Forms\ViewForm;
use App\Models\Application;
use App\Notifications\ApplicationRejected;
use App\Traits\ConfirmTrait;
use Filament\Forms\Components\Section;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Illuminate\Support\Facades\Log;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use Yepsua\Filament\Forms\Components\Rating;

class ApplicationShow extends Component implements HasForms
{
  use ConfirmTrait, LivewireAlert, InteractsWithForms;

  public Application $application;
  public $fields = [];

  public $pending_status;
  public $pending_remarks;
  public $ffs_program, $app_sector;
  public $evaluation_sector;
  public $model;

  protected $listeners = ['refresh' => '$refresh'];

  public function mount($application, $code=null){
    
    if($code){
      if($application->application->code != $code) return abort(403);
    }

    $profile_fields = ViewForm::profile();
    
    $form_fields = ViewForm::fields($application->form);

    $this->fields = $profile_fields->merge($form_fields);

    $this->ffs_program = $application->type;
    $this->app_sector = $application->industry;
    $this->evaluation_sector = $application->evaluation['sector'] ?? null;
  
  }

  public function changeFFS(){
    $this->application->type = $this->ffs_program;
    $this->application->industry = $this->app_sector;
    $this->application->save();

    $this->alert('success', 'Program Updated.');
  }

public function updateEvaluationMeta()
{
    $evaluation = $this->application->evaluation ?? [];

    $evaluation['sector'] = $this->evaluation_sector;

    $this->application->evaluation = $evaluation;

    $this->application->save();

    $this->alert('success', 'Sector Updated Successfully.');
}

  public function openEvaluation(){
    $this->emit('openModal', 'admin.application.application-score', [ 'application' => $this->application->hid ]);
    
  }

  public function render(){
    return view('livewire.admin.application-view');
  }

}