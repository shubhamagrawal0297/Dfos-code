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
        $this->load->model('v3/BotModel');
        $techfiles = array();
        // shor all error and warning for this controller
        // error_reporting(0);
        // ini_set('display_errors', 1);
    }

    // // @maulik@20122024 ## raise ticket ajax pagination
    public function serviceTickets_get()
    {
        $user_id = trim($this->input->get("user_id"));
        $offset = $this->input->get("offset");
        $start = $this->input->get("start");
        $length = $this->input->get("length");
        $search = trim($this->input->get("search"));

        // @Nilesh@210325##date-range filter parameter added
        $fromdate = $this->input->get("fromdate");
        $todate = $this->input->get("todate");
        $filter_status = trim($this->input->get("filter_status"));

        if (!$user_id) {
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        $headers = $this->input->request_headers();
        //$platform_type = $headers['platform_type'];
        $platform_type = getHeaderDataByName("platform_type");//@kiran@29012026#headernamechangephpfpm
        if ($platform_type === null || $platform_type === '') {
            $platform_type = $this->input->get("platform_type");
        }
         //09062025@uditprajapati code added for  Authorization and authorization
             $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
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
        // @Nilesh@210325##date-range filter parameter added
        $arg = array("user_id" => $user_id, "name" => $decodedToken->firstname . ' ' . $decodedToken->lastname, "user_role" => $decodedToken->user_role, "company_id" => $decodedToken->company_id, "offset" => is_numeric($offset) ? (int)$offset : 0, "start" => is_numeric($start) ? (int)$start : null, "length" => is_numeric($length) ? (int)$length : 20, "search" => $search,"platform_type"=>$platform_type,"fromdate"=>$fromdate,"todate"=>$todate,"filter_status"=>$filter_status); // @maulik@11122024 ## pass logged in user role
        $tickets = $this->ServiceTicketModel->getServiceTicketsApi($arg);

        // $tickets_data = isset($tickets['ticket_data']) ? $tickets['ticket_data'] : [];

        // echo '<pre>';print_r($tickets['recordsTotal']);exit;

        if (count($tickets) == 0) {
            $status = "error";
            $message = "No record found";
            $techfiles = array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        $is_more_data = count($tickets) === $arg['length'];
        $offset = $is_more_data ? count($tickets) + (int) $offset : $offset;

        $status = "success";
        $message = "Record listed";
        // $techfiles = isset($tickets['ticket_data'])?$tickets['ticket_data']:[]; //@mitesh@30122024 - Fix the responce key, as Maulik has changed the model response so.
        $techfiles = $tickets; //@maulik@06012025 - Need to also get counts for pagination.

        $this->response(array('status' => $status, 'message' => $message,'is_more_data' => $is_more_data,'offset' => $offset, 'Root' => $techfiles), 200);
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
         //09062025@uditprajapati code added for  Authorization and authorization
             $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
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
        
        $user_name = $this->input->post("user_name");
        $service_remark = $this->input->post("service_remark");
        $service_subject = $this->input->post("service_subject");
        $contact_number = $this->input->post("contact_number");
        $insert_type = $this->input->post("insert_type");
        if(isset($insert_type) && $insert_type == 'web'){
            $service_type = $this->input->post("service_type");
        }else{
            $onbehalf = $this->input->post('onbehalf');
            if(isset($onbehalf) && $onbehalf == 'other'){
                $service_type = 'other';
            }else{
                $service_type = 'self';
            }
        }
        

        // @Nilesh@15042026##new fields added
        $requester_id = $this->input->post("requester_id");
        // $service_severity = $this->input->post("service_severity");
        $category_id = $this->input->post("category_id");
        // @end@nilesh

        if (!$user_id && !$service_type) {
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        $headers = $this->input->request_headers();
        //09062025@uditprajapati code added for  Authorization and authorization
        $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
        if (!array_key_exists('Authorization', $headers) || empty($headers['Authorization'])) {
            $status = "header request failed";
            $message = '';
            $techfiles =  array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        // @Nilesh@15042026##if requester logged in then requester user logging 
        $user_logging_id = $requester_id ?? $user_id;

        $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'], $user_logging_id);

        if (!$decodedToken) {
            $status = "invalid";
            $message = SESSION_EXPIRE_MSG;
            $techfiles = array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        // $service_ticket_no = time() . $user_id; //@Nilesh@03112025#fixed service ticket no
        $service_ticket_no = substr(time() . str_pad($user_id, 4, '0', STR_PAD_LEFT), 0, 14);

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

        $service_images_text = implode(',', $service_images);
        if (empty($contact_number)) {
            // $decodedToken->mobile_number = $contact_number;
            $contact_number = $decodedToken->mobile_number ?? "";
        }

        $category_data = $this->SitefunctionIot->get_data_by_id("service_ticket_severity_category", "category_id", $category_id, "severity_id,category_name")[0] ?? null;

        $severity_id = $category_data ? $category_data->severity_id : null;
        $service_category = $category_data ? $category_data->category_name : null;

        $severity_name = $this->SitefunctionIot->get_data_by_id("service_ticket_severity","severity_id",$severity_id,"severity_name")[0]->severity_name ?? null;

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
            "service_ticket_no" => $service_ticket_no,
            "requester_id" => $requester_id ?? 0,
            "service_severity" => $severity_name ?? null,
            "service_category" => $service_category ?? null,
            "created_at" => CURRENT_DATETIME,
            "updated_at" => CURRENT_DATETIME
        ];


        $inserted_id = $this->Sitefunction->insertData("service_tickets", $ticket_insert);

        $botdataarg = array(
            "id" => 0,
            "ticket_id" => $inserted_id,
            "service_ticket_no" => $service_ticket_no,
            "created_at" => CURRENT_DATETIME,
            "ticket_status" => "Pending",
            "url" => site_url()
        );
        $this->BotModel->raisedTicketBot($botdataarg);

        if (!$inserted_id) {
            $status = "error";
            $message = "Insert error";
            $techfiles = (object)array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        // $reopen_data = [
        //     'tickets_id' => $inserted_id,
        //     'reopen_description' => $service_remark,
        //     'reopen_images' => $service_images_text,
        //     'ticket_status' => 1, // 1 as reopen, 2 as closed
        //     'created_at' => CURRENT_DATETIME,
        //     'updated_at' => CURRENT_DATETIME,
        // ];

        // $this->SitefunctionIot->insertData("service_ticket_history", $reopen_data);

        
        /*@kiran@12-6-2023 Send mail*/
        // @maulik@13012025 ## uncommented mail functionality when new tidket is raised
        // @maulik@05032025 ## changes in raise ticket mail content that send to support
        $company = $this->Sitefunction->fetchData('companies',array('company_id' => $decodedToken->company_id, 'deleted_at' => '0000-00-00 00:00:00'),'company_name')[0]??[];
        $module = $this->Sitefunction->fetchData('modules',array('module_id' => $module_id, 'deleted_at' => '0000-00-00 00:00:00'),'module_name,show_expiry_alert_on_click,expiring_soon')[0]??[];

        $users_data = $this->Sitefunction->fetchData('users',array('user_id' => $user_id, 'deleted_at' => '0000-00-00 00:00:00'),'firstname,lastname,email,mobile_number')[0]??[];

        // @Nilesh@25032026##Raised ticket mail content changes

        $base_url = site_url() . 'uploads/service_images/';
        $subject = "Service Ticket Logged | " .$ticket_insert['service_ticket_no']. " | Action Initiated";

        // --- Styling and Header ---
        $message = "<div style='background-color: #f4f7f6; padding: 30px; font-family: Arial, sans-serif; line-height: 1.6; color: #333;'>
            <div style='max-width: 600px; margin: 0 auto; background-color: #ffffff; border-radius: 8px; overflow: hidden; border: 1px solid #e0e0e0; box-shadow: 0 4px 6px rgba(0,0,0,0.05);'>
        
            <div style='background-color: #1a73e8; padding: 20px; text-align: center;'>
                <h2 style='color: #ffffff; margin: 0; font-size: 20px;'>Ticket Confirmation</h2>
            </div>
            <div style='padding: 30px;'>
                <div style='text-align: center; margin-bottom: 20px;'>
                    <img src='" . site_url('assets/image_used/logo_name.png') . "' alt='Logo' style='max-height: 50px; width: auto;'>
                </div>
                <p style='font-size: 16px;'>Dear <strong>" . $users_data->firstname . " " . $users_data->lastname . "</strong>,</p>
                <p>Thank you for reaching out to us.</p>

                <p>This is to inform you that a service ticket has been successfully logged in the Df-OS system.</p>

                <p>Our team has initiated the review, and a Customer Success Representative will be assigned shortly to take up the issue. Please find the ticket details below for your reference:</p>
                
                <hr style='border: 0; border-top: 1px solid #eee; margin: 25px 0;'>

                <table style='width: 100%; border-collapse: collapse; border: 1px solid #DEDEDE;'>
                    <tr style='border: 1px solid #DEDEDE;'>
                        <td style='padding: 16px; color: #000;background-color: #F0F0F0;width: 140px;'>Ticket ID:</td>
                        <td style='padding: 16px; font-weight: bold; color: #1a73e8;'>" . $ticket_insert['service_ticket_no'] . "</td>
                    </tr>
                    <tr style='border: 1px solid #DEDEDE;'>
                        <td style='padding: 16px; color: #000;background-color: #F0F0F0;'>Company:</td>
                        <td style='padding: 16px;'>" . ($company->company_name ?? 'N/A') . "</td>
                    </tr>
                    <tr style='border: 1px solid #DEDEDE;'>
                        <td style='padding: 16px; color: #000;background-color: #F0F0F0;'>Raised By:</td>
                        <td style='padding: 16px;'>" . ($users_data->firstname . " " . $users_data->lastname) . "</td>
                    </tr>
                    <tr style='border: 1px solid #DEDEDE;'>
                        <td style='padding: 16px; color: #000;background-color: #F0F0F0;'>Contact Number:</td>
                        <td style='padding: 16px;'>" . $ticket_insert['contact_number'] . "</td>
                    </tr>
                    <tr style='border: 1px solid #DEDEDE;'>
                        <td style='padding: 16px; color: #000;background-color: #F0F0F0;'>Email ID:</td>
                        <td style='padding: 16px;'>" . ($users_data->email) . "</td>
                    </tr>
                    <tr style='border: 1px solid #DEDEDE;'>
                        <td style='padding: 16px; color: #000;background-color: #F0F0F0;'>Module:</td>
                        <td style='padding: 16px;'><span style='background: #e8f0fe; color: #1a73e8; padding: 2px 8px; border-radius: 4px; font-size: 12px;'>" . ($module && $module != 'other' ? $module->module_name : 'N/A') . "</span></td>
                    </tr>
                    <tr style='border: 1px solid #DEDEDE;'>
                        <td style='padding: 16px; color: #000;background-color: #F0F0F0;'>Severity:</td>
                        <td style='padding: 16px;'>" . $ticket_insert['service_severity'] . "</td>
                    </tr>
                    <tr style='border: 1px solid #DEDEDE;'>
                        <td style='padding: 16px; color: #000;background-color: #F0F0F0;'>Category:</td>
                        <td style='padding: 16px;'>" . $ticket_insert['service_category'] . "</td>
                    </tr>
                    <tr style='border: 1px solid #DEDEDE;'>
                        <td style='padding: 16px; color: #000;background-color: #F0F0F0; vertical-align: top;'>Issue Description:</td>
                        <td style='padding: 16px;'>" . nl2br($service_remark) . "</td>
                    </tr>
                </table>
                <div style='margin-top: 25px; background-color: #F0F0F0; border-left: 4px solid #856404; padding: 15px; border-radius: 4px;'>
                    <p style='margin-top: 0; font-weight: bold; color: #856404;'>Resolution Timeline:</p>
                    <p style='font-size: 14px; margin-bottom: 10px;'>The resolution timeline for your ticket will depend on the severity of the issue, as defined below:</p>
                    <ul style='font-size: 14px; margin: 0; padding-left: 20px; color: #333;'>
                        <li><strong>Critical:</strong> 4 working hours</li>
                        <li><strong>High:</strong> 16 working hours</li>
                        <li><strong>Medium:</strong> 24 working hours</li>
                        <li><strong>Low:</strong> 32 working hours</li>
                    </ul>
                    <p style='font-size: 13px; margin-top: 15px; font-style: italic; color: #666;'>
                        <strong>Working hours:</strong> Monday to Saturday, 9:30 AM to 5:30 PM.
                    </p>
                </div>

                <p style='margin-top: 20px; font-size: 15px;'>We appreciate your patience and assure you of our best support at all times.</p>
                <hr style='border: 0; border-top: 1px solid #eee; margin: 25px 0;'>";

                $attachment = "";
                // --- Attachments Section ---
                if (!empty($service_images_text)) {
                    $upload_path = FCPATH . 'uploads/service_images/';
                    $image_names = explode(',', $service_images_text);
                    $message .= "<p style='font-weight: bold; margin-bottom: 10px; font-size: 14px; color: #555;'>Attachments:</p>";
                    $message .= "<div style='display: flex; flex-wrap: wrap;'>";
                    
                    foreach ($image_names as $image_name) {
                        $image_url = $base_url . trim($image_name);
                        $message .= "
                        <a href='" . $image_url . "' target='_blank' style='margin-right: 10px; text-decoration: none;'>
                            <img src='" . $image_url . "' style='width: 80px; height: 80px; object-fit: cover; border-radius: 4px; border: 1px solid #ddd;' alt='Attachment'>
                        </a>";
                        $full_path = $upload_path . trim($image_name);
                        if (file_exists($full_path)) {
                            $attachment = $full_path;
                        }
                    }
                    $message .= "</div><br>";
                }
            // --- Footer ---
        $message .= "<p style='font-size: 14px;'>For any additional information or clarification, please feel free to reply to this email.</p>
                    <div style='margin-top: 30px; padding-top: 20px; border-top: 1px solid #eee;'>
                        <p style='margin: 0; font-size: 14px;'>Regards,</p>
                        <p style='margin: 0; font-weight: bold; color: #1a73e8;'>Team Customer Success</p>
                    </div>
                </div>
            </div>
        </div>";

        // $message .= "For any additional information or clarification, please feel free to reply to this email.<br><br>";

        // $message .= "Regards<br><br>";
        // $message .= "<strong>Team Customer Success</strong> <br><br>";

        // $message = "Dear " . $decodedToken->firstname . " " . $decodedToken->lastname . "<br><br>";
        // $message .= "Thank you for reaching out to us.<br><br>";
        // $message .= "This is to inform you that a service ticket has been successfully logged in the Df-OS system.<br><br>";

        // $message .= "Our team has initiated the review, and a Customer Success Representative will be assigned shortly to take up the issue. Please find the ticket details below for your reference: <br><br>";
        // $message .= "<strong>Ticket ID:</strong> ".$ticket_insert['service_ticket_no']."<br><br>";
        // $message .= "<strong>Company:</strong> " . ($company->company_name ?? 'N/A') . "<br><br>";
        // $message .= "<strong>Raised By:</strong> " . $decodedToken->firstname . " " . $decodedToken->lastname . "<br><br>";
        // $message .= "<strong>Contact Number:</strong> " . $decodedToken->mobile_number . "<br><br>";
        // $message .= "<strong>Email ID:</strong> " . $decodedToken->email . "<br><br>";
        // $message .= "<strong>Module:</strong> " . ($module && $module != 'other' ? $module->module_name : 'N/A') . "<br><br>";
        // $message .= "<strong>Issue Description:</strong> " . nl2br($service_remark) . "<br><br>";
      
        // $attachment = "";
        // if (!empty($service_images_text)) {
        //     $image_names = explode(',', $service_images_text); 
        //     $upload_path = FCPATH . 'uploads/service_images/';
        //     $message .= "<strong>Attachments:</strong><br><br>";
            
        //     foreach ($image_names as $image_name) {
        //         $image_url = $base_url . trim($image_name);
        //         $message .= "<a href='" . $image_url . "' target='_blank' title='View Image' style='display:inline-block; margin-right:10px;'><img src='" . $image_url . "' alt='Image' style='max-width:100px; margin-bottom:10px;'></a><br>";

        //         $full_path = $upload_path . trim($image_name);
        //         if (file_exists($full_path)) {
        //             $attachment = $full_path;
        //         }
        //     }
        // }

        // $message .= "For any additional information or clarification, please feel free to reply to this email.<br><br>";

        // $message .= "Regards<br><br>";
        // $message .= "<strong>Team Customer Success</strong> <br><br>";

        $email = $users_data->email;
        // $cc = 'support@dfos.ai';
        $cc = ['support@dfos.ai'];
        // 'shivam.rastogi@dfos.ai', 'srijan.srivastava@dfos.ai', //@Nilesh@25062026
        $arg_mail = (object) array("email"=>$email,"subject"=>$subject,"message"=>$message,"attachment"=>$attachment,"cc"=>$cc);
        $this->EmailModel->sendMailNew($arg_mail);


        // end
        
        // $subject = 'Service Ticket Raised - Action Required ('.$ticket_insert['service_ticket_no'].')';
        // $base_url = site_url() . 'uploads/service_images/';
        // $message = "Hi,<br><br>";
        // $message .= "Please find the details of the raised ticket below:<br><br>";
        // $message .= "<strong>Company:</strong> " . ($company->company_name ?? 'N/A') . "<br><br>";
        // $message .= "<strong>Name:</strong> " . $decodedToken->firstname . " " . $decodedToken->lastname . "<br><br>";
        // $message .= "<strong>Contact Number:</strong> " . $decodedToken->mobile_number . "<br><br>";
        // $message .= "<strong>Email ID:</strong> " . $decodedToken->email . "<br><br>";
        // $message .= "<strong>Module:</strong> " . ($module && $module != 'other' ? $module->module_name : 'N/A') . "<br><br>";
        // $message .= "<strong>Description:</strong> " . nl2br($service_remark) . "<br><br>";

        // // Add image section only if there are attached images
        // if (!empty($service_images_text)) {
        //     $image_names = explode(',', $service_images_text); // Assuming names are comma-separated
        
        //     $message .= "<strong>Images:</strong><br><br>";
        
        //     foreach ($image_names as $image_name) {
        //         $image_url = $base_url . trim($image_name);
        //         $message .= "<a href='" . $image_url . "' target='_blank' title='View Image' style='display:inline-block; margin-right:10px;'>
        //                         <img src='" . $image_url . "' alt='Image' style='max-width:100px; margin-bottom:10px;'>
        //                     </a><br>";
        //     }
        // }

        // $message .= "<br>Please take the necessary action.<br><br>";
        // $message .= "Thanks & Regards,<br>Df-OS";
        // $email = 'support@dfos.ai';
        // $cc = ['shivam.rastogi@dfos.ai', 'srijan.srivastava@dfos.ai']; //@Nilesh@03112025# email udpated to dfos.ai domain
        // // $cc = ['ritik.suppal@designx.in', 'srijan.srivastava@designx.in']; //@maulik@15102024 - ##add cc mails
        // //add attachment in mail #vipin@21Dec2023
        // $arg_mail = (object) array("email"=>$email,"subject"=>$subject,"message"=>$message,"attachment"=>$attachment,"cc"=>$cc);
        // $this->EmailModel->sendMailNew($arg_mail);
        // // end@maulik
        
        // //@kiran@27112025#showExpireOnModuleclick
        // if($module && $module->expiring_soon == 1){
        //     $subject = "License Expired - Contact Admin (".$service_ticket_no.")";
        //     $message_user = 'Hello '.$decodedToken->firstname.',<br><br>Thank you for reaching out to us. This is to inform you that your license has expired. Support can be continued only after the renewal is completed. Please contact your administrator to renew the license at the earliest<br><br>Thanks,<br>Team DFOS';
        // }else{
        //     $message_user = 'Hello '.$decodedToken->firstname.',<br><br>Thank you for reaching out to us. We are working on your issue (Ticket No-'.$service_ticket_no.') and will get back to you soon. Please let us know if you have any more questions. We will be happy to help. <br><br>Thanks,<br>Team DFOS';
        // }
        //end@kiran

        // $arg_mail = (object) array("email"=>$decodedToken->email,"subject"=>$subject,"message"=>$message_user);
        // $this->EmailModel->sendMailNew($arg_mail);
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
         //09062025@uditprajapati code added for  Authorization and authorization
             $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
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
    // @Nilesh@02042026##return service ticket data 
    public function serviceTicketsData_get()
    {
        $user_id = trim($this->input->get("user_id"));
        $ticket_no = trim($this->input->get('ticket_no'));
        $static_token = $this->Sitefunction->getSecretApiKey();

        if (!$ticket_no) {
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        $headers = $this->input->request_headers();
        $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
        if (!array_key_exists('Authorization', $headers) || empty($headers['Authorization'])) {
            $status = "header request failed";
            $message = '';
            $techfiles =  array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        $received_token = $headers['Authorization'] ?? "";
        if ($received_token !== $static_token) {
            $status = "invalid";
            $message = SESSION_EXPIRE_MSG;
            $techfiles = array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }
        $arg_array = array("ticket_no" => $ticket_no);
        $tickets = $this->ServiceTicketModel->getServiceTicketsApiData($arg_array);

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
    // end@Nilesh

    // @Nilesh@07052026##get service ticket users list api
    public function serviceTicketUsers_get()
    {
        $user_id = trim($this->input->get("user_id"));
        if (!$user_id) {
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        $headers = $this->input->request_headers();
        $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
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

        $user_list = $this->SitefunctionIot->get_data_by_id("users","company_id",$decodedToken->company_id,"user_id,CONCAT(firstname,' ',lastname) AS username,user_role",array('deleted_at'=>'0000-00-00 00:00:00','user_status'=> 0 , 'user_role NOT IN (1,2)' => NULL));

        if (count($user_list) == 0) {
            $status = "error";
            $message = "No record found";
            $techfiles = array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        $status = "success";
        $message = "Record listed";
        $techfiles = $user_list;

        $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
    }
    // @Nilesh@07052026##get service severity list api
    public function serviceSeverity_get()
    {
        $user_id = trim($this->input->get("user_id"));
        if (!$user_id) {
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        $headers = $this->input->request_headers();
        $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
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

        $severity_list = $this->SitefunctionIot->get_data_by_id("service_ticket_severity","deleted_at","0000-00-00 00:00:00","severity_id,severity_name");

        if (count($severity_list) == 0) {
            $status = "error";
            $message = "No record found";
            $techfiles = array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        $status = "success";
        $message = "Record listed";
        $techfiles = $severity_list;

        $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
    }

    // @Nilesh@07052026##get service category list api
    public function serviceSeverityCategory_get()
    {
        $user_id = trim($this->input->get("user_id"));
        $severity_id = trim($this->input->get("severity_id"));
        if (!$user_id) {
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        $headers = $this->input->request_headers();
        $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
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

        // $severity_category_list = $this->SitefunctionIot->get_data_by_id("service_ticket_severity_category","deleted_at","0000-00-00 00:00:00","category_id,category_name",array(),"category_name","ASC");
        // $severity_category_list = $this->db->query("SELECT sc.category_id,sc.category_name,sv.severity_id,sv.severity_name FROM service_ticket_severity_category AS sc JOIN service_ticket_severity AS sv ON sv.severity_id = sc.severity_id WHERE sc.deleted_at = '0000-00-00 00:00:00' AND sv.deleted_at = '0000-00-00 00:00:00' ORDER BY sc.category_name")->result() ?? [];

        $severity_category_list = $this->ServiceTicketModel->getSeverityCategoryList();

        if (count($severity_category_list) == 0) {
            $status = "error";
            $message = "No record found";
            $techfiles = array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        $status = "success";
        $message = "Record listed";
        $techfiles = $severity_category_list;

        $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
    }
    // @end@Nilesh

    // @Nilesh@12052026##service ticket acknowledgement api
    public function serviceTicketAcknowledgement_post()
    {
        $user_id = trim($this->input->post("user_id"));
        $ticket_id = trim($this->input->post("ticket_id"));
        if (!$user_id || !$ticket_id) {
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        $headers = $this->input->request_headers();
        $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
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

        // Fetch service ticket details based on user_id and ticket_id if necessary
        $ticket_details = $this->SitefunctionIot->get_data_by_id("service_tickets","id",$ticket_id)[0] ?? [];
        if (empty($ticket_details)) {
            $status = "error";
            $message = "Ticket not found!";
            $techfiles = array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        // Update the ticket status to acknowledged (assuming status code 3 is for acknowledged)
        $update_data = array(
            "status" => 3,
            "updated_at" => CURRENT_DATETIME
        );
        $this->Sitefunction->updateData("service_tickets","id",$ticket_id,$update_data);

        $botdataarg = array(
            "ticket_id" => $ticket_id,
            "service_ticket_no" => $ticket_details->service_ticket_no,
            "created_at" => CURRENT_DATETIME,
            "ticket_status" => "Acknowledged",
            "url" => site_url()
        );
        $this->BotModel->raisedTicketBot($botdataarg);

        $status = "success";
        $message = "Ticket acknowledged successfully.";
        $techfiles = array();
        $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
    }
    // @end@Nilesh
    // @Nilesh@12052026##service ticket closure api
    public function serviceTicketClosure_post(){
        $user_id = trim($this->input->post("user_id"));
        $ticket_id = trim($this->input->post("ticket_id"));
        $issue_related_to = trim($this->input->post("issue_related_to"));
        $closure_remark = trim($this->input->post("closure_remark"));

        if (!$user_id || !$ticket_id) {
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        $headers = $this->input->request_headers();
        $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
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

        // Fetch service ticket details based on user_id and ticket_id if necessary
        $ticket_details = $this->SitefunctionIot->get_data_by_id("service_tickets","id",$ticket_id)[0] ?? [];
        if (empty($ticket_details)) {
            $status = "error";
            $message = "Ticket not found!";
            $techfiles = array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        $closure_attachment = null;
        if (isset($_FILES['closure_attachment']) && $_FILES['closure_attachment']['tmp_name']) {
            $upload_path = IMAGES_UPLOAD_DISPLAY_PATH . "closure_attachment/";
            $closure_attachment = $this->ImageUpload->file_upload($upload_path, 'closure_attachment');
        }

        // Update the ticket status to closed (assuming status code 2 is for closed)
        $update_data = array(
            "issue_related_to" => $issue_related_to ?? '',
            "closed_remark" => $closure_remark ?? '',
            "closed_by" => $user_id,
            "status" => 2,
            "issue_attachment" => $closure_attachment ?? null,
            "closed_at" => CURRENT_DATETIME,
            "updated_at" => CURRENT_DATETIME
        );
        
        $this->Sitefunction->updateData("service_tickets","id",$ticket_id,$update_data);

        $botdataarg = array(
            "ticket_id" => $ticket_id,
            "service_ticket_no" => $ticket_details->service_ticket_no,
            "created_at" => CURRENT_DATETIME,
            "ticket_status" => "Closed",
            "url" => site_url()
        );
        $this->BotModel->raisedTicketBot($botdataarg);
        $service_ticket_history_id = $this->SitefunctionIot->get_data_by_id("service_ticket_history","tickets_id",$ticket_id,"id",array("ticket_status"=>1),"id","DESC","","row")->id ?? 0;

        if($service_ticket_history_id){
            $update_history_data = array(
                "issue_related_to" => $issue_related_to ?? '',
                "close_description" => $closure_remark ?? '',
                "close_images" => $closure_attachment ?? null,
                "ticket_status" => 2, // 1 as reopen, 2 as closed
                "updated_at" => CURRENT_DATETIME
            );
            $this->SitefunctionIot->updateData("service_ticket_history","id",$service_ticket_history_id,$update_history_data);
        }

        // Optionally, you can also log the closure action or send a notification email here
        $status = "success";
        $message = "Ticket closed successfully.";
        $techfiles = array();
        $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
    }

    // @Nilesh@12052026##service ticket share feedback api
    public function serviceTicketFeedback_post(){
        $user_id = trim($this->input->post("user_id"));
        $ticket_id = trim($this->input->post("ticket_id"));
        $feedback_rating = trim($this->input->post("feedback_rating"));
        $feedback_comment = trim($this->input->post("feedback_comment"));

        if (!$user_id || !$ticket_id || !$feedback_rating) {
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        $headers = $this->input->request_headers();
        $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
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

        // Fetch service ticket details based on user_id and ticket_id if necessary
       $get_ticket_details = $this->SitefunctionIot->get_data_by_id("service_tickets","id",$ticket_id)[0] ?? [];

        if (empty($get_ticket_details)) {
            $status = "error";
            $message = "Ticket not found!";
            $techfiles = array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        // Update the ticket with feedback details
        $update_data = array(
            'rating'    => $feedback_rating ?? 0,
            'feedback_description'  => $feedback_comment ?? "",
            'feedback_date'=> CURRENT_DATETIME,
            "updated_at" => CURRENT_DATETIME
        );
        $this->Sitefunction->updateData("service_tickets","id",$ticket_id,$update_data);

        $botdataarg = array(
            "ticket_id" => $ticket_id,
            "service_ticket_no" => $get_ticket_details->service_ticket_no,
            "created_at" => CURRENT_DATETIME,
            "ticket_status" => "feedback_given",
            "url" => site_url()
        );
        $this->BotModel->raisedTicketBot($botdataarg);

        $status = "success";
        $message = "Feedback submitted successfully.";
        $techfiles = array();
        $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
    }
    // @end@Nilesh

    // @Nilesh@12052026##service ticket reopen api
    public function serviceTicketReopen_post(){
        $user_id = trim($this->input->post("user_id"));
        $ticket_id = trim($this->input->post("ticket_id"));
        $reopen_remark = trim($this->input->post("reopen_remark"));

        if (!$user_id || !$ticket_id || !$reopen_remark) {
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        $headers = $this->input->request_headers();
        $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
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

        // Fetch service ticket details based on user_id and ticket_id if necessary
        // $ticket_details = $this->Sitefunction->fetchData("service_tickets",array("id"=>$ticket_id))[0] ?? [];
        $ticket_details = $this->SitefunctionIot->get_data_by_id("service_tickets","id",$ticket_id)[0] ?? [];
        if (empty($ticket_details)) {
            $status = "error";
            $message = "Ticket not found!";
            $techfiles = array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

       //  Process Images
        $service_images = [];
        if (isset($_FILES['reopen_images']) && is_array($_FILES['reopen_images']['tmp_name'])) {
            $upload_path = IMAGES_UPLOAD_DISPLAY_PATH . "service_images/";

            foreach ($_FILES["reopen_images"]['tmp_name'] as $index => $tmp_name) {
                if ($_FILES["reopen_images"]['error'][$index] == UPLOAD_ERR_OK) {
                    
                    // Re-indexing for your helper function
                    $_FILES['single_image']['name']     = $_FILES['reopen_images']['name'][$index];
                    $_FILES['single_image']['type']     = $_FILES['reopen_images']['type'][$index];
                    $_FILES['single_image']['tmp_name'] = $_FILES['reopen_images']['tmp_name'][$index];
                    $_FILES['single_image']['error']    = $_FILES['reopen_images']['error'][$index];
                    $_FILES['single_image']['size']     = $_FILES['reopen_images']['size'][$index];

                    // Uploading via your ImageUpload library
                    $file_path = $this->ImageUpload->file_upload($upload_path, 'single_image', null);
                    if ($file_path) {
                        $service_images[] = $file_path;
                    }
                }
            }
        }

        // Convert image array to a comma-separated string for database storage
        $service_images_text = implode(',', $service_images);

        // 3. Prepare Update Data
        $update_data = [
            'status' => 1, // Update to your specific "Re-open" status value
            'reopen_description' => $reopen_remark,
            'reopen_images' => $service_images_text,
            'reopen_created_at' => CURRENT_DATETIME,
            'is_escalation_send' => 0,
            'updated_at' => CURRENT_DATETIME,
        ];

        $this->Sitefunction->updateData("service_tickets", 'id', $ticket_id ,$update_data);


        $reopen_data = [
            'tickets_id' => $ticket_id,
            'reopen_description' => $reopen_remark,
            'reopen_images' => $service_images_text,
            'ticket_status' => 1, // 1 as reopen, 2 as closed
            'created_at' => CURRENT_DATETIME,
            'updated_at' => CURRENT_DATETIME,
        ];
        $last_inserted_id = $this->SitefunctionIot->insertData("service_ticket_history", $reopen_data);

        $botdataarg = array(
            "id" => $last_inserted_id,
            "ticket_id" => $ticket_id,
            "service_ticket_no" => $ticket_details->service_ticket_no,
            "created_at" => CURRENT_DATETIME,
            "ticket_status" => "Reopened",
            "url" => site_url()
        );
        $this->BotModel->raisedTicketBot($botdataarg);

        $this->send_reopen_mail($ticket_id,$service_images_text);

        $status = "success";
        $message = "Ticket has been re-opened successfully.";
        $techfiles = array();
        $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
    }

    // @Nilesh@12052026##function to send mail on ticket reopen
    public function send_reopen_mail($ticket_id,$service_images_text){
        $ticket_details = $this->Sitefunction->fetchData("service_tickets",array("id"=>$ticket_id))[0] ?? [];
        $base_url = site_url() . 'uploads/service_images/';

        $module_id = $ticket_details->module_id ?? 0;

        $company = $this->Sitefunction->fetchData('companies',array('company_id' => $this->company_id, 'deleted_at' => '0000-00-00 00:00:00'),'company_name')[0]??[];
        $module = $this->Sitefunction->fetchData('modules',array('module_id' => $module_id, 'deleted_at' => '0000-00-00 00:00:00'),'module_name,show_expiry_alert_on_click,expiring_soon')[0]??[];

        $users_data = $this->Sitefunction->fetchData('users',array('user_id' => $ticket_details->user_id, 'deleted_at' => '0000-00-00 00:00:00'),'firstname,lastname,email,mobile_number')[0]??[];


        $subject = "Update on Your Support Ticket (". $ticket_details->service_ticket_no .") - Reopened";


        // --- Styling and Header ---
        $message = "<div style='background-color: #f4f7f6; padding: 30px; font-family: Arial, sans-serif; line-height: 1.6; color: #333;'>
            <div style='max-width: 600px; margin: 0 auto; background-color: #ffffff; border-radius: 8px; overflow: hidden; border: 1px solid #e0e0e0; box-shadow: 0 4px 6px rgba(0,0,0,0.05);'>
        
            <div style='background-color: #1a73e8; padding: 20px; text-align: center;'>
                <h2 style='color: #ffffff; margin: 0; font-size: 20px;'>Ticket Confirmation</h2>
            </div>
            <div style='padding: 30px;'>
                <div style='text-align: center; margin-bottom: 20px;'>
                    <img src='" . site_url('assets/image_used/logo_name.png') . "' alt='Logo' style='max-height: 50px; width: auto;'>
                </div>
                <p style='font-size: 16px;'>Dear <strong>". $users_data->firstname . " " . $users_data->lastname ."</strong>,</p>
                <p>Thank you for reaching out to us.</p>

                <p>This is to inform you that your service ticket in the Df-OS system has been successfully <strong>reopened</strong> based on your request.</p>

                <p>A Customer Success Representative will continue to assist you to ensure a timely resolution. Please find the ticket details below for your reference:</p>
                
                <hr style='border: 0; border-top: 1px solid #eee; margin: 25px 0;'>

                <table style='width: 100%; border-collapse: collapse; border: 1px solid #DEDEDE;'>
                    <tr style='border: 1px solid #DEDEDE;'>
                        <td style='padding: 16px; color: #000;background-color: #F0F0F0;width: 140px;'>Ticket ID:</td>
                        <td style='padding: 16px; font-weight: bold; color: #1a73e8;'>" . $ticket_details->service_ticket_no . "</td>
                    </tr>
                    <tr style='border: 1px solid #DEDEDE;'>
                        <td style='padding: 16px; color: #000;background-color: #F0F0F0;'>Company:</td>
                        <td style='padding: 16px;'>" . ($company->company_name ?? 'N/A') . "</td>
                    </tr>
                    <tr style='border: 1px solid #DEDEDE;'>
                        <td style='padding: 16px; color: #000;background-color: #F0F0F0;'>Raised By:</td>
                        <td style='padding: 16px;'>" . ($users_data->firstname . " " . $users_data->lastname) . "</td>
                    </tr>
                    <tr style='border: 1px solid #DEDEDE;'>
                        <td style='padding: 16px; color: #000;background-color: #F0F0F0;'>Contact Number:</td>
                        <td style='padding: 16px;'>" . $ticket_details->contact_number . "</td>
                    </tr>
                    <tr style='border: 1px solid #DEDEDE;'>
                        <td style='padding: 16px; color: #000;background-color: #F0F0F0;'>Email ID:</td>
                        <td style='padding: 16px;'>" . ($users_data->email) . "</td>
                    </tr>
                    <tr style='border: 1px solid #DEDEDE;'>
                        <td style='padding: 16px; color: #000;background-color: #F0F0F0;'>Module:</td>
                        <td style='padding: 16px;'><span style='background: #e8f0fe; color: #1a73e8; padding: 2px 8px; border-radius: 4px; font-size: 12px;'>" . ($module && $module != 'other' ? $module->module_name : 'N/A') . "</span></td>
                    </tr>
                    <tr style='border: 1px solid #DEDEDE;'>
                        <td style='padding: 16px; color: #000;background-color: #F0F0F0;'>Severity:</td>
                        <td style='padding: 16px;'>" . $ticket_details->service_severity . "</td>
                    </tr>
                    <tr style='border: 1px solid #DEDEDE;'>
                        <td style='padding: 16px; color: #000;background-color: #F0F0F0;'>Category:</td>
                        <td style='padding: 16px;'>" . $ticket_details->service_category . "</td>
                    </tr>
                    <tr style='border: 1px solid #DEDEDE;'>
                        <td style='padding: 16px; color: #000;background-color: #F0F0F0; vertical-align: top;'>Issue Description:</td>
                        <td style='padding: 16px;'>" . nl2br($ticket_details->service_remark) . "</td>
                    </tr>
                    <tr style='border: 1px solid #DEDEDE;'>
                        <td style='padding: 16px; color: #000;background-color: #F0F0F0; vertical-align: top;'>Reason for reopen:</td>
                        <td style='padding: 16px;'>" . nl2br($ticket_details->reopen_description) . "</td>
                    </tr>
                </table>
                <div style='margin-top: 25px; background-color: #F0F0F0; border-left: 4px solid #856404; padding: 15px; border-radius: 4px;'>
                    <p style='margin-top: 0; font-weight: bold; color: #856404;'>Resolution Timeline:</p>
                    <p style='font-size: 14px; margin-bottom: 10px;'>The resolution timeline for your ticket will depend on the severity of the issue, as defined below:</p>
                    <ul style='font-size: 14px; margin: 0; padding-left: 20px; color: #333;'>
                        <li><strong>Critical:</strong> 4 working hours</li>
                        <li><strong>High:</strong> 16 working hours</li>
                        <li><strong>Medium:</strong> 24 working hours</li>
                        <li><strong>Low:</strong> 32 working hours</li>
                    </ul>
                    <p style='font-size: 13px; margin-top: 15px; font-style: italic; color: #666;'>
                        <strong>Working hours:</strong> Monday to Saturday, 9:30 AM to 5:30 PM.
                    </p>
                </div>

                <p style='margin-top: 20px; font-size: 15px;'>We appreciate your continued patience and assure you that we are committed to resolving your issue at the earliest.</p>
                <hr style='border: 0; border-top: 1px solid #eee; margin: 25px 0;'>";

                $attachment = "";
                // --- Attachments Section ---
                if (!empty($service_images_text)) {
                    $upload_path = FCPATH . 'uploads/service_images/';
                    $image_names = explode(',', $service_images_text);
                    $message .= "<p style='font-weight: bold; margin-bottom: 10px; font-size: 14px; color: #555;'>Attachments:</p>";
                    $message .= "<div style='display: flex; flex-wrap: wrap;'>";
                    
                    foreach ($image_names as $image_name) {
                        $image_url = $base_url . trim($image_name);
                        $message .= "
                        <a href='" . $image_url . "' target='_blank' style='margin-right: 10px; text-decoration: none;'>
                            <img src='" . $image_url . "' style='width: 80px; height: 80px; object-fit: cover; border-radius: 4px; border: 1px solid #ddd;' alt='Attachment'>
                        </a>";
                        $full_path = $upload_path . trim($image_name);
                        if (file_exists($full_path)) {
                            $attachment = $full_path;
                        }
                    }
                    $message .= "</div><br>";
                }
            // --- Footer ---
            $message .= "<p style='font-size: 14px;'>If you have any additional information or clarification, please feel free to reply to this email.</p>
                        <div style='margin-top: 30px; padding-top: 20px; border-top: 1px solid #eee;'>
                            <p style='margin: 0; font-size: 14px;'>Regards,</p>
                            <p style='margin: 0; font-weight: bold; color: #1a73e8;'>Team Customer Success</p>
                        </div>
                    </div>
                </div>
            </div>";

        $email = $users_data->email;
        // $cc = 'support@dfos.ai';
        $cc = ['shivam.rastogi@dfos.ai', 'srijan.srivastava@dfos.ai','support@dfos.ai'];
        $arg_mail = (object) array("email"=>$email,"subject"=>$subject,"message"=>$message,"cc"=>$cc); 
        //"attachment"=>$attachment,
        $this->EmailModel->sendMailNew($arg_mail);
    }

    // @end@Nilesh

    // @Nilesh@11062026##- service ticket history data get
    public function serviceTicketHistory_get()
    {
        $user_id = trim($this->input->get("user_id"));
        $ticket_id = trim($this->input->get("ticket_id"));

        if (!$user_id || !$ticket_id) {
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        $headers = $this->input->request_headers();
        $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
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

        $tickets = $this->ServiceTicketModel->getServiceTicketHistoryByTicketNo($ticket_id);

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
    // @end@Nilesh@11062026

}
