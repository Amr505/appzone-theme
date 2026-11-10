<?php

namespace Softdown\Admin\Dashboard\Fields;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

/**
 * Base resource class
 */
class Action extends Basic{

    /**
     * Field id
     * @param string
     */
    static public function make($name, $def = null)
    {
      $instance = new static;
      $instance->name = $name;
      $instance->label($name);
      return $instance;
    }
}
