<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}
class MaterialSKUController extends CI_Controller {

    public function __construct()
    {
        // error_reporting(E_ALL);
        // ini_set('display_errors', '1');
        parent::__construct();
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID']))
        {
            redirect("login",'refresh');
            die();
        }
        $this->load->model('Sitefunction');
        $this->load->model('User');
        $this->load->model('LocationModel');
        $this->load->model('DigitalTwinModel');
        $this->load->model('ImageUpload');
        $this->load->model('MaterialModel');
        $this->load->model("ModuleModel");
        $this->load->model("AuditDashModel");
        $this->load->model("ReportColumnDynamicModel");


        
        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $this->module_id = $this->session->userdata("is_user_logged_in")['module_id'];
        $this->company_id = $this->session->userdata('company_data')['company_id'];
        $this->Authorization = $this->AuditDashModel->getUserAuthToken($this->user_id);
    }


    // show all production planning
    public function addProductionQuantityBase(){
        //check if user is login
        if (isset($this->session->userdata("is_user_logged_in")['USER_ID']))
        {
            //In edit case plan_id available
            $plan_id = $this->input->get('plan_id');
            if(!empty($plan_id) && $plan_id > 0){
                //get plan data against plan id
                $url  = site_url()."api/v1/material/planList?user_id=".$this->user_id."&plan_id=".$plan_id."&module_id=".$this->module_id;
                $this->data['edit_data'] = $this->callAPI("GET",$url,"",$this->Authorization); 
            }
            // get all sku list
            $url  = site_url()."api/v1/material/skuList?user_id=".$this->user_id."&module_id=".$this->module_id;
            $this->data['mould_list'] = $this->callAPI("GET",$url,"",$this->Authorization);
            // get all planned list
            $url  = site_url()."api/v1/material/planList?user_id=".$this->user_id."&module_id=".$this->module_id;
            $this->data['plan_list'] = $this->callAPI("GET",$url,"",$this->Authorization); 

            $this->load->view("material/add_sku_production_material",$this->data);
        }
        else
        {
            //redirect to login if user not logged in
            redirect('/', 'refresh');
        }
    }

    //upload bulk product planning
    public function uploadProductionQuantityBase(){  
         //check if user is login
        if (isset($this->session->userdata("is_user_logged_in")['USER_ID']))
        {
            $user_id = $this->session->userdata("is_user_logged_in")['USER_ID']; 
            $company_id = $this->session->userdata("company_data")['company_id'];
            //get excel file
            $file = $_FILES['data_file']['tmp_name']; 

            //vipin@20june2023
            $ext = pathinfo($_FILES['data_file']['name'], PATHINFO_EXTENSION);
            if($ext != 'xlsx'){
                $this->session->set_flashdata('success', 'Please upload valid excel(xlsx) file');
                $url = $_SERVER['HTTP_REFERER'];
                redirect($url,'refresh');
            }
            //end

            //load excel library
            $this->load->library("excel");
            //read excel file
            $object = PHPExcel_IOFactory::load($file);
            //read first shhet
            $worksheet = $object->getSheet(0);

            //get total row count
            $lastRow = $worksheet->getHighestRow();
             
            $last_id = 0;
            for ($row = 2; $row <= ($lastRow); $row++) {
                $sku_code = $worksheet->getCell('A'.$row)->getValue();
                //get sku data on basis of sku code
                $sku_data = $this->db->get_where('material_types',array('material_sku_code'=> $sku_code,'company_id'=>$this->company_id))->row();
                //check if sku found
                if(empty($sku_data)){
                    // if sku not found,then go to next data
                    $not_add['sku_not_found'] = $sku_code;
                    continue;
                }
                //get data according to data given in excel
                $sku_id = $sku_data->materialtype_id;  
                $total_plan_production = $worksheet->getCell('B'.$row)->getValue();
                $start_time = '';
                $s_date = $worksheet->getCell('C'.$row)->getValue();
                //change date format d.m.Y to Y-m-d
                $s_date_array = explode('.', $s_date);
                $start_date = $s_date_array[2].'-'.$s_date_array[1].'-'.$s_date_array[0];
                $end_time = ''; 
                $e_date = $worksheet->getCell('D'.$row)->getValue();
                //change date format d.m.Y to Y-m-d
                $e_date_array = explode('.', $e_date);
                $end_date = $e_date_array[2].'-'.$e_date_array[1].'-'.$e_date_array[0];

                $dataArray = array(
                    "sku_id" => $sku_id,
                    "total_production_quantity" => !empty($total_plan_production) ? $total_plan_production : 0,
                    "start_time" => !empty($start_time) ? date('H:i:s',strtotime($start_time)) : '00:00:00',
                    "start_date" => !empty($start_date) ? date('Y-m-d',strtotime($start_date)) : '',
                    "end_time" => !empty($end_time) ? date('H:i:s',strtotime($end_time)) : '00:00:00',
                    "end_date" => !empty($end_date) ? date('Y-m-d',strtotime($end_date)) : '',
                    "updated_at" => CURRENT_DATETIME,
                    "company_id" => $this->company_id
                );
                //make sql OR condition in group
                $this->db->group_start()
                    ->where("(`start_date` <= '$dataArray[end_date]' AND `end_date` >= '$dataArray[end_date]')")
                    ->or_where("(`start_date` <= '$dataArray[start_date]' AND `end_date` >= '$dataArray[start_date]')")
                    ->group_end();
                //get data in that condition
                $exist =$this->db->get_where('tbl_sku_production_material_planning',array('sku_id' => $sku_id,'deleted_at' => '000-00-00 00:00:00'))->row_array();

                //check if data exist
                if(!empty($exist)){
                    //if data already exist then skip further and go to next data in loop
                    $not_add['exist'] = $sku_code;
                    continue;
                }
                $dataArray['created_at'] = CURRENT_DATETIME;
                //insert data if not exist
                $insert = $this->db->insert("tbl_sku_production_material_planning",$dataArray);
                if(!$insert){
                    //if not inserted
                    $not_add['error_add'] = $sku_code;
                }
            }

            //file path to upload excel file
            $upload_path = IMAGES_UPLOAD_DISPLAY_PATH."material_csv/production_planning/";

            //upload excel file to path
            $upload_csv = $this->ImageUpload->file_upload($upload_path,'data_file');
            $start_date = CURRENT_DATETIME;
            $log_data = array(
                "company_id" => $company_id,
                "user_id" => $user_id,
                "start_datetime" => $start_date,
                "end_datetime" => CURRENT_DATETIME,
                "upload_path" => $upload_csv,
                "log_status" => 0,
                "created_at" => CURRENT_DATETIME
            );
            //insert upload file log data
            $this->SitefunctionIot->insertData("material_production_planning_excel_log",$log_data);

            //check if some any production planning not uploaded
            if(!empty($not_add)){
                //set flash data message if there is some production planning is not store
                $this->session->set_flashdata('success', 'Some Plan Already Exist');

                //set all sku code in flash data which is not store in database
                $this->session->set_flashdata('not_add', json_encode($not_add));
            }
            else
            {
                //set flashdata message if all goes good
                $this->session->set_flashdata('success', 'Planning created Successfully');
            }
            //go to previous url
            $url = $_SERVER['HTTP_REFERER'];
            redirect($url,'refresh');
        }
        else
        {
            //redirect to login if user not logged in
            redirect('/', 'refresh');
        }


    }

