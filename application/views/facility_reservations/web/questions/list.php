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

    .DynamicSelect {
        width: 100%;
    }

    .AuditView {
        background: white;
        padding: 16px;
        border-radius: 14px;
        margin-bottom: 15px;
    }

    .AuditView>p {
        font-size: 13px;
    }
</style>
<div class="m-content">
    <div class="row">
        <div class="col-md-12">
            <div class="AuditView mb-2" style="border-radius: 0;text-align: center;">
                <strong style="text-align: center;font-size: 15px;">Facility Reservation : <?= $other_data->facility_name; ?></strong>
            </div>
            <div class="m-portlet m-portlet--tab">
                <?php $this->load->view("layout/flash_messages"); ?>
                <form class="m-form m-form--fit m-form--label-align-right" method="post" id="" action="<?= site_url(); ?>admin/facilities/web/reservation-store">
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" />
                    <input type="hidden" name="facility_id" value="<?= $other_data->facility_id; ?>">
                    <div class="m-portlet__body p-2">
                        <div class="col-md-12" style="margin-top: 2%;">
                            <div class="col-md-12">
                                <div class="form-group m-form__group row mb-2">
                                    <?php
                                    $facilitycount = count($other_data->facilitytype_ar);
                                    $facilitytype = $other_data->facilitytype_ar[0]->id;
                                    // echo $facilitytype;
                                    if ($facilitycount > 1) :
                                    ?>
                                        <label>Booking-Type</label>
                                        <select name="facility_type" class="form-control DynamicSelect" id="facility_type_id">
                                            <?php foreach ($other_data->facilitytype_ar as $facilityar) : ?>
                                                <option value="<?= $facilityar->id; ?>"><?= $facilityar->name; ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    <?php
                                    endif;
                                    ?>
                                    <?php if ($facilitycount == 1) : ?>
                                        <input type="hidden" name="facility_type" value="<?= $facilitytype; ?>">
                                    <?php endif; ?>
                                    <input type="hidden" name="is_time_show" value="<?= $other_data->is_time_show; ?>">
                                </div>
                            </div>
                            <div class="col-md-12 mt-3">
                                <div class="form-group m-form__group row filterbtns">
                                    <!-- @kiran commented all buttons 07-03-2023 -->
                                    <!-- <button type="button" class="btn btn-secondary active" id="btn-today">Today</button>
                                    <button type="button" class="btn btn-secondary ml-2" id="btn-weekly">Weekly</button>
                                    <button type="button" class="btn btn-secondary ml-2" id="btn-monthly">Monthly</button> -->
                                    <?php //if($other_data->is_filter_type == 3):
                                    ?>
                                    <!-- <button type="button" class="btn btn-secondary ml-2" id="btn-weekday">Weekly</button> -->
                                    <?php //endif;
                                    ?>
                                    <!-- @kiran added filter btns -->
                                    <?php //if($other_data->is_filter_type == 2):
                                    ?>
                                    <!-- <button type="button" class="btn btn-secondary ml-2" id="btn-next">Next-2days</button> -->
                                    <?php //endif;
                                    ?>
                                    <?php //if($other_data->is_filter_type == 1):
                                    ?>
                                    <!-- <button type="button" class="btn btn-secondary ml-2" id="btn-today">Today</button> -->
                                    <?php //endif;
                                    ?>
                                </div>
                            </div>
                            <div class="col-md-12 row mb-4 mt-3" style="display:flex;">
                                <div class="col-md-3">
                                    <div class="form-group m-form__group row">
                                        <label>Start-date</label>
                                        <input type="text" class="form-control" name="date_start" id="datestart" value="<?= date('m/d/Y'); ?>" onchange="checkEndDate()">
                                    </div>
                                </div>
                                <div class="col-md-3 enddatediv">
                                    <div class="form-group m-form__group">
                                        <label>End-date</label>
                                        <input type="text" class="form-control" name="date_end" id="dateend" value="<?= date('m/d/Y'); ?>" onchange="checkEndDate()">
                                    </div>
                                </div>
                                <?php if ($other_data->is_time_show == '1') { ?>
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
                                <?php if($facilitytype == '3'){ 
                                ?>
                                <div class="col-md-12 endtimediv mt-2 daysdiv" style="display:<?= $facilitytype == '3' ? 'block;' : 'none'; ?>">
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
                                <?php  } 
                                ?>
                            </div>
                            <?php foreach ($questions as $key => $value) { ?>

                                <input type="hidden" name="question_id[<?= $value->id; ?>]" value="<?= $value->id; ?>">
                                <input type="hidden" name="question_name[<?= $value->id; ?>]" value="<?= $value->name; ?>">
                                <input type="hidden" name="question_type[<?= $value->id; ?>]" value="<?= $value->question_type; ?>">

                                <?php if ($value->is_room_question) : ?>
                                    <input type="hidden" value="<?= $value->id; ?>" name="room_question_id">
                                <?php endif; ?>

                                <div class="col-md-12">
                                    <div class="form-group m-form__group row">
                                        <div class="question-div">
                                            <div class="question-name">
                                                <label class="form-label" style="width: 100%;text-align: left;">
                                                    <strong><?= $key + 1; ?>:&nbsp;<?= $value->name; ?></strong>
                                                </label>
                                            </div>
                                            <div class="question-ans-options ml-3">
                                                <?php if ($value->question_type == "Textbox") : ?>
                                                    <input type="text" name="answer[<?= $value->id; ?>]" value="" class="form-control" required>
                                                <?php endif; ?>
                                                <?php if ($value->question_type == "Dropdown") : ?>
                                                    <select class="form-control  DynamicSelect" name="answer[<?= $value->id; ?>]" required>
                                                        <option value=""></option>
                                                        <?php foreach ($value->options as $key_op => $value_op) : ?>
                                                            <option value="<?= $value_op->name; ?>"><?= $value_op->name; ?></option>
                                                        <?php
                                                        endforeach;
                                                        ?>
                                                    </select>
                                                <?php endif ?>
                                                <?php if ($value->question_type == "User") : ?>
                                                    <select class="form-control  useroption" name="answer[<?= $value->id; ?>]" required>
                                                        <option value=""></option>
                                                        <?php foreach ($value->options as $key_op => $value_op) : ?>
                                                            <!-- <option value="<?= $value_op->name; ?>##<?= $value_op->id; ?>" data-id="<?= $value_op->id; ?>"><?= $value_op->name; ?></option> -->
                                                            <!-- by Maulik@16Jan24 removed id for just testing of booking already exist feature -->
                                                            <option value="<?= $value_op->name; ?>" data-id="<?= $value_op->id; ?>"><?= $value_op->name; ?></option>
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

                            <?php if ($other_data->is_approver_question) : ?>
                                <div class="col-md-12 row mb-4">
                                    <div class="col-md-12">
                                        <div class="form-group m-form__group row">
                                            <label>Approver</label>
                                            <select name="approved_by" class="form-control DynamicSelect" id="approved_by_id">
                                                <?php foreach ($other_data->approver_users as $apr) : ?>
                                                    <option value="<?= $apr->user_id; ?>"><?= $apr->name; ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <div class="col-md-12 row mb-4" style="display:<?= $other_data->infomessage ? '' : 'none'; ?> ">
                                <div class="col-md-12">
                                    <div class="form-group m-form__group row">
                                        <span style="font-size: 15px"><?= $other_data->infomessage; ?></span>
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
<div class="modal fade" id="userdata_model" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-md" role="document">
        <div class="modal-content">
            <div class="modal-body">
                <div class="col-md-12">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">
                            &times;
                        </span>
                    </button>
                </div>
                <div class="userdata-div">

                </div>
            </div>
            <!-- <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    Close
                </button>
            </div> -->
        </div>
    </div>
</div>

<!-- model popup if showing popup when endtime is less then start time -->
<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="myModalLabel"></h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <h5>End time must be greater than start time.</h5>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- model popup if showing popup when enddate is less then start date -->
<div class="modal fade" id="modelEndDate" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="myModalDate"></h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <h5 id="modelDateMessage"></h5>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- model popup if booking already exist -->
<div class="modal fade" id="bookingExistAlert" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Booking Confirmation</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <h5>Booking already exits for given time frame..Are you sure to continue?.</h5>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-success" id="btnContinue">Continue</button>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view("layout/footer"); ?>

<script src="<?= site_url(); ?>assets/externaljscss/jquery/jquery-ui.js"></script>
<link href="<?= site_url(); ?>assets/externaljscss/jquery/jquery-ui.css" rel="stylesheet" />
<link href="<?= site_url(); ?>assets/externaljscss/moment.min.js" rel="stylesheet" />

<script type="text/javascript">
    $(".DynamicSelect").select2({
        placeholder: "Select Value"
    });
    $(".useroption").select2({
        placeholder: "Select User"
    });
    $("#weekdays").select2({
        placeholder: "Select WeekDays"
    });
    $(document).ready(function() {
        weekdays_update();
        $('#datestart, #dateend').change(function(){
            weekdays_update();
        });
    });

    function weekdays_update(){
        var startDate = new Date($('#datestart').val());
        var endDate = new Date($('#dateend').val());
        var myArray = {1: "Monday", 2: "Tuesday", 3: "Wednesday", 4: "Thursday", 5: "Friday",6: "Saturday", 7: "Sunday"};
        var daysDropdown = $('#weekdays');
        daysDropdown.empty();
        var checkEmptyArray = [];
        if(startDate && endDate && endDate >= startDate){
            var currentDate = new Date(startDate);
            for (var d = new Date(startDate); d <= endDate; d.setDate(d.getDate() + 1)) {
                var day_id = new Date(d).getDay();
                if(day_id == 0){
                    day_id = 7;
                }
                // console.log("day id = "+day_id);
                if (jQuery.inArray(day_id, checkEmptyArray) !== -1) {
                    
                }else{
                    checkEmptyArray.push(day_id);
                    var option = $('<option></option>').attr('value', day_id).text(myArray[day_id]);
                    daysDropdown.append(option);
                }
                // console.log(myArray[day_id]);
            }
        }else 
        {
            daysDropdown.append('<option value="">Select  date range first</option>');
        }
    }

    var facility_type_data = $("#facility_type_id").find("option:selected").val();
    if (facility_type_data == 3 || facility_type_data === null || facility_type_data === undefined) {
        $(".daysdiv").show();
        $("#weekdays").prop('required', true);
    } else {
        $("#weekdays").removeAttr('required');
    }

    $(".useroption").on("change", function() {
        var user_id = $(this).find("option:selected").data('id');
        if (user_id) {
            $.ajax({
                type: 'get',
                url: site_url + 'admin/facility_reservations/web/FacilityWebController/userDetails',
                data: {
                    user_id: user_id
                },
                success: function(response) {
                    $(".userdata-div").html(response);
                    $('#userdata_model').modal('toggle');
                }
            });
        }
    });


    var disabledDates = [];
    getDisabledDates("<?= date('Y-m-d'); ?>")

    function getDisabledDates(date) {
        $.ajax({
            url: site_url + "admin/facilities/web/reservations/locked-dates",
            type: "POST",
            data: {
                date: date
            },
            success: function(res) {
                disabledDates = res;
            }
        });
    }

    function checkDateDisabled(date) {
        var year = date.getFullYear();
        var month1 = date.getMonth() + 1;
        var date_new = date.getDate();
        var date_new = date_new < 10 ? "0" + date_new : date_new;
        var month = month1 < 10 ? "0" + month1 : month1;
        var dmy = year + "-" + month + "-" + date_new;
        return [disabledDates.indexOf(dmy) == -1]
    }
    $("#datestart").datepicker({
        beforeShowDay: function(date) {
            return checkDateDisabled(date);
        },
        onSelect: function(dateText) {
            dateChange(dateText, 0);
            checkStartDate();
            console.log("Selected date: " + dateText + "; input's current value: " + this.value);
        },
    });
    $("#dateend").datepicker({
        beforeShowDay: function(date) {
            return checkDateDisabled(date);
        }
    }).on('click', function() { // added by vipin@11Apr2023
        $('.ui-state-disabled').on('click', function() {
            alert('Please Contact Admin For Date Extension');
        })
    });
    // $("#timestart").timepicker();
    // $("#timeend").timepicker();

    // end time must be greater then start time if date is same @Maulik-11-Jan-2024

    // $(document).ready(function() {
    //     // Initialize timepicker
    //     $("#timestart").timepicker();
    //     $("#timeend").timepicker();

    //     // Add change event handler for start time
    //     $("#timestart").on("change", function() {
    //         var startTime = $("#timestart").val();
    //         var endTime = $("#timeend").val();
    //         if (compareTimes(startTime, endTime) > 0) {
    //             $("#timeend").timepicker('setTime', startTime);
    //         }
    //     });

    //     // Add change event handler for end time
    //     $("#timeend").on("change", function() {
    //         updateEndTime();
    //     });

    //     // Function to compare two time strings
    //     function compareTimes(time1, time2) {
    //         return moment(time1, 'h:mm A').diff(moment(time2, 'h:mm A'));
    //     }

    //     // Function to compare two dates
    //     function compareDates(date1, date2) {
    //         return moment(date1).diff(moment(date2), 'days');
    //     }

    //     // Function to update end time based on start time
    //     function updateEndTime() {
    //         var startTime = $("#timestart").val();
    //         var endTime = $("#timeend").val();

    //         // Check if start date and end date are the same
    //         var startDate = $("#datestart").datepicker('getDate');
    //         var endDate = $("#dateend").datepicker('getDate');

    //         if (startDate && endDate && startDate.getTime() === endDate.getTime()) {
    //             // If the new start time is greater than the current end time, update end time
    //             if (compareTimes(startTime, endTime) > 0) {
    //                 $("#timeend").timepicker('setTime', startTime);
    //                 // Show popup if end time is less than start time
    //                 $('#myModalLabel').text('Invalid End Time');
    //                 $('#myModal').modal('show');
    //                 // alert('End time must be greater than start time')
    //             }
    //         } else {
    //             // If end date is less than start date, show popup
    //             if (compareDates(endDate, startDate) < 0) {
    //                 $('#modelDateMessage').text('End date must be greater than start date.');
    //                 $('#modelEndDate').modal('show');
    //                 // alert('End date must be greater than or equal to start date');
    //             }
    //         }
    //     }
    // });

    $(document).ready(function() {
        // Initialize timepicker
        $("#timestart").timepicker();
        $("#timeend").timepicker();

        // Add change event handler for start time
        $("#timestart").on("change", function() {
            var startTime = $("#timestart").val();
            var endTime = $("#timeend").val();
            if (compareTimes(startTime, endTime) > 0) {
                $("#timeend").timepicker('setTime', startTime);
            }
        });

        // Add change event handler for end time
        $("#timeend").on("change", function() {
            if(facilitytype != 2){
                updateEndTime();//@kiran@02012024-Not check for continues booking
            }
        });

        // Function to compare two time strings
        function compareTimes(time1, time2) {
            return moment(time1, 'h:mm A').diff(moment(time2, 'h:mm A'));
        }

        // Function to compare two dates
        function compareDates(date1, date2) {
            return moment(date1).diff(moment(date2), 'days');
        }

        // Function to update end time based on start time
        function updateEndTime() {
            var startTime = $("#timestart").val();
            var endTime = $("#timeend").val();

            // Show popup if end time is less than start time
            if (compareTimes(startTime, endTime) > 0) {
                $("#timeend").timepicker('setTime', startTime);
                $('#myModalLabel').text('Invalid End Time');
                $('#myModal').modal('show');
            }

            // Check if end date is less than start date
            var startDate = $("#datestart").datepicker('getDate');
            var endDate = $("#dateend").datepicker('getDate');
            if (endDate && startDate && endDate < startDate) {
                $('#modelDateMessage').text('End date must be greater than start date.');
                $('#modelEndDate').modal('show');
                var daysDropdown = $('#weekdays');
                daysDropdown.empty();
            }
        }
    });

    function checkStartDate() {
        var startDate = $("#datestart").datepicker('getDate');
        var today = new Date();
        today.setHours(0, 0, 0, 0);
        if (startDate < today) {
            $('#modelDateMessage').text('Start date must be greater than or equal to today.');
            $('#myModalDate').text('Invalid Start Date');
            $('#modelEndDate').modal('show');
            var daysDropdown = $('#weekdays');
            daysDropdown.empty();
        }else{
            weekdays_update();
        }
    }

    function checkEndDate() {
        var startDate = $("#datestart").datepicker('getDate');
        var endDate = $("#dateend").datepicker('getDate');
        var today = new Date();
        if (startDate && endDate) {
            if (endDate < startDate) {
                $('#modelDateMessage').text('End date must be greater than start date.');
                $('#myModalDate').text('Invalid End Date');
                $('#modelEndDate').modal('show');
                var daysDropdown = $('#weekdays');
                daysDropdown.empty();
            }else{
                weekdays_update();
            }
        }
    }
</script>

<script type="text/javascript">
    let facilitycount = "<?= $facilitycount; ?>";
    let facilitytype = "<?= $facilitytype; ?>";
    if (facilitycount == 1) {
        $(".enddatediv").css('order', 0);
        $(".endtimediv").css('order', 0);
        if (facilitytype == 2) {
            $(".enddatediv").css('order', 2);
            $(".endtimediv").css('order', 2);
        }
    }

    $("#facility_type_id").change(function(e) {
        var val = $(this).val();
        $(".enddatediv").css('order', 0);
        $(".endtimediv").css('order', 0);
        if (val == '2') {
            $(".enddatediv").css('order', 2);
            $(".endtimediv").css('order', 2);
        }
        if (val == 3) {
            $(".daysdiv").show();
            $("#weekdays").prop('required', true);
        } else {
            $("#weekdays").removeAttr('required');
            $(".daysdiv").hide();
        }
    }).trigger('change');

    $('#submitBtn').click(function(e) {
        e.preventDefault();
        if (!$("form").valid()) {
            return;
        }
        var formdata = $("form").serializeArray();
        var paramObj = {};
        paramObj['WeekDays'] = [];
        $.each(formdata, function(_, kv) {
            if (kv.name == 'WeekDays[]') {
                paramObj['WeekDays'].push(kv.value);
            } else {
                paramObj[kv.name] = kv.value;

            }
        });
        $.ajax({
            url: site_url + "admin/facilities/web/reservations/check-already",
            type: "POST",
            data: paramObj,
            success: function(res) {
                res = res.trim();
                if (res == "") {
                    $("form").submit();
                    return true;
                } else {
                    // alert(res);
                    // $('#modalMessage2').text(res);
                    $('#bookingExistAlert').modal('show');
                    // var rpn_confirm = confirm(res);
                    // if(!rpn_confirm){
                    //     e.preventDefault();
                    // }else{
                    //     $("form").submit();
                    // }
                }
            }
        });
        // Continue button click event
        $('#btnContinue').on('click', function() {
            $("form").submit();
        });
    });
</script>
<script>
    $("#btn-weekly").click(function(e) {
        var fromdate = "<?= date('m/d/Y'); ?>";
        var todate = "<?= date('m/d/Y', strtotime('+7 days')); ?>";
        setDate(this, fromdate, todate);
    });
    $("#btn-monthly").click(function(e) {
        var fromdate = "<?= date('m/d/Y'); ?>";
        var todate = "<?= date('m/d/Y', strtotime('+1 months')); ?>";
        setDate(this, fromdate, todate);
    });
    dateChange(moment().format('MM/DD/YYYY'), 1);
    //#vipin@11Apr2023
    function dateChange(date, is_first_time) {

        //@kiran check fiter type
        let is_filter_type = "<?= $other_data->is_filter_type; ?>";
        //@kiran changed for today logic
        /*$("#btn-today").click(function(e){
            var fromdate = "<?= date('m/d/Y'); ?>";
            var todate = "<?= date('m/d/Y'); ?>";
            setDate(this,fromdate,todate,todate);
        });*/
        if (is_filter_type == 1) {
            var fromdate = moment(date).format('MM/DD/YYYY');
            var todate = moment(date).format('MM/DD/YYYY');
            setDate(this, fromdate, todate, todate, 1);
        }

        //@kiran new for next-2days 
        /*$("#btn-next").click(function(e){
            var fromdate = "<?= date('m/d/Y'); ?>";
            var todate = "<?= date('m/d/Y', strtotime('+2 days')); ?>";
            setDate(this,fromdate,todate,todate);
        });*/
        if (is_filter_type == 2) {
            var fromdate = moment(date).format('MM/DD/YYYY');
            var todate = moment(date).add(2, 'days').format('MM/DD/YYYY');
            setDate(this, fromdate, todate, todate, is_first_time);
        }

        //@kiran for weekday logic
        /*$("#btn-weekday").click(function(e){
            <?php
            $fromdate = date('D') != 'Mon' ? date('m/d/Y', strtotime('next monday')) : date('m/d/Y');
            $todate = date('m/d/Y', strtotime($fromdate . '+6 days'));
            $isdateblock = date('m/d/Y', strtotime($todate));
            ?>
            setDate(this,'<?= $fromdate; ?>','<?= $todate; ?>','<?= $isdateblock; ?>');
        });*/
        if (is_filter_type == 3) {
            var fromdate = moment(date).isoWeekday() != 1 ? moment(date).add(1, 'weeks').isoWeekday(1).format('MM/DD/YYYY') : moment(date).isoWeekday(1).format('MM/DD/YYYY');
            var todate = moment(date).isoWeekday() != 1 ? moment(date).add(1, 'weeks').isoWeekday(7).format('MM/DD/YYYY') : moment(date).isoWeekday(7).format('MM/DD/YYYY');
            setDate(this, fromdate, todate, todate, 0);
        }
    }

    function setDate(thisa, fromdate, todate, isblock = null, is_first_time) {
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
        if (is_first_time == '1') {
            $dateEnd.val(fromdate); //enddate set issue resolved
        } else {
            $dateEnd.val(todate); //enddate set issue resolved
        }

        // Set the max date if isblock is provided
        if (isblock) {
            $dateEnd.datepicker('option', 'maxDate', isblock);
        }
    }
</script>