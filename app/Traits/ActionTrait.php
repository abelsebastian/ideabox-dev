<?php

namespace App\Traits;

trait ActionTrait{

  public $actions = [];

  public function getActions(){
    $authorized_actions = [];

    foreach($this->actions as $action){
      $req_action = $this->perm_prefix . $action['perms'];

      if(auth()->user()->can($req_action)){
        array_push($authorized_actions, $action);
      }

    }

    if(count($authorized_actions)){
      return $authorized_actions;
    }

    return false;

  }

}