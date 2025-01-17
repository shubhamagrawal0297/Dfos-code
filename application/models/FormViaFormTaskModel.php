<?php

Class FormViaFormTaskModel extends CI_Model
{
    public function getFvmTaskList($array_arg)
    {
        /*$res = $this->db->query("SELECT GROUP_CONCAT(fvf_main_audit_id) as ids FROM `form_via_form_main_audit_answers` WHERE (task_responsibility_id = ".$array_arg['user_id']." OR FIND_IN_SET('".$array_arg['user_id']."', workflow_userids)) AND is_nc_marked = 1 AND task_status != 2 AND fvf_main_audit_id IN (SELECT fvf_main_audit_id FROM form_via_form_main_audits WHERE deleted_at = '0000-00-00 00:00:00' AND  module_id = ".$array_arg['module_id'].") UNION ALL SELECT GROUP_CONCAT(fvf_sub_audit_id) as ids FROM `form_via_form_sub_audit_answers` WHERE task_responsibility_id = ".$array_arg['user_id']." AND is_nc_marked = 1 AND task_status != 2 AND fvf_sub_audit_id IN (SELECT fvf_sub_audit_id FROM form_via_form_sub_audits WHERE module_id = ".$array_arg['module_id'].")");

        if ($res->num_rows() > 0){
            
            $result = $res->result();

            $data = array();

            if($result[0]->ids){
                $fvf_main_audit_id = $result[0]->ids;
            }

            if($result[1]->ids){
                $fvf_sub_audit_id = $result[1]->ids;
                $maudit = $this->db->query("SELECT GROUP_CONCAT(fvf_main_audit_id) as fvf_main_audit_id  FROM form_via_form_sub_audits WHERE fvf_sub_audit_id IN (".$fvf_sub_audit_id.")");
                if ($maudit->num_rows() > 0){
                    $ids = $maudit->row()->fvf_main_audit_id;
                    if($fvf_main_audit_id){
                        $fvf_main_audit_id .= ",".$ids;
                    }else{
                        $fvf_main_audit_id = $ids;
                    }
                }
            }
            
            if($fvf_main_audit_id){
                $mquery = $this->db->query("SELECT fa.fvf_main_audit_id,fa.fvf_main_form_id,fa.created_at,fvf.fvf_main_form_name,fa.user_id,fvf.approver_users,fvf.fvf_form_main_question,fvf.is_display_resource,fa.resource_id FROM form_via_form_main_audits fa JOIN form_via_form_main_forms fvf ON fa.fvf_main_form_id = fvf.fvf_main_form_id WHERE fa.deleted_at = '0000-00-00 00:00:00' AND fa.fvf_main_audit_id IN (".$fvf_main_audit_id.") GROUP BY fa.fvf_main_audit_id ORDER BY fa.created_at DESC");
                if ($mquery->num_rows() > 0){
                    $data = $mquery->result();
                }
            }

            return $data;

        }else{
            return array();
        }*/

        //14-02-2022 : kiran

        $res = $this->db->query("SELECT distinct fvf_main_audit_id FROM `form_via_form_main_audit_answers` WHERE (task_responsibility_id = ".$array_arg['user_id']." OR FIND_IN_SET('".$array_arg['user_id']."', workflow_userids)) AND is_nc_marked = 1 AND task_status != 2 AND fvf_main_audit_id IN (SELECT fvf_main_audit_id FROM form_via_form_main_audits WHERE deleted_at = '0000-00-00 00:00:00' AND  module_id = ".$array_arg['module_id'].")");
        $resMain = $res->num_rows() > 0 ? $res->result() : array();

        $fvf_main_audit_id = array();
        foreach($resMain as $mainIds){
            $fvf_main_audit_id[] = $mainIds->fvf_main_audit_id;
        }

        $res = $this->db->query("SELECT distinct sa.fvf_main_audit_id FROM `form_via_form_sub_audit_answers` sans JOIN form_via_form_sub_audits sa ON sans.fvf_sub_audit_id = sa.fvf_sub_audit_id WHERE sans.task_responsibility_id = ".$array_arg['user_id']." AND sans.is_nc_marked = 1 AND sans.task_status != 2 AND sa.module_id = ".$array_arg['module_id']." AND sa.deleted_at = '0000-00-00 00:00:00'");
        $resSub = $res->num_rows() > 0 ? $res->result() : array();

        foreach($resSub as $subIds){
            $fvf_main_audit_id[] = $subIds->fvf_main_audit_id;
        }

        $fvf_main_audit_id = is_array($fvf_main_audit_id) ? array_filter(array_unique($fvf_main_audit_id)) : false;

        if(!$fvf_main_audit_id){
            return array();
        }
        
        $fvf_main_audit_id = implode(',',$fvf_main_audit_id);

        $mquery = $this->db->query("SELECT fa.fvf_main_audit_id,fa.fvf_main_form_id,fa.created_at,fvf.fvf_main_form_name,fa.user_id,fvf.approver_users,fvf.fvf_form_main_question,fvf.is_display_resource,fa.resource_id FROM form_via_form_main_audits fa JOIN form_via_form_main_forms fvf ON fa.fvf_main_form_id = fvf.fvf_main_form_id WHERE fa.deleted_at = '0000-00-00 00:00:00' AND fa.is_draft_save = 0 AND fa.nc_id IS NULL AND fa.alarm_notification_id = 0 AND fa.fvf_main_audit_id IN (".$fvf_main_audit_id.") GROUP BY fa.fvf_main_audit_id ORDER BY fa.created_at DESC");
        if ($mquery->num_rows() > 0){
            $data = $mquery->result();
        }

        return $data;
    }
    
    public function getFvmTaskDetail($array_arg)
    {
        $res = $this->db->query("SELECT * FROM ( (SELECT ma.fvf_main_ans_id as id,ma.fvf_main_field_name as question_name,ma.answer,ma.is_nc_marked,ma.nc_remark,ma.answer_remark,ma.task_responsibility_id,ma.task_target_date,ma.task_status,ma.task_completion_date,ma.task_remark,ma.task_submitted_date,ma.created_at,'main_form' as form_type FROM form_via_form_main_audit_answers ma WHERE fvf_main_audit_id = '".$array_arg['fvf_main_audit_id']."' AND (ma.task_responsibility_id = ".$array_arg['user_id']." OR FIND_IN_SET('".$array_arg['user_id']."', ma.workflow_userids))) 
            UNION ALL (SELECT sa.fvf_sub_ans_id as id,sa.fvf_sub_field_name as question_name,sa.answer,sa.is_nc_marked,sa.nc_remark,sa.answer_remark,sa.task_responsibility_id,sa.task_target_date,sa.task_status,sa.task_completion_date,sa.task_remark,sa.task_submitted_date,sa.created_at,'sub_form' as form_type FROM form_via_form_sub_audit_answers sa WHERE fvf_sub_audit_id IN (SELECT fvf_sub_audit_id FROM form_via_form_sub_audits WHERE fvf_main_audit_id = '".$array_arg['fvf_main_audit_id']."') AND sa.task_responsibility_id = '".$array_arg['user_id']."')) results ORDER BY created_at DESC");
        if($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }

    public function getAuditPendingTaskCount($array_arg){
        $res = $this->db->query("SELECT IFNULL(count(*),0) as total_task FROM form_via_form_main_audit_answers WHERE task_status !=2 AND is_nc_marked = 1 AND (task_responsibility_id = ".$array_arg['user_id']." OR FIND_IN_SET('".$array_arg['user_id']."', workflow_userids)) AND fvf_main_audit_id IN (SELECT fvf_main_audit_id FROM form_via_form_main_audits WHERE deleted_at = '0000-00-00 00:00:00' AND  module_id = '".$array_arg['module_id']."')
            UNION ALL
            SELECT IFNULL(count(*),0) as total_task FROM form_via_form_sub_audit_answers WHERE task_status !=2 AND is_nc_marked = 1 AND (task_responsibility_id = ".$array_arg['user_id'].") AND fvf_sub_audit_id IN (SELECT fvf_sub_audit_id FROM form_via_form_sub_audits WHERE module_id = '".$array_arg['module_id']."')
        ");
        if($res->num_rows() > 0){
            $row = $res->result();
            $mainform = $row[0]->total_task;
            $subform = $row[1]->total_task;
            $total = $mainform + $subform;
            return (string) $total;
        }else{
            return "0";
        }
    }

    public function getFvmTaskListDashboard($array_arg) {
        $moduleCondition = 'WHERE deleted_at = "0000-00-00 00:00:00" ';
        if($array_arg['module_id'] != ''){
            $moduleCondition = 'WHERE deleted_at = "0000-00-00 00:00:00" AND module_id = "'.$array_arg['module_id'].'"';
        }

        $res = $this->db->query("SELECT GROUP_CONCAT(fvf_main_audit_id) as ids FROM `form_via_form_main_audit_answers` WHERE (task_responsibility_id = ".$array_arg['user_id']." OR FIND_IN_SET('".$array_arg['user_id']."', workflow_userids)) AND is_nc_marked = 1 AND task_status != 2 AND fvf_main_audit_id IN (SELECT fvf_main_audit_id FROM form_via_form_main_audits ".$moduleCondition.") UNION ALL SELECT GROUP_CONCAT(fvf_sub_audit_id) as ids FROM `form_via_form_sub_audit_answers` WHERE task_responsibility_id = ".$array_arg['user_id']." AND is_nc_marked = 1 AND task_status != 2 AND fvf_sub_audit_id IN (SELECT fvf_sub_audit_id FROM form_via_form_sub_audits ".$moduleCondition.")");

        if ($res->num_rows() > 0) {
            $result = $res->result();

            $data = array();

            if($result[0]->ids){
                $fvf_main_audit_id = $result[0]->ids;
            }

            if($result[1]->ids){
                $fvf_sub_audit_id = $result[1]->ids;
                $maudit = $this->db->query("SELECT GROUP_CONCAT(fvf_main_audit_id) as fvf_main_audit_id  FROM form_via_form_sub_audits WHERE fvf_sub_audit_id IN (".$fvf_sub_audit_id.")");
                if ($maudit->num_rows() > 0){
                    $ids = $maudit->row()->fvf_main_audit_id;
                    if($fvf_main_audit_id){
                        $fvf_main_audit_id .= ",".$ids;
                    }else{
                        $fvf_main_audit_id = $ids;
                    }
                }
            }
            
            if($fvf_main_audit_id){
                $mquery = $this->db->query("SELECT fa.fvf_main_audit_id,fa.fvf_main_form_id,fa.created_at,fvf.fvf_main_form_name,fa.user_id,fvf.approver_users FROM form_via_form_main_audits fa JOIN form_via_form_main_forms fvf ON fa.fvf_main_form_id = fvf.fvf_main_form_id WHERE fa.fvf_main_audit_id IN (".$fvf_main_audit_id.") GROUP BY fa.fvf_main_audit_id ORDER BY fa.created_at DESC");
                if ($mquery->num_rows() > 0){
                    $data = $mquery->result();
                }
            }

            return $data;
        } else{
            return array();
        }
    }

    /*
    @Kiran@27-04-2023
    Main Form NC(Task) List based on login user_id
    */
    public function getMainformTaskListApi($arg){

        $filterquery = "";
        if($arg->filter_status > 0){
            $filterquery .= " AND ans.task_status = ".$arg->filter_status;
        }
        if($arg->form_id){
            $filterquery .= " AND adt.fvf_main_form_id = ".$arg->form_id;
        }

        $isLimitQ = "";
        if(!$arg->is_totaltask):
            $isLimitQ = " LIMIT ".$arg->offset.",".$arg->pagelimit."";
        endif;
        
        $res = $this->db->query("SELECT adt.fvf_main_audit_id,adt.user_id,ans.task_status,adt.created_at,adt.fvf_main_form_id as form_id FROM form_via_form_main_audits adt JOIN
            form_via_form_main_audit_answers ans ON ans.fvf_main_audit_id = adt.fvf_main_audit_id WHERE 
            (ans.task_responsibility_id = ".$arg->user_id." OR FIND_IN_SET(".$arg->user_id.", ans.workflow_userids) ) 
            AND ans.is_nc_marked = 1 ".$filterquery." 
            AND ans.deleted_at = '0000-00-00 00:00:00' AND adt.deleted_at = '0000-00-00 00:00:00' AND adt.module_id = ".$arg->module_id."
            AND adt.is_draft_save = 0 AND adt.nc_id IS NULL GROUP BY adt.fvf_main_audit_id 
            ORDER BY adt.created_at DESC ".$isLimitQ."");
        if(!$res->num_rows() > 0){
            return array();
        }

        $tasks = $res->result();

        if(isset($arg->is_totaltask) && $arg->is_totaltask == 1):
            return count($tasks);
        endif;

        $data = array();
        foreach($tasks as $task):

            $task->task_status_name = $task->task_status == 2 ? 'Completed' : 'Pending';
            
            $formdata = $this->Sitefunction->fetchData("form_via_form_main_forms",array("fvf_main_form_id"=>$task->form_id),"fvf_main_form_name")[0] ?? "";
            $task->form_name = $formdata->fvf_main_form_name ?? "";

            $auditor_data = $this->Sitefunction->fetchData("users",array("user_id"=>$task->user_id),"GROUP_CONCAT(firstname,' ',lastname) as name")[0] ?? "";
            $task->audited_by = $auditor_data->name ?? "";

            $task->form_type = $arg->form_type;

            $data[] = $task;
        endforeach;

        return $data;
    }
    /*
    @Kiran@27-04-2023
    Sub Form NC(Task) List based on login user_id
    */
    public function getSubformTaskListApi($arg){

        $filterquery = "";
        if($arg->filter_status > 0){
            $filterquery .= " AND ans.task_status = ".$arg->filter_status;
        }
        if($arg->form_id){
            $filterquery .= " AND adt.fvf_sub_form_id = ".$arg->form_id;
        }

        $isLimitQ = "";
        if(!$arg->is_totaltask):
            $isLimitQ = " LIMIT ".$arg->offset.",".$arg->pagelimit."";
        endif;
        
        $res = $this->db->query("SELECT adt.fvf_sub_audit_id,adt.fvf_main_audit_id,adt.user_id,ans.task_status,adt.created_at,adt.fvf_sub_form_id as form_id FROM form_via_form_sub_audits adt JOIN
            form_via_form_sub_audit_answers ans ON ans.fvf_sub_audit_id = adt.fvf_sub_audit_id WHERE 
            ans.task_responsibility_id = ".$arg->user_id."
            AND ans.is_nc_marked = 1 ".$filterquery."
            AND ans.deleted_at = '0000-00-00 00:00:00' AND adt.deleted_at = '0000-00-00 00:00:00' AND adt.module_id = ".$arg->module_id."
            ORDER BY adt.created_at DESC ".$isLimitQ." ");
        if(!$res->num_rows() > 0){
            return array();
        }

        $tasks = $res->result();

        if(isset($arg->is_totaltask) && $arg->is_totaltask == 1):
            return count($tasks);
        endif;

        $data = array();
        foreach($tasks as $task):

            $task->task_status_name = $task->task_status == 2 ? 'Completed' : 'Pending';
            
            $formdata = $this->Sitefunction->fetchData("form_via_form_sub_forms",array("fvf_sub_form_id"=>$task->form_id),"fvf_sub_form_name")[0] ?? "";
            $task->form_name = $formdata->fvf_sub_form_name ?? "";

            $auditor_data = $this->Sitefunction->fetchData("users",array("user_id"=>$task->user_id),"GROUP_CONCAT(firstname,' ',lastname) as name")[0] ?? "";
            $task->audited_by = $auditor_data->name ?? "";

            $task->form_type = $arg->form_type;

            $data[] = $task;
        endforeach;

        return $data;
    }

    /*
    @kiran@19-6-2023 Modification:
    -> List only forms with a history of Non-Conformities (NC) that are assigned to the logged-in user.
    -> Sort the list based on the most recent assignment of an NC, with the most recent assigned NC appearing first.
    */
    public function getTaskFormsApi($arg){
         
        /*$fquery = $this->db->query("
        SELECT fvf_main_form_id as form_id,fvf_main_form_name as form_name,'1' as type,created_at FROM form_via_form_main_forms WHERE module_id = ".$arg->module_id." AND deleted_at = '0000-00-00 00:00:00'
        UNION
        SELECT fvf_sub_form_id as form_id,fvf_sub_form_name as form_name,'2' as type,created_at FROM form_via_form_sub_forms WHERE module_id = ".$arg->module_id." AND deleted_at = '0000-00-00 00:00:00'
        ORDER BY created_at DESC
        ");*/
        
        $fquery = $this->db->query("
            SELECT * FROM 
            (
                SELECT form_id, form_name, type, created_at, last_nc_date
                FROM (
                    SELECT fm.fvf_main_form_id AS form_id, fm.fvf_main_form_name AS form_name, '1' AS type, fm.created_at, ans.task_assigned_at AS last_nc_date
                    FROM form_via_form_main_forms AS fm
                    LEFT JOIN form_via_form_main_audit_answers ans ON fm.fvf_main_form_id = ans.fvf_main_form_id
                    WHERE fm.module_id = ".$arg->module_id." AND fm.deleted_at = '0000-00-00 00:00:00' AND ans.is_nc_marked = 1 AND (ans.task_responsibility_id = ".$arg->user_id." OR FIND_IN_SET(".$arg->user_id.", ans.workflow_userids))
                    GROUP BY fm.fvf_main_form_id

                    UNION

                    SELECT fm.fvf_sub_form_id AS form_id, fm.fvf_sub_form_name AS form_name, '2' AS type, fm.created_at, ans.task_assigned_at AS last_nc_date
                    FROM form_via_form_sub_forms AS fm
                    LEFT JOIN form_via_form_sub_audit_answers ans ON fm.fvf_sub_form_id = ans.fvf_sub_form_id
                    WHERE fm.module_id = ".$arg->module_id." AND fm.deleted_at = '0000-00-00 00:00:00' AND ans.is_nc_marked = 1 AND ans.task_responsibility_id = ".$arg->user_id."
                    GROUP BY fm.fvf_sub_form_id
                ) AS derived_data
            ) AS combined_results
            ORDER BY last_nc_date DESC;
        ");
        return $fquery->num_rows() > 0 ? $fquery->result() : "";
    }

    // @maulik@09-05-2024 : get count of secondary audit list
    public function getSecondaryTaskListAPI($arg)
    {
        $this->db->select('
            a.user_id,
            a.fvf_main_audit_id,
            a.fvf_main_form_id,
            a.created_at,
            f.is_display_resource,
            a.resource_id,
            a.sku_id,
            f.fvf_form_main_question,
            a.sku_question,
            f.fvf_main_form_name,
            CONCAT(ur.firstname," ",ur.lastname) as audited_by', false);
        $this->db->from('form_via_form_main_audits a');
        $this->db->join('form_via_form_main_forms f', 'f.fvf_main_form_id = a.fvf_main_form_id');
        $this->db->join('users ur','ur.user_id = a.user_id','LEFT');
        $this->db->join('form_via_form_main_forms sf', 'sf.linked_main_form = f.fvf_main_form_id');
        $this->db->join('form_via_form_main_audits sa', 'sa.linked_mainaudit_id = a.fvf_main_audit_id AND sa.fvf_main_form_id = sf.fvf_main_form_id','LEFT');
        $this->db->join('form_via_form_ifblock_status sts', 'sts.audit_id = a.fvf_main_audit_id AND sts.form_id = sf.fvf_main_form_id','LEFT');
        $this->db->where("a.module_id", $arg->module_id);
        $this->db->where("a.is_secondary_audit", 0);
        $this->db->where("a.deleted_at", '0000-00-00 00:00:00');
        $this->db->where("f.deleted_at", '0000-00-00 00:00:00');
        $this->db->where("sf.deleted_at", '0000-00-00 00:00:00');
        $this->db->where("a.nc_id", NULL);
        $this->db->where("a.is_draft_save",0);
        $this->db->where('sf.fvf_main_form_status',0);
        $this->db->like('sf.assigned_users', $arg->user_id, 'both');

        $this->db->order_by("a.created_at", "desc");
        $this->db->group_by("a.fvf_main_audit_id");
        
        if(!$arg->filter_status || $arg->filter_status == 1):
            
            $this->db->where("sa.fvf_main_audit_id",null);
            $this->db->where("sts.is_terminate",0);
            $this->db->where("sts.is_auditable",1);

            //Match user in ifblock users
            $this->db->group_start();
            $this->db->where('sts.ifblock_users IS NOT NULL');
            $this->db->like('sts.ifblock_users', $arg->user_id, 'both');
            $this->db->or_where('sts.ifblock_users IS NULL');
            $this->db->group_end();

            //@kiran@18032024#ifblockapproval - Approval required main-form - Added condition for sf.is_approval_required and approval_status
            $this->db->group_start();
            $this->db->where('sf.is_approval_required', 0);
            $this->db->or_group_start();
            $this->db->where('sf.is_approval_required', 1);
            $this->db->where('a.approve_status', 1);
            $this->db->group_end();
            $this->db->group_end();
            //End@kiran@#ifblockapproval

        endif;
        
        $res = $this->db->get();
        
        if (!$res->num_rows() > 0) {
            return false;
        }
        $data = $res->result();
        if(isset($arg->is_totaltask) && $arg->is_totaltask == 1):
            return count($data);
        endif;
        return $data;
    }

     // @maulik@09-05-2024 : get count of sub audit list
    public function getSubTaskListApi($arg)
    {
        $this->db->select('
            a.user_id,
            a.fvf_main_audit_id,
            a.fvf_main_form_id,
            a.created_at,
            f.is_display_resource,
            a.resource_id,
            a.sku_id,
            f.fvf_form_main_question,
            a.sku_question,
            f.fvf_main_form_name,
            CONCAT(ur.firstname," ",ur.lastname) as audited_by', false);
        $this->db->from('form_via_form_main_audits a');
        $this->db->join('form_via_form_main_forms f', 'f.fvf_main_form_id = a.fvf_main_form_id');
        $this->db->join('users ur','ur.user_id = a.user_id','LEFT');
        $this->db->join('form_via_form_sub_forms sf', 'sf.fvf_main_form_id = f.fvf_main_form_id');
        $this->db->join('form_via_form_sub_audits sa', 'sa.fvf_main_audit_id = a.fvf_main_audit_id AND sa.fvf_sub_form_id = sf.fvf_sub_form_id','LEFT');
        $this->db->where("a.module_id", $arg->module_id);
        $this->db->where("a.is_secondary_audit", 0);
        $this->db->where("a.deleted_at", '0000-00-00 00:00:00');
        $this->db->where("f.deleted_at", '0000-00-00 00:00:00');
        $this->db->where("a.nc_id", NULL);
        $this->db->where("a.is_draft_save",0);
        $this->db->like('sf.assigned_users', $arg->user_id, 'both');


        if(!$arg->filter_status || $arg->filter_status == 1):
            $this->db->where("sa.fvf_sub_audit_id",null);
        endif;
        if($arg->filter_status == 2):
            $this->db->where("sa.fvf_sub_audit_id !=",null);
        endif;


        $this->db->order_by("a.created_at", "desc");

        if ($arg->offset !== '') {
            $this->db->limit($arg->pagelimit, $arg->offset);
        }

        $this->db->group_by('a.fvf_main_audit_id');

        $res = $this->db->get();

        if (!$res->num_rows() > 0) {
            return false;
        }

        $data = $res->result();
        if(isset($arg->is_totaltask) && $arg->is_totaltask == 1):
            return count($data);
        endif;
        return $data;
    }

    // @maulik@09-05-2024 : get count of approval audit list
    public function auditsTaskApprovalList($arg)
    {
        $this->db->select('
            a.user_id,
            a.fvf_main_audit_id,
            a.fvf_main_form_id,
            a.created_at as audit_date,
            f.is_display_resource,
            a.resource_id,
            a.sku_id,
            f.fvf_form_main_question,
            a.sku_question,
            a.approval_type,
            a.approve_status,
            (
                CASE 
                WHEN a.approve_status = 0 THEN "Pending" 
                WHEN a.approve_status = 1 THEN "Approved" 
                ELSE "Rejected" 
                END
            ) as approve_status_name,
            (CASE WHEN a.approved_at !="0000-00-00" THEN DATE(a.approved_at) ELSE "" END) as approve_date,
            f.fvf_main_form_name,
            CONCAT(ur.firstname," ",ur.lastname) as audited_by,CASE WHEN a.approver_id !=0 THEN CONCAT(ar.firstname," ",ar.lastname) ELSE "" END as approved_by,a.approver_remark', false);
        $this->db->from('form_via_form_main_audits a');
        $this->db->join('form_via_form_main_forms f', 'f.fvf_main_form_id = a.fvf_main_form_id');
        $this->db->join('users ur', 'ur.user_id = a.user_id', 'LEFT');
        $this->db->join('users ar', 'ar.user_id = a.approver_id', 'LEFT');
        $this->db->where("a.module_id", $arg->module_id);
        $this->db->where("a.deleted_at", '0000-00-00 00:00:00');
        $this->db->where("a.nc_id", NULL);
        $this->db->where("a.is_draft_save", 0);


        $this->db->order_by("a.created_at", "desc");

        if (!$arg->filter_status || $arg->filter_status == 1) { //Pending
            $this->db->where("a.approve_status", 0);
            $this->db->where("
                (a.area_id > 0 AND a.area_id IN (SELECT area_id FROM user_areas WHERE user_id = {$arg->user_id}) 
                OR FIND_IN_SET({$arg->user_id}, f.approver_users) 
                OR FIND_IN_SET({$arg->user_id}, (
                    SELECT approver_id 
                    FROM form_via_form_main_approvers 
                    WHERE form_id = a.fvf_main_form_id AND deleted_at = '0000-00-00 00:00:00' AND approver_id NOT IN (
                        SELECT approver_id 
                        FROM form_via_form_main_audit_approvers 
                        WHERE audit_id = a.fvf_main_audit_id
                    )
                    ORDER BY seq_no ASC LIMIT 1
                ))
            )");
        }

        if ($arg->offset !== '') {
            $this->db->limit($arg->pagelimit, $arg->offset);
        }

        $res = $this->db->get();

        if (!$res->num_rows() > 0) {
            return false;
        }

        $data = $res->result();
        if(isset($arg->is_totaltask) && $arg->is_totaltask == 1):
            return count($data);
        endif;
        return $data;
    }

    // @maulik@09-05-2024 : get count of approval mc audit list
    public function ncAuditApprovalList($arg)
    {
        $this->db->select('
            ans.user_id,
            ans.fvf_main_ans_id,
            ans.fvf_main_audit_id,
            ans.fvf_main_form_id,
            ans.task_responsibility_id,
            ans.fvf_main_field_name,
            ans.answer,
            ans.created_at,
            ans.task_status,
            f.is_display_resource,
            a.resource_id,
            a.sku_id,
            f.fvf_form_main_question,
            a.sku_question,
            IFNULL(nca.nc_approve_status,0) as nc_approve_status,
            f.fvf_main_form_name,
            CONCAT(ur.firstname," ",ur.lastname) as audited_by');
        $this->db->from('form_via_form_main_audit_answers ans');
        $this->db->join('form_via_form_main_audits a', 'a.fvf_main_audit_id = ans.fvf_main_audit_id');
        $this->db->join('form_via_form_main_forms f', 'f.fvf_main_form_id = ans.fvf_main_form_id');
        $this->db->join('users ur','ur.user_id = ans.user_id','LEFT');
        $this->db->join('form_via_form_nc_approvers nca', 'nca.fvf_main_ans_id = ans.fvf_main_ans_id', 'LEFT');
        $this->db->where('f.module_id',$arg->module_id);
        $this->db->where('IFNULL(ans.is_nc_hold, 0) !=',1);
        $this->db->where('ans.task_status',2);
        
        
        if($arg->filter_status == 1)://Pending//3 as Returned
            $this->db->where('(nca.fvf_main_ans_id IS NULL)', null, false);
        endif;

        $this->db->where('ans.is_nc_marked',1);
        $this->db->like('f.fvf_nc_approvers', $arg->user_id, 'both');
        $this->db->where("ans.deleted_at", '0000-00-00 00:00:00');
        $this->db->where("f.deleted_at", '0000-00-00 00:00:00');
        
        $this->db->order_by("ans.created_at", "desc");
        
        if ($arg->offset !== '') {
            $this->db->limit($arg->pagelimit, $arg->offset);
        }

        $res = $this->db->get();
        
        if (!$res->num_rows() > 0) {
            return false;
        }

        $data = $res->result();
        if(isset($arg->is_totaltask) && $arg->is_totaltask == 1):
            return count($data);
        endif;
        return $data;
    }
}

?>