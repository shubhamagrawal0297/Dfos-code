<?php
$this->load->view("layout/header");
?>
<style type="text/css">
    .schedule-div {
        border: 2px solid lightgrey;
        padding: 7px;
        border-radius: 10px;
        max-height: 450px;
        overflow-y: scroll;
    }

    .schedule-div::-webkit-scrollbar {
        width: 7px;
    }

    .schedule-div::-webkit-scrollbar-thumb {
        background: #888;
        /* Background color of the thumb */
        border-radius: 5px;
        /* Rounded corners of the thumb */
    }

    .schedule-row {
        padding: 7px;
        border-radius: 5px;
        margin: 10px;
        box-shadow: 0px 1px 15px 1px rgba(69, 65, 78, 0.08);
        color: #000;
        font-size: 1.1rem;
    }

    .schedule-pending {
        background: #F7C033 !important;
    }

    .schedule-completed {
        background: #59B054 !important;
    }

    .schedule-pending-daily {
        background: lightgrey !important;
    }

    .schedule-skip {
        background: #EA4334 !important;
    }

    .schedule-draft{
        background: #64C9FA !important;
    }

    .datepicker-inline {
        z-index: 99 !important;
    }
</style>
<?php
set_audit_previous_url_cookie(current_url() . '?' . $_SERVER['QUERY_STRING']);
?>
<div class="m-content">
    <div class="row">
        <div class="col-md-12">
            <div class="m-portlet m-portlet--mobile">
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title" style="float:left;">
                            <h3 class="m-portlet__head-text">Schedules</h3>
                        </div>
                        <div class="form-group">
                            <input type="text" class="form-control" id="schedule_search" placeholder="Search schedule" style="width: 165px; float: right; margin-top: 18px;">
                        </div>
                    </div>
                </div>
                <div class="row m-portlet__body">
                    <div class="col-md-3">
                        <div class="form-group">
                            <div class id="m_datepicker_1" style="clear: both;width: 100%;display: flex;"></div>
                        </div>
                    </div>
                    <div class="col-md-9">
                        <div id="scheduleList" class="schedule-div">
                            <!-- Dynamic-data -->
                        </div>
                        <button class="btn btn-success mt-2" id="load-more-btn">Load More</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Map model -->
