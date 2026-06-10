<?php

namespace App\Http\Livewire\User;

use App\Models\Application;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Dashboard extends Component
{

  public function render()
  {
      return view('livewire.user.dashboard');
  }
}
