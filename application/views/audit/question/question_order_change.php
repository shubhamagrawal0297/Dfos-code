<?php $this->load->view("layout/header");?>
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
<link rel="stylesheet" href="<?= site_url(); ?>assets/externaljscss/jquery/jquery-ui.css">
<div class="m-content">
    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__body">
            <div class="sectionDiv">
                <?php
                    foreach ($section_data as $key => $value) 
                    {
                ?>
                <div class="sectionName">
                    <li id="<?=$value->section_id;?>"><strong><?=$value->section_name;?></strong>
                        <table class="table table-bordered" id="html_table" width="100%" style="margin-bottom: 0;">
                            <tbody id="questionTbody_<?=$value->section_id;?>">
                                <?php
                                    $question_data = $this->QuestionModel->getQuestionListApi($value->section_id,$checksheet_id);
                                    $question_list = $question_data !='' ? $question_data : array();

                                    foreach ($question_list as $key_qa => $value_que) {
                                ?>
                                <tr id="<?=$value_que->question_id;?>">
                                    <td>
                                        <?=$value_que->question_name;?> <?="<strong>(".$value_que->answer_type.")</strong>";?>
                                    </td>
                                </tr>
                                <?php
                                    }
                                ?>
                            </tbody>
                        </table>
                    </li>
                </div>
                <?php
                    }
                ?>
            </div>
        </div>
    </div>
</div>
            
<?php $this->load->view("layout/footer");?>

<script src="<?= site_url(); ?>assets/externaljscss/jquery/jquery-ui.js"></script>

<script type="text/javascript">
    
    $(function () {

        $('.sectionDiv,.section_name').sortable({
            stop: function() {
                var selectedData = new Array();
                $("li").each(function() {
                    selectedData.push($(this).attr("id"));
                });
                updateQuestionSequence(selectedData,"section");
            }
        });
        
        $('tbody[id^=questionTbody_]').sortable({
            stop: function() {
                var selectedData = new Array();
                var status = $(this).val();
                var id = $(this).attr('id').split("_")[1];
                var id  = "#questionTbody_"+id;
                console.log(id);
                $(id+" > tr").each(function() {
                    selectedData.push($(this).attr("id"));
                });
                updateQuestionSequence(selectedData,"question");
            }
        });
    });
    
    function updateQuestionSequence(data,type) {
        var checksheet_id = "<?=$checksheet_id;?>";
        var csrf_token = '<?=$this->security->get_csrf_hash();?>';
        $.ajax({
            url: site_url+"admin/audit/QuestionController/changeQuestionOrderSequence",
            type:'post',
            data:{position:data,checksheet_id:checksheet_id,type:type,csrf_token:csrf_token},
            success:function(){
                location.reload();
                //alert('your change successfully saved');
            }
        })
    }
</script>