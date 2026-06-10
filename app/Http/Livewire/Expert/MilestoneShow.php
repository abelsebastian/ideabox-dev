<?php

namespace App\Http\Livewire\Expert;

use App\Models\Application;
use Livewire\Component;

class MilestoneShow extends Component{

  public Application $application;

  protected $listeners = ['refreshComponent' => '$refresh'];

  public function addMilestone(){

    $this->emit('openModal', 'expert.milestone-form', [
      "application" => $this->application->hid
    ]);

  }

  public function editMilestone($id){

    $this->emit('openModal', 'expert.milestone-form', [
      "application" => $this->application->hid,
      "model" => $id
    ]);

  }

  public function render(){
    return view('livewire.expert.milestone-show');
  }
}