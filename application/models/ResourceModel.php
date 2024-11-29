<?php
Class ResourceModel extends CI_Model
{
    protected $table_plants = 'plants';
    protected $table_departments = 'departments';
    protected $table_locations = 'locations';
    protected $table_assets_manage_dashboard_images = 'assets_manage_dashboard_images';
    protected $table_assets_manage_dashboard_grid = 'assets_manage_dashboard_grid'; 
    protected $table_assets_manage_area_grid = 'assets_manage_area_grid';
    protected $table_assets_manage_area_grid_images = 'assets_manage_area_grid_images';
    protected $table_assets_manage_resources_grid = 'assets_manage_resources_grid';
    protected $table_assets_manage_resources_grid_images = 'assets_manage_resources_grid_images';
    
    function get_column($table)
    {
        $r = array();
        $q = $this->db->query('SHOW COLUMNS FROM ' . $table)->result_array();
        foreach ($q as $key => $value) {
            $r[$value['Field']] = "";
        }
        return $r;
    }
    public function gridUserWise($user_id = 0){
        $this->db->select('*');
        $this->db->from($this->table_assets_manage_dashboard_grid);
        $this->db->where('user_id',$user_id);
        $this->db->where('deleted_at','0000-00-00 00:00:00');
        $_result = $this->db->get()->result_array();
        return $_result;
    }
    public function getAreaGrid($user_id = 0){
        $this->db->select('*');
        $this->db->from($this->table_assets_manage_area_grid);
        $this->db->where('user_id',$user_id);
        $this->db->where('deleted_at','0000-00-00 00:00:00');
        $_result = $this->db->get()->result_array();
        return $_result;
    }
    public function getResourceGrid($grid_id = 0){
        $this->db->select('*');
        $this->db->from($this->table_assets_manage_resources_grid);
        $this->db->where('grid_id',$grid_id);
        $this->db->where('deleted_at','0000-00-00 00:00:00');
        $_result = $this->db->get()->row_array();
        return $_result;
    }
    public function addImages($post = array()){
        $content['status'] = 404;
        $path = IMAGES_UPLOAD_DISPLAY_PATH."dashboard/resources/";
        $this->load->library('upload');
        $this->load->library('image_lib');
        if (!empty($_FILES) && isset($_FILES['images'])) 
        {
            $image_count = count($_FILES['images']['name']);
            if ($image_count > 0 ) 
            {
                $file_config = array(
                    'upload_path' => $path,
                    'allowed_types' => 'jpg|png|jpeg',
                    'overwrite' => TRUE,
                    'max_size' => '204800',
                );
                if (!file_exists($path)) {
                    @mkdir($path);
                }
                for ($i = 0; $i < $image_count; $i++) 
                {
                    $file_config['file_name'] = md5(time() . rand());
                    $_FILES['Upload_Image']['name'] = $_FILES['images']['name'][$i];
                    $_FILES['Upload_Image']['type'] = $_FILES['images']['type'][$i];
                    $_FILES['Upload_Image']['tmp_name'] = $_FILES['images']['tmp_name'][$i];
                    $_FILES['Upload_Image']['error'] = $_FILES['images']['error'][$i];
                    $_FILES['Upload_Image']['size'] = $_FILES['images']['size'][$i];
                    $this->upload->initialize($file_config);
                    if ($this->upload->do_upload('Upload_Image')) {
                        $_dataArray = array();
                        $content['status'] = 200;
                        $upload_data = $this->upload->data();
                        $image_name = $upload_data['file_name'];
                        $_dataArray['grid_id'] = $post['grid_id'];
                        $_dataArray['name'] = (!empty($_FILES['images']['name'][$i]) ? $_FILES['images']['name'][$i] : '');
                        $_dataArray['image_name'] = $image_name;
                        $_dataArray['created_at'] = CURRENT_DATETIME;
                        $_dataArray['updated_at'] = CURRENT_DATETIME;
                        $this->db->insert($this->table_assets_manage_resources_grid_images,$_dataArray);
                    }
                }
            }
        }
        return $content;
    }
    public function getResourceGridList($user_id = 0){
        $this->db->select('*');
        $this->db->from($this->table_assets_manage_resources_grid);
        $this->db->where('user_id',$user_id);
        $this->db->where('deleted_at','0000-00-00 00:00:00');
        $_result = $this->db->get()->result();
        return $_result;
    }
    public function getImages($grid_id = 0){
        $this->db->select('*');
        $this->db->from($this->table_assets_manage_resources_grid_images);
        $this->db->where('grid_id',$grid_id);
        $this->db->where('deleted_at','0000-00-00 00:00:00');
        $this->db->order_by('img_id','DESC');
        $_result = $this->db->get()->result_array();
        foreach ($_result as $key => $row) {
            if(!empty($_result[$key]['image_name'])){
                $_result[$key]['image_name'] = site_url().IMAGES_UPLOAD_DISPLAY_PATH."dashboard/resources/".$row['image_name'];
            }
        }
        return $_result;
    }
    public function checkResourceExist($grid_area_id = 0, $area_id = 0){
        $this->db->select('*');
        $this->db->from($this->table_assets_manage_resources_grid);
        $this->db->where('resource_id',$area_id);
        $this->db->where('area_grid_id',$grid_area_id);
        $this->db->where('deleted_at','0000-00-00 00:00:00');
        $_result = $this->db->get()->row_array();
        return $_result;
    }
    public function deleteMultiple($ids, $table = '', $key = '', $isHard = true)
    {
        $content = array();
        $content['status'] = 400;
        $condition = $this->db->where("FIND_IN_SET($key,'$ids') !=", 0);
        if ($isHard) {
            $this->db->delete($table);
        } else {
            $this->db->update($table, array('deleted_at' => CURRENT_DATETIME));
        }
        if ($this->db->affected_rows() > 0) {
            $content['status'] = 200;
        }
        return $content;
    }
    public function getResourceList($area_id = 0){
        $this->db->select('*');
        $this->db->from($this->table_locations);
        $this->db->where('department_id',$area_id);
        $this->db->where('deleted_at','0000-00-00 00:00:00');
        $_result = $this->db->get()->result_array();
        return $_result;
    }
    public function getLocationListTagsTypeWise($department_id)
    {
        $module_type = $this->session->userdata("is_user_logged_in")['module_type'];
        $module_id = $this->session->userdata("is_user_logged_in")['module_id'];
        $company_id = $this->session->userdata('company_data')['company_id'];
        
        if(is_array($department_id) && $department_id){
            $department_id = implode(',', $department_id);
        }
        $res = $this->db->query("SELECT * from $this->table_locations where department_id IN ('".$department_id."') AND FIND_IN_SET('".$module_id."', resource_modules) AND deleted_at = '0000-00-00 00:00:00'");
        
        if ($res->num_rows() > 0)
        {
            return $res->result_array();
        }
        else
        {
            return false;
        }
    }

    function getResourceListFromModuleGroupID($module_group_id)
    {
        $this->db->select('*');
        //$this->db->from($this->table_locations);
        $this->db->where('FIND_IN_SET("'.$module_group_id.'", `module_group_id`)');
        $this->db->where('deleted_at','0000-00-00 00:00:00');
        $res = $this->db->get($this->table_locations);
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return array();
        }
    }

    function getResourceModuleFromLocation($resource_id)
    {
        $this->db->select('resource_modules');
        $this->db->where('location_id', $resource_id);
        $this->db->where('deleted_at','0000-00-00 00:00:00');
        $res = $this->db->get($this->table_locations);

        if ($res->num_rows() > 0){
            $resource_modules = $res->row()->resource_modules;

            if($resource_modules){
                $modulearray = explode(',', $resource_modules);

                

                $this->db->where_in("module_id",$modulearray);
                $this->db->select('*');
                $module_list = $this->db->get('modules');

                //echo $this->db->last_query();die();
                
                if ($module_list->num_rows() > 0)
                {
                    return $module_list->result();
                }
                else
                {
                    return false;
                }
            }
        } else {
            return array();
        }

    }
}

?>