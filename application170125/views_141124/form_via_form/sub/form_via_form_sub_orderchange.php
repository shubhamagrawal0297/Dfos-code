<?php 
$company_id = $this->session->userdata('company_data')['company_id'];
$this->load->view("layout/header");
?>
<style type="text/css">
    .sectionName{
        background: lightgrey;
        padding: 5px;
        margin-bottom: 10px;
    }
    .sectionName > li{
        list-style: none;
    }
    .sectionName > li > strong{
        padding: 5px;color: black;font-weight: bold;margin-bottom: 0;
    }
</style>
<link rel="stylesheet" href="<?=site_url();?>assets/externaljscss/jquery/jquery-ui.css">
<div class="m-content">
    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__body">
            <button class="btn btn-default mb-3" onclick="history.go(-1)">Back</button>
            <div class="sectionDiv">
                <div class="sectionName">
                    <li id="<?=$main_form->fvf_main_form_id;?>"><strong><?=$main_form->fvf_main_form_name;?></strong>
                        <table class="table table-bordered mb-3 mt-3" style="margin-bottom: 0;">
                            <tbody id="questionTbody_<?=$main_form->fvf_main_form_id;?>">
                                <?php
                                    foreach ($subform_list as $key_qa => $value_que) {
                                ?>
                                <tr id="<?=$value_que->fvf_sub_form_id;?>">
                                    <td>
                                        <?=$value_que->fvf_sub_form_name;?>
                                    </td>
                                </tr>
                                <?php
                                    }
                                ?>
                            </tbody>
                        </table>
                    </li>
                </div>
            </div>
        </div>
    </div>
</div>
            
<?php $this->load->view("layout/footer");?>

<script src="<?=site_url();?>assets/externaljscss/jquery/jquery-ui.js"></script>

<script type="text/javascript">
    
    $(function () {
        $('tbody[id^=questionTbody_]').sortable({
            stop: function() {
                var selectedData = new Array();
                var id = $(this).attr('id').split("_")[1];
                var id  = "#questionTbody_"+id;
                console.log(id);
                $(id+" > tr").each(function() {
                    selectedData.push($(this).attr("id"));
                });
                updateQuestionSequence(selectedData);
            }
        });
    });
    
    function updateQuestionSequence(data) {
        // console.log(data);
        var csrf_token = '<?=$this->security->get_csrf_hash();?>';
        $.ajax({
            url: site_url+"admin/form_via_form/FormViaFormSubController/changeSubFormOrderSequence",
            type:'post',
            data:{position:data,csrf_token:csrf_token},
            success:function(){
                location.reload();
                //alert('your change successfully saved');
            }
        })
    }
</script>