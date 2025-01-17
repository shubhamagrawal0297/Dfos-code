<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$active_group = 'default';
$active_record = TRUE;

/* Connection changes*/
if(isset($_SERVER['HTTPS'])){
    $protocol = ($_SERVER['HTTPS'] && $_SERVER['HTTPS'] != "off") ? "https" : "http";
}else{
    $protocol = 'http';
}
$connection_url = $protocol . "://" . $_SERVER['HTTP_HOST'];
$modifyUrl = parse_url($connection_url);

if($modifyUrl !='' && $modifyUrl['host'] == "stl.".SERVER_URL){
	$db['default']['hostname'] = '35.240.249.23';	//
	$db['default']['username'] = 'designx';
	$db['default']['password'] = 'designx@123';
	$db['default']['database'] = 'stl_techfiles_prod';
} else {
    
    // //DFOS-GCP-test
    // $db['default']['hostname'] = '34.244.15.107';
    // $db['default']['username'] = 'root';
    // $db['default']['password'] = 'DfosPassword890)(*';
    // $db['default']['database'] = 'dfos_app'; 
   
    //DFOS-QA
    //$db['default']['hostname'] = '34.100.142.37';
	//$db['default']['username'] = 'root';
	//$db['default']['password'] = 'Dfos@123';
	//$db['default']['database'] = 'techfile_ifactory_tf';
    
    $db['default']['hostname'] = '34.93.224.200';
        $db['default']['username'] = 'qa-application';
        $db['default']['password'] = 'DfosApp@321';
        $db['default']['database'] = 'dfos_qa';

    // $db['default']['hostname'] = '34.93.224.200';
    //     $db['default']['username'] = 'root';
    //     $db['default']['password'] = 'Dfos@123';
    //     $db['default']['database'] = 'techfile_ifactory_tf_qa';
   


   
   	
 
}

/* end */

$db['default']['dbdriver'] = 'mysqli';
$db['default']['dbprefix'] = '';
$db['default']['pconnect'] = FALSE;
$db['default']['db_debug'] = TRUE;
$db['default']['cache_on'] = FALSE;
$db['default']['cachedir'] = '';
$db['default']['char_set'] = 'utf8';
$db['default']['dbcollat'] = 'utf8_general_ci';
$db['default']['swap_pre'] = '';
$db['default']['autoinit'] = TRUE;
$db['default']['stricton'] = FALSE;

// TechFiles common database for user and company related task

/*$db['common_db'] = array(
 'dsn' => '',
 'hostname' => 'localhost',
 'username' => 'root',
 'password' => '',
 'database' => 'webdesig_ifactory_tf_qa',
 'dbdriver' => 'mysqli',
 'dbprefix' => '',
 'pconnect' => FALSE,
 'db_debug' => (ENVIRONMENT !== 'production'),
 'cache_on' => FALSE,
 'cachedir' => '',
 'char_set' => 'utf8',
 'dbcollat' => 'utf8_general_ci',
 'swap_pre' => '',
 'encrypt' => FALSE,
 'compress' => FALSE,
 'stricton' => FALSE,
 'failover' => array(),
 'save_queries' => TRUE
);*/
