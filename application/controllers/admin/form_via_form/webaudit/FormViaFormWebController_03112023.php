<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class FormViaFormWebController extends CI_Controller {
    
    
    public function __construct(){
        parent::__construct();
        $this->load->model('AuditDashModel');
        $this->load->model('FormViaFormMainModel');
        $this->load->model('FormViaFormSubModel');

        //For open url vipin@01Nov2023
        $is_open_url = $this->input->get("is_open_url");
        if(empty($is_open_url)){
            $is_open_url = $this->input->post("is_open_url");
        }


        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID']) && !$is_open_url){
            redirect("login",'refresh');die();
        }
        //end
        $this->user_id = $this->session->userdata("is_user_logged_in") ['USER_ID'];
        $this->module_id = $this->session->userdata("is_user_logged_in") ['module_id'];
        $this->Authorization = $this->AuditDashModel->getUserAuthToken($this->user_id);

        //Alarm closure
        $closure_module_id = $this->input->get("closure_module_id");
        $this->module_id = $closure_module_id ? $closure_module_id : $this->module_id;

    }

    public function formViaFormMainList(){

        $form_unique_number = $this->input->get("form_unique_number");//From Scan unique number

        $module_data = $this->Sitefunction->getIdWiseData("modules","module_id",$this->module_id);
        $dashboard_style = !empty($module_data) ? $module_data->dashboard_style : 1;
        $url  = site_url()."api/v2/formviaform/mainform/list?user_id=".$this->user_id."&module_id=".$this->module_id."&form_unique_number=".$form_unique_number;
        $form_list = $this->Sitefunction->callAPI("GET",$url,"",$this->Authorization);
        $data['form_list'] = $form_list;

        $data['fvf_main_form_id'] = !empty($data['form_list']) ? $data['form_list'][0]->fvf_main_form_id : 0;
        $fvf_main_form_id = !empty($data['form_list']) ? $data['form_list'][0]->fvf_main_form_id : 0;

        /*@kiran@10-5-2023 Dynamic option for shift wise section audit (Is section show)*/
        $data['form_unique_number'] = $form_unique_number;
        if($form_unique_number && count($form_list) == 1){
            $formdata = $form_list[0];
            $urlredirect = site_url().'admin/web/formviaform/main/formfields/'.$formdata->fvf_main_form_id;
            if ($formdata->is_section_wise_audit) {
                if ($formdata->is_section_wise_audit == 1 && $formdata->is_section_show == 1) {
                    $urlredirect = site_url() . 'admin/web/formviaform/main/section/' . $formdata->fvf_main_form_id . '?fvf_main_audit_id=' . $formdata->fvf_main_audit_id.'&form_unique_number='.$form_unique_number;
                } else if ($formdata->is_section_wise_audit == 1 && $formdata->is_section_show == 0) {
                    $urlredirect = site_url() . 'admin/web/formviaform/main/formfields/' . $formdata->fvf_main_form_id . '?fvf_section_id=' . $formdata->fvf_section_id . '&fvf_main_audit_id=' . $formdata->fvf_main_audit_id.'&form_unique_number='.$form_unique_number;
                } else if ($formdata->is_section_wise_audit == 0 && $formdata->is_section_show == 1) {
                    $urlredirect = site_url() . 'admin/web/formviaform/main/section/' . $formdata->fvf_main_form_id.'?form_unique_number='.$form_unique_number;
                } else if ($formdata->is_section_wise_audit == 0 && $formdata->is_section_show == 0) {
                    $urlredirect = site_url() . 'admin/web/formviaform/main/formfields/' . $formdata->fvf_main_form_id . '?fvf_section_id=' . $formdata->fvf_section_id.'&form_unique_number='.$form_unique_number;
                }
            }
            redirect($urlredirect);
        }
        /* end */

        if($dashboard_style == 2){
            $this->load->view('form_via_form/webaudit/main/new_design/formviaform_mainform',$data);
        }else if($dashboard_style == 3){
            $fvf_section_id = $this->input->get("fvf_section_id");
            $fvf_main_audit_id = $this->input->get("fvf_main_audit_id");
            $fvf_schedule_id = $this->input->get("fvf_schedule_id");
        
            $url  = site_url()."api/v2/formviaform/mainform/questions/new/sectionwise?fvf_main_form_id=".$fvf_main_form_id."&user_id=".$this->user_id."&fvf_section_id=".$fvf_section_id."&fvf_main_audit_id=".$fvf_main_audit_id;
            $apidata = $this->Sitefunction->callAPI("GET",$url,"",$this->Authorization);

            $url  = site_url()."api/v1/checksheet/audit/task/responsibility_list?user_id=".$this->user_id."&module_id=".$this->module_id."&form_id=".$fvf_main_form_id;
            $apidata_responsbility = $this->Sitefunction->callAPI("GET",$url,"",$this->Authorization);

            /* infra */
            $other_data = $apidata->other_data;
            $form_id = $fvf_main_form_id;
            if($other_data->is_fvf_main_site){
                $url_infra = site_url()."api/v2/infra/sitelist?user_id=".$this->user_id."&id=".$form_id."&type=form_via_form_mainform";
                $sitelist = $this->Sitefunction->callAPI("GET",$url_infra,"",$this->Authorization);
                $data['sitelist'] = $sitelist;
            }
            if(!$other_data->is_fvf_main_site && $other_data->is_fvf_main_plant){
                $url_infra = site_url()."api/v2/infra/plantlist?user_id=".$this->user_id."&id=".$form_id."&type=form_via_form_mainform";
                $plantlist = $this->Sitefunction->callAPI("GET",$url_infra,"",$this->Authorization);
                $data['plantlist'] = $plantlist;
            }
            if(!$other_data->is_fvf_main_plant && $other_data->is_fvf_main_area){
                $url_infra = site_url()."api/v2/infra/arealist?user_id=".$this->user_id."&id=".$form_id."&type=form_via_form_mainform&schedule_id=".$fvf_schedule_id;
                $arealist = $this->Sitefunction->callAPI("GET",$url_infra,"",$this->Authorization);
                $data['arealist'] = $arealist;
            }
            /* end */

            $mainFormlist = $this->Sitefunction->getIdWiseData("form_via_form_main_forms","fvf_main_form_id",$fvf_main_form_id);
            $columnstyle = $mainFormlist->fvf_main_form_style == 1 ? 'col-md-12' : ($mainFormlist->fvf_main_form_style == 2 ? 'col-md-6' : 'col-md-4');
            // echo "<pre>";print_r($mainFormlist);exit();

            $moduledata = $this->Sitefunction->fetchData("modules",array("module_id"=>$this->module_id),"module_id,module_name,audit_form_style");
            // $columnstyle = $moduledata[0]->audit_form_style == 1 ? 'col-md-6' : ($moduledata[0]->audit_form_style == 2 ? 'col-md-4' : 'col-md-12'); 
            
            $data['fvf_main_form_id'] = $fvf_main_form_id;
            $data['sectionlist'] = $apidata->section_data;
            $data['other_data'] = $apidata->other_data;
            $data['responsibility_list'] = $apidata_responsbility;
            $data['is_signature'] = $apidata->other_data->is_signature;
            $data['is_section_wise_audit'] = $apidata->other_data->is_section_wise_audit;
            $data['fvf_main_audit_id'] = $fvf_main_audit_id;
            $data['fvf_section_id_audit'] = $fvf_section_id;
            $data['fvf_schedule_id'] = $fvf_schedule_id;
            $data['columnstyle'] = $columnstyle;
            $this->load->view('form_via_form/webaudit/main/formviaform_mainform_fields',$data);
        }else{
            $this->load->view('form_via_form/webaudit/main/formviaform_mainform',$data);
        }
    }
    // new design changes
    public function getFormStepField(){
        $fvf_main_form_id = $this->input->get("fvf_main_form_id");
        $fvf_section_id = $this->input->get("fvf_section_id");
        $fvf_main_audit_id = $this->input->get("fvf_main_audit_id");
        $fvf_schedule_id = $this->input->get("fvf_schedule_id");
        
        $url  = site_url()."api/v2/formviaform/mainform/questions/new/sectionwise?fvf_main_form_id=".$fvf_main_form_id."&user_id=".$this->user_id."&fvf_section_id=".$fvf_section_id."&fvf_main_audit_id=".$fvf_main_audit_id;
        $apidata = $this->Sitefunction->callAPI("GET",$url,"",$this->Authorization);

        $url  = site_url()."api/v1/checksheet/audit/task/responsibility_list?user_id=".$this->user_id."&module_id=".$this->module_id."&form_id=".$fvf_main_form_id;
        $apidata_responsbility = $this->Sitefunction->callAPI("GET",$url,"",$this->Authorization);

        /* infra */
        $other_data = $apidata->other_data;
        $form_id = $fvf_main_form_id;
        if($other_data->is_fvf_main_site){
            $url_infra = site_url()."api/v2/infra/sitelist?user_id=".$this->user_id."&id=".$form_id."&type=form_via_form_mainform";
            $sitelist = $this->Sitefunction->callAPI("GET",$url_infra,"",$this->Authorization);
            $data['sitelist'] = $sitelist;
        }
        if(!$other_data->is_fvf_main_site && $other_data->is_fvf_main_plant){
            $url_infra = site_url()."api/v2/infra/plantlist?user_id=".$this->user_id."&id=".$form_id."&type=form_via_form_mainform";
            $plantlist = $this->Sitefunction->callAPI("GET",$url_infra,"",$this->Authorization);
            $data['plantlist'] = $plantlist;
        }
        if(!$other_data->is_fvf_main_plant && $other_data->is_fvf_main_area){
            $url_infra = site_url()."api/v2/infra/arealist?user_id=".$this->user_id."&id=".$form_id."&type=form_via_form_mainform&schedule_id=".$fvf_schedule_id;
            $arealist = $this->Sitefunction->callAPI("GET",$url_infra,"",$this->Authorization);
            $data['arealist'] = $arealist;
        }
        /* end */

        $mainFormlist = $this->Sitefunction->getIdWiseData("form_via_form_main_forms","fvf_main_form_id",$fvf_main_form_id);
        $columnstyle = $mainFormlist->fvf_main_form_style == 1 ? 'col-md-12' : ($mainFormlist->fvf_main_form_style == 2 ? 'col-md-6' : 'col-md-4');
        // echo "<pre>";print_r($mainFormlist);exit();

        $moduledata = $this->Sitefunction->fetchData("modules",array("module_id"=>$this->module_id),"module_id,module_name,audit_form_style");
        // $columnstyle = $moduledata[0]->audit_form_style == 1 ? 'col-md-6' : ($moduledata[0]->audit_form_style == 2 ? 'col-md-4' : 'col-md-12'); 
        
        $data['fvf_main_form_id'] = $fvf_main_form_id;
        $data['sectionlist'] = $apidata->section_data;
        $data['other_data'] = $apidata->other_data;
        $data['responsibility_list'] = $apidata_responsbility;
        $data['is_signature'] = $apidata->other_data->is_signature;
        $data['is_section_wise_audit'] = $apidata->other_data->is_section_wise_audit;
        $data['fvf_main_audit_id'] = $fvf_main_audit_id;
        $data['fvf_section_id_audit'] = $fvf_section_id;
        $data['fvf_schedule_id'] = $fvf_schedule_id;
        $data['columnstyle'] = $columnstyle;
        // echo('<pre>');print_r($data);exit();
        $dataview_list = $this->load->view('form_via_form/webaudit/main/new_design/formviaform_mainform_fields',$data,true);
        echo ($dataview_list);
        // echo $dataview_list;exit();


    }
    public function mainformSection($fvf_main_form_id){
        $fvf_main_audit_id = $this->input->get("fvf_main_audit_id");
        $form_unique_number = $this->input->get("form_unique_number");
        $linked_mainaudit_id = $this->input->get("linked_mainaudit_id");
        $url  = site_url()."api/v2/formviaform/mainform/section/list?user_id=".$this->user_id."&fvf_main_form_id=".$fvf_main_form_id."&fvf_main_audit_id=".$fvf_main_audit_id;
        $sectionlist = $this->Sitefunction->callAPI("GET",$url,"",$this->Authorization);
        $data['sectionlist'] = $sectionlist->section_list;
        $data['fvf_main_form_id'] = $fvf_main_form_id;
        $data['fvf_main_audit_id'] = $fvf_main_audit_id;
        $data['form_unique_number'] = $form_unique_number;
        $data['linked_mainaudit_id'] = $linked_mainaudit_id;//@kiran@13-6-23
        $this->load->view('form_via_form/webaudit/main/formviaform_mainform_section',$data);
    }
    
    public function mainFormFields($fvf_main_form_id){
        // openurl vipin@01Nov2023
        $is_open_url = $this->input->get('is_open_url');
        if($is_open_url){
            $encode_url = $fvf_main_form_id;
            $fvf_main_form_id = str_replace('_', '/', $fvf_main_form_id);

            $decode_url = base64_decode($fvf_main_form_id); 
            $alldata = (explode("?",$decode_url));          
            $fvf_main_form_id = $alldata[0]; 

            $getotherdetails = (explode("&",$alldata[1])); 
            $this->user_id = (explode("=",$getotherdetails[0]))[1]; 
            $this->module_id = (explode("=",$getotherdetails[1]))[1];         
            $this->company_id = (explode("=",$getotherdetails[2]))[1];  
            $this->user_role = (explode("=",$getotherdetails[3]))[1];
            $this->Authorization = $this->AuditDashModel->getUserAuthToken($this->user_id);
            if(empty($this->Authorization)){
                $res = $this->db->select('user_id,email,company_id')->get_where('users',array('user_id' => $this->user_id))->row();
                $tokenArg = array("user_id"=>$res->user_id,"email"=>$res->email,"timestamp"=>now(),"company_id"=>$res->company_id);
                $this->load->model('User');
                $this->Authorization = $this->User->saveGenerateJwtToken($tokenArg);
            }
        }
        // end

        $fvf_section_id = $this->input->get("fvf_section_id");
        $fvf_main_audit_id = $this->input->get("fvf_main_audit_id");
        $fvf_schedule_id = $this->input->get("fvf_schedule_id");
        $location_id = $this->input->get("location_id");
        $form_unique_number = $this->input->get("form_unique_number");
        $nc_id = $this->input->get("nc_id");
        // add linked_mainaudit_id for secondary form #vipin@15may2023
        $linked_mainaudit_id = $this->input->get("linked_mainaudit_id");

        //NC form
        $data['nc_id'] = $nc_id;

        //Alarm Closure
        $alarm_notification_id = $this->input->get("alarm_notification_id");
        $alarm_type = $this->input->get("alarm_type");
        $closure_module_id = $this->input->get("closure_module_id");
        $data['alarm_notification_id'] = $alarm_notification_id;
        $data['alarm_type'] = $alarm_type;
        $data['closure_module_id'] = $closure_module_id;
        
        
        $url  = site_url()."api/v2/formviaform/mainform/questions/new/sectionwise?fvf_main_form_id=".$fvf_main_form_id."&user_id=".$this->user_id."&fvf_section_id=".$fvf_section_id."&fvf_main_audit_id=".$fvf_main_audit_id; 
        
        // echo $url; die;
        //$url  = site_url()."api/v2/formviaform/mainform/questions/new/sectionwise?fvf_main_form_id=".$fvf_main_form_id."&user_id=".$this->user_id."&fvf_main_audit_id=".$fvf_main_audit_id;
        $apidata = $this->Sitefunction->callAPI("GET",$url,"",$this->Authorization);

        // echo "<pre>"; print_r($apidata); die;
        //To Do : Comment Debugger for rendeing Api data
        $url  = site_url()."api/v1/checksheet/audit/task/responsibility_list?user_id=".$this->user_id."&module_id=".$this->module_id."&form_id=".$fvf_main_form_id;
        $apidata_responsbility = $this->Sitefunction->callAPI("GET",$url,"",$this->Authorization);

        /* infra */
        $other_data = $apidata->other_data;
        $form_id = $fvf_main_form_id;
        if($other_data->is_fvf_main_sku){
            $url_infra = site_url()."api/v2/infra/skulist?user_id=".$this->user_id."&id=".$form_id;
            $skulist = $this->Sitefunction->callAPI("GET",$url_infra,"",$this->Authorization);
            $data['skulist'] = $skulist;
        }
        if($other_data->is_fvf_main_site){
            $url_infra = site_url()."api/v2/infra/sitelist?user_id=".$this->user_id."&id=".$form_id."&type=form_via_form_mainform&schedule_id=".$fvf_schedule_id;
            $sitelist = $this->Sitefunction->callAPI("GET",$url_infra,"",$this->Authorization);
            $data['sitelist'] = $sitelist;
        }

        if(!$other_data->is_fvf_main_site && $other_data->is_fvf_main_plant){
            $url_infra = site_url()."api/v2/infra/plantlist?user_id=".$this->user_id."&id=".$form_id."&type=form_via_form_mainform&schedule_id=".$fvf_schedule_id;
            $plantlist = $this->Sitefunction->callAPI("GET",$url_infra,"",$this->Authorization);
            $data['plantlist'] = $plantlist;
        }
        if(!$other_data->is_fvf_main_plant && $other_data->is_fvf_main_area){
            $url_infra = site_url()."api/v2/infra/arealist?user_id=".$this->user_id."&id=".$form_id."&type=form_via_form_mainform&schedule_id=".$fvf_schedule_id;
            $arealist = $this->Sitefunction->callAPI("GET",$url_infra,"",$this->Authorization);
            $data['arealist'] = $arealist;
        }
        // get line data #vipin@08Aug2023
        if(!$other_data->is_fvf_main_area && $other_data->is_fvf_main_line){
            $url_infra = site_url()."api/v2/infra/linelist?user_id=".$this->user_id."&id=".$form_id."&type=form_via_form_mainform&schedule_id=".$fvf_schedule_id;
            $linelist = $this->Sitefunction->callAPI("GET",$url_infra,"",$this->Authorization);
            $data['linelist'] = $linelist;
        }

        if(!$other_data->is_fvf_main_line && $other_data->is_fvf_main_resource){
            $url_infra = site_url()."api/v2/infra/resourcelist?user_id=".$this->user_id."&id=".$form_id."&type=form_via_form_mainform&schedule_id=".$fvf_schedule_id;
            $resourcelist = $this->Sitefunction->callAPI("GET",$url_infra,"",$this->Authorization);
            $data['resourcelist'] = $resourcelist;
        }
        if(!$other_data->is_fvf_main_resource && $other_data->is_fvf_main_subresource){
            $url_infra = site_url()."api/v2/infra/subresourcelist?user_id=".$this->user_id."&id=".$form_id."&type=form_via_form_mainform&schedule_id=".$fvf_schedule_id;
            $subresourcelist = $this->Sitefunction->callAPI("GET",$url_infra,"",$this->Authorization);
            $data['subresourcelist'] = $subresourcelist;
        }
        /* end */

        $mainFormlist = $this->Sitefunction->getIdWiseData("form_via_form_main_forms","fvf_main_form_id",$fvf_main_form_id);
        $columnstyle = $mainFormlist->fvf_main_form_style == 1 ? 'col-md-12' : ($mainFormlist->fvf_main_form_style == 2 ? 'col-md-6' : 'col-md-4');

        $moduledata = $this->Sitefunction->fetchData("modules",array("module_id"=>$this->module_id),"module_id,module_name,audit_form_style");
                
        $data['fvf_main_form_id'] = $fvf_main_form_id;
        $data['sectionlist'] = $apidata->section_data;   //echo "<pre>"; print_r($apidata->section_data);die();
        $data['other_data'] = $apidata->other_data;
        $data['responsibility_list'] = $apidata_responsbility;
        $data['is_signature'] = $apidata->other_data->is_signature;
        $data['is_section_wise_audit'] = $apidata->other_data->is_section_wise_audit;
        $data['fvf_main_audit_id'] = $fvf_main_audit_id;
        $data['fvf_section_id_audit'] = $fvf_section_id;
        $data['fvf_schedule_id'] = $fvf_schedule_id;
        $data['columnstyle'] = $columnstyle;
        $data['location_id'] = $location_id;
        $data['form_unique_number'] = $form_unique_number;
        $data['linked_mainaudit_id'] = $linked_mainaudit_id;
        $data['previous_url'] = $_SERVER['HTTP_REFERER'];
        //vipin@01Nov2023
        $data['is_open_url'] = $is_open_url;
        $data['encode_url'] = $encode_url;
        //end
        //$data['image_question_data'] = ($apidata->section_data[0]->question_data[0]->fvf_main_field_type == 'MultipleImage' OR $apidata->section_data[0]->question_data[0]->fvf_main_field_type == 'no_answer_type' OR $apidata->section_data[0]->question_data[0]->image_attachment) ? $apidata->section_data[0]->question_data[0] : "";
        //@kiran@30-5-23 camera open default onpage load
        $firstQuestionData = $apidata->section_data[0]->question_data[0];
        $data['image_question_data'] = ($firstQuestionData->fvf_main_field_type == 'MultipleImage' || $firstQuestionData->image_attachment == 1) ?  $firstQuestionData : "";

        
        // echo "<pre>"; print_r($data['image_question_data']); die();
        
        $this->load->view('form_via_form/webaudit/main/formviaform_mainform_fields',$data);
    }  


    public function openUrlFormFields($fvf_main_form_id){
        
        //added
        $user_id = $this->input->get("user_id"); 
        $module_id = $this->input->get("module_id");
        $company_id = $this->input->get("company_id");
        //added

        $fvf_section_id = $this->input->get("fvf_section_id");
        $fvf_main_audit_id = $this->input->get("fvf_main_audit_id");
        $fvf_schedule_id = $this->input->get("fvf_schedule_id");
        $location_id = $this->input->get("location_id");
        $form_unique_number = $this->input->get("form_unique_number");
        $nc_id = $this->input->get("nc_id");

        //NC form
        $data['nc_id'] = $nc_id;

        //Alarm Closure
        $alarm_notification_id = $this->input->get("alarm_notification_id");
        $alarm_type = $this->input->get("alarm_type");
        $closure_module_id = $this->input->get("closure_module_id");
        $data['alarm_notification_id'] = $alarm_notification_id;
        $data['alarm_type'] = $alarm_type;
        $data['closure_module_id'] = $closure_module_id;
        
        $url  = site_url()."api/v2/formviaform/mainform/questions/new/sectionwise/openurl/new?fvf_main_form_id=".$fvf_main_form_id."&user_id=".$user_id."&fvf_section_id=".$fvf_section_id."&fvf_main_audit_id=".$fvf_main_audit_id;
        
        $apidata = $this->Sitefunction->callAPI("GET",$url,"",$this->Authorization);
        
        
        $url  = site_url()."api/v1/checksheet/audit/task/responsibility_list/openurl/new?user_id=".$user_id."&module_id=".$module_id."&form_id=".$fvf_main_form_id."&company_id=".$company_id;
        
        
        $apidata_responsbility = $this->Sitefunction->callAPI("GET",$url,"",$this->Authorization);
        
        /* infra */
        $other_data = $apidata->other_data;
        $form_id = $fvf_main_form_id;

        if($other_data->is_fvf_main_site){
            $url_infra = site_url()."api/v2/infra/sitelist?user_id=".$this->user_id."&id=".$form_id."&type=form_via_form_mainform&schedule_id=".$fvf_schedule_id;
            $sitelist = $this->Sitefunction->callAPI("GET",$url_infra,"",$this->Authorization);
            $data['sitelist'] = $sitelist;
        }
        if(!$other_data->is_fvf_main_site && $other_data->is_fvf_main_plant){
            $url_infra = site_url()."api/v2/infra/plantlist?user_id=".$this->user_id."&id=".$form_id."&type=form_via_form_mainform&schedule_id=".$fvf_schedule_id;
            $plantlist = $this->Sitefunction->callAPI("GET",$url_infra,"",$this->Authorization);
            $data['plantlist'] = $plantlist;
        }
        if(!$other_data->is_fvf_main_plant && $other_data->is_fvf_main_area){
            $url_infra = site_url()."api/v2/infra/arealist?user_id=".$this->user_id."&id=".$form_id."&type=form_via_form_mainform&schedule_id=".$fvf_schedule_id;
            $arealist = $this->Sitefunction->callAPI("GET",$url_infra,"",$this->Authorization);
            $data['arealist'] = $arealist;
        }
        if(!$other_data->is_fvf_main_area && $other_data->is_fvf_main_resource){
            $url_infra = site_url()."api/v2/infra/resourcelist?user_id=".$this->user_id."&id=".$form_id."&type=form_via_form_mainform&schedule_id=".$fvf_schedule_id;
            $resourcelist = $this->Sitefunction->callAPI("GET",$url_infra,"",$this->Authorization);
            $data['resourcelist'] = $resourcelist;
        }
        if(!$other_data->is_fvf_main_resource && $other_data->is_fvf_main_subresource){
            $url_infra = site_url()."api/v2/infra/subresourcelist?user_id=".$this->user_id."&id=".$form_id."&type=form_via_form_mainform&schedule_id=".$fvf_schedule_id;
            $subresourcelist = $this->Sitefunction->callAPI("GET",$url_infra,"",$this->Authorization);
            $data['subresourcelist'] = $subresourcelist;
        }
        /* end */

        $mainFormlist = $this->Sitefunction->getIdWiseData("form_via_form_main_forms","fvf_main_form_id",$fvf_main_form_id);
        $columnstyle = $mainFormlist->fvf_main_form_style == 1 ? 'col-md-12' : ($mainFormlist->fvf_main_form_style == 2 ? 'col-md-6' : 'col-md-4');

        $moduledata = $this->Sitefunction->fetchData("modules",array("module_id"=>$module_id),"module_id,module_name,audit_form_style");
                
        $data['fvf_main_form_id'] = $fvf_main_form_id;
        $data['sectionlist'] = $apidata->section_data;   //echo "<pre>"; print_r($apidata->section_data);die();
        $data['other_data'] = $apidata->other_data;
        $data['responsibility_list'] = $apidata_responsbility;
        $data['is_signature'] = $apidata->other_data->is_signature;
        $data['is_section_wise_audit'] = $apidata->other_data->is_section_wise_audit;
        $data['fvf_main_audit_id'] = $fvf_main_audit_id;
        $data['fvf_section_id_audit'] = $fvf_section_id;
        $data['fvf_schedule_id'] = $fvf_schedule_id;
        $data['columnstyle'] = $columnstyle;
        $data['location_id'] = $location_id;
        $data['form_unique_number'] = $form_unique_number;

        //$data['image_question_data'] = ($apidata->section_data[0]->question_data[0]->fvf_main_field_type == 'MultipleImage' OR $apidata->section_data[0]->question_data[0]->fvf_main_field_type == 'no_answer_type' OR $apidata->section_data[0]->question_data[0]->image_attachment) ? $apidata->section_data[0]->question_data[0] : "";
        //@kiran@30-5-23 camera open default onpage load
        $firstQuestionData = $apidata->section_data[0]->question_data[0];
        $data['image_question_data'] = ($firstQuestionData->fvf_main_field_type == 'MultipleImage' || $firstQuestionData->image_attachment == 1) ?  $firstQuestionData : "";

        
        //echo "<pre>";print_r($data);die();
        
        $this->load->view('form_via_form/webaudit/main/formviaform_mainform_fields_open_url',$data);
    } 
    function infraPlantlist(){
        $site_id = $this->input->get("site_id");
        $form_id = $this->input->get("form_id");
        $fvf_schedule_id = $this->input->get("fvf_schedule_id");
        if($site_id){
            $url_infra = site_url()."api/v2/infra/plantlist?user_id=".$this->user_id."&id=".$form_id."&type=form_via_form_mainform&site_id=".$site_id."&schedule_id=".$fvf_schedule_id;
            $plantlist = $this->Sitefunction->callAPI("GET",$url_infra,"",$this->Authorization);
            print_r(json_encode($plantlist));
        }
    }
    function infraArealist(){
        $plant_id = $this->input->get("plant_id");
        $form_id = $this->input->get("form_id");
        $fvf_schedule_id = $this->input->get("fvf_schedule_id");
        if($plant_id){
            $url_infra = site_url()."api/v2/infra/arealist?user_id=".$this->user_id."&id=".$form_id."&type=form_via_form_mainform&plant_id=".$plant_id."&schedule_id=".$fvf_schedule_id;
            $arealist = $this->Sitefunction->callAPI("GET",$url_infra,"",$this->Authorization);
            print_r(json_encode($arealist));
        }
    }

    /*  get line by area for form/checklist
    *   Created By: Vipin
    *   Created At: 08Aug2023
    */
    function infraLinelist(){
        $area_id = $this->input->get("area_id");
        $form_id = $this->input->get("form_id");
        $fvf_schedule_id = $this->input->get("fvf_schedule_id");
        if($area_id){
            $url_infra = site_url()."api/v2/infra/linelist?user_id=".$this->user_id."&id=".$form_id."&type=form_via_form_mainform&area_id=".$area_id."&schedule_id=".$fvf_schedule_id;
            $linelist = $this->Sitefunction->callAPI("GET",$url_infra,"",$this->Authorization);
            print_r(json_encode($linelist));
        }
    }

    /*  get resource by line for form/checklist
    *   Created By: Vipin
    *   Created At: 08Aug2023
    */
    function infraResourceLinelist(){
        $line_id = $this->input->get("line_id");
        $form_id = $this->input->get("form_id");
        $fvf_schedule_id = $this->input->get("fvf_schedule_id");
        if($line_id){
            $url_infra = site_url()."api/v2/infra/resourcelinelist?user_id=".$this->user_id."&id=".$form_id."&type=form_via_form_mainform&line_id=".$line_id."&schedule_id=".$fvf_schedule_id;
            $resourcelinelist = $this->Sitefunction->callAPI("GET",$url_infra,"",$this->Authorization);
            print_r(json_encode($resourcelinelist));
        }
    }

    function infraResourcelist(){
        $area_id = $this->input->get("area_id");
        $form_id = $this->input->get("form_id");
        $fvf_schedule_id = $this->input->get("fvf_schedule_id");
        if($area_id){
            $url_infra = site_url()."api/v2/infra/resourcelist?user_id=".$this->user_id."&id=".$form_id."&type=form_via_form_mainform&area_id=".$area_id."&schedule_id=".$fvf_schedule_id;
            $resourcelist = $this->Sitefunction->callAPI("GET",$url_infra,"",$this->Authorization);
            print_r(json_encode($resourcelist));
        }
    }
    function infraSubResourcelist(){
        $resource_id = $this->input->get("resource_id");
        $fvf_schedule_id = $this->input->get("fvf_schedule_id");
        $form_id = $this->input->get("form_id");
        if($resource_id){
            $url_infra = site_url()."api/v2/infra/subresourcelist?user_id=".$this->user_id."&id=".$form_id."&type=form_via_form_mainform&resource_id=".$resource_id."&schedule_id=".$fvf_schedule_id;
            $subresourcelist = $this->Sitefunction->callAPI("GET",$url_infra,"",$this->Authorization);
            print_r(json_encode($subresourcelist));
        }
    }

    public function mainFormAuditSuccess()
    {
        $this->load->view('form_via_form/webaudit/main/form_via_form_success');
    }

    public function mainFormAuditStore()
    {   
        //open url vipin@01Nov2023
        $is_open_url = $this->input->post('is_open_url');
        $encode_url = $this->input->post('encode_url');
        if($encode_url){
            $fvf_main_form_id = str_replace('_', '/', $encode_url);

            $decode_url = base64_decode($fvf_main_form_id); 
            $alldata = (explode("?",$decode_url));          
            $fvf_main_form_id = $alldata[0]; 
            $getotherdetails = (explode("&",$alldata[1])); 
            $this->user_id = (explode("=",$getotherdetails[0]))[1]; 
            $this->module_id = (explode("=",$getotherdetails[1]))[1];         
            $this->company_id = (explode("=",$getotherdetails[2]))[1];  
            $this->user_role = (explode("=",$getotherdetails[3]))[1];
            $this->Authorization = $this->AuditDashModel->getUserAuthToken($this->user_id);
            if(empty($this->Authorization)){
                $res = $this->db->select('user_id,email,company_id')->get_where('users',array('user_id' => $this->user_id))->row();
                $tokenArg = array("user_id"=>$res->user_id,"email"=>$res->email,"timestamp"=>now(),"company_id"=>$res->company_id);
                $this->load->model('User');
                $this->Authorization = $this->User->saveGenerateJwtToken($tokenArg);
            }
        }
        //end
        $fvf_section_id = $this->input->post("fvf_section_id"); 
        $fvf_section_name = $this->input->post("fvf_section_name");
        $fvf_main_form_id = $this->input->post("fvf_main_form_id");
        $fvf_main_field_id = $this->input->post("fvf_main_field_id");
        $fvf_main_field_name = $this->input->post("fvf_main_field_name");
        $fvf_main_field_type = $this->input->post("fvf_main_field_type");
        $answer = $this->input->post("answer"); 

        $audit_temp_image = $this->input->post("audit_temp_image");
        $is_nc_marked = $this->input->post("is_nc_marked"); 
        $nc_remark = $this->input->post("nc_remark");
        $is_rnc = $this->input->post("is_rnc");
        $answer_remark = $this->input->post("answer_remark");
        $is_improvement = $this->input->post("is_improvement");
        
        $workflow_userids = $this->input->post("workflow_userids");
        $workflow_type = $this->input->post("workflow_type");
        $workflow_target_date = $this->input->post("workflow_target_date");
        $workflow_manual_targetdate = $this->input->post("workflow_manual_targetdate");
        $workflow_manual_user_id = $this->input->post("workflow_manual_user_id");
        $workflow_ncform_id = $this->input->post('workflow_ncform_id');

        $task_responsibility_id = $this->input->post("task_responsibility_id");
        $task_target_date = $this->input->post("task_target_date");
        $auditor_signature = $this->input->post("auditor_signature");

        $opt_question_id = $this->input->post("opt_question_id");
        $opt_question_name = $this->input->post("opt_question_name");
        $answer_type = $this->input->post("answer_type");
        $option_question_answer = $this->input->post("option_question_answer");
        $option_question_answer = array_filter($option_question_answer);

        $fvf_section_id_audit = $this->input->post("fvf_section_id_audit");
        $fvf_main_audit_id = $this->input->post("fvf_main_audit_id");

        $fvf_schedule_id = $this->input->post("fvf_schedule_id");

        $is_value = $this->input->post("is_value");
        $is_value_hideq = $this->input->post("is_value_hideq");
        //add sku id #vipin@27june2023
        $sku_id = $this->input->post("sku_id");
        $site_id = $this->input->post("site_id");
        $plant_id = $this->input->post("plant_id");
        $area_id = $this->input->post("area_id");
        //add line id #vipin@08Aug2023
        $line_id = $this->input->post("line_id");
        $resource_question = $this->input->post("resource_question");
        $resource_id = $this->input->post("resource_id");
        
        $subresource_question = $this->input->post("subresource_question");
        $subresource_id = $this->input->post("subresource_id");
        $proxydate_question = $this->input->post("proxydate_question");
        $sku_question = $this->input->post("sku_question");
        $proxy_date = $this->input->post("proxy_date");
        $is_process_termination = $this->input->post("is_process_termination_val");

        //Alarm Closure
        $alarm_notification_id = $this->input->post("alarm_notification_id");
        $alarm_type = $this->input->post("alarm_type");
        $closure_module_id = $this->input->post("closure_module_id");

        $answer_number_value = $this->input->post("answer_number_value");

        $audit_duration = $this->input->post("audit_duration");

        $is_nc_hold = $this->input->post("is_nc_hold");

        $form_unique_number = $this->input->post("form_unique_number");

        $answer_image_local = $this->input->post("answer_image_local");
        $is_local_directory = $this->input->post("is_local_directory"); 
        $marked_nc_type = $this->input->post("marked_nc_type"); 
        //print_r($marked_nc_type); die; 
        $is_na = $this->input->post("is_na");

        $nc_id = $this->input->post('nc_id'); 
        //add is_secondary_audit,linked_mainaudit_id,previous_url for secondary form data submission #vipin@15may2023
        $is_secondary_audit = $this->input->post('is_secondary_audit'); 
        $linked_mainaudit_id = $this->input->post('linked_mainaudit_id'); 
        $previous_url = $this->input->post('previous_url'); 
        if(empty($is_secondary_audit)){
            $is_secondary_audit = 0;
        }

        if(empty($linked_mainaudit_id)){
            $linked_mainaudit_id = 0;
        }
        if(!$fvf_main_form_id || !$fvf_main_field_id)
        {
            redirect($_SERVER['HTTP_REFERER']);
        }
        
        $form_answer_json = array();

        foreach ($fvf_main_field_id as $key => $section_value) {
            
            $array_final = array();

            $array_final['fvf_section_id'] = $key;
            $array_final['fvf_section_name'] = $fvf_section_name[$key];
            
            $question_ar = array();

            foreach ($section_value as $keyA => $value_key) {
            
                $data_ar = array();

                foreach ($value_key as $keyQ => $value_qkey) {

                    $field_array = array(
                        "fvf_main_field_id"=>$fvf_main_field_id[$key][$keyA][$keyQ],
                        "fvf_main_field_name"=>$fvf_main_field_name[$key][$keyA][$keyQ],
                        "fvf_main_field_type"=>$fvf_main_field_type[$key][$keyA][$keyQ],
                        "answer"=>isset($answer[$key][$keyA][$keyQ]) ? $answer[$key][$keyA][$keyQ] : ""
                    );

                    //Multi Answer
                    if($fvf_main_field_type[$key][$keyA][$keyQ] == 'MultipleImage' && $answer[$key][$keyA][$keyQ]){
                        $field_array['answer'] = implode(',',$answer[$key][$keyA][$keyQ]);
                    }

                    //Multi Answer Image
                    if($audit_temp_image[$key][$keyA][$keyQ]){
                        $field_array['audit_temp_image'] = implode(',',$audit_temp_image[$key][$keyA][$keyQ]);
                    }

                    /*if($is_local_directory && $answer_image_local[$key][$keyA][$keyQ]){
                        $img_locals = array_filter($answer_image_local[$key][$keyA][$keyQ]);
                        $audit_temp_image_local = array();
                        foreach($img_locals as $img){
                            $img_ex = explode('.',$img);
                            $newPath = IMAGES_UPLOAD_DISPLAY_PATH."form_via_form/answer_images/";
                            $curr_time = strtotime(CURRENT_DATETIME);
                            $imagename = $curr_time.rand(10,50).".".$img_ex[1];
                            $newName  = $newPath.$imagename;
                            $copied = copy($img , $newName);
                            if (($copied)) {
                                $audit_temp_image_local[] = $imagename;
                                unlink($img);//Remove image from directory
                            }
                        }
                        $field_array['audit_temp_image'] = $audit_temp_image_local ?implode(',',$audit_temp_image_local) : "";
                    }*/

                    $field_array['is_nc_marked'] = isset($is_nc_marked[$key][$keyA][$keyQ]) ? $is_nc_marked[$key][$keyA][$keyQ] : 0;

                    $field_array['answer_number_value'] = "";
                    if($answer_number_value[$key][$keyA][$keyQ]){
                        $field_array['answer_number_value'] = implode(',',array_filter($answer_number_value[$key][$keyA][$keyQ]));
                    }

                    $field_array['answer_remark'] = isset($answer_remark[$key][$keyA][$keyQ]) ? $answer_remark[$key][$keyA][$keyQ] : "";

                    $field_array['is_rnc'] = isset($is_rnc[$key][$keyA][$keyQ]) ? $is_rnc[$key][$keyA][$keyQ] : 0;

                    $field_array['is_na'] = isset($is_na[$key][$keyA][$keyQ]) ? $is_na[$key][$keyA][$keyQ] : 0;

                    $field_array['is_improvement'] = isset($is_improvement[$key][$keyA][$keyQ]) ? $is_improvement[$key][$keyA][$keyQ] : 0;

                    $field_array['is_nc_hold'] = isset($is_nc_hold[$key][$keyA][$keyQ]) ? $is_nc_hold[$key][$keyA][$keyQ] : 0;

                    if($field_array['is_nc_marked']){
                        
                        $field_array['task_target_date'] = isset($task_target_date[$key][$keyA][$keyQ]) ? $task_target_date[$key][$keyA][$keyQ] : "";
                        $field_array['task_responsibility_id'] = isset($task_responsibility_id[$key][$keyA][$keyQ]) ? $task_responsibility_id[$key][$keyA][$keyQ]: "";
                        $field_array['nc_remark'] = isset($nc_remark[$key][$keyA][$keyQ]) ? $nc_remark[$key][$keyA][$keyQ] : ""; 
                        $field_array['marked_nc_type'] = isset($marked_nc_type[$key][$keyA][$keyQ]) ? $marked_nc_type[$key][$keyA][$keyQ] : 0;

                        //@kiran@11082023 - Action-new workflow
                        $field_array['workflow_type'] = isset($workflow_type[$key][$keyA][$keyQ]) ? $workflow_type[$key][$keyA][$keyQ] : 0;
                        $field_array['workflow_userids'] = "";
                        if($field_array['workflow_type']){
                            $field_array['workflow_userids'] = isset($workflow_userids[$key][$keyA][$keyQ]) ? $workflow_userids[$key][$keyA][$keyQ] : "";
                            if(isset($workflow_target_date[$key][$keyA][$keyQ]) && $workflow_target_date[$key][$keyA][$keyQ]):
                                $field_array['task_target_date'] = $workflow_target_date[$key][$keyA][$keyQ];
                            endif;
                            if(isset($workflow_manual_targetdate[$key][$keyA][$keyQ]) && $workflow_manual_targetdate[$key][$keyA][$keyQ]):
                                $field_array['task_target_date'] = $workflow_manual_targetdate[$key][$keyA][$keyQ];
                            endif;
                            if(isset($workflow_manual_user_id[$key][$keyA][$keyQ]) && $workflow_manual_user_id[$key][$keyA][$keyQ]):
                                $field_array['task_responsibility_id'] = $workflow_manual_user_id[$key][$keyA][$keyQ];
                            endif;
                            if(isset($workflow_ncform_id[$key][$keyA][$keyQ]) && $workflow_ncform_id[$key][$keyA][$keyQ]):
                                $field_array['workflow_ncform_id'] = $workflow_ncform_id[$key][$keyA][$keyQ];
                            endif;
                        }
                        if(!$field_array['workflow_userids'] && !$field_array['task_responsibility_id']):
                            $field_array['is_nc_marked'] = 0;
                        endif;
                        //End@kiran@11082023
                    }

                    $field_array['is_value'] = isset($is_value[$key][$keyA][$keyQ]) ? $is_value[$key][$keyA][$keyQ] : 0;

                    /* Hide question */
                    if(isset($option_question_answer[$key][$keyA][$keyQ]) && $option_question_answer[$key][$keyA][$keyQ]){
                        
                        $option_question_answer_pass = array();
                        $option_question_answer_new = array_filter($option_question_answer[$key][$keyA][$keyQ]);

                        foreach ($option_question_answer_new as $keyoq => $value_opq) {

                            if($value_opq){
                                $ar_add = array();
                                $ar_add['fvf_main_op_quest_answer'] = $value_opq;
                                $ar_add['fvf_main_op_quest_answer_remark'] = '';
                                $ar_add['answer_type'] = $answer_type[$key][$keyA][$keyQ][$keyoq];
                                $ar_add['opt_question_name'] = $opt_question_name[$key][$keyA][$keyQ][$keyoq];
                                $ar_add['opt_question_id'] = $opt_question_id[$key][$keyA][$keyQ][$keyoq];
                                $ar_add['is_value'] = $is_value_hideq[$key][$keyA][$keyQ][$keyoq];
                                $option_question_answer_pass[] = $ar_add;
                            }
                        }

                        $field_array['option_question_answer'] = $option_question_answer_pass;
                    }

                    /* Hide question end */
                    
                    $data_ar[] = $field_array;
                }

                $question_ar[] = $data_ar;
            }

            $array_final['question_array'] = $question_ar;

            $form_answer_json[] = $array_final;

        }
                
        $fvf_section_id_audit = $fvf_section_id_audit ? $fvf_section_id_audit : "";
        // add "proxy_date"=>$proxy_date,"proxydate_question"=>$proxydate_question, #vipin@13Apr2023 
        $post_data = array("user_id"=>$this->user_id,"module_id"=>$this->module_id,"fvf_main_form_id"=>$fvf_main_form_id,"auditor_signature_base64"=>$auditor_signature,"fvf_section_id"=>$fvf_section_id_audit,"fvf_main_audit_id"=>$fvf_main_audit_id,"fvf_schedule_id"=>$fvf_schedule_id,"sku_id"=>$sku_id,"site_id"=>$site_id,"plant_id"=>$plant_id,"area_id"=>$area_id,"line_id"=>$line_id,"resource_id"=>$resource_id,"resource_question"=>$resource_question,"form_unique_number"=>$form_unique_number,"proxy_date"=>$proxy_date,"proxydate_question"=>$proxydate_question,"sku_question"=>$sku_question,"form_answer_json"=>json_encode($form_answer_json));
        
        $post_data['subresource_id'] = $subresource_id;
        $post_data['subresource_question'] = $subresource_question;
        $post_data['proxydate_question'] = $proxydate_question;
        $post_data['sku_question'] = $sku_question;
        $post_data['is_process_termination'] = $is_process_termination;

        //Alarm Closure
        $post_data['alarm_notification_id'] = $alarm_notification_id;
        $post_data['alarm_type'] = $alarm_type;
        $post_data['module_id'] = $closure_module_id ? $closure_module_id : $this->module_id;

        //Nc form
        $post_data['nc_id'] = $nc_id;
        //End
        $post_data['is_secondary_audit'] = $is_secondary_audit;
        $post_data['linked_mainaudit_id'] = $linked_mainaudit_id;
        $post_data['is_open_url'] = $is_open_url;

        if($audit_duration){
            $post_data['audit_duration'] = time() - $audit_duration;
        }
        
        // echo "<pre>"; print_r($post_data); die;
        $url = site_url()."api/v2/formviaform/mainform/audit/insert/repeatsection";
        $api_response = $this->Sitefunction->callAPI("POST",$url,$post_data,$this->Authorization,"return_status"); 

        if($api_response && $api_response->status == "error"){
            $this->session->set_flashdata('error', $api_response->message);
            redirect($_SERVER['HTTP_REFERER']);
        }

        $api_responsedata = $api_response->Root;
        // print_r($

        if(!$api_responsedata->is_final_audited){
            if($api_responsedata->next_section_id){
                redirect("admin/web/formviaform/main/formfields/".$fvf_main_form_id."?fvf_main_audit_id=".$api_responsedata->fvf_main_audit_id."&fvf_section_id=".$api_responsedata->next_section_id."&linked_mainaudit_id=".$api_responsedata->linked_mainaudit_id);
            }
            if($api_responsedata->is_section_show):
                redirect("admin/web/formviaform/main/section/".$fvf_main_form_id."?fvf_main_audit_id=".$api_responsedata->fvf_main_audit_id."&linked_mainaudit_id=".$api_responsedata->linked_mainaudit_id);
            endif;
            redirect("admin/web/formviaform/main/auditedforms");
        }
        //vipin@01Nov2023
        if($api_responsedata->is_final_audited && $is_open_url){
            redirect('admin/web/formviaform/main/formaudit/success?is_open_url=1');
            exit;
        }
        //end

        // Alarm Closure
        if($alarm_notification_id){
            $this->session->set_flashdata('success', 'Alarm Closed Successfully');
            echo "<script>window.history.go(-2);</script>";die();
        }

        if($nc_id):
            $this->session->set_flashdata('success', 'Alarm Closed Successfully');
            echo "<script>window.history.go(-2);</script>";die();
        endif;

        $this->session->set_flashdata('success', 'Audited Submitted Successfully');

        //@kiran@16082023 - IF-block status api in background
        $this->session->set_userdata('last_auditid', $api_responsedata->fvf_main_audit_id);
        //End

        $module_data = $this->Sitefunction->fetchData("modules",array("module_id"=>$this->module_id),"selected_page_id")[0] ?? "";
        if($is_secondary_audit):
            if($api_responsedata->is_final_audited):
                $previous_url = "admin/web/formviaform/main/auditedform/detail/".$api_responsedata->linked_mainaudit_id;
            endif;
            redirect($previous_url);
        endif;    
        if($module_data && $module_data->selected_page_id == 1):
            redirect("admin/web/formviaform/main/scan-unique-number");
        // elseif($is_secondary_audit):
        //     redirect($previous_url);
        else:
            redirect("admin/web/formviaform/main/auditedforms");
        endif;
        
    }

    public function formViaFormMainAuditedForm(){
        // add offset=NA for showing 100 records #vipin@12july2023
        $url  = site_url()."api/v2/formviaform/mainform/audit/list?user_id=".$this->user_id."&module_id=".$this->module_id."&offset=NA";
        $data['audit_list'] = $this->Sitefunction->callAPI("GET",$url,"",$this->Authorization);
        $data['title_name'] = "Main form audits";
        $data['screentype'] = 'auditlist'; 
        $this->load->view('form_via_form/webaudit/main/formviaform_mainform_audits',$data);
    }
    /*  get all audited secondary form mapped with main audit id
    *   Created By: Vipin
    *   Created On: 15 May 20233
    */
    public function formViaFormSecondaryAuditedForm($fvf_main_form_id){
        $url  = site_url()."api/v2/formviaform/secondary-forms/audit-list?user_id=".$this->user_id."&fvf_main_form_id=".$fvf_main_form_id."&linked_mainaudit_id=".$_GET['linked_mainaudit_id'];
        $data['audit_list'] = $this->Sitefunction->callAPI("GET",$url,"",$this->Authorization);
        $data['title_name'] = "Secondary form audits";
        $data['screentype'] = 'auditlist'; 
        $this->load->view('form_via_form/webaudit/secondary/formviaform_secondaryform_audits',$data);
    }

    function setupModuleSession($module_id){
        if(!$this->module_id || $this->module_id != $module_id){
            $module_session = $this->session->userdata("is_user_logged_in");
            $module_data = $this->Sitefunction->fetchData("modules",array("module_id"=>$module_id),"module_id,module_name,module_type");
            if(!$module_data){
                $module_session['module_id'] = null;
                $module_session['selected_module'] = null;
                $this->session->set_userdata('is_user_logged_in' ,$module_session);
                redirect("admin/dashboard");
            }
            $module_data = $module_data[0];
            $module_session['module_id'] = $module_data->module_id;
            $module_session['module_name'] = $module_data->module_name;
            $module_session['module_type'] = $module_data->module_type;
            $module_session['selected_module'] = $module_data->module_type;
            $this->session->set_userdata('is_user_logged_in' ,$module_session);
        }
    }

    public function formViaFormMainAuditedFormDetail($fvf_main_audit_id)
    {
        $mid = $this->input->get("mid");
        $is_approvedetail = $this->input->get("is_approvedetail");
        $fvf_section_id = $this->input->get("fvf_section_id");
        $screentype = $this->input->get("screentype");
        $screentype = $screentype ? $screentype : 'activity';

        if($mid){
            $setup = $this->setupModuleSession($mid);
        }
        
        $url  = site_url()."api/v2/formviaform/mainform/audit/detail/new?user_id=".$this->user_id."&fvf_main_audit_id=".$fvf_main_audit_id."&fvf_section_id=".$fvf_section_id;
        //echo "<pre>"; print_r($url); die;
        $audit_detail = $this->Sitefunction->callAPI("GET",$url,"",$this->Authorization);
        // echo "<pre>"; print_r($audit_detail); die;
        if(!$audit_detail){
            redirect($_SERVER['HTTP_REFERER']);
        }
        //added by vipin@11may2023  // need to sort array by section sequence
        $key_values = array_column($audit_detail->audit_detail, 'order_sequence_section'); 
        array_multisort($key_values, SORT_ASC, $audit_detail->audit_detail);

        $fvf_main_form_id = $audit_detail->other_data->fvf_main_form_id;

        if($fvf_section_id):
            $refrrer_url = site_url().'admin/web/formviaform/main/section/'.$fvf_main_form_id.'?fvf_main_audit_id='.$fvf_main_audit_id;
            $audit_detail->other_data->is_approve_tab = 0;
        else:
            $refrrer_url = site_url().'admin/web/formviaform/main/auditedforms';
            $urlsub  = site_url()."api/v2/formviaform/subform/list?user_id=".$this->user_id."&fvf_main_audit_id=".$fvf_main_audit_id."&fvf_main_form_id=".$fvf_main_form_id;
            $subformlist = $this->Sitefunction->callAPI("GET",$urlsub,"",$this->Authorization);
            /*// get secondary form data #vipin@09may2023
            $urlSecondary = site_url()."api/v2/formviaform/secondary-forms?user_id=".$this->user_id."&fvf_main_audit_id=".$fvf_main_audit_id."&fvf_main_form_id=".$fvf_main_form_id;
            $secondaryFormList = $this->Sitefunction->callAPI("GET",$urlSecondary,"",$this->Authorization);*/
        endif;
        
        $data['audit_data'] = $audit_detail;
        $data['refrrer_url'] = $refrrer_url;
        $data['subformlist'] = $subformlist;
        $data['other_data'] = $audit_detail->other_data;
        $data['fvf_main_audit_id'] = $fvf_main_audit_id;
        $data['screentype'] = $screentype;
        $data['is_action_tab_selected'] = $mid ? "yes" : null;
        $data['is_approve_tab_selected'] = $is_approvedetail ? "yes" : null;
        //echo "<pre>"; print_r($data); die; 
        $this->load->view('form_via_form/webaudit/main/formviaform_mainform_audit_detail',$data);
    }

    public function formviaformTodoList(){
        $url  = site_url()."api/v2/formviaform/mainform/audit/todo/list?user_id=".$this->user_id."&module_id=".$this->module_id;
        $data['audit_list'] = $this->Sitefunction->callAPI("GET",$url,"",$this->Authorization);
        $data['title_name'] = "Todo list main form";
        $data['screentype'] = 'todolist';
        $this->load->view('form_via_form/webaudit/main/formviaform_mainform_audits',$data);
    }
    public function formviaformTaskList(){
        $url  = site_url()."api/v2/formviaform/task/list?user_id=".$this->user_id."&module_id=".$this->module_id;
        $data['audit_list'] = $this->Sitefunction->callAPI("GET",$url,"",$this->Authorization);
        $data['title_name'] = "Task list main form";
        $data['screentype'] = 'tasklist';
        $this->load->view('form_via_form/webaudit/task/formviaform_mainform_tasklist',$data);
    }
    /*  get all form related to module for filter
    *   for task to me view
    *   Created By: Vipin
    *   Created At: 01 june 2023
    */
    public function formviaformTaskListNew(){

        $url  = site_url()."api/v2/formviaform/tasklist/filter/forms?user_id=".$this->user_id."&module_id=".$this->module_id;
        $data['form_list'] = $this->Sitefunction->callAPI("GET",$url,"",$this->Authorization);
        $data['title_name'] = "Task list main form";
        $data['screentype'] = 'tasklist';
        $this->load->view('form_via_form/webaudit/task/formviaform_mainform_tasklist_new',$data);
    }

    /*  get data of NC Raised with filter of form and its type
    *   
    *   Created By: Vipin
    *   Created At: 01 june 2023
    */
    public function formviaformTaskListFilterNew(){
        $draw = $_POST['draw'];
        $form_id_type = $this->input->get('form_id');
        $status = $this->input->get('status');
        $row = $_POST['start'];
        $form_id_type_arr  = explode('-', $form_id_type);
        $form_id = $form_id_type_arr[0];
        $type = $form_id_type_arr[1];
        $url  = site_url()."api/v2/formviaform/tasklist/new?user_id=".$this->user_id."&module_id=".$this->module_id."&form_id=".$form_id."&filter_status=".$status."&is_totaltask=1&offset=".$row."&form_type=".$type;
        $taskToMeData = $this->Sitefunction->callAPI("GET",$url,"",$this->Authorization,'1');
       
        $data  = array();
        // print_r($taskToMeData);
        // exit;
        // $resp['data'] = array();
        foreach ($taskToMeData->Root as  $value) {
            if($type == 1){
                $url = site_url()."admin/web/formviaform/main/auditedform/detail/".$value->fvf_main_audit_id."?screentype=tasktome";
            }
            if($type == 2){
                https://dev.dfos.co/app/admin/web/formviaform/sub/auditedform/detail/70692?fvf_sub_form_id=1247&fvf_sub_audit_id=7276
                $url = site_url()."admin/web/formviaform/sub/auditedform/detail/".$value->fvf_main_audit_id."?fvf_sub_form_id=".$form_id."&fvf_sub_audit_id=".$value->fvf_sub_audit_id;
            }
            $data[] = array(
                'auditId'=>"<a href='".$url."' class='btn btn-light-primary font-weight-bold'>".$value->fvf_main_audit_id."</a>",
                'auditDate'=>$value->created_at,
                'formName'=>$value->form_name,
                'auditedBy'=>$value->audited_by,
                'answer'=>'',
                'answerImage'=>'',
                'status' =>$value->task_status_name
           );
       }
       // add pending task #vipin@10Oct2023
        $response = array(
            "draw" => intval($draw),
            "iTotalRecords" => empty($taskToMeData->total_taskcount)?0:$taskToMeData->total_taskcount,
            "iTotalDisplayRecords" => empty($taskToMeData->total_taskcount)?0:$taskToMeData->total_taskcount,
            "aaData" => $data,
            "pending_task" => $taskToMeData->total_pending_taskcount
        );

        echo json_encode($response);

       // echo json_encode($resp);

       //  $url  = site_url()."api/v2/formviaform/task/list?user_id=".$this->user_id."&module_id=".$this->module_id;
       //  $data['audit_list'] = $this->Sitefunction->callAPI("GET",$url,"",$this->Authorization);
       //  $data['title_name'] = "Task list main form";
       //  $data['screentype'] = 'tasklist';
       //  $this->load->view('form_via_form/webaudit/task/formviaform_mainform_tasklist_new',$data);
    }


    /*-------------------------------------------------------------- */

    public function subFormFields($fvf_sub_form_id)
    {
        $fvf_main_audit_id = $this->input->get("fvf_main_audit_id");
        $fvf_main_form_id = $this->input->get("fvf_main_form_id");

        $url  = site_url()."api/v2/formviaform/subform/questions?fvf_sub_form_id=".$fvf_sub_form_id ."&user_id=".$this->user_id."&fvf_main_audit_id=".$fvf_main_audit_id."&fvf_main_form_id=".$fvf_main_form_id;
        //echo $url; die;
        $question_data = $this->Sitefunction->callAPI("GET",$url,"",$this->Authorization);
        
        $url  = site_url()."api/v1/checksheet/audit/task/responsibility_list?user_id=".$this->user_id."&module_id=".$this->module_id;
        $apidata_responsbility = $this->Sitefunction->callAPI("GET",$url,"",$this->Authorization);

        $subformdata = $this->Sitefunction->getIdWiseData("form_via_form_sub_forms","fvf_sub_form_id",$fvf_sub_form_id);

        $moduledata = $this->Sitefunction->fetchData("modules",array("module_id"=>$this->module_id),"module_id,module_name,audit_form_style");
        $columnstyle = $moduledata[0]->audit_form_style == 1 ? 'col-md-6' : ($moduledata[0]->audit_form_style == 2 ? 'col-md-4' : 'col-md-12'); 

        $subformdata->fvf_main_audit_id = $fvf_main_audit_id;
        $data['question_data'] = $question_data;
        $data['other_data'] = $subformdata;
        $data['responsibility_list'] = $apidata_responsbility;
        $data['columnstyle'] = $columnstyle ?? 0;
        //echo "<pre>"; print_r($data); die;
        $this->load->view('form_via_form/webaudit/sub/formviaform_subform_fields',$data);
    }

    public function subFormAuditStore()
    {
        

        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])){
            redirect("/login");
        }

        $user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $module_id = $this->session->userdata("is_user_logged_in")['module_id'];

        $fvf_main_form_id = $this->input->post("fvf_main_form_id");
        $fvf_main_audit_id = $this->input->post("fvf_main_audit_id");
        $fvf_sub_form_id = $this->input->post("fvf_sub_form_id");
        $fvf_sub_field_id = $this->input->post("fvf_sub_field_id");
        $fvf_sub_field_name = $this->input->post("fvf_sub_field_name");
        $fvf_sub_field_type = $this->input->post("fvf_sub_field_type");
        $answer = $this->input->post("answer");
    
        $audit_temp_image = $this->input->post("audit_temp_image");
        $is_nc_marked = $this->input->post("is_nc_marked");
        $nc_remark = $this->input->post("nc_remark");
        $is_rnc = $this->input->post("is_rnc");
        $answer_remark = $this->input->post("answer_remark");
        $is_improvement = $this->input->post("is_improvement");
        $workflow_userids = $this->input->post("workflow_userids");
        $workflow_type = $this->input->post("workflow_type");

        $task_responsibility_id = $this->input->post("task_responsibility_id");
        $task_target_date = $this->input->post("task_target_date");
        $workflow_target_date = $this->input->post("workflow_target_date");
        $auditor_signature = $this->input->post("auditor_signature");

        $opt_question_id = $this->input->post("opt_question_id");
        $opt_question_name = $this->input->post("opt_question_name");
        $answer_type = $this->input->post("answer_type");
        $option_question_answer = $this->input->post("option_question_answer");
        $option_question_answer = array_filter($option_question_answer);

        $is_value = $this->input->post("is_value");
        $is_value_hideq = $this->input->post("is_value_hideq");

        if(!$fvf_sub_form_id || !$fvf_sub_field_id || !$answer){
            redirect($_SERVER['HTTP_REFERER']);
        }
        // echo "<pre>";print_r($this->input->post());exit;
        $form_answer_json = array();

        foreach ($fvf_sub_field_id as $keyA => $value_id) {
            
            $value_id = array_values(array_filter($value_id));
            
            foreach ($value_id as $keyB => $value) {
                
                $field_array = array();
                // $field_array['csrf_token'] = $this->security->get_csrf_hash();

                if($answer[$value]){
                    $answer[$value] = array_values(array_filter($answer[$value]));
                }
                if($fvf_sub_field_id[$value]){
                    $fvf_sub_field_id[$value] = array_values(array_filter($fvf_sub_field_id[$value]));
                }
                if($audit_temp_image[$value]){
                    $audit_temp_image[$value] = array_values(array_filter($audit_temp_image[$value]));
                }

                $field_array['fvf_sub_field_id'] = $fvf_sub_field_id[$value][$keyB];
                $field_array['fvf_sub_field_name'] = $fvf_sub_field_name[$value][$keyB];
                $field_array['fvf_sub_field_type'] = $fvf_sub_field_type[$value][$keyB];
                $field_array['answer'] = $answer[$value][$keyB];
                if(empty($field_array['answer'])){
                    $field_array['answer'] = $answer[$value];
                }
                $field_array['audit_temp_image'] = isset($audit_temp_image[$value][$keyB]) ? $audit_temp_image[$value][$keyB] : '';
                $field_array['is_nc_marked'] = isset($is_nc_marked[$value][$keyB]) ? $is_nc_marked[$value][$keyB] : 0;
                $field_array['answer_remark'] = isset($answer_remark[$value][$keyB]) ? $answer_remark[$value][$keyB] : "";
                $field_array['is_rnc'] = isset($is_rnc[$value][$keyB]) ? $is_rnc[$value][$keyB] : 0;
                $field_array['is_improvement'] = isset($is_improvement[$value][$keyB]) ? $is_improvement[$value][$keyB] : 0;
                if($field_array['is_nc_marked']){
                    if($task_responsibility_id[$value]){
                        $task_responsibility_id[$value] = array_values(array_filter($task_responsibility_id[$value]));
                    }
                    if($task_target_date[$value]){
                        $task_target_date[$value] = array_values(array_filter($task_target_date[$value]));
                    }
                    if($nc_remark[$value]){
                        $nc_remark[$value] = array_values(array_filter($nc_remark[$value]));
                    }
                    $field_array['task_target_date'] = isset($task_target_date[$value][$keyB]) ? $task_target_date[$value][$keyB] : "";
                    $field_array['task_responsibility_id'] = isset($task_responsibility_id[$value][$keyB]) ? $task_responsibility_id[$value][$keyB] : "";
                    $field_array['nc_remark'] = isset($nc_remark[$value][$keyB]) ? $nc_remark[$value][$keyB] : "";
                }
                $field_array['is_value'] = isset($is_value[$value][$keyB]) ? $is_value[$value][$keyB] : 0;

                //Hide question
                if(isset($option_question_answer[$value][$keyB]) && $option_question_answer[$value][$keyB]):
                    $option_question_answer_pass = array();
                    $option_question_answer_new = array_filter($option_question_answer[$value][$keyB]);
                    foreach ($option_question_answer_new as $keyoq => $value_opq) {
                        if($value_opq){
                            $ar_add = array();
                            $ar_add['fvf_sub_op_quest_answer'] = $value_opq;
                            $ar_add['fvf_sub_op_quest_answer_remark'] = '';
                            $ar_add['answer_type'] = $answer_type[$value][$keyB][$keyoq];
                            $ar_add['opt_question_name'] = $opt_question_name[$value][$keyB][$keyoq];
                            $ar_add['opt_question_id'] = $opt_question_id[$value][$keyB][$keyoq];
                            $ar_add['is_value'] = $is_value_hideq[$value][$keyB][$keyoq];
                            $option_question_answer_pass[] = $ar_add;
                        }
                    }
                    $field_array['option_question_answer'] = $option_question_answer_pass;
                endif;
                //Hide question end

                $form_answer_json[] = $field_array;
            }
        }
        
        $post_data = array("user_id"=>$user_id,"module_id"=>$module_id,"fvf_sub_form_id"=>$fvf_sub_form_id,"fvf_main_audit_id"=>$fvf_main_audit_id,"auditor_signature_base64"=>$auditor_signature,"form_answer_json"=>json_encode($form_answer_json)); 

        //echo "<pre>"; print_r($form_answer_json); die; 
        $csrf_token = $this->security->get_csrf_hash();
        $post_data['csrf_token'] = $csrf_token; 

        $Authorization = $this->AuditDashModel->getUserAuthToken($user_id);
        $url = site_url()."api/v2/formviaform/subform/audit/insert";

        $api_response = $this->Sitefunction->callAPI("POST",$url,$post_data,$Authorization,"return_status");
         // echo "<pre>";print_r($api_response);exit;
        
        if($api_response && $api_response->status == "error"){
            $this->session->set_flashdata('error', $api_response->message);
            redirect($_SERVER['HTTP_REFERER']);
        }
        
        $api_responsedata = $api_response->Root;

        $this->session->set_flashdata('success', 'Audited Submitted Successfully');
        redirect("admin/web/formviaform/main/auditedform/detail/".$fvf_main_audit_id,'refresh');
    }
     


    public function formViaFormSubAuditedFormDetail($fvf_main_audit_id)
    {
        $fvf_sub_form_id = $this->input->get("fvf_sub_form_id");
        $fvf_sub_audit_id = $this->input->get("fvf_sub_audit_id");
        
        $url  = site_url()."api/v2/formviaform/subform/audit/detail/new/stepwise?user_id=".$this->user_id."&fvf_sub_form_id=".$fvf_sub_form_id."&fvf_main_audit_id=".$fvf_main_audit_id."&fvf_sub_audit_id=".$fvf_sub_audit_id;  


        $audit_detail = $this->Sitefunction->callAPI("GET",$url,"",$this->Authorization);
        if(!$audit_detail){
            redirect($_SERVER['HTTP_REFERER']);
        }
        
        $audit_detail = $audit_detail[0];
                
        $data['audit_data'] = $audit_detail->audit_data;
        $data['other_data'] = (object) array(
            "is_action_tab"=>$audit_detail->is_action_tab,
            "is_approve_tab"=>$audit_detail->is_approve_tab,
            "audit_status_name"=>$audit_detail->audit_status_name,
            "task_status_name"=>$audit_detail->task_status_name,
            "audited_by"=>$audit_detail->audited_by,
            "audited_date"=>$audit_detail->created_at
        );
        $data['fvf_sub_audit_id'] = $fvf_sub_audit_id;



        //echo "<pre>"; print_r($data); die;
        $this->load->view('form_via_form/webaudit/sub/formviaform_subform_audit_detail',$data);
    }

    public function tempImageUpload()
    {
        $date = $this->input->post('date');

        if($_FILES['answer_image']['name'] !='')
        {
            $audit_image = '';
            if($_FILES['answer_image'] && $_FILES['answer_image'] !=''){
                $tmpfile = $_FILES['answer_image']['tmp_name'];
                $filename = basename($_FILES['answer_image']['name']);
                $answer_image = curl_file_create($tmpfile, $_FILES['answer_image']['type'], $filename);
            }
            
            $url = site_url()."api/v2/formviaform/tempimage/upload";
            $post_data = array("user_id"=>$this->user_id,"audit_temp_image"=>$answer_image,"date"=>$date);
            $api_response = $this->Sitefunction->callAPI("POST",$url,$post_data,$this->Authorization);
            $api_response->csrf_token = $this->security->get_csrf_hash();
            print_r(json_encode($api_response));die();
        } 
    }
    




    public function tempOpenImageUpload()
    {
        if($_FILES['answer_image']['name'] !='')
        {
            $audit_image = '';
            if($_FILES['answer_image'] && $_FILES['answer_image'] !=''){
                $tmpfile = $_FILES['answer_image']['tmp_name'];
                $filename = basename($_FILES['answer_image']['name']);
                $answer_image = curl_file_create($tmpfile, $_FILES['answer_image']['type'], $filename);
            }
            
            $url = site_url()."api/v2/formviaform/tempimage/upload";
            $post_data = array("user_id"=>$this->user_id,"audit_temp_image"=>$answer_image);
            $api_response = $this->Sitefunction->callAPI("POST",$url,$post_data,$this->Authorization);
            $api_response->csrf_token = $this->security->get_csrf_hash();
            print_r(json_encode($api_response));die();
        } 
    }


    public function tempFileUpload()
    {
        // echo "<pre>";print_r($_FILES['answer_attachment']);exit;
        if($_FILES['answer_attachment']['name']){
            $answer_attachment = '';
            if($_FILES['answer_attachment'] && $_FILES['answer_attachment'] !=''){
                $tmpfile = $_FILES['answer_attachment']['tmp_name'];
                $filename = basename($_FILES['answer_attachment']['name']);
                $answer_attachment = curl_file_create($tmpfile, $_FILES['answer_attachment']['type'], $filename);
            }
            $url = site_url()."api/v2/formviaform/tempfile/upload";
            $post_data = array("user_id"=>$this->user_id,"audit_temp_file"=>$answer_attachment);
            $api_response = $this->Sitefunction->callAPI("POST",$url,$post_data,$this->Authorization);
            $api_response->csrf_token = $this->security->get_csrf_hash();
            print_r(json_encode($api_response));die();
        }
    }

    /* Approval flow*/

    public function formViaFormMainAuditedFormApproval(){
        $url  = site_url()."api/v2/approval/list?user_id=".$this->user_id."&module_id=".$this->module_id;
        $data['audit_list'] = $this->Sitefunction->callAPI("GET",$url,"",$this->Authorization);
        $this->load->view('form_via_form/webaudit/approval/formviaform_mainform_audits_approval',$data);
    }

    public function formViaFormMainAuditedFormDetailApproval($fvf_main_audit_id)
    {
        /*$auditordata = $this->FormViaFormMainModel->getMainAuditDetailWeb($fvf_main_audit_id);
        $url  = site_url()."api/v2/formviaform/mainform/audit/detail?user_id=".$this->user_id."&fvf_main_audit_id=".$fvf_main_audit_id;
        $audit_data = $this->Sitefunction->callAPI("GET",$url,"",$this->Authorization);

        $data['audit_data'] = $audit_data;
        $data['auditordata'] = $auditordata;
        $data['fvf_main_audit_id'] = $fvf_main_audit_id;

        $this->load->view('form_via_form/webaudit/approval/formviaform_mainform_audit_detail_approval',$data);*/

        $mid = $this->input->get("mid");
        $is_approvedetail = $this->input->get("is_approvedetail");

        if($mid){
            $setup = $this->setupModuleSession($mid);
        }
        
        $url  = site_url()."api/v2/formviaform/mainform/audit/detail/new?user_id=".$this->user_id."&fvf_main_audit_id=".$fvf_main_audit_id;
        $audit_detail = $this->Sitefunction->callAPI("GET",$url,"",$this->Authorization);
        
        if(!$audit_detail){
            redirect($_SERVER['HTTP_REFERER']);
        }

        $fvf_main_form_id = $audit_detail->other_data->fvf_main_form_id;
        
        $urlsub  = site_url()."api/v2/formviaform/subform/list?user_id=".$this->user_id."&fvf_main_audit_id=".$fvf_main_audit_id."&fvf_main_form_id=".$fvf_main_form_id;
        $subformlist = $this->Sitefunction->callAPI("GET",$urlsub,"",$this->Authorization);
        
        $data['audit_data'] = $audit_detail;
        $data['subformlist'] = $subformlist;
        $data['other_data'] = $audit_detail->other_data;
        $data['fvf_main_audit_id'] = $fvf_main_audit_id;
        $data['is_action_tab_selected'] = $mid ? "yes" : null;
        $data['is_approve_tab_selected'] = $is_approvedetail ? "yes" : null;
        //echo "<pre>"; print_r($data); die;
        $this->load->view('form_via_form/webaudit/approval/formviaform_mainform_audit_detail_approval',$data);

    }

    public function formViaFormMainAuditedFormApprovalStore()
    {
        $fvf_main_audit_id = $this->input->post("fvf_main_audit_id");
        $approver_remark = $this->input->post("approver_remark");
        $btn_approve = $this->input->post("btn_approve");
        $btn_reject = $this->input->post("btn_reject");
        
        $approve_status = '';
        if($btn_approve){
            $approve_status = 1;
        }
        if($btn_reject){
            $approve_status = 2;
        }

        if(!$this->user_id || !$fvf_main_audit_id || !$approve_status){
            redirect($_SERVER['HTTP_REFERER']);
        }

        $post_data = array("user_id"=>$this->user_id,"fvf_main_audit_id"=>$fvf_main_audit_id,"approve_status"=>$approve_status,"approver_remark"=>$approver_remark);
        
        $url = site_url()."api/v2/formviaform/mainform/approval/submit";
        $api_response = $this->Sitefunction->callAPI("POST",$url,$post_data,$this->Authorization);
        
        if(!$api_response){
            $this->session->set_flashdata('error', 'Something went wrong.');
            redirect($_SERVER['HTTP_REFERER']);
        }
        
        $this->session->set_flashdata('success', 'Submitted Successfully');
        redirect($_SERVER['HTTP_REFERER']);    
    }

    public function formViaFormSubAuditedFormApprovalStore()
    {
        $fvf_sub_audit_id = $this->input->post("fvf_sub_audit_id");
        $approver_remark = $this->input->post("approver_remark");
        $btn_approve = $this->input->post("btn_approve");
        $btn_reject = $this->input->post("btn_reject");
        
        $approve_status = '';
        if($btn_approve){
            $approve_status = 1;
        }
        if($btn_reject){
            $approve_status = 2;
        }

        if(!$this->user_id || !$fvf_sub_audit_id || !$approve_status){
            redirect($_SERVER['HTTP_REFERER']);
        }
        
        $post_data = array("user_id"=>$this->user_id,"fvf_sub_audit_id"=>$fvf_sub_audit_id,"approve_status"=>$approve_status,"approver_remark"=>$approver_remark);
        $url = site_url()."api/v2/formviaform/subform/approval/submit";
        $api_response = $this->Sitefunction->callAPI("POST",$url,$post_data,$this->Authorization);
        
        if(!$api_response){
            $this->session->set_flashdata('error', 'Something went wrong.');
            redirect($_SERVER['HTTP_REFERER']);
        }
        
        $this->session->set_flashdata('success', 'Submitted Successfully');
        redirect($_SERVER['HTTP_REFERER']);   
    }

    public function formviaformTaskInsert()
    {   
        
        $audit_id = $this->input->post("audit_id");
        $id = $this->input->post("id");//fvf_main_ans_id
        $task_remark = $this->input->post("task_remark");
        $form_type = $this->input->post("form_type");
        $task_completion_date = $this->input->post("task_completion_date");

        $task_completion_image = '';
        if($_FILES['task_completion_image'] && $_FILES['task_completion_image']['name'] !=''){
            $valid_img = $this->Sitefunction->uploadFileExtensionValidity($_FILES['task_completion_image']['name'],'image');
            if($valid_img){
                $tmpfile = $_FILES['task_completion_image']['tmp_name'];
                $filename = basename($_FILES['task_completion_image']['name']);
                $task_completion_image = curl_file_create($tmpfile, $_FILES['task_completion_image']['type'], $filename);
            }
        }

        $post_data = array("id"=>$id,"user_id"=>$this->user_id,"form_type"=>$form_type,"task_remark"=>$task_remark,"task_completion_date"=>$task_completion_date,"task_completion_image"=>$task_completion_image);
        $url  = site_url()."api/v2/formviaform/task/submit";
        $api_response = $this->Sitefunction->callAPI("POST",$url,$post_data,$this->Authorization);

        if(!$api_response){
            $this->session->set_flashdata('error', 'Something went wrong.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $this->session->set_flashdata('success', 'Task Completed Successfully');
        redirect($_SERVER['HTTP_REFERER']);
    }

    public function formviaformTaskAccept()
    {   
        $audit_id = $this->input->post("audit_id");
        $id = $this->input->post("id");//fvf_main_ans_id
        $form_type = $this->input->post("form_type");

        $post_data = array("id"=>$id,"user_id"=>$this->user_id,"form_type"=>$form_type);
        $url  = site_url()."api/v2/formviaform/task/accept/submit";
        $api_response = $this->Sitefunction->callAPI("POST",$url,$post_data,$this->Authorization);

        if(!$api_response){
            $this->session->set_flashdata('error', 'Something went wrong.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $this->session->set_flashdata('success', 'Task Completed Successfully');
        redirect($_SERVER['HTTP_REFERER']);
    }
    
    public function formViaFormSchedule_21092023(){
        $data['current_date'] = date("Y-m-d");
        $this->load->view('form_via_form/webaudit/schedule/formviaform_schedule',$data);
    }
    public function formViaFormSchedule(){
        $data['current_date'] = date("Y-m-d");
        $this->load->view('form_via_form/webaudit/schedule/formviaform_schedule_new',$data);
    }
    public function formViaFormScheduleFilter(){
        $date = $this->input->get("date");
        $offset = $this->input->get("offset");
        $date = $date ? date("Y-m-d",strtotime($date)) : date("Y-m-d");
        if(date("m") == date("m",strtotime($date))){
            $date = date("Y-m-d");
        }
        
        $url  = site_url()."api/v2/formviaform/schedule/list?user_id=".$this->user_id."&module_id=".$this->module_id."&date=".$date."&offset=".$offset;
        $schedulelist = $this->Sitefunction->callAPI("GET",$url,"",$this->Authorization);
        print_r(json_encode($schedulelist));
    }
    
    /* BY EXCEL*/
    public function auditMainFormByExcel()
    {   
        $fvf_main_form_id = $this->input->post("fvf_main_form_id");

        if(!isset($_FILES["audit_excel_file"]["name"])) {
            $this->session->set_flashdata('error', 'Please select excel file.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $path = $_FILES["audit_excel_file"]["tmp_name"];

        $this->load->library("excel");
        $object = PHPExcel_IOFactory::load($path);

        $form_answer_json = array();

        foreach($object->getWorksheetIterator() as $worksheet)
        {
            $highestRow = $worksheet->getHighestRow();
            $highestColumn = $worksheet->getHighestColumn();
            
            for($row=2; $row<=$highestRow; $row++)
            {
                $question_name = $worksheet->getCellByColumnAndRow(0, $row)->getValue();
                $answer = $worksheet->getCellByColumnAndRow(1, $row)->getValue();
                $question_data = $this->FormViaFormMainModel->getDataFromQuestionName($fvf_main_form_id,$question_name);

                if($question_data && $question_data->fvf_main_form_id == $fvf_main_form_id){
                    $field_array = array();
                    $field_array['fvf_main_field_id'] = $question_data->fvf_main_field_id;
                    $field_array['fvf_main_field_name'] = $question_name;
                    $field_array['fvf_main_field_type'] = $question_data->fvf_main_field_type;
                    $field_array['answer'] = $answer;
                    $field_array['audit_temp_image'] = '';
                    $field_array['fvf_main_field_option_id'] = 0;
                    $field_array['is_nc_marked'] = 0;
                    $field_array['nc_remark'] = "";
                    $form_answer_json[] = $field_array;
                }
            }
        }
        
        if(!$form_answer_json){
            $this->session->set_flashdata('error', 'Not a valid excel file.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $post_data = array("user_id"=>$this->user_id,"module_id"=>$this->module_id,"fvf_main_form_id"=>$fvf_main_form_id,"form_answer_json"=>json_encode($form_answer_json));
        $url = site_url()."api/v2/formviaform/mainform/audit/insert";

        $api_response = $this->Sitefunction->callAPI("POST",$url,$post_data,$this->Authorization);

        if(!$api_response){
            $this->session->set_flashdata('error', 'Something went wrong.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $this->session->set_flashdata('success', 'Audited Successfully');
        redirect("admin/web/formviaform/main/auditedforms");
    }

    public function auditSubFormByExcel()
    {
        $fvf_main_form_id = $this->input->post("fvf_main_form_id");
        $fvf_sub_form_id = $this->input->post("fvf_sub_form_id");
        $fvf_main_audit_id = $this->input->post("fvf_main_audit_id");

        if(!isset($_FILES["audit_excel_file"]["name"]) || !$fvf_main_form_id || !$fvf_main_audit_id) {
            $this->session->set_flashdata('error', 'Please select excel file.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $path = $_FILES["audit_excel_file"]["tmp_name"];

        $this->load->library("excel");
        $object = PHPExcel_IOFactory::load($path);

        $form_answer_json = array();

        foreach($object->getWorksheetIterator() as $worksheet)
        {
            $highestRow = $worksheet->getHighestRow();
            $highestColumn = $worksheet->getHighestColumn();
            
            for($row=2; $row<=$highestRow; $row++)
            {
                $question_name = $worksheet->getCellByColumnAndRow(0, $row)->getValue();
                $answer = $worksheet->getCellByColumnAndRow(1, $row)->getValue();
                $question_data = $this->FormViaFormSubModel->getDataFromQuestionName($fvf_sub_form_id,$question_name);
                
                if($question_data && $question_data->fvf_sub_form_id == $fvf_sub_form_id){
                    $field_array = array();
                    $field_array['fvf_sub_field_id'] = $question_data->fvf_sub_field_id;
                    $field_array['fvf_sub_field_name'] = $question_name;
                    $field_array['fvf_sub_field_type'] = $question_data->fvf_sub_field_type;
                    $field_array['answer'] = $answer;
                    $field_array['audit_temp_image'] = '';
                    $field_array['fvf_sub_field_option_id'] = 0;
                    $field_array['is_nc_marked'] = 0;
                    $field_array['nc_remark'] = "";
                    $form_answer_json[] = $field_array;
                }
            }
        }

        if(!$form_answer_json){
            $this->session->set_flashdata('error', 'Not a valid excel file.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $post_data = array("user_id"=>$this->user_id,"module_id"=>$this->module_id,"fvf_main_audit_id"=>$fvf_main_audit_id,"fvf_sub_form_id"=>$fvf_sub_form_id,"form_answer_json"=>json_encode($form_answer_json));

        $url = site_url()."api/v2/formviaform/subform/audit/insert";

        $api_response = $this->Sitefunction->callAPI("POST",$url,$post_data,$this->Authorization);

        if(!$api_response){
            $this->session->set_flashdata('error', 'Something went wrong.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $this->session->set_flashdata('success', 'Audited Successfully');
        redirect("admin/web/formviaform/main/auditedform/detail/".$fvf_main_audit_id);
    }

    public function findMaterialQty(){
        $material_id = $this->input->get("material_id");
        if($material_id){
            $url  = site_url()."api/v2/material/availableQty?user_id=".$this->user_id."&material_id=".$material_id;
            $data = $this->Sitefunction->callAPI("GET",$url,"",$this->Authorization);
            echo $data ? $data->available_qty : "";
        }
    }

    public function hideQueAutoAnswer(){
        
        $question_id = $this->input->get('question_id');
        $drpAnswer = $this->input->get('drpAnswer');
        $drpAnswerId = $this->input->get('drpAnswerId');

        if(!$question_id || !$drpAnswer){
            return;
        }
        
        $apiData = file_get_contents('https://dev.techfiles.ai/arrayObject.php');
        if(!$apiData){
            return;
        }
        
        $decodeApidata = json_decode($apiData);
        $answerId = array_search($drpAnswer, array_column($decodeApidata, 'ingredients'));
        $data = $decodeApidata[$answerId];

        if(!$data){
            return;
        }

        $batchNoQuestion = $this->db->query("SELECT opt_question_id,opt_question_name FROM form_via_form_main_fields_opt_questions WHERE question_id  = '".$question_id."' AND option_id = '".$drpAnswerId."' AND opt_question_name LIKE 'Batch No'");
        $batchNoQuestionData = $batchNoQuestion->num_rows() > 0 ? $batchNoQuestion->row() : "";

        $expdateQuestion = $this->db->query("SELECT opt_question_id,opt_question_name FROM form_via_form_main_fields_opt_questions WHERE question_id  = '".$question_id."' AND option_id = '".$drpAnswerId."' AND opt_question_name LIKE 'Expiry Date'");
        $expdateQuestionData = $expdateQuestion->num_rows() > 0 ? $expdateQuestion->row() : "";

        $weightQuestion = $this->db->query("SELECT opt_question_id,opt_question_name FROM form_via_form_main_fields_opt_questions WHERE question_id  = '".$question_id."' AND option_id = '".$drpAnswerId."' AND opt_question_name LIKE '%Weight%'");
        $weightQuestionData = $weightQuestion->num_rows() > 0 ? $weightQuestion->row() : "";

        $temperatureQuestion = $this->db->query("SELECT opt_question_id,opt_question_name FROM form_via_form_main_fields_opt_questions WHERE question_id  = '".$question_id."' AND option_id = '".$drpAnswerId."' AND opt_question_name LIKE '%temperature%'");
        $temperatureQuestionData = $temperatureQuestion->num_rows() > 0 ? $temperatureQuestion->row() : "";

        $data->batchNoId = $batchNoQuestionData->opt_question_id ?? '';
        $data->expDateId = $expdateQuestionData->opt_question_id ?? '';
        $data->expiry_date = $data->expiry_date ? date('m/d/Y',strtotime($data->expiry_date)) : '';
        $data->weightId = $weightQuestionData->opt_question_id ?? '';
        $data->temperatureId = $temperatureQuestionData->opt_question_id ?? '';
        
        print_r(json_encode($data));
    }

    public function scheduleRemarkStore()
    {
        $fvf_schedule_id = $this->input->post('fvf_schedule_id');
        $schedule_user_remark = $this->input->post('schedule_user_remark');
        if($fvf_schedule_id && $schedule_user_remark){
            $post_data = array("user_id"=>$this->user_id,"fvf_schedule_id"=>$fvf_schedule_id,"schedule_user_remark"=>$schedule_user_remark);
            $url = site_url()."api/v2/formviaform/schedule/remarkstore";
            $api_response = $this->Sitefunction->callAPI("POST",$url,$post_data,$this->Authorization);
            redirect($_SERVER['HTTP_REFERER']);
        }
        
        redirect($_SERVER['HTTP_REFERER']);
    }

    public function subformAudits($fvf_main_audit_id,$fvf_sub_form_id){
        $url  = site_url()."api/v3/formviaform/subform/audit/list?user_id=".$this->user_id."&fvf_sub_form_id=".$fvf_sub_form_id."&fvf_main_audit_id=".$fvf_main_audit_id;
        $audit_data = $this->Sitefunction->callAPI("GET",$url,"",$this->Authorization);
        // echo "<pre>";print_r($audit_data);exit();
        if(!$audit_data){
            redirect($_SERVER['HTTP_REFERER']);
        }
        $data['audit_list'] = $audit_data->audit_list;
        $data['fvf_main_audit_id'] = $fvf_main_audit_id;
        $this->load->view('form_via_form/webaudit/sub/formviaform_subform_audits',$data);
    }

    public function questionInfoWeb(){
        $fvf_main_field_id = $this->input->get("question_id");
        if($fvf_main_field_id){
            $url  = site_url()."api/v2/formviaform/mainform/question-info?user_id=".$this->user_id."&fvf_main_field_id=".$fvf_main_field_id;
            $data = $this->Sitefunction->callAPI("GET",$url,"",$this->Authorization);
            echo json_encode($data);
        }
    }

    /* Answer Edit */
    public function auditEditView(){
        $fvf_main_ans_id = $this->input->get("fvf_main_ans_id");
        if($fvf_main_ans_id){
            $url  = site_url()."api/v2/formviaform/mainform/answer-data-view?user_id=".$this->user_id."&fvf_main_ans_id=".$fvf_main_ans_id;
            $audit_data = $this->Sitefunction->callAPI("GET",$url,"",$this->Authorization); 
            $data['audit_data'] = $audit_data;
            $url_responsbility  = site_url()."api/v1/checksheet/audit/task/responsibility_list?user_id=".$this->user_id."&module_id=".$this->module_id."&form_id=".$fvf_main_form_id;
            $data['apidata_responsbility'] = $this->Sitefunction->callAPI("GET",$url_responsbility,"",$this->Authorization);
            $workflow_data = false;
            if($audit_data->is_nc_marked):
                $post_data = array("answer"=>$audit_data->answer,"user_id"=>$audit_data->user_id,"fvf_main_form_id"=>$audit_data->fvf_main_form_id,"fvf_main_field_id"=>$audit_data->fvf_main_field_id,"fvf_main_field_option_id"=>$audit_data->fvf_main_field_option_id);
                $url = site_url()."api/v2/formviaform/find-action-workflow";
                $api_response = $this->Sitefunction->callAPI("POST",$url,$post_data,$this->Authorization);
                $workflow_data = $api_response ? $api_response : false;
            endif;
            $data['workflow_data'] = $workflow_data;
            $this->load->view('form_via_form/webaudit/main/formviaform_mainform_audit_edit',$data);
        }
    }
    public function auditEditStore(){

        // echo "<pre>"; print_r($_POST); die; 
        $fvf_main_ans_id = $this->input->post("fvf_main_ans_id");
        $answer = $this->input->post("answer");
        //#vipin@15may2023
        // $answer_image = $this->input->post("answer_image");
        $answer_image = $this->input->post("audit_temp_image");
        //end #vipin@15may2023
        $answer_remark = $this->input->post("answer_remark");
        $is_nc_marked = $this->input->post("is_nc_marked");
        $is_na = $this->input->post("is_na");
        $task_responsibility_id = $this->input->post("task_responsibility_id");
        $task_responsibility_id_workflow = $this->input->post('task_responsibility_id_workflow');
        $task_target_date = $this->input->post("task_target_date");
        $is_value = $this->input->post("is_value");

        $workflow_type = $this->input->post("workflow_type");
        $workflow_userids = $this->input->post("workflow_userids");
        $workflow_ncform_id = $this->input->post("workflow_ncform_id");
                
        if(!$fvf_main_ans_id || (!$answer && $answer != 0)){
            $this->session->set_flashdata('error', 'Please complete all fields.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        if($task_responsibility_id_workflow){
            $task_responsibility_id = $task_responsibility_id_workflow;
        }

        $post_data = array("user_id"=>$this->user_id,"fvf_main_ans_id"=>$fvf_main_ans_id,"answer"=>$answer,"is_value"=>$is_value,"task_responsibility_id"=>$task_responsibility_id,"is_nc_marked"=>$is_nc_marked,"is_na"=>$is_na,"task_target_date"=> $task_target_date,'answer_remark'=>$answer_remark,"answer_image"=> $answer_image,"workflow_type"=>$workflow_type,"workflow_userids"=>$workflow_userids,"workflow_ncform_id"=>$workflow_ncform_id);
        $url = site_url()."api/v2/formviaform/mainform/answer-data-store";
        $api_response = $this->Sitefunction->callAPI("POST",$url,$post_data,$this->Authorization);
        redirect($_SERVER['HTTP_REFERER']);
    }
    /* end */

    /* Clone audit */
    public function cloneAuditView($fvf_main_audit_id,$fvf_main_form_id){
        
        $url  = site_url()."api/v2/formviaform/mainform/questions/new/sectionwise?fvf_main_form_id=".$fvf_main_form_id."&user_id=".$this->user_id."&fvf_main_audit_id=".$fvf_main_audit_id."&is_clone_icon=1";
        $apidata = $this->Sitefunction->callAPI("GET",$url,"",$this->Authorization);

        $url  = site_url()."api/v1/checksheet/audit/task/responsibility_list?user_id=".$this->user_id."&module_id=".$this->module_id."&form_id=".$fvf_main_form_id;
        $apidata_responsbility = $this->Sitefunction->callAPI("GET",$url,"",$this->Authorization);

        /* infra */
        $other_data = $apidata->other_data;
        $form_id = $fvf_main_form_id;
        if($other_data->is_fvf_main_site){
            $url_infra = site_url()."api/v2/infra/sitelist?user_id=".$this->user_id."&id=".$form_id."&type=form_via_form_mainform";
            $sitelist = $this->Sitefunction->callAPI("GET",$url_infra,"",$this->Authorization);
            $data['sitelist'] = $sitelist;
        }
        if(!$other_data->is_fvf_main_site && $other_data->is_fvf_main_plant){
            $url_infra = site_url()."api/v2/infra/plantlist?user_id=".$this->user_id."&id=".$form_id."&type=form_via_form_mainform";
            $plantlist = $this->Sitefunction->callAPI("GET",$url_infra,"",$this->Authorization);
            $data['plantlist'] = $plantlist;
        }
        if(!$other_data->is_fvf_main_plant && $other_data->is_fvf_main_area){
            $url_infra = site_url()."api/v2/infra/arealist?user_id=".$this->user_id."&id=".$form_id."&type=form_via_form_mainform&schedule_id=".$fvf_schedule_id;
            $arealist = $this->Sitefunction->callAPI("GET",$url_infra,"",$this->Authorization);
            $data['arealist'] = $arealist;
        }
        if(!$other_data->is_fvf_main_area && $other_data->is_fvf_main_resource){
            $url_infra = site_url()."api/v2/infra/resourcelist?user_id=".$this->user_id."&id=".$form_id."&type=form_via_form_mainform&schedule_id=".$fvf_schedule_id;
            $resourcelist = $this->Sitefunction->callAPI("GET",$url_infra,"",$this->Authorization);
            $data['resourcelist'] = $resourcelist;
        }
        if(!$other_data->is_fvf_main_resource && $other_data->is_fvf_main_subresource){
            $url_infra = site_url()."api/v2/infra/subresourcelist?user_id=".$this->user_id."&id=".$form_id."&type=form_via_form_mainform&schedule_id=".$fvf_schedule_id;
            $subresourcelist = $this->Sitefunction->callAPI("GET",$url_infra,"",$this->Authorization);
            $data['subresourcelist'] = $subresourcelist;
        }
        /* end */

        $mainform_data = $this->Sitefunction->fetchData("form_via_form_main_forms",array("fvf_main_form_id"=>$fvf_main_form_id),"fvf_main_form_style")[0] ?? "";
        $columnstyle = $mainform_data->fvf_main_form_style == 1 ? 'col-md-12' : ($mainform_data->fvf_main_form_style == 2 ? 'col-md-6' : 'col-md-4');

        $data['fvf_main_form_id'] = $fvf_main_form_id;
        $data['sectionlist'] = $apidata->section_data;
        $data['other_data'] = $apidata->other_data;
        $data['responsibility_list'] = $apidata_responsbility;
        $data['is_signature'] = $apidata->other_data->is_signature;
        $data['columnstyle'] = $columnstyle;
        $data['audit_data'] = $apidata->other_data->audit_data;

        //echo "<pre>";print_r($apidata);die();

        $this->load->view("form_via_form/webaudit/main/formviaform_mainform_audit_clone",$data);
    }
    /* end */

    public function formviaformTaskRelease()
    {   
        $id = $this->input->post("id");//fvf_main_ans_id

        $post_data = array("id"=>$id,"user_id"=>$this->user_id);
        $url  = site_url()."api/v2/formviaform/task/release/submit";
        $api_response = $this->Sitefunction->callAPI("POST",$url,$post_data,$this->Authorization);
        
        if(!$api_response){
            $this->session->set_flashdata('error', 'Something went wrong.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $this->session->set_flashdata('success', 'Task Released Successfully');
        redirect($_SERVER['HTTP_REFERER']);
    }

    public function scanUniqueNumberView(){
        $this->load->view("form_via_form/webaudit/main/formviaform_mainform_scan_unique_number");
    }

    public function scanUniqueNumberSubmit(){

        $form_unique_number = $this->input->post("form_unique_number");
        
        //@kiran Functionlity changed just redirect to form list page : 11-04-2023
        if($form_unique_number){
            redirect("admin/web/formviaform/main/formlist?form_unique_number=".$form_unique_number);
            return true;
        }

        $post_data = array("form_unique_number"=>$form_unique_number,"user_id"=>$this->user_id,"module_id"=>$this->module_id);
        $url  = site_url()."api/v2/formviaform/main/formdata-unique-number";
        $api_response = $this->Sitefunction->callAPI("POST",$url,$post_data,$this->Authorization);

        if(!$api_response){
            $this->session->set_flashdata('error', 'Record not found.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $url = 'admin/web/formviaform/main/formfields/'.$api_response->fvf_main_form_id.'?form_unique_number='.$form_unique_number;
        
        if($api_response->is_section_wise_audit && $api_response->fvf_section_id):
            $url .= "&fvf_section_id=".$api_response->fvf_section_id;
        endif;

        redirect($url);
    }

    public function ncApproveStore()
    {
        $fvf_main_ans_id = $this->input->post("fvf_main_ans_id");
        $nc_approver_remark = $this->input->post("nc_approver_remark");
        $nc_approve_status = $this->input->post("nc_approve_status");

        if(!$nc_approve_status || !$fvf_main_ans_id){
            redirect($_SERVER['HTTP_REFERER']);
        }

        $post_data = array("fvf_main_ans_id"=>$fvf_main_ans_id,"nc_approve_status"=>$nc_approve_status,"nc_approver_remark"=>$nc_approver_remark,"user_id"=>$this->user_id);
        $url  = site_url()."api/v2/formviaform/task/nc-approve-submit";
        $api_response = $this->Sitefunction->callAPI("POST",$url,$post_data,$this->Authorization,"return_status");

        if($api_response && $api_response->status == "error"){
            $this->session->set_flashdata('error', $api_response->message);
            redirect($_SERVER['HTTP_REFERER']);
        }

        $this->session->set_flashdata('success', $api_response->message);
        redirect($_SERVER['HTTP_REFERER']);
    }

    public function fnCheckDirectoryImages(){
        $local_directory_path = $this->input->get("local_directory_path");
        $directory_path = $local_directory_path."\/";
        $directory_images = $this->Sitefunction->getDirectoryImages($directory_path);
        print_r(json_encode($directory_images));
    }
    
    public function materialqtyApproveStore(){

        $fvf_main_ans_id = $this->input->post("fvf_main_ans_id");
        $is_approved = $this->input->post("is_approved");

        if(!$fvf_main_ans_id){
            redirect($_SERVER['HTTP_REFERER']);
        }

        $post_data = array("fvf_main_ans_id"=>$fvf_main_ans_id,"is_approved"=>$is_approved,"user_id"=>$this->user_id);
        $url  = site_url()."api/v2/formviaform/material-qty-approve";
        $api_response = $this->Sitefunction->callAPI("POST",$url,$post_data,$this->Authorization,"return_status");

        if($api_response && $api_response->status == "error"){
            $this->session->set_flashdata('error', $api_response->message);
            redirect($_SERVER['HTTP_REFERER']);
        }

        $this->session->set_flashdata('success', $api_response->message);
        redirect($_SERVER['HTTP_REFERER']);
    }
    
    public function subFormFieldsAudit($fvf_sub_form_id)
    {
        $fvf_main_audit_id = $this->input->get("fvf_main_audit_id");
        $fvf_main_form_id = $this->input->get("fvf_main_form_id");
    
        $url  = site_url()."api/v2/formviaform/subform/questions?fvf_sub_form_id=".$fvf_sub_form_id ."&user_id=".$this->user_id."&fvf_main_audit_id=".$fvf_main_audit_id."&fvf_main_form_id=".$fvf_main_form_id;
        //echo $url; die;
        $question_data = $this->Sitefunction->callAPI("GET",$url,"",$this->Authorization);
        
        $url  = site_url()."api/v1/checksheet/audit/task/responsibility_list?user_id=".$this->user_id."&module_id=".$this->module_id;
        $apidata_responsbility = $this->Sitefunction->callAPI("GET",$url,"",$this->Authorization);

        $subformdata = $this->Sitefunction->getIdWiseData("form_via_form_sub_forms","fvf_sub_form_id",$fvf_sub_form_id);

        $moduledata = $this->Sitefunction->fetchData("modules",array("module_id"=>$this->module_id),"module_id,module_name,audit_form_style");
        $columnstyle = $moduledata[0]->audit_form_style == 1 ? 'col-md-6' : ($moduledata[0]->audit_form_style == 2 ? 'col-md-4' : 'col-md-12'); 

        $subformdata->fvf_main_audit_id = $fvf_main_audit_id;
        $data['question_data'] = $question_data;
        $data['other_data'] = $subformdata;
        $data['responsibility_list'] = $apidata_responsbility;
        $data['columnstyle'] = $columnstyle ?? 0;
        $data['question_id'] = $this->input->get("question_id");
        //echo "<pre>"; print_r($data); die;
        $this->load->view('form_via_form/webaudit/sub/subform_audit_fields',$data);
    }
    

     public function subFormStoreAudit()
    {
        

        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])){
            redirect("/login");
        }

        $user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $module_id = $this->session->userdata("is_user_logged_in")['module_id'];

        $fvf_main_form_id = $this->input->post("fvf_main_form_id");
        $fvf_main_audit_id = $this->input->post("fvf_main_audit_id");
        $fvf_sub_form_id = $this->input->post("fvf_sub_form_id");
        $fvf_sub_field_id = $this->input->post("fvf_sub_field_id");
        $fvf_sub_field_name = $this->input->post("fvf_sub_field_name");
        $question_id = $this->input->post("question_id");

        $fvf_sub_field_type = $this->input->post("fvf_sub_field_type");
        $answer = $this->input->post("answer");

        $audit_temp_image = $this->input->post("audit_temp_image");
        $is_nc_marked = $this->input->post("is_nc_marked");
        $nc_remark = $this->input->post("nc_remark");
        $is_rnc = $this->input->post("is_rnc");
        $answer_remark = $this->input->post("answer_remark");
        $is_improvement = $this->input->post("is_improvement");
        $workflow_userids = $this->input->post("workflow_userids");
        $workflow_type = $this->input->post("workflow_type");

        $task_responsibility_id = $this->input->post("task_responsibility_id");
        $task_target_date = $this->input->post("task_target_date");
        $workflow_target_date = $this->input->post("workflow_target_date");
        $auditor_signature = $this->input->post("auditor_signature");

        $opt_question_id = $this->input->post("opt_question_id");
        $opt_question_name = $this->input->post("opt_question_name");
        $answer_type = $this->input->post("answer_type");
        $option_question_answer = $this->input->post("option_question_answer");
        $option_question_answer = array_filter($option_question_answer);

        $is_value = $this->input->post("is_value");
        $is_value_hideq = $this->input->post("is_value_hideq");

        if(!$fvf_sub_form_id || !$fvf_sub_field_id || !$answer){
            redirect($_SERVER['HTTP_REFERER']);
        }
        // echo "<pre>";print_r($this->input->post());exit;
        $form_answer_json = array();

        foreach ($fvf_sub_field_id as $keyA => $value_id) {
            
            $value_id = array_values(array_filter($value_id));
            
            foreach ($value_id as $keyB => $value) {
                
                $field_array = array();
                // $field_array['csrf_token'] = $this->security->get_csrf_hash();

                if($answer[$value]){
                    $answer[$value] = array_values(array_filter($answer[$value]));
                }
                if($fvf_sub_field_id[$value]){
                    $fvf_sub_field_id[$value] = array_values(array_filter($fvf_sub_field_id[$value]));
                }
                if($audit_temp_image[$value]){
                    $audit_temp_image[$value] = array_values(array_filter($audit_temp_image[$value]));
                }

                $field_array['fvf_sub_field_id'] = $fvf_sub_field_id[$value][$keyB];
                $field_array['fvf_sub_field_name'] = $fvf_sub_field_name[$value][$keyB];
                $field_array['fvf_sub_field_type'] = $fvf_sub_field_type[$value][$keyB];
                $field_array['answer'] = $answer[$value][$keyB];
                if(empty($field_array['answer'])){
                    $field_array['answer'] = $answer[$value];
                }
                $field_array['audit_temp_image'] = isset($audit_temp_image[$value][$keyB]) ? $audit_temp_image[$value][$keyB] : '';
                $field_array['is_nc_marked'] = isset($is_nc_marked[$value][$keyB]) ? $is_nc_marked[$value][$keyB] : 0;
                $field_array['answer_remark'] = isset($answer_remark[$value][$keyB]) ? $answer_remark[$value][$keyB] : "";
                $field_array['is_rnc'] = isset($is_rnc[$value][$keyB]) ? $is_rnc[$value][$keyB] : 0;
                $field_array['is_improvement'] = isset($is_improvement[$value][$keyB]) ? $is_improvement[$value][$keyB] : 0;
                if($field_array['is_nc_marked']){
                    if($task_responsibility_id[$value]){
                        $task_responsibility_id[$value] = array_values(array_filter($task_responsibility_id[$value]));
                    }
                    if($task_target_date[$value]){
                        $task_target_date[$value] = array_values(array_filter($task_target_date[$value]));
                    }
                    if($nc_remark[$value]){
                        $nc_remark[$value] = array_values(array_filter($nc_remark[$value]));
                    }
                    $field_array['task_target_date'] = isset($task_target_date[$value][$keyB]) ? $task_target_date[$value][$keyB] : "";
                    $field_array['task_responsibility_id'] = isset($task_responsibility_id[$value][$keyB]) ? $task_responsibility_id[$value][$keyB] : "";
                    $field_array['nc_remark'] = isset($nc_remark[$value][$keyB]) ? $nc_remark[$value][$keyB] : "";
                }
                $field_array['is_value'] = isset($is_value[$value][$keyB]) ? $is_value[$value][$keyB] : 0;

                //Hide question
                if(isset($option_question_answer[$value][$keyB]) && $option_question_answer[$value][$keyB]):
                    $option_question_answer_pass = array();
                    $option_question_answer_new = array_filter($option_question_answer[$value][$keyB]);
                    foreach ($option_question_answer_new as $keyoq => $value_opq) {
                        if($value_opq){
                            $ar_add = array();
                            $ar_add['fvf_sub_op_quest_answer'] = $value_opq;
                            $ar_add['fvf_sub_op_quest_answer_remark'] = '';
                            $ar_add['answer_type'] = $answer_type[$value][$keyB][$keyoq];
                            $ar_add['opt_question_name'] = $opt_question_name[$value][$keyB][$keyoq];
                            $ar_add['opt_question_id'] = $opt_question_id[$value][$keyB][$keyoq];
                            $ar_add['is_value'] = $is_value_hideq[$value][$keyB][$keyoq];
                            $option_question_answer_pass[] = $ar_add;
                        }
                    }
                    $field_array['option_question_answer'] = $option_question_answer_pass;
                endif;
                //Hide question end

                $form_answer_json[] = $field_array;
            }
        }
        
        $post_data = array("user_id"=>$user_id,"module_id"=>$module_id,"fvf_sub_form_id"=>$fvf_sub_form_id,"fvf_main_audit_id"=>$fvf_main_audit_id,"auditor_signature_base64"=>$auditor_signature,"form_answer_json"=>json_encode($form_answer_json)); 

        //echo "<pre>"; print_r($form_answer_json); die; 
        $csrf_token = $this->security->get_csrf_hash();
        $post_data['csrf_token'] = $csrf_token; 
        


        $Authorization = $this->AuditDashModel->getUserAuthToken($user_id);
        $url = site_url()."api/v2/formviaform/subform/audit/insert";

        $api_response = $this->Sitefunction->callAPI("POST",$url,$post_data,$Authorization,"return_status");
        //echo "<pre>";print_r($api_response);exit;

        if($api_response && $api_response->status == "error"){
            $this->session->set_flashdata('error', $api_response->message);
            redirect($_SERVER['HTTP_REFERER']);
        }
        
        $api_responsedata = $api_response->Root;
       
        

        $check_subaudited = $this->db->query("SELECT fvf_sub_audit_id FROM form_via_form_sub_audits WHERE fvf_main_audit_id = '".$fvf_main_audit_id."' AND fvf_sub_form_id = '".$fvf_sub_form_id."'");
        $fvf_sub_audit_id = $check_subaudited->result()[0]->fvf_sub_audit_id;
       
        $inserted_subaudit_id = $api_responsedata->fvf_sub_audit_id; 
        $this->db->where('fvf_sub_audit_id', $inserted_subaudit_id);
        $detail_data = $this->db->update('form_via_form_sub_audits', array('nc_id' => $question_id)); 

        
        $this->session->set_flashdata('success', 'Audited Submitted Successfully');
        redirect("admin/web/formviaform/sub/audited/form/detail/".$fvf_main_audit_id.'?fvf_sub_form_id='.$fvf_sub_form_id.'&fvf_sub_audit_id='.$fvf_sub_audit_id,'refresh');
    }
    


    public function formViaFormSubAuditFormDetail() {

        $fvf_sub_form_id = $this->input->get("fvf_sub_form_id");
        $fvf_sub_audit_id = $this->input->get("fvf_sub_audit_id");  
        
        $url  = site_url()."api/v2/formviaform/subform/audit/detail/new/stepwise?user_id=".$this->user_id."&fvf_sub_form_id=".$fvf_sub_form_id."&fvf_main_audit_id=".$fvf_main_audit_id."&fvf_sub_audit_id=".$fvf_sub_audit_id;  

        
        $audit_detail = $this->Sitefunction->callAPI("GET",$url,"",$this->Authorization); 
        if(!$audit_detail){
            redirect($_SERVER['HTTP_REFERER']);
        }
        
        $audit_detail = $audit_detail[0];
                
        $data['audit_data'] = $audit_detail->audit_data;
        $data['other_data'] = (object) array(
            "is_action_tab"=>$audit_detail->is_action_tab,
            "is_approve_tab"=>$audit_detail->is_approve_tab,
            "audit_status_name"=>$audit_detail->audit_status_name,
            "task_status_name"=>$audit_detail->task_status_name,
            "audited_by"=>$audit_detail->audited_by,
            "audited_date"=>$audit_detail->created_at
        );
        $data['fvf_sub_audit_id'] = $fvf_sub_audit_id;
        $data['fvf_sub_form_id'] = $fvf_sub_form_id;
        $check_subaudited = $this->db->query("SELECT fvf_main_audit_id FROM form_via_form_sub_audits WHERE fvf_sub_form_id = '".$fvf_sub_form_id."' AND fvf_sub_audit_id = '".$fvf_sub_audit_id."'");

        $data['fvf_main_audit_id'] = $check_subaudited->result()[0]->fvf_main_audit_id;
        //echo "<pre>"; print_r($data); die;
        $this->load->view('form_via_form/webaudit/sub/subform_nc_closure_audit_detail',$data);
    }
    public function areaNcUsers(){
        $area_id = $this->input->get('area_id');
        $form_id = $this->input->get('form_id');
        if(!$area_id || !$form_id){
            return false;
        }
        $url  = site_url()."api/v1/checksheet/audit/task/responsibility_list?user_id=".$this->user_id."&module_id=".$this->module_id."&form_id=".$form_id."&area_id=".$area_id;
        $apidata_responsbility = $this->Sitefunction->callAPI("GET",$url,"",$this->Authorization);
        print_r(json_encode($apidata_responsbility));
    }

    /*@kiran@13072023 - Activity screen pagination*/
    public function auditsListNew()
    {
        $is_draft = $this->input->get("is_draft");
        $data['title_name'] = $is_draft ? 'Audit-Drafts' : 'Audits';
        $data['is_draft'] = $is_draft ? 1 : 0;
        $this->load->view('form_via_form/webaudit/main/formviaform_mainform_audits_new.php',$data);
    }
    public function auditsListNewFilter()
    {
        $draw = $this->input->post('draw');
        $is_draft = $this->input->post('is_draft');
        $start = $this->input->post('start') ?? 0;
        $rowperpage = $this->input->post('length');
        $columnIndex = $this->input->post('order')[0]['column'];
        $columnName = $this->input->post('columns')[$columnIndex]['data'];
        $searchValue = $this->input->post('search')['value'];
        
        $url = site_url("api/v2/formviaform/mainform/audit/list");
        $params = array(
            'user_id' => $this->user_id,
            'is_totalaudit' => 1,
            'activity_type' => $is_draft ? 2 : 1,
            'module_id' => $this->module_id,
            'offset' => $start,
            'filter_search'=>$searchValue ?? ""
        );
        $url .= '?' . http_build_query($params); 

        $response_data = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization, 1);
        $audits = $response_data->Root;
        $total_records = $response_data->total_auditcount ?? 0;

        $response = array(
            "draw" => intval($draw),
            "iTotalRecords" => $total_records,
            "iTotalDisplayRecords" => $total_records,
            "aaData" => $audits
        );
        echo json_encode($response);
    }

    /*end*/


    /*@kiran@27072023 - Hide Question Answer Edit */
    public function auditHideEditView(){
        $fvf_main_op_quest_audit_id = $this->input->get("fvf_main_op_quest_audit_id");
        $fvf_main_audit_id = $this->input->get("fvf_main_audit_id");
        if(!$fvf_main_op_quest_audit_id){
            return false;
        }
        $url  = site_url()."api/v2/formviaform/mainform/hide-answer-data-view?user_id=".$this->user_id."&fvf_main_audit_id=".$fvf_main_audit_id."&fvf_main_op_quest_audit_id=".$fvf_main_op_quest_audit_id;
        $audit_data = $this->Sitefunction->callAPI("GET",$url,"",$this->Authorization);
        $audit_data->answer = $audit_data->fvf_main_op_quest_answer;
        $data['audit_data'] = $audit_data;
        $this->load->view('form_via_form/webaudit/main/formviaform_mainform_audit_hide_edit',$data);
    }
    public function auditHideEditStore(){
        $fvf_main_op_quest_audit_id = $this->input->post("fvf_main_op_quest_audit_id");
        $fvf_main_op_quest_answer = $this->input->post("answer");
        if(!$fvf_main_op_quest_audit_id || (!$fvf_main_op_quest_answer && $fvf_main_op_quest_answer != 0)){
            $this->session->set_flashdata('error', 'Please complete all fields.');
            redirect($_SERVER['HTTP_REFERER']);
        }
        $post_data = array("user_id"=>$this->user_id,"fvf_main_op_quest_audit_id"=>$fvf_main_op_quest_audit_id,"fvf_main_op_quest_answer"=>$fvf_main_op_quest_answer);
        $url = site_url()."api/v2/formviaform/mainform/hide-answer-data-store";
        $api_response = $this->Sitefunction->callAPI("POST",$url,$post_data,$this->Authorization);
        redirect($_SERVER['HTTP_REFERER']);
    }
    /* end */

    /*@kiran@02082023 - Secondary forms ajax*/
    public function secondaryForms(){
        $fvf_main_audit_id = $this->input->get('fvf_main_audit_id');
        $fvf_main_form_id = $this->input->get('fvf_main_form_id');
        if(!$fvf_main_form_id || !$fvf_main_audit_id){
            return false;
        }
        $urlSecondary = site_url()."api/v2/formviaform/secondary-forms-new?user_id=".$this->user_id."&fvf_main_audit_id=".$fvf_main_audit_id."&fvf_main_form_id=".$fvf_main_form_id;
        $secondaryFormList = $this->Sitefunction->callAPI("GET",$urlSecondary,"",$this->Authorization);
        $data['secondaryFormList'] = $secondaryFormList;
        $this->load->view('form_via_form/webaudit/main/formviaform_secondaryforms_view',$data);
    }
    /*end*/

    /*@kiran@11082023 - workflow check api new*/
    public function workflowCheckApi(){
        $post_data = $this->input->post();
        $post_data['user_id'] = $this->user_id;
        $url = site_url()."api/v2/formviaform/find-action-workflow";
        $api_response = $this->Sitefunction->callAPI("POST",$url,$post_data,$this->Authorization);
        $data = $api_response ? $api_response : false;
        print_r(json_encode($data));die();
    }
    /* end*/

    /*@kiran@16082023 - IF-block-status insert in-background*/
    public function ifblockStatusBgApi(){
        $post_data = $this->input->post();
        $post_data['user_id'] = $this->user_id;
        $this->session->set_userdata('last_auditid',NULL);
        $url = site_url()."api/v2/formviaform/secondary/ifblock-status-new";
        $api_response = $this->Sitefunction->callAPI("POST",$url,$post_data,$this->Authorization);
        $data = $api_response ? $api_response : false;
        
        //@kiran@16102023 - TVS bug resolved IF-block
        if($data){
            http_response_code(200);
            echo json_encode([
                "status" => "success",
                "message" => "Secondary Status Updated",
                "data" =>$data
            ]);
        }else{
            http_response_code(400);
            echo json_encode([
                "status" => "error",
                "message" => "Conditions not found",
                "data" =>null
            ]);
        }
    }
}

?>