<?php

namespace App\Traits;

trait UpdateItem {

  public function updateItem($id){
    $this->authorize($this->perm_prefix."update");
    redirect()->route($this->updateRoute, [$id]);
  }

}