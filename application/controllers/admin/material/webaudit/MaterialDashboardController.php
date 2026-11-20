<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class MaterialDashboardController extends CI_Controller {
    
    public function __construct()
    {
        parent::__construct();
        $this->load->model('AuditDashModel');
        $this->load->model('MaterialModel');
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])){
            redirect("login",'refresh');die();
        }
        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $this->Authorization = $this->AuditDashModel->getUserAuthToken($this->user_id);
        $this->module_id = $this->session->userdata("is_user_logged_in")['module_id'];
    }
    
    public function MaterialLocationList()
    {   
        $url  = site_url()."api/v1/material/location/list?user_id=".$this->user_id."&module_id=".$this->module_id."&module_type=material_management";
        $data['location_list'] = $this->callAPI("GET",$url,"",$this->Authorization);
        $this->load->view('material/webaudit/material_location',$data);
    }

    public function MaterialList()
    {
        $location_id = $this->input->get("location_id");
        $url  = site_url()."api/v1/material/list?user_id=".$this->user_id."&location_id=".$location_id."&module_id=".$this->module_id;
        $data['material_list'] = $this->callAPI("GET",$url,"",$this->Authorization);
        $data['location_id'] = $location_id;
        $this->load->view('material/webaudit/material_list',$data);
    }

    public function MaterialStore()
    {
        $available_stock = $this->input->post("available_stock");
        $location_id = $this->input->post("location_id");
        if(!$available_stock || count($available_stock) == 0) {
            $this->session->set_flashdata('error', 'Please complete all fields.');
            redirect($_SERVER['HTTP_REFERER']);die();
        }

        $available_stock_array = array();
        if(count($available_stock) > 0){
            foreach ($available_stock as $key => $value) {
                if($value && $value !=''){
                    $ans_array = array();
                    $ans_array['available_stock_value'] = $value;
                    $ans_array['material_id'] = $key;
                    $available_stock_array[] = $ans_array;
                }
            }
        }

        $post_data = array("user_id"=>$this->user_id,"location_id"=>$location_id,"available_stock_json"=>json_encode($available_stock_array));
        $url  = site_url()."api/v1/material/stock/insert";
        $api_response = $this->callAPI("POST",$url,$post_data,$this->Authorization);
        $this->session->set_flashdata('success', 'Material inserted Successfully');
        if(!$api_response){
            $this->session->set_flashdata('error', 'Something went wrong.');
        }
        redirect($_SERVER['HTTP_REFERER']);
    }

    function callAPI($method, $url, $data,$token)
    {
        $curl = curl_init();
        switch ($method){

            case "POST":
                curl_setopt($curl, CURLOPT_POST, 1);
                if ($data)
                    curl_setopt($curl, CURLOPT_POSTFIELDS, $data);

                break;
            case "PUT":
                curl_setopt($curl, CURLOPT_CUSTOMREQUEST, "PUT");
                if ($data)
                    curl_setopt($curl, CURLOPT_POSTFIELDS, $data);                              
                break;
            default:
                if ($data)
                    $url = sprintf("%s?%s", $url, http_build_query($data));
        }
        // OPTIONS:
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_HTTPHEADER, array(
          'Authorization:'.$token,
          'Content-Type: multipart/form-data',
        ));
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($curl, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);

        // EXECUTE:
        $result = curl_exec($curl);

        if(!$result){die("Connection Failure");}
        curl_close($curl);

        if($result !=''){
            $result_data = json_decode($result);
            if(isset($result_data->status) && $result_data->status == 'success'){
                return $result_data->Root;
            }else{
                return array();
            }
        }else{
            return array();
        }
    }
}

?>