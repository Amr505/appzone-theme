<?php
 
namespace Softdown\Classes;

use Softdown\Classes\ErrorHandler;

/**
 * This class is responsible of generating and outputing
 * icons. We will using Fontello service to generate font for icons
*/
class IconsGenerator{

	/**
	 * Icons generator instance
	 */
	protected static $instance = null;

	/**
	 * File name that contains default icons
	 */
	protected $default_icons = 'default_icons.json';

	/**
	 * File name to store temporary icons to generate
	 */
	protected $custom_icons = 'custom_icons.json';

	/**
	 * Fontello font directory
	 */
	protected $font_dir = '';

	/**
	 * Icons
	 */
	protected $icons = [];

	/**
	 * Fontello session id
	 */
	protected $session_id = null;

	/**
	 * Fontello service api url
	 */
	protected $api_url = 'https://fontello.com';

	/**
	 * Errors handler instance
	 */
	public $errors = [];

	/**
	 * The version of font icons
	 * @var
	 */
	protected $db_icons_version;

	/**
	 * The current version of font icons
	 * @var
	 */
	protected $current_icons_version;

	/**
	 * Icons generator constructor
	 */
	function __construct()
	{
		$this->errors = new ErrorHandler();
		$this->font_dir = get_stylesheet_directory().'/assets/fonts/fontello';
		$this->getDbIconsVersion();
		$this->setCurrentIconsVersion();
		add_action( 'wp_ajax_save_icons', array($this, 'save_icons') );
	}

