<?php $this->load->view("layout/header");?>
<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID']; 
$dylabels = $this->Sitefunction->getDynamicLables();
?>

<div class="m-content">
    <div class="row">
        <div class="col-md-12">
            <div class="m-portlet m-portlet--mobile">
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title">
                            <span class="m-portlet__head-icon m--hide">
                                <i class="la la-gear"></i>
                            </span>
                            <h3 class="m-portlet__head-text">
                                Manage Assigned Users
                            </h3>
                        </div>
                    </div>
                </div>
                <div class="m-portlet__body">

                    <?php $this->load->view("layout/flash_messages"); ?>
                    <form name="form2" id="form2" method="post" action="<?=site_url();?>admin/assigned/user/update">
                        <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                        <input type="hidden" name="tablename" parsley-trigger="change" required id="tablename" value="signup_temp" form="form2">
                    </form>


                    <!-- <div class="row">
                        <div class="col-md-12">-->
                            <div class="m-form m-form--fit">

                                <div class="row col-md-12">
                                    <?php if($user_role !=5) { ?>
                                    <div class="col-md-6">
                                        <div class="form-group m-form__group row">
                                            <label for="example-text-input" class="form-label">
                                                User Role
                                            </label>
                                            <select name="user_role" class="form-control m-select2" required id="userroleList" form="form2">
                                                <option value="">--Select Role----</option>
                                                <?php
                                                    $user_role_list = $this->CommonConnectionModel->getRoleList("user_role");
                                                    foreach ($user_role_list as $key => $value) {
                                                ?>
                                                    <option value="<?=$value->role_id;?>" <?=isset($edit_data) && $edit_data->user_role == $value->role_id ? 'selected' : '';?>><?=$value->role_name;?></option>
                                                <?php 
                                                    } 
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                    <?php } else{?>
                                        <input type="hidden" name="user_role" value="3" form="form2">
                                    <?php } ?>

                                    <div class="col-md-6">
                                        <div class="form-group m-form__group row">
                                            <label for="example-text-input" class="form-label">
                                                User Type
                                            </label>
                                            <select class="form-control m-select2" id="userTypeList" name="user_type" required form="form2">
                                                <option value="Normal">Normal</option>
                                                <option value="Approver">Approver</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="row col-md-12" style="margin-top: 20px;">
                                    <div class="col-md-6">
                                        <div class="form-group m-form__group row">
                                            <label for="example-text-input" class="form-label">
                                                Site
                                            </label>
                                            <select class="form-control m-select2" id="siteList_user" name="site_id" required form="form2">
                                                <option value="">---Select Site---</option>
                                                <?php
                                                $site_list = $this->Sitefunction->getIdWiseDataAllData("sites","company_id",$company_id);

                                                $i = 1;
                                                foreach ($site_list as $key => $value) {
                                                ?>
                                                
                                                <option value="<?=$value->site_id;?>" <?= ($i == 1) ? 'selected' : '';?>><?=$value->site_name;?></option>
                                                <?php
                                                $i++;
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group m-form__group row" id="plantListDiv">
                                            <label for="example-text-input" class="form-label">
                                                Plant
                                            </label>
                                            <select class="form-control m-select2" id="plantList_user" name="plant_id" required form="form2">
                                                
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="row col-md-12" id="DepartmentLocationDiv" style="margin-top: 20px;">
                                    <div class="col-md-6">
                                        <div class="form-group m-form__group row">
                                            <label for="example-text-input" class="form-label">
                                                <?=$dylabels->area_label;?>
                                            </label>
                                            <select class="form-control m-select2" id="departmentListSelect2" name="department_id[]" multiple required form="form2">
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group m-form__group row">
                                            <label for="example-text-input" class="form-label">
                                                <?=$dylabels->resource_label;?>
                                            </label>
                                            <select class="form-control m-select2" id="locationListSelect2" name="location_id[]" multiple required form="form2">
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mt-3">
                                        <div class="form-group m-form__group row">
                                            <label class="form-label">Sub Resource</label>
                                            <select class="form-control m-select2" id="subResourceList" name="subresource_id[]" multiple form="form2">
                                                <option value="">---Select Sub Resource---</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mt-3">
                                        <div class="form-group m-form__group row">
                                            <label for="example-text-input" class="form-label">
                                                Shift
                                            </label>
                                            <select class="form-control" id="asset_shift_id" name="user_shift" required form="form2">
                                                <option value="no_shift">No Shift</option>
                                                <option value="shift1">Shift 1</option>
                                                <option value="shift2">Shift 2</option>
                                                <option value="shift3">Shift 3</option>
                                                <option value="general_shift">General Shift</option>
                                            </select>   
                                        </div>
                                    </div>
                                </div>
                                <div class="row col-md-12" id="ModuleDiv" style="margin-top: 20px;" >
                                    <div class="col-md-6">
                                        <div class="form-group m-form__group row">
                                            <label for="example-text-input" class="form-label">
                                                Module Groups
                                            </label>
                                            <select class="form-control m-select2" id="module_groups" name="module_group_id[]" multiple="" form="form2">
                                                <option value="">Select Group</option>
                                                <?php foreach ($module_groups as $key => $value) {?>
                                                <option value="<?=$value->module_group_id;?>"><?=$value->module_group_name;?></option>
                                                <?php
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group m-form__group row">
                                            <label for="example-text-input" class="form-label">
                                                Modules
                                            </label>
                                            <select class="form-control m-select2" id="user_modules" name="user_modules[]" multiple form="form2">
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="row col-md-12" style="margin-top: 20px;">
                                    <div class="col-md-6">
                                        <div class="form-group m-form__group row">
                                            <label for="example-text-input" class="form-label">
                                                Department
                                            </label>
                                            <select class="form-control m-select2" id="companyDepartmentList" name="department_id" required form="form2">
                                                <option></option>
                                            <?php
                                                if(isset($company_department_list) && $company_department_list !=''){
                                                    foreach ($company_department_list as $dkey => $dvalue) {?>
                                                        <option value="<?=$dvalue->department_id?>"><?=$dvalue->department_name?></option>
                                                        <?php
                                                    }
                                                }
                                            ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                           
                        <!--</div>
                    </div> -->
                    <!-- <div class="col-md-12 row">
                        <div class="col-md-4">
                            <div class="form-group m-form__group ">
                                <label for="example-email-input" class="form-label">
                                    Company
                                </label>
                                
                                <select class="form-control" id="comapnay_id" name="company_id" required form="form2">
                                    <?php foreach ($company_list as $key => $value) {?>
                                        <option value="<?=$value->company_id;?>" ><?=$value->company_name;?></option>
                                        <?php
                                    }?>
                                </select>
                            </div>
                        </div>
                    </div> -->
                    <!--end: Search Form -->
                    <!--begin: Datatable -->
                    <div class="row"></div>
                    <div id="TableData">
                        <div class="form-group">
                            <span class="btn btn-blueButton resetFilter">Reset</span>
                        </div>
                        <table id="sample_1" class="table-bordered display nowrap" style="width:100%">
                            <thead>
                                <tr>
                                    <th>
                                        <input type="checkbox" id="selectAll" form="form2" style="width: 20px;height: 20px;" />
                                    </th>
                                    <th title="Field #2">
                                        Name
                                    </th>
                                    <th title="Field #2">
                                        Email
                                    </th>
                                    <th>
                                        Phone
                                    </th>
                                    <th>
                                        Comapny
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                            
                            </tbody>
                        </table>
                    </div>
                    <br>
                    
                    <button class="btn btn-success waves-effect waves-light" type="submit" name="submit_btn" form="form2">SUBMIT</button>&nbsp;&nbsp;
                    <!--end: Datatable -->
                </div>
            </div>
        </div>
    </div>
    
</div>

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>

<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>

<script src="<?=site_url();?>assets/js/serverJS/select2AjaxCall_user.js?<?=time();?>" type="text/javascript"></script>

<script type="text/javascript">

    var area_label = "<?=$dylabels->area_label;?>";
    var resource_label = "<?=$dylabels->resource_label;?>";

    $('#userroleList').select2({
        placeholder:"Select User Role"
    });  
    $('#departmentListSelect2').select2({
        placeholder:"Select "+area_label
    });
    $('#locationListSelect2').select2({
        placeholder:"Select "+resource_label
    });    
    $('#siteList_user').select2({
        placeholder:"Select Site"
    });  
    $('#plantList_user').select2({
        placeholder:"Select Plant"
    });    
    $('#userTypeList').select2({
        placeholder:"Select User Type"
    });
    $('#module_groups').select2({
        placeholder:"Select Module Groups"
    });
    $('#user_modules').select2({
        placeholder:"Select Modules"
    });
    $('#subResourceList').select2({
        placeholder:"Select Sub Resource"
    });
    $('#companyDepartmentList').select2({
        placeholder:"Select Department"
    });
</script>

<script type="text/javascript">
    var oTable = $('#sample_1').dataTable({
        stateSave: true,
        order: [],
        dom: 'lBfrtip',
        "paging": false,
        buttons: [
            
        ],
    }); 
    $(document).on('click', '.resetFilter', function(){
        $('#sample_1').DataTable().destroy();

        $("#sample_1").DataTable({
            stateSave: true,
            order: [],
            dom: 'lBfrtip',
            "paging": false,
            buttons: [
                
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

    $('#module_groups').on('select2:select', function(e) {
        var module_group_id=   e.params.data.id;
        if(module_group_id && module_group_id !=''){
            getModuleFromGroupFilter(module_group_id,"add");/* ex : 2,4,5 */
        }   
    });
    $('#module_groups').on('select2:unselect', function(e) {
        var module_group_id=   e.params.data.id;//currently removed value
        if(module_group_id && module_group_id !=''){
            getModuleFromGroupFilter(module_group_id,"remove");
        }
    });

    if(typeof module_group_id !='undefined'){
        var module_group_ids = module_group_id.split(",");
        getModuleFromGroupFilter(module_group_ids,"add")
    }

    function getModuleFromGroupFilter(module_group_id,calltype)
    {
        $.ajax({
            url : site_url+"admin/user/UserController/moduleListGroupIdFilter",
            type : 'GET',
            data : {module_group_id:module_group_id},
            cache: false,
            timeout: 20000,
            success : function(data) { 
                var $select_line = $('#user_modules');
                var options = $select_line.data('select2').options.options;
                if(data && data !='' && data !='false'){
                    var data = JSON.parse(data);
                    if(calltype == "remove"){
                        $.each(data, function(key, value) {
                            $("#user_modules option[value=\"" + value.module_id + "\"]").remove();
                        });
                    }else{
                        $.each(data, function(key, value) {  
                            var selected = "";
                            var edit_modules = "<?=$edit_data->user_modules;?>";
                            if(typeof edit_modules !='undefined'){
                                var edit_modules = edit_modules.split(",");
                                if(edit_modules.indexOf(value.module_id) !== -1){
                                    var selected = "selected";
                                }
                            }
                            $select_line.append($("<option "+selected+"></option>").attr("value",value.module_id).text(value.module_name)); 
                        });
                    }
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
</script>

<!-- Sub Resource -->
<script type="text/javascript">
    
    $('#locationListSelect2').on('select2:select', function(e) {
        var location_id= $(this).val();
        getApproverListLocationWise(location_id);/* ex : 2,4,5 */
    });
    $('#locationListSelect2').on('select2:unselect', function(e) {
        var location_id= $(this).val();
        getApproverListLocationWise(location_id);
    });
    $('#departmentListSelect2').on('select2:unselect', function(e) {
        var location_id= $("#locationListSelect2").val();
        getApproverListLocationWise(location_id);
    });
    
    function getApproverListLocationWise(location_id)
    {   
        var department_id = $("#departmentListSelect2").val();
        
        $.ajax({
            url : site_url+"admin/audit/ChecksheetController/ApproverListLocationWise",
            type : 'GET',
            data : {location_id:location_id,department_id:department_id},
            timeout: 10000,
            dataType: "json",
            success : function(data) { 
                var $select_line = $('#subResourceList');
                var options = $select_line.data('select2').options.options;
                $select_line.empty();
                $.each(data.subresource_list, function(key, value) {
                    $select_line.append("<option value=\"" + value.subresource_id + "\">" + value.subresource_name + "</option>");
                });
            },
            error : function(request,error)
            {
                alert("Request: "+JSON.stringify(request));
            }
        });
    }

</script>

<script type="text/javascript">
    $('#plantList_user').on('change', function() {
        var site_id = $('#siteList_user').val();
        var plants_id = $('#plantList_user').val();
        
        getUserListFromTemp(site_id,plants_id);
    }).trigger("change");

    function getUserListFromTemp(site_id,plant_id){
        $('#sample_1').DataTable().destroy();
        $.ajax({
            url : site_url+"admin/user/UserController/UserListSitePlantWiseFromTemp",
            type : 'GET',
            data : {site_id:site_id,plant_id:plant_id},
            timeout: 10000,
            success : function(data) { 
                $('#sample_1').dataTable();
                $("#TableData").html(data);
            }
        });
    }
</script>


