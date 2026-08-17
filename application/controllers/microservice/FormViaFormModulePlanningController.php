<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
} 
class FormViaFormModulePlanningController extends CI_Controller {

    public function __construct()
    {   
        /*error_reporting(E_ALL);
        ini_set('display_errors', '1'); */
        parent::__construct();
        $this->load->model('MqttSiteFunction');
    }




   public function transposeDetailsForMouldDataPlanning(){
           
          $audit_id = $this->input->get('a_id');
          //$audit_id = 50551;
          


          $arr = array("fvf_main_audit_id" => $audit_id);
          //fetch audit details and resourec id
          $auditDetails = $this->MqttSiteFunction->getAuditFormViaFormDetails($arr); 
          if($auditDetails){

              $fvf_main_audit_id = $auditDetails[0]->fvf_main_audit_id;
              $fvf_main_form_id = $auditDetails[0]->fvf_main_form_id;
              $resource_id = $auditDetails[0]->resource_id; 

              $auditedFieldDetails = $this->MqttSiteFunction->getAuditedFieldDetails($arr);
            
              if($auditedFieldDetails && count($auditedFieldDetails) > 0) {
                   
                   $createArr = [];
                   $getFirstAuditedFiledId = (int)$auditedFieldDetails[0]->fvf_main_field_id;
                   
                   for($x = 0; $x <= 7; $x++){
                     
                     $fvf_main_field_id = $getFirstAuditedFiledId + $x;
                     $getEachAnswerFiledDetailForAnAudit = $this->MqttSiteFunction->getEachAnswerFiledDetailForAnAudit($fvf_main_field_id);
                     $createArr[] = $getEachAnswerFiledDetailForAnAudit[0]->answer;
                   }

                   $insertArr = array(
        
                                        "location_id" => $resource_id,
                                        "mould_name"  => $createArr[0],
                                        "sap_code"    => $createArr[1],
                                        "no_of_cavities"  => $createArr[2],
                                        "active_cavities" => $createArr[3],
                                        "cavity_weight" => $createArr[4],
                                        "energy_multipler" => $createArr[5],
                                        "ideal_cycle_time" => $createArr[6],
                                        "ict_frequency" => $createArr[7],
                                        "created_at"=>CURRENT_DATETIME,
                                        "updated_at"=>CURRENT_DATETIME
                                      );

                  $getRowInsertedId = $this->MqttSiteFunction->insertData('tbl_mould_planning', $insertArr);
                  //echo "Inserted id : ";  echo $getRowInsertedId;
                  
                  $auditUpdate = array("mqtt_mould_status"=> 1);
                  if(!$getRowInsertedId){
                        echo "something went wrong.";
                  }
                  else{
                     $res = $this->MqttSiteFunction->updateData('form_via_form_main_audits', 'fvf_main_audit_id', $audit_id, $auditUpdate); 
                     if($res == true){
                         echo "status updated successfully";
                     }
                     else{
                        echo "something went wrong. status not updated";
                     }
                  }
              }

          }else{
            echo "No Data";
          }

}




} ?>