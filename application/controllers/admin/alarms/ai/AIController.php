<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class AIController extends CI_Controller {
    public function __construct()
    {
        parent::__construct();
        $this->load->model('AIModel');
        $this->load->model('Sitefunction');
        $this->load->model('ChecksheetModel');
    }

    public function alarmingCheckpointsNotoK() 
    {
        $company_id = $this->input->post("company_id");
        $data['checksheet_list'] = $this->ChecksheetModel->checksheetListDropdown();
        $checksheet_id = $data['checksheet_list'] !='' && isset($data['checksheet_list'][0])? $data['checksheet_list'][0]->checksheet_id : 0;

        $toDate = date("m/d/Y");
        $fromDate = date('m/01/Y', strtotime($toDate));

        $arrag_arg = array("checksheet_id"=>$checksheet_id,"fromDate"=>$fromDate,"toDate"=>$toDate);

        $data['alarming_checkpoints'] = json_encode($this->AIModel->alarmingCheckpointsNotoKHighest($arrag_arg));

        $arrag_arg["data_all"] = "yes";
        $data['alarming_checkpoints_all'] = $this->AIModel->alarmingCheckpointsNotoKHighest($arrag_arg);

        $this->load->view("ai_chart/ai_chart",$data);
    }

    public function alarmingCheckpointsNotoKFilter()
    {
        $checksheet_id = $this->input->get("checksheet_id");
        $fromDate = $this->input->get("fromDate");
        $toDate = $this->input->get("toDate");
        
        if($fromDate !='' && $toDate !='' && $checksheet_id !='')
        {
            $fromDate = date("Y-m-d",strtotime($fromDate));
            $toDate = date("Y-m-d",strtotime($toDate));
            $arrag_arg = array("checksheet_id"=>$checksheet_id,"fromDate"=>$fromDate,"toDate"=>$toDate);
            $data_chart = json_encode($this->AIModel->alarmingCheckpointsNotoKHighest($arrag_arg));
            print_r($data_chart);
        }

    }

    public function alarmingCheckpointsNotoKFilterTable()
    {
        $checksheet_id = $this->input->get("checksheet_id");
        $fromDate = $this->input->get("fromDate");
        $toDate = $this->input->get("toDate");
        
        if($fromDate !='' && $toDate !='' && $checksheet_id !='')
        {
            $fromDate = date("Y-m-d",strtotime($fromDate));
            $toDate = date("Y-m-d",strtotime($toDate));
            $arrag_arg = array("checksheet_id"=>$checksheet_id,"fromDate"=>$fromDate,"toDate"=>$toDate);
            $arrag_arg["data_all"] = "yes";
            $data['alarming_checkpoints_all'] = $this->AIModel->alarmingCheckpointsNotoKHighest($arrag_arg);
            $this->load->view("ai_chart/ai_chart_filter",$data);
        }

    }
}

?>