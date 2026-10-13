<?php $this->load->view("layout/header");?>
<div class="m-content">
    <!-- Mainquestion start -->
    <div class="row">
        <div class="col-md-12">
            <div class="m-portlet m-portlet--tab">
                <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/formviaform/main/question/assign">
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                    <input type="hidden" name="fvf_main_form_id" value="<?=$fvf_main_form_id;?>">
                    <div class="m-portlet__body">
                        <div class="col-12 row">
                            <div class="form-group m-form__group col-md-9">
                                <label>Form Main Question</label>
                                <select class="form-control" name="fvf_form_main_question" id="fvf_form_main_question">
                                    <option value=""></option>
                                    <?php
                                        foreach($formfield_list as $key => $value) {
                                    ?>
                                        <option value="<?=$value->fvf_main_field_id;?>" <?=$value->fvf_main_field_id == $fvf_form_main_question ? "selected" : "";?>><?=$value->fvf_main_field_name;?></option>
                                    <?php
                                        }
                                    ?>
                                </select>
                            </div>
                            <div class="col-3 mt-4">
                                <button type="Submit" class="btn btn-success mt-1">
                                    Submit
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- Mainquestion end section -->
    <div class="row">
        <div class="col-md-12">
            <a href="<?=site_url();?>admin/formviaform/main/list" class="btn btn-primary mb-3">Back</a>
            <div class="m-portlet m-portlet--tab">
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title">
                            <span class="m-portlet__head-icon m--hide">
                                <i class="la la-gear"></i>
                            </span>
                            <h3 class="m-portlet__head-text" style="width: 100%;">
                                Main Form Questions
                            </h3>
                            <a href="<?=site_url()?>admin/formviaform/gui/flow/create?module_flow_id=<?=(!empty($module_flow_id) ? $module_flow_id : '');?>" style="margin-top: 15px;" class=" float-right"><button type="button" class="btn btn-blueButton">Back To Workflow</button></a>
                        </div>
                    </div>
                </div>
                <?php $this->load->view("layout/flash_messages"); ?>
                <!--begin::Form-->
                <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/formviaform/main/field/store">
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                    <?php if(isset($fvf_main_field_id)) { ?>
                        <input type="hidden" name="id" value="<?=$fvf_main_field_id;?>">
                    <?php } ?>
                    <input type="hidden" name="fvf_main_form_id" value="<?=$fvf_main_form_id;?>">

                    <div class="m-portlet__body">
                        <div class="form-group m-form__group row">
                            <label for="example-email-input" class="form-label">
                                Question Name <span class="error">*</span>
                            </label>
                            <input class="form-control m-input" type="text" value="<?=isset($fvf_main_field_id) ? $edit_data->fvf_main_field_name : '';?>" name="fvf_main_field_name" required="">
                        </div>
                        <div class="ml-3">
                            
                            <input type="checkbox" name="is_nc_flag" class="ml-2" value="1" <?=(isset($edit_data) && $edit_data->is_nc_flag == 1) ? "checked": ''; ?> style="width: 18px;height: 18px;">&nbsp; Is NC Flag

                            <input type="checkbox" name="is_answer_image" class="ml-2" value="1" <?=(isset($edit_data) && $edit_data->is_answer_image == 1) ? "checked": ''; ?> style="width: 18px;height: 18px;">&nbsp; Is Answer Image

                        </div>
                        <div class="form-group m-form__group row">
                            <label for="example-email-input" class="form-label">
                                Answer Type <span class="error">*</span>
                            </label>
                            <select class="form-control" name="fvf_main_field_type" id="fvf_main_field_type">
                                <?php
                                    foreach($formfieldtype_list as $key => $value) {
                                ?>
                                    <option value="<?=$value->fvf_field_type_name;?>" <?=isset($fvf_main_field_id) && $edit_data->fvf_main_field_type == $value->fvf_field_type_name ? "selected" : "";?>><?=$value->fvf_field_type_label;?></option>
                                <?php
                                    }
                                ?>

                                <?php if(!$is_resource_question): ?>
                                    <option value="Resource" <?=isset($edit_data) && $edit_data->fvf_main_field_type == 'Resource' ? 'selected' : '';?>>Resource</option>
                                <?php endif;?>

                            </select>
                        </div>
                        <div id="answer_type_dropdown" style="<?=isset($edit_data) && $edit_data->fvf_main_field_type == 'Dropdown' ? '' : 'display: none';?>" class="row col-md-12">
                            <div class="col-md-12 dropdownClone">
                                <table class="table table-bordered" id="dropdownOptionTable">
                                    <thead>
                                        <tr>
                                            <th>Dropdown value</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                            if(isset($fvf_main_field_id) && isset($field_options) && $edit_data->fvf_main_field_type == 'Dropdown')  {
                                                foreach ($field_options as $key => $value) {
                                        ?>
                                            <tr>
                                                <td>
                                                    <input type="text" name="fvf_main_field_options[]" value="<?=$value->fvf_main_field_option_name;?>" class="form-control" style="width: 96%;float: left;">

                                                    <i style="float: left;cursor: pointer;margin-left: 10px;" class="fa fa-close" onclick="return removeCloneRow('dropdownOptionTable',this)"></i>
                                                </td>
                                            </tr>
                                        <?php
                                                }
                                            }
                                        ?>
                                        <tr>
                                            <td>
                                                <input type="text" name="fvf_main_field_options[]" value="" class="form-control" style="width: 96%;float: left;">

                                                <i style="float: left;cursor: pointer;margin-left: 10px;" class="fa fa-close" onclick="return removeCloneRow('dropdownOptionTable',this)"></i>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="col-md-12" style="margin-top: 10px;margin-left: 16px;">
                                <strong style="text-decoration: underline;cursor: pointer;" onclick="return cloneTableRow('dropdownOptionTable')">Add New Value</strong>
                            </div>
                        </div>

                        <div id="answer_type_radio" style="<?=isset($edit_data) && $edit_data->fvf_main_field_type == 'Radio' ? '' : 'display: none;';?>" class="row col-md-12">
                            <div class="col-md-12 radioClone">
                                <table class="table table-bordered" id="radioOptionTable">
                                    <thead>
                                        <tr>
                                            <th>Radio value</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                            if(isset($fvf_main_field_id) && isset($field_options) && $edit_data->fvf_main_field_type == 'Radio')  {
                                                foreach ($field_options as $key => $value) {
                                        ?>
                                            <tr>
                                                <td>
                                                    <input type="text" name="fvf_main_field_options[]" value="<?=$value->fvf_main_field_option_name;?>" class="form-control" style="width: 96%;float: left;">

                                                    <i style="float: left;cursor: pointer;margin-left: 10px;" class="fa fa-close" onclick="return removeCloneRow('radioOptionTable',this)"></i>
                                                </td>
                                            </tr>
                                        <?php
                                                }
                                            }
                                        ?>
                                        <tr>
                                            <td>
                                                <input type="text" name="fvf_main_field_options[]" value="" class="form-control" style="width: 96%;float: left;">
                                                <i style="float: left;cursor: pointer;margin-left: 10px;" class="fa fa-close" onclick="return removeCloneRow('radioOptionTable',this)"></i>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="col-md-12" style="margin-top: 10px;margin-left: 16px;">
                                <strong style="text-decoration: underline;cursor: pointer;" onclick="return cloneTableRow('radioOptionTable')">Add New Value</strong>
                            </div>
                        </div>

                        <div id="answer_type_checkbox" style="<?=isset($edit_data) && $edit_data->fvf_main_field_type == 'Checkbox' ? '' : 'display: none;';?>" class="row col-md-12">
                            <div class="col-md-12 checkClone">
                                <table class="table table-bordered" id="checkboxOptionTable">
                                    <thead>
                                        <tr>
                                            <th>Checkbox value</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                            if(isset($fvf_main_field_id) && isset($field_options) && $edit_data->fvf_main_field_type == 'Checkbox')  {
                                                foreach ($field_options as $key => $value) {
                                        ?>
                                            <tr>
                                                <td>
                                                    <input type="text" name="fvf_main_field_options[]" value="<?=$value->fvf_main_field_option_name;?>" class="form-control" style="width: 96%;float: left;">

                                                    <i style="float: left;cursor: pointer;margin-left: 10px;" class="fa fa-close" onclick="return removeCloneRow('checkboxOptionTable',this)"></i>
                                                </td>
                                            </tr>
                                        <?php
                                                }
                                            }
                                        ?>
                                        <tr>
                                            <td>
                                                <input type="text" name="fvf_main_field_options[]" value="" class="form-control" style="width: 96%;float: left;">
                                                <i style="float: left;cursor: pointer;margin-left: 10px;" class="fa fa-close" onclick="return removeCloneRow('checkboxOptionTable',this)"></i>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="col-md-12" style="margin-top: 10px;margin-left: 16px;">
                                <strong style="text-decoration: underline;cursor: pointer;" onclick="return cloneTableRow('checkboxOptionTable')">Add New Value</strong>
                            </div>
                        </div>

                        <div class="form-group m-form__group row">
                            <label for="example-email-input" class="form-label">
                                Tag Name
                            </label>
                            <select class="form-control m-select2" id="global_tag_id" name="global_tag_id">
                                <option value="">---Select Tag---</option>
                                <?php
                                    foreach ($globaltag_list as $key => $value) {
                                ?>
                                <option value="<?=$value->global_tag_id;?>"  <?=isset($edit_data) && $edit_data->global_tag_id == $value->global_tag_id ? 'selected' : '';?>><?=$value->global_tag_name;?></option>
                                <?php
                                }
                                ?>
                            </select>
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
                                    <a href="<?=site_url();?>admin/formviaform/main/field/create/<?=$fvf_main_form_id;?>" class="btn btn-secondary"> Cancel</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12" style="margin-bottom: 20px;text-align: right;">
            <a href="<?=site_url();?>admin/formviaform/main/field/orderchange/<?=$fvf_main_form_id;?>"><button class="btn btn-primary">Change Preview</button></a>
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
                        <th>Question Name</th>
                        <th>Question Type</th>
                        <th>Form Name</th>
                        <th>Question tag</th>
                        <th>Is Nc Flag</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        foreach ($formfield_list as $key => $value) {
                            $tagdata = $this->Sitefunction->getIdWiseData("global_tags","global_tag_id",$value->global_tag_id);
                    ?>
                    <tr>
                        <td><?=$value->fvf_main_field_name;?></td>
                        <td><?=$value->fvf_main_field_type;?></td>
                        <td><?=$value->fvf_main_form_name;?></td>
                        <td><?=$tagdata ? $tagdata->global_tag_name : "";?>
                        <td><?=$value->is_nc_flag == 1 ? "Yes" : "No";?></td>
                        <td>
                            <a href="<?=site_url();?>admin/formviaform/main/field/create/<?=$value->fvf_main_form_id;?>?id=<?=$value->fvf_main_field_id;?>"><i class="flaticon-edit-1 editIcon"></i></a>
                            <a href="<?=site_url();?>admin/formviaform/main/field/delete/<?=$value->fvf_main_field_id;?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon"></i></a>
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
    $('#global_tag_id').select2({
        placeholder:"Select Tag"
    });
</script>

<script type="text/javascript">
    $('#fvf_main_field_type').on('change', function (e) {
        var answer_type = $(this).val();
        if(answer_type == 'Dropdown'){
            $("#answer_type_dropdown").css("display","inline-flex");
        }else{
            $("#answer_type_dropdown").css("display","none");
        }
        if(answer_type == 'Radio'){
            $("#answer_type_radio").css("display","inline-flex");
        }else{
            $("#answer_type_radio").css("display","none");
        }
        if(answer_type == 'Checkbox'){
            $("#answer_type_checkbox").css("display","inline-flex");
        }else{
            $("#answer_type_checkbox").css("display","none");
        }
    }).trigger('change');
</script>

<script type="text/javascript">

    function cloneTableRow(id){
        var $tableBody = $("#"+id).find("tbody"),
        $trLast = $tableBody.find("tr:last"),
        $trNew = $trLast.clone();
        $trNew.find(':text').val('');
        $trLast.after($trNew);
    }

    function removeCloneRow(tableid,el){
        var rowCount = $('#'+tableid+' tbody').find('tr:visible').length;
        if(rowCount <=1) return;
        var id = $(el).attr("rel");
        if(typeof id !='undefined'){
            var confirm_action = confirm("Are you sure to delete!");
            if (confirm_action == true) {
                //removeCloneRowFromDatabase(id);
            }else{
                return false;
            }
        }
        $(el).parents("tr").fadeOut('slow', function () {
            $(el).parents("tr").empty();
            $(el).remove();
        });
    }
</script>