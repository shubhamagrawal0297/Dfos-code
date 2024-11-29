<?php 

class OPDModel extends CI_Model
{

	protected $table_departments = 'departments';
    protected $table_user_department_locations = "user_department_locations";
    
	public function getDepartmentList($company_id = 0){
		$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
        $PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
        // echo $PLANT_ID;exit;

        $SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
        $module_id = $this->session->userdata("is_user_logged_in") ['module_id'];

        $this->db->select('dt.*,pl.plant_name');
        $this->db->from($this->table_departments." dt");
        $this->db->join("plants pl", 'dt.plant_id = pl.plant_id');
        $this->db->where("dt.deleted_at","0000-00-00 00:00:00");

        if($user_role == 4){
            $this->db->where("pl.site_id",$SITE_ID);
        }else if($user_role == 5 && !empty($PLANT_ID)){
            $this->db->where("dt.plant_id",$PLANT_ID);
        }else{
            $this->db->where("pl.site_id IN (SELECT site_id FROM sites WHERE company_id = '".$company_id."')");
        }

        if(!empty($module_id) && $module_id > 0){
            $this->db->where("FIND_IN_SET(".$module_id.", dt.area_modules)");
        }

        $this->db->group_by("dt.department_id");
        $this->db->order_by("dt.created_at","DESC");

        $res = $this->db->get($this->table_departments);

        // echo $this->db->last_query();exit;
        
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return false;
        }
	}
    public function viewData($location_id){
        $sql = "SELECT locations.location_id AS location_id,locations.location_name AS location_name,departments.department_id AS department_id,departments.department_name AS department_name,companies.company_id AS company_id,companies.company_name AS company_nameFROM (((opd_patients JOIN locations ON ((opd_patients.location_id = locations.location_id))) JOIN departments ON ((locations.department_id = departments.department_id))) JOIN companies ON ((locations.company_id = companies.company_id))) where locations.location_id = ".$location_id." GROUP BY opd_patients.location_id";
        $res = $this->db->query($sql);

        // echo $this->db->last_query();exit;
        if($res->num_rows() > 0){
            return $res->row();
        }else{
            return array();
        }
    }
    public function getTagList($company_id){
        $this->db->select("*");
        $this->db->from("opd_tags");
        $this->db->where("company_id",$company_id);
        $this->db->where("tag_status","1");
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $res = $this->db->get();
        if($res->num_rows() > 0){
            return $res->result();
        }else{
            return false;
        }
    }
    public function getDoctorList($company_id){
        $this->db->select("*");
        $this->db->from("opd_doctor");
        $this->db->where("company_id",$company_id);
        $this->db->where("doctor_status","1");
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $res = $this->db->get();
        if($res->num_rows() > 0){
            return $res->result();
        }else{
            return false;
        }
    }
    public function getTotalquntity($medicine_id,$stock_flag = '1'){
        $this->db->select_sum("qty");
        $this->db->from("opd_medicine_stock");
        $this->db->where("medicine_id",$medicine_id);
        $this->db->where("stock_flag",$stock_flag);
        $res = $this->db->get();
        if($res->num_rows() > 0){
            return $res->row()->qty;
        }else{
            return false;
        }

    }
    public function patientList($company_id = 0,$search_val = "")
    {
        $this->db->select("pv.company_id,pv.employee_id,pv.created_at,emp.firstname,emp.lastname,emp.employee_id_no");
        $this->db->from("opd_patient_visits as pv");
        $this->db->join("opd_employee as emp","emp.emp_id = pv.employee_id");
        $this->db->where("pv.company_id",$company_id);
        $this->db->where("pv.deleted_at","0000-00-00 00:00:00");
        if(!empty($search_val) && $search_val != ''){
            $this->db->like('emp.employee_id_no', $search_val);
            $this->db->or_like('emp.firstname', $search_val);
            $this->db->or_like('emp.lastname', $search_val);

        }
        $this->db->group_by("pv.employee_id");
        $this->db->order_by("pv.created_at","desc");
        $res = $this->db->get();
        // echo $this->db->last_query();exit;
        // $sql = "select pv.company_id,pv.employee_id,pv.created_at,emp.firstname,emp.lastname,emp.employee_id_no from opd_patient_visits as pv  join opd_employee as emp on emp.emp_id = pv.employee_id where pv.company_id = ".$company_id." and pv.deleted_at = '0000-00-00 00:00:00' group by pv.employee_id order by pv.created_at desc;";
        // $res = $this->db->query($sql);
        if($res->num_rows() > 0){
            return $res->result();
        }else{
            return false;
        }
    }
    public function departmentReportList($department_id = 0, $company_id = 0,$fromdate,$todate){
        $sql = "select emp.emp_id,emp.department_id,emp.company_id,emp.employee_id_no,emp.firstname,emp.lastname,emp.father_name,emp.employee_email,emp.age,emp.gender,emp.blood_group,emp.mobile,emp.profile_picture,emp.emp_grade,emp.emp_lvl,emp.contract_type,emp.designation,emp.height,emp.weight, emp.emp_dob,emp.created_at,pv.tag_ids,pv.medicine_ids,pv.remark,pv.serious_case,
        pv.blood_pressure,pv.created_at from opd_employee as emp join opd_patient_visits as pv on pv.employee_id = emp.emp_id where emp.department_id = ".$department_id." and emp.deleted_at = '0000-00-00 00:00:00' and emp.company_id = ".$company_id;
        if(!empty($fromdate) && !empty($todate)){
            $sql .= " AND DATE(pv.created_at) between '".$fromdate."' AND '".$todate."'";
        }
        // echo $sql;exit();
        $res = $this->db->query($sql);
        if($res->num_rows() > 0){
            return $res->result();
        }else{
            return false;
        }
    }
    public function reportList($company_id = 0,$fromdate,$todate){
        $sql = "select emp.emp_id,emp.department_id,emp.company_id,emp.employee_id_no,emp.firstname,emp.lastname,emp.father_name,emp.employee_email,emp.age,emp.gender,emp.blood_group,emp.mobile,emp.profile_picture,emp.emp_grade,emp.emp_lvl,emp.contract_type,emp.designation,emp.height,emp.weight, emp.emp_dob,emp.created_at,pv.tag_ids,pv.medicine_ids,pv.remark,pv.serious_case,
        pv.blood_pressure,pv.created_at from opd_employee as emp join opd_patient_visits as pv on pv.employee_id = emp.emp_id where pv.deleted_at = '0000-00-00 00:00:00' and emp.company_id = ".$company_id;
        if(!empty($fromdate) && !empty($todate)){
            $sql .= " AND DATE(pv.created_at) between '".$fromdate."' AND '".$todate."'";
        }else{
            $sql .= " AND MONTH(pv.created_at) = '".date('m')."' and YEAR(pv.created_at) = '".date('Y')."'";
        }
        // echo $sql;exit();
        $res = $this->db->query($sql);
        if($res->num_rows() > 0){
            return $res->result();
        }else{
            return false;
        }

    }
    public function getNumOfVisit($array_arg = array()){

        $this->db->select('count(visit_id) as total_visit');
        $this->db->from('opd_patient_visits');
        $this->db->where('company_id',$array_arg['company_id']);
        $this->db->where('MONTH(created_at)',$array_arg['month']);
        $this->db->where('YEAR(created_at)',$array_arg['year']);
        $this->db->where('deleted_at','0000-00-00 00:00:00');
        $res = $this->db->get();
        // echo $this->db->last_query();exit;
        if($res->num_rows() > 0){
            return $res->row()->total_visit;
        }else{
            return false;
        }
    }
    public function getNumOfPatient($array_arg = array()){
        // $this->db->select('count(distinct(e.emp_id)) as total_patient');
        // $this->db->from('opd_employee as e');
        // $this->db->join('opd_patient_visits as v','v.employee_id = e.emp_id');
        // $this->db->where('e.company_id',$array_arg['company_id']);
        // $this->db->where('MONTH(e.created_at)',$array_arg['month']);
        // $this->db->where('YEAR(e.created_at)',$array_arg['year']);
        // $this->db->where('e.deleted_at','0000-00-00 00:00:00');
        // $res = $this->db->get();
        $sql = "select  count(pv.visit_id) as total_serious_case from opd_patient_visits as pv join opd_employee as emp on emp.emp_id = pv.employee_id where MONTH(pv.created_at) = ".$array_arg['month']." and YEAR(pv.created_at) = ".$array_arg['year']." and pv.deleted_at = '0000-00-00 00:00:00' and pv.serious_case = 'Yes' and emp.status = '1' and emp.deleted_at = '0000-00-00 00:00:00' and pv.company_id = ".$array_arg['company_id'];
        $res = $this->db->query($sql);
        // echo $this->db->last_query();exit;
        if($res->num_rows() > 0){
            return $res->row()->total_serious_case;
        }else{
            return false;
        }
    }
    public function getSymptomsVisit($array_arg = array()){
        $sql = "select *,(SELECT count(v.visit_id) as total_visit FROM opd_patient_visits as v where FIND_IN_SET(tag_id, v.tag_ids) and MONTH(created_at) = ".$array_arg['month']." and YEAR(created_at) = ".$array_arg['year'].") as total_visit  from opd_tags where company_id = ".$array_arg['company_id']." and tag_status = '1'  and  deleted_at = '0000-00-00 00:00:00';";
        $res = $this->db->query($sql);
        if($res->num_rows() > 0){
            return $res->result();
        }else{
            return false;
        }
    }
    public function getPatientVisit($array_arg = array()){
        $sql = "select concat(emp.firstname,' ',emp.lastname) as employee_name,emp.employee_id_no,(select department_name from departments where department_id = emp.department_id) as department_name,(select count(ev.visit_id) as total_visit from opd_patient_visits as ev where ev.employee_id = emp.emp_id and MONTH(ev.created_at) = ".$array_arg['month']." and YEAR(ev.created_at) = ".$array_arg['year']." and ev.deleted_at = '0000-00-00 00:00:00') as total_visit from opd_employee as emp join opd_patient_visits as pv on pv.employee_id = emp.emp_id where emp.company_id = ".$array_arg['company_id']." and emp.deleted_at = '0000-00-00 00:00:00' and MONTH(pv.created_at) = ".$array_arg['month']." and YEAR(pv.created_at) = ".$array_arg['year']." group by emp.emp_id order by pv.visit_id desc;";
        $res = $this->db->query($sql);
        if($res->num_rows() > 0){
            return $res->result();
        }else{
            // echo "<pre>";print_r($res->result());exit();
            return false;
        }
    }
    public function getPatientVisitFilterList($array_arg = array()){
        $sql = "select concat(emp.firstname,' ',emp.lastname) as employee_name,emp.employee_id_no,(select department_name from departments where department_id = emp.department_id) as department_name,(select count(ev.visit_id) as total_visit from opd_patient_visits as ev where ev.employee_id = emp.emp_id and DATE(ev.created_at) between '".$array_arg['fromdate']."' and '".$array_arg['todate']."' and ev.deleted_at = '0000-00-00 00:00:00') as total_visit from opd_employee as emp join opd_patient_visits as pv on pv.employee_id = emp.emp_id where emp.company_id = ".$array_arg['company_id']." and emp.deleted_at = '0000-00-00 00:00:00' and DATE(pv.created_at) between '".$array_arg['fromdate']."' and '".$array_arg['todate']."' group by emp.emp_id order by pv.visit_id desc;";
        $res = $this->db->query($sql);
        if($res->num_rows() > 0){
            return $res->result();
        }else{
            // echo "<pre>";print_r($res->result());exit();
            return false;
        }
    }
    public function getDepartmentVisit($array_arg = array()){
        $sql = "select e.emp_id,d.department_id,d.department_name,e.firstname,e.lastname,e.company_id from departments as d join opd_employee as e on e.department_id = d.department_id join opd_patient_visits as pv on pv.department_id = d.department_id where e.company_id = ".$array_arg['company_id']." and MONTH(pv.created_at) = ".$array_arg['month']." and YEAR(pv.created_at) = ".$array_arg['year']." group by d.department_id";
        /*,(select count(v.visit_id) as total_visit from opd_patient_visits as v where MONTH(v.created_at) = ".$array_arg['month']." and YEAR(v.created_at) = ".$array_arg['year']." and v.department_id = d.department_id) as total_visit*/
        $res = $this->db->query($sql);
        // echo $this->db->last_query();exit;
        if($res->num_rows() > 0){
            $dataList = $res->result();
            foreach ($dataList as $key => $row) {
                $where_array = array('emp_id'=>$row->emp_id,'department_id'=>$row->department_id,'month'=>$array_arg['month'],'year'=>$array_arg['year']);
                $dataList[$key]->total_visit = $this->getTotalVisitCount($where_array);
            }
            return $dataList;
            // echo "<pre>";print_r($dataList);exit();
        }else{
            return false;
        }
    }
    public function getTotalVisitCount($where_array){
        $sql = "select count(v.visit_id) as total_visit from opd_patient_visits as v where MONTH(v.created_at) = ".$where_array['month']." and YEAR(v.created_at) = ".$where_array['year']." and v.department_id = ".$where_array['department_id'];
        $res = $this->db->query($sql);
        // echo $this->db->last_query();exit;
        if($res->num_rows() > 0){
            return $res->row()->total_visit;
        }else{
            return false;
        }

    }
    public function getMonthVisit($array_arg = array()){
        $sql = "select count(v.visit_id) as total_visit from opd_patient_visits as v where MONTH(v.created_at) = ".$array_arg['month']." and YEAR(v.created_at) = ".$array_arg['year']." and v.company_id = ".$array_arg['company_id']." and v.deleted_at = '0000-00-00 00:00:00'";
        $res = $this->db->query($sql);
        if($res->num_rows() > 0){
            return $res->row()->total_visit;
        }else{
            return false;
        }
    }
    public function getTotalQuntityConsumed($medicine_id){
        $sql = "select sum(qty) as total_consumption from opd_medicine_stock where medicine_id = ".$medicine_id." and stock_flag = '1'";
        $res = $this->db->query($sql);
        if($res->num_rows() > 0){
            return $res->row()->total_consumption;
        }else{
            return false;
        }
    }
    public function getTotalSumQty($column_name,$fieldname, $id,$table_name,$fieldname2,$id2)
    {
        $this->db->select_sum($column_name);
        $this->db->where($fieldname, $id);
        $this->db->where($fieldname2, $id2);
        //$this->db->where("deleted_at","0000-00-00 00:00:00");
        $res_login = $this->db->get($table_name);
        if ($res_login->num_rows() > 0)
        {
                return $res_login->result();
        }
        else
        {
                return false;
        }
    }
    public function getEmployeeList($company_id,$limit = false){
        $this->db->select("*");
        $this->db->from("opd_employee");
        $this->db->where("company_id",$company_id);

        if(!empty($limit) && $limit != false){
            $this->db->limit(10);
        }
        $this->db->order_by("emp_id","DESC");
        $res = $this->db->get();
        if($res->num_rows() > 0){
            return $res->result();
        }else{
            return false;
        }
    }
}