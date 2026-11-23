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

    .schedule-list-page .schedule-toolbar {
        display: flex;
        flex-direction: column;
        gap: 8px;
        width: 100%;
        margin-bottom: 12px;
    }
    .schedule-list-page .schedule-filter-row {
        display: grid;
        grid-template-columns: minmax(80px, 0.72fr) minmax(210px, 1.28fr);
        gap: 8px;
        align-items: center;
        width: 100%;
        min-width: 0;
    }
    .schedule-list-page .schedule-filter-row .dataTables_filter,
    .schedule-list-page .schedule-frequency-slot {
        float: none !important;
        width: 100% !important;
        min-width: 0 !important;
        margin: 0 !important;
        position: static !important;
    }
    .schedule-list-page .schedule-filter-row .dataTables_filter label {
        width: 100% !important;
        max-width: 100% !important;
        margin: 0 !important;
        display: block !important;
        position: relative !important;
    }
    .schedule-list-page .schedule-filter-row .dataTables_filter img {
        display: none !important;
    }
    .schedule-list-page .schedule-filter-row .dataTables_filter input,
    .schedule-list-page .schedule-filter-row .dataTables_filter input[type="search"] {
        box-sizing: border-box !important;
        width: 100% !important;
        min-width: 0 !important;
        height: 38px !important;
        padding: 0 12px 0 36px !important;
        margin: 0 !important;
        border: 1px solid #dbe3ee !important;
        border-radius: 4px !important;
        background-color: #fff !important;
        background-image: url("<?= site_url(); ?>assets/image_used/Search.svg") !important;
        background-repeat: no-repeat !important;
        background-position: 12px center !important;
        background-size: 14px 14px !important;
        color: #6C7D91 !important;
        font-size: 14px !important;
    }
    .schedule-list-page .schedule-frequency-slot .form-group {
        margin: 0;
    }
    .schedule-list-page .schedule-frequency-slot .frequency {
        box-sizing: border-box !important;
        width: 100% !important;
        height: 38px !important;
        line-height: normal !important;
        border: 1px solid #dbe3ee !important;
        border-radius: 4px !important;
        background-color: #fff !important;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%236C7D91' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E") !important;
        background-repeat: no-repeat !important;
        background-position: right 12px center !important;
        background-size: 12px 12px !important;
        color: #6C7D91 !important;
        font-size: 13.5px !important;
        padding: 0 32px 0 12px !important;
        white-space: nowrap !important;
        cursor: pointer !important;
        -webkit-appearance: none !important;
        -moz-appearance: none !important;
        appearance: none !important;
    }
    .schedule-list-page .schedule-frequency-slot .frequency::-ms-expand {
        display: none;
    }
    .schedule-list-page .schedule-actions-line {
        display: grid;
        grid-template-columns: minmax(0, 1fr);
        gap: 8px;
        width: 100%;
    }
    .schedule-list-page .schedule-nav-right {
        display: contents;
    }
    .schedule-list-page .schedule-actions-line .dt-buttons {
        display: contents;
    }
    .schedule-list-page .schedule-nav-btn,
    .schedule-list-page .schedule-actions-line .dt-button,
    .schedule-list-page .schedule-actions-line .btn {
        visibility: visible !important;
        width: 100% !important;
        float: none !important;
        margin: 0 !important;
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 38px;
        white-space: nowrap;
    }
    .schedule-list-page div.dt-buttons {
        position: static !important;
        float: none !important;
        right: auto !important;
    }

    /* Mobile: ensure frequency and search fit smoothly on small devices */
    @media (max-width: 767px) {
        .schedule-list-page .schedule-filter-row {
            grid-template-columns: minmax(70px, 0.7fr) minmax(210px, 1.3fr);
            gap: 8px;
        }
        .schedule-list-page .schedule-filter-row .dataTables_filter input,
        .schedule-list-page .schedule-filter-row .dataTables_filter input[type="search"] {
            font-size: 13px !important;
            padding: 0 10px 0 32px !important;
            background-position: 10px center !important;
            background-size: 13px 13px !important;
        }
        .schedule-list-page .schedule-frequency-slot .frequency {
            font-size: 13px !important;
            padding: 0 30px 0 10px !important;
            background-position: right 10px center !important;
            background-size: 11px 11px !important;
        }
    }

    /* Tablet: 2 items in a row */
    @media (min-width: 768px) and (max-width: 1099px) {
        .schedule-list-page .schedule-filter-row {
            grid-template-columns: minmax(140px, 0.85fr) minmax(220px, 1.15fr);
            gap: 8px;
        }
        .schedule-list-page .schedule-actions-line {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 8px;
        }
        .schedule-list-page .schedule-actions-line .btn-skip-schedule {
            grid-column: 1 / -1;
        }
    }

    /* Desktop: single row */
    @media (min-width: 1100px) {
        .schedule-list-page .schedule-toolbar {
            display: flex;
            flex-direction: row;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            width: 100%;
            margin-bottom: 12px;
        }
        .schedule-list-page .schedule-actions-line {
            display: contents;
        }
        .schedule-list-page .schedule-nav-btn--back {
            order: 1;
            width: auto !important;
            padding: 0 18px !important;
            flex: 0 0 auto;
        }
        .schedule-list-page .schedule-filter-row {
            display: flex;
            flex-direction: row;
            align-items: center;
            gap: 8px;
            width: auto;
            flex: 0 1 auto;
            order: 2;
        }
        .schedule-list-page .schedule-filter-row .dataTables_filter {
            width: 180px !important;
            flex: 0 1 180px;
        }
        .schedule-list-page .schedule-filter-row .schedule-frequency-slot {
            width: 220px !important;
            flex: 0 1 220px;
        }
        .schedule-list-page .schedule-nav-right {
            display: flex;
            flex-direction: row;
            gap: 8px;
            order: 3;
            margin-left: auto;
            width: auto;
        }
        .schedule-list-page .schedule-actions-line .dt-buttons {
            display: flex;
            flex-direction: row;
            gap: 8px;
            order: 4;
            width: auto;
        }
        .schedule-list-page .schedule-nav-btn,
        .schedule-list-page .schedule-actions-line .dt-button,
        .schedule-list-page .schedule-actions-line .btn {
            width: auto !important;
            min-width: 105px;
            padding: 0 14px !important;
        }
    }
