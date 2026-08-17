<?php 


if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

require APPPATH . '/libraries/REST_Controller.php';
require_once (APPPATH . '/libraries/expressions_calculation/Math.php');

class MaterialControllerApiV2 extends REST_Controller {

    public function __construct(){  
        parent::__construct();
        $this->load->model("MaterialModel");
        $techfiles = array();
    }

    public function getMaterialAvalQty_get(){

        $user_id = $this->input->get("user_id");
        $material_id = $this->input->get("material_id");

        if(!$user_id || !$material_id) {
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

        $material_data = $this->Sitefunction->getIdWiseData("materials_new","material_id",$material_id);
        
        if(!$material_data){
            $status = "error";
            $message = "No record found";
            $techfiles = (object) array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        //Combined material qty
        if($material_data->material_formula):
            $material_formula_new = $material_data->material_formula;
            $pttn='@([()-/+\*])@';
            $formula_split = preg_split( $pttn, preg_replace( '@\s@', '', $material_data->material_formula), -1, PREG_SPLIT_DELIM_CAPTURE );
            foreach($formula_split as $fsplit):
                if(strpos($fsplit, "}") !=false):
                    $material_id_split = preg_replace("@([{}])@","",$fsplit);
                    $material_data_new = $this->Sitefunction->fetchData("materials_new",array("material_id"=>$material_id_split,"deleted_at"=>"0000-00-00 00:00:00"),"material_id,initial_quantity")[0] ?? "";
                    $available_qty_new = $this->MaterialModel->getMaterialAvalQtyApi($material_data_new);
                    $material_formula_new = str_replace($fsplit,$available_qty_new,$material_formula_new);
                endif;
            endforeach;
            $mathCls = new Math();
            $final_qty = 0;
            $final_calculated_qty = $mathCls->evaluate($material_formula_new);
            if(is_nan($final_calculated_qty) != true && is_infinite($final_calculated_qty) !=true):
                $final_qty = $final_calculated_qty;
            endif;
            $material_available_qty = $this->MaterialModel->getMaterialAvalQtyApi($material_data);
            $available_qty = $material_available_qty + $final_qty;
        else:
            $available_qty = $this->MaterialModel->getMaterialAvalQtyApi($material_data);
        endif;

        $available_qty_msg = $available_qty && $available_qty > 0 ? "This material's available quantity is ".strval($available_qty) : "This material is out of stock";
        
        $status = "success";
        $message = "Material Available Qty.";
        $techfiles = (object) array("available_qty"=>$available_qty_msg);
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }
}

?>