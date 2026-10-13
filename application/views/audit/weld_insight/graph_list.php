<?php $this->load->view("layout/header"); ?>
<div class="m-content">
    <?php $this->load->view('module/module_new/module_header'); ?>
    <?php $this->load->view('module/module_new/module_sub_header'); ?>
    <br>
    <a href="<?= site_url(); ?>admin/module/list/controls/<?= $module_id ?>" class="btn btn-white mb-2 ml-0">Back</a>
    <div class="m-portlet m-portlet--mobile mt-20 rounded-12">
        <div class="m-portlet__head bg-white">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <h3 class="m-portlet__head-text">
                        <?= (!empty($module_data) ? $module_data->module_name . ' /' : ''); ?> Weld Insight / Graph List
                    </h3>
                </div>
            </div>
        </div>
        <div class="m-portlet__body">
            <?php $this->load->view("layout/flash_messages"); ?>
            <div id="questionListFilter">
                <form method="post" action="<?= site_url('admin/weld_insight/WeldInsightController/addGraphData'); ?>">

                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                    <input type="hidden" name="module_id" value="<?= $module_id; ?>">
                    <div class="table-responsive">
                        <table id="sample_1" class="table-bordered display nowrap" style="width:100%">
                            <thead style="position: sticky;top: 0">
                                <tr>
                                    <th id="status">Action</th>
                                    <th id="status">Status</th>
                                    <th>Graph Title</th>
                                    <th>X Label</th>
                                    <th>Y Label</th>
                                    <th>Order</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($edit_list)) : ?>
                                    <?php foreach ($edit_list as $key => $row) : ?>
                                        <tr>
                                            <td>
                                                <img src="<?= site_url(); ?>assets/image_used/module_control/trash.png" class="remove_kpi" data-id="<?= $row->id ?>" data-rel="checkboxOptionTable" width="16px" style="margin-right: 4px;">

                                                <!-- <i style="float: left;cursor: pointer;margin-top:10px;" class="fa fa-close ml-3 remove_kpi" data-id="<?= $row->id ?>" data-rel="checkboxOptionTable"></i>&nbsp;&nbsp; -->
                                                <a href="javascript:void(0)" rel="<?= $row->id ?>" data-id="<?= $module_id ?>" class="btn btn-default btn_avtive" title="Add Resources"><i class="fa fa-pencil-square-o"></i></a>
                                            </td>
                                            <td id="status" style="text-align: center;">
                                                <input type="hidden" name="id[]" value="<?= $row->id ?>">
                                                <div class="form-group m-checkbox-inline">
                                                    <label class="m-checkbox m-checkbox--brand">
                                                        <input type="checkbox" name="status[<?= $key; ?>]" <?= (!empty($row->graph_status) && $row->graph_status == '1' ? 'checked' : ''); ?>>
                                                        <span></span>
                                                    </label>
                                                </div>


                                            </td>
                                            <td id="order">
                                                <input type="text" class="form-control m-input" value="<?= (!empty($row->graph_title) ? $row->graph_title : ''); ?>" name="graph_title[]">
                                            </td>
                                            <td id="order">
                                                <input type="text" class="form-control m-input" value="<?= (!empty($row->x_label) ? $row->x_label : ''); ?>" name="x_label[]">
                                            </td>
                                            <td id="order">
                                                <input type="text" class="form-control m-input" value="<?= (!empty($row->y_label) ? $row->y_label : ''); ?>" name="y_label[]">
                                            </td>
                                            <td id="order">
                                                <input type="number" class="form-control m-input" min="1" value="<?= (!empty($row->graph_order) ? $row->graph_order : '1'); ?>" name="order[]">
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else : ?>
                                    <tr>
                                        <td>
                                            <img src="<?= site_url(); ?>assets/image_used/module_control/trash.png" class="remove_kpi" data-id="" data-rel="checkboxOptionTable" width="16px" style="margin-right: 4px;">

                                            <!-- <i style="float: left;cursor: pointer;margin-top:10px;" class="fa fa-close ml-3 remove_kpi" data-id="" data-rel="checkboxOptionTable"></i>&nbsp;&nbsp; -->
                                            <!-- <a href="javascript:void(0)" class="btn btn-default btn_avtive" title="Add Resources"><i class="fa fa-pencil-square-o"></i></a> -->
                                        </td>
                                        <td id="status" style="text-align: center;">
                                            <input type="hidden" name="id[]" value="">
                                            <div class="form-group" style="display:inline-flex;">
                                                <input type="checkbox" name="status[]" style="margin-top: 12px;">
                                            </div>
                                        </td>
                                        <td id="order">
                                            <input type="text" class="form-control m-input" value="" name="graph_title[]">
                                        </td>
                                        <td id="order">
                                            <input type="text" class="form-control m-input" value="" name="x_label[]">
                                        </td>
                                        <td id="order">
                                            <input type="text" class="form-control m-input" value="" name="y_label[]">
                                        </td>
                                        <td id="order">
                                            <input type="number" class="form-control m-input" min="1" value="1" name="order[]">
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
            </div>
            <!--end: Datatable -->
        </div>
        <div class="m-portlet__foot m-portlet__foot--fit">
            <div class="m-form__actions">
                <div class="row">
                    <div class="col-md-12 mt-3">

                        <button type="button" class="btn btn-white addNewKpiRow" data-rel="checkboxOptionTable" style="border: 1px solid #6C7D91; border-radius: 6px;"><img src="<?= site_url(); ?>assets/image_used/Group 1182.svg" width="16px" style="margin-right: 4px;">Add New Value</button>

                        <input class="btn btn-success m-btn" type="submit" name="submit" value="Submit">
                    </div>
                </div>
            </div>
        </div>
        </form>

    </div>
