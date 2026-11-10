<?php

/**
 * Class for managing theme shortcodes
 */
class ShortcodeManager{

	/**
	 * ShortcodeManager instance
	 */
	protected static $instance = null;

	/**
	 * Shortcodes array
	 * @var array
	 */
	protected $shortcodes = [];

	public function __construct()
	{
		if ( ! current_user_can( 'edit_pages' ) && ! current_user_can( 'edit_posts' ) ) {
			return;
		}
		$this->register_shortcodes();
		if(user_can_richedit() && !empty($this->shortcodes)){
			add_filter( 'mce_buttons', array($this, 'soft_button' ));
			add_filter( 'mce_external_plugins', array($this, 'soft_plugin' ));
			add_action( 'wp_ajax_soft_tinymce_plugin', array($this, 'render_plugin'));
			add_filter( 'editor_stylesheets', array( $this, 'soft_editor_style_uri' ), 100 );
			add_action( 'admin_enqueue_scripts', array( $this, 'plugin_js' ) );
			add_action( 'admin_print_styles', array( $this, 'plugin_css' ) );
		}
	}

	/**
	 * ShortcodeManger Instance
	 * @return $instance
	 */
	public static function init(){
		if(is_null(self::$instance)){
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Add Js File To Tinymce Plugins
	 * @param array $plugin_array
	 * @return array
	 */
	public function soft_plugin($plugin_array){
		$plugin_array['soft_shortcodes'] = admin_url( 'admin-ajax.php').'?action=soft_tinymce_plugin';
		return $plugin_array;
	}

	/**
	 * Add Plugin Button To Tinymce Buttons
	 * @param array $buttons
	 * @return array
	 */
	public function soft_button($buttons){
		array_unshift($buttons, 'soft_shortcodes', 'separator');
		return $buttons;
	}

	/**
	 *
	 */
	public function render_plugin()
	{
		header( 'Content-type: application/x-javascript' );
		echo "(function() {\n";
		$this->js_functions();
		echo "        tinymce.PluginManager.add( 'soft_shortcodes', function( editor, url ) {
                    editor.addButton( 'soft_shortcodes', {
                        text: '" . __('QALAB.DEV', 'sd') . "',
                        icon: 'icon-qalab',
                        type: 'menubutton',
                        menu: [\n";
		foreach ( $this->shortcodes as $item_key => $item_value ) {
				echo $this->render_item( $item_key, $item_value, false ); // escaped before inside generator
		}
		echo "
                    ]
                    });
                });";
		echo "\n    })();";
		die(); // end ajax request
	}

	/**
	 * Custom Functions
	 */
	public function js_functions()
	{

		echo '
        var qa = new Soft_ShortCodes();

        function PostRenderEvent() {
            qa.QA_PostRenderEvent(this);
        }

        function commandClickEvent() {
            qa.QA_CommandClickEvent(this);
        }

        function rawJsBeforeClickEvent() {
            qa.QA_RawJsBeforeClickEvent(this);
        }
        function rawJsAfterClickEvent() {
            qa.QA_RawJsAfterClickEvent(this);
        }

        function formatterClickEvent() {
            qa.QA_FormatterClickEvent(this);
        }

        function onShow() {
            qa.QA_TriggerSubMenu(this.settings.menu);
        }

        function move_caret_first_col(editor) {
            qa.columnMoveCaretFirst(editor, "qa-shortcode-row");
        }

        function toggleClass(classes, removeClassPattern,node) {
            qa.toggleClass(classes, removeClassPattern,node);
        }

		function newButton(size, color) {
            qa.insertButton(size, color);
		}
		var textPaddingPattern = /^qa\-padding\-\d+\-\d+$/,
			introClassPattern  = /\bqa\-intro\-?.*\b/;
		';
	}

	/**
	 * Render Item
	 * @param string $key
	 * @param mixed
	 * @param bool 
	 */
	public function render_item($key, $item, $echo = true)
	{
		$output = '';
		// Renders simple buttons
		if ( isset( $item['type'] ) && $item['type'] == 'button' ) {
			$output .= $this->render_single_button( $key, $item, false );
		}
		// Renders Separator
		if ( isset( $item['type'] ) && $item['type'] == 'separator' ) {
			$output .= $this->render_separator( false );
		} // Renders drop down menu items
		elseif ( isset( $item['type'] ) && $item['type'] == 'menu' ) {
			if ( isset( $item['items'] ) ) {
				$output .= $this->render_menu( $key, $item, false );
			}
		}
		if ( $echo ) {
			echo $output; // escaped before
		} else {
			return $output;
		}
	}

