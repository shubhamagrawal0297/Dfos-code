<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class LoginController extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
    }

    




 
     public function CronController()
      
      {    
           //count rows in table 
           $count = $this->db->query('SELECT * FROM `plc_calculation`');
           
           if($count->num_rows() > 0)
           {    
                $resourceIdArr = array();
                
                $this->db->select('DISTINCT(resource_id)');
                $query = $this->db->get('plc_calculation_temp');
               
               
               foreach($query->result() as $row)
               {
                 $resourceIdArr[] = $row->resource_id;
               } 

                
                $arr = array();
               foreach($resourceIdArr as $record)
               {
                   
                   $end_time = $this->db->select('end_time')
                                         ->where('resource_id',$record)
                                         ->order_by('end_time',"desc")
                                         ->limit(1)->get('plc_calculation')
                                         ->row();
                   
                   $arr[$record] = $end_time->end_time;
               }

              
               
               foreach ($arr as $key => $data) 
                {    
                    
                    $this->db->select('*');
                    $this->db->where('resource_id =', $key);
                    $this->db->where('end_time >', $data);
                    //$this->db->order_by("end_time", "desc");
                       //$this->db->limit(1); 
                    $record_details = $this->db->get('plc_calculation_temp')->result();

                    

                    
                     foreach ($record_details as $record) 
                     {  
                       $dataArr = array(
                                           'resource_id' => $record->resource_id,
                                           'tag_id' => $record->tag_id,
                                           'id' => $record->id,
                                           'start_time' => $record->start_time,
                                           'end_time' => $record->end_time,
                                           'prev_created_at' => $record->prev_created_at,
                                           'tag_value' => $record->tag_value,
                                           'job_number' => $record->job_number,
                                           'material_code' => $record->material_code,
                                           'batch_id' => $record->batch_id,
                                           'max_dia_limit' => $record->max_dia_limit,
                                           'min_dia_limit' => $record->min_dia_limit,
                                           'die_set_point' => $record->die_set_point,
                                           'operator_name' => $record->operator_name,
                                           'remark' => $record->remark,
                                           'created_at' => $record->created_at
                                            
                                         );
                    $this->db->insert('plc_calculation',$dataArr); 
                    //echo $this->db->insert_id();
                 
                  } 
             }
           }
           else
           {    echo "Adding data ...";
                 $query = $this->db->get('plc_calculation_temp');
                 foreach ($query->result() as $row) 
               {  
                  $dataArr = array(
                                       'resource_id' => $row->resource_id,
                                       'tag_id' => $row->tag_id,
                                       'id' => $row->id,
                                       'start_time' => $row->start_time,
                                       'end_time' => $row->end_time,
                                       'prev_created_at' => $row->prev_created_at,
                                       'tag_value' => $row->tag_value,
                                       'job_number' => $row->job_number,
                                       'material_code' => $row->material_code,
                                       'batch_id' => $row->batch_id,
                                       'max_dia_limit' => $row->max_dia_limit,
                                       'min_dia_limit' => $row->min_dia_limit,
                                       'die_set_point' => $row->die_set_point,
                                       'operator_name' => $row->operator_name,
                                       'remark' => $row->remark,
                                       'created_at' => $row->created_at
                                        
                                     );
                  $this->db->insert('plc_calculation',$dataArr);
                }
           }    
        
        }



}

?>