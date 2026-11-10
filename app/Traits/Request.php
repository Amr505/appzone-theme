<?php

namespace Softdown\Traits;

if ( ! defined( 'ABSPATH' ) ) exit;

Trait Request {

    protected $form;

	public function input($name, $def = null)
	{
        $this->setForm();
  		return $this->getInput($name, $data = null, $def = null);
	}

	public function setForm()
	{
        if(!$this->form){
            if(isset($_POST['data'])){
                $this->form = json_decode(stripslashes($_POST['data']), true);
            }
            else{
                global $soft_data;
                $this->form = $soft_data;
            }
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

	public function filteredForm($data = [])
	{
	  return $this->filterData();
	  
	}

	public function filterData($data = [])
	{
	  $toFilter = !empty($data) ? $data : $this->getForm();
	  return array_filter($toFilter, function($prop){
		return !in_array($prop, $this->exclude);
	  }, ARRAY_FILTER_USE_KEY);
	  
	}

    public function requestIs($name)
    {
        return isset( $_GET['page'] ) && $_GET['page'] == $name;
    }
}