	/**
	 * Used for rendering single button
	 *
	 * @param $item_key
	 * @param $item
	 * @param bool $echo
	 *
	 * @return string
	 */
	public function render_single_button( $item_key, $item, $echo = true ) 
	{

		$output = "
            {
                text: '" . $item['label'] . "',";

		if ( isset( $item['classes'] ) ) {
			$output .= "classes: '" . $item['classes'] . ' ' . $item_key . "',";
		} else {
			$output .= "classes: '" . $item_key . "',";
		}

		if ( isset( $item['icon'] ) ) {
			$output .= "icon: '" . $item['icon'] . "',";
		}

		$have_command = false;
		if ( ! empty( $item['formatter'] ) ) {
			$have_command = true;
			$output       .= "
                command: '" . $item['formatter'] . "',
                onPostRender: PostRenderEvent,
			";
		} elseif ( ! empty( $item['command'] ) ) {
			$have_command = true;
			$output       .= "
                command: '" . $item['command'] . "',
                onPostRender: PostRenderEvent,
			";
		}

		if ( ! empty( $item['active_conditions'] ) ) {
			$output .= '
            onPostRender: PostRenderEvent,
			activeConditions: ' . json_encode( $item['active_conditions'] );
			$output .= ',
			';
		}

		if ( ! $have_command ) {
			$output .= '
			command: "' . $item_key . '-active",
		';
		}
		$output .= 'onclick: function() {
			';

		$append_rawjs_event = false;
		if ( ! empty( $item['formatter'] ) ) {
			$output .= 'formatterClickEvent.call(this);
			';
		} elseif ( ! empty( $item['command'] ) ) {
			$output .= 'commandClickEvent.call(this);
			';
		} else {
			$append_rawjs_event = true;
			$output             .= 'rawJsBeforeClickEvent.call(this);
			';
		}

		if ( ! empty( $item['onclick_raw_js'] ) ) {
			$output .= $item['onclick_raw_js'];
		}

		if ( ! empty( $item['wrap_before'] ) && ! empty( $item['wrap_after'] ) ) {
			$output .= "
                    var content = editor.selection.getContent({'format':'html'});
                    editor.insertContent( '" . $item['wrap_before'] . "' + content + '" . $item['wrap_after'] . "' );
                ";
		} elseif ( ! empty( $item['content'] ) ) {
			$output .= "editor.insertContent('" . $item['content'] . "');";
		}
		if ( $append_rawjs_event ) {
			$output .= 'rawJsAfterClickEvent.call(this);
			';

		}

		$output .= "
                }
            },
        ";

