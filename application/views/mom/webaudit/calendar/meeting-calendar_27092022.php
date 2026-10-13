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
        background: #8B8B8B;
    }
    .button-weekly{
        background: #05ffea;
    }
    .button-daily{
        background: #1893fa;
    }
    .button-pending{
        background: #F7C033;
    }
    .button-completed{
        background: #6AA44F;
    }
    .button-skip{
        background: #EA4334;
    }
    .button-upcoming{
        background: #C1BEBD;
    }
    .schedule-info-icon{
        border: 0;
        padding: 12px 6px 0px;
        border-radius: 50%;
    }
    .fc-widget-content > .fc-event-container{
        max-height: 200px;
        height: 200px;
        overflow-y: scroll;
        overflow-x: hidden;
    }
    .userRemark{
        color: #000;
        font-weight: bold;
    }
    .userRemarkDiv{
        margin-bottom: 0;
        margin-top: 7px;
    }
    .canceled_meet{
        text-decoration: line-through !important;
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
                                Meeting Calendar
                            </h3>
                        </div>
                    </div>
                </div>
                <div class="m-portlet__body">
                    <div class="ColorInfoFrequency">
                        <button class="button-daily schedule-info-icon"></button>&nbsp;<strong>Daily</strong>&nbsp;
                        <button class="button-weekly schedule-info-icon"></button>&nbsp;<strong>Weekly</strong>&nbsp;
                        <button class="button-monthy schedule-info-icon"></button>&nbsp;<strong>Monthly</strong>&nbsp;
                    </div>
                    <div class="ColorInfoStatus">
                        <button class="button-pending schedule-info-icon"></button>&nbsp;<strong>Pending</strong>&nbsp;
                        <button class="button-completed schedule-info-icon"></button>&nbsp;<strong>Completed</strong>&nbsp;
                        <button class="button-skip schedule-info-icon"></button>&nbsp;<strong>Missed</strong>&nbsp;
                        <button class="button-upcoming schedule-info-icon"></button>&nbsp;<strong>UpComing</strong>&nbsp;
                    </div>
                    <div id="schedule_calendar"></div>
                </div>
            </div>
            <!--end::Portlet-->
        </div>
    </div>
</div>

<!-- Meeting calendar popup -->
<div class="modal fade" id="meetingview" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">
          Meeting : <span class="date_cls_header"></span>
        </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">
            &times;
          </span>
        </button>
      </div>
      <div class="modal-body">
          <div class="map-meetingview">
                <div class="meetingData">
                    <div class="mb-3">
                        <p><strong>Meeting Name : </strong><span class="meetingName"></span></p>
                        <p><strong>Project Name : </strong><span class="projectName"></span></p>
                        <p><strong>Group Name : </strong><span class="groupName"></span></p>
                        <p><strong>Status : </strong><span class="meetStatus"></span></p>
                        <p><strong>Remark : </strong><span class="remarkText"></span></p>
                    </div>
                    <div class="mb-3">
                        <a href="" class="btn btn-primary" id="meetingClosurebtn">Click to Close Meeting</a>
                        <button class="btn btn-danger" id="addRemarkbtn">Cancel Meeting</button>
                    </div>
                </div>
                <div class="remarkAddDiv" style="display: none;">
                    <div class="row">
                        <div class="col-md-12">
                            <form action="<?=site_url();?>admin/mom/web/meetings/cancel/store" method="post">
                                <input type="hidden" name="meeting_id" value="" class="meeting_id_cls">
                                <input type="hidden" name="project_id" value="" class="project_id_cls">
                                <input type="hidden" name="date" value="" class="date_cls">
                                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                                <div class="form-group">
                                    <label>Cancel Remark</label>
                                    <textarea class="form-control" name="remark" id="remark_id" placeholder="Remark"></textarea>
                                </div>
                                <div class="form-group">
                                    <button type="submit" class="btn btn-primary">Submit</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
          </div>
      </div>
    </div>
  </div>
</div>
<!-- end -->

<?php $this->load->view("layout/footer");?>

<script src="<?=site_url();?>assets/vendors/custom/fullcalendar/fullcalendar.bundle.js" type="text/javascript"></script>

<script type="text/javascript">
    var current_date = '<?=date('Y-m-d');?>';
    $('#schedule_calendar').fullCalendar({
        header: {
            left: 'prev,next today',
            center: 'title',
            right: 'month,agendaWeek,agendaDay,listWeek'
        },
        editable: true,
        eventLimit: true, // allow "more" link when too many events
        navLinks: true,
        events: function(start, end, timezone, callback) {
            var b = $('#schedule_calendar').fullCalendar('getDate');
            var date = b.format('L');
            $.ajax({
                type: 'GET',
                url: site_url+"admin/mom/web/meetings/calendar-filter",
                data : {date:date},
                success: function (data){
                    var jsondata = jQuery.parseJSON(data);
                    var events = [];
                    $.each(jsondata, function(i, value) {
                        
                        var className = "";
                        var url = "";

                        if( (jsondata[i].is_meeting_closure && jsondata[i].date == current_date) || jsondata[i].meeting_status == 'Completed'){
                            url = "<?=site_url();?>admin/mom/web/meetings/closure/"+jsondata[i].project_id+"/"+jsondata[i].id+"?date="+jsondata[i].date;
                        }

                        if(jsondata[i].meeting_status == "Pending"){
                            className = "m-fc-event--solid-warning";
                        }else if(jsondata[i].meeting_status == "Completed"){
                            className = "m-fc-event--solid-success";
                        }else if(jsondata[i].meeting_status == "Skip"){
                            className = "m-fc-event--solid-danger";
                        }else if(jsondata[i].meeting_status == "UpComing"){
                            className = "m-fc-event--solid-reschedule";
                        }else{
                            className = "m-fc-event--solid-warning";
                        }

                        if(jsondata[i].frequency == "daily"){
                            className += " border-daily";
                        }else if(jsondata[i].frequency == "weekly"){
                            className += " border-weekly";
                        }else if(jsondata[i].frequency == "monthly"){
                            className += " border-monthly";
                        }else if(jsondata[i].frequency == "custom"){
                            className += " border-custom";
                        }

                        var object_push = {
                            id:jsondata[i].id,
                            title: jsondata[i].name,
                            description:jsondata[i].description,
                            openurl: url,
                            start:jsondata[i].date,
                            date_selected:jsondata[i].date,
                            className: className,
                            project_name:jsondata[i].project_name,
                            project_id:jsondata[i].project_id,
                            group_name:jsondata[i].group_name,
                            is_meeting_closure:jsondata[i].is_meeting_closure,
                            frequency_label:jsondata[i].frequency_label,
                            status:jsondata[i].meeting_status,
                            remark:jsondata[i].remark
                        };

                        if(object_push.status == 'Canceled'){
                            object_push.className = "canceled_meet";
                            object_push.title = object_push.title+" : "+object_push.status;
                        }

                        events.push(object_push);

                    });
                    callback(events);
                }
            });
        },
        eventRender: function(event, element) { 
            element.find('.fc-title').append("<br/><p class='userRemarkDiv'><strong style='color:blue'>Project</strong> : <span class='userRemark'>" + event.project_name+"</span></p>");
        },
        eventClick: function(calEvent, jsEvent, view) {
            
            if( calEvent.is_meeting_closure && (calEvent.status == 'UpComing' || calEvent.status == 'Pending') ) {
                
                $("#meetingClosurebtn").show();
                $("#addRemarkbtn").show();
                if(calEvent.status == 'UpComing'){
                    $("#meetingClosurebtn").hide();
                }

                $(".meetingName").text(calEvent.title);
                $(".projectName").text(calEvent.project_name);
                $(".groupName").text(calEvent.group_name);
                $(".date_cls_header").text(calEvent.date_selected);
                $(".remarkText").text(calEvent.remark);
                $(".meetStatus").text(calEvent.status);
                $("#meetingClosurebtn").attr("href",calEvent.openurl);
                $(".meeting_id_cls").val(calEvent.id);
                $(".project_id_cls").val(calEvent.project_id);
                $(".date_cls").val(calEvent.date_selected);
                $('#meetingview').modal('toggle');

            }else if(calEvent.status != 'Pending'){
                $("#meetingClosurebtn").hide();
                $("#addRemarkbtn").hide();
                $(".meetingName").text(calEvent.title);
                $(".projectName").text(calEvent.project_name);
                $(".groupName").text(calEvent.group_name);
                $(".date_cls_header").text(calEvent.date_selected);
                $(".remarkText").text(calEvent.remark);
                $(".meetStatus").text(calEvent.status);
                $('#meetingview').modal('toggle');
            }else{
                if (calEvent.url) {
                  location.href = calEvent.url;
                  return false;
                }
            }


        }
    });

    $("#addRemarkbtn").click(function(e){
        $(".remarkAddDiv").toggle();
    });

</script>