    //show all uploaded excel production planning file 
    public function material_log_list(){
        //check if user is login
        if (isset($this->session->userdata("is_user_logged_in")['USER_ID']))
        {
            //get all uploaded file log of that user
            $this->data['log_list'] = $this->SitefunctionIot->get_data_by_id("material_production_planning_excel_log","user_id",$this->user_id);
            $this->load->view("material/import_log_view",$this->data);
        }
        else
        {
            //redirect to login if user not logged in
            redirect('/', 'refresh');
        }
    }


    //store production planning
    public function planProductionStore(){

        //check if user is login
        if (isset($this->session->userdata("is_user_logged_in")['USER_ID']))
        {

            //store production planning
            $url  = site_url()."api/v1/material/addPlan";
            $data['add_plan_json'] = json_encode($this->input->post());
            $data['user_id'] = $this->user_id;
            
            $response = $this->callAPI("POST",$url,$data,$this->Authorization); 
            //previous page url
            $url = $_SERVER['HTTP_REFERER'];
            if($response->status == 'success'){
                //store success message in flashdata
                $this->session->set_flashdata('success', $response->message);
            }
            else
            {
                //store error message in flashdata
                $this->session->set_flashdata('error', $response->message);
            }
            //redirect to previous url
            redirect($url,'refresh');
        }
    }

    // to delete production planning
     public function deleteplanProduction($id){
        //api to delete production planning
        $url  = site_url()."api/v1/material/deletePlan";
        $data['user_id'] = $this->user_id;
        $data['plan_id'] = $id;
        
        $response = $this->callAPI("POST",$url,$data,$this->Authorization); 
        //url of prevoius page
        $url = $_SERVER['HTTP_REFERER'];
        if($response->status == 'success'){
            //store success message in flashdata
            $this->session->set_flashdata('success', $response->message);
        }
        else
        {
            //store error message in flashdata
            $this->session->set_flashdata('error', $response->message);
        }
        //redirect to previous page
        redirect($url,'refresh');

     }

