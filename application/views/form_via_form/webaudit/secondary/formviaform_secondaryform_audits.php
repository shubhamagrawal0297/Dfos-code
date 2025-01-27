<?php $this->load->view("layout/header"); ?>

<style type="text/css">
	.main-row-div {
		box-shadow: 1px 1px 4px 1px black;
		padding: 5px 5px;
		border-radius: 5px;
		margin-bottom: 15px;
		display: flex;
		background: white;
	}

	.fa-cubes {
		content: "\f1b3";
		font-size: 25px;
		border-radius: 50%;
		padding: 10px;
		background-color: #75CB80;
		color: white;
		margin-top: 15px;
		line-height: 30px;
	}

	.text-mainform {
		font-size: 18px;
		color: black;
		display: inline-block;
		padding: 20px 0px;
	}
</style>
<div class="m-content">
	<button class="btn btn-secondary mb-2" onclick="history.go(-1)">Back</button>
	<div class="audits">
		<?php
		$color_array = array("#75CB80", "#F7A667", "#53A5D3", "#C369B1", "#75CB80", "#F7A667", "#53A5D3", "#C369B1", "#75CB80", "#F7A667", "#53A5D3", "#C369B1", "#75CB80", "#F7A667", "#53A5D3", "#C369B1");
		foreach ($audit_list as $key => $value) :
			$url_completed = site_url() . "admin/web/formviaform/main/auditedform/detail/new/" . $value->fvf_main_audit_id;
			// $url_completed = site_url()."admin/web/formviaform/sub/auditedform/detail/".$fvf_main_audit_id."?fvf_sub_form_id=".$value->fvf_sub_form_id."&fvf_sub_audit_id=".$value->fvf_sub_audit_id;
		?>
			<!-- <a href="<?= $url_completed; ?>" style="text-decoration: none;"> -->
			<div class="main-row-div col-md-12">
				<a href="<?= $url_completed; ?>" style="text-decoration: none; display: contents;">
					<div class="col-md-1 col-sm-12">
						<p class="fa fa-cubes" style="background: <?= $color_array[$key]; ?>" aria-hidden="true"></p>
					</div>
					<div class="col-md-10 col-sm-12 text-mainform">
						<strong><?= $value->form_name; ?></strong>
						<br><span>Audited By : <?= $value->audited_by; ?></span>
						<br><span style="color: grey;font-size: 15px;">
							<strong>Last Submitted On :</strong> <?= date("d/m/Y, h:i A", strtotime($value->created_at)); ?>
						</span>
					</div>
				</a>
				<?php if (!empty($value->auditQRcode) && $value->auditQRcode != '') : ?>
					<a href="<?= $value->auditQRcode; ?>" style="display: contents;" target="_blank">
						<!-- <div class="col-md-1 col-sm-12">
							<img class="pl-4 pt-4" src="<?= $value->auditQRcode; ?>" style="display: block;margin-left: auto;margin-right: auto;width: 100%;height: auto;" onclick="window.open(<?= site_url('assets/image_used/logo_name.png'); ?>)" >
						</div> -->
						<div class="col-md-1 col-sm-12">
							<a href="<?= site_url() ?>admin/formviaform/dynamic-qr/<?= $value->fvf_main_audit_id ?>" target="_self">
								<img class="pl-4 pt-4" src="<?= $value->auditQRcode; ?>" style="display: block;margin-left: auto;margin-right: auto;width: 100%;height: auto;" onclick="window.open(<?= site_url('assets/image_used/logo_name.png'); ?>)">
							</a>
						</div>
					</a>
				<?php endif; ?>
			</div>
			<!-- </a> -->
		<?php endforeach; ?>
	</div>
</div>

<?php $this->load->view("layout/footer"); ?>