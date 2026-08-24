<?php
$this->load->view("layout/header");
?>
<style type="text/css">
    .info_msg_radio {
        font-size: 12px;
        font-weight: normal;
        color: red;
    }

    .question_name {
        border: none;
        padding: 0px;
        margin: 0px;
        overflow: auto;
        width: 300px !important;
        resize: none;
    }

    input.form-control {
        /*border-radius: 30px;
        border-color: #2484C5 !important;
        border-width: 3px;*/
        width: 40%;
    }

    .form-group.m-form__group.row {
        padding-top: 5px;
        padding-bottom: 5px;
        padding-left: 40px;
    }

    .radio>input {
        position: absolute;
        z-index: -1;
        opacity: 0;
    }

    .radio img {
        width: 35px;
        height: 35px;
        /*background-color: #ccc;*/
        padding: 3px;
        border-radius: 0px;
        margin-right: 5px;
        cursor: pointer;
    }

    .innerElements {
        margin-left: 10%;
    }

    .btn.btn-secondary {
        margin-left: 2%;
        /*border-radius: 20px;
        border-color: #2484C5 !important;
        border-width: 3px;*/
    }

    .removeQuestion,
    .addQuestion,
    .removeSection {
        /*background-color: #2484C5 !important; color: #fff;*/
    }

    .la-plus,
    .la-minus {
        /*color: #fff !important;*/
    }

    .addSection {
        margin-left: 0 !important;
    }

    .removeSection {
        float: right;
        margin-top: -25px;
    }

    /* The Modal (background) */
    .modal,
    .quesInfoModal,
    .modalPreview {
        display: none;
        /* Hidden by default */
        position: fixed;
        /* Stay in place */
        z-index: 1;
        /* Sit on top */
        left: 0;
        top: 0;
        width: 100%;
        /* Full width */
        height: 100%;
        /* Full height */
        overflow: auto;
        /* Enable scroll if needed */
        background-color: rgb(0, 0, 0);
        /* Fallback color */
        background-color: rgba(0, 0, 0, 0.4);
        /* Black w/ opacity */
    }

    /* Modal Content/Box */
    .modal-content,
    .modal-content-preview {
        background-color: #fefefe;
        margin: 7% auto;
        /* 15% from the top and centered */
        padding: 20px;
        border: 1px solid #888;
        width: 80%;
        /* Could be more or less, depending on screen size */
        margin-left: 15%;
    }

    /* The Close Button */
    .close {
        color: #aaa;
        float: right;
        font-size: 28px;
        font-weight: bold;
    }

    .close:hover,
    .close:focus {
        color: black;
        text-decoration: none;
        cursor: pointer;
    }

    .hiddenTypes {
        display: none;
    }

    input[type="radio"]:checked+span img {
        /*background-color: rgb(31,115,188);*/
    }

    .creationSection {
        background-color: #fff;
        padding: 30px 5px;
        margin-bottom: 20px;
        box-shadow: 0px 1px 18px -2px #ccc;
    }

    .m-portlet__foot.m-portlet__foot--fit {
        background-color: #fff;
    }

    span.select2.select2-container.select2-container--default:not(:first-of-type) {
        display: none;
    }

    .modalBodyContent input.form-control {
        width: 100%;
    }
</style>

