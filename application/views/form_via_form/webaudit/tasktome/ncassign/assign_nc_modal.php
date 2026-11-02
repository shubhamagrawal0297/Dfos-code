<!-- //@kiran@09092025#ncassigntab_itc -->
<?php $this->load->view('form_via_form/webaudit/tasktome/ncassign/sf_ncassign_modal_styles'); ?>
<style>
    .select2-dropdown {
        z-index: 100000;
    }
</style>
<div class="modal fade sf-formname-modal sf-ncassign-modal" id="assignncmodal_<?= $answerData->fvf_main_ans_id ?>" tabindex="-1" role="dialog" aria-labelledby="assignncmodalLabel_<?= $answerData->fvf_main_ans_id ?>" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content sf-formname-modal__content">
            <div class="modal-header sf-formname-modal__header">
                <div class="sf-formname-modal__header-inner">
                    <div class="sf-formname-modal__icon">
                        <img src="<?= site_url(); ?>assets/image_used/Manage.svg" width="20" alt="">
                    </div>
                    <div>
                        <h3 class="modal-title sf-formname-modal__title" id="assignncmodalLabel_<?= $answerData->fvf_main_ans_id ?>">Assign NC</h3>
                        <p class="sf-formname-modal__subtitle">Assign responsibility and target date for this NC checkpoint</p>
                    </div>
                </div>
                <button type="button" class="close sf-formname-modal__close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form method="post" action="<?= site_url() ?>admin/web/formviaform/tasktome/ncassign/assign_nc">
                <input type="hidden" name="fvf_main_ans_id" value="<?= base64_encode($answerData->fvf_main_ans_id); ?>">
                <div class="modal-body sf-formname-modal__body">
                    <div class="sf-ncassign-modal__detail-grid">
                        <div class="sf-ncassign-modal__detail-item">
                            <strong>Question</strong>
                            <span class="sf-ncassign-modal__detail-value"><?= $answerData->fvf_main_field_name ?? ""; ?></span>
                        </div>
                        <div class="sf-ncassign-modal__detail-item">
                            <strong>Score Obtained</strong>
                            <span class="sf-ncassign-modal__detail-value"><?= $answerData->answer ?? ""; ?></span>
                        </div>
                        <div class="sf-ncassign-modal__detail-item">
                            <strong>Observation</strong>
                            <span class="sf-ncassign-modal__detail-value"><?= $answerData->answer_remark ?? ""; ?></span>
                        </div>
                        <?php if ($answerData->task_responsibility_id > 0) : ?>
                            <div class="sf-ncassign-modal__detail-item">
                                <strong>NC user</strong>
                                <span class="sf-ncassign-modal__detail-value"><?= $answerData->task_responsibility_name ?? ""; ?></span>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="sf-formname-modal__field">
                        <label for="nc_id">Select NC-user</label>
                        <select class="form-control select2" name="task_responsibility_id" id="nc_id" style="width: 100%;" required>
                            <option value="">Select NC-user</option>
                            <?php
                            if ($nc_users) {
                                foreach ($nc_users as $ncuser) {
                                    $selected = ($answerData->task_responsibility_id == $ncuser->user_id) ? 'selected' : '';
                                    echo '<option value="' . $ncuser->user_id . '" ' . $selected . '>' . $ncuser->name . '</option>';
                                }
                            }
                            ?>
                        </select>
                    </div>
                    <div class="sf-formname-modal__field">
                        <label for="task_target_date_<?= $answerData->fvf_main_ans_id ?>">Target Date</label>
                        <input type="date" name="task_target_date" id="task_target_date_<?= $answerData->fvf_main_ans_id ?>" class="form-control" value="" required />
                    </div>
                    <div class="sf-formname-modal__field">
                        <label for="task_remark_<?= $answerData->fvf_main_ans_id ?>">Action Plan</label>
                        <textarea name="task_remark" id="task_remark_<?= $answerData->fvf_main_ans_id ?>" class="form-control" required></textarea>
                    </div>

                    <div class="sf-formname-modal__footer sf-ncassign-modal__footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Assign NC</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
    $("#nc_id").select2({
        dropdownParent: $('#assignncmodal_<?= $answerData->fvf_main_ans_id ?>')
    });
</script>
