<?php

namespace App\Http\Livewire\Admin\Cohort;

use App\Http\Livewire\Base;
use App\Traits\ActionTrait;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;

class CohortPage extends Base
{
  use ActionTrait, AuthorizesRequests;

  public $component = 'admin.cohort.cohort-table';
  public $title = "Dashboard|Cohorts";
  public $perm_prefix = "admin:cohorts:";

  public function mount(){

    $this->actions = [
        [
            "label" => "New Cohort",
            "perms" => "create",
            "icon" => "plus",
            "action" => "createItem",
            "class" => "bg-green-400 text-white"
        ],
    ];

  }

  public function createItem(){
    $this->authorize($this->perm_prefix."create");
    redirect()->route('admin.cohorts.create');
  }

}