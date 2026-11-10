<?php

namespace Softdown\Admin\Dashboard\Panels;

if ( ! defined( 'ABSPATH' ) ) exit;

use Softdown\Admin\Dashboard\Helpers\Form;
use Softdown\Admin\Dashboard\Helpers\Request;
use Softdown\Classes\ActionsLoader;
use Softdown\Classes\IconsGenerator;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

/**
 * Class for creating soft panel
 */
class BasePanel{

    protected $loader;

	/**
	 * @var string Store the current page
	 */
	protected $screen;

	/**
	 * @var array Defaults theme options
	 */
	protected $defaults = [];

	/**
	 * @var array user theme options
	 */
	protected $options = [];

	/**
	 * @var array user theme options
	 */
	protected $submenus = [];
    
	/**
	 * @var string $action
	 */
	protected $title = "";
    
	/**
	 * @var string $name
	 */
	protected $name = "softdown_dashboard";
    
	/**
	 * @var string $optionName
	 */
	protected $optionName = "null";

	public $exclude = [
		"id", "nonce", "action"
	];
    
	/**
	 * @var object $request
	 */
	protected $request;
    
	/**
	 * @var object $form
	 */
	protected $form;

	/**
	 * @var string $icon
	 */
	protected $icon = "/app/Admin/assets/images/logo.svg";

	public function __construct()
	{
        $this->icon = get_template_directory_uri(). $this->icon;
		$this->submenus = apply_filters("soft_submenus", $this->submenus);
        $this->loader = new ActionsLoader;
        $this->loader->add_action('admin_menu', $this, 'add_panel');
		$this->register_hooks();
		
        $this->request = Request::init();
        $this->form = new Form($this->optionName, ["import", "export"]);
	}
	
	public function register_hooks()
	{
	}

	public function add_panel() 
	{
		$this->screen = isset( $_REQUEST['page'] ) ? $_REQUEST['page'] : '';
		add_menu_page( 
			THEME_NAME.' - '. _tr($this->title), 
			THEME_NAME ,
			'manage_options', 
			$this->name , 
			array($this, 'render_panel'), 
			$this->get_icon_svg()  
		);
		if(!empty($this->submenus)){
			foreach($this->submenus as $menu){
				$menuTitle = sprintf(
                    '<a href="%1$s" class="%2$s">%3$s</a>',
                    admin_url( $menu["path"]),
                    $menu["icon"],
                    _tr($menu["page_title"])
                );

				add_submenu_page(
					$menu["parent"],
					$menu["page_title"],
					$menuTitle,
					$menu["capability"],
					$menu["slug"],
					$menu["callback"],
					$menu["position"]
				);
			}
		}
		
		if ($this->isReset()) {
			$this->reset();
		}
	}
	
		
	/**
	 * Set metabox form
	 *
	 * @param  mixed $postID
	 * @return void
	 */
	public function setPanelForm()
	{
		global $soft_data;
		$soft_data = get_option($this->optionName);
	}

	/**
	 * This holds the panel content
	 */
	public function render_panel() 
	{
		$config = [
			// Add Metaboxes, $this->postMetabox->getFields($post->ID)
			"metaboxes"     => 	$this->getPanel(),
			'assets_path'   =>  soft_asset_path(),
			'home_url'      =>  home_url(''),
			'baseDomain'    =>  home_url(''),
			'blogname'      =>  get_bloginfo('name'),
			'theme_ver'     =>  THEME_VER,
			'developer_url' =>  'https://qalab.dev',
			'theme_name'    =>  THEME_NAME,
			'current_year'  =>  date('Y'),
			'translation'   =>  soft_translation('dashboard'),
			'default_icons' =>  IconsGenerator::init()->getIcons(),
			'soft_fonts'    =>  get_option('soft_fonts', [] ),
			'ajaxurl'       =>  admin_url('admin-ajax.php'),
			'isRtl'         =>  is_rtl(),
			'lang'         	=>  get_locale(  ),
			'action'        =>  "",
			'is_wordpress'  =>  true,
			'secure'        =>  true,
			'nonce'         =>  wp_create_nonce("soft_nonce"),
			"settings"      =>  get_option('soft_options'),
			"plateform"     => "wp",
			"user"          => [
			  "roles" =>  ( array ) wp_get_current_user()->roles
			]
		  ];
		  $config = apply_filters( "vue_config", $config );
		?>
		<div id="soft_options">
			<script>
			window.soft_data = <?php echo json_encode([
				"config" => $config
			]) ?>;
			</script>
			<div id="app">
				<metabox></metabox>
				<confirm ref="confirmDialogue"></confirm>
				<media></media>
				<flash></flash>
			</div>
		</div>
		<?php 
			wp_enqueue_media();
  		 	wp_enqueue_script ( 'backend' );
	}

