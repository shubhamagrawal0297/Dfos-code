<?php $this->load->view("layout/header"); ?>
<?php $other_data = $activity_details->other_data;
$audit_detail = $activity_details->audit_detail;
?>
<style>
    .detailblock {
        background-color: #f4f5f8;
        border: 1px solid #f4f5f8;
        margin: 0px 0px 10px 0px; 
        padding: 12px;
		/* box-shadow: 0px 1px 7px -1px black; */
		/* margin-bottom: 15px; */
	}
    .m-accordion .m-accordion__item .m-accordion__item-head {
        padding: 0.5rem 0.5rem;
    }
    .m-accordion .m-accordion__item .m-accordion__item-head .m-accordion__item-mode > i {
        font-size: 2rem;
        margin-right: 8px;

    }
    .edit_icon {
		float: right;
		cursor: pointer;
		font-size: 20px;
	}
    .subFormBtn {
        text-align: left;
		margin-bottom: 10px;
    }
	.nc{
		padding: 10px;
    	border: 4px solid red !important;
	}
	.nc-closure{
		padding: 10px;
    	border: 4px solid green !important;
	}
	.m-accordion .m-accordion__item .m-accordion__item-head.collapsed .m-accordion__item-mode > i:before {
	    content: "\f113";
	}

	.m-accordion .m-accordion__item .m-accordion__item-head .m-accordion__item-mode > i:before {
	    content: "\f110";
	}
	.ncGreen{
		background: green !important;
		color:white;
	}
	.ncRed{
		background: red !important;
		color:white;
	}
	.icon-down-normal{
		color:#575962 !important
	}
	.icon-down-white{
		color:#fff !important
	}
