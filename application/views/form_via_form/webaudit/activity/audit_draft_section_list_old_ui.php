<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
$allowEditAudit = isset($allowEditAudit)?$allowEditAudit:false;
?>
<?php $this->load->view("layout/header");?>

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
		background: white;
	    padding: 16px;
	    border-radius: 6px;
	    margin-bottom: 15px;
	}
	.AuditView > strong{
		font-size: 15px;
	}

	.sectionInfoIcon{
		width: 16px;
		border-radius: 8px;
		border: 1px solid #f4e7e7;
	}

	.image-preview-a{
		text-decoration: none!important;
	}
	
	/* @Nilesh@18052026##section NA button css  */
	.section_na_btn {
		display: inline-flex;
		align-items: center;
		justify-content: center;
		gap: 8px;
		min-height: 34px;
		padding: 6px 14px;
		border: 1px solid #f7dddd !important;
		border-radius: 8px;
		background: #f7dddd !important;
		color: #ce2a2a !important;
		font-weight: 700;
		line-height: 1.2;
		text-decoration: none !important;
		white-space: nowrap;
		margin-top: -5px;
	}

	.section_na_btn:hover,
	.section_na_btn:focus {
		background: #f7dddd !important;
		color: #ce2a2a !important;
		text-decoration: none !important;
	}

	.section_na_btn .section_na_check {
		display: inline-flex;
		align-items: center;
		justify-content: center;
		width: 22px;
		height: 22px;
		border-radius: 50%;
		background: #ce2a2a;
		color: #fff;
		font-size: 13px;
		line-height: 1;
	}

	.repeat_section_btn {
		border-color: #eef0f3 !important;
		background: #eef0f3 !important;
		color: #4b5563 !important;
	}

	.repeat_section_btn:hover,
	.repeat_section_btn:focus {
		background: #eef0f3 !important;
		color: #4b5563 !important;
	}

	.repeat_section_btn .section_na_check {
		background: #4b5563;
	}

	.draft-section-row {
		display: flex;
		align-items: center;
		width: 100%;
	}
	.draft-section-row__link {
		flex: 1;
		min-width: 0;
		display: flex;
		align-items: center;
		color: black;
		text-decoration: none;
	}
	.draft-section-row__actions {
		margin-left: auto;
		display: flex;
		align-items: center;
		flex-shrink: 0;
		gap: 8px;
	}
	.draft-section-row .section_na_btn {
		float: none;
		margin-top: 0;
	}
	/* end@Nilesh@18052026 */
</style>
<!-- <div class="m-content" style="height: 650px;overflow-y: scroll;"> -->
<!-- 10062025@uditprajapati scroll issue resolve -->
<div class="m-content" >

<div class="row">
		<div class="col-md-12">
			<div class="AuditView" style="border-radius: 0;text-align: center;">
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
					$url_back = base64_decode($_GET['backbtn']); 
				} 

				if (isset($_GET['backUrl']) && $_GET['backUrl']) {#it will redirect to Excel upload page //@gunjan@23052025
					$url_back = $_GET['backUrl']; 
				} 

				?>
				<a href="<?= htmlspecialchars((string) $url_back, ENT_QUOTES, 'UTF-8'); ?>" class="btn btn-secondary show_loader" style="background: #ccc; float: left;margin-top: -5px;">BACK</a>&nbsp; &nbsp;&nbsp; &nbsp;
				<strong style="text-align: center;font-size: 15px;">Section List</strong>
			</div>
			<?php
				$activityListType = $_GET['view'];
				foreach ($section_list as $key => $value) {
					#start@mitesh@05042025#FeatureAuditEdit
					$url = site_url().'admin/web/formviaform/main/formfields/'.$value->fvf_main_form_id."?fvf_section_id=".$value->fvf_section_id."&fvf_main_audit_id=".$fvf_main_audit_id."&is_draft_audit=1";
					if($activityListType)
					{
						$url.="&view=".$activityListType;
					}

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
						$url.="&backbtn=".base64_encode(current_url().'?'.$_SERVER['QUERY_STRING']);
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
				<div class="AuditView <?=$value->section_audit_status;?> draft-section-row">
					<a 
					class="show_loader confirm-link draft-section-row__link" 
					style="color: black;text-decoration: none;<?=$disable_click;?>"
					href="<?= htmlspecialchars((string) $url, ENT_QUOTES, 'UTF-8'); ?>"
					data-href="<?= htmlspecialchars((string) $dataHrefUrl, ENT_QUOTES, 'UTF-8'); ?>"
					data-showalert="<?=$showAlert?>"
					data-alert-message="<?=$alertMessage?>"
					 >
						<strong style="font-size: 16px;">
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
							<span style="font-size:14px;font-weight:600;color:#45464E;margin-right:16px;white-space:nowrap;"><?= htmlspecialchars($value->section_score_display, ENT_QUOTES, 'UTF-8'); ?></span>
						<?php } ?>
					</a>

						<!-- @Nilesh@15052026##show na button section wise if all questions are marked as N/A -->
						<?php
						$showSectionNaBtn = ($value->is_na_all_question == 1 && $value->is_section_na == 1 && $value->section_audit_status != 'Completed' && $value->section_audit_status != 'Submitted' && $value->section_audit_status_new != 2);
						$showRepeatSectionBtn = ($value->is_repeat_section && $value->section_audit_status_new==2 && !$allowEditAudit);
						if($showSectionNaBtn || $showRepeatSectionBtn)
						{
						?>
						<div class="draft-section-row__actions">
						<?php
						if($showSectionNaBtn) 
						{ ?>
							<a href="<?= htmlspecialchars((string) $url, ENT_QUOTES, 'UTF-8'); ?>&mark_na=1" class="btn btn-sm section_na_btn"><span class="section_na_check"><i class="fa fa-check"></i></span><?=$value->section_na_label ?? 'Mark All NA'?></a>

						<?php }	
						?>
						<!-- @end -->

						<?php
						//@mitesh@24042026#SecondaryFormRepeatSection-ForAuditedSection
						if($showRepeatSectionBtn)
						{
							$repeatLabel = $value->is_repeat_label??'Repeat Section';
							$current_url = base64_encode(current_url() . '?' . $_SERVER['QUERY_STRING']);
							$last_section_repeat_id = $value->section_repeat_id??0; 
							$linked_mainaudit_id = $value->linked_mainaudit_id??0; 
							$repeatSecitonUrl = $redirectionUrl = site_url() . "admin/web/formviaform/main/formfields/" . $value->fvf_main_form_id . "?linked_mainaudit_id=" . $linked_mainaudit_id."&fvf_main_audit_id=".$value->fvf_main_audit_id."&fvf_section_id=".$value->fvf_section_id."&reference_screen_name=secondary_form&is_detailbtn_form=1&redirect=tasktome_secondary&last_section_repeat_id=".$last_section_repeat_id."&repeat_section=1&backbtn=" . ($current_url); //@mitesh@28042026#SecondaryFormRepeatSection#getSecondaryFromDetailInRepeatSection --  added repeat_section=1
							?>
							<a href="<?=$repeatSecitonUrl?>" class="btn btn-sm section_na_btn repeat_section_btn"><span class="section_na_check"><i class="fa fa-plus"></i></span><?=$repeatLabel?></a>
							<?php
						}
						?>
						</div>
						<?php } ?>
						
				</div>
						

			<?php
				}
			?>
		</div>
	</div>
</div>
		
<?php $this->load->view("layout/footer");
$this->load->view("layout/image_preview");
?>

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
