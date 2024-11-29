<?php

Class UploadDataModel extends CI_Model
{  

    protected $table_plants = 'users';
    protected $table_iot_uploaded_data_table_test = 'iot_uploaded_data_table_test';
    protected $table_plc_floattable_1 = 'plc_floattable_1';

    public function getTableColumn($table)
    {
        
        $res_login = $this->db->query("SHOW COLUMNS FROM ".$table."");
        if ($res_login->num_rows() > 0)
        {
                return $res_login->result();
        }
        else
        {
                return false;
        }
    }

    public function getTabledata($table)
    {
        
        $this->db->select('*');
        $this->db->where("deleted_at", null);
        $res_login = $this->db->get($table);
        if ($res_login->num_rows() > 0)
        {
                return $res_login->result();
        }
        else
        {
                return false;
        }
    }

    public function insertData($table, $data)
    {   
        if($data)
        {
        $data['created_at'] = CURRENT_DATETIME;
        $this->db->set($data);
        $this->db->insert($table, $data);
        return $this->db->insert_id();
        }
    }

    public function truncateData($table)
    {   
       
        $this->db->truncate($table); 
        
    }

    
    public function createdatatable($table_name,$table_field)
    {   
       $module_id = $this->session->userdata("is_user_logged_in")['module_id'];
       $table = "du_".$module_id."_".$table_name;
       
         $qry = " CREATE TABLE ".$table." ( id INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY";

            foreach ($table_field as $key => $value) {

                $field_type = $value['field_type'];

                if($field_type == 'INT')
                {
                    $size = '11';
                }
                elseif ($field_type == 'VARCHAR')
                {
                    $size = '255';
                }
                elseif($field_type == 'DECIMAL')
                {
                    $size = '10,2';
                }

                if($field_type == 'DATE')
                {   
                    $qry .= " , ".$value['column_name']."  ".$field_type." NOT NULL COMMENT '".$value['comment']."'  ";
                }
                else
                {
                    $qry .= " , ".$value['column_name']."  ".$field_type."(".$size.") DEFAULT NULL COMMENT '".$value['comment']."'  ";
                }

            
            }


            $qry .= ", created_at DATETIME NULL, updated_at DATETIME NULL, deleted_at DATETIME NULL); ";
       
         
         $res = $this->db->query($qry); 

         if ($res)
        {
            return $table;
        }
        else
        {
            return false;
        } 

    }

     public function alterdatatable($table_name,$table_field)
    {   
       $module_id = $this->session->userdata("is_user_logged_in")['module_id'];
       
         $qry = " ALTER TABLE ".$table_name." ";

                $field_type = $table_field['field_type'];

                if($field_type == 'INT')
                {
                    $size = '11';
                }
                elseif ($field_type == 'VARCHAR')
                {
                    $size = '255';
                }
                elseif($field_type == 'DECIMAL')
                {
                    $size = '10,2';
                }

                if($field_type == 'DATE')
                {   
                   
                    $qry .= " ADD ".$table_field['column_name']."  ".$field_type." NOT NULL COMMENT '".$table_field['comment']."' ; ";
                }
                else
                {

                    $qry .= " ADD ".$table_field['column_name']."  ".$field_type."(".$size.") DEFAULT NULL COMMENT '".$table_field['comment']."' ; ";
                }

            
       
         $res = $this->db->query($qry); 

         if ($res)
        {
            return $table_name;
        }
        else
        {
            return false;
        } 

    }


    public function getDatauploadreport($array_arg)
    {   
        $this->db->select('*');
        $this->db->where("deleted_at", null);
        $this->db->where('DATE(created_at) >=',$array_arg['fromdate']);
        $this->db->where('DATE(created_at) <=',$array_arg['todate']);
        $this->db->order_by('created_at','desc');
        $res_login = $this->db->get($array_arg['table_name']);

        //print_r($res_login); die;
        
        if ($res_login->num_rows() > 0)
        {
            return $res_login->result();
        }
        else
        {
            return false;
        }
    }
    
      public function getTableLastData($table)
    {
        $tablename = 'table_'.$table;
        $this->db->order_by('id',"desc");
        $this->db->limit(1);
        $res = $this->db->get($tablename)->row(); 
        return $res;
    }

}

?>