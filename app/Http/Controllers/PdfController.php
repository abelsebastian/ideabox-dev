<?php

namespace App\Http\Controllers;

use App\Helpers\Forms\ViewForm;
use App\Models\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use niklasravnsborg\LaravelPdf\Facades\Pdf as PDF;

class PdfController extends Controller
{
    public function download(Application $application){
        $profile_fields = ViewForm::profile();
        $form_fields = ViewForm::fields($application->form);
        $fields = $profile_fields->merge($form_fields);

        // return view('playbook', [
        //     'fields' => $fields,
        //     'application' => $application
        // ]);

        $pdf = PDF::loadView('playbook', [
            'fields' => $fields,
            'application' => $application
        ]);
      
        return $pdf->stream();
    }
}
