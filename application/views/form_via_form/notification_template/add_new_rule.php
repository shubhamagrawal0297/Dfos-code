<?php
$this->load->view("layout/header");
?>
<style type="text/css">
    .alert-danger {
        font-size: 15px;
    }

    .hidden {
        display: none;
    }
</style>
<div class="m-content">
    <?php $this->load->view('module/module_new/module_header'); ?>
    <?php $this->load->view('module/module_new/module_sub_header'); ?>
    <br>
    <div class="row">
        <div class="col-md-12">
            <a class="btn btn-white" style="width:75px !important" href="<?= site_url(); ?>admin/formviaform/notification/template/<?= $module_id ?>">Back</a>
            <div class="m-portlet m-portlet--tab bg-white mt-20 rounded-12">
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
                <div class="m-portlet__body">
                    <?php $this->load->view("layout/flash_messages"); ?>
                    <?php
                    $oldData = isset($_SESSION['formFields']) ? $_SESSION['formFields'] : false;
                    $editData = $edit_data ? $edit_data : false;
                    ?>
                    <div class="reportColumns">
                        <form method="post" action="<?= site_url(); ?>admin/formviaform/notification/template/save-new-rule">
                            <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                            <input type="hidden" name="module_id" value="<?= $module_id; ?>">
                            <?php if ($editData) : ?>
                                <input type="hidden" name="id" value="<?= $editData->id; ?>">
                            <?php endif; ?>
                            <div class="m-portlet__body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label">Rule Name</label>
                                            <input placeholder="Enter Rule Name" type="text" class="form-control m-input" name="rule_name" value="<?= $oldData ? $oldData['rule_name'] : ($editData ? $editData->rule_name : '') ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label">Template</label>
                                            <select class="form-control m-input m-select2" id="template_id" name="template_id" style="width: 100%;">
                                                <option value="">No Template</option>
                                                <?php foreach ($templates as $tmp) : ?>
                                                    <option value="<?= $tmp->id; ?>" <?= ($oldData ? $oldData['template_id'] : ($editData ? $editData->template_id : '')) == $tmp->id ? 'selected' : '' ?>><?= $tmp->template_name; ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>
                                    <?php
                                    $checksheetId = $oldData ? $oldData['checksheet_id'] : [];
                                    if (!$checksheetId && $editData) {
                                        $checksheetId = explode(",", $editData->checksheet_id);
                                    }
                                    ?>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label">Checksheet</label>
                                            <select class="form-control m-input m-select2" id="checksheet_id" name="checksheet_id[]" style="width: 100%;" multiple>
                                                <option value="">No Checksheet</option>
                                                <?php foreach ($checksheets as $chk) : ?>
                                                    <option value="<?= $chk->fvf_main_form_id; ?>" <?= is_array($checksheetId) && in_array($chk->fvf_main_form_id, $checksheetId) ? 'selected' : '' ?>>#<?= $chk->fvf_main_form_id; ?> - <?= $chk->fvf_main_form_name; ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label">Trigger On</label>
                                            <select class="form-control m-input m-select2" id="trigger_on_id" name="trigger_on_id" style="width: 100%;">
                                                <option value="">No Trigger</option>
                                                <?php foreach ($triggers as $tpl) : ?>
                                                    <option data-showtousers="<?= $tpl->show_to_users_field ?>" value="<?= $tpl->id; ?>" <?= ($oldData ? $oldData['trigger_on_id'] : ($editData ? $editData->trigger_on_id : '')) == $tpl->id ? 'selected' : '' ?>><?= $tpl->trigger_name; ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>
                                    <?php
                                    $ccUsers = $oldData ? $oldData['cc_user_ids'] : [];
                                    if (!$ccUsers && $editData) {
                                        $ccUsers = explode(",", $editData->cc_users);
                                    }

                                    $toUsers = $oldData ? $oldData['to_user_ids'] : [];
                                    if (!$toUsers && $editData) {
                                        $toUsers = explode(",", $editData->to_users);
                                    }
                                    ?>
                                    <div class="col-md-6 hidden to_users">
                                        <div class="form-group">
                                            <label class="form-label">To Users</label>
                                            <select class="form-control m-input m-select2" id="to_user_ids" name="to_user_ids[]" style="width: 100%;" multiple>
                                                <?php foreach ($users as $usr) : ?>
                                                    <option value="<?= $usr->user_id; ?>" <?= is_array($toUsers) && in_array($usr->user_id, $toUsers) ? 'selected' : '' ?>><?= $usr->name; ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label">CC Users</label>
                                            <select class="form-control m-input m-select2" id="cc_user_ids" name="cc_user_ids[]" style="width: 100%;" multiple>
                                                <?php foreach ($users as $usr) : ?>
                                                    <option value="<?= $usr->user_id; ?>" <?= is_array($ccUsers) && in_array($usr->user_id, $ccUsers) ? 'selected' : '' ?>><?= $usr->name; ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="m-portlet__foot m-portlet__foot--fit">
                                <div class="m-form__actions">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <button type="submit" class="btn btn-success"><?= $editData ? 'Update' : 'Submit' ?></button>
                                            <a class="btn btn-secondary" href="<?= site_url(); ?>admin/formviaform/notification/template/<?= $module_id ?>">Cancel</a>
                                        </div>
                                    </div>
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
<?php $this->load->view("layout/newDesignJsCss"); ?>
<?php $this->load->view("layout/DatatableJsCss"); ?>
<script src="<?= site_url(); ?>assets/demo/demo3/custom/components/forms/widgets/summernote.js" type="text/javascript"></script>
<script src="<?= site_url(); ?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>
<script type="text/javascript">
    $(function() {
        $(".m-select2").select2();
        $('#sample_1').dataTable({
            order: [],
            aoColumnDefs: [{
                bSortable: false,
                aTargets: [-1]
            }]
        });

        $("#trigger_on_id").change(function(e) {
            hideShowToUsers($(this).find('option:selected').data('showtousers'));
        });

        hideShowToUsers($("#trigger_on_id").find('option:selected').data('showtousers'));
    });

    function hideShowToUsers(status) {
        if (status) {
            $(".to_users").removeClass("hidden");
        } else {
            $(".to_users").addClass("hidden");
            $("#to_user_ids").val("").trigger("change");
        }
    }
</script>