<?php

namespace Softdown\Admin\Dashboard\Fields;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

/**
 * Base resource class
 */
class Accordion extends Box{

    public function render()
    {
      if(!$this->condition){
        return null;
      }
      $args = [];
      if(!empty($this->events)){
        $args["events"] = $this->events;
      }
      if(!empty($this->emits)){
        $args["emits"] = $this->emits;
      }
      return array_merge([
        "component" =>  'v-accordion',
        "args"      =>  array_merge($args, $this->args),
        "slots"     =>  $this->slots,
      ], $this->extra);
    }

}
