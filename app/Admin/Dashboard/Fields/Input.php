<?php

namespace Softdown\Admin\Dashboard\Fields;

if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Input resource class
 */
class Input extends Basic{

  public function render()
  {
    if(!$this->condition){
      return null;
    }
    $args = array_merge([
      "label"     =>  $this->label,
      "name"      =>  $this->name,
      "type"      =>  $this->type,
      "disabled"  =>  $this->disable,
      "readonly"  =>  $this->readonly,
      "show"      =>  $this->show,
      "modelValue"=>  $this->value,
      "key"       =>  soft_rand(10),
      "dir"       =>  $this->direction,
      "error"     =>  null
    ], $this->args);
    if($this->placeholder){
      $args["placeholder"] = $this->placeholder;
    }
    if($this->required){
      $args["required"] = $this->required;
    }
    if($this->description){
      $args["description"] = $this->description;
    }
    if(!empty($this->events)){
      $args["events"] = $this->events;
    }
    if(!empty($this->default)){
      $args["defaultValue"] = $this->default;
    }
    if($this->resetable){
      $args["resetable"] = $this->resetable;
    }
    return array_merge([
      "component" =>  $this->getComponentName(),
      "args"      =>  $args
    ], $this->extra);
  }
}
