<?php $user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE']; ?>
<table id="sample_1" class="table-responsive table-bordered display nowrap" style="width:100%">
  <thead>
    <tr>
      <th width="25%">Action</th>
      <th width="25%">Status</th>
      <th>Name</th>
      <th width="25%">Email</th>
      <!-- <th>Gender</th> -->
      <th>Modules</th>
      <th>User Role</th>
      <th>Profile</th>
      <th>Email Notification</th>
      <th>Push Notification</th>
    </tr>
  </thead>
  <tbody>
    <?php
      if($user_list !=''){
        foreach ($user_list as $key => $value) {

          $role_data = $this->CommonConnectionModel->getIdWiseData("user_role","role_id",$value->user_role);

          $department_name = "";
          $location_name = "";
          if($value->user_role !=4){
            $department_name = $this->User->getUserSelectedDepartmentName($value->user_id);
            $location_name = $this->User->getUserSelectedLocationName($value->user_id);
          }

          $modulesname = "";
          if($value->user_modules){
            $modulesname = $this->User->getUserGroupsAndModules($value->user_modules);
          }

          $site_data = $this->Sitefunction->getIdWiseData("sites","site_id",$value->site_id);
          $site_name = $site_data ? $site_data->site_name : "";
          $plant_data = $this->Sitefunction->getIdWiseData("plants","plant_id",$value->plant_id);
          $plant_name = $plant_data ? $plant_data->plant_name : "";

          $department_data = $this->Sitefunction->getIdWiseData("departments","department_id",$value->department_id);
          $department_name = $department_data->department_name ?? "";
    ?>
    <tr>
      
      <td>
        <a href="<?=site_url();?>admin/user/add?user_id=<?=$value->user_id;?>"><i class="flaticon-edit-1 editIcon control_icons"></i></a>
        <?php // if($user_role !=5){ ?>
        <a href="<?=site_url();?>admin/user/delete/<?=$value->user_id;?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon control_icons"></i></a>
          <?php //} ?>
        <i class="fa fa-sitemap mapUser control_icons ml-2" rel="<?=$value->user_id;?>" style="font-size: 20px;cursor: pointer;color: black;"></i>
        
        <?php if($value->user_qrcode !='') { ?>
                      &nbsp;&nbsp;<a href="<?=site_url().QR_CODE_PATH."users/".$value->user_qrcode;?>" class="control_icons" target="_blank" rel="noopener noreferrer" style="padding: 15px 10px 12px 10px;"><img src="<?=site_url().QR_CODE_PATH."users/".$value->user_qrcode;?>" width="30"></a>
                      <?php } ?>

        <button class="btn btn-secondary ml-2 mapAreabtn" rel="<?=$value->user_id;?>">Assign Site</button>
        <!-- <button class="btn btn-secondary ml-2 mapAreabtn" rel="<?=$value->user_id;?>">Assign Area</button> -->
        <button class="btn btn-secondary ml-2 mapPlantbtn" rel="<?=$value->user_id;?>">Assign Plant</button>

      </td>
      <td>
        <input data-switch="true" class="user_status_change make-switch" rel="<?=$value->user_id;?>" type="checkbox" data-on-text="Enable" data-off-text="Disable" <?php if(isset($value->user_status) && $value->user_status == 0){ ?> checked="checked"  <?php } ?>  data-on-color="brand" >
      </td>
      

      <td><?=$value->firstname." ".$value->lastname;?></td>
      <td><?=$value->email;?></td>
<!--       <td><?=$value->gender;?></td> -->
      <td>
        <?=$modulesname ? substr($modulesname->module_name,0,30) : "";?>
      </td>
      <td><?=$role_data->role_name;?></td>
      <td>
        <button type="button" class="btn btn-blueButton" data-toggle="modal" data-target="#viewmoremodel<?=$value->user_id;?>" >View Profile</button>
        <!-- <a data-toggle="modal" data-target="#viewmoremodel<?=$value->user_id;?>" calss="btn btn-primary" style="text-decoration: underline;cursor: pointer;color:blue;">View Profile</a> -->
        <div class="modal fade" id="viewmoremodel<?=$value->user_id;?>" tabindex="-1" role="dialog" aria-hidden="true">
          <div class="modal-dialog" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title">
                  User Profile
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">
                    &times;
                  </span>
                </button>
              </div>
              <div class="modal-body">
                <style type="text/css">
                  .table th{
                    font-weight: bold;
                  }
                </style>
                <table class="table table-bordered">
                  <tr>
                    <th>Name</th>
                    <td><?=$value->firstname." ".$value->lastname;?></td>
                  </tr>
                   <tr> 
                    <th>Employee Id</th>
                    <td><?=$value->employee_id;?></td> 
                  </tr>
                  <tr>
                    <th>Site</th>
                    <td><?=$site_name;?></td>
                  </tr>
                  <tr>
                    <th>Plant</th>
                    <td><?=$plant_name;?></td>
                  </tr>
                  <tr>
                    <th>Area</th>
                    <td><?=$department_name;?></td>
                  </tr>
                  <tr>
                    <th>User type</th>
                    <td><?=$value->user_type;?></td>
                  </tr>
                  <tr>
                    <th>User role</th>
                    <td><?=$role_data->role_name;?></td>
                  </tr>
                  <tr>
                    <th>Modules</th>
                    <td>
                      <?php
                        $user_modules = $modulesname->module_name && is_string($modulesname->module_name) ? array_filter(explode(',', $modulesname->module_name)) : [];
                        foreach ($user_modules as $keyM => $value_md) :
                      ?>
                        <div class="mb-3" style="display: flex;"><strong>(<?=$keyM+1;?>)&nbsp;<?=$value_md;?></strong>&nbsp;&nbsp;</div>
                      <?php endforeach; ?>
                    </td>
                  </tr>
                </table>
                
                
              </div>
            </div>
          </div>
        </div>
      </td>
      <td>
        <input data-switch="true" class="user_notification_email make-switch" rel="<?=$value->user_id;?>" type="checkbox" data-on-text="Enable" data-off-text="Disable" <?php if($value->is_email_notification == 1){ ?> checked="checked"  <?php } ?> data-on-color="brand" >
      </td>
      <td>
        <input data-switch="true" class="user_notification_push make-switch" rel="<?=$value->user_id;?>" type="checkbox" data-on-text="Enable" data-off-text="Disable" <?php if($value->is_push_notification == 1){ ?> checked="checked"  <?php } ?> data-on-color="brand" >
      </td>
    </tr>
    <?php
        }
      }
    ?>
  </tbody>
