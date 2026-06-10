<?php

namespace App\Http\Livewire\Cluster;

use Livewire\Component;
use App\Traits\ActionTrait;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class ApplicationList extends Component
{
    use ActionTrait, AuthorizesRequests;

    public $status;

    public $type;

    public function mount()
    {
        $this->status = request()->query('status');

        $this->type = request()->query('type');
    }

    public function render()
    {
        return view('livewire.cluster.application-table', [
            'status' => $this->status,
            'type' => $this->type,
        ]);
    }
}