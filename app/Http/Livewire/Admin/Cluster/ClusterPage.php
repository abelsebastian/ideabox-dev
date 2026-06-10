<?php

namespace App\Http\Livewire\Admin\Cluster;

use App\Http\Livewire\Base;
use App\Traits\ActionTrait;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;

class ClusterPage extends Base
{
  use ActionTrait, AuthorizesRequests;

  public $component = 'admin.cluster.cluster-table';
  public $title = "Dashboard| Cluster Coordinators";
  public $perm_prefix = "admin:cluster:";

  public function mount(){

    $this->actions = [
        [
            "label" => "New Cluster Coordinator",
            "perms" => "create",
            "icon" => "plus",
            "action" => "createItem",
            "class" => "bg-green-400 text-white"
        ],
    ];

  }

  public function createItem(){
    $this->authorize($this->perm_prefix."create");
    redirect()->route('admin.cluster.create');
  }

}