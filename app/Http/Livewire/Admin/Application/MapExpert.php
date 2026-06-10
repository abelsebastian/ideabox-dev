<?php

namespace App\Http\Livewire\Admin\Application;

use App\Models\Application;
use App\Models\ExpertComment;
use App\Models\User;
use App\Notifications\RequestCommentExpert;
use Filament\Forms\Components\Select;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class MapExpert extends ModalComponent implements HasForms
{
  use InteractsWithForms, LivewireAlert;

  public $applications;
  public $expert_id, $type;

  protected function getFormSchema(): array
  {
    return [
      Select::make('expert_id')->options( User::where('type', 'expert')->where('status', 'active')->get()->pluck('name', 'id') )->searchable()->required(),
      Select::make('type')->options([
        'mentor' => 'Mentor',
        'investor' => 'Investor',
        'industry' => 'Industry',
        'institution' => 'Institution Mentor',
        'evaluator' => 'Evaluator'
      ])->required()
    ];
  }

  public function save(){
    $data = $this->form->getState();

    foreach($this->applications as $item){

      ExpertComment::firstOrCreate([
        'application_id' => $item,
        'expert_id' => $data['expert_id']
      ], [
        'type' => $data['type']
      ]);

      $app = Application::find($item);
      $app->status = "expert";
      $app->save();

    }

    $expert = User::find($data['expert_id']);
    $expert->notify(new RequestCommentExpert($this->applications));

    $this->emit('refresh');
    $this->alert('success', 'Expert mapped');
    $this->closeModal();
  }

  protected function getFormModel(): string
  {
      return Application::class;
  }

  public function render(){
    return view('livewire.admin.map-expert');
  }

}