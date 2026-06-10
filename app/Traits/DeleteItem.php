<?php

namespace App\Traits;

use Jantinnerezo\LivewireAlert\LivewireAlert;

trait DeleteItem {

  use LivewireAlert;

  public $idToDelete;

  public function deleteItem($id){

    $this->authorize($this->perm_prefix."delete");

    $this->idToDelete = $id;

    $this->confirm("Are You Sure?", [
      'onConfirmed' => 'confirmDelete',
      'onCancelled' => 'cancelDelete'
    ]);
  }

  public function confirmDelete(){
    $item = $this->className::byHash($this->idToDelete);
    $item->delete();

    $this->alert('success', class_basename($this->className).' deleted succssfully');
  }

  public function cancelDelete(){
    $this->idToDelete = '';
  }

}