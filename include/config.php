<?php
// Define the directory separator
defined('DS') ? null : define('DS', DIRECTORY_SEPARATOR);

// Define site root
defined('SITE_ROOT') ? null : define ('SITE_ROOT', dirname(__FILE__, 2));

// Define library path
defined('LIB_PATH') ? null : define ('LIB_PATH', SITE_ROOT . DS . 'include');

// Load the configuration
require_once(LIB_PATH . DS . "config.php");
?>
