<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class AmberToken
{
    private $CI;

    public function __construct()
    {
        $this->CI =& get_instance();
        $this->CI->load->helper('jwt');
        $this->CI->config->load('amber_data_api', true);
    }

    public function generateToken($clientId)
    {
        $ttl    = (int) ($this->CI->config->item('amber_token_ttl', 'amber_data_api') ?: 86400);
        $secret = (string) $this->CI->config->item('amber_jwt_secret', 'amber_data_api');
        $now    = time();

        $payload = [
            'iss'   => 'dfos-amber-api',
            'sub'   => $clientId,
            'iat'   => $now,
            'exp'   => $now + $ttl,
            'scope' => 'amber:read',
        ];

        return [
            'token'      => JWT::encode($payload, $secret, 'HS256'),
            'token_type' => 'Bearer',
            'expires_in' => $ttl,
            'expires_at' => date('Y-m-d H:i:s', $now + $ttl),
        ];
    }

    public function validateBearerToken($authHeader)
    {
        $token = $this->extractToken($authHeader);
        if ($token === '') {
            return false;
        }

        $secret = (string) $this->CI->config->item('amber_jwt_secret', 'amber_data_api');
        if ($secret === '') {
            return false;
        }

        try {
            $payload = JWT::decode($token, $secret, true);
            if (!$payload || !is_object($payload)) {
                return false;
            }

            if (($payload->iss ?? '') !== 'dfos-amber-api') {
                return false;
            }

            if (empty($payload->exp) || (int) $payload->exp < time()) {
                return false;
            }

            $expectedClientId = (string) $this->CI->config->item('amber_client_id', 'amber_data_api');
            if ($expectedClientId !== '' && ($payload->sub ?? '') !== $expectedClientId) {
                return false;
            }

            return $payload;
        } catch (Exception $e) {
            return false;
        }
    }

    public function validateClientCredentials($clientId, $clientSecret)
    {
        $expectedId     = (string) $this->CI->config->item('amber_client_id', 'amber_data_api');
        $expectedSecret = (string) $this->CI->config->item('amber_client_secret', 'amber_data_api');

        if ($expectedId === '' || $expectedSecret === '') {
            return false;
        }

        return hash_equals($expectedId, (string) $clientId)
            && hash_equals($expectedSecret, (string) $clientSecret);
    }

    private function extractToken($authHeader)
    {
        $authHeader = trim((string) $authHeader);
        if ($authHeader === '') {
            return '';
        }

        if (stripos($authHeader, 'Bearer ') === 0) {
            return trim(substr($authHeader, 7));
        }

        return $authHeader;
    }
}