<div class="modal fade" id="add_remark_model" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    Schedule Remark : (ReferenceID : #<span class="referenceID"></span>)
                </h5>
            </div>
            <div class="modal-body">
                <div class="map-scheduleview">
                    <div class="remarkAddDiv">
                        <div class="row">
                            <div class="col-md-12">
                                <form action="<?= site_url(); ?>admin/web/formviaform/schedule/remarkstore" method="post">
                                    <input type="hidden" name="fvf_schedule_id" value="" class="fvf_schedule_id_cls">
                                    <input type="hidden" name="csrf_token" value="<?= $this->security->get_csrf_hash(); ?>" />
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
<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view("layout/DatatableJsCss"); ?>
<script type="text/javascript">
    $("#sample_1").DataTable();
    $('#m_datepicker_1').datepicker({
        todayHighlight: true,
        templates: {
            leftArrow: '<i class="la la-angle-left"></i>',
            rightArrow: '<i class="la la-angle-right"></i>'
        }
    }).datepicker('setDate', new Date());

    let current_date = `<?= $current_date; ?>`;
    let date = current_date;

    let offset = 0;
    const contentContainer = document.getElementById("scheduleList");
    const loadMoreButton = document.getElementById("load-more-btn");
    //const textSearchInput = document.getElementById("schedule_search");
    getSchedules(current_date, 1);

    loadMoreButton.addEventListener("click", function() {
        getSchedules(date);
    });
    $('#m_datepicker_1').on('changeDate', function(e) {
        date = e.format('yyyy-mm-dd');
        offset = 0;
        searchValue = $('#schedule_search').val();
        getSchedules(date, 2, searchValue);
    });

    function getSchedules(date, flag = false, filter = '') {
        $.ajax({
            type: 'GET',
            url: site_url + "admin/web/formviaform/schedule/filter",
            data: {
                date: date,
                searchValue: filter,
                offset: offset
            },
            success: function(data) {

                var jsondata = jQuery.parseJSON(data);
                let schedule_html = ``;

                if ((flag == 1 || flag == 2) && !jsondata.length) { //Pageload
                    contentContainer.innerHTML = 'No record found';
                    loadMoreButton.style.display = "none";
                    return false;
                }
                if (flag == 2 && jsondata.length) { //Date change
                    contentContainer.innerHTML = '';
                    contentContainer.scrollTop = 0;
                }

                loadMoreButton.style.display = 'block';
                if (!jsondata.length) {
                    loadMoreButton.style.display = "none";
                    return false;
                }

                offset += jsondata.length; //Change offset value

                $.each(jsondata, function(i, value) {
                    let plant_html = '';
                    let area_html = '';
                    let resource_html = '';
                    let subresource_html = '';
                    let remark_html = '';
                    let audit_done_html = '';
                    let audit_url = '';
                    let audit_btn = '';
                    let audit_remark_btn = '';
                    let schedule_json_data = '';

                    //let status_class = value.schedule_audit_status == 'Pending' ? 'schedule-pending' : (value.schedule_audit_status == 'Completed' ? 'schedule-completed' : 'schedule-skip');

                    let status_class = "schedule-skip";
                    if (value.schedule_audit_status == 'Pending') {
                        status_class = 'schedule-pending';
                    } else if (value.schedule_audit_status == 'Completed') {
                        status_class = 'schedule-completed';
                    } else if (value.schedule_audit_status == 'Skip') {
                        status_class = 'schedule-skip';
                    } else if (value.schedule_audit_status == 'Draft') {
                        status_class = 'schedule-draft';
                    }


                    let is_auditbtn = false;
                    if (value.schedule_audit_status == "Pending" && date == current_date) {
                        is_auditbtn = true;
                        if (value.is_section_wise_audit == 1 && value.is_section_show == 1) {
                            audit_url = "<?= site_url(); ?>admin/web/formviaform/main/section/" + value.fvf_main_form_id + "?fvf_schedule_id=" + value.fvf_schedule_id;
                        } else if (value.is_section_wise_audit == 1 && value.is_section_show == 0) {
                            audit_url = "<?= site_url(); ?>admin/web/formviaform/main/formfields/" + value.fvf_main_form_id + "?fvf_schedule_id=" + value.fvf_schedule_id + "&fvf_section_id=" + value.fvf_section_id;
                        } else {
                            audit_url = "<?= site_url(); ?>admin/web/formviaform/main/formfields/" + value.fvf_main_form_id + "?fvf_schedule_id=" + value.fvf_schedule_id;
                        }
                    } else if (value.schedule_audit_status == 'Completed' && value.is_daily_frequency == 1) {
                        status_class = 'schedule-pending-daily';
                        is_auditbtn = true;
                        if (value.is_section_wise_audit == 1 && value.is_section_show == 1) {
                            audit_url = "<?= site_url(); ?>admin/web/formviaform/main/section/" + value.fvf_main_form_id + "?fvf_schedule_id=" + value.fvf_schedule_id;
                        } else if (value.is_section_wise_audit == 1 && value.is_section_show == 0) {
                            audit_url = "<?= site_url(); ?>admin/web/formviaform/main/formfields/" + value.fvf_main_form_id + "?fvf_schedule_id=" + value.fvf_schedule_id + "&fvf_section_id=" + value.fvf_section_id;
                        } else {
                            audit_url = "<?= site_url(); ?>admin/web/formviaform/main/formfields/" + value.fvf_main_form_id + "?fvf_schedule_id=" + value.fvf_schedule_id;
                        }
                    }

                    if (audit_url) {
                        audit_url += "&backbtn='<?= base64_encode(current_url() . '?' . $_SERVER['QUERY_STRING']) ?>'";
                    }

                    if (is_auditbtn) {
                        audit_btn = `<a href="${audit_url}" class="btn btn-primary col-md-5" style="width:100%">Start Audit</a>`;
                    }
                    if (status_class != 'schedule-completed' && value.schedule_audit_status !='Draft') {
                        audit_remark_btn = `<button class="btn btn-danger col-md-5" onclick="loadRemarkModel(${value.fvf_schedule_id})" style="width:100%">Add Remark</button>`;
                    }

                    let colspace = '';
                    if (audit_btn && audit_remark_btn) {
                        colspace = `<div class="col-md-1"></div>`;
                    }

                    if (value.plant_name) {
                        plant_html = `<div class="col-md-6 mb-2"><strong><span>${value.plant_label}</span></strong> : <span>${value.plant_name}</span></div>
                        `;
                    }
                    if (value.area_name) {
                        area_html = `<div class="col-md-6 mb-2"><strong><span>${value.area_label}</span></strong> : <span>${value.area_name}</span></div>
                        `;
                    }
                    if (value.resource_name) {
                        resource_html = `<div class="col-md-6 mb-2"><strong><span>${value.resource_label}</span></strong> : <span>${value.resource_name}</span></div>
                        `;
                    }
                    if (value.subresource_name) {
                        subresource_html = `<div class="col-md-6 mb-2"><strong><span>${value.subresource_label}</span></strong> : <span>${value.subresource_name}</span></div>
                        `;
                    }
                    if (value.schedule_user_remark) {
                        remark_html = `<div class="col-md-6 mb-2"><strong><span>Remark</span></strong> : <span>${value.schedule_user_remark}</span></div>
                        `;
                    }
                    if (value.schedule_json_data) {
                        let parsedScheduleJson = JSON.parse(value.schedule_json_data);
                        $.each(parsedScheduleJson, function(jsonKey, jsonVal) {
                            schedule_json_data += `<div class="col-md-6 mb-2"><strong><span>${jsonKey}</span></strong> : <span>${jsonVal}</span></div>
                        `;
                        });
                    }
                    if (value.audit_done_today > 0) {
                        audit_done_html = `<div class="col-md-6 mb-2"><strong><span>Audit done today</span></strong> : <span>${value.audit_done_today} / ${value.audit_total_today}</span></div>
                        `;
                    }

                    //@kiran@19082025 - Improvement: On the Schedule Calendar screen, add a 'View Detail' button for submitted schedules.
                    function base64Encode(str) {
                        return btoa(unescape(encodeURIComponent(str)));
                    }
                    let is_viewdetail_btn = '';
                    if(value.fvf_main_audit_id && value.fvf_main_audit_id > 0){
                        let auditdetail_url = "";
                        let current_url = new URL(window.location.href);
                        if(value.schedule_audit_status == "Draft"){
                            auditdetail_url = `${site_url}admin/web/formviaform/main/draft/section/list/${value.fvf_main_form_id}/${value.fvf_main_audit_id}?fvf_schedule_id=${value.fvf_schedule_id}&fvf_main_audit_id=${value.fvf_main_audit_id}&backUrl=${current_url}`;
                        } else {
                            current_url = base64Encode(current_url);
                            auditdetail_url = `${site_url}admin/web/formviaform/main/auditedform/list/detail/${value.fvf_main_audit_id}?backbtn=${current_url}`;
                        }
                        is_viewdetail_btn = `<a href="${auditdetail_url}" class="btn btn-primary col-md-5" style="width:100%;margin-top:5px;">View Detail</a>`;
                    }
                    //end@kiran@19082025

                    //@kiran@03092025#reschedulebutton - 394460 - Feature - Dynamic Button for Schedule (Re-Schedule) - Pass data of reschedule button
                    let rescheduleBtnhtml = '';
                    if(value.reschedule_data){
                        let current_url = new URL(window.location.href);
                        // Check if current_url has search parameters
                        let urlObj = new URL(value.reschedule_data.reschedule_button_url, window.location.origin);
                        let backBtnParam = urlObj.search ? `&backBtn=${base64Encode(current_url)}` : `?backBtn=${base64Encode(current_url)}`;
                        let target="";
                        if(value.reschedule_data.disp_new_tab == 1){
                            target = 'target="_blank"';
                        }
                        let reschedule_form_url = `${value.reschedule_data.reschedule_button_url}${backBtnParam}&botref_schedule_id=${value.fvf_schedule_id}`;
                        let reschedulestatus_bg = '#2C88D9'; //Default Blue(Pending)
                        if(value.reschedule_data.reschedule_btn_status == 2){
                            reschedulestatus_bg = '#59B054'; //Green(Completed)
                            reschedule_form_url = `${site_url}admin/web/formviaform/main/auditedform/list/detail/${value.reschedule_data.reschedule_audit_id}?backbtn=${base64Encode(current_url)}`;
                        }
                        if(value.reschedule_data.reschedule_btn_status > 0){
                            rescheduleBtnhtml = `<a href="${reschedule_form_url}" ${target} class="btn btn-primary col-md-5" style="width:100%;margin-top:5px;background:${reschedulestatus_bg}">${value.reschedule_data.reschedule_button_name}</a>`;
                        }
                    }
                    //end@kiran@03092025

                    //@mitesh@24032026#ShowPQCSLinkedDetailsInSchedule - Added checksheet name with linked details
                    let schedule_row = `
                    <div class="row schedule-row scheduleData ${status_class}">
                        <div class="col-md-6 mb-2">
                            <strong>Checksheet Name : </strong><span>${value.form_name}
                            ${(value.pqcs_linked_with && value.workflow_approve_status == 13) ? `<br><span class="badge badge-pill badge-warning">Linked With #${value.pqcs_linked_with} - ${value.linked_form_name}</span>` : ''}
                            </span>
                        </div>
                        <div class="col-md-6 mb-2">
                            <strong>ReferenceID : </strong><span>#${value.fvf_schedule_id}</span>
                        </div>
                        ${plant_html}
                        ${area_html}
                        ${resource_html}
                        ${subresource_html}
                        ${remark_html}
                        ${schedule_json_data}
                        ${audit_done_html}
                        <div class="col-md-12" style="display: flex;flex-wrap: wrap;">
                            ${audit_btn}
                            ${colspace}
                            ${audit_remark_btn}
                            ${is_viewdetail_btn}
                            ${rescheduleBtnhtml}
                        </div>
                    </div>`;
                    schedule_html += schedule_row;
                });

                contentContainer.innerHTML += schedule_html;
            }
        });
    }

    function loadRemarkModel(schedule_id) {
        $(".fvf_schedule_id_cls").val(schedule_id);
        $(".referenceID").html(schedule_id);
        $("#add_remark_model").modal('toggle');
    }

    // Debounce search input
    let timer;
    // Search input handler
    $('#schedule_search').on('keyup', function() {
        clearTimeout(timer);    // Clear the previous timer

        const datepicker = $('#m_datepicker_1').datepicker('getDate');
        const timezoneOffset = datepicker.getTimezoneOffset() * 60000; // Convert minutes to milliseconds
        const localDate = new Date(datepicker.getTime() - timezoneOffset);
        
        // Format manually
        const year = localDate.getUTCFullYear();
        const month = String(localDate.getUTCMonth() + 1).padStart(2, '0');
        const day = String(localDate.getUTCDate()).padStart(2, '0');
        const selectedDate = `${year}-${month}-${day}`;
        
        timer = setTimeout(() => {
            let query = $(this).val().trim();
            if (!query) {
                // If the search input is empty, reset the schedule list
                date = selectedDate;
                offset = 0;
                getSchedules(date, 2, '');
                return;
            }

            // If there is a search query, fetch the filtered schedules
            date = selectedDate;
            offset = 0;
            getSchedules(date, 2, query);


        }, 300); // wait 300ms
    });
</script>