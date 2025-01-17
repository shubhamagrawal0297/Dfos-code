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
                    <input type="hidden" id="csrf_token_id" name="csrf_token" value="<?=$this->security->get_csrf_hash();?>" />
                    <input type="hidden" name="facility_id" value="<?=$other_data->facility_id;?>">
                    <div class="m-portlet__body p-2">
                        <div class="col-md-12" style="margin-top: 2%;">
                            <div class="col-md-12">
                                <div class="form-group m-form__group row mb-2">
                                    <?php
                                        $facilitycount = count($other_data->facilitytype_ar);
                                        $facilitytype = $other_data->facilitytype_ar[0]->id;
                                        // echo $facilitytype;
                                        if($facilitycount > 1):
                                    ?>
                                    <label>Booking-Type</label>
                                    <select name="facility_type" class="form-control DynamicSelect" id="facility_type_id">
                                        <?php foreach($other_data->facilitytype_ar as $facilityar):?>
                                            <option value="<?=$facilityar->id;?>"><?=$facilityar->name;?></option>
                                        <?php endforeach;?>
                                    </select>
                                    <?php
                                        endif;
                                    ?>
                                    <?php if($facilitycount == 1):?>
                                        <input type="hidden" name="facility_type" value="<?=$facilitytype;?>">
                                    <?php endif;?>
                                    <input type="hidden" name="is_time_show" value="<?=$other_data->is_time_show;?>">
                                </div>
                            </div>
                            <div class="col-md-12 mt-3">
                                <div class="form-group m-form__group row filterbtns">
                                    <!-- @kiran commented all buttons 07-03-2023 -->
                                    <!-- <button type="button" class="btn btn-secondary active" id="btn-today">Today</button>
                                    <button type="button" class="btn btn-secondary ml-2" id="btn-weekly">Weekly</button>
                                    <button type="button" class="btn btn-secondary ml-2" id="btn-monthly">Monthly</button> -->
                                    <?php //if($other_data->is_filter_type == 3):?>
                                    <!-- <button type="button" class="btn btn-secondary ml-2" id="btn-weekday">Weekly</button> -->
                                    <?php //endif;?>
                                    <!-- @kiran added filter btns -->
                                    <?php //if($other_data->is_filter_type == 2):?>
                                    <!-- <button type="button" class="btn btn-secondary ml-2" id="btn-next">Next-2days</button> -->
                                    <?php //endif;?>
                                    <?php //if($other_data->is_filter_type == 1):?>
                                    <!-- <button type="button" class="btn btn-secondary ml-2" id="btn-today">Today</button> -->
                                    <?php //endif;?>
                                </div>
                            </div>
                            <div class="col-md-12 row mb-4 mt-3" style="display:flex;">
                                <div class="col-md-3">
                                    <div class="form-group m-form__group row">
                                        <label>Start-date</label>
                                        <input type="text" class="form-control" name="date_start" id="datestart" value="<?=date('m/d/Y');?>">
                                    </div>
                                </div>
                                <div class="col-md-3 enddatediv">
                                    <div class="form-group m-form__group">
                                        <label>End-date</label>
                                        <input type="text" class="form-control" name="date_end" id="dateend" value="<?=date('m/d/Y');?>">
                                    </div>
                                </div>
                                <?php if($other_data->is_time_show == '1'){ ?>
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
                                <?php } ?>
                                <?php //if($facilitytype == '3'){ ?>
                                <div class="col-md-12 endtimediv daysdiv" style="display:<?=$facilitytype == '3' ? 'block;' : 'none';?>" >
                                    <div class="form-group m-form__group row">
                                        <label for="WeekDays">Select WeekDays</label>
                                        <select class="form-control m-input" id="weekdays" name="WeekDays[]" multiple required style="width:100%;">
                                            <option value="1">Monday</option>
                                            <option value="2">Tuesday</option>
                                            <option value="3">Wednesday</option>
                                            <option value="4">Thursday</option>
                                            <option value="5">Friday</option>
                                            <option value="6">Saturday</option>
                                            <option value="7">Sunday</option>
                                        </select>
                                    </div>
                                </div>
                                <?php // } ?>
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

<script src="<?=site_url();?>assets/externaljscss/jquery/jquery-ui.js"></script>
<link href="<?=site_url();?>assets/externaljscss/jquery/jquery-ui.css" rel="stylesheet"/>
<link href="<?=site_url();?>assets/externaljscss/moment.min.js" rel="stylesheet"/>

<script type="text/javascript">
    $(".DynamicSelect").select2({
        placeholder:"Select Value"
    });
    $("#weekdays").select2({
        placeholder:"Select WeekDays"
    });

    var facility_type_data = $("#facility_type_id").find("option:selected").val();
    if(facility_type_data == 3){
        $(".daysdiv").show();
        $("#weekdays").prop('required',true);
    }else{
        $("#weekdays").removeAttr('required');
    }
    

    var disabledDates = [];
    getDisabledDates("<?=date('Y-m-d');?>")
    function getDisabledDates(date){
        $.ajax({
            url: site_url+"admin/facilities/web/reservations/locked-dates",
            type: "POST",
            data: {date:date},
            success: function (res) {
                disabledDates = res;
            }
        });
    }
    function checkDateDisabled(date){
        var year = date.getFullYear();
        var month1 = date.getMonth() + 1;
        var date_new = date.getDate();
        var date_new = date_new < 10 ? "0"+date_new : date_new;
        var month = month1 < 10 ? "0"+month1 : month1;
        var dmy = year + "-" + month + "-" + date_new;
        return [ disabledDates.indexOf(dmy) == -1 ]
    }
    $("#datestart").datepicker({
        beforeShowDay: function(date){
            return checkDateDisabled(date);
        },
        onSelect: function(dateText) {
            dateChange(dateText,0);
            console.log("Selected date: " + dateText + "; input's current value: " + this.value);
        },
    });
    $("#dateend").datepicker({
        beforeShowDay: function(date){
            return checkDateDisabled(date);
        }
    }).on('click',function(){  // added by vipin@11Apr2023
        $('.ui-state-disabled').on('click',function(){
            alert('Please Contact Admin For Date Extension');
        })
    });
    $("#timestart").timepicker();
    $("#timeend").timepicker();
