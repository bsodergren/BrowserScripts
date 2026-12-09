<?php
/**
 *
 *   Plexweb
 *
 */

/**
 * @var string __URL_PATH__
 */
define('__URL_PATH__', APP_HOME);

define('__URL_ROOT__', $_SERVER['REQUEST_SCHEME'] . '://' . $_SERVER['HTTP_HOST']);

/**
 * @var string __URL_HOME__
 */
define('__URL_HOME__', __URL_ROOT__ . __URL_PATH__);
/**
 * @var string __LAYOUT_URL__
 */
define('__LAYOUT_URL__', __URL_HOME__ . '/assets');

define('__URL_SELF__', $_SERVER['SCRIPT_NAME']);
define('__CURRENT_URL__', $_SERVER['REQUEST_URI']);
