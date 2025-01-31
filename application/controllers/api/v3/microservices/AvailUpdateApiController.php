<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class AvailUpdateApiController extends CI_Controller {
	public function __construct() {
        parent::__construct(); 
        $this->load->database(); 
        $this->truncateTable();  
        $query = $this->db->order_by('rm asc','wk asc','id asc')->get('view_rm_pull');  
        $data['records'] = $query->result_array();
        $rm_avail = [];
        $computed_records = [];
        foreach ($data['records'] as $key => $record) {
            $rm = $record['rm'];
            if (!isset($rm_avail[$rm])) {
                $rm_avail[$rm] = $record['avail'];
            }
            $record['avail_1'] = $rm_avail[$rm];
            $rm_avail[$rm] -= $record['req'];
            $computed_records[] = $record;
 
 
            $insert_arr = array(
                                 "view_id" => $record['id'],
                                 "wk" => $record['wk'],
                                 "fg_code" => $record['fg_code'],
                                 "fg_desc" => $record['fg_desc'],
                                 "rm" => $record['rm'],
                                 "req" => $record['req'],
                                 "avail" => $record['avail'],
                                 "avail_1" => $record['avail_1']
                                );
          $this->db->insert('hul_nesa_rm', $insert_arr);   
        }

        echo "Data Inserted";      
    }

    public function updateAvail1() {
        echo "data"; die;
        $this->truncateTable(); 
        echo "data"; die;
        $data['records'] = $this->AvailUpdateModel->fetchData(); 
        $rm_avail = [];
        $computed_records = [];
        foreach ($data['records'] as $key => $record) {
            $rm = $record['rm'];
            if (!isset($rm_avail[$rm])) {
                $rm_avail[$rm] = $record['avail'];
            }
            $record['avail_1'] = $rm_avail[$rm];
            $rm_avail[$rm] -= $record['req'];
            $computed_records[] = $record;
           // $this->AvailUpdateModel->updateAvail1($record['id'], $record['avail_1']);  
        }
        $data['computed_records'] = $computed_records;         
	//echo "Update completed";
        if (!empty($computed_records)) {
        $this->db->insert_batch('hul_nesa_rm', $computed_records);
        }
        echo "Data Inserted";
    }
 
    public function truncateTable() {
        try {
            $this->db->truncate('hul_nesa_rm');
            echo "Table 'hul_nesa_rm' truncated successfully.";
        } catch (Exception $e) {
            log_message('error', 'Error truncating table hul_nesa_rm: ' . $e->getMessage());
            echo "Error truncating table hul_nesa_rm: " . $e->getMessage();
        }
    }
}
?>
