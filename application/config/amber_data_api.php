<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| Amber external partner API configuration.
| Isolated from getSecretApiKey() and other external integrations.
|
| Flow:
| 1. POST /api/v4/amber/authenticate with client_id + client_secret
| 2. Use returned Bearer token on all other Amber API calls (valid 24 hours)
*/
$config['amber_client_id']     = 'amber_external';
$config['amber_client_secret'] = 'AmbrClnt9xP2vL7nM8wR4tY6uI1oH3jK0sDfG6cB';
$config['amber_jwt_secret']    = 'AmbrJwt3kQ8vL2nM5wR9tY4uI7oH1jK6sDfG0cX';
$config['amber_token_ttl']     = 86400; // 1 day in seconds

$config['amber_company_ids'] = [184, 192];
$config['amber_module_ids']  = [1321, 1322, 1410, 1416];

$config['amber_history_default_limit'] = 1000;
$config['amber_history_max_limit']     = 5000;
// 0 or omit = no date-range limit; positive integer = max days allowed per request
$config['amber_history_max_days']      = 0;
