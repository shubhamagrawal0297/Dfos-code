<?php 
$this->load->view("layout/header");
?>
<style>
    .question-div {
        width: 100%;
        border: 1px solid lightgray;
        padding: 15px;
        border-radius: 6px;
        margin-bottom: 15px;
    }
    .DynamicSelect{
        width: 100%;
    }
    .AuditView{
        background: white;
        padding: 16px;
        border-radius: 14px;
        margin-bottom: 15px;
    }
    .AuditView > p{
        font-size: 13px;
    }
</style>
<div class="m-content">
    <div class="row">
        <div class="col-md-12">
            <div class="AuditView mb-2" style="border-radius: 0;text-align: center;">
                <strong style="text-align: center;font-size: 15px;">Facility Reservation : <?=$other_data->facility_name;?></strong>
            </div>
            <div class="m-portlet m-portlet--tab">
                <?php $this->load->view("layout/flash_messages"); ?>
                <form class="m-form m-form--fit m-form--label-align-right" method="post" id="" action="<?=site_url();?>admin/facilities/web/reservation-store">
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                    <input type="hidden" name="facility_id" value="<?=$other_data->facility_id;?>">
                    <div class="m-portlet__body p-2">
                        <div class="col-md-12" style="margin-top: 2%;">
                            <div class="col-md-12">
                                <div class="form-group m-form__group row mb-2">
                                    <label>Booking-Type</label>
                                    <select name="facility_type" class="form-control DynamicSelect" id="facility_type_id">
                                        <?php foreach($other_data->facilitytype_ar as $facilityar):?>
                                            <option value="<?=$facilityar->id;?>"><?=$facilityar->name;?></option>
                                        <?php endforeach;?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-12 row mb-4 mt-3" style="display:flex;">
                                <div class="col-md-3">
                                    <div class="form-group m-form__group row">
                                        <label>Start-date</label>
                                        <input type="text" class="form-control" name="date_start" id="datestart">
                                    </div>
                                </div>
                                <div class="col-md-3 enddatediv">
                                    <div class="form-group m-form__group">
                                        <label>End-date</label>
                                        <input type="text" class="form-control" name="date_end" id="dateend">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group m-form__group">
                                        <label>Start-time</label>
                                        <input type="text" class="form-control" name="time_start" id="timestart" placeholder="Time Start">
                                    </div>
                                </div>
                                <div class="col-md-3 endtimediv">
                                    <div class="form-group m-form__group row">
                                        <label>End-time</label>
                                        <input type="text" class="form-control" name="time_end" id="timeend" placeholder="Time End">
                                    </div>
                                </div>
                            </div>
                            <?php foreach ($questions as $key => $value) { ?>

                                <input type="hidden" name="question_id[<?=$value->id;?>]" value="<?=$value->id;?>">
                                <input type="hidden" name="question_name[<?=$value->id;?>]" value="<?=$value->name;?>">

                                <?php if($value->is_room_question):?>
                                    <input type="hidden" value="<?=$value->id;?>" name="room_question_id">
                                <?php endif;?>

                                <div class="col-md-12">
                                    <div class="form-group m-form__group row">
                                        <div class="question-div">
                                            <div class="question-name">
                                                <label class="form-label" style="width: 100%;text-align: left;">
                                                    <strong><?=$key+1;?>:&nbsp;<?=$value->name;?></strong>
                                                </label>
                                            </div>
                                            <div class="question-ans-options ml-3">
                                                <?php if($value->question_type == "Textbox") : ?>
                                                    <input type="text" name="answer[<?=$value->id;?>]" value="" class="form-control" required>
                                                <?php endif; ?>
                                                <?php if($value->question_type == "Dropdown"): ?>
                                                    <select class="form-control  DynamicSelect" name="answer[<?=$value->id;?>]" required>
                                                        <option value=""></option>
                                                        <?php foreach ($value->options as $key_op => $value_op): ?>
                                                            <option value="<?=$value_op->name;?>"><?=$value_op->name;?></option>
                                                        <?php
                                                            endforeach;
                                                        ?>
                                                    </select>
                                                <?php endif ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php } ?>

                            <?php if($other_data->is_approver_question):?>
                            <div class="col-md-12 row mb-4">
                                <div class="col-md-12">
                                    <div class="form-group m-form__group row">
                                        <label>Approver</label>
                                        <select name="approved_by" class="form-control DynamicSelect" id="approved_by_id">
                                            <?php foreach($other_data->approver_users as $apr):?>
                                                <option value="<?=$apr->user_id;?>"><?=$apr->name;?></option>
                                            <?php endforeach;?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <?php endif;?>

                            <div class="col-md-12 row mb-4" style="display:<?=$other_data->infomessage ? '' : 'none';?> ">
                                <div class="col-md-12">
                                    <div class="form-group m-form__group row">
                                        <span style="font-size: 15px"><?=$other_data->infomessage;?></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="m-portlet__foot m-portlet__foot--fit" style="margin-top: 2%;">
                            <div class="m-form__actions">
                                <div class="col-10">
                                    <button type="Submit" class="btn m-btn--pill btn-primary btn-lg m-btn m-btn--custom" id="submitBtn">
                                        Submit
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view("layout/footer");?>
<script type="text/javascript">
    $(".DynamicSelect").select2({
        placeholder:"Select Value"
    });
    $("#datestart").datepicker();
    $("#dateend").datepicker();
    $("#timestart").timepicker();
    $("#timeend").timepicker();
</script>

<script type="text/javascript">
    $("#facility_type_id").change(function(e){
        var val = $(this).val();
        $(".enddatediv").css('order',0);
        $(".endtimediv").css('order',0);
        if(val == '2'){
            $(".enddatediv").css('order',2);
            $(".endtimediv").css('order',2);
        }
    }).trigger('change');
    $('#submitBtn').click(function(e) {
        e.preventDefault();
        if(!$("form").valid()){ return;}
        var formdata = $("form").serializeArray();
        var paramObj = {};
        $.each(formdata, function(_, kv) {
          paramObj[kv.name] = kv.value;
        });
        $.ajax({
            url: site_url+"admin/facilities/web/reservations/check-already",
            type: "POST",
            data: paramObj,
            success: function (res) {
                res = res.trim();
                if(res==""){
                    $("form").submit();
                    return true;
                }else{
                    // var rpn_confirm = confirm(res);
                    // if(!rpn_confirm){
                    //     e.preventDefault();
                    // }else{
                    //     $("form").submit();
                    // }
                    alert(res);
                }
            }
        });
    });
</script>