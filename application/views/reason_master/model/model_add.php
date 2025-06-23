<?php
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$stationMasterDynamicLabel = $this->Sitefunction->dynamicLabelAdmin(array('labelKey' => 'station_master'));
// echo "<pre>";print_r($resource_list);exit();
$this->load->view("layout/header");
?>
<style type="text/css">
	.timePlan {
		background-color: #ebedf2 !important;
	}
	#sample_2 tbody td#rchader{
        max-width: 750px !important; 
        min-width: 300px !important;
        white-space: normal;
    }
    #sample_2 thead th#rchader{
        max-width: 750px !important; 
        min-width: 300px !important;
        white-space: normal;
    }
	#sample_2 tbody td#mdskuth{
        max-width: 750px !important; 
        min-width: 150px !important;
        white-space: normal;
    }
    #sample_2 thead th#mdskuth{
        max-width: 750px !important; 
        min-width: 150px !important;
        white-space: normal;
    }

	.rowCheckbox {
		transform: scale(1.5); /* Increase size */
		margin: 5px; /* Add some spacing */
	}

</style>
<div class="m-content">
	<?php $this->load->view('reason_master/master_header'); ?>
	<!-- <div class="row">
		<div class="col-md-12">
			<div class="m-portlet m-portlet--tab">
				<div class="m-portlet__head">
					<div class="m-portlet__head-caption">
						<div class="m-portlet__head-title" style="width:100%;">
							<span class="m-portlet__head-icon m--hide">
								<i class="la la-gear"></i>
							</span>
							<h3 class="m-portlet__head-text">
								<a class="btn btn-blueButton" href="<?= site_url('admin/reason/master') ?>">Rejection Reason</a>
								<a class="btn btn-blueButton" href="<?= site_url('admin/reason/master/downtime/reason/add') ?>">Downtime Reason</a>
								<a class="btn btn-blueButton" href="<?= site_url('admin/station/master/add') ?>"><?= $stationMasterDynamicLabel ?></a>
								<a class="btn btn-success" href="<?= site_url('admin/model/add') ?>">Add Model Planning</a>
								<a class="btn btn-blueButton" href="<?= site_url('admin/model/interlock-mapping') ?>">Interlock Mapping</a>
								<a class="btn btn-blueButton" href="<?= site_url('admin/department/master/add') ?>">Department Master</a>
							</h3>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div> -->
	<div class="row">
		<div class="col-md-12">
			<div class="m-portlet m-portlet--tab">
				<div class="m-portlet__head">
					<div class="m-portlet__head-caption">
						<div class="m-portlet__head-title" style="width:100%;">
							<span class="m-portlet__head-icon m--hide">
								<i class="la la-gear"></i>
							</span>
							<h3 class="m-portlet__head-text">Add Model Planning</h3>
							<a href="<?=site_url('admin/model/bulk/upload');?>" class="btn btn-blueButton float-right mt-4" >Bulk Upload</a>
						</div>
					</div>
				</div>
				<?php $this->load->view("layout/flash_messages"); ?>
				<form class="m-login__form m-form" action="<?= site_url('admin/reason_master/ReasonMasterController/model_store'); ?>" method="post" id="registerForm" enctype="multipart/form-data" novalidate>
					<input type="hidden" name="csrf_token" value="<?= $this->security->get_csrf_hash(); ?>" />
					<div class="m-portlet__body table-responsive">
						<table id="sample_2" class="table table-bordered">
							<thead>
								<tr>
									<th id="rchader">Resource</th>
									<th id="mdskuth">Model/Product/SKU</th>
									<th id="mdskuth">FG/SAP Code</th>
									<th>Multiplier</th>
									<th>Active Multiplier</th>
									<th>Cavity Weight (In Gram)</th>
									<th>Energy Multiplier</th>
									<th>Ideal Cycle Time(in ml Sec.)1Sec=1000mlSec</th>
									<!-- <th>ICT Frequency</th> -->
									<th>UploadImage</th>
									<th>Action</th>
								</tr>
							</thead>
							<tbody>
								<tr>
									<td id="rchader">
										<select class="form-control m-input m-select2 resource_id" id="" name="resource_id[0][]" multiple required >
											<option value="">Select Resource</option>
											<?php if (!empty($resource_list)) :
												$resourceids = !empty($edit_data) && !empty($edit_data->resource_ids) ? explode(",", $edit_data->resource_ids) : array();
											?>
												<?php foreach ($resource_list as $key => $rrow) : ?>
													<option value="<?= $rrow->location_id; ?>" <?= !empty($resourceids) && in_array($rrow->location_id, $resourceids) ? "selected" : ''; ?>><?= $rrow->location_name; ?></option>
												<?php endforeach; ?>
											<?php endif; ?>
										</select>
									</td>
									<td id="mdskuth">
										<input type="hidden" value="<?= (!empty($edit_data) ? $edit_data->mould_id : ''); ?>" name="id[]">
										<div class="form-group">
											<input type='text' class="form-control m-input" value="<?= (!empty($edit_data) ? $edit_data->mould_name : ''); ?>" name="mould_name[]" placeholder="Model Name" required />
										</div>
									</td>
									<td id="mdskuth">
										<input type='text' class="form-control m-input" name="sap_code[]" value="<?= (!empty($edit_data) ? $edit_data->sap_code : ''); ?>" placeholder="FG/SAP Code" required />
									</td>
									<td>
										<input type='number' class="form-control m-input" name="no_of_cavities[]" min="1" value="<?= (!empty($edit_data) ? $edit_data->no_of_cavities : 1); ?>"  placeholder="No. Of Cavities" required />
									</td>
									<td>
										<input type='number' class="form-control m-input" name="active_cavities[]" step="0.01" min="0" value="<?= (!empty($edit_data) ? $edit_data->active_cavities : ""); ?>" placeholder="No. of Active Cavities" required />
									</td>
									<td>
										<input type='number' class="form-control m-input" name="cavity_weight[]" value="<?= (!empty($edit_data) ? $edit_data->cavity_weight : ""); ?>" min="0" placeholder="Cavity Weight (In Gram)" required />
									</td>
									<td>
										<input type='number' class="form-control m-input" name="energy_multipler[]" value="<?= (!empty($edit_data) ? $edit_data->energy_multipler : ""); ?>"  min="0"  placeholder="Energy Multiplier" required />
									</td>
									<td>
										<input type='number' class="form-control m-input" name="ideal_cycle_time[]" min="1" value="<?= (!empty($edit_data) ? $edit_data->ideal_cycle_time : 1); ?>" placeholder="Ideal Cycle Time" required />
									</td>
									<!-- <td>
										<input type='number' class="form-control m-input" name="ict_frequency[]" min="0" value="<?= (!empty($edit_data) ? $edit_data->ict_frequency : ""); ?>" placeholder="No. of Active Cavities" required />
									</td> -->
									<td>
										<?php if (!empty($edit_data->model_image)) : ?>
											<a href="<?= site_url(); ?>/uploads/model_image/<?= $edit_data->model_image; ?>" target="_blank">
												<img src="<?= site_url(); ?>/uploads/model_image/<?= $edit_data->model_image; ?>" width="100px">
											</a>
										<?php endif; ?>
										<input type="file" class="form-control m-input" accept="image/*" name="model_image[]">
									</td>
									<td>
										<i style="float: left;cursor: pointer;" class="fa fa-close ml-3 unitkpideleterow" data-id="<?= (!empty($edit_data) ? $edit_data->mould_id : ''); ?>" data-rel="checkboxOptionTable"></i>
									</td>
								</tr>
							</tbody>
						</table>
						<div class="row">
							<div class="col-8 text-left">
								<strong style="text-decoration: underline;cursor: pointer;" class="addNewRow" data-rel="checkboxOptionTable">Add New Value</strong>
							</div>
							<div class="col-4 text-right">
								<button type="Submit" class="btn btn-success">
									Submit
								</button>
								<a href="<?= site_url('admin/model/add'); ?>" class="btn btn-secondary"> Cancel</a>
							</div>
						</div>
					</div>
				</form>
			</div>
		</div>
	</div>
	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__body">
			<table id="sample_1" class="table-bordered display nowrap" style="width:100%">
				<thead>
					<tr>
						<th><input type="checkbox" class="checkAll rowCheckbox" rel="" /> Sr.No</th>
						<th style="width:40%;">Resources</th>
						<th>Model Id</th>
						<th>Model/Product/SKU</th>
						<th>QR Code</th>
						<th>FG/SAP Code</th>
						<th>Multiplier</th>
						<th>Active Multiplier</th>
						<th>Cavity Weight (In Gram)</th>
						<th>Energy Multiplier</th>
						<th>Ideal Cycle Time (in ml Sec.)1Sec = 1000mlSec</th>
						<th>ICT Frequency</th>
						<th>Status</th>
						<th>Image</th>
						<th>Action</th>
					</tr>
				</thead>
			</table>
			<!--end: Datatable -->
		</div>
	</div>
