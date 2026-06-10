<?php

namespace App\Helpers\Forms;

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ViewForm{

  private static function json($filename){
    $d = Storage::get('forms/'.$filename);
    return collect(json_decode($d, true));
  }

  public static function profile($file = 'profile.json'){
    $data = self::json($file);

    return $data;
  }

  public static function fields($slug){
    $data = self::json($slug);

    return $data;
  }

}