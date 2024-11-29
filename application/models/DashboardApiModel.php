<?php

Class DashboardApiModel extends CI_Model
{
    public function getDashboardTaskDataCount($user_data)
    {
        $user_id = $user_data->user_id;
        $module_id = $user_data->module_id;
        $company_id = $user_data->company_id;
        $site_id = $user_data->site_id;
        $user_role = $user_data->user_role;
        $plant_id = $user_data->plant_id;
        $conditionfield = $user_data->conditionfield;

        $fromdate = $user_data->fromdate;
        $todate = $user_data->todate;

        $datefilter = "";
        if($fromdate !='' && $todate !=''){
            $fromdate = date("Y-m-d",strtotime($fromdate));
            $todate = date("Y-m-d",strtotime($todate));
            $datefilter .= " AND (DATE(ca.created_at) BETWEEN '".$fromdate."' AND '".$todate."')";
        }

        $count_query = "SELECT";

        $total_task= "(SELECT count(ca.audit_id) FROM checksheet_audits ca where ca.ans_option_note = 'NotOk' AND ca.module_id=".$module_id." AND ca.".$conditionfield." = ".$user_id." AND ca.deleted_at='0000-00-00 00:00:00'";
        $total_task .= $datefilter;
        $total_task .= " ) total_task,";

        $total_task_closed = "(SELECT count(ca.audit_id) FROM checksheet_audits ca where ca.ans_option_note = 'NotOk' AND ca.module_id=".$module_id." AND ca.".$conditionfield." = ".$user_id." AND ca.task_status = 2 AND ca.deleted_at='0000-00-00 00:00:00'";
        $total_task_closed .= $datefilter;
        $total_task_closed .= " ) total_task_closed,";

        $total_task_pending = "(SELECT count(ca.audit_id) FROM checksheet_audits ca where ca.ans_option_note = 'NotOk' AND ca.module_id=".$module_id." AND ca.".$conditionfield." = ".$user_id." AND (ca.task_status=0 OR ca.task_status = 1) AND ca.deleted_at='0000-00-00 00:00:00'";
        $total_task_pending .= $datefilter;
        $total_task_pending .= " ) total_task_pending";

        
        $count_query .= $total_task;
        $count_query .= $total_task_closed;
        $count_query .= $total_task_pending;

        $count_res = $this->db->query($count_query);

        if ($count_res->num_rows() > 0) {
            return $count_res->row();
        } else {
            return false;
        }
    }

    public function getChecksheetWiseAuditCount($user_data)
    {
        $this->db->select('COUNT(DISTINCT ca.audit_unique_id) as total_audit,check.checksheet_name')->from("checksheet_audits"." ca")->join("checksheets check", 'ca.checksheet_id = check.checksheet_id');
        
        $this->db->where("ca.user_id",$user_data->user_id);
        $this->db->where("ca.module_id",$user_data->module_id);

        $this->db->where("ca.deleted_at",'0000-00-00 00:00:00');

        if($user_data->fromdate !='' && $user_data->todate !=''){
            $fromdate = date("Y-m-d",strtotime($user_data->fromdate));
            $todate = date("Y-m-d",strtotime($user_data->todate));
            $this->db->where("DATE(ca.created_at) BETWEEN '".$fromdate."' AND '".$todate."'");
        }

        $this->db->group_by("check.checksheet_id");
        $res = $this->db->get("checksheet_audits");

        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return array();
        }
    }
}

?>