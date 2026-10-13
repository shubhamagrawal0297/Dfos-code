<?php 
$this->load->view("layout/header");
?>

<div class="m-content">
    <h4 style="text-align: center;color: darkblue;"><?=$mainform_data->fvf_main_form_name;?><div>
    </h4>
    <!-- Mainform infra start -->
    <div class="row">
        <div class="col-md-12">
            <a href="<?=site_url();?>admin/formviaform/main/field/create/new/sectionwise/<?=$fvf_main_form_id;?>" class="btn btn-secondary mb-2 ml-0">Back</a>
            <div class="m-portlet m-portlet--tab">
                <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/formviaform/mainform/infra/store">
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                    <input type="hidden" name="fvf_main_form_id" value="<?=$fvf_main_form_id;?>">
                    <div class="m-portlet__body">
                        <div class="col-12 row">
                            <div class="col-md-3">
                                <label><input type="checkbox" style="width: 16px;height: 16px;" class="" name="is_fvf_main_site" value="1" <?=($mainform_data->is_fvf_main_site == 1) ? "checked": ''; ?>> Enable <?=$infra_label->site;?></label>
                                <select class="form-control" name="fvf_main_sites[]" id="site_ids" multiple="">
                                    <option value=""></option>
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
                            <div class="col-md-9">
                                <label><input type="checkbox" style="width: 16px;height: 16px;" class="" name="is_fvf_main_plant" value="1" <?=($mainform_data->is_fvf_main_plant == 1) ? "checked": ''; ?>> Enable <?=$infra_label->plant;?></label>
                                <select class="form-control" name="fvf_main_plants[]" id="plant_ids" multiple="">
                                    <option value=""></option>
                                </select>
                            </div>
                            <div class="col-md-12 mt-3">
                                <label><input type="checkbox" style="width: 16px;height: 16px;" class="" name="is_fvf_main_area" value="1" <?=($mainform_data->is_fvf_main_area == 1) ? "checked": ''; ?>> Enable <?=$infra_label->area;?></label>
                                <select class="form-control" name="fvf_main_areas[]" id="area_ids" multiple="">
                                    <option value=""></option>
                                </select>
                            </div>
                            <div class="col-md-3 mt-3">
                                <label><?=$infra_label->resource;?> Question</label>
                                <input type="text" name="fvf_main_resource_question" class="form-control" placeholder="" value="<?=$mainform_data->fvf_main_resource_question;?>" style="width: 100%;">
                            </div>
                            <div class="col-md-9 mt-3">
                                <label><input type="checkbox" style="width: 16px;height: 16px;" class="" name="is_fvf_main_resource" value="1" <?=($mainform_data->is_fvf_main_resource == 1) ? "checked": ''; ?>> Enable <?=$infra_label->resource;?></label>
                                <select class="form-control" name="fvf_main_resources[]" id="resource_ids" multiple="">
                                    <option value=""></option>
                                </select>
                            </div>
                            <div class="col-md-3 mt-3">
                                <label><?=$infra_label->subresource;?> Question</label>
                                <input type="text" name="fvf_main_subresource_question" class="form-control" placeholder="" value="<?=$mainform_data->fvf_main_subresource_question;?>" style="width: 100%;">
                            </div>
                            <div class="col-md-9 mt-3">
                                <label><input type="checkbox" style="width: 16px;height: 16px;" class="" name="is_fvf_main_subresource" value="1" <?=($mainform_data->is_fvf_main_subresource == 1) ? "checked": ''; ?>> Enable <?=$infra_label->subresource;?></label>
                                <select class="form-control" name="fvf_main_subresources[]" id="subresource_ids" multiple="">
                                    <option value=""></option>
                                </select>
                            </div>
                            <div class="col-md-3 mt-3">
                                <label><input type="checkbox" style="width: 16px;height: 16px;" class="" name="is_fvf_main_proxydate" value="1" <?=($mainform_data->is_fvf_main_proxydate == 1) ? "checked": ''; ?>> Enable Proxy Date</label>
                                <input type="text" name="fvf_main_proxydate_question" class="form-control" placeholder="Proxy Date Question" value="<?=$mainform_data->fvf_main_proxydate_question;?>" style="width: 100%;">
                            </div>
                            <div class="col-2 mt-3">
                                <button type="Submit" class="btn btn-success mt-4">Submit</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- infra end -->
</div>

<?php $this->load->view("layout/footer");?>
<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>

<script type="text/javascript">
    $("#site_ids").select2({
        placeholder:"Select Sites"
    });
    $("#plant_ids").select2({
        placeholder:"Select Plants"
    });
    $("#area_ids").select2({
        placeholder:"Select Area"
    });
    $("#resource_ids").select2({
        placeholder:"Select Resource"
    });
    $("#subresource_ids").select2({
        placeholder:"Select Sub Resource"
    });
</script>

<?php
    $array_pass['checksheet_sites'] = $mainform_data->fvf_main_sites;
    $array_pass['checksheet_plants'] = $mainform_data->fvf_main_plants;
    $array_pass['checksheet_areas'] = $mainform_data->fvf_main_areas;
    $array_pass['checksheet_resources'] = $mainform_data->fvf_main_resources;
    $array_pass['checksheet_subresources'] = $mainform_data->fvf_main_subresources;
    $array_pass['is_sub_resource'] = 1;
    $this->load->view("audit/question/infra_js",$array_pass);
?>