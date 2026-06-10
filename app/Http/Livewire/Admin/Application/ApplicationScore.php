<?php

namespace App\Http\Livewire\Admin\Application;

use App\Models\Application;
use App\Traits\ConfirmTrait;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;
use Yepsua\Filament\Forms\Components\Rating;

class ApplicationScore extends ModalComponent implements HasForms
{
  use ConfirmTrait, LivewireAlert, InteractsWithForms;

  public $application;

  public function mount(Application $application){
    
    $this->application = $application;
    $this->model = $application;
    $this->form->fill($application->toArray());

  }

  public function confirmItem(){

    $data = $this->form->getstate();

    $this->application->evaluation = $data['evaluation'];

    // $this->application->status = $this->pending_status;
    // $this->application->rejection_remarks = $this->pending_remarks;
    
    $this->application->status = "evaluated";
    $this->application->save();


    //send notification for rejection
    // if($this->application->status == "rejected"){
    //   $this->application->user->notify(new ApplicationRejected($this->application));
    // }

    $this->alert('success', 'Status Updated.');
    $this->emit('closeModal');

    $this->emit('refresh');
  }

  public function statusBtn(){
    $this->confirmItem();
    // $this->form->getState();
    $this->emit('confirmDialog', 'Are you sure? You want to save status.');
  }

  protected function getFormModel(){
    return filled($this->model) && $this->model->exists ? $this->model : Application::class ;
  }

  protected function getFormStatePath(): string 
  {
      return 'data';
  } 

  protected function getFormSchema(): array 
  { 
    $fields = [
      Section::make('General Parameters')->schema([
        Rating::make('evaluation.a.problem_solution_fit')->label('Problem to Solution fit')->required(),
        Rating::make('evaluation.a.ideal_customer_profiling')->label('Ideal Customer Profiling')->required(),
        Rating::make('evaluation.a.scalability')->label('Scalability of Solution')->required(),
        Rating::make('evaluation.a.tech_feasibility')->label('Technical feasibility')->required(),
      ])
    ];

    $f2 = [
      Section::make('F2 Parameters')->schema([
        Rating::make('evaluation.b.idea_validation')->label('Idea Validation')->required(),
        Rating::make('evaluation.b.dev_plan')->label('Product development plan')->required(),
        Rating::make('evaluation.b.market_analysis')->label('Market analysis')->required(),
        Rating::make('evaluation.b.competition_analysis')->label('Competition Analysis')->required(),
        Rating::make('evaluation.b.cas')->label('Customer Acquisition strategy')->required(),
        Rating::make('evaluation.b.brm')->label('Business/ Revenue Model')->required(),
        Rating::make('evaluation.b.team')->label('Team formation')->required(),
      ])
    ];

    $f3 = [
      Section::make('F3 Parameters')->schema([
        Rating::make('evaluation.c.product_market_fit')->label('Product Market Fit')->required(),
        Rating::make('evaluation.c.user_traction')->label('User traction')->required(),
        Rating::make('evaluation.c.customer_profile')->label('Customer Profiling')->required(),
        Rating::make('evaluation.c.pricing_strategy')->label('Pricing strategy')->required(),
        Rating::make('evaluation.c.revenue')->label('Revenue Generation')->required(),
        Rating::make('evaluation.c.gtm')->label('GoTo Market Strategy')->required(),
      ])
    ];

    $f4 = [
      Section::make('F4 Parameters')->schema([
        Rating::make('evaluation.d.revenue')->label('Revenue Generation')->required(),
        Rating::make('evaluation.d.customer_growth')->label('Customer growth')->required(),
        Rating::make('evaluation.d.crr')->label('Customer retention rate')->required(),
        Rating::make('evaluation.d.partner')->label('Partner network')->required(),
      ])
    ];

    $comment = [
      Textarea::make('evaluation.remarks')->required()
    ];

    if($this->application->type == "f1"){
      return array_merge($fields, $comment);
    }
    if($this->application->type == "f2"){
      return array_merge($fields, $f2, $comment);
    }
    if($this->application->type == "f3"){
      return array_merge($fields, $f2, $f3, $comment);
    }
    if($this->application->type == "f4"){
      return array_merge($fields, $f2, $f3, $f4, $comment);
    }
    else{
      return $fields;
    }

  }

  public function render(){
    return view('livewire.admin.application-score');
  }

}