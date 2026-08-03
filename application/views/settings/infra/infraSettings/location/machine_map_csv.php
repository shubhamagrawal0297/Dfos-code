<?php
$dylabels = $this->Sitefunction->getDynamicLables();
?>
<style>
.form-control{ padding: 6px !important;}
</style>
<?php $this->load->view("layout/header"); ?>
<div class="m-content">
    <?php $this->load->view('digital_twin_new/digital_twin_header'); ?>

    <?php $this->load->view('settings/infra/infraSettings/location/digital_twin_upload_submenu'); ?>

    <div class="m-portlet m-portlet--mobile bg-white mt-20 rounded-12">
        <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <h3 class="m-portlet__head-text">Bulk Machine Map</h3>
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
            <form class="m-form m-form--fit m-form--label-align-right" id="machine_map_csv_form" method="post" action="<?= site_url(); ?>admin/location/csv/map/store" enctype="multipart/form-data">
                <input type="hidden" name="csrf_token" value="<?= $this->security->get_csrf_hash(); ?>" />
                <div class="m-portlet__body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Upload File</label>
                                <input class="form-control m-input" type="file" value="" name="machine_map_csv_file" accept=".csv" required="">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <p class="text-muted mb-2">
                                CSV columns: <strong>machine_id</strong>, <strong>machine_name</strong>, <strong>area_id</strong>, <strong>line_id</strong>, <strong>module_ids</strong>.
                                <strong>machine_name</strong> is for reference; mapping uses <strong>machine_id</strong>. If provided, the name must match the ID.
                                Use <strong>##</strong> to separate multiple module IDs. Use <strong>0</strong> to unassign area or line.
                            </p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="ml-3 mb-3">
                            <button type="button" onclick="window.location.href='<?= site_url(); ?>sample_csv/machine_area_map_sample.csv'" class="btn btn-secondary downloadBtn"><img src="<?=site_url();?>assets/image_used/import.svg">Download sample file</button>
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
