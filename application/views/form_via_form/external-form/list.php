<?php 
    $this->load->view("layout/header");
?>
<div class="m-content">
    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <h3 class="m-portlet__head-text">
                        <strong>External Form - </strong><?=$formdata->fvf_main_form_name;?> (Used : SPC and PCRO Report)
                        &nbsp;<a href="<?=site_url();?>admin/formviaform/main/field/sections/<?=$form_id;?>" class="btn btn-secondary">Back</a>
                    </h3>
                </div>
            </div>
        </div>
        <div class="m-portlet__body">
            <form action="<?=site_url();?>admin/formviaform/mainform/external-form-store" method="post">
                <input type="hidden" name="form_id" value="<?=$form_id;?>">
                <input type="hidden" name="remove_ids" id="remove_ids" value="">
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
                        <?php foreach($questions as $question):?>
                            <tr>
                                <td>
                                    <input type="text" value="<?=$question->name;?>" name="name[id<?=$question->id;?>]" class="form-control">
                                </td>
                                <td>
                                    <select name="type[id<?=$question->id;?>]" class="form-control">
                                        <option value="Textbox" <?=$question->type == 'Textbox' ? 'selected' : '';?>>Textbox</option>
                                    </select>
                                </td>
                                <td>
                                    <input type="text" name="answer[id<?=$question->id;?>]" value="<?=$question->answer;?>" class="form-control">
                                </td>
                                <td>
                                    <i class="fa fa-close" onclick="removeQuestionRow(this)" style="cursor:pointer;" rel="<?=$question->id;?>"></i>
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
                                <i class="fa fa-close" onclick="removeQuestionRow(this)" style="cursor:pointer;"></i>
                            </td>
                        </tr>
                    </tbody>
                </table>
                <div class="col-md-12 row" style="text-align: right;display: block;">
                    <button type="button" class="btn btn-secondary" onclick="cloneQuestionRow()"><i class="fa fa-plus-circle"></i>&nbsp;Add Row</button>
                </div>
                <button type="submit" class="btn btn-primary mt-4">Submit</button>
            </form>
        </div>
    </div>
</div>

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<script type="text/javascript">
    function cloneQuestionRow(){
        var $tableBody = $("#extQuesTable").find("tbody"),
        $trLast = $tableBody.find("tr:last"),
        $trNew = $trLast.clone();
        $trNew.find(':text').val('');
        $trLast.after($trNew);
    }
    function removeQuestionRow(el){
        var rowCount = $('#extQuesTable > tbody').find('tr:visible').length;
        if(rowCount <=1) return;
        var id = $(el).attr("rel");
        if(typeof id !='undefined'){
            var confirm_action = confirm("Are you sure to delete!");
            if (confirm_action == true) {
                var removeids = $("#remove_ids").val();
                var removeidsnew = removeids ? `${removeids},${id}` : id;
                $("#remove_ids").val(removeidsnew);  
            }else{
                return false;
            }
        }
        $(el).parents("tr").fadeOut('slow', function () {
            $(el).parents("tr").empty();
            $(el).remove();
        });
    }
</script>