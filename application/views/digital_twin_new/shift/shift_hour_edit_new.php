<?php 
    $start_datetime = strtotime(date('Y-m-d').' '.$shift_data->start_time);
    $end_datetime = strtotime(date('Y-m-d').' '.$shift_data->end_time);
    $mintime = !empty($shift_data) ? date("H:i:s a",$start_datetime) : '00:00:00'; 
    $maxtime = !empty($shift_data) ? date("H:i:s a",$end_datetime) : '00:00:00'; 
    $shift_name = !empty($shift_data) ? $shift_data->shift_name : ''; 
    $default_date = date('Y-m-d');
?>
<style type="text/css">
    .shift-hour-table-wrap {
        width: 100%;
        overflow-x: visible;
    }
    #sample_21 {
        width: 100% !important;
        margin-bottom: 0;
    }
    #sample_21 tbody td{
        max-width: none;
        min-width: 0;
        white-space: normal;
        vertical-align: middle;
    }
    #sample_21 thead th{
        max-width: none;
        min-width: 0;
        white-space: normal;
        vertical-align: middle;
    }
    #sample_21 > thead{
        border: 0;
        /* background: rgb(30,62,158) !important; */
        background: rgb(255, 255, 255) !important;
        color: white;
        vertical-align: middle;
    }
    #sample_21 tbody td:nth-child(1),
    #sample_21 tbody td:nth-child(9) { min-width: 70px !important; }
    #sample_21 tbody td:nth-child(4) { min-width: 150px !important;}
    #sample_21 thead th.npa-group-head,
    #sample_21 thead tr:nth-child(2) th {
        text-align: center;
        text-transform: none;
    }
    @media (max-width: 1199.98px) {
        .shift-hour-table-wrap {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }
        #sample_21 {
            min-width: 980px;
        }
    }

    .btn-style{
        text-align: right;
        margin-top: 15px;
    }
    .add-new-btn {
        background-color: #f5f5f5;
        width: 110px;
        height: 37px;
        border-radius: 6px;
        padding: 10px;
        cursor: pointer;
        float: left;
        margin-top: 3px;
    }
    .position-relative {
    	position: relative;
	}

	.time-input-icon {
		position: absolute;
		right: 12px;
		top: 50%;
		transform: translateY(-50%);
		pointer-events: none;
	}
    .margin-0 {
        margin-bottom: 0rem !important;
    }
    /* select.form-control:not([size]):not([multiple]) {
        height: calc(2.55rem + 3px) !important;
    } */
    .form-control[readonly] {
        border-color: #E1E2E9 !important;
        background-color: #F8FAFC !important;
    }
    #sample_21_wrapper {
        margin-top: 0px !important;
    }
    /* #submit_map .table.dataTable.no-footer{
        border-bottom: 0px solid #111 !important;
    } */

    .addNewRow { margin-top: 16px; margin-bottom: 13px;}
    .resourceTbl.no-footer {
        border-bottom: 1px solid #E1E2E9 !important;
        border-top: 1px solid #E1E2E9 !important;
    }
