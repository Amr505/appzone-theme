<?php

namespace Softdown\Admin\Dashboard\Metaboxes;

use Softdown\Admin\Dashboard\Fields\Box;
use Softdown\Admin\Dashboard\Fields\Row;
use Softdown\Admin\Dashboard\Fields\Text;
use Softdown\Admin\Dashboard\Helpers\MetaboxForm;
use Softdown\Admin\Dashboard\Helpers\Request;
use Softdown\Classes\IconsGenerator;

if ( ! defined( 'ABSPATH' ) ) exit;

class Metabox{
	protected $id = null;
	protected $title = null;
	protected $screens = [];
	protected $callback	= null;
	protected $context	=	'normal';
	protected $priority	=	'default';
	protected $name = null;	
    
	/**
	 * @var object $request
	 */
	protected $request;
    
	/**
	 * @var object $form
	 */
	protected $form;
		
	/**
	 * post_id
	 *
	 * @var mixed
	 */
	public $post_id;

	protected $exclude = [
		"id", "nonce", "action"
	];

	public function __construct()
	{
        $this->request = Request::init();
        $this->form = new MetaboxForm($this->name, $this->post_id, $this->exclude);
		
	}

	public function add_meta_box() {
		if (is_null($this->id) || is_null($this->title) || is_null ($this->callback)) {
			return;
		}
		foreach ( $this->screens as $screen ) {
			add_meta_box(
				$this->id, 
				THEME_NAME.' - '._tr($this->title), 
				$this->callback, 
				$screen, 
				$this->context, 
				$this->priority
			);
		}
	}
		
	public function filteredForm($data = [])
	{
	  $toFilter = !empty($data) ? $data : $this->request->getForm();
  
	  return array_filter($toFilter, function($prop){
		return !in_array($prop, $this->exclude);
	  }, ARRAY_FILTER_USE_KEY);
	  
	}
	
	/**
	 * setPosId
	 *
	 * @param  mixed $id
	 * @return object $this
	 */
	public function setPostId($id)
	{
		$this->post_id = $id;
		$this->form->fresh($this->name, $id);
    	return $this;
	}

	public function getMetaboxes()
	{
		return [];
	}


	public function render_meta_box() {
		$config = [
			// Add Metaboxes, $this->postMetabox->getFields($post->ID)
			"metaboxes"     =>  $this->getMetaboxes(),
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
			'post_id'       =>  $this->post_id,
			"settings"      =>  get_option('soft_options'),
			"plateform"     => "wp",
			"env"           => [
				"post_size" => return_bytes(ini_get('post_max_size')),
				"upload_filesize"=> return_bytes(ini_get('upload_max_filesize'))
			],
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
				<!-- <icons></icons> -->
				<confirm ref="confirmDialogue"></confirm>
				<media></media>
			<flash></flash>
			</div>
		</div>
		<?php wp_enqueue_script ( 'backend' );
	}
}
