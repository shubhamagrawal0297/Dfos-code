

<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class SetupInfraNewController extends CI_Controller {

    function __construct()
	{
		parent::__construct();
		$this->data = array();
		$this->load->model('Sitefunction');
		$this->load->model('PlantModel');
		$this->load->model('User');
        $this->load->model('DepartmentModel');
        //vipin@10july2023
        $this->load->model('LocationModel');
        $this->load->model('LineModel');
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])){
            redirect("login",'refresh');die();
        }
        $this->company_id = $this->session->userdata("company_data")['company_id'];
	}

    public function setupInfraView(){
        $this->UrlAccessModel->canAcessSetupInfra();//@mitesh@27112024#brokenaccesscontrol
        $this->data['company_name'] = $this->session->userdata("company_data")['company_name'];
        $this->data['site_list'] = $this->getSiteListNew();
        $this->data['plantadmins'] = $this->User->getPlantAdmins($this->company_id);
        // echo "<pre>";print_r($this->data);exit();
        $this->load->view('settings/infra/setup_infra_new',$this->data);
	}

    public function getSiteListNew(){
        $this->db->select('site_id, site_name, deleted_at');
        $this->db->where("company_id", $this->company_id);
        $this->db->where("deleted_at", "0000-00-00 00:00:00");
        $this->db->order_by("created_at", "Asc");
        $res = $this->db->get("sites");
        if ($res->num_rows() > 0) {
           return $res->result(); // Correctly return the result as JSON
        }
    }
    public function getPlantListNew($site_id)
    {
        $this->UrlAccessModel->canAcessSetupInfra();//@mitesh@27112024#brokenaccesscontrol

        $this->db->select('plant_id, plant_name, deleted_at,is_tracking_allowed');
        $this->db->where("site_id", $site_id);
        $this->db->where("deleted_at", "0000-00-00 00:00:00");
        $this->db->order_by("created_at", "DESC");
        $res = $this->db->get("plants");
        
        if ($res->num_rows() > 0) {
            echo json_encode($res->result()); // Correctly return the result as JSON
        } else {
            echo json_encode([]); // Return an empty array if no results are found
        }
    }

    public function getDepartmentListNew($plant_id)
    {
        $this->UrlAccessModel->canAcessSetupInfra();//@mitesh@27112024#brokenaccesscontrol

        $this->db->select('department_id, plant_id, department_name, deleted_at');
        $this->db->where("plant_id", $plant_id);
        $this->db->where("deleted_at", "0000-00-00 00:00:00");
        $res = $this->db->get("departments");
        
        if ($res->num_rows() > 0) {
            echo json_encode($res->result()); // Correctly return the result as JSON
        } else {
            echo json_encode([]); // Return an empty array if no results are found
        }
    }

    public function getLineListNew($department_id)
    {
        $this->UrlAccessModel->canAcessSetupInfra();//@mitesh@27112024#brokenaccesscontrol

        $this->db->select('line_id, department_id, line_name, deleted_at');
        $this->db->where("department_id", $department_id);
        $this->db->where("deleted_at", "0000-00-00 00:00:00");
        $res = $this->db->get("lines");
        
        if ($res->num_rows() > 0) {
            echo json_encode($res->result()); // Correctly return the result as JSON
        } else {
            echo json_encode([]); // Return an empty array if no results are found
        }
    }

    public function getLocationMapLine($line_id)
    {
        $this->UrlAccessModel->canAcessSetupInfra();//@mitesh@27112024#brokenaccesscontrol

        $result = array();
        if($line_id){
            // @maulik@19122024 - ## add check for prevent deleted locations
            $result = $this->db->select('l.location_id,l.location_name')->join('locations l','l.location_id = mm.location_id')->where('mm.line_id',$line_id)->where('l.deleted_at', '0000-00-00 00:00:00')->group_by('mm.location_id')->get('machine_maps mm')->result();
            if($result){
                echo json_encode($result);
            } else {
                echo json_encode([]);
            }
        }
    }

    public function getSiteData($site_id)
    {
        $this->db->select('site_id, site_name, deleted_at');
        $this->db->where("site_id", $site_id);
        $this->db->where("deleted_at", "0000-00-00 00:00:00");
        $res = $this->db->get("sites");
        
        if ($res->num_rows() > 0) {
            echo json_encode($res->result()); // Correctly return the result as JSON
        }
    }

    public function getPlantData($plant_id)
    {
        $this->db->select('plant_id, site_id, plant_name, is_tracking_allowed, deleted_at');
        $this->db->where("plant_id", $plant_id);
        $this->db->where("deleted_at", "0000-00-00 00:00:00");
        $res = $this->db->get("plants");
        
        if ($res->num_rows() > 0) {
            echo json_encode($res->result()); // Correctly return the result as JSON
        }
    }

    public function getDeptData($department_id)
    {
        $this->db->select('department_id, plant_id, department_name, deleted_at');
        $this->db->where("department_id", $department_id);
        $this->db->where("deleted_at", "0000-00-00 00:00:00");
        $res = $this->db->get("departments");
        
        if ($res->num_rows() > 0) {
            echo json_encode($res->result()); // Correctly return the result as JSON
        }
    }

    public function getLineData($line_id)
    {
        $this->db->select('department_id, line_id, line_name, deleted_at');
        $this->db->where("line_id", $line_id);
        $this->db->where("deleted_at", "0000-00-00 00:00:00");
        $res = $this->db->get("lines");
        
        if ($res->num_rows() > 0) {
            echo json_encode($res->result()); // Correctly return the result as JSON
        }
    }
    
}