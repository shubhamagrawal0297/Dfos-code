<style>
    .radio-style {
        margin-left: 30px;
    }
</style>
<form id="module_approval_form" action="<?= site_url('admin/module/ModuleApprovalController/questionSubmit'); ?>" method="post">
    <input type="hidden" name="module_id" value="<?= $module_id ?>">
    <div class="row">
        <?php foreach($questionList as $key => $question) :?>
            <div class="col-md-6">
                <div class="form-group m-form__group" style="margin-left: 15px;">
                    <b><span><?= $key + 1 ?></span>. <label><?= $question['name'] ?></label></b>
                    <div class="form-check radio-style">
                        <input class="form-check-input" type="radio" name="answers[<?= $question['id'] ?>]" value="yes" style="scale:1.3" required>
                        <label>Yes</label>
                    </div>
                    <div class="form-check radio-style">
                        <input class="form-check-input" type="radio" name="answers[<?= $question['id'] ?>]" value="no" style="scale:1.3" required>
                        <label>No</label>
                    </div>
                </div>  
            </div>
        <?php endforeach; ?>
    </div>
    <div class="row">
        <div class="col-md-12">
            <button type="submit" class="btn default btn-success mt-4">Submit</button>
        </div>
    </div>
</form>