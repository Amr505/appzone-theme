<?php

namespace Softdown\Admin\Dashboard\Metaboxes;

if ( ! defined( 'ABSPATH' ) ) exit;

use Softdown\Admin\Dashboard\Blocks\BannerBlock;
use Softdown\Admin\Dashboard\Blocks\CategoryBlock;
use Softdown\Admin\Dashboard\Blocks\GridBlock;
use Softdown\Admin\Dashboard\Blocks\GridPostBlock;
use Softdown\Admin\Dashboard\Blocks\OneColumnBlock;
use Softdown\Admin\Dashboard\Blocks\OneColumnPostBlock;
use Softdown\Admin\Dashboard\Blocks\SliderBlock;
use Softdown\Admin\Dashboard\Blocks\TwoColumnsBlock;
use Softdown\Admin\Dashboard\Fields\Box;
use Softdown\Admin\Dashboard\Fields\Builder;
use Softdown\Admin\Dashboard\Fields\Button;
use Softdown\Admin\Dashboard\Fields\Checkbox;
use Softdown\Admin\Dashboard\Fields\Form;
use Softdown\Admin\Dashboard\Fields\Input;
use Softdown\Admin\Dashboard\Fields\Row;

class BuilderMetabox extends Metabox{

	protected $name = 'soft_builder';
	
	/**
	 * 
	*/
	public function getForm()
	{
		return [
			Form::make("builder")->content([
				Row::make(["class" => "sd-grid sd-gap-12 sd-grid-cols-3 mg-b-20 mg-t-20"])->children([
					Checkbox::make("enable", false)
					->label(__("Enable page builder", "sd"))
					->events([
						"onClick" => [
							"setDataItem" => [
								"item.post.enable_software" => true
							],
							"submit" => []
						]
					]),
					Row::make(["class" => "input__row"])->children([
						// Don't change this
						Input::make("id", $this->post_id)->type("hidden"),
						Input::make("nonce")->value(wp_create_nonce($this->name))->type("hidden"),
						Input::make("action", "save_" . $this->name)->type("hidden"),
						// End
					])
				]),     
				Box::make([
				"title" => __("Page builder", "sd"),
				"class" => "mg-b",
				"slideable" => true,
				"slidedown" => true,
				"footer" => true
				])
				->slot("content", [
					Builder::make()->blocks([
						SliderBlock::class,
						OneColumnBlock::class,
						TwoColumnsBlock::class,
						GridBlock::class,
						GridPostBlock::class,
						OneColumnPostBlock::class,
						CategoryBlock::class,
						BannerBlock::class,
					]),
				])
				->slot("footer", [
					Button::make("btn-primary")
					->spin(true)
					->label(__("Save changes", "sd"))
					->events(["onClick" => "submit"])
				])
				->args([
					"depondsOn" =>  [
					  "prop"    => "item.enable",
					  "value"   => true,
					  "comparator"=> "=="
					]
				])
			])
			->if(get_post_type() === "page")
			->render()
		];  
	}

	public function save_soft_builder()
	{
		$message = __('Blocks has been saved successfully!', 'sd');

		if(!$this->request->id){
			wp_send_json_error([
			'message' => __('Malformed data!', 'sd'),
			'code'	=>	'danger',
			], 419);
		}

		// Set post id
		$this->post_id = $this->request->id;
		if(!$this->request->enable){
			$message = null;
			delete_post_meta($this->request->id, 'soft_builder');
		}
		else{
			$this->form->save($this->request->inputs());
			delete_post_meta($this->request->id, 'soft_system');
			delete_post_meta($this->request->id, 'soft_post_type');
		}
		if(!$this->request->blocks){
			$message = null;
		}
		wp_send_json_success([
			'message' => $message,
			'code'	=>	'success',
			'ok'	=>	true
		]);
	}
}
