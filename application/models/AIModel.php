<?php
Class AIModel extends CI_Model
{
    public function alarmingCheckpointsNotoKHighest($arrag_arg)
    {
        //SELECT count(audit_id) as total_question,SUM(CASE WHEN ans_option_note = 'NotOk' THEN 1 ELSE 0 END) as notok_question,question_name FROM `checksheet_audits` WHERE checksheet_id = 15 AND MONTH(created_at) = 09 GROUP BY question_id

        $this->db->select('count(audit_id) as total_question,SUM(CASE WHEN ans_option_note = "NotOk" THEN 1 ELSE 0 END) as notok_question,question_name');
        $this->db->where("checksheet_id",$arrag_arg['checksheet_id']);

        //$this->db->where("MONTH(created_at)",$arrag_arg['month']);
        
        if(isset($arrag_arg['fromDate']) && $arrag_arg['fromDate'] !='' && isset($arrag_arg['toDate']) && $arrag_arg['toDate'] !=''){
            $this->db->where("DATE(created_at) BETWEEN '".$arrag_arg['fromDate']."' AND '".$arrag_arg['toDate']."'");
        }
        $this->db->group_by("question_id");
        $this->db->having("notok_question > ",0);
        $res = $this->db->get("checksheet_audits");
        
        if ($res->num_rows() > 0)
        {
            $percentage_value = 10;
            
            $result = $res->result();

            $data = array();

            foreach ($result as $key => $value) {
                
                $total_question = $value->total_question;
                $value->percentage = round(($value->notok_question * 100) / $total_question);
                
                if(isset($arrag_arg['data_all']) && $arrag_arg['data_all'] == "yes"){
                    $data[] = $value;
                }else{
                    if($value->percentage > $percentage_value){
                        $data[] = $value;
                    }
                }
            }

            $data_return_sort = array();
            foreach ($data as $key => $row)
            {
                $data_return_sort[$key] = $row->percentage;
            }
            array_multisort($data_return_sort, SORT_DESC, $data);

            //echo "<pre>";print_r($data);die();

            return $data;
        }
        else
        {
            return array();
        }
    }

}

?>