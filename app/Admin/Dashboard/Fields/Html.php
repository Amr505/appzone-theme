<?php

namespace Softdown\Admin\Dashboard\Fields;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

/**
 * Html field class
 */
class Html extends Basic{

  /**
   * Size of editor
   * @var string
   */
  public $size = "default";

  /**
   * Set size of editor
   * @param string
   */
  public function size($size)
  {
    $this->size = $size;
    return $this;
  }

  public function render()
  {
    if(!$this->condition){
      return null;
    }
    return array_merge([
      "component" =>  "v-html",
      "args"      =>  [
        "label"     =>  $this->label,
        "type"      =>  "html",
        "name"      =>  $this->name,
        "modelValue"=>  $this->value,
        "readonly"  =>  $this->readonly,
        "show"      =>  $this->show,
        "size"      =>  $this->size
      ]
    ], $this->extra);
  }
}
