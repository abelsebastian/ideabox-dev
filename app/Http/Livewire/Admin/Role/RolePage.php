<?php

namespace App\Http\Livewire\Admin\Role;

use App\Http\Livewire\Base;
use App\Traits\ActionTrait;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;

class RolePage extends Base
{
  use ActionTrait, AuthorizesRequests;

  public $component = 'admin.role.role-table';
  public $title = "Dashboard|Roles";
  public $perm_prefix = "admin:roles:";

  public function mount(){

    $this->actions = [
        [
            "label" => "New Role",
            "perms" => "create",
            "icon" => "plus",
            "action" => "createItem",
            "class" => "bg-green-400 text-white"
        ],
    ];

  }

  public function createItem(){
    $this->authorize($this->perm_prefix."create");
    redirect()->route('admin.roles.create');
  }

}