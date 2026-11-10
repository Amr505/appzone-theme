<?php

namespace Softdown\Admin\Dashboard\Fields;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

/**
 * Editor field class
 */
class Editor extends Basic{

  /**
   * Language of editor
   * @var string
   */
  public $language = "ar";

  /**
    * Directon of editor
    * @var string
    */
  public $directionality = "rtl";

  /**
   * Size of editor
   * @var string
   */
  public $size = "default";

  /**
   * Set size of editor
   * @param string
   */
  public function size($size)
  {
    $this->size = $size;
    return $this;
  }

  /**
   * Set directionality of editor
   * @param string
   */
  public function directionality($directionality)
  {
    $this->directionality = $directionality;
    return $this;
  }

  /**
   * Set language of editor
   * @param string
   */
  public function language($language)
  {
    $this->language = $language;
    $this->directionality = $language == "ar" ? "rtl" : "ltr";
    return $this;
  }

  public function render()
  {
    if(!$this->condition){
      return null;
    }
    return array_merge([
      "component" =>  "v-editor",
      "args"      =>  [
        "label"     =>  $this->label,
        "name"      =>  $this->name,
        "modelValue"=>  $this->value,
        "size"      =>  $this->size,
        "directionality"  =>  $this->directionality,
        "language"  =>  $this->language
      ]
    ], $this->extra);
  }
}
