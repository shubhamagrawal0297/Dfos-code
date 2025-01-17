<?php 
$this->load->view("layout/header");
?>
<style type="text/css">
    #sample_1 th:nth-child(2) { min-width: 250px; }
    #sample_1 th:nth-child(4) { min-width: 100px; }
    #sample_1 th:nth-child(5) { min-width: 250px; }
    .buttons-excel{ margin-left: 10px; }
    th{text-transform: uppercase;}
    .control_icons{ cursor: pointer; }
</style>
<div class="m-content">
    <?php $this->load->view('digital_twin_new/digital_twin_header'); ?>
    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__body">
            <button type="button" class="btn btn-primary" id="btnAddUser" style="float:right;margin-bottom: 4px;">Add User</button>
            <a href="<?=site_url();?>admin/user/csv_upload" class="btn" style="float: right;"><b><img src="<?=site_url();?>assets/image_used/excel_img.png" width="20px">Bulk Upload</b></a>
            <table id="sample_1" class="table-bordered display nowrap" style="width:100%">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Action</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Modules</th>
                        <th>User Role</th>
                        <th>User type</th>
                        <th>Employee ID</th>
                        <th>Status</th>
                        <th>Email Notification</th>
                        <th>Push Notification</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>

<!-- Models View -->
<div class="modal fade" id="map-usermodel" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    Map User
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="user-mapassigndiv">
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="mapSitearea" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">
          Site Map
        </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">
            &times;
          </span>
        </button>
      </div>
      <div class="modal-body">
          <div class="map-site-area"></div>
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="maparea" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">
          Area Map
        </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">
            &times;
          </span>
        </button>
      </div>
      <div class="modal-body">
          <div class="map-area"></div>
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="userAddEditView" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">
          User Add/Edit
        </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">
            &times;
          </span>
        </button>
      </div>
      <div class="modal-body">
          <div class="add-userdiv"></div>
      </div>
    </div>
  </div>
</div>
<!-- end  -->

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>

<script type="text/javascript">
$(document).ready(function(){
    ajaxTableLoad();
});
function ajaxTableLoad(is_filter=null){
    $('#sample_1').DataTable().destroy();
    $('#sample_1').dataTable({
        order: [],
        dom: 'lBfrtip',
        scrollX: true,
        buttons: [
            'excel'
        ],
        pageLength: 50,
        "drawCallback": function( settings ) {
           // $(".user_status_change").bootstrapSwitch();
           /* $(".user_notification_email").bootstrapSwitch();
            $(".user_notification_push").bootstrapSwitch();*/
        },
        "lengthMenu": [ 10, 50 , 100 , 200 , 500 ],
        "bSort":false,
        'processing': true,
        'serverSide': true,
        "ordering": false,
        'serverMethod': 'post',
        'ajax': {
            'url':site_url+'admin/digital-twin-new/users-filter',
            'data': function(data){
            }
        },
        'deferRender': true,
        'columns': [
            { data: 'user_id'},
            {
                data:'',
                render: function (data, type, detail, meta) {
                    var html_action = '';
                    var deletemsg = "'Are you sure want to delete?'";
                    html_action +=  `<i rel="${detail.user_id}" class="flaticon-edit-1 editUserBtn control_icons" title="Edit"></i>`;
                    html_action +=  `<a href="${site_url}admin/user/delete/${detail.user_id}" onclick="return confirm(${deletemsg})"><i class="fa fa-trash-o deleteIcon control_icons" title="Delete"></i></a>`;
                    html_action += `<i class="fa fa-sitemap mapUser control_icons ml-2" rel="${detail.user_id}" style="font-size: 20px;cursor: pointer;color: black;" title="Machine Map"></i>`;
                    if(detail.user_qrcode && detail.user_qrcode_url){
                        html_action += `<a href="${detail.user_qrcode_url}" class=" ml-2" target="_blank" style="padding: 15px 10px 12px 10px;"><img src="${detail.user_qrcode_url}" width="30"></a>`;
                    }
                    
                    html_action += `<div class='mt-3'>`;

                    html_action += `<button class="btn btn-secondary mapSitebtn" rel="${detail.user_id}">Assign Site</button>`;
                    html_action += `<button class="btn btn-secondary ml-2 mapPlantbtn" rel="${detail.user_id}">Assign Plant</button>`;

                    html_action += `</div>`;
                    
                    return html_action;
                },
            },
            { data: 'name' },
            { data: 'email' },
            { data: 'user_modules_name' },
            { data: 'user_role_name' },
            { data: 'user_type' },
            { data: 'employee_id'},
            {
                data:'',
                render: function (data, type, detail, meta) {
                    var is_checkd = detail.user_status == 0 ? 'checked' : ''; 
                    return `<input type="checkbox" value="${detail.user_status}" ${is_checkd} onclick="user_status_change(this);" id="user_status_change" style="width:18px;height:18px;" rel="${detail.user_id}" name="user_status_change">`;
                },
            },
            {
                data:'',
                render: function (data, type, detail, meta) {
                    var is_checkd = detail.is_email_notification == 1 ? 'checked' : ''; 
                    return `<input type="checkbox" value="${detail.is_email_notification}" ${is_checkd} onclick="user_notification_email(this);" id="user_notification_email" style="width:18px;height:18px;" rel="${detail.user_id}" name="user_notification_email">`;
                    
                    /*return `<input data-switch="true" class="user_notification_email make-switch" rel="${detail.user_id}" type="checkbox" data-on-text="Enable" data-off-text="Disable" ${is_checkd} data-on-color="brand" >`;*/
                },
            },
            {
                data:'',
                render: function (data, type, detail, meta) {
                    var is_checkd = detail.is_push_notification == 1 ? 'checked' : '';
                    return `<input type="checkbox" value="${detail.is_push_notification}" ${is_checkd} onclick="user_notification_push(this);" id="user_notification_push" style="width:18px;height:18px;" rel="${detail.user_id}" name="user_notification_push">`;

                    /*return `<input data-switch="true" class="user_notification_push make-switch" rel="${detail.user_id}" type="checkbox" data-on-text="Enable" data-off-text="Disable" ${is_checkd} data-on-color="brand" >`;*/
                },
            },
        ]
    });
}






















