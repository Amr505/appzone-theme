<?php

namespace Softdown\Classes;

if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Class to make requests
 */
class HttpRequest{

	protected $baseApiUrl = "http://qala.test/api/v2";

    public $errors = [];

    protected $args = [];

    protected $response = null;

    protected $status = null;
    
    public $environment = "prod";

	public function __construct($args = [])
    {
        if($this->environment != "local"){
            $this->baseApiUrl = "https://qalab.dev/api/v2";
        }
		$this->errors = new ErrorHandler();
        $defaults = array(
            'headers' => array(
                'User-Agent'    => 'SoftDown Theme - ' . THEME_VER,
            ),
            'body' => [
                'domain'  => home_url(),
                'php_ver' => phpversion(),
            ],
            'timeout'   => 15,
            'sslverify' => $this->environment !== "local"
        );
		$this->args = wp_parse_args($args, $defaults);

	}

    public function setEnv($env = "prod")
    {
        $this->environment = $env;
        return $this;
    }

	public static function get($path = null, $args = [])
	{
        $instance = new self();
        
		$instance->args = wp_parse_args($args, $instance->args);

        $url = $instance->isUrl($path) ? $path : $instance->baseApiUrl . $path;

        // For GET requests, WP ignores the 'body' argument. Move custom parameters to query string.
        $queryParams = isset($instance->args['body']) && is_array($instance->args['body']) ? $instance->args['body'] : [];
        unset($instance->args['body']);

        $standardArgs = ['timeout', 'redirection', 'user-agent', 'headers', 'cookies', 'sslverify'];
        foreach ($instance->args as $key => $value) {
            if (!in_array($key, $standardArgs)) {
                $queryParams[$key] = $value;
                unset($instance->args[$key]);
            }
        }

        if (!empty($queryParams)) {
            $url = add_query_arg($queryParams, $url);
        }

        try {
            $instance->response = wp_remote_get($url, $instance->args);
            $instance->status = wp_remote_retrieve_response_code( $instance->response );
            
            if ( !is_wp_error($instance->response) && 200 === $instance->status){
                $instance->response = json_decode($instance->response['body']);
                if( json_last_error() !== JSON_ERROR_NONE ) {
                    $instance->errors->add(__("Error handling body response", "sd"));
                }
            }
            else{
                $body = wp_remote_retrieve_body($instance->response);
                if (!empty($body)) {
                    $json = json_decode($body);
                    if (json_last_error() === JSON_ERROR_NONE && isset($json->error)) {
                        $instance->errors->add(__($json->error, "sd"));
                    } else {
                        $instance->errors->add(__(wp_remote_retrieve_response_message( $instance->response ), "sd"));
                    }
                } else {
                    $instance->errors->add(__(wp_remote_retrieve_response_message( $instance->response ), "sd"));
                    $instance->errors->add(__("An error occured", "sd"));
                }
            }
        } catch (\Throwable $th) {
            $instance->errors->add(__($th->getMessage(), "sd"));
        }
		return $instance;
	}
    
	public static function post($path = null, $args = [])
	{
        $instance = new self();

		$instance->args = wp_parse_args($args, $instance->args);
        
        $url = $instance->isUrl($path) ? $path : $instance->baseApiUrl . $path;

        // For POST, ensure custom parameters are placed inside the body array
        $standardArgs = ['timeout', 'redirection', 'user-agent', 'headers', 'cookies', 'sslverify', 'body'];
        foreach ($instance->args as $key => $value) {
            if (!in_array($key, $standardArgs)) {
                if (!isset($instance->args['body']) || !is_array($instance->args['body'])) {
                    $instance->args['body'] = [];
                }
                $instance->args['body'][$key] = $value;
                unset($instance->args[$key]);
            }
        }

        try {
            $instance->response = wp_remote_post($url, $instance->args);
            
            $instance->status = wp_remote_retrieve_response_code( $instance->response );
            if ( !is_wp_error($instance->response) && 200 === $instance->status){
                $instance->response = json_decode($instance->response['body']);
                if( json_last_error() !== JSON_ERROR_NONE ) {
                    $instance->errors->add(__("Error handling body response", "sd"));
                }
            }
            else{
                $body = wp_remote_retrieve_body($instance->response);
                if (!empty($body)) {
                    $json = json_decode($body);
                    if (json_last_error() === JSON_ERROR_NONE && isset($json->error)) {
                        $instance->errors->add(__($json->error, "sd"));
                    } else {
                        $instance->errors->add(__("There was an error contacting the server, please contact us to solve this issue.", "sd"));
                    }
                } else {
                    $instance->errors->add(__("There was an error contacting the server, please contact us to solve this issue.", "sd"));
                }
            }
        } catch (\Throwable $th) {
            $instance->errors->add(__($th->getMessage(), "sd"));
        }

		return $instance;
	}

