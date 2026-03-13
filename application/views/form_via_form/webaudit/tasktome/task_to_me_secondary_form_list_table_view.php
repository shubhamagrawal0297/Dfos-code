<!-- @mitesh@09012026#secondaryformtabularview -->
<?php $this->load->view("layout/header"); ?>
<style>
    .table-ncaudit-list thead th:nth-child(1),
    .table-ncaudit-list tbody td:nth-child(1) {
        width: 300px !important; /* Adjust width as needed */
        min-width: 300px !important;
        max-width: 300px !important;
        word-wrap: break-word;
        white-space: normal !important;
    }
</style>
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
		vertical-align: bottom;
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

	.row.secondary_form_list{
		padding:15px;
	}
</style>
<div class="m-content">
	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__head">
			<div class="m-portlet__head-caption">
				<div class="m-portlet__head-title float-left">
					<h3 class="m-portlet__head-text">
                        <a href="<?=site_url().'admin/web/formviaform/main/auditedforms'; ?>" class="btn btn-secondary" style="background: #ccc">BACK</a> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Task To Me
					</h3>
				</div>

				<div class="float-right mt-3">
					<!-- @mitesh@09012026#secondaryformtabularview  -->
					<!-- <a id="switchToTabularView" title="Switch to Normal View" href="<?= site_url('admin/web/formviaform/tasktome/secondary-form-list') . (!empty($_SERVER['QUERY_STRING']) ? '?' . $_SERVER['QUERY_STRING'] : '') ?>" class="btn hidden btn-k-i-transperancy p-0" style="visibility: visible;">
						<img width="44" src="<?=site_url();?>assets/icons/table_view.png" alt="Table View">
					</a> -->
					<a id="switchToTabularView" title="Switch to Normal View" href="<?= site_url('admin/web/formviaform/tasktome/secondary-form-list?is_uiSwitch=1') ?>" class="btn hidden btn-k-i-transperancy p-0" style="visibility: visible;">
						<img width="44" src="<?=site_url();?>assets/icons/card_view.png" alt="Table View">
					</a>
					<!-- end@mitesh@09012026#secondaryformtabularview -->
					 
					<!-- start@mitesh@28042025#filter_btn_ttm -->
					<?php
					$filterBtnClass = "filter-btn-selected";
					$isPending = true;
					$isCompleted = false;
					if(isset($_GET["filter_status"]) && $_GET["filter_status"] == "2")
					{
						$isPending = false;
						$isCompleted = true;
					}
					?>
					<button type="button" data-value="1" class="filter-btn btn btn-warning <?=$isPending?$filterBtnClass:''?>">Pending</button>
					<button type="button" data-value="2" class="filter-btn btn btn-success <?=$isCompleted?$filterBtnClass:''?>">Completed</button>
					<!-- end@mitesh@28042025#filter_btn_ttm -->

					<button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal">Filter</button>
					<a href="<?=site_url()?>admin/web/formviaform/tasktome/secondary-form-list-table-view" type="button" class="btn btn-primary" id="clear_filter" style="display: none;">Clear Filter</a>
				</div>
			</div>
		</div>
        <div class="m-portlet__body">
        <?php $this->load->view("form_via_form/webaudit/tasktome/task_to_me_header",['activebtn'=>$activebtn]); ?>

			<div class="row secondary_form_list"  style="width:100%">
				<?php
					//@mitesh@27062024-Common view for secondary form list in case of normal page load and after appluing ajax call
					$this->load->view('form_via_form/webaudit/tasktome/task_to_me_secondary_form_data_table_view',[
						'secondary_form_list'=>$secondary_form_list
					]);
				?>
			</div>
			<div class="dt-more-container mt-2">
				<center><button class="loadMore btn btn-primary" style="<?=(!$is_more_data)?'display:none;':''?>"  onclick ='formList()' rel = <?=$offset?>>Load More</button></center>
			</div>
        </div>
    </div>
</div>
<?php $this->load->view("layout/footer"); ?>

<!-- Filter Modal -->
 <!-- @mitesh@28042025#filter_btn_ttm - Add modal view below footer  -->
<?php $this->load->view('form_via_form/webaudit/tasktome/task_to_me_filter_modal',['showAnserFilter'=>true,'showResourceFilter'=>true]); ?>
<!-- /.Filter Modal -->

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
	function searchFilter(){
		var filter_search = $('.search_filter').val();//$('.search_filter').checked();
		if(filter_search != undefined || filter_search != ''){
			var offset = 0;
		}
		$('.loadMore').attr('rel',0)
		formList();
	}

	var xhr;
	function formList(){
		if (xhr && xhr.readyState !== 4) {
			// If so, abort it
			xhr.abort();
		}
		var filter_status = $('.search_filter').val();
		var offset = $('.loadMore').attr('rel');
		if(offset == 0){
			$(".activity_list_data").html("");
		}

		//FilterData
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
		//FilterData

		$('.loadMore').hide();
		xhr =  $.ajax({
			type: 'POST',
			url: site_url+'admin/form_via_form/webaudit/v3web/FormWebTaskToMeController/secondaryFormTaskListFilter',
			data:{offset:offset,filter:formDataObject,newUrl:newUrl,tableView:1},   
			success:function(data){
				data = JSON.parse(data)
				if(data.status == 'success')
				{
					$(".secondary_form_list").show();
					// start@mitesh@28042025#filter_btn_ttm
					makeFilterBtnActive();
					// end@mitesh@28042025#filter_btn_ttm
					if(!$('.activity_list_data').length)
					{
						/*
							@mitesh@12032026
							when there is no record initially,
						 	there is empty task_to_me_secondary_form_data_table_view.php this view file 
						 	so reload it once and will get this page and then bind the dynamic data to it
						*/

						window.location.reload();
					}
					$('.activity_list_data').append(data.view);
					$('.loadMore').attr('rel',data.offset);
					if(!data.is_more_data)
					{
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

					// @mitesh@28042025#filter_btn_ttm
					hideClearButton(formDataArray);
				}
				else
				{
					$(".secondary_form_list").show();
				}
				$('#exampleModal').modal('hide');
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

	// $('.search_filter').select2({
	// 	minimumResultsForSearch: Infinity
	// });
</script>

<script>
document.getElementById('switchToTabularView').addEventListener('click', function (e) {
    const baseUrl = this.getAttribute('href');
    const queryString = window.location.search; // gets latest query string
	queryString = ""; //@kiran@11022026#tableviewuisession
    if (queryString) {
        e.preventDefault();
        window.location.href = baseUrl + queryString;
    }
});
</script>

<?php
//@mitesh@10062025#Activity_List_Image_Preview
$this->load->view("layout/image_preview");
?>