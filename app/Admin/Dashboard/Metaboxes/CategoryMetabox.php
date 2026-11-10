<?php

namespace Softdown\Admin\Dashboard\Metaboxes;

if ( ! defined( 'ABSPATH' ) ) exit;


use Softdown\Admin\Dashboard\Fields\Box;
use Softdown\Admin\Dashboard\Fields\Button;
use Softdown\Admin\Dashboard\Fields\Form;
use Softdown\Admin\Dashboard\Fields\Icon;
use Softdown\Admin\Dashboard\Fields\Input;
use Softdown\Admin\Dashboard\Fields\Row;
use Softdown\Admin\Dashboard\Fields\Select;
use Softdown\Classes\ActionsLoader;

class CategoryMetabox extends Metabox{

	protected $name = 'category_meta';
    // Variables
    private $loader;

    //magic function, called on creation
    public function __construct(){
        $this->loader = new ActionsLoader;
        // Define here your metaboxes
    	  $this->setMetabox();
        $this->define_metabox_hooks();
        parent::__construct();
    }

  	public function setMetabox() {
  		$this->id = 'softdown-category-metabox';
  		$this->title = __('Qalab SoftDown', 'sd');
  		$this->callback = array( $this, 'render_meta_box' );
  		$this->screens = ['edit_categories', "edit_tags", "post", "software"];
  		$this->context = 'normal';
  		$this->priority = 'high';
  		// if(soft_option('soft_info_page')){
  		// 	$this->screen[] = 'page';
  		// }
  	}

    private function define_metabox_hooks() {
      $this->loader->add_action('admin_init', $this, 'admin_init');
      $this->loader->add_action('wp_ajax_save_'.$this->name, $this, 'save_'.$this->name);

    }


	/**
	 * Add hooks late enough for taxonomy object to be available for checks.
	 */
	public function admin_init() {
		add_action( sanitize_text_field( $this->get_taxonomy() ) . '_edit_form', [ $this, 'render_category_metabox' ]);
	}
    
	/**
	 * Getting the taxonomy from the URL.
	 *
	 * @return string
	 */
	private function get_taxonomy() {
		return filter_input( INPUT_GET, 'taxonomy', FILTER_DEFAULT, [ 'options' => [ 'default' => '' ] ] );
	}


    public function render_category_metabox()
    {
        $this->post_id = filter_input( INPUT_GET, 'tag_ID' );
        $this->setMetaboxForm($this->post_id);
        $this->render_meta_box();
    }
    
    public function save_category_meta()
    {
        
        /*if (!$this->autorized()) {
            return;
        }*/
        if(!$this->request->id){
            wp_send_json_error([
            'message' => __('Malformed data!', 'sd'),
            'code'	=>	'danger',
            ], 419);
        }
        update_term_meta($this->request->id, $this->name, $this->form->filter($this->request->getForm()));

        wp_send_json_success([
            'message' => __('Category options has been saved successfully!', 'sd'),
            'code'	=>	'success',
            'ok'	=>	true
        ]);
    }

    /**
     * getMetaboxes
     *
     * @return array $metaboxes
     */
    public function getMetaboxes()
    {
      global $post;
      return [
        Form::make("post")->content([
          Box::make([
            "title" => __("Category Layout", "sd"),
            "class" => "mg-b",
            "slideable" => true,
            "slidedown" => true,
            "footer" => true
          ])
          ->slot("content", [
            Row::make(["class" => "input__row"])->children([
              // Don't change this
              Input::make("id", $this->post_id)->type("hidden"),
              Input::make("nonce")->value(wp_create_nonce($this->name))->type("hidden"),
              Input::make("action", 'save_'.$this->name)->type("hidden"),
              // End
            ]),
            Input::make("website")
            ->label(__("Developer website", "sd"))
            ->if($this->get_taxonomy() == "developer"),
            Row::make(["class" => "input__row"])->children([
              Icon::make("icon")
              ->label(__("Icon", "sd")),
              Select::make("layout", "software")->options([
                [
                  "title" => __("Show as apps", "sd"),
                  "value" => "software"
                ],
                [
                  "title" => __("Show as posts", "sd"),
                  "value" => "post"
                ]
              ])
              ->titleKey("title")
              ->valueKey("value")
              ->label(__("Display", "sd")),
            ]),
            Row::make(["class" => "input__row"])->children([
              Select::make("childs", [])->options($this->getChilds($this->post_id))
              ->titleKey("name")
              ->valueKey("id")
              ->label(__("Childs to show on category page", "sd"))
              ->multiple()
              ->nullable()
              ->if(soft_option(($this->get_taxonomy() == "categories" ? "apps_" : "")."category.show_childs"))
            ])
          ])
          ->slot("footer", [
            Button::make("btn-primary")
            ->spin(true)
            ->label(__("Save changes", "sd"))
            ->events(["onClick" => "submit"])
          ])
        ])
        ->render()
      ];
    }

    public function getChilds($id){
      $childs = get_term_children($id, $this->get_taxonomy());
      $terms = get_terms( array(
        'taxonomy' => $this->get_taxonomy(),
        'include' => $childs,
        'hide_empty'  => false, 
        'orderby'  => 'include', // <--- 
      ) );
      return array_merge(array_map(function($term){
        return [
          "name"  => $term->name,
          "id"    => $term->term_id
        ];
      }, $terms), [
        [
        "name"  => __("Hide sub-categories", "sd"),
        "id"    => "none"
      ]]);
    }
		
	/**
	 * Set metabox form
	 *
	 * @param  mixed $postID
	 * @return void
	 */
	public function setMetaboxForm($postID)
	{
		global $soft_data;
		$soft_data = get_term_meta($postID ?? $this->post_id, $this->name, true);
		
	}

  public function init() {
      $this->loader->run();
  }
}
