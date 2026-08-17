<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class DataUploadController extends CI_Controller {

    protected $table_users = 'industries';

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
        $this->module_id =  $this->session->userdata("is_user_logged_in")['module_id'];
        $this->plant_id = $this->session->userdata("is_user_logged_in")['PLANT_ID'];

        // error_reporting(E_ALL);
        // ini_set('display_errors', '1');

    }

    public function UploadBulkdata()
    {   
        $data['excel_list'] = $this->Sitefunction->getIdWiseDataAllData("upload_data_table_csv","module_id",$this->module_id);
        $data['table_data'] = $this->Sitefunction->getIdWiseData("upload_data_table_detail","module_id",$this->module_id);
        
        $this->load->view('data_upload/upload_bulk_data', $data);
    } 
    public function dataexports_data(){ 
        $table_data = $this->Sitefunction->getIdWiseData("upload_data_table_detail","module_id",$this->module_id ?? 0);
       
        if(!$table_data) {
            $this->session->set_flashdata('error', 'please Create data Table.');
            redirect($_SERVER['HTTP_REFERER']);die();
        }  
        $table_name = $table_data->table_name;
        $column_list = $this->UploadDataModel->getTableColumn($table_name);
        
        $all_column = array();
        if($column_list)
        {
            foreach ($column_list as $key => $value) {
                $field = $value->Field;
                if(!in_array($field, array('id','created_at','updated_at','deleted_at')) ) {
                    $all_column[] = $field;
                }
            }
       
            $data[] = $all_column; 
             
            header("Content-type: application/csv");
            header("Content-Disposition: attachment; filename=\"".$table_name." ".".csv\"");
            header("Pragma: no-cache");
            header("Expires: 0");

            $handle = fopen('php://output', 'w');
            foreach ($data as $data) { 
                fputcsv($handle, $data);
            }
            fclose($handle);
            exit;
        }
        redirect($_SERVER['HTTP_REFERER']);
    }

    public function UploadTableList()
    {  
        $table_data = $this->Sitefunction->getIdWiseData("upload_data_table_detail","module_id",$this->module_id);
        $table_name = ($table_data) ? $table_data->table_name : '';
        $data['column_list'] = ($table_name) ? $this->UploadDataModel->getTableColumn($table_name) : '';
        $this->load->view('data_upload/data_table_list', $data);
    } 

    public function CreateTable()
    {
        $table = $this->input->post("Table_name");
        $column = $this->input->post("column");
        $table_for = $this->input->post("column");
        $button_permission = $this->input->post("allow_button");

        $allow_delete = '';
        $allow_replace = '';

        foreach ($button_permission as $key => $value) {
            if($value == 1)
            {
               $allow_delete = $value;
            }

            if($value != 1)
            {
                $allow_replace = $value;
            }
        }
        $data['allow_delete'] =  $allow_delete;
        $data['allow_replace'] =  $allow_replace;
        $data['table'] = str_replace(' ', '', strtolower($table));
        $data['column'] = $column;
        $data['table_for'] = $table_for;
        $data['button_permission'] = $button_permission;
        $this->load->view('data_upload/create_table', $data);
    } 

    public function AlterTable()
    {
        $table_data = $this->Sitefunction->getIdWiseData("upload_data_table_detail","module_id",$this->module_id);
        if($table_data) {  
           $table_name = $table_data->table_name;
        }
        $column_name = $this->input->post("column_name");
        $field_type = $this->input->post("field_type");
        $comment = $this->input->post("comment");
  
        if($table_name == '' || $column_name == '') {
            $this->session->set_flashdata('error', 'please complete all fields.');
            redirect("admin/data_upload/createtableList");die();
        }

        $table_field = array();
        foreach ($column_name as $key => $value) {
            $column_n = str_replace(' ', '', strtolower($value));
            $ans_array = array();
            $ans_array['column_name'] = 'c_'.$column_n;
            $ans_array['field_type'] = $field_type[$key];
            $ans_array['comment'] = $comment[$key];
                    
            $inserted_table_name = $this->UploadDataModel->alterdatatable($table_name,$ans_array);
        }

        if($inserted_table_name) {
            $this->session->set_flashdata('success', 'column Added Successfully.'); 
        }
        redirect("admin/data_upload/createtableList");
    }   

    public function DataTableInsert()
    {
        $table_name = $this->input->post("table_name");
        $allow_delete = $this->input->post("allow_delete");
        $allow_replace = $this->input->post("allow_replace");
        $table_for = $this->input->post("table_for");
        $column_name = $this->input->post("column_name");
        $field_type = $this->input->post("field_type");
        $comment = $this->input->post("comment");
  
        if($table_name != '' && $column_name != '') {
            $this->session->set_flashdata('error', 'please complete all fields.');
            redirect("admin/data_upload/createtableList");die();
        }

        $table_field = array();
        foreach ($column_name as $key => $value) {
            $column_n = str_replace(' ', '', strtolower($value));
            $ans_array = array();
            $ans_array['column_name'] = 'c_'.$column_n;
            $ans_array['field_type'] = $field_type[$key];
            $ans_array['comment'] = $comment[$key];
            $table_field[] = $ans_array;
        }
            
        $inserted_table_name = $this->UploadDataModel->createdatatable($table_name,$table_field);
        if($inserted_table_name)
        {
            $insert_data = array(
                             "table_name"=>$inserted_table_name,
                             "table_for"=>$table_for,
                             "user_id"=>$this->user_id,
                             "module_id"=>$this->module_id,
                             "created_at"=>CURRENT_DATETIME,
                        );
            if($allow_delete) {
               $insert_data['allow_delete'] = $allow_delete;
            
            }
            if($allow_replace) {
                $insert_data['allow_replace'] = $allow_replace;
            }

            $data_upload_id = $this->Sitefunction->insertData("upload_data_table_detail",$insert_data);
        } 
        $this->session->set_flashdata('success', 'Table Created Successfully.'); 
        redirect("admin/data_upload/createtableList");
    }

    public function DataAddCSV()
    {
        $table_data = $this->Sitefunction->getIdWiseData("upload_data_table_detail","module_id",$this->module_id);
        $flag = '2';
        if (isset($_POST['allow_delete'])) { 
           $flag = '1';
        } 

        if($table_data) {
            $table_name = $table_data->table_name;
        }
        $file_name = $this->input->post("file_name");

        if($_FILES['question_csv']['size'] == 0) { 
            $this->session->set_flashdata('error_csv', 'Please fill all field.');
            redirect($_SERVER['HTTP_REFERER']);die();
        }
        
        $ext = pathinfo($_FILES['question_csv']['name'], PATHINFO_EXTENSION);
        if($flag == 1)
        {
            if($ext != 'csv') {
                $this->session->set_flashdata('error_csv', 'Please upload file in csv format.');
                redirect($_SERVER['HTTP_REFERER']);die();
            }

            $truncate_table = $this->UploadDataModel->truncateData($table_name);
            $file = $_FILES['question_csv']['tmp_name'];
       
            $handle = fopen($file,"r");
            
            $w=1;
            $second_incre = 1;
            $column_name = array();
            while (($data = fgetcsv($handle, 1000, ",")) !== FALSE)
            {
                $duration = "10".$second_incre;
                $current_date =  date("Y-m-d H:i:s", strtotime("+$duration sec"));            
                
                $count = count($data);

                if($w > 0){
                    if($w == 1) {
                        for ($i = 0; $i < $count; $i++) :
                            $column_name[] = $data[$i];

                        endfor;
                    }
                    $insert_section = array();
                    
                    foreach ($column_name as $key => $value) {
                        if($value != $data[$key]) {
                            $insert_section[$value] = addslashes($data[$key]);
                        }
                    }

                    $section_id = $this->UploadDataModel->insertData($table_name,$insert_section);
                }
                $second_incre++;

                $w++;
            }

            fclose($handle);
            
            if(!isset($section_id)) {
                $this->session->set_flashdata('error_csv', 'Insert Error.');
                redirect($_SERVER['HTTP_REFERER']);die();
            }

            $upload_path = IMAGES_UPLOAD_DISPLAY_PATH."data_upload_csv/";
            $upload_csv = $this->ImageUpload->file_upload($upload_path,'question_csv');

            $data_insert = array(
                             "table_name"=>$table_name,
                             "file_name"=>$file_name,
                             "csv_file"=>$upload_csv,
                             "user_id"=>$this->user_id,
                             "module_id"=>$this->module_id,
                             "created_at"=>CURRENT_DATETIME,
                        );

            $data_upload_id = $this->Sitefunction->insertData("upload_data_table_csv",$data_insert);
            $this->session->set_flashdata('success_csv', 'Data inserted inserted successfully.');
            redirect($_SERVER['HTTP_REFERER']);
        } 
        else
        {
            if($ext != 'csv') {
                $this->session->set_flashdata('error_csv', 'Please upload file in csv format.');
                redirect($_SERVER['HTTP_REFERER']);die();
            }

            $file = $_FILES['question_csv']['tmp_name'];
            $handle = fopen($file,"r");
            $w=1;
            $second_incre = 1;
            $column_name = array();
            while (($data = fgetcsv($handle, 1000, ",")) !== FALSE)
            {
                $duration = "10".$second_incre;
                $current_date =  date("Y-m-d H:i:s", strtotime("+$duration sec"));            
                
                $count = count($data);

                if($w > 0){
                    if($w == 1) {
                        for ($i = 0; $i < $count; $i++) :
                            $column_name[] = $data[$i];
                        endfor;
                    }
                    $insert_section = array();
                        
                    foreach ($column_name as $key => $value) {
                        if($value != $data[$key]) {
                            $insert_section[$value] = addslashes($data[$key]);
                        }
                    }

                    $section_id = $this->UploadDataModel->insertData($table_name,$insert_section);
                }
                $second_incre++;

                $w++;
            }

            fclose($handle);
        
            if(!isset($section_id)) {
                $this->session->set_flashdata('error_csv', 'Insert Error.');
                redirect($_SERVER['HTTP_REFERER']);die();
            }

            $upload_path = IMAGES_UPLOAD_DISPLAY_PATH."data_upload_csv/";
            $upload_csv = $this->ImageUpload->file_upload($upload_path,'question_csv');

            $data_insert = array(
                             "table_name"=>$table_name,
                             "file_name"=>$file_name,
                             "csv_file"=>$upload_csv,
                             "user_id"=>$this->user_id,
                             "module_id"=>$this->module_id,
                             "created_at"=>CURRENT_DATETIME,
                        );

            $data_upload_id = $this->Sitefunction->insertData("upload_data_table_csv",$data_insert);
            $this->session->set_flashdata('success_csv', 'Data inserted inserted successfully.');
            redirect($_SERVER['HTTP_REFERER']);
        } 
        redirect($_SERVER['HTTP_REFERER']);
    }

    public function Report()
    {    
        $table_data = $this->Sitefunction->getIdWiseData("upload_data_table_detail","module_id",$this->module_id);
        $table_name = ($table_data) ? $table_data->table_name : '';
        
        $data['column_list'] = '';
        $data['data_list'] = '';
        if($table_name)
        {
            $data['column_list'] = $this->UploadDataModel->getTableColumn($table_name);
            $data['data_list'] = $this->UploadDataModel->getTabledata($table_name);
        }
        $parameters = array('deleted_at'=>'0000-00-00 00:00:00', 'user_status'=>0, 'plant_id'=>$this->plant_id);
        $data['user_list'] = $this->CommonConnectionModel->fetchData('users', $parameters);

        $this->load->view('data_upload/data_table_report', $data);
    } 

    public function fileStatusChange()
    {
        $status = $this->input->post("status");
        $file_id = $this->input->post("file_id");
        
        if($file_id !=''){
            $status = $status == 'Enable' ? 0 : 1;
            $data_up = array(
                "excel_status"=>$status,
            );

            $this->Sitefunction->updateData("upload_data_table_csv","Id",$file_id,$data_up);
        }
    }

    public function SendDataUploadReport()
    {
        $email_id = $this->input->post("email");
        $emails = array_filter(is_array($email_id)?$email_id:[]);
        $fromdate = date("Y-m-d", strtotime("-3 days"));
        $todate =  date("Y-m-d");
        $email = implode(',', $emails);
        $subject = "Data Upload Report ";
        $message = "<p>Hello,</p>";
        $message.= "<p>Pls find following Data Upload Report</p>";

        $table_data = $this->Sitefunction->getIdWiseData("upload_data_table_detail","module_id",$this->module_id);
        $table_name = '';
        if($table_data) {  
            $table_name = $table_data->table_name;
        }

        $array_arg = array("table_name"=>$table_name,"fromdate"=>$fromdate,"todate"=>$todate);
        $data_report_list = $this->UploadDataModel->getDatauploadreport($array_arg);
        $message.= "<html>".
                    "<head>".
                    "</head>".
                    "<body>".
                    "<table width='100%' border='1px' cellspacing='0px'>".
                    "<tr>";
        $column_list = $this->UploadDataModel->getTableColumn($table_name);
        $all_column = array();
        foreach ($column_list as $key => $value) { 
            if(!in_array($value->Field, array('id','updated_at','deleted_at'))) {
                $column_name = $value->Field;
                $col_name = (explode("c_", $column_name));

                    $all_column[] = $column_name;
                    if($column_name  == 'created_at') {
                        $message.= "<th align='center' bgcolor='#50F6BC'   style=' font-weight:bold; padding:5px;'>Uploaded On</th>";
                    } else {
                        $message.= "<th align='center' bgcolor='#50F6BC'   style=' font-weight:bold; padding:5px;'>".ucfirst($col_name[1])."</th>"; 
                    } 

            }
        }
                                    
        $message.= "</tr>";
        foreach($data_report_list as $key => $value) {
            $message.= "<tr>";
            foreach ($all_column as $i => $val)
            {
                $message.= "<td align='center' style='padding:5px;'>".$value->$val."</td>";
            }
            $message.= "</tr>";
        }

        $message.= "</table>".
                   "</body>".
                   "</html>";
        $message.= "<br>Thanks";

        $res = $this->EmailModel->sendEmail($email, null, $subject, $message);
        if($res) {
            echo "Email send successfully";
        } else {
            echo "error";
        }

        redirect('admin/data_upload/Report');
    }

}

?>