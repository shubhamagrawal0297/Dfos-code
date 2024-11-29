<?php $this->load->view("layout/header"); ?>

<style>
	.active_btn {
		background: #007bff !important;
		color: #fff;
		border-color: #343a40 !important;
	}

	.btn.btn-secondary {
		background: white;
		border-color: #b0b2b7;
		margin-right: 5px;
	}

	label {
		margin-bottom: inherit;
	}

	.btn.active {
		border: 2px solid #000 !important;
	}

	input[type="radio"] {
		display: none;
		/* Hide the default radio button */
	}

	/* @Maulik@12062024 */
	.hidden {
		display: none;
	}

	.dataTables_filter {
		margin-bottom: 5px !important;
	}

	/* input[type="radio"] + label {
    display: inline-block;
    padding: 10px 20px;
    background-color: #ccc;
    border: 1px solid #999;
    cursor: pointer;
    border-radius: 5px;
} */

	input[type="radio"]:checked+label {
		/* background-color: #bbb; Change background color when checked */
		border: 2px solid #000;
	}
</style>
<style>
	a {
		color: inherit;
	}

	.card-title {
		color: black;
	}

	a:hover {
		color: #575962;
	}

	.card:hover {
		/* padding: 10px; */
		box-shadow: 0px 1px 7px -1px black;
		cursor: pointer;
		/* margin-bottom: 15px; */
	}

	.card {
		min-height: 200px
	}

	.pending {
		border-top: 3px solid #ffc107;
	}

	.completed {
		border-top: 3px solid #28a745;
	}

	.disable {
		border-top: 3px solid #777;
	}

	.modal-header .close {
		cursor: pointer;
	}
