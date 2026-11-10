<?php

namespace Softdown\Admin\Dashboard\Fields;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

/**
 * Alert field class
 */
class Alert extends Basic{

  /**
   * alert level
   * @var string
   */
  public $level = "success";

  /**
   * Alert message
   * @var string
   */
  public $body = null;

  /**
   * Set alert level
   * @param string
   */
  public function level($level)
  {
    $this->level = $level;
    return $this;
  }

  /**
   * Set alert message
   * @param string
   */
  public function body($body)
  {
    $this->body = $body;
    return $this;
  }

  public function render()
  {
    if(!$this->condition){
      return null;
    }
    return array_merge([
      "component" =>  "v-alert",
      "args"      =>  array_merge([
        "level"     =>  $this->level,
        "name"      =>  $this->name,
        "modelValue"=>  $this->value,
        "body"      =>  $this->body
      ], $this->args)
    ], $this->extra);
  }
}
