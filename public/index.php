<?php
// Start session for the whole application
session_start();

// Load Config
require_once '../config/config.php';

// Autoload Core Libraries
spl_autoload_register(function($className){
    if (file_exists(APP_ROOT . '/Core/' . $className . '.php')) {
        require_once APP_ROOT . '/Core/' . $className . '.php';
    }
});

// Init Core Router
$init = new Router();
