<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$company_id = $this->session->userdata('company_data')['company_id'];
$selected_val = '';
?>
<?php $this->load->view("layout/header");?>
<style type="text/css">
     .material_icon {
        background: url("../../../uploads/module_image/material.png");
        height: 20px;
        width: 20px;
        display: block;
        /* Other styles here */
    }
    .dropbtn { 
        background-color: #fff; 
        padding: 16px; 
        border: 1px solid #ced4da;
        border-radius: 0.25rem;
        width: 100%;
        text-align: left; 
        cursor: pointer; 
    } 

    .dropdown { 
        position: relative; 
        display: inline-block; 
        width: 100%;
    } 

    .dropdown-content { 
        display: none; 
        position: absolute; 
        background-color: #f9f9f9; 
        min-width: 160px; 
        box-shadow: 0px 8px 16px  
        0px rgba(0, 0, 0, 0.2); 
        z-index: 1; 
        overflow-y: auto;
        height: 340px;
    } 

    .dropdown-content a { 
        color: black; 
        padding: 12px 16px; 
        text-decoration: none; 
        display: block; 
    } 

    .dropdown-content a:hover { 
        background-color: #f1f1f1 
    } 

    .dropdown:hover .dropdown-content { 
    /*display: block; */
    } 

    .dropdown:hover .dropbtn { 
        background-color: lightgrey; 
        color: #000;
    }
    .dropdown-content img {
        background-color: lightgrey;
        border: 1px solid;
        border-color: black;
        width: 40px;
        height: 40px;
    }
    a.moduleImage.active {
        background-color: darkgrey;
    }
    .module_image_preview{ background-color: lightgrey; width: 40px; height: 40px; margin-top: 10px; border: 1px solid; }
    .removeCloneRow{
        margin-top: 10px;
    }
</style>
<style type="text/css">
    .select2-dropdown{
        z-index: 1050 !important;
    }
    .select2-container{
        text-align: left;
    }
    .select2-search__field{
        width: 100% !important;
    }
    table.dataTable tbody th, table.dataTable tbody td{
        padding: 5px 2px !important;
    }
    table td, table th{
        white-space: nowrap;
        overflow: hidden;
    }
    #sample_1 thead th {
        max-width: 750px !important; 
        min-width: 200px !important;
        white-space: normal;
    }
    #sample_1 tbody td {
        max-width: 750px !important; 
        /*min-width: 200px !important;*/
        min-width: 233px !important;
        white-space: normal;
        /*width: 45%;*/
    }
    #sample_1 thead th#status,#sample_1 thead th#topFill,#sample_1 thead th#column,#sample_1 thead th#is_live,#sample_1 thead th#order,#sample_1 thead th#limit,#sample_1 thead th#maxlimit {
        max-width: 750px !important; 
        min-width: 50px !important;
        white-space: normal;
    }
    #sample_1 tbody td#status,#sample_1 tbody td#topFill,#sample_1 tbody td#order,#sample_1 tbody td#limit,#sample_1 tbody td#maxlimit {
        max-width: 750px !important; 
        /*min-width: 50px !important;*/
        white-space: normal;
        min-width: 80px !important;
    }
    #sample_1 tbody td#column{
        white-space: normal;
        max-width: 750px !important; 
        min-width: 87px !important;
    }
    #sample_1 tbody td#is_live{
        white-space: normal;
        max-width: 750px !important; 
        min-width: 79px !important;
    }
    #sample_1 thead th#tags{
        max-width: 750px !important; 
        min-width: 150px !important;
        white-space: normal;
    }
    #sample_1 tbody td#tags{
        max-width: 750px !important; 
        min-width: 150px !important;
        white-space: normal;
    }
    /*tags*/
    select.m-select2{
        opacity: 1;
    }
    #sample_new_1 > thead{
        background: rgb(30,62,158) !important;
        color: white;
        vertical-align: middle;
        border: 0;
    }

    .header {
        position: sticky;
        top:0;
    }
    table#sample_1 thead, table#sample_1 tbody, table#sample_2 thead, table#sample_2 tbody { 
        display: block !important; 
    }
    table#sample_1 tbody, table#sample_2 tbody{
        max-height: 450px;
        overflow-y: auto;
    }
   

    #sample_2 thead th#graph1,#sample_2 thead th#order,#sample_2 thead th#link,#sample_2 thead th#graph2 {
        max-width: 750px !important; 
        min-width: 110px !important;
        white-space: normal;
    }
    #sample_2 th#status,#sample_2 thead th#mobile,#sample_2 thead th#column,#sample_2 thead td#is_live{
        max-width: 750px !important; 
        min-width: 50px !important;
        white-space: normal;
    }
    #sample_2 thead th#group, #sample_2 thead th#default{
        max-width: 750px !important; 
        min-width: 150px !important;
        white-space: normal;
    }
    #sample_2 tbody td#status,#sample_2 tbody td#column,#sample_2 tbody td#graph1,#sample_2 tbody td#graph2,#sample_2 tbody td#order,#sample_2 tbody td#link {
        max-width: 750px !important; 
        white-space: normal;
        min-width: 87px !important;
    }
    #sample_2 tbody td#group{
        max-width: 750px !important; 
        white-space: normal;
        min-width: 144px !important;
    }
    #sample_2 tbody td#mobile{
        max-width: 750px !important; 
        white-space: normal;
        min-width: 84px !important;
    }
    #sample_2 tbody td#default{
        max-width: 750px !important; 
        white-space: normal;
        min-width: 180px !important;
    }
    #sample_2 tbody td#is_live{
        max-width: 750px !important; 
        white-space: normal;
        min-width: 60px !important;
    }

    /*new style*/
    #samplenew_1 > thead {
        border: 0;
        background: rgb(30,62,158) !important;
        color: white;
        vertical-align: middle;
    }
    #samplenew_1 thead th {
        max-width: 750px !important; 
        min-width: 200px !important;
        white-space: normal;
    }
    #samplenew_1 tbody td {
        max-width: 750px !important; 
        min-width: 200px !important;
        white-space: normal;
    }
    #samplenew_1 tbody td#status{
        max-width: 750px !important; 
        white-space: normal;
        min-width: 60px !important;
    }
    #samplenew_1 thead th#status{
        max-width: 750px !important; 
        white-space: normal;
        min-width: 60px !important;
    }    
    #samplenew_1 tbody td#order{
        max-width: 750px !important; 
        white-space: normal;
        min-width: 70px !important;
    }
    #samplenew_1 thead th#order{
        max-width: 750px !important; 
        white-space: normal;
        min-width: 70px !important;
    }
