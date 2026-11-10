<?php

namespace Softdown\Admin\Dashboard\Helpers;

if ( ! defined( 'ABSPATH' ) ) exit;

class MetaboxForm extends Form{

    protected $form;

    protected static $instance;

    protected $optionName;

    protected $post_id;

    public function __construct($optionName = null, $id = null, $exclude = [])
    {
        $this->post_id = $id;
        $this->exclude = $exclude;
        if($optionName){
            $this->optionName = $optionName;
            $this->fresh();
        }
    }

    public function fresh($optionName = null, $id = null)
    {
        if($optionName && $id){
            $this->optionName = $optionName;
            $this->post_id = $id;
        }
        global $soft_data;
        if($this->optionName && $this->post_id){
            $this->form = get_post_meta($this->post_id, $this->optionName, true);
        }
        elseif($soft_data){
            $this->form = $soft_data;
        }
        $soft_data = $this->form;
        return $this;
    }

    public function save($data = null)
    {
        if(!$this->post_id && ($data && $data["id"])){
            $this->post_id = $data["id"];
        }
        if($this->optionName){
            delete_post_meta($this->post_id, $this->optionName);
            add_post_meta($this->post_id, $this->optionName,  $this->filterData($data));
        }
        return $this;
    }
}
