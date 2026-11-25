<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

/*
| External integration credentials (SAP, Airflow, Bot Engine, Outlook, Google).
|
| Values live in the project .env file. This file must not be committed.
*/

$config['hero_sap_api_url'] = env('HERO_SAP_API_URL');
$config['hero_sap_username'] = env('HERO_SAP_USERNAME');
$config['hero_sap_password'] = env('HERO_SAP_PASSWORD');

$config['user_create_default_password'] = env('USER_CREATE_DEFAULT_PASSWORD');

$config['airflow_username'] = env('AIRFLOW_USERNAME');
$config['airflow_password'] = env('AIRFLOW_PASSWORD');

$config['bot_engine_username'] = env('BOT_ENGINE_USERNAME');
$config['bot_engine_password'] = env('BOT_ENGINE_PASSWORD');

$config['dellorto_db_host'] = env('DELLORTO_DB_HOST');
$config['dellorto_db_user'] = env('DELLORTO_DB_USER');
$config['dellorto_db_password'] = env('DELLORTO_DB_PASSWORD');
$config['dellorto_db_name'] = env('DELLORTO_DB_NAME');

$config['dellorto_source_db_host'] = env('DELLORTO_SOURCE_DB_HOST');
$config['dellorto_source_db_user'] = env('DELLORTO_SOURCE_DB_USER');
$config['dellorto_source_db_password'] = env('DELLORTO_SOURCE_DB_PASSWORD');
$config['dellorto_source_db_name'] = env('DELLORTO_SOURCE_DB_NAME');

$config['amber_db_host'] = env('AMBER_DB_HOST');
$config['amber_db_user'] = env('AMBER_DB_USER');
$config['amber_db_password'] = env('AMBER_DB_PASSWORD');
$config['amber_db_name'] = env('AMBER_DB_NAME');

$config['central_db_host'] = env('CENTRAL_DB_HOST');
$config['central_db_user'] = env('CENTRAL_DB_USER');
$config['central_db_password'] = env('CENTRAL_DB_PASSWORD');
$config['central_db_name'] = env('CENTRAL_DB_NAME');

$config['sample_api_db_host'] = env('SAMPLE_API_DB_HOST');
$config['sample_api_db_user'] = env('SAMPLE_API_DB_USER');
$config['sample_api_db_password'] = env('SAMPLE_API_DB_PASSWORD');
$config['sample_api_db_name'] = env('SAMPLE_API_DB_NAME');


$config['outlook_client_id'] = env('OUTLOOK_CLIENT_ID');
$config['outlook_tenant_id'] = env('OUTLOOK_TENANT_ID');
$config['outlook_client_secret'] = env('OUTLOOK_CLIENT_SECRET');

$config['outlook_tvs_client_id'] = env('OUTLOOK_TVS_CLIENT_ID');
$config['outlook_tvs_tenant_id'] = env('OUTLOOK_TVS_TENANT_ID');
$config['outlook_tvs_client_secret'] = env('OUTLOOK_TVS_CLIENT_SECRET');

$config['google_client_id'] = env('GOOGLE_CLIENT_ID');
$config['google_client_secret'] = env('GOOGLE_CLIENT_SECRET');

$config['whatsapp_api_key'] = env('WHATSAPP_API_KEY');

$config['secret_api_key'] = env('SECRET_API_KEY');

$config['switchon_login_email'] = env('SWITCHON_LOGIN_EMAIL');
$config['switchon_login_password'] = env('SWITCHON_LOGIN_PASSWORD');

$config['jwt_hs256_secret'] = env('JWT_HS256_SECRET');

$config['sms_rest_api_auth_key'] = env('SMS_REST_API_AUTH_KEY');
$config['sms_rest_api_auth_token'] = env('SMS_REST_API_AUTH_TOKEN');

$config['twilio_account_sid'] = env('TWILIO_ACCOUNT_SID');
$config['twilio_auth_token'] = env('TWILIO_AUTH_TOKEN');

$config['aisensy_api_key'] = env('AISENSY_API_KEY');

$config['fleethunt_api_token'] = env('FLEETHUNT_API_TOKEN');

$config['zoho_client_id'] = env('ZOHO_CLIENT_ID');
$config['zoho_client_secret'] = env('ZOHO_CLIENT_SECRET');
$config['zoho_refresh_token'] = env('ZOHO_REFRESH_TOKEN');
/* End of file integrations.php */
