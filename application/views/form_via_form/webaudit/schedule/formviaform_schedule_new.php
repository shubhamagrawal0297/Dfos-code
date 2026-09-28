<?php
$this->load->view("layout/header");
?>
<style type="text/css">
    .schedule-page .m-portlet__head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        height: auto;
        border-bottom: 1px solid #eef1f7;
        padding: 1rem 1.5rem;
    }

    .schedule-page .m-portlet__head-title {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .schedule-page .m-portlet__head-text {
        margin: 0;
        font-weight: 600;
        color: #2b2f3a;
    }

    .schedule-list-search-row {
        display: flex;
        flex-direction: row;
        align-items: center;
        justify-content: flex-end;
        margin: 0 0 12px;
        position: relative;
        top: auto;
        left: auto;
        right: auto;
        z-index: 2;
        width: 100%;
    }

    .schedule-page .schedule-flash-wrap .sf-flash-banner {
        margin-top: 0;
        margin-bottom: 16px;
    }

    .schedule-list-toolbar {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        flex-shrink: 0;
        flex-wrap: wrap;
        justify-content: flex-end;
        width: 100%;
    }

    .schedule-status-filter-wrap {
        display: inline-flex;
        flex-shrink: 0;
        align-items: center;
        background: #eef2f8;
        border: 1px solid #dce3ef;
        border-radius: 8px;
        padding: 3px;
        gap: 2px;
    }

    .schedule-filter-btn {
        border: none !important;
        outline: none;
        background: transparent;
        color: #5a6478;
        font-size: 13px;
        font-weight: 600;
        padding: 7px 20px;
        border-radius: 6px;
        line-height: 1.25;
        box-shadow: none !important;
        cursor: pointer;
        transition: background 0.15s ease, color 0.15s ease;
    }

    .schedule-filter-btn:hover,
    .schedule-filter-btn:focus {
        color: #2f58c9;
        background: rgba(255, 255, 255, 0.75);
    }

    .schedule-status-filter-wrap .schedule-filter-btn.filter-btn-selected {
        background: #5979e8 !important;
        color: #fff !important;
        box-shadow: 0 2px 6px rgba(89, 121, 232, 0.35);
    }

    .schedule-search-wrap {
        margin-top: 0;
        margin-bottom: 0;
        flex-shrink: 0;
    }

    .schedule-list-col {
        position: relative;
        display: flex;
        flex-direction: column;
        min-width: 0;
    }

    .schedule-search-input-wrap {
        position: relative;
    }

    .schedule-search-icon {
        position: absolute;
        left: 10px;
        top: 50%;
        transform: translateY(-50%);
        color: #8d98ad;
        font-size: 14px;
        pointer-events: none;
        z-index: 1;
    }

    #schedule_search {
        width: 300px;
        min-width: 300px;
        max-width: 300px;
        padding-left: 32px;
        border-radius: 8px;
        border: 1px solid #dce3ef;
        box-shadow: none;
    }

    #schedule_search:focus {
        border-color: #4a7df2;
        box-shadow: 0 0 0 2px rgba(74, 125, 242, 0.12);
    }

    .schedule-calendar-panel {
        background: #fafbfe;
        border: 1px solid #ebeff7;
        border-radius: 12px;
        padding: 13px;
        overflow: hidden;
        position: relative;
        z-index: 1;
    }

    .schedule-div {
        border: 1px solid #ebeff7;
        background: #f9fbff;
        padding: 14px;
        border-radius: 12px;
        max-height: 520px;
        overflow-y: scroll;
    }

    .schedule-div::-webkit-scrollbar {
        width: 7px;
    }

    .schedule-div::-webkit-scrollbar-thumb {
        background: #b0bbd0;
        border-radius: 5px;
    }

    .schedule-row {
        position: relative;
        padding: 14px 16px;
        padding-right: 108px;
        border-radius: 12px;
        margin: 0 0 14px 0;
        border: 1px solid #e5e9f4;
        box-shadow: 0 3px 12px rgba(26, 35, 58, 0.08);
        color: #23262f;
        font-size: 15px;
        background: #fff;
        overflow: hidden;
    }

    .schedule-row:last-child {
        margin-bottom: 0;
    }

    .schedule-row .schedule-field {
        margin-bottom: 8px;
        min-width: 0;
    }

    .schedule-row .schedule-label {
        font-weight: 600;
        color: #2d3446;
    }

    .schedule-row .schedule-value {
        color: #3a445d;
        word-break: break-word;
    }

    .schedule-header {
        margin-bottom: 8px;
        padding-bottom: 6px;
        border-bottom: 1px dashed rgba(0, 0, 0, 0.12);
    }

    .schedule-status-badge {
        position: absolute;
        top: 10px;
        right: 12px;
        border-radius: 30px;
        padding: 3px 10px;
        font-size: 11px;
        font-weight: 600;
        letter-spacing: .2px;
        text-transform: uppercase;
        color: #fff;
        z-index: 1;
        max-width: calc(100% - 24px);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        pointer-events: none;
    }

    .schedule-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 6px;
    }

    .schedule-action-btn {
        min-width: 160px;
        border-radius: 8px;
        font-weight: 600;
        border: none;
        box-shadow: none;
    }

    .btn-start-audit {
        background: #2f58c9;
        color: #fff !important;
    }

    .btn-start-audit:hover,
    .btn-start-audit:focus {
        background: #2649ab;
    }

    .btn-add-remark {
        background: #ee4d71;
        color: #fff;
    }

    .btn-add-remark:hover,
    .btn-add-remark:focus {
        background: #da3f62;
        color: #fff;
    }

    #schedule_user_remark_id.is-invalid {
        border: 1px solid #f4516c;
    }

    .schedule-remark-error {
        display: none;
        color: #f4516c;
        font-size: 13px;
        margin-top: 6px;
    }

    .schedule-remark-error.is-visible {
        display: block;
    }

    .btn-view-detail {
        background: #16a2b8;
        color: #fff !important;
    }

    .btn-view-detail:hover,
    .btn-view-detail:focus {
        background: #0f8b9e;
    }

    .schedule-empty-state {
        text-align: center;
        color: #6f7890;
        background: #fff;
        border: 1px dashed #d6deee;
        border-radius: 10px;
        padding: 24px 12px;
        font-weight: 500;
    }

    .schedule-pending {
        border-left: 6px solid #f7c033;
    }
    .schedule-pending .schedule-status-badge {
        background: #d8a11a;
    }

    .schedule-completed {
        border-left: 6px solid #59b054;
    }
    .schedule-completed .schedule-status-badge {
        background: #3d8e39;
    }

    .schedule-pending-daily {
        border-left: 6px solid #9ca6b8;
    }
    .schedule-pending-daily .schedule-status-badge {
        background: #6f7d95;
    }

    .schedule-skip {
        border-left: 6px solid #ea4334;
    }
    .schedule-skip .schedule-status-badge {
        background: #c93427;
    }

    .schedule-draft {
        border-left: 6px solid #64c9fa;
    }
    .schedule-draft .schedule-status-badge {
        background: #3797c5;
    }

    .datepicker-inline {
        z-index: 1 !important;
    }

    #m_datepicker_1 .datepicker-inline {
        width: 285px;
        min-width: 285px;
        max-width: 100%;
        border: 0;
        background: transparent;
        padding: 0;
    }

    #m_datepicker_1 .datepicker {
        width: 100%;
        border: 0;
        background: transparent;
    }

    #m_datepicker_1 .datepicker table {
        width: 100%;
        margin: 0;
    }

    #m_datepicker_1 .datepicker table tr td,
    #m_datepicker_1 .datepicker table tr th {
        width: 34px;
        height: 34px;
        border-radius: 8px;
        font-size: 14px;
        transition: all .15s ease;
    }

    #m_datepicker_1 .datepicker-switch {
        font-size: 22px;
        font-weight: 700;
        color: #2f3a50;
        letter-spacing: .2px;
    }

    #m_datepicker_1 .prev,
    #m_datepicker_1 .next {
        color: #6d7890;
        font-size: 18px;
        font-weight: 700;
    }

    #m_datepicker_1 .prev:hover,
    #m_datepicker_1 .next:hover {
        background: #edf2ff;
        color: #2f58c9;
    }

    #m_datepicker_1 th.dow {
        color: #7b869e;
        font-weight: 600;
        font-size: 13px;
        text-transform: uppercase;
        letter-spacing: .4px;
    }

    #m_datepicker_1 td.day {
        color: #3f4a63;
        font-weight: 500;
    }

    #m_datepicker_1 td.day.old,
    #m_datepicker_1 td.day.new {
        color: #b0b8ca;
    }

    #m_datepicker_1 td.day:hover {
        background: #ecf1ff;
        color: #244ab5;
    }

    #m_datepicker_1 td.today {
        background: #e8f7ef !important;
        color: #1f7a47 !important;
        font-weight: 700;
    }

    #m_datepicker_1 td.active,
    #m_datepicker_1 td.active:hover {
        background: #5979e8 !important;
        color: #fff !important;
        box-shadow: 0 3px 8px rgba(59, 95, 206, 0.35);
    }

    #load-more-btn {
        border-radius: 8px;
        padding: 8px 18px;
        font-weight: 600;
    }

    @media (max-width: 991px) {
        /* Use more horizontal space on mobile/tablet; desktop layout unchanged */
        .m-body .m-content.schedule-page {
            padding: 10px 8px;
        }

        .schedule-page .m-portlet {
            margin-bottom: 0;
        }

        .schedule-page .m-portlet__head {
            padding: 0.75rem 0.85rem;
        }

        .schedule-page .m-portlet__body.row,
        .schedule-page .row.m-portlet__body {
            padding: 0.75rem 0.5rem !important;
            margin-left: 0;
            margin-right: 0;
        }

        .schedule-page .m-portlet__body > [class*="col-"] {
            padding-left: 6px;
            padding-right: 6px;
        }

        .schedule-page .m-portlet__head-caption {
            width: 100%;
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .schedule-page .m-portlet__head {
            align-items: flex-start;
        }

        .schedule-list-search-row {
            position: relative;
            top: auto;
            margin: 0 0 12px;
            width: 100%;
            justify-content: stretch;
        }

        .schedule-list-toolbar {
            flex-wrap: wrap;
            justify-content: stretch;
            align-items: stretch;
            width: 100%;
            gap: 8px;
        }

        .schedule-status-filter-wrap {
            width: 100%;
            display: flex;
        }

        .schedule-status-filter-wrap .schedule-filter-btn {
            flex: 1 1 0;
            text-align: center;
            padding: 7px 12px;
        }

        .schedule-search-wrap {
            width: 100%;
        }

        #schedule_search {
            width: 100% !important;
            min-width: 0;
            max-width: 100%;
        }

        .schedule-calendar-panel {
            margin-bottom: 12px;
            padding: 8px;
        }

        .schedule-div {
            padding: 10px;
        }

        .schedule-row {
            padding: 12px 12px;
            padding-right: 12px;
            padding-top: 40px;
            margin-bottom: 12px;
        }

        .schedule-actions {
            flex-direction: column;
        }

        .schedule-action-btn {
            width: 100%;
            min-width: 0;
        }

        #m_datepicker_1 .datepicker-inline {
            width: 100%;
            min-width: 0;
        }

        #m_datepicker_1 .datepicker table tr td,
        #m_datepicker_1 .datepicker table tr th {
            width: auto;
            height: 32px;
            font-size: 13px;
        }

        #m_datepicker_1 .datepicker-switch {
            font-size: 18px;
        }
    }

    @media (max-width: 575px) {
        .m-body .m-content.schedule-page {
            padding: 8px 4px;
        }

        .schedule-page .m-portlet__body.row,
        .schedule-page .row.m-portlet__body {
            padding: 0.6rem 0.25rem !important;
        }

        .schedule-page .m-portlet__body > [class*="col-"] {
            padding-left: 4px;
            padding-right: 4px;
        }
    }
