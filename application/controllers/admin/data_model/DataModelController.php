<?php if (! defined('BASEPATH')) exit('No direct script access allowed');

class DataModelController extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])) {
            redirect("login", 'refresh');
            die();
        }
        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $this->company_id = $this->session->userdata('company_data')['company_id'];
        $this->module_id = $this->session->userdata("is_user_logged_in")['module_id'];
        $this->load->model('ModuleModel');

        //@Nilesh@06102025#brokenaccesscontrol, You can pass specific roles here if needed
        $this->UrlAccessModel->canAcessDigitalTwin(2);
        // end
    }
    // @Nilesh@29092025# data model tag creation 
    public function dataTagsAdd($data_model_id = 0){
        if ($data_model_id) {
            $tag_id = $this->input->get('tag_id');
            if($tag_id){
                $this->data['tag_id'] = $tag_id;
                $this->data['edit_data'] = $this->SitefunctionIot->get_data_by_id("data_model_tags","data_tag_id",$tag_id,"*",array("deleted_at"=>"0000-00-00 00:00:00"),"","","","row");
            }
            $this->data['data_model_id'] = $data_model_id;
            $this->data['tag_list'] = $this->SitefunctionIot->get_data_by_id("data_model_tags","data_model_id",$data_model_id,"*",array("deleted_at"=>"0000-00-00 00:00:00"));
            $this->data['data_model'] = $this->SitefunctionIot->get_data_by_id("data_model","data_model_id",$data_model_id,"*",array("deleted_at"=>"0000-00-00 00:00:00"),"","","","row");

            $this->data['active_twin'] = 'data_model';
            $this->load->view('data_model/add_data_model_tag', $this->data);
        }else{
            redirect('/', 'refresh');
        }
    }
    // end

    //@Nilesh@29092025# store data tag id
    public function dataTagStore(){
        // echo "<pre>";print_r($this->input->post());exit;
        $data_model_id = $this->input->post('data_model_id');
        $id = $this->input->post('id');
        $data_tag_name = $this->input->post('data_tag_name');
        $data_tag_column = $this->input->post('data_tag_column');
        $data_tag_data_type = $this->input->post('data_tag_data_type');
        $data_tag_length = $this->input->post('data_tag_length');
        if($data_model_id && !empty($data_tag_name)){

            $tbl_name = "data_model_" . $data_model_id;
            
            foreach ($data_tag_name as $key => $value) {
                $size = "";
                $tbl_col_name = $data_tag_column[$key] ?? '';
                $data_type = $data_tag_data_type[$key] ?? '';
                $d_length = $data_tag_length[$key] ?? '';

                if($this->db->table_exists($tbl_name) && $tbl_col_name != ''){
                    if ($data_type == 'float') {
                        $d_length = !empty($d_length) ? $d_length : 4;
                        $size = 'FLOAT(10,' . $d_length . ')';
                    } else if ($data_type == 'int') {
                        $d_length = !empty($d_length) ? $d_length : '11';
                        if ($d_length <= 3) {
                            $size = "TINYINT(" . $d_length . ")";
                        } else {
                            $size = 'INT(' . $d_length . ')';
                        }
                    }else if($data_type == 'tinyint'){
                        $size = "TINYINT(" . 3 . ")";
                    }else if ($data_type == "varchar") {
                        $d_length = !empty($d_length) ? $d_length : '255';
                        $size = 'VARCHAR(' . $d_length . ')';
                    } else if ($data_type == "text") {
                        $size = 'TEXT';
                    } else if ($data_type == "long_text") {
                        $size = 'LONGTEXT';
                    } else if ($data_type == "date") {
                        $size = 'DATE';
                    } else if ($data_type == "time") {
                        $size = 'TIME';
                    } else if ($data_type == "date_time") {
                        $size = 'DATETIME';
                    } else {
                        $d_length = !empty($d_length) ? $d_length : '255';
                        $size = 'VARCHAR(' . $d_length . ')';
                    }

                    $rCheck = $this->db->query("SHOW COLUMNS FROM $tbl_name LIKE '" . $tbl_col_name . "' ");
                    if ($rCheck->num_rows() > 0) {
                        $this->db->query("ALTER TABLE $tbl_name MODIFY COLUMN " . $tbl_col_name . "  " . $size . " ");
                    } else {
                        $this->db->query("ALTER TABLE $tbl_name ADD COLUMN " . $tbl_col_name . "  " . $size . " NULL DEFAULT NULL AFTER `created_at` ");
                    }
                }

                $insert_array = array(
                    "data_model_id" => $data_model_id,
                    "data_tag_name" => $value,
                    "data_tag_column" => $data_tag_column[$key] ?? '',
                    "data_tag_data_type" => $data_tag_data_type[$key] ?? '',
                    "data_tag_length" => $data_tag_length[$key] ?? '',
                    "updated_at" => CURRENT_DATETIME
                );

                if(!empty($id[$key]) && $id[$key] > 0){
                    $this->SitefunctionIot->updateData("data_model_tags", "data_tag_id", $id[$key], $insert_array);
                    $this->session->set_flashdata('success', 'Update Successfully.');
                }else{
                    $insert_array['created_at'] = CURRENT_DATETIME;
                    $this->SitefunctionIot->insertData("data_model_tags", $insert_array);
                    $this->session->set_flashdata('success', 'Inserted Successfully.');
                }
            }
            redirect('admin/data/model/tags/add/'.$data_model_id,'refresh');
        }else{
            redirect('/', 'refresh');
        }
    }
    // end

    //@Nilesh@29092025# delete data tag id
    public function dataTagDelete($id)
    {
        if ($id != '') {
            $deleteUp = array("deleted_at" => CURRENT_DATETIME);
            $this->SitefunctionIot->updateData("data_model_tags", "data_tag_id", $id, $deleteUp);
            $this->session->set_flashdata('success', 'Deleted Successfully.');
            redirect($_SERVER['HTTP_REFERER']);
        }
    }
    // end

    public function dataModelAdd(){
        $id = $this->input->get('id');
        if($id){
            $this->data['id'] = $id;
            $this->data['edit_data'] = $this->SitefunctionIot->get_data_by_id("data_model","data_model_id",$id,"*",array("deleted_at"=>"0000-00-00 00:00:00"),"","","","row");
        }
        
        $this->data['model_list'] = $this->SitefunctionIot->get_data_by_id("data_model","company_id",$this->company_id,"*",array("deleted_at"=>"0000-00-00 00:00:00"));
        $this->data['active_twin'] = 'data_model';
        $this->load->view('data_model/add_data_model', $this->data);
    }
    // @Nilesh@30092025# store data model data in database and create data model datatable
    public function dataModelStore(){

        $id = $this->input->post('id');
        $data_model_name = $this->input->post('data_model_name');
        $data_model_table_name = $this->input->post('data_model_table_name');
        if(!empty($data_model_name)){
            foreach ($data_model_name as $key => $value) {
                $insert_array = array(
                    "company_id" => $this->company_id,
                    "data_model_name" => $value,
                    // "data_model_table_name" => $data_model_table_name[$key] ?? '',
                    "updated_at" => CURRENT_DATETIME
                );
                if(!empty($id[$key]) && $id[$key] > 0){
                    $this->SitefunctionIot->updateData("data_model", "data_model_id", $id[$key], $insert_array);
                    $tablename = $this->createDataModelTable($id[$key]); //create data model table if not exists.
                    if($tablename != false){
                        $updateTable = array("data_model_table_name" => $tablename);
                        $this->SitefunctionIot->updateData("data_model", "data_model_id", $id[$key], $updateTable);
                    }
                    $this->session->set_flashdata('success', 'Update Successfully.');
                }else{
                    $insert_array['created_at'] = CURRENT_DATETIME;
                    $data_model_id = $this->SitefunctionIot->insertData("data_model", $insert_array);
                    $tablename = $this->createDataModelTable($data_model_id); //create data model table if not exists.
                    if($tablename != false){
                        $updateTable = array("data_model_table_name" => $tablename);
                        $this->SitefunctionIot->updateData("data_model", "data_model_id", $data_model_id, $updateTable);
                    }
                    $this->session->set_flashdata('success', 'Inserted Successfully.');
                }
            }
            redirect('admin/data/model/add','refresh');
        }else{
            redirect('/', 'refresh');
        }
    }

    // @Nilesh@30092025#-create dynamic data model table defualt 
    public function createDataModelTable($model_id){
        $tablename = "data_model_".$model_id;

        if(!$this->db->table_exists($tablename)){
            $hostname = $this->db->hostname;  // Database host (e.g., localhost, 127.0.0.1, etc.)
            $database = $this->db->database;  // Database name

            // Start building the SQL statement
            $sql = "CREATE TABLE `" . $tablename . "` (
                `id` INT NOT NULL AUTO_INCREMENT,
                `reference_audit_id` INT NOT NULL DEFAULT 0,
                `created_at` DATETIME NOT NULL,
                `updated_at` DATETIME NOT NULL DEFAULT '0000-00-00 00:00:00',
                `deleted_at` DATETIME NOT NULL DEFAULT '0000-00-00 00:00:00',
                PRIMARY KEY (`id`) USING BTREE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
            // Execute the query
            $result = $this->db->query($sql);
            if ($result == 1) {

                // Grant privileges to airflow_db_excel
                // $grant_sql = "GRANT SELECT, INSERT, UPDATE
                //       ON `{$database}`.`{$tablename}`
                //       TO 'airflow_db_excel'@'{$hostname}'";
                // $access_status = $this->db->query($grant_sql);

                // if (!$access_status) {
                    // $error = $this->db->error();
                    // log_message('error', 'Grant failed: ' . $error['code'] . ' - ' . $error['message']);
                    // echo "<pre>";print_r($error);exit;
                // }


                // Apply privileges
                // $permission_status = $this->db->query("FLUSH PRIVILEGES");
                // if (!$permission_status) {
                    // $error = $this->db->error();
                    // log_message('error', 'Flush privileges failed: ' . $error['message']);
                //    echo "<pre>";print_r($error);exit;
                // }

                return $tablename;
            } else {
                return false;
            }
        }else{
            return false;
        }
    }
    // end

    //@Nilesh@30092025# delete data model
    public function dataModelDelete($id)
    {
        if ($id != '') {
            $deleteUp = array("deleted_at" => CURRENT_DATETIME);
            $this->SitefunctionIot->updateData("data_model", "data_model_id", $id, $deleteUp);
            $this->session->set_flashdata('success', 'Deleted Successfully.');
            redirect($_SERVER['HTTP_REFERER']);
        }
    }
    // end

    public function check_column_exists()
    {
        $data_model_id = $this->input->post('data_model_id');
        $column_name   = $this->input->post('column_name');

        $exists = $this->db->where('data_model_id', $data_model_id)
                        ->where('data_tag_column', $column_name)
                        // ->where('deleted_at','0000-00-00 00:00:00')
                        ->get('data_model_tags')
                        ->row();

        if ($exists) {
            echo json_encode(['status' => 'error', 'message' => 'Column name <strong>' . $column_name . '</strong> already exists']);
        } else {
            echo json_encode(['status' => 'ok']);
        }
    }

    // @Nilesh@01102025#-model data tags csv upload 
    public function tagCSVUpload($data_model_id){
        $this->data['data_model_id'] = $data_model_id;
        $this->data['data_model'] = $this->SitefunctionIot->get_data_by_id("data_model","data_model_id",$data_model_id,"*",array("deleted_at"=>"0000-00-00 00:00:00"),"","","","row");
        $this->load->view('data_model/data_model_tags_csv_upload',$this->data);
    }
    // end

    // @Nilesh@22012025##-rejection reason csv store
    public function uploadDataModelTagsCSV()
    {
        $data_model_id = $this->input->post('data_model_id');
        if(!$data_model_id){
            $this->session->set_flashdata('error', 'Data model not found!');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $tbl_name = "data_model_" . $data_model_id;

        // validate files required
        if (!$_FILES['tags_csv']['size'] > 0) {
            $this->session->set_flashdata('error', 'Please upload file.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        // check file extension validation
        $ext = pathinfo($_FILES['tags_csv']['name'], PATHINFO_EXTENSION);

        if ($ext != 'csv') {
            $this->session->set_flashdata('error', 'Please upload csv file.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $file = $_FILES['tags_csv']['tmp_name'];
        $handle = fopen($file, "r");

        $url = $_SERVER['HTTP_REFERER'];
        $error = "";
        $hasValidData = false; // Flag to track if any valid data row exists

        if(($handle = fopen($file, 'r')) !== FALSE) {
            $row = 0;
            while(($data = fgetcsv($handle, 1000, ',')) !== FALSE) {
                $row++;
                if($row>1){
                    $data_tag_name = addslashes($data[0]) ?? '';
                    $data_tag_column = addslashes($data[1]) ?? '';
                    $data_type = addslashes($data[2]) ?? '';
                    $data_tag_length = addslashes($data[3]) ?? '';

                    if (!$this->isValidColumnName($data_tag_column)) {
                        $error .= " Invalid column name: " . $data_tag_column . " Use only letters, numbers, and underscore, starting with a letter.</br>";
                        continue;
                    }


                    $exists = $this->db->where('data_model_id', $data_model_id)
                            ->where('data_tag_column', $data_tag_column)
                            // ->where('deleted_at','0000-00-00 00:00:00')
                            ->get('data_model_tags')
                            ->row();

                    if ($exists) {
                        $error .= " Column name <strong>" . $data_tag_column . "</strong> already exists</br>";
                        continue;
                    }

                    $d_length = $data_tag_length ?? '';
                    $size = "";
                    if($this->db->table_exists($tbl_name) && $data_tag_column != ''){
                        if ($data_type == 'float') {
                            $d_length = !empty($d_length) ? $d_length : 4;
                            $size = 'FLOAT(10,' . $d_length . ')';
                        } else if ($data_type == 'int') {
                            $d_length = !empty($d_length) ? $d_length : '11';
                            if ($d_length <= 3) {
                                $size = "TINYINT(" . $d_length . ")";
                            } else {
                                $size = 'INT(' . $d_length . ')';
                            }
                        }else if($data_type == 'tinyint'){
                            $size = "TINYINT(" . 3 . ")";
                        }else if ($data_type == "varchar") {
                            $d_length = !empty($d_length) ? $d_length : '255';
                            $size = 'VARCHAR(' . $d_length . ')';
                        } else if ($data_type == "text") {
                            $size = 'TEXT';
                        } else if ($data_type == "long_text") {
                            $size = 'LONGTEXT';
                        } else if ($data_type == "date") {
                            $size = 'DATE';
                        } else if ($data_type == "time") {
                            $size = 'TIME';
                        } else if ($data_type == "date_time") {
                            $size = 'DATETIME';
                        } else {
                            $d_length = !empty($d_length) ? $d_length : '255';
                            $size = 'VARCHAR(' . $d_length . ')';
                        }

                        $rCheck = $this->db->query("SHOW COLUMNS FROM $tbl_name LIKE '" . $data_tag_column . "' ");
                        if ($rCheck->num_rows() > 0) {
                            $this->db->query("ALTER TABLE $tbl_name MODIFY COLUMN " . $data_tag_column . "  " . $size . " ");
                        } else {
                            $this->db->query("ALTER TABLE $tbl_name ADD COLUMN " . $data_tag_column . "  " . $size . " NULL DEFAULT NULL AFTER `created_at` ");
                        }
                    }

                    $hasValidData = true; // Mark that at least one valid row exists



                    $dataArray = array(
                        "data_model_id" => $data_model_id,
                        "data_tag_name" => $data_tag_name ?? '',
                        "data_tag_column" => $data_tag_column ?? '',
                        "data_tag_data_type" => $data_type ?? '',
                        "data_tag_length" => $data_tag_length ?? '',
                        "created_at" => CURRENT_DATETIME,
                        "updated_at" => CURRENT_DATETIME,
                    );
                    
                    $model_id = $this->SitefunctionIot->insertData("data_model_tags", $dataArray);
                    $this->session->set_flashdata('success', 'Data Model tags added successfully');
                }
            }
        }
        fclose($handle);

        if(!$model_id){
            $this->session->set_flashdata('error', $error);
            redirect($_SERVER['HTTP_REFERER']);
        }

        // Check if no valid data rows were found
        if (!$hasValidData) {
            $this->session->set_flashdata('error', 'CSV file contains only headers. Please add data before uploading.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        redirect('admin/data/model/tags/add/' . $data_model_id,'refresh');
    }
    // end

    // @Nilesh@01102025#check column name is valide or not 
    function isValidColumnName($name)
    {
        // Must start with a letter, contain only letters, numbers, and underscore
        return preg_match('/^[a-zA-Z][a-zA-Z0-9_]*$/', $name);
    }
    // end

    // @Nilesh@03122025# edit data-model 
    public function dataModelAddView()
    {
        $id = $this->input->get('id');
        $this->data['id'] = $id;
        $this->data['edit_data'] = $this->SitefunctionIot->get_data_by_id("data_model","data_model_id",$id,"*",array("deleted_at"=>"0000-00-00 00:00:00"),"","","","row");
        $this->load->view('data_model/add_data_model_show', $this->data);
    }
    // end

    // @Nilesh@03102025#- data model mapping with modules 
     public function machineMapView()
    {
        $data_model_id = $this->input->get("data_model_id");
        if (!$data_model_id) {
            return "";
        }
        $data['data_model_id'] = $data_model_id;
        $data['module_list'] = $this->ModuleModel->getModulesFromCompanyIds(array('id' => $this->company_id));
        $data['data_model_data'] = $this->SitefunctionIot->get_data_by_id("data_model","data_model_id",$data_model_id,"*",array("deleted_at"=>"0000-00-00 00:00:00"),"","","","row");

        $data['modules_assigned'] = !empty($data['data_model_data']->module_id) ? $data['data_model_data']->module_id : "";

        // echo "<pre>";print_r($data['modules_assigned']);exit;

        $this->load->view("data_model/data_model_map", $data);
    }
    // end

    // @Nilesh@03102025#- data model mapping with modules store
    public function dataModelMap(){
        $data_model_id = $this->input->post('data_model_id');
        $modules = $this->input->post('modules');
        if($data_model_id > 0 && !empty($modules)){
            
            $update_arr = array(
                "module_id" => implode(",",$modules),
                "updated_at" => CURRENT_DATETIME
            );
            $this->SitefunctionIot->updateData("data_model", "data_model_id", $data_model_id, $update_arr);
            $this->session->set_flashdata('success', 'Update Successfully.');
        }
        redirect($_SERVER['HTTP_REFERER'],"refresh");
    }
    // end

    // @Nilesh@03102025#- check data model already exists 
     public function check_model_exists()
    {
        $column_name   = $this->input->post('column_name');

        $exists = $this->db->where('data_model_name', $column_name)
                        ->where('deleted_at','0000-00-00 00:00:00')
                        ->get('data_model')
                        ->row();

        if ($exists) {
            echo json_encode(['status' => 'error', 'message' => 'Data Model name <strong>' . $column_name . '</strong> already exists']);
        } else {
            echo json_encode(['status' => 'ok']);
        }
    }
    // end
}
