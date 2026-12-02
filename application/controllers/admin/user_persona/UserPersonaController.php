<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class UserPersonaController extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('ModuleModel');
        $this->load->model('CommonConnectionModel');
        $this->load->model('User');
        $this->load->model('SubResourceModel');
        $this->load->model('ShiftModel');
        $this->load->model('Signup');
        // $this->output->clear_all_cache();

        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])) {
            redirect("login", 'refresh');
            die();
        }

        $this->user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
        $this->group_id = $this->session->userdata("is_user_logged_in")['group_id'];
        $this->site_id = $this->session->userdata("is_user_logged_in")['SITE_ID'];
        $this->company_id = $this->session->userdata('company_data')['company_id'];
    }

    public function manageGroups()
    {
        $this->UrlAccessModel->canAcessUserPersona(); //@mitesh@25112024#brokenaccesscontrol
        $group_list = $this->Sitefunction->fetchData("user_persona_groups", array("company_id"=>$this->company_id,"deleted_at"=>NULL));
        $data['group_list'] = $group_list;
        // echo '<pre>';print_r($data);exit;
        $this->load->view("user_persona/view_groups",$data);
    }

    public function userGroupAddView()
    {
        $this->UrlAccessModel->canAcessUserPersona(); //@mitesh@25112024#brokenaccesscontrol
        $user_group_id = $this->input->get('user_group_id');
        // echo '<pre>';print_r($user_group_id);exit;
        $data['user_group_id'] = $user_group_id;
        if($user_group_id){
            $user_data = $this->Sitefunction->fetchData("user_persona_groups",array("id"=>$user_group_id))[0] ?? "";
            $data['user_data'] = $user_data;
        }
        //#vipin@24Apr2024 
        $data['user_role'] = $this->user_role;
        //end
        $arg = array("company_id"=>$this->company_id,"site_id"=>$this->site_id,"user_role"=>$this->user_role);
        $data['usersList'] = $this->User->usersListDigitalTwinNew($arg);
        // $usersList = $this->Sitefunction->fetchData("users",array("company_id"=>$this->company_id))[0] ?? "";
        $this->load->view("user_persona/user_group_add",$data);
    }

    public function userGroupStore()
    {
        $this->UrlAccessModel->canAcessUserPersona(); //@mitesh@25112024#brokenaccesscontrol
        $groupName = $this->input->post("name");
        $user_group_id = $this->input->post("user_group_id");
        
        $insert_array = array(
            "name" => $groupName ?? NULL,
            "company_id"=>$this->company_id
        );
        if($user_group_id)
        {
            // update
            $insert_array['updated_at'] = CURRENT_DATETIME;
            $update_id = $this->Sitefunction->updateData("user_persona_groups", "id", $user_group_id, $insert_array);
            if ($update_id) {
                $response = array('success' => true, 'message' => 'Group Updated Successfully');
            } else {
                $response = array('success' => false, 'message' => 'Failed to update group.');
            }
        } else {
            // insert
            // Check if the group name already exists
            $existingGroup = $this->Sitefunction->fetchData("user_persona_groups", array("name" => $groupName, 'deleted_at'=>NULL))[0] ?? "";

            if ($existingGroup) {
                // Group name already exists
                $response = array('success' => false, 'message' => 'Group name already exists..Please use another name.');
                echo json_encode($response);
                return false; // Exit the function to avoid inserting a duplicate
            }
            $insert_array['created_at'] = CURRENT_DATETIME;
            $inserted_id = $this->Sitefunction->insertData("user_persona_groups", $insert_array);
            if ($inserted_id) {
                $response = array('success' => true, 'message' => 'Group Added Successfully');
            } else {
                $response = array('success' => false, 'message' => 'Failed to add group.');
            }
        }
        
        echo json_encode($response);
        return true;
    }

    public function userGroupDelete($userGroupId)
    {
        $this->UrlAccessModel->canAcessUserPersona(); //@mitesh@25112024#brokenaccesscontrol
        $delete_array = array(
            "deleted_at"=>CURRENT_DATETIME
        );
        $delete_id = $this->Sitefunction->updateData("user_persona_groups","id",$userGroupId,$delete_array);
        if ($delete_id) {
            $this->session->set_flashdata('success', 'Group Deleted Successfully');
        } else {
            $this->session->set_flashdata('error', 'Failed to delete group.');
        }
        redirect($_SERVER['HTTP_REFERER']);
        // echo json_encode($response);
        // return true;
    }

    public function manageControls()
    {
        $this->UrlAccessModel->canAcessUserPersona(); //@mitesh@25112024#brokenaccesscontrol
        $group_id = $this->input->get('group_id');
        $group_list = $this->companyPersonaGroups();
        $data['group_list'] = $group_list;
        $data['invalid_group'] = false;
        $data['group_error'] = '';
        //@Nilesh@27112026## - A missing group still opens the first company group. An unknown id must not.
        if ($group_id === null || $group_id === '') {
            $data['group_id'] = isset($group_list[0]) ? $group_list[0]->id : '';
        } elseif ($this->isCompanyGroupId($group_id, $group_list)) {
            $data['group_id'] = $group_id;
        } else {
            $data['group_id'] = '';
            $data['invalid_group'] = true;
            $data['group_error'] = 'The selected group is not valid.';
        }
        $this->load->view("user_persona/manage-controls", $data);
    }

    //@Nilesh@27112026## - Groups this company can open on Manage Controls
    private function companyPersonaGroups()
    {
        $group_list = $this->Sitefunction->fetchData("user_persona_groups", array("company_id"=>$this->company_id,"deleted_at" => NULL), 'id,name,deleted_at');
        return is_array($group_list) ? $group_list : array();
    }

    //@Nilesh@27112026## - True only for a numeric id that belongs to this company
    private function isCompanyGroupId($groupId, $groupList)
    {
        if (!is_scalar($groupId) || !is_array($groupList)) {
            return false;
        }
        $groupId = trim((string) $groupId);
        if ($groupId === '' || ctype_digit($groupId) !== true) {
            return false;
        }
        foreach ($groupList as $group) {
            if (isset($group->id) && (string) $group->id === $groupId) {
                return true;
            }
        }
        return false;
    }

    //@Nilesh@27112026## - A save must name at least one group, and every group must belong to this company
    private function formUsesOnlyCompanyGroups($formData, $groupList)
    {
        if (!is_array($formData) || $formData === array()) {
            return false;
        }
        foreach ($formData as $groups) {
            if (!is_array($groups) || $groups === array()) {
                return false;
            }
            foreach (array_keys($groups) as $groupId) {
                if (!$this->isCompanyGroupId($groupId, $groupList)) {
                    return false;
                }
            }
        }
        return true;
    }

    public function getUserGroupData($userGroupId)
    {
        //@Nilesh@27112026## - Do not build a save form for a group this company does not have
        if (!$this->isCompanyGroupId($userGroupId, $this->companyPersonaGroups())) {
            $data['invalid_group'] = true;
            $data['group_error'] = 'The selected group is not valid.';
            $data['group_id'] = '';
            $data['screen_data'] = array();
            $this->load->view('user_persona/view_access_controls', $data);
            return;
        }
        // Fetch screen data
        $screen_data = $this->Sitefunction->fetchData("user_persona_screens", [], "id,name");

        // Initialize an empty array to hold access level data
        $access_level_data = [];
        $access_level_datas = [];

        // Fetch access levels grouped by screen_id
        foreach ($screen_data as $screen) {
            $screen_id = $screen->id;
            $access_levels = $this->Sitefunction->fetchData("user_persona_access_levels", ["screen_id" => $screen_id], "id,screen_id,name");
            $access_level_data[$screen_id] = $access_levels;
            $access_level_datas[$screen->name] = $access_levels;
        }

        // Fetch assigned access levels for the user group
        $assigned_access_levels = $this->Sitefunction->fetchData("user_persona_screen_access", ["group_id" => $userGroupId], "id,screen_id,group_id,access_level_id");

        // Create an array to easily check if an access level is assigned
        $assigned_levels = [];
        foreach ($assigned_access_levels as $access) {
            $assigned_levels[$access->screen_id][] = $access->access_level_id;
        }

        // Pass data to the view
        $data['screen_data'] = $screen_data;
        $data['access_level_data'] = $access_level_data;
        $data['access_level_datas'] = $access_level_datas;
        $data['assigned_levels'] = $assigned_levels;
        $data['group_id'] = $userGroupId;  // Pass the group_id to the view

        // Load the view
        $this->load->view('user_persona/view_access_controls', $data);
    }

    public function saveControls()
    {
        $this->UrlAccessModel->canAcessUserPersona(); //@mitesh@25112024#brokenaccesscontrol
        $formData = $this->input->post('data');
        $lastGroupId = null;
        //@Nilesh@27112026## - Stop a save that targets a group this company does not have
        if (!$this->formUsesOnlyCompanyGroups($formData, $this->companyPersonaGroups())) {
            $this->session->set_flashdata('error', 'The selected group is not valid.');
            redirect('admin/user-persona/manage-controls');
            return;
        }

        // Loop through the form data
        foreach ($formData as $screenId => $groups) {
            foreach ($groups as $groupId => $accessLevels) {
                $lastGroupId = $groupId; // Store the last group ID

                // Get the current access levels from the database
                $existingAccessLevels = $this->UserPersona->getAccessLevels($screenId, $groupId);
                
                // Convert existing access levels to an array of access_level_ids
                $existingAccessLevelIds = array_column($existingAccessLevels, 'access_level_id');

                foreach ($accessLevels as $accessLevelId => $values) {
                    // Check if the checkbox is checked
                    if (isset($values['is_checked']) && $values['is_checked'] == '1') {
                        if (!in_array($accessLevelId, $existingAccessLevelIds)) {
                            // If checked and not in existing access levels, add the record
                            $this->UserPersona->addAccessLevel($values['screen_id'], $values['group_id'], $values['access_level_id']);
                            $this->UserPersona->deleteCache("access-level-".$groupId);
                        }
                    } else {
                        if (in_array($accessLevelId, $existingAccessLevelIds)) {
                            // If unchecked and in existing access levels, remove the record
                            $this->UserPersona->removeAccessLevel($values['screen_id'], $values['group_id'], $values['access_level_id']);
                            $this->UserPersona->deleteCache("access-level-".$groupId);
                        }
                    }
                }
            }
        }
        // Redirect to the same page with the last group_id
        $this->session->set_flashdata('success', 'Controls saved successfully.');
        redirect('admin/user-persona/manage-controls?group_id=' . $lastGroupId);
    }
}