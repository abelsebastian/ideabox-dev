<?php

namespace App\Http\Livewire\Cluster;

use App\Http\Livewire\Base;
use App\Traits\ActionTrait;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;

class ExpertPage extends Base
{
  use ActionTrait, AuthorizesRequests;

  public $component = 'cluster.expert-table';
  public $title = "Dashboard|Expert";
  public $perm_prefix = "clusterco:expertadd:";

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
    redirect()->route('cluster.experts.create');
  }

}