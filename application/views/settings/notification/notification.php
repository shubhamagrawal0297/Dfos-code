<?php $this->load->view("layout/header");?>
<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
$company_id = $this->session->userdata('company_data')['company_id'];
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
                                Notification
                            </h3>
                        </div>
                    </div>
                </div>
                <div class="m-portlet__body">

                    <?php $this->load->view("layout/flash_messages"); ?>
                    <form name="form2" id="form2" method="post" id="notificaiton_form" action="<?=site_url();?>admin/custom/notification/sent">

                        <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                        
                        <input type="hidden" name="tablename" parsley-trigger="change" required id="tablename" value="notification" form="form2">
                    </form>

                    <div class="m-form m-form--fit">

                        <?php if($user_role ==2) { ?>
                        <div class="row col-md-12" style="margin-top: 20px;">
                            <div class="col-md-6">
                                <div class="form-group m-form__group row">
                                    <label for="example-text-input" class="form-label">
                                        Site <span class="required-star">*</span>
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
                                        Plant <span class="required-star">*</span>
                                    </label>
                                    <select class="form-control m-select2" id="plantList_user" name="plant_id" required form="form2">
                                        
                                    </select>
                                </div>
                            </div>

                        </div>
                        <?php }?>

                        <!-- <div class="row col-md-12" id="ModuleDiv" style="margin-top: 20px;" >
                            <div class="col-md-6">
                                <div class="form-group m-form__group row">
                                    <label for="example-text-input" class="form-label">
                                        Module Groups
                                    </label>
                                    <select class="form-control m-select2" id="module_groups" name="module_group_id[]" multiple="">
                                        <option value="">Select Group</option>
                                        <?php foreach ($module_groups as $key => $value) {
                                        ?>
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
                                    <select class="form-control m-select2" id="user_modules" name="user_modules[]" multiple>
                                    </select>
                                </div>
                            </div>
                        </div> -->

                        <div class="row col-md-12" id="DepartmentLocationDiv" style="margin-top: 20px;">
                            <div class="col-md-6">
                                <div class="form-group m-form__group row">
                                    <label for="example-text-input" class="form-label">
                                        Title <span class="required-star">*</span>
                                    </label>
                                    <input type="text" name="title" value="" class="form-control m-select2" id="notification_title" required="" form="form2">
                                </div>
                            </div>
                        </div>
                        <div class="row col-md-12" id="DepartmentLocationDiv" style="margin-top: 20px;">
                            <div class="col-md-6">
                                <div class="form-group m-form__group row">
                                    <label for="example-text-input" class="form-label">
                                        Description <span class="required-star">*</span>
                                    </label>
                                    <textarea name="description" value="" class="form-control m-select2" id="notification_descp" required="" form="form2" rows="5"></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="row col-md-12" id="Email" style="margin-top: 20px;">
                            <div class="col-md-6">
                                <div class="form-group m-form__group row">
                                    <label class="m-checkbox m-checkbox--focus">
                                        <input type="checkbox" name="email" value="1" form="form2">
                                        Email 
                                        <span></span>
                                    </label>
                                </div>
                            </div>
                        </div>
                        
                    </div>
                           
                       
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
                                        Employee ID
                                    </th>
                                    <th>
                                        Company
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

<!-- <script src="<?=site_url();?>assets/js/serverJS/select2AjaxCall_user.js?<?=time();?>" type="text/javascript"></script> -->

<script type="text/javascript">

    $('#siteList_user').select2({
        placeholder:"Select Site"
    });  
    $('#plantList_user').select2({
        placeholder:"Select Plant"
    });
    // $('#module_groups').select2({
    //     placeholder:"Select Module Groups"
    // });
    // $('#user_modules').select2({
    //     placeholder:"Select Modules"
    // });
</script>

<script type="text/javascript">
    var oTable = $('#sample_1').dataTable({
        stateSave: true,
        order: [],
        dom: 'lBfrtip',
        responsive: true,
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
            responsive: true,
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

    
    /*$('#module_groups').on('select2:select', function(e) {
        var module_group_id=   e.params.data.id;
        if(module_group_id && module_group_id !=''){
            getModuleFromGroupFilter(module_group_id,"add");


            var modules_group_id = $('#module_groups').val();
            <?php if($user_role ==2) { ?>
            var plant_id = $("#plantList_user").val();
            <?php }?>
            getPlantUserList(plant_id, module_id='', modules_group_id);
        }   
    });
    $('#module_groups').on('select2:unselect', function(e) {
        var module_group_id=   e.params.data.id;//currently removed value
        if(module_group_id && module_group_id !=''){
            getModuleFromGroupFilter(module_group_id,"remove");


            var modules_group_id = $('#module_groups').val();
            <?php if($user_role ==2) { ?>
            var plant_id = $("#plantList_user").val();
            <?php }?>
            getPlantUserList(plant_id, module_id='', modules_group_id);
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

    $('#user_modules').on('select2:select', function(e) {
        var module_id = $('#user_modules').val();
        var module_group_id = $('#module_groups').val();
        //alert(module_group_id);
        <?php if($user_role ==2) { ?>
        var plant_id = $("#plantList_user").val();
        <?php }?>
        getPlantUserList(plant_id, module_id, module_group_id);
    });

    $('#user_modules').on('select2:unselect', function(e) {
        var module_id = $('#user_modules').val();
        var module_group_id = $('#module_groups').val();
        //alert(module_group_id);
        <?php if($user_role ==2) { ?>
        var plant_id = $("#plantList_user").val();
        <?php }?>
        getPlantUserList(plant_id, module_id, module_group_id);
    });*/
    
</script>

<script type="text/javascript">
    var plant_id = '<?=$PLANT_ID;?>';
    <?php if($user_role ==2) { ?>
        $('#siteList_user').on('change', function() {
            var site_id = $(this).val();
            getPlantList(site_id);
        }).trigger("change");

        function getPlantList(site_id)
        {
            $.ajax({
                url : site_url+"admin/settings/infra/infraSettings/PlantController/plantListAjax",
                type : 'GET',
                data : {site_id:site_id},
                timeout: 10000,
                success : function(data) { 
                    $('#plantList_user').find('option').remove(); 
                    $('#plantList_user').append($("<option></option>").attr("value",'').text("---Select Plant---")); 
                    if(data && data !='' && data !='false'){
                        var data = JSON.parse(data);

                        $.each(data, function(key, value) {   
                             $('#plantList_user').append($("<option></option>")
                                            .attr("value",value.plant_id)
                                            .text(value.plant_name)); 
                        });

                        if(typeof plant_id !='undefined'){
                            $('#plantList_user option[value="'+plant_id+'"]').attr("selected","selected");
                        }
                    }
                },
                error : function(request,error)
                {
                    alert("Request: "+JSON.stringify(request));
                }
            });
        }
        $('#plantList_user').on('change', function() {
            var site_id = $('#siteList_user').val();
            var plants_id = $('#plantList_user').val();

            //var module_id = $('#user_modules').val();
            //var module_group_id = $('#module_groups').val();
            
            getPlantUserList(plants_id);
        });
    <?php 
    }else{?>
        getPlantUserList(plant_id);
        <?php
    }?>

    function getPlantUserList(plant_id, module_id='', module_group_id=''){
        $('#sample_1').DataTable().destroy();
        $.ajax({
            url : site_url+"admin/settings/notification/NotificationController/UserListSitePlantWise",
            type : 'GET',
            data : {plant_id:plant_id, module_id:module_id, module_group_id:module_group_id},
            timeout: 10000,
            success : function(data) { 
                $('#sample_1').dataTable();
                $("#TableData").html(data);
            }
        });
    }
</script>

