<?php $this->load->view("layout/header");?>
<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID']; 
$dylabels = $this->Sitefunction->getDynamicLables();
?>

<style type="text/css">
    .btnreport{
        background-color: #1783BE !important;
        border-color: #1783BE !important;
        color: #fff !important;
    }
    .editIcon, .deleteIcon {
        font-size: 16px !important;
        margin-left: 0px !important;
    }
    .control_icons {
        background: rgba(239,239,239);
        padding: 10px 11px;
        border-radius: 7px;
    }
    .select2-dropdown {
        z-index:99999;
    }
    .btn-blueButton:hover{
        color:#FFF !important;
    }
</style>

<div class="m-content">
    <div class="m-portlet m-portlet--mobile">
       <!--  <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title float-left">
                    <span class="m-portlet__head-icon m--hide">
                        <i class="la la-gear"></i>
                    </span>
                    <a href="<?=site_url('admin/mpm/assets/csv_upload');?>" class="btn" style="margin-top: 15px;">
                      <b>
                        <img src="<?=site_url();?>assets/image_used/excel_img.png" width="20px">Shift Bulk Upload</b></a>
                  
                </div>
                <div class="float-right">
                    <br>
                    <a class="btn btn-success" href="<?=site_url('admin/shift/list');?>">Add Shift</a>
                </div>
            </div>
        </div> -->
        <div class="m-portlet__body">
            <?php $this->load->view("layout/flash_messages"); ?>
            <div class="form-group">
                <span class="btn btn-blueButton resetFilter">Reset</span>
            </div>
            <div class="table-responsive">
            <table id="sample_1" class="table-bordered display nowrap" style="width:100%">
                <thead>
                    <tr>
                        <th width="30%">Action</th>
                        <th>Status</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Employee Id</th>
                        <th><?=$dylabels->resource_label;?></th>
                        <th>Shift</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if(isset($mpm_users) && $mpm_users !=''){
                        foreach ($mpm_users as $key => $value) {
                            $subresource_id_temp = !empty($value->subresource_id) ? $value->subresource_id : "";
                            $sub_resource_list = $value->sub_resource_list;
                            $location_name = "";
                            $location_arr = array();
                            if($value->user_role !=4){
                                $location_name = $this->User->getUserSelectedLocationName($value->user_id);
                                $location_arr = explode(",", $location_name);
                            }
                    ?>
                    <tr>
                        <td width="30%">
                            <!-- <a href="<?=site_url();?>admin/mpm/assets/users/detail/<?=$value->user_id;?>" title="View Detail"><i class="fa fa-eye editIcon control_icons" aria-hidden="true"></i></a> -->
                            <!-- <button type="button"></button> -->
                            <a href="<?=site_url();?>admin/mpm/assets/users/history/<?=$value->user_id;?>" class="btn btn-blueButton" title="View History">View History</a>
                            <a href="<?=site_url();?>admin/mpm/assets/users/detail/<?=$value->user_id;?>" class="btn btn-blueButton" title="View Activity">View Activity</a>
                            <a  data-toggle="modal" data-target="#viewmoremodel<?=$value->user_id;?>" title="Update Resources & Shift"><i class="fa fa-sitemap editIcon control_icons" aria-hidden="true"></i></a>
                            <div class="modal fade" id="viewmoremodel<?=$value->user_id;?>" role="dialog" aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">User Resources & Shift</h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                        </div>
                                        <div class="modal-body">
                                            <input type="hidden" id="user_id_<?=$value->user_id;?>" name="user_id" value="<?=$value->user_id;?>">
                                            <div class="form-group">
                                                <label for="shift_id">Shift</label>
                                                <select class="form-control" name="shift_id" id="shift_id_<?=$value->user_id;?>">
                                                    <option value="0">No Shift</option>
                                                    <?php
                                                    foreach ($shift_list as $key => $values) {?>
                                                        <option value="<?=$values->shift_id;?>" <?= ($value->user_shift == $values->shift_id) ? 'selected' : ''?>><?=$values->shift_name?></option><?php 
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                            <div class="form-group">
                                                <label for="">Resource</label>
                                                <select class="form-control userShiftId m-select2 user_resources" rel="<?=$value->user_id;?>" name="resource_id_<?=$value->user_id;?>" id="resource_id_<?=$value->user_id;?>" onchange="updateSubResource(this,<?=$value->user_id;?>);" style="width: 100%;">
                                                    <option value="0">Select Resource</option>
                                                    <?php
                                                    foreach ($location_list as $l_key => $l_val) {?>
                                                        <option value="<?=$l_val->location_id;?>" <?=in_array($l_val->location_name,$location_arr) ? "selected" : "";?> ><?=$l_val->location_name?></option><?php 
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                            <div class="form-group">
                                                <label for="">Sub Resource</label>
                                                <select class="form-control userShiftId m-select2 subresource" name="sub_resource_id_<?=$value->user_id;?>" id="sub_resource_id_<?=$value->user_id;?>" style="width: 100%;">
                                                    <option value="">Select Sub Resource</option>
                                                    <?php
                                                    if(!empty($sub_resource_list)){
                                                    foreach ($sub_resource_list as $s_key => $s_val) {?>
                                                        <option value="<?=$s_val->subresource_id;?>" <?= !empty($subresource_id_temp) && $subresource_id_temp == $s_val->subresource_id ? "selected" : "";?> ><?=$s_val->subresource_name?></option><?php 
                                                    } }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" onclick="updateUser(<?=$value->user_id;?>)" class="btn btn-primary">Save changes</button>
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                           <!--  <?php if($value->user_qrcode !='') { ?>
                                <a href="<?=site_url().QR_CODE_PATH."users/".$value->user_qrcode;?>" class="control_icons" target="_blank" rel="noopener noreferrer" style="padding: 12px 10px 12px 10px;"><img src="<?=site_url().QR_CODE_PATH."users/".$value->user_qrcode;?>" width="25"></a>
                            <?php } ?> -->
                        </td>
                        <td>
                            <input data-switch="true" class="user_status_change make-switch" rel="<?=$value->user_id;?>" type="checkbox" data-on-text="Enable" data-off-text="Disable" <?php if(isset($value->user_status) && $value->user_status == 0){ ?> checked="checked"  <?php } ?>  data-on-color="brand" >
                        </td>
                        <td><?=$value->firstname." ".$value->lastname;?></td>
                        <td><?=$value->email;?></td>
                        <td><?=$value->employee_id;?></td>
                        <td><?=$location_name;?></td>
                        <td>
                            <?php if(!empty($value->user_shift)){
                                $shift = $this->Sitefunction->getIdWiseData("shifts","shift_id",$value->user_shift);
                                $shift_name = !empty($shift) ? $shift->shift_name : "";
                            }else{
                                $shift_name = "No Shift";
                            }  ?>
                            <?=$shift_name;?>
                           <!--  <div class="form-group">
                                <select class="form-control userShiftId" onchange="getval(this,<?=$value->user_id;?>);"  rel="<?=$value->user_id;?>">
                                    <option value="0">No Shift</option>
                                    <?php
                                    foreach ($shift_list as $key => $values) {?>
                                        <option value="<?=$values->shift_id;?>" <?= ($value->user_shift == $values->shift_id) ? 'selected' : ''?>><?=$values->shift_name?></option><?php 
                                    }
                                    ?>
                                </select>
                            </div> -->
                        </td>
                       
                    </tr>
                    <?php
                            }
                        }
                    ?>
                </tbody>
            </table>
            </div>
            <!--end: Datatable -->
        </div>
    </div>
</div>
            
<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<script type="text/javascript">
    var resource_label = '<?=$dylabels->resource_label;?>';
    $('.user_resources').select2({
        placeholder:"Select "+resource_label
    });
    $('.subresource').select2({
        placeholder:"Select Sub Resource"
    });
    function updateUser(user_id = 0){
        var shiftId = "#shift_id_"+user_id;
        var resourceId = "#resource_id_"+user_id;
        var sub_resourceId = "#sub_resource_id_"+user_id;
        var resources = $(resourceId).val(); 
        var shift_id = $(shiftId).val();
        var subresource = $(sub_resourceId).val();
        var data = {user_id:user_id,shift:shift_id,resources:resources,subresource:subresource};
        // console.log(data);
        $("viewmoremode"+user_id).modal('hide');
        updateUserShift(data);
    }
    $('#sample_1').on('switchChange.bootstrapSwitch', '.user_status_change', function(e, state) {
        
        var status = e.target.checked;
        var user_id = $(this).attr("rel");

        status = status == true ? 'Enable' : 'Disable';

        var csrf_token = '<?=$this->security->get_csrf_hash();?>';
        
        $.ajax({
            type: 'POST',
            url: site_url+'admin/user/UserController/userStatusChange',
            data:{status:status,user_id:user_id,'csrf_token':csrf_token},   
            success:function(data){
                location.reload();
            }
        });
    });
</script>
<script type="text/javascript">
    $('#sample_1').dataTable({
        dom: 'Bfrtip',
        order: [],
        "drawCallback": function( settings ) {
            $(".user_status_change").bootstrapSwitch();
        },
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}  //'excel'
        ],
        aoColumnDefs: [
            {
                bSortable: false,
                aTargets: [ -1 ]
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
            },
            buttons: [
                {extend: 'excel', text: 'Export to Excel'}  //'excel'
            ],
            aoColumnDefs: [
                {
                    bSortable: false,
                    aTargets: [ -1 ]
                }
            ]
        });
    });
