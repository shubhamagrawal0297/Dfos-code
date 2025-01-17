<?php

Class DynamicLabelingNewModel extends CI_Model
{
    /*  GET list of dynamic label
    *   Created By: Vipin
    *   Created At: 19oct2023
    */
    public function dynamicLabel($array_arg){
        //@kiran@14032024-Remove flags labels from these list #AND dl.is_flag = 0
        if($array_arg['label_type'] == 2){  // 1 => website level , 2 => module label
            $columndataQ = $this->db->query("SELECT dl.id,dl.is_on_off,dl.label_name,dl.label_type,dl.label_slug,dlm.web_name,dlm.app_name,dlm.is_column_display,dlm.id as dynamic_label_modulwise_id,dlm.module_id FROM `new_dynamic_label` dl  LEFT JOIN new_dynamic_label_modulwise dlm ON (dl.id = dlm.dynamic_label_id AND dlm.module_id = ".$array_arg['module_id'].") WHERE dl.label_type = '".$array_arg['label_type']."' AND dl.is_flag = 0 ");
        }
        else
        {
            $columndataQ = $this->db->query("SELECT dl.id,dl.is_on_off,dl.label_name,dl.label_type,dl.label_slug,dlm.web_name,dlm.app_name,dlm.is_column_display,dlm.id as dynamic_label_modulwise_id,dlm.module_id FROM `new_dynamic_label` dl  LEFT JOIN new_dynamic_label_modulwise dlm ON (dl.id = dlm.dynamic_label_id AND dlm.company_id = ".$array_arg['company_id']." ) WHERE dl.label_type = '".$array_arg['label_type']."' AND dl.is_flag = 0");

        }
        return $columndata = $columndataQ->num_rows() > 0 ? $columndataQ->result() : array(); 
    }

}

?>