	public static function init()
	{
		if(is_null(self::$instance)){
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Get saved icons versions
	 */
	private function getDbIconsVersion()
	{
		$this->db_icons_version = get_option('icons_version') ? : null;
	}

	/**
	 * Update icons version option
	 */
	private function updateDbIconsVersion()
	{
		update_option('icons_version', $this->current_icons_version, true);
		cache()->flush();
	}

	/**
	 * Set current icons version
	 */
	private function setCurrentIconsVersion()
	{
		$permitted_chars = '0123456789abcdef';
		$this->current_icons_version = substr(str_shuffle($permitted_chars), 0, 6);
		return $this;
	}

	/**
	 * @return icons
	 */
	public function getIcons()
	{
		// Check if file config exists
		if(is_readable($this->configPath()))
		{
			$this->icons = $this->extractIcons();
		}
		return $this->icons;
	}

	/**
	 * Extract icons from json file
	 * @param string
	 * @return string
	 */
	private function extractIcons($path = null)
	{
		$path = $path ?? $this->configPath();
		$icons = file_get_contents($path);
		return $icons;
	}

	/**
	 * @return icons config path
	 */
	private function configPath()
	{
		return  $this->getPath($this->default_icons);
	}

	/**
	 * Return path
	 * @param string
	 * @return string
	 */
	private function getPath($fileName)
	{
		return  $this->font_dir.'/'.$fileName;
	}

	/**
	 * Ajax action to generate icons
	 */
	public function save_icons()
	{
		$nonce = $_POST['nonce'] ?? null;
		if ( ! wp_verify_nonce( $nonce, 'soft_nonce' ) ) {
			wp_send_json_error([
				'message' => __('Permission denied!', 'sd'),
				'code'	=>	'danger',
			], 401);
		}

		$message = __('Icons added successfully!', 'sd');
		$level = 'success';
		if(empty($_POST['icons'])){
			$this->errors->add("Invalid data provided.", 'sd');
		}
		$this->prepareJsonFile($_POST['icons']);
		$this->getSessionId();
		if(!empty($this->session_id)){
			if($font_path = $this->downloadFont()){
				$this->extractFont($font_path);
			}
			else{
				$this->errors->add("Font cannot be downloaded.", 'sd');
			}
		}
		$level = $this->errors->notEmpty() ? 'danger': 'success';
		$message = $this->errors->notEmpty() ? __('Error generating icons!', 'sd') : $message;
		if($this->errors->notEmpty()){
			wp_send_json_error([
				'message' => $message,
				'code'	  => $level,
				'errors'  => $this->errors->all()
			]);
		}else{
			wp_send_json_success([
				'message' => $message,
				'code'	  => $level,
				'ok'	  => true,
				'errors'  => $this->errors->all()
			]);
		}
	}

	/**
	 * Update json file to be sent to fontello service
	 */
	private function prepareJsonFile($data)
	{
		$data = stripslashes($data);
		$file = file_put_contents($this->getPath($this->custom_icons), $data);
	}
	/**
	 * Get session from fontello
	 */
	private function getSessionId()
	{

		$file = new \CURLFile($this->getPath($this->custom_icons), mime_content_type($this->getPath($this->custom_icons)), 'config');
		$data = ['config' => $file];
        $ch = curl_init();
		
		// $request = wp_remote_post($this->api_url, array(
		// 	'body' => array (
		// 			'config' => $file
		// 		),
		// 	),
		// );
		// if(is_wp_error($request)){
		// 	$this->errors->add(__LINE__.':'.$request->get_error_message()); 
		// 	return false;
		// }
		curl_setopt($ch, CURLOPT_URL, $this->api_url);
		curl_setopt($ch, CURLOPT_POST, 1);
		curl_setopt($ch, CURLOPT_HEADER, true);
		curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
		
		curl_setopt( $ch, CURLOPT_SSL_VERIFYHOST, 0 );
		curl_setopt( $ch, CURLOPT_SSL_VERIFYPEER, 0 );
		$response = curl_exec($ch);
		$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
		$headerSize = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
		$body = substr($response, $headerSize);
		if(!curl_errno($ch) && !empty($body)){
			$this->handleHttpCode($http_code);
			$this->session_id = $this->errors->empty() ? $body : null;
		}else{
			$this->errors->add(__LINE__.':'.curl_error($ch));
		}
		if (PHP_VERSION_ID < 80000) {
			curl_close($ch);
		}
	}

	/**
	 * Handle http code response
	 * @param int
	 */
	private function handleHttpCode($code)
	{
		switch ($code) {
		    case 200:
		    break;
		    case 301:
		    	$this->errors->add("The endpoint {$this->api_url} has been changed.");
		    	break;
		    default:
		      $this->errors->add('Unexpected HTTP code: ', $code, "\n");
		}
	}
	/**
	 * Download generated icons font
	 */
	private function downloadFont()
	{
		$url = $this->api_url.'/'.$this->session_id.'/get';
		// Local Zip File Path
		$zipFile = $this->getPath("fontello.zip");
		$zipResource = fopen($zipFile, "w");
		// Get The Zip File From Server
		// $request = wp_remote_request($url, [
		// 	"CURLOPT_FILE"	=> $zipResource
		// ]);
		// if(is_wp_error($request)){
		// 	$this->errors->add(__LINE__.':'.$request->get_error_message()); 
		// 	return false;
		// }
		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL, $url);
		curl_setopt($ch, CURLOPT_FAILONERROR, TRUE);
		curl_setopt($ch, CURLOPT_HEADER, 0);
		curl_setopt($ch, CURLOPT_FOLLOWLOCATION, TRUE);
		curl_setopt($ch, CURLOPT_AUTOREFERER, TRUE);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
		curl_setopt($ch, CURLOPT_TIMEOUT, 120);
		curl_setopt( $ch, CURLOPT_SSL_VERIFYHOST, 0 );
		curl_setopt( $ch, CURLOPT_SSL_VERIFYPEER, 0 );
		curl_setopt($ch, CURLOPT_FILE, $zipResource);
		$response = curl_exec($ch);
		$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
		if(!$response){
			$this->errors->add(__LINE__.':'.curl_error($ch));
		}else{
			$this->handleHttpCode($http_code);
		}
		if (PHP_VERSION_ID < 80000) {
			curl_close($ch);
		} else {
			unset($ch);
		}
		if (is_resource($zipResource)) {
			fclose($zipResource);
		}
		/* Open the Zip file */
		$zip = new \ZipArchive;
		$extractPath = $this->font_dir;
		if($zip->open($zipFile) === TRUE){
			/* Extract Zip File */
			$zip->extractTo($extractPath);
			$zip->close();
			$font = $extractPath."/fontello.zip";
			if(file_exists($font)){
				return $font;
			}
			$this->errors->add(__LINE__.':'.__('Font zip file not found', 'sd'));
			return false;
		}
		$this->errors->add(__LINE__.':'.__('Can\'t open the zip file', 'sd'));
		return false;
	}

	/**
	 * Extract font files
	 */
	private function extractFont($path)
	{
		$zip = new \ZipArchive;
		$check = $zip->open($path);
		if ($check === TRUE) {
		    $zip->extractTo($this->font_dir);
		    $zip->close();
		    //delete zip file
		    $this->delete_dir($path);
		    // Get the folder name of font
			$extracted_folder = '';
			foreach(glob($this->font_dir.'/fontello-*', GLOB_ONLYDIR) as $dir) {
				$extracted_folder = $dir;
			}
			// Check if folder matched
			if(is_dir($extracted_folder)){
				// First we will update default conifg file
				$config = $this->extractIcons($extracted_folder.'/config.json');
				file_put_contents($this->getPath($this->default_icons), $config);
				// Second we will copy css file and font
				if(!copy($extracted_folder.'/css/fontello-codes.css', get_stylesheet_directory().'/assets/fonts/fontello/icons.css')){
					$this->errors->add(__LINE__.':'.__('Can\'t copy the style file', 'sd'));
					return false;
				}
				// To fix cache problem we have to change
				// the name of the icons font dynamically
				$this->handleIconsFont($extracted_folder.'/font/fontello.woff');
				// last we remove temporary font folder
		    	$this->delete_dir($extracted_folder);
			}
		    return true;
		} else {
			$this->errors->add(__LINE__.':'.__('Can\'t open the zip file', 'sd'));
		    return false;
		}
	}

	/**
	 * Move font to public directory
	 * @param string
	 */
	private function handleIconsFont($path)
	{

		$new_path = $this->font_dir . '/' . $this->current_icons_version.'.fontello.woff';
		$old_path = $this->font_dir . '/' . $this->db_icons_version.'.fontello.woff';
		if(!$path || !copy($path, $new_path)){
			$this->errors->add(__LINE__.':'.__('Can\'t move the font file', 'sd'));
			return false;
		}
		$this->updateDbIconsVersion();
		// Then delete the old font if exists
		if(file_exists($old_path)){
			unlink($old_path);
		}
	}

	/**
	 * Remove directory and files
	 */
	private function delete_dir($dir) {
		if(is_file($dir)){
			return unlink($dir);
		}
	   $files = array_diff(scandir($dir), array('.','..'));
	    foreach ($files as $file) {
	      (is_dir("$dir/$file")) ? $this->delete_dir("$dir/$file") : unlink("$dir/$file");
	    }
	    return rmdir($dir);
	}
}

function soft_icons(){
	return IconsGenerator::init();
}
