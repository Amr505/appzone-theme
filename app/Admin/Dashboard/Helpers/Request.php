<?php

namespace Softdown\Admin\Dashboard\Helpers;

if ( ! defined( 'ABSPATH' ) ) exit;

class Request {

    protected $request = null;

    protected $form;

    protected static $instance;

    protected $exclude = [];

    public function __construct()
    {
        if(!$this->form){
            $this->fresh();
        }
    }

    public static function init()
    {
		if(is_null(self::$instance)){
			self::$instance = new self();
		}
		return self::$instance;
    }

    public function fresh()
    {
        if(isset($_POST['data'])){
            if(is_array($_POST['data'])){
                $this->form = $_POST['data'];
            }
            else{
                $this->form = json_decode(is_string($_POST['data']) ? stripslashes($_POST['data']) : $_POST['data'], true);
            }
        }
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

    /**
     * @param string
     * @param string
     * @param string
     * @return mixed
     */
    public function setInput($prop, $value = null)
    {
        if(isset($this->form[$prop])){
            $this->form[$prop] = $value;
        }
    }
    
    public function has($name)
    {
        return $this->getInput($name, null, "sdfksosle54sf") !== "sdfksosle54sf";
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

    public function inputs()
    {
        return $this->form;
    }

    public function is($name)
    {
        return isset( $_GET['page'] ) && $_GET['page'] == $name;
    }

    public function requestIs($name)
    {
        return isset( $_GET['page'] ) && $_GET['page'] == $name;
    }

    public function __get($prop)
	{
        return $this->getInput($prop, $data = null, $def = null);
	}
}