</script>

<script type="text/javascript">

    let facilitycount = "<?=$facilitycount;?>";
    let facilitytype = "<?=$facilitytype;?>";
    if(facilitycount == 1){
        $(".enddatediv").css('order',0);
        $(".endtimediv").css('order',0);
        if(facilitytype == 2){
            $(".enddatediv").css('order',2);
            $(".endtimediv").css('order',2);
        }
    }
    
    $("#facility_type_id").change(function(e){
        var val = $(this).val();
        $(".enddatediv").css('order',0);
        $(".endtimediv").css('order',0);
        if(val == '2'){
            $(".enddatediv").css('order',2);
            $(".endtimediv").css('order',2);
        }
        if(val == 3){
            $(".daysdiv").show();
            $("#weekdays").prop('required',true);
        }else{
            $("#weekdays").removeAttr('required');
            $(".daysdiv").hide();
        }
    }).trigger('change');

    $('#submitBtn').click(function(e) {
        e.preventDefault();
        if(!$("form").valid()){ return;}
        var formdata = $("form").serializeArray();
        var paramObj = {};
        paramObj['WeekDays']=[];
        $.each(formdata, function(_, kv) {
            if(kv.name == 'WeekDays[]'){
                paramObj['WeekDays'].push(kv.value);       
            }
            else
            {
                paramObj[kv.name] = kv.value;

            }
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
<script>
    $("#btn-weekly").click(function(e){
        var fromdate = "<?=date('m/d/Y');?>";
        var todate = "<?=date('m/d/Y',strtotime('+7 days'));?>";
        setDate(this,fromdate,todate);
    });
    $("#btn-monthly").click(function(e){
        var fromdate = "<?=date('m/d/Y');?>";
        var todate = "<?=date('m/d/Y',strtotime('+1 months'));?>";
        setDate(this,fromdate,todate);
    });
    dateChange(moment().format('MM/DD/YYYY'),1);
    //#vipin@11Apr2023
    function dateChange(date,is_first_time){

        //@kiran check fiter type
        let is_filter_type = "<?=$other_data->is_filter_type;?>";

        //@kiran changed for today logic
        /*$("#btn-today").click(function(e){
            var fromdate = "<?=date('m/d/Y');?>";
            var todate = "<?=date('m/d/Y');?>";
            setDate(this,fromdate,todate,todate);
        });*/
        if(is_filter_type == 1){
            var fromdate = moment(date).format('MM/DD/YYYY');
            var todate = moment(date).format('MM/DD/YYYY');
            setDate(this,fromdate,todate,todate,1);
        }

        //@kiran new for next-2days 
        /*$("#btn-next").click(function(e){
            var fromdate = "<?=date('m/d/Y');?>";
            var todate = "<?=date('m/d/Y',strtotime('+2 days'));?>";
            setDate(this,fromdate,todate,todate);
        });*/
        if(is_filter_type == 2){
            var fromdate = moment(date).format('MM/DD/YYYY');
            var todate = moment(date).add(2, 'days').format('MM/DD/YYYY');
            setDate(this,fromdate,todate,todate,is_first_time);
        }

        //@kiran for weekday logic
        /*$("#btn-weekday").click(function(e){
            <?php
                $fromdate = date('D') !='Mon' ? date('m/d/Y',strtotime('next monday')) : date('m/d/Y');
                $todate = date('m/d/Y',strtotime($fromdate.'+6 days'));
                $isdateblock = date('m/d/Y',strtotime($todate));
            ?>
            setDate(this,'<?=$fromdate;?>','<?=$todate;?>','<?=$isdateblock;?>');
        });*/
        if(is_filter_type == 3){
            var fromdate = moment(date).isoWeekday() != 1 ? moment(date).add(1, 'weeks').isoWeekday(1).format('MM/DD/YYYY') : moment(date).isoWeekday(1).format('MM/DD/YYYY');
            var todate = moment(date).isoWeekday() != 1 ? moment(date).add(1, 'weeks').isoWeekday(7).format('MM/DD/YYYY') : moment(date).isoWeekday(7).format('MM/DD/YYYY');
            setDate(this,fromdate,todate,todate,0);
        }
    }

    function setDate(thisa, fromdate, todate, isblock = null,is_first_time) {
      const $filterBtns = $(".filterbtns > button");
      const $dateStart = $("#datestart");
      const $dateEnd = $("#dateend");

      // Remove the active class from all filter buttons and add it to the clicked button
      $filterBtns.removeClass('active');
      $(thisa).addClass('active');

      // Set the datepicker values
      $dateStart.datepicker('option', 'minDate', moment().format('MM/DD/YYYY'));
      $dateStart.datepicker('setDate', fromdate);
      $dateEnd.datepicker('option', 'minDate', todate);
      $dateEnd.datepicker('option', 'minDate', fromdate);
      $dateEnd.datepicker('setDate', todate);
      // $dateEnd.val(todate);//enddate set issue resolved
      if(is_first_time == '1'){
        $dateEnd.val(fromdate);//enddate set issue resolved
      }
      else
      {
        $dateEnd.val(todate);//enddate set issue resolved
      }

      // Set the max date if isblock is provided
      if (isblock) {
        $dateEnd.datepicker('option', 'maxDate', isblock);
      }
    }



</script>