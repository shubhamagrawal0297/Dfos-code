<?php

Class UserPersona extends CI_Model
{
    public function __construct(){
        parent::__construct();
        $this->load->driver('cache');
        $this->cache = $this->cache->file;
    }
    function getCache($key){
        if($this->cache){
            $cached_data = $this->cache->get($key);
            return $cached_data;
        }
    }
    function storeCache($key,$data){
        if($this->cache){
            $this->cache->save($key, $data, 300000);
        }
    }
    function deleteCache($key){
        if($this->cache){
            $this->cache->delete($key);
        }
    }

    public function getAccessLevels($screenId, $groupId)
    {
        $getAccessLevel = $this->Sitefunction->fetchData("user_persona_screen_access",array("screen_id"=>$screenId, "group_id"=>$groupId),"id,screen_id,group_id,access_level_id");
        return $getAccessLevel;
    }
    public function addAccessLevel($screen_id, $group_id, $access_level_id)
    {
        // Logic to insert or update the record in the database
        $dataArray = array(
            "screen_id" => $screen_id,
            "group_id" => $group_id,
            "access_level_id" => $access_level_id,
            "created_at" => CURRENT_DATETIME
        );
        $this->Sitefunction->insertData("user_persona_screen_access",$dataArray);
    }

    public function removeAccessLevel($screen_id, $group_id, $access_level_id)
    {
        // Logic to remove the record from the database
        $this->db->where('screen_id', $screen_id);
        $this->db->where('group_id', $group_id);
        $this->db->where('access_level_id', $access_level_id);
        $this->db->delete('user_persona_screen_access');
    }

    //@kiran@29082024 & @maulik@29082024 - ##Userpersona Access Level Get based on group ID
    public function getAccessLevelData($arg)
    {
        // Get user role from session
        $userRole = $this->session->userdata("is_user_logged_in")['USER_ROLE'];

        

        // Deny access if the user is a Normal User (userRole == 3)
        if ($userRole == 3) {
            return false; // No access for normal users
        }

        // Allow full access if the user is a Company Admin (userRole == 2)
        if ($userRole == 2) {
            return true; // Full access for company admin users
        }


        //@kiran@16092024 - Get group ID from users table for already logged in users
        $group_id_session = $this->session->userdata("is_user_logged_in")['group_id'];

        
        if(!$group_id_session):
            $user_id_session = $this->session->userdata("is_user_logged_in")['USER_ID'];
            $userData = $this->db->query("SELECT group_id FROM users WHERE user_id = {$user_id_session} LIMIT 1");
            if($userData->num_rows() > 0):
                $arg['group_id'] = $userData->row()->group_id ? $userData->row()->group_id : $arg['group_id'];
            endif;
        endif;
        //End

        // Check for group_id in the argument
        $group_id = isset($arg['group_id']) ? $arg['group_id'] : null;
        if (!$group_id) {
            return true; // Allow access if group_id is not provided
        }

        // Extract screen_slug and access_level_slug from the argument
        $screen_slug = $arg['screen_slug'];
        $access_level_slug = $arg['access_level_slug'];

        // Check if access data is cached
        $access_data = $this->getCache("access-level-" . $group_id);
        if (!empty($access_data)) {
            // Search for matching screen_slug and access_level_slug in cached data
            $returnData = array_reduce($access_data, function ($carry, $item) use ($screen_slug, $access_level_slug) {
                if ($item->name_slug == $screen_slug && $item->name_slug_access == $access_level_slug) {
                    return $item;
                }
                return $carry;
            }, null);

            return $returnData;
        } else {
            // If cache is not found, fetch data from the database
            $this->db->select("upsa.*, ups.name_slug, upl.name_slug_access, ups.id AS screen_id, upl.id AS access_level_id");
            $this->db->from("user_persona_screens ups");
            $this->db->join("user_persona_access_levels upl", "upl.screen_id = ups.id");
            $this->db->join("user_persona_screen_access upsa", "upsa.screen_id = ups.id AND upsa.access_level_id = upl.id");
            $this->db->where("upsa.group_id", $group_id);
            
            $res = $this->db->get();

            // If no records are found, return null
            if (!$res->num_rows() > 0) {
                return null;
            }

            // Get the fetched access data
            $access_data = $res->result();

            // Store fetched data in cache for future use
            $this->storeCache('access-level-' . $group_id, $access_data);

            // Search for matching screen_slug and access_level_slug in the fetched data
            $returnData = array_reduce($access_data, function ($carry, $item) use ($screen_slug, $access_level_slug) {
                if ($item->name_slug == $screen_slug && $item->name_slug_access == $access_level_slug) {
                    return $item;
                }
                return $carry;
            }, null);

            return $returnData;
        }
    }

    // @mitesh@24082026#hideFromSidebar - Hide menu only when the group actually has this access row.
    // getAccessLevelData() returns true for company admin / missing group_id; those must not hide items.
    public function isSidebarItemHidden($screen_slug, $access_level_slug)
    {
        $loggedIn = $this->session->userdata("is_user_logged_in");
        $access = $this->getAccessLevelData(array(
            'group_id' => isset($loggedIn['group_id']) ? $loggedIn['group_id'] : null,
            'screen_slug' => $screen_slug,
            'access_level_slug' => $access_level_slug
        ));
        return is_object($access);
    }
}

?>
