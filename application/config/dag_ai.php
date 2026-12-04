<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if (!function_exists('dag_ai_env')) {
    function dag_ai_env($key, $default = '')
    {
        if (function_exists('env')) {
            $value = env($key, '');
            if ($value !== '') {
                return $value;
            }
        }

        $serverValue = isset($_SERVER[$key]) ? trim((string) $_SERVER[$key]) : '';
        if ($serverValue !== '') {
            return $serverValue;
        }

        $getValue = getenv($key);
        if ($getValue !== false && trim((string) $getValue) !== '') {
            return trim((string) $getValue);
        }

        dag_ai_load_dotenv();

        if (function_exists('env')) {
            $value = env($key, '');
            if ($value !== '') {
                return $value;
            }
        }

        $getValue = getenv($key);
        if ($getValue !== false && trim((string) $getValue) !== '') {
            return trim((string) $getValue);
        }

        return $default;
    }
}

if (!function_exists('dag_ai_apply_env_line')) {
    function dag_ai_apply_env_line($line)
    {
        $line = trim($line);
        if ($line === '' || $line[0] === '#') {
            return;
        }
        if (strpos($line, '=') === false) {
            return;
        }

        list($name, $value) = explode('=', $line, 2);
        $name = trim($name);
        $value = dag_ai_unquote_env_value(trim($value));
        if ($name === '') {
            return;
        }

        putenv($name . '=' . $value);
        $_ENV[$name] = $value;
        $_SERVER[$name] = $value;
    }
}

if (!function_exists('dag_ai_unquote_env_value')) {
    function dag_ai_unquote_env_value($value)
    {
        if ($value === '' || ($value[0] !== '"' && $value[0] !== "'")) {
            return $value;
        }

        $quote = $value[0];
        if (substr($value, -1) === $quote) {
            return substr($value, 1, -1);
        }

        return $value;
    }
}

if (!function_exists('dag_ai_load_dotenv')) {
    function dag_ai_load_dotenv()
    {
        $envFile = defined('FCPATH') ? FCPATH . '.env' : dirname(APPPATH) . '/.env';
        if (is_file($envFile) && is_readable($envFile)) {
            foreach (file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
                dag_ai_apply_env_line($line);
            }
        }

        $root = defined('FCPATH') ? rtrim(FCPATH, '/\\') : dirname(APPPATH);
        $loader = $root . '/application/helpers/gcp_secret_loader.php';
        if (is_file($loader)) {
            require_once $loader;
            dfos_load_gcp_secrets($root);
        }
    }
}

dag_ai_load_dotenv();

$dagAiLocal = [];
$dagAiLocalFile = __DIR__ . '/dag_ai_local.php';
if (is_file($dagAiLocalFile)) {
    include $dagAiLocalFile;
    if (!isset($dagAiLocal) || !is_array($dagAiLocal)) {
        $dagAiLocal = [];
    }
}

$config['openai_model'] = dag_ai_env('OPENAI_MODEL', 'gpt-6-astra');
if ($config['openai_model'] === 'gpt-6-astra' && !empty($dagAiLocal['openai_model'])) {
    $config['openai_model'] = $dagAiLocal['openai_model'];
}
$config['openai_api_key'] = dag_ai_env('OPENAI_API_KEY');
if ($config['openai_api_key'] === '' && !empty($dagAiLocal['openai_api_key'])) {
    $config['openai_api_key'] = $dagAiLocal['openai_api_key'];
}
$config['openai_vector_store_id'] = dag_ai_env('OPENAI_VECTOR_STORE_ID');
if ($config['openai_vector_store_id'] === '' && !empty($dagAiLocal['openai_vector_store_id'])) {
    $config['openai_vector_store_id'] = $dagAiLocal['openai_vector_store_id'];
}
$config['openai_timeout_seconds'] = max(10, (int) dag_ai_env('OPENAI_TIMEOUT_SECONDS', '120'));
$config['dag_ai_max_prompt_length'] = 1000;
