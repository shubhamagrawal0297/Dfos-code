<?php $this->load->view("layout/header");
$login_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
$dylabels = $this->Sitefunction->getDynamicLables();
?>
<div class="m-content">
  <div class="row">
      <div class="col-md-12">
         <style type="text/css">
            .AuditView{
               background: white;
               padding: 16px;
               border-radius: 14px;
               margin-bottom: 15px;
               border-radius: 0;
            }
            .AuditView > strong{
               text-align: center;font-size: 15px;
            }
         </style>
         <div class="AuditView">
            <!--  <div class="AuditView">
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
             ?> -->


            <strong>Filter Area</strong>
            <div class="col-md-12 row" style="margin-top: 15px;">
               <!-- <?php if($user_role == 4) { ?>
               <div class="col-md-3">
                  <div class="form-group">
                     Plant
                     <select class="form-control m-select2" id="plantIdDashboard">
                        <option value="">--Select Plant---</option>
                        <?php
                           $plant_data = $this->PlantModel->getPlantList($SITE_ID);
                           foreach ($plant_data as $key => $value) {
                        ?>
                           <option value="<?=$value->plant_id;?>"><?=$value->plant_name;?></option>
                        <?php
                           }
                        ?>
                     </select>
                  </div>
               </div>
               <?php } ?>

               <?php if($user_role == 4 || $user_role == 5) { ?>
               <div class="col-md-3">
                     <div class="form-group">
                     <?=$dylabels->area_label;?>
                     <select class="form-control m-select2" id="departmentList">
                        <option value="">--Select <?=$dylabels->area_label;?>---</option>
                        <?php
                           $department_data = $this->DepartmentModel->departmentListPlantWise($PLANT_ID);
                           foreach ($department_data as $key => $value) {
                        ?>
                           <option value="<?=$value->department_id;?>"><?=$value->department_name;?></option>
                        <?php
                           }
                        ?>
                     </select>
                  </div>
               </div>
               <?php } ?> -->

               <?php if($user_role == 4 || $user_role == 5 || $user_role == 6) { ?>
               <div class="col-md-3">
                     <div class="form-group">
                     <?=$dylabels->resource_label;?>
                     <select class="form-control m-select2" id="locationIdDashboard">
                        <option value="">--Select <?=$dylabels->resource_label;?>---</option>
                        <?php
                          foreach ($resource_list as $key => $value) {
                        ?>
                        <option value="<?=$value->location_id;?>"><?=$value->location_name;?></option>
                        <?php
                          }
                        ?>
                     </select>
                  </div>
               </div>
               <?php } ?>

               <!-- <?php if($user_role == 6) { ?>
               <div class="col-md-3">
                     <div class="form-group">
                     <?=$dylabels->resource_label;?>
                     <select class="form-control m-select2" id="locationIdDashboard">
                        <option value="">--Select <?=$dylabels->resource_label;?>---</option>
                        <?php
                           $location_data = $this->LocationModel->getDepartmentAdminLocations($login_id);
                           foreach ($location_data as $key => $value) {
                        ?>
                           <option value="<?=$value->location_id;?>"><?=$value->location_name;?></option>
                        <?php
                           }
                        ?>
                     </select>
                  </div>
               </div>
               <?php } ?> -->

               <div class="col-md-4">
                  Date
                  <input class="form-control date-picker" type="text" id="filter_date" name="filter_date" placeholder="Date" required="required" value="<?=$date;?>" />
               </div>
               <div class="col-md-2">
                  <div class="form-group">
                     <button type="button" class="btn btn-primary" id="ApplyBtn" style="margin-top: 1.5rem;">Apply</button>
                     <!-- <button type="button" class="btn btn-danger" id="Resetbtn" style="margin-top: 1.5rem;">Reset</button> -->
                  </div>
               </div>
               
            </div>
         </div>
      </div>
  </div>
  <div class="row">
      <div class="col-md-12  col-sm-12">
         <div class="m-portlet m-portlet--tab">
            <div class="m-portlet__head">
               <div class="m-portlet__head-caption">
                  <div class="m-portlet__head-title">
                     <span class="m-portlet__head-icon m--hide">
                        <i class="la la-gear"></i>
                     </span>
                     <h3 class="m-portlet__head-text">
                        Consolidate attendance
                     </h3>
                  </div>
               </div>
            </div>
            <div>
              <div class="col-md-4">
                <div class="form-group" style="margin-top: 10px;">
                  <select class="form-control" id="shift">
                    <?php
                    foreach ($shift_list as $key => $value) {?>
                      <option value="<?=$value->shift_id?>"><?=$value->shift_name?></option><?php 
                    }
                    ?>
                  </select>
                </div>
              </div>
            </div>
            <div class="m-portlet__body">
               <div id="consolidateattendance_chart" style="height:300px;">
                 <?php if(!$consolidateattendance_data) { echo "Record not found"; }?>
               </div><!-- m_morris_3 -->
            </div>
         </div>
      </div>
   </div>
</div>
<?php $this->load->view("layout/footer");?>
<?php $this->load->view("manpowermangement/dashboard_mpm/dashboard_mpm_js");?>

<script type="text/javascript">
  var consolidateattendance_data = '<?=$consolidateattendance_data;?>';
  if(consolidateattendance_data){
    var consolidateattendance_data = JSON.parse(consolidateattendance_data);
    console.log(consolidateattendance_data);
    consolidateattendance_chart(consolidateattendance_data);
  }
</script>