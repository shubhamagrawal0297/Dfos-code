
<?php
$this->load->view("layout/header");
?>
<style>
    .mt-2 {
        margin-top: 2.5rem !important;
    }
</style>
<div class="m-content">
    <!-- <a href="<?= site_url(); ?>admin/formviaform/gui/flow" class="btn btn-primary mb-2 ml-0">BACK</a> -->
    <a href="<?= site_url(); ?>admin/formviaform/gui/flow-new/view-controls/<?= $fvf_main_form_id ?>" class="btn btn-primary mb-3">Back</a>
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
                                Digital Audit
                            </h3>
                        </div>
                    </div>
                </div>
                <?php $this->load->view("layout/flash_messages"); ?>
                <form method="post" action="<?= site_url(); ?>admin/formviaform/digitalaudit/store" enctype="multipart/form-data">
                    <input type="hidden" name="fvf_main_form_id" value="<?= $fvf_main_form_id; ?>">
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                    <div class="m-portlet__body">
                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label">Select File</label>
                                <input type="file" name="auditfile" class="form-control" value="">
                            </div>
                            <div class="col-md-4 mt-2">
                                <button type="submit" class="btn btn-primary">Submit</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php $this->load->view("layout/footer"); ?>
