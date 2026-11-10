<?php

namespace Softdown\Admin\Dashboard\Blocks;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly


/**
 * Basic block class
 */
abstract class BaseBlock
{
    
    protected $title;

    function __construct(){}

    /**
     * Field id
     * @param string
     */
    static public function make()
    {
        $instance = new static;
        return $instance;
    }

    public function getCategories($taxonomy = "software")
    {
        global $softCats;
        
        if(isset($softCats[$taxonomy]) && $taxonomy !== "all"){
            return $softCats[$taxonomy];
        }
		$args = array(
			'hide_empty'    => false,
			'hierarchical'    => true
		);
        $softCats = [];
		$taxes = ['category'];
		// Retreive available categories
	    if(soft_option("enable_apps_category")){
	        $taxes[] = 'categories';
	    }
	    if(soft_option("enable_developer")){
	        $taxes[] = 'developer';
	    }
        
        $taxes = apply_filters( "tax_list_filter", $taxes );
		$categories_obj = get_terms($taxes, $args);
		if(!empty($categories_obj) && !is_wp_error( $categories_obj )){
			foreach ($categories_obj as $category) {
                if(!empty($category)){
                    $softCats[] = [
                        'id' 	=> $category->term_id,
                        'name' 	=> $category->name
                    ];
                }
			}
		}
        return $softCats;
    }

    public function getTitle()
    {
        if($this->title){
            return $this->title;
        }
        $clsName = preg_replace("/[A-Z]/", "-" . "$0", lcfirst((new \ReflectionClass($this))->getShortName()));
        $this->title = _tr(strtolower($clsName));
        return $this->title;
    }

    public function fields()
    {   
        return [];
    }

    public function render()
    {   
        return $this->fields();
    }
}
