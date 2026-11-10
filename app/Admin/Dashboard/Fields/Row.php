<?php

namespace Softdown\Admin\Dashboard\Fields;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

/**
 * Base resource class
 */
class Row extends Basic{

    /**
     * Box arguments
     * @var array
     */
     public $args = [];

    /**
     * Box children
     * @var array
     */
     public $children = [];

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
    public function children($childrens)
    {
      foreach($childrens as $children){
        $render = $children->render();
        if(!empty($render) && $children->isVisible()){
          $this->children[] = $render;
        }
      }
      return $this;
    }

    public function render() : ?array
    {
      if(!$this->condition){
        return null;
      }
      return array_merge([
        "component" =>  'div',
        "args"      =>  $this->args,
        "children"     =>  $this->children,
      ], $this->extra);
    }

}
