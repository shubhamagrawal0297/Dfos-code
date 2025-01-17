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
			$q_question = $this->db->query("SELECT fvf_main_field_id,esg_answer_formula,fvf_main_form_id,global_tag_id,'".$tag_name."' as global_tag_name,'".$color_name."' as color_name,'".$label_name."' as label_name,is_hide_question FROM form_via_form_main_fields WHERE global_tag_id = ".$global_tag_data->global_tag_id." AND deleted_at = '0000-00-00 00:00:00'");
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
		$area_id = $arg['area_id'];

        $area_filter = '';
        if($area_id){
            $area_filter = " AND area_id = '".$arg['area_id']."'";
        }else if($user_role > 2){
            $area_filter = " AND ( area_id IN (SELECT area_id FROM user_areas WHERE user_id = '".$user_id."') OR area_id = 0)";
        }else{
        	$area_filter = " AND (area_id IN ( SELECT department_id FROM departments WHERE FIND_IN_SET('".$module_id."',area_modules) ) )";
        }
        
        $year_filter = "";
        if($year_ex){
        	$year_filter = " AND ( DATE(proxy_date) >= '".$year_ex[0]."' AND DATE(proxy_date) <= '".$year_ex[1]."' )";
        }
        
        if($field_data->is_hide_question):

			$fvf_main_form_id = $field_data->fvf_main_form_id;

			$audit_query = $this->db->query("SELECT GROUP_CONCAT(fvf_main_audit_id) as fvf_main_audit_id FROM form_via_form_main_audits WHERE fvf_main_form_id = '".$fvf_main_form_id."' AND deleted_at = '0000-00-00 00:00:00' ".$area_filter." ".$year_filter."");
            $audits = $audit_query->row();
            
            $arg_f['field_data'] = $field_data;
            $arg_f['ans_value'] = $audits;
			$final_ans = $this->calculateFormula($arg_f);
            return $final_ans ? $final_ans : 0;

        endif;

		$select_q = "answer,fvf_main_audit_id";
        if(!$field_data->esg_answer_formula):
        	$select_q = "SUM(answer) as answer";
		endif;
		$q_ans = $this->db->query("SELECT ".$select_q." FROM form_via_form_main_audit_answers WHERE fvf_main_field_id IN (".$field_data->fvf_main_field_id.") AND deleted_at = '0000-00-00 00:00:00' AND fvf_main_audit_id IN (SELECT fvf_main_audit_id FROM form_via_form_main_audits WHERE deleted_at = '0000-00-00 00:00:00' ".$area_filter." ".$year_filter.")");
		$answers = $q_ans->num_rows() > 0 ? $q_ans->result() : array();

		return $answers;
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
		$intensity_ans = array();
		foreach($question_data as $key => $question):
			$final_ans = array();
			foreach($years as $year):
				$year_ex = explode('-',$year);
	            $year_ex[0] = $year_ex[0]."-04-01";
	            $year_ex[1] = $year_ex[1]."-03-31";

	            $arg_adt = array("field_data"=>$question,"year_ex"=>$year_ex,"area_id"=>$area_id);
            	$answers = $this->fnAuditAnswers($arg_adt);
            	
            	$answer_final = $answers[0]->answer ?? 0;

            	if($question->is_hide_question):
            		$answer_final = $answers;
            	elseif($question->esg_answer_formula):
					$arg_f = array("field_data"=>$question);
					$formula_ans = array();
					foreach($answers as $ans_value):
						$arg_f['ans_value'] = $ans_value;
						$formula_ans[] = $this->calculateFormula($arg_f);
					endforeach;
					$answer_final = array_sum($formula_ans) ?? 0;
				endif;
				
				if($arg['intensity_tag'] == $question->global_tag_name){
					$intensity_ans[] = number_format($answer_final,2);
					continue;
				}

				$final_ans[] = round($answer_final);

			endforeach;

			if($arg['intensity_tag'] == $question->global_tag_name){
				continue;
			}

			$count_data[] = (object) array(
          		"name"=>$question->label_name,
          		"data"=> $final_ans,
          		"color"=>$question->color_name,
          		"type" => "column"
	        );

		endforeach;
		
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
				"graph_type"=>'line'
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
			$answer_final = $answers[0]->answer ?? 0;
			if($question->is_hide_question):
        		$answer_final = $answers;
        	elseif($question->esg_answer_formula):
				$arg_f = array("field_data"=>$question);
				$formula_ans = array();
				foreach($answers as $ans_value):
					$arg_f['ans_value'] = $ans_value;
					$formula_ans[] = $this->calculateFormula($arg_f);
				endforeach;
				$answer_final = array_sum($formula_ans);
			endif;
			$count_data[] = round($answer_final);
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
			$intensity_ans = array();
			foreach($question_data as $key => $question):
				$arg_adt = array("field_data"=>$question,"year_ex"=>$year_ex,"area_id"=>$area->area_id);
            	$answers = $this->fnAuditAnswers($arg_adt);
            	$answer_final = $answers[0]->answer ?? 0;
            	if($question->is_hide_question):
            		$answer_final = $answers;
            	elseif($question->esg_answer_formula):
					$arg_f = array("field_data"=>$question);
					$formula_ans = array();
					foreach($answers as $ans_value):
						$arg_f['ans_value'] = $ans_value;
						$formula_ans[] = $this->calculateFormula($arg_f);
					endforeach;
					$answer_final = array_sum($formula_ans) ?? 0;
				endif;
				if(in_array($question->global_tag_name,$arg['intensity_tag'])){
					$intensity_ans = number_format($answer_final,2);
					continue;
				}
			endforeach;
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
}

?>