#!/bin/bash
set -euo pipefail

SRC="/var/www/html/dev-dfos/nishant-dev/dfos-dag-ai-package"
DEST="/opt/dfos-dag-ai"
APP_ENV="/var/www/html/dev-dfos/nishant-dev/.env"
UPLOAD="${DEST}/upload/upload_knowledge_base.php"

if [[ ! -f "${UPLOAD}" ]]; then
  echo "Missing ${UPLOAD}"
  echo "Run bash ${SRC}/install-opt.sh first."
  exit 1
fi

if [[ ! -r "${APP_ENV}" ]]; then
  echo "Cannot read ${APP_ENV}. The uploader needs OPENAI_API_KEY from that file."
  exit 1
fi

OLD_ID="$(awk -F= '/^OPENAI_VECTOR_STORE_ID=/{print $2}' "${APP_ENV}" | tr -d '[:space:]')"

CLI_USER="$(id -un)"
WEB_GROUP="$(stat -c '%G' /var/www/html/dev-dfos/nishant-dev/index.php 2>/dev/null || true)"
if [[ -z "${WEB_GROUP}" || "${WEB_GROUP}" == "UNKNOWN" ]]; then
  WEB_GROUP="www-data"
fi

echo "Syncing knowledge_base to ${DEST}/knowledge_base"
sudo rm -rf "${DEST}/knowledge_base"
sudo cp -a "${SRC}/knowledge_base" "${DEST}/knowledge_base"
# CLI upload runs as ${CLI_USER}; 640 root:www-data is not readable by that user.
sudo chown -R "${CLI_USER}:${WEB_GROUP}" "${DEST}/knowledge_base"
sudo find "${DEST}/knowledge_base" -type d -exec chmod 750 {} \;
sudo find "${DEST}/knowledge_base" -type f -exec chmod 640 {} \;
sudo cp -f "${SRC}/php/upload_knowledge_base.php" "${SRC}/php/OpenAIClient.php" "${DEST}/upload/"
sudo chown "${CLI_USER}:${WEB_GROUP}" "${DEST}/upload/upload_knowledge_base.php" "${DEST}/upload/config.php" "${DEST}/upload/OpenAIClient.php"
sudo chmod 640 "${DEST}/upload/config.php" "${DEST}/upload/OpenAIClient.php"
sudo chmod 750 "${DEST}/upload/upload_knowledge_base.php"

echo "Uploading a new vector store. This can take several minutes."
LOG="$(mktemp)"
php "${UPLOAD}" | tee "${LOG}"

sudo chown -R "root:${WEB_GROUP}" "${DEST}/knowledge_base" "${DEST}/upload"
sudo find "${DEST}" -type d -exec chmod 750 {} \;
sudo find "${DEST}" -type f -exec chmod 640 {} \;
sudo chmod 750 "${DEST}/upload/upload_knowledge_base.php"

NEW_ID="$(awk -F= '/^OPENAI_VECTOR_STORE_ID=/{print $2}' "${LOG}" | tr -d '[:space:]')"
rm -f "${LOG}"

if [[ -z "${NEW_ID}" ]]; then
  echo "Upload finished but no OPENAI_VECTOR_STORE_ID was printed."
  exit 1
fi

if grep -q '^OPENAI_VECTOR_STORE_ID=' "${APP_ENV}"; then
  sed -i "s/^OPENAI_VECTOR_STORE_ID=.*/OPENAI_VECTOR_STORE_ID=${NEW_ID}/" "${APP_ENV}"
else
  printf '\nOPENAI_VECTOR_STORE_ID=%s\n' "${NEW_ID}" >> "${APP_ENV}"
fi

LOCAL_CFG="/var/www/html/dev-dfos/nishant-dev/application/config/dag_ai_local.php"
if [[ -f "${LOCAL_CFG}" ]]; then
  sed -i "s/'openai_vector_store_id' => 'vs_[^']*'/'openai_vector_store_id' => '${NEW_ID}'/" "${LOCAL_CFG}"
fi

sudo chown "${CLI_USER}:${WEB_GROUP}" "${APP_ENV}"
sudo chmod 640 "${APP_ENV}"

echo
echo "Updated ${APP_ENV} with OPENAI_VECTOR_STORE_ID=${NEW_ID}"
if [[ -n "${OLD_ID}" && "${OLD_ID}" != "${NEW_ID}" ]]; then
  echo "Old store ${OLD_ID} can be deleted in the OpenAI project after you confirm generation works."
fi
echo "Retry Generate draft on admin/bot_api_builder."
