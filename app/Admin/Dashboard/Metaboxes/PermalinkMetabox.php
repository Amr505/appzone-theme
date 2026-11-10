<?php

namespace Softdown\Admin\Dashboard\Metaboxes;

if ( ! defined( 'ABSPATH' ) ) exit;

use Softdown\Admin\Dashboard\Fields\Box;
use Softdown\Admin\Dashboard\Fields\Button;
use Softdown\Admin\Dashboard\Fields\Form;
use Softdown\Admin\Dashboard\Fields\Input;
use Softdown\Admin\Dashboard\Fields\Row;
use Softdown\Admin\Dashboard\Fields\Slug;

class PermalinkMetabox extends Metabox{

	protected $name = 'soft_permalink';
	
	/**
	 * 
	*/
	public function getForm()
	{
		global $post;
		$permalink = urldecode(!empty($post->post_name) ? $post->post_name : sanitize_title($post->post_title));
    	$system = get_post_meta($this->post_id, 'soft_system', true) ?? "android";

		return [
			Form::make("permalink")->content([
				Box::make([
				"title" => __("Software Permalink", "sd"),
				"class" => "mg-b",
				"slideable" => true,
				"slidedown" => false,
				"footer" => true
				])
				->slot("content", [
					Row::make(["class" => "input__row"])->children([
						// Don't change this
						Input::make("id", $this->post_id)->type("hidden"),
						Input::make("nonce")->value(wp_create_nonce("save_permalink"))->type("hidden"),
						Input::make("action", "save_permalink")->type("hidden"),
						Slug::make("soft_post_permalink")
						->value($permalink)
						->path(get_home_url(null, $system ? $system : "android"))
						->label(__("Software permalink", "sd")),
						// End
					]),
				])
				->slot("footer", [
					Button::make("btn-primary")
					->spin(true)
					->label(__("Save changes", "sd"))
					->events(["onClick" => "submit"])
				])
			])
			->if(get_post_type() === "software")
			->render()
		];  
	}

	public function save_permalink($data)
	{
		if(!$this->request->id || !$this->request->soft_post_permalink){
		  wp_send_json_error([
			'message' => __('Malformed data!', 'sd'),
			'code'	=>	'danger',
		  ], 419);
		}

		// Set post id
		$this->post_id = $this->request->id;

		$slug = sanitize_title($this->request->soft_post_permalink);
		$system = get_post_meta($this->post_id, 'soft_system', true);
		if(empty($system)){
			update_post_meta($this->post_id, 'soft_system', defaultOS());
		}
		// Update slug and make it unique
		$new_slug = wp_unique_post_slug($slug, $this->post_id, get_post_status($this->post_id), 'software', null);
		
		wp_update_post( [
			'ID'           => $this->post_id,
			'post_name'    => $new_slug,
		]);
		wp_send_json_success([
			'message' => __('Software permalink has been updated successfully! Reload the page', 'sd'),
			'code'	=>	'success',
			'ok'	=>	'true',
		]);
	}
}