</style>
<form action="<?=site_url('admin/settings/digital_twin/DigitaltwinController/shiftTimeManagement');?>" method="post" id="submit_map">
    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
    <input type="hidden" name="shift_id" value="<?=$shift_id;?>">

    <div class="m-portlet__body">
        <div class="row">
            <div class="col-md-12">
                <div class="form-group">
                    <label for="example-email-input" class="form-label">
                        <strong>Shift Name :</strong> <?=$shift_name;?>
                        <strong> | Start Time :</strong> <?=$mintime;?>
                        <strong> | End Time :</strong> <?=$maxtime;?>
                    </label>
                </div>
            </div>
        </div>
        
        <div class="shift-hour-table-wrap">
        <table class="table table-bordered display resourceTbl" style="width:100%" id="sample_21">
            <thead>
                <tr>
                    <th rowspan="2">Shift Hour</th>
                    <th rowspan="2">StartTime</th>
                    <th rowspan="2">EndTime</th>
                    <th rowspan="2">Remark</th>
                    <th colspan="3" class="npa-group-head">NPA</th>
                    <th rowspan="2">Total Planned Time (in Min)</th>
                    <th rowspan="2">Action</th>
                </tr>
                <tr>
                    <th>Starttime</th>
                    <th>Endtime</th>
                    <th>Time (in Min)</th>
                </tr>
            </thead>
            <tbody>
                <?php if(!empty($dataList)) { ?>
                <?php foreach ($dataList as $key => $row) { ?>
                    <tr>
                        <td>
                            <input type="hidden" name="id[]" value="<?=$row->id;?>">
                            <div class="form-group margin-0">
                                <select class="form-control m-input" name="shift_hours[]" style="border-radius: 0;" required >
                                <option value="0" <?= (string)$row->shift_hours === '0' ? 'selected' : ''; ?>>0</option>
                                <?php for ($i=1; $i <= 24; $i++) : ?>
                                    <option value="<?=$i;?>" <?=$row->shift_hours == $i ? 'selected' : '';?> ><?=$i;?></option>
                                <?php endfor; ?>
                                
                                </select>
                            </div>
                        </td>
                        <td>
                            <div class="form-group margin-0">
                                <!-- <input class="form-control m-input startTime_<?=$key;?> start_timeNew" id="hour_start_time" onchange="functionClear(<?=$key;?>,'time_start')" type="text" style="border-radius: 0;" value="<?=!empty($row->hour_start_time) && $row->hour_start_time != '00:00:00' ? $row->hour_start_time : '00:00:00';?>" name="hour_start_time[]" required="" placeholder="00:00:00" > -->
                                <div class="position-relative"><input class="form-control m-input startTime_<?=$key;?> start_timeNew" id="hour_start_time" onchange="functionClear(<?=$key;?>,'time_start')" type="text" style="border-radius: 0;" value="<?=!empty($row->hour_start_time) && $row->hour_start_time != '00:00:00' ? $row->hour_start_time : '00:00:00';?>" name="hour_start_time[]" required="" placeholder="00:00:00" ><img src="<?=site_url();?>assets/image_used/clock_time.svg" class="time-input-icon" width="20px" alt=""></div>
                                <!-- readonly -->
                            </div>
                        </td>
                        <td>
                            <div class="form-group margin-0">
                                <!-- <span><?=$row->hour_end_time;?></span> -->
                                <!-- <input class="form-control m-input endTime_<?=$key;?> end_timeNew" id="hour_end_time" onchange="functionClear(<?=$key;?>,'time_end')"   type="text" style="border-radius: 0;" value="<?=!empty($row->hour_end_time) && $row->hour_end_time != '00:00:00' ? $row->hour_end_time : '00:00:00';?>" name="hour_end_time[]" required="" placeholder="00:00:00"  > -->
                                <div class="position-relative"><input class="form-control m-input endTime_<?=$key;?> end_timeNew" id="hour_end_time" onchange="functionClear(<?=$key;?>,'time_end')"   type="text" style="border-radius: 0;" value="<?=!empty($row->hour_end_time) && $row->hour_end_time != '00:00:00' ? $row->hour_end_time : '00:00:00';?>" name="hour_end_time[]" required="" placeholder="00:00:00"  ><img src="<?=site_url();?>assets/image_used/clock_time.svg" class="time-input-icon" width="20px" alt=""></div>
                                <!-- readonly -->
                            </div>
                        </td>

                        <td>
                            <div class="form-group margin-0">
                                <select class="form-control m-input" style="border-radius: 0;" name="hour_remark[]" data-placeholder="Select remark" >
                                    <option value="">Select remark</option>
                                    <option value="tea_break" <?=$row->remark == 'tea_break' ? 'selected' : '';?> >Tea Break</option>
                                    <option value="lunch_break" <?=$row->remark == 'lunch_break' ? 'selected' : '';?> >Lunch Break</option>
                                    <option value="other_npa" <?=$row->remark == 'other_npa' ? 'selected' : '';?> >Other NPA</option>
                                </select>
                                <!-- <input type="text" style="border-radius: 0;" class="form-control m-input" name="hour_remark[]" value="<?=!empty($row->remark) && $row->remark != '' ? $row->remark : '';?>" > -->
                            </div>
                        </td>
                        
                        <td>
                            <div class="form-group margin-0">
                                <!-- onblur onclick="function_starttime(this,'<?=$key;?>')" -->
                                <!-- <input class="form-control m-input npa_starttime"  id="npa_start_Time_<?=$key;?>" rel="<?=$key;?>" type="text" style="border-radius: 0;" value="<?=!empty($row->npa_start_Time) && $row->npa_start_Time != '00:00:00' ? $row->npa_start_Time : '00:00:00';?>" name="npa_start_Time[]" placeholder="00:00:00" > -->
                                <div class="position-relative"><input class="form-control m-input npa_starttime"  id="npa_start_Time_<?=$key;?>" rel="<?=$key;?>" type="text" style="border-radius: 0;" value="<?=!empty($row->npa_start_Time) && $row->npa_start_Time != '00:00:00' ? $row->npa_start_Time : '00:00:00';?>" name="npa_start_Time[]" placeholder="00:00:00" ><img src="<?=site_url();?>assets/image_used/clock_time.svg" class="time-input-icon" width="20px" alt=""></div>
                            </div>
                        </td>
                        <td>
                            <div class="form-group margin-0">
                                <!-- onclick="function_endtime(this,'<?=$key;?>')"  -->
                                <!-- <input class="form-control m-input npa_endtime"  id="npa_end_time_<?=$key;?>" rel="<?=$key;?>" type="text" style="border-radius: 0;" value="<?=!empty($row->npa_end_time) && $row->npa_end_time != '00:00:00' ? $row->npa_end_time : '00:00:00';?>" name="npa_end_time[]" placeholder="00:00:00"  > -->
                                <div class="position-relative"><input class="form-control m-input npa_endtime"  id="npa_end_time_<?=$key;?>" rel="<?=$key;?>" type="text" style="border-radius: 0;" value="<?=!empty($row->npa_end_time) && $row->npa_end_time != '00:00:00' ? $row->npa_end_time : '00:00:00';?>" name="npa_end_time[]" placeholder="00:00:00"  ><img src="<?=site_url();?>assets/image_used/clock_time.svg" class="time-input-icon" width="20px" alt=""></div>
                            </div>
                        </td>
                        <td class="margin-0">
                            <input type="number" min="0" style="border-radius: 0;" class="form-control m-input npa_time_<?=$key;?>" name="npa_time[]" value="<?=!empty($row->npa_time) ? $row->npa_time : 0;?>" readonly >
                        <!--  <a href="javascript:void(0)" onclick="functionPlannedTime('<?=$key;?>')" class=" ml-1 mt-1" title="Click here to Calculate End Date and Time" ><i class="fa fa-calculator" style="font-size:30px;" ></i></a> -->
                        </td>
                        <td class="margin-0">
                            <input type="number" min="0" style="border-radius: 0;" class="form-control m-input planned_time_<?=$key;?>" name="planned_time[]" value="<?=!empty($row->planned_time) ? $row->planned_time : 0;?>" readonly >
                        </td>

                        <td>
                            <!-- <i style="float: left;cursor: pointer;" class="fa fa-close ml-3 remove_kpi" data-id="<?=$row->id;?>" data-rel="checkboxOptionTable"></i> -->
                            <i style="float: left;cursor: pointer;" class="ml-3 remove_kpi" data-id="<?=$row->id;?>" data-rel="checkboxOptionTable"><img src="<?=site_url();?>assets/image_used/Delete.svg" width="15px" alt="Delete"></i>
                        </td>
                    </tr>
                <?php } ?>
                <?php }else { ?>
                <tr>
                    <td>
                        <input type="hidden" name="id[]" value="">
                        <div class="form-group">
                            <select class="form-control m-input" name="shift_hours[]" style="border-radius: 0;" required >
                            <?php for ($i=0; $i <= 23; $i++) : ?>
                                <option value="<?=$i;?>"><?=$i;?></option>
                            <?php endfor; ?>
                            </select>
                        </div>
                    </td>
                    <td>
                        <div class="form-group">
                            <!-- <input class="form-control m-input startTime_0 startTime_177" id="hour_start_time" onchange="functionClear('0','time_start')" type="text" style="border-radius: 0;" value="" name="hour_start_time[]" required="" placeholder="00:00:00"  > -->
                            <div class="position-relative"><input class="form-control m-input startTime_0 startTime_177" id="hour_start_time" onchange="functionClear('0','time_start')" type="text" style="border-radius: 0;" value="" name="hour_start_time[]" required="" placeholder="00:00:00"  ><img src="<?=site_url();?>assets/image_used/clock_time.svg" class="time-input-icon" width="20px" alt=""></div>
                        </div>
                    </td>
                    <td>
                        <div class="form-group"  >
                            <!-- <input class="form-control m-input endTime_0 " id="hour_end_time" onchange="functionClear('0','time_end')"   type="text" style="border-radius: 0;" value="" name="hour_end_time[]" required="" placeholder="00:00:00"  > -->
                            <div class="position-relative"><input class="form-control m-input endTime_0 " id="hour_end_time" onchange="functionClear('0','time_end')"   type="text" style="border-radius: 0;" value="" name="hour_end_time[]" required="" placeholder="00:00:00"  ><img src="<?=site_url();?>assets/image_used/clock_time.svg" class="time-input-icon" width="20px" alt=""></div>
                        </div>
                    </td>
                    <td>
                        <div class="form-group"  >
                            <select class="form-control m-input" style="border-radius: 0;" name="hour_remark[]" data-placeholder="Select remark" >
                                <option value="">Select remark</option>
                                <option value="tea_break">Tea Break</option>
                                <option value="lunch_break">Lunch Break</option>
                                <option value="other_npa">Other NPA</option>
                            </select>
                        </div>
                    </td>
                    <td>
                        <div class="form-group">
                            <!-- onclick="function_starttime(this,'0')"  -->
                            <!-- <input class="form-control m-input npa_starttime"  id="npa_start_Time_0" rel="0" type="text" style="border-radius: 0;" value="00:00:00" name="npa_start_Time[]"  placeholder="00:00:00" > -->
                            <div class="position-relative"><input class="form-control m-input npa_starttime"  id="npa_start_Time_0" rel="0" type="text" style="border-radius: 0;" value="00:00:00" name="npa_start_Time[]"  placeholder="00:00:00" ><img src="<?=site_url();?>assets/image_used/clock_time.svg" class="time-input-icon" width="20px" alt=""></div>
                        </div>
                    </td>
                    <td>
                        <div class="form-group">
                            <!-- onclick="function_endtime(this,'0')" -->
                            <!-- <input class="form-control m-input npa_endtime"  id="npa_end_time_0" rel="0" type="text" style="border-radius: 0;" value="00:00:00" name="npa_end_time[]" placeholder="00:00:00"  > -->
                            <div class="position-relative"><input class="form-control m-input npa_endtime"  id="npa_end_time_0" rel="0" type="text" style="border-radius: 0;" value="00:00:00" name="npa_end_time[]" placeholder="00:00:00"  ><img src="<?=site_url();?>assets/image_used/clock_time.svg" class="time-input-icon" width="20px" alt=""></div>
                        </div>
                    </td>
                    <td>
                        <input type="number" min="0" style="border-radius: 0;" class="form-control m-input npa_time_0" name="npa_time[]" value="0" readonly >
                        <!-- <a href="javascript:void(0)" onclick="functionPlannedTime('0')" class=" ml-1 mt-1" title="Click here to Calculate End Date and Time" ><i class="fa fa-calculator" style="font-size:30px;" ></i></a> -->
                    </td>
                    <td>
                        <input type="number" min="0" style="border-radius: 0;" class="form-control m-input planned_time_0" name="planned_time[]" value="0" readonly >
                    </td>
                    <td>
                        <!-- <i style="float: left;cursor: pointer;" class="fa fa-close ml-3 remove_kpi" data-id="" data-rel="checkboxOptionTable"></i> -->
                        <i style="float: left;cursor: pointer;" class="ml-3 remove_kpi" data-id="<?=$row->id;?>" data-rel="checkboxOptionTable"><img src="<?=site_url();?>assets/image_used/Delete.svg" width="15px" alt="Delete"></i>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
        </div>
        <div class="row m-top-6">
            <div class="col-md-12">
                <button type="button" class="cloneTableRow btn btn-add addNewRow" data-rel="checkboxOptionTable"><img src="<?= site_url(); ?>assets/image_used/Group 1182.svg" style="margin-right:6px;" alt="">Add New</button>
            </div>
        </div>
    </div>
    <div class="m-portlet__foot m-portlet__foot--fit">
        <div class="m-form__actions">
            <div class="row">
                <div class="col-md-12">
                    <button type="Submit" class="btn btn-success">Submit</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                </div>
            </div>
        </div>
    </div>
</form>

<script type="text/javascript">
    $('#sample_21').dataTable({
        "paging":   false,
        "ordering": false,
        "info":     false,
        "searching": false,
        "autoWidth": false
    });

    // $('#hour_start_time').timepicker({defaultTime:'<?=$mintime;?>',minuteStep: 1,secondStep: 1,showSeconds: true,showMeridian: true});
    $('.startTime_177').timepicker({defaultTime:'<?=$mintime;?>',minuteStep: 1,secondStep: 1,showSeconds: true,showMeridian: false});
    $('#hour_end_time').timepicker({defaultTime:'<?=$maxtime;?>',minuteStep: 1,secondStep: 1,showSeconds: true,showMeridian: false});

    $('.start_timeNew').timepicker({defaultTime:'<?=$mintime;?>',minuteStep: 1,secondStep: 1,showSeconds: true,showMeridian: false});
    $('.end_timeNew').timepicker({defaultTime:'<?=$maxtime;?>',minuteStep: 1,secondStep: 1,showSeconds: true,showMeridian: false});
    // NPA time select option

    $('.npa_starttime').timepicker({
        minuteStep: 1,
        secondStep: 1,
        showSeconds: true,
        showMeridian: false
    });

    // Initialize NPA end timepicker
    $('.npa_endtime').timepicker({
        minuteStep: 1,
        secondStep: 1,
        showSeconds: true,
        showMeridian: false
    });

    

    // $('.npa_endtime').timepicker({minuteStep: 1,secondStep: 1,showSeconds: true,showMeridian: false});
    // $('.npa_starttime').timepicker({minuteStep: 1,secondStep: 1,showSeconds: true,showMeridian: false});
    <?php if(!empty($dataList)) { ?>
        var q_countar = "<?=count($dataList);?>";
    <?php }else{ ?>
        var q_countar = 1;
    <?php } ?>
    var time_start = 'time_start';
    var time_end = 'time_end';
    $(".addNewRow").click(function(){

        // onclick="function_starttime(this,'+q_countar+')"
        // onclick="function_endtime(this,'+q_countar+')"
        
        // var row_html = '<tr><td><input type="hidden" name="id[]" value=""><div class="form-group"><select class="form-control m-input" name="shift_hours[]" style="border-radius: 0;" required ><?php for ($i=0; $i <= 23; $i++) : ?><option value="<?=$i;?>"><?=$i;?></option><?php endfor; ?><option value="tea_break">Tea Break</option><option value="lunch_break">Lunch Break</option><option value="other_npa">Other NPA</option></select></div></td><td><div class="form-group"><input class="form-control m-input startTime_'+q_countar+'" onchange="functionClear('+q_countar+','+time_start+')" style="border-radius: 0;" id="hour_start_time" type="text" value="" name="hour_start_time[]" required="" placeholder="00:00:00"  ></div></td><td><div class="form-group"  ><input class="form-control m-input endTime_'+q_countar+'" onchange="functionClear('+q_countar+','+time_end+')" style="border-radius: 0;" id="hour_end_time" type="text" value="" name="hour_end_time[]" required="" placeholder="00:00:00"  ></div></td><td><div class="form-group"  ><select class="form-control m-input" style="border-radius: 0;" name="hour_remark[]" ><option value="">Select remark</option><option value="tea_break">Tea Break</option><option value="lunch_break">Lunch Break</option><option value="other_npa">Other NPA</option></select></div></td><td><div class="form-group"><input class="form-control m-input npa_starttime" id="npa_start_Time_'+q_countar+'" rel="'+q_countar+'" type="text" style="border-radius: 0;" value="00:00:00" name="npa_start_Time[]" placeholder="00:00:00" ></div></td><td><div class="form-group"><input class="form-control m-input npa_endtime" id="npa_end_time_'+q_countar+'" rel="'+q_countar+'" type="text" style="border-radius: 0;" value="00:00:00" name="npa_end_time[]" placeholder="00:00:00"  ></div></td><td style="background-color: #f1f1f1 !important;" ><input type="number" min="0" style="border-radius: 0;" class="form-control m-input npa_time_'+q_countar+'" name="npa_time[]" value="0" readonly ></td><td style="background-color: #f1f1f1 !important;"><input type="number" min="0" style="border-radius: 0;" class="form-control m-input planned_time_'+q_countar+'" name="planned_time[]" value="0" readonly ></td><td id="status"><i style="float: left;cursor: pointer;" class="fa fa-close ml-3 remove_kpi" data-id="" data-rel="checkboxOptionTable"></i></td></tr>';
        var row_html = '<tr><td><input type="hidden" name="id[]" value=""><div class="form-group"><select class="form-control m-input" name="shift_hours[]" style="border-radius: 0;" required ><?php for ($i=0; $i <= 23; $i++) : ?><option value="<?=$i;?>"><?=$i;?></option><?php endfor; ?><option value="tea_break">Tea Break</option><option value="lunch_break">Lunch Break</option><option value="other_npa">Other NPA</option></select></div></td><td><div class="form-group"><input class="form-control m-input startTime_'+q_countar+'" onchange="functionClear('+q_countar+','+time_start+')" style="border-radius: 0;" id="hour_start_time" type="text" value="" name="hour_start_time[]" required="" placeholder="00:00:00"  ></div></td><td><div class="form-group"  ><input class="form-control m-input endTime_'+q_countar+'" onchange="functionClear('+q_countar+','+time_end+')" style="border-radius: 0;" id="hour_end_time" type="text" value="" name="hour_end_time[]" required="" placeholder="00:00:00"  ></div></td><td><div class="form-group"  ><select class="form-control m-input" style="border-radius: 0;" name="hour_remark[]" ><option value="">Select remark</option><option value="tea_break">Tea Break</option><option value="lunch_break">Lunch Break</option><option value="other_npa">Other NPA</option></select></div></td><td><div class="form-group"><input class="form-control m-input npa_starttime" id="npa_start_Time_'+q_countar+'" rel="'+q_countar+'" type="text" style="border-radius: 0;" value="00:00:00" name="npa_start_Time[]" placeholder="00:00:00" ></div></td><td><div class="form-group"><input class="form-control m-input npa_endtime" id="npa_end_time_'+q_countar+'" rel="'+q_countar+'" type="text" style="border-radius: 0;" value="00:00:00" name="npa_end_time[]" placeholder="00:00:00"  ></div></td><td><input type="number" min="0" style="border-radius: 0;" class="form-control m-input npa_time_'+q_countar+'" name="npa_time[]" value="0" readonly ></td><td><input type="number" min="0" style="border-radius: 0;" class="form-control m-input planned_time_'+q_countar+'" name="planned_time[]" value="0" readonly ></td><td id="status"><i style="float: left;cursor: pointer;" class="ml-3 remove_kpi" data-id="" data-rel="checkboxOptionTable"><img src="<?=site_url();?>assets/image_used/Delete.svg" width="15px" alt="Delete"></i></td></tr>';
        //  <a href="javascript:void(0)" onclick="functionPlannedTime('+q_countar+')" class=" ml-1 mt-1" title="Click here to Calculate End Date and Time" ><i class="fa fa-calculator" style="font-size:30px;" ></i></a>
        var newRow = $(row_html).appendTo("#sample_21");
        newRow.find('select[name="shift_hours[]"]').select2({
            dropdownParent: $(this).closest('.modal-content'),
        });
        newRow.find('select[name="hour_remark[]"]').select2({
            placeholder: "Select remark",
            dropdownParent: $(this).closest('.modal-content'),
        });
        $('.startTime_'+q_countar).timepicker({defaultTime:'<?=$mintime;?>',minuteStep: 1,secondStep: 1,showSeconds: true,showMeridian: false});
        $('.endTime_'+q_countar).timepicker({defaultTime:'<?=$maxtime;?>',minuteStep: 1,secondStep: 1,showSeconds: true,showMeridian: false});

        $('.npa_starttime').timepicker({minuteStep: 1,secondStep: 1,showSeconds: true,showMeridian: false });
        $('.npa_endtime').timepicker({minuteStep: 1,secondStep: 1,showSeconds: true,showMeridian: false });
        q_countar++;

        $(".npa_starttime").on('hide.timepicker', function(e) {
            var indexCount = $(this).attr('rel');

            var starttimeId = ".startTime_" + indexCount;
            var endtimeId = ".endTime_" + indexCount;

            var timepicker_id = "#npa_start_Time_" + indexCount;

            var start_time = $(starttimeId).val();
            var end_time = $(endtimeId).val();

            var selected_time = $(this).val();

            if(selected_time != "" && selected_time != "00:00:00" && selected_time != "0:00:00"){
                function_to_check_validate_time(start_time,end_time,selected_time,timepicker_id,"NPA Start Time");
            }
        });

        $(".npa_endtime").on('hide.timepicker', function(e) {
            var indexCount = $(this).attr('rel');

            var starttimeId = ".startTime_" + indexCount;
            var endtimeId = ".endTime_" + indexCount;

            var timepicker_id = "#npa_end_time_" + indexCount;

            var start_time = $(starttimeId).val();
            var end_time = $(endtimeId).val();

            var selected_time = $(this).val();

            var starttimeNpaId = "#npa_start_Time_" + indexCount;
            var npa_starttime = $(starttimeNpaId).val();

            // Fix: Use explicit undefined/null check
            if(selected_time && selected_time !== "0:00:00" && selected_time !== "00:00:00"){
                if (!npa_starttime || npa_starttime === "00:00:00"  || npa_starttime === "0:00:00") {
                    alert("Please select the NPA Start Time first.");
                    $(timepicker_id).val('00:00:00');
                    return false;
                }else{
                    function_to_check_validate_time(start_time,end_time,selected_time,timepicker_id,"NPA End Time");
                }
            }
        });
    });
    $("#sample_21").on('click','.remove_kpi',function(){
        var id = $(this).attr("data-id");
        if(typeof id !='undefined' && id != ''){
            var $row = $(this);
            showDtConfirmSwal('Delete', 'Are you sure to delete!', 'Yes, Delete').then(function(result) {
                if (!result.isConfirmed) {
                    return;
                }
                $row.parent().parent().remove();
                delete_hour(id);
            });
        }else{
            $(this).parent().parent().remove();
        }
    });
    function delete_hour(id){
        $.ajax({
            type: 'get',
            url: site_url+"admin/settings/digital_twin/DigitaltwinController/delete_hours",
            data: {id:id},
            success: function (data) {

            }
        });
    }
    function functionPlannedTime(indexId = "0"){
        var starttimeId = ".startTime_"+indexId;
        var endtimeId = ".endTime_"+indexId;
        var npmtimeId = ".npa_time_"+indexId;
        var plannedtimeId = ".planned_time_"+indexId;

        var start_time = $(starttimeId).val();
        var end_time = $(endtimeId).val();
        var npm_time = $(npmtimeId).val();

        var today_date = "<?=date('Y-m-d');?>";
        var startTime = new Date(today_date+' '+start_time); 
        var endTime = new Date(today_date+' '+end_time); 

        var diff = endTime.getTime() - startTime.getTime();
        var tot_diff = (diff / 60000);
        $(plannedtimeId).val(tot_diff - npm_time);


    }


    function updateNpaTimePickers() {
        var shiftStart = $('#shiftStart').val();
        var shiftEnd = $('#shiftEnd').val();

        if (shiftStart && shiftEnd) {
            $('.npa_starttime').prop('disabled', false);
            $('.npa_endtime').prop('disabled', false);

            // Set the min and max attributes for the NPA time pickers
            $('.npa_starttime').timepicker('setTime', shiftStart);
            $('.npa_endtime').timepicker('setTime', shiftEnd);
            $('.npa_starttime').timepicker('option', 'minTime', shiftStart);
            $('.npa_endtime').timepicker('option', 'minTime', shiftStart);
            $('.npa_starttime').timepicker('option', 'maxTime', shiftEnd);
            $('.npa_endtime').timepicker('option', 'maxTime', shiftEnd);
        } else {
            $('.npa_starttime').prop('disabled', true);
            $('.npa_endtime').prop('disabled', true);
        }
    }
    function function_starttime(field,indexCount = "0") {
        var starttimeId = ".startTime_" + indexCount;
        var endtimeId = ".endTime_" + indexCount;

        var start_time = $(starttimeId).val();
        var end_time = $(endtimeId).val();

        var startTimeOption = "#npa_start_Time_" + indexCount;
        if (start_time != '' && start_time != '00:00:00' && end_time != '' && end_time != '00:00:00') {
           // $("#npa_start_Time_" + indexCount).timepicker('setTime', start_time); 
            $(startTimeOption).on('change', function() {
                var selectedTime = $(this).val();
                $.ajax({
                    type: 'get',
                    url: site_url+"admin/digital_twin_new/DigitalTwinNewShiftController/checkNPAValidation",
                    data: {shift_starttime:start_time, shift_endtime:end_time, npa_time:selectedTime},
                    success: function (data) {
                        var response_data = JSON.parse(data);
                        if(response_data.status != 'success'){
                            alert("NPA start time required between shift start time and shift end time!");
                            $(startTimeOption).val('');
                        }
                        // console.log(data);
                    }
                });

            });

        } else {
            alert("Shfit Starttime and Shiftend time required!");
            $(startTimeOption).val('');
        }
        
        // console.log("start-time : " + start_time + " end-time : " + end_time + ' id : ' + startTimeOption);
    }
    function function_endtime(fields,indexCount = "0"){
        var starttimeId = ".startTime_" + indexCount;
        var endtimeId = ".endTime_" + indexCount;

        var start_time = $(starttimeId).val();
        var end_time = $(endtimeId).val();

        var npa_end_time = "#npa_end_time_" + indexCount;
        if (start_time != '' && start_time != '00:00:00' && end_time != '' && end_time != '00:00:00') {
            $("#npa_end_time_" + indexCount).timepicker('setTime', end_time);
            $(npa_end_time).on('change', function() {
                var selectedTime = $(this).val();
                $.ajax({
                    type: 'get',
                    url: site_url+"admin/digital_twin_new/DigitalTwinNewShiftController/checkNPAValidation",
                    data: {shift_starttime:start_time, shift_endtime:end_time, npa_time:selectedTime},
                    success: function (data) {
                        var response_data = JSON.parse(data);
                        if(response_data.status != 'success'){
                            alert("NPA start time required between shift start time and shift end time!");
                            $(npa_end_time).val('');
                        }
                        // console.log(data);
                    }
                });
            
            });
        }else{
            $(npa_end_time).val('');
            alert("Shfit Starttime and Shiftend time required!");
        }
    }
    function functionClear(indexCount = "0",timetype = "time_start"){

        // alert("called....");
        // function_starttime(indexCount,timetype);
        // if(timetype != undefined && timetype != ''){
        //     if(timetype == 'time_start'){
        //         var timeId = '.startTime_'+indexCount;
        //         var datetime = $(timeId).val();
        //     }else{
        //         var timeId = '.endTime_'+indexCount;
        //         var datetime = $(timeId).val();
        //     }
        //     var mintime = '<?=$mintime?>';
        //     var maxtime = '<?=$maxtime?>';
        //     var default_date = '<?=$default_date?>';
        //     // var status = checkTimeValid(default_date,mintime,maxtime,datetime);
        //     // if(status == false){
        //     //     $(timeId).val('');
        //     // }
        // }
    }

function checkTimeValid(selectedDate,start_time, end_time,selectedtime) {
    var dt = new Date(selectedDate);
    //convert both time into timestamp
    var stt = new Date((dt.getMonth() + 1) + "/" + dt.getDate() + "/" + dt.getFullYear() + " " + start_time);
    stt = stt.getTime();
    var endt = new Date((dt.getMonth() + 1) + "/" + dt.getDate() + "/" + dt.getFullYear() + " " + end_time);
    endt = endt.getTime();
    // var time = dt.getTime();

    var sst = new Date((dt.getMonth() + 1) + "/" + dt.getDate() + "/" + dt.getFullYear() + " " + selectedtime);
    sst = sst.getTime();

    if (sst >= stt && sst <= endt) {
        return true;
    } else {
        alert("The selected time between Shift Start time and Shift end time is allowed!");
        return false;
    }
}
</script>

<script type="text/javascript">
    $("#submit_map").submit(function(e) {
        e.preventDefault();
        if (!npaTimesAreInsideShiftHours()) {
            return;
        }
        $.ajax({
            type: 'post',
            url: $(this).attr('action'),
            data: $(this).serialize(),
            success: function () {
                // $('#sample_1').DataTable().ajax.reload(null, false);
                $('#shiftHourEditView').modal('hide');
                location.reload();
            }
        });
    });
</script>


<!-- @Nilesh@21022025 ## npa starttime and npa endtime validation check api -->
<script>
    $(".npa_starttime").on('hide.timepicker', function(e) {
        var indexCount = $(this).attr('rel');

        var starttimeId = ".startTime_" + indexCount;
        var endtimeId = ".endTime_" + indexCount;

        var timepicker_id = "#npa_start_Time_" + indexCount;

        var start_time = $(starttimeId).val();
        var end_time = $(endtimeId).val();

        var selected_time = $(this).val();

        if(selected_time != "" && selected_time != "00:00:00" && selected_time != "0:00:00"){
            function_to_check_validate_time(start_time,end_time,selected_time,timepicker_id,"NPA Start Time");
        }
        // console.log('Index ' + indexCount + ', Selected Time:', $(this).val());
    });

    $(".npa_endtime").on('hide.timepicker', function(e) {
        var indexCount = $(this).attr('rel');

        var starttimeId = ".startTime_" + indexCount;
        var endtimeId = ".endTime_" + indexCount;

        var timepicker_id = "#npa_end_time_" + indexCount;

        var start_time = $(starttimeId).val();
        var end_time = $(endtimeId).val();

        var selected_time = $(this).val();


        var starttimeNpaId = "#npa_start_Time_" + indexCount;
        var npa_starttime = $(starttimeNpaId).val();

        // Fix: Use explicit undefined/null check
        if(selected_time && selected_time !== "00:00:00" && selected_time !== "0:00:00"){
            if (!npa_starttime || npa_starttime === "00:00:00"  || npa_starttime === "0:00:00") {
                alert("Please select the NPA Start Time first.");
                $(timepicker_id).val('00:00:00');
                return false;
            }else{
                function_to_check_validate_time(start_time,end_time,selected_time,timepicker_id,"NPA End Time");
            }
        }
    });

    function npaClockToSeconds(value) {
        if (!value) {
            return null;
        }
        var parts = String(value).trim().split(':');
        if (parts.length < 2) {
            return null;
        }
        var hours = parseInt(parts[0], 10);
        var minutes = parseInt(parts[1], 10);
        var seconds = parts.length > 2 ? parseInt(parts[2], 10) : 0;
        if (isNaN(hours) || isNaN(minutes) || isNaN(seconds)) {
            return null;
        }
        return (hours * 3600) + (minutes * 60) + seconds;
    }

    function isBlankNpaTime(value) {
        return !value || value === "00:00:00" || value === "0:00:00";
    }

    function npaTimeInsideShiftHour(hourStart, hourEnd, npaTime) {
        var start = npaClockToSeconds(hourStart);
        var end = npaClockToSeconds(hourEnd);
        var npa = npaClockToSeconds(npaTime);
        if (start === null || end === null || npa === null) {
            return false;
        }
        if (start <= end) {
            return npa >= start && npa <= end;
        }
        return npa >= start || npa <= end;
    }

    function alertNpaOutsideShiftHour(fieldLabel, hourStart, hourEnd) {
        alert(fieldLabel + " must be between Shift Hour Start Time (" + hourStart + ") and Shift Hour End Time (" + hourEnd + ").");
    }

    function npaTimesAreInsideShiftHours() {
        var valid = true;
        $("#sample_21 tbody tr").each(function () {
            if (!valid) {
                return;
            }
            var row = $(this);
            var hourStart = row.find('input[name="hour_start_time[]"]').val();
            var hourEnd = row.find('input[name="hour_end_time[]"]').val();
            var npaStart = row.find('input[name="npa_start_Time[]"]').val();
            var npaEnd = row.find('input[name="npa_end_time[]"]').val();
            if (!isBlankNpaTime(npaStart) && !npaTimeInsideShiftHour(hourStart, hourEnd, npaStart)) {
                alertNpaOutsideShiftHour("NPA Start Time", hourStart, hourEnd);
                valid = false;
                return;
            }
            if (!isBlankNpaTime(npaEnd) && !npaTimeInsideShiftHour(hourStart, hourEnd, npaEnd)) {
                alertNpaOutsideShiftHour("NPA End Time", hourStart, hourEnd);
                valid = false;
            }
        });
        return valid;
    }

    function function_to_check_validate_time(hour_startime,hour_endtime,npa_time,timepicker_id,fieldLabel){
        var label = fieldLabel || "NPA Time";
        if (!npaTimeInsideShiftHour(hour_startime, hour_endtime, npa_time)) {
            alertNpaOutsideShiftHour(label, hour_startime, hour_endtime);
            $(timepicker_id).val('00:00:00');
            return;
        }
        $.ajax({
            type: 'get',
            url: site_url+"admin/digital_twin_new/DigitalTwinNewShiftController/checkNPAValidation",
            data: {shift_starttime:hour_startime, shift_endtime:hour_endtime, npa_time:npa_time},
            success: function (data) {
                var response_data = JSON.parse(data);
                if(response_data.status != 'success'){
                    alertNpaOutsideShiftHour(label, hour_startime, hour_endtime);
                    $(timepicker_id).val('00:00:00');
                }
            }
        });
    }

    function positionShiftHourSelectDropdown(select) {
        var instance = $(select).data('select2');
        if (!instance || !instance.dropdown || !instance.$container) {
            return;
        }
        var containerEl = instance.$container.get(0);
        var dropdownEl = instance.dropdown.$dropdownContainer;
        if (!containerEl || !dropdownEl || !dropdownEl.length) {
            return;
        }
        var rect = containerEl.getBoundingClientRect();
        var dropdownHeight = dropdownEl.outerHeight() || 0;
        var top = rect.bottom;
        if ((top + dropdownHeight) > window.innerHeight && rect.top > dropdownHeight) {
            top = rect.top - dropdownHeight;
        }
        dropdownEl.css({
            position: 'fixed',
            zIndex: 10060,
            top: top + 'px',
            left: rect.left + 'px',
            width: rect.width + 'px'
        });
    }

    function repositionOpenShiftHourSelects() {
        $('#shiftHourEditView select.select2-hidden-accessible').each(function () {
            var instance = $(this).data('select2');
            if (instance && instance.isOpen()) {
                positionShiftHourSelectDropdown(this);
            }
        });
    }

    $(document).off('select2:open.shiftHourPlace').on('select2:open.shiftHourPlace', '#shiftHourEditView select', function () {
        var select = this;
        window.setTimeout(function () {
            positionShiftHourSelectDropdown(select);
        }, 0);
    });
    $('#shiftHourEditView, #shiftHourEditView .modal-body').off('scroll.shiftHourPlace').on('scroll.shiftHourPlace', function () {
        window.setTimeout(repositionOpenShiftHourSelects, 0);
    });

    $('select[name="hour_remark[]"]').select2({
        placeholder: "Select remark",
        dropdownParent: $("#shiftHourEditView"),
        width: '150px'
    });
</script>
 <!-- end -->

<?php $this->load->view('digital_twin_new/confirm_popup_assets'); ?>
