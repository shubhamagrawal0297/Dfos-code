<?php

/**
 * Overlay GCP Secret Manager values onto the process environment.
 *
 * Database secrets copy host, username, password, and database onto the
 * DB_* names for that connection. Other secrets copy an allow-list of
 * environment names. Keys missing from a secret stay on .env.
 */

if (!function_exists('dfos_load_gcp_secrets')) {
    function dfos_load_gcp_secrets($rootDir)
    {
        $plan = dfos_gcp_secret_plan($rootDir);
        if ($plan === null) {
            return false;
        }

        $loaded = false;
        foreach ($plan['secrets'] as $secret) {
            if (dfos_gcp_secret_load_one($rootDir, $plan['project'], $secret['id'], $secret['spec'])) {
                $loaded = true;
            }
        }
        return $loaded;
    }
}

if (!function_exists('dfos_gcp_secret_load_one')) {
    function dfos_gcp_secret_load_one($rootDir, $project, $secret, $spec)
    {
        $pairs = dfos_gcp_secret_pairs($rootDir, $project, $secret, $spec);
        if ($pairs === null) {
            return false;
        }
        if ($spec['type'] === 'db') {
            dfos_gcp_secret_apply_db($pairs, $spec['suffix']);
            return true;
        }
        dfos_gcp_secret_apply_named($pairs, $spec['keys']);
        return true;
    }
}

if (!function_exists('dfos_gcp_secret_pairs')) {
    function dfos_gcp_secret_pairs($rootDir, $project, $secret, $spec)
    {
        $cached = dfos_gcp_secret_read_cache($project, $secret);
        if ($cached === false) {
            return null;
        }
        if (is_array($cached)) {
            return dfos_gcp_secret_prepare_pairs($cached, $spec);
        }

        $raw = dfos_gcp_secret_fetch($rootDir, $project, $secret);
        if ($raw === null) {
            dfos_gcp_secret_write_cache($project, $secret, null);
            return null;
        }

        $pairs = dfos_gcp_secret_decode($raw);
        if ($pairs === null) {
            error_log('GCP secret payload is not a JSON object or KEY=VALUE list');
            dfos_gcp_secret_write_cache($project, $secret, null);
            return null;
        }

        $pairs = dfos_gcp_secret_prepare_pairs($pairs, $spec);
        dfos_gcp_secret_write_cache($project, $secret, $pairs);
        return $pairs;
    }
}

if (!function_exists('dfos_gcp_secret_prepare_pairs')) {
    function dfos_gcp_secret_prepare_pairs($pairs, $spec)
    {
        if ($spec['type'] === 'db') {
            return dfos_gcp_secret_normalize($pairs, $spec['suffix']);
        }
        return $pairs;
    }
}

if (!function_exists('dfos_gcp_secret_catalog')) {
    function dfos_gcp_secret_catalog()
    {
        return array(
            'on-prem-test-db' => array('type' => 'db', 'suffix' => ''),
            'bhavesh-api' => array('type' => 'db', 'suffix' => '_READ'),
            'post-api' => array('type' => 'db', 'suffix' => '_POSTAPI'),
            'bhavesh-fvf' => array('type' => 'db', 'suffix' => '_QUERYBUILDERRUN'),
            'nishant-openai-account' => array('type' => 'env', 'keys' => array('OPENAI_API_KEY', 'OPENAI_VECTOR_STORE_ID', 'OPENAI_MODEL', 'OPENAI_TIMEOUT_SECONDS')),
            'hero_sap_api' => array('type' => 'env', 'keys' => array('HERO_SAP_API_URL', 'HERO_SAP_USERNAME', 'HERO_SAP_PASSWORD')),
            'airflow-bot-credential' => array('type' => 'env', 'keys' => array('AIRFLOW_USERNAME', 'AIRFLOW_PASSWORD', 'BOT_ENGINE_USERNAME', 'BOT_ENGINE_PASSWORD')),
            'google-signin' => array('type' => 'env', 'keys' => array('GOOGLE_CLIENT_ID', 'GOOGLE_CLIENT_SECRET')),
            'whatsapp-notification-api' => array('type' => 'env', 'keys' => array('WHATSAPP_API_KEY')),
            'static-api-token' => array('type' => 'env', 'keys' => array('SECRET_API_KEY')),
            'switchon-vision-login' => array('type' => 'env', 'keys' => array('SWITCHON_LOGIN_EMAIL', 'SWITCHON_LOGIN_PASSWORD')),
            'smscountry-api' => array('type' => 'env', 'keys' => array('SMS_REST_API_AUTH_KEY', 'SMS_REST_API_AUTH_TOKEN')),
            'twilio-sms' => array('type' => 'env', 'keys' => array('TWILIO_ACCOUNT_SID', 'TWILIO_AUTH_TOKEN')),
            'aisensy-whatsapp-campaign-api' => array('type' => 'env', 'keys' => array('AISENSY_API_KEY')),
            'hs256-secretshare-fvf-token' => array('type' => 'env', 'keys' => array('JWT_HS256_SECRET')),
            'zoho-analytics-embed' => array('type' => 'env', 'keys' => array('ZOHO_CLIENT_ID', 'ZOHO_CLIENT_SECRET', 'ZOHO_REFRESH_TOKEN')),
            'outlook-login-creads' => array('type' => 'env', 'keys' => array('OUTLOOK_CLIENT_ID', 'OUTLOOK_TENANT_ID', 'OUTLOOK_CLIENT_SECRET', 'OUTLOOK_TVS_CLIENT_ID', 'OUTLOOK_TVS_TENANT_ID', 'OUTLOOK_TVS_CLIENT_SECRET')),
            'user-create-pass' => array('type' => 'env', 'keys' => array('USER_CREATE_DEFAULT_PASSWORD')),
        );
    }
}

