<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
$allowEditAudit = isset($allowEditAudit)?$allowEditAudit:false;
?>
<?php $this->load->view("layout/header");?>
<?php $this->load->view('form_via_form/webaudit/activity/activity_page_modal_styles'); ?>

<style type="text/css">
	.Pending{
		border-left: 8px solid #F7BD02;
	}
	.Draft{
		border-left: 8px solid #64C9FA;
	}
	.Submitted{
		border-left: 8px solid blue;
	}
	.Completed{
		border-left: 8px solid #598527;;
	}
	.Disabled{
		border-left: 8px solid #AEAEAE;
	}
	.AuditView{
		background: #F8FAFC;
		border: 1px solid #E1E2E9;
	    padding: 14px 8px;
	    border-radius: 6px;
	    margin-bottom: 15px;
		display: flex;
		align-items: center;
	}
	.AuditView > strong{
		font-size: 16px;
		color: #45464E;
	}

	.sectionInfoIcon{
		width: 16px;
		border-radius: 8px;
		border: 1px solid #f4e7e7;
	}

	.image-preview-a{
		text-decoration: none!important;
	}
	.m-portlet__body > div.row{
		margin-right: 0;
    	margin-left: 0;
	}
	.draft-section-score {
		font-size: 14px;
		font-weight: 600;
		color: #45464E;
		margin-right: 16px;
		white-space: nowrap;
	}
	
