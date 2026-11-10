<?php

namespace Softdown\Admin\Dashboard\Fields;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly


/**
 * Node class
 */
class Node extends Form{   

  /**
   * Field id
   * @param string
   */
  static public function make($name = null, $args = [], $def = null)
  {
    $instance = new static;
    $instance->name = $name;
    $instance->args = $args;
    return $instance;
  }
    
  public function render()
  {
    if(!$this->condition){
      return null;
    }
    return array_merge([
      "component" =>  $this->name,
      "args"      =>  array_merge([
        "childrens"   => $this->childrens
      ], $this->args),
    ], $this->extra);
  }

}
