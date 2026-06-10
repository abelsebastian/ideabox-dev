<?php

namespace App\Http\Controllers;

use App\Helpers\Forms\ViewForm;
use App\Models\Application;
use Illuminate\Http\Request;

class SubmissionController extends Controller
{
    public function view(Application $application){

        $profile_fields = ViewForm::profile();
    
        $form_fields = ViewForm::fields($application->form);

        $fields = $profile_fields->merge($form_fields);

        return view('application-view', [
            'fields' => $fields,
            'application' => $application
        ]);

    }
}
