<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$company_id = $this->session->userdata('company_data')['company_id'];
$this->load->view("layout/header");
$dylabels = $this->Sitefunction->getDynamicLables();
?>
<!-- END: Left Aside -->
<!-- BEGIN: Subheader -->
<!-- <div class="m-subheader ">
    <div class="d-flex align-items-center">
        <div class="mr-auto">
            <h3 class="m-subheader__title m-subheader__title--separator">
                Dashboard
            </h3>
        </div>
    </div>
</div> -->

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
                                <?=$dylabels->resource_label;?> Tags Add
                            </h3>
                        </div>
                    </div>
                </div>
                <?php $this->load->view("layout/flash_messages"); ?>
                <!--begin::Form-->
                <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/global/resource/tag/store">

                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                    <?php if(isset($global_tag_id)) { ?>
                        <input type="hidden" name="global_tag_id" value="<?=$global_tag_id;?>">
                    <?php } ?>
                    <div class="m-portlet__body">
                        
                        <div class="form-group m-form__group row">
                            <label for="example-email-input" class="form-label">
                                Tag Name<span id="alert">*</span>
                            </label>
                            <input class="form-control m-input" type="text" value="<?=isset($global_tag_id) ? $edit_data->global_tag_name : '';?>" id="example-email-input" name="global_tag_name" required="">
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group m-form__group row">
                                    <label for="example-text-input" class="form-label">
                                        Site<span id="alert">*</span>
                                    </label>
                                    <select class="form-control m-select2" id="siteListTag" name="site_id" required>
                                        <option value="">---Select Site---</option>
                                        <?php
                                        $site_list = $this->Sitefunction->getIdWiseDataAllData("sites","company_id",$company_id);
                                        foreach ($site_list as $key => $value) {
                                        ?>
                                        
                                        <option value="<?=$value->site_id;?>"  <?=isset($edit_data) && $edit_data->site_id == $value->site_id ? 'selected' : '';?>><?=$value->site_name;?></option>
                                        <?php
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group m-form__group row">
                                    <label for="example-text-input" class="form-label">
                                        Plant<span id="alert">*</span>
                                    </label>
                                    <select class="form-control m-select2" id="plantListTag" name="plant_id" required>
                                        <option value="">---Select Plant---</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-4">
                            <div class="col-md-6">
                                <div class="form-group m-form__group row">
                                    <label for="example-text-input" class="form-label">
                                        Module Group<span id="alert">*</span>
                                    </label>
                                    <select class="form-control m-select2" id="modulegroup" name="module_group_id" required>
                                        <option value="">---Select Module Group---</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group m-form__group row">
                                    <label for="example-text-input" class="form-label">
                                        Modules<span id="alert">*</span>
                                    </label>
                                    <select class="form-control m-select2" id="module_id" name="module_id[]" multiple="" required>
                                        <option value="">---Select Modules---</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="m-portlet__foot m-portlet__foot--fit">
                        <div class="m-form__actions">
                            <div class="row">
                                <div class="col-2"></div>
                                <div class="col-10">
                                    <button type="Submit" class="btn btn-success">
                                        Submit
                                    </button>
                                    <button type="reset" class="btn btn-secondary">
                                        Cancel
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__body">
            
            <table id="grid" width="100%">
                <thead>
                    <tr>
                        <th>Tag Name</th>
                        <th>Tag Type</th>
                        <th>Plant</th>
                        <th>Module Group</th>
                        <th>Tag Module</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        if($gtags_list !=''){
                            
                            foreach ($gtags_list as $key => $value) {
                                
                                $plant_data = $this->Sitefunction->getIdWiseData("plants","plant_id",$value->plant_id);
                                
                                $module_groupdata = $this->CommonConnectionModel->getIdWiseData("module_groups","module_group_id",$value->module_group_id);

                                $module_ids = explode(',',$value->module_id);
                                $module_data = $this->GlobalTagsModel->getSelectedModuleName($module_ids);
                    ?>
                    <tr>
                        <td><?=$value->global_tag_name;?></td>
                        <td><?=$value->global_tag_type;?></td>
                        <td><?=$plant_data ? $plant_data->plant_name : "";?></td>
                        <td><?=$module_groupdata ? $module_groupdata->module_group_name : "";?></td>
                        <td><?=$module_data ? $module_data->module_name : "";?></td>
                        <td>
                            <a href="<?=site_url();?>admin/global/resource/tag/list?global_tag_id=<?=$value->global_tag_id;?>"><i class="flaticon-edit-1 editIcon"></i></a>
                            <a class="dt-confirm-nav" data-confirm-badge="Delete" data-confirm-message="Are you sure want to delete?" data-confirm-button="Yes, Delete" href="<?=site_url();?>admin/global/resource/tag/delete/<?=$value->global_tag_id;?>"><i class="fa fa-trash-o deleteIcon"></i></a>
                        </td>
                    </tr>
                    <?php
                            }
                        }
                    ?>
                </tbody>
            </table>
            <!--end: Datatable -->
        </div>
    </div>
</div>

<?php $this->load->view("layout/footer");?>
<?php $this->load->view('digital_twin_new/confirm_popup_assets'); ?>
<?php $this->load->view("layout/kendoui/KendoDatatableJsCss");?>
<?php $this->load->view("layout/kendoui/KendoDatatableIntialize");?>

<?php if(isset($edit_data) && $edit_data !='') { ?>
<script type="text/javascript">
    var site_id = "<?=$edit_data->site_id;?>";
    var plant_id = "<?=$edit_data->plant_id;?>";
    var module_group_id = "<?=$edit_data->module_group_id;?>";
    var module_id_edit = "<?=$edit_data->module_id;?>";
</script>   
<?php } ?>

<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>
<script type="text/javascript">
    $('#siteListTag').select2({
        placeholder:"Select Site"
    });
    $('#plantListTag').select2({
        placeholder:"Select Plant"
    });
    $('#modulegroup').select2({
        placeholder:"Select module group"
    });
    $('#module_id').select2({
        placeholder:"Select module"
    });
</script>
<script type="text/javascript">
    $("#siteListTag").on("change",function(e){
        var site_id = $(this).val();
        getPlantForTags(site_id);
    }).trigger("change");
    function getPlantForTags(site_id)
    {
        $.ajax({
            url : site_url+"admin/settings/infra/infraSettings/PlantController/plantListAjax",
            type : 'GET',
            timeout: 20000,
            cache: false,
            data : {site_id:site_id},
            success : function(data) { 
                $('#plantListTag').find('option').remove(); 
                $('#plantListTag').append($("<option></option>").attr("value",'').text("---Select Plant---")); 
                if(data && data !='' && data !='false'){
                    var data = JSON.parse(data);
                    $.each(data, function(key, value) {   
                         $('#plantListTag').append($("<option></option>")
                                        .attr("value",value.plant_id)
                                        .text(value.plant_name)); 
                    });
                    /* edit code */
                    if(typeof plant_id !='undefined'){
                        $('#plantListTag option[value="'+plant_id+'"]').attr("selected","selected");
                        getModuleGroupPlantWise(plant_id);
                    }
                    /* end */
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

    $("#plantListTag").on("change",function(e){
        var plant_id = $(this).val();
        getModuleGroupPlantWise(plant_id);
    });
    function getModuleGroupPlantWise(plant_id)
    {
        $.ajax({
            url : site_url+"admin/settings/global_tags/GlobalTagsController/moduleGroupPlantWise",
            type : 'GET',
            timeout: 20000,
            cache: false,
            data : {plant_id:plant_id},
            success : function(data) { 
                $('#modulegroup').find('option').remove(); 
                $('#modulegroup').append($("<option></option>").attr("value",'').text("---Select module group---")); 
                if(data && data !='' && data !='false'){
                    var data = JSON.parse(data);
                    $.each(data, function(key, value) {   
                         $('#modulegroup').append($("<option></option>")
                                        .attr("value",value.module_group_id)
                                        .text(value.module_group_name)); 
                    });
                    /* edit code */
                    if(typeof module_group_id !='undefined'){
                        $('#modulegroup option[value="'+module_group_id+'"]').attr("selected","selected");
                        getModulesGroupWise(module_group_id);
                    }
                    /* end */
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

    $("#modulegroup").on("change",function(e){
        var module_group_id = $(this).val();
        getModulesGroupWise(module_group_id);
    });
    function getModulesGroupWise(module_group_id)
    {
        $.ajax({
            url : site_url+"admin/settings/global_tags/GlobalTagsController/modulesGroupWise",
            type : 'GET',
            timeout: 20000,
            cache: false,
            data : {module_group_id:module_group_id},
            success : function(data) { 
                $('#module_id').find('option').remove(); 
                $('#module_id').append($("<option></option>").attr("value",'').text("---Select module---")); 
                if(data && data !='' && data !='false'){
                    var data = JSON.parse(data);
                    $.each(data, function(key, value) {   
                        /* edit code */
                        var selected = "";
                        if(typeof module_id_edit !='undefined' && module_id_edit){
                            var module_id_ex = module_id_edit.split(",");
                            if(module_id_ex.indexOf(value.module_id) !== -1){
                                var selected = "selected";
                            }
                        }
                        /* end */
                        $('#module_id').append($("<option "+selected+"></option>").attr("value",value.module_id).text(value.module_name)); 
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
</script>
