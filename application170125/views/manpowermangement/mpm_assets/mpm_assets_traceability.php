<?php $this->load->view("layout/header");?>
<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID']; 
$dylabels = $this->Sitefunction->getDynamicLables();
?>

<div class="m-content">
    
    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <span class="m-portlet__head-icon m--hide">
                        <i class="la la-gear"></i>
                    </span>
                    <h3 class="m-portlet__head-text">
                        Man Power Assets Traceability
                    </h3>
                </div>
            </div>
        </div>
        <div class="m-portlet__body">

            <div class="col-md-12 row">
                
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
                        <select class="form-control" id="locationList" name="location_id" required>
                            <option value="">---Select <?=$dylabels->resource_label;?>---</option>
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
                <div class="col-md-3">
                    <label for="example-email-input" class="form-label">Date<span id="alert">*</span></label>
                    <input type="date" name="date_filter" id="date_filter" value="" class="form-control" required="">
                </div>
                <div class="col-md-2">
                    <div class="form-group m-form__group">
                        <div class="btn btn-primary filterShift" style="margin-top: 20px;">Apply</div>
                    </div>
                </div>
            </div>
            
            <!--begin: Datatable -->
            <div id="TableData">
                
            </div>
            <br>
            
            <!--end: Datatable -->
        </div>
    </div>
    
</div>

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>

<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>

<script type="text/javascript">

    var area_label = "<?=$dylabels->area_label;?>";
    var resource_label = "<?=$dylabels->resource_label;?>";

    $('#departmetnListMpmAssets').select2({
        placeholder:"Select "+area_label
    });
    $('#locationList').select2({
        placeholder:"Select "+resource_label
    });

    var oTable = $('#html_table').dataTable({
        stateSave: true,
        order: [],
        dom: 'lBfrtip',
        "paging": true,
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
            "paging": true,
            buttons: [
                {extend: 'excel', text: 'Export to Excel'}  //'excel'
            ],
        });
    });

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

    $('.filterShift').on('click', function(){
        ajaxTraceabilityFilter();
    });

    function ajaxTraceabilityFilter()
    {
        var date = $("#date_filter").val();
        var department_id = $("#departmetnListMpmAssets").val();
        var location_id = $("#locationList").val();

        if(date){
            $.ajax({
                type:'get',
                url:site_url+'admin/manpower/ManPowerManagementController/mpmtraceabilityFilter',
                data:{date:date, department_id:department_id, location_id:location_id},
                success:function(data) {
                    
                    $("#TableData").html(data);
                }
            });
        }
    }

</script>
