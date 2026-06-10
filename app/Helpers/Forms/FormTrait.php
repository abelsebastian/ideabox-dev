<?php

namespace App\Helpers\Forms;

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\TemporaryUploadedFile;

trait FormTrait{

  private static function json($filename){

    $d = Storage::get('forms/'.$filename);

    return collect(json_decode($d, true));
  }

  public static function fields($filename){

    $data = self::json($filename);
    
    return $data->map(fn($field) => self::generateField($field))->toArray();
  }

  public static function generateField($field){
    $fieldType = "Filament\\Forms\\Components\\".$field['field'];

    $fieldItem = ($fieldType)::make($field['id']??null);

    if(array_key_exists('children', $field)){
      $childs = collect($field['children']);
      $child_fields = $childs->map(fn($field) => self::generateField($field))->toArray();
      $fieldItem = $fieldItem->schema($child_fields);
    }

    if(array_key_exists('rules', $field)){
      $rules = collect($field['rules'])->map(function($item){
        if($item['type'] == "string") return $item['validator'];

        if($item['type'] == "class"){
          $classname = "App\\Rules\\".$item['validator'];
          return new $classname(...explode(',', $item['parameters']));
        }

      });

      $fieldItem = $fieldItem->rules($rules->toArray());
    }

    if(array_key_exists('required', $field) && $field['required'] === true){
      $fieldItem = $fieldItem->required();
    }

    if(array_key_exists('numeric', $field) && $field['numeric'] === true){
      $fieldItem = $fieldItem->numeric();
    }

    if(array_key_exists('disableAddingRows', $field) && $field['disableAddingRows'] === true){
      $fieldItem = $fieldItem->disableAddingRows();
    }

    if(array_key_exists('disableDeletingRows', $field) && $field['disableDeletingRows'] === true){
      $fieldItem = $fieldItem->disableDeletingRows();
    }

    if(array_key_exists('disableEditingKeys', $field) && $field['disableEditingKeys'] === true){
      $fieldItem = $fieldItem->disableEditingKeys();
    }

    if(array_key_exists('uuidFilename', $field) && $field['uuidFilename'] === true){
      $fieldItem = $fieldItem->getUploadedFileNameForStorageUsing(function (TemporaryUploadedFile $file): string {
        return (string) Str::of($file->getClientOriginalName())->slug()->prepend(Str::uuid())->append('.'.$file->getClientOriginalExtension());
      });
    }

    if(array_key_exists('image', $field) && $field['image'] === true){
      $fieldItem = $fieldItem->image();
    }

    if(array_key_exists('collapsible', $field)){
      $fieldItem = $fieldItem->collapsible($field['collapsible']);
    }

    if(array_key_exists('collapsed', $field)){
      $fieldItem = $fieldItem->collapsed($field['collapsed']);
    }

    if(array_key_exists('label', $field)){
      $fieldItem = $fieldItem->label($field['label']);
    }

    if(array_key_exists('type', $field)){
      $fieldItem = $fieldItem->type($field['type']);
    }

    if(array_key_exists('options', $field)){
      $fieldItem = $fieldItem->options($field['options']);
    }

    if(array_key_exists('hint', $field)){
      $fieldItem = $fieldItem->hint($field['hint']);
    }

    if(array_key_exists('helperText', $field)){
      $fieldItem = $fieldItem->helperText($field['helperText']);
    }

    if(array_key_exists('rows', $field)){
      $fieldItem = $fieldItem->rows($field['rows']);
    }

    if(array_key_exists('minItems', $field)){
      $fieldItem = $fieldItem->minItems($field['minItems']);
    }

    if(array_key_exists('maxItems', $field)){
      $fieldItem = $fieldItem->maxItems($field['maxItems']);
    }

    if(array_key_exists('defaultItems', $field)){
      $fieldItem = $fieldItem->defaultItems($field['defaultItems']);
    }

    if(array_key_exists('createItemButtonLabel', $field)){
      $fieldItem = $fieldItem->createItemButtonLabel($field['createItemButtonLabel']);
    }

    if(array_key_exists('keyLabel', $field)){
      $fieldItem = $fieldItem->keyLabel($field['keyLabel']);
    }

    if(array_key_exists('valueLabel', $field)){
      $fieldItem = $fieldItem->valueLabel($field['valueLabel']);
    }
    
    if(array_key_exists('default', $field)){
      $fieldItem = $fieldItem->default($field['default']);
    }

    if(array_key_exists('keyPlaceholder', $field)){
      $fieldItem = $fieldItem->keyPlaceholder($field['keyPlaceholder']);
    }

    if(array_key_exists('valuePlaceholder', $field)){
      $fieldItem = $fieldItem->valuePlaceholder($field['valuePlaceholder']);
    }

    if(array_key_exists('content', $field)){
      $fieldItem = $fieldItem->content($field['content']);
    }

    if(array_key_exists('acceptedFileTypes', $field)){
      $fieldItem = $fieldItem->acceptedFileTypes($field['acceptedFileTypes']);
    }
   
    if(array_key_exists('minSize', $field)){
      $fieldItem = $fieldItem->minSize($field['minSize']);
    }

    if(array_key_exists('maxSize', $field)){
      $fieldItem = $fieldItem->maxSize($field['maxSize']);
    }

    if(array_key_exists('disk', $field)){
      $fieldItem = $fieldItem->disk($field['disk']);
    }

    if(array_key_exists('placeholder', $field)){
      $fieldItem = $fieldItem->placeholder($field['placeholder']);
    }

    if(array_key_exists('description', $field)){
      $fieldItem = $fieldItem->description($field['description']);
    }

    if(array_key_exists('content', $field)){
      $fieldItem = $fieldItem->content($field['content']);
    }

    if(array_key_exists('directory', $field)){
      $n = Arr::last(explode("\\", static::class));
      $filename = Str::snake($n, '-');
      $fieldItem = $fieldItem->directory($field['directory']."/".$filename);
    }
    
    return $fieldItem;
  }

}