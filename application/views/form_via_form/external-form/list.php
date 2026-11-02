<?php
$this->load->view("layout/header");
?>
<div class="m-content">
    <div class="m-portlet m-portlet--mobile bg-white rounded-12">
        <div class="m-portlet__head p-4">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title" style="width:100%;">
                    <h3 class="m-portlet__head-text">
                        <strong>External Form - </strong><?= $formdata->fvf_main_form_name; ?> (Used : SPC and PCRO Report)
                        &nbsp;
                    </h3>
                    <!-- <a href="<?= site_url(); ?>admin/formviaform/main/field/sections/<?= $form_id; ?>" class="btn btn-white" style="background-color:#F2F3F8; position: absolute; right: 20px; z-index: 1; padding: 12px 18px 0px; margin-top:15px;margin-right:15px; visibility: visible;">Back</a> -->
                    <a href="<?= site_url(); ?>admin/formviaform/main/field/sections/<?= $form_id; ?>" class="btn btn-white back-btn" style="width: 75px;"> Back </a>
                </div>
            </div>
        </div>
        <div class="m-portlet__body">
            <form action="<?= site_url(); ?>admin/formviaform/mainform/external-form-store" method="post">
                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                <input type="hidden" name="form_id" value="<?= $form_id; ?>">
                <input type="hidden" name="remove_ids" id="remove_ids" value="">
                <div class="m-portlet__body">
                    <table class="table table-bordered" id="extQuesTable" style="width:100%">
                        <thead>
                            <tr>
                                <th>Question</th>
                                <th>Type</th>
                                <th>Answer</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($questions as $question): ?>
                                <tr>
                                    <td>
                                        <input type="text" value="<?= $question->name; ?>" name="name[id<?= $question->id; ?>]" class="form-control">
                                    </td>
                                    <td>
                                        <select name="type[id<?= $question->id; ?>]" class="form-control">
                                            <option value="Textbox" <?= $question->type == 'Textbox' ? 'selected' : ''; ?>>Textbox</option>
                                        </select>
                                    </td>
                                    <td>
                                        <input type="text" name="answer[id<?= $question->id; ?>]" value="<?= $question->answer; ?>" class="form-control">
                                    </td>
                                    <td>
                                        <i class="fa fa-close" onclick="removeQuestionRow(this)" style="cursor:pointer;" rel="<?= $question->id; ?>"></i>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            <tr>
                                <td>
                                    <input type="text" value="" name="name[]" class="form-control">
                                </td>
                                <td>
                                    <select name="type[]" class="form-control">
                                        <option value="Textbox">Textbox</option>
                                    </select>
                                </td>
                                <td>
                                    <input type="text" name="answer[]" class="form-control">
                                </td>
                                <td>
                                    <img src="<?= site_url(); ?>assets/image_used/module_control/trash.png" class="remove_kpi" data-id="<?= $row->id ?>" onclick="removeQuestionRow(this)" style="cursor:pointer;" data-rel="checkboxOptionTable" width="16px" style="margin-right: 4px;">
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="m-portlet__foot m-portlet__foot--fit">
                    <div class="m-form__actions">
                        <div class="row">
                            <div class="col-12">
                                <button style="float:left; margin-top:20px" type="button" class="btn btn-secondary" onclick="cloneQuestionRow()"><i class="fa fa-plus-circle"></i>&nbsp;Add Row</button>
                                <button type="submit" class="btn btn-success mt-4">Submit</button>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- <div class="col-md-12 row" style="text-align: right;display: block;">
                </div> -->

            </form>
        </div>
    </div>
</div>

<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view("layout/newDesignJsCss"); ?>
<?php $this->load->view("layout/DatatableJsCss"); ?>
<script type="text/javascript">
    function cloneQuestionRow() {
        var $tableBody = $("#extQuesTable").find("tbody"),
            $trLast = $tableBody.find("tr:last"),
            $trNew = $trLast.clone();
        $trNew.find(':text').val('');
        $trLast.after($trNew);
    }

    function removeQuestionRow(el) {
        var rowCount = $('#extQuesTable > tbody').find('tr:visible').length;
        if (rowCount <= 1) return;
        var id = $(el).attr("rel");
        if (typeof id != 'undefined') {
            var confirm_action = confirm("Are you sure to delete!");
            if (confirm_action == true) {
                var removeids = $("#remove_ids").val();
                var removeidsnew = removeids ? `${removeids},${id}` : id;
                $("#remove_ids").val(removeidsnew);
            } else {
                return false;
            }
        }
        $(el).parents("tr").fadeOut('slow', function() {
            $(el).parents("tr").empty();
            $(el).remove();
        });
    }
</script>