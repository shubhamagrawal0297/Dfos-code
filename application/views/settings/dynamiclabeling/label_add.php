<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
?>
<?php $this->load->view("layout/header");?>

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
                                Dynamic Labels
                            </h3>
                        </div>
                    </div>
                </div>
                <?php $this->load->view("layout/flash_messages"); ?>
                <!--begin::Form-->
                <form class="m-form m-form--fit m-form--label-align-right" id="dyna_lab_form" method="post" action="<?=site_url();?>admin/dynamiclabeling/store" enctype="multipart/form-data">

                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                    
                    <input type="hidden" name="id" value="<?=isset($id) ? $id : "";?>">

                    <div class="m-portlet__body">
                        <div class="row col-md-12 mt-4">
                            <div class="col-md-12">
                                <div class="form-group m-form__group row">
                                    <label for="example-text-input" class="form-label">
                                        Modules <span class="required-star">*</span>
                                    </label>
                                    <select class="form-control m-select2" id="module_id" name="module_id[]" multiple="" required>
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
                        </div>
                        <div class="row col-md-12">
                            <div class="col-md-6 mt-3">
                                <div class="form-group m-form__group row">
                                    <label for="example-text-input" class="form-label">
                                        Area Label <span class="required-star">*</span>
                                    </label>
                                    <input type="text" name="area_label" value="<?=isset($edit_data) ? $edit_data->area_label : "";?>" class="form-control" required="">
                                </div>
                            </div>
                            <div class="col-md-6 mt-3">
                                <div class="form-group m-form__group row">
                                    <label for="example-text-input" class="form-label">
                                        Resource Label 
                                    </label>
                                    <input type="text" name="resource_label" value="<?=isset($edit_data) ? $edit_data->resource_label : "";?>" class="form-control">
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
                                    <a href="<?=site_url();?>admin/dynamiclabeling" class="btn btn-secondary">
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

    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__body">
            <div class="form-group">
                <span class="btn btn-blueButton resetFilter">Reset</span>
            </div>
            <table id="sample_1" class="table-bordered display nowrap" style="width:100%">
                <thead>
                    <tr>
                        <th>Modules</th>
                        <th>Area Label</th>
                        <th>Resource label</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        foreach ($dyamic_labellist as $key => $value) {
                            $module_group_name = "";
                            $modules = "";
                            if($value->module_id){
                                $modules = $this->User->getUserGroupsAndModules($value->module_id);
                            }
                    ?>
                    <tr>
                        <td><?=$modules ? $modules->module_name : "";?></td>
                        <td><?=$value->area_label;?></td>
                        <td><?=$value->resource_label;?></td>
                        <td>
                            <a href="<?=site_url();?>admin/dynamiclabeling?dlabel_id=<?=$value->dlabel_id;?>"><i class="flaticon-edit-1 editIcon"></i></a>
                        </td>
                    </tr>
                    <?php
                        }
                    ?>
                </tbody>
            </table>
            <!--end: Datatable -->
        </div>
    </div>
</div> 

<?php if(isset($edit_data) && $edit_data !='') { ?>
<script type="text/javascript">
    var dlabel_id = "<?=$edit_data->dlabel_id;?>";
    var module_group_id = "<?=$edit_data->module_group_id;?>";
    var module_id_edit = "<?=$edit_data->module_id;?>";
</script>   
<?php } ?>

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<script type="text/javascript">
    $('#sample_1').dataTable({
        dom: 'Bfrtip',
        order: [],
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
    $('#plant_list_label').select2({
        placeholder:"Select Plant"
    });
    $('#module_group_id').select2({
        placeholder:"Select module group"
    });
    $('#module_id').select2({
        placeholder:"Select module"
    });
</script>

<script type="text/javascript">
    $("#module_group_id").on("change",function(e){
        var module_group_id = $(this).val();
        getModulesGroupWise(module_group_id);
    });
    function getModulesGroupWise(module_group_id,dlabel_id=null)
    {
        $.ajax({
            url : site_url+"admin/settings/dynamicLabeling/DynamicLabelingController/moduleListGroupIdFilter",
            type : 'GET',
            timeout: 20000,
            cache: false,
            data : {module_group_id:module_group_id,dlabel_id:dlabel_id},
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

<?php if(isset($edit_data) && $edit_data !='') { ?>
    <script type="text/javascript">
        if(typeof module_group_id !='undefined'){
            getModulesGroupWise(module_group_id,dlabel_id);
        }
    </script>
<?php } ?>