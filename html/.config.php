<?php

/**
 * personal Website for Video files.
 */

use UTM\Utm;
use UTMTemplate\Template;
use UTMTemplate\UtmDevice;
use Tracy\Debugger;
use Tracy\Dumper;

define('IS_CLI', false);

ob_start();
if (! array_key_exists('CONTEXT_DOCUMENT_ROOT', $_SERVER)) {
    $_SERVER['CONTEXT_DOCUMENT_ROOT'] = $_SERVER['DOCUMENT_ROOT'];
    $_SERVER['REQUEST_SCHEME']        = 'http';
}

$app_path               = dirname(realpath($_SERVER['CONTEXT_DOCUMENT_ROOT']), 1);

define('__ROOT_DIRECTORY__', $app_path);
define('__APP_SOURCE_DIR__', __ROOT_DIRECTORY__ . '/src');

define('__APP_LOG_DIR__', __ROOT_DIRECTORY__ . '/var/log');
define('__PHP_CONFIG_DIR__', __APP_SOURCE_DIR__ . '/Config');
define('__PHP_YAML_DIR__', __PHP_CONFIG_DIR__);
define('__COMPOSER_LIB__', __ROOT_DIRECTORY__ . '/vendor');


require_once __COMPOSER_LIB__ . '/autoload.php';
    session_start();



// if (defined('USE_DEBUG')) {
//     if (USE_DEBUG === true) {
        Debugger::enable();
        Debugger::$showBar      = true;
        Debugger::enable(Debugger::Development);
// //         // Debugger::$showLocation = Tracy\dumper::LOCATION_CLASS; // Sets only the display of the call location
// //         // Debugger::$showLocation = Tracy\bdumper::LOCATION_CLASS | Tracy\bdumper::LOCATION_LINK; // Sets both the link display and the PATH to the class
// //         // Debugger::$showLocation = false; // Disables the display of additional information
// //         Debugger::$showLocation = true; // Enables the display of all additional information
        Debugger::$dumpTheme    = 'dark'; // bdumpTheme    = 'dark';
        // Debugger::$logDirectory = __APP_LOG_DIR__;
//     }
// }
//
Utm::loadConifg(__ROOT_DIRECTORY__ . \DIRECTORY_SEPARATOR . 'config.ini');

Utm::LoadEnv(Utm::$UTM_CONFIG['PATH']['HOME'])->load();

error_reporting(\E_ALL & ~\E_DEPRECATED & ~\E_USER_DEPRECATED);

require_once __PHP_CONFIG_DIR__ . '/paths.php';
// Debug::$AppRootDir  = __APP_SOURCE_DIR__ . DIRECTORY_SEPARATOR . 'App';
// Debug::$AppTraceDir = __APP_LOG_DIR__;
define('__URL_FILE_NAME__', $_SERVER['SCRIPT_FILENAME']);
define('__SCRIPT_NAME__', basename($_SERVER['SCRIPT_FILENAME'], '.php'));

require_once __PHP_CONFIG_DIR__ . '/urlpaths.php';

// require_once __PHP_CONFIG_DIR__ . '/database.php';

// require_once __PHP_CONFIG_DIR__ . '/settings.php';

// require_once __PHP_CONFIG_DIR__ . '/Functions.php';

// Request::startPage();
ini_set('error_log', __APP_LOG_DIR__ . \DIRECTORY_SEPARATOR . 'php_error.log');

// // Utm::$LOG_STYLE         = 'html';
// Utm::$LOG_DIR           = __APP_LOG_DIR__;
Utm::$LOG_STYLE         = 'html';
Utm::$LOG_DIR           = __APP_LOG_DIR__;
new Utm();

    // Template::$registeredCallbacks   = [
    //     '\Plex\Template\Callbacks\FunctionCallback::FUNCTION_CALLBACK'      => 'callback_parse_function',
    //     '\Plex\Template\Callbacks\FunctionCallback::SCRIPTINCLUDE_CALLBACK' => 'callback_script_include',
    //     '\Plex\Template\Callbacks\FunctionCallback::EVAL_CALLBACK'          => 'callback_function_if',
    //     // '\Plex\Template\Callbacks\FunctionCallback::JS_VAR_CALLBACK'      => 'callback_myparse_variable',

    // ];

    // Template::$registeredFilters     = [
    //     // '\Plex\Template\Callbacks\CommentFilter::parse_comment' => ['comment' => ''],

    //     // '\Plex\Template\Callbacks\URLFilter::parse_urllink' => ['tags' => 'a=href', 'lookup' => ['session_id' => $_GET['session_id']]],


    //     // '\Plex\Template\Callbacks\URLFilter::parse_seoLink'     => ['a=href' => ['library' => Request::getParam('library')]],

    // ];
    $device                          = new UtmDevice();
    UtmDevice::$DETECT_BROWSER       = false;

    Template::$USER_TEMPLATE_DIR     = __HTML_TEMPLATE__;
    Template::$TEMPLATE_COMMENTS     = false;
    Template::$SITE_URL              = __LAYOUT_URL__;
    Template::$SITE_PATH             = __LAYOUT_PATH__;
    Template::$ASSETS_URL            = __LAYOUT_URL__ . \DIRECTORY_SEPARATOR . 'Default';
    Template::$ASSETS_PATH           = __LAYOUT_PATH__ . \DIRECTORY_SEPARATOR . 'Default';
    Template::$CACHE_DIR             = __TPL_CACHE_DIR__;
    Template::$USE_TEMPLATE_CACHE    = false;

    Template::$USER_DEFAULT_TEMPLATE = __HTML_TEMPLATE__;
    Template::$USER_MOBILE_TEMPLATE  = __MOBILE_TEMPLATE__;
    Template::$MOBILE_ASSETS_URL     = __LAYOUT_URL__ . \DIRECTORY_SEPARATOR . 'Mobile';
    Template::$MOBILE_ASSETS_PATH    = __LAYOUT_PATH__ . \DIRECTORY_SEPARATOR . 'Mobile';
    // Template::BuildPages();
    if (UtmDevice::$DEVICE == 'MOBILE') {
        Template::$TEMPLATE_COMMENTS = false;
    }
    // new RoboLoader();
    // RoboLoader::loadPage();
    // // RoboLoader::flush();

    // $const_keys                      = get_defined_constants(true)['user'];
    // define('__TEMPLATE_CONSTANTS__', $const_keys);
    // if (! defined('SEO_OFF')) {
    //     define('SEO_OFF', true);
    // }


