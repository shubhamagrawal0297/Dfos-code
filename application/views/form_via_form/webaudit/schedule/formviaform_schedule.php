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
    .m-fc-event--solid-daily{
        background: lightgrey !important;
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
        color: #fff;
        font-weight: bold;
    }
    .userRemarkDiv{
        margin-bottom: 0;
        margin-top: 7px;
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

<!-- Map model -->
<div class="modal fade" id="scheduleview" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">
          Schedule
        </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">
            &times;
          </span>
        </button>
      </div>
      <div class="modal-body">
          <div class="map-scheduleview">
                <div class="scheduleData">
                    <div class="mb-3">
                        <strong>Checksheet Name : </strong><span class="checksheetName"></span>
                    </div>
                    <div class="mb-3">
                        <strong><span class="plant_label"></span>  : </strong><span class="plantName"></span>
                    </div>
                    <div class="mb-3">
                        <strong><span class="area_label"></span>  : </strong><span class="areaName"></span>
                    </div>
                    <div class="mb-3">
                        <strong><span class="resource_label"></span> : </strong><span class="resourceName"></span>
                    </div>
                    <div class="mb-3">
                        <strong><span class="subresource_label"></span> : </strong><span class="subresourceName"></span>
                    </div>
                    <div class="mb-3 audit_done_today_div">
                        <strong>Audit done today : </strong><span class="audit_done_today_value"></span>
                    </div>
                    <div class="mb-3">
                        <strong>Remark : </strong><span class="scheduleRemark"></span>
                    </div>
                    <div class="mb-3">
                        <a href="" class="btn btn-primary" id="scheduleaddbtn">Click to Perform audit</a>
                        <button class="btn btn-danger" id="addRemarkbtn">Add Remark</button>
                    </div>
                </div>
                <div class="remarkAddDiv" style="display: none;">
                    <div class="row">
                        <div class="col-md-12">
                            <form action="<?=site_url();?>admin/web/formviaform/schedule/remarkstore" method="post">
                                <input type="hidden" name="fvf_schedule_id" value="" class="fvf_schedule_id_cls">
                                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                                <div class="form-group">
                                    <label>Remark</label>
                                    <textarea class="form-control" name="schedule_user_remark" id="schedule_user_remark_id" placeholder="Remark"></textarea>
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
<!-- End map model -->

<script type="text/javascript">
    var current_date = '<?=$current_date;?>';
    $('#schedule_calendar').fullCalendar({
        defaultView: 'agendaDay',
        aspectRatio: 1,
        header: {
            left: '',//prev,next today @kiran@17-5-23 remove buttons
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
                url: site_url+"admin/web/formviaform/schedule/filter",
                data : {date:date},
                success: function (data){
                    var jsondata = jQuery.parseJSON(data);
                    console.log(jsondata);
                    var events = [];
                    $.each(jsondata, function(i, value) {
                        var className = "";
                        var url = "";
                        if(jsondata[i].schedule_audit_status == "Pending"){
                            className = "m-fc-event--solid-warning";
                            if(jsondata[i].schedule_date <= current_date){
                                //@kiran@10-5-23 Is section show
                                if(jsondata[i].is_section_wise_audit == 1 && jsondata[i].is_section_show == 1){
                                    url = "<?=site_url();?>admin/web/formviaform/main/section/"+jsondata[i].fvf_main_form_id+"?fvf_schedule_id="+jsondata[i].fvf_schedule_id;
                                }else if(jsondata[i].is_section_wise_audit == 1 && jsondata[i].is_section_show == 0){
                                    url = "<?=site_url();?>admin/web/formviaform/main/formfields/"+jsondata[i].fvf_main_form_id+"?fvf_schedule_id="+jsondata[i].fvf_schedule_id+"&fvf_section_id="+jsondata[i].fvf_section_id;
                                }else{
                                    url = "<?=site_url();?>admin/web/formviaform/main/formfields/"+jsondata[i].fvf_main_form_id+"?fvf_schedule_id="+jsondata[i].fvf_schedule_id;
                                }
                            }
                        }else if(jsondata[i].schedule_audit_status == "Completed"){
                            className = "m-fc-event--solid-success";
                            if(jsondata[i].is_daily_frequency == 1){
                                className = "m-fc-event--solid-daily";
                                //@kiran@10-5-23 Is section show
                                if(jsondata[i].is_section_wise_audit == 1 && jsondata[i].is_section_show == 1){
                                    url = "<?=site_url();?>admin/web/formviaform/main/section/"+jsondata[i].fvf_main_form_id+"?fvf_schedule_id="+jsondata[i].fvf_schedule_id;
                                }else if(jsondata[i].is_section_wise_audit == 1 && jsondata[i].is_section_show == 0){
                                    url = "<?=site_url();?>admin/web/formviaform/main/formfields/"+jsondata[i].fvf_main_form_id+"?fvf_schedule_id="+jsondata[i].fvf_schedule_id+"&fvf_section_id="+jsondata[i].fvf_section_id;
                                }else{
                                    url = "<?=site_url();?>admin/web/formviaform/main/formfields/"+jsondata[i].fvf_main_form_id+"?fvf_schedule_id="+jsondata[i].fvf_schedule_id;
                                }
                            }
                        }else if(jsondata[i].schedule_audit_status == "Skip"){
                            className = "m-fc-event--solid-danger";
                        }else{
                            className = "m-fc-event--solid-warning";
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
                            id:jsondata[i].fvf_schedule_id,
                            title: jsondata[i].form_name,
                            description:jsondata[i].schedule_user_remark,
                            //url: url,
                            openurl: url,
                            start:jsondata[i].schedule_date,
                            //start:jsondata[i].schedule_startdate,
                            //end:jsondata[i].schedule_enddate,
                            className: className,
                            status:jsondata[i].schedule_audit_status,
                            area_name:jsondata[i].area_name,
                            resource_name:jsondata[i].resource_name,
                            area_label:jsondata[i].area_label,
                            resource_label:jsondata[i].resource_label,
                            plant_label:jsondata[i].plant_label,
                            plant_name:jsondata[i].plant_name,
                            subresource_label:jsondata[i].subresource_label,
                            subresource_name:jsondata[i].subresource_name,
                            audit_done_today:jsondata[i].audit_done_today,
                            audit_total_today:jsondata[i].audit_total_today,
                            is_daily_frequency:jsondata[i].is_daily_frequency
                        };
                        events.push(object_push);  
                    });
                    callback(events);
                }
            });
        },
        eventClick: function(calEvent, jsEvent, view) {
            if(calEvent.status == "Pending" || calEvent.is_daily_frequency == 1){
                $(".checksheetName").text(calEvent.title);
                $(".scheduleRemark").text(calEvent.description);
                $(".plant_label").text(calEvent.plant_label);
                $(".area_label").text(calEvent.area_label);
                $(".resource_label").text(calEvent.resource_label);
                $(".subresource_label").text(calEvent.subresource_label);
                $(".plantName").text(calEvent.plant_name);
                $(".areaName").text(calEvent.area_name);
                $(".resourceName").text(calEvent.resource_name);
                $(".subresourceName").text(calEvent.subresource_name);
                $("#scheduleaddbtn").attr("href",calEvent.openurl);
                $(".fvf_schedule_id_cls").val(calEvent.id);
                $("#schedule_user_remark_id").val(calEvent.description);
                $('#scheduleview').modal('toggle');

                $(".audit_done_today_div").hide();
                if(calEvent.audit_done_today > 0){
                    $(".audit_done_today_div").show();
                    $(".audit_done_today_value").html(calEvent.audit_done_today+" / "+calEvent.audit_total_today);
                }
            }
        },
        eventRender: function(event, element) { 
            if(event.description){
                var remark_html = `<br/><p class='userRemarkDiv'><strong style='color:blue'>Remark</strong> : <span class='userRemark'>${event.description}</span></p>`;
                element.find('.fc-title').append(remark_html);
            }
            if(event.area_name){
                var plant_html = `<p class='userRemarkDiv'><strong style='color:blue'>${event.plant_label}</strong> : <span class='userRemark'>${event.plant_name}</span></p>`;
                element.find('.fc-title').append(plant_html);
                var area_html = `<p class='userRemarkDiv'><strong style='color:blue'>${event.area_label}</strong> : <span class='userRemark'>${event.area_name}</span></p>`;
                element.find('.fc-title').append(area_html);
            }
            if(event.resource_name){
                var resource_html = `<p class='userRemarkDiv'><strong style='color:blue'>${event.resource_label}</strong> : <span class='userRemark'>${event.resource_name}</span></p>`;
                element.find('.fc-title').append(resource_html);
                var subresource_html = `<p class='userRemarkDiv'><strong style='color:blue'>${event.subresource_label}</strong> : <span class='userRemark'>${event.subresource_name}</span></p>`;
                element.find('.fc-title').append(subresource_html);
            }
            if(event.audit_done_today > 0){
                var total_audit_html = `<p class='userRemarkDiv'><strong style='color:blue'>Audit done today</strong> : <span class='userRemark'>${event.audit_done_today} / ${event.audit_total_today}</span></p>`;
                element.find('.fc-title').append(total_audit_html);
            }
        }
    });

    $("#addRemarkbtn").click(function(e){
        $(".remarkAddDiv").toggle();
    });

</script>