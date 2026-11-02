<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class IOTDataTransferController extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        ini_set('display_errors', '1');
        error_reporting(E_ALL);
        $this->load->model('User');
        $this->load->model('Sitefunction');
        $this->load->model('NotificationModel');
        $this->load->model('EmailModel');
        $this->load->model('IOTModel');
        $this->load->model('SitefunctionIot');
    }

    // PICL Data Transfer function 
    public function rowDataTransfer(){
        $company_id = $this->input->get("company_id");
        $selected_date = $this->input->get("todate");
        $quarter_type = $this->input->get("quarter");
        if(!$company_id){
            echo "Company Id Required!";
            return false;
        }

        $resources_array = array(
            array("resource_id"=>16890,"floor_name"=>"BASEMENT","panel_name"=>"UTILITY ENERGY CONTROL PANEL","device_name"=>"DEVICE-01"),
            array("resource_id"=>16891,"floor_name"=>"BASEMENT","panel_name"=>"UTILITY ENERGY CONTROL PANEL","device_name"=>"DEVICE-02"),
            array("resource_id"=>16892,"floor_name"=>"BASEMENT","panel_name"=>"UTILITY ENERGY CONTROL PANEL","device_name"=>"DEVICE-03"),
            array("resource_id"=>16893,"floor_name"=>"BASEMENT","panel_name"=>"UTILITY ENERGY CONTROL PANEL","device_name"=>"DEVICE-04"),
            array("resource_id"=>16894,"floor_name"=>"BASEMENT","panel_name"=>"UTILITY ENERGY CONTROL PANEL","device_name"=>"DEVICE-05"),
            array("resource_id"=>16895,"floor_name"=>"BASEMENT","panel_name"=>"UTILITY ENERGY CONTROL PANEL","device_name"=>"DEVICE-06"),
            array("resource_id"=>16896,"floor_name"=>"BASEMENT","panel_name"=>"UTILITY ENERGY CONTROL PANEL","device_name"=>"DEVICE-07"),
            array("resource_id"=>16897,"floor_name"=>"BASEMENT","panel_name"=>"UTILITY ENERGY CONTROL PANEL","device_name"=>"DEVICE-08"),
            array("resource_id"=>16898,"floor_name"=>"BASEMENT","panel_name"=>"UTILITY ENERGY CONTROL PANEL","device_name"=>"DEVICE-09"),
            array("resource_id"=>16899,"floor_name"=>"BASEMENT","panel_name"=>"MAIN LT CONTROL PANEL","device_name"=>"DEVICE-01"),
            array("resource_id"=>16900,"floor_name"=>"BASEMENT","panel_name"=>"MAIN LT CONTROL PANEL","device_name"=>"DEVICE-02"),
            array("resource_id"=>16901,"floor_name"=>"BASEMENT","panel_name"=>"MAIN LT CONTROL PANEL","device_name"=>"DEVICE-03"),
            array("resource_id"=>16902,"floor_name"=>"BASEMENT","panel_name"=>"MAIN LT CONTROL PANEL","device_name"=>"DEVICE-04"),
            array("resource_id"=>16903,"floor_name"=>"BASEMENT","panel_name"=>"MAIN LT CONTROL PANEL","device_name"=>"DEVICE-05"),
            array("resource_id"=>16904,"floor_name"=>"BASEMENT","panel_name"=>"MAIN LT CONTROL PANEL","device_name"=>"DEVICE-06"),
            array("resource_id"=>16905,"floor_name"=>"BASEMENT","panel_name"=>"MAIN LT CONTROL PANEL","device_name"=>"DEVICE-07"),
            array("resource_id"=>16906,"floor_name"=>"BASEMENT","panel_name"=>"MAIN LT CONTROL PANEL","device_name"=>"DEVICE-08"),
            array("resource_id"=>16907,"floor_name"=>"BASEMENT","panel_name"=>"MAIN LT CONTROL PANEL","device_name"=>"DEVICE-09"),
            array("resource_id"=>16908,"floor_name"=>"BASEMENT","panel_name"=>"MAIN LT CONTROL PANEL","device_name"=>"DEVICE-10"),
            array("resource_id"=>16909,"floor_name"=>"BASEMENT","panel_name"=>"MAIN LT CONTROL PANEL","device_name"=>"DEVICE-11"),
            array("resource_id"=>16910,"floor_name"=>"BASEMENT","panel_name"=>"MAIN LT CONTROL PANEL","device_name"=>"DEVICE-12"),
            array("resource_id"=>16911,"floor_name"=>"BASEMENT","panel_name"=>"MAIN LT CONTROL PANEL","device_name"=>"DEVICE-13"),
            array("resource_id"=>16912,"floor_name"=>"BASEMENT","panel_name"=>"MAIN LT CONTROL PANEL","device_name"=>"DEVICE-14"),
            array("resource_id"=>16913,"floor_name"=>"BASEMENT","panel_name"=>"MAIN LT CONTROL PANEL","device_name"=>"DEVICE-15"),
            array("resource_id"=>16914,"floor_name"=>"BASEMENT","panel_name"=>"MAIN LT CONTROL PANEL","device_name"=>"DEVICE-16"),
            array("resource_id"=>16915,"floor_name"=>"BASEMENT","panel_name"=>"MAIN LT CONTROL PANEL","device_name"=>"DEVICE-17"),
            array("resource_id"=>16916,"floor_name"=>"BASEMENT","panel_name"=>"MAIN LT CONTROL PANEL","device_name"=>"DEVICE-18"),
            array("resource_id"=>16917,"floor_name"=>"BASEMENT","panel_name"=>"MAIN LT CONTROL PANEL","device_name"=>"DEVICE-19"),
            array("resource_id"=>16918,"floor_name"=>"BASEMENT","panel_name"=>"MAIN LT CONTROL PANEL","device_name"=>"DEVICE-20"),
            array("resource_id"=>16862,"floor_name"=>"UPPER GROUND FLOOR","panel_name"=>"OVEN ENERGY CONTROL PANEL","device_name"=>"DEVICE-01"),
            array("resource_id"=>16863,"floor_name"=>"UPPER GROUND FLOOR","panel_name"=>"OVEN ENERGY CONTROL PANEL","device_name"=>"DEVICE-02"),
            array("resource_id"=>16864,"floor_name"=>"UPPER GROUND FLOOR","panel_name"=>"OVEN ENERGY CONTROL PANEL","device_name"=>"DEVICE-03"),
            array("resource_id"=>16865,"floor_name"=>"UPPER GROUND FLOOR","panel_name"=>"OVEN ENERGY CONTROL PANEL","device_name"=>"DEVICE-04"),
            array("resource_id"=>16866,"floor_name"=>"UPPER GROUND FLOOR","panel_name"=>"OVEN ENERGY CONTROL PANEL","device_name"=>"DEVICE-05"),
            array("resource_id"=>16867,"floor_name"=>"UPPER GROUND FLOOR","panel_name"=>"OVEN ENERGY CONTROL PANEL","device_name"=>"DEVICE-06"),
            array("resource_id"=>16868,"floor_name"=>"UPPER GROUND FLOOR","panel_name"=>"OVEN ENERGY CONTROL PANEL","device_name"=>"DEVICE-07"),
            array("resource_id"=>16869,"floor_name"=>"UPPER GROUND FLOOR","panel_name"=>"OVEN ENERGY CONTROL PANEL","device_name"=>"DEVICE-08"),
            array("resource_id"=>16870,"floor_name"=>"UPPER GROUND FLOOR","panel_name"=>"OVEN ENERGY CONTROL PANEL","device_name"=>"DEVICE-09"),
            array("resource_id"=>16871,"floor_name"=>"UPPER GROUND FLOOR","panel_name"=>"OVEN ENERGY CONTROL PANEL","device_name"=>"DEVICE-10"),
            array("resource_id"=>16872,"floor_name"=>"UPPER GROUND FLOOR","panel_name"=>"OVEN ENERGY CONTROL PANEL","device_name"=>"DEVICE-11"),
            array("resource_id"=>16873,"floor_name"=>"UPPER GROUND FLOOR","panel_name"=>"OVEN ENERGY CONTROL PANEL","device_name"=>"DEVICE-12"),
            array("resource_id"=>16874,"floor_name"=>"UPPER GROUND FLOOR","panel_name"=>"WINDING AND ASSEMBLY ENERGY CONTROL PANEL","device_name"=>"DEVICE-01"),
            array("resource_id"=>16875,"floor_name"=>"UPPER GROUND FLOOR","panel_name"=>"WINDING AND ASSEMBLY ENERGY CONTROL PANEL","device_name"=>"DEVICE-02"),
            array("resource_id"=>16876,"floor_name"=>"UPPER GROUND FLOOR","panel_name"=>"WINDING AND ASSEMBLY ENERGY CONTROL PANEL","device_name"=>"DEVICE-03"),
            array("resource_id"=>16877,"floor_name"=>"UPPER GROUND FLOOR","panel_name"=>"WINDING AND ASSEMBLY ENERGY CONTROL PANEL","device_name"=>"DEVICE-04"),
            array("resource_id"=>16878,"floor_name"=>"UPPER GROUND FLOOR","panel_name"=>"WINDING AND ASSEMBLY ENERGY CONTROL PANEL","device_name"=>"DEVICE-05"),
            array("resource_id"=>16879,"floor_name"=>"UPPER GROUND FLOOR","panel_name"=>"WINDING AND ASSEMBLY ENERGY CONTROL PANEL","device_name"=>"DEVICE-06"),
            array("resource_id"=>16880,"floor_name"=>"UPPER GROUND FLOOR","panel_name"=>"WINDING AND ASSEMBLY ENERGY CONTROL PANEL","device_name"=>"DEVICE-07"),
            array("resource_id"=>16881,"floor_name"=>"UPPER GROUND FLOOR","panel_name"=>"WINDING AND ASSEMBLY ENERGY CONTROL PANEL","device_name"=>"DEVICE-08"),
            array("resource_id"=>16882,"floor_name"=>"UPPER GROUND FLOOR","panel_name"=>"WINDING AND ASSEMBLY ENERGY CONTROL PANEL","device_name"=>"DEVICE-09"),
            array("resource_id"=>16883,"floor_name"=>"UPPER GROUND FLOOR","panel_name"=>"WINDING AND ASSEMBLY ENERGY CONTROL PANEL","device_name"=>"DEVICE-10"),
            array("resource_id"=>16884,"floor_name"=>"UPPER GROUND FLOOR","panel_name"=>"WINDING AND ASSEMBLY ENERGY CONTROL PANEL","device_name"=>"DEVICE-11"),
            array("resource_id"=>16885,"floor_name"=>"UPPER GROUND FLOOR","panel_name"=>"WINDING AND ASSEMBLY ENERGY CONTROL PANEL","device_name"=>"DEVICE-12"),
            array("resource_id"=>16886,"floor_name"=>"UPPER GROUND FLOOR","panel_name"=>"WINDING AND ASSEMBLY ENERGY CONTROL PANEL","device_name"=>"DEVICE-13"),
            array("resource_id"=>16887,"floor_name"=>"UPPER GROUND FLOOR","panel_name"=>"WINDING AND ASSEMBLY ENERGY CONTROL PANEL","device_name"=>"DEVICE-14"),
            array("resource_id"=>16888,"floor_name"=>"UPPER GROUND FLOOR","panel_name"=>"WINDING AND ASSEMBLY ENERGY CONTROL PANEL","device_name"=>"DEVICE-15"),
            array("resource_id"=>16889,"floor_name"=>"UPPER GROUND FLOOR","panel_name"=>"WINDING AND ASSEMBLY ENERGY CONTROL PANEL","device_name"=>"DEVICE-16"),
            array("resource_id"=>16825,"floor_name"=>"FIRST FLOOR","panel_name"=>"OVEN ENERGY CONTROL PANEL","device_name"=>"DEVICE-01"),
            array("resource_id"=>16826,"floor_name"=>"FIRST FLOOR","panel_name"=>"OVEN ENERGY CONTROL PANEL","device_name"=>"DEVICE-02"),
            array("resource_id"=>16827,"floor_name"=>"FIRST FLOOR","panel_name"=>"OVEN ENERGY CONTROL PANEL","device_name"=>"DEVICE-03"),
            array("resource_id"=>16828,"floor_name"=>"FIRST FLOOR","panel_name"=>"OVEN ENERGY CONTROL PANEL","device_name"=>"DEVICE-04"),
            array("resource_id"=>16829,"floor_name"=>"FIRST FLOOR","panel_name"=>"OVEN ENERGY CONTROL PANEL","device_name"=>"DEVICE-05"),
            array("resource_id"=>16830,"floor_name"=>"FIRST FLOOR","panel_name"=>"OVEN ENERGY CONTROL PANEL","device_name"=>"DEVICE-06"),
            array("resource_id"=>16831,"floor_name"=>"FIRST FLOOR","panel_name"=>"OVEN ENERGY CONTROL PANEL","device_name"=>"DEVICE-07"),
            array("resource_id"=>16832,"floor_name"=>"FIRST FLOOR","panel_name"=>"OVEN ENERGY CONTROL PANEL","device_name"=>"DEVICE-08"),
            array("resource_id"=>16833,"floor_name"=>"FIRST FLOOR","panel_name"=>"OVEN ENERGY CONTROL PANEL","device_name"=>"DEVICE-09"),
            array("resource_id"=>16834,"floor_name"=>"FIRST FLOOR","panel_name"=>"OVEN ENERGY CONTROL PANEL","device_name"=>"DEVICE-10"),
            array("resource_id"=>16835,"floor_name"=>"FIRST FLOOR","panel_name"=>"OVEN ENERGY CONTROL PANEL","device_name"=>"DEVICE-11"),
            array("resource_id"=>16836,"floor_name"=>"FIRST FLOOR","panel_name"=>"OVEN ENERGY CONTROL PANEL","device_name"=>"DEVICE-12"),
            array("resource_id"=>16837,"floor_name"=>"FIRST FLOOR","panel_name"=>"BLDC ENERGY CONTROL PANEL","device_name"=>"DEVICE-01"),
            array("resource_id"=>16838,"floor_name"=>"FIRST FLOOR","panel_name"=>"BLDC ENERGY CONTROL PANEL","device_name"=>"DEVICE-02"),
            array("resource_id"=>16839,"floor_name"=>"FIRST FLOOR","panel_name"=>"BLDC ENERGY CONTROL PANEL","device_name"=>"DEVICE-03"),
            array("resource_id"=>16840,"floor_name"=>"FIRST FLOOR","panel_name"=>"BLDC ENERGY CONTROL PANEL","device_name"=>"DEVICE-04"),
            array("resource_id"=>16841,"floor_name"=>"FIRST FLOOR","panel_name"=>"BLDC ENERGY CONTROL PANEL","device_name"=>"DEVICE-05"),
            array("resource_id"=>16842,"floor_name"=>"FIRST FLOOR","panel_name"=>"BLDC ENERGY CONTROL PANEL","device_name"=>"DEVICE-06"),
            array("resource_id"=>16843,"floor_name"=>"FIRST FLOOR","panel_name"=>"BLDC ENERGY CONTROL PANEL","device_name"=>"DEVICE-07"),
            array("resource_id"=>16844,"floor_name"=>"FIRST FLOOR","panel_name"=>"BLDC ENERGY CONTROL PANEL","device_name"=>"DEVICE-08"),
            array("resource_id"=>16845,"floor_name"=>"FIRST FLOOR","panel_name"=>"BLDC ENERGY CONTROL PANEL","device_name"=>"DEVICE-09"),
            array("resource_id"=>16846,"floor_name"=>"FIRST FLOOR","panel_name"=>"BLDC ENERGY CONTROL PANEL","device_name"=>"DEVICE-10"),
            array("resource_id"=>16847,"floor_name"=>"FIRST FLOOR","panel_name"=>"BLDC ENERGY CONTROL PANEL","device_name"=>"DEVICE-11"),
            array("resource_id"=>16848,"floor_name"=>"FIRST FLOOR","panel_name"=>"BLDC ENERGY CONTROL PANEL","device_name"=>"DEVICE-12"),
            array("resource_id"=>16849,"floor_name"=>"FIRST FLOOR","panel_name"=>"BLDC ENERGY CONTROL PANEL","device_name"=>"DEVICE-13"),
            array("resource_id"=>16850,"floor_name"=>"FIRST FLOOR","panel_name"=>"BLDC ENERGY CONTROL PANEL","device_name"=>"DEVICE-14"),
            array("resource_id"=>16851,"floor_name"=>"FIRST FLOOR","panel_name"=>"BLDC ENERGY CONTROL PANEL","device_name"=>"DEVICE-15"),
            array("resource_id"=>16852,"floor_name"=>"FIRST FLOOR","panel_name"=>"BLDC ENERGY CONTROL PANEL","device_name"=>"DEVICE-16"),
            array("resource_id"=>16853,"floor_name"=>"FIRST FLOOR","panel_name"=>"R & D AREA ENERGY CONTROL PANEL","device_name"=>"DEVICE-01"),
            array("resource_id"=>16854,"floor_name"=>"FIRST FLOOR","panel_name"=>"R & D AREA ENERGY CONTROL PANEL","device_name"=>"DEVICE-02"),
            array("resource_id"=>16855,"floor_name"=>"FIRST FLOOR","panel_name"=>"R & D AREA ENERGY CONTROL PANEL","device_name"=>"DEVICE-03"),
            array("resource_id"=>16856,"floor_name"=>"FIRST FLOOR","panel_name"=>"R & D AREA ENERGY CONTROL PANEL","device_name"=>"DEVICE-04"),
            array("resource_id"=>16857,"floor_name"=>"FIRST FLOOR","panel_name"=>"R & D AREA ENERGY CONTROL PANEL","device_name"=>"DEVICE-05"),
            array("resource_id"=>16858,"floor_name"=>"FIRST FLOOR","panel_name"=>"R & D AREA ENERGY CONTROL PANEL","device_name"=>"DEVICE-06"),
            array("resource_id"=>16859,"floor_name"=>"FIRST FLOOR","panel_name"=>"R & D AREA ENERGY CONTROL PANEL","device_name"=>"DEVICE-07"),
            array("resource_id"=>16860,"floor_name"=>"FIRST FLOOR","panel_name"=>"R & D AREA ENERGY CONTROL PANEL","device_name"=>"DEVICE-08"),
            array("resource_id"=>16861,"floor_name"=>"FIRST FLOOR","panel_name"=>"R & D AREA ENERGY CONTROL PANEL","device_name"=>"DEVICE-09"),
        );

        $today = !empty($selected_date) ? $selected_date : date('Y-m-d');
        $shiftdays = $this->SitefunctionIot->get_id_wise_shift($company_id,"asc");
        $startTimett = !empty($shiftdays->start_time) ? $shiftdays->start_time : '00:00:00';
        $shiftstarttime = $today.' '.$startTimett;

        // $checkToday = strtotime(CURRENT_DATETIME);
        $checkToday = strtotime(CURRENT_DATETIME." -1 hours");
        if(strtotime($shiftstarttime) <= $checkToday){
            $fromdate = date('Y-m-d',strtotime($today));
            // $fromdate = date('Y-m-d');
        }else{
            $fromdate = date('Y-m-d',strtotime('-1 days'));
        }

        $shift_data = $this->SitefunctionIot->get_shift_hours($company_id,$fromdate); // shift hour list
        $insert_array = array();
        $error = "";
        foreach($shift_data as $key => $value){
            $starttime = $value->starttime ?? '';
            $endtime = $value->endtime ?? '';
            $next_hour_start = date("Y-m-d H:i:s",strtotime($endtime." +1 hours"));
            if(strtotime($endtime) < strtotime(CURRENT_DATETIME)) {
                foreach ($resources_array as $key => $row) {
                    $arg_array = array("DATE(report_date)"=>$fromdate,"starttime" => $starttime,"endtime"=>$endtime);
                    $check_already = $this->SitefunctionIot->get_data_by_id("tbl_picl_energy_module_data","resource_id",$row['resource_id'],"*",$arg_array);
                    if(!empty($check_already) && count($check_already) > 0) {
                        continue;
                    }
                    
                    // row table 
                    if($quarter_type){
                        $year = date('Y',strtotime($fromdate));
                        $row_table = "plc_floattable_".$row['resource_id']."_".$quarter_type."_".$year;
                        if(!$this->db->table_exists($row_table)){
                            $row_table = "plc_floattable_".$row['resource_id'];
                        }
                    }else{
                        $row_table = "plc_floattable_".$row['resource_id'];
                    }
                    // echo $row_table;exit;
                    // KW tag
                    $kw_tag = $this->db->query("SELECT CONCAT('tag',tag_id) AS kw_tag FROM ank_tags WHERE resource_id = ".$row['resource_id']." AND tag_type = 'KW' AND deleted_at = '0000-00-00 00:00:00';")->row()->kw_tag ?? '';
                    $kw_sum = 0;
                    if($kw_tag != "") {
                        if ($this->db->field_exists($kw_tag, $row_table)) {
                            $kw_sum = $this->db->query("SELECT ROUND(SUM(".$kw_tag."),2) AS wk_sum FROM ".$row_table." WHERE created_at BETWEEN '".$starttime."' AND '".$endtime."'")->row()->wk_sum ?? 0;
                        }else{
                            $error .= "Column ".kw_tag." does not exist in ".$row_table."<br>";
                        }

                    }
        
                    // KWH tag
                    $kwh_tag = $this->db->query("SELECT CONCAT('tag',tag_id) AS kwh_tag FROM ank_tags WHERE resource_id = ".$row['resource_id']." AND tag_type = 'KWH' AND deleted_at = '0000-00-00 00:00:00';")->row()->kwh_tag ?? '';
                    $kwhFirstValue = 0;
                    $kwhLastValue = 0;
                    if($kwh_tag != '') {
                        if ($this->db->field_exists($kwh_tag, $row_table)) {
                            $kwhFirstValue = $this->db->query("SELECT ".$kwh_tag."  AS initial_val FROM ".$row_table." WHERE created_at >= '".$starttime."' AND created_at <= '".$endtime."'  ORDER BY id ASC LIMIT 1")->row()->initial_val ?? 0;    
                            $kwhLastValue = $this->db->query("SELECT ".$kwh_tag." AS lastValue FROM ".$row_table." WHERE created_at > '".$endtime."' AND created_at <= '".$next_hour_start."' ORDER BY id ASC LIMIT 1")->row()->lastValue ?? 0;
                        }else{
                            $error .= "Column ".kwh_tag." does not exist in ".$row_table."<br>";
                        }
                    }
    
                    // A tag
                    $a_tag = $this->db->query("SELECT CONCAT('tag',tag_id) AS a_tag FROM ank_tags WHERE resource_id = ".$row['resource_id']." AND tag_type = 'Ampere' AND deleted_at = '0000-00-00 00:00:00';")->row()->a_tag ?? '';
                    $a_avg = 0;
                    if($a_tag != '') {
                        if ($this->db->field_exists($a_tag, $row_table)) {
                            $a_avg = $this->db->query("SELECT ROUND(AVG(".$a_tag."),2) AS a_avg FROM ".$row_table." WHERE ".$a_tag." > 0 AND  created_at BETWEEN '".$starttime."' AND '".$endtime."'")->row()->a_avg ?? 0;
                        }else{
                            $error .= "Column ".a_tag." does not exist in ".$row_table."<br>";
                        }
                    }
        
                    // PF tag 
                    $pf_tag = $this->db->query("SELECT CONCAT('tag',tag_id) AS pf_tag FROM ank_tags WHERE resource_id = ".$row['resource_id']." AND tag_type = 'PF' AND deleted_at = '0000-00-00 00:00:00';")->row()->pf_tag ?? '';
                    $pf_avg = 0;
                    $pf_initial_val = 0;
                    $pf_final_value = 0;
                    if($pf_tag != '') {
                        if ($this->db->field_exists($pf_tag, $row_table)) {
                            $pf_avg = $this->db->query("SELECT ROUND(MAX(".$pf_tag."),2) AS pf_avg FROM ".$row_table." WHERE ".$pf_tag." > 0 AND  created_at BETWEEN '".$starttime."' AND '".$endtime."'")->row()->pf_avg ?? 0;
                        }else{
                            $error .= "Column ".pf_tag." does not exist in ".$row_table."<br>";
                        }
        
                        // $pf_initial_val = $this->db->query("SELECT ".$pf_tag."  AS pf_start_value FROM ".$row_table." WHERE created_at >= '".$starttime."' AND created_at <= '".$endtime."'  ORDER BY id ASC LIMIT 1")->row()->pf_start_value ?? 0;
                            
                        // $pf_final_value = $this->db->query("SELECT ".$pf_tag."  AS pf_final_value FROM ".$row_table." WHERE created_at <= '".$endtime."' AND created_at >= '".$starttime."' ORDER BY id DESC LIMIT 1")->row()->pf_final_value ?? 0;
                    }
        
                    // V [L-L] tag
                    $vll_tag = $this->db->query("SELECT CONCAT('tag',tag_id) AS vll_tag FROM ank_tags WHERE resource_id = ".$row['resource_id']." AND tag_type = 'Voltage [L-L]' AND deleted_at = '0000-00-00 00:00:00';")->row()->vll_tag ?? '';
                    $vll_avg = 0;
                    if($vll_tag != '') {
                        if ($this->db->field_exists($vll_tag, $row_table)) {
                            $vll_avg = $this->db->query("SELECT ROUND(AVG(".$vll_tag."),2) AS vll_avg FROM ".$row_table." WHERE ".$vll_tag." > 0 AND  created_at BETWEEN '".$starttime."' AND '".$endtime."'")->row()->vll_avg ?? 0;
                        }else{
                            $error .= "Column ".vll_tag." does not exist in ".$row_table."<br>";
                        }
                    }
        
                    // V [L-N] tag
                    $vln_tag = $this->db->query("SELECT CONCAT('tag',tag_id) AS vln_tag FROM ank_tags WHERE resource_id = ".$row['resource_id']." AND tag_type = 'Voltage [L-N]' AND deleted_at = '0000-00-00 00:00:00';")->row()->vln_tag ?? '';
        
                    $vln_avg = 0;
                    if($vln_tag != '') {
                        if ($this->db->field_exists($vln_tag, $row_table)) {
                            $vln_avg = $this->db->query("SELECT ROUND(AVG(".$vln_tag."),2) AS vln_avg FROM ".$row_table." WHERE ".$vln_tag." > 0 AND  created_at BETWEEN '".$starttime."' AND '".$endtime."'")->row()->vln_avg ?? 0;
                        }else{
                            $error .= "Column ".vln_tag." does not exist in ".$row_table."<br>";
                        }
                    }
    
                    $kwh_sum = !empty($kwhLastValue) && !empty($kwhFirstValue) ? round($kwhLastValue - $kwhFirstValue ,2) : 0;
                    $kvah_total = !empty($kwh_sum) && !empty($pf_avg) ? round($kwh_sum - $pf_avg ,2) : 0;
                
                    // end
                    // if(!empty($pf_final_value) && !empty($pf_initial_val) && !empty($initial_val) && !empty($final_value)) : 
                    //     $kvah_total = round(($final_value * $pf_final_value) - ($initial_val * $pf_initial_val),2);
                    // endif;
                    $insert_array[] = (object) array(
                        "resource_id" => $row['resource_id'],
                        "floor_name" => $row["floor_name"],
                        "panel_name" => $row["panel_name"],
                        "device_name" => $row["device_name"],
                        "report_date" => $fromdate,
                        "starttime" => $starttime,
                        "endtime" => $endtime,
                        "kw" => $kw_sum,
                        "kwh" => $kwh_sum,
                        "a" => $a_avg,
                        "pf" => $pf_avg,
                        "v_ll" => $vll_avg,
                        "v_ln" => $vln_avg,
                        "kvah" => $kvah_total,
                        "kwh_first_value" => $kwhFirstValue,
                        "kwh_last_value" => $kwhLastValue,
                        "created_at" => CURRENT_DATETIME
                    );
                    // echo '<pre>';print_r($insert_array);exit;
                }
            }
            
        }
        if(!empty($insert_array) && count($insert_array) > 0) {
            // echo "<pre>";print_r($insert_array);exit;
            $this->db->insert_batch("tbl_picl_energy_module_data",$insert_array);
            echo "Row generated successfully.<br />";
        }
        echo $error;
        echo "<br>";
        echo "success";
    }

     // @Nilesh @07/03/2024 custom nesa api 
     /*@Nilesh @07/02/2024 dynamic api data update*/
    public function daynamicApiDataUpdate(){
        $vision_system_id = $this->input->get("vision_system_id");
        
        if(empty($vision_system_id)) :
            echo "vision system id required.";
            return false;
        endif;
        $Authorization = "";
        $login_details = (object) array(
            "email" => "huldoomdooma@api.switchon.io",
            "password" => "6gMkOT#X5Yw59PS@",
            "stayLoggedIn" => true
        );

        $line_array = array(
            "651ebc1415281812f280d128" => "Bottle Line 1",
            "65210d6415281812f285da56" => "Bottle Line 2",
            "652138e515281812f2863261" => "Bottle Line 3",
            "6491ae2e16327ee434b5d3a7" => "FGI Line",
            "6521248f15281812f2860824" => "G&L",
        );

        $line_name = $line_array[$vision_system_id] ?? "";
        $url  = "https://vision.switchon.io/api/v1/login";
        $start_timestamp = strtotime('-6 hours',strtotime(CURRENT_DATETIME)); // starttime from last 6 hours
        $end_timestamp = strtotime(CURRENT_DATETIME); // endtime 

        // $start_timestamp = "1710873001";
        // $end_timestamp = "1710909000";

        
        $response = $this->SitefunctionIot->callJSONAPI("POST",$url,$login_details);
        $login_tokan = !empty($response) && !empty($response->token) ? str_replace("Bearer ","",$response->token) : '';
        
        $plant_id = "6491adfa16327ee434b5d3a5"; // plant id
        $get_sku_face_url = "https://vision.switchon.io/api/v1/integration/get_sku_face?plant_id=".$plant_id;
        $sku_face_data = $this->callCurlApi($get_sku_face_url,$login_tokan);

        $skus_array = $sku_face_data->data->skus ?? array();

        // echo "<pre>";print_r($skus_array);exit();
        foreach ($skus_array as $key => $value) :
            $sku_id = $value->sku_id ?? "";
            $sku_name = $value->sku_name ?? "";
            $faces = $value->faces ?? array();
            foreach ($faces as $fkey => $fvalue) :
                $face_id = $fvalue->face_id ?? "";
                $face_name = $fvalue->face_name ?? "";
                $get_data_url = 'https://vision.switchon.io/api/v1/integration/inspection_gallery/get_data?face_id='.$face_id.'&vision_system_id='.$vision_system_id.'&start_timestamp='.$start_timestamp.'&end_timestamp='.$end_timestamp;
                $gat_data = $this->callCurlApi($get_data_url,$login_tokan);
                $image_data = !empty($gat_data) && !empty($gat_data->data) ? $gat_data->data : array();
                if(empty($image_data)):
                    continue;
                endif;
                foreach ($image_data as $key => $imgvalue) :
                    $inference_timestamps = $imgvalue->inference_timestamps ?? array();
                    $score = $imgvalue->score ?? array();
                    $type_img = $imgvalue->result ?? array();
                    $metadata = $imgvalue->metadata ?? array();
                    $image_path_array = $imgvalue->image_path ?? array();
                    foreach ($image_path_array as $img_key => $img_path) :
                        
                        if(!empty($type_img[$img_key]) && $type_img[$img_key] == 'bad') :
                            $checkImage = $this->SitefunctionIot->get_data_by_id("plc_floattable_350","tag3089",$face_id,"id",array("tag3210"=>$img_path),"","","","row") ?? "";
                            if(empty($checkImage)) : 
                                 //@Nilesh@08042024 image type change Raw to Result
                                $img_api_url = "https://vision.switchon.io/api/v1/integration/inspection_gallery/get_image?image_name=".$img_path."&vision_system_id=".$vision_system_id."&sku_id=".$sku_id."&face_id=".$face_id."&image_type=Result&label=bad";
                                // end
                                $imgbase_data = $this->callCurlApi($img_api_url,$login_tokan);
                                if(isset($imgbase_data->status) && $imgbase_data->status == 'success' && !empty($imgbase_data->data)){
                                    $image_path_new = "uploads/raw-data-images/".date('Y')."/".date('m')."/";
                                    $imagename = strtotime(CURRENT_DATETIME) . rand(10, 50) . ".png";
                                    $file_name = $this->ImageUpload->saveBase64Image($imgbase_data->data,$image_path_new,$imagename);
                                    $insert_array = array(
                                        "created_at" => CURRENT_DATETIME,
                                        "tag3210" => $img_path,
                                        "tag3171" => $line_name,
                                        "tag3092" => $sku_id,
                                        "tag3091" => $sku_name,
                                        "tag3089" => $face_id,
                                        "tag3090" => $face_name,
                                        "tag2924" =>  $image_path_new.$imagename,
                                        "tag2923" => "bad",
                                        "tag2922" => $score[$img_key] ?? 0,
                                        "tag2921" => $inference_timestamps[$img_key] ?? ''
                                    );
                                    // echo "<pre>";print_r($insert_array);exit();
                                    $this->SitefunctionIot->insertData("plc_floattable_350",$insert_array);
                                }
                            endif;
                        endif;
                    endforeach;
                    // exit();
                endforeach;
            endforeach;
        endforeach;
        echo "success";
        // echo "<pre>";print_r($result);exit();
    }
    public function callCurlApi($url,$tokan){
        // Initialize cURL session
        $ch = curl_init($url);

        // Set cURL options
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'GET'); // Adjust method as needed
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            'Content-Type: application/json',
            'x-access-token: '.$tokan 
        ));

        // Execute cURL request
        $response = curl_exec($ch);

        // Check for errors
        if (curl_errno($ch)) {
            // echo 'cURL error: ' . curl_error($ch);
            // return array();
        }

        // Close cURL session
        curl_close($ch);

        $response_data = json_decode($response);
        if(!empty($response_data)) :
            return $response_data;
        endif;

        return array();

    }
    // end

    // @Nilesh@08072024 keep last 7 days record form plc_floattable_350
    public function removeImaged(){
        $date = date('Y-m-d',strtotime('-7 days'));
        $data_list = $this->SitefunctionIot->get_data_by_id("plc_floattable_350","created_at <= ",$date);
        if(!empty($data_list)){
            foreach ($data_list as $key => $value) {
                $imagePath = $value->tag2924;
                if (file_exists($imagePath)){
                    if (unlink($imagePath)) {
                        // echo "success <br>";
                    }
                }
                $this->SitefunctionIot->deleteData("plc_floattable_350","id",$value->id);
            }
        }
        echo "success.";
    }

    // @Nilesh@03042024@remove or delete imager 
    public function removeDeleteImg(){
        $result = $this->SitefunctionIot->get_data_by_id("plc_floattable_350","tag3210",NULL);
        // echo $this->db->last_query();exit();
        foreach ($result as $key => $value) {
            if($value->tag2924 != '') {
                $imagePath = $value->tag2924;
                if (file_exists($imagePath)){
                    if (unlink($imagePath)) {
                        echo "success <br>";
                        // echo $imagePath;
                    } else {
                        echo 'Unable to delete the file.<br>';
                        // echo $imagePath;
                    }
                }else{
                    echo "Not found <br>";
                    // echo $imagePath;
                }
            }
            $this->SitefunctionIot->deleteData("plc_floattable_350","id",$value->id);
        }
    }
    // end
    // @Nilesh@08042024@amber data transfer minutes wise module id : 1357 / 1358
    public function insertMinutesData(){
        $module_id = $this->input->get("module_id");
        $location_id = $this->input->get("location_id");
        $fromdate_filter = $this->input->get("fromdate");
        if(!$module_id){
            echo "Module Id requried!";
            return false;
        }
        $machine_list = $this->IOTModel->moduleWiseLoction($module_id,$location_id);
        if(empty($machine_list)){
            echo "Loction not found!";
            return false;
        }
        
        $company_id = $machine_list[0]->company_id ?? 0;
        $today_date = !empty($fromdate_filter) ? $fromdate_filter : date('Y-m-d');
        $shiftStart = $this->SitefunctionIot->get_id_wise_shift($company_id,"asc");
        $shiftstarttime = !empty($shiftStart->start_time) ? $today_date.' '.$shiftStart->start_time : '';
        $total_hours = $this->SitefunctionIot->get_data_by_id("tbl_shift","company_id",$company_id,"SUM(total_hours) as total_hours",array(),"","","","row");
        $shift_hours = !empty($total_hours) && !empty($total_hours->total_hours) ? $total_hours->total_hours : 0;
        $checkToday = strtotime(CURRENT_DATETIME); // CURRENT_DATETIME
        if(strtotime($shiftstarttime) <= $checkToday){
            $fromdate = date('Y-m-d',strtotime($today_date));
        }else{
            $fromdate = date('Y-m-d',strtotime('-1 day',strtotime($today_date)));
        }
        $shift_fromdate = $fromdate.' '.$shiftStart->start_time;
        $shift_enddate = date("Y-m-d H:i:s", strtotime('+'.$shift_hours.' hours', strtotime($shift_fromdate)));

        if(strtotime($shift_fromdate) > $checkToday ){
            echo "fromdate date cannot be greater than the current date.";
            return false;
        }

        $data_insert_table = $this->SitefunctionIot->get_production_table($module_id,$fromdate,"amber");

        // echo $data_insert_table;exit;
        if(strtotime($shift_enddate) > $checkToday){
            $shift_enddate = CURRENT_DATETIME;
        }  
        foreach ($machine_list as $key => $value) {
            $location_id = $value->location_id ?? 0;
            $location_name = $value->location_name ?? '';
            // $tablename = "plc_floattable_".$value->location_id."_countbool"; //"plc_floattable_".$location_id."_processed_q1_2024";
            $tablename = "plc_floattable_".$value->location_id;
            $production_tag = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$location_id,"CONCAT('tag',tag_id) AS tag_id",array("parameter_datatype"=>"23","deleted_at"=>"0000-00-00 00:00:00","parameter_name"=>"counter"),"","","","row")->tag_id ?? "";
            $machine_status_tag = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$location_id,"CONCAT('tag',tag_id) AS tag_id",array("virtual_production_status"=>"1","deleted_at"=>"0000-00-00 00:00:00","parameter_name"=>"boolean"),"","","","row")->tag_id ?? "";
            if($production_tag && $machine_status_tag):
                // get last created at inserted data 
                $cond = "WHERE t1.created_at BETWEEN '".$shift_fromdate."' AND '".$shift_enddate."'";
                if($this->db->table_exists($tablename)) :          
                    $sql = $this->db->query("SELECT mt.company_id,mt.module_id,mt.countbool_id,mt.report_date,mt.report_time,'".$fromdate."' AS shift_date,mt.starttime_working,mt.endtime_working,mt.shift,mt.machine_id,mt.machine_name,mt.model_id,mt.model_name,mt.ideal_cycle_time,mt.per_min_ideal_cycle_time_min,mt.npa,mt.available_minutes,mt.uptime,mt.downtime,ifnull(mt.plan_production,0) AS plan_production,mt.active_multipler,(CASE WHEN mt.per_min_ideal_cycle_time_min > 1 THEN ROUND((CASE WHEN mt.ideal_cycle_time IS NOT NULL THEN (mt.ideal_cycle_time / 60000) ELSE 1 END),2) ELSE 1 END) AS ict_frequency,mt.machine_production,mt.actual_production,ifnull(mt.performance,0) AS performance,ifnull(mt.availability,0) AS availability,ifnull(mt.quality,0) AS quality,ifnull(ROUND((mt.performance * mt.availability * mt.quality) / 10000,2),0) AS oee,mt.created_at FROM(SELECT t1.id AS countbool_id,DATE(t1.created_at) AS report_date,TIME(t1.created_at) AS report_time,st.starttime AS starttime_working,st.endtime AS endtime_working,st.shift_name AS shift,".$company_id." AS company_id,".$module_id." AS module_id,".$location_id." AS machine_id,'".$location_name."' AS machine_name,ifnull(p1.model_id,0) AS model_id,ifnull(p1.mould_name,'') AS model_name,ifnull(p1.ideal_cycle_time,0) AS ideal_cycle_time,ROUND(CASE WHEN p1.ideal_cycle_time IS NOT NULL THEN (p1.ideal_cycle_time / 60000) ELSE 0 END,2) AS per_min_ideal_cycle_time_min,(CASE WHEN t1.created_at BETWEEN st.npa_start_time AND st.npa_end_time THEN 1  ELSE 0 END) AS npa,(CASE WHEN ".$machine_status_tag." IS NOT NULL THEN 1 - (CASE WHEN t1.created_at BETWEEN st.npa_start_time AND st.npa_end_time THEN 1  ELSE 0 END) ELSE 0 END) AS available_minutes,CASE WHEN t1.".$machine_status_tag." = 1 THEN 1 ELSE 0 END AS uptime,CASE WHEN t1.".$machine_status_tag." = 0 THEN 1 ELSE 0 END AS downtime,(CASE WHEN (CASE WHEN t1.created_at BETWEEN st.npa_start_time AND st.npa_end_time THEN 1  ELSE 0 END) = 0 THEN ROUND(p1.total_plan_production / p1.available_minutes,2) ELSE 0 END) AS plan_production,ifnull(p1.active_cavities,0) AS active_multipler,ifnull(p1.ict_frequency,0) AS ict_frequency,t1.".$production_tag." as machine_production,ROUND(t1.".$production_tag." * (CASE WHEN p1.active_cavities IS NOT NULL AND p1.active_cavities > 0 THEN p1.active_cavities ELSE 1 END)) AS actual_production,ROUND(((((CASE WHEN p1.ideal_cycle_time IS NOT NULL THEN (p1.ideal_cycle_time / 60000) ELSE 0 END) * (CASE WHEN t1.".$production_tag." IS NOT NULL THEN t1.".$production_tag." ELSE 0 END)) / (CASE WHEN t1.".$machine_status_tag." = 1 THEN 1 ELSE 0 END)) * 100),2) AS performance,ROUND((((CASE WHEN t1.".$machine_status_tag." = 1 THEN 1 ELSE 0 END) * (CASE WHEN p1.ict_frequency > 0 THEN p1.ict_frequency ELSE 1 END)) / (CASE WHEN ".$machine_status_tag." IS NOT NULL AND p1.total_plan_production IS NOT NULL THEN 1 - (CASE WHEN t1.created_at BETWEEN st.npa_start_time AND st.npa_end_time THEN 1  ELSE 0 END) ELSE 0 END)) * 100 ,2) AS availability,ROUND((((CASE WHEN t1.".$production_tag." IS NOT NULL THEN t1.".$production_tag." ELSE 0 END) - 0) / (CASE WHEN t1.".$production_tag." IS NOT NULL THEN t1.".$production_tag." ELSE 0 END) ) * 100 ,2) AS quality,t1.created_at FROM  ".$tablename." AS t1 LEFT JOIN tbl_production_planning_data AS  p1 ON t1.created_at BETWEEN p1.starttime_working AND p1.endtime_working AND p1.resource_id = ".$location_id." JOIN (SELECT mt.shift_name,mt.starttime,mt.endtime,(CASE WHEN mt.npa_start_Time != '00:00:00' THEN CONCAT(DATE(mt.starttime),' ',mt.npa_start_Time) ELSE '0000-00-00 00:00:00' END) AS npa_start_time,(CASE WHEN mt.npa_end_time != '00:00:00' THEN CONCAT(DATE(mt.endtime),' ',mt.npa_end_time) ELSE '0000-00-00 00:00:00' END) AS npa_end_time,mt.available_minutes,mt.npa_time FROM (SELECT q.shift_name,q.npa_time,(CASE WHEN q.starttime >= q.endtime THEN CONCAT(q.starttime + INTERVAL -1 DAY) ELSE q.starttime END) AS starttime,q.endtime,q.npa_start_Time,q.npa_end_time,ROUND(((TIMESTAMPDIFF(SECOND,(CASE WHEN q.starttime >= q.endtime THEN CONCAT(q.starttime + INTERVAL -1 DAY) ELSE q.starttime END),q.endtime)) / 60) - q.npa_time) AS available_minutes FROM(SELECT sf.shift_name,sh.npa_time,CASE WHEN sh.hour_start_time >= '00:00:01' AND sh.hour_end_time < (SELECT start_time FROM tbl_shift WHERE company_id = ".$company_id." ORDER BY shift_id ASC LIMIT 1) THEN CONCAT('".$fromdate."' + INTERVAL 1 DAY, ' ', sh.hour_start_time) ELSE CONCAT('".$fromdate."', ' ', sh.hour_start_time) END AS starttime,CASE WHEN sh.hour_end_time >= '00:00:01' AND sh.hour_end_time < (SELECT start_time FROM tbl_shift WHERE company_id = ".$company_id." ORDER BY shift_id ASC LIMIT 1) THEN CONCAT('".$fromdate."' + INTERVAL 1 DAY, ' ', sh.hour_end_time)ELSE CONCAT('".$fromdate."', ' ', sh.hour_end_time) END AS endtime,sh.npa_start_Time,sh.npa_end_time FROM tbl_shift_hours AS sh JOIN tbl_shift AS sf ON sf.shift_id = sh.shift_id WHERE sf.company_id = ".$company_id." AND sh.deleted_at = '0000-00-00 00:00:00' AND sf.deleted_at = '0000-00-00 00:00:00') AS q) AS mt ORDER BY mt.starttime ASC) AS st ON t1.created_at BETWEEN st.starttime AND st.endtime ".$cond." AND t1.id NOT IN(SELECT countbool_id FROM ".$data_insert_table." WHERE machine_id = ".$location_id.") GROUP BY t1.id ORDER BY t1.id ASC ) AS mt");

                    // echo $this->db->last_query();exit;
                    $result = $sql->num_rows() > 0 ? $sql->result() : "";
                    if($result):
                        $this->db->insert_batch($data_insert_table,$result); //tbl_amber_plan_production_data
                    endif;
                endif;
            endif;
        }
        echo "success.";
    }

    // @Nilesh@22042024##-sap data send hero server 
    public function sendSapData(){
        // fvf main audit id get parameter.
        $fvf_main_audit_id = $this->input->get("fvf_main_audit_id");
        if(!$fvf_main_audit_id){
            echo json_encode(array("status"=>0,"message"=>"fvf_main_audit_id requried!"));
            return false;
        }
        // call audit data api 
        // $login_url = "https://dfos.azurewebsites.net/hero-gurgaon/getAPI.php?aid=".$fvf_main_audit_id;
        $login_url = "https://".HERO_URL."/hero-gurgaon/getAPI.php?aid=".$fvf_main_audit_id;
        $audit_data = $this->callCurlApi($login_url,"");

        // check audit data not null
        if(!$audit_data){
            $log_array = array(
                "fvf_main_audit_id" => $fvf_main_audit_id,
                "status_message" => 'Audit Data Not found!',
                "created_at" => CURRENT_DATETIME
            );
            $this->SitefunctionIot->insertData("form_via_form_sap_data_log",$log_array);
            echo json_encode(array("status"=>0,"message"=>"Audit Data Not found!"));
            return false;
        }

        try
        {
            // production url 
            $url = "https://webdip.heromotocorp.biz/sap/bc/zpp_sqa_audit?sap-client=300";       
            // $url = "https://webdiq.heromotocorp.biz/sap/bc/zpp_sqa_audit?sap-client=300";

            // json convert
            $json_data = json_encode($audit_data);

            // Your credentials
            $username = "P014810";
            $password = "madhu@1234";
           
            // Initialize cURL session
            $ch = curl_init($url);

            // Set cURL options for Basic Authentication and POST request
            curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
            curl_setopt($ch, CURLOPT_USERPWD, "$username:$password");
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $json_data);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, array(
                'Authorization: Basic UDAxNDgxMDptYWRodUAxMjM0',
                'Content-Type: application/json',
            ));

            // Execute the cURL session
            $response = curl_exec($ch);
            
            // Check for errors
            if(curl_errno($ch)){
                $log_array = array(
                    "fvf_main_audit_id" => $fvf_main_audit_id,
                    "status_message" => curl_error($ch),
                    "created_at" => CURRENT_DATETIME
                );
                $this->SitefunctionIot->insertData("form_via_form_sap_data_log",$log_array);
                echo json_encode(array("status"=>0,"message"=>curl_error($ch)));
                exit();
            }
            // Close cURL session
            curl_close($ch);
            $jsonString = preg_replace('/([{,])(\s*)([A-Za-z0-9_\-]+?)\s*:/','$1"$3":', $response);
            // send success response 

            $res_arr = json_decode($jsonString, true);

            // echo '<pre>';print_r($res_arr[0]);exit;
            $log_array = array(
                "fvf_main_audit_id" => $fvf_main_audit_id,
                "status_message" => $res_arr[0]['msg'] ?? '',
                "created_at" => CURRENT_DATETIME
            );
            $this->SitefunctionIot->insertData("form_via_form_sap_data_log",$log_array);
            echo json_encode(array("status"=>1,"message"=>'NCs send to SAP successfully','data'=>$jsonString)); 
            exit();
        }catch (Exception $e) {
            // send error response
            $log_array = array(
                "fvf_main_audit_id" => $fvf_main_audit_id,
                "status_message" => $e->getMessage(),
                "created_at" => CURRENT_DATETIME
            );
            $this->SitefunctionIot->insertData("form_via_form_sap_data_log",$log_array);
            echo json_encode(array("status"=>0,"message"=>$e->getMessage()));           
        }
    }
    // end
    // @Nilesh@22042024##-sap data send hero server 
    public function sapDataSendNew(){
        // fvf main audit id get parameter.
        $fvf_main_audit_id = $this->input->get("fvf_main_audit_id");
        if(!$fvf_main_audit_id){
            echo json_encode(array("status"=>0,"message"=>"fvf_main_audit_id requried!"));
            return false;
        }
        try
        {
            
            $utc_datetime = gmdate('Y-m-d\TH:i:s\Z');
            $future_utc_datetime = gmdate('Y-m-d\TH:i:s\Z', strtotime('-10 minutes', strtotime($utc_datetime)));

            
            // exit;
            // Define the data
            $data = (object) array(
                "conf" => array(
                    "aid" => $fvf_main_audit_id
                ),
                "dag_run_id" => (string) strtotime(CURRENT_DATETIME),
                // "dag_run_id" => "t12_avi",
                "data_interval_start" => $future_utc_datetime,
                "data_interval_end" => $future_utc_datetime,
                "execution_date" => $utc_datetime,
                "logical_date" => $utc_datetime,
                "note" => "string"
            );

          
            $json_data = json_encode($data);

            $airflowQaURL = $this->Sitefunction->getAirflowUrl("qa"); //@kiran@18112025#heronewurlchanges

            // echo $json_data;exit;

            // production url 
            // $url = "https://airflow.dfos.co:8080/api/v1/dags/mysql_dag/dagRuns"; 
            $url = $airflowQaURL."/api/v1/dags/HMCL_Supply_SendSAP/dagRuns";      

            // Your credentials
            $username = "admin";
            $password = "admin@123";
           
            // Initialize cURL session
            $ch = curl_init($url);

            // Set cURL options for Basic Authentication and POST request
            curl_setopt($ch, CURLOPT_RETURNTRANSFER ,true);
            curl_setopt($ch, CURLOPT_ENCODING ,'');
            curl_setopt($ch, CURLOPT_MAXREDIRS ,10);
            curl_setopt($ch, CURLOPT_TIMEOUT ,0);
            curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
            curl_setopt($ch, CURLOPT_USERPWD, "$username:$password");
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $json_data);
            curl_setopt($ch, CURLOPT_HTTPHEADER, array(
                'Authorization: Basic YWRtaW46YWRtaW5AMTIz',
                'Content-Type: application/json',
            ));
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, dfos_curl_ssl_verify_peer());

            // Execute the cURL session
            $response = curl_exec($ch);

            // Check for errors
            if(curl_errno($ch)){
                echo json_encode(array("status"=>0,"message"=>curl_error($ch)));
                exit;
            }

            echo "<pre>";print_r($response);exit;

            // Close cURL session
            curl_close($ch);

            // Handle the response as needed
            $jsonString = preg_replace('/([{,])(\s*)([A-Za-z0-9_\-]+?)\s*:/','$1"$3":', $response);
            $dataResp = json_decode($jsonString);
            $alert_message = $dataResp->detail ?? "SAP Send Successfully.";
            echo json_encode(array("status"=>1,"message"=>$alert_message ?? '')); 
            exit();
           
        }catch (Exception $e) {
            // send error response
            echo json_encode(array("status"=>0,"message"=>$e->getMessage()));           
        }
    }
    // end
    // @Nilesh@25042024 dellorto data transfer minutes wise same as amber  
    public function dellortoProductionDataTransfer(){
        $module_id = $this->input->get("module_id");
        $location_id = $this->input->get("location_id");
        $fromdate_filter = $this->input->get("fromdate");
        if(!$module_id){
            echo "Module Id requried!";
            return false;
        }
        $machine_list = $this->IOTModel->moduleWiseLoction($module_id,$location_id);
        // echo $this->db->last_query();
        if(empty($machine_list)){
            echo "Loction not found!";
            return false;
        }

        // echo "<pre>";print_r($machine_list);exit;

        $company_id = $machine_list[0]->company_id ?? 0;
        $today_date = !empty($fromdate_filter) ? $fromdate_filter : date('Y-m-d');
        $shiftStart = $this->SitefunctionIot->get_id_wise_shift($company_id,"asc");
        $shiftstarttime = !empty($shiftStart->start_time) ? $today_date.' '.$shiftStart->start_time : '';
        $total_hours = $this->SitefunctionIot->get_data_by_id("tbl_shift","company_id",$company_id,"SUM(total_hours) as total_hours",array(),"","","","row");
        $shift_hours = !empty($total_hours) && !empty($total_hours->total_hours) ? $total_hours->total_hours : 0;
        $checkToday = strtotime(CURRENT_DATETIME); // CURRENT_DATETIME
        if(strtotime($shiftstarttime) <= $checkToday){
            $fromdate = date('Y-m-d',strtotime($today_date));
        }else{
            $fromdate = date('Y-m-d',strtotime('-1 day',strtotime($today_date)));
        }
        
        $shift_fromdate = $fromdate.' '.$shiftStart->start_time;
        $shift_enddate = date("Y-m-d H:i:s", strtotime('+'.$shift_hours.' hours', strtotime($shift_fromdate)));
        if(strtotime($shift_fromdate) > $checkToday ){
            echo "fromdate date cannot be greater than the current date.";
            return false;
        }
        if(strtotime($shift_enddate) > $checkToday){
            $shift_enddate = CURRENT_DATETIME;
        }  
        foreach ($machine_list as $key => $value) {
            $location_id = $value->location_id ?? 0;
            $location_name = $value->location_name ?? '';
            // $tablename = "plc_floattable_".$value->location_id."_countbool"; //"plc_floattable_".$location_id."_processed_q1_2024";
            $tablename = "plc_floattable_".$value->location_id;
            $production_tag = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$location_id,"CONCAT('tag',tag_id) AS tag_id",array("parameter_datatype"=>"23","deleted_at"=>"0000-00-00 00:00:00","parameter_name"=>"counter"),"","","","row")->tag_id ?? "";
            $machine_status_tag = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$location_id,"CONCAT('tag',tag_id) AS tag_id",array("virtual_production_status"=>"1","deleted_at"=>"0000-00-00 00:00:00","parameter_name"=>"boolean"),"","","","row")->tag_id ?? "";

            // echo "production tag : ".$production_tag.", machine status tag : ".$machine_status_tag."<br>";
            if($production_tag && $machine_status_tag):
                // get last created at inserted data 
                $cond = "WHERE t1.created_at BETWEEN '".$shift_fromdate."' AND '".$shift_enddate."'";
                if($this->db->table_exists($tablename)) :          
                    $sql = $this->db->query("SELECT mt.countbool_id,mt.company_id,mt.module_id,mt.report_date,mt.report_time,'".$fromdate."' AS shift_date,mt.starttime_working,mt.endtime_working,mt.shift,mt.machine_id,mt.machine_name,mt.model_id,mt.model_name,mt.ideal_cycle_time,mt.per_min_ideal_cycle_time_min,mt.npa,mt.available_minutes,mt.uptime,mt.downtime,ifnull(mt.plan_production,0) AS plan_production,mt.active_multipler,(CASE WHEN mt.per_min_ideal_cycle_time_min > 1 THEN ROUND((CASE WHEN mt.ideal_cycle_time IS NOT NULL THEN (mt.ideal_cycle_time / 60000) ELSE 1 END),2) ELSE 1 END) AS ict_frequency,mt.machine_production,mt.actual_production,ifnull(mt.performance,0) AS performance,ifnull(mt.availability,0) AS availability,ifnull(mt.quality,0) AS quality,ifnull(ROUND((mt.performance * mt.availability * mt.quality) / 10000,2),0) AS oee,mt.created_at FROM(SELECT t1.id AS countbool_id,DATE(t1.created_at) AS report_date,TIME(t1.created_at) AS report_time,st.starttime AS starttime_working,st.endtime AS endtime_working,st.shift_name AS shift,".$company_id." AS company_id,".$module_id." AS module_id,".$location_id." AS machine_id,'".$location_name."' AS machine_name,ifnull(p1.model_id,0) AS model_id,ifnull(p1.mould_name,'') AS model_name,ifnull(p1.ideal_cycle_time,0) AS ideal_cycle_time,ROUND(CASE WHEN p1.ideal_cycle_time IS NOT NULL THEN (p1.ideal_cycle_time / 60000) ELSE 0 END,2) AS per_min_ideal_cycle_time_min,(CASE WHEN t1.created_at BETWEEN st.npa_start_time AND st.npa_end_time THEN 1  ELSE 0 END) AS npa,(CASE WHEN p1.total_plan_production IS NOT NULL THEN 1 - (CASE WHEN t1.created_at BETWEEN st.npa_start_time AND st.npa_end_time THEN 1  ELSE 0 END) ELSE 0 END) AS available_minutes,CASE WHEN t1.".$machine_status_tag." = 1 THEN 1 ELSE 0 END AS uptime,CASE WHEN t1.".$machine_status_tag." = 0 THEN 1 ELSE 0 END AS downtime,(CASE WHEN (CASE WHEN t1.created_at BETWEEN st.npa_start_time AND st.npa_end_time THEN 1  ELSE 0 END) = 0 THEN ROUND(p1.total_plan_production / p1.available_minutes,2) ELSE 0 END) AS plan_production,ifnull(p1.active_cavities,0) AS active_multipler,ifnull(p1.ict_frequency,0) AS ict_frequency,t1.".$production_tag." as machine_production,ROUND(t1.".$production_tag." * (CASE WHEN p1.active_cavities IS NOT NULL AND p1.active_cavities > 0 THEN p1.active_cavities ELSE 1 END)) AS actual_production,ROUND(((((CASE WHEN p1.ideal_cycle_time IS NOT NULL THEN (p1.ideal_cycle_time / 60000) ELSE 0 END) * (CASE WHEN t1.".$production_tag." IS NOT NULL THEN t1.".$production_tag." ELSE 0 END)) / (CASE WHEN t1.".$machine_status_tag." = 1 THEN 1 ELSE 0 END)) * 100),2) AS performance,ROUND((((CASE WHEN t1.".$machine_status_tag." = 1 THEN 1 ELSE 0 END) * (CASE WHEN p1.ict_frequency > 0 THEN p1.ict_frequency ELSE 1 END)) / (CASE WHEN ".$machine_status_tag." IS NOT NULL AND p1.total_plan_production IS NOT NULL THEN 1 - (CASE WHEN t1.created_at BETWEEN st.npa_start_time AND st.npa_end_time THEN 1  ELSE 0 END) ELSE 0 END)) * 100 ,2) AS availability,ROUND((((CASE WHEN t1.".$production_tag." IS NOT NULL THEN t1.".$production_tag." ELSE 0 END) - 0) / (CASE WHEN t1.".$production_tag." IS NOT NULL THEN t1.".$production_tag." ELSE 0 END) ) * 100 ,2) AS quality,t1.created_at FROM  ".$tablename." AS t1 LEFT JOIN tbl_production_planning_data AS  p1 ON t1.created_at BETWEEN p1.starttime_working AND p1.endtime_working AND p1.resource_id = ".$location_id." JOIN (SELECT mt.shift_name,mt.starttime,mt.endtime,(CASE WHEN mt.npa_start_Time != '00:00:00' THEN CONCAT(DATE(mt.starttime),' ',mt.npa_start_Time) ELSE '0000-00-00 00:00:00' END) AS npa_start_time,(CASE WHEN mt.npa_end_time != '00:00:00' THEN CONCAT(DATE(mt.endtime),' ',mt.npa_end_time) ELSE '0000-00-00 00:00:00' END) AS npa_end_time,mt.available_minutes,mt.npa_time FROM (SELECT q.shift_name,q.npa_time,(CASE WHEN q.starttime >= q.endtime THEN CONCAT(q.starttime + INTERVAL -1 DAY) ELSE q.starttime END) AS starttime,q.endtime,q.npa_start_Time,q.npa_end_time,ROUND(((TIMESTAMPDIFF(SECOND,(CASE WHEN q.starttime >= q.endtime THEN CONCAT(q.starttime + INTERVAL -1 DAY) ELSE q.starttime END),q.endtime)) / 60) - q.npa_time) AS available_minutes FROM(SELECT sf.shift_name,sh.npa_time,CASE WHEN sh.hour_start_time >= '00:00:00' AND sh.hour_end_time < (SELECT start_time FROM tbl_shift WHERE company_id = ".$company_id." ORDER BY shift_id ASC LIMIT 1) THEN CONCAT('".$fromdate."' + INTERVAL 1 DAY, ' ', sh.hour_start_time) ELSE CONCAT('".$fromdate."', ' ', sh.hour_start_time) END AS starttime,CASE WHEN sh.hour_end_time >= '00:00:00' AND sh.hour_end_time < (SELECT start_time FROM tbl_shift WHERE company_id = ".$company_id." ORDER BY shift_id ASC LIMIT 1) THEN CONCAT('".$fromdate."' + INTERVAL 1 DAY, ' ', sh.hour_end_time)ELSE CONCAT('".$fromdate."', ' ', sh.hour_end_time) END AS endtime,sh.npa_start_Time,sh.npa_end_time FROM tbl_shift_hours AS sh JOIN tbl_shift AS sf ON sf.shift_id = sh.shift_id WHERE sf.company_id = ".$company_id." AND sh.deleted_at = '0000-00-00 00:00:00' AND sf.deleted_at = '0000-00-00 00:00:00') AS q) AS mt ORDER BY mt.starttime ASC) AS st ON t1.created_at BETWEEN st.starttime AND st.endtime ".$cond." AND t1.id NOT IN(SELECT countbool_id FROM tbl_dellorto_plan_production_data WHERE machine_id = ".$location_id.") GROUP BY t1.id ORDER BY t1.id ASC ) AS mt");
                    // echo $this->db->last_query();exit;
                    $result = $sql->num_rows() > 0 ? $sql->result() : "";
                    // echo $sql->num_rows();exit;
                    if($result):
                        $this->db->insert_batch("tbl_dellorto_plan_production_data",$result);
                    endif;
                endif;
            endif;
        }
        echo "success.";
    }
    // end;

    // @Nilesh@03052024 dabur data transfer minutes wise same as dabur  
    public function daburProductionDataTransfer(){
        $module_id = $this->input->get("module_id");
        $fromdate_filter = $this->input->get("fromdate");
        if(!$module_id){
            echo "Module Id requried!";
            return false;
        }
        $machine_list = $this->IOTModel->moduleWiseLoction($module_id);
        if(empty($machine_list)){
            echo "Loction not found!";
            return false;
        }
        $company_id = $machine_list[0]->company_id ?? 0;
        $today_date = !empty($fromdate_filter) ? $fromdate_filter : date('Y-m-d');
        $shiftStart = $this->SitefunctionIot->get_id_wise_shift($company_id,"asc");
        $shiftstarttime = !empty($shiftStart->start_time) ? $today_date.' '.$shiftStart->start_time : '';
        $total_hours = $this->SitefunctionIot->get_data_by_id("tbl_shift","company_id",$company_id,"SUM(total_hours) as total_hours",array(),"","","","row");
        $shift_hours = !empty($total_hours) && !empty($total_hours->total_hours) ? $total_hours->total_hours : 0;
        $checkToday = strtotime(CURRENT_DATETIME); // CURRENT_DATETIME
        if(strtotime($shiftstarttime) <= $checkToday){
            $fromdate = date('Y-m-d',strtotime($today_date));
        }else{
            $fromdate = date('Y-m-d',strtotime('-1 day',strtotime($today_date)));
        }
        $shift_fromdate = $fromdate.' '.$shiftStart->start_time;
        $shift_enddate = date("Y-m-d H:i:s", strtotime('+'.$shift_hours.' hours', strtotime($shift_fromdate)));
        if(strtotime($shift_fromdate) > $checkToday ){
            echo "fromdate date cannot be greater than the current date.";
            return false;
        }

        $data_insert_table = $this->SitefunctionIot->get_production_table($module_id,$fromdate,"dabur");

        // echo $data_insert_table;exit;

        if(strtotime($shift_enddate) > $checkToday){
            $shift_enddate = CURRENT_DATETIME;
        }  
        foreach ($machine_list as $key => $value) {
            $location_id = $value->location_id ?? 0;
            $location_name = $value->location_name ?? '';
            // $tablename = "plc_floattable_".$value->location_id."_countbool"; //"plc_floattable_".$location_id."_processed_q1_2024";
            $tablename = "plc_floattable_".$value->location_id;
            $production_tag = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$location_id,"CONCAT('tag',tag_id) AS tag_id",array("parameter_datatype"=>"23","deleted_at"=>"0000-00-00 00:00:00","parameter_name"=>"counter"),"","","","row")->tag_id ?? "";
            $machine_status_tag = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$location_id,"CONCAT('tag',tag_id) AS tag_id",array("virtual_production_status"=>"1","deleted_at"=>"0000-00-00 00:00:00","parameter_name"=>"boolean"),"","","","row")->tag_id ?? "";
            if($production_tag && $machine_status_tag):
                // get last created at inserted data 
                $cond = "WHERE t1.created_at BETWEEN '".$shift_fromdate."' AND '".$shift_enddate."'";
                if($this->db->table_exists($tablename)) :          
                    $sql = $this->db->query("SELECT mt.countbool_id,mt.company_id,mt.module_id,mt.report_date,mt.report_time,'".$fromdate."' AS shift_date,mt.starttime_working,mt.endtime_working,mt.shift,mt.machine_id,mt.machine_name,mt.model_id,mt.model_name,mt.ideal_cycle_time,mt.per_min_ideal_cycle_time_min,mt.npa,mt.available_minutes,mt.uptime,mt.downtime,ifnull(mt.plan_production,0) AS plan_production,mt.active_multipler,(CASE WHEN mt.per_min_ideal_cycle_time_min > 1 THEN ROUND((CASE WHEN mt.ideal_cycle_time IS NOT NULL THEN (mt.ideal_cycle_time / 60000) ELSE 1 END),2) ELSE 1 END) AS ict_frequency,mt.machine_production,mt.actual_production,ifnull(mt.performance,0) AS performance,ifnull(mt.availability,0) AS availability,ifnull(mt.quality,0) AS quality,ifnull(ROUND((mt.performance * mt.availability * mt.quality) / 10000,2),0) AS oee,mt.created_at FROM(SELECT t1.id AS countbool_id,DATE(t1.created_at) AS report_date,TIME(t1.created_at) AS report_time,st.starttime AS starttime_working,st.endtime AS endtime_working,st.shift_name AS shift,".$company_id." AS company_id,".$module_id." AS module_id,".$location_id." AS machine_id,'".$location_name."' AS machine_name,ifnull(p1.model_id,0) AS model_id,ifnull(p1.mould_name,'') AS model_name,ifnull(p1.ideal_cycle_time,0) AS ideal_cycle_time,ROUND(CASE WHEN p1.ideal_cycle_time IS NOT NULL THEN (p1.ideal_cycle_time / 60000) ELSE 0 END,2) AS per_min_ideal_cycle_time_min,(CASE WHEN t1.created_at BETWEEN st.npa_start_time AND st.npa_end_time THEN 1  ELSE 0 END) AS npa,(CASE WHEN ".$machine_status_tag." IS NOT NULL AND p1.total_plan_production IS NOT NULL THEN 1 - (CASE WHEN t1.created_at BETWEEN st.npa_start_time AND st.npa_end_time THEN 1  ELSE 0 END) ELSE 0 END) AS available_minutes,CASE WHEN t1.".$machine_status_tag." = 1 THEN 1 ELSE 0 END AS uptime,CASE WHEN t1.".$machine_status_tag." = 0 THEN 1 ELSE 0 END AS downtime,(CASE WHEN (CASE WHEN t1.created_at BETWEEN st.npa_start_time AND st.npa_end_time THEN 1  ELSE 0 END) = 0 THEN ROUND(p1.total_plan_production / p1.available_minutes,2) ELSE 0 END) AS plan_production,ifnull(p1.active_cavities,0) AS active_multipler,ifnull(p1.ict_frequency,0) AS ict_frequency,t1.".$production_tag." as machine_production,ROUND(t1.".$production_tag." * (CASE WHEN p1.active_cavities IS NOT NULL AND p1.active_cavities > 0 THEN p1.active_cavities ELSE 1 END)) AS actual_production,ROUND(((((CASE WHEN p1.ideal_cycle_time IS NOT NULL THEN (p1.ideal_cycle_time / 60000) ELSE 0 END) * (CASE WHEN t1.".$production_tag." IS NOT NULL THEN t1.".$production_tag." ELSE 0 END)) / (CASE WHEN t1.".$machine_status_tag." = 1 THEN 1 ELSE 0 END)) * 100),2) AS performance,ROUND((((CASE WHEN t1.".$machine_status_tag." = 1 THEN 1 ELSE 0 END) * (CASE WHEN p1.ict_frequency > 0 THEN p1.ict_frequency ELSE 1 END)) / (CASE WHEN ".$machine_status_tag." IS NOT NULL AND p1.total_plan_production IS NOT NULL THEN 1 - (CASE WHEN t1.created_at BETWEEN st.npa_start_time AND st.npa_end_time THEN 1  ELSE 0 END) ELSE 0 END)) * 100 ,2) AS availability,ROUND((((CASE WHEN t1.".$production_tag." IS NOT NULL THEN t1.".$production_tag." ELSE 0 END) - 0) / (CASE WHEN t1.".$production_tag." IS NOT NULL THEN t1.".$production_tag." ELSE 0 END) ) * 100 ,2) AS quality,t1.created_at FROM  ".$tablename." AS t1 LEFT JOIN tbl_production_planning_data AS  p1 ON t1.created_at BETWEEN p1.starttime_working AND p1.endtime_working AND p1.resource_id = ".$location_id." JOIN (SELECT mt.shift_name,mt.starttime,mt.endtime,(CASE WHEN mt.npa_start_Time != '00:00:00' THEN CONCAT(DATE(mt.starttime),' ',mt.npa_start_Time) ELSE '0000-00-00 00:00:00' END) AS npa_start_time,(CASE WHEN mt.npa_end_time != '00:00:00' THEN CONCAT(DATE(mt.endtime),' ',mt.npa_end_time) ELSE '0000-00-00 00:00:00' END) AS npa_end_time,mt.available_minutes,mt.npa_time FROM (SELECT q.shift_name,q.npa_time,(CASE WHEN q.starttime >= q.endtime THEN CONCAT(q.starttime + INTERVAL -1 DAY) ELSE q.starttime END) AS starttime,q.endtime,q.npa_start_Time,q.npa_end_time,ROUND(((TIMESTAMPDIFF(SECOND,(CASE WHEN q.starttime >= q.endtime THEN CONCAT(q.starttime + INTERVAL -1 DAY) ELSE q.starttime END),q.endtime)) / 60) - q.npa_time) AS available_minutes FROM(SELECT sf.shift_name,sh.npa_time,CASE WHEN sh.hour_start_time >= '00:00:01' AND sh.hour_end_time < (SELECT start_time FROM tbl_shift WHERE company_id = ".$company_id." ORDER BY shift_id ASC LIMIT 1) THEN CONCAT('".$fromdate."' + INTERVAL 1 DAY, ' ', sh.hour_start_time) ELSE CONCAT('".$fromdate."', ' ', sh.hour_start_time) END AS starttime,CASE WHEN sh.hour_end_time >= '00:00:01' AND sh.hour_end_time < (SELECT start_time FROM tbl_shift WHERE company_id = ".$company_id." ORDER BY shift_id ASC LIMIT 1) THEN CONCAT('".$fromdate."' + INTERVAL 1 DAY, ' ', sh.hour_end_time)ELSE CONCAT('".$fromdate."', ' ', sh.hour_end_time) END AS endtime,sh.npa_start_Time,sh.npa_end_time FROM tbl_shift_hours AS sh JOIN tbl_shift AS sf ON sf.shift_id = sh.shift_id WHERE sf.company_id = ".$company_id." AND sh.deleted_at = '0000-00-00 00:00:00' AND sf.deleted_at = '0000-00-00 00:00:00') AS q) AS mt ORDER BY mt.starttime ASC) AS st ON t1.created_at BETWEEN st.starttime AND st.endtime ".$cond." AND t1.id NOT IN(SELECT countbool_id FROM ".$data_insert_table." WHERE machine_id = ".$location_id.") GROUP BY t1.id ORDER BY t1.id ASC ) AS mt");
                    // echo $this->db->last_query();exit;
                    $result = $sql->num_rows() > 0 ? $sql->result() : "";
                    if($result):
                        $this->db->insert_batch($data_insert_table,$result);
                    endif;
                endif;
            endif;
        }
        echo "success.";
    }
    // end;

    // @Nilesh@27052024##PICL line data transfer 
    public function piclLineDataStore(){

        $last_day = date("Y-m-d",strtotime('-1 days'));
        // $last_day = date("Y-m-d",strtotime('2024-05-16'));
        // echo $last_day;exit;

        $res1 = $this->db->query("SELECT q.* FROM (select (case when (cast(`customer`.`updated_at` as date) is null) then 'N/A' else cast(`customer`.`updated_at` as date) end) AS `production_date`,(case when (cast(`customer`.`updated_at` as time) is null) then 'N/A' else cast(`customer`.`updated_at` as time) end) AS `production_time`,(case when (cast(`a`.`created_at` as time) between '08:30:01' and '20:30:00') then 'A' else 'B' end) AS `Shift`,5 AS `line_no`,'PSC Assembly Line 5' AS `line_name`,`a`.`mould_name` AS `Model`,(case when (`customer`.`customer_label` is null) then 'N/A' else `customer`.`customer_label` end) AS `c_no`,`a`.`wip_label` AS `wip`,`a`.`updated_at` AS `Shell_Press_Time`,(case when (`hvir`.`tag7202` is null) then 'N/A' else `hvir`.`tag7202` end) AS `Hvir_result`,(case when (`hvir`.`created_at` is null) then 'N/A' else `hvir`.`created_at` end) AS `hvir_datetime`,(case when (`noise`.`tag7207` is null) then 'N/A' else `noise`.`tag7207` end) AS `noise_result`,(case when (`noise`.`created_at` is null) then 'N/A' else `noise`.`created_at` end) AS `noise_datetime`,(case when (`panel`.`tag7222` is null) then 'N/A' else `panel`.`tag7222` end) AS `panel_result`,(case when (`panel`.`created_at` is null) then 'N/A' else `panel`.`created_at` end) AS `panel_datetime`,(case when (`customer`.`customer_label` is null) then 'N/A' else 'Pass' end) AS `customer_result`,(case when (`customer`.`updated_at` is null) then 'N/A' else `customer`.`updated_at` end) AS `customer_time` from ((((`wip_label_1` `a` left join (select `abc`.`id` AS `id`,`abc`.`created_at` AS `created_at`,`abc`.`tag7378` AS `tag7378`,`abc`.`tag7205` AS `tag7205`,`abc`.`tag7204` AS `tag7204`,`abc`.`tag7203` AS `tag7203`,`abc`.`tag7202` AS `tag7202`,`abc`.`tag7201` AS `tag7201`,`abc`.`rnk` AS `rnk` from (select `plc_floattable_16737`.`id` AS `id`,`plc_floattable_16737`.`created_at` AS `created_at`,`plc_floattable_16737`.`tag7378` AS `tag7378`,`plc_floattable_16737`.`tag7205` AS `tag7205`,`plc_floattable_16737`.`tag7204` AS `tag7204`,`plc_floattable_16737`.`tag7203` AS `tag7203`,`plc_floattable_16737`.`tag7202` AS `tag7202`,`plc_floattable_16737`.`tag7201` AS `tag7201`,row_number() OVER (PARTITION BY `plc_floattable_16737`.`tag7201` ORDER BY `plc_floattable_16737`.`created_at` desc )  AS `rnk` from `plc_floattable_16737`) `abc` where (`abc`.`rnk` = 1)) `hvir` on((`a`.`wip_label` = `hvir`.`tag7201`))) left join (select `abc`.`id` AS `id`,`abc`.`created_at` AS `created_at`,`abc`.`tag7379` AS `tag7379`,`abc`.`tag7210` AS `tag7210`,`abc`.`tag7209` AS `tag7209`,`abc`.`tag7208` AS `tag7208`,`abc`.`tag7207` AS `tag7207`,`abc`.`tag7206` AS `tag7206`,`abc`.`rnk` AS `rnk` from (select `plc_floattable_16738`.`id` AS `id`,`plc_floattable_16738`.`created_at` AS `created_at`,`plc_floattable_16738`.`tag7379` AS `tag7379`,`plc_floattable_16738`.`tag7210` AS `tag7210`,`plc_floattable_16738`.`tag7209` AS `tag7209`,`plc_floattable_16738`.`tag7208` AS `tag7208`,`plc_floattable_16738`.`tag7207` AS `tag7207`,`plc_floattable_16738`.`tag7206` AS `tag7206`,row_number() OVER (PARTITION BY `plc_floattable_16738`.`tag7206` ORDER BY `plc_floattable_16738`.`created_at` desc )  AS `rnk` from `plc_floattable_16738`) `abc` where (`abc`.`rnk` = 1)) `noise` on((`a`.`wip_label` = `noise`.`tag7206`))) left join (select `abc`.`id` AS `id`,`abc`.`created_at` AS `created_at`,`abc`.`tag7380` AS `tag7380`,`abc`.`tag7223` AS `tag7223`,`abc`.`tag7222` AS `tag7222`,`abc`.`tag7221` AS `tag7221`,`abc`.`rnk` AS `rnk` from (select `plc_floattable_16739`.`id` AS `id`,`plc_floattable_16739`.`created_at` AS `created_at`,`plc_floattable_16739`.`tag7380` AS `tag7380`,`plc_floattable_16739`.`tag7223` AS `tag7223`,`plc_floattable_16739`.`tag7222` AS `tag7222`,`plc_floattable_16739`.`tag7221` AS `tag7221`,row_number() OVER (PARTITION BY `plc_floattable_16739`.`tag7221` ORDER BY `plc_floattable_16739`.`created_at` desc )  AS `rnk` from `plc_floattable_16739`) `abc` where (`abc`.`rnk` = 1)) `panel` on((`a`.`wip_label` = `panel`.`tag7221`))) left join `customer_label_1` `customer` on((`a`.`wip_label` = `customer`.`wip_label`)))) AS q WHERE q.production_date = '".$last_day."'")->result() ?? array();
        if(!empty($res1)){
            $this->db->insert_batch("tbl_traceability_report_data",$res1);
        }

        $res2 = $this->db->query("SELECT q.* FROM (select (case when (cast(`customer`.`updated_at` as date) is null) then 'N/A' else cast(`customer`.`updated_at` as date) end) AS `production_date`,(case when (cast(`customer`.`updated_at` as time) is null) then 'N/A' else cast(`customer`.`updated_at` as time) end) AS `production_time`,(case when (cast(`a`.`created_at` as time) between '08:30:01' and '20:30:00') then 'A' else 'B' end) AS `Shift`,2 AS `line_no`,'PSC Assembly Line 2' AS `line_name`,`a`.`mould_name` AS `Model`,(case when (`customer`.`customer_label` is null) then 'N/A' else `customer`.`customer_label` end) AS `c_no`,`a`.`wip_label` AS `wip`,`a`.`updated_at` AS `Shell_Press_Time`,(case when (`hvir`.`tag8111` is null) then 'N/A' else `hvir`.`tag8111` end) AS `Hvir_result`,(case when (`hvir`.`created_at` is null) then 'N/A' else `hvir`.`created_at` end) AS `hvir_datetime`,(case when (`noise`.`tag8115` is null) then 'N/A' else `noise`.`tag8115` end) AS `noise_result`,(case when (`noise`.`created_at` is null) then 'N/A' else `noise`.`created_at` end) AS `noise_datetime`,(case when (`panel`.`tag8122` is null) then 'N/A' else `panel`.`tag8122` end) AS `panel_result`,(case when (`panel`.`created_at` is null) then 'N/A' else `panel`.`created_at` end) AS `panel_datetime`,(case when (`customer`.`customer_label` is null) then 'N/A' else 'Pass' end) AS `customer_result`,(case when (`customer`.`updated_at` is null) then 'N/A' else `customer`.`updated_at` end) AS `customer_time` from ((((`wip_label_4` `a` left join (select `abc`.`id` AS `id`,`abc`.`created_at` AS `created_at`,`abc`.`tag8113` AS `tag8113`,`abc`.`tag8112` AS `tag8112`,`abc`.`tag8111` AS `tag8111`,`abc`.`tag8110` AS `tag8110`,`abc`.`rnk` AS `rnk` from (select `plc_floattable_16790`.`id` AS `id`,`plc_floattable_16790`.`created_at` AS `created_at`,`plc_floattable_16790`.`tag8113` AS `tag8113`,`plc_floattable_16790`.`tag8112` AS `tag8112`,`plc_floattable_16790`.`tag8111` AS `tag8111`,`plc_floattable_16790`.`tag8110` AS `tag8110`,row_number() OVER (PARTITION BY `plc_floattable_16790`.`tag8110` ORDER BY `plc_floattable_16790`.`created_at` desc )  AS `rnk` from `plc_floattable_16790`) `abc` where (`abc`.`rnk` = 1)) `hvir` on((`a`.`wip_label` = `hvir`.`tag8110`))) left join (select `abc`.`id` AS `id`,`abc`.`created_at` AS `created_at`,`abc`.`tag8117` AS `tag8117`,`abc`.`tag8116` AS `tag8116`,`abc`.`tag8115` AS `tag8115`,`abc`.`tag8114` AS `tag8114`,`abc`.`rnk` AS `rnk` from (select `plc_floattable_16791`.`id` AS `id`,`plc_floattable_16791`.`created_at` AS `created_at`,`plc_floattable_16791`.`tag8117` AS `tag8117`,`plc_floattable_16791`.`tag8116` AS `tag8116`,`plc_floattable_16791`.`tag8115` AS `tag8115`,`plc_floattable_16791`.`tag8114` AS `tag8114`,row_number() OVER (PARTITION BY `plc_floattable_16791`.`tag8114` ORDER BY `plc_floattable_16791`.`created_at` desc )  AS `rnk` from `plc_floattable_16791`) `abc` where (`abc`.`rnk` = 1)) `noise` on((`a`.`wip_label` = `noise`.`tag8114`))) left join (select `abc`.`id` AS `id`,`abc`.`created_at` AS `created_at`,`abc`.`tag8124` AS `tag8124`,`abc`.`tag8123` AS `tag8123`,`abc`.`tag8122` AS `tag8122`,`abc`.`tag8121` AS `tag8121`,`abc`.`rnk` AS `rnk` from (select `plc_floattable_16792`.`id` AS `id`,`plc_floattable_16792`.`created_at` AS `created_at`,`plc_floattable_16792`.`tag8124` AS `tag8124`,`plc_floattable_16792`.`tag8123` AS `tag8123`,`plc_floattable_16792`.`tag8122` AS `tag8122`,`plc_floattable_16792`.`tag8121` AS `tag8121`,row_number() OVER (PARTITION BY `plc_floattable_16792`.`tag8121` ORDER BY `plc_floattable_16792`.`created_at` desc )  AS `rnk` from `plc_floattable_16792`) `abc` where (`abc`.`rnk` = 1)) `panel` on((`a`.`wip_label` = `panel`.`tag8121`))) left join `customer_label_4` `customer` on((`a`.`wip_label` = `customer`.`wip_label`)))) AS q WHERE q.production_date = '".$last_day."'")->result() ?? array();
        
        if(!empty($res2)){
            $this->db->insert_batch("tbl_traceability_report_data",$res2);
        }

        $res3 = $this->db->query("SELECT q.* FROM (select (case when (cast(`customer`.`updated_at` as date) is null) then 'N/A' else cast(`customer`.`updated_at` as date) end) AS `production_date`,(case when (cast(`customer`.`updated_at` as time) is null) then 'N/A' else cast(`customer`.`updated_at` as time) end) AS `production_time`,(case when (cast(`a`.`created_at` as time) between '08:30:01' and '20:30:00') then 'A' else 'B' end) AS `Shift`,4 AS `line_no`,'PSC Assembly Line 4' AS `line_name`,`a`.`mould_name` AS `Model`,(case when (`customer`.`customer_label` is null) then 'N/A' else `customer`.`customer_label` end) AS `c_no`,`a`.`wip_label` AS `wip`,`a`.`updated_at` AS `Shell_Press_Time`,(case when (`hvir`.`tag8023` is null) then 'N/A' else `hvir`.`tag8023` end) AS `Hvir_result`,(case when (`hvir`.`created_at` is null) then 'N/A' else `hvir`.`created_at` end) AS `hvir_datetime`,(case when (`noise`.`tag8027` is null) then 'N/A' else `noise`.`tag8027` end) AS `noise_result`,(case when (`noise`.`created_at` is null) then 'N/A' else `noise`.`created_at` end) AS `noise_datetime`,(case when (`panel`.`tag8031` is null) then 'N/A' else `panel`.`tag8031` end) AS `panel_result`,(case when (`panel`.`created_at` is null) then 'N/A' else `panel`.`created_at` end) AS `panel_datetime`,(case when (`customer`.`customer_label` is null) then 'N/A' else 'Pass' end) AS `customer_result`,(case when (`customer`.`updated_at` is null) then 'N/A' else `customer`.`updated_at` end) AS `customer_time` from ((((`wip_label_6` `a` left join (select `abc`.`id` AS `id`,`abc`.`created_at` AS `created_at`,`abc`.`tag8025` AS `tag8025`,`abc`.`tag8024` AS `tag8024`,`abc`.`tag8023` AS `tag8023`,`abc`.`tag8022` AS `tag8022`,`abc`.`tag8014` AS `tag8014`,`abc`.`tag8013` AS `tag8013`,`abc`.`tag8012` AS `tag8012`,`abc`.`tag8011` AS `tag8011`,`abc`.`rnk` AS `rnk` from (select `plc_floattable_16800`.`id` AS `id`,`plc_floattable_16800`.`created_at` AS `created_at`,`plc_floattable_16800`.`tag8025` AS `tag8025`,`plc_floattable_16800`.`tag8024` AS `tag8024`,`plc_floattable_16800`.`tag8023` AS `tag8023`,`plc_floattable_16800`.`tag8022` AS `tag8022`,`plc_floattable_16800`.`tag8014` AS `tag8014`,`plc_floattable_16800`.`tag8013` AS `tag8013`,`plc_floattable_16800`.`tag8012` AS `tag8012`,`plc_floattable_16800`.`tag8011` AS `tag8011`,row_number() OVER (PARTITION BY `plc_floattable_16800`.`tag8022` ORDER BY `plc_floattable_16800`.`created_at` desc )  AS `rnk` from `plc_floattable_16800`) `abc` where (`abc`.`rnk` = 1)) `hvir` on((`a`.`wip_label` = `hvir`.`tag8022`))) left join (select `abc`.`id` AS `id`,`abc`.`created_at` AS `created_at`,`abc`.`tag8029` AS `tag8029`,`abc`.`tag8028` AS `tag8028`,`abc`.`tag8027` AS `tag8027`,`abc`.`tag8026` AS `tag8026`,`abc`.`tag8018` AS `tag8018`,`abc`.`tag8017` AS `tag8017`,`abc`.`tag8016` AS `tag8016`,`abc`.`tag8015` AS `tag8015`,`abc`.`rnk` AS `rnk` from (select `plc_floattable_16801`.`id` AS `id`,`plc_floattable_16801`.`created_at` AS `created_at`,`plc_floattable_16801`.`tag8029` AS `tag8029`,`plc_floattable_16801`.`tag8028` AS `tag8028`,`plc_floattable_16801`.`tag8027` AS `tag8027`,`plc_floattable_16801`.`tag8026` AS `tag8026`,`plc_floattable_16801`.`tag8018` AS `tag8018`,`plc_floattable_16801`.`tag8017` AS `tag8017`,`plc_floattable_16801`.`tag8016` AS `tag8016`,`plc_floattable_16801`.`tag8015` AS `tag8015`,row_number() OVER (PARTITION BY `plc_floattable_16801`.`tag8026` ORDER BY `plc_floattable_16801`.`created_at` desc )  AS `rnk` from `plc_floattable_16801`) `abc` where (`abc`.`rnk` = 1)) `noise` on((`a`.`wip_label` = `noise`.`tag8026`))) left join (select `abc`.`id` AS `id`,`abc`.`created_at` AS `created_at`,`abc`.`tag8033` AS `tag8033`,`abc`.`tag8032` AS `tag8032`,`abc`.`tag8031` AS `tag8031`,`abc`.`tag8030` AS `tag8030`,`abc`.`rnk` AS `rnk` from (select `plc_floattable_16802`.`id` AS `id`,`plc_floattable_16802`.`created_at` AS `created_at`,`plc_floattable_16802`.`tag8033` AS `tag8033`,`plc_floattable_16802`.`tag8032` AS `tag8032`,`plc_floattable_16802`.`tag8031` AS `tag8031`,`plc_floattable_16802`.`tag8030` AS `tag8030`,row_number() OVER (PARTITION BY `plc_floattable_16802`.`tag8030` ORDER BY `plc_floattable_16802`.`created_at` desc )  AS `rnk` from `plc_floattable_16802`) `abc` where (`abc`.`rnk` = 1)) `panel` on((`a`.`wip_label` = `panel`.`tag8030`))) left join `customer_label_6` `customer` on((`a`.`wip_label` = `customer`.`wip_label`)))) AS q WHERE q.production_date = '".$last_day."'")->result() ?? array();

        if(!empty($res3)){
            $this->db->insert_batch("tbl_traceability_report_data",$res3);
        }

        $res4 = $this->db->query("SELECT q.* FROM (select (case when (cast(`customer`.`updated_at` as date) is null) then 'N/A' else cast(`customer`.`updated_at` as date) end) AS `production_date`,(case when (cast(`customer`.`updated_at` as time) is null) then 'N/A' else cast(`customer`.`updated_at` as time) end) AS `production_time`,(case when (cast(`a`.`created_at` as time) between '08:30:01' and '20:30:00') then 'A' else 'B' end) AS `Shift`,7 AS `line_no`,'PSC Assembly Line 7' AS `line_name`,`a`.`mould_name` AS `Model`,(case when (`customer`.`customer_label` is null) then 'N/A' else `customer`.`customer_label` end) AS `c_no`,`a`.`wip_label` AS `wip`,`a`.`updated_at` AS `Shell_Press_Time`,(case when (`hvir`.`tag8178` is null) then 'N/A' else `hvir`.`tag8178` end) AS `Hvir_result`,(case when (`hvir`.`created_at` is null) then 'N/A' else `hvir`.`created_at` end) AS `hvir_datetime`,(case when (`noise`.`tag8182` is null) then 'N/A' else `noise`.`tag8182` end) AS `noise_result`,(case when (`noise`.`created_at` is null) then 'N/A' else `noise`.`created_at` end) AS `noise_datetime`,(case when (`panel`.`tag8190` is null) then 'N/A' else `panel`.`tag8190` end) AS `panel_result`,(case when (`panel`.`created_at` is null) then 'N/A' else `panel`.`created_at` end) AS `panel_datetime`,(case when (`customer`.`customer_label` is null) then 'N/A' else 'Pass' end) AS `customer_result`,(case when (`customer`.`updated_at` is null) then 'N/A' else `customer`.`updated_at` end) AS `customer_time` from ((((`wip_label_7` `a` left join (select `abc`.`id` AS `id`,`abc`.`created_at` AS `created_at`,`abc`.`tag8180` AS `tag8180`,`abc`.`tag8179` AS `tag8179`,`abc`.`tag8178` AS `tag8178`,`abc`.`tag8177` AS `tag8177`,`abc`.`rnk` AS `rnk` from (select `plc_floattable_16815`.`id` AS `id`,`plc_floattable_16815`.`created_at` AS `created_at`,`plc_floattable_16815`.`tag8180` AS `tag8180`,`plc_floattable_16815`.`tag8179` AS `tag8179`,`plc_floattable_16815`.`tag8178` AS `tag8178`,`plc_floattable_16815`.`tag8177` AS `tag8177`,row_number() OVER (PARTITION BY `plc_floattable_16815`.`tag8177` ORDER BY `plc_floattable_16815`.`created_at` desc )  AS `rnk` from `plc_floattable_16815`) `abc` where (`abc`.`rnk` = 1)) `hvir` on((`a`.`wip_label` = `hvir`.`tag8177`))) left join (select `abc`.`id` AS `id`,`abc`.`created_at` AS `created_at`,`abc`.`tag8184` AS `tag8184`,`abc`.`tag8183` AS `tag8183`,`abc`.`tag8182` AS `tag8182`,`abc`.`tag8181` AS `tag8181`,`abc`.`rnk` AS `rnk` from (select `plc_floattable_16816`.`id` AS `id`,`plc_floattable_16816`.`created_at` AS `created_at`,`plc_floattable_16816`.`tag8184` AS `tag8184`,`plc_floattable_16816`.`tag8183` AS `tag8183`,`plc_floattable_16816`.`tag8182` AS `tag8182`,`plc_floattable_16816`.`tag8181` AS `tag8181`,row_number() OVER (PARTITION BY `plc_floattable_16816`.`tag8181` ORDER BY `plc_floattable_16816`.`created_at` desc )  AS `rnk` from `plc_floattable_16816`) `abc` where (`abc`.`rnk` = 1)) `noise` on((`a`.`wip_label` = `noise`.`tag8181`))) left join (select `abc`.`id` AS `id`,`abc`.`created_at` AS `created_at`,`abc`.`tag8192` AS `tag8192`,`abc`.`tag8191` AS `tag8191`,`abc`.`tag8190` AS `tag8190`,`abc`.`tag8189` AS `tag8189`,`abc`.`rnk` AS `rnk` from (select `plc_floattable_16817`.`id` AS `id`,`plc_floattable_16817`.`created_at` AS `created_at`,`plc_floattable_16817`.`tag8192` AS `tag8192`,`plc_floattable_16817`.`tag8191` AS `tag8191`,`plc_floattable_16817`.`tag8190` AS `tag8190`,`plc_floattable_16817`.`tag8189` AS `tag8189`,row_number() OVER (PARTITION BY `plc_floattable_16817`.`tag8189` ORDER BY `plc_floattable_16817`.`created_at` desc )  AS `rnk` from `plc_floattable_16817`) `abc` where (`abc`.`rnk` = 1)) `panel` on((`a`.`wip_label` = `panel`.`tag8189`))) left join `customer_label_7` `customer` on((`a`.`wip_label` = `customer`.`wip_label`)))) AS q WHERE q.production_date = '".$last_day."'")->result() ?? array();
        // echo "<pre>";print_r($res4);exit;
        if(!empty($res4)){
            $this->db->insert_batch("tbl_traceability_report_data",$res4);
        }

        $res5 = $this->db->query("SELECT q.* FROM (select (case when (cast(`customer`.`updated_at` as date) is null) then 'N/A' else cast(`customer`.`updated_at` as date) end) AS `production_date`,(case when (cast(`customer`.`updated_at` as time) is null) then 'N/A' else cast(`customer`.`updated_at` as time) end) AS `production_time`,(case when (cast(`a`.`created_at` as time) between '08:30:01' and '20:30:00') then 'A' else 'B' end) AS `Shift`,8 AS `line_no`,'PSC Assembly Line 8' AS `line_name`,`a`.`mould_name` AS `Model`,(case when (`customer`.`customer_label` is null) then 'N/A' else `customer`.`customer_label` end) AS `c_no`,`a`.`wip_label` AS `wip`,`a`.`updated_at` AS `Shell_Press_Time`,(case when (`hvir`.`tag8126` is null) then 'N/A' else `hvir`.`tag8126` end) AS `Hvir_result`,(case when (`hvir`.`created_at` is null) then 'N/A' else `hvir`.`created_at` end) AS `hvir_datetime`,(case when (`noise`.`tag8130` is null) then 'N/A' else `noise`.`tag8130` end) AS `noise_result`,(case when (`noise`.`created_at` is null) then 'N/A' else `noise`.`created_at` end) AS `noise_datetime`,(case when (`panel`.`tag8134` is null) then 'N/A' else `panel`.`tag8134` end) AS `panel_result`,(case when (`panel`.`created_at` is null) then 'N/A' else `panel`.`created_at` end) AS `panel_datetime`,(case when (`customer`.`customer_label` is null) then 'N/A' else 'Pass' end) AS `customer_result`,(case when (`customer`.`updated_at` is null) then 'N/A' else `customer`.`updated_at` end) AS `customer_time` from ((((`wip_label_8` `a` left join (select `abc`.`id` AS `id`,`abc`.`created_at` AS `created_at`,`abc`.`tag8128` AS `tag8128`,`abc`.`tag8127` AS `tag8127`,`abc`.`tag8126` AS `tag8126`,`abc`.`tag8125` AS `tag8125`,`abc`.`rnk` AS `rnk` from (select `plc_floattable_16820`.`id` AS `id`,`plc_floattable_16820`.`created_at` AS `created_at`,`plc_floattable_16820`.`tag8128` AS `tag8128`,`plc_floattable_16820`.`tag8127` AS `tag8127`,`plc_floattable_16820`.`tag8126` AS `tag8126`,`plc_floattable_16820`.`tag8125` AS `tag8125`,row_number() OVER (PARTITION BY `plc_floattable_16820`.`tag8125` ORDER BY `plc_floattable_16820`.`created_at` desc )  AS `rnk` from `plc_floattable_16820`) `abc` where (`abc`.`rnk` = 1)) `hvir` on((`a`.`wip_label` = `hvir`.`tag8125`))) left join (select `abc`.`id` AS `id`,`abc`.`created_at` AS `created_at`,`abc`.`tag8132` AS `tag8132`,`abc`.`tag8131` AS `tag8131`,`abc`.`tag8130` AS `tag8130`,`abc`.`tag8129` AS `tag8129`,`abc`.`rnk` AS `rnk` from (select `plc_floattable_16821`.`id` AS `id`,`plc_floattable_16821`.`created_at` AS `created_at`,`plc_floattable_16821`.`tag8132` AS `tag8132`,`plc_floattable_16821`.`tag8131` AS `tag8131`,`plc_floattable_16821`.`tag8130` AS `tag8130`,`plc_floattable_16821`.`tag8129` AS `tag8129`,row_number() OVER (PARTITION BY `plc_floattable_16821`.`tag8129` ORDER BY `plc_floattable_16821`.`created_at` desc )  AS `rnk` from `plc_floattable_16821`) `abc` where (`abc`.`rnk` = 1)) `noise` on((`a`.`wip_label` = `noise`.`tag8129`))) left join (select `abc`.`id` AS `id`,`abc`.`created_at` AS `created_at`,`abc`.`tag8136` AS `tag8136`,`abc`.`tag8135` AS `tag8135`,`abc`.`tag8134` AS `tag8134`,`abc`.`tag8133` AS `tag8133`,`abc`.`rnk` AS `rnk` from (select `plc_floattable_16822`.`id` AS `id`,`plc_floattable_16822`.`created_at` AS `created_at`,`plc_floattable_16822`.`tag8136` AS `tag8136`,`plc_floattable_16822`.`tag8135` AS `tag8135`,`plc_floattable_16822`.`tag8134` AS `tag8134`,`plc_floattable_16822`.`tag8133` AS `tag8133`,row_number() OVER (PARTITION BY `plc_floattable_16822`.`tag8133` ORDER BY `plc_floattable_16822`.`created_at` desc )  AS `rnk` from `plc_floattable_16822`) `abc` where (`abc`.`rnk` = 1)) `panel` on((`a`.`wip_label` = `panel`.`tag8133`))) left join `customer_label_8` `customer` on((`a`.`wip_label` = `customer`.`wip_label`)))) AS q WHERE q.production_date = '".$last_day."'")->result() ?? array();
        // echo "<pre>";print_r($res5);exit;
        if(!empty($res5)){
            $this->db->insert_batch("tbl_traceability_report_data",$res5);
        }
        echo "success";
        
        // echo "<pre>";print_r($res1);exit;

    }
    // end
    // @Nilesh@08042024@amber data transfer minutes wise 
    public function amberPrPlanDataInsert(){
        $module_id = $this->input->get("module_id");
        $location_id = $this->input->get("location_id");
        $fromdate_filter = $this->input->get("fromdate");
        if(!$module_id){
            echo "Module Id requried!";
            return false;
        }
        $machine_list = $this->IOTModel->moduleWiseLoction($module_id,$location_id);
        if(empty($machine_list)){
            echo "Loction not found!";
            return false;
        }
        
        $company_id = $machine_list[0]->company_id ?? 0;
        $today_date = !empty($fromdate_filter) ? $fromdate_filter : date('Y-m-d');
        $shiftStart = $this->SitefunctionIot->get_id_wise_shift($company_id,"asc");
        $shiftstarttime = !empty($shiftStart->start_time) ? $today_date.' '.$shiftStart->start_time : '';
        $total_hours = $this->SitefunctionIot->get_data_by_id("tbl_shift","company_id",$company_id,"SUM(total_hours) as total_hours",array(),"","","","row");
        $shift_hours = !empty($total_hours) && !empty($total_hours->total_hours) ? $total_hours->total_hours : 0;
        $checkToday = strtotime(CURRENT_DATETIME); // CURRENT_DATETIME
        if(strtotime($shiftstarttime) <= $checkToday){
            $fromdate = date('Y-m-d',strtotime($today_date));
        }else{
            $fromdate = date('Y-m-d',strtotime('-1 day',strtotime($today_date)));
        }
        $shift_fromdate = $fromdate.' '.$shiftStart->start_time;
        $shift_enddate = date("Y-m-d H:i:s", strtotime('+'.$shift_hours.' hours', strtotime($shift_fromdate)));

        if(strtotime($shift_fromdate) > $checkToday ){
            echo "fromdate date cannot be greater than the current date.";
            return false;
        }
        if(strtotime($shift_enddate) > $checkToday){
            $shift_enddate = CURRENT_DATETIME;
        }  
        foreach ($machine_list as $key => $value) {
            $location_id = $value->location_id ?? 0;
            $location_name = $value->location_name ?? '';
            // $tablename = "plc_floattable_".$value->location_id."_countbool"; //"plc_floattable_".$location_id."_processed_q1_2024";
            $tablename = "plc_floattable_".$value->location_id;
            $production_tag = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$location_id,"CONCAT('tag',tag_id) AS tag_id",array("parameter_datatype"=>"23","deleted_at"=>"0000-00-00 00:00:00","parameter_name"=>"counter"),"","","","row")->tag_id ?? "";
            $machine_status_tag = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$location_id,"CONCAT('tag',tag_id) AS tag_id",array("virtual_production_status"=>"1","deleted_at"=>"0000-00-00 00:00:00","parameter_name"=>"boolean"),"","","","row")->tag_id ?? "";
            if($production_tag && $machine_status_tag):
                // get last created at inserted data 
                $cond = "WHERE t1.created_at BETWEEN '".$shift_fromdate."' AND '".$shift_enddate."'";
                if($this->db->table_exists($tablename)) :          
                    $sql = $this->db->query("SELECT mt.company_id,mt.module_id,mt.countbool_id,mt.report_date,mt.report_time,'".$fromdate."' AS shift_date,mt.starttime_working,mt.endtime_working,mt.shift,mt.machine_id,mt.machine_name,mt.model_id,mt.model_name,mt.ideal_cycle_time,mt.per_min_ideal_cycle_time_min,mt.npa,mt.available_minutes,mt.uptime,mt.downtime,ifnull(mt.plan_production,0) AS plan_production,mt.active_multipler,(CASE WHEN mt.per_min_ideal_cycle_time_min > 1 THEN ROUND((CASE WHEN mt.ideal_cycle_time IS NOT NULL THEN (mt.ideal_cycle_time / 60000) ELSE 1 END),2) ELSE 1 END) AS ict_frequency,mt.machine_production,mt.actual_production,ifnull(mt.performance,0) AS performance,ifnull(mt.availability,0) AS availability,ifnull(mt.quality,0) AS quality,ifnull(ROUND((mt.performance * mt.availability * mt.quality) / 10000,2),0) AS oee,mt.created_at FROM(SELECT t1.id AS countbool_id,DATE(t1.created_at) AS report_date,TIME(t1.created_at) AS report_time,st.starttime AS starttime_working,st.endtime AS endtime_working,st.shift_name AS shift,".$company_id." AS company_id,".$module_id." AS module_id,".$location_id." AS machine_id,'".$location_name."' AS machine_name,ifnull(p1.model_id,0) AS model_id,ifnull(p1.mould_name,'') AS model_name,ifnull(p1.ideal_cycle_time,0) AS ideal_cycle_time,ROUND(CASE WHEN p1.ideal_cycle_time IS NOT NULL THEN (p1.ideal_cycle_time / 60000) ELSE 0 END,2) AS per_min_ideal_cycle_time_min,(CASE WHEN t1.created_at BETWEEN st.npa_start_time AND st.npa_end_time THEN 1  ELSE 0 END) AS npa,(CASE WHEN ".$machine_status_tag." IS NOT NULL THEN 1 - (CASE WHEN t1.created_at BETWEEN st.npa_start_time AND st.npa_end_time THEN 1  ELSE 0 END) ELSE 0 END) AS available_minutes,CASE WHEN t1.".$machine_status_tag." = 1 THEN 1 ELSE 0 END AS uptime,CASE WHEN t1.".$machine_status_tag." = 0 THEN 1 ELSE 0 END AS downtime,(CASE WHEN (CASE WHEN t1.created_at BETWEEN st.npa_start_time AND st.npa_end_time THEN 1  ELSE 0 END) = 0 THEN ROUND(p1.total_plan_production / p1.available_minutes,2) ELSE 0 END) AS plan_production,ifnull(p1.active_cavities,0) AS active_multipler,ifnull(p1.ict_frequency,0) AS ict_frequency,t1.".$production_tag." as machine_production,ROUND(t1.".$production_tag." * (CASE WHEN p1.active_cavities IS NOT NULL AND p1.active_cavities > 0 THEN p1.active_cavities ELSE 1 END)) AS actual_production,ROUND(((((CASE WHEN p1.ideal_cycle_time IS NOT NULL THEN (p1.ideal_cycle_time / 60000) ELSE 0 END) * (CASE WHEN t1.".$production_tag." IS NOT NULL THEN t1.".$production_tag." ELSE 0 END)) / (CASE WHEN t1.".$machine_status_tag." = 1 THEN 1 ELSE 0 END)) * 100),2) AS performance,ROUND((((CASE WHEN t1.".$machine_status_tag." = 1 THEN 1 ELSE 0 END) * (CASE WHEN p1.ict_frequency > 0 THEN p1.ict_frequency ELSE 1 END)) / (CASE WHEN ".$machine_status_tag." IS NOT NULL AND p1.total_plan_production IS NOT NULL THEN 1 - (CASE WHEN t1.created_at BETWEEN st.npa_start_time AND st.npa_end_time THEN 1  ELSE 0 END) ELSE 0 END)) * 100 ,2) AS availability,ROUND((((CASE WHEN t1.".$production_tag." IS NOT NULL THEN t1.".$production_tag." ELSE 0 END) - 0) / (CASE WHEN t1.".$production_tag." IS NOT NULL THEN t1.".$production_tag." ELSE 0 END) ) * 100 ,2) AS quality,t1.created_at FROM  ".$tablename." AS t1 LEFT JOIN tbl_production_planning_data AS  p1 ON t1.created_at BETWEEN p1.starttime_working AND p1.endtime_working AND p1.resource_id = ".$location_id." JOIN (SELECT mt.shift_name,mt.starttime,mt.endtime,(CASE WHEN mt.npa_start_Time != '00:00:00' THEN CONCAT(DATE(mt.starttime),' ',mt.npa_start_Time) ELSE '0000-00-00 00:00:00' END) AS npa_start_time,(CASE WHEN mt.npa_end_time != '00:00:00' THEN CONCAT(DATE(mt.endtime),' ',mt.npa_end_time) ELSE '0000-00-00 00:00:00' END) AS npa_end_time,mt.available_minutes,mt.npa_time FROM (SELECT q.shift_name,q.npa_time,(CASE WHEN q.starttime >= q.endtime THEN CONCAT(q.starttime + INTERVAL -1 DAY) ELSE q.starttime END) AS starttime,q.endtime,q.npa_start_Time,q.npa_end_time,ROUND(((TIMESTAMPDIFF(SECOND,(CASE WHEN q.starttime >= q.endtime THEN CONCAT(q.starttime + INTERVAL -1 DAY) ELSE q.starttime END),q.endtime)) / 60) - q.npa_time) AS available_minutes FROM(SELECT sf.shift_name,sh.npa_time,CASE WHEN sh.hour_start_time >= '00:00:01' AND sh.hour_end_time < (SELECT start_time FROM tbl_shift WHERE company_id = ".$company_id." ORDER BY shift_id ASC LIMIT 1) THEN CONCAT('".$fromdate."' + INTERVAL 1 DAY, ' ', sh.hour_start_time) ELSE CONCAT('".$fromdate."', ' ', sh.hour_start_time) END AS starttime,CASE WHEN sh.hour_end_time >= '00:00:01' AND sh.hour_end_time < (SELECT start_time FROM tbl_shift WHERE company_id = ".$company_id." ORDER BY shift_id ASC LIMIT 1) THEN CONCAT('".$fromdate."' + INTERVAL 1 DAY, ' ', sh.hour_end_time)ELSE CONCAT('".$fromdate."', ' ', sh.hour_end_time) END AS endtime,sh.npa_start_Time,sh.npa_end_time FROM tbl_shift_hours AS sh JOIN tbl_shift AS sf ON sf.shift_id = sh.shift_id WHERE sf.company_id = ".$company_id." AND sh.deleted_at = '0000-00-00 00:00:00' AND sf.deleted_at = '0000-00-00 00:00:00') AS q) AS mt ORDER BY mt.starttime ASC) AS st ON t1.created_at BETWEEN st.starttime AND st.endtime ".$cond." AND t1.id NOT IN(SELECT countbool_id FROM tbl_amber_pr_plan_production_data WHERE machine_id = ".$location_id.") GROUP BY t1.id ORDER BY t1.id ASC ) AS mt");
                    $result = $sql->num_rows() > 0 ? $sql->result() : "";
                    if($result):
                        $this->db->insert_batch("tbl_amber_pr_plan_production_data",$result);
                    endif;
                endif;
            endif;
        }
        echo "success.";
    }

    // @Nilesh@29052024 parvartaka data transfer 
    public function pravartakaPlanDataInsert(){
        $module_id = $this->input->get("module_id");
        $location_id = $this->input->get("location_id");
        $fromdate_filter = $this->input->get("fromdate");
        if(!$module_id){
            echo "Module Id requried!";
            return false;
        }
        $machine_list = $this->IOTModel->moduleWiseLoction($module_id,$location_id);
        // echo "<pre>";print_r($machine_list);exit;
        if(empty($machine_list)){
            echo "Loction not found!";
            return false;
        }
        
        $company_id = $machine_list[0]->company_id ?? 0;
        $today_date = !empty($fromdate_filter) ? $fromdate_filter : date('Y-m-d');
        $shiftStart = $this->SitefunctionIot->get_id_wise_shift($company_id,"asc");
        $shiftstarttime = !empty($shiftStart->start_time) ? $today_date.' '.$shiftStart->start_time : '';
        $total_hours = $this->SitefunctionIot->get_data_by_id("tbl_shift","company_id",$company_id,"SUM(total_hours) as total_hours",array(),"","","","row");
        $shift_hours = !empty($total_hours) && !empty($total_hours->total_hours) ? $total_hours->total_hours : 0;
        $checkToday = strtotime(CURRENT_DATETIME); // CURRENT_DATETIME
        if(strtotime($shiftstarttime) <= $checkToday){
            $fromdate = date('Y-m-d',strtotime($today_date));
        }else{
            $fromdate = date('Y-m-d',strtotime('-1 day',strtotime($today_date)));
        }
        $shift_fromdate = $fromdate.' '.$shiftStart->start_time;
        $shift_enddate = date("Y-m-d H:i:s", strtotime('+'.$shift_hours.' hours', strtotime($shift_fromdate)));

        if(strtotime($shift_fromdate) > $checkToday ){
            echo "fromdate date cannot be greater than the current date.";
            return false;
        }
        if(strtotime($shift_enddate) > $checkToday){
            $shift_enddate = CURRENT_DATETIME;
        }  
        foreach ($machine_list as $key => $value) {
            $location_id = $value->location_id ?? 0;
            $location_name = $value->location_name ?? '';
            $tablename = "plc_floattable_".$value->location_id."_countbool"; //"plc_floattable_".$location_id."_processed_q1_2024";
            $tablename = "plc_floattable_".$value->location_id;
            $production_tag = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$location_id,"CONCAT('tag',tag_id) AS tag_id",array("parameter_datatype"=>"23","deleted_at"=>"0000-00-00 00:00:00","parameter_name"=>"counter"),"","","","row")->tag_id ?? "";
            $machine_status_tag = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$location_id,"CONCAT('tag',tag_id) AS tag_id",array("virtual_production_status"=>"1","deleted_at"=>"0000-00-00 00:00:00","parameter_name"=>"boolean"),"","","","row")->tag_id ?? "";

            // echo "location id : ".$location_id." location Name : ".$location_name." production tag : ".$production_tag." Machine status tag : ".$machine_status_tag."<br>";

            if($production_tag && $machine_status_tag):
                // get last created at inserted data 
                $cond = "WHERE t1.created_at BETWEEN '".$shift_fromdate."' AND '".$shift_enddate."'";
                if($this->db->table_exists($tablename)) : 
                    
                    $sql = $this->db->query("SELECT mt.company_id,mt.module_id,mt.countbool_id,mt.report_date,mt.report_time,'".$fromdate."' AS shift_date,mt.starttime_working,mt.endtime_working,mt.shift,mt.machine_id,mt.machine_name,mt.model_id,mt.model_name,mt.ideal_cycle_time,mt.per_min_ideal_cycle_time_min,mt.npa,mt.available_minutes,mt.uptime,mt.downtime,ifnull(mt.plan_production,0) AS plan_production,mt.active_multipler,(CASE WHEN mt.per_min_ideal_cycle_time_min > 1 THEN ROUND((CASE WHEN mt.ideal_cycle_time IS NOT NULL THEN (mt.ideal_cycle_time / 60000) ELSE 1 END),2) ELSE 1 END) AS ict_frequency,mt.machine_production,mt.actual_production,ifnull(mt.performance,0) AS performance,ifnull(mt.availability,0) AS availability,ifnull(mt.quality,0) AS quality,ifnull(ROUND((mt.performance * mt.availability * mt.quality) / 10000,2),0) AS oee,mt.created_at FROM(SELECT t1.id AS countbool_id,DATE(t1.created_at) AS report_date,TIME(t1.created_at) AS report_time,st.starttime AS starttime_working,st.endtime AS endtime_working,st.shift_name AS shift,".$company_id." AS company_id,".$module_id." AS module_id,".$location_id." AS machine_id,'".$location_name."' AS machine_name,ifnull(p1.model_id,0) AS model_id,ifnull(p1.mould_name,'') AS model_name,ifnull(p1.ideal_cycle_time,0) AS ideal_cycle_time,ROUND(CASE WHEN p1.ideal_cycle_time IS NOT NULL THEN (p1.ideal_cycle_time / 60000) ELSE 0 END,2) AS per_min_ideal_cycle_time_min,(CASE WHEN t1.created_at BETWEEN st.npa_start_time AND st.npa_end_time THEN 1  ELSE 0 END) AS npa,(CASE WHEN ".$machine_status_tag." IS NOT NULL THEN 1 - (CASE WHEN t1.created_at BETWEEN st.npa_start_time AND st.npa_end_time THEN 1  ELSE 0 END) ELSE 0 END) AS available_minutes,CASE WHEN t1.".$machine_status_tag." = 1 THEN 1 ELSE 0 END AS uptime,CASE WHEN t1.".$machine_status_tag." = 0 THEN 1 ELSE 0 END AS downtime,(CASE WHEN (CASE WHEN t1.created_at BETWEEN st.npa_start_time AND st.npa_end_time THEN 1  ELSE 0 END) = 0 THEN ROUND(p1.total_plan_production / p1.available_minutes,2) ELSE 0 END) AS plan_production,ifnull(p1.active_cavities,0) AS active_multipler,ifnull(p1.ict_frequency,0) AS ict_frequency,t1.".$production_tag." as machine_production,ROUND(t1.".$production_tag." * (CASE WHEN p1.active_cavities IS NOT NULL AND p1.active_cavities > 0 THEN p1.active_cavities ELSE 1 END)) AS actual_production,ROUND(((((CASE WHEN p1.ideal_cycle_time IS NOT NULL THEN (p1.ideal_cycle_time / 60000) ELSE 0 END) * (CASE WHEN t1.".$production_tag." IS NOT NULL THEN t1.".$production_tag." ELSE 0 END)) / (CASE WHEN t1.".$machine_status_tag." = 1 THEN 1 ELSE 0 END)) * 100),2) AS performance,ROUND((((CASE WHEN t1.".$machine_status_tag." = 1 THEN 1 ELSE 0 END) * (CASE WHEN p1.ict_frequency > 0 THEN p1.ict_frequency ELSE 1 END)) / (CASE WHEN ".$machine_status_tag." IS NOT NULL AND p1.total_plan_production IS NOT NULL THEN 1 - (CASE WHEN t1.created_at BETWEEN st.npa_start_time AND st.npa_end_time THEN 1  ELSE 0 END) ELSE 0 END)) * 100 ,2) AS availability,ROUND((((CASE WHEN t1.".$production_tag." IS NOT NULL THEN t1.".$production_tag." ELSE 0 END) - 0) / (CASE WHEN t1.".$production_tag." IS NOT NULL THEN t1.".$production_tag." ELSE 0 END) ) * 100 ,2) AS quality,t1.created_at FROM  ".$tablename." AS t1 LEFT JOIN tbl_production_planning_data AS  p1 ON t1.created_at BETWEEN p1.starttime_working AND p1.endtime_working AND p1.resource_id = ".$location_id." JOIN (SELECT mt.shift_name,mt.starttime,mt.endtime,(CASE WHEN mt.npa_start_Time != '00:00:00' THEN CONCAT(DATE(mt.starttime),' ',mt.npa_start_Time) ELSE '0000-00-00 00:00:00' END) AS npa_start_time,(CASE WHEN mt.npa_end_time != '00:00:00' THEN CONCAT(DATE(mt.endtime),' ',mt.npa_end_time) ELSE '0000-00-00 00:00:00' END) AS npa_end_time,mt.available_minutes,mt.npa_time FROM (SELECT q.shift_name,q.npa_time,(CASE WHEN q.starttime >= q.endtime THEN CONCAT(q.starttime + INTERVAL -1 DAY) ELSE q.starttime END) AS starttime,q.endtime,q.npa_start_Time,q.npa_end_time,ROUND(((TIMESTAMPDIFF(SECOND,(CASE WHEN q.starttime >= q.endtime THEN CONCAT(q.starttime + INTERVAL -1 DAY) ELSE q.starttime END),q.endtime)) / 60) - q.npa_time) AS available_minutes FROM(SELECT sf.shift_name,sh.npa_time,CASE WHEN sh.hour_start_time >= '00:00:01' AND sh.hour_end_time < (SELECT start_time FROM tbl_shift WHERE company_id = ".$company_id." ORDER BY shift_id ASC LIMIT 1) THEN CONCAT('".$fromdate."' + INTERVAL 1 DAY, ' ', sh.hour_start_time) ELSE CONCAT('".$fromdate."', ' ', sh.hour_start_time) END AS starttime,CASE WHEN sh.hour_end_time >= '00:00:01' AND sh.hour_end_time < (SELECT start_time FROM tbl_shift WHERE company_id = ".$company_id." ORDER BY shift_id ASC LIMIT 1) THEN CONCAT('".$fromdate."' + INTERVAL 1 DAY, ' ', sh.hour_end_time)ELSE CONCAT('".$fromdate."', ' ', sh.hour_end_time) END AS endtime,sh.npa_start_Time,sh.npa_end_time FROM tbl_shift_hours AS sh JOIN tbl_shift AS sf ON sf.shift_id = sh.shift_id WHERE sf.company_id = ".$company_id." AND sh.deleted_at = '0000-00-00 00:00:00' AND sf.deleted_at = '0000-00-00 00:00:00') AS q) AS mt ORDER BY mt.starttime ASC) AS st ON t1.created_at BETWEEN st.starttime AND st.endtime ".$cond." AND t1.id NOT IN(SELECT countbool_id FROM tbl_pravartaka_plan_production_data WHERE machine_id = ".$location_id.") GROUP BY t1.id ORDER BY t1.id ASC ) AS mt");
                    
                    // $sql = $this->db->query("SELECT mt.company_id,mt.module_id,mt.countbool_id,mt.report_date,mt.report_time,'".$fromdate."' AS shift_date,mt.starttime_working,mt.endtime_working,mt.shift,mt.machine_id,mt.machine_name,mt.model_id,mt.model_name,mt.ideal_cycle_time,mt.per_min_ideal_cycle_time_min,mt.npa,mt.available_minutes,mt.uptime,mt.downtime,ifnull(mt.plan_production,0) AS plan_production,mt.active_multipler,(CASE WHEN mt.per_min_ideal_cycle_time_min > 1 THEN ROUND((CASE WHEN mt.ideal_cycle_time IS NOT NULL THEN (mt.ideal_cycle_time / 60000) ELSE 1 END),2) ELSE 1 END) AS ict_frequency,mt.machine_production,mt.actual_production,ifnull(mt.performance,0) AS performance,ifnull(mt.availability,0) AS availability,ifnull(mt.quality,0) AS quality,ifnull(ROUND((mt.performance * mt.availability * mt.quality) / 10000,2),0) AS oee,mt.created_at FROM(SELECT t1.id AS countbool_id,DATE(t1.created_at) AS report_date,TIME(t1.created_at) AS report_time,st.starttime AS starttime_working,st.endtime AS endtime_working,st.shift_name AS shift,".$company_id." AS company_id,".$module_id." AS module_id,".$location_id." AS machine_id,'".$location_name."' AS machine_name,ifnull(p1.model_id,0) AS model_id,ifnull(p1.mould_name,'') AS model_name,ifnull(p1.ideal_cycle_time,0) AS ideal_cycle_time,ROUND(CASE WHEN p1.ideal_cycle_time IS NOT NULL THEN (p1.ideal_cycle_time / 60000) ELSE 0 END,2) AS per_min_ideal_cycle_time_min,(CASE WHEN t1.created_at BETWEEN st.npa_start_time AND st.npa_end_time THEN 1  ELSE 0 END) AS npa,(CASE WHEN ".$machine_status_tag." IS NOT NULL THEN 1 - (CASE WHEN t1.created_at BETWEEN st.npa_start_time AND st.npa_end_time THEN 1  ELSE 0 END) ELSE 0 END) AS available_minutes,CASE WHEN t1.".$machine_status_tag." = 1 THEN 1 ELSE 0 END AS uptime,CASE WHEN t1.".$machine_status_tag." = 0 THEN 1 ELSE 0 END AS downtime,(CASE WHEN (CASE WHEN t1.created_at BETWEEN st.npa_start_time AND st.npa_end_time THEN 1  ELSE 0 END) = 0 THEN ROUND(p1.total_plan_production / p1.available_minutes,2) ELSE 0 END) AS plan_production,ifnull(p1.active_cavities,0) AS active_multipler,ifnull(p1.ict_frequency,0) AS ict_frequency,t1.".$production_tag." as machine_production,ROUND(t1.".$production_tag." * (CASE WHEN p1.active_cavities IS NOT NULL AND p1.active_cavities > 0 THEN p1.active_cavities ELSE 1 END)) AS actual_production,ROUND(((((CASE WHEN p1.ideal_cycle_time IS NOT NULL THEN (p1.ideal_cycle_time / 60000) ELSE 0 END) * (CASE WHEN t1.".$production_tag." IS NOT NULL THEN t1.".$production_tag." ELSE 0 END)) / (CASE WHEN t1.".$machine_status_tag." = 1 THEN 1 ELSE 0 END)) * 100),2) AS performance,ROUND((((CASE WHEN t1.".$machine_status_tag." = 1 THEN 1 ELSE 0 END) * (CASE WHEN p1.ict_frequency > 0 THEN p1.ict_frequency ELSE 1 END)) / (CASE WHEN ".$machine_status_tag." IS NOT NULL AND p1.total_plan_production IS NOT NULL THEN 1 - (CASE WHEN t1.created_at BETWEEN st.npa_start_time AND st.npa_end_time THEN 1  ELSE 0 END) ELSE 0 END)) * 100 ,2) AS availability,ROUND((((CASE WHEN t1.".$production_tag." IS NOT NULL THEN t1.".$production_tag." ELSE 0 END) - 0) / (CASE WHEN t1.".$production_tag." IS NOT NULL THEN t1.".$production_tag." ELSE 0 END) ) * 100 ,2) AS quality,t1.created_at FROM  ".$tablename." AS t1 LEFT JOIN tbl_production_planning_data AS  p1 ON t1.created_at BETWEEN p1.starttime_working AND p1.endtime_working AND p1.resource_id = ".$location_id." JOIN (SELECT mt.shift_name,mt.starttime,mt.endtime,(CASE WHEN mt.npa_start_Time != '00:00:00' THEN CONCAT(DATE(mt.starttime),' ',mt.npa_start_Time) ELSE '0000-00-00 00:00:00' END) AS npa_start_time,(CASE WHEN mt.npa_end_time != '00:00:00' THEN CONCAT(DATE(mt.endtime),' ',mt.npa_end_time) ELSE '0000-00-00 00:00:00' END) AS npa_end_time,mt.available_minutes,mt.npa_time FROM (SELECT q.shift_name,q.npa_time,(CASE WHEN q.starttime >= q.endtime THEN CONCAT(q.starttime + INTERVAL -1 DAY) ELSE q.starttime END) AS starttime,q.endtime,q.npa_start_Time,q.npa_end_time,ROUND(((TIMESTAMPDIFF(SECOND,(CASE WHEN q.starttime >= q.endtime THEN CONCAT(q.starttime + INTERVAL -1 DAY) ELSE q.starttime END),q.endtime)) / 60) - q.npa_time) AS available_minutes FROM(SELECT sf.shift_name,sh.npa_time,CASE WHEN sh.hour_start_time >= '00:00:00' AND sh.hour_end_time < (SELECT start_time FROM tbl_shift WHERE company_id = ".$company_id." ORDER BY shift_id ASC LIMIT 1) THEN CONCAT('".$fromdate."' + INTERVAL 1 DAY, ' ', sh.hour_start_time) ELSE CONCAT('".$fromdate."', ' ', sh.hour_start_time) END AS starttime,CASE WHEN sh.hour_end_time >= '00:00:00' AND sh.hour_end_time < (SELECT start_time FROM tbl_shift WHERE company_id = ".$company_id." ORDER BY shift_id ASC LIMIT 1) THEN CONCAT('".$fromdate."' + INTERVAL 1 DAY, ' ', sh.hour_end_time)ELSE CONCAT('".$fromdate."', ' ', sh.hour_end_time) END AS endtime,sh.npa_start_Time,sh.npa_end_time FROM tbl_shift_hours AS sh JOIN tbl_shift AS sf ON sf.shift_id = sh.shift_id WHERE sf.company_id = ".$company_id." AND sh.deleted_at = '0000-00-00 00:00:00' AND sf.deleted_at = '0000-00-00 00:00:00') AS q) AS mt ORDER BY mt.starttime ASC) AS st ON t1.created_at BETWEEN st.starttime AND st.endtime ".$cond." AND t1.id NOT IN(SELECT countbool_id FROM tbl_pravartaka_plan_production_data WHERE machine_id = ".$location_id.") GROUP BY t1.id ORDER BY t1.id ASC ) AS mt");
                    // echo $this->db->last_query();exit;
                    $result = $sql->num_rows() > 0 ? $sql->result() : "";
                    if($result):
                        $this->db->insert_batch("tbl_pravartaka_plan_production_data",$result);
                    endif;
                endif;
            endif;
        }
        echo "success.";
    }
    // end

    // @Nilesh@29052024 minda data transfer for  module(Horizontal Injection Moulding) module id : 4 
    public function mindaPlanDataInsert(){
        $module_id = $this->input->get("module_id");
        $location_id = $this->input->get("location_id");
        $fromdate_filter = $this->input->get("fromdate");
        if(!$module_id){
            echo "Module Id requried!";
            return false;
        }
        $machine_list = $this->IOTModel->moduleWiseLoction($module_id,$location_id);
        // echo "<pre>";print_r($machine_list);exit;
        if(empty($machine_list)){
            echo "Loction not found!";
            return false;
        }
        
        $company_id = $machine_list[0]->company_id ?? 0;
        $today_date = !empty($fromdate_filter) ? $fromdate_filter : date('Y-m-d');
        $shiftStart = $this->SitefunctionIot->get_id_wise_shift($company_id,"asc");
        $shiftstarttime = !empty($shiftStart->start_time) ? $today_date.' '.$shiftStart->start_time : '';
        $total_hours = $this->SitefunctionIot->get_data_by_id("tbl_shift","company_id",$company_id,"SUM(total_hours) as total_hours",array(),"","","","row");
        $shift_hours = !empty($total_hours) && !empty($total_hours->total_hours) ? $total_hours->total_hours : 0;
        $checkToday = strtotime(CURRENT_DATETIME); // CURRENT_DATETIME
        if(strtotime($shiftstarttime) <= $checkToday){
            $fromdate = date('Y-m-d',strtotime($today_date));
        }else{
            $fromdate = date('Y-m-d',strtotime('-1 day',strtotime($today_date)));
        }
        $shift_fromdate = $fromdate.' '.$shiftStart->start_time;
        $shift_enddate = date("Y-m-d H:i:s", strtotime('+'.$shift_hours.' hours', strtotime($shift_fromdate)));

        if(strtotime($shift_fromdate) > $checkToday ){
            echo "fromdate date cannot be greater than the current date.";
            return false;
        }
        if(strtotime($shift_enddate) > $checkToday){
            $shift_enddate = CURRENT_DATETIME;
        }  
        foreach ($machine_list as $key => $value) {
            $location_id = $value->location_id ?? 0;
            $location_name = $value->location_name ?? '';
            // $tablename = "plc_floattable_".$value->location_id."_countbool"; //"plc_floattable_".$location_id."_processed_q1_2024";
            $tablename = "plc_floattable_".$value->location_id;
            $production_tag = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$location_id,"CONCAT('tag',tag_id) AS tag_id",array("parameter_datatype"=>"23","deleted_at"=>"0000-00-00 00:00:00","parameter_name"=>"counter"),"","","","row")->tag_id ?? "";
            $machine_status_tag = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$location_id,"CONCAT('tag',tag_id) AS tag_id",array("virtual_production_status"=>"1","deleted_at"=>"0000-00-00 00:00:00","parameter_name"=>"boolean"),"","","","row")->tag_id ?? "";

            // echo "location id : ".$location_id." location Name : ".$location_name." production tag : ".$production_tag." Machine status tag : ".$machine_status_tag."<br>";

            if($production_tag && $machine_status_tag):
                // get last created at inserted data 
                $cond = "WHERE t1.created_at BETWEEN '".$shift_fromdate."' AND '".$shift_enddate."'";
                if($this->db->table_exists($tablename)) :          
                    $sql = $this->db->query("SELECT mt.company_id,mt.module_id,mt.countbool_id,mt.report_date,mt.report_time,'".$fromdate."' AS shift_date,mt.starttime_working,mt.endtime_working,mt.shift,mt.machine_id,mt.machine_name,mt.model_id,mt.model_name,mt.ideal_cycle_time,mt.per_min_ideal_cycle_time_min,mt.npa,mt.available_minutes,mt.uptime,mt.downtime,ifnull(mt.plan_production,0) AS plan_production,mt.active_multipler,(CASE WHEN mt.per_min_ideal_cycle_time_min > 1 THEN ROUND((CASE WHEN mt.ideal_cycle_time IS NOT NULL THEN (mt.ideal_cycle_time / 60000) ELSE 1 END),2) ELSE 1 END) AS ict_frequency,mt.machine_production,mt.actual_production,ifnull(mt.performance,0) AS performance,ifnull(mt.availability,0) AS availability,ifnull(mt.quality,0) AS quality,ifnull(ROUND((mt.performance * mt.availability * mt.quality) / 10000,2),0) AS oee,mt.created_at FROM(SELECT t1.id AS countbool_id,DATE(t1.created_at) AS report_date,TIME(t1.created_at) AS report_time,st.starttime AS starttime_working,st.endtime AS endtime_working,st.shift_name AS shift,".$company_id." AS company_id,".$module_id." AS module_id,".$location_id." AS machine_id,'".$location_name."' AS machine_name,ifnull(p1.model_id,0) AS model_id,ifnull(p1.mould_name,'') AS model_name,ifnull(p1.ideal_cycle_time,0) AS ideal_cycle_time,ROUND(CASE WHEN p1.ideal_cycle_time IS NOT NULL THEN (p1.ideal_cycle_time / 60000) ELSE 0 END,2) AS per_min_ideal_cycle_time_min,(CASE WHEN t1.created_at BETWEEN st.npa_start_time AND st.npa_end_time THEN 1  ELSE 0 END) AS npa,(CASE WHEN ".$machine_status_tag." IS NOT NULL AND p1.total_plan_production IS NOT NULL THEN 1 - (CASE WHEN t1.created_at BETWEEN st.npa_start_time AND st.npa_end_time THEN 1  ELSE 0 END) ELSE 0 END) AS available_minutes,CASE WHEN t1.".$machine_status_tag." = 1 THEN 1 ELSE 0 END AS uptime,CASE WHEN t1.".$machine_status_tag." = 0 THEN 1 ELSE 0 END AS downtime,(CASE WHEN (CASE WHEN t1.created_at BETWEEN st.npa_start_time AND st.npa_end_time THEN 1  ELSE 0 END) = 0 THEN ROUND(p1.total_plan_production / p1.available_minutes,2) ELSE 0 END) AS plan_production,ifnull(p1.active_cavities,0) AS active_multipler,ifnull(p1.ict_frequency,0) AS ict_frequency,t1.".$production_tag." as machine_production,ROUND(t1.".$production_tag." * (CASE WHEN p1.active_cavities IS NOT NULL AND p1.active_cavities > 0 THEN p1.active_cavities ELSE 1 END)) AS actual_production,ROUND(((((CASE WHEN p1.ideal_cycle_time IS NOT NULL THEN (p1.ideal_cycle_time / 60000) ELSE 0 END) * (CASE WHEN t1.".$production_tag." IS NOT NULL THEN t1.".$production_tag." ELSE 0 END)) / (CASE WHEN t1.".$machine_status_tag." = 1 THEN 1 ELSE 0 END)) * 100),2) AS performance,ROUND((((CASE WHEN t1.".$machine_status_tag." = 1 THEN 1 ELSE 0 END) * (CASE WHEN p1.ict_frequency > 0 THEN p1.ict_frequency ELSE 1 END)) / (CASE WHEN ".$machine_status_tag." IS NOT NULL AND p1.total_plan_production IS NOT NULL THEN 1 - (CASE WHEN t1.created_at BETWEEN st.npa_start_time AND st.npa_end_time THEN 1  ELSE 0 END) ELSE 0 END)) * 100 ,2) AS availability,ROUND((((CASE WHEN t1.".$production_tag." IS NOT NULL THEN t1.".$production_tag." ELSE 0 END) - 0) / (CASE WHEN t1.".$production_tag." IS NOT NULL THEN t1.".$production_tag." ELSE 0 END) ) * 100 ,2) AS quality,t1.created_at FROM  ".$tablename." AS t1 LEFT JOIN tbl_production_planning_data AS  p1 ON t1.created_at BETWEEN p1.starttime_working AND p1.endtime_working AND p1.resource_id = ".$location_id." JOIN (SELECT mt.shift_name,mt.starttime,mt.endtime,(CASE WHEN mt.npa_start_Time != '00:00:00' THEN CONCAT(DATE(mt.starttime),' ',mt.npa_start_Time) ELSE '0000-00-00 00:00:00' END) AS npa_start_time,(CASE WHEN mt.npa_end_time != '00:00:00' THEN CONCAT(DATE(mt.endtime),' ',mt.npa_end_time) ELSE '0000-00-00 00:00:00' END) AS npa_end_time,mt.available_minutes,mt.npa_time FROM (SELECT q.shift_name,q.npa_time,(CASE WHEN q.starttime >= q.endtime THEN CONCAT(q.starttime + INTERVAL -1 DAY) ELSE q.starttime END) AS starttime,q.endtime,q.npa_start_Time,q.npa_end_time,ROUND(((TIMESTAMPDIFF(SECOND,(CASE WHEN q.starttime >= q.endtime THEN CONCAT(q.starttime + INTERVAL -1 DAY) ELSE q.starttime END),q.endtime)) / 60) - q.npa_time) AS available_minutes FROM(SELECT sf.shift_name,sh.npa_time,CASE WHEN sh.hour_start_time >= '00:00:01' AND sh.hour_end_time < (SELECT start_time FROM tbl_shift WHERE company_id = ".$company_id." ORDER BY shift_id ASC LIMIT 1) THEN CONCAT('".$fromdate."' + INTERVAL 1 DAY, ' ', sh.hour_start_time) ELSE CONCAT('".$fromdate."', ' ', sh.hour_start_time) END AS starttime,CASE WHEN sh.hour_end_time >= '00:00:01' AND sh.hour_end_time < (SELECT start_time FROM tbl_shift WHERE company_id = ".$company_id." ORDER BY shift_id ASC LIMIT 1) THEN CONCAT('".$fromdate."' + INTERVAL 1 DAY, ' ', sh.hour_end_time)ELSE CONCAT('".$fromdate."', ' ', sh.hour_end_time) END AS endtime,sh.npa_start_Time,sh.npa_end_time FROM tbl_shift_hours AS sh JOIN tbl_shift AS sf ON sf.shift_id = sh.shift_id WHERE sf.company_id = ".$company_id." AND sh.deleted_at = '0000-00-00 00:00:00' AND sf.deleted_at = '0000-00-00 00:00:00') AS q) AS mt ORDER BY mt.starttime ASC) AS st ON t1.created_at BETWEEN st.starttime AND st.endtime ".$cond." AND t1.id NOT IN(SELECT countbool_id FROM tbl_minda_plan_production_data_4 WHERE machine_id = ".$location_id.") GROUP BY t1.id ORDER BY t1.id ASC ) AS mt");
                    // echo $this->db->last_query();exit;
                    $result = $sql->num_rows() > 0 ? $sql->result() : "";
                    if($result):
                        $this->db->insert_batch("tbl_minda_plan_production_data_4",$result);
                    endif;
                endif;
            endif;
        }
        echo "success.";
    }
    // end
    // @Nilesh@29052024 minda data transfer 
    public function amberkasnaPlanDataInsert(){
        $module_id = $this->input->get("module_id");
        $location_id = $this->input->get("location_id");
        $fromdate_filter = $this->input->get("fromdate");
        if(!$module_id){
            echo "Module Id requried!";
            return false;
        }
        $machine_list = $this->IOTModel->moduleWiseLoction($module_id,$location_id);
        // echo "<pre>";print_r($machine_list);exit;
        if(empty($machine_list)){
            echo "Loction not found!";
            return false;
        }
        
        $company_id = $machine_list[0]->company_id ?? 0;
        $today_date = !empty($fromdate_filter) ? $fromdate_filter : date('Y-m-d');
        $shiftStart = $this->SitefunctionIot->get_id_wise_shift($company_id,"asc");
        $shiftstarttime = !empty($shiftStart->start_time) ? $today_date.' '.$shiftStart->start_time : '';
        $total_hours = $this->SitefunctionIot->get_data_by_id("tbl_shift","company_id",$company_id,"SUM(total_hours) as total_hours",array(),"","","","row");
        $shift_hours = !empty($total_hours) && !empty($total_hours->total_hours) ? $total_hours->total_hours : 0;
        $checkToday = strtotime(CURRENT_DATETIME); // CURRENT_DATETIME
        if(strtotime($shiftstarttime) <= $checkToday){
            $fromdate = date('Y-m-d',strtotime($today_date));
        }else{
            $fromdate = date('Y-m-d',strtotime('-1 day',strtotime($today_date)));
        }
        $shift_fromdate = $fromdate.' '.$shiftStart->start_time;
        $shift_enddate = date("Y-m-d H:i:s", strtotime('+'.$shift_hours.' hours', strtotime($shift_fromdate)));

        if(strtotime($shift_fromdate) > $checkToday ){
            echo "fromdate date cannot be greater than the current date.";
            return false;
        }
        if(strtotime($shift_enddate) > $checkToday){
            $shift_enddate = CURRENT_DATETIME;
        }  
        foreach ($machine_list as $key => $value) {
            $location_id = $value->location_id ?? 0;
            $location_name = $value->location_name ?? '';
            // $tablename = "plc_floattable_".$value->location_id."_countbool"; //"plc_floattable_".$location_id."_processed_q1_2024";
            $tablename = "plc_floattable_".$value->location_id;
            $production_tag = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$location_id,"CONCAT('tag',tag_id) AS tag_id",array("parameter_datatype"=>"23","deleted_at"=>"0000-00-00 00:00:00","parameter_name"=>"counter"),"","","","row")->tag_id ?? "";
            $machine_status_tag = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$location_id,"CONCAT('tag',tag_id) AS tag_id",array("virtual_production_status"=>"1","deleted_at"=>"0000-00-00 00:00:00","parameter_name"=>"boolean"),"","","","row")->tag_id ?? "";

            // echo "location id : ".$location_id." location Name : ".$location_name." production tag : ".$production_tag." Machine status tag : ".$machine_status_tag."<br>";

            if($production_tag && $machine_status_tag):
                // get last created at inserted data 
                $cond = "WHERE t1.created_at BETWEEN '".$shift_fromdate."' AND '".$shift_enddate."'";
                if($this->db->table_exists($tablename)) :          
                    $sql = $this->db->query("SELECT mt.company_id,mt.module_id,mt.countbool_id,mt.report_date,mt.report_time,'".$fromdate."' AS shift_date,mt.starttime_working,mt.endtime_working,mt.shift,mt.machine_id,mt.machine_name,mt.model_id,mt.model_name,mt.ideal_cycle_time,mt.per_min_ideal_cycle_time_min,mt.npa,mt.available_minutes,mt.uptime,mt.downtime,ifnull(mt.plan_production,0) AS plan_production,mt.active_multipler,(CASE WHEN mt.per_min_ideal_cycle_time_min > 1 THEN ROUND((CASE WHEN mt.ideal_cycle_time IS NOT NULL THEN (mt.ideal_cycle_time / 60000) ELSE 1 END),2) ELSE 1 END) AS ict_frequency,mt.machine_production,mt.actual_production,ifnull(mt.performance,0) AS performance,ifnull(mt.availability,0) AS availability,ifnull(mt.quality,0) AS quality,ifnull(ROUND((mt.performance * mt.availability * mt.quality) / 10000,2),0) AS oee,mt.created_at FROM(SELECT t1.id AS countbool_id,DATE(t1.created_at) AS report_date,TIME(t1.created_at) AS report_time,st.starttime AS starttime_working,st.endtime AS endtime_working,st.shift_name AS shift,".$company_id." AS company_id,".$module_id." AS module_id,".$location_id." AS machine_id,'".$location_name."' AS machine_name,ifnull(p1.model_id,0) AS model_id,ifnull(p1.mould_name,'') AS model_name,ifnull(p1.ideal_cycle_time,0) AS ideal_cycle_time,ROUND(CASE WHEN p1.ideal_cycle_time IS NOT NULL THEN (p1.ideal_cycle_time / 60000) ELSE 0 END,2) AS per_min_ideal_cycle_time_min,(CASE WHEN t1.created_at BETWEEN st.npa_start_time AND st.npa_end_time THEN 1  ELSE 0 END) AS npa,(CASE WHEN ".$machine_status_tag." IS NOT NULL THEN 1 - (CASE WHEN t1.created_at BETWEEN st.npa_start_time AND st.npa_end_time THEN 1  ELSE 0 END) ELSE 0 END) AS available_minutes,CASE WHEN t1.".$machine_status_tag." = 1 THEN 1 ELSE 0 END AS uptime,CASE WHEN t1.".$machine_status_tag." = 0 THEN 1 ELSE 0 END AS downtime,(CASE WHEN (CASE WHEN t1.created_at BETWEEN st.npa_start_time AND st.npa_end_time THEN 1  ELSE 0 END) = 0 THEN ROUND(p1.total_plan_production / p1.available_minutes,2) ELSE 0 END) AS plan_production,ifnull(p1.active_cavities,0) AS active_multipler,ifnull(p1.ict_frequency,0) AS ict_frequency,t1.".$production_tag." as machine_production,ROUND(t1.".$production_tag." * (CASE WHEN p1.active_cavities IS NOT NULL AND p1.active_cavities > 0 THEN p1.active_cavities ELSE 1 END)) AS actual_production,ROUND(((((CASE WHEN p1.ideal_cycle_time IS NOT NULL THEN (p1.ideal_cycle_time / 60000) ELSE 0 END) * (CASE WHEN t1.".$production_tag." IS NOT NULL THEN t1.".$production_tag." ELSE 0 END)) / (CASE WHEN t1.".$machine_status_tag." = 1 THEN 1 ELSE 0 END)) * 100),2) AS performance,ROUND((((CASE WHEN t1.".$machine_status_tag." = 1 THEN 1 ELSE 0 END) * (CASE WHEN p1.ict_frequency > 0 THEN p1.ict_frequency ELSE 1 END)) / (CASE WHEN ".$machine_status_tag." IS NOT NULL AND p1.total_plan_production IS NOT NULL THEN 1 - (CASE WHEN t1.created_at BETWEEN st.npa_start_time AND st.npa_end_time THEN 1  ELSE 0 END) ELSE 0 END)) * 100 ,2) AS availability,ROUND((((CASE WHEN t1.".$production_tag." IS NOT NULL THEN t1.".$production_tag." ELSE 0 END) - 0) / (CASE WHEN t1.".$production_tag." IS NOT NULL THEN t1.".$production_tag." ELSE 0 END) ) * 100 ,2) AS quality,t1.created_at FROM  ".$tablename." AS t1 LEFT JOIN tbl_production_planning_data AS  p1 ON t1.created_at BETWEEN p1.starttime_working AND p1.endtime_working AND p1.resource_id = ".$location_id." JOIN (SELECT mt.shift_name,mt.starttime,mt.endtime,(CASE WHEN mt.npa_start_Time != '00:00:00' THEN CONCAT(DATE(mt.starttime),' ',mt.npa_start_Time) ELSE '0000-00-00 00:00:00' END) AS npa_start_time,(CASE WHEN mt.npa_end_time != '00:00:00' THEN CONCAT(DATE(mt.endtime),' ',mt.npa_end_time) ELSE '0000-00-00 00:00:00' END) AS npa_end_time,mt.available_minutes,mt.npa_time FROM (SELECT q.shift_name,q.npa_time,(CASE WHEN q.starttime >= q.endtime THEN CONCAT(q.starttime + INTERVAL -1 DAY) ELSE q.starttime END) AS starttime,q.endtime,q.npa_start_Time,q.npa_end_time,ROUND(((TIMESTAMPDIFF(SECOND,(CASE WHEN q.starttime >= q.endtime THEN CONCAT(q.starttime + INTERVAL -1 DAY) ELSE q.starttime END),q.endtime)) / 60) - q.npa_time) AS available_minutes FROM(SELECT sf.shift_name,sh.npa_time,CASE WHEN sh.hour_start_time >= '00:00:01' AND sh.hour_end_time < (SELECT start_time FROM tbl_shift WHERE company_id = ".$company_id." ORDER BY shift_id ASC LIMIT 1) THEN CONCAT('".$fromdate."' + INTERVAL 1 DAY, ' ', sh.hour_start_time) ELSE CONCAT('".$fromdate."', ' ', sh.hour_start_time) END AS starttime,CASE WHEN sh.hour_end_time >= '00:00:01' AND sh.hour_end_time < (SELECT start_time FROM tbl_shift WHERE company_id = ".$company_id." ORDER BY shift_id ASC LIMIT 1) THEN CONCAT('".$fromdate."' + INTERVAL 1 DAY, ' ', sh.hour_end_time)ELSE CONCAT('".$fromdate."', ' ', sh.hour_end_time) END AS endtime,sh.npa_start_Time,sh.npa_end_time FROM tbl_shift_hours AS sh JOIN tbl_shift AS sf ON sf.shift_id = sh.shift_id WHERE sf.company_id = ".$company_id." AND sh.deleted_at = '0000-00-00 00:00:00' AND sf.deleted_at = '0000-00-00 00:00:00') AS q) AS mt ORDER BY mt.starttime ASC) AS st ON t1.created_at BETWEEN st.starttime AND st.endtime ".$cond." AND t1.id NOT IN(SELECT countbool_id FROM tbl_amber_kasna_plan_production_data WHERE machine_id = ".$location_id.") GROUP BY t1.id ORDER BY t1.id ASC ) AS mt");
                    // AND p1.total_plan_production IS NOT NULL
                    // echo $this->db->last_query();exit;
                    $result = $sql->num_rows() > 0 ? $sql->result() : "";
                    if($result):
                        $this->db->insert_batch("tbl_amber_kasna_plan_production_data",$result);
                    endif;
                endif;
            endif;
        }
        echo "success.";
    }
    // end

    // @Nilesh@11062024 dabur data transfer cron
    public function microServiceDaburDataTransfer(){

        $company_id = $this->input->get("company_id");

        $fromdate_filter = $this->input->get("fromdate");
        if(!$company_id){
            echo "Company Id requried!";
            return false;
        }
        $today_date = !empty($fromdate_filter) ? $fromdate_filter : date('Y-m-d');
        $shiftStart = $this->SitefunctionIot->get_id_wise_shift($company_id,"asc");
        $shiftstarttime = !empty($shiftStart->start_time) ? $today_date.' '.$shiftStart->start_time : '';
        $total_hours = $this->SitefunctionIot->get_data_by_id("tbl_shift","company_id",$company_id,"SUM(total_hours) as total_hours",array(),"","","","row");
        $shift_hours = !empty($total_hours) && !empty($total_hours->total_hours) ? $total_hours->total_hours : 0;
        $checkToday = strtotime(CURRENT_DATETIME); // CURRENT_DATETIME
        if(strtotime($shiftstarttime) <= $checkToday){
            $fromdate = date('Y-m-d',strtotime($today_date));
        }else{
            $fromdate = date('Y-m-d',strtotime('-1 day',strtotime($today_date)));
        }
        $shift_fromdate = $fromdate.' '.$shiftStart->start_time;
        $shift_enddate = date("Y-m-d H:i:s", strtotime('+'.$shift_hours.' hours', strtotime($shift_fromdate)));

        if(strtotime($shift_fromdate) > $checkToday ){
            echo "fromdate date cannot be greater than the current date.";
            return false;
        }
        if(strtotime($shift_enddate) > $checkToday){
            $shift_enddate = CURRENT_DATETIME;
        }  

        $cond1 = ' WHERE created_at BETWEEN "'.$shift_fromdate.'" AND "'.$shift_enddate.'" '; 

        // // resource 17884 
        $location_table17884 = "plc_floattable_17884";

        $location_name1 = $this->SitefunctionIot->get_data_by_id("locations","location_id",17884,"location_name")[0]->location_name ?? "";

        $result1 = $this->db->query("SELECT id AS row_id,'17884' AS location_id,'".$location_name1."' AS location_name,tag7679 AS mc_speed,tag7680 AS run_time,tag7681 AS ideal_time,tag7682 AS fault_time,tag7683 AS good_production,tag7684 AS bad_production,tag7685 AS total_production,tag7686 AS availability,tag7687 AS performance,tag7688 AS quality,tag7689 AS OEE,tag7690 AS shift,TIME(created_at) AS shift_hour,'".$fromdate."' AS shift_date,created_at FROM $location_table17884 ".$cond1." AND id NOT IN(SELECT row_id FROM tbl_dabur_micro_services_data WHERE location_id = 17884) ORDER BY id ASC")->result() ?? "";

        if(!empty($result1)):
            $this->db->insert_batch("tbl_dabur_micro_services_data",$result1);
        endif;
        // resource 17885 
        $location_table17885 = "plc_floattable_17885";

        $location_name2 = $this->SitefunctionIot->get_data_by_id("locations","location_id",17885,"location_name")[0]->location_name ?? "";

        $result2 = $this->db->query("SELECT id AS row_id,'17885' AS location_id,'".$location_name2."' AS location_name,tag7691 AS mc_speed,tag7692 AS run_time,tag7693 AS ideal_time,tag7694 AS fault_time,tag7695 AS good_production,tag7696 AS bad_production,tag7697 AS total_production,tag7698 AS availability,tag7699 AS performance,tag7700 AS quality,tag7701 AS OEE,tag7702 AS shift,TIME(created_at) AS shift_hour,'".$fromdate."' AS shift_date,created_at FROM $location_table17885 ".$cond1." AND id NOT IN(SELECT row_id FROM tbl_dabur_micro_services_data WHERE location_id = 17885) ORDER BY id ASC")->result() ?? "";
        if(!empty($result2)):
            $this->db->insert_batch("tbl_dabur_micro_services_data",$result2);
        endif;
        // resource 17886 
        $location_table17886 = "plc_floattable_17886";

        $location_name3 = $this->SitefunctionIot->get_data_by_id("locations","location_id",17886,"location_name")[0]->location_name ?? "";
        $result3 = $this->db->query("SELECT id AS row_id,'17886' AS location_id,'".$location_name3."' AS location_name,tag7703 AS mc_speed,tag7704 AS run_time,tag7705 AS ideal_time,tag7706 AS fault_time,tag7707 AS good_production,tag7708 AS bad_production,tag7709 AS total_production,tag7710 AS availability,tag7711 AS performance,tag7712 AS quality,tag7713 AS OEE,tag7714 AS shift,TIME(created_at) AS shift_hour,'".$fromdate."' AS shift_date,created_at FROM $location_table17886 ".$cond1." AND id NOT IN(SELECT row_id FROM tbl_dabur_micro_services_data WHERE location_id = 17886) ORDER BY id ASC")->result() ?? "";

        if(!empty($result3)):
            $this->db->insert_batch("tbl_dabur_micro_services_data",$result3);
        endif;
        // resource 17887
        $location_table17887 = "plc_floattable_17887";

        $location_name4 = $this->SitefunctionIot->get_data_by_id("locations","location_id",17887,"location_name")[0]->location_name ?? "";
        $result4 = $this->db->query("SELECT id AS row_id,'17887' AS location_id,'".$location_name4."' AS location_name,tag7715 AS mc_speed,tag7716 AS run_time,tag7717 AS ideal_time,tag7718 AS fault_time,tag7719 AS good_production,tag7720 AS bad_production,tag7721 AS total_production,tag7722 AS availability,tag7723 AS performance,tag7724 AS quality,tag7725 AS OEE,tag7726 AS shift,TIME(created_at) AS shift_hour,'".$fromdate."' AS shift_date,created_at FROM $location_table17887 ".$cond1." AND id NOT IN(SELECT row_id FROM tbl_dabur_micro_services_data WHERE location_id = 17887) ORDER BY id ASC")->result() ?? "";

        if(!empty($result4)):
            $this->db->insert_batch("tbl_dabur_micro_services_data",$result4);
        endif;
        // resource 17888
        $location_table17888 = "plc_floattable_17888";

        $location_name5 = $this->SitefunctionIot->get_data_by_id("locations","location_id",17888,"location_name")[0]->location_name ?? "";
        $result5 = $this->db->query("SELECT id AS row_id,'17888' AS location_id,'".$location_name5."' AS location_name,tag7727 AS mc_speed,tag7728 AS run_time,tag7729 AS ideal_time,tag7730 AS fault_time,tag7731 AS good_production,tag7732 AS bad_production,tag7733 AS total_production,tag7734 AS availability,tag7735 AS performance,tag7736 AS quality,tag7737 AS OEE,tag7738 AS shift,TIME(created_at) AS shift_hour,'".$fromdate."' AS shift_date,created_at FROM $location_table17888 ".$cond1." AND id NOT IN(SELECT row_id FROM tbl_dabur_micro_services_data WHERE location_id = 17888) ORDER BY id ASC")->result() ?? "";

        if(!empty($result5)):
            $this->db->insert_batch("tbl_dabur_micro_services_data",$result5);
        endif;

        echo "success.";
    } 
    // end

    // parvartaka Data Transfer function 
    public function parvartakaEMSDataTransfer(){
        $selected_date = $this->input->get("todate");
        $quarter_type = $this->input->get("quarter");
        $module_id = $this->input->get('module_id');
        $location_id = $this->input->get("location_id");
        if(!$module_id){
            echo "Module Id Required!";
            return false;
        }
        $resources_array = $this->IOTModel->moduleWiseLoction($module_id,$location_id);
        $company_id = $resources_array[0]->company_id ?? 0;
        // echo "<pre>";print_r($resources_array);exit;

        $today = !empty($selected_date) ? $selected_date : date('Y-m-d');
        $shiftdays = $this->SitefunctionIot->get_id_wise_shift($company_id,"asc");
        $startTimett = !empty($shiftdays->start_time) ? $shiftdays->start_time : '00:00:00';
        $shiftstarttime = $today.' '.$startTimett;

        // $checkToday = strtotime(CURRENT_DATETIME);
        $checkToday = strtotime(CURRENT_DATETIME." -1 hours");
        if(strtotime($shiftstarttime) <= $checkToday){
            $fromdate = date('Y-m-d',strtotime($today));
            // $fromdate = date('Y-m-d');
        }else{
            $fromdate = date('Y-m-d',strtotime('-1 days'));
        }

        $shift_data = $this->SitefunctionIot->get_shift_hours($company_id,$fromdate); // shift hour list
        // echo $this->db->last_query();exit;
        // echo "<pre>";print_r($shift_data);exit;
        $insert_array = array();
        $error = "";
        foreach($shift_data as $key => $value){
            $starttime = $value->starttime ?? '';
            $endtime = $value->endtime ?? '';

            if(strtotime($starttime) > strtotime(CURRENT_DATETIME) || strtotime($endtime) > strtotime(CURRENT_DATETIME)){
                // echo "starttime : ".$starttime." endtime : ".$endtime; echo"<br>";
                continue;
            }
            $next_hour_start = date("Y-m-d H:i:s",strtotime($endtime." +1 hours"));
            if(strtotime($endtime) < strtotime(CURRENT_DATETIME)) {
                foreach ($resources_array as $key => $row) {
                    $arg_array = array("DATE(report_date)"=>$fromdate,"starttime" => $starttime,"endtime"=>$endtime);
                    $check_already = $this->SitefunctionIot->get_data_by_id("tbl_pravartaka_energy_module_data","resource_id",$row->location_id,"*",$arg_array);
                    if(!empty($check_already) && count($check_already) > 0) {
                        continue;
                    }
                    // echo "location Id : ".$row->location_id.", location Name : ".$row->location_name.", ";
                    // row table 
                    if($quarter_type){
                        $year = date('Y',strtotime($fromdate));
                        $row_table = "plc_floattable_".$row->location_id."_".$quarter_type."_".$year;
                        if(!$this->db->table_exists($row_table)){
                            $row_table = "plc_floattable_".$row->location_id;
                        }
                    }else{
                        $row_table = "plc_floattable_".$row->location_id;
                    }
                    // echo $row_table;exit;
                    // KW tag
                    $kw_tag = $this->db->query("SELECT CONCAT('tag',tag_id) AS kw_tag FROM ank_tags WHERE resource_id = ".$row->location_id." AND tag_type = 'Frequency' AND deleted_at = '0000-00-00 00:00:00';")->row()->kw_tag ?? ''; //KW
                    $kw_sum = 0;
                    $frq_avg = 0;
                    if($kw_tag != "") {
                        if ($this->db->field_exists($kw_tag, $row_table)) {
                            $kw_sum = $this->db->query("SELECT ROUND(SUM(".$kw_tag."),2) AS wk_sum FROM ".$row_table." WHERE created_at BETWEEN '".$starttime."' AND '".$endtime."'")->row()->wk_sum ?? 0;

                            // Frequency avg
                            $frq_avg = $this->db->query("SELECT ROUND(AVG(".$kw_tag."),2) AS frq_avg FROM ".$row_table." WHERE created_at BETWEEN '".$starttime."' AND '".$endtime."'")->row()->frq_avg ?? 0;
                        }else{
                            $error .= "Column ".$kw_tag." does not exist in ".$row_table."<br>";
                        }

                    }else{
                        // echo " KW tag Missing, ";
                    }
        
                    // KWH tag
                    $kwh_tag = $this->db->query("SELECT CONCAT('tag',tag_id) AS kwh_tag FROM ank_tags WHERE resource_id = ".$row->location_id." AND tag_type = 'KWH' AND deleted_at = '0000-00-00 00:00:00';")->row()->kwh_tag ?? '';
                    $kwhFirstValue = 0;
                    $kwhLastValue = 0;
                    if($kwh_tag != '') {
                        if ($this->db->field_exists($kwh_tag, $row_table)) {
                            $kwhFirstValue = $this->db->query("SELECT ".$kwh_tag."  AS initial_val FROM ".$row_table." WHERE created_at >= '".$starttime."' AND created_at <= '".$endtime."'  ORDER BY id ASC LIMIT 1")->row()->initial_val ?? 0;    
                            $kwhLastValue = $this->db->query("SELECT ".$kwh_tag." AS lastValue FROM ".$row_table." WHERE created_at > '".$endtime."' AND created_at <= '".$next_hour_start."' ORDER BY id ASC LIMIT 1")->row()->lastValue ?? 0;
                        }else{
                            $error .= "Column ".$kwh_tag." does not exist in ".$row_table."<br>";
                        }
                    }else{
                        // echo " KWH tag Missing, ";
                    }
    
                    // A tag
                    $a_tag = $this->db->query("SELECT CONCAT('tag',tag_id) AS a_tag FROM ank_tags WHERE resource_id = ".$row->location_id." AND tag_type = 'Current (Amp)' AND deleted_at = '0000-00-00 00:00:00';")->row()->a_tag ?? ''; // Ampere 
                    $a_avg = 0;
                    if($a_tag != '') {
                        if ($this->db->field_exists($a_tag, $row_table)) {
                            $a_avg = $this->db->query("SELECT ROUND(AVG(".$a_tag."),2) AS a_avg FROM ".$row_table." WHERE ".$a_tag." > 0 AND  created_at BETWEEN '".$starttime."' AND '".$endtime."'")->row()->a_avg ?? 0;
                        }else{
                            $error .= "Column ".$a_tag." does not exist in ".$row_table."<br>";
                        }
                    }else{
                        // echo " A tag Missing, ";
                    }
        
                    // PF tag 
                    $pf_tag = $this->db->query("SELECT CONCAT('tag',tag_id) AS pf_tag FROM ank_tags WHERE resource_id = ".$row->location_id." AND tag_type = 'Power Factor' AND deleted_at = '0000-00-00 00:00:00';")->row()->pf_tag ?? '';
                    $pf_avg = 0; //PF
                    $pf_initial_val = 0;
                    $pf_final_value = 0;
                    if($pf_tag != '') {
                        if ($this->db->field_exists($pf_tag, $row_table)) {
                            $pf_avg = $this->db->query("SELECT ROUND(MAX(".$pf_tag."),2) AS pf_avg FROM ".$row_table." WHERE ".$pf_tag." > 0 AND  created_at BETWEEN '".$starttime."' AND '".$endtime."'")->row()->pf_avg ?? 0;
                        }else{
                            $error .= "Column ".$pf_tag." does not exist in ".$row_table."<br>";
                        }
        
                        // $pf_initial_val = $this->db->query("SELECT ".$pf_tag."  AS pf_start_value FROM ".$row_table." WHERE created_at >= '".$starttime."' AND created_at <= '".$endtime."'  ORDER BY id ASC LIMIT 1")->row()->pf_start_value ?? 0;
                            
                        // $pf_final_value = $this->db->query("SELECT ".$pf_tag."  AS pf_final_value FROM ".$row_table." WHERE created_at <= '".$endtime."' AND created_at >= '".$starttime."' ORDER BY id DESC LIMIT 1")->row()->pf_final_value ?? 0;
                    }else{
                        // echo " PF tag Missing, ";
                    }
        
                    // V [L-L] tag
                    $vll_tag = $this->db->query("SELECT CONCAT('tag',tag_id) AS vll_tag FROM ank_tags WHERE resource_id = ".$row->location_id." AND tag_type = 'Voltage (LL)' AND deleted_at = '0000-00-00 00:00:00';")->row()->vll_tag ?? ''; //Voltage [L-L]
                    $vll_avg = 0;
                    if($vll_tag != '') {
                        if ($this->db->field_exists($vll_tag, $row_table)) {
                            $vll_avg = $this->db->query("SELECT ROUND(AVG(".$vll_tag."),2) AS vll_avg FROM ".$row_table." WHERE ".$vll_tag." > 0 AND  created_at BETWEEN '".$starttime."' AND '".$endtime."'")->row()->vll_avg ?? 0;
                        }else{
                            $error .= "Column ".$vll_tag." does not exist in ".$row_table."<br>";
                        }
                    }else{
                        // echo " VLL tag Missing, ";
                    }
        
                    // V [L-N] tag
                    $vln_tag = $this->db->query("SELECT CONCAT('tag',tag_id) AS vln_tag FROM ank_tags WHERE resource_id = ".$row->location_id." AND tag_type = 'Voltage (LN)' AND deleted_at = '0000-00-00 00:00:00';")->row()->vln_tag ?? ''; //Voltage [L-N]
        
                    $vln_avg = 0;
                    if($vln_tag != '') {
                        if ($this->db->field_exists($vln_tag, $row_table)) {
                            $vln_avg = $this->db->query("SELECT ROUND(AVG(".$vln_tag."),2) AS vln_avg FROM ".$row_table." WHERE ".$vln_tag." > 0 AND  created_at BETWEEN '".$starttime."' AND '".$endtime."'")->row()->vln_avg ?? 0;
                        }else{
                            $error .= "Column ".$vln_tag." does not exist in ".$row_table."<br>";
                        }
                    }else{
                        // echo " VLN tag Missing, ";
                    }
    
                    $kwh_sum = !empty($kwhLastValue) && !empty($kwhFirstValue) ? round($kwhLastValue - $kwhFirstValue ,2) : 0;
                    $kvah_total = !empty($kwh_sum) && !empty($pf_avg) ? round($kwh_sum - $pf_avg ,2) : 0;
                
                    // end
                    // if(!empty($pf_final_value) && !empty($pf_initial_val) && !empty($initial_val) && !empty($final_value)) : 
                    //     $kvah_total = round(($final_value * $pf_final_value) - ($initial_val * $pf_initial_val),2);
                    // endif;
                    
                    $insert_array[] = (object) array(
                        "resource_id" => $row->location_id,
                        "floor_name" => $row->location_name,
                        "panel_name" => $row->location_name,
                        "device_name" => $row->location_name,
                        "report_date" => $fromdate,
                        "starttime" => $starttime,
                        "endtime" => $endtime,
                        "kw" => $kw_sum,
                        "kwh" => $kwh_sum,
                        "a" => $a_avg,
                        "pf" => $pf_avg,
                        "v_ll" => $vll_avg,
                        "v_ln" => $vln_avg,
                        "kvah" => $kvah_total,
                        "frequency" => $frq_avg,
                        "kwh_first_value" => $kwhFirstValue,
                        "kwh_last_value" => $kwhLastValue,
                        "created_at" => CURRENT_DATETIME
                    );
                    // echo '<pre>';print_r($insert_array);exit;
                    echo "<br>";
                }
            }
            
        }
        if(!empty($insert_array) && count($insert_array) > 0) {
            // echo "<pre>";print_r($insert_array);exit;
            $this->db->insert_batch("tbl_pravartaka_energy_module_data",$insert_array);
            echo "Row generated successfully.<br />";
        }
        echo $error;
        echo "<br>";
        echo "success";
    }

    // @Nilesh@20062024 amber auto brazing data transfer cron 
    public function amberAutoBrazingData(){
        $current_date = date('Y-m-d',strtotime("-1 days"));
        $current_hour = date('H');
        $current_dateTimeChk = $current_date.' '.$current_hour.':00:00';

        // resource 17884 
        $location_table17884 = "plc_floattable_17884";
        $cond1 = '';
        $condQry = $this->db->query("SELECT created_at FROM tbl_amber_plan_auto_brazing ORDER BY id DESC LIMIT 1");
        if($condQry->num_rows() > 0) {
            $condDate = $condQry->row()->created_at;
            if(strtotime($condDate) >= strtotime($current_dateTimeChk)){
                $cond1 = ' WHERE tag6896 > "'.$condDate.'" ';
            }else{
                $cond1 = ' WHERE tag6896 >"'.$current_dateTimeChk.'" ';                                
            }
        } else {
            $cond1 = ' WHERE tag6896 >"'.$current_dateTimeChk.'" ';                                
        }

        $res = $this->db->query("SELECT t1.id,t1.created_at,t1.tag6858,t1.tag6857,t1.tag6856,t1.tag6855,t1.tag6854,DATE_FORMAT(tag6896,'%H:%i:%s') AS 'plan_time',LEFT(tag6854 , 12) AS 'Model_Name',tag6855 AS 'Plan_ID',tag6894 AS 'Planned_Production',case when t1.id<= 288 then  cast(SUBSTRING(tag6854,-6,6) AS unsigned) ELSE cast(SUBSTRING(tag6854,-12,6) AS unsigned) END AS 'ap' FROM plc_floattable_16035 t1 LEFT JOIN plc_floattable_16104 t2 ON t1.tag6855=t2.tag6892 ".$cond1)->result() ?? "";

        // echo $this->db->last_query();
        echo "<pre>";print_r($res);exit;

    }
    // end

    // @Nilesh@26062024@amber Dehradun Plan data transfer minutes wise 
    public function amberDehradunPlanData(){
        $module_id = $this->input->get("module_id");
        $location_id = $this->input->get("location_id");
        $fromdate_filter = $this->input->get("fromdate");
        if(!$module_id){
            echo "Module Id requried!";
            return false;
        }
        $machine_list = $this->IOTModel->moduleWiseLoction($module_id,$location_id);
        if(empty($machine_list)){
            echo "Loction not found!";
            return false;
        }
        // echo "<pre>";print_r($machine_list);exit;
        $company_id = $machine_list[0]->company_id ?? 0;
        $today_date = !empty($fromdate_filter) ? $fromdate_filter : date('Y-m-d');
        $shiftStart = $this->SitefunctionIot->get_id_wise_shift($company_id,"asc");
        $shiftstarttime = !empty($shiftStart->start_time) ? $today_date.' '.$shiftStart->start_time : '';
        $total_hours = $this->SitefunctionIot->get_data_by_id("tbl_shift","company_id",$company_id,"SUM(total_hours) as total_hours",array(),"","","","row");
        $shift_hours = !empty($total_hours) && !empty($total_hours->total_hours) ? $total_hours->total_hours : 0;
        $checkToday = strtotime(CURRENT_DATETIME); // CURRENT_DATETIME
        if(strtotime($shiftstarttime) <= $checkToday){
            $fromdate = date('Y-m-d',strtotime($today_date));
        }else{
            $fromdate = date('Y-m-d',strtotime('-1 day',strtotime($today_date)));
        }
        $shift_fromdate = $fromdate.' '.$shiftStart->start_time;
        $shift_enddate = date("Y-m-d H:i:s", strtotime('+'.$shift_hours.' hours', strtotime($shift_fromdate)));

        if(strtotime($shift_fromdate) > $checkToday ){
            echo "fromdate date cannot be greater than the current date.";
            return false;
        }
        if(strtotime($shift_enddate) > $checkToday){
            $shift_enddate = CURRENT_DATETIME;
        }  
        foreach ($machine_list as $key => $value) {
            $location_id = $value->location_id ?? 0;
            $location_name = $value->location_name ?? '';
            // $tablename = "plc_floattable_".$value->location_id."_countbool"; //"plc_floattable_".$location_id."_processed_q1_2024";
            $tablename = "plc_floattable_".$value->location_id;
            $production_tag = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$location_id,"CONCAT('tag',tag_id) AS tag_id",array("parameter_datatype"=>"23","deleted_at"=>"0000-00-00 00:00:00","parameter_name"=>"counter"),"","","","row")->tag_id ?? "";
            $machine_status_tag = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$location_id,"CONCAT('tag',tag_id) AS tag_id",array("virtual_production_status"=>"1","deleted_at"=>"0000-00-00 00:00:00","parameter_name"=>"boolean"),"","","","row")->tag_id ?? "";

            // echo "production tag : ".$production_tag." machine status : ".$machine_status_tag."<br>";
            
            if($production_tag && $machine_status_tag):
                // get last created at inserted data 
                $cond = "WHERE t1.created_at BETWEEN '".$shift_fromdate."' AND '".$shift_enddate."'";
                if($this->db->table_exists($tablename)) :          
                    $sql = $this->db->query("SELECT mt.company_id,mt.module_id,mt.countbool_id,mt.report_date,mt.report_time,'".$fromdate."' AS shift_date,mt.starttime_working,mt.endtime_working,mt.shift,mt.machine_id,mt.machine_name,mt.model_id,mt.model_name,mt.ideal_cycle_time,mt.per_min_ideal_cycle_time_min,mt.npa,mt.available_minutes,mt.uptime,mt.downtime,ifnull(mt.plan_production,0) AS plan_production,mt.active_multipler,(CASE WHEN mt.per_min_ideal_cycle_time_min > 1 THEN ROUND((CASE WHEN mt.ideal_cycle_time IS NOT NULL THEN (mt.ideal_cycle_time / 60000) ELSE 1 END),2) ELSE 1 END) AS ict_frequency,mt.machine_production,mt.actual_production,ifnull(mt.performance,0) AS performance,ifnull(mt.availability,0) AS availability,ifnull(mt.quality,0) AS quality,ifnull(ROUND((mt.performance * mt.availability * mt.quality) / 10000,2),0) AS oee,mt.created_at FROM(SELECT t1.id AS countbool_id,DATE(t1.created_at) AS report_date,TIME(t1.created_at) AS report_time,st.starttime AS starttime_working,st.endtime AS endtime_working,st.shift_name AS shift,".$company_id." AS company_id,".$module_id." AS module_id,".$location_id." AS machine_id,'".$location_name."' AS machine_name,ifnull(p1.model_id,0) AS model_id,ifnull(p1.mould_name,'') AS model_name,ifnull(p1.ideal_cycle_time,0) AS ideal_cycle_time,ROUND(CASE WHEN p1.ideal_cycle_time IS NOT NULL THEN (p1.ideal_cycle_time / 60000) ELSE 0 END,2) AS per_min_ideal_cycle_time_min,(CASE WHEN t1.created_at BETWEEN st.npa_start_time AND st.npa_end_time THEN 1  ELSE 0 END) AS npa,(CASE WHEN ".$machine_status_tag." IS NOT NULL THEN 1 - (CASE WHEN t1.created_at BETWEEN st.npa_start_time AND st.npa_end_time THEN 1  ELSE 0 END) ELSE 0 END) AS available_minutes,CASE WHEN t1.".$machine_status_tag." = 1 THEN 1 ELSE 0 END AS uptime,CASE WHEN t1.".$machine_status_tag." = 0 THEN 1 ELSE 0 END AS downtime,(CASE WHEN (CASE WHEN t1.created_at BETWEEN st.npa_start_time AND st.npa_end_time THEN 1  ELSE 0 END) = 0 THEN ROUND(p1.total_plan_production / p1.available_minutes,2) ELSE 0 END) AS plan_production,ifnull(p1.active_cavities,0) AS active_multipler,ifnull(p1.ict_frequency,0) AS ict_frequency,t1.".$production_tag." as machine_production,ROUND(t1.".$production_tag." * (CASE WHEN p1.active_cavities IS NOT NULL AND p1.active_cavities > 0 THEN p1.active_cavities ELSE 1 END)) AS actual_production,ROUND(((((CASE WHEN p1.ideal_cycle_time IS NOT NULL THEN (p1.ideal_cycle_time / 60000) ELSE 0 END) * (CASE WHEN t1.".$production_tag." IS NOT NULL THEN t1.".$production_tag." ELSE 0 END)) / (CASE WHEN t1.".$machine_status_tag." = 1 THEN 1 ELSE 0 END)) * 100),2) AS performance,ROUND((((CASE WHEN t1.".$machine_status_tag." = 1 THEN 1 ELSE 0 END) * (CASE WHEN p1.ict_frequency > 0 THEN p1.ict_frequency ELSE 1 END)) / (CASE WHEN ".$machine_status_tag." IS NOT NULL AND p1.total_plan_production IS NOT NULL THEN 1 - (CASE WHEN t1.created_at BETWEEN st.npa_start_time AND st.npa_end_time THEN 1  ELSE 0 END) ELSE 0 END)) * 100 ,2) AS availability,ROUND((((CASE WHEN t1.".$production_tag." IS NOT NULL THEN t1.".$production_tag." ELSE 0 END) - 0) / (CASE WHEN t1.".$production_tag." IS NOT NULL THEN t1.".$production_tag." ELSE 0 END) ) * 100 ,2) AS quality,t1.created_at FROM  ".$tablename." AS t1 LEFT JOIN tbl_production_planning_data AS  p1 ON t1.created_at BETWEEN p1.starttime_working AND p1.endtime_working AND p1.resource_id = ".$location_id." JOIN (SELECT mt.shift_name,mt.starttime,mt.endtime,(CASE WHEN mt.npa_start_Time != '00:00:00' THEN CONCAT(DATE(mt.starttime),' ',mt.npa_start_Time) ELSE '0000-00-00 00:00:00' END) AS npa_start_time,(CASE WHEN mt.npa_end_time != '00:00:00' THEN CONCAT(DATE(mt.endtime),' ',mt.npa_end_time) ELSE '0000-00-00 00:00:00' END) AS npa_end_time,mt.available_minutes,mt.npa_time FROM (SELECT q.shift_name,q.npa_time,(CASE WHEN q.starttime >= q.endtime THEN CONCAT(q.starttime + INTERVAL -1 DAY) ELSE q.starttime END) AS starttime,q.endtime,q.npa_start_Time,q.npa_end_time,ROUND(((TIMESTAMPDIFF(SECOND,(CASE WHEN q.starttime >= q.endtime THEN CONCAT(q.starttime + INTERVAL -1 DAY) ELSE q.starttime END),q.endtime)) / 60) - q.npa_time) AS available_minutes FROM(SELECT sf.shift_name,sh.npa_time,CASE WHEN sh.hour_start_time >= '00:00:01' AND sh.hour_end_time < (SELECT start_time FROM tbl_shift WHERE company_id = ".$company_id." ORDER BY shift_id ASC LIMIT 1) THEN CONCAT('".$fromdate."' + INTERVAL 1 DAY, ' ', sh.hour_start_time) ELSE CONCAT('".$fromdate."', ' ', sh.hour_start_time) END AS starttime,CASE WHEN sh.hour_end_time >= '00:00:01' AND sh.hour_end_time < (SELECT start_time FROM tbl_shift WHERE company_id = ".$company_id." ORDER BY shift_id ASC LIMIT 1) THEN CONCAT('".$fromdate."' + INTERVAL 1 DAY, ' ', sh.hour_end_time)ELSE CONCAT('".$fromdate."', ' ', sh.hour_end_time) END AS endtime,sh.npa_start_Time,sh.npa_end_time FROM tbl_shift_hours AS sh JOIN tbl_shift AS sf ON sf.shift_id = sh.shift_id WHERE sf.company_id = ".$company_id." AND sh.deleted_at = '0000-00-00 00:00:00' AND sf.deleted_at = '0000-00-00 00:00:00') AS q) AS mt ORDER BY mt.starttime ASC) AS st ON t1.created_at BETWEEN st.starttime AND st.endtime ".$cond." AND t1.id NOT IN(SELECT countbool_id FROM tbl_amber_dehradun_plan_production_data WHERE machine_id = ".$location_id.") GROUP BY t1.id ORDER BY t1.id ASC ) AS mt");
                    $result = $sql->num_rows() > 0 ? $sql->result() : "";
                    if($result):
                        $this->db->insert_batch("tbl_amber_dehradun_plan_production_data",$result);
                    endif;
                endif;
            endif;
        }
        echo "success.";
    }
    // End

    // @Nilesh@26062024@amber Rudrapur Plan data transfer minutes wise 
    public function amberRudrapurPlanData(){
        $module_id = $this->input->get("module_id");
        $location_id = $this->input->get("location_id");
        $fromdate_filter = $this->input->get("fromdate");
        if(!$module_id){
            echo "Module Id requried!";
            return false;
        }
        $machine_list = $this->IOTModel->moduleWiseLoction($module_id,$location_id);
        if(empty($machine_list)){
            echo "Loction not found!";
            return false;
        }
        
        $company_id = $machine_list[0]->company_id ?? 0;
        $today_date = !empty($fromdate_filter) ? $fromdate_filter : date('Y-m-d');
        $shiftStart = $this->SitefunctionIot->get_id_wise_shift($company_id,"asc");
        $shiftstarttime = !empty($shiftStart->start_time) ? $today_date.' '.$shiftStart->start_time : '';
        $total_hours = $this->SitefunctionIot->get_data_by_id("tbl_shift","company_id",$company_id,"SUM(total_hours) as total_hours",array(),"","","","row");
        $shift_hours = !empty($total_hours) && !empty($total_hours->total_hours) ? $total_hours->total_hours : 0;
        $checkToday = strtotime(CURRENT_DATETIME); // CURRENT_DATETIME
        if(strtotime($shiftstarttime) <= $checkToday){
            $fromdate = date('Y-m-d',strtotime($today_date));
        }else{
            $fromdate = date('Y-m-d',strtotime('-1 day',strtotime($today_date)));
        }
        $shift_fromdate = $fromdate.' '.$shiftStart->start_time;
        $shift_enddate = date("Y-m-d H:i:s", strtotime('+'.$shift_hours.' hours', strtotime($shift_fromdate)));

        if(strtotime($shift_fromdate) > $checkToday ){
            echo "fromdate date cannot be greater than the current date.";
            return false;
        }
        if(strtotime($shift_enddate) > $checkToday){
            $shift_enddate = CURRENT_DATETIME;
        }  
        foreach ($machine_list as $key => $value) {
            $location_id = $value->location_id ?? 0;
            $location_name = $value->location_name ?? '';
            // $tablename = "plc_floattable_".$value->location_id."_countbool"; //"plc_floattable_".$location_id."_processed_q1_2024";
            $tablename = "plc_floattable_".$value->location_id;
            $production_tag = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$location_id,"CONCAT('tag',tag_id) AS tag_id",array("parameter_datatype"=>"23","deleted_at"=>"0000-00-00 00:00:00","parameter_name"=>"counter"),"","","","row")->tag_id ?? "";
            $machine_status_tag = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$location_id,"CONCAT('tag',tag_id) AS tag_id",array("virtual_production_status"=>"1","deleted_at"=>"0000-00-00 00:00:00","parameter_name"=>"boolean"),"","","","row")->tag_id ?? "";

            // echo "production tag : ".$production_tag." machine status : ".$machine_status_tag."<br>";
            if($production_tag && $machine_status_tag):
                // get last created at inserted data 
                $cond = "WHERE t1.created_at BETWEEN '".$shift_fromdate."' AND '".$shift_enddate."'";
                if($this->db->table_exists($tablename)) :          
                    $sql = $this->db->query("SELECT mt.company_id,mt.module_id,mt.countbool_id,mt.report_date,mt.report_time,'".$fromdate."' AS shift_date,mt.starttime_working,mt.endtime_working,mt.shift,mt.machine_id,mt.machine_name,mt.model_id,mt.model_name,mt.ideal_cycle_time,mt.per_min_ideal_cycle_time_min,mt.npa,mt.available_minutes,mt.uptime,mt.downtime,ifnull(mt.plan_production,0) AS plan_production,mt.active_multipler,(CASE WHEN mt.per_min_ideal_cycle_time_min > 1 THEN ROUND((CASE WHEN mt.ideal_cycle_time IS NOT NULL THEN (mt.ideal_cycle_time / 60000) ELSE 1 END),2) ELSE 1 END) AS ict_frequency,mt.machine_production,mt.actual_production,ifnull(mt.performance,0) AS performance,ifnull(mt.availability,0) AS availability,ifnull(mt.quality,0) AS quality,ifnull(ROUND((mt.performance * mt.availability * mt.quality) / 10000,2),0) AS oee,mt.created_at FROM(SELECT t1.id AS countbool_id,DATE(t1.created_at) AS report_date,TIME(t1.created_at) AS report_time,st.starttime AS starttime_working,st.endtime AS endtime_working,st.shift_name AS shift,".$company_id." AS company_id,".$module_id." AS module_id,".$location_id." AS machine_id,'".$location_name."' AS machine_name,ifnull(p1.model_id,0) AS model_id,ifnull(p1.mould_name,'') AS model_name,ifnull(p1.ideal_cycle_time,0) AS ideal_cycle_time,ROUND(CASE WHEN p1.ideal_cycle_time IS NOT NULL THEN (p1.ideal_cycle_time / 60000) ELSE 0 END,2) AS per_min_ideal_cycle_time_min,(CASE WHEN t1.created_at BETWEEN st.npa_start_time AND st.npa_end_time THEN 1  ELSE 0 END) AS npa,(CASE WHEN ".$machine_status_tag." IS NOT NULL THEN 1 - (CASE WHEN t1.created_at BETWEEN st.npa_start_time AND st.npa_end_time THEN 1  ELSE 0 END) ELSE 0 END) AS available_minutes,CASE WHEN t1.".$machine_status_tag." = 1 THEN 1 ELSE 0 END AS uptime,CASE WHEN t1.".$machine_status_tag." = 0 THEN 1 ELSE 0 END AS downtime,(CASE WHEN (CASE WHEN t1.created_at BETWEEN st.npa_start_time AND st.npa_end_time THEN 1  ELSE 0 END) = 0 THEN ROUND(p1.total_plan_production / p1.available_minutes,2) ELSE 0 END) AS plan_production,ifnull(p1.active_cavities,0) AS active_multipler,ifnull(p1.ict_frequency,0) AS ict_frequency,t1.".$production_tag." as machine_production,ROUND(t1.".$production_tag." * (CASE WHEN p1.active_cavities IS NOT NULL AND p1.active_cavities > 0 THEN p1.active_cavities ELSE 1 END)) AS actual_production,ROUND(((((CASE WHEN p1.ideal_cycle_time IS NOT NULL THEN (p1.ideal_cycle_time / 60000) ELSE 0 END) * (CASE WHEN t1.".$production_tag." IS NOT NULL THEN t1.".$production_tag." ELSE 0 END)) / (CASE WHEN t1.".$machine_status_tag." = 1 THEN 1 ELSE 0 END)) * 100),2) AS performance,ROUND((((CASE WHEN t1.".$machine_status_tag." = 1 THEN 1 ELSE 0 END) * (CASE WHEN p1.ict_frequency > 0 THEN p1.ict_frequency ELSE 1 END)) / (CASE WHEN ".$machine_status_tag." IS NOT NULL AND p1.total_plan_production IS NOT NULL THEN 1 - (CASE WHEN t1.created_at BETWEEN st.npa_start_time AND st.npa_end_time THEN 1  ELSE 0 END) ELSE 0 END)) * 100 ,2) AS availability,ROUND((((CASE WHEN t1.".$production_tag." IS NOT NULL THEN t1.".$production_tag." ELSE 0 END) - 0) / (CASE WHEN t1.".$production_tag." IS NOT NULL THEN t1.".$production_tag." ELSE 0 END) ) * 100 ,2) AS quality,t1.created_at FROM  ".$tablename." AS t1 LEFT JOIN tbl_production_planning_data AS  p1 ON t1.created_at BETWEEN p1.starttime_working AND p1.endtime_working AND p1.resource_id = ".$location_id." JOIN (SELECT mt.shift_name,mt.starttime,mt.endtime,(CASE WHEN mt.npa_start_Time != '00:00:00' THEN CONCAT(DATE(mt.starttime),' ',mt.npa_start_Time) ELSE '0000-00-00 00:00:00' END) AS npa_start_time,(CASE WHEN mt.npa_end_time != '00:00:00' THEN CONCAT(DATE(mt.endtime),' ',mt.npa_end_time) ELSE '0000-00-00 00:00:00' END) AS npa_end_time,mt.available_minutes,mt.npa_time FROM (SELECT q.shift_name,q.npa_time,(CASE WHEN q.starttime >= q.endtime THEN CONCAT(q.starttime + INTERVAL -1 DAY) ELSE q.starttime END) AS starttime,q.endtime,q.npa_start_Time,q.npa_end_time,ROUND(((TIMESTAMPDIFF(SECOND,(CASE WHEN q.starttime >= q.endtime THEN CONCAT(q.starttime + INTERVAL -1 DAY) ELSE q.starttime END),q.endtime)) / 60) - q.npa_time) AS available_minutes FROM(SELECT sf.shift_name,sh.npa_time,CASE WHEN sh.hour_start_time >= '00:00:01' AND sh.hour_end_time < (SELECT start_time FROM tbl_shift WHERE company_id = ".$company_id." ORDER BY shift_id ASC LIMIT 1) THEN CONCAT('".$fromdate."' + INTERVAL 1 DAY, ' ', sh.hour_start_time) ELSE CONCAT('".$fromdate."', ' ', sh.hour_start_time) END AS starttime,CASE WHEN sh.hour_end_time >= '00:00:01' AND sh.hour_end_time < (SELECT start_time FROM tbl_shift WHERE company_id = ".$company_id." ORDER BY shift_id ASC LIMIT 1) THEN CONCAT('".$fromdate."' + INTERVAL 1 DAY, ' ', sh.hour_end_time)ELSE CONCAT('".$fromdate."', ' ', sh.hour_end_time) END AS endtime,sh.npa_start_Time,sh.npa_end_time FROM tbl_shift_hours AS sh JOIN tbl_shift AS sf ON sf.shift_id = sh.shift_id WHERE sf.company_id = ".$company_id." AND sh.deleted_at = '0000-00-00 00:00:00' AND sf.deleted_at = '0000-00-00 00:00:00') AS q) AS mt ORDER BY mt.starttime ASC) AS st ON t1.created_at BETWEEN st.starttime AND st.endtime ".$cond." AND t1.id NOT IN(SELECT countbool_id FROM tbl_amber_rudrapur_plan_production_data WHERE machine_id = ".$location_id.") GROUP BY t1.id ORDER BY t1.id ASC ) AS mt");
                    $result = $sql->num_rows() > 0 ? $sql->result() : "";
                    if($result):
                        $this->db->insert_batch("tbl_amber_rudrapur_plan_production_data",$result);
                    endif;
                endif;
            endif;
        }
        echo "success.";
    }
    // End

    // @Nilesh@27062024@amber Rajpura Plan data transfer minutes wise 
    public function amberRajpuraPlanData(){
        $module_id = $this->input->get("module_id");
        $location_id = $this->input->get("location_id");
        $fromdate_filter = $this->input->get("fromdate");
        if(!$module_id){
            echo "Module Id requried!";
            return false;
        }
        $machine_list = $this->IOTModel->moduleWiseLoction($module_id,$location_id);
        if(empty($machine_list)){
            echo "Loction not found!";
            return false;
        }
        
        $company_id = $machine_list[0]->company_id ?? 0;
        $today_date = !empty($fromdate_filter) ? $fromdate_filter : date('Y-m-d');
        $shiftStart = $this->SitefunctionIot->get_id_wise_shift($company_id,"asc");
        if(empty($shiftStart)){
            echo "Company Shift Not found!";
            return false;
        }
        $shiftstarttime = !empty($shiftStart->start_time) ? $today_date.' '.$shiftStart->start_time : '';
        $total_hours = $this->SitefunctionIot->get_data_by_id("tbl_shift","company_id",$company_id,"SUM(total_hours) as total_hours",array(),"","","","row");
        $shift_hours = !empty($total_hours) && !empty($total_hours->total_hours) ? $total_hours->total_hours : 0;
        $checkToday = strtotime(CURRENT_DATETIME); // CURRENT_DATETIME
        if(strtotime($shiftstarttime) <= $checkToday){
            $fromdate = date('Y-m-d',strtotime($today_date));
        }else{
            $fromdate = date('Y-m-d',strtotime('-1 day',strtotime($today_date)));
        }
        $shift_fromdate = $fromdate.' '.$shiftStart->start_time;
        $shift_enddate = date("Y-m-d H:i:s", strtotime('+'.$shift_hours.' hours', strtotime($shift_fromdate)));

        if(strtotime($shift_fromdate) > $checkToday ){
            echo "fromdate date cannot be greater than the current date.";
            return false;
        }
        if(strtotime($shift_enddate) > $checkToday){
            $shift_enddate = CURRENT_DATETIME;
        }  
        foreach ($machine_list as $key => $value) {
            $location_id = $value->location_id ?? 0;
            $location_name = $value->location_name ?? '';
            // $tablename = "plc_floattable_".$value->location_id."_countbool"; //"plc_floattable_".$location_id."_processed_q1_2024";
            $tablename = "plc_floattable_".$value->location_id;
            $production_tag = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$location_id,"CONCAT('tag',tag_id) AS tag_id",array("parameter_datatype"=>"23","deleted_at"=>"0000-00-00 00:00:00","parameter_name"=>"counter"),"","","","row")->tag_id ?? "";
            $machine_status_tag = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$location_id,"CONCAT('tag',tag_id) AS tag_id",array("virtual_production_status"=>"1","deleted_at"=>"0000-00-00 00:00:00","parameter_name"=>"boolean"),"","","","row")->tag_id ?? "";

            // echo "production tag : ".$production_tag." machine status : ".$machine_status_tag."<br>";
            if($production_tag && $machine_status_tag):
                // get last created at inserted data 
                $cond = "WHERE t1.created_at BETWEEN '".$shift_fromdate."' AND '".$shift_enddate."'";
                if($this->db->table_exists($tablename)) :          
                    $sql = $this->db->query("SELECT mt.company_id,mt.module_id,mt.countbool_id,mt.report_date,mt.report_time,'".$fromdate."' AS shift_date,mt.starttime_working,mt.endtime_working,mt.shift,mt.machine_id,mt.machine_name,mt.model_id,mt.model_name,mt.ideal_cycle_time,mt.per_min_ideal_cycle_time_min,mt.npa,mt.available_minutes,mt.uptime,mt.downtime,ifnull(mt.plan_production,0) AS plan_production,mt.active_multipler,(CASE WHEN mt.per_min_ideal_cycle_time_min > 1 THEN ROUND((CASE WHEN mt.ideal_cycle_time IS NOT NULL THEN (mt.ideal_cycle_time / 60000) ELSE 1 END),2) ELSE 1 END) AS ict_frequency,mt.machine_production,mt.actual_production,ifnull(mt.performance,0) AS performance,ifnull(mt.availability,0) AS availability,ifnull(mt.quality,0) AS quality,ifnull(ROUND((mt.performance * mt.availability * mt.quality) / 10000,2),0) AS oee,mt.created_at FROM(SELECT t1.id AS countbool_id,DATE(t1.created_at) AS report_date,TIME(t1.created_at) AS report_time,st.starttime AS starttime_working,st.endtime AS endtime_working,st.shift_name AS shift,".$company_id." AS company_id,".$module_id." AS module_id,".$location_id." AS machine_id,'".$location_name."' AS machine_name,ifnull(p1.model_id,0) AS model_id,ifnull(p1.mould_name,'') AS model_name,ifnull(p1.ideal_cycle_time,0) AS ideal_cycle_time,ROUND(CASE WHEN p1.ideal_cycle_time IS NOT NULL THEN (p1.ideal_cycle_time / 60000) ELSE 0 END,2) AS per_min_ideal_cycle_time_min,(CASE WHEN t1.created_at BETWEEN st.npa_start_time AND st.npa_end_time THEN 1  ELSE 0 END) AS npa,(CASE WHEN ".$machine_status_tag." IS NOT NULL THEN 1 - (CASE WHEN t1.created_at BETWEEN st.npa_start_time AND st.npa_end_time THEN 1  ELSE 0 END) ELSE 0 END) AS available_minutes,CASE WHEN t1.".$machine_status_tag." = 1 THEN 1 ELSE 0 END AS uptime,CASE WHEN t1.".$machine_status_tag." = 0 THEN 1 ELSE 0 END AS downtime,(CASE WHEN (CASE WHEN t1.created_at BETWEEN st.npa_start_time AND st.npa_end_time THEN 1  ELSE 0 END) = 0 THEN ROUND(p1.total_plan_production / p1.available_minutes,2) ELSE 0 END) AS plan_production,ifnull(p1.active_cavities,0) AS active_multipler,ifnull(p1.ict_frequency,0) AS ict_frequency,t1.".$production_tag." as machine_production,ROUND(t1.".$production_tag." * (CASE WHEN p1.active_cavities IS NOT NULL AND p1.active_cavities > 0 THEN p1.active_cavities ELSE 1 END)) AS actual_production,ROUND(((((CASE WHEN p1.ideal_cycle_time IS NOT NULL THEN (p1.ideal_cycle_time / 60000) ELSE 0 END) * (CASE WHEN t1.".$production_tag." IS NOT NULL THEN t1.".$production_tag." ELSE 0 END)) / (CASE WHEN t1.".$machine_status_tag." = 1 THEN 1 ELSE 0 END)) * 100),2) AS performance,ROUND((((CASE WHEN t1.".$machine_status_tag." = 1 THEN 1 ELSE 0 END) * (CASE WHEN p1.ict_frequency > 0 THEN p1.ict_frequency ELSE 1 END)) / (CASE WHEN ".$machine_status_tag." IS NOT NULL AND p1.total_plan_production IS NOT NULL THEN 1 - (CASE WHEN t1.created_at BETWEEN st.npa_start_time AND st.npa_end_time THEN 1  ELSE 0 END) ELSE 0 END)) * 100 ,2) AS availability,ROUND((((CASE WHEN t1.".$production_tag." IS NOT NULL THEN t1.".$production_tag." ELSE 0 END) - 0) / (CASE WHEN t1.".$production_tag." IS NOT NULL THEN t1.".$production_tag." ELSE 0 END) ) * 100 ,2) AS quality,t1.created_at FROM  ".$tablename." AS t1 LEFT JOIN tbl_production_planning_data AS  p1 ON t1.created_at BETWEEN p1.starttime_working AND p1.endtime_working AND p1.resource_id = ".$location_id." JOIN (SELECT mt.shift_name,mt.starttime,mt.endtime,(CASE WHEN mt.npa_start_Time != '00:00:00' THEN CONCAT(DATE(mt.starttime),' ',mt.npa_start_Time) ELSE '0000-00-00 00:00:00' END) AS npa_start_time,(CASE WHEN mt.npa_end_time != '00:00:00' THEN CONCAT(DATE(mt.endtime),' ',mt.npa_end_time) ELSE '0000-00-00 00:00:00' END) AS npa_end_time,mt.available_minutes,mt.npa_time FROM (SELECT q.shift_name,q.npa_time,(CASE WHEN q.starttime >= q.endtime THEN CONCAT(q.starttime + INTERVAL -1 DAY) ELSE q.starttime END) AS starttime,q.endtime,q.npa_start_Time,q.npa_end_time,ROUND(((TIMESTAMPDIFF(SECOND,(CASE WHEN q.starttime >= q.endtime THEN CONCAT(q.starttime + INTERVAL -1 DAY) ELSE q.starttime END),q.endtime)) / 60) - q.npa_time) AS available_minutes FROM(SELECT sf.shift_name,sh.npa_time,CASE WHEN sh.hour_start_time >= '00:00:01' AND sh.hour_end_time < (SELECT start_time FROM tbl_shift WHERE company_id = ".$company_id." ORDER BY shift_id ASC LIMIT 1) THEN CONCAT('".$fromdate."' + INTERVAL 1 DAY, ' ', sh.hour_start_time) ELSE CONCAT('".$fromdate."', ' ', sh.hour_start_time) END AS starttime,CASE WHEN sh.hour_end_time >= '00:00:01' AND sh.hour_end_time < (SELECT start_time FROM tbl_shift WHERE company_id = ".$company_id." ORDER BY shift_id ASC LIMIT 1) THEN CONCAT('".$fromdate."' + INTERVAL 1 DAY, ' ', sh.hour_end_time)ELSE CONCAT('".$fromdate."', ' ', sh.hour_end_time) END AS endtime,sh.npa_start_Time,sh.npa_end_time FROM tbl_shift_hours AS sh JOIN tbl_shift AS sf ON sf.shift_id = sh.shift_id WHERE sf.company_id = ".$company_id." AND sh.deleted_at = '0000-00-00 00:00:00' AND sf.deleted_at = '0000-00-00 00:00:00') AS q) AS mt ORDER BY mt.starttime ASC) AS st ON t1.created_at BETWEEN st.starttime AND st.endtime ".$cond." AND t1.id NOT IN(SELECT countbool_id FROM tbl_amber_rajpura_plan_production_data WHERE machine_id = ".$location_id.") GROUP BY t1.id ORDER BY t1.id ASC ) AS mt");
                    $result = $sql->num_rows() > 0 ? $sql->result() : "";
                    if($result):
                        $this->db->insert_batch("tbl_amber_rajpura_plan_production_data",$result);
                    endif;
                endif;
            endif;
        }
        echo "success.";
    }
    // End

    // @Nilesh@27062024@amber Amber jhajjar1 Plan data transfer minutes wise 
    public function amberAmberjhajjarPlanData(){
        $module_id = $this->input->get("module_id");
        $location_id = $this->input->get("location_id");
        $fromdate_filter = $this->input->get("fromdate");
        if(!$module_id){
            echo "Module Id requried!";
            return false;
        }
        $machine_list = $this->IOTModel->moduleWiseLoction($module_id,$location_id);
        if(empty($machine_list)){
            echo "Loction not found!";
            return false;
        }
        
        $company_id = $machine_list[0]->company_id ?? 0;
        $today_date = !empty($fromdate_filter) ? $fromdate_filter : date('Y-m-d');
        $shiftStart = $this->SitefunctionIot->get_id_wise_shift($company_id,"asc");
        if(empty($shiftStart)){
            echo "Company Shift Not found!";
            return false;
        }
        $shiftstarttime = !empty($shiftStart->start_time) ? $today_date.' '.$shiftStart->start_time : '';
        $total_hours = $this->SitefunctionIot->get_data_by_id("tbl_shift","company_id",$company_id,"SUM(total_hours) as total_hours",array(),"","","","row");
        $shift_hours = !empty($total_hours) && !empty($total_hours->total_hours) ? $total_hours->total_hours : 0;
        $checkToday = strtotime(CURRENT_DATETIME); // CURRENT_DATETIME
        if(strtotime($shiftstarttime) <= $checkToday){
            $fromdate = date('Y-m-d',strtotime($today_date));
        }else{
            $fromdate = date('Y-m-d',strtotime('-1 day',strtotime($today_date)));
        }
        $shift_fromdate = $fromdate.' '.$shiftStart->start_time;
        $shift_enddate = date("Y-m-d H:i:s", strtotime('+'.$shift_hours.' hours', strtotime($shift_fromdate)));

        if(strtotime($shift_fromdate) > $checkToday ){
            echo "fromdate date cannot be greater than the current date.";
            return false;
        }
        if(strtotime($shift_enddate) > $checkToday){
            $shift_enddate = CURRENT_DATETIME;
        }  
        foreach ($machine_list as $key => $value) {
            $location_id = $value->location_id ?? 0;
            $location_name = $value->location_name ?? '';
            // $tablename = "plc_floattable_".$value->location_id."_countbool"; //"plc_floattable_".$location_id."_processed_q1_2024";
            $tablename = "plc_floattable_".$value->location_id;
            $production_tag = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$location_id,"CONCAT('tag',tag_id) AS tag_id",array("parameter_datatype"=>"23","deleted_at"=>"0000-00-00 00:00:00","parameter_name"=>"counter"),"","","","row")->tag_id ?? "";
            $machine_status_tag = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$location_id,"CONCAT('tag',tag_id) AS tag_id",array("virtual_production_status"=>"1","deleted_at"=>"0000-00-00 00:00:00","parameter_name"=>"boolean"),"","","","row")->tag_id ?? "";

            // echo "production tag : ".$production_tag." machine status : ".$machine_status_tag."<br>";
            if($production_tag && $machine_status_tag):
                // get last created at inserted data 
                $cond = "WHERE t1.created_at BETWEEN '".$shift_fromdate."' AND '".$shift_enddate."'";
                if($this->db->table_exists($tablename)) :          
                    $sql = $this->db->query("SELECT mt.company_id,mt.module_id,mt.countbool_id,mt.report_date,mt.report_time,'".$fromdate."' AS shift_date,mt.starttime_working,mt.endtime_working,mt.shift,mt.machine_id,mt.machine_name,mt.model_id,mt.model_name,mt.ideal_cycle_time,mt.per_min_ideal_cycle_time_min,mt.npa,mt.available_minutes,mt.uptime,mt.downtime,ifnull(mt.plan_production,0) AS plan_production,mt.active_multipler,(CASE WHEN mt.per_min_ideal_cycle_time_min > 1 THEN ROUND((CASE WHEN mt.ideal_cycle_time IS NOT NULL THEN (mt.ideal_cycle_time / 60000) ELSE 1 END),2) ELSE 1 END) AS ict_frequency,mt.machine_production,mt.actual_production,ifnull(mt.performance,0) AS performance,ifnull(mt.availability,0) AS availability,ifnull(mt.quality,0) AS quality,ifnull(ROUND((mt.performance * mt.availability * mt.quality) / 10000,2),0) AS oee,mt.created_at FROM(SELECT t1.id AS countbool_id,DATE(t1.created_at) AS report_date,TIME(t1.created_at) AS report_time,st.starttime AS starttime_working,st.endtime AS endtime_working,st.shift_name AS shift,".$company_id." AS company_id,".$module_id." AS module_id,".$location_id." AS machine_id,'".$location_name."' AS machine_name,ifnull(p1.model_id,0) AS model_id,ifnull(p1.mould_name,'') AS model_name,ifnull(p1.ideal_cycle_time,0) AS ideal_cycle_time,ROUND(CASE WHEN p1.ideal_cycle_time IS NOT NULL THEN (p1.ideal_cycle_time / 60000) ELSE 0 END,2) AS per_min_ideal_cycle_time_min,(CASE WHEN t1.created_at BETWEEN st.npa_start_time AND st.npa_end_time THEN 1  ELSE 0 END) AS npa,(CASE WHEN ".$machine_status_tag." IS NOT NULL THEN 1 - (CASE WHEN t1.created_at BETWEEN st.npa_start_time AND st.npa_end_time THEN 1  ELSE 0 END) ELSE 0 END) AS available_minutes,CASE WHEN t1.".$machine_status_tag." = 1 THEN 1 ELSE 0 END AS uptime,CASE WHEN t1.".$machine_status_tag." = 0 THEN 1 ELSE 0 END AS downtime,(CASE WHEN (CASE WHEN t1.created_at BETWEEN st.npa_start_time AND st.npa_end_time THEN 1  ELSE 0 END) = 0 THEN ROUND(p1.total_plan_production / p1.available_minutes,2) ELSE 0 END) AS plan_production,ifnull(p1.active_cavities,0) AS active_multipler,ifnull(p1.ict_frequency,0) AS ict_frequency,t1.".$production_tag." as machine_production,ROUND(t1.".$production_tag." * (CASE WHEN p1.active_cavities IS NOT NULL AND p1.active_cavities > 0 THEN p1.active_cavities ELSE 1 END)) AS actual_production,ROUND(((((CASE WHEN p1.ideal_cycle_time IS NOT NULL THEN (p1.ideal_cycle_time / 60000) ELSE 0 END) * (CASE WHEN t1.".$production_tag." IS NOT NULL THEN t1.".$production_tag." ELSE 0 END)) / (CASE WHEN t1.".$machine_status_tag." = 1 THEN 1 ELSE 0 END)) * 100),2) AS performance,ROUND((((CASE WHEN t1.".$machine_status_tag." = 1 THEN 1 ELSE 0 END) * (CASE WHEN p1.ict_frequency > 0 THEN p1.ict_frequency ELSE 1 END)) / (CASE WHEN ".$machine_status_tag." IS NOT NULL AND p1.total_plan_production IS NOT NULL THEN 1 - (CASE WHEN t1.created_at BETWEEN st.npa_start_time AND st.npa_end_time THEN 1  ELSE 0 END) ELSE 0 END)) * 100 ,2) AS availability,ROUND((((CASE WHEN t1.".$production_tag." IS NOT NULL THEN t1.".$production_tag." ELSE 0 END) - 0) / (CASE WHEN t1.".$production_tag." IS NOT NULL THEN t1.".$production_tag." ELSE 0 END) ) * 100 ,2) AS quality,t1.created_at FROM  ".$tablename." AS t1 LEFT JOIN tbl_production_planning_data AS  p1 ON t1.created_at BETWEEN p1.starttime_working AND p1.endtime_working AND p1.resource_id = ".$location_id." JOIN (SELECT mt.shift_name,mt.starttime,mt.endtime,(CASE WHEN mt.npa_start_Time != '00:00:00' THEN CONCAT(DATE(mt.starttime),' ',mt.npa_start_Time) ELSE '0000-00-00 00:00:00' END) AS npa_start_time,(CASE WHEN mt.npa_end_time != '00:00:00' THEN CONCAT(DATE(mt.endtime),' ',mt.npa_end_time) ELSE '0000-00-00 00:00:00' END) AS npa_end_time,mt.available_minutes,mt.npa_time FROM (SELECT q.shift_name,q.npa_time,(CASE WHEN q.starttime >= q.endtime THEN CONCAT(q.starttime + INTERVAL -1 DAY) ELSE q.starttime END) AS starttime,q.endtime,q.npa_start_Time,q.npa_end_time,ROUND(((TIMESTAMPDIFF(SECOND,(CASE WHEN q.starttime >= q.endtime THEN CONCAT(q.starttime + INTERVAL -1 DAY) ELSE q.starttime END),q.endtime)) / 60) - q.npa_time) AS available_minutes FROM(SELECT sf.shift_name,sh.npa_time,CASE WHEN sh.hour_start_time >= '00:00:01' AND sh.hour_end_time < (SELECT start_time FROM tbl_shift WHERE company_id = ".$company_id." ORDER BY shift_id ASC LIMIT 1) THEN CONCAT('".$fromdate."' + INTERVAL 1 DAY, ' ', sh.hour_start_time) ELSE CONCAT('".$fromdate."', ' ', sh.hour_start_time) END AS starttime,CASE WHEN sh.hour_end_time >= '00:00:01' AND sh.hour_end_time < (SELECT start_time FROM tbl_shift WHERE company_id = ".$company_id." ORDER BY shift_id ASC LIMIT 1) THEN CONCAT('".$fromdate."' + INTERVAL 1 DAY, ' ', sh.hour_end_time)ELSE CONCAT('".$fromdate."', ' ', sh.hour_end_time) END AS endtime,sh.npa_start_Time,sh.npa_end_time FROM tbl_shift_hours AS sh JOIN tbl_shift AS sf ON sf.shift_id = sh.shift_id WHERE sf.company_id = ".$company_id." AND sh.deleted_at = '0000-00-00 00:00:00' AND sf.deleted_at = '0000-00-00 00:00:00') AS q) AS mt ORDER BY mt.starttime ASC) AS st ON t1.created_at BETWEEN st.starttime AND st.endtime ".$cond." AND t1.id NOT IN(SELECT countbool_id FROM tbl_amber_plan_production_data_1415 WHERE machine_id = ".$location_id.") GROUP BY t1.id ORDER BY t1.id ASC ) AS mt");
                    $result = $sql->num_rows() > 0 ? $sql->result() : "";
                    if($result):
                        $this->db->insert_batch("tbl_amber_plan_production_data_1415",$result);
                    endif;
                endif;
            endif;
        }
        echo "success.";
    }
    // End

    // @Nilesh@04072024##Amber EMS data transfer for module id : 1322 
    public function amberEMSDataTransfer(){
        $selected_date = $this->input->get("todate");
        $quarter_type = $this->input->get("quarter");
        $module_id = $this->input->get('module_id'); //required
        $location_id = $this->input->get("location_id");
        if(!$module_id){
            echo "Module Id Required!"; //return false if module id is null or 0
            return false;
        }
        
        $resources_array = $this->IOTModel->moduleWiseLoction($module_id,$location_id); // location list 
        $company_id = $resources_array[0]->company_id ?? 0; //company id

        $today = !empty($selected_date) ? $selected_date : date('Y-m-d'); // get current date
        $shiftdays = $this->SitefunctionIot->get_id_wise_shift($company_id,"asc"); // shift data 
        $startTimett = !empty($shiftdays->start_time) ? $shiftdays->start_time : '00:00:00';
        $shiftstarttime = $today.' '.$startTimett;

        $checkToday = strtotime(CURRENT_DATETIME." -1 hours");
        if(strtotime($shiftstarttime) <= $checkToday){
            $fromdate = date('Y-m-d',strtotime($today));
        }else{
            $fromdate = date('Y-m-d',strtotime('-1 days'));
        }

        $shift_data = $this->SitefunctionIot->get_shift_hours($company_id,$fromdate); // shift hour list
        $insert_array = array();
        $error = "";
        foreach($shift_data as $key => $value){
            $starttime = $value->starttime ?? ''; //shift hours starttime 
            $endtime = $value->endtime ?? ''; // shift hours endtime 
            $next_hour_start = date("Y-m-d H:i:s",strtotime($endtime." +1 hours"));
            if(strtotime($endtime) < strtotime(CURRENT_DATETIME)) { // check shift hours not greater then current hour
                foreach ($resources_array as $key => $row) { 
                    $arg_array = array("DATE(report_date)"=>$fromdate,"starttime" => $starttime,"endtime"=>$endtime);
                    $check_already = $this->SitefunctionIot->get_data_by_id("tbl_energy_monitoring_1322","resource_id",$row->location_id,"id",$arg_array,"","","1","row"); // check already inserted data resource id wise 
                    if(!empty($check_already)) {
                        continue; // if already inserted return continue from current machine 
                    }
                    // row table 
                    if($quarter_type){
                        $year = date('Y',strtotime($fromdate));
                        $row_table = "plc_floattable_".$row->location_id."_".$quarter_type."_".$year; // quarter table check
                        if(!$this->db->table_exists($row_table)){
                            $row_table = "plc_floattable_".$row->location_id; // if quarter table not found get row table 
                        }
                    }else{
                        $row_table = "plc_floattable_".$row->location_id; // row table 
                    }
                    // KW tag
                    $kw_tag = $this->db->query("SELECT CONCAT('tag',tag_id) AS kw_tag FROM ank_tags WHERE resource_id = ".$row->location_id." AND tag_type = 'Frequency' AND deleted_at = '0000-00-00 00:00:00';")->row()->kw_tag ?? ''; //KW
                    $kw_sum = 0;

                    if($kw_tag != "") {
                        if ($this->db->field_exists($kw_tag, $row_table)) {
                            $kw_sum = $this->db->query("SELECT ROUND(SUM(".$kw_tag."),2) AS wk_sum FROM ".$row_table." WHERE created_at BETWEEN '".$starttime."' AND '".$endtime."'")->row()->wk_sum ?? 0;
                        }else{
                            $error .= "Column ".$kw_tag." does not exist in ".$row_table."<br>";
                        }

                    }
        
                    // KWH tag
                    $kwh_tag = $this->db->query("SELECT CONCAT('tag',tag_id) AS kwh_tag FROM ank_tags WHERE resource_id = ".$row->location_id." AND tag_type = 'KWH' AND deleted_at = '0000-00-00 00:00:00';")->row()->kwh_tag ?? '';
                    $kwhFirstValue = 0;
                    $kwhLastValue = 0;
                    if($kwh_tag != '') {
                        if ($this->db->field_exists($kwh_tag, $row_table)) {
                            $kwhFirstValue = $this->db->query("SELECT ".$kwh_tag."  AS initial_val FROM ".$row_table." WHERE created_at >= '".$starttime."' AND created_at <= '".$endtime."'  ORDER BY id ASC LIMIT 1")->row()->initial_val ?? 0;    
                            $kwhLastValue = $this->db->query("SELECT ".$kwh_tag." AS lastValue FROM ".$row_table." WHERE created_at > '".$endtime."' AND created_at <= '".$next_hour_start."' ORDER BY id ASC LIMIT 1")->row()->lastValue ?? 0;
                        }else{
                            $error .= "Column ".$kwh_tag." does not exist in ".$row_table."<br>";
                        }
                    }
    
                    // A tag
                    $a_tag = $this->db->query("SELECT CONCAT('tag',tag_id) AS a_tag FROM ank_tags WHERE resource_id = ".$row->location_id." AND tag_type = 'Current (Amp)' AND deleted_at = '0000-00-00 00:00:00';")->row()->a_tag ?? ''; // Ampere 
                    $a_avg = 0;
                    if($a_tag != '') {
                        if ($this->db->field_exists($a_tag, $row_table)) {
                            $a_avg = $this->db->query("SELECT ROUND(AVG(".$a_tag."),2) AS a_avg FROM ".$row_table." WHERE ".$a_tag." > 0 AND  created_at BETWEEN '".$starttime."' AND '".$endtime."'")->row()->a_avg ?? 0;
                        }else{
                            $error .= "Column ".$a_tag." does not exist in ".$row_table."<br>";
                        }
                    }
        
                    // PF tag 
                    $pf_tag = $this->db->query("SELECT CONCAT('tag',tag_id) AS pf_tag FROM ank_tags WHERE resource_id = ".$row->location_id." AND tag_type = 'Power Factor' AND deleted_at = '0000-00-00 00:00:00';")->row()->pf_tag ?? '';
                    $pf_avg = 0; //PF
                    $pf_initial_val = 0;
                    $pf_final_value = 0;
                    if($pf_tag != '') {
                        if ($this->db->field_exists($pf_tag, $row_table)) {
                            $pf_avg = $this->db->query("SELECT ROUND(MAX(".$pf_tag."),2) AS pf_avg FROM ".$row_table." WHERE ".$pf_tag." > 0 AND  created_at BETWEEN '".$starttime."' AND '".$endtime."'")->row()->pf_avg ?? 0;
                        }else{
                            $error .= "Column ".$pf_tag." does not exist in ".$row_table."<br>";
                        }
                    }
                    // V [L-L] tag
                    $vll_tag = $this->db->query("SELECT CONCAT('tag',tag_id) AS vll_tag FROM ank_tags WHERE resource_id = ".$row->location_id." AND tag_type = 'Voltage (LL)' AND deleted_at = '0000-00-00 00:00:00';")->row()->vll_tag ?? ''; //Voltage [L-L]
                    $vll_avg = 0;
                    if($vll_tag != '') {
                        if ($this->db->field_exists($vll_tag, $row_table)) {
                            $vll_avg = $this->db->query("SELECT ROUND(AVG(".$vll_tag."),2) AS vll_avg FROM ".$row_table." WHERE ".$vll_tag." > 0 AND  created_at BETWEEN '".$starttime."' AND '".$endtime."'")->row()->vll_avg ?? 0;
                        }else{
                            $error .= "Column ".$vll_tag." does not exist in ".$row_table."<br>";
                        }
                    }
        
                    // V [L-N] tag
                    $vln_tag = $this->db->query("SELECT CONCAT('tag',tag_id) AS vln_tag FROM ank_tags WHERE resource_id = ".$row->location_id." AND tag_type = 'Voltage (LN)' AND deleted_at = '0000-00-00 00:00:00';")->row()->vln_tag ?? ''; //Voltage [L-N]
        
                    $vln_avg = 0;
                    if($vln_tag != '') {
                        if ($this->db->field_exists($vln_tag, $row_table)) {
                            $vln_avg = $this->db->query("SELECT ROUND(AVG(".$vln_tag."),2) AS vln_avg FROM ".$row_table." WHERE ".$vln_tag." > 0 AND  created_at BETWEEN '".$starttime."' AND '".$endtime."'")->row()->vln_avg ?? 0;
                        }else{
                            $error .= "Column ".$vln_tag." does not exist in ".$row_table."<br>";
                        }
                    }
    
                    $kwh_sum = !empty($kwhLastValue) && !empty($kwhFirstValue) ? round($kwhLastValue - $kwhFirstValue ,2) : 0;
                    $kvah_total = !empty($kwh_sum) && !empty($pf_avg) ? round($kwh_sum - $pf_avg ,2) : 0;
                
                    $insert_array[] = (object) array(
                        "resource_id" => $row->location_id,
                        "floor_name" => $row->location_name,
                        "panel_name" => $row->location_name,
                        "device_name" => $row->location_name,
                        "report_date" => $fromdate,
                        "starttime" => $starttime,
                        "endtime" => $endtime,
                        "kw" => $kw_sum,
                        "kwh" => $kwh_sum,
                        "a" => $a_avg,
                        "pf" => $pf_avg,
                        "v_ll" => $vll_avg,
                        "v_ln" => $vln_avg,
                        "kvah" => $kvah_total,
                        "kwh_first_value" => $kwhFirstValue,
                        "kwh_last_value" => $kwhLastValue,
                        "created_at" => CURRENT_DATETIME
                    );
                }
            }
        }
        if(!empty($insert_array) && count($insert_array) > 0) {
            $this->db->insert_batch("tbl_energy_monitoring_1322",$insert_array);
            echo "Row generated successfully.<br />";
        }
        echo $error;
        echo "<br>";
        echo "success";
    }
    // end
    // @Nilesh@04072024##Amber EMS data transfer for module id : 1321 
    public function amberEMSDataTransferNew(){
        $selected_date = $this->input->get("todate");
        $quarter_type = $this->input->get("quarter");
        $module_id = $this->input->get('module_id'); //required
        $location_id = $this->input->get("location_id");
        if(!$module_id){
            echo "Module Id Required!"; //return false if module id is null or 0
            return false;
        }
        
        $resources_array = $this->IOTModel->moduleWiseLoction($module_id,$location_id); // location list 
        $company_id = $resources_array[0]->company_id ?? 0; //company id

        $today = !empty($selected_date) ? $selected_date : date('Y-m-d'); // get current date
        $shiftdays = $this->SitefunctionIot->get_id_wise_shift($company_id,"asc"); // shift data 
        $startTimett = !empty($shiftdays->start_time) ? $shiftdays->start_time : '00:00:00';
        $shiftstarttime = $today.' '.$startTimett;

        $checkToday = strtotime(CURRENT_DATETIME." -1 hours");
        if(strtotime($shiftstarttime) <= $checkToday){
            $fromdate = date('Y-m-d',strtotime($today));
        }else{
            $fromdate = date('Y-m-d',strtotime('-1 days'));
        }

        $shift_data = $this->SitefunctionIot->get_shift_hours($company_id,$fromdate); // shift hour list
        $insert_array = array();
        $error = "";
        foreach($shift_data as $key => $value){
            $starttime = $value->starttime ?? ''; //shift hours starttime 
            $endtime = $value->endtime ?? ''; // shift hours endtime 
            $next_hour_start = date("Y-m-d H:i:s",strtotime($endtime." +1 hours"));
            if(strtotime($endtime) < strtotime(CURRENT_DATETIME)) { // check shift hours not greater then current hour
                foreach ($resources_array as $key => $row) { 
                    $arg_array = array("DATE(report_date)"=>$fromdate,"starttime" => $starttime,"endtime"=>$endtime);
                    $check_already = $this->SitefunctionIot->get_data_by_id("tbl_energy_monitoring_1321","resource_id",$row->location_id,"id",$arg_array,"","","1","row"); // check already inserted data resource id wise 
                    if(!empty($check_already)) {
                        continue; // if already inserted return continue from current machine 
                    }
                    // row table 
                    if($quarter_type){
                        $year = date('Y',strtotime($fromdate));
                        $row_table = "plc_floattable_".$row->location_id."_".$quarter_type."_".$year; // quarter table check
                        if(!$this->db->table_exists($row_table)){
                            $row_table = "plc_floattable_".$row->location_id; // if quarter table not found get row table 
                        }
                    }else{
                        $row_table = "plc_floattable_".$row->location_id; // row table 
                    }
                    // KW tag
                    $kw_tag = $this->db->query("SELECT CONCAT('tag',tag_id) AS kw_tag FROM ank_tags WHERE resource_id = ".$row->location_id." AND tag_type = 'Frequency' AND deleted_at = '0000-00-00 00:00:00';")->row()->kw_tag ?? ''; //KW
                    $kw_sum = 0;

                    if($kw_tag != "") {
                        if ($this->db->field_exists($kw_tag, $row_table)) {
                            $kw_sum = $this->db->query("SELECT ROUND(SUM(".$kw_tag."),2) AS wk_sum FROM ".$row_table." WHERE created_at BETWEEN '".$starttime."' AND '".$endtime."'")->row()->wk_sum ?? 0;
                        }else{
                            $error .= "Column ".$kw_tag." does not exist in ".$row_table."<br>";
                        }

                    }
        
                    // KWH tag
                    $kwh_tag = $this->db->query("SELECT CONCAT('tag',tag_id) AS kwh_tag FROM ank_tags WHERE resource_id = ".$row->location_id." AND tag_type = 'KWH' AND deleted_at = '0000-00-00 00:00:00';")->row()->kwh_tag ?? '';
                    $kwhFirstValue = 0;
                    $kwhLastValue = 0;
                    if($kwh_tag != '') {
                        if ($this->db->field_exists($kwh_tag, $row_table)) {
                            $kwhFirstValue = $this->db->query("SELECT ".$kwh_tag."  AS initial_val FROM ".$row_table." WHERE created_at >= '".$starttime."' AND created_at <= '".$endtime."'  ORDER BY id ASC LIMIT 1")->row()->initial_val ?? 0;    
                            $kwhLastValue = $this->db->query("SELECT ".$kwh_tag." AS lastValue FROM ".$row_table." WHERE created_at > '".$endtime."' AND created_at <= '".$next_hour_start."' ORDER BY id ASC LIMIT 1")->row()->lastValue ?? 0;
                        }else{
                            $error .= "Column ".$kwh_tag." does not exist in ".$row_table."<br>";
                        }
                    }
    
                    // A tag
                    $a_tag = $this->db->query("SELECT CONCAT('tag',tag_id) AS a_tag FROM ank_tags WHERE resource_id = ".$row->location_id." AND tag_type = 'Current (Amp)' AND deleted_at = '0000-00-00 00:00:00';")->row()->a_tag ?? ''; // Ampere 
                    $a_avg = 0;
                    if($a_tag != '') {
                        if ($this->db->field_exists($a_tag, $row_table)) {
                            $a_avg = $this->db->query("SELECT ROUND(AVG(".$a_tag."),2) AS a_avg FROM ".$row_table." WHERE ".$a_tag." > 0 AND  created_at BETWEEN '".$starttime."' AND '".$endtime."'")->row()->a_avg ?? 0;
                        }else{
                            $error .= "Column ".$a_tag." does not exist in ".$row_table."<br>";
                        }
                    }
        
                    // PF tag 
                    $pf_tag = $this->db->query("SELECT CONCAT('tag',tag_id) AS pf_tag FROM ank_tags WHERE resource_id = ".$row->location_id." AND tag_type = 'Power Factor' AND deleted_at = '0000-00-00 00:00:00';")->row()->pf_tag ?? '';
                    $pf_avg = 0; //PF
                    $pf_initial_val = 0;
                    $pf_final_value = 0;
                    if($pf_tag != '') {
                        if ($this->db->field_exists($pf_tag, $row_table)) {
                            $pf_avg = $this->db->query("SELECT ROUND(MAX(".$pf_tag."),2) AS pf_avg FROM ".$row_table." WHERE ".$pf_tag." > 0 AND  created_at BETWEEN '".$starttime."' AND '".$endtime."'")->row()->pf_avg ?? 0;
                        }else{
                            $error .= "Column ".$pf_tag." does not exist in ".$row_table."<br>";
                        }
                    }
                    // V [L-L] tag
                    $vll_tag = $this->db->query("SELECT CONCAT('tag',tag_id) AS vll_tag FROM ank_tags WHERE resource_id = ".$row->location_id." AND tag_type = 'Voltage (LL)' AND deleted_at = '0000-00-00 00:00:00';")->row()->vll_tag ?? ''; //Voltage [L-L]
                    $vll_avg = 0;
                    if($vll_tag != '') {
                        if ($this->db->field_exists($vll_tag, $row_table)) {
                            $vll_avg = $this->db->query("SELECT ROUND(AVG(".$vll_tag."),2) AS vll_avg FROM ".$row_table." WHERE ".$vll_tag." > 0 AND  created_at BETWEEN '".$starttime."' AND '".$endtime."'")->row()->vll_avg ?? 0;
                        }else{
                            $error .= "Column ".$vll_tag." does not exist in ".$row_table."<br>";
                        }
                    }
        
                    // V [L-N] tag
                    $vln_tag = $this->db->query("SELECT CONCAT('tag',tag_id) AS vln_tag FROM ank_tags WHERE resource_id = ".$row->location_id." AND tag_type = 'Voltage (LN)' AND deleted_at = '0000-00-00 00:00:00';")->row()->vln_tag ?? ''; //Voltage [L-N]
        
                    $vln_avg = 0;
                    if($vln_tag != '') {
                        if ($this->db->field_exists($vln_tag, $row_table)) {
                            $vln_avg = $this->db->query("SELECT ROUND(AVG(".$vln_tag."),2) AS vln_avg FROM ".$row_table." WHERE ".$vln_tag." > 0 AND  created_at BETWEEN '".$starttime."' AND '".$endtime."'")->row()->vln_avg ?? 0;
                        }else{
                            $error .= "Column ".$vln_tag." does not exist in ".$row_table."<br>";
                        }
                    }
    
                    $kwh_sum = !empty($kwhLastValue) && !empty($kwhFirstValue) ? round($kwhLastValue - $kwhFirstValue ,2) : 0;
                    $kvah_total = !empty($kwh_sum) && !empty($pf_avg) ? round($kwh_sum - $pf_avg ,2) : 0;
                
                    $insert_array[] = (object) array(
                        "resource_id" => $row->location_id,
                        "floor_name" => $row->location_name,
                        "panel_name" => $row->location_name,
                        "device_name" => $row->location_name,
                        "report_date" => $fromdate,
                        "starttime" => $starttime,
                        "endtime" => $endtime,
                        "kw" => $kw_sum,
                        "kwh" => $kwh_sum,
                        "a" => $a_avg,
                        "pf" => $pf_avg,
                        "v_ll" => $vll_avg,
                        "v_ln" => $vln_avg,
                        "kvah" => $kvah_total,
                        "kwh_first_value" => $kwhFirstValue,
                        "kwh_last_value" => $kwhLastValue,
                        "created_at" => CURRENT_DATETIME
                    );
                }
            }
        }
        if(!empty($insert_array) && count($insert_array) > 0) {
            $this->db->insert_batch("tbl_energy_monitoring_1321",$insert_array);
            echo "Row generated successfully.<br />";
        }
        echo $error;
        echo "<br>";
        echo "success";
    }
    // end

    // @Nilesh@27062024@amber Amber rj Plan1 data transfer minutes wise module id 1407 
    public function amberAmberrjPlanData(){
        $module_id = $this->input->get("module_id");
        $location_id = $this->input->get("location_id");
        $fromdate_filter = $this->input->get("fromdate");
        if(!$module_id){
            echo "Module Id requried!";
            return false;
        }
        $machine_list = $this->IOTModel->moduleWiseLoction($module_id,$location_id);
        if(empty($machine_list)){
            echo "Loction not found!";
            return false;
        }
        
        $company_id = $machine_list[0]->company_id ?? 0;
        $today_date = !empty($fromdate_filter) ? $fromdate_filter : date('Y-m-d');
        $shiftStart = $this->SitefunctionIot->get_id_wise_shift($company_id,"asc");
        if(empty($shiftStart)){
            echo "Company Shift Not found!";
            return false;
        }
        $shiftstarttime = !empty($shiftStart->start_time) ? $today_date.' '.$shiftStart->start_time : '';
        $total_hours = $this->SitefunctionIot->get_data_by_id("tbl_shift","company_id",$company_id,"SUM(total_hours) as total_hours",array(),"","","","row");
        $shift_hours = !empty($total_hours) && !empty($total_hours->total_hours) ? $total_hours->total_hours : 0;
        $checkToday = strtotime(CURRENT_DATETIME); // CURRENT_DATETIME
        if(strtotime($shiftstarttime) <= $checkToday){
            $fromdate = date('Y-m-d',strtotime($today_date));
        }else{
            $fromdate = date('Y-m-d',strtotime('-1 day',strtotime($today_date)));
        }
        $shift_fromdate = $fromdate.' '.$shiftStart->start_time;
        $shift_enddate = date("Y-m-d H:i:s", strtotime('+'.$shift_hours.' hours', strtotime($shift_fromdate)));

        if(strtotime($shift_fromdate) > $checkToday ){
            echo "fromdate date cannot be greater than the current date.";
            return false;
        }
        if(strtotime($shift_enddate) > $checkToday){
            $shift_enddate = CURRENT_DATETIME;
        }  

        $data_insert_table = $this->SitefunctionIot->get_production_table($module_id,$fromdate,"amber");
        foreach ($machine_list as $key => $value) {
            $location_id = $value->location_id ?? 0;
            $location_name = $value->location_name ?? '';
            // $tablename = "plc_floattable_".$value->location_id."_countbool"; //"plc_floattable_".$location_id."_processed_q1_2024";
            $tablename = "plc_floattable_".$value->location_id;
            $production_tag = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$location_id,"CONCAT('tag',tag_id) AS tag_id",array("parameter_datatype"=>"23","deleted_at"=>"0000-00-00 00:00:00","parameter_name"=>"counter"),"","","","row")->tag_id ?? "";
            $machine_status_tag = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$location_id,"CONCAT('tag',tag_id) AS tag_id",array("virtual_production_status"=>"1","deleted_at"=>"0000-00-00 00:00:00","parameter_name"=>"boolean"),"","","","row")->tag_id ?? "";

            // echo "production tag : ".$production_tag." machine status : ".$machine_status_tag."<br>";
            if($production_tag && $machine_status_tag):
                // get last created at inserted data 
                $cond = "WHERE t1.created_at BETWEEN '".$shift_fromdate."' AND '".$shift_enddate."'";
                if($this->db->table_exists($tablename)) :          
                    $sql = $this->db->query("SELECT mt.company_id,mt.module_id,mt.countbool_id,mt.report_date,mt.report_time,'".$fromdate."' AS shift_date,mt.starttime_working,mt.endtime_working,mt.shift,mt.machine_id,mt.machine_name,mt.model_id,mt.model_name,mt.ideal_cycle_time,mt.per_min_ideal_cycle_time_min,mt.npa,mt.available_minutes,mt.uptime,mt.downtime,ifnull(mt.plan_production,0) AS plan_production,mt.active_multipler,(CASE WHEN mt.per_min_ideal_cycle_time_min > 1 THEN ROUND((CASE WHEN mt.ideal_cycle_time IS NOT NULL THEN (mt.ideal_cycle_time / 60000) ELSE 1 END),2) ELSE 1 END) AS ict_frequency,mt.machine_production,mt.actual_production,ifnull(mt.performance,0) AS performance,ifnull(mt.availability,0) AS availability,ifnull(mt.quality,0) AS quality,ifnull(ROUND((mt.performance * mt.availability * mt.quality) / 10000,2),0) AS oee,mt.created_at FROM(SELECT t1.id AS countbool_id,DATE(t1.created_at) AS report_date,TIME(t1.created_at) AS report_time,st.starttime AS starttime_working,st.endtime AS endtime_working,st.shift_name AS shift,".$company_id." AS company_id,".$module_id." AS module_id,".$location_id." AS machine_id,'".$location_name."' AS machine_name,ifnull(p1.model_id,0) AS model_id,ifnull(p1.mould_name,'') AS model_name,ifnull(p1.ideal_cycle_time,0) AS ideal_cycle_time,ROUND(CASE WHEN p1.ideal_cycle_time IS NOT NULL THEN (p1.ideal_cycle_time / 60000) ELSE 0 END,2) AS per_min_ideal_cycle_time_min,(CASE WHEN t1.created_at BETWEEN st.npa_start_time AND st.npa_end_time THEN 1  ELSE 0 END) AS npa,(CASE WHEN ".$machine_status_tag." IS NOT NULL THEN 1 - (CASE WHEN t1.created_at BETWEEN st.npa_start_time AND st.npa_end_time THEN 1  ELSE 0 END) ELSE 0 END) AS available_minutes,CASE WHEN t1.".$machine_status_tag." = 1 THEN 1 ELSE 0 END AS uptime,CASE WHEN t1.".$machine_status_tag." = 0 THEN 1 ELSE 0 END AS downtime,(CASE WHEN (CASE WHEN t1.created_at BETWEEN st.npa_start_time AND st.npa_end_time THEN 1  ELSE 0 END) = 0 THEN ROUND(p1.total_plan_production / p1.available_minutes,2) ELSE 0 END) AS plan_production,ifnull(p1.active_cavities,0) AS active_multipler,ifnull(p1.ict_frequency,0) AS ict_frequency,t1.".$production_tag." as machine_production,ROUND(t1.".$production_tag." * (CASE WHEN p1.active_cavities IS NOT NULL AND p1.active_cavities > 0 THEN p1.active_cavities ELSE 1 END)) AS actual_production,ROUND(((((CASE WHEN p1.ideal_cycle_time IS NOT NULL THEN (p1.ideal_cycle_time / 60000) ELSE 0 END) * (CASE WHEN t1.".$production_tag." IS NOT NULL THEN t1.".$production_tag." ELSE 0 END)) / (CASE WHEN t1.".$machine_status_tag." = 1 THEN 1 ELSE 0 END)) * 100),2) AS performance,ROUND((((CASE WHEN t1.".$machine_status_tag." = 1 THEN 1 ELSE 0 END) * (CASE WHEN p1.ict_frequency > 0 THEN p1.ict_frequency ELSE 1 END)) / (CASE WHEN ".$machine_status_tag." IS NOT NULL AND p1.total_plan_production IS NOT NULL THEN 1 - (CASE WHEN t1.created_at BETWEEN st.npa_start_time AND st.npa_end_time THEN 1  ELSE 0 END) ELSE 0 END)) * 100 ,2) AS availability,ROUND((((CASE WHEN t1.".$production_tag." IS NOT NULL THEN t1.".$production_tag." ELSE 0 END) - 0) / (CASE WHEN t1.".$production_tag." IS NOT NULL THEN t1.".$production_tag." ELSE 0 END) ) * 100 ,2) AS quality,t1.created_at FROM  ".$tablename." AS t1 LEFT JOIN tbl_production_planning_data AS  p1 ON t1.created_at BETWEEN p1.starttime_working AND p1.endtime_working AND p1.resource_id = ".$location_id." JOIN (SELECT mt.shift_name,mt.starttime,mt.endtime,(CASE WHEN mt.npa_start_Time != '00:00:00' THEN CONCAT(DATE(mt.starttime),' ',mt.npa_start_Time) ELSE '0000-00-00 00:00:00' END) AS npa_start_time,(CASE WHEN mt.npa_end_time != '00:00:00' THEN CONCAT(DATE(mt.endtime),' ',mt.npa_end_time) ELSE '0000-00-00 00:00:00' END) AS npa_end_time,mt.available_minutes,mt.npa_time FROM (SELECT q.shift_name,q.npa_time,(CASE WHEN q.starttime >= q.endtime THEN CONCAT(q.starttime + INTERVAL -1 DAY) ELSE q.starttime END) AS starttime,q.endtime,q.npa_start_Time,q.npa_end_time,ROUND(((TIMESTAMPDIFF(SECOND,(CASE WHEN q.starttime >= q.endtime THEN CONCAT(q.starttime + INTERVAL -1 DAY) ELSE q.starttime END),q.endtime)) / 60) - q.npa_time) AS available_minutes FROM(SELECT sf.shift_name,sh.npa_time,CASE WHEN sh.hour_start_time >= '00:00:01' AND sh.hour_end_time < (SELECT start_time FROM tbl_shift WHERE company_id = ".$company_id." ORDER BY shift_id ASC LIMIT 1) THEN CONCAT('".$fromdate."' + INTERVAL 1 DAY, ' ', sh.hour_start_time) ELSE CONCAT('".$fromdate."', ' ', sh.hour_start_time) END AS starttime,CASE WHEN sh.hour_end_time >= '00:00:01' AND sh.hour_end_time < (SELECT start_time FROM tbl_shift WHERE company_id = ".$company_id." ORDER BY shift_id ASC LIMIT 1) THEN CONCAT('".$fromdate."' + INTERVAL 1 DAY, ' ', sh.hour_end_time)ELSE CONCAT('".$fromdate."', ' ', sh.hour_end_time) END AS endtime,sh.npa_start_Time,sh.npa_end_time FROM tbl_shift_hours AS sh JOIN tbl_shift AS sf ON sf.shift_id = sh.shift_id WHERE sf.company_id = ".$company_id." AND sh.deleted_at = '0000-00-00 00:00:00' AND sf.deleted_at = '0000-00-00 00:00:00') AS q) AS mt ORDER BY mt.starttime ASC) AS st ON t1.created_at BETWEEN st.starttime AND st.endtime ".$cond." AND t1.id NOT IN(SELECT countbool_id FROM ".$data_insert_table." WHERE machine_id = ".$location_id.") GROUP BY t1.id ORDER BY t1.id ASC ) AS mt");
                    $result = $sql->num_rows() > 0 ? $sql->result() : "";
                    if($result):
                        $this->db->insert_batch($data_insert_table,$result);
                    endif;
                endif;
            endif;
        }
        echo "success.";
    }
    // End

    // @Nilesh@05072024##Amber EMS data transfer for module id : 1410 (Injection Molding EMS) 
    public function amberInjectionMoldingEMSDataTransferNew(){
        $selected_date = $this->input->get("todate");
        $quarter_type = $this->input->get("quarter");
        $module_id = $this->input->get('module_id'); //required
        $location_id = $this->input->get("location_id");
        if(!$module_id){
            echo "Module Id Required!"; //return false if module id is null or 0
            return false;
        }
        
        $resources_array = $this->IOTModel->moduleWiseLoction($module_id,$location_id); // location list 
        $company_id = $resources_array[0]->company_id ?? 0; //company id

        $today = !empty($selected_date) ? $selected_date : date('Y-m-d'); // get current date
        $shiftdays = $this->SitefunctionIot->get_id_wise_shift($company_id,"asc"); // shift data 
        $startTimett = !empty($shiftdays->start_time) ? $shiftdays->start_time : '00:00:00';
        $shiftstarttime = $today.' '.$startTimett;

        $checkToday = strtotime(CURRENT_DATETIME." -1 hours");
        if(strtotime($shiftstarttime) <= $checkToday){
            $fromdate = date('Y-m-d',strtotime($today));
        }else{
            $fromdate = date('Y-m-d',strtotime('-1 days'));
        }

        $shift_data = $this->SitefunctionIot->get_shift_hours($company_id,$fromdate); // shift hour list
        $insert_array = array();
        $error = "";
        foreach($shift_data as $key => $value){
            $starttime = $value->starttime ?? ''; //shift hours starttime 
            $endtime = $value->endtime ?? ''; // shift hours endtime 
            $next_hour_start = date("Y-m-d H:i:s",strtotime($endtime." +1 hours"));
            if(strtotime($endtime) < strtotime(CURRENT_DATETIME)) { // check shift hours not greater then current hour
                foreach ($resources_array as $key => $row) { 
                    $arg_array = array("DATE(report_date)"=>$fromdate,"starttime" => $starttime,"endtime"=>$endtime);
                    $check_already = $this->SitefunctionIot->get_data_by_id("tbl_energy_monitoring_1410","resource_id",$row->location_id,"id",$arg_array,"","","1","row"); // check already inserted data resource id wise 
                    if(!empty($check_already)) {
                        continue; // if already inserted return continue from current machine 
                    }
                    // row table 
                    if($quarter_type){
                        $year = date('Y',strtotime($fromdate));
                        $row_table = "plc_floattable_".$row->location_id."_".$quarter_type."_".$year; // quarter table check
                        if(!$this->db->table_exists($row_table)){
                            $row_table = "plc_floattable_".$row->location_id; // if quarter table not found get row table 
                        }
                    }else{
                        $row_table = "plc_floattable_".$row->location_id; // row table 
                    }
                    // KW tag
                    $kw_tag = $this->db->query("SELECT CONCAT('tag',tag_id) AS kw_tag FROM ank_tags WHERE resource_id = ".$row->location_id." AND tag_type = 'Frequency' AND deleted_at = '0000-00-00 00:00:00';")->row()->kw_tag ?? ''; //KW
                    $kw_sum = 0;
                    $frq_avg = 0;
                    if($kw_tag != "") {
                        if ($this->db->field_exists($kw_tag, $row_table)) {
                            $kw_sum = $this->db->query("SELECT ROUND(SUM(".$kw_tag."),2) AS wk_sum FROM ".$row_table." WHERE created_at BETWEEN '".$starttime."' AND '".$endtime."'")->row()->wk_sum ?? 0;

                            // Frequency avg
                            $frq_avg = $this->db->query("SELECT ROUND(AVG(".$kw_tag."),2) AS frq_avg FROM ".$row_table." WHERE created_at BETWEEN '".$starttime."' AND '".$endtime."'")->row()->frq_avg ?? 0;
                        }else{
                            $error .= "Column ".$kw_tag." does not exist in ".$row_table."<br>";
                        }

                    }
        
                    // KWH tag
                    $kwh_tag = $this->db->query("SELECT CONCAT('tag',tag_id) AS kwh_tag FROM ank_tags WHERE resource_id = ".$row->location_id." AND tag_type = 'KWH' AND deleted_at = '0000-00-00 00:00:00';")->row()->kwh_tag ?? '';
                    $kwhFirstValue = 0;
                    $kwhLastValue = 0;
                    if($kwh_tag != '') {
                        if ($this->db->field_exists($kwh_tag, $row_table)) {
                            $kwhFirstValue = $this->db->query("SELECT ".$kwh_tag."  AS initial_val FROM ".$row_table." WHERE created_at >= '".$starttime."' AND created_at <= '".$endtime."'  ORDER BY id ASC LIMIT 1")->row()->initial_val ?? 0;    
                            $kwhLastValue = $this->db->query("SELECT ".$kwh_tag." AS lastValue FROM ".$row_table." WHERE created_at > '".$endtime."' AND created_at <= '".$next_hour_start."' ORDER BY id ASC LIMIT 1")->row()->lastValue ?? 0;
                        }else{
                            $error .= "Column ".$kwh_tag." does not exist in ".$row_table."<br>";
                        }
                    }
    
                    // A tag
                    $a_tag = $this->db->query("SELECT CONCAT('tag',tag_id) AS a_tag FROM ank_tags WHERE resource_id = ".$row->location_id." AND tag_type = 'Current (Amp)' AND deleted_at = '0000-00-00 00:00:00';")->row()->a_tag ?? ''; // Ampere 
                    $a_avg = 0;
                    if($a_tag != '') {
                        if ($this->db->field_exists($a_tag, $row_table)) {
                            $a_avg = $this->db->query("SELECT ROUND(AVG(".$a_tag."),2) AS a_avg FROM ".$row_table." WHERE ".$a_tag." > 0 AND  created_at BETWEEN '".$starttime."' AND '".$endtime."'")->row()->a_avg ?? 0;
                        }else{
                            $error .= "Column ".$a_tag." does not exist in ".$row_table."<br>";
                        }
                    }
        
                    // PF tag 
                    $pf_tag = $this->db->query("SELECT CONCAT('tag',tag_id) AS pf_tag FROM ank_tags WHERE resource_id = ".$row->location_id." AND tag_type = 'Power Factor' AND deleted_at = '0000-00-00 00:00:00';")->row()->pf_tag ?? '';
                    $pf_avg = 0; //PF
                    $pf_initial_val = 0;
                    $pf_final_value = 0;
                    if($pf_tag != '') {
                        if ($this->db->field_exists($pf_tag, $row_table)) {
                            $pf_avg = $this->db->query("SELECT ROUND(MAX(".$pf_tag."),2) AS pf_avg FROM ".$row_table." WHERE ".$pf_tag." > 0 AND  created_at BETWEEN '".$starttime."' AND '".$endtime."'")->row()->pf_avg ?? 0;
                        }else{
                            $error .= "Column ".$pf_tag." does not exist in ".$row_table."<br>";
                        }
                    }
                    // V [L-L] tag
                    $vll_tag = $this->db->query("SELECT CONCAT('tag',tag_id) AS vll_tag FROM ank_tags WHERE resource_id = ".$row->location_id." AND tag_type = 'Voltage (LL)' AND deleted_at = '0000-00-00 00:00:00';")->row()->vll_tag ?? ''; //Voltage [L-L]
                    $vll_avg = 0;
                    if($vll_tag != '') {
                        if ($this->db->field_exists($vll_tag, $row_table)) {
                            $vll_avg = $this->db->query("SELECT ROUND(AVG(".$vll_tag."),2) AS vll_avg FROM ".$row_table." WHERE ".$vll_tag." > 0 AND  created_at BETWEEN '".$starttime."' AND '".$endtime."'")->row()->vll_avg ?? 0;
                        }else{
                            $error .= "Column ".$vll_tag." does not exist in ".$row_table."<br>";
                        }
                    }
        
                    // V [L-N] tag
                    $vln_tag = $this->db->query("SELECT CONCAT('tag',tag_id) AS vln_tag FROM ank_tags WHERE resource_id = ".$row->location_id." AND tag_type = 'Voltage (LN)' AND deleted_at = '0000-00-00 00:00:00';")->row()->vln_tag ?? ''; //Voltage [L-N]
        
                    $vln_avg = 0;
                    if($vln_tag != '') {
                        if ($this->db->field_exists($vln_tag, $row_table)) {
                            $vln_avg = $this->db->query("SELECT ROUND(AVG(".$vln_tag."),2) AS vln_avg FROM ".$row_table." WHERE ".$vln_tag." > 0 AND  created_at BETWEEN '".$starttime."' AND '".$endtime."'")->row()->vln_avg ?? 0;
                        }else{
                            $error .= "Column ".$vln_tag." does not exist in ".$row_table."<br>";
                        }
                    }
    
                    $kwh_sum = !empty($kwhLastValue) && !empty($kwhFirstValue) ? round($kwhLastValue - $kwhFirstValue ,2) : 0;
                    $kvah_total = !empty($kwh_sum) && !empty($pf_avg) ? round($kwh_sum - $pf_avg ,2) : 0;
                
                    $insert_array[] = (object) array(
                        "resource_id" => $row->location_id,
                        "floor_name" => $row->location_name,
                        "panel_name" => $row->location_name,
                        "device_name" => $row->location_name,
                        "report_date" => $fromdate,
                        "starttime" => $starttime,
                        "endtime" => $endtime,
                        "kw" => $kw_sum,
                        "kwh" => $kwh_sum,
                        "a" => $a_avg,
                        "pf" => $pf_avg,
                        "v_ll" => $vll_avg,
                        "v_ln" => $vln_avg,
                        "kvah" => $kvah_total,
                        "frequency" => $frq_avg,
                        "created_at" => CURRENT_DATETIME
                    );
                }
            }
        }
        if(!empty($insert_array) && count($insert_array) > 0) {
            $this->db->insert_batch("tbl_energy_monitoring_1410",$insert_array);
            echo "Row generated successfully.<br />";
        }
        echo $error;
        echo "<br>";
        echo "success";
    }
    // end

    // @Nilesh@05072024##Amber EMS data transfer for module id : 1416 (Heat Exchanger EMS) 
    public function amberHeatExchangerEMSDataTransferNew(){
        $selected_date = $this->input->get("todate");
        $quarter_type = $this->input->get("quarter");
        $module_id = $this->input->get('module_id'); //required
        $location_id = $this->input->get("location_id");
        if(!$module_id){
            echo "Module Id Required!"; //return false if module id is null or 0
            return false;
        }
        
        $resources_array = $this->IOTModel->moduleWiseLoction($module_id,$location_id); // location list 
        $company_id = $resources_array[0]->company_id ?? 0; //company id

        $today = !empty($selected_date) ? $selected_date : date('Y-m-d'); // get current date
        $shiftdays = $this->SitefunctionIot->get_id_wise_shift($company_id,"asc"); // shift data 
        $startTimett = !empty($shiftdays->start_time) ? $shiftdays->start_time : '00:00:00';
        $shiftstarttime = $today.' '.$startTimett;

        $checkToday = strtotime(CURRENT_DATETIME." -1 hours");
        if(strtotime($shiftstarttime) <= $checkToday){
            $fromdate = date('Y-m-d',strtotime($today));
        }else{
            $fromdate = date('Y-m-d',strtotime('-1 days'));
        }

        $shift_data = $this->SitefunctionIot->get_shift_hours($company_id,$fromdate); // shift hour list
        $insert_array = array();
        $error = "";
        foreach($shift_data as $key => $value){
            $starttime = $value->starttime ?? ''; //shift hours starttime 
            $endtime = $value->endtime ?? ''; // shift hours endtime 
            $next_hour_start = date("Y-m-d H:i:s",strtotime($endtime." +1 hours"));
            if(strtotime($endtime) < strtotime(CURRENT_DATETIME)) { // check shift hours not greater then current hour
                foreach ($resources_array as $key => $row) { 
                    $arg_array = array("DATE(report_date)"=>$fromdate,"starttime" => $starttime,"endtime"=>$endtime);
                    $check_already = $this->SitefunctionIot->get_data_by_id("tbl_energy_monitoring_1416","resource_id",$row->location_id,"id",$arg_array,"","","1","row"); // check already inserted data resource id wise 
                    if(!empty($check_already)) {
                        continue; // if already inserted return continue from current machine 
                    }
                    // row table 
                    if($quarter_type){
                        $year = date('Y',strtotime($fromdate));
                        $row_table = "plc_floattable_".$row->location_id."_".$quarter_type."_".$year; // quarter table check
                        if(!$this->db->table_exists($row_table)){
                            $row_table = "plc_floattable_".$row->location_id; // if quarter table not found get row table 
                        }
                    }else{
                        $row_table = "plc_floattable_".$row->location_id; // row table 
                    }
                    // KW tag
                    $kw_tag = $this->db->query("SELECT CONCAT('tag',tag_id) AS kw_tag FROM ank_tags WHERE resource_id = ".$row->location_id." AND tag_type = 'Frequency' AND deleted_at = '0000-00-00 00:00:00';")->row()->kw_tag ?? ''; //KW
                    $kw_sum = 0;
                    $frq_avg = 0;
                    if($kw_tag != "") {
                        if ($this->db->field_exists($kw_tag, $row_table)) {
                            $kw_sum = $this->db->query("SELECT ROUND(SUM(".$kw_tag."),2) AS wk_sum FROM ".$row_table." WHERE created_at BETWEEN '".$starttime."' AND '".$endtime."'")->row()->wk_sum ?? 0;

                            // Frequency avg
                            $frq_avg = $this->db->query("SELECT ROUND(AVG(".$kw_tag."),2) AS frq_avg FROM ".$row_table." WHERE created_at BETWEEN '".$starttime."' AND '".$endtime."'")->row()->frq_avg ?? 0;
                        }else{
                            $error .= "Column ".$kw_tag." does not exist in ".$row_table."<br>";
                        }

                    }
        
                    // KWH tag
                    $kwh_tag = $this->db->query("SELECT CONCAT('tag',tag_id) AS kwh_tag FROM ank_tags WHERE resource_id = ".$row->location_id." AND tag_type = 'KWH' AND deleted_at = '0000-00-00 00:00:00';")->row()->kwh_tag ?? '';
                    $kwhFirstValue = 0;
                    $kwhLastValue = 0;
                    if($kwh_tag != '') {
                        if ($this->db->field_exists($kwh_tag, $row_table)) {
                            $kwhFirstValue = $this->db->query("SELECT ".$kwh_tag."  AS initial_val FROM ".$row_table." WHERE created_at >= '".$starttime."' AND created_at <= '".$endtime."'  ORDER BY id ASC LIMIT 1")->row()->initial_val ?? 0;    
                            $kwhLastValue = $this->db->query("SELECT ".$kwh_tag." AS lastValue FROM ".$row_table." WHERE created_at > '".$endtime."' AND created_at <= '".$next_hour_start."' ORDER BY id ASC LIMIT 1")->row()->lastValue ?? 0;
                        }else{
                            $error .= "Column ".$kwh_tag." does not exist in ".$row_table."<br>";
                        }
                    }
    
                    // A tag
                    $a_tag = $this->db->query("SELECT CONCAT('tag',tag_id) AS a_tag FROM ank_tags WHERE resource_id = ".$row->location_id." AND tag_type = 'Current (Amp)' AND deleted_at = '0000-00-00 00:00:00';")->row()->a_tag ?? ''; // Ampere 
                    $a_avg = 0;
                    if($a_tag != '') {
                        if ($this->db->field_exists($a_tag, $row_table)) {
                            $a_avg = $this->db->query("SELECT ROUND(AVG(".$a_tag."),2) AS a_avg FROM ".$row_table." WHERE ".$a_tag." > 0 AND  created_at BETWEEN '".$starttime."' AND '".$endtime."'")->row()->a_avg ?? 0;
                        }else{
                            $error .= "Column ".$a_tag." does not exist in ".$row_table."<br>";
                        }
                    }
        
                    // PF tag 
                    $pf_tag = $this->db->query("SELECT CONCAT('tag',tag_id) AS pf_tag FROM ank_tags WHERE resource_id = ".$row->location_id." AND tag_type = 'Power Factor' AND deleted_at = '0000-00-00 00:00:00';")->row()->pf_tag ?? '';
                    $pf_avg = 0; //PF
                    $pf_initial_val = 0;
                    $pf_final_value = 0;
                    if($pf_tag != '') {
                        if ($this->db->field_exists($pf_tag, $row_table)) {
                            $pf_avg = $this->db->query("SELECT ROUND(MAX(".$pf_tag."),2) AS pf_avg FROM ".$row_table." WHERE ".$pf_tag." > 0 AND  created_at BETWEEN '".$starttime."' AND '".$endtime."'")->row()->pf_avg ?? 0;
                        }else{
                            $error .= "Column ".$pf_tag." does not exist in ".$row_table."<br>";
                        }
                    }
                    // V [L-L] tag
                    $vll_tag = $this->db->query("SELECT CONCAT('tag',tag_id) AS vll_tag FROM ank_tags WHERE resource_id = ".$row->location_id." AND tag_type = 'Voltage (LL)' AND deleted_at = '0000-00-00 00:00:00';")->row()->vll_tag ?? ''; //Voltage [L-L]
                    $vll_avg = 0;
                    if($vll_tag != '') {
                        if ($this->db->field_exists($vll_tag, $row_table)) {
                            $vll_avg = $this->db->query("SELECT ROUND(AVG(".$vll_tag."),2) AS vll_avg FROM ".$row_table." WHERE ".$vll_tag." > 0 AND  created_at BETWEEN '".$starttime."' AND '".$endtime."'")->row()->vll_avg ?? 0;
                        }else{
                            $error .= "Column ".$vll_tag." does not exist in ".$row_table."<br>";
                        }
                    }
        
                    // V [L-N] tag
                    $vln_tag = $this->db->query("SELECT CONCAT('tag',tag_id) AS vln_tag FROM ank_tags WHERE resource_id = ".$row->location_id." AND tag_type = 'Voltage (LN)' AND deleted_at = '0000-00-00 00:00:00';")->row()->vln_tag ?? ''; //Voltage [L-N]
        
                    $vln_avg = 0;
                    if($vln_tag != '') {
                        if ($this->db->field_exists($vln_tag, $row_table)) {
                            $vln_avg = $this->db->query("SELECT ROUND(AVG(".$vln_tag."),2) AS vln_avg FROM ".$row_table." WHERE ".$vln_tag." > 0 AND  created_at BETWEEN '".$starttime."' AND '".$endtime."'")->row()->vln_avg ?? 0;
                        }else{
                            $error .= "Column ".$vln_tag." does not exist in ".$row_table."<br>";
                        }
                    }
    
                    $kwh_sum = !empty($kwhLastValue) && !empty($kwhFirstValue) ? round($kwhLastValue - $kwhFirstValue ,2) : 0;
                    $kvah_total = !empty($kwh_sum) && !empty($pf_avg) ? round($kwh_sum - $pf_avg ,2) : 0;
                
                    $insert_array[] = (object) array(
                        "resource_id" => $row->location_id,
                        "floor_name" => $row->location_name,
                        "panel_name" => $row->location_name,
                        "device_name" => $row->location_name,
                        "report_date" => $fromdate,
                        "starttime" => $starttime,
                        "endtime" => $endtime,
                        "kw" => $kw_sum,
                        "kwh" => $kwh_sum,
                        "a" => $a_avg,
                        "pf" => $pf_avg,
                        "v_ll" => $vll_avg,
                        "v_ln" => $vln_avg,
                        "kvah" => $kvah_total,
                        "frequency" => $frq_avg,
                        "created_at" => CURRENT_DATETIME
                    );
                }
            }
        }
        if(!empty($insert_array) && count($insert_array) > 0) {
            $this->db->insert_batch("tbl_energy_monitoring_1416",$insert_array);
            echo "Row generated successfully.<br />";
        }
        echo $error;
        echo "<br>";
        echo "success";
    }
    // end

    // @Nilesh@10072024 minda data transfer for  module(Vertical Moulding M/C) module id : 5 
    public function mindaVerticalMouldingPlanData(){
        $module_id = $this->input->get("module_id");
        $location_id = $this->input->get("location_id");
        $fromdate_filter = $this->input->get("fromdate");
        if(!$module_id){
            echo "Module Id requried!";
            return false;
        }
        $machine_list = $this->IOTModel->moduleWiseLoction($module_id,$location_id);
        // echo "<pre>";print_r($machine_list);exit;
        if(empty($machine_list)){
            echo "Loction not found!";
            return false;
        }
        
        $company_id = $machine_list[0]->company_id ?? 0;
        $today_date = !empty($fromdate_filter) ? $fromdate_filter : date('Y-m-d');
        $shiftStart = $this->SitefunctionIot->get_id_wise_shift($company_id,"asc");
        $shiftstarttime = !empty($shiftStart->start_time) ? $today_date.' '.$shiftStart->start_time : '';
        $total_hours = $this->SitefunctionIot->get_data_by_id("tbl_shift","company_id",$company_id,"SUM(total_hours) as total_hours",array(),"","","","row");
        $shift_hours = !empty($total_hours) && !empty($total_hours->total_hours) ? $total_hours->total_hours : 0;
        $checkToday = strtotime(CURRENT_DATETIME); // CURRENT_DATETIME
        if(strtotime($shiftstarttime) <= $checkToday){
            $fromdate = date('Y-m-d',strtotime($today_date));
        }else{
            $fromdate = date('Y-m-d',strtotime('-1 day',strtotime($today_date)));
        }
        $shift_fromdate = $fromdate.' '.$shiftStart->start_time;
        $shift_enddate = date("Y-m-d H:i:s", strtotime('+'.$shift_hours.' hours', strtotime($shift_fromdate)));

        if(strtotime($shift_fromdate) > $checkToday ){
            echo "fromdate date cannot be greater than the current date.";
            return false;
        }
        if(strtotime($shift_enddate) > $checkToday){
            $shift_enddate = CURRENT_DATETIME;
        }  
        foreach ($machine_list as $key => $value) {
            $location_id = $value->location_id ?? 0;
            $location_name = $value->location_name ?? '';
            // $tablename = "plc_floattable_".$value->location_id."_countbool"; //"plc_floattable_".$location_id."_processed_q1_2024";
            $tablename = "plc_floattable_".$value->location_id;
            $production_tag = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$location_id,"CONCAT('tag',tag_id) AS tag_id",array("parameter_datatype"=>"23","deleted_at"=>"0000-00-00 00:00:00","parameter_name"=>"counter"),"","","","row")->tag_id ?? "";
            $machine_status_tag = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$location_id,"CONCAT('tag',tag_id) AS tag_id",array("virtual_production_status"=>"1","deleted_at"=>"0000-00-00 00:00:00","parameter_name"=>"boolean"),"","","","row")->tag_id ?? "";

            // echo "location id : ".$location_id." location Name : ".$location_name." production tag : ".$production_tag." Machine status tag : ".$machine_status_tag."<br>";

            if($production_tag && $machine_status_tag):
                // get last created at inserted data 
                $cond = "WHERE t1.created_at BETWEEN '".$shift_fromdate."' AND '".$shift_enddate."'";
                if($this->db->table_exists($tablename)) :          
                    $sql = $this->db->query("SELECT mt.company_id,mt.module_id,mt.countbool_id,mt.report_date,mt.report_time,'".$fromdate."' AS shift_date,mt.starttime_working,mt.endtime_working,mt.shift,mt.machine_id,mt.machine_name,mt.model_id,mt.model_name,mt.ideal_cycle_time,mt.per_min_ideal_cycle_time_min,mt.npa,mt.available_minutes,mt.uptime,mt.downtime,ifnull(mt.plan_production,0) AS plan_production,mt.active_multipler,(CASE WHEN mt.per_min_ideal_cycle_time_min > 1 THEN ROUND((CASE WHEN mt.ideal_cycle_time IS NOT NULL THEN (mt.ideal_cycle_time / 60000) ELSE 1 END),2) ELSE 1 END) AS ict_frequency,mt.machine_production,mt.actual_production,ifnull(mt.performance,0) AS performance,ifnull(mt.availability,0) AS availability,ifnull(mt.quality,0) AS quality,ifnull(ROUND((mt.performance * mt.availability * mt.quality) / 10000,2),0) AS oee,mt.created_at FROM(SELECT t1.id AS countbool_id,DATE(t1.created_at) AS report_date,TIME(t1.created_at) AS report_time,st.starttime AS starttime_working,st.endtime AS endtime_working,st.shift_name AS shift,".$company_id." AS company_id,".$module_id." AS module_id,".$location_id." AS machine_id,'".$location_name."' AS machine_name,ifnull(p1.model_id,0) AS model_id,ifnull(p1.mould_name,'') AS model_name,ifnull(p1.ideal_cycle_time,0) AS ideal_cycle_time,ROUND(CASE WHEN p1.ideal_cycle_time IS NOT NULL THEN (p1.ideal_cycle_time / 60000) ELSE 0 END,2) AS per_min_ideal_cycle_time_min,(CASE WHEN t1.created_at BETWEEN st.npa_start_time AND st.npa_end_time THEN 1  ELSE 0 END) AS npa,(CASE WHEN ".$machine_status_tag." IS NOT NULL AND p1.total_plan_production IS NOT NULL THEN 1 - (CASE WHEN t1.created_at BETWEEN st.npa_start_time AND st.npa_end_time THEN 1  ELSE 0 END) ELSE 0 END) AS available_minutes,CASE WHEN t1.".$machine_status_tag." = 1 THEN 1 ELSE 0 END AS uptime,CASE WHEN t1.".$machine_status_tag." = 0 THEN 1 ELSE 0 END AS downtime,(CASE WHEN (CASE WHEN t1.created_at BETWEEN st.npa_start_time AND st.npa_end_time THEN 1  ELSE 0 END) = 0 THEN ROUND(p1.total_plan_production / p1.available_minutes,2) ELSE 0 END) AS plan_production,ifnull(p1.active_cavities,0) AS active_multipler,ifnull(p1.ict_frequency,0) AS ict_frequency,t1.".$production_tag." as machine_production,ROUND(t1.".$production_tag." * (CASE WHEN p1.active_cavities IS NOT NULL AND p1.active_cavities > 0 THEN p1.active_cavities ELSE 1 END)) AS actual_production,ROUND(((((CASE WHEN p1.ideal_cycle_time IS NOT NULL THEN (p1.ideal_cycle_time / 60000) ELSE 0 END) * (CASE WHEN t1.".$production_tag." IS NOT NULL THEN t1.".$production_tag." ELSE 0 END)) / (CASE WHEN t1.".$machine_status_tag." = 1 THEN 1 ELSE 0 END)) * 100),2) AS performance,ROUND((((CASE WHEN t1.".$machine_status_tag." = 1 THEN 1 ELSE 0 END) * (CASE WHEN p1.ict_frequency > 0 THEN p1.ict_frequency ELSE 1 END)) / (CASE WHEN ".$machine_status_tag." IS NOT NULL AND p1.total_plan_production IS NOT NULL THEN 1 - (CASE WHEN t1.created_at BETWEEN st.npa_start_time AND st.npa_end_time THEN 1  ELSE 0 END) ELSE 0 END)) * 100 ,2) AS availability,ROUND((((CASE WHEN t1.".$production_tag." IS NOT NULL THEN t1.".$production_tag." ELSE 0 END) - 0) / (CASE WHEN t1.".$production_tag." IS NOT NULL THEN t1.".$production_tag." ELSE 0 END) ) * 100 ,2) AS quality,t1.created_at FROM  ".$tablename." AS t1 LEFT JOIN tbl_production_planning_data AS  p1 ON t1.created_at BETWEEN p1.starttime_working AND p1.endtime_working AND p1.resource_id = ".$location_id." JOIN (SELECT mt.shift_name,mt.starttime,mt.endtime,(CASE WHEN mt.npa_start_Time != '00:00:00' THEN CONCAT(DATE(mt.starttime),' ',mt.npa_start_Time) ELSE '0000-00-00 00:00:00' END) AS npa_start_time,(CASE WHEN mt.npa_end_time != '00:00:00' THEN CONCAT(DATE(mt.endtime),' ',mt.npa_end_time) ELSE '0000-00-00 00:00:00' END) AS npa_end_time,mt.available_minutes,mt.npa_time FROM (SELECT q.shift_name,q.npa_time,(CASE WHEN q.starttime >= q.endtime THEN CONCAT(q.starttime + INTERVAL -1 DAY) ELSE q.starttime END) AS starttime,q.endtime,q.npa_start_Time,q.npa_end_time,ROUND(((TIMESTAMPDIFF(SECOND,(CASE WHEN q.starttime >= q.endtime THEN CONCAT(q.starttime + INTERVAL -1 DAY) ELSE q.starttime END),q.endtime)) / 60) - q.npa_time) AS available_minutes FROM(SELECT sf.shift_name,sh.npa_time,CASE WHEN sh.hour_start_time >= '00:00:01' AND sh.hour_end_time < (SELECT start_time FROM tbl_shift WHERE company_id = ".$company_id." ORDER BY shift_id ASC LIMIT 1) THEN CONCAT('".$fromdate."' + INTERVAL 1 DAY, ' ', sh.hour_start_time) ELSE CONCAT('".$fromdate."', ' ', sh.hour_start_time) END AS starttime,CASE WHEN sh.hour_end_time >= '00:00:01' AND sh.hour_end_time < (SELECT start_time FROM tbl_shift WHERE company_id = ".$company_id." ORDER BY shift_id ASC LIMIT 1) THEN CONCAT('".$fromdate."' + INTERVAL 1 DAY, ' ', sh.hour_end_time)ELSE CONCAT('".$fromdate."', ' ', sh.hour_end_time) END AS endtime,sh.npa_start_Time,sh.npa_end_time FROM tbl_shift_hours AS sh JOIN tbl_shift AS sf ON sf.shift_id = sh.shift_id WHERE sf.company_id = ".$company_id." AND sh.deleted_at = '0000-00-00 00:00:00' AND sf.deleted_at = '0000-00-00 00:00:00') AS q) AS mt ORDER BY mt.starttime ASC) AS st ON t1.created_at BETWEEN st.starttime AND st.endtime ".$cond." AND t1.id NOT IN(SELECT countbool_id FROM tbl_minda_plan_production_data_5 WHERE machine_id = ".$location_id.") GROUP BY t1.id ORDER BY t1.id ASC ) AS mt");
                    // echo $this->db->last_query();exit;
                    $result = $sql->num_rows() > 0 ? $sql->result() : "";
                    if($result):
                        $this->db->insert_batch("tbl_minda_plan_production_data_5",$result);
                    endif;
                endif;
            endif;
        }
        echo "success.";
    }
    // end
    // @Nilesh@10072024 minda data transfer for  module(Press Shop) module id : 6 
    public function mindaPressShopData(){
        $module_id = $this->input->get("module_id");
        $location_id = $this->input->get("location_id");
        $fromdate_filter = $this->input->get("fromdate");
        if(!$module_id){
            echo "Module Id requried!";
            return false;
        }
        $machine_list = $this->IOTModel->moduleWiseLoction($module_id,$location_id);
        // echo "<pre>";print_r($machine_list);exit;
        if(empty($machine_list)){
            echo "Loction not found!";
            return false;
        }
        
        $company_id = $machine_list[0]->company_id ?? 0;
        $today_date = !empty($fromdate_filter) ? $fromdate_filter : date('Y-m-d');
        $shiftStart = $this->SitefunctionIot->get_id_wise_shift($company_id,"asc");
        $shiftstarttime = !empty($shiftStart->start_time) ? $today_date.' '.$shiftStart->start_time : '';
        $total_hours = $this->SitefunctionIot->get_data_by_id("tbl_shift","company_id",$company_id,"SUM(total_hours) as total_hours",array(),"","","","row");
        $shift_hours = !empty($total_hours) && !empty($total_hours->total_hours) ? $total_hours->total_hours : 0;
        $checkToday = strtotime(CURRENT_DATETIME); // CURRENT_DATETIME
        if(strtotime($shiftstarttime) <= $checkToday){
            $fromdate = date('Y-m-d',strtotime($today_date));
        }else{
            $fromdate = date('Y-m-d',strtotime('-1 day',strtotime($today_date)));
        }
        $shift_fromdate = $fromdate.' '.$shiftStart->start_time;
        $shift_enddate = date("Y-m-d H:i:s", strtotime('+'.$shift_hours.' hours', strtotime($shift_fromdate)));

        if(strtotime($shift_fromdate) > $checkToday ){
            echo "fromdate date cannot be greater than the current date.";
            return false;
        }
        if(strtotime($shift_enddate) > $checkToday){
            $shift_enddate = CURRENT_DATETIME;
        }  
        foreach ($machine_list as $key => $value) {
            $location_id = $value->location_id ?? 0;
            $location_name = $value->location_name ?? '';
            // $tablename = "plc_floattable_".$value->location_id."_countbool"; //"plc_floattable_".$location_id."_processed_q1_2024";
            $tablename = "plc_floattable_".$value->location_id;
            $production_tag = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$location_id,"CONCAT('tag',tag_id) AS tag_id",array("parameter_datatype"=>"23","deleted_at"=>"0000-00-00 00:00:00","parameter_name"=>"counter"),"","","","row")->tag_id ?? "";
            $machine_status_tag = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$location_id,"CONCAT('tag',tag_id) AS tag_id",array("virtual_production_status"=>"1","deleted_at"=>"0000-00-00 00:00:00","parameter_name"=>"boolean"),"","","","row")->tag_id ?? "";

            // echo "location id : ".$location_id." location Name : ".$location_name." production tag : ".$production_tag." Machine status tag : ".$machine_status_tag."<br>";

            if($production_tag && $machine_status_tag):
                // get last created at inserted data 
                $cond = "WHERE t1.created_at BETWEEN '".$shift_fromdate."' AND '".$shift_enddate."'";
                if($this->db->table_exists($tablename)) :          
                    $sql = $this->db->query("SELECT mt.company_id,mt.module_id,mt.countbool_id,mt.report_date,mt.report_time,'".$fromdate."' AS shift_date,mt.starttime_working,mt.endtime_working,mt.shift,mt.machine_id,mt.machine_name,mt.model_id,mt.model_name,mt.ideal_cycle_time,mt.per_min_ideal_cycle_time_min,mt.npa,mt.available_minutes,mt.uptime,mt.downtime,ifnull(mt.plan_production,0) AS plan_production,mt.active_multipler,(CASE WHEN mt.per_min_ideal_cycle_time_min > 1 THEN ROUND((CASE WHEN mt.ideal_cycle_time IS NOT NULL THEN (mt.ideal_cycle_time / 60000) ELSE 1 END),2) ELSE 1 END) AS ict_frequency,mt.machine_production,mt.actual_production,ifnull(mt.performance,0) AS performance,ifnull(mt.availability,0) AS availability,ifnull(mt.quality,0) AS quality,ifnull(ROUND((mt.performance * mt.availability * mt.quality) / 10000,2),0) AS oee,mt.created_at FROM(SELECT t1.id AS countbool_id,DATE(t1.created_at) AS report_date,TIME(t1.created_at) AS report_time,st.starttime AS starttime_working,st.endtime AS endtime_working,st.shift_name AS shift,".$company_id." AS company_id,".$module_id." AS module_id,".$location_id." AS machine_id,'".$location_name."' AS machine_name,ifnull(p1.model_id,0) AS model_id,ifnull(p1.mould_name,'') AS model_name,ifnull(p1.ideal_cycle_time,0) AS ideal_cycle_time,ROUND(CASE WHEN p1.ideal_cycle_time IS NOT NULL THEN (p1.ideal_cycle_time / 60000) ELSE 0 END,2) AS per_min_ideal_cycle_time_min,(CASE WHEN t1.created_at BETWEEN st.npa_start_time AND st.npa_end_time THEN 1  ELSE 0 END) AS npa,(CASE WHEN ".$machine_status_tag." IS NOT NULL AND p1.total_plan_production IS NOT NULL THEN 1 - (CASE WHEN t1.created_at BETWEEN st.npa_start_time AND st.npa_end_time THEN 1  ELSE 0 END) ELSE 0 END) AS available_minutes,CASE WHEN t1.".$machine_status_tag." = 1 THEN 1 ELSE 0 END AS uptime,CASE WHEN t1.".$machine_status_tag." = 0 THEN 1 ELSE 0 END AS downtime,(CASE WHEN (CASE WHEN t1.created_at BETWEEN st.npa_start_time AND st.npa_end_time THEN 1  ELSE 0 END) = 0 THEN ROUND(p1.total_plan_production / p1.available_minutes,2) ELSE 0 END) AS plan_production,ifnull(p1.active_cavities,0) AS active_multipler,ifnull(p1.ict_frequency,0) AS ict_frequency,t1.".$production_tag." as machine_production,ROUND(t1.".$production_tag." * (CASE WHEN p1.active_cavities IS NOT NULL AND p1.active_cavities > 0 THEN p1.active_cavities ELSE 1 END)) AS actual_production,ROUND(((((CASE WHEN p1.ideal_cycle_time IS NOT NULL THEN (p1.ideal_cycle_time / 60000) ELSE 0 END) * (CASE WHEN t1.".$production_tag." IS NOT NULL THEN t1.".$production_tag." ELSE 0 END)) / (CASE WHEN t1.".$machine_status_tag." = 1 THEN 1 ELSE 0 END)) * 100),2) AS performance,ROUND((((CASE WHEN t1.".$machine_status_tag." = 1 THEN 1 ELSE 0 END) * (CASE WHEN p1.ict_frequency > 0 THEN p1.ict_frequency ELSE 1 END)) / (CASE WHEN ".$machine_status_tag." IS NOT NULL AND p1.total_plan_production IS NOT NULL THEN 1 - (CASE WHEN t1.created_at BETWEEN st.npa_start_time AND st.npa_end_time THEN 1  ELSE 0 END) ELSE 0 END)) * 100 ,2) AS availability,ROUND((((CASE WHEN t1.".$production_tag." IS NOT NULL THEN t1.".$production_tag." ELSE 0 END) - 0) / (CASE WHEN t1.".$production_tag." IS NOT NULL THEN t1.".$production_tag." ELSE 0 END) ) * 100 ,2) AS quality,t1.created_at FROM  ".$tablename." AS t1 LEFT JOIN tbl_production_planning_data AS  p1 ON t1.created_at BETWEEN p1.starttime_working AND p1.endtime_working AND p1.resource_id = ".$location_id." JOIN (SELECT mt.shift_name,mt.starttime,mt.endtime,(CASE WHEN mt.npa_start_Time != '00:00:00' THEN CONCAT(DATE(mt.starttime),' ',mt.npa_start_Time) ELSE '0000-00-00 00:00:00' END) AS npa_start_time,(CASE WHEN mt.npa_end_time != '00:00:00' THEN CONCAT(DATE(mt.endtime),' ',mt.npa_end_time) ELSE '0000-00-00 00:00:00' END) AS npa_end_time,mt.available_minutes,mt.npa_time FROM (SELECT q.shift_name,q.npa_time,(CASE WHEN q.starttime >= q.endtime THEN CONCAT(q.starttime + INTERVAL -1 DAY) ELSE q.starttime END) AS starttime,q.endtime,q.npa_start_Time,q.npa_end_time,ROUND(((TIMESTAMPDIFF(SECOND,(CASE WHEN q.starttime >= q.endtime THEN CONCAT(q.starttime + INTERVAL -1 DAY) ELSE q.starttime END),q.endtime)) / 60) - q.npa_time) AS available_minutes FROM(SELECT sf.shift_name,sh.npa_time,CASE WHEN sh.hour_start_time >= '00:00:01' AND sh.hour_end_time < (SELECT start_time FROM tbl_shift WHERE company_id = ".$company_id." ORDER BY shift_id ASC LIMIT 1) THEN CONCAT('".$fromdate."' + INTERVAL 1 DAY, ' ', sh.hour_start_time) ELSE CONCAT('".$fromdate."', ' ', sh.hour_start_time) END AS starttime,CASE WHEN sh.hour_end_time >= '00:00:01' AND sh.hour_end_time < (SELECT start_time FROM tbl_shift WHERE company_id = ".$company_id." ORDER BY shift_id ASC LIMIT 1) THEN CONCAT('".$fromdate."' + INTERVAL 1 DAY, ' ', sh.hour_end_time)ELSE CONCAT('".$fromdate."', ' ', sh.hour_end_time) END AS endtime,sh.npa_start_Time,sh.npa_end_time FROM tbl_shift_hours AS sh JOIN tbl_shift AS sf ON sf.shift_id = sh.shift_id WHERE sf.company_id = ".$company_id." AND sh.deleted_at = '0000-00-00 00:00:00' AND sf.deleted_at = '0000-00-00 00:00:00') AS q) AS mt ORDER BY mt.starttime ASC) AS st ON t1.created_at BETWEEN st.starttime AND st.endtime ".$cond." AND t1.id NOT IN(SELECT countbool_id FROM tbl_minda_plan_production_data_6 WHERE machine_id = ".$location_id.") GROUP BY t1.id ORDER BY t1.id ASC ) AS mt");
                    // echo $this->db->last_query();exit;
                    $result = $sql->num_rows() > 0 ? $sql->result() : "";
                    if($result):
                        $this->db->insert_batch("tbl_minda_plan_production_data_6",$result);
                    endif;
                endif;
            endif;
        }
        echo "success.";
    }
    // end

}
?>