</style>
<div class="m-content">
	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__head">
			<div class="m-portlet__head-caption">
				<div class="float-left mt-3 mr-3">
					<?php
					//@mitesh-14062024-Tasktome filter and and on click of card redirect it to applied filter when click on back button
					$this->load->helper('custom');//Load the custom helper
					// Get the previous URL from the cookie
					$backUrl = get_ttm_previous_url_cookie();
					// Check if the cookie exists and set a default value if it doesn't
					if (!$backUrl) {
						$backUrl = site_url().'admin/web/formviaform/tasktome/nc-audit-list'; 
					}
					?>
					<a type="button" class="btn btn-secondary" href="<?= $backUrl ?>">Back</a>
				</div>
				<div class="m-portlet__head-title float-left">
					<h3 class="m-portlet__head-text">
						NC Audit List Details
					</h3>
				</div>
				<div class="float-right mt-3 mr-3">
					<!-- <a type="button" class="btn btn-primary text-white" id="table_view" href="<?= site_url(); ?>admin/web/formviaform/tasktome/nc-audit-list-detail/<?= $audit_id ?>?screen=tabular_view">Switch to Table View</a> -->
					<a type="button" class="btn btn-primary text-white" id="table_view">Switch to Tabular View</a>
				</div>

			</div>
		</div>
		<div class="m-portlet__body">
			<div id="origional-view" style="<?= ($screen === 'tabular_view') ? 'display:none;' : '' ?>">
				<div class="row nc_list">
					<?php foreach ($nc_list as $data) { ?>
						<div class="col-md-6 mt-2 ">
							<a href="<?= site_url(); ?>admin/web/formviaform/tasktome/nc-detail?audit_id=<?= $data->audit_id ?>&nc_id=<?= $data->answer_id ?>&screen=nc-audit-list-detail" class="card-link">
								<div class="card">
									<div class="card-body <?= ($data->process_cate_auditcolor == '' ? ($data->task_status == '3' ? 'disable' : ($data->task_status == '2' ? 'completed' : 'pending')) : '') ?>" style='<?= ($data->process_cate_auditcolor != "" ? "background-color:$data->process_cate_auditcolor;" : "") ?>'>
										<h4 class="card-title"><?= $data->form_name ?></h4>
										<p class="card-text">
											<?php if ($data->resource_name !== NULL && $data->resource_name !== '') { ?>
												<?= $data->resource_label ?> : <?= $data->resource_name ?><br>
											<?php } ?>
											<?php if ($data->sku_name !== NULL && $data->sku_name !== '') { ?>
												<?= $data->sku_label ?> : <?= $data->sku_name ?><br>
											<?php } ?>

											<?= $dynamic_labels->app_question ?> : <?= $data->question_name ?><br>
											<?php if ($data->answer !== NULL && $data->answer !== '') { ?>
												<?= $dynamic_labels->app_answer ?> : <?= $data->answer ?><br>
											<?php } ?>

											<?php if (isset($dynamic_labels->submitted_by_list)) { ?>
												<?= $dynamic_labels->submitted_by_list ?> : <?= $data->audited_by ?> <br>
											<?php } ?>

											<?php if (isset($dynamic_labels->ticket_no_list)) { ?>
												<?= $dynamic_labels->ticket_no_list ?> : <?= $data->audit_id ?> <br>
											<?php } ?>

											<?php if (isset($dynamic_labels->audit_date_list)) { ?>
												<?= $dynamic_labels->audit_date_list ?> : <?= (new DateTime($data->audit_date))->format('d F Y \a\t h:i a') ?>
											<?php } ?>
										</p>
									</div>
								</div>
							</a>
						</div>
					<?php } ?>

					<!-- @kiran@26042024#norecordmsgnewui -->
					<?php if (empty($nc_list)) : ?>
						<div class="col-md-12">
							<p>
							<h4>No record found</h4>
							</p>
						</div>
					<?php endif; ?>

				</div>
				<div class="dt-more-container mt-2">
					<center><button class="loadMore btn btn-primary" style="<?= (!$is_more_data) ? 'display:none;' : '' ?>" onclick='formList()' rel=<?= $offset ?>>Load More</button></center>
				</div>
			</div>

			<div id="tabular-view" style="<?= ($screen === 'tabular_view') ? '' : 'display:none;' ?>">
				<h4 class="card-title"><?= $data->form_name ?></h4>
				<table id="sample_1" class="table-bordered display nowrap dataTable no-footer" style="width: 100%;" role="grid">
					<thead>
						<tr>
							<?php if ($data->resource_name !== NULL && $data->resource_name !== '') { ?>
								<th><?= $data->resource_label ?></th>
							<?php } ?>
							<?php if ($data->sku_name !== NULL && $data->sku_name !== '') { ?>
								<th><?= $data->sku_label ?></th>
							<?php } ?>
							<th><?= $dynamic_labels->app_question ?></th>
							<?php if (isset($dynamic_labels->app_answer) && $dynamic_labels->app_answer !== ''  && $data->answer !== '') { ?>
								<th><?= $dynamic_labels->app_answer ?></th>
							<?php } ?>
							<?php if (isset($dynamic_labels->submitted_by_list) && $dynamic_labels->submitted_by_list !== '') { ?>
								<th><?= $dynamic_labels->submitted_by_list ?></th>
							<?php } ?>
							<?php if (isset($dynamic_labels->ticket_no_list) && $dynamic_labels->ticket_no_list !== '') { ?>
								<th><?= $dynamic_labels->ticket_no_list ?></th>
							<?php } ?>
							<?php if (isset($dynamic_labels->audit_date_list) && $dynamic_labels->audit_date_list !== '') { ?>
								<th><?= $dynamic_labels->audit_date_list ?></th>
							<?php } ?>
						</tr>
					</thead>
					<tbody>
						<?php foreach ($nc_list as $data) : ?>
							<tr style="<?php 
										if ($data->process_cate_auditcolor != "") {
											echo "background-color: $data->process_cate_auditcolor;";
										} else {
											if ($data->task_status == 1) {
												echo "background-color: #ffc107;";
											} elseif ($data->task_status == 2) {
												echo "background-color: #28a745;";
											}
										}
									?>color:black;">
								<?php if ($data->resource_name !== NULL && $data->resource_name !== '') { ?>
									<td><?= $data->resource_name ?></td>
								<?php } ?>
								<?php if ($data->sku_name !== NULL && $data->sku_name !== '') { ?>
									<td><?= $data->sku_name ?></td>
								<?php } ?>
								<td>
									<a href="<?= site_url(); ?>admin/web/formviaform/tasktome/nc-detail?audit_id=<?= $data->audit_id ?>&nc_id=<?= $data->answer_id ?>&screen=<?= ($screen === "tabular_view") ? 'tabular_view' : 'nc-audit-list-detail' ?>" style="color:#283da7;"><?= $data->question_name ?></a>
								</td>
								<?php if (isset($dynamic_labels->app_answer) && $dynamic_labels->app_answer !== ''  && $data->answer !== '') { ?>
									<td><?= $data->answer ?></td>
								<?php } ?>
								<?php if (isset($dynamic_labels->submitted_by_list) && $dynamic_labels->submitted_by_list !== '') { ?>
									<td><?= $data->audited_by ?></td>
								<?php } ?>

								<?php if (isset($dynamic_labels->ticket_no_list) && $dynamic_labels->ticket_no_list !== '') { ?>
									<td><?= $data->audit_id ?></td>
								<?php } ?>

								<?php if (isset($dynamic_labels->audit_date_list) && $dynamic_labels->audit_date_list !== '') { ?>
									<td><?= (new DateTime($data->audit_date))->format('d F Y \a\t h:i a') ?></td>
								<?php } ?>
								<!-- <?php
								// @Maulik@17062024 add status field and color based on task_status
									$statusText = '';
									$backgroundColor = '';

									if ($data->process_cate_auditcolor != "") {
										$backgroundColor = $data->process_cate_auditcolor;
									} else {
										if ($data->task_status == 1) {
											$statusText = 'Pending';
											$backgroundColor = '#ffc107';
										} elseif ($data->task_status == 2) {
											$statusText = 'Completed';
											$backgroundColor = '#28a745';
										}
									}
								?>
									<td style="background-color: <?= $backgroundColor; ?>; color: black;">
										<?= $statusText; ?>
									</td> -->
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			</div>
		</div>
	</div>