</div>

<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view("layout/DatatableJsCss"); ?>
<script type="text/javascript">
	$(document).ready(function(){
    	ajaxTableLoad();
	});
base_url = '<?=site_url();?>';
function ajaxTableLoad(is_filter=null){    
	var offset_start = 0;
	var page_limit = 0;
	var pdf_url = base_url+"admin/model/qr/pdf?offset=0&limit=50";
    $('#sample_1').dataTable({
        order: [],
        dom: 'lBfrtip',
        scrollX: true,
        buttons: [
                'excel',
				{
					text: 'Delete', // Text for the custom button
					className: 'btn-custom', // Add a custom class for styling
					id: 'updateButton',
					action: function (e, dt, node, config) {
						// Define what happens when the button is clicked

						// Select all checked checkboxes
						const checkedCheckboxes = Array.from(document.querySelectorAll('.rowCheckbox:checked'));

						// Map the checked checkboxes into an array of objects
						const selectedData = checkedCheckboxes.map(cb => ({
							mould_id: cb.getAttribute('rel') // `rel` attribute
						}));

						// Output the resulting array
						

						var mould_id = String(Array.from(document.querySelectorAll('.rowCheckbox:checked')).map(cb => cb.getAttribute('rel')));
						if (mould_id.length > 0) {
							$.ajax({
								type: 'get',
								url: site_url + "admin/reason_master/ReasonMasterController/deleteMultiModel",
								data: {
									mould_id: mould_id
								},
								success: function(data) {
									window.location.replace(site_url + "admin/model/add");
								}
							});
						} else {
							alert("Please select at least one checkbox.");
						}

					}
				}
            ],
        scrollCollapse: true,
        // scrollY: '50vh',
        // scrollX: '50vh',
        pageLength: 50,
		"drawCallback": function( settings ) {
			// console.log("page lenght = "+settings.oAjaxData.length);
			page_limit = settings.oAjaxData.length;
			offset_start = settings.oAjaxData.start;
			var pdf_url = base_url+"admin/model/qr/pdf?offset="+offset_start+"&limit="+page_limit;
			$("#qrcode-btn").attr("href", pdf_url);
        },
	   	initComplete: function(){
	      	$("div.dt-buttons").append('<a href="'+pdf_url+'" class="btn btn-blueButton" id="qrcode-btn" >QR Code PDF</a>');           
	   	},       
        "lengthMenu": [ 10, 20, 50 , 100 , 200 , 500 ,1000,2000],
        "bSort":false,
        'processing': true,
        'serverSide': true,
        "ordering": false,
        'serverMethod': 'post',
        'ajax': {
            // 'url':site_url+'admin/digital-twin-new/users-filter',
            'url':site_url+'admin/reason_master/ReasonMasterController/reportModelFilter',
            'data': function(data){
                // data.mindate = $('#min').val(),
                // data.maxdate = $('#max').val()
            },

        },
        'deferRender': true,
        'columns': [
            // { data: 'sr_no'},
			{
				data: '',
				render: function(data, type, detail, meta) {
					var html_action = '';
					if (detail.mould_id) {
							html_action += `<input type="checkbox" class="rowCheckbox" rel="${detail.mould_id}" /> `;
					}
					html_action += detail.sr_no;
					return html_action;
				},
			},
			{ data: 'location_name'},
			{ data: 'mould_id'},
			{ data: 'mould_name'},
            { 
                data:'',
                render: function (data, type, detail, meta) {
                    var html_action = '';
					if(detail.model_qrcode != ''){
						html_action = `<a href="${detail.model_qrcode}" class=" ml-2" target="_blank" style="padding: 15px 10px 12px 10px;"><img src="${detail.model_qrcode}" width="30"></a>`;
					}
                    return html_action;
                },
            },
			{ data: 'sap_code'},
            { data: 'no_of_cavities'},
            { data: 'active_cavities'},
			{ data: 'cavity_weight'},
			{ data: 'energy_multipler'},
			{ data: 'ideal_cycle_time'},
			{ data: 'ict_frequency'},
			{ 
                data:'',
                render: function (data, type, detail, meta) {
					var is_checkd = detail.model_status == 1 ? 'checked' : '';

					return `<input type="checkbox" value="${detail.model_status}" ${is_checkd} onclick="model_status(this);" id="model_status" style="width:18px;height:18px;" rel="${detail.mould_id}" name="model_status">`;
                },
            },
			{ 
                data:'',
                render: function (data, type, detail, meta) {
                    var html_action = '';
					if(detail.model_image != ''){
						html_action = `<a href="${detail.model_image}" class=" ml-2" target="_blank" style="padding: 15px 10px 12px 10px;"><img src="${detail.model_image}" width="30"></a>`;
					}
                    return html_action;
                },
            },
            {
                data:'',
                render: function (data, type, detail, meta) {
                    let html_action = '';
					html_action += `<a href="${site_url}admin/model/add?mould_id=${detail.mould_id}"><i class="flaticon-edit-1 editIcon" title="Edit"></i></a>`;
                    html_action += `<a class="btn action_btn" href="${site_url}admin/settings/digital_twin/DigitaltwinController/deletemould/${detail.mould_id}" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon" title="Delete"></i></a>`;
                    return html_action;
                },
            },
        ]
    });
}

	$(document).ready(function () {
		// When checkAll checkbox is clicked
		$('.checkAll').on('change', function () {
			// Check or uncheck all checkboxes based on the state of checkAll
			$('.rowCheckbox').prop('checked', $(this).prop('checked'));
		});

		// Optional: If any individual checkbox is unchecked, uncheck the checkAll checkbox
		$(document).on('change', '.rowCheckbox', function () {
			if (!$('.rowCheckbox:checked').length) {
				$('.checkAll').prop('checked', false);
			} else if ($('.rowCheckbox:checked').length === $('.rowCheckbox').length) {
				$('.checkAll').prop('checked', true);
			}
		});
	});

	function model_status(thisStatus) {
        var model_id = $(thisStatus).attr("rel");
        status = thisStatus.checked == true ? 'Enable' : 'Disable';
        var csrf_token = '<?= $this->security->get_csrf_hash(); ?>';
        $.ajax({
            type: 'POST',
            url: site_url + 'admin/reason_master/ReasonMasterController/modelStatusChange',
            data: {
                status: status,
                id: model_id,
                'csrf_token': csrf_token
            },
            success: function(data) {}
        });

    }

	// 
	// $('#sample_1').dataTable({
	// 	order: [],
	// 	dom: 'Bfrtip',
	// 	buttons: [
	// 		'excel'
	// 	],
	//    	initComplete: function(){
	//       	$("div.dt-buttons").append('<a href="<?=site_url('admin/model/qr/pdf');?>" class="btn btn-blueButton">QR Code PDF</a>');           
	//    	},       

	// 	"drawCallback": function(settings) {
	// 		$(".company_status_change").bootstrapSwitch();
	// 	},
	// 	aoColumnDefs: [{
	// 		bSortable: false,
	// 		aTargets: [-1]
	// 	}]
	// });
	$('#sample_2').dataTable({
		"paging": false,
		"ordering": false,
		"info": false,
		"searching": false
	});
	$(".resource_id").select2({
		placeholder: "Select Resource"
	});
	var j = 0;
	$(".addNewRow").on("click", function() {
		j++;
		// <td><input type="number" class="form-control m-input" name="ict_frequency[]" min="0" value="" placeholder="No. of Active Cavities" required /></td>
		var rowHtml = '<tr><td style="width:20%;"><select class="form-control m-input m-select2 resource_id" id="" name="resource_id[' + j + '][]" multiple required ><option value="">Select Resource</option><?php if (!empty($resource_list)) : ?><?php foreach ($resource_list as $key => $rrow) : ?><option value="<?= $rrow->location_id; ?>"><?= $rrow->location_name; ?></option><?php endforeach; ?><?php endif; ?></select></td><td><input type="hidden" value="" name="id[]"><div class="form-group"><input type="text" class="form-control m-input" value="" name="mould_name[]"    placeholder="Model Name" required /></div></td><td><input type="text" class="form-control m-input" name="sap_code[]"  value=""   placeholder="FG/SAP Code" required /></td><td><input type="number" class="form-control m-input" name="no_of_cavities[]" min="1"  value="1"   placeholder="No. Of Cavities" required /></td><td><input type="number" class="form-control m-input" name="active_cavities[]" step="0.01" min="0" value=""    placeholder="No. of Active Cavities" required /></td><td><input type="number" class="form-control m-input" name="cavity_weight[]" value=""    placeholder="Cavity Weight (In Gram)" required /></td><td><input type="number" class="form-control m-input" name="energy_multipler[]" value="" placeholder="Energy Multiplier" required /></td><td><input type="number" class="form-control m-input" name="ideal_cycle_time[]" min="1" value="1" placeholder="Ideal Cycle Time" required /></td><td><input type="file" accept="image/*" class="form-control m-input"  name="model_image[]"></td><td><i style="float: left;cursor: pointer;" class="fa fa-close ml-3 unitkpideleterow" data-id="" data-rel="checkboxOptionTable"></i></td></tr>';
		$("#sample_2").append(rowHtml);
		$(".resource_id").select2({
			placeholder: "Select Resource"
		});
		// var rowHtml = '<div class="row col-md-12" id="rowId_'+j+'" ><div class="col-md-3"><div class="form-group"><input type="hidden" value="" name="id[]"><input type="text" class="form-control m-input" name="mould_name[]"    placeholder="Model Name"/></div></div><div class="col-md-2"><div class="form-group"><input type="number" class="form-control m-input" min="1" name="no_of_cavities[]"    placeholder="No. Of Cavities"/></div></div><div class="col-md-2"><div class="form-group"><input type="number" class="form-control m-input" min="1" name="active_cavities[]"    placeholder="No. of Active Cavities"/></div></div><div class="col-md-3"><div class="form-group" style="display: flex;" ><input type="number" class="form-control m-input" min="1" name="ideal_cycle_time[]"    placeholder="Ideal Cycle Time"/></div></div><div class="col-md-2"><div class="form-group" style="display: flex;"><input type="number" class="form-control m-input" name="ict_frequency[]" min="0" value="0" placeholder="No. of Active Cavities"/><i style="float: left;cursor: pointer;" class="fa fa-close mt-3 ml-3 unitkpideleterow" data-id="" data-rel="checkboxOptionTable" onclick="functionDeleteRow('+j+')" ></i></div></div></div>';
		// $(".boxList").append(rowHtml);
	});
	$("#sample_2").on('click', '.unitkpideleterow', function() {
		var id = $(this).attr("data-id");
		if (typeof id != 'undefined' && id != '') {
			var confirm_action = confirm("Are you sure to delete!");
			if (confirm_action == true) {
				$(this).parent().parent().remove();
				delete_mould(id);
			} else {
				return false;
			}
		} else {
			$(this).parent().parent().remove();
		}
	});

	function delete_mould(id) {
		var url = site_url + "admin/model/add";
		$.ajax({
			type: 'get',
			url: site_url + "admin/settings/digital_twin/DigitaltwinController/deletemould/" + id,
			data: {
				id: id
			},
			success: function(data) {
				window.location.replace(url);
			}
		});
	}

	function functionDeleteRow(deleteId = "1") {
		var id = $(this).attr("data-id");
		var divRow = "#rowId_" + deleteId;
		if (typeof id != 'undefined' && id != '') {
			var confirm_action = confirm("Are you sure to delete!");
			if (confirm_action == true) {
				$(divRow).remove();
				return true;
			} else {
				return false;
			}
		} else {
			$(divRow).remove();
		}
	}
</script>


<script src="<?= site_url(); ?>assets/demo/demo3/custom/components/forms/widgets/bootstrap-switch.js" type="text/javascript"></script>