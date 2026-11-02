<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$company_id = $this->session->userdata('company_data')['company_id'];
$selected_val = '';
?>
<?php $this->load->view("layout/header");?>
<link href="<?=site_url();?>assets/css/email.multiple.css" rel="stylesheet" type="text/css" />
<!-- production -->
<div class="m-content">

    <!-- DownTime -->
    <div class="m-portlet m-portlet--mobile">
         <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <h3 class="m-portlet__head-text">
                        <?=(!empty($moduleData) ? $moduleData->module_name : '');?> / <?=(!empty($resource_list) ? $resource_list->location_name : '');?> / DownTime
                    </h3>
                </div>
            </div>
        </div>
        <div class="m-portlet__body">
            <?php // $this->load->view("layout/flash_messages"); ?>
            <div id="questionListFilter">
                <form method="post" action="<?=site_url('admin/module/ModuleController/addAPQKPI');?>" >
                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                <input type="hidden" name="kpi_type" value="downtime">
                <input type="hidden" name="module_id" value="<?=$module_id;?>">
                <input type="hidden" name="resource_id" value="<?=$resource_id;?>">
                <!-- <div class="table-responsive"> -->
                <table id="sample_2" class="table-bordered display nowrap" style="width:100%;table-layout: fixed;">
                    <thead>
                        <tr>
                            <th width="5%;">Status</th>
                            <th width="5%;">Mobile View</th>
                            <th width="5%;">Top Fill</th>
                            <th>Group</th>
                            <th>Label</th>
                            <th>Order</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($downtime_kpi)) { ?>
                        <tr>
                           <td style="text-align: center;">
                                <input type="hidden" name="id" value="<?=$downtime_kpi->kpi_id;?>" >
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="status" <?=(!empty($downtime_kpi->status) && $downtime_kpi->status == 1 ? 'checked' : '');?>  style="margin-top: 12px;" >
                                </div>
                           </td>
                           <td style="text-align: center;">
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="mobile_view" <?=(!empty($downtime_kpi->mobile_view) && $downtime_kpi->mobile_view == 1 ? 'checked' : '');?>  style="margin-top: 12px;" >
                                </div>
                           </td>
                           <td style="text-align: center;">
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="top_fill" <?=(!empty($downtime_kpi->top_fill) && $downtime_kpi->top_fill == 1 ? 'checked' : '');?>  style="margin-top: 12px;" >
                                </div>
                           </td>
                           <td>
                                <select class="form-control m-input" name="group_id" >
                                    <option value="">Select Group</option>
                                    <?php if(!empty($group_list)) {
                                        foreach ($group_list as $gkey => $grow) { ?>
                                            <option value="<?=$grow->group_id;?>" <?=(!empty($downtime_kpi->group_id) && $downtime_kpi->group_id ==  $grow->group_id ? 'selected' : '');?> ><?=$grow->group_name;?></option>
                                        <?php }
                                    } ?>
                                </select>
                           </td>
                            <td>
                               <input type="text" class="form-control m-input" value="<?=(!empty($downtime_kpi->kpi_label) ? $downtime_kpi->kpi_label : '');?>" name="kpi_label" >
                            </td>
                           <td>
                               <input type="number" class="form-control m-input" value="<?=(!empty($downtime_kpi->kpi_order) ? $downtime_kpi->kpi_order : '');?>" name="kpi_order" >
                           </td>
                        </tr>
                        <?php }else{ ?>
                        <tr>
                            <td style="text-align: center;">
                                <input type="hidden" name="id" value="" >
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="status" style="margin-top: 12px;" >
                                </div>
                            </td>
                            <td style="text-align: center;">
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="mobile_view"  style="margin-top: 12px;" >
                                </div>
                           </td>
                            <td style="text-align: center;">
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="top_fill" style="margin-top: 12px;" >
                                </div>
                           </td>
                           <td>
                                <select class="form-control m-input" name="group_id" >
                                    <option value="">Select Group</option>
                                    <?php if(!empty($group_list)) {
                                        foreach ($group_list as $gkey => $grow) { ?>
                                            <option value="<?=$grow->group_id;?>" <?=(!empty($row->group_id) && $row->group_id ==  $grow->group_id ? 'selected' : '');?> ><?=$grow->group_name;?></option>
                                        <?php }
                                    } ?>
                                </select>
                           </td>
                            <td>
                               <input type="text" class="form-control m-input" name="kpi_label" >
                            </td>
                           <td>
                               <input type="number" class="form-control m-input" value="" name="kpi_order" >
                           </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
                <div class="group-btn" style="text-align: right;margin-top: 15px;">
                    <input class="btn btn-success m-btn" type="submit" name="submit" value="Submit">
                </div>
                </form>
            </div>
        </div>
    </div>
    <!-- Availablity (%) -->
    <div class="m-portlet m-portlet--mobile">
         <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <h3 class="m-portlet__head-text">
                        <?=(!empty($moduleData) ? $moduleData->module_name : '');?> / <?=(!empty($resource_list) ? $resource_list->location_name : '');?> / Availablity (%)
                    </h3>
                </div>
            </div>
          
        </div>
        <div class="m-portlet__body">
            <?php //$this->load->view("layout/flash_messages"); ?>
            <div id="questionListFilter">
                <form method="post" action="<?=site_url('admin/module/ModuleController/addAPQKPI');?>" >

                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                <input type="hidden" name="kpi_type" value="availablity">
                <input type="hidden" name="module_id" value="<?=$module_id;?>">
                <input type="hidden" name="resource_id" value="<?=$resource_id;?>">
                <div class="table-responsive">
                <table id="sample_4" class="table-bordered display nowrap" style="width:100%;table-layout: fixed;">
                    <thead>
                        <tr>
                            <th width="5%;">Status</th>
                            <th width="5%;">Mobile View</th>
                            <th width="5%;">Top Fill</th>
                            <th>Group</th>
                            <th>Label</th>
                            <th>Actual Production</th>
                            <th>Order</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($availablity_kpi)) { ?>
                        <tr>
                           <td style="text-align: center;">
                                <input type="hidden" name="id" value="<?=$availablity_kpi->kpi_id;?>" >
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="status" <?=(!empty($availablity_kpi->status) && $availablity_kpi->status == 1 ? 'checked' : '');?>  style="margin-top: 12px;" >
                                </div>
                           </td>
                           <td style="text-align: center;">
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="mobile_view" <?=(!empty($availablity_kpi->mobile_view) && $availablity_kpi->mobile_view == 1 ? 'checked' : '');?>  style="margin-top: 12px;" >
                                </div>
                           </td>
                           <td style="text-align: center;">
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="top_fill" <?=(!empty($availablity_kpi->top_fill) && $availablity_kpi->top_fill == 1 ? 'checked' : '');?>  style="margin-top: 12px;" >
                                </div>
                           </td>
                           <td>
                                <select class="form-control m-input" name="group_id" >
                                    <option value="">Select Group</option>
                                    <?php if(!empty($group_list)) {
                                        foreach ($group_list as $gkey => $grow) { ?>
                                            <option value="<?=$grow->group_id;?>" <?=(!empty($availablity_kpi->group_id) && $availablity_kpi->group_id ==  $grow->group_id ? 'selected' : '');?> ><?=$grow->group_name;?></option>
                                        <?php }
                                    } ?>
                                </select>
                           </td>
                            <td>
                               <input type="text" class="form-control m-input" value="<?=(!empty($availablity_kpi->kpi_label) ? $availablity_kpi->kpi_label : '');?>" name="kpi_label" >
                            </td>
                           <td>
                                <select class="form-control m-input m-select2 DynamicSelect " name="actual_production_tag" >
                                    <option value="">Select tags</option>
                                    <?php if(!empty($counter_tag)) {
                                        foreach ($counter_tag as $akey => $arow) { ?>
                                            <option value="<?=$arow->tag_id;?>" <?=(!empty($availablity_kpi) && $availablity_kpi->actual_production_tag == $arow->tag_id ? 'selected' : '');?> ><?=$arow->tag_id;?> - <?=$arow->tag_type;?></option>
                                        <?php }
                                    } ?>
                                </select>
                           </td>

                           <td>
                               <input type="number" class="form-control m-input" value="<?=(!empty($availablity_kpi->kpi_order) ? $availablity_kpi->kpi_order : '');?>" name="kpi_order" >
                           </td>
                        </tr>
                        <?php }else{ ?>
                        <tr>
                            <td style="text-align: center;">
                                <input type="hidden" name="id" value="" >
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="status" style="margin-top: 12px;" >
                                </div>
                            </td>
                            <td style="text-align: center;">
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="mobile_view" style="margin-top: 12px;" >
                                </div>
                           </td>
                            <td style="text-align: center;">
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="top_fill"  style="margin-top: 12px;" >
                                </div>
                           </td>
                           <td>
                                <select class="form-control m-input" name="group_id" >
                                    <option value="">Select Group</option>
                                    <?php if(!empty($group_list)) {
                                        foreach ($group_list as $gkey => $grow) { ?>
                                            <option value="<?=$grow->group_id;?>" <?=(!empty($row->group_id) && $row->group_id ==  $grow->group_id ? 'selected' : '');?> ><?=$grow->group_name;?></option>
                                        <?php }
                                    } ?>
                                </select>
                           </td>
                            <td>
                               <input type="text" class="form-control m-input" name="kpi_label" >
                            </td>
                            <td>
                                <select class="form-control m-input m-select2 DynamicSelect " name="actual_production_tag" >
                                    <option value="">Select tags</option>
                                    <?php if(!empty($counter_tag)) {
                                        foreach ($counter_tag as $akey => $arow) { ?>
                                            <option value="<?=$arow->tag_id;?>" ><?=$arow->tag_id;?> - <?=$arow->tag_type;?></option>
                                        <?php }
                                    } ?>
                                </select>
                           </td>
                           <td>
                               <input type="number" class="form-control m-input" value="" name="kpi_order" >
                           </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>

                </div>
                <div class="group-btn" style="text-align: right;margin-top: 15px;">
                    <input class="btn btn-success m-btn" type="submit" name="submit" value="Submit">
                </div>
                </form>
            </div>
            <!--end: Datatable -->
        </div>
    </div>

    <!-- Performance (%) -->
    <div class="m-portlet m-portlet--mobile">
         <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <h3 class="m-portlet__head-text">
                        <?=(!empty($moduleData) ? $moduleData->module_name : '');?> / <?=(!empty($resource_list) ? $resource_list->location_name : '');?> / Performance (%) KPI
                    </h3>
                </div>
            </div>
          
        </div>
        <div class="m-portlet__body">
            <?php $this->load->view("layout/flash_messages"); ?>
            <div id="questionListFilter">
                <form method="post" action="<?=site_url('admin/module/ModuleController/addAPQKPI');?>" >
                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                <input type="hidden" name="kpi_type" value="performance">
                <input type="hidden" name="module_id" value="<?=$module_id;?>">
                <input type="hidden" name="resource_id" value="<?=$resource_id;?>">
                <div class="table-responsive">
                <table id="sample_3" class="table-bordered display nowrap" style="width:100%;table-layout: fixed;">
                    <thead>
                        <tr>
                            <th width="5%;">Status</th>
                            <th width="5%;">Mobile View</th>
                            <th width="5%;">Top Fill</th>
                            <th>Group</th>
                            <th>Label</th>
                            <th>Ideal Cycle Time</th>
                            <th>Actual Cycle Time</th>
                            <th>Order</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($performance_kpi)) { ?>
                        <tr>
                           <td style="text-align: center;">
                                <input type="hidden" name="id" value="<?=$performance_kpi->kpi_id;?>" >
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="status" <?=(!empty($performance_kpi->status) && $performance_kpi->status == 1 ? 'checked' : '');?>  style="margin-top: 12px;" >
                                </div>
                           </td>
                           <td style="text-align: center;">
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="mobile_view" <?=(!empty($performance_kpi->mobile_view) && $performance_kpi->mobile_view == 1 ? 'checked' : '');?>  style="margin-top: 12px;" >
                                </div>
                           </td>
                           <td style="text-align: center;">
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="top_fill" <?=(!empty($performance_kpi->top_fill) && $performance_kpi->top_fill == 1 ? 'checked' : '');?>  style="margin-top: 12px;" >
                                </div>
                           </td>
                           <td>
                                <select class="form-control m-input" name="group_id" >
                                    <option value="">Select Group</option>
                                    <?php if(!empty($group_list)) {
                                        foreach ($group_list as $gkey => $grow) { ?>
                                            <option value="<?=$grow->group_id;?>" <?=(!empty($performance_kpi->group_id) && $performance_kpi->group_id ==  $grow->group_id ? 'selected' : '');?> ><?=$grow->group_name;?></option>
                                        <?php }
                                    } ?>
                                </select>
                           </td>
                            <td>
                               <input type="text" class="form-control m-input" value="<?=(!empty($performance_kpi->kpi_label) ? $performance_kpi->kpi_label : '');?>" name="kpi_label" >
                            </td>
                            <td>
                                <select class="form-control m-input m-select2 DynamicSelect " name="ideal_production_tag" >
                                    <option value="">Select tags</option>
                                    <?php if(!empty($counter_tag)) {
                                        foreach ($counter_tag as $akey => $arow) { ?>
                                            <option value="<?=$arow->tag_id;?>" <?=(!empty($performance_kpi) && $performance_kpi->ideal_production_tag == $arow->tag_id ? 'selected' : '');?> ><?=$arow->tag_id;?> - <?=$arow->tag_type;?></option>
                                        <?php }
                                    } ?>
                                </select>
                           </td>
                           <td>
                                <select class="form-control m-input m-select2 DynamicSelect " name="actual_production_tag" >
                                    <option value="">Select tags</option>
                                    <?php if(!empty($counter_tag)) {
                                        foreach ($counter_tag as $akey => $arow) { ?>
                                            <option value="<?=$arow->tag_id;?>" <?=(!empty($performance_kpi) && $performance_kpi->actual_production_tag == $arow->tag_id ? 'selected' : '');?> ><?=$arow->tag_id;?> - <?=$arow->tag_type;?></option>
                                        <?php }
                                    } ?>
                                </select>
                           </td>

                           <td>
                               <input type="number" class="form-control m-input" value="<?=(!empty($performance_kpi->kpi_order) ? $performance_kpi->kpi_order : '');?>" name="kpi_order" >
                           </td>
                        </tr>
                        <?php }else{ ?>
                        <tr>
                            <td style="text-align: center;">
                                <input type="hidden" name="id" value="" >
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="status" style="margin-top: 12px;" >
                                </div>
                            </td>
                            <td style="text-align: center;">
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="mobile_view" style="margin-top: 12px;" >
                                </div>
                           </td>
                            <td style="text-align: center;">
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="top_fill"  style="margin-top: 12px;" >
                                </div>
                           </td>
                           <td>
                                <select class="form-control m-input" name="group_id" >
                                    <option value="">Select Group</option>
                                    <?php if(!empty($group_list)) {
                                        foreach ($group_list as $gkey => $grow) { ?>
                                            <option value="<?=$grow->group_id;?>" <?=(!empty($row->group_id) && $row->group_id ==  $grow->group_id ? 'selected' : '');?> ><?=$grow->group_name;?></option>
                                        <?php }
                                    } ?>
                                </select>
                           </td>
                            <td>
                               <input type="text" class="form-control m-input" name="kpi_label" >
                            </td>
                            <td>
                                <select class="form-control m-input m-select2 DynamicSelect " name="ideal_production_tag" >
                                    <option value="">Select tags</option>
                                    <?php if(!empty($counter_tag)) {
                                        foreach ($counter_tag as $akey => $arow) { ?>
                                            <option value="<?=$arow->tag_id;?>" ><?=$arow->tag_id;?> - <?=$arow->tag_type;?></option>
                                        <?php }
                                    } ?>
                                </select>
                            </td>
                            <td>
                                <select class="form-control m-input m-select2 DynamicSelect " name="actual_production_tag" >
                                    <option value="">Select tags</option>
                                    <?php if(!empty($counter_tag)) {
                                        foreach ($counter_tag as $akey => $arow) { ?>
                                            <option value="<?=$arow->tag_id;?>" ><?=$arow->tag_id;?> - <?=$arow->tag_type;?></option>
                                        <?php }
                                    } ?>
                                </select>
                           </td>
                           <td>
                               <input type="number" class="form-control m-input" value="" name="kpi_order" >
                           </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
                </div>
                <div class="group-btn" style="text-align: right;margin-top: 15px;">
                    <input class="btn btn-success m-btn" type="submit" name="submit" value="Submit">
                </div>
                </form>
            </div>
            <!--end: Datatable -->
        </div>
    </div>
    
    <!-- Quality (%) -->
    <div class="m-portlet m-portlet--mobile">
         <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <h3 class="m-portlet__head-text">
                        <?=(!empty($moduleData) ? $moduleData->module_name : '');?> / <?=(!empty($resource_list) ? $resource_list->location_name : '');?> / Quality (%)
                    </h3>
                </div>
            </div>
          
        </div>
        <div class="m-portlet__body">
            <?php //$this->load->view("layout/flash_messages"); ?>
            <div id="questionListFilter">
                <form method="post" action="<?=site_url('admin/module/ModuleController/addAPQKPI');?>" >
                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                <input type="hidden" name="kpi_type" value="quality">
                <input type="hidden" name="module_id" value="<?=$module_id;?>">
                <input type="hidden" name="resource_id" value="<?=$resource_id;?>">
                <!-- <div class="table-responsive"> -->
                <table id="sample_5" class="table-bordered display nowrap" style="width:100%;table-layout: fixed;">
                    <thead>
                        <tr>
                            <th width="5%;">Status</th>
                            <th width="5%;">Mobile View</th>
                            <th width="5%;">Top Fill</th>
                            <th>Group</th>
                            <th>Label</th>
                            <th>Total Production</th>
                            <th>Order</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($quality_kpi)) { ?>
                        <tr>
                           <td style="text-align: center;">
                                <input type="hidden" name="id" value="<?=$quality_kpi->kpi_id;?>" >
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="status" <?=(!empty($quality_kpi->status) && $quality_kpi->status == 1 ? 'checked' : '');?>  style="margin-top: 12px;" >
                                </div>
                           </td>
                           <td style="text-align: center;">
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="mobile_view" <?=(!empty($quality_kpi->mobile_view) && $quality_kpi->mobile_view == 1 ? 'checked' : '');?>  style="margin-top: 12px;" >
                                </div>
                           </td>
                           <td style="text-align: center;">
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="top_fill" <?=(!empty($quality_kpi->top_fill) && $quality_kpi->top_fill == 1 ? 'checked' : '');?>  style="margin-top: 12px;" >
                                </div>
                           </td>
                           <td>
                                <select class="form-control m-input" name="group_id" >
                                    <option value="">Select Group</option>
                                    <?php if(!empty($group_list)) {
                                        foreach ($group_list as $gkey => $grow) { ?>
                                            <option value="<?=$grow->group_id;?>" <?=(!empty($quality_kpi->group_id) && $quality_kpi->group_id ==  $grow->group_id ? 'selected' : '');?> ><?=$grow->group_name;?></option>
                                        <?php }
                                    } ?>
                                </select>
                           </td>
                            <td>
                               <input type="text" class="form-control m-input" value="<?=(!empty($quality_kpi->kpi_label) ? $quality_kpi->kpi_label : '');?>" name="kpi_label" >
                            </td>
                           <td>
                                <select class="form-control m-input m-select2 DynamicSelect " name="actual_production_tag" >
                                    <option value="">Select tags</option>
                                    <?php if(!empty($counter_tag)) {
                                        foreach ($counter_tag as $akey => $arow) { ?>
                                            <option value="<?=$arow->tag_id;?>" <?=(!empty($quality_kpi) && $quality_kpi->actual_production_tag == $arow->tag_id ? 'selected' : '');?> ><?=$arow->tag_id;?> - <?=$arow->tag_type;?></option>
                                        <?php }
                                    } ?>
                                </select>
                           </td>
                           <td>
                               <input type="number" class="form-control m-input" value="<?=(!empty($quality_kpi->kpi_order) ? $quality_kpi->kpi_order : '');?>" name="kpi_order" >
                           </td>
                        </tr>
                        <?php }else{ ?>
                        <tr>
                            <td style="text-align: center;">
                                <input type="hidden" name="id" value="" >
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="status" style="margin-top: 12px;" >
                                </div>
                            </td>
                            <td style="text-align: center;">
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="mobile_view" style="margin-top: 12px;" >
                                </div>
                           </td>
                            <td style="text-align: center;">
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="top_fill"  style="margin-top: 12px;" >
                                </div>
                           </td>
                           <td>
                                <select class="form-control m-input" name="group_id" >
                                    <option value="">Select Group</option>
                                    <?php if(!empty($group_list)) {
                                        foreach ($group_list as $gkey => $grow) { ?>
                                            <option value="<?=$grow->group_id;?>" <?=(!empty($row->group_id) && $row->group_id ==  $grow->group_id ? 'selected' : '');?> ><?=$grow->group_name;?></option>
                                        <?php }
                                    } ?>
                                </select>
                           </td>
                            <td>
                               <input type="text" class="form-control m-input" name="kpi_label" >
                            </td>
                            <td>
                                <select class="form-control m-input m-select2 DynamicSelect " name="actual_production_tag" >
                                    <option value="">Select tags</option>
                                    <?php if(!empty($counter_tag)) {
                                        foreach ($counter_tag as $akey => $arow) { ?>
                                            <option value="<?=$arow->tag_id;?>" ><?=$arow->tag_id;?> - <?=$arow->tag_type;?></option>
                                        <?php }
                                    } ?>
                                </select>
                           </td>
                           <td>
                               <input type="number" class="form-control m-input" value="" name="kpi_order" >
                           </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
                <div class="group-btn" style="text-align: right;margin-top: 15px;">
                    <input class="btn btn-success m-btn" type="submit" name="submit" value="Submit">
                </div>
                </form>
            </div>
        </div>
    </div>
    <!-- OEE    (%)-->
    <div class="m-portlet m-portlet--mobile">
         <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <h3 class="m-portlet__head-text">
                        <?=(!empty($moduleData) ? $moduleData->module_name : '');?> / <?=(!empty($resource_list) ? $resource_list->location_name : '');?> / OEE(%)
                    </h3>
                </div>
            </div>
          
        </div>
        <div class="m-portlet__body">
            <?php //$this->load->view("layout/flash_messages"); ?>
            <div id="questionListFilter">
                <form method="post" action="<?=site_url('admin/module/ModuleController/addAPQKPI');?>" >
                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                <input type="hidden" name="kpi_type" value="oee">
                <input type="hidden" name="module_id" value="<?=$module_id;?>">
                <input type="hidden" name="resource_id" value="<?=$resource_id;?>">
                <!-- <div class="table-responsive"> -->
                <table id="sample_1" class="table-bordered display nowrap" style="width:100%;table-layout: fixed;">
                    <thead>
                        <tr>
                            <th width="5%;">Status</th>
                            <th width="5%;">Mobile View</th>
                            <th width="5%;">Top Fill</th>
                            <th>Group</th>
                            <th>Label</th>
                            <th>Order</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($oee_kpi)) { ?>
                        <tr>
                           <td style="text-align: center;">
                                <input type="hidden" name="id" value="<?=$oee_kpi->kpi_id;?>" >
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="status" <?=(!empty($oee_kpi->status) && $oee_kpi->status == 1 ? 'checked' : '');?>  style="margin-top: 12px;" >
                                </div>
                           </td>
                           <td style="text-align: center;">
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="mobile_view" <?=(!empty($oee_kpi->mobile_view) && $oee_kpi->mobile_view == 1 ? 'checked' : '');?>  style="margin-top: 12px;" >
                                </div>
                           </td>
                           <td style="text-align: center;">
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="top_fill" <?=(!empty($oee_kpi->top_fill) && $oee_kpi->top_fill == 1 ? 'checked' : '');?>  style="margin-top: 12px;" >
                                </div>
                           </td>
                           <td>
                                <select class="form-control m-input" name="group_id" >
                                    <option value="">Select Group</option>
                                    <?php if(!empty($group_list)) {
                                        foreach ($group_list as $gkey => $grow) { ?>
                                            <option value="<?=$grow->group_id;?>" <?=(!empty($oee_kpi->group_id) && $oee_kpi->group_id ==  $grow->group_id ? 'selected' : '');?> ><?=$grow->group_name;?></option>
                                        <?php }
                                    } ?>
                                </select>
                           </td>
                            <td>
                               <input type="text" class="form-control m-input" value="<?=(!empty($oee_kpi->kpi_label) ? $oee_kpi->kpi_label : '');?>" name="kpi_label" >
                            </td>
                           <td>
                               <input type="number" class="form-control m-input" value="<?=(!empty($oee_kpi->kpi_order) ? $oee_kpi->kpi_order : '');?>" name="kpi_order" >
                           </td>
                        </tr>
                        <?php }else{ ?>
                        <tr>
                            <td style="text-align: center;">
                                <input type="hidden" name="id" value="" >
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="status" style="margin-top: 12px;" >
                                </div>
                            </td>
                            <td style="text-align: center;">
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="mobile_view"  style="margin-top: 12px;" >
                                </div>
                           </td>
                            <td style="text-align: center;">
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="top_fill"  style="margin-top: 12px;" >
                                </div>
                           </td>
                           <td>
                                <select class="form-control m-input" name="group_id" >
                                    <option value="">Select Group</option>
                                    <?php if(!empty($group_list)) {
                                        foreach ($group_list as $gkey => $grow) { ?>
                                            <option value="<?=$grow->group_id;?>" <?=(!empty($row->group_id) && $row->group_id ==  $grow->group_id ? 'selected' : '');?> ><?=$grow->group_name;?></option>
                                        <?php }
                                    } ?>
                                </select>
                           </td>
                            <td>
                               <input type="text" class="form-control m-input" name="kpi_label" >
                            </td>
                           <td>
                               <input type="number" class="form-control m-input" value="" name="kpi_order" >
                           </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
                <div class="group-btn" style="text-align: right;margin-top: 15px;">
                    <input class="btn btn-success m-btn" type="submit" name="submit" value="Submit">
                </div>
                </form>
            </div>
        </div>
    </div>
    
</div> 

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/bootstrap-switch.js" type="text/javascript"></script>
<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>

<script type="text/javascript">

    $('#sample_3').dataTable({
        "paging":   false,
        "ordering": false,
        "info":     false,
        "searching": false,
        // dom: 'Bfrtip',
        // order: [],
        // buttons: [
        //     {extend: 'excel', text: 'Export to Excel'}  //'excel'
        // ],
        aoColumnDefs: [
            {
                bSortable: false,
                aTargets: [ -1 ]
            }
        ],
        "drawCallback": function( settings ) {
            $('.DynamicSelect').select2();
        },
    });
    $('#sample_4').dataTable({
        "paging":   false,
        "ordering": false,
        "info":     false,
        "searching": false
    });
    $('#sample_5').dataTable({
        "paging":   false,
        "ordering": false,
        "info":     false,
        "searching": false
    });
    $('#sample_1').dataTable({
        "paging":   false,
        "ordering": false,
        "info":     false,
        "searching": false
    });
    $('#sample_2').dataTable({
        "paging":   false,
        "ordering": false,
        "info":     false,
        "searching": false
    });
  
    
</script>
<script type="text/javascript">
    $(".DynamicSelect2").select2();
    $('.DynamicSelect').select2({
        placeholder:"Select tags"
    });
    $(".DynamicSelect").on("select2:select", function (evt) {
        var element = evt.params.data.element;
        var $element = $(element);
      
        $element.detach();
        $(this).append($element);
        $(this).trigger("change");
    });
</script>
