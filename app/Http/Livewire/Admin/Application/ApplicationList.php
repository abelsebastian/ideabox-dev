<?php

namespace App\Http\Livewire\Admin\Application;

use App\Http\Livewire\Base;
use App\Models\Application;
use App\Traits\ActionTrait;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;

class ApplicationList extends Component
{
  use ActionTrait, AuthorizesRequests;

  public function render(){
    return view('livewire.admin.application-table');
  }
}