<?php

namespace App\Http\Livewire\Admin\User;

use App\Http\Livewire\Base;
use App\Traits\ActionTrait;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;

class UserPage extends Base
{
  use ActionTrait, AuthorizesRequests;

  public $component = 'admin.user.user-table';
  public $title = "Dashboard|Users";
  public $perm_prefix = "admin:users:";

  public function mount(){

    $this->actions = [
        [
            "label" => "New User",
            "perms" => "create",
            "icon" => "plus",
            "action" => "createItem",
            "class" => "bg-green-400 text-white"
        ],
    ];

  }

  public function createItem(){
    $this->authorize($this->perm_prefix."create");
    redirect()->route('admin.users.create');
  }

}