<div class="m-content">
    <?php $this->load->view('module/module_new/module_header'); ?>
    <?php $this->load->view('module/module_new/module_sub_header'); ?>
    <br>
    <a href="<?= site_url(); ?>admin/module/list/controls/<?= $module_id ?>" class="btn btn-white mb-2 ml-0">Back</a>


    <!-- Mainform infra start -->
    <div class="m-portlet__body pt-0 bg-white mt-20 rounded-12">
        <div class="m-portlet m-portlet--tab">

            <div class="m-portlet__head">
                <div class="m-portlet__head-caption">
                    <div class="m-portlet__head-title">
                        <span class="m-portlet__head-icon m--hide">
                            <i class="la la-gear"></i>
                        </span>

                        <h4 class="m-portlet__head-text" style="text-align: center;color: darkblue;"><?= (!empty($moduleData) ? $moduleData->module_name : ''); ?><div>
                        </h4>

                    </div>
                </div>
            </div>
            <div class="m-portlet__head">
                <div class="m-portlet__head-caption">
                    <div class="m-portlet__head-title">
                        <span class="m-portlet__head-icon m--hide">
                            <i class="la la-gear"></i>
                        </span>
                        <h3 class="m-portlet__head-text">
                            Add Group Label
                        </h3>
                    </div>
                </div>
            </div>
            <?php $this->load->view("layout/flash_messages"); ?>
            <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?= site_url('admin/module/ModuleController/groupSettingAdd'); ?>">
                <input type="hidden" name="module_id" value="<?= $module_id; ?>">
                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                <div class="m-portlet__body">
                    <div class="col-md-12 row">
                        <div id="CheckboxDiv" class="col-md-12 ml-2">
                            <table class="table table-bordered" id="sample_1">
                                <thead>
                                    <tr>
                                        <th>Group Label</th>
                                        <th>Resource</th>
                                        <th>Group Order</th>
                                        <th>Background color</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($group_data)) {
                                        $j_count = 0; ?>
                                        <?php foreach ($group_data as $key => $row) {
                                            $j_count++; ?>
                                            <tr>
                                                <td>
                                                    <input type="hidden" name="group_id[<?= $key; ?>]" value="<?= $row->group_id; ?>">
                                                    <input type="text" name="group_label[<?= $key; ?>]" value="<?= $row->group_name; ?>" class="form-control" style="width: 96%;float: left;">

                                                </td>
                                                <?php if (!empty($moduleData) && $moduleData->module_type == 'audit') : ?>
                                                    <td>
                                                        <div class="form-group">
                                                            <select class="form-control m-input" name="resource_id[<?= $key; ?>]">
                                                                <option value="">Select Resource</option>
                                                                <?php if (!empty($resource_list)) : ?>
                                                                    <?php foreach ($resource_list as $rkey => $rrow) : ?>
                                                                        <option value="<?= $rrow->location_id; ?>" <?= (!empty($row->resource_id) && $row->resource_id == $rrow->location_id ? 'selected' : ''); ?>><?= $rrow->location_name; ?></option>
                                                                    <?php endforeach; ?>
                                                                <?php endif; ?>
                                                            </select>
                                                        </div>
                                                    </td>
                                                <?php endif; ?>
                                                <td>
                                                    <div class="form-group">
                                                        <input type="number" class="form-control m-input" name="group_order[<?= $key; ?>]" value="<?= (!empty($row->group_order) ? $row->group_order : $j_count); ?>">
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="form-group">
                                                        <input type="color" class="m-input" name="background_color[<?= $key; ?>]" value="<?= (!empty($row->background_color) ? $row->background_color : '#ffffff'); ?>">
                                                    </div>
                                                </td>
                                                <td>
                                                    <i style="float: left;cursor: pointer;" class="fa fa-close ml-3 removeCloneRow" data-rel="checkboxOptionTable" data-id="<?= $row->group_id; ?>"></i>
                                                </td>
                                            </tr>
                                        <?php } ?>
                                    <?php } else { ?>
                                        <tr>
                                            <td>
                                                <input type="text" name="group_label[]" value="" class="form-control" style="width: 96%;float: left;">

                                            </td>
                                            <?php if (!empty($moduleData) && $moduleData->module_type == 'audit') : ?>
                                                <td>
                                                    <div class="form-group">
                                                        <select class="form-control m-input" name="resource_id[]">
                                                            <option value="">Select Resource</option>
                                                            <?php if (!empty($resource_list)) : ?>
                                                                <?php foreach ($resource_list as $rkey => $rrow) : ?>
                                                                    <option value="<?= $rrow->location_id; ?>"><?= $rrow->location_name; ?></option>
                                                                <?php endforeach; ?>
                                                            <?php endif; ?>
                                                        </select>
                                                    </div>
                                                </td>
                                            <?php endif; ?>
                                            <td>
                                                <div class="form-group">
                                                    <input type="number" class="form-control m-input" name="group_order[]" value="0">
                                                </div>
                                            </td>
                                            <td>
                                                <div class="form-group">
                                                    <input type="color" class="m-input" name="background_color[]" value="#ffffff">
                                                </div>
                                            </td>
                                            <td>
                                                <!--  <i style="float: left;cursor: pointer;" class="fa fa-close ml-3 removeCloneRow" data-rel="checkboxOptionTable"></i> -->
                                            </td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                            <div class="col-md-12 ml-3 mt-3">
                                <strong style="text-decoration: underline;cursor: pointer;" class="cloneTableRow" data-rel="checkboxOptionTable">Add New Value</strong>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="m-portlet__foot m-portlet__foot--fit">
                    <div class="m-form__actions">
                        <div class="row">
                            <div class="col-md-12 mt-3">
                                <button type="Submit" class="btn btn-success mt-4">Submit</button>
                            </div>
                        </div>
                    </div>
                </div>

            </form>
        </div>

    </div>
    <!-- infat end -->

</div>


<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view("layout/DatatableJsCss"); ?>
<?php $this->load->view("layout/newDesignJsCss"); ?>
<script type="text/javascript" src="<?= site_url(); ?>assets/externaljscss/jquery/jquery.serializejson.min.js"> </script>

<script src="<?= site_url(); ?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>

<script type="text/javascript">
    $('#sample_1').dataTable({
        "paging": false,
        "ordering": false,
        "info": false,
        "searching": false
    });
    $(document).ready(function() {
        $(".cloneTableRow").click(function() {
            // $("#groupLabelTable").append('<tr valign="top"><td><input type="text" name="group_label[]" value="" class="form-control" style="width: 96%;float: left;"><i style="float: left;cursor: pointer;" class="fa fa-close ml-3 removeCloneRow" data-rel="checkboxOptionTable"></i></td></tr>');
            $("#sample_1").append('<tr valign="top"><td><input type="text" name="group_label[]" value="" class="form-control" style="width: 96%;float: left;"></td><?php if (!empty($moduleData) && $moduleData->module_type == 'audit') : ?><td><div class="form-group"><select class="form-control m-input" name="resource_id[]"><option value="">Select Resource</option><?php if (!empty($resource_list)) : ?><?php foreach ($resource_list as $rkey => $rrow) : ?><option value="<?= $rrow->location_id; ?>"><?= $rrow->location_name; ?></option><?php endforeach; ?><?php endif; ?></select></div></td><?php endif; ?><td><div class="form-group"><input type="number" class="form-control m-input"  name="group_order[]" value="0"></div></td><td><div class="form-group"><input type="color"  name="background_color[]" value="#ffffff" ></div></td><td><i style="float: left;cursor: pointer;" class="fa fa-close ml-3 removeCloneRow" data-rel="checkboxOptionTable"></i></td></tr>');
        });
        $("#sample_1").on('click', '.removeCloneRow', function() {
            var id = $(this).attr("data-id");
            if (typeof id != 'undefined') {
                var confirm_action = confirm("Are you sure to delete!");
                if (confirm_action == true) {
                    $(this).parent().parent().remove();
                    removeCloneRowFromDatabase(id);
                } else {
                    return false;
                }
            } else {
                $(this).parent().parent().remove();
            }
        });
    });

    function removeCloneRowFromDatabase(group_id) {
        $.ajax({
            type: 'get',
            url: site_url + "admin/module/ModuleController/removeModuleGroupLabel",
            data: {
                group_id: group_id
            },
            success: function(data) {

            }
        });
    }
</script>
<!-- end -->