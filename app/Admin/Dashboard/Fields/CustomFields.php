<?php

namespace Softdown\Admin\Dashboard\Fields;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

/**
 * Base resource class
 */
class CustomFields extends Basic{

  public function render()
  {
    if(!$this->condition){
      return null;
    }
    $args = [
      "label"     =>  $this->label,
      "name"      =>  $this->name,
      "disabled"  =>  $this->disable,
      "modelValue"=>  $this->value,
      "error"     =>  null,
    ];
    return array_merge([
      "component" =>  "v-custom-fields",
      "args"      =>  $args
    ], $this->extra);
  }
}
