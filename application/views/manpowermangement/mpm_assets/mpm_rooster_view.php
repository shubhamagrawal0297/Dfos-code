<?php $this->load->view("layout/header");?>
<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
$dylabels = $this->Sitefunction->getDynamicLables(); 
?>
<style type="text/css">
    .col-md-12.row.listdata {
        width: 100%;
        display: inherit;
        overflow-x: auto;
        overflow-y: auto;
        /*max-height: 400px;*/
        background-color: #f4f4f4;
        margin: 40px 5px;
        padding: 15px;
    }
    .listdata .col-md-3 {
        width: 20%;
        display: table-cell;
        text-align: center;
    }
    .listdata .btn.btn-success {
        display: block;
        margin-bottom: 10px;
    }
    .listdata .btn.btn-warning {
        display: block;
        margin-bottom: 10px;
    }
    h4.departmentName {
        line-height: 54px;
        padding: 0 14px;
        background-color: #efefef;
    }
    h4.locationName {
        line-height: 30px;
        color: #fff;
        font-weight: bold;
        width: 100%;
    }
    .locationSection{ display: none; }
</style>

<div class="m-content">
    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <span class="m-portlet__head-icon m--hide">
                        <i class="la la-gear"></i>
                    </span>
                    <h3 class="m-portlet__head-text">
                        Man Power Assets Lists
                    </h3>
                </div>
            </div>
        </div>
        <div class="m-portlet__body">
            <div class="col-md-12 row">
                <div class="col-md-3">
                    <label for="example-email-input" class="form-label">Shift</label>
                    <select class="form-control" id="departmentLocationAssetsShift_id">
                        <?php
                        foreach ($shift_list as $key => $values) {?>
                            <option value="<?=$values->shift_id;?>"><?=$values->shift_name?></option><?php 
                        }
                        ?>
                    </select>
                </div>
                <!-- <div class="col-md-3">
                    <div class="form-group m-form__group">
                        <label for="example-email-input" class="form-label">
                            <?=$dylabels->area_label;?><span id="alert">*</span>
                        </label>
                        <select class="form-control" id="departmetnListMpmAssets" name="departmentAseet_id" required>
                            <option value="">---Select <?=$dylabels->area_label;?>---</option>
                            <?php
                            foreach ($department_list as $key => $value) {
                            ?>
                                <option value="<?=$value->department_id;?>" <?=isset($department_id) && $department_id == $value->department_id ? 'selected' : '';?>><?=$value->department_name;?></option>
                            <?php
                            }
                            ?>
                        </select>
                    </div>
                </div> -->
                <div class="col-md-4">
                    <div class="form-group m-form__group">
                        <label for="example-email-input" class="form-label">
                            <?=$dylabels->resource_label;?><span id="alert">*</span>
                        </label>
                        <select class="form-control" id="locationList" name="location_id" multiple="" required>
                            <option value="">---Select <?=$dylabels->resource_label;?>---</option>
                            <?php
                            foreach ($resource_list as $key => $value) {
                            ?>
                                <option value="<?=$value->location_id;?>" <?=isset($location_id) && $location_id == $value->location_id ? 'selected' : '';?>><?=$value->location_name;?></option>
                            <?php
                            }
                            ?>
                        </select>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="form-group m-form__group">
                        <div class="btn btn-primary filterShift" style="margin-top: 20px;">Apply</div>
                    </div>
                </div>
            </div>
            <div id="DepartmentLocationShiftAssets">
                <div class="col-md-12 row listdata">
                    

                </div>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>

<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>

<script type="text/javascript">

    var area_label = "<?=$dylabels->area_label;?>";
    var resource_label = "<?=$dylabels->resource_label;?>";

    $('#departmetnListMpm, #departmetnListMpmShiftUpdate').select2({
        placeholder:"Select "+area_label
    });
    $('#locationList, #locationShiftUpdate').select2({
        placeholder:"Select "+resource_label
    });

    $('.filterShift').on('click', function(){
        ajaxDepartmentLocationFilter();
    });

    function ajaxDepartmentLocationFilter()
    {
        var shift = $("#departmentLocationAssetsShift_id").val();
        var department_id = $("#departmetnListMpmAssets").val();
        var location_id = $("#locationList").val();

        if(shift){
            $.ajax({
                type:'get',
                url:site_url+'admin/manpower/ManPowerManagementController/mpmDepartmentLocationShiftFilter',
                data:{shift:shift, department_id:department_id, location_id:location_id},
                success:function(data) {
                    
                    $("#DepartmentLocationShiftAssets").html(data);
                }
            });
        }
    }

    $("#departmetnListMpmAssets").on("change",function(e){
        e.preventDefault();
        var department_id = $(this).val();
        getLocation(department_id);
        
    });
    
    function getLocation(department_id){
        $.ajax({
            url : site_url+"admin/settings/infra/infraSettings/LocationController/locationListFromDepartment",
            type : 'GET',
            data : {department_id:department_id},
            cache: false,
            timeout: 20000,
            success : function(data) { 
                $('#locationList').find('option').remove();
                $('#locationList').append($("<option></option>").attr("value",'').text("---Select Resource---"));              
                if(data && data !='' && data !='false'){
                    var data = JSON.parse(data);
                    $.each(data, function(key, value) { 
                        var selected = "";
                        if(typeof location_id_edit !='undefined'){
                            var selected = "selected";
                        }  
                        $('#locationList').append($("<option "+selected+"></option>")
                                        .attr("value",value.location_id)
                                        .text(value.location_name)); 
                    });
                }
            
            },
            error : function(request,error)
            {
                $("#loading_ajax").hide();
                return;
            }
        });
        return false;
    }

    $(document).on('click', '.toogle-part', function(e){
        e.preventDefault();
        $(this).parent().parent().find('.locationSection').toggle();
    });
</script>