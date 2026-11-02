<?php
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$this->load->view("layout/header");
$dylabels = $this->Sitefunction->getDynamicLables();
?>
<style type="text/css">
	.editIcon,
	.deleteIcon,
	.qrcodeBtn {
		font-size: 16px !important;
		margin-left: 0px !important;
	}

	.action_btn {
		display: initial !important;
		background: rgba(239, 239, 239) !important;
	}

	.action_btn:hover {
		text-decoration: none;
	}
	.datepicker {
	    z-index: 1051 !important;
	}
    #sample_1 tbody td {
        max-width: 500px;
        min-width: 150px;
        white-space: normal;
    }
	.dt-buttons{
        right: 0 !important;
   	}

    input[type="checkbox"] {
        width: 16px;
        height: 16px;
        transform: scale(1.5);
        margin: 6px;
        accent-color: #2563eb;
        cursor: pointer;
    }

</style>
<div class="m-content">
	<!-- #Maulik#15March2024 Add back button -->
	<a href="<?= site_url(); ?>admin/alarm/list" class="btn btn-secondary mb-2 ml-0">BACK</a>
	<!-- Modal -->
	<div class="modal fade" id="tagModal" role="dialog" style="display:none">
		<div class="modal-dialog">

			<!-- Modal content-->
			<div class="modal-content" style="margin-top: 150px;width: 1136px;margin-left: -242px;">
				<div class="modal-header">

					<h4 class="modal-title"><strong>Trigger Push Notification</strong></h4>
				</div>
				<div class="modal-body">

				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
				</div>
			</div>

		</div>
	</div>
	<!-- Modal -->

	<div class="m-portlet m-portlet--mobile mb-0">

		<div class="m-portlet__head" style="background-color:white;" >
			<div class="m-portlet__head-caption">
				<div class="m-portlet__head-title" style="width:100%;">
					<div class="row">
						<div class="col-md-6">
							&nbsp;&nbsp;
							<span class="m-portlet__head-icon m--hide">
								<i class="la la-gear"></i>
							</span>
							<h3 class="m-portlet__head-text">
								IOT Alarms <?= (!empty($alarmData) && $alarmData->alarm_name != '' ? '/ ' . $alarmData->alarm_name : ''); ?> / Triggers
							</h3>
						</div>
						<div class="col-md-6">
							<div class="datefilter row">
								<div class="col-md-9 pt-4">
									<!-- <label>Date</label> -->
									<input class="form-control form-control-inline" size="16" type="hidden" name="fromdate" id="fromdate" value="" />
									<input class="form-control form-control-inline" size="16" type="hidden" name="todate" id="todate" value="" />
									<div id="datepicker_todate" style="background: #fff; cursor: pointer; padding: 5px 10px; border: 1px solid #ccc; width: 100%">
										<i class="fa fa-calendar"></i>&nbsp;
										<span></span> <i class="fa fa-caret-down"></i>
									</div>
								</div>
								<div class="col-md-2 pt-4">
									<button class="btn default applydatefilter">Apply</button>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>

		<div class="m-portlet__body">
			<!-- <div class="form-group">
				<div class="btn btn-blueButton multiClosure" style="float: right; margin-bottom: 10px;">Multiple Closure</div>
			</div> -->
			<div id="divFilter">
				<table id="sample_1" class="table-bordered display hidden" style="width:100%">
					<thead>
						<tr>
							<th>Action</th>
							<th width="20%">Alarm Name</th>
							<th>Parameter Name</th>
							<th>Parameter Value</th>
							<th>Parameter Type</th>
							<th>User Name</th>
							<th>Date Time</th>
							<th>Notification</th>
						    <th>
                                <input type="checkbox" name="alarmCheckboxAll"> 
                                <span class="sort-text">All</span>
                            </th>
							<th>Closure Action</th>
						</tr>
					</thead>
				</table>
			</div>
		</div>
	</div>
</div>


