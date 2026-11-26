<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use PhpOffice\PhpSpreadsheet\Writer\Csv;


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
    }
    // @Nilesh@29092025# data model tag creation 
    public function dataTagsAdd($data_model_id = 0){
        //@Nilesh@06102025#brokenaccesscontrol, You can pass specific roles here if needed
        $this->UrlAccessModel->canAcessDigitalTwin(array(2,7));
        // end
        if ($data_model_id) {
            $tag_id = $this->input->get('tag_id');
            if($tag_id){
                $this->data['tag_id'] = $tag_id;
                $this->data['edit_data'] = $this->SitefunctionIot->get_data_by_id("data_model_tags","data_tag_id",$tag_id,"*",array("deleted_at"=>"0000-00-00 00:00:00"),"","","","row");
            }
            $this->data['data_model_id'] = $data_model_id;
            $this->data['tag_list'] = $this->SitefunctionIot->get_data_by_id("data_model_tags","data_model_id",$data_model_id,"*",array(),"CASE WHEN (order_sequence = 0 OR order_sequence IS NULL) THEN data_tag_id ELSE order_sequence END","ASC");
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
        //@Nilesh@06102025#brokenaccesscontrol, You can pass specific roles here if needed
        $this->UrlAccessModel->canAcessDigitalTwin(array(2,7));
        // end
        $data_model_id = $this->input->post('data_model_id');
        $id = $this->input->post('id');
        $data_tag_name = $this->input->post('data_tag_name');
        $data_tag_column = $this->input->post('data_tag_column');
        $data_tag_data_type = $this->input->post('data_tag_data_type');
        $data_tag_length = $this->input->post('data_tag_length');
        //@Nilesh@15102026## - Stop a reserved system column from being saved or renamed
        $reservedMessage = $this->reservedDataModelColumnMessage($data_tag_column);
        if ($data_model_id && $reservedMessage !== '') {
            $this->session->set_flashdata('error', $reservedMessage);
            redirect('admin/data/model/tags/add/'.$data_model_id, 'refresh');
            return;
        }
        //@Nilesh@15102026## - Reject a length that is not a positive number before any table change
        $lengthMessage = $this->invalidDataModelLengthMessage($data_tag_length);
        if ($data_model_id && $lengthMessage !== '') {
            $this->session->set_flashdata('error', $lengthMessage);
            redirect('admin/data/model/tags/add/'.$data_model_id, 'refresh');
            return;
        }
        $columnMessage = $this->invalidDataModelColumnMessage($data_tag_column);
        if ($data_model_id && $columnMessage !== '') {
            $this->session->set_flashdata('error', $columnMessage);
            redirect('admin/data/model/tags/add/'.$data_model_id, 'refresh');
            return;
        }
        if($data_model_id && !empty($data_tag_name)){

            $tbl_name = 'data_model_' . (int) $data_model_id;
            
            foreach ($data_tag_name as $key => $value) {
                $size = "";
                $tbl_col_name = $data_tag_column[$key] ?? '';
                $data_type = $data_tag_data_type[$key] ?? '';
                $d_length = $data_tag_length[$key] ?? '';

                if($this->db->table_exists($tbl_name) && $tbl_col_name != ''){
                    if ($data_type == 'float') {
                        $d_length = !empty($d_length) ? ($d_length < 10 ? 10 : $d_length) : 10;
                        // precision should be 5
                        $precision = 10;
                        $size = 'FLOAT(' . $d_length . ', ' . $precision . ')';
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
                    if(!empty($id[$key]) && $id[$key] > 0){
                        $old_name = $this->SitefunctionIot->get_data_by_id("data_model_tags","data_tag_id",$id[$key],"*",array("deleted_at"=>"0000-00-00 00:00:00"),"","","","row");
                        $oldColumn = isset($old_name->data_tag_column) ? (string) $old_name->data_tag_column : '';
                        if ($this->isValidColumnName($oldColumn) !== 1) {
                            $this->session->set_flashdata('error', 'Use only letters, numbers, and underscore, starting with a letter.');
                            redirect('admin/data/model/tags/add/'.$data_model_id, 'refresh');
                            return;
                        }
                        // For existing columns, we modify them
                        $changed = $this->runDataModelQuery("ALTER TABLE `" . $tbl_name . "` CHANGE COLUMN  `" . $oldColumn . "`  `" . $tbl_col_name . "`  " . $size . " ");
                        if ($changed === false) {
                            $this->session->set_flashdata('error', 'Unable to save the parameter. Please try again.');
                            redirect('admin/data/model/tags/add/'.$data_model_id, 'refresh');
                            return;
                        }
                    } else {
                        $rCheck = $this->runDataModelQuery("SHOW COLUMNS FROM $tbl_name LIKE '" . $tbl_col_name . "' ");
                        if ($rCheck === false) {
                            $this->session->set_flashdata('error', 'Unable to save the parameter. Please try again.');
                            redirect('admin/data/model/tags/add/'.$data_model_id, 'refresh');
                            return;
                        }
                        if ($rCheck->num_rows() > 0) {
                            //$this->db->query("ALTER TABLE $tbl_name MODIFY COLUMN `" . $tbl_col_name . "`  " . $size . " ");
                        } else {
                            //echo "ALTER TABLE $tbl_name ADD COLUMN `" . $tbl_col_name . "`  " . $size . " NULL DEFAULT NULL AFTER `created_at` ";die;
                            $added = $this->runDataModelQuery("ALTER TABLE $tbl_name ADD COLUMN `" . $tbl_col_name . "`  " . $size . " NULL DEFAULT NULL AFTER `created_at` ");
                            if ($added === false) {
                                $this->session->set_flashdata('error', 'Unable to save the parameter. Please try again.');
                                redirect('admin/data/model/tags/add/'.$data_model_id, 'refresh');
                                return;
                            }
                        }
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
        //@Nilesh@06102025#brokenaccesscontrol, You can pass specific roles here if needed
        $this->UrlAccessModel->canAcessDigitalTwin(array(2,7));
        // end
        if ($id != '') {
            $deleteUp = array("deleted_at" => CURRENT_DATETIME);
            $this->SitefunctionIot->updateData("data_model_tags", "data_tag_id", $id, $deleteUp);
            #ActivityLog-start @Nilesh@05112026 Digital Twin data model tag delete
            $logData = [
                "action" => "delete",
                "table_name" => "data_model_tags",
                "table_id" => $id,
                "log_type" => 'data_model_tag_delete',
                "additional_data" => "Digital Twin Data Model tag delete, data_tag_id = " . $id,
                "existing_entry" => null
            ];
            $this->ActivityLogModel->log_activity($logData);
            #ActivityLog-end
            $this->session->set_flashdata('success', 'Deleted Successfully.');
            redirect($_SERVER['HTTP_REFERER']);
        }
    }
    // end

    public function dataModelAdd(){
        //@Nilesh@06102025#brokenaccesscontrol, You can pass specific roles here if needed
        $this->UrlAccessModel->canAcessDigitalTwin(array(2,7));
        // end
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
        //@Nilesh@06102025#brokenaccesscontrol, You can pass specific roles here if needed
        $this->UrlAccessModel->canAcessDigitalTwin(array(2,7));
        // end
        $id = $this->input->post('id');
        //@Nilesh@19102026## - Trim each name before it is checked or saved
        $data_model_name = $this->trimDataModelNames($this->input->post('data_model_name'));
        //@Nilesh@15102026## - Reject a data model name that contains characters outside the allowed set
        $nameMessage = $this->invalidDataModelNameMessage($data_model_name);
        if ($nameMessage !== '') {
            $this->session->set_flashdata('error', $nameMessage);
            redirect('admin/data/model/add', 'refresh');
            return;
        }
        //@Nilesh@19102026## - Two rows in one submit cannot share a name. Stop before any record is saved.
        $duplicateMessage = $this->duplicateDataModelNameMessage($data_model_name);
        if ($duplicateMessage !== '') {
            $this->session->set_flashdata('error', $duplicateMessage);
            redirect('admin/data/model/add', 'refresh');
            return;
        }
        if(!empty($data_model_name)){
            foreach ($data_model_name as $key => $value) {
                $insert_array = array(
                    "company_id" => $this->company_id,
                    "data_model_name" => $value,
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
            //@Nilesh@19102026## - No rows were posted. Stay on the data model page instead of the home screen.
            $this->session->set_flashdata('error', 'Add at least one data model.');
            redirect('admin/data/model/add', 'refresh');
        }
    }

    // @Nilesh@30092025#-create dynamic data model table defualt 
    public function createDataModelTable($model_id){
        $tablename = "data_model_".$model_id;

        if(!$this->db->table_exists($tablename)){
            // Start building the SQL statement
            $sql = "CREATE TABLE `" . $tablename . "`(`id` INT NOT NULL AUTO_INCREMENT,`reference_audit_id` VARCHAR(255) DEFAULT NULL,`created_at` DATETIME NOT NULL,`updated_at` DATETIME NOT NULL DEFAULT '0000-00-00 00:00:00',`deleted_at` DATETIME NOT NULL DEFAULT '0000-00-00 00:00:00',PRIMARY KEY (`id`) USING BTREE) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

            // Execute the query
            $result = $this->db->query($sql);

            if ($result === TRUE) {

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
            return $tablename;
            // return false;
        }
    }
    // end

    //@Nilesh@30092025# delete data model
    public function dataModelDelete($id)
    {
        if ($id != '') {
            $deleteUp = array("deleted_at" => CURRENT_DATETIME);
            $this->SitefunctionIot->updateData("data_model", "data_model_id", $id, $deleteUp);
            #ActivityLog-start @Nilesh@05112026 Digital Twin data model delete
            $logData = [
                "action" => "delete",
                "table_name" => "data_model",
                "table_id" => $id,
                "log_type" => 'data_model_delete',
                "additional_data" => "Digital Twin Data Model delete, data_model_id = " . $id,
                "existing_entry" => null
            ];
            $this->ActivityLogModel->log_activity($logData);
            #ActivityLog-end
            $this->session->set_flashdata('success', 'Deleted Successfully.');
            redirect($_SERVER['HTTP_REFERER']);
        }
    }
    // end

    public function check_column_exists()
    {
        $data_model_id = $this->input->post('data_model_id');
        $column_name   = $this->input->post('column_name');
        //@Nilesh@15102026## - Reserved system columns cannot be used as a parameter column
        $reservedMessage = $this->reservedDataModelColumnMessage($column_name);
        if ($reservedMessage !== '') {
            echo json_encode(['status' => 'error', 'message' => $reservedMessage]);
            return;
        }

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
        //@Nilesh@06102025#brokenaccesscontrol, You can pass specific roles here if needed
        $this->UrlAccessModel->canAcessDigitalTwin(array(2,7));
        // end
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
                    //@Nilesh@15102026## - Reserved system columns cannot be added from a CSV upload
                    $reservedMessage = $this->reservedDataModelColumnMessage($data_tag_column);
                    if ($reservedMessage !== '') {
                        $error .= ' ' . $reservedMessage . '</br>';
                        continue;
                    }
                    //@Nilesh@15102026## - Reject a CSV length that is not a positive number
                    if (!$this->isPositiveDataModelLength($data_tag_length)) {
                        $error .= ' Length must be a positive number.</br>';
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
                            $d_length = !empty($d_length) ? ($d_length < 10 ? 10 : $d_length) : 10;
                            // precision should be 5
                            $precision = 10;
                            $size = 'FLOAT(' . $d_length . ', ' . $precision . ')';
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

                        $rCheck = $this->runDataModelQuery("SHOW COLUMNS FROM $tbl_name LIKE '" . $data_tag_column . "' ");
                        if ($rCheck === false) {
                            $error .= ' Unable to save the parameter. Please try again.</br>';
                            continue;
                        }
                        if ($rCheck->num_rows() > 0) {
                            //$this->db->query("ALTER TABLE $tbl_name MODIFY COLUMN `" . $data_tag_column . "`  " . $size . " ");
                        } else {
                            $added = $this->runDataModelQuery("ALTER TABLE $tbl_name ADD COLUMN `" . $data_tag_column . "`  " . $size . " NULL DEFAULT NULL AFTER `created_at` ");
                            if ($added === false) {
                                $error .= ' Unable to save the parameter. Please try again.</br>';
                                continue;
                            }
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

    private function invalidDataModelColumnMessage($columns)
    {
        if (!is_array($columns)) {
            $columns = array($columns);
        }
        foreach ($columns as $column) {
            $column = trim((string) $column);
            if ($column === '') {
                continue;
            }
            if ($this->isValidColumnName($column) !== 1) {
                return 'Use only letters, numbers, and underscore, starting with a letter.';
            }
        }
        return '';
    }

    //@Nilesh@15102026## - Columns created with every data model table
    private function reservedDataModelColumns()
    {
        return array('id', 'created_at', 'updated_at', 'deleted_at', 'reference_audit_id');
    }

    //@Nilesh@15102026## - Return a message when a column name is reserved, otherwise empty
    private function reservedDataModelColumnMessage($columns)
    {
        if (!is_array($columns)) {
            $columns = array($columns);
        }
        foreach ($columns as $column) {
            $name = strtolower(trim((string) $column));
            if (in_array($name, $this->reservedDataModelColumns(), true)) {
                return 'Column name ' . $name . ' is a reserved column name.';
            }
        }
        return '';
    }

    //@Nilesh@15102026## - A data model name may use letters, numbers, spaces, hyphens, and underscores
    private function isAllowedDataModelName($name)
    {
        if (!is_string($name)) {
            return false;
        }
        return preg_match('/^[A-Za-z0-9][A-Za-z0-9 _-]*$/', trim($name)) === 1;
    }

    //@Nilesh@19102026## - Message when one submit repeats a data model name
    private function duplicateDataModelNameMessage($names)
    {
        if (!is_array($names)) {
            return '';
        }
        $rowsByName = array();
        foreach ($names as $index => $name) {
            $key = $this->duplicateDataModelNameKey($name);
            if ($key === '') {
                continue;
            }
            if (!isset($rowsByName[$key])) {
                $rowsByName[$key] = array();
            }
            $rowsByName[$key][] = $index + 1;
        }
        foreach ($rowsByName as $rows) {
            $message = $this->formatDuplicateDataModelRows($rows);
            if ($message !== '') {
                return $message;
            }
        }
        return '';
    }

    //@Nilesh@19102026## - Blank names are handled separately. Compare the rest without case differences.
    private function duplicateDataModelNameKey($name)
    {
        if (!is_string($name)) {
            return '';
        }
        return strtolower(trim($name));
    }

    //@Nilesh@19102026## - Rows are numbered from the top of the add form
    private function formatDuplicateDataModelRows($rows)
    {
        $count = count($rows);
        if ($count < 2) {
            return '';
        }
        if ($count === 2) {
            return 'Duplicate name in rows ' . $rows[0] . ' and ' . $rows[1] . '.';
        }
        $last = array_pop($rows);
        return 'Duplicate name in rows ' . implode(', ', $rows) . ' and ' . $last . '.';
    }

    //@Nilesh@19102026## - Trim posted data model names without changing a non-list value
    private function trimDataModelNames($names)
    {
        if (!is_array($names)) {
            return $names;
        }
        foreach ($names as $key => $name) {
            if (is_string($name)) {
                $names[$key] = trim($name);
            }
        }
        return $names;
    }

    //@Nilesh@15102026## - Message when a data model name contains a character that is not allowed
    private function invalidDataModelNameMessage($names)
    {
        if ($names === null || $names === '') {
            return '';
        }
        if (!is_array($names)) {
            $names = array($names);
        }
        foreach ($names as $name) {
            //@Nilesh@19102026## - A name that is only spaces is blank and must not be saved
            if (is_string($name) && trim($name) === '') {
                return 'Data Model Name is required.';
            }
            if (!$this->isAllowedDataModelName($name)) {
                return 'Data model name can contain only letters, numbers, spaces, hyphens, and underscores.';
            }
        }
        return '';
    }

    //@Nilesh@15102026## - A blank length keeps the existing default; any other value must be 1 or greater
    private function isPositiveDataModelLength($length)
    {
        if ($length === null) {
            return true;
        }
        $length = trim((string) $length);
        if ($length === '') {
            return true;
        }
        return preg_match('/^[1-9][0-9]*$/', $length) === 1;
    }

    //@Nilesh@15102026## - Message for a length that is zero, negative, or not a whole number
    private function invalidDataModelLengthMessage($lengths)
    {
        if (!is_array($lengths)) {
            $lengths = array($lengths);
        }
        foreach ($lengths as $length) {
            if (!$this->isPositiveDataModelLength($length)) {
                return 'Length must be a positive number.';
            }
        }
        return '';
    }

    //@Nilesh@15102026## - Log a failed data-model query and keep the SQL off the page
    private function runDataModelQuery($sql)
    {
        $dbDebug = $this->db->db_debug;
        $this->db->db_debug = false;
        $result = $this->db->query($sql);
        $this->db->db_debug = $dbDebug;
        if ($result !== false) {
            return $result;
        }
        $error = $this->db->error();
        $code = is_array($error) ? (string) ($error['code'] ?? '') : '';
        $message = is_array($error) ? (string) ($error['message'] ?? '') : '';
        log_message('error', 'Data model query failed. Code: ' . $code . ' Message: ' . $message . ' SQL: ' . $sql);
        return false;
    }
    // end

    // @Nilesh@03122025# edit data-model 
    public function dataModelAddView()
    {
        //@Nilesh@06102025#brokenaccesscontrol, You can pass specific roles here if needed
        $this->UrlAccessModel->canAcessDigitalTwin(array(2,7));
        // end
        $id = $this->input->get('id');
        $this->data['id'] = $id;
        $this->data['edit_data'] = $this->SitefunctionIot->get_data_by_id("data_model","data_model_id",$id,"*",array("deleted_at"=>"0000-00-00 00:00:00"),"","","","row");
        $this->load->view('data_model/add_data_model_show', $this->data);
    }
    // end

    // @Nilesh@03102025#- data model mapping with modules 
    public function machineMapView()
    {
         //@Nilesh@06102025#brokenaccesscontrol, You can pass specific roles here if needed
        $this->UrlAccessModel->canAcessDigitalTwin(array(2,7));
        // end
        $data_model_id = $this->input->get("data_model_id");
        if (!$data_model_id) {
            return "";
        }
        $data['data_model_id'] = $data_model_id;
        $data['module_list'] = $this->ModuleModel->getModulesFromCompanyIds(array('id' => $this->company_id));
        $data['data_model_data'] = $this->SitefunctionIot->get_data_by_id("data_model","data_model_id",$data_model_id,"*",array("deleted_at"=>"0000-00-00 00:00:00"),"","","","row");

        $data['modules_assigned'] = !empty($data['data_model_data']->module_id) ? $data['data_model_data']->module_id : "";
        $data['users_assigned'] = !empty($data['data_model_data']->assign_users) ? $data['data_model_data']->assign_users : "";
        if($data["data_model_data"]->module_id) {
            $module_users = $this->db->select("user_id, CONCAT(firstname, ' ', lastname) as name ", false)
                                ->from('users')
                                ->where("CONCAT(',', '{$data['modules_assigned']}', ',') REGEXP CONCAT(',(', REPLACE(user_modules, ',', '|'), '),')")
                                ->where('deleted_at', '0000-00-00 00:00:00')
                                ->where_not_in('user_role', [1, 2]);
        
            // Execute and return results
            $userData = $this->db->get()->result();
            $data['users'] = $userData;
        }
        // echo "<pre>";print_r($data);exit;

        $this->load->view("data_model/data_model_map", $data);
    }
    // end

    // @Nilesh@03102025#- data model mapping with modules store
    public function dataModelMap(){
        $data_model_id = $this->input->post('data_model_id');
        $modules = $this->input->post('modules');
        $users = $this->input->post('userss');
        
        if($data_model_id > 0 && !empty($modules)){
            if(!empty($modules)){
                $update_arr['module_id'] = implode(",",$modules);
            }

            if(!empty($users)) {
                $update_arr['assign_users'] = implode(',', $users);
            }

            $update_arr['updated_at'] = CURRENT_DATETIME;

            $this->SitefunctionIot->updateData("data_model", "data_model_id", $data_model_id, $update_arr);
            $this->session->set_flashdata('success', 'Update Successfully.');
        }
        redirect($_SERVER['HTTP_REFERER'],"refresh");
    }
    // end

    // @Nilesh@03102025#- check data model already exists 
    public function check_model_exists()
    {
        $data_model_id   = (int) $this->input->post('data_model_id');
        $column_name   = $this->input->post('column_name');
        if (is_string($column_name)) {
            $column_name = trim($column_name);
        }
        //@Nilesh@15102026## - Reject a data model name that contains characters outside the allowed set
        $nameMessage = $this->invalidDataModelNameMessage($column_name);
        if ($nameMessage !== '') {
            echo json_encode(['status' => 'error', 'message' => $nameMessage]);
            return;
        }
        //@Nilesh@19102026## - A blank stored name is not this name. Exclude the row being edited so it can be renamed.
        $this->db->where('data_model_name', $column_name)
            ->where('deleted_at', '0000-00-00 00:00:00');
        if ($data_model_id > 0) {
            $this->db->where('data_model_id !=', $data_model_id);
        }
        $exists = $this->db->get('data_model')->row();

        

        if ($exists) {
            echo json_encode(['status' => 'error', 'message' => 'Data Model name <strong>' . htmlspecialchars((string) $column_name, ENT_QUOTES, 'UTF-8') . '</strong> already exists']);
        } else {
            echo json_encode(['status' => 'ok']);
        }
    }
    // end

    public function dataModelList(){
       
        $this->data['module_id'] = $this->module_id;
        $this->data['model_list'] = $this->SitefunctionIot->get_data_model_list($this->module_id,$this->company_id);
       
        $this->data['data_model_label_data'] = $this->Sitefunction->dynamicLabelWithDisplay(array('labelKey' => 'data_model','module_id' => $this->module_id));
        $this->load->view('data_model/data_model_list', $this->data);
    }

    public function dataModelDetail()
    {
        $data_model_id = $this->input->get('data_model_id');
        $id = $this->input->get('id');

        $columns_list = $this->SitefunctionIot->tableFieldList("data_model_".$data_model_id);
        $tags_list = $section_data = $this->db->select('data_tag_id,data_model_id,data_tag_name,data_tag_column,order_sequence')
            ->from('data_model_tags')
            ->where('data_model_id',$data_model_id)
            ->where('deleted_at','0000-00-00 00:00:00')
            ->order_by("CASE WHEN (order_sequence = 0 OR order_sequence IS NULL) THEN data_tag_id ELSE order_sequence END", "ASC")
            ->get()
            ->result();
        // Fetch columns marked as qr_string = 1 @bhavesh@30122025
        $qrStringData = $this->db->select('data_tag_column')
            ->from('data_model_tags')
            ->where('data_model_id', $data_model_id)
            ->where('qr_string', 1)
            ->where('deleted_at', '0000-00-00 00:00:00')
            ->order_by("CASE WHEN (order_sequence = 0 OR order_sequence IS NULL) THEN data_tag_id ELSE order_sequence END", "ASC");
        $columns_result = $this->db->get()->result_array();

        // Build column list with CONCAT_WS
        $column_list = [];
        foreach ($columns_result as $col) {
            $column_name = $col['data_tag_column'];
            $column_list[] = "IFNULL(`{$column_name}`, '')"; // Handle NULL values
        }
        $qr = '';
        // Build and execute dynamic query
        if (!empty($column_list)) {
            // Concatenate columns with '/'
            $concat_expression = "CONCAT_WS('/', " . implode(', ', $column_list) . ") as concatenated_values";
            
            $this->db->select($concat_expression)
                ->from("data_model_".$data_model_id)
                ->where('id', $id);
            $qr_string = $this->db->get()->row();
            
            $qr = $qr_string->concatenated_values;
        }

        $qrCode = $this->generateQRDataModel($qr); // Generate QR code image

        $data_model_detail = $this->SitefunctionIot->get_data_by_id("data_model_".$data_model_id,"id",$id,"*",array("deleted_at"=>"0000-00-00 00:00:00"),"","","","row");
        $this->load->view("data_model/data_model_detail", [
            'data_model_detail' => $data_model_detail,
            'columns_list' => $columns_list,
            'tags_list' => $tags_list,
            'qr_string' => $qr,
            'qrCode' => $qrCode
        ]);
    }

    public function dataModelLineup($data_model_id){
        $limit = 25; // Show 10 records per page
        $page = $this->input->get('page') ?? 0;
        $offset = $page;
        $search = trim((string) ($this->input->get('search') ?? ''));

        $listData = $this->getDataModelLineupListData($data_model_id, $search, $limit, $offset);
        if ($listData === null) {
            $this->session->set_flashdata('error', 'Raw Table not exists.');
            redirect($_SERVER['HTTP_REFERER'],"refresh");
        }

        if ($offset > 0 && $listData['total_rows'] > 0 && $offset >= $listData['total_rows']) {
            redirect(site_url('admin/data/model/lineup/' . $data_model_id) . ($search !== '' ? '?search=' . rawurlencode($search) : ''));
        }

        $data_model_label_data = $this->Sitefunction->dynamicLabelWithDisplay(array('labelKey' => 'data_model','module_id' => $this->module_id));

        $this->load->view('data_model/data_model_lineup', [
            'row_list' => $listData['row_list'],
            'unique_column' => $listData['unique_column'],
            'columns_list' => $listData['columns_list'],
            'tags_list' => $listData['tags_list'],
            'pagination_links' => $listData['pagination_links'],
            'data_model_id' => $data_model_id,
            'data_model_label_data' => $data_model_label_data,
            'search' => $search,
            'offset' => $offset,
        ]);
    }

    public function showDataModelData($data_model_id,$unique_id=NULL){
        $limit = 25; // Show 10 records per page
        $page = $this->input->get('page') ?? 0;
        $offset = $page;

        $unique_id = $this->resolveDataModelQuestionAnswerId($unique_id);
        $search = trim((string) ($this->input->get('search') ?? ''));

        $listData = $this->getDataModelShowListData($data_model_id, $unique_id, $search, $limit, $offset);
        if ($listData === null) {
            $this->session->set_flashdata('error', 'Raw Table not exists.');
            redirect($_SERVER['HTTP_REFERER'],"refresh");
        }

        if ($offset > 0 && $listData['total_rows'] > 0 && $offset >= $listData['total_rows']) {
            $redirect_url = site_url('admin/data/model/data/edit/' . $data_model_id);
            $redirect_query = http_build_query(array_filter([
                'question_answer_id' => $unique_id !== '' ? $unique_id : null,
                'search' => $search !== '' ? $search : null,
            ]));
            redirect($redirect_url . ($redirect_query !== '' ? '?' . $redirect_query : ''));
        }

        $data_model_label_data = $this->Sitefunction->dynamicLabelWithDisplay(array('labelKey' => 'data_model','module_id' => $this->module_id));
        $data_model = $this->SitefunctionIot->get_data_by_id("data_model","data_model_id",$data_model_id,"*",array("deleted_at"=>"0000-00-00 00:00:00"),"","","","row");
        $assigned_users = $data_model->assign_users;

        $this->load->view('data_model/data_model_show', [
            'row_list' => $listData['row_list'],
            'columns_list' => $listData['columns_list'],
            'tags_list' => $listData['tags_list'],
            'pagination_links' => $listData['pagination_links'],
            'data_model_id' => $data_model_id,
            'data_model_label_data' => $data_model_label_data,
            'assigned_users' => $assigned_users ?? '',
            'assignee_delete' => $listData['assignee_delete'],
            'unique_column' => $listData['unique_column'],
            'column_value' => $unique_id,
            'limit' => $limit,
            'offset' => $offset,
            'search' => $search,
            'multi_print' => $this->isDataModelMultiPrintEnabled($data_model) ? 1 : 0,
        ]);

    }

    public function ajaxDataModelShowList($data_model_id, $unique_id = NULL)
    {
        $unique_id = $this->resolveDataModelQuestionAnswerId($unique_id);
        $search = trim((string) ($this->input->get('search') ?? ''));
        $limit = 25;
        $offset = max(0, (int) ($this->input->get('page') ?? 0));

        $listData = $this->getDataModelShowListData($data_model_id, $unique_id, $search, $limit, $offset);
        if ($listData === null) {
            echo json_encode(['status' => 'error', 'message' => 'Raw Table not exists.']);
            return;
        }

        if ($offset > 0 && $listData['total_rows'] > 0 && $offset >= $listData['total_rows']) {
            $offset = 0;
            $listData = $this->getDataModelShowListData($data_model_id, $unique_id, $search, $limit, 0);
        }

        $tbody = $this->load->view('data_model/partials/data_model_show_tbody', [
            'row_list' => $listData['row_list'],
            'tags_list' => $listData['tags_list'],
            'columns_list' => $listData['columns_list'],
            'data_model_id' => $data_model_id,
            'assignee_delete' => $listData['assignee_delete'],
            'multi_print' => $this->isDataModelMultiPrintEnabled($data_model_id) ? 1 : 0,
        ], true);

        echo json_encode([
            'status' => 'success',
            'tbody' => $tbody,
            'pagination' => $listData['pagination_links'],
            'total_rows' => $listData['total_rows'],
            'offset' => $offset,
        ]);
    }

    public function ajaxDataModelLineupList($data_model_id)
    {
        $search = trim((string) ($this->input->get('search') ?? ''));
        $limit = 25;
        $offset = max(0, (int) ($this->input->get('page') ?? 0));

        $listData = $this->getDataModelLineupListData($data_model_id, $search, $limit, $offset);
        if ($listData === null) {
            echo json_encode(['status' => 'error', 'message' => 'Raw Table not exists.']);
            return;
        }

        if ($offset > 0 && $listData['total_rows'] > 0 && $offset >= $listData['total_rows']) {
            $offset = 0;
            $listData = $this->getDataModelLineupListData($data_model_id, $search, $limit, 0);
        }

        $tbody = $this->load->view('data_model/partials/data_model_lineup_tbody', [
            'row_list' => $listData['row_list'],
            'unique_column' => $listData['unique_column'],
            'data_model_id' => $data_model_id,
        ], true);

        echo json_encode([
            'status' => 'success',
            'tbody' => $tbody,
            'pagination' => $listData['pagination_links'],
            'total_rows' => $listData['total_rows'],
            'offset' => $offset,
        ]);
    }

    // @Nilesh@15042024-update batch row table data
    public function updateTableData(){
        $data_model_id = $this->input->post('data_model_id');
        $id = $this->input->post('id');
        if($data_model_id) {
            $tablename = "data_model_".$data_model_id;
            $columns = $this->SitefunctionIot->tableFieldList($tablename);
            $postData = $this->input->post();
            // echo "<pre>";print_r($columns);exit;
            foreach ($id as $key => $idvalue) {
                $insert_data = array();
                foreach ($columns as $ckey => $colName) {
                    if($colName != 'created_at' && $colName != 'id'  && $colName != 'updated_at' && $colName != 'deleted_at' && $colName != 'reference_audit_id'){
                        $value = $postData[$colName][$key] ?? '';
                        $insert_data[$colName] = is_string($value) ? trim($value) : $value;
                    }
                }
                $insert_data['updated_at'] = CURRENT_DATETIME;
                if(!empty($idvalue) && $idvalue > 0){
                    $this->SitefunctionIot->updateData($tablename,"id",$idvalue,$insert_data);
                    $this->session->set_flashdata('success', 'Table data updated successfully.');
                }else{
                    $insert_data['created_at'] = CURRENT_DATETIME;
                    $this->SitefunctionIot->insertData($tablename,$insert_data);
                    $this->session->set_flashdata('success', 'Table data inserted successfully.');
                }
            }
        }else{
            $this->session->set_flashdata('error', 'Resource Id Required.');
        }
        redirect($_SERVER['HTTP_REFERER']);die();
    }
    // @Nilesh@06102025 delete table row data
    public function deleteTableRow(){
        $data_model_id = $this->input->get('data_model_id');
        $id = $this->input->get('id');
        if($id && $data_model_id){
            $tablename = "data_model_".$data_model_id;
            $this->SitefunctionIot->deleteData($tablename,"id",$id);
            #ActivityLog-start @Nilesh@05112026 Digital Twin data model row delete
            $logData = [
                "action" => "delete",
                "table_name" => $tablename,
                "table_id" => $id,
                "log_type" => 'data_model_row_delete',
                "additional_data" => "Digital Twin Data Model row delete, data_model_id = " . $data_model_id . ", id = " . $id,
                "existing_entry" => null
            ];
            $this->ActivityLogModel->log_activity($logData);
            #ActivityLog-end
            echo json_encode("success");
        }
    }

    public function exportRowTable()
    {

        $data_model_id = $this->input->get("data_model_id");
        if (!$data_model_id) {
            return "";
        }
        $tablename = "data_model_" . $data_model_id;
        if (!$this->db->table_exists($tablename)) {
            return false;
        }

        $columns = $this->db->list_fields($tablename);

        $tags_column = $this->SitefunctionIot->get_data_by_id("data_model_tags","data_model_id",$data_model_id,"*",array("deleted_at" => "0000-00-00 00:00:00"),"data_tag_id","ASC"); 

        $object = new Spreadsheet();
        $object->setActiveSheetIndex(0);
        $columnIndex = 1;
        foreach ($tags_column as $field) {
            if (in_array($field->data_tag_column, $columns)) {
                $columnLetter = Coordinate::stringFromColumnIndex($columnIndex); // Convert numeric index to column letter
                $object->getActiveSheet()->setCellValue($columnLetter . '1', $field->data_tag_column);
                // $object->getActiveSheet()->setCellValue($columnLetter . '2', $field->data_tag_column);
                $columnIndex++;
            }
        }

        $object_writer = IOFactory::createWriter($object, 'Xls');
        ob_start();
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="' . $tablename . '.xls"');
        $object_writer->save('php://output');
        $xlsData = ob_get_contents();
        ob_end_clean();
        $response = array(
            'op' => 'ok',
            'name' => $tablename . '.xls',
            'file' => "data:application/vnd.ms-excel;base64," . base64_encode($xlsData)
        );
        die(json_encode($response));
        return true;
    }

    public function exportTagRef()
    {
        $data_model_id = $this->input->get("data_model_id");
        if (!$data_model_id) {
            return "";
        }

        $tags_column = $this->SitefunctionIot->get_data_by_id("data_model_tags","data_model_id",$data_model_id,"*",array("deleted_at" => "0000-00-00 00:00:00"),"data_tag_id","ASC");

        $object = new Spreadsheet();
        $object->setActiveSheetIndex(0);

        // Set header row
        $object->getActiveSheet()->setCellValue('A1', 'Tag Name');
        $object->getActiveSheet()->setCellValue('B1', 'Column Name');

        $rowIndex = 2; // Start writing data from the second row

        foreach ($tags_column as $row) {
            $object->getActiveSheet()->setCellValue('A' . $rowIndex, $row->data_tag_name);
            $object->getActiveSheet()->setCellValue('B' . $rowIndex, $row->data_tag_column);
            $rowIndex++;
        }

        $object_writer = IOFactory::createWriter($object, 'Xls'); // Use 'Xls' for compatibility
        ob_start();
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="export_column_reference.xls"');
        $object_writer->save('php://output');
        $xlsData = ob_get_contents();
        ob_end_clean();

        $response = [
            'op' => 'ok',
            'name' => 'export_column_reference.xls',
            'file' => "data:application/vnd.ms-excel;base64," . base64_encode($xlsData)
        ];

        die(json_encode($response));
        return true;
    }

     public function uploadMachineData()
    {
        $data = json_decode($this->input->post("data"));
        $data_model_id = $data->data_model_id ?? 0;
        if (!$data_model_id) {
            return false;
        }
        $tablename = "data_model_" . $data_model_id;
        if (!$this->db->table_exists($tablename)) {
            $response = array(
                'status' => 'error',
                'message' => 'Table ' . $tablename . ' does not exist!'
            );
            echo json_encode($response);
            exit;
        }

        // Get unique column info for validation (if needed) @bhavesh@18122025
        $data_model_tag = $this->SitefunctionIot->get_data_by_id("data_model_tags","data_model_id",$data_model_id,"*",array("deleted_at"=>"0000-00-00 00:00:00", "is_unique"=>1),"","","","row");
        $unique_column = $data_model_tag->data_tag_column ?? '';    // Column marked as unique @bhavesh@18122025
        // if no unique column is defined, then reference_audit_id will be used from $tablename table

        // if($unique_column == ''){
        //     $response = array(
        //         'status' => 'error',
        //         'message' => 'Unique column not defined in data model tags!'
        //     );
        //     echo json_encode($response);
        //     exit;
        // }

        if (!isset($_FILES["machine_data_file"]["name"])) {
            $response = array(
                'status' => 'error',
                'message' => 'Please select excel file.'
            );
            echo json_encode($response);
            exit;
        }
        $path = $_FILES["machine_data_file"]["tmp_name"];

        $object = IOFactory::load($path);
        $worksheet = $object->getActiveSheet();
        //  Read header row (1st row)
        $column_array = [];
        $headerRow = 1;
        $highestRow = $worksheet->getHighestRow();
        $highestColumn = $worksheet->getHighestColumn();

        //  Validation: maximum 1600 rows allowed
        if ($highestRow > 1600) {
            $response = array(
                'status' => 'error',
                'message' => 'Excel file exceeds the maximum limit of 1600 rows. Only up to 1600 rows are allowed.'
            );
            echo json_encode($response);
            exit;
        }
        $cellIterator = $worksheet->getRowIterator($headerRow, $headerRow)->current()->getCellIterator();
        $cellIterator->setIterateOnlyExistingCells(false);

        foreach ($cellIterator as $cell) {
            $colname = trim($cell->getValue());
            if ($colname != '') {
                $checkCol = $this->db->query("SHOW COLUMNS FROM `$tablename` LIKE '$colname'");
                if ($checkCol->num_rows() > 0) {
                    $column_array[] = $colname;
                }
            }
        }

        // ✅ Now read data rows
        $data_array = [];
        $uniqueValue = '';  // Variable to hold unique column value @bhavesh@18122025
        for ($row = 2; $row <= $highestRow; $row++) {
            $data_object = new stdClass();
            $upload_status = false;

            foreach ($column_array as $col_key => $col_id) {
                $columnLetter = Coordinate::stringFromColumnIndex($col_key + 1);
                $cell = $worksheet->getCell($columnLetter . $row);
                $tag_data = trim($cell->getFormattedValue() ?? $cell->getValue() ?? '');

                if ($tag_data !== '') {
                    $upload_status = true;
                }
                // Handle unique column value assignment @bhavesh@18122025
                if($row == 2 && $col_id == $unique_column) { 
                    $uniqueValue = $tag_data; // Store unique value from first data row
                }
                $data_object->$col_id = ($col_id == $unique_column) ? $uniqueValue : $tag_data; // Assign unique value if column matches unique column @bhavesh@18122025
            }

            if ($upload_status) {
                // Handle reference_audit_id generation
                if($row == 2){
                    // For first data row, generate reference_audit_id
                    $referenceID = $this->SitefunctionIot->get_data_by_id($tablename,"reference_audit_id","EX_","reference_audit_id",array("deleted_at"=>"0000-00-00 00:00:00"),"id","DESC","1","row",true);
                    //echo $this->db->last_query();exit;
                    if($referenceID && !empty($referenceID->reference_audit_id)){
                        $ref = explode("_",$referenceID->reference_audit_id);
                        $data_object->reference_audit_id = 'EX_'.intval($ref[1]+1);
                    }else{
                        $data_object->reference_audit_id = 'EX_1';
                    }
                }else{
                    // For subsequent rows, use the last inserted reference_audit_id
                    $last_ref = end($data_array);
                    $data_object->reference_audit_id = $last_ref->reference_audit_id ?? '';
                }
                $data_object->created_at = CURRENT_DATETIME;
                $data_object->updated_at = CURRENT_DATETIME;
                $data_array[] = $data_object;
            }
        }
        
        if (!empty($data_array) && count($data_array) > 0) {
            $this->db->insert_batch($tablename, $data_array);
            $response = array(
                'status' => 'success',
                'message' => 'data inserted Successfully.'
            );
            echo json_encode($response);
            exit();
        }else{
            $response = array(
                'status' => 'error',
                'message' => 'Data not found!'
            );
            echo json_encode($response);
            exit();
        }

    }
    public function indexStatusChange(){
        $status = $this->input->post("status");
        $data_tag_column = trim((string) $this->input->post("data_tag_column"));
        $data_model_id = (int) $this->input->post("data_model_id");

        if ($this->isValidColumnName($data_tag_column) !== 1) {
            echo json_encode('Column name is not valid.');
            return;
        }

        $tablename = 'data_model_' . $data_model_id;
        if($this->db->table_exists($tablename)){
            $rCheck = $this->db->query('SHOW COLUMNS FROM `' . $tablename . '` LIKE ' . $this->db->escape($data_tag_column));
            // echo $this->db->last_query();exit;
            if ($rCheck->num_rows() > 0) {
                $index_name = 'idx_' . $data_tag_column;
                if($status == 1){
                    $this->db->query('CREATE INDEX `' . $index_name . '` ON `' . $tablename . '` (`' . $data_tag_column . '`)');
                    echo json_encode("Index created successfully on " . $data_tag_column);
                }else{
                    $indexExists = $this->db->query("SHOW INDEX FROM `{$tablename}` WHERE Key_name = " . $this->db->escape($index_name));

                    if ($indexExists->num_rows() > 0) {
                        $sql = "DROP INDEX `{$index_name}` ON `{$tablename}`";
                        $this->db->query($sql);

                        $error = $this->db->error();
                        if ($error['code'] == 0) {
                            echo json_encode("Index dropped for '{$data_tag_column}'");
                        } else {
                            echo json_encode($error['message']);
                        }
                    } else {
                        echo json_encode("No index found for '{$data_tag_column}'");
                    }
                }
            }else{
                echo json_encode("Column ". $data_tag_column. " doesn't exist in table ".$tablename);
            }
        }else{
            echo json_encode("Table ".$tablename. " does not found!");
        }
    }
    public function tagsOrderChange($data_model_id){

        $this->data['data_model_id'] = $data_model_id;

        $this->data['data_model'] = $this->SitefunctionIot->get_data_by_id("data_model","data_model_id",$data_model_id,"*",array("deleted_at"=>"0000-00-00 00:00:00"),"","","","row");

        $section_data = $this->db->select('data_tag_id,data_model_id,data_tag_name,data_tag_column,order_sequence')
            ->from('data_model_tags')
            ->where('data_model_id',$data_model_id)
            ->where('deleted_at','0000-00-00 00:00:00')
            ->order_by("CASE WHEN (order_sequence = 0 OR order_sequence IS NULL) THEN data_tag_id ELSE order_sequence END", "ASC")
            ->get()
            ->result();
        $this->data['section_data'] = $section_data;

        $this->data['active_twin'] = 'data_model';
        $this->load->view('data_model/data_model_tag_sort', $this->data);

    }
    public function changeTagsOrderSequence(){
        $section = array_filter(is_array($_POST['section']) ? $_POST['section'] : []);
        $s = 1;
        foreach ($section as $k => $v) {
            $v['sort'] = !$v['sort'] ? $v['section'] : $v['sort']; 
            $sql = $this->db->query("UPDATE data_model_tags SET order_sequence=? WHERE data_tag_id=?", array($v['sort'], $v['section']));
        }
    }

    // @bhavesh@17122025 - unique status change for data model tags
    public function uniqueStatusChange(){
        $status = $this->input->post("is_unique");
        $data_tag_id = $this->input->post("data_tag_id");
        $data_model_id = $this->input->post("data_model_id");

        // update all is_unique to 0 for the data_model_id
        if($status == 1){
            $update_all = array("is_unique" => 0,"updated_at"=>CURRENT_DATETIME);
            $this->SitefunctionIot->updateData("data_model_tags", "data_model_id", $data_model_id, $update_all);
        }

        $update_array = array("is_unique" => $status,"updated_at"=>CURRENT_DATETIME);
        $this->SitefunctionIot->updateData("data_model_tags", "data_tag_id", $data_tag_id, $update_array);
        echo json_encode("Status Update Successfully");
    }
    // End - unique status change for data model tags
    #@Nilesh@13112025#column display status updated base on switch
    public function tagDispStatus(){
        $status = $this->input->post("status");
        $data_tag_id = $this->input->post("data_tag_id");
        if($data_tag_id){
            $update_array = array("disp_status" => $status,"updated_at"=>CURRENT_DATETIME);
            $this->SitefunctionIot->updateData("data_model_tags", "data_tag_id", $data_tag_id, $update_array);
            echo json_encode("Column Display Status Update Successfully");
        }
    }
    #end 

    /**
 * Handles AJAX request to update a single existing row.
 */
    public function updateSingleRow() {
        // Set content type to JSON
        header('Content-Type: application/json');

        $row_id = $this->input->post('id');
        $data_model_id = $this->input->post('data_model_id');
        $columns = $this->input->post('columns'); // This will be an array of [column_name => value]

        if (empty($row_id) || empty($data_model_id) || empty($columns)) {
            echo json_encode(['status' => 'error', 'message' => 'Missing data.']);
            return;
        }

        // Get the table name from the data model ID
        $table_name = "data_model_" . $data_model_id;
        if (!$this->db->table_exists($table_name)) {
            echo json_encode(['status' => 'error', 'message' => 'Invalid Data Model.']);
            return;
        }

        // Data to update
        $update_data = [];
        $columns = $this->trimDataModelColumnValues(is_array($columns) ? $columns : []);
        foreach ($columns as $column_name => $value) {
            $update_data[$column_name] = $value;
        }

        $update_data['updated_at'] = CURRENT_DATETIME;
        // Perform the update
        $this->db->where('id', $row_id);
        $success = $this->db->update($table_name, $update_data);

        if ($success) {
            echo json_encode(['status' => 'success']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Database update failed.']);
        }
    }

    /**
     * Handles AJAX request to save a new row.
     */
    public function saveNewRow() {
        // Set content type to JSON
        header('Content-Type: application/json');

        $data_model_id = $this->input->post('data_model_id');
        $columns = $this->input->post('columns'); // This will be an array of [column_name => value]

        if (empty($data_model_id) || empty($columns)) {
            echo json_encode(['status' => 'error', 'message' => 'Missing data.']);
            return;
        }

        // Get the table name
        $table_name = "data_model_" . $data_model_id;
        if (!$this->db->table_exists($table_name)) {
            echo json_encode(['status' => 'error', 'message' => 'Invalid Data Model.']);
            return;
        }
        // Data to insert
        $insert_data = [];
        $columns = $this->trimDataModelColumnValues(is_array($columns) ? $columns : []);
        foreach ($columns as $column_name => $value) {
            $insert_data[$column_name] = $value;
        }

        $insert_data['updated_at'] = CURRENT_DATETIME;
        $insert_data['created_at'] = CURRENT_DATETIME;

        // Perform the insert
        $success = $this->db->insert($table_name, $insert_data);
        $new_id = $this->db->insert_id();

        if ($success) {
            echo json_encode(['status' => 'success', 'new_id' => $new_id]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Database insert failed.']);
        }
    }

    // @bhavesh@30122025 - QR string for data model tags
    public function qrStringChange(){
        $status = $this->input->post("qr_string");
        $data_tag_id = $this->input->post("data_tag_id");
        $data_model_id = $this->input->post("data_model_id");

        $update_array = array("qr_string" => $status,"updated_at"=>CURRENT_DATETIME);
        $this->SitefunctionIot->updateData("data_model_tags", "data_tag_id", $data_tag_id, $update_array);
        echo json_encode("Status Update Successfully");
    }
    // End - QR string for data model tags

    public function generateQRDataModel($text = '') {
        // Load the necessary libraries and configurations
        $this->load->library('ci_qr_code');
        $this->config->load('qr_code');
        
        // Configure QR code
        $config['cacheable']    = $this->config->item('cacheable');
        $config['cachedir']     = $this->config->item('cachedir');
        $config['errorlog']     = $this->config->item('errorlog');
        $config['ciqrcodelib']  = $this->config->item('ciqrcodelib');
        $config['quality']      = $this->config->item('quality');
        $config['size']         = $this->config->item('size');
        $config['black']        = $this->config->item('black');
        $config['white']        = $this->config->item('white');
        
        $this->ci_qr_code->initialize($config);

        // Start output buffering
        ob_start();
        
        // Generate QR code directly to output buffer
        $params = array(
            'data'  => $text,
            'level' => 'H',
            'size'  => 2
        );
        
        // Output QR code as PNG image
        $this->ci_qr_code->generate($params);

        // Get the image data
        $imageData = ob_get_clean();

        return $imageData;
    }

    public function downloadQRDataModel() {
        // Load the necessary libraries and configurations
        $this->load->library('ci_qr_code');
        $this->config->load('qr_code');

        $this->input->get('text') ? $text = $this->input->get('text') : $text = '';
        
        // Configure QR code
        $config['cacheable']    = $this->config->item('cacheable');
        $config['cachedir']     = $this->config->item('cachedir');
        $config['errorlog']     = $this->config->item('errorlog');
        $config['ciqrcodelib']  = $this->config->item('ciqrcodelib');
        $config['quality']      = $this->config->item('quality');
        $config['size']         = $this->config->item('size');
        $config['black']        = $this->config->item('black');
        $config['white']        = $this->config->item('white');
        
        $this->ci_qr_code->initialize($config);

        // Clear any previous output
        if (ob_get_level()) {
            ob_end_clean();
        }

        // Set headers for download
        header('Content-Type: image/png');
        header('Content-Disposition: attachment; filename="qrcode_' . urlencode($text) . '.png"');
        header('Cache-Control: no-cache, no-store, must-revalidate');
        header('Pragma: no-cache');
        header('Expires: 0');
        
        // Generate QR code directly to output
        $params = array(
            'data'  => $text,
            'level' => 'H',
            'size'  => 4
        );
        
        $this->ci_qr_code->generate($params);
        exit;
    }

    //
    public function fieldEditableChange(){
        $status = $this->input->post("editable");
        $data_tag_id = $this->input->post("data_tag_id");
        $data_model_id = $this->input->post("data_model_id");

        $update_array = array("editable" => $status,"updated_at"=>CURRENT_DATETIME);
        $this->SitefunctionIot->updateData("data_model_tags", "data_tag_id", $data_tag_id, $update_array);
        echo json_encode("Status Update Successfully");
    }

    public function exportDataModelData()
    {
        $data_model_id = $this->input->get("data_model_id");
        $unique_value = $this->input->get("unique_value");
        if (!$data_model_id) {
            return "";
        }

        $limit = 25; // Show 10 records per page
        $page = $this->input->get('page') ?? 0;
        $offset = $page;

        $tablename = "data_model_" . $data_model_id;
        if (!$this->db->table_exists($tablename)) {
            return false;
        }

        // Get unique column info for validation (if needed) @bhavesh@18122025
        $data_model_tag = $this->SitefunctionIot->get_data_by_id("data_model_tags","data_model_id",$data_model_id,"*",array("deleted_at"=>"0000-00-00 00:00:00", "is_unique"=>1),"","","","row");
        $unique_column = $data_model_tag->data_tag_column ?? 'reference_audit_id';    // Column marked as unique @bhavesh@18122025

        $columns = $this->db->list_fields($tablename);

        $tags_column = $this->SitefunctionIot->get_data_by_id("data_model_tags","data_model_id",$data_model_id,"*",array("deleted_at" => "0000-00-00 00:00:00"),"data_tag_id","ASC");
        $object = new Spreadsheet();
        $object->setActiveSheetIndex(0);

        $columnIndex = 1;
        foreach ($tags_column as $field) {
            if (in_array($field->data_tag_column, $columns)) {
                $columnLetter = Coordinate::stringFromColumnIndex($columnIndex); // Convert numeric index to column letter
                $object->getActiveSheet()->setCellValue($columnLetter . '1', $field->data_tag_column);
                // $object->getActiveSheet()->setCellValue($columnLetter . '2', $field->data_tag_column);
                $columnIndex++;
            }
        }

        $row_list = $this->db->where('created_at != ','0000-00-00 00:00:00')->where($unique_column,$unique_value)->where('deleted_at','0000-00-00 00:00:00')
                            ->limit($limit, $offset)
                            ->order_by('id','ASC')
                            ->get($tablename)
                            ->result();
        //echo $this->db->last_query();exit;
        $rowIndex = 2; // Start writing data from the second row
        if(!empty($row_list)){
            foreach($row_list as $key => $row) {
                $columnIndex = 1;
                foreach ($tags_column as $field) {
                    if (in_array($field->data_tag_column, $columns)) {
                        $columnLetter = Coordinate::stringFromColumnIndex($columnIndex); // Convert numeric index to column letter
                        $columnName = $field->data_tag_column;
                        
                        $object->getActiveSheet()->setCellValue($columnLetter . $rowIndex, $row->$columnName);
                        $columnIndex++;
                    }
                }
                $rowIndex++;
            }
        }

        $object_writer = IOFactory::createWriter($object, 'Xls'); // Use 'Xls' for compatibility
        ob_start();
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="export_data_model.xls"');
        $object_writer->save('php://output');
        $xlsData = ob_get_contents();
        ob_end_clean();

        $response = [
            'op' => 'ok',
            'name' => 'export_column_reference.xls',
            'file' => "data:application/vnd.ms-excel;base64," . base64_encode($xlsData)
        ];

        die(json_encode($response));
        return true;
    }
    //@bhavesh-02032026 assign user for editing data
    public function assignUserView()
    {
         //@Nilesh@06102025#brokenaccesscontrol, You can pass specific roles here if needed
        $this->UrlAccessModel->canAcessDigitalTwin(array(2,7));
        // end
        $tag_id = $this->input->get("tag_id");
        if (!$tag_id) {
            return "";
        }
        $data['tag_id'] = $tag_id;
        $data['module_list'] = $this->ModuleModel->getModulesFromCompanyIds(array('id' => $this->company_id));
        $dataModelTag = $this->SitefunctionIot->get_data_by_id("data_model_tags","data_tag_id",$tag_id,"*",array("deleted_at"=>"0000-00-00 00:00:00"),"","","","row");
        $data['data_model_data'] = $this->SitefunctionIot->get_data_by_id("data_model","data_model_id",$dataModelTag->data_model_id,"*",array("deleted_at"=>"0000-00-00 00:00:00"),"","","","row");

        $data['modules_assigned'] = !empty($data['data_model_data']->module_id) ? $data['data_model_data']->module_id : "";
        $data['users_assigned'] = !empty($dataModelTag->assign_users) ? $dataModelTag->assign_users : "";
        if($data["data_model_data"]->module_id) {
            $module_users = $this->db->select("user_id, CONCAT(firstname, ' ', lastname) as name ", false)
                                ->from('users')
                                ->where("CONCAT(',', '{$data['modules_assigned']}', ',') REGEXP CONCAT(',(', REPLACE(user_modules, ',', '|'), '),')")
                                ->where('deleted_at', '0000-00-00 00:00:00')
                                ->where_not_in('user_role', [1, 2]);
        
            // Execute and return results
            $userData = $this->db->get()->result();
            $data['users'] = $userData;
        }
        // echo "<pre>";print_r($data);exit;

        $this->load->view("data_model/data_model_user_map", $data);
    }

    public function dataModelUserMapStore(){
        $data_tag_id = $this->input->post('tag_id');
        $users = $this->input->post('userss');
        
        if($data_tag_id > 0){
            if(!empty($users)) {
                $update_arr['assign_users'] = implode(',', $users);
            }

            $update_arr['updated_at'] = CURRENT_DATETIME;

            $this->SitefunctionIot->updateData("data_model_tags", "data_tag_id", $data_tag_id, $update_arr);
            $this->session->set_flashdata('success', 'Update Successfully.');
        }
        redirect($_SERVER['HTTP_REFERER'],"refresh");
    }
    //@bhavesh-02032026 assign user for editing data end

    //@bhavesh-22062026 assign user for deleting data
    public function assignDeleteUserView()
    {
         //@Nilesh@06102025#brokenaccesscontrol, You can pass specific roles here if needed
        $this->UrlAccessModel->canAcessDigitalTwin(array(2,7));
        // end
        $model_id = $this->input->get("tag_id");
        if (!$model_id) {
            return "";
        }
        $data['model_id'] = $model_id;
        $data['module_list'] = $this->ModuleModel->getModulesFromCompanyIds(array('id' => $this->company_id));
        $data['data_model_data'] = $this->SitefunctionIot->get_data_by_id("data_model","data_model_id",$model_id,"*",array("deleted_at"=>"0000-00-00 00:00:00"),"","","","row");

        $data['modules_assigned'] = !empty($data['data_model_data']->module_id) ? $data['data_model_data']->module_id : "";
        $data['users_assigned'] = !empty($data['data_model_data']->delete_user_assigne) ? $data['data_model_data']->delete_user_assigne : "";
        if($data["data_model_data"]->module_id) {
            $module_users = $this->db->select("user_id, CONCAT(firstname, ' ', lastname) as name ", false)
                                ->from('users')
                                ->where("CONCAT(',', '{$data['modules_assigned']}', ',') REGEXP CONCAT(',(', REPLACE(user_modules, ',', '|'), '),')")
                                ->where('deleted_at', '0000-00-00 00:00:00')
                                ->where_not_in('user_role', [1, 2]);
        
            // Execute and return results
            $userData = $this->db->get()->result();
            $data['users'] = $userData;
        }
        // echo "<pre>";print_r($data);exit;

        $this->load->view("data_model/data_model_delete_user_map", $data);
    }

    public function dataModelDeleteUserAssigneeStore(){
        $data_model_id = $this->input->post('model_id');
        $users = $this->input->post('userss');
        
        if($data_model_id > 0){
            if(!empty($users)) {
                $update_arr['delete_user_assigne'] = implode(',', $users);
            }

            $update_arr['updated_at'] = CURRENT_DATETIME;

            $this->SitefunctionIot->updateData("data_model", "data_model_id", $data_model_id, $update_arr);
            $this->session->set_flashdata('success', 'Update Successfully.');
        }
        redirect($_SERVER['HTTP_REFERER'],"refresh");
    }

    private function trimDataModelColumnValues(array $columns)
    {
        foreach ($columns as $column_name => $value) {
            if (is_string($value)) {
                $columns[$column_name] = trim($value);
            }
        }

        return $columns;
    }

    private function resolveDataModelQuestionAnswerId($unique_id = null)
    {
        $question_answer_id = $this->input->get('question_answer_id');
        $unique_id = $unique_id ?? $question_answer_id;

        return rawurldecode((string) $unique_id);
    }

    private function applyDataModelShowSearchFilter($unique_column, $search, $tags_list, $columns_list)
    {
        if ($search === '') {
            return;
        }

        $this->db->group_start();
        $this->db->like($unique_column, $search);
        foreach ($tags_list as $value) {
            if (in_array($value->data_tag_column, $columns_list, true)) {
                $this->db->or_like($value->data_tag_column, $search);
            }
        }
        $this->db->group_end();
    }

    private function getDataModelShowListData($data_model_id, $unique_id, $search, $limit, $offset)
    {
        $tablename = "data_model_" . $data_model_id;
        if (!$this->db->table_exists($tablename)) {
            return null;
        }

        $data_model_tag = $this->SitefunctionIot->get_data_by_id("data_model_tags", "data_model_id", $data_model_id, "*", array("deleted_at" => "0000-00-00 00:00:00", "is_unique" => 1), "", "", "", "row");
        $unique_column = $data_model_tag->data_tag_column ?? 'reference_audit_id';
        $columns_list = $this->SitefunctionIot->tableFieldList("data_model_" . $data_model_id);

        $tags_list = $this->db->select('data_tag_id,data_model_id,data_tag_name,data_tag_column,data_tag_data_type,data_tag_length,order_sequence,editable,assign_users')
            ->from('data_model_tags')
            ->where('data_model_id', $data_model_id)
            ->where('disp_status', 1)
            ->where('deleted_at', '0000-00-00 00:00:00')
            ->order_by("CASE WHEN (order_sequence = 0 OR order_sequence IS NULL) THEN data_tag_id ELSE order_sequence END", "ASC")
            ->get()
            ->result();

        $this->db->where('created_at != ', '0000-00-00 00:00:00')->where('deleted_at', '0000-00-00 00:00:00')->where($unique_column, $unique_id);
        $this->applyDataModelShowSearchFilter($unique_column, $search, $tags_list, $columns_list);
        $total_rows = $this->db->count_all_results($tablename);

        $this->db->where('created_at != ', '0000-00-00 00:00:00')->where('deleted_at', '0000-00-00 00:00:00')->where($unique_column, $unique_id);
        $this->applyDataModelShowSearchFilter($unique_column, $search, $tags_list, $columns_list);
        $row_list = $this->db->limit($limit, $offset)->order_by('id', 'ASC')->get($tablename)->result();

        $this->load->library('pagination');
        $config['base_url'] = site_url('admin/data/model/data/edit/' . $data_model_id . '/' . $unique_id);
        $config['total_rows'] = $total_rows;
        $config['per_page'] = $limit;
        $config['page_query_string'] = TRUE;
        $config['query_string_segment'] = 'page';
        $config['reuse_query_string'] = TRUE;
        $this->pagination->initialize($config);
        $pagination_links = $this->pagination->create_links();

        $data_model = $this->SitefunctionIot->get_data_by_id("data_model", "data_model_id", $data_model_id, "*", array("deleted_at" => "0000-00-00 00:00:00"), "", "", "", "row");

        return [
            'row_list' => $row_list,
            'total_rows' => $total_rows,
            'unique_column' => $unique_column,
            'columns_list' => $columns_list,
            'tags_list' => $tags_list,
            'pagination_links' => $pagination_links,
            'assignee_delete' => $data_model->delete_user_assigne ?? '',
        ];
    }

    private function getDataModelLineupListData($data_model_id, $search, $limit, $offset)
    {
        $tablename = "data_model_" . $data_model_id;
        if (!$this->db->table_exists($tablename)) {
            return null;
        }

        $data_model_tag = $this->SitefunctionIot->get_data_by_id("data_model_tags", "data_model_id", $data_model_id, "*", array("deleted_at" => "0000-00-00 00:00:00", "is_unique" => 1), "", "", "", "row");
        $unique_column = $data_model_tag->data_tag_column ?? 'reference_audit_id';

        $this->db->where('created_at != ', '0000-00-00 00:00:00')->where('deleted_at', '0000-00-00 00:00:00');
        if ($search !== '') {
            $this->db->like($unique_column, $search);
        }
        $total_rows = $this->db->group_by($unique_column)->count_all_results($tablename);

        $this->db->where('created_at != ', '0000-00-00 00:00:00')->where('deleted_at', '0000-00-00 00:00:00');
        if ($search !== '') {
            $this->db->like($unique_column, $search);
        }
        $row_list = $this->db->group_by($unique_column)
            ->limit($limit, $offset)
            ->order_by('id', 'ASC')
            ->get($tablename)
            ->result();

        $columns_list = $this->SitefunctionIot->tableFieldList("data_model_" . $data_model_id);

        $tags_list = $this->db->select('data_tag_id,data_model_id,data_tag_name,data_tag_column,order_sequence')
            ->from('data_model_tags')
            ->where('data_model_id', $data_model_id)
            ->where('disp_status', 1)
            ->where('deleted_at', '0000-00-00 00:00:00')
            ->order_by("CASE WHEN (order_sequence = 0 OR order_sequence IS NULL) THEN data_tag_id ELSE order_sequence END", "ASC")
            ->get()
            ->result();

        $this->load->library('pagination');
        $config['base_url'] = site_url('admin/data/model/lineup/' . $data_model_id);
        $config['total_rows'] = $total_rows;
        $config['per_page'] = $limit;
        $config['page_query_string'] = TRUE;
        $config['query_string_segment'] = 'page';
        $config['reuse_query_string'] = TRUE;
        $this->pagination->initialize($config);
        $pagination_links = $this->pagination->create_links();

        return [
            'row_list' => $row_list,
            'total_rows' => $total_rows,
            'unique_column' => $unique_column,
            'columns_list' => $columns_list,
            'tags_list' => $tags_list,
            'pagination_links' => $pagination_links,
        ];
    }

    //@bhavesh@03112026 - One sticker payload per selected row, same fields as the detail modal print
    public function multiPrintChange()
    {
        $data_model_id = (int) $this->input->post('data_model_id');
        $status = ((int) $this->input->post('multi_print') === 1) ? 1 : 0;
        if ($data_model_id < 1 || !$this->db->field_exists('multi_print', 'data_model')) {
            echo json_encode(['status' => 'error', 'message' => 'Multi print is not available.']);
            return;
        }
        $model = $this->db->select('data_model_id')
            ->from('data_model')
            ->where('data_model_id', $data_model_id)
            ->where('company_id', $this->company_id)
            ->where('deleted_at', '0000-00-00 00:00:00')
            ->get()
            ->row();
        if (!$model) {
            echo json_encode(['status' => 'error', 'message' => 'Data model not found.']);
            return;
        }
        $this->db->where('data_model_id', $data_model_id)
            ->update('data_model', array('multi_print' => $status, 'updated_at' => CURRENT_DATETIME));
        echo json_encode(['status' => 'success']);
    }

    public function dataModelPrintLabels()
    {
        $data_model_id = (int) $this->input->get('data_model_id');
        if (!$this->isDataModelMultiPrintEnabled($data_model_id)) {
            echo json_encode(['status' => 'error', 'message' => 'Multi print is not enabled for this data model.']);
            return;
        }
        $payload = $this->dataModelStickerLabels($data_model_id, $this->input->get('ids'));
        if ($payload === null) {
            echo json_encode(['status' => 'error', 'message' => 'Select at least one row to print.']);
            return;
        }
        echo json_encode($payload);
    }

    private function isDataModelMultiPrintEnabled($dataModel)
    {
        if (is_object($dataModel)) {
            return isset($dataModel->multi_print) && (int) $dataModel->multi_print === 1;
        }
        $data_model_id = (int) $dataModel;
        if ($data_model_id < 1 || !$this->db->field_exists('multi_print', 'data_model')) {
            return false;
        }
        $row = $this->db->select('multi_print')
            ->from('data_model')
            ->where('data_model_id', $data_model_id)
            ->where('deleted_at', '0000-00-00 00:00:00')
            ->get()
            ->row();
        return $row && (int) $row->multi_print === 1;
    }

    private function dataModelStickerLabels($data_model_id, $idsRaw)
    {
        $ids = $this->dataModelPrintIds($idsRaw);
        if ($data_model_id < 1 || $ids === []) {
            return null;
        }
        $table = 'data_model_' . $data_model_id;
        if (!$this->db->table_exists($table)) {
            return ['status' => 'error', 'message' => 'Data model table not found.'];
        }
        $rows = $this->db->where_in('id', $ids)
            ->where('deleted_at', '0000-00-00 00:00:00')
            ->get($table)
            ->result();
        $byId = [];
        foreach ($rows as $row) {
            $byId[(int) $row->id] = $row;
        }
        return $this->dataModelStickerLabelList($ids, $byId, $this->dataModelQrColumns($data_model_id));
    }

    private function dataModelStickerLabelList(array $ids, array $byId, array $qrColumns)
    {
        $labels = [];
        $skipped = 0;
        foreach ($ids as $id) {
            if (!isset($byId[$id])) {
                $skipped++;
                continue;
            }
            $label = $this->dataModelStickerPayload($byId[$id], $qrColumns);
            if ($label['qrString'] === '') {
                $skipped++;
                continue;
            }
            $labels[] = $label;
        }
        return ['status' => 'success', 'labels' => $labels, 'skipped' => $skipped];
    }

    private function dataModelPrintIds($idsRaw)
    {
        $parts = is_array($idsRaw) ? $idsRaw : explode(',', (string) $idsRaw);
        $ids = [];
        foreach ($parts as $part) {
            $id = (int) $part;
            if ($id < 1 || isset($ids[$id]) || count($ids) >= 50) {
                continue;
            }
            $ids[$id] = $id;
        }
        return array_values($ids);
    }

    private function dataModelQrColumns($data_model_id)
    {
        $rows = $this->db->select('data_tag_column')
            ->from('data_model_tags')
            ->where('data_model_id', (int) $data_model_id)
            ->where('qr_string', 1)
            ->where('deleted_at', '0000-00-00 00:00:00')
            ->order_by("CASE WHEN (order_sequence = 0 OR order_sequence IS NULL) THEN data_tag_id ELSE order_sequence END", "ASC")
            ->get()
            ->result_array();
        $columns = [];
        foreach ($rows as $row) {
            $name = (string) ($row['data_tag_column'] ?? '');
            if (preg_match('/^[A-Za-z0-9_]+$/', $name) === 1) {
                $columns[] = $name;
            }
        }
        return $columns;
    }

    private function dataModelStickerPayload($row, array $qrColumns)
    {
        $tare = (float) $this->dataModelRowField($row, 'tare_Used');
        $net = (float) $this->dataModelRowField($row, 'Quantity_Required');
        return [
            'qrString' => $this->dataModelQrString($row, $qrColumns),
            'materialDesc' => $this->dataModelRowField($row, 'Material_Description'),
            'po' => $this->dataModelRowField($row, 'Process_Order_No'),
            'materialCode' => $this->dataModelRowField($row, 'Material_Code'),
            'batch' => $this->dataModelRowField($row, 'Batch_No'),
            'tare' => number_format($tare, 4, '.', ''),
            'net' => number_format($net, 4, '.', ''),
            'unit' => $this->dataModelRowField($row, 'Unit'),
            'productName' => $this->dataModelLabelField($row, ['parent_material_description', 'parant_material_description']),
            'productBatch' => $this->dataModelLabelField($row, ['parental_batch_no', 'parent_batch_no', 'parant_batch_no', 'parental_batch_number', 'parent_batch_number', 'parant_batch_number']),
            'batchSize' => $this->dataModelLabelField($row, ['batch_size']),
            'skuName' => $this->dataModelLabelField($row, ['sku_name']),
            'skuCode' => $this->dataModelLabelField($row, ['sku_code']),
            'batchNumber' => $this->dataModelLabelField($row, ['batch_number']),
            'grnNumber' => $this->dataModelLabelField($row, ['grn_number', 'grn_no']),
            'mfgDate' => $this->dataModelLabelField($row, ['mfg_date']),
            'expDate' => $this->dataModelLabelField($row, ['exp_date']),
            'testQuantity' => $this->dataModelLabelField($row, ['test_quantity']),
            'testType' => $this->dataModelLabelField($row, ['test_type']),
        ];
    }

    private function dataModelQrString($row, array $qrColumns)
    {
        $parts = [];
        foreach ($qrColumns as $column) {
            $parts[] = $this->dataModelRowField($row, $column);
        }
        return implode('/', $parts);
    }

    private function dataModelRowField($row, $column)
    {
        if (!is_object($row)) {
            return '';
        }
        foreach (get_object_vars($row) as $name => $value) {
            if (strcasecmp((string) $name, (string) $column) === 0) {
                return (string) $value;
            }
        }
        return '';
    }

    private function dataModelLabelField($row, array $columnNames)
    {
        $wanted = array_map('strtolower', $columnNames);
        foreach (get_object_vars($row) as $name => $value) {
            if (in_array(strtolower((string) $name), $wanted, true)) {
                return (string) $value;
            }
        }
        return '';
    }
}
