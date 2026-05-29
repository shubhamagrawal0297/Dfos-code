<!-- #@mitesh@07102025#ActivityScreenTableView -->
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
			
				<div class="float-right mt-3">					
					<a id="switchToTabularView" 
						title="Switch to Normal View"
						href="<?= site_url('admin/web/formviaform/main/auditedforms?is_uiSwitch=1'); ?>" 
						class="btn hidden btn-k-i-transperancy p-0">
						<img width="44" src="<?= site_url('assets/icons/card_view.png'); ?>" alt="Table View">
					</a>	
					
					<!-- //@kiran@17022026#activityworkflowfilter -->
					<?php
					if($activity_type != 2)
					{
						$filterBtnClass = "filter-btn-selected";
						$isPending = false;
						$isCompleted = false;
						$isAll = true;
						if(isset($_GET["filter_status"]) && $_GET["filter_status"] == "2")
						{
							$isPending = false;
							$isCompleted = true;
							$isAll = false;
						}
						elseif(isset($_GET["filter_status"]) && $_GET["filter_status"] == "1")
						{
							$isPending = true;
							$isCompleted = false;
							$isAll = false;
						}
					?>
					<button type="button" data-value="4" class="filter-btn btn btn-info <?=$isAll?$filterBtnClass:''?>">All</button>
					<button type="button" data-value="1" class="filter-btn btn btn-warning <?=$isPending?$filterBtnClass:''?>">Pending</button>
					<button type="button" data-value="2" class="filter-btn btn btn-success <?=$isCompleted?$filterBtnClass:''?>">Completed</button>
					<?php } ?>
					<!-- end@kiran -->

					<button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal">Filter</button>
					<a href="<?=site_url().'admin/web/formviaform/main/auditedforms-table-view';?>" type="button" class="btn btn-primary" id="clear_filter" style="display: none;">Clear Filter</a>

				</div>
			</div>
		</div>
        <div class="m-portlet__body">

		 	<?php $this->load->view("form_via_form/webaudit/activity/activity_list_header",['activebtn'=>$activebtn,'table_view'=>true]); ?>
			<div class="row">
				<?php
					$this->load->view('form_via_form/webaudit/activity/audit_activity_list_table_view_data',[
						'activity_list'=>$activity_list,
						'dynamic_labels'=>$dynamic_labels,
						'activity_type'=>$activity_type
					]);
				?>
			</div>
			<div class="dt-more-container mt-2">
				<center><button class="loadMore btn btn-primary" style="<?=(!$is_more_data)?'display:none;':''?>"  onclick ='formList(<?=$activity_type?>)' rel = <?=$offset?>>Load More</button></center>
			</div>
        </div>
    </div>
</div>

<!-- Modal -->
<!-- <div class="modal fade bd-example-modal-lg" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  	<div class="modal-dialog modal-lg" role="document">
    	<div class="modal-content">
      	<div class="modal-header">
        	<h5 class="modal-title" id="exampleModalLabel">Filter</h5>
        	<button type="button" class="close" data-dismiss="modal" aria-label="Close">
          		<span aria-hidden="true">&times;</span>
        	</button>
      	</div>
      	<div class="modal-body">
	  		<form id='filter'>

				<div class="form-group row">
					<label class="col-sm-3 col-form-label">CheckSheet Name</label>
					<div class="col-sm-9">
						<input type="text" name="checksheet_name" class="form-control" placeholder="CheckSheet Name">
					</div>
				</div>

				<div class="form-group row">
					<label class="col-sm-3 col-form-label">Ticket No.</label>
					<div class="col-sm-9">
						<input type="text" name="ticket_no" class="form-control" placeholder="Ticket No.">
					</div>
				</div>

				<div class="form-group row">
					<label class="col-sm-3 col-form-label"><?= isset($dynamic_labels->main_form_answer) ? $dynamic_labels->main_form_answer : 'Main Form Answer' ?></label>
					<div class="col-sm-9">
						<input type="text" name="main_answer" class="form-control" placeholder="<?= isset($dynamic_labels->main_form_answer) ? $dynamic_labels->main_form_answer : 'Main Form Answer' ?>">
					</div>
				</div>

				<div class="form-group row">
					<label class="col-sm-3 col-form-label">Auditor Name</label>
					<div class="col-sm-9">
						<input type="text" name="auditor_name" class="form-control" placeholder="Auditor Name">
					</div>
				</div>

				<div class="form-group row">
					<label class="col-sm-3 col-form-label">Resource Name</label>
					<div class="col-sm-9">
						<input type="text" name="resource_name" class="form-control" placeholder="Resource Name">
					</div>
				</div>

				<div class="form-group row">
					<label class="col-sm-3 col-form-label">Unique No</label>
					<div class="col-sm-9">
						<input type="text" name="unique_no" class="form-control" placeholder="Unique No">
					</div>
				</div>
			</form>
      </div>
      <div class="modal-footer">
        <button type="button" onclick="searchFilter('<?=$activity_type?>')" class="btn btn-primary">Search</button>
      </div>
    </div>
  </div>
</div> -->

<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view('form_via_form/webaudit/tasktome/task_to_me_filter_modal',['is_allfilter'=>true,'showAnserFilter'=>true,'showResourceFilter'=>true,'dynamic_labels'=>$dynamic_labels]); ?>

