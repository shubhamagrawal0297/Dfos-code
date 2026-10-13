<?php
$this->load->view("layout/header");
?>
<style type="text/css">
   
    @media (min-width: 768px) {
        .custom-row > .custom-col {
            flex: 0 0 20%; /* Each column takes 20% of the row */
            max-width: 20%;
        }
    }

    #customRow{
        display: none;
    }

</style>
<div class="m-content">
    <div class="row">
        <div class="col-md-12">
            <div class="m-portlet m-portlet--tab">
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title">
                            <span class="m-portlet__head-icon m--hide">
                                <i class="la la-gear"></i>
                            </span>
                            <h3 class="m-portlet__head-text">
                                Edit of Operator Planning on Machine
                            </h3>
                        </div>
                    </div>
                </div>
				<?php $this->load->view("layout/flash_messages"); ?>
				<div class="m-portlet__body">
                    <form class="m-login__form m-form" action="<?=site_url('admin/things/connect/manpower-planning/update');?>" method="post">
                        <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" />
                    <input type="hidden" name="manpower_id" id="manpower_id" value="<?=$manpower_id;?>" >
                    <input type="hidden" name="machine_id" id="machine_id" value="<?=$machine_id;?>" >
                    <input type="hidden" name="machine_data_id" id="id" value="<?=$machine_data_id;?>" >
                        <div class="row">
                            <div class="row col-md-12 custom-row">
                                <div class="col-md-2 custom-col">
                                    <div class="form-group">
                                        <label class="mt-2">Shift</label>
                                        <input type="text" class="form-control m-input" name="shift_name" value="<?=$current_shift->shift_name;?>" readonly >

                                        <input type="hidden" class="form-control m-input" name="shift_date" value="<?=$fromdate ?? '';?>"  >
                                    </div>
                                </div>
                                <div class="col-md-2 custom-col">
                                    <div class="form-group">
                                        <label class="mt-2">Machine</label>
                                        <select class="form-control m-input machine-operator" name="oldmachine" readonly >
                                            <?php if(!empty($machines)) : ?>
                                                <?php foreach ($machines as $mkey => $mrow) : ?>
                                                    <option value="<?=$mrow->location_id;?>" <?=$mrow->location_id == $machine_id ? 'selected' : '';?> ><?=$mrow->location_name;?></option>
                                                <?php endforeach;?>
                                            <?php endif;?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-2 custom-col">
                                    <div class="form-group">
                                        <label class="mt-2">Operator</label>
                                        <select class="form-control m-input machine-operator" name="old_machine_operators" disabled >
                                            <option value="1000000001" <?=$selectedUserId == '1000000001' ? 'selected' : '';?> >No Manpower Planning</option>
                                            <?php if(!empty($old_operator)) : ?>
                                                <?php foreach ($old_operator as $okey => $ovalue) : ?>
                                                    <option value="<?=$ovalue->user_id;?>" <?=$selectedUserId == $ovalue->user_id ? 'selected' : '';?> ><?=$ovalue->username;?></option>
                                                <?php endforeach;?>
                                            <?php endif;?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-2 custom-col">
                                    <div class="form-group">
                                        <label class="mt-2">Start Time</label>
                                        <input type="text" class="form-control m-input" value="<?=$current_shift->start_time;?>" readonly >
                                    </div>
                                </div>
                                <div class="col-md-2 custom-col">
                                    <div class="form-group">
                                        <label class="mt-2">End Time</label>
                                        <div style="display: flex;">
                                            <input type="text" class="form-control m-input shiftEnttime" name="oldUserendtime"  value="<?=$current_shift->end_time;?>"  style="width:75%;" >
                                            <a href="javascript:void(0)" class="btn btn-blueButton plus-button ml-2"><i class="fa fa-plus" aria-hidden="true"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row col-md-12 custom-row" id="customRow" >
                                <div class="col-md-2 custom-col">
                                    <div class="form-group">
                                        <label class="mt-2">Shift</label>
                                        <input type="text" class="form-control m-input" value="<?=$current_shift->shift_name;?>" readonly >
                                    </div>
                                </div>
                                <div class="col-md-2 custom-col">
                                    <div class="form-group">
                                        <label class="mt-2">Machine</label>
                                        <select class="form-control m-input machine-operator" name="newusermachine" readonly >
                                            <?php if(!empty($machines)) : ?>
                                                <?php foreach ($machines as $mkey => $mrow) : ?>
                                                    <option value="<?=$mrow->location_id;?>" <?=$mrow->location_id == $machine_id ? 'selected' : '';?> ><?=$mrow->location_name;?></option>
                                                <?php endforeach;?>
                                            <?php endif;?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-2 custom-col">
                                    <div class="form-group">
                                        <label class="mt-2">Operator<span id="alert">*</span></label>
                                        <select class="form-control m-input machine-operator" name="operator_user_id" required >
                                            <option value="">Select Machine Operator</option>
                                            <option value="1000000001">No Manpower Planning</option>
                                            <?php if(!empty($machine_operators)) : ?>
                                                <?php foreach ($machine_operators as $okey => $ovalue) : ?>
                                                    <option value="<?=$ovalue->user_id;?>"><?=$ovalue->username;?></option>
                                                <?php endforeach;?>
                                            <?php endif;?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-2 custom-col">
                                    <div class="form-group">
                                        <label class="mt-2">Start Time</label>
                                        <input type="text" class="form-control m-input starttime" name="startime" value="<?=$current_shift->start_time;?>" placeholder="00:00:00" disabled >
                                    </div>
                                </div>
                                <div class="col-md-2 custom-col">
                                    <div class="form-group">
                                        <label class="mt-2">End Time</label>
                                        <input type="text" class="form-control m-input" name="endtime" value="<?=$current_shift->end_time;?>" readonly >
                                    </div>
                                </div>
                            </div>
                            <hr style="border: 1px solid #D3D3D3; width:100%;">
                            <div class="col-md-12 row">
                                <div class="col-8 text-left"></div>
                                <div class="col-4 text-right">
                                    <button type="Submit" class="btn btn-success">Submit</button>
                                    <a href="<?=site_url('admin/things/connect/manpower-planning');?>" class="btn btn-secondary"> Cancel</a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>


