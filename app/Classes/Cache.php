<?php
/**
 * Class for cache handling
 */
class Cache{

	private static $instance;
	public $entries = [];

	private function __construct()
	{
		$this->getCaches();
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
	public function getCaches(){
		$this->entries = maybe_unserialize( get_option( 'entries_cache', [] ));
	}

	/**
	 * Check if given cache key exists
	 * @param string
	 * @return bool
	 */
	public function has($key = '')
	{
		return false !== get_transient($key);
	}

	/**
	 * Get stored cache by key
	 * @param string $key
	 * @return stored data	
	 */
	public function get($key = '')
	{
		return get_transient($key);
	}

	/**
	 * Delete the given key from cache
	 * @param string $key
	 */
	public function remove($key = '')
	{
		delete_transient($key);
	}

	/**
	 * Set cache 
	 * @param string $key of cache
	 * @param data to store in cache
	 * @param time default 60 minutes
	 */
	public function put($key = '', $data = '', $time = 60)
	{
		if ($key && is_integer($time)) {
			set_transient($key, $data, $time*60);
		}
		$this->updateEntries($key);
	}

	/**
	 * Update cached entries
	 */
	private function updateEntries($key = null)
	{
		if(is_string($key) && !empty($key)){
			if(!isset($this->entries[$key])){
				$this->entries[] = $key;
				update_option('entries_cache', $this->entries);
			}
		}
	}

	/**
	 * Remove entries option
	 */
	private function removeEntries()
	{
		update_option('entries_cache', []);
	}

	/**
	 * Flush all cached content
	 */
	public function flush()
	{
		if(is_array($this->entries) && !empty($this->entries)){
			foreach($this->entries as $entry){
				$this->remove($entry);
			}
		}
		$this->removeEntries();
	}
}

if(!function_exists('cache')){
	function cache(){
		return Cache::getInstance();
	}	
}