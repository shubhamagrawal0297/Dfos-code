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
        grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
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
    .schedule-list-page .schedule-filter-row .dataTables_filter label,
    .schedule-list-page .schedule-filter-row .dataTables_filter input {
        width: 100% !important;
        min-width: 0 !important;
        margin: 0 !important;
    }
    .schedule-list-page .schedule-frequency-slot .form-group {
        margin: 0;
    }
    .schedule-list-page .schedule-frequency-slot .frequency {
        width: 100% !important;
        height: 38px;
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

    @media (min-width: 768px) and (max-width: 1099px) {
        .schedule-list-page .schedule-filter-row {
            grid-template-columns: minmax(140px, 0.7fr) minmax(0, 1.5fr);
        }
        .schedule-list-page .schedule-actions-line {
            grid-template-columns: repeat(4, minmax(0, 1fr));
        }
        .schedule-list-page .schedule-actions-line .btn-skip-schedule {
            grid-column: 1 / -1;
        }
    }

    @media (min-width: 1100px) {
        .schedule-list-page .schedule-toolbar {
            display: grid;
            grid-template-columns: auto minmax(0, 1fr) auto;
            grid-template-areas:
                "back . navright"
                "filters filters dtbtns";
            align-items: center;
            gap: 12px 10px;
        }
        .schedule-list-page .schedule-actions-line {
            display: contents;
        }
        .schedule-list-page .schedule-nav-btn--back {
            grid-area: back;
            width: auto !important;
            justify-self: start;
        }
        .schedule-list-page .schedule-nav-right {
            display: flex;
            grid-area: navright;
            justify-self: end;
            gap: 8px;
        }
        .schedule-list-page .schedule-nav-right .schedule-nav-btn {
            width: auto !important;
        }
        .schedule-list-page .schedule-filter-row {
            grid-area: filters;
            grid-template-columns: minmax(180px, 280px) minmax(220px, 420px);
            justify-content: start;
        }
        .schedule-list-page .schedule-actions-line .dt-buttons {
            display: flex;
            grid-area: dtbtns;
            justify-self: end;
            justify-content: flex-end;
            gap: 8px;
            width: auto;
        }
        .schedule-list-page .schedule-actions-line .dt-button,
        .schedule-list-page .schedule-actions-line .btn-skip-schedule {
            width: auto !important;
        }
    }
</style>
<div class="m-content schedule-list-page">
    <div id="schedule_chrome_park">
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
            <div class="col-4 pl-0 hidden" style="display: flex; position: absolute; margin-left: calc(16vw); margin-top: -22px; z-index: 1;">
                <div class="form-group col-md-8 pl-0 mb-0 moduleSelect">
                    <!-- <label style="position: relative;top:70px !important; left:4rem;">Schedule Frequency : &nbsp;&nbsp;</label> -->
                    <select class="form-control frequency" id="frequency" name="frequency" style="width: 100%;">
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

    function ajaxTableLoad(is_filter=null){
        var frequency = $('#frequency').find("option:selected").val(); // @maulik@28012025 ## frequency_filter
        $('#sample_1').DataTable().destroy();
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