</style>
<div class="m-content">
	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__head">
			<div class="m-portlet__head-caption">
				<div class="m-portlet__head-title">
					<h3 class="m-portlet__head-text">
					<?php 
					//@mitesh-14062024-Tasktome filter and and on click of card redirect it to applied filter when click on back button
					// Get the previous URL from the cookie
					$backUrl = get_ttm_previous_url_cookie();
					// Check if the cookie exists and set a default value if it doesn't
					if (!$backUrl) {
						if($screentype == 'tasktome'){  // #tasktomeViewButton #vipin@04Apr2024
							$backUrl = site_url().'admin/web/formviaform/main/auditedform/detail/'.$auditId.'?screentype='.$screentype;
						}
						else if($screentype == 'approval' && $is_supplier_report == '1'){  // #tasktomeViewButton #vipin@04Apr2024
							$backUrl = site_url().'admin/hero/supplier/audit/show/'.$auditId;
						}
						else if($screentype == 'approval'){  // #tasktomeViewButton #vipin@04Apr2024
							$backUrl = site_url().'admin/web/formviaform/approval/audit-detail/'.$auditId;
						}
						else
						{
							// add a redirection for taskto me new #vipin@11Apr2024
							if(!empty($redirect_url)){
								$backUrl = $redirect_url;
							}
							else{
								$backUrl = site_url().'admin/web/formviaform/main/auditedforms';
							}
						}
					}
					 ?>
                        <a href="<?=$backUrl?>" class="btn btn-secondary" style="background: #ccc">BACK</a> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <?=$other_data->fvf_main_form_name?> - #<?=$auditId?>
					</h3>
				</div>
			</div>
		</div>
        <div class="m-portlet__body">
        <?php if ($other_data->infra_object) : ?>
            <div class="row detailblock">
                <!-- <div class="detailblock"> -->
                <!-- <label class="col-md-12"><strong>Infra Data</strong></label> -->
                <div class="row col-md-10">
                <?php foreach ($other_data->infra_object as $infra_key => $infra_value) { ?>
                    <p class="col-md-6"><strong><?=  $infra_key; ?> : </strong> <?= $infra_value; ?></p>
                <?php } ?>
                <?php if(isset($labelData->approval_status_details)){ ?>
                    <p class="col-md-6"><strong><?=$labelData->approval_status_details?> : </strong><?=$other_data->approval_data->approve_status_name; ?></p>
                <?php } ?>
                <?php if($other_data->approval_data->approve_date != '0000-00-00 00:00:00' && $other_data->approval_data->approve_date !='' && isset($labelData->approval_date_details)):?>
                    <p class="col-md-6"><strong><?=$labelData->approval_date_details?> : </strong><?= $other_data->approval_data->approve_date; ?></p>
                <?php endif;?>
                <?php if($other_data->approval_data->approver_name && isset($labelData->approved_by_details)):?>
                    <p class="col-md-6"><strong><?=$labelData->approved_by_details?> : </strong><?=$other_data->approval_data->approved_by_name; ?></p>
                <?php endif;?>
                <?php if($other_data->approval_data->approver_remark && isset($labelData->approval_remark_details)):?>
                    <p class="col-md-6"><strong><?=$labelData->approval_remark_details;?> : </strong><?= $other_data->approval_data->approver_remark; ?></p>
                <?php endif;?>
                
                <?php  if($other_data->approval_data->is_approval_history==1):?>
                    <p class="col-md-6"><strong>Approval history : </strong><button class="btn btn-primary" data-toggle="modal" data-target="#approvalhistorymodel">Approval history</button></p>
                    <div class="modal fade" id="approvalhistorymodel" tabindex="-1" role="dialog" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Approval History</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body" style="max-height: 300px; overflow-y: auto;">
                                    <div class="ahistory col-md-12">
                                        <?php foreach($approvalhistory as $avalue):?>
                                            <div class="ahistory-section col-md-12" style="margin-top: 10px;box-shadow: 1px 1px 4px 1px;padding: 8px;">
                                            <?php if(isset($labelData->approval_status_details)){ ?>
                                                <p><strong><?=$labelData->approval_status_details?></strong> : <?=$avalue->approve_status_name;?></p>

                                            <?php } if(isset($labelData->approved_by_details)){ ?>
                                                <p><strong><?=$labelData->approved_by_details?></strong> : <?=$avalue->approved_by;?></p>

                                            <?php } if(isset($labelData->approval_remark_details)){ ?>
                                                <p><strong><?=$labelData->approval_remark_details?></strong> : <?=$avalue->approver_remark;?></p>

                                            <?php } if(isset($labelData->approval_date_details)){ ?>
                                                <p><strong><?=$labelData->approval_date_details?></strong> : <?=$avalue->approval_date;?></p>
                                            <?php } ?>
                                            </div>
                                        <?php endforeach;?>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                                        Close
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                <?php endif;?>
                </div>

                <div class="col-md-2">
                    <img src="<?=$other_data->auditQRcode?>" alt="" width='100px'>
                </div>
                <!-- </div> -->
            </div>
        <?php endif; ?>
            <div class="row">
                <div class="col-lg-12">
                    <div class="m-accordion m-accordion--default m-accordion--solid" id="m_accordion_5" role="tablist">

                    <?php
						foreach ($audit_detail as $keys => $audit_data) {
							//@kiran@04062024#repeatsectiondetail
							$audit_data->fvf_section_id = $audit_data->fvf_section_id.$keys;
							$sectionColorClass = $audit_data->section_nc_status == 1?'ncRed':($audit_data->section_nc_status == 2?'ncGreen':'');
							$iconClass = $audit_data->section_nc_status == 0?'icon-down-normal':'icon-down-white';
					?>
                   
                        <div class="m-accordion__item">
                            <div class="m-accordion__item-head collapsed <?=$sectionColorClass ?>"  role="tab" id="m_accordion_5_item_<?=$audit_data->fvf_section_id;?>_head" onclick="scrollToOpenedHeader(this)" data-toggle="collapse" href="#m_accordion_5_item_<?=$audit_data->fvf_section_id;?>_body" aria-expanded="false">
                                <span class="m-accordion__item-title">
                                    <?=$audit_data->fvf_section_name;?>
                                </span>
                                <span class="m-accordion__item-mode">
                                    <i class="la la-plus <?=$iconClass;?>"></i>
                                </span>
                            </div>
                            <div class="m-accordion__item-body collapse" id="m_accordion_5_item_<?=$audit_data->fvf_section_id;?>_body" class=" " role="tabpanel" aria-labelledby="m_accordion_5_item_<?=$audit_data->fvf_section_id;?>_head" data-parent="#m_accordion_5" style="padding-top: 11px;">
							<?php foreach ($audit_data->question_answers as $value) { 
									$class = '';
									if ($value->is_nc_marked == '1') {
										$class = 'nc';
										if ($value->task_status == '2') {
											$class = 'nc-closure';
										}
									}
								?>
                                <div class="col-md-12" >
									<!-- <div class="<?=($value->is_nc_marked == '1')?'nc':(($value->task_status == '2')?'nc-closure':'')?>" rel="<?= $value->fvf_main_ans_id; ?>"> -->
									<div class="<?php echo $class ?>" rel="<?= $value->fvf_main_ans_id; ?>">
                                <?php if ($value->is_edit_icon) : ?>
                                    <i class="edit_icon audit_edit_btn fa fa-edit" style="z-index:2" rel="<?= $value->fvf_main_ans_id; ?>" id="goto<?= $value->fvf_main_ans_id; ?>"></i>
                                <?php endif; ?>
                                    <p><strong><?=$labelData->app_question?> : </strong><?= $value->fvf_main_field_name; ?></p>
                                <?php if ($value->fvf_main_field_type == "Attachment") : ?>
									<p><strong><?=$labelData->app_answer?> : </strong><a href="<?= $value->answer; ?>" target="_blank" rel="noopener noreferrer"><?= $value->answer; ?></a></p>
								<?php elseif ($value->fvf_main_field_type == 'MultipleImage' && $value->answer) : ?>
                                    <?php $multi_ans = explode(',', $value->answer);
                                    foreach ($multi_ans as $img_url) :
                                    ?>
                                    <a href="<?= $img_url; ?>" target="_blank" rel="noopener noreferrer"><img src="<?= $img_url; ?>" width="100"></a>
                                    <?php endforeach; ?>
								<?php else : ?>
									<p><strong><?=$labelData->app_answer?> : </strong><span style="color:<?= $value->is_answer_color; ?>"><?= $value->answer; ?></span></p>
								<?php endif; ?>
								<?php if($value->answer_remark !== ''){ ?>
                                    <p><strong>Remark : </strong><?= $value->answer_remark; ?></p>
								<?php } ?>
								<?php if ($value->answer_number_value) : ?>
									<p><strong>Number Value : </strong><?= $value->answer_number_value; ?></p>
								<?php endif; ?>
								<!-- @Maulik@24-06-2024 - show attachment -->
								<?php if ($value->answer_attachment) : ?>
									<?php //@Nilesh@31072026#DynamicRenamingAttachmentLabel
									$activityAttachmentLabel = !empty($value->attachment_label) ? $value->attachment_label : 'Attachment';
									?>
									<p><strong><?= $activityAttachmentLabel ?> : </strong>
										<a href="<?= $value->answer_attachment_fileurl; ?>" target="_blank" rel="noopener noreferrer">View Attachment</a>
									</p>
								<?php endif; ?>
								<!-- end -->
								<?php if ($value->fvf_main_field_type == 'Material') : ?>
									<p><strong> Qty : </strong><?= $value->is_value; ?></p>
								<?php endif; ?>

								<?php if ($value->answer_image) : ?>
									<p>
										<strong>Answer Image : </strong><br>
										<?php
										$multi_ans = explode(',', $value->answer_image);
										foreach ($multi_ans as $img_url) :
										?>
											<img src="<?= $img_url; ?>" width="100">
										<?php
										endforeach;
										?>
									</p>
								<?php endif; ?>

                                <!-- <?php if ($value->option_audit) : ?>
									<button class="btn btn-primary" onclick="return viewoptionaudit(this,'<?= $value->fvf_main_ans_id; ?>')">View</button>
									<div id="optionaudit<?= $value->fvf_main_ans_id; ?>" style="display: none;">
										<?php
										foreach ($value->option_audit as $key_opa => $value_opa) :
										?>
                                        <div class="detailblock mt-3">
                                            <p>
                                                <strong><?=$labelData->app_question?> : </strong><?= $value_opa->opt_question_name; ?>

                                                <?php if ($value_opa->is_edit_icon_hideqn) : ?>
                                                    <i class="edit_icon audit_hide_edit_btn fa fa-edit" rel="<?= $value_opa->fvf_main_op_quest_audit_id; ?>" data-rel="<?= $other_data->fvf_main_audit_id; ?>"></i></button>
                                                <?php endif; ?>
                                            </p>
                                            <?php if ($value_opa->answer_type == "Image") : ?>
                                                <p><strong><?=$labelData->app_answer?> : </strong><img src="<?= $value_opa->fvf_main_op_quest_answer; ?>" width="100"></p>
                                            <?php else : ?>
                                                <p><strong><?=$labelData->app_answer?> : </strong><?= $value_opa->fvf_main_op_quest_answer; ?></p>
                                            <?php endif; ?>
                                        </div>
										<?php endforeach; ?>
									</div>
								<?php endif; ?> -->

                                <?php if ($value->is_qty_apr_btn) : ?>
									<form method="post" action="<?= site_url(); ?>admin/web/formviaform/material-qty-approve-store" enctype="multipart/form-data">
										<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
										<input type="hidden" name="fvf_main_ans_id" value="<?= $value->fvf_main_ans_id; ?>">
										<div class="col-md-12 row">
											<div class="col-md-6 mb-4 mt-4">
												<button type="Submit" name="is_approved" class="btn btn-success" style="width:100%;" value="1">Qty Approve</button>
											</div>
											<div class="col-md-6 mb-4 mt-4">
												<button type="Submit" name="is_approved" class="btn btn-danger" style="width:100%;" value="2">Qty Reject</button>
											</div>
										</div>
									</form>
								<?php endif; ?>
								</div>
								<hr/>
							</div>
                                <?php } ?>
                            </div>
                        </div>
                    <?php } ?>
                    </div>	
                    
					<!-- @kiran@08052024 - Signature display -->
                    <?php if($other_data->auditor_signature):?>
						<div class="signature-div">
							<div class="signature-view" style="width: 100%;padding: 10px;border: 2px solid lightgrey;">
								<img src="<?=$other_data->auditor_signature;?>" style="width:100%;height:200px;" />
							</div>
						</div>
					<?php endif;?>
					<!-- End -->

                </div>					
            </div>
            <?php if($is_supplier_report != 1){ ?>
            <div class="subformdata">
					<hr>
					<h4 style="color:blue;">External Forms :
						<?php if (empty($subformlist)) : ?>
							<a onclick="refreshForms();" style="float:right;cursor: pointer;"><i class="fa fa-refresh" style="font-size:20px;color: black;"></i></a>
						<?php endif; ?>
					</h4>
					<div class="SubForms col-md-12">
						<?php
						foreach ($subformlist as $key => $value) {
						?>
							<?php if (!$value->is_auditable_form && $value->audit_status == 'Pending') : ?>
								<a class="btn btn-primary col-md-7 subFormBtn" style="background: grey !important;pointer-events:none;color:white;"><?= $value->fvf_sub_form_name; ?></a>
							<?php endif; ?>
							<?php if ($value->audit_status == 'Completed') :
								//$url_completed = site_url()."admin/web/formviaform/sub/auditedform/detail/".$fvf_main_audit_id."?fvf_sub_form_id=".$value->fvf_sub_form_id;
								$url_completed = site_url() . "admin/web/formviaform/subform/audits/" . $auditId . "/" . $value->fvf_sub_form_id;
							?>


								<a href="<?= $url_completed; ?>" class="<?php if ($value->is_subform_nc_marked == 1) {
																			echo "btn btn-primary col-md-7 subFormBtn detailc";
																		} else {
																			echo "btn btn-primary col-md-7 subFormBtn";
																		} ?>" style="background: green !important;color:white;">
									<p><strong><?= $value->fvf_sub_form_name; ?></strong></p>
									<p><strong>Last Submitted By : </strong> <?= $value->audited_by; ?></p>
									<p><strong>Last Submitted Date : </strong> <?= date("d M, Y h:i A", strtotime($value->audit_date_time)); ?></p>
								</a>
							<?php endif; ?>

							<?php
							$url_pending = site_url() . "admin/web/formviaform/sub/formfields/" . $value->fvf_sub_form_id . "?fvf_main_audit_id=" . $auditId . "&fvf_main_form_id=" . $other_data->fvf_main_form_id;
							if ($value->is_auditable_form && $value->audit_status == "Pending") :
							?>
								<a href="<?= $url_pending; ?>" class="btn btn-primary col-md-7 subFormBtn" style="background: yellow !important;color:black;"><?= $value->fvf_sub_form_name; ?></a>
							<?php endif; ?>

							<?php if ($value->is_allow_multiple_audit_new) : ?>
								<a href="<?= $url_pending; ?>"><i class="fa fa-plus-circle" style="font-size: 40px;margin: 15px;color: black;"></i>
								<?php endif; ?>

							<?php } ?>
					</div>
				</div>
            <div class="secondary-form-listdiv mb-3" style="position: relative;">
                        <div id="secondary_loader">Loading....</div>
            </div>
            <?php } ?>
        </div>
    </div>
