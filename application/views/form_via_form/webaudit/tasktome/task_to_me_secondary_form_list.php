<?php $this->load->view("layout/header"); ?>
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
					<a id="switchToTabularView" title="Switch to Tabular View" href="<?=site_url();?>admin/web/formviaform/tasktome/secondary-form-list-table-view?is_uiSwitch=2" class="btn hidden btn-k-i-transperancy p-0" style="visibility: visible;">
						<img width="44" src="<?=site_url();?>assets/icons/table_view.png" alt="Table View">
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
					<a href="<?=site_url()?>admin/web/formviaform/tasktome/secondary-form-list" type="button" class="btn btn-primary" id="clear_filter" style="display: none;">Clear Filter</a>
				</div>
			</div>
		</div>
        <div class="m-portlet__body">
        <?php $this->load->view("form_via_form/webaudit/tasktome/task_to_me_header",['activebtn'=>$activebtn]); ?>

			<div class="row secondary_form_list"  style="width:100%">
				<?php
					//@mitesh@27062024-Common view for secondary form list in case of normal page load and after appluing ajax call
					$this->load->view('form_via_form/webaudit/tasktome/task_to_me_secondary_form_data',[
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
<?php $this->load->view('form_via_form/webaudit/tasktome/task_to_me_filter_modal',['showAnserFilter'=>true,'showResourceFilter'=>false]); ?>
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
			document.querySelector('.secondary_form_list').innerHTML = '';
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
			data:{offset:offset,filter:formDataObject,newUrl:newUrl},   
			success:function(data){

				// start@mitesh@28042025#filter_btn_ttm
				makeFilterBtnActive();
				// end@mitesh@28042025#filter_btn_ttm

				data = JSON.parse(data)
				document.querySelector('.secondary_form_list').insertAdjacentHTML('beforeend',data.view);//@mitesh-24062024-Bind view that came from api so no need to redneer via javascript
				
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
				$('#exampleModal').modal('hide');

				// @mitesh@28042025#filter_btn_ttm
				hideClearButton(formDataArray);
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