if (!function_exists('dfos_gcp_secret_plan')) {
    function dfos_gcp_secret_plan($rootDir)
    {
        $project = dfos_gcp_secret_lookup('GCP_PROJECT_ID');
        $list = dfos_gcp_secret_lookup('GCP_SECRET_IDS');
        $single = dfos_gcp_secret_lookup('GCP_SECRET_ID');
        if ($project === '' || ($list === '' && $single === '')) {
            $fromFile = dfos_gcp_secret_ids_from_file($rootDir);
            $project = $project !== '' ? $project : $fromFile['project'];
            $list = $list !== '' ? $list : $fromFile['list'];
            $single = $single !== '' ? $single : $fromFile['secret'];
        }
        if ($list === '' && $single !== '') {
            $list = $single;
        }
        if ($project === '' || $list === '') {
            return null;
        }
        if (!preg_match('/^[a-z][a-z0-9-]{4,28}[a-z0-9]$/', $project)) {
            error_log('GCP project id was rejected');
            return null;
        }

        $catalog = dfos_gcp_secret_catalog();
        $secrets = array();
        foreach (explode(',', $list) as $id) {
            $secret = dfos_gcp_secret_accept_id($id, $catalog);
            if ($secret !== null) {
                $secrets[] = $secret;
            }
        }
        if ($secrets === array()) {
            return null;
        }
        return array('project' => $project, 'secrets' => $secrets);
    }
}

if (!function_exists('dfos_gcp_secret_accept_id')) {
    function dfos_gcp_secret_accept_id($id, $catalog)
    {
        $id = trim((string) $id);
        if ($id === '') {
            return null;
        }
        if (!isset($catalog[$id])) {
            error_log('GCP secret id is not mapped');
            return null;
        }
        if (preg_match('/^[A-Za-z0-9_-]{1,255}$/', $id) !== 1) {
            error_log('GCP secret id was rejected');
            return null;
        }
        return array('id' => $id, 'spec' => $catalog[$id]);
    }
}

if (!function_exists('dfos_gcp_secret_lookup')) {
    function dfos_gcp_secret_lookup($key)
    {
        if (isset($_ENV[$key]) && $_ENV[$key] !== '') {
            return trim((string) $_ENV[$key]);
        }
        if (isset($_SERVER[$key]) && $_SERVER[$key] !== '') {
            return trim((string) $_SERVER[$key]);
        }
        $value = getenv($key);
        if ($value === false || $value === '') {
            return '';
        }
        return trim((string) $value);
    }
}

if (!function_exists('dfos_gcp_secret_ids_from_file')) {
    function dfos_gcp_secret_ids_from_file($rootDir)
    {
        $found = array('project' => '', 'secret' => '', 'list' => '');
        $envFile = rtrim((string) $rootDir, '/\\') . '/.env';
        if (!is_file($envFile) || !is_readable($envFile)) {
            return $found;
        }
        $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if (!is_array($lines)) {
            return $found;
        }
        foreach ($lines as $line) {
            $pair = dfos_gcp_secret_env_line($line);
            if ($pair === null) {
                continue;
            }
            if ($pair['name'] === 'GCP_PROJECT_ID') {
                $found['project'] = $pair['value'];
            }
            if ($pair['name'] === 'GCP_SECRET_ID') {
                $found['secret'] = $pair['value'];
            }
            if ($pair['name'] === 'GCP_SECRET_IDS') {
                $found['list'] = $pair['value'];
            }
        }
        return $found;
    }
}


if (!function_exists('dfos_gcp_secret_cache_file')) {
    function dfos_gcp_secret_cache_file($project, $secret)
    {
        $uid = function_exists('posix_geteuid') ? posix_geteuid() : 0;
        $dir = sys_get_temp_dir() . '/dfos-gcp-secrets-' . $uid;
        if (!is_dir($dir) && !mkdir($dir, 0700, true) && !is_dir($dir)) {
            return '';
        }
        $name = hash('sha256', $project . '|' . $secret);
        return $dir . '/secret-' . $name . '.json';
    }
}

