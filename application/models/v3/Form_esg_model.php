<?php
Class Form_esg_model extends CI_Model {
    
    public function __construct(){
        parent::__construct();
        $this->load->driver('cache');
        $this->cache = $this->cache->file;
    }
    public function __destruct() {
        $this->db->close();
    }

    function getCache($key){
        if($this->cache){
            $cached_data = $this->cache->get($key);
            return $cached_data;
        }
    }
    function storeCache($key,$data){
        if($this->cache){
            $this->cache->save($key, $data, 300000);
        }
    }
    function deleteCache($key){
        if($this->cache){
            $this->cache->delete($key);
        }
    }
    function getYears(){
        $year_new = array();
        for($i = date("Y")-10; $i <=date("Y"); $i++){
            $plusyear = $i+1;
            $year_new[$i."-".$plusyear] = $i."-".$plusyear;
        }
        return $year_new;
    }
    function getMonths($year){
        // Split the fiscal year into start and end years
        list($startYear, $endYear) = explode('-', $year);
        $months = [];
        $currentMonth = new DateTime("$startYear-04-01");
        while ($currentMonth->format('Y-m') <= "$endYear-03-31") {
            $months[] = $currentMonth->format('F-Y');
            $currentMonth->modify('+1 month');
        }
        return $months;
    }

    public function getForms($module_id){
        $cached_data = $this->getCache("esg-forms-".$module_id);
        if(!empty($cached_data)):
            return $cached_data;
        endif;
        $forms = $this->Sitefunction->fetchData("form_via_form_main_forms",array("module_id"=>$module_id,"deleted_at"=>"0000-00-00 00:00:00","fvf_main_form_status"=>0,"is_esg_form"=>1),"fvf_main_form_id,fvf_main_form_name,fvf_main_areas");
        $this->storeCache('esg-forms-'.$module_id,$forms);
        return $forms;
    }

    /**
     * @kiran@16012024 Get areas based on provided parameters
     * @param array $arg - Function arguments including areas, module_id, user_id, and user_role
     * @return array - Result set containing area_id and area_name
    */
    public function getAreas($arg){
        $areas = $arg['areas'] && is_string($arg['areas']) ? explode(',',$arg['areas']) : [];
        $module_id = $arg['module_id'];
        $user_id = $arg['user_id'];
        $user_role = $arg['user_role'];
        $areas = array_filter($areas);
        if(count($areas) == 0)return array();
        $this->db->select("department_id as area_id,department_name as area_name");
        $this->db->where_in("department_id",$areas);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->where("status",0);
        $this->db->where("FIND_IN_SET('".$module_id."',area_modules) !=", 0);
        if($user_role > 2):
            $this->db->where("department_id IN (SELECT area_id FROM user_areas WHERE user_id = '".$user_id."')");
        endif;
        $res = $this->db->get("departments");
        if(!$res->num_rows() > 0):
            return array();
        endif;
        return $res->result();
    }

    /**
     * @kiran@16012024 - Function to get ESG section questions
     * @param array $arg - Function arguments including form_id
     * @return array - Result set containing ESG section questions
    */
    public function getSectionQuestions($arg){
        $cached_data = $this->getCache("esg-questions-".$arg['form_id']);
        if(!empty($cached_data)):
            return $cached_data;
        endif;
        $this->db->select("fvf_section_id,fvf_section_name");
        $this->db->where("fvf_main_form_id",$arg['form_id']);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->order_by("order_sequence","asc");
        $res = $this->db->get("form_via_form_main_sections");
        if(!$res->num_rows() > 0){
            return array();
        }
        $sections = $res->result();
        $data = [];
        foreach($sections as $section):
            $this->db->select("fvf_main_field_id,fvf_main_field_name,esg_report_flag,esg_answer_formula,fvf_section_id,is_hide_question,fvf_main_field_info,fvf_main_field_info2,fvf_main_field_info3");
            $this->db->where("fvf_section_id",$section->fvf_section_id);
            $this->db->where("deleted_at","0000-00-00 00:00:00");
            $this->db->order_by("order_sequence","asc");
            $res = $this->db->get("form_via_form_main_fields");
            if(!$res->num_rows() > 0){
                continue;
            }
            $questions_res = $res->result();
            $section->questions = $questions_res;
            $data[] = $section;
        endforeach;
        $this->storeCache('esg-questions-'.$arg['form_id'],$data);
        return $data;
    }

    /**
     * @kiran@16012024 - Function to get ESG compliance report answers
     * @param array $arg - Function arguments including form_id, area_id, active_type, and year
     * @return array - Result set containing ESG compliance report answers
    */
    public function getEsgAnswers($arg)
    {
        $form_id = $arg['form_id'];
        $area_id = $arg['area_id'];
        $active_type = $arg['active_type'];
        $year = $arg['year'];

        // Monthly filter
        if ($active_type == 1) {
            $year_ex = explode('-', $year);
            $start_date = $year_ex[0] . "-04-01";
            $end_date = $year_ex[1] . "-03-31";

            //$this->db->select('ans.fvf_main_field_id, a.area_id, FORMAT(SUM(ans.answer), 2) AS answer');
            $this->db->select('ans.fvf_main_field_id, a.area_id, SUM(ans.answer) AS answer');
            $this->db->select("DATE_FORMAT(a.proxy_date, '%m-%Y') AS fy_year", false); // Return month as 04-2024
        }
        // Yearly filter
        else {
            $this->db->select('ans.fvf_main_field_id, a.area_id, SUM(ans.answer) AS answer');
            $this->db->select("CONCAT(DATE_FORMAT(a.proxy_date, '%Y'), '-', DATE_FORMAT(DATE_ADD(a.proxy_date, INTERVAL 1 YEAR), '%Y')) AS fy_year", false); // Return year 2023-2024
        }

        $this->db->from('form_via_form_main_audit_answers ans');
        $this->db->join('form_via_form_main_audits a', 'ans.fvf_main_audit_id = a.fvf_main_audit_id');
        $this->db->where('a.fvf_main_form_id', $form_id);
        $this->db->where("a.deleted_at","0000-00-00 00:00:00");
        $this->db->where("a.is_hide_inserted",1);//ESG formula based answers inserted for this audit

        // Additional filters based on the active type
        if ($active_type == 1) {
            $this->db->where("DATE(a.proxy_date) >=", $start_date);
            $this->db->where("DATE(a.proxy_date) <=", $end_date);
        }

        //@kiran@13032024-193 - Dabur - Rejected Submitted data from Approver should not reflect in the ESG Compiled Report.
        $this->db->where("a.approve_status !=",2);
        //End
        
        // Grouping based on the presence of area_id
        if ($area_id) {
            $this->db->group_by('fy_year, fvf_main_field_id, area_id');
        } else {
            $this->db->group_by('fy_year, fvf_main_field_id');
        }

        $this->db->order_by('fy_year', 'ASC');
        $query = $this->db->get();
        return $query->result();
    }
    // @Nilesh @29022024 Audit data
    public function get_submission_details($arg){
        $form_id = $arg['form_id'];
        $area_id = $arg['area_id'];
        $active_type = $arg['active_type'];
        $year = $arg['year'];

        $this->db->select("a.fvf_main_audit_id,a.user_id,CONCAT(u.firstname,' ',u.lastname) AS audited_by,DATE(a.created_at) AS audit_date");

       
        $this->db->from('form_via_form_main_audits AS a');
        $this->db->join('users AS u', 'u.user_id = a.user_id');
        $this->db->where('a.fvf_main_form_id', $form_id);
        $this->db->where("a.deleted_at","0000-00-00 00:00:00");
        $this->db->where("a.is_hide_inserted",1);//ESG formula based answers inserted for this audit

        // Additional filters based on the active type
         // Monthly filter
        if ($active_type == 1) {
            $year_ex = explode('-', $year);
            $start_date = $year_ex[0] . "-04-01";
            $end_date = $year_ex[1] . "-03-31";
            $this->db->where("DATE(a.proxy_date) >=", $start_date);
            $this->db->where("DATE(a.proxy_date) <=", $end_date);
        }
        
        $this->db->order_by('a.fvf_main_audit_id', 'DESC');
        $query = $this->db->get();
        return $query->num_rows() > 0 ? $query->row() : array();
    }
    //@kiran@29012024-Yearly report month-wise
    public function getEsgAnswersYearly($arg)
    {
        $fy_years = $arg['years'];
        $data = array();
        foreach($fy_years as $fy_year):
            $arg['year'] = $fy_year;
            $data[$fy_year] = $this->getEsgAnswers($arg);
        endforeach;
        return $data;
    }

    /**
     * @kiran@16012024 - This function store formula based questions data into answers table
     * @param array $arg - Function arguments including form_id, module_id, date */
    //Not-used
    public function syncEsgAudits1($arg){
        
        require_once (APPPATH . '/libraries/expressions_calculation/Math.php');

        $module_id = $arg['module_id'];

        $this->db->select("a.user_id,a.fvf_main_audit_id,a.fvf_main_form_id,a.created_at,a.is_hide_inserted,ans.fvf_main_ans_id,ans.fvf_main_field_id,ans.answer");
        $this->db->from("form_via_form_main_audits a");
        $this->db->join("form_via_form_main_audit_answers ans","a.fvf_main_audit_id = ans.fvf_main_audit_id");
        $this->db->where("a.is_hide_inserted !=",1);
        $this->db->where("a.module_id",$module_id);
        $this->db->where("a.deleted_at","0000-00-00 00:00:00");
        $this->db->order_by("a.created_at","desc");
        $res = $this->db->get();
        if(!$res->num_rows() > 0){
            return false;
        }
        $audit_answers = $res->result();

        $form_ids = array_unique(array_column($audit_answers,'fvf_main_form_id'));
        $audits = array_unique(array_column($audit_answers,'fvf_main_audit_id'));

        $this->db->select("f.fvf_main_field_id,f.fvf_main_field_name,f.fvf_main_field_type,f.esg_answer_formula,f.fvf_section_id,f.fvf_main_form_id");
        $this->db->select('(SELECT `fvf_section_name` FROM `form_via_form_main_sections` WHERE `fvf_section_id` = `f`.`fvf_section_id`) AS `fvf_section_name`');
        $this->db->from("form_via_form_main_fields f");
        $this->db->where("f.deleted_at","0000-00-00 00:00:00");
        $this->db->where("f.is_hide_question",1);
        $this->db->where_in("f.fvf_main_form_id",$form_ids);
        $this->db->order_by("order_sequence","asc");
        $form_res = $this->db->get();
        if(!$form_res->num_rows() > 0){
            return false;
        }
        $hideQuestions = $form_res->result();

        foreach($audits as $audit_id):
            $auditData = array_reduce($audit_answers, function ($carry, $item) use ($audit_id) {
                if ($item->fvf_main_audit_id == $audit_id) { return $item; }
                return $carry;
            }, null);
            $thisHideQuestions = array_filter($hideQuestions, function($item) use ($auditData) {
                return $item->fvf_main_form_id == $auditData->fvf_main_form_id;
            });
            $thisAuditAnswers = array_filter($audit_answers, function($item) use ($audit_id) {
                return $item->fvf_main_audit_id == $audit_id;
            });

            foreach($thisHideQuestions as $hideQn):
                
                $fvf_main_field_id = $hideQn->fvf_main_field_id;
                
                $answer_calculated = "";

                if($hideQn->esg_answer_formula):
                    
                    $esgAnswerFormula = $hideQn->esg_answer_formula;

                    $pattern = '@([()-/+\*])@';
                    $formulaSplit = preg_split($pattern, preg_replace('@\s@', '', $esgAnswerFormula), -1, PREG_SPLIT_DELIM_CAPTURE);

                    foreach ($formulaSplit as $fsplit):

                        if (strpos($fsplit, "}") !== false):
                            
                            $fsplitWithoutBracesQnId = preg_replace("@([{}])@", "", $fsplit);
                            $formulaAnswer = array_reduce($thisAuditAnswers, function ($carry, $item) use ($audit_id,$fsplitWithoutBracesQnId) {
                                if ($item->fvf_main_audit_id == $audit_id && $item->fvf_main_field_id == $fsplitWithoutBracesQnId) { return $item; }
                                return $carry;
                            }, null);

                            if(empty($formulaAnswer)):
                                $query = $this->db->query("SELECT SUM(answer) as answer FROM form_via_form_main_audit_answers WHERE fvf_main_field_id = ? AND fvf_main_audit_id = ? AND deleted_at = '0000-00-00 00:00:00'", array($fsplitWithoutBracesQnId, $audit_id));
                                if ($query->num_rows() > 0):
                                    $formulaAnswer = $query->row();
                                endif;
                            endif;

                            if(!empty($formulaAnswer)):
                                $esgAnswerFormula = str_replace($fsplit, $formulaAnswer->answer, $esgAnswerFormula);
                            endif;

                        endif;

                    endforeach;

                    try {
                        $mathCls = new Math();
                        $answer_final = $mathCls->evaluate($esgAnswerFormula);
                        if (!is_nan($answer_final) && !is_infinite($answer_final)) {
                            $answer_calculated = $answer_final;
                        }
                    } catch (Exception $e) {
                        // Handle the exception
                    } catch (Error $e) {
                        // Handle the error
                    }

                endif;
                
                $check_already = array_reduce($audit_answers, function ($carry, $item) use ($audit_id,$fvf_main_field_id) {
                    if ($item->fvf_main_audit_id == $audit_id && $item->fvf_main_field_id == $fvf_main_field_id) { return $item; }
                    return $carry;
                }, null);
                if($check_already):
                    $update_ar = array(
                        "answer"=>$answer_calculated
                    );
                    $this->Sitefunction->updateData("form_via_form_main_audit_answers","fvf_main_ans_id",$check_already->fvf_main_ans_id,$update_ar);

                    $auditIdQueue = $this->Sitefunction->getAuditId($check_already->fvf_main_ans_id);
                    if($auditIdQueue)
                    {
                        //@mitesh@16122025#ProcessQueueForFvfCombined
                        $this->Sitefunction->addQueueForFvfCombined($auditIdQueue, 'application/models/v3/Form_esg_model.php > syncEsgAudits1');
                        //end@mitesh@16122025#ProcessQueueForFvfCombined
                    }
                else:
                    $insert_ar = array(
                        "user_id"=>$auditData->user_id,
                        "fvf_main_form_id"=>$auditData->fvf_main_form_id,
                        "fvf_main_audit_id"=>$auditData->fvf_main_audit_id,
                        "fvf_main_field_id"=>$hideQn->fvf_main_field_id,
                        "fvf_main_field_name"=>$hideQn->fvf_main_field_name,
                        "fvf_main_field_type"=>$hideQn->fvf_main_field_type,
                        "answer"=>$answer_calculated,
                        "answer_image"=>"",
                        "answer_remark"=>"",
                        "fvf_main_field_option_id"=>0,
                        "is_nc_marked"=>0,
                        "nc_remark"=>"",
                        "fvf_section_id"=>$hideQn->fvf_section_id,
                        "fvf_section_name"=>$hideQn->fvf_section_name,
                        "is_value"=>NULL,
                        "is_rnc"=>0,
                        "is_improvement"=>0,
                        "answer_number_value"=>null,
                        "is_hide_question"=>1,
                        "created_at"=>$auditData->created_at,
                    );
                    $this->db->insert('form_via_form_main_audit_answers', $insert_ar);
                endif;
            endforeach;

            //@mitesh@16122025#ProcessQueueForFvfCombined
            $this->Sitefunction->addQueueForFvfCombined($auditData->fvf_main_audit_id,'application/models/v3/Form_esg_model.php > syncEsgAudits1');
            //end@mitesh@16122025#ProcessQueueForFvfCombined

            $audit_up = array("is_hide_inserted"=>1);
            $this->Sitefunction->updateData("form_via_form_main_audits","fvf_main_audit_id",$audit_id,$audit_up);
        endforeach;
    }

    /* ----------- Start Sync functions -------------- */

    /**
     * @kiran@17012024 - Syncs ESG audits by calculating answers and updating the audit status.
     * @param array $arg - Array of arguments including module_id.
    */
    public function syncEsgAudits($arg) {
        
        // Import the Math class for expression calculation.
        require_once(APPPATH . '/libraries/expressions_calculation/Math.php');

        $module_id = $arg['module_id'];

        // Fetch audit answers based on the provided module_id.
        $auditAnswers = $this->getAuditAnswers($module_id);
        if (empty($auditAnswers)) :
            return false;
        endif;

        // Extract unique form_ids and audit_ids from audit answers.
        $formIds = array_unique(array_column($auditAnswers, 'fvf_main_form_id'));
        $audits = array_unique(array_column($auditAnswers, 'fvf_main_audit_id'));

        // Fetch hide questions based on form_ids.
        $hideQuestions = $this->getHideQuestions($formIds);

        foreach ($audits as $auditId) :
            
            // Fetch audit data for the current audit.
            $auditData = array_reduce($auditAnswers, function ($carry, $item) use ($auditId) {
                if ($item->fvf_main_audit_id == $auditId) { return $item; }
                return $carry;
            }, null);
            // Filter hide questions for the current form_id.
            $thisHideQuestions = array_filter($hideQuestions, function($item) use ($auditData) {
                return $item->fvf_main_form_id == $auditData->fvf_main_form_id;
            });
            // Filter audit answers for the current audit_id.
            $thisAuditAnswers = array_filter($auditAnswers, function($item) use ($auditId) {
                return $item->fvf_main_audit_id == $auditId;
            });

            foreach ($thisHideQuestions as $hideQn) :
                $fvfMainFieldId = $hideQn->fvf_main_field_id;
                $answerCalculated = $this->calculateAnswer($thisAuditAnswers, $auditId, $hideQn);
                $this->updateOrInsertEsgAnswer($auditAnswers,$hideQn, $fvfMainFieldId, $auditId, $answerCalculated, $auditData);
            endforeach;
            $this->updateEsgAuditStatus($auditId);
        endforeach;
    }
    private function getAuditAnswers($module_id) {
        $this->db->select("a.user_id, a.fvf_main_audit_id, a.fvf_main_form_id, a.created_at, a.is_hide_inserted, ans.fvf_main_ans_id, ans.fvf_main_field_id, ans.answer");
        $this->db->from("form_via_form_main_audits a");
        $this->db->join("form_via_form_main_audit_answers ans", "a.fvf_main_audit_id = ans.fvf_main_audit_id");
        $this->db->where("a.is_hide_inserted !=", 1);
        $this->db->where("a.module_id", $module_id);
        $this->db->where("a.deleted_at", "0000-00-00 00:00:00");
        $this->db->order_by("a.created_at", "desc");
        $res = $this->db->get();
        return $res->num_rows() > 0 ? $res->result() : [];
    }
    private function getHideQuestions($formIds) {
        $this->db->select("f.fvf_main_field_id, f.fvf_main_field_name, f.fvf_main_field_type, f.esg_answer_formula, f.fvf_section_id, f.fvf_main_form_id");
        $this->db->select('(SELECT `fvf_section_name` FROM `form_via_form_main_sections` WHERE `fvf_section_id` = `f`.`fvf_section_id`) AS `fvf_section_name`');
        $this->db->from("form_via_form_main_fields f");
        $this->db->where("f.deleted_at", "0000-00-00 00:00:00");
        $this->db->where("f.is_hide_question", 1);
        $this->db->where_in("f.fvf_main_form_id", $formIds);
        $this->db->order_by("order_sequence", "asc");
        $formRes = $this->db->get();
        return $formRes->num_rows() > 0 ? $formRes->result() : [];
    }
    /**
     * @kiran@17012024 - Calculates the answer for the hide question using provided audit answers.
     *
     * @param array $auditAnswers - Array of audit answers.
     * @param int $auditId - The audit_id for which the answer is calculated.
     * @param object $hideQn - The hide question object.
     * @return string - Calculated answer.
     */
    private function calculateAnswer($auditAnswers, $auditId, $hideQn) {
        $esgAnswerFormula = $hideQn->esg_answer_formula;

        $pattern = '@([()-/+\*])@';
        $formulaSplit = preg_split($pattern, preg_replace('@\s@', '', $esgAnswerFormula), -1, PREG_SPLIT_DELIM_CAPTURE);

        foreach ($formulaSplit as $fsplit) :
            
            if (strpos($fsplit, "}") !== false) :
                
                $fsplitWithoutBracesQnId = preg_replace("@([{}])@", "", $fsplit);

                $formulaAnswer = array_reduce($auditAnswers, function ($carry, $item) use ($auditId, $fsplitWithoutBracesQnId){
                    if ($item->fvf_main_audit_id == $auditId && $item->fvf_main_field_id == $fsplitWithoutBracesQnId) :
                        return $item;
                    endif;
                    return $carry;
                }, null);

                if (empty($formulaAnswer)) :
                    $query = $this->db->query("SELECT SUM(answer) as answer FROM form_via_form_main_audit_answers WHERE fvf_main_field_id = ? AND fvf_main_audit_id = ? AND deleted_at = '0000-00-00 00:00:00'", array($fsplitWithoutBracesQnId, $auditId));
                    if ($query->num_rows() > 0) :
                        $formulaAnswer = $query->row();
                    endif;
                endif;

                if (!empty($formulaAnswer)) :
                    //$esgAnswerFormula = str_replace($fsplit, $formulaAnswer->answer, $esgAnswerFormula);
                    //@kiran@14062024
                    $esgAnswerFormula = str_replace($fsplit, $formulaAnswer->answer ? $formulaAnswer->answer : 0, $esgAnswerFormula);
                endif;
            endif;
        endforeach;

        try {
            $mathCls = new Math();
            $answerFinal = $mathCls->evaluate($esgAnswerFormula);
            if (!is_nan($answerFinal) && !is_infinite($answerFinal)) :
                return $answerFinal;
            endif;
        } catch (Exception $e) {
            // Handle the exception
        } catch (Error $e) {
            // Handle the error
        }
        return '';
    }
    /**
     * @kiran@17012024 - Updates or inserts the answer in the audit_answers table.
     *
     * @param array $auditAnswers - Array of audit answers.
     * @param int $fvfMainFieldId - The fvf_main_field_id for which the answer is updated or inserted.
     * @param int $auditId - The audit_id for which the answer is updated or inserted.
     * @param string $answerCalculated - The calculated answer to be updated or inserted.
     * @param object $auditData - The audit data object.
     */
    private function updateOrInsertEsgAnswer($auditAnswers, $hideQn , $fvfMainFieldId, $auditId, $answerCalculated, $auditData) {
        
        $checkAlready = array_reduce($auditAnswers, function ($carry, $item) use ($auditId,$fvfMainFieldId) {
            if ($item->fvf_main_audit_id == $auditId && $item->fvf_main_field_id == $fvfMainFieldId) { return $item; }
            return $carry;
        }, null);

        if ($checkAlready) :
            $updateAr = array( "answer" => $answerCalculated );
            $this->Sitefunction->updateData("form_via_form_main_audit_answers", "fvf_main_ans_id", $checkAlready->fvf_main_ans_id, $updateAr);

            $auditIdQueue = $this->Sitefunction->getAuditId($checkAlready->fvf_main_ans_id);
            if($auditIdQueue)
            {
                //@mitesh@16122025#ProcessQueueForFvfCombined
                $this->Sitefunction->addQueueForFvfCombined($auditIdQueue, 'application/models/v3/Form_esg_model.php > updateOrInsertEsgAnswer > Update entry');
                //end@mitesh@16122025#ProcessQueueForFvfCombined
            }
        else :
            $insertAr = array(
                "user_id" => $auditData->user_id,
                "fvf_main_form_id" => $auditData->fvf_main_form_id,
                "fvf_main_audit_id" => $auditData->fvf_main_audit_id,
                "fvf_main_field_id" => $fvfMainFieldId,
                "fvf_main_field_name" => $hideQn->fvf_main_field_name,
                "fvf_main_field_type" => $hideQn->fvf_main_field_type,
                "answer"=>$answerCalculated,
                "answer_image"=>"",
                "answer_remark"=>"",
                "fvf_main_field_option_id"=>0,
                "is_nc_marked"=>0,
                "nc_remark"=>"",
                "fvf_section_id"=>$hideQn->fvf_section_id,
                "fvf_section_name"=>$hideQn->fvf_section_name,
                "is_value"=>NULL,
                "is_rnc"=>0,
                "is_improvement"=>0,
                "answer_number_value"=>null,
                "is_hide_question"=>1,
                "created_at"=>$auditData->created_at,
            );
            $this->db->insert('form_via_form_main_audit_answers', $insertAr);
        endif;

        //@mitesh@16122025#ProcessQueueForFvfCombined
        $this->Sitefunction->addQueueForFvfCombined($auditData->fvf_main_form_id,  'application/models/v3/Form_esg_model.php > updateOrInsertEsgAnswer > New entry');
        //end@mitesh@16122025#ProcessQueueForFvfCombined
    }
    private function updateEsgAuditStatus($auditId) {
        $auditUp = array("is_hide_inserted" => 1);
        $this->Sitefunction->updateData("form_via_form_main_audits", "fvf_main_audit_id", $auditId, $auditUp);
    }

    /* ----------- End Sync functions -------------- */

    public function findCustomAggregate($aggregateAr,$question){
        $question_id = $question->fvf_main_field_id;
        $aggregate_value = 0;
        switch ($question_id) {
            case 111170:
                //All Injury Rate (AIR=All Injury X 105 / Man Hours Worked)
                $sum_qn = ( $aggregateAr[111158] + $aggregateAr[111159] + $aggregateAr[111160] + $aggregateAr[111161] + $aggregateAr[111162] + $aggregateAr[111163] ) ?? 0;
                $aggregate_value = ($sum_qn > 0) ? ($sum_qn * 1000000) / ($aggregateAr[111157] ?? 0) : 0;
                break;
            case 111171:
                //TRFR or FR   [{(MTC + RWC + LTA) X 100000} / Man Hours Worked]
                $sum_qn = ( $aggregateAr[111159] + $aggregateAr[111160] + $aggregateAr[111161] + $aggregateAr[111162] + $aggregateAr[111163] ) ?? 0;
                $aggregate_value = ($sum_qn > 0) ? ($sum_qn * 1000000) / ($aggregateAr[111157] ?? 0) : 0;
                break;
            case 111172:
                //Severity Rate or SR =Mondays Lost  X 106 / Man Hours Worked
                $sum_qn = $aggregateAr[111169];
                $aggregate_value = ($sum_qn > 0) ? ($sum_qn * 1000000) / ($aggregateAr[111157] ?? 0) : 0;
                break;
            case 111178:
                //EHS Training Per Employee
                $sum_qn = $aggregateAr[111177];
                $aggregate_value = ($sum_qn > 0) ? ($sum_qn) / ($aggregateAr[111156] ?? 0) : 0;
                break;
            case 111203:
                //Total Waste (Hazardous & Non-Hazardous) (MT)
                $aggregate_value = $aggregateAr[111196] + $aggregateAr[111202];
                break;
            case 111210:
                //Total Waste Disposed
                $aggregate_value = ( $aggregateAr[111204] + $aggregateAr[111205] + $aggregateAr[111206] + $aggregateAr[111207] + $aggregateAr[111208] + $aggregateAr[111209] ) ?? 0;
                break;
            case 111227:
                //Total Renewable Fuel %
                $sum_qn = $aggregateAr[111226];
                $aggregate_value = (($sum_qn > 0) ? ($sum_qn) / ($aggregateAr[111224] ?? 0) : 0) * 100;
                break;
            case 111231:
                //Total Renewable-Electricity %
                $sum_qn = $aggregateAr[111230];
                $aggregate_value = (($sum_qn > 0) ? ($sum_qn) / ($aggregateAr[111228] ?? 0) : 0) * 100;
                break;
            case 111232:
                //Total Energy (Fuel +Electricity) (GJ)
                $aggregate_value = $aggregateAr[111224] + $aggregateAr[111228];
                break;
            case 111233:
                //Total Non-Renewable Energy (Fuel + Electricity) (GJ)
                $aggregate_value = $aggregateAr[111225] + $aggregateAr[111229];
                break;
            case 111234:
                //Total Renewable Energy (Fuel + Electricity) (GJ)
                $aggregate_value = $aggregateAr[111226] + $aggregateAr[111230];
                break;
            case 111235:
                //Total Renewable Energy (Fuel + Electricity) %
                $sum_qn = $aggregateAr[111234];
                $aggregate_value = (($sum_qn > 0) ? ($sum_qn) / ($aggregateAr[111232] ?? 0) : 0) * 100;
                break;
            case 111239:
                //Raw Water vs Production- (Raw Water Intensity) (KL/MT)-111239 
                $sum_qn = $aggregateAr[111182];
                $aggregate_value = ($sum_qn > 0) ? ($sum_qn) / ($aggregateAr[111188] ?? 0) : 0;
                break;
            case 111240:
                //Effluent recycle vs Effluent Generation- (Effluent recyle %)-111240
                $sum_qn = $aggregateAr[111185];
                $aggregate_value = (($sum_qn > 0) ? ($sum_qn) / ($aggregateAr[111183] ?? 0) : 0) * 100;
                break;
            case 111241:
                //Total Energy vs Production- (Energy Intensity) (GJ/MT)-111241 
                $sum_qn = $aggregateAr[111232];
                $aggregate_value = ($sum_qn > 0) ? ($sum_qn) / ($aggregateAr[111188] ?? 0) : 0;
                break;
            case 111242:
                //Total CO2 vs Production- (CO2 Intensity) (MT/MT)-111242   
                $sum_qn = $aggregateAr[120441];
                $aggregate_value = ($sum_qn > 0) ? ($sum_qn) / ($aggregateAr[111188] ?? 0) : 0;
                break;
            case 111243:
                //Total CH4 vs Production- (CH4 Intensity) (MT/MT)-111243   
                $sum_qn = $aggregateAr[120455];
                $aggregate_value = ($sum_qn > 0) ? ($sum_qn) / ($aggregateAr[111188] ?? 0) : 0;
                break;
            case 111244:
                //Total N2O vs Production- (N2OIntensity) (MT/MT)-111244    
                $sum_qn = $aggregateAr[120469];
                $aggregate_value = ($sum_qn > 0) ? ($sum_qn) / ($aggregateAr[111188] ?? 0) : 0;
                break;
        }
        return $aggregate_value;
    }

}
?>