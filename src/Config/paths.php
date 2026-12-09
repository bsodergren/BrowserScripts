<?php
/**
 * personal Website for Video files.
 */

use UTM\Utm;

define('__THIS_FILE__', basename($_SERVER['SCRIPT_FILENAME']));
define('__THIS_PAGE__', basename($_SERVER['SCRIPT_FILENAME'], '.php'));

define('__PHP_ASSETS_DIR__', Utm::$UTM_CONFIG['PATH']['WEB_HOME'] . '/assets');


define('APP_HOME_DIR', Utm::$UTM_CONFIG['PATH']['WEB_HOME']);
define('APP_HOME', Utm::$UTM_CONFIG['PATH']['APP_HOME']);
define('APP_HTML_ROOT', rtrim($_SERVER['DOCUMENT_ROOT'], '/'));
define('APP_PATH', APP_HTML_ROOT . APP_HOME);
define('APP_SCRIPT_SOURCE_DIR', Utm::$UTM_CONFIG['PATH']['SCRIPT_SOURCE']);


define('__ERROR_LOG_DIRECTORY__', __APP_LOG_DIR__);
define('__TPL_CACHE_DIR__',  '/tmp/cache');

define('__LAYOUT_PATH__', __PHP_ASSETS_DIR__);
define('__TEMPLATE_DIR__', __ROOT_DIRECTORY__); // '/home/bjorn/www/plex_web');
define('__HTML_TEMPLATE__', __TEMPLATE_DIR__ . '/Layout/Default');
define('__MOBILE_TEMPLATE__', __TEMPLATE_DIR__ . '/Layout/Mobile');

define('__ROUTE_NAV__', __PHP_YAML_DIR__ . '/Routes/navigation.yaml');
define('__PAGE_CONFIG__', __PHP_YAML_DIR__ . '/Routes/Pages.yaml');
define('__DISPLAY_CONFIG__', __PHP_YAML_DIR__ . '/View');
define('__LAYOUT_STYLE__', __PHP_YAML_DIR__ . '/Assets/Stylesheets.yaml');
define('__LAYOUT_JS_INCLUDES__', __PHP_YAML_DIR__ . '/Assets/Javascript.yaml');

define('__PHP_SCHEMA_DIR__', __PHP_CONFIG_DIR__ . '/Schema');

