<?php 

$this->load->view("layout/flash_messages"); ?>
<form method="post" action="<?=site_url();?>admin/dynamiclabelnew/dynamiclabelstore">
    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
    <input type="hidden" name="module_id" value="<?=$module_id;?>">
    <input type="hidden" name="label_type" value="<?=$label_type;?>">

    <style type="text/css">.table th{font-weight: bold;}</style>
    <div class="m-portlet__body">
        <table class="table table-bordered resourceTbl" id="mytab" style="width:100%">
            <thead>
                <tr>
                    <th>Label Name</th>
                    <th>Web Name</th>
                    <th>App Name</th>
                    <th class="isvisible">Is Display</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    foreach($dynamicLabel as $key => $value): ?>
                <tr>
                    <input type="hidden" name="id[]" value="<?=$value->id;?>">
                    <td><?=$value->label_name;?><?=(strpos($value->label_slug, 'pdf_') !== false)?' (PDF)':''?><?=($value->label_slug === 'main_form_answer')?' (For Filter Popup)':''?></td>
                    <td>
                        <input type="text" class="form-control m-input" name="web_name[<?=$value->id;?>]" value="<?=($value->web_name !== NULL) ? $value->web_name : $value->label_name;?>">
                    </td>
                    <td>
                        <input type="text" class="form-control m-input" name="app_name[<?=$value->id;?>]" value="<?=($value->app_name !== NULL) ? $value->app_name : $value->label_name;?>">
                    </td>
                    
                    <td class="isvisible">
                        <?php if($value->is_on_off == 1):?>
                        <!-- <input type="checkbox" name="is_column_display[<?=$value->id;?>]" value="1" <?=$value->is_column_display || !$value->dynamic_label_modulwise_id ? "checked" : "";?>  style="width: 20px;height: 20px;"> -->
                        <span class="m-switch m-switch--outline m-switch--warning">
                            <?php
                            //@kiran@09092025#ncassigntab_itc - Default off labels
                            $defaultofflabels = ['tab_nc_assign','data_model','show_nextsecondary_ttmcard','show_ttm_line_filter','show_ttm_audit_date_filter'];
                            $isdefaultOff = false;
                            if(in_array($value->label_slug,$defaultofflabels) && $value->is_column_display == null){
                                $isdefaultOff = true;
                            }
                            //end@kiran
                            ?>
                            <label>
                                <input type="checkbox" value="1" name="is_column_display[<?=$value->id;?>]" rel="${detail.material_status}" <?= ($value->is_column_display || !$value->dynamic_label_modulwise_id) && !$isdefaultOff ? "checked" : "";?>>
                                <span></span>
                            </label>
                        </span>
                        <?php else:?>
                            <input type="hidden" name="is_column_display[<?=$value->id;?>]" value="1">
                        <?php endif;?>
                    </td>
                </tr>
                <?php endforeach;?>
                <?php if(!$dynamicLabel): ?>
                    <tr>
                        <td colspan="3"><center>No record found</center></td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="m-portlet__foot m-portlet__foot--fit">
        <div class="m-form__actions">
            <div class="row">
                <div class="col-md-12">
                    <button type="submit" class="btn btn-success">Submit</button>
                </div>
            </div>
        </div>
    </div>
</form>

<?php 
    $columnadd = $this->input->get("columnadd");
    if($columnadd):
?>

<hr>

<h4 class="mt-3 mb-3">Create Default Columns</h4>
<?php if($this->session->flashdata('success_defaultcolumn')) { ?>
    <div class="alert-success" style="margin-top: 15px; padding: 5px;text-align:center;font-size: 16px;">
        <?php echo $this->session->flashdata('success_defaultcolumn'); ?>
    </div> 
<?php } ?>
<?php if($this->session->flashdata('error_defaultcolumn')) { ?>
    <div class="alert-danger" style="margin-top: 15px; padding: 5px;text-align:center;font-size: 16px;">
        <?php echo $this->session->flashdata('error_defaultcolumn'); ?>
    </div> 
<?php } ?>
<form  method="post" action="<?=site_url();?>admin/dynamiclabelnew/store">
    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
    <input type="hidden" name="label_type" value="<?=$label_type;?>">
    <input type="hidden" name="module_id" value="<?=$module_id;?>">
    <div class="row">
        <div class="col-md-4">
            <label class="form-label">Plateform Type</label>
            <select name="platform_type" class="form-control">
                <option value="1" selected>Both</option>
                <option value="2">Web</option>
                <option value="3">App</option>
            </select>
            <!-- <input type="text" name="plateform_type" class="form-control" value=""> -->
        </div>
        <div class="col-md-4">
            <label class="form-label">Label Slug</label>
            <input type="text" name="label_slug" class="form-control" value="">
        </div>
        <div class="col-md-4">
            <label class="form-label">Default Label Name</label>
            <input type="text" name="label_name" class="form-control" value="">
        </div>
        <div class="col-md-4 mt-4">
            <button type="submit" class="btn btn-primary">Submit</button>
        </div>
    </div>
</form>

<?php endif; ?>