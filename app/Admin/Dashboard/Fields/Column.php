<?php

namespace Softdown\Admin\Dashboard\Fields;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

/**
 * Base resource class
 */
class Column extends Basic
{

  /**
   * component of column
   * @var string
   */
  public $component = "v-text";

  /**
   * Align of column
   * @var string
   */
  public $align = "right";

  /**
   * Width of column
   * @var string
   */
  public $width = null;

  /**
   * Column visibility option
   * @var boolean
   */
  public $optional = false;

  /**
   * Column sort option
   * @var boolean
   */
  public $sortable = false;

  /**
   * Field id
   * @param string
   */
  static public function make($name, $def = null)
  {
    $instance = new static;
    $instance->name = $name;
    $instance->label($name);
    $instance->value($instance->attribute($name, null, $def));
    $instance->align = is_rtl() ? "right" : "left";
    return $instance;
  }

  /**
   * Set field or column type
   * @param string
   */
  public function type($type)
  {
    $this->type = $type;
    return $this;
  }

  /**
   * Set field or column component
   * @param string
   */
  public function component($component)
  {
    $this->component = $component;
    return $this;
  }

  /**
   * Set field or column align
   * @param string
   */
  public function align($align)
  {
    $this->align = $align;
    return $this;
  }

  /**
   * Set field or column width
   * @param string
   */
  public function width($width)
  {
    $this->width = $width;
    return $this;
  }

  /**
   * Set field or column optional
   * @param string
   */
  public function optional()
  {
    $this->optional = true;
    return $this;
  }

  /**
   * Set field or column sortable
   * @param string
   */
  public function sortable()
  {
    $this->sortable = true;
    return $this;
  }

  public function render()
  {
    if(!$this->condition){
      return null;
    }
    return array_merge([
      "label"     =>  $this->label,
      "name"      =>  $this->name,
      "type"      =>  $this->type,
      "align"     =>  $this->align,
      "sortable"  =>  $this->sortable,
      "optional"  =>  $this->optional,
      "width"     =>  $this->width,
      "value"     =>  $this->value,
      "component" =>  $this->component,
    ], $this->extra);
  }
}
