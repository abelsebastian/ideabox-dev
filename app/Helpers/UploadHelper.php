<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManagerStatic as Image;
use Illuminate\Support\Str;

class UploadHelper {
  public static function saveImage($image, $width, $height, $folder){

    $img = Image::make($image)->resize($width, $height, function($constraint){
      $constraint->aspectRatio();
    })->resizeCanvas($width, $height, 'center', false)->encode('png');

    $image_name = (string) Str::uuid().'.png';
    
    Storage::put($folder.'/'.$image_name, $img);

    return $image_name;

  }

  public static function cropImage($image, $width, $height, $folder){
    $img = Image::make($image);

    //resize to selected width and height
    $img = $img->resize($width, $height, function($constraint){
      $constraint->aspectRatio();
    });

    if($img->width() < $width){
      $img = $img->resize($width, null, function($constraint){
        $constraint->aspectRatio();
      });
    }

    if($img->height() < $height){
      $img = $img->resize(null, $height, function($constraint){
        $constraint->aspectRatio();
      });
    }

    $x = round(($img->width() - $width)/2);
    $y = round(($img->height() - $height)/2);

    $img = $img->crop($width, $height, $x, $y)->encode('png');;

    $image_name = (string) Str::uuid();
    
    Storage::put($folder.'/'.$image_name.'.png', $img->stream()->__toString());

    return $image_name;

  }

  public static function deleteOldFile($file, $folder){
    if(Storage::exists($folder.'/'.$file)){
      Storage::delete($folder.'/'.$file);
    }
  }

}