</style>
<div class="m-content schedule-list-page">
    <div id="schedule_chrome_park" style="display: none;">
        <a href="<?= site_url(); ?>admin/formviaform/gui/flow" class="btn btn-white hidden schedule-nav-btn schedule-nav-btn--back">BACK</a>
        <div class="schedule-nav-right">
            <!-- //@mitesh@29102025#ScheduleReorder -->
            <a href="<?=site_url();?>admin/formviaform/schedules/re-order" class="btn btn-white hidden schedule-nav-btn"><img src="<?=site_url();?>assets/image_used/chart.svg" alt="" width="16">Re-Order</a>
            <a href="<?=site_url();?>admin/formviaform/schedules/bulk-upload" class="btn btn-white hidden schedule-nav-btn"><img src="<?=site_url();?>assets/image_used/Group 1180.svg" alt="" width="16">Bulk Upload</a>
        </div>
        <div class="schedule-frequency-slot">
            <div class="form-group mb-0">
                <select class="form-control frequency" id="frequency" name="frequency">
                    <option value="">All (Schedule Frequency)</option>
                    <option value="1">Daily</option>
                    <option value="2">Weekly</option>
                    <option value="3">Monthly</option>
                    <option value="4">Custom</option>
                </select>
            </div>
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
</style>
<script type="text/javascript">
    var user_role = '<?=$user_role;?>';

    $(document).ready(function(){
        ajaxTableLoad();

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

    function releaseScheduleToolbar() {
        var $park = $('#schedule_chrome_park');
        var $wrapper = $('#sample_1_wrapper');
        var $toolbar = $wrapper.children('.schedule-toolbar');
        if ($toolbar.length) {
            $park.prepend($toolbar.find('.schedule-nav-btn--back'));
            $park.append($toolbar.find('.schedule-nav-right'));
            $park.append($toolbar.find('.schedule-frequency-slot'));
            $wrapper.prepend($toolbar.find('.dataTables_filter'));
            $wrapper.prepend($toolbar.find('div.dt-buttons'));
            $toolbar.remove();
        }
    }

    function buildScheduleToolbar() {
        var $wrapper = $('#sample_1_wrapper');
        var $park = $('#schedule_chrome_park');
        if (!$wrapper.length || $wrapper.children('.schedule-toolbar').length) {
            return;
        }

        var $toolbar = $('<div class="schedule-toolbar"></div>');
        var $filterRow = $('<div class="schedule-filter-row"></div>');
        var $actionsLine = $('<div class="schedule-actions-line"></div>');

        // Filter row: DataTables search + Frequency slot
        $filterRow.append($wrapper.children('#sample_1_filter, .dataTables_filter'));
        $filterRow.append($park.find('.schedule-frequency-slot'));
        $toolbar.append($filterRow);

        // Actions line: BACK + nav-right (Re-Order, Bulk Upload) + dt-buttons (Excel, Skip Schedule)
        $actionsLine.append($park.find('.schedule-nav-btn--back'));
        $actionsLine.append($park.find('.schedule-nav-right'));
        $actionsLine.append($wrapper.children('div.dt-buttons'));
        $toolbar.append($actionsLine);

        $wrapper.prepend($toolbar);
        $park.hide();
    }

    function ajaxTableLoad(is_filter=null){
        var frequency = $('#frequency').val(); // @maulik@28012025 ## frequency_filter
        releaseScheduleToolbar();
        if ($.fn.DataTable.isDataTable('#sample_1')) {
            $('#sample_1').DataTable().destroy();
        }
        $('#sample_1').dataTable({
            order: [],
            dom: 'fBrtlip',
            scrollX: true,
            initComplete: function() {
                buildScheduleToolbar();
            },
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
    $(document).on('change', '#frequency', function(e){
        e.preventDefault();
		ajaxTableLoad();
    });
    // end
</script>