</style>
<?php
set_audit_previous_url_cookie(current_url() . '?' . $_SERVER['QUERY_STRING']);
?>
<div class="m-content schedule-page">
    <div class="row">
        <div class="col-md-12">
            <div class="m-portlet m-portlet--mobile">
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title">
                            <h3 class="m-portlet__head-text">Schedules</h3>
                        </div>
                    </div>
                    <div class="schedule-list-search-row">
                        <div class="schedule-list-toolbar">
                            <div class="schedule-status-filter-wrap">
                                <button type="button" data-value="1" class="schedule-filter-btn filter-btn-selected">Pending</button>
                                <button type="button" data-value="2" class="schedule-filter-btn">Completed</button>
                            </div>
                            <div class="form-group schedule-search-wrap schedule-search-input-wrap">
                                <i class="la la-search schedule-search-icon"></i>
                                <input type="text" class="form-control" id="schedule_search" placeholder="Search by checksheet, plant, area, resource...">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row m-portlet__body">
                    <div class="col-md-12 schedule-flash-wrap">
                        <?php $this->load->view("layout/flash_messages"); ?>
                    </div>
                    <div class="col-lg-4 col-md-4">
                        <div class="form-group schedule-calendar-panel">
                            <div class id="m_datepicker_1" style="clear: both;width: 100%;display: flex;"></div>
                        </div>
                    </div>
                    <div class="col-lg-8 col-md-8 schedule-list-col">
                        <div id="scheduleList" class="schedule-div">
                            <!-- Dynamic-data -->
                        </div>
                        <button class="btn btn-success mt-2" id="load-more-btn" style="display:none;">Load More</button>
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
                                <form id="schedule_remark_form" action="<?= site_url(); ?>admin/web/formviaform/schedule/remarkstore" method="post" onsubmit="return requireScheduleRemark(this)">
                                    <input type="hidden" name="fvf_schedule_id" value="" class="fvf_schedule_id_cls">
                                    <input type="hidden" name="created_on" id="schedule_created_on_id" value="">
                                    <input type="hidden" name="csrf_token" value="<?= $this->security->get_csrf_hash(); ?>" />
                                    <div class="form-group">
                                        <label>Remark</label>
                                        <textarea class="form-control" name="schedule_user_remark" id="schedule_user_remark_id" placeholder="Remark"></textarea>
                                        <div class="schedule-remark-error">Remark is mandatory.</div>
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
    let scheduleFilterStatus = 1;
    const schedulePageLimit = 50;
    const contentContainer = document.getElementById("scheduleList");
    const loadMoreButton = document.getElementById("load-more-btn");
    //const textSearchInput = document.getElementById("schedule_search");
    getSchedules(current_date, 1);

    $(".schedule-filter-btn").on("click", function() {
        scheduleFilterStatus = $(this).data("value");
        makeScheduleFilterBtnActive();
        offset = 0;
        getSchedules(date, 2, $('#schedule_search').val().trim());
    });

    function makeScheduleFilterBtnActive() {
        $(".schedule-filter-btn").removeClass("filter-btn-selected");
        $(`.schedule-filter-btn[data-value='${scheduleFilterStatus}']`).addClass("filter-btn-selected");
    }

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
        if (flag == 1 || flag == 2) {
            loadMoreButton.style.display = "none";
        }
        $.ajax({
            type: 'GET',
            url: site_url + "admin/web/formviaform/schedule/filter",
            data: {
                date: date,
                searchValue: filter,
                offset: offset,
                filter_status: scheduleFilterStatus
            },
            success: function(data) {

                var jsondata = jQuery.parseJSON(data);
                let schedule_html = ``;

                if ((flag == 1 || flag == 2) && !jsondata.length) { //Pageload
                    const emptyLabel = scheduleFilterStatus == 2 ? 'completed' : 'pending';
                    contentContainer.innerHTML = '<div class="schedule-empty-state">No ' + emptyLabel + ' schedules found for this date.</div>';
                    loadMoreButton.style.display = "none";
                    return false;
                }
                if (flag == 2 && jsondata.length) { //Date change
                    contentContainer.innerHTML = '';
                    contentContainer.scrollTop = 0;
                }

                if (!jsondata.length) {
                    loadMoreButton.style.display = "none";
                    return false;
                }

                loadMoreButton.style.display = jsondata.length < schedulePageLimit ? "none" : "block";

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
                    let status_label = value.schedule_audit_status ? value.schedule_audit_status : 'Pending';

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


                    //@kiran@26082026 - Use show_start_audit_btn from schedule list API; audit URL is still built on frontend
                    let is_auditbtn = value.show_start_audit_btn == 1;
                    if (is_auditbtn) {
                        if (value.schedule_audit_status == 'Completed' && value.is_daily_frequency == 1) {
                            status_class = 'schedule-pending-daily';
                        }
                        if (value.is_section_wise_audit == 1 && value.is_section_show == 1) {
                            audit_url = "<?= site_url(); ?>admin/web/formviaform/main/section/" + value.fvf_main_form_id + "?fvf_schedule_id=" + value.fvf_schedule_id;
                        } else if (value.is_section_wise_audit == 1 && value.is_section_show == 0) {
                            audit_url = "<?= site_url(); ?>admin/web/formviaform/main/formfields/" + value.fvf_main_form_id + "?fvf_schedule_id=" + value.fvf_schedule_id + "&fvf_section_id=" + value.fvf_section_id;
                        } else {
                            audit_url = "<?= site_url(); ?>admin/web/formviaform/main/formfields/" + value.fvf_main_form_id + "?fvf_schedule_id=" + value.fvf_schedule_id;
                        }
                        if (value.fvf_schedule_interval_id) {
                            audit_url += "&fvf_schedule_interval_id=" + value.fvf_schedule_interval_id;
                        }
                    }
                    //end@kiran@26082026

                    if (audit_url) {
                        audit_url += "&backbtn=<?= base64_encode(current_url() . '?' . $_SERVER['QUERY_STRING']) ?>";
                    }

                    if (is_auditbtn) {
                        audit_btn = `<a href="${audit_url}" class="btn schedule-action-btn btn-start-audit">Start Audit</a>`;
                    }
                    if (status_class != 'schedule-completed' && value.schedule_audit_status !='Draft') {
                        audit_remark_btn = `<button class="btn schedule-action-btn btn-add-remark" onclick="loadRemarkModel(${value.fvf_schedule_id})">Add Remark</button>`;
                    }

                    if (value.plant_name) {
                        plant_html = `<div class="col-md-6 schedule-field"><span class="schedule-label">${value.plant_label}</span> : <span class="schedule-value">${value.plant_name}</span></div>
                        `;
                    }
                    if (value.area_name) {
                        area_html = `<div class="col-md-6 schedule-field"><span class="schedule-label">${value.area_label}</span> : <span class="schedule-value">${value.area_name}</span></div>
                        `;
                    }
                    if (value.resource_name) {
                        resource_html = `<div class="col-md-6 schedule-field"><span class="schedule-label">${value.resource_label}</span> : <span class="schedule-value">${value.resource_name}</span></div>
                        `;
                    }
                    if (value.subresource_name) {
                        subresource_html = `<div class="col-md-6 schedule-field"><span class="schedule-label">${value.subresource_label}</span> : <span class="schedule-value">${value.subresource_name}</span></div>
                        `;
                    }
                    if (value.schedule_user_remark) {
                        remark_html = `<div class="col-md-6 schedule-field"><span class="schedule-label">Remark</span> : <span class="schedule-value">${value.schedule_user_remark}</span></div>
                        `;
                    }
                    if (value.schedule_json_data) {
                        let parsedScheduleJson = JSON.parse(value.schedule_json_data);
                        $.each(parsedScheduleJson, function(jsonKey, jsonVal) {
                            schedule_json_data += `<div class="col-md-6 schedule-field"><span class="schedule-label">${jsonKey}</span> : <span class="schedule-value">${jsonVal}</span></div>
                        `;
                        });
                    }
                    if (value.audit_done_today > 0) {
                        audit_done_html = `<div class="col-md-6 schedule-field"><span class="schedule-label">Audit done today</span> : <span class="schedule-value">${value.audit_done_today} / ${value.audit_total_today}</span></div>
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
                        is_viewdetail_btn = `<a href="${auditdetail_url}" class="btn schedule-action-btn btn-view-detail">View Detail</a>`;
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
                            rescheduleBtnhtml = `<a href="${reschedule_form_url}" ${target} class="btn schedule-action-btn" style="background:${reschedulestatus_bg};color:#fff !important;">${value.reschedule_data.reschedule_button_name}</a>`;
                        }
                    }
                    //end@kiran@03092025

                    //@mitesh@24032026#ShowPQCSLinkedDetailsInSchedule - Added checksheet name with linked details
                    let schedule_row = `
                    <div class="row schedule-row scheduleData ${status_class}">
                        <span class="schedule-status-badge">${status_label}</span>
                        <div class="col-md-6 schedule-field schedule-header">
                            <span class="schedule-label">Checksheet Name</span> : <span class="schedule-value">${value.form_name}
                            ${(value.pqcs_linked_with && value.workflow_approve_status == 13) ? `<br><span class="badge badge-pill badge-warning">Linked With #${value.pqcs_linked_with} - ${value.linked_form_name}</span>` : ''}
                            </span>
                        </div>
                        <div class="col-md-6 schedule-field schedule-header">
                            <span class="schedule-label">ReferenceID</span> : <span class="schedule-value">#${value.fvf_schedule_id}</span>
                        </div>
                        ${plant_html}
                        ${area_html}
                        ${resource_html}
                        ${subresource_html}
                        ${remark_html}
                        ${schedule_json_data}
                        ${audit_done_html}
                        <div class="col-md-12 schedule-actions">
                            ${audit_btn}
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

    function getSelectedScheduleDate() {
        const datepicker = $('#m_datepicker_1').datepicker('getDate');
        if (!datepicker) {
            return date;
        }

        const timezoneOffset = datepicker.getTimezoneOffset() * 60000;
        const localDate = new Date(datepicker.getTime() - timezoneOffset);
        const year = localDate.getUTCFullYear();
        const month = String(localDate.getUTCMonth() + 1).padStart(2, '0');
        const day = String(localDate.getUTCDate()).padStart(2, '0');

        return `${year}-${month}-${day}`;
    }

    function clearScheduleRemarkError() {
        $("#schedule_user_remark_id").removeClass("is-invalid");
        $(".schedule-remark-error").removeClass("is-visible");
    }

    function requireScheduleRemark(form) {
        var remarkEl = form.schedule_user_remark;
        if (!remarkEl) {
            return true;
        }
        if (remarkEl.value.trim() === "") {
            remarkEl.classList.add("is-invalid");
            var errorEl = form.querySelector(".schedule-remark-error");
            if (errorEl) {
                errorEl.classList.add("is-visible");
            }
            remarkEl.focus();
            return false;
        }
        clearScheduleRemarkError();
        return true;
    }

    function loadRemarkModel(schedule_id) {
        $(".fvf_schedule_id_cls").val(schedule_id);
        $(".referenceID").html(schedule_id);
        $("#schedule_created_on_id").val(getSelectedScheduleDate());
        $("#schedule_user_remark_id").val("");
        clearScheduleRemarkError();
        $("#add_remark_model").modal('toggle');
    }

    $("#schedule_user_remark_id").on("input", function() {
        if (this.value.trim() !== "") {
            clearScheduleRemarkError();
        }
    });

    // Debounce search input
    let timer;
    // Search input handler
    $('#schedule_search').on('keyup', function() {
        clearTimeout(timer);    // Clear the previous timer

        const selectedDate = getSelectedScheduleDate();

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