</div>

<!-- Filter Modal -->
<?php $this->load->view('form_via_form/webaudit/tasktome/task_to_me_filter_modal', ['showAnserFilter' => false, 'showResourceFilter' => false]); ?>
<!-- /.Filter Modal -->

<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view("layout/DatatableJsCss"); ?>

<script>
	var dynamicLabel = JSON.parse('<?= json_encode($dynamic_labels); ?>');

	function searchFilter() {
		var filter_search = $('.search_filter').val(); //$('.search_filter').checked();
		if (filter_search != undefined || filter_search != '') {
			var offset = 0;
		}
		$('.loadMore').attr('rel', 0)
		formList();
	}

	var xhr;

	function formList() {
		if (xhr && xhr.readyState !== 4) {
			// If so, abort it
			xhr.abort();
		}
		var filter_status = $('.search_filter').val();
		var offset = $('.loadMore').attr('rel');
		if (offset == 0) {
			document.querySelector('.nc_list').innerHTML = '';
		}

		//FilterData
		var formDataArray = $('#filter').serializeArray();
		var formDataObject = {};
		$.each(formDataArray, function(index, item) {
			formDataObject[item.name] = item.value;
		});
		//FilterData

		// $('.loadMore').hide();
		xhr = $.ajax({
			type: 'POST',
			url: site_url + 'admin/form_via_form/webaudit/v3web/FormWebTaskToMeController/ncAuditTaskListDetailFilter',
			data: {
				audit_id: <?= $data->audit_id ?>,
				offset: offset,
				filter: formDataObject
			},
			success: function(data) {
				// console.log(filter_status);
				data = JSON.parse(data);
				if (data.status == 'error') {
					$('.loadMore').hide()
					xhr.abort();
					$('#clear_filter').show();
					$('#exampleModal').modal('hide');
					return;
				}
				data.Root.forEach((value, key) => {

					document.querySelector('.nc_list').insertAdjacentHTML('beforeend',
						`<div class="col-md-6 mt-2">
						<a href="${ site_url }admin/web/formviaform/tasktome/nc-detail?audit_id=${ value.audit_id }&nc_id=${ value.answer_id }&screen=nc-audit-list-detail" class="card-link">
							<div class="card">
								<div class="card-body ${ value.process_cate_auditcolor == '' ? (value.task_status == 3 ? `disable` : (value.task_status == 2 ? `completed` : 'pending')) :'' }" style = "${ value.process_cate_auditcolor != '' ? `background-color:${ value.process_cate_auditcolor }` :''}">
									<h4 class="card-title">${ value.form_name }</h4>
									<p class="card-text">
										${ value.resource_name !== null && value.resource_name !== '' ? `${value.resource_label} : ${value.resource_name}<br>` : '' }
										${ value.sku_name !== null && value.sku_name !== '' ? `${value.sku_label} : ${value.sku_name}<br>` : '' }
										${ dynamicLabel.app_question } : ${ value.question_name }<br>
										${ value.answer !== null && value.answer !== '' ? `${ dynamicLabel.app_answer } : ${value.answer}<br>` : '' }
										${ dynamicLabel.submitted_by_list != undefined ? `${ dynamicLabel.submitted_by_list } : ${ value.audited_by }<br>` : ''}
										${ dynamicLabel.ticket_no_list != undefined ? `${ dynamicLabel.ticket_no_list} : ${ value.audit_id }<br>` : ''}
										
										${ dynamicLabel.audit_date_list != undefined ? `${ dynamicLabel.audit_date_list } : ${ new Date(value.audit_date).toLocaleString('en-NZ', { day: '2-digit', month: 'long', year: 'numeric', hour: 'numeric', minute: 'numeric', hour12: true }) }` :''}
										
									</p>
								</div>
							</div>
						</a>
					</div>`
					);

				});
				console.log(data);
				$('.loadMore').attr('rel', data.offset);
				if (!data.is_more_data) {
					$('.loadMore').hide()
				} else {
					$('.loadMore').show()
				}
				if (formDataObject) {
					$('#clear_filter').show();
				}
				$('#exampleModal').modal('hide');
			}
		});

	}


	window.addEventListener('pageshow', function() {
		if (event.persisted || (window.performance && window.performance.navigation.type == 2)) {
			var filter_status = $('.search_filter').val();
			if (filter_status == 2) {
				searchFilter();
				$('.search_filter').val(filter_status).trigger('change');
			}
		}
	});

	// $('.search_filter').select2({
	// 	minimumResultsForSearch: Infinity
	// });
