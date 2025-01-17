<?php
defined('BASEPATH') OR exit('No direct script access allowed');
 
class AvailUpdateModel extends CI_Model {
    
     public function __construct() {
        parent::__construct();
     }


    public function fetchData() {
        $query = $this->db->order_by('id', 'ASC')->get('view_rm_pull');  
        return $query->result_array();
    }   
 
    public function updateAvail1($id, $avail_1) {
        $this->db->set('avail_1', $avail_1)->where('id', $id)->update('hul_nesa_rm');   
    }
 
}
?

