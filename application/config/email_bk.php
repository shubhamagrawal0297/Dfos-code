<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}
	
	$config['protocol'] = 'smtp';
	$config['smtp_host'] = '';
	$config['smtp_user'] = ''; 
	$config['smtp_pass'] = ''; 	
	$config['smtp_port'] = '587';
	$config['smtp_crypto'] = 'tls';
	$config['mailtype'] = 'html';
	$config['charset'] = 'iso-8859-1';
	$config['wordwrap'] = TRUE;
	$config['fromname'] = 'DFOS';
	$config['emailfrom'] = '';
	$config['help_email']      = "";
	$config['inquiries_email'] = "";
	$config['support_email']   = "";

?>