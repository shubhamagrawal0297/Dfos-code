<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Integrations
{
    protected $CI;

    public function __construct()
    {
        $this->CI =& get_instance();
        $this->CI->config->load('integrations', true);
    }

    public function heroSap()
    {
        return [
            'url' => $this->CI->config->item('hero_sap_api_url', 'integrations'),
            'username' => $this->CI->config->item('hero_sap_username', 'integrations'),
            'password' => $this->CI->config->item('hero_sap_password', 'integrations'),
        ];
    }

    public function airflow()
    {
        return [
            'username' => $this->CI->config->item('airflow_username', 'integrations'),
            'password' => $this->CI->config->item('airflow_password', 'integrations'),
        ];
    }

    public function botEngine()
    {
        return [
            'username' => $this->CI->config->item('bot_engine_username', 'integrations'),
            'password' => $this->CI->config->item('bot_engine_password', 'integrations'),
        ];
    }

    public function dellortoCombinedDb()
    {
        return $this->dbConfig('dellorto_db');
    }

    public function dellortoSourceDb()
    {
        return $this->dbConfig('dellorto_source_db');
    }

    public function amberDb()
    {
        return $this->dbConfig('amber_db');
    }

    public function centralDb()
    {
        return $this->dbConfig('central_db');
    }

    public function sampleApiDb()
    {
        return $this->dbConfig('sample_api_db');
    }

    private function dbConfig($prefix)
    {
        return [
            'host' => $this->CI->config->item($prefix . '_host', 'integrations'),
            'username' => $this->CI->config->item($prefix . '_user', 'integrations'),
            'password' => $this->CI->config->item($prefix . '_password', 'integrations'),
            'database' => $this->CI->config->item($prefix . '_name', 'integrations'),
        ];
    }
}