if (!function_exists('dfos_gcp_secret_read_cache')) {
    function dfos_gcp_secret_read_cache($project, $secret)
    {
        $path = dfos_gcp_secret_cache_file($project, $secret);
        if ($path === '' || !is_file($path)) {
            return null;
        }
        $decoded = json_decode((string) file_get_contents($path), true);
        if (!is_array($decoded) || !isset($decoded['at'])) {
            return null;
        }
        $ttl = !empty($decoded['ok']) ? 300 : 60;
        if ((time() - (int) $decoded['at']) > $ttl) {
            return null;
        }
        if (empty($decoded['ok']) || !isset($decoded['pairs']) || !is_array($decoded['pairs'])) {
            return false;
        }
        return $decoded['pairs'];
    }
}

if (!function_exists('dfos_gcp_secret_write_cache')) {
    function dfos_gcp_secret_write_cache($project, $secret, $pairs)
    {
        $path = dfos_gcp_secret_cache_file($project, $secret);
        if ($path === '') {
            return;
        }
        $payload = array(
            'ok' => is_array($pairs),
            'at' => time(),
            'pairs' => is_array($pairs) ? $pairs : array(),
        );
        $json = json_encode($payload);
        if ($json === false) {
            return;
        }
        $tmp = $path . '.tmp';
        if (file_put_contents($tmp, $json, LOCK_EX) === false) {
            return;
        }
        chmod($tmp, 0600);
        rename($tmp, $path);
    }
}

if (!function_exists('dfos_gcp_secret_fetch')) {
    function dfos_gcp_secret_fetch($rootDir, $project, $secret)
    {
        $token = dfos_gcp_secret_access_token($rootDir);
        if ($token === '') {
            return null;
        }

        $url = 'https://secretmanager.googleapis.com/v1/projects/'
            . rawurlencode($project)
            . '/secrets/'
            . rawurlencode($secret)
            . '/versions/latest:access';

        $handle = curl_init($url);
        if ($handle === false) {
            error_log('GCP secret request could not start');
            return null;
        }

        $verifyPeer = function_exists('dfos_curl_ssl_verify_peer') ? dfos_curl_ssl_verify_peer() : true;
        curl_setopt_array($handle, array(
            CURLOPT_HTTPHEADER => array(
                'Authorization: Bearer ' . $token,
                'Accept: application/json',
            ),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 8,
            CURLOPT_CONNECTTIMEOUT => 3,
            CURLOPT_SSL_VERIFYPEER => $verifyPeer,
            CURLOPT_SSL_VERIFYHOST => $verifyPeer ? 2 : 0,
        ));

        $body = curl_exec($handle);
        $status = (int) curl_getinfo($handle, CURLINFO_HTTP_CODE);
        $curlError = curl_error($handle);
        curl_close($handle);

        if ($body === false || $status !== 200) {
            error_log('GCP secret request failed with HTTP ' . $status . ($curlError !== '' ? ' (' . $curlError . ')' : ''));
            return null;
        }

        $decoded = json_decode($body, true);
        if (!is_array($decoded) || empty($decoded['payload']['data']) || !is_string($decoded['payload']['data'])) {
            error_log('GCP secret response did not include a payload');
            return null;
        }

        $raw = base64_decode($decoded['payload']['data'], true);
        if ($raw === false) {
            error_log('GCP secret payload was not valid base64');
            return null;
        }
        return $raw;
    }
}

if (!function_exists('dfos_gcp_secret_access_token')) {
    function dfos_gcp_secret_access_token($rootDir)
    {
        $autoload = rtrim((string) $rootDir, '/\\') . '/vendor/autoload.php';
        if (!is_file($autoload)) {
            error_log('GCP secret loader could not find vendor/autoload.php');
            return '';
        }
        require_once $autoload;

        try {
            $credentials = Google\Auth\ApplicationDefaultCredentials::getCredentials(
                'https://www.googleapis.com/auth/cloud-platform'
            );
            $tokenInfo = $credentials->fetchAuthToken();
        } catch (Exception $e) {
            error_log('GCP secret token request failed: ' . dfos_gcp_secret_safe_message($e));
            return '';
        }

        if (!is_array($tokenInfo) || empty($tokenInfo['access_token']) || !is_string($tokenInfo['access_token'])) {
            error_log('GCP secret token request returned no access token');
            return '';
        }
        return $tokenInfo['access_token'];
    }
}

if (!function_exists('dfos_gcp_secret_safe_message')) {
    function dfos_gcp_secret_safe_message($e)
    {
        $message = preg_replace('/ya29\.[0-9A-Za-z\-_]+/', '[redacted]', $e->getMessage());
        if (!is_string($message)) {
            return get_class($e);
        }
        return get_class($e) . ': ' . substr($message, 0, 180);
    }
}

