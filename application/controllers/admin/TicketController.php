<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class TicketController extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('AuditDashModel');
        $this->load->model('CommonConnectionModel');
        $this->load->model('ModuleModel');
        $this->load->model('ImageUpload');// @maulik@25-11-2024 - ## raise ticket ui changes
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])) {
            redirect("login", 'refresh');
            die();
        }
        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $this->user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
        $this->user_name = $this->session->userdata("is_user_logged_in")['USER_NAME']; //@maulik@30102024 - ## raise ticket new changes
        $this->company_id = $this->session->userdata('company_data')['company_id'];
        $this->Authorization = $this->AuditDashModel->getUserAuthToken($this->user_id);
    }

    // public function ticket(){
    //      $this->load->view('raise_ticket/add_ticket',$data);
    // }

    public function serviceTicket()
    {
        $this->UrlAccessModel->canAcessSettings([2,3,5,7,8]); //@mitesh@14112024#brokenaccesscontrol @maulik@17122024 - add user role 8: machine manager to access raise ticket
        // module list #vipin@18Jan2023
        $url  = site_url() . "api/v1/module/list?user_id=" . $this->user_id;
        $data['module_list'] = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization);

        // module list #vipin@18Jan2023 // @maulik@20/12/2024 - ## commented
        // $url  = site_url() . "api/v2/service/tickets?user_id=" . $this->user_id;
        // $data['ticket_list'] = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization);

        // @maulik@30102024 - ## raise ticket new changes
        $data['username'] = $this->user_name;

        // echo '<pre>';print_r($data['ticket_list']);exit;
        $this->load->view('raise_ticket/add_service_ticket', $data);
    }

    // @maulik@30102024 - ## raise ticket new changes
    public function addServiceTicket()
    {
        $insert_data['user_id'] = $this->user_id;
        $insert_data['module_id'] = $this->input->post('module_id') ? strip_tags($this->input->post('module_id')) : '';
        $insert_data['service_subject'] = $this->input->post('subject') ? strip_tags($this->input->post('subject')) : '';
        $insert_data['service_type'] = 'self';
        $insert_data['user_name'] = $this->input->post('name') ? strip_tags($this->input->post('name')) : '';
        $insert_data['service_remark'] = $this->input->post('description') ? strip_tags($this->input->post('description')) : '';
        $insert_data['contact_number'] = $this->input->post('contact_number') ? strip_tags($this->input->post('contact_number')) : '';

        if (empty($insert_data['user_id']) || empty($insert_data['user_name']) || empty($insert_data['service_remark'])) {
            $this->session->set_flashdata('error', 'Please fill all required fields.');
            redirect('admin/raise/ticket');
            die();
        }

        // Process multiple images
        // $imagesArray = [];
        // if (isset($_FILES["service_images"]) && is_array($_FILES["service_images"]["tmp_name"])) {
        //     foreach ($_FILES["service_images"]["tmp_name"] as $index => $tmpName) {
        //         if ($_FILES["service_images"]["error"][$index] == UPLOAD_ERR_OK) {
        //             $imagesArray["service_images[$index]"] = new CURLFile($tmpName, $_FILES["service_images"]["type"][$index], $_FILES["service_images"]["name"][$index]);
        //         }
        //     }
        // }

        //@kiran@25022026#newvapt2026 - Application is vulnerable to Stored XSS via SVG Upload ## added mime type check for security
        $imagesArray = [];
        $allowed_types = ['image/jpeg', 'image/png', 'image/webp'];
        if (isset($_FILES["service_images"]) && is_array($_FILES["service_images"]["tmp_name"])) {
            foreach ($_FILES["service_images"]["tmp_name"] as $index => $tmpName) {
                if ($_FILES["service_images"]["error"][$index] == UPLOAD_ERR_OK) {
                    $finfo = finfo_open(FILEINFO_MIME_TYPE);
                    $mime = finfo_file($finfo, $tmpName);
                    finfo_close($finfo);
                    if (!in_array($mime, $allowed_types)) {
                        continue; // skip unsafe file
                    }
                    $imagesArray["service_images[$index]"] =
                        new CURLFile($tmpName, $mime, basename($_FILES["service_images"]["name"][$index]));
                }
            }
        }
        //end@kiran@25022026#newvapt2026


        // Add images array to insert data
        $insert_data = array_merge($insert_data, $imagesArray);

        // echo '<pre>';print_r($insert_data);exit;
        // Send API request with multiple images
        $url = site_url() . "api/v2/service/tickets/store";
        $api_response = $this->Sitefunction->callAPI("POST", $url, $insert_data, $this->Authorization, "return_status");
        // echo '<pre>';print_r($api_response);exit;
        
        if ($api_response->status == 'success') {
            $this->session->set_flashdata('success', $api_response->message);
        } else {
            $this->session->set_flashdata('error', $api_response->message);
        }
        
        redirect('admin/raise/ticket');
    }

    public function addServiceTicket30102024()
    {
        // echo '<pre>';print_r($_REQUEST);exit;
        $insert_data['user_id'] = $this->user_id;
        $insert_data['module_id'] = $this->input->post('module_id');
        $insert_data['service_subject'] = $this->input->post('subject');
        $insert_data['service_type'] = 'self';
        $insert_data['user_name'] = $this->input->post('name');
        $insert_data['service_remark'] = $this->input->post('description');
        $insert_data['contact_number'] = $this->input->post('contact_number');
        // $insert_data['ticket_name'] = $this->input->post('name');
        // $insert_data['ticket_email_id'] = $this->input->post('email_id');
        // $insert_data['created_at'] = CURRENT_DATETIME;
        if (empty($insert_data['user_id']) || empty($insert_data['user_name']) || empty($insert_data['service_remark'])) {
            $this->session->set_flashdata('error', 'Please fill all required fields.');
            redirect('admin/raise/ticket');
            die();
            exit;
        }

        // @Maulik@09-04-2024 add default value null to service image
        if (isset($_FILES["imageFile"]) && $_FILES["imageFile"]["error"] == UPLOAD_ERR_OK) {
            $file = $_FILES["imageFile"];
            $insert_data['service_image'] = new CURLFile($file['tmp_name'], $file['type'], $file['name']);
        } else {
            $insert_data['service_image'] = null;
        }
        //#vipin@18Jan2023
        $url = site_url() . "api/v2/service/tickets/store";
        $api_response = $this->Sitefunction->callAPI("POST", $url, $insert_data, $this->Authorization, "return_status");
        if ($api_response->status == 'success') {

            //@mitesh@mixpanel
            $this->MixPanelModal->trackActivity(
                $this->user_id,
                'Contact Support',
                array(
                    "Creator" => $insert_data['user_name'],
                    "Module Name" => $this->input->post('module_name'),
                    "Module Type" => $this->input->post('module_type'),
                    "Issue Subject" => $insert_data['service_subject'],
                    "Issue Description" => $insert_data['service_remark']
                )
            );

            $this->session->set_flashdata('success', $api_response->message);
        } else {
            $this->session->set_flashdata('error', $api_response->message);
        }
        redirect('admin/raise/ticket');
        // print_r($api_response);
    }


    // public function add(){
    //     $insert_data['user_id'] = $this->user_id;
    //     $insert_data['ticket_name'] = $this->input->post('name');
    //     $insert_data['ticket_contact_number'] = $this->input->post('contact_number');
    //     $insert_data['ticket_name'] = $this->input->post('name');
    //     $insert_data['ticket_email_id'] = $this->input->post('email_id');
    //     $insert_data['ticket_description'] = $this->input->post('description');
    //     $insert_data['created_at'] = CURRENT_DATETIME;
    //     if(empty($insert_data['ticket_name']) || empty($insert_data['ticket_contact_number']) || empty($insert_data['ticket_description'])){
    //         $this->session->set_flashdata('error', 'Please fill all required fields.');
    //         redirect('admin/raise/ticket');die();
    //         exit;
    //     }

    //     $is_inserted = $this->db->insert('tickets',$insert_data);

    //     $last_id = $this->db->insert_id();
    //     $update_data['ticket_number'] = 'T'.str_pad($last_id,6,"0",STR_PAD_LEFT);
    //     $image_attach = null;
    //     if(isset($_FILES['imageFile']) && $_FILES['imageFile'] !='' && $_FILES['imageFile']['name'] !=''){
    //         //vipin@19062023
    //         $valid_img = $this->Sitefunction->uploadFileExtensionValidity($_FILES['imageFile']['name'],'image');
    //         if($valid_img){
    //             $upload_path = 'uploads/tickets/';
    //             if (!file_exists($upload_path)) {
    //                 mkdir($upload_path, 0777, true);
    //             }
    //             $this->load->model("ImageUpload");
    //             $update_data['ticket_image'] = $this->ImageUpload->file_upload($upload_path,'imageFile');
    //             $image_attach = site_url().'uploads/tickets/'.$update_data['ticket_image'];
    //             $new_image_attach = 'uploads/tickets/'.$update_data['ticket_image'];
    //         } 
    //     }
    //     $this->db->update('tickets',$update_data,array('ticket_id' => $last_id));
    //     if($is_inserted){
    //         $subject = 'Regarding Raised ticket ('.$update_data['ticket_number'].')';
    //         $message = "Hi,<br> <br>The following information is given below in respect of the ticket raised :<br><br>Name : ".$this->input->post('name')."<br>Contact Number : ".$this->input->post('contact_number')."<br>Email Id : ".$this->input->post('email_id')."<br>Description : ".$this->input->post('description')."<br><br>Kindly do the needful.<br><br>Thanks & Regards";
    //         $email = 'support@designx.in';


    //         $res = $this->EmailModel->newSendEmail($email,$subject,$message,null,$new_image_attach);
    //         if($res){

    //             $msg = 'Hello '.$this->input->post('name').',<br><br>Thank you for reaching out to us. We are working on your issue ('.$update_data['ticket_number'].') and will get back to you soon. Please let us know if you have any more questions. We will be happy to help. <br><br>Thanks,<br>Team Designx';
    //             $email_to = $this->input->post('email_id');
    //             if(!empty($email_to)){

    //                 //$this->EmailModel->sendEmail($email_to,null,$subject,$msg,null,null,null);
    //                 //$this->EmailModel->newSendEmail($email_to,$subject,$msg); 
    //                 $this->EmailModel->newSendEmail($email_to,$subject,$msg);
    //             }
    //             $this->session->set_flashdata('success', 'Query Raised Successfully.');
    //         }else{
    //             $this->session->set_flashdata('success', 'Query Raised Successfully.But there is some problem in sending mail');
    //         }
    //     }
    //     else
    //     {
    //         $this->session->set_flashdata('error', 'Something went wrong.Please try again!!!');
    //     }
    //     redirect('admin/raise/ticket');die();

    // }
    // @maulik@15102024 - ##new api for service ticket escalation
    public function serviceTicketEscalation($ticket_id)
    {
        $insert_data['user_id'] = $this->user_id;
        $insert_data['ticket_id'] = $ticket_id;
        $url = site_url() . "api/v3/setting/ticket/escalation";
        $api_response = $this->Sitefunction->callAPI("POST", $url, $insert_data, $this->Authorization, "return_status");
        if ($api_response->status == 'success') {
            $this->session->set_flashdata('success', $api_response->message);
        } else {
            $this->session->set_flashdata('error', $api_response->message);
        }
        redirect('admin/raise/ticket');
    }
    
    // @maulik@25-11-2024 - ## raise ticket ui changes
    public function viewTicketClosure()
    {
        $service_ticket_id = $this->input->get("ticket_id");
        $ticket_data = $this->Sitefunction->fetchData("service_tickets",array("id"=>$service_ticket_id))[0] ?? '';
        // echo '<pre>';print_r($ticket_data);exit;
        $data['ticket_data'] = $ticket_data;
        $this->load->view('raise_ticket/service_ticket_closure', $data);
    }

    public function closeTicket(){
        // echo '<pre>';print_r($_REQUEST);exit;
        // $service_ticket_id = $this->input->post("ticket_id");
        $ticket_id = $this->input->post("ticket_id");
        $issue_related_to = $this->input->post("issue_related_to");
        $closure_remark = $this->input->post("closure_remark");

        // echo '<pre>';print_r($_FILES['closure_attachment']);exit;
        $closure_attachment = null;
        if (isset($_FILES['closure_attachment']) && $_FILES['closure_attachment']['tmp_name']) {
            if ($_FILES['closure_attachment'] && $_FILES['closure_attachment']['tmp_name']) {
                $upload_path = IMAGES_UPLOAD_DISPLAY_PATH . "closure_attachment/";
                $closure_attachment = $this->ImageUpload->file_upload($upload_path, 'closure_attachment');
            }
        }
        $update_data = array(
            "id" => $ticket_id,
            "issue_related_to" => $issue_related_to ?? '',
            "closed_remark" => $closure_remark ?? '',
            "closed_by" => $this->user_id,
            "status" => 2,
            "issue_attachment" => $closure_attachment ?? null,
            "closed_at" => CURRENT_DATETIME
        );
        
        $this->Sitefunction->updateData("service_tickets","id",$ticket_id,$update_data);
        $this->session->set_flashdata('success', "Ticket Closed Successfully");
        redirect('admin/raise/ticket');
        
    }

    // @maulik@20122024 ## raise ticket ajax pagination
    public function listFilter()
    {
        $postData = $this->input->post();

        ## Read value
        $draw = $postData['draw'];
        $start = $postData['start'];
        $rowperpage = $postData['length']; // Rows display per page
        $searchValue = $postData['search']['value']; // Search value

        $fromdate = $postData['fromdate'];
        $todate = $postData['todate'];

        if(!empty($fromdate) && !empty($todate)){
            $fromdate = date("Y-m-d",strtotime($fromdate));
            $todate = date("Y-m-d",strtotime($todate));
        }else{
            $fromdate = date("Y-m-d");
            $todate = date("Y-m-d");
        }

        // Call API for paginated data
        $url = site_url() . "api/v2/service/tickets?user_id=" . $this->user_id. "&start=$start&length=$rowperpage&search=" . urlencode($searchValue) . "&fromdate=".$fromdate."&todate=".$todate;
        $apiResponse = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization);
        if($apiResponse){
            $response = array(
                "draw" => intval($draw),
                "recordsTotal" => $apiResponse->recordsTotal,
                "recordsFiltered" => $apiResponse->recordsFiltered,
                "data" => $apiResponse->ticket_data
            );
        } else {
            $response = array(
                "draw" => intval($draw),
                "recordsTotal" => 0,
                "recordsFiltered" => 0,
                "data" => array(),
            );    
        }
        
        // echo '<pre>';print_r($apiResponse);exit;
        // $apiData = json_decode($apiResponse, true);
		// error_reporting(-1);
		// ini_set('display_errors', 1);
        

        echo json_encode($response);
    }

    function checkImageMetadata($imagePath) {
        //$this->ImageUpload->addExifToImage($imagePath);

        if (!file_exists($imagePath)) {
            echo "File not found: " . $imagePath . "\n";
            return;
        }
        
        echo "Checking metadata for: " . basename($imagePath) . "\n";
        echo "----------------------------------------\n";
        
        // Get file size
        $fileSize = filesize($imagePath);
        echo "File Size: " . round($fileSize / 1024, 2) . " KB\n";
        
        // Get image info
        $imageInfo = getimagesize($imagePath);
        if ($imageInfo) {
            echo "Image Type: " . $imageInfo['mime'] . "\n";
            echo "Dimensions: " . $imageInfo[0] . " x " . $imageInfo[1] . "\n";
        }
        
        // Check for EXIF data
        if (function_exists('exif_read_data')) {
            $exif = @exif_read_data($imagePath);
            
            if ($exif === false) {
                echo "EXIF Data: None found\n";
            } else {
                echo "\nEXIF Data Found:\n";
                
                // Common EXIF tags to check
                $importantTags = [
                    'Make' => 'Camera Make',
                    'Model' => 'Camera Model',
                    'DateTime' => 'Date/Time Taken',
                    'GPSLatitude' => 'GPS Latitude',
                    'GPSLongitude' => 'GPS Longitude',
                    'GPSLatitudeRef' => 'GPS Latitude Reference',
                    'GPSLongitudeRef' => 'GPS Longitude Reference',
                    'Software' => 'Software Used',
                    'Artist' => 'Artist/Creator',
                    'Copyright' => 'Copyright Information',
                    'ExposureTime' => 'Exposure Time',
                    'ISOSpeedRatings' => 'ISO Speed',
                    'FocalLength' => 'Focal Length',
                    'Flash' => 'Flash Used'
                ];
                
                $hasData = false;
                foreach ($importantTags as $tag => $label) {
                    if (isset($exif[$tag]) && !empty($exif[$tag])) {
                        echo "  $label: ";
                        if (is_array($exif[$tag])) {
                            print_r($exif[$tag]);
                        } else {
                            echo $exif[$tag];
                        }
                        echo "\n";
                        $hasData = true;
                    }
                }
                
                if (!$hasData) {
                    echo "  No sensitive metadata found\n";
                }
                
                // Show all EXIF data for debugging
                echo "\nAll EXIF Tags:\n";
                foreach ($exif as $key => $value) {
                    if (!is_array($value)) {
                        echo "  $key: $value\n";
                    }
                }
            }
        } else {
            echo "EXIF extension not enabled in PHP\n";
        }
        
        // Check for other metadata (IPTC, XMP)
        if (function_exists('iptcparse')) {
            getimagesize($imagePath, $info);
            if (isset($info['APP13'])) {
                $iptc = iptcparse($info['APP13']);
                if ($iptc) {
                    echo "\nIPTC Data Found:\n";
                    foreach ($iptc as $key => $value) {
                        echo "  " . implode(', ', $value) . "\n";
                    }
                }
            }
        }
    }

}
