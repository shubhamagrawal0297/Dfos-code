<?php
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
?>
<?php $this->load->view("layout/header"); ?>

<style type="text/css">
	.Pending {
		border-left: 9px solid orange;
	}

	.Submitted {
		border-left: 9px solid blue;
	}

	.Draft{
		border-left: 8px solid #64C9FA;
	}

	.Completed {
		border-left: 9px solid green;
	}

	.Disabled {
		border-left: 9px solid grey;
	}

	.AuditView {
		background: white;
		padding: 16px;
		border-radius: 14px;
		margin-bottom: 15px;
	}

	.AuditView>strong {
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

	/* //@mitesh@28042026#SecondaryFormRepeatSection#getSecondaryFromDetailInRepeatSection */
	.wd-100{
		width:100%
	}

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

	a.audit-flow-back-btn {
		display: inline-flex;
		align-items: center;
		gap: 4px;
		float: left;
		margin: 0 12px 0 0;
		padding: 5px 12px;
		min-height: 32px;
		border-radius: 6px;
		border: 1px solid #5570F1;
		background: transparent;
		color: #5570F1;
		font-size: 14px;
		font-weight: 500;
		line-height: 1.2;
		text-decoration: none;
		text-transform: none;
		box-shadow: none;
		cursor: pointer;
	}

	a.audit-flow-back-btn:hover,
	a.audit-flow-back-btn:focus {
		background: rgba(85, 112, 241, 0.06);
		border-color: #5570F1;
		color: #4461E8;
		text-decoration: none;
	}

	.audit-flow-back-btn .activity-detail-back-btn__chev {
		font-size: 15px;
		line-height: 1;
		font-weight: 400;
	}
</style>
<div class="m-content" style="height: 500px;overflow-y: scroll;">
	<div class="row">
		<div class="col-md-12">
			<div class="AuditView" style="border-radius: 0;text-align: center;">
				<?php
				//@mitesh-14062024-Tasktome filter and and on click of card redirect it to applied filter when click on back button
				// Get the previous URL from the cookie
				if (isset($_GET['backbtn']) && $_GET['backbtn']) { #it will set incase of reference_audit (Drilldown feature) //@mitesh@21102024
					//@mitesh@15072026#LongBackUrlManagement - section list BACK prefers sticky origin over intermediate/self backbtn
					$backUrl = resolve_audit_list_back_url($_GET['backbtn']); //@mitesh@15072026#LongBackUrlManagement
				} elseif ($storedBackUrl = get_stored_audit_back_url()) { //@mitesh@15072026#LongBackUrlManagement
					//@mitesh@15072026#LongBackUrlManagement - session fallback when backbtn omitted from URL
					$backUrl = $storedBackUrl; //@mitesh@15072026#LongBackUrlManagement
				} else {
					$backUrl = get_ttm_previous_url_cookie();
				}
				// Check if the cookie exists and set a default value if it doesn't
				if (!$backUrl) {
					$backUrl = site_url() . "admin/web/formviaform/main/auditedforms?is_draft=1";
				}
				//@kiran@23052024#informationForm
				if ($is_informationform == 1):
					$backUrl = site_url() . "admin/formviaform/gui/flow";
				endif;


				//End
				?>
				<a href="<?= htmlspecialchars((string) $backUrl, ENT_QUOTES, 'UTF-8'); ?>" class="audit-flow-back-btn show_loader"><span class="activity-detail-back-btn__chev" aria-hidden="true">&lt;</span>Back</a>&nbsp; &nbsp;&nbsp; &nbsp;
				<strong style="text-align: center;font-size: 15px;">Section List</strong>
			</div>
			<?php
			foreach ($sectionlist as $key => $value) {
				$url = site_url() . 'admin/web/formviaform/main/formfields/' . $value->fvf_main_form_id . "?fvf_section_id=" . $value->fvf_section_id . "&fvf_main_audit_id=" . $fvf_main_audit_id;
				if ($form_unique_number) {
					$url .= "&form_unique_number=" . $form_unique_number;
				}
				if ($linked_mainaudit_id) {
					//@mitesh@30042026-Added is_detailbtn_form=1 to show main form details on seconday form - Harshit Requirement
					$url .= "&linked_mainaudit_id=" . $linked_mainaudit_id."&is_detailbtn_form=1";
				}
				if ($fvf_schedule_id): //@kiran@25012024
					$url .= "&fvf_schedule_id=" . $fvf_schedule_id;
				endif;
				if (!empty($fvf_schedule_interval_id)): //@kiran@22092026
					$url .= "&fvf_schedule_interval_id=" . $fvf_schedule_interval_id;
				endif;
				
				//@kiran@02032026
				if($fvf_main_audit_id){
					$url .= "&is_draft_audit=1";
				}
				//end@kiran@02032026
				
				//vipin@11Apr2024
				if (!empty($redirect)):
					$url .= "&redirect=" . $redirect;
				endif;
				if ($value->section_audit_status == 'Completed'):
					//$url = site_url()."admin/web/formviaform/main/auditedform/detail/".$value->fvf_main_audit_id."?fvf_section_id=".$value->fvf_section_id;
					//@kiran@08052024
					$url = site_url() . "admin/web/formviaform/main/auditedform/list/detail/" . $value->fvf_main_audit_id . "?fvf_section_id=" . $value->fvf_section_id;
					//vipin@11Apr2024
					if (!empty($redirect)):
						$url .= "&redirect=" . $redirect;
					endif;
				endif;
				//$disable_click = $value->section_audit_status == "Completed" ? "pointer-events:none" : "";
				$disable_click = ''; //vipin@26Mar2024
				//@kiran@17102023
				if ($value->section_audit_status_new == 3) {
					$disable_click = "pointer-events:none";
					$value->section_audit_status = "Disabled";
					$url = "";
				}

				if ($url) {
					//@mitesh@15072026#LongBackUrlManagement - encode current URL without nested backbtn
					$url = append_audit_backbtn_to_url($url, build_audit_backbtn_from_current_request()); //@mitesh@15072026#LongBackUrlManagement
				}

				if (isset($_GET['reference_answer_id']) && $_GET['reference_answer_id']) {
					$url .= "&reference_answer_id=" . $_GET['reference_answer_id'];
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

				set_audit_previous_url_cookie(current_url() . '?' . $_SERVER['QUERY_STRING']);
			?>
				
					<!-- //@mitesh@28042026#SecondaryFormRepeatSection#getSecondaryFromDetailInRepeatSection -->
					<div class="AuditView <?= $value->section_audit_status; ?>" style="display: flex;align-items: center;gap:10px">
						<a 
						class="show_loader confirm-link wd-100" 
						style="color: black;text-decoration: none;<?= $disable_click; ?>;display:block;" 
						href="<?= htmlspecialchars((string) $url, ENT_QUOTES, 'UTF-8'); ?>"
						data-href="<?= htmlspecialchars((string) $dataHrefUrl, ENT_QUOTES, 'UTF-8'); ?>"
						data-showalert="<?=$showAlert?>"
						data-alert-message="<?=$alertMessage?>"
						>
							<strong  style="font-size: 16px;">
							<?php
							if($value->section_image)
							{
								?>
									<img src="<?=$value->section_image?>" class="cursor-pointer sectionInfoIcon" onclick="showDetails('<?=$value->section_image?>')">
								<?php
							}
							?>
							<?= $value->fvf_section_name; ?>
							</strong>
						</a>
						<?php
						//@mitesh@24042026#SecondaryFormRepeatSection-ForAuditedSection
						if($value->is_repeat_section && $value->section_audit_status_new==2)
						{
							$repeatLabel = $value->is_repeat_label??'Repeat Section';
							$current_url = base64_encode(current_url() . '?' . $_SERVER['QUERY_STRING']);
							$last_section_repeat_id = $value->section_repeat_id??0; 
							$linked_mainaudit_id = $value->linked_mainaudit_id??0; 
							$repeatSecitonUrl = $redirectionUrl = site_url() . "admin/web/formviaform/main/formfields/" . $value->fvf_main_form_id . "?linked_mainaudit_id=" . $linked_mainaudit_id."&fvf_main_audit_id=".$value->fvf_main_audit_id."&fvf_section_id=".$value->fvf_section_id."&reference_screen_name=secondary_form&is_detailbtn_form=1&redirect=tasktome_secondary&last_section_repeat_id=".$last_section_repeat_id."&repeat_section=1&backbtn=" . ($current_url);//@mitesh@28042026#SecondaryFormRepeatSection#getSecondaryFromDetailInRepeatSection -- added repeat_section = 1
							?>
							<a href="<?=$repeatSecitonUrl?>" class="btn btn-sm section_na_btn repeat_section_btn float-right mr-2"><span class="section_na_check"><i class="fa fa-plus"></i></span><?=$repeatLabel?></a>
							<?php
						}
						?>

						<!-- @Nilesh@15052026##show na button section wise if all questions are marked as N/A -->
						<?php
						if($value->is_na_all_question == 1 && $value->is_section_na == 1 && $value->section_audit_status != 'Completed' && $value->section_audit_status != 'Submitted' && $value->section_audit_status_new != 2) 
						{ ?>
							<a href="<?= htmlspecialchars((string) $url, ENT_QUOTES, 'UTF-8'); ?>&mark_na=1" class="btn btn-sm section_na_btn float-right"><span class="section_na_check"><i class="fa fa-check"></i></span><?=$value->section_na_label??'Mark All NA'?></a>

						<?php }	
						?>
						<!-- @end -->

					</div>
			<?php
			}
			?>
		</div>
	</div>
</div>
<?php 
$this->load->view("layout/footer"); 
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
