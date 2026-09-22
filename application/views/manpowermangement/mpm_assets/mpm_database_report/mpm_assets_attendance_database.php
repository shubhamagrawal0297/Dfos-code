<?php $this->load->view("layout/header");?>
<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID']; 
$dylabels = $this->Sitefunction->getDynamicLables();
?>

<style type="text/css">
    .sticky-col {
      position: sticky;
      position: -webkit-sticky;
      background-color: white;
    }

    .first-col {
      width: 200px;
      min-width: 200px;
      max-width: 200px;
      left: 0px;
    }
</style>

<div class="m-content">
    <div class="row">
        <div class="col-md-12">
            <div class="m-portlet m-portlet--tab">
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title">
                            <span class="m-portlet__head-icon m--hide">
                                <i class="la la-gear"></i>
                            </span>
                            <h3 class="m-portlet__head-text">
                                Attedance Upload
                            </h3>
                        </div>
                    </div>
                </div>

                <?php if($this->session->flashdata('success_csv')) { ?>
                    <div class="alert-success" style="margin-top: 15px; padding: 5px;text-align:center;">
                <?php echo $this->session->flashdata('success_csv'); ?>
                    </div> 
                <?php  } ?>

                <?php if($this->session->flashdata('error_csv')){  ?>
                    <div class="alert-danger" style="margin-top: 15px; padding: 5px;text-align:center;">
                <?php echo $this->session->flashdata('error_csv'); ?>
                    </div> 
                <?php } ?>

                <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/mpm/assets/attendance/store" enctype="multipart/form-data">

                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                    
                    <div class="m-portlet__body">
                        <div class="col-12 row">
                            <div class="form-group m-form__group col-md-9">
                                <input class="form-control m-input" type="file" value="" name="mpm_asset_attendance_file" placeholder="Upload Attendance" required="">
                            </div>
                            <div class="col-3">
                                <button type="Submit" class="btn btn-success">
                                    Upload
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <span class="m-portlet__head-icon m--hide">
                        <i class="la la-gear"></i>
                    </span>
                    <h3 class="m-portlet__head-text">
                        Attendance Report
                    </h3>
                </div>
            </div>
        </div>
        <div class="m-portlet__body">
            <div class="col-md-12 row">
                <div class="col-md-3">
                    <div class="form-group m-form__group">
                        <label for="example-email-input" class="form-label">
                            FromDate<span id="alert">*</span>
                        </label>
                        <input type="text" id="fromdate" class="form-control" value="<?=$fromdate;?>">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group m-form__group">
                        <label for="example-email-input" class="form-label">
                            ToDate<span id="alert">*</span>
                        </label>
                        <input type="text" id="todate" class="form-control" value="<?=date("m/d/Y");?>">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group m-form__group">
                        <label for="example-email-input" class="form-label">
                            Shift
                        </label>
                        <select id="shift_filter" class="form-control">
                            <option value="">--Select Shift--</option>
                            <?php
                                foreach ($shift_list as $key => $values) {?>
                                <option value="<?=$values->shift_id;?>"><?=$values->shift_name?></option><?php 
                            }
                            ?>
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group m-form__group row">
                        <label for="example-email-input" class="form-label">
                            <?=$dylabels->area_label;?><span id="alert">*</span>
                        </label>
                        <select class="form-control" id="departmetnListMpm" name="department_id" required>
                            <option value="">---Select <?=$dylabels->area_label;?>---</option>
                            <?php
                            foreach ($department_list as $key => $value) {
                            ?>
                                <option value="<?=$value->department_id;?>" <?=isset($mpm_asset_id) && $value->department_id == $edit_data->department_id ? 'selected' : '';?>><?=$value->department_name;?></option>
                            <?php
                            }
                            ?>
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group m-form__group row">
                        <label for="example-email-input" class="form-label">
                            <?=$dylabels->resource_label;?><span id="alert">*</span>
                        </label>
                        <select class="form-control" id="locationList" name="location_id" required>
                            <option value="">---Select <?=$dylabels->resource_label;?>---</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <button type="button" id="ApplyBtn" class="btn btn-primary" style="margin-top: 2em;">Apply</button>
                    <a href="" id="ResetBtn" class="btn btn-primary" style="margin-top: 2em;">Reset</a>
                </div>
            </div>
            <div id="TableData">
                <div class="form-group">
                    <span class="btn btn-blueButton resetFilter">Reset</span>
                </div>
                <table class="table table-striped table-bordered table-hover" id="html_table" width="100%">
                    <thead>
                        <tr>
                            <th class="sticky-col first-col" style="min-width: 200px;">
                                Name
                            </th>
                            <th>
                                <?=$dylabels->area_label;?>
                            </th>
                            <th>
                                <?=$dylabels->resource_label;?>
                            </th>
                            <th>
                                Shift
                            </th>
                            <?php
                                foreach ($dates as $key => $value) {
                                    $date_d = date("d/m/Y",strtotime($value)); 
                                    echo "<th style='background: grey !important;border-right: 1px solid white;min-width:100px;'>".$date_d."</th>";
                                }
                            ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            if(isset($mpm_assets_list) && $mpm_assets_list !=''){
                                foreach ($mpm_assets_list as $key => $value) {
                        ?>
                        <tr>
                            <td class="sticky-col first-col">
                                <?=$value->firstname." ".$value->lastname;?>
                            </td>
                            <td>
                                <?=$value->department_name;?>
                            </td>
                            <td>
                                <?=$value->location_name;?>
                            </td>
                            <td>
                                <?php $shifts = $this->Sitefunction->getIdWiseData("shifts","shift_id",$value->mpm_asset_shift);?>
                                <?= $shifts->shift_name;?>
                            </td>
                            <?php
                                foreach ($dates as $key1 => $value_date) {
                                    $array_arg = array("mpm_asset_id"=>$value->mpm_asset_id,"date"=>$value_date);
                                    $attendance_data = $this->MpmModel->getCurrentDateAttendance($array_arg);
                                    if($attendance_data){
                                        echo "<td style='color:green;'>".$attendance_data->in_time_text."</td>";
                                    }else{
                                        echo "<td style='color:red;'></td>";
                                    }
                                    /*if($attendance_data){
                                        echo "<td style='color:green;'>Yes</td>";
                                    }else{
                                        echo "<td style='color:red;'>No</td>";
                                    }*/
                                }
                            ?>
                        </tr>
                        <?php
                                }
                            }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>

