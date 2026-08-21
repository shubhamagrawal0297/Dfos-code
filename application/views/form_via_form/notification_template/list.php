<?php
$this->load->view("layout/header");
?>
<style type="text/css">
    .alert-danger {
        font-size: 15px;
    }
</style>
<div class="m-content">
    <div class="row">
        <div class="col-md-12">
            <a class="btn btn-secondary mb-2" href="<?= site_url(); ?>admin/module/list/controls/<?= $module_id ?>">Back</a>
            <div class="m-portlet m-portlet--tab">
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title">
                            <span class="m-portlet__head-icon m--hide">
                                <i class="la la-gear"></i>
                            </span>
                            <h3 class="m-portlet__head-text">
                                Notify Templates : <?= $module_data->module_name; ?>
                            </h3>
                        </div>
                    </div>
                </div>
                <div class="m-portlet__body pt-0">
                    <?php $this->load->view("layout/flash_messages"); ?>
                    <div class="reportColumns col-md-12 mt-3">
                        <form method="post" action="<?= site_url(); ?>admin/formviaform/notification/template-store">
                            <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                            <input type="hidden" name="module_id" value="<?= $module_id; ?>">
                            <?php if ($edit_data) : ?>
                                <input type="hidden" name="id" value="<?= $edit_data->id; ?>">
                            <?php endif; ?>
                            <div class="row col-md-12">
                                <div class="col-md-12 mb-3">
                                    <label class="form-label">Templates</label>
                                    <select class="form-control m-select2" id="template_id" name="template_id" style="width: 100%;">
                                        <option value="">No Template</option>
                                        <?php foreach ($templates as $tpl) : ?>
                                            <option value="<?= $tpl->id; ?>" <?= $template_id == $tpl->id ? 'selected' : ''; ?>><?= $tpl->name; ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-12 mt-3">
                                    <p><strong>Note:</strong> Defining dynamic variable Ex. ( {form_name} , {audited_by} , {date} , {approver_name} , {approve_status} , {approver_remark} , {approved_at} , {target_date} , {task_remark} , {answer} , {task_status} , {taskuser_name} , {task_completion_image} , {task_closedby} , {audit_id}, {form_id} )</p>
                                    <label>Push Notify Message</label>
                                    <textarea class="form-control" name="subject"><?= $edit_data->subject ?? ""; ?></textarea>
                                </div>
                                <div class="col-md-12 mt-3">
                                    <label>Mail Template</label>
                                    <textarea class="summernote form-control" name="message" rows="6"><?= $edit_data->content ?? ""; ?></textarea>
                                </div>
                                <div class="col-md-12 mt-3">
                                    <label class="form-label">CC users</label>
                                    <select class="form-control m-select2" id="cc_user_ids" name="cc_user_ids[]" style="width: 100%;" multiple>
                                        <option value="">No User</option>
                                        <?php foreach ($users as $usr) : ?>
                                            <option value="<?= $usr->user_id; ?>" <?= $edit_data->cc_user_ids && in_array($usr->user_id, explode(',', $edit_data->cc_user_ids)) ? 'selected' : ''; ?>><?= $usr->name; ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-12 mt-3">
                                    <button type="Submit" class="btn btn-success">Submit</button>
                                    <button type="reset" class="btn btn-secondary">Cancel</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view("layout/DatatableJsCss"); ?>
<script src="<?= site_url(); ?>assets/demo/demo3/custom/components/forms/widgets/summernote.js" type="text/javascript"></script>
<script src="<?= site_url(); ?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>
<script type="text/javascript">
    $("#template_id").select2();
    $("#cc_user_ids").select2();
    $('#sample_1').dataTable({
        order: [],
        aoColumnDefs: [{
            bSortable: false,
            aTargets: [-1]
        }]
    });
    $("#template_id").change(function(e) {
        window.location = `${site_url}admin/formviaform/notification/template/<?= $module_id; ?>?template_id=${$(this).val()}`;
    });
</script>