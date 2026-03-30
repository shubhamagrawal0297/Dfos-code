<!-- //@kiran@09092025#ncassigntab_itc -->
<style>
    .select2-dropdown {
        z-index: 100000;
    }
</style>
<div class="modal fade" id="assignncmodal_<?= $answerData->fvf_main_ans_id ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document" style="max-width: 700px;">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Assign NC</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form method="post" action="<?= site_url() ?>admin/web/formviaform/tasktome/ncassign/assign_nc">
                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" />
                <input type="hidden" name="fvf_main_ans_id" value="<?=base64_encode($answerData->fvf_main_ans_id);?>">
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
                        <?php if($answerData->task_responsibility_id > 0):?>
                            <div class="col-md-12">
                                <label><b>NC user</b> : <span><?=$answerData->task_responsibility_name ?? "";?></span></label>
                            </div>
                        <?php endif;?>
                    </div>
                    <div class="form-group">
                        <label for="nc_id">Select NC-user</label>
                        <select class="form-control select2" name="task_responsibility_id" id="nc_id" style="width: 100%;" required>
                            <option value="">Select NC-user</option>
                            <?php
                                if($nc_users){
                                    foreach($nc_users as $ncuser){
                                        $selected = ($answerData->task_responsibility_id == $ncuser->user_id) ? 'selected' : '';
                                        echo '<option value="'.$ncuser->user_id.'" '.$selected.'>'.$ncuser->name.'</option>';
                                    }
                                }
                            ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="nc_id">Target Date</label>
                        <input type="date" name="task_target_date" class="form-control" value="" required />
                    </div>
                    <div class="form-group">
                        <label for="nc_id">Action Plan</label>
                        <textarea name="task_remark" class="form-control" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Assign NC</button>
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