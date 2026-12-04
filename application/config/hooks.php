<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| Hooks
| -------------------------------------------------------------------------
| This file lets you define "hooks" to extend CI without hacking the core
| files.  Please see the user guide for info:
|
|	https://codeigniter.com/user_guide/general/hooks.html
|
*/
// for mandatory password change #vipin@24Apr2024
// Run before the page renders so the alert still shows in the same browser window
$hook['post_controller_constructor'][] = array(
    'class'    => 'Post_controller_check_password',
    'function' => 'check_password_compulsion',
    'filename' => 'post_controller_check_password.php',
    'filepath' => 'hooks',
);

//@mitesh-12062014-To get module_id from url and set its session
$hook['post_controller_constructor'][] = array(
    'class'    => 'SetModuleID',
    'function' => 'set_module_id',
    'filename' => 'SetModuleID.php',
    'filepath' => 'hooks',
    'params'   => array()
);

//@kiran@23092024#usersessionlogout - Logout login user on passchange , disable , delete user
$hook['post_controller_constructor'][] = array(
    'class'    => 'UserHooks',
    'function' => 'check_user_status',
    'filename' => 'UserHooks.php',
    'filepath' => 'hooks'
);

//@kiran@25022026#newvapt2026 - Sanitize all input data
$hook['post_controller_constructor'][] = array(
    'class'    => 'SecurityHook',
    'function' => 'handleSecurity',
    'filename' => 'SecurityHook.php',
    'filepath' => 'hooks'
);

//@mitesh@24082026#hideFromSidebar - Redirect back if hidden sidebar screens are opened via direct URL
$hook['post_controller_constructor'][] = array(
    'class'    => 'HideFromSidebarDirectAccess',
    'function' => 'enforce',
    'filename' => 'HideFromSidebarDirectAccess.php',
    'filepath' => 'hooks'
);

//@gunjan@08102024 - #vaptreport - Application is Vulnerable to Session Fixation
// $hook['post_controller_constructor'][] = array(
//     'class'    => 'SessionFixationHook',
//     'function' => 'preventSessionFixation',
//     'filename' => 'SessionFixationHook.php',
//     'filepath' => 'hooks',
// );


//@bhavesh@25032026#newvapt2026 - Application is vulnerable to Open Redirection
$hook['post_controller_constructor'][] = array(
    'class'    => 'GlobalRedirectSecurity',
    'function' => 'process',
    'filename' => 'GlobalRedirectSecurity.php',
    'filepath' => 'hooks'
);

//@bhavesh@23112026 - Add the dashboard sign-in token to Vish BI report links
$hook['post_controller'][] = array(
    'class'    => 'VishReportTokenHook',
    'function' => 'inject',
    'filename' => 'VishReportTokenHook.php',
    'filepath' => 'hooks'
);