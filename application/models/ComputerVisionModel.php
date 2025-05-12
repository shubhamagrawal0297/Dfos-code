<?php

Class ComputerVisionModel extends CI_Model
{
    protected $table_checksheets = 'checksheets';
    protected $table_checksheet_department_locations="checksheet_department_locations";
    protected $table_checksheet_approvers = 'checksheet_approvers';
    protected $table_checksheet_audits = 'checksheet_audits';
    protected $table_questions = "questions";
    protected $table_question_answer_options = "question_answer_options";
    protected $table_user_department_locations = "user_department_locations";

    protected $table_records_checksheet = 'records_checksheet';
    protected $table_records_section = "records_section";
    protected $table_records_questions = "records_questions";
    protected $table_records_question_option = "records_question_option";
    protected $table_records_checksheet_audits = "records_checksheet_audits";

    protected $table_view_record_audit_database = "view_record_audit_database";
    protected $table_view_record_section_wise = "view_record_section_wise";
    protected $table_view_record_question_wise = "view_record_question_wise";
    protected $table_view_audit_database = "view_audit_database";
    protected $table_users = "users";
    protected $table_schedules = 'schedules';
    protected $table_audit_temp_image = "audit_temp_image";
    protected $table_departments = "departments";
    protected $table_locations = "locations";

    public function recordsAuditListReportDatabase($user_id)
    {
        $plant_id = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
        $site_id = $this->session->userdata("is_user_logged_in")['SITE_ID'];

        // $user_avatar = site_url().IMAGES_UPLOAD_DISPLAY_PATH."profile_pic/";
        // $user_avatar = site_url().IMAGES_UPLOAD_DISPLAY_PATH."profile_pic/";
        // $user_avatar_default = site_url()."user_avatar_default.png"; 

        $this->db->select('ta.audit_id,ta.audit_unique_id,ta.user_id,date(ta.created_at) audit_date,ta.checksheet_id, ta.section_id,ta.section_name,ta.question_id,ta.question_name,ta.answer, ta.answer_type,ur.firstname username,pl.plant_name')
            ->from("records_checksheet_audits"." ta")
            ->join("users ur", 'ur.user_id = ta.user_id')
            ->join("records_checksheet rc", 'rc.checksheet_id = ta.checksheet_id')
            ->join("plants pl", 'pl.plant_id = rc.plant_id');

        // if($user_role == 4){ // Site Admin
        //     $this->db->where('ta.user_id IN (SELECT user_id FROM users WHERE site_id = '.$site_id.')', NULL, FALSE);
        // }else if($user_role == 5){ // Plant Admin
        //     $this->db->where('ta.plant_id',$plant_id);
        // }else if($user_role == 6){ // Plant Admin
        //     $this->db->where('la.department_id IN (SELECT department_id FROM user_department_locations WHERE user_id = '.$user_id.')', NULL, FALSE);
        // }

        $this->db->where("ta.deleted_at",'0000-00-00 00:00:00');
        $this->db->group_by("audit_id");
        $this->db->order_by("ta.created_at","desc");
        $res = $this->db->get("records_checksheet_audits");

        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return array();
        }  
    }

    public function RecordsCheckSheetList($company_id)
    {
        $user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
        $PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
        $SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
        $user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $module_id = $this->session->userdata("is_user_logged_in")['module_id'];

        $this->db->select('check.*,st.site_name,pt.plant_name,st.site_id,pt.plant_id');
        $this->db->from($this->table_records_checksheet." check");
        $this->db->join("plants pt", 'check.plant_id = pt.plant_id');
        $this->db->join("sites st", 'pt.site_id = st.site_id');

        if($user_role == 4){
            $this->db->where("pt.site_id",$SITE_ID);
        }else if($user_role == 5){
            $this->db->where("check.plant_id",$PLANT_ID);
        }else if($user_role == 6){
            $this->db->where("check.checksheet_id IN (SELECT checksheet_id FROM checksheet_department_locations WHERE department_id IN (SELECT department_id FROM user_department_locations where user_id = '".$user_id."'))");
        }else{
            $this->db->where("st.company_id",$company_id);
        }

        $this->db->where("check.module_id",$module_id);
        $this->db->where("check.deleted_at",NULL);
        $this->db->group_by("check.checksheet_id");

        $res = $this->db->get($this->table_records_checksheet);
        
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return false;
        }
    }

    public function generateQRCodeRcordsChecksheet($checksheet_id)
    {   /* old code*/        
        $check_detail = $this->Sitefunction->getIdWiseData("records_checksheet","checksheet_id",$checksheet_id);
        $image_name = "recordsChecksheet_qr_".$checksheet_id . ".png";
        $codeContents = "checksheet_id:";
        $codeContents .= $check_detail->checksheet_id;
        $codeContents .= "\n";
        $codeContents .= "type:";
        $codeContents .= 'records';
        $codeContents .= "\n";
        $codeContents .= "module_id:";
        $codeContents .= "$check_detail->module_id";
        $data['codeContents'] = $codeContents;
        $data['image_name'] = $image_name;
        $image_name = $this->Sitefunction->generateQRcode($data);
        return $image_name;
    }

    public function getRecordsSectionListDropdown($plant_id, $module_id)
    {
        $this->db->where("plant_id", $plant_id);
        $this->db->where("module_id", $module_id);
        $this->db->where("deleted_at",NULL);
        $this->db->select('*');
        $res_login = $this->db->get($this->table_records_section);
        if ($res_login->num_rows() > 0)
        {
            return $res_login->result();
        }
        else
        {
            return false;
        }
    }

    public function RecordsQuestionListChecksheetWise($checksheet_id, $section_id=false)
    {
        $this->db->select('qs.*,sc.section_name,sc.repeat_status,check.checksheet_name');
        $this->db->from($this->table_records_questions." qs");
        $this->db->join("records_section sc", 'qs.section_id = sc.section_id');
        $this->db->join("records_checksheet check", 'qs.checksheet_id = check.checksheet_id');

        if(isset($section_id) && $section_id != ''){
        	$this->db->where("qs.section_id",$section_id);
        }
        $this->db->where("qs.checksheet_id",$checksheet_id);
        $this->db->where("qs.deleted_at",NULL);
        $this->db->group_by("qs.question_id");

        $res = $this->db->get($this->table_records_questions);
        
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return false;
        }
    }

    public function RecordsSectionCheckSheetList($checksheet_id)
    {
    	$this->db->select('q.*,s.section_name,s.repeat_status');
        $this->db->from($this->table_records_questions." q");
    	$this->db->join("records_section as s", 'q.section_id = s.section_id');
    	$this->db->where("q.checksheet_id",$checksheet_id);
        $this->db->where("q.deleted_at",NULL);
        $this->db->group_by("q.section_id");

        $res = $this->db->get($this->table_records_questions);
        
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return false;
        }
    }

    public function RecordsQuestionAnswerOptionList($question_id)
    {
        $this->db->where("records_question_id",$question_id);
        $res = $this->db->get($this->table_records_question_option);
        
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return false;
        } 
    }

    public function getChecksheetListDepartmentLocationWise($department_id,$location_id=null)
    {  

        $this->db->select("checksheet_id,checksheet_name");
        $this->db->where("checksheet_id IN (SELECT checksheet_id FROM checksheet_department_locations WHERE department_id = '".$department_id."' AND location_id = '".$location_id."') ");
        $this->db->where("checksheet_id IN (SELECT checksheet_id FROM checksheet_audits)");
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->where("module_id", '1');
        $res = $this->db->get($this->table_checksheets);
        
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return array();
        }  
    }

  

    public function RecordsSectionList($company_id)
    {

        $PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
        $SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
        $user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $module_id = $this->session->userdata("is_user_logged_in")['module_id'];

        $this->db->select('q.*,st.site_name,pt.plant_name,st.site_id,pt.plant_id');
        $this->db->from($this->table_records_section." q");
        $this->db->join("plants pt", 'q.plant_id = pt.plant_id');
        $this->db->join("sites st", 'pt.site_id = st.site_id');

        if($user_role == 4){
            $this->db->where("pt.site_id",$SITE_ID);
        }else if($user_role == 5){
            $this->db->where("check.plant_id",$PLANT_ID);
        }else if($user_role == 6){
            $this->db->where("check.checksheet_id IN (SELECT checksheet_id FROM checksheet_department_locations WHERE department_id IN (SELECT department_id FROM user_department_locations where user_id = '".$user_id."'))");
        }else{
            $this->db->where("st.company_id",$company_id);
        }

        $this->db->where("q.module_id",$module_id);
        $this->db->where("q.deleted_at",NULL);
        $this->db->group_by("q.section_id");

        $res = $this->db->get($this->table_records_section);
        
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return false;
        }

        // $this->db->select('q.*');
        // $this->db->from($this->table_records_section." q");
        // $this->db->where("q.plant_id",$plant_id);
        // $this->db->where("q.deleted_at",NULL);
        // $this->db->group_by("q.section_id");
        // $res = $this->db->get($this->table_records_section);
        
        // if ($res->num_rows() > 0)
        // {
        //     return $res->result();
        // }
        // else
        // {
        //     return false;
        // }
    }

    public function AuditDatabaseFilter($user_data)
    {
        $this->db->select('*');
        
        if(isset($user_data->all_data) && $user_data->all_data){
            if($user_data->user_role == 2){
                $this->db->where("ca.company_id",$user_data->company_id);
            }else if($user_data->user_role == 4){
                $this->db->where("ca.site_id",$user_data->site_id);
            }else if($user_data->user_role == 5){
                $this->db->where("ca.plant_id",$user_data->plant_id);
            }else{
                $this->load->model("DashboardModel");
                $user_department_location = $this->DashboardModel->getUserDepartmentLocation($user_data->user_id);
                $this->db->where("ca.location_id IN (".$user_department_location->location_id.")");
            }
        }

        if($user_data->checksheet_id){
            $this->db->where("ca.checksheet_id",$user_data->checksheet_id);
        }
        if($user_data->location_id){
            //$this->db->where("ca.location_id",$user_data->location_id);
            $this->db->where("FIND_IN_SET('".$user_data->location_id."', ca.location_id)");
        }
        if($user_data->department_id){
            //$this->db->where("ca.department_id",$user_data->department_id);
            $this->db->where("FIND_IN_SET('".$user_data->department_id."', ca.department_id)");
        }

        if(isset($user_data->fromdate) && $user_data->fromdate !=''){
            $this->db->where("DATE(ca.created_at) BETWEEN '".$user_data->fromdate."' AND '".$user_data->todate."'");
        }else{
            $this->db->where("MONTH(ca.created_at)",date("m"));
        }
        
        $this->db->where("ca.module_id",$user_data->module_id);

        $this->db->group_by("ca.question_id");
        
        $res = $this->db->get($this->table_view_audit_database." ca");
        

        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return false;
        }
    }

    ////report methods
    public function RecordsSectionListChecksheetWise($checksheet_id)
    {
        $this->db->where("checksheet_id",$checksheet_id);
        $res = $this->db->get($this->table_view_record_section_wise);
        
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return false;
        } 
    }

    public function ReportQuestionListChecksheetWise($checksheet_id)
    {
        $this->db->where("checksheet_id",$checksheet_id);
        $res = $this->db->get($this->table_view_record_question_wise);
        
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return false;
        } 
    }
    
    public function DetailSectionListChecksheetWise($checksheet_id,$section_id)
    {
      $this->db->where("checksheet_id",$checksheet_id);
     $this->db->where("section_id",$section_id);
     //$this->db->where("deleted_at",'0000-00-00 00:00:00');
        $res = $this->db->get($this->table_view_record_audit_database);
        
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return false;
        }   
    }

    public function DetailQuestionListChecksheetWise($checksheet_id,$question_id)
    {
      $this->db->where("checksheet_id",$checksheet_id);
      $this->db->where("question_id",$question_id);
     // $this->db->where("deleted_at",'0000-00-00 00:00:00');
        $res = $this->db->get($this->table_view_record_audit_database);
        
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return false;
        }   
    }

    public function getAuditViewList($audit_unique_id,$section_id)
    {
        $this->db->where("audit_unique_id",$audit_unique_id);
        $this->db->where("section_id",$section_id);
        //$this->db->where("deleted_at",'0000-00-00 00:00:00');
        $res = $this->db->get($this->table_view_record_audit_database);
        
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return false;
        }
    }  
    
    public function getRecordSectionViewListApi($audit_unique_id)
    {
        $sql = "SELECT section_name, section_id, section_repeat_status  FROM `view_record_section_wise` where audit_unique_id = '".$audit_unique_id."' ";
        //AND deleted_at = '0000-00-00 00:00:00' 
        $res = $this->db->query($sql);
        
        if($res->num_rows() > 0){
            return $res->result();
        }else{
            return false;
        }
    }

    public function records_form_FieldTypes()
    {
        $this->db->select('*');
        $this->db->where("general_task_field_type_status",0);
        $res = $this->db->get("records_form_fields");
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return array();
        } 
    } 
    
    /**** Bhavesh **/
    public function resourceRawTableData($array_arg)
    {
        $this->db->select('*');
        if(isset($array_arg) && $array_arg['fromdate'] != '' && $array_arg['todate'] != '') {
            $this->db->where('date(created_at) >=', $array_arg['fromdate']);
            $this->db->where('date(created_at) <=', $array_arg['todate']);
        }
        $this->db->order_by('id','desc');
        if(isset($array_arg['limit'])){
            $this->db->limit($array_arg['limit'], $array_arg['start']);
        }
        $res = $this->db->get("plc_floattable_".$array_arg['resource_id']);
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return array();
        } 
    }
    public function resourceRawTableDataBtachInsert($array_arg)
    {
        $this->db->select('*');
        if(isset($array_arg) && $array_arg['fromdate'] != '' && $array_arg['todate'] != '') {
            $this->db->where("(created_at BETWEEN '".$array_arg['fromdate']."' AND '".$array_arg['todate']."')");
            // $this->db->where('date(created_at) >=', $array_arg['fromdate']);
            // $this->db->where('date(created_at) <=', $array_arg['todate']);
        }
        $this->db->order_by('id','desc');
        if(isset($array_arg['limit'])){
            $this->db->limit($array_arg['limit'], $array_arg['start']);
        }
        $res = $this->db->get("plc_floattable_".$array_arg['resource_id']);
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return array();
        } 
    }
    public function resourceTableCountColumns($resource_id)
    {
        $tablename = "plc_floattable_".$resource_id."_countbool";
        if($this->db->table_exists($tablename)){
            $res = $this->db->query("SHOW COLUMNS FROM ".$tablename);   
            if($res->num_rows() > 0){
                return $res->result();
            }else{
                return false;
            }
        }
    }
    public function resourceRawTableDataNew($array_arg)
    {
        // echo "<pre>";print_r($array_arg);exit();
        if($this->db->table_exists($array_arg['table'])){
            $this->db->select('*');
            if(isset($array_arg) && $array_arg['fromdate'] != '' && $array_arg['todate'] != '') {
                $this->db->where('date(created_at) >=', $array_arg['fromdate']);
                $this->db->where('date(created_at) <=', $array_arg['todate']);
            }
            $this->db->order_by('id','desc');
            if(isset($array_arg['limit'])){
                $this->db->limit($array_arg['limit'], $array_arg['start']);
            }
            $res = $this->db->get($array_arg['table']);
            if ($res->num_rows() > 0)
            {
                return $res->result();
            }
            else
            {
                return array();
            } 
        }else{
            return array();
        }
    }

    public function resourceRawTableDataCount($array_arg)
    {
        $this->db->select('count(*) as count');
        $this->db->order_by('id','desc');
        if(isset($array_arg['limit'])){
            $this->db->limit($array_arg['limit'], $array_arg['start']);
        }
        $res = $this->db->get("plc_floattable_".$array_arg['resource_id']);
        return $res->row()->count; 
    }

    public function resourceTableColumns($resource_id)
    {
        $res = $this->db->query("SHOW COLUMNS FROM plc_floattable_".$resource_id);   
        if($res->num_rows() > 0){
            return $res->result();
        }else{
            return false;
        }
    }
    
    public function resourceDashboardTableData($id,$array_arg=null)
    {
        if(!$this->db->table_exists("plc_floattable_".$id."_dashboard")){
            return array();
        }
        $this->db->select('*');
        if(isset($array_arg) && $array_arg['fromdate'] != '' && $array_arg['todate'] != '') {
            $this->db->where('shift_date >=', $array_arg['fromdate']);
            $this->db->where('shift_date <=', $array_arg['todate']);
        }
        $this->db->order_by('id','desc');
        $res = $this->db->get("plc_floattable_".$id."_dashboard");
        //echo $this->db->last_query();die();
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return array();
        } 
    }

    public function resourceTagParameterTableData($array_arg)
    {
        $this->db->select('*');
        $this->db->where('parameter_name', $array_arg['parameter']);
        $this->db->where('resource_id', $array_arg['resource_id']);
        $this->db->where('deleted_at', '0000-00-00 00:00:00');
        $res = $this->db->get("ank_tags");
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return array();
        } 
    }
    public function resourceTagParameterTableDataNew($array_arg)
    {
        $this->db->select('tag_id,tag_type');
        $this->db->where('parameter_name', $array_arg['parameter']);
        $this->db->where('resource_id', $array_arg['resource_id']);
        $this->db->where('deleted_at', '0000-00-00 00:00:00');
        $res = $this->db->get("ank_tags");
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return array();
        } 
    }

    public function recordsFromViewPlcCronTable($array_arg)
    {
        // $this->db->select("v.*");
        // $this->db->from("view_plc_cron_techfiles AS v");
        // $this->db->join("locations AS l","l.location_id = v.resource_id");
        // $this->db->group_start();
        // if(isset($array_arg['batch_compatible'])){
        //     $this->db->where("l.batch_compatible","1");
        // }
        // if(isset($array_arg['compatibility_status'])){
        //     $this->db->or_where("l.compatibility_status","1");
        // }
        // $this->db->group_end();
        // $this->db->where("v.company_id",$array_arg['company_id']);
        // if(isset($array_arg['alarm_id']) && $array_arg['alarm_id'] > 0){
        //     $this->db->where("alarm_id",$array_arg['alarm_id']);
        // }
        // if(isset($array_arg['module_id']) && $array_arg['module_id'] > 0){
        //     $this->db->where("module_id",$array_arg['module_id']);
        // }
        // $res = $this->db->get();
        // // echo $this->db->last_query();exit;
        // if ($res->num_rows() > 0)
        // {
        //     return $res->result();
        // }
        // else
        // {
        //     return array();
        // }  

        // @Nilesh@24042025##- new database query updated for trigger list 

        $this->db->select([
            'ang.analog_id',
            'ang.counter_type',
            'ang.alarm_id',
            'ang.analog_trigger_name',
            'ang.trigger_condition',
            'ang.counter_time',
            'ang.counter_value',
            'ang.interval_time_min',
            'ang.delay_minutes',
            'ang.execution_time',
            'ang.user_id',
            'ang.message',
            'ang.company_id',
            'ang.alarm_type',
            'ang.tag_id',
            'ang.tag_ids',
            'ang.start_time',
            'ang.end_time',
            'ang.from_value',
            'ang.to_value',
            'tag.tag_type',
            'tag.data_type',
            'tag.parameter_name',
            'tag.parameter_datatype',
            'tag.tag_classification',
            'tag.field_type',
            'tag.created_at AS tag_created_at',
            'alarm.module_id',
            'alarm.resource_id',
            'alarm.parameter_id',
            'alarm.alarm_name',
            'alarm.alarm_status',
            'alarm.alarm_users',
            'location.location_name'
        ]);
        
        $this->db->from('ank_analog ang');
        
        // LEFT JOIN ank_tags with filters in JOIN
        $this->db->join('ank_tags tag', 
            "ang.tag_id = tag.tag_id 
             AND tag.deleted_at = '0000-00-00 00:00:00' 
             AND tag.tag_classification = 'Sensor'", 
            'left');
        
        // LEFT JOIN alarms with filters in JOIN
        $this->db->join('alarms alarm', 
            "ang.alarm_id = alarm.alarm_id 
             AND alarm.deleted_at = '0000-00-00 00:00:00' 
             AND alarm.alarm_process_status = 1", 
            'left');
        
        // LEFT JOIN locations
        $this->db->join('locations location', 'alarm.resource_id = location.location_id', 'left');
        // WHERE for ang.deleted_at
        $this->db->where('ang.deleted_at', '0000-00-00 00:00:00');
        $this->db->where("ang.company_id",$array_arg['company_id']);

        $this->db->group_start();
        if(isset($array_arg['batch_compatible'])){
            $this->db->where("location.batch_compatible","1");
        }
        if(isset($array_arg['compatibility_status'])){
            $this->db->or_where("location.compatibility_status","1");
        }
        $this->db->group_end();
        
        if(isset($array_arg['alarm_id']) && $array_arg['alarm_id'] > 0){
            $this->db->where("ang.alarm_id",$array_arg['alarm_id']);
        }
        if(isset($array_arg['module_id']) && $array_arg['module_id'] > 0){
            $this->db->where("alarm.module_id",$array_arg['module_id']);
        }
        
        $res = $this->db->get();
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return array();
        }  
        // end

    }
    public function recordsFromViewPlcCronTableAnalogIDWise($array_arg)
    {
        $this->db->select("v.*");
        $this->db->from("view_plc_cron_techfiles AS v");
        $this->db->join("locations AS l","l.location_id = v.resource_id");
        if(isset($array_arg['batch_compatible'])){
            $this->db->where("l.batch_compatible","1");
        }
        if(isset($array_arg['compatibility_status'])){
            $this->db->where("l.compatibility_status","1");
        }
        $this->db->where("v.analog_id",$array_arg['analog_id']);

        // $this->db->where("alarm_id",$array_arg['alarm_id']);
        $res = $this->db->get();
        if ($res->num_rows() > 0)
        {
            return $res->row();
        }
        else
        {
            return false;
        } 
    }

    public function linespeedData($array_arg)
    {
        $qry = '';
        if($array_arg['hour']) {
            $qry = ' and hour(created_at) = "'.$array_arg['hour'].'"';
        }
        $table_name = "plc_floattable_".$array_arg['resource_id'];
        $res = $this->db->query("SELECT count(*) as cnt, created_at, hour(created_at) as shift_hour FROM ".$table_name." where date(created_at) = '".$array_arg['date']."' and ".$array_arg['tag']." > ".$array_arg['limit']." ".$qry." group by hour(created_at) order by id desc");   
        // echo "SELECT count(*), created_at, hour(created_at) as shift_hour FROM plc_floattable_1004 where date(created_at) = '".$array_arg['date']."' and ".$array_arg['tag']." > ".$array_arg['limit']." group by hour(created_at) order by id desc";
        // die();
        if($res->num_rows() > 0){
            return $res->result();
        }else{
            return false;
        } 
    }

    public function linespeedTotalCountData($array_arg) {
        $qry = '';
        if($array_arg['hour']) {
            $qry = ' and hour(created_at) = "'.$array_arg['hour'].'"';
        }
        $table_name = "plc_floattable_".$array_arg['resource_id'];
        $res = $this->db->query("SELECT count(*) as cnt, created_at, hour(created_at) as shift_hour FROM ".$table_name." where date(created_at) = '".$array_arg['date']."' ".$qry." group by hour(created_at) order by id desc");
        if($res->num_rows() > 0){
            return $res->row()->cnt;
        }else{
            return false;
        }   
    }

    public function chkLinespeedTagAssigned($array_arg) 
    {
        $qry = '';
        $resource_id = $array_arg["resource_id"];
        if(isset($array_arg["tag_id"])) {
            $tag_id = $array_arg["tag_id"];
            $qry = 'and l.tag_id != "'.$tag_id.'" ';
        }
        if(isset($array_arg["tag_type"])){
            $tag_type = $array_arg["tag_type"];
            $qry .=' and t.parameter_name = "'.$tag_type.'" ';
        }

        $res = $this->db->query("SELECT l.*, t.resource_id FROM analog_control_limits as l LEFT JOIN ank_tags as t ON l.tag_id = t.tag_id where t.resource_id = ".$resource_id." ".$qry." and l.islinespeed = '1'");
        // echo $this->db->last_query();
        if($res->num_rows() > 0){
            return $res->result();
        }else{
            return false;
        }
    }

    public function linespeedGivenHourData($array_arg)
    {
        $table_name = "plc_floattable_".$array_arg['resource_id']."_dashboard";

        $res = $this->db->query("SELECT * FROM ".$table_name." where shift_date = '".$array_arg['date']."' and shift_hour = ".$array_arg['hour']." order by id desc");

        // echo $this->db->last_query();
        // echo "<br>";

        if($res->num_rows() > 0){
            return $res->row();
        }else{
            return false;
        } 
    }
    public function linespeedGivenHourDataNew($array_arg)
    {
        $table_name = "plc_floattable_".$array_arg['resource_id']."_dashboard";

        $res = $this->db->query("SELECT limit_count,total_count FROM ".$table_name." where shift_date = '".$array_arg['date']."' and shift_hour = ".$array_arg['hour']." order by id desc");

        // echo $this->db->last_query();
        // echo "<br>";

        if($res->num_rows() > 0){
            return $res->row();
        }else{
            return false;
        } 
    }

    public function resourceBooleanDashboardTableData($array_arg,$where_array = array())
    {
        $formdate = !empty($array_arg['fromdate']) ? $array_arg['fromdate'] : date('Y-m-d');
        // echo "<pre>";print_r($array_arg);exit();
        $this->db->select('*');
        if($array_arg['tag_id']) {
            $this->db->where('tag', $array_arg['tag_id']);
        }
        if(!empty($where_array)){
            $i_counter = 1;
            foreach ($where_array as $key => $value) {
                if($i_counter == 1){
                    $condtion = " (timestamp(start_at) >= '".$formdate." ".$value['start_time']."' AND timestamp(end_at) <= '".$formdate." ".$value['end_time']."')";
                    $this->db->where($condtion);
                }else{
                    $condtion = " (timestamp(start_at) >= '".$formdate." ".$value['start_time']."' AND timestamp(end_at) <= '".$formdate." ".$value['end_time']."')";
                    $this->db->or_where($condtion);
                }
                $i_counter++;
            }
        }else{
            if(isset($array_arg) && $array_arg['fromdate'] != '' && $array_arg['todate'] != '') {
                // $this->db->where('DATE()')
                $this->db->where('date(start_at) >=', $array_arg['fromdate']);
                $this->db->where('date(end_at) <=', $array_arg['todate']);
            }
        }

        // if(!empty($where_array)){
        //     $i_counter = 1;
        //     foreach ($where_array as $key => $value) {
        //         if($i_counter == 1){
        //             $condtion = " (timestamp(start_at) >= '".$formdate." ".$value['start_time']."' AND timestamp(end_at) <= '".$formdate." ".$value['end_time']."')";
        //             $this->db->where($condtion);
        //         }else{
        //             $condtion = " (timestamp(start_at) >= '".$formdate." ".$value['start_time']."' AND timestamp(end_at) <= '".$formdate." ".$value['end_time']."')";
        //             $this->db->or_where($condtion);
        //         }
        //         $i_counter++;
        //     }
        // }else{
        //     $this->db->where("date(start_at)",$formdate);
        //     $this->db->where("date(end_at)",$formdate);
        // }


        $this->db->where("time_span is not null");
        // $this->db->where("time_span >",0);
        $this->db->order_by('start_at','desc');
        if(isset($array_arg['limit'])){
            $this->db->limit($array_arg['limit'], $array_arg['start']);
        }
        $res = $this->db->get("plc_floattable_".$array_arg['resource_id']."_boolean_dashboard");
        // echo $this->db->last_query();exit;
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return array();
        } 
    }

    public function resourceTagBooleanValue($array_arg)
    {
        $this->db->select('*');
        $this->db->where("date_format(start_at, '%Y-%m-%d') =", $array_arg['date']);
        $this->db->where('tag', $array_arg['tag']);
        $this->db->order_by('id','desc');
        $res = $this->db->get("plc_floattable_".$array_arg['resource_id']."_boolean_dashboard");
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return array();
        } 
    }

    public function resourceTagBooleanValueColor($array_arg)
    {
        $this->db->select('*');
        $this->db->where("resource_id", $array_arg['resource_id']);
        $this->db->where("tag_id", $array_arg['tag_id']);
        //$this->db->where("tag_value", $array_arg['status']);
        $this->db->where('deleted_at', '0000-00-00 00:00:00');
        $this->db->order_by('id','desc');
        $res = $this->db->get("tbl_ank_tag_boolean_type");
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return array();
        } 
    }

    public function getLastRowRawTableData($array_arg)
    {
        $this->db->select('*');
        if(isset($array_arg) && $array_arg['date'] != '' && $array_arg['hour'] != '') {
            $this->db->where('date(created_at) =', $array_arg['date']);
            $this->db->where('hour(created_at) =', $array_arg['hour']);
        }

        if(isset($array_arg) && $array_arg['random'] == 1) {
            $this->db->order_by('rand()');
        } else {
            $this->db->order_by('id','desc');    
        }
        
        $this->db->limit(1);
        $res = $this->db->get("plc_floattable_".$array_arg['resource_id']);
        if ($res->num_rows() > 0)
        {
            return $res->row();
        }
        else
        {
            return array();
        } 
    }
    public function getBooleanData($table_name,$formdate,$where_array){
        if($this->db->table_exists($table_name)){
            $this->db->select("*");
            $this->db->from($table_name);
            if(!empty($where_array)){
                $i_counter = 1;
                foreach ($where_array as $key => $value) {
                    if($i_counter == 1){
                        $condtion = " (timestamp(start_at) >= '".$formdate." ".$value['start_time']."' AND timestamp(end_at) <= '".$formdate." ".$value['end_time']."')";
                        $this->db->where($condtion);
                    }else{
                        $condtion = " (timestamp(start_at) >= '".$formdate." ".$value['start_time']."' AND timestamp(end_at) <= '".$formdate." ".$value['end_time']."')";
                        $this->db->or_where($condtion);
                    }
                    $i_counter++;
                }
            }else{
                $this->db->where("date(start_at)",$formdate);
                $this->db->where("date(end_at)",$formdate);
            }
            // $this->db->where("time_span != ","0");
            $res = $this->db->get();
            // echo $this->db->last_query();
            if($res->num_rows() > 0){
                return $res->result();
            }else{
                return false;
            }
        }else{
            return false;
        }
    }
    public function shift_Hours_list($company_id,$shift_id){
        $sql = "select sh.id,ts.shift_id,ts.shift_name,ts.total_hours,ts.company_id,sh.shift_hours,sh.hour_start_time,sh.hour_end_time,sh.remark,(CASE WHEN concat(CURDATE(),' ',sh.hour_start_time) > concat(CURDATE(),' ',sh.hour_end_time) THEN ceil(TIMESTAMPDIFF(SECOND,concat(CURDATE(),' ',sh.hour_start_time) , concat(CURDATE() + interval 1 day,' ',sh.hour_end_time)) / 60) - sh.npa_time  ELSE ceil(TIMESTAMPDIFF(SECOND,concat(CURDATE(),' ',sh.hour_start_time) , concat(CURDATE(),' ',sh.hour_end_time)) / 60) - sh.npa_time END) as MinuteDiff,sh.npa_time,sh.npa_start_Time,sh.npa_end_time from tbl_shift as ts join tbl_shift_hours as sh on sh.shift_id = ts.shift_id where ts.company_id = ".$company_id." and ts.deleted_at = '0000-00-00 00:00:00' and sh.deleted_at = '0000-00-00 00:00:00'";
        if(!empty($shift_id) && $shift_id > 0){
            $sql .= " and ts.shift_id = ".$shift_id;
        }
        $sql .= " order by ts.shift_id,sh.id asc";
        $res = $this->db->query($sql);
        if($res->num_rows() > 0){
            return $res->result();
        }else{
            return false;
        }
    }
    public function shift_currunt_hour($company_id){
        $current_datetime = CURRENT_DATETIME;
        $sql = "select q.* from(select sh.id,ts.shift_id,ts.shift_name,ts.total_hours,ts.company_id,sh.shift_hours,sh.hour_start_time,sh.hour_end_time,sh.remark,(CASE WHEN concat(CURDATE(),' ',sh.hour_start_time) > concat(CURDATE(),' ',sh.hour_end_time) THEN ceil(TIMESTAMPDIFF(SECOND,concat(CURDATE(),' ',sh.hour_start_time) , concat(CURDATE() + interval 1 day,' ',sh.hour_end_time)) / 60) - sh.npa_time  ELSE ceil(TIMESTAMPDIFF(SECOND,concat(CURDATE(),' ',sh.hour_start_time) , concat(CURDATE(),' ',sh.hour_end_time)) / 60) - sh.npa_time END) as MinuteDiff,sh.npa_time,sh.npa_start_Time,sh.npa_end_time,concat(CURDATE(),' ',sh.hour_start_time) as startdate,(CASE WHEN concat(CURDATE(),' ',sh.hour_start_time) > concat(CURDATE(),' ',sh.hour_end_time) THEN concat(CURDATE() + interval 1 day,' ',sh.hour_end_time)ELSE concat(CURDATE(),' ',sh.hour_end_time) END) as  enddate from tbl_shift as ts join tbl_shift_hours as sh on sh.shift_id = ts.shift_id where ts.company_id = ".$company_id." and ts.deleted_at = '0000-00-00 00:00:00' and sh.deleted_at = '0000-00-00 00:00:00' order by sh.id asc) as q WHERE '".$current_datetime."' BETWEEN q.startdate AND q.enddate";
        $res = $this->db->query($sql);
        if($res->num_rows() > 0){
            return $res->row();
        }else{
            return false;
        }
    }
    public function get_shift_data($arg){
        $wh = "";
        if(!empty($arg['shift_id'])){
            $wh = " AND sh.shift_id = ".$arg['shift_id']." ";
        }
        // $res = $this->db->query("SELECT q.hour_id,q.shift_id,q.shift_name,q.hour_start_time,q.hour_end_time,q.npa_time,q.starttime,q.endtime,(ceil(TIMESTAMPDIFF(SECOND, q.starttime, q.endtime) / 60) - q.npa_time) as MinuteDiff FROM (SELECT sh.id AS hour_id,sf.shift_id,sf.shift_name,sh.npa_time,sh.hour_start_time,sh.hour_end_time,(CASE WHEN (SELECT HOUR(start_time) AS start_hour FROM tbl_shift WHERE company_id = ".$arg['company_id']." AND deleted_at = '0000-00-00 00:00:00' ORDER BY shift_id ASC LIMIT 1) > HOUR(sh.hour_start_time) THEN CONCAT(DATE('".$arg['fromdate']."' + INTERVAL 1 DAY ),' ',sh.hour_start_time) ELSE CONCAT(DATE('".$arg['fromdate']."'),' ',sh.hour_start_time) END) AS starttime,(CASE WHEN (SELECT HOUR(st.hour_end_time) AS start_hour FROM tbl_shift_hours AS st WHERE st.shift_id IN(SELECT shift_id FROM tbl_shift WHERE company_id = ".$arg['company_id']." AND deleted_at = '0000-00-00 00:00:00' ORDER BY shift_id ASC) AND st.deleted_at = '0000-00-00 00:00:00' ORDER BY st.id ASC LIMIT 1) > HOUR(sh.hour_end_time) THEN CONCAT(DATE('".$arg['fromdate']."' + INTERVAL 1 DAY ),' ',sh.hour_end_time) ELSE CONCAT(DATE('".$arg['fromdate']."'),' ',sh.hour_end_time) END) AS endtime FROM tbl_shift AS sf JOIN tbl_shift_hours AS sh ON sh.shift_id = sf.shift_id WHERE sf.company_id = ".$arg['company_id']." ".$wh." AND sf.deleted_at = '0000-00-00 00:00:00' AND sh.deleted_at = '0000-00-00 00:00:00' ORDER BY sf.shift_id ASC ) AS q ORDER BY q.hour_id ASC");

        $res = $this->db->query("SELECT mt.hour_id,mt.shift_id,mt.shift_name,mt.hour_start_time,mt.hour_end_time,mt.npa_time,mt.starttime,mt.endtime,(CASE WHEN mt.npa_start_Time != '00:00:00' THEN CONCAT(DATE(mt.starttime),' ',mt.npa_start_Time) ELSE '0000-00-00 00:00:00' END) AS npa_start_time,(CASE WHEN mt.npa_end_time != '00:00:00' THEN CONCAT(DATE(mt.endtime),' ',mt.npa_end_time) ELSE '0000-00-00 00:00:00' END) AS npa_end_time,mt.available_minutes AS MinuteDiff FROM (SELECT q.hour_id,q.shift_id,q.shift_name,q.hour_start_time,q.hour_end_time,q.npa_time,(CASE WHEN q.starttime >= q.endtime THEN CONCAT(q.starttime + INTERVAL -1 DAY) ELSE q.starttime END) AS starttime,q.endtime,q.npa_start_Time,q.npa_end_time,ROUND(((TIMESTAMPDIFF(SECOND,(CASE WHEN q.starttime >= q.endtime THEN CONCAT(q.starttime + INTERVAL -1 DAY) ELSE q.starttime END),q.endtime)) / 60) - q.npa_time) AS available_minutes FROM(SELECT sh.id AS hour_id,sf.shift_id,sf.shift_name,sh.hour_start_time,sh.hour_end_time,sh.npa_time,CASE WHEN sh.hour_start_time >= '00:00:00' AND sh.hour_end_time < (SELECT start_time FROM tbl_shift WHERE company_id = ".$arg['company_id']." ORDER BY shift_id ASC LIMIT 1) THEN CONCAT('".$arg['fromdate']."' + INTERVAL 1 DAY, ' ', sh.hour_start_time) ELSE CONCAT('".$arg['fromdate']."', ' ', sh.hour_start_time) END AS starttime,CASE WHEN sh.hour_end_time >= '00:00:00' AND sh.hour_end_time < (SELECT start_time FROM tbl_shift WHERE company_id = ".$arg['company_id']." ORDER BY shift_id ASC LIMIT 1) THEN CONCAT('".$arg['fromdate']."' + INTERVAL 1 DAY, ' ', sh.hour_end_time)ELSE CONCAT('".$arg['fromdate']."', ' ', sh.hour_end_time) END AS endtime,sh.npa_start_Time,sh.npa_end_time FROM tbl_shift_hours AS sh JOIN tbl_shift AS sf ON sf.shift_id = sh.shift_id WHERE sf.company_id = ".$arg['company_id']." ".$wh." AND sh.deleted_at = '0000-00-00 00:00:00' AND sf.deleted_at = '0000-00-00 00:00:00') AS q) AS mt ORDER BY mt.starttime ASC");

        return $res->num_rows() > 0 ? $res->result() : array();
    }
}
?>