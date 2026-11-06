<!-- 
#CloneSection - @maulik@15072024 
Created by Maulik
-->

<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class FormViaFormMainSectionCloneController extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('FormViaFormMainModel');
        $this->load->model('LocationModel');
        $this->load->model('MaterialModel');
        $this->load->model('ImageUpload');
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])) {
            redirect("login", 'refresh');
            die();
        }

        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $this->company_id = $this->session->userdata('company_data')['company_id'];
        $this->module_id = $this->session->userdata("is_user_logged_in")['module_id'];
        $this->plant_id = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
    }

    public function sectionClone($fvf_main_old_section_id, $fvf_main_form_id)
    {
        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess();
        
        if($fvf_main_old_section_id && $fvf_main_form_id)
        {
            $this->db->trans_start(); #StartTransaction
            $currentMainForm = $this->Sitefunction->fetchData("form_via_form_main_forms", $fvf_main_form_id)[0] ?? '';

            $args = array('fvf_section_id'=>$fvf_main_old_section_id, 'fvf_main_form_id'=>$fvf_main_form_id);
            $currentSection = $this->Sitefunction->fetchData("form_via_form_main_sections", $args)[0] ?? '';
            $currentSectionName = $currentSection->fvf_section_name;

            // Check how many clones exist
            $clonedSections = $this->db->like('fvf_section_name', $currentSectionName . ' Clone')
            ->where('fvf_main_form_id', $fvf_main_form_id)
            ->where('deleted_at', '0000-00-00 00:00:00')
            ->get('form_via_form_main_sections')->result();
            
            $maxCloneCount = 0;
            foreach ($clonedSections as $section) {
                $cloneCount = substr_count($section->fvf_section_name, ' Clone');
                if ($cloneCount > $maxCloneCount) {
                    $maxCloneCount = $cloneCount;
                }
            }

            // Increment the count for the new clone
            $newSectionName = $currentSectionName . str_repeat(' Clone', $maxCloneCount + 1);
            //@mitesh@24072026#sub_sectionSectionClone - Preserve hierarchy flags so standalone sub-section clone stays under same parent
            $sourceParentSectionId = !empty($currentSection->parent_section_id) ? (int) $currentSection->parent_section_id : null;
            $sourceIsSubSection = !empty($currentSection->is_sub_section) ? 1 : 0;

            $section_data = array(
                // "fvf_section_name" => $currentSectionName .' Clone',
                "fvf_section_name" => $newSectionName ?? '',
                "fvf_section_value" => $currentSection->fvf_section_value ?? 0,
                "fvf_main_form_id" => $fvf_main_form_id ?? 0,
                "fvf_section_users" => $currentSection->fvf_section_users ?? null,
                "is_repeat_section" => $currentSection->is_repeat_section ?? 0,
                "is_repeat_label" => $currentSection->is_repeat_label ?? 0,
                "is_hide_section" => $currentSection->is_hide_section ?? 0,
                "order_sequence" => $currentSection->order_sequence ?? 0,
                "created_at" => CURRENT_DATETIME,
                "openurl_qr_code" => $currentSection->openurl_qr_code ?? null,
                "open_url_status" => $currentSection->open_url_status ?? 0,
                "nc_form_open_url" => $currentSection->nc_form_open_url ?? null,
                "is_section_na" => $currentSection->is_section_na ?? 0, //@mitesh@09032026
                "section_na_label" => $currentSection->section_na_label ?? null, //@mitesh@09032026
            );
            if ($sourceIsSubSection && $sourceParentSectionId) {
                $section_data["parent_section_id"] = $sourceParentSectionId;
                $section_data["is_sub_section"] = 1;
            }
            $new_inserted_sectionId = $this->Sitefunction->insertData("form_via_form_main_sections", $section_data);
            $section_up = array("order_sequence" => $new_inserted_sectionId);
            $this->Sitefunction->updateData("form_via_form_main_sections", "fvf_section_id", $new_inserted_sectionId, $section_up);
            if($new_inserted_sectionId)
            {
                //@mitesh@24072026#sub_sectionSectionClone - Existing question/options clone path extracted; behaviour unchanged for main-only sections
                $this->cloneSectionQuestionsAndRelated($fvf_main_old_section_id, $new_inserted_sectionId, $fvf_main_form_id, $currentMainForm);

                //@mitesh@24072026#sub_sectionSectionClone - Main section with children: clone each sub-section under the new parent (names kept; unique per parent)
                if (!$sourceIsSubSection) {
                    $this->cloneChildSubSectionsOfMain(
                        (int) $fvf_main_old_section_id,
                        (int) $new_inserted_sectionId,
                        (int) $fvf_main_form_id,
                        $currentMainForm
                    );
                }

                if ($this->db->trans_status() === FALSE) {
                    $this->db->trans_rollback(); #Rollback
                    $this->session->set_flashdata('error', 'Something went wrong! Please try again');
                } else {
                    $this->db->trans_complete(); #Commit
                    $this->session->set_flashdata('success', 'Section cloned successfully.');
                }
                redirect($_SERVER['HTTP_REFERER']);
            }
        }
    }


    //@mitesh@24072026#sub_sectionSectionClone - Clone questions/options/workflows for one section (same logic as original sectionClone loop)
    private function cloneSectionQuestionsAndRelated($old_section_id, $new_section_id, $fvf_main_form_id, $currentMainForm)
    {
        $where_question = array("fvf_main_form_id"=>$fvf_main_form_id,"fvf_section_id"=>$old_section_id,"deleted_at"=>"0000-00-00 00:00:00");
                        $section_questions = $this->Sitefunction->fetchData("form_via_form_main_fields",$where_question);
                        $mappingFormQueId = [];
                        foreach ($section_questions as $question) 
                        {
                            $insert_question = array();
                            foreach ($question as $key => $val) {
                                if ($key != "fvf_main_field_id") {
                                    if ($key == "created_at" || $key == "updated_at") {
                                        $val = CURRENT_DATETIME;
                                    }
                                    if ($key == "fvf_main_form_id") {
                                        $val = $fvf_main_form_id;
                                    }
                                    if ($key == "fvf_section_id") {
                                        $val = $new_section_id;
                                    }
                                    if ($key == "fvf_main_field_workflow_targetdate") {
                                        $val = 0;
                                    }
                                    if ($key == "fvf_main_field_workflow_targetdate" || $key == "fvf_main_field_workflow_is_volunteer") {
                                        $val = 0;
                                    }
                                    if ($key == "fvf_main_field_workflow_users") {
                                        $val = "";
                                    }
                                    if ($key == "drilldown_relational_qn_id") { //@mitesh-21062024- while clone dont save any relational answer id for drill down
                                        $val = 0;
                                    }
                                    $insert_question[$key] = $val;
                                }
                            }
                            if ($insert_question) {
                                $new_fvf_main_field_id = $this->Sitefunction->insertData("form_via_form_main_fields", $insert_question);

                                $mappingFormQueId[$question->fvf_main_field_id] = $new_fvf_main_field_id;

                                $this->db->update('form_via_form_if_blocks', array('question_id' => $new_fvf_main_field_id), array('left_form_id' => $fvf_main_form_id, 'question_id' => $question->fvf_main_field_id));

                                //@kiran@22082023 - Clone process cate-terminate
                                $arg_pcr = array('question_id' => $question->fvf_main_field_id, "new_question_id" => $new_fvf_main_field_id, "mainform_id" => $fvf_main_form_id, "left_form_id" => $fvf_main_form_id, "left_form_type" => 1);
                                if ($currentMainForm->is_secondary == 1) :
                                    $arg_pcr['left_form_type'] = 3;
                                    $arg_pcr['mainform_id'] = $fvf_main_form_id;
                                endif;
                                $this->cloneProcessQuestions($arg_pcr);
                                $this->cloneActionNode($arg_pcr);
                                //End

                                $where_option = array("fvf_main_field_id" => $question->fvf_main_field_id, "deleted_at" => "0000-00-00 00:00:00");
                                $question_options = $this->Sitefunction->fetchData("form_via_form_main_field_options", $where_option);

                                if ($question_options) {
                                    foreach ($question_options as $value_op) {

                                        $insert_option = array();
                                        foreach ($value_op as $key_op => $val_op) {
                                            if ($key_op != "fvf_main_field_option_id") {
                                                if ($key_op == "created_at" || $key_op == "updated_at") {
                                                    $val_op = CURRENT_DATETIME;
                                                }
                                                if ($key_op == "fvf_main_field_id") {
                                                    $val_op = $new_fvf_main_field_id;
                                                }
                                                if ($key_op == "fvfmain_optionworkflow_users") {
                                                    $val_op = NULL;
                                                }
                                                if ($key_op == "fvf_main_field_option_color") {
                                                    $val_op = NULL;
                                                }
                                                $insert_option[$key_op] = $val_op;
                                            }
                                        }

                                        if ($insert_option) {
                                            $new_fvf_main_field_option_id = $this->Sitefunction->insertData("form_via_form_main_field_options", $insert_option);

                                            $where_option_opq = array("option_id" => $value_op->fvf_main_field_option_id, "question_id" => $question->fvf_main_field_id, "deleted_at" => "0000-00-00 00:00:00");
                                            $option_questions = $this->Sitefunction->fetchData("form_via_form_main_fields_opt_questions", $where_option_opq);

                                            if ($option_questions) {
                                                foreach ($option_questions as $value_op_qn) {

                                                    $insert_option_question = array();
                                                    foreach ($value_op_qn as $key_op_qn => $val_op_qn) {
                                                        if ($key_op_qn != "opt_question_id") {
                                                            if ($key_op_qn == "created_at" || $key_op_qn == "updated_at") {
                                                                $val_op_qn = CURRENT_DATETIME;
                                                            }
                                                            if ($key_op_qn == "question_id") {
                                                                $val_op_qn = $new_fvf_main_field_id;
                                                            }
                                                            if ($key_op_qn == "option_id") {
                                                                $val_op_qn = $new_fvf_main_field_option_id;
                                                            }
                                                            $insert_option_question[$key_op_qn] = $val_op_qn;
                                                        }
                                                    }

                                                    if ($insert_option_question) {
                                                        $new_opt_question_id = $this->Sitefunction->insertData("form_via_form_main_fields_opt_questions", $insert_option_question);

                                                        $where_option_opq_opn = array("opt_question_id" => $value_op_qn->opt_question_id);
                                                        $option_question_options = $this->Sitefunction->fetchData("form_via_form_main_fields_opt_question_options", $where_option_opq_opn);

                                                        if ($option_question_options) {
                                                            foreach ($option_question_options as  $value_opqn_opn) {

                                                                $insert_option_question_opn = array();
                                                                foreach ($value_opqn_opn as $key_op_qn_op => $val_op_qn_op) {
                                                                    if ($key_op_qn_op != "ans_opt_question_id") {
                                                                        if ($key_op_qn_op == "created_at" || $key_op_qn_op == "updated_at") {
                                                                            $val_op_qn_op = CURRENT_DATETIME;
                                                                        }
                                                                        if ($key_op_qn_op == "opt_question_id") {
                                                                            $val_op_qn_op = $new_opt_question_id;
                                                                        }
                                                                        $insert_option_question_opn[$key_op_qn_op] = $val_op_qn_op;
                                                                    }
                                                                }
                                                                if ($insert_option_question_opn) {
                                                                    $this->db->insert("form_via_form_main_fields_opt_question_options", $insert_option_question_opn);
                                                                    $new_opt_question_option_id = $this->db->insert_id();

                                                                    //@kiran@21072025 - Improvement : When we clone any section which has second level drilldown in dropdown answer type, then second level conditions should also be copied.
                                                                    $where_relational = array("rel_opt_question_id" => $value_op_qn->opt_question_id, 
                                                                    "rel_option_id"=>$value_opqn_opn->ans_opt_question_id,
                                                                    "deleted_at" => "0000-00-00 00:00:00");
                                                                    $relational_questions = $this->Sitefunction->fetchData("form_via_form_main_fields_opt_questions", $where_relational);
                                                                    if(!empty($relational_questions)){
                                                                        foreach ($relational_questions as $value_relational) {
                                                                            $insert_relationaloption_question = array();
                                                                            foreach ($value_relational as $key_op_qn_op1 => $val_op_qn_op1) {
                                                                                if ($key_op_qn_op1 != "opt_question_id") {
                                                                                    if ($key_op_qn_op1 == "created_at" || $key_op_qn_op1 == "updated_at") {
                                                                                        $val_op_qn_op1 = CURRENT_DATETIME;
                                                                                    }
                                                                                    if ($key_op_qn_op1 == "question_id") {
                                                                                        $val_op_qn_op1 = $new_fvf_main_field_id;
                                                                                    }
                                                                                    if ($key_op_qn_op1 == "option_id") {
                                                                                        $val_op_qn_op1 = null;
                                                                                    }
                                                                                    if ($key_op_qn_op1 == "rel_option_id") {
                                                                                        $val_op_qn_op1 = $new_opt_question_option_id;
                                                                                    }
                                                                                    if ($key_op_qn_op1 == "rel_opt_question_id") {
                                                                                        $val_op_qn_op1 = $new_opt_question_id;
                                                                                    }
                                                                                    $insert_relationaloption_question[$key_op_qn_op1] = $val_op_qn_op1;
                                                                                }
                                                                            }
                                                                            if (!empty($insert_relationaloption_question)) {
                                                                                $new_relational_opt_question_id = $this->Sitefunction->insertData("form_via_form_main_fields_opt_questions", $insert_relationaloption_question);

                                                                                $where_option_opq_opn = array("opt_question_id" => $value_relational->opt_question_id);
                                                                                $relational_option_question_options = $this->Sitefunction->fetchData("form_via_form_main_fields_opt_question_options", $where_option_opq_opn);
                                                                                if(!empty($relational_option_question_options)){
                                                                                    foreach ($relational_option_question_options as $value_relational_opqn_opn) {
                                                                                        $insert_relational_option_question_opn = array();
                                                                                        foreach ($value_relational_opqn_opn as $key_relq_op => $value_relqn_op) {
                                                                                            if ($key_relq_op != "ans_opt_question_id") {
                                                                                                if ($key_relq_op == "created_at" || $key_relq_op == "updated_at") {
                                                                                                    $value_relqn_op = CURRENT_DATETIME;
                                                                                                }
                                                                                                if ($key_relq_op == "opt_question_id") {
                                                                                                    $value_relqn_op = $new_relational_opt_question_id;
                                                                                                }
                                                                                                $insert_relational_option_question_opn[$key_relq_op] = $value_relqn_op;
                                                                                            }
                                                                                        }
                                                                                        if (!empty($insert_relational_option_question_opn)) {
                                                                                            $this->db->insert("form_via_form_main_fields_opt_question_options", $insert_relational_option_question_opn);
                                                                                        }
                                                                                    }
                                                                                }
                                                                            }
                                                                        }
                                                                    }
                                                                    //end
                                                                    //end@kiran@21072025
                                                                }
                                                            }
                                                        }
                                                    }
                                                }
                                            }
                                        }
                                    }
                                }
                            }
                        }
                    }

    //@mitesh@24072026#sub_sectionSectionClone - When cloning a main section, also clone its direct child sub-sections under the new parent
    private function cloneChildSubSectionsOfMain($old_main_section_id, $new_main_section_id, $fvf_main_form_id, $currentMainForm)
    {
        $childSections = $this->db
            ->from('form_via_form_main_sections')
            ->where('fvf_main_form_id', (int) $fvf_main_form_id)
            ->where('parent_section_id', (int) $old_main_section_id)
            ->where('deleted_at', '0000-00-00 00:00:00')
            ->order_by('CASE WHEN (order_sequence = 0 OR order_sequence IS NULL) THEN fvf_section_id ELSE order_sequence END', 'ASC', false)
            ->get()
            ->result();

        if (empty($childSections)) {
            return;
        }

        foreach ($childSections as $childSection) {
            $child_section_data = array(
                "fvf_section_name" => $childSection->fvf_section_name ?? '',
                "fvf_section_value" => $childSection->fvf_section_value ?? 0,
                "fvf_main_form_id" => $fvf_main_form_id ?? 0,
                "fvf_section_users" => $childSection->fvf_section_users ?? null,
                "is_repeat_section" => $childSection->is_repeat_section ?? 0,
                "is_repeat_label" => $childSection->is_repeat_label ?? 0,
                "is_hide_section" => $childSection->is_hide_section ?? 0,
                "order_sequence" => $childSection->order_sequence ?? 0,
                "created_at" => CURRENT_DATETIME,
                "openurl_qr_code" => $childSection->openurl_qr_code ?? null,
                "open_url_status" => $childSection->open_url_status ?? 0,
                "nc_form_open_url" => $childSection->nc_form_open_url ?? null,
                "is_section_na" => $childSection->is_section_na ?? 0,
                "section_na_label" => $childSection->section_na_label ?? null,
                "parent_section_id" => (int) $new_main_section_id,
                "is_sub_section" => 1,
            );
            $new_child_section_id = $this->Sitefunction->insertData("form_via_form_main_sections", $child_section_data);
            if (!$new_child_section_id) {
                continue;
            }
            $this->Sitefunction->updateData(
                "form_via_form_main_sections",
                "fvf_section_id",
                $new_child_section_id,
                array("order_sequence" => $new_child_section_id)
            );
            $this->cloneSectionQuestionsAndRelated(
                (int) $childSection->fvf_section_id,
                (int) $new_child_section_id,
                $fvf_main_form_id,
                $currentMainForm
            );
        }
    }

    //@kiran@22082023 - Clone process categorization and termination
    function cloneProcessQuestions($arg)
    {
        $question_id = $arg['question_id'];
        $new_question_id = $arg['new_question_id'];
        $form_id = $arg['mainform_id'];
        $left_form_id = $arg['left_form_id'];
        $left_form_type = $arg['left_form_type'];
        $current_datetime = CURRENT_DATETIME;
        $query = 'INSERT INTO form_via_form_processcate_conditions (form_id, left_form_id, left_form_type, answer_value, question_id, color_code, process_type, created_at, updated_at)
            SELECT "' . $form_id . '", "' . $left_form_id . '", "' . $left_form_type . '", answer_value, "' . $new_question_id . '", color_code, process_type, "' . $current_datetime . '", "' . $current_datetime . '" FROM form_via_form_processcate_conditions WHERE question_id = ' . $question_id;
        $this->db->query($query);
    }
    //@kiran@22082023 - Clone Action-node workflows
    function cloneActionNode($arg)
    {
        $question_id = $arg['question_id'];
        $new_question_id = $arg['new_question_id'];
        $form_id = $arg['mainform_id'];
        $left_form_id = $arg['left_form_id'];
        $current_datetime = CURRENT_DATETIME;
        $query = 'INSERT INTO form_via_form_action_node_conditions (form_id, left_form_id, question_id, answer_value, user_ids, target_date_days, is_user_dropdown, nc_form_id, created_at, updated_at)
            SELECT "' . $form_id . '", "' . $left_form_id . '", "' . $new_question_id . '", answer_value, user_ids, target_date_days,is_user_dropdown,nc_form_id, "' . $current_datetime . '", "' . $current_datetime . '" FROM form_via_form_action_node_conditions WHERE question_id = ' . $question_id;
        $this->db->query($query);
    }
}
