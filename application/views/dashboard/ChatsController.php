<?php 

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

require APPPATH . '/libraries/REST_Controller.php';

class ChatsController extends REST_Controller {

	protected $table_users = 'users';

	public function __construct()
	{  
		parent::__construct();
		$this->load->model('User');
        $this->load->model('Sitefunction');
        $this->load->model('ImageUpload');
        $this->load->model('ChatModel');
        $this->load->model('NotificationModel');
        $techfiles = array();
	}
	
	public function chatStore_post()
	{
	    $user_id = trim($this->input->post('user_id'));
        $otherUser_id = trim($this->input->post('otherUser_id'));
        $text = trim($this->input->post('message'));
        $attachment = trim($this->input->post("attachment"));
        
        if(isset($user_id) && $user_id !='' && $otherUser_id != '')
        {
            $headers = $this->input->request_headers();
            //09062025@uditprajapati code added for  Authorization and authorization
             $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
            if (array_key_exists('Authorization', $headers) && !empty($headers['Authorization'])) 
            {
                $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);

                if($decodedToken != false) 
                {
                    $user_data = $this->CommonConnectionModel->getIdWiseData("users","user_id",$otherUser_id);

                    if(isset($_FILES['attachment']) && $_FILES['attachment'] !='')
                    {
                        $upload_path = IMAGES_UPLOAD_DISPLAY_PATH."chat_attach/";
                        $chat_attach = $this->ImageUpload->file_upload($upload_path,'attachment');
                        $type = 1;
                        $text = ($text != '') ? $text : '';
                    }
                    $insert_ar = array(
                                    "from_id"=>$user_id,
                                    "to_id"=>$otherUser_id,
                                    "message"=>$text,
                                    "type"=>($type) ? $type : 0,
                                    "url"=>($chat_attach) ? $chat_attach : '',
                                    "created_at"=>CURRENT_DATETIME
                                );
                    $inserted_id = $this->Sitefunction->insertData("chats",$insert_ar);
                    
                    $this->NotificationModel->Android($user_data->device_android,$text);
                    
                    $status = "success";
                    $message = "Message Inserted Successfully.";
                    $techfiles[] = array('chat_id' => $inserted_id);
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

    public function userList_post()
    {
    	$user_id = trim($this->input->post('user_id'));
        $company_id = trim($this->input->post('company_id'));

        if(isset($user_id) && $user_id !='' && $company_id != '')
        {
            $headers = $this->input->request_headers();
            //09062025@uditprajapati code added for  Authorization and authorization
             $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
            if (array_key_exists('Authorization', $headers) && !empty($headers['Authorization'])) 
            {
                $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);

                if($decodedToken != false) 
                {
                    $chatt_data = $this->ChatModel->getCompanyWiseChatUserList($company_id,$user_id);

                    if(isset($chatt_data) && $chatt_data !='false' && !empty($chatt_data))
                    {
                        foreach($chatt_data as $row)
                        {
                            $userDetail = $this->Sitefunction->getIdWiseData('users', 'user_id', $row->other);
                            
                            $otherUserID = $row->other;
                            $count = $this->ChatModel->getUnreadCountChatUser($user_id, $otherUserID);
                            //$chatt_msg = $this->ChatModel->getLatestChatMsgForUser($otherUserID,$user_id);
                            //$latest_msg = ($chatt_msg->message != '') ? $chatt_msg->message : '';
                            
                            $user_avatar = $userDetail->user_avatar !='' ? site_url().IMAGES_UPLOAD_DISPLAY_PATH."profile_pic/".$userDetail->user_avatar : site_url().IMAGES_UPLOAD_DISPLAY_PATH."user_avatar_default.png";
                            
                            $result[] = array('otherUser_id'=>$otherUserID, 'name' => $userDetail->firstname .' '. $userDetail->lastname, 'user_avatar' => $user_avatar, 'message' => ($row->message) ? $row->message : '', 'date' => ($row->created_at) ? $row->created_at : '', 'attachment' => ($row->url) ? site_url().IMAGES_UPLOAD_DISPLAY_PATH."chat_attach/".$row->url : '', 'unread_count' => $count);
                        }
                        $status = "success";
                        $message = "Record found Successfully.";
                        $techfiles = $result;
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
    
    public function chatList_post()
    {
    	$user_id = trim($this->input->post('user_id'));
        $otherUser_id = trim($this->input->post('otherUser_id'));
        $offset = trim($this->input->post('offset'));

        if(isset($user_id) && $user_id !='' && $otherUser_id != '')
        {
            $headers = $this->input->request_headers();
            //09062025@uditprajapati code added for  Authorization and authorization
             $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
            if (array_key_exists('Authorization', $headers) && !empty($headers['Authorization'])) 
            {
                $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);

                if($decodedToken != false) 
                {
                    $this->ChatModel->readChatBtwUser($user_id, $otherUser_id);
                    $chatt_data = $this->ChatModel->getChatListBtwUsers($user_id, $otherUser_id, $offset);

                    if(isset($chatt_data) && $chatt_data !='false' && !empty($chatt_data))
                    {
                        $newOffset = count($chatt_data) + (int) $offset;
                        foreach($chatt_data as $row)
                        {
                            $otherUserID = $row->from_id;
                            
                            $user_data = $this->CommonConnectionModel->getIdWiseData("users","user_id",$otherUserID);
                            $user_avatar = $user_data->user_avatar !='' ? site_url().IMAGES_UPLOAD_DISPLAY_PATH."profile_pic/".$user_data->user_avatar : site_url().IMAGES_UPLOAD_DISPLAY_PATH."user_avatar_default.png";
                            
                            $result[] = array('user_id'=>$otherUserID, 'name' => $user_data->firstname .' '. $user_data->lastname, 'user_avatar' => $user_avatar, 'message' => $row->message, 'attachment' => ($row->url) ? site_url().IMAGES_UPLOAD_DISPLAY_PATH."chat_attach/".$row->url : '', 'date' => $row->created_at);
                        }
                        $status = "success";
                        $message = "Record found Successfully.";
                        $techfiles = $result;
                    }
                    else
                    {
                        $status = EMPTY_STATUS;
                        $message = "Record not found.";
                        $newOffset = 0;
                        $techfiles = array(); 
                    }
                }
                else
                {
                    $status = "invalid";
                    $message = SESSION_EXPIRE_MSG;
                    $newOffset = 0;
                    $techfiles = array();
                }
            }
            else
            {
                $status = "header request failed";
                $message = '';
                $newOffset = 0;
                $techfiles =  array();
            }
        }
        else
        {
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $newOffset = 0;
            $techfiles = array();
        }
        
        $this->response(array('status'=>$status,'message'=>$message,'offset'=>$newOffset,'Root'=>$techfiles), 200);
    }
    
	public function userChatUnreadCount_post()
    {
        $user_id = trim($this->input->post('user_id'));

        if(isset($user_id) && $user_id !='')
        {
            $headers = $this->input->request_headers();
            //09062025@uditprajapati code added for  Authorization and authorization
             $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
            if (array_key_exists('Authorization', $headers) && !empty($headers['Authorization'])) 
            {
                $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);

                if($decodedToken != false) 
                {
                    $chatt_count = $this->ChatModel->getUnreadCountChatUser($user_id);

                    $result[] = array('user_id'=>$user_id, 'count' => $chatt_count);
                    $status = "success";
                    $message = "Record found Successfully.";
                    $techfiles = $result;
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