<?php
$this->load->view("layout/header");
?>
<style type="text/css">
    #sample_1 th:nth-child(2) { min-width: 100px; }
    .buttons-excel{ margin-left: 10px; }
    th{text-transform: uppercase;}
    .control_icons{ cursor: pointer; }
    /* @maulik@24122024 ## word overlapping */
    .user-ids {
        word-break: break-all !important;
    }
    /* @maulik@28012025 ## frequency_filter */
    .frequency {
        /* width: 42% !important;
        position: relative;
        top: 35px !important;
        left: 13rem !important; */
        /* width: 25%;
        top: 36px;
        position: relative;
        left: 45%; */
    }

    .btn-skip-schedule:disabled {
        opacity: 0.6;
        cursor: not-allowed;
        pointer-events: none; /* Optional: prevents any interaction */
        transition: opacity 0.2s ease;
    }
    /* //@mitesh@17042025#MultipleSkipSchedule */
    .datepicker {
        z-index: 1060 !important;
    }
    div.dt-buttons {
        right: 0 !important;
    }
    .btn-success.disabled, .btn-success:disabled {
        background-color: #5570F1 !important;
        border-color: #5570F1 !important;
    }
    button.btn-success{
        background-color: #5570F1 !important;
        border-color: #5570F1 !important;
    }

    /* @shiv-shankar@19112026#schedule-list-all-new-ui */
    .schedule-list-page .schedule-frequency .select2-container--default .select2-selection--single .select2-selection__arrow::before
    {
        right: 0px !important;
    }
</style>
<div class="m-content schedule-list-page">
    <div class="row schedule-top-row">
        <div class="col-md-12 schedule-top-actions">
            <a href="<?= site_url(); ?>admin/formviaform/gui/flow" class="btn btn-white hidden schedule-top-btn">BACK</a>
            <!-- //@mitesh@29102025#ScheduleReorder -->
            <a href="<?=site_url();?>admin/formviaform/schedules/re-order" class="btn btn-white hidden schedule-top-btn"><img src="<?=site_url();?>assets/image_used/chart.svg" width="16px" alt="">Re-Order</a>
            <a href="<?=site_url();?>admin/formviaform/schedules/bulk-upload" class="btn btn-white hidden schedule-top-btn"><img src="<?=site_url();?>assets/image_used/Group 1180.svg" width="16px" alt="">Bulk Upload</a>
        </div>
    </div>
    <div class="m-portlet m-portlet--mobile mt-20 rounded-12">
		<!-- <div class="m-portlet__head bg-white">
			<div class="m-portlet__head-caption">
				<div class="m-portlet__head-title">
					<h3 class="m-portlet__head-text">
						<span>Form via form Schedules</span>
					</h3>
				</div>
			</div>
		</div> -->
		<div class="m-portlet__body">
			<?php $this->load->view("layout/flash_messages"); ?>
            <div class="schedule-frequency col-4 pl-0 hidden" style="display: flex; position: absolute; margin-left: calc(16vw); margin-top: -22px; z-index: 1;">
                <div class="form-group col-md-8 pl-0 mb-0 moduleSelect">
                    <!-- <label style="position: relative;top:70px !important; left:4rem;">Schedule Frequency : &nbsp;&nbsp;</label> -->
                    <select class="form-control m-select2 frequency" id="frequency" name="frequency" style="width: 100%;">
                        <option value="">All (Schedule Frequency)</option>
                        <option value="1">Daily</option>
                        <option value="2">Weekly</option>
                        <option value="3">Monthly</option>
                        <option value="4">Custom</option>
                    </select>
                </div>
            </div>
            <table id="sample_1" class="table-bordered display nowrap" style="width:100%">
                <thead>
                    <tr>
                        <th>Id</th>
                        <th>Action</th>
                        <th>Form Name</th>
                        <th>Form-ID</th>
                        <th>Users</th>
                        <th>User-IDs</th>
                        <th>Area</th>
                        <th>Area-ID</th>
                        <th>Resource</th>
                        <th>Resource-ID</th>
                        <th>Sub Resource</th>
                        <th>Subresource-ID</th>
                        <th>Frequency</th>
                        <th>Start date</th>
                        <th>End date</th>
                        <th>Frequency Days</th>
                        <th>Frequency Daily</th>
                        <th>Shift-ID</th>
                        <th>Allow Once</th>
                        <th>Allow Not-planned</th>
                        <!-- @Nilesh@07042026##overdue reminder added -->
                        <th>Overdue Reminder</th>
                        <th>Overdue Reminder Users</th>
                        <!-- @end@Nilesh -->
                        <th>Type</th>
                        <!-- //@mitesh@29102025#ScheduleReorder -->
                        <th>Schedule Order No</th>
                        <th>Active Days</th> <!--@kiran@10112025#scheduledayselection-->
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>