</table>
<?php $this->load->view("layout/DatatableJsCss");?>

<script src="<?=site_url();?>assets/js/TabStylesInspiration/js/modernizr.custom.js"></script>
<script src="<?=site_url();?>assets/js/TabStylesInspiration/js/cbpFWTabs.js"></script>
<script type="text/javascript">
  $('#sample_1').dataTable({
    dom: 'Bfrtip',
    order: [],
    "drawCallback": function( settings ) {
          $(".user_status_change").bootstrapSwitch();
          $(".user_notification_email").bootstrapSwitch();
          $(".user_notification_push").bootstrapSwitch();
      },
    buttons: [
            {extend: 'excel', text: 'Export to Excel'}  //'excel'
        ],
        aoColumnDefs: [
      {
        bSortable: false,
        aTargets: [ -1 ]
      },
      {
        bSortable: false,
        aTargets: [ -2 ]
      }
    ]
  });
  $(document).on('click', '.resetFilter', function(){
      $('#sample_1').DataTable().destroy();
      $("#sample_1").DataTable({
          dom: 'Bfrtip',
      order: [],
      "drawCallback": function( settings ) {
            $(".user_status_change").bootstrapSwitch();
            $(".user_notification_email").bootstrapSwitch();
            $(".user_notification_push").bootstrapSwitch();
        },
      buttons: [
              {extend: 'excel', text: 'Export to Excel'}  //'excel'
          ],
          aoColumnDefs: [
        {
          bSortable: false,
          aTargets: [ -1 ]
        },
        {
          bSortable: false,
          aTargets: [ -2 ]
        }
      ]
      });
    });

</script>
<script type="text/javascript">
  $("#sample_1").on("click", ".mapUser", function(){
    var user_id = $(this).attr("rel");
    $.ajax({
            type: 'get',
            url: site_url+'admin/user/UserController/userMapView',
            data:{user_id:user_id},   
            success:function(data){
              $(".user-mapassigndiv").html(data);
                $('#map-usermodel').modal('toggle');
            }
        });
  });
</script>

<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/bootstrap-switch.js" type="text/javascript"></script>

<script type="text/javascript">
    $('#sample_1').on('switchChange.bootstrapSwitch', '.user_notification_email', function(e, state) {
        var status = e.target.checked;
        var user_id = $(this).attr("rel");
        var type = "email";
        var csrf_token = '<?=$this->security->get_csrf_hash();?>';
        $.ajax({
            type: 'POST',
            url: site_url+'admin/user/UserController/userNotificationStatusChange',
            data:{status:status,id:user_id,type:type,'csrf_token':csrf_token},   
            success:function(data){
              location.reload();
            }
        });
    }); 
</script>
<script type="text/javascript">
    $('#sample_1').on('switchChange.bootstrapSwitch', '.user_notification_push', function(e, state) {
        var status = e.target.checked;
        var user_id = $(this).attr("rel");
        var type = "push";
        var csrf_token = '<?=$this->security->get_csrf_hash();?>';
        $.ajax({
            type: 'POST',
            url: site_url+'admin/user/UserController/userNotificationStatusChange',
            data:{status:status,id:user_id,type:type,'csrf_token':csrf_token},   
            success:function(data){
              location.reload();
            }
        });
    }); 
</script>

<script type="text/javascript">
  $(".mapAreabtn").on("click",function(e){
    var user_id = $(this).attr("rel");
    $.ajax({
      type: 'get',
      url: site_url+"/admin/user/UserController/mapAreaView",
      data:{user_id},   
      success:function(data){
        $(".map-site-area").html(data);
        $('#mapSitearea').modal('toggle');
        // $(".map-area").html(data);
        // $('#maparea').modal('toggle');
      }
    });
  });
  $(document).on('click', '.mapPlantbtn',function(e){
    e.preventDefault();
    var user_id = $(this).attr("rel");
    $.ajax({
      type: 'get',
      url: site_url+"/admin/user/UserController/mapPlantView",
      data:{user_id},   
      success:function(data){
        $(".map-area").html(data);
        $('#maparea').modal('toggle');
      }
    });
  });
</script>