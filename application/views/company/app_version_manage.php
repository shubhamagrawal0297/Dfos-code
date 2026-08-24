<?php $this->load->view('layout/header');?>
<div class="m-content">
	<div class="row">
        <div class="col-md-12">
            <div class="m-portlet m-portlet--tab">
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title">
                            <span class="m-portlet__head-icon m--hide">
                                <i class="la la-gear"></i>
                            </span>
                            <h3 class="m-portlet__head-text">
                                Version Update : <label>Last Updated : <?=$version_data->created_at;?></label>
                            </h3>
                        </div>
                    </div>
                </div>
                <?php $this->load->view("layout/flash_messages"); ?>
				<form class="m-login__form m-form" action="<?=site_url();?>admin/app-version/store" method="post">

					<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
					<input type="hidden" name="industry_id" value="<?=$version_data->id;?>">

					<div class="m-portlet__body">
						<div class="row">
							<div class="row col-md-12 industryAdd">
								<div class="col-md-3">
									<div class="form-group">
										<label>Android</label>
										<input class="form-control m-input" type="number" placeholder="Android version" name="android" value="<?=$version_data->android;?>" min="0" max="100" step="0.01" required>
									</div>
								</div>
								<div class="col-md-3">
									<div class="form-group">
										<label>Ios</label>
										<input class="form-control m-input" type="number" placeholder="ios version" name="ios" value="<?=$version_data->ios;?>" min="0" max="100" step="0.01" required>
									</div>
								</div>
								<div class="col-md-6 mt-4">
	                                <button type="Submit" class="btn btn-success">Submit</button>
	                            </div>
							</div>
						</div>
					</div>
				</form>
            </div>
        </div>
    </div>
</div>
<?php $this->load->view('layout/footer');?>