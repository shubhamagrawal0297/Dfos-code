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
<link rel="stylesheet" href="<?=site_url();?>assets/externaljscss/jquery/jquery-ui.css">
<!-- <div class="m-content">
    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__body">
            <a href="<?=site_url();?>admin/formviaform/main/field/create/<?=$fvf_main_form_id;?>" class="btn btn-default mb-3">Back</a>
            <table class="table table-bordered" id="html_table" width="100%" style="margin-bottom: 0;">
                <thead>
                    <tr style="background-color: lightgrey; ">
                        <th><b>Question Name</b></th>
                    <tr>
                </tr>
                <tbody id="questionTbody">
                    <?php
                    //echo '<pre>';
                    //print_r($formfield_list);
                        foreach ($formfield_list as $key_qa => $value_que) {
                    ?>
                    <tr id="<?=$value_que->fvf_main_field_id;?>">
                        <td>
                            <?=$value_que->fvf_main_field_name;?>
                        </td>
                    </tr>
                    <?php
                        }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div> -->


<div class="m-content">
    <a href="<?=site_url();?>/admin/formviaform/main/field/sections/<?=$fvf_main_form_id;?>" class="btn btn-default mb-3">BACK</a>
    <input type='button' value='Save Sequence' class="btn btn-primary mb-3" style="float: right;" onclick='saveOrder();'/>
    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__body" style="padding-bottom: 3.2rem ;">
            <div class="sectionDiv">
                <?php
                    foreach ($section_data as $key => $value) 
                    {
                ?>
                <div class="sectionName">
                    <li id="<?=$value->fvf_section_id;?>" sort="<?=$value->order_sequence;?>"><strong><?=$value->fvf_section_name;?></strong>
                        <table class="table table-bordered" id="html_table" width="100%" style="margin-bottom: 0;">
                            <tbody id="questionTbody_<?=$value->fvf_section_id;?>">
                                <?php
                                    $question_data = $this->FormViaFormMainModel->formViaFormMainFieldsList(array("fvf_main_form_id"=>$value->fvf_main_form_id, "fvf_section_id"=>$value->fvf_section_id));
                                    $question_list = $question_data !='' ? $question_data : array();

                                    foreach ($question_list as $key_qa => $value_que) {
                                ?>
                                <tr id="<?=$value_que->fvf_main_field_id;?>">
                                    <td>
                                        <?=$value_que->fvf_main_field_name;?> <?="<strong>(".$value_que->fvf_main_field_type.")</strong>";?>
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
            <input type='button' value='Save Sequence' class="btn btn-primary" style="float: right;" onclick='saveOrder();'/>
        </div>
    </div>
</div>
            
<?php $this->load->view("layout/footer");?>

<script src="<?=site_url();?>assets/externaljscss/jquery/jquery-ui.js"></script>

<script type="text/javascript">
    
    $(function () {

        $('.sectionDiv').sortable({

            start: function(e, ui) {
                var oldView = $.map($(this).find('li'), function(el, i) {
                    return el.id;
                });

                var sortArray = new Array();
                $(this).find('li').each(function() {
                    sortArray.push($(this).attr("sort"));
                });

                /*var sortView = $.map($(this).find('li'), function(el, i) {
                    console.log(el);
                    return $(this).attr("sort");
                });*/

                console.log('old IDS'+ oldView);
                console.log('old sort'+ sortArray);

                $(this).attr('data-previndex', oldView);
                $(this).attr('data-sort', sortArray);
            },

            stop: function(e, ui) { 
                var selectedData = new Array();
                // $("li").each(function(el) {  
                //     selectedData.push({id:el, sort:$(this).attr("id")});
                // });

                var newSortArray = new Array();
                $(this).find('li').each(function() {
                    newSortArray.push($(this).attr("sort"));
                });


                var newValue = $.map($(this).find('li'), function(el, i) {
                    return el.id;
                });

                var oldIndex = $(this).attr('data-previndex');
                var oldArr = oldIndex.split(',');

                var sortIndex = $(this).attr('data-sort');
                var sortArr = sortIndex.split(',');
                //console.log(oldArr[0]);
                console.log('new IDS'+ newValue);

                console.log('new sort'+ newSortArray);

                $.map(newValue, function(val, i) {//console.log(oldArr);
                     //return 'new value ' + val + ' Old value '+ oldArr[i];

                    selectedData.push({sort:sortArr[i], section:val, type:'section'});

                    $(".sectionDiv").find('li#'+val).attr('sort',sortArr[i]);
                });
                console.log(selectedData);

                // updateQuestionSequence(selectedData,"section");
            }
        });

        $('tbody[id^=questionTbody]').sortable({
            stop: function() {
                var selectedData = new Array();
                $("tr").each(function() {
                    selectedData.push({question:$(this).attr("id"), type:'question'});
                });
                console.log(selectedData);
                // updateQuestionSequence(selectedData);
            }
        });

        /*$('tbody[id^=questionTbody_]').sortable({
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
        });*/
    });
    
    function updateQuestionSequence(data) {
        var csrf_token = '<?=$this->security->get_csrf_hash();?>';
        $.ajax({
            url: site_url+"admin/form_via_form/FormViaFormMainController/changeMainFieldOrderSequence",
            type:'post',
            data:{position:data,'csrf_token':csrf_token},
            success:function(result){
                console.log(result);
                location.reload();
                //alert('your change successfully saved');
            }
        })
    }
    
    //add by vipin@03May2023
    var old_order = $.map($('.sectionDiv').find('li'), function(el, i) {
        return el.getAttribute("sort");
    });

    //add by vipin@03May2023
    function saveOrder() {
    var selectedData = new Array();
    var selectedSectionData = new Array();
    $("tr").each(function() {
        selectedData.push({question:$(this).attr("id"), type:'question'});
    });
    var newValue = $.map($('.sectionDiv').find('li'), function(el, i) {
        return el.id;
    });

    $.map(newValue, function(val, i) {
        selectedSectionData.push({sort:old_order[i], section:val, type:'section'});
    });

    $.ajax({
        url: site_url+"admin/form_via_form/FormViaFormMainController/changeMainFieldOrderSequenceNew",
        type:'post',
        data:{question:selectedData,section:selectedSectionData},
        success:function(result){
            console.log(result);
            location.reload(); 
        }
    })

}

</script>