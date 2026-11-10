<?php

namespace Softdown\Classes;

if ( ! defined( 'ABSPATH' ) ) exit;

class SoftwareMetabox{
  use MetaboxTrait;

	private $metabox_name = 'software_infos';
	private $nonce_action = 'soft_nonce_action';

	public function __construct() {
    	$this->metabox = new Field($this->metabox_name, $this->post_id);
	}

  /**
   *
   *
   */
   public function getFields($id = null)
   {
      $this->metabox = new Field($this->metabox_name, $id);
      $this->metabox->fillFieldValue('id', $id);
      return $this->metabox->getOptions();
   }

	/**
	 * Save software details
	 */
	public function save_software_infos()
	{
  		global $get_meta;

      /*if (!$this->autorized()) {
        return;
      }*/
      if(!$this->isValidData()){
        wp_send_json_error([
          'message' => __('Malformed data!', 'sd'),
          'code'	=>	'danger',
        ], 419);
      }

      // Delete Software details if reset is submitted
      if(isset($this->fields['reset'])){
  				$this->delete('soft_system');
  				$this->delete('soft_post_type');
  				$this->delete($this->metabox_name);
          wp_send_json_success([
    				'message' => __('Software details has been successfully removed!', 'sd'),
    				'code'	=>	'success',
    				'reload' => $reload,
    			]);
      }

      // Update software details

      $this->saveData();

			// Check if default rating submited by post author
			// and check if post not already rated then save dafault value
			if(isset($this->fields['rate']) && !soft_rating()->isRated($this->post_id)){
				soft_rating()->saveRate($this->post_id, [
					'raters' =>	1,
					'rates' =>	soft_rating()->formatRate($this->fields['rate']),
				]);
      }


			$get_meta = get_post_custom( $this->post_id );
			$reload = get_meta('soft_system') !== $this->getFieldValue('system');
			// update post type
			$this->update('soft_post_type', 'software');
			// update software system
			$system = $this->fields['system'] ?? defaultOS();
			$this->update('soft_system', $system);

			wp_send_json_success([
				'message' => __('Software details has been successfully saved!', 'sd'),
				'code'	=>	'success',
				'reload' => $reload,
			]);
	}

}
