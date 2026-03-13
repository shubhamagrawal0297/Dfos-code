<!-- //@kiran@09092025#ncassigntab_itc -->
<style>
    .select2-dropdown {
        z-index: 100000;
    }
</style>
<div class="modal fade" id="approvencmodal_<?= $answerData->fvf_main_ans_id ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document" style="max-width: 700px;">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Approve NC</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form method="post" action="<?= site_url() ?>admin/web/formviaform/tasktome/ncassign/approve_nc">
                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" />
                <input type="hidden" name="fvf_main_ans_id" value="<?=base64_encode($answerData->fvf_main_ans_id);?>">
                <input type="hidden" name="fvf_main_audit_id" value="<?=base64_encode($answerData->fvf_main_audit_id);?>">
                <input type="hidden" name="apr_type" value="<?=base64_encode($apr_type);?>">
                <div class="modal-body"> 
                    <div class="form-group row">
                        <div class="col-md-12">
                            <label><b>Question</b> : <span><?=$answerData->fvf_main_field_name ?? "";?></span></label>
                        </div>
                        <div class="col-md-12">
                            <label><b>Score Obtained</b> : <span><?=$answerData->answer ?? "";?></span></label>
                        </div>
                        <div class="col-md-12">
                            <label><b>Observation</b> : <span><?=$answerData->answer_remark ?? "";?></span></label>
                        </div>
                        <div class="col-md-12">
                            <label><b>Action Remark</b> : <span><?=$answerData->task_remark;?></span></label>
                        </div>
                        <div class="col-md-12">
                            <label><b>Target Date</b> : <span><?=$answerData->task_target_date !='0000-00-00' ? $answerData->task_target_date : '';?></span></label>
                        </div>
                        <!-- Closure form answers -->
                        <?php if(!empty($answerData->closure_audit_ans)): ?>
                            <hr style="width:100%;">
                            <?php foreach($answerData->closure_audit_ans as $fieldId => $closureansdata):?>
                                <div class="col-md-12">
                                    <label><b><?=$closureansdata->fvf_main_field_name;?></b> : <span><?=$closureansdata->answer;?></span></label>
                                    <!-- @kiran@08102025#ncassigntab_itc - Show closure image in nc detail activity -->
                                    <?php if ($closureansdata->answer_image) : ?>
                                        <br>
                                        <label><b>Closure Image : </b>
                                            <span>
                                                <?php
                                                $multi_ans = explode(',', $closureansdata->answer_image);
                                                foreach ($multi_ans as $img_url) :
                                                ?>
                                                    <a href="<?= $img_url; ?>" target="_blank"><img class="cursor-pointer" src="<?= $img_url; ?>" width="100"></a>
                                                <?php
                                                endforeach;
                                                ?>
                                            </span>
                                        </label>
                                    <?php endif; ?>
                                    <!-- end@kiran@08102025 -->
                                </div>
                            <?php endforeach;?>
                        <?php endif;?>
                        <!-- end -->
                        <!-- Factory mananger data -->
                        <?php if(!empty($factoryauditdata)): ?>
                            <hr style="width:100%;">
                            <div class="col-md-12">
                                <label><b><?=$factoryauditdata->fvf_main_field_name;?></b> : <span><?=$factoryauditdata->answer;?> <?=$factoryauditdata->answer_remark ? '(<b>Remark</b> : '.$factoryauditdata->answer_remark.')' : '';?></span></label>
                            </div>
                            <div class="col-md-12">
                                <label><b>Approve/Reject Date</b> : <span><?=$factoryauditdata->created_at;?></span></label>
                            </div>
                        <?php endif;?>
                        <!-- end -->
                    </div>
                    <div class="form-group m-form__group">
                        <label>Remark</label>
                        <textarea name="nc_approver_remark" class="form-control" id="nc_approver_remark"></textarea>
                        <div class="nc-approver-remark-error text-danger mt-2"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" value="1" name="nc_approve_status" class="btn btn-success">Approve</button>
                    <button type="submit" value="2" name="nc_approve_status" class="btn btn-danger" onclick="return requireRemarkBeforeReject(this.form)">Reject</button>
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
document.getElementById("nc_approver_remark").addEventListener("input", function () {
    // Allow letters, numbers, spaces, dot and underscore
    this.value = this.value.replace(/[^a-zA-Z0-9\s._]/g, '');
});
</script>
<script>
//@kiran@03112025#ncassigntab_itc - Remarks should be made mandatory in case of rejection of NC by any Manager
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
//end@kiran@03112025#ncassigntab_itc
</script>