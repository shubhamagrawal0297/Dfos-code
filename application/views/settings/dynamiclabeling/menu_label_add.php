<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
?>
<?php $this->load->view("layout/header");?>
<style type="text/css">
    .col-md-6{ margin-bottom: 10px; }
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
                                Menu Labels
                            </h3>
                        </div>
                    </div>
                </div>
                <?php $this->load->view("layout/flash_messages"); ?>
                <!--begin::Form-->
                <form class="m-form m-form--fit m-form--label-align-right" id="dyna_lab_form" method="post" action="<?=site_url();?>admin/menu/labeling/store" enctype="multipart/form-data">

                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                    
                    <div class="m-portlet__body">
                        <div class="row col-md-12 mt-4">
                            <div class="col-md-6">
                                <div class="form-group m-form__group row">
                                    <label for="example-text-input" class="form-label">
                                        Modules <span class="required-star">*</span>
                                    </label>
                                    <select class="form-control m-select2" id="module_id" name="module_id" required>
                                        <option value="">---Select Modules---</option>
                                        <?php foreach ($module_list as $key => $value) {
                                            $selected_modules = isset($edit_data) && $edit_data->module_id ? explode(',',$edit_data->module_id) : array();
                                        ?>
                                        <option value="<?=$value->module_id;?>" <?=in_array($value->module_id, $selected_modules) ? "selected" : "";?>><?=$value->module_name;?></option>
                                        <?php
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>

                            <div id="dynamicMenuLabelling" class="row col-md-12" style="margin-top: 20px;"></div>
                            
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
                                    <a href="<?=site_url();?>admin/menu/label" class="btn btn-secondary">
                                        Cancel
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div> 

<?php if(isset($edit_data) && $edit_data !='') { ?>
<script type="text/javascript">
    var dlabel_id = "<?=$edit_data->dlabel_id;?>";
    var module_id_edit = "<?=$edit_data->module_id;?>";
</script>   
<?php } ?>

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>

<script type="text/javascript">
    $('#plant_list_label').select2({
        placeholder:"Select Plant"
    });
    $('#module_id').select2({
        placeholder:"Select module"
    });
</script>

<script type="text/javascript">
    $("#module_id").on("change",function(e){
        var module_group_id = $("#module_group_id").val();
        var module_id = $(this).val();
        getModulesWiseMenuList(module_group_id,module_id);
    });
    function getModulesWiseMenuList(module_group_id,module_id)
    {
        $.ajax({
            url : site_url+"admin/settings/dynamicLabeling/DynamicLabelingController/menuListFromModuleFilter",
            type : 'GET',
            timeout: 20000,
            cache: false,
            data : {module_id:module_id},
            success : function(data) { 
                console.log(data);
                $('#dynamicMenuLabelling').html(data);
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