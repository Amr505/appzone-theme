<?php

namespace Softdown\Admin\Dashboard\Fields;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

/**
 * Base resource class
 */
class Box extends Basic{

    /**
     * Box arguments
     * @var array
     */
     public $args = [];

    /**
     * Box slots
     * @var array
     */
     public $slots = [];

    /**
     * Field id
     * @param string
     */
    static public function make($args, $def = null)
    {
      $instance = new static;
      $instance->args = $args;
      return $instance;
    }

    /**
     * Set content slot
     * @param string $slot
     * @param array
     */
    public function slot($name = "content", $fields = [])
    {
      foreach($fields as $field){
        $render = $field->render();
        if(!empty($render) && $field->isVisible()){
          $this->slots[$name][] = $render;
        }
      }
      return $this;
    }

    public function render()
    {
      if(!$this->condition){
        return null;
      }
      $args = [];
      if(!empty($this->events)){
        $args["events"] = $this->events;
      }
      if(!empty($this->emits)){
        $args["emits"] = $this->emits;
      }
      return array_merge([
        "component" =>  'v-box',
        "args"      =>  array_merge($args, $this->args),
        "slots"     =>  $this->slots,
      ], $this->extra);
    }

}
