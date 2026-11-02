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

    <div class="m-portlet m-portlet--mobile bg-white mt-20 rounded-12">
        <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <h3 class="m-portlet__head-text">
                        Digital Audit
                    </h3>

                </div>
                <div style="float: right; margin-top: -50px;">
                    <a href="<?= site_url(); ?>admin/formviaform/gui/flow-new/view-controls/<?= $fvf_main_form_id ?>" style="background-color:#F2F3F8;" class="btn btn-white mb-3">Back</a>
                </div>
            </div>
        </div>
        <div class="m-portlet__body">
            <?php $this->load->view("layout/flash_messages"); ?>
            <form method="post" action="<?= site_url(); ?>admin/formviaform/digitalaudit/store" enctype="multipart/form-data">
                <input type="hidden" name="fvf_main_form_id" value="<?= $fvf_main_form_id; ?>">
                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                <div class="m-portlet__body">
                    <div class="row p-2">
                        <div class="col-md-12">
                            <label class="form-label">Select File</label>
                            <input type="file" name="auditfile" class="form-control" value="">
                        </div>

                    </div>
                </div>
                <div class="m-portlet__foot m-portlet__foot--fit">
                    <div class="m-form__actions">
                        <div class="row">
                            <div class="col-12">
                                <button type="button" class="btn btn-secondary hidden" onclick="location.reload();">Cancel</button>
                                

                                <button type="submit" class="btn btn-success hidden">Submit</button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>


</div>
<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view("layout/newDesignJsCss"); ?>