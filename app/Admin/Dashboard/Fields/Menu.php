<?php

namespace Softdown\Admin\Dashboard\Fields;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly


/**
 * Menu class
 */
class Menu extends Form{   

    
  public function render()
  {
    if(!$this->condition){
      return null;
    }
    return array_merge([
      "component" =>  $this->getComponentName(),
      "args"      =>  array_merge([
        "childrens"   => $this->childrens
      ], $this->args),
    ], $this->extra);
  }

}
