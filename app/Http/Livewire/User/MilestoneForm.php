<?php

namespace App\Http\Livewire\User;

use App\Models\Milestone;
use App\Traits\ActionTrait;
use App\Traits\FilamentTrait;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use Livewire\TemporaryUploadedFile;
use Illuminate\Support\Str;

class MilestoneForm extends Component implements HasForms
{
  use ActionTrait, FilamentTrait, InteractsWithForms, LivewireAlert;

  public function mount(?Milestone $model){

    $this->fill([
      'formTitle' => trans('global.create').' | Milestone',
      'model_type' =>  Milestone::class,
      'perm_prefix' => false,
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
      Textarea::make('comment')->required()->rows(2),
      FileUpload::make('report')->directory('uploads')->required()->getUploadedFileNameForStorageUsing(function (TemporaryUploadedFile $file): string {
        return (string) Str::of($file->getClientOriginalName())->slug()->prepend(Str::uuid())->append('.'.$file->getClientOriginalExtension());
      })->acceptedFileTypes(["application/pdf"])->maxSize(5120)->disk('local')->enableDownload()->enableOpen(),

    ];
  }

  protected function getFormModel(){
    return $this->_generate_form_model();
  }

  public function saveAndStayResponse()
  {
    $this->alert('success', "Milestone saved Successfully", [
      
      'toast' => false,
      'position' => 'center',
      'timer' => null,
      'showConfirmButton' => true,
    ]);

      $this->emit('refreshComponent');
  }

  public function saveAndGoBackResponse()
  {
      $this->emit('refreshComponent');
  }

  public function render(){
    return view('livewire.user.milestone');
  }
  
}