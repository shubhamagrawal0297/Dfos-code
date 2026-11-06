<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Xreport_client
{
    private $credentials = null;

    public static function reportIdentity($reportUrl)
    {
        $path = parse_url((string) $reportUrl, PHP_URL_PATH);
        $parts = $path ? explode('/', $path) : [];
        $reportId = $parts[5] ?? '';
        if (!preg_match('/^[0-9a-fA-F]{8}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{12}$/', $reportId)) {
            return ['ok' => false, 'message' => 'This report URL is not an xreport report.'];
        }
        return [
            'ok' => true,
            'site' => in_array('site2', $parts, true) ? 'site2' : 'site1',
            'report_id' => $reportId,
        ];
    }

    public static function accessFlags(array $permissions, $reportId, $categoryId)
    {
        $reportId = strtolower((string) $reportId);
        $categoryId = strtolower((string) $categoryId);
        $specificIds = [];
        $specific = false;
        $wider = false;
        foreach ($permissions as $permission) {
            $flag = self::permissionFlag($permission, $reportId, $categoryId);
            if ($flag === null) {
                continue;
            }
            if ($flag['specific']) {
                $specific = true;
                if ($flag['specific_id'] > 0) {
                    $specificIds[] = $flag['specific_id'];
                }
            }
            $wider = $wider || $flag['wider'];
        }
        return [
            'can_open' => $specific || $wider,
            'wider_access' => $wider,
            'specific_permission_ids' => $specificIds,
        ];
    }

    public function readAccess($reportUrl, $actorEmail, array $emails, array $bootstrapEmails = [])
    {
        $context = $this->prepare($reportUrl, $actorEmail, $bootstrapEmails === [] ? $emails : $bootstrapEmails);
        if (!$context['ok']) {
            return $context;
        }
        $users = $context['notice'] === ''
            ? $this->flagsForEmails($context, $emails)
            : $this->unknownAccess($context, $emails);
        return [
            'ok' => true,
            'users' => $users,
            'message' => $context['notice'],
        ];
    }

    public function syncAccess($reportUrl, $actorEmail, array $people, array $bootstrapEmails = [])
    {
        $emails = [];
        foreach ($people as $person) {
            $emails[] = $person['email'] ?? '';
        }
        $context = $this->prepare($reportUrl, $actorEmail, $bootstrapEmails === [] ? $emails : $bootstrapEmails);
        if (!$context['ok']) {
            return $context;
        }
        if ($context['notice'] !== '') {
            return ['ok' => false, 'message' => $context['notice'], 'warnings' => []];
        }
        $current = $this->flagsForEmails($context, $emails);
        return $this->applySelection($context, $people, $current);
    }

    private static function permissionFlag($permission, $reportId, $categoryId)
    {
        if (!is_array($permission) || !self::accessCanOpen($permission['PermissionAccess'] ?? '')) {
            return null;
        }
        $entity = (string) ($permission['PermissionEntity'] ?? '');
        $itemId = strtolower((string) ($permission['ItemId'] ?? ''));
        if ($entity === 'SpecificReports' && $itemId === $reportId) {
            return [
                'specific' => true,
                'specific_id' => (int) ($permission['PermissionId'] ?? 0),
                'wider' => false,
            ];
        }
        $categoryMatch = $entity === 'ReportsInCategory' && $categoryId !== '' && $itemId === $categoryId;
        if ($entity === 'AllReports' || $categoryMatch) {
            return ['specific' => false, 'specific_id' => 0, 'wider' => true];
        }
        return null;
    }

    private static function accessCanOpen($access)
    {
        return in_array((string) $access, ['Read', 'ReadWrite', 'ReadWriteDelete', 'Download'], true);
    }

    private function prepare($reportUrl, $actorEmail, array $bootstrapEmails = [])
    {
        $identity = self::reportIdentity($reportUrl);
        if (!$identity['ok']) {
            return $identity;
        }
        $token = $this->tokenForSite($identity['site'], $actorEmail);
        if (!$token['ok'] && !empty($token['user_missing'])) {
            $token = $this->bootstrapToken($identity['site'], $actorEmail, $bootstrapEmails);
        }
        if (!$token['ok']) {
            return $token;
        }
        $usable = $this->tokenForReport($identity, $actorEmail, $token['token']);
        return $this->loadContext($identity, $usable);
    }

    private function bootstrapToken($site, $actorEmail, array $emails)
    {
        $actorKey = strtolower(trim((string) $actorEmail));
        $tried = 0;
        $last = [
            'ok' => false,
            'message' => 'The signed-in account is not an xreport user. Add boldreport_admin_email in dfos_credentials for an xreport administrator.',
            'user_missing' => true,
        ];
        foreach ($emails as $email) {
            $email = trim((string) $email);
            if ($email === '' || strtolower($email) === $actorKey) {
                continue;
            }
            $tried++;
            if ($tried > 40) {
                return $last;
            }
            $last = $this->embedToken($site, $email);
            if ($last['ok'] || empty($last['user_missing'])) {
                return $last;
            }
        }
        return $last;
    }

    private function tokenForReport(array $identity, $actorEmail, $actorToken)
    {
        $itemPath = '/v1.0/items/' . rawurlencode($identity['report_id']);
        foreach ($this->administratorEmails($identity['site'], $actorEmail, $actorToken) as $email) {
            $token = $this->embedToken($identity['site'], $email);
            if (!$token['ok']) {
                continue;
            }
            $opened = $this->requestJson($identity['site'], $token['token'], 'GET', $itemPath);
            if ($opened['ok']) {
                return $token['token'];
            }
        }
        return $actorToken;
    }

    private function administratorEmails($site, $actorEmail, $actorToken)
    {
        $emails = [];
        $serviceEmail = $this->serviceAccountEmail($site);
        if ($serviceEmail !== '' && strcasecmp($serviceEmail, (string) $actorEmail) !== 0) {
            $emails[] = $serviceEmail;
        }
        foreach ($this->systemAdministratorEmails($site, $actorToken) as $email) {
            if (strcasecmp($email, (string) $actorEmail) === 0) {
                continue;
            }
            $emails[] = $email;
        }
        return $this->uniqueEmails($emails);
    }

    private function uniqueEmails(array $emails)
    {
        $seen = [];
        $unique = [];
        foreach ($emails as $email) {
            $key = strtolower($email);
            if (isset($seen[$key])) {
                continue;
            }
            $seen[$key] = true;
            $unique[] = $email;
        }
        return $unique;
    }

    private function systemAdministratorEmails($site, $token)
    {
        $groups = $this->requestJson($site, $token, 'GET', '/v1.0/groups');
        if (!$groups['ok']) {
            return [];
        }
        $groupId = $this->systemAdministratorGroupId($groups['data']['GroupList'] ?? []);
        if ($groupId <= 0) {
            return [];
        }
        $users = $this->requestJson($site, $token, 'GET', '/v1.0/groups/' . $groupId . '/users');
        if (!$users['ok'] || !isset($users['data']['UserList']) || !is_array($users['data']['UserList'])) {
            return [];
        }
        return $this->activeUserEmails($users['data']['UserList']);
    }

    private function systemAdministratorGroupId(array $groups)
    {
        foreach ($groups as $group) {
            if (!is_array($group) || strcasecmp((string) ($group['Name'] ?? ''), 'System Administrator') !== 0) {
                continue;
            }
            return (int) ($group['Id'] ?? 0);
        }
        return 0;
    }

    private function activeUserEmails(array $users)
    {
        $emails = [];
        foreach ($users as $user) {
            if (!is_array($user) || (isset($user['IsActive']) && $user['IsActive'] === false)) {
                continue;
            }
            $email = $this->userEmailKey($user);
            if ($email === '') {
                continue;
            }
            $emails[] = $email;
            if (count($emails) >= 3) {
                return $emails;
            }
        }
        return $emails;
    }

    private function loadContext(array $identity, $token)
    {
        $item = $this->requestJson($identity['site'], $token, 'GET', '/v1.0/items/' . rawurlencode($identity['report_id']));
        $users = $this->requestJson($identity['site'], $token, 'GET', '/v1.0/users/');
        if (!$users['ok'] || !isset($users['data']['UserList']) || !is_array($users['data']['UserList'])) {
            return ['ok' => false, 'message' => $this->userListFailureMessage($users, $item)];
        }
        return [
            'ok' => true,
            'site' => $identity['site'],
            'report_id' => $identity['report_id'],
            'category_id' => $item['ok'] ? (string) ($item['data']['CategoryId'] ?? '') : '',
            'token' => $token,
            'by_email' => $this->indexUsers($users['data']['UserList']),
            'notice' => $this->itemNotice($item),
        ];
    }

    private function userListFailureMessage(array $users, array $item)
    {
        if ($users['message'] !== '') {
            return $users['message'];
        }
        if (!$item['ok'] && $item['message'] !== '') {
            return $item['message'];
        }
        return 'xreport user list could not be loaded.';
    }

    private function itemNotice(array $item)
    {
        if ($item['ok']) {
            return '';
        }
        if ($this->isAccessDenied($item)) {
            return 'This xreport account cannot open the report, so existing access is not shown. Add boldreport_admin_email in dfos_credentials for an xreport administrator.';
        }
        return $item['message'] !== '' ? $item['message'] : 'xreport could not find this report.';
    }

    private function isAccessDenied(array $response)
    {
        return stripos((string) ($response['message'] ?? ''), 'access denied') !== false;
    }

    private function unknownAccess(array $context, array $emails)
    {
        $result = [];
        foreach ($emails as $email) {
            $key = strtolower(trim((string) $email));
            if ($key === '') {
                continue;
            }
            $userId = (int) ($context['by_email'][$key] ?? 0);
            $result[$key] = [
                'can_open' => false,
                'wider_access' => false,
                'specific_permission_ids' => [],
                'in_xreport' => $userId > 0,
                'xreport_user_id' => $userId,
            ];
        }
        return $result;
    }

    private function flagsForEmails(array $context, array $emails)
    {
        $known = [];
        $paths = [];
        foreach ($emails as $email) {
            $key = strtolower(trim((string) $email));
            if ($key === '') {
                continue;
            }
            $userId = (int) ($context['by_email'][$key] ?? 0);
            $known[$key] = $userId;
            if ($userId > 0) {
                $paths[$key] = '/v1.0/permissions/users/' . $userId;
            }
        }
        $responses = $this->requestMany($context['site'], $context['token'], $paths);
        $result = [];
        foreach ($known as $email => $userId) {
            $permissions = [];
            if ($userId > 0 && !empty($responses[$email]['ok'])) {
                $permissions = $this->permissionList($responses[$email]['data']);
            }
            $flags = self::accessFlags($permissions, $context['report_id'], $context['category_id']);
            $flags['in_xreport'] = $userId > 0;
            $flags['xreport_user_id'] = $userId;
            $result[$email] = $flags;
        }
        return $result;
    }

    private function applySelection(array $context, array $people, array $current)
    {
        $failed = [];
        $warnings = [];
        foreach ($people as $person) {
            $outcome = $this->applyPerson($context, $person, $current);
            if ($outcome['failed'] !== '') {
                $failed[] = $outcome['failed'];
            }
            if ($outcome['warning'] !== '') {
                $warnings[] = $outcome['warning'];
            }
        }
        return [
            'ok' => $failed === [],
            'message' => $failed === [] ? 'Users updated in xreport.' : 'Some users could not be updated: ' . implode(', ', $failed),
            'warnings' => $warnings,
        ];
    }

    private function applyPerson(array $context, array $person, array $current)
    {
        $email = strtolower(trim((string) ($person['email'] ?? '')));
        $label = trim((string) ($person['name'] ?? ''));
        if ($label === '') {
            $label = (string) ($person['email'] ?? '');
        }
        if ($email === '') {
            return ['failed' => '', 'warning' => ''];
        }
        $state = $current[$email] ?? ['can_open' => false, 'wider_access' => false, 'specific_permission_ids' => [], 'xreport_user_id' => 0];
        if (!empty($person['selected'])) {
            return $this->grantPerson($context, $person, $email, $state);
        }
        $removed = $this->removeSpecificPermissions($context, $state['specific_permission_ids']);
        $warning = '';
        if (!empty($state['wider_access'])) {
            $warning = $label . ' still has wider xreport access, so this report stays available.';
        }
        return ['failed' => $removed ? '' : $label, 'warning' => $warning];
    }

    private function grantPerson(array $context, array $person, $email, array $state)
    {
        if (!empty($state['can_open'])) {
            return ['failed' => '', 'warning' => ''];
        }
        $userId = (int) $state['xreport_user_id'];
        if ($userId <= 0) {
            $created = $this->createUser($context, $person, $email);
            if (!$created['ok']) {
                return ['failed' => (string) ($person['email'] ?? $email), 'warning' => ''];
            }
            $userId = (int) $created['user_id'];
        }
        $added = $this->addReadPermission($context, $userId);
        return ['failed' => $added ? '' : (string) ($person['email'] ?? $email), 'warning' => ''];
    }

    private function removeSpecificPermissions(array $context, array $permissionIds)
    {
        foreach ($permissionIds as $permissionId) {
            if ((int) $permissionId <= 0) {
                continue;
            }
            $removed = $this->requestJson($context['site'], $context['token'], 'DELETE', '/v1.0/permissions/users/' . (int) $permissionId);
            if (!$removed['ok']) {
                return false;
            }
        }
        return true;
    }

    private function addReadPermission(array $context, $userId)
    {
        $body = json_encode([
            'PermissionAccess' => 'Read',
            'PermissionEntity' => 'SpecificReports',
            'UserId' => (int) $userId,
            'ItemId' => $context['report_id'],
        ]);
        $added = $this->requestJson($context['site'], $context['token'], 'POST', '/v1.0/permissions/users', $body);
        return $added['ok'];
    }

    private function createUser(array $context, array $person, $email)
    {
        $firstName = trim((string) ($person['firstname'] ?? ''));
        $lastName = trim((string) ($person['lastname'] ?? ''));
        $body = json_encode([
            'Email' => $email,
            'Username' => $email,
            'FirstName' => $firstName !== '' ? $firstName : 'User',
            'Lastname' => $lastName !== '' ? $lastName : 'User',
            'Password' => $this->newUserPassword($context['site']),
        ]);
        $created = $this->requestJson($context['site'], $context['token'], 'POST', '/v1.0/users', $body);
        $userId = (int) ($created['data']['Data'] ?? 0);
        if (!$created['ok'] || $userId <= 0) {
            return ['ok' => false, 'user_id' => 0];
        }
        return ['ok' => true, 'user_id' => $userId];
    }

    private function tokenForSite($site, $actorEmail)
    {
        $passwordLogin = $this->passwordLogin($site);
        if ($passwordLogin['username'] !== '' && $passwordLogin['password'] !== '') {
            return $this->passwordToken($site, $passwordLogin['username'], $passwordLogin['password']);
        }
        return $this->embedTokenWithFallback($site, $actorEmail);
    }

    private function embedTokenWithFallback($site, $actorEmail)
    {
        $emails = $this->tokenEmails($site, $actorEmail);
        if ($emails === []) {
            return ['ok' => false, 'message' => 'No xreport account is available for this action.'];
        }
        $last = ['ok' => false, 'message' => 'xreport login failed.', 'user_missing' => false];
        foreach ($emails as $email) {
            $last = $this->embedToken($site, $email);
            if ($last['ok'] || empty($last['user_missing'])) {
                return $last;
            }
        }
        $last['user_missing'] = true;
        $last['message'] = 'The signed-in account is not an xreport user. Add boldreport_admin_email in dfos_credentials for an xreport administrator.';
        return $last;
    }

    private function tokenEmails($site, $actorEmail)
    {
        $emails = [];
        $actorEmail = trim((string) $actorEmail);
        if ($actorEmail !== '') {
            $emails[] = $actorEmail;
        }
        $serviceEmail = $this->serviceAccountEmail($site);
        if ($serviceEmail !== '' && strcasecmp($serviceEmail, $actorEmail) !== 0) {
            $emails[] = $serviceEmail;
        }
        return $emails;
    }

    private function embedToken($site, $email)
    {
        $secret = $this->credential($site === 'site2' ? 'boldreport_secretCode_site2' : 'boldreport_secretCode');
        if ($secret === '') {
            return ['ok' => false, 'message' => 'xreport embed secret is not configured.', 'user_missing' => false];
        }
        $nonce = $this->guid();
        $timestamp = time();
        $message = strtolower('embed_nonce=' . $nonce . '&user_email=' . $email . '&timestamp=' . $timestamp);
        $signature = base64_encode(hash_hmac('sha256', $message, $secret, true));
        $payload = json_encode([
            'grant_type' => 'embed_secret',
            'userName' => $email,
            'Embed_Signature' => $signature,
            'Embed_Nonce' => $nonce,
            'timeStamp' => $timestamp,
        ]);
        $response = $this->requestJson($site, '', 'POST', '/token', $payload);
        if (!$response['ok'] || empty($response['data']['access_token'])) {
            $response['ok'] = false;
            if ($response['message'] === '') {
                $response['message'] = 'xreport login failed.';
            }
            return $response;
        }
        return ['ok' => true, 'token' => $response['data']['access_token'], 'message' => '', 'user_missing' => false];
    }

    private function passwordToken($site, $username, $password)
    {
        $body = http_build_query([
            'grant_type' => 'password',
            'username' => $username,
            'password' => $password,
        ]);
        $response = $this->requestJson($site, '', 'POST', '/token', $body, 'application/x-www-form-urlencoded');
        if (!$response['ok'] || empty($response['data']['access_token'])) {
            return ['ok' => false, 'message' => $response['message'] !== '' ? $response['message'] : 'xreport login failed.'];
        }
        return ['ok' => true, 'token' => $response['data']['access_token'], 'message' => ''];
    }

    private function passwordLogin($site)
    {
        $userSlug = $site === 'site2' ? 'boldreport_admin_username_site2' : 'boldreport_admin_username';
        $passSlug = $site === 'site2' ? 'boldreport_admin_password_site2' : 'boldreport_admin_password';
        $username = $this->credential($userSlug);
        $password = $this->credential($passSlug);
        if ($username === '' && function_exists('env')) {
            $username = trim((string) env('XREPORT_ADMIN_USERNAME', ''));
            $password = trim((string) env('XREPORT_ADMIN_PASSWORD', ''));
        }
        return ['username' => $username, 'password' => $password];
    }

    private function serviceAccountEmail($site)
    {
        $slug = $site === 'site2' ? 'boldreport_admin_email_site2' : 'boldreport_admin_email';
        $email = $this->credential($slug);
        if ($email === '' && function_exists('env')) {
            $email = trim((string) env('XREPORT_ADMIN_EMAIL', ''));
        }
        return $email;
    }

    private function indexUsers(array $userList)
    {
        $indexed = [];
        foreach ($userList as $user) {
            $email = $this->userEmailKey($user);
            if ($email === '') {
                continue;
            }
            $indexed[$email] = (int) ($user['UserId'] ?? 0);
        }
        return $indexed;
    }

    private function userEmailKey($user)
    {
        if (!is_array($user)) {
            return '';
        }
        $email = strtolower(trim((string) ($user['Email'] ?? '')));
        if ($email === '') {
            $email = strtolower(trim((string) ($user['Username'] ?? '')));
        }
        if ($email === '' || strpos($email, '@') === false) {
            return '';
        }
        return $email;
    }

    private function permissionList($data)
    {
        if (!is_array($data) || $data === []) {
            return [];
        }
        $keys = array_keys($data);
        if ($keys === range(0, count($data) - 1)) {
            return $data;
        }
        return [];
    }

    private function requestMany($site, $token, array $paths)
    {
        if ($paths === []) {
            return [];
        }
        $multi = curl_multi_init();
        $handles = [];
        foreach ($paths as $key => $path) {
            $handle = $this->curlHandle($site, $token, 'GET', $path, null, 'application/json');
            $handles[$key] = $handle;
            curl_multi_add_handle($multi, $handle);
        }
        $this->runMulti($multi);
        $responses = [];
        foreach ($handles as $key => $handle) {
            $responses[$key] = $this->interpret((int) curl_getinfo($handle, CURLINFO_HTTP_CODE), (string) curl_multi_getcontent($handle), (string) curl_error($handle));
            curl_multi_remove_handle($multi, $handle);
            curl_close($handle);
        }
        curl_multi_close($multi);
        return $responses;
    }

    private function runMulti($multi)
    {
        $running = null;
        do {
            $status = curl_multi_exec($multi, $running);
            if ($running) {
                curl_multi_select($multi, 1.0);
            }
        } while ($running && $status === CURLM_OK);
    }

    private function requestJson($site, $token, $method, $path, $body = null, $contentType = 'application/json')
    {
        $handle = $this->curlHandle($site, $token, $method, $path, $body, $contentType);
        $raw = curl_exec($handle);
        $http = (int) curl_getinfo($handle, CURLINFO_HTTP_CODE);
        $error = (string) curl_error($handle);
        curl_close($handle);
        return $this->interpret($http, $raw === false ? '' : (string) $raw, $error);
    }

    private function interpret($http, $body, $error)
    {
        $data = json_decode($body, true);
        $message = is_array($data) && isset($data['Message']) ? (string) $data['Message'] : '';
        if ($error !== '') {
            return ['ok' => false, 'http' => $http, 'data' => [], 'message' => 'xreport could not be reached.', 'user_missing' => false];
        }
        $ok = $http >= 200 && $http < 300;
        if (!$ok && $message === '') {
            $message = 'xreport returned an error.';
        }
        return [
            'ok' => $ok,
            'http' => $http,
            'data' => is_array($data) ? $data : [],
            'message' => $message,
            'user_missing' => $http === 404 && stripos($message, 'not found') !== false,
        ];
    }

    private function curlHandle($site, $token, $method, $path, $body, $contentType)
    {
        $handle = curl_init($this->baseUrl($site) . $path);
        $headers = ['Accept: application/json', 'Content-Type: ' . $contentType];
        if ($token !== '') {
            $headers[] = 'Authorization: bearer ' . $token;
        }
        $options = [
            CURLOPT_CUSTOMREQUEST => $method,
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 60,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,
        ];
        $bundle = $this->caBundle();
        if ($bundle !== '') {
            $options[CURLOPT_CAINFO] = $bundle;
        }
        if ($body !== null) {
            $options[CURLOPT_POSTFIELDS] = $body;
        }
        curl_setopt_array($handle, $options);
        return $handle;
    }

    private function baseUrl($site)
    {
        $slug = $site === 'site2' ? 'boldreport_baseurl_site2' : 'boldreport_baseurl_site1';
        $url = $this->credential($slug);
        if ($url === '') {
            $url = 'https://xreport.dfos.co/reporting/api/site/' . $site;
        }
        return rtrim($url, '/');
    }

    private function credential($slug)
    {
        if ($this->credentials === null) {
            $this->credentials = $this->loadCredentials();
        }
        return trim((string) ($this->credentials[$slug] ?? ''));
    }

    private function loadCredentials()
    {
        $ci = &get_instance();
        $rows = $ci->db->select('slug, value')
            ->from('dfos_credentials')
            ->where('cred_type', 'bold_report')
            ->where('deleted_at', null)
            ->get()
            ->result();
        $map = [];
        foreach ($rows as $row) {
            $map[$row->slug] = (string) $row->value;
        }
        return $map;
    }

    private function caBundle()
    {
        $bundle = APPPATH . 'config/certs/xreport-ca-bundle.pem';
        if (is_readable($bundle)) {
            return $bundle;
        }
        $system = '/etc/ssl/certs/ca-certificates.crt';
        return is_readable($system) ? $system : '';
    }

    private function newUserPassword($site)
    {
        $slug = $site === 'site2' ? 'boldreport_user_password_site2' : 'boldreport_user_password';
        $password = $this->credential($slug);
        if ($password === '' && $site === 'site2') {
            $password = $this->credential('boldreport_user_password');
        }
        if ($password === '' && function_exists('env')) {
            $password = trim((string) env('XREPORT_USER_PASSWORD', ''));
        }
        if ($password !== '') {
            return $password;
        }
        return 'Dfos@123';
    }

    private function guid()
    {
        $bytes = random_bytes(16);
        $bytes[6] = chr(ord($bytes[6]) & 0x0f | 0x40);
        $bytes[8] = chr(ord($bytes[8]) & 0x3f | 0x80);
        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($bytes), 4));
    }
}