</div>
<div class="modal fade" id="weld_insight_modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">
                    Weld Insight Graph Resource & Tag Settings
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">
                        &times;
                    </span>
                </button>
            </div>
            <div class="modal-body">
                <div class="weld_div">

                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    Close
                </button>
            </div>
        </div>
    </div>
</div>
<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view("layout/DatatableJsCss"); ?>
<?php $this->load->view("layout/newDesignJsCss"); ?>
<script src="<?= site_url(); ?>assets/demo/demo3/custom/components/forms/widgets/bootstrap-switch.js" type="text/javascript"></script>
<script type="text/javascript">
    $('#sample_1').dataTable({
        "paging": false,
        "ordering": false,
        "info": false,
        "searching": false
    });
</script>
<script type="text/javascript">
    <?php if (!empty($edit_list)) { ?>
        var q_countar = "<?= count($edit_list); ?>";
    <?php } else { ?>
        var q_countar = 0;
    <?php } ?>
    $(".addNewKpiRow").click(function() {
        q_countar++;
        // <a href="javascript:void(0)" class="btn btn-default" title="Add Resources"><i class="fa fa-pencil-square-o"></i></a>
        var row_html = '<tr><td id="status"><i style="float: left;cursor: pointer;margin-top:10px; " class="fa fa-close ml-3 remove_kpi" data-id="" data-rel="checkboxOptionTable"></i>&nbsp;&nbsp;</td><td id="status" style="text-align: center;"><input type="hidden" name="id[]" value="" ><div class="form-group" style="display:inline-flex;"><input type="checkbox" name="status[' + q_countar + ']" style="margin-top: 12px;" ></div></td><td id="order"><input type="text" class="form-control m-input" value="" name="graph_title[]"> </td><td id="order"><input type="text" class="form-control m-input" value="" name="x_label[]"></td><td id="order"><input type="text" class="form-control m-input" value="" name="y_label[]"> </td><td id="order"><input type="number" class="form-control m-input" min="1" value="1" name="order[]" ></td></tr>';
        $("#sample_1").append(row_html);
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
            url: site_url + "admin/weld_insight/WeldInsightController/graph_delete",
            data: {
                id: id
            },
            success: function(data) {

            }
        });
    }
</script>
<script type="text/javascript">
    $("#sample_1").on("click", ".btn_avtive", function() {
        var graph_id = $(this).attr("rel");
        var module_id = $(this).attr("data-id");
        if (graph_id) {
            $.ajax({
                type: 'get',
                url: site_url + 'admin/weld_insight/WeldInsightController/enableWeldInsightGraph',
                data: {
                    graph_id: graph_id,
                    module_id: module_id
                },
                success: function(response) {
                    $(".weld_div").html(response);
                    $('#weld_insight_modal').modal('toggle');
                }
            });
        }
    });
</script>