</style>
<div class="m-content" >
	<div class="row">
		<div class="col-md-12">
			<?php
			$url_back = site_url()."admin/web/formviaform/main/auditedforms?is_draft=1";

			#@mitesh@07102025#ActivityScreenTableView
			$backPageView = (isset($_GET['view']) && $_GET['view']) ? $_GET['view']:'';
			if($backPageView == "tabular")
			{
				$url_back = site_url()."admin/web/formviaform/main/auditedforms-table-view?is_draft=1";
			}

			//@kiran@23052024#informationForm
			if($is_informationform == 1):
				$url_back = site_url()."admin/formviaform/gui/flow";
			endif;
			//End

			if (isset($_GET['backbtn']) && $_GET['backbtn']) {#it will set incase of reference_audit (Drilldown feature) //@mitesh@21102024
				//@mitesh@15072026#LongBackUrlManagement - draft section list BACK prefers sticky origin over intermediate/self backbtn
				$url_back = resolve_audit_list_back_url($_GET['backbtn']); //@mitesh@15072026#LongBackUrlManagement
			} elseif ($storedBackUrl = get_stored_audit_back_url()) { //@mitesh@15072026#LongBackUrlManagement
				//@mitesh@15072026#LongBackUrlManagement - session fallback when backbtn omitted from URL
				$url_back = $storedBackUrl; //@mitesh@15072026#LongBackUrlManagement
			}

			if (isset($_GET['backUrl']) && $_GET['backUrl']) {#it will redirect to Excel upload page //@gunjan@23052025
				$url_back = $_GET['backUrl']; 
			} 
			
			?>
			<a href="<?= htmlspecialchars((string) $url_back, ENT_QUOTES, 'UTF-8'); ?>" class="btn btn-white dfos-page-back-btn hidden show_loader" style="text-transform: none !important;">
				<span class="dfos-page-back-btn__chev" aria-hidden="true">&lt;</span>
				Back
			</a>
		</div>
	</div>
	<div class="m-portlet m-portlet--mobile bg-white mt-20 rounded-12">
		<div class="m-portlet__head">
			<div class="m-portlet__head-caption">
				<div class="m-portlet__head-title">
					<h3 class="m-portlet__head-text">Section List</h3>
				</div>
			</div>
		</div>
		<?php $this->load->view("layout/flash_messages"); ?>
		<div class="m-portlet__body">
			<div class="row">
				<div class="col-md-12 pt-4 " style="padding-right: 20px;padding-left: 20px;">
					<?php
						foreach ($section_list as $key => $value) {
							#start@mitesh@05042025#FeatureAuditEdit
							$url = site_url().'admin/web/formviaform/main/formfields/'.$value->fvf_main_form_id."?fvf_section_id=".$value->fvf_section_id."&fvf_main_audit_id=".$fvf_main_audit_id."&is_draft_audit=1";

							if($allowEditAudit)
							{ //in case of audit edit ... The form will open as draft saved form with previous answers
								$value->section_audit_status = "Draft";
								$url .= "&is_audit_edit=1";
							}
							#end@mitesh@05042025#FeatureAuditEdit

							if($value->section_audit_status_new == 4){ //@mitesh@29072024 - 4=section saved as draft 
								$value->section_audit_status = 'Draft';
							}

							if($form_unique_number){
								$url .= "&form_unique_number=".$form_unique_number;
							}
							if($linked_mainaudit_id){
								$url .= "&linked_mainaudit_id=".$linked_mainaudit_id;
							}
							if($fvf_schedule_id)://@kiran@25012024
								$url .= "&fvf_schedule_id=".$fvf_schedule_id;
							endif;
							if(!empty($fvf_schedule_interval_id)): //@mitesh@05102026#ScheduleVsNormalAudit
								$url .= "&fvf_schedule_interval_id=".$fvf_schedule_interval_id;
							endif;
							//vipin@11Apr2024
							if(!empty($redirect)):
								$url .= "&redirect=".$redirect;
							endif;
							if($value->section_audit_status == 'Completed'):
								$url = site_url()."admin/web/formviaform/main/auditedform/list/detail/".$value->fvf_main_audit_id."?fvf_section_id=".$value->fvf_section_id;
								//vipin@11Apr2024
								if(!empty($redirect)):
									$url .= "&redirect=".$redirect;
								endif;
							endif;
							//$disable_click = $value->section_audit_status == "Completed" ? "pointer-events:none" : "";
							$disable_click = ''; //vipin@26Mar2024
							//@kiran@17102023
							if($value->section_audit_status_new == 3){
								$disable_click = "pointer-events:none";
								$value->section_audit_status = "Disabled";
								$url = "";
							}
							set_audit_previous_url_cookie(current_url().'?'.$_SERVER['QUERY_STRING']);

							if($url)
							{
								//@mitesh@15072026#LongBackUrlManagement - encode current URL without nested backbtn
								$url = append_audit_backbtn_to_url($url, build_audit_backbtn_from_current_request()); //@mitesh@15072026#LongBackUrlManagement
							}

							if(isset($_GET['reference_answer_id']) && $_GET['reference_answer_id'])
							{
								$url.="&reference_answer_id=".$_GET['reference_answer_id'];
							}
							if(isset($_GET['ref_module_id']) && $_GET['ref_module_id'])
							{
								$url.="&ref_module_id=".$_GET['ref_module_id'];
							}

							#@mitesh@14042025#PQCS_Warning_Popup
							$showAlert = isset($value->is_section_alert)?$value->is_section_alert:false;
							$alertMessage = isset($value->section_alert_message)?$value->section_alert_message:false;
							$dataHrefUrl = $url;
							if($showAlert)
							{
								$url = "javascript:void(0)";
							}
							#End@mitesh@14042025#PQCS_Warning_Popup
					?>
						<a 
						class="show_loader confirm-link" 
						style="color: black;text-decoration: none;<?=$disable_click;?>"
						href="<?= htmlspecialchars((string) $url, ENT_QUOTES, 'UTF-8'); ?>"
						data-href="<?= htmlspecialchars((string) $dataHrefUrl, ENT_QUOTES, 'UTF-8'); ?>"
						data-showalert="<?=$showAlert?>"
						data-alert-message="<?=$alertMessage?>"
						>
							<div class="AuditView <?=$value->section_audit_status;?>">
								<?php if($value->section_audit_status == 'Completed') : ?>
									<label class="mr-2 p-2 mb-0" style="background:#DEEEE8 !important;padding: 11px;border-radius: 5px;" >
										<img src="<?=site_url();?>assets/image_used/task-square-active.svg" width="24px">
									</label>
								<?php endif; ?>
								<?php if($value->section_audit_status == 'Pending') : ?>
									<label class="mr-2 p-2 mb-0" style="background:#FFEFBD !important;padding: 11px;border-radius: 5px;" >
										<img src="<?=site_url();?>assets/image_used/task-square-padding.svg" width="24px">
									</label>
								<?php endif; ?>
								<strong style="flex: 1;">
									<?php
									if($value->section_image)
									{
										?>
											<img src="<?=$value->section_image?>" class="cursor-pointer sectionInfoIcon" onclick="showDetails('<?=$value->section_image?>')">
										<?php
									}
									?>	
									<?=$value->fvf_section_name;?>
								</strong>

								<?php if (!empty($is_sectionwise_score_detail) && !empty($value->section_score_display)) { ?>
									<span class="draft-section-score ml-auto"><?= htmlspecialchars($value->section_score_display, ENT_QUOTES, 'UTF-8'); ?></span>
								<?php } ?>

								<label class="mr-0 mb-0" style="background:#FFFFFF !important;padding: 3px 10px; border:1px solid #E1E2E9;border-radius: 3px; margin-left: 8px;" >
									<img src="<?=site_url();?>assets/image_used/vector-right.svg" width="8px">
								</label>
							</div>
						</a>
					<?php
						}
					?>
				</div>
			</div>
		</div>
	</div>

</div>
		
<?php $this->load->view("layout/footer");
$this->load->view("layout/image_preview");
?>
<?php $this->load->view("layout/newDesignJsCss");?>

<script>
	$(".sectionInfoIcon").click(function(e){
		e.preventDefault();
		e.stopImmediatePropagation();
	});

	// #@mitesh@14042025#PQCS_Warning_Popup
	$(document).ready(function() {
		$('.confirm-link').on('click', function(e) {
			e.preventDefault();
			$("#loading_ajax").hide();

			var targetUrl = $(this).data('href');
			var showAlert = $(this).data('showalert');

			if(showAlert)
			{
				var alertMessage = $(this).data('alert-message');

				Swal.fire({
					icon:'warning',
					title: alertMessage,
					// text: alertMessage,
					showCancelButton: true,
					confirmButtonText: 'OK',
					cancelButtonText: 'Cancel'
					}).then((result) => {
					if (result.isConfirmed) {
						window.location.href = targetUrl;
					}
					// else do nothing
				});
			}
			else
			{
				window.location.href = targetUrl;
			}
		});
	});
	// #End@mitesh@14042025#PQCS_Warning_Popup
</script>