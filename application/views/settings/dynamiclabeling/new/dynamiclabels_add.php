<?php $this->load->view("layout/flash_messages"); ?>
<form method="post" action="<?= site_url(); ?>admin/settings/dynamiclabel/store">
    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

    <input type="hidden" name="module_id" value="<?= $module_id; ?>">

    <style type="text/css">
        .table th {
            font-weight: bold;
        }
    </style>
    <div class="m-portlet__body pt-0">
        <table class="table table-bordered" style="width:100%">
            <thead>
                <tr>
                    <th>Default Label Name</th>
                    <th>New Label Name</th>
                </tr>
            </thead>
            <tbody>
                <?php
                foreach ($dynamiclabels as $key => $value):
                ?>

                    <tr>
                        <input type="hidden" name="dynamiclabel_id[]" value="<?= $value->dynamiclabel_id; ?>">
                        <td><?= $value->dynamiclabel_name; ?></td>
                        <td>
                            <input type="text" class="form-control" name="dynamiclabel_modulwise_name[<?= $value->dynamiclabel_id; ?>]" value="<?= $value->dynamiclabel_modulwise_name ? $value->dynamiclabel_modulwise_name : $value->dynamiclabel_name; ?>">
                        </td>
                    </tr>

                <?php endforeach; ?>
                <?php if (!$dynamiclabels): ?>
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
$labeladd = $this->input->get("labeladd");
if ($labeladd):
?>

    <hr>

    <h4 class="mt-3 mb-3">Create Default Labels</h4>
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
    <form method="post" action="<?= site_url(); ?>admin/settings/dynamiclabel/labeldefault/store">
        <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
        <input type="hidden" name="module_id" value="<?= $module_id; ?>">
        <div class="row">
            <div class="col-md-2">
                <label class="form-label">Screen Type</label>
                <select name="dynamiclabel_screen" class="form-control">
                    <option value="app">App</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Label Type</label>
                <input type="text" name="dynamiclabel_type" class="form-control" value="">
            </div>
            <div class="col-md-4">
                <label class="form-label">Default Label Name</label>
                <input type="text" name="dynamiclabel_name" class="form-control" value="">
            </div>
            <div class="col-md-4 mt-4">
                <button type="submit" class="btn btn-primary">Submit</button>
            </div>
        </div>
    </form>

<?php endif; ?>