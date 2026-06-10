<?php

namespace App\Traits;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

trait FilamentTrait {

  use AuthorizesRequests;

  public $formTitle;
  public $model_type;
  public $model;
  public $perm_prefix;

  public $backTitle = "Save & Go Back";
  public $saveTitle = "Save";
  public $autofill = true;

  public function mount_form($model){
    if($model){
        $this->form->fill($model->toArray());
    }
    else{
        $this->form->fill();
    }
  }

  public function submit(){
    $data = $this->form->getState();
    $this->_model_exists() ? $this->onUpdateModel($data) : $this->onCreateModel($data);
  }

  public function onCreateModel($data)
  {
    if($this->perm_prefix) $this->authorize($this->perm_prefix."create");
    $this->model = new $this->model_type();

    if($this->autofill) $this->model->autofill($data);

    $this->beforeCreate($data);

    $this->model->save();

    $this->form->model($this->model)->saveRelationships(); 

    $this->afterCreate($data);
  }

  public function beforeCreate($data){
    
  }

  public function afterCreate($data){
    
  }

  public function onUpdateModel($data)
  {
    if($this->perm_prefix) $this->authorize($this->perm_prefix."update");
    if($this->autofill) $this->model->autofill($data);

    $this->beforeUpdate($data);

    $this->model->save();

    $this->afterUpdate($data);

  }

  public function beforeUpdate($data){
    
  }

  public function afterUpdate($data){
    
  }

  public function saveAndBack(){
    $this->submit();
    $this->saveAndGoBackResponse();
  }

  public function saveAndStay(){
    $this->submit();
    $this->saveAndStayResponse();
  }

  protected function _model_exists(){
    return filled($this->model) && $this->model->exists;
  }

  protected function _generate_form_model(){
    return $this->_model_exists() ? $this->model : $this->model_type;
  }

  public function render()
  {
      return view('livewire.filament-form');
  }

}