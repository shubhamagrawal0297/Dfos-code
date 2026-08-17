<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class FormViaFormReportCronController extends CI_Controller {
    
    public function __construct()
    {
        
        parent::__construct();
        $this->load->model('FormViaFormReportModel');
        $this->load->model("FormViaFormMainModel");
        $this->load->model("ReportColumnDynamicModel");
        $this->load->model("IOTModel");
        
    
    }
    
    
    
    public function ncReportListCron($companyId){

        
        
        $todate = date("Y-m-d");
        $fromdate = date("Y-m-d", strtotime("-7 day"));
        

        

        //$companyIdLists = $this->User->getDistictCompanyIdLists();
        
        //foreach($companyIdLists as $companyId){
             
             //$company_id = $companyId->company_id;
             $company_id = $companyId;
             
             //print_r($company_id); die;
             $moduleIdLists = $this->User->getAllModuleIdLists($company_id); 

             

             foreach($moduleIdLists as $moduleId){

                 $module_id = $moduleId->module_id;

                 $arg = array("company_id"=> $company_id,"module_id"=> $module_id,"fromdate"=>$fromdate,"todate"=>$todate,"report_type"=>$report_type); 

                 //echo "<pre>"; print_r($arg); die;  

                 $nc_list = $this->FormViaFormReportModel->getNCReportNClistNew($arg); 
                 
                 if (empty($nc_list)) { continue; }
                 //echo "<pre>"; print_r($nc_list); 
                 
                $this->load->library("excel");
                $object = new PHPExcel();
                $object->setActiveSheetIndex(0);
                $table_columns = array("ID",
                                       "Audit Date",
                                       "Checksheet",
                                       "Site",
                                       "Plant",
                                       "Area",
                                       "Audited By",
                                       "Section",
                                       "Question",
                                       "Answer",
                                       "Answer Remark",
                                       "Answer Image",
                                       "Responsiblity",
                                       "Target Date",
                                       "NC Status",
                                       "Completion Date",
                                       "Completion Remark",
                                       "Completion Image"
                                     );
                $column = 0;
                foreach($table_columns as $field){
                    $object->getActiveSheet()->setCellValueByColumnAndRow($column, 1, $field);
                    $column++;
                }
        

                $excel_row = 2;
                $highestColumn = $object->getActiveSheet()->getHighestDataColumn(); 

           foreach ($nc_list as $key_a => $value_a) {
            $object->getActiveSheet()->setCellValueByColumnAndRow(0, $excel_row, $value_a->fvf_main_ans_id);
            $object->getActiveSheet()->setCellValueByColumnAndRow(1, $excel_row, $value_a->audit_date);
            $object->getActiveSheet()->setCellValueByColumnAndRow(2, $excel_row, $value_a->fvf_main_form_name);
            $object->getActiveSheet()->setCellValueByColumnAndRow(3, $excel_row, $value_a->site_name);
            $object->getActiveSheet()->setCellValueByColumnAndRow(4, $excel_row, $value_a->plant_name);
            $object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, $value_a->area_name);
            $object->getActiveSheet()->setCellValueByColumnAndRow(6, $excel_row, $value_a->audited_by);
            $object->getActiveSheet()->setCellValueByColumnAndRow(7, $excel_row, $value_a->fvf_section_name);
            $object->getActiveSheet()->setCellValueByColumnAndRow(8, $excel_row, $value_a->fvf_main_field_name);
            $object->getActiveSheet()->setCellValueByColumnAndRow(9, $excel_row, $value_a->answer);
            $object->getActiveSheet()->setCellValueByColumnAndRow(10, $excel_row, $value_a->answer_remark);
            $object->getActiveSheet()->setCellValueByColumnAndRow(11, $excel_row, $value_a->answer_image);
            $object->getActiveSheet()->setCellValueByColumnAndRow(12, $excel_row, $value_a->task_responsibility_name);
            $object->getActiveSheet()->setCellValueByColumnAndRow(13, $excel_row, $value_a->task_target_date);
            $object->getActiveSheet()->setCellValueByColumnAndRow(14, $excel_row, $value_a->task_status_name);
            $object->getActiveSheet()->setCellValueByColumnAndRow(15, $excel_row, $value_a->task_completion_date);
            $object->getActiveSheet()->setCellValueByColumnAndRow(16 , $excel_row, $value_a->task_remark);

            $task_completion_image = IMAGES_UPLOAD_DISPLAY_PATH."form_via_form/task_images/".$value_a->task_completion_image;
            $image = site_url().$task_completion_image;
            $object->getActiveSheet()->setCellValueByColumnAndRow(17 , $excel_row, $image);
            $object->getActiveSheet()->getStyle('A1:'.$highestColumn."1")->getFont()->setBold(true);
            $excel_row++;
        
         }  

         $object_writer = PHPExcel_IOFactory::createWriter($object, 'Excel5');
         ob_start();
         $object_writer->save('php://output');
         $excelOutput = ob_get_contents();
         ob_end_clean();
         $attach = $excelOutput;
         
         $subject = "NC Schedule Report"; 
         $array_arg = array("company_id"=> $company_id,"module_id"=> $module_id);
         $users = $this->User->getUserlistResponsiblity($array_arg);
         
               foreach($users as $user)
               { 
                
                  $message = "<p>Dear ".$user->name." ,</p>";
                  $message .="<p>Please find attachment for nc schedule report.</p>";
                  $userId = $user->user_id; 
                  $user_data = $this->Sitefunction->fetchData("users",array("user_id"=>$userId,"deleted_at"=>"0000-00-00 00:00:00"),"firstname,lastname,email,user_id,company_id")[0] ?? "";

                  
                  $useremailId = $user_data->email;
                  //echo "<pre>"; print_r($attach); die;  

                  //echo "<pre>"; print_r($useremailId); die;  
                
                  $res = $this->EmailModel->sendEmail($useremailId,null,$subject,$message,null,$attach,"excel_report"); 

                  //echo "<pre>"; print_r($res); die;              
               }
                  
            }
         
    }

      public function openurlform($userid, $formid)
      {
          echo $userid;
          echo $formid;
          echo "hii"; die;
      }
}





?>