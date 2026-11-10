<?php

namespace Softdown\Admin\Dashboard\Fields;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

/**
 * Textarea class
 */
class Textarea extends Basic{

  /**
   * Number of textarea rows
   * @var string
   */
  public $rows = 3;

  /**
   * Is countable
   * @var boolean
   */
  public $countable = false;

  /**
   * Is copiable
   * @var boolean
   */
  public $copiable = false;

  /**
   * Set resource countable
   * @param string
   */
  public function countable($countable = true)
  {
    $this->countable = $countable;
    return $this;
  }

  /**
   * Set resource copiable
   * @param string
   */
  public function copiable($copiable = true)
  {
    $this->copiable = $copiable;
    return $this;
  }

  /**
   * Set textarea rows
   * @param string
   */
  public function rows($rows)
  {
    $this->rows = $rows;
    return $this;
  }

  public function render()
  {
    if(!$this->condition){
      return null;
    }
    return array_merge([
      "component" =>  "v-textarea",
      "args"      =>  array_merge([
        "label"     =>  $this->label,
        "name"      =>  $this->name,
        "type"      =>  $this->type,
        "disabled"  =>  $this->disable,
        "modelValue"=>  $this->value,
        "rows"      =>  $this->rows,
        "countable" =>  $this->countable,
        "copiable"  =>  $this->copiable,
        "readonly"  =>  $this->readonly,
        "description"=>  $this->description,
        "placeholder"=>  $this->placeholder,
        "show"      =>  $this->show,
        "error"     =>  null,
        "dir"       =>  $this->direction
      ], $this->args)
    ], $this->extra);
  }
}
