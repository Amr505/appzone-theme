<?php
/**
 * Class for varibale dumping
 */
class Vardump{

	private static $instance;
	private $traces = [];
	private $trace = [];
	private $dumped = '';
	private function __construct()
	{
	}

	public static function getInstance()
	{
		if ( is_null( self::$instance ) )
		{
		  self::$instance = new self();
		}
		return self::$instance;
	}

	/** 
	 * Get stored cached content
	 */
	public function dd($var){
		$this->dumped = $var;
		$this->traces = debug_backtrace();
		$output = '<pre>';
		$output .= $this->trace();
		$output .= '</pre>';
		die($output);
	}

	/**
	 *
	 */
	private function trace()
	{
		if(is_array($this->traces)){
			$this->trace = $this->traces[1] ?? [];
		}
		$output = 'Called on file:<font color="#cc0000">'.$this->get('file').'</font><br/>';
		$output .= 'at line:<font color="#cc0000">'.$this->get('line').'</font><br/>';
		$output .= 'variable type:<font color="#cc0000">'.gettype($this->dumped).'</font><br/>';
		ob_start();
		$output .= 'result:'.var_dump($this->get('args')).'<br/>';
		$output .= ob_get_clean();
		return $output;
	}

	/**
	 * Get stored cache by key
	 * @param string $key
	 * @return stored data	
	 */
	public function get($key = '')
	{
		return $this->trace[$key] ?? null;
	}

}

if(!function_exists('soft_dd')){
	function soft_dd($var = null){
		$dump = Vardump::getInstance();
		return $dump->dd($var);
	}	
}