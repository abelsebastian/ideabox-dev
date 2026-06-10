<?php

namespace App\Http\Livewire\Cluster;

use App\Helpers\Forms\ViewForm;
use App\Models\Application;
use Livewire\Component;

class ApplicationShow extends Component
{
    public Application $application;
    public $fields = [];

    public function mount($application, $code = null)
    {
        if ($code) {
            if ($application->application->code != $code) return abort(403);
        }

        $profile_fields = ViewForm::profile('profile-view.json');
        $form_fields = ViewForm::fields($application->form);

        $this->fields = $profile_fields->merge($form_fields);
    }

    public function render()
    {
        return view('livewire.cluster.application-view');
    }
}