<?php

/**
 * Block Generator will be responsible for creating blocks
 */
class BlockGenerator
{
	/**
	 * Block Generator instance
	 */
	private static $instance;

	/**
	 * The block setting
	 */
	protected $block = [];

	/**
	 * Category id
	 */
	protected $cat_id = null;

	/**
	 * Category id
	 */
	protected $category = null;

	/**
	 * Operating system
	 */
	protected $system = null;

	/**
	 * Block id
	 */
	protected $block_id = null;

	/**
	 * Block title
	 */
	protected $title = '';

	/**
	 * Block icon
	 */
	protected $icon = '';

	/**
	 * Block more button
	 */
	protected $enable_more = true;

	/**
	 * Number of results
	 */
	protected $perPage = 6;

	/**
	 * Results orderby
	 */
	protected $orderby = 'rand';

	/**
	 * Results order
	 */
	protected $order = 'DESC';

	/**
	 * Excluded from results
	 */
	protected $excluded = [];

	/**
	 * Included in results
	 */
	protected $include = [];

	/**
	 * Block posts
	 */
	protected $posts = '';

	/**
	 * Post type
	 */
	protected $post_types = ['software', 'post'];

	/**
	 * Block html
	 */
	protected $view = '';

	/**
	 * Enable block header
	 * @var
	 */
	protected $enable_block_header = true;

	/**
	 * Code to insert after block head
	 * @var string
	 */
	protected $afterHead;

	/**
	 * Code to insert before block footer
	 * @var string
	 */
	protected $beforeFooter;

	/**
	 * Css classes
	 * @var array
	 */
	protected $cls = [];

	/**
	 * Block Generator constuctor
	 * @param 
	 */
	private function __construct()
	{
	}

	/**
	 * Set Instance and return it
	 */
	public static function getInstance()
	{
		return new self();
	}

	/**
	 * Set block 
	 * @param array
	 */
	public function set($block)
	{
		$this->block = $block;
		$this->block_id = $this->get('id', '');
		$this->title = $this->get('title');
		$this->icon = $this->get('icon');
		$this->enable_more = $this->get('enable_more', $this->enable_more);
		$this->view = '/app/views/blocks/'.$this->block_id.'.php';
		$this->orderby = $this->get('orderby', $this->orderby);
		$this->order = $this->get('order', $this->order);
		$this->category = $this->get('category', $this->category);
		$this->system = $this->get('system') === 'all' ? false : $this->get('system');
		$this->excluded = $this->get('exclude', $this->excluded);
		$this->perPage = $this->get('perPage', $this->perPage);
		$this->include = array_map(function($post){
			return $post["id"];
		}, $this->get('include', $this->include));
		$this->setPostType();
		$this->cls[] = $this->block_id;
		$this->cls[] = $this->get('css_cls', "");
		$this->posts = $this->getPosts();
		return $this;
	}

	/**
	 * Get posts based on category id;
	 */
	private function getPosts()
	{
		return soft_query(
			[
				"type" 		=> $this->post_types, 
				"order" 	=> $this->order, 
				"orderby" 	=> $this->orderby, 
				"perPage" 	=> $this->perPage, 
				"cat" 		=> $this->category, 
				"system" 	=> $this->system, 
				"excluded" 	=> $this->excluded, 
				"cat" 		=> $this->category, 
				"software" 	=> $this->isForSoftware(),
				"include" 	=> $this->include,
			]
		);
	}

	/**
	 * Check if block has a given setting
	 * @param string
	 * @return mixed
	 */
	private function has($setting)
	{
		return isset($this->block[$setting]);
	}

	/**
	 * Check and return a given setting
	 * @param string
	 * @return mixed
	 */
	private function get($setting, $default = null)
	{
		return $this->block[$setting] ?? $default;
	}

	/**
	 * Return the software title according to block setting
	 * @return string
	 */
	private function softTitle()
	{
		$title = get_the_title();
		if($this->has('software_title') && $this->get('software_title') !== 'post_title'):
			$title = !empty(soft_info('name')) ? soft_info('name'): $title;
		endif;
		return $title;
	}

	/**
	 * Check if soft infos enabled
	 * and the software block has 'post' in post type
	 */
	public function oldSoft(){
		return (soft_option('enable_soft_info') && in_array('post', $this->post_types) && $this->get('id') !== 'block_related_post' && $this->get('id') !== 'block_grid_post');
	}

	/**
	 * Check if block accept only software posts
	 * according to block type
	 */
	private function isForSoftware(){
		$post_type = $this->get("post_type");
		if(is_array($post_type)){
			return in_array("software", $post_type);
		}
		return $post_type == "software";
	}

	/**
	 *
	 */
	private function setPostType()
	{
		if(soft_option('soft_info_page')){
			$this->post_types[] = 'page';
		}
	}

	/**
	 * Set link of header more button
	 */
	public function link()
	{
		$category = $this->category[0] ?? $this->category;
		if(!empty($category) && !is_wp_error($link = get_term_link($category))){
		  return $link;
		}
		return null;
	}

	/**
	 * Convert $cls to string 
	 * @param bool
	 * @return string
	 */
	public function getStringCls($echo = true)
	{
		$output = '';
		if(is_array($this->cls)){
			foreach ($this->cls as $class) {
				if(!empty($class)){
					$output .= ' '.$class;
				}
			}
		}
		if(!$this->title){
			$output .= ' no-header';
		}
		if($this->unique){
			$output .= ' '.$this->unique;
		}
		if(!$echo){
			return $output;
		}
		echo $output;
	}

	/**
	 * Block generation
	 */
	public function render()
	{
		$this->include($this->view);
	}

	/**
	 * Include block part
	 * @param string
	 */
	public function partials($partName)
	{
		$this->include("/app/views/blocks/partials/{$partName}.php");
	}

	/**
	 * Include a partial
	 * @param string
	 * @return void | null
	 */
	public function include($template)
	{
		$template = locate_template($template, false);
	    if (!$template) {
	        return;
	    }
	    include($template);

	}

    public function __get($prop)
	{
        return $this->get($prop, $def = null);
	}
}
if(!function_exists('block')){
	function block(){
		$block_generator = BlockGenerator::getInstance();
		return $block_generator;
	}
}