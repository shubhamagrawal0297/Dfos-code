<?php

Class ReportColumnDynamicModel extends CI_Model
{
    public function reportColumns($array_arg){
        // add report_column_type #vipin@31july2023
        $columndataQ = $this->db->query("SELECT rptc.report_column_id,rptc.report_column_name,rptc.report_column_type,rptc.report_name,rptcm.report_column_modulwise_name,rptcm.is_column_dipslay,rptcm.report_column_module_id FROM `report_columns` rptc LEFT JOIN report_column_modulwise rptcm ON (rptc.report_column_id = rptcm.report_column_id AND rptcm.module_id = ".$array_arg['module_id'].") WHERE rptc.report_name = '".$array_arg['report_type']."'");
        return $columndata = $columndataQ->num_rows() > 0 ? $columndataQ->result() : array();
    }

    public function reportColumnsDisplay($array_arg){
        $module_check = "";
        if($array_arg['module_id'])://@kiran@22022024
            $module_check = " AND rptcm.module_id = ".$array_arg['module_id']."";
        endif;
        $columndataQ = $this->db->query("SELECT rptc.report_column_type,IFNULL(rptcm.is_column_dipslay,1) as is_column_dipslay,IFNULL(rptcm.report_column_modulwise_name,rptc.report_column_name) as report_column_name,rptcm.is_column_dipslay as is_display FROM `report_columns` rptc LEFT JOIN report_column_modulwise rptcm ON (rptc.report_column_id = rptcm.report_column_id ".$module_check.") WHERE rptc.report_name = '".$array_arg['report_type']."'");
        return $columndata = $columndataQ->num_rows() > 0 ? $columndataQ->result() : array();
    }

    public function findReportColumnName($columnArray,$columnType){
        $columnArraycolumn = array_column($columnArray, 'report_column_type');
        $column_key = array_search($columnType, $columnArraycolumn);
        $columnNameData = $column_key || $column_key == 0 ? $columnArray[$column_key] : array();
        if(!$columnNameData){
            return (object)array("columnName"=>$columnType,"is_display"=>1);
        }
        return (object)array("columnName"=>$columnNameData->report_column_name,"is_display"=>$columnNameData->is_column_dipslay);
    }
}

?>