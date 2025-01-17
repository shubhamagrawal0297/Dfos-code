<?php
Class ImagesModel extends CI_Model
{
    protected $table_plants = 'plants';
    protected $table_assets_manage_dashboard_images = 'assets_manage_dashboard_images';
    protected $table_assets_manage_dashboard_grid = 'assets_manage_dashboard_grid'; 

    public function getImages($plant_id = 0){
        $this->db->select('image_id,site_id,plant_id,department_id,name,image_name,created_at');
        $this->db->from($this->table_assets_manage_dashboard_images);
        $this->db->where('plant_id',$plant_id);
        $this->db->where('deleted_at','0000-00-00 00:00:00');
        $this->db->order_by('image_id','DESC');
        $_result = $this->db->get()->result_array();
        foreach ($_result as $key => $row) {
            if(!empty($_result[$key]['image_name'])){
                $_result[$key]['image_name'] = site_url().IMAGES_UPLOAD_DISPLAY_PATH."dashboard/images/".$row['image_name'];
            }
        }
        return $_result;
    }
    public function getImagesUserWise($comp_ld = 0){
        $this->db->select('image_id,plant_id,name,image_name,created_at');
        $this->db->from($this->table_assets_manage_dashboard_images);
        $this->db->where('user_id',$comp_ld);
        $this->db->where('deleted_at','0000-00-00 00:00:00');
        $this->db->order_by('image_id','DESC');
        $_result = $this->db->get()->result_array();
        foreach ($_result as $key => $row) {
            if(!empty($_result[$key]['image_name'])){
                $_result[$key]['image_name'] = site_url().IMAGES_UPLOAD_DISPLAY_PATH."dashboard/images/".$row['image_name'];
            }
        }
        return $_result;
    }
    public function dashboard_grid($plant_id = 0){
        $this->db->select('grid_id,num_rows,num_cols');
        $this->db->from($this->table_assets_manage_dashboard_grid);
        $this->db->where('plant_id',$plant_id);
        $this->db->where('deleted_at','0000-00-00 00:00:00');
        $_result = $this->db->get()->row_array();
        return $_result;
    }

    function get_column($table)
    {
        $r = array();
        $q = $this->db->query('SHOW COLUMNS FROM ' . $table)->result_array();
        foreach ($q as $key => $value) {
            $r[$value['Field']] = "";
        }
        return $r;
    }

    function getNameWiseImage($name = ''){

        $PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
        
        $this->db->select('image_id,department_id,name,image_name,created_at');
        $this->db->from($this->table_assets_manage_dashboard_images);
        $this->db->where('plant_id',$PLANT_ID);
        $this->db->like('name',$name);
        $this->db->where('deleted_at','0000-00-00 00:00:00');
        $_result = $this->db->get()->row_array();
        if(!empty($_result['image_name'])){
            $_result['image_name'] = site_url().IMAGES_UPLOAD_DISPLAY_PATH."dashboard/images/".$_result['image_name'];
        }
        return $_result;
    }
    function getGridWiseImages($name = '',$site_id = 0, $plant_id = 0){


        $this->db->select('image_id,department_id,name,image_name,created_at');
        $this->db->from($this->table_assets_manage_dashboard_images);
        $this->db->like('name',$name);
        $this->db->where('site_id',$site_id);
        $this->db->where('plant_id',$plant_id);
        $this->db->where('deleted_at','0000-00-00 00:00:00');
        $_result = $this->db->get()->row_array();
        if(!empty($_result['image_name'])){
            $_result['image_name'] = site_url().IMAGES_UPLOAD_DISPLAY_PATH."dashboard/images/".$_result['image_name'];
        }
        return $_result;
    }
    public function addImages($post = array()){

        $content['status'] = 404;
        $path = IMAGES_UPLOAD_DISPLAY_PATH."dashboard/images/";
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
                        $content['status'] = 200;
                        $upload_data = $this->upload->data();
                        $image_name = $upload_data['file_name'];
                        $_dataArray = array();
                        $_dataArray['image_name'] = $image_name;
                        $_dataArray['user_id'] = $post['user_id'];
                        $_dataArray['site_id'] = $post['site_id'];
                        $_dataArray['plant_id'] = $post['plant_id'];
                        $_dataArray['name'] = (!empty($_FILES['images']['name'][$i]) ? $_FILES['images']['name'][$i] : '');
                        $_dataArray['updated_at'] = CURRENT_DATETIME;
                        $_dataArray['created_at'] = CURRENT_DATETIME;
                        $this->Sitefunction->insertData("assets_manage_dashboard_images",$_dataArray);
                    }
                }
            }
        }
        return $content;
    }
    public function checkGridExiest($post = array()){
        $this->db->select('*');
        $this->db->from($this->table_assets_manage_dashboard_grid);
        $this->db->where('plant_id',$post['plant_id']);
        $this->db->where('site_id',$post['site_id']);
        $this->db->where('deleted_at','0000-00-00 00:00:00');
        $_result = $this->db->get()->row();
        return $_result;
    }

    public function gridUserWise($user_id = 0){
        $this->db->select('*');
        $this->db->from($this->table_assets_manage_dashboard_grid);
        $this->db->where('user_id',$user_id);
        $this->db->where('deleted_at','0000-00-00 00:00:00');
        $_result = $this->db->get()->result_array();
        return $_result;
    }
    
    public function getPlantList($site_id)
    {
        $this->db->select('*');
        $this->db->where("site_id",$site_id);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $res = $this->db->get($this->table_plants);
           
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return false;
        }
    }
    public function checkPlantExiets($site_id,$plant_id){
        $this->db->select('*');
        $this->db->from($this->table_assets_manage_dashboard_grid);
        $this->db->where('plant_id',$plant_id);
        $this->db->where('site_id',$site_id);
        $this->db->where('deleted_at','0000-00-00 00:00:00');
        $_result = $this->db->get()->row();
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
    public function gridIdWise($grid_id = 0){
        $this->db->select('*');
        $this->db->from($this->table_assets_manage_dashboard_grid);
        $this->db->where('grid_id',$grid_id);
        $this->db->where('deleted_at','0000-00-00 00:00:00');
        $_result = $this->db->get()->row_array();
        return $_result;
    }

}

?>