<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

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

        $rows = $this->announcement->get_all($this->company_id, $filters);
        $rows = $this->attachModuleLabels($rows);
        $rows = $this->attachRoleLabels($rows);
        $data['announcements'] = $rows;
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
        $data['pdf'] = $this->handlePdfUpload(null);
        $video = $this->resolveVideo(null);
        $data['video_url'] = $video['video_url'];
        $data['video_type'] = $video['video_type'];

        $mediaError = $this->missingMediaMessage($data);
        if ($mediaError !== null) {
            $this->session->set_flashdata('error', $mediaError);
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
        $uploadedPdf = $this->handlePdfUpload($announcement['pdf'] ?? null);
        $data['pdf'] = $uploadedPdf !== null ? $uploadedPdf : ($announcement['pdf'] ?? null);
        $video = $this->resolveVideo($announcement['video_url']);
        $data['video_url'] = $video['video_url'];
        $data['video_type'] = $video['video_type'];

        $mediaError = $this->missingMediaMessage($data);
        if ($mediaError !== null) {
            $this->session->set_flashdata('error', $mediaError);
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
        #ActivityLog-start @Nilesh@05112026 Settings > Announcement delete
        $logData = [
            "action" => "delete",
            "table_name" => "announcements",
            "table_id" => $id,
            "log_type" => 'announcement_delete',
            "additional_data" => "Settings > Announcement delete, id = " . $id,
            "existing_entry" => null
        ];
        $this->ActivityLogModel->log_activity($logData);
        #ActivityLog-end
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

    private function attachModuleLabels($announcements)
    {
        $moduleIds = $this->collectModuleIds($announcements);
        $names = $this->moduleNamesById($moduleIds);

        foreach ($announcements as &$row) {
            $row['module_names'] = $this->labelsForModuleIds($row['module_ids'] ?? '', $names);
        }
        unset($row);

        return $announcements;
    }

    private function attachRoleLabels($announcements)
    {
        $roleIds = [];
        foreach ($announcements as $row) {
            foreach ($this->parseIdList($row['target_role'] ?? '') as $id) {
                $roleIds[$id] = $id;
            }
        }
        $names = $this->roleNamesById(array_values($roleIds));

        foreach ($announcements as &$row) {
            $row['target_role_label'] = $this->labelForTargetRole($row['target_role'] ?? '', $names);
        }
        unset($row);

        return $announcements;
    }

    private function roleNamesById($roleIds)
    {
        if (empty($roleIds)) {
            return [];
        }
        $rows = $this->db
            ->select('role_id, role_name')
            ->from('user_role')
            ->where_in('role_id', $roleIds)
            ->get()
            ->result();
        $names = [];
        foreach ($rows as $row) {
            $names[(int) $row->role_id] = $row->role_name;
        }
        return $names;
    }

    private function labelForTargetRole($targetRole, $names)
    {
        $value = strtolower(trim((string) $targetRole));
        if ($value === '' || $value === 'all') {
            return 'All Roles';
        }
        $labels = [];
        foreach ($this->parseIdList($targetRole) as $id) {
            $labels[] = isset($names[$id]) ? $names[$id] : ('Role ' . $id);
        }
        return empty($labels) ? 'All Roles' : implode(', ', $labels);
    }

    private function collectModuleIds($announcements)
    {
        $ids = [];
        foreach ($announcements as $row) {
            foreach ($this->parseIdList($row['module_ids'] ?? '') as $id) {
                $ids[$id] = $id;
            }
        }
        return array_values($ids);
    }

    private function moduleNamesById($moduleIds)
    {
        if (empty($moduleIds)) {
            return [];
        }
        $rows = $this->db
            ->select('module_id, module_name')
            ->from('modules')
            ->where_in('module_id', $moduleIds)
            ->get()
            ->result();
        $names = [];
        foreach ($rows as $row) {
            $names[(int) $row->module_id] = $row->module_name;
        }
        return $names;
    }

    private function labelsForModuleIds($moduleIds, $names)
    {
        $labels = [];
        foreach ($this->parseIdList($moduleIds) as $id) {
            $labels[] = isset($names[$id]) ? $names[$id] : ('ID: ' . $id);
        }
        return $labels;
    }

    private function parseIdList($value)
    {
        if ($value === null || $value === '') {
            return [];
        }
        $ids = [];
        foreach (explode(',', (string) $value) as $item) {
            $id = (int) trim($item);
            if ($id > 0) {
                $ids[] = $id;
            }
        }
        return $ids;
    }

    public function users()
    {
        $roles = $this->normalizeFilterList($this->input->get('role'));
        $designations = $this->normalizeFilterList($this->input->get('designation'));
        $departments = $this->normalizeFilterList($this->input->get('department'));
        $search = trim((string) $this->input->get('search'));

        $this->db
            ->select('u.user_id, u.firstname, u.lastname, u.email, u.user_role, u.user_designation, u.department, ur.role_name')
            ->from('users u')
            ->join('user_role ur', 'ur.role_id = u.user_role', 'left')
            ->where('u.company_id', (int) $this->company_id)
            ->where('u.deleted_at', '0000-00-00 00:00:00')
            ->where('u.user_status', 0);

        if (!empty($roles)) {
            $this->db->where_in('u.user_role', $roles);
        }
        if (!empty($designations)) {
            $this->db->where_in('u.user_designation', $designations);
        }
        if (!empty($departments)) {
            $this->db->where_in('u.department', $departments);
        }
        if ($search !== '') {
            $this->db->group_start()
                ->like('u.firstname', $search)
                ->or_like('u.lastname', $search)
                ->or_like('u.email', $search)
                ->or_like('u.user_id', $search)
            ->group_end();
        }

        $rows = $this->db->order_by('u.firstname', 'ASC')->get()->result();
        $users = [];
        foreach ($rows as $row) {
            $users[] = [
                'user_id' => (int) $row->user_id,
                'name' => trim($row->firstname . ' ' . $row->lastname),
                'email' => $row->email,
                'role_id' => (int) $row->user_role,
                'role_name' => $row->role_name ?: '',
                'designation' => $row->user_designation ?: '',
                'department' => $row->department ?: '',
            ];
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode(['users' => $users]));
    }

    public function modules()
    {
        $types = $this->normalizeFilterList($this->input->get('module_type'));
        $statuses = $this->normalizeFilterList($this->input->get('status'));
        $search = trim((string) $this->input->get('search'));
        $typeLabels = $this->moduleTypeLabelMap();

        $this->db
            ->select('module_id, module_name, module_type, module_status')
            ->from('modules')
            ->where('company_id', (int) $this->company_id)
            ->where('deleted_at', '0000-00-00 00:00:00');

        if (!empty($types)) {
            $this->db->where_in('module_type', $types);
        }
        if (!empty($statuses)) {
            $this->db->where_in('module_status', array_map('intval', $statuses));
        }
        if ($search !== '') {
            $this->db->group_start()
                ->like('module_name', $search)
                ->or_like('module_id', $search)
                ->or_like('module_type', $search)
            ->group_end();
        }

        $rows = $this->db->order_by('module_name', 'ASC')->get()->result();
        $modules = [];
        foreach ($rows as $row) {
            $type = (string) $row->module_type;
            $status = (int) $row->module_status;
            $modules[] = [
                'module_id' => (int) $row->module_id,
                'module_name' => $row->module_name,
                'module_type' => $type,
                'module_type_label' => isset($typeLabels[$type]) ? $typeLabels[$type] : $type,
                'status' => $status,
                'status_label' => $status === 0 ? 'Active' : 'Inactive',
            ];
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode(['modules' => $modules]));
    }

    private function moduleTypeLabelMap()
    {
        $labels = [];
        $rows = $this->db
            ->select('module_name, display_module_name')
            ->from('module_static')
            ->where('deleted_at', '0000-00-00 00:00:00')
            ->order_by('ms_id', 'DESC')
            ->get()
            ->result();
        foreach ($rows as $row) {
            if (isset($labels[$row->module_name])) {
                continue;
            }
            $labels[$row->module_name] = $row->display_module_name !== '' && $row->display_module_name !== null
                ? $row->display_module_name
                : $row->module_name;
        }
        return $labels;
    }

    private function moduleTypesForFilter()
    {
        $types = [];
        foreach ($this->moduleTypeLabelMap() as $name => $label) {
            $types[] = (object) [
                'module_name' => $name,
                'display_module_name' => $label,
            ];
        }
        usort($types, function ($a, $b) {
            return strcasecmp($a->display_module_name, $b->display_module_name);
        });
        return $types;
    }

    private function distinctUserField($field)
    {
        return $this->db
            ->select($field)
            ->distinct()
            ->from('users')
            ->where('company_id', (int) $this->company_id)
            ->where('deleted_at', '0000-00-00 00:00:00')
            ->where('user_status', 0)
            ->where($field . ' IS NOT NULL', null, false)
            ->where($field . ' !=', '')
            ->order_by($field, 'ASC')
            ->get()
            ->result();
    }

    private function normalizeFilterList($value)
    {
        if ($value === null || $value === '') {
            return [];
        }
        if (!is_array($value)) {
            $value = explode(',', (string) $value);
        }
        $items = [];
        foreach ($value as $item) {
            $item = trim((string) $item);
            if ($item !== '') {
                $items[] = $item;
            }
        }
        return $items;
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
            ->select('user_id, firstname, lastname, email, user_role, user_designation, department')
            ->from('users')
            ->where('company_id', (int) $this->company_id)
            ->where('deleted_at', '0000-00-00 00:00:00')
            ->where('user_status', 0)
            ->order_by('firstname', 'ASC')
            ->get()
            ->result();
        $data['modules'] = $this->db
            ->select('module_id, module_name')
            ->from('modules')
            ->where('company_id', (int) $this->company_id)
            ->where('deleted_at', '0000-00-00 00:00:00')
            ->order_by('module_name', 'ASC')
            ->get()
            ->result();
        $data['designations'] = $this->distinctUserField('user_designation');
        $data['departments'] = $this->distinctUserField('department');
        $data['moduleTypes'] = $this->moduleTypesForFilter();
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
        $targetUserIds = $this->csvIds($targetUsers);
        $moduleIds = $this->csvIds($this->input->post('module_ids'));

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
            'module_ids' => $moduleIds,
            'start_date' => $this->normalizeDateTime($this->input->post('start_date')),
            'end_date' => $this->normalizeDateTime($this->input->post('end_date')),
            'show_frequency' => $this->input->post('show_frequency') ?: 'once',
            'autoplay' => $this->input->post('autoplay') ? 1 : 0,
            'sort_order' => (int) $this->input->post('sort_order'),
        ];
    }

    private function csvIds($values)
    {
        if (!is_array($values) || empty($values)) {
            return null;
        }
        $ids = implode(',', array_filter(array_map('intval', $values)));
        return $ids === '' ? null : $ids;
    }

    private function handleImageUpload($existingImage)
    {
        return $this->handleNamedFileUpload('image', $existingImage);
    }

    private function handlePdfUpload($existingPdf)
    {
        return $this->handleNamedFileUpload('pdf', $existingPdf);
    }

    private function handleNamedFileUpload($field, $existingFile)
    {
        if (empty($_FILES[$field]['name'])) {
            return $existingFile;
        }

        $upload_path = IMAGES_UPLOAD_DISPLAY_PATH . 'announcements/';
        $filename = $this->ImageUpload->file_upload($upload_path, $field);
        if ($filename === '') {
            return $existingFile;
        }

        if (!empty($existingFile) && file_exists($upload_path . $existingFile)) {
            unlink($upload_path . $existingFile);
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

    private function needsPdf($data)
    {
        return $this->hasContentType($data, 'pdf');
    }

    private function needsVideo($data)
    {
        return $this->hasContentType($data, 'video');
    }

    private function missingMediaMessage($data)
    {
        if ($this->needsImage($data) && empty($data['image'])) {
            return 'Please upload an image for this announcement.';
        }
        if ($this->needsPdf($data) && empty($data['pdf'])) {
            return 'Please upload a PDF for this announcement.';
        }
        if ($this->needsVideo($data) && empty($data['video_url'])) {
            return 'Please upload a video or enter a video URL.';
        }
        return null;
    }

    private function hasContentType($data, $type)
    {
        $types = array_map('trim', explode(',', (string) ($data['content_type'] ?? '')));
        return in_array($type, $types, true);
    }
}
