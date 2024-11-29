<?php

require_once (APPPATH . '/libraries/expressions_calculation/Math.php');

Class FormViaFormAggregatorModel extends CI_Model
{	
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
    function yearAryNew(){
        $year_new = array();
        for($i = date("Y")-4; $i <=date("Y"); $i++){
            $plusyear = $i+1;
            $year_new[] = $i;
        }
        return $year_new;
    }
	function yearAry(){
        $year_new = array();
        for($i = date("Y")-4; $i <=date("Y"); $i++){
            $plusyear = $i+1;
            $year_new[$i."-".$plusyear] = $i."-".$plusyear;
        }
        return $year_new;
    }
    function isTrueFloat($val){
        $pattern = '/^[+-]?(\d*\.\d+([eE]?[+-]?\d+)?|\d+[eE][+-]?\d+)$/';
        return (!is_bool($val) && (is_float($val) || preg_match($pattern, trim($val))));
    }
    
    public function getTagQuestionData($arg){
    	
		$section_btn = $arg['section_btn'];
		$company_id = $arg['company_id'];
		$tag_array = $arg['tag_array'];
		$colors = $arg['colors'] ?? array();
		$labels = $arg['labels'] ?? array();
        $module_id = $arg['module_id'] ?? 0;
        $fvf_main_form_id = $arg['fvf_main_form_id'] ?? 0;

		if(!$tag_array){
			return;
		}

		$questions = array();
        $wh = "";
        if($fvf_main_form_id > 0){
            $wh = " AND fvf_main_form_id = ".$fvf_main_form_id;
        }

		foreach($tag_array as $key => $tag_name){
			$color_name = $colors[$key] ?? "";
			$label_name = $labels[$key] ?? "";
			$q_tag = $this->db->query("SELECT global_tag_id,global_tag_name FROM global_tags WHERE global_tag_name = '".$tag_name."' AND deleted_at = '0000-00-00 00:00:00' AND company_id = '".$company_id."'");
			if(!$q_tag->num_rows() > 0){
				continue;
			}
			$global_tag_data = $q_tag->row();
			$q_question = $this->db->query("SELECT fvf_main_field_id,fvf_main_field_id as question_id,esg_answer_formula,fvf_main_form_id,global_tag_id,'".$tag_name."' as global_tag_name,'".$color_name."' as color_name,'".$label_name."' as label_name,is_hide_question,fvf_section_id FROM form_via_form_main_fields WHERE global_tag_id = ".$global_tag_data->global_tag_id." AND deleted_at = '0000-00-00 00:00:00' ".$wh);
            // echo $this->db->last_query();echo "<br>";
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
            if(is_array($arg['area_id'])){
                $area_id = join("','",$arg['area_id']);   
                $area_filter = " AND area_id IN ('".$area_id."')";
            }else{
                $area_filter = " AND area_id = '".$arg['area_id']."'";
            }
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
	
	public function fnAuditAnswersYearly($arg){

		$mkey = $arg['year'];
        $question = $arg['question'];
        $area_id = $arg['area_id'];
        $module_id = $arg['module_id'];
		$user_role = $arg['user_role'];
		$user_id = $arg['user_id'];
        // $temp = $arg['temp'];

        $area_filter = '';
        if($area_id){
            $area_filter = " AND area_id = '".$area_id."'";
        }else if($user_role > 2){
            $area_filter = " AND ( area_id IN (SELECT area_id FROM user_areas WHERE user_id = '".$user_id."'))";
        }else{
            $area_filter = " AND (area_id IN ( SELECT department_id FROM departments WHERE FIND_IN_SET('".$module_id."',area_modules) ) )";
        }

        $year_filter = "";
        if($mkey){
        	$year_filter = " AND fy_year = '".$mkey."'";
        }
        
        $ans_res = $this->db->query("SELECT SUM(answer_year) as answer FROM form_via_form_report_esg_yearly WHERE question_id = '".$question->question_id."' ".$year_filter." ".$area_filter." ");
        $ans_data = $ans_res->row();

        if($question->question_id == 49940){
            // echo $this->db->last_query();
        }
        

        if(!$ans_data){
            return (object) array("answer"=>"-","question_id"=>$question->question_id.$mkey);
        }

        //Calculate manually if hide question
        if($question->is_hide_question && $question->esg_answer_formula){
            $answer_cal = $this->calculateHideFormula($arg);
            $ans_data->answer = $answer_cal;
        }
        //End
        
        if($ans_data->answer || $ans_data->answer == 0){
            if($this->isTrueFloat($ans_data->answer)) {
                $ans_data->answer = number_format($ans_data->answer,3,'.', '');
            }else{
                $ans_data->answer = round($ans_data->answer,3);
            }
        }else{
            $ans_data->answer = "-";
        }
        // if($temp){
        //     echo "<pre>";print_r($ans_data);exit();
        // }

        return (object) array("answer"=>$ans_data->answer,"question_id"=>$question->question_id);
	}

	function calculateHideFormula($arg){
		$question = $arg['question'];
		$mkey = $arg['year'];
		$area_id = $arg['area_id'];
		$module_id = $arg['module_id'];
		$user_role = $arg['user_role'];
		$user_id = $arg['user_id'];

		$area_filter = '';
        if($area_id){
            $area_filter = " AND area_id = '".$area_id."'";
        }else if($user_role > 2){
            $area_filter = " AND ( area_id IN (SELECT area_id FROM user_areas WHERE user_id = '".$user_id."'))";
        }else{
            $area_filter = " AND (area_id IN ( SELECT department_id FROM departments WHERE FIND_IN_SET('".$module_id."',area_modules) ) )";
        }

        $year_filter = "";
        if($mkey){
        	$year_filter = " AND fy_year = '".$mkey."'";
        }

		$esg_answer_formula_new = $question->esg_answer_formula;
        $pttn='@([()-/+\*])@';
        $formula_split=preg_split( $pttn, preg_replace( '@\s@', '', $esg_answer_formula_new ), -1, PREG_SPLIT_DELIM_CAPTURE );
        foreach($formula_split as $fsplit){
            if(strpos($fsplit, "}") !=false){
                $fsplit_1 = preg_replace("@([{}])@","",$fsplit);
                $formula_question = $this->Sitefunction->fetchData("form_via_form_main_fields",array("fvf_main_field_id"=>$fsplit_1,"deleted_at"=>"0000-00-00 00:00:00"),"esg_answer_formula,fvf_main_field_id,is_hide_question")[0] ?? "";
                if($formula_question->is_hide_question){
                	$arg_new = $arg;
                	$arg_new['question'] = $formula_question;
                	$arg_new['is_inside_hide'] = 1; 
                	$answer_hide = $this->calculateHideFormula($arg_new);
                }else{
                	$ans_hide = $this->db->query("SELECT SUM(answer_year) as answer FROM form_via_form_report_esg_yearly WHERE question_id = '".$fsplit_1."' ".$year_filter." ".$area_filter."");
                	$answer_hide = $ans_hide->num_rows() > 0 ? $ans_hide->row()->answer : "";

                	$avg_fields = array(49986);
					if($arg['area_id'] && in_array($fsplit_1,$avg_fields) && $answer_hide):
					    $arg_c = array("area_id"=>$arg['area_id'],"year"=>$mkey,"question_id"=>$fsplit_1);
					    $avg_count = $this->FormViaFormEsgMonitoringReportModel->yearlyAuditCount($arg_c);
					    $answer_hide = round( ( $answer_hide / $avg_count ),2);
					endif;
					if(!$arg['area_id'] && $arg['form_areas'] && in_array($fsplit_1,$avg_fields) && $answer_hide):
						$final_emp_answer = array();
                        foreach($arg['form_areas'] as $area){
                            $area_ans_res = $this->db->query("SELECT SUM(answer_year) as answer FROM form_via_form_report_esg_yearly WHERE question_id = '".$fsplit_1."' ".$year_filter." AND area_id = ".$area->area_id."");
                            $area_ans_data = $area_ans_res->row();
                            $arg_c = array("area_id"=>$area->area_id,"year"=>$mkey,"question_id"=>$fsplit_1);
                            $area_avg_count = $this->FormViaFormEsgMonitoringReportModel->yearlyAuditCount($arg_c);
                            $avg_emp_answer = round( ( $area_ans_data->answer / $area_avg_count ),2);
                            $final_emp_answer[] = !is_nan($avg_emp_answer) ? $avg_emp_answer : 0;
                        }
                        $answer_hide = array_sum($final_emp_answer);
					endif;
                }
                $fsplit_new = $answer_hide ?? 0;
                $esg_answer_formula_new = str_replace($fsplit,$fsplit_new,$esg_answer_formula_new);
            }
        }
        //library created for string calculation
        if($esg_answer_formula_new):
            try {
                $mathCls = new Math();
                $answer_new = $mathCls->evaluate($esg_answer_formula_new);
                if(is_nan($answer_new) != true && is_infinite($answer_new) !=true){
                    $answer =  $answer_new;
                }
            }catch (Exception $e) {
                //print error here
                $answer = "";
            }catch (Error $e) {
                $answer = "";
            }
        endif;

        return $answer;
	}
	
	public function fnAuditAnswersQuartely($arg){

		$quartly = $arg['quartly'];
		$month = $arg['month'];
        $question = $arg['question'];
        $area_id = $arg['area_id'];
        $module_id = $arg['module_id'];
		$user_role = $arg['user_role'];
		$user_id = $arg['user_id'];
		$filter_year = $arg['filter_year'];
		$arg['year'] = $arg['filter_year'];

        $area_filter = '';
        if($area_id){
            $area_filter = " AND area_id = '".$area_id."'";
        }else if($user_role > 2){
            $area_filter = " AND ( area_id IN (SELECT area_id FROM user_areas WHERE user_id = '".$user_id."'))";
        }else{
            $area_filter = " AND (area_id IN ( SELECT department_id FROM departments WHERE FIND_IN_SET('".$module_id."',area_modules) ) )";
        }

        $year_filter = "";
        if($quartly){
        	$year_filter .= " AND Fiscal_quarter = '".$quartly."'";
        }

        if($filter_year){
        	$year_filter .= " AND Fiscal_year = '".$filter_year."'";
        }  
        if($month){
        	$year_filter .= "AND SUBSTRING(Month_Year, 1, 3) = '".$month."'";
        }
        
        $ans_res = $this->db->query("SELECT SUM(answer) as answer FROM form_via_form_esg_report WHERE fvf_main_field_id = '".$question->question_id."' ".$year_filter." ".$area_filter." ");
        $ans_data = $ans_res->row();

        if($question->question_id == 49940){
            // echo $this->db->last_query();
        }

        if(!$ans_data){
            return (object) array("answer"=>"-","question_id"=>$question->question_id.$quartly);
        }

        //Calculate manually if hide question
        // if($question->is_hide_question && $question->esg_answer_formula){
        //     $answer_cal = $this->calculateHideFormulaQuartely($arg);
        //     $ans_data->answer = $answer_cal;
        // }
        //End
        
        if($ans_data->answer || $ans_data->answer == 0){
            if($this->isTrueFloat($ans_data->answer)) {
                $ans_data->answer = number_format($ans_data->answer,2,'.', '');
            }else{
                $ans_data->answer = round($ans_data->answer,3);
            }
        }else{
            $ans_data->answer = "-";
        }
        return (object) array("answer"=>$ans_data->answer,"question_id"=>$question->question_id);
	}
    function calculateHideFormulaQuartely($arg){
        $quartly = $arg['quartly'];
        $month = $arg['month'];
        $question = $arg['question'];
        $mkey = $arg['year'];
        $area_id = $arg['area_id'];
        $module_id = $arg['module_id'];
        $user_role = $arg['user_role'];
        $user_id = $arg['user_id'];
        $filter_year = $arg['filter_year'];

        $area_filter = '';
        if($area_id){
            $area_filter = " AND area_id = '".$area_id."'";
        }else if($user_role > 2){
            $area_filter = " AND ( area_id IN (SELECT area_id FROM user_areas WHERE user_id = '".$user_id."'))";
        }else{
            $area_filter = " AND (area_id IN ( SELECT department_id FROM departments WHERE FIND_IN_SET('".$module_id."',area_modules) ) )";
        }

        $year_filter = "";
        if($quartly){
            $year_filter .= " AND Fiscal_quarter = '".$quartly."'";
        }

        if($filter_year){
            $year_filter .= " AND Fiscal_year = '".$filter_year."'";
        }  
        if($month){
            $year_filter .= "AND SUBSTRING(Month_Year, 1, 3) = '".$month."'";
        }

        // $year_filter = "";
        // if($mkey){
        //     $year_filter = " AND fy_year = '".$mkey."'";
        // }

        $esg_answer_formula_new = $question->esg_answer_formula;
        $pttn='@([()-/+\*])@';
        $formula_split=preg_split( $pttn, preg_replace( '@\s@', '', $esg_answer_formula_new ), -1, PREG_SPLIT_DELIM_CAPTURE );
        foreach($formula_split as $fsplit){
            if(strpos($fsplit, "}") !=false){
                $fsplit_1 = preg_replace("@([{}])@","",$fsplit);
                $formula_question = $this->Sitefunction->fetchData("form_via_form_main_fields",array("fvf_main_field_id"=>$fsplit_1,"deleted_at"=>"0000-00-00 00:00:00"),"esg_answer_formula,fvf_main_field_id,is_hide_question")[0] ?? "";
                if($formula_question->is_hide_question){
                    $arg_new = $arg;
                    $arg_new['question'] = $formula_question;
                    $arg_new['is_inside_hide'] = 1; 
                    $answer_hide = $this->calculateHideFormulaQuartely($arg_new);
                }else{
                    $ans_hide = $this->db->query("SELECT SUM(answer) as answer FROM form_via_form_esg_report WHERE fvf_main_field_id = '".$fsplit_1."' ".$year_filter." ".$area_filter."");
                    $answer_hide = $ans_hide->num_rows() > 0 ? $ans_hide->row()->answer : "";

                    $avg_fields = array(49986);
                    if($arg['area_id'] && in_array($fsplit_1,$avg_fields) && $answer_hide):
                        $arg_c = array("area_id"=>$arg['area_id'],"year"=>$mkey,"question_id"=>$fsplit_1);
                        $avg_count = $this->FormViaFormEsgMonitoringReportModel->yearlyAuditCount($arg_c);
                        $answer_hide = round( ( $answer_hide / $avg_count ),2);
                    endif;
                    if(!$arg['area_id'] && $arg['form_areas'] && in_array($fsplit_1,$avg_fields) && $answer_hide):
                        $final_emp_answer = array();
                        foreach($arg['form_areas'] as $area){
                            $area_ans_res = $this->db->query("SELECT SUM(answer) as answer FROM form_via_form_esg_report WHERE fvf_main_field_id = '".$fsplit_1."' ".$year_filter." AND area_id = ".$area->area_id."");
                            $area_ans_data = $area_ans_res->row();
                            $arg_c = array("area_id"=>$area->area_id,"year"=>$mkey,"question_id"=>$fsplit_1);
                            $area_avg_count = $this->FormViaFormEsgMonitoringReportModel->yearlyAuditCount($arg_c);
                            $avg_emp_answer = round( ( $area_ans_data->answer / $area_avg_count ),2);
                            $final_emp_answer[] = !is_nan($avg_emp_answer) ? $avg_emp_answer : 0;
                        }
                        $answer_hide = array_sum($final_emp_answer);
                    endif;
                }
                $fsplit_new = $answer_hide ?? 0;
                $esg_answer_formula_new = str_replace($fsplit,$fsplit_new,$esg_answer_formula_new);
            }
        }
        //library created for string calculation
        if($esg_answer_formula_new):
            try {
                $mathCls = new Math();
                $answer_new = $mathCls->evaluate($esg_answer_formula_new);
                if(is_nan($answer_new) != true && is_infinite($answer_new) !=true){
                    $answer =  $answer_new;
                }
            }catch (Exception $e) {
                //print error here
                $answer = "";
            }catch (Error $e) {
                $answer = "";
            }
        endif;

        return $answer;
    }
	public function intensityChartData($arg){

        // echo "<pre>";print_r($arg);exit();

		$company_id = $arg['company_id'];
        $fvf_main_form_id = $arg['fvf_main_form_id'] ?? 0;
        // $temp = $arg['temp'];
		$area_id = $arg['area_id'] ?? 0;
		$section_btn = $arg['section_btn'];
		$tag_array = $arg['tag_array'];
		$labels = $arg['labels'];
		$colors = $arg['colors'];
		$filter_btn = $arg['filter_btn'];
		$filter_year = $arg['filter_year'] ?? '';
        $quaterly_filter = $arg['quaterly_filter'] ?? '';
        $monthly_filter = $arg['monthly_filter'];
		$labels_list = ['Q1','Q2','Q3','Q4'];
		$labels_month = ['Apr','May','Jun','Jul', 'Aug','Sep','Oct','Nov','Dec','Jan','Feb','Mar'];
		$years = $this->yearAry();
		$form_areas = $arg['form_areas'];

        // echo $quaterly_filter;exit();

		$arg_tag = array("company_id"=>$company_id,"section_btn"=>$section_btn,"tag_array"=>$tag_array,"colors"=>$colors,"labels"=>$labels,"fvf_main_form_id"=>$fvf_main_form_id);
		$question_data = $this->getTagQuestionData($arg_tag);

		// echo "<pre>";print_r($question_data);exit();
		$count_data = array();
		foreach($question_data as $key => $question):
			$final_ans = array();
			if($filter_btn == "quaterly"){
                if($quaterly_filter){
                    foreach($years as $mkey => $year):
                        $arg_adt = array("filter_year"=>$year,"question"=>$question,"quartly"=>$quaterly_filter,"area_id"=>$area_id,"user_id"=>$arg['user_id'],"user_role"=>$arg['user_role'],"module_id"=>$arg['module_id'],"form_areas"=>$form_areas,"arg_test"=>1);
                        $answers = $this->fnAuditAnswersQuartely($arg_adt);
                        $answer_final = $answers->answer ?? 0;
                        $final_ans[] = round($answer_final, 3);
                    endforeach;
                }else{
                    foreach($labels_list as $mkey => $quartly):
                        $arg_adt = array("filter_year"=>$filter_year,"question"=>$question,"quartly"=>$quartly,"area_id"=>$area_id,"user_id"=>$arg['user_id'],"user_role"=>$arg['user_role'],"module_id"=>$arg['module_id'],"form_areas"=>$form_areas,"arg_test"=>1);
                        $answers = $this->fnAuditAnswersQuartely($arg_adt);
                        $answer_final = $answers->answer ?? 0;
                        $final_ans[] = round($answer_final, 3);
                    endforeach;
                }
			}else if($filter_btn == "monthly"){
                if($monthly_filter){
                    foreach($years as $mkey => $year):
                        $arg_adt = array("filter_year"=>$year,"question"=>$question,"month"=>$monthly_filter,"area_id"=>$area_id,"user_id"=>$arg['user_id'],"user_role"=>$arg['user_role'],"module_id"=>$arg['module_id'],"form_areas"=>$form_areas);
                        // $answers = $this->fnAuditAnswersQuartely($arg_adt);
                        $answers = $this->fnAuditAnswersQuartely($arg_adt);
                        $answer_final = $answers->answer ?? 0;
                        $final_ans[] = round($answer_final, 3);
                    endforeach;
                }else{
                    foreach($labels_month as $mkey => $month):
                        $arg_adt = array("filter_year"=>$filter_year,"question"=>$question,"month"=>$month,"area_id"=>$area_id,"user_id"=>$arg['user_id'],"user_role"=>$arg['user_role'],"module_id"=>$arg['module_id'],"form_areas"=>$form_areas);
                        $answers = $this->fnAuditAnswersQuartely($arg_adt);
                        $answer_final = $answers->answer ?? 0;
                        $final_ans[] = round($answer_final, 3);
                    endforeach;
                }
				
			}else{
				foreach($years as $mkey => $year):
	            	$arg_adt = array("question"=>$question,"year"=>$mkey,"area_id"=>$area_id,"user_id"=>$arg['user_id'],"user_role"=>$arg['user_role'],"module_id"=>$arg['module_id'],"form_areas"=>$form_areas);
                    // "temp"=>$temp
	            	$answers = $this->fnAuditAnswersYearly($arg_adt);
	            	$answer_final = $answers->answer ?? 0;
					$final_ans[] = round($answer_final,3);
				endforeach;
			}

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
			    	$ans_int = is_float($ans_int) ? round($ans_int, 3) : $ans_int;
			    }
			}else{
                $ans_int = 0;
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

		if($filter_btn == "quaterly"){
            if($quaterly_filter){
			     $labels = explode(',',implode(',',$years));
            }else{
			     $labels = explode(',',implode(',',$labels_list));
            }
		}else if($filter_btn == "monthly"){
            if($monthly_filter){
                $labels = explode(',',implode(',',$years));
            }else{
			     $labels = explode(',',implode(',',$labels_month));
            }
		}else{
            $labels = explode(',',implode(',',$years));
		}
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
		$year = $arg['year_filter'];	
        $fvf_main_form_id = $arg['fvf_main_form_id'] ?? 0;

		$arg_tag = array("company_id"=>$company_id,"section_btn"=>$section_btn,"tag_array"=>$tag_array,"fvf_main_form_id"=>$fvf_main_form_id);
		$question_data = $this->getTagQuestionData($arg_tag);
		// echo "<pre>";print_r($question_data);exit();

		$count_data = array();
		foreach($question_data as $question):
			$arg_adt = array("question"=>$question,"area_id"=>$area_id,"user_id"=>$arg['user_id'],"user_role"=>$arg['user_role'],"module_id"=>$arg['module_id'],"year"=>$year,"arg_test"=>1);

			// echo "<pre>";print_r($arg_adt);exit();
        	$answers = $this->fnAuditAnswersYearly($arg_adt);
        	$answer_final = $answers->answer ?? 0;
			$count_data[] = round($answer_final, 2);
		endforeach;
		// exit();

		return json_encode(
			array(
				"count_data"=>$count_data,
				"labels"=>$labels,
				"title"=>$arg['title'],
				"colors"=>$colors
			)
		);
	}

	public function fetchFormAreas($arg){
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
    public function get_area_list($area_id = array()){
        $this->db->select("department_id as area_id,department_name as area_name");
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->where("status",0);
        if(!empty($area_id)){
            $areaid = implode(",",$area_id);
            $this->db->where("department_id IN (".$areaid.")");
        }
        $res = $this->db->get("departments");
        if(!$res->num_rows() > 0) {
            return array();
        }
        return $res->result();
    }
	
	public function areaIntensityChartData($arg){
		$company_id = $arg['company_id'];
		$section_btn = $arg['section_btn'];
		$tag_array = $arg['tag_array'];
		$arg_labels = $arg['labels'];
		$areas = $arg['areas'];
        $status_type = $arg['type'];
        $filter_type = $arg['filter_type'];
        // echo $filter_type;exit();
        $quater_val = $arg['quater_val'];
        $month_val = $arg['month_val'];
        $yearall = $arg['year_filter'];
        $fvf_main_form_id = $arg['fvf_main_form_id'] ?? 0;

		$year_ex = explode('-',$arg['year_filter']);
        $year_ex[0] = $year_ex[0]."-04-01";
        $year_ex[1] = $year_ex[1]."-03-31";

		$arg_tag = array("company_id"=>$company_id,"section_btn"=>$section_btn,"tag_array"=>$tag_array,"fvf_main_form_id"=>$fvf_main_form_id);
		$question_data = $this->getTagQuestionData($arg_tag);
		$labels = array();
		$data = array();
		foreach($areas as $area):
			$final_ans = array();
            if($filter_type == "quaterly"){
                foreach($question_data as $key => $question):
                    $arg_adt = array("filter_year"=>$yearall,"question"=>$question,"quartly"=>$quater_val,"area_id"=>$area->area_id,"user_id"=>$arg['user_id'],"user_role"=>$arg['user_role'],"module_id"=>$arg['module_id']);
                    $answers = $this->fnAuditAnswersQuartely($arg_adt);

                    $answer_final = $answers->answer ?? 0;
                    $final_ans[] = $answer_final ?? 0;
                endforeach;
            }elseif($filter_type == "monthly"){
                foreach($question_data as $key => $question):
                    $arg_adt = array("filter_year"=>$yearall,"question"=>$question,"month"=>$month_val,"area_id"=>$area->area_id,"user_id"=>$arg['user_id'],"user_role"=>$arg['user_role'],"module_id"=>$arg['module_id'],"form_areas"=>$form_areas);
                    $answers = $this->fnAuditAnswersQuartely($arg_adt);
                    $answer_final = $answers->answer ?? 0;
                    $final_ans[] = $answer_final ?? 0;
                endforeach;
            }else{
                foreach($question_data as $key => $question):
                    $arg_adt = array("question"=>$question,"area_id"=>$area->area_id,"year"=>$arg['year_filter'],"user_id"=>$arg['user_id'],"user_role"=>$arg['user_role'],"module_id"=>$arg['module_id']);
                    $answers = $this->fnAuditAnswersYearly($arg_adt);
                    $answer_final = $answers->answer ?? 0;
                    $final_ans[] = $answer_final ?? 0;
                endforeach;
            }
            if($status_type){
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
            }else{
                $intensity_ans = $final_ans[0] ?? 0;
            }
			$labels[] = $area->area_name;
			$data[] = $intensity_ans;
		endforeach;
         // echo "<pre>";print_r($data);exit();
		$count_data[] = (object) array(
      		"name"=>$arg_labels[0],
      		"data"=> $data,
      		"color"=>$arg['colors'][0],
      		"type" => "bar"
        );

        // if($section_btn == 'ghg'){
        	$count_data[0]->labels = $labels;
        	return $count_data[0];
        // }

		return json_encode(array(
			"labels"=>$labels,
			"count_data"=>$count_data,
			"title"=>$arg_labels[0],
			"is_multi_yaxis"=>$arg['is_multi_yaxis'] ?? false,
			//"graph_type"=>$arg['graph_type'] ?? 'line'
			"graph_type"=>'line'
		));
	}

	public function parameterChartData($arg){
        $parameter_ids = $arg['parameter_ids'];
        $months = $this->monthsAry($arg['year']);
        $fvf_main_form_id = $arg['fvf_main_form_id'] ?? 0;
        $labels = array();
        foreach($months as $keym => $month){
	        $labels[] = $month;
        }

        $where_array = array("fvf_main_field_id"=>$parameter,"deleted_at"=>"0000:00:00 00:00:00");
        if($fvf_main_form_id > 0){
            $where_array["fvf_main_form_id"] = $fvf_main_form_id;
        }

        $count_data = array();
		foreach($parameter_ids as $key => $parameter):
			$question = $this->Sitefunction->fetchData("form_via_form_main_fields",$where_array,"fvf_main_field_id,fvf_main_field_name")[0] ?? "";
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
    public function staticSectionParameters($sectionids){
        $this->db->select("fvf_main_field_id,fvf_main_field_name");
        $this->db->from("form_via_form_main_fields");
        $this->db->where("deleted_at","0000:00:00 00:00:00");
        $this->db->where_in("fvf_section_id",$sectionids);
        $res = $this->db->get();
        if($res->num_rows() > 0){
            return $res->result();
        }else{
            return false;
        }
    }
	public function getParametersNew($section_id){
		$sql = "SELECT fv.fvf_main_field_id,fv.fvf_main_field_name,fv.global_tag_id,gt.global_tag_name FROM global_tags AS gt JOIN form_via_form_main_fields AS fv ON fv.global_tag_id = gt.global_tag_id WHERE fv.fvf_section_id = ".$section_id." group by gt.global_tag_id";
		$res = $this->db->query($sql);
		if($res->num_rows() > 0){
			return $res->result();
		}else{
			return false;
		}
	}
    public function getParameterData($tagname){
        $sql = "SELECT fv.fvf_main_field_id,fv.fvf_main_field_name,fv.global_tag_id,gt.global_tag_name FROM global_tags AS gt JOIN form_via_form_main_fields AS fv ON fv.global_tag_id = gt.global_tag_id WHERE gt.global_tag_name = '".$tagname."' group by gt.global_tag_id";
        $res = $this->db->query($sql);
        if($res->num_rows() > 0){
            return $res->row();
        }else{
            return false;
        }
    }

    public function parameterChartDataNew($arg){
        $background_colors = array('#336699', '#00cc66', '#003300', '#666633', '#663300','#cc3300','#990000','#990033', '#993366', '#993399', '#9900ff', '#666699','#000066','#0099ff','#99ffcc', '#ffcc66', '#00ffcc', '#ff66ff', '#ffff66','#ff6600');
        $count = 0;
        $parameter_ids = $arg['parameter_ids'];
        $years = $arg['year'];
        $count_data = array();
        $labels = array();
        foreach($years as $year){
            $arg['year'] = $year;
            $months = $this->monthsAry($arg['year']);

            
            foreach($months as $keym => $month){
                $labels[] = explode('-', $month)[0];
            }

            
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
                    "name"=>$question->fvf_main_field_name.'('.$year.')',
                    "data"=> $final_ans,
                    "color"=>$background_colors[$count],
                    "type" => "column"
                );
                $count++;
            endforeach;
        }
        return json_encode(array(
            "labels"=>$labels,
            "count_data"=>$count_data,
            "title"=>"Parameters",
            "is_multi_yaxis"=>false,
            "graph_type"=>'line'
        ));
    }
    /*@Nilesh@30/01/2024*/
    /*aggregator main form list */
    public function agg_form_list($company_id = 0){
        $res = $this->db->query("SELECT fm.fvf_main_form_id,CONCAT(fm.fvf_main_form_name,' (',md.module_name,')') AS form_name,md.module_id FROM form_via_form_main_forms fm JOIN modules md ON md.module_id = fm.module_id WHERE fm.is_esg_form = 1 AND md.company_id = ".$company_id." AND md.deleted_at = '0000-00-00 00:00:00' AND fm.deleted_at = '0000-00-00 00:00:00' AND fm.fvf_main_form_status = 0");
        return $res->num_rows() > 0 ? $res->result() : array();
    }
}

?>