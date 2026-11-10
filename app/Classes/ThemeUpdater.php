<?php

namespace Softdown\Classes;

use Softdown\Admin\Dashboard\Helpers\Form;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

/**
 * Class for theme update
 */
class ThemeUpdater{

	protected $data = null;
    
	protected $errors;

    protected $form;

    /**
     * Transient key used to prevent concurrent updates
     */
    const LOCK_KEY = 'softdown_updating';
    const LOCK_TIMEOUT = 300; // 5 minutes

    public function __construct($form)
    {
		$this->errors = new ErrorHandler();
        $this->form = is_array($form) ? new Form($form) : $form;
    }

	public function update(){
        if (get_transient(self::LOCK_KEY)) {
            $this->logError('Update already in progress, skipping.');
            return false;
        }

		if($this->hasUpdate()){
            set_transient(self::LOCK_KEY, true, self::LOCK_TIMEOUT);
            try {
                if($this->form->backup_theme){
                    BackupManager::init()->create();
                }
                $result = $this->downloadUpdateFile();
            } catch (\Exception $e) {
                $this->logError('Update failed with exception: ' . $e->getMessage());
                $result = false;
            }
            delete_transient(self::LOCK_KEY);
            return $result;
        }
        return false;
        return $this->downloadUpdateFile();
	}

    public function hasUpdate()
    {
        $return = false;
        $response = HttpRequest::get("/check", ["php_ver" => phpversion()]);
        if($response->isSuccessful()){
            $this->form->fill("latest_version", $response->json()->ver);
            if(version_compare($response->json()->ver, THEME_VER, '>')){
                $return = true;
           }
        } else {
            foreach($response->errors->all() as $err) {
                $this->errors->add($err);
            }
        }
        
        $this->form->fill("last_check", date("Y-m-d:H:i:s"));
        $this->form->save()->fresh();
        return $return;

    }

    public function errors()
    {
        return $this->errors;
    }

    private function downloadUpdateFile()
    {
        $response = HttpRequest::get("/dl", []);
        if(!$response->isSuccessful() || empty($response->json()->link)){
            if ($response->errors->isNotEmpty()) {
                $this->errors->add($response->errors->last());
            } else {
                $this->errors->add(__('Failed to get download link from server.', 'sd'));
            }
            $this->logError('Failed to get download link from server.');
            return false;
        }

        $filename = THEME_NAME . "-" . $this->form->latest_version . ".zip";
        $download = HttpRequest::download($response->json()->link, $filename);
        if(!$download->isSuccessful() || !file_exists($download->json()->temp)){
            $this->errors->add($download->errors->last());
            $this->logError('Failed to download update file.');
            return false;
        }

        $tempFile = $download->json()->temp;
        $result = $this->extractUpdate($tempFile);
        @unlink($tempFile);
        return $result;
    }

    /**
     * Extract update zip safely: extracts to a temp directory first,
     * then copies files to the theme directory to prevent partial corruption.
     *
     * @param string $zipPath Path to the downloaded zip file
     * @return bool
     */
    private function extractUpdate($zipPath)
    {
        $zip = new \ZipArchive;
        $res = $zip->open($zipPath);

        if ($res !== true) {
            $this->errors->add(__("Failed to open the update file.", "sd"));
            $this->logError('ZipArchive::open() failed with code: ' . $res);
            return false;
        }

        if ($zip->numFiles === 0) {
            $zip->close();
            $this->errors->add(__("The update file is empty.", "sd"));
            return false;
        }

        // Detect the root directory inside the zip (e.g. "softdown/")
        $rootDir = $this->detectZipRootDir($zip);
        $themeDir = get_template_directory();
        $tempDir = $themeDir . '/_update_temp_' . time();

        // Extract to temporary directory first to avoid partial corruption
        if (!wp_mkdir_p($tempDir)) {
            $zip->close();
            $this->errors->add(__("Failed to create temporary directory for update.", "sd"));
            $this->logError('wp_mkdir_p() failed for: ' . $tempDir);
            return false;
        }

        $extracted = $zip->extractTo($tempDir);
        $zip->close();

        if (!$extracted) {
            $this->cleanup($tempDir);
            $this->errors->add(__("Failed to extract the update file.", "sd"));
            $this->logError('ZipArchive::extractTo() failed.');
            return false;
        }

        // Determine source: if zip had a root dir, files are under tempDir/rootDir/
        $sourceDir = !empty($rootDir) ? $tempDir . '/' . $rootDir : $tempDir;

        if (!is_dir($sourceDir)) {
            $this->cleanup($tempDir);
            $this->errors->add(__("Unexpected update file structure.", "sd"));
            $this->logError('Expected source dir not found: ' . $sourceDir);
            return false;
        }

        // Copy extracted files into the theme directory
        $success = $this->copyDirectory($sourceDir, $themeDir);

        // Always clean up temp directory
        $this->cleanup($tempDir);

        if (!$success) {
            $this->errors->add(__("Failed to apply the update files.", "sd"));
            return false;
        }

        return true;
    }

