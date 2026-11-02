<?php
    $this->load->view("layout/header");
?>
<style type="text/css">
	.action-switch {
		float: right;
		margin-top: -50px;
	}
	#tags_csv { padding: 8px;}
	.hidden{
        visibility:hidden;
    }
</style>
<div class="m-content">
	<div class="m-portlet m-portlet--mobile bg-white mt-20 rounded-12">
		<div class="m-portlet__head">
			<div class="m-portlet__head-caption">
				<div class="m-portlet__head-title">
					<span class="m-portlet__head-icon m--hide">
						<i class="la la-gear"></i>
					</span>
					<h3 class="m-portlet__head-text">
						<?=!empty($data_model) ? htmlspecialchars((string) $data_model->data_model_name, ENT_QUOTES, 'UTF-8').' / ' : '';?>Tags CSV Upload
					</h3>
				</div>
				<div class="action-switch">
					<a href="<?= site_url('admin/data/model/tags/add/'); ?><?=$data_model_id;?>" class="btn btn-white hidden" style="background-color: #F8FAFC !important; margin-left: 7px; width:75px;" >Back</a>
				</div>
			</div>
		</div>
		<div class="m-portlet__body">
			<?php $this->load->view("layout/flash_messages"); ?>
			<form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?= site_url('admin/data_model/DataModelController/uploadDataModelTagsCSV'); ?>" id="userInsert" novalidate enctype="multipart/form-data">
				<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                <input type="hidden" value="<?=$data_model_id;?>" id="data_model_id" name="data_model_id">
				<div class="m-portlet__body">
					<div class="row">
						<div class="col-md-8">
                            <div class="form-group">
                                <label class="form-label">Upload File</label>
                                <input class="form-control m-input" type="file" accept=".csv" id="tags_csv" name="tags_csv" required="">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <button type="button" onclick="window.location.href='<?php echo base_url(); ?>sample_csv/data_model_tags_sample.csv'" download="" class="btn btn-secondary downloadBtn" style="margin-top: 30px;"><img src="<?=site_url();?>assets/image_used/import.svg">Download sample file</button>
                        </div>
					</div>
				</div>
				<div class="m-portlet__foot m-portlet__foot--fit">
                    <div class="m-form__actions">
                        <div class="row">
                            <div class="col-12">
								<button type="Submit" class="btn btn-success hidden">
                                    Upload
                                </button>
                                <button type="button" onclick="window.location.href='<?=site_url('admin/data/model/tag/csv_upload/');?><?=$data_model_id;?>'" class="btn btn-secondary hidden">Cancel</button>
							</div>
						</div>
					</div>
				</div>
			</form>
		</div>
	</div>
</div>
<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view("layout/newDesignJsCss");?>
<script>
	$(document).ready(function () {
        $('.hidden').css('visibility', 'visible');
    });
</script>