</script>

<!-- @Maulik@12062024 - Tabular view -->
<script>
	$(document).ready(function() {
		var url = new URL(window.location.href);
		var screenParam = url.searchParams.get('screen');

		// Set the initial button text and href based on the URL parameter
		if (screenParam === 'tabular_view') {
			$('#table_view').text('Switch to Normal View');
			url.searchParams.delete('screen');
			$('#table_view').attr('href', url.toString());
		} else {
			$('#table_view').text('Switch to Tabular View');
			url.searchParams.set('screen', 'tabular_view');
			$('#table_view').attr('href', url.toString());
		}

		// Handle button click event
		$('#table_view').on('click', function(e) {
			e.preventDefault(); // Prevent default link behavior

			var url = new URL(window.location.href);
			var screenParam = url.searchParams.get('screen');
			// Show the loader
			var loader = $('<div class="ajax-loader"></div>').appendTo('body');

			// Toggle the screen parameter
			if (screenParam === 'tabular_view') {
				url.searchParams.delete('screen');
				$('#table_view').text('Switch to Tabular View');
			} else {
				url.searchParams.set('screen', 'tabular_view');
				$('#table_view').text('Switch to Normal View');
			}

			// Update the href attribute and reload the page
			$('#table_view').attr('href', url.toString());
			window.location.href = url.toString();
			$.ajax({
				url: url.toString(),
				type: 'GET',
				success: function(data) {},
				complete: function() {
					// Hide the loader
					loader.remove();
				}
			});
		});

		var dataTable = $('#sample_1').DataTable({
			order: [],
			dom: 'lBfrtip',
			buttons: [],
			pageLength: 10,
			lengthChange: false,
			ordering: false,
		});
	});
</script>