<?php
if ( ! defined( 'ABSPATH' ) ) exit;

if(is_admin()){
	add_action('wp_ajax_save_file', 'save_file');
	add_action('wp_ajax_nopriv_save_file', 'save_file');
	function save_file()
	{
		if(!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], "upload_file")){
			wp_send_json_error([
				'message' => __('Permission denied!', 'sd'),
				'code'	=>	'danger',
				'ok'	=>	false,
			], 401);
		}

		$wp_upload_dir =  wp_upload_dir();
		$message = __("File has been uploaded successfully!", "sd");

		if(!empty($wp_upload_dir["basedir"])){
			$upload_dir = $wp_upload_dir["basedir"];
			$upload_url = $wp_upload_dir["baseurl"];
			if(isset($_POST['dir'])){
				$dir = $_POST['dir'];
				$upload_dir = $upload_dir .DIRECTORY_SEPARATOR. $dir;
				$upload_url = $wp_upload_dir["baseurl"] ."/". $dir;
			}
		}
		if ( ! file_exists( $upload_dir ) ) {
			wp_mkdir_p( $upload_dir );
		}
		$filename = wp_unique_filename( $upload_dir, $_FILES['file']['name'] );
		$success = move_uploaded_file( $_FILES['file']['tmp_name'], $upload_dir .DIRECTORY_SEPARATOR. $filename);
		$fileUrl = $upload_url ."/". $filename;
		// Check the type of file. We'll use this as the 'post_mime_type'.
		$filetype = wp_check_filetype( basename( $filename ), null );

		if(isset($_POST['db'])){
			// Prepare an array of post data for the attachment.
			$attachment = array(
				'guid'           => $fileUrl, 
				'post_mime_type' => $filetype['type'],
				'post_title'     => preg_replace( '/\.[^.]+$/', '', basename( $filename ) ),
				'post_content'   => '',
				'post_status'    => 'inherit'
			);
			// Insert the attachment.
			$attach_id = wp_insert_attachment( $attachment, $dir. "/" . $filename);
		}
		
		if($success){
			wp_send_json_success([
				'message' => $message,
				'code'	=>	'success',
				'ok'	=>	true,
				"path"	=> $fileUrl,
			]);
		}
		else{
			wp_send_json_error([
				'message' => __("Faild to upload the file.", "sd"),
				'code'	=>	'danger',
				'ok'	=>	false,
			]); 
		} ;
	}
}