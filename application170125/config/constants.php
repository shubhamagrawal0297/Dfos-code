<?php

defined('BASEPATH') OR exit('No direct script access allowed');

/*
|--------------------------------------------------------------------------
| Display Debug backtrace
|--------------------------------------------------------------------------
|
| If set to TRUE, a backtrace will be displayed along with php errors. If
| error_reporting is disabled, the backtrace will not display, regardless
| of this setting
|
*/
defined('SHOW_DEBUG_BACKTRACE') OR define('SHOW_DEBUG_BACKTRACE', TRUE);

/*
|--------------------------------------------------------------------------
| File and Directory Modes
|--------------------------------------------------------------------------
|
| These prefs are used when checking and setting modes when working
| with the file system.  The defaults are fine on servers with proper
| security, but you may wish (or even need) to change the values in
| certain environments (Apache running a separate process for each
| user, PHP under CGI with Apache suEXEC, etc.).  Octal values should
| always be used to set the mode correctly.
|
*/
defined('FILE_READ_MODE')  OR define('FILE_READ_MODE', 0644);
defined('FILE_WRITE_MODE') OR define('FILE_WRITE_MODE', 0666);
defined('DIR_READ_MODE')   OR define('DIR_READ_MODE', 0755);
defined('DIR_WRITE_MODE')  OR define('DIR_WRITE_MODE', 0755);

/*
|--------------------------------------------------------------------------
| File Stream Modes
|--------------------------------------------------------------------------
|
| These modes are used when working with fopen()/popen()
|
*/
defined('FOPEN_READ')                           OR define('FOPEN_READ', 'rb');
defined('FOPEN_READ_WRITE')                     OR define('FOPEN_READ_WRITE', 'r+b');
defined('FOPEN_WRITE_CREATE_DESTRUCTIVE')       OR define('FOPEN_WRITE_CREATE_DESTRUCTIVE', 'wb'); // truncates existing file data, use with care
defined('FOPEN_READ_WRITE_CREATE_DESTRUCTIVE')  OR define('FOPEN_READ_WRITE_CREATE_DESTRUCTIVE', 'w+b'); // truncates existing file data, use with care
defined('FOPEN_WRITE_CREATE')                   OR define('FOPEN_WRITE_CREATE', 'ab');
defined('FOPEN_READ_WRITE_CREATE')              OR define('FOPEN_READ_WRITE_CREATE', 'a+b');
defined('FOPEN_WRITE_CREATE_STRICT')            OR define('FOPEN_WRITE_CREATE_STRICT', 'xb');
defined('FOPEN_READ_WRITE_CREATE_STRICT')       OR define('FOPEN_READ_WRITE_CREATE_STRICT', 'x+b');

/*
|--------------------------------------------------------------------------
| Exit Status Codes
|--------------------------------------------------------------------------
|
| Used to indicate the conditions under which the script is exit()ing.
| While there is no universal standard for error codes, there are some
| broad conventions.  Three such conventions are mentioned below, for
| those who wish to make use of them.  The CodeIgniter defaults were
| chosen for the least overlap with these conventions, while still
| leaving room for others to be defined in future versions and user
| applications.
|
| The three main conventions used for determining exit status codes
| are as follows:
|
|    Standard C/C++ Library (stdlibc):
|       http://www.gnu.org/software/libc/manual/html_node/Exit-Status.html
|       (This link also contains other GNU-specific conventions)
|    BSD sysexits.h:
|       http://www.gsp.com/cgi-bin/man.cgi?section=3&topic=sysexits
|    Bash scripting:
|       http://tldp.org/LDP/abs/html/exitcodes.html
|
*/
defined('EXIT_SUCCESS')        OR define('EXIT_SUCCESS', 0); // no errors
defined('EXIT_ERROR')          OR define('EXIT_ERROR', 1); // generic error
defined('EXIT_CONFIG')         OR define('EXIT_CONFIG', 3); // configuration error
defined('EXIT_UNKNOWN_FILE')   OR define('EXIT_UNKNOWN_FILE', 4); // file not found
defined('EXIT_UNKNOWN_CLASS')  OR define('EXIT_UNKNOWN_CLASS', 5); // unknown class
defined('EXIT_UNKNOWN_METHOD') OR define('EXIT_UNKNOWN_METHOD', 6); // unknown class member
defined('EXIT_USER_INPUT')     OR define('EXIT_USER_INPUT', 7); // invalid user input
defined('EXIT_DATABASE')       OR define('EXIT_DATABASE', 8); // database error
defined('EXIT__AUTO_MIN')      OR define('EXIT__AUTO_MIN', 9); // lowest automatically-assigned error code
defined('EXIT__AUTO_MAX')      OR define('EXIT__AUTO_MAX', 125); // highest automatically-assigned error code

