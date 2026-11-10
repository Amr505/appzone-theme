<?php

namespace Softdown\Admin\Dashboard\Helpers;

if ( ! defined( 'ABSPATH' ) ) exit;

class Form {

    protected $form;

    protected static $instance;

    protected $optionName;

    public $exclude = ["reset"];

    public function __construct($optionName = null, $exclude = [])
    {
        if($optionName){
            $this->optionName = $optionName;
            $this->fresh();
        }
        $this->exclude = $exclude;
    }

    public static function init()
    {
		if(is_null(self::$instance)){
			self::$instance = new self();
		}
		return self::$instance;
    }

    public function fresh($optionName = null, $id = null)
    {
        if($optionName){
            $this->optionName = $optionName;
        }
        global $soft_data;
        if($this->optionName){
            $this->form = get_option($this->optionName);
        }
        elseif($soft_data){
            $this->form = $soft_data;
        }
        $soft_data = $this->form;
        return $this;
    }

	public function input($name, $def = null)
	{
  		return $this->getInput($name, $data = null, $def = null);
	}

	public function setForm($data = null)
	{
        if($data){
            $this->form = $data;
        }
        return $this;
	}

    /**
     * @param string
     * @param string
     * @param string
     * @return mixed
     */
    public function getInput($props, $data = null, $default = null)
    {
        $data = is_array($data) || is_object($data) ? $data : $this->form;
        $props = is_array($props) ? $props : explode('.',  $props);
        $prop = array_shift($props);
        if(isset($data[$prop])){
          if(empty($props)){
            return $data[$prop];
          }
          return $this->getInput($props, $data[$prop], $default);
        }
        return $default;
    }
    

	public function fill($name, $value = null)
	{
        if(is_array($this->form)){
            $this->form[$name] = $value;
        }
	}

    public function getForm()
    {
        return $this->form;
    }

    public function save($data = [])
    {
        if($this->optionName){
            update_option($this->optionName, $this->filterData($data));
        }
        return $this;
    }

	public function filteredForm($data = [])
	{
	    return $this->filterData($data);
	  
	}

	public function filter($data = [])
	{
	    return $this->filterData($data);
	  
	}

	public function filterData($data = [])
	{
        $toFilter = !empty($data) ? $data : $this->getForm();
        if(!is_array($toFilter)){
            return null;
        }
        return array_filter($toFilter, function($prop){
            return !in_array($prop, $this->exclude);
        }, ARRAY_FILTER_USE_KEY);
	  
	}

    public function __get($prop)
	{
        return $this->getInput($prop, $data = null, $def = null);
	}
}