<div class="modal fade" id="alarmClosureModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    Alarm Closure
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">
                        &times;
                    </span>
                </button>
            </div>
            <form name="closureForm" method="post" action="<?= site_url(); ?>admin/alarms/alarm/AlarmController/alarmClosure" enctype="multipart/form-data">

                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                <input type="hidden" name="id" id="notification_id" value="">
                <div class="modal-body">
                    <div class="addLimitDiv">
                        <div class="row col-md-12">
                            <div class="form-group col-md-12">
                                <label for="min" class="form-label">
                                    Remark
                                </label>
                                <textarea name="remark" class="form-control" required="" rows="3"></textarea>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="max" class="form-label">
                                    Date
                                </label>
                                <div class='input-group date' id='datefilternew1'>
                                    <input type='text' class="form-control m-input" name="date" id="formdate" value="<?=(date('d-m-Y'));?>" readonly  placeholder="DD-MM-YYYY"/>
                                    <span class="input-group-addon">
                                        <i class="la la-calendar"></i>
                                    </span>
                                </div>
                            </div>
                            <div class="form-group col-md-12">
                                <label for="control-limit-3" class="form-label">
                                    Upload Image
                                </label>
                                <input type="file" accept="image/*" name="alarmClosureImage" class="form-control" onchange="readImageUpload(this);" />
                                <img id="imagepreview" src="" alt="" />
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="Submit" class="btn btn-success">Submit</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </form>
        </div>
    </div>
</div>


<div class="modal fade" id="alarmClosureViewModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    Alarm Closure
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">
                        &times;
                    </span>
                </button>
            </div>

            <div class="modal-body">
                <div class="addLimitDiv">
                    <div class="row col-md-12">
                        <div class="form-group col-md-12">
                            <label for="min" class="form-label">
                                Remark
                            </label>
                            <textarea name="remark" class="form-control" rows="3" id="closer_remark" ></textarea>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="max" class="form-label">
                                Date
                            </label>
                            <div class='input-group date' id='datefilternew'>
                                <input type='text' class="form-control m-input" name="date" id="Closureformdate" value="" readonly  placeholder="DD-MM-YYYY"/>
                                <span class="input-group-addon">
                                    <i class="la la-calendar"></i>
                                </span>
                            </div>
                        </div>
                        <div class="form-group col-md-12">
                            <label for="control-limit-3" class="form-label">
                                Upload Image
                            </label>
                            <a href="javascript:void(0)">
                                <img src="" onclick="showDetails('')" id="ClosureImage" alt="" style="object-fit: contain; width: 150px; margin-top: 10px;" />
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>


<?php $this->load->view("layout/footer");?>
<link rel="stylesheet" type="text/css" href="<?= site_url(); ?>assets/css/new_design.css">
<?php $this->load->view("layout/DatatableJsCss");?>

