<!-- //@kiran@09092025#ncassigntab_itc -->
<?php $this->load->view('form_via_form/webaudit/tasktome/ncassign/sf_ncassign_modal_styles'); ?>
<style>
    .select2-dropdown {
        z-index: 100000;
    }
</style>
<div class="modal fade sf-formname-modal sf-ncassign-modal" id="approvencmodal_<?= $answerData->fvf_main_ans_id ?>" tabindex="-1" role="dialog" aria-labelledby="approvencmodalLabel_<?= $answerData->fvf_main_ans_id ?>" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content sf-formname-modal__content">
            <div class="modal-header sf-formname-modal__header">
                <div class="sf-formname-modal__header-inner">
                    <div class="sf-formname-modal__icon">
                        <img src="<?= site_url(); ?>assets/image_used/tick-circle.svg" width="20" alt="">
                    </div>
                    <div>
                        <h3 class="modal-title sf-formname-modal__title" id="approvencmodalLabel_<?= $answerData->fvf_main_ans_id ?>">Approve NC</h3>
                        <p class="sf-formname-modal__subtitle">Review NC details and approve or reject the assignment</p>
                    </div>
                </div>
                <button type="button" class="close sf-formname-modal__close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form method="post" action="<?= site_url() ?>admin/web/formviaform/tasktome/ncassign/approve_nc">
                <input type="hidden" name="fvf_main_ans_id" value="<?= base64_encode($answerData->fvf_main_ans_id); ?>">
                <input type="hidden" name="fvf_main_audit_id" value="<?= base64_encode($answerData->fvf_main_audit_id); ?>">
                <input type="hidden" name="apr_type" value="<?= base64_encode($apr_type); ?>">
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
                        <div class="sf-ncassign-modal__detail-item">
                            <strong>Action Remark</strong>
                            <span class="sf-ncassign-modal__detail-value"><?= $answerData->task_remark; ?></span>
                        </div>
                        <div class="sf-ncassign-modal__detail-item">
                            <strong>Target Date</strong>
                            <span class="sf-ncassign-modal__detail-value"><?= $answerData->task_target_date != '0000-00-00' ? $answerData->task_target_date : ''; ?></span>
                        </div>
                    </div>

                    <?php if (!empty($answerData->closure_audit_ans)) : ?>
                        <hr class="sf-ncassign-modal__section-divider">
                        <div class="sf-ncassign-modal__detail-grid">
                            <?php foreach ($answerData->closure_audit_ans as $fieldId => $closureansdata) : ?>
                                <div class="sf-ncassign-modal__detail-item">
                                    <strong><?= $closureansdata->fvf_main_field_name; ?></strong>
                                    <span class="sf-ncassign-modal__detail-value"><?= $closureansdata->answer; ?></span>
                                </div>
                                <?php if ($closureansdata->answer_image) : ?>
                                    <div class="sf-ncassign-modal__detail-item">
                                        <strong>Closure Image</strong>
                                        <span class="sf-ncassign-modal__detail-value">
                                            <?php
                                            $multi_ans = explode(',', $closureansdata->answer_image);
                                            foreach ($multi_ans as $img_url) :
                                            ?>
                                                <a href="<?= $img_url; ?>" target="_blank" rel="noopener noreferrer"><img class="cursor-pointer" src="<?= $img_url; ?>" width="100" style="border-radius:8px;margin-right:8px;"></a>
                                            <?php endforeach; ?>
                                        </span>
                                    </div>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($factoryauditdata)) : ?>
                        <hr class="sf-ncassign-modal__section-divider">
                        <div class="sf-ncassign-modal__detail-grid">
                            <div class="sf-ncassign-modal__detail-item">
                                <strong><?= $factoryauditdata->fvf_main_field_name; ?></strong>
                                <span class="sf-ncassign-modal__detail-value"><?= $factoryauditdata->answer; ?> <?= $factoryauditdata->answer_remark ? '(<strong>Remark</strong> : ' . $factoryauditdata->answer_remark . ')' : ''; ?></span>
                            </div>
                            <div class="sf-ncassign-modal__detail-item">
                                <strong>Approve/Reject Date</strong>
                                <span class="sf-ncassign-modal__detail-value"><?= $factoryauditdata->created_at; ?></span>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="sf-formname-modal__field" style="margin-top: 18px;">
                        <label for="nc_approver_remark_<?= $answerData->fvf_main_ans_id ?>">Remark</label>
                        <textarea name="nc_approver_remark" class="form-control" id="nc_approver_remark_<?= $answerData->fvf_main_ans_id ?>"></textarea>
                        <div class="nc-approver-remark-error text-danger mt-2"></div>
                    </div>

                    <div class="sf-formname-modal__footer sf-ncassign-modal__footer">
                        <button type="submit" value="1" name="nc_approve_status" class="btn btn-success">Approve</button>
                        <button type="submit" value="2" name="nc_approve_status" class="btn btn-danger" onclick="return requireRemarkBeforeReject(this.form)">Reject</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
    $("#nc_id").select2({
        dropdownParent: $('#approvencmodal_<?= $answerData->fvf_main_ans_id ?>')
    });
</script>
<script>
document.getElementById("nc_approver_remark_<?= $answerData->fvf_main_ans_id ?>").addEventListener("input", function () {
    this.value = this.value.replace(/[^a-zA-Z0-9\s._]/g, '');
});
</script>
<script>
function requireRemarkBeforeReject(form){
    var remarkEl = form.nc_approver_remark;
    if(!remarkEl) return true;
    var errorEl = form.querySelector('.nc-approver-remark-error');
    if (!errorEl) {
        errorEl = document.createElement('div');
        errorEl.className = 'nc-approver-remark-error text-danger mt-2';
        remarkEl.parentNode.insertBefore(errorEl, remarkEl.nextSibling);
    }
    if (remarkEl.value.trim() === '') {
        errorEl.textContent = 'Remark is required when rejecting.';
        remarkEl.focus();
        return false;
    } else {
        errorEl.textContent = '';
    }
    return true;
}
</script>
