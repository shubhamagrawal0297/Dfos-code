<?php
defined('BASEPATH') OR exit('No direct script access allowed');

//@mitesh@31082026#Announcements
class AnnouncementModel extends CI_Model
{
    protected $table = 'announcements';
    protected $views_table = 'announcement_views';
    protected $notDeleted = '0000-00-00 00:00:00';

    public function get_all($company_id, $filters = [])
    {
        $this->db->select("a.*, CONCAT(u.firstname, ' ', u.lastname) as created_by_name,
            (SELECT COUNT(*) FROM {$this->views_table} av WHERE av.announcement_id = a.id) as view_count");
        $this->db->from($this->table . ' a');
        $this->db->join('users u', 'u.user_id = a.created_by', 'left');
        $this->db->where('a.company_id', (int) $company_id);
        $this->db->where('a.deleted_at', $this->notDeleted);

        if (isset($filters['is_active']) && $filters['is_active'] !== '') {
            $this->db->where('a.is_active', (int) $filters['is_active']);
        }
        if (!empty($filters['search'])) {
            $this->db->like('a.title', $filters['search']);
        }
        if (!empty($filters['start_date'])) {
            $this->db->where('DATE(a.created_at) >=', $filters['start_date']);
        }
        if (!empty($filters['end_date'])) {
            $this->db->where('DATE(a.created_at) <=', $filters['end_date']);
        }

        $this->db->order_by('a.sort_order', 'ASC');
        $this->db->order_by('a.created_at', 'DESC');

        return $this->db->get()->result_array();
    }

    public function get_by_id($id, $company_id)
    {
        return $this->db->get_where($this->table, [
            'id' => (int) $id,
            'company_id' => (int) $company_id,
            'deleted_at' => $this->notDeleted
        ])->row_array();
    }

    public function create($data)
    {
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }

    public function update($id, $company_id, $data)
    {
        $data['updated_at'] = date('Y-m-d H:i:s');
        return $this->db
            ->where('id', (int) $id)
            ->where('company_id', (int) $company_id)
            ->update($this->table, $data);
    }

    public function soft_delete($id, $company_id, $updated_by = null)
    {
        return $this->db
            ->where('id', (int) $id)
            ->where('company_id', (int) $company_id)
            ->update($this->table, [
                'deleted_at' => date('Y-m-d H:i:s'),
                'updated_by' => $updated_by
            ]);
    }

    public function toggle_status($id, $company_id)
    {
        $current = $this->get_by_id($id, $company_id);
        if (!$current) {
            return false;
        }

        return $this->db
            ->where('id', (int) $id)
            ->where('company_id', (int) $company_id)
            ->update($this->table, [
                'is_active' => $current['is_active'] ? 0 : 1,
                'updated_at' => date('Y-m-d H:i:s')
            ]);
    }

    public function get_view_stats($announcement_id)
    {
        return $this->db
            ->select("av.*, CONCAT(u.firstname, ' ', u.lastname) as user_name, u.email as user_email")
            ->from($this->views_table . ' av')
            ->join('users u', 'u.user_id = av.user_id', 'left')
            ->where('av.announcement_id', (int) $announcement_id)
            ->order_by('av.viewed_at', 'DESC')
            ->get()
            ->result_array();
    }

    public function get_active_for_user($user_id, $user_role, $company_id, $options = [])
    {
        $now = date('Y-m-d H:i:s');
        $role = (string) $user_role;
        $scope = isset($options['scope']) ? $options['scope'] : 'all';
        $moduleId = isset($options['module_id']) ? (int) $options['module_id'] : 0;

        $this->db
            ->select('*')
            ->from($this->table)
            ->where('company_id', (int) $company_id)
            ->where('is_active', 1)
            ->where('deleted_at', $this->notDeleted)
            ->group_start()
                ->where('start_date IS NULL', null, false)
                ->or_where('start_date', '0000-00-00 00:00:00')
                ->or_where('start_date <=', $now)
            ->group_end()
            ->group_start()
                ->where('end_date IS NULL', null, false)
                ->or_where('end_date', '0000-00-00 00:00:00')
                ->or_where('end_date >=', $now)
            ->group_end()
            ->group_start()
                ->where('target_role', 'all')
                ->or_where('FIND_IN_SET(' . $this->db->escape($role) . ', target_role) > 0', null, false)
            ->group_end();

        $this->applyModuleScope($scope, $moduleId);

        $announcements = $this->db
            ->order_by('sort_order', 'ASC')
            ->get()
            ->result_array();

        $filtered = $this->filterByUserAndFrequency($announcements, (int) $user_id);
        $excludeIds = isset($options['exclude_ids']) && is_array($options['exclude_ids'])
            ? array_map('intval', $options['exclude_ids'])
            : [];
        if (empty($excludeIds)) {
            return $filtered;
        }

        return array_values(array_filter($filtered, function ($ann) use ($excludeIds) {
            return !in_array((int) $ann['id'], $excludeIds, true);
        }));
    }

    private function applyModuleScope($scope, $moduleId)
    {
        if ($scope === 'home') {
            $this->applyHomeModuleFilter();
            return;
        }
        if ($scope === 'current') {
            if ($moduleId < 1) {
                $this->applyHomeModuleFilter();
                return;
            }
            $this->db->group_start()
                ->where('module_ids IS NULL', null, false)
                ->or_where('module_ids', '')
                ->or_where('FIND_IN_SET(' . $moduleId . ', module_ids) > 0', null, false)
            ->group_end();
            return;
        }
        if ($scope === 'module') {
            if ($moduleId < 1) {
                $this->db->where('id', 0);
                return;
            }
            $this->db->where('FIND_IN_SET(' . $moduleId . ', module_ids) > 0', null, false);
        }
    }

    private function applyHomeModuleFilter()
    {
        $this->db->group_start()
            ->where('module_ids IS NULL', null, false)
            ->or_where('module_ids', '')
        ->group_end();
    }

    public function get_user_view($announcement_id, $user_id)
    {
        return $this->db->get_where($this->views_table, [
            'announcement_id' => (int) $announcement_id,
            'user_id' => (int) $user_id
        ])->row_array();
    }

    public function mark_viewed($announcement_id, $user_id, $action = 'seen')
    {
        $payload = [
            'action' => $action,
            'viewed_at' => date('Y-m-d H:i:s')
        ];
        $existing = $this->get_user_view($announcement_id, $user_id);
        if ($existing) {
            return $this->db->where([
                'announcement_id' => (int) $announcement_id,
                'user_id' => (int) $user_id
            ])->update($this->views_table, $payload);
        }

        $payload['announcement_id'] = (int) $announcement_id;
        $payload['user_id'] = (int) $user_id;
        return $this->db->insert($this->views_table, $payload);
    }

    private function filterByUserAndFrequency($announcements, $user_id)
    {
        $filtered = [];
        foreach ($announcements as $ann) {
            if (!$this->isUserTargeted($ann, $user_id)) {
                continue;
            }
            if (!$this->shouldShowByFrequency($ann, $user_id)) {
                continue;
            }
            $filtered[] = $ann;
        }
        return $filtered;
    }

    private function isUserTargeted($ann, $user_id)
    {
        if (empty($ann['target_user_ids'])) {
            return true;
        }
        $allowedIds = array_map('intval', array_map('trim', explode(',', $ann['target_user_ids'])));
        return in_array($user_id, $allowedIds, true);
    }

    private function shouldShowByFrequency($ann, $user_id)
    {
        $view = $this->get_user_view($ann['id'], $user_id);
        $frequency = $ann['show_frequency'];

        if ($frequency === 'always') {
            return true;
        }
        if (!$view) {
            return true;
        }
        if ($frequency === 'once') {
            return false;
        }
        if ($frequency === 'daily') {
            return date('Y-m-d', strtotime($view['viewed_at'])) !== date('Y-m-d');
        }
        if ($frequency === 'weekly') {
            return date('W-Y', strtotime($view['viewed_at'])) !== date('W-Y');
        }
        return true;
    }
}