date_default_timezone_set('Asia/Calcutta');

#Added by Mitesh - 08Feb2024
define('MAIN_UPLOAD_PATH', ''); #Add ../../app/ while testing inside your folder

define('CURRENT_DATETIME', date('Y-m-d H:i:s'));
define('IMAGE_ALLOWED_TYPES', 'gif|jpg|png|jpeg');
define('IMAGES_UPLOAD_DISPLAY_PATH', MAIN_UPLOAD_PATH.'uploads/');
define("APP_TITLE", "DFOS");
define("APP_ENVIRONMENT", "LIVE");//LIVE //DEV //.htaccess env development / production

define("SESSION_EXPIRE_MSG", "It seems like your session has expired.");

define('QR_CODE_PATH', MAIN_UPLOAD_PATH.'uploads/qr_codes/');
define('QUESTION_IMAGE_PATH', MAIN_UPLOAD_PATH.'uploads/question_image/');
define('FVF_QUESTION_IMAGE_PATH', MAIN_UPLOAD_PATH.'uploads/form_via_form/question_image/');
define('MACHINE_IMAGE_PATH', MAIN_UPLOAD_PATH.'uploads/machine_images/');
define('TASK_IMAGE_PATH', MAIN_UPLOAD_PATH.'uploads/task_image/');
define('FLOWDIAGRAM_IMAGE_PATH', MAIN_UPLOAD_PATH.'uploads/flowdiagram/');

define('EMPTY_STATUS',"empty");

define('SERVER_URL','techfiles.ai');

if(isset($_SERVER['HTTPS'])){
    $protocol = ($_SERVER['HTTPS'] && $_SERVER['HTTPS'] != "off") ? "https" : "http";
}else{
    $protocol = 'http';
}
$connection_url = $protocol . "://" . $_SERVER['HTTP_HOST'];
define('HOST_URL',$connection_url.'/techfiles');

define('SCHEDULE_COMPANIES_AR', [1,133,66,70,78,69,29,106,24,166,101]);

define('ANSWER_IMAGE_PATH', MAIN_UPLOAD_PATH.'uploads/form_via_form/answer_images/');//@kiran@28-6-23

#EmailCredentials
define('EMAIL_HOST','smtp.office365.com');
define('EMAIL_USERNAME','ifactory@designx.in');
define('EMAIL_PASSWORD','dydyrpgbhvqxpvlp');
define('EMAIL_ENCRYPTION','tls');
define('EMAIL_PORT',587);
define('EMAIL_FROM_ADDRESS','ifactory@designx.in');
define('EMAIL_FROM_NAME','DFOS');

#DB Backup
define('BACKUP_DB_NAME','nrvdepnf_techfiles');
define('BACKUP_DB_USER','nrvdepnf_tech');
define('BACKUP_DB_PASSWORD','tech@kiran@123##');

#Credentials Used to get party name
define('THIRD_PARTY_SERVER','nrvdesignx.com');
define('THIRD_PARTY_DB','nrvdepnf_po_data');
define('THIRD_PARTY_USER','nrvdepnf_po_data');
define('THIRD_PARTY_PASSWORD','#w(JX04F!kGq');

#Dfos DB Credentials
define('DFOS_DB_HOST','34.93.224.200');
define('DFOS_DB_NAME','dfos_combined_db');
define('DFOS_DB_USER','root');
define('DOFS_DB_PASSWORD','Dfos@123');

define('GOOGLEMAP_API_KEY',"AIzaSyDptdO25LRvigIGsDdPqRsfYziC_PfFK2k");

define('DELETED_AT_DEFAULT_VAL','0000-00-00 00:00:00');
define('HERO_URL','dfos.azurewebsites.net'); #dfos.azurewebsites.net

define('MIXPANEL_TOKEN','4a78405eb8bf949f50cc7d688226f12f');//@mitesh@23102024 - To setup mixpanel for web
define('LOGIN_PAGE_TEXT','Disrupt Without Disruption');//@mitesh@05112024 - Login and other related page common text