if (!function_exists('dfos_gcp_secret_decode')) {
    function dfos_gcp_secret_decode($raw)
    {
        $raw = trim($raw);
        if ($raw === '') {
            return null;
        }
        if ($raw[0] === '{') {
            return dfos_gcp_secret_decode_json($raw);
        }
        return dfos_gcp_secret_decode_env($raw);
    }
}

if (!function_exists('dfos_gcp_secret_decode_json')) {
    function dfos_gcp_secret_decode_json($raw)
    {
        $decoded = json_decode($raw, true);
        if (!is_array($decoded)) {
            return null;
        }
        $pairs = array();
        foreach ($decoded as $name => $value) {
            if (!is_string($name) || is_array($value) || is_object($value)) {
                continue;
            }
            $pairs[$name] = (string) $value;
        }
        return $pairs === array() ? null : $pairs;
    }
}

if (!function_exists('dfos_gcp_secret_decode_env')) {
    function dfos_gcp_secret_decode_env($raw)
    {
        $pairs = array();
        $lines = preg_split("/\r\n|\n|\r/", $raw);
        if (!is_array($lines)) {
            return null;
        }
        foreach ($lines as $line) {
            $pair = dfos_gcp_secret_env_line($line);
            if ($pair === null) {
                continue;
            }
            $pairs[$pair['name']] = $pair['value'];
        }
        return $pairs === array() ? null : $pairs;
    }
}

if (!function_exists('dfos_gcp_secret_env_line')) {
    function dfos_gcp_secret_env_line($line)
    {
        $line = trim((string) $line);
        if ($line === '' || $line[0] === '#') {
            return null;
        }
        if (strpos($line, '=') === false) {
            return null;
        }
        list($name, $value) = explode('=', $line, 2);
        $name = trim($name);
        $value = trim($value);
        if ($value !== '' && ($value[0] === '"' || $value[0] === "'")) {
            $quote = $value[0];
            if (substr($value, -1) === $quote) {
                $value = substr($value, 1, -1);
            }
        }
        if ($name === '') {
            return null;
        }
        return array('name' => $name, 'value' => $value);
    }
}


if (!function_exists('dfos_gcp_secret_normalize')) {
    function dfos_gcp_secret_normalize($pairs, $suffix = '')
    {
        $hostname = 'DB_HOSTNAME' . $suffix;
        $username = 'DB_USERNAME' . $suffix;
        $password = 'DB_PASSWORD' . $suffix;
        $database = 'DB_DATABASE' . $suffix;
        $aliases = array(
            'host' => $hostname,
            'hostname' => $hostname,
            'username' => $username,
            'user' => $username,
            'password' => $password,
            'database' => $database,
            'dbname' => $database,
        );
        foreach ($aliases as $from => $to) {
            if (!isset($pairs[$to]) && isset($pairs[$from]) && $pairs[$from] !== '') {
                $pairs[$to] = $pairs[$from];
            }
        }
        if (
            isset($pairs[$hostname], $pairs['port'])
            && $pairs['port'] !== ''
            && $pairs['port'] !== '3306'
            && preg_match('/^[0-9]{1,5}$/', (string) $pairs['port'])
            && strpos((string) $pairs[$hostname], ':') === false
        ) {
            $pairs[$hostname] .= ':' . $pairs['port'];
        }
        return $pairs;
    }
}

if (!function_exists('dfos_gcp_secret_apply_named')) {
    function dfos_gcp_secret_apply_named($pairs, $keys)
    {
        foreach ($keys as $name) {
            if (!isset($pairs[$name]) || $pairs[$name] === '') {
                continue;
            }
            dfos_gcp_secret_set($name, (string) $pairs[$name]);
        }
    }
}

if (!function_exists('dfos_gcp_secret_apply_db')) {
    function dfos_gcp_secret_apply_db($pairs, $suffix)
    {
        $names = array(
            'DB_HOSTNAME' . $suffix,
            'DB_USERNAME' . $suffix,
            'DB_PASSWORD' . $suffix,
            'DB_DATABASE' . $suffix,
        );
        foreach ($names as $name) {
            if (!isset($pairs[$name]) || $pairs[$name] === '') {
                continue;
            }
            dfos_gcp_secret_set($name, (string) $pairs[$name]);
        }
    }
}


if (!function_exists('dfos_gcp_secret_set')) {
    function dfos_gcp_secret_set($name, $value)
    {
        if (!preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/', $name)) {
            return;
        }
        if (strpbrk($value, "\r\n\0") !== false) {
            return;
        }
        putenv($name . '=' . $value);
        $_ENV[$name] = $value;
        $_SERVER[$name] = $value;
    }
}
