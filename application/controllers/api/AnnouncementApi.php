<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

//@mitesh@31082026#Announcements
class AnnouncementApi extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('AnnouncementModel', 'announcement');
    }

    public function pending()
    {
        $user = $this->currentUser();
        if (!$user) {
            $this->jsonOut(['error' => 'Unauthorized'], 401);
            return;
        }

        $resolved = $this->resolveScope();
        $rows = $this->announcement->get_active_for_user(
            $user['user_id'],
            $user['user_role'],
            $user['company_id'],
            [
                'scope' => $resolved['scope'],
                'module_id' => $resolved['module_id'],
                'exclude_ids' => announcement_auto_shown_ids(),
            ]
        );

        $this->jsonOut($this->formatRows($rows));
    }

    public function list_items()
    {
        $user = $this->currentUser();
        if (!$user) {
            $this->jsonOut(['error' => 'Unauthorized'], 401);
            return;
        }

        $resolved = $this->resolveScope();
        $rows = $this->announcement->get_active_for_user(
            $user['user_id'],
            $user['user_role'],
            $user['company_id'],
            [
                'scope' => $resolved['scope'],
                'module_id' => $resolved['module_id'],
            ]
        );

        $this->jsonOut($this->formatRows($rows));
    }

    public function remember()
    {
        $user = $this->currentUser();
        $payload = $this->readJsonPayload();
        $announcementId = $this->input->post('announcement_id') ?: ($payload['announcement_id'] ?? null);
        if (!$user || !$announcementId) {
            $this->jsonOut(['success' => false, 'error' => 'Missing data']);
            return;
        }

        announcement_remember_shown($announcementId);
        $this->jsonOut(['success' => true]);
    }

    public function mark_viewed()
    {
        $user = $this->currentUser();
        $payload = $this->readJsonPayload();
        $announcementId = $this->input->post('announcement_id') ?: ($payload['announcement_id'] ?? null);
        $action = $this->input->post('action') ?: ($payload['action'] ?? 'seen');

        if (!$user || !$announcementId) {
            $this->jsonOut(['success' => false, 'error' => 'Missing data']);
            return;
        }

        $allowedActions = ['seen', 'skipped', 'clicked_cta'];
        if (!in_array($action, $allowedActions, true)) {
            $action = 'seen';
        }

        $this->announcement->mark_viewed($announcementId, $user['user_id'], $action);
        announcement_remember_shown($announcementId);
        $this->jsonOut(['success' => true]);
    }

    private function formatRows($announcements)
    {
        foreach ($announcements as &$ann) {
            $ann['image_url'] = '';
            if (!empty($ann['image'])) {
                $ann['image_url'] = site_url(IMAGES_UPLOAD_DISPLAY_PATH . 'announcements/' . $ann['image']);
            }
            $ann['pdf_url'] = '';
            if (!empty($ann['pdf'])) {
                $ann['pdf_url'] = site_url(IMAGES_UPLOAD_DISPLAY_PATH . 'announcements/' . basename($ann['pdf']));
            }
            $ann['content_type_arr'] = array_values(array_filter(array_map('trim', explode(',', (string) $ann['content_type']))));
            if (!empty($ann['video_url']) && strpos($ann['video_url'], 'http://') !== 0 && strpos($ann['video_url'], 'https://') !== 0) {
                $ann['video_url'] = site_url(IMAGES_UPLOAD_DISPLAY_PATH . 'announcements/' . basename($ann['video_url']));
            }
            unset($ann['type']);
            $ann['autoplay'] = (int) ($ann['autoplay'] ?? 0);
            $ann['is_module'] = !empty($ann['module_ids']);
        }
        unset($ann);

        return $announcements;
    }

    private function resolveScope()
    {
        $scope = $this->input->get('scope');
        $moduleId = (int) $this->input->get('module_id');
        if ($scope === 'home') {
            return ['scope' => 'home', 'module_id' => 0];
        }
        if ($moduleId < 1) {
            $moduleId = $this->sessionModuleId();
        }
        if ($moduleId > 0) {
            return ['scope' => 'current', 'module_id' => $moduleId];
        }
        return ['scope' => 'home', 'module_id' => 0];
    }

    private function sessionModuleId()
    {
        $session = $this->session->userdata('is_user_logged_in');
        if (!is_array($session)) {
            return 0;
        }
        return (int) ($session['module_id'] ?? 0);
    }

    private function currentUser()
    {
        $tokenUser = $this->userFromBearerToken();
        if ($tokenUser) {
            return $tokenUser;
        }

        $session = $this->session->userdata('is_user_logged_in');
        $company = $this->session->userdata('company_data');
        if (empty($session['USER_ID'])) {
            return null;
        }

        return [
            'user_id' => $session['USER_ID'],
            'user_role' => $session['USER_ROLE'],
            'company_id' => $company['company_id'] ?? 0,
        ];
    }

    private function userFromBearerToken()
    {
        $header = $this->authorizationHeader();
        if ($header === '') {
            return null;
        }

        $row = $this->findUserByAuthorization($header);
        if (!$row) {
            return null;
        }

        return [
            'user_id' => $row->user_id,
            'user_role' => $row->user_role,
            'company_id' => $row->company_id,
        ];
    }

    private function authorizationHeader()
    {
        $headers = $this->input->request_headers();
        if (!is_array($headers)) {
            return '';
        }
        foreach ($headers as $key => $value) {
            if (strtolower((string) $key) === 'authorization') {
                return trim((string) $value);
            }
        }
        return '';
    }

    private function findUserByAuthorization($header)
    {
        $tokens = [$header];
        if (stripos($header, 'Bearer ') === 0) {
            $stripped = trim(substr($header, 7));
            if ($stripped !== '' && $stripped !== $header) {
                $tokens[] = $stripped;
            }
        }

        $row = $this->db
            ->select('user_id, user_role, company_id')
            ->from('users')
            ->where_in('Authorization', $tokens)
            ->where('user_status', 0)
            ->where('deleted_at', '0000-00-00 00:00:00')
            ->get()
            ->row();

        return $row ?: null;
    }

    private function readJsonPayload()
    {
        $raw = file_get_contents('php://input');
        if ($raw === false || $raw === '') {
            return [];
        }
        $decoded = json_decode($raw, true);
        return is_array($decoded) ? $decoded : [];
    }

    private function jsonOut($data, $statusCode = 200)
    {
        $this->output
            ->set_status_header($statusCode)
            ->set_content_type('application/json')
            ->set_output(json_encode($data));
    }
}
