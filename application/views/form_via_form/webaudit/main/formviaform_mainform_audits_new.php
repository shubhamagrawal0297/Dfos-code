<?php $this->load->view("layout/header"); ?>
<style type="text/css">
	.AuditView {
		background: white;
		padding: 16px;
		border-radius: 14px;
		margin-bottom: 15px;
	}

	.AuditView>p {
		font-size: 13px;
	}

	.Approved {
		background: green;
		color: white;
	}

	.Rejected {
		background: red;
		color: white;
	}

	.Pending {
		background: orange;
		color: black;
	}

	.line-connect {
		width: 5%;
		text-align: center;
		font-size: 30px;
		border-top: 3px dotted #7d7c7c;
		float: left;
		margin: 6% 2% 0 2%;
		/*height: 32px;*/
	}

	.line-connect:last-child {
		display: none;
	}

	.subFormBtn {
		color: #fff !important;
	}


	.subforminfo {
		float: right;
		font-size: 18px;
		cursor: pointer;
	}

	.subcircle {
		font-size: 25px;
	}

	.nav-item>.active {
		background: none;
		border-radius: 0;
	}

	.nav-item {
		border: 1px solid black;
	}

	#sample_1 tbody td {
		white-space: pre-line !important;
	}
</style>
<div class="m-content">
	<div style="display: block;text-align: right;">
		<a href="<?= site_url(); ?>admin/web/formviaform/main/formlist" class="btn btn-primary" style="margin-bottom: 10px;text-align: right;">My Forms</a>
	</div>
	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__head">
			<div class="m-portlet__head-caption">
				<div class="m-portlet__head-title" style="float: left;">
					<h3 class="m-portlet__head-text">
						Audits
					</h3>
				</div>

				<div class="float-right mt-3">
					<a type="button" class="btn btn-primary" href="<?=site_url('admin/web/formviaform/main/auditedforms')?>">Switch To New Screen</a>

				</div>
			</div>
		</div>
		<div class="m-portlet__body">
			<ul class="nav nav-pills nav-fill" role="tablist">
				<li class="nav-item">
					<a href="<?= site_url(); ?>admin/web/formviaform/main/auditedform/list" class="nav-link <?= !$is_draft ? 'active' : ''; ?>">
						My Submissions
					</a>
				</li>
				<li class="nav-item">
					<a href="<?= site_url(); ?>admin/web/formviaform/main/auditedform/list?is_draft=1" class="nav-link <?= $is_draft ? 'active' : ''; ?>">
						My Draft
					</a>
				</li>
			</ul>
			<div class="tab-content">
				<table id="sample_1" class="table-responsive table-bordered display nowrap" style="width:100%">
					<thead>
						<tr>
							<th>ID</th>
							<th>View Details</th>
							<th>Submission Date</th>
							<th>Proxy Date</th>
							<th>Form Name</th>
							<th>Area</th>
							<th>Resource Name</th>
							<th>SKU Name</th>
							<th>Submitted By</th>
							<th>Answer</th>
							<th>QR</th>
							<!-- <th>QRcode</th> -->
							<th>Score (Actual / Maximum)</th>
							<th>Submission Duration</th>
							<th>Status</th>
							<th>Clone</th>
						</tr>
					</thead>
				</table>
			</div>
		</div>
	</div>
</div>

