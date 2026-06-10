<?php

namespace App\Http\Livewire\Cluster;

use App\Models\Application;
use Livewire\Component;

class Dashboardview extends Component
{
    public $applications;

    public $district;

    public function mount()
    {
        $this->district = auth()->user()->district;

        /*
        |--------------------------------------------------------------------------
        | Applications grouped by type + status
        |--------------------------------------------------------------------------
        */

        $this->applications = Application::query()
            ->where('district', $this->district)
            ->select('id', 'user_id', 'type', 'form', 'status')
            ->get()
            ->groupBy(['type', 'status']);
    }

    public function render()
    {
        return view('livewire.cluster.dashboard');
    }
}