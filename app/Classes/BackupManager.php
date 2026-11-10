<?php

namespace Softdown\Classes;

if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Class to handle theme backups
 */
class BackupManager{

	private static $instance;

	protected $backups = [];

    protected $source;

    protected $destination;

    protected $filename;

	protected $errors;

    protected $skips = ["resources", "node_modules"];

	public function __construct($source = null, $destination = null, $filename = null)
    {
		$this->destination = $destination ?? WP_CONTENT_DIR . "/__softdown_backups__";
        $this->source = $source ?? get_template_directory();
        $this->filename = $filename ?? wp_get_theme(get_template())->get("Name") . "-" . THEME_VER . ".zip";
		$this->errors = new ErrorHandler();

	}

	public static function init()
	{
		if ( is_null( self::$instance ) )
		{
		  self::$instance = new self();
		}
		return self::$instance;
	}

    public function create()
    {
        try {
            if ( ! file_exists( $this->destination ) ) {
                wp_mkdir_p( $this->destination );
            }
            $backupPath = $this->destination . "/" . $this->filename;

            if(file_exists($backupPath)){
                return true;
            }

            $zip = new \ZipArchive;
            $override = $zip->open($backupPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE);
            if ($override !== TRUE ) {
                return false;
            }


            $dir = new \RecursiveDirectoryIterator($this->source);

            // Skip developement folders
            $files = new \RecursiveCallbackFilterIterator($dir, function ($current, $key, $iterator) {
                // Allow recursion
                if(in_array($current->getFilename(), $this->skips)){
                    return false;
                }
                if ($iterator->hasChildren()) {
                    return true;
                }
                return true;
            });

            foreach (new \RecursiveIteratorIterator($files) as $name => $file){
                // Skip directories (they would be added automatically)
                if (!$file->isDir())
                {
                    // Get real and relative path for current file
                    $filePath = $file->getRealPath();
                    $relativePath = substr($filePath, strlen($this->source) + 1);
                    // Add current file to archive
                    $zip->addFile($filePath, THEME_NAME . '/' . $relativePath);
                }
            }
            $zip->close();
            return true;
        } catch (\Throwable $th) {
            $this->errors->add(__($th->getMessage(), "sd"));
        }
    }

	/** 
	 * Get backups
	 */
	public function backups(){
		$backups = [];
        if ( ! file_exists( $this->destination ) ) {
            wp_mkdir_p( $this->destination );
        }
        $files = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($this->destination),
            \RecursiveIteratorIterator::LEAVES_ONLY
        );

        foreach ($files as $name => $file){
            // Skip directories (they would be added automatically)
            if (!$file->isDir() && strpos($file->getFilename(), THEME_NAME) !== false && $file->getExtension() == "zip")
            {
                $backups[] = [
                    "name" => $file->getFilename(),
                    "path" => $file->getRealPath(),
                    "created_at"    =>  date('Y-m-d H:i:s', $file->getCTime())
                ];
            }
        }

        return $backups;
        
	}

    public function delete($file)
    {
        if(file_exists($file)){
            unlink($file);
        }
    }
    
}