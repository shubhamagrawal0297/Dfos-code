<?php

//ini_set("display_errors",1);

Class FormViaFormEsgMonitoringReportModel extends CI_Model
{
    public function getEsgCustomReportColumns($form_id){

        //$this->db->where_in("fvf_section_id",[3834,3835,3836,3837]);

        $this->db->select("fvf_section_id as section_id,fvf_section_name as section_name");
        $this->db->where("fvf_main_form_id",$form_id);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->order_by("order_sequence","asc");
        $res = $this->db->get("form_via_form_main_sections");
        if(!$res->num_rows() > 0){
            return array();
        }
        
        $sections = $res->result();
        
        $data_question = array();
        $data_section = array();

        foreach($sections as $section):
            
            $this->db->select("fvf_main_field_id as question_id,fvf_main_field_name as question_name,esg_report_flag,fvf_section_id,'0' as is_static_clm");
            $this->db->where("fvf_section_id",$section->section_id);
            $this->db->where("deleted_at","0000-00-00 00:00:00");
            $this->db->order_by("order_sequence","asc");
            $res = $this->db->get("form_via_form_main_fields");
            if(!$res->num_rows() > 0){
                continue;
            }

            $questions_res = $res->result();

            if(strtolower($section->section_name) == "safety"):
                $object = (object) array(
                    "question_id"=>0,
                    "question_name"=>"Minor Incident",
                    "is_static_clm"=>1,
                    "column_type"=>"minor_incident",
                    "fvf_section_id"=>$section->section_id
                );
                array_push($questions_res,$object);

                $object = (object) array(
                    "question_id"=>0,
                    "question_name"=>"TRFR",
                    "is_static_clm"=>1,
                    "column_type"=>"trfr",
                    "fvf_section_id"=>$section->section_id
                );
                array_push($questions_res,$object);

                $object = (object) array(
                    "question_id"=>0,
                    "question_name"=>"AIFR",
                    "is_static_clm"=>1,
                    "column_type"=>"aifr",
                    "fvf_section_id"=>$section->fvf_section_id
                );
                array_push($questions_res,$object);
            endif;

            if (strpos(strtolower($section->section_name), 'electricity') !== false):

                $object = (object) array(
                    "question_id"=>0,
                    "question_name"=>"Total Energy- Electricity",
                    "is_static_clm"=>1,
                    "column_type"=>"total_electricity",
                    "fvf_section_id"=>$section->section_id
                );
                array_push($questions_res,$object);

                $object = (object) array(
                    "question_id"=>0,
                    "question_name"=>"Total Enegy Electricity Ratio (MT)",
                    "is_static_clm"=>1,
                    "column_type"=>"total_electricity_mt",
                    "fvf_section_id"=>$section->section_id
                );
                array_push($questions_res,$object);

                $object = (object) array(
                    "question_id"=>0,
                    "question_name"=>"Total Enegy Electricity Ratio ( Case)",
                    "is_static_clm"=>1,
                    "column_type"=>"total_electricity_case",
                    "fvf_section_id"=>$section->section_id
                );
                array_push($questions_res,$object);

                $object = (object) array(
                    "question_id"=>0,
                    "question_name"=>"Total Enegy Electricity Ratio (Each)",
                    "is_static_clm"=>1,
                    "column_type"=>"total_electricity_each",
                    "fvf_section_id"=>$section->section_id
                );
                array_push($questions_res,$object);

                $object = (object) array(
                    "question_id"=>0,
                    "question_name"=>"Renewal Energy -Electricity % ",
                    "is_static_clm"=>1,
                    "column_type"=>"total_electricity_percentage",
                    "fvf_section_id"=>$section->section_id
                );
                array_push($questions_res,$object);
            endif;
            
            if (strpos(strtolower($section->section_name), 'fuel') !== false):
                $object = (object) array(
                    "question_id"=>0,
                    "question_name"=>"Total Energy- Fuel",
                    "is_static_clm"=>1,
                    "column_type"=>"total_fuel",
                    "fvf_section_id"=>$section->section_id
                );
                array_push($questions_res,$object);
                $object = (object) array(
                    "question_id"=>0,
                    "question_name"=>"Total Enegy Fuel Ratio ( MT)",
                    "is_static_clm"=>1,
                    "column_type"=>"total_fuel_mt",
                    "fvf_section_id"=>$section->section_id
                );
                array_push($questions_res,$object);
                $object = (object) array(
                    "question_id"=>0,
                    "question_name"=>"Total Enegy Fuel Ratio ( Case)",
                    "is_static_clm"=>1,
                    "column_type"=>"total_fuel_case",
                    "fvf_section_id"=>$section->section_id
                );
                array_push($questions_res,$object);
                $object = (object) array(
                    "question_id"=>0,
                    "question_name"=>"Total Enegy Fuel Ratio ( Each)",
                    "is_static_clm"=>1,
                    "column_type"=>"total_fuel_each",
                    "fvf_section_id"=>$section->section_id
                );
                array_push($questions_res,$object);
                $object = (object) array(
                    "question_id"=>0,
                    "question_name"=>"Renewal Energy -Fuel %",
                    "is_static_clm"=>1,
                    "column_type"=>"total_fuel_percentage",
                    "fvf_section_id"=>$section->section_id
                );
                array_push($questions_res,$object);
            endif;

            if (strpos(strtolower($section->section_name), 'water') !== false):
                $object = (object) array(
                    "question_id"=>0,
                    "question_name"=>"Total Water Usage Ratio (MT)",
                    "is_static_clm"=>1,
                    "column_type"=>"water_mt",
                    "fvf_section_id"=>$section->section_id
                );
                array_push($questions_res,$object);
                $object = (object) array(
                    "question_id"=>0,
                    "question_name"=>"Total Water Usage Ratio (Case)",
                    "is_static_clm"=>1,
                    "column_type"=>"water_case",
                    "fvf_section_id"=>$section->section_id
                );
                array_push($questions_res,$object);
                $object = (object) array(
                    "question_id"=>0,
                    "question_name"=>"Total Water Usage Ratio (Each)",
                    "is_static_clm"=>1,
                    "column_type"=>"water_each",
                    "fvf_section_id"=>$section->section_id
                );
                array_push($questions_res,$object);
                $object = (object) array(
                    "question_id"=>0,
                    "question_name"=>"Total Effluent Generation Ratio ",
                    "is_static_clm"=>1,
                    "column_type"=>"water_ratio",
                    "fvf_section_id"=>$section->section_id
                );
                array_push($questions_res,$object);
                $object = (object) array(
                    "question_id"=>0,
                    "question_name"=>"Total Effluent Recycle %",
                    "is_static_clm"=>1,
                    "column_type"=>"water_recycle",
                    "fvf_section_id"=>$section->section_id
                );
                array_push($questions_res,$object);
            endif;

            if (strpos(strtolower($section->section_name), 'waste') !== false):
                $object = (object) array(
                    "question_id"=>0,
                    "question_name"=>"Total Hazardous Waste Genrated (kg)",
                    "is_static_clm"=>1,
                    "column_type"=>"waste_hazardous_kg",
                    "fvf_section_id"=>$section->section_id
                );
                array_push($questions_res,$object);
                $object = (object) array(
                    "question_id"=>0,
                    "question_name"=>"Total non-hazardous solid waste (MT)",
                    "is_static_clm"=>1,
                    "column_type"=>"waste_non_hazardous",
                    "fvf_section_id"=>$section->section_id
                );
                array_push($questions_res,$object);
                $object = (object) array(
                    "question_id"=>0,
                    "question_name"=>"Total Waste Generated",
                    "is_static_clm"=>1,
                    "column_type"=>"waste_generated",
                    "fvf_section_id"=>$section->section_id
                );
                array_push($questions_res,$object);
                $object = (object) array(
                    "question_id"=>0,
                    "question_name"=>"Total Waste Generation Ratio  (MT)",
                    "is_static_clm"=>1,
                    "column_type"=>"waste_mt",
                    "fvf_section_id"=>$section->section_id
                );
                array_push($questions_res,$object);
                $object = (object) array(
                    "question_id"=>0,
                    "question_name"=>"Total Waste Generation Ratio  (Case)",
                    "is_static_clm"=>1,
                    "column_type"=>"waste_case",
                    "fvf_section_id"=>$section->section_id
                );
                array_push($questions_res,$object);
                $object = (object) array(
                    "question_id"=>0,
                    "question_name"=>"Total Waste Generation Ratio  (Each)",
                    "is_static_clm"=>1,
                    "column_type"=>"waste_each",
                    "fvf_section_id"=>$section->section_id
                );
                array_push($questions_res,$object);
            endif;

            if (strpos(strtolower($section->section_name), 'training') !== false):
                $object = (object) array(
                    "question_id"=>0,
                    "question_name"=>"Total No of EHS training ( Employees+Others)",
                    "is_static_clm"=>1,
                    "column_type"=>"traning_ehs_total",
                    "fvf_section_id"=>$section->section_id
                );
                array_push($questions_res,$object);
                $object = (object) array(
                    "question_id"=>0,
                    "question_name"=>"Total Manpower Number  in Trainings",
                    "is_static_clm"=>1,
                    "column_type"=>"traning_manpower_total",
                    "fvf_section_id"=>$section->section_id
                );
                array_push($questions_res,$object);
                $object = (object) array(
                    "question_id"=>0,
                    "question_name"=>"TotalEHS training hours",
                    "is_static_clm"=>1,
                    "column_type"=>"traning_hours_total",
                    "fvf_section_id"=>$section->section_id
                );
                array_push($questions_res,$object);
                $object = (object) array(
                    "question_id"=>0,
                    "question_name"=>"Total EHS training manhours for employees ",
                    "is_static_clm"=>1,
                    "column_type"=>"traning_manpower_employee_total",
                    "fvf_section_id"=>$section->section_id
                );
                array_push($questions_res,$object);
                $object = (object) array(
                    "question_id"=>0,
                    "question_name"=>"Total EHS training manhours for others",
                    "is_static_clm"=>1,
                    "column_type"=>"traning_manpower_other_total",
                    "fvf_section_id"=>$section->section_id
                );
                array_push($questions_res,$object);
                $object = (object) array(
                    "question_id"=>0,
                    "question_name"=>"Total EHS Training manhours ",
                    "is_static_clm"=>1,
                    "column_type"=>"traning_manpower_ehs_total",
                    "fvf_section_id"=>$section->section_id
                );
                array_push($questions_res,$object);
            endif;

            $section->questions = $questions_res;
            $data_question[] = $section;

        endforeach;

        return $data_question;
    }

    public function getEsgCustomReportAudits($arg){
        
        if($arg['fromdate'] && $arg['todate']){
            $this->db->where("DATE(updated_at) >=",$arg['fromdate']);
            $this->db->where("DATE(updated_at) <=",$arg['todate']);
        }

        $this->db->select("fvf_main_audit_id");
        $this->db->where("fvf_main_form_id",$arg['form_id']);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $res = $this->db->get("form_via_form_main_audits");
        if(!$res->num_rows() > 0){
            return array();
        }
        
        $result = $res->result();
        $data = array();

        $section_questions = $arg['rpt_clms'];

        foreach($result as $audit):
            
            $ans_object = array();
            
            foreach($section_questions as $section):
                
                foreach($section->questions as $question):
                    
                    $ans_res = $this->db->query("SELECT fvf_main_ans_id,answer FROM form_via_form_main_audit_answers WHERE fvf_main_audit_id = '".$audit->fvf_main_audit_id."' AND fvf_main_field_id = '".$question->question_id."'");
                    $ans_data = $ans_res->row();

                    $new_answer = "";

                    $total_electricity_key = array_search('total_electricity', array_column($ans_object, 'column_type'));
                    $production_mt_key = array_search('production_mt', array_column($ans_object, 'esg_report_flag'));
                    $production_case_key = array_search('production_case', array_column($ans_object, 'esg_report_flag'));
                    $production_each_key = array_search('production_each', array_column($ans_object, 'esg_report_flag'));
                    $total_electricity_answer = $ans_object[$total_electricity_key]->answer ?? 0;
                    $production_mt_answer = $ans_object[$production_mt_key]->answer ?? 0;
                    $production_case_answer = $ans_object[$production_case_key]->answer ?? 0;
                    $production_each_answer = $ans_object[$production_each_key]->answer ?? 0;

                    if(strtolower($section->section_name) == "safety"):

                        $rwc_key = array_search('rwc', array_column($ans_object, 'esg_report_flag'));
                        $mtc_key = array_search('mtc', array_column($ans_object, 'esg_report_flag'));
                        $lta_key = array_search('lta', array_column($ans_object, 'esg_report_flag'));
                        $man_hour_key = array_search('man_hours_worked', array_column($ans_object, 'esg_report_flag'));
                        $first_aid_key = array_search('first_aid', array_column($ans_object, 'esg_report_flag'));
                        $rwc_answer = $ans_object[$rwc_key]->answer ?? 0;
                        $mtc_answer = $ans_object[$mtc_key]->answer ?? 0;
                        $lta_answer = $ans_object[$lta_key]->answer ?? 0;
                        $man_hour_answer = $ans_object[$man_hour_key]->answer ?? 0;
                        $first_aid_answer = $ans_object[$first_aid_key]->answer ?? 0;

                        if($question->column_type == "minor_incident"):
                            $new_answer = $rwc_answer / $mtc_answer;
                        endif;
                        if($question->column_type == "trfr"):
                            $new_answer = ( ( ($rwc_answer + $mtc_answer + $lta_answer) * 100000) / $man_hour_answer);
                        endif;
                        if($question->column_type == "aifr"):
                            $new_answer = ( ( ($rwc_answer + $mtc_answer + $lta_answer + $first_aid_answer) * 100000) / $man_hour_answer);
                        endif;
                    endif;

                    if (strpos(strtolower($section->section_name), 'electricity') !== false):
                        
                        $renewable_key = array_search('electricity_renewable', array_column($ans_object, 'esg_report_flag'));
                        $non_renewable_key = array_search('electricity_non_renewable', array_column($ans_object, 'esg_report_flag'));
                
                        $renewable_answer = $ans_object[$renewable_key]->answer ?? 0;
                        $non_renewable_answer = $ans_object[$non_renewable_key]->answer ?? 0;

                        if($question->column_type == "total_electricity"):
                            $new_answer = $renewable_answer + $non_renewable_answer;
                        endif;
                        if($question->column_type == "total_electricity_mt"):
                            $new_answer = $production_mt_answer ? ($total_electricity_answer / $production_mt_answer) : 0;
                        endif;
                        if($question->column_type == "total_electricity_case"):
                            $new_answer = $production_case_answer ? ($total_electricity_answer / $production_case_answer) : 0;
                        endif;
                        if($question->column_type == "total_electricity_each"):
                            $new_answer = $production_each_answer ? ($total_electricity_answer / $production_each_answer) : 0;
                        endif;
                        if($question->column_type == "total_electricity_percentage"):
                            $new_answer = ($renewable_answer / $total_electricity_answer) * 100;
                        endif;
                    endif;

                    if (strpos(strtolower($section->section_name), 'fuel') !== false):
                        $fuel_renewable_key = array_search('fuel_renewable', array_column($ans_object, 'esg_report_flag'));
                        $fuel_non_renewable_key = array_search('fuel_non_renewable', array_column($ans_object, 'esg_report_flag'));
                        $total_fuel_key = array_search('total_fuel', array_column($ans_object, 'column_type'));
                        $fuel_renewable_answer = $ans_object[$fuel_renewable_key]->answer ?? 0;
                        $fuel_non_renewable_answer = $ans_object[$fuel_non_renewable_key]->answer ?? 0;
                        $total_fuel_answer = $ans_object[$total_fuel_key]->answer ?? 0;

                        if($question->column_type == "total_fuel"):
                            $new_answer = ($fuel_renewable_answer + $fuel_non_renewable_answer);
                        endif;
                        if($question->column_type == "total_fuel_mt"):
                            $new_answer = $total_fuel_answer ? ($total_fuel_answer / $production_mt_answer) : 0;
                        endif;
                        if($question->column_type == "total_fuel_case"):
                            $new_answer = $total_fuel_answer ? ($total_fuel_answer / $production_case_answer) : 0;
                        endif;
                        if($question->column_type == "total_fuel_each"):
                            $new_answer = $total_fuel_answer ? ($total_fuel_answer / $production_each_answer) : 0;
                        endif;
                        if($question->column_type == "total_fuel_percentage"):
                            $new_answer = $fuel_renewable_answer ? ($fuel_renewable_answer / $total_fuel_answer) * 100 : 0;
                        endif;
                    endif;

                    if (strpos(strtolower($section->section_name), 'water') !== false):
                        
                        $water_withdrawn_key = array_search('water_withdrawn', array_column($ans_object, 'esg_report_flag'));
                        $water_withdrawn_answer = $ans_object[$water_withdrawn_key]->answer ?? 0;
                        
                        $effluent_recycled_key = array_search('effluent_recycled', array_column($ans_object, 'esg_report_flag'));
                        $effluent_recycled_answer = $ans_object[$effluent_recycled_key]->answer ?? 0;

                        $effluent_generated_key = array_search('effluent_generated', array_column($ans_object, 'esg_report_flag'));
                        $effluent_generated_answer = $ans_object[$effluent_generated_key]->answer ?? 0;

                        if($question->column_type == "water_mt"):
                            $new_answer = $water_withdrawn_answer ? ($water_withdrawn_answer / $production_mt_answer) : 0;
                        endif;
                        if($question->column_type == "water_case"):
                            $new_answer = $water_withdrawn_answer ? ($water_withdrawn_answer / $production_case_answer) : 0;
                        endif;
                        if($question->column_type == "water_each"):
                            $new_answer = $water_withdrawn_answer ? ($water_withdrawn_answer / $production_each_answer) : 0;
                        endif;
                        if($question->column_type == "water_ratio"):
                            $new_answer = $effluent_recycled_answer ? ($effluent_recycled_answer / $production_each_answer) : 0;
                        endif;
                        if($question->column_type == "water_recycle"):
                            $new_answer = $effluent_recycled_answer ? ($effluent_recycled_answer / $effluent_generated_answer) * 100 : 0;
                        endif;
                    endif;

                    if (strpos(strtolower($section->section_name), 'waste') !== false):
                        
                        $waste_sludge_key = array_search('waste_sludge', array_column($ans_object, 'esg_report_flag'));
                        $waste_sludge_answer = $ans_object[$waste_sludge_key]->answer ?? 0;
                        
                        $waste_hazardous_key = array_search('waste_hazardous', array_column($ans_object, 'esg_report_flag'));
                        $waste_hazardous_answer = $ans_object[$waste_hazardous_key]->answer ?? 0;

                        $waste_plastic_key = array_search('waste_plastic', array_column($ans_object, 'esg_report_flag'));
                        $waste_plastic_answer = $ans_object[$waste_plastic_key]->answer ?? 0;

                        $waste_solid_key = array_search('waste_solid', array_column($ans_object, 'esg_report_flag'));
                        $waste_solid_answer = $ans_object[$waste_solid_key]->answer ?? 0;

                        $total_waste_hazardous_kg_key = array_search('waste_hazardous_kg', array_column($ans_object, 'column_type'));
                        $total_waste_hazardous_kg_answer = $ans_object[$total_waste_hazardous_kg_key]->answer ?? 0;

                        $total_waste_non_hazardous_key = array_search('waste_non_hazardous', array_column($ans_object, 'column_type'));
                        $total_waste_non_hazardous_answer = $ans_object[$total_waste_non_hazardous_key]->answer ?? 0;

                        $total_waste_generated_key = array_search('waste_generated', array_column($ans_object, 'column_type'));
                        $total_waste_generated_answer = $ans_object[$total_waste_generated_key]->answer ?? 0;

                        if($question->column_type == "waste_hazardous_kg"):
                            $new_answer = $waste_sludge_answer ? ($waste_sludge_answer + $waste_hazardous_answer) : 0;
                        endif;
                        if($question->column_type == "waste_non_hazardous"):
                            $new_answer = $waste_plastic_answer ? ($waste_plastic_answer + $waste_solid_answer) : 0;
                        endif;
                        if($question->column_type == "waste_generated"):
                            $new_answer = $total_waste_hazardous_kg_answer ? ($total_waste_hazardous_kg_answer / 1000 ) + $total_waste_non_hazardous_key : 0;
                        endif;
                        if($question->column_type == "waste_mt"):
                            $new_answer = $total_waste_generated_answer ? ($total_waste_generated_answer / $production_mt_answer) : 0;
                        endif;
                        if($question->column_type == "waste_case"):
                            $new_answer = $total_waste_generated_answer ? ($total_waste_generated_answer / $production_case_answer) : 0;
                        endif;
                        if($question->column_type == "waste_each"):
                            $new_answer = $total_waste_generated_answer ? ($total_waste_generated_answer / $production_each_answer) : 0;
                        endif;
                    endif;

                    if (strpos(strtolower($section->section_name), 'training') !== false):
                        
                        $training_total_ehs_employee_key = array_search('training_total_ehs_employee', array_column($ans_object, 'esg_report_flag'));
                        $training_total_ehs_employee_answer = $ans_object[$training_total_ehs_employee_key]->answer ?? 0;

                        $training_total_ehs_other_key = array_search('training_total_ehs_other', array_column($ans_object, 'esg_report_flag'));
                        $training_total_ehs_other_answer = $ans_object[$training_total_ehs_other_key]->answer ?? 0;

                        $training_total_employee_key = array_search('training_total_employee', array_column($ans_object, 'esg_report_flag'));
                        $training_total_employee_answer = $ans_object[$training_total_employee_key]->answer ?? 0;

                        $training_total_other_key = array_search('training_total_other', array_column($ans_object, 'esg_report_flag'));
                        $training_total_other_answer = $ans_object[$training_total_other_key]->answer ?? 0;

                        $training_total_hour_employee_key = array_search('training_total_hour_employee', array_column($ans_object, 'esg_report_flag'));
                        $training_total_hour_employee_answer = $ans_object[$training_total_hour_employee_key]->answer ?? 0;

                        $training_total_hour_other_key = array_search('training_total_hour_other', array_column($ans_object, 'esg_report_flag'));
                        $training_total_hour_other_answer = $ans_object[$training_total_hour_other_key]->answer ?? 0;

                        $total_traning_manpower_employee_total_key = array_search('traning_manpower_employee_total', array_column($ans_object, 'column_type'));
                        $total_traning_manpower_employee_total_answer = $ans_object[$total_traning_manpower_employee_total_key]->answer ?? 0;

                        $total_traning_manpower_other_total_key = array_search('traning_manpower_other_total', array_column($ans_object, 'column_type'));
                        $total_traning_manpower_other_total_answer = $ans_object[$total_traning_manpower_other_total_key]->answer ?? 0;

                        if($question->column_type == "traning_ehs_total"):
                            $new_answer = ($training_total_ehs_employee_answer + $training_total_ehs_other_answer);
                        endif;
                        if($question->column_type == "traning_manpower_total"):
                            $new_answer = ($training_total_employee_answer + $training_total_other_answer);
                        endif;
                        if($question->column_type == "traning_hours_total"):
                            $new_answer = ($training_total_hour_employee_answer + $training_total_hour_other_answer);
                        endif;
                        if($question->column_type == "traning_manpower_employee_total"):
                            $new_answer = ($training_total_employee_answer * $training_total_hour_employee_answer);
                        endif;
                        if($question->column_type == "traning_manpower_other_total"):
                            $new_answer = ($training_total_other_answer * $training_total_hour_other_answer);
                        endif;
                        if($question->column_type == "traning_manpower_ehs_total"):
                            $new_answer = ($total_traning_manpower_employee_total_answer + $total_traning_manpower_other_total_answer);
                        endif;
                    endif;

                    $ans_data->answer = $new_answer ? number_format($new_answer,2) : $ans_data->answer;
                    
                    $ans_object[] = (object) array("answer"=>$ans_data->answer ?? "","esg_report_flag"=>$question->esg_report_flag,"column_type"=>$question->column_type ?? "");

                endforeach;
            endforeach;
            $data[] = $ans_object;
        endforeach;

        //echo "<pre>";print_r($data);die();

        return $data;
    }
    

    public function getEsgCompliedReportColumns($form_id){

        $this->db->select("fvf_section_id as section_id,fvf_section_name as section_name");
        $this->db->where("fvf_main_form_id",$form_id);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $res = $this->db->get("form_via_form_main_sections");
        if(!$res->num_rows() > 0){
            return array();
        }
        
        $sections = $res->result();

        $data_question = array();
        $data_section = array();

        foreach($sections as $section):
            
            $this->db->select("fvf_main_field_id as question_id,fvf_main_field_name as question_name,esg_report_flag,esg_answer_formula,fvf_section_id,'0' as is_static_clm");
            $this->db->where("fvf_section_id",$section->section_id);
            $this->db->where("deleted_at","0000-00-00 00:00:00");
            $res = $this->db->get("form_via_form_main_fields");
            if(!$res->num_rows() > 0){
                continue;
            }

            $questions_res = $res->result();

            /*if(strtolower($section->section_name) == "safety"):

                $object = (object) array(
                    "question_id"=>0,
                    "question_name"=>"TRFR",
                    "is_static_clm"=>1,
                    "column_type"=>"trfr",
                    "fvf_section_id"=>$section->section_id
                );
                array_push($questions_res,$object);

                $object = (object) array(
                    "question_id"=>0,
                    "question_name"=>"AIFR",
                    "is_static_clm"=>1,
                    "column_type"=>"aifr",
                    "fvf_section_id"=>$section->fvf_section_id
                );
                array_push($questions_res,$object);
            endif;

            if (strpos(strtolower($section->section_name), 'electricity') !== false):

                $object = (object) array(
                    "question_id"=>0,
                    "question_name"=>"Total Renewal Elect",
                    "is_static_clm"=>1,
                    "column_type"=>"total_electricity_renewal",
                    "fvf_section_id"=>$section->section_id
                );
                array_push($questions_res,$object);

                $object = (object) array(
                    "question_id"=>0,
                    "question_name"=>"Total Non-renewal",
                    "is_static_clm"=>1,
                    "column_type"=>"total_electricity_non_renewal",
                    "fvf_section_id"=>$section->section_id
                );
                array_push($questions_res,$object);

                $object = (object) array(
                    "question_id"=>0,
                    "question_name"=>"Total Energy- Electrcity",
                    "is_static_clm"=>1,
                    "column_type"=>"total_electricity",
                    "fvf_section_id"=>$section->section_id
                );
                array_push($questions_res,$object);

                $object = (object) array(
                    "question_id"=>0,
                    "question_name"=>"Total Enegy Electricity Ratio (MT)",
                    "is_static_clm"=>1,
                    "column_type"=>"total_electricity_mt",
                    "fvf_section_id"=>$section->section_id
                );
                array_push($questions_res,$object);

                $object = (object) array(
                    "question_id"=>0,
                    "question_name"=>"Total Enegy Electricity Ratio ( Case)",
                    "is_static_clm"=>1,
                    "column_type"=>"total_electricity_case",
                    "fvf_section_id"=>$section->section_id
                );
                array_push($questions_res,$object);

                $object = (object) array(
                    "question_id"=>0,
                    "question_name"=>"Total Enegy Electricity Ratio (Each)",
                    "is_static_clm"=>1,
                    "column_type"=>"total_electricity_each",
                    "fvf_section_id"=>$section->section_id
                );
                array_push($questions_res,$object);

                $object = (object) array(
                    "question_id"=>0,
                    "question_name"=>"Renewal Energy -Electricity % ",
                    "is_static_clm"=>1,
                    "column_type"=>"total_electricity_renewal_percentage",
                    "fvf_section_id"=>$section->section_id
                );
                array_push($questions_res,$object);

                $object = (object) array(
                    "question_id"=>0,
                    "question_name"=>"Non Renewal Energy -Electricity % ",
                    "is_static_clm"=>1,
                    "column_type"=>"total_electricity_non_renewal_percentage",
                    "fvf_section_id"=>$section->section_id
                );
                array_push($questions_res,$object);
            endif;
            
            if (strpos(strtolower($section->section_name), 'fuel') !== false):
                
                $object = (object) array(
                    "question_id"=>0,
                    "question_name"=>"Total Reneable fuel SUM",
                    "is_static_clm"=>1,
                    "column_type"=>"fuel_reneable",
                    "fvf_section_id"=>$section->section_id
                );
                array_push($questions_res,$object);

                $object = (object) array(
                    "question_id"=>0,
                    "question_name"=>"Non reneable SUM",
                    "is_static_clm"=>1,
                    "column_type"=>"fuel_non_reneable",
                    "fvf_section_id"=>$section->section_id
                );
                array_push($questions_res,$object);

                $object = (object) array(
                    "question_id"=>0,
                    "question_name"=>"Total Energy- Fuel",
                    "is_static_clm"=>1,
                    "column_type"=>"total_fuel",
                    "fvf_section_id"=>$section->section_id
                );
                array_push($questions_res,$object);

                $object = (object) array(
                    "question_id"=>0,
                    "question_name"=>"Total Enegy Fuel Ratio ( MT)",
                    "is_static_clm"=>1,
                    "column_type"=>"total_fuel_mt",
                    "fvf_section_id"=>$section->section_id
                );
                array_push($questions_res,$object);

                $object = (object) array(
                    "question_id"=>0,
                    "question_name"=>"Total Enegy Fuel Ratio ( Case)",
                    "is_static_clm"=>1,
                    "column_type"=>"total_fuel_case",
                    "fvf_section_id"=>$section->section_id
                );
                array_push($questions_res,$object);

                $object = (object) array(
                    "question_id"=>0,
                    "question_name"=>"Total Enegy Fuel Ratio ( Each)",
                    "is_static_clm"=>1,
                    "column_type"=>"total_fuel_each",
                    "fvf_section_id"=>$section->section_id
                );
                array_push($questions_res,$object);

                $object = (object) array(
                    "question_id"=>0,
                    "question_name"=>"Renewal Energy -Fuel %",
                    "is_static_clm"=>1,
                    "column_type"=>"total_fuel_reneable_percentage",
                    "fvf_section_id"=>$section->section_id
                );
                array_push($questions_res,$object);

                $object = (object) array(
                    "question_id"=>0,
                    "question_name"=>"Non-renewable energy-Fuel %",
                    "is_static_clm"=>1,
                    "column_type"=>"total_fuel_non_reneable_percentage",
                    "fvf_section_id"=>$section->section_id
                );
                array_push($questions_res,$object);
            endif;

            if (strpos(strtolower($section->section_name), 'gas') !== false):
                $object = (object) array(
                    "question_id"=>0,
                    "question_name"=>"Total Co2",
                    "is_static_clm"=>1,
                    "column_type"=>"gas_total_co2",
                    "fvf_section_id"=>$section->section_id
                );
                array_push($questions_res,$object);
                
                $object = (object) array(
                    "question_id"=>0,
                    "question_name"=>"Total Sox",
                    "is_static_clm"=>1,
                    "column_type"=>"gas_total_sox",
                    "fvf_section_id"=>$section->section_id
                );
                array_push($questions_res,$object);

                $object = (object) array(
                    "question_id"=>0,
                    "question_name"=>"Total Sox",
                    "is_static_clm"=>1,
                    "column_type"=>"gas_total_sox_second",
                    "fvf_section_id"=>$section->section_id
                );
                array_push($questions_res,$object);

                $object = (object) array(
                    "question_id"=>0,
                    "question_name"=>"Total SPM SUM",
                    "is_static_clm"=>1,
                    "column_type"=>"gas_total_spm",
                    "fvf_section_id"=>$section->section_id
                );
                array_push($questions_res,$object);

            endif;

            if (strpos(strtolower($section->section_name), 'water') !== false):
                $object = (object) array(
                    "question_id"=>0,
                    "question_name"=>"Total Water Usage Ratio (MT)",
                    "is_static_clm"=>1,
                    "column_type"=>"water_mt",
                    "fvf_section_id"=>$section->section_id
                );
                array_push($questions_res,$object);

                $object = (object) array(
                    "question_id"=>0,
                    "question_name"=>"Total Water Usage Ratio (Case)",
                    "is_static_clm"=>1,
                    "column_type"=>"water_case",
                    "fvf_section_id"=>$section->section_id
                );
                array_push($questions_res,$object);

                $object = (object) array(
                    "question_id"=>0,
                    "question_name"=>"Total Water Usage Ratio (Each)",
                    "is_static_clm"=>1,
                    "column_type"=>"water_each",
                    "fvf_section_id"=>$section->section_id
                );
                array_push($questions_res,$object);

                $object = (object) array(
                    "question_id"=>0,
                    "question_name"=>"Total Effluent Generation Ratio ",
                    "is_static_clm"=>1,
                    "column_type"=>"water_ratio",
                    "fvf_section_id"=>$section->section_id
                );
                array_push($questions_res,$object);

                $object = (object) array(
                    "question_id"=>0,
                    "question_name"=>"Total Effluent Recycle %",
                    "is_static_clm"=>1,
                    "column_type"=>"water_recycle",
                    "fvf_section_id"=>$section->section_id
                );
                array_push($questions_res,$object);
            endif;

            if (strpos(strtolower($section->section_name), 'waste') !== false):
                $object = (object) array(
                    "question_id"=>0,
                    "question_name"=>"Total Hazardous Waste Genrated (kg)",
                    "is_static_clm"=>1,
                    "column_type"=>"waste_hazardous_kg",
                    "fvf_section_id"=>$section->section_id
                );
                array_push($questions_res,$object);
                $object = (object) array(
                    "question_id"=>0,
                    "question_name"=>"Total non-hazardous solid waste (MT)",
                    "is_static_clm"=>1,
                    "column_type"=>"waste_non_hazardous",
                    "fvf_section_id"=>$section->section_id
                );
                array_push($questions_res,$object);
                $object = (object) array(
                    "question_id"=>0,
                    "question_name"=>"Total Waste Generated",
                    "is_static_clm"=>1,
                    "column_type"=>"waste_generated",
                    "fvf_section_id"=>$section->section_id
                );
                array_push($questions_res,$object);
                $object = (object) array(
                    "question_id"=>0,
                    "question_name"=>"Total Waste Generation Ratio  (MT)",
                    "is_static_clm"=>1,
                    "column_type"=>"waste_mt",
                    "fvf_section_id"=>$section->section_id
                );
                array_push($questions_res,$object);
                $object = (object) array(
                    "question_id"=>0,
                    "question_name"=>"Total Waste Generation Ratio  (Case)",
                    "is_static_clm"=>1,
                    "column_type"=>"waste_case",
                    "fvf_section_id"=>$section->section_id
                );
                array_push($questions_res,$object);
                $object = (object) array(
                    "question_id"=>0,
                    "question_name"=>"Total Waste Generation Ratio  (Each)",
                    "is_static_clm"=>1,
                    "column_type"=>"waste_each",
                    "fvf_section_id"=>$section->section_id
                );
                array_push($questions_res,$object);
            endif;

            if (strpos(strtolower($section->section_name), 'training') !== false):
                $object = (object) array(
                    "question_id"=>0,
                    "question_name"=>"Total No of EHS training ( Employees+Others)",
                    "is_static_clm"=>1,
                    "column_type"=>"traning_ehs_total",
                    "fvf_section_id"=>$section->section_id
                );
                array_push($questions_res,$object);
                $object = (object) array(
                    "question_id"=>0,
                    "question_name"=>"Total Manpower Number  in Trainings",
                    "is_static_clm"=>1,
                    "column_type"=>"traning_manpower_total",
                    "fvf_section_id"=>$section->section_id
                );
                array_push($questions_res,$object);
                $object = (object) array(
                    "question_id"=>0,
                    "question_name"=>"TotalEHS training hours",
                    "is_static_clm"=>1,
                    "column_type"=>"traning_hours_total",
                    "fvf_section_id"=>$section->section_id
                );
                array_push($questions_res,$object);
                $object = (object) array(
                    "question_id"=>0,
                    "question_name"=>"Total EHS training manhours for employees ",
                    "is_static_clm"=>1,
                    "column_type"=>"traning_manpower_employee_total",
                    "fvf_section_id"=>$section->section_id
                );
                array_push($questions_res,$object);
                $object = (object) array(
                    "question_id"=>0,
                    "question_name"=>"Total EHS training manhours for others",
                    "is_static_clm"=>1,
                    "column_type"=>"traning_manpower_other_total",
                    "fvf_section_id"=>$section->section_id
                );
                array_push($questions_res,$object);
                $object = (object) array(
                    "question_id"=>0,
                    "question_name"=>"Total EHS Training manhours ",
                    "is_static_clm"=>1,
                    "column_type"=>"traning_manpower_ehs_total",
                    "fvf_section_id"=>$section->section_id
                );
                array_push($questions_res,$object);
            endif;*/

            $section->questions = $questions_res;
            $data_question[] = $section;

        endforeach;

        return $data_question;
    }

    public function getEsgCompliedReportAudits($arg){
        
        $section_questions = $arg['rpt_clms'];

        $data = array();

        foreach($section_questions as $section):

            $return_data = (object) array("section"=>$section);
            
            foreach($section->questions as $question):
                
                $ans_object = array();

                foreach($arg['months'] as $mkey => $month):
                    
                    $audit_query = $this->db->query("SELECT fvf_main_audit_id FROM form_via_form_main_audits WHERE fvf_main_form_id = '".$arg['form_id']."' AND DATE_FORMAT(created_at, '%m-%y') = '".$mkey."' ORDER BY created_at DESC LIMIT 1");
                    $audit_data = $audit_query->row();

                    if(!$audit_data){
                        $ans_object[] = (object) array("answer"=>"","esg_report_flag"=>$question->esg_report_flag,"column_type"=>$question->column_type ?? "");
                        continue;
                    }

                    $ans_res = $this->db->query("SELECT fvf_main_ans_id,answer FROM form_via_form_main_audit_answers WHERE fvf_main_audit_id = '".$audit_data->fvf_main_audit_id."' AND fvf_main_field_id = '".$question->question_id."'");
                    $ans_data = $ans_res->row();

                    // Calculate dynamic column here
                    /*$ans_data->answer = strstr($question->esg_answer_formula,"*") ? $ans_data->answer * str_replace("*","",$question->esg_answer_formula) : $ans_data->answer;
                    $ans_data->answer = strstr($question->esg_answer_formula,"/") ? $ans_data->answer / str_replace("/","",$question->esg_answer_formula) : $ans_data->answer;
                    $ans_data->answer = strstr($question->esg_answer_formula,"+") ? $ans_data->answer + str_replace("+","",$question->esg_answer_formula) : $ans_data->answer;
                    $ans_data->answer = strstr($question->esg_answer_formula,"-") ? $ans_data->answer - str_replace("-","",$question->esg_answer_formula) : $ans_data->answer;*/
                    
                    $ans_data->answer = $ans_data->answer;
                    
                    $ans_object[] = (object) array("answer"=>$ans_data->answer ?? "NA","esg_report_flag"=>$question->esg_report_flag,"column_type"=>$question->column_type ?? "");

                endforeach;
                
                $question->ans_object = $ans_object;

            endforeach;

            $data[] = $return_data;

        endforeach;

        //echo "<pre>";print_r($data);die();

        return $data;
    }
    
}

?>