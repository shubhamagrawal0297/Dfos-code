<!-- 
	Added By : Maulik - 02-08-2024 append domain names to the server
-->


<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class EmailDomainController extends CI_Controller {
    public function __construct()
    {
        parent::__construct();
        $this->load->model('User');
        $this->load->model('Sitefunction');
        $this->load->model('CompanyModel');
        $this->load->model("FormViaFormReportModel");
        $this->load->model("ModuleModel");
        $this->data = array();
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])){
            redirect("login",'refresh');die();
        }
        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $this->user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
        $this->company_id = $this->session->userdata('company_data')['company_id'];
    }

    public function addServerDomain()
    {
        $domain_id = $this->input->get("domain_id");
        if($domain_id){
            $edit_data = $this->User->getDomainById($domain_id);
            $data['edit_data'] = $edit_data;
            $data['domain_id'] = $domain_id;
        }
        $serverList = $this->User->getServerNames();
        $domains = $this->User->getDomainsList();
        $data['domains'] = $domains;
        $data['server_names'] = $serverList;
        // echo '<pre>';print_r($data);exit;
        $this->load->view('settings/server_domains/server_domain',$data);
    }

    public function serverDomainStore()
    {
        // echo '<pre>';print_r($_REQUEST);exit;
        $response = array('status' => 'error', 'message' => 'An error occurred.');
        $domain_name = $this->input->post('domain_name') ?? '';
        $domain_id = $this->input->post('domain_id') ?? 0;
        // Database connection arguments
        $arg = array(
            "db_host" => DFOS_DB_HOST,
            "db_user" => DFOS_DB_USER,
            "db_password" => DOFS_DB_PASSWORD,
            "db_name" => DFOS_DB_NAME
        );
        
        // Get the external database connection
        $connection = $this->User->get_connection($arg);
        if ($connection) {
            if($domain_id){
                $updated_at = CURRENT_DATETIME;
                $domainUpdateQuery = "UPDATE email_domains SET domain = '$domain_name', updated_at = '$updated_at' where id=$domain_id";

                // echo '<pre>';print_r($domainUpdateQuery);exit;
                if($connection->query($domainUpdateQuery)){
                    $this->session->set_flashdata('success', 'Updated Successfully.');
                    // redirect('admin/server-domain/list');
                } else {
                    $response['message'] = 'Domain updation failed.';
                }
            } else {
                // Query to add the data
                if(!empty($domain_name)){
                    $domainAlreadyQuery = "SELECT * FROM email_domains where domain = '$domain_name' and deleted_at IS NULL";
                    $domainAlready = $connection->query($domainAlreadyQuery);
                    // echo '<pre>';print_r($domainAlready);exit;
                    if($domainAlready->num_rows() > 0){
                        $this->session->set_flashdata('error', 'Domain already exists..');
                    } else {
                        $created_at = CURRENT_DATETIME;
                        $serverDataQuery = "INSERT INTO email_domains (domain,created_at) values ('$domain_name', '$created_at')";
                        if($connection->query($serverDataQuery)){
                            $response['status'] = 'success';
                            $this->session->set_flashdata('success', 'Inserted Successfully.');
                        } else {
                            $response['message'] = 'Record insertion failed.';
                        }
                    }
                }
            }
        } else {
            $response['message'] = 'Database connection failed.';
        }
    }

    public function deleteDomain($domain_id)
    {
        $arg = array(
            "db_host" => DFOS_DB_HOST,
            "db_user" => DFOS_DB_USER,
            "db_password" => DOFS_DB_PASSWORD,
            "db_name" => DFOS_DB_NAME
        );

        // Get the external database connection
        $connection = $this->User->get_connection($arg);

        if ($connection) {
            if ($domain_id) {
                $deleted_at = CURRENT_DATETIME;
                $domainDeleteQuery = "UPDATE email_domains SET deleted_at = '$deleted_at' WHERE id = $domain_id";

                if ($connection->query($domainDeleteQuery)) {
                    // Now, update the database_server_data table
                    $selectQuery = "SELECT server_id, domain_ids FROM database_server_data WHERE FIND_IN_SET('$domain_id', domain_ids)";
                    $result = $connection->query($selectQuery);

                    if ($result && $result->num_rows() > 0) {
                        foreach ($result->result() as $data) {
                            $domain_ids = $data->domain_ids;
                            $domain_ids_array = explode(',', $domain_ids);
                            $updated_domain_ids_array = array_diff($domain_ids_array, array($domain_id));
                            $updated_domain_ids = implode(',', $updated_domain_ids_array);
                            // echo '<pre>';print_r($updated_domain_ids);exit;
                            $updateQuery = "UPDATE database_server_data SET domain_ids = '$updated_domain_ids' WHERE server_id = " . $data->server_id;
                            $connection->query($updateQuery);
                        }
                    }

                    $this->session->set_flashdata('success', 'Deleted Successfully.');
                } else {
                    $this->session->set_flashdata('error', 'Deletion failed.');
                }
            }
        } else {
            $this->session->set_flashdata('error', 'Failed to connect to the database.');
        }

    }

    
    public function mapServerDomain()
    {
        // echo '<pre>';print_r($_REQUEST);exit;
        $server_id = $this->input->post('server_id');
        $domain_ids = $this->input->post('domain_ids');
        // Database connection arguments
        $arg = array(
            "db_host" => DFOS_DB_HOST,
            "db_user" => DFOS_DB_USER,
            "db_password" => DOFS_DB_PASSWORD,
            "db_name" => DFOS_DB_NAME
        );
        
        // Get the external database connection
        $connection = $this->User->get_connection($arg);
        
        if ($connection) {
            // Query to get the existing server data
            $serverDataQuery = "SELECT * FROM database_server_data WHERE server_id = $server_id";
            $serverData = $connection->query($serverDataQuery);
            
            // Check if there are existing records
            if ($serverData->num_rows() > 0) {
                $existing_data = $serverData->row();
                $existing_domain_ids = $existing_data->domain_ids;
                
                // Append the new domain names to the existing ones
                $domain_array = !empty($existing_domain_ids) ? explode(',', $existing_domain_ids) : array();
                $new_domain_ids = is_array($domain_ids) ? $domain_ids : array($domain_ids);

                // Merge and remove duplicates
                $updated_domain_ids_array = array_unique(array_merge($domain_array, $new_domain_ids));
                $updated_domain_ids = implode(',', $updated_domain_ids_array);
                // echo '<pre>';print_r($updated_domain_ids);exit;
                // Update the record with the new domain names
                $updateQuery = "UPDATE database_server_data SET domain_ids = '$updated_domain_ids' WHERE server_id = $server_id";
                if ($connection->query($updateQuery)) {
                    $this->session->set_flashdata('success', 'Mapped Successfully.');
                    redirect($_SERVER['HTTP_REFERER']);
                } else {
                    $this->session->set_flashdata('error', 'Mapping Failed.');
                }
            } else {
                $this->session->set_flashdata('error', 'No record found for the given server.');
            }
        }
    }

    public function viewMappings(){
        $serverList = $this->User->getServerNames();
        $data['server_names'] = $serverList;
        $this->load->view('settings/server_domains/view_mappings',$data);
    }

    public function getMappingData07082024()
    {
        $server_id = $this->input->post('server_id');
        $arg = array(
            "db_host" => DFOS_DB_HOST,
            "db_user" => DFOS_DB_USER,
            "db_password" => DOFS_DB_PASSWORD,
            "db_name" => DFOS_DB_NAME
        );
        
        // Get the external database connection
        $connection = $this->User->get_connection($arg);
        
        if ($connection) {
            // Query to get the existing server data
            $serverDataQuery = "SELECT * FROM database_server_data WHERE server_id = $server_id";
            $serverData = $connection->query($serverDataQuery);
            
            // Check if there are existing records
            if ($serverData->num_rows() > 0) {
                $existing_data = $serverData->row();
                $existing_domain_ids = $existing_data->domain_ids;
                $domain_id_arrray = explode(',',$existing_domain_ids);
                if($domain_id_arrray){
                    foreach($domain_id_arrray as $domain_id){
                        $domainDataQuery = "SELECT * FROM email_domains WHERE id = $domain_id";
                        $domainData = $connection->query($domainDataQuery);
                        $domainData = $domainData->num_rows() > 0 ? $domainData->row() : '';
                        $domainDataArray[] = $domainData;
                    }
                    // Pass the data to the view
                    $data['domainDataArray'] = $domainDataArray;
                    $serverList = $this->User->getServerNames();
                    $data['server_names'] = $serverList;
                    $data['server_id'] = $server_id;
                    $this->load->view('settings/server_domains/view_mappings', $data);
                } else {
                    $this->session->set_flashdata('error', 'No domain mapping found');
                    redirect('admin/server-domain/viewMappings');
                }
            } else {
                $this->session->set_flashdata('error', 'No record found for the given server.');
            }
        }
    }

    public function getMappingData()
    {
        // echo '<pre>';print_r($_REQUEST);exit;
        // error_reporting(-1);
		// ini_set('display_errors', 1);
        $server_id = $this->input->post('server_id');
        $arg = array(
            "db_host" => DFOS_DB_HOST,
            "db_user" => DFOS_DB_USER,
            "db_password" => DOFS_DB_PASSWORD,
            "db_name" => DFOS_DB_NAME
        );

        // Get the external database connection
        $connection = $this->User->get_connection($arg);

        if ($connection) {
            // Query to get the existing server data
            $serverDataQuery = "SELECT * FROM database_server_data WHERE server_id = $server_id";
            $serverData = $connection->query($serverDataQuery);
            // Check if there are existing records
            if ($serverData->num_rows() > 0) {
                $existing_data = $serverData->row();
                $existing_domain_ids = $existing_data->domain_ids;

                if ($existing_domain_ids) {
                    $domain_id_arrray = explode(',', $existing_domain_ids);
                    if (!empty($domain_id_arrray)) {
                        $domainDataArray = array();
                        foreach ($domain_id_arrray as $domain_id) {
                            $domainDataQuery = "SELECT * FROM email_domains WHERE id = $domain_id";
                            $domainData = $connection->query($domainDataQuery);
                            if ($domainData->num_rows() > 0) {
                                $domainDataArray[] = $domainData->row();
                            }
                        }
                        // Pass the data to the view
                        $data['domainDataArray'] = $domainDataArray;
                        $serverList = $this->User->getServerNames();
                        $data['server_names'] = $serverList;
                        $data['server_id'] = $server_id;
                        $this->load->view('settings/server_domains/view_mappings', $data);
                    } else {
                        $this->session->set_flashdata('error', 'No domain mapping found.');
                        // redirect($_SERVER['HTTP_REFERER']);
                        $this->load->view('settings/server_domains/view_mappings');
                    }
                } else {
                    $this->session->set_flashdata('error', 'No domain mapping found.');
                    redirect($_SERVER['HTTP_REFERER']);
                }
            } else {
                $this->session->set_flashdata('error', 'No record found for the given server.');
                redirect($_SERVER['HTTP_REFERER']);
            }
        } else {
            $this->session->set_flashdata('error', 'Failed to connect to the database.');
            redirect($_SERVER['HTTP_REFERER']);
        }
    }
    public function deleteMapping() 
    {
        $server_id = $this->input->post('server_id');
        $domain_id = $this->input->post('domain_id');
        $arg = array(
            "db_host" => DFOS_DB_HOST,
            "db_user" => DFOS_DB_USER,
            "db_password" => DOFS_DB_PASSWORD,
            "db_name" => DFOS_DB_NAME
        );
        
        // Get the external database connection
        $connection = $this->User->get_connection($arg);
        
        if ($connection) {
            $serverDataQuery = "SELECT * FROM database_server_data WHERE server_id = $server_id";
            $serverData = $connection->query($serverDataQuery);
            
            if ($serverData->num_rows() > 0) {
                $existing_data = $serverData->row();
                $existing_domain_ids = $existing_data->domain_ids;
                
                // Convert the comma-separated string to an array
                $domain_id_array = explode(',', $existing_domain_ids);
                
                // Remove the specific domain_id from the array
                $domain_id_array = array_diff($domain_id_array, array($domain_id));
                
                // Convert the array back to a comma-separated string
                $updated_domain_ids = implode(',', $domain_id_array);
                
                // Update the database with the new comma-separated string
                $updateQuery = "UPDATE database_server_data SET domain_ids = '$updated_domain_ids' WHERE server_id = $server_id";
                if ($connection->query($updateQuery)) {
                    $this->session->set_flashdata('success', 'Domain mapping deleted successfully.');
                } else {
                    $this->session->set_flashdata('error', 'Failed to delete domain mapping.');
                }
            } else {
                $this->session->set_flashdata('error', 'No record found for the given server.');
            }
        } else {
            $this->session->set_flashdata('error', 'Failed to connect to the database.');
        }
    
        // // Redirect to the referring page
        // redirect($_SERVER['HTTP_REFERER']);
    }

    public function domainUploadCSV()
    {
        $this->load->view('settings/server_domains/bulk_domain_upload');
    }

    public function domainInsertCSV()
    {
        $arg = array(
            "db_host" => DFOS_DB_HOST,
            "db_user" => DFOS_DB_USER,
            "db_password" => DOFS_DB_PASSWORD,
            "db_name" => DFOS_DB_NAME
        );
        
        // Get the external database connection
        $connection = $this->User->get_connection($arg);
        
        if ($connection) {
            if (!$_FILES['domain_csv']['size'] > 0) {
                $this->session->set_flashdata('error', 'Please upload file.');
                redirect($_SERVER['HTTP_REFERER']);
            }
    
            $ext = pathinfo($_FILES['domain_csv']['name'], PATHINFO_EXTENSION);
    
            if ($ext != 'csv') {
                $this->session->set_flashdata('error', 'Please upload csv file.');
                redirect($_SERVER['HTTP_REFERER']);
            }
    
            $file = $_FILES['domain_csv']['tmp_name'];
            $handle = fopen($file, "r");
            
            // Validate CSV header
            $headers = fgetcsv($handle, 10000, ",");
            if ($headers !== ['domain']) {
                $this->session->set_flashdata('error', 'Invalid CSV format. Please try correct format.');
                redirect($_SERVER['HTTP_REFERER']);
            }
    
            $second_incre = 1;
            while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
                $domain = addslashes($data[0]) ?? '';
                if(!empty($domain)){
                    $domainAlreadyQuery = "SELECT * FROM email_domains where domain = '$domain' and deleted_at IS NULL";
                    $domainAlready = $connection->query($domainAlreadyQuery);
                    // echo '<pre>';print_r($domainAlready);exit;
                    if($domainAlready->num_rows() > 0){
                        $this->session->set_flashdata('error', 'Domain already exists..');
                    } else {
                        $created_at = CURRENT_DATETIME;
                        $serverDataQuery = "INSERT INTO email_domains (domain,created_at) values ('$domain', '$created_at')";
                        if($connection->query($serverDataQuery)){
                            $response['status'] = 'success';
                            $this->session->set_flashdata('success', 'Inserted Successfully.');
                        } else {
                            $response['message'] = 'Record insertion failed.';
                        }
                    }
                }
                $second_incre++;
            }
            fclose($handle);
            redirect($_SERVER['HTTP_REFERER']);
        }
    }
}