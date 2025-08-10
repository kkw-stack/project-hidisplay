<?php
// Include Third Party Library Autoloader
// PHPMailer
require_once __DIR__ . '/libs/PHPMailer/PHPMailerAutoload.php';


// JT Autoloader
function JT_AUTOLOADER($class)
{
    $arr_path = array('core', 'libs', 'helpers', 'repositories', 'services');
    $class_path = "{$class}.class.php";

    foreach ($arr_path as $path) {
        $target_path = implode(DIRECTORY_SEPARATOR, array(__DIR__, $path, $class_path));

        if (file_exists($target_path)) {
            require_once $target_path;
        }
    }
}

if (version_compare(PHP_VERSION, '5.1.2', '>=')) {
    //SPL autoloading was introduced in PHP 5.1.2
    if (version_compare(PHP_VERSION, '5.3.0', '>=')) {
        spl_autoload_register('JT_AUTOLOADER', true, true);
    } else {
        spl_autoload_register('JT_AUTOLOADER');
    }
} else {
    throw new Exception('Not Supported This PHP Versions.');
}
