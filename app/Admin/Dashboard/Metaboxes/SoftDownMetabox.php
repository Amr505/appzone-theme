<?php

namespace Softdown\Admin\Dashboard\Metaboxes;

if ( ! defined( 'ABSPATH' ) ) exit;

use Softdown\Classes\ActionsLoader;
use Softdown\Classes\IconsGenerator;

class SoftDownMetabox extends Metabox{

    // Variables
    private $loader;

    // Define Qalab metaboxes

    /**
     * Metabox for software details
     */
    protected $softwareMetabox;

    /**
     * Metabox for post options
     */
    protected $postMetabox;

    /**
     * Metabox for software permalink
     */
    protected $permalinkMetabox;

    /**
     * Metabox for builder pqge
     */
    protected $builderMetabox;

    //magic function, called on creation
    public function __construct(){
        $this->loader = new ActionsLoader;
        $this->softwareMetabox  = new SoftwareMetabox();
        $this->postMetabox      = new PostMetabox();
        $this->permalinkMetabox = new PermalinkMetabox();
        $this->builderMetabox = new BuilderMetabox();
        // Define here your metaboxes
    		$this->setMetabox();
        $this->define_metabox_hooks();
    }

  	public function setMetabox() {
  		$this->id = 'softdown-metabox';
  		$this->title = __('Qalab SoftDown', 'sd');
  		$this->callback = array( $this, 'render_meta_box' );
  		$this->screens = ['software', 'post', 'page'];
  		$this->context = 'normal';
  		$this->priority = 'high';
  		// if(soft_option('soft_info_page')){
  		// 	$this->screen[] = 'page';
  		// }
  	}

    private function define_metabox_hooks() {
      $this->loader->add_action('admin_init', $this, 'add_meta_box');
      $this->loader->add_action('wp_ajax_save_software_infos', $this->softwareMetabox, 'save_software_infos');
      $this->loader->add_action('wp_ajax_save_post_options', $this->postMetabox, 'save_post_options');
      $this->loader->add_action('wp_ajax_save_permalink', $this->permalinkMetabox, 'save_permalink');
      $this->loader->add_action('wp_ajax_save_soft_builder', $this->builderMetabox , 'save_soft_builder');
      $this->loader->add_action('wp_ajax_save_icons', IconsGenerator::init(), 'save_icons');
    }
    
    /**
     * getMetaboxes
     *
     * @return array $metaboxes
     */
    public function getMetaboxes()
    {
      global $post;

      $metaboxes = [
        $this->postMetabox->setPostId($post->ID)->getForm(), 
        $this->softwareMetabox->setPostId($post->ID)->getForm(),
        $this->permalinkMetabox->setPostId($post->ID)->getForm()
      ];
      if(get_post_type() === "page"){
        array_unshift($metaboxes, $this->builderMetabox->setPostId($post->ID)->getForm());
      }
      return $metaboxes;
    }

    public function init() {
        $this->loader->run();
    }
}
