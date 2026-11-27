<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class FormViaFormWebAuditNewController extends CI_Controller
{
    // @mitesh@19012026#MyFormsNewDesign
    protected $user_id;
    protected $module_id;
    protected $Authorization;
    protected $company_id;
    protected $selected_theme;
    public function __construct()
    {
        parent::__construct();
        $this->load->model('AuditDashModel');
        $this->load->model('FormViaFormMainModel');
        $this->load->model('FormViaFormSubModel');

        //For open url vipin@01Nov2023
        $is_open_url = $this->input->get('is_open_url') ?: $this->input->post('is_open_url');
        if ($is_open_url) :
            $openURLpass = $this->session->userdata('audit_open_url');
            //@kiran@11062024 - Ceat Iframe based Audit for open URL
            if (!$openURLpass):
                $openURLpass = $this->input->post('encode_url');
            endif;
            //End
            $this->startOpenURLsession($openURLpass);
        endif;

        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID']) && !$is_open_url) {
            if($this->input->is_ajax_request())#@mitesh@26062025 - To show proper message in case of session expired
            {
                $ajaxResponse = [
                    'status' => false,
                    'message' => 'Your session has expired. Please log in again to continue.',
                    'redirection_url' => false,
                    'csrf_token' => ''
                ];
                echo json_encode($ajaxResponse);
                die;
            } 
            redirect("login", 'refresh');
            die();
        }

        if (!$is_open_url) :
            $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
            $this->module_id = $this->session->userdata("is_user_logged_in")['module_id'];
            $this->Authorization = $this->AuditDashModel->getUserAuthToken($this->user_id);
            $closure_module_id = $this->input->get("closure_module_id"); //Alarm-closure
            $this->module_id = $closure_module_id ? $closure_module_id : $this->module_id;
            $this->company_id = $this->session->userdata('company_data')['company_id'];
            $this->selected_theme = isset($this->session->userdata("is_user_logged_in")['selected_theme']) ? $this->session->userdata("is_user_logged_in")['selected_theme'] : 1; //@mitesh@19012026#MyFormsNewDesign
        endif;
    }

    function startOpenURLsession_13032026($openURL = null)
    {
        if (empty($openURL)) :
            $openURL = $this->uri->segment($this->uri->total_segments());
        endif;
        $openURL_ex = explode('?', base64_decode(str_replace('_', '/', $openURL)));
        if (!empty($openURL_ex)) :
            $fvf_main_form_id = $openURL_ex[0];
            $alldata = explode("&", $openURL_ex[1]);
            $open_data = ['fvf_main_form_id' => $fvf_main_form_id, 'openURL' => $openURL, 'is_open_url' => 1];
            $this->user_id = explode("=", $alldata[0])[1];
            $this->module_id = explode("=", $alldata[1])[1];
            $this->company_id = explode("=", $alldata[2])[1];
            $this->user_role = explode("=", $alldata[3])[1];
            $this->Authorization = $this->AuditDashModel->getUserAuthToken($this->user_id);
            $this->session->set_userdata('audit_open_url', $openURL);

            //@kiran@15072025 - User not able to log production while scanning the qr amber //Validate is user available
            // if(!$this->Authorization){
            //     if($this->user_id){
            //         $companyAdmin = $this->Sitefunction->fetchDataSingleRow(
            //             "users",
            //             array("user_role" => 2,"deleted_at"=>"0000-00-00 00:00:00"),
            //             "user_id,company_id,email,user_role,Authorization"
            //         );
            //         if(!$companyAdmin->Authorization){
            //             // Save Token
            //             $tokenArg = array("user_id"=>$companyAdmin->user_id,"email"=>$companyAdmin->email,"timestamp"=>now());
            //             $token = $this->User->saveGenerateJwtToken($tokenArg);
            //             $companyAdmin->Authorization = $token;
            //         }
            //         $this->user_id = $companyAdmin->user_id;
            //         $this->user_role = $companyAdmin->user_role;
            //         $this->Authorization = $companyAdmin->Authorization;
            //     }
            // }
            //@kiran@11082025 - User should be company admin for Open URL account
            $conditionCheck = array(
                "user_role" => 2,
                "deleted_at"=>"0000-00-00 00:00:00"
            );
            if($this->company_id){
                $conditionCheck['company_id'] = $this->company_id;
            }
            $companyAdmin = $this->Sitefunction->fetchDataSingleRow(
                "users",
                $conditionCheck,
                "user_id,company_id,email,user_role,Authorization"
            );
            if(!$companyAdmin->Authorization){
                // Save Token
                $tokenArg = array("user_id"=>$companyAdmin->user_id,"email"=>$companyAdmin->email,"timestamp"=>now());
                $token = $this->User->saveGenerateJwtToken($tokenArg);
                $companyAdmin->Authorization = $token;
            }
            $this->user_id = $companyAdmin->user_id;
            $this->user_role = $companyAdmin->user_role;
            $this->Authorization = $companyAdmin->Authorization;
            //end@kiran@11082025
            //end@kiran

            return ['fvf_main_form_id' => $fvf_main_form_id];
        endif;
    }

    //@kiran@13032026#secondaryformopenurl - Secondary form should also access via open url
    function startOpenURLsession($openURL = null)
    {
        if (empty($openURL)) {
            $openURL = $this->uri->segment($this->uri->total_segments());
        }

        if (empty($openURL)) {
            return;
        }

        // Decode URL
        $decodedURL = base64_decode(str_replace('_', '/', $openURL));
        $urlParts   = explode('?', $decodedURL);

        if (empty($urlParts)) {
            return;
        }

        $fvf_main_form_id = $urlParts[0];
        $queryString      = $urlParts[1] ?? '';

        // Convert query string to array
        parse_str($queryString, $params);

        $open_data = [
            'fvf_main_form_id' => $fvf_main_form_id,
            'openURL'          => $openURL,
            'is_open_url'      => 1
        ];

        // Assign values safely
        $this->user_id           = $params['user_id'] ?? null;
        $this->module_id         = $params['module_id'] ?? null;
        $this->company_id        = $params['company_id'] ?? null;
        $this->user_role         = $params['user_role'] ?? null;
        $linked_mainaudit_id     = $params['linked_mainaudit_id'] ?? null;

        // Store session
        $this->session->set_userdata('audit_open_url', $openURL);

        /**
         * Secondary form open URL allow
         * NEW LOGIC
         * If linked_mainaudit_id exists then get user from audit
         */
        if (!empty($linked_mainaudit_id)) {
            $auditUser = $this->Sitefunction->fetchDataSingleRow(
                "form_via_form_main_audits",
                ["fvf_main_audit_id" => $linked_mainaudit_id],
                "user_id"
            );
            if (!$auditUser) {
                return;
            }
            $userLogin = $this->Sitefunction->fetchDataSingleRow(
                "users",
                ["user_id" => $auditUser->user_id],
                "user_id,company_id,email,user_role,Authorization"
            );
            if ($userLogin) {
                $this->user_id = $userLogin->user_id;
                $this->user_role = $userLogin->user_role;
                $this->company_id = $userLogin->company_id;
                $this->Authorization = $userLogin->Authorization;
                if(empty($this->Authorization)){
                    $this->Authorization = $this->AuditDashModel->getUserAuthToken($this->user_id);
                }
            }
        } else {

            // Get Authorization if user exists
            if (!empty($this->user_id)) {
                $this->Authorization = $this->AuditDashModel->getUserAuthToken($this->user_id);
            }
            
            //@kiran@11082025 - User should be company admin for Open URL account
            $conditionCheck = [
                "user_role"  => 2,
                "deleted_at" => "0000-00-00 00:00:00"
            ];
            if (!empty($this->company_id)) {
                $conditionCheck['company_id'] = $this->company_id;
            }
            $companyAdmin = $this->Sitefunction->fetchDataSingleRow(
                "users",
                $conditionCheck,
                "user_id,company_id,email,user_role,Authorization"
            );
            if ($companyAdmin) {
                if (empty($companyAdmin->Authorization)) {
                    // Save Token
                    $tokenArg = [
                        "user_id"   => $companyAdmin->user_id,
                        "email"     => $companyAdmin->email,
                        "timestamp" => now()
                    ];
                    $token = $this->User->saveGenerateJwtToken($tokenArg);
                    $companyAdmin->Authorization = $token;
                }
                $this->user_id       = $companyAdmin->user_id;
                $this->user_role     = $companyAdmin->user_role;
                $this->Authorization = $companyAdmin->Authorization;
            }
            //@kiran end
        }

        return ['fvf_main_form_id' => $fvf_main_form_id, "linked_mainaudit_id" => $linked_mainaudit_id];
    }

    public function formViaFormMainList()
    {
        $this->UrlAccessModel->preventAccessForSuperAdmin();//@mitesh@07082025

        $form_unique_number = $this->input->get("form_unique_number"); //From Scan unique number
        $module_data = $this->Sitefunction->getIdWiseData("modules", "module_id", $this->module_id);
        $dashboard_style = !empty($module_data) ? $module_data->dashboard_style : 1;
        //add offset #vipin@03Apr2024
        //@mitesh@31072026#MyFormsNewUI - include_uat so web lists Live + Under UAT
        //@mitesh@01102026#MyFormsSortQuery - keep the chosen sort across refresh; default stays Latest Created Desc
        $sort = $this->input->get('sort');
        if (!in_array($sort, array('name_asc', 'name_desc', 'created_asc', 'created_desc'), true)) {
            $sort = 'created_desc';
        }
        $data['list_sort'] = $sort;
        $url  = site_url() . "api/v2/formviaform/mainform/list?user_id=" . $this->user_id . "&module_id=" . $this->module_id . "&form_unique_number=" . $form_unique_number . "&include_uat=1&sort=" . urlencode($sort);

        if ($dashboard_style == 1) {
            $url .= '&offset=0';
        }

        //@mitesh@22052025#mixpanel
        $this->MixPanelModal->trackActivity(
            $this->user_id,
            'My Form Listing',
            array(
                "Company ID" =>  $this->company_id,
                'User Id' => $this->user_id
            )
        );

        // add return paramenter in function #vipin@03Apr2024
        $form_list_data = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization, 'return');
        $form_list  = !empty($form_list_data->Root) ? $form_list_data->Root : array();
        $data['form_list'] = $form_list;
        $data['is_more_data'] = isset($form_list_data->is_more_data) ? $form_list_data->is_more_data : false;
        $data['offset'] = isset($form_list_data->offset) ? $form_list_data->offset : 0;
        //@mitesh@31072026#MyFormsNewUI - summary counts for cards
        $data['form_counts'] = isset($form_list_data->form_counts) ? $form_list_data->form_counts : (object) array('total_count' => 0, 'live_count' => 0, 'uat_count' => 0);
        //@mitesh@01102026#MyFormsUatLabel - status label comes from the list API
        $data['uat_status_text'] = isset($form_list_data->uat_status_text) ? $form_list_data->uat_status_text : 'Awaiting UAT';
        //end
        $data['fvf_main_form_id'] = !empty($data['form_list']) ? $data['form_list'][0]->fvf_main_form_id : 0;
        $fvf_main_form_id = !empty($data['form_list']) ? $data['form_list'][0]->fvf_main_form_id : 0;

        /*@kiran@10-5-2023 Dynamic option for shift wise section audit (Is section show)*/
        $data['form_unique_number'] = $form_unique_number;
        // #vipin@18Jan2024
        $data['dashboard_style'] = $dashboard_style;
        if ($form_unique_number && count($form_list) == 1) {
            $formdata = $form_list[0];
            $urlredirect = site_url() . 'admin/web/formviaform/main/formfields/' . $formdata->fvf_main_form_id;
            if ($formdata->is_section_wise_audit) {
                if ($formdata->is_section_wise_audit == 1 && $formdata->is_section_show == 1) {
                    $urlredirect = site_url() . 'admin/web/formviaform/main/section/' . $formdata->fvf_main_form_id . '?fvf_main_audit_id=' . $formdata->fvf_main_audit_id . '&form_unique_number=' . $form_unique_number;
                } else if ($formdata->is_section_wise_audit == 1 && $formdata->is_section_show == 0) {
                    $urlredirect = site_url() . 'admin/web/formviaform/main/formfields/' . $formdata->fvf_main_form_id . '?fvf_section_id=' . $formdata->fvf_section_id . '&fvf_main_audit_id=' . $formdata->fvf_main_audit_id . '&form_unique_number=' . $form_unique_number;
                } else if ($formdata->is_section_wise_audit == 0 && $formdata->is_section_show == 1) {
                    $urlredirect = site_url() . 'admin/web/formviaform/main/section/' . $formdata->fvf_main_form_id . '?form_unique_number=' . $form_unique_number;
                } else if ($formdata->is_section_wise_audit == 0 && $formdata->is_section_show == 0) {
                    $urlredirect = site_url() . 'admin/web/formviaform/main/formfields/' . $formdata->fvf_main_form_id . '?fvf_section_id=' . $formdata->fvf_section_id . '&form_unique_number=' . $form_unique_number;
                }
            }
            
            //@kiran@19022026 - append form_unique_number to url
            $separator = strpos($urlredirect, '?') ? '&' : '?';
            $urlredirect .= $separator . 'form_unique_number=' . $form_unique_number;

            set_audit_previous_url_cookie(current_url() . '?' . $_SERVER['QUERY_STRING']);
            redirect($urlredirect);
        }
        /* end */

        if ($dashboard_style == 2) {
            $this->load->view('form_via_form/webaudit/main/new_design/formviaform_mainform', $data);
        } else if ($dashboard_style == 3) {
            $fvf_section_id = $this->input->get("fvf_section_id");
            $fvf_main_audit_id = $this->input->get("fvf_main_audit_id");
            $fvf_schedule_id = $this->input->get("fvf_schedule_id");

            //$url  = site_url() . "api/v2/formviaform/mainform/questions/new/sectionwise?fvf_main_form_id=" . $fvf_main_form_id . "&user_id=" . $this->user_id . "&fvf_section_id=" . $fvf_section_id . "&fvf_main_audit_id=" . $fvf_main_audit_id;
            //@mitesh@02072024-New API to get question list
            $url  = site_url() . "api/v3/formviaform/questions?fvf_main_form_id=" . $fvf_main_form_id . "&user_id=" . $this->user_id . "&fvf_section_id=" . $fvf_section_id . "&fvf_main_audit_id=" . $fvf_main_audit_id;

            $apidata = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization);

            $url  = site_url() . "api/v1/checksheet/audit/task/responsibility_list?user_id=" . $this->user_id . "&module_id=" . $this->module_id . "&form_id=" . $fvf_main_form_id;
            $apidata_responsbility = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization);

            /* infra */
            $other_data = $apidata->other_data;
            $form_id = $fvf_main_form_id;
            if ($other_data->is_fvf_main_site) {
                $url_infra = site_url() . "api/v2/infra/sitelist?user_id=" . $this->user_id . "&id=" . $form_id . "&type=form_via_form_mainform";
                $sitelist = $this->Sitefunction->callAPI("GET", $url_infra, "", $this->Authorization);
                $data['sitelist'] = $sitelist;
            }
            if (!$other_data->is_fvf_main_site && $other_data->is_fvf_main_plant) {
                $url_infra = site_url() . "api/v2/infra/plantlist?user_id=" . $this->user_id . "&id=" . $form_id . "&type=form_via_form_mainform";
                $plantlist = $this->Sitefunction->callAPI("GET", $url_infra, "", $this->Authorization);
                $data['plantlist'] = $plantlist;
            }
            if (!$other_data->is_fvf_main_plant && $other_data->is_fvf_main_area) {
                $url_infra = site_url() . "api/v2/infra/arealist?user_id=" . $this->user_id . "&id=" . $form_id . "&type=form_via_form_mainform&schedule_id=" . $fvf_schedule_id;
                $arealist = $this->Sitefunction->callAPI("GET", $url_infra, "", $this->Authorization);
                $data['arealist'] = $arealist;
            }
            /* end */

            $mainFormlist = $this->Sitefunction->getIdWiseData("form_via_form_main_forms", "fvf_main_form_id", $fvf_main_form_id);
            $columnstyle = $mainFormlist->fvf_main_form_style == 1 ? 'col-md-12' : ($mainFormlist->fvf_main_form_style == 2 ? 'col-md-6' : 'col-md-4');
            // echo "<pre>";print_r($mainFormlist);exit();

            $moduledata = $this->Sitefunction->fetchData("modules", array("module_id" => $this->module_id), "module_id,module_name,audit_form_style");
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

            if ($mainFormlist->fvf_main_form_style == 4) {
                $this->load->view('form_via_form/webaudit/main/formviaform_mainform_fields_style_4', $data);
            } else {
                $this->load->view('form_via_form/webaudit/main/formviaform_mainform_fields', $data);
            }
        } else {
            // @mitesh@19012026#MyFormsNewDesign
            /*if($this->selected_theme == 2){*/
                $this->load->view('form_via_form/webaudit/main/formviaform_mainform_new', $data);
            /*}else{
                $this->load->view('form_via_form/webaudit/main/formviaform_mainform', $data);
            }*/
        }
    }

    // list of form with load more option #vipin@03Apr2024
    public function formViaFormMainListFilter()
    {
        $offset = $this->input->post('offset');
        $form_unique_number  = $this->input->post('form_unique_number'); //@udit@10122024 this variable was not initalize  
        $filter_search = urlencode($this->input->post('filter_search'));
        $url  = site_url() . "api/v2/formviaform/mainform/list?user_id=" . $this->user_id . "&module_id=" . $this->module_id . "&form_unique_number=" . $form_unique_number . "&offset=" . $offset . "&filter_search=" . $filter_search;
        $form_list = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization, 'return');
        echo json_encode($form_list);
    }
    // new design changes
    public function getFormStepField() #Not in use as confirmed with kiran @mitesh@02072024
    {
        $fvf_main_form_id = $this->input->get("fvf_main_form_id");
        $fvf_section_id = $this->input->get("fvf_section_id");
        $fvf_main_audit_id = $this->input->get("fvf_main_audit_id");
        $fvf_schedule_id = $this->input->get("fvf_schedule_id");

        #Not in use as confirmed with kiran @mitesh@02072024
        $url  = site_url() . "api/v2/formviaform/mainform/questions/new/sectionwise?fvf_main_form_id=" . $fvf_main_form_id . "&user_id=" . $this->user_id . "&fvf_section_id=" . $fvf_section_id . "&fvf_main_audit_id=" . $fvf_main_audit_id;
        $apidata = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization);

        $url  = site_url() . "api/v1/checksheet/audit/task/responsibility_list?user_id=" . $this->user_id . "&module_id=" . $this->module_id . "&form_id=" . $fvf_main_form_id;
        $apidata_responsbility = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization);

        /* infra */
        $other_data = $apidata->other_data;
        $form_id = $fvf_main_form_id;
        if ($other_data->is_fvf_main_site) {
            $url_infra = site_url() . "api/v2/infra/sitelist?user_id=" . $this->user_id . "&id=" . $form_id . "&type=form_via_form_mainform";
            $sitelist = $this->Sitefunction->callAPI("GET", $url_infra, "", $this->Authorization);
            $data['sitelist'] = $sitelist;
        }
        if (!$other_data->is_fvf_main_site && $other_data->is_fvf_main_plant) {
            $url_infra = site_url() . "api/v2/infra/plantlist?user_id=" . $this->user_id . "&id=" . $form_id . "&type=form_via_form_mainform";
            $plantlist = $this->Sitefunction->callAPI("GET", $url_infra, "", $this->Authorization);
            $data['plantlist'] = $plantlist;
        }
        if (!$other_data->is_fvf_main_plant && $other_data->is_fvf_main_area) {
            $url_infra = site_url() . "api/v2/infra/arealist?user_id=" . $this->user_id . "&id=" . $form_id . "&type=form_via_form_mainform&schedule_id=" . $fvf_schedule_id;
            $arealist = $this->Sitefunction->callAPI("GET", $url_infra, "", $this->Authorization);
            $data['arealist'] = $arealist;
        }
        /* end */

        $mainFormlist = $this->Sitefunction->getIdWiseData("form_via_form_main_forms", "fvf_main_form_id", $fvf_main_form_id);
        $columnstyle = $mainFormlist->fvf_main_form_style == 1 ? 'col-md-12' : ($mainFormlist->fvf_main_form_style == 2 ? 'col-md-6' : 'col-md-4');
        // echo "<pre>";print_r($mainFormlist);exit();

        $moduledata = $this->Sitefunction->fetchData("modules", array("module_id" => $this->module_id), "module_id,module_name,audit_form_style");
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
        $dataview_list = $this->load->view('form_via_form/webaudit/main/new_design/formviaform_mainform_fields', $data, true);
        echo ($dataview_list);
        // echo $dataview_list;exit();


    }
    public function mainformSection($fvf_main_form_id)
    {
        $fvf_main_audit_id = $this->input->get("fvf_main_audit_id");
        $form_unique_number = $this->input->get("form_unique_number");
        $linked_mainaudit_id = $this->input->get("linked_mainaudit_id");
        $fvf_schedule_id = $this->input->get("fvf_schedule_id"); //#vipin@07feb2024
        $fvf_schedule_interval_id = $this->input->get("fvf_schedule_interval_id"); //@kiran@22092026

        //@kiran@23052024#informationForm
        $is_informationform = $this->input->get('is_informationform');
        $data['is_informationform'] = $is_informationform;
        //End

        //vipin@11Apr2024
        $redirect = $this->input->get("redirect");
        $url  = site_url() . "api/v3/formviaform/sections?user_id=" . $this->user_id . "&fvf_main_form_id=" . $fvf_main_form_id . "&fvf_main_audit_id=" . $fvf_main_audit_id; //@mitesh@05082024 - Section list new api binded
        $sectionlist = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization);
        $data['sectionlist'] = $sectionlist->section_list;
        $data['fvf_main_form_id'] = $fvf_main_form_id;
        $data['fvf_main_audit_id'] = $fvf_main_audit_id;
        $data['form_unique_number'] = $form_unique_number;
        $data['linked_mainaudit_id'] = $linked_mainaudit_id; //@kiran@13-6-23
        $data['fvf_schedule_id'] = $fvf_schedule_id;
        $data['fvf_schedule_interval_id'] = $fvf_schedule_interval_id;
        //vipin@11Apr2024
        $data['redirect'] = $redirect;
        $this->load->view('form_via_form/webaudit/main/formviaform_mainform_section', $data);
    }

    /**
     * @mitesh@05062026#UnauthorizedAccessCheckFromIfBlockStatus
     * Check ifblock status to verify logged in user is authorized to access this secondary form.
     * Redirects to form list with an "Unauthorized Access" message when:
     *  - No auditable ifblock status record is found, or
     *  - ifblock status is terminated (is_terminate = 1), or
     *  - ifblock_users has a comma separated user id list and the logged in user is not part of it.
     */
    private function checkIfBlockStatusAuthorization($fvf_main_form_id, $linked_mainaudit_id,$is_open_url=false)
    {
        if($is_open_url){
            return true;
        }

        //@mitesh@16072026 - Also block terminated secondary forms (is_auditable can still be 1 with is_terminate = 1)
        $ifBlockStatus = $this->db->query(
            "SELECT * FROM form_via_form_ifblock_status i WHERE i.form_id = ? AND i.audit_id = ? AND i.is_auditable = 1 AND i.is_terminate = 0",
            array($fvf_main_form_id, $linked_mainaudit_id)
        )->row();

        if (!$ifBlockStatus) {
            $this->session->set_flashdata('error', 'Unauthorized Access');
            redirect(site_url() . "admin/web/formviaform/main/formlist");
        }

        if (!empty($ifBlockStatus->ifblock_users)) {
            $ifblock_users_arr = array_filter(array_map('trim', explode(',', $ifBlockStatus->ifblock_users)));
            if (!in_array($this->user_id, $ifblock_users_arr)) {
                $this->session->set_flashdata('error', 'Unauthorized Access');
                redirect(site_url() . "admin/web/formviaform/main/formlist");
            }
        }
    }

    //@mitesh@05102026#ScheduleVsNormalAudit - A saved My Forms draft must not pick up a schedule id when it is reopened.
    private function draftAuditKeepsScheduleLink($auditData)
    {
        if (!$auditData || empty($auditData->fvf_schedule_id)) {
            return false;
        }
        if (isset($auditData->is_schedule_audit) && (string) $auditData->is_schedule_audit === '0') {
            return false;
        }
        return true;
    }

    private function appendScheduleQueryToStyle4Url($url, $scheduleId, $intervalId)
    {
        if (empty($scheduleId)) {
            return $url;
        }
        $url .= '?fvf_schedule_id=' . rawurlencode($scheduleId);
        if (!empty($intervalId)) {
            $url .= '&fvf_schedule_interval_id=' . rawurlencode($intervalId);
        }
        return $url;
    }

    public function mainFormFields($fvf_main_form_id)
    {
        $encode_url = '';
        $redirect_url = '';

        // echo $this->Authorization;exit;

        $alarm_id = $this->input->get("alarm_id"); //@Nilesh@180425## alarm id for back-button

        // openurl vipin@01Nov2023
        $is_open_url = $this->input->get('is_open_url');
        //vipin@11Apr2024
        $redirect = $this->input->get('redirect');
        if ($is_open_url) {
            $last_audit_data = $this->session->userdata('is_open_audit');
            if ($last_audit_data) {
                redirect('admin/web/formviaform/main/formaudit/success?is_open_url=1');
            }
            $openData = $this->startOpenURLsession($fvf_main_form_id);
            $encode_url = $fvf_main_form_id;
            $fvf_main_form_id = $openData['fvf_main_form_id'];
        }

        deny_npd_master_page($fvf_main_form_id, 'information'); //@mitesh@05112026#NpdMasterPqcsLock

        $backbtn = $this->input->get('backbtn');
        //@mitesh@15072026#LongBackUrlManagement - keep original back URL in session on formfields entry
        if (!empty($backbtn)) { //@mitesh@15072026#LongBackUrlManagement
            store_audit_back_url($backbtn); //@mitesh@15072026#LongBackUrlManagement
        } //@mitesh@15072026#LongBackUrlManagement
        $referenceAnswerId = $this->input->get('reference_answer_id');
        $referenceModuleId = $this->input->get('ref_module_id');
        if ($referenceModuleId && $referenceModuleId != $this->module_id) {
            $this->module_id = $referenceModuleId;
        }
        //@mitesh@25092024 = Optimized code to get assinged users and main form details in single query and removed the query to get $assignedUsers
        $mainFormlist = $this->Sitefunction->getIdWiseData("form_via_form_main_forms", "fvf_main_form_id", $fvf_main_form_id);

        //@mitesh@mixpanel
        $this->MixPanelModal->trackActivity(
            $this->user_id,
            'Form Click',
            array(
                "Form Name" => $mainFormlist->fvf_main_form_name,
                "Form Id" => $mainFormlist->fvf_main_form_id,
                "Section Wise Audit" => $mainFormlist->is_section_wise_audit,
                "Section Show" => $mainFormlist->is_section_show
            )
        );

        if (!$is_open_url) {
            #if form is not open i.e not accessible to anyone then we have to check
            #weather logged user can view and fill this form or not

            $checkAuthorization = true;
            if (isset($_GET['alarm_notification_id']) && isset($_GET['alarm_type']) && $_GET['alarm_type'] == 'alarm_audit') {
                $checkAuthorization = false;
            }

            if (isset($_GET['nc_id']) && $_GET['nc_id'] > 0) {
                $checkAuthorization = false;
            }

            if ($checkAuthorization && $mainFormlist && $mainFormlist->assigned_users && !in_array($this->user_id, explode(',', $mainFormlist->assigned_users))) {
                $this->session->set_flashdata('error', 'Unauthorized Access');
                redirect(site_url() . "admin/web/formviaform/main/formlist");
            } else if ($checkAuthorization && $mainFormlist && ($mainFormlist->module_id != $this->module_id || $mainFormlist->company_id != $this->company_id)) {
                $this->session->set_flashdata('error', 'Unauthorized Access');
                redirect(site_url() . "admin/web/formviaform/main/formlist");
            }
        }

        //@mitesh@29092026#acceptedAuditGate - Same Accepted check as My Forms before questions load
        deny_direct_audit_unless_workflow_accepted($mainFormlist);

        // add linked_mainaudit_id for secondary form #vipin@15may2023
        $linked_mainaudit_id = $this->input->get("linked_mainaudit_id");

        /*
        ** @mitesh@25092024 - $isLinkedMainFormIsClosureForm => To identify if linked main form is closure form
        ** Purpose :: if its value is true then after submission of secondary form it will be redirected from where it came
        */

        $isLinkedMainFormIsClosureForm = false;
        if ($mainFormlist->linked_main_form && $mainFormlist->is_secondary == 1) //@mitesh@25092025 - Get linked main form details if form is secondary form - To check if the main form is closure form or not
        {
            //@mitesh@05062026#UnauthorizedAccessCheckFromIfBlockStatus - Check ifblock status to verify logged in user is authorized to access this secondary form
            $this->checkIfBlockStatusAuthorization($fvf_main_form_id, $linked_mainaudit_id,$is_open_url);
            //end@mitesh@05062026#UnauthorizedAccessCheckFromIfBlockStatus

            $linkedMainFormDetails = $this->Sitefunction->fetchDataSingleRow(
                "form_via_form_main_forms",
                array(
                    "fvf_main_form_id" => $mainFormlist->linked_main_form
                ),
                "is_closure_form"
            );

            if ($linkedMainFormDetails && $linkedMainFormDetails->is_closure_form == 1) {
                $isLinkedMainFormIsClosureForm = true;
            }
        }

        $data['isLinkedMainFormIsClosureForm'] = $isLinkedMainFormIsClosureForm;

        $is_clone_icon = $this->input->get('is_clone_icon'); //@mitesh@saveasdraft@08072024
        $is_clone_icon = $is_clone_icon ? 1 : 0; //@mitesh@saveasdraft@08072024

        $last_section_repeat_id = $this->input->get('last_section_repeat_id'); //@mitesh@27052025#AllowEditSecondaryForm
        $last_question_repeat_id = $this->input->get('last_question_repeat_id'); //@mitesh@18092025#PassLastQuestionRepeatId

        if ($is_clone_icon == 1 && $mainFormlist->fvf_main_form_style == 4) {
            /*
            @mitesh@24122024 - 
            if clone icon clicked and form is of style 4 then convert it to style 1 for clone purpose
            */
            $mainFormlist->fvf_main_form_style = 1;
        }

        $fvf_schedule_id = $this->input->get("fvf_schedule_id");
        $fvf_schedule_interval_id = $this->input->get("fvf_schedule_interval_id"); //@kiran@22092026

        if ($mainFormlist && $mainFormlist->fvf_main_form_style == 4) //Desktop view check
        {
            if ($referenceModuleId) {
                //@mitesh@15072026#LongBackUrlManagement
                $style4Url = "admin/web/formviaform/main/auditformfields/$fvf_main_form_id?reference_answer_id=$referenceAnswerId&ref_module_id=$referenceModuleId"; //@mitesh@15072026#LongBackUrlManagement
                redirect(append_audit_backbtn_to_url($style4Url, $backbtn)); //@mitesh@15072026#LongBackUrlManagement
            } else if ($mainFormlist->is_schedule_audit_form == 1 || $fvf_schedule_id) #@mitesh@21012025 - if request came form schedule and is of style 4 then redirect it to style 4
            {
                //@mitesh@15072026#LongBackUrlManagement
                $style4Url = "admin/web/formviaform/main/auditformfields/$fvf_main_form_id"; //@mitesh@15072026#LongBackUrlManagement
                $style4Url = $this->appendScheduleQueryToStyle4Url($style4Url, $fvf_schedule_id, $fvf_schedule_interval_id); //@mitesh@05102026#ScheduleVsNormalAudit
                redirect(append_audit_backbtn_to_url($style4Url, $backbtn)); //@mitesh@15072026#LongBackUrlManagement
            }

            if($is_open_url)#@mitesh@03042025#Style4OpenURL
            {
                redirect("admin/web/formviaform/main/auditformfields/$fvf_main_form_id?is_open_url=1");
            }

            if (isset($_SERVER['HTTP_REFERER'])) {
                return redirect($_SERVER['HTTP_REFERER']);
            } else {
                return redirect('admin/web/formviaform/main/formlist');
            }
        }
        // end

        // @Nilesh@15052026## Pass mark_na value in question list api to show NA marked questions in edit mode
        $mark_na = $this->input->get('mark_na');
        $data['is_mark_na'] = $mark_na ?? 0;
        // @end@nilesh

        $fvf_section_id = $this->input->get("fvf_section_id");
        $fvf_main_audit_id = $this->input->get("fvf_main_audit_id");
        $fvf_main_field_id_repeatqn = $this->input->get("fvf_main_field_id");//@mitesh@16092025#FeatureAuditEdit
        $data['section_repeat_id'] = $this->input->get("section_repeat_id");//@mitesh@16092025#FeatureAuditEdit
        $data['section_repeat_id_repeatqn'] = $this->input->get("section_repeat_id_repeatqn");//@mitesh@19092025
        $location_id = $this->input->get("location_id");
        $form_unique_number = $this->input->get("form_unique_number");
        $nc_id = $this->input->get("nc_id");
        

        //@kiran@13032026#secondaryformopenurl - Secondary form should also access via open url
        if (!empty($openData['linked_mainaudit_id'])) {
            $linked_mainaudit_id = $openData['linked_mainaudit_id'];
        }
        //end@kiran

        //@kiran@03092025#reschedulebutton - 394460 - Feature - Dynamic Button for Schedule (Re-Schedule) - Pass data of reschedule button
        $botref_schedule_id = $this->input->get("botref_schedule_id");
        $data['botref_schedule_id'] = $botref_schedule_id;
        //end@kiran@03092025#reschedulebutton

        //NC form
        $data['nc_id'] = $nc_id;

        //Alarm Closure
        $alarm_notification_id = $this->input->get("alarm_notification_id");
        $alarm_type = $this->input->get("alarm_type");
        $closure_module_id = $this->input->get("closure_module_id");
        $data['alarm_notification_id'] = $alarm_notification_id;
        $data['alarm_type'] = $alarm_type;
        $data['closure_module_id'] = $closure_module_id;

        $is_draft_audit = $this->input->get('is_draft_audit'); //@mitesh@saveasdraft@10072024
        $is_draft_audit = $is_draft_audit ? 1 : 0; //@mitesh@saveasdraft@10072024

        $data['is_draft_audit'] = $is_draft_audit;
        $data['is_clone_icon'] = $is_clone_icon;

        $is_audit_edit = $this->input->get('is_audit_edit'); //@Mitesh05052025#FeatureAuditEdit
        $is_audit_edit = $is_audit_edit ? 1 : 0; //@Mitesh05052025#FeatureAuditEdit
        $data['is_audit_edit'] = $is_audit_edit;//@Mitesh05052025#FeatureAuditEdit
        //@mitesh@17062026#AuditEditLoadPreviousAnswers - Changed: when audit edit has audit id, call questions API with draft flag so previous answers load into answer_object
        $is_draft_audit_api = ($is_draft_audit || ($is_audit_edit && $fvf_main_audit_id)) ? 1 : 0;

        //@kiran@06062025#allowauditresubmit - 386658 - 386658 - User clicked on resubmit button
        $is_resubmit_icon = $this->input->get('is_resubmit_icon');
        $is_resubmit_icon = $is_resubmit_icon ? 1 : 0;
        $data['is_resubmit_icon'] = $is_resubmit_icon;

        /*
        ** @mitesh@saveasdraft@30072024 -- added lined_main_audit_id to check if linked main audit id draft exist or not - to show draft popup 
        ** @mitesh@10092025#PassAlarmIdInQuestionListAPI - Added alarm_id in question list api
        */

        $pqcs_id = $this->input->get("pqcs_id");//@mitesh@30052026#PassPQCSIDINAPI
        $schedule_id = $this->input->get("schedule_id");//@mitesh@30052026#PassScheduleIDINAPI
        $audit_id = $this->input->get("audit_id");//@mitesh@30052026#PassScheduleIDINAPI
        $url = site_url() . "api/v3/formviaform/questions?fvf_main_form_id=" . $fvf_main_form_id . "&user_id=" . $this->user_id . "&fvf_section_id=" . $fvf_section_id . "&fvf_main_audit_id=" . $fvf_main_audit_id . "&is_clone_icon=" . $is_clone_icon . "&is_draft_audit=$is_draft_audit_api&linked_mainaudit_id=$linked_mainaudit_id&is_open_url=$is_open_url&is_resubmit_icon=$is_resubmit_icon&alarm_id=$alarm_id&fvf_main_field_id=$fvf_main_field_id_repeatqn&is_audit_edit=$is_audit_edit&pqcs_id=$pqcs_id&schedule_id=$schedule_id&audit_id=$audit_id"; //@mitesh@17062026#AuditEditLoadPreviousAnswers - pass edit draft flag + edit marker and keep pqcs/schedule/audit ids

        $apidata = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization);

        if (empty($apidata) || !is_object($apidata) || empty($apidata->section_data) || empty($apidata->other_data)) {
            $this->session->set_flashdata('error', 'This form is not configured correctly. No sections or questions have been added yet. Please contact your administrator to complete the form configuration.');
            redirect(site_url() . 'admin/web/formviaform/main/formlist');
            return;
        }

        // echo "<pre>";print_r($apidata);die;

        //To Do : Comment Debugger for rendeing Api data
        $url  = site_url() . "api/v1/checksheet/audit/task/responsibility_list?user_id=" . $this->user_id . "&module_id=" . $this->module_id . "&form_id=" . $fvf_main_form_id;
        $apidata_responsbility = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization);

        /* infra */
        $other_data = $apidata->other_data;
        $form_id = $fvf_main_form_id;
        if ($other_data->is_fvf_main_sku) {
            $url_infra = site_url() . "api/v2/infra/skulist?user_id=" . $this->user_id . "&id=" . $form_id;
            $skulist = $this->Sitefunction->callAPI("GET", $url_infra, "", $this->Authorization);
            $data['skulist'] = $skulist;
        }
        if ($other_data->is_fvf_main_site) {
            $url_infra = site_url() . "api/v2/infra/sitelist?user_id=" . $this->user_id . "&id=" . $form_id . "&type=form_via_form_mainform&schedule_id=" . $fvf_schedule_id . "&is_open_url=" . $is_open_url;
            $sitelist = $this->Sitefunction->callAPI("GET", $url_infra, "", $this->Authorization);
            $data['sitelist'] = $sitelist;
        }

        if (!$other_data->is_fvf_main_site && $other_data->is_fvf_main_plant) {
            $url_infra = site_url() . "api/v2/infra/plantlist?user_id=" . $this->user_id . "&id=" . $form_id . "&type=form_via_form_mainform&schedule_id=" . $fvf_schedule_id . "&is_open_url=" . $is_open_url;
            $plantlist = $this->Sitefunction->callAPI("GET", $url_infra, "", $this->Authorization);
            $data['plantlist'] = $plantlist;
        }
        if (!$other_data->is_fvf_main_plant && $other_data->is_fvf_main_area) {
            $url_infra = site_url() . "api/v2/infra/arealist?user_id=" . $this->user_id . "&id=" . $form_id . "&type=form_via_form_mainform&schedule_id=" . $fvf_schedule_id . "&is_open_url=" . $is_open_url;
            $arealist = $this->Sitefunction->callAPI("GET", $url_infra, "", $this->Authorization);
            $data['arealist'] = $arealist;
        }
        // get line data #vipin@08Aug2023
        if (!$other_data->is_fvf_main_area && $other_data->is_fvf_main_line) {
            $url_infra = site_url() . "api/v2/infra/linelist?user_id=" . $this->user_id . "&id=" . $form_id . "&type=form_via_form_mainform&schedule_id=" . $fvf_schedule_id . "&is_open_url=" . $is_open_url;
            $linelist = $this->Sitefunction->callAPI("GET", $url_infra, "", $this->Authorization);
            $data['linelist'] = $linelist;
        }

        if (!$other_data->is_fvf_main_line && $other_data->is_fvf_main_resource) {
            $url_infra = site_url() . "api/v2/infra/resourcelist?user_id=" . $this->user_id . "&id=" . $form_id . "&type=form_via_form_mainform&schedule_id=" . $fvf_schedule_id;
            $resourcelist = $this->Sitefunction->callAPI("GET", $url_infra, "", $this->Authorization);
            $data['resourcelist'] = $resourcelist;
        }
        if (!$other_data->is_fvf_main_resource && $other_data->is_fvf_main_subresource) {
            $url_infra = site_url() . "api/v2/infra/subresourcelist?user_id=" . $this->user_id . "&id=" . $form_id . "&type=form_via_form_mainform&schedule_id=" . $fvf_schedule_id;
            $subresourcelist = $this->Sitefunction->callAPI("GET", $url_infra, "", $this->Authorization);
            $data['subresourcelist'] = $subresourcelist;
        }
        /* end */

        $isValidSubmission = false;
        if ($mainFormlist) {
            if ($mainFormlist->module_id == $this->module_id && $mainFormlist->company_id == $this->company_id) {
                $isValidSubmission = true;
            }
        }

        if (!$isValidSubmission && !$nc_id && $is_open_url != 1) {
            $this->session->set_flashdata('error', "Unauthorized Access");
            redirect(site_url() . "admin/web/formviaform/main/formlist");
            die;
        }

        $columnstyle = $mainFormlist->fvf_main_form_style == 1 ? 'col-md-12' : ($mainFormlist->fvf_main_form_style == 2 ? 'col-md-6' : 'col-md-4');
        $data['show_save_as_draft'] = $is_open_url ? false : $other_data->show_save_as_draft_button; //@mitesh@24042027 - To hide show save as draft button on question list
        $data['show_cancel_button'] = $is_open_url ? false : $other_data->show_cancel_button; // @mitesh@08052026#AuditScreenSettings
        // if ($linked_mainaudit_id || $nc_id) {
        //     $data['show_save_as_draft'] = false; //@mitesh@30072024 - hide save as draft button in case of secondary form and closure form
        // } //@mitesh@06052026#SaveAsDraftInSecondaryForm - Code commented

        if ($linked_mainaudit_id && $_SERVER['HTTP_HOST'] == HERO_URL) {
            $data['show_save_as_draft'] = false; //@mitesh@07052026 - hide save as draft button in case of secondary form and only for hero url only. it will be visible for all other server except hero
        }        
        
        if ($nc_id) { //@mitesh@06052026#SaveAsDraftInSecondaryForm - Code commented - Now only in case of closure form there will be no save as draft button
            $data['show_save_as_draft'] = false; //@mitesh@30072024 - hide save as draft button in case of closure form
        }

        //@mitesh@16092025#FeatureAuditEdit - if fvf_main_field_id_repeatqn is present in url then hide save as draft button - as fvf_main_field_id_repeatqn is present only in case of section wise audit and one section is submitted
        if($fvf_main_field_id_repeatqn)
        {
            $data['show_save_as_draft'] = false;
        }

        // start@Mitesh05052025#FeatureAuditEdit
        $data['show_clear_btn'] = $is_open_url ? false : $other_data->show_clear_button; // @mitesh@08052026#AuditScreenSettings;
        if($is_audit_edit == 1)
        {
            $data['show_save_as_draft'] = false;//To Hide save as draft btn in case of audit edit
            $data['show_clear_btn'] = false;//To hide clear btn in case of audit edit
        }
        // end@Mitesh05052025#FeatureAuditEdit

        //@mitesh@11062025#ScheduleIdInDraft = if fvf_schedule_id and if we are getting it from audit data then assign it for drafted audit to work smoothly
        //@mitesh@05102026#ScheduleVsNormalAudit - Restore schedule ids only when the saved audit belongs to the schedule. A My Forms draft stays a normal audit.
        $draftKeepsSchedule = $this->draftAuditKeepsScheduleLink(isset($other_data->audit_data) ? $other_data->audit_data : null);
        if(!$fvf_schedule_id && $draftKeepsSchedule)
        {
            $fvf_schedule_id = $other_data->audit_data->fvf_schedule_id;
        }
        if(!$fvf_schedule_interval_id && $draftKeepsSchedule && !empty($other_data->audit_data->fvf_schedule_interval_id))
        {
            $fvf_schedule_interval_id = $other_data->audit_data->fvf_schedule_interval_id;
        }
        $data['is_schedule_audit'] = (!empty($fvf_schedule_id) && (int) $fvf_schedule_id !== 0) ? 1 : 0;

        //@kiran@16032026 - get department from responsibilty list
        $departments = $this->getUserDepartments($apidata_responsbility);
        $data['departments'] = $departments;
        //@kiran@16032026 - End

        $data['user_id'] = $this->user_id; //@mitesh@30072024 - To pass user_id in drilldown api
        $data['fvf_main_form_id'] = $fvf_main_form_id;
        $data['sectionlist'] = $apidata->section_data;   //echo "<pre>"; print_r($apidata->section_data);die();
        $data['other_data'] = $apidata->other_data;
        $data['responsibility_list'] = $apidata_responsbility;
        $data['is_signature'] = $apidata->other_data->is_signature;
        $data['is_section_wise_audit'] = $apidata->other_data->is_section_wise_audit;
        $data['fvf_main_audit_id'] = !$is_clone_icon ? $fvf_main_audit_id : '';
        $data['clone_reference_audit_id'] = $is_clone_icon ? $fvf_main_audit_id : '';
        $data['fvf_section_id_audit'] = $fvf_section_id;
        $data['fvf_schedule_id'] = $fvf_schedule_id;
        $data['fvf_schedule_interval_id'] = $fvf_schedule_interval_id; //@kiran@22092026
        $data['columnstyle'] = $columnstyle;
        $data['location_id'] = $location_id;
        $data['form_unique_number'] = $form_unique_number;
        $data['linked_mainaudit_id'] = $linked_mainaudit_id;
        $data['previous_url'] = $_SERVER['HTTP_REFERER'];
        //vipin@01Nov2023
        $data['is_open_url'] = $is_open_url;
        $data['encode_url'] = $encode_url;
        $data['last_section_repeat_id'] = $last_section_repeat_id; //@mitesh@27052025#AllowEditSecondaryForm
        $data['last_question_repeat_id'] = $last_question_repeat_id; //@mitesh@18092025#PassLastQuestionRepeatId
        //end
        //$data['image_question_data'] = ($apidata->section_data[0]->question_data[0]->fvf_main_field_type == 'MultipleImage' OR $apidata->section_data[0]->question_data[0]->fvf_main_field_type == 'no_answer_type' OR $apidata->section_data[0]->question_data[0]->image_attachment) ? $apidata->section_data[0]->question_data[0] : "";
        //@kiran@30-5-23 camera open default onpage load
        $firstQuestionData = $apidata->section_data[0]->question_data[0] ?? null;
        $data['image_question_data'] = ($firstQuestionData && ($firstQuestionData->fvf_main_field_type == 'MultipleImage' || $firstQuestionData->image_attachment == 1)) ? $firstQuestionData : "";

        //@mitesh@24042026#SecondaryFormRepeatSection-ForAuditedSection
        if($last_section_repeat_id)
        {
            $data['show_save_as_draft'] = false;
        }
        //vipin@11Apr2024
        if ($redirect == 'tasktome_secondary') {
            $redirect_url = site_url() . "admin/web/formviaform/tasktome/secondary-form-list";
        }
        if ($redirect == 'tasktome_nc') {
            $redirect_url = site_url() . "admin/web/formviaform/tasktome/nc-list";
        }
        //@kiran@23052024#informationForm
        if ($redirect == 'workflow_list') {
            $redirect_url = site_url() . "admin/formviaform/gui/flow";
        }
        //end

        //@kiran@06062025#ncauditsclosurestatus
        if ($redirect == 'tasktome_ncaudits_detail') {
            $redirect_url = $backbtn ? base64_decode($backbtn) : $_SERVER['HTTP_REFERER'];
        }
        //end@kiran
        //@gunjan@05062025# for PQCS and NPD Upload
        if ($redirect == 'pqcs_upload') {
            $linkedMainForm = $this->db->where('fvf_main_form_id', $fvf_main_form_id)
                ->get('form_via_form_main_forms')          
                ->row();
            $linkedMainForm = $linkedMainForm->linked_main_form;
            $redirect_url = site_url() . "admin/formviaform/main/field/excel-upload/".$linkedMainForm;
        }
        //end

        //@kiran@30072024#ncsecondaryclosure
        if ($redirect == 'ncclosure_secondary') {
            $redirect_url = $_SERVER['HTTP_REFERER'];
        }
        //end

        $data['redirect_url'] = $redirect_url;
        $data['redirect'] = $redirect;

        /* @Maulik@10062024 - show dynamic report button in audit screen
        1: NC, 2: Secondary Form, 3: Approval (All), 4: Workflow, 5: Form Audit */
        if ($this->module_id) {
            $formIdMain = $mainFormlist->linked_main_form ? $mainFormlist->linked_main_form : $fvf_main_form_id;
            $data['audit_form_dynamic_buttons'] = $this->Sitefunction->fetchData(
                "modules_url",
                "module_id = " . $this->module_id . " AND FIND_IN_SET(5, is_button_location) > 0 AND checksheet_id = " . $formIdMain,
                "",
                "created_at",
                "desc"
            );
            //@Maulik@10062024 - Add Secondary form button here for secondary form audit
            if ($linked_mainaudit_id):
                $data['audit_form_dynamic_buttons'] = $this->Sitefunction->fetchData(
                    "modules_url",
                    "module_id = " . $this->module_id . " AND FIND_IN_SET(2, is_button_location) > 0 AND checksheet_id = " . $formIdMain,
                    "",
                    "created_at",
                    "desc"
                );
            endif;
        }
        //@end@maulik

        $data['main_form_data'] = $mainFormlist;
        $data['module_id'] = isset($this->module_id) ? $this->module_id : ''; // #maulik@18062024 - add module_id

        //@mitesh@21062024-ttm_secondary_form_view = get main form data if have any and pass it to view - (In case of the form is secondary form)
        $data['main_form'] = false; //Initially set the value = false
        $data['reference_screen_name'] =  $this->input->get("reference_screen_name"); //@mitesh@24062024-To identify from where the request has came 
        $data['isTTMClosureForm'] = false; //@mitesh@24062024-To hide/show closureform nc details on question list screen

        if ($data['reference_screen_name'] == 'ttmnclist') {
            $data['isTTMClosureForm'] = true;
            $nc_audit_id = $this->input->get("nc_audit_id");
            $url = site_url() . "api/v3/formviaform/audit-detail-nc/" . $nc_audit_id . "?user_id=" . $this->user_id . "&module_id=" . $this->module_id . "&fvf_main_ans_id=" . $nc_id . "&screen_name=nc_closure";
            $data['ncDetails'] = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization);
            $data['dynamic_labels'] = $this->Sitefunction->getDynamicLabel($this->user_id, $this->module_id);
            //$data['url_nc_audit_id'] = $nc_audit_id;
            $data['url_nc_audit_id'] = $nc_id; //@kiran@27062024
            $data['user_id'] = $this->user_id;
            $data['module_id'] = $this->module_id;
            $data['authorization'] = $this->Authorization;
        }

        //@mitesh@11072024-T0 hide/show main form details on above of seconday form question list, based on flag
        $is_detailbtn_form = $this->input->get('is_detailbtn_form');
        $is_detailbtn_form = ($is_detailbtn_form && $is_detailbtn_form == 1) ? true : false;
        $data['is_detailbtn_form'] = $is_detailbtn_form;

        //@mitesh@28042026#SecondaryFormRepeatSection#getSecondaryFromDetailInRepeatSection
        $repeat_section = $this->input->get('repeat_section'); 
        $repeat_section = ($repeat_section && $repeat_section == 1) ? true : false;
        $data['repeat_section'] = $repeat_section;
        //end@mitesh@28042026#SecondaryFormRepeatSection#getSecondaryFromDetailInRepeatSection
        
        if ($linked_mainaudit_id && $is_detailbtn_form) //if $linked_mainaudit_id value exist then the form is secondary form 
        {
            $data['reference_screen_name'] = 'secondary_form';
            //@mitesh@28042026#SecondaryFormRepeatSection#getSecondaryFromDetailInRepeatSection -- Added &repeat_section=1
            $url = site_url() . "api/v4/formviaform/audit-detail-forms-new/" . $linked_mainaudit_id . "?user_id=" . $this->user_id . "&module_id=" . $this->module_id . "&screen_name=question_list&repeat_section=1";
            $mainFormData = $this->Sitefunction->callAPIv5("GET", $url, "", $this->Authorization);
            $data['main_form'] = $mainFormData;
            if (!isset($data['dynamic_labels'])) {
                $data['dynamic_labels'] = $this->Sitefunction->getDynamicLabel($this->user_id, $this->module_id);
            }
            $data['page_screen'] = "task_to_me_secondary"; //@mitesh@29122025#ShowPlusIcon
        }
        else if($repeat_section) // //@mitesh@28042026#SecondaryFormRepeatSection#getSecondaryFromDetailInRepeatSection
        {
            $data['reference_screen_name'] = 'secondary_form';
            $url = site_url() . "api/v4/formviaform/audit-detail-forms-new/" . $fvf_main_audit_id . "?user_id=" . $this->user_id . "&module_id=" . $this->module_id . "&screen_name=question_list&repeat_section=1";
            $mainFormData = $this->Sitefunction->callAPIv5("GET", $url, "", $this->Authorization);
            $data['main_form'] = $mainFormData;
            if (!isset($data['dynamic_labels'])) {
                $data['dynamic_labels'] = $this->Sitefunction->getDynamicLabel($this->user_id, $this->module_id);
            }
        }

        //@mitesh@28042026#OpenUrlSecondaryFormShowMainFormDetails - Show only in workspace and only for SJOT module
        $data['showMainFormDetailsOpenUrl'] = false;
        if($_SERVER['HTTP_HOST'] == 'web.dfos.co' && strpos($_SERVER['REQUEST_URI'], 'workspace') && $this->module_id == 2060)
        {
            $data['showMainFormDetailsOpenUrl'] = true;
        }

        if($is_open_url)
        {
            $url = site_url() . "api/v4/formviaform/audit-detail-forms-new/" . $linked_mainaudit_id . "?user_id=" . $this->user_id . "&module_id=" . $this->module_id . "&screen_name=question_list&is_open_url=" . $is_open_url;
            $mainFormData = $this->Sitefunction->callAPIv5("GET", $url, "", $this->Authorization);
            $data['main_form'] = $mainFormData;
            if (!isset($data['dynamic_labels'])) {
                $data['dynamic_labels'] = $this->Sitefunction->getDynamicLabel($this->user_id, $this->module_id);
            }
        }

        //@mitesh@10042026#preview-all-sections
        $showPreviewButton = $other_data->show_preview_button;
        $data['submit_button_label'] = $other_data->submit_button_label;
        $data['save_as_draft_button_label'] = $other_data->save_as_draft_button_label;
        $isInformationForm = isset($mainFormlist->is_informationform) && (int) $mainFormlist->is_informationform === 1;
        $data['showConfirmationOnLastSectionSubmit'] = !$isInformationForm && !empty($other_data->show_confirmation_on_last_section_submit);//@mitesh@28052026#PreviewMandatoryFlag
        $data['confirmation_message'] = $other_data->confirmation_message ?? '';//@mitesh@28052026#PreviewMandatoryFlag

        if($fvf_main_audit_id)
        {
            $totalSections = $this->Sitefunction->get_total_sections($fvf_main_form_id);
            $data['totalSections'] = $totalSections;
            $totalAuditedSections = $this->Sitefunction->get_total_audited_sections($fvf_main_audit_id);
            $data['totalAuditedSections'] = $totalAuditedSections;
            if(!$isInformationForm && !$data['showConfirmationOnLastSectionSubmit'] && $totalSections == $totalAuditedSections+1)
            {
                $moduleDepartment = $this->db->query("SELECT module_department FROM modules WHERE module_id = (SELECT module_id FROM form_via_form_main_forms WHERE fvf_main_form_id = '" . (int) $fvf_main_form_id . "' )")->row();
                $moduleDepartment = $moduleDepartment ? $moduleDepartment->module_department : null;
                if($_SERVER['HTTP_HOST'] == HERO_URL && in_array($moduleDepartment, [2]))#2=PQCS Vendor in Hero
                {
                    $data['showConfirmationOnLastSectionSubmit'] = true;
                    if(empty($data['confirmation_message']))
                    {
                        $data['confirmation_message'] = "Please click on the 'Preview' button to view all section answers.";
                    }
                }
            }
        }

        $data['showPreviewButton'] = $showPreviewButton;

        //end@mitesh@10042026#preview-all-sections

        //...@mitesh@21062024-ttm_secondary_form_view
        set_audit_previous_url_cookie(current_url() . '?' . $_SERVER['QUERY_STRING']);

        //Generate Custom Csrf Token //@mitesh@25102024
        //$token = generate_csrf_token("custom_csrf_token_fvf_web_audit_controller");
        //$data['csrf'] = $token;
        $data['alarm_id'] = $alarm_id;
        $data['token'] = $this->Authorization; 
        
        // echo "<pre>";
        // print_r($data);
        // die;
        $this->load->view('form_via_form/webaudit/main/v3/formviaform_mainform_audit_screen', $data);
    }

    public function getDynamicLabel()
    {
        $labelApi = site_url() . "api/v3/common/dynamiclabel/label-list?user_id=" . $this->user_id . "&module_id=" . $this->module_id . "&is_web=1"; //."&is_flag=1"
        $labelData = $this->Sitefunction->callAPI("GET", $labelApi, "", "");
        if (empty($labelData)) {
            $labelData = (object) array(
                "approval_date_details" => "Approval Date",
                "approved_by_details" => "Approved By",
                "approval_remark_details" => "Approval Remark",
                "approval_status_details" => "Approval Status",
                "audit_qr_details" => "Audit QR",
                "audit_date_details" => "Audit Date",
                "submitted_by_details" => "Submitted By",
                "submission_duration_details" => "Submission Duration",
                "app_question" => "Question",
                "app_answer" => "Answer",
                "main_form_answer" => "Main Form Answer"
            );
        }
        return $labelData;
    }

    // public function fetchDataNew($table, $where, $select = "*", $order_by = false, $order_direction = false) {
    //     $this->db->select($select);
    //     $this->db->from($table);
    //     if (is_array($where)) {
    //         foreach ($where as $key => $value) {
    //             $this->db->where($key, $value);
    //         }
    //     } else {
    //         $this->db->where($where, NULL, FALSE); // Set third parameter to FALSE for raw SQL
    //     }
    //     if ($order_by) {
    //         $this->db->order_by($order_by, $order_direction);
    //     }
    //     $query = $this->db->get();
    //     return $query->result();
    // }

    public function openUrlFormFields($fvf_main_form_id) #Not in use as confirmed with kiran @mitesh@02072024
    {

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

        #Not in use as confirmed with kiran @mitesh@02072024
        $url  = site_url() . "api/v2/formviaform/mainform/questions/new/sectionwise/openurl/new?fvf_main_form_id=" . $fvf_main_form_id . "&user_id=" . $user_id . "&fvf_section_id=" . $fvf_section_id . "&fvf_main_audit_id=" . $fvf_main_audit_id;

        $apidata = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization);


        $url  = site_url() . "api/v1/checksheet/audit/task/responsibility_list/openurl/new?user_id=" . $user_id . "&module_id=" . $module_id . "&form_id=" . $fvf_main_form_id . "&company_id=" . $company_id;


        $apidata_responsbility = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization);

        /* infra */
        $other_data = $apidata->other_data;
        $form_id = $fvf_main_form_id;

        if ($other_data->is_fvf_main_site) {
            $url_infra = site_url() . "api/v2/infra/sitelist?user_id=" . $this->user_id . "&id=" . $form_id . "&type=form_via_form_mainform&schedule_id=" . $fvf_schedule_id;
            $sitelist = $this->Sitefunction->callAPI("GET", $url_infra, "", $this->Authorization);
            $data['sitelist'] = $sitelist;
        }
        if (!$other_data->is_fvf_main_site && $other_data->is_fvf_main_plant) {
            $url_infra = site_url() . "api/v2/infra/plantlist?user_id=" . $this->user_id . "&id=" . $form_id . "&type=form_via_form_mainform&schedule_id=" . $fvf_schedule_id;
            $plantlist = $this->Sitefunction->callAPI("GET", $url_infra, "", $this->Authorization);
            $data['plantlist'] = $plantlist;
        }
        if (!$other_data->is_fvf_main_plant && $other_data->is_fvf_main_area) {
            $url_infra = site_url() . "api/v2/infra/arealist?user_id=" . $this->user_id . "&id=" . $form_id . "&type=form_via_form_mainform&schedule_id=" . $fvf_schedule_id;
            $arealist = $this->Sitefunction->callAPI("GET", $url_infra, "", $this->Authorization);
            $data['arealist'] = $arealist;
        }
        if (!$other_data->is_fvf_main_area && $other_data->is_fvf_main_resource) {
            $url_infra = site_url() . "api/v2/infra/resourcelist?user_id=" . $this->user_id . "&id=" . $form_id . "&type=form_via_form_mainform&schedule_id=" . $fvf_schedule_id;
            $resourcelist = $this->Sitefunction->callAPI("GET", $url_infra, "", $this->Authorization);
            $data['resourcelist'] = $resourcelist;
        }
        if (!$other_data->is_fvf_main_resource && $other_data->is_fvf_main_subresource) {
            $url_infra = site_url() . "api/v2/infra/subresourcelist?user_id=" . $this->user_id . "&id=" . $form_id . "&type=form_via_form_mainform&schedule_id=" . $fvf_schedule_id;
            $subresourcelist = $this->Sitefunction->callAPI("GET", $url_infra, "", $this->Authorization);
            $data['subresourcelist'] = $subresourcelist;
        }
        /* end */

        $mainFormlist = $this->Sitefunction->getIdWiseData("form_via_form_main_forms", "fvf_main_form_id", $fvf_main_form_id);
        $columnstyle = $mainFormlist->fvf_main_form_style == 1 ? 'col-md-12' : ($mainFormlist->fvf_main_form_style == 2 ? 'col-md-6' : 'col-md-4');

        $moduledata = $this->Sitefunction->fetchData("modules", array("module_id" => $module_id), "module_id,module_name,audit_form_style");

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

        $this->load->view('form_via_form/webaudit/main/formviaform_mainform_fields_open_url', $data);
    }
    function infraPlantlist()
    {
        $site_id = $this->input->get("site_id");
        $form_id = $this->input->get("form_id");
        $fvf_schedule_id = $this->input->get("fvf_schedule_id");
        $is_open_url = $this->input->get("is_open_url");

        if ($site_id) {
            $url_infra = site_url() . "api/v2/infra/plantlist?user_id=" . $this->user_id . "&id=" . $form_id . "&type=form_via_form_mainform&site_id=" . $site_id . "&schedule_id=" . $fvf_schedule_id . "&is_open_url=" . $is_open_url;
            $plantlist = $this->Sitefunction->callAPI("GET", $url_infra, "", $this->Authorization);
            print_r(json_encode($plantlist));
        }
    }
    function infraArealist()
    {
        $plant_id = $this->input->get("plant_id");
        $form_id = $this->input->get("form_id");
        $fvf_schedule_id = $this->input->get("fvf_schedule_id");
        $is_open_url = $this->input->get("is_open_url");
        if ($plant_id) {
            $url_infra = site_url() . "api/v2/infra/arealist?user_id=" . $this->user_id . "&id=" . $form_id . "&type=form_via_form_mainform&plant_id=" . $plant_id . "&schedule_id=" . $fvf_schedule_id . "&is_open_url=" . $is_open_url;
            $arealist = $this->Sitefunction->callAPI("GET", $url_infra, "", $this->Authorization);
            print_r(json_encode($arealist));
        }
    }

    /*  get line by area for form/checklist
    *   Created By: Vipin
    *   Created At: 08Aug2023
    */
    function infraLinelist()
    {
        $area_id = $this->input->get("area_id");
        $form_id = $this->input->get("form_id");
        $fvf_schedule_id = $this->input->get("fvf_schedule_id");
        $is_open_url = $this->input->get("is_open_url");
        if ($area_id) {
            $url_infra = site_url() . "api/v2/infra/linelist?user_id=" . $this->user_id . "&id=" . $form_id . "&type=form_via_form_mainform&area_id=" . $area_id . "&schedule_id=" . $fvf_schedule_id . "&is_open_url=" . $is_open_url;
            $linelist = $this->Sitefunction->callAPI("GET", $url_infra, "", $this->Authorization);
            print_r(json_encode($linelist));
        }
    }

    /*  get resource by line for form/checklist
    *   Created By: Vipin
    *   Created At: 08Aug2023
    */
    function infraResourceLinelist()
    {
        $line_id = $this->input->get("line_id");
        $form_id = $this->input->get("form_id");
        $fvf_schedule_id = $this->input->get("fvf_schedule_id");
        if ($line_id) {
            $url_infra = site_url() . "api/v2/infra/resourcelinelist?user_id=" . $this->user_id . "&id=" . $form_id . "&type=form_via_form_mainform&line_id=" . $line_id . "&schedule_id=" . $fvf_schedule_id;
            $resourcelinelist = $this->Sitefunction->callAPI("GET", $url_infra, "", $this->Authorization);
            print_r(json_encode($resourcelinelist));
        }
    }

    function infraResourcelist()
    {
        $area_id = $this->input->get("area_id");
        $form_id = $this->input->get("form_id");
        $fvf_schedule_id = $this->input->get("fvf_schedule_id");
        if ($area_id) {
            $url_infra = site_url() . "api/v2/infra/resourcelist?user_id=" . $this->user_id . "&id=" . $form_id . "&type=form_via_form_mainform&area_id=" . $area_id . "&schedule_id=" . $fvf_schedule_id;
            $resourcelist = $this->Sitefunction->callAPI("GET", $url_infra, "", $this->Authorization);
            print_r(json_encode($resourcelist));
        }
    }
    function infraSubResourcelist()
    {
        $resource_id = $this->input->get("resource_id");
        $fvf_schedule_id = $this->input->get("fvf_schedule_id");
        $form_id = $this->input->get("form_id");
        if ($resource_id) {
            $url_infra = site_url() . "api/v2/infra/subresourcelist?user_id=" . $this->user_id . "&id=" . $form_id . "&type=form_via_form_mainform&resource_id=" . $resource_id . "&schedule_id=" . $fvf_schedule_id;
            $subresourcelist = $this->Sitefunction->callAPI("GET", $url_infra, "", $this->Authorization);
            print_r(json_encode($subresourcelist));
        }
    }

    function is_base64($string)
    {
        // Check if string matches base64 pattern
        if (preg_match('/^[a-zA-Z0-9\/\r\n+]*={0,2}$/', $string)) {
            // Decode and encode the string
            $decoded = base64_decode($string, true);
            if ($decoded !== false && base64_encode($decoded) === $string) {
                return $decoded;
            }
        }
        return false;
    }

    public function mainFormAuditSuccess()
    {
        #openurl_redirect - @mitesh@02082024
        $link = $_GET['link'];
        $redirectionURL = "";
        $mainFormId = $this->is_base64($link);
        if ($mainFormId) {
            $mainFormlist = $this->Sitefunction->getIdWiseData("form_via_form_main_forms", "fvf_main_form_id", $mainFormId);
            $redirectionURL = $mainFormlist->is_redirection_url ? $mainFormlist->nc_form_redirect_url : false;
        }
        #openurl_redirect - @mitesh@02082024-end
        $this->load->view('form_via_form/webaudit/main/form_via_form_success', ['redirectionURL' => $redirectionURL]);
    }

    public function mainFormAuditStore()
    {
        $isAjaxCall = $this->input->is_ajax_request(); //@mitesh@08012025
        $ajaxResponse = [
            'status' => false,
            'message' => 'Something went wrong! Please try again',
            'redirection_url' => site_url() . "admin/web/formviaform/main/formlist",
            'csrf_token' => ''
        ];

        //Validate CSRF token
        //validateCsrf("custom_csrf_token_fvf_web_audit_controller",$isAjaxCall); //@mitesh@25102024 -- Do comment this in case of any issue in submission so it will works fine as before #comment_csrf

        /*
        ##comment_csrf
        if ($isAjaxCall) {
            $token = generate_csrf_token("custom_csrf_token_fvf_web_audit_controller");
            $ajaxResponse['csrf_token'] = $token;
        }
        */
        // by date picker => 06-2024,  > 2024-02
        // echo '<pre>';print_r($_REQUEST); echo '</pre>';exit;

        /*
        ** @mitesh@23092024 - get back url value from hidden input 
        ** Purpose : After submission redirect the user to back page
        */
        $backbtn = $this->input->post("backbtn");
        //@mitesh@15072026#LongBackUrlManagement - Persist / resolve back URL via session so long base64 values are not re-appended into redirects
        $resolvedBack = resolve_audit_backbtn($backbtn); //@mitesh@15072026#LongBackUrlManagement
        $backbtn = $resolvedBack['encoded']; //@mitesh@15072026#LongBackUrlManagement
        $backUrlFromSession = $resolvedBack['url']; //@mitesh@15072026#LongBackUrlManagement
        
        //@mitesh@10112025#RedirectUserFromWhereItCame-ActivityList-TabularView Or Card View
        $audit_view_type = $this->input->post("audit_view_type");
        $activity_list_url = $audit_view_type == "tabular" ? "admin/web/formviaform/main/auditedforms-table-view":"admin/web/formviaform/main/auditedforms";
        //end@mitesh@10112025#RedirectUserFromWhereItCame-ActivityList-TabularView Or Card View

        //@kiran@11022026#tableviewuisession
        $activity_view_type = $this->session->userdata('activity_view_type');
        if($activity_view_type && $activity_view_type == 'table_view'){
            $activity_list_url = "admin/web/formviaform/main/auditedforms-table-view";
        }
        //end@kiran@11022026#tableviewuisession

        /*
        ** @mitesh@18102024 - reference_answer_id 
        */
        $referenceAnswerId = $this->input->post('reference_answer_id');
        $referenceModuleId = $this->input->post('ref_module_id');
        if ($referenceModuleId && $referenceModuleId != $this->module_id) {
            $this->module_id = $referenceModuleId;
        }

        /*
        ** @mitesh@25092024 - $isLinkedMainFormIsClosureForm => To identify if linked main form is closure form
        ** Purpose :: if its value is true then after submission of secondary form it will be redirected from where it came
        */
        $isLinkedMainFormIsClosureForm = $this->input->post('isLinkedMainFormIsClosureForm');

        $isDraft = $this->input->post("is_draft"); //@mitesh-saveasdraft
        $fvf_main_ans_id = $this->input->post("fvf_main_ans_id"); //@mitesh-saveasdraft-To identify new and old questions in case of repeat section

        $isRepeatSection = $this->input->post("is_repeat_section"); //@mitesh-saveasdraft@09072024 - To identify if section is repeat section or not
        $last_section_repeat_id = $this->input->post('last_section_repeat_id'); //@mitesh@27052025#AllowEditSecondaryForm
        $last_question_repeat_id = $this->input->post('last_question_repeat_id'); //@mitesh@18092025#PassLastQuestionRepeatId
        $section_repeat_id = $this->input->post('section_repeat_id'); //@mitesh@16092025#FeatureAuditEdit

        $fvf_main_form_id = $this->input->post("fvf_main_form_id");
        $mainFormlist = $this->Sitefunction->getIdWiseData("form_via_form_main_forms", "fvf_main_form_id", $fvf_main_form_id);
        $isValidSubmission = false;
        if ($mainFormlist) {
            if ($mainFormlist->module_id == $this->module_id && $mainFormlist->company_id == $this->company_id) {
                $isValidSubmission = true;
            }
        }

        if (isset($_POST['alarm_notification_id']) && isset($_POST['alarm_type']) && $_POST['alarm_type'] == 'alarm_audit') {
            $isValidSubmission = true;
        }

        $nc_id = $this->input->post('nc_id');

        if (!$isValidSubmission && !$nc_id) {
            $errorMessage = "Invalid submission! Please re-select the module and try again";

            if ($isAjaxCall) {
                $ajaxResponse['message'] = $errorMessage;
                $ajaxResponse['redirect_from'] = 1;
                $ajaxResponse['redirection_url'] = site_url() . "admin/web/formviaform/main/formlist";
                $this->sendSaveAuditAjaxResponse($ajaxResponse);
            } else {
                $this->session->set_flashdata('error', $errorMessage);
                redirect(site_url() . "admin/web/formviaform/main/formlist");
            }
        }

        //open url vipin@01Nov2023
        $is_open_url = $this->input->post('is_open_url');
        $encode_url = $this->input->post('encode_url');

        //end
        $fvf_section_id = $this->input->post("fvf_section_id");
        $fvf_section_name = $this->input->post("fvf_section_name");
        $fvf_main_field_id = $this->input->post("fvf_main_field_id");
        $fvf_main_field_name = $this->input->post("fvf_main_field_name");
        $fvf_main_field_type = $this->input->post("fvf_main_field_type");
        $question_repeat_id = $this->input->post("question_repeat_id");//@mitesh@18092025#PassRepeatQuestionId
        $is_question_disabled = $this->input->post("is_question_disabled");//@mitesh@15062026#MultiUserSecondaryForm - Receive disabled-question flag from form to preserve draft answer owner on submit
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
        $auditor_signature = $this->input->post("auditor_signature", FALSE);

        $opt_question_id = $this->input->post("opt_question_id");
        $opt_question_name = $this->input->post("opt_question_name");
        $answer_type = $this->input->post("answer_type");

        //@mitesh@31012025 #StoreHiddenQuestionId
        $ans_opt_question_id = $this->input->post("ans_opt_question_id");
        $ans_opt_question_value = $this->input->post("ans_opt_question_value");
        $fvf_main_op_quest_audit_id = $this->input->post("fvf_main_op_quest_audit_id");//@mitesh@02072025#HiddenQuestionDrillDown
        $hidden_answer_remark = $this->input->post("hidden_answer_remark");//@mitesh@24072025#NextLevelHiddenQuestionRemark

        $option_question_answer = $this->input->post("option_question_answer");
        $option_question_answer = ($option_question_answer && is_array($option_question_answer)) ? array_filter($option_question_answer) : [];

        $fvf_section_id_audit = $this->input->post("fvf_section_id_audit");
        $fvf_main_audit_id = $this->input->post("fvf_main_audit_id");

        $fvf_schedule_id = $this->input->post("fvf_schedule_id");
        $fvf_schedule_interval_id = $this->input->post("fvf_schedule_interval_id"); //@kiran@22092026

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
        $is_fvf_main_proxydate = $this->input->post('is_fvf_main_proxydate'); //@mitesh@11072024-To identify if proxy_date is Month selected or date selected
        $proxy_date = $this->input->post("proxy_date");
        // @shraddha#17062024
        if (!empty($proxy_date) && $is_fvf_main_proxydate == 1) { //@mitesh@11072024-To identify if proxy_date is Month selected or date selected
            $currDate = '01';
            $proxy_date = $proxy_date . '-' . $currDate;
        } //End

        $is_process_termination = $this->input->post("is_process_termination_val");

        //Alarm Closure
        $alarm_notification_id = $this->input->post("alarm_notification_id");
        $alarm_type = $this->input->post("alarm_type");
        $closure_module_id = $this->input->post("closure_module_id");

        $answer_number_value = $this->input->post("answer_number_value");

        // @maulik@21062024 - enable attachment value store in db
        $answer_attachment = $this->input->post("answer_attachment");

        $audit_duration = $this->input->post("audit_duration");

        $is_nc_hold = $this->input->post("is_nc_hold");

        $form_unique_number = $this->input->post("form_unique_number");

        $answer_image_local = $this->input->post("answer_image_local");
        $is_local_directory = $this->input->post("is_local_directory");
        $marked_nc_type = $this->input->post("marked_nc_type");
        //print_r($marked_nc_type); die; 
        $is_na = $this->input->post("is_na");

        // @mitesh@24022026#NotAuditedButton
        $is_not_audited = $this->input->post("is_not_audited");
        // @Nilesh@30062026##-voice recording file get
        $voice_recording_file = $this->input->post("voice_recording_file");

        $nc_id = $this->input->post('nc_id');
        //add is_secondary_audit,linked_mainaudit_id,previous_url for secondary form data submission #vipin@15may2023
        $is_secondary_audit = $this->input->post('is_secondary_audit');
        $linked_mainaudit_id = $this->input->post('linked_mainaudit_id');
        $previous_url = $this->input->post('previous_url');
        //add fvf_main_field_option_id #vipin@16Jan2024
        $fvf_main_field_option_id = $this->input->post('fvf_main_field_option_id');
        //vipin@11Apr2024
        $redirect_url = $this->input->post("redirect_url");
        $redirect = $this->input->post("redirect");

        //@kiran@23052025 - Pass flag in submit api on audit edit
        $is_audit_edit = $this->input->post('is_audit_edit');

        //@kiran@06062025#allowauditresubmit - 386658 - User clicked on resubmit button
        $is_resubmit_icon = $this->input->post('is_resubmit_icon');

        //@mitesh@08092025#RepeatQuestion
        $user_id = $this->input->post("user_id");
        //@kiran@16092025#reschedulebutton - 394460 - Feature - Dynamic Button for Schedule (Re-Schedule) - Pass data of reschedule button
        $botref_schedule_id = $this->input->post("botref_schedule_id");
        //end@kiran@16092025#reschedulebutton

        $fvf_main_field_option_value = $this->input->post('fvf_main_field_option_value'); //@mitesh@01102025

        if (empty($is_secondary_audit)) {
            $is_secondary_audit = 0;
        }

        if (empty($linked_mainaudit_id)) {
            $linked_mainaudit_id = 0;
        }

        if (!$fvf_main_form_id || !$fvf_main_field_id) {
            $errorMessage = "Requested form is not found. Please check and try again";
            if ($isAjaxCall) {
                $ajaxResponse['message'] = $errorMessage;
                $ajaxResponse['redirect_from'] = 2;
                $ajaxResponse['redirection_url'] = $_SERVER['HTTP_REFERER'];
                $this->sendSaveAuditAjaxResponse($ajaxResponse);
            } else {
                $this->session->set_flashdata('error', $errorMessage);
                redirect($_SERVER['HTTP_REFERER']);
            }
        }

        if($linked_mainaudit_id)
        {
            //@mitesh@05062026#UnauthorizedAccessCheckFromIfBlockStatus - Check ifblock status to verify logged in user is authorized to access this secondary form
            $this->checkIfBlockStatusAuthorization($fvf_main_form_id, $linked_mainaudit_id,$is_open_url);
            //end@mitesh@05062026#UnauthorizedAccessCheckFromIfBlockStatus
        }
        
        $form_answer_json = array();

        $answer = is_array($answer) ? $answer : [];
        $audit_temp_image = is_array($audit_temp_image) ? $audit_temp_image : [];
        $answer_number_value = is_array($answer_number_value) ? $answer_number_value : [];
        $user_id = is_array($user_id) ? $user_id : [];
        $is_question_disabled = is_array($is_question_disabled) ? $is_question_disabled : [];
        $fvf_main_ans_id = is_array($fvf_main_ans_id) ? $fvf_main_ans_id : [];
        $is_nc_marked = is_array($is_nc_marked) ? $is_nc_marked : [];
        $nc_remark = is_array($nc_remark) ? $nc_remark : [];
        $is_rnc = is_array($is_rnc) ? $is_rnc : [];
        $answer_remark = is_array($answer_remark) ? $answer_remark : [];
        $is_improvement = is_array($is_improvement) ? $is_improvement : [];
        $workflow_userids = is_array($workflow_userids) ? $workflow_userids : [];
        $workflow_type = is_array($workflow_type) ? $workflow_type : [];
        $workflow_target_date = is_array($workflow_target_date) ? $workflow_target_date : [];
        $workflow_manual_targetdate = is_array($workflow_manual_targetdate) ? $workflow_manual_targetdate : [];
        $workflow_manual_user_id = is_array($workflow_manual_user_id) ? $workflow_manual_user_id : [];
        $workflow_ncform_id = is_array($workflow_ncform_id) ? $workflow_ncform_id : [];
        $task_responsibility_id = is_array($task_responsibility_id) ? $task_responsibility_id : [];
        $task_target_date = is_array($task_target_date) ? $task_target_date : [];
        $opt_question_id = is_array($opt_question_id) ? $opt_question_id : [];
        $opt_question_name = is_array($opt_question_name) ? $opt_question_name : [];
        $answer_type = is_array($answer_type) ? $answer_type : [];
        $ans_opt_question_id = is_array($ans_opt_question_id) ? $ans_opt_question_id : [];
        $ans_opt_question_value = is_array($ans_opt_question_value) ? $ans_opt_question_value : [];
        $fvf_main_op_quest_audit_id = is_array($fvf_main_op_quest_audit_id) ? $fvf_main_op_quest_audit_id : [];
        $hidden_answer_remark = is_array($hidden_answer_remark) ? $hidden_answer_remark : [];
        $is_value = is_array($is_value) ? $is_value : [];
        $is_value_hideq = is_array($is_value_hideq) ? $is_value_hideq : [];
        $answer_attachment = is_array($answer_attachment) ? $answer_attachment : [];
        $is_nc_hold = is_array($is_nc_hold) ? $is_nc_hold : [];
        $marked_nc_type = is_array($marked_nc_type) ? $marked_nc_type : [];
        $is_na = is_array($is_na) ? $is_na : [];
        $is_not_audited = is_array($is_not_audited) ? $is_not_audited : [];
        $voice_recording_file = is_array($voice_recording_file) ? $voice_recording_file : [];
        $fvf_main_field_option_id = is_array($fvf_main_field_option_id) ? $fvf_main_field_option_id : [];
        $fvf_main_field_option_value = is_array($fvf_main_field_option_value) ? $fvf_main_field_option_value : [];
        $question_repeat_id = is_array($question_repeat_id) ? $question_repeat_id : [];
        $isRepeatSection = is_array($isRepeatSection) ? $isRepeatSection : [];

        //@mitesh@27052025#ExternalAPI_Decode_Json
        $externalJsonData = $this->input->post('externalJsonData');
        if($externalJsonData)
        {
            $externalJsonData = json_decode(base64_decode($externalJsonData));
        }

        foreach ($fvf_main_field_id as $key => $section_value) {

            $array_final = array();

            $array_final['fvf_section_id'] = $key;
            $array_final['fvf_section_name'] = $fvf_section_name[$key];
            $array_final['is_repeat_section'] = isset($isRepeatSection[$key]) ? $isRepeatSection[$key] : 0; //@mitesh@saveasdraft@09072024-To identify if section is repeat section or not

            $question_ar = array();

            foreach ($section_value as $keyA => $value_key) {

                $data_ar = array();

                foreach ($value_key as $keyQ => $value_qkey) {
                    foreach ($value_qkey as $keyRepeatQ => $valueRepeatQ) {

                        $field_array = array(
                            "user_id" => $user_id[$key][$keyA][$keyQ][$keyRepeatQ],//@mitesh@08092025#RepeatQuestion
                            "fvf_main_field_id" => $fvf_main_field_id[$key][$keyA][$keyQ][$keyRepeatQ],
                            "fvf_main_field_name" => $fvf_main_field_name[$key][$keyA][$keyQ][$keyRepeatQ],
                            "fvf_main_field_type" => $fvf_main_field_type[$key][$keyA][$keyQ][$keyRepeatQ],
                            "question_repeat_id" => $last_question_repeat_id?($last_question_repeat_id++):$question_repeat_id[$key][$keyA][$keyQ][$keyRepeatQ],
                            "is_question_disabled" => $is_question_disabled[$key][$keyA][$keyQ][$keyRepeatQ],//@mitesh@15062026#MultiUserSecondaryForm - Pass disabled flag in answer JSON for section-wise submit API
                            "answer" => isset($answer[$key][$keyA][$keyQ][$keyRepeatQ]) ? $answer[$key][$keyA][$keyQ][$keyRepeatQ] : "",
                            "fvf_main_field_option_value" => isset($fvf_main_field_option_value[$key][$keyA][$keyQ][$keyRepeatQ]) ? $fvf_main_field_option_value[$key][$keyA][$keyQ][$keyRepeatQ] : "", //@mitesh@01102025
                            "fvf_main_ans_id" => isset($fvf_main_ans_id[$key][$keyA][$keyQ][$keyRepeatQ]) ? $fvf_main_ans_id[$key][$keyA][$keyQ][$keyRepeatQ] : "", //@mitesh@saveasdraft - To identify if answered question is new or drafted one in case of repeat section specially
                            "voice_recording_file" => isset($voice_recording_file[$key][$keyA][$keyQ][$keyRepeatQ]) ? $voice_recording_file[$key][$keyA][$keyQ][$keyRepeatQ] : "" //@Nilesh@30062026##-Save voice recording file in db
                        );

                        //Multi Answer
                        if ($fvf_main_field_type[$key][$keyA][$keyQ][$keyRepeatQ] == 'MultipleImage' && $answer[$key][$keyA][$keyQ][$keyRepeatQ]) {
                            $field_array['answer'] = implode(',', $answer[$key][$keyA][$keyQ][$keyRepeatQ]);
                        }

                        //@mitesh@03022026#ApiMultipleSelect
                        if ($fvf_main_field_type[$key][$keyA][$keyQ][$keyRepeatQ] == 'Api' && $answer[$key][$keyA][$keyQ][$keyRepeatQ]) {
                            $field_array['answer'] = implode(',', $answer[$key][$keyA][$keyQ][$keyRepeatQ]);
                        }

                        //Multi Answer Image
                        if ($audit_temp_image[$key][$keyA][$keyQ][$keyRepeatQ]) {
                            $field_array['audit_temp_image'] = implode(',', $audit_temp_image[$key][$keyA][$keyQ][$keyRepeatQ]);
                        }

                        /*if($is_local_directory && $answer_image_local[$key][$keyA][$keyQ][$keyRepeatQ]){
                            $img_locals = array_filter($answer_image_local[$key][$keyA][$keyQ][$keyRepeatQ]);
                            $audit_temp_image_local = array();
                            foreach($img_locals as $img){
                                $img_ex = explode('.',$img);
                                $newPath = IMAGES_UPLOAD_DISPLAY_PATH."form_via_form/answer_images/";
                                $curr_time = strtotime(CURRENT_DATETIME);
                                $imagename = $curr_time.random_int(10,50).".".$img_ex[1];
                                $newName  = $newPath.$imagename;
                                $copied = copy($img , $newName);
                                if (($copied)) {
                                    $audit_temp_image_local[] = $imagename;
                                    unlink($img);//Remove image from directory
                                }
                            }
                            $field_array['audit_temp_image'] = $audit_temp_image_local ?implode(',',$audit_temp_image_local) : "";
                        }*/

                        $field_array['is_nc_marked'] = isset($is_nc_marked[$key][$keyA][$keyQ][$keyRepeatQ]) ? $is_nc_marked[$key][$keyA][$keyQ][$keyRepeatQ] : 0;

                        $field_array['answer_number_value'] = "";
                        if ($answer_number_value[$key][$keyA][$keyQ][$keyRepeatQ]) {
                            $field_array['answer_number_value'] = is_array($answer_number_value[$key][$keyA][$keyQ][$keyRepeatQ]) ? implode(',', array_filter($answer_number_value[$key][$keyA][$keyQ][$keyRepeatQ])) : [];
                        }

                        // @maulik@21062024 - asnwer_attachment value
                        $field_array['answer_attachment'] = isset($answer_attachment[$key][$keyA][$keyQ][$keyRepeatQ]) ? $answer_attachment[$key][$keyA][$keyQ][$keyRepeatQ] : "";
                        $field_array['answer_remark'] = isset($answer_remark[$key][$keyA][$keyQ][$keyRepeatQ]) ? $answer_remark[$key][$keyA][$keyQ][$keyRepeatQ] : "";

                        $field_array['is_rnc'] = isset($is_rnc[$key][$keyA][$keyQ][$keyRepeatQ]) ? $is_rnc[$key][$keyA][$keyQ][$keyRepeatQ] : 0;

                        $field_array['is_na'] = isset($is_na[$key][$keyA][$keyQ][$keyRepeatQ]) ? $is_na[$key][$keyA][$keyQ][$keyRepeatQ] : 0;

                        // @mitesh@24022026#NotAuditedButton
                        $field_array['is_not_audited'] = isset($is_not_audited[$key][$keyA][$keyQ][$keyRepeatQ]) ? $is_not_audited[$key][$keyA][$keyQ][$keyRepeatQ] : 0;

                        $field_array['is_improvement'] = isset($is_improvement[$key][$keyA][$keyQ][$keyRepeatQ]) ? $is_improvement[$key][$keyA][$keyQ][$keyRepeatQ] : 0;

                        $field_array['is_nc_hold'] = isset($is_nc_hold[$key][$keyA][$keyQ][$keyRepeatQ]) ? $is_nc_hold[$key][$keyA][$keyQ][$keyRepeatQ] : 0;

                        if ($field_array['is_nc_marked']) {

                            $field_array['task_target_date'] = isset($task_target_date[$key][$keyA][$keyQ][$keyRepeatQ]) ? $task_target_date[$key][$keyA][$keyQ][$keyRepeatQ] : "";
                            $field_array['task_responsibility_id'] = isset($task_responsibility_id[$key][$keyA][$keyQ][$keyRepeatQ]) ? $task_responsibility_id[$key][$keyA][$keyQ][$keyRepeatQ] : "";
                            $field_array['nc_remark'] = isset($nc_remark[$key][$keyA][$keyQ][$keyRepeatQ]) ? $nc_remark[$key][$keyA][$keyQ][$keyRepeatQ] : "";
                            $field_array['marked_nc_type'] = isset($marked_nc_type[$key][$keyA][$keyQ][$keyRepeatQ]) ? $marked_nc_type[$key][$keyA][$keyQ][$keyRepeatQ] : 0;

                            //@kiran@11082023 - Action-new workflow
                            $field_array['workflow_type'] = isset($workflow_type[$key][$keyA][$keyQ][$keyRepeatQ]) ? $workflow_type[$key][$keyA][$keyQ][$keyRepeatQ] : 0;
                            $field_array['workflow_userids'] = "";
                            if ($field_array['workflow_type']) {
                                $field_array['workflow_userids'] = isset($workflow_userids[$key][$keyA][$keyQ][$keyRepeatQ]) ? $workflow_userids[$key][$keyA][$keyQ][$keyRepeatQ] : "";
                                if (isset($workflow_target_date[$key][$keyA][$keyQ][$keyRepeatQ]) && $workflow_target_date[$key][$keyA][$keyQ][$keyRepeatQ]) :
                                    $field_array['task_target_date'] = $workflow_target_date[$key][$keyA][$keyQ][$keyRepeatQ];
                                endif;
                                if (isset($workflow_manual_targetdate[$key][$keyA][$keyQ][$keyRepeatQ]) && $workflow_manual_targetdate[$key][$keyA][$keyQ][$keyRepeatQ]) :
                                    $field_array['task_target_date'] = $workflow_manual_targetdate[$key][$keyA][$keyQ][$keyRepeatQ];
                                endif;
                                if (isset($workflow_manual_user_id[$key][$keyA][$keyQ][$keyRepeatQ]) && $workflow_manual_user_id[$key][$keyA][$keyQ][$keyRepeatQ]) :
                                    $field_array['task_responsibility_id'] = $workflow_manual_user_id[$key][$keyA][$keyQ][$keyRepeatQ];
                                endif;
                                if (isset($workflow_ncform_id[$key][$keyA][$keyQ][$keyRepeatQ]) && $workflow_ncform_id[$key][$keyA][$keyQ][$keyRepeatQ]) :
                                    $field_array['workflow_ncform_id'] = $workflow_ncform_id[$key][$keyA][$keyQ][$keyRepeatQ];
                                endif;
                            }
                            if (!$field_array['workflow_userids'] && !$field_array['task_responsibility_id']) :
                                $field_array['is_nc_marked'] = 0;
                            endif;
                            //End@kiran@11082023
                        }

                        $field_array['is_value'] = isset($is_value[$key][$keyA][$keyQ][$keyRepeatQ]) ? $is_value[$key][$keyA][$keyQ][$keyRepeatQ] : 0;
                        //add fvf_main_field_option_id #vipin@16Jan2024
                        $field_array['fvf_main_field_option_id'] = isset($fvf_main_field_option_id[$key][$keyA][$keyQ][$keyRepeatQ]) ? $fvf_main_field_option_id[$key][$keyA][$keyQ][$keyRepeatQ] : 0;

                        /* Hide question */
                        if (isset($option_question_answer[$key][$keyA][$keyQ][$keyRepeatQ]) && $option_question_answer[$key][$keyA][$keyQ][$keyRepeatQ] !== '') {

                            $option_question_answer_pass = array();
                            $option_question_answer_new = array_filter((is_array($option_question_answer[$key][$keyA][$keyQ][$keyRepeatQ]) ? $option_question_answer[$key][$keyA][$keyQ][$keyRepeatQ] : []), function ($optFilterValue) {
                                return $optFilterValue !== false && $optFilterValue !== null && $optFilterValue !== '';  // Remove false, null, and empty strings
                            });

                            if ($option_question_answer_new) {
                                foreach ($option_question_answer_new as $keyoq => $value_opq) {
                                    if ($value_opq !== '') {
                                        $ar_add = array();
                                        $ar_add['fvf_main_op_quest_answer'] = $value_opq;
                                        $ar_add['fvf_main_op_quest_answer_remark'] = '';
                                        $ar_add['answer_type'] = $answer_type[$key][$keyA][$keyQ][$keyRepeatQ][$keyoq];
                                        $ar_add['opt_question_name'] = $opt_question_name[$key][$keyA][$keyQ][$keyRepeatQ][$keyoq];
                                        $ar_add['opt_question_id'] = $opt_question_id[$key][$keyA][$keyQ][$keyRepeatQ][$keyoq];
                                        $ar_add['is_value'] = $is_value_hideq[$key][$keyA][$keyQ][$keyRepeatQ][$keyoq];

                                        //@mitesh@31012025 #StoreHiddenQuestionId
                                        $ar_add['ans_opt_question_id'] = $ans_opt_question_id[$key][$keyA][$keyQ][$keyRepeatQ][$keyoq];
                                        $ar_add['ans_opt_question_value'] = $ans_opt_question_value[$key][$keyA][$keyQ][$keyRepeatQ][$keyoq];
                                        $ar_add['fvf_main_op_quest_audit_id'] = $fvf_main_op_quest_audit_id[$key][$keyA][$keyQ][$keyRepeatQ][$keyoq];//@mitesh@02072025#HiddenQuestionDrillDown
                                        $ar_add['answer_remark'] = $hidden_answer_remark[$key][$keyA][$keyQ][$keyRepeatQ][$keyoq];//@mitesh@24072025#NextLevelHiddenQuestionRemark

                                        $option_question_answer_pass[] = $ar_add;
                                    }
                                }
                            } else { //When answer object is empty -- Case - Checkbox - all relational checkbox are unchecked @mitesh@19092024
                                $option_question_ids = is_array($opt_question_id[$key][$keyA][$keyQ][$keyRepeatQ]) ? array_filter($opt_question_id[$key][$keyA][$keyQ][$keyRepeatQ]) : [];
                                foreach ($option_question_ids as $keyoq => $value_opq) {
                                    if ($value_opq) {
                                        $ar_add = array();
                                        $ar_add['fvf_main_op_quest_answer'] = '';
                                        $ar_add['fvf_main_op_quest_answer_remark'] = '';
                                        $ar_add['answer_type'] = $answer_type[$key][$keyA][$keyQ][$keyRepeatQ][$keyoq];
                                        $ar_add['opt_question_name'] = $opt_question_name[$key][$keyA][$keyQ][$keyRepeatQ][$keyoq];
                                        $ar_add['opt_question_id'] = $opt_question_id[$key][$keyA][$keyQ][$keyRepeatQ][$keyoq];
                                        $ar_add['is_value'] = $is_value_hideq[$key][$keyA][$keyQ][$keyRepeatQ][$keyoq];

                                        //@mitesh@31012025 #StoreHiddenQuestionId
                                        $ar_add['ans_opt_question_id'] = $ans_opt_question_id[$key][$keyA][$keyQ][$keyRepeatQ][$keyoq];
                                        $ar_add['ans_opt_question_value'] = $ans_opt_question_value[$key][$keyA][$keyQ][$keyRepeatQ][$keyoq];
                                        $ar_add['fvf_main_op_quest_audit_id'] = $fvf_main_op_quest_audit_id[$key][$keyA][$keyQ][$keyRepeatQ][$keyoq]; //@mitesh@02072025#HiddenQuestionDrillDown
                                        $ar_add['answer_remark'] = $hidden_answer_remark[$key][$keyA][$keyQ][$keyRepeatQ][$keyoq];//@mitesh@24072025#NextLevelHiddenQuestionRemark
                                        $option_question_answer_pass[] = $ar_add;
                                    }
                                }
                            }

                            $field_array['option_question_answer'] = $option_question_answer_pass;
                        }
                        /* Hide question end */

                        $data_ar[] = $field_array;
                    }
                }

                $question_ar[] = $data_ar;
            }

            $array_final['question_array'] = $question_ar;

            $form_answer_json[] = $array_final;
        }

        $fvf_section_id_audit = $fvf_section_id_audit ? $fvf_section_id_audit : "";
        // add "proxy_date"=>$proxy_date,"proxydate_question"=>$proxydate_question, #vipin@13Apr2023 
        $post_data = array("user_id" => $this->user_id, "module_id" => $this->module_id, "fvf_main_form_id" => $fvf_main_form_id, "auditor_signature_base64" => $auditor_signature, "fvf_section_id" => $fvf_section_id_audit, "fvf_main_audit_id" => $fvf_main_audit_id, "fvf_schedule_id" => $fvf_schedule_id, "sku_id" => $sku_id, "site_id" => $site_id, "plant_id" => $plant_id, "area_id" => $area_id, "line_id" => $line_id, "resource_id" => $resource_id, "resource_question" => $resource_question, "form_unique_number" => $form_unique_number, "proxy_date" => $proxy_date, "proxydate_question" => $proxydate_question, "sku_question" => $sku_question, "form_answer_json" => json_encode($form_answer_json));
        if ($fvf_schedule_id && $fvf_schedule_interval_id) {
            $post_data['fvf_schedule_interval_id'] = $fvf_schedule_interval_id;
        }
        $postedScheduleAuditFlag = $this->input->post("is_schedule_audit"); //@mitesh@05102026#ScheduleVsNormalAudit
        if ($postedScheduleAuditFlag !== null && $postedScheduleAuditFlag !== '') {
            $post_data['is_schedule_audit'] = $postedScheduleAuditFlag;
        }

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

        $post_data['is_draft'] = $isDraft; #To identify if -- IsDraft button clicked or not //@mitesh-saveasdraft
        $post_data['reference_answer_id'] = $referenceAnswerId; #@mitesh@18102024
        $post_data['clone_reference_audit_id'] = $this->input->post('clone_reference_audit_id'); #@mitesh@02012025
        
        //@mitesh@27052025#AllowEditSecondaryForm
        if($last_section_repeat_id)
        {
            $post_data['last_section_repeat_id'] = $last_section_repeat_id; 
        }

        //@mitesh@27052025#AllowEditSecondaryForm
        if($last_question_repeat_id)
        {
            $post_data['question_repeat_id'] = $last_question_repeat_id; 
        }

        //@mitesh@16092025#FeatureAuditEdit
        if($section_repeat_id != "")
        {
            $post_data['section_repeat_id'] = $section_repeat_id; 
        }

        $section_repeat_id_repeatqn = $this->input->post('section_repeat_id_repeatqn'); //@mitesh@18092025#PassRepeatQuestionId
        if($section_repeat_id_repeatqn)
        {
            $post_data['section_repeat_id_repeatqn'] = $section_repeat_id_repeatqn;
        }
        
        if ($audit_duration) {
            $post_data['audit_duration'] = time() - $audit_duration;
        }

        // start@mitesh07052025#FeatureAuditEdit
        $deleted_answer_ids = $this->input->post('deleted_answer_ids');
        if ($deleted_answer_ids) {
            $post_data['deleted_answer_ids'] = json_encode(explode(',', $deleted_answer_ids));
        }
        // end@mitesh07052025#FeatureAuditEdit

        //@kiran@23052025-Pass flag in submit api on audit edit
        $post_data['isAuditEditMode'] = $is_audit_edit;

        //@kiran@06062025#allowauditresubmit - 386658 - User clicked on resubmit button
        $post_data['is_resubmit_icon'] = $is_resubmit_icon;


        //@kiran@16092025#reschedulebutton - 394460 - Feature - Dynamic Button for Schedule (Re-Schedule) - Pass data of reschedule button
        $post_data['botref_schedule_id'] = $botref_schedule_id;
        //end@kiran@16092025#reschedulebutton

        //@mitesh@27052025#ExternalAPI_Decode_Json
        if($externalJsonData)
        {
            // Decode the JSON
            $data1 = json_decode($post_data['form_answer_json'], true);
            $data2 = json_decode($externalJsonData, true);

            // Flatten $json1 to easily access answers by question ID
            $answersMap = [];
            foreach ($data1 as $section) {
                foreach ($section['question_array'] as $questionGroup) {
                    foreach ($questionGroup as $question) {
                        $answersMap[$question['fvf_main_field_id']] = $question['answer'];
                    }
                }
            }

            // Replace in globalJson and localJson
            foreach (['globalJson', 'localJson'] as $key) {
                foreach ($data2[$key] as &$param) {
                    // Replace answer_id
                    if (isset($param['questionId']) && isset($answersMap[$param['questionId']])) {
                        $param['answer_id'] = $answersMap[$param['questionId']];
                    }

                    // Replace answer_id inside URL string
                    if (isset($param['url'])) {
                        $param['url'] = $this->updateUrlAnswerId($param['url'], $answersMap);
                    }
                }
            }

            // echo json_encode($data2, JSON_PRETTY_PRINT);
            // die;

            $post_data['externalJsonData'] = json_encode($data2);
        }
        //end@mitesh@27052025#ExternalAPI_Decode_Json

        $reference_screen_name = $this->input->post('reference_screen_name'); #@mitesh@23092025
        
        //@mitesh@03112025#PostDataInJsonFormat
        if($_SERVER['HTTP_HOST'] != HERO_URL)
        {
            $post_data_data = $post_data;
            $post_data_data['form_answer_json'] =json_decode($post_data['form_answer_json'], true);
            $post_data['form_data'] = json_encode($post_data_data);
        }
        //end@mitesh@03112025#PostDataInJsonFormat
        
        $url = site_url() . "api/v3/formviaform/mainform/audit/insert/repeatsection";
        $api_response = $this->Sitefunction->callAPI("POST", $url, $post_data, $this->Authorization, "return_status");

        //@mitesh@14072026#HandleNullApiResponse - callAPI may return array (HTTP 500/504) or null/empty; normalize before use
        if (is_array($api_response)) {
            $api_response = (object) $api_response;
        }

        //@mitesh@14072026#HandleNullApiResponse - Capture null / empty / invalid API response and return a clear message to frontend
        // Existing success / error business logic below is unchanged when a valid object response is present.
        if (
            empty($api_response)
            || !is_object($api_response)
            || !isset($api_response->status)
            || (
                isset($api_response->status)
                && $api_response->status === 'success'
                && (!isset($api_response->Root) || $api_response->Root === null || $api_response->Root === '')
            )
        ) {
            $errorMessage = (is_object($api_response) && !empty($api_response->message))
                ? $api_response->message
                : "Something went wrong while saving the audit. Please try again.";
            $this->logAuditApiNullResponse(
                "Audit API null/invalid response for insert/repeatsection. form_id=" . $fvf_main_form_id
                . " | Response=" . json_encode($api_response),
                $api_response,
                $fvf_main_form_id,
                $fvf_main_audit_id,
                $errorMessage
            );

            if ($isAjaxCall) {
                $ajaxResponse['status'] = false;
                $ajaxResponse['message'] = $errorMessage;
                $ajaxResponse['redirect_from'] = 3;
                $ajaxResponse['redirection_url'] = "";
                $this->sendSaveAuditAjaxResponse($ajaxResponse);
            } else {
                $this->session->set_flashdata('error', $errorMessage);
                redirect($_SERVER['HTTP_REFERER']);
            }
        }

        if ($api_response && $api_response->status == "error") {
            $errorMessage = !empty($api_response->message)
                ? $api_response->message
                : "Something went wrong while saving the audit. Please try again.";
            $this->logAuditApiNullResponse(
                "Audit API error response for insert/repeatsection. form_id=" . $fvf_main_form_id
                . " | Response=" . json_encode($api_response),
                $api_response,
                $fvf_main_form_id,
                $fvf_main_audit_id,
                $errorMessage
            );

            if ($isAjaxCall) {
                $ajaxResponse['status'] = false;
                $ajaxResponse['message'] = $errorMessage;
                $ajaxResponse['redirect_from'] = 3;
                $ajaxResponse['redirection_url'] = "";
                $this->sendSaveAuditAjaxResponse($ajaxResponse);
            } else {
                $this->session->set_flashdata('error', $errorMessage);
                redirect($_SERVER['HTTP_REFERER']);
            }
        }

        $api_responsedata = isset($api_response->Root) ? $api_response->Root : null;
        //@mitesh@14072026#HandleNullApiResponse - Guard Root when status is not error but payload is missing
        if (empty($api_responsedata)) {
            $errorMessage = !empty($api_response->message)
                ? $api_response->message
                : "Something went wrong while saving the audit. Please try again.";
            $this->logAuditApiNullResponse(
                "Audit API Root missing for insert/repeatsection. form_id=" . $fvf_main_form_id
                . " | Response=" . json_encode($api_response),
                $api_response,
                $fvf_main_form_id,
                $fvf_main_audit_id,
                $errorMessage
            );

            if ($isAjaxCall) {
                $ajaxResponse['status'] = false;
                $ajaxResponse['message'] = $errorMessage;
                $ajaxResponse['redirect_from'] = 3;
                $ajaxResponse['redirection_url'] = "";
                $this->sendSaveAuditAjaxResponse($ajaxResponse);
            } else {
                $this->session->set_flashdata('error', $errorMessage);
                redirect($_SERVER['HTTP_REFERER']);
            }
        }
        //log_message("info","Audit API Response = ".json_encode($api_responsedata));
        // echo "<pre>";
        // print_r($api_responsedata);die;
        if ($backbtn && !empty($backUrlFromSession)) { //@mitesh@15072026#LongBackUrlManagement
            //@mitesh@15072026#LongBackUrlManagement - if POST backbtn is section/form page, use sticky journey origin (Activity/detail) for redirects
            $storedOrigin = get_stored_audit_back_url(); //@mitesh@15072026#LongBackUrlManagement
            if (!empty($storedOrigin) && is_audit_intermediate_back_url($backUrlFromSession) && !is_audit_intermediate_back_url($storedOrigin)) { //@mitesh@15072026#LongBackUrlManagement
                $backUrl = $storedOrigin; //@mitesh@15072026#LongBackUrlManagement
            } else {
                $backUrl = $backUrlFromSession; //@mitesh@15072026#LongBackUrlManagement
            }
        } else {
            $backUrl = get_audit_previous_url_cookie();
            if (empty($backUrl) && !empty($backUrlFromSession)) { //@mitesh@15072026#LongBackUrlManagement
                $backUrl = $backUrlFromSession; //@mitesh@15072026#LongBackUrlManagement
            }
        }

        //@mitesh@12112026#SecondaryFormSequenceRedirect - empty unless this submit finished a Task To Me secondary form
        $sequenceAuditId = !empty($linked_mainaudit_id) ? $linked_mainaudit_id : (!empty($api_responsedata->linked_mainaudit_id) ? $api_responsedata->linked_mainaudit_id : 0);
        $secondarySequenceRedirectUrl = $this->pendingSecondarySequenceDetailUrl(
            $redirect,
            !empty($api_responsedata->is_final_audited) ? $api_responsedata->is_final_audited : 0,
            $isDraft,
            !empty($api_responsedata->isDraftSave) ? $api_responsedata->isDraftSave : 0,
            $sequenceAuditId,
            $fvf_main_form_id
        );

        //@mitesh@mixpanel
        if ($api_responsedata->is_final_audited) {

            $this->MixPanelModal->trackActivity(
                $this->user_id,
                'Audit Submission',
                array(
                    "Form Name" => $mainFormlist->fvf_main_form_name,
                    "Form Id" => $mainFormlist->fvf_main_form_id,
                    "Submitted Status" => $api_response->status == 'success' ? 'success' : 'failed'
                )
            );
        }

        //echo "<pre>";print_r($api_responsedata);die;
        //vipin@01Nov2023
        if ($api_responsedata->is_final_audited && $is_open_url) {

            //@kiran@26042024#ifblockapicall
            /*if ($api_responsedata->is_final_audited) :
                $this->load->model("v3/Form_audit_model");
                $this->Form_audit_model->fnIfblockApiCall($this->user_id, $api_responsedata->fvf_main_audit_id);
            endif;*/ //@kiran@01092025 - IFblock api call moved to auditsubmit api
            //End

            $this->session->set_userdata('is_open_audit', '1'); //@vipin@01Dec2023
            $this->session->set_userdata('last_auditid', $api_responsedata->fvf_main_audit_id); //@kiran@07112023

            #openurl_redirect - @mitesh@02082024
            $openURLRedirection = 'admin/web/formviaform/main/formaudit/success?is_open_url=1';
            $ncFormOpenUrl = ($mainFormlist->is_redirection_url && $mainFormlist->nc_form_open_url) ? base64_encode($mainFormlist->fvf_main_form_id) : '';
            if ($ncFormOpenUrl) {
                $openURLRedirection .= "&link=$ncFormOpenUrl";
            }
            #openurl_redirect - @mitesh@02082024-end
            if ($isAjaxCall) {
                $ajaxResponse['status'] = true;
                $ajaxResponse['message'] = $api_response->message;
                $ajaxResponse['redirect_from'] = 4;
                $ajaxResponse['redirection_url'] = ($backbtn && $reference_screen_name == "audit_detail_screen")?$backUrl:site_url($openURLRedirection);
                $this->sendSaveAuditAjaxResponse($ajaxResponse);
            } else {
                redirect($openURLRedirection);
            }
        }
        //end

        if (!$api_responsedata->is_final_audited) {
            // add redirect parameter for tasktome new #vipin@11Apr2024
            if ($api_responsedata->next_section_id) {
                set_audit_previous_url_cookie(current_url() . '?' . $_SERVER['QUERY_STRING']);
                if ($isDraft || $api_responsedata->isDraftSave == 1) {
                    $responseRedirection = "admin/web/formviaform/main/formfields/" . $fvf_main_form_id . "?fvf_main_audit_id=" . $api_responsedata->fvf_main_audit_id . "&fvf_section_id=" . $api_responsedata->next_section_id . "&linked_mainaudit_id=" . $api_responsedata->linked_mainaudit_id . "&redirect=" . $redirect . "&is_draft_audit=1";
                    if ($isAjaxCall) {
                        $ajaxResponse['status'] = true;
                        $ajaxResponse['message'] = $api_response->message;
                        $ajaxResponse['redirect_from'] = 5;
                        $ajaxResponse['redirection_url'] = ($backbtn && $reference_screen_name == "audit_detail_screen")?$backUrl:site_url($responseRedirection);
                        $this->sendSaveAuditAjaxResponse($ajaxResponse);
                    } else {
                        redirect($responseRedirection);
                    }
                } else {
                    $responseRedirection = "admin/web/formviaform/main/formfields/" . $fvf_main_form_id . "?fvf_main_audit_id=" . $api_responsedata->fvf_main_audit_id . "&fvf_section_id=" . $api_responsedata->next_section_id . "&linked_mainaudit_id=" . $api_responsedata->linked_mainaudit_id . "&redirect=" . $redirect;
                    if ($isAjaxCall) {
                        $ajaxResponse['status'] = true;
                        $ajaxResponse['message'] = $api_response->message;
                        $ajaxResponse['redirect_from'] = 6;
                        $ajaxResponse['redirection_url'] = ($backbtn && $reference_screen_name == "audit_detail_screen") ? $backUrl : site_url($responseRedirection);
                        $this->sendSaveAuditAjaxResponse($ajaxResponse);
                    } else {
                        redirect($responseRedirection);
                    }
                }
            }
            if ($api_responsedata->is_section_show) :
                //redirect("admin/web/formviaform/main/section/" . $fvf_main_form_id . "?fvf_main_audit_id=" . $api_responsedata->fvf_main_audit_id . "&linked_mainaudit_id=" . $api_responsedata->linked_mainaudit_id ."&redirect=" .$redirect);
                //@kiran@07052024 - Back button issue resolved
                
                //@mitesh@13022026#KiranRedirectionIssue
                $redirectToBackUrl = false;
                if($backbtn)
                {
                    $checkBackBtnUrl = !empty($backUrlFromSession) ? $backUrlFromSession : base64_decode($backbtn); //@mitesh@15072026#LongBackUrlManagement
                    if ($checkBackBtnUrl && strpos($checkBackBtnUrl, 'admin/web/formviaform/main/section') !== false)
                    {
                        $backUrl = $checkBackBtnUrl."&fvf_main_audit_id=".$api_responsedata->fvf_main_audit_id;
                        $redirectToBackUrl = true;
                    }
                }
                //end@mitesh@13022026#KiranRedirectionIssue-end
                
                //@mitesh@15072026#LongBackUrlManagement - append sticky origin when short enough; long values stay in session (do not re-append section-page backbtn)
                $redirectionUrl = "admin/web/formviaform/main/draft/section/list/" . $fvf_main_form_id . "/" . $api_responsedata->fvf_main_audit_id . "?linked_mainaudit_id=" . $api_responsedata->linked_mainaudit_id . "&redirect=" . $redirect; //@mitesh@15072026#LongBackUrlManagement
                $originBackbtn = get_stored_audit_backbtn_encoded(); //@mitesh@15072026#LongBackUrlManagement - prefer sticky journey origin over intermediate POST backbtn
                $redirectionUrl = append_audit_backbtn_to_url($redirectionUrl, $originBackbtn ? $originBackbtn : $backbtn); //@mitesh@15072026#LongBackUrlManagement
                if($audit_view_type)
                {
                    $redirectionUrl .= "&view=".$audit_view_type;
                }
                if ($referenceAnswerId) {
                    $redirectionUrl .= "&reference_answer_id=$referenceAnswerId";
                }

                if ($isAjaxCall) {
                    $ajaxResponse['status'] = true;
                    $ajaxResponse['message'] = $api_response->message;
                    $ajaxResponse['redirect_from'] = 7;

                    //@mitesh@13022026#KiranRedirectionIssue - one more term condition added
                    $ajaxResponse['redirection_url'] = ($backbtn && $reference_screen_name == "audit_detail_screen") ? $backUrl : ($redirectToBackUrl ? $backUrl : site_url($redirectionUrl));
                    $this->sendSaveAuditAjaxResponse($ajaxResponse);
                } else {
                    redirect($redirectionUrl);
                }
            endif;

            if ($isDraft || $api_responsedata->isDraftSave == 1) {
                if ($referenceAnswerId) {
                    //@mitesh@21102024 - If reference audit id found then get the audit id from it and redirect it to audit detail page
                    $auditDetails = $this->getReferenceAuditDetails($referenceAnswerId);
                    $responseRedirection = 'admin/web/formviaform/main/auditedform/list/detail/' . $auditDetails->fvf_main_audit_id;
                    if ($isAjaxCall) {
                        $ajaxResponse['status'] = true;
                        $ajaxResponse['message'] = $api_response->message;
                        $ajaxResponse['redirect_from'] = 8;
                        $ajaxResponse['redirection_url'] = ($backbtn && $reference_screen_name == "audit_detail_screen") ? $backUrl : site_url($responseRedirection);
                        $this->sendSaveAuditAjaxResponse($ajaxResponse);
                    } else {
                        redirect($responseRedirection);
                    }
                } else {
                    //@mitesh@12062025#When user submit from draft then it should redirect to draft section list only
                    $responseRedirection = "admin/web/formviaform/main/draft/section/list/" . $fvf_main_form_id . "/" . $api_responsedata->fvf_main_audit_id;
                    if($linked_mainaudit_id)
                    {
                        $responseRedirection.= "?linked_mainaudit_id=".$linked_mainaudit_id;
                    }
                    if($audit_view_type)
                    {
                        $responseRedirection.= (strpos($responseRedirection, '?') !== false ? '&' : '?') . "view=".$audit_view_type;
                    }
                    if ($isAjaxCall) {
                        $errorMessage = "";
                        $ajaxResponse['status'] = true;
                        $ajaxResponse['message'] = $errorMessage;
                        $ajaxResponse['redirect_from'] = 9;
                        $ajaxResponse['redirection_url'] = ($backbtn && $reference_screen_name == "audit_detail_screen") ? $backUrl : site_url($responseRedirection);
                        $this->sendSaveAuditAjaxResponse($ajaxResponse);
                    } else {
                        redirect($responseRedirection); //@mitesh@22072024 - saveasdraft
                    }
                }
            }

            if (!empty($redirect_url)) {
                if ($isAjaxCall) {
                    $errorMessage = "";
                    $ajaxResponse['status'] = true;
                    $ajaxResponse['message'] = $errorMessage;
                    $ajaxResponse['redirect_from'] = 10;
                    $ajaxResponse['redirection_url'] = ($backbtn && $reference_screen_name == "audit_detail_screen") ? $backUrl : ($redirect_url);
                    $this->sendSaveAuditAjaxResponse($ajaxResponse);
                } else {
                    redirect($redirect_url);
                }
            } else {
                // $responseRedirection = "admin/web/formviaform/main/auditedforms";
                //@mitesh@10112025#RedirectUserFromWhereItCame-ActivityList-TabularView Or Card View
                $responseRedirection = $activity_list_url;
                if ($isAjaxCall) {
                    $errorMessage = "";
                    $ajaxResponse['status'] = true;
                    $ajaxResponse['message'] = $errorMessage;
                    $ajaxResponse['redirect_from'] = 11;
                    $ajaxResponse['redirection_url'] = ($backbtn && $reference_screen_name == "audit_detail_screen") ? $backUrl : site_url($responseRedirection);
                    $this->sendSaveAuditAjaxResponse($ajaxResponse);
                } else {
                    redirect($responseRedirection);
                }
            }
        }

        //@kiran@26042024#ifblockapicall
        /*if ($api_responsedata->is_final_audited) :
            $this->load->model("v3/Form_audit_model");
            $this->Form_audit_model->fnIfblockApiCall($this->user_id, $api_responsedata->fvf_main_audit_id, $isAjaxCall);
        endif;*/ //@kiran@01092025 - IFblock api call moved to auditsubmit api
        //End

        // Alarm Closure
        if ($alarm_notification_id) {
            $successMessage = "Alarm Closed Successfully";
            if ($isAjaxCall) {
                $ajaxResponse['status'] = true;
                $ajaxResponse['message'] = $successMessage;
                $ajaxResponse['redirect_from'] = 12;
                $ajaxResponse['redirection_url'] = "backStep2";
                $this->sendSaveAuditAjaxResponse($ajaxResponse);
            } else {
                $this->session->set_flashdata('success', $successMessage);
                echo "<script>window.history.go(-2);</script>";
                die();
            }
        }

        #@mitesh@03012024 --Redirect to NC Details screen if linked_mainaudit_id found and that linked audit have nc_id
        $ncRedirectionUrl = false;

        if ($linked_mainaudit_id) { #@mitesh@03012024
            #Get audit details
            $linkedAuditData = $this->Sitefunction->fetchDataSingleRow("form_via_form_main_audits", array("fvf_main_audit_id" => $linked_mainaudit_id));
            if ($linkedAuditData && $linkedAuditData->nc_id) {
                $ncRedirectionUrl = "admin/web/formviaform/tasktome/nc-detail?audit_id={$linkedAuditData->nc_audit_id}&nc_id={$linkedAuditData->nc_id}&nc_audit_id={$linkedAuditData->nc_audit_id}&screen=nc-audit-list-detail";
            }
        } else if ($nc_id) {
            $linkedAuditData = $this->Sitefunction->fetchDataSingleRow("form_via_form_main_audits", array("fvf_main_audit_id" => $api_responsedata->fvf_main_audit_id));
            if ($linkedAuditData && $linkedAuditData->nc_id) {
                $ncRedirectionUrl = "admin/web/formviaform/tasktome/nc-detail?audit_id={$linkedAuditData->nc_audit_id}&nc_id={$linkedAuditData->nc_id}&nc_audit_id={$linkedAuditData->nc_audit_id}&screen=nc-audit-list-detail";
            }
        }

        if ($nc_id) :
            $successMessage = 'NC Closed Successfully';
            if ($ncRedirectionUrl) {
                if ($isAjaxCall) {
                    $ajaxResponse['status'] = true;
                    $ajaxResponse['message'] = $successMessage;
                    $ajaxResponse['redirect_from'] = 13;
                    $ajaxResponse['redirection_url'] = site_url($ncRedirectionUrl);
                    $this->sendSaveAuditAjaxResponse($ajaxResponse);
                } else {
                    $this->session->set_flashdata('success', $successMessage);
                    redirect($ncRedirectionUrl);
                }
            } else if ($backUrl) {
                if ($isAjaxCall) {
                    $ajaxResponse['status'] = true;
                    $ajaxResponse['message'] = $api_response->message;
                    $ajaxResponse['redirect_from'] = 14;
                    $ajaxResponse['redirection_url'] = $backUrl;
                    $this->sendSaveAuditAjaxResponse($ajaxResponse);
                } else {
                    $this->session->set_flashdata('success', $api_response->message);
                    redirect($backUrl);
                }
            } else {
                if ($isAjaxCall) {
                    $ajaxResponse['status'] = true;
                    $ajaxResponse['message'] = $api_response->message;
                    $ajaxResponse['redirect_from'] = 15;
                    $ajaxResponse['redirection_url'] = "backStep2";
                    $this->sendSaveAuditAjaxResponse($ajaxResponse);
                } else {
                    $this->session->set_flashdata('success',  $api_response->message);
                    echo "<script>window.history.go(-2);</script>";
                    die();
                }
            }
        endif;

        // $successMessage = 'Audit Submitted Successfully';
        $successMessage = $api_response->message;

        //@kiran@16082023 - IF-block status api in background
        $this->session->set_userdata('last_auditid', $api_responsedata->fvf_main_audit_id);
        //End

        $module_data = $this->Sitefunction->fetchData("modules", array("module_id" => $this->module_id), "selected_page_id")[0] ?? "";
        if ($is_secondary_audit) :
            if ($api_responsedata->is_final_audited) :
                
                //$previous_url = "admin/web/formviaform/main/auditedform/detail/new/" . ($api_responsedata->linked_mainaudit_id ? $api_responsedata->linked_mainaudit_id : $api_responsedata->fvf_main_audit_id); //@mitesh@30072024 - added ternary condition here to check if linked main audit found from response else append main audit id 
                $previous_url = "admin/web/formviaform/tasktome/secondary-form-list"; //@mitesh@19012026#Confirmed with kiran and harshit for this to resovle solex issue
            endif;
            //vipin@11Apr2024
            if (!empty($redirect_url)) {
                /*
                ** @mitesh@25092024
                ** If submitted secondary form's linked main form is closure form then it will be redirect to back page 
                ** else it will be redicted to TTM - Secondary Form Listing
                */
                if ($isLinkedMainFormIsClosureForm == 1 && !$api_responsedata->is_final_audited) {
                    $previous_url = $backUrl;
                } else {
                    $previous_url = $redirect_url;
                }
            }

            if($api_responsedata->is_section_show && $api_responsedata->is_final_audited)
            {
                #@mitesh@19062025
                /*
                If Form is Seconday form of Closure Form and is_section_show=1, Then after submitting all section details
                User should be redirect to the detail screen
                */
                $previous_url = $ncRedirectionUrl?$ncRedirectionUrl:"admin/web/formviaform/main/auditedform/list/detail/". ($api_responsedata->linked_mainaudit_id ? $api_responsedata->linked_mainaudit_id : $api_responsedata->fvf_main_audit_id);
            }

            //@mitesh@12112026#SecondaryFormSequenceRedirect - detail only when another form is pending; otherwise keep the existing URL
            $previous_url = $this->chooseAuditRedirectUrl($previous_url, $secondarySequenceRedirectUrl);

            if ($isAjaxCall) {
                $ajaxResponse['status'] = true;
                $ajaxResponse['message'] = $successMessage;
                $ajaxResponse['redirect_from'] = 16;
                $ajaxResponse['redirection_url'] = $previous_url;
                $this->sendSaveAuditAjaxResponse($ajaxResponse);
            } else {
                $this->session->set_flashdata('success', $successMessage);
                redirect($previous_url);
            }
        endif;

        if ($module_data && $module_data->selected_page_id == 1) :
            $responseRedirection = "admin/web/formviaform/main/scan-unique-number";
            if ($isAjaxCall) {
                $ajaxResponse['status'] = true;
                $ajaxResponse['message'] = $successMessage;
                $ajaxResponse['redirect_from'] = 17;
                $ajaxResponse['redirection_url'] = site_url($responseRedirection);
                $this->sendSaveAuditAjaxResponse($ajaxResponse);
            } else {
                $this->session->set_flashdata('success', $successMessage);
                redirect($responseRedirection);
            }
        // elseif($is_secondary_audit):
        //     redirect($previous_url);
        else :
            //vipin@11Apr2024
            if ($ncRedirectionUrl) { #@mitesh@03012024
                if ($isAjaxCall) {
                    $ajaxResponse['status'] = true;
                    $ajaxResponse['message'] = $successMessage;
                    $ajaxResponse['redirect_from'] = 18;
                    $ajaxResponse['redirection_url'] = site_url($ncRedirectionUrl);
                    $this->sendSaveAuditAjaxResponse($ajaxResponse);
                } else {
                    $this->session->set_flashdata('success', $successMessage);
                    redirect($ncRedirectionUrl);
                }
            } else if (!empty($redirect_url)) {
                $chosenRedirectUrl = $this->chooseAuditRedirectUrl($redirect_url, $secondarySequenceRedirectUrl);
                if ($isAjaxCall) {
                    $ajaxResponse['status'] = true;
                    $ajaxResponse['message'] = $successMessage;
                    $ajaxResponse['redirect_from'] = 19;
                    $ajaxResponse['redirection_url'] = $chosenRedirectUrl;
                    $this->sendSaveAuditAjaxResponse($ajaxResponse);
                } else {
                    $this->session->set_flashdata('success', $successMessage);
                    redirect($chosenRedirectUrl);
                }
            } else {
                if ($isDraft) {
                    // $responseRedirection = "admin/web/formviaform/main/auditedforms?is_draft=1";
                    //@mitesh@10112025#RedirectUserFromWhereItCame-ActivityList-TabularView Or Card View
                    //@Nilesh@27112026## - A draft save returns to My Draft's own view, not Activity's.
                    $draftListUrl = "admin/web/formviaform/main/auditedforms";
                    if ($this->session->userdata('draft_view_type') === 'table_view') {
                        $draftListUrl = "admin/web/formviaform/main/auditedforms-table-view";
                    }
                    $responseRedirection = $draftListUrl."?is_draft=1";
                    if ($isAjaxCall) {
                        $ajaxResponse['status'] = true;
                        $ajaxResponse['message'] = $successMessage;
                        $ajaxResponse['redirect_from'] = 20;
                        $ajaxResponse['redirection_url'] = site_url($responseRedirection);
                        $this->sendSaveAuditAjaxResponse($ajaxResponse);
                    } else {
                        $this->session->set_flashdata('success', $successMessage);
                        redirect($responseRedirection);
                    }
                } else {
                    if ($referenceAnswerId) {
                        //@mitesh@21102024 - If reference audit id found then get the audit id from it and redirect it to audit detail page
                        $auditDetails = $this->getReferenceAuditDetails($referenceAnswerId);

                        $responseRedirection = 'admin/web/formviaform/main/auditedform/list/detail/' . $auditDetails->fvf_main_audit_id;
                        $chosenRedirectUrl = $this->chooseAuditRedirectUrl(site_url($responseRedirection), $secondarySequenceRedirectUrl);
                        if ($isAjaxCall) {
                            $ajaxResponse['status'] = true;
                            $ajaxResponse['message'] = $successMessage;
                            $ajaxResponse['redirect_from'] = 21;
                            $ajaxResponse['redirection_url'] = $chosenRedirectUrl;
                            $this->sendSaveAuditAjaxResponse($ajaxResponse);
                        } else {
                            $this->session->set_flashdata('success', $successMessage);
                            redirect($secondarySequenceRedirectUrl !== '' ? $secondarySequenceRedirectUrl : $responseRedirection);
                        }
                    } else {
                        // $responseRedirection = "admin/web/formviaform/main/auditedforms";
                        //@mitesh@10112025#RedirectUserFromWhereItCame-ActivityList-TabularView Or Card View
                        $responseRedirection = $activity_list_url;
                        $activityRedirectUrl = ($backbtn && $reference_screen_name == "audit_detail_screen") ? $backUrl : site_url($responseRedirection);
                        $chosenRedirectUrl = $this->chooseAuditRedirectUrl($activityRedirectUrl, $secondarySequenceRedirectUrl);
                        if ($isAjaxCall) {
                            $ajaxResponse['status'] = true;
                            $ajaxResponse['message'] = $successMessage;
                            $ajaxResponse['redirect_from'] = 22;
                            $ajaxResponse['redirection_url'] = $chosenRedirectUrl;
                            $this->sendSaveAuditAjaxResponse($ajaxResponse);
                        } else {
                            $this->session->set_flashdata('success', $successMessage);
                            redirect($secondarySequenceRedirectUrl !== '' ? $secondarySequenceRedirectUrl : $responseRedirection);
                        }
                    }
                }
            }
        endif;
    }

    // Helper: Replace answer_id in URLs
    function updateUrlAnswerId($url, $answersMap) {
        if (preg_match('/question_id":(\d+),.*?"answer_id":"(.*?)"/', $url, $matches)) {
            $questionId = $matches[1];
            if (isset($answersMap[$questionId])) {
                $newAnswer = $answersMap[$questionId];
                $url = preg_replace(
                    '/("question_id":' . $questionId . ',.*?"answer_id":")[^"]*"/',
                    '${1}' . $newAnswer . '"',
                    $url
                );
            }
        }
        return $url;
    }

    //@mitesh@14072026#HandleNullApiResponse - Write failure to application log + activity_log table
    private function logAuditApiNullResponse($logMessage, $api_response = null, $fvf_main_form_id = null, $fvf_main_audit_id = null, $userMessage = null)
    {
        log_message("error", $logMessage);

        $tableId = null;
        if (!empty($fvf_main_audit_id)) {
            $tableId = (int) $fvf_main_audit_id;
        } elseif (!empty($fvf_main_form_id)) {
            $tableId = (int) $fvf_main_form_id;
        }

        $logData = [
            "action" => "error",
            "table_name" => "form_via_form_main_audits",
            "table_id" => $tableId,
            "log_type" => "audit_api_null_response",
            "additional_data" => json_encode([
                "message" => $logMessage,
                "user_message" => $userMessage,
                "api_endpoint" => "api/v3/formviaform/mainform/audit/insert/repeatsection",
                "fvf_main_form_id" => $fvf_main_form_id,
                "fvf_main_audit_id" => $fvf_main_audit_id,
                "module_id" => $this->module_id ?? null,
                "api_response" => $api_response,
            ]),
            "existing_entry" => null,
            "user_id" => $this->user_id,
        ];
        $this->ActivityLogModel->log_activity($logData);
    }

    public function sendSaveAuditAjaxResponse($ajaxResponse)
    {
        $this->output->set_content_type('application/json');
        if (empty($ajaxResponse['csrf_token'])) {
            $ajaxResponse['csrf_token'] = $this->security->get_csrf_hash();
        }
        log_message("info","Audit Final Response = ".json_encode($ajaxResponse));
        if($ajaxResponse['status'] && $ajaxResponse['message'])
        {
            http_response_code(200); //@kiran@19022025 - Bug : Open URL is not working
            $this->session->set_flashdata('success', $ajaxResponse['message']);
        }

        //@kiran@11022026#tableviewuisession
        $secondary_form_view_type = $this->session->userdata('secondary_form_view_type');
        if (
            isset($ajaxResponse['redirection_url']) &&
            strpos($ajaxResponse['redirection_url'], 'tasktome/secondary-form-list') !== false &&
            $secondary_form_view_type === 'table_view'
        ) {
            $ajaxResponse['redirection_url'] = 'admin/web/formviaform/tasktome/secondary-form-list-table-view';
        }
        //end@kiran@11022026#tableviewuisession
        
        echo json_encode($ajaxResponse);
        die;
    }

    /**
     * Keep the redirect already chosen for this submit.
     * Use the sequence URL only when this submit finished a Task To Me secondary form.
     */
    private function chooseAuditRedirectUrl($existingUrl, $secondarySequenceRedirectUrl)
    {
        if ($secondarySequenceRedirectUrl !== '') {
            return $secondarySequenceRedirectUrl;
        }
        return $existingUrl;
    }

    /**
     * After a Task To Me secondary form is fully submitted, return the
     * secondary-form detail URL when this user still has another pending form.
     * An empty string leaves the existing redirect, including the secondary-form list.
     *
     * @mitesh@12112026#SecondaryFormSequenceRedirect
     */
    private function pendingSecondarySequenceDetailUrl($redirect, $isFinalAudited, $isDraft, $isDraftSave, $linkedMainAuditId, $submittedFormId)
    {
        if ($redirect !== 'tasktome_secondary' || empty($isFinalAudited) || !empty($isDraft) || !empty($isDraftSave)) {
            return '';
        }

        $linkedMainAuditId = (int) $linkedMainAuditId;
        if ($linkedMainAuditId <= 0) {
            return '';
        }

        $mainFormId = $this->secondarySequenceMainFormId($linkedMainAuditId);
        if ($mainFormId <= 0) {
            return '';
        }

        if ($this->otherPendingSecondaryFormState($linkedMainAuditId, $mainFormId, (int) $submittedFormId) !== 'pending') {
            return '';
        }

        return site_url(
            'admin/web/formviaform/tasktome/secondary-form-detail?audit_id='
            . $linkedMainAuditId
            . '&form_id='
            . $mainFormId
            . '&filter_status=1'
        );
    }

    private function secondarySequenceMainFormId($linkedMainAuditId)
    {
        $mainAudit = $this->Sitefunction->fetchDataSingleRow(
            'form_via_form_main_audits',
            array('fvf_main_audit_id' => (int) $linkedMainAuditId),
            'fvf_main_form_id'
        );
        if (empty($mainAudit) || empty($mainAudit->fvf_main_form_id)) {
            return 0;
        }
        return (int) $mainAudit->fvf_main_form_id;
    }

    /**
     * pending: another status-1 form is assigned to this user.
     * none: the list loaded and nothing else is pending.
     * unknown: the list could not be read, so the existing redirect stays.
     */
    private function otherPendingSecondaryFormState($auditId, $mainFormId, $submittedFormId)
    {
        $url = site_url() . 'api/v3/formviaform/task-to-me/secondary-closure-forms/' . (int) $auditId
            . '?user_id=' . (int) $this->user_id
            . '&module_id=' . (int) $this->module_id
            . '&fvf_main_form_id=' . (int) $mainFormId
            . '&filter_status=1';
        $data = $this->Sitefunction->callAPI('GET', $url, '', $this->Authorization, true);
        if (!is_object($data) || empty($data->status)) {
            return 'unknown';
        }
        if ($data->status !== 'success') {
            $message = isset($data->message) ? strtolower((string) $data->message) : '';
            if (strpos($message, 'no record') !== false) {
                return 'none';
            }
            return 'unknown';
        }

        $forms = array();
        if (isset($data->Root) && is_object($data->Root) && !empty($data->Root->forms) && is_array($data->Root->forms)) {
            $forms = $data->Root->forms;
        }
        foreach ($forms as $form) {
            if ($this->isOtherPendingSecondaryForm($form, $submittedFormId)) {
                return 'pending';
            }
        }
        return 'none';
    }

    private function isOtherPendingSecondaryForm($form, $submittedFormId)
    {
        if (!is_object($form) || !isset($form->secondary_audit_status)) {
            return false;
        }
        if ((string) $form->secondary_audit_status !== '1') {
            return false;
        }
        if (!isset($form->fvf_main_form_id)) {
            return false;
        }
        return (int) $form->fvf_main_form_id !== (int) $submittedFormId;
    }

    public function getReferenceAuditDetails($referenceAnswerId)
    {
        return $this->Sitefunction->fetchDataSingleRow("form_via_form_main_audit_answers", array("fvf_main_ans_id" => $referenceAnswerId), "fvf_main_audit_id");
    }

    public function formViaFormMainAuditedForm()
    {
        // add offset=NA for showing 100 records #vipin@12july2023
        $url  = site_url() . "api/v2/formviaform/mainform/audit/list?user_id=" . $this->user_id . "&module_id=" . $this->module_id . "&offset=NA";
        $data['audit_list'] = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization);
        $data['title_name'] = "Main form audits";
        $data['screentype'] = 'auditlist';
        $this->load->view('form_via_form/webaudit/main/formviaform_mainform_audits', $data);
    }
    /*  get all audited secondary form mapped with main audit id
    *   Created By: Vipin
    *   Created On: 15 May 20233
    */
    public function formViaFormSecondaryAuditedForm($fvf_main_form_id)
    {
        $url  = site_url() . "api/v2/formviaform/secondary-forms/audit-list?user_id=" . $this->user_id . "&fvf_main_form_id=" . $fvf_main_form_id . "&linked_mainaudit_id=" . $_GET['linked_mainaudit_id'];
        $data['audit_list'] = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization);
        $data['title_name'] = "Secondary form audits";
        $data['screentype'] = 'auditlist';
        $this->load->view('form_via_form/webaudit/secondary/formviaform_secondaryform_audits', $data);
    }

    function setupModuleSession($module_id)
    {
        if (!$this->module_id || $this->module_id != $module_id) {
            $module_session = $this->session->userdata("is_user_logged_in");
            $module_data = $this->Sitefunction->fetchData("modules", array("module_id" => $module_id), "module_id,module_name,module_type");
            if (!$module_data) {
                $module_session['module_id'] = null;
                $module_session['selected_module'] = null;
                $this->User->setSessionModuleId($this->user_id, null);
                $this->session->set_userdata('is_user_logged_in', $module_session);
                redirect("admin/dashboard");
            }
            $module_data = $module_data[0];
            $module_session['module_id'] = $module_data->module_id;
            $module_session['module_name'] = $module_data->module_name;
            $module_session['module_type'] = $module_data->module_type;
            $module_session['selected_module'] = $module_data->module_type;
            $this->session->set_userdata('is_user_logged_in', $module_session);
        }
    }

    public function formViaFormMainAuditedFormDetail($fvf_main_audit_id)
    {
        $mid = $this->input->get("mid");
        $is_approvedetail = $this->input->get("is_approvedetail");
        $fvf_section_id = $this->input->get("fvf_section_id");
        $screentype = $this->input->get("screentype");
        $screentype = $screentype ? $screentype : 'activity';

        //@kiran@13032024#supplierapproveredit - from supplier audit report
        $is_supplier_report = $this->input->get("is_supplier_report");

        if ($mid) {
            $setup = $this->setupModuleSession($mid);
        }

        $url  = site_url() . "api/v2/formviaform/mainform/audit/detail/new?user_id=" . $this->user_id . "&fvf_main_audit_id=" . $fvf_main_audit_id . "&fvf_section_id=" . $fvf_section_id . "&is_supplier_report=" . $is_supplier_report;
        //echo "<pre>"; print_r($url); die;
        $audit_detail = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization);
        // echo "<pre>"; print_r($audit_detail); die;
        if (!$audit_detail) {
            redirect($_SERVER['HTTP_REFERER']);
        }
        //added by vipin@11may2023  // need to sort array by section sequence
        $key_values = array_column($audit_detail->audit_detail, 'order_sequence_section');
        array_multisort($key_values, SORT_ASC, $audit_detail->audit_detail);

        $fvf_main_form_id = $audit_detail->other_data->fvf_main_form_id;

        if ($fvf_section_id) :
            $refrrer_url = site_url() . 'admin/web/formviaform/main/section/' . $fvf_main_form_id . '?fvf_main_audit_id=' . $fvf_main_audit_id;
            $audit_detail->other_data->is_approve_tab = 0;
        else :
            $refrrer_url = site_url() . 'admin/web/formviaform/main/auditedforms';
            $urlsub  = site_url() . "api/v2/formviaform/subform/list?user_id=" . $this->user_id . "&fvf_main_audit_id=" . $fvf_main_audit_id . "&fvf_main_form_id=" . $fvf_main_form_id;
            $subformlist = $this->Sitefunction->callAPI("GET", $urlsub, "", $this->Authorization);
        /*// get secondary form data #vipin@09may2023
            $urlSecondary = site_url()."api/v2/formviaform/secondary-forms?user_id=".$this->user_id."&fvf_main_audit_id=".$fvf_main_audit_id."&fvf_main_form_id=".$fvf_main_form_id;
            $secondaryFormList = $this->Sitefunction->callAPI("GET",$urlSecondary,"",$this->Authorization);*/
        endif;

        //@kiran@06032024#sequenceapproval- Hide approval&task come thoought approval close screen
        if ($screentype == 'approval') :
            $audit_detail->other_data->is_action_tab = 0;
            $audit_detail->other_data->is_approve_tab = 0;
        endif;
        if ($audit_detail->approve_detail->is_approval_history == 1) :
            $aprhistory = site_url() . "api/v3/formviaform/approval-history?user_id=" . $this->user_id . "&audit_id=" . $fvf_main_audit_id;
            $approvalhistory = $this->Sitefunction->callAPI("GET", $aprhistory, "", $this->Authorization);
            $data['approvalhistory'] = $approvalhistory ? $approvalhistory : [];
        endif;
        //end

        $data['audit_data'] = $audit_detail;
        $data['refrrer_url'] = $refrrer_url;
        $data['subformlist'] = $subformlist;
        $data['other_data'] = $audit_detail->other_data;
        $data['fvf_main_audit_id'] = $fvf_main_audit_id;
        $data['screentype'] = $screentype;
        $data['is_action_tab_selected'] = ($mid || $screentype == 'tasktome') ? "yes" : null; // #tasktomeViewButton #vipin@04Apr2024
        $data['is_approve_tab_selected'] = $is_approvedetail ? "yes" : null;
        // echo '<pre>';print_r($data); echo '</pre>';exit;
        $this->load->view('form_via_form/webaudit/main/formviaform_mainform_audit_detail', $data);
    }

    public function formviaformTodoList()
    {
        $url  = site_url() . "api/v2/formviaform/mainform/audit/todo/list?user_id=" . $this->user_id . "&module_id=" . $this->module_id;
        $data['audit_list'] = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization);
        $data['title_name'] = "Todo list main form";
        $data['screentype'] = 'todolist';
        $this->load->view('form_via_form/webaudit/main/formviaform_mainform_audits', $data);
    }
    public function formviaformTaskList()
    {
        $url  = site_url() . "api/v2/formviaform/task/list?user_id=" . $this->user_id . "&module_id=" . $this->module_id;
        $data['audit_list'] = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization);
        $data['title_name'] = "Task list main form";
        $data['screentype'] = 'tasklist';
        $this->load->view('form_via_form/webaudit/task/formviaform_mainform_tasklist', $data);
    }
    /*  get all form related to module for filter
    *   for task to me view
    *   Created By: Vipin
    *   Created At: 01 june 2023
    */
    public function formviaformTaskListNew()
    {

        $url  = site_url() . "api/v2/formviaform/tasklist/filter/forms?user_id=" . $this->user_id . "&module_id=" . $this->module_id;
        $data['form_list'] = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization);
        $data['title_name'] = "Task list main form";
        $data['screentype'] = 'tasklist';
        $this->load->view('form_via_form/webaudit/task/formviaform_mainform_tasklist_new', $data);
    }

    /*  get data of NC Raised with filter of form and its type
    *   
    *   Created By: Vipin
    *   Created At: 01 june 2023
    */
    public function formviaformTaskListFilterNew()
    {
        $draw = $_POST['draw'];
        $form_id_type = $this->input->get('form_id');
        $status = $this->input->get('status');
        $row = $_POST['start'];
        $form_id_type_arr  = explode('-', $form_id_type);
        $form_id = $form_id_type_arr[0];
        $type = $form_id_type_arr[1];
        $url  = site_url() . "api/v2/formviaform/tasklist/new?user_id=" . $this->user_id . "&module_id=" . $this->module_id . "&form_id=" . $form_id . "&filter_status=" . $status . "&is_totaltask=1&offset=" . $row . "&form_type=" . $type;
        $taskToMeData = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization, '1');

        $data  = array();
        // print_r($taskToMeData);
        // exit;
        // $resp['data'] = array();
        foreach ($taskToMeData->Root as  $value) {
            if ($type == 1) {
                $url = site_url() . "admin/web/formviaform/main/auditedform/detail/" . $value->fvf_main_audit_id . "?screentype=tasktome";
            }
            if ($type == 2) {
                https: //dev.dfos.co/app/admin/web/formviaform/sub/auditedform/detail/70692?fvf_sub_form_id=1247&fvf_sub_audit_id=7276
                $url = site_url() . "admin/web/formviaform/sub/auditedform/detail/" . $value->fvf_main_audit_id . "?fvf_sub_form_id=" . $form_id . "&fvf_sub_audit_id=" . $value->fvf_sub_audit_id;
            }
            $data[] = array(
                'auditId' => "<a href='" . $url . "' class='btn btn-light-primary font-weight-bold'>" . $value->fvf_main_audit_id . "</a>",
                'auditDate' => $value->created_at,
                'formName' => $value->form_name,
                'auditedBy' => $value->audited_by,
                'answer' => '',
                'answerImage' => '',
                'status' => $value->task_status_name
            );
        }
        // add pending task #vipin@10Oct2023
        $response = array(
            "draw" => intval($draw),
            "iTotalRecords" => empty($taskToMeData->total_taskcount) ? 0 : $taskToMeData->total_taskcount,
            "iTotalDisplayRecords" => empty($taskToMeData->total_taskcount) ? 0 : $taskToMeData->total_taskcount,
            "aaData" => $data,
            "pending_task" => $taskToMeData->total_pending_taskcount
        );

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($response));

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
        //vipin@11Apr2024
        $redirect = $this->input->get("redirect");

        $url  = site_url() . "api/v2/formviaform/subform/questions?fvf_sub_form_id=" . $fvf_sub_form_id . "&user_id=" . $this->user_id . "&fvf_main_audit_id=" . $fvf_main_audit_id . "&fvf_main_form_id=" . $fvf_main_form_id;
        //echo $url; die;
        $question_data = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization);

        $url  = site_url() . "api/v1/checksheet/audit/task/responsibility_list?user_id=" . $this->user_id . "&module_id=" . $this->module_id;
        $apidata_responsbility = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization);

        $subformdata = $this->Sitefunction->getIdWiseData("form_via_form_sub_forms", "fvf_sub_form_id", $fvf_sub_form_id);

        $moduledata = $this->Sitefunction->fetchData("modules", array("module_id" => $this->module_id), "module_id,module_name,audit_form_style");
        $columnstyle = $moduledata[0]->audit_form_style == 1 ? 'col-md-6' : ($moduledata[0]->audit_form_style == 2 ? 'col-md-4' : 'col-md-12');

        $subformdata->fvf_main_audit_id = $fvf_main_audit_id;
        //vipin@11Apr2024
        if ($redirect == 'tasktome_sub') {
            $redirect_url = site_url() . "admin/web/formviaform/tasktome/sub-form-list";
        }
        $data['question_data'] = $question_data;
        $data['other_data'] = $subformdata;
        $data['responsibility_list'] = $apidata_responsbility;
        $data['columnstyle'] = $columnstyle ?? 0;
        //vipin@11Apr2024
        $data['redirect_url'] = $redirect_url ?? '';
        //echo "<pre>"; print_r($data); die;
        $this->load->view('form_via_form/webaudit/sub/formviaform_subform_fields', $data);
    }

    public function subFormAuditStore()
    {


        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])) {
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
        $auditor_signature = $this->input->post("auditor_signature", FALSE);

        $opt_question_id = $this->input->post("opt_question_id");
        $opt_question_name = $this->input->post("opt_question_name");
        $answer_type = $this->input->post("answer_type");
        $option_question_answer = $this->input->post("option_question_answer");
        $option_question_answer = is_array($option_question_answer) ? array_filter($option_question_answer) : [];

        $is_value = $this->input->post("is_value");
        $is_value_hideq = $this->input->post("is_value_hideq");
        $redirect_url = $this->input->post("redirect_url");

        if (!$fvf_sub_form_id || !$fvf_sub_field_id || !$answer) {
            redirect($_SERVER['HTTP_REFERER']);
        }
        // echo "<pre>";print_r($this->input->post());exit;
        $form_answer_json = array();

        foreach ($fvf_sub_field_id as $keyA => $value_id) {

            $value_id = is_array($value_id) ? array_values(array_filter($value_id)) : [];

            foreach ($value_id as $keyB => $value) {

                $field_array = array();
                // $field_array['csrf_token'] = $this->security->get_csrf_hash();

                if ($answer[$value]) {
                    $answer[$value] = is_array($answer[$value]) ? array_values(array_filter($answer[$value])) : [];
                }
                if ($fvf_sub_field_id[$value]) {
                    $fvf_sub_field_id[$value] = is_array($fvf_sub_field_id[$value]) ? array_values(array_filter($fvf_sub_field_id[$value])) : [];
                }
                if ($audit_temp_image[$value]) {
                    $audit_temp_image[$value] = is_array($audit_temp_image[$value]) ? array_values(array_filter($audit_temp_image[$value])) : [];
                }

                $field_array['fvf_sub_field_id'] = $fvf_sub_field_id[$value][$keyB];
                $field_array['fvf_sub_field_name'] = $fvf_sub_field_name[$value][$keyB];
                $field_array['fvf_sub_field_type'] = $fvf_sub_field_type[$value][$keyB];
                $field_array['answer'] = $answer[$value][$keyB];
                if (empty($field_array['answer'])) {
                    $field_array['answer'] = $answer[$value];
                }
                $field_array['audit_temp_image'] = isset($audit_temp_image[$value][$keyB]) ? $audit_temp_image[$value][$keyB] : '';
                $field_array['is_nc_marked'] = isset($is_nc_marked[$value][$keyB]) ? $is_nc_marked[$value][$keyB] : 0;
                $field_array['answer_remark'] = isset($answer_remark[$value][$keyB]) ? $answer_remark[$value][$keyB] : "";
                $field_array['is_rnc'] = isset($is_rnc[$value][$keyB]) ? $is_rnc[$value][$keyB] : 0;
                $field_array['is_improvement'] = isset($is_improvement[$value][$keyB]) ? $is_improvement[$value][$keyB] : 0;
                if ($field_array['is_nc_marked']) {
                    if ($task_responsibility_id[$value]) {
                        $task_responsibility_id[$value] = is_array($task_responsibility_id[$value]) ? array_values(array_filter($task_responsibility_id[$value])) : [];
                    }
                    if ($task_target_date[$value]) {
                        $task_target_date[$value] = is_array($task_target_date[$value]) ? array_values(array_filter($task_target_date[$value])) : [];
                    }
                    if ($nc_remark[$value]) {
                        $nc_remark[$value] = is_array($nc_remark[$value]) ? array_values(array_filter($nc_remark[$value])) : [];
                    }
                    $field_array['task_target_date'] = isset($task_target_date[$value][$keyB]) ? $task_target_date[$value][$keyB] : "";
                    $field_array['task_responsibility_id'] = isset($task_responsibility_id[$value][$keyB]) ? $task_responsibility_id[$value][$keyB] : "";
                    $field_array['nc_remark'] = isset($nc_remark[$value][$keyB]) ? $nc_remark[$value][$keyB] : "";
                }
                $field_array['is_value'] = isset($is_value[$value][$keyB]) ? $is_value[$value][$keyB] : 0;

                //Hide question
                if (isset($option_question_answer[$value][$keyB]) && $option_question_answer[$value][$keyB]) :
                    $option_question_answer_pass = array();
                    $option_question_answer_new = is_array($option_question_answer[$value][$keyB]) ? array_filter($option_question_answer[$value][$keyB]) : [];
                    foreach ($option_question_answer_new as $keyoq => $value_opq) {
                        if ($value_opq) {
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

        $post_data = array("user_id" => $user_id, "module_id" => $module_id, "fvf_sub_form_id" => $fvf_sub_form_id, "fvf_main_audit_id" => $fvf_main_audit_id, "auditor_signature_base64" => $auditor_signature, "form_answer_json" => json_encode($form_answer_json));

        //echo "<pre>"; print_r($form_answer_json); die; 
        $csrf_token = $this->security->get_csrf_hash();
        $post_data['csrf_token'] = $csrf_token;

        $Authorization = $this->AuditDashModel->getUserAuthToken($user_id);
        $url = site_url() . "api/v2/formviaform/subform/audit/insert";

        $api_response = $this->Sitefunction->callAPI("POST", $url, $post_data, $Authorization, "return_status");
        // echo "<pre>";print_r($api_response);exit;

        if ($api_response && $api_response->status == "error") {
            $this->session->set_flashdata('error', $api_response->message);
            redirect($_SERVER['HTTP_REFERER']);
        }

        $api_responsedata = $api_response->Root;

        $this->session->set_flashdata('success', 'Audit Submitted Successfully');
        //vipin@11Apr2024
        if (!empty($redirect_url)) {
            redirect($redirect_url, 'refresh');
        } else {
            redirect("admin/web/formviaform/main/auditedform/detail/" . $fvf_main_audit_id, 'refresh');
        }
    }



    public function formViaFormSubAuditedFormDetail($fvf_main_audit_id)
    {
        $fvf_sub_form_id = $this->input->get("fvf_sub_form_id");
        $fvf_sub_audit_id = $this->input->get("fvf_sub_audit_id");

        $url  = site_url() . "api/v2/formviaform/subform/audit/detail/new/stepwise?user_id=" . $this->user_id . "&fvf_sub_form_id=" . $fvf_sub_form_id . "&fvf_main_audit_id=" . $fvf_main_audit_id . "&fvf_sub_audit_id=" . $fvf_sub_audit_id;


        $audit_detail = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization);
        if (!$audit_detail) {
            redirect($_SERVER['HTTP_REFERER']);
        }

        $audit_detail = $audit_detail[0];

        $data['audit_data'] = $audit_detail->audit_data;
        $data['other_data'] = (object) array(
            "is_action_tab" => $audit_detail->is_action_tab,
            "is_approve_tab" => $audit_detail->is_approve_tab,
            "audit_status_name" => $audit_detail->audit_status_name,
            "task_status_name" => $audit_detail->task_status_name,
            "audited_by" => $audit_detail->audited_by,
            "audited_date" => $audit_detail->created_at
        );
        $data['fvf_sub_audit_id'] = $fvf_sub_audit_id;



        //echo "<pre>"; print_r($data); die;
        $this->load->view('form_via_form/webaudit/sub/formviaform_subform_audit_detail', $data);
    }

    //@mitesh@18112026#ImageCompression
    private function imageUploadModuleId()
    {
        if (isset($this->module_id) && (int) $this->module_id > 0) {
            return (int) $this->module_id;
        }
        $sessionUser = $this->session->userdata("is_user_logged_in");
        if (is_array($sessionUser) && isset($sessionUser['module_id']) && (int) $sessionUser['module_id'] > 0) {
            return (int) $sessionUser['module_id'];
        }
        return 0;
    }

    private function withImageCompressionModule(array $postData)
    {
        $moduleId = $this->imageUploadModuleId();
        if ($moduleId > 0) {
            $postData['module_id'] = $moduleId;
        }
        return $postData;
    }

    public function tempImageUpload()
    {
        $date = $this->input->post('date');

        if ($_FILES['answer_image']['name'] != '') {
            $audit_image = '';
            if ($_FILES['answer_image'] && $_FILES['answer_image'] != '') {
                $tmpfile = $_FILES['answer_image']['tmp_name'];
                $filename = basename($_FILES['answer_image']['name']);
                $answer_image = curl_file_create($tmpfile, $_FILES['answer_image']['type'], $filename);
            }

            $url = site_url() . "api/v2/formviaform/tempimage/upload";
            $post_data = array("user_id" => $this->user_id, "audit_temp_image" => $answer_image, "date" => $date);
            $post_data = $this->withImageCompressionModule($post_data);
            $api_response = $this->Sitefunction->callAPI("POST", $url, $post_data, $this->Authorization);
            $api_response->csrf_token = $this->security->get_csrf_hash();
            print_r(json_encode($api_response));
            die();
        }
    }


    public function tempOpenImageUpload()
    {
        if ($_FILES['answer_image']['name'] != '') {
            $audit_image = '';
            if ($_FILES['answer_image'] && $_FILES['answer_image'] != '') {
                $tmpfile = $_FILES['answer_image']['tmp_name'];
                $filename = basename($_FILES['answer_image']['name']);
                $answer_image = curl_file_create($tmpfile, $_FILES['answer_image']['type'], $filename);
            }

            $url = site_url() . "api/v2/formviaform/tempimage/upload";
            $post_data = array("user_id" => $this->user_id, "audit_temp_image" => $answer_image);
            $post_data = $this->withImageCompressionModule($post_data);
            $api_response = $this->Sitefunction->callAPI("POST", $url, $post_data, $this->Authorization);
            $api_response->csrf_token = $this->security->get_csrf_hash();
            print_r(json_encode($api_response));
            die();
        }
    }

    public function tempFileUpload()
    {
        // echo "<pre>";print_r($_FILES['answer_attachment']);exit;
        if ($_FILES['answer_attachment']['name']) {
            $answer_attachment = '';
            if ($_FILES['answer_attachment'] && $_FILES['answer_attachment'] != '') {
                $tmpfile = $_FILES['answer_attachment']['tmp_name'];
                $filename = basename($_FILES['answer_attachment']['name']);
                $answer_attachment = curl_file_create($tmpfile, $_FILES['answer_attachment']['type'], $filename);
            }
            $url = site_url() . "api/v2/formviaform/tempfile/upload";
            $post_data = array("user_id" => $this->user_id, "audit_temp_file" => $answer_attachment);
            $post_data = $this->withImageCompressionModule($post_data);
            $api_response = $this->Sitefunction->callAPI("POST", $url, $post_data, $this->Authorization);
            $api_response->csrf_token = $this->security->get_csrf_hash();
            print_r(json_encode($api_response));
            die();
        }
    }

    // @Nilesh@30062026## - Voice Recording File upload api call
    public function tempVoiceUpload()
    {
        if (isset($_FILES['audit_temp_voice_record_file']) && $_FILES['audit_temp_voice_record_file']['name'] != '') {
            $voice_file = '';
            if ($_FILES['audit_temp_voice_record_file'] && $_FILES['audit_temp_voice_record_file'] != '') {
                $tmpfile = $_FILES['audit_temp_voice_record_file']['tmp_name'];
                $filename = basename($_FILES['audit_temp_voice_record_file']['name']);
                $voice_file = curl_file_create($tmpfile, $_FILES['audit_temp_voice_record_file']['type'], $filename);
            }
            $url = site_url() . "api/v2/formviaform/voice-recording/file/upload";
            $post_data = array(
                "user_id" => $this->user_id,
                "audit_temp_voice_record_file" => $voice_file,
                "is_open_url" => $this->input->post("is_open_url")
            );
            $api_response = $this->Sitefunction->callAPI("POST", $url, $post_data, $this->Authorization, "return_status");
            $api_response->csrf_token = $this->security->get_csrf_hash();
            print_r(json_encode($api_response));
            die();
        }
    }
    // end@Nilesh@30062026## 
    /* Approval flow*/

    public function formViaFormMainAuditedFormApproval()
    {
        $url  = site_url() . "api/v2/approval/list?user_id=" . $this->user_id . "&module_id=" . $this->module_id;
        $data['audit_list'] = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization);
        $this->load->view('form_via_form/webaudit/approval/formviaform_mainform_audits_approval', $data);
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

        if ($mid) {
            $setup = $this->setupModuleSession($mid);
        }

        $url  = site_url() . "api/v2/formviaform/mainform/audit/detail/new?user_id=" . $this->user_id . "&fvf_main_audit_id=" . $fvf_main_audit_id;
        $audit_detail = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization);

        if (!$audit_detail) {
            redirect($_SERVER['HTTP_REFERER']);
        }

        $fvf_main_form_id = $audit_detail->other_data->fvf_main_form_id;

        $urlsub  = site_url() . "api/v2/formviaform/subform/list?user_id=" . $this->user_id . "&fvf_main_audit_id=" . $fvf_main_audit_id . "&fvf_main_form_id=" . $fvf_main_form_id;
        $subformlist = $this->Sitefunction->callAPI("GET", $urlsub, "", $this->Authorization);

        $data['audit_data'] = $audit_detail;
        $data['subformlist'] = $subformlist;
        $data['other_data'] = $audit_detail->other_data;
        $data['fvf_main_audit_id'] = $fvf_main_audit_id;
        $data['is_action_tab_selected'] = $mid ? "yes" : null;
        $data['is_approve_tab_selected'] = $is_approvedetail ? "yes" : null;
        //echo "<pre>"; print_r($data); die;
        $this->load->view('form_via_form/webaudit/approval/formviaform_mainform_audit_detail_approval', $data);
    }

    public function formViaFormMainAuditedFormApprovalStore()
    {
        $fvf_main_audit_id = $this->input->post("fvf_main_audit_id");
        $approver_remark = $this->input->post("approver_remark");
        $btn_approve = $this->input->post("btn_approve");
        $btn_reject = $this->input->post("btn_reject");

        $approve_status = '';
        if ($btn_approve) {
            $approve_status = 1;
        }
        if ($btn_reject) {
            $approve_status = 2;
        }

        if (!$this->user_id || !$fvf_main_audit_id || !$approve_status) {
            redirect($_SERVER['HTTP_REFERER']);
        }

        $post_data = array("user_id" => $this->user_id, "fvf_main_audit_id" => $fvf_main_audit_id, "approve_status" => $approve_status, "approver_remark" => $approver_remark);

        //$url = site_url() . "api/v2/formviaform/mainform/approval/submit";
        //@kiran@07032024#sequenceapproval- New approval api
        $url = site_url() . "api/v3/formviaform/approval-store";
        $api_response = $this->Sitefunction->callAPI("POST", $url, $post_data, $this->Authorization);

        if (!$api_response) {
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
        if ($btn_approve) {
            $approve_status = 1;
        }
        if ($btn_reject) {
            $approve_status = 2;
        }

        if (!$this->user_id || !$fvf_sub_audit_id || !$approve_status) {
            redirect($_SERVER['HTTP_REFERER']);
        }

        $post_data = array("user_id" => $this->user_id, "fvf_sub_audit_id" => $fvf_sub_audit_id, "approve_status" => $approve_status, "approver_remark" => $approver_remark);
        $url = site_url() . "api/v2/formviaform/subform/approval/submit";
        $api_response = $this->Sitefunction->callAPI("POST", $url, $post_data, $this->Authorization);

        if (!$api_response) {
            $this->session->set_flashdata('error', 'Something went wrong.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $this->session->set_flashdata('success', 'Submitted Successfully');
        redirect($_SERVER['HTTP_REFERER']);
    }

    public function formviaformTaskInsert()
    {

        $audit_id = $this->input->post("audit_id");
        $id = $this->input->post("id"); //fvf_main_ans_id
        $task_remark = $this->input->post("task_remark");
        $form_type = $this->input->post("form_type");
        $task_completion_date = $this->input->post("task_completion_date");

        $task_completion_image = '';
        if ($_FILES['task_completion_image'] && $_FILES['task_completion_image']['name'] != '') {
            $valid_img = $this->Sitefunction->uploadFileExtensionValidity($_FILES['task_completion_image']['name'], 'image');
            if ($valid_img) {
                $tmpfile = $_FILES['task_completion_image']['tmp_name'];
                $filename = basename($_FILES['task_completion_image']['name']);
                $task_completion_image = curl_file_create($tmpfile, $_FILES['task_completion_image']['type'], $filename);
            }
        }

        $post_data = array("id" => $id, "user_id" => $this->user_id, "form_type" => $form_type, "task_remark" => $task_remark, "task_completion_date" => $task_completion_date, "task_completion_image" => $task_completion_image);
        $url  = site_url() . "api/v2/formviaform/task/submit";
        $api_response = $this->Sitefunction->callAPI("POST", $url, $post_data, $this->Authorization);

        if (!$api_response) {
            $this->session->set_flashdata('error', 'Something went wrong.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $this->session->set_flashdata('success', 'Task Completed Successfully');
        redirect($_SERVER['HTTP_REFERER']);
    }

    public function formviaformTaskAccept()
    {
        $audit_id = $this->input->post("audit_id");
        $id = $this->input->post("id"); //fvf_main_ans_id
        $form_type = $this->input->post("form_type");

        $post_data = array("id" => $id, "user_id" => $this->user_id, "form_type" => $form_type);
        $url  = site_url() . "api/v2/formviaform/task/accept/submit";
        $api_response = $this->Sitefunction->callAPI("POST", $url, $post_data, $this->Authorization);

        if (!$api_response) {
            $this->session->set_flashdata('error', 'Something went wrong.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $this->session->set_flashdata('success', 'Task Completed Successfully');
        redirect($_SERVER['HTTP_REFERER']);
    }

    public function formViaFormSchedule_21092023()
    {
        $data['current_date'] = date("Y-m-d");
        $this->load->view('form_via_form/webaudit/schedule/formviaform_schedule', $data);
    }
    public function formViaFormSchedule()
    {
        $data['current_date'] = date("Y-m-d");
        $this->load->view('form_via_form/webaudit/schedule/formviaform_schedule_new', $data);
    }
    public function formViaFormScheduleFilter()
    {
        $date = $this->input->get("date");
        $offset = $this->input->get("offset");
        $date = $date ? date("Y-m-d", strtotime($date)) : date("Y-m-d");

        /*//@kiran@080124-remove condition for date-filter issue
        if(date("m") == date("m",strtotime($date))){
            $date = date("Y-m-d");
        }*/

        $url  = site_url() . "api/v2/formviaform/schedule/list?user_id=" . $this->user_id . "&module_id=" . $this->module_id . "&date=" . $date . "&offset=" . $offset;
        $schedulelist = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization);
        print_r(json_encode($schedulelist));
    }

    #@mitesh@24012025 - #ScheduleCalenderDots - Show Dots for day wise event
    public function formViaFormGetScheduleMonthly()
    {
        $month = $this->input->post("month");
        $year = $this->input->post("year");

        $month = $month+1;
        $url  = site_url() . "api/v3/formviaform/schedule/daywiseevents?user_id=" . $this->user_id . "&module_id=" . $this->module_id . "&month=" . $month . "&year=" . $year;
        $scheduleEventsMonthly = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization,true);
        echo (json_encode($scheduleEventsMonthly));
    }

    /* BY EXCEL*/
    public function auditMainFormByExcel()
    {
        $fvf_main_form_id = $this->input->post("fvf_main_form_id");

        if (!isset($_FILES["audit_excel_file"]["name"])) {
            $this->session->set_flashdata('error', 'Please select excel file.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $path = $_FILES["audit_excel_file"]["tmp_name"];

        $this->load->library("excel");
        $object = PHPExcel_IOFactory::load($path);

        $form_answer_json = array();

        foreach ($object->getWorksheetIterator() as $worksheet) {
            $highestRow = $worksheet->getHighestRow();
            $highestColumn = $worksheet->getHighestColumn();

            for ($row = 2; $row <= $highestRow; $row++) {
                $question_name = $worksheet->getCellByColumnAndRow(0, $row)->getValue();
                $answer = $worksheet->getCellByColumnAndRow(1, $row)->getValue();
                $question_data = $this->FormViaFormMainModel->getDataFromQuestionName($fvf_main_form_id, $question_name);

                if ($question_data && $question_data->fvf_main_form_id == $fvf_main_form_id) {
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

        if (!$form_answer_json) {
            $this->session->set_flashdata('error', 'Not a valid excel file.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $post_data = array("user_id" => $this->user_id, "module_id" => $this->module_id, "fvf_main_form_id" => $fvf_main_form_id, "form_answer_json" => json_encode($form_answer_json));
        $url = site_url() . "api/v2/formviaform/mainform/audit/insert";

        $api_response = $this->Sitefunction->callAPI("POST", $url, $post_data, $this->Authorization);

        if (!$api_response) {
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

        if (!isset($_FILES["audit_excel_file"]["name"]) || !$fvf_main_form_id || !$fvf_main_audit_id) {
            $this->session->set_flashdata('error', 'Please select excel file.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $path = $_FILES["audit_excel_file"]["tmp_name"];

        $this->load->library("excel");
        $object = PHPExcel_IOFactory::load($path);

        $form_answer_json = array();

        foreach ($object->getWorksheetIterator() as $worksheet) {
            $highestRow = $worksheet->getHighestRow();
            $highestColumn = $worksheet->getHighestColumn();

            for ($row = 2; $row <= $highestRow; $row++) {
                $question_name = $worksheet->getCellByColumnAndRow(0, $row)->getValue();
                $answer = $worksheet->getCellByColumnAndRow(1, $row)->getValue();
                $question_data = $this->FormViaFormSubModel->getDataFromQuestionName($fvf_sub_form_id, $question_name);

                if ($question_data && $question_data->fvf_sub_form_id == $fvf_sub_form_id) {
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

        if (!$form_answer_json) {
            $this->session->set_flashdata('error', 'Not a valid excel file.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $post_data = array("user_id" => $this->user_id, "module_id" => $this->module_id, "fvf_main_audit_id" => $fvf_main_audit_id, "fvf_sub_form_id" => $fvf_sub_form_id, "form_answer_json" => json_encode($form_answer_json));

        $url = site_url() . "api/v2/formviaform/subform/audit/insert";

        $api_response = $this->Sitefunction->callAPI("POST", $url, $post_data, $this->Authorization);

        if (!$api_response) {
            $this->session->set_flashdata('error', 'Something went wrong.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $this->session->set_flashdata('success', 'Audited Successfully');
        redirect("admin/web/formviaform/main/auditedform/detail/" . $fvf_main_audit_id);
    }

    public function findMaterialQty()
    {
        $material_id = $this->input->get("material_id");
        if ($material_id) {
            $url  = site_url() . "api/v2/material/availableQty?user_id=" . $this->user_id . "&material_id=" . $material_id;
            $data = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization);
            echo $data ? $data->available_qty : "";
        }
    }

    public function hideQueAutoAnswer()
    {

        $question_id = $this->input->get('question_id');
        $drpAnswer = $this->input->get('drpAnswer');
        $drpAnswerId = $this->input->get('drpAnswerId');

        if (!$question_id || !$drpAnswer) {
            return;
        }

        $apiData = file_get_contents('https://dev.techfiles.ai/arrayObject.php');
        if (!$apiData) {
            return;
        }

        $decodeApidata = json_decode($apiData);
        $answerId = array_search($drpAnswer, array_column($decodeApidata, 'ingredients'));
        $data = $decodeApidata[$answerId];

        if (!$data) {
            return;
        }

        $batchNoQuestion = $this->db->query("SELECT opt_question_id,opt_question_name FROM form_via_form_main_fields_opt_questions WHERE question_id  = '" . $question_id . "' AND option_id = '" . $drpAnswerId . "' AND opt_question_name LIKE 'Batch No'");
        $batchNoQuestionData = $batchNoQuestion->num_rows() > 0 ? $batchNoQuestion->row() : "";

        $expdateQuestion = $this->db->query("SELECT opt_question_id,opt_question_name FROM form_via_form_main_fields_opt_questions WHERE question_id  = '" . $question_id . "' AND option_id = '" . $drpAnswerId . "' AND opt_question_name LIKE 'Expiry Date'");
        $expdateQuestionData = $expdateQuestion->num_rows() > 0 ? $expdateQuestion->row() : "";

        $weightQuestion = $this->db->query("SELECT opt_question_id,opt_question_name FROM form_via_form_main_fields_opt_questions WHERE question_id  = '" . $question_id . "' AND option_id = '" . $drpAnswerId . "' AND opt_question_name LIKE '%Weight%'");
        $weightQuestionData = $weightQuestion->num_rows() > 0 ? $weightQuestion->row() : "";

        $temperatureQuestion = $this->db->query("SELECT opt_question_id,opt_question_name FROM form_via_form_main_fields_opt_questions WHERE question_id  = '" . $question_id . "' AND option_id = '" . $drpAnswerId . "' AND opt_question_name LIKE '%temperature%'");
        $temperatureQuestionData = $temperatureQuestion->num_rows() > 0 ? $temperatureQuestion->row() : "";

        $data->batchNoId = $batchNoQuestionData->opt_question_id ?? '';
        $data->expDateId = $expdateQuestionData->opt_question_id ?? '';
        $data->expiry_date = $data->expiry_date ? date('m/d/Y', strtotime($data->expiry_date)) : '';
        $data->weightId = $weightQuestionData->opt_question_id ?? '';
        $data->temperatureId = $temperatureQuestionData->opt_question_id ?? '';

        print_r(json_encode($data));
    }

    public function scheduleRemarkStore()
    {
        $fvf_schedule_id = $this->input->post('fvf_schedule_id');
        $schedule_user_remark = $this->input->post('schedule_user_remark');
        if ($fvf_schedule_id && $schedule_user_remark) {
            $post_data = array("user_id" => $this->user_id, "fvf_schedule_id" => $fvf_schedule_id, "schedule_user_remark" => $schedule_user_remark);
            $url = site_url() . "api/v2/formviaform/schedule/remarkstore";
            $api_response = $this->Sitefunction->callAPI("POST", $url, $post_data, $this->Authorization);
            redirect($_SERVER['HTTP_REFERER']);
        }

        redirect($_SERVER['HTTP_REFERER']);
    }

    public function subformAudits($fvf_main_audit_id, $fvf_sub_form_id)
    {
        $url  = site_url() . "api/v3/formviaform/subform/audit/list?user_id=" . $this->user_id . "&fvf_sub_form_id=" . $fvf_sub_form_id . "&fvf_main_audit_id=" . $fvf_main_audit_id;
        $audit_data = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization);
        // echo "<pre>";print_r($audit_data);exit();
        if (!$audit_data) {
            redirect($_SERVER['HTTP_REFERER']);
        }
        $data['audit_list'] = $audit_data->audit_list;
        $data['fvf_main_audit_id'] = $fvf_main_audit_id;
        $this->load->view('form_via_form/webaudit/sub/formviaform_subform_audits', $data);
    }

    public function questionInfoWeb()
    {
        $response = [
            'status' => false
        ];

        $fvf_main_field_id = $this->input->get("question_id");
        $is_critical = $this->input->get('is_critical');

        if ($fvf_main_field_id) {
            //$url  = site_url() . "api/v2/formviaform/mainform/question-info?user_id=" . $this->user_id . "&fvf_main_field_id=" . $fvf_main_field_id; //@mitesh@25092024 - Old API
            $url  = site_url() . "api/v3/formviaform/mainform/question-info?user_id=" . $this->user_id . "&fvf_main_field_id=" . $fvf_main_field_id;  //@mitesh@25092024 - New API with NC details
            $data = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization);
            if ($data) {
                $view = $this->load->view('form_via_form/webaudit/main/v3/question_info_view', ['data' => $data, 'is_critical' => $is_critical], true);
                $response = [
                    'status' => true,
                    'view' => $view
                ];
            }
        }

        echo json_encode($response);
    }

    /* Answer Edit */
    public function auditEditView()
    {
        $fvf_main_ans_id = $this->input->get("fvf_main_ans_id");
        $fvf_section_id = $this->input->get("fvf_section_id");
        if ($fvf_main_ans_id) {
            $url  = site_url() . "api/v2/formviaform/mainform/answer-data-view?user_id=" . $this->user_id . "&fvf_main_ans_id=" . $fvf_main_ans_id;
            $audit_data = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization);
            // echo '<pre>'; print_r($audit_data);
            // exit;
            $data['audit_data'] = $audit_data;
            $url_responsbility  = site_url() . "api/v1/checksheet/audit/task/responsibility_list?user_id=" . $this->user_id . "&module_id=" . $this->module_id . "&form_id=" . $fvf_main_form_id;
            $data['apidata_responsbility'] = $this->Sitefunction->callAPI("GET", $url_responsbility, "", $this->Authorization);
            $workflow_data = false;
            if ($audit_data->is_nc_marked) :
                //add fvf_main_field_option_id #vipin@16Jan2024
                $post_data = array("answer" => $audit_data->answer, "user_id" => $audit_data->user_id, "fvf_main_form_id" => $audit_data->fvf_main_form_id, "fvf_main_field_id" => $audit_data->fvf_main_field_id, "fvf_main_field_option_id" => $audit_data->fvf_main_field_option_id);
                $url = site_url() . "api/v2/formviaform/find-action-workflow";
                $api_response = $this->Sitefunction->callAPI("POST", $url, $post_data, $this->Authorization);
                $workflow_data = $api_response ? $api_response : false;
            endif;
            $data['workflow_data'] = $workflow_data;
            $data['form_id'] = $this->input->get("formID"); //@shraddha23052024
            $data['fvf_section_id'] = $this->input->get("fvf_section_id"); //@shraddha24052024

            // echo '<pre>'//This Data will be shown on modal @mitesh04072024; 
            // print_r($data);
            // echo '</pre>'; 
            // exit;
            $this->load->view('form_via_form/webaudit/main/formviaform_mainform_audit_edit', $data);
        }
    }
    public function auditEditStore()
    {
        $fvf_main_ans_id = $this->input->post("fvf_main_ans_id");
        $formID = $this->input->post("fvf_main_form_id"); //@shraddha@23052024
        $fvf_section_id = $this->input->post("fvf_section_id"); //@shraddha@24052024
        $fvf_main_audit_id = $this->input->post("fvf_main_audit_id"); //@shraddha@24052024- add audit it for multiple forms and sections

        $answer = $this->input->post("answer");
        //#vipin@15may2023
        // $answer_image = $this->input->post("answer_image");
        $answer_image = $this->input->post("audit_temp_image");
        // #M01@maulik@01072024 - pass answer_attachment in audit edit store api 
        $answer_attachment = $this->input->post("answer_attachment");
        //end #vipin@15may2023
        $voice_recording_file = $this->input->post("voice_recording_file"); //@Nilesh@17072026## - pass voice recording in audit edit store
        $answer_remark = $this->input->post("answer_remark");
        $is_nc_marked = $this->input->post("is_nc_marked");
        $is_na = $this->input->post("is_na");

        // @mitesh@24022026#NotAuditedButton
        $is_not_audited = $this->input->post("is_not_audited");
        
        $task_responsibility_id = $this->input->post("task_responsibility_id");
        $task_responsibility_id_workflow = $this->input->post('task_responsibility_id_workflow');
        $task_target_date = $this->input->post("task_target_date");
        $is_value = $this->input->post("is_value");

        $workflow_type = $this->input->post("workflow_type");
        $workflow_userids = $this->input->post("workflow_userids");
        $workflow_ncform_id = $this->input->post("workflow_ncform_id");
        //add fvf_main_field_option_id #vipin@16Jan2024
        $fvf_main_field_option_id = $this->input->post("fvf_main_field_option_id");
        $fvf_main_field_option_value = $this->input->post("fvf_main_field_option_value");

        if (!$fvf_main_ans_id || (!$answer && $answer != 0)) {
            $this->session->set_flashdata('error', 'Please complete all fields.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        if ($task_responsibility_id_workflow) {
            $task_responsibility_id = $task_responsibility_id_workflow;
        }

        //Hide question-@mitesh@04072024 -- @mitesh@04072024=Save hide question while edit audit
        $option_question_answer = $this->input->post('option_question_answer');
        $answer_type = $this->input->post('answer_type');
        $opt_question_id = $this->input->post('opt_question_id');
        $opt_question_name = $this->input->post('opt_question_name');
        $is_value_hideq = $this->input->post("is_value_hideq");
        $option_question_answer = is_array($option_question_answer) ? array_filter($option_question_answer) : [];

        $answer_number_value = $this->input->post("answer_number_value");
        $answer_number_value_data = "";

        $hidden_fvf_main_field_id = $this->input->post('hidden_fvf_main_field_id');

        if ($hidden_fvf_main_field_id) {
            $answer_number_value_data = is_array($answer_number_value[$fvf_section_id]['0-0'][$hidden_fvf_main_field_id]) ? implode(',', array_filter($answer_number_value[$fvf_section_id]['0-0'][$hidden_fvf_main_field_id])) : [];
        }

        $hidden_ans_array = [];

        if (isset($option_question_answer[$fvf_section_id]['0-0']) && $option_question_answer[$fvf_section_id]['0-0']) :

            $option_question_answer_pass = array();
            $option_question_answer_new = is_array($option_question_answer[$fvf_section_id]['0-0']) ? array_filter($option_question_answer[$fvf_section_id]['0-0']) : [];

            foreach ($option_question_answer_new as $keyoq => $value_opq) {
                if ($value_opq) {
                    foreach ($value_opq as $hiddenAnswerKey => $hiddenAnswerValue) {
                        $ar_add = array();
                        $ar_add['fvf_main_op_quest_answer'] = $hiddenAnswerValue;
                        $ar_add['answer_type'] = $answer_type[$fvf_section_id]['0-0'][$keyoq][$hiddenAnswerKey];
                        $ar_add['opt_question_name'] = $opt_question_name[$fvf_section_id]['0-0'][$keyoq][$hiddenAnswerKey];
                        $ar_add['opt_question_id'] = $opt_question_id[$fvf_section_id]['0-0'][$keyoq][$hiddenAnswerKey];
                        $ar_add['is_value'] = $is_value_hideq[$fvf_section_id]['0-0'][$keyoq][$hiddenAnswerKey];
                        $option_question_answer_pass[] = $ar_add;
                    }
                }
            }
            $hidden_ans_array = $option_question_answer_pass;
        endif;

        //Hide question end-@mitesh@04072024

        //add fvf_main_field_option_id #vipin@16Jan2024
        $post_data = array(
            "user_id" => $this->user_id,
            "fvf_main_ans_id" => $fvf_main_ans_id,
            "answer" => $answer,
            "is_value" => $is_value,
            "task_responsibility_id" => $task_responsibility_id,
            "is_nc_marked" => $is_nc_marked,
            "is_na" => $is_na,
            "is_not_audited" => $is_not_audited, // @mitesh@24022026#NotAuditedButton
            "task_target_date" => $task_target_date,
            'answer_remark' => $answer_remark,
            "answer_image" => $answer_image,
            "answer_attachment" => $answer_attachment,
            "voice_recording_file" => $voice_recording_file, //@Nilesh@17072026## - pass voice recording in audit edit store
            "workflow_type" => $workflow_type,
            "workflow_userids" => $workflow_userids,
            "workflow_ncform_id" => $workflow_ncform_id,
            "fvf_main_field_option_id" => $fvf_main_field_option_id,
            "fvf_main_field_option_value" => $fvf_main_field_option_value,
            "option_question_answer" => $hidden_ans_array ? json_encode($hidden_ans_array) : '', //@mitesh@04072024=Save hide question while edit audit
            "answer_number_value" => $answer_number_value_data //@mitesh@04072024=Save Answer Number Values
        );

        $url = site_url() . "api/v2/formviaform/mainform/answer-data-store";
        $api_response = $this->Sitefunction->callAPI("POST", $url, $post_data, $this->Authorization);

        redirect($_SERVER['HTTP_REFERER'] . '#goto' . $fvf_main_ans_id . "_" . $formID . "_" . $fvf_section_id . "_" . $fvf_main_audit_id); //@shraddha@23052024- pass formID and section_id in url for open current particular section
    }
    /* end */

    /* Clone audit */
    public function cloneAuditView($fvf_main_audit_id, $fvf_main_form_id) #Not in use as confirmed with kiran @mitesh@02072024
    {
        #Not in use as confirmed with kiran @mitesh@02072024
        $url  = site_url() . "api/v2/formviaform/mainform/questions/new/sectionwise?fvf_main_form_id=" . $fvf_main_form_id . "&user_id=" . $this->user_id . "&fvf_main_audit_id=" . $fvf_main_audit_id . "&is_clone_icon=1";
        $apidata = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization);
        // echo '<pre>';
        // print_r($apidata);
        // exit;
        $url  = site_url() . "api/v1/checksheet/audit/task/responsibility_list?user_id=" . $this->user_id . "&module_id=" . $this->module_id . "&form_id=" . $fvf_main_form_id;
        $apidata_responsbility = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization);

        /* infra */
        $other_data = $apidata->other_data;
        $form_id = $fvf_main_form_id;
        if ($other_data->is_fvf_main_site) {
            $url_infra = site_url() . "api/v2/infra/sitelist?user_id=" . $this->user_id . "&id=" . $form_id . "&type=form_via_form_mainform";
            $sitelist = $this->Sitefunction->callAPI("GET", $url_infra, "", $this->Authorization);
            $data['sitelist'] = $sitelist;
        }
        if (!$other_data->is_fvf_main_site && $other_data->is_fvf_main_plant) {
            $url_infra = site_url() . "api/v2/infra/plantlist?user_id=" . $this->user_id . "&id=" . $form_id . "&type=form_via_form_mainform";
            $plantlist = $this->Sitefunction->callAPI("GET", $url_infra, "", $this->Authorization);
            $data['plantlist'] = $plantlist;
        }
        if (!$other_data->is_fvf_main_plant && $other_data->is_fvf_main_area) {
            $url_infra = site_url() . "api/v2/infra/arealist?user_id=" . $this->user_id . "&id=" . $form_id . "&type=form_via_form_mainform&schedule_id=" . $fvf_schedule_id;
            $arealist = $this->Sitefunction->callAPI("GET", $url_infra, "", $this->Authorization);
            $data['arealist'] = $arealist;
        }
        if (!$other_data->is_fvf_main_area && $other_data->is_fvf_main_resource) {
            $url_infra = site_url() . "api/v2/infra/resourcelist?user_id=" . $this->user_id . "&id=" . $form_id . "&type=form_via_form_mainform&schedule_id=" . $fvf_schedule_id;
            $resourcelist = $this->Sitefunction->callAPI("GET", $url_infra, "", $this->Authorization);
            $data['resourcelist'] = $resourcelist;
        }
        if (!$other_data->is_fvf_main_resource && $other_data->is_fvf_main_subresource) {
            $url_infra = site_url() . "api/v2/infra/subresourcelist?user_id=" . $this->user_id . "&id=" . $form_id . "&type=form_via_form_mainform&schedule_id=" . $fvf_schedule_id;
            $subresourcelist = $this->Sitefunction->callAPI("GET", $url_infra, "", $this->Authorization);
            $data['subresourcelist'] = $subresourcelist;
        }
        /* end */

        $mainform_data = $this->Sitefunction->fetchData("form_via_form_main_forms", array("fvf_main_form_id" => $fvf_main_form_id), "fvf_main_form_style")[0] ?? "";
        $columnstyle = $mainform_data->fvf_main_form_style == 1 ? 'col-md-12' : ($mainform_data->fvf_main_form_style == 2 ? 'col-md-6' : 'col-md-4');

        $data['fvf_main_form_id'] = $fvf_main_form_id;
        $data['sectionlist'] = $apidata->section_data;
        $data['other_data'] = $apidata->other_data;
        $data['responsibility_list'] = $apidata_responsbility;
        $data['is_signature'] = $apidata->other_data->is_signature;
        $data['columnstyle'] = $columnstyle;
        $data['audit_data'] = $apidata->other_data->audit_data;

        //echo "<pre>";print_r($apidata);die();

        $this->load->view("form_via_form/webaudit/main/formviaform_mainform_audit_clone", $data);
    }
    /* end */

    public function formviaformTaskRelease()
    {
        $id = $this->input->post("id"); //fvf_main_ans_id

        $post_data = array("id" => $id, "user_id" => $this->user_id);
        $url  = site_url() . "api/v2/formviaform/task/release/submit";
        $api_response = $this->Sitefunction->callAPI("POST", $url, $post_data, $this->Authorization);

        if (!$api_response) {
            $this->session->set_flashdata('error', 'Something went wrong.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $this->session->set_flashdata('success', 'Task Released Successfully');
        redirect($_SERVER['HTTP_REFERER']);
    }

    public function scanUniqueNumberView()
    {
        $this->load->view("form_via_form/webaudit/main/formviaform_mainform_scan_unique_number");
    }

    public function scanUniqueNumberSubmit()
    {

        $form_unique_number = $this->input->post("form_unique_number");

        //@kiran Functionlity changed just redirect to form list page : 11-04-2023
        if ($form_unique_number) {
            redirect("admin/web/formviaform/main/formlist?form_unique_number=" . $form_unique_number);
            return true;
        }

        $post_data = array("form_unique_number" => $form_unique_number, "user_id" => $this->user_id, "module_id" => $this->module_id);
        $url  = site_url() . "api/v2/formviaform/main/formdata-unique-number";
        $api_response = $this->Sitefunction->callAPI("POST", $url, $post_data, $this->Authorization);

        if (!$api_response) {
            $this->session->set_flashdata('error', 'Record not found.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        set_audit_previous_url_cookie(current_url() . '?' . $_SERVER['QUERY_STRING']);
        $url = 'admin/web/formviaform/main/formfields/' . $api_response->fvf_main_form_id . '?form_unique_number=' . $form_unique_number;

        if ($api_response->is_section_wise_audit && $api_response->fvf_section_id) :
            $url .= "&fvf_section_id=" . $api_response->fvf_section_id;
        endif;

        redirect($url);
    }

    public function ncApproveStore()
    {
        $fvf_main_ans_id = $this->input->post("fvf_main_ans_id");
        $nc_approver_remark = $this->input->post("nc_approver_remark");
        $nc_approve_status = $this->input->post("nc_approve_status");

        if (!$nc_approve_status || !$fvf_main_ans_id) {
            redirect($_SERVER['HTTP_REFERER']);
        }

        $post_data = array("fvf_main_ans_id" => $fvf_main_ans_id, "nc_approve_status" => $nc_approve_status, "nc_approver_remark" => $nc_approver_remark, "user_id" => $this->user_id);
        $url  = site_url() . "api/v2/formviaform/task/nc-approve-submit";
        $api_response = $this->Sitefunction->callAPI("POST", $url, $post_data, $this->Authorization, "return_status");

        if ($api_response && $api_response->status == "error") {
            $this->session->set_flashdata('error', $api_response->message);
            redirect($_SERVER['HTTP_REFERER']);
        }

        $this->session->set_flashdata('success', $api_response->message);
        redirect($_SERVER['HTTP_REFERER']);
    }

    public function fnCheckDirectoryImages()
    {
        $local_directory_path = $this->input->get("local_directory_path");
        $directory_path = $local_directory_path . "\/";
        $directory_images = $this->Sitefunction->getDirectoryImages($directory_path);
        print_r(json_encode($directory_images));
    }

    public function materialqtyApproveStore()
    {

        $fvf_main_ans_id = $this->input->post("fvf_main_ans_id");
        $is_approved = $this->input->post("is_approved");

        if (!$fvf_main_ans_id) {
            redirect($_SERVER['HTTP_REFERER']);
        }

        $post_data = array("fvf_main_ans_id" => $fvf_main_ans_id, "is_approved" => $is_approved, "user_id" => $this->user_id);
        $url  = site_url() . "api/v2/formviaform/material-qty-approve";
        $api_response = $this->Sitefunction->callAPI("POST", $url, $post_data, $this->Authorization, "return_status");

        if ($api_response && $api_response->status == "error") {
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

        $url  = site_url() . "api/v2/formviaform/subform/questions?fvf_sub_form_id=" . $fvf_sub_form_id . "&user_id=" . $this->user_id . "&fvf_main_audit_id=" . $fvf_main_audit_id . "&fvf_main_form_id=" . $fvf_main_form_id;
        //echo $url; die;
        $question_data = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization);

        $url  = site_url() . "api/v1/checksheet/audit/task/responsibility_list?user_id=" . $this->user_id . "&module_id=" . $this->module_id;
        $apidata_responsbility = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization);

        $subformdata = $this->Sitefunction->getIdWiseData("form_via_form_sub_forms", "fvf_sub_form_id", $fvf_sub_form_id);

        $moduledata = $this->Sitefunction->fetchData("modules", array("module_id" => $this->module_id), "module_id,module_name,audit_form_style");
        $columnstyle = $moduledata[0]->audit_form_style == 1 ? 'col-md-6' : ($moduledata[0]->audit_form_style == 2 ? 'col-md-4' : 'col-md-12');

        $subformdata->fvf_main_audit_id = $fvf_main_audit_id;
        $data['question_data'] = $question_data;
        $data['other_data'] = $subformdata;
        $data['responsibility_list'] = $apidata_responsbility;
        $data['columnstyle'] = $columnstyle ?? 0;
        $data['question_id'] = $this->input->get("question_id");
        //echo "<pre>"; print_r($data); die;
        $this->load->view('form_via_form/webaudit/sub/subform_audit_fields', $data);
    }


    public function subFormStoreAudit()
    {


        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])) {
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
        $auditor_signature = $this->input->post("auditor_signature", FALSE);

        $opt_question_id = $this->input->post("opt_question_id");
        $opt_question_name = $this->input->post("opt_question_name");
        $answer_type = $this->input->post("answer_type");
        $option_question_answer = $this->input->post("option_question_answer");
        $option_question_answer = is_array($option_question_answer) ? array_filter($option_question_answer) : [];

        $is_value = $this->input->post("is_value");
        $is_value_hideq = $this->input->post("is_value_hideq");

        if (!$fvf_sub_form_id || !$fvf_sub_field_id || !$answer) {
            redirect($_SERVER['HTTP_REFERER']);
        }
        // echo "<pre>";print_r($this->input->post());exit;
        $form_answer_json = array();

        foreach ($fvf_sub_field_id as $keyA => $value_id) {

            $value_id = is_array($value_id) ? array_values(array_filter($value_id)) : [];

            foreach ($value_id as $keyB => $value) {

                $field_array = array();
                // $field_array['csrf_token'] = $this->security->get_csrf_hash();

                if ($answer[$value]) {
                    $answer[$value] = is_array($answer[$value]) ? array_values(array_filter($answer[$value])) : [];
                }
                if ($fvf_sub_field_id[$value]) {
                    $fvf_sub_field_id[$value] = is_array($fvf_sub_field_id[$value]) ? array_values(array_filter($fvf_sub_field_id[$value])) : [];
                }
                if ($audit_temp_image[$value]) {
                    $audit_temp_image[$value] = is_array($audit_temp_image[$value]) ? array_values(array_filter($audit_temp_image[$value])) : [];
                }

                $field_array['fvf_sub_field_id'] = $fvf_sub_field_id[$value][$keyB];
                $field_array['fvf_sub_field_name'] = $fvf_sub_field_name[$value][$keyB];
                $field_array['fvf_sub_field_type'] = $fvf_sub_field_type[$value][$keyB];
                $field_array['answer'] = $answer[$value][$keyB];
                if (empty($field_array['answer'])) {
                    $field_array['answer'] = $answer[$value];
                }
                $field_array['audit_temp_image'] = isset($audit_temp_image[$value][$keyB]) ? $audit_temp_image[$value][$keyB] : '';
                $field_array['is_nc_marked'] = isset($is_nc_marked[$value][$keyB]) ? $is_nc_marked[$value][$keyB] : 0;
                $field_array['answer_remark'] = isset($answer_remark[$value][$keyB]) ? $answer_remark[$value][$keyB] : "";
                $field_array['is_rnc'] = isset($is_rnc[$value][$keyB]) ? $is_rnc[$value][$keyB] : 0;
                $field_array['is_improvement'] = isset($is_improvement[$value][$keyB]) ? $is_improvement[$value][$keyB] : 0;
                if ($field_array['is_nc_marked']) {
                    if ($task_responsibility_id[$value]) {
                        $task_responsibility_id[$value] = is_array($task_responsibility_id[$value]) ? array_values(array_filter($task_responsibility_id[$value])) : [];
                    }
                    if ($task_target_date[$value]) {
                        $task_target_date[$value] = is_array($task_target_date[$value]) ? array_values(array_filter($task_target_date[$value])) : [];
                    }
                    if ($nc_remark[$value]) {
                        $nc_remark[$value] = is_array($nc_remark[$value]) ? array_values(array_filter($nc_remark[$value])) : [];
                    }
                    $field_array['task_target_date'] = isset($task_target_date[$value][$keyB]) ? $task_target_date[$value][$keyB] : "";
                    $field_array['task_responsibility_id'] = isset($task_responsibility_id[$value][$keyB]) ? $task_responsibility_id[$value][$keyB] : "";
                    $field_array['nc_remark'] = isset($nc_remark[$value][$keyB]) ? $nc_remark[$value][$keyB] : "";
                }
                $field_array['is_value'] = isset($is_value[$value][$keyB]) ? $is_value[$value][$keyB] : 0;

                //Hide question
                if (isset($option_question_answer[$value][$keyB]) && $option_question_answer[$value][$keyB]) :
                    $option_question_answer_pass = array();
                    $option_question_answer_new = is_array($option_question_answer[$value][$keyB]) ? array_filter($option_question_answer[$value][$keyB]) : [];
                    foreach ($option_question_answer_new as $keyoq => $value_opq) {
                        if ($value_opq) {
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

        $post_data = array("user_id" => $user_id, "module_id" => $module_id, "fvf_sub_form_id" => $fvf_sub_form_id, "fvf_main_audit_id" => $fvf_main_audit_id, "auditor_signature_base64" => $auditor_signature, "form_answer_json" => json_encode($form_answer_json));

        //echo "<pre>"; print_r($form_answer_json); die; 
        $csrf_token = $this->security->get_csrf_hash();
        $post_data['csrf_token'] = $csrf_token;



        $Authorization = $this->AuditDashModel->getUserAuthToken($user_id);
        $url = site_url() . "api/v2/formviaform/subform/audit/insert";

        $api_response = $this->Sitefunction->callAPI("POST", $url, $post_data, $Authorization, "return_status");
        //echo "<pre>";print_r($api_response);exit;

        if ($api_response && $api_response->status == "error") {
            $this->session->set_flashdata('error', $api_response->message);
            redirect($_SERVER['HTTP_REFERER']);
        }

        $api_responsedata = $api_response->Root;



        $check_subaudited = $this->db->query("SELECT fvf_sub_audit_id FROM form_via_form_sub_audits WHERE fvf_main_audit_id = '" . $fvf_main_audit_id . "' AND fvf_sub_form_id = '" . $fvf_sub_form_id . "'");
        $fvf_sub_audit_id = $check_subaudited->result()[0]->fvf_sub_audit_id;

        $inserted_subaudit_id = $api_responsedata->fvf_sub_audit_id;
        $this->db->where('fvf_sub_audit_id', $inserted_subaudit_id);
        $detail_data = $this->db->update('form_via_form_sub_audits', array('nc_id' => $question_id));


        $this->session->set_flashdata('success', 'Audit Submitted Successfully');
        redirect("admin/web/formviaform/sub/audited/form/detail/" . $fvf_main_audit_id . '?fvf_sub_form_id=' . $fvf_sub_form_id . '&fvf_sub_audit_id=' . $fvf_sub_audit_id, 'refresh');
    }



    public function formViaFormSubAuditFormDetail()
    {

        $fvf_sub_form_id = $this->input->get("fvf_sub_form_id");
        $fvf_sub_audit_id = $this->input->get("fvf_sub_audit_id");

        $url  = site_url() . "api/v2/formviaform/subform/audit/detail/new/stepwise?user_id=" . $this->user_id . "&fvf_sub_form_id=" . $fvf_sub_form_id . "&fvf_main_audit_id=" . $fvf_main_audit_id . "&fvf_sub_audit_id=" . $fvf_sub_audit_id;


        $audit_detail = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization);
        if (!$audit_detail) {
            redirect($_SERVER['HTTP_REFERER']);
        }

        $audit_detail = $audit_detail[0];

        $data['audit_data'] = $audit_detail->audit_data;
        $data['other_data'] = (object) array(
            "is_action_tab" => $audit_detail->is_action_tab,
            "is_approve_tab" => $audit_detail->is_approve_tab,
            "audit_status_name" => $audit_detail->audit_status_name,
            "task_status_name" => $audit_detail->task_status_name,
            "audited_by" => $audit_detail->audited_by,
            "audited_date" => $audit_detail->created_at
        );
        $data['fvf_sub_audit_id'] = $fvf_sub_audit_id;
        $data['fvf_sub_form_id'] = $fvf_sub_form_id;
        $check_subaudited = $this->db->query("SELECT fvf_main_audit_id FROM form_via_form_sub_audits WHERE fvf_sub_form_id = '" . $fvf_sub_form_id . "' AND fvf_sub_audit_id = '" . $fvf_sub_audit_id . "'");

        $data['fvf_main_audit_id'] = $check_subaudited->result()[0]->fvf_main_audit_id;
        //echo "<pre>"; print_r($data); die;
        $this->load->view('form_via_form/webaudit/sub/subform_nc_closure_audit_detail', $data);
    }
    public function areaNcUsers()
    {
        $area_id = $this->input->get('area_id');
        $form_id = $this->input->get('form_id');
        if (!$area_id || !$form_id) {
            return false;
        }
        $url  = site_url() . "api/v1/checksheet/audit/task/responsibility_list?user_id=" . $this->user_id . "&module_id=" . $this->module_id . "&form_id=" . $form_id . "&area_id=" . $area_id;
        $apidata_responsbility = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization);
        print_r(json_encode($apidata_responsbility));
    }

    /*@kiran@13072023 - Activity screen pagination*/
    public function auditsListNew()
    {
        // $labelApi = site_url()."api/v3/common/dynamiclabel/label-list?user_id=".$this->user_id."&module_id=".$this->module_id."&is_flag=1";
        // $labelData = $this->Sitefunction->callAPI("GET",$labelApi,"","");
        // if(empty($labelData)){
        //     $labelData = (object) array(
        //         "audit_date_list" => "Submission Date",
        //         "audit_qr_list" => "QR",
        //         "ticket_no_list" => "ID",
        //         "submitted_by_list" => "Submitted By",
        //     );
        // }
        // $data['labelData'] = $labelData;
        $is_draft = $this->input->get("is_draft");
        $data['title_name'] = $is_draft ? 'Audit-Drafts' : 'Audits';
        $data['is_draft'] = $is_draft ? 1 : 0;
        $this->load->view('form_via_form/webaudit/main/formviaform_mainform_audits_new', $data);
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
            'filter_search' => $searchValue ?? ""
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
    public function auditHideEditView()
    {
        $fvf_main_op_quest_audit_id = $this->input->get("fvf_main_op_quest_audit_id");
        $fvf_main_audit_id = $this->input->get("fvf_main_audit_id");
        if (!$fvf_main_op_quest_audit_id) {
            return false;
        }
        $url  = site_url() . "api/v2/formviaform/mainform/hide-answer-data-view?user_id=" . $this->user_id . "&fvf_main_audit_id=" . $fvf_main_audit_id . "&fvf_main_op_quest_audit_id=" . $fvf_main_op_quest_audit_id;
        $audit_data = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization);
        if (!is_object($audit_data) || !isset($audit_data->fvf_main_op_quest_answer)) {
            return false;
        }
        $audit_data->answer = $audit_data->fvf_main_op_quest_answer;
        $data['audit_data'] = $audit_data;
        $this->load->view('form_via_form/webaudit/main/formviaform_mainform_audit_hide_edit', $data);
    }
    public function auditHideEditStore()
    {
        $fvf_main_op_quest_audit_id = $this->input->post("fvf_main_op_quest_audit_id");
        $fvf_main_op_quest_answer = $this->input->post("answer");
        if (!$fvf_main_op_quest_audit_id || (!$fvf_main_op_quest_answer && $fvf_main_op_quest_answer != 0)) {
            $this->session->set_flashdata('error', 'Please complete all fields.');
            redirect($_SERVER['HTTP_REFERER']);
        }
        $post_data = array("user_id" => $this->user_id, "fvf_main_op_quest_audit_id" => $fvf_main_op_quest_audit_id, "fvf_main_op_quest_answer" => $fvf_main_op_quest_answer);
        $url = site_url() . "api/v2/formviaform/mainform/hide-answer-data-store";
        $api_response = $this->Sitefunction->callAPI("POST", $url, $post_data, $this->Authorization);
        redirect($_SERVER['HTTP_REFERER']);
    }
    /* end */

    /*@kiran@02082023 - Secondary forms ajax*/
    public function secondaryForms()
    {
        $fvf_main_audit_id = $this->input->get('fvf_main_audit_id');
        $fvf_main_form_id = $this->input->get('fvf_main_form_id');
        if (!$fvf_main_form_id || !$fvf_main_audit_id) {
            return false;
        }
        $urlSecondary = site_url() . "api/v2/formviaform/secondary-forms-new?user_id=" . $this->user_id . "&fvf_main_audit_id=" . $fvf_main_audit_id . "&fvf_main_form_id=" . $fvf_main_form_id;
        $secondaryFormList = $this->Sitefunction->callAPI("GET", $urlSecondary, "", $this->Authorization);
        $data['secondaryFormList'] = $secondaryFormList;
        // echo '<pre>';print_r($data); echo '</pre>';exit;
        $this->load->view('form_via_form/webaudit/main/formviaform_secondaryforms_view', $data);
    }
    /*end*/

    /*@kiran@11082023 - workflow check api new*/
    public function workflowCheckApi()
    {
        $post_data = $this->input->post();
        $post_data['user_id'] = $this->user_id;
        $url = site_url() . "api/v2/formviaform/find-action-workflow";
        $api_response = $this->Sitefunction->callAPI("POST", $url, $post_data, $this->Authorization);
        $data = $api_response ? $api_response : false;
        print_r(json_encode($data));
        die();
    }
    /* end*/

    /*@kiran@16082023 - IF-block-status insert in-background*/
    public function ifblockStatusBgApi()
    {
        $post_data = $this->input->post();
        $post_data['user_id'] = $this->user_id;
        $this->session->set_userdata('last_auditid', NULL);
        $url = site_url() . "api/v2/formviaform/secondary/ifblock-status-new";
        $api_response = $this->Sitefunction->callAPI("POST", $url, $post_data, $this->Authorization);
        $data = $api_response ? $api_response : false;

        //@kiran@16102023 - TVS bug resolved IF-block
        if ($data) {
            http_response_code(200);
            echo json_encode([
                "status" => "success",
                "message" => "Secondary Status Updated",
                "data" => $data
            ]);
        } else {
            http_response_code(400);
            echo json_encode([
                "status" => "error",
                "message" => "Conditions not found",
                "data" => null
            ]);
        }
    }

    /*  get all audited nc form mapped with main audit id
    *   Created By: Vipin
    *   Created On: 04 Dec 20233
    */
    public function formViaFormNCAuditedForm($nc_id)
    {
        $redirect = $this->input->get('redirect');
        $url  = site_url() . "api/v3/formviaform/task-to-me/nc-form-audits?user_id=" . $this->user_id . "&nc_id=" . $nc_id;
        $data['audit_list'] = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization);
        $data['title_name'] = "NC form audits";
        $form_data = $this->db->select('fvf_main_form_name')->get_where('form_via_form_main_forms', array('fvf_main_form_id' => $data['audit_list'][0]->fvf_main_form_id))->row_array();;
        $data['form_name'] = $form_data['fvf_main_form_name'];
        $data['redirect'] = $redirect;
        // $data['screentype'] = 'auditlist'; 
        $this->load->view('form_via_form/webaudit/nc/formviaform_ncform_audits', $data);
    }

    /*
    Get external api answer type data
    Created by : Kiran Suthar
    Date : 08-Jan-2024
    */
    public function getExternalApiData()
    {
        $answer = $this->input->get('answer');
        $question_id = $this->input->get('question_id');
        if (!$answer || !$question_id) {
            return false;
        }
        $urlapi = site_url() . "api/v3/formviaform/question/external-api-fetch";
        $post_data = array("user_id" => $this->user_id, "question_id" => $question_id, "answer" => $answer);
        $apidata = $this->Sitefunction->callAPI("POST", $urlapi, $post_data, $this->Authorization);
        if (empty(is_array($apidata) ? array_filter($apidata) : [])) {
            http_response_code(204); // No Content
            exit;
        } else {
            header('Content-Type: application/json');
            echo json_encode($apidata);
        }
    }

    // Dynamic QR label by maulik#18-19Jan2024
    public function dynamicQR($fvf_main_audit_id)
    {
        $data['fvf_main_audit_id'] = $fvf_main_audit_id;
        $array_arg = array("fvf_main_audit_id" => $fvf_main_audit_id);
        $data['audit_detail'] = $this->getMainAuditDetailNewForDynamicQR($array_arg);
        $auditqrpath = IMAGES_UPLOAD_DISPLAY_PATH . "form_via_form/audit_qrcodes/qrcodeaudit_" . $fvf_main_audit_id . ".png";
        $data['audit_qrcode'] = file_exists($auditqrpath) ? site_url() . $auditqrpath : '';
        $data['main_audit_data'] = $this->Sitefunction->fetchDataSingleRow("form_via_form_main_audits", array("fvf_main_audit_id" => $fvf_main_audit_id), "created_at,linked_mainaudit_id");
        //$data['sku_code'] = $this->getSubSkuCode($fvf_main_audit_id);
        if ($data['main_audit_data']->linked_mainaudit_id) {
            $array_linked_audit_arg = array("fvf_main_audit_id" => $data['main_audit_data']->linked_mainaudit_id);
            $data['linked_main_audit'] = $data['audit_detail']; //@kiran@12022024
            $data['audit_detail'] = $this->getMainAuditDetailNewForDynamicQR($array_linked_audit_arg);
        }
        //echo '<pre>';print_r($data);echo '</pre>';exit;
        $this->load->view('form_via_form/webaudit/main/formviaform_mainform_audits_dynamic_qr_generate', $data);
    }

    public function getMainAuditDetailNewForDynamicQR($array_arg)
    {
        $this->db->select("audit_answers.fvf_main_ans_id, audit_answers.fvf_main_audit_id, audit_answers.fvf_main_field_id, audit_answers.fvf_main_field_name, audit_answers.fvf_main_field_type, audit_answers.answer, audit_answers.fvf_section_id, audit_answers.fvf_section_name, audit_answers.fvf_main_form_id , mf.is_displayIn_QR,audit_answers.fvf_main_field_option_id");
        $this->db->join('form_via_form_main_fields as mf', 'audit_answers.fvf_main_field_id = mf.fvf_main_field_id', 'left');
        $this->db->where('audit_answers.fvf_main_audit_id', $array_arg['fvf_main_audit_id']);
        $this->db->where('mf.is_displayIn_QR', 1);
        $res = $this->db->get('form_via_form_main_audit_answers as audit_answers');
        if ($res->num_rows() > 0) {
            return $res->result();
        } else {
            return array();
        }
    }
    public function getSubSkuCode($fvf_main_audit_id)
    {
        $this->db->select("mt.material_sku_code");
        $this->db->join('material_types as mt', 'mt.materialtype_id = fvfma.sku_id', 'left');
        $this->db->where('fvfma.fvf_main_audit_id', $fvf_main_audit_id);
        $this->db->where('fvfma.deleted_at', '0000-00-00 00:00:00');
        $res = $this->db->get('form_via_form_main_audits as fvfma');
        if ($res->num_rows() > 0) {
            return $res->row();
        } else {
            return array();
        }
    }

    //@gunjan@24062024-function for sending NC audits for approvals
    public function formviaformApproveAuditBackup()
    {
        $ids = $this->input->post('approveAudit');

        if (!empty($ids)) {
            foreach ($ids as $ids) {
                $updateAuditStatus = array("is_remark_checked" => 1);
                $this->Sitefunction->updateData("form_via_form_main_audit_answers", "fvf_main_ans_id", $ids, $updateAuditStatus);
            }
            $url = $_SERVER['HTTP_REFERER'];
            $this->session->set_flashdata('success', 'Selected audit successufully sent for approval');
            redirect($url, 'refresh');
            die();
        } else {
            $url = $_SERVER['HTTP_REFERER'];
            $this->session->set_flashdata('error', 'Please select checkbox.');
            redirect($url, 'refresh');
            die();
        }
    }
    //@end

    //@gunjan@24062024-function for sending NC audits for approvals
    public function formviaformApproveAudit()
    {
        $ids = $this->input->post('approveAudit');
        $fvf_main_ans_id = implode(',', $ids);
        //print_r($fvf_main_ans_id);die;
        $sentForApproval = 1;
        if (!empty($fvf_main_ans_id)) {
            $post_data = array("fvf_main_ans_id" => $fvf_main_ans_id, "user_id" => $this->user_id, "sentForApproval" => $sentForApproval);
            $url  = site_url() . "api/v3/formviaform/task-to-me/nc-sentforapproval";
            $api_response = $this->Sitefunction->callAPI("POST", $url, $post_data, $this->Authorization, "return_status");
            if ($api_response && $api_response->status == "error") {
                $this->session->set_flashdata('error', $api_response->message);
                redirect($_SERVER['HTTP_REFERER']);
            } else {
                $this->session->set_flashdata('success', 'updated');
                redirect($_SERVER['HTTP_REFERER']);
            }
        } else {
            $url = $_SERVER['HTTP_REFERER'];
            $this->session->set_flashdata('error', 'Please select checkbox.');
            redirect($url, 'refresh');
            die();
        }
    }
    //@end

    //@mitesh@02072024-To get hidden question list based on selected
    public function getHiddenQuestions()
    {
        $response = [
            'status' => false,
            'message' => 'Something went wrong! Please try again'
        ];

        $question_id = $this->input->post('question_id');
        $selected_option_id = $this->input->post('selected_option_id');
        $section_id = $this->input->post('section_id');
        $clone_id = $this->input->post('clone_id');
        $clone_id = $clone_id ? $clone_id : 0;
        $question_counter = $this->input->post('question_counter');//@mitesh@10092025#RepeatQuestion
        $question_counter = $question_counter ? $question_counter : 0;//@mitesh@10092025#RepeatQuestion
        $fvf_main_ans_id = $this->input->post('fvf_main_ans_id');
        $fvf_main_ans_id = $fvf_main_ans_id ? $fvf_main_ans_id : '';
        $rel_option_id = $this->input->post('rel_option_id');
        $is_clone_icon = $this->input->post('is_clone_icon');//@mitesh@31072025#HiddenQuestionDrillDown
        $rel_option_id = $rel_option_id?$rel_option_id:'';

        if ($question_id && $selected_option_id) {
            $url = site_url() . "api/v3/formviaform/question/hide-questions?user_id=" . $this->user_id . "&fvf_main_field_id=" . $question_id . "&fvf_main_field_option_id=" . $selected_option_id . '&fvf_main_ans_id=' . $fvf_main_ans_id.'&rel_option_id='.$rel_option_id;
            $question_data = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization, 'return');
            if ($question_data && $question_data->status == 'success') {
                $response['status'] = true;
                $response['message'] = $question_data->message;
                $response['data'] = $question_data->Root->records;
                $response['view'] = $this->load->view(
                    'form_via_form/webaudit/main/v3/hidden_question_list',
                    [
                        'uniqueSectionCount' => $clone_id,
                        'uniqueQuestionCount' => $question_counter, //@mitesh@10092025#RepeatQuestion
                        'option_questions' => $question_data->Root->records,
                        'question_id' => $question_id,
                        'section_id' => $section_id,
                        'is_clone_icon' => $is_clone_icon,
                    ],
                    true
                );
            }
        }
        echo json_encode($response);
    }

    public function getQuestionList()
    {
        $response = [
            'status' => false
        ];

        $formId = $this->input->post('form_id');
        $sectionId = $this->input->post('section_id');
        $repeatSectionCount = $this->input->post('repeat_section_count');

        // @mitesh@16042025#RepeatSectionApiCall - New parameter passed from view page - ajax call - repeat section time 
        $fvf_main_audit_id = $this->input->post('fvf_main_audit_id');
        $is_clone_icon = $this->input->post('is_clone_icon');
        $is_draft_audit = $this->input->post('is_draft_audit');
        $linked_mainaudit_id = $this->input->post('linked_mainaudit_id');

        $is_open_url = $this->input->post('is_open_url');

        if ($formId && $sectionId) {

            //$url = site_url() . "api/v3/formviaform/questions?fvf_main_form_id=" . $formId . "&user_id=" . $this->user_id . "&fvf_section_id=" . $sectionId;#This line commented by@mitesh@16042025#RepeatSectionApiCall - To call same api during repeat section as same as page loading 
            $url = site_url() . "api/v3/formviaform/questions?fvf_main_form_id=" . $formId . "&user_id=" . $this->user_id . "&fvf_section_id=" . $sectionId . "&fvf_main_audit_id=" . $fvf_main_audit_id . "&is_clone_icon=" . $is_clone_icon . "&is_draft_audit=$is_draft_audit&linked_mainaudit_id=$linked_mainaudit_id&is_open_url=$is_open_url"; //@mitesh@saveasdraft@30072024 -- added lined_main_audit_id to check if linked main audit id draft exist or not - to show draft popup 

            $apiData = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization);
            if ($apiData && isset($apiData->section_data) && isset($apiData->section_data[0])) {
                $other_data = $apiData->other_data; #@mitesh@16012025 - #Answer_Formula

                $mainFormlist = $this->Sitefunction->getIdWiseData("form_via_form_main_forms", "fvf_main_form_id", $formId);
                $columnstyle = $mainFormlist->fvf_main_form_style == 1 ? 'col-md-12' : ($mainFormlist->fvf_main_form_style == 2 ? 'col-md-6' : 'col-md-4');

                $url  = site_url() . "api/v1/checksheet/audit/task/responsibility_list?user_id=" . $this->user_id . "&module_id=" . $this->module_id . "&form_id=" . $formId;
                $apidata_responsbility = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization);

                //@kiran@16032026 - get department from responsibilty list
                $departments = $this->getUserDepartments($apidata_responsbility);
                //@kiran@16032026 - End

                $value_sec = $apiData->section_data[0];
                $view = $this->load->view("form_via_form/webaudit/main/v3/formviaform_mainform_questions", [
                    'main_form_data' => $mainFormlist, #@mitesh@29012025 - For disable serial number 
                    'value_sec' => $value_sec,
                    'uniqueSectionCount' => $repeatSectionCount,
                    'question_count' => 1,
                    'columnstyle' => $columnstyle,
                    'responsibility_list' => $apidata_responsbility,
                    'departments' => $departments,
                    'other_data' => $other_data, #@mitesh@16012025 - #Answer_Formula
                    'repeat_section_call' => 1, #@mitesh@30012025 - #TotalScroreRepeatSection
                    'is_audit_edit' => $this->input->post('is_audit_edit') ? 1 : 0 //@mitesh@31072026#AuditEditQuestionLevelLock - keep lock on repeated sections during audit edit
                ], true);

                $response = [
                    'status' => true,
                    'view' => $view
                ];
            }
        }
        echo json_encode($response);
    }

    //@kiran@02092025#isrepeatquestion - Repeat Question Button
    public function cloneQuestion(){
        $response = [
            'status' => false
        ];
        $formId = $this->input->post('form_id');
        $sectionId = $this->input->post('section_id');
        $question_id = $this->input->post('question_id');
        $repeat_section_count = $this->input->post('repeat_section_count');
        $question_repeat_no = $this->input->post('question_repeat_no');
        // @mitesh@16042025#RepeatSectionApiCall - New parameter passed from view page - ajax call - repeat section time 
        $fvf_main_audit_id = $this->input->post('fvf_main_audit_id');
        $is_clone_icon = $this->input->post('is_clone_icon');
        $is_draft_audit = $this->input->post('is_draft_audit');
        $linked_mainaudit_id = $this->input->post('linked_mainaudit_id');
        $question_count = $this->input->post('question_count');
        $apiQuestionSelectedAnswers = $this->input->post('api_question_selected_answers');//To Exclude Selected API Answer Type's answers @mitesh@15092025#API_ExcludeSameOptionInRepeatQuestion

        $is_open_url = $this->input->post('is_open_url');

        if ($formId && $sectionId && $question_id) {

            //$url = site_url() . "api/v3/formviaform/questions?fvf_main_form_id=" . $formId . "&user_id=" . $this->user_id . "&fvf_section_id=" . $sectionId;#This line commented by@mitesh@16042025#RepeatSectionApiCall - To call same api during repeat section as same as page loading 
            $url = site_url() . "api/v3/formviaform/questions?fvf_main_form_id=" . $formId . "&user_id=" . $this->user_id . "&fvf_section_id=" . $sectionId . "&fvf_main_audit_id=" . $fvf_main_audit_id . "&is_clone_icon=" . $is_clone_icon . "&is_draft_audit=$is_draft_audit&linked_mainaudit_id=$linked_mainaudit_id&is_open_url=$is_open_url&fvf_main_field_id=$question_id"; //@mitesh@saveasdraft@30072024 -- added lined_main_audit_id to check if linked main audit id draft exist or not - to show draft popup 

            $apiData = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization);
            if ($apiData && isset($apiData->section_data) && isset($apiData->section_data[0])) {
                $other_data = $apiData->other_data; #@mitesh@16012025 - #Answer_Formula

                $mainFormlist = $this->Sitefunction->getIdWiseData("form_via_form_main_forms", "fvf_main_form_id", $formId);
                //$columnstyle = $mainFormlist->fvf_main_form_style == 1 ? 'col-md-12' : ($mainFormlist->fvf_main_form_style == 2 ? 'col-md-6' : 'col-md-4'); //@mitesh@24112025#RepeatQuestionStyle=FullWidth -- Commented this line
                $columnstyle = "col-md-12"; //@mitesh@24112025#RepeatQuestionStyle=FullWidth
                $url  = site_url() . "api/v1/checksheet/audit/task/responsibility_list?user_id=" . $this->user_id . "&module_id=" . $this->module_id . "&form_id=" . $formId;
                $apidata_responsbility = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization);

                //@bhavesh@16032026 - department from responsibilty list
                // Extract all departments
                $departments = array_column($apidata_responsbility, 'department');

                // Replace empty values with "NA"
                $departments = array_map(function($dept) {
                    return empty($dept) ? 'NA' : $dept;
                }, $departments);

                // Get unique departments
                $departments = array_unique($departments);

                // Reindex the array
                $departments = array_values($departments);

                // Optional: Sort alphabetically
                sort($departments);
                //@bhavesh@16032026 - End

                $value_sec = $apiData->section_data[0];
                $view = $this->load->view("form_via_form/webaudit/main/v3/formviaform_mainform_question_item", [
                    'main_form_data' => $mainFormlist, #@mitesh@29012025 - For disable serial number 
                    'value_sec' => $value_sec,
                    'numberid' => $question_repeat_no,
                    'uniqueQuestionCount' => ($question_repeat_no-1),
                    'value' => $value_sec->question_data[0], // only for clone question
                    'uniqueSectionCount' => $repeat_section_count,
                    'question_count' => 1,
                    'columnstyle' => $columnstyle,
                    'responsibility_list' => $apidata_responsbility,
                    'other_data' => $other_data, #@mitesh@16012025 - #Answer_Formula
                    'repeat_section_call' => 1, #@mitesh@30012025 - #TotalScroreRepeatSection
                    'question_count' => ($question_count."_1"),
                    'is_repeat_question' => 1,
                    'api_question_selected_answers'=>$apiQuestionSelectedAnswers, //@mitesh@15092025#API_ExcludeSameOptionInRepeatQuestion
                    'department_list' => $departments, //@bhavesh@16032026 - department from responsibilty list
                    'is_audit_edit' => $this->input->post('is_audit_edit') ? 1 : 0 //@mitesh@31072026#AuditEditQuestionLevelLock
                ], true);

                $response = [
                    'status' => true,
                    'view' => $view
                ];
            }
        }
        echo json_encode($response);
    }
    //end@kiran@02092025

    public function getNumberHtml()
    {
        $response = [
            'status' => false
        ];

        $is_number_value = $this->input->post('is_number_value');
        $fvf_section_id = $this->input->post('fvf_section_id');
        $uniqueSectionCount = $this->input->post('uniqueSectionCount');
        $uniqueQuestionCount = $this->input->post('uniqueQuestionCount');
        $fvf_main_field_id = $this->input->post('fvf_main_field_id');
        $value = $this->input->post('value');
        $remove_btn = $this->input->post('remove_btn');

        $numberValueAr = [
            'is_number_value' => $is_number_value,
            'fvf_section_id' => $fvf_section_id,
            'uniqueSectionCount' => $uniqueSectionCount,
            'uniqueQuestionCount' => $uniqueQuestionCount,
            'fvf_main_field_id' => $fvf_main_field_id,
            'value' => $value,
            'remove_btn' => $remove_btn
        ];

        $view = $this->load->view("form_via_form/webaudit/main/v3/number_value", $numberValueAr, true);

        $response = [
            'status' => true,
            'view' => $view
        ];

        echo json_encode($response);
    }

    public function deleteMedia()
    {
        $filePath = $this->input->post('file_path');
        $answerId = $this->input->post('answer_id');
        $columnType = $this->input->post('column_type');
        // @Nilesh@30062026##-Delete voice recording file from db
        if ($filePath) {
            $relative_path = str_replace(base_url(), '', $filePath);
            if (file_exists($relative_path) && is_file($relative_path)) {
                @unlink($relative_path);
            }
        }

        if ($answerId && $columnType == 3) {
            $updateData = array('voice_recording_file' => NULL);
            $this->Sitefunction->updateData("form_via_form_main_audit_answers", "fvf_main_ans_id", $answerId, $updateData);
        }
        // @Nilesh@30062026##-Delete voice recording file from db

        $post_data = [
            'file_path' => $filePath,
            'answer_id' => $answerId,
            'column_type' => $columnType,
            'user_id' => $this->user_id
        ];

        $url = site_url() . "api/v4/media/removeImage";
        $api_response = $this->Sitefunction->callAPI("POST", $url, $post_data, $this->Authorization, "return");

        echo json_encode($api_response);
    }

    function getUserDepartments($apidata_responsbility){
        //@bhavesh@16032026 - department from responsibilty list
        // Extract all departments
        $departments = array_column($apidata_responsbility, 'department');
        // Replace empty values with "NA"
        $departments = array_map(function($dept) {
            return empty($dept) ? 'NA' : $dept;
        }, $departments);
        // Get unique departments
        $departments = array_unique($departments);
        // Reindex the array
        $departments = array_values($departments);
        // Optional: Sort alphabetically
        sort($departments);
        return $departments;
    }

    //@mitesh@09042026#preview-all-sections
    function previewAllSections(){
        $fvf_main_audit_id = $this->input->post('fvf_main_audit_id');
        $fvf_main_form_id = $this->input->post('fvf_main_form_id');
        $fvf_section_id = '';
        $is_clone_icon = 1;
        $is_draft_audit = 0;
        $linked_mainaudit_id = '';
        $is_open_url = '';
        $is_resubmit_icon = 0;
        $alarm_id = '';
        $fvf_main_field_id_repeatqn = '';

        if($fvf_main_audit_id)
        {
            $url = site_url() . "api/v3/formviaform/questions?fvf_main_form_id=" . $fvf_main_form_id . "&user_id=" . $this->user_id . "&fvf_section_id=" . $fvf_section_id . "&fvf_main_audit_id=" . $fvf_main_audit_id . "&is_clone_icon=" . $is_clone_icon . "&is_draft_audit=$is_draft_audit&linked_mainaudit_id=$linked_mainaudit_id&is_open_url=$is_open_url&is_resubmit_icon=$is_resubmit_icon&alarm_id=$alarm_id&fvf_main_field_id=$fvf_main_field_id_repeatqn";
            $apidata = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization);
            $view = $this->load->view('form_via_form/webaudit/main/v3/preview_all_sections', ['apidata' => $apidata], true);
            
        }
        else
        {
            $apidata = [];
            $view = "";
        }

        $response = [
            'apidata'=>$apidata,
            'status'=>$view?true:false,
            'message'=>$view?'All section preview':'No form found',
            'view'=>$view
        ];
        echo json_encode($response);
    }
}
