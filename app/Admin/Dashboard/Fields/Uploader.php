<?php

namespace Softdown\Admin\Dashboard\Fields;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

/**
 * Uploader field class
 */
class Uploader extends Basic{

  public function render()
  {
    if(!$this->condition){
      return null;
    }
    return array_merge([
      "component" =>  "v-uploader",
      "args"      => array_merge([
        "fieldName" => $this->name
      ], $this->args)
    ], $this->extra);
  }
}
