<?php

require_once (APPPATH . '/libraries/expressions_calculation/Math.php');

Class FormViaFormAggregatorModel extends CI_Model
{	
	//static
	public function intensityChartDataStatic($arg){
		$count_data = [
        	(object) array(
          		"name"=>'Water (KL)',
          		"data"=> [44, 55],
          		"color"=>"#6BE5E8",
          		"type" => "column"
        	),
        	(object) array(
          		"name"=>'Production (MT)',
          		"data"=> [76, 85],
          		"color"=>"#DBB576",
          		"type" => "column"
        	),
        	(object) array(
          		"name"=>'Revenue',
          		"data"=> [12, 60],
          		"color"=>"#4F77B8",
          		"type" => "line"
        	)
        ];

		$labels = ["2020-21","2021-22"];

		return (object)array("count_data"=>$count_data,"labels"=>$labels);
	}

	//static
	public function esgSectionBtns(){
        $filter_array_btn = array(array(
                "key"=>"water",
                "value"=>"WATER",
                "background"=>"#6CE6E8"
            ),array(
                "key"=>"energy",
                "value"=>"ENERGY",
                "background"=>"#ED7D31"
            ),array(
                "key"=>"ghg",
                "value"=>"GHG",
                "background"=>"#595959"
            ),array(
                "key"=>"waste",
                "value"=>"WASTE",
                "background"=>"#BF9000"
            ),array(
                "key"=>"safety",
                "value"=>"SAFETY",
                "background"=>"#00B050"
            ),array(
                "key"=>"training",
                "value"=>"TRAINING",
                "background"=>"#3630AE"
            ),
        );
        return $filter_array_btn;
	}
	
	function monthsAry($year){
        $year_ex = explode("-",$year);
        $months = array();
        
        $less_than = 12;
        if($year_ex[0] == date('Y')){
            $less_than = date('m');
        }
        $year_ex[0] = substr( $year_ex[0], -2);
        for ($m=4; $m<=$less_than; $m++) {
            $key = ($m<10 ? "0".$m : $m)."-".$year_ex[0]; 
            $months[$key] = date('M', mktime(0,0,0,$m, 01, date('Y')))."-".$year_ex[0];
        }
        
        $less_than2 = 3;
        if($year_ex[1] > date('Y')){
            $less_than2 = 0;
        }
        $year_ex[1] = substr( $year_ex[1], -2);
        for ($m=1; $m<=$less_than2; $m++) {
            $key = "0".$m."-".$year_ex[1];
            $months[$key] = date('M', mktime(0,0,0,$m, 01, date('Y')))."-".$year_ex[1];
        }
        return $months;
    }
	function yearAry(){
        $year_new = array();
        for($i = date("Y")-4; $i <=date("Y"); $i++){
            $plusyear = $i+1;
            $year_new[$i."-".$plusyear] = $i."-".$plusyear;
        }
        return $year_new;
    }
    
    public function getTagQuestionData($arg){
    	
		$section_btn = $arg['section_btn'];
		$company_id = $arg['company_id'];
		$tag_array = $arg['tag_array'];
		$colors = $arg['colors'] ?? array();
		$labels = $arg['labels'] ?? array();

		if(!$tag_array){
			return;
		}

		$questions = array();

		foreach($tag_array as $key => $tag_name){
			$color_name = $colors[$key] ?? "";
			$label_name = $labels[$key] ?? "";
			$q_tag = $this->db->query("SELECT global_tag_id,global_tag_name FROM global_tags WHERE global_tag_name = '".$tag_name."' AND deleted_at = '0000-00-00 00:00:00' AND company_id = '".$company_id."'");
			if(!$q_tag->num_rows() > 0){
				continue;
			}
			$global_tag_data = $q_tag->row();
			$q_question = $this->db->query("SELECT fvf_main_field_id,fvf_main_field_id as question_id,esg_answer_formula,fvf_main_form_id,global_tag_id,'".$tag_name."' as global_tag_name,'".$color_name."' as color_name,'".$label_name."' as label_name,is_hide_question,fvf_section_id FROM form_via_form_main_fields WHERE global_tag_id = ".$global_tag_data->global_tag_id." AND deleted_at = '0000-00-00 00:00:00'");
			if(!$q_question->num_rows() > 0){
				continue;
			}
			$question_data = $q_question->row();
			$questions[] = $question_data;
		}

		return $questions;
	}
	
	public function fnAuditAnswers($arg){

		$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
		$user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
		$module_id = $this->session->userdata("is_user_logged_in")['module_id'];

		$field_data = $arg['field_data'];
		$year_ex = $arg['year_ex'];
		$month_ex = $arg['month_ex'];
		$area_id = $arg['area_id'];

		$area_filter = '';
        if($arg['area_id']){
            $area_filter = " AND area_id = '".$arg['area_id']."'";
        }else if($arg['user_role'] > 2){
            $area_filter = " AND ( area_id IN (SELECT area_id FROM user_areas WHERE user_id = '".$arg['user_id']."'))";
        }else{
            $area_filter = " AND (area_id IN ( SELECT department_id FROM departments WHERE FIND_IN_SET('".$module_id."',area_modules) ) )";
        }
        
        $year_filter = "";
        if($year_ex){
            $year_filter = " AND ( DATE(proxy_date) >= '".$year_ex[0]."' AND DATE(proxy_date) <= '".$year_ex[1]."' )";
        }
        if($month_ex){
        	$year_filter = " AND (DATE_FORMAT(proxy_date, '%m-%y') = '".$month_ex."')";
        }
        
        $audit_check = " AND fvf_main_audit_id IN (SELECT fvf_main_audit_id FROM form_via_form_main_audits WHERE 1=1 ".$year_filter." ".$area_filter." AND deleted_at = '0000-00-00 00:00:00' AND is_hide_inserted = 1)";

        $ans_res = $this->db->query("SELECT fvf_main_ans_id,SUM(answer) as answer,fvf_main_field_id,fvf_main_audit_id FROM form_via_form_main_audit_answers WHERE fvf_main_field_id = '".$field_data->fvf_main_field_id."' ".$audit_check." AND deleted_at = '0000-00-00 00:00:00' ORDER BY created_at DESC");
        $ans_data = $ans_res->row();

		return $ans_data ? $ans_data->answer : 0;
	}

	function calculateFormula($arg){

		$ans_value = $arg['ans_value'];
		$field_data = $arg['field_data'];
		$final_ans = 0;
		$esg_answer_formula_new = $field_data->esg_answer_formula;

		$ans_value->fvf_main_audit_id = $ans_value->fvf_main_audit_id ? explode(',',$ans_value->fvf_main_audit_id) : [];
        $ans_value->fvf_main_audit_id = implode ( "', '", $ans_value->fvf_main_audit_id );

        if($esg_answer_formula_new):
            $pttn='@([()-/+\*])@';
            $formula_split=preg_split( $pttn, preg_replace( '@\s@', '', $esg_answer_formula_new ), -1, PREG_SPLIT_DELIM_CAPTURE );
            foreach($formula_split as $fsplit)	{
                if(strpos($fsplit, "}") !=false){
                    
                    $fsplit_1 = preg_replace("@([{}])@","",$fsplit);
                    
                    $formula_question = $this->Sitefunction->fetchData("form_via_form_main_fields",array("fvf_main_field_id"=>$fsplit_1,"deleted_at"=>"0000-00-00 00:00:00"),"esg_answer_formula,fvf_main_field_id,is_hide_question")[0] ?? "";                  
                    $q_formula = $this->db->query("SELECT SUM(answer) as answer_formula,fvf_main_field_id FROM form_via_form_main_audit_answers WHERE fvf_main_field_id = '".$fsplit_1."' AND fvf_main_audit_id IN ('".$ans_value->fvf_main_audit_id."') AND deleted_at = '0000-00-00 00:00:00'");
                    $formula_ans = $q_formula->num_rows() > 0 ? $q_formula->row()->answer_formula : "";

                    if($formula_question && $formula_question->is_hide_question && $formula_question->esg_answer_formula){
                    	$arg_formula = array("field_data"=>$formula_question,"ans_value"=>$ans_value);
                    	$formula_ans = $this->calculateFormula($arg_formula);
                    }

                    $esg_answer_formula_new = str_replace($fsplit,$formula_ans,$esg_answer_formula_new);
                }
            }

            if($esg_answer_formula_new):
                try {
                    $mathCls = new Math();
                    $answer_new = $mathCls->evaluate($esg_answer_formula_new);
                    if(is_nan($answer_new) != true && is_infinite($answer_new) !=true):
                        $final_ans =  $answer_new;
                    endif;
                }catch (Exception $e) {
                }catch (Error $e) {
                }
            endif;
        endif;

        return $final_ans;
	}
	
	public function intensityChartData($arg){

		$company_id = $arg['company_id'];
		$area_id = $arg['area_id'];
		$section_btn = $arg['section_btn'];
		$tag_array = $arg['tag_array'];
		$labels = $arg['labels'];
		$colors = $arg['colors'];
		$years = $this->yearAry();
		
		$arg_tag = array("company_id"=>$company_id,"section_btn"=>$section_btn,"tag_array"=>$tag_array,"colors"=>$colors,"labels"=>$labels);
		$question_data = $this->getTagQuestionData($arg_tag);
		$count_data = array();
		foreach($question_data as $key => $question):
			$final_ans = array();
			foreach($years as $year):
				$year_ex = explode('-',$year);
	            $year_ex[0] = $year_ex[0]."-04-01";
	            $year_ex[1] = $year_ex[1]."-03-31";
	            $arg_adt = array("field_data"=>$question,"year_ex"=>$year_ex,"area_id"=>$area_id);
            	$answers = $this->fnAuditAnswers($arg_adt);
            	$answer_final = $answers ?? 0;
				$final_ans[] = round($answer_final, 2);
			endforeach;

			$count_data[] = (object) array(
          		"name"=>$question->label_name,
          		"data"=> $final_ans,
          		"color"=>$question->color_name,
          		"type" => "column"
	        );

		endforeach;

		$intensity_ans = array();
		$ar_1 = $count_data[0]->data ?? [];
		$ar_2 = $count_data[1]->data ?? [];
		foreach (array_keys($ar_1 + $ar_2) as $key) {
			$ar_1[$key] = $ar_1[$key] ?? 0;
			$ar_2[$key] = $ar_2[$key] ?? 0;
		    if($ar_1[$key] && $ar_2[$key]){
			    $ans_int = ($ar_1[$key] / $ar_2[$key]);
			    if(!is_nan($ans_int)) {
			    	$ans_int = is_float($ans_int) ? round($ans_int, 2) : $ans_int;
			    }
			}
		    $intensity_ans[] = $ans_int ?? 0;
		}
		
		if($arg['is_intensity']){
			$count_data[] = (object) array(
          		"name"=>$arg['is_intensity'],
          		"data"=> $intensity_ans,
          		"color"=>'#4F77B8',
          		"type" => "line"
	        );
		}

		$labels = explode(',',implode(',',$years));

		return json_encode(
			array(
				"count_data"=>$count_data,
				"labels"=>$labels,
				"title"=>$arg['title'],
				"is_stacked"=>$arg['is_stacked'] ?? false,
				"is_multi_yaxis"=>$arg['is_multi_yaxis'] ?? false,
				//"graph_type"=>$arg['graph_type'] ?? 'line'
				"graph_type"=>'line',
				"fvf_section_id"=>$question_data[0]->fvf_section_id ?? 0
			)
		);
	}
	
	public function waterPieChart($arg){
		
		$company_id = $arg['company_id'];
		$area_id = $arg['area_id'];
		$section_btn = $arg['section_btn'];
		$tag_array = $arg['tag_array'];
		$labels = $arg['labels'];
		$colors = $arg['colors'];

		$arg_tag = array("company_id"=>$company_id,"section_btn"=>$section_btn,"tag_array"=>$tag_array);
		$question_data = $this->getTagQuestionData($arg_tag);

		$count_data = array();
		foreach($question_data as $question):
			$arg_adt = array("field_data"=>$question,"area_id"=>$area_id);
			$answers = $this->fnAuditAnswers($arg_adt);
			$answer_final = $answers ?? 0;
			$count_data[] = round($answer_final, 2);
		endforeach;

		return json_encode(
			array(
				"count_data"=>$count_data,
				"labels"=>$labels,
				"title"=>$arg['title'],
				"colors"=>$colors
			)
		);
	}

	public function fetchFormAreas($arg)
	{
        $module_id = $arg['module_id'];
        $user_id = $arg['user_id'];
        $user_role = $arg['user_role'];
        $company_id = $arg['company_id'];

        $this->db->select("department_id as area_id,department_name as area_name");
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->where("status",0);
        $this->db->where("FIND_IN_SET('".$module_id."',area_modules) !=", 0);
        if($user_role > 2){
            $this->db->where("department_id IN (SELECT area_id FROM user_areas WHERE user_id = '".$user_id."')");
        }
        $res = $this->db->get("departments");
        if(!$res->num_rows() > 0) {
            return array();
        }
        return $res->result();
	}
	
	public function areaIntensityChartData($arg)
	{
		$company_id = $arg['company_id'];
		$section_btn = $arg['section_btn'];
		$tag_array = $arg['tag_array'];
		$arg_labels = $arg['labels'];
		$areas = $arg['areas'];
		$year_ex = explode('-',$arg['year_filter']);
        $year_ex[0] = $year_ex[0]."-04-01";
        $year_ex[1] = $year_ex[1]."-03-31";

		$arg_tag = array("company_id"=>$company_id,"section_btn"=>$section_btn,"tag_array"=>$tag_array);
		$question_data = $this->getTagQuestionData($arg_tag);

		$labels = array();
		$data = array();
		foreach($areas as $area):
			$final_ans = array();
			foreach($question_data as $key => $question):
				$arg_adt = array("field_data"=>$question,"year_ex"=>$year_ex,"area_id"=>$area->area_id);
            	$answers = $this->fnAuditAnswers($arg_adt);
            	$final_ans[] = $answers ?? 0;
			endforeach;

			$ar_1 = $final_ans[0] ?? 0;
			$ar_2 = $final_ans[1] ?? 0;
			$intensity_ans = 0;
			if($ar_1 && $ar_2){
				$ans_int = ($ar_1 / $ar_2);
			    if(!is_nan($ans_int)) {
			    	$ans_int = is_float($ans_int) ? round($ans_int, 2) : $ans_int;
			    }
		    	$intensity_ans = $ans_int;
			}

			$labels[] = $area->area_name;
			$data[] = $intensity_ans;
			
		endforeach;

		$count_data[] = (object) array(
      		"name"=>$arg_labels[0],
      		"data"=> $data,
      		"color"=>$arg['colors'][0],
      		"type" => "bar"
        );

        if($section_btn == 'ghg'){
        	$count_data[0]->labels = $labels;
        	return $count_data[0];
        }

		return json_encode(array(
			"labels"=>$labels,
			"count_data"=>$count_data,
			"title"=>$arg_labels[0],
			"is_multi_yaxis"=>$arg['is_multi_yaxis'] ?? false,
			//"graph_type"=>$arg['graph_type'] ?? 'line'
			"graph_type"=>'line'
		));
	}

	public function parameterChartData($arg)
	{
        $parameter_ids = $arg['parameter_ids'];
        $months = $this->monthsAry($arg['year']);

        $labels = array();
        foreach($months as $keym => $month){
	        $labels[] = $month;
        }

        $count_data = array();
		foreach($parameter_ids as $key => $parameter):
			$question = $this->Sitefunction->fetchData("form_via_form_main_fields",array("fvf_main_field_id"=>$parameter,"deleted_at"=>"0000:00:00 00:00:00"),"fvf_main_field_id,fvf_main_field_name")[0] ?? "";
			if(!$question){
				continue;
			}
			$final_ans = array();
			$arg['field_data'] = $question;
			foreach($months as $keym => $month):
				$arg['month_ex'] = $keym;
		        $answers = $this->fnAuditAnswers($arg);
            	$answer_final = $answers ?? 0;
				$final_ans[] = round($answer_final, 2);
			endforeach;
			$count_data[] = (object) array(
          		"name"=>$question->fvf_main_field_name,
          		"data"=> $final_ans,
          		//"color"=>"",
          		"type" => "column"
	        );
		endforeach;

		return json_encode(array(
			"labels"=>$labels,
			"count_data"=>$count_data,
			"title"=>"Parameters",
			"is_multi_yaxis"=>false,
			"graph_type"=>'line'
		));
	}
}

?>