<!-- Models View -->
<div class="modal fade" id="schedule-editmodel" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    Schedule Edit
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">
                        &times;
                    </span>
                </button>
            </div>
            <div class="modal-body pt-0">
                <div class="edit-schedulediv"></div>
            </div>
        </div>
    </div>
</div>
<!-- end  -->
<div class="modal fade" id="schedule-skip" tabindex="-1"
    role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    Skip Schedule
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">
                        &times;
                    </span>
                </button>
            </div>
            <div class="modal-body pt-0">
                <form method="post" action="<?= site_url(); ?>admin/schedule/skip-schedule/multiple">
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" />
                    <input type="hidden" name="fvf_schedule_id" value="">
                    <div class="m-portlet__body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group m-form__group">
                                    <label>From-Date</label>
                                    <input type="text" readonly autocomplete="off" class="form-control" name="skip_fromdate" value="" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group m-form__group">
                                    <label>To-Date</label>
                                    <input type="text" readonly autocomplete="off" class="form-control" name="skip_todate" value="" required>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="m-portlet__foot m-portlet__foot--fit">
                        <div class="m-form__actions">
                            <div class="row">
                                <div class="col-12">
                                    <button type="Submit" class="btn btn-success">
                                        Submit
                                    </button>
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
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
<?php $this->load->view("layout/newDesignJsCss");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<style>
    button.btn-success{
        background-color: #5570F1 !important;
        border-color: #5570F1 !important;
    }
    #sample_1_wrapper .dataTables_scroll,
    #sample_1_wrapper .dataTables_scrollHead,
    #sample_1_wrapper .dataTables_scrollBody {
        width: 100% !important;
        max-width: 100%;
    }
    #sample_1_wrapper .dataTables_scrollBody {
        overflow-x: auto !important;
    }
    #sample_1_wrapper td.dataTables_empty {
        position: relative;
        padding: 0 !important;
        border-bottom: 1px solid #E1E2E9 !important;
        background: #fff !important;
        text-align: left !important;
    }
    #sample_1_wrapper .sf-empty-msg {
        position: sticky;
        left: 0;
        box-sizing: border-box;
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 72px;
        padding: 20px 16px;
        color: #475569;
        font-size: 15px;
        font-weight: 600;
        line-height: 1.4;
        text-align: center;
        white-space: normal;
    }
    .schedule-list-page .schedule-toolbar {
        display: flex;
        align-items: center;
        flex-wrap: nowrap;
        gap: 12px;
        width: 100%;
        margin: 0 0 12px;
    }
    .schedule-list-page .schedule-toolbar__filters,
    .schedule-list-page .schedule-toolbar__actions {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 0;
    }
    .schedule-list-page .schedule-toolbar__filters {
        flex: 1 1 auto;
    }
    .schedule-list-page .schedule-toolbar__actions {
        flex: 0 0 auto;
        margin-left: auto;
        justify-content: flex-end;
    }
    .schedule-list-page .schedule-toolbar .dataTables_filter,
    .schedule-list-page .schedule-toolbar .schedule-frequency,
    .schedule-list-page .schedule-toolbar div.dt-buttons,
    .schedule-list-page .schedule-toolbar .schedule-top-btn {
        float: none !important;
        position: static !important;
        right: auto !important;
        margin: 0 !important;
        visibility: visible !important;
    }
    .schedule-list-page .schedule-toolbar .dataTables_filter {
        flex: 0 1 220px;
        width: 220px;
        max-width: 240px;
    }
    .schedule-list-page .schedule-toolbar .dataTables_filter label {
        display: block;
        width: 100%;
        margin: 0;
        position: relative;
    }
    .schedule-list-page .schedule-toolbar .dataTables_filter input {
        width: 100% !important;
        min-width: 0 !important;
        height: 38px !important;
        margin: 0 !important;
        box-sizing: border-box;
    }
    .schedule-list-page .schedule-toolbar .schedule-frequency {
        display: flex !important;
        flex: 0 1 260px;
        width: 260px;
        max-width: 280px;
        padding: 0 !important;
    }
    .schedule-list-page .schedule-toolbar .schedule-frequency .moduleSelect,
    .schedule-list-page .schedule-toolbar .schedule-frequency .form-group {
        width: 100% !important;
        max-width: 100%;
        margin: 0 !important;
        padding: 0 !important;
    }
    .schedule-list-page .schedule-frequency .select2-container {
        width: 100% !important;
        max-width: 100% !important;
    }
    .schedule-list-page .schedule-frequency .select2-container--default .select2-selection--single {
        height: 38px !important;
        border: 1px solid #E1E2E9 !important;
        border-radius: 7px !important;
        background-color: #fff !important;
        display: flex;
        align-items: center;
    }
    .schedule-list-page .schedule-frequency .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 26px !important;
        padding: 0 28px 0 12px !important;
        color: #575962 !important;
        font-size: 14px !important;
    }
    .schedule-list-page .schedule-frequency .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 36px !important;
        right: 6px !important;
    }
    .schedule-list-page .schedule-frequency .select2-container--default.select2-container--focus .select2-selection--single,
    .schedule-list-page .schedule-frequency .select2-container--default.select2-container--open .select2-selection--single {
        border-color: #716aca !important;
    }
    .schedule-list-page .schedule-toolbar div.dt-buttons {
        display: flex !important;
        align-items: center;
        gap: 8px;
        width: auto !important;
    }
    .schedule-list-page .schedule-toolbar .btn,
    .schedule-list-page .schedule-toolbar .dt-button {
        height: 38px !important;
        margin: 0 !important;
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        white-space: nowrap;
        width: auto !important;
    }
    @media (max-width: 1199px) {
        .schedule-list-page .schedule-toolbar {
            flex-direction: column;
            align-items: stretch;
            gap: 10px;
        }
        .schedule-list-page .schedule-toolbar__filters {
            width: 100%;
        }
        .schedule-list-page .schedule-toolbar .dataTables_filter,
        .schedule-list-page .schedule-toolbar .schedule-frequency {
            flex: 1 1 0;
            width: auto;
            max-width: none;
        }
        .schedule-list-page .schedule-toolbar__actions {
            display: grid !important;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            width: 100%;
            margin-left: 0;
            gap: 8px;
        }
        .schedule-list-page .schedule-toolbar__actions div.dt-buttons {
            display: contents !important;
        }
        .schedule-list-page .schedule-toolbar__actions .btn,
        .schedule-list-page .schedule-toolbar__actions .dt-button {
            width: 100% !important;
        }
    }
    @media (max-width: 575px) {
        .schedule-list-page .schedule-toolbar__actions {
            grid-template-columns: 1fr;
        }
    }
    @media (max-width: 767px) {
        #sample_1_wrapper .sf-empty-msg {
            min-height: 64px;
            padding: 16px 12px;
            font-size: 14px;
        }
        #sample_1_wrapper .dataTables_length,
        #sample_1_wrapper .dataTables_info,
        #sample_1_wrapper .dataTables_paginate {
            float: none !important;
            width: 100%;
            text-align: left !important;
            margin-left: 0 !important;
        }
    }
