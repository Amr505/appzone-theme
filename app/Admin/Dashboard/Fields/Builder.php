<?php

namespace Softdown\Admin\Dashboard\Fields;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly


/**
 * Builder class
 */
class Builder extends Basic{

    /**
     * Form arguments
     * @var array
     */
     public $args = [];

    /**
     * Box children
     * @var array
     */
     public $blocks = [];

    /**
     * Field id
     * @param string
     */
    static public function make($args = [], $def = null)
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
    public function blocks($blocks)
    {
      foreach($blocks as $children){
        $block = (new $children)->render();
        if(isset($block["fields"])){
            $fields = [];
            foreach($block["fields"] as $field){
                $fields[] = $field->render();
            }
            $block["fields"] = $fields;
        }
        $this->blocks[] = $block;
      }
      return $this;
    }

    /**
     * Set content slot
     * @param string $slot
     * @param array
     */
    public function content($blocks)
    {
      $this->blocks($blocks);
      return $this;
    }

    public function render()
    {
      if(!$this->condition){
        return null;
      }
      return array_merge([
        "component" =>  'v-builder',
        "args"      =>  array_merge([
          "placeholders" => $this->blocks,
          "modelValue"=>  get_meta('soft_builder.blocks'),
          "item"      => "",
          "name"      =>  "blocks",
        ], $this->args),
      ], $this->extra);
    }

}
