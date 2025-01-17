<?php
Class MqttSiteFunction extends CI_Model
{
    protected $table_tbl_mould_planning = "tbl_mould_planning";
    protected $table_form_via_form_main_audits = 'form_via_form_main_audits';
    protected $table_form_via_form_main_forms_mqtt_setting = 'form_via_form_main_forms_mqtt_setting';
    
    public function insertData($table, $data1)
    {
        //remove html js tags
        $data = array();
        $exclude_fields = array("flowdata","trigger_condition","form_unique_number");
        foreach ($data1 as $key => $value):
            if($key == "csrf_token"){
                continue;
            }
            if(!in_array($key, $exclude_fields)):
                $value = trim(strip_tags($value));
            endif;
            $data[$key] = $value;
        endforeach;

        $tablename = 'table_'.$table;
        $this->db->set($data);
        $this->db->insert($this->$tablename, $data);
        return $this->db->insert_id();
    }

    public function updateData($table, $id_field_name, $id, $data1)
    {
        //remove html js tags
        $data = array();
        $exclude_fields = array("flowdata","trigger_condition","form_unique_number");
        foreach ($data1 as $key => $value):
            if($key == "csrf_token"){
                continue;
            }
            if(!in_array($key, $exclude_fields)):
                $value = trim(strip_tags($value));
            endif;
            $data[$key] = $value;
        endforeach;
        
        $tablename = 'table_'.$table;
        $this->db->where($id_field_name, $id);
        $this->db->update($this->$tablename, $data);
        return true;
    }





    public function getAuditFormViaFormDetails($array_arg){
 
        $res = $this->db->query("SELECT * FROM form_via_form_main_audits where fvf_main_audit_id = '".$array_arg['fvf_main_audit_id']."'");
        if($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }       
    }

    public function getAuditedFieldDetails($array_arg){
 
        $res = $this->db->query("SELECT * FROM form_via_form_main_audit_answers where fvf_main_audit_id = '".$array_arg['fvf_main_audit_id']."'");
        if($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }       
    }


    public function getEachAnswerFiledDetailForAnAudit($fvf_main_field_id){

        $res = $this->db->query("SELECT `answer` FROM form_via_form_main_audit_answers where fvf_main_field_id = '".$fvf_main_field_id."'");
        if($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }     
    } 

} ?>