<script>

	$(function(){
		<?php
		if(isset($_GET['clearfilter']) && $_GET['clearfilter'] == 1)
		{
			?>
			$('#clear_filter').show();//If clearfilter exist in query string then show clear filter button -@mitesh-11062024
			<?php
		}
		?>
	});
	var dynamicLabel = JSON.parse('<?=json_encode($dynamic_labels); ?>');
	function searchFilter(activityType=3){
		var filter_search = $('.search_filter').val();//$('.search_filter').checked();
		if(filter_search != undefined || filter_search != ''){
			var offset = 0;
		}
		$('.loadMore').attr('rel',0)
		formList(activityType);
	}
	
	var xhr;
	function formList(activity_type){
		if (xhr && xhr.readyState !== 4) {
			// If so, abort it
			xhr.abort();
		}
		var filter_status = $('.search_filter').val();
		var offset = $('.loadMore').attr('rel');
		if(offset == 0){
			document.querySelector('.activity_list_data').innerHTML = '';
		}

		//@mitesh-04062024 - Bind filter data in URL
		var formDataArray = $('#filter').serializeArray();
		var formDataObject = {};
		$.each(formDataArray, function(index, item) {
            formDataObject[item.name] = item.value;
        });

		// Append query string @mitesh-04062024
		var queryString = $.param(formDataObject);
		var newUrl = window.location.origin + window.location.pathname + '?' + queryString;
		// Update the Browser URL
		window.history.pushState({ path: newUrl }, '', newUrl);
		//End-@mitesh-04062024 - Bind filter data in URL

		xhr =  $.ajax({
			type: 'POST',
			url: site_url+'admin/form_via_form/webaudit/v3web/FormWebActivityController/activityListFilter',
			data:{offset:offset,activity_type:activity_type,filter:formDataObject,newUrl:newUrl,tableView:true},   
			success:function(data){

				// start@mitesh@28042025#filter_btn_ttm
				makeFilterBtnActive();
				// end@mitesh@28042025#filter_btn_ttm

				data = JSON.parse(data);
				document.querySelector('.activity_list_data').insertAdjacentHTML('beforeend',data.view);//@mitesh-24062024-Bind view that came from api so no need to redneer via javascript

				if(activity_type == 1 || activity_type == 3){
					cloneAudit();//Bind audit clone event @mitesh@26072024
				}else if(activity_type == 2){
					deleteDraft();//Bind delete draft event @mitesh@25072024
				}
				
				$('.loadMore').attr('rel',data.offset);
				if(!data.is_more_data){
					$('.loadMore').hide()
				}
				else
				{
					$('.loadMore').show()
				}

				if(formDataObject)
				{
					$('#clear_filter').show();
				}
				$('#exampleModal').modal('hide');

				// @mitesh@28042025#filter_btn_ttm
				hideClearButton(formDataArray);

				// Scroll to the bottom of the container after appending new data
				var container = $('.table-container'); // Target the container with the list of activities
				container.scrollTop(container[0].scrollHeight); // Scroll to the bottom
			}
		});

	}

	window.addEventListener('pageshow', function() {
		if (event.persisted || (window.performance && window.performance.navigation.type == 2)) {
            var filter_status = $('.search_filter').val();
            if(filter_status == 2){
                searchFilter();
				$('.search_filter').val(filter_status).trigger('change');
            }
        }
	});
	
	<?php
	if($activity_type == 1 || $activity_type == 3)
	{
		?>
		function cloneAudit()
		{
			$('.clone-icon-btn').unbind('click');
			$('.clone-icon-btn').on('click', function(e) {
				e.stopPropagation(); // Prevent the click event from propagating to the parent div
				//window.open($(this).attr("href"), '_blank');
			});
		}
		$(function(){
			cloneAudit();
		});
		<?php
	}
	else if($activity_type == 2)
	{
	?>
		function deleteDraft()
		{
			$('.delete-draft-btn').unbind('click');
			$('.delete-draft-btn').on('click', function(e) {
				e.stopPropagation(); // Prevent the click event from propagating to the parent div
				let auditId = $(this).data('audit-id');
				Swal.fire({
					title: 'Are you sure you want to delete this draft?',
					icon: 'danger',
					showCancelButton: true,
					confirmButtonText: 'Yes, Delete it',
					cancelButtonText: 'No, Keep the Draft',
					allowOutsideClick: false,  // This prevents closing the modal on outside click
					}).then((result) => {
						if (result.isConfirmed) {
							window.location.href=`<?=site_url();?>admin/web/formviaform/main/delete_draft/${auditId}?table_view=1`;
						}
					});
			});
		}
		$(function(){
				deleteDraft();
		});
	<?php
	}
	?>
</script>
<script>
    // Check if the current URL has '?is_draft=1'
    if (window.location.search.indexOf('is_draft=1') !== -1) {
        // Get the existing href of the link
        var url = document.getElementById('switchToTabularView').href;
        
        // If URL already has query parameters, append with '&is_draft=1'
        // Otherwise, append with '?is_draft=1'
        if (url.indexOf('?') !== -1) {
            document.getElementById('switchToTabularView').href = url + '&is_draft=1';
        } else {
            document.getElementById('switchToTabularView').href = url + '?is_draft=1';
        }
    }
</script>
<!-- Added by @mitesh@24072024 -->
<script src="<?=site_url();?>assets/externaljscss/gui-flow/sweetalert2@9.js"></script> 
<?php
//@mitesh@10062025#Activity_List_Image_Preview
$this->load->view("layout/image_preview");
?>