<script type="text/javascript">

    $('#datefilternew1').datepicker({
    	format: 'dd-mm-yyyy',
    	todayBtn: "linked",
    	clearBtn: true,
        todayHighlight: true,
        orientation: "bottom left",
        templates: {
            leftArrow: '<i class="la la-angle-left"></i>',
            rightArrow: '<i class="la la-angle-right"></i>'
        }
    });

    $('.applydatefilter').on('click',function(e){
		e.preventDefault();
		    ajaxTableLoad();
	});

	$(document).ready(function() {
        ajaxTableLoad();
    });

    function ajaxTableLoad(is_filter = null) {
        var fromdate = $('input[name=fromdate]').val();
        var todate = $('input[name=todate]').val();
        var alarm_id = "<?= $alarm_id; ?>";

        $('#sample_1').DataTable().destroy();
        $('#sample_1').DataTable({ // Use DataTable (capital D)
            order: [],
            dom: 'fBrtlip',
            // ordering: false,
            scrollX: true,
            buttons: [
                //'excel'
                {
                    extend: 'excelHtml5',
                    text: '<img src="<?=site_url();?>assets/image_used/Group 1181.svg" width="16px" style="margin-right: 8px;"> EXCEL',
                    titleAttr: 'Excel'
                },
                {
                    // YOUR NEW CUSTOM BUTTON
                    text: 'Multiple Closure',
                    className: 'btn btn-blueButton multiClosure', // Adding your specific classes
                    action: function (e, dt, node, config) {
                        // This triggers your existing .multiClosure click logic
                        // Or you can leave this empty if your $(document).on('click') is already set up
                    }
                }
            ],
            "language": {
                "search": "",  // removes the "Search:" label
                "searchPlaceholder": "Search", // keeps only placeholder
                "lengthMenu": '_MENU_ items per page',
                "info": '_START_ - _END_ of _TOTAL_ items',
            },
            pageLength: 25,
            processing: true,
            serverSide: true,
            serverMethod: 'post',
            ajax: {
                'url': site_url + 'admin/alarms/alarm/AlarmController/alarmTriggerListing',
                'data': function(data) {
                    data.fromdate = fromdate;
                    data.todate = todate;
                    data.alarm_id = alarm_id;
                },
                // FIX 1: Map the data source to aaData
                'dataSrc': function(json) {
                    // If aaData is an object, wrap it in an array so DataTables can loop
                    if (json.aaData && !Array.isArray(json.aaData)) {
                        return [json.aaData];
                    }
                    return json.aaData || [];
                }
            },
            'columns': [
                {
                    data: 'closure_by',
                    render: function(data, type, detail) {
                        let backColor = detail.closure_by ? 'limegreen' : '#000000';
                        if(detail.closure_by){
                            if(detail.fvf_main_audit_id){
                                return `<a href="${site_url}admin/web/formviaform/main/auditedform/detail/${detail.fvf_main_audit_id}?alarm_id=${detail.alarm_id}" class="btn action_btn">
                                            <i class="fa fa-eye" style="color: ${backColor}" title="View"></i>
                                        </a>`;
                            } else {
                                return `<a href="javascript:void(0);" class="btn action_btn ${detail.closure_id ? 'alaramClosueViewModel' : '' } " rel="${detail.alarmClosureImage}" data-id="${detail.closure_date}" data-id2="${detail.closure_remark}" >
                                            <i class="fa fa-eye" style="color: ${backColor}" title="View" ></i>
                                        </a>`;
                            }
                        }

                        return '';
                        
                    }
                },
                { data: 'alarm_name' },      // Alarm Name
                { data: 'tag_type' },        // Parameter Type (Fixed Order)
                { data: 'tag_value' },       // Parameter Value (Fixed Order)
                { data: 'parameter_name' },  // Parameter Name (Fixed Order)
                { data: 'user_name' },       // User Name
                { data: 'created_at' },      // Date Time
                { data: 'description' },     // Notification
                {                            // All (Checkbox)
                    data: 'closure_id',
                    orderable: false,   // This disables sorting for this column
                    searchable: false,  // This prevents searching this column
                    render: function(data, type, detail) {
                        return detail.closure_id ? '' : `<input type="checkbox" name="alarmCheckbox" value="${detail.id}">`;
                    }
                },
                {                            // Closure Action
                    data: 'closure_id',
                    render: function(data, type, detail) {

                        // console.log(detail.closure_id);
                        if(!detail.closure_id){
                            if(detail.closure_form_id){
                                return `<a href="${site_url}admin/web/formviaform/main/formfields/${detail.closure_form_id}?closure_module_id=${detail.closure_module_id}&alarm_notification_id=${detail.id}&alarm_type=alarm_audit&alarm_id=${detail.alarm_id}" class="btn btn-primary">Alarm Closure</a>`;
                            } else {
                                return `<button type="button" class="btn btn-blueButton alarmClosureBtn" rel="${detail.id}">Alarm Closure</button>`;
                            }
                        }
                        return '';
                    }
                }
            ]
        });
    }

	var start = moment().subtract(6, 'days'); //moment().subtract(29, 'days');	//To pass default one month
	var end = moment();

	function cb(start, end) {
		$('#datepicker_todate span').html(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'));
		console.log('start :' + start.format('MM/DD/YYYY'));
		console.log('end :' + end.format('MM/DD/YYYY'));

		$('#fromdate').attr('value', start.format('MM/DD/YYYY'));
		$('#todate').attr('value', end.format('MM/DD/YYYY'));
	}

	$('#datepicker_todate').daterangepicker({
		startDate: start,
		endDate: end,
		autoUpdateInput: false,
		locale: {
			cancelLabel: 'Clear'
		},
		ranges: {
			'Today': [moment(), moment()],
			'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
			'Last 7 Days': [moment().subtract(6, 'days'), moment()],
			'Last 30 Days': [moment().subtract(29, 'days'), moment()],
			'This Month': [moment().startOf('month'), moment().endOf('month')],
			'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
		}
	}, cb);

	cb(start, end);
    $(document).on('click', '.multiClosure', function() {
        var checkedValues = $('input[name="alarmCheckbox"]:checked').map(function() {
            return this.value;
        }).get();
        
        var alarmTriggerId = checkedValues.join(',');

        if (alarmTriggerId) {
            if(confirm("Are you sure you want to close the selected alarms?")) {
                $.ajax({
                    type: 'POST',
                    url: site_url + "admin/alarms/alarm/AlarmController/alarmClosure",
                    data: { id: alarmTriggerId },
                    success: function(response) {
                        // Refresh the table without reloading the whole page
                        $('#sample_1').DataTable().ajax.reload(null, false); 
                        // Uncheck the 'All' checkbox
                        $('[name="alarmCheckboxAll"]').prop('checked', false);
                        alert("Alarms closed successfully.");
                    }
                });
            }
        } else {
            alert("Please select at least one alarm.");
        }
    });

    $(document).on("click", ".alarmClosureBtn", function() {
        var notification_id = $(this).attr("rel");
        $("#notification_id").val(notification_id);
        $('#alarmClosureModal').modal('toggle');
          
    });

    $(document).on("click", ".alaramClosueViewModel", function() {
        $("#closer_remark").val("");
        $("#Closureformdate").val("");

        var imageUrl = $(this).attr("rel");
        var closureDate = $(this).data('id');    // Gets data-id
        var closureRemark = $(this).data('id2'); // Gets data-id2


        $("#closer_remark").text(closureRemark);
        $("#Closureformdate").val(closureDate);

        if (imageUrl && imageUrl !== "") {
            $("#ClosureImage").attr("src", imageUrl).show();

            // We wrap imageUrl in single quotes so it passes as a string to showDetails('...')
            $("#ClosureImage").attr("onclick", "showDetails('" + imageUrl + "')");
        }else {
            // Option A: Hide the image entirely
            $("#ClosureImage").hide().attr("src", ""); 
        }

        $('#alarmClosureViewModal').modal('toggle');
          
    });

    $(document).on('click', '[name="alarmCheckboxAll"]', function(e) {
        // Stop the table from sorting or redrawing when clicking the checkbox
        e.stopPropagation();

        var isChecked = $(this).is(':checked');
        
        // Find checkboxes only within the visible body
        $('#sample_1 tbody input[name="alarmCheckbox"]').each(function() {
            $(this).prop('checked', isChecked);
        });
    });

    // Add this listener right after initialization
    $('#sample_1').on('draw.dt', function() {
        // This finds the checkbox in the <thead> and unchecks it
        $('input[name="alarmCheckboxAll"]').prop('checked', false);
        
        // Optional: If you want to uncheck all row checkboxes too (though draw usually replaces them)
        // $('input[name="alarmCheckbox"]').prop('checked', false);
    });

    // Separate Click Handler
    // $(document).on('click', '#ClosureImage', function() {
    //     var currentUrl = $(this).attr('src');
    //     if (currentUrl) {
    //         showDetails(currentUrl);
    //     }
    // });

  


</script>