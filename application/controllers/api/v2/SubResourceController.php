<?php 


if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

require APPPATH . '/libraries/REST_Controller.php';

class SubResourceController extends REST_Controller {

	public function __construct()
	{  
		parent::__construct();
		$this->load->model('SubResourceModel');
        $techfiles = array();
	}

    public function subResourceList_get()
    {
        $user_id = trim($this->input->get("user_id"));
        $location_id = trim($this->input->get("location_id"));

        if(isset($user_id) && $user_id !='' && $location_id !='')
        {
            $headers = $this->input->request_headers();
            //09062025@uditprajapati code added for  Authorization and authorization
             $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
            if (array_key_exists('Authorization', $headers) && !empty($headers['Authorization'])) 
            {
                $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);

                if($decodedToken != false) 
                {   
                    $subresource_data = $this->SubResourceModel->getSubResourceListDropdown($location_id);
                    
                    if(!empty($subresource_data))
                    {
                        $data = $subresource_data;
                        $status = "success";
                        $message = "Record found Successfully.";
                        $techfiles = $data;
                    }
                    else
                    {
                        $status = EMPTY_STATUS;
                        $message = "Record not found.";
                        $techfiles = array(); 
                    }
                }
                else
                {
                    $status = "invalid";
                    $message = SESSION_EXPIRE_MSG;
                    $techfiles = array();
                }
            }
            else
            {
                $status = "header request failed";
                $message = '';
                $techfiles =  array();
            }
        }
        else
        {
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
        }
        
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }

}

?>