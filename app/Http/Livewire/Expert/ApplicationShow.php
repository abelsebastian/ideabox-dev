<?php

namespace App\Http\Livewire\Expert;

use App\Helpers\Forms\ViewForm;
use App\Jobs\ExpertCommentStatus;
use App\Models\Application;
use App\Traits\ConfirmTrait;
use App\Traits\FilamentTrait;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use Yepsua\Filament\Forms\Components\Rating;
use Filament\Forms\Components\Select;
class ApplicationShow extends Component implements HasForms
{
  use ConfirmTrait, LivewireAlert, FilamentTrait, InteractsWithForms;

  public Application $application;
  public $fields = [];

  public $comment;

  public $data;

  public $expert_type;

  protected $listeners = ['refresh' => '$refresh'];

  public function mount($application, $code=null){
    
    if($code){
      if($application->application->code != $code) return abort(403);
    }

    $profile_fields = ViewForm::profile('profile-view.json');
    
    $form_fields = ViewForm::fields($application->form);

    $this->fields = $profile_fields->merge($form_fields);

    $this->comment = $application->comments()->where('expert_id', auth()->user()->id)->first();
    $this->remarks = $this->comment->remarks;
    $this->sector = $this->comment->sector;


    $this->expert_type = auth()->user()->expert_type;

    if($this->expert_type == "evaluator"){
      $this->form->fill($application->toArray());
    }
    else{
      $this->form->fill($this->remarks);
    }

  }

  protected function getFormStatePath(): string 
  {
      return 'data';
  } 

  protected function getFormSchema(): array 
  {
    $expert_type = auth()->user()->expert_type;
    
    if($expert_type == "evaluator"){
      return [
        Rating::make('evaluation.a.problem_solution_fit')->label('Problem to Solution fit')->required(),
        Rating::make('evaluation.a.ideal_customer_profiling')->label('Ideal Customer Profiling')->required(),
        Rating::make('evaluation.a.scalability')->label('Scalability of Solution')->required(),
        Rating::make('evaluation.a.tech_feasibility')->label('Technical feasibility')->required(),
        Select::make('evaluation.sector')
            ->label('Sector')
            ->options([
                'Aerospace and Defense' => 'Aerospace and Defense',
                'Agriculture & Life Sciences' => 'Agriculture & Life Sciences',
                'Banking' => 'Banking',
                'Financial Services and Insurance' => 'Financial Services and Insurance',
                'Climate' => 'Climate',
                'Construction' => 'Construction',
                'Consumer Goods' => 'Consumer Goods',
                'Education' => 'Education',
                'Electronics & Communications' => 'Electronics & Communications',
                'Energy' => 'Energy',
                'Food processing' => 'Food processing',
                'Healthcare' => 'Healthcare',
                'IT/ITeS' => 'IT/ITeS',
                'Media and Entertainment' => 'Media and Entertainment',
                'Retail' => 'Retail',
                'Telecom' => 'Telecom',
                'Mobility' => 'Mobility',
            ])
            ->searchable()
            ->required(),
        Textarea::make('evaluation.remarks')->required()
        
      ];
    }
    else{
      return [
        Textarea::make('idea')->label('Remarks on Idea/Product details')->rows(3)->required(),
        Textarea::make('evaluation')->label('Remarks on Idea/Product evaluation')->rows(3)->required(),
        Textarea::make('implementation')->label('Remarks on Proposed Implementation Structure')->rows(3)->required(),
        Textarea::make('financial')->label('Remarks on Proposed Financial plans')->rows(3)->required(),
        Textarea::make('general')->label('Other Remarks')->rows(3)->required(),
      ];
    }
  }

  protected function getFormModel(){

    return Application::class;

  }

  public function saveComment(){

    $data = $this->form->getState();

    $expert_type = auth()->user()->expert_type;

    if($expert_type == "evaluator"){

      $this->application->evaluation = $data['evaluation'];
      $this->application->status = "evaluated";
      $this->application->save();

    }
    else{

      $this->comment->remarks = $data;
      $this->comment->status = "completed";
      $this->comment->save();
  
      dispatch(new ExpertCommentStatus($this->application));
  
    }
    
    $this->alert('success', 'Comment Saved Successfully');
    $this->emit('refresh');
  }

  public function render(){
    return view('livewire.expert.application-view');
  }

}