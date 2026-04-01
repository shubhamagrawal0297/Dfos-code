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
<div class="m-content">
<?php $this->load->view("layout/flash_messages"); ?>
	<div class="m-portlet m-portlet--mobile" >
		<div class="m-portlet__head">
			<div class="m-portlet__head-caption">
				<?php $this->load->view("form_via_form/webaudit/activity/activity_list_header_new",['activebtn'=>$activebtn,'table_view'=>false,'activity_type'=>$activity_type,'view_type'=>$view_type]); ?>
			</div>
		</div>
        <div class="m-portlet__body">
			<div class="row nc_list">
				<?php
					$this->load->view('form_via_form/webaudit/activity/audit_activity_list_cards',[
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
<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view('form_via_form/webaudit/tasktome/task_to_me_filter_modal',['is_allfilter'=>true,'showAnserFilter'=>true,'showResourceFilter'=>true]); ?>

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
			document.querySelector('.nc_list').innerHTML = '';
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
			data:{offset:offset,activity_type:activity_type,filter:formDataObject,newUrl:newUrl},   
			success:function(data){

				// start@mitesh@28042025#filter_btn_ttm
				makeFilterBtnActive();
				// end@mitesh@28042025#filter_btn_ttm

				data = JSON.parse(data);
				document.querySelector('.nc_list').insertAdjacentHTML('beforeend',data.view);//@mitesh-24062024-Bind view that came from api so no need to redneer via javascript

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
							window.location.href=`<?=site_url();?>admin/web/formviaform/main/delete_draft/${auditId}`;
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
<!-- Added by @mitesh@24072024 -->
<script src="<?=site_url();?>assets/externaljscss/gui-flow/sweetalert2@9.js"></script> 
<?php
//@mitesh@10062025#Activity_List_Image_Preview
$this->load->view("layout/image_preview");
?>