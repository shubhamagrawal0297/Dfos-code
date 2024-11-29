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
   
    
    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__body">
           <!--  <button type="button" class="btn btn-primary" id="btnAddUser" style="float:right;margin-bottom: 4px;">Add User</button>
            <a href="<?=site_url();?>admin/user/csv_upload" class="btn" style="float: right;"><b><img src="<?=site_url();?>assets/image_used/excel_img.png" width="20px">Bulk Upload</b></a> -->
            <table id="sample_1" class="table-bordered display nowrap" style="width:100%">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Enable User</th>
                        <th>Action</th>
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
            $(".user_status_change").bootstrapSwitch();
            $(".user_notification_email").bootstrapSwitch();
            $(".user_notification_push").bootstrapSwitch();
        },
        "lengthMenu": [ 10, 50 , 100 , 200 , 500 , 1000 ],
        "bSort":false,
        'processing': true,
        'serverSide': true,
        "ordering": false,
        'serverMethod': 'post',
        'ajax': {
            'url':site_url+'admin/digital-twin-new/subusers-filter',
            'data': function(data){ 
            }
        },
        'columns': [
            { data: 'id'},
            { data: 'name' },
            { data: 'email' },
            {
                data:'',
                render: function (data, type, detail, meta) {
                    var html_action = '';        
                    html_action += `<div class='mt-3'>`;
                    html_action += `<button class="btn btn-secondary mapSitebtn" rel="${detail.id}">Enable App User</button>`;
                    html_action += `</div>`;
                    
                    return html_action;
                },
            },
            {
                data:'',
                render: function (data, type, detail, meta) {
                    var html_action = '';
                    var deletemsg = "'Are you sure want to delete?'";
                    html_action +=  `<a href="${site_url}admin/subuser/delete/${detail.id}" onclick="return confirm(${deletemsg})"><i class="fa fa-trash-o deleteIcon control_icons" title="Delete"></i></a>`;

                    html_action += `</div>`;
                    
                    return html_action;
                },
            }
        ]
    });
}

$('#sample_1').on('switchChange.bootstrapSwitch', '.user_notification_email', function(e, state) {
    var status = e.target.checked;
    var user_id = $(this).attr("rel");
    
    addEditSubUser(user_id);
    
    deleteSubUser(user_id)
});


function deleteSubUser(user_id=null){
     var csrf_token = '<?=$this->security->get_csrf_hash();?>';
    $.ajax({
        type: 'POST',
        url: site_url+'admin/subuser/delete-subuser',
        data:{user_id:user_id,'csrf_token':csrf_token},   
        success:function(data){
            
        }
    });
}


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
    
    addEditSubUser(user_id); 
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
function addEditSubUser(user_id=null){
    $.ajax({
      type: 'get',
      url: site_url+'admin/digital-twin-new/subusers-add',
      data:{user_id},
      success:function(data){
        $(".add-userdiv").html(data);
        $('#userAddEditView').modal('toggle');
      }
    });
}

</script>