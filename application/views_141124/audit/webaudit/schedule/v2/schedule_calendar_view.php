<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
?>
<?php $this->load->view("layout/header");?>

<link href="<?=site_url();?>assets/vendors/custom/fullcalendar/fullcalendar.bundle.css" rel="stylesheet" type="text/css" />
<style type="text/css">
    .fc-today
    {
      background-color:#eff0f5 !important;
    }
    .m-fc-event--solid-success{
        background: #59B054 !important;
    }
    .m-fc-event--solid-warning{
        background: #F7C033 !important;
    }
    .m-fc-event--solid-danger{
        background: #EA4334 !important;
        color:#fff !important;
    }
    .m-fc-event--solid-reschedule{
        background: #C1BEBD !important;
        color:#000 !important;
    }

    .border-monthly{
        border-left: 4px solid #8B8B8B !important; 
    }
    .border-weekly{
        border-left: 4px solid #05ffea !important;
    }
    .border-daily{
        border-left: 4px solid #1893fa !important;
    }
    .border-custom{
        border-left: 4px solid #1893fa !important;
    }

    .button-monthy{
        border: 0;
        padding: 12px 6px 0px;
        background: #8B8B8B;
    }
    .button-weekly{
        border: 0;
        padding: 12px 6px 0px;
        background: #05ffea;
    }
    .button-daily{
        border: 0;
        padding: 12px 6px 0px;
        background: #1893fa;
    }
    .button-pending{
        border: 0;
        padding: 12px 6px 0px;
        background: #F7C033;
    }
    .button-completed{
        border: 0;
        padding: 12px 6px 0px;
        background: #6AA44F;
    }
    .button-skip{
        border: 0;
        padding: 12px 6px 0px;
        background: #EA4334;
    }
</style>
<div class="m-content">
    <div class="row">
        <div class="col-lg-12">
            <!--begin::Portlet-->
            <div class="m-portlet" id="m_portlet">
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title">
                            <span class="m-portlet__head-icon">
                                <i class="flaticon-map-location"></i>
                            </span>
                            <h3 class="m-portlet__head-text">
                                Schedule Calendar
                            </h3>
                        </div>
                    </div>
                    <!-- <div class="m-portlet__head-tools">
                        <ul class="m-portlet__nav">
                            <li class="m-portlet__nav-item">
                                <a href="#" class="btn btn-accent m-btn m-btn--custom m-btn--icon m-btn--pill m-btn--air">
                                    <span>
                                        <i class="la la-plus"></i>
                                        <span>
                                            Add Event
                                        </span>
                                    </span>
                                </a>
                            </li>
                        </ul>
                    </div> -->
                </div>
                <div class="m-portlet__body">
                    <div class="ColorInfoFrequency">
                        <button class="button-daily"></button>&nbsp;<strong>Daily</strong>&nbsp;
                        <button class="button-weekly"></button>&nbsp;<strong>Weekly</strong>&nbsp;
                        <button class="button-monthy"></button>&nbsp;<strong>Monthly</strong>&nbsp;
                    </div>
                    <div class="ColorInfoStatus">
                        <button class="button-pending"></button>&nbsp;<strong>Pending</strong>&nbsp;
                        <button class="button-completed"></button>&nbsp;<strong>Completed</strong>&nbsp;
                        <button class="button-skip"></button>&nbsp;<strong>Missed</strong>&nbsp;
                    </div>
                    <div id="schedule_calendar"></div>
                </div>
            </div>
            <!--end::Portlet-->
        </div>
    </div>
</div>

<?php $this->load->view("layout/footer");?>

<script src="<?=site_url();?>assets/vendors/custom/fullcalendar/fullcalendar.bundle.js" type="text/javascript"></script>

<!-- <script src="<?=site_url();?>assets/demo/demo3/custom/components/calendar/basic.js" type="text/javascript"></script>
 -->
