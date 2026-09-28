#!/bin/bash
set -euo pipefail

SRC="/var/www/html/dev-dfos/nishant-dev/dfos-dag-ai-package"
DEST="/opt/dfos-dag-ai"
APP_ROOT="/var/www/html/dev-dfos/nishant-dev"
APP_ENV="${APP_ROOT}/.env"
WEB_GROUP="$(stat -c '%G' "${APP_ROOT}/index.php" 2>/dev/null || true)"

if [[ -z "${WEB_GROUP}" || "${WEB_GROUP}" == "UNKNOWN" ]]; then
  WEB_GROUP="www-data"
fi

sudo mkdir -p "${DEST}/upload"
sudo rm -rf "${DEST}/knowledge_base"
sudo cp -a "${SRC}/knowledge_base" "${DEST}/knowledge_base"
sudo cp -f "${SRC}/php/upload_knowledge_base.php" "${SRC}/php/OpenAIClient.php" "${DEST}/upload/"
sudo cp -f "${SRC}/README.md" "${DEST}/README.md"

sudo tee "${DEST}/upload/config.php" >/dev/null <<'PHP'
<?php
declare(strict_types=1);

function dag_ai_load_app_env(): void
{
    $envFile = '/var/www/html/dev-dfos/nishant-dev/.env';
    if (!is_readable($envFile)) {
        return;
    }

    foreach (file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        $line = trim($line);
        if ($line === '' || $line[0] === '#') {
            continue;
        }
        if (strpos($line, '=') === false) {
            continue;
        }
        [$name, $value] = explode('=', $line, 2);
        $name = trim($name);
        $value = trim($value);
        if ($value !== '' && ($value[0] === '"' || $value[0] === "'")) {
            $quote = $value[0];
            if (substr($value, -1) === $quote) {
                $value = substr($value, 1, -1);
            }
        }
        if (getenv($name) === false || getenv($name) === '') {
            putenv($name . '=' . $value);
            $_ENV[$name] = $value;
        }
    }
}

dag_ai_load_app_env();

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
PHP

sudo chown -R "root:${WEB_GROUP}" "${DEST}"
sudo find "${DEST}" -type d -exec chmod 750 {} \;
sudo find "${DEST}" -type f -exec chmod 640 {} \;
sudo chmod 750 "${DEST}/upload/upload_knowledge_base.php"

if [[ -f "${APP_ENV}" ]]; then
  sudo chown "$(id -un):${WEB_GROUP}" "${APP_ENV}"
  sudo chmod 640 "${APP_ENV}"
fi

echo "Installed ${DEST}"
echo "Web group: ${WEB_GROUP}"
ls -ld "${DEST}" "${DEST}/knowledge_base" "${DEST}/upload"
php -v | head -n 1
php -m | grep -Ei '^(curl|json|mbstring|fileinfo)$' || true
curl -sS -o /dev/null -w "openai_http_code=%{http_code}\n" --connect-timeout 10 https://api.openai.com/v1/models || true