</div>

<div class="modal fade" id="auditEditModel" tabindex="-1" role="dialog" aria-hidden="true">
	<div class="modal-dialog" role="document">
		<div class="modal-content">
			<div class="modal-header" style="padding:10px;">
				<h5 class="modal-title">
					Submission Edit
				</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close" style="line-height: 20px;">
					<span aria-hidden="true">
						&times;
					</span>
				</button>
			</div>
			<div class="modal-body">
				<div class="audit_edit_view">
				</div>
			</div>
		</div>
	</div>
</div>

<div class="modal fade" id="ncDetailModel" tabindex="-1" role="dialog" aria-hidden="true">
	<div class="modal-dialog" role="document">
		<div class="modal-content">
			<div class="modal-header" style="padding:10px;">
				<h5 class="modal-title">
					NC Detail
				</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close" style="line-height: 20px;">
					<span aria-hidden="true">
						&times;
					</span>
				</button>
			</div>
			<div class="modal-body">
				<div class="nc_detail_view">
				</div>
			</div>
		</div>
	</div>
</div>

<div class="modal fade" id="auditHideEditModel" tabindex="-1" role="dialog" aria-hidden="true">
	<div class="modal-dialog" role="document">
		<div class="modal-content">
			<div class="modal-header" style="padding:10px;">
				<h5 class="modal-title">
					Submission Edit
				</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close" style="line-height: 20px;">
					<span aria-hidden="true">
						&times;
					</span>
				</button>
			</div>
			<div class="modal-body">
				<div class="audit_hide_edit_view">
				</div>
			</div>
		</div>
	</div>
