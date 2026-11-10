<?php
/**
 * Class for cache handling
 */
class ReleaseManager{

	/**
	 * Instance of ReleaseManager
	 * @var object
	 */
	private static $instance;

	/**
	 * Releases of a given software
	 * @var array
	 */
	protected $releases = [];

	/**
	 * Links
	 * @var array
	 */
	protected $links = [];

	/**
	 * Hold the current release we dealing with
	 * @var array
	 */
	protected $current_release = [];

	/**
	 * Hold the current link we dealing with
	 * @var array
	 */
	protected $current_link = [];
	
	/**
	 * Is version page enable
	 * @var array
	 */
	protected $versionable = true;

	/**
	 * get_query_var( 'version' )
	 * @var string
	 */
	protected $query_version = "latest";

	private function __construct()
	{
		$this->init();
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
	 * Set initial data
	 */
	private function init()
	{
		$this->query_version = urldecode(!empty(get_query_var( 'version' )) ? get_query_var( 'version' ) : $this->query_version);
		

		if(!empty(get_query_var( 'version' ))){
			$this->query_version = get_query_var( 'version' );
		}
		else {
			$url = $_SERVER['REQUEST_URI'];
			// Escape the segment for regex purposes
			$segment = preg_quote(soft_option("download_path", "download"), '/');

			// Build the regex pattern to capture the part of the URL after the segment
			$pattern = "/$segment\/([^\s\/]+)/";
		
			// Perform the regex match
			if (preg_match($pattern, $url, $matches)) {
				// Return the part of the URL after the segment
				$this->query_version = $matches[1]; // e.g., '/1.7.8'
			}
		}

		$this->query_version = urldecode($this->query_version);
		$this->setReleases();
	}

	/**
	 * Set releases
	 * @param mixed
	 */
	public function setReleases($post_id = null)
	{
		$releases = get_meta('software_infos.versions', null, []);
		if(empty($releases)){
			$this->versionable = false;
			$this->links = get_meta("software_infos.links", null, []);
		}else{
			$this->releases = array_filter($releases, function($release){
				return !empty($release['links']);
			});
			$this->links = get_meta("links", $this->getByNumber(), []);
		}
	}

	/**
	 * Latest release
	 * @return Array
	 */
	public function latest()
	{
		return reset($this->releases);
	}

	/**
	 * Fetch release by number
	 * @param string
	 * @return array
	 */
	public function getByNumber($number = null)
	{
		$number = !empty($number) ? $number : $this->query_version;
		
		if($number === "latest"){
			$this->current_release = $this->latest();
		}
		else{
			$release = array_filter($this->releases, function($release) use ($number){
				return $release['version'] == $number;
			});
			$this->current_release = reset($release);
		}
		return $this->current_release;
	}

	/**
	 * @param string
	 * @return string
	 */
	public function downloadLink($release_number = null)
	{
		if($this->versionable){
			$release = $this->query_version === "latest" ? $this->latest() : $this->getByNumber($release_number);
			
			$links = soft_data_get($release, 'links', []);
			$this->current_link = reset($links);
			return soft_data_get($this->current_link, 'link');
		}else{
			$this->current_link = reset($this->links);
			return soft_data_get($this->current_link, 'link');
		}
	}

	/**
	 * @return array
	 */
	public function getCurrentRelease()
	{
		return $this->current_release;
	}

	/**
	 * @return array
	 */
	public function getCurrentLink()
	{
		return $this->current_link;
	}

	/**
	 * @return array
	 */
	public function list()
	{
		return $this->releases;
	}

	/**
	 * @return array
	 */
	public function releases()
	{
		return $this->releases;
	}

	/**
	 * @return array
	 */
	public function links()
	{
		return $this->links;
	}

	public function isEmpty()
	{
		if($this->versionable){
			return empty($this->releases);
		}
		return empty($this->links);

	}
}

if(!function_exists('release')){
	function release(){
		return ReleaseManager::getInstance();
	}	
}