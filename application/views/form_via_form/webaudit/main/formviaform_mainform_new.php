<?php
$user_id = $this->session->userdata("is_user_logged_in")['USER_ID']; 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
?>
<?php $this->load->view("layout/header"); ?>

<?php 
foreach ($form_list as $key => $value_f) {
	if($value_f->fvf_main_form_style == 4)
	{
		$url = site_url().'admin/web/formviaform/main/auditformfields/'.$value_f->fvf_main_form_id;
		if($form_unique_number){
			$url .= "?form_unique_number=".$form_unique_number;
		}
	}
	else
	{
		$url = site_url().'admin/web/formviaform/main/formfields/'.$value_f->fvf_main_form_id;
		if($form_unique_number){
			$url .= "?form_unique_number=".$form_unique_number;
		}

		/* @kiran@10-5-23 Dynamic option for shift wise section audit (Is section show) */
		if ($value_f->is_section_wise_audit) {
			if ($value_f->is_section_wise_audit == 1 && $value_f->is_section_show == 1) {
				$url = site_url() . 'admin/web/formviaform/main/section/' . $value_f->fvf_main_form_id . '?fvf_main_audit_id=' . $value_f->fvf_main_audit_id.'&form_unique_number='.$form_unique_number;

				//@kiran@14082025- line added
				if($value_f->fvf_main_audit_id){
					$url = site_url() . 'admin/web/formviaform/main/draft/section/list/' . $value_f->fvf_main_form_id . '/' . $value_f->fvf_main_audit_id . '?form_unique_number=' . $form_unique_number;
				}
				//end@kiran

			} else if ($value_f->is_section_wise_audit == 1 && $value_f->is_section_show == 0) {
				$url = site_url() . 'admin/web/formviaform/main/formfields/' . $value_f->fvf_main_form_id . '?fvf_section_id=' . $value_f->fvf_section_id . '&fvf_main_audit_id=' . $value_f->fvf_main_audit_id.'&form_unique_number='.$form_unique_number;
			} else if ($value_f->is_section_wise_audit == 0 && $value_f->is_section_show == 1) {
				$url = site_url() . 'admin/web/formviaform/main/section/' . $value_f->fvf_main_form_id.'?form_unique_number='.$form_unique_number;
			} else if ($value_f->is_section_wise_audit == 0 && $value_f->is_section_show == 0) {
				$url = site_url() . 'admin/web/formviaform/main/formfields/' . $value_f->fvf_main_form_id . '?fvf_section_id=' . $value_f->fvf_section_id.'&form_unique_number='.$form_unique_number;
			}
		}

		if ($url) {
			// Check if $url already contains a query string
			if (strpos($url, '?') !== false) {
				$url .= "&backbtn=" . base64_encode(current_url() . '?' . $_SERVER['QUERY_STRING']);
			} else {
				$url .= "?backbtn=" . base64_encode(current_url() . '?' . $_SERVER['QUERY_STRING']);
			}
		}
	}

	/* end*/

	/*@kiran@9-5-23 Deep-linking web*/
	$is_tblank = "";
	if($value_f->is_enable_deep_link == 1 && $value_f->web_package):
		$url = $value_f->web_package;
		$is_tblank = "target='_blank'";
	endif;
	/*end*/

	$req_data[] = array(
		'url' => $url, 
		'is_tblank' => $is_tblank, 
		'fvf_main_form_name' => $value_f->fvf_main_form_name, 
		'last_audited_date' => $value_f->last_audited_date, 
		'is_lastsubmitdate_show' => $value_f->is_lastsubmitdate_show, 
		'last_audited_date' => $value_f->last_audited_date,
	);
} ?>
<link rel="stylesheet" href="<?= site_url(); ?>assets/externaljscss/jquery/jquery-ui.css">
<div class="m-content">
    <div class="m-portlet m-portlet--mobile bg-white rounded-12">
        <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title w-100" style="display: flex; justify-content: space-between; align-items: center;">
                    <h3 class="m-portlet__head-text m-0">
                        Main Forms
                    </h3>
					<?php if($dashboard_style != 4): ?>
						<div class="search_filter mr-3" style="width:40%;">
							<input type="search" class="form-control input-small input-inline" placeholder="Search" aria-controls="sample_1" id="formFilter" onkeyup ='searchFilter()'>
						</div>
					<?php endif; ?>
					<a href="<?=site_url();?>admin/web/formviaform/main/scan-unique-number"><i class="fa fa-qrcode" style="cursor: pointer;color:black;font-size: 35px;"></i></a>
                </div>
				
            </div>
        </div>
		<?php $this->load->view("layout/flash_messages"); ?>
        <div class="m-portlet__body">
			<?php if($dashboard_style == 4): ?>
				<div class="m-portlet__body">
					<div class="form-group">
						<select style="width: 100%;" class="form-control" id="redirectSelect" onchange="redirectSelect(this)">
							<option value="">Select Form</option>
						<?php foreach ($req_data as $key => $value) { ?>
							<option value="<?=$value['url']?>"><?=$value['fvf_main_form_name'];?></option>
						<?php } ?>    
						</select>
					</div>
				</div>
			<?php else : ?>
				<div class="m-portlet__body">
					<div class="section-list-container question-list-container">
						<?php 
						foreach ($req_data as $key => $value) { ?>
							<div class="questions-name">
								<a href="<?=$value['url'];?>" <?=$value['is_tblank'];?> style="text-decoration: none;">
									<div class="question">
										<img src="<?= site_url(); ?>assets/image_used/Frame 1618873294.svg" />
										<span class="<?=(($value['last_audited_date'] && $value['is_lastsubmitdate_show'] == 1))? 'form-name':'full-name'?>"><strong title="<?=$value['fvf_main_form_name'];?>"><?=$value['fvf_main_form_name'];?></strong>
										</span>
										<?php if($value['last_audited_date'] && $value['is_lastsubmitdate_show'] == 1):?>
											<span style="float:right;padding-top: 0.7rem">
												<strong class="last-submit-date">Last Submitted On :</strong> <span style="color:#45464E"><?=date("d/m/Y, h:i A",strtotime($value['last_audited_date']));?></span>
											</span>
										<?php endif;?>
									</div>
								</a>
							</div>
						<?php } ?>
					</div>
					<div class="questions-name" style="display:none;">
						<div class="question" style="list-style: none;">
							<button class="loadMore btn btn-primary" style="background:#5867dd;color:white;<?=(!$is_more_data)?'display:none;':''?>"  onclick ='formList()' rel = <?=$offset?>>Load More</button>
						</div>
					</div>
				</div>
			<?php endif; ?>
        </div>
        <div id="questions-container"></div>
    </div>