    // Listing of  produced quantity
    function uploadProductionsList(){
        //cheeck if user login
        if (isset($this->session->userdata("is_user_logged_in")['USER_ID']))
        {
            //get accordiing data from session
            $material_id = $this->input->get("material_id");
            $company_id = $this->session->userdata('company_data')['company_id'];
            $user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
            $plant_id = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
            $module_id = $this->session->userdata("is_user_logged_in")['module_id'];

            //get data on the basis material on each day
            $sql= "SELECT *,sum(`quantity`) as `total_quantity` FROM `material_production_upload` where `company_id` = $this->company_id GROUP BY `material`,`posting_date` order by id desc"; 
             
             $all_detail = $this->db->query($sql); 
             //get result           
             $data['material_production_lists'] = $all_detail->result();
             //get last id data
             $sql1 ="SELECT * FROM `material_production_upload` where `company_id` = $this->company_id ORDER BY `id` DESC LIMIT 1"; 
             $record = $this->db->query($sql1);
             //            
             $data['record'] = $record->result();  
             $data['date'] =    $date;      
             // $data['last_id'] =    $last_id;      
             $this->load->view('material/material_production_store',$data);
        } 
        else
        {
            redirect('/', 'refresh');
        }
    }

    //upload produced quanitity excel
    public function uploadProductions(){

        //cheeck if user login
        if (isset($this->session->userdata("is_user_logged_in")['USER_ID']))
        {
        
            //get logged in user id
            $user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
            
            //get logged in company id
            $company_id = $this->session->userdata("company_data")['company_id'];
            //validation#vipin@20june2023
            $ext = pathinfo($_FILES['data_file']['name'], PATHINFO_EXTENSION);
            if($ext != 'xlsx'){
                $resdata['status'] = false;
                $resdata['message'] = 'Please upload valid excel(xlsx) file'; 
                echo json_encode($resdata); exit();
            }
            //upload file temp name
            $file = $_FILES['data_file']['tmp_name']; 
            ob_end_clean();
            //load library
            $this->load->library("excel");
            $object = PHPExcel_IOFactory::load($file);
            //get first worksheet of excel
            $worksheet = $object->getSheet(0);
            //get last row count 
            $lastRow = $worksheet->getHighestRow();

             
            $last_id = 0;
            for ($row = 2; $row <= ($lastRow); $row++) {

                $unit = $worksheet->getCell('A'.$row)->getValue();  
                $source_factory = $worksheet->getCell('B'.$row)->getValue();
                $posting_date = $worksheet->getCell('C'.$row)->getValue();
                $document_no = $worksheet->getCell('D'.$row)->getValue();
                $material = $worksheet->getCell('E'.$row)->getValue(); 
                $quantity = $worksheet->getCell('F'.$row)->getValue();
                $created_on = CURRENT_DATETIME;
                $updated_on = CURRENT_DATETIME;
                $posting_date_array = explode('.', $posting_date);
                $posting_date = $posting_date_array[2].'-'.$posting_date_array[1].'-'.$posting_date_array[0];
                //set data to insert database
                $insert_data = array(
                        "unit"=>$unit ?? '',
                        "source_factory"=>$source_factory ?? '',
                        "posting_date"=>$posting_date ?? '',
                        "document_no"=>$document_no ?? '',
                        "material"=>$material ?? '',
                        "quantity"=>abs($quantity*1000) ?? 0.000,
                        "created_on"=>$created_on,
                        "updated_on"=>$updated_on,
                        "last_id"=>$last_id,
                        "company_id" => $company_id,
                        "date" => date('Y-m-d')
                    );
                //data insert
                $insert_data = $this->db->insert('material_production_upload', $insert_data); 
                //check if last id is 0
                if(!$last_id){
                    //get last insert id
                    $last_id = $this->db->insert_id();
                    //update data
                    $this->db->update('material_production_upload',array('last_id' => $last_id),array('id' => $last_id));
                }
            }
            //upload path for excel
            $upload_path = IMAGES_UPLOAD_DISPLAY_PATH."material_csv/production/";
            //upload excel to given path
            $upload_csv = $this->ImageUpload->file_upload($upload_path,'data_file');
            $start_date = CURRENT_DATETIME;
            //log report of upload excel
            $log_data = array(
                "company_id" => $company_id,
                "user_id" => $user_id,
                "start_datetime" => $start_date,
                "end_datetime" => CURRENT_DATETIME,
                "upload_path" => $upload_csv,
                "log_status" => 0,
                "created_at" => CURRENT_DATETIME
            );
            ///insert data
            $this->SitefunctionIot->insertData("material_production_excel_log",$log_data);
            //set status and message
            $resdata['status'] = true;
            $resdata['message'] = 'Data inserted successfully.';
        }
        else
        {
            //if user is logged out
            $resdata['status'] = false;
            $resdata['message'] = 'Logged Out.Please login again!!';   
        }
        echo json_encode($resdata); die;
    }

    //material production upload excel log list
    public function material_production_log_list(){
        //get log of  all excel of production upload
        $this->data['log_list'] = $this->SitefunctionIot->get_data_by_id("material_production_excel_log","user_id",$this->user_id);
        $this->load->view("material/import_log_view1",$this->data);
    }

    //to call api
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
        if($method == 'POST'){
            if($result !=''){
                $result_data = json_decode($result);
                return $result_data;
                
            }else{
                return array();
            }
            
        }
        else
        {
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
}