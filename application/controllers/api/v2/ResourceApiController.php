<?php 


if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

require APPPATH . '/libraries/REST_Controller.php';

class ResourceApiController extends REST_Controller {

    public function __construct(){  
        parent::__construct();
        $techfiles = array();
        $this->load->model('FormViaFormMainModel');
    }

    public function resourceDetail_get(){

        $user_id = $this->input->get("user_id");
        $location_id = $this->input->get("location_id");

        if(!$user_id || !$location_id){
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $headers = $this->input->request_headers();
         //09062025@uditprajapati code added for  Authorization and authorization
             $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
        if (!array_key_exists('Authorization', $headers) || empty($headers['Authorization'])) {
            $status = "header request failed";
            $message = '';
            $techfiles =  array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);
        
        if (!$decodedToken) {
            $status = "invalid";
            $message = SESSION_EXPIRE_MSG;
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $location_data = $this->Sitefunction->fetchData("locations",array("location_id"=>$location_id))[0] ?? "";

        if(!$location_data){
            $status = "error";
            $message = "No record found";
            $techfiles = (object) array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200); 
        }
        
        if($location_data->company_id != $decodedToken->company_id):
            $status = "error";
            $message = "No record found";
            $techfiles = (object) array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200); 
        endif;

        $location_data->modules = [];
        if($location_data->resource_photo):
            $location_data->resource_photo = file_exists("uploads/resource/resource_photo/".$location_data->resource_photo) ? site_url()."uploads/resource/resource_photo/".$location_data->resource_photo : "";
        endif;

        $location_data->attached_data_file_url = "";
        if($location_data->attached_data_file):
            $location_data->attached_data_file_url = file_exists("uploads/resource/attached_invoice/".$location_data->attached_data_file) ? site_url()."uploads/resource/attached_invoice/".$location_data->attached_data_file : "";
        endif;

        $location_data->attached_calibration_certificate_file_url = "";
        if($location_data->attached_calibration_certificate_file):
            $location_data->attached_calibration_certificate_file_url = file_exists("uploads/resource/attached_invoice/".$location_data->attached_calibration_certificate_file) ? site_url()."uploads/resource/attached_invoice/".$location_data->attached_calibration_certificate_file : "";
        endif;

        $location_data->attached_asset_img_url = "";
        if($location_data->attached_asset_img):
            $location_data->attached_asset_img_url = file_exists("uploads/resource/attached_invoice/".$location_data->attached_asset_img) ? site_url()."uploads/resource/attached_invoice/".$location_data->attached_asset_img : "";
        endif;

        //add code for direct audit or form list will shown #vipin@28mar2023 //Bug - QA - Module images are not visible in case user is accessing form using Resource QR
        $location_data->is_direct_audit = 0;
        $path = site_url()."uploads/module_image/";
        $form_module_list = $this->db->select('modules.module_id,module_name,group_concat(form_id)as form_id_list,module_type,CASE WHEN module_image !="" THEN CONCAT("'.$path.'","",module_image) ELSE "" END as module_image, 3 as selected_tab_id,company_id,module_bgcolor')->join('modules','ram.module_id = modules.module_id','left')->group_by('ram.module_id')->get_where('resource_assigned_modules as ram',array('resource_id' => $location_id, 'modules.deleted_at' => '0000-00-00 00:00:00'))->result();
        

        $location_data->resource_modules = $form_module_list;
        if($location_data->is_showdetail_qrcode != 1 && count($form_module_list) == 1){
            $form_id_list = explode(',', $form_module_list[0]->form_id_list);
            if(count($form_id_list) == 1){
                $location_data->is_direct_audit = 1;
                $location_data->form_id = $form_id_list[0];
                $location_data->form_module_id = $form_module_list[0]->module_id;
            }
        }
        // end code for direct audit or form list will shown

        //@kiran@17102025 - Bug - QA - Module images are not visible in case user is accessing form using Resource QR
        if($location_data->resource_modules && !empty($location_data->resource_modules)){
            $data_modules = [];
            foreach($location_data->resource_modules as $mdata){
                $image_url = $mdata->module_image;
                $exp_img = explode('uploads/module_image/', $image_url);
                if($exp_img){
                    $path = IMAGES_UPLOAD_DISPLAY_PATH . $mdata->company_id . '/module-images/'.$exp_img[1];
                    if (!file_exists($path)) {
                        $iconPath = FCPATH . "assets/image_used/module_icons/" . $exp_img[1];
                        if (file_exists($iconPath)) {
                            $mdata->module_image = site_url() . "assets/image_used/module_icons/" . $exp_img[1];
                        } else {
                            $mdata->module_image = site_url() . "assets/thumbnails/module_thumbnail.png";
                        }
                    }
                    else{
                        $mdata->module_image = site_url().IMAGES_UPLOAD_DISPLAY_PATH . $mdata->company_id. '/module-images/'.$exp_img[1];
                    }
                }
                $data_modules[] = $mdata;
            }
            $location_data->resource_modules = $data_modules;
        }
        //end@kiran@17102025

        $location_data->form_data = (object)array();
        $form_data = "";
        if($location_data->form_module_id && $location_data->form_id):
            $module_data = $this->Sitefunction->fetchData("modules",array("module_id"=>$location_data->form_module_id,"deleted_at"=>"0000-00-00 00:00:00"),"module_name,module_type,module_id")[0] ?? "";
            if($module_data):
                if($module_data->module_type == 'form_via_form'):
                    $form_data = $this->Sitefunction->fetchData("form_via_form_main_forms",array("fvf_main_form_id"=>$location_data->form_id,"deleted_at"=>"0000-00-00 00:00:00"),"fvf_main_form_id as form_id,fvf_main_form_name as form_name,is_section_wise_audit,module_id,is_section_show,is_section_shift_audit,is_section_shift_timecheck,fvf_main_form_id")[0] ?? "";
                endif;
                if($module_data->module_type == 'facility_reservations'):
                    $form_data = $this->Sitefunction->fetchData("facilities",array("id"=>$location_data->form_id,"deleted_at"=>NULL),"id as form_id,name as form_name,module_id")[0] ?? "";
                endif;
                if($form_data):
                    $form_data->module_type = $module_data->module_type;
                    $form_data->module_name = $module_data->module_name;
                    $form_data->app_labels = $this->ModuleModel->getModuleLabel($module_data->module_id);
                    $form_data->area_id = $location_data->department_id;
                    $location_data->form_data = $form_data;
                    $form_data->fvf_section_id = "";
                    if($form_data->is_section_wise_audit):
                        /* @kiran@2-5-23, please check if the last audit of the form is a draft or not. If it is a draft audit, then pass the audit ID of the last audit. At the application end, the section list will always open with remaining sections marked as yellow and completed sections marked as green. */
                        /*//code commented @kiran@29052025-386213 - Shift Section Audit was working on Resource QR only, it is to be implemnte on checkhseet QR as well. Module based shift creation was static, it is to be made dynamic.
                        if($form_data->is_section_shift_audit == 1){
                            $lastauditq = $this->db->query("SELECT created_at,fvf_main_audit_id,is_draft_save FROM form_via_form_main_audits WHERE fvf_main_form_id = ".$form_data->form_id." AND deleted_at = '0000-00-00 00:00:00' ORDER BY created_at DESC LIMIT 0,1");
                            $lastaudit_data = $lastauditq->num_rows() > 0 ? $lastauditq->row() : "";
                            if($lastaudit_data->is_draft_save == 1):
                                //$form_data->fvf_main_audit_id = $lastaudit_data->fvf_main_audit_id ?? '';
                                //@kiran@10042024#shifttimecheck  Get the shift time for the last audit
                                if($form_data->is_section_shift_timecheck == 1){
                                    $form_data->fvf_main_audit_id = "";
                                    $currentTime = date('H:i:s');
                                    $lastAuditTime = date('H:i:s',strtotime($lastaudit_data->created_at));
                                    $auditShift = $this->FormViaFormMainModel->getShiftTimeAudit($form_data->module_id,strtotime($lastaudit_data->created_at));
                                    // Check if the current time falls within the shift time of the last audit
                                    if($auditShift && ($currentTime >= $auditShift->start_time && $currentTime <= $auditShift->end_time)):
                                        // Set the audit ID of the last audit , in app existing draft audit will be open on click of Checksheet
                                        $form_data->fvf_main_audit_id = $lastaudit_data->fvf_main_audit_id ?? '';
                                    endif;
                                }else{
                                    // Set the audit ID of the last audit , in app existing draft audit will be open on click of Checksheet
                                    $form_data->fvf_main_audit_id = $lastaudit_data->fvf_main_audit_id ?? '';
                                }
                                //End@kiran@kiran@10042024
                            endif;
                        }*/
                        //End

                        //@kiran@29052025 - 386213 - Shift Section Audit was working on Resource QR only, it is to be implemnte on checkhseet QR as well. Module based shift creation was static, it is to be made dynamic.
                        if($form_data && $form_data->is_section_shift_audit == 1){
                            $auditID = $this->FormViaFormMainModel->getShiftLastAuditID($form_data);
                            $form_data->fvf_main_audit_id = $auditID ?? "";
                        }
                        //end

                        if($form_data->is_section_show != 1){
                            $sectionData = $this->FormViaFormMainModel->nextSectionIdApi(array("fvf_main_form_id"=>$form_data->form_id,"user_id"=>$user_id,"fvf_main_audit_id"=>$form_data->fvf_main_audit_id ?? ""));
                            $form_data->fvf_section_id = $sectionData->fvf_section_id ?? "";
                        }

                    endif;
                endif;
            endif;
        endif;

        $status = "success";
        $message = "Listed Succesfully.";
        $techfiles = (object) $location_data;
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }

}

?>