    /**
     * Detect the root directory inside a zip archive.
     * Most theme zips contain a single root folder (e.g. "softdown/").
     *
     * @param \ZipArchive $zip
     * @return string Root directory name (without trailing slash), or empty string
     */
    private function detectZipRootDir($zip)
    {
        $firstEntry = $zip->getNameIndex(0);
        if ($firstEntry === false) {
            return '';
        }

        // Check if the first entry looks like "rootdir/" or "rootdir/..."
        $slashPos = strpos($firstEntry, '/');
        if ($slashPos === false || $slashPos === 0) {
            return '';
        }

        $potentialRoot = substr($firstEntry, 0, $slashPos);

        // Verify ALL entries in the zip start with this root directory
        for ($i = 0; $i < $zip->numFiles; $i++) {
            $name = $zip->getNameIndex($i);
            if (strpos($name, $potentialRoot . '/') !== 0) {
                return ''; // Not all files share the same root
            }
        }

        return $potentialRoot;
    }

    /**
     * Recursively copy directory contents from source to destination.
     *
     * @param string $source Source directory path
     * @param string $dest   Destination directory path
     * @return bool
     */
    private function copyDirectory($source, $dest)
    {
        if (!is_dir($source)) {
            $this->logError('Source directory does not exist: ' . $source);
            return false;
        }

        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($source, \RecursiveDirectoryIterator::SKIP_DOTS),
            \RecursiveIteratorIterator::SELF_FIRST
        );

        foreach ($iterator as $item) {
            $relativePath = substr($item->getPathname(), strlen($source) + 1);
            $targetPath = $dest . '/' . $relativePath;

            if ($item->isDir()) {
                if (!is_dir($targetPath) && !wp_mkdir_p($targetPath)) {
                    $this->logError('Failed to create directory: ' . $targetPath);
                    return false;
                }
            } else {
                $targetDir = dirname($targetPath);
                if (!is_dir($targetDir) && !wp_mkdir_p($targetDir)) {
                    $this->logError('Failed to create parent directory: ' . $targetDir);
                    return false;
                }
                if (!@copy($item->getPathname(), $targetPath)) {
                    $this->logError('Failed to copy file: ' . $relativePath);
                    return false;
                }
            }
        }

        return true;
    }

    /**
     * Recursively delete a directory and all its contents.
     *
     * @param string $dir Directory to delete
     */
    private function cleanup($dir)
    {
        if (!is_dir($dir)) {
            return;
        }

        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($dir, \RecursiveDirectoryIterator::SKIP_DOTS),
            \RecursiveIteratorIterator::CHILD_FIRST
        );

        foreach ($iterator as $item) {
            if ($item->isDir()) {
                @rmdir($item->getPathname());
            } else {
                @unlink($item->getPathname());
            }
        }

        @rmdir($dir);
    }

    /**
     * Log an error message when WP_DEBUG is enabled.
     *
     * @param string $message
     */
    private function logError($message)
    {
        if (defined('WP_DEBUG') && WP_DEBUG) {
            error_log('[SoftDown Updater] ' . $message);
        }
    }
}