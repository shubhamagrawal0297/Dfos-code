<?php
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
?>
<?php $this->load->view("layout/header"); ?>

<div class="m-content">

    <div class="row">
        <div class="col-md-12">
            <a href="<?= site_url(); ?>admin/module/list/controls/<?= $module_id ?>" class="btn btn-secondary mb-2 ml-0">Back</a>
            <div class="m-portlet m-portlet--tab">
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title">
                            <span class="m-portlet__head-icon m--hide">
                                <i class="la la-gear"></i>
                            </span>
                            <h3 class="m-portlet__head-text">
                                Performance Report Setting Add
                            </h3>
                        </div>
                    </div>
                </div>
                <?php $this->load->view("layout/flash_messages"); ?>
                <!--begin::Form-->
                <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?= site_url(); ?>admin/module/ModuleController/addPerformanceSetting" enctype="multipart/form-data">

                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                    <?php if (isset($module_id)) { ?>
                        <input type="hidden" name="module_id" value="<?= $module_id; ?>">
                    <?php } ?>

                    <div class="m-portlet__body">

                        <div class="form-group m-form__group row">
                            <label for="example-email-input" class="form-label">
                                Report Name<span id="alert">*</span>
                            </label>
                            <input class="form-control m-input" type="text" value="<?= (!empty($report_list[0]) && isset($report_list[0]) ? $report_list[0]->report_title : '') ?>" id="example-email-input" name="report_name" required="">
                        </div>
                        <div class="form-group m-form__group row table-responsive">
                            <table class="table table-bordered table-hover" id="sample_1" style="width:100%;">
                                <thead>
                                    <tr>
                                        <th><strong>Resource</strong></th>
                                        <th><strong>Tag</strong></th>
                                        <th><strong>Distinct Status</strong></th>
                                        <th><strong>Action</strong></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($report_list) && count($report_list) > 0) {
                                        $icount = 0;
                                        foreach ($report_list as $rrkey => $rrow) {

                                            $tag_list = $this->SitefunctionIot->get_data_by_id("ank_tags", "resource_id", $rrow->resource_id, "*", array("deleted_at" => "0000-00-00 00:00:00"));
                                    ?>
                                            <tr>
                                                <td>
                                                    <div class="form-group">
                                                        <input type="hidden" name="id[]" value="<?= $rrow->id; ?>">
                                                        <select class="form-control m-input" onchange="functionGetTagList(this,'0')" name="resource_id[]">
                                                            <option value="">Select Resource</option>
                                                            <?php if (!empty($resource_list)) : ?>
                                                                <?php foreach ($resource_list as $rkey => $rvalue) : ?>
                                                                    <option value="<?= $rvalue->location_id; ?>" <?= ($rrow->resource_id == $rvalue->location_id ? 'selected' : ''); ?>><?= $rvalue->location_name; ?></option>
                                                                <?php endforeach; ?>
                                                            <?php endif; ?>
                                                        </select>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="form-group">
                                                        <select class="form-control m-input" id="tag_id_0" name="tag_ids[]">
                                                            <option value="">Select Tag</option>
                                                            <?php if (!empty($tag_list)) : ?>
                                                                <?php foreach ($tag_list as $tkey => $tvalue) : ?>
                                                                    <option value="<?= $tvalue->tag_id; ?>" <?= ($rrow->tag_id == $tvalue->tag_id ? 'selected' : ''); ?>><?= $tvalue->tag_type; ?></option>
                                                                <?php endforeach; ?>
                                                            <?php endif; ?>
                                                        </select>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="form-check">
                                                        <input class="form-check-input ml-4" name="distinct_status[<?= $icount; ?>]" type="checkbox" <?= ($rrow->distinct_status == 1 ? 'checked' : ''); ?> id="flexCheckDefault_<?= $icount; ?>"><label class="form-check-label ml-4" for="flexCheckDefault_<?= $icount; ?>">Distinct Values</label>
                                                    </div>
                                                </td>
                                                <td>
                                                    <i style="float: left;cursor: pointer;" class="fa fa-close ml-3 remove_kpi" data-id="<?= $rrow->id; ?>" data-rel="checkboxOptionTable"></i>
                                                </td>
                                            </tr>

                                        <?php $icount++;
                                        }
                                    } else { ?>
                                        <tr>
                                            <td>
                                                <div class="form-group">
                                                    <select class="form-control m-input" onchange="functionGetTagList(this,'0')" name="resource_id[]">
                                                        <option>Select Resource</option>
                                                        <?php if (!empty($resource_list)) : ?>
                                                            <?php foreach ($resource_list as $rkey => $rvalue) : ?>
                                                                <option value="<?= $rvalue->location_id; ?>"><?= $rvalue->location_name; ?></option>
                                                            <?php endforeach; ?>
                                                        <?php endif; ?>
                                                    </select>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="form-group">
                                                    <select class="form-control m-input" id="tag_id_0" name="tag_ids[]">
                                                        <option value="">Select Tag</option>
                                                    </select>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="form-check">
                                                    <input class="form-check-input ml-4" name="distinct_status[0]" type="checkbox" id="flexCheckDefault_0"><label class="form-check-label ml-4" for="flexCheckDefault_0">Distinct Values</label>
                                                </div>
                                            </td>
                                            <td>
                                                <i style="float: left;cursor: pointer;" class="fa fa-close ml-3 remove_kpi" data-id="" data-rel="checkboxOptionTable"></i>
                                            </td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                            <div class="group-btn" style="text-align: right;margin-top: 15px;">
                                <strong style="text-decoration: underline;cursor: pointer;" class="addNewKpiRow" data-rel="checkboxOptionTable">Add New Value</strong>
                                <input class="btn btn-success m-btn" type="submit" name="submit" value="Submit">
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view("layout/DatatableJsCss"); ?>
<script type="text/javascript">
    $('#sample_1').dataTable({
        "paging": false,
        "ordering": false,
        "info": false,
        "searching": false
    });
    <?php if (!empty($report_list)) { ?>
        var q_countar = "<?= count($report_list); ?>";
    <?php } else { ?>
        var q_countar = 0;
    <?php } ?>
    $(".addNewKpiRow").click(function() {
        q_countar++;
        var row_html = '<tr><td><div class="form-group"><select class="form-control m-input" onchange="functionGetTagList(this,' + q_countar + ')" name="resource_id[]"  ><option>Select Resource</option><?php if (!empty($resource_list)) : ?><?php foreach ($resource_list as $rkey => $rvalue) : ?><option value="<?= $rvalue->location_id; ?>"><?= $rvalue->location_name; ?></option><?php endforeach; ?><?php endif; ?></select></div></td><td><div class="form-group"><select class="form-control m-input" id="tag_id_' + q_countar + '" name="tag_ids[]"><option value="">Select Tag</option></select></div></td><td><div class="form-check"><input class="form-check-input ml-4" type="checkbox" name="distinct_status[' + q_countar + ']" id="flexCheckDefault_' + q_countar + '"><label class="form-check-label ml-4" for="flexCheckDefault_' + q_countar + '">Distinct Values</label></div></td><td><i style="float: left;cursor: pointer;" class="fa fa-close ml-3 remove_kpi" data-id="" data-rel="checkboxOptionTable"></i></td></tr>';
        $("#sample_1").append(row_html);
        $(".DynamicSelect2").select2();
    });
    $("#sample_1").on('click', '.remove_kpi', function() {
        var id = $(this).attr("data-id");
        if (typeof id != 'undefined' && id != '') {
            var confirm_action = confirm("Are you sure to delete!");
            if (confirm_action == true) {
                $(this).parent().parent().remove();
                delete_kpi(id);
            } else {
                return false;
            }
        } else {
            $(this).parent().parent().remove();
        }
    });

    function delete_kpi(id) {
        $.ajax({
            type: 'get',
            url: site_url + "admin/module/ModuleController/performance_report_delete",
            data: {
                id: id
            },
            success: function(data) {

            }
        });
    }

    function functionGetTagList(field, ids = "0") {
        var tag_id = "#tag_id_" + ids;
        var resource_id = $(field).val();
        $.ajax({
            url: site_url + "admin/module/ModuleController/get_tag",
            type: 'GET',
            data: {
                resource_id: resource_id
            },
            cache: false,
            timeout: 20000,
            success: function(data) {
                $(tag_id).find('option').remove();
                $(tag_id).append($("<option></option>").attr("value", '').text("Select Tag"));
                if (data && data != '' && data != 'false') {
                    var data = JSON.parse(data);
                    $.each(data, function(key, value) {
                        $(tag_id).append($("<option></option>").attr("value", value.tag_id).text(value.tag_type));
                    });
                }
            },
            error: function(request, error) {
                $("#loading_ajax").hide();
                return;
            }
        });
        return false;
    }
</script>