<?php

namespace Softdown\Admin\Dashboard\Fields;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

/**
 * Template field class
 */
class Template extends Select{

  /**
   * Size of preview
   * @var string
   */
  public $size = "medium";

  /**
   * Component name
   * @var string
   */
  public $component = "v-template";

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
      "component" =>  $this->component,
      "args"      =>  array_merge([
        "label"     =>  $this->label,
        "name"      =>  $this->name,
        "disabled"  =>  $this->disable,
        "modelValue"=>  $this->value,
        "options"   =>  $this->options,
        "size"      =>  $this->size,
        "error"     =>  null
      ], $this->args)
    ], $this->extra);
  }
}
