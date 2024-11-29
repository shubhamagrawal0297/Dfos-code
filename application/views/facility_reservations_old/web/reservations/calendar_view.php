<?php $this->load->view("layout/header");?>
<link href="<?=site_url();?>assets/vendors/custom/fullcalendar/fullcalendar.bundle.css" rel="stylesheet" type="text/css" />
<style type="text/css">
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
    .userRemarkDiv{
        margin-bottom: 0;
        margin-top: 5px;
    }
    .fc-widget-content > .fc-event-container{
        max-height: 200px;
        height: 200px;
        overflow-y: scroll;
        overflow-x: hidden;
    }
    .fc-agendaWeek-view tr {
        height: 50px;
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
                                Reservations Calendar
                            </h3>
                        </div>
                    </div>
                </div>
                <div class="m-portlet__body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                        <?php if($rooms):?>
                            <select class="form-control" id="room_id">
                                <option value="0">Select</option>
                                <?php foreach($rooms as $room):?>
                                    <option value="<?=$room->name;?>" rel="<?=$room->question_id;?>"><?=$room->name;?></option>
                                <?php endforeach;?>
                            </select>
                        <?php endif;?>
                        </div>
                        <div class="col-md-6 mb-3 text-right">
                            <button class="btn btn-blueButton print-pdf-btn">PDF</button> 
                            <a href="<?=site_url('admin/facilities/web/reservations/table-view');?>" class="btn btn-primary" target="_blank" >Table View</a>
                        </div>
                    </div>
                    <div id="reservation_calendar"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view("layout/footer");?>

<script src="<?=site_url();?>assets/vendors/custom/fullcalendar/fullcalendar.bundle.js" type="text/javascript"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.3.4/jspdf.min.js"></script>

<!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js" integrity="sha512-qZvrmS2ekKPF2mSznTQsxqPgnpkI4DNTlrdUmTzrDgektczlKNRRhy5X5AAOnx5S09ydFYWWNSfcEqDTTHgtNA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script> -->

<!-- <script  src="https://cdnjs.cloudflare.com/ajax/libs/amcharts/3.13.3/exporting/jspdf.plugin.addimage.js"></script> -->
<!-- <script  src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/0.5.0-beta4/html2canvas.min.js"></script> -->

<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>


<script type="text/javascript">
    $("#room_id").select2();
</script>

<script type="text/javascript">
    $('#reservation_calendar').fullCalendar({
        defaultView: 'agendaWeek',
        header: {
            left: 'prev,next today',
            center: 'title',
            right: 'month,agendaWeek,agendaDay,listWeek'
        },
        plugins: [
            // adaptivePlugin
        ],
        minTime: "08:00:00",
        editable: true,
        editable: false,
        eventLimit: true, // allow "more" link when too many events
        navLinks: true,
        events: function(start, end, timezone, callback) {
            var b = $('#reservation_calendar').fullCalendar('getDate');
            var date = b.format('L');
            $.ajax({
                type: 'GET',
                url: site_url+"admin/facilities/web/reservations/calendar-filter",
                data : {date:date},
                dataType: "json",
                success: function (data){
                    var events = [];
                    $.each(data, function(i, value) {

                        var url = ""
                        var className = "m-fc-event--solid-danger";
                        if(value.is_approval == 1){
                            url = site_url+"admin/facilities/web/reservations/approvals/detail/"+value.id;
                        }
                        if(value.approve_status == 0){
                            className = "m-fc-event--solid-warning";
                        }else if(value.approve_status == 1){
                            className = "m-fc-event--solid-success";
                        }
                        
                        var object_push = {
                            id:value.id,
                            start:value.time_start,
                            end:value.time_end,
                            title: value.facility_name,
                            audit_answers:value.audit_answers,
                            className:className,
                            url:url
                        };
                        events.push(object_push);
                    });
                    callback(events);
                }
            });
        },
        eventClick: function(calEvent, jsEvent, view) {
        },
        eventRender: function(event, element) {
            
            if(event.audit_answers){

                var room_name = $("#room_id option:selected").val();
                var room_q_id = $("#room_id option:selected").attr('rel');
                var room_answer = "";

                for(i=0;i < event.audit_answers.length; i++){
                    var reservation_by_html = `<p class='userRemarkDiv'><strong style='color:black;font-size:11px;'>${event.audit_answers[i].question_name}</strong> : <span class='userRemark'>${event.audit_answers[i].answer}</span></p>`;

                    if(room_q_id && room_q_id == event.audit_answers[i].question_id){
                        room_answer = event.audit_answers[i].answer;
                    }

                    element.find('.fc-title').append(reservation_by_html);
                }

                if(room_q_id && room_name != room_answer){
                    return false;
                }
            }
        }
    });

    $('#room_id').on('change',function(){
        $('#reservation_calendar').fullCalendar('rerenderEvents');
    });



    $('#cmd').click(function () {
        
    });

    $(".print-pdf-btn").on("click",function (){
        html2canvas(document.getElementById("reservation_calendar")).then(function (canvas) {
            //for give white BG
            var context  = canvas.getContext('2d');
            context.save();
            context.globalCompositeOperation = 'destination-over';
            context.fillStyle = "rgb(255, 255, 255)";
            context.fillRect(0, 0, canvas.width, canvas.height);
            context.restore();
            
            var imgData = canvas.toDataURL('image/jpeg',1);
            
            var doc = new jsPDF('p', 'mm', 'a4');

            doc.addImage(imgData, 'JPEG', 10, 10,180, 297);
            downloadPDF(doc.output(), "reservation_calendar.pdf", "text/pdf");
            
        });

    });

    function downloadPDF(strData, strFileName, strMimeType) {
        var D = document,
            A = arguments,
            a = D.createElement("a"),
            d = A[0],
            n = A[1],
            t = A[2] || "text/plain";

        //build download link:
        a.href = "data:" + strMimeType + "," + escape(strData);

        if (window.MSBlobBuilder) {
            var bb = new MSBlobBuilder();
            bb.append(strData);
            return navigator.msSaveBlob(bb, strFileName);
        } /* end if(window.MSBlobBuilder) */

        if ('download' in a) {
            a.setAttribute("download", n);
            a.innerHTML = "downloading...";
            D.body.appendChild(a);
            setTimeout(function() {
                var e = D.createEvent("MouseEvents");
                e.initMouseEvent("click", true, false, window, 0, 0, 0, 0, 0, false, false,
                    false, false, 0, null);
                a.dispatchEvent(e);
                D.body.removeChild(a);
            }, 66);
            return true;
        } /* end if('download' in a) */

        //do iframe dataURL download:
        var f = D.createElement("iframe");
        D.body.appendChild(f);
        f.src = "data:" + (A[2] ? A[2] : "application/octet-stream") + (window.btoa ? ";base64"
            : "") + "," + (window.btoa ? window.btoa : escape)(strData);
        setTimeout(function() {
            D.body.removeChild(f);
        }, 333);
        return true;
    } 


</script>