</script>


<script type="text/javascript">
    function getval(obj,user_id=0)
    {
        var shift = obj.value;
        var data = {user_id:user_id,shift:shift};
        // console.log(data);
        updateUserShift(data);
        // var user_id = obj.attr("rel");
        // var user_id = $(this).attr("rel");
        // alert(shift);
    }
    // $(".userShiftId").on("change",function(){
    //     var shift = $(this).val();
    //     var user_id = $(this).attr("rel");
    //     var data = {user_id:user_id,shift:shift};
    //     updateUserShift(data);
    // });

    function updateUserShift(data)
    {
        $.ajax({
            type: 'get',
            url: site_url+"admin/mpm/assets/users/shiftchange",
            data : data,
            success: function (data)
            {
                location.reload();
            }
        });
    }
    function updateSubResource(data,user_id = 0){
        var resource_id = data.value;
        getResources(resource_id,user_id);
    }
    function getResources(resource_id = 0,user_id = 0){
        var subresourceId = "#sub_resource_id_"+user_id;
        $.ajax({
            url : site_url+"admin/settings/infra/infraSettings/SubResourceController/resourcesListAjax",
            type : 'GET',
            data : {resource_id:resource_id},
            timeout: 10000,
            success : function(data) {
                $(subresourceId).find('option').remove(); 
                $(subresourceId).append($("<option></option>").attr("value",'').text("Select Sub Resource")); 
                if(data && data !='' && data !='false'){
                    var data = JSON.parse(data);
                    $.each(data, function(key, value) {   
                        $(subresourceId).append($("<option></option>").attr("value",value.subresource_id).text(value.subresource_name));
                    });
                }
            },
            
        });
    }
</script>