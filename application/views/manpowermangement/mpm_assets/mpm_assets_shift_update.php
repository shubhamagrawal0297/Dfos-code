<?php $this->load->view("layout/header");?>
<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID']; 
$dylabels = $this->Sitefunction->getDynamicLables();
?>
<style type="text/css">
    .AdInfo {
        display: flex;
        overflow: hidden;
        float: left;
        width: 80%;
        line-height: 30px;
    }
    .datepicker-orient-top{
        top: 269.6px !important;
        left: 195px !important;
        z-index: 10 !important;
        display: block !important;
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
                                Bulk Shift Update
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

                <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/mpm/shiftUpdate/csv/store" enctype="multipart/form-data">

                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                    <div class="m-portlet__body">
                            
                        <div class="col-12 row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Attendance Date<span id="alert">*</span></label>
                                    <input class="form-control form-control-inline date-picker" type="text" id="attendance_date" name="attendance_date" placeholder="Date" required="required" value="<?=date("m/d/Y");?>" />
                                  </div>
                           </div>
                            <div class="form-group m-form__group col-md-9">
                                <input class="form-control m-input" type="file" accept=".csv" value="" name="mpm_shift_update_csv_file" placeholder="Upload Shift Update File" required="" style="margin-bottom:10px;">
                                <a  href="<?=site_url();?>sample_csv/user_attendance_sample.csv" download>Download sample file</a>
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
    <div class="m-portlet__body">
        <div style="float: right;">
            <a href="<?=site_url();?>admin/mpm/assets/addRules">
                <div class="btn btn-success">Add Rules</div>
            </a>
        </div>
        <div style="clear: both;"></div>
    </div>
    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <span class="m-portlet__head-icon m--hide">
                        <i class="la la-gear"></i>
                    </span>
                    <h3 class="m-portlet__head-text">
                        Man Power Assets Shift Update
                    </h3>
                </div>
            </div>
        </div>
        <div class="m-portlet__body">
            <div class="col-md-12 row">
                <div class="col-md-2">
                    <div class="form-group m-form__group ">
                        <label for="example-email-input" class="form-label">
                            Shift
                        </label>
                        <?php $url_shift = site_url()."admin/mpm/assets/shift/update?shift=";?>
                        <select class="form-control" id="mpm_asset_shift_id" required>
                            <?php
                            foreach ($shift_list as $key => $values) {?>
                                <option value="<?=$url_shift;?><?=$values->shift_id;?>" <?= ($shift == $values->shift_id) ? 'selected' : ''?>><?=$values->shift_name?></option><?php 
                            }
                            ?>
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group m-form__group">
                        <label for="example-email-input" class="form-label">
                            <?=$dylabels->resource_label;?>
                        </label>
                        <select class="form-control" id="locationList" name="location_id" required>
                            <option value="">---Select <?=$dylabels->resource_label;?>---</option>
                            <?php
                            foreach($resource_list as $key => $value){?>
                                <option value="<?=$value->location_id;?>"><?=$value->location_name;?></option>
                                <?php
                            }
                            ?>
                        </select>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="form-group m-form__group ">
                        <label for="example-email-input" class="form-label">
                            Select Gender
                        </label>
                        <select class="form-control" id="gender">
                            <option value="">Select Gender</option>
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="form-group m-form__group">
                        <div class="btn btn-primary filterShift" style="margin-top: 20px;">Apply</div>
                    </div>
                </div>
            </div>
            <!--end: Search Form -->
            <!--begin: Datatable -->
            <?php $this->load->view("layout/flash_messages"); ?>
            <form name="form2" id="form2" method="post" action="<?=site_url();?>admin/mpm/assets/shift/update/store">

                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                
                <input type="hidden" name="tablename" parsley-trigger="change" required id="tablename" value="mpm_assets" form="form2">
            </form>
            <div id="TableData">
                <div class="form-group">
                    <span class="btn btn-blueButton resetFilter">Reset</span>
                </div>
                <table class="table table-striped table-bordered table-hover" id="html_table" width="100%">
                    <thead>
                        <tr>
                            <th>
                                <input type="checkbox" id="selectAll" form="form2" style="width: 20px;height: 20px;" />
                            </th>
                            <th title="Field #2">
                                Name
                            </th>
                            <th title="Field #2">
                                Employee Id
                            </th>
                            <th>
                                <?=$dylabels->resource_label;?>
                            </th>
                            <th>
                                Sub Resources
                            </th>
                            <th>
                                Shift
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        
                    </tbody>
                </table>
            </div>
            <br>
            <div class="col-md-12 row">
                <div class="col-md-4">
                    <div class="form-group m-form__group ">
                        <label for="example-email-input" class="form-label">
                            <strong>Change Shift</strong>
                        </label>
                        <select class="form-control" name="mpm_asset_shift" id="mpm_asset_shift" form="form2" required>
                            <?php
                            foreach ($shift_list as $key => $values) {?>
                                <option value="<?=$values->shift_id;?>"><?=$values->shift_name?></option><?php 
                            }
                            ?>
                        </select>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group m-form__group ">
                        <label for="example-email-input" class="form-label">
                            <strong><?=$dylabels->resource_label;?></strong>
                        </label>
                        <select class="form-control" id="locationShiftUpdate" name="locationShiftUpdate" form="form2">
                            <option value="">---Select <?=$dylabels->resource_label;?>---</option>
                            <?php
                            foreach($resource_list as $key => $value){?>
                                <option value="<?=$value->location_id;?>"><?=$value->location_name;?></option>
                                <?php
                            }
                            ?>
                        </select>
                    </div>
                </div>
            </div>
            <button class="btn btn-success waves-effect waves-light" type="submit" name="submit_btn" form="form2">SUBMIT</button>&nbsp;&nbsp;
        </div>
    </div>
    
</div>

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>

<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>
<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/bootstrap-datepicker.js" type="text/javascript"></script>

<script type="text/javascript">
    // $("#attendance_date").datepicker({ endDate: "today" });
    $("#attendance_date").datepicker({
        showButtonPanel: true,
        changeMonth: true,
        changeYear: true,
        endDate: "today"
    });

    var oTable = $('#html_table').dataTable({
        stateSave: true,
        order: [],
        dom: 'lBfrtip',
        "paging": false,
        buttons: [
            {extend: 'csv', text: 'Export to Csv'}  //'csv'
        ],
    }); 
    $(document).on('click', '.resetFilter', function(){
        $('#html_table').DataTable().destroy();

        $("#html_table").DataTable({
            stateSave: true,
            order: [],
            dom: 'lBfrtip',
            "paging": false,
            buttons: [
                {extend: 'csv', text: 'Export to Csv'}  //'csv'
            ],
        });
    });

    var allPages = oTable.fnGetNodes();
    
    $('#selectAll').click(function () {
        if ($(this).hasClass('allChecked')) {
            $(allPages).find('input[type="checkbox"]').prop('checked', false);
            $(".checker > span").removeClass("checked");
            //$(allPages).find('.checker > span').removeClass('checked'); // check all page
        } else {
            $(allPages).find('input[type="checkbox"]').prop('checked', true);
            $(".checker > span").addClass("checked");
            //$(allPages).find('.checker > span').addClass('checked'); // check all page
        }
        $(this).toggleClass('allChecked');
    });

    $(document).on('click',"input[name='mpm_asset_ids[]'], #selectAll", function(){
        var users = [];
        $.each($("input[name='mpm_asset_ids[]']:checked"), function(){
            users.push($(this).val());
        });
        //alert("Slected users are: " + users.join(", "));

        var userList = users.join(", ");

        $.ajax({
            type:'get',
            url:site_url+'admin/manpower/ManPowerManagementController/mpmAssetsSelectedDetails',
            data:{userList:userList},
            success:function(data) {
                console.log(data);
                $('.AdInfo').remove();
                $('<div class="AdInfo">'+data+'</div>').insertAfter('#html_table_filter');
            }
        });

    });
</script>

<script>
    $(function(){
      $('#mpm_asset_shift_id').on('change', function () {
          var url = $(this).val(); 
          if (url) { 
              window.location = url; // redirect
          }
          return false;
      });
    });
</script>

<script type="text/javascript">

    var area_label = "<?=$dylabels->area_label;?>";
    var resource_label = "<?=$dylabels->resource_label;?>";

    $('#departmetnListMpm, #departmetnListMpmShiftUpdate').select2({
        placeholder:"Select "+area_label
    });
    $('#locationList, #locationShiftUpdate').select2({
        placeholder:"Select "+resource_label
    });
    
    function shiftUpdateFilter()
    {
        $('#html_table').DataTable().destroy();
        var shift = $("#mpm_asset_shift_id").val();
        var shiftVal = shift.split('shift=');
        var department = $("#departmetnListMpm").val();
        var location = $("#locationList").val();
        var gender = $("#gender").val();

        if(shift){
            $.ajax({
                type:'get',
                url:site_url+'admin/manpower/ManPowerManagementController/mpmAssetsShiftUpdateDatabaseFilter',
                data:{shift:shiftVal[1],department:department,location:location,gender:gender},
                success:function(data) {
                    $('#html_table').dataTable();
                    $("#TableData").html(data);
                }
            });
        }
    }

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
                shiftUpdateFilter();
            },
            error : function(request,error)
            {
                $("#loading_ajax").hide();
                return;
            }
        });
        return false;
    }

    function getLocation2(department_id){
        $.ajax({
            url : site_url+"admin/settings/infra/infraSettings/LocationController/locationListFromDepartment",
            type : 'GET',
            data : {department_id:department_id},
            cache: false,
            timeout: 20000,
            success : function(data) { 
                $('#locationShiftUpdate').find('option').remove();
                $('#locationShiftUpdate').append($("<option></option>").attr("value",'').text("---Select Resource---"));              
                if(data && data !='' && data !='false'){
                    var data = JSON.parse(data);
                    $.each(data, function(key, value) { 
                        var selected = "";
                        if(typeof location_id_edit !='undefined'){
                            var selected = "selected";
                        }  
                        $('#locationShiftUpdate').append($("<option "+selected+"></option>")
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
    $("#departmetnListMpm").on("change",function(e){
        e.preventDefault();
        var department_id = $(this).val();
        getLocation(department_id);
        
    });

    $('.filterShift').on('click', function(e){
        e.preventDefault();
        shiftUpdateFilter();
    });

    /*$('#locationList').on("change",function(e){
        e.preventDefault();
        shiftUpdateFilter();
    });*/

    $("#departmetnListMpmShiftUpdate").on("change",function(e){
        e.preventDefault();
        var department_id = $(this).val();
        getLocation2(department_id);
        
    });

    if(typeof department_id_edit !='undefined'){
        getLocation(department_id_edit);
    }
</script>
