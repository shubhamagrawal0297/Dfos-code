<?php

use Mpdf\Tag\Em;

if (! defined('BASEPATH')) exit('No direct script access allowed');
require APPPATH . '/libraries/REST_Controller.php';
//ini_set('display_errors','1');
class FormQuestionNewControllerApi extends REST_Controller
{

    /*
        Created By : Kiran-designx
        Comment : #hidequestionapi
        Date : 05-Jun-2024
        Reason : Creating new api for hide-question and Question list screen (v3)
    */

    public function __construct()
    {
        parent::__construct();
        $this->load->library('authorizationcheck');
        $this->load->model('v3/Form_audit_model');
        $this->load->model('FormViaFormMainModel'); //@mitesh@06072026#sub_section - Loaded for countSubSectionsByParent() used in questions API flat-audit detection
    }

    public function hideQuestionApi_get()
    {

        try {

            $user_id = $this->input->get("user_id");
            $fvf_main_field_id = $this->input->get("fvf_main_field_id");
            $fvf_main_field_option_id = $this->input->get("fvf_main_field_option_id");
            $fvf_main_ans_id = $this->input->get("fvf_main_ans_id"); //@kiran@04072024#hideqnauditedit 
            $rel_option_id = $this->input->get("rel_option_id"); //@mitesh@02072025#HiddenQuestionDrillDown

            $param_req = ['fvf_main_field_id', 'fvf_main_field_option_id', 'user_id'];
            $param_error = $this->authorizationcheck->checkRequiredParameters($param_req, 'get');
            if ($param_error):
                $this->response($param_error, 403);
            endif;

            // Query to get question data
            $hideQuestions = $this->getHideQuestions($fvf_main_field_id, $fvf_main_field_option_id,$rel_option_id);//@mitesh@02072025#HiddenQuestionDrillDown - $rel_option_id added as argument
            if (empty($hideQuestions)):
                $response = [
                    'status' => 'error',
                    'message' => 'No record found'
                ];
                $this->response($response, 404);
            endif;

            $data = [];

            foreach ($hideQuestions as $value) {

                //@kiran@04072024#hideqnauditedit
                $value->answer_object_hide = (object)array();
                if ($fvf_main_ans_id):
                    if($rel_option_id) //@mitesh@02072025#HiddenQuestionDrillDown - If rel_option_id found then first find ref audit id and then get its answer
                    {
                        $getRefQuestionAuditIdQuery = "SELECT a.ref_fvf_main_op_quest_audit_id FROM form_via_form_main_opt_quest_audits a LEFT JOIN form_via_form_main_opt_quest_audits b ON a.ref_fvf_main_op_quest_audit_id = b.fvf_main_op_quest_audit_id WHERE (a.fvf_main_ans_id = $fvf_main_ans_id OR b.fvf_main_ans_id = $fvf_main_ans_id) AND a.opt_question_id={$value->opt_question_id} AND a.deleted_at = '0000-00-00 00:00:00' AND b.deleted_at = '0000-00-00 00:00:00'";
                        $getOptQuestionId = $this->db->query($getRefQuestionAuditIdQuery)->row();
                        
                        if($getOptQuestionId && $getOptQuestionId->ref_fvf_main_op_quest_audit_id)
                        {
                            //@mitesh@02072025#HiddenQuestionDrillDown - answer_type is added to get answer type from ref audit - to identify if current question answer type and previously stored answer type is same
                            //@mitesh@25072025#NextLevelHiddenQuestionRemark - answer_remark added to get remark of hidden question
                            $arg_clone_option = array("ref_fvf_main_op_quest_audit_id" => $getOptQuestionId->ref_fvf_main_op_quest_audit_id,"opt_question_id" => $value->opt_question_id);
                            $value->answer_object_hide = $this->Sitefunction->fetchData("form_via_form_main_opt_quest_audits", $arg_clone_option, "fvf_main_op_quest_answer as answer,answer_type,is_value,'' as answer_type_image_url,created_at,ans_opt_question_id,ans_opt_question_value,fvf_main_op_quest_audit_id,fvf_main_op_quest_answer_remark as answer_remark")[0] ?? (object)array();
                        }
                    }
                    else //@mitesh@02072025#HiddenQuestionDrillDown - Existing code below
                    {
                        //@mitesh@02072025#HiddenQuestionDrillDown - answer_type is added to get answer type from ref audit - to identify if current question answer type and previously stored answer type is same
                        //@mitesh@25072025#NextLevelHiddenQuestionRemark - answer_remark added to get remark of hidden question
                        $arg_clone_option = array("opt_question_id" => $value->opt_question_id, "fvf_main_ans_id" => $fvf_main_ans_id);
                        $value->answer_object_hide = $this->Sitefunction->fetchData("form_via_form_main_opt_quest_audits", $arg_clone_option, "fvf_main_op_quest_answer as answer,answer_type,is_value,'' as answer_type_image_url,created_at,ans_opt_question_id,ans_opt_question_value,fvf_main_op_quest_answer_remark as answer_remark")[0] ?? (object)array();
                    }

                    if ($value->answer_type == 'Image' && $value->answer_object_hide->answer) {
                        $path_hide = $this->ImageUpload->getAnswerImageUrl($value->answer_object_hide->answer, $value->answer_object_hide->created_at);
                        $value->answer_object_hide->answer_type_image_url = $path_hide ? $path_hide : "";
                    }
                endif;
                //End

                $questionOptions = [];
                if (in_array($value->answer_type, ["Dropdown", "Radio", "Checkbox"])):
                    $questionOptions = $this->getHideQuestionOptions(array("answer_type" => $value->answer_type, "opt_question_id" => $value->opt_question_id));
                    if(!$questionOptions) //@mitesh@06082025#Remove Hidden Question if there are no options in it
                    {
                        continue;
                    }
                    else
                    {
                        foreach($questionOptions as $opt)
                        {
                            $checkOptionExist = $this->db->query('SELECT * FROM form_via_form_main_fields_opt_questions f WHERE f.rel_option_id = '.$opt->ans_opt_question_id)->num_rows();
                            if($checkOptionExist == 0)
                            {
                                $opt->rel_option_exists = 0;
                            }
                        }
                    }
                endif;
                if ($value->answer_type == 'Material' && $value->question_material):
                    $questionOptions = $this->getHideQuestionOptions(array("answer_type" => $value->answer_type, "question_material" => $value->question_material));
                endif;
                $value->option_question_options = $questionOptions;
                $data[] = $value;
            }

            $response = [
                'status' => 'success',
                'message' => 'Hide question listed successfully',
                'Root' => ["records" => $data]
            ];
            $this->response($response, 200);
        } catch (Exception $e) {
            $response = [
                'status' => 'error',
                'message' => $e->getMessage()
            ];
            $this->response($response, 400);
        }
    }
    function getHideQuestions($question_id, $option_id,$rel_option_id=null) //@mitesh@02072025#HiddenQuestionDrillDown - $rel_option_id added as parameter
    {
        $this->db->select('*,IFNULL(is_value,0) as is_value,IFNULL(is_value_operation,0) as is_value_operation');
        $this->db->where("question_id", $question_id);
        if($rel_option_id) //@mitesh@02072025#HiddenQuestionDrillDown
        {
            $this->db->where("rel_option_id", $rel_option_id);
            $this->db->where("option_id", null);
            $this->db->where("rel_opt_question_id", $option_id);
        }
        else //@mitesh@02072025#HiddenQuestionDrillDown - Earlier default working code
        {
            $this->db->where("option_id", $option_id);
        }
        $this->db->where("deleted_at", "0000-00-00 00:00:00");
        $res = $this->db->get("form_via_form_main_fields_opt_questions");
        if ($res->num_rows() == 0) {
            return false;
        }
        return $res->result();
    }
    function getHideQuestionOptions($arg)
    {
        $options = [];
        if (in_array($arg['answer_type'], ["Dropdown", "Radio", "Checkbox"])):
            /*
            #Old working query commented @mitesh@02072025#HiddenQuestionDrillDown
            $this->db->select("*");
            $this->db->where("opt_question_id", $arg['opt_question_id']);
            $this->db->where("deleted_at", "0000-00-00 00:00:00");//@mitesh@14072025#BugDeleteHiddenOptions - To removed deleted options
            $res = $this->db->get("form_via_form_main_fields_opt_question_options");
            if ($res->num_rows() > 0):
                $options = $res->result();
            }
            */

            /*
            @mitesh@02072025#HiddenQuestionDrillDown - New query
            Reason for new query - To identify if selected option has more question (Level 2 Drilldown case)
            - Only selected columns returned instead of select *
            //@mitesh@13092025#HiddenQuestion-IsOptionRemarkMandatory - Added qoq.is_option_remark_mandatory
            */

            //@mitesh@29092025- rel_option_exists is 1 only when answer_type is Dropdown otherwise 0
            $caseCondition = "";
            if ($arg['answer_type'] == "Dropdown") {
                $caseCondition .= "1 as rel_option_exists ";
            } else {
                $caseCondition .= "0 as rel_option_exists ";
            }
            
            $this->db->select("qoq.ans_opt_question_id,qoq.opt_question_id,qoq.ans_opt_question_name,qoq.ans_opt_question_value,qoq.answer_type,qoq.is_option_remark_required,qoq.is_option_remark_mandatory,$caseCondition", false); //is_option_remark_required key added - @mitesh@24072025#NextLevelHiddenQuestionRemark
            $this->db->from("form_via_form_main_fields_opt_question_options qoq");
            $this->db->join("form_via_form_main_fields_opt_questions qo", "qo.rel_option_id = qoq.ans_opt_question_id", "LEFT");
            $this->db->where("qoq.opt_question_id", $arg['opt_question_id']);
            $this->db->where("qoq.deleted_at", "0000-00-00 00:00:00");//@mitesh@06082025
            $this->db->group_by("qoq.ans_opt_question_id"); // Group by unique identifier from qoq
            $res = $this->db->get();

            if ($res->num_rows() > 0) {
                $options = $res->result();
            }
        endif;
        if ($arg['answer_type'] == 'Material'):
            $this->db->select("material_id as ans_opt_question_id,material_name as ans_opt_question_name,'Material' as answer_type");
            $this->db->where_in("material_id", explode(',', $arg['question_material']));
            $this->db->where("deleted_at", '0000-00-00 00:00:00');
            $res = $this->db->get("materials_new");
            if ($res->num_rows() > 0):
                $options = $res->result();
            endif;
        endif;
        return $options;
    }

