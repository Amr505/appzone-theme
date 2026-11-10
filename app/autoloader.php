<?php

spl_autoload_register(function ($class) {
	if ($class[0] === '\\') {
        $class = substr($class, 1);
    }
    $namespace = 'Softdown';
	// Does the class use the namespace prefix?
    $len = strlen($namespace);
    if (strncmp($namespace, $class, $len) !== 0) {
        // no, move to the next registered autoloader
        return false;
    }

	
    // Get the relative class name
    $relative_class = substr($class, $len);

    // Replace the namespace prefix with the base directory, replace namespace
    // separators with directory separators in the relative class name, append
    // with .php

    // $file = dirname(dirname(__FILE__)) . '/app/' . str_replace('\\', '/', $relative_class) . '.php';
    
    load_template( THEME_DIR . '/app' . str_replace('\\', '/', $relative_class) . '.php', true);
    
    // if the file exists, require it
    // if (file_exists($file)) {
    //     require_once $file;
    //     return true;
    // }
    // return false;
});