    public function getPanel(){
        return [];
    }

	/**
	 * Check if it's a reset request
	 */
	private function isReset()
	{

		if( isset( $_REQUEST['action'] ) ){
			if( 'reset' == $_REQUEST['action']  && $this->screen == $this->name && check_admin_referer('reset-action-code' , 'resetnonce') ) {
				return true;
			}
		}
		return false;
	}

	/**
	 * Reset theme options to initial state
	 */
	public function reset()
	{
		foreach ($this->defaults as $key => $value) {
			$this->defaults[$key] = $this->clean($value);
		}
		update_option($this->optionName, $this->defaults);
		header("Location: admin.php?page=panel&reset=true");
		die;
	}

	/**
	 * Check ajax request security
	 */
	public function secure()
	{
		return check_ajax_referer("save_".$this->optionName, "soft_nonce");
	}

	public function filteredForm($data = [])
	{
	  $toFilter = !empty($data) ? $data : $this->request->getForm();
  
	  return array_filter($toFilter, function($prop){
		return !in_array($prop, $this->exclude);
	  }, ARRAY_FILTER_USE_KEY);
	  
	}

	/**
	 * Clean value before store it in DB
	 */
	public function clean($value)
	{
		return htmlspecialchars(stripslashes( $value ));
	}

	/**
	 * Returns a base64 URL for the svg for use in the menu.
	 *
	 * @param bool $base64 Whether or not to return base64'd output.
	 *
	 * @return string SVG icon.
	 */
	public function get_icon_svg( $base64 = true ) {
		$svg = '<svg version="1.1" xmlns="http://www.w3.org/2000/svg" width="100%" height="100%" viewBox="0 0 300 300" style="enable-background:new 0 0 300 300;" xml:space="preserve"  role="img" aria-hidden="true" focusable="false">
		<style type="text/css">
			.st0{fill:#FFFFFF;}
			.st1{fill:#A7AAAD;}
		</style>
		<g>
		<path class="st1" d="M171.7,147.2h-43.3c-8.2,0-14.8,5.9-14.8,13.1v39c0,6.8,6.2,12.3,13.9,12.3h45c7.7,0,13.9-5.5,13.9-12.3v-39
		C186.5,153,179.9,147.2,171.7,147.2z M171.7,147.2h-43.3c-8.2,0-14.8,5.9-14.8,13.1v39c0,6.8,6.2,12.3,13.9,12.3h45
		c7.7,0,13.9-5.5,13.9-12.3v-39C186.5,153,179.9,147.2,171.7,147.2z"/>
	<path class="st1" d="M264.5,0.2H35.4C15.9,0.2,0,16.1,0,35.6v229.1c0,19.6,15.9,35.5,35.5,35.5h138.5c4.6,0,8.3-3.7,8.3-8.3v-18.3
		c0-4.6-3.7-8.3-8.3-8.3h-85c-16,0-28.9-12.9-28.9-28.9V123.5c0-16.4,13.3-29.6,29.6-29.6h121.5c16,0,28.9,12.9,28.9,28.9v165.9
		c0,6.3,5.1,11.4,11.4,11.4h13.1c19.6,0,35.5-15.9,35.5-35.5V35.6C300,16.1,284.1,0.2,264.5,0.2z M140.1,57.5
		c0,9.2-7.5,16.6-16.7,16.6H76.7c-9.2,0-16.6-7.5-16.6-16.6v-19c0-9.2,7.5-16.6,16.6-16.6h46.7c9.2,0,16.7,7.5,16.7,16.6V57.5z
		 M239.8,58.2c0,8.7-7,15.7-15.7,15.7h-48.7c-8.6,0-15.7-7-15.7-15.7v-21c0-8.6,7-15.6,15.7-15.6h48.7c8.7,0,15.7,7,15.7,15.6V58.2z
		"/>
		</g>
		</svg>';

		if ( $base64 ) {
			//phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.obfuscation_base64_encode -- This encoding is intended.
			return 'data:image/svg+xml;base64,' . base64_encode( $svg );
		}

		return $svg;
	}

    public function init() {
        $this->loader->run();
    }
}