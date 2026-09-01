<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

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

        if (!consume_announcement_popup()) {
            $this->jsonOut([]);
            return;
        }

        $announcements = $this->announcement->get_active_for_user(
            $user['user_id'],
            $user['user_role'],
            $user['company_id']
        );

        foreach ($announcements as &$ann) {
            $ann['image_url'] = '';
            if (!empty($ann['image'])) {
                $ann['image_url'] = site_url(IMAGES_UPLOAD_DISPLAY_PATH . 'announcements/' . $ann['image']);
            }
            $ann['content_type_arr'] = array_values(array_filter(array_map('trim', explode(',', (string) $ann['content_type']))));
            if (!empty($ann['video_url']) && strpos($ann['video_url'], 'http://') !== 0 && strpos($ann['video_url'], 'https://') !== 0) {
                $ann['video_url'] = site_url(IMAGES_UPLOAD_DISPLAY_PATH . 'announcements/' . basename($ann['video_url']));
            }
            unset($ann['type']);
            $ann['autoplay'] = (int) ($ann['autoplay'] ?? 0);
            $this->announcement->mark_viewed($ann['id'], $user['user_id'], 'seen');
        }
        unset($ann);

        $this->jsonOut($announcements);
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
        $this->jsonOut(['success' => true]);
    }

    private function currentUser()
    {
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
