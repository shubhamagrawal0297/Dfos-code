<?php //$this->load->view("layout/header"); ?>
<?php $other_data = $activity_details->other_data;
$audit_detail = $activity_details->audit_detail;
?>
<style>
  
    
    .edit_icon {
		float: right;
		cursor: pointer;
		font-size: 20px;
	}
    
	.nc{
		padding: 10px;
    	border: 4px solid red !important;
	}
</style>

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
			<img src="<?=$other_data->auditQRcode?>" alt="" width='50px'>
		</div>
		<!-- </div> -->
	</div>
<?php endif; ?>
<div class="m-accordion m-accordion--default m-accordion--solid" id="m_accordion_6" role="tablist">
<?php foreach ($audit_detail as  $value) { ?>
			<div class="col-md-12" >
				<div class="<?=($value->is_nc_marked == '1')?'nc':''?>" rel="<?= $value->fvf_sub_ans_id; ?>">
				<p><strong><?=$labelData->app_question?> : </strong><?= $value->fvf_sub_field_name; ?></p>
			<?php if ($value->fvf_sub_field_type == "Attachment") : ?>
				<p><strong><?=$labelData->app_answer?> : </strong><a href="<?= $value->answer; ?>" target="_blank" rel="noopener noreferrer"><?= $value->answer; ?></a></p>
			<?php elseif ($value->fvf_sub_field_type == 'MultipleImage' && $value->answer) : ?>
				<?php $multi_ans = explode(',', $value->answer);
				foreach ($multi_ans as $img_url) :
				?>
				<a href="<?= $img_url; ?>" target="_blank" rel="noopener noreferrer"><img src="<?= $img_url; ?>" width="100"></a>
				<?php endforeach; ?>
			<?php else : ?>
				<p><strong><?=$labelData->app_answer?> : </strong><span style="color:<?= $value->is_answer_color; ?>"><?= $value->answer; ?></span></p>
			<?php endif; ?>
			<?php if($value->answer_remark != ''): ?>
				<p><strong>Remark : </strong><?= $value->answer_remark; ?></p>
			<?php endif; ?>

			<?php if ($value->answer_number_value) : ?>
				<p><strong>Number Value : </strong><?= $value->answer_number_value; ?></p>
			<?php endif; ?>
			<!-- @Maulik@24-06-2024 - show attachment -->
			<?php if ($value->answer_attachment) : ?>
				<p><strong>Attachment : </strong>
					<a href="<?= $value->answer_attachment_fileurl; ?>" target="_blank" rel="noopener noreferrer">View Attachment</a>
				</p>
			<?php endif; ?>
			<!-- end -->

			<?php if ($value->fvf_sub_field_type == 'Material') : ?>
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
			</div>
			<hr/>
		</div>
<?php } ?>
</div>	


<div class="modal fade submission-edit-modal activity-page-modal" id="auditEditModel" tabindex="-1" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-lg modal-dialog-centered submission-edit-modal__dialog" role="document">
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

<div class="modal fade activity-page-modal nc-detail-modal" id="ncDetailModel" tabindex="-1" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered nc-detail-modal__dialog" role="document">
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

<div class="modal fade submission-edit-modal activity-page-modal" id="auditHideEditModel" tabindex="-1" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-lg modal-dialog-centered submission-edit-modal__dialog" role="document">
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


<script type="text/javascript">
	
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

</script>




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
	