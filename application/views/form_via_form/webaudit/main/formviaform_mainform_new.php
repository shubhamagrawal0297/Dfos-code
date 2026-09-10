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
		'workflow_approve_status' => $value_f->workflow_approve_status ?? '',
		'uat_status_text' => $value_f->uat_status_text ?? 'Under UAT',
	);
} ?>
<link rel="stylesheet" href="<?= site_url(); ?>assets/externaljscss/jquery/jquery-ui.css">
<style>
    .section-list-container .questions-name > a {
        display: block;
        min-width: 0;
        max-width: 100%;
    }
    .section-list-container .questions-name .question {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 0;
        max-width: 100%;
        overflow: hidden;
    }
    .section-list-container .questions-name .question img {
        flex-shrink: 0;
    }
    .section-list-container .questions-name .question .form-name,
    .section-list-container .questions-name .question .full-name {
        display: block;
        flex: 1 1 auto;
        min-width: 0;
        width: auto !important;
        max-width: none !important;
        overflow: hidden;
        white-space: nowrap;
        text-overflow: clip;
    }
    .section-list-container .questions-name .question .form-name .form-name-marquee,
    .section-list-container .questions-name .question .full-name .form-name-marquee {
        display: inline-block;
        white-space: nowrap;
        will-change: transform;
        animation-name: form-name-marquee;
        animation-timing-function: linear;
        animation-iteration-count: infinite;
        animation-delay: 0s;
        animation-fill-mode: none;
    }
    @keyframes form-name-marquee {
        0% {
            transform: translateX(0);
        }
        100% {
            transform: translateX(var(--marquee-shift, 0px));
        }
    }
    .form-meta-right {
        margin-left: auto;
        display: inline-flex;
        align-items: center;
        gap: 12px;
        flex-shrink: 0;
    }
    .last-submit-wrap {
        white-space: nowrap;
    }
    .form-uat-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 6px 14px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 600;
        line-height: 1;
        background-color: #F59E0B !important;
        color: #FFFFFF !important;
        white-space: nowrap;
        flex-shrink: 0;
    }
</style>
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
										<?php if(
											(isset($value['workflow_approve_status']) && $value['workflow_approve_status'] == 15)
											|| ($value['last_audited_date'] && $value['is_lastsubmitdate_show'] == 1)
										): ?>
											<span class="form-meta-right">
												<?php if($value['last_audited_date'] && $value['is_lastsubmitdate_show'] == 1): ?>
													<span class="last-submit-wrap">
														<strong class="last-submit-date">Last Submitted On :</strong> <span style="color:#45464E"><?=date("d/m/Y, h:i A",strtotime($value['last_audited_date']));?></span>
													</span>
												<?php endif; ?>
												<?php if(isset($value['workflow_approve_status']) && $value['workflow_approve_status'] == 15): ?>
													<span class="form-uat-badge"><?= htmlspecialchars($value['uat_status_text'] ?? 'Under UAT'); ?></span>
												<?php endif; ?>
											</span>
										<?php endif; ?>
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

	function initFormNameMarquee(wrapEl) {
		if (!wrapEl || wrapEl.querySelector('.form-name-marquee')) {
			return;
		}
		var overflowPx = wrapEl.scrollWidth - wrapEl.clientWidth;
		if (overflowPx <= 0) {
			return;
		}
		var inner = document.createElement('span');
		inner.className = 'form-name-marquee';
		inner.style.setProperty('--marquee-shift', '-' + overflowPx + 'px');
		inner.style.animationDuration = Math.max(4, Math.round(overflowPx / 40)) + 's';
		while (wrapEl.firstChild) {
			inner.appendChild(wrapEl.firstChild);
		}
		wrapEl.appendChild(inner);
	}

	function applyFormNameMarquee() {
		$('.section-list-container .question .form-name, .section-list-container .question .full-name').each(function() {
			initFormNameMarquee(this);
		});
	}

	$(document).ajaxStart(function () {
		$("#loading_ajax").hide(); //Hide the loader manually 
	});

	var form_unique_number = '';
	<?php if(!empty($form_unique_number)){ ?>
		form_unique_number = <?=$form_unique_number?>;
	<?php } ?>

	//@mitesh@30072026#FormListScrollVanish - Search resets list; scroll only appends load-more
	function searchFilter(){
		$('.loadMore').attr('rel', 0);
		formList({ reset: true });
	}

	let isLoading = false;
	let hasMoreData = <?= !empty($is_more_data) ? 'true' : 'false' ?>; //@mitesh@30072026#FormListScrollVanish
	let xhr;

	$(window).on('scroll', function () {
		//@mitesh@30072026#FormListScrollVanish - Do not treat rel="0" as load-more; only when more pages exist
		if (isLoading || !hasMoreData) return;
		if ($(window).scrollTop() + $(window).height() >= $(document).height() - 100) {
			isLoading = true;
			formList({ reset: false });
		}
	});

	function formList(opts){
		opts = opts || {};
		var reset = !!opts.reset;

		if (xhr && xhr.readyState !== 4) {
			xhr.abort();
		}
		var filter_search = $('#formFilter').val();
		var offset = $('.loadMore').attr('rel');

		//@mitesh@30072026#FormListScrollVanish - Never clear existing rows on infinite scroll.
		// Clearing only on explicit search/reset prevents the list vanishing while scrolling.
		if (reset) {
			$(".section-list-container").html('');
			hasMoreData = true;
		} else {
			var offsetNum = parseInt(offset, 10);
			//@mitesh@30072026#FormListScrollVanish - Skip refetch of first page while list already rendered
			if ((!offsetNum || offsetNum === 0) && $(".section-list-container").children().length > 0) {
				isLoading = false;
				return;
			}
		}

		xhr = $.ajax({
			type: 'POST',
			url: site_url+'admin/form_via_form/webaudit/FormViaFormWebController/formViaFormMainListFilter',
			data:{offset:offset, filter_search:filter_search,theme:'new'},   
			success:function(data){
				try {
					data = (typeof data === 'string') ? JSON.parse(data) : data;
				} catch (e) {
					isLoading = false;
					return;
				}
				if(data && data.status)
				{
					if (reset) {
						$(".section-list-container").html(data.data || '');
					} else {
						$(".section-list-container").append(data.data);
					}
					if (typeof data.offset !== 'undefined' && data.offset !== null && data.offset !== '') {
						$('.loadMore').attr('rel', data.offset);
					}
					hasMoreData = !!data.is_more_data;
					isLoading = false;
					applyFormNameMarquee();
				}
				else {
					if (reset) {
						hasMoreData = false;
					}
					isLoading = false;
				}
			},
			error: function (jqXHR, textStatus) {
				//@mitesh@30072026#FormListScrollVanish - Ignore abort from a newer request; allow retry otherwise
				if (textStatus === 'abort') return;
				isLoading = false;
			}
		});

	}

	applyFormNameMarquee();
 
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