		if ( $echo ) {
			echo $output; // escaped before
		} else {
			return $output;
		}
	}

	/**
	 * Renders menu element
	 * @param $item_key
	 * @param $item
	 * @param bool $echo
	 * @return string
	 */
	public function render_menu( $item_key, $item, $echo = true ) 
	{
		$output = "{
                    text: '" . $item['label'] . "',";
		if ( isset( $item['classes'] ) ) {
			$output .= "classes: '" . $item['classes'] . ' ' . $item_key . "',";
		} else {
			$output .= "classes: '" . $item_key . "',";
		}
		if ( isset( $item['icon'] ) ) {
			$output .= "icon: '" . $item['icon'] . "',";
		}
		$output .= ' onshow: onShow, ';
		$output .= "menu: [";
		foreach ( (array) $item['items'] as $_item_key => $_item_value ) {
			$output .= $this->render_item( $_item_key, $_item_value, false );
		}
		$output .= "]},";
		if ( $echo ) {
			echo $output; // escaped before
		} else {
			return $output;
		}
	}

	/**
	 * Renders Separator
	 * @param bool $echo
	 * @return string
	 */
	public function render_separator( $echo = true ) 
	{
		$output = "{
                    text: 'separator',";
		if ( isset( $item['classes'] ) ) {
			$output .= "classes: '" . $item['classes'] . ' ' . "qa-separator',";
		} else {
			$output .= "classes: 'qa-separator',";
		}
		$output .= "},";
		if ( $echo ) {
			echo $output; // escaped before
		} else {
			return $output;
		}
	}

	/**
	 * Output css
	 */
	public function plugin_css()
	{
		?>
		<style type="text/css">
			i.mce-i-icon-qalab {
				background-image: url('<?php echo get_template_directory_uri().'/app/shortcodes/css/qalab.png'?>');
			}
		</style>
		<?php
	}

	/**
	 * JS File
	 */
	public function plugin_js()
	{
		wp_enqueue_script( 'mce',  get_template_directory_uri() .'/app/Admin/assets/js/mce.js', null, THEME_VER );
	}

	/**
	 * Adds custom dynamic editor css
	 * @param  array $stylesheets list of stylesheets uri
	 * @return array
	 */
	public function soft_editor_style_uri( $stylesheets = array() ) {
		$editor = 'tinymce';
		if ( function_exists( 'is_gutenberg_page' ) && is_gutenberg_page() ) {
				$editor = 'gutenberg';
		}
		// Add dynamic css file
		$dir = is_rtl() ? 'rtl' : 'ltr';
		$stylesheets[] = get_template_directory_uri() .'/app/Admin/assets/css/editor-'.$dir.'.css';
		// Enqueue font awesome library from fontello
		$stylesheets[] = get_template_directory_uri() .'/app/Admin/assets/css/icons.css';
		return $stylesheets;
	}

	/**
	 * Add Shortcodes
	 */
	public function register_shortcodes()
	{
		$this->shortcodes['button']       = array(
			'type'  => 'menu',
			'label' => __( 'Buttons', 'sd' ),
			'items' => array(
				'button-small-red' => array(
					'type'           => 'button',
					'label'          => __( 'Button - Small - Red', 'sd' ),
					'callback'       => 'button',
					'onclick_raw_js' => '
								newButton("small", "red");
							'
				),
				'button-small-blue' => array(
					'type'           => 'button',
					'label'          => __( 'Button - Small - Blue', 'sd' ),
					'callback'       => 'button',
					'onclick_raw_js' => '
								newButton("small", "blue");
							'
				),
				'button-small-green' => array(
					'type'           => 'button',
					'label'          => __( 'Button - Small - Green', 'sd' ),
					'callback'       => 'button',
					'onclick_raw_js' => '
								newButton("small", "green");
							'
				),
				'button-medium-red' => array(
					'type'           => 'button',
					'label'          => __( 'Button - Medium - Red', 'sd' ),
					'callback'       => 'button',
					'onclick_raw_js' => '
								newButton("medium", "red");
							'
				),
				'button-medium-blue' => array(
					'type'           => 'button',
					'label'          => __( 'Button - Medium - Blue', 'sd' ),
					'callback'       => 'button',
					'onclick_raw_js' => '
								newButton("medium", "blue");
							'
				),
				'button-medium-green' => array(
					'type'           => 'button',
					'label'          => __( 'Button - Medium - Green', 'sd' ),
					'callback'       => 'button',
					'onclick_raw_js' => '
								newButton("medium", "green");
							'
				),
				'button-large-red' => array(
					'type'           => 'button',
					'label'          => __( 'Button - Large - Red', 'sd' ),
					'callback'       => 'button',
					'onclick_raw_js' => '
								newButton("large", "red");
							'
				),
				'button-large-blue' => array(
					'type'           => 'button',
					'label'          => __( 'Button - Large - Blue', 'sd' ),
					'callback'       => 'button',
					'onclick_raw_js' => '
								newButton("large", "blue");
							'
				),
				'button-large-green' => array(
					'type'           => 'button',
					'label'          => __( 'Button - Large - Green', 'sd' ),
					'callback'       => 'button',
					'onclick_raw_js' => '
								newButton("large", "green");
							'
				),
			)
		);
		$this->shortcodes['list-drop']    = array(
			'type'  => 'menu',
			'label' => __( 'Custom List', 'sd' ),
			'items' => array(
				'list-pros' => array(
					'type'              => 'button',
					'label'             => __( 'Pros', 'sd' ),
					'callback'          => 'list_shortcode',
					'active_conditions' => array(
						'classes' => 'prolist',
						'parent'  => 'ul'
					),
					'command'           => 'QA_ProsList'
				),
				'li'   => array( 'callback' => 'list_item' ),
				'list-cons'     => array(
					'type'              => 'button',
					'register'          => false,
					'label'             => __( 'Cons', 'sd' ),
					'active_conditions' => array(
						'classes' => 'conslist',
						'parent'  => 'ul'
					),
					'command'           => 'QA_ConsList'
				),
			)
		);
		$this->shortcodes['alert-drop']   = array(
			'type'  => 'menu',
			'label' => __( 'Alerts', 'sd' ),
			'items' => array(
				'alert-success' => array(
					'type'              => 'button',
					'label'             => __( 'Alert - Success', 'sd' ),
					'register'          => false,
					'formatter'         => 'QA_Alert_Success',
					'active_conditions' => array(
						'classes' => 'alert success'
					)
				),
				'alert-info'    => array(
					'type'              => 'button',
					'label'             => __( 'Alert - Info', 'sd' ),
					'register'          => false,
					'formatter'         => 'QA_Alert_Info',
					'active_conditions' => array(
						'classes' => 'alert info'
					)
				),
				'alert-warning' => array(
					'type'              => 'button',
					'label'             => __( 'Alert - Warning', 'sd' ),
					'register'          => false,
					'formatter'         => 'QA_Alert_Warning',
					'active_conditions' => array(
						'classes' => 'alert warning'
					)
				),
				'alert-danger'  => array(
					'type'              => 'button',
					'label'             => __( 'Alert - Danger', 'sd' ),
					'register'          => false,
					'formatter'         => 'QA_Alert_Danger',
					'active_conditions' => array(
						'classes' => 'alert danger'
					)
				),
			)
		);
		$this->shortcodes['ads-drop']   = array(
			'type'  => 'menu',
			'label' => __( 'Ads', 'sd' ),
			'items' => array(
				'ad1' => array(
					'type'              => 'button',
					'label'             => __( 'shortcode_ad1', 'sd' ),
					'register'          => false,
					'formatter'         => 'QA_Ad1',
					'active_conditions' => array(
						'classes' => 'shortcode_ad1'
					)
				),
				'ad2'    => array(
					'type'              => 'button',
					'label'             => __( 'shortcode_ad2', 'sd' ),
					'register'          => false,
					'formatter'         => 'QA_Ad2',
					'active_conditions' => array(
						'classes' => 'shortcode_ad2'
					)
				),
				'ad3' => array(
					'type'              => 'button',
					'label'             => __( 'shortcode_ad3', 'sd' ),
					'register'          => false,
					'formatter'         => 'QA_Ad3',
					'active_conditions' => array(
						'classes' => 'shortcode_ad3'
					)
				),
			)
		);
		$this->shortcodes['custom-title']   = array(
			'type'              => 'button',
			'label'             => __( 'Custom title', 'sd' ),
			'register'          => false,
			'formatter'         => 'QA_Custom_Title',
			'active_conditions' => array(
				'classes' => 'custom-title'
			)
		);
		$this->shortcodes['specs-drop']   = array(
			'type'  => 'menu',
			'label' => __( 'App info', 'sd' ),
			'items' => array(
				'specs' => array(
					'type'              => 'button',
					'label'             => __( 'Specs', 'sd' ),
					'register'          => false,
					'formatter'         => 'QA_APPSPECS',
					'active_conditions' => array(
						'classes' => 'specs'
					)
				),
				'faq' => array(
					'type'              => 'button',
					'label'             => __( 'FAQ', 'sd' ),
					'register'          => false,
					'formatter'         => 'QA_APPFAQ',
					'active_conditions' => array(
						'classes' => 'faqs'
					)
				)
			)
		);
	}

	/**
	 * Get Shortcodes
	 */
	public function get_shortcodes()
	{
		return $this->shortcodes;
	}
}
ShortcodeManager::init();
if(!function_exists('soft_shortcode')){
	function soft_shortcode(){
		return ShortcodeManager::init();
	}
}