</div>
<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view("layout/newDesignJsCss");?>
<script src="<?= site_url(); ?>assets/externaljscss/jquery/jquery-ui.js"></script>
<script type="text/javascript" src="//gyrocode.github.io/jquery-datatables-pageLoadMore/1.0.0/js/dataTables.pageLoadMore.min.js"></script>
<script type="text/javascript">

	$(document).ajaxStart(function () {
		$("#loading_ajax").hide(); //Hide the loader manually 
	});

	var form_unique_number = '';
	<?php if(!empty($form_unique_number)){ ?>
		form_unique_number = <?=$form_unique_number?>;
	<?php } ?>

	function searchFilter(){
		var filter_search = $('#formFilter').val();
		if(filter_search != undefined || filter_search != ''){
			var offset = 0;
		}
		$('.loadMore').attr('rel',0)
		formList();
	}

	let isLoading = false;
	$(window).on('scroll', function () {
		if (isLoading) return;
		// Check if user reached near bottom
		if ($(window).scrollTop() + $(window).height() >= $(document).height() - 100) {
			let $btn = $('.loadMore');

			if ($btn.length && $btn.attr('rel')) {
				isLoading = true;
				formList();
			}
		}
	});

	let xhr;
	function formList(){
		if (xhr && xhr.readyState !== 4) {
			// If so, abort it
			xhr.abort();
		}
		var filter_search = $('#formFilter').val();
		var offset = $('.loadMore').attr('rel');
		if(offset == 0){
			$(".section-list-container").html('');
		}
		$('.loadMore').hide();
		xhr =  $.ajax({
			type: 'POST',
			url: site_url+'admin/form_via_form/webaudit/FormViaFormWebController/formViaFormMainListFilter',
			data:{offset:offset, filter_search:filter_search,theme:'new'},   
			success:function(data){
				data = JSON.parse(data);
				if(data && data.status)
				{
					$(".section-list-container").append(data.data);
					$('.loadMore').attr('rel',data.offset);
					
					if(!data.is_more_data){
						//$('.loadMore').hide()
						isLoading = true;
					}
					else {
						//$('.loadMore').show()
						isLoading = false;
					}
				}
				else {
					//$('.loadMore').hide();
					isLoading = true;
				}
			},
			error: function () {
				isLoading = true;
			}
		});

	}
 
    $(document).on('click', '.resetFilter', function(){
        $('#sample_1').DataTable().destroy();

        $("#sample_1").DataTable({
            order: [],
          });
    });
</script>
<script>
	$('#redirectSelect').select2();
	function redirectSelect(thiselement) {
		var selectedValue = $(thiselement).val();
		var target = $(thiselement).attr('target');
		if (selectedValue) {
			if(target == '_blank'){
            	window.open(selectedValue, '_blank');
			}
			else
			{
            	window.location.href = selectedValue;
			}
        }
	}
</script>