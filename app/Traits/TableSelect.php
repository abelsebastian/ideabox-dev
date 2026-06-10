<?php

namespace App\Traits;

trait TableSelect{

  public function selectedItems(){

    if( $this->selectedRowsQuery->count() > 0 ){
      return $this->selectedRowsQuery;
    }
    elseif( count($this->selected) > 0 ){
      return $this->query()->whereIn('_id', $this->selected);
    }
    else{
      return $this->query()->where('_id', '');
    }

  }

}