</div>

<?php $this->load->view("layout/footer"); ?>

<script type="text/javascript">
	function viewoptionaudit(thiselement, id) {
		$("#optionaudit" + id).toggle();
	}
	
	$(document).on('click', '.audit_edit_btn', function(e) {
		e.stopPropagation();
		var fvf_main_ans_id = $(this).attr("rel");
		$.ajax({
			type: 'GET',
			url: site_url + "admin/web/formviaform/webaudit/mainform/audit-edit-view",
			data: {
				fvf_main_ans_id: fvf_main_ans_id
			},
			success: function(data) {
				$(".audit_edit_view").html(data);
				$('#auditEditModel').modal('toggle');
			}
		});
	});

	$(document).on('click', '.nc', function(e) {
		var fvf_main_ans_id = $(this).attr("rel");
		var fvf_main_audit_id = <?=$auditId?>;
		$.ajax({
			type: 'GET',
			url: site_url + "admin/web/formviaform/webaudit/mainform/audit-nc-detail",
			data: {
				fvf_main_ans_id: fvf_main_ans_id,
				fvf_main_audit_id: fvf_main_audit_id
			},
			success: function(data) {
				$(".nc_detail_view").html(data);
				$('#ncDetailModel').modal('toggle');
			}
		});
	});


    $(document).on('click', '.audit_hide_edit_btn', function(e) {
		var fvf_main_op_quest_audit_id = $(this).attr("rel");
		var fvf_main_audit_id = $(this).attr("data-rel");
		// $(".audit_hide_edit_view").html('');
		// $(".audit_edit_view").removeAttr(style);
		$.ajax({
			type: 'GET',
			url: site_url + "admin/web/formviaform/webaudit/mainform/audit-hide-edit-view",
			data: {
				fvf_main_op_quest_audit_id: fvf_main_op_quest_audit_id,
				fvf_main_audit_id: fvf_main_audit_id
			},
			success: function(data) {
				$(".audit_hide_edit_view").html(data);
				$('#auditHideEditModel').modal('toggle');
			}
		});
	});
    const is_supplier_report = '<?= $is_supplier_report; ?>';
	const loaderElement = document.getElementById('secondary_loader');
	
    if (is_supplier_report != '1') {
		secondaryFormsApi();
	}

	function secondaryFormsApi() {
		const audit_id = `<?= $auditId; ?>`;
		const form_id = `<?= $other_data->fvf_main_form_id; ?>`;
		$.ajax({
			type: 'get',
			url: `${site_url}admin/web/formviaform/main/secondary-forms?fvf_main_audit_id=${audit_id}&fvf_main_form_id=${form_id}`,
			beforeSend: function() {
				$(document).off('ajaxStart');
			},
			success: function(data) {
				if (loaderElement) {
					loaderElement.style.display = 'none';
				}
				$(".secondary-form-listdiv").html(data);
			}
		});
	}

	function refreshForms() {
		$("#loading_ajax").show();
		secondaryFormsApi();
	}
</script>
<?php $this->load->view('form_via_form/webaudit/main/formviaform_ifblock_status_apicall'); ?>



<script>
        // JavaScript to automatically open accordion section based on URL hash
        document.addEventListener('DOMContentLoaded', function() {
            var hash = window.location.hash;
            if (hash) {
                hash = hash.split('#').join('')
                var target = document.querySelector('[id="' + hash + '"]');
                // $('#'+hash).parent()
                if (target) {
                    var parentAccordion = $('#'+hash).parent().parent().parent().find('.m-accordion__item-head');
                    if (parentAccordion) {
                        parentAccordion.click(); // Simulate click to open accordion section
                    }
                }
            }
        });


		function scrollToOpenedHeader(thiselement){
			setTimeout(function() {
				window.scrollTo(0, thiselement.offsetTop +200 );
			}, 200);	
		}
    </script>
	