    public function questionListApi_get()
    {
        try {

            $user_id = trim($this->input->get("user_id"));
            $fvf_main_form_id = trim($this->input->get("fvf_main_form_id"));
            $fvf_section_id = trim($this->input->get("fvf_section_id")); //Section wise Audit Get single Section Ques
            $fvf_qrcode_id = trim($this->input->get("fvf_qrcode_id")); // QR scan on app home screen
            $fvf_main_audit_id = trim($this->input->get("fvf_main_audit_id")); //Passed in case of save draft and Clone
            $fvf_areaqrcode_id = trim($this->input->get("fvf_areaqrcode_id")); // Area level QRcode scan
            $is_clone_icon = trim($this->input->get("is_clone_icon")); //While clone screen
            $linked_mainaudit_id = trim($this->input->get("linked_mainaudit_id")); // @maulik@15042025 - ##linked_mainaudit_id
            //@kiran@02082024#saveasdraftapikiran
            $is_draft_audit = trim($this->input->get("is_draft_audit"));
            $is_audit_edit = trim($this->input->get("is_audit_edit")); //@mitesh@17062026#AuditEditLoadPreviousAnswers - Added: read is_audit_edit from formfields URL so API knows edit mode
            $is_open_url = trim($this->input->get("is_open_url")); //@mitesh@18092024
            $alarm_id = trim($this->input->get("alarm_id")); //@mitesh@10092025#PassAlarmIdInQuestionListAPI

            //@kiran@02092025#isrepeatquestion - Repeat Question Button
            $fvf_main_field_id = trim($this->input->get("fvf_main_field_id"));
            $fvf_main_field_id_repeatqn = $fvf_main_field_id;
            $pqcs_id = trim($this->input->get("pqcs_id"));//@mitesh@30052026#PassPQCSIDINAPI
            $schedule_id = trim($this->input->get("schedule_id"));//@mitesh@30052026#PassScheduleIDINAPI
            $audit_id = trim($this->input->get("audit_id"));//@mitesh@30052026#PassScheduleIDINAPI
            
            $param_req = ['user_id', 'fvf_main_form_id'];
            $param_error = $this->authorizationcheck->checkRequiredParameters($param_req, 'get');
            if ($param_error):
                $this->response($param_error, 403);
            endif;

            $decodedToken = $this->authorizationcheck->checkAuthorization();
            if (!$decodedToken) :
                $response = [
                    'status' => 'invalid',
                    'message' => SESSION_EXPIRE_MSG
                ];
                $this->response($response, 403);
            endif;

            //@kiran@02082024#saveasdraftapikiran - added draft_audit and audit_id in argument //@kiran@02092025#isrepeatquestion - Passed fvf_main_field_id in argument
            $is_audit_edit = $is_audit_edit ? 1 : 0; //@mitesh@17062026#AuditEditLoadPreviousAnswers - Normalize flag before answer lookup
            $isDraftClone = ($is_clone_icon || $is_draft_audit || $is_audit_edit) ? 1 : 0; //@mitesh@17062026#AuditEditLoadPreviousAnswers - Changed: treat audit edit like clone/draft so answer_object is populated in section_data

            $formData = $this->getFormData($fvf_main_form_id);
            if (!$formData):
                $response = [
                    'status' => 'error',
                    'message' => 'Form data not found'
                ];
                $this->response($response, 404);
            endif;

            //@mitesh@07072026#sub_sectionClosureForm - Closure forms always audit all sections on one flat page (ignore is_section_wise_audit / is_section_show)
            $isClosureForm = !empty($formData->is_closure_form) && (int) $formData->is_closure_form === 1;

            //@mitesh@29092026#sub_sectionFlag - Nesting applies only when Enable Sub Section is on; flag off keeps the clicked section as a normal section
            $enableSubSection = ((int) ($formData->enable_sub_section ?? 0) === 1);

            //@mitesh@06072026#sub_section - When fvf_section_id is a main section that has child sub-sections, audit all sub-section questions on one flat page (no per-sub-section step)
            //@mitesh@10082026#ExcludeDeletedSectionTree - Do not flat-load children when the main section itself is deleted
            $forceFlatSubSectionAudit = false;
            if ($enableSubSection && $fvf_section_id && $this->isActiveMainSection((int) $fvf_main_form_id, (int) $fvf_section_id)
                && $this->FormViaFormMainModel->countSubSectionsByParent($fvf_main_form_id, (int) $fvf_section_id) > 0) {
                $forceFlatSubSectionAudit = true;
            }

            //@mitesh@06072026#sub_section - parent_section_id loads child sub-section rows; section_id cleared so getSections/getQuestions fetch all children under this main section
            $argsn = (object) array(
                "form_id" => $fvf_main_form_id,
                "section_id" => $forceFlatSubSectionAudit ? null : $fvf_section_id,
                "parent_section_id" => $forceFlatSubSectionAudit ? (string) $fvf_section_id : "",
                "isDraftClone" => $isDraftClone,
                "audit_id" => $fvf_main_audit_id,
                "fvf_main_field_id" => $fvf_main_field_id_repeatqn,
                "enable_sub_section" => $enableSubSection ? 1 : 0
            );
            $sections = $this->getSections($argsn);
            if (empty($sections)):
                $response = [
                    'status' => 'error',
                    'message' => 'Sections not found'
                ];
                $this->response($response, 404);
            endif;

            //@mitesh@07072026#sub_sectionClosureForm - On closure flat page, hide main-section shell rows when child sub-sections are in the same form (questions live on sub-section ids)
            //@mitesh@16072026#cloneSubSectionSequence - Same grouping for clone flat page so main + its sub-sections stay in sequence
            //@mitesh@10082026#HideMainSectionQuestionsWhenHasSubs - Same shell hide for normal questions API when a main section has sub-sections (leftover main questions must not appear)
            //@mitesh@11082026#sub_sectionSequence - Hierarchical sort for every enable_sub_section flat list (not only closure/clone); filter/hide rules unchanged
            $applySubSectionFlatGrouping = $enableSubSection;
            //@mitesh@10082026#HideMainSectionQuestionsWhenHasSubs - Drop main-section rows that have active children (DB), so leftover main questions are not listed; main-only sections unchanged.
            //@mitesh@10082026#ExcludeDeletedSectionTree - Also drop sub-sections whose parent main section is deleted/missing
            if ($applySubSectionFlatGrouping) {
                $mainFormIdForSubFilter = (int) $fvf_main_form_id;
                $formViaFormMainModel = $this->FormViaFormMainModel;
                $activeParentIds = $this->getActiveMainSectionIds($mainFormIdForSubFilter);
                $sections = array_values(array_filter($sections, function ($sectionRow) use ($mainFormIdForSubFilter, $formViaFormMainModel, $activeParentIds) {
                    if (!empty($sectionRow->parent_section_id)) {
                        return in_array((int) $sectionRow->parent_section_id, $activeParentIds, true);
                    }
                    return $formViaFormMainModel->countSubSectionsByParent($mainFormIdForSubFilter, (int) $sectionRow->fvf_section_id) === 0;
                }));
            }
            //end@mitesh@07072026#sub_sectionClosureForm

            //@mitesh@16092026#subSectionUsersAccess - Apply same fvf_section_users gate used by getSectionAuditStatus when flat-loading sub-sections (previously only leaf mains were filtered)
            //@mitesh@21102026#SecondaryFormOpenSectionUsers - Keep this gate on sub-section flat load only. A normal form (Enable Sub Section off) still opens for its assigned users; section users stay a section-list status, not a reason to hide the whole form.
            if ($enableSubSection) {
                $sections = $this->filterSectionsByUserAssignment($sections, $user_id, $fvf_main_audit_id, true);
                if (empty($sections)):
                    $response = [
                        'status' => 'error',
                        'message' => 'Sections not found'
                    ];
                    $this->response($response, 404);
                endif;
            }

            //@mitesh@07072026#sub_sectionCloneStrip - Load parent main-section names whenever response includes sub-sections
            //@mitesh@08072026#sub_sectionTitleParent - Always map parent names for subsection pages (top title + strip); not limited to clone/closure
            $parentSectionNameMap = [];
            $parentSectionOrderMap = []; //@mitesh@07072026#sub_sectionClosureForm - Parent main-section sort order for closure flat list
            $parentSectionIds = [];
            foreach ($sections as $sectionRow) {
                if (!empty($sectionRow->parent_section_id)) {
                    $parentSectionIds[] = (int) $sectionRow->parent_section_id;
                }
            }
            $parentSectionIds = array_values(array_unique($parentSectionIds));
            if ($parentSectionIds) {
                $parentRows = $this->db
                    ->select('fvf_section_id, fvf_section_name, order_sequence')
                    ->from('form_via_form_main_sections')
                    ->where_in('fvf_section_id', $parentSectionIds)
                    ->where('fvf_main_form_id', (int) $fvf_main_form_id)
                    ->where('deleted_at', '0000-00-00 00:00:00')
                    ->get()
                    ->result();
                foreach ($parentRows as $parentRow) {
                    $parentSectionId = (int) $parentRow->fvf_section_id;
                    $parentSectionNameMap[$parentSectionId] = $parentRow->fvf_section_name;
                    $parentSectionOrderMap[$parentSectionId] = $this->resolveSectionSortOrder($parentRow);
                }
            }
            //end@mitesh@07072026#sub_sectionCloneStrip

            //@mitesh@07072026#sub_sectionClosureForm - Sort flat list by parent main-section order, then sub-section order
            //@mitesh@16072026#cloneSubSectionSequence - Apply same hierarchical order on clone so sequence is Main1+subs, Main2+subs, standalone, ...
            //@mitesh@11082026#sub_sectionSequence - Also for normal questions API (is_clone_icon=0) so form 10687-style lists stay: Your Info subs → Company Information → Education subs → Review subs
            if ($applySubSectionFlatGrouping) {
                $sections = $this->sortClosureFormSections($sections, $parentSectionOrderMap);
            }
            //end@mitesh@07072026#sub_sectionClosureForm

            $formQuestions = $this->getQuestions($argsn);
            if (!$formQuestions):
                $response = [
                    'status' => 'error',
                    'message' => 'Questions data not found'
                ];
                $this->response($response, 404);
            endif;

            //Get answers incase of clone of audit //@kiran@01092025#isrepeatquestion - user_id parameter added in $answersArray
            $answersArray = false;
            $auditData = null;
            if ($isDraftClone && $fvf_main_audit_id):
                $answersArray = $this->Sitefunction->fetchData("form_via_form_main_audit_answers", ["fvf_main_audit_id" => $fvf_main_audit_id,'deleted_at' => '0000-00-00 00:00:00'], "fvf_main_field_id,answer,is_value,answer_remark,task_responsibility_id,nc_remark,task_target_date,answer_image,fvf_main_field_type,is_nc_marked,fvf_main_ans_id,fvf_main_field_option_id,is_improvement,is_rnc,answer_number_value,is_nc_hold,created_at,is_na,workflow_type,workflow_userids,workflow_ncform_id,location_latlong,answer_attachment,section_repeat_id,user_id,is_not_audited,voice_recording_file"); //@mitesh@24022026#NotAuditedButton - is_not_audited column added in selection
            endif;
            if ($fvf_main_audit_id):
                //@mitesh@11062025#ScheduleIdInDraft = fvf_schedule_id column added below
                $auditData = $this->Sitefunction->fetchData("form_via_form_main_audits", array("fvf_main_audit_id" => $fvf_main_audit_id), "site_id,plant_id,area_id,line_id,sku_id,resource_id,resource_question,fvf_main_audit_id,subresource_id,subresource_question,proxy_date,proxydate_question,form_unique_number,linked_mainaudit_id,fvf_schedule_id,fvf_schedule_interval_id,is_schedule_audit,is_draft_save")[0] ?? null; //@mitesh@05102026#ScheduleVsNormalAudit - interval + schedule flag so a draft reopens on the same entry path
                $form_unique_number = $auditData->form_unique_number; //@kiran@11072023 - Section wise audit Watermark pass form-unique-number
            endif;

            //@kiran@26032026 - FR - Dynamic Question Info. for Sec Forms - API
            $mainAuditData = null;
            if($linked_mainaudit_id){
                $mainAuditData = $this->Sitefunction->fetchDataSingleRow("form_via_form_main_audits", array("fvf_main_audit_id" => $linked_mainaudit_id), "fvf_main_audit_id,dynamic_question_info");
            }
            //end@kiran@26032026

            $data = [];

            //@kiran@30042025 - 383562 - Min/Max values of a Bluetooth answer type to be auto fetched & displayed while auditing.
            $skuData = null;
            if($formData->enable_auto_apply_sku_ranges == 1 && $linked_mainaudit_id){
                $findSkuAnswerID = $this->db->select('fvf_main_field_option_id')
                    ->from('form_via_form_main_audit_answers ans')
                    ->join('form_via_form_main_fields qn','qn.fvf_main_field_id = ans.fvf_main_field_id')
                    ->where('fvf_main_audit_id',$linked_mainaudit_id)
                    ->where('qn.fvf_main_form_id',$formData->linked_main_form)
                    ->where('qn.is_sku_reference_field',1)
                    ->limit(1)
                    ->get()
                    ->row();
                if($findSkuAnswerID){
                    $answerData = $this->Sitefunction->fetchDataSingleRow("form_via_form_main_audit_answers",["fvf_main_ans_id"=>$findSkuAnswerID->fvf_main_field_option_id],"fvf_main_field_option_id");
                    if($answerData && $answerData->fvf_main_field_option_id){
                        $skuData = $this->db->from('material_types')
                            ->select("materialtype_id,material_type,COALESCE(NULLIF(min_weight, ''), 0) as sku_min_range,COALESCE(NULLIF(max_weight, ''), 0) as sku_max_range")
                            ->where('materialtype_id',$answerData->fvf_main_field_option_id)
                            ->where("deleted_at", '0000-00-00 00:00:00')
                            ->limit(1)
                            ->get()
                            ->row();
                    }
                }
            }
            //end@kiran@30042025

            //@kiran@28102026#auditQnHide - Drop questions hidden for this main form audit id
            $dynamicHiddenFieldIds = $this->dynamicHiddenFieldIds($formData, $linked_mainaudit_id, $auditData);
            $formQuestions = $this->questionsWithoutDynamicHide($formQuestions, $dynamicHiddenFieldIds);

            $apiAnswersData = []; //@mitesh@23072024#FeatureApiAnsTypeExcludeSameOption - Save as draft api answers data
            foreach ($sections as $key => $section) {
                $fvf_section_id = $section->fvf_section_id;

            //@mitesh@07072026#sub_sectionCloneStrip - Expose parent_section_name when section is a sub-section; fvf_section_name unchanged for submit/repeat/hidden fields
                //@mitesh@08072026#sub_sectionTitleParent - parent_section_name always filled for subsections (used by web top title + clone/closure strip)
                //@mitesh@22072026#parentSectionIdString - Return parent_section_id as string; blank when main section (was int/0)
                //@mitesh@29092026#sub_sectionFlag - Flag off: do not expose parent/sub-section markers, so the audit page renders a normal section
                if ($enableSubSection) {
                    $section->parent_section_id = !empty($section->parent_section_id) ? (string) $section->parent_section_id : '';
                    $section->parent_section_name = '';
                    if ($section->parent_section_id !== '' && (int) $section->parent_section_id > 0) {
                        $section->parent_section_name = $parentSectionNameMap[(int) $section->parent_section_id] ?? '';
                    }
                } else {
                    $section->parent_section_id = '';
                    $section->parent_section_name = '';
                    $section->is_sub_section = 0;
                }
                //end@mitesh@07072026#sub_sectionCloneStrip

                if ($section->section_image) {
                    $section_image_url = IMAGES_UPLOAD_DISPLAY_PATH .'form_via_form/section_images/'. $formData->module_id."/".$fvf_main_form_id."/".$fvf_section_id.'/'.$section->section_image;
                    $section->section_image = file_exists($section_image_url) ?  site_url() . $section_image_url : "";
                }

                //@kiran@02082024#saveasdraftapikiran - Added array values function to show section-repated data in draft
                $is_repeatQn = false; //@kiran@08092025#isrepeatquestion
                $questions = array_values(array_filter((is_array($formQuestions)?$formQuestions:[]), function ($item) use ($fvf_section_id, &$is_repeatQn) {
                    if ($item->is_repeat_question == 1) {
                        $is_repeatQn = true;
                    }
                    return $item->fvf_section_id == $fvf_section_id;
                }));

                //@kiran@08092025#isrepeatquestion- Repeat Question Button
                if($isDraftClone == 1 && $section->section_repeat_id !=='' && $is_repeatQn){
                    $argsn->section_repeat_id = $section->section_repeat_id;
                    $argsn->section_id = $section->fvf_section_id;
                    $questionRepeated = $this->getQuestionsWithRepeated($argsn);
                    $questions = !empty($questionRepeated) ? $questionRepeated : $questions;
                }
                //end@kiran
                //@kiran@28102026#auditQnHide - Repeated questions follow the same dynamic hide list
                $questions = $this->questionsWithoutDynamicHide($questions, $dynamicHiddenFieldIds);

                $questionArray = [];
                foreach ($questions as $keyqn => $question) {

                    //@kiran@06052025 - Bluetooth range issue
                    if($question->number_max_range <= 0){
                        $question->number_min_range = '0';
                        $question->number_max_range = '0';
                    }
                    //end@kiran
                    //@kiran@26062025
                    if($question->number_min_range === null){
                        $question->number_min_range = '0';
                    }
                    //end

                    //@kiran@07082025 - Scoring step range issue
                    if($question->fvf_main_field_type == 'Scoring'){
                        $question->scoring_step_range = $question->scoring_step_range > 0 ? $question->scoring_step_range : "1"; //Set default scoring step range
                    } 
                    //end

                    //Default parameters
                    $question->module_id = $formData->module_id; //@kiran@09072024 - Shift answer type
                    $question->is_sku = '0'; //Used to identify is Sku Question
                    $question->is_option_image = 0; // for appteam showing option image
                    $question->external_api_view_type = ''; //ExternalApi
                    $question->is_view_info_button = ''; //QrCode
                    $question->fvf_main_field_nc_name = $question->fvf_main_field_nc_name ? $question->fvf_main_field_nc_name : "NC";
                    $question->is_info_icon = 1; // Show Information icon in Question list screen
                    $question->is_answer_remark_required = $question->is_answer_remark == 0 ? 0 : $question->is_answer_remark_required;
                    $question->is_validation = 0; //Validate Form on submit

                    $fvf_main_field_type = $question->fvf_main_field_type;
                    $fvf_main_field_id = $question->fvf_main_field_id;

                    if ($question->fvf_main_field_image) {
                        $image_url = IMAGES_UPLOAD_DISPLAY_PATH . "form_via_form/question_image/" . $question->fvf_main_field_image;
                        $question->fvf_main_field_image = file_exists($image_url) ?  site_url() . $image_url : "";
                    }

                    if ($question->fvf_main_field_video) {
                        $video_url = IMAGES_UPLOAD_DISPLAY_PATH . "form_via_form/question_video/" . $question->fvf_main_field_video;
                        $question->fvf_main_field_video = file_exists($video_url) ?  site_url() . $video_url : "";
                    }

                    if ($question->fvf_main_field_pdf) {
                        $pdf_url = IMAGES_UPLOAD_DISPLAY_PATH . "form_via_form/question_pdf/" . $question->fvf_main_field_pdf;
                        $question->fvf_main_field_pdf = file_exists($pdf_url) ?  site_url() . $pdf_url : "";
                    }
                    
                    //@mitesh@28012026#question_excel
                    if ($question->fvf_main_field_excel) {
                        $excel_url = IMAGES_UPLOAD_DISPLAY_PATH . "form_via_form/question_excel/" . $question->fvf_main_field_excel;
                        $question->fvf_main_field_excel = file_exists($excel_url) ?  site_url() . $excel_url : "";
                    }

                    //Clone Audit
                    $question->answer_object = null; //@kiran@08082024#saveasdraftapikiran - Changed default value from object to false
                    //@kiran@02082024#saveasdraftapikiran - Return answer data for draft & clone
                    if ($isDraftClone && $fvf_main_audit_id):
                        $section_repeat_id = $section->section_repeat_id ? $section->section_repeat_id : 0;
                        //@kiran@08092025#isrepeatquestion - Answer_id filter added in array_reduce function
                        $qn_answer_id = $question->fvf_main_ans_id ? $question->fvf_main_ans_id : 0;
                        //end@kiran
                        $answerData = array_reduce($answersArray, function ($carry, $item) use ($fvf_main_field_id, $section_repeat_id, $qn_answer_id) {
                            if (
                                $item->fvf_main_field_id == $fvf_main_field_id && $item->section_repeat_id == $section_repeat_id && (
                                (
                                    $qn_answer_id > 0 && isset($item->fvf_main_ans_id) && $item->fvf_main_ans_id == $qn_answer_id) ||
                                    ($qn_answer_id == 0)
                                )
                            ) {
                                return $item;
                            }
                            return $carry;
                        }, null);
                        if ($answerData):
                            $answerData->fvf_main_field_workflow_targetdate = $question->fvf_main_field_workflow_targetdate; //TargetDate issue workflow

                            //@mitesh@15062026#MultiUserSecondaryForm - Expose draft saver name in question API so web/mobile can show "Draft Saved By" when another user saved the draft
                            $answerData->draft_saved_by = '';
                            if (!empty($answerData->user_id)) {
                                $draftSaver = $this->Sitefunction->fetchDataSingleRow(
                                    'users',
                                    ['user_id' => $answerData->user_id],
                                    "CONCAT(firstname,' ',lastname) as draft_saved_by"
                                );
                                $answerData->draft_saved_by = ($draftSaver && !empty($draftSaver->draft_saved_by))
                                    ? trim($draftSaver->draft_saved_by)
                                    : '';
                            }
                            //end@mitesh@15062026

                            //@kiran@18092025#isrepeatquestion - Disable answer given ne other user for draft audit
                            $answerData->is_enable_draftanswer_edit = 1; //Allow to edit Enabled
                            if(!$is_clone_icon && $answerData->user_id != $decodedToken->user_id && $answerData->answer){
                                $answerData->is_enable_draftanswer_edit = 0;//Do not allow to edit Disabled
                            }
                            //end

                            //@kiran@25092025 - On clonning pass answers user_id as login user_id
                            if($is_clone_icon == 1) {
                                $answerData->user_id = $user_id;
                            }
                            //end

                            //@kiran@02042026#multiuserResponsiblitykiran
                            $answerData->selected_department = null;
                            if($question->is_department_wise_nc == 1 && $answerData->is_nc_marked == 1 && $answerData->workflow_userids && $answerData->workflow_type == 6){
                                $user_selected_wf = explode(',',$answerData->workflow_userids);
                                $this->db->select('department');
                                $this->db->where_in('user_id', $user_selected_wf);
                                $this->db->where('deleted_at', 0);
                                $this->db->limit(1);
                                $res = $this->db->get('users')->row();
                                if($res){
                                    $answerData->selected_department = $res->department ? $res->department : 'NA'; //NA if department not found
                                }
                            }
                            //end@kiran@
                            
                            $question->answer_object = $this->getAuditCloneData($answerData);

                            //@mitesh@23072024#FeatureApiAnsTypeExcludeSameOption - Save as draft api answers data
                            $apiAnswersData[$fvf_main_field_id][] = $question->answer_object->answer ?? ''; 
                        endif;
                    endif;
                    //End Clone //End@kiran@02082024#saveasdraftapikiran

                    $field_options = [];
                    $optnAnsType = ['Dropdown', 'Radio', 'Checkbox', 'Resource', 'Material', 'sku', 'User', 'Shift', 'Linked'];
                    if (in_array($fvf_main_field_type, $optnAnsType)):
                        $field_options = $this->getQuestionOptions($question);
                    endif;
                    if ($fvf_main_field_type == 'Linked'):
                        //if ($question->is_min_max_sku == 1 && $question->is_min_max_avg)://@kiran@30042025 - SKU range validation issue resolved
                        if ($formData->is_min_max_sku == 1 && $formData->is_min_max_avg):
                            $question->is_sku = '1';
                        endif;
                        if ($question->linked_question_id && $question->linked_range_type):
                            $linked_question_id = $question->linked_question_id;
                            $is_linkedQn = $this->Sitefunction->fetchData("form_via_form_main_fields", ["fvf_main_field_id" => $question->linked_question_id, "deleted_at" => '0000-00-00 00:00:00', "fvf_main_field_type" => 'sku'], "fvf_main_field_id")[0] ?? false;
                            if ($is_linkedQn):
                                $question->is_sku = '1';
                            endif;
                            $argLinkQ = array("linked_question_id" => $question->linked_question_id, "linked_range_type" => $question->linked_range_type);
                            $field_options = $this->getLinkedAnswerOptions($argLinkQ);

                            //@kiran@30082024 - SKU interlock not working NESA
                            $fieldNewData = [];
                            foreach ($field_options as $keyop => $fieldop):
                                $fieldop->sku_min_range = $fieldop->min ?? '0';
                                $fieldop->sku_max_range = $fieldop->max ?? '0';
                                if ($question->is_sku == 1 && $question->fvf_main_field_type == 'Linked'):
                                    $array_arg = array("question_sku" => $fieldop->option_id);
                                    $linked_sku_data = $this->getQuestionSKUList($array_arg);
                                    if ($linked_sku_data) {
                                        $fieldop->sku_max_range = $linked_sku_data[0]->max;
                                        $fieldop->sku_min_range = $linked_sku_data[0]->min;
                                    }
                                endif;
                                $fieldNewData[] = $fieldop;
                            endforeach;
                            $field_options = $fieldNewData;
                        //End@kiran

                        endif;
                    endif;
                    if ($fvf_main_field_type == "ExternalApi") {
                        $external_conf = $this->db->get_where('form_via_form_main_field_configurations', array('question_id' => $fvf_main_field_id, 'configuration_type' => 'api_view_type'))->row_array();
                        $question->external_api_view_type = $external_conf['parameter_value'] ?? '';
                    }
                    if ($fvf_main_field_type == "QrCode") {
                        $external_conf = $this->db->get_where('form_via_form_main_field_configurations', array('question_id' => $fvf_main_field_id, 'configuration_type' => 'is_view_info_button'))->row_array();
                        $question->is_view_info_button = $external_conf['parameter_value'] ?? '';
                    }
                    if ($fvf_main_field_type == 'sku' && $question->is_sku == 1):
                        //#skuType #vipin@27Mar2024
                        $fieldNewData = [];
                        foreach ($field_options as $keyop => $fieldop):
                            $fieldop->sku_max_range = $field_options[0]->sku_max_range;
                            $fieldop->sku_min_range = $field_options[0]->sku_min_range;
                            $fieldNewData[] = $fieldop;
                        endforeach;
                        $field_options = $fieldNewData;
                    //End
                    endif;
                    if (in_array($fvf_main_field_type, ['Radio', 'Dropdown'])):

                        $fieldNewData = [];
                        foreach ($field_options as $keyop => $fieldop):
                            if ($fieldop->fvf_main_field_option_image) {
                                $image_url_op = IMAGES_UPLOAD_DISPLAY_PATH . "form_via_form/option_image/" . $fieldop->fvf_main_field_option_image;
                                $fieldop->fvf_main_field_option_image = file_exists($image_url_op) ?  site_url() . $image_url_op : "";
                                if ($fieldop->fvf_main_field_option_image) {
                                    $question->is_option_image = 1;
                                }
                            }
                            $optionQuestionsAr = [];
                            if ($fvf_main_field_type == 'Dropdown'):
                                //Check Hide Question available query
                                // $this->db->select('opt_question_id');
                                // $this->db->where("question_id", $fvf_main_field_id);
                                // $this->db->where("option_id", $fieldop->fvf_main_field_option_id);
                                // $this->db->where("deleted_at","0000-00-00 00:00:00");
                                // $this->db->limit(1);
                                // $res = $this->db->get("form_via_form_main_fields_opt_questions");
                                // if($res->num_rows() > 0):
                                //     $fieldop->is_parent_question = 1;//Hide Question Available Based on this parameter hide question api being called on app end
                                // endif;

                                //@kiran@08082024 - Hide questions loading issue resolved and removed hide-question questions on questions list api
                                $this->db->select('1');
                                $this->db->where([
                                    'question_id' => $fvf_main_field_id,
                                    'option_id' => $fieldop->fvf_main_field_option_id,
                                    'deleted_at' => '0000-00-00 00:00:00'
                                ]);
                                $res = $this->db->get("form_via_form_main_fields_opt_questions")->num_rows() > 0;
                                if ($res):
                                    $fieldop->is_parent_question = 1; //Hide Question Available Based on this parameter hide question api being called on app end
                                endif;

                                //@kiran@12062025 - Process termination question level check termination node added or not
                                $is_terminationflow = $this->Sitefunction->fetchDataSingleRow("form_via_form_node_connector",array("nodeName"=>'non-conformity',"left_node_id"=>$question->fvf_main_form_id,"deleted_at"=>"0000-00-00 00:00:00"),"left_node_id");
                                if(!$is_terminationflow){
                                    $fieldop->is_process_termination = '0';
                                }
                                //end

                            endif;
                            $fieldop->option_questions = $optionQuestionsAr ?? [];
                            $fieldNewData[] = $fieldop;
                        endforeach;
                        $field_options = $fieldNewData;
                    endif;
                    if ($fvf_main_field_type == 'Api' && $question->api_url && $question->api_param_name):
                        $this->load->model('FormViaFormMainModel');
                        // @maulik@01042024 ## append user_id and token and site_url
                            $token = isset($decodedToken->Authorization) ? $decodedToken->Authorization : null;
                            $api_url = $question->api_url;
                            // Check if '?' is already in the URL
                            $separator = strpos($api_url, '?') !== false ? '&' : '?';
                            // Append user_id dynamically
                            $api_url .= $separator . 'user_id=' . $user_id;
                            // Append token dynamically
                            $api_url .= '&token=' . $token; 
                            $api_url .= '&url=' . site_url();
                            $api_url .= '&linked_mainaudit_id=' . (isset($auditData) && isset($auditData->linked_mainaudit_id) && $auditData->linked_mainaudit_id ? $auditData->linked_mainaudit_id : $linked_mainaudit_id); // @maulik@15042025 - ##linked_mainaudit_id
                            $api_url .= '&fvf_form_id=' . ($fvf_main_form_id); // @mitesh@18092025#PassAlarmIdInQuestionListAP
                            $api_url .= '&alarm_id=' . ($alarm_id); // @mitesh@10092025#PassAlarmIdInQuestionListAP
                            $api_url .= '&fvf_main_audit_id=' . $fvf_main_audit_id; // @maulik@15042025 - ##linked_mainaudit_id
                            $api_url .= '&pqcs_id=' . $pqcs_id; // @mitesh@30052026#PassPQCSIDINAPI
                            $api_url .= '&schedule_id=' . $schedule_id; // @mitesh@30052026#PassScheduleIDINAPI
                            $api_url .= '&audit_id=' . $audit_id; // @mitesh@30052026#PassScheduleIDINAPI
                            $apiArg = array("api_url" => $api_url, "api_param_name" => $question->api_param_name, "api_parameters" => $question->api_parameters, "company_id" => $decodedToken->company_id);
                        // end

                        log_message('error', 'api_url == : ' . $api_url);
                        // $apiArg = array("api_url" => $question->api_url, "api_param_name" => $question->api_param_name, "api_parameters" => $question->api_parameters, "company_id" => $decodedToken->company_id);
                        $apitype_data = $this->FormViaFormMainModel->getAnswerApiTypeQuestionDataApi($apiArg);
                        $field_options = $apitype_data;
                    endif;

                    //@kiran@23012026 - scan_to_api
                    if($fvf_main_field_type == 'scan_to_api' && $question->api_url):
                        $separator = strpos($question->api_url, '?') !== false ? '&' : '?';
                        $question->api_url .= $separator . 'linked_mainaudit_id=' . $linked_mainaudit_id;
                    endif;
                    //@endkiran@23012026

                    //Check Form Validation on submit based on defined fields //vipin#21Nov2023
                    if ($formData->is_validation_form == 1 && !empty($question->esg_answer_formula) && $question->is_hide_question != 1):
                        $question->is_validation = 1;
                        $esg_answer_formula = $question->esg_answer_formula;
                        $pttn = '@([()-/+\*])@';
                        $formula_split = preg_split($pttn, preg_replace('@\s@', '', $esg_answer_formula), -1, PREG_SPLIT_DELIM_CAPTURE);
                        foreach ($formula_split as $fsplit):
                            if (strpos($fsplit, "}") != true) continue;
                            $question->validation_fields[$fvf_main_field_id][] = preg_replace("@([{}])@", "", $fsplit);
                        endforeach;
                    endif;

                    //@kiran@07062024-Removed logic with confirmation with nishant sir
                    //RNC Hide based on last audit NC //NC label Rename //Plan min , max , value

                    $question->field_options = $field_options;

                    // @kiran@30042025 - 383562 - Min/Max values of a Bluetooth answer type to be auto fetched & displayed while auditing.
                    if ($skuData) {
                        // Handle Linked field type with SKU reference
                        if ($question->fvf_main_field_type == 'Linked' && $question->is_info_display_view == 1 && $question->is_sku_reference_field == 1) {
                            $question->fvf_main_field_info = 'Min Range: ' . $skuData->sku_min_range;
                            $question->fvf_main_field_info2 = 'Max Range: ' . $skuData->sku_max_range;
                            //@kiran@07052025
                            if (!empty($field_options) && $skuData->sku_min_range && $skuData->sku_max_range) {
                                $field_options = array_map(function($fieldop) use ($skuData) {
                                    $fieldop->sku_min_range = $skuData->sku_min_range ?? '0';
                                    $fieldop->sku_max_range = $skuData->sku_max_range ?? '0';
                                    return $fieldop;
                                }, $field_options);
                            }
                            //end@kiran
                        }

                        // Handle Bluetooth field type
                        if ($question->fvf_main_field_type == 'Bluetooth' && $question->is_info_display_view == 1) {
                            $question->fvf_main_field_info = 'Min Range: ' . $skuData->sku_min_range;
                            $question->fvf_main_field_info2 = 'Max Range: ' . $skuData->sku_max_range;
                            $question->number_min_range = $skuData->sku_min_range;
                            $question->number_max_range = $skuData->sku_max_range;
                        }

                        // Exclude non-SKU-reference Linked questions from validation
                        if ($question->fvf_main_field_type == 'Linked' && $question->is_sku_reference_field != 1) {
                            $question->is_sku = '0'; // Flag to skip validation for non-SKU-reference Linked questions
                        }
                    }
                    // @kiran@30042025
                    
                    //@kiran@01092025#isrepeatquestion - Set default value if not available
                    $question->repeat_question_label = $question->repeat_question_label ?? 'Repeat Question';
                    //@kiran@24092025#isrepeatquestion - Remove the "Add Observation" button on the question screen if the user arrives by clicking the "Add Observation" button from the detail screen
                    if($fvf_main_field_id_repeatqn){
                        $question->is_repeat_question = "0";
                    }

                    $question->is_future_time = $question->is_future_time; //@bhavesh@06022026#FutureTimeSelection

                    //@kiran@26032026 - FR - Dynamic Question Info. for Sec Forms - API
                    $question->dynamic_question_info = null;
                    if($question->is_info_display_view == 1 && $mainAuditData && $mainAuditData->dynamic_question_info){
                        $question->dynamic_question_info = $mainAuditData->dynamic_question_info;
                    }
                    //end@kiran@26032026
                    
                    $questionArray[] = $question;
                }
                $section->question_data = $questionArray;

                //@mitesh@23072024#FeatureApiAnsTypeExcludeSameOption - Save as draft api answers data
                if ($isDraftClone && $fvf_main_audit_id)
                {
                    $section->saved_api_answer_data = $apiAnswersData;
                }
                $section->is_repeat_label = $section->is_repeat_label ?? 'Repeat Questions(s)';

                //@kiran@16092025#isrepeatquestion- Repeat Question Button - To hide repeat section button
                if($fvf_main_field_id_repeatqn){
                    $section->is_repeat_section = "0";
                }
                //end

                //@kiran@14102025#checksheetofflineapi - 393112 - Complete Audit in Local Draft in Mobile App (Offline Mode)
                $auditStatus = $this->getSectionAuditStatus($section, $user_id, $fvf_main_audit_id, $enableSubSection);
                $section->section_audit_status = $auditStatus['section_audit_status'];
                $section->section_audit_status_new = $auditStatus['section_audit_status_new'];
                //end@kiran@14102025

                //@kiran@02082024#saveasdraftapikiran
                if ($isDraftClone):
                    $data[] = json_encode($section); //To overcome the issue of object that override the value of another object
                else:
                    $data[] = $section;
                endif;
                //End@kiran@02082024#saveasdraftapikiran
            }

            //@kiran@02082024#saveasdraftapikiran - To overcome the issue of object that override the value of another object
            if ($isDraftClone):
                foreach ($data as $dataKey => $dataVal) {
                    $data[$dataKey] = json_decode($dataVal);
                }
            endif;
            //End@kiran@02082024#saveasdraftapikiran

            if ($formData->form_logo):
                $formlogo_path = "uploads/form_via_form/form_logo/" . $formData->form_logo;
                $form_logo_url = file_exists($formlogo_path) ? site_url() . $formlogo_path : "";
            endif;

            //Need confirmation Code
            if ($fvf_qrcode_id) {
                $this->load->model("FormViaFormQRCodeModel");
                $qrdata = $this->FormViaFormQRCodeModel->getQRCodeResourceMaterialApi($fvf_qrcode_id);
                $form_resource = $qrdata && $qrdata->resource_name ? $qrdata->resource_name : "";
                $form_material = $qrdata && $qrdata->material_name ? $qrdata->material_name : "";
            }
            if ($fvf_areaqrcode_id) {
                $areaqrdata = $this->Sitefunction->fetchData("form_via_form_areaqrcodes", ["fvf_areaqrcode_id" => $fvf_areaqrcode_id], "qr_type,area_id")[0] ?? false;
                if ($areaqrdata->qr_type == "area" && $formData->is_fvf_main_area) {
                    $is_areaQR_scanned = 1;
                    $infra_data = $this->qrScannedInfraData($fvf_areaqrcode_id, $formData, $areaqrdata);
                }
                if ($areaqrdata->qr_type == "resource" && $formData->is_fvf_main_resource) {
                    $exp_resource = explode(',', $areaqrdata->area_id);
                    $this->db->select("location_id as resource_id,location_name as resource_name");
                    $this->db->where_in("location_id", $exp_resource);
                    $this->db->where('location_status', 1);
                    $this->db->where("deleted_at", '0000-00-00 00:00:00');
                    $res = $this->db->get("locations");
                    if ($res->num_rows() > 0):
                        $fvf_main_resources = $res->result();
                    endif;
                }
            }
            //End confirmation code

            //@kiran@09072024
            $infra_label = $this->Sitefunction->infraLabels(array("company_id" => $formData->company_id, "label_type" => "infra"));

            //@mitesh@06072026#sub_section - Override form flags so web/mobile render all sub-section questions flat (no section-wise navigation) when auditing a main section that has sub-sections
            $isSectionWiseAudit = $formData->is_section_wise_audit ?? '0';
            $isSectionShow = $formData->is_section_show ?? '0';
            if ($forceFlatSubSectionAudit || $isClosureForm) {
                $isSectionWiseAudit = '0';
                $isSectionShow = '0';
            }

            // @maulik@18072024 - show default text based on is_fvf_main_proxydate value in other_data
            $showConfirmationOnLastSectionSubmit = 0; //@mitesh@28052026#PreviewMandatoryFlag
            $confirmationMessage = "";//@mitesh@28052026#PreviewMandatoryFlag

            if($fvf_main_audit_id && empty($formData->is_informationform) && isset($formData->is_preview_mandatory) && $formData->is_preview_mandatory==1 && $formData->show_preview_button)
            {
                $totalSections = $this->Sitefunction->get_total_sections($fvf_main_form_id);
                $totalAuditedSections = $this->Sitefunction->get_total_audited_sections($fvf_main_audit_id);
                if($totalSections == $totalAuditedSections+1)
                {   
                    //@mitesh@05052026#PreviewMandatoryFlag
                    if($formData && isset($formData->is_preview_mandatory) && $formData->is_preview_mandatory==1)
                    {
                        $showConfirmationOnLastSectionSubmit = 1;
                        $confirmationMessage = "Please click on the 'Preview' button to view all section answers.";
                    }
                }
            }

            $other_data = (object) array(
                "fvf_main_form_id" => $fvf_main_form_id,
                "fvf_main_form_name" => $formData->fvf_main_form_name,
                "nc_types" => "",
                "form_logo_url" => $form_logo_url ?? "",

                "fvf_main_proxydate_question" => $formData->fvf_main_proxydate_question ? $formData->fvf_main_proxydate_question : ($formData->is_fvf_main_proxydate == 1 ? 'Select Month' : ($formData->is_fvf_main_proxydate == 2 ? "Select Date" : "")),
                "fvf_main_subresource_question" => $formData->fvf_main_subresource_question ?? "",
                "fvf_main_resource_question" => $formData->fvf_main_resource_question ?? "",
                "fvf_main_sku_question" => $formData->fvf_main_sku_question ?? "",

                "is_fvf_main_site" => $formData->is_fvf_main_site && (!$fvf_main_audit_id || $is_clone_icon) ? $formData->is_fvf_main_site : '0',
                "is_fvf_main_plant" => $formData->is_fvf_main_plant  && (!$fvf_main_audit_id || $is_clone_icon) ? $formData->is_fvf_main_plant : '0',
                "is_fvf_main_area" => $formData->is_fvf_main_area  && (!$fvf_main_audit_id || $is_clone_icon) ? $formData->is_fvf_main_area : '0',
                "is_fvf_main_line" => $formData->is_fvf_main_line  && (!$fvf_main_audit_id || $is_clone_icon) ? $formData->is_fvf_main_line : '0',
                "is_fvf_main_resource" => $formData->is_fvf_main_resource  && (!$fvf_main_audit_id || $is_clone_icon) ? $formData->is_fvf_main_resource : '0',
                "is_fvf_main_subresource" => $formData->is_fvf_main_subresource  && (!$fvf_main_audit_id || $is_clone_icon) ? $formData->is_fvf_main_subresource : '0',
                "is_fvf_main_sku" => $formData->is_fvf_main_sku  && (!$fvf_main_audit_id || $is_clone_icon) ? $formData->is_fvf_main_sku : '0',
                "is_fvf_main_proxydate" => $formData->is_fvf_main_proxydate  && (!$fvf_main_audit_id || $is_clone_icon) ? $formData->is_fvf_main_proxydate : '0',
                "is_min_max_avg" => $formData->is_min_max_avg  && (!$fvf_main_audit_id || $is_clone_icon) ? $formData->is_min_max_avg : '0',
                "is_min_max_sku" => $formData->is_min_max_sku  && (!$fvf_main_audit_id || $is_clone_icon) ? $formData->is_min_max_sku : '0',
                "min_max_sku_msg" => 'Entered weight is out of SKU defined limit.',
                "is_signature" => $formData->is_signature && (!$fvf_main_audit_id || $is_clone_icon) ? $formData->is_signature : '0',

                "is_section_wise_audit" => $isSectionWiseAudit, //@mitesh@06072026#sub_section - Uses override value when main section has sub-sections; //@mitesh@07072026#sub_sectionClosureForm - forced to 0 for closure forms
                "is_section_show" => $isSectionShow, //@mitesh@06072026#sub_section - Additive field for audit UI; forced to 0 with is_section_wise_audit when flat sub-section audit applies; //@mitesh@07072026#sub_sectionClosureForm - forced to 0 for closure forms
                "is_closure_form" => $formData->is_closure_form ?? '0', //@mitesh@07072026#sub_sectionClosureForm - Additive flag so mobile can render closure flat audit with sub-section parent labels
                "is_hide_submit_btn" => $formData->is_hide_submit_btn ?? '0',
                "is_defaultans_accept" => $formData->is_defaultans_accept ?? '0',
                "is_hira_checksheet" => $formData->is_hira_checksheet ?? '0',
                "is_section_shift_audit" => $formData->is_section_shift_audit ?? '0',
                "is_secondary" => $formData->is_secondary ?? '0',
                "is_watermark" => $formData->is_watermark ?? '0',
                "is_watermark_datetime" => $formData->is_watermark_datetime ?? '0', //@Nilesh@01062026#DateTimeWatermark
                "is_watermark_location" => $formData->is_watermark_location ?? '0', //@Nilesh@01062026#LocationWatermark
                "is_validation_form" => $formData->is_validation_form ?? '0',
                "is_total_score" => $formData->is_total_score ?? '0',

                //Need confirmation
                "form_material" => $form_material ?? "",
                "form_resource" => $form_resource ?? "",
                "form_unique_number" => $form_unique_number ?? "",
                "is_areaQR_scanned" => $is_areaQR_scanned ?? 0,
                "audit_data" => $auditData, //Clone audit data
                "infra_data" => $infra_data ?? (object)[],
                "infra_label" => $infra_label,

                "fvf_main_resources" => $fvf_main_resources ? $fvf_main_resources : [],
                "fvf_main_subresources" => [],
                "drilldown_enabled_answer_types" => [ //@mitesh@20052025#DrillDownSelectedValuesJsonDynamic
                    "DrillDown",
                    "Api",
                    "Number",
                    "Date",
                    "DateTime",
                    "Dropdown"
                ],
                "is_api_validation"=>$formData->is_api_validation, //@mitesh@17062025#RemoveAddNewRowButtonInCaseOfIsAPIValidation=1
                'show_preview_button' => $formData->show_preview_button,//@mitesh@08052026#AuditScreenSettings
                'show_save_as_draft_button' => $formData->show_save_as_draft_button,//@mitesh@08052026#AuditScreenSettings
                'show_clear_button' => $formData->show_clear_button,//@mitesh@08052026#AuditScreenSettings
                'show_cancel_button' => $formData->show_cancel_button,//@mitesh@08052026#AuditScreenSettings
                'is_audit_question_flag_count' => $formData->is_audit_question_flag_count ?? 0, //@Nilesh@29052026##added to show RNC & NA count
                'submit_button_label' => !empty($formData->submit_button_label)?$formData->submit_button_label:'Submit',//@mitesh@08052026#AuditScreenSettings
                'save_as_draft_button_label' => !empty($formData->save_as_draft_button_label)?trim($formData->save_as_draft_button_label):'Save as draft',//@mitesh@08052026#AuditScreenSettings
                'is_preview_mandatory' => isset($formData->is_preview_mandatory) ? $formData->is_preview_mandatory : 0,
                'show_confirmation_on_last_section_submit' => $showConfirmationOnLastSectionSubmit,//@mitesh@28052026#PreviewMandatoryFlag
                'confirmation_message' => $confirmationMessage,//@mitesh@28052026#PreviewMandatoryFlag
                'edit_option_disable' => isset($formData->edit_option_disable) ? (int)$formData->edit_option_disable : 0 //@mitesh@31072026#AuditEditQuestionLevelLock - form-level flag for audit-edit question lock
            );

            //@kiran@02082024#saveasdraftapikiran - Show draft alert if draft already exists for this form
            $other_data->is_draft_alert = 0;
            $other_data->is_draft_message = '';
            if (!$is_draft_audit && !$fvf_main_audit_id && !$is_open_url):
                $this->db->select('a.fvf_main_audit_id');
                $this->db->from('form_via_form_main_audits a');
                $this->db->join('form_via_form_main_audit_answers ans', 'a.fvf_main_audit_id = ans.fvf_main_audit_id');
                $this->db->where([
                    'a.fvf_main_form_id' => $fvf_main_form_id,
                    'ans.fvf_main_form_id' => $fvf_main_form_id,
                    'a.user_id' => $user_id,
                    'a.is_draft_save' => 1,
                    'ans.is_draft_answer' => 1,
                    'a.deleted_at' => '0000-00-00 00:00:00',
                    'ans.deleted_at' => '0000-00-00 00:00:00'
                ]);
                $this->db->limit(1);
                $queryCheck = $this->db->get();
                if ($queryCheck->num_rows() > 0 && !$linked_mainaudit_id): //@mitesh@07052026#SaveAsDraftInSecondaryForm - In case of secondary form, No need to show alert of draft
                    $other_data->is_draft_alert = 1;
                    $other_data->is_draft_message = "Draft exist for the same checksheet, Do you want to continue with fresh audit?";
                endif;
            endif;
            //End@kiran@02082024#saveasdraftapikiran

            $data_return = array("other_data" => $other_data, "section_data" => $data);

            $response = [
                'status' => 'success',
                'message' => 'Question listed successfully',
                'Root' => $data_return
            ];
            $this->response($response, 200);
        } catch (Exception $e) {
            $response = [
                'status' => 'error',
                'message' => $e->getMessage()
            ];
            $this->response($response, 400);
        }
    }
    function getSections($arg)
    {
        //@kiran@02082024#saveasdraftapikiran - To display audited section & repeat section data in draft (isDraftClone = 1) as Draft OR Clone screen
        //@mitesh@06072026#sub_section - Skip draft-answers join when parent_section_id set; must load all child sub-sections (questions live on child ids, main section id has no answers)
        if ($arg->isDraftClone && empty($arg->parent_section_id)):
            $this->db->select('fvfms.*,ans.fvf_main_audit_id,ans.section_repeat_id');
            $this->db->from('form_via_form_main_audit_answers ans');
            $this->db->join('form_via_form_main_sections fvfms', 'fvfms.fvf_section_id = ans.fvf_section_id');
            $this->db->where([
                'ans.fvf_main_audit_id' => $arg->audit_id,
                'fvfms.fvf_main_form_id' => $arg->form_id,
                'ans.deleted_at' => '0000-00-00 00:00:00',
                'fvfms.deleted_at' => '0000-00-00 00:00:00',
                'fvfms.is_hide_section' => 0,
            ]);
            //@mitesh@10082026#ExcludeDeletedSectionTree - Draft/clone section list: hide orphan sub-sections under deleted parents
            $this->applyExcludeOrphanSubSectionsFilter('fvfms');
            if ($arg->section_id) :
                $this->db->where("ans.fvf_section_id", $arg->section_id);
            endif;
            $this->db->group_by('fvfms.fvf_section_id');
            //@kiran@07102025 - Bug - While Submission, showing double/repeated sections Dabur dfos.co
            //$this->db->group_by('ans.section_repeat_id');
            $this->db->group_by('IFNULL(ans.section_repeat_id, 0)');
            //end@kiran
            //$this->db->order_by('fvfms.order_sequence', 'asc');
            $this->db->order_by("CASE WHEN (fvfms.order_sequence = 0 OR fvfms.order_sequence IS NULL) THEN fvfms.fvf_section_id ELSE fvfms.order_sequence END", "ASC"); //@kiran@13052025-Bug - Hero - While cloning check sheet, sequence of sections is getting changed
            $res = $this->db->get();
            if ($res->num_rows() > 0):
                return $res->result();
            endif; //ELSE run below query to get data from sections table only
        endif;
        $this->db
            ->select('fvfms.*')
            ->from('form_via_form_main_sections fvfms')
            ->join('form_via_form_main_fields fvfmf', 'fvfms.fvf_section_id = fvfmf.fvf_section_id', 'inner')
            ->where('fvfms.fvf_main_form_id', $arg->form_id)
            ->where('fvfmf.deleted_at', '0000-00-00 00:00:00')
            ->where('(fvfmf.is_hide_question = 0 OR fvfmf.is_hide_question IS NULL)')
            ->where('fvfms.deleted_at', '0000-00-00 00:00:00')
            ->where('fvfms.is_hide_section', 0)
            //->order_by('fvfms.order_sequence', 'asc');
            ->order_by("CASE WHEN (fvfms.order_sequence = 0 OR fvfms.order_sequence IS NULL) THEN fvfms.fvf_section_id ELSE fvfms.order_sequence END", "ASC"); //@kiran@13052025-Bug - Hero - While cloning check sheet, sequence of sections is getting changed
        //@mitesh@10082026#ExcludeDeletedSectionTree - Hide orphan sub-sections under deleted parents
        $this->applyExcludeOrphanSubSectionsFilter('fvfms');
        //@mitesh@06072026#sub_section - parent_section_id: all sub-sections under main section; section_id: single section (unchanged behaviour)
        if (!empty($arg->parent_section_id)) {
            $this->db->where('fvfms.parent_section_id', (int) $arg->parent_section_id);
        } elseif ($arg->section_id) {
            $this->db->where("fvfms.fvf_section_id", $arg->section_id);
        }
        $this->db->group_by('fvfms.fvf_section_id');
        $res = $this->db->get();
        if ($res->num_rows() == 0) return array();
        return $res->result();
    }
    function getFormData($form_id)
    {
        $this->db->select("*");
        $this->db->from('form_via_form_main_forms');
        $this->db->where("fvf_main_form_id", $form_id);
        //$this->db->where("deleted_at","0000-00-00 00:00:00");//@kiran@05072024 - Commented because information form creating issue
        $this->db->limit(1);
        $res = $this->db->get();
        if ($res->num_rows() == 0) return false;
        return $res->row();
    }
    function getQuestions($arg)
    {
        $this->db
            ->select('*,IFNULL(fvf_main_field_image,"") as fvf_main_field_image,IFNULL(fvf_main_field_video,"") as fvf_main_field_video,IFNULL(fvf_main_field_pdf,"") as fvf_main_field_pdf,IFNULL(fvf_main_field_workflow_targetdate,"") as fvf_main_field_workflow_targetdate')
            ->from('form_via_form_main_fields')
            ->where('fvf_main_form_id', $arg->form_id)
            ->where('deleted_at', '0000-00-00 00:00:00')
            ->where('(is_hide_question = 0 OR is_hide_question IS NULL)') // use FALSE for exact match
            ->where('deleted_at', '0000-00-00 00:00:00')
            //->order_by('order_sequence', 'asc');
            ->order_by("CASE WHEN (order_sequence = 0 OR order_sequence IS NULL) THEN fvf_main_field_id ELSE order_sequence END", "ASC"); //@kiran@13052025-Bug - Hero - While cloning check sheet, sequence of sections is getting changed
        //@mitesh@06072026#sub_section - When auditing main section with sub-sections, load questions from all child fvf_section_id rows (questions live on sub-section ids after move)
        //@mitesh@10082026#ExcludeDeletedSectionTree - Only questions on active sections (and active parent when sub-section)
        $formIdForSectionGate = (int) $arg->form_id;
        $this->db->where(
            'fvf_section_id IN (
                SELECT s.fvf_section_id
                FROM form_via_form_main_sections s
                WHERE s.fvf_main_form_id = ' . $formIdForSectionGate . "
                AND s.deleted_at = '0000-00-00 00:00:00'
                AND (
                    s.parent_section_id IS NULL
                    OR s.parent_section_id = 0
                    OR EXISTS (
                        SELECT 1
                        FROM form_via_form_main_sections p
                        WHERE p.fvf_section_id = s.parent_section_id
                        AND p.fvf_main_form_id = " . $formIdForSectionGate . "
                        AND p.deleted_at = '0000-00-00 00:00:00'
                    )
                )
            )",
            null,
            false
        );
        if (!empty($arg->parent_section_id)) {
            $this->db->where(
                'fvf_section_id IN (SELECT fvf_section_id FROM form_via_form_main_sections WHERE parent_section_id = ' . (int) $arg->parent_section_id . ' AND fvf_main_form_id = ' . (int) $arg->form_id . " AND deleted_at = '0000-00-00 00:00:00')",
                null,
                false
            );
        } elseif ($arg->section_id) {
            $this->db->where("fvf_section_id", $arg->section_id);
        } elseif (!isset($arg->enable_sub_section) || (int) $arg->enable_sub_section === 1) {
            //@mitesh@10082026#HideMainSectionQuestionsWhenHasSubs - Whole-form load: exclude questions still on a main section that has active sub-sections; main-only sections keep their questions unchanged
            //@mitesh@29092026#sub_sectionFlag - Skip this hide when Enable Sub Section is off so each section keeps its own questions
            $formId = (int) $arg->form_id;
            $this->db->where(
                'fvf_section_id NOT IN (
                    SELECT s.fvf_section_id
                    FROM form_via_form_main_sections s
                    WHERE s.fvf_main_form_id = ' . $formId . "
                    AND s.deleted_at = '0000-00-00 00:00:00'
                    AND (s.parent_section_id IS NULL OR s.parent_section_id = 0)
                    AND EXISTS (
                        SELECT 1
                        FROM form_via_form_main_sections ss
                        WHERE ss.parent_section_id = s.fvf_section_id
                        AND ss.fvf_main_form_id = " . $formId . "
                        AND ss.deleted_at = '0000-00-00 00:00:00'
                    )
                )",
                null,
                false
            );
        }
        //@kiran@02092025#isrepeatquestion - Filter question for repeat question section
        if ($arg->fvf_main_field_id) {
            $this->db->where("fvf_main_field_id", $arg->fvf_main_field_id);
        }
        //end@kiran@02092025
        $res = $this->db->get();
        if ($res->num_rows() == 0) return array();
        return $res->result();
    }
    //@kiran@08092025#isrepeatquestion - If repeat question button then get question with repeated else normal question fetch
    function getQuestionsWithRepeated($arg){
        $this->db
            ->select('ans.fvf_main_ans_id,qn.*,IFNULL(qn.fvf_main_field_image,"") as fvf_main_field_image,IFNULL(qn.fvf_main_field_video,"") as fvf_main_field_video,IFNULL(qn.fvf_main_field_pdf,"") as fvf_main_field_pdf,IFNULL(qn.fvf_main_field_workflow_targetdate,"") as fvf_main_field_workflow_targetdate')
            ->from('form_via_form_main_audit_answers ans')
            ->join('form_via_form_main_fields qn', 'ans.fvf_main_field_id = qn.fvf_main_field_id', 'inner')
            ->where('qn.fvf_main_form_id', $arg->form_id)
            ->where('qn.deleted_at', '0000-00-00 00:00:00')
            ->where('(qn.is_hide_question = 0 OR qn.is_hide_question IS NULL)')
            ->where('ans.deleted_at', '0000-00-00 00:00:00')
            ->order_by("CASE WHEN (qn.order_sequence = 0 OR qn.order_sequence IS NULL) THEN qn.fvf_main_field_id ELSE qn.order_sequence END", "ASC");
        $this->db->where("qn.fvf_section_id", $arg->section_id);
        $this->db->where("ans.section_repeat_id", $arg->section_repeat_id);
        $this->db->where("ans.fvf_main_audit_id", $arg->audit_id);
        $res = $this->db->get();
        if ($res->num_rows() == 0) return array();
        return $res->result();
    }
    //end@kiran@08092025

    //@kiran@28102026#auditQnHide - Question ids hidden for this main form audit when the form switch is on
    private function dynamicHiddenFieldIds($formData, $linkedMainAuditId, $auditData)
    {
        if (!$this->dynamicQuestionHideEnabled($formData)) {
            return [];
        }
        $mainAuditId = $this->dynamicHideMainAuditId($linkedMainAuditId, $auditData);
        if ($mainAuditId < 1) {
            return [];
        }
        $rows = $this->db->select('target_question_id')
            ->from('form_via_form_audit_hide_questions')
            ->where('linked_mainaudit_id', $mainAuditId)
            ->where('target_form_id', (int) $formData->fvf_main_form_id)
            ->where('deleted_at IS NULL', null, false)
            ->get()
            ->result();
        $hidden = [];
        foreach ($rows as $row) {
            $hidden[(int) $row->target_question_id] = true;
        }
        return $hidden;
    }

    //@kiran@28102026#auditQnHide - Hide applies only when this form's switch is on
    private function dynamicQuestionHideEnabled($formData)
    {
        return isset($formData->enable_dynamic_question_hide) && (int) $formData->enable_dynamic_question_hide === 1;
    }

    //@kiran@28102026#auditQnHide - Main form audit id from the request, or from the open audit when the request omitted it
    private function dynamicHideMainAuditId($linkedMainAuditId, $auditData)
    {
        $mainAuditId = (int) $linkedMainAuditId;
        if ($mainAuditId < 1 && $auditData && !empty($auditData->linked_mainaudit_id)) {
            $mainAuditId = (int) $auditData->linked_mainaudit_id;
        }
        return $mainAuditId;
    }

    //@kiran@28102026#auditQnHide - Keep questions that are not hidden for this main form audit
    private function questionsWithoutDynamicHide($questions, $hiddenFieldIds)
    {
        if (!$questions || !$hiddenFieldIds) {
            return $questions;
        }
        $visible = [];
        foreach ($questions as $question) {
            if (isset($hiddenFieldIds[(int) $question->fvf_main_field_id])) {
                continue;
            }
            $visible[] = $question;
        }
        return $visible;
    }

    function getQuestionOptions($questionData)
    {
        $question_id = $questionData->fvf_main_field_id;
        $answer_type = $questionData->fvf_main_field_type;

        $this->db->select('0 as is_parent_question');
        if (in_array($answer_type, ['Dropdown', 'Radio', 'Checkbox'])) {
            $this->db->select("fvf_main_field_option_id,fvf_main_field_type,fvf_main_field_option_name,IFNULL(fvf_main_field_option_value,0) as fvf_main_field_option_value,fvfmain_optionworkflow_users,IFNULL(is_notok_flag,0) as is_notok_flag,IFNULL(fvf_main_field_option_image,'') as fvf_main_field_option_image,is_option_remark_required,IFNULL(is_option_attachment_required,0) as is_option_attachment_required,enable_color_code_flag,is_color_flag,ifnull(is_process_termination,0) as is_process_termination"); //@mitesh@11082026#AttachmentAtOptionLevel - expose option attachment required flag to mobile/web audit option payload
            $this->db->where("fvf_main_field_id", $question_id);
            $this->db->where("deleted_at", '0000-00-00 00:00:00');//@kiran@02052025
            $res = $this->db->get("form_via_form_main_field_options");
        }
        if ($answer_type == 'Material') {
            $this->db->select("materialsubsku_id as fvf_main_field_option_id,material_sub_sku as fvf_main_field_option_name,'Material' as fvf_main_field_type");
            $this->db->where_in("materialsubsku_id", explode(',', $questionData->question_material));
            $this->db->where("deleted_at", '0000-00-00 00:00:00');
            $res = $this->db->get("material_subSku");
        }
        if ($answer_type == 'Resource') {
            $this->db->select("location_id as fvf_main_field_option_id,location_name as fvf_main_field_option_name,'Resource' as fvf_main_field_type");
            $this->db->where_in("location_id", explode(',', $questionData->question_resources));
            $this->db->where('location_status', 1);
            $this->db->where("deleted_at", '0000-00-00 00:00:00');
            $res = $this->db->get("locations");
        }
        if ($answer_type == 'sku') {
            $this->db->select("materialtype_id as fvf_main_field_option_id,material_type as fvf_main_field_option_name,'sku' as fvf_main_field_type,COALESCE(NULLIF(min_weight, ''), 0) as sku_min_range,COALESCE(NULLIF(max_weight, ''), 0) as sku_max_range");
            $this->db->where_in("materialtype_id", explode(',', $questionData->question_sku));
            $this->db->where("deleted_at", '0000-00-00 00:00:00');
            $res = $this->db->get("material_types");
        }
        if ($answer_type == 'User') {
            $this->db->select("user_id as fvf_main_field_option_id,CONCAT(firstname,' ',lastname) as fvf_main_field_option_name,'User' as fvf_main_field_type");
            $this->db->where_in("user_id", explode(',', $questionData->question_user));
            $this->db->where("deleted_at", '0000-00-00 00:00:00');
            $res = $this->db->get("users");
        }
        if ($answer_type == 'Shift') {
            $this->db->select("shift_id as fvf_main_field_option_id,shift_name as fvf_main_field_option_name,'Shift' as fvf_main_field_type");
            $this->db->where(array('deleted_at' => '0000-00-00 00:00:00', 'module_id' => $questionData->module_id));
            $res = $this->db->get("tbl_shift");
        }
        if (!$res):
            return [];
        endif;
        if ($res->num_rows() == 0) return array();
        return $res->result();
    }
    function getLinkedAnswerOptions($arg)
    {
        if (!$arg['linked_question_id']) {
            return array();
        }
        $filtecheck = "";
        if ($arg['linked_range_type'] == "today") {
            $filtecheck = ' AND ( DATE(created_at) = DATE(NOW()) )';
        }
        if ($arg['linked_range_type'] == "week") {
            $filtecheck = ' AND (DATE(created_at) <= DATE(NOW()) + INTERVAL 1 WEEK)';
        }
        if ($arg['linked_range_type'] == "month") {
            $filtecheck = ' AND (DATE(created_at) <= DATE(NOW()) + INTERVAL 1 MONTH)';
        }
        // added by Vipin for latest answer #30062023
        if ($arg['linked_range_type'] == "latest") {
            $filtelatest = ' ORDER BY fvf_main_ans_id DESC LIMIT 1';
        }
        $query = $this->db->query("SELECT * FROM (SELECT fvf_main_ans_id as fvf_main_field_option_id,fvf_main_field_option_id as option_id,GROUP_CONCAT(DISTINCT(answer) SEPARATOR '-') as fvf_main_field_option_name FROM form_via_form_main_audit_answers WHERE (answer !='') " . $filtecheck . " AND fvf_main_field_id IN (" . $arg['linked_question_id'] . ") AND deleted_at = '0000-00-00 00:00:00' GROUP BY fvf_main_audit_id " . $filtelatest . ") as x GROUP BY fvf_main_field_option_name");
        return $query->result();
    }
    function qrScannedInfraData($fvf_areaqrcode_id, $other_data, $areaqrdata)
    {

        $area_list = array();

        if ($areaqrdata) {
            $areas = $this->db->query("SELECT department_id,department_name,plant_id FROM departments WHERE department_id = '" . $areaqrdata->area_id . "'");
            $area_list = $areas->num_rows() > 0 ? $areas->result() : array();
        }

        $plant_list = array();
        if ($other_data->is_fvf_main_plant && $area_list) {
            $plants = $this->db->query("SELECT plant_id,plant_name,site_id FROM plants WHERE plant_id = '" . $area_list[0]->plant_id . "'");
            $plant_list = $plants->num_rows() > 0 ? $plants->result() : array();
        }

        $site_list = array();
        if ($other_data->is_fvf_main_site && $plant_list) {
            $sites = $this->db->query("SELECT site_id,site_name FROM sites WHERE site_id = '" . $plant_list[0]->site_id . "'");
            $site_list = $sites->num_rows() > 0 ? $sites->result() : array();
        }

        return array("site_list" => $site_list, "plant_list" => $plant_list, "area_list" => $area_list);
    }
    function getAuditCloneData($answerData)
    {
        $answerData->is_na = $answerData->is_na ? "1" : "0";

        //@mitesh@24022026#NotAuditedButton
        $answerData->is_not_audited = $answerData->is_not_audited ? "1" : "0";
        
        // $answerData->answer_attachment_url = "";
        // if ($answerData->fvf_main_field_type == "Attachment") {
        //     $answerData->answer_attachment_url = $answerData->answer ?  site_url() . MAIN_UPLOAD_PATH . "uploads/form_via_form/answertype_attachment/" . $answerData->answer : "";
        // }

        //@kiran@19022025#attachmentmultiselect - Attachment Type Multiselection
        $answerData->answer_attachment_url = "";
        if ($answerData->fvf_main_field_type == "Attachment" && $answerData->answer) {
            $attach_ex = explode(',', $answerData->answer);
            $attach_multi = array();
            foreach ($attach_ex as $attach_img) :
                $attach_path = IMAGES_UPLOAD_DISPLAY_PATH."form_via_form/answertype_attachment/".$attach_img;
                $attach_url = file_exists($attach_path) ? site_url() . $attach_path : '';
                if ($attach_url) :
                    $attach_multi[] = $attach_url;
                endif;
            endforeach;
            $answerData->answer_attachment_url = implode(',', $attach_multi);
        }
        //End@kiran

        $answerData->answer_attachment_fileurl = "";
        if ($answerData->answer_attachment) :
            $answerData->answer_attachment_fileurl = $this->ImageUpload->getAnswerImageUrl($answerData->answer_attachment, $answerData->created_at);
        endif;

        // @Nilesh@30062026#Add Voice Recording in Draft
        $answerData->voice_recording_file_url = "";
        if ($answerData->voice_recording_file) :
            $answerData->voice_recording_file_url = $this->ImageUpload->getAnswerImageUrl($answerData->voice_recording_file, $answerData->created_at);
        endif;
        // End @Nilesh@30062026#Add Voice Recording in Draft
        
        $answerData->answer_multiple_image_url = "";
        if ($answerData->fvf_main_field_type == "MultipleImage" && $answerData->answer) {
            $answer_ex = explode(',', $answerData->answer);
            $answer_multi = array();
            foreach ($answer_ex as $multi_img):
                $image_url_multi = $this->ImageUpload->getAnswerImageUrl($multi_img, $answerData->created_at);
                if ($image_url_multi):
                    $answer_multi[] = $image_url_multi;
                endif;
            endforeach;
            $answerData->answer_multiple_image_url = implode(',', $answer_multi);
        }

        $answerData->answer_image_url = "";
        if ($answerData->answer_image):
            $answer_image_ex = explode(',', $answerData->answer_image);
            $answer_multi = array();
            foreach ($answer_image_ex as $multi_img):
                $image_url_multi = $this->ImageUpload->getAnswerImageUrl($multi_img, $answerData->created_at);
                if ($image_url_multi):
                    $answer_multi[] = $image_url_multi;
                endif;
            endforeach;
            $answerData->answer_image_url = implode(',', $answer_multi);
        endif;

        //@kiran@22-08-2023 New action-node workflow
        $workflow_data = null;
        if ($answerData->workflow_type && $answerData->workflow_type != 6): //@kiran@01042026#multiuserResponsiblitykiran
            $workflow_data = (object)array(
                "workflow_type" => (int)$answerData->workflow_type,
                "workflow_ncform_id" => $answerData->workflow_ncform_id,
                "workflow_userids" => $answerData->workflow_userids,
                "workflow_target_date" => "", //TargetDate issue workflow
                "workflow_user_names" => "",
                "is_user_dropdown" => 0,
                "workflow_user_array" => []
            );
            if ($workflow_data->workflow_type == 3):
                $workflow_data->workflow_user_array = $this->User->getUserdataFromIds($workflow_data->workflow_userids) ?? [];
                $workflow_data->is_user_dropdown = 1;
            elseif ($workflow_data->workflow_type == 2 &&  $answerData->fvf_main_field_workflow_targetdate !== ''):
                $workflow_data->workflow_target_date = date('Y-m-d', strtotime('+ ' . $answerData->fvf_main_field_workflow_targetdate . " days")); //TargetDate issue workflow
            elseif ($workflow_data->workflow_type == 5 && $workflow_data->workflow_userids):
                $answerflowData = $this->Sitefunction->fetchData("form_via_form_action_node_conditions", array("question_id" => $answerData->fvf_main_field_id, "answer_value" => $answerData->answer), "id,user_ids,target_date_days,is_user_dropdown,nc_form_id")[0] ?? false;
                if ($answerflowData->target_date_days !== '' && $answerflowData->target_date_days !== null):
                    $workflow_data->workflow_target_date = date('Y-m-d', strtotime('+ ' . $answerflowData->target_date_days . " days")); //TargetDate issue workflow
                endif;
                if ($answerflowData->is_user_dropdown == 1):
                    $workflow_data->workflow_user_array = $this->User->getUserdataFromIds($workflow_data->workflow_userids) ?? [];
                    $workflow_data->is_user_dropdown = 1;
                else:
                    $workflow_data->workflow_user_names = $this->User->getUsernamesFromIds($answerData->workflow_userids);
                endif;
            else:
                $workflow_data->workflow_user_names = $this->User->getUsernamesFromIds($answerData->workflow_userids);
            endif;
        endif;
        $answerData->workflow_data = $workflow_data;

        return $answerData;
    }

    //@kiran@02082024#saveasdraftapikiran - Section list v3 new api
    public function sectionListApi_get()
    {
        try {

            $user_id = trim($this->input->get("user_id"));
            $fvf_main_form_id = trim($this->input->get("fvf_main_form_id"));
            $fvf_main_audit_id = trim($this->input->get("fvf_main_audit_id"));
            //@mitesh@06072026#sub_section - Optional GET param: when set, return sub-sections under this parent; when omitted, return main sections only
            $parent_section_id = trim($this->input->get("parent_section_id"));

            $param_req = ['fvf_main_form_id', 'user_id'];
            $param_error = $this->authorizationcheck->checkRequiredParameters($param_req, 'get');
            if ($param_error):
                $this->response($param_error, 403);
            endif;

            $decodedToken = $this->authorizationcheck->checkAuthorization();
            if (!$decodedToken) :
                $response = [
                    'status' => 'invalid',
                    'message' => SESSION_EXPIRE_MSG
                ];
                $this->response($response, 403);
            endif;

            //@kiran@10042025#sectionAnswerReferenceRequired
            $formData = $this->getFormData($fvf_main_form_id);
            if (!$formData):
                $response = [
                    'status' => 'error',
                    'message' => 'Form data not found'
                ];
                $this->response($response, 404);
            endif;

            //@mitesh@29092026#sub_sectionFlag - Section list nesting follows Enable Sub Section; flag off lists every section that has its own questions
            $enableSubSection = ((int) ($formData->enable_sub_section ?? 0) === 1);

            //@mitesh@06072026#sub_section - Forward parent_section_id to getApiSections for main vs sub-section list filtering
            $arg = array(
                'fvf_main_form_id' => $fvf_main_form_id,
                "enable_conditional_sections" => $formData->enable_conditional_sections,
                "fvf_main_audit_id" => $fvf_main_audit_id,
                "parent_section_id" => $parent_section_id ? (string) $parent_section_id : "",
                "enable_sub_section" => $enableSubSection ? 1 : 0,
            );
            $sections = $this->getApiSections($arg);

            if (empty($sections)):
                $response = [
                    'status' => 'error',
                    'message' => 'No record found'
                ];
                $this->response($response, 404);
            endif;

            $data = [];
            //@kiran@03062026#sectionwisescoredetail - Load scoring model only when flag is enabled
            $showSectionwiseScoreDetail = !empty($formData->is_sectionwise_score_detail) && $fvf_main_audit_id;
            if ($showSectionwiseScoreDetail) {
                $this->load->model('v3/Form_audit_model');
            }
            //end@kiran
            foreach ($sections as $section):
                if ($section->section_image) {
                    if ($formData){
                        $section_image_url = IMAGES_UPLOAD_DISPLAY_PATH .'form_via_form/section_images/'. $formData->module_id."/".$fvf_main_form_id."/".$section->fvf_section_id.'/'.$section->section_image;
                        $section->section_image = file_exists($section_image_url) ?  site_url() . $section_image_url : "";
                    }
                }

                // @Nilesh@15052026 - Check N/A status for section based on questions in section
                $section->is_na_all_question = $this->checkSectionQuestionsNAStatus($section->fvf_section_id,$fvf_main_form_id);
                // end@Nilesh@15052026


                if($formData) //@mitesh@24042026#SecondaryFormRepeatSection-ForAuditedSection
                {
                    $section->linked_main_form = $formData->linked_main_form;
                }
                $section->is_repeat_label = $section->is_repeat_label ?? 'Repeat Questions(s)';
                $section->fvf_main_audit_id = $fvf_main_audit_id ? $fvf_main_audit_id : '';
                $section->section_audit_status = "Pending";

                //@mitesh@06072026#sub_section - Detect before audit status; main sections with sub-sections use rollup logic inside getSectionAuditStatus
                //@mitesh@29092026#sub_sectionFlag - Rollup only while Enable Sub Section is on
                $mainSectionHasSubSections = $enableSubSection && empty($section->is_sub_section) && !empty($section->has_sub_section_count) && (int) $section->has_sub_section_count > 0;

                //@kiran@14102025#checksheetofflineapi - 393112 - Complete Audit in Local Draft in Mobile App (Offline Mode)
                $auditStatus = $this->getSectionAuditStatus($section, $user_id, $fvf_main_audit_id, $enableSubSection);
                $section->section_audit_status = $auditStatus['section_audit_status'];
                $section->section_audit_status_new = $auditStatus['section_audit_status_new'];
                //end@kiran@14102025
                
                /*$section->section_audit_status_new = 1;
                $fvf_section_users_ex = $section->fvf_section_users ? explode(',', $section->fvf_section_users) : array();
                if ($fvf_section_users_ex && !in_array($user_id, $fvf_section_users_ex)):
                    $section->section_audit_status_new = 3;
                    $section->section_audit_status = "Disabled";
                endif;*///code commented @kiran@14102025 -

                //@mitesh@06072026#sub_section - Skip per-main-section-id answer check when sub-sections exist; status already rolled up from child section answers
                if ($fvf_main_audit_id && !$mainSectionHasSubSections):

                    //Check is section is completed for audit
                    // $this->db->select('fvf_main_ans_id')
                    //     ->from('form_via_form_main_audit_answers')
                    //     ->where('fvf_main_audit_id', $fvf_main_audit_id)
                    //     ->where('fvf_section_id', $section->fvf_section_id)
                    //     ->where('is_draft_answer', 0)
                    //     ->where('deleted_at', '0000-00-00 00:00:00')
                    //     ->limit(1);
                    //@kiran@02052025 - 378256 - Insert "Hide Question Field" row during form auditing and set the default answer to N/A
                    
                    //@mitesh@24042026#SecondaryFormRepeatSection-ForAuditedSection - Added fa.section_repeat_id,fa.linked_mainaudit_id in select query
                    $this->db->select('fa.fvf_main_ans_id,fa.section_repeat_id,fa.linked_mainaudit_id')
                        ->from('form_via_form_main_audit_answers fa')
                        ->join('form_via_form_main_fields ff', 'fa.fvf_main_field_id = ff.fvf_main_field_id', 'inner')
                        ->where('fa.fvf_main_audit_id', $fvf_main_audit_id)
                        ->where('fa.fvf_section_id', $section->fvf_section_id)
                        ->where('fa.is_draft_answer', 0)
                        ->where('fa.deleted_at', '0000-00-00 00:00:00')
                        ->where('(ff.is_hide_question IS NULL OR ff.is_hide_question = 0)')
                        ->order_by('fa.fvf_main_ans_id', 'DESC') //@mitesh@24042026#SecondaryFormRepeatSection-ForAuditedSection
                        ->limit(1);
                    $resultAudited = $this->db->get();
                    if ($resultAudited->num_rows() > 0):
                        $section->section_audit_status_new = 2;
                        $section->section_audit_status = "Completed";
                        $section->section_repeat_id = ($resultAudited->row()->section_repeat_id + 1); //@mitesh@24042026#SecondaryFormRepeatSection-ForAuditedSection
                        $section->last_section_repeat_id = ($resultAudited->row()->section_repeat_id + 1); //@mitesh@24042026#SecondaryFormRepeatSection-ForAuditedSection
                        $section->linked_mainaudit_id = $resultAudited->row()->linked_mainaudit_id; //@mitesh@24042026#SecondaryFormRepeatSection-ForAuditedSection
                    endif;
                    //End

                    //Check any draft question exists for this section //@kiran@27022026 - Bug:- The all sections have been submitted but audit is visible under my draft tab. Audit id- 206592 - Check is there any is_draft_answer = 1 in audit
                    if ($section->section_audit_status_new == 1 || $section->section_audit_status_new == 2): 
                        $this->db->select('fvf_main_ans_id')
                            ->from('form_via_form_main_audit_answers')
                            ->where('fvf_main_audit_id', $fvf_main_audit_id)
                            ->where('fvf_section_id', $section->fvf_section_id)
                            ->where('is_draft_answer', 1)
                            ->where('deleted_at', '0000-00-00 00:00:00')
                            ->limit(1);
                        $resultDraft = $this->db->get();
                        if ($resultDraft->num_rows() > 0):
                            $section->section_audit_status_new = 4;
                            $section->section_audit_status = "Draft";
                        endif;
                    endif;
                endif;

                //@kiran@10042025#sectionAnswerReferenceRequired - 377717 - Warning message pop up “PQCS audit pending which is available under General details” should come when user is opening “Summary” or “SCP Member” field - API
                if ($formData->is_section_show == 1 && $formData->is_section_wise_audit == 1 && $section->required_section_id && $section->section_audit_status_new == 1) {
                    // Find the required section from available sections
                    $requiredSectionData = array_filter($sections, function($item) use ($section) {
                        return $item->fvf_section_id == $section->required_section_id;
                    });
                    // Get first match if found (array_filter preserves keys)
                    $requiredSectionData = !empty($requiredSectionData) ? reset($requiredSectionData) : null;
                }
                $this->showAlertForRequiredSection($section, $requiredSectionData, $fvf_main_audit_id);
                //end#sectionAnswerReferenceRequired

                //@kiran@03062026#sectionwisescoredetail - Section-wise score on draft section list (only when flag enabled)
                if ($showSectionwiseScoreDetail) {
                    $sectionScore = $this->Form_audit_model->getSectionScoringSummary($fvf_main_audit_id, $section->fvf_section_id, 1);
                    $section->section_score_display = $sectionScore['section_score_display'];
                    $section->section_score_obtain = $sectionScore['section_score_obtain'];
                    $section->section_score_max = $sectionScore['section_score_max'];
                }
                //end@kiran

                //@mitesh@06072026#sub_section - Additive response fields (0/1) for web/mobile sub-section drill-down; does not change existing field names or types
                //@mitesh@29092026#sub_sectionFlag - Flag off returns a flat section (has_sub_section 0, no parent id) without changing the stored row
                if ($enableSubSection) {
                    $section->has_sub_section = !empty($section->has_sub_section_count) && (int) $section->has_sub_section_count > 0 ? 1 : 0;
                    $section->is_sub_section = !empty($section->is_sub_section) ? 1 : 0;
                    //@mitesh@22072026#parentSectionIdString - Normalize parent_section_id to string/blank in section list API response (DB may return int/null)
                    $section->parent_section_id = !empty($section->parent_section_id) ? (string) $section->parent_section_id : '';
                } else {
                    $section->has_sub_section = 0;
                    $section->is_sub_section = 0;
                    $section->parent_section_id = '';
                }

                $data[] = $section;
            endforeach;

            $data_return = array(
                "section_list" => $data,
                "is_sectionwise_score_detail" => $formData->is_sectionwise_score_detail ?? 0,
            );

            $response = [
                'status' => 'success',
                'message' => 'Section listed successfully',
                'Root' => $data_return
            ];
            $this->response($response, 200);
        } catch (Exception $e) {
            $response = [
                'status' => 'error',
                'message' => $e->getMessage()
            ];
            $this->response($response, 400);
        }
    }
    //@mitesh@06072026#sub_section - Section list query builder; supports optional parent_section_id for sub-section list vs default main-section list
    function getApiSections($arg)
    {
        $fvf_main_form_id = $arg['fvf_main_form_id'];
        $parent_section_id = !empty($arg['parent_section_id']) ? (string) $arg['parent_section_id'] : "";
        //@mitesh@29092026#sub_sectionFlag - Missing key keeps the previous main-section list; explicit 0 lists every section with its own questions
        $enableSubSection = !isset($arg['enable_sub_section']) || (int) $arg['enable_sub_section'] === 1;
        if (!$enableSubSection) {
            $parent_section_id = "";
        }

        $this->db->select('fmms.*');
        //@mitesh@06072026#sub_section - Subquery alias has_sub_section_count; mapped to has_sub_section (0/1) in sectionListApi response loop
        $this->db->select('(SELECT COUNT(*) FROM form_via_form_main_sections ss WHERE ss.parent_section_id = fmms.fvf_section_id AND ss.fvf_main_form_id = fmms.fvf_main_form_id AND ss.deleted_at = \'0000-00-00 00:00:00\') AS has_sub_section_count', false);
        $this->db->from('form_via_form_main_sections fmms');
        $this->db->where('fmms.fvf_main_form_id', $fvf_main_form_id);
        $this->db->where('fmms.deleted_at', '0000-00-00 00:00:00');
        $this->db->where('fmms.is_hide_section', 0);
        //@mitesh@10082026#ExcludeDeletedSectionTree - Section list API: hide orphan sub-sections under deleted parents
        $this->applyExcludeOrphanSubSectionsFilter('fmms');
        //@mitesh@06072026#sub_section - parent_section_id set: sub-section list with field join; not set: main sections only via applyMainSectionsOnlyFilter
        if ($parent_section_id) {
            $this->db->where('fmms.parent_section_id', $parent_section_id);
            //@mitesh@06072026#sub_section - Sub-section rows always have questions on their own fvf_section_id; inner join unchanged from pre-sub-section behaviour
            $this->applySectionOwnQuestionsJoin();
        } elseif ($enableSubSection) {
            $this->applyMainSectionsOnlyFilter('fmms');
            //@mitesh@06072026#sub_section - Main section may have zero direct questions after move to sub-sections; EXISTS checks section or child sub-section questions
            $this->applySectionOrChildHasQuestionsFilter('fmms', $fvf_main_form_id);
        } else {
            //@mitesh@29092026#sub_sectionFlag - Flag off: main and former sub-section rows are separate sections, each shown only when it has its own questions
            $this->applySectionOwnQuestionsJoin();
        }
        //$this->db->order_by('fmms.order_sequence', 'asc');//@kiran@12052025
        $this->db->order_by("CASE WHEN (fmms.order_sequence = 0 OR fmms.order_sequence IS NULL) THEN fmms.fvf_section_id ELSE fmms.order_sequence END", "ASC");//@kiran@12052025 - order sequence issue in clonned checksheet in case of order_sequence value is 0
        
        //@kiran@23012026#conditionalsectionopen - Feature: Implement Conditional Section Open for Submission Logic Based on Selected Question Answers
        if ($arg['enable_conditional_sections'] == 1 && $arg['fvf_main_audit_id'] > 0) {
            $this->db->where('fmms.fvf_section_id IN (SELECT section_id FROM form_via_form_audit_required_sections WHERE audit_id = '.$arg['fvf_main_audit_id'].' AND deleted_at IS NULL)');
        }
        //end@kiran@23012026

        $this->db->group_by("fmms.fvf_section_id");
        $res = $this->db->get();
        if ($res->num_rows() == 0) {
            return false;
        }
        return $res->result();
    }
    //end@kiran@02082024#saveasdraftapikiran

    //@kiran@30082024 - SKU interlock not working NESA
    public function getQuestionSKUList($arg)
    {
        $this->db->select("materialtype_id as fvf_main_field_option_id,material_type as fvf_main_field_option_name,'sku' as fvf_main_field_type,COALESCE(NULLIF(min_weight, ''), 0) as min,COALESCE(NULLIF(max_weight, ''), 0) as max");
        $this->db->where_in("materialtype_id", explode(',', $arg['question_sku']));
        $this->db->where("deleted_at", '0000-00-00 00:00:00');
        $res = $this->db->get("material_types");
        if ($res->num_rows() == 0) {
            return [];
        }
        return $res->result();
    }

    //@kiran@25092024 - Feature - Audit History with NC details On (i) button - API
    public function questionInfoViewApi_get()
    {
        try {

            $user_id = trim($this->input->get("user_id"));
            $fvf_main_field_id = trim($this->input->get("fvf_main_field_id"));

            $param_req = ['fvf_main_field_id', 'user_id'];
            $param_error = $this->authorizationcheck->checkRequiredParameters($param_req, 'get');
            if ($param_error):
                $this->response($param_error, 403);
            endif;

            $decodedToken = $this->authorizationcheck->checkAuthorization();
            if (!$decodedToken) :
                $response = [
                    'status' => 'invalid',
                    'message' => SESSION_EXPIRE_MSG
                ];
                $this->response($response, 403);
            endif;

            //Question data with questioninfo & question info colorcode
            $questionData = $this->Sitefunction->fetchDataSingleRow("form_via_form_main_fields", array("deleted_at" => "0000-00-00 00:00:00", "fvf_main_field_id" => $fvf_main_field_id), "fvf_main_field_name,fvf_main_field_info,fvf_main_field_info2,fvf_main_field_info3,fvf_main_field_info4,fvf_main_field_info5,fvf_main_form_id,is_question_json");
            if (!$questionData):
                $response = [
                    'status' => 'error',
                    'message' => 'No record found.'
                ];
                $this->response($response, 404);
            endif;

            //Last 3 audits data with NC detail
            $lastAuditsData = [];
            $this->db->select("answer,DATE_FORMAT(created_at,'%d/%m/%Y') as created_at,is_nc_marked,answer_remark,task_remark,task_status, (CASE WHEN is_nc_marked = 1 AND (task_status = 0 OR task_status = 1) THEN 'Pending' WHEN is_nc_marked = 1 AND (task_status = 2) THEN 'Completed' ELSE '' END ) as task_status_name");
            $this->db->where("fvf_main_field_id", $fvf_main_field_id);
            $this->db->where("fvf_main_form_id", $questionData->fvf_main_form_id);
            $this->db->where("is_draft_answer", 0);
            $this->db->where("deleted_at", "0000-00-00 00:00:00");
            $this->db->order_by("fvf_main_ans_id", "desc");
            $this->db->limit(3);
            $res = $this->db->get("form_via_form_main_audit_answers");
            if ($res->num_rows() > 0) {
                $lastAuditsData = $res->result();
            }

            $data_return = array("information_data" => $questionData ? $questionData : [], "lastaudits_data" => $lastAuditsData);

            $response = [
                'status' => 'success',
                'message' => 'Question info listed successfully',
                'Root' => $data_return
            ];
            $this->response($response, 200);
        } catch (Exception $e) {
            $response = [
                'status' => 'error',
                'message' => $e->getMessage()
            ];
            $this->response($response, 500);
        }
    }

    //@mitesh@25092024
    public function questionInfoWeb_get()
    {
        $fvf_main_field_id = $this->input->get("question_id");
        $is_critical = $this->input->get('is_critical');
        $user_id = $this->input->get('user_id');
        $webView = 1;
        $authorization = $this->Sitefunction->fetchDataSingleRow('users', array('user_id' => $user_id), 'Authorization');

        if ($authorization) {
            $authorization = $authorization->Authorization;
            if ($fvf_main_field_id) {
                $url  = site_url() . "api/v3/formviaform/mainform/question-info?user_id=" . $user_id . "&fvf_main_field_id=" . $fvf_main_field_id;  //@mitesh@25092024 - New API with NC details
                $data = $this->Sitefunction->callAPI("GET", $url, "", $authorization);
                if ($data) {
                    $this->load->view(
                        'form_via_form/webaudit/main/v3/question_info_view',
                        [
                            'data' => $data,
                            'is_critical' => $is_critical,
                            'web_view' => $webView
                        ]
                    );
                }
            }
        }
    }

    //@kiran@10042025#sectionAnswerReferenceRequired - 377717 - Warning message pop up “PQCS audit pending which is available under General details” should come when user is opening “Summary” or “SCP Member” field - API
    private function showAlertForRequiredSection_12062025_kiran($section, $requiredSectionData, $fvf_main_audit_id = null) {
        // Initialize alert properties
        $section->is_section_alert = 0;
        $section->section_alert_message = null;
        
        // Skip if no required section
        if (!$section->required_section_id || !$requiredSectionData) {
            return false;
        }
        
        // Set default alert message (when no audit ID provided)
        if (!$fvf_main_audit_id) {
            $this->setSectionAlert(
                $section,
                "Please submit {$requiredSectionData->fvf_section_name} before submitting {$section->fvf_section_name}"
            );
            return;
        }
        
        // Check if required section has been submitted/audited
        $this->db->from("form_via_form_main_audit_answers ans")
            ->join("form_via_form_main_fields fs", "fs.fvf_main_field_id = ans.fvf_main_field_id")
            ->where('fs.fvf_main_form_id', $requiredSectionData->fvf_main_form_id)
            ->where('ans.fvf_section_id', $requiredSectionData->fvf_section_id)
            ->where("ans.fvf_main_audit_id", $fvf_main_audit_id);
        // Additional check for reference audit if needed
        if ($section->is_referenceaudit_filled) {
            $this->db->where('fs.is_answer_reference_audit', 1);
            $this->db->where('ans.reference_audit_id !=', null);
        }
        
        $checkRequiredSectionAudited = $this->db->get()->row();
        
        // Set appropriate alert if validation fails
        if (!$checkRequiredSectionAudited) {
            if($section->is_referenceaudit_filled == 1){
                $referenceAuditQn = $this->Sitefunction->fetchDataSingleRow(
                    "form_via_form_main_fields",
                    [
                        "fvf_section_id" => $requiredSectionData->fvf_section_id,
                        "fvf_main_form_id" => $requiredSectionData->fvf_main_form_id,
                        "is_answer_reference_audit" => 1,
                        "deleted_at" => '0000-00-00 00:00:00'
                    ],
                    'fvf_main_field_name'
                );
                $referenceaudit_qnname = $referenceAuditQn ? $referenceAuditQn->fvf_main_field_name : 'PQCS audit';
                $message = "{$referenceaudit_qnname} pending which is available under {$requiredSectionData->fvf_section_name}";
            }else{
                $message = "Please submit {$requiredSectionData->fvf_section_name} before submitting {$section->fvf_section_name}";
            }
            $this->setSectionAlert($section, $message);
        }
    }
    //@kiran@12062025 - 377717 - Warning message pop up “PQCS audit pending which is available under General details” should come when user is opening “Summary” or “SCP Member” field - API
    private function showAlertForRequiredSection($section, $requiredSectionData, $fvf_main_audit_id = null) {
        // Initialize alert properties to default values
        $section->is_section_alert = 0;
        $section->section_alert_message = null;
        
        // Early return if there's no required section or data is missing
        if (!$section->required_section_id || !$requiredSectionData) return false;
        
        // Case 1: When no audit ID is provided - show basic dependency message
        if (!$fvf_main_audit_id) {
            $this->setSectionAlert($section, "Please submit {$requiredSectionData->fvf_section_name} before submitting {$section->fvf_section_name}");
            return;
        }
        
        // Check if the required section has been audited/completed
        $isAudited = $this->db->select('ans.fvf_main_audit_id')
            ->from("form_via_form_main_audit_answers ans")
            ->join("form_via_form_main_fields fs", "fs.fvf_main_field_id = ans.fvf_main_field_id")
            ->where('fs.fvf_main_form_id', $requiredSectionData->fvf_main_form_id)
            ->where('ans.fvf_section_id', $requiredSectionData->fvf_section_id)
            ->where("ans.fvf_main_audit_id", $fvf_main_audit_id)
            ->get()->row();
            
        // Case 2: Required section not completed - show basic dependency message
        if (!$isAudited) {
            $this->setSectionAlert($section, "Please submit {$requiredSectionData->fvf_section_name} before submitting {$section->fvf_section_name}");
            return;
        }
        
        // Case 3: Check for pending reference audits (if this section requires them)
        if ($section->is_referenceaudit_filled == 1) {
            // Check if reference audit exists for the required section
            $hasReference = $this->db->select('ans.reference_audit_id')
                ->from("form_via_form_main_audit_answers ans")
                ->join("form_via_form_main_fields fs", "fs.fvf_main_field_id = ans.fvf_main_field_id")
                ->where('fs.fvf_main_form_id', $requiredSectionData->fvf_main_form_id)
                ->where('ans.fvf_section_id', $requiredSectionData->fvf_section_id)
                ->where("ans.fvf_main_audit_id", $fvf_main_audit_id)
                ->where('fs.is_answer_reference_audit', 1)
                ->where('ans.reference_audit_id !=', null)
                ->get()->row();
                
            // If reference audit is missing, show specific warning
            if (!$hasReference) {
                // Get the question name for the reference audit field
                $referenceQn = $this->Sitefunction->fetchDataSingleRow(
                    "form_via_form_main_fields",
                    [
                        "fvf_section_id" => $requiredSectionData->fvf_section_id,
                        "fvf_main_form_id" => $requiredSectionData->fvf_main_form_id,
                        "is_answer_reference_audit" => 1,
                        "deleted_at" => '0000-00-00 00:00:00'
                    ],
                    'fvf_main_field_name'
                );
                
                // Use custom field name or fallback to "PQCS audit"
                $refName = $referenceQn ? $referenceQn->fvf_main_field_name : 'PQCS audit';
                $this->setSectionAlert($section, "{$refName} pending which is available under {$requiredSectionData->fvf_section_name}");
            }
        }
    }
    /** Helper method to set section alert properties */
    private function setSectionAlert($section, $message) {
        $section->is_section_alert = 1;
        $section->section_alert_message = $message;
    }
    //end@kiran@10042025#sectionAnswerReferenceRequired

    //@kiran@14102025#checksheetofflineapi - 393112 - Complete Audit in Local Draft in Mobile App (Offline Mode)
    function getSectionAuditStatus($section, $user_id, $fvf_main_audit_id, $useSubSectionRollup = true)
    {
        /*
            section_audit_status_new Possible status
            1 : Pending
            2 : Completed
            3 : Disabled OR not assiged to login user
            4 : Draft
        */
            
        $status = [
            'section_audit_status' => "Pending",
            'section_audit_status_new' => 1
        ];

        //@mitesh@06072026#sub_section - Main section with child sub-sections: rollup audit status from all sub-section answers (questions live on child fvf_section_id)
        //@mitesh@29092026#sub_sectionFlag - Default true keeps existing rollup; false is only the Enable Sub Section off path
        if ($useSubSectionRollup) {
            $isSubSectionRow = !empty($section->is_sub_section);
            $hasSubSections = !$isSubSectionRow && !empty($section->has_sub_section_count) && (int) $section->has_sub_section_count > 0;
            if (!$isSubSectionRow && !$hasSubSections && !empty($section->fvf_main_form_id) && !empty($section->fvf_section_id)) {
                $hasSubSections = $this->FormViaFormMainModel->countSubSectionsByParent($section->fvf_main_form_id, $section->fvf_section_id) > 0;
            }
            if ($hasSubSections) {
                return $this->resolveMainSectionWithSubSectionsUserAccess($section, $user_id, $fvf_main_audit_id);
            }
        }
        
        // Only check completion status if we have an audit ID
        if ($fvf_main_audit_id) {
            // Check if section is completed
            $this->db->select('fa.fvf_main_ans_id')
                ->from('form_via_form_main_audit_answers fa')
                ->join('form_via_form_main_fields ff', 'fa.fvf_main_field_id = ff.fvf_main_field_id', 'inner')
                ->where('fa.fvf_main_audit_id', $fvf_main_audit_id)
                ->where('fa.fvf_section_id', $section->fvf_section_id)
                ->where('fa.is_draft_answer', 0)
                ->where('fa.deleted_at', '0000-00-00 00:00:00')
                ->where('(ff.is_hide_question IS NULL OR ff.is_hide_question = 0)')
                ->limit(1);
            $resultAudited = $this->db->get();
            if ($resultAudited->num_rows() > 0) {
                $status['section_audit_status_new'] = 2;
                $status['section_audit_status'] = "Completed";
                return $status;
            }
            // Check for draft answers if section is still pending
            $this->db->select('fvf_main_ans_id')
                ->from('form_via_form_main_audit_answers')
                ->where('fvf_main_audit_id', $fvf_main_audit_id)
                ->where('fvf_section_id', $section->fvf_section_id)
                ->where('is_draft_answer', 1)
                ->where('deleted_at', '0000-00-00 00:00:00')
                ->limit(1);
            $resultDraft = $this->db->get();
            if ($resultDraft->num_rows() > 0) {
                $status['section_audit_status_new'] = 4;
                $status['section_audit_status'] = "Draft";
            }
        }

        // Check if user is assigned to this section //@kiran@28012026 - IF section is completed then anyone can see detail this feature implemented
        $fvf_section_users_ex = $section->fvf_section_users ? explode(',', $section->fvf_section_users) : array();
        if ($fvf_section_users_ex && !in_array($user_id, $fvf_section_users_ex) && $status['section_audit_status_new'] != 2) {
            $status['section_audit_status_new'] = 3;
            $status['section_audit_status'] = "Disabled";
            return $status;
        }

        return $status;
    }

    // @Nilesh@15052026## check section question NA status for NA all question in section
    function checkSectionQuestionsNAStatus($section_id,$fvf_main_form_id){
        $this->db->select('*');
        $this->db->from('form_via_form_main_fields');
        $this->db->where('fvf_main_form_id', $fvf_main_form_id);
        $this->db->where('fvf_section_id', $section_id);
        $this->db->where("deleted_at", "0000-00-00 00:00:00");
        $this->db->where("(is_hide_question = 0 OR is_hide_question IS NULL)");
        $this->db->where("(is_na = 0 OR is_na IS NULL)");
        $checkNAStatus = $this->db->get();
        if ($checkNAStatus->num_rows() == 0) {
            return 1; // All questions in section are marked as N/A
        }
        return 0; // Not all questions in section are marked as N/A
    }

    //@mitesh@29092026#sub_sectionFlag - Section row is listed only when it has its own non-hidden questions
    private function applySectionOwnQuestionsJoin()
    {
        $this->db->join('form_via_form_main_fields fvfmf', 'fmms.fvf_section_id = fvfmf.fvf_section_id', 'inner');
        $this->db->where('fvfmf.deleted_at', '0000-00-00 00:00:00');
        $this->db->where('(fvfmf.is_hide_question IS NULL OR fvfmf.is_hide_question = 0)');
    }

    //@mitesh@06072026#sub_section - Default section list (no parent_section_id): only main sections where parent_section_id IS NULL or 0; excludes sub-section rows
    private function applyMainSectionsOnlyFilter($alias)
    {
        $this->db->group_start();
        $this->db->where($alias . '.parent_section_id IS NULL', null, false);
        $this->db->or_where($alias . '.parent_section_id', 0);
        $this->db->group_end();
    }

    //@mitesh@10082026#ExcludeDeletedSectionTree - Exclude sub-sections whose parent main section is deleted or missing
    private function applyExcludeOrphanSubSectionsFilter($alias)
    {
        $this->db->where(
            '(' . $alias . '.parent_section_id IS NULL OR ' . $alias . '.parent_section_id = 0 OR EXISTS (
                SELECT 1
                FROM form_via_form_main_sections p
                WHERE p.fvf_section_id = ' . $alias . '.parent_section_id
                AND p.fvf_main_form_id = ' . $alias . ".fvf_main_form_id
                AND p.deleted_at = '0000-00-00 00:00:00'
            ))",
            null,
            false
        );
    }

    //@mitesh@10082026#ExcludeDeletedSectionTree - Active (non-deleted) main-section ids for a form
    private function getActiveMainSectionIds($fvf_main_form_id)
    {
        $rows = $this->db
            ->select('fvf_section_id')
            ->from('form_via_form_main_sections')
            ->where('fvf_main_form_id', (int) $fvf_main_form_id)
            ->where('deleted_at', '0000-00-00 00:00:00')
            ->group_start()
            ->where('parent_section_id IS NULL', null, false)
            ->or_where('parent_section_id', 0)
            ->group_end()
            ->get()
            ->result_array();
        if (!$rows) {
            return array();
        }
        return array_map('intval', array_column($rows, 'fvf_section_id'));
    }

    //@mitesh@10082026#ExcludeDeletedSectionTree - True when section exists, belongs to form, is not deleted
    private function isActiveMainSection($fvf_main_form_id, $fvf_section_id)
    {
        if (!$fvf_main_form_id || !$fvf_section_id) {
            return false;
        }
        $row = $this->db
            ->select('fvf_section_id')
            ->from('form_via_form_main_sections')
            ->where('fvf_main_form_id', (int) $fvf_main_form_id)
            ->where('fvf_section_id', (int) $fvf_section_id)
            ->where('deleted_at', '0000-00-00 00:00:00')
            ->limit(1)
            ->get()
            ->row();
        return !empty($row);
    }

    //@mitesh@06072026#sub_section - Replaces inner join on main section fields only; keeps main sections visible after questions moved to child sub-section fvf_section_id
    private function applySectionOrChildHasQuestionsFilter($alias, $fvf_main_form_id)
    {
        $formId = (int) $fvf_main_form_id;
        //@mitesh@06072026#sub_section - EXISTS (own questions) OR EXISTS (child sub-section questions); comment kept outside SQL string
        $this->db->where(
            '(EXISTS (
                SELECT 1 FROM form_via_form_main_fields fq
                WHERE fq.fvf_section_id = ' . $alias . '.fvf_section_id
                AND fq.fvf_main_form_id = ' . $formId . "
                AND fq.deleted_at = '0000-00-00 00:00:00'
                AND (fq.is_hide_question IS NULL OR fq.is_hide_question = 0)
            ) OR EXISTS (
                SELECT 1 FROM form_via_form_main_sections ss
                INNER JOIN form_via_form_main_fields fq2 ON fq2.fvf_section_id = ss.fvf_section_id
                WHERE ss.parent_section_id = " . $alias . '.fvf_section_id
                AND ss.fvf_main_form_id = ' . $formId . "
                AND ss.deleted_at = '0000-00-00 00:00:00'
                AND fq2.fvf_main_form_id = " . $formId . "
                AND fq2.deleted_at = '0000-00-00 00:00:00'
                AND (fq2.is_hide_question IS NULL OR fq2.is_hide_question = 0)
            ))",
            null,
            false
        );
    }

    //@mitesh@06072026#sub_section - Active child sub-section ids for a main section (used for audit status rollup on section list)
    private function getChildSubSectionIds($fvf_main_form_id, $parent_section_id)
    {
        $this->db->select('fvf_section_id');
        $this->db->from('form_via_form_main_sections');
        $this->db->where('fvf_main_form_id', (int) $fvf_main_form_id);
        $this->db->where('parent_section_id', (int) $parent_section_id);
        $this->db->where('deleted_at', '0000-00-00 00:00:00');
        $res = $this->db->get();
        if ($res->num_rows() === 0) {
            return array();
        }
        return array_map('intval', array_column($res->result_array(), 'fvf_section_id'));
    }

    //@mitesh@16092026#subSectionUsersAccess - Drop sections the login user would see as Disabled on section list (same getSectionAuditStatus rule)
    private function filterSectionsByUserAssignment($sections, $user_id, $fvf_main_audit_id, $useSubSectionRollup = true)
    {
        if (empty($sections) || !is_array($sections)) {
            return array();
        }
        return array_values(array_filter($sections, function ($sectionRow) use ($user_id, $fvf_main_audit_id, $useSubSectionRollup) {
            return !$this->isSectionAccessDeniedForUser($sectionRow, $user_id, $fvf_main_audit_id, $useSubSectionRollup);
        }));
    }

    //@mitesh@16092026#subSectionUsersAccess - True when getSectionAuditStatus marks the section Disabled (not assigned / not completed)
    private function isSectionAccessDeniedForUser($section, $user_id, $fvf_main_audit_id, $useSubSectionRollup = true)
    {
        $auditStatus = $this->getSectionAuditStatus($section, $user_id, $fvf_main_audit_id, $useSubSectionRollup);
        return (int) $auditStatus['section_audit_status_new'] === 3;
    }

    //@mitesh@16092026#subSectionUsersAccess - Parent with children: keep existing parent-user check; also disable when Section Users on children exclude this user
    private function resolveMainSectionWithSubSectionsUserAccess($section, $user_id, $fvf_main_audit_id)
    {
        $status = $this->getMainSectionWithSubSectionsAuditStatus($section, $fvf_main_audit_id);
        if ((int) $status['section_audit_status_new'] === 2) {
            return $status;
        }

        $fvf_section_users_ex = $section->fvf_section_users ? explode(',', $section->fvf_section_users) : array();
        if ($fvf_section_users_ex && !in_array($user_id, $fvf_section_users_ex)) {
            return $this->buildDisabledSectionAuditStatus();
        }

        //@mitesh@16092026#subSectionUsersAccess - Section Users are saved on child rows; empty parent users must still respect child assignments
        if (!$fvf_section_users_ex && !$this->userCanAccessAnyChildSubSection($section, $user_id, $fvf_main_audit_id)) {
            return $this->buildDisabledSectionAuditStatus();
        }

        return $status;
    }

    //@mitesh@16092026#subSectionUsersAccess - At least one child is Pending/Draft/Completed for this user (not Disabled)
    private function userCanAccessAnyChildSubSection($section, $user_id, $fvf_main_audit_id)
    {
        $childRows = $this->getChildSubSectionRowsForUserAccess($section->fvf_main_form_id, $section->fvf_section_id);
        if (empty($childRows)) {
            return true;
        }
        foreach ($childRows as $childRow) {
            if (!$this->isSectionAccessDeniedForUser($childRow, $user_id, $fvf_main_audit_id)) {
                return true;
            }
        }
        return false;
    }

    //@mitesh@16092026#subSectionUsersAccess - Child rows needed for parent list user-access rollup
    private function getChildSubSectionRowsForUserAccess($fvf_main_form_id, $parent_section_id)
    {
        $this->db->select('fvf_section_id, fvf_main_form_id, fvf_section_users, is_sub_section, parent_section_id');
        $this->db->from('form_via_form_main_sections');
        $this->db->where('fvf_main_form_id', (int) $fvf_main_form_id);
        $this->db->where('parent_section_id', (int) $parent_section_id);
        $this->db->where('deleted_at', '0000-00-00 00:00:00');
        $res = $this->db->get();
        if ($res->num_rows() === 0) {
            return array();
        }
        return $res->result();
    }

    //@mitesh@16092026#subSectionUsersAccess - Shared Disabled payload (status_new = 3)
    private function buildDisabledSectionAuditStatus()
    {
        return array(
            'section_audit_status' => 'Disabled',
            'section_audit_status_new' => 3,
        );
    }

    //@mitesh@06072026#sub_section - Pending/Draft/Completed for main section based on all child sub-section audit answers (not main section fvf_section_id)
    private function getMainSectionWithSubSectionsAuditStatus($section, $fvf_main_audit_id)
    {
        $status = [
            'section_audit_status' => 'Pending',
            'section_audit_status_new' => 1,
        ];

        if (!$fvf_main_audit_id || empty($section->fvf_section_id) || empty($section->fvf_main_form_id)) {
            return $status;
        }

        $childSectionIds = $this->getChildSubSectionIds($section->fvf_main_form_id, $section->fvf_section_id);
        if (empty($childSectionIds)) {
            return $status;
        }

        //@mitesh@06072026#sub_section - Pending when no answers exist on any child sub-section for this audit
        $this->db->select('fa.fvf_main_ans_id')
            ->from('form_via_form_main_audit_answers fa')
            ->where('fa.fvf_main_audit_id', $fvf_main_audit_id)
            ->where_in('fa.fvf_section_id', $childSectionIds)
            ->where('fa.deleted_at', '0000-00-00 00:00:00')
            ->limit(1);
        if ($this->db->get()->num_rows() === 0) {
            return $status;
        }

        //@mitesh@06072026#sub_section - Draft when any child sub-section answer row is still is_draft_answer = 1
        $this->db->select('fa.fvf_main_ans_id')
            ->from('form_via_form_main_audit_answers fa')
            ->where('fa.fvf_main_audit_id', $fvf_main_audit_id)
            ->where_in('fa.fvf_section_id', $childSectionIds)
            ->where('fa.is_draft_answer', 1)
            ->where('fa.deleted_at', '0000-00-00 00:00:00')
            ->limit(1);
        if ($this->db->get()->num_rows() > 0) {
            return [
                'section_audit_status' => 'Draft',
                'section_audit_status_new' => 4,
            ];
        }

        //@mitesh@06072026#sub_section - Completed when every visible question across all child sub-sections has a non-draft answer for this audit
        $this->db->from('form_via_form_main_fields fq');
        $this->db->join('form_via_form_main_sections ss', 'ss.fvf_section_id = fq.fvf_section_id', 'inner');
        $this->db->where('ss.fvf_main_form_id', (int) $section->fvf_main_form_id);
        $this->db->where('ss.parent_section_id', (int) $section->fvf_section_id);
        $this->db->where('ss.deleted_at', '0000-00-00 00:00:00');
        $this->db->where('fq.fvf_main_form_id', (int) $section->fvf_main_form_id);
        $this->db->where('fq.deleted_at', '0000-00-00 00:00:00');
        $this->db->where('(fq.is_hide_question IS NULL OR fq.is_hide_question = 0)');
        $totalQuestions = (int) $this->db->count_all_results();

        if ($totalQuestions === 0) {
            return $status;
        }

        $this->db->select('COUNT(DISTINCT fa.fvf_main_field_id) AS answered_count', false);
        $this->db->from('form_via_form_main_audit_answers fa');
        $this->db->join('form_via_form_main_fields ff', 'fa.fvf_main_field_id = ff.fvf_main_field_id', 'inner');
        $this->db->where('fa.fvf_main_audit_id', $fvf_main_audit_id);
        $this->db->where_in('fa.fvf_section_id', $childSectionIds);
        $this->db->where('fa.is_draft_answer', 0);
        $this->db->where('fa.deleted_at', '0000-00-00 00:00:00');
        $this->db->where('(ff.is_hide_question IS NULL OR ff.is_hide_question = 0)');
        $answeredRow = $this->db->get()->row();
        $answeredCount = $answeredRow ? (int) $answeredRow->answered_count : 0;

        if ($answeredCount >= $totalQuestions) {
            return [
                'section_audit_status' => 'Completed',
                'section_audit_status_new' => 2,
            ];
        }

        return $status;
    }

    //@mitesh@07072026#sub_sectionClosureForm - Resolve section sort key (same logic as getSections order_by)
    private function resolveSectionSortOrder($sectionRow)
    {
        $orderSequence = isset($sectionRow->order_sequence) ? (int) $sectionRow->order_sequence : 0;
        if ($orderSequence > 0) {
            return $orderSequence;
        }
        return (int) $sectionRow->fvf_section_id;
    }

    //@mitesh@07072026#sub_sectionClosureForm - Closure flat list: sub-sections follow their parent main-section order, then standalone mains
    //@mitesh@16072026#cloneSubSectionSequence - Also used for clone flat page (is_clone_icon=1) with enable_sub_section
    private function sortClosureFormSections($sections, $parentSectionOrderMap)
    {
        usort($sections, function ($sectionA, $sectionB) use ($parentSectionOrderMap) {
            $sortA = $this->getClosureSectionSortTuple($sectionA, $parentSectionOrderMap);
            $sortB = $this->getClosureSectionSortTuple($sectionB, $parentSectionOrderMap);
            if ($sortA[0] !== $sortB[0]) {
                return $sortA[0] <=> $sortB[0];
            }
            return $sortA[1] <=> $sortB[1];
        });
        return $sections;
    }

    private function getClosureSectionSortTuple($sectionRow, $parentSectionOrderMap)
    {
        if (!empty($sectionRow->parent_section_id)) {
            $parentSectionId = (int) $sectionRow->parent_section_id;
            $mainSectionOrder = $parentSectionOrderMap[$parentSectionId] ?? $parentSectionId;
            return [$mainSectionOrder, $this->resolveSectionSortOrder($sectionRow)];
        }
        return [$this->resolveSectionSortOrder($sectionRow), 0];
    }
}
