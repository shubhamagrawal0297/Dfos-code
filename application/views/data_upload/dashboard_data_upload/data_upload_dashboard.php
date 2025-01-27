<?php 
$login_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
$this->load->view("layout/header");
?>

<div class="m-content">
  <div class="row">
    <div class="col-md-12">
       <div class="AuditView">
           <?php if(!$module_data)
              { ?>
       		<div class="col-md-12 row"> Coming Soon...</div>
       <?php	
              } else   
       	      {  
                $plantdash = [];
                foreach ($module_data as $key => $value) 
                  {
                    $plantid = $value->plant_id; 
                    if($plantid != 0 && $plantid == $PLANT_ID)
                       {
                         $plantdash[] = $plantid;
                       }
                    $plantcount = count($plantdash);
                  } 

                  if($plantcount != 0)
                    {
                     foreach ($module_data as $key => $value)
                      {
	                $link = $value->link;
                        $newlink = str_replace('$module_id', $module_id, $link);  
                        $plantid = $value->plant_id;  
                       if($plantid == $PLANT_ID && $user_role == 5 && $module_id == $value->module_id)
                          {  ?>
                            <div class="col-md-12 row">
                              <iframe frameborder=0 width="<?=$value->width;?>" height="<?=$value->height;?>" src="<?=$newlink;?>"></iframe>
                            </div>
                    <?php } 
                      }
                    }
                    else 
                    { 
                      foreach ($module_data as $key => $value)
                       {
	                 $link = $value->link;
                         $newlink = str_replace('$module_id', $module_id, $link);  
                         $plantid = $value->plant_id;  
                      if($plantid == 0)
                         {  ?>
                           <div class="col-md-12 row">
                              <iframe frameborder=0 width="<?=$value->width;?>" height="<?=$value->height;?>" src="<?=$newlink;?>"></iframe>
                           </div>
                   <?php } 
                      }
                    }
                } 
             ?>
          <!-- <div class="col-md-12 row">
             <strong>Coming Soon</strong>
          </div> -->
       </div>
    </div>
  </div>

  
</div>
<?php $this->load->view("layout/footer");?>