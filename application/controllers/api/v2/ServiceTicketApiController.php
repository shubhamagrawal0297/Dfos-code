<?php

if (! defined('BASEPATH')) exit('No direct script access allowed');

require APPPATH . '/libraries/REST_Controller.php';

class ServiceTicketApiController extends REST_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('ImageUpload');
        $this->load->model('ServiceTicketModel');
        $techfiles = array();
    }

    // // @maulik@20122024 ## raise ticket ajax pagination
    public function serviceTickets_get()
    {
        $user_id = trim($this->input->get("user_id"));
        $start = $this->input->get("start");
        $length = $this->input->get("length");
        $search = trim($this->input->get("search"));

        if (!$user_id) {
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        $headers = $this->input->request_headers();
        $platform_type = $headers['platform_type'];
        if (!array_key_exists('Authorization', $headers) || empty($headers['Authorization'])) {
            $status = "header request failed";
            $message = '';
            $techfiles =  array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'], $user_id);

        if (!$decodedToken) {
            $status = "invalid";
            $message = SESSION_EXPIRE_MSG;
            $techfiles = array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        // $arg = array("user_id" => $user_id, "name" => $decodedToken->firstname . ' ' . $decodedToken->lastname);
        // @maulik@201220204 - ## ajax pagination
        $arg = array("user_id" => $user_id, "name" => $decodedToken->firstname . ' ' . $decodedToken->lastname, "user_role" => $decodedToken->user_role, "company_id" => $decodedToken->company_id, "start" => is_numeric($start) ? (int)$start : 0, "length" => is_numeric($length) ? (int)$length : 10, "search" => $search,"platform_type"=>$platform_type); // @maulik@11122024 ## pass logged in user role
        $tickets = $this->ServiceTicketModel->getServiceTicketsApi($arg);

        if (count($tickets) == 0) {
            $status = "error";
            $message = "No record found";
            $techfiles = array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        $status = "success";
        $message = "Record listed";
        // $techfiles = isset($tickets['ticket_data'])?$tickets['ticket_data']:[]; //@mitesh@30122024 - Fix the responce key, as Maulik has changed the model response so.
        $techfiles = $tickets;

        $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
    }

    public function serviceTickets_get20122024()
    {
        $user_id = trim($this->input->get("user_id"));

        if (!$user_id) {
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        $headers = $this->input->request_headers();
        if (!array_key_exists('Authorization', $headers) || empty($headers['Authorization'])) {
            $status = "header request failed";
            $message = '';
            $techfiles =  array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'], $user_id);

        if (!$decodedToken) {
            $status = "invalid";
            $message = SESSION_EXPIRE_MSG;
            $techfiles = array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        // $arg = array("user_id" => $user_id, "name" => $decodedToken->firstname . ' ' . $decodedToken->lastname);
        $arg = array("user_id" => $user_id, "name" => $decodedToken->firstname . ' ' . $decodedToken->lastname, "user_role" => $decodedToken->user_role,"company_id"=>$decodedToken->company_id); // @maulik@11122024 ## pass logged in user role
        $tickets = $this->ServiceTicketModel->getServiceTicketsApi($arg);

        if (count($tickets) == 0) {
            $status = "error";
            $message = "No record found";
            $techfiles = array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        $status = "success";
        $message = "Record listed";
        $techfiles = $tickets;

        $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
    }


    // @maulik@30102024 - ## raise ticket new changes
    public function serviceTicketStore_post()
    {
        $user_id = $this->input->post("user_id");
        $module_id = $this->input->post("module_id");
        $service_type = $this->input->post("service_type");
        $user_name = $this->input->post("user_name");
        $service_remark = $this->input->post("service_remark");
        $service_subject = $this->input->post("service_subject");
        $contact_number = $this->input->post("contact_number");

        if (!$user_id && !$service_type) {
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        $headers = $this->input->request_headers();
        if (!array_key_exists('Authorization', $headers) || empty($headers['Authorization'])) {
            $status = "header request failed";
            $message = '';
            $techfiles =  array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'], $user_id);

        if (!$decodedToken) {
            $status = "invalid";
            $message = SESSION_EXPIRE_MSG;
            $techfiles = array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        $service_ticket_no = time() . $user_id;

        $service_images = [];
        if (isset($_FILES['service_images']) && is_array($_FILES['service_images']['tmp_name'])) {
            $upload_path = IMAGES_UPLOAD_DISPLAY_PATH . "service_images/";

            foreach ($_FILES["service_images"]['tmp_name'] as $index => $tmp_name) {
                if ($_FILES["service_images"]['error'][$index] == UPLOAD_ERR_OK) {
                    // Call the file_upload function for each file
                    $_FILES['single_image']['name'] = $_FILES['service_images']['name'][$index];
                    $_FILES['single_image']['type'] = $_FILES['service_images']['type'][$index];
                    $_FILES['single_image']['tmp_name'] = $_FILES['service_images']['tmp_name'][$index];
                    $_FILES['single_image']['error'] = $_FILES['service_images']['error'][$index];
                    $_FILES['single_image']['size'] = $_FILES['service_images']['size'][$index];

                    $file_path = $this->ImageUpload->file_upload($upload_path, 'single_image', null);
                    if ($file_path) {
                        $service_images[] = $file_path;
                    }
                }
            }
        }

        // $service_images = [];

        // // Image processing and upload
        // if (isset($_FILES['service_images']) && $_FILES['service_images']) {
        //     $upload_path = IMAGES_UPLOAD_DISPLAY_PATH . "service_images/";

        //     foreach ($_FILES["service_images"]['tmp_name'] as $index => $tmp_name) {
        //         if ($_FILES["service_images"]['error'][$index] == UPLOAD_ERR_OK) {
        //             $file_path = $this->ImageUpload->file_upload_new($upload_path, 'service_images', null, $index);
        //             if ($file_path) {
        //                 $service_images[] = $file_path;
        //             }
        //         }
        //     }
        // } else {
        //     $this->response(array('status'=>"failed",'message'=>"No image found",'Root'=>""), 200);
        // }

        $service_images_text = implode(',', $service_images);
        if (!empty($contact_number)) {
            $decodedToken->mobile_number = $contact_number;
        }

        $ticket_insert = [
            "user_id" => $user_id,
            "module_id" => ($module_id && $module_id != 'other') ? $module_id : null,
            "service_type" => strtolower(trim($service_type)),
            "service_remark" => $service_remark,
            "service_subject" => $service_subject,
            "service_image" => $service_images_text ?? null,
            "user_name" => $user_name ?? null,
            "contact_number" => $contact_number,
            "status" => 1,
            "service_ticket_no" => time() . $user_id,
            "created_at" => CURRENT_DATETIME,
            "updated_at" => CURRENT_DATETIME
        ];

        $inserted_id = $this->Sitefunction->insertData("service_tickets", $ticket_insert);

        if (!$inserted_id) {
            $status = "error";
            $message = "Insert error";
            $techfiles = (object)array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }
        /*@kiran@12-6-2023 Send mail*/
        // @maulik@05032025 ## changes in raise ticket mail content that send to support
        $company = $this->Sitefunction->fetchData('companies',array('company_id' => $decodedToken->company_id, 'deleted_at' => '0000-00-00 00:00:00'),'company_name')[0]??[];
        $module = $this->Sitefunction->fetchData('modules',array('module_id' => $module_id, 'deleted_at' => '0000-00-00 00:00:00'),'module_name')[0]??[];
        
        $subject = 'Service Ticket Raised - Action Required ('.$ticket_insert['service_ticket_no'].')';
        $base_url = site_url() . 'uploads/service_images/';
        $message = "Hi,<br><br>";
        $message .= "Please find the details of the raised ticket below:<br><br>";
        $message .= "<strong>Company:</strong> " . ($company->company_name ?? 'N/A') . "<br><br>";
        $message .= "<strong>Name:</strong> " . $decodedToken->firstname . " " . $decodedToken->lastname . "<br><br>";
        $message .= "<strong>Contact Number:</strong> " . $decodedToken->mobile_number . "<br><br>";
        $message .= "<strong>Email ID:</strong> " . $decodedToken->email . "<br><br>";
        $message .= "<strong>Module:</strong> " . ($module && $module != 'other' ? $module->module_name : 'N/A') . "<br><br>";
        $message .= "<strong>Description:</strong> " . nl2br($service_remark) . "<br><br>";

        // Add image section only if there are attached images
        if (!empty($service_images_text)) {
            $image_names = explode(',', $service_images_text); // Assuming names are comma-separated
        
            $message .= "<strong>Images:</strong><br><br>";
        
            foreach ($image_names as $image_name) {
                $image_url = $base_url . trim($image_name);
                $message .= "<a href='" . $image_url . "' target='_blank' title='View Image' style='display:inline-block; margin-right:10px;'>
                                <img src='" . $image_url . "' alt='Image' style='max-width:100px; margin-bottom:10px;'>
                            </a><br>";
            }
        }

        $message .= "<br>Please take the necessary action.<br><br>";
        $message .= "Thanks & Regards,<br>Df-OS";
        $email = 'support@designx.in';
        $cc = ['ritik.suppal@designx.in', 'srijan.srivastava@designx.in']; //@maulik@15102024 - ##add cc mails
        //add attachment in mail #vipin@21Dec2023
        $arg_mail = (object) array("email"=>$email,"subject"=>$subject,"message"=>$message,"attachment"=>$attachment,"cc"=>$cc);
        $this->EmailModel->sendMailNew($arg_mail);
        // end@maulik

        $status = "success";
        $message = "Service ticket is generated & Ticket No. is this : " . $service_ticket_no;
        $techfiles = (object)array($inserted_id);
        $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
    }

    public function serviceTicketStore_post11032025()
    {
        $user_id = $this->input->post("user_id");
        $module_id = $this->input->post("module_id");
        $service_type = $this->input->post("service_type");
        $user_name = $this->input->post("user_name");
        $service_remark = $this->input->post("service_remark");
        $service_subject = $this->input->post("service_subject");
        $contact_number = $this->input->post("contact_number");

        if (!$user_id && !$service_type) {
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        $headers = $this->input->request_headers();
        if (!array_key_exists('Authorization', $headers) || empty($headers['Authorization'])) {
            $status = "header request failed";
            $message = '';
            $techfiles =  array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'], $user_id);

        if (!$decodedToken) {
            $status = "invalid";
            $message = SESSION_EXPIRE_MSG;
            $techfiles = array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        $service_ticket_no = time() . $user_id;

        $service_images = [];
        if (isset($_FILES['service_images']) && is_array($_FILES['service_images']['tmp_name'])) {
            $upload_path = IMAGES_UPLOAD_DISPLAY_PATH . "service_images/";

            foreach ($_FILES["service_images"]['tmp_name'] as $index => $tmp_name) {
                if ($_FILES["service_images"]['error'][$index] == UPLOAD_ERR_OK) {
                    // Call the file_upload function for each file
                    $_FILES['single_image']['name'] = $_FILES['service_images']['name'][$index];
                    $_FILES['single_image']['type'] = $_FILES['service_images']['type'][$index];
                    $_FILES['single_image']['tmp_name'] = $_FILES['service_images']['tmp_name'][$index];
                    $_FILES['single_image']['error'] = $_FILES['service_images']['error'][$index];
                    $_FILES['single_image']['size'] = $_FILES['service_images']['size'][$index];

                    $file_path = $this->ImageUpload->file_upload($upload_path, 'single_image', null);
                    if ($file_path) {
                        $service_images[] = $file_path;
                    }
                }
            }
        }

        // $service_images = [];

        // // Image processing and upload
        // if (isset($_FILES['service_images']) && $_FILES['service_images']) {
        //     $upload_path = IMAGES_UPLOAD_DISPLAY_PATH . "service_images/";

        //     foreach ($_FILES["service_images"]['tmp_name'] as $index => $tmp_name) {
        //         if ($_FILES["service_images"]['error'][$index] == UPLOAD_ERR_OK) {
        //             $file_path = $this->ImageUpload->file_upload_new($upload_path, 'service_images', null, $index);
        //             if ($file_path) {
        //                 $service_images[] = $file_path;
        //             }
        //         }
        //     }
        // } else {
        //     $this->response(array('status'=>"failed",'message'=>"No image found",'Root'=>""), 200);
        // }

        $service_images_text = implode(',', $service_images);
        if (!empty($contact_number)) {
            $decodedToken->mobile_number = $contact_number;
        }

        $ticket_insert = [
            "user_id" => $user_id,
            "module_id" => ($module_id && $module_id != 'other') ? $module_id : null,
            "service_type" => strtolower(trim($service_type)),
            "service_remark" => $service_remark,
            "service_subject" => $service_subject,
            "service_image" => $service_images_text ?? null,
            "user_name" => $user_name ?? null,
            "contact_number" => $contact_number,
            "status" => 1,
            "service_ticket_no" => time() . $user_id,
            "created_at" => CURRENT_DATETIME,
            "updated_at" => CURRENT_DATETIME
        ];

        $inserted_id = $this->Sitefunction->insertData("service_tickets", $ticket_insert);

        if (!$inserted_id) {
            $status = "error";
            $message = "Insert error";
            $techfiles = (object)array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }
        /*@kiran@12-6-2023 Send mail*/
        // @maulik@13012025 ## uncommented mail functionality when new tidket is raised
        $subject = 'Regarding Raised Service ticket ('.$service_ticket_no.')';
        $message = "Hi,<br> <br>The following information is given below in respect of the ticket raised :<br><br>Name : ".$decodedToken->firstname." ".$decodedToken->lastname."<br>Contact Number : ".$decodedToken->mobile_number."<br>Email Id : ".$decodedToken->email."<br>Description : ".$service_remark."<br><br>Kindly do the needful.<br><br>Thanks & Regards";
        $email = 'support@designx.in';
        $cc = ['ritik.suppal@designx.in', 'srijan.srivastava@designx.in']; //@maulik@15102024 - ##add cc mails
        //add attachment in mail #vipin@21Dec2023
        $arg_mail = (object) array("email"=>$email,"subject"=>$subject,"message"=>$message,"attachment"=>$attachment,"cc"=>$cc);
        $this->EmailModel->sendMailNew($arg_mail);

        $message_user = 'Hello '.$decodedToken->firstname.',<br><br>Thank you for reaching out to us. We are working on your issue (Ticket No-'.$service_ticket_no.') and will get back to you soon. Please let us know if you have any more questions. We will be happy to help. <br><br>Thanks,<br>Team Designx';
        $arg_mail = (object) array("email"=>$decodedToken->email,"subject"=>$subject,"message"=>$message_user);
        $this->EmailModel->sendMailNew($arg_mail);
        /* end*/

        $status = "success";
        $message = "Service ticket is generated & Ticket No. is this : " . $service_ticket_no;
        $techfiles = (object)array($inserted_id);
        $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
    }

    public function serviceTicketStore_post30102024()
    {
        $user_id = $this->input->post("user_id");
        $module_id = $this->input->post("module_id");
        $service_type = $this->input->post("service_type");
        $user_name = $this->input->post("user_name");
        $service_remark = $this->input->post("service_remark");
        $service_subject = $this->input->post("service_subject");
        // add contact number #vipin@18Jan2024
        $contact_number = $this->input->post("contact_number");

        if (!$user_id && !$service_type) {
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        $headers = $this->input->request_headers();
        if (!array_key_exists('Authorization', $headers) || empty($headers['Authorization'])) {
            $status = "header request failed";
            $message = '';
            $techfiles =  array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'], $user_id);

        if (!$decodedToken) {
            $status = "invalid";
            $message = SESSION_EXPIRE_MSG;
            $techfiles = array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        $service_ticket_no = time() . $user_id;
        $service_image = null;
        if ($_FILES['service_image'] && $_FILES['service_image']['tmp_name']) {
            $upload_path = IMAGES_UPLOAD_DISPLAY_PATH . "service_images/";
            $service_image = $this->ImageUpload->file_upload($upload_path, 'service_image');
            $attachment = "uploads/service_images/" . $service_image;
        }
        if (!empty($contact_number)) {
            $decodedToken->mobile_number = $contact_number;
        }
        $ticket_insert = array(
            "user_id" => $user_id,
            "module_id" => ($module_id && $module_id != 'other') ? $module_id : null,
            "service_type" => strtolower(trim($service_type)),
            "service_remark" => $service_remark,
            "service_subject" => $service_subject,
            "service_image" => $service_image ?? null,
            "user_name" => $user_name ?? null,
            "contact_number" => $decodedToken->mobile_number,
            "status" => 1,
            "service_ticket_no" => $service_ticket_no,
            "created_at" => CURRENT_DATETIME,
            "updated_at" => CURRENT_DATETIME
        );

        $inserted_id = $this->Sitefunction->insertData("service_tickets", $ticket_insert);

        if (!$inserted_id) {
            $status = "error";
            $message = "Insert error";
            $techfiles = (object)array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        /*@kiran@12-6-2023 Send mail*/
        // $subject = 'Regarding Raised Service ticket ('.$service_ticket_no.')';
        // $message = "Hi,<br> <br>The following information is given below in respect of the ticket raised :<br><br>Name : ".$decodedToken->firstname." ".$decodedToken->lastname."<br>Contact Number : ".$decodedToken->mobile_number."<br>Email Id : ".$decodedToken->email."<br>Description : ".$service_remark."<br><br>Kindly do the needful.<br><br>Thanks & Regards";
        // $email = 'support@designx.in';
        // $cc = ['ritik.suppal@designx.in', 'srijan.srivastava@designx.in']; //@maulik@15102024 - ##add cc mails
        // //add attachment in mail #vipin@21Dec2023
        // $arg_mail = (object) array("email"=>$email,"subject"=>$subject,"message"=>$message,"attachment"=>$attachment,"cc"=>$cc);
        // $this->EmailModel->sendMailNew($arg_mail);

        // $message_user = 'Hello '.$decodedToken->firstname.',<br><br>Thank you for reaching out to us. We are working on your issue (Ticket No-'.$service_ticket_no.') and will get back to you soon. Please let us know if you have any more questions. We will be happy to help. <br><br>Thanks,<br>Team Designx';
        // $arg_mail = (object) array("email"=>$decodedToken->email,"subject"=>$subject,"message"=>$message_user);
        // $this->EmailModel->sendMailNew($arg_mail);
        /* end*/

        $status = "success";
        $message = "Service ticket is generated & Ticket No. is this : " . $service_ticket_no;
        $techfiles = (object)array($inserted_id);
        $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
    }
}