    public static function download( $url, $filename = null) {

        $instance = new self();

        if ( ! $url ) {
            $instance->errors->add(__("Invalid URL provided.", "sd"));
            return false;
        }
        if ( ! $filename ) {
            $instance->errors->add(__("Invalid Filename provided.", "sd"));
            return false;
        }
    
        $tmpfname = wp_tempnam( $filename );
        if ( ! $tmpfname ) {
            $instance->errors->add(__("Could not create temporary file.", "sd"));
        }
        if($instance->errors->isNotEmpty()){
            return $instance;
        }

        // Move body parameters to query string just like we do for get()
        $queryParams = isset($instance->args['body']) && is_array($instance->args['body']) ? $instance->args['body'] : [];
        unset($instance->args['body']);

        $standardArgs = ['timeout', 'redirection', 'user-agent', 'headers', 'cookies', 'sslverify', 'stream', 'filename'];
        foreach ($instance->args as $key => $value) {
            if (!in_array($key, $standardArgs)) {
                $queryParams[$key] = $value;
                unset($instance->args[$key]);
            }
        }

        if (!empty($queryParams)) {
            $separator = (parse_url($url, PHP_URL_QUERY) == NULL) ? '?' : '&';
            $url .= $separator . http_build_query($queryParams);
        }

        $response = wp_remote_get(
            $url,
            array_merge($instance->args, array(
                'timeout'  => 300,
                'stream'   => true,
                'filename' => $tmpfname,
            ))
        );
        
        if ( is_wp_error( $response ) ) {
            $instance->errors->add(__(wp_remote_retrieve_response_message( $response ), "sd"));
            unlink( $tmpfname );
            return $instance;
        }
    
        $instance->status = wp_remote_retrieve_response_code( $response );

        if ( 200 !== $instance->status ) {
            $data = array(
                'code' => $instance->status,
            );
    
            // Retrieve a sample of the response body for debugging purposes.
            $tmpf = fopen( $tmpfname, 'rb' );
    
            if ( $tmpf ) {
                /**
                 * Filters the maximum error response body size in `download_url()`.
                 *
                 * @since 5.1.0
                 *
                 * @see download_url()
                 *
                 * @param int $size The maximum error response body size. Default 1 KB.
                 */
                $response_size = apply_filters( 'download_url_error_max_body_size', KB_IN_BYTES );
    
                $data['body'] = fread( $tmpf, $response_size );
                fclose( $tmpf );
            }
    
            unlink( $tmpfname );
            
            $instance->errors->add(__(wp_remote_retrieve_response_message( $response ), "sd"));

            return $instance;        
        }
    
        $content_disposition = wp_remote_retrieve_header( $response, 'content-disposition' );
    
        if ( $content_disposition ) {
            $content_disposition = strtolower( $content_disposition );
    
            if ( 0 === strpos( $content_disposition, 'attachment; filename=' ) ) {
                $tmpfname_disposition = sanitize_file_name( substr( $content_disposition, 21 ) );
            } else {
                $tmpfname_disposition = '';
            }
    
            // Potential file name must be valid string.
            if ( $tmpfname_disposition && is_string( $tmpfname_disposition )
                && ( 0 === validate_file( $tmpfname_disposition ) )
            ) {
                $tmpfname_disposition = dirname( $tmpfname ) . '/' . $tmpfname_disposition;
    
                if ( rename( $tmpfname, $tmpfname_disposition ) ) {
                    $tmpfname = $tmpfname_disposition;
                }
    
                if ( ( $tmpfname !== $tmpfname_disposition ) && file_exists( $tmpfname_disposition ) ) {
                    unlink( $tmpfname_disposition );
                }
            }
        }

        $instance->response = (object)[
            "temp"  => $tmpfname
        ];

        return $instance;
    }

    public function isUrl($url = ''){
        $regex = "((https?|ftp)\:\/\/)?";
        $regex .= "([a-z0-9+!*(),;?&=\$_.-]+(\:[a-z0-9+!*(),;?&=\$_.-]+)?@)?";
        $regex .= "([a-z0-9-.]*)\.([a-z]{2,3})";
        $regex .= "(\:[0-9]{2,5})?";
        $regex .= "(\/([a-z0-9+\$_-]\.?)+)*\/?";
        $regex .= "(\?[a-z+&\$_.-][a-z0-9;:@&%=+\/\$_.-]*)?";
        $regex .= "(#[a-z_.-][a-z0-9+\$_.-]*)?";
        return preg_match("/^$regex$/i", $url);
    }

    public function isSuccessful()
    {
       return $this->errors->isEmpty(); 
    }

    public function json()
    {
       return $this->response; 
    }

    public function array()
    {
       return json_decode($this->response); 
    }

    public function status()
    {
       return $this->status; 
    }

    public function getResponse()
    {
       return $this->response; 
    }
    
}