<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/bootstrap-datepicker.js" type="text/javascript"></script>

<script type="text/javascript">
    $('#fromdate').datepicker({
        autoclose: true,
    });
    $('#todate').datepicker({
        autoclose: true,
    });
</script>
<script type="text/javascript">
    function attendanceReportFilter()
    {
        var fromdate = $("#fromdate").val();
        var todate = $("#todate").val();
        var shift = $("#shift_filter").val();
        var department = $("#departmetnListMpm").val();
        var location = $("#locationList").val();

        if(fromdate && todate){
            $.ajax({
                type:'get',
                url:site_url+'admin/manpower/ManPowerManagementController/mpmAssetsAttendanceDatabaseFilter',
                data:{fromdate:fromdate,todate:todate,shift:shift,department:department,location:location},
                success:function(data) {
                    $("#TableData").html(data);
                }
            });
        }
    }
    $("#ApplyBtn").on("click",function(e){
        e.preventDefault();
        attendanceReportFilter();
    });
</script>
<script type="text/javascript">
    var oTable = $('#html_table').dataTable({
        stateSave: true,
        order: [],
        dom: 'lBfrtip',
        "scrollX": true,
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}  //'excel'
        ],
    });
    $(document).on('click', '.resetFilter', function(){
        $('#html_table').DataTable().destroy();

        $("#html_table").DataTable({
            stateSave: true,
            order: [],
            dom: 'lBfrtip',
            "scrollX": true,
            buttons: [
                {extend: 'excel', text: 'Export to Excel'}  //'excel'
            ],
        });
    });
</script>

<script type="text/javascript">

    var area_label = "<?=$dylabels->area_label;?>";
    var resource_label = "<?=$dylabels->resource_label;?>";

    $('#departmetnListMpm').select2({
        placeholder:"Select "+area_label
    });
    $('#locationList').select2({
        placeholder:"Select "+resource_label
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
    $("#departmetnListMpm").on("change",function(){
        var department_id = $(this).val();
        getLocation(department_id);
    });

    if(typeof department_id_edit !='undefined'){
        getLocation(department_id_edit);
    }
</script>