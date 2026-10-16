<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class IOTDataUploadController extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('User');
        $this->load->model('Sitefunction');
        $this->load->model('UploadDataModel');
        $this->load->model('ImageUpload');
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])){
            redirect("login",'refresh');die();
        }
        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $this->user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
        $this->module_id =  $this->session->userdata("is_user_logged_in")['module_id'];
    }

    public function IOTDataUpload()
    {   
        // $this->UrlAccessModel->canAcessSettings([2,7]); //@mitesh@14112024#brokenaccesscontrol
        $data['excel_list'] = $this->Sitefunction->getIdWiseDataAllData("iot_uploaded_data_table","user_id",$this->user_id);
        $data['table_data'] = $this->Sitefunction->getIdWiseData("upload_data_table_detail","module_id",$this->module_id);
        $this->load->view('alarm/iot_data_upload/upload_bulk_data', $data);
    } 

  
    public function IOTDataAddCSV()
    {   
        // $this->UrlAccessModel->canAcessSettings([2,5,7]); //@mitesh@14112024#brokenaccesscontrol

        $file_name = $this->input->post("file_name");
        if($this->user_id =='' || $_FILES['iot_data']['size'] == 0) {
            $this->session->set_flashdata('error_csv', 'Please fill all field.');
            redirect($_SERVER['HTTP_REFERER']);die();
        }

        $ext = pathinfo($_FILES['iot_data']['name'], PATHINFO_EXTENSION);
        if($ext != 'csv') { 
            $this->session->set_flashdata('error_csv', 'Please upload file in csv format.');
            redirect($_SERVER['HTTP_REFERER']);die();
        }

        if(!$this->db->table_exists('plc_floattable_1')) {
            $this->session->set_flashdata('error_csv', 'Upload failed because the required system configuration is unavailable. Please contact your administrator.');
            redirect($_SERVER['HTTP_REFERER']);die();
        }

        $file = $_FILES['iot_data']['tmp_name'];
        $handle = fopen($file,"r");
        
        $w=1;
        $second_incre = 1;
        $column_name = array();
        while (($data = fgetcsv($handle, 1000, ",")) !== FALSE)
        {
            $duration = "10".$second_incre;
            $current_date =  date("Y-m-d H:i:s", strtotime("+$duration sec"));            
            
            $count = count($data);   
            //print_r($data); 
            if($w > 0 && $w != 1) {
                $created_att = CURRENT_DATETIME;
                $last_data = $this->UploadDataModel->getTableLastData("plc_floattable_1");
                if($last_data) {
                    $created_att = $last_data->created_at;
                }
                //adding 5 minutes
                $created_at = date('Y-m-d H:i:s', strtotime('+5 minutes', strtotime($created_att)));

                if($w == 2) {
                    $created_at = CURRENT_DATETIME;
                }

                $insert_user = array(
                              "tag_id"=>addslashes($data[0]),
                              "tag_data"=>addslashes($data[1]),
                              "created_at"=>$created_at,
                            );
            
                $section_id = $this->Sitefunction->insertData("plc_floattable_1",$insert_user);
            }
            $second_incre++;

            $w++;
        }
        //die;
        fclose($handle);
        
        if(!isset($section_id)) {
            $this->session->set_flashdata('error_csv', 'Insert Error.'); 
            redirect($_SERVER['HTTP_REFERER']);die();
        }

        $upload_path = IMAGES_UPLOAD_DISPLAY_PATH."iot_data_upload_csv/";
        $upload_csv = $this->ImageUpload->file_upload($upload_path,'iot_data');

        //echo  $upload_csv;  die;

        $data_insert = array(
                         "file_name"=>$file_name,
                         "csv_file"=>$upload_csv,
                         "user_id"=>$this->user_id,
                         "created_at"=>CURRENT_DATETIME,
                      );

        $data_upload_id = $this->Sitefunction->insertData("iot_uploaded_data_table",$data_insert);
        $this->session->set_flashdata('success_csv', 'Data inserted inserted successfully.');
        redirect($_SERVER['HTTP_REFERER']);
    }
}

?>