<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view("layout/DatatableJsCss"); ?>
<script type="text/javascript">

    $("#operator_user_id").select2({});

    $(".plus-button").on("click",function(){
        $("#customRow").css({ 'display': 'inline-flex' });
    });
    $('.shiftEnttime').timepicker({
        minuteStep: 1,
        secondStep: 1,
        showSeconds: true,
        showMeridian: false
    }).on('changeTime.timepicker', function(e) {

        // current shift end time 
        var shift_end = "<?=$current_shift->end_time?>";
        var shift_start = "<?=$current_shift->start_time;?>";

        // Get the selected time
        let selectedTime = $(this).val();
        $(".starttime").val(selectedTime);

        // Convert times to Date objects for comparison


        let today = new Date();

        // let today = new Date('2025-01-30 15:00:00'); shift base starttiem and end time 
        // console.log(today);
        
        let selectedDate = new Date(`${today.toDateString()} ${selectedTime}`);
        
        let minDate = new Date(`${today.toDateString()} ${shift_start}`);
        let maxDate = new Date(`${today.toDateString()} ${shift_end}`);

        // Validate if selected time is within the range
        if (selectedDate < minDate || selectedDate > maxDate) {
            alert(`Please select a time between Shift Start ${shift_start} and Shift End ${shift_end}.`);
            $(this).timepicker('setTime', shift_end); // Reset to the minimum time
        }

        // Check if the selected time is greater than the current time
        // if (updatedTime > shift_end) {
        //     alert("End time cannot be greater than shift end time.");
        //     $(this).timepicker('setTime', shift_end); // Reset to current time
        // }

    });
    // defaultTime: moment().add(5, 'minutes').format('HH:mm:ss')

   
    console.log(shift_end);


</script>