<?php if($answer_data->type == "main"):?>
    <form action="<?=site_url();?>admin/formviaform/mainaudit/edit/action" method="post" id="editAnsForm">
        <input type="hidden" name="fvf_main_ans_id" id="fvf_main_ans_id_id" value="<?=$answer_data->answer_id;?>">
<?php else:?>
    <form action="<?=site_url();?>admin/formviaform/subaudit/edit/action" method="post" id="editAnsForm">
        <input type="hidden" name="fvf_sub_ans_id" id="fvf_sub_ans_id_id" value="<?=$answer_data->answer_id;?>">
<?php endif;?>
	
    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" id="csrf_token_id">
   
    <div class="row">
        <div class="col-md-12">
        	<p><strong>Question : </strong> <span id="editQuestionName"><?=$answer_data->question;?></span></p>
        	<p><strong>Answer : </strong> <span id="editAnswerValue"><?=$answer_data->answer;?></span></p>
            
            <?php if($answer_data->answer_type == 'Textbox'):?>
                <div class="form-group m-form__group">
                    <label class="form-label">Answer</label>
                    <input type="text" name="answer" class="form-control" value="" required>
                </div>
            <?php endif;?>

            <?php if($answer_data->answer_type == 'Number'):?>
                <div class="form-group m-form__group">
                    <label class="form-label">Answer</label>
                    <input type="number" name="answer" class="form-control" step="any" value="" required>
                </div>
            <?php endif;?>

            <?php if($answer_data->answer_type == 'DateTime'):?>
                <div class="form-group m-form__group">
                    <label class="form-label">Answer</label>
                    <input type="text" name="answer" class="form-control datetimepicker_ans" value="" required>
                </div>
            <?php endif;?>
        </div>

    </div>

    <div class="row">
        <div class="col-12">
            <button type="Submit" class="btn btn-success">Update</button>
        </div>
    </div>
</form>

<script type="text/javascript">
    $(".datetimepicker_ans").datetimepicker({

    });
</script>