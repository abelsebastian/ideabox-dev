<?php

namespace App\Http\Livewire\Admin\Application;

use App\Jobs\ExpertCommentStatus;
use App\Models\Application;
use Filament\Forms\Components\BelongsToSelect;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class MapCohort extends ModalComponent implements HasForms
{
  use InteractsWithForms, LivewireAlert;

  public $applications;
  public $cohort_id;

  protected function getFormSchema(): array
  {
    return [
      Select::make('cohort_id')->relationship('cohort', 'name'),
    ];
  }

  public function save(){
    $data = $this->form->getState();

    foreach($this->applications as $item){
      $app = Application::find($item);
      $app->cohort_id = $data['cohort_id'];
      // $app->status = "selected";
      $app->save();

      dispatch(new ExpertCommentStatus($app));
      
    }

    $this->emit('refresh');
    $this->alert('success', 'Cohort Mapped');
    $this->closeModal();

  }

  protected function getFormModel(): string
  {
      return Application::class;
  }

  public function render(){
    return view('livewire.admin.map-cohort');
  }
}