<?php

namespace App\Http\Livewire\User;

use App\Helpers\FormHelper;
use App\Helpers\Forms\FormTrait;
use App\Models\Application;
use App\Models\Draft;
use App\Models\Submission;
use App\Notifications\ApplicationSubmittedUserNotification;
use App\Traits\ActionTrait;
use App\Traits\ConfirmTrait;
use App\Traits\FilamentTrait;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Illuminate\Support\Str;
use Jantinnerezo\LivewireAlert\LivewireAlert;

class Form extends Component implements HasForms
{
  use ActionTrait, FilamentTrait, InteractsWithForms, LivewireAlert, FormTrait, ConfirmTrait;

  public $name;
  public $data;
  public $type;
  public $application;
  public $form_file_name = "f0.json";

  public function mount(){

    $this->fill([
      'formTitle' => 'Apply | Idea Box',
      'model_type' =>  Submission::class,
      'perm_prefix' => false,
      'view' => 'filament-form-small',
      "backTitle" => "Save Darft",
      "saveTitle" => "Submit"
    ]);

    $draft_data = Draft::where([
      'type' => $this->type,
      'user_id' => auth()->user()->id
    ])->first();

    if($draft_data){
      $this->form->fill($draft_data->toArray());
    }
    else{
      $this->form->fill();
    }

  }

  protected function getFormSchema(): array 
  {
    return self::fields($this->form_file_name);
  }
  
  protected function getFormModel(){
    return $this->_generate_form_model();
  }

  protected function getFormStatePath(): string 
  {
      return 'data';
  } 

  public function getFormData(bool $shouldCallHooksBefore = true): array
  {
      $state = $this->data;

      if ($shouldCallHooksBefore) {
          $this->form->callBeforeStateDehydrated();
          $this->form->saveRelationships();
          $this->form->loadStateFromRelationships();
      }

      $this->form->dehydrateState($state);
      $this->form->mutateDehydratedState($state);

      if ($statePath = $this->form->getStatePath()) {
          return data_get($state, $statePath, []);
      }

      return $state;
  }

  public function saveAndBack(){
    $this->resetValidation();
    // Log::info($this->data);

    $data = $this->getFormData();

    $user = Auth::user();

    $draft = Draft::firstOrNew([
      'type' => $this->type,
      'user_id' => $user->id
    ]);

    $draft->autofill($data);

    $draft->save();

    $this->alert('success', "Draft Saved Successfully", [
      'text' => "Application is considered only if you click final submit button",
      'toast' => false,
      'position' => 'center',
      'timer' => null,
      'showConfirmButton' => true,
    ]);

  }

  public function confirmItem(){

    $data = $this->form->getState();

    $application = new Application();
    $application->autofill($data);

    $application->type = $this->type;
    $application->form = $this->form_file_name;

    $user = Auth::user();

    $user_data = collect($user)->except('role_hid', 'hid', 'uid_status', 'profile_updated')->toArray();
    $application->autofill($user_data);

    $application->user_id = $user->id;
    $application->status = "pending";

    $application->save();

    $draft_data = Draft::where([
      'type' => $this->type,
      'user_id' => $user->id
    ])->first();

    if($draft_data) $draft_data->delete();

    //::TODO:: notification

    $this->alert('success', 'Application Submitted Successfully');
    $this->flash('success', 'Application Submitted Successfully', [], '/user/dashboard');

  }

  public function saveAndStay(){
    
    $data = $this->form->getState();

    $this->emit('confirmDialog', 'Are you sure? Forms once submitted cannot be edited.');
    
  }

}
