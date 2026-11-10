<?php

namespace Softdown\Admin\Dashboard\Fields;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly


/**
 * Base resource class
 */
class Form extends Basic{

    /**
     * Form arguments
     * @var array
     */
     public $args = [];

    /**
     * Box children
     * @var array
     */
     public $childrens = [];

     /**
      * endpoint to submit data
      * @var string
      */
     public $endpoint;

    /**
     * Field id
     * @param string
     */
    static public function make($name = "item", $args = [], $def = null)
    {
      $instance = new static;
      $instance->args = $args;
      $instance->endpoint = admin_url('admin-ajax.php');
      $instance->name = $name;
      return $instance;
    }

    /**
     * Set content slot
     * @param string $slot
     * @param array
     */
    public function childrens($childrens)
    {
      foreach($childrens as $children){
        $render = $children->render();
        if(!empty($render) && $children->isVisible()){
          $this->childrens[] = $render;
        }
      }
      return $this;
    }

    /**
     * Set content slot
     * @param string $slot
     * @param array
     */
    public function content($childrens)
    {
      $this->childrens($childrens);
      return $this;
    }

    /**
     * Set endpoint
     * @param string
     */
    public function endpoint($endpoint)
    {
      $this->endpoint = $endpoint;
      return $this;
    }

    public function render()
    {
      if(!$this->condition){
        return null;
      }
      $args = [
        "elements"  => $this->childrens,
        "modelValue"=>  $this->value,
        "item"      => "",
        "endpoint"  =>  $this->endpoint,
        "name"      =>  $this->name,
      ];
      if(!empty($this->events)){
        $args["events"] = $this->events;
      }
      if(!empty($this->id)){
        $args["id"] = $this->id;
      }
      return array_merge([
        "component" =>  'v-form',
        "args"      =>  array_merge($args, $this->args),
      ], $this->extra);
    }

}
