<?php

namespace Softdown\Admin\Dashboard\Fields;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

/**
 * List field class
 */
class ItemsList extends Basic{


  /**
   * Box arguments
   * @var array
   */
   public $args = [];

  /**
   * List fields
   * @var array
   */
   public $fields = [];

  /**
   * List columns
   * @var array
   */
   public $columns = [];

   /**
    * Key var
    * @var string
    */
   public $key = "id";

   /**
    * duplicable of column or field
    * @var string
    */
   public $duplicable = false;

   /**
    * uniquable of column or field
    * @var string
    */
   public $uniquable = null;

  /**
   * Set fields form
   * @param array $fields
   */
  public function fields($fields)
  {
    foreach($fields as $field){
      $render = $field->render();
      if(!empty($render) && $field->isVisible()){
        $this->fields[] = $render;
      }
    }
    return $this;
  }

 /**
  * Set columns
  * @param array $columns
  */
 public function columns($columns)
 {
    foreach($columns as $column){
      $render = $column->render();
      if(!empty($render) && $column->isVisible()){
        $this->columns[] = $render;
      }
    }
    return $this;
 }

 /**
  * Set key var
  * @param string
  */
 public function key($key = "id")
 {
   $this->key = $key;
   return $this;
 }

 /**
  * Set field or column duplicable
  * @param string
  */
 public function duplicable($duplicable = true)
 {
   $this->duplicable = $duplicable;
   return $this;
 }

 /**
  * Set field or column uniquable
  * @param string
  */
 public function uniquable($uniquable = null)
 {
   $this->uniquable = $uniquable;
   return $this;
 }

  public function render()
  {
    if(!$this->condition){
      return null;
    }
    $args = [
      "keyable"   =>  $this->key,
      "label"     =>  $this->label,
      "name"      =>  $this->name,
      "disabled"  =>  $this->disable,
      "duplicable"=>  $this->duplicable,
      "uniquable"    =>  $this->uniquable,
      "modelValue"=>  $this->value,
      "fields"    =>  $this->fields,
      "columns"   =>  $this->columns,
    ];
    if(!empty($this->emits)){
      $args["emits"] = $this->emits;
    }
    if(!empty($this->default)){
      $args["defaultValue"] = $this->default;
    }
    return array_merge([
      "component" =>  "v-list",
      "args"      =>  array_merge($args, $this->args)
    ], $this->extra);
  }
}
