<!-- #@bhavesh@08022026#Audit Approval Table View -->
<?php $this->load->view("layout/header"); ?>
<style>
    /* Remove underline on hover for anchor tags */
    a:hover {
        text-decoration: none;
    }
	pre {
        font-family: inherit;
		font-size: inherit;
		color:inherit;
		margin-bottom:0px;
    }
	/* @mitesh@10062025#Activity_List_Image_Preview */
	strong,b{
		color: #000000bd;
	}
</style>
<style>
    /* Table container to allow scrolling */
    .table-container {
        overflow-y: auto;
        height: 70vh; /* 100% of the viewport height */
        position: relative;
		width: 100%;
    }

    /* Table with fixed header */
    .table thead th {
        position: sticky;
        top: 0;
        background-color: #fff; /* White background for the header */
        z-index: 10; /* Ensures the header is on top of the body */
		font-weight: bold;
    }

    /* Optional: Add borders and padding for better styling */
    .table th, .table td {
        padding: 10px;
        text-align: left;
        border: 1px solid #ddd;
    }

    .table thead {
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1); /* Optional: Add shadow to make header stand out */
    }

	.switch-tabs{
		padding: 0px;
		margin-bottom: 10px;
	}

	.table td {
		max-width: 400px;  /* Adjust as needed */
		overflow: hidden;
		text-overflow: ellipsis; /* Adds "..." when the content overflows */
		white-space: nowrap;  /* Prevents text from wrapping */
	}

	.pending{
		border-radius: 3px;
		border-top: none !important;
		border-bottom: 3px solid #ffc107;
		padding: 3px;
		/* background-color: #ffc107; */
	}
	.completed{
		border-radius: 3px;
		border-top: none !important;
		border-bottom: 3px solid #28a745;
		padding: 3px;
	}
</style>

<div class="m-content">
    <?php $this->load->view("layout/flash_messages"); ?>
	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__head">
			<div class="m-portlet__head-caption">
				<div class="m-portlet__head-title float-left">
					<h3 class="m-portlet__head-text">
						Task To Me
					</h3>
				</div>
				<div class="float-right mt-3">
					<!-- start@mitesh@28042025#filter_btn_ttm -->
					<?php
					$filterBtnClass = "filter-btn-selected";
					$isRejected = false;
					$isPending = true;
					$isCompleted = false;
					if(isset($_GET["filter_status"]))
					{
						if($_GET["filter_status"] == "2")
						{
							$isPending = false;
							$isCompleted = true;
							$isRejected = false;
						}
						else if($_GET["filter_status"] == "3")
						{
							$isPending = false;
							$isCompleted = false;
							$isRejected = true;
						}
					}
					?>
					<button type="button" data-value="1" class="filter-btn btn btn-warning <?=$isPending?$filterBtnClass:''?>">Pending</button>
					<button type="button" data-value="2" class="filter-btn btn btn-success <?=$isCompleted?$filterBtnClass:''?>">Approved</button>
					<button type="button" data-value="3" class="filter-btn btn btn-danger <?=$$isRejected?$filterBtnClass:''?>">Rejected</button>

					<!-- end@mitesh@28042025#filter_btn_ttm -->
					<button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal">Filter</button>
					<a href="<?= site_url() ?>admin/web/formviaform/tasktome/approval/audit-list" type="button" class="btn btn-primary" id="clear_filter" style="display: none;">Clear Filter</a>
				</div>
			</div>
		</div>
		<div class="m-portlet__body">
			<?php $this->load->view("form_via_form/webaudit/tasktome/task_to_me_header", ['activebtn' => $activebtn]); ?>

			<div class="row audit_approval_list" style="width:100%">
				<?php
				$this->load->view('form_via_form/webaudit/tasktome/task_to_me_audit_approval_list_data_table_view', [
					'approvals' => $approvals
				]);
				?>
			</div>
			<div class="dt-more-container mt-2">
				<center><button class="loadMore btn btn-primary" style="<?= (!$is_more_data) ? 'display:none;' : '' ?>" onclick='formList()' rel=<?= $offset ?>>Load More</button></center>
			</div>
		</div>
	</div>
</div>

<?php $this->load->view("layout/footer"); ?>

<!-- Filter Modal -->
<!-- @mitesh@28042025#filter_btn_ttm - Add modal view below footer  -->
<?php $this->load->view('form_via_form/webaudit/tasktome/task_to_me_filter_modal', ['showAnserFilter' => false, 'showResourceFilter' => true, 'showAuditStatus' => true]); ?>
<!-- /.Filter Modal -->

<script>
	$(function() {
		<?php
		if (isset($_GET['clearfilter']) && $_GET['clearfilter'] == 1) {
		?>
			$('#clear_filter').show(); //If clearfilter exist in query string then show clear filter button -@mitesh-11062024
		<?php
		}
		?>
	});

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
			document.querySelector('.audit_approval_list').innerHTML = '';
		}

		//FilterData
		var formDataArray = $('#filter').serializeArray();
		var formDataObject = {};
		$.each(formDataArray, function(index, item) {
			formDataObject[item.name] = item.value;
		});
		//FilterData

		// Append query string @mitesh-04062024
		var queryString = $.param(formDataObject);
		var newUrl = window.location.origin + window.location.pathname + '?' + queryString;
		// Update the Browser URL
		window.history.pushState({
			path: newUrl
		}, '', newUrl);
		//End-@mitesh-04062024 - Bind filter data in URL

		// $('.loadMore').hide();
		xhr = $.ajax({
			type: 'POST',
			url: site_url + 'admin/form_via_form/webaudit/v3web/FormWebTaskToMeController/auditApprovalsListFilter',
			data: {
				offset: offset,
				filter: formDataObject,
				newUrl: newUrl
			},
			success: function(data) {
				// start@mitesh@28042025#filter_btn_ttm
				makeFilterBtnActive();
				// end@mitesh@28042025#filter_btn_ttm

				data = JSON.parse(data);
				document.querySelector('.audit_approval_list').insertAdjacentHTML('beforeend',data.view);//@mitesh-24062024-Bind view that came from api so no need to redneer via javascript
				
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

				// @mitesh@28042025#filter_btn_ttm
				hideClearButton(formDataArray);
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
</script>
<?php
//@mitesh@10062025#Activity_List_Image_Preview
$this->load->view("layout/image_preview");
?>