<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view("layout/DatatableJsCss"); ?>
<script type="text/javascript">
	function checkAlreadyRequest() {
		if (dataTable != undefined) {
			dataTable.settings()[0].jqXHR.abort();
		}
	}
	var dataTable = $('#sample_1').DataTable({
		order: [],
		dom: 'lBfrtip',
		buttons: [
			'excel'
		],
		pageLength: 10,
		"lengthMenu": [10, 50, 100, 200, 500, 1000],
		"bSort": false,
		"lengthChange": false,
		//"searching": false,
		'processing': true,
		'serverSide': true,
		"ordering": false,
		'serverMethod': 'post',
		'ajax': {
			"beforeSend": function(xhr) {
				checkAlreadyRequest();
			},
			'url': site_url + 'admin/form_via_form/webaudit/FormViaFormWebController/auditsListNewFilter',
			'data': {
				"is_draft": <?= $is_draft; ?>
			},
		},
		'deferRender': true,
		'columns': [{
				data: '',
				render: function(data, type, detail, meta) {
					var html_action = '';
					let is_draft = `<?= $is_draft; ?>`;
					if (is_draft == 1) {
						html_action += `<a href="${site_url}admin/web/formviaform/main/section/${detail.fvf_main_form_id}?fvf_main_audit_id=${detail.fvf_main_audit_id}&linked_mainaudit_id=${detail.linked_mainaudit_id}" onclick="return openAuditDetail(event,${detail.fvf_main_audit_id})" class="btn btn-light-primary font-weight-bold">${detail.fvf_main_audit_id}</a>`;
					} else {
						// #18Mar2024 vipin
						// html_action += `<a href="${site_url}admin/web/formviaform/main/auditedform/detail/${detail.fvf_main_audit_id}" onclick="return openAuditDetail(event,${detail.fvf_main_audit_id})" class="btn btn-light-primary font-weight-bold">${detail.fvf_main_audit_id}</a>`;
						html_action += `<a href="${site_url}admin/web/formviaform/main/auditedform/detail/new/${detail.fvf_main_audit_id}" onclick="return openAuditDetail(event,${detail.fvf_main_audit_id})" class="btn btn-light-primary btn-secondary font-weight-bold">view</a>`;
					}
					return html_action;
				},
			},
			{
				data: '',
				render: function(data, type, detail, meta) {
					var html_action = '';
					html_action += `<a href="${site_url}admin/web/formviaform/main/auditedform/detail/new/${detail.fvf_main_audit_id}" onclick="return openAuditDetail(event,${detail.fvf_main_audit_id})" class="btn btn-light-primary btn-secondary font-weight-bold">view</a>`;
					return html_action;
				},
			},
			{
				data: '',
				render: function(data, type, detail, meta) {
					var formattedDate = moment(detail.created_at).format('DD/MM/YYYY HH:mm:ss');
					return formattedDate;
				},
			},
			{
				data: '',
				render: function(data, type, detail, meta) {
					var formattedDate = moment(detail.proxy_date).format('DD/MM/YYYY');
					return formattedDate;
				},
			},
			{
				data: 'fvf_main_form_name'
			},
			{
				data: 'area_name'
			},
			{
				data: 'resource_name'
			},
			{
				data: 'sku_name'
			},
			{
				data: 'audited_by'
			},
			{
				data: 'answer'
			},
			{
				data: '',
				render: function(data, type, detail, meta) {
					let html_action = '';
					if (detail.auditQRcode != '') {
						html_action += `<a href="<?= site_url() ?>admin/formviaform/dynamic-qr/${detail.fvf_main_audit_id}" target="_self" > <img src="${detail.auditQRcode}" style="width: 40px;"></a>`;
					}
					return html_action;
				}
			},
			// {
			// 	data: '',
			// 	render: function(data, type, detail, meta) {
			// 		let html_action = '';
			// 		if (detail.auditQRcode != '') {
			// 			html_action += `<a href="${detail.auditQRcode}" target="_blank" rel="noopener noreferrer" > <img src="${detail.auditQRcode}" style="width: 40px;"></a>`;
			// 		}
			// 		return html_action;
			// 	}
			// },
			{
				data: 'actual_max_score'
			},
			{
				data: 'audit_duration'
			},
			{
				data: '',
				render: function(data, type, detail, meta) {
					let html_action = '<div class="audit-status-icon">';
					if (detail.is_pending_ext_form == 1) {
						html_action += `<i class="fa fa fa-circle ml-2" style="font-size:1.5rem;color: yellow;"></i>`;
					}
					html_action += `</div>`;
					return html_action;
				}
			},
			{
				data: '',
				render: function(data, type, detail, meta) {
					let html_action = '';
					if (detail.is_clone_icon == 1) {
						html_action += `<a href="${site_url}admin/web/formviaform/main/audit-clone/${detail.fvf_main_audit_id}/${detail.fvf_main_form_id}" onclick="return confirm('Are you sure want to clone?')" class="btn btn-light-primary font-weight-bold">
                			<i class="fa fa-clone" style="cursor:pointer;font-size: 20px;"></i>
                		</a>`;
					}
					return html_action;
				}
			}
		],
		rowCallback: function(row, data, index) {
			var process_cate_auditcolor = data.process_cate_auditcolor;
			if (process_cate_auditcolor) {
				$(row).css('background', process_cate_auditcolor);
			}
		},
		createdRow: function(row, data, dataIndex) {
			var activityId = data.fvf_main_audit_id;
			$(row).attr('data-audit-id', activityId);
		}
	});

	/*@kiran@29082023 - Status update bg*/
	let isdraft = `<?= $is_draft; ?>`;
	var abortController = new AbortController();
	var statusData = false;
	let last_audit_id_new = `<?= $this->session->userdata("last_auditid"); ?>`;
	if (isdraft != 1) {
		dataTable.column(1).visible(false);
		/*if(last_audit_id_new){
	        const waitForIFstatusData = setInterval(function() {
                clearInterval(waitForIFstatusData);
                fetchAuditStatus(0);
	        }, 4000);
		}else{
			fetchAuditStatus(0);
		}*/
		async function fetchAuditStatus(offset) {
			statusData = false;
			try {
				let module_id = `<?= $this->session->userdata("is_user_logged_in")['module_id']; ?>`;
				let user_id = `<?= $this->session->userdata("is_user_logged_in")['USER_ID']; ?>`;
				const response = await fetch(`${site_url}api/v2/formviaform/main-form/audit-status-data?user_id=${user_id}&module_id=${module_id}&offset=${offset}&is_newflow=1`, {
					signal: abortController.signal
				});
				const data = await response.json();
				statusData = data.Root;
			} catch (error) {
				console.error("Error fetching audit status:", error);
			}
		}

		function updateStatusUi() {
			if (!statusData) return false;
			const auditRows = $("#sample_1 tbody tr");
			for (const row of auditRows) {
				const auditId = $(row).data("audit-id");
				let auditStatusData = statusData.find(x => x.fvf_main_audit_id == auditId);
				if (auditStatusData && auditStatusData.is_pending_ext_form == 1) {
					$(row).find(".audit-status-icon").html(`<i class="fa fa fa-circle ml-2" style="font-size:1.5rem;color: yellow;"></i>`);
				} else {
					$(row).find(".audit-status-icon").html('-');
				}
				if (auditStatusData && auditStatusData.process_cate_auditcolor) {
					$(row).css('background', auditStatusData.process_cate_auditcolor);
				}
			}
			statusData = false;
		}

		function openAuditDetail(event, id) {
			abortController.abort();
			return true;
		}
		dataTable.on('draw.dt', function() {
			const info = dataTable.page.info();
			const offset = info.start;

			if (last_audit_id_new) {
				const waitForIFstatusData = setInterval(function() {
					clearInterval(waitForIFstatusData);
					fetchAuditStatus(offset);
				}, 4000);
			} else {
				fetchAuditStatus(offset);
			}

			if (statusData) {
				updateStatusUi();
			} else {
				const waitForStatusData = setInterval(function() {
					if (statusData) {
						clearInterval(waitForStatusData);
						updateStatusUi();
					}
				}, 100);
			}
		});
		/*dataTable.on('page', function() {
			const info = dataTable.page.info();
        	const offset = info.start;
        	fetchAuditStatus(offset);
	        if (statusData) {
		        updateStatusUi();
		    } else {
		        const waitForStatusData = setInterval(function() {
		            if (statusData) {
		                clearInterval(waitForStatusData);
		                updateStatusUi();
		            }
		        }, 100);
		    }
	    });*/
	}
	/*end*/
</script>

<?php $this->load->view('form_via_form/webaudit/main/formviaform_ifblock_status_apicall'); ?>