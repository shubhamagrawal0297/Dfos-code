<?php 
$this->load->view("layout/header");
?>
<style type="text/css">
    .radiostyle{
        width: 20px;
        height: 20px;
    }
    .radiostylename{
        font-size: 16px;
        margin-left: 10px;
        vertical-align: super;
    }
</style>
<div class="m-content">
    <div class="row">
        <div class="col-md-12">
            <a href="<?=site_url();?>admin/formviaform/gui/flow" class="btn btn-primary mb-3">Back</a>
            <div class="m-portlet m-portlet--tab">
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title">
                            <span class="m-portlet__head-icon m--hide">
                                <i class="la la-gear"></i>
                            </span>
                            <h3 class="m-portlet__head-text">
                                Form Listing Style : <?=$moduledata->module_name;?>
                            </h3>
                        </div>
                    </div>
                </div>
                <div class="m-portlet__body">
                    <div class="row col-md-12">
                        <form method="post" action="<?=site_url();?>admin/module/settings/audit-form-style-store">
                            <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                            <input type="hidden" name="module_id" value="<?=$moduledata->module_id;?>">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <input type="radio" class="mt-3 radiostyle" name="audit_form_style" value="0" <?=$moduledata->audit_form_style == 0 ? 'checked' : '';?> /><span class="radiostylename">Single Column</span><br>
                                    <input type="radio" class="mt-3 radiostyle" name="audit_form_style" value="1" <?=$moduledata->audit_form_style == 1 ? 'checked' : '';?> /><span class="radiostylename">Two Column</span><br>
                                    <input type="radio" class="mt-3 radiostyle" name="audit_form_style" value="2" <?=$moduledata->audit_form_style == 2 ? 'checked' : '';?> /><span class="radiostylename">Three Column</span><br>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <button type="submit" class="btn btn-primary">Submit</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<?php $this->load->view("layout/footer");?>