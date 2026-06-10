<?php

namespace App\Http\Livewire\Admin\Application;

use App\Http\Livewire\Base;
use App\Models\Application;
use App\Traits\ActionTrait;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;

class Dashboard extends Component
{
  use ActionTrait, AuthorizesRequests;

  public $applications;

public function mount()
{
    $this->applications = Application::select('id', 'user_id', 'type', 'form', 'status')
        ->with('user')
        ->get()
        ->groupBy(['type', 'status']);

    $this->districtCounts = Application::with('user')
        ->get()
        ->groupBy(function ($app) {
            return $app->user->district ?? 'Unknown';
        })
        ->map(fn ($group) => $group->count())
        ->toArray();
}

  public function render(){
    return view('livewire.admin.application-dashboard');
  }

}