<?php

namespace Softdown\Admin\Dashboard\Fields;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

/**
 * Editor field class
 */
class Code extends Basic{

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
      "component" =>  "v-code",
      "args"      =>  [
        "label"     =>  $this->label,
        "name"      =>  $this->name,
        "modelValue"=>  $this->value,
        "size"      =>  $this->size
      ]
    ], $this->extra);
  }
}
