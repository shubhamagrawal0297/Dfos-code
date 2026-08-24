<?php 
$this->load->view("layout/header");
?>
<div class="m-content">
    <div class="row">
        <div class="col-md-12">
            <div class="m-portlet m-portlet--tab">
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title" style="float:left;">
                            <span class="m-portlet__head-icon m--hide">
                                <i class="la la-gear"></i>
                            </span>
                            <h3 class="m-portlet__head-text">
                                Checksheet Unique Number 
                            </h3>
                        </div>
                        <div class="mt-3" style="text-align:right;">
                        	<button type="button" class="btn btn-secondary" onclick="history.go(-1)">Back</button>
                        </div>
                    </div>
                </div>
                <?php $this->load->view("layout/flash_messages"); ?>
                <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url('admin/web/formviaform/main/scan-unique-number-submit');?>">
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                    <div class="m-portlet__body">
                        <div class="form-group">
                            <div class="col-md-12">
                                <div class="form-group m-form__group row">
                                    <label for="example-text-input" class="form-label">
                                        Enter Checksheet Unique Number
                                    </label>
                                    <input type="text" name="form_unique_number" value="" id="form_unique_number" class="form-control" autofocus required>
                                </div>
                            </div>
                        </div>
                        <div class="m-portlet__foot m-portlet__foot--fit">
                            <div class="m-form__actions">
                                <div class="row">
                                    <div class="col-10">
                                        <button type="Submit" class="btn btn-primary">Submit</button>
                                        <button type="button" class="btn btn-secondary" onclick="history.go(-1)"> Cancel</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php $this->load->view("layout/footer");?>
<?php $this->load->view('form_via_form/webaudit/main/formviaform_ifblock_status_apicall'); ?>