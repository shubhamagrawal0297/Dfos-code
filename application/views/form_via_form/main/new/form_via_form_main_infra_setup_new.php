<?php 
$this->load->view("layout/header");
?>
<!-- #proxyDate@maulik10072024 - add option for month and date in proxy date -->
<style>
    .proxy_options{
        margin-left: 10px; 
        margin-top:3px;
    }
    .btn-primary { background-color: #5670F1 !important;}
</style>
<!-- end#proxyDate -->
<div class="m-content">
    <!-- <h4 style="text-align: center;color: darkblue;"><?=$mainform_data->fvf_main_form_name;?><div>
    </h4> -->

    <div class="row ml-1">
        <a href="<?=site_url();?>admin/formviaform/main/field/sections/<?=$fvf_main_form_id;?>" class="btn btn-white float-left" style="width: 75px;"> Back </a>
    </div>

    <div class="m-portlet m-portlet--mobile bg-white mt-4 rounded-12">
        <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <h3 class="m-portlet__head-text">
                        <!-- Setup Proxy Date and SKU -->
                         Setup Infra Controls ( <?=$mainform_data->fvf_main_form_name;?> )
                    </h3>
                </div>
            </div>
        </div>
        <div class="m-portlet__body">
            <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/formviaform/mainform/infra/store">
                <input type="hidden" name="csrf_token" value="<?=$this->security->get_csrf_hash();?>" />
                <input type="hidden" name="fvf_main_form_id" value="<?=$fvf_main_form_id;?>">
                <div class="m-portlet__body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="form-label">Enable Site</label>
                                <select class="form-control m-select2" name="fvf_main_sites[]" id="site_ids" multiple data-placeholder="Select Site" style="width: 100%">
                                    <option value="">All</option>
                                    <?php foreach($site_list as $key => $value){
                                        $selected = "";
                                        if(in_array($value->site_id, explode(',',$mainform_data->fvf_main_sites))) {
                                            $selected = "selected";
                                        }
                                    ?>
                                        <option value="<?=$value->site_id;?>" <?=$selected;?>><?=$value->site_name;?></option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-10">
                            <div class="form-group mb-0">
                                <div class="m-checkbox-inline mt-2">
                                    <label class="m-checkbox m-checkbox--brand">
                                        <input type="checkbox" value="1" class="checkbox" name="is_fvf_main_site" <?=($mainform_data->is_fvf_main_site == 1) ? "checked": ''; ?>>
                                        Enable <?=$infra_label->site;?>
                                        <span></span>
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2 text-right">
                            <button type="button" class="btn btn-primary get_plants">Fetch Plants</button>
                        </div>
                        <div class="col-md-12 mt-3">
                            <div class="form-group">
                                <label class="form-label">Enable Plant</label>
                                <select class="form-control" name="fvf_main_plants[]" id="plant_ids" multiple data-placeholder="Select Plant" style="width: 100%">
                                    <option value=""></option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-10">
                            <div class="form-group mb-0">
                                <div class="m-checkbox-inline mt-2">
                                    <label class="m-checkbox m-checkbox--brand">
                                        <input type="checkbox" value="1" class="checkbox" name="is_fvf_main_plant" <?=($mainform_data->is_fvf_main_plant == 1) ? "checked": ''; ?>>
                                        Enable <?=$infra_label->plant;?>
                                        <span></span>
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2 text-right">
                            <button type="button" class="btn btn-primary get_areas">Fetch Areas</button>
                        </div>
                        <div class="col-md-12 mt-3">
                            <div class="form-group">
                                <label class="form-label">Enable Area</label>
                                <select class="form-control" name="fvf_main_areas[]" id="area_ids" multiple data-placeholder="Select Area" style="width: 100%">
                                    <option value=""></option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-8">
                            <div class="form-group mb-0">
                                <div class="m-checkbox-inline mt-2">
                                    <label class="m-checkbox m-checkbox--brand">
                                        <input type="checkbox" value="1" class="checkbox" name="is_fvf_main_area" <?=($mainform_data->is_fvf_main_area == 1) ? "checked": ''; ?>>
                                        Enable <?=$infra_label->area;?>
                                        <span></span>
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group float-right">
                                <button type="button" class="btn btn-primary get_lines mr-3">Fetch Lines</button>
                                <button type="button" class="btn btn-primary get_resources">Fetch Resources</button>
                            </div>
                        </div>
                        <div class="col-md-12 mt-3">
                            <div class="form-group">
                                <label class="form-label">Enable Line</label>
                                <select class="form-control" name="fvf_main_lines[]" id="line_ids" multiple data-placeholder="Select Line" style="width: 100%">
                                    <option value=""></option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-10">
                            <div class="form-group mb-0">
                                <div class="m-checkbox-inline mt-2">
                                    <label class="m-checkbox m-checkbox--brand">
                                        <input type="checkbox" value="1" class="checkbox" name="is_fvf_main_line" <?=($mainform_data->is_fvf_main_line == 1) ? "checked": ''; ?>>
                                        Enable <?=$infra_label->line;?>
                                        <span></span>
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2 text-right">
                            <button type="button" class="btn btn-primary get_line_resources">Fetch Resources</button>
                        </div>

                        <div class="col-md-6 mt-3">
                            <div class="form-group">
                                <label class="form-label"> <?=$infra_label->resource;?> Question </label>
                                <input class="form-control m-input" type="text" name="fvf_main_resource_question" value="<?=$mainform_data->fvf_main_resource_question;?>" placeholder="Enter Question">
                            </div>
                        </div>
                        <div class="col-md-6 mt-3">
                            <div class="form-group">
                                <label class="form-label">Enable Resource</label>
                                <select class="form-control" name="fvf_main_resources[]" id="resource_ids" multiple data-placeholder="Select Resource" style="width: 100%">
                                    <option value=""></option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-10">
                            <div class="form-group mb-0">
                                <div class="m-checkbox-inline mt-2">
                                    <label class="m-checkbox m-checkbox--brand">
                                        <input type="checkbox" value="1" class="checkbox" name="is_fvf_main_resource" <?=($mainform_data->is_fvf_main_resource == 1) ? "checked": ''; ?>>
                                        Enable <?=$infra_label->resource;?>
                                        <span></span>
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2 text-right">
                            <button type="button" class="btn btn-primary get_subresources">Fetch Sub Resources</button>
                        </div>

                        <div class="col-md-6 mt-3">
                            <div class="form-group">
                                <label class="form-label"> <?=$infra_label->subresource;?> Question </label>
                                <input class="form-control m-input" type="text" name="fvf_main_subresource_question" value="<?=$mainform_data->fvf_main_subresource_question;?>" placeholder="Enter Question">
                            </div>
                        </div>
                        <div class="col-md-6 mt-3">
                            <div class="form-group">
                                <label class="form-label">Enable Sub Resource</label>
                                <select class="form-control" name="fvf_main_subresources[]" id="subresource_ids" multiple data-placeholder="Select Sub Resource" style="width: 100%">
                                    <option value=""></option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-10">
                            <div class="form-group mb-0">
                                <div class="m-checkbox-inline mt-2">
                                    <label class="m-checkbox m-checkbox--brand">
                                        <input type="checkbox" value="1" class="checkbox" name="is_fvf_main_subresource" <?=($mainform_data->is_fvf_main_subresource == 1) ? "checked": ''; ?>>
                                        Enable <?=$infra_label->subresource;?>
                                        <span></span>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- #proxyDate@maulik10072024 - add option for month and date in proxy date -->
                        <div class="col-md-12 mt-3">
                            <div class="form-group">
                                <label class="form-label"> Proxy Date </label>
                                <input class="form-control m-input" type="text" name="fvf_main_proxydate_question" value="<?=$mainform_data->fvf_main_proxydate_question;?>" placeholder="Proxy Date Question">
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group mb-0">
                                <div class="m-checkbox-inline mt-2" style="float:left">
                                    <label class="m-checkbox m-checkbox--brand">
                                        <input type="checkbox" value="1" class="checkbox" id="is_fvf_main_proxydate" name="is_fvf_main_proxydate" <?=($mainform_data->is_fvf_main_proxydate != 0) ? "checked": ''; ?>>
                                        Enable Proxy Date
                                        <span></span>
                                    </label>
                                </div>
                                
                                <div class="m-radio-inline proxy_options mt-2 ml-4" id="proxy_options" name="proxy_options" style="<?php if ($mainform_data->is_fvf_main_proxydate == 0) {echo 'display:none;';} ?> float:left">
                                    <label class="m-radio">
                                        <input type="radio" name="is_enable_proxy" id="is_enable_month" value="1" <?=($mainform_data->is_fvf_main_proxydate == 1) ? "checked": ''; ?> >
                                        Enable Month
                                        <span></span>
                                    </label>
                                    <label class="m-radio">
                                        <input type="radio" name="is_enable_proxy" id="is_enable_date" value="2" <?=($mainform_data->is_fvf_main_proxydate == 2) ? "checked": ''; ?>>
                                        Enable Date
                                        <span></span>
                                    </label>
                                </div>
                            </div>
                        </div>
                        <!-- end#proxyDate@maulik -->               
                        <div class="col-md-6 mt-3">
                            <div class="form-group">
                                <label class="form-label"> SKU Question </label>
                                <input class="form-control m-input" type="text" name="fvf_main_sku_question" value="<?=$mainform_data->fvf_main_sku_question;?>" placeholder="Enter Question">
                            </div>
                        </div>
                        <div class="col-md-6 mt-3">
                            <div class="form-group">
                                <label class="form-label">Resource Question</label>
                                <select class="form-control" name="fvf_main_skus[]" id="sku_ids" multiple data-placeholder="Select Resource" style="width: 100%">
                                    <option value="">All</option>
                                    <?php foreach($sku_list as $key => $value){
                                        $selected = "";
                                        if(in_array($value->materialtype_id, explode(',',$mainform_data->fvf_main_skus))) {
                                            $selected = "selected";
                                        }
                                    ?>
                                        <option value="<?=$value->materialtype_id;?>" <?=$selected;?>><?=$value->material_type;?></option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-0">
                                <div class="m-checkbox-inline mt-2">
                                    <label class="m-checkbox m-checkbox--brand">
                                        <input type="checkbox" value="1" class="checkbox" name="is_fvf_main_sku" <?=($mainform_data->is_fvf_main_sku == 1) ? "checked": ''; ?>>
                                        Enable SKU
                                        <span></span>
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-0">
                                <div class="m-checkbox-inline mt-2">
                                    <label class="m-checkbox m-checkbox--brand">
                                        <input type="checkbox" value="1" class="checkbox" name="is_sku_planning" <?=($mainform_data->is_sku_planning == 1) ? "checked": ''; ?>>
                                        Enable SKU Model Planning
                                        <span></span>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="m-portlet__foot m-portlet__foot--fit">
                    <div class="m-form__actions">
                        <div class="row">
                            <div class="col-12">
                                <button type="Submit" class="btn btn-success">
                                    Submit
                                </button>
                                <a href="<?= site_url(); ?>admin/formviaform/main/field/setup-infra/<?=$fvf_main_form_id;?>" class="btn btn-secondary">
                                    Cancel
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>


    <!-- Mainform infra start -->
    <?php /*
    <div class="row">
        <div class="col-md-12">
            <a href="<?=site_url();?>admin/formviaform/main/field/sections/<?=$fvf_main_form_id;?>" class="btn btn-primary mb-3">Back</a>
            <div class="m-portlet m-portlet--tab">
                <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/formviaform/mainform/infra/store">
                    <input type="hidden" name="csrf_token" value="<?=$this->security->get_csrf_hash();?>" />
                    <input type="hidden" name="fvf_main_form_id" value="<?=$fvf_main_form_id;?>">
                    <div class="m-portlet__body">
                        <div class="col-12 row">
                            <div class="col-md-10">
                                <label><input type="checkbox" style="width: 16px;height: 16px;" class="" name="is_fvf_main_site" value="1" <?=($mainform_data->is_fvf_main_site == 1) ? "checked": ''; ?>> Enable <?=$infra_label->site;?></label>
                                <select class="form-control" name="fvf_main_sites[]" id="site_ids" multiple="" style="width: 100%">
                                    <option value="">All</option>
                                    <?php foreach($site_list as $key => $value){
                                        $selected = "";
                                        if(in_array($value->site_id, explode(',',$mainform_data->fvf_main_sites))) {
                                            $selected = "selected";
                                        }
                                    ?>
                                        <option value="<?=$value->site_id;?>" <?=$selected;?>><?=$value->site_name;?></option>
                                    <?php } ?>
                                </select>
                            </div>
                            <div class="col-md-2 mt-4">
                                <button type="button" class="btn btn-primary get_plants">Fetch Plants</button>
                            </div>

                            <div class="col-md-10 mt-3">
                                <label><input type="checkbox" style="width: 16px;height: 16px;" class="" name="is_fvf_main_plant" value="1" <?=($mainform_data->is_fvf_main_plant == 1) ? "checked": ''; ?>> Enable <?=$infra_label->plant;?></label>
                                <select class="form-control" name="fvf_main_plants[]" id="plant_ids" multiple="" style="width: 100%">
                                    <option value=""></option>
                                </select>
                            </div>
                            <div class="col-md-2 mt-5">
                                <button type="button" class="btn btn-primary get_areas">Fetch Areas</button>
                            </div>

                            <div class="col-md-10 mt-3">
                                <label><input type="checkbox" style="width: 16px;height: 16px;" class="" name="is_fvf_main_area" value="1" <?=($mainform_data->is_fvf_main_area == 1) ? "checked": ''; ?>> Enable <?=$infra_label->area;?></label>
                                <select class="form-control" name="fvf_main_areas[]" id="area_ids" multiple="" style="width: 100%">
                                    <option value=""></option>
                                </select>
                            </div>
                            <div class="col-md-1 mt-5">
                                <button type="button" class="btn btn-primary get_lines">Fetch Lines</button>
                            </div>
                            <div class="col-md-1 mt-5">
                                <button type="button" class="btn btn-primary get_resources">Fetch Resources</button>
                            </div>

                            <div class="col-md-10 mt-3">
                                <label><input type="checkbox" style="width: 16px;height: 16px;" class="" name="is_fvf_main_line" value="1" <?=($mainform_data->is_fvf_main_line == 1) ? "checked": ''; ?>> Enable <?=$infra_label->line;?></label>
                                <select class="form-control" name="fvf_main_lines[]" id="line_ids" multiple="" style="width: 100%">
                                    <option value=""></option>
                                </select>
                            </div>
                            <div class="col-md-2 mt-5">
                                <button type="button" class="btn btn-primary get_line_resources">Fetch Resources</button>
                            </div>

                            <div class="col-md-2 mt-3">
                                <label><?=$infra_label->resource;?> Question</label>
                                <input type="text" name="fvf_main_resource_question" class="form-control" placeholder="" value="<?=$mainform_data->fvf_main_resource_question;?>" style="width: 100%;">
                            </div>
                            <div class="col-md-8 mt-3">
                                <label><input type="checkbox" style="width: 16px;height: 16px;" class="" name="is_fvf_main_resource" value="1" <?=($mainform_data->is_fvf_main_resource == 1) ? "checked": ''; ?>> Enable <?=$infra_label->resource;?></label>
                                <select class="form-control" name="fvf_main_resources[]" id="resource_ids" multiple="" style="width: 100%">
                                    <option value=""></option>
                                </select>
                            </div>
                            <div class="col-md-2 mt-5">
                                <button type="button" class="btn btn-primary get_subresources">Fetch Sub Resources</button>
                            </div>

                            <div class="col-md-2 mt-3">
                                <label><?=$infra_label->subresource;?> Question</label>
                                <input type="text" name="fvf_main_subresource_question" class="form-control" placeholder="" value="<?=$mainform_data->fvf_main_subresource_question;?>" style="width: 100%;">
                            </div>
                            <div class="col-md-8 mt-3">
                                <label><input type="checkbox" style="width: 16px;height: 16px;" class="" name="is_fvf_main_subresource" value="1" <?=($mainform_data->is_fvf_main_subresource == 1) ? "checked": ''; ?>> Enable <?=$infra_label->subresource;?></label>
                                <select class="form-control" name="fvf_main_subresources[]" id="subresource_ids" multiple="" style="width: 100%">
                                    <option value=""></option>
                                </select>
                            </div>

                            <!-- #proxyDate@maulik10072024 - add option for month and date in proxy date -->
                            <div class="col-md-10 mt-3">
                                <div style="display: flex;" class="proxy">
                                    <label><input id="is_fvf_main_proxydate" type="checkbox" style="width: 16px;height: 16px;" class="" name="is_fvf_main_proxydate" value="1" <?=($mainform_data->is_fvf_main_proxydate != 0) ? "checked": ''; ?>> Enable Proxy Date</label>
                                    <div class="proxy_options" id="proxy_options" name="proxy_options" style="<?php if ($mainform_data->is_fvf_main_proxydate == 0) {echo 'display:none;';} ?>">
                                        <input type="radio" name="is_enable_proxy" id="is_enable_month" value="1" <?=($mainform_data->is_fvf_main_proxydate == 1) ? "checked": ''; ?> style="scale:1.3">&nbsp; Enable Month&nbsp;&nbsp;&nbsp;
                                        <input type="radio" name="is_enable_proxy" id="is_enable_date" value="2" <?=($mainform_data->is_fvf_main_proxydate == 2) ? "checked": ''; ?> style="scale:1.3">&nbsp; Enable Date&nbsp;&nbsp;&nbsp;
                                    </div>
                                </div>
                                <input type="text" name="fvf_main_proxydate_question" class="form-control" placeholder="Proxy Date Question" value="<?=$mainform_data->fvf_main_proxydate_question;?>" style="width: 100%;">
                            </div>
                            <!-- end#proxyDate@maulik -->
                            <div class="col-md-2 mt-3">
                            </div>
                             <div class="col-md-2 mt-3">
                                <label>SKU Question</label>
                                <input type="text" name="fvf_main_sku_question" class="form-control" placeholder="" value="<?=$mainform_data->fvf_main_sku_question;?>" style="width: 100%;">
                            </div>
                            <div class="col-md-8 mt-3">
                                <label><input type="checkbox" style="width: 16px;height: 16px;" class="" name="is_fvf_main_sku" value="1" <?=($mainform_data->is_fvf_main_sku == 1) ? "checked": ''; ?>> Enable SKU</label>
                                <label><input type="checkbox" style="width: 16px;height: 16px;" class="ml-2" name="is_sku_planning" value="1" <?=($mainform_data->is_sku_planning == 1) ? "checked": ''; ?>> Enable SKU Model Planning</label>

                                <select class="form-control" name="fvf_main_skus[]" id="sku_ids" multiple="" style="width: 100%">
                                    <option value="">All</option>
                                    <?php foreach($sku_list as $key => $value){
                                        $selected = "";
                                        if(in_array($value->materialtype_id, explode(',',$mainform_data->fvf_main_skus))) {
                                            $selected = "selected";
                                        }
                                    ?>
                                        <option value="<?=$value->materialtype_id;?>" <?=$selected;?>><?=$value->material_type;?></option>
                                    <?php } ?>
                                </select>
                            </div>

                            <div class="col-12 mt-4">
                                <button type="Submit" class="btn m-btn--pill btn-success btn-lg m-btn m-btn--custom">Submit</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    */ ?>
    <!-- infra end -->
</div>

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/newDesignJsCss");?>
<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>

<script type="text/javascript">
     $("#sku_ids").select2({
        closeOnSelect: false,
        //placeholder:"Select Site"
    })
    $("#site_ids").select2({
        closeOnSelect: false,
        //placeholder:"Select Site"
    })
    .on('select2:selecting', e => $(e.currentTarget).data('scrolltop', $('.select2-results__options').scrollTop()))
    .on('select2:select', e => $('.select2-results__options').scrollTop($(e.currentTarget).data('scrolltop')));
    $("#plant_ids").select2({
        closeOnSelect: false,
        //placeholder:"Select Plants"
    })
    .on('select2:selecting', e => $(e.currentTarget).data('scrolltop', $('.select2-results__options').scrollTop()))
    .on('select2:select', e => $('.select2-results__options').scrollTop($(e.currentTarget).data('scrolltop')));
    $("#area_ids").select2({
        closeOnSelect: false,
        //placeholder:"Select Area"
    })
    .on('select2:selecting', e => $(e.currentTarget).data('scrolltop', $('.select2-results__options').scrollTop()))
    .on('select2:select', e => $('.select2-results__options').scrollTop($(e.currentTarget).data('scrolltop')));

    $("#line_ids").select2({
        closeOnSelect: false
    })
    .on('select2:selecting', e => $(e.currentTarget).data('scrolltop', $('.select2-results__options').scrollTop()))
    .on('select2:select', e => $('.select2-results__options').scrollTop($(e.currentTarget).data('scrolltop')));


    $("#resource_ids").select2({
        closeOnSelect: false,
        //placeholder:"Select Resource"
    })
    .on('select2:selecting', e => $(e.currentTarget).data('scrolltop', $('.select2-results__options').scrollTop()))
    .on('select2:select', e => $('.select2-results__options').scrollTop($(e.currentTarget).data('scrolltop')));
    $("#subresource_ids").select2({
        closeOnSelect: false,
        //placeholder:"Select Sub Resource"
    })
    .on('select2:selecting', e => $(e.currentTarget).data('scrolltop', $('.select2-results__options').scrollTop()))
    .on('select2:select', e => $('.select2-results__options').scrollTop($(e.currentTarget).data('scrolltop')));
</script>
<script type="text/javascript">
    $(document).on('click', '.get_plants', function(e){
        var site_ids = $("#site_ids").val();
        getInfraPlants(site_ids,"#plant_ids");
    });
    $(document).on('click', '.get_areas', function(e){
        var plant_ids = $("#plant_ids").val();
        getInfraAreas(plant_ids,"#area_ids");
    });
    $(document).on('click', '.get_lines', function(e){
        var area_ids = $("#area_ids").val();
        getInfraLines(area_ids,"#line_ids");
    });
    $(document).on('click', '.get_resources', function(e){
        var area_ids = $("#area_ids").val();
        getInfraResources(area_ids,"#resource_ids");
    });

    $(document).on('click', '.get_line_resources', function(e){
        var line_ids = $("#line_ids").val();
        getInfraLineResources(line_ids,"#resource_ids");
    });


    $(document).on('click', '.get_subresources', function(e){
        var resource_ids = $("#resource_ids").val();
        getInfraSubResources(resource_ids,"#subresource_ids");
    });
</script>

<script type="text/javascript">
    $('#sku_ids').on("select2:select", function (e) { 
        var data = e.params.data.text;
        if(data == 'All'){
            $("#sku_ids > option").prop("selected","selected");
            $("#sku_ids").trigger("change");
        }
    });
    $('#site_ids').on("select2:select", function (e) { 
        var data = e.params.data.text;
        if(data == 'All'){
            $("#site_ids > option").prop("selected","selected");
            $("#site_ids").trigger("change");
        }
    });
    $('#plant_ids').on("select2:select", function (e) { 
        var data = e.params.data.text;
        if(data == 'All'){
            $("#plant_ids > option").prop("selected","selected");
            $("#plant_ids").trigger("change");
        }
    }).trigger("change");
    $('#area_ids').on("select2:select", function (e) { 
        var data = e.params.data.text;
        if(data == 'All'){
            $("#area_ids > option").prop("selected","selected");
            $("#area_ids").trigger("change");
        }
    }).trigger("change");
    $('#line_ids').on("select2:select", function (e) { 
        var data = e.params.data.text;
        if(data == 'All'){
            $("#line_ids > option").prop("selected","selected");
            $("#line_ids").trigger("change");
        }
    }).trigger("change");
    $('#resource_ids').on("select2:select", function (e) { 
        var data = e.params.data.text;
        if(data == 'All'){
            $("#resource_ids > option").prop("selected","selected");
            $("#resource_ids").trigger("change");
        }
    }).trigger("change");
    $('#subresource_ids').on("select2:select", function (e) { 
        var data = e.params.data.text;
        if(data == 'All'){
            $("#subresource_ids > option").prop("selected","selected");
            $("#subresource_ids").trigger("change");
        }
    }).trigger("change");
</script>

<script type="text/javascript">
    $(document).ready(function() {
    $('#is_min_max_sku').change(function() {
        if(this.checked){
            alert("Ensure that you have marked 'enabled SKU' in the infrastructure and 'Show (Min, Max, Avg)' in the checksheet control.");
        }
    });
});
</script>
<?php
    $array_pass['checksheet_sites'] = $mainform_data->fvf_main_sites;
    $array_pass['checksheet_plants'] = $mainform_data->fvf_main_plants;
    $array_pass['checksheet_areas'] = $mainform_data->fvf_main_areas;
    $array_pass['checksheet_lines'] = $mainform_data->fvf_main_lines;
    $array_pass['checksheet_resources'] = $mainform_data->fvf_main_resources;
    $array_pass['checksheet_subresources'] = $mainform_data->fvf_main_subresources;
    $array_pass['is_sub_resource'] = 1;
    $array_pass['is_select_call'] = 0;
    $this->load->view("audit/question/infra_js",$array_pass);
?>
<!-- #proxyDate@maulik10072024 - add option for month and date in proxy date -->
<script type="text/javascript">
    $("#is_fvf_main_proxydate").change(function(){
        // $(".proxy_options").toggle();
        if ($(this).prop('checked')) {
            $(this).closest('.form-group').find('.proxy_options').show(); //@Maulik@11062024 - show value and alphanumeric radio buttons
            $(this).closest('.form-group').find('.proxy_options input[type=radio]:first').prop("checked", true); //@Maulik@11062024 - mark checked default
        } else {
            $(this).closest('.form-group').find('.proxy_options').hide();
        }
    })
</script>
<!-- end#proxyDate@maulik -->