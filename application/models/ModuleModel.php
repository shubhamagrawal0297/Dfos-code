<?php

Class ModuleModel extends CI_Model
{
    protected $table_module_assigned = "module_assigned";
    protected $table_tbl_module_report_users = "tbl_module_report_users";
    
    public function __construct()
    {
        parent::__construct();
        
    }

    public function checkModuleAssignedToApp($module_id,$company_id)
    {
        $this->db->where('company_id',$company_id);
        $this->db->where('module_id',$module_id);
        $res = $this->db->get($this->table_module_assigned);
        
        if ($res->num_rows() > 0)
        {
            return 0;
        }
        else
        {
            return 1;
        } 
    }

    /*
    @mitesh@14022025
    To Merge two comma sepeated list into one with unique values
    */
    public function mergeCommaSeperatedValues($string1,$string2)
    {
        // Convert the strings to arrays
        $array1 = explode(',', $string1);
        $array2 = explode(',', $string2);

        // Merge the arrays
        $mergedArray = array_merge($array1, $array2);

        // Remove duplicates
        $uniqueArray = array_unique($mergedArray);

        // Convert the array back to a comma-separated string
        $mergedString = implode(',', $uniqueArray);
        return $mergedString;
    }
    
    public function getAssignedModule($array_arg)
    {
        $user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
        $user_role = $array_arg['user_role'] ?? $user_role;
        $platform_type = $array_arg['platform_type']; // @maulik@17022025 - ##platform_type if $platform_type==1 then show then remove where condition of module_status=0

        if($user_role != 2 && !$array_arg['user_modules']){
            return array();//return blank if no modules assigned expect companyadmin
        }

        // @maulik@02092024 - IT admin should get only those modules which is assigned for admin purpose
        if($user_role == 7 && $array_arg['user_admin_modules'])
        {
            //$array_arg['user_modules'] = $array_arg['user_admin_modules'] ? $array_arg['user_admin_modules'] : '';
            
            #@mitesh@14022025
            $userAndAdminModules = $this->mergeCommaSeperatedValues($array_arg['user_admin_modules'],$array_arg['user_modules']);
            $array_arg['user_modules'] = $userAndAdminModules;
        }
        // end@maulik
        if($array_arg['user_modules'] && is_string($array_arg['user_modules'])){
            $array_arg['user_modules'] = implode(',',array_filter(explode(',',$array_arg['user_modules'])));
        }

        $is_module_category = 0;
        if($array_arg['company_id']){
            $moduledepartment_list = $this->SitefunctionIot->get_data_by_id("tbl_department_master","company_id",$array_arg['company_id'],"*",array("deleted_at"=>"0000-00-00 00:00:00"));
            if($moduledepartment_list){
                $is_module_category = 1;
            }

        }
        $path = site_url()."uploads/module_image/";
        
        $sql = "SELECT *, IFNULL(module_bgcolor,'') as module_bgcolor, CASE WHEN module_image !='' THEN CONCAT('".$path."','',module_image) ELSE '' END as module_image 
            ,CASE WHEN module_department ='0' THEN 'Others' ELSE (select master_name from tbl_department_master where id = modules.module_department) END as module_category,'".$is_module_category."' as is_module_category,module_department as module_category_id

            FROM modules WHERE deleted_at = '0000-00-00 00:00:00'";

        // @maulik@17022025 - ##platform_type
        // if($platform_type != 1) {
        //     $sql .= " AND module_status=0";
        // }
        // end@maulik
        
        $sql .= " AND module_status=0"; //@kiran@25022025

        if(isset($array_arg['module_type']) && $array_arg['module_type'] != ''){
            $sql .= " AND module_type = " . $this->moduleSqlText($array_arg['module_type']);
        }

        if(isset($array_arg['module_department']) && $array_arg['module_department'] != ''){
            $sql .= " AND module_department = " . $this->moduleSqlText($array_arg['module_department']);
        }

        if(isset($array_arg['company_id']) && $array_arg['company_id']){
            $sql .= " AND company_id = " . $this->moduleSqlText($array_arg['company_id']);
        }else{
            $sql .= " AND module_group_id = " . $this->moduleSqlText($array_arg['module_group_id']);
        }

        if(!empty($array_arg['search_data'])){
            $sql .= " AND module_name LIKE " . $this->moduleSqlText('%' . $array_arg['search_data'] . '%');
        }
        
        if(isset($array_arg['user_modules']) && $array_arg['user_modules'] && $user_role !=2){
            $user_modules = $array_arg['user_modules'];
            if($user_modules){
                $sql .= " AND module_id IN (" . $this->moduleSqlIds($user_modules) . ")";
            }
        }
        
        if(isset($array_arg['module_type']) && $array_arg['module_type']){
            $sql .= " AND module_type = " . $this->moduleSqlText($array_arg['module_type']);
        }
        $sql .= " ORDER BY module_sort ASC";

        // echo $sql;exit();
        $res = $this->db->query($sql);

        if ($res->num_rows() > 0)
        {
            $result = $res->result();
            $data = array();
            
            //@kiran@16072024 - Display Module mapped user count in new module list //them_type=1 as old theme
            $userCountsArray = [];
            if($array_arg['theme_type'] && $array_arg['theme_type'] != 1){
                $userCountsArray = $this->getModuleUsersCount($array_arg['company_id'], $array_arg['user_modules']);
            }
            //end
            
            foreach ($result as $key => $value) {

                //@kiran@16072024 - Display Module mapped user count in new module list
                $value->user_count = "0"; //Initialize user count
                if(!empty($userCountsArray) && is_array($userCountsArray)){
                    $value->user_count = array_reduce($userCountsArray, function($carry, $item) use ($value) {
                        return $item->module_id == $value->module_id ? $item->user_count : $carry;
                    }, 0);
                }
                //end@kiran@16072025

                //@mitesh@31072024 - Assign module category name when not assigned from admin.
                if ($value->is_module_category == "0") {
                    $value->is_module_category = "1";
                    if($user_role == 2) {
                        $value = $this->attachDepartmentCompanyAdmin($value);
                    }
                    else {
                        $value = $this->attachDepartmentNormalUser($value);
                    }
                }
                /* Dynamic Labels*/
                $value->area_label = "Area";
                $value->resource_label = "Resource";
                /* end */

                $value->app_labels = $this->getModuleLabel($value->module_id);

              $image_url = $value->module_image;
                $exp_img = explode('uploads/module_image/', $image_url);
                if($exp_img){
                    //$path = "uploads/module_image/".$exp_img[1];
                    //@gunjan@11062024-Module image upload path updation for dashboard module images
                    $path = IMAGES_UPLOAD_DISPLAY_PATH . $array_arg['company_id'] . '/module-images/'.$exp_img[1];//die;
                    if (!file_exists($path)) {
                        //$value->module_image = site_url()."assets/image_used/module_icons/".$exp_img[1];//@kiran@16072025 - line commented
                        //@kiran@16072025 - File exists error issue resolved
                        $iconPath = FCPATH . "assets/image_used/module_icons/" . $exp_img[1];
                        if (file_exists($iconPath)) {
                            $value->module_image = site_url() . "assets/image_used/module_icons/" . $exp_img[1];
                        } else {
                            $value->module_image = site_url() . "assets/thumbnails/module_thumbnail.png";
                        }
                        //end@kiran
                    }
                    else{
                        $value->module_image = site_url().IMAGES_UPLOAD_DISPLAY_PATH . $array_arg['company_id']. '/module-images/'.$exp_img[1];
                    }
                    //@end
                }

                $value->task_pending = "0";
                $value->task_pending_count = "0";
                //code commented by @kiran@24052024-9:57 PM - loading issue
                /*if(isset($array_arg['is_api']) && $value->module_type == "form_via_form"){
                    $this->load->model('FormViaFormTaskModel');
                    $pend_arg = (object) array("module_id"=>$value->module_id,"user_id"=>$array_arg['user_id'],"filter_status"=>1);
                    $pend_arg->is_totaltask = 1;
                    $formvia_taskcount_main = $this->FormViaFormTaskModel->getMainformTaskListApi($pend_arg);
                    $formvia_taskcount_main = empty($formvia_taskcount_main) ? '0':$formvia_taskcount_main;
                    $formvia_taskcount_sub = $this->FormViaFormTaskModel->getSubformTaskListApi($pend_arg);
                    $formvia_taskcount_sub = empty($formvia_taskcount_sub) ? '0':$formvia_taskcount_sub;
                    $value->task_pending = (string)($formvia_taskcount_main + $formvia_taskcount_sub);

                    // @maulik @09-05-2024 get count of subaudit secondary audit and approval audit+nc  
                    $value->task_pending_count = (string)$this->Sitefunction->getPendingTasksCount($pend_arg);
                    
                    // $formvia_taskcount_secondary = $this->FormViaFormTaskModel->getSecondaryTaskListAPI($pend_arg);
                    // $formvia_taskcount_secondary = empty($formvia_taskcount_secondary) ? '0' : $formvia_taskcount_secondary;

                    // $formvia_taskcount_subTask = $this->FormViaFormTaskModel->getSubTaskListApi($pend_arg);
                    // $formvia_taskcount_subTask = empty($formvia_taskcount_subTask) ? '0' : $formvia_taskcount_subTask;
                    
                    // $formvia_taskcount_approval_audit = $this->FormViaFormTaskModel->auditsTaskApprovalList($pend_arg);
                    // $formvia_taskcount_approval_audit = empty($formvia_taskcount_approval_audit) ? '0' : $formvia_taskcount_approval_audit;

                    // $formvia_taskcount_ncApprovals = $this->FormViaFormTaskModel->ncAuditApprovalList($pend_arg);
                    // $formvia_taskcount_ncApprovals = empty($formvia_taskcount_ncApprovals) ? '0' : $formvia_taskcount_ncApprovals;
                    // $value->task_pending_count = (string)(
                    //     $formvia_taskcount_main +
                    //     $formvia_taskcount_sub +
                    //     $formvia_taskcount_secondary +
                    //     $formvia_taskcount_subTask +
                    //     $formvia_taskcount_approval_audit +
                    //     $formvia_taskcount_ncApprovals
                    // );
                    
                    // end

                    // $arg_count = array("user_id"=>$array_arg['user_id'],"module_id"=>$value->module_id,"is_admin"=>0,"task_type"=>"open","taskto"=>"tome");
                    // $value->task_pending = $this->FormViaFormDashboardModel->countApiTask($arg_count);
                    // $value->task_pending = (string)$value->task_pending;
                }*/
                // for module expiry date #vipin@19Feb2024
                $value->is_module_expire = '0';
                // $value->module_expire_msg = '';
                // add isset() in of condition #Maulik@29Mar2024
                if(!empty($value->expiry_date) && (isset($array_arg['is_api']) ?? $array_arg['is_api'] || $user_role > 2)){
                    // commented by maulik#29-03-2024
                    // $is_expire = $this->Sitefunction->CheckExpireDate($value->expiry_date);
                    // if($is_expire){
                    //     $value->is_module_expire = '1';
                    //     $value->module_expire_msg = 'Subscription of this module is expired';
                    // }
                    
                }


                //#Maulik#29Mar2024 Module expiry related api change
                $value->expire_status = 0;
                $value->expire_label = '';
                $value->module_expire_msg = '';
                if(!empty($value->expiry_date) && $array_arg['is_api']):
                    $expireData = $this->checkModuleExpiry($value->expiry_date);
                    if($expireData):
                        $value->expire_label = $expireData['status_label'];
                        $value->expire_status = $expireData['expire_status'];
                        if($expireData['expire_status'] === 2)://Deactivated
                            $value->module_expire_msg = $expireData['module_expire_msg'];
                        endif;
                    endif;
                endif;
                //#end

                //@kiran@27112025#showExpireOnModuleclick - Show dynamic label for show expiry alert on module click
                $value->show_expiry_alert_on_click_message = "";
                if($value->show_expiry_alert_on_click == 1){
                    $expirySoonDynamicName = $this->Sitefunction->dynamicLabelWithDisplay(
                        array(
                            'labelKey' => 'module_expiring_soon',
                            'company_id' => $value->company_id
                        )
                    );
                    $value->show_expiry_alert_on_click_message = $expirySoonDynamicName->label_name ? $expirySoonDynamicName->label_name : "Expiring Soon";
                }
                //end@kiran

                if(isset($array_arg['is_observation']) && $array_arg['is_observation']){

                    $is_observation = $array_arg['is_observation'];

                    $observation_module = array();

                    if($is_observation == "obseravation" || $is_observation == "yes"){
                        $observation_module = array("audit","records","question_audit","tags","mom","form_via_form");
                    }else if($is_observation == "taskbyme" || $is_observation == "tasktome"){
                        $observation_module = array("form_via_form");
                    }
                    
                    if(!empty($observation_module) && is_array($observation_module) &&  in_array($value->module_type, $observation_module) ) {
                        $data[] = $value;
                    }

                }else{
                    $data[] = $value;
                }
            }
            return $data;
        }
        else
        {
            return array();
        }
    }

    //@kiran@16072024 - Display Module mapped user count in new module list
    public function getModuleUsersCount($company_id,$modules){
        $this->db->select('m.module_id, COUNT(u.user_id) AS user_count');
        $this->db->from('modules m');
        $this->db->join('users u', 'FIND_IN_SET(m.module_id, u.user_modules) > 0');
        $this->db->where('u.deleted_at', '0000-00-00 00:00:00');
        $this->db->where('m.deleted_at', '0000-00-00 00:00:00');
        $this->db->where('m.module_status', 0);
        $this->db->where('u.user_status', 0);
        if($modules){
            $this->db->where('m.module_id IN ('.$modules.')');
        }
        $this->db->group_by('m.module_id');
        $this->db->order_by('m.module_id');
        $query = $this->db->get();
        return $query->result();
    }

    // backup @maulik@05022025
    // public function getAssignedModule($array_arg)
    // {
    //     $user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
    //     $user_role = $array_arg['user_role'] ?? $user_role;

    //     if($user_role != 2 && !$array_arg['user_modules']){
    //         return array();//return blank if no modules assigned expect companyadmin
    //     }

    //     // @maulik@02092024 - IT admin should get only those modules which is assigned for admin purpose
    //     if($user_role == 7 && $array_arg['user_admin_modules'])
    //     {
    //         $array_arg['user_modules'] = $array_arg['user_admin_modules'] ? $array_arg['user_admin_modules'] : '';
    //     }
    //     // end@maulik
    //     if($array_arg['user_modules'] && is_string($array_arg['user_modules'])){
    //         $array_arg['user_modules'] = implode(',',array_filter(explode(',',$array_arg['user_modules'])));
    //     }

    //     $is_module_category = 0;
    //     if($array_arg['company_id']){
    //         $moduledepartment_list = $this->SitefunctionIot->get_data_by_id("tbl_department_master","company_id",$array_arg['company_id'],"*",array("deleted_at"=>"0000-00-00 00:00:00"));
    //         if($moduledepartment_list){
    //             $is_module_category = 1;
    //         }

    //     }
    //     $path = site_url()."uploads/module_image/";
        
    //     $sql = "SELECT *, IFNULL(module_bgcolor,'') as module_bgcolor, CASE WHEN module_image !='' THEN CONCAT('".$path."','',module_image) ELSE '' END as module_image 
    //         ,CASE WHEN module_department ='0' THEN 'Others' ELSE (select master_name from tbl_department_master where id = modules.module_department) END as module_category,'".$is_module_category."' as is_module_category,module_department as module_category_id

    //         FROM modules WHERE deleted_at = '0000-00-00 00:00:00' AND module_status = 0";
    //     if(isset($array_arg['module_type']) && $array_arg['module_type'] != ''){
    //         $sql .= " AND module_type = '".$array_arg['module_type']."'";
    //     }

    //     if(isset($array_arg['module_department']) && $array_arg['module_department'] != ''){
    //         $sql .= " AND module_department = '".$array_arg['module_department']."'";
    //     }

    //     if(isset($array_arg['company_id']) && $array_arg['company_id']){
    //         $sql .= " AND company_id = '".$array_arg['company_id']."'";
    //     }else{
    //         $sql .= " AND module_group_id = '".$array_arg['module_group_id']."'";
    //     }

    //     if(!empty($array_arg['search_data'])){
    //         $sql .= " AND module_name LIKE '%".$array_arg['search_data']."%'";
    //     }
        
    //     if(isset($array_arg['user_modules']) && $array_arg['user_modules'] && $user_role !=2){
    //         $user_modules = $array_arg['user_modules'];
    //         if($user_modules){
    //             $sql .= " AND module_id IN (".$user_modules.")"; 
    //         }
    //     }
        
    //     if(isset($array_arg['module_type']) && $array_arg['module_type']){
    //         $sql .= " AND module_type = '".$array_arg['module_type']."'"; 
    //     }
    //     $sql .= " ORDER BY module_sort ASC";

    //     // echo $sql;exit();
    //     $res = $this->db->query($sql);

    //     if ($res->num_rows() > 0)
    //     {
    //         $result = $res->result();
    //         $data = array();
    //         foreach ($result as $key => $value) {

    //             //@mitesh@31072024 - Assign module category name when not assigned from admin.
    //             if ($value->is_module_category == "0") {
    //                 $value->is_module_category = "1";
    //                 if($user_role == 2) {
    //                     $value = $this->attachDepartmentCompanyAdmin($value);
    //                 }
    //                 else {
    //                     $value = $this->attachDepartmentNormalUser($value);
    //                 }
    //             }
    //             /* Dynamic Labels*/
    //             $value->area_label = "Area";
    //             $value->resource_label = "Resource";
    //             /* end */

    //             $value->app_labels = $this->getModuleLabel($value->module_id);

    //           $image_url = $value->module_image;
    //             $exp_img = explode('uploads/module_image/', $image_url);
    //             if($exp_img){
    //                 //$path = "uploads/module_image/".$exp_img[1];
    //                 //@gunjan@11062024-Module image upload path updation for dashboard module images
    //                 $path = IMAGES_UPLOAD_DISPLAY_PATH . $array_arg['company_id'] . '/module-images/'.$exp_img[1];//die;
    //                 if (!file_exists($path)) {
    //                    $value->module_image = site_url()."assets/image_used/module_icons/".$exp_img[1];
    //                 }
    //                 else{
    //                     $value->module_image = site_url().IMAGES_UPLOAD_DISPLAY_PATH . $array_arg['company_id']. '/module-images/'.$exp_img[1];
    //                 }
    //                 //@end
    //             }

    //             $value->task_pending = "0";
    //             $value->task_pending_count = "0";
    //             //code commented by @kiran@24052024-9:57 PM - loading issue
    //             /*if(isset($array_arg['is_api']) && $value->module_type == "form_via_form"){
    //                 $this->load->model('FormViaFormTaskModel');
    //                 $pend_arg = (object) array("module_id"=>$value->module_id,"user_id"=>$array_arg['user_id'],"filter_status"=>1);
    //                 $pend_arg->is_totaltask = 1;
    //                 $formvia_taskcount_main = $this->FormViaFormTaskModel->getMainformTaskListApi($pend_arg);
    //                 $formvia_taskcount_main = empty($formvia_taskcount_main) ? '0':$formvia_taskcount_main;
    //                 $formvia_taskcount_sub = $this->FormViaFormTaskModel->getSubformTaskListApi($pend_arg);
    //                 $formvia_taskcount_sub = empty($formvia_taskcount_sub) ? '0':$formvia_taskcount_sub;
    //                 $value->task_pending = (string)($formvia_taskcount_main + $formvia_taskcount_sub);

    //                 // @maulik @09-05-2024 get count of subaudit secondary audit and approval audit+nc  
    //                 $value->task_pending_count = (string)$this->Sitefunction->getPendingTasksCount($pend_arg);
                    
    //                 // $formvia_taskcount_secondary = $this->FormViaFormTaskModel->getSecondaryTaskListAPI($pend_arg);
    //                 // $formvia_taskcount_secondary = empty($formvia_taskcount_secondary) ? '0' : $formvia_taskcount_secondary;

    //                 // $formvia_taskcount_subTask = $this->FormViaFormTaskModel->getSubTaskListApi($pend_arg);
    //                 // $formvia_taskcount_subTask = empty($formvia_taskcount_subTask) ? '0' : $formvia_taskcount_subTask;
                    
    //                 // $formvia_taskcount_approval_audit = $this->FormViaFormTaskModel->auditsTaskApprovalList($pend_arg);
    //                 // $formvia_taskcount_approval_audit = empty($formvia_taskcount_approval_audit) ? '0' : $formvia_taskcount_approval_audit;

    //                 // $formvia_taskcount_ncApprovals = $this->FormViaFormTaskModel->ncAuditApprovalList($pend_arg);
    //                 // $formvia_taskcount_ncApprovals = empty($formvia_taskcount_ncApprovals) ? '0' : $formvia_taskcount_ncApprovals;
    //                 // $value->task_pending_count = (string)(
    //                 //     $formvia_taskcount_main +
    //                 //     $formvia_taskcount_sub +
    //                 //     $formvia_taskcount_secondary +
    //                 //     $formvia_taskcount_subTask +
    //                 //     $formvia_taskcount_approval_audit +
    //                 //     $formvia_taskcount_ncApprovals
    //                 // );
                    
    //                 // end

    //                 // $arg_count = array("user_id"=>$array_arg['user_id'],"module_id"=>$value->module_id,"is_admin"=>0,"task_type"=>"open","taskto"=>"tome");
    //                 // $value->task_pending = $this->FormViaFormDashboardModel->countApiTask($arg_count);
    //                 // $value->task_pending = (string)$value->task_pending;
    //             }*/
    //             // for module expiry date #vipin@19Feb2024
    //             $value->is_module_expire = '0';
    //             // $value->module_expire_msg = '';
    //             // add isset() in of condition #Maulik@29Mar2024
    //             if(!empty($value->expiry_date) && (isset($array_arg['is_api']) ?? $array_arg['is_api'] || $user_role > 2)){
    //                 // commented by maulik#29-03-2024
    //                 // $is_expire = $this->Sitefunction->CheckExpireDate($value->expiry_date);
    //                 // if($is_expire){
    //                 //     $value->is_module_expire = '1';
    //                 //     $value->module_expire_msg = 'Subscription of this module is expired';
    //                 // }
                    
    //             }


    //             //#Maulik#29Mar2024 Module expiry related api change
    //             $value->expire_status = 0;
    //             $value->expire_label = '';
    //             $value->module_expire_msg = '';
    //             if(!empty($value->expiry_date) && $array_arg['is_api']):
    //                 $expireData = $this->checkModuleExpiry($value->expiry_date);
    //                 if($expireData):
    //                     $value->expire_label = $expireData['status_label'];
    //                     $value->expire_status = $expireData['expire_status'];
    //                     if($expireData['expire_status'] === 2)://Deactivated
    //                         $value->module_expire_msg = $expireData['module_expire_msg'];
    //                     endif;
    //                 endif;
    //             endif;
    //             //#end

    //             if(isset($array_arg['is_observation']) && $array_arg['is_observation']){

    //                 $is_observation = $array_arg['is_observation'];

    //                 $observation_module = array();

    //                 if($is_observation == "obseravation" || $is_observation == "yes"){
    //                     $observation_module = array("audit","records","question_audit","tags","mom","form_via_form");
    //                 }else if($is_observation == "taskbyme" || $is_observation == "tasktome"){
    //                     $observation_module = array("form_via_form");
    //                 }
                    
    //                 if(!empty($observation_module) && is_array($observation_module) &&  in_array($value->module_type, $observation_module) ) {
    //                     $data[] = $value;
    //                 }

    //             }else{
    //                 $data[] = $value;
    //             }
    //         }
    //         return $data;
    //     }
    //     else
    //     {
    //         return array();
    //     }
    // }

    function attachDepartmentCompanyAdmin($value)
    {
        switch ($value->module_type) {
            case 'audit':
                $value->module_category = "Things Connect (iOT powered)";
                $value->module_category_id = "Z";
                break;
                
            case 'form_via_form':
                $value->module_category = "Digital Process";
                $value->module_category_id = "Y";
                break;
                
            case 'ttat':
                $value->module_category = "Truck Trip Around Time";
                $value->module_category_id = "X";
                break;
                
            case 'mom':
                $value->module_category = "MoM";
                $value->module_category_id = "W";
                break;

            case 'facility_reservations':
                $value->module_category = "Facility Reservation System";
                $value->module_category_id = "V";
                break;

            case 'material_management':
                $value->module_category = "Material Management";
                $value->module_category_id = "U";
                break;
                
            case 'man_power_management':
                $value->module_category = "Man Power Management";
                $value->module_category_id = "T";
                break;
                
            case 'things_connect_performance':
                $value->module_category = "Things Connect Performance";
                $value->module_category_id = "S";
                break;
                
            case 'opd':
                $value->module_category = "OPD";
                $value->module_category_id = "R";
                break;
                
            default:
                $value->module_category = "Other";
                $value->module_category_id = "A";
                break;
        }

        return $value;
    }

    function attachDepartmentNormalUser($value)
    {
        switch ($value->module_type) {
            case 'audit':
                $value->module_category = "Things Connect (iOT powered)";
                $value->module_category_id = "Z";
                break;
                
            case 'form_via_form':
                $value->module_category = "Digital Process";
                $value->module_category_id = "Y";
                break;
                
            case 'ttat':
                $value->module_category = "Truck Trip Around Time";
                $value->module_category_id = "X";
                break;
                
            case 'mom':
                $value->module_category = "MoM";
                $value->module_category_id = "W";
                break;

            case 'facility_reservations':
                $value->module_category = "Facility Reservation System";
                $value->module_category_id = "V";
                break;
                
            default:
                $value->module_category = "Other";
                $value->module_category_id = "U";
                break;
        }

        return $value;
    }

    function getModuleListCommaSeperated()
    {
        $query = "SELECT GROUP_CONCAT(module_name) AS modules,GROUP_CONCAT(display_module_name) AS display_module_name FROM module_static where deleted_at = '0000-00-00 00:00:00'";
        $res = $this->db->query($query);
        return $res->row();
    }

    /* Get module list by departmentwise
        Created At: 09Oct2023
        Created By: Vipin
    */

    public function getAssignedModuleDepartmentWise($array_arg)
    {
        $user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
        $user_role = $array_arg['user_role'] ?? $user_role;

        if($user_role != 2 && !$array_arg['user_modules']){
            return array();//return blank if no modules assigned expect companyadmin
        }

        if($array_arg['user_modules'] && is_string($array_arg['user_modules'])){
            $array_arg['user_modules'] = implode(',',array_filter(explode(',',$array_arg['user_modules'])));
        }

        $path = site_url()."uploads/module_image/";
        
        $sql = "SELECT *,CASE WHEN module_image !='' THEN CONCAT('".$path."','',module_image) ELSE '' END as module_image FROM modules WHERE deleted_at = '0000-00-00 00:00:00' AND module_status = 0";
        if(isset($array_arg['module_type']) && $array_arg['module_type'] != ''){
            $sql .= " AND module_type = " . $this->moduleSqlText($array_arg['module_type']);
        }
        if(isset($array_arg['module_department'])){
            $sql .= " AND module_department = " . $this->moduleSqlText($array_arg['module_department']);
        }

        if(isset($array_arg['company_id']) && $array_arg['company_id']){
            $sql .= " AND company_id = " . $this->moduleSqlText($array_arg['company_id']);
        }else{
            $sql .= " AND module_group_id = " . $this->moduleSqlText($array_arg['module_group_id']);
        }

        if(!empty($array_arg['search_data'])){
            $sql .= " AND module_name LIKE " . $this->moduleSqlText('%' . $array_arg['search_data'] . '%');
        }
        
        if(isset($array_arg['user_modules']) && $array_arg['user_modules'] && $user_role !=2){
            $user_modules = $array_arg['user_modules'];
            if($user_modules){
                $sql .= " AND module_id IN (" . $this->moduleSqlIds($user_modules) . ")";
            }
        }
        
        if(isset($array_arg['module_type']) && $array_arg['module_type']){
            $sql .= " AND module_type = " . $this->moduleSqlText($array_arg['module_type']);
        }
        $sql .= " ORDER BY module_sort ASC";

        // echo $sql;exit();
        $res = $this->db->query($sql);

        if ($res->num_rows() > 0)
        {
            $result = $res->result();
            $data = array();
            foreach ($result as $key => $value) {
                
                /* Dynamic Labels*/
                $value->area_label = "Area";
                $value->resource_label = "Resource";
                /* end */

                $value->app_labels = $this->getModuleLabel($value->module_id);

                $image_url = $value->module_image;
                $exp_img = explode('uploads/module_image/', $image_url);
                if($exp_img){
                   // $path = "uploads/module_image/".$exp_img[1];
                    // if (!file_exists($path)) {
                    //     $value->module_image = site_url()."assets/image_used/module_icons/".$exp_img[1];
                    // }
                    //@gunjan@11062024-Module image upload path updation for dashboard module images
                    $path = IMAGES_UPLOAD_DISPLAY_PATH . $array_arg['company_id'] . '/module-images/'.$exp_img[1];//die;
                    if (!file_exists($path)) {
                       $value->module_image = site_url()."assets/image_used/module_icons/".$exp_img[1];
                    }
                    else{
                        $value->module_image = site_url().IMAGES_UPLOAD_DISPLAY_PATH . $array_arg['company_id']. '/module-images/'.$exp_img[1];
                    }
                }

                $value->task_pending = "0";
                if(isset($array_arg['is_api']) && $value->module_type == "form_via_form"){
                    $arg_count = array("user_id"=>$array_arg['user_id'],"module_id"=>$value->module_id,"is_admin"=>0,"task_type"=>"open","taskto"=>"tome");
                    $value->task_pending = $this->FormViaFormDashboardModel->countApiTask($arg_count);
                    $value->task_pending = (string)$value->task_pending;
                }

                // for module expiry date #vipin@19Feb2024
                $value->is_module_expire = '0';
                $value->module_expire_msg = '';
                if(!empty($value->expiry_date) && ( $array_arg['is_api'] || $user_role > 2)){
                    $is_expire = $this->Sitefunction->CheckExpireDate($value->expiry_date);
                    if($is_expire){
                        $value->is_module_expire = '1';
                        $value->module_expire_msg = 'Subscription of this module is expired';
                    }
                    
                }

                if(isset($array_arg['is_observation']) && $array_arg['is_observation']){

                    $is_observation = $array_arg['is_observation'];

                    $observation_module = array();

                    if($is_observation == "obseravation" || $is_observation == "yes"){
                        $observation_module = array("audit","records","question_audit","tags","mom","form_via_form");
                    }else if($is_observation == "taskbyme" || $is_observation == "tasktome"){
                        $observation_module = array("form_via_form");
                    }
                    
                    if(in_array($value->module_type, $observation_module) ) {
                        $data[] = $value;
                    }

                }else{
                    $data[] = $value;
                }
            }
            return $data;
        }
        else
        {
            return array();
        }
    }
    public function getModuleLabel($module_id){
        $module_id = (int) $module_id;
        $res = $this->db->query("SELECT q.label_key,(CASE WHEN q.label_name != '' THEN q.label_name ELSE q.label END) AS label_name , (CASE WHEN q.is_module_display is not null THEN q.is_module_display ELSE q.is_display END) AS is_display FROM(SELECT ap.id,(SELECT md.label FROM app_label_modulewise AS md WHERE md.applabel_id = ap.id AND md.module_id = ".$module_id.") AS label_name,(SELECT md.is_display FROM app_label_modulewise AS md WHERE md.applabel_id = ap.id AND md.module_id = ".$module_id.") AS is_module_display,ap.is_display,ap.label,ap.label_key FROM app_labels AS ap) AS q");
        $result = $res->num_rows() > 0 ? $res->result_array() : array();
        if(!empty($result)){
            foreach ($result as $key => $value) {
                $data[$value['label_key']]= $value['label_name'];
                $key = 'is_'.$value['label_key'];
                $data[$key]= $value['is_display']; 
            }
            return $data;
            // print_r($result);
            // return (object) array_column($result, 'label_name', 'label_key');
        }else{
            return array();
        }
    }

    public function getmoduleStatic($search_text = ""){
        $this->db->select("ms.*");
        $this->db->from("module_static as ms");
        $this->db->join("modules as md","md.module_type = ms.module_name");
        $this->db->where("ms.deleted_at","0000-00-00 00:00:00");
        $this->db->where("md.deleted_at","0000-00-00 00:00:00");
        if(!empty($search_text)){
            $this->db->like('md.module_name', $search_text);
        }
        $this->db->group_by("ms.ms_id");
        $res = $this->db->get();
        // echo $this->db->last_query();exit();
        if ($res->num_rows() > 0){
            return $res->result();
        }
        else{
            return array();
        }    
    }
    public function getModulePlantWiseName()
    {   
        $company_id = $this->session->userdata('company_data')['company_id'];
        $site_id = $this->session->userdata("is_user_logged_in")['SITE_ID'];
        $plant_id = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
        $user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];

        if($user_role == 4){
            $this->db->where('plant_id IN (SELECT plant_id from plants WHERE site_id  = "'.$SITE_ID.'")');
        }else if($user_role == 5){
            $this->db->where('plant_id',$PLANT_ID);
        }else{
            $this->db->where('plant_id IN (SELECT plant_id from plants WHERE site_id IN (SELECT site_id FROM sites WHERE company_id = "'.$company_id.'"))');
        }

        $res = $this->db->get("module_plantwise");
        
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return array();
        }    
    }

    public function getAssignedModuleDash($company_id)
    {        
        $res = $this->db->query("SELECT * FROM modules WHERE module_id IN (SELECT module_id FROM module_assigned WHERE company_id = '".$company_id."')  AND deleted_at = '0000-00-00 00:00:00' ORDER BY module_id DESC");

        if ($res->num_rows() > 0)
        {
            $result = $res->result();
            return $result;
        }
        else
        {
            return array();
        }
    }

    public function checkValueAlreadyExitsModulePlantWise($table, $fieldname, $id,$plant_id,$fieldname2,$id2)
    {
        $this->db->where($fieldname, $id);
        $this->db->where('plant_id', $plant_id);
        if($fieldname2 !=null && $id2 !=null){
            $this->db->where($fieldname2."!=", $id2);
        }
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $res = $this->db->get($table)->row();
        return $res;
    }

    public function getModuleIdWiseData($mp_id)
    {
        $this->db->select('mp.*,pl.plant_id,pl.site_id');
        $this->db->from("module_plantwise"." mp");
        $this->db->join("plants pl", 'pl.plant_id = mp.plant_id');
        $this->db->where("mp.deleted_at","0000-00-00 00:00:00");
        $this->db->where("mp.mp_id",$mp_id);
        $res = $this->db->get("module_plantwise");
        
        if ($res->num_rows() > 0)
        {
            return $res->row();
        }
        else
        {
            return false;
        }
    }

    public function getModulePrefixIdWiseData($id)
    {
        $this->db->select('*');
        $this->db->where("id",$id);
        $res = $this->db->get("module_prefix");
        
        if ($res->num_rows() > 0)
        {
            return $res->row();
        }
        else
        {
            return false;
        }
    }

    public function checkPrefixAlreadyExitsForModule($table, $fieldname, $id)
    {
        $this->db->where($fieldname, $id);
        $this->db->where("deleted_at IS NULL");
        $res = $this->db->get($table)->row();
        return $res;
    }

    public function getModuleWisePrefixList($company_id)
    {
        $res = $this->db->query("SELECT GROUP_CONCAT(module_id) as id FROM modules WHERE module_id IN (SELECT module_id FROM module_assigned WHERE company_id = '".$company_id."')  AND deleted_at = '0000-00-00 00:00:00'")->row();
     
        if($res->id){
            $this->db->select('*');
            $this->db->where_in("module_id",explode(',',$res->id));
            $res = $this->db->get("module_prefix");
            if ($res->num_rows() > 0)
            {
                $result = $res->result();
                return $result;
            }else
            {
                return array();
            }    
        }
        else
        {
            return array();
        }
    }

    public function getModulesFromGroupIds($array_arg)
    {
        $this->db->where_in("module_group_id",$array_arg['id']);
        $res = $this->db->get("modules");
        
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return array();
        } 
    }

    public function getModulesFromGroupIdsMenu($array_arg)
    {
        //$labelfor = array('audit','tags');      //remove this
        $this->db->where_in("module_group_id",$array_arg['id']);
        //$this->db->where_in("module_type",$labelfor);        //remove this
        $res = $this->db->get("modules");
        
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return array();
        }
    }

    public function getMenuFromModule($array_arg)
    {
        $this->db->where("module_id",$array_arg['module_id']);
        $res = $this->db->get("menu_labels");
        
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return array();
        } 
    }

    public function getModulesFromCompanyIds($array_arg)
    {
        $this->db->where_in("company_id",$array_arg['id']); 
        $this->db->where("module_status",0);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        if(isset($array_arg['module_type']) && $array_arg['module_type']){
            $this->db->where("module_type",$array_arg['module_type']);
        }
        $this->db->order_by("created_at",'DESC');
        $res = $this->db->get("modules");
        
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return array();
        } 
    } 






     public function getCompanyListFromUsersRole()
     {
        //$this->db->where("user_role",$array_arg['user_role']);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->order_by("created_at",'DESC');
        $res = $this->db->get("companies");
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return array();
        } 
     }

    

    public function getModulesForCompanyAdmin($array_arg)
    {
        $user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
        $this->db->where_in("company_id",$array_arg['id']);
        //$this->db->where("module_status",0);
        if($user_role == 5) {
            if($array_arg['user_modules'] == ''){
                return array();        
            }
            $this->db->where_in("module_id",explode(',', $array_arg['user_modules']));
        }
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->order_by("created_at",'DESC');
        $res = $this->db->get("modules");
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return array();
        } 
    }

    public function getUserListModules($company_id){
        // @maulik@10022025 - add user_status = 0 check so that only active user will be show in list
        $res = $this->db->query("SELECT CONCAT(firstname,' ',lastname) as name,user_id,user_type,user_modules FROM users where company_id = '".$company_id."' AND (user_role > 2 AND user_role !=4) AND user_status = 0 AND deleted_at = '0000-00-00 00:00:00'");
        if($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }

    //Added by bhavesh
    public function getSelectedUserFromModules($array_arg){
        $this->db->select("*, CONCAT(firstname,' ',lastname) as name");
        $this->db->where("company_id",$array_arg['company_id']);
        $this->db->where("FIND_IN_SET('".$array_arg['module_id']."', `user_modules`)");
        $this->db->where("user_status",0);
        $this->db->where("user_role >",2);
        $this->db->where("user_role !=",4);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->order_by("firstname",'ASC');
        $res = $this->db->get("users");
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            $this->db->select("*, CONCAT(firstname,' ',lastname) as name");
            $this->db->where("company_id",$array_arg['company_id']);
            $this->db->where("user_status",0);
            $this->db->where("user_role >",2);
            $this->db->where("user_role !=",4);
            $this->db->where("deleted_at","0000-00-00 00:00:00");
            $this->db->order_by("firstname",'ASC');
            $result = $this->db->get("users");
            if ($result->num_rows() > 0)
            {
                return $result->result();
            }
            else
            {
                return array();
            }
        }   
    }
    //added by vipin
    public function getSelectedUserInModules($array_arg){

        $this->db->select("group_concat(CONCAT(firstname,' ',lastname)) as name");
        // $this->db->where("company_id",$array_arg['company_id']);
        $this->db->where("FIND_IN_SET('".$array_arg['module_id']."', `user_modules`)");
        $this->db->where("user_role >",2);
        $this->db->where("user_role !=",4);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->order_by("firstname",'ASC');
        $res = $this->db->get("users");
        if ($res->num_rows() > 0)
        {
            return $res->row();
        }
        else
        {
          
            return array();
            
        }   
    }
    public function subFormListModuleWise($module_id = 0){
        $sql = "SELECT fvf.fvf_sub_form_id,fvf.fvf_main_form_id,fvf.fvf_sub_form_name FROM form_via_form_sub_forms as fvf join form_via_form_sub_audits as fa on fa.fvf_sub_form_id = fvf.fvf_sub_form_id where fvf.module_id = ".$module_id." and fvf.deleted_at = '0000-00-00 00:00:00' group by fvf.fvf_sub_form_id;";
        $result = $this->db->query($sql);
        if($result->num_rows() > 0){
            return $result->result();
        }else{
            return false;
        }
    }
    public function checkModuleSubForm($module_id = 0,$fvf_sub_form_id = 0,$reporttype = "submitted")
    {
        $sql = "SELECT * FROM dashboard_div_reports_subforms where fvf_sub_form_id = ".$fvf_sub_form_id." and module_id = ".$module_id." and report_type = '".$reporttype."';";

        $result = $this->db->query($sql);
        if($result->num_rows() > 0){
            return $result->row();
        }else{
            return false;
        }
    }
    public function getSubFormLabel($module_id = 0,$report_type = "submitted"){
        $sql = "SELECT fvf.fvf_main_form_id,lb.*,fvf.fvf_sub_form_name FROM dashboard_div_reports_subforms as lb join form_via_form_sub_forms as fvf on fvf.fvf_sub_form_id = lb.fvf_sub_form_id  where lb.module_id = ".$module_id." and fvf.deleted_at = '0000-00-00 00:00:00' and lb.report_type = '".$report_type."';";
        $result = $this->db->query($sql);
        if($result->num_rows() > 0){
            return $result->result();
        }else{
            return false;
        }
    }
    public function auditSubFormList($module_id,$company_id){
        $this->db->select("sf.*");
        $this->db->from("form_via_form_sub_forms as sf");
        $this->db->join("form_via_form_sub_audits as ad","ad.fvf_sub_form_id = sf.fvf_sub_form_id");
        $this->db->where("sf.module_id",$module_id);
        $this->db->where("sf.company_id",$company_id);
        $this->db->where("sf.deleted_at","0000-00-00 00:00:00");
        $this->db->where("ad.deleted_at","0000-00-00 00:00:00");
        $this->db->group_by("sf.fvf_sub_form_id");
        $res = $this->db->get();
        if($res->num_rows() > 0){
            return $res->result();
        }else{
            return false;
        }
    }
    public function notAuditSubFormList($module_id,$company_id){
        $this->db->select("sf.*");
        $this->db->from("form_via_form_sub_forms as sf");
        $this->db->where("sf.module_id",$module_id);
        $this->db->where("sf.company_id",$company_id);
        $this->db->where("sf.deleted_at","0000-00-00 00:00:00");
        $this->db->where("sf.fvf_sub_form_id not in(select fvf_sub_form_id from form_via_form_sub_audits where deleted_at = '0000-00-00 00:00:00')");
        $this->db->group_by("sf.fvf_sub_form_id");
        $res = $this->db->get();
        if($res->num_rows() > 0){
            return $res->result();
        }else{
            return false;
        }
    }
    public function getSubFormNotSubmittedLabel($module_id = 0){
        $sql = "SELECT fvf.fvf_main_form_id,lb.*,fvf.fvf_sub_form_name FROM dashboard_div_reports_subforms as lb join form_via_form_sub_forms as fvf on fvf.fvf_sub_form_id = lb.fvf_sub_form_id  where lb.module_id = ".$module_id." and fvf.deleted_at = '0000-00-00 00:00:00' and lb.report_type = 'notsubmitted';";
        $result = $this->db->query($sql);
        if($result->num_rows() > 0){
            return $result->result();
        }else{
            return false;
        }
    }
    public function getAnkTagLabel($resuource_id = 0,$module_id = 0){
        $this->db->select("lb.*,tg.parameter_name,tg.tag_classification");
        $this->db->from("ank_tags_label lb");
        $this->db->join("ank_tags tg","tg.tag_id = lb.tag_id");
        $this->db->where("lb.resource_id",$resuource_id);
        $this->db->where("lb.module_id",$module_id);
        $this->db->where("lb.deleted_at",'0000-00-00 00:00:00');
        $result = $this->db->get();
        // echo $this->db->last_query();exit;
        if($result->num_rows() > 0){
            return $result->result();
        }else{
            return false;
        }
    }
    public function getTagListResourceWise($resuource_id = 0){
        $this->db->where("resource_id",$resuource_id);
        $this->db->where("(parameter_name = 'counter' or parameter_name = 'analog') ");
        // $this->db->where("(parameter_name = 'counter' or parameter_name = 'analog' or parameter_name = 'boolean') ");
        $this->db->where("(tag_classification = 'Manual' or tag_classification = 'Sensor')");
        $this->db->where("deleted_at",'0000-00-00 00:00:00');
        $result = $this->db->get("ank_tags");
        // echo $this->db->last_query();exit();
        if($result->num_rows() > 0){
            return $result->result();
        }else{
            return false;
        }
    }
    public function getTagListAllType($resuource_id = 0,$tag_classification = true){
        $this->db->where("resource_id",$resuource_id);
        $this->db->where("(parameter_name = 'counter' or parameter_name = 'analog' or parameter_name = 'boolean') ");
        // $this->db->where("(parameter_name = 'counter' or parameter_name = 'analog' or parameter_name = 'boolean') ");
        if($tag_classification == true){
            $this->db->where("(tag_classification = 'Manual' or tag_classification = 'Sensor' or tag_classification is null )");
        }
        $this->db->where("deleted_at",'0000-00-00 00:00:00');
        $result = $this->db->get("ank_tags");
        // echo $this->db->last_query();exit();
        if($result->num_rows() > 0){
            return $result->result();
        }else{
            return false;
        }
    }
    public function iotDashboardLabel($resuource_id = 0,$order_by = '',$tag_id = 0){
        $sql = "select ank.mobile_view,ank.is_live,ank.label_limit_max,tag.tag_id,tag.tag_type,tag.resource_id,tag.parameter_name,tag.tag_classification,ank.label_id,ank.default_label,ank.tag_dashboard,ank.tag_dashboard_status,ank.tag_label,ank.tag_label_status,ank.tag_avg,ank.tag_avg_status,ank.tag_max,ank.tag_max_status,ank.tag_min,ank.tag_min_status,ank.order,ank.tag_link,ank.status,ank.topfill,ank.isalarm,ank.label_limit,ank.uppar_limit,ank.lowar_limit,ank.group_id,ank.tags,ank.kpi_resize from ank_tags as tag left join ank_tags_label as ank on ank.tag_id = tag.tag_id where tag.deleted_at = '0000-00-00 00:00:00' and tag.resource_id = ".$resuource_id." and (tag.parameter_name = 'counter' or tag.parameter_name = 'analog' or tag.parameter_name = 'boolean') and (tag.tag_classification = 'Manual' or tag.tag_classification = 'Sensor')";
        if(!empty($tag_id) && $tag_id > 0 ){
            $sql .= " and tag.tag_id = ".$tag_id;
        }
        if($order_by != ''){
            $sql .= " and ank.status = '1' order by ank.order ".$order_by;
        }
        // echo $sql;exit();
        $result = $this->db->query($sql);
        if($result->num_rows() > 0){
            return $result->result();
        }else{
            return false;
        }
    }
    public function iotGraphDashboardLabel($resuource_id = 0,$order_by = "",$tag_id = 0){
        $sql = "select ank.mobile_view,ank.is_live,ank.group_id,tag.tag_id,tag.tag_type,tag.resource_id,tag.parameter_name,tag.tag_classification,ank.label_id,ank.label_id,ank.default_label,ank.graph_trend_label,ank.graph_trend_label_status,ank.graph_trend_label_second,ank.graph_trend_label_second_status,ank.graph_order,ank.tag_link,ank.status from ank_tags as tag left join ank_tags_graph_label as ank on ank.tag_id = tag.tag_id where tag.deleted_at = '0000-00-00 00:00:00' and tag.resource_id = ".$resuource_id." and (tag.parameter_name = 'counter' or tag.parameter_name = 'analog') and (tag.tag_classification = 'Manual' or tag.tag_classification = 'Sensor')";
        if(!empty($tag_id) && $tag_id > 0 ){
            $sql .= " and tag.tag_id = ".$tag_id;
        }
        if($order_by != ''){
            $sql .= " and ank.status = '1' order by ank.graph_order ".$order_by;
        }
        // echo $sql;exit();
        $result = $this->db->query($sql);
        if($result->num_rows() > 0){
            return $result->result();
        }else{
            return false;
        }
    }
    public function getBooleanTag($resuource_id = 0){
        $this->db->where("resource_id",$resuource_id);
        $this->db->where("parameter_name","boolean");
        $this->db->where("(tag_classification = 'Manual' or tag_classification = 'Sensor')");
        $this->db->where("deleted_at",'0000-00-00 00:00:00');
        $result = $this->db->get("ank_tags");
        if($result->num_rows() > 0){
            return $result->result();
        }else{
            return false;
        }
    }
    public function getGraphLabel($resuource_id = 0,$module_id = 0){
        $this->db->select("ank.*,tg.parameter_name,tg.tag_classification");
        $this->db->from("ank_tags_graph_label as ank");
        $this->db->join("ank_tags as tg","tg.tag_id = ank.tag_id");
        $this->db->where("ank.resource_id",$resuource_id);
        $this->db->where("ank.module_id",$module_id);
        $this->db->where("ank.deleted_at","0000-00-00 00:00:00");
        $res = $this->db->get();
        // echo $this->db->last_query();exit();
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return false;
        }   
    }
    public function iotDashboardResourceTopFillParameters($array_arg) {
        $this->db->select("lb.*,ank.tag_type as default_label,ank.parameter_name");
        $this->db->join("ank_tags as ank","ank.tag_id = lb.tag_id");
        $this->db->where("lb.resource_id",$array_arg['resource_id']);
        $this->db->where("lb.topfill","1");
        $this->db->where("lb.deleted_at","0000-00-00 00:00:00");
        $res = $this->db->get("ank_tags_label as lb");
        // echo $this->db->last_query();exit();
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return array();
        }   
    }
    public function getGroupChartList($module_id = 0,$resource_id = 0){
        $this->db->where("module_id",$module_id);
        $this->db->where("resource_id",$resource_id);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $res = $this->db->get("ank_tag_chart");
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return array();
        }   
    }
    public function getMachinePlannedHR($module_id = 0,$label_id = 0, $hr_val = 0){
        $this->db->where("module_id",$module_id);
        $this->db->where("tag_id",$label_id);
        if($hr_val != 'N/A'){
            $this->db->where("total_hours",$hr_val);
        }
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->order_by("hours_id","desc");
        // $this->db->limit(1);
        $res = $this->db->get("machine_planned_hours");
        if ($res->num_rows() > 0)
        {
            return $res->row();
        }
        else
        {
            return array();
        }   
    }
    public function getLabelList($module_id = 0,$resource_id = 0){
        $this->db->where("module_id",$module_id);
        $this->db->where("resource_id",$resource_id);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->order_by("id","asc");
        $res = $this->db->get("tbl_ank_tags_label");
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }   
    }
    public function getModuleUserList($module_id = 0,$report_type = ""){
        $this->db->where("module_id",$module_id);
        $this->db->where("report_type",$report_type);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->order_by("id","asc");
        $res = $this->db->get("tbl_module_report_users");
        if ($res->num_rows() > 0){
            return $res->row();
        }else{
            return array();
        }   
    }

    public function getModuleResourceList($module_id,$company_id) {
        $res = $this->db->query("SELECT la.*, m.module_id FROM machine_maps m left join locations as la on m.location_id = la.location_id where m.module_id = ".$module_id." AND la.company_id = ".$company_id." and la.location_status = '1' and la.compatibility_status = '1' AND la.planning_required_status = 1 and m.deleted_at = '0000-00-00 00:00:00' and la.deleted_at = '0000-00-00 00:00:00' order by la.created_at asc ");
        // echo $this->db->last_query();exit();
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return array();
        }
    }
    public function getModuleResourceListNew($module_id,$selectedID = '') {
        $sql = "";
        if($selectedID != ''){
            $sql = "AND la.location_id IN(".$selectedID.")";
        }
        $res = $this->db->query("SELECT la.location_id,la.location_name, m.module_id FROM machine_maps m left join locations as la on m.location_id = la.location_id where m.module_id = ".$module_id." ".$sql." and la.location_status = '1' and la.report_status = '1' and (la.compatibility_status = '1' || la.batch_compatible = '1') and m.deleted_at = '0000-00-00 00:00:00' and la.deleted_at = '0000-00-00 00:00:00' GROUP BY la.location_id order by la.created_at asc ");
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return array();
        }
    }
    public function getOnChangeActiveLocation($module_id){
        $user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
        $user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        if($user_role == 3){
            $res = $this->db->query("SELECT la.location_id,la.location_name, m.module_id FROM machine_maps m left join locations as la on m.location_id = la.location_id join users as u on FIND_IN_SET(la.location_id, u.user_resources) where m.module_id = ".$module_id." and la.location_status = '1' and la.on_change_status = '1' and la.compatibility_status = '1' and m.deleted_at = '0000-00-00 00:00:00' and la.deleted_at = '0000-00-00 00:00:00' and u.user_id = ".$user_id." order by la.created_at asc ");
        }else{
            $res = $this->db->query("SELECT la.location_id,la.location_name, m.module_id FROM machine_maps m left join locations as la on m.location_id = la.location_id where m.module_id = ".$module_id." and la.location_status = '1' and la.on_change_status = '1' and la.compatibility_status = '1' and m.deleted_at = '0000-00-00 00:00:00' and la.deleted_at = '0000-00-00 00:00:00' order by la.created_at asc ");
        }
        // echo $this->db->last_query();exit();
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return array();
        }
    }
    public function getMappedResources($module_id) {
        $res = $this->db->query("SELECT la.location_id,la.location_name, m.module_id,tg.tag_id FROM machine_maps m left join locations as la on m.location_id = la.location_id left join ank_tags as tg on tg.resource_id = la.location_id where m.module_id = ".$module_id." and tg.tag_type = 'Machine OFF' and la.location_status = '1' and la.compatibility_status = '1' and m.deleted_at = '0000-00-00 00:00:00' and la.deleted_at = '0000-00-00 00:00:00' order by la.created_at asc ");
        // echo $this->db->last_query();exit();
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return array();
        }
    }
    public function getUserReportList($user_id){
        $this->db->select("*");
        $this->db->where("FIND_IN_SET('".$user_id."', `users_ids`)");
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $res = $this->db->get("tbl_module_report_users");
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }   
    }
    public function getMainFormListModuleWise($module_id = 0){
        $this->db->where("module_id",$module_id);
        $this->db->where("fvf_main_form_id in(select fvf_main_form_id from form_via_form_main_audits)");
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $res = $this->db->get("form_via_form_main_forms");
        // echo $this->db->last_query();exit();
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return false;
        }   
    }
    public function getMainFormQue($fvf_main_form_id = 0,$que_type = "Dropdown"){
        $this->db->where("fvf_main_form_id",$fvf_main_form_id);
        if($que_type == 'Number'){
            $this->db->where("(fvf_main_field_type = 'Number' OR fvf_main_field_type = 'Textbox' )");
        }else{
            $this->db->where("fvf_main_field_type",$que_type);
        }
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $res = $this->db->get("form_via_form_main_fields");
        // echo $this->db->last_query();exit();
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return false;
        }   
    }
    public function getSubFormQue($fvf_sub_form_id = 0, $subFormQueType = "Dropdown"){
        $this->db->where("fvf_sub_form_id",$fvf_sub_form_id);
        if($subFormQueType == 'Number'){
            $this->db->where("(fvf_sub_field_type = 'Number' OR fvf_sub_field_type = 'Textbox')");
        }else{
            $this->db->where("fvf_sub_field_type",$subFormQueType);
        }
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $res = $this->db->get("form_via_form_sub_fields");
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return false;
        }   
    }
    public function getMainFormWiseSubForm($fvf_main_form_id = 0){
        $this->db->where("fvf_main_form_id",$fvf_main_form_id);
        // $this->db->where("fvf_main_field_type","Dropdown");
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $res = $this->db->get("form_via_form_sub_forms");
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return false;
        }   
    }
    public function getFormQueOption($fvf_main_field_id = 0){
        // $this->db->where("fvf_main_form_id",$fvf_main_form_id);
        $this->db->where("fvf_main_field_id",$fvf_main_field_id);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $res = $this->db->get("form_via_form_main_field_options");
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return false;
        }   
    }
    public function getSubFormQueOption($fvf_sub_field_id = 0){
        // $this->db->where("fvf_main_form_id",$fvf_main_form_id);
        $this->db->where("fvf_sub_field_id",$fvf_sub_field_id);
        // $this->db->where("deleted_at","0000-00-00 00:00:00");
        $res = $this->db->get("form_via_form_sub_field_options");
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return false;
        }   
    }
    public function getTagListDatatypewise($resource_id = 0, $tag_type = "boolean"){
        $this->db->where("resource_id",$resource_id);
        $this->db->where("parameter_name",$tag_type);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $res = $this->db->get("ank_tags");
        // echo $this->db->last_query();exit();
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return false;
        }   
    }
    public function getAllTagListResourceWise($resource_id = 0){
        $this->db->where("resource_id",$resource_id);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $res = $this->db->get("ank_tags");
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return false;
        }   
    }
    public function tagStatusBlikList($resource_id = 0, $module_id = 0){
        $this->db->where("resource_id",$resource_id);
        $this->db->where("module_id",$module_id);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $res = $this->db->get("tbl_tag_status_blink");
        if ($res->num_rows() > 0){
            return $res->row();
        }else{
            return false;
        }   
    }
    public function newTagList($resource_id = 0){
        $this->db->where("resource_id",$resource_id);
        $this->db->where("(parameter_name = 'boolean' OR parameter_name = 'counter')");
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $res = $this->db->get("ank_tags");
        // echo $this->db->last_query();exit();
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return false;
        }   
    }
    public function tagListCounterAnalog($resource_id = 0){
        $this->db->where("resource_id",$resource_id);
        $this->db->where("(parameter_name = 'analog' OR parameter_name = 'counter')");
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $res = $this->db->get("ank_tags");
        // echo $this->db->last_query();exit();
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return false;
        }   
    }
    public function getOptionLabels($module_id = 0, $tag_type = "mainform"){
        $this->db->where("module_id",$module_id);
        $this->db->where("kpi_type",$tag_type);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $res = $this->db->get("tbl_option_kpi_label");
        // echo $this->db->last_query();exit();
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return false;
        }   
    }
    public function getMainFromKpi($module_id = 0, $tag_type = "mainform"){
        $this->db->where("module_id",$module_id);
        $this->db->where("kpi_type",$tag_type);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $res = $this->db->get("tbl_form_via_form_main_fields_kpi");
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return false;
        }   
    }
    public function getSPCReport($resource_id = 0, $type = "kpi"){
        $this->db->where("resource_id",$resource_id);
        $this->db->where("report_type",$type);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $res = $this->db->get("tbl_spc_report_label");
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return false;
        }   
    }
    public function checkModuleMap($module_id = 0, $resuource_id = 0)
    {
        $this->db->where("location_id",$resuource_id);
        $this->db->where("module_id",$module_id);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $res = $this->db->get("machine_maps");
        if ($res->num_rows() > 0){
            return $res->row();
        }else{
            return false;
        }   
    }
    /*Nilesh Work*/
    public function get_data_by_id($table_name = '', $column_name = '', $column_value = '', $data = '*', $condition_array = array(), $order_by = '', $sort_by = 'ASC', $limit = '', $result = 'array')
    {
        // $tablename = 'table_'.$table_name;
        $this->db->select($data);
        $this->db->from($table_name);
        if($column_name != '' && $column_value != ''){
            $this->db->where($column_name, $column_value);
            $this->db->where("deleted_at","0000-00-00 00:00:00");
        }
        if (!empty($condition_array)) {
            $this->db->where($condition_array);
        }
        if ($order_by != '' && $sort_by != '') {
            $this->db->order_by($order_by, $sort_by);
        }else{
            $this->db->order_by('created_at','DESC');
        }
        if (!empty($limit))
            $this->db->limit($limit);
        if ($result == 'row') {
            return $this->db->get()->row();
        } elseif ($result == "number") {
            return $this->db->get()->num_rows();
        } else {
            return $this->db->get()->result();
        }
    }
    public function getAnkTagListResourcesWise($resource_ids){
        $this->db->select("*");
        $this->db->from("ank_tags");
        $this->db->where_in("resource_id",$resource_ids);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $res = $this->db->get();
        if($res->num_rows() > 0){
            return $res->result();
        }else{
            return false;
        }
    }

    public function getdashboardTagValue($resource_id){
        $this->db->select("*");
        $this->db->from("top_dashboard");
        $this->db->where("resource_id",$resource_id);
        $this->db->where("status","0");
        $res = $this->db->get();
        if($res->num_rows() > 0){
            return $res->result();
        }else{
            return false;
        }
    }
    public function getKPILabelList($module_id,$label_id){
        $this->db->select("dl.*");
        $this->db->from("dashboard_div_reports as dl");
        $this->db->where("dl.module_id",$module_id);
        $this->db->where("dl.div_id",$label_id);
        $res = $this->db->get();
        if($res->num_rows() > 0){
            return $res->row();
        }else{
            return false;
        }
    }

    public function getMomLabelList($module_id,$label_type = "kpi"){
        $this->db->select("ml.*,tl.id as edit_id,tl.label_id,tl.label_disp_name,tl.label_order,tl.label_status as edit_status");
        $this->db->from("tbl_mom_default_label as ml");
        $this->db->join("tbl_mom_label_list as tl","tl.label_id = ml.id","left");
        $this->db->where("ml.label_type",$label_type);
        $this->db->where("ml.label_status","1");
        $this->db->where("(tl.module_id = ".$module_id." or tl.module_id is null)");
        $this->db->where("ml.deleted_at","0000-00-00 00:00:00");
        $res = $this->db->get();
        if($res->num_rows() > 0){
            return $res->result();
        }else{
            return false;
        }
    }
    public function getResourceListModuleWise($module_id){
        
        $res = $this->db->query("select ml.location_id,ml.location_name from machine_maps as mmp join locations as ml on ml.location_id = mmp.location_id where mmp.module_id in (".$module_id.") and ml.location_status = '1' and ml.deleted_at = '0000-00-00 00:00:00' and mmp.deleted_at = '0000-00-00 00:00:00' group by ml.location_id order by ml.location_id asc;");
        if($res->num_rows() > 0){
            return $res->result();
        }else{
            return false;
        }
    }
    public function getGlobalTagsList($module_id,$company_id){
        $this->db->select("*");
        $this->db->from("global_tags");
        $this->db->where("company_id",$company_id);
        $this->db->where("FIND_IN_SET('".$module_id."', module_id)");
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $res = $this->db->get();
        if($res->num_rows() > 0){
            return $res->result();
        }else{
            return false;
        }
    }
    /*end*/
    
    public function checkSelectedTabPage($module_data){

        $user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
        $userDepartment = $this->session->userdata("is_user_logged_in")['department'];

        if($module_data->selected_tabweb_id == 1){//Activity
            $url = site_url().'admin/web/formviaform/main/auditedforms';
        }else if($module_data->selected_tabweb_id == 2){//Insights
            $url = site_url().'admin/dashboard/form_via_form?module_id='.$module_data->module_id;
        }else if($module_data->selected_tabweb_id == 3){//Forms
            $url = site_url().'admin/web/formviaform/main/formlist';
            if($module_data->module_type == 'facility_reservations'):
                $url = site_url()."admin/facilities/web/facilities";
            endif;
        }else if($module_data->selected_tabweb_id == 4){//Task to me
            $url = site_url().'admin/web/formviaform/tasktome/nc-list';
        }else if($module_data->selected_tabweb_id == 5){//Calendar
            $url = site_url().'admin/web/formviaform/schedule';
            if($module_data->module_type == 'facility_reservations'):
                $url = site_url()."admin/facilities/web/reservations/calendar-view";
            endif;
        }else if($module_data->selected_tabweb_id == 6){//Scan Number
            $url = site_url().'admin/web/formviaform/main/scan-unique-number';
        }else if($module_data->selected_tabweb_id == 7 && $module_data->module_type == 'facility_reservations' && $user_role == 5){
            $url = site_url().'admin/facilities/reports/form-report/forms';
        }else{
            $url = site_url().'admin/dashboard/form_via_form?module_id='.$module_data->module_id;
            if($module_data->module_type == 'facility_reservations'):
                $url = site_url()."admin/facilities/web/reservations/calendar-view";
            endif;
        }

        //@mitesh@13032026
        if($_SERVER['HTTP_HOST'] == HERO_URL)
        {
            if($userDepartment == "HMCL")
            {
                $url = site_url().'admin/dashboard/form_via_form?module_id='.$module_data->module_id;
            }
            else if($userDepartment == "SCP")
            {
                //@mitesh@06062026#WorkflowURL - Workflow URL for SCP department - Code commented on 06062026
                // $isModuleAdmin = $this->UrlAccessModel->isModuleAssigned(["module_id" => $module_data->module_id]);
                // if ($isModuleAdmin) {
                //     $url = site_url() . "admin/formviaform/gui/flow";
                // } else {
                //     $url = site_url() . "admin/web/formviaform/main/formlist";
                // }

                //@mitesh@06062026#WorkflowURL - Workflow URL for SCP department
                $url = site_url().'admin/dashboard/form_via_form?module_id='.$module_data->module_id;
            }
        }

        return $url;
    }
    public function counter_analog_list($location_id){
        $this->db->select("tag_id,tag_type");
        $this->db->from("ank_tags");
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->where("resource_id",$location_id);
        $this->db->where("(parameter_name = 'counter' || parameter_name = 'analog')");
        $this->db->order_by("tag_id","DESC");
        $res = $this->db->get();
        return $res->num_rows() > 0 ? $res->result() : array();
    }
    public function get_iot_report_list($module_id){
        $this->db->select("*");
        $this->db->from("tbl_iot_report_list");
        $this->db->where("(module_type = 'things_connect_performance' || module_type = 'audit')");
        $this->db->where("report_status","1");
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->order_by("id","ASC");
        $res = $this->db->get();
        return $res->num_rows() > 0 ? $res->result() : array();
    }

    // Nilesh 06/04/2023
    public function audit_dashboard_list($module_id = 0){
        $this->db->select("dl.id AS dashboard_leble_id,db.dashboard_id,dl.dashboard_disp_name AS dashboard_name,db.dashboard_name AS static_name,db.dashboard_url,dl.dashboard_color AS background_color,dl.dashboard_order");
        $this->db->from("tbl_things_connect_dashboard_labels AS dl");
        $this->db->join("tbl_things_connect_dashboard_list AS db","db.dashboard_id = dl.dashboard_id","LEFT");
        $this->db->where("dl.module_id",$module_id);
        $this->db->where("dl.dashboard_status","1");
        $this->db->where("db.dashboard_status","1");
        $this->db->where("db.deleted_at","0000-00-00 00:00:00");
        $this->db->where("dl.deleted_at","0000-00-00 00:00:00");
        $this->db->order_by("dl.dashboard_order","ASC");
        $res = $this->db->get();
        return $res->num_rows() > 0 ? $res->result() : false;
    }
    // end
    /*@Nilesh @03/11/2023 get module data query*/
    public function module_list($array_arg)
    {
        $this->db->select("*");
        $this->db->from("modules");
        $this->db->where("company_id",$array_arg['company_id']);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        // user module 
        if($array_arg['user_modules'] != ''){
            $this->db->where_in("module_id",explode(',', $array_arg['user_modules']));
        }
        
        // module serche 
        if(!empty($array_arg['searchValue'])){
            $this->db->group_start();
            $this->db->like('module_name',$array_arg['searchValue'] );
            $this->db->or_like('module_id', $array_arg['searchValue']); 
            $this->db->or_like('module_description', $array_arg['searchValue']);
            $this->db->or_like("module_type", $array_arg['searchValue']);
            $this->db->group_end();
        }

        // limit 
        if(isset($array_arg['is_limit']) && $array_arg['is_limit']){
            $this->db->limit($array_arg['rowperpage'], $array_arg['start']);
        }
        $this->db->order_by("created_at","desc");
        $res = $this->db->get();

        if(isset($array_arg['is_total']) && $array_arg['is_total']){
            return $res->num_rows();
        }

        if ($res->num_rows() > 0){
            $result = $res->result();
            foreach ($result as $key => $value) {
                $image_url = $value->module_image;
                if($image_url){
                    $image_url = site_url()."uploads/module_image/".$image_url;
                }
                $exp_img = explode('uploads/module_image/', $image_url);
                if($exp_img){
                    // $path = "uploads/module_image/".$exp_img[1];
                    // if (!file_exists($path)) {
                    //     $image_url = site_url()."assets/image_used/module_icons/".$exp_img[1];
                    // }
                    //@gunjan@11062024-Module image upload path updation for module listing
                    $path = IMAGES_UPLOAD_DISPLAY_PATH . $this->company_id . '/module-images/'.$exp_img[1];
                    if (!file_exists($path)) {
                            $image_url = site_url()."assets/image_used/module_icons/".$exp_img[1];
                        }
                    else{
                            $image_url = site_url().IMAGES_UPLOAD_DISPLAY_PATH . $this->company_id . '/module-images/'.$exp_img[1];
                    }
                    //@end
                } 
                
                $result[$key]->image_url = '<img src="'.$image_url.'" width="50" height="50">';
                $result[$key]->image_main_url = $image_url; //@mitesh@10072025#ModuleThumbImage
                $module_type_name = $this->SitefunctionIot->get_data_by_id("module_static","module_name",$value->module_type,"display_module_name",array("deleted_at"=>"0000-00-00 00:00:00"),"ms_id","DESC")[0]->display_module_name ?? "";
                $result[$key]->md_type = ucfirst($value->module_type). ($module_type_name != '' ? '('.$module_type_name.')' : "");
                $module_department_name = '';
                if($value->module_department){
                    $module_department_name = $this->SitefunctionIot->get_data_by_id("tbl_department_master","id",$value->module_department,"master_name",array("deleted_at"=>"0000-00-00 00:00:00"),"id","DESC")[0]->master_name ?? "";

                }
                $result[$key]->module_department_name = $module_department_name;
                $result[$key]->is_iot_tab = $value->is_iot_tab == 1 ? "Yes" : "";
            }
            return $result;

        }else{
            return array();
        }
    }

    public function getModuleByModuleId($array_arg)
    {
        $this->db->select("*");
        $this->db->from("modules");
        // $this->db->where("company_id", $array_arg['company_id']);
        $this->db->where("module_id", $array_arg['module_id']);
        $this->db->where("deleted_at", "0000-00-00 00:00:00");
        // user module 
        if ($array_arg['user_modules'] != '') {
            $this->db->where_in("module_id", explode(',', $array_arg['user_modules']));
        }
        $this->db->order_by("created_at", "desc");
        $res = $this->db->get();

        if ($res->num_rows() > 0) {
            $result = $res->result();
            return $result;
        } else {
            return array();
        }
    }

    // #Maulik@28032024 
    public function checkModuleExpiry($expiryDate)
    {
        return array(
            "status_label"=>"",
            "is_module_expire"=>"0",
            "module_expire_msg"=>"",
            "expire_status"=>0
        );
        
        $result = array();
        $expirationDate = strtotime($expiryDate);
        if ($expirationDate) {
            $daysLeft = floor(($expirationDate - time()) / (60 * 60 * 24));
            if ($daysLeft <= 30 && $daysLeft >= 0) {
                $result['status_label'] = ($daysLeft == 1) ? $daysLeft . ' day left' : $daysLeft . ' days left';
                $result['days_left'] = $daysLeft;
                $result['expire_status'] = 3; // Any other status i.e no of days left
            } elseif ($daysLeft < 0 && $daysLeft < -4) {
                $result['status_label'] =  'Deactivated';
                $result['is_module_expire'] = '1';
                $result['module_expire_msg'] = 'Subscription of this module is expired.
                    Please contact info@designx.in to renew your subscription.';
                $result['expire_status'] = 2; // Deactivated
            } elseif ($daysLeft > 30) {
                $result['status_label'] = '';
                $result['is_module_expire'] = '0';
                $result['expire_status'] = 0; // Not expired or deactivated
            } else {
                $result['status_label'] = 'Expired';
                $result['is_module_expire'] = '0';
                $result['expire_status'] = 1; // Expired
                $result['module_expire_msg'] = 'Your module is expired';
            }
        }
        return $result;
    }
    // get module data to convert excel
    public function moduleExcelData($module_id){
        $result = $this->db->query("SELECT machine_maps.module_id 'Module Id',modules.module_name 'Module Name',locations.location_name 'Machine Name',ank_tags.tag_type 'Parameter/Tag Name',ank_tags.data_type 'Data Type',locations.location_id 'Machine Id',ank_tags.parameter_name 'Parameter Type',ank_tags.data_length 'Data Length',ank_tags.tag_id 'DFOS Tag Id',locations.gateway_id,locations.gateway_mac_id,locations.flow_name,locations.ivm_flow_url,locations.ivm_flow_name,locations.data_source,locations.data_source_communication_details,locations.authentication_detail,locations.data_source_tag_address,locations.data_push_row_table FROM ank_tags JOIN locations ON locations.location_id=ank_tags.resource_id JOIN machine_maps ON machine_maps.location_id = ank_tags.resource_id JOIN modules ON modules.module_id=machine_maps.module_id WHERE modules.module_id = ".$module_id." AND locations.deleted_at = '0000-00-00 00:00:00' AND ank_tags.deleted_at = '0000-00-00 00:00:00' AND modules.deleted_at = '0000-00-00 00:00:00' AND machine_maps.deleted_at = '0000-00-00 00:00:00' AND modules.module_status='0' ORDER BY ank_tags.resource_id,modules.module_id  ASC")->result_array() ?? array();

        return $result;
    }
    // end

    public function get_alert_users($ids){
        return $this->db->query("SELECT GROUP_CONCAT(CONCAT(firstname,' ',lastname)) AS user_name FROM users WHERE user_id IN(".$ids.")")->row()->user_name ?? "";
    }
    public function get_alert_resources($ids){
        if(!empty($ids) && is_string($ids)){
            $resourceIds = array_filter(explode(",",$ids));
            return $this->db->query("SELECT GROUP_CONCAT(location_name) AS location_name FROM locations WHERE location_id IN(".implode(",",$resourceIds).")")->row()->location_name ?? "";
        }else{
            return "";
        }
    }

    public function get_module_list($company_id){
        return $this->db->query("SELECT md.module_id,md.module_name FROM modules AS md JOIN module_info AS mf ON mf.module_id = md.module_id WHERE md.company_id = ".$company_id." AND md.deleted_at = '0000-00-00 00:00:00' AND mf.deleted_at = '0000-00-00 00:00:00' AND md.module_status = 0 GROUP BY md.module_id ORDER BY md.module_id DESC")->result() ?? array();
    }

    // @Nilesh@25062025#module info list filter query function 
    public function module_info_filter($array_arg)
    {
        $this->db->select("mf.id,md.module_id,md.module_name,mf.info_title,mf.info_description,mf.info_attachment,mf.info_attachment_file_path");
        $this->db->from("modules AS md");
        $this->db->join("module_info AS mf","mf.module_id = md.module_id");
        $this->db->where("md.company_id",$array_arg['company_id']);
        $this->db->where("md.deleted_at","0000-00-00 00:00:00");
        $this->db->where("mf.deleted_at","0000-00-00 00:00:00");
        $this->db->where("md.module_status",0);
        if($array_arg['module_id']){
            $this->db->where("md.module_id", $array_arg['module_id']);
        }
        
        // module serche 
        if(!empty($array_arg['searchValue'])){
            $this->db->group_start();
            $this->db->like('md.module_name',$array_arg['searchValue'] );
            $this->db->or_like('md.module_id', $array_arg['searchValue']); 
            $this->db->or_like('mf.info_title', $array_arg['searchValue']);
            $this->db->or_like("mf.info_description", $array_arg['searchValue']);
            $this->db->group_end();
        }

        // limit 
        if($array_arg['is_limit']){
            $this->db->limit($array_arg['rowperpage'], $array_arg['start']);
        }
        $this->db->order_by("mf.id","desc");
        $res = $this->db->get();

        if($array_arg['is_total']){
            return $res->num_rows();
        }

        if ($res->num_rows() > 0){
            $result = $res->result();
            foreach ($result as $key => $value) {
                $result[$key]->image_url = "";
                if($value->info_attachment){
                    
                    // $image_url = site_url()."uploads/module_image/".$value->info_attachment_file_path;

                    $result[$key]->image_url = '<a href="'.site_url().IMAGES_UPLOAD_DISPLAY_PATH.$value->info_attachment_file_path.'" target="_blank" rel="noopener noreferrer">View File</a>';
                }
            }
            return $result;

        }else{
            return array();
        }
    }
    // end

    //@kiran@08122025 - Import new icons in static icons directory
    public function getModuleStaticIcons($isOnlyFilePath=null){
        $directory = "assets/image_used/module_icons/";
        
        // Check if directory exists
        if (!is_dir($directory)) {
            log_message('error', 'Module icons directory not found: ' . $directory);
            return $images; // Return empty array if directory doesn't exist
        }

        // Get all files from the directory
        $files = scandir($directory);
        $data_images = [];

        //Exclude some old files
        $exlcude_files = array('asset-management-1.png','asset-management.png','audit-2.png','audit-3.png','big-data.png','checklist-2.png','checklist-3.png','meeting-2.png','meeting-3.png','meeting-room-1.png','meeting1.png','price-tag.png','result.png','super-power.png','tag-1.png','tag-2.png','static_icon_checklist.png','static_icon_file.png');

        foreach ($files as $file) {
            // Skip directories and hidden files
            if ($file === '.' || $file === '..' || is_dir($directory . $file)) {
                continue;
            }

            //Exclude old files
            if(in_array($file,$exlcude_files)){
                continue; //Skip
            }

            // Only include image files
            $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
            if (in_array($ext, array('png'))) {
                if($isOnlyFilePath){
                    $data_images[] = $directory . $file;
                } else {
                    $data_images[] = array(
                        'path' => $directory . $file,
                        'filename' => $file
                    );
                }
            }
        }
        
        return $data_images;
    }

    private function moduleSqlText($value)
    {
        return $this->db->escape((string) $value);
    }

    private function moduleSqlIds($value)
    {
        $ids = array();
        foreach (explode(',', (string) $value) as $part) {
            $part = trim($part);
            if ($part !== '' && ctype_digit($part)) {
                $ids[] = (string) (int) $part;
            }
        }
        return count($ids) === 0 ? '0' : implode(',', $ids);
    }
}

?>