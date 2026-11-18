<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}
#@mitesh@11122025#DashboardHighlights
class HighlightController extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])){
            redirect("login",'refresh');die();
        }
        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $this->user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
        $this->company_id = $this->session->userdata('company_data')['company_id'];

        if($this->user_role != 2)
        {
            $this->session->set_flashdata('error', 'Only company admin can access this page');
            redirect('admin/dashboard'); 
        }
    }

    public function index($id = null)
    {
        $data['edit_data'] = [];
        if($id)
        {
            $data['edit_data'] = $this->Sitefunction->fetchDataSingleRow("dashboard_highlights", array("id" => $id));
        }
        $data['records'] = $this->Sitefunction->fetchData("dashboard_highlights", array("company_id"=>$this->company_id, "deleted_at" => '0000-00-00 00:00:00')) ?? "";
        $this->load->view("admin/settings/manage_highlights", $data); 
    }

    public function store()
    {
        $id = $this->input->post('id');
        // Load form validation library
        $this->load->library('form_validation');

        // Validation Rules
        $this->form_validation->set_rules('title', 'Title', 'required|trim');
        $this->form_validation->set_rules('description', 'Description', 'required|trim');
        $this->form_validation->set_rules('text_color', 'Text Color', 'required|trim');
        $this->form_validation->set_rules('button_title', 'Button Title', 'required|trim');
        $this->form_validation->set_rules('button_url', 'Button URL', 'required|valid_url');

        // If validation fails
        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('admin/settings/manage_highlights'); 
        }

        // Handle file upload (background_image)
        $background_image = null;
        if (!empty($_FILES['background_image']['name'])) {
            $upload_path = IMAGES_UPLOAD_DISPLAY_PATH."dashboard_highlights/";
            $background_image = $this->ImageUpload->file_upload($upload_path,'background_image');
        }

        // Insert data
        $data = [
            'company_id'       => $this->company_id,
            'title'            => $this->input->post('title'),
            'description'      => $this->input->post('description'),
            'text_color'       => $this->input->post('text_color'),
            'button_title'     => $this->input->post('button_title'),
            'button_url'       => $this->input->post('button_url'),
            'created_at'       => date('Y-m-d H:i:s')
        ];

        if($background_image)
        {
            $data['background_image'] = $background_image;
        }

        $status = 'success';

        if($id)
        {
            $data["updated_at"] = date("Y-m-d H:i:s");
            $this->db->where('id', $id);
            $this->db->update('dashboard_highlights', $data);
            $message = 'Highlight updated successfully!';
        }
        else
        {
            $data['button_status']    = 0;
            $data['status']           = 0;
            
            $totalRecords = $this->Sitefunction->fetchData("dashboard_highlights", array("company_id"=>$this->company_id, "deleted_at" => '0000-00-00 00:00:00')) ?? "";
            if(count($totalRecords)>=3)
            {
                $message = 'Maximum 3 record can be added in Highlights!';
                $status = 'error';
            }
            else
            {
                $this->db->insert('dashboard_highlights', $data);
                $message = 'Highlight added successfully!';
            }
        }

        $this->session->set_flashdata($status, $message);
        redirect('admin/settings/manage_highlights');
    }

    public function delete($id)
    {
        $data = $this->Sitefunction->fetchDataSingleRow("dashboard_highlights", array("id" => $id));
        if($data)
        {
            $updatedData["deleted_at"] = date("Y-m-d H:i:s");
            $this->db->where('id', $id);
            $this->db->update('dashboard_highlights', $updatedData);
            #ActivityLog-start @Nilesh@05112026 Settings > Manage Highlights delete
            $logData = [
                "action" => "delete",
                "table_name" => "dashboard_highlights",
                "table_id" => $id,
                "log_type" => 'highlight_delete',
                "additional_data" => "Settings > Manage Highlights delete, id = " . $id,
                "existing_entry" => null
            ];
            $this->ActivityLogModel->log_activity($logData);
            #ActivityLog-end
            $status = 'success';
            $message = 'Highlight deleted successfully!';
        }
        else
        {
            $status = 'error';
            $message = 'Record not found!';
        }

        $this->session->set_flashdata($status, $message);
        redirect('admin/settings/manage_highlights');
    }

    public function toggle_status()
    {
        $id    = $this->input->post('id');
        $field = $this->input->post('field');

        $row = $this->db->get_where('dashboard_highlights', ['id' => $id])->row();

        if (!$row) {
            echo json_encode(['status' => false]);
            return;
        }

        $new_value = $row->$field == 1 ? 0 : 1;

        $this->db->where('id', $id)->update('dashboard_highlights', [
            $field => $new_value
        ]);

        echo json_encode([
            'status' => true,
            'new_value' => $new_value
        ]);
    }

}

?>