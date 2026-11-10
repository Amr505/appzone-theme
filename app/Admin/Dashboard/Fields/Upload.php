<?php

namespace Softdown\Admin\Dashboard\Fields;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

/**
 * Upload Class
 */
class Upload extends File{
  
  public function render()
  {
    if(!$this->condition){
      return null;
    }
    return array_merge([
      "component" =>  "v-upload",
      "args"      =>  array_merge([
        "label"     =>  $this->label,
        "name"      =>  $this->name,
        "multiple"  =>  $this->multiple,
        "fullPath"  =>  $this->abs,
        "modelValue"=>  $this->value,
        "event"     =>  $this->event,
        "error"     =>  null
      ], $this->args)
    ], $this->extra);
  }
}
