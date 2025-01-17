<?php
Class FaqModel extends CI_Model
{
    protected $table_app_faqs = 'app_faqs';

    public function getFaqList($company_id = 0){
        $this->db->select('*');
        $this->db->where('user_id',$company_id);
        $this->db->where('deleted_at','0000-00-00 00:00:00');
        $this->db->order_by('faq_id','DESC');
        $result = $this->db->get($this->table_app_faqs)->result_array();

        return $result;
    }

    function get_column($table)
    {
        $r = array();
        $q = $this->db->query('SHOW COLUMNS FROM ' . $table)->result_array();
        foreach ($q as $key => $value) {
            $r[$value['Field']] = "";
        }
        return $r;
    }
    public function deleteMultiple($ids, $table = '', $key = '', $isHard = true)
    {
        $content = array();
        $content['status'] = 400;
        $condition = $this->db->where("FIND_IN_SET($key,'$ids') !=", 0);
        if ($isHard) {
            $this->db->delete($table);
        } else {
            $this->db->update($table, array('deleted_at' => CURRENT_DATETIME));
        }
        if ($this->db->affected_rows() > 0) {
            $content['status'] = 200;
        }
        return $content;
    }
    public function getFaqListIdWise($faq_id = 0){
        $this->db->select('*');
        $this->db->where('faq_id',$faq_id);
        $this->db->where('deleted_at','0000-00-00 00:00:00');
        $this->db->order_by('faq_id','DESC');
        $result = $this->db->get($this->table_app_faqs)->row_array();
        return $result;
    }
    public function getAllFaqList(){
        $this->db->select('*');
        // $this->db->where('faq_id',$faq_id);
        $this->db->where('deleted_at','0000-00-00 00:00:00');
        $this->db->order_by('faq_id','DESC');
        $result = $this->db->get($this->table_app_faqs)->result();
        return $result;
    }
    
}

?>