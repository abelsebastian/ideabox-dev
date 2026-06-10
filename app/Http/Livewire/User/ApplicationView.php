<?php

namespace App\Http\Livewire\User;

use App\Helpers\Forms\ViewForm;
use App\Models\Application;
use Livewire\Component;

class ApplicationView extends Component
{

  public Application $application;

  public function mount($application){

    if($application->user->id != auth()->user()->id){
      abort(403);
    }

    $profile_fields = ViewForm::profile();
    
    $form_fields = ViewForm::fields($application->form);

    $this->fields = $profile_fields->merge($form_fields);


  }

  public function render(){
    return view('livewire.user.application-view');
  }
}