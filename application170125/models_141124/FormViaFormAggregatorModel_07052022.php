<?php

require APPPATH . '/libraries/expressions_calculation/Math.php';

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
        $filter_array_btn = array(
            array(
                "key"=>"water",
                "value"=>"WATER",
                "background"=>"#6CE6E8"
            ),
            array(
                "key"=>"energy",
                "value"=>"ENERGY",
                "background"=>"#ED7D31"
            ),
            array(
                "key"=>"ghg",
                "value"=>"GHG",
                "background"=>"#595959"
            ),
            array(
                "key"=>"waste",
                "value"=>"WASTE",
                "background"=>"#BF9000"
            ),
            /*array(
                "key"=>"safety",
                "value"=>"SAFETY",
                "background"=>"#00B050"
            ),
            array(
                "key"=>"training",
                "value"=>"TRAINING",
                "background"=>"#3630AE"
            ),*/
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
    
	public function fnAuditAnswers($arg){
		$field_data = $arg['field_data'];
		$year_ex = $arg['year_ex'];
		$site_id = $arg['site_id'];

		$select_q = "answer,fvf_main_audit_id";
        if(!$field_data->esg_answer_formula):
        	$select_q = "SUM(answer) as answer";
		endif;
		$site_filter = "";
        if($site_id){
        	$site_filter = " AND site_id = '".$site_id."'";
        }
        $year_filter = "";
        if($year_ex){
        	$year_filter = " AND ( DATE(proxy_date) >= '".$year_ex[0]."' AND DATE(proxy_date) <= '".$year_ex[1]."' )";
        }
		$q_ans = $this->db->query("SELECT ".$select_q." FROM form_via_form_main_audit_answers WHERE fvf_main_field_id IN (".$field_data->fvf_main_field_id.") AND deleted_at = '0000-00-00 00:00:00' AND fvf_main_audit_id IN (SELECT fvf_main_audit_id FROM form_via_form_main_audits WHERE deleted_at = '0000-00-00 00:00:00' ".$site_filter." ".$year_filter.")");
		$answers = $q_ans->num_rows() > 0 ? $q_ans->result() : array();

		return $answers;
	}

	function calculateFormula($arg){
		$answers = $arg['answers'];
		$field_data = $arg['field_data'];
		$final_ans = array();
		foreach($answers as $ans_value):
			$esg_answer_formula_new = $field_data->esg_answer_formula;
            if($esg_answer_formula_new):
                $pttn='@([()-/+\*])@';
                $formula_split=preg_split( $pttn, preg_replace( '@\s@', '', $esg_answer_formula_new ), -1, PREG_SPLIT_DELIM_CAPTURE );
                foreach($formula_split as $fsplit)	{
                    if(strpos($fsplit, "}") !=false){
                        $fsplit_1 = preg_replace("@([{}])@","",$fsplit);
                        $q_formula = $this->db->query("SELECT answer as answer_formula FROM form_via_form_main_audit_answers WHERE fvf_main_field_id = '".$fsplit_1."' AND fvf_main_audit_id = $ans_value->fvf_main_audit_id");
                        $formula_ans = $q_formula->num_rows() > 0 ? $q_formula->row()->answer_formula : "";
                        $esg_answer_formula_new = str_replace($fsplit,$formula_ans,$esg_answer_formula_new);
                    }
                }
                //library created for string calculation
                if($esg_answer_formula_new):
                    try {
                        $mathCls = new Math();
                        $answer_new = $mathCls->evaluate($esg_answer_formula_new);
                        if(is_nan($answer_new) != true && is_infinite($answer_new) !=true):
                            $final_ans[] =  $answer_new;
                        endif;
                    }catch (Exception $e) {
                        //print error here
                    }catch (Error $e) {
                    	//
                    }
                endif;
            endif;
		endforeach;
		return array_sum($final_ans);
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
			$q_question = $this->db->query("SELECT fvf_main_field_id,esg_answer_formula,fvf_main_form_id,global_tag_id,'".$tag_name."' as global_tag_name,'".$color_name."' as color_name,'".$label_name."' as label_name FROM form_via_form_main_fields WHERE global_tag_id = ".$global_tag_data->global_tag_id."");
			if(!$q_question->num_rows() > 0){
				continue;
			}
			$question_data = $q_question->row();
			$questions[] = $question_data;
		}

		return $questions;
	}

	public function intensityChartData($arg){

		$company_id = $arg['company_id'];
		$site_id = $arg['site_id'];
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

	            $arg_adt = array("field_data"=>$question,"year_ex"=>$year_ex,"site_id"=>$site_id);
            	$answers = $this->fnAuditAnswers($arg_adt);
            	
            	$answer_final = $answers[0]->answer ?? 0;
				if($question->esg_answer_formula):
					$arg_f = array("answers"=>$answers,"field_data"=>$question);
					$answer_final = $this->calculateFormula($arg_f);
				endif;
				$final_ans[] = round($answer_final);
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
		    $intensity_ans[$key] = round($ar_1[$key] ?? 0 / $ar_2[$key]);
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
				"is_stacked"=>$arg['is_stacked'] ?? false
			)
		);
	}
	
	public function waterPieChart($arg){
		
		$company_id = $arg['company_id'];
		$site_id = $arg['site_id'];
		$section_btn = $arg['section_btn'];
		$tag_array = $arg['tag_array'];
		$labels = $arg['labels'];
		$colors = $arg['colors'];

		$arg_tag = array("company_id"=>$company_id,"section_btn"=>$section_btn,"tag_array"=>$tag_array);
		$question_data = $this->getTagQuestionData($arg_tag);

		$count_data = array();
		foreach($question_data as $question):
			$arg_adt = array("field_data"=>$question,"site_id"=>$site_id);
			$answers = $this->fnAuditAnswers($arg_adt);
			$answer_final = $answers[0]->answer ?? 0;
			if($question->esg_answer_formula):
				$arg_f = array("answers"=>$answers,"field_data"=>$question);
				$answer_final = $this->calculateFormula($arg_f);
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
	
}

?>