</style>
<script type="text/javascript">
    var user_role = '<?=$user_role;?>';

    $(document).ready(function(){
        if ($.fn.select2 && !$('#frequency').data('select2')) {
            $('#frequency').select2({
                minimumResultsForSearch: -1,
                width: '100%'
            });
        }
        ajaxTableLoad();
        $(window).on('resize.scheduleEmpty', placeScheduleEmptyMessage);

        //start@mitesh@17042025#MultipleSkipSchedule
        $('.btn-skip-schedule').prop('disabled', true);

        const fromInput = $('input[name="skip_fromdate"]');
        const toInput = $('input[name="skip_todate"]');

        fromInput.datepicker({
            format: 'yyyy-mm-dd',
            autoclose: true
        }).on('changeDate', function (e) {
            const selectedDate = e.date;

            // Set minimum selectable date
            toInput.datepicker('setStartDate', selectedDate);

            // Set default view to same month/year as selected in from date
            toInput.datepicker('destroy').datepicker({
                format: 'yyyy-mm-dd',
                autoclose: true,
                startDate: selectedDate,
                defaultViewDate: {
                    year: selectedDate.getFullYear(),
                    month: selectedDate.getMonth(),
                    day: selectedDate.getDate()
                }
            });

            toInput.val(''); //clear to-date
        });

        // Initialize toInput with basic settings on page load
        toInput.datepicker({
            format: 'yyyy-mm-dd',
            autoclose: true
        });

        $('#schedule-skip').on('hidden.bs.modal', function () {
            const modal = $(this);
            const titleEl = modal.find('.modal-title');
            titleEl.html("Skip Schedule"); // Revert to original title
            modal.find("input[name=fvf_schedule_id]").val("");
        });
        //end@mitesh@17042025#MultipleSkipSchedule
    });

    // Listen for checkbox changes //@mitesh@17042025#MultipleSkipSchedule
    $(document).on('change', 'input[name="select_schedule"]', function () {
        let anyChecked = $('input[name="select_schedule"]:checked').length > 0;
        $('.btn-skip-schedule').prop('disabled', !anyChecked);
    });

    function placeScheduleEmptyMessage() {
        var scroll = document.querySelector('#sample_1_wrapper .dataTables_scrollBody');
        if (!scroll) {
            return;
        }
        var cell = scroll.querySelector('td.dataTables_empty');
        if (!cell) {
            return;
        }
        var savedText = cell.getAttribute('data-sf-empty');
        var text = savedText || (cell.textContent || '').trim() || 'No data available';
        if (!savedText) {
            cell.setAttribute('data-sf-empty', text);
        }
        var msg = cell.querySelector('.sf-empty-msg');
        if (!msg) {
            cell.textContent = '';
            msg = document.createElement('div');
            msg.className = 'sf-empty-msg';
            cell.appendChild(msg);
        }
        msg.textContent = text;
        var visibleWidth = scroll.clientWidth;
        if (visibleWidth > 0) {
            msg.style.width = visibleWidth + 'px';
            msg.style.maxWidth = visibleWidth + 'px';
        }
    }

    function releaseScheduleToolbar() {
        var $body = $('.schedule-list-page .m-portlet__body');
        var $home = $('.schedule-top-actions');
        var $freq = $('.schedule-frequency');
        if ($freq.length && $body.length) {
            $body.prepend($freq);
        }
        if ($home.length) {
            $home.append($('.schedule-toolbar .schedule-top-btn'));
        }
    }

    function buildScheduleToolbar() {
        var $wrapper = $('#sample_1_wrapper');
        if (!$wrapper.length || $wrapper.children('.schedule-toolbar').length) {
            return;
        }
        var $toolbar = $('<div class="schedule-toolbar"></div>');
        var $filters = $('<div class="schedule-toolbar__filters"></div>');
        var $actions = $('<div class="schedule-toolbar__actions"></div>');
        var $home = $('.schedule-top-actions');
        $filters.append($wrapper.children('.dataTables_filter'));
        $filters.append($('.schedule-frequency'));
        $actions.append($home.find('a[href*="gui/flow"]'));
        $actions.append($home.find('a[href*="re-order"]'));
        $actions.append($home.find('a[href*="bulk-upload"]'));
        $actions.append($wrapper.children('div.dt-buttons'));
        $toolbar.append($filters);
        $toolbar.append($actions);
        $wrapper.prepend($toolbar);
        $('.schedule-top-row').hide();
    }

    function ajaxTableLoad(is_filter=null){
        releaseScheduleToolbar();
        var frequency = $('#frequency').find("option:selected").val(); // @maulik@28012025 ## frequency_filter
        if ($.fn.DataTable.isDataTable('#sample_1')) {
            $('#sample_1').DataTable().destroy();
        }
        $('#sample_1').dataTable({
            order: [],
            dom: 'fBrtlip',
            scrollX: true,
            buttons: [
                {
                    extend: 'excelHtml5',
                    text: '<img src="<?=site_url();?>assets/image_used/Group 1181.svg" width="16px" style="margin-right: 8px;"> EXCEL',
                    titleAttr: 'Excel',
                    filename: 'Schedule_Report_<?= date("Ymd_His"); ?>',
                    exportOptions: {
                        //@mitesh@29102025#ScheduleReorder
                        columns: ':not(:nth-child(2))', // Export all columns except the last one (Action column)
                        format: {
                            body: function (data, row, column, node) {
                                // Handle checkbox column (first column)
                                if (column === 0) {
                                    // Extract only the schedule_id from the rendered HTML
                                    const match = data.match(/value='(\d+)'/); // regex to extract numeric ID
                                    return match ? match[1] : '';
                                }

                                // Default: return as is
                                return data;
                            }
                        }
                    }
                },
                {
                    text: 'Skip Schedule', //@mitesh@17042025#MultipleSkipSchedule
                    className: 'btn-skip-schedule btn btn-success',
                    action: function (e, dt, node, config) {
                        let selectedIds = [];

                        $('input[name="select_schedule"]:checked').each(function () {
                            selectedIds.push($(this).val());
                        });

                        if (selectedIds.length === 0) {
                            Swal.fire({
                                icon: 'warning',
                                title: 'No Schedule Selected',
                                text: 'Please select at least one schedule to skip.',
                                confirmButtonText: 'OK'
                            });
                        } else {
                            skipSchedules(selectedIds);
                        }
                    }
                }
            ],
            "language": {
                "search": '<img src="<?=site_url();?>assets/image_used/Search.svg" width="16px" style="margin-right: 8px;">',
                "searchPlaceholder": "Search",
                "lengthMenu": '_MENU_ items per page',
                "info": '_START_ - _END_ of _TOTAL_ items',
            },
            pageLength: 50,
            "initComplete": function () {
                buildScheduleToolbar();
                placeScheduleEmptyMessage();
            },
            "drawCallback": function () {
                placeScheduleEmptyMessage();
            },
            "lengthMenu": [ 10, 50 , 100 , 200 , 500 , 1000 ],
            "bSort":false,
            'processing': true,
            'serverSide': true,
            "ordering": false,
            'serverMethod': 'post',
            'ajax': {
                'url':site_url+'admin/formviaform/schedules-all-filter',
                'data': function(data){
                    data.frequency = frequency // @maulik@28012025 ## frequency_filter
                }
            },
            'columns': [
                {
                    data:'',
                    class: 'text-center',
                    render: function (data, type, detail, meta) {
                        var html_action = `<div class="m-checkbox-inline">
                            <label class="m-checkbox m-checkbox--brand">
                                <input class='' type='checkbox' name='select_schedule' value='${detail.fvf_schedule_id}'>
                                ${detail.fvf_schedule_id}
                                <span></span>
                            </label>
                            </div>
                        `;

                        return  html_action;
                    },
                },
                {
                    data:'',
                    class: 'text-center',
                    render: function (data, type, detail, meta) {
                        var html_action = '';
                        // html_action+=`<input class='mr-3' type='checkbox' name='select_schedule' value='${detail.fvf_schedule_id}'>`; //@mitesh@17042025#MultipleSkipSchedule
                        // html_action +=  `<i rel="${detail.fvf_schedule_id}" class="flaticon-edit-1 editSchedule control_icons"></i>`;

                        html_action += `<a class="dropdown-item editUserBtn" rel="${detail.fvf_schedule_id}" ><img src="<?= site_url(); ?>assets/image_used/edit.svg?>" alt="Edit"> Edit </a>`;

                        if(user_role != 5){
                            var deletemsg = "'Are you sure want to delete?'";
                            // html_action +=  `<i class="fa fa-trash-o deleteIcon control_icons" onclick="deleteSchedule(${detail.fvf_schedule_id})"></i>`;

                            html_action += `<a class="dropdown-item" onclick="deleteSchedule(${detail.fvf_schedule_id})" ><img src="<?= site_url(); ?>assets/image_used/Delete.svg?>" alt="Delete" class="deleteIcon ml-0"> Delete </a>`;
                        }
                        
                        return '\
                            <div class="dropdown">\
                                <a href="#" class="btn m-btn m-btn--hover-accent m-btn--icon m-btn--icon-only m-btn--pill" data-toggle="dropdown">\
                                    <img src="<?= site_url(); ?>assets/image_used/Frame 26086365.svg" style="margin-top: 4px">\
                                </a>\
                                <div class="dropdown-menu dropdown-menu-right">\
                                    ' + html_action + '\
                                </div>\
                            </div>\
                        ';
                    },
                },
                { data: 'fvf_main_form_name' },
                { data: 'fvf_main_form_id' },
                { data: 'fvf_schedule_users_name' },
                { 
                    data: 'fvf_schedule_users_ids',
                    className: 'user-ids' // @maulik@24122024 ## word overlapping
                },
                { data: 'area_name' },
                { data: 'area_id' },
                { data: 'resource_name' },
                { data: 'resource_id' },
                { data: 'subresource_name' },
                { data: 'subresource_id' },
                { data: 'fvf_schedule_frequency_name' },
                { data: 'fvf_schedule_startdate' },
                { data: 'fvf_schedule_enddate' },
                { data: 'fvf_schedule_frequency_days'},
                { data: 'fvf_schedule_frequency_daily'},
                { data: 'shift_id'},
                { data: 'is_allow_once_name' },
                { data: 'is_not_planned'},
                { data: 'is_overdue_reminder'},
                { data: 'fvf_overdue_reminder_users'},
                { data: 'fvf_schedule_type_name' },
                { data: 'schedule_order_no' },
                { data: 'active_days' },//@kiran@10112025#scheduledayselection
            ]
        });
    }

    //@mitesh@17042025#MultipleSkipSchedule
    function skipSchedules(scheduleIds)
    {
        const modal =  $("#schedule-skip").modal({
            backdrop: false,
            keyboard: false // optional: allow ESC to close
        });

        const titleEl = modal.find('.modal-title');
        modal.find("input[name=fvf_schedule_id]").val(scheduleIds.join(","));
        titleEl.html("Skip Schedule "+"<small>(Selected Schedule ID = "+scheduleIds.join(", ")+")</small>"); // Change modal title
    }

    $(document).on("click", ".editUserBtn", function(e) {
        e.preventDefault();
        var fvf_schedule_id = $(this).attr("rel");
        addEditSchedule(fvf_schedule_id);
    });

    $("#sample_1").on("click", ".editSchedule", function(e){
        e.preventDefault();
        var fvf_schedule_id = $(this).attr("rel");
        addEditSchedule(fvf_schedule_id);
    });
    function addEditSchedule(fvf_schedule_id=null){
        $.ajax({
            type: 'get',
            url: site_url+'admin/formviaform/schedules-edit-view',
            data:{fvf_schedule_id},
            success:function(data){
                $(".edit-schedulediv").html(data);
                $('#schedule-editmodel').modal('toggle');
            }
        });
    }

    function deleteSchedule(fvf_schedule_id){
        var is_confirm = confirm('Are you sure want to delete?');
        if(!is_confirm){
            return;
        }
        $.ajax({
            type: 'get',
            url: site_url+'admin/formviaform/schedule/delete/'+fvf_schedule_id,
            success:function(data){
                $('#sample_1').DataTable().ajax.reload(null, false);
            }
        });
    }

    // @maulik@28012025 ## frequency_filter
    $('#frequency').on('change',function(e){
        e.preventDefault();
		ajaxTableLoad();
    });
    // end
</script>