<?php

$this->load->view("layout/flash_messages"); ?>
<form method="post" action="<?= site_url(); ?>admin/settings/reportcolumndynamic/store">
    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
    <input type="hidden" name="module_id" value="<?= $module_id; ?>">
    <input type="hidden" name="report_type" value="<?= $report_type; ?>">

    <style type="text/css">
        .table th {
            font-weight: bold;
        }
    </style>
    <?php $id = array_search('is_secondary_filter', array_column($reportcolumns, 'report_column_type'));
    if ($id !== false) {
        $value1 = $reportcolumns[$id];
    ?>

        <div class="m-portlet__body pt-0">
            <div class="row col-md-12">
                <div class="form-group col-md-6 mt-3">
                    <input type="hidden" name="report_column_id[]" value="<?= $value1->report_column_id; ?>">
                    <input type="hidden" name="report_column_modulwise_name[<?= $value1->report_column_id; ?>]"
                        value="<?= $value1->report_column_modulwise_name ? $value1->report_column_modulwise_name : $value1->report_column_name; ?>">
                    <label class="form-label"></label>
                    <div class="m-radio-inline">
                        Is Secondary Filter? &nbsp;
                        <label class="m-radio m-radio--brand">
                            <input type="radio" name="is_column_dipslay[<?= $value1->report_column_id; ?>]" value="1" <?= $value1->is_column_dipslay ? 'checked' : ''; ?>>
                            Yes
                            <span></span>``
                        </label>
                        <label class="m-radio m-radio--brand">
                            <input type="radio" name="is_column_dipslay[<?= $value1->report_column_id; ?>]" value="0" <?= !$value1->is_column_dipslay ? 'checked' : ''; ?>>
                            No
                            <span></span>
                        </label>
                    </div>
                </div>
            </div>
        <?php } ?>
        <table class="table table-bordered" id="mytab" style="width:100%">
            <thead>
                <tr>
                    <th>Default Column Name</th>
                    <th>New Column Name</th>
                    <th class="isvisible">Is Display</th>
                </tr>
            </thead>
            <tbody>
                <?php
                foreach ($reportcolumns as $key => $value):
                    if ($value->report_column_type != 'is_secondary_filter') { ?>
                        <tr>
                            <input type="hidden" name="report_column_id[]" value="<?= $value->report_column_id; ?>">
                            <td><?= $value->report_column_name; ?></td>
                            <td>
                                <input type="text" class="form-control" name="report_column_modulwise_name[<?= $value->report_column_id; ?>]" value="<?= $value->report_column_modulwise_name ? $value->report_column_modulwise_name : $value->report_column_name; ?>">
                            </td>


                            <?php if ($report_type == 'combine_checksheetaudit_report' && $value->report_column_type == 'resource') { ?>
                                <td class="isvisible">
                                    <div class="m-checkbox-inline mt-1">
                                        <label class="m-checkbox m-checkbox--brand">
                                            <input type="checkbox" name="is_column_dipslay[<?= $value->report_column_id; ?>]" value="1" <?= $value->is_column_dipslay ? "checked" : ""; ?>>
                                            <span></span>
                                        </label>
                                    </div>
                                </td>
                            <?php } else { ?>
                                <td class="isvisible">
                                    <span class="m-switch m-switch--outline m-switch--warning">
                                        <label>
                                            <input type="checkbox" name="is_column_dipslay[<?= $value->report_column_id; ?>]"
                                                value="1" <?= ($value->is_column_dipslay || !$value->report_column_module_id) ? "checked" : ""; ?>>
                                            <span></span>
                                        </label>
                                    </span>

                                </td>
                            <?php } ?>

                        </tr>
                    <?php } ?>
                <?php endforeach; ?>
                <?php if (!$reportcolumns): ?>
                    <tr>
                        <td colspan="3">
                            <center>No record found</center>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
        </div>
        <div class="m-portlet__foot m-portlet__foot--fit">
            <div class="m-form__actions">
                <div class="row">
                    <div class="col-md-12 mt-3">
                        <button type="submit" class="btn btn-success">Submit</button>
                    </div>
                </div>
            </div>
        </div>

</form>

<?php
$columnadd = $this->input->get("columnadd");
if ($columnadd):
?>

    <hr>

    <h4 class="mt-3 mb-3">Create Default Columns</h4>
    <?php if ($this->session->flashdata('success_defaultcolumn')) { ?>
        <div class="alert-success" style="margin-top: 15px; padding: 5px;text-align:center;font-size: 16px;">
            <?php echo $this->session->flashdata('success_defaultcolumn'); ?>
        </div>
    <?php } ?>
    <?php if ($this->session->flashdata('error_defaultcolumn')) { ?>
        <div class="alert-danger" style="margin-top: 15px; padding: 5px;text-align:center;font-size: 16px;">
            <?php echo $this->session->flashdata('error_defaultcolumn'); ?>
        </div>
    <?php } ?>
    <form method="post" action="<?= site_url(); ?>admin/settings/reportcolumndynamic/columndefault/store">
        <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
        <input type="hidden" name="report_type" value="<?= $report_type; ?>">
        <input type="hidden" name="module_id" value="<?= $module_id; ?>">
        <div class="row">
            <div class="col-md-4">
                <label class="form-label">Column Type</label>
                <input type="text" name="report_column_type" class="form-control" value="">
            </div>
            <div class="col-md-4">
                <label class="form-label">Default Column Name</label>
                <input type="text" name="report_column_name" class="form-control" value="">
            </div>
            <div class="col-md-4 mt-4">
                <button type="submit" class="btn btn-primary">Submit</button>
            </div>
        </div>
    </form>

<?php endif; ?>