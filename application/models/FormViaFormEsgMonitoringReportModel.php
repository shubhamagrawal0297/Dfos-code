<?php

//ini_set("display_errors",1);

require_once (APPPATH . '/libraries/expressions_calculation/Math.php');

Class FormViaFormEsgMonitoringReportModel extends CI_Model
{
    public function mainForms($arg){
        $this->db->select("fvf_main_form_id,fvf_main_form_name,fvf_main_areas");
        $this->db->where("module_id",$arg['module_id']);
        $this->db->where("deleted_at",'0000-00-00 00:00:00');
        if($arg['user_role'] > 2){
            //$this->db->where("(assigned_users IS NULL OR assigned_users = '' OR FIND_IN_SET('".$arg['user_id']."', assigned_users))");
        }
        $this->db->where("is_esg_form",1);
        $res = $this->db->get("form_via_form_main_forms");
        if(!$res->num_rows() > 0){
            return array();
        }
        return $res->result();
    }
    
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
    
    // ESG complied Report Dynamic calculation
    
    public function getEsgCompliedReportColumns($form_id){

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
            
            $this->db->select("fvf_main_field_id as question_id,fvf_main_field_name as question_name,esg_report_flag,esg_answer_formula,fvf_section_id,is_hide_question");
            $this->db->where("fvf_section_id",$section->section_id);
            $this->db->where("deleted_at","0000-00-00 00:00:00");
            $this->db->order_by("order_sequence","asc");
            $res = $this->db->get("form_via_form_main_fields");
            if(!$res->num_rows() > 0){
                continue;
            }

            $questions_res = $res->result();

            $section->questions = $questions_res;
            $data_question[] = $section;

        endforeach;

        return $data_question;
    }

    //Not in use
    public function getEsgCompliedReportAudits($arg){
        
        $module_id = $this->session->userdata("is_user_logged_in")['module_id'];
        
        $section_questions = $arg['rpt_clms'];

        $data = array();

        $data_answers = array();

        foreach($section_questions as $section):

            $return_data = (object) array("section"=>$section);

            foreach($section->questions as $question):

                    $ans_object = array();

                    foreach($arg['months'] as $mkey => $month):

                        $area_filter = '';
                        if($arg['area_id']){
                            $area_filter = " AND area_id = '".$arg['area_id']."'";
                        }else if($arg['user_role'] > 2){
                            $area_filter = " AND ( area_id IN (SELECT area_id FROM user_areas WHERE user_id = '".$arg['user_id']."'))";
                        }else{
                            $area_filter = " AND (area_id IN ( SELECT department_id FROM departments WHERE FIND_IN_SET('".$module_id."',area_modules) ) )";
                        }
                        
                        $year_filter = "";
                        if($arg['type'] == 'ytd'){
                            $year_filter = " AND (DATE_FORMAT(proxy_date, '%m-%y') = '".$mkey."')";
                        }
                        if($arg['type'] == 'yoy'){
                            $year_ex = explode('-',$mkey);
                            $year_ex[0] = $year_ex[0]."-04-01";
                            $year_ex[1] = $year_ex[1]."-03-31";
                            $year_filter = " AND ( DATE(proxy_date) >= '".$year_ex[0]."' AND DATE(proxy_date) <= '".$year_ex[1]."' )";
                        }
                        
                        $audit_check = " AND fvf_main_audit_id IN (SELECT fvf_main_audit_id FROM form_via_form_main_audits WHERE fvf_main_form_id = '".$arg['form_id']."' ".$year_filter." ".$area_filter." AND deleted_at = '0000-00-00 00:00:00' )";

                        $ans_res = $this->db->query("SELECT fvf_main_ans_id,SUM(answer) as answer,fvf_main_field_id,fvf_main_audit_id FROM form_via_form_main_audit_answers WHERE fvf_main_field_id = '".$question->question_id."' ".$audit_check." AND deleted_at = '0000-00-00 00:00:00' ORDER BY created_at DESC");
                        $ans_data = $ans_res->row();

                        if(!$ans_data && !$question->is_hide_question){
                            $ans_object[] = (object) array("answer"=>"-","question_id"=>$question->question_id);
                            continue;
                        }

                        $audit_data = (object) array("fvf_main_audit_id"=>$ans_data->fvf_main_audit_id);

                        if($question->is_hide_question){
                            $audit_query = $this->db->query("SELECT fvf_main_audit_id FROM form_via_form_main_audits WHERE fvf_main_form_id = '".$arg['form_id']."' ".$area_filter." ".$year_filter." AND deleted_at = '0000-00-00 00:00:00'");
                            $audit_data = $audit_query->row();
                            if(!$audit_data){
                                $ans_object[] = (object) array("answer"=>"-","question_id"=>$question->question_id);
                                continue;
                            }
                            $ans_data = (object) array("answer"=>"","question_id"=>$question->question_id.$audit_data->fvf_main_audit_id);
                        }

                        $esg_answer_formula_new = $question->esg_answer_formula;
                        
                        if($esg_answer_formula_new){
                            
                            $pttn='@([()-/+\*])@';
                            $formula_split=preg_split( $pttn, preg_replace( '@\s@', '', $esg_answer_formula_new ), -1, PREG_SPLIT_DELIM_CAPTURE );
                            foreach($formula_split as $fsplit){
                                if(strpos($fsplit, "}") !=false){
                                    $fsplit_1 = preg_replace("@([{}])@","",$fsplit);
                                    $matched_key = array_search($fsplit_1.$audit_data->fvf_main_audit_id, array_column($data_answers, 'question_id'));
                                    $fsplit_new = $data_answers[$matched_key]->answer ?? 0;
                                    $fsplit_new = $fsplit_new == 'NA' ? 0 : $fsplit_new;
                                    if($fsplit_1 == $question->question_id){
                                        $fsplit_new = $ans_data->answer;
                                    }
                                    $esg_answer_formula_new = str_replace($fsplit,$fsplit_new,$esg_answer_formula_new);
                                }
                            }

                            //library created for string calculation
                            if($esg_answer_formula_new):
                                try {
                                    $mathCls = new Math();
                                    $answer_new = $mathCls->evaluate($esg_answer_formula_new);
                                    if(is_nan($answer_new) != true && is_infinite($answer_new) !=true){
                                        $ans_data->answer =  $answer_new;
                                    }else{
                                        $ans_data->answer = "";
                                    }
                                }catch (Exception $e) {
                                    //print error here
                                    $ans_data->answer = "";
                                }catch (Error $e) {
                                    $ans_data->answer = "";
                                }
                            endif;
                        }

                        //$ans_data->answer =  ($ans_data->answer || $ans_data->answer == 0) ? number_format($ans_data->answer,2,'.', '') : "-";

                        if($ans_data->answer || $ans_data->answer == 0){
                            if($this->isTrueFloat($ans_data->answer)) {
                                $ans_data->answer = number_format($ans_data->answer,2,'.', '');
                            }else{
                                $ans_data->answer = round($ans_data->answer);
                            }
                        }else{
                            $ans_data->answer = "-";
                        }

                        $store_arr = (object) array("answer"=>$ans_data->answer,"question_id"=>$question->question_id.$audit_data->fvf_main_audit_id);
                        $ans_object[] = $store_arr;
                        $data_answers[] = $store_arr;
                        
                    endforeach;
                    
                    $question->ans_object = $ans_object;

            endforeach;

            $data[] = $return_data;

        endforeach;
        
        /*echo "<pre>";
        print_r($data_answers);
        print_r($data);die();*/

        return $data;
    }

    public function getEsgCompliedReportAudits_New($arg){
        
        $module_id = $this->session->userdata("is_user_logged_in")['module_id'];
        
        $section_questions = $arg['rpt_clms'];

        $data = array();

        foreach($section_questions as $section):

            $return_data = (object) array("section"=>$section);

            foreach($section->questions as $question):

                    $ans_object = array();

                    foreach($arg['months'] as $mkey => $month):

                        $area_filter = '';
                        if($arg['area_id']){
                            $area_filter = " AND area_id = '".$arg['area_id']."'";
                        }else if($arg['user_role'] > 2){
                            $area_filter = " AND ( area_id IN (SELECT area_id FROM user_areas WHERE user_id = '".$arg['user_id']."'))";
                        }else{
                            $area_filter = " AND (area_id IN ( SELECT department_id FROM departments WHERE FIND_IN_SET('".$module_id."',area_modules) ) )";
                        }
                        
                        $year_filter = "";
                        if($arg['type'] == 'ytd'){
                            $year_filter = " AND (DATE_FORMAT(proxy_date, '%m-%y') = '".$mkey."')";
                        }
                        if($arg['type'] == 'yoy'){
                            $year_ex = explode('-',$mkey);
                            $year_ex[0] = $year_ex[0]."-04-01";
                            $year_ex[1] = $year_ex[1]."-03-31";
                            $year_filter = " AND ( DATE(proxy_date) >= '".$year_ex[0]."' AND DATE(proxy_date) <= '".$year_ex[1]."' )";
                        }
                        
                        $audit_check = " AND fvf_main_audit_id IN (SELECT fvf_main_audit_id FROM form_via_form_main_audits WHERE fvf_main_form_id = '".$arg['form_id']."' ".$year_filter." ".$area_filter." AND deleted_at = '0000-00-00 00:00:00' AND is_hide_inserted = 1)";

                        $ans_res = $this->db->query("SELECT fvf_main_ans_id,SUM(answer) as answer,fvf_main_field_id,fvf_main_audit_id FROM form_via_form_main_audit_answers WHERE fvf_main_field_id = '".$question->question_id."' ".$audit_check." AND deleted_at = '0000-00-00 00:00:00' ORDER BY created_at DESC");
                        $ans_data = $ans_res->row();

                        if(!$ans_data){
                            $ans_object[] = (object) array("answer"=>"-","question_id"=>$question->question_id);
                            continue;
                        }
                        
                        if( ($ans_data->answer || $ans_data->answer == 0) && $ans_data->fvf_main_ans_id){
                            if($this->isTrueFloat($ans_data->answer)) {
                                $ans_data->answer = number_format($ans_data->answer,2,'.', '');
                            }else{
                                $ans_data->answer = round($ans_data->answer);
                            }
                        }else{
                            $ans_data->answer = "-";
                        }

                        $store_arr = (object) array("answer"=>$ans_data->answer,"question_id"=>$question->question_id);
                        $ans_object[] = $store_arr;
                        
                    endforeach;
                    
                    $question->ans_object = $ans_object;

            endforeach;

            $data[] = $return_data;

        endforeach;

        return $data;
    }

    function isTrueFloat($val){
        $pattern = '/^[+-]?(\d*\.\d+([eE]?[+-]?\d+)?|\d+[eE][+-]?\d+)$/';
        return (!is_bool($val) && (is_float($val) || preg_match($pattern, trim($val))));
    }

    // Aggregate report

    public function getEsgAggregateReportColumns($module_id){ 
        // $this->db->where("fvf_main_form_id IN (SELECT fvf_main_form_id FROM form_via_form_main_forms WHERE is_esg_form = 1 AND deleted_at = '0000-00-00 00:00:00' AND module_id = '".$module_id."')");

        //@pravesh@13062024-Multiple selection of module in Tag creations
        $this->db->select('global_tag_id,is_hide_question,(SELECT global_tag_name FROM global_tags WHERE global_tag_id = form_via_form_main_fields.global_tag_id) as global_tag_name');
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->where("fvf_main_form_id IN (SELECT fvf_main_form_id FROM form_via_form_main_forms WHERE is_esg_form = 1 AND deleted_at = '0000-00-00 00:00:00' AND module_id IN (".$module_id."))");
        $this->db->where('global_tag_id !=',0);
        $this->db->group_by('global_tag_id');
        $res = $this->db->get("form_via_form_main_fields");
        if(!$res->num_rows() > 0){
            return array();
        }
        return $res->result();
    }
    
    public function getEsgAggregateReportAudits($arg){

        $data = array();
        $data_answers = array();
        
        foreach($arg['rpt_clms'] as $tag):
            
            $ans_object = array();

            foreach($arg['year_list'] as $mkey => $year):
                
                $this->db->select('fvf_main_field_id as question_id,esg_answer_formula,is_hide_question,fvf_main_form_id');
                $this->db->where("deleted_at","0000-00-00 00:00:00");
                $this->db->where('global_tag_id',$tag->global_tag_id);
                $res = $this->db->get("form_via_form_main_fields");
                if(!$res->num_rows() > 0){
                    continue;
                }

                $questions = $res->result();

                $final_answer = array();
                
                foreach($questions as $question):

                    $year_ex = explode('-',$mkey);
                    $year_ex[0] = $year_ex[0]."-04-01";
                    $year_ex[1] = $year_ex[1]."-03-31";
                    
                    $audit_check = " AND fvf_main_audit_id IN (SELECT fvf_main_audit_id FROM form_via_form_main_audits WHERE ( DATE(created_at) >= '".$year_ex[0]."' AND DATE(created_at) <= '".$year_ex[1]."') AND deleted_at = '0000-00-00 00:00:00' AND fvf_main_form_id = '".$question->fvf_main_form_id."')";

                    $ans_res = $this->db->query("SELECT fvf_main_ans_id,SUM(answer) as answer,fvf_main_field_id,fvf_main_audit_id FROM form_via_form_main_audit_answers WHERE fvf_main_field_id = '".$question->question_id."' ".$audit_check." AND deleted_at = '0000-00-00 00:00:00' ORDER BY created_at DESC");
                    $ans_data = $ans_res->row();

                    if(!$ans_data && !$question->is_hide_question){
                        $ans_data = (object) array("answer"=>"-","question_id"=>$question->question_id);
                        continue;
                    }

                    $audit_data = (object) array("fvf_main_audit_id"=>$ans_data->fvf_main_audit_id);

                    if($question->is_hide_question){
                        $audit_query = $this->db->query("SELECT fvf_main_audit_id FROM form_via_form_main_audits WHERE ( DATE(created_at) >= '".$year_ex[0]."' AND DATE(created_at) <= '".$year_ex[1]."' AND deleted_at = '0000-00-00 00:00:00') AND fvf_main_form_id = '".$question->fvf_main_form_id."'");
                        $audit_data = $audit_query->row();
                        if(!$audit_data){
                            $ans_data = (object) array("answer"=>"-","question_id"=>$question->question_id);;
                            continue;
                        }
                    }
                    
                    $esg_answer_formula_new = $question->esg_answer_formula;

                    if($esg_answer_formula_new){
                        
                        $pttn='@([()-/+\*])@';
                        $formula_split=preg_split( $pttn, preg_replace( '@\s@', '', $esg_answer_formula_new ), -1, PREG_SPLIT_DELIM_CAPTURE );
                        foreach($formula_split as $fsplit){
                            if(strpos($fsplit, "}") !=false){
                                $fsplit_1 = preg_replace("@([{}])@","",$fsplit);
                                $matched_key = array_search($fsplit_1.$audit_data->fvf_main_audit_id, array_column($data_answers, 'question_id'));
                                $fsplit_new = $data_answers[$matched_key]->answer ?? 0;
                                $fsplit_new = $fsplit_new == 'NA' ? 0 : $fsplit_new;
                                if($fsplit_1 == $question->question_id){
                                    $fsplit_new = $ans_data->answer;
                                }
                                $esg_answer_formula_new = str_replace($fsplit,$fsplit_new,$esg_answer_formula_new);
                            }
                        }

                        //library created for string calculation
                        if($esg_answer_formula_new):
                            try {
                                $mathCls = new Math();
                                $answer_new = $mathCls->evaluate($esg_answer_formula_new);
                                if(is_nan($answer_new) != true && is_infinite($answer_new) !=true){
                                    $ans_data->answer =  $answer_new;
                                }else{
                                    $ans_data->answer = "";
                                }
                            }catch (Exception $e) {
                                //print error here
                                $ans_data->answer = "";
                            }catch (Error $e) {
                                $ans_data->answer = "";
                            }
                        endif;
                    }

                    //$ans_data->answer =  ($ans_data->answer || $ans_data->answer == 0) ? number_format($ans_data->answer,2,'.', '') : "-";
                    
                    if($ans_data->answer || $ans_data->answer == 0){
                        $ans_data->answer = is_float($ans_data->answer) ? number_format($ans_data->answer,2,'.', '') : round($ans_data->answer);
                    }else{
                        $ans_data->answer = "-";
                    }

                    $final_answer[] = $ans_data->answer;

                    $store_arr = (object) array("answer"=>$ans_data->answer,"question_id"=>$question->question_id.$audit_data->fvf_main_audit_id);
                    $data_answers[] = $store_arr;

                endforeach;

                $answer_new = array_sum($final_answer) > 0 ? array_sum($final_answer) : "";

                $ans_object[] = (object) array("answer"=>$answer_new,"question_id"=>$tag->global_tag_id.$mkey);

            endforeach;
                
            $tag->ans_object = $ans_object;

            $data[] = $tag;

        endforeach;
        
        /*echo "<pre>";
        print_r($data_answers);
        print_r($data);die();*/

        return $data;
    }

    public function fetchFormAreas($arg){
        $areas = $arg['areas'] && is_string($arg['areas']) ? explode(',',$arg['areas']) : [];
        $module_id = $arg['module_id'];
        $user_id = $arg['user_id'];
        $user_role = $arg['user_role'];
        $areas = array_filter($areas);
        if(count($areas) == 0){
            return array();
        }
        $this->db->select("department_id as area_id,department_name as area_name");
        $this->db->where_in("department_id",$areas);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->where("status",0);
        if($module_id){
            $this->db->where("FIND_IN_SET('".$module_id."',area_modules) !=", 0);
        }
        if($user_role > 2){
            $this->db->where("department_id IN (SELECT area_id FROM user_areas WHERE user_id = '".$user_id."')");
        }
        $res = $this->db->get("departments");
        if(!$res->num_rows() > 0) {
            return array();
        }
        return $res->result();
    }
    
    //Yearly report
    public function getEsgCompliedReportYearly_New($arg)
    {
        $section_questions = $arg['rpt_clms'];

        $data = array();
        $data_compare = array();

        foreach($section_questions as $section):

            $return_data = (object) array("section"=>$section);

            foreach($section->questions as $question):
                
                $ans_object = array();

                foreach($arg['months'] as $mkey => $month):

                    $area_filter = '';
                    if($arg['area_id']){
                        $area_filter = " AND area_id = '".$arg['area_id']."'";
                    }else if($arg['user_role'] > 2){
                        $area_filter = " AND ( area_id IN (SELECT area_id FROM user_areas WHERE user_id = '".$arg['user_id']."'))";
                    }else{
                        $area_filter = " AND (area_id IN ( SELECT department_id FROM departments WHERE FIND_IN_SET('".$arg['module_id']."',area_modules) ) )";
                    }

                    $ans_res = $this->db->query("SELECT SUM(answer_year) as answer FROM form_via_form_report_esg_yearly WHERE fy_year = '".$mkey."' ".$area_filter." AND question_id = '".$question->question_id."'");
                    $ans_data = $ans_res->row();

                    if(!$ans_data){
                        $ans_object[] = (object) array("answer"=>"-","question_id"=>$question->question_id.$mkey,"year"=>$mkey);
                    }

                    //Calculate manually if hide question
                    if($question->is_hide_question && $question->esg_answer_formula){
                        $esg_answer_formula_new = $question->esg_answer_formula;
                        $pttn='@([()-/+\*])@';
                        $formula_split=preg_split( $pttn, preg_replace( '@\s@', '', $esg_answer_formula_new ), -1, PREG_SPLIT_DELIM_CAPTURE );
                        foreach($formula_split as $fsplit){
                            if(strpos($fsplit, "}") !=false){
                                $fsplit_1 = preg_replace("@([{}])@","",$fsplit);
                                $matched_key = array_search($fsplit_1.$mkey, array_column($data_compare, 'question_id'));
                                $fsplit_new = $data_compare[$matched_key]->answer ?? 0;
                                $fsplit_new = $fsplit_new == 'NA' ? 0 : $fsplit_new;
                                if($fsplit_1 == $question->question_id){
                                    $fsplit_new = $ans_data->answer;
                                }
                                $esg_answer_formula_new = str_replace($fsplit,$fsplit_new,$esg_answer_formula_new);
                            }
                        }
                        //library created for string calculation
                        if($esg_answer_formula_new):
                            try {
                                $mathCls = new Math();
                                $answer_new = $mathCls->evaluate($esg_answer_formula_new);
                                if(is_nan($answer_new) != true && is_infinite($answer_new) !=true){
                                    $ans_data->answer =  $answer_new;
                                }
                            }catch (Exception $e) {
                                //print error here
                                $ans_data->answer = "";
                            }catch (Error $e) {
                                $ans_data->answer = "";
                            }
                        endif;
                    }
                    //End

                    $avg_fields = array(49986);
                    if($arg['area_id'] && in_array($question->question_id,$avg_fields)):
                        $arg_c = array("area_id"=>$arg['area_id'],"year"=>$mkey,"question_id"=>$question->question_id);
                        $avg_count = $this->FormViaFormEsgMonitoringReportModel->yearlyAuditCount($arg_c);
                        $ans_data->answer = round( ( $ans_data->answer / $avg_count ),2);
                    endif;
                    if(!$arg['area_id'] && $arg['form_areas'] && in_array($question->question_id,$avg_fields)):
                        $final_emp_answer = array();
                        foreach($arg['form_areas'] as $area){
                            $area_ans_res = $this->db->query("SELECT SUM(answer_year) as answer FROM form_via_form_report_esg_yearly WHERE fy_year = '".$mkey."' AND area_id = ".$area->area_id." AND question_id = '".$question->question_id."'");
                            $area_ans_data = $area_ans_res->row();
                            $arg_c = array("area_id"=>$area->area_id,"year"=>$mkey,"question_id"=>$question->question_id);
                            $area_avg_count = $this->FormViaFormEsgMonitoringReportModel->yearlyAuditCount($arg_c);
                            $avg_emp_answer = round( ( $area_ans_data->answer / $area_avg_count ),2);
                            $final_emp_answer[] = !is_nan($avg_emp_answer) ? $avg_emp_answer : 0;
                        }
                        $ans_data->answer = array_sum($final_emp_answer);
                    endif;
                    
                    if($ans_data->answer || $ans_data->answer == 0){
                        if($this->isTrueFloat($ans_data->answer)) {
                            $ans_data->answer = number_format($ans_data->answer,2,'.', '');
                        }else{
                            $ans_data->answer = round($ans_data->answer);
                        }
                    }else{
                        $ans_data->answer = "-";
                    }
                    
                    $store_arr = (object) array("answer"=>$ans_data->answer,"question_id"=>$question->question_id.$mkey,"year"=>$mkey);
                    $ans_object[] = $store_arr;
                    $data_compare[] = $store_arr;
                    
                endforeach;
                
                $question->ans_object = $ans_object;

            endforeach;

            $data[] = $return_data;

        endforeach;

        return $data;
    }

    function yearlyQuestionAnswer($arg)
    {        
        $mkey = $arg['year'];
        $question = $arg['question'];
        $data_compare = $arg['data_compare'];
        
        $area_filter = '';
        if($arg['area_id']){
            $area_filter = " AND area_id = '".$arg['area_id']."'";
        }else if($arg['user_role'] > 2){
            $area_filter = " AND ( area_id IN (SELECT area_id FROM user_areas WHERE user_id = '".$arg['user_id']."'))";
        }else{
            $area_filter = " AND (area_id IN ( SELECT department_id FROM departments WHERE FIND_IN_SET('".$arg['module_id']."',area_modules) ) )";
        }

        $ans_res = $this->db->query("SELECT SUM(answer_year) as answer FROM form_via_form_report_esg_yearly WHERE fy_year = '".$mkey."' ".$area_filter." AND question_id = '".$question->question_id."'");
        $ans_data = $ans_res->row();

        if(!$ans_data){
            $ans_object[] = (object) array("answer"=>"-","question_id"=>$question->question_id.$mkey,"year"=>$mkey);
        }

        //Calculate manually if hide question
        if($question->is_hide_question && $question->esg_answer_formula){
            $esg_answer_formula_new = $question->esg_answer_formula;
            $pttn='@([()-/+\*])@';
            $formula_split=preg_split( $pttn, preg_replace( '@\s@', '', $esg_answer_formula_new ), -1, PREG_SPLIT_DELIM_CAPTURE );
            foreach($formula_split as $fsplit){
                if(strpos($fsplit, "}") !=false){
                    $fsplit_1 = preg_replace("@([{}])@","",$fsplit);
                    $matched_key = array_search($fsplit_1.$mkey, array_column($data_compare, 'question_id'));
                    $fsplit_new = $data_compare[$matched_key]->answer ?? 0;
                    $fsplit_new = $fsplit_new == 'NA' ? 0 : $fsplit_new;
                    if($fsplit_1 == $question->question_id){
                        $fsplit_new = $ans_data->answer;
                    }
                    $esg_answer_formula_new = str_replace($fsplit,$fsplit_new,$esg_answer_formula_new);
                }
            }
            //library created for string calculation
            if($esg_answer_formula_new):
                try {
                    $mathCls = new Math();
                    $answer_new = $mathCls->evaluate($esg_answer_formula_new);
                    if(is_nan($answer_new) != true && is_infinite($answer_new) !=true){
                        $ans_data->answer =  $answer_new;
                    }
                }catch (Exception $e) {
                    //print error here
                    $ans_data->answer = "0";
                }catch (Error $e) {
                    $ans_data->answer = "0";
                }
            endif;
        }
        //End

        $avg_fields = array(49986);
        if(in_array($question->question_id,$avg_fields)):
            $arg_c = array("area_id"=>$arg['area_id'],"year"=>$mkey,"question_id"=>$question->question_id);
            $avg_count = $this->FormViaFormEsgMonitoringReportModel->yearlyAuditCount($arg_c);
            $ans_data->answer = round( ( $ans_data->answer / $avg_count ),2);
        endif;
        
        if($ans_data->answer || $ans_data->answer == 0){
            if($this->isTrueFloat($ans_data->answer)) {
                $ans_data->answer = number_format($ans_data->answer,2,'.', '');
            }else{
                $ans_data->answer = round($ans_data->answer);
            }
        }else{
            $ans_data->answer = "-";
        }

        return (object) array("answer"=>$ans_data->answer,"question_id"=>$question->question_id.$mkey,"year"=>$mkey);
    }
    
    public function yearlyAuditCount($arg){

        $user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $module_id = $this->session->userdata("is_user_logged_in")['module_id'];
        $user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
        
        $year_ex = explode('-',$arg['year']);
        $year_ex[0] = $year_ex[0]."-04-01";
        $year_ex[1] = $year_ex[1]."-03-31";

        $area_filter = '';
        if($arg['area_id']){
            $area_filter = " AND area_id = '".$arg['area_id']."'";
        }else if($user_role > 2){
            $area_filter = " AND ( area_id IN (SELECT area_id FROM user_areas WHERE user_id = '".$user_id."'))";
        }else{
            $area_filter = " AND (area_id IN ( SELECT department_id FROM departments WHERE FIND_IN_SET('".$module_id."',area_modules) ) )";
        }
        
        $audit_check = " AND fvf_main_audit_id IN (SELECT fvf_main_audit_id FROM form_via_form_main_audits WHERE deleted_at = '0000-00-00 00:00:00' AND is_hide_inserted = 1 ".$area_filter." AND ( DATE(proxy_date) >= '".$year_ex[0]."' AND DATE(proxy_date) <= '".$year_ex[1]."'))";
        $ans_res = $this->db->query("SELECT fvf_main_ans_id,answer,fvf_main_field_id,fvf_main_audit_id FROM form_via_form_main_audit_answers WHERE fvf_main_field_id = '".$arg['question_id']."' ".$audit_check." AND deleted_at = '0000-00-00 00:00:00' ORDER BY created_at DESC");
        // echo $this->db->last_query();exit();
        return $ans_res->num_rows() ?? 0;
    }
}

?>