<?php

namespace Softdown\Admin\Dashboard\Fields;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

/**
 * Table class
 */
class Table extends Basic{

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
        $this->slots[$name][] = $field->render();
      }
      return $this;
    }

    public function render()
    {
      if(!$this->condition){
        return null;
      }
      return array_merge([
        "component" =>  'v-table',
        "args"      =>  $this->args,
        "slots"     =>  $this->slots,
      ], $this->extra);
    }

}
