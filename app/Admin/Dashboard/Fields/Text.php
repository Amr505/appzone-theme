<?php

namespace Softdown\Admin\Dashboard\Fields;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

/**
 * Text Class
 */
class Text extends Link{

  public function render()
  {
    if(!$this->condition){
      return null;
    }
    return array_merge([
      "component" =>  "v-text",
      "args"      =>  array_merge([
        "modelValue"=>  $this->value,
        "style"     =>  array_merge([
          "fontSize"  =>  $this->size . (!is_integer($this->size) ? "" : "px"),
          "color"     =>  $this->color,
          "textAlign" =>  $this->align
        ], $this->style)
      ], $this->args)
    ], $this->extra);
  }
}
