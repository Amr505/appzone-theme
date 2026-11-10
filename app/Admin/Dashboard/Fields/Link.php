<?php

namespace Softdown\Admin\Dashboard\Fields;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

/**
 * Base resource class
 */
class Link extends Path{
  /**
   * Size of icon
   * @var string
   */
  public $size = 13;

  /**
   * align of icon
   * @var string
   */
  public $align = "center";

  /**
   * Color of icon
   * @var string
   */
  public $color = null;

  /**
   * Add extra style
   * @var array
   */
  public $style = [];

  /**
   * Set color of icon
   * @param string
   */
  public function color($color)
  {
    $this->color = $color;
    return $this;
  }

  /**
   * Set size of icon
   * @param string
   */
  public function size($size)
  {
    $this->size = $size;
    return $this;
  }

  /**
   * Set align of icon
   * @param string
   */
  public function align($align)
  {
    $this->align = $align;
    return $this;
  }

  public function style($options = [])
  {
    $this->style = $options;
    return $this;
  }

  public function render()
  {
    if(!$this->condition){
      return null;
    }
    return array_merge([
      "component" =>  "v-link",
      "args"      =>  array_merge([
        "label"     =>  $this->label,
        "name"      =>  $this->name,
        "path"      =>  $this->path,
        "disabled"  =>  $this->disable,
        "style"     =>  array_merge([
          "fontSize"  =>  $this->size . (!is_integer($this->size) ? "" : "px"),
          "color"     =>  $this->color,
          "textAlign" =>  $this->align
        ], $this->style)
      ], $this->args)
    ], $this->extra);
  }
}
