# DFOS App Setup — `secrat` (ssm-test.shubhamonline.com)

Ye README batata hai ki DFOS ka PHP app **https://ssm-test.shubhamonline.com/secrat/login** server pe kaise setup hota hai, aur saare passwords / API keys **GCP Secret Manager** se kaise aate hain.

Naya server banana ho, ya koi doosra copy (jaise `blank_dfos`) chalana ho, to steps upar se neeche follow kariye.

| | |
|---|---|
| **URL** | https://ssm-test.shubhamonline.com/secrat/login |
| **Server path** | `/var/www/html/secrat` |
| **Framework** | CodeIgniter 3, PHP 8.2 (php-fpm), Apache 2 |
| **Git repo** | `https://github.com/shubhamagrawal0297/Dfos-code.git` (remote `origin`) |
| **Branch** | `gcp-secret-manager` |
| **GCP project** | `designx-projects` |
| **VM service account** | `408202235392-compute@developer.gserviceaccount.com` |
| **Secret loader** | `application/helpers/gcp_secret_loader.php` |

---

## Contents

1. [Ye kaise kaam karta hai](#1-ye-kaise-kaam-karta-hai)
2. [Server requirements](#2-server-requirements)
3. [Setup steps](#3-setup-steps)
4. [Secrets ki list](#4-secrets-ki-list)
5. [Secret value badalna](#5-secret-value-badalna)
6. [Naya secret jodna](#6-naya-secret-jodna)
7. [Doosri copy chalana (jaise blank_dfos)](#7-doosri-copy-chalana-jaise-blank_dfos)
8. [Problems aur solution](#8-problems-aur-solution)
9. [Security rules](#9-security-rules)
10. [Final checklist](#10-final-checklist)

---

## 1. Ye kaise kaam karta hai

Har request pe `index.php` sabse pehle ye karta hai:

```
index.php
  │
  ├─ 1. .env padhta hai  ──────────────► non-secret settings (DB_DRIVER, EMAIL_*, GCP_PROJECT_ID, GCP_SECRET_IDS ...)
  │
  ├─ 2. dfos_load_gcp_secrets()
  │       │
  │       ├─ cache check: /tmp/dfos-gcp-secrets-<uid>/   (5 min fresh, fail hone pe 1 min)
  │       │
  │       ├─ cache nahi hai to:
  │       │     VM metadata server se token (ApplicationDefaultCredentials, koi JSON key nahi)
  │       │     → https://secretmanager.googleapis.com/.../secrets/<id>/versions/latest:access
  │       │
  │       └─ values putenv() / $_ENV / $_SERVER me daal deta hai  (secret ki value .env ko override karti hai)
  │
  └─ 3. CodeIgniter start → database.php, config files env('DB_HOSTNAME') etc. padhte hain
```

Matlab:
- **`.env`** me sirf normal settings rehti hain, aur ye bataya jata hai ki kaunse secrets load karne hain.
- **Passwords, API keys, DB credentials** sab Secret Manager me hain, server ki disk pe nahi.
- Ek secret ki key secret me nahi mili, to `.env` wali value use hoti hai.
- Google down ho ya permission na ho, to error `error_log` me jata hai. Secret wali values tab set nahi hoti.

---

## 2. Server requirements

| Cheez | Kyon |
|---|---|
| **Apache 2** + modules: `ssl`, `rewrite`, `headers`, `setenvif`, `env`, `proxy_fcgi`, `alias` | Website serve karna, `.htaccess` rules, PHP-FPM tak request bhejna |
| **PHP 8.2-FPM** | App runtime |
| PHP extensions: `curl`, `mysqli`, `pdo_mysql`, `mbstring`, `gd`, `intl`, `zip`, `xml`, `dom`, `openssl`, `sodium`, `fileinfo`, `posix` | `curl` = Secret Manager call, `mysqli` = DB, `gd`/`zip`/`xml` = PDF/Excel libraries |
| **Composer** | PHP libraries (`vendor/`) |
| **gcloud CLI** | Secrets banana / permission dena (sirf admin kaam) |
| **GCP VM** with service account, API scope `cloud-platform` | Bina key file ke Secret Manager access |

Check:

```bash
php -v                       # PHP 8.2.x
php -m | grep -E "curl|mysqli|gd|intl|zip|mbstring"
apache2ctl -M | grep -E "ssl|rewrite|headers|proxy_fcgi"
```

Module missing ho to:

```bash
sudo a2enmod ssl rewrite headers setenvif env proxy_fcgi alias
sudo a2enconf php8.2-fpm
sudo systemctl reload apache2
```

---

## 3. Setup steps

### Step 1: Code clone kariye

```bash
cd /var/www/html
sudo git clone https://github.com/shubhamagrawal0297/Dfos-code.git secrat
cd secrat
sudo git checkout gcp-secret-manager
```

### Step 2: Git-ignored files copy kariye ⚠️

**Ye sabse zaroori step hai.** Kaafi files git me **nahi** hain (`.gitignore` me hain), par app inke bina nahi chalegi:

| File / folder | Kya hai |
|---|---|
| `application/config/config.php` | `base_url` aur app config |
| `application/config/constants.php` | `SERVER_URL` etc. |
| `application/config/database.php` | DB connections (values `env()` se aati hain) |
| `application/config/email.php` | Email config |
| `application/config/keys/` | `firebase-adminsdk.json`, `grafana_private_key.pem` |
| `application/libraries/`, `application/views/`, `application/controllers/` ke kuch files | Ignored code (jaise `GoogleLoginController.php`, `OutlookLoginController.php`) |
| `assets/fusioncharts/` | Charts library |
| `.env` | Settings (Step 5) |

Inhe kisi chalte hue server se copy kariye, **bina kuch overwrite kiye** (`-n`):

```bash
# Example: isi server pe /var/www/html/secrat se naye folder me
cd /var/www/html
sudo bash -c 'shopt -s dotglob; for f in secrat/*; do [ "$(basename "$f")" = .git ] && continue; cp -an "$f" NEW_FOLDER/; done'
```

Kya missing hai, ye check karne ke liye (chalte hue server pe chalaiye):

```bash
cd /var/www/html/secrat
sudo git -c safe.directory='*' ls-files --others --ignored --exclude-standard | grep -v '^vendor/' \
  | while read f; do [ -e "/var/www/html/NEW_FOLDER/$f" ] || echo "MISSING: $f"; done
```

> **Dhyan dijiye:** `MISSING:` me `application/config/*.php` dikhe to site **"The configuration file does not exist"** (503) degi.

### Step 3: `base_url` set kariye

`application/config/config.php` line ~43:

```php
$config['base_url'] = $connection_url."/secrat/";
```

Folder ka naam alag hai (jaise `blank_dfos`), to yahan wahi naam likhiye. Warna login ke baad user doosre app pe chala jayega.

### Step 4: PHP libraries install kariye

```bash
cd /var/www/html/secrat
sudo COMPOSER_ALLOW_SUPERUSER=1 composer install --no-dev
```

`google/auth` zaroori hai, kyunki Secret Manager ka token isi se aata hai. Check:

```bash
ls vendor/autoload.php vendor/google/auth
```

### Step 5: `.env` file banaiye

`.env` me **koi password nahi** hona chahiye, sirf settings. Keys ki list:

```ini
# DB (non-secret settings)
DB_DRIVER=mysqli
DB_PREFIX=
DB_PCONNECT=
DB_DEBUG=
DB_CACHE_ON=
DB_CACHEDIR=
DB_CHAR_SET=
DB_DBCOLLAT=
DB_SWAP_PRE=
DB_AUTOINIT=
DB_STRICTON=

# stl.techfiles.ai host ke liye alag DB
STL_DB_HOSTNAME=
STL_DB_USERNAME=
STL_DB_PASSWORD=
STL_DB_DATABASE=

# Email
EMAIL_PROTOCOL=
EMAIL_SMTP_HOST=
EMAIL_SMTP_USER=
EMAIL_SMTP_PASS=
EMAIL_SMTP_PORT=
EMAIL_SMTP_CRYPTO=
EMAIL_MAILTYPE=
EMAIL_CHARSET=
EMAIL_WORDWRAP=
EMAIL_FROMNAME=
EMAIL_FROM=
EMAIL_HELP=
EMAIL_INQUIRIES=
EMAIL_SUPPORT=

# Cron
CRON_SECRET=
CRON_ALLOWED_IPS=

CURL_SSL_VERIFYPEER=

# GCP Secret Manager — ye 2 lines sabse zaroori
GCP_PROJECT_ID=designx-projects
GCP_SECRET_IDS=on-prem-test-db,bhavesh-api,post-api,bhavesh-fvf,nishant-openai-account,hero_sap_api,airflow-bot-credential,google-signin,whatsapp-notification-api,static-api-token,switchon-vision-login,smscountry-api,twilio-sms,aisensy-whatsapp-campaign-api,hs256-secretshare-fvf-token,zoho-analytics-embed,outlook-login-creads,user-create-pass
```

> Values chalte server ke `.env` se lijiye. `EMAIL_SMTP_PASS`, `STL_DB_PASSWORD`, `CRON_SECRET` abhi bhi `.env` me hain. Inhe bhi aage Secret Manager me le jana chahiye ([Section 6](#6-naya-secret-jodna)).

Permission:

```bash
sudo chown root:www-data .env
sudo chmod 640 .env
```

### Step 6: Apache virtual host

File: `/etc/apache2/sites-available/ssm-test.shubhamonline.com.conf`. Zaroori parts:

```apache
<VirtualHost *:443>
    ServerName ssm-test.shubhamonline.com

    Alias /secrat /var/www/html/secrat

    <Directory /var/www/html/secrat>
        Options -Indexes +FollowSymLinks
        AllowOverride All              # .htaccess (rewrite, CSP, CORS) ke liye zaroori
        Require all granted
        DirectoryIndex index.php index.html
    </Directory>

    # .env, .git jaisi dotfiles kabhi serve na ho
    <FilesMatch "^\.">
        Require all denied
    </FilesMatch>
    <FilesMatch "\.(zip|tar|gz|sql|bak)$">
        Require all denied
    </FilesMatch>
    RedirectMatch 404 /\.git

    <FilesMatch "\.php$">
        SetHandler "proxy:unix:/run/php/php8.2-fpm.sock|fcgi://localhost"
    </FilesMatch>

    SSLEngine on
    SSLCertificateFile      /etc/ssl/certs/STAR_dfos_co.crt
    SSLCertificateKeyFile   /etc/ssl/private/custom.key
    SSLCertificateChainFile /etc/ssl/certs/STAR_dfos_co.ca-bundle

    ErrorLog  ${APACHE_LOG_DIR}/ssm-test_error.log
    CustomLog ${APACHE_LOG_DIR}/ssm-test_access.log combined
</VirtualHost>
```

```bash
sudo apache2ctl configtest     # "Syntax OK" aana chahiye
sudo systemctl reload apache2
```

### Step 7: GCP Secret Manager setup (sirf admin, ek baar)

Ye kaam **Owner / Secret Manager Admin** wala user karega. VM ka khud ka account secrets list ya create nahi kar sakta, sirf padh sakta hai.

**a) API enable kariye:**

```bash
gcloud services enable secretmanager.googleapis.com --project designx-projects
```

**b) Secret banaiye.** Value **JSON** ya **KEY=VALUE** lines me ho sakti hai. Example DB secret:

```bash
umask 077; TMP=$(mktemp)
cat > "$TMP" <<'EOF'
{"host":"10.x.x.x","username":"dbuser","password":"********","database":"dfos_db","port":"3306"}
EOF
gcloud secrets create on-prem-test-db --project designx-projects \
  --replication-policy=automatic --data-file="$TMP"
shred -u "$TMP"
```

**c) VM ko har secret padhne ki permission dijiye** (sirf `secretAccessor`, sirf us secret pe):

```bash
gcloud secrets add-iam-policy-binding on-prem-test-db --project designx-projects \
  --member="serviceAccount:408202235392-compute@developer.gserviceaccount.com" \
  --role="roles/secretmanager.secretAccessor"
```

Ye `GCP_SECRET_IDS` ke **har** secret ke liye kariye. Console se bhi ho sakta hai: **Security → Secret Manager → secret → Permissions → Grant Access**.

### Step 8: Folder permissions

```bash
cd /var/www/html/secrat
sudo mkdir -p application/logs
sudo chown -R www-data:www-data application/logs uploads
```

Secret cache folder (`/tmp/dfos-gcp-secrets-33/`, `33` = www-data ka uid) loader khud `0700` permission ke saath banata hai.

### Step 9: Test kariye

**a) Secrets load ho rahe hain?** (values print nahi hoti, sirf SET / missing)

```bash
cd /var/www/html/secrat
sudo -u www-data php -r '
require "application/helpers/gcp_secret_loader.php";
foreach (glob("/tmp/dfos-gcp-secrets-33/*") as $f) @unlink($f);
var_dump(dfos_load_gcp_secrets(getcwd()));
foreach (["DB_HOSTNAME","DB_DATABASE","DB_HOSTNAME_READ","DB_HOSTNAME_POSTAPI","OPENAI_API_KEY","GOOGLE_CLIENT_ID"] as $k)
  echo $k, ": ", getenv($k) ? "SET" : "missing", "\n";'
```

Sahi output: `bool(true)` aur sab `SET`.

**b) Website:**

```bash
curl -s -o /dev/null -w "%{http_code}\n" https://ssm-test.shubhamonline.com/secrat/login     # 200
sudo tail -f /var/log/apache2/ssm-test_error.log
```

Browser me login kariye aur 2-3 DB wale pages kholiye. Log me `GCP secret ...` ya `PHP Fatal error` nahi aana chahiye.

---

## 4. Secrets ki list

Mapping `dfos_gcp_secret_catalog()` me hai (`application/helpers/gcp_secret_loader.php`).

**DB secrets (`type: db`):** secret me `host`/`hostname`, `username`/`user`, `password`, `database`/`dbname`, `port` (optional) hona chahiye.

| Secret ID | Kahan jata hai | `database.php` connection |
|---|---|---|
| `on-prem-test-db` | `DB_HOSTNAME`, `DB_USERNAME`, `DB_PASSWORD`, `DB_DATABASE` | `default` |
| `bhavesh-api` | `DB_*_READ` | read connection |
| `post-api` | `DB_*_POSTAPI` | post API |
| `bhavesh-fvf` | `DB_*_QUERYBUILDERRUN` | query builder |

**Normal secrets (`type: env`):** secret me yahi exact key names hone chahiye.

| Secret ID | Keys |
|---|---|
| `nishant-openai-account` | `OPENAI_API_KEY`, `OPENAI_VECTOR_STORE_ID`, `OPENAI_MODEL`, `OPENAI_TIMEOUT_SECONDS` |
| `hero_sap_api` | `HERO_SAP_API_URL`, `HERO_SAP_USERNAME`, `HERO_SAP_PASSWORD` |
| `airflow-bot-credential` | `AIRFLOW_USERNAME`, `AIRFLOW_PASSWORD`, `BOT_ENGINE_USERNAME`, `BOT_ENGINE_PASSWORD` |
| `google-signin` | `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET` |
| `whatsapp-notification-api` | `WHATSAPP_API_KEY` |
| `static-api-token` | `SECRET_API_KEY` |
| `switchon-vision-login` | `SWITCHON_LOGIN_EMAIL`, `SWITCHON_LOGIN_PASSWORD` |
| `smscountry-api` | `SMS_REST_API_AUTH_KEY`, `SMS_REST_API_AUTH_TOKEN` |
| `twilio-sms` | `TWILIO_ACCOUNT_SID`, `TWILIO_AUTH_TOKEN` |
| `aisensy-whatsapp-campaign-api` | `AISENSY_API_KEY` |
| `hs256-secretshare-fvf-token` | `JWT_HS256_SECRET` |
| `zoho-analytics-embed` | `ZOHO_CLIENT_ID`, `ZOHO_CLIENT_SECRET`, `ZOHO_REFRESH_TOKEN` |
| `outlook-login-creads` | `OUTLOOK_CLIENT_ID`, `OUTLOOK_TENANT_ID`, `OUTLOOK_CLIENT_SECRET`, `OUTLOOK_TVS_CLIENT_ID`, `OUTLOOK_TVS_TENANT_ID`, `OUTLOOK_TVS_CLIENT_SECRET` |
| `user-create-pass` | `USER_CREATE_DEFAULT_PASSWORD` |

---

## 5. Secret value badalna

Admin account se (VM se nahi):

```bash
SECRET=google-signin
umask 077; TMP=$(mktemp)

# 1. Abhi ki value nikaaliye
gcloud secrets versions access latest --secret=$SECRET --project designx-projects > "$TMP"

# 2. Edit kariye
nano "$TMP"

# 3. Naya version upload kariye
gcloud secrets versions add $SECRET --project designx-projects --data-file="$TMP"

# 4. Temp file delete kariye
shred -u "$TMP"
```

Server pe cache saaf kariye taaki naya value turant lage (warna 5 min me apne aap lagega):

```bash
sudo rm -f /tmp/dfos-gcp-secrets-33/*
```

**Purani value wapas chahiye?** App hamesha `latest` (sabse naya version) padhti hai. Naya version **disable** karne se pichhla version nahi aata, balki secret fail ho jata hai. Isliye purane version ko **naye version ke roop me** dobara add kariye:

```bash
gcloud secrets versions list $SECRET --project designx-projects      # purana version number dekhiye, jaise 3
umask 077; TMP=$(mktemp)
gcloud secrets versions access 3 --secret=$SECRET --project designx-projects > "$TMP"
gcloud secrets versions add $SECRET --project designx-projects --data-file="$TMP"
shred -u "$TMP"
sudo rm -f /tmp/dfos-gcp-secrets-33/*
```

---

## 6. Naya secret jodna

1. **Code:** `application/helpers/gcp_secret_loader.php` → `dfos_gcp_secret_catalog()` me entry jodiye:
   ```php
   'my-new-api' => array('type' => 'env', 'keys' => array('MY_API_KEY', 'MY_API_SECRET')),
   ```
   Catalog me nahi hai to loader secret ko **ignore** karega (log: `GCP secret id is not mapped`).
2. **GCP:** secret banaiye aur VM ko `secretAccessor` dijiye ([Step 7](#step-7-gcp-secret-manager-setup-sirf-admin-ek-baar)).
3. **`.env`:** `GCP_SECRET_IDS` ke end me `,my-new-api` jodiye.
4. **`.env` se purani plain-text value hata dijiye.**
5. Cache saaf kariye aur test kariye ([Step 9](#step-9-test-kariye)).
6. Code change git me commit kariye.

---

## 7. Doosri copy chalana (jaise `blank_dfos`)

Ek hi server pe doosra folder (jaise `/blank_dfos/`) chalana ho:

1. Apache vhost me `Alias /blank_dfos /var/www/html/blank_dfos` aur uska `<Directory>` block jodiye.
2. Code clone kariye ([Step 1](#step-1-code-clone-kariye)) **aur ignored files copy kariye** ([Step 2](#step-2-git-ignored-files-copy-kariye-️)).
3. `vendor/` banaiye: `composer install`, ya same `composer.lock` ho to `cp -a ../secrat/vendor .`
4. **`config.php` me `base_url` ko `/blank_dfos/` kariye** ([Step 3](#step-3-base_url-set-kariye)).
5. Alag DB chahiye to alag `.env` / alag DB secret use kariye. Copy kiya hua `.env` **same DB** use karega.

---

## 8. Problems aur solution

Error log: `sudo tail -n 50 /var/log/apache2/ssm-test_error.log`

| Error / problem | Matlab | Solution |
|---|---|---|
| **500**, `Failed opening required ... gcp_secret_loader.php` | Code files missing hain | `git status`, phir `sudo git checkout -- .` (sirf deleted files wapas aati hain) |
| **503**, "The configuration file does not exist" | `application/config/config.php` missing (git-ignored) | [Step 2](#step-2-git-ignored-files-copy-kariye-️) |
| Login ke baad doosre app pe chala jata hai | `base_url` galat folder ka hai | [Step 3](#step-3-base_url-set-kariye) |
| `GCP secret loader could not find vendor/autoload.php` | `vendor/` missing ya adhura | [Step 4](#step-4-php-libraries-install-kariye) |
| `GCP secret token request failed` | VM metadata / scope ki problem | VM ka API scope `cloud-platform` hona chahiye |
| `GCP secret id is not mapped` | `GCP_SECRET_IDS` me naam hai, catalog me nahi | [Section 6](#6-naya-secret-jodna), ya spelling check kariye |
| `GCP project id was rejected` | `GCP_PROJECT_ID` galat format | `.env` me `designx-projects` |
| `GCP secret payload is not a JSON object or KEY=VALUE list` | Secret ki value ka format galat | JSON `{...}` ya `KEY=VALUE` lines |
| `PERMISSION_DENIED` / 403 | VM ko us secret ki permission nahi | [Step 7c](#step-7-gcp-secret-manager-setup-sirf-admin-ek-baar). IAM lagne me 1-2 min lagte hain, phir cache saaf kariye |
| Value badli par site pe purani dikh rahi hai | Cache (5 min) | `sudo rm -f /tmp/dfos-gcp-secrets-33/*` |
| DB connect error | DB secret me key ka naam galat | [Section 4](#4-secrets-ki-list) ke naam use kariye |
| `gcloud secrets list` VM pe PERMISSION_DENIED | Ye normal hai | VM sirf padh sakta hai. Admin account use kariye |

**Emergency rollback (code):**

```bash
cd /var/www/html/secrat
sudo git -c safe.directory='*' log --oneline -5
sudo git -c safe.directory='*' checkout <pichhla-commit> -- index.php application/helpers/gcp_secret_loader.php
sudo systemctl reload php8.2-fpm
```

---

## 9. Security rules

- ❌ **Kabhi bhi** `.env`, `application/config/keys/*`, ya secret values git me commit mat kariye.
- ❌ Passwords Slack / WhatsApp / email pe mat bhejiye. Secret Manager me daaliye aur secret ka **naam** share kariye.
- ❌ Server pe JSON service-account key file mat rakhiye. VM ka apna account kaafi hai.
- ❌ Ye README ya koi `.md`/backup file web folder (`/var/www/html/...`) me mat rakhiye. Apache `.md` files block nahi karta, to wo browser se khul jayengi.
- ✅ VM ko sirf `secretAccessor` role, aur sirf zaroori secrets pe.
- ✅ Temp files `mktemp` + `umask 077` se banaiye, kaam ke baad `shred -u`.
- ✅ `.env` permission `640`, owner `root:www-data`.

---

## 10. Final checklist

- [ ] Code `gcp-secret-manager` branch pe clone hua (Step 1)
- [ ] Git-ignored files (`config.php`, `database.php`, keys, libraries ...) copy hui, `MISSING:` khaali (Step 2)
- [ ] `base_url` sahi folder ka hai (Step 3)
- [ ] `vendor/autoload.php` aur `vendor/google/auth` maujood hain (Step 4)
- [ ] `.env` me `GCP_PROJECT_ID` aur `GCP_SECRET_IDS` hain, koi password nahi (Step 5)
- [ ] Apache vhost me Alias + `AllowOverride All` + dotfile block hai, `configtest` OK (Step 6)
- [ ] Har secret bana hai aur VM ko `secretAccessor` mila hai (Step 7)
- [ ] `application/logs` aur `uploads` www-data ke hain (Step 8)
- [ ] Loader test `bool(true)` + sab `SET`, login page 200 (Step 9)
