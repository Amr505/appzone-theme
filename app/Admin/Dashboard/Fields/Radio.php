<?php

namespace Softdown\Admin\Dashboard\Fields;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

/**
 * Radio field class
 */
class Radio extends Select{

  /**
   * Component name
   * @var string
   */
  public $component = "v-radio";


  public function render()
  {
    if(!$this->condition){
      return null;
    }
    return array_merge([
      "component" =>  $this->component,
      "args"      =>  array_merge([
        "label"     =>  $this->label,
        "name"      =>  $this->name,
        "disabled"  =>  $this->disable,
        "modelValue"=>  $this->value,
        "options"   =>  $this->options,
        "nullable"  =>  $this->nullable,
        "multiple"  =>  $this->multiple,
        "endpoint"  =>  $this->endpoint,
        "valueKey"  =>  $this->valueKey,
        "titleKey"  =>  $this->titleKey,
        "searchable"=>  $this->searchable,
        "excludes"  =>  $this->excludes,
        "error"     =>  null
      ], $this->args)
    ], $this->extra);
  }
}
