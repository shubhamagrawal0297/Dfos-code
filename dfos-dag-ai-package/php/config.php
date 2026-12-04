<?php
declare(strict_types=1);

$dfosRoot = dirname(__DIR__, 2);
$dfosSecretLoader = $dfosRoot . '/application/helpers/gcp_secret_loader.php';
if (is_file($dfosSecretLoader)) {
    require_once $dfosSecretLoader;
    dfos_load_gcp_secrets($dfosRoot);
}


function env_required(string $name): string
{
    $value = getenv($name);
    if ($value === false || trim($value) === '') {
        throw new RuntimeException("Missing required environment variable: {$name}");
    }
    return trim($value);
}

function dag_ai_config(bool $requireVectorStore = true): array
{
    $config = [
        'api_key' => env_required('OPENAI_API_KEY'),
        'model' => getenv('OPENAI_MODEL') ?: 'gpt-6-astra',
        'timeout' => max(10, (int) (getenv('OPENAI_TIMEOUT_SECONDS') ?: 120)),
        'allowed_origin' => getenv('DFOS_DAG_AI_ALLOWED_ORIGIN') ?: '',
    ];

    if ($requireVectorStore) {
        $config['vector_store_id'] = env_required('OPENAI_VECTOR_STORE_ID');
    }

    return $config;
}

