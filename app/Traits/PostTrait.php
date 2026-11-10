<?php

namespace Softdown\Traits;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

Trait PostTrait {

	public function autorized()
	{
			// Add nonce for security and authentication.
			$nonce_name = isset( $_POST['soft_nonce'] ) ? $_POST['soft_nonce'] : '';
      // Check if not an autosave.
      if ( wp_is_post_autosave( $this->post_id ) || wp_is_post_revision( $this->post_id ) ) {
          return false;
      }
      // Check if nonce is set and valid.
      // Check if user has permissions to save data.
      if (! wp_verify_nonce( $nonce_name, $this->nonce_action ) || ! current_user_can( 'edit_post', $this->post_id ) ) {
          return false;
      }
			cache()->remove('index-blocks'.$this->post_id);
      return true;
	}

	public function update($key = '', $value = '')
	{
		if($this->has($key)){
			$this->delete($key);
		}
		update_post_meta($this->post_id, $key, $value);
		return true;
	}

	public function delete($key = '')
	{
		if (null !== $key) {
			delete_post_meta($this->post_id, $key);
		}
	}

	public function has($key = '')
	{
		return get_post_meta($this->post_id, $key, true);
	}
	public function clean(&$value)
	{
  		$value = htmlspecialchars(stripslashes( $value ));
  		return $value;
	}

  /**
   *  Check if data is valid
   *  @return bool
   */
  private function isValidData()
  {
    if(isset($_POST['data']) && !empty($_POST['data'])){
      $this->infos = json_decode(stripslashes($_POST['data']), true);
      return  is_array($this->infos) && isset($this->infos['id']);
    }
    return false;
  }

  /**
   *  Check if field is excluded to be saved in data
   *  @return bool
   */
  private function isExcluded($info, $fields = [])
  {
    // if(empty($fields)){
    //   $FieldClass = new Field($this->fields_group, $this->post_id);
    //   $fields = $FieldClass->getFileOptions();
    // }
    // foreach($fields as $field){
    //   if(!isset($field['name']) || !isset($field['excluded'])){
    //     continue;
    //   }elseif($field['name'] === $info){
    //     return $field['excluded'] === true;
    //   }
    //   elseif(isset($field['fields'])){
    //     return $this->isExcluded($info, $field['fields']);
    //   }
    // }
    // return false;
  }
}
