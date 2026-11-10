<?php

namespace Softdown\Admin\Dashboard\Fields;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

/**
 * Route field class
 */
class Path extends Basic{

  /**
   * component of route
   * @var string
   */
  public $component;

  /**
   * hidden from sidebar
   * @var string
   */
  public $hidden = false;

  /**
   * Subs routes of route
   * @var string
   */
  public $subs = [];

  /**
   * Appends to query
   * @var string
   */
  public $appends = [];

  /**
   * filters of routes
   * @var string
   */
  public $filters = [];

  /**
   * Relations of route
   * @var string
   */
  public $with = [];

  /**
   * Icon of column
   * @var string
   */
  public $icon;

  /**
   * Path of column
   * @var string
   */
  public $path;

  /**
   * Set basic
   * @param string
   * @param mixed
   * @return instance
   */
  static public function make($path, $def = null)
  {
    $instance = new static;
    $instance->path = $path;
    $instance->id = $path;
    $instance->label($path);
    return $instance;
  }

  /**
   * Set field or column id
   * @param string
   */
  public function id($id)
  {
    $this->id = $id;
    return $this;
  }

  /**
   * Set field or column path
   * @param string
   */
  public function path($path)
  {
    $this->path = $path;
    return $this;
  }

  /**
   * Set field or column icon
   * @param string
   */
  public function icon($icon)
  {
    $this->icon = $icon;
    return $this;
  }

  /**
   * Set field or column appends
   * @param string
   */
  public function with($with)
  {
    $this->with = $with;
    return $this;
  }

  /**
   * Set field or column appends
   * @param string
   */
  public function appends($appends)
  {
    $this->appends = $appends;
    return $this;
  }

  /**
   * Set field or column filters
   * @param string
   */
  public function filters($filters)
  {
    $this->filters = $filters;
    return $this;
  }

  /**
   * Set field or column subs
   * @param string
   */
  public function subs($subs)
  {
    $this->subs = array_filter($subs, function($sub){
      if(!is_array($sub)){
        return $sub->isVisible();
      }
      return true;
    });
    return $this;
  }

  /**
   * Set field or column component
   * @param string
   */
  public function component($component)
  {
    $this->component = $component;
    return $this;
  }

  /**
   * Set field or column hidden
   * @param string
   */
  public function hidden($hidden = true)
  {
    $this->hidden = $hidden;
    return $this;
  }

  private function getComponent()
  {
    if($this->component){
      return $this->component;
    }
    if(str_contains($this->path, "create") || str_contains($this->path, "edit") || str_contains($this->path, "translate")){
      return "Create";
    }
    return "Index";
  }

  public function render()
  {
    if(!$this->condition){
      return null;
    }
    return array_merge([
      "title"     =>  $this->label,
      "path"      =>  $this->path,
      "id"        =>  $this->id,
      "icon"      =>  $this->icon,
      "subs"      =>  $this->subs,
      "appends"   =>  $this->appends,
      "filters"   =>  $this->filters,
      "with"      =>  $this->with,
      "index"     =>  $this->index,
      "component" =>  $this->getComponent(),
      "hidden"    =>  $this->hidden
    ], $this->extra);
  }
}