</style>
<link href="<?=site_url();?>assets/css/email.multiple.css" rel="stylesheet" type="text/css" />
<!-- production -->
<div class="m-content">
    <div class="m-portlet m-portlet--mobile">
         <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <h3 class="m-portlet__head-text">
                        <?=(!empty($moduleData) ? $moduleData->module_name : '');?> / <?=(!empty($resource_list) ? $resource_list->location_name : '');?> / KPI Label
                    </h3>

                </div>
                <a href="<?=site_url('admin/module/dashboard/label/edit/').$module_id?>" style="float: right;margin-top: -48px;" class="btn btn-success">Back</a>
            </div>
          
        </div>
        <div class="m-portlet__body">
            <?php $this->load->view("layout/flash_messages"); ?>
            <div id="questionListFilter">
                <form method="post" action="<?=site_url('admin/module/ModuleController/addKPILabel');?>" >
                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" />
                <input type="hidden" id="module_id" name="module_id" value="<?=$module_id;?>">
                <input type="hidden" id="resource_id" name="resource_id" value="<?=$resource_id;?>">
                <div class="table-responsive" id="divFilterTable" style="overflow-y: hidden;">
                <table id="samplenew_1" class="table-bordered display">
                    <thead>
                        <tr>
                            <th id="status">Status</th>
                            <th id="status">Mobile View</th>
                            <th id="status">Top Fill</th>
                            <th id="status">Alarm</th>
                            <th id="status">Live</th>
                            <th>Group</th>
                            <th>Tags</th>
                            <th>Raw Display Label</th>
                            <th>Dashboard Label</th>
                            <th>Dashboard Avg Label</th>
                            <th>Dashboard Max Label</th>
                            <th>Dashboard Min Label</th>
                            <th id="order">Order</th>
                            <th>Hyperlinked Report</th>
                            <th id="order">Lower limit</th>
                            <th id="order">Upper limit</th>
                            <th id="order">Lower limit %</th>
                            <th id="order">Upper limit %</th>
                            <th id="tags">Target Tags</th>
                            <th id="tags">kpi resize</th>
                            <th id="status">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if(!empty($ankTagsLabel)){
                            $e_counter = 0;
                            foreach ($ankTagsLabel as $key => $row) {
                                $e_counter++;
                        ?>
                        <tr>
                            <td id="status" style="text-align: center;">
                                <input type="hidden" name="label_id[<?=$key;?>]" value="<?=(!empty($row->label_id) ? $row->label_id : '');?>" >
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="label_status[<?=$key;?>]" <?=(!empty($row->status) && $row->status == 1 ? 'checked' : '');?> style="margin-top: 12px;" >
                                </div>
                            </td>
                            <td id="status" style="text-align: center;">
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="mobile_view[<?=$key;?>]" <?=(!empty($row->mobile_view) && $row->mobile_view == 1 ? 'checked' : '');?> style="margin-top: 12px;" >
                                </div>
                            </td>
                           
                            <td id="status" style="text-align: center;">
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="label_topfill[<?=$key;?>]" <?=(!empty($row->topfill) && $row->topfill == 1 ? 'checked' : '');?> style="margin-top: 12px;" />
                                </div>
                            </td>
                            <td id="status" style="text-align: center;">
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="is_alarm[<?=$key;?>]" <?=(!empty($row->isalarm) && $row->isalarm == '1' ? 'checked' : '');?> style="margin-top: 12px;" />
                                </div>
                            </td>
                            <td id="status">
                                <div class="form-group">
                                    <label>
                                    <input type="checkbox" name="is_live[<?=$key;?>]" <?=(!empty($row->is_live) && $row->is_live == 1 ? 'checked' : '');?> style="margin-top: 12px;" > is Live
                                    </label>
                                </div>
                            </td>
                            <td>
                                <select class="form-control m-input" name="group_id[<?=$key;?>]" >
                                    <option value="">Select Group</option>
                                    <?php if(!empty($group_list)) {
                                        foreach ($group_list as $gkey => $grow) { ?>
                                            <option value="<?=$grow->group_id;?>" <?=(!empty($row->group_id) && $row->group_id ==  $grow->group_id ? 'selected' : '');?> ><?=$grow->group_name;?></option>
                                        <?php }
                                    } ?>
                                </select>
                            </td>
                            <td>
                                <select class="form-control m-input DynamicSelect2" onchange="functionChangeTag(this,'<?=$e_counter;?>')" name="tag_id[<?=$key;?>]">
                                    <option value="">Select Tag</option>
                                    <?php if(!empty($ankTags)) : ?>
                                        <?php foreach ($ankTags as $tkey => $trow) : ?>
                                            <option value="<?=$trow->tag_id;?>" data-parameter_name = "<?=$trow->parameter_name;?>" data-tag_classification = "<?=$trow->tag_classification;?>"  <?=($row->tag_id == $trow->tag_id ? 'selected' : '');?> ><?=$trow->tag_id;?> - <?=$trow->tag_type;?> </option>
                                        <?php endforeach; ?>
                                    <?php endif;?>
                                </select>
                            </td>
                            <td >
                                <?php if($row->parameter_name == 'analog' && $row->tag_classification == 'Sensor' || $row->parameter_name == 'counter' && $row->tag_classification == 'Sensor' || $row->parameter_name == 'boolean') {
                                    $is_css = "display:inline-flex;";
                                }else{
                                    $is_css = "display:none;";
                                } ?>
                                <div class="form-group" style="<?=($is_css);?>width: 100%;" id="tag_dashbord_<?=$e_counter;?>" >
                                <input type="text" class="form-control m-input" value="<?=(!empty($row->tag_dashboard) ? $row->tag_dashboard : '');?>" name="label_name[<?=$key;?>]" style="width: 88%;" >  
                                &nbsp;
                                <input type="checkbox" name="tag_dashboard_status[<?=$key;?>]" <?=(!empty($row->tag_dashboard_status) && $row->tag_dashboard_status == 1 ? 'checked' : '');?> style="margin-top: 12px;" >
                                </div>
                            
                            </td>
                            
                            <td>
                                <?php if($row->parameter_name == 'counter' && ($row->tag_classification == 'Sensor' || $row->tag_classification == "Manual")) {
                                    $is_css2 = "display:inline-flex;";
                                }else{
                                    $is_css2 = "display:none;";
                                } ?>
                                <div class="form-group" style="<?=($is_css2);?> width: 100%;" id="tag_label_<?=$e_counter;?>" >
                                <input type="text" class="form-control m-input" value="<?=(!empty($row->tag_label) ? $row->tag_label : '');?>" name="label_name_dashboard[<?=$key;?>]" style="width: 88%;" >&nbsp;
                                <input type="checkbox" name="tag_label_status[<?=$key;?>]" <?=(!empty($row->tag_label_status) && $row->tag_label_status == 1 ? 'checked' : '');?> style="margin-top: 12px;" >
                                </div>
                            </td>
                            <td>
                                <?php if($row->parameter_name == 'analog' && $row->tag_classification == 'Sensor' || $row->parameter_name == 'analog' && $row->tag_classification == 'Manual') {
                                    $is_css3 = "display:inline-flex;";
                                }else{
                                    $is_css3 = "display:none;";
                                } ?>
                                <div class="form-group" style="<?=$is_css3;?> width: 100%;" id="tag_avg_<?=$e_counter;?>">
                                <input type="text" class="form-control m-input" value="<?=(!empty($row->tag_avg) ? $row->tag_avg : '');?>" name="label_name_avg[<?=$key;?>]" style="width: 88%;" > &nbsp;
                                <input type="checkbox" name="tag_avg_status[<?=$key;?>]" <?=(!empty($row->tag_avg_status) && $row->tag_avg_status == 1 ? 'checked' : '');?> style="margin-top: 12px;" >
                                </div>
                            </td>
                            <td>
                                <?php if($row->parameter_name == 'analog' && $row->tag_classification == 'Sensor') {
                                    $is_css4 = "display:inline-flex;";
                                }else{
                                    $is_css4 = "display:none;";
                                } ?>
                                <div class="form-group" style="<?=$is_css4;?> width: 100%;" id="tag_max_<?=$e_counter;?>">
                                <input type="text" class="form-control m-input" value="<?=(!empty($row->tag_max) ? $row->tag_max : '');?>" name="label_name_max[<?=$key;?>]" style="width: 88%;" > &nbsp;
                                <input type="checkbox" name="tag_max_status[<?=$key;?>]" <?=(!empty($row->tag_max_status) && $row->tag_max_status == 1 ? 'checked' : '');?> style="margin-top: 12px;" >
                                </div>
                            </td>
                            <td>
                                <?php if($row->parameter_name == 'analog' && $row->tag_classification == 'Sensor') {
                                    $is_css5 = "display:inline-flex;";
                                }else{
                                    $is_css5 = "display:none;";
                                } ?>
                                <div class="form-group" style="<?=$is_css5;?> width: 100%;" id="tag_min_<?=$e_counter;?>">
                                <input type="text" class="form-control m-input" value="<?=(!empty($row->tag_min) ? $row->tag_min : '');?>" name="label_name_min[<?=$key;?>]" style="width: 88%;" > &nbsp;

                                <input type="checkbox" name="tag_min_status[<?=$key;?>]" <?=(!empty($row->tag_min_status) && $row->tag_min_status == 1 ? 'checked' : '');?> style="margin-top: 12px;" >
                                </div>
                            </td>
                            <td id="order">
                                <input type="number" class="form-control m-input" value="<?=(!empty($row->order) && $row->order > 0 ? $row->order : $key+1);?>" name="label_order[<?=$key;?>]" >
                            </td>
                            <td>
                                <input type="url" class="form-control m-input" value="<?=(!empty($row->tag_link) ? $row->tag_link : '');?>" pattern="https?://.+" name="label_rul[<?=$key;?>]">        
                            </td>
                            <td id="order">
                                <input type="text" class="form-control m-input" value="<?=(!empty($row->label_limit) ? $row->label_limit : '');?>" name="label_limit[<?=$key;?>]"> 
                            </td>
                            <td id="order">
                                <input type="text" class="form-control m-input" value="<?=(!empty($row->label_limit_max) ? $row->label_limit_max : '');?>" name="upper_limit[<?=$key;?>]"> 
                            </td>
                            <td id="order">
                                <input type="text" class="form-control m-input" value="<?=(!empty($row->lowar_limit) ? $row->lowar_limit : '');?>" name="lowar_limit_per[<?=$key;?>]"> 
                            </td>
                            <td id="order">
                                <input type="text" class="form-control m-input" value="<?=(!empty($row->uppar_limit) ? $row->uppar_limit : '');?>" name="uppar_limit_per[<?=$key;?>]"> 
                            </td>
                            
                            <td id="tags">
                                <select class="form-control m-input DynamicSelect2" name="tags[<?=$key;?>]">
                                    <option value="">Select Tag</option>
                                    <?php if(!empty($ank_tags)) : ?>
                                        <?php foreach ($ank_tags as $tkey => $trow) : ?>
                                            <option value="<?=$trow->tag_id;?>" <?=($row->tags == $trow->tag_id ? 'selected' : '');?> > tag<?=$trow->tag_id;?> <?=$trow->tag_type;?> </option>
                                        <?php endforeach; ?>
                                    <?php endif;?>
                                </select>
                            </td>
                            <td id="tags">
                                <select class="form-control m-input" name="resize[<?=$key;?>]">
                                    <option value="">Select kpi resize</option>
                                    <option value="small" <?=(!empty($row->kpi_resize) && $row->kpi_resize == 'small' ? 'selected' : '');?> >small</option>
                                    <option value="large" <?=(!empty($row->kpi_resize) && $row->kpi_resize == 'large' ? 'selected' : '');?> >large</option>
                                    <option value="extra_large" <?=(!empty($row->kpi_resize) && $row->kpi_resize == 'extra_large' ? 'selected' : '');?> >extra large</option>   
                                </select>
                            </td>
                            <td id="status">
                                <i style="float: left;cursor: pointer;" class="fa fa-close ml-3 remove_kpi" data-id="<?=(!empty($row->label_id) ? $row->label_id : '');?>" data-rel="checkboxOptionTable"></i>
                            </td>
                        </tr>
                        <?php } }else{ ?>
                        <tr>
                            <td id="status" style="text-align: center;">
                                <input type="hidden" name="label_id[]" value="" >
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="label_status[]" style="margin-top: 12px;" >
                                </div>
                            </td>
                            <td id="status" style="text-align: center;">
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="mobile_view[]" style="margin-top: 12px;" >
                                </div>
                            </td>
                           
                            <td id="status" style="text-align: center;">
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="label_topfill[]"  style="margin-top: 12px;" />
                                </div>
                            </td>
                            <td id="status" style="text-align: center;">
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="is_alarm[]"  style="margin-top: 12px;" />
                                </div>
                            </td>
                            <td id="status">
                                <div class="form-group">
                                    <label>
                                    <input type="checkbox" name="is_live[]" style="margin-top: 12px;" > is Live
                                    </label>
                                </div>
                            </td>
                            <td>
                                <select class="form-control m-input" name="group_id[]" >
                                    <option value="">Select Group</option>
                                    <?php if(!empty($group_list)) {
                                        foreach ($group_list as $gkey => $grow) { ?>
                                            <option value="<?=$grow->group_id;?>" ><?=$grow->group_name;?></option>
                                        <?php }
                                    } ?>
                                </select>
                            </td>
                            <td>
                                <select class="form-control m-input DynamicSelect2" onchange="functionChangeTag(this)" name="tag_id[]">
                                    <option value="">Select Tag</option>
                                    <?php if(!empty($ankTags)) : ?>
                                        <?php foreach ($ankTags as $tkey => $trow) : ?>
                                            <option value="<?=$trow->tag_id;?>" data-parameter_name = "<?=$trow->parameter_name;?>" data-tag_classification = "<?=$trow->tag_classification;?>" ><?=$trow->tag_id;?> - <?=$trow->tag_type;?> </option>
                                        <?php endforeach; ?>
                                    <?php endif;?>
                                </select>
                            </td>
                            <td >
                                
                                <div class="form-group" style="display:inline-flex;width: 100%;" id="tag_dashbord_0" >
                                <input type="text" class="form-control m-input" value="" name="label_name[]" style="width: 88%;" >  
                                &nbsp;
                                <input type="checkbox" name="tag_dashboard_status[]" style="margin-top: 12px;" >
                                </div>
                            
                            </td>
                            
                            <td>
                                <div class="form-group" style="display:inline-flex; width: 100%;" id="tag_label_0" >
                                <input type="text" class="form-control m-input" value="" name="label_name_dashboard[]" style="width: 88%;" >&nbsp;
                                <input type="checkbox" name="tag_label_status[]" style="margin-top: 12px;" >
                                </div>
                            </td>
                            <td>
                                <div class="form-group" style="display:inline-flex; width: 100%;" id="tag_avg_0">
                                <input type="text" class="form-control m-input" value="" name="label_name_avg[]" style="width: 88%;" > &nbsp;
                                <input type="checkbox" name="tag_avg_status[]" style="margin-top: 12px;" >
                                </div>
                            </td>
                            <td>
                                <div class="form-group" style="display:inline-flex; width: 100%;" id="tag_max_0">
                                <input type="text" class="form-control m-input" value="" name="label_name_max[]" style="width: 88%;" > &nbsp;
                                <input type="checkbox" name="tag_max_status[]" style="margin-top: 12px;" >
                                </div>
                            </td>
                            <td>
                                <div class="form-group" style="display:inline-flex; width: 100%;" id="tag_min_0">
                                <input type="text" class="form-control m-input" value="" name="label_name_min[]" style="width: 88%;" > &nbsp;

                                <input type="checkbox" name="tag_min_status[]" style="margin-top: 12px;" >
                                </div>
                            </td>
                            <td id="order">
                                <input type="number" class="form-control m-input" value="" name="label_order[]" >
                            </td>
                            <td>
                                <input type="url" class="form-control m-input" value="" pattern="https?://.+" name="label_rul[]">        
                            </td>
                            <td id="order">
                                <input type="text" class="form-control m-input" value="" name="label_limit[]"> 
                            </td>
                            <td id="order">
                                <input type="text" class="form-control m-input" value="" name="upper_limit[]"> 
                            </td>
                            <td id="order">
                                <input type="text" class="form-control m-input" value="" name="lowar_limit_per[]"> 
                            </td>
                            <td id="order">
                                <input type="text" class="form-control m-input" value="" name="uppar_limit_per[]"> 
                            </td>
                            
                            <td id="tags">
                                <select class="form-control m-input DynamicSelect2" name="tags[]">
                                    <option value="">Select Tag</option>
                                    <?php if(!empty($ank_tags)) : ?>
                                        <?php foreach ($ank_tags as $tkey => $trow) : ?>
                                            <option value="<?=$trow->tag_id;?>" > tag<?=$trow->tag_id;?> <?=$trow->tag_type;?> </option>
                                        <?php endforeach; ?>
                                    <?php endif;?>
                                </select>
                            </td>
                            <td id="tags">
                                <select class="form-control m-input" name="resize[]">
                                    <option value="">Select kpi resize</option>
                                    <option value="small">small</option>
                                    <option value="large">large</option>
                                    <option value="extra_large">extra large</option>   
                                </select>
                            </td>
                            <td id="status"></td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
                </div>
                <div class="group-btn" style="text-align: right;margin-top: 15px;">
                    <strong style="text-decoration: underline;cursor: pointer;" class="addNewKpiRow" data-rel="checkboxOptionTable" >Add New Value</strong>
                    <input class="btn btn-success m-btn" type="submit" name="submit" value="Submit">
                </div>
                </form>
            </div>
            <!--end: Datatable -->
        </div>
    </div>
    <div class="m-portlet m-portlet--mobile">
         <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <h3 class="m-portlet__head-text">
                        <?=(!empty($moduleData) ? $moduleData->module_name : '');?> / <?=(!empty($resource_list) ? $resource_list->location_name : '');?> / KPI Label
                    </h3>

                </div>
                <a href="<?=site_url('admin/module/dashboard/label/edit/').$module_id?>" style="float: right;margin-top: -48px;" class="btn btn-success">Back</a>
            </div>
          
        </div>
        <div class="m-portlet__body">
            <?php $this->load->view("layout/flash_messages"); ?>
            <div class="col-md-12 row">
                <div class="form-group">
                    <select class="form-control m-input m-select2" id="filter_tag" name="filter_tag">
                        <option value="">Select Tag</option>
                        <?php if(!empty($ank_tags)) : ?>
                            <?php foreach ($ank_tags as $tkey => $trow) : ?>
                                <option value="<?=$trow->tag_id;?>" >tag<?=$trow->tag_id;?> - <?=$trow->tag_type;?></option>
                            <?php endforeach; ?>
                        <?php endif;?>
                    </select>
                </div>
            </div>
            <div id="questionListFilter">
                <form method="post" action="<?=site_url('admin/module/ModuleController/tagLabelUpdate');?>" >
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" />
                <input type="hidden" id="module_id" name="module_id" value="<?=$module_id;?>">
                <input type="hidden" id="resource_id" name="resource_id" value="<?=$resource_id;?>">
                <div class="table-responsive" id="divFilterTable" style="overflow-y: hidden;">
                <table id="sample_1" class="table-bordered display">
                    <thead style="position: sticky;top: 0">
                        <tr>
                            <th class="header" scope="col" id="status">Status</th>
                            <th class="header" scope="col" id="status">Mobile View</th>
                            <th class="header" scope="col" id="group">Group</th>
                            <th class="header" scope="col" id="topFill">Top Fill</th>
                            <th class="header" scope="col" id="column">Column</th>
                            <th class="header" scope="col" id="status">Alarm</th>
                            <th class="header" scope="col" >Default Label</th>
                            <th class="header" scope="col" >Raw Display Label</th>
                            <th class="header" scope="col" id="is_live">Live</th>
                            <th class="header" scope="col" >Dashboard Label</th>
                            <th class="header" scope="col" >Dashboard Avg Label</th>
                            <th class="header" scope="col" >Dashboard Max Label</th>
                            <th class="header" scope="col" >Dashboard Min Label</th>
                            <th class="header" scope="col"  id="order">Order</th>
                            <th class="header" scope="col" >Hyperlinked Report</th>
                            <th class="header" scope="col" id="limit">Lower limit</th>
                            <th class="header" scope="col" id="maxlimit">Upper limit</th>
                            <th class="header" scope="col" id="maxlimit">Lower limit %</th>
                            <th class="header" scope="col" id="maxlimit">Upper limit %</th>
                            <th class="header" scope="col" id="tags">Tags</th>
                            <th class="header" scope="col" id="tags">kpi resize</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if(!empty($label)){
                            foreach ($label as $key => $row) {
                        ?>
                        <tr>
                            <td id="status" style="text-align: center;">
                                <input type="hidden" name="label_id[<?=$row->tag_id;?>]" value="<?=(!empty($row->label_id) ? $row->label_id : '');?>" >
                                <input type="hidden" name="tag_id[<?=$row->tag_id;?>]" value="<?=($row->tag_id);?>" >
                                <input type="hidden" name="default_label[<?=$row->tag_id;?>]" value="<?=$row->tag_type?>" >
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="label_status[<?=$row->tag_id;?>]" <?=(!empty($row->status) && $row->status == 1 ? 'checked' : '');?> style="margin-top: 12px;" >
                                </div>
                            </td>
                            <td id="status" style="text-align: center;">
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="mobile_view[<?=$row->tag_id;?>]" <?=(!empty($row->mobile_view) && $row->mobile_view == 1 ? 'checked' : '');?> style="margin-top: 12px;" >
                                </div>
                            </td>
                            <td id="group">
                                <select class="form-control m-input" name="group_id[<?=$row->tag_id;?>]" >
                                    <option value="">Select Group</option>
                                    <?php if(!empty($group_list)) {
                                        foreach ($group_list as $gkey => $grow) { ?>
                                            <option value="<?=$grow->group_id;?>" <?=(!empty($row->group_id) && $row->group_id ==  $grow->group_id ? 'selected' : '');?> ><?=$grow->group_name;?></option>
                                        <?php }
                                    } ?>
                                </select>
                            </td>
                            <td id="topFill" style="text-align: center;">
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="label_topfill[<?=$row->tag_id;?>]" <?=(!empty($row->topfill) && $row->topfill == 1 ? 'checked' : '');?> style="margin-top: 12px;" />
                                </div>
                            </td>
                            <td id="column" >
                                tag<?=$row->tag_id;?>
                            </td>
                            <td id="status" style="text-align: center;">
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="is_alarm[<?=$row->tag_id;?>]" <?=(!empty($row->isalarm) && $row->isalarm == '1' ? 'checked' : '');?> style="margin-top: 12px;" />
                                </div>
                            </td>
                            <td >
                                <input type="hidden" class="form-control m-input" value="<?=$row->tag_type;?>" name="default_name[<?=($row->tag_id);?>]" disabled > 
                                    <p><?=ucfirst($row->tag_type);?></p>
                            </td>
                            <td >
                                <?php if($row->parameter_name == 'analog' && $row->tag_classification == 'Sensor' || $row->parameter_name == 'counter' && $row->tag_classification == 'Sensor' || $row->parameter_name == 'boolean') : ?>
                                <div class="form-group" style="display:inline-flex;width: 100%;">
                                <input type="text" class="form-control m-input" value="<?=(!empty($row->tag_dashboard) ? $row->tag_dashboard : '');?>" name="label_name[<?=($row->tag_id);?>]" style="width: 88%;" >  
                                &nbsp;
                                <input type="checkbox" name="tag_dashboard_status[<?=$row->tag_id;?>]" <?=(!empty($row->tag_dashboard_status) && $row->tag_dashboard_status == 1 ? 'checked' : '');?> style="margin-top: 12px;" >
                                </div>
                            <?php endif; ?>
                            </td>
                            <td id="is_live">
                                <div class="form-group">
                                    <label>
                                    <input type="checkbox" name="is_live[<?=$row->tag_id;?>]" <?=(!empty($row->is_live) && $row->is_live == 1 ? 'checked' : '');?> style="margin-top: 12px;" > is Live
                                    </label>
                                </div>
                            </td>
                            <td>
                                <?php if($row->parameter_name == 'counter' && ($row->tag_classification == 'Sensor' || $row->tag_classification == "Manual")) : ?>
                                <div class="form-group" style="display:inline-flex;width: 100%;">
                                <input type="text" class="form-control m-input" value="<?=(!empty($row->tag_label) ? $row->tag_label : '');?>" name="label_name_dashboard[<?=($row->tag_id);?>]" style="width: 88%;" >&nbsp;  
                                <input type="checkbox" name="tag_label_status[<?=$row->tag_id;?>]" <?=(!empty($row->tag_label_status) && $row->tag_label_status == 1 ? 'checked' : '');?> style="margin-top: 12px;" >
                                </div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if($row->parameter_name == 'analog' && $row->tag_classification == 'Sensor' || $row->parameter_name == 'analog' && $row->tag_classification == 'Manual') : ?>
                                <div class="form-group" style="display:inline-flex;width: 100%;">
                                <input type="text" class="form-control m-input" value="<?=(!empty($row->tag_avg) ? $row->tag_avg : '');?>" name="label_name_avg[<?=($row->tag_id);?>]" style="width: 88%;" > &nbsp;
                                <input type="checkbox" name="tag_avg_status[<?=$row->tag_id;?>]" <?=(!empty($row->tag_avg_status) && $row->tag_avg_status == 1 ? 'checked' : '');?> style="margin-top: 12px;" >
                                </div>
                                <?php endif; ?> 
                            </td>
                            <td>
                                <?php if($row->parameter_name == 'analog' && $row->tag_classification == 'Sensor') : ?>
                                <div class="form-group" style="display:inline-flex;width: 100%;">
                                <input type="text" class="form-control m-input" value="<?=(!empty($row->tag_max) ? $row->tag_max : '');?>" name="label_name_max[<?=($row->tag_id);?>]" style="width: 88%;" > &nbsp;
                                <input type="checkbox" name="tag_max_status[<?=$row->tag_id;?>]" <?=(!empty($row->tag_max_status) && $row->tag_max_status == 1 ? 'checked' : '');?> style="margin-top: 12px;" >
                                </div>
                                <?php endif; ?>  
                            </td>
                            <td>
                                <?php if($row->parameter_name == 'analog' && $row->tag_classification == 'Sensor') : ?>
                                <div class="form-group" style="display:inline-flex;width: 100%;">
                                <input type="text" class="form-control m-input" value="<?=(!empty($row->tag_min) ? $row->tag_min : '');?>" name="label_name_min[<?=($row->tag_id);?>]" style="width: 88%;" > &nbsp;

                                <input type="checkbox" name="tag_min_status[<?=$row->tag_id;?>]" <?=(!empty($row->tag_min_status) && $row->tag_min_status == 1 ? 'checked' : '');?> style="margin-top: 12px;" >
                                </div>
                                <?php endif; ?> 
                            </td>
                            <td id="order">
                                <input type="number" class="form-control m-input" value="<?=(!empty($row->order) && $row->order > 0 ? $row->order : $key+1);?>" name="label_order[<?=($row->tag_id);?>]" >
                            </td>
                            <td>
                                <input type="url" class="form-control m-input" value="<?=(!empty($row->tag_link) ? $row->tag_link : '');?>" pattern="https?://.+" name="label_rul[<?=($row->tag_id);?>]">        
                            </td>
                            <td id="limit">
                                <input type="text" class="form-control m-input" value="<?=(!empty($row->label_limit) ? $row->label_limit : '');?>" name="label_limit[<?=($row->tag_id);?>]"> 
                            </td>
                            <td id="maxlimit">
                                <input type="text" class="form-control m-input" value="<?=(!empty($row->label_limit_max) ? $row->label_limit_max : '');?>" name="upper_limit[<?=($row->tag_id);?>]"> 
                            </td>
                            <td id="maxlimit">
                                <input type="text" class="form-control m-input" value="<?=(!empty($row->lowar_limit) ? $row->lowar_limit : '');?>" name="lowar_limit_per[<?=($row->tag_id);?>]"> 
                            </td>
                            <td id="maxlimit">
                                <input type="text" class="form-control m-input" value="<?=(!empty($row->uppar_limit) ? $row->uppar_limit : '');?>" name="uppar_limit_per[<?=($row->tag_id);?>]"> 
                            </td>
                            
                            <td id="tags">
                                <select class="form-control m-input DynamicSelect2" name="tags[<?=($row->tag_id);?>]">
                                    <option value="">Select Tag</option>
                                    <?php if(!empty($ank_tags)) : ?>
                                        <?php foreach ($ank_tags as $tkey => $trow) : ?>
                                            <option value="<?=$trow->tag_id;?>" <?=($row->tags == $trow->tag_id ? 'selected' : '');?> > tag<?=$trow->tag_id;?> <?=$trow->tag_type;?> </option>
                                        <?php endforeach; ?>
                                    <?php endif;?>
                                </select>
                                <!-- <input type="text" class="form-control m-input" value="<?=(!empty($row->uppar_limit) ? $row->uppar_limit : '');?>" name="uppar_limit_per[<?=($row->tag_id);?>]">  -->
                            </td>
                            <td id="tags">
                                <select class="form-control m-input" name="resize[<?=($row->tag_id);?>]">
                                    <option value="">Select kpi resize</option>
                                    <option value="small" <?=(!empty($row->kpi_resize) && $row->kpi_resize == 'small' ? 'selected' : '');?> >small</option>
                                    <option value="large" <?=(!empty($row->kpi_resize) && $row->kpi_resize == 'large' ? 'selected' : '');?> >large</option>
                                    <option value="extra_large" <?=(!empty($row->kpi_resize) && $row->kpi_resize == 'extra_large' ? 'selected' : '');?> >extra large</option>   
                                </select>
                            </td>
                            <?php } } ?>
                        </tr>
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
    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <h3 class="m-portlet__head-text">
                        <?=(!empty($moduleData) ? $moduleData->module_name : '');?> / <?=(!empty($resource_list) ? $resource_list->location_name : '');?> / Graph Label
                    </h3>
                </div>
            </div>
          
        </div>
        <div class="m-portlet__body">
            <?php //$this->load->view("layout/flash_messages"); ?>
            <div class="col-md-12 row">
                <div class="form-group">
                    <select class="form-control m-input m-select2" id="filter_tag_graph" name="filter_tag_graph">
                        <option value="">Select Tag</option>
                        <?php if(!empty($ank_tags)) : ?>
                            <?php foreach ($ank_tags as $tkey => $trow) : ?>
                                <option value="<?=$trow->tag_id;?>" >tag<?=$trow->tag_id;?> - <?=$trow->tag_type;?></option>
                            <?php endforeach; ?>
                        <?php endif;?>
                    </select>
                </div>
            </div>
            <div id="questionListFilter">
                <form method="post" action="<?=site_url('admin/module/ModuleController/graphLabelAdd');?>" >
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" />
                <input type="hidden" name="module_id" value="<?=$module_id;?>">
                <input type="hidden" name="resource_id" value="<?=$resource_id;?>">
                <div class="table-responsive" id="divFilterGraph" style="overflow-y: hidden;">
                <table id="sample_2" class="table-bordered display">
                    <thead style="position: sticky;top: 0">
                        <tr>
                            <th class="header" scope="col" width="5%"  id="status">Status</th>
                            <th class="header" scope="col" width="5%" id="mobile">Mobile View</th>
                            <th class="header" scope="col" id="group">Group</th>
                            <th class="header" scope="col"  width="5%" id="column">Column</th>
                            <th class="header" scope="col" id="default">Default Label</th>
                            <th class="header"scope="col" id="graph1">Graph1 Trend 1 Hour</th>
                            <th class="header" scope="col" width="5%" id="is_live">Live</th>
                            <th class="header" scope="col" id="graph2">Graph2 Trend 8 Hours</th>
                            <th class="header" scope="col" width="5%" id="order">Order</th>
                            <th class="header" scope="col" id="link">Hyperlinked Report</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if(!empty($graph_label)){
                            foreach ($graph_label as $key => $row) {
                        ?>
                        <tr>
                            <td id="status" style="text-align: center;">
                                <input type="hidden" name="label_id[<?=$row->tag_id;?>]" value="<?=(!empty($row->label_id) ? $row->label_id : '');?>" >
                                <input type="hidden" name="tag_id[<?=$row->tag_id;?>]" value="<?=($row->tag_id);?>" >
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="label_status[<?=$row->tag_id;?>]" <?=(!empty($row->status) && $row->status == 1 ? 'checked' : '');?> style="margin-top: 12px;" >
                                </div>
                            </td>
                            <td id="mobile" style="text-align: center;">
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="mobile_view[<?=$row->tag_id;?>]" <?=(!empty($row->mobile_view) && $row->mobile_view == 1 ? 'checked' : '');?> style="margin-top: 12px;" >
                                </div>
                            </td>
                            <td id="group">
                                <select class="form-control m-input" name="group_id[<?=$row->tag_id;?>]" >
                                    <option value="">Select Group</option>
                                    <?php if(!empty($group_list)) {
                                        foreach ($group_list as $gkey => $grow) { ?>
                                            <option value="<?=$grow->group_id;?>" <?=(!empty($row->group_id) && $row->group_id ==  $grow->group_id ? 'selected' : '');?> ><?=$grow->group_name;?></option>
                                        <?php }
                                    } ?>
                                </select>
                            </td>
                            <td id="column">tag<?=$row->tag_id;?></td>
                            <td id="default">
                                <input type="hidden" class="form-control m-input" value="<?=$row->tag_type;?>" name="default_label[<?=($row->tag_id);?>]" > 
                                    <p><?=ucfirst($row->tag_type);?></p>
                            </td>
                            <td id="graph1">
                                <?php if($row->parameter_name == 'analog' && $row->tag_classification == 'Sensor' || $row->parameter_name == 'counter' && $row->tag_classification == 'Sensor') : ?>
                                <div class="form-group" style="display:inline-flex;width: 100%;">
                                <input type="text" class="form-control m-input" value="<?=(!empty($row->graph_trend_label) ? $row->graph_trend_label : '');?>" name="graph_trend_label[<?=($row->tag_id);?>]" style="width: 88%;" >  
                                &nbsp;
                                <input type="checkbox" name="graph_trend_label_status[<?=$row->tag_id;?>]" <?=(!empty($row->graph_trend_label_status) && $row->graph_trend_label_status == 1 ? 'checked' : '');?> style="margin-top: 12px;" >
                                </div>
                                <?php endif; ?>
                            </td>
                            <td id="is_live">
                                <div class="form-group">
                                    <label>
                                    <input type="checkbox" name="is_live[<?=$row->tag_id;?>]" <?=(!empty($row->is_live) && $row->is_live == 1 ? 'checked' : '');?> style="margin-top: 12px;" > is Live
                                    </label>
                                </div>
                            </td>
                            <td id="graph2">
                                <div class="form-group" style="display:inline-flex;width: 100%;">
                                <input type="text" class="form-control m-input" value="<?=(!empty($row->graph_trend_label_second) ? $row->graph_trend_label_second : '');?>" name="graph_trend_label_second[<?=($row->tag_id);?>]" style="width: 88%;" >&nbsp;  
                                <input type="checkbox" name="graph_trend_label_second_status[<?=$row->tag_id;?>]" <?=(!empty($row->graph_trend_label_second_status) && $row->graph_trend_label_second_status == 1 ? 'checked' : '');?> style="margin-top: 12px;" >
                                </div>
                            </td>
                            <td id="order">
                                <input type="number" class="form-control m-input" value="<?=(!empty($row->graph_order) && $row->graph_order > 0 ? $row->graph_order : $key+1);?>" name="graph_order[<?=($row->tag_id);?>]" >
                            </td>
                            <td id="link">
                                <input type="url" class="form-control m-input" value="<?=(!empty($row->tag_link) ? $row->tag_link : '');?>" pattern="https?://.+" name="tag_link[<?=($row->tag_id);?>]">        
                            </td>
                            <?php } } ?>
                        </tr>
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
    <div class="m-portlet m-portlet--mobile">
         <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <h3 class="m-portlet__head-text">
                        <?=(!empty($moduleData) ? $moduleData->module_name : '');?> / <?=(!empty($resource_list) ? $resource_list->location_name : '');?> / Combined Graph
                    </h3>
                </div>
            </div>
          
        </div>
        <div class="m-portlet__body">
            <?php //$this->load->view("layout/flash_messages"); ?>
            <div id="questionListFilter">
                <form method="post" action="<?=site_url('admin/module/ModuleController/dynamicTagGraphAdd');?>" >
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" />
                <input type="hidden" name="module_id" value="<?=$module_id;?>">
                <input type="hidden" name="resource_id" value="<?=$resource_id;?>">
                <div class="table-responsive">
                <table id="sample_3" class="table-bordered display nowrap" style="width:100%;table-layout: fixed;">
                    <thead>
                        <tr>
                            <th width="5%;">Status</th>
                            <th width="7%;">Mobile View</th>
                            <th>Graph Type</th>
                            <th>Group</th>
                            <th>Graph Label</th>
                            <th width="5%;">Target</th> 
                            <th>Tags</th>
                            <th>Order</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($chart_list)) { ?>
                            <?php foreach ($chart_list as $key => $row) { ?>
                                 <tr>
                           <td style="text-align: center;">
                                <input type="hidden" name="id[]" value="<?=$row->chart_id;?>" >
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="label_status[]" <?=(!empty($row->chart_status) && $row->chart_status == 1 ? 'checked' : '');?>  style="margin-top: 12px;" >
                                </div>
                           </td>
                           <td style="text-align: center;">
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="mobile_view[]" <?=(!empty($row->mobile_view) && $row->mobile_view == 1 ? 'checked' : '');?>  style="margin-top: 12px;" >
                                </div>
                           </td>
                           <td>
                               <select class="form-control m-input" name="graph_type[]" >
                                   <option>Select Graph Type</option>
                                   <option value="row" <?=(!empty($row->graph_type) && $row->graph_type == 'row' ? 'selected' : '');?> >Raw</option>
                                   <option value="dashboard" <?=(!empty($row->graph_type) && $row->graph_type == 'dashboard' ? 'selected' : '');?> >Dashboard</option>
                               </select>
                           </td>
                           <td>
                                <select class="form-control m-input" name="group_id[]" >
                                    <option value="">Select Group</option>
                                    <?php if(!empty($group_list)) {
                                        foreach ($group_list as $gkey => $grow) { ?>
                                            <option value="<?=$grow->group_id;?>" <?=(!empty($row->group_id) && $row->group_id ==  $grow->group_id ? 'selected' : '');?> ><?=$grow->group_name;?></option>
                                        <?php }
                                    } ?>
                                </select>
                           </td>
                            <td>
                               <input type="text" class="form-control m-input" value="<?=(!empty($row->chart_title) ? $row->chart_title : '');?>" name="graph_label[]" >
                            </td>
                            <td style="text-align: center;">
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="target[]" <?=(!empty($row->target_status) && $row->target_status == 1 ? 'checked' : '');?>  style="margin-top: 12px;" >
                                </div>
                            </td>
                            <td>
                                <select class="form-control m-input m-select2 DynamicSelect " name="ank_tags[<?=$key;?>][]" multiple >
                                    <option value="">Select tags</option>
                                    <?php if(!empty($ank_tags)) {
                                        if(!empty($row->tags_ids)){

                                            $selectedIds = explode(",",$row->tags_ids);
                                        }else{
                                            $selectedIds = array();
                                        }
                                        foreach ($ank_tags as $akey => $arow) { ?>
                                            <option value="<?=$arow->tag_id;?>" <?=(in_array($arow->tag_id,$selectedIds) ? 'selected' : '');?> ><?=$arow->tag_type;?></option>
                                        <?php }
                                    } ?>
                                </select>
                           </td>
                           <td>
                               <input type="number" class="form-control m-input" value="<?=(!empty($row->chart_order) ? $row->chart_order : '');?>" name="graph_order[]" >
                           </td>
                            <td style="display: flex;">
                                <input type="number" class="form-control m-input" value="<?=(!empty($row->limit_min) ? $row->limit_min : '');?>" placeholder="Min" name="limit_min[]" >
                                <input type="number" class="form-control m-input" value="<?=(!empty($row->limit_max) ? $row->limit_max : '');?>" placeholder="Max" name="limit_max[]" >
                                <i style="float: left;cursor: pointer;" class="fa fa-close ml-3 removeCloneRow" data-id="<?=(!empty($row->chart_id) ? $row->chart_id : '');?>" data-rel="checkboxOptionTable"></i>
                           </td>
                        </tr>
                        <?php    } ?>

                        <?php }else{ ?>
                        <tr>
                            <td style="text-align: center;">
                                <input type="hidden" name="id" value="" >
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="label_status[]" style="margin-top: 12px;" >
                                </div>
                            </td>
                            <td style="text-align: center;">
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="mobile_view[]" style="margin-top: 12px;" >
                                </div>
                            </td>
                            <td>
                                <select class="form-control m-input" name="graph_type[]" >
                                   <option>Select Graph Type</option>
                                   <option value="row">Raw</option>
                                   <option value="dashboard">Dashboard</option>
                                </select>
                            </td>
                           <td>
                                <select class="form-control m-input" name="group_id[]" >
                                    <option value="">Select Group</option>
                                    <?php if(!empty($group_list)) {
                                        foreach ($group_list as $gkey => $grow) { ?>
                                            <option value="<?=$grow->group_id;?>" <?=(!empty($row->group_id) && $row->group_id ==  $grow->group_id ? 'selected' : '');?> ><?=$grow->group_name;?></option>
                                        <?php }
                                    } ?>
                                </select>
                           </td>
                            <td>
                               <input type="text" class="form-control m-input" name="graph_label[]" >
                            </td>
                            <td style="text-align: center;">
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="target[]" style="margin-top: 12px;" >
                                </div>
                            </td>
                            <td>
                                <select class="form-control m-input m-select2 DynamicSelect " name="ank_tags[0][]" multiple >
                                    <option value="">Select tags</option>
                                    <?php if(!empty($ank_tags)) {
                                        foreach ($ank_tags as $akey => $arow) { ?>
                                            <option value="<?=$arow->tag_id;?>" ><?=$arow->tag_type;?></option>
                                        <?php }
                                    } ?>
                                </select>
                           </td>
                           <td>
                               <input type="number" class="form-control m-input" value="" name="graph_order[]" >
                           </td>
                           <td style="display: flex;">
                               <input type="number" class="form-control m-input" value="" placeholder="Min" name="limit_min[]" >
                                <input type="number" class="form-control m-input" value="" placeholder="Max" name="limit_max[]" >
                           </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
                </div>
                <div class="group-btn" style="text-align: right;margin-top: 15px;">
                    <strong style="text-decoration: underline;cursor: pointer;" class="cloneTableRow" data-rel="checkboxOptionTable" >Add New Value</strong>
                    <input class="btn btn-success m-btn" type="submit" name="submit" value="Submit">
                </div>
                </form>
            </div>
            <!--end: Datatable -->
        </div>
    </div>
    <div class="m-portlet m-portlet--mobile">
         <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <h3 class="m-portlet__head-text">
                        <?=(!empty($moduleData) ? $moduleData->module_name : '');?> / <?=(!empty($resource_list) ? $resource_list->location_name : '');?> / Complex kpi
                    </h3>
                </div>
            </div>
          
        </div>
        <div class="m-portlet__body">
            <?php //$this->load->view("layout/flash_messages"); ?>
            <div id="questionListFilter">
                <form method="post" action="<?=site_url('admin/module/ModuleController/addAnkTagLabel');?>" >
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" />
                <input type="hidden" name="module_id" value="<?=$module_id;?>">
                <input type="hidden" name="resource_id" value="<?=$resource_id;?>">
                <div class="table-responsive">
                <table id="sample_4" class="table-bordered display nowrap" style="width:100%;table-layout: fixed;">
                    <thead>
                        <tr>
                            <!-- <th width="5%">Status</th> -->
                            <!-- <th>Group</th> -->
                            <!-- <th>Label</th> -->
                            <th width="5%;">Mobile View</th>
                            <th>Tags</th>
                            <th>Operator</th>
                            <th width="5%">Value</th>
                            <th>Condition</th>
                            <th width="5%">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($labelList)) { ?>
                        <?php foreach ($labelList as $lkey => $lrow) { ?>
                            <?php if(!empty($lrow->tag_condition) && $lrow->tag_condition == "NA"){
                                $selected_val = 'NA';
                            } ?>
                        <tr>
                          <!--  <td width="5%">
                                <input type="hidden" name="id[]" value="<?=$lrow->id;?>" >
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="label_status[]" <?=(!empty($lrow->tag_status) && $lrow->tag_status == 1 ? 'checked' : '');?>  style="margin-top: 12px;" >
                                </div>
                           </td> -->
                          <!--  <td>
                                <select class="form-control m-input" name="group_id[]" >
                                    <option value="">Select Group</option>
                                    <?php if(!empty($group_list)) {
                                        foreach ($group_list as $gkey => $grow) { ?>
                                            <option value="<?=$grow->group_id;?>" <?=(!empty($lrow->group_id) && $lrow->group_id == $grow->group_id ? 'selected' : '' );?> ><?=$grow->group_name;?></option>
                                        <?php }
                                    } ?>
                                </select>
                           </td>
                            <td>
                               <input type="text" class="form-control m-input" value="<?=(!empty($lrow->label) ? $lrow->label : '');?>" name="graph_label[]" >
                            </td> -->
                            <td>
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="mobile_view[]" <?=(!empty($lrow->mobile_view) && $lrow->mobile_view == 1 ? 'checked' : '');?>  style="margin-top: 12px;" >
                                </div>
                            </td>
                            <td>
                                <input type="hidden" name="id[]" value="<?=$lrow->id;?>" >
                                <select class="form-control m-input m-select2 DynamicSelect2" name="ank_tags[]" >
                                    <option value="">Select tags</option>
                                    <?php if(!empty($ank_tags)) {
                                        foreach ($ank_tags as $akey => $arow) { ?>
                                            <option value="<?=$arow->tag_id;?>" <?=(!empty($lrow->tag_id) && $lrow->tag_id == $arow->tag_id ? 'selected' : '' );?> ><?=$arow->tag_type;?></option>
                                        <?php }
                                    } ?>
                                </select>
                           </td>
                           <td>
                                <select class="form-control m-input m-select2" name="operator[]"  >
                                    <option value="">Select Operator</option>
                                    <option value="=" <?=(!empty($lrow->operator) && $lrow->operator == "=" ? 'selected' : '' );?> >=</option>
                                    <option value="!=" <?=(!empty($lrow->operator) && $lrow->operator == "!=" ? 'selected' : '' );?> >!=</option>
                                    <option value="<=" <?=(!empty($lrow->operator) && $lrow->operator == "<=" ? 'selected' : '' );?> ><=</option>
                                    <option value=">=" <?=(!empty($lrow->operator) && $lrow->operator == ">=" ? 'selected' : '' );?> >>=</option>
                                </select>
                           </td>
                           <td width="5%">
                               <input type="number" class="form-control m-input" value="<?=(!empty($lrow->tag_val) ? $lrow->tag_val : '');?>" name="tag_value[]" >
                           </td>
                           <td>
                                <select class="form-control m-input m-select2" name="condition[]" >
                                    <option value="">Select Condition</option>
                                    <option value="AND" <?=(!empty($lrow->tag_condition) && $lrow->tag_condition == "AND" ? 'selected' : '' );?> >AND</option>
                                    <option value="NA" <?=(!empty($lrow->tag_condition) && $lrow->tag_condition == "NA" ? 'selected' : '' );?> >NA</option>
                                </select>
                           </td>
                           <td width="5%">
                               <i style="float: left;cursor: pointer;" class="fa fa-close ml-3 removeCloneRowNew" data-id="<?=(!empty($lrow->id) ? $lrow->id : '');?>" data-rel="checkboxOptionTable"></i>
                           </td>
                        </tr>
                        <?php } 
                        } else { ?>
                        <tr>
                         <!--   <td width="5%">
                                 <input type="hidden" name="id[]" value="" >
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="label_status[]" style="margin-top: 12px;" >
                                </div>
                           </td> -->
                          <!--  <td>
                                <select class="form-control m-input" name="group_id[]" >
                                    <option value="">Select Group</option>
                                    <?php if(!empty($group_list)) {
                                        foreach ($group_list as $gkey => $grow) { ?>
                                            <option value="<?=$grow->group_id;?>" ><?=$grow->group_name;?></option>
                                        <?php }
                                    } ?>
                                </select>
                           </td>
                            <td>
                               <input type="text" class="form-control m-input" value="" name="graph_label[]" >
                            </td> -->
                            <td>
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="mobile_view[]" style="margin-top: 12px;" >
                                </div>
                            </td>
                            <td>
                                <select class="form-control m-input m-select2 DynamicSelect2" name="ank_tags[]" >
                                    <option value="">Select tags</option>
                                    <?php if(!empty($ank_tags)) {
                                        foreach ($ank_tags as $akey => $arow) { ?>
                                            <option value="<?=$arow->tag_id;?>" ><?=$arow->tag_type;?></option>
                                        <?php }
                                    } ?>
                                </select>
                           </td>
                           <td>
                                <select class="form-control m-input m-select2" name="operator[]"  >
                                    <option value="">Select Operator</option>
                                    <option value="=" >=</option>
                                    <option value="!=" >!=</option>
                                    <option value="<=" ><=</option>
                                    <option value=">=" >>=</option>
                                </select>
                           </td>
                           <td width="5%">
                               <input type="number" class="form-control m-input" value="<?=(!empty($row->chart_order) ? $row->chart_order : '');?>" name="tag_value[]" >
                           </td>
                           <td>
                                <select class="form-control m-input m-select2" name="condition[]" >
                                    <option value="">Select Condition</option>
                                    <option value="AND" >AND</option>
                                    <option value="NA" >NA</option>
                                </select>
                           </td>
                           <td width="5%">
                               <!-- <i style="float: left;cursor: pointer;" class="fa fa-close ml-3 removeCloneRowNew" data-id="" data-rel="checkboxOptionTable"></i> -->
                           </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>

                </div>
                <hr>
                <div class="col-md-12 row">
                    <div class="col-md-2">
                        <br/>
                        <button type="button" class="btn cloneTableRowNew"><i style="cursor: pointer;" class="fa fa-plus ml-3 " data-rel="checkboxOptionTable" aria-hidden="true"></i> Add New</button>
                        <div class="form-group" style="display:inline-flex;margin-left: 12px;">
                            <input type="checkbox" name="label_status" <?=(!empty($labelList[0]->tag_status) && $labelList[0]->tag_status == 1 ? 'checked' : '');?>  style="margin-top: 12px;" >
                        </div>
                    </div>
                    <div class="col-md-2">
                        <label>Label</label>
                        <input type="text" class="form-control m-input" name="display_label" value="<?=(!empty($labelList) && $labelList[0]->tag_disp_label != '' ? $labelList[0]->tag_disp_label : '');?>" placeholder="Display Label" >
                    </div>
                    <div class="col-md-2">
                        <label>Conditional Value</label>
                        <input type="text" class="form-control m-input" name="display_val" value="<?=(!empty($labelList) && $labelList[0]->tag_disp_val != '' ? $labelList[0]->tag_disp_val : '');?>" placeholder="Display value">
                    </div>
                    <div class="col-md-2">
                        <label>Default value</label>
                        <input type="text" class="form-control m-input" name="else_display_val" value="<?=(!empty($labelList) && $labelList[0]->tag_disp_else_val != '' ? $labelList[0]->tag_disp_else_val : '');?>" placeholder="Else Display value">
                    </div>
                    <div class="col-md-2">
                        <label>Group</label>
                        <select class="form-control m-input" name="group_id" >
                            <option value="">Select Group</option>
                            <?php if(!empty($group_list)) {
                                foreach ($group_list as $gkey => $grow) { ?>
                                    <option value="<?=$grow->group_id;?>" <?=(!empty($labelList) && $labelList[0]->group_id == $grow->group_id ? 'selected' : '');?> ><?=$grow->group_name;?></option>
                                <?php }
                            } ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <br/>
                        <div class="group-btn" style="text-align: right;">
                            <input class="btn btn-success m-btn" type="submit" name="submit" value="Submit">
                        </div>
                    </div>
                </div>
                </form>
            </div>
            <!--end: Datatable -->
        </div>
    </div>
    <div class="m-portlet m-portlet--mobile">
         <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <h3 class="m-portlet__head-text">
                        <?=(!empty($moduleData) ? $moduleData->module_name : '');?> / <?=(!empty($resource_list) ? $resource_list->location_name : '');?> / Limit Graph
                    </h3>
                </div>
            </div>
          
        </div>
        <div class="m-portlet__body">
            <?php //$this->load->view("layout/flash_messages"); ?>
            <div id="questionListFilter">
                <form method="post" action="<?=site_url('admin/module/ModuleController/addLimitGraph');?>" >
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" />
                <input type="hidden" name="module_id" value="<?=$module_id;?>">
                <input type="hidden" name="resource_id" value="<?=$resource_id;?>">
                <!-- <div class="table-responsive"> -->
                <table id="sample_5" class="table-bordered display nowrap" style="width:100%;table-layout: fixed;">
                    <thead>
                        <tr>
                            <th>Status</th>
                            <th>Mobile view</th>
                            <th>Group</th>
                            <th>Label</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="hidden" name="id" value="<?=(!empty($limit_graph) && $limit_graph->id > 0 ? $limit_graph->id : '' );?>">
                                    <input type="checkbox" name="label_status" <?=(!empty($limit_graph) && $limit_graph->graph_status == 1 ? 'checked' : '' );?> style="margin-top: 12px; margin-left: 20px;" >
                                </div>
                            </td>
                            <td>
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="mobile_view" <?=(!empty($limit_graph) && $limit_graph->mobile_view == 1 ? 'checked' : '' );?> style="margin-top: 12px; margin-left: 20px;" >
                                </div>
                            </td>
                            <td>
                               <select class="form-control m-input" name="group_id" >
                                    <option value="">Select Group</option>
                                    <?php if(!empty($group_list)) {
                                        foreach ($group_list as $gkey => $grow) { ?>
                                            <option value="<?=$grow->group_id;?>" <?=(!empty($limit_graph) && $limit_graph->group_id == $grow->group_id ? 'selected' : '' );?> ><?=$grow->group_name;?></option>
                                        <?php }
                                    } ?>
                                </select>
                            </td>
                            <td>
                                <input type="text" class="form-control m-input" value="<?=(!empty($limit_graph) && $limit_graph->graph_label != '' ? $limit_graph->graph_label : '' );?>" name="graph_label"  > 
                            </td>
                        </tr>
                    </tbody>
                </table>
                <!-- </div> -->
                <div class="group-btn" style="text-align: right;margin-top: 15px;">
                    <input class="btn btn-success m-btn" type="submit" name="submit" value="Submit">
                </div>
                </form>
            </div>
            <!--end: Datatable -->
        </div>
    </div>
    <div class="m-portlet m-portlet--mobile">
         <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <h3 class="m-portlet__head-text">
                        <?=(!empty($moduleData) ? $moduleData->module_name : '');?> / <?=(!empty($resource_list) ? $resource_list->location_name : '');?> / Boolean  Tag Color Definition
                    </h3>
                </div>
            </div>
          
        </div>
        <div class="m-portlet__body">
            <?php //$this->load->view("layout/flash_messages"); ?>
            <div id="questionListFilter">
                <form method="post" action="<?=site_url('admin/module/ModuleController/addBooleanTag');?>" >
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" />
                <input type="hidden" name="module_id" value="<?=$module_id;?>">
                <input type="hidden" name="resource_id" value="<?=$resource_id;?>">
                <div class="table-responsive">
                <table id="sample_new_1" class="table-bordered display nowrap" style="width:100%;">
                    <thead>
                        <tr>
                            <!-- <th width="5%;">Status</th> -->
                            <th>Tag</th>
                            <th>Operator</th>
                            <th>Value</th>
                            <th>Color</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($booleanList) && $booleanList != false) { ?>
                        <?php foreach ($booleanList as $key => $row) : ?>
                        <tr>
                          <!--   <td style="text-align: center;">
                              
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="tag_status[<?=$key;?>]" <?=(!empty($row->tag_status) && $row->tag_status == '1' ? 'checked' : '' );?> style="margin-top: 12px;" >
                                </div>
                            </td> -->
                            <td>
                                  <input type="hidden" name="id[<?=$key;?>]" value="<?=(!empty($row->id) && $row->id != '' ? $row->id : '' );?>" >
                                <select class="form-control m-input m-select2 DynamicSelect2 " name="ank_tags[<?=$key;?>]" >
                                    <option value="">Select tags</option>
                                    <?php if(!empty($boolean_tag)) {
                                        foreach ($boolean_tag as $bkey => $brow) { ?>
                                            <option value="<?=$brow->tag_id;?>" <?=(!empty($row->tag_id) && $row->tag_id == $brow->tag_id ? 'selected' : '' );?> ><?=$brow->tag_type;?></option>
                                        <?php }
                                    } ?>
                                </select>
                            </td>
                            <td>
                                <select class="form-control m-input m-select2" name="operator[<?=$key;?>]"  >
                                    <option value="">Select Operator</option>
                                    <option value="=" <?=(!empty($row->tag_operator) && $row->tag_operator == '=' ? 'selected' : '' );?> >=</option>
                                    <option value="!=" <?=(!empty($row->tag_operator) && $row->tag_operator == '!=' ? 'selected' : '' );?> >!=</option>
                                    <option value="<=" <?=(!empty($row->tag_operator) && $row->tag_operator == '<=' ? 'selected' : '' );?> ><=</option>
                                    <option value=">=" <?=(!empty($row->tag_operator) && $row->tag_operator == '>=' ? 'selected' : '' );?> >=</option>
                                </select>
                            </td>
                            <td>
                                <input type="text" name="tag_val[<?=$key;?>]" class="form-control m-input" value="<?=(!empty($row->tag_value) && $row->tag_value != '' ? $row->tag_value : '' );?>" placeholder="value">
                            </td>
                            <td>
                               <input type="color" name="tag_color[<?=$key;?>]" value="<?=(!empty($row->tag_color) && $row->tag_color != '' ? $row->tag_color : '#FFFFFF' );?>" >
                            </td>
                            <td>
                                <!-- <i style="float: left;cursor: pointer;" class="fa fa-close ml-3 removebooleantag" data-id="<?=(!empty($row->id) ? $row->id : '');?>"></i> -->
                                <i style="float: left;cursor: pointer;" class="fa fa-close ml-3 removebooleantag" data-id="<?=(!empty($row->id) ? $row->id : '');?>" data-rel="checkboxOptionTable"></i>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php }else{ ?>
                        <tr>
                           <!--  <td style="text-align: center;">
                                <input type="hidden" name="id" value="" >
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="tag_status[]" style="margin-top: 12px;" >
                                </div>
                            </td> -->
                            <td>
                                <select class="form-control m-input m-select2 DynamicSelect2" name="ank_tags[]" >
                                    <option value="">Select tags</option>
                                    <?php if(!empty($boolean_tag)) {
                                        foreach ($boolean_tag as $bkey => $brow) { ?>
                                            <option value="<?=$brow->tag_id;?>" ><?=$brow->tag_type;?></option>
                                        <?php }
                                    } ?>
                                </select>
                            </td>
                            <td>
                                <select class="form-control m-input m-select2" name="operator[]"  >
                                    <option value="">Select Operator</option>
                                    <option value="=">=</option>
                                    <option value="!=">!=</option>
                                    <option value="<="><=</option>
                                    <option value=">=">=</option>
                                </select>
                            </td>
                            <td>
                                <input type="text" name="tag_val[]" class="form-control m-input" value="" placeholder="value">
                            </td>
                            <td>
                               <input type="color" name="tag_color[]" value="#FFFFFF" >
                            </td>
                            <td></td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
                </div>
                <div class="group-btn" style="text-align: right;margin-top: 15px;">
                    <strong style="text-decoration: underline;cursor: pointer;" class="addcloneTableRow" data-rel="checkboxOptionTable" >Add New Value</strong>
                    <input class="btn btn-success m-btn" type="submit" name="submit" value="Submit">
                </div>
                </form>
            </div>
            <!--end: Datatable -->
        </div>
    </div>
    
</div> 

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/bootstrap-switch.js" type="text/javascript"></script>
<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>
<script type="text/javascript">
    $("#filter_tag").on("change", function(){
        var tag_id = $(this).val();
        var module_id = $("#module_id").val();
        var resource_id = $("#resource_id").val();
        $.ajax({
            type: 'post',
            url: site_url+"admin/module/ModuleController/FilterAnkTagsList",
            data: {tag_id:tag_id,resource_id:resource_id,module_id:module_id},
            success: function (data) {
                // console.log(data);
                $("#divFilterTable").html(data);
            }
        });
    });
    $("#filter_tag_graph").on("change", function(){
        var tag_id = $(this).val();
        var module_id = $("#module_id").val();
        var resource_id = $("#resource_id").val();
        $.ajax({
            type: 'post',
            url: site_url+"admin/module/ModuleController/FilterAnkTagsGraphLabelList",
            data: {tag_id:tag_id,resource_id:resource_id,module_id:module_id},
            success: function (data) {
                // console.log(data);
                $("#divFilterGraph").html(data);
            }
        });
    });
</script>

<script type="text/javascript">
    $('#sample_1').dataTable({
        "paging":   false,
        "ordering": false,
        "info":     false,
        "searching": false
    });
    $('#samplenew_1').dataTable({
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
    $('#sample_6').dataTable({
        "paging":   false,
        "ordering": false,
        "info":     false,
        "searching": false
    });
    $('#sample_new_1').dataTable({
        "paging":   false,
        "ordering": false,
        "info":     false,
        "searching": false
    });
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
</script>
<script type="text/javascript">
    $(".DynamicSelect2").select2();
    $("#filter_tag").select2();
    $("#filter_tag_graph").select2();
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
<script type="text/javascript">
    $(document).ready(function(){
        $('select[name="condition[]"]').on('change', function(){    
            if($(this).val() == 'NA'){
                $("button.cloneTableRowNew").attr('disabled','disabled');
            }else{
                $('button.cloneTableRowNew').removeAttr('disabled');
            }
        });
        <?php if($selected_val == 'NA') : ?>
            $("button.cloneTableRowNew").attr('disabled','disabled');
        <?php endif; ?>

    });
</script>
<script type="text/javascript">
    function makeid(length) {
        var result = '';
        var characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
        var charactersLength = characters.length;
        for ( var i = 0; i < length; i++ ) {
            result += characters.charAt(Math.floor(Math.random() * charactersLength));
        }
        return result;
    }
    $(document).ready(function(){
        <?php if(!empty($chart_list)) { ?>
            var i_countar = "<?=count($chart_list);?>";
            i_countar--;
        <?php }else{ ?>
            var i_countar = 0;
        <?php } ?>
        $(".cloneTableRow").click(function(){
            i_countar++;
            var uniqueId =  makeid(5);
            var rowCount = $('#sample_3 tr').length;
            var rowHtml = '<tr valign="top"><td style="text-align: center;"><input type="hidden" name="label_id" value="" ><div class="form-group" style="display:inline-flex;"><input type="checkbox" name="label_status[]" style="margin-top: 12px;" ></div></td><td style="text-align: center;"><div class="form-group" style="display:inline-flex;"><input type="checkbox" name="mobile_view[]" style="margin-top: 12px;" ></div></td><td><select class="form-control m-input" name="graph_type[]" ><option>Select Graph Type</option><option value="row">Raw</option><option value="dashboard">Dashboard</option></select></td><td><select class="form-control m-input" name="group_id[]" ><option value="">Select Group</option><?php if(!empty($group_list)) {foreach ($group_list as $gkey => $grow) { ?><option value="<?=$grow->group_id;?>" <?=(!empty($row->group_id) && $row->group_id ==  $grow->group_id ? 'selected' : '');?> ><?=$grow->group_name;?></option><?php }} ?></select></td><td><input type="text" class="form-control m-input" name="graph_label[]" ></td><td style="text-align: center;"><div class="form-group" style="display:inline-flex;"><input type="checkbox" name="target[]" style="margin-top: 12px;" ></div></td><td><select class="form-control m-input m-select2 DynamicSelect " id="'+uniqueId+'" name="ank_tags['+i_countar+'][]" multiple ><option value="">Select tags</option><?php if(!empty($ank_tags)) { foreach ($ank_tags as $akey => $arow) { ?><option value="<?=$arow->tag_id;?>" ><?=$arow->tag_type;?></option><?php }} ?></select></td><td><input type="number" class="form-control m-input" value="" name="graph_order[]" ></td><td style="display: flex;"><input type="number" class="form-control m-input" value="" placeholder="Min" name="limit_min[]" ><input type="number" class="form-control m-input" value="" placeholder="Max" name="limit_max[]" ><i style="float: left;cursor: pointer;" class="fa fa-close ml-3 removeCloneRow" data-rel="checkboxOptionTable"></i></td></tr>';

            $("#sample_3").append(rowHtml);
            $("#"+uniqueId).select2({
                placeholder:"Select tags"
            });
            $("#"+uniqueId).on("select2:select", function (evt) {
                var element = evt.params.data.element;
                var $element = $(element);
              
                $element.detach();
                $(this).append($element);
                $(this).trigger("change");
            });
        });
        $("#sample_3").on('click','.removeCloneRow',function(){
            var id = $(this).attr("data-id");
            if(typeof id !='undefined'){
                var confirm_action = confirm("Are you sure to delete!");
                if (confirm_action == true) {
                    i_countar--;
                    $(this).parent().parent().remove();
                    removeCloneRowFromDatabase(id);
                }else{
                    return false;
                }
            }else{
                $(this).parent().parent().remove();
            }
        });

        $(".cloneTableRowNew").click(function(){
            var row_html = '<tr><td><select class="form-control m-input m-select2 DynamicSelect2" name="ank_tags[]" ><option value="">Select tags</option><?php if(!empty($ank_tags)) { foreach ($ank_tags as $akey => $arow) { ?><option value="<?=$arow->tag_id;?>" ><?=$arow->tag_type;?></option><?php }} ?></select></td><td><select class="form-control m-input m-select2" name="operator[]"  ><option value="">Select Operator</option><option value="=" >=</option><option value="!=" >!=</option><option value="<=" ><=</option><option value=">=" >>=</option></select></td><td width="5%"><input type="number" class="form-control m-input" value="" name="tag_value[]" ></td><td><select class="form-control m-input m-select2" name="condition[]" ><option value="">Select Condition</option><option value="AND" >AND</option><option value="NA" >NA</option></select></td><td width="5%"><i style="float: left;cursor: pointer;" class="fa fa-close ml-3 removeCloneRowNew" data-id="" data-rel="checkboxOptionTable"></i></td></tr>';
            $("#sample_4").append(row_html);
            $(".DynamicSelect2").select2();
            $('select[name="condition[]"]').on('change', function(){    
                if($(this).val() == 'NA'){
                    $("button.cloneTableRowNew").attr('disabled','disabled');
                }else{
                    $('button.cloneTableRowNew').removeAttr('disabled');
                }
            });
        });
        $("#sample_4").on('click','.removeCloneRowNew',function(){
            var id = $(this).attr("data-id");
            if(typeof id !='undefined' && id != ''){
                var confirm_action = confirm("Are you sure to delete!");
                if (confirm_action == true) {
                    $(this).parent().parent().remove();
                    deleteRowFromTable(id);
                }else{
                    return false;
                }
            }else{
                $(this).parent().parent().remove();
            }
        });
        $(".addcloneTableRow").click(function(){
            /*<td style="text-align: center;"><input type="hidden" name="id" value="" ><div class="form-group" style="display:inline-flex;"><input type="checkbox" name="tag_status[]" style="margin-top: 12px;" ></div></td>*/
            var row_html = '<tr><td><select class="form-control m-input DynamicSelect2" name="ank_tags[]" ><option value="">Select tags</option><?php if(!empty($boolean_tag)) {foreach ($boolean_tag as $bkey => $brow) { ?><option value="<?=$brow->tag_id;?>" ><?=$brow->tag_type;?></option><?php }} ?></select></td><td><select class="form-control m-input m-select2" name="operator[]"  ><option value="">Select Operator</option><option value="=">=</option><option value="!=">!=</option><option value="<="><=</option><option value=">=">=</option></select></td><td><input type="text" name="tag_val[]" class="form-control m-input" value="" placeholder="value"></td><td><input type="color" name="tag_color[]" value="#FFFFFF" ></td><td width="5%"><i style="float: left;cursor: pointer;" class="fa fa-close ml-3 removebooleantag" data-id="" data-rel="checkboxOptionTable"></i></td></tr>';
            $("#sample_new_1").append(row_html);
            $(".DynamicSelect2").select2();
            $("#sample_new_1").on('click','.removebooleantag',function(){
                var id = $(this).attr("data-id");
                if(typeof id !='undefined' && id != ''){
                    var confirm_action = confirm("Are you sure to delete!");
                    if (confirm_action == true) {
                        $(this).parent().parent().remove();
                        deleteBooleanTag(id);
                    }else{
                        return false;
                    }
                }else{
                    $(this).parent().parent().remove();
                }
            });
        });
        
    });

    function removeCloneRowFromDatabase(chart_id){
        $.ajax({
            type: 'post',
            url: site_url+"admin/module/ModuleController/deleteTagsChart",
            data: {chart_id:chart_id},
            success: function (data) {

            }
        });
    }
    function deleteRowFromTable(id){
        $.ajax({
            type: 'post',
            url: site_url+"admin/module/ModuleController/deleteAnkTagLabel",
            data: {id:id},
            success: function (data) {

            }
        });
    }
    function deleteBooleanTag(id){
        $.ajax({
            type: 'post',
            url: site_url+"admin/module/ModuleController/deleteAnkTagboolean",
            data: {id:id},
            success: function (data) {

            }
        });
    }
</script>
<script type="text/javascript">
    <?php if(!empty($ankTagsLabel)) { ?>
        var q_countar = "<?=count($ankTagsLabel);?>";
    <?php }else{ ?>
        var q_countar = 0;
    <?php } ?>
    $(".addNewKpiRow").click(function(){
        q_countar++;
        var row_html = '<tr><td id="status" style="text-align: center;"><input type="hidden" name="label_id[]" value="" ><div class="form-group" style="display:inline-flex;"><input type="checkbox" name="label_status[]" style="margin-top: 12px;" ></div></td><td id="status" style="text-align: center;"><div class="form-group" style="display:inline-flex;"><input type="checkbox" name="mobile_view[]" style="margin-top: 12px;" ></div></td><td id="status" style="text-align: center;"><div class="form-group" style="display:inline-flex;"><input type="checkbox" name="label_topfill[]"  style="margin-top: 12px;" /></div></td><td id="status" style="text-align: center;"><div class="form-group" style="display:inline-flex;"><input type="checkbox" name="is_alarm[]"  style="margin-top: 12px;" /></div></td><td id="status"><div class="form-group"><label><input type="checkbox" name="is_live[]" style="margin-top: 12px;" > is Live</label></div></td><td><select class="form-control m-input" name="group_id[]" ><option value="">Select Group</option><?php if(!empty($group_list)) {foreach ($group_list as $gkey => $grow) { ?><option value="<?=$grow->group_id;?>" ><?=$grow->group_name;?></option><?php }} ?></select></td><td><select class="form-control m-input DynamicSelect2" onchange="functionChangeTag(this,'+q_countar+')" name="tag_id[]"><option value="">Select Tag</option><?php if(!empty($ankTags)) : ?><?php foreach ($ankTags as $tkey => $trow) : ?><option value="<?=$trow->tag_id;?>" data-parameter_name = "<?=$trow->parameter_name;?>" data-tag_classification = "<?=$trow->tag_classification;?>" ><?=$trow->tag_id;?> - <?=$trow->tag_type;?> </option><?php endforeach; ?><?php endif;?></select></td><td ><div class="form-group" style="display:inline-flex;width: 100%;" id="tag_dashbord_'+q_countar+'" ><input type="text" class="form-control m-input" value="" name="label_name[]" style="width: 88%;" >  &nbsp;<input type="checkbox" name="tag_dashboard_status[]" style="margin-top: 12px;" ></div></td><td><div class="form-group" style="display:inline-flex; width: 100%;" id="tag_label_'+q_countar+'" ><input type="text" class="form-control m-input" value="" name="label_name_dashboard[]" style="width: 88%;" >&nbsp;<input type="checkbox" name="tag_label_status[]" style="margin-top: 12px;" ></div></td><td><div class="form-group" style="display:inline-flex; width: 100%;" id="tag_avg_'+q_countar+'"><input type="text" class="form-control m-input" value="" name="label_name_avg[]" style="width: 88%;" > &nbsp;<input type="checkbox" name="tag_avg_status[]" style="margin-top: 12px;" ></div></td><td><div class="form-group" style="display:inline-flex; width: 100%;" id="tag_max_'+q_countar+'"><input type="text" class="form-control m-input" value="" name="label_name_max[]" style="width: 88%;" > &nbsp;<input type="checkbox" name="tag_max_status[]" style="margin-top: 12px;" ></div></td><td><div class="form-group" style="display:inline-flex; width: 100%;" id="tag_min_'+q_countar+'"><input type="text" class="form-control m-input" value="" name="label_name_min[]" style="width: 88%;" > &nbsp;<input type="checkbox" name="tag_min_status[]" style="margin-top: 12px;" ></div></td><td id="order"><input type="number" class="form-control m-input" value="" name="label_order[]" ></td><td><input type="url" class="form-control m-input" value="" pattern="https?://.+" name="label_rul[]"></td><td id="order"><input type="text" class="form-control m-input" value="" name="label_limit[]"> </td><td id="order"><input type="text" class="form-control m-input" value="" name="upper_limit[]"> </td><td id="order"><input type="text" class="form-control m-input" value="" name="lowar_limit_per[]"></td><td id="order"><input type="text" class="form-control m-input" value="" name="uppar_limit_per[]"> </td><td id="tags"><select class="form-control m-input DynamicSelect2" name="tags[]"><option value="">Select Tag</option><?php if(!empty($ank_tags)) : ?><?php foreach ($ank_tags as $tkey => $trow) : ?><option value="<?=$trow->tag_id;?>" > tag<?=$trow->tag_id;?> <?=$trow->tag_type;?> </option><?php endforeach; ?><?php endif;?></select></td><td id="tags"><select class="form-control m-input" name="resize[]"><option value="">Select kpi resize</option><option value="small">small</option><option value="large">large</option><option value="extra_large">extra large</option></select></td><td id="status"><i style="float: left;cursor: pointer;" class="fa fa-close ml-3 remove_kpi" data-id="" data-rel="checkboxOptionTable"></i></td></tr>';
        $("#samplenew_1").append(row_html);
        $(".DynamicSelect2").select2();
    });
    $("#samplenew_1").on('click','.remove_kpi',function(){
        var id = $(this).attr("data-id");
        if(typeof id !='undefined' && id != ''){
            var confirm_action = confirm("Are you sure to delete!");
            if (confirm_action == true) {
                $(this).parent().parent().remove();
                delete_kpi(id);
            }else{
                return false;
            }
        }else{
            $(this).parent().parent().remove();
        }
    });
    function delete_kpi(id){
        $.ajax({
            type: 'post',
            url: site_url+"admin/module/ModuleController/deleteKPILabel",
            data: {id:id},
            success: function (data) {

            }
        });
    }
    function functionChangeTag(field,ids = '0'){
        var tag_ids = $(field).val();
        var parameter_name = $(field).find(':selected').data('parameter_name');
        var tag_classification = $(field).find(':selected').data('tag_classification');
        var tag_dashbord = "#tag_dashbord_"+ids;
        var tag_label = "#tag_label_"+ids;
        var tag_avg = "#tag_avg_"+ids;
        var tag_max = "#tag_max_"+ids;
        var tag_min = "#tag_min_"+ids;

        if(parameter_name == 'analog' && tag_classification == 'Sensor' || parameter_name == 'counter' && tag_classification == 'Sensor' || parameter_name == 'boolean'){
            // $(tag_dashbord).show();
            $(tag_dashbord).css('display', 'inline-flex');
        }else{
            $(tag_dashbord).hide();
        }
        if(parameter_name == 'counter' && (tag_classification == 'Sensor' || tag_classification == "Manual")){
            $(tag_label).css('display', 'inline-flex');
            $(tag_label).show();
        }else{
            $(tag_label).hide();
        }
        if(parameter_name == 'analog' && tag_classification == 'Sensor' || parameter_name == 'analog' && tag_classification == 'Manual'){
            $(tag_avg).css('display', 'inline-flex');
        }else{
            $(tag_avg).hide();
        }
        if(parameter_name == 'analog' && tag_classification == 'Sensor'){
            $(tag_max).css('display', 'inline-flex');
        }else{
            $(tag_max).hide();
        }
        if(parameter_name == 'analog' && tag_classification == 'Sensor'){
            $(tag_min).css('display', 'inline-flex');
        }else{
            $(tag_min).hide();
        }

    }
</script>
