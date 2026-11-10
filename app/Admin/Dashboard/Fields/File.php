<?php

namespace Softdown\Admin\Dashboard\Fields;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

/**
 * Base resource class
 */
class File extends Basic{

  /**
   * Multiple var
   * @var string
   */
  public $multiple = false;

  /**
   * Absolute path var
   * @var string
   */
  public $abs = true;

  /**
   * Event var
   * @var string
   */
  public $event = "addFile";

  /**
   * Set multiple field
   * @param string
   */
  public function multiple($multiple = true)
  {
    $this->multiple = $multiple;
    return $this;
  }

  /**
   * Set abs field
   * @param string
   */
  public function abs($abs = true)
  {
    $this->abs = $abs;
    return $this;
  }

  /**
   * Set event var
   * @param string
   */
  public function event($event = "addFile")
  {
    $this->event = $event;
    return $this;
  }

  public function render()
  {
    if(!$this->condition){
      return null;
    }
    return array_merge([
      "component" =>  "v-file",
      "args"      =>  array_merge([
        "label"     =>  $this->label,
        "name"      =>  $this->name,
        "multiple"  =>  $this->multiple,
        "fullPath"  =>  $this->abs,
        "modelValue"=>  $this->value,
        "event"     =>  $this->event,
        "error"     =>  null,
        "resdata"   =>  "string",
      ], $this->args)
    ], $this->extra);
  }
}
