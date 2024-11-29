<?php $this->load->view("layout/header");?>
<style type="text/css">
</style>
<link rel="stylesheet" href="<?=site_url();?>assets/externaljscss/jquery/jquery-ui.css">
<div class="m-content">
    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__body">
            <a href="<?=site_url();?>admin/formviaform/sub/field/create/new/<?=$fvf_sub_form_id;?>" class="btn btn-default mb-3">Back</a>
            <table class="table table-bordered" id="html_table" width="100%" style="margin-bottom: 0;">
                <thead>
                    <tr style="background-color: lightgrey; ">
                        <th><b>Question Name</b></th>
                    <tr>
                </tr>
                <tbody id="questionTbody">
                    <?php
                        foreach ($formfield_list as $key_qa => $value_que) {
                    ?>
                    <tr id="<?=$value_que->fvf_sub_field_id;?>">
                        <td>
                            <?=$value_que->fvf_sub_field_name;?>
                        </td>
                    </tr>
                    <?php
                        }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
            
<?php $this->load->view("layout/footer");?>

<script src="<?=site_url();?>assets/externaljscss/jquery/jquery-ui.js"></script>

<script type="text/javascript">
    
    $(function () {
        $('tbody[id^=questionTbody]').sortable({
            stop: function() {
                var selectedData = new Array();
                $("tr").each(function() {
                    selectedData.push($(this).attr("id"));
                });
                updateQuestionSequence(selectedData);
            }
        });
    });
    
    function updateQuestionSequence(data) {
        var csrf_token = '<?=$this->security->get_csrf_hash();?>';
        $.ajax({
            url: site_url+"admin/form_via_form/FormViaFormSubController/changeSubFieldOrderSequence",
            type:'post',
            data:{position:data,csrf_token:csrf_token},
            success:function(){
                location.reload();
                //alert('your change successfully saved');
            }
        })
    }
</script>