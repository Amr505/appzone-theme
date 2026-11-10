<?php

namespace Softdown\Admin\Dashboard\Fields;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

/**
 * Base resource class
 */
class Slug extends Basic{

  /**
   * Path of resource
   * @var string
   */
  public $path;

  /**
   * Direction var
   * @var string
   */
  protected $direction = "ltr";

  /**
   * Set resource path
   * @param string
   */
  public function path($path)
  {
    $this->path = $path;
    return $this;
  }

  public function render()
  {
    if(!$this->condition){
      return null;
    }
    $args = array_merge([
      "label"     =>  $this->label,
      "name"      =>  $this->name,
      "value"     =>  $this->value,
      "disabled"  =>  $this->disable,
      "modelValue"=>  $this->value,
      "rootPath"  =>  $this->path,
      "direction" =>  $this->direction,
      "error"     =>  null,
    ], $this->args);
    
    if($this->description){
      $args["description"] = $this->description;
    }
    return array_merge([
      "component" =>  "v-slug",
      "args"      =>  $args
    ], $this->extra);
  }
}
