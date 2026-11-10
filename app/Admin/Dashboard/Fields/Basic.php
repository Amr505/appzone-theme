<?php

namespace Softdown\Admin\Dashboard\Fields;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly


/**
 * Basic Field class
 */
abstract class Basic
{

  /**
   * Label or title of column
   * @var string
   */
  protected $label;

  /**
   * Placeholder or title of column
   * @var string
   */
  protected $placeholder;

  /**
   * value of column or field
   * @var string
   */
  protected $value;

  /**
   * Default value of field
   * @var mixed
   */
  protected $default;

  /**
   * Description of field
   * @var string
   */
  protected $description;

  /**
   * disable of column or field
   * @var string
   */
  protected $disable = false;

  /**
   * readonly of column or field
   * @var string
   */
  protected $readonly = false;

  /**
   * required of column or field
   * @var string
   */
  protected $required = false;

  /**
   * condition of column or field
   * @var string
   */
  protected $condition = true;

  /**
   * Name of field
   * @var string
   */
  protected $name;

  /**
   * ID of field
   * @var string
   */
  protected $id;

  /**
   * Component nqme
   * @var string
   */
  protected $component;

  /**
   * Type of field
   * @var string
   */
  protected $type = "text";

  /**
   * Index of field
   * @var string
   */
  protected $index;

  /**
   * Resetable
   * @var boolean
   */
  protected $resetable = true;

  /**
   * Permission to check
   * @var string
   */
  protected $permission = null;

  /**
   * Direction var
   * @var string
   */
  protected $direction;

  /**
   * Role to check
   * @var string
   */
  protected $role = null;

  /**
   * Add extra options
   * @var array
   */
  protected $extra = [];

  /**
   * Add extra args
   * @var array
   */
  public $args = [];

  /**
   * show
   * @var array
   */
  protected $show = [];

  /**
   * events of button
   * @var string
   */
  public $events = [];
  
  /**
   * emits of button
   * @var string
   */
  public $emits = [];

  function __construct(){}

  /**
   * @param string
   */
  static public function make($name, $def = null)
  {
    $instance = new static;
    $instance->name = $name;
    $instance->label($name);
    $instance->default = $def;
    $instance->value($instance->attribute($name, null, $def));
    return $instance;
  }

  /**
   * Set field or column $type
   * @param string
   */
  public function type($type)
  {
    $this->type = $type;
    if($type === "hidden"){
      $this->disable();
    }
    return $this;
  }

  /**
   * Set field or column $direction
   * @param string
   */
  public function direction($direction)
  {
    $this->direction = $direction;
    return $this;
  }

  /**
   * Set field description
   * @param string
   */
  public function description($description)
  {
    $this->description = $description;
    return $this;
  }

  /**
   * show or hide dield
   * @param string
   */
  public function show($show)
  {
    $this->show = $show;
    return $this;
  }

  /**
   * Reset the field value
   * @param boolean
   */
  public function resetable($reset = true)
  {
    $this->resetable = $reset;
    return $this;
  }

  /**
   * Set field or column label
   * @param string
   */
  public function label($label, $trans = true, $number = null)
  {
    $number = is_null($number) ? (is_rtl() ? 1 : 0) : $number;
    if(!$trans){
      $this->label = $label;
    }else{
      $props = explode('.',  $label ?? "");
      $prop = array_pop($props);
      $prop = str_replace("_", "-", $prop);
      $this->label = $trans && $prop ? ucfirst(__($prop, "sd")) : $prop;
    }
    return $this;
  }

  /**
   * Set field or column label
   * @param string
   */
  public function plural($label, $number = -3)
  {
    $this->label($label, true, $number);
    return $this;
  }

  /**
   * Set field or column placeholder
   * @param string
   */
  public function placeholder($placeholder, $trans = false)
  {
    $this->placeholder = $trans && $placeholder ? ucfirst(__($placeholder, "sd")) : $placeholder;
    return $this;
  }

  /**
   * Set field or column index
   * @param string
   */
  public function index($index)
  {
    $this->index = $index;
    return $this;
  }

  /**
   * Set field or column index
   * @param string
   */
  public function id($id)
  {
    $this->id = $id;
    return $this;
  }

  /**
   * Set condition to show or hide field
   * @param string
   */
  public function if($value)
  {
    $this->condition = $value == true;
    return $this;
  }

  /**
   * Set field or column value
   * @param string
   */
  public function value($value)
  {
    $this->value = $value;
    return $this;
  }

  /**
   * @param mixed
   * @param mixed
   * @param mixed
   * @return mixed
   */
  public function attribute($props = null, $data = null, $def = null)
  {
    global $soft_data;
    $data = $data ?? $soft_data;
    $props = is_array($props) ? $props : explode('.',  $props ?? $this->name);
    $prop = array_shift($props);
    if(isset($data[$prop])){
      if(empty($props)){
        return $data[$prop];
      }
      return $this->attribute($props, $data[$prop], $def);
    }
    return $def;
  }

  /**
   * Set field or column role
   * @param string
   */
  public function role($role)
  {
    $this->role = $role;
    return $this;
  }

  /**
   * Set field or column permission
   * @param string
   */
  public function permission($permission)
  {
    $this->permission = $permission;
    return $this;
  }

  /**
   * Set field or column disable
   * @param string
   */
  public function disable($disable = true)
  {
    $this->disable = $disable;
    return $this;
  }

  /**
   * Set field or column readonly
   * @param string
   */
  public function readonly($readonly = true)
  {
    $this->readonly = $readonly;
    return $this;
  }

  /**
   * Set field or column required
   * @param string
   */
  public function required($required = true)
  {
    $this->required = $required;
    return $this;
  }

  public function extra($options = [])
  {
    $this->extra = $options;
    return $this;
  }

  public function args($options = [])
  {
    $this->args = array_merge($this->args, $options);
    return $this;
  }

  public function isVisible() : bool
  {
    return true;
  }

  /**
   * Set resource emitts
   * @param string
   */
  public function events($events = [])
  {
    $this->events = array_merge($events, $this->events);
    return $this;
  }

  /**
   * Set resource emitts
   * @param string
   */
  public function emits($emits = [])
  {
    $this->emits = array_merge($emits, $this->emits);
    return $this;
  }

  /**
   * Get name of the component
   * @return string
   */
  public function getComponentName()
  {
    if($this->component){
      return $this->component;
    }
    else{
      $clsName = (new \ReflectionClass($this))->getShortName();
      $this->component = "v-" . strtolower($clsName);
    }
    return $this->component;
  }

  public function render()
  {
    if(!$this->condition){
      return null;
    }
    return array_merge([
      "label"     =>  $this->label,
      "name"      =>  $this->name,
      "value"     =>  $this->value,
    ], $this->extra);
  }
}