/*$('#sample_1').on('switchChange.bootstrapSwitch', '.user_notification_email', function(e, state) {*/
function user_notification_email(thisStatus){
    //var status = document.getElementById("user_notification_email").checked; //console.log("hii");
    
    var $this = $(thisStatus);
    var status;
    if($this.is(":checked")){
        status = true;
    }else{
       status = false;
    }

    var user_id = $(thisStatus).attr("rel");  
    var type = "email";
    var csrf_token = '<?=$this->security->get_csrf_hash();?>';
    $.ajax({
        
        type: 'POST',
        url: site_url+'admin/user/UserController/userNotificationStatusChange',
        data:{status:status,id:user_id,type:type,'csrf_token':csrf_token},   
        success:function(data){
            
        }    
    });
}
/*});*/

/*$('#sample_1').on('switchChange.bootstrapSwitch', '.user_notification_push', function(e, state) {*/
function user_notification_push(thisStatus){
    //var status = document.getElementById("user_notification_push").checked;  
    var $this = $(thisStatus);
    var status;
    if($this.is(":checked")){
        status = true;
    }else{
       status = false;
    }
    var user_id = $(thisStatus).attr("rel");
    var type = "push";
    var csrf_token = '<?=$this->security->get_csrf_hash();?>';
    $.ajax({
        type: 'POST',
        url: site_url+'admin/user/UserController/userNotificationStatusChange',
        data:{status:status,id:user_id,type:type,'csrf_token':csrf_token},   
        success:function(data){
            
        }
    });
}
/*});*/

/*$('#sample_1').on('click', '#user_status_change', function(e, state) {*/
function user_status_change(thisStatus){
    //var status = document.getElementById("user_status_change").checked;

     var $this = $(thisStatus);
        var status;
        if($this.is(":checked")){
              status = 'Enable';
        }else{
           status = 'Disable';
        } 
    var user_id = $(thisStatus).attr("rel"); 
    //status = status == true ? 'Enable' : 'Disable';
    var csrf_token = '<?=$this->security->get_csrf_hash();?>';
    $.ajax({
        type: 'POST',
        url: site_url+'admin/user/UserController/userStatusChange',
        data:{status:status,user_id:user_id,'csrf_token':csrf_token},   
        success:function(data){
            
        }
    });
}
/*});*/

$("#sample_1").on("click", ".mapUser", function(){
    var user_id = $(this).attr("rel");
    $.ajax({
        type: 'get',
        url: site_url+'admin/digital_twin_new/DigitalTwinNewUserController/userMapView',
        data:{user_id:user_id},
        success:function(data){
            $(".user-mapassigndiv").html(data);
            $('#map-usermodel').modal('toggle');
        }
    });
});

$("#sample_1").on("click", ".mapSitebtn", function(e){
    e.preventDefault();
    var user_id = $(this).attr("rel");
    $.ajax({
      type: 'get',
      url: site_url+'admin/digital_twin_new/DigitalTwinNewUserController/userSiteMapView',
      data:{user_id},
      success:function(data){
        $(".map-site-area").html(data);
        $('#mapSitearea').modal('toggle');
      }
    });
});

$("#sample_1").on("click", ".mapPlantbtn", function(e){
    e.preventDefault();
    var user_id = $(this).attr("rel");
    $.ajax({
      type: 'get',
      url: site_url+'admin/digital_twin_new/DigitalTwinNewUserController/userPlantMapView',
      data:{user_id},
      success:function(data){
        $(".map-area").html(data);
        $('#maparea').modal('toggle');
      }
    });
});

$("#btnAddUser").on("click",function(e){
    e.preventDefault();
    addEditUser();
});
$("#sample_1").on("click", ".editUserBtn", function(e){
    e.preventDefault();
    var user_id = $(this).attr("rel");
    addEditUser(user_id);
});
function addEditUser(user_id=null){
    $.ajax({
      type: 'get',
      url: site_url+'admin/digital-twin-new/users-add',
      data:{user_id},
      success:function(data){
        $(".add-userdiv").html(data);
        $('#userAddEditView').modal('toggle');
      }
    });
}

</script>