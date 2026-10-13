<?php
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
$dylabels = $this->Sitefunction->getDynamicLables();
?>
<style>
.form-control{ padding: 6px !important;}
</style>
<?php $this->load->view("layout/header"); ?>
<div class="m-content">
    <?php $this->load->view('digital_twin_new/digital_twin_header'); ?>

    <!-- Sub menu @bhavesh30052025 -->
	<?php $this->load->view('settings/infra/infraSettings/location/digital_twin_upload_submenu'); ?>
	<!-- End Sub menu -->

    <div class="m-portlet m-portlet--mobile bg-white mt-20 rounded-12">
        <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <h3 class="m-portlet__head-text">Bulk Tags Upload</h3>
                </div>
            </div>
        </div>
        <?php if ($this->session->flashdata('success_csv')) { ?>
            <div class="alert-success" style="margin-top: 15px; padding: 5px;text-align:center;">
                <?php echo $this->session->flashdata('success_csv'); ?>
            </div>
        <?php  } ?>
        <?php if ($this->session->flashdata('error_csv')) {  ?>
            <div class="alert-danger" style="margin-top: 15px; padding: 5px;text-align:center;">
                <?php echo $this->session->flashdata('error_csv'); ?>
            </div>
        <?php } ?>

        <div class="m-portlet__body">
            <!--begin::Form-->
            <form class="m-form m-form--fit m-form--label-align-right" id="location_csv_form" method="post" action="<?= site_url(); ?>admin/resource/tag/csv/store" enctype="multipart/form-data">
                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                <div class="m-portlet__body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Upload File</label>
                                <input class="form-control m-input" type="file" value="" name="tag_csv_file" placeholder="Upload Department" accept=".csv" required="">
                                <!-- <a href="<?= site_url(); ?>sample_csv/location_sample.csv" download>Download sample file</a> -->
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Resource</label>
                                <select class="form-control m-select2" placeholder="Resource" id="resource_id" name="resource_id" style="width:100%;" required >
                                    <?php foreach ($location_list as $key => $value) { ?>
                                        <option value="<?= $value->location_id; ?>"><?= $value->location_name; ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="ml-3 mb-3">
                            <button type="button" onclick="window.location.href='<?= site_url(); ?>sample_csv/tags_sample.csv'" download="" class="btn btn-secondary downloadBtn"><img src="<?=site_url();?>assets/image_used/import.svg">Download sample file</button>
                        </div>
                    </div>
                </div>
                <div class="m-portlet__foot m-portlet__foot--fit">
                    <div class="m-form__actions">
                        <div class="row">
                            <div class="col-12">
                                <button type="Submit" class="btn btn-success"> Submit </button>
                                <button type="button" onclick="window.location.href='<?= site_url(); ?>admin/digital-twin-new/machines'" class="btn btn-secondary">Cancel</button>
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

<script src="<?= site_url(); ?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>

<script type="text/javascript">

    $('#resource_id').select2({
        placeholder: "Select Resource"
    });
</script>