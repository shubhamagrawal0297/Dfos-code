<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

//@mitesh@31082026#Announcements
class AnnouncementController extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])) {
            redirect("login", 'refresh');
            die();
        }

        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $this->user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
        $this->company_id = $this->session->userdata('company_data')['company_id'];
        $this->load->model('AnnouncementModel', 'announcement');
        $this->load->library('form_validation');

        if ((int) $this->user_role !== 2) {
            $this->session->set_flashdata('error', 'Only company admin can access this page');
            redirect('admin/dashboard');
        }
    }

    public function index()
    {
        $filters = [
            'is_active' => $this->input->get('is_active'),
            'search' => $this->input->get('search'),
            'start_date' => $this->input->get('start_date'),
            'end_date' => $this->input->get('end_date'),
        ];

        $data['announcements'] = $this->announcement->get_all($this->company_id, $filters);
        $data['filters'] = $filters;
        $data['title'] = 'Announcements';
        $this->load->view('admin/settings/announcements/index', $data);
    }

    public function create()
    {
        $this->loadFormView('Add Announcement', [], site_url('admin/settings/announcements/store'));
    }

    public function store()
    {
        if (!$this->validateAnnouncementForm()) {
            $this->loadFormView('Add Announcement', [], site_url('admin/settings/announcements/store'));
            return;
        }

        $data = $this->collectFormData();
        $data['company_id'] = $this->company_id;
        $data['created_by'] = $this->user_id;
        $data['is_active'] = 0;
        $data['image'] = $this->handleImageUpload(null);
        $video = $this->resolveVideo(null);
        $data['video_url'] = $video['video_url'];
        $data['video_type'] = $video['video_type'];

        if ($this->needsImage($data) && empty($data['image'])) {
            $this->session->set_flashdata('error', 'Please upload an image for this announcement.');
            redirect('admin/settings/announcements/create');
            return;
        }
        if ($this->needsVideo($data) && empty($data['video_url'])) {
            $this->session->set_flashdata('error', 'Please upload a video or enter a video URL.');
            redirect('admin/settings/announcements/create');
            return;
        }

        $this->announcement->create($data);
        $this->session->set_flashdata('success', 'Announcement created successfully.');
        redirect('admin/settings/announcements');
    }

    public function edit($id)
    {
        $announcement = $this->announcement->get_by_id($id, $this->company_id);
        if (!$announcement) {
            $this->session->set_flashdata('error', 'Announcement not found.');
            redirect('admin/settings/announcements');
            return;
        }

        $this->loadFormView('Edit Announcement', $announcement, site_url('admin/settings/announcements/update/' . (int) $id));
    }

    public function update($id)
    {
        $announcement = $this->announcement->get_by_id($id, $this->company_id);
        if (!$announcement) {
            $this->session->set_flashdata('error', 'Announcement not found.');
            redirect('admin/settings/announcements');
            return;
        }

        if (!$this->validateAnnouncementForm()) {
            $this->loadFormView('Edit Announcement', $announcement, site_url('admin/settings/announcements/update/' . (int) $id));
            return;
        }

        $data = $this->collectFormData();
        $data['updated_by'] = $this->user_id;
        $uploaded = $this->handleImageUpload($announcement['image']);
        $data['image'] = $uploaded !== null ? $uploaded : $announcement['image'];
        $video = $this->resolveVideo($announcement['video_url']);
        $data['video_url'] = $video['video_url'];
        $data['video_type'] = $video['video_type'];

        if ($this->needsImage($data) && empty($data['image'])) {
            $this->session->set_flashdata('error', 'Please upload an image for this announcement.');
            redirect('admin/settings/announcements/edit/' . (int) $id);
            return;
        }
        if ($this->needsVideo($data) && empty($data['video_url'])) {
            $this->session->set_flashdata('error', 'Please upload a video or enter a video URL.');
            redirect('admin/settings/announcements/edit/' . (int) $id);
            return;
        }

        $this->announcement->update($id, $this->company_id, $data);
        $this->session->set_flashdata('success', 'Announcement updated successfully.');
        redirect('admin/settings/announcements');
    }

    public function delete($id)
    {
        $announcement = $this->announcement->get_by_id($id, $this->company_id);
        if (!$announcement) {
            $this->session->set_flashdata('error', 'Announcement not found.');
            redirect('admin/settings/announcements');
            return;
        }

        $this->announcement->soft_delete($id, $this->company_id, $this->user_id);
        $this->session->set_flashdata('success', 'Announcement deleted successfully.');
        redirect('admin/settings/announcements');
    }

    public function toggle_status()
    {
        $id = (int) $this->input->post('id');
        $updated = $this->announcement->toggle_status($id, $this->company_id);
        $row = $updated ? $this->announcement->get_by_id($id, $this->company_id) : null;

        echo json_encode([
            'status' => (bool) $updated,
            'new_value' => $row ? (int) $row['is_active'] : 0
        ]);
    }

    public function stats($id)
    {
        $announcement = $this->announcement->get_by_id($id, $this->company_id);
        if (!$announcement) {
            $this->session->set_flashdata('error', 'Announcement not found.');
            redirect('admin/settings/announcements');
            return;
        }

        $data['announcement'] = $announcement;
        $data['views'] = $this->announcement->get_view_stats($id);
        $data['title'] = 'Announcement Stats - ' . $announcement['title'];
        $this->load->view('admin/settings/announcements/stats', $data);
    }

    private function loadFormView($title, $announcement, $action)
    {
        $data['title'] = $title;
        $data['announcement'] = $announcement;
        $data['action'] = $action;
        $data['roles'] = $this->db
            ->select('role_id, role_name')
            ->from('user_role')
            ->where('role_id !=', 1)
            ->order_by('role_id', 'ASC')
            ->get()
            ->result();
        $data['users'] = $this->db
            ->select('user_id, firstname, lastname, email')
            ->from('users')
            ->where('company_id', (int) $this->company_id)
            ->where('deleted_at', '0000-00-00 00:00:00')
            ->where('user_status', 0)
            ->order_by('firstname', 'ASC')
            ->get()
            ->result();
        $this->load->view('admin/settings/announcements/form', $data);
    }

    private function validateAnnouncementForm()
    {
        $this->form_validation->set_rules('title', 'Title', 'required|max_length[255]');
        $this->form_validation->set_rules('show_frequency', 'Show Frequency', 'required');
        $this->form_validation->set_rules('popup_size', 'Popup Size', 'required');

        $contentTypes = $this->input->post('content_type');
        if (empty($contentTypes)) {
            $this->form_validation->set_rules('content_type[]', 'Content Type', 'required');
        }

        return $this->form_validation->run() !== false;
    }

    private function collectFormData()
    {
        $contentTypes = $this->input->post('content_type');
        $contentTypeStr = is_array($contentTypes) ? implode(',', $contentTypes) : (string) $contentTypes;
        $targetRoles = $this->input->post('target_role');
        $targetRoleStr = 'all';
        if (is_array($targetRoles) && !empty($targetRoles) && !in_array('all', $targetRoles, true)) {
            $targetRoleStr = implode(',', array_map('intval', $targetRoles));
        }

        $targetUsers = $this->input->post('target_user_ids');
        $targetUserIds = null;
        if (is_array($targetUsers) && !empty($targetUsers)) {
            $targetUserIds = implode(',', array_filter(array_map('intval', $targetUsers)));
            if ($targetUserIds === '') {
                $targetUserIds = null;
            }
        }

        return [
            'title' => $this->input->post('title'),
            'description' => $this->input->post('description'),
            'content_type' => $contentTypeStr,
            'popup_size' => $this->input->post('popup_size') ?: 'medium',
            'button_label' => $this->input->post('button_label') ?: 'Got it',
            'cta_label' => $this->input->post('cta_label'),
            'cta_url' => $this->input->post('cta_url'),
            'target_role' => $targetRoleStr,
            'target_user_ids' => $targetUserIds,
            'start_date' => $this->normalizeDateTime($this->input->post('start_date')),
            'end_date' => $this->normalizeDateTime($this->input->post('end_date')),
            'show_frequency' => $this->input->post('show_frequency') ?: 'once',
            'autoplay' => $this->input->post('autoplay') ? 1 : 0,
            'sort_order' => (int) $this->input->post('sort_order'),
        ];
    }

    private function handleImageUpload($existingImage)
    {
        if (empty($_FILES['image']['name'])) {
            return $existingImage;
        }

        $upload_path = IMAGES_UPLOAD_DISPLAY_PATH . 'announcements/';
        $filename = $this->ImageUpload->file_upload($upload_path, 'image');
        if ($filename === '') {
            return $existingImage;
        }

        if (!empty($existingImage) && file_exists($upload_path . $existingImage)) {
            unlink($upload_path . $existingImage);
        }

        return $filename;
    }

    private function resolveVideo($existingUrl)
    {
        $source = $this->input->post('video_source');
        if ($source === 'url') {
            return $this->resolveVideoFromUrl($existingUrl);
        }
        if ($source === 'file') {
            return $this->resolveVideoFromFile($existingUrl);
        }

        $postedUrl = trim((string) $this->input->post('video_url'));
        $uploaded = $this->handleVideoUpload();
        if ($uploaded !== '') {
            $this->deleteLocalVideo($existingUrl);
            return [
                'video_url' => $uploaded,
                'video_type' => 'mp4'
            ];
        }
        if ($postedUrl !== '') {
            if ($this->isLocalVideoFile($existingUrl) && $postedUrl !== $existingUrl) {
                $this->deleteLocalVideo($existingUrl);
            }
            return [
                'video_url' => $postedUrl,
                'video_type' => $this->detectVideoType($postedUrl)
            ];
        }
        if ($this->isLocalVideoFile($existingUrl)) {
            return [
                'video_url' => $existingUrl,
                'video_type' => $this->detectVideoType($existingUrl)
            ];
        }

        return [
            'video_url' => null,
            'video_type' => 'none'
        ];
    }

    private function resolveVideoFromUrl($existingUrl)
    {
        $postedUrl = trim((string) $this->input->post('video_url'));
        $this->deleteLocalVideo($existingUrl);
        if ($postedUrl === '') {
            return [
                'video_url' => null,
                'video_type' => 'none'
            ];
        }

        return [
            'video_url' => $postedUrl,
            'video_type' => $this->detectVideoType($postedUrl)
        ];
    }

    private function resolveVideoFromFile($existingUrl)
    {
        $uploaded = $this->handleVideoUpload();
        if ($uploaded !== '') {
            $this->deleteLocalVideo($existingUrl);
            return [
                'video_url' => $uploaded,
                'video_type' => 'mp4'
            ];
        }
        if ($this->isLocalVideoFile($existingUrl)) {
            return [
                'video_url' => $existingUrl,
                'video_type' => $this->detectVideoType($existingUrl)
            ];
        }

        return [
            'video_url' => null,
            'video_type' => 'none'
        ];
    }

    private function handleVideoUpload()
    {
        if (empty($_FILES['video_file']['name'])) {
            return '';
        }

        $upload_path = IMAGES_UPLOAD_DISPLAY_PATH . 'announcements/';
        return $this->ImageUpload->file_upload($upload_path, 'video_file');
    }

    private function deleteLocalVideo($videoUrl)
    {
        if (!$this->isLocalVideoFile($videoUrl)) {
            return;
        }
        $path = IMAGES_UPLOAD_DISPLAY_PATH . 'announcements/' . basename($videoUrl);
        if (file_exists($path)) {
            unlink($path);
        }
    }

    private function isLocalVideoFile($videoUrl)
    {
        if ($videoUrl === null || $videoUrl === '') {
            return false;
        }
        return strpos($videoUrl, 'http://') !== 0 && strpos($videoUrl, 'https://') !== 0;
    }

    private function detectVideoType($videoUrl)
    {
        if ($videoUrl === '' || $videoUrl === null) {
            return 'none';
        }
        $url = strtolower($videoUrl);
        if (strpos($url, 'youtube') !== false || strpos($url, 'youtu.be') !== false) {
            return 'youtube';
        }
        if (strpos($url, 'vimeo') !== false) {
            return 'vimeo';
        }
        return 'mp4';
    }

    private function normalizeDateTime($value)
    {
        if (empty($value)) {
            return null;
        }
        $value = str_replace('T', ' ', $value);
        $ts = strtotime($value);
        return $ts ? date('Y-m-d H:i:s', $ts) : null;
    }

    private function needsImage($data)
    {
        return $this->hasContentType($data, 'image');
    }

    private function needsVideo($data)
    {
        return $this->hasContentType($data, 'video');
    }

    private function hasContentType($data, $type)
    {
        $types = array_map('trim', explode(',', (string) ($data['content_type'] ?? '')));
        return in_array($type, $types, true);
    }
}
