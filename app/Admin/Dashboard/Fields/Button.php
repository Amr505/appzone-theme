<?php

namespace Softdown\Admin\Dashboard\Fields;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

/**
 * Button field
 */
class Button extends Basic{

  /**
   * Path of resource
   * @var string
   */
  public $type = "rectangle";

  /**
   * Title of button
   * @var string
   */
  public $title;

  /**
   * Icon of button
   * @var string
   */
  public $icon;

  /**
   * Is spinnable
   * @var boolean
   */
  public $spin = false;

  /**
   * Set resource spin
   * @param string
   */
  public function spin($spin = true)
  {
    $this->spin = $spin;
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
   * Set field or column title
   * @param string
   */
  public function title($title, $trans = true)
  {
    $this->title = $trans ? ucfirst(__($title, "sd")) : $title;
    return $this;
  }

  /**
   * Set field or column title
   * @param string
   */
  public function text($text)
  {
    $this->title = $text;
    return $this;
  }

  public function render()
  {
    if(!$this->condition){
      return null;
    }
    $args = [
      "text"     =>  $this->label,
      "title"    =>  $this->title,
      "icon"     =>  $this->icon,
      "cls"      =>  $this->name,
      "type"     =>  $this->type,
      "disabled" =>  $this->disable,
      "events"   =>  $this->events,
    ];
    if($this->spin){
      $args["spin"] = true;
    }
    return array_merge([
      "component" =>  "v-button",
      "args"      =>  array_merge($args, $this->args),
    ], $this->extra);
  }
}
