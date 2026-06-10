<?php

namespace App\Http\Livewire\Admin\Expert;

use App\Http\Livewire\Base;
use App\Traits\ActionTrait;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;

class ExpertPage extends Base
{
  use ActionTrait, AuthorizesRequests;

  public $component = 'admin.expert.expert-table';
  public $title = "Dashboard|Experts";
  public $perm_prefix = "admin:experts:";

  public function mount(){

    $this->actions = [
        [
            "label" => "New Expert",
            "perms" => "create",
            "icon" => "plus",
            "action" => "createItem",
            "class" => "bg-green-400 text-white"
        ],
    ];

  }

  public function createItem(){
    $this->authorize($this->perm_prefix."create");
    redirect()->route('admin.experts.create');
  }

}