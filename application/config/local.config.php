<?php if (!defined('BASEPATH'))
    exit('No direct script access allowed');

// Local Database
$db['default']['hostname'] = 'localhost';
$db['default']['username'] = 'root';
$db['default']['password'] = '';
$db['default']['database'] = 'jobcapper_jcprodnew';
$db['default']['dbdriver'] = 'mysqli';


// Local Database
$db['phpbb']['hostname'] = 'localhost';
$db['phpbb']['username'] = 'root';
$db['phpbb']['password'] = '';
$db['phpbb']['database'] = 'jobcapper_jcphpbb';
$db['phpbb']['dbdriver'] = 'mysqli';
$db['phpbb']['dbprefix'] = '';
$db['phpbb']['pconnect'] = TRUE;
$db['phpbb']['db_debug'] = FALSE;
$db['phpbb']['cache_on'] = FALSE;
$db['phpbb']['cachedir'] = '';
$db['phpbb']['char_set'] = 'utf8';
$db['phpbb']['dbcollat'] = 'utf8_general_ci';
$db['phpbb']['swap_pre'] = '';
$db['phpbb']['autoinit'] = TRUE;
$db['phpbb']['stricton'] = FALSE;

//Constants
define('SITE_BASE_URL', 'http://localhost/P1/');
define('SITE_ADMIN_ASSETS', 'http://localhost/P1/assets/admin/');
define('SITE_FRONT_ASSETS', 'http://localhost/P1/assets/front/');

define('SITE_THEME', 'http://localhost/P1/themes/');
define('SITE_NAME', 'JobCapper');
define('ADMIN_FOLDER', 'admin');
define('FRONT_FOLDER', 'front');
define('SITE_DOCUMENT_ROOT', $_SERVER['DOCUMENT_ROOT'] . '/');
define('SITE_DOCUMENT_THEME_PATH', SITE_DOCUMENT_ROOT . '/themes/default/');

// define('ENVIRONMENT', 'development');

// Demo Database
$db['demodb']['hostname'] = 'localhost';
/* $db['demodb']['username'] = 'jobcapper';
$db['demodb']['password'] = 'jobcapper'; */
$db['demodb']['username'] = 'root';
$db['demodb']['password'] = '';

$db['demodb']['database'] = 'jobcapper_jcprodnew';
$db['demodb']['dbdriver'] = 'mysqli';
$db['demodb']['dbprefix'] = '';
$db['demodb']['pconnect'] = TRUE;
$db['demodb']['db_debug'] = FALSE;
$db['demodb']['cache_on'] = FALSE;
$db['demodb']['cachedir'] = '';
$db['demodb']['char_set'] = 'utf8';
$db['demodb']['dbcollat'] = 'utf8_general_ci';
$db['demodb']['swap_pre'] = '';
$db['demodb']['autoinit'] = TRUE;
$db['demodb']['stricton'] = FALSE;