<script type="text/javascript">
    
    var current_date = "<?=date('Y-m-d');?>";

    function scheduleCalendarView(jsondata) {
        var todayDate = moment().startOf('day');
        var YM = todayDate.format('YYYY-MM');
        var YESTERDAY = todayDate.clone().subtract(1, 'day').format('YYYY-MM-DD');
        var TODAY = todayDate.format('YYYY-MM-DD');
        var TOMORROW = todayDate.clone().add(1, 'day').format('YYYY-MM-DD');

        $('#schedule_calendar').fullCalendar({
            header: {
                left: 'prev,next today',
                center: 'title',
                right: 'month,agendaWeek,agendaDay,listWeek'
            },
            editable: true,
            eventLimit: 2, // allow "more" link when too many events
            navLinks: true,
            events: CalendarEvents(jsondata),
            eventRender: function(event, element) {

                if (element.hasClass('fc-day-grid-event')) {
                    element.data('content', event.description);
                    element.data('placement', 'top');
                    mApp.initPopover(element);
                } else if (element.hasClass('fc-time-grid-event')) {
                    element.find('.fc-title').append('<div class="fc-description">' + event.description + '</div>'); 
                } else if (element.find('.fc-list-item-title').lenght !== 0) {
                    element.find('.fc-list-item-title').append('<div class="fc-description">' + event.description + '</div>'); 
                }

                //display description in month view
                element.find('.fc-title').append('<div class="fc-description" style="color:black;">' + event.description + '</div><div><strong>' + event.additionalText + '</strong></div>'); 
            },
            /*viewRender: function(view, element) {
              var b = $('#schedule_calendar').fullCalendar('getDate');
              var date = b.format('L');
              //first date of selected month
            },*/
        });
    }

    jQuery(document).ready(function() {
        var schedule_data = '<?=json_encode($schedule_list);?>';
        var jsondata = JSON.parse(schedule_data);console.log(jsondata);
        scheduleCalendarView(jsondata);
    });

    function CalendarEvents(jsondata)
    {
        var todayDate = moment().startOf('day');
        var YM = todayDate.format('YYYY-MM');
        var YESTERDAY = todayDate.clone().subtract(1, 'day').format('YYYY-MM-DD');
        var TODAY = todayDate.format('YYYY-MM-DD');
        var TOMORROW = todayDate.clone().add(1, 'day').format('YYYY-MM-DD');
        var data = [];
        for (var i = 0; i < jsondata.length; i++) 
        {
            var className = "";
            var url = "";
            var rescheduleText = "";

            if(jsondata[i].schedule_audit_status == "Pending"){
                className = "m-fc-event--solid-warning";
                console.log(current_date);
                console.log(jsondata[i].schedule_date);
                if(jsondata[i].schedule_date <= current_date){
                    /*url = "<?=site_url();?>admin/audit/question/list?schedule_id="+jsondata[i].schedule_id+"&checksheet_id="+jsondata[i].checksheet_id+"&schedule_date="+jsondata[i].schedule_date;

                    if(jsondata[i].module_type == 'question_audit'){
                        url = "<?=site_url();?>admin/questionwise/audit/question/list?schedule_id="+jsondata[i].schedule_id+"&schedule_date="+jsondata[i].schedule_date;
                    }*/
                    url = "<?=site_url();?>admin/module/schedule/selection?schedule_id="+jsondata[i].schedule_id+"&checksheet_id="+jsondata[i].checksheet_id+"&schedule_date="+jsondata[i].schedule_date+"&module_id="+jsondata[i].module_id;
                }
            }else if(jsondata[i].schedule_audit_status == "Completed"){
                className = "m-fc-event--solid-success";
                //m-fc-event--success 
            }else if(jsondata[i].schedule_audit_status == "Scheduled Skip"){
                className = "m-fc-event--solid-reschedule";
                rescheduleText = "Rescheduled";
                //m-fc-event--success 
            }else if(jsondata[i].schedule_audit_status == "Rescheduled"){
                className = "m-fc-event--solid-reschedule";
                if(jsondata[i].schedule_date == current_date){
                    url = "<?=site_url();?>admin/module/schedule/selection?schedule_id="+jsondata[i].schedule_id+"&checksheet_id="+jsondata[i].checksheet_id+"&schedule_date="+jsondata[i].schedule_date+"&module_id="+jsondata[i].module_id;
                }
            }else{
                className = "m-fc-event--solid-danger";
            }

            if(jsondata[i].frequency == "Daily"){
                className += " border-daily";
            }else if(jsondata[i].frequency == "Weekly"){
                className += " border-weekly";
            }else if(jsondata[i].frequency == "Monthly"){
                className += " border-monthly";
            }else if(jsondata[i].frequency == "Custom"){
                className += " border-custom";
            }
            
            var object_push = {
                id:jsondata[i].schedule_id,
                title: jsondata[i].checksheet_name,
                //start: YM + '-01',
                url: url,
                start:jsondata[i].schedule_date,
                description: jsondata[i].location_name,
                className: className,
                additionalText: rescheduleText
            };
            data.push(object_push);           
        }
        
        return data;
    }
</script>