<?php

namespace Softdown\Admin\Dashboard\Fields;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

/**
 * Base resource class
 */
class Select extends Basic{

  /**
   * Component name
   * @var string
   */
  public $component = "v-select";

  /**
   * Options of resource
   * @var string
   */
  public $options = [];

  /**
   * Excludes of resource
   * @var string
   */
  public $excludes = [];

  /**
   * Includes resource
   * @var string
   */
  public $include = [];

  /**
   * Props to select
   * @var string
   */
  public $props = [];

  /**
   * Is searchable
   * @var boolean
   */
  public $searchable = false;

  /**
   * Is refreshable
   * @var boolean
   */
  public $refreshable = false;

  /**
   * endpoint to retreive data
   * @var string
   */
  public $endpoint;

  /**
   * The value key
   * @var string
   */
  public $valueKey;

  /**
   * The title key
   * @var string
   */
  public $titleKey;

  /**
   * Is nullable
   * @var boolean
   */
  public $nullable = false;

  /**
   * Is multiple
   * @var boolean
   */
  public $multiple = false;

  /**
   * Limit if multiple
   * @var integer
   */
  public $limit;

  /**
   * Path of column
   * @var string
   */
  public $path;

  /**
   * Set resource options
   * @param array
   */
  public function options($options)
  {
    $this->options = $options;
    if(is_array($this->options)){
      foreach($this->options as $option){
        if(!$this->valueKey){
          if(isset($option["id"])){
            $this->valueKey = "id";
          }
          elseif(isset($option["value"])){
            $this->valueKey = "value";
          }
        }
        if(!$this->titleKey){
          if(isset($option["name"])){
            $this->titleKey = "name";
          }
        }
      }
    }
    return $this;
  }

  /**
   * Set resource translated options
   * @param array
   */
  public function translateOptions($options)
  {
    $formatedOptions = [];
    if($options && is_array($options)){
      foreach ($options as $option) {
        if(!$this->valueKey){
          if(isset($option["id"])){
            $this->valueKey = "id";
          }elseif(isset($option["value"])){
            $this->valueKey = "value";
          }
          elseif(isset($option["name"])){
            $this->valueKey = "name";
          }
        }
        if(!$this->titleKey){
          if(isset($option["name"])){
            $this->titleKey = "name";
          }
        }
        $formatedOption = [
          "name"  => ucfirst(is_array($option) ? __($option[$this->titleKey], "sd") : __($option, "sd")),
          "value" =>  is_array($option) ? $option[$this->valueKey] : $option
        ];
        $formatedOptions[] = $formatedOption;
      }
      $this->titleKey = "name";
      $this->valueKey = "value";
    }
    $this->options = $formatedOptions;
    return $this;
  }

  public function boolean()
  {
      $this->translateOptions([
        ["name" => __("No", "sd"), "value" => false],
        ["name" => __("Yes", "sd"), "value" => true]
      ]);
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

  /**
   * Set limit
   * @param integer
   */
  public function limit($limit = null)
  {
    $this->limit = $limit;
    return $this;
  }

  /**
   * Set excludes
   * @param mixed
   */
  public function excludes($excludes = null)
  {
    if(is_array($excludes)){
      $this->excludes = array_merge($this->excludes, $excludes);
    }
    elseif($excludes){
      $this->excludes[] = $excludes;
    }
    return $this;
  }

  /**
   * Set props
   * @param mixed
   */
  public function props($props = [])
  {
    if(is_array($props)){
      $this->props = array_merge($this->props, $props);
    }
    elseif($props){
      $this->props[] = $props;
    }
    return $this;
  }

  /**
   * Set valueKey
   * @param string
   */
  public function valueKey($valueKey)
  {
    $this->valueKey = $valueKey;
    return $this;
  }

  /**
   * Set titleKey
   * @param string
   */
  public function titleKey($titleKey)
  {
    $this->titleKey = $titleKey;
    return $this;
  }

  /**
   * Set searchable
   * @param string
   */
  public function searchable($searchable = true)
  {
    $this->searchable = $searchable;
    return $this;
  }

  /**
   * Set refreshable
   * @param string
   */
  public function refreshable($refreshable = true)
  {
    $this->refreshable = $refreshable;
    return $this;
  }

  /**
   * Set nullable
   * @param string
   */
  public function nullable($nullable = true)
  {
    $this->nullable = $nullable;
    return $this;
  }

  /**
   * Set multiple
   * @param string
   */
  public function multiple($multiple = true)
  {
    $this->multiple = $multiple;
    return $this;
  }

  public function render()
  {
    if(!$this->condition){
      return null;
    }
    $args = array_merge([
        "label"       =>  $this->label,
        "name"        =>  $this->name,
        "disabled"    =>  $this->disable,
        "modelValue"  =>  $this->value,
        "description" =>  $this->description,
        "options"     =>  $this->options,
        "nullable"    =>  $this->nullable,
        "multiple"    =>  $this->multiple,
        "endpoint"    =>  $this->endpoint,
        "valueKey"    =>  $this->valueKey,
        "titleKey"    =>  $this->titleKey,
        "searchable"  =>  $this->searchable,
        "refreshable" =>  $this->refreshable,
        "excludes"    =>  $this->excludes,
        "res"         =>  $this->props,
        "show"        =>  $this->show,
        "readonly"    =>  $this->readonly,
        "error"       =>  null
    ], $this->args);
    
    if(!empty($this->default)){
      $args["defaultValue"] = $this->default;
    }
    if(!empty($this->limit)){
      $args["limit"] = $this->limit;
    }
    return array_merge([
      "component" =>  $this->component,
      "args"      =>  $args
    ], $this->extra);

  }
}
