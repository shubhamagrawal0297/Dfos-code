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
    #sample_11 > thead{
        background: rgb(30,62,158) !important;
        color: white;
        vertical-align: middle;
        border: 0;
    }

    .header {
        position: sticky;
        top:0;
    }

    /*new style*/
    #sampleone_3 tbody td{
        max-width: 750px !important; 
        min-width: 150px !important;
        white-space: normal;
    }
    #sampleone_3 thead th{
        max-width: 750px !important; 
        min-width: 150px !important;
        white-space: normal;
    }
    #sampleone_3 tbody td#headList, #sampleone_3 thead th#headList{
        min-width: 50px !important;
    }
    #tableStatus tbody td{
        max-width: 750px !important; 
        min-width: 150px !important;
        white-space: normal;
    }
    #tableStatus thead th{
        max-width: 750px !important; 
        min-width: 150px !important;
        white-space: normal;
    }
    #tableStatus tbody td#headList, #tableStatus thead th#headList{
        min-width: 50px !important;
    }
    #booleantableStatus tbody td{
        max-width: 750px !important; 
        min-width: 150px !important;
        white-space: normal;
    }
    #booleantableStatus thead th{
        max-width: 750px !important; 
        min-width: 150px !important;
        white-space: normal;
    }
    #booleantableStatus tbody td#headList, #booleantableStatus thead th#headList{
        min-width: 50px !important;
    }
    #sample_3 thead th{
        max-width: 750px !important; 
        min-width: 200px !important;
        white-space: normal;
    }
    #sample_3 thead th#boxStatus{
        max-width: 50px !important; 
        min-width: 50px !important;
        white-space: normal;
    }

    #sample_3 tbody td{
        max-width: 750px !important; 
        min-width: 200px !important;
        white-space: normal;
    }
    #sample_3 tbody td#boxStatus{
        max-width: 50px !important; 
        min-width: 50px !important;
        white-space: normal;
    }
    #samplenew_1 > thead {
        border: 0;
        background: rgb(30,62,158) !important;
        color: white;
        vertical-align: middle;
    }
    #samplenew_1 thead th{
        max-width: 750px !important; 
        min-width: 200px !important;
        white-space: normal;
    }
    #samplenew_1 tbody td{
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

    /*economics_kpi_table*/
    #sampleone_2 > thead, #sampleone_3 > thead, #tableStatus > thead, #booleantableStatus > thead, #sampleone_4 > thead, #sampleone_5 > thead, #economics_table > thead,#economics_table_kpi > thead, #economics_kpi_table > thead{
        border: 0;
        background: rgb(30,62,158) !important;
        color: white;
        vertical-align: middle;
    }
    #sampleone_2 thead th {
        max-width: 750px !important; 
        min-width: 200px !important;
        white-space: normal;
    }
    #sampleone_2 tbody td {
        max-width: 750px !important; 
        min-width: 200px !important;
        white-space: normal;
    }
    #sampleone_2 tbody td#status{
        max-width: 750px !important; 
        white-space: normal;
        min-width: 60px !important;
    }
    #sampleone_2 thead th#status{
        max-width: 750px !important; 
        white-space: normal;
        min-width: 60px !important;
    }    
    #sampleone_2 tbody td#group{
        max-width: 750px !important; 
        white-space: normal;
        min-width: 100px !important;
    }
    #sampleone_2 thead th#group{
        max-width: 750px !important; 
        white-space: normal;
        min-width: 100px !important;
    }
    thead#tblHead, thead#graphHead{
        position: sticky;
        top: 0;
    }
</style>
<link href="<?=site_url();?>assets/css/email.multiple.css" rel="stylesheet" type="text/css" />
<!-- production -->
<div class="m-content">
    <div class="m-portlet m-portlet--mobile">
         <div class="m-portlet__head">
            <div class="m-portlet__head-caption row" style="display: flex;">
                <div class="col-md-6">
                    <div class="m-portlet__head-title">
                        <h3 class="m-portlet__head-text">
                            <?=(!empty($moduleData) ? $moduleData->module_name : '');?> / <?=(!empty($resource_list) ? $resource_list->location_name : '');?> / KPI Label
                        </h3>
                    </div>
                </div>
                <div class="col-md-6 text-right">
                    <a href="<?=site_url('admin/module/dashboard/label/edit/').$module_id?>" style="margin-top: 12px;" class="btn btn-success">Back</a>
                    <a href="<?=site_url('admin/module/dashboard/label/add/').$resource_id?>?module_id=<?=$module_id;?>" style="margin-top: 12px;" class="btn btn-blueButton">APQ Settings</a>
                </div>
                
               
            </div>
        </div>
        <div class="m-portlet__body">
            <?php $this->load->view("layout/flash_messages"); ?>
            <div id="questionListFilter">
                <form method="post" action="<?=site_url('admin/module/ModuleController/addKPILabel');?>" >

                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                <input type="hidden" id="module_id" name="module_id" value="<?=$module_id;?>">
                <input type="hidden" id="resource_id" name="resource_id" value="<?=$resource_id;?>">
                <div class="table-responsive" id="divFilterTable" style="overflow-x: auto;max-height:550px;">
                <table id="samplenew_1" class="table-bordered display">
                    <thead id="tblHead">
                        <tr>
                            <th id="status">Action</th>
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
                            <td id="status">
                                <i style="float: left;cursor: pointer;" class="fa fa-close ml-3 remove_kpi" data-id="<?=(!empty($row->label_id) ? $row->label_id : '');?>" data-rel="checkboxOptionTable"></i>
                            </td>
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
                                <select class="form-control m-input DynamicSelect2" style="width:100% !important;" onchange="functionChangeTag(this,'<?=$e_counter;?>')" name="tag_id[<?=$key;?>]">
                                    <option value="">Select Tag</option>
                                    <?php if(!empty($ankTagsAll)) : ?>
                                        <?php foreach ($ankTagsAll as $tkey => $trow) : ?>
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
                                            <option value="<?=$trow->tag_id;?>" <?=($row->tags == $trow->tag_id ? 'selected' : '');?> ><?=$trow->tag_id;?> - <?=$trow->tag_type;?> </option>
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
                            
                        </tr>
                        <?php } }else{ ?>
                        <tr>
                            <td id="status"></td>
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
                                <select class="form-control m-input DynamicSelect2" onchange="functionChangeTag(this)" style="width:100% !important;" name="tag_id[]">
                                    <option value="">Select Tag</option>
                                    <?php if(!empty($ankTagsAll)) : ?>
                                        <?php foreach ($ankTagsAll as $tkey => $trow) : ?>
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
                                            <option value="<?=$trow->tag_id;?>" ><?=$trow->tag_id;?> - <?=$trow->tag_type;?> </option>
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
                        <?=(!empty($moduleData) ? $moduleData->module_name : '');?> / <?=(!empty($resource_list) ? $resource_list->location_name : '');?> / Graph Label
                    </h3>
                </div>
            </div>
          
        </div>
        <div class="m-portlet__body">
            <div id="questionListFilter">
                <form method="post" action="<?=site_url('admin/module/ModuleController/addGraphLabel');?>" >

                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                <input type="hidden" name="module_id" value="<?=$module_id;?>">
                <input type="hidden" name="resource_id" value="<?=$resource_id;?>">
                <div class="table-responsive" id="divFilterGraph" style="overflow-x: auto;max-height:550px;">
                <table id="sampleone_2" class="table-bordered display">
                    <thead id="graphHead">
                        <tr>
                            <th id="status">Action</th>
                            <th id="status">Status</th>
                            <th id="status">Mobile View</th>
                            <th id="status">Live</th>
                            <th id="group">Group</th>
                            <th >Tag</th>
                            <th >Graph1 Trend 1 Hour</th>
                            <th >Graph2 Trend 8 Hours</th>
                            <th id="group">Order</th>
                            <th id="group">Hyperlinked Report</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if(!empty($graphLabel)){
                            $g_counter = 0;
                            foreach ($graphLabel as $key => $row) {
                                $g_counter++;
                        ?>
                        <tr>
                            <td id="status">
                                <i style="float: left;cursor: pointer;" class="fa fa-close ml-3 remove_graph" data-id="<?=(!empty($row->label_id) ? $row->label_id : '');?>" data-rel="checkboxOptionTable"></i>
                            </td>
                            <td id="status" style="text-align: center;">
                                <input type="hidden" name="label_id[<?=$key;?>]" value="<?=(!empty($row->label_id) ? $row->label_id : '');?>" >
                                <input type="hidden" name="tag_id[<?=$key;?>]" value="<?=($row->tag_id);?>" >
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="label_status[<?=$key;?>]" <?=(!empty($row->status) && $row->status == 1 ? 'checked' : '');?> >
                                </div>
                            </td>
                            <td id="status" style="text-align: center;">
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="mobile_view[<?=$key;?>]" <?=(!empty($row->mobile_view) && $row->mobile_view == 1 ? 'checked' : '');?> >
                                </div>
                            </td>
                            <td id="status">
                                <div class="form-group">
                                    <label>
                                    <input type="checkbox" name="is_live[<?=$key;?>]" <?=(!empty($row->is_live) && $row->is_live == 1 ? 'checked' : '');?> style="margin-top: 12px;" > is Live
                                    </label>
                                </div>
                            </td>
                            <td id="group">
                                <div class="form-group">
                                <select class="form-control m-input" name="group_id[<?=$key;?>]" >
                                    <option value="">Select Group</option>
                                    <?php if(!empty($group_list)) {
                                        foreach ($group_list as $gkey => $grow) { ?>
                                            <option value="<?=$grow->group_id;?>" <?=(!empty($row->group_id) && $row->group_id ==  $grow->group_id ? 'selected' : '');?> ><?=$grow->group_name;?></option>
                                        <?php }
                                    } ?>
                                </select>
                                </div>
                            </td>
                            <td>
                                <div class="form-group">
                                <select class="form-control m-input DynamicSelect2" onchange="functionUpdateTag(this,'<?=$g_counter;?>')" name="tag_id[<?=$key;?>]">
                                    <option value="">Select Tag</option>
                                    <?php if(!empty($ankTags)) : ?>
                                        <?php foreach ($ankTags as $tkey => $trow) : ?>
                                            <option value="<?=$trow->tag_id;?>" data-parameter_name = "<?=$trow->parameter_name;?>" data-tag_classification = "<?=$trow->tag_classification;?>"  <?=($row->tag_id == $trow->tag_id ? 'selected' : '');?> ><?=$trow->tag_id;?> - <?=$trow->tag_type;?> </option>
                                        <?php endforeach; ?>
                                    <?php endif;?>
                                </select>
                                </div>
                            </td>
                            <td>
                                <?php if($row->parameter_name == 'analog' && $row->tag_classification == 'Sensor' || $row->parameter_name == 'counter' && $row->tag_classification == 'Sensor') {
                                    $is_disp = "display:inline-flex;";
                                }else{
                                    $is_disp = "display:none";
                                } ?>
                                <div class="form-group" style="<?=$is_disp;?> width: 100%;" id="graph_trend_<?=$g_counter;?>" >
                                <input type="text" class="form-control m-input" value="<?=(!empty($row->graph_trend_label) ? $row->graph_trend_label : '');?>" name="graph_trend_label[<?=$key;?>]" style="width: 88%;" >  
                                &nbsp;
                                <input type="checkbox" name="graph_trend_label_status[<?=$key;?>]" <?=(!empty($row->graph_trend_label_status) && $row->graph_trend_label_status == 1 ? 'checked' : '');?> style="margin-top: 12px;" >
                                </div>
                            </td>
                            <td>
                                <div class="form-group" style="display:inline-flex;width: 100%;">
                                <input type="text" class="form-control m-input" value="<?=(!empty($row->graph_trend_label_second) ? $row->graph_trend_label_second : '');?>" name="graph_trend_label_second[<?=$key;?>]" style="width: 88%;" >&nbsp;  
                                <input type="checkbox" name="graph_trend_label_second_status[<?=$key;?>]" <?=(!empty($row->graph_trend_label_second_status) && $row->graph_trend_label_second_status == 1 ? 'checked' : '');?> style="margin-top: 12px;" >
                                </div>
                            </td>
                            <td id="group">
                                <input type="number" class="form-control m-input" value="<?=(!empty($row->graph_order) && $row->graph_order > 0 ? $row->graph_order : $key+1);?>" name="graph_order[<?=$key;?>]" >
                            </td>
                            <td id="group">
                                <input type="url" class="form-control m-input" value="<?=(!empty($row->tag_link) ? $row->tag_link : '');?>" pattern="https?://.+" name="tag_link[<?=$key;?>]">        
                            </td>
                            
                        </tr>
                        <?php } }else{ ?>
                        <tr>
                            <td id="status"></td>
                            <td id="status" style="text-align: center;">
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="label_status[]" >
                                </div>
                            </td>
                            <td id="status" style="text-align: center;">
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="mobile_view[]" >
                                </div>
                            </td>
                            <td id="status">
                                <div class="form-group">
                                    <label>
                                    <input type="checkbox" name="is_live[]" style="margin-top: 12px;" > is Live
                                    </label>
                                </div>
                            </td>
                            <td id="group">
                                <div class="form-group">
                                <select class="form-control m-input" name="group_id[]" >
                                    <option value="">Select Group</option>
                                    <?php if(!empty($group_list)) {
                                        foreach ($group_list as $gkey => $grow) { ?>
                                            <option value="<?=$grow->group_id;?>" ><?=$grow->group_name;?></option>
                                        <?php }
                                    } ?>
                                </select>
                                </div>
                            </td>
                            <td>
                                <div class="form-group">
                                <select class="form-control m-input DynamicSelect2" onchange="functionUpdateTag(this,'0')" name="tag_id[]">
                                    <option value="">Select Tag</option>
                                    <?php if(!empty($ankTags)) : ?>
                                        <?php foreach ($ankTags as $tkey => $trow) : ?>
                                            <option value="<?=$trow->tag_id;?>" data-parameter_name = "<?=$trow->parameter_name;?>" data-tag_classification = "<?=$trow->tag_classification;?>" ><?=$trow->tag_id;?> - <?=$trow->tag_type;?> </option>
                                        <?php endforeach; ?>
                                    <?php endif;?>
                                </select>
                                </div>
                            </td>
                            <td>
                                <div class="form-group" style="display:inline-flex; width: 100%;" id="graph_trend_0" >
                                <input type="text" class="form-control m-input" value="" name="graph_trend_label[]" style="width: 88%;" >  
                                &nbsp;
                                <input type="checkbox" name="graph_trend_label_status[]" style="margin-top: 12px;" >
                                </div>
                            </td>
                            <td>
                                <div class="form-group" style="display:inline-flex;width: 100%;">
                                <input type="text" class="form-control m-input" value="" name="graph_trend_label_second[]" style="width: 88%;" >&nbsp;  
                                <input type="checkbox" name="graph_trend_label_second_status[]" style="margin-top: 12px;" >
                                </div>
                            </td>
                            <td id="group">
                                <input type="number" class="form-control m-input" value="" name="graph_order[]" >
                            </td>
                            <td id="group">
                                <input type="url" class="form-control m-input" value="" pattern="https?://.+" name="tag_link[]">        
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
                </div>
                <div class="group-btn" style="text-align: right;margin-top: 15px;">
                    <strong style="text-decoration: underline;cursor: pointer;" class="addNewGraphRow" data-rel="checkboxOptionTable" >Add New Value</strong>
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

                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                <input type="hidden" name="module_id" value="<?=$module_id;?>">
                <input type="hidden" name="resource_id" value="<?=$resource_id;?>">
                <div class="table-responsive">
                <table id="sample_3" class="table-bordered display nowrap" style="width:100%;"><!-- table-layout: fixed; -->
                    <thead>
                        <tr>
                            <th id="boxStatus">Status</th>
                            <th id="boxStatus">Mobile View</th>
                            <th id="boxStatus">2nd Scale</th>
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
                           <td id="boxStatus" style="text-align: center;">
                                <input type="hidden" name="id[]" value="<?=$row->chart_id;?>" >
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="label_status[]" <?=(!empty($row->chart_status) && $row->chart_status == 1 ? 'checked' : '');?>  style="margin-top: 12px;" >
                                </div>
                           </td>
                           <td id="boxStatus" style="text-align: center;">
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="mobile_view[]" <?=(!empty($row->mobile_view) && $row->mobile_view == 1 ? 'checked' : '');?>  style="margin-top: 12px;" >
                                </div>
                           </td>
                           <td id="boxStatus" style="text-align: center;">
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="second_scale[]" <?=(!empty($row->second_scale) && $row->second_scale == "1" ? 'checked' : '');?>  style="margin-top: 12px;" >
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
                                            <option value="<?=$arow->tag_id;?>" <?=(in_array($arow->tag_id,$selectedIds) ? 'selected' : '');?> ><?=$arow->tag_id;?> - <?=$arow->tag_type;?></option>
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
                            <td id="boxStatus" style="text-align: center;">
                                <input type="hidden" name="id" value="" >
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="label_status[]" style="margin-top: 12px;" >
                                </div>
                            </td>
                            <td id="boxStatus" style="text-align: center;">
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="mobile_view[]" style="margin-top: 12px;" >
                                </div>
                            </td>
                            <td id="boxStatus" style="text-align: center;">
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="second_scale[]"  style="margin-top: 12px;" >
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
                                            <option value="<?=$arow->tag_id;?>" ><?=$arow->tag_id;?> - <?=$arow->tag_type;?></option>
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

                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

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
                                            <option value="<?=$arow->tag_id;?>" <?=(!empty($lrow->tag_id) && $lrow->tag_id == $arow->tag_id ? 'selected' : '' );?> ><?=$arow->tag_id;?> - <?=$arow->tag_type;?></option>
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
                                            <option value="<?=$arow->tag_id;?>" ><?=$arow->tag_id;?> - <?=$arow->tag_type;?></option>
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
                    <div class="col-md-3">
                        <label>Display Value on Condition True</label>
                        <input type="text" class="form-control m-input" name="display_val" value="<?=(!empty($labelList) && $labelList[0]->tag_disp_val != '' ? $labelList[0]->tag_disp_val : '');?>" placeholder="Display value">
                    </div>
                    <div class="col-md-3">
                        <label>Display Value on Condition False</label>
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
                    <div class="col-md-12 text-right">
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
    <div class="m-portlet m-portlet--mobile" style="display:none;" >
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

                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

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
                        <?=(!empty($moduleData) ? $moduleData->module_name : '');?> / <?=(!empty($resource_list) ? $resource_list->location_name : '');?> / SPC KPIs
                    </h3>
                </div>
            </div>
          
        </div>
        <div class="m-portlet__body">
            <div id="questionListFilter">
                <form method="post" action="<?=site_url('admin/module/ModuleController/addSPC');?>" >

                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                <input type="hidden" name="module_id" value="<?=$module_id;?>">
                <input type="hidden" name="resource_id" value="<?=$resource_id;?>">
                <input type="hidden" name="report_type" value="kpi">
                <div class="table-responsive">
                <table id="sampleone_4" class="table-bordered display nowrap" style="width:100%;">
                    <thead>
                        <tr>
                            <th>Action</th>
                            <th>Status</th>
                            <th>Mobile View</th>
                            <th>Report Type</th>
                            <th>Group</th>
                            <th>Tag</th>
                            <th>KPI label</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($spcList) && $spcList != false) { ?>
                        <?php foreach ($spcList as $key => $row) : ?>
                        <tr>
                            <td>
                                <i style="float: left;cursor: pointer;" class="fa fa-close ml-3 remove_boolean_kpi" data-id="<?=(!empty($row->id) ? $row->id : '');?>" data-rel="checkboxOptionTable"></i>
                            </td>
                            <td style="text-align: center;">
                                <input type="hidden" name="id[<?=$key;?>]" value="<?=(!empty($row->id) && $row->id != '' ? $row->id : '' );?>" >
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="tag_status[<?=$key;?>]" <?=(!empty($row->spc_status) && $row->spc_status == '1' ? 'checked' : '' );?> style="margin-top: 12px;" >
                                </div>
                            </td>
                            <td style="text-align: center;">
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="mobile_view[<?=$key;?>]" <?=(!empty($row->mobile_view) && $row->mobile_view == '1' ? 'checked' : '' );?> style="margin-top: 12px;" >
                                </div>
                            </td>
                            <td>
                                <select class="form-control m-input m-select2 DynamicSelect2 " name="report_form_type[<?=$key;?>]" >
                                    <option value="">Report type</option>
                                    <option value="cp" <?=(!empty($row->report_form_type) && $row->report_form_type == 'cp' ? 'selected' : '');?> >Cp</option>
                                    <option value="cpk_u" <?=(!empty($row->report_form_type) && $row->report_form_type == 'cpk_u' ? 'selected' : '');?> >CpK-U</option>
                                    <option value="cpk_l" <?=(!empty($row->report_form_type) && $row->report_form_type == 'cpk_l' ? 'selected' : '');?> >CpK-L</option>
                                    <option value="cpk_a" <?=(!empty($row->report_form_type) && $row->report_form_type == 'cpk_a' ? 'selected' : '');?> >CpK-A</option>
                                    <option value="sd" <?=(!empty($row->report_form_type) && $row->report_form_type == 'sd' ? 'selected' : '');?> >SD</option>
                                </select>
                            </td>
                            <td>
                                <select class="form-control m-input m-select2 DynamicSelect2" name="group_id[<?=$key;?>]" >
                                    <option value="">Select Group</option>
                                    <?php if(!empty($group_list)) {
                                        foreach ($group_list as $gkey => $grow) { ?>
                                            <option value="<?=$grow->group_id;?>" <?=(!empty($row->group_id) && $row->group_id ==  $grow->group_id ? 'selected' : '');?> ><?=$grow->group_name;?></option>
                                        <?php }
                                    } ?>
                                </select>
                            </td>
                            <td>
                               
                                <select class="form-control m-input m-select2 DynamicSelect2 " name="ank_tags[<?=$key;?>]" >
                                    <option value="">Select tags</option>
                                    <?php if(!empty($analogtagList)) {
                                        foreach ($analogtagList as $bkey => $brow) { ?>
                                            <option value="<?=$brow->tag_id;?>" <?=(!empty($row->tag_id) && $row->tag_id == $brow->tag_id ? 'selected' : '' );?> ><?=$brow->tag_id?> - <?=$brow->tag_type;?></option>
                                        <?php }
                                    } ?>
                                </select>
                            </td>
                            <td>
                                <input type="text" name="kpi_label[<?=$key;?>]" class="form-control m-input" value="<?=(!empty($row->spc_label) ? $row->spc_label : '' );?>">
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php }else{ ?>
                        <tr>
                            <td></td>
                            <td style="text-align: center;">
                                <input type="hidden" name="id" value="" >
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="tag_status[]" style="margin-top: 12px;" >
                                </div>
                            </td>
                            <td style="text-align: center;">
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="mobile_view[]" style="margin-top: 12px;" >
                                </div>
                            </td>
                            <td>
                                <select class="form-control m-input m-select2 DynamicSelect2 " name="report_form_type[<?=$key;?>]" >
                                    <option value="">Report type</option>
                                    <option value="cp">Cp</option>
                                    <option value="cpk_u">CpK-U</option>
                                    <option value="cpk_l">CpK-L</option>
                                    <option value="cpk_a">CpK-A</option>
                                    <option value="sd">SD</option>
                                </select>
                            </td>
                            <td>
                                <select class="form-control m-input m-select2 DynamicSelect2" name="group_id[]" >
                                    <option value="">Select Group</option>
                                    <?php if(!empty($group_list)) {
                                        foreach ($group_list as $gkey => $grow) { ?>
                                            <option value="<?=$grow->group_id;?>" ><?=$grow->group_name;?></option>
                                        <?php }
                                    } ?>
                                </select>
                            </td>
                            <td>
                                <select class="form-control m-input m-select2 DynamicSelect2" name="ank_tags[]" >
                                    <option value="">Select tags</option>
                                    <?php if(!empty($analogtagList)) {
                                        foreach ($analogtagList as $bkey => $brow) { ?>
                                            <option value="<?=$brow->tag_id;?>" ><?=$brow->tag_id?> - <?=$brow->tag_type;?></option>
                                        <?php }
                                    } ?>
                                </select>
                            </td>
                            <td>
                                <input type="text" name="kpi_label[]" class="form-control m-input" value="">
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
                </div>
                <div class="group-btn" style="text-align: right;margin-top: 15px;">
                    <strong style="text-decoration: underline;cursor: pointer;" class="addspcKpi" data-rel="checkboxOptionTable" >Add New Value</strong>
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
                        <?=(!empty($moduleData) ? $moduleData->module_name : '');?> / <?=(!empty($resource_list) ? $resource_list->location_name : '');?> / SPC Graph
                    </h3>
                </div>
            </div>
          
        </div>
        <div class="m-portlet__body">
            <div id="questionListFilter">
                <form method="post" action="<?=site_url('admin/module/ModuleController/addSPC');?>" >

                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                <input type="hidden" name="module_id" value="<?=$module_id;?>">
                <input type="hidden" name="resource_id" value="<?=$resource_id;?>">
                <input type="hidden" name="report_type" value="graph">
                <div class="table-responsive">
                <table id="sampleone_5" class="table-bordered display nowrap" style="width:100%;">
                    <thead>
                        <tr>
                            <th>Action</th>
                            <th>Status</th>
                            <th>Mobile View</th>
                            <th>Report Type</th>
                            <th>Group</th>
                            <th>Tag</th>
                            <th>Graph Label</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($spcListGraph) && $spcListGraph != false) { ?>
                        <?php foreach ($spcListGraph as $key => $row) : ?>
                        <tr>
                            <td>
                                <i style="float: left;cursor: pointer;" class="fa fa-close ml-3 remove_spc_graph" data-id="<?=(!empty($row->id) ? $row->id : '');?>" data-rel="checkboxOptionTable"></i>
                            </td>
                            <td style="text-align: center;">
                                <input type="hidden" name="id[<?=$key;?>]" value="<?=(!empty($row->id) && $row->id != '' ? $row->id : '' );?>" >
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="tag_status[<?=$key;?>]" <?=(!empty($row->spc_status) && $row->spc_status == '1' ? 'checked' : '' );?> style="margin-top: 12px;" >
                                </div>
                            </td>
                            <td style="text-align: center;">
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="mobile_view[<?=$key;?>]" <?=(!empty($row->mobile_view) && $row->mobile_view == '1' ? 'checked' : '' );?> style="margin-top: 12px;" >
                                </div>
                            </td>
                            <td>
                                <select class="form-control m-input m-select2 DynamicSelect2 " name="report_form_type[<?=$key;?>]" >
                                    <option value="">Report type</option>
                                    <option value="cp" <?=(!empty($row->report_form_type) && $row->report_form_type == 'cp' ? 'selected' : '');?> >Cp</option>
                                    <option value="cpk_u" <?=(!empty($row->report_form_type) && $row->report_form_type == 'cpk_u' ? 'selected' : '');?> >CpK-U</option>
                                    <option value="cpk_l" <?=(!empty($row->report_form_type) && $row->report_form_type == 'cpk_l' ? 'selected' : '');?> >CpK-L</option>
                                    <option value="cpk_a" <?=(!empty($row->report_form_type) && $row->report_form_type == 'cpk_a' ? 'selected' : '');?> >CpK-A</option>
                                    <option value="sd" <?=(!empty($row->report_form_type) && $row->report_form_type == 'sd' ? 'selected' : '');?>>SD</option>
                                </select>
                            </td>
                            <td>
                                <select class="form-control m-input m-select2 DynamicSelect2" name="group_id[<?=$key;?>]" >
                                    <option value="">Select Group</option>
                                    <?php if(!empty($group_list)) {
                                        foreach ($group_list as $gkey => $grow) { ?>
                                            <option value="<?=$grow->group_id;?>" <?=(!empty($row->group_id) && $row->group_id ==  $grow->group_id ? 'selected' : '');?> ><?=$grow->group_name;?></option>
                                        <?php }
                                    } ?>
                                </select>
                            </td>
                            <td>
                               
                                <select class="form-control m-input m-select2 DynamicSelect2 " name="ank_tags[<?=$key;?>]" >
                                    <option value="">Select tags</option>
                                    <?php if(!empty($analogtagList)) {
                                        foreach ($analogtagList as $bkey => $brow) { ?>
                                            <option value="<?=$brow->tag_id;?>" <?=(!empty($row->tag_id) && $row->tag_id == $brow->tag_id ? 'selected' : '' );?> ><?=$brow->tag_id?> - <?=$brow->tag_type;?></option>
                                        <?php }
                                    } ?>
                                </select>
                            </td>
                            <td>
                                <input type="text" name="kpi_label[<?=$key;?>]" class="form-control m-input" value="<?=(!empty($row->spc_label) ? $row->spc_label : '' );?>">
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php }else{ ?>
                        <tr>
                            <td></td>
                            <td style="text-align: center;">
                                <input type="hidden" name="id" value="" >
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="tag_status[]" style="margin-top: 12px;" >
                                </div>
                            </td>
                            <td style="text-align: center;">
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="mobile_view[]" style="margin-top: 12px;" >
                                </div>
                            </td>
                            <td>
                                <select class="form-control m-input m-select2 DynamicSelect2 " name="report_form_type[<?=$key;?>]" >
                                    <option value="">Report type</option>
                                    <option value="cp">Cp</option>
                                    <option value="cpk_u">CpK-U</option>
                                    <option value="cpk_l">CpK-L</option>
                                    <option value="cpk_a">CpK-A</option>
                                    <option value="sd">SD</option>
                                </select>
                            </td>
                            <td>
                                <select class="form-control m-input m-select2 DynamicSelect2" name="group_id[]" >
                                    <option value="">Select Group</option>
                                    <?php if(!empty($group_list)) {
                                        foreach ($group_list as $gkey => $grow) { ?>
                                            <option value="<?=$grow->group_id;?>" ><?=$grow->group_name;?></option>
                                        <?php }
                                    } ?>
                                </select>
                            </td>
                            <td>
                                <select class="form-control m-input m-select2 DynamicSelect2" name="ank_tags[]" >
                                    <option value="">Select tags</option>
                                    <?php if(!empty($analogtagList)) {
                                        foreach ($analogtagList as $bkey => $brow) { ?>
                                            <option value="<?=$brow->tag_id;?>" ><?=$brow->tag_id?> - <?=$brow->tag_type;?></option>
                                        <?php }
                                    } ?>
                                </select>
                            </td>
                            <td>
                                <input type="text" name="kpi_label[]" class="form-control m-input" value="">
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
                </div>
                <div class="group-btn" style="text-align: right;margin-top: 15px;">
                    <strong style="text-decoration: underline;cursor: pointer;" class="addspcGraph" data-rel="checkboxOptionTable" >Add New Value</strong>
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
                        <?=(!empty($moduleData) ? $moduleData->module_name : '');?> / <?=(!empty($resource_list) ? $resource_list->location_name : '');?> / Top Fill
                    </h3>
                </div>
            </div>
          
        </div>
        <div class="m-portlet__body">
            <?php //$this->load->view("layout/flash_messages"); ?>
            <div id="questionListFilter">
                <form method="post" action="<?=site_url('admin/module/ModuleController/addTopFill');?>" >

                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                <input type="hidden" name="module_id" value="<?=$module_id;?>">
                <input type="hidden" name="resource_id" value="<?=$resource_id;?>">
                <!-- <div class="table-responsive"> -->
                <table id="sample_11" class="table-bordered display nowrap" style="width:100%;table-layout: fixed;">
                    <thead>
                        <tr>
                            <th>Status</th>
                            <th>Mobile View</th>
                            <th>Tag</th>
                            <th>Divided By</th>
                            <th>Label</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="hidden" name="id" value="<?=(!empty($topfill) ? $topfill->id : '' );?>">
                                    <input type="checkbox" name="top_status" <?=(!empty($topfill) && $topfill->disp_status == '1' ? 'checked' : '' );?> style="margin-top: 12px; margin-left: 20px;" >
                                </div>
                            </td>
                            <td>
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="mobile_view" <?=(!empty($topfill) && $topfill->disp_status == '1' ? 'checked' : '' );?> style="margin-top: 12px; margin-left: 20px;" >
                                </div>
                            </td>
                            <td>
                               <select class="form-control m-input" name="top_tag_id" >
                                    <option value="">Select Tag</option>
                                    <?php if(!empty($group_list)) {
                                        foreach ($counter_tag as $ckey => $crow) { ?>
                                            <option value="<?=$crow->tag_id;?>" <?=(!empty($topfill) && $topfill->tag_id == $crow->tag_id ? 'selected' : '' );?> ><?=$crow->tag_id;?> - <?=$crow->tag_type;?></option>
                                        <?php }
                                    } ?>
                                </select>
                            </td>
                            <td>
                                <input type="number" class="form-control m-input"  min="0" value="<?=(!empty($topfill) && $topfill->divided_by != '' ? $topfill->divided_by : 0 );?>" name="divided_by" >
                            </td>
                            <td>
                                <input type="text" class="form-control m-input" value="<?=(!empty($topfill) && $topfill->disp_label != '' ? $topfill->disp_label : '' );?>" name="top_label"  > 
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
                        <?=(!empty($moduleData) ? $moduleData->module_name : '');?> / <?=(!empty($resource_list) ? $resource_list->location_name : '');?> / Unit Economics Graph
                    </h3>
                </div>
            </div>
          
        </div>
        <div class="m-portlet__body">
            <div id="questionListFilter">
                <form method="post" action="<?=site_url('admin/module/ModuleController/addUnitGraph');?>" >

                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                <input type="hidden" name="module_id" value="<?=$module_id;?>">
                <input type="hidden" name="resource_id" value="<?=$resource_id;?>">
                <input type="hidden" name="label_type" value="graph">
                <div class="table-responsive">
                <table id="economics_table" class="table-bordered display nowrap" style="width:100%;">
                    <thead>
                        <tr>
                            <th>Status</th>
                            <th>Mobile View</th>
                            <th>Group</th>
                            <th>Tag1</th>
                            <th>Operator</th>
                            <th>Tag2</th>
                            <th>Graph Label</th>
                            <th>Legend's Label</th>
                            <th>Order</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($unit_graph)) { ?>
                            <?php foreach ($unit_graph as $ukey => $urow) { ?>
                        <tr>
                            <td style="text-align:center;">
                                <input type="hidden" name="id[<?=$ukey;?>]" value="<?=$urow->id;?>" >
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="graph_status[<?=$ukey;?>]" <?=(!empty($urow->graph_status) && $urow->graph_status == '1' ? 'checked' : '');?> style="margin-top: 12px;" >
                                </div>
                            </td>
                            <td style="text-align: center;">
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="mobile_view[<?=$ukey;?>]" <?=(!empty($urow->mobile_view) && $urow->mobile_view == '1' ? 'checked' : '');?>  style="margin-top: 12px;" >
                                </div>
                            </td>
                            <td>
                                <select class="form-control m-input m-select2 DynamicSelect2" name="group_id[<?=$ukey;?>]" >
                                    <option value="">Select Group</option>
                                    <?php if(!empty($group_list)) {
                                        foreach ($group_list as $gkey => $grow) { ?>
                                            <option value="<?=$grow->group_id;?>" <?=(!empty($urow->group_id) && $urow->group_id == $grow->group_id ? 'selected' : '');?>  ><?=$grow->group_name;?></option>
                                        <?php }
                                    } ?>
                                </select>
                            </td>
                            <td>
                                <select class="form-control m-input m-select2 DynamicSelect2" name="tag1[<?=$ukey;?>]" >
                                    <option value="">Select tags</option>
                                    <?php if(!empty($counter_tag)) {
                                        foreach ($counter_tag as $bkey => $brow) { ?>
                                            <option value="<?=$brow->tag_id;?>" <?=(!empty($urow->tag1) && $urow->tag1 == $brow->tag_id ? 'selected' : '');?> ><?=$brow->tag_id?> - <?=$brow->tag_type;?></option>
                                        <?php }
                                    } ?>
                                </select>
                            </td>
                            <td>
                                <select class="form-control m-input " name="operator_type[<?=$ukey;?>]" >
                                    <option value="">Select Operator</option>
                                    <option value="addition" <?=(!empty($urow->operator_type) && $urow->operator_type == 'addition' ? 'selected' : '');?> >+</option>
                                    <option value="subtraction" <?=(!empty($urow->operator_type) && $urow->operator_type == 'subtraction' ? 'selected' : '');?> >-</option>
                                    <option value="multiplication" <?=(!empty($urow->operator_type) && $urow->operator_type == 'multiplication' ? 'selected' : '');?> >*</option>
                                    <option value="division" <?=(!empty($urow->operator_type) && $urow->operator_type == 'division' ? 'selected' : '');?> >/</option>
                                </select>
                            </td>

                            <td>
                                <!-- <strong style="font-size: 26px;">/</strong> -->
                                <select class="form-control m-input m-select2 DynamicSelect2" name="tag2[<?=$ukey;?>]" >
                                    <option value="">Select tags</option>
                                    <?php if(!empty($counter_tag)) {
                                        foreach ($counter_tag as $bkey => $brow) { ?>
                                            <option value="<?=$brow->tag_id;?>" <?=(!empty($urow->tag2) && $urow->tag2 == $brow->tag_id ? 'selected' : '');?> ><?=$brow->tag_id?> - <?=$brow->tag_type;?></option>
                                        <?php }
                                    } ?>
                                </select>
                            </td>
                            <td>
                                <input type="text" name="graph_label[<?=$ukey;?>]" class="form-control m-input" value="<?=(!empty($urow->graph_label) ? $urow->graph_label : '');?>" >
                            </td>
                            <td>
                                <input type="text" name="legend_label[<?=$ukey;?>]" class="form-control m-input" value="<?=(!empty($urow->legend_label) ? $urow->legend_label : '');?>" >
                            </td>
                            <td>
                                <input  type="number" class="form-control m-input" value="<?=(!empty($urow->graph_order) ? $urow->graph_order : '');?>" name="graph_order[<?=$ukey;?>]">
                            </td>
                            <td>
                                <i style="float: left;cursor: pointer;" class="fa fa-close ml-3 unitdeleterow" data-id="<?=(!empty($urow->id) ? $urow->id : '');?>" data-rel="checkboxOptionTable"></i>
                            </td>
                        </tr>
                        <?php }}else{ ?>
                        <tr>
                            <td style="text-align:center;">
                                <input type="hidden" name="id[]" value="" >
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="graph_status[]" style="margin-top: 12px;" >
                                </div>
                            </td>
                            <td style="text-align: center;">
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="mobile_view[]" style="margin-top: 12px;" >
                                </div>
                            </td>
                            <td>
                                <select class="form-control m-input m-select2 DynamicSelect2" name="group_id[]" >
                                    <option value="">Select Group</option>
                                    <?php if(!empty($group_list)) {
                                        foreach ($group_list as $gkey => $grow) { ?>
                                            <option value="<?=$grow->group_id;?>" ><?=$grow->group_name;?></option>
                                        <?php }
                                    } ?>
                                </select>
                            </td>
                            <td>
                                <select class="form-control m-input m-select2 DynamicSelect2" name="tag1[]" >
                                    <option value="">Select tags</option>
                                    <?php if(!empty($counter_tag)) {
                                        foreach ($counter_tag as $bkey => $brow) { ?>
                                            <option value="<?=$brow->tag_id;?>" ><?=$brow->tag_id?> - <?=$brow->tag_type;?></option>
                                        <?php }
                                    } ?>
                                </select>
                            </td>
                            <td>
                                <select class="form-control m-input" name="operator_type[]" >
                                    <option value="">Select Operator</option>
                                    <option value="addition">+</option>
                                    <option value="subtraction">-</option>
                                    <option value="multiplication">*</option>
                                    <option value="division">/</option>
                                </select>
                            </td>
                            <td>
                                <!-- <strong style="font-size: 26px;">/</strong> -->
                                <select class="form-control m-input m-select2 DynamicSelect2" name="tag2[]" >
                                    <option value="">Select tags</option>
                                    <?php if(!empty($counter_tag)) {
                                        foreach ($counter_tag as $bkey => $brow) { ?>
                                            <option value="<?=$brow->tag_id;?>" ><?=$brow->tag_id?> - <?=$brow->tag_type;?></option>
                                        <?php }
                                    } ?>
                                </select>
                            </td>
                            <td>
                                <input type="text" name="graph_label[]" class="form-control m-input" value="">
                            </td>
                            <td>
                                <input type="text" name="legend_label[]" class="form-control m-input" value="">
                            </td>
                            <td>
                                <input  type="number" class="form-control m-input" value="" name="graph_order[]">
                            </td>
                            <td></td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
                </div>
                <div class="group-btn" style="text-align: right;margin-top: 15px;">
                    <strong style="text-decoration: underline;cursor: pointer;" class="add_unit_ecorow" data-rel="checkboxOptionTable" >Add New Value</strong>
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
                        <?=(!empty($moduleData) ? $moduleData->module_name : '');?> / <?=(!empty($resource_list) ? $resource_list->location_name : '');?> / Unit Economics KPI
                    </h3>
                </div>
            </div>
          
        </div>
        <div class="m-portlet__body">
            <div id="questionListFilter">
                <form method="post" action="<?=site_url('admin/module/ModuleController/addUnitGraph');?>" >

                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                <input type="hidden" name="module_id" value="<?=$module_id;?>">
                <input type="hidden" name="resource_id" value="<?=$resource_id;?>">
                <input type="hidden" name="label_type" value="kpi">
                <div class="table-responsive">
                <table id="economics_table_kpi" class="table-bordered display nowrap" style="width:100%;">
                    <thead>
                        <tr>
                            <th>Status</th>
                            <th>Mobile View</th>
                            <th>Group</th>
                            <th>Tag1</th>
                            <th>Operator</th>
                            <th>Tag2</th>
                            <th>Graph Label</th>
                            <th>Order</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($unit_kpi)) { ?>
                            <?php foreach ($unit_kpi as $ukey => $urow) { ?>
                        <tr>
                            <td style="text-align:center;">
                                <input type="hidden" name="id[<?=$ukey;?>]" value="<?=$urow->id;?>" >
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="graph_status[<?=$ukey;?>]" <?=(!empty($urow->graph_status) && $urow->graph_status == '1' ? 'checked' : '');?> style="margin-top: 12px;" >
                                </div>
                            </td>
                            <td style="text-align: center;">
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="mobile_view[<?=$ukey;?>]" <?=(!empty($urow->mobile_view) && $urow->mobile_view == '1' ? 'checked' : '');?>  style="margin-top: 12px;" >
                                </div>
                            </td>
                            <td>
                                <select class="form-control m-input m-select2 DynamicSelect2" name="group_id[<?=$ukey;?>]" >
                                    <option value="">Select Group</option>
                                    <?php if(!empty($group_list)) {
                                        foreach ($group_list as $gkey => $grow) { ?>
                                            <option value="<?=$grow->group_id;?>" <?=(!empty($urow->group_id) && $urow->group_id == $grow->group_id ? 'selected' : '');?>  ><?=$grow->group_name;?></option>
                                        <?php }
                                    } ?>
                                </select>
                            </td>
                            <td>
                                <select class="form-control m-input m-select2 DynamicSelect2" name="tag1[<?=$ukey;?>]" >
                                    <option value="">Select tags</option>
                                    <?php if(!empty($counter_tag)) {
                                        foreach ($counter_tag as $bkey => $brow) { ?>
                                            <option value="<?=$brow->tag_id;?>" <?=(!empty($urow->tag1) && $urow->tag1 == $brow->tag_id ? 'selected' : '');?> ><?=$brow->tag_id?> - <?=$brow->tag_type;?></option>
                                        <?php }
                                    } ?>
                                </select>
                            </td>
                            <td>
                                <select class="form-control m-input " name="operator_type[<?=$ukey;?>]" >
                                    <option value="">Select Operator</option>
                                    <option value="addition" <?=(!empty($urow->operator_type) && $urow->operator_type == 'addition' ? 'selected' : '');?> >+</option>
                                    <option value="subtraction" <?=(!empty($urow->operator_type) && $urow->operator_type == 'subtraction' ? 'selected' : '');?> >-</option>
                                    <option value="multiplication" <?=(!empty($urow->operator_type) && $urow->operator_type == 'multiplication' ? 'selected' : '');?> >*</option>
                                    <option value="division" <?=(!empty($urow->operator_type) && $urow->operator_type == 'division' ? 'selected' : '');?> >/</option>
                                </select>
                            </td>

                            <td>
                                <!-- <strong style="font-size: 26px;">/</strong> -->
                                <select class="form-control m-input m-select2 DynamicSelect2" name="tag2[<?=$ukey;?>]" >
                                    <option value="">Select tags</option>
                                    <?php if(!empty($counter_tag)) {
                                        foreach ($counter_tag as $bkey => $brow) { ?>
                                            <option value="<?=$brow->tag_id;?>" <?=(!empty($urow->tag2) && $urow->tag2 == $brow->tag_id ? 'selected' : '');?> ><?=$brow->tag_id?> - <?=$brow->tag_type;?></option>
                                        <?php }
                                    } ?>
                                </select>
                            </td>
                            <td>
                                <input type="text" name="graph_label[<?=$ukey;?>]" class="form-control m-input" value="<?=(!empty($urow->graph_label) ? $urow->graph_label : '');?>" >
                            </td>
                            <td>
                                <input  type="number" class="form-control m-input" value="<?=(!empty($urow->graph_order) ? $urow->graph_order : '');?>" name="graph_order[<?=$ukey;?>]">
                            </td>
                            <td>
                                <i style="float: left;cursor: pointer;" class="fa fa-close ml-3 unitdeleterowkpi" data-id="<?=(!empty($urow->id) ? $urow->id : '');?>" data-rel="checkboxOptionTable"></i>
                            </td>
                        </tr>
                        <?php }}else{ ?>
                        <tr>
                            <td style="text-align:center;">
                                <input type="hidden" name="id[]" value="" >
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="graph_status[]" style="margin-top: 12px;" >
                                </div>
                            </td>
                            <td style="text-align: center;">
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="mobile_view[]" style="margin-top: 12px;" >
                                </div>
                            </td>
                            <td>
                                <select class="form-control m-input m-select2 DynamicSelect2" name="group_id[]" >
                                    <option value="">Select Group</option>
                                    <?php if(!empty($group_list)) {
                                        foreach ($group_list as $gkey => $grow) { ?>
                                            <option value="<?=$grow->group_id;?>" ><?=$grow->group_name;?></option>
                                        <?php }
                                    } ?>
                                </select>
                            </td>
                            <td>
                                <select class="form-control m-input m-select2 DynamicSelect2" name="tag1[]" >
                                    <option value="">Select tags</option>
                                    <?php if(!empty($counter_tag)) {
                                        foreach ($counter_tag as $bkey => $brow) { ?>
                                            <option value="<?=$brow->tag_id;?>" ><?=$brow->tag_id?> - <?=$brow->tag_type;?></option>
                                        <?php }
                                    } ?>
                                </select>
                            </td>
                            <td>
                                <select class="form-control m-input" name="operator_type[]" >
                                    <option value="">Select Operator</option>
                                    <option value="addition">+</option>
                                    <option value="subtraction">-</option>
                                    <option value="multiplication">*</option>
                                    <option value="division">/</option>
                                </select>
                            </td>
                            <td>
                                <!-- <strong style="font-size: 26px;">/</strong> -->
                                <select class="form-control m-input m-select2 DynamicSelect2" name="tag2[]" >
                                    <option value="">Select tags</option>
                                    <?php if(!empty($counter_tag)) {
                                        foreach ($counter_tag as $bkey => $brow) { ?>
                                            <option value="<?=$brow->tag_id;?>" ><?=$brow->tag_id?> - <?=$brow->tag_type;?></option>
                                        <?php }
                                    } ?>
                                </select>
                            </td>
                            <td>
                                <input type="text" name="graph_label[]" class="form-control m-input" value="">
                            </td>
                            <td>
                                <input  type="number" class="form-control m-input" value="" name="graph_order[]">
                            </td>
                            <td></td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
                </div>
                <div class="group-btn" style="text-align: right;margin-top: 15px;">
                    <strong style="text-decoration: underline;cursor: pointer;" class="add_unit_ecorow_kpi" data-rel="checkboxOptionTable" >Add New Value</strong>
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
                        <?=(!empty($moduleData) ? $moduleData->module_name : '');?> / <?=(!empty($resource_list) ? $resource_list->location_name : '');?> / Calculation KPI
                    </h3>
                </div>
            </div>
        </div>
        <div class="m-portlet__body">
            <div id="questionListFilter">
                <form method="post" action="<?=site_url('admin/module/ModuleController/addNewBooleanKPIReport');?>" >

                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                <input type="hidden" name="module_id" value="<?=$module_id;?>">
                <input type="hidden" name="resource_id" value="<?=$resource_id;?>">
                <div class="table-responsive">
                <table id="economics_kpi_table" class="table-bordered display nowrap" style="width:100%;">
                    <thead>
                        <tr>
                            <th>Status</th>
                            <th>Mobile View</th>
                            <th>Top Fill</th>
                            <th>Group</th>
                            <th>Tag</th>
                            <th>Formula</th>
                            <th>Display Label</th>
                            <th>Type</th>
                            <th>Order</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($boolean_kpi)) { ?>
                            <?php foreach ($boolean_kpi as $ukey => $urow) { ?>
                                <tr>
                                    <td style="text-align:center;">
                                        <input type="hidden" name="id[<?=$ukey;?>]" value="<?=$urow->id;?>" >
                                        <div class="form-group" style="display:inline-flex;">
                                            <input type="checkbox" name="graph_status[<?=$ukey;?>]" <?=(!empty($urow->kpi_status) && $urow->kpi_status == '1' ? 'checked' : '');?> style="margin-top: 12px;" >
                                        </div>
                                    </td>
                                    <td style="text-align:center;">
                                        <div class="form-group" style="display:inline-flex;">
                                            <input type="checkbox" name="mobile_view[<?=$ukey;?>]" <?=(!empty($urow->kpi_mobile_view) && $urow->kpi_mobile_view == '1' ? 'checked' : '');?> style="margin-top: 12px;" >
                                        </div>
                                    </td>
                                    <td id="status" style="text-align: center;">
                                        <div class="form-group" style="display:inline-flex;">
                                            <input type="checkbox" name="label_topfill[<?=$ukey;?>]" <?=(!empty($urow->label_topfill) && $urow->label_topfill == 1 ? 'checked' : '');?> style="margin-top: 12px;" />
                                        </div>
                                    </td>
                                   <!--  <td style="text-align: center;">
                                        <div class="form-group" style="display:inline-flex;">
                                            <input type="checkbox" name="mobile_view[<?=$ukey;?>]" <?=(!empty($urow->mobile_view) && $urow->mobile_view == '1' ? 'checked' : '');?>  style="margin-top: 12px;" >
                                        </div>
                                    </td> -->
                                    <td>
                                        <select class="form-control m-input m-select2 DynamicSelect2" name="group_id[<?=$ukey;?>]" >
                                            <option value="">Select Group</option>
                                            <?php if(!empty($group_list)) {
                                                foreach ($group_list as $gkey => $grow) { ?>
                                                    <option value="<?=$grow->group_id;?>" <?=(!empty($urow->group_id) && $urow->group_id == $grow->group_id ? 'selected' : '');?>  ><?=$grow->group_name;?></option>
                                                <?php }
                                            } ?>
                                        </select>
                                    </td>
                                    <td>
                                        <select class="form-control m-input m-select2 DynamicSelect2" name="boolean_tag[<?=$ukey;?>]" >
                                            <option value="">Select tags</option>
                                            <?php if(!empty($ank_tags)) {
                                                foreach ($ank_tags as $bkey => $brow) { ?>
                                                    <option value="<?=$brow->tag_id;?>" <?=(!empty($urow->tag_id) && $urow->tag_id == $brow->tag_id ? 'selected' : '');?> ><?=$brow->tag_id?> - <?=$brow->tag_type;?></option>
                                                <?php }
                                            } ?>
                                        </select>
                                    </td>
                                    <td>
                                        <select class="form-control m-input m-select2 DynamicSelect2" name="formula[<?=$ukey;?>]" >
                                            <option value="">Select Formula</option>
                                            <option value="sum" <?=($urow->tag_formula == 'sum' ? 'selected' : '');?> >SUM</option>
                                            <option value="avg" <?=($urow->tag_formula == 'avg' ? 'selected' : '');?> >AVG</option>
                                            <option value="min" <?=($urow->tag_formula == 'min' ? 'selected' : '');?> >MIN</option>
                                            <option value="max" <?=($urow->tag_formula == 'max' ? 'selected' : '');?> >MAX</option>
                                            <option value="count" <?=($urow->tag_formula == 'count' ? 'selected' : '');?> >COUNT</option>
                                        </select>
                                    </td>
                                    <td>
                                        <input type="text" name="dispaly_label[<?=$ukey;?>]" class="form-control m-input" value="<?=(!empty($urow->display_label) ? $urow->display_label : '');?>" >
                                    </td>
                                    <td>
                                        <select class="form-control m-input m-select2 DynamicSelect2" name="boolean_type[<?=$ukey;?>]" >
                                            <option value="">Select Type</option>
                                            <option value="current_shift" <?=(!empty($urow->kpi_type) && $urow->kpi_type == 'current_shift' ? 'selected' : '');?> >Current Shift</option>
                                            <option value="current_hour" <?=(!empty($urow->kpi_type) && $urow->kpi_type == 'current_hour' ? 'selected' : '');?> >Current Hour</option>
                                            <option value="current_day" <?=(!empty($urow->kpi_type) && $urow->kpi_type == 'current_day' ? 'selected' : '');?> >Current Day</option>
                                        </select>
                                    </td>
                                    <td>
                                        <input  type="number" class="form-control m-input" value="<?=(!empty($urow->kpi_order) ? $urow->kpi_order : '');?>" name="graph_order[<?=$ukey;?>]">
                                    </td>
                                    <td>
                                        <i style="float: left;cursor: pointer;" class="fa fa-close ml-3 unitkpideleterow" data-id="<?=(!empty($urow->id) ? $urow->id : '');?>" data-rel="checkboxOptionTable"></i>
                                    </td>
                                </tr>
                        <?php }}else{ ?>
                        <tr>
                            <td style="text-align:center;">
                                <input type="hidden" name="id[]" value="" >
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="graph_status[]" style="margin-top: 12px;" >
                                </div>
                            </td>
                            <td style="text-align:center;">
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="mobile_view[]" style="margin-top: 12px;" >
                                </div>
                            </td>
                            <td id="status" style="text-align: center;">
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="label_topfill[]"  style="margin-top: 12px;" />
                                </div>
                            </td>
                            <!-- <td style="text-align: center;">
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="mobile_view[]" style="margin-top: 12px;" >
                                </div>
                            </td> -->
                            <td>
                                <select class="form-control m-input m-select2 DynamicSelect2" name="group_id[]" >
                                    <option value="">Select Group</option>
                                    <?php if(!empty($group_list)) {
                                        foreach ($group_list as $gkey => $grow) { ?>
                                            <option value="<?=$grow->group_id;?>" ><?=$grow->group_name;?></option>
                                        <?php }
                                    } ?>
                                </select>
                            </td>
                            <td>
                                <select class="form-control m-input m-select2 DynamicSelect2" name="boolean_tag[]" >
                                    <option value="">Select tags</option>
                                    <?php if(!empty($ank_tags)) {
                                        foreach ($ank_tags as $bkey => $brow) { ?>
                                            <option value="<?=$brow->tag_id;?>" ><?=$brow->tag_id?> - <?=$brow->tag_type;?></option>
                                        <?php }
                                    } ?>
                                </select>
                            </td>
                            <td>
                                <select class="form-control m-input m-select2 DynamicSelect2" name="formula[]" >
                                    <option value="">Select Formula</option>
                                    <option value="sum">SUM</option>
                                    <option value="avg">AVG</option>
                                    <option value="min">MIN</option>
                                    <option value="max">MAX</option>
                                    <option value="count">COUNT</option>
                                </select>
                            </td>
                            <td>
                                <input type="text" name="dispaly_label[]" class="form-control m-input" value="">
                            </td>
                            <td>
                                <select class="form-control m-input m-select2 DynamicSelect2" name="boolean_type[]" >
                                    <option value="">Select Type</option>
                                    <option value="current_shift" >Current Shift</option>
                                    <option value="current_hour" >Current Hour</option>
                                    <option value="current_day" >Current Day</option>
                                </select>
                            </td>
                            <td>
                                <input  type="number" class="form-control m-input" value="" name="graph_order[]">
                            </td>
                            <td></td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
                </div>
                <div class="group-btn" style="text-align: right;margin-top: 15px;">
                    <strong style="text-decoration: underline;cursor: pointer;" class="add_unit_kpirow" data-rel="checkboxOptionTable" >Add New Value</strong>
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
                        <?=(!empty($moduleData) ? $moduleData->module_name : '');?> / <?=(!empty($resource_list) ? $resource_list->location_name : '');?> / Boolean tag KPI
                    </h3>
                </div>
            </div>
          
        </div>
        <div class="m-portlet__body">
            <?php //$this->load->view("layout/flash_messages"); ?>
            <div id="questionListFilter">
                <form method="post" action="<?=site_url('admin/module/ModuleController/addBooleanTagLabel');?>" >

                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                <input type="hidden" name="module_id" value="<?=$module_id;?>">
                <input type="hidden" name="resource_id" value="<?=$resource_id;?>">
                <div class="table-responsive">
                <table id="sampleone_3" class="table-bordered display nowrap" style="width:100%;">
                    <thead>
                        <tr>
                            <th id="headList">Action</th>
                            <th id="headList">Top Fill</th>
                            <th id="headList">Status</th>
                            <th id="headList">Mobile View</th>
                            <th>Group</th>
                            <th>Tag</th>
                            <th>KPI label</th>
                            <th>Operator</th>
                            <th>KPI Value</th>
                            <th width="20%">KPI If Value</th>
                            <th width="20%">KPI Else Value</th>
                            <th>Order</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($booleanLabel) && $booleanLabel != false) { ?>
                        <?php foreach ($booleanLabel as $key => $row) : ?>
                        <tr>
                            <td id="headList">
                                <i style="float: left;cursor: pointer;" class="fa fa-close ml-3 remove_boolean_kpi" data-id="<?=(!empty($row->id) ? $row->id : '');?>" data-rel="checkboxOptionTable"></i>
                            </td>
                            <td id="headList" style="text-align: center;">
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="label_topfill[<?=$key;?>]" <?=(!empty($row->topfill) && $row->topfill == 1 ? 'checked' : '');?> style="margin-top: 12px;" />
                                </div>
                            </td>
                            <td id="headList" style="text-align: center;">
                                <input type="hidden" name="id[<?=$key;?>]" value="<?=(!empty($row->id) && $row->id != '' ? $row->id : '' );?>" >
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="tag_status[<?=$key;?>]" <?=(!empty($row->kpi_status) && $row->kpi_status == '1' ? 'checked' : '' );?> style="margin-top: 12px;" >
                                </div>
                            </td>
                            <td id="headList" style="text-align: center;">
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="mobile_view[<?=$key;?>]" <?=(!empty($row->mobile_view) && $row->mobile_view == '1' ? 'checked' : '' );?> style="margin-top: 12px;" >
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
                               
                                <select class="form-control m-input m-select2 DynamicSelect2 " name="ank_tags[<?=$key;?>]" >
                                    <option value="">Select tags</option>
                                    <?php if(!empty($boolean_tag)) {
                                        foreach ($boolean_tag as $bkey => $brow) { ?>
                                            <option value="<?=$brow->tag_id;?>" <?=(!empty($row->tag_id) && $row->tag_id == $brow->tag_id ? 'selected' : '' );?> ><?=$brow->tag_id?> - <?=$brow->tag_type;?></option>
                                        <?php }
                                    } ?>
                                </select>
                            </td>
                            <td>
                                <input type="text" name="kpi_label[<?=$key;?>]" class="form-control m-input" value="<?=(!empty($row->kpi_label) ? $row->kpi_label : '' );?>">
                            </td>
                            <td>
                                <select class="form-control m-input m-select2" name="operator_type[<?=$key;?>]"  >
                                    <option value="">Select Operator</option>
                                    <option value="=" <?=(!empty($row->operator_type) && $row->operator_type == '=' ? 'selected' : '' );?> >=</option>
                                    <option value="!=" <?=(!empty($row->operator_type) && $row->operator_type == '!=' ? 'selected' : '' );?> >!=</option>
                                    <option value="<=" <?=(!empty($row->operator_type) && $row->operator_type == '<=' ? 'selected' : '' );?> ><=</option>
                                    <option value=">=" <?=(!empty($row->operator_type) && $row->operator_type == '>=' ? 'selected' : '' );?> >=</option>
                                </select>
                            </td>
                            <td>
                                <input type="text" name="kpi_val[<?=$key;?>]" class="form-control m-input" value="<?=($row->kpi_value != '' ? $row->kpi_value : '' );?>" placeholder="value">
                            </td>
                            <td width="20%">
                                <div class="form-group" style="display:inline-flex;" >
                                    <input type="text" name="if_value[<?=$key;?>]" class="form-control m-input" value="<?=($row->if_value != '' ? $row->if_value : '' );?>" style="width: 70%;margin-right: 14px;" placeholder="value">
                                    <input type="color" name="if_color[<?=$key;?>]" value="<?=(!empty($row->if_color) ? $row->if_color : '#FFFFFF' );?>" >
                                </div>
                            </td>
                            <td width="20%">
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="text" name="else_value[<?=$key;?>]" class="form-control m-input" value="<?=($row->else_kpi_value != '' ? $row->else_kpi_value : '' );?>" style="width: 70%;margin-right: 14px;" placeholder="Else Value" >
                                    <input type="color" name="else_color[<?=$key;?>]" value="<?=(!empty($row->else_color) ? $row->else_color : '#FFFFFF' );?>" >
                                </div>
                            </td>
                            <td>
                               <input type="number" name="kpi_order[<?=$key;?>]" class="form-control m-input" value="<?=(!empty($row->kpi_order) ? $row->kpi_order : '' );?>" placeholder="kpi order" >
                            </td>
                            
                        </tr>
                        <?php endforeach; ?>
                        <?php }else{ ?>
                        <tr>
                            <td id="headList"></td>
                            <td id="headList" style="text-align: center;">
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="label_topfill[]" style="margin-top: 12px;" />
                                </div>
                            </td>
                            <td id="headList" style="text-align: center;">
                                <input type="hidden" name="id" value="" >
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="tag_status[]" style="margin-top: 12px;" >
                                </div>
                            </td>
                            <td id="headList" style="text-align: center;">
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="mobile_view[]" style="margin-top: 12px;" >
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
                                <select class="form-control m-input m-select2 DynamicSelect2" name="ank_tags[]" >
                                    <option value="">Select tags</option>
                                    <?php if(!empty($boolean_tag)) {
                                        foreach ($boolean_tag as $bkey => $brow) { ?>
                                            <option value="<?=$brow->tag_id;?>" ><?=$brow->tag_id?> - <?=$brow->tag_type;?></option>
                                        <?php }
                                    } ?>
                                </select>
                            </td>
                            <td>
                                <input type="text" name="kpi_label[]" class="form-control m-input" value="">
                            </td>
                            <td>
                                <select class="form-control m-input m-select2" name="operator_type[]"  >
                                    <option value="">Select Operator</option>
                                    <option value="=" >=</option>
                                    <option value="!=" >!=</option>
                                    <option value="<=" ><=</option>
                                    <option value=">=" >=</option>
                                </select>
                            </td>
                            <td>
                                <input type="text" name="kpi_val[]" class="form-control m-input" value="" placeholder="value">
                            </td>
                           <!--  <td>
                                <input type="text" name="if_value[]" class="form-control m-input" value="" placeholder="value">
                            </td>
                            <td>
                               <input type="text" name="else_value[]" class="form-control m-input" value="" placeholder="Else Value" >
                            </td> -->
                            <td width="20%">
                                <div class="form-group" style="display:inline-flex;" >
                                    <input type="text" name="if_value[]" class="form-control m-input" value="" style="width: 70%;margin-right: 14px;" placeholder="value">
                                    <input type="color" name="if_color[]" value="#FFFFFF" >
                                </div>
                            </td>
                            <td width="20%">
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="text" name="else_value[]" class="form-control m-input" value="" style="width: 70%;margin-right: 14px;" placeholder="Else Value" >
                                    <input type="color" name="else_color[]" value="#FFFFFF" >
                                </div>
                            </td>
                            <td>
                               <input type="number" name="kpi_order[]" class="form-control m-input" value="" placeholder="kpi order" >
                            </td>
                            
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
                </div>
                <div class="group-btn" style="text-align: right;margin-top: 15px;">
                    <strong style="text-decoration: underline;cursor: pointer;" class="addbooleanKpi" data-rel="checkboxOptionTable" >Add New Value</strong>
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

                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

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
                                            <option value="<?=$brow->tag_id;?>" <?=(!empty($row->tag_id) && $row->tag_id == $brow->tag_id ? 'selected' : '' );?> ><?=$brow->tag_id;?> - <?=$brow->tag_type;?></option>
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
                                <input type="text" name="tag_val[<?=$key;?>]" class="form-control m-input" value="<?=($row->tag_value != '' ? $row->tag_value : '' );?>" placeholder="value">
                            </td>
                            <td>
                               <input type="color" name="tag_color[<?=$key;?>]" value="<?=( $row->tag_color != '' ? $row->tag_color : '#FFFFFF' );?>" >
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
                                            <option value="<?=$brow->tag_id;?>" ><?=$brow->tag_id;?> - <?=$brow->tag_type;?></option>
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
    <div class="m-portlet m-portlet--mobile">
         <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <h3 class="m-portlet__head-text">
                        <?=(!empty($moduleData) ? $moduleData->module_name : '');?> / <?=(!empty($resource_list) ? $resource_list->location_name : '');?> / Status Blink on Top Card
                    </h3>
                </div>
            </div>
        </div>
        <div class="m-portlet__body">
            <?php //$this->load->view("layout/flash_messages"); ?>
            <div id="questionListFilter">
                <form method="post" action="<?=site_url('admin/module/ModuleController/addStatusBlinkTag');?>" >

                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                <input type="hidden" name="module_id" value="<?=$module_id;?>">
                <input type="hidden" name="resource_id" value="<?=$resource_id;?>">
                <div class="table-responsive">
                <table id="tableStatus" class="table-bordered display nowrap" style="width:100%;">
                    <thead>
                        <tr>
                            <th id="headList">Top Fill</th>
                            <th id="headList">Status</th>
                            <th id="headList">Mobile View</th>
                            <th>Group</th>
                            <th>Tag</th>
                            <th>Operator</th>
                            <th>KPI Value</th>
                            <th width="20%">KPI If Value</th>
                            <th width="20%">KPI Else Value</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td id="headList" style="text-align: center;">
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="label_topfill" <?=(!empty($status_blink) && $status_blink->topfill == 1 ? 'checked' : '');?> style="margin-top: 12px;" />
                                </div>
                            </td>
                            <td id="headList" style="text-align: center;">
                                <input type="hidden" name="id" value="<?=(!empty($status_blink) && $status_blink->id != '' ? $status_blink->id : '' );?>" >
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="tag_status" <?=(!empty($status_blink) && $status_blink->kpi_status == '1' ? 'checked' : '' );?> style="margin-top: 12px;" >
                                </div>
                            </td>
                            <td id="headList" style="text-align: center;">
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="mobile_view" <?=(!empty($status_blink) && $status_blink->mobile_view == '1' ? 'checked' : '' );?> style="margin-top: 12px;" >
                                </div>
                            </td>
                            <td>
                                <select class="form-control m-input" name="group_id" >
                                    <option value="">Select Group</option>
                                    <?php if(!empty($group_list)) {
                                        foreach ($group_list as $gkey => $grow) { ?>
                                            <option value="<?=$grow->group_id;?>" <?=(!empty($status_blink) && $status_blink->group_id ==  $grow->group_id ? 'selected' : '');?> ><?=$grow->group_name;?></option>
                                        <?php }
                                    } ?>
                                </select>
                            </td>
                            <td>
                               
                                <select class="form-control m-input m-select2 DynamicSelect2 " name="ank_tags" >
                                    <option value="">Select tags</option>
                                    <?php if(!empty($allTag)) {
                                        foreach ($allTag as $bkey => $brow) { ?>
                                            <option value="<?=$brow->tag_id;?>" <?=(!empty($status_blink) && $status_blink->tag_id == $brow->tag_id ? 'selected' : '' );?> ><?=$brow->tag_id?> - <?=$brow->tag_type;?></option>
                                        <?php }
                                    } ?>
                                </select>
                            </td>
                            <td>
                                <select class="form-control m-input m-select2" name="operator_type"  >
                                    <option value="">Select Operator</option>
                                    <option value="=" <?=(!empty($status_blink) && $status_blink->operator_type == '=' ? 'selected' : '' );?> >=</option>
                                    <option value="!=" <?=(!empty($status_blink) && $status_blink->operator_type == '!=' ? 'selected' : '' );?> >!=</option>
                                    <option value="<=" <?=(!empty($status_blink) && $status_blink->operator_type == '<=' ? 'selected' : '' );?> ><=</option>
                                    <option value=">=" <?=(!empty($status_blink) && $status_blink->operator_type == '>=' ? 'selected' : '' );?> >=</option>
                                </select>
                            </td>
                            <td>
                                <input type="text" name="kpi_val" class="form-control m-input" value="<?=( !empty($status_blink) && $status_blink->kpi_value != '' ? $status_blink->kpi_value : '' );?>" placeholder="value">
                            </td>
                            <td width="20%">
                                <div class="form-group" style="display:inline-flex;" >
                                    <input type="text" name="if_value" class="form-control m-input" value="<?=(!empty($status_blink) && $status_blink->if_value != '' ? $status_blink->if_value : '' );?>" style="width: 70%;margin-right: 14px;" placeholder="value">
                                    <input type="color" name="if_color" value="<?=(!empty($status_blink) ? $status_blink->if_color : '#FFFFFF' );?>" >
                                </div>
                            </td>
                            <td width="20%">
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="text" name="else_value" class="form-control m-input" value="<?=(!empty($status_blink) && $status_blink->else_kpi_value != '' ? $status_blink->else_kpi_value : '' );?>" style="width: 70%;margin-right: 14px;" placeholder="Else Value" >
                                    <input type="color" name="else_color" value="<?=(!empty($status_blink->else_color) ? $status_blink->else_color : '#FFFFFF' );?>" >
                                </div>
                            </td>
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
                        <?=(!empty($moduleData) ? $moduleData->module_name : '');?> / <?=(!empty($resource_list) ? $resource_list->location_name : '');?> / Boolean Status KPI
                    </h3>
                </div>
            </div>
        </div>
        <div class="m-portlet__body">
            <?php //$this->load->view("layout/flash_messages"); ?>
            <div id="questionListFilter">
                <form method="post" action="<?=site_url('admin/module/ModuleController/addStatusKPI');?>" >

                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                <input type="hidden" name="module_id" value="<?=$module_id;?>">
                <input type="hidden" name="resource_id" value="<?=$resource_id;?>">
                <div class="table-responsive">
                <table id="booleantableStatus" class="table-bordered display nowrap" style="width:100%;">
                    <thead>
                        <tr>
                            <th id="headList">Top Fill</th>
                            <th id="headList">Status</th>
                            <th id="headList">Mobile View</th>
                            <th>Group</th>
                            <th>Tag</th>
                            <th>KPI Label</th>
                            <th>0 Label</th>
                            <th>1 Label</th>
                            <th>2 Label</th>
                            <th>3 Label</th>
                            <th>4 Label</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td id="headList" style="text-align: center;">
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="top_fill" <?=(!empty($status_kpi_data) && $status_kpi_data->top_fill == '1' ? 'checked' : '');?> style="margin-top: 12px;" />
                                </div>
                            </td>
                            <td id="headList" style="text-align: center;">
                                <input type="hidden" name="id" value="<?=(!empty($status_kpi_data) && $status_kpi_data->id != '' ? $status_kpi_data->id : '' );?>" >
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="kpi_status" <?=(!empty($status_kpi_data) && $status_kpi_data->kpi_status == '1' ? 'checked' : '' );?> style="margin-top: 12px;" >
                                </div>
                            </td>
                            <td id="headList" style="text-align: center;">
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="mobile_view" <?=(!empty($status_kpi_data) && $status_kpi_data->mobile_view == '1' ? 'checked' : '' );?> style="margin-top: 12px;" >
                                </div>
                            </td>
                            <td>
                                <select class="form-control m-input" name="group_id" >
                                    <option value="">Select Group</option>
                                    <?php if(!empty($group_list)) {
                                        foreach ($group_list as $gkey => $grow) { ?>
                                            <option value="<?=$grow->group_id;?>" <?=(!empty($status_kpi_data) && $status_kpi_data->group_id ==  $grow->group_id ? 'selected' : '');?> ><?=$grow->group_name;?></option>
                                        <?php }
                                    } ?>
                                </select>
                            </td>
                            <td>
                                <select class="form-control m-input m-select2 DynamicSelect2 " name="tag_id" >
                                    <option value="">Select tags</option>
                                    <?php if(!empty($status_tag)) {
                                        foreach ($status_tag as $skey => $srow) { ?>
                                            <option value="<?=$srow->tag_id;?>" <?=(!empty($status_kpi_data) && $status_kpi_data->tag_id == $srow->tag_id ? 'selected' : '' );?> ><?=$srow->tag_id?> - <?=$srow->tag_type;?></option>
                                        <?php }
                                    } ?>
                                </select>
                            </td>
                            <td>
                                <input type="text" name="kpi_label" class="form-control m-input" value="<?=($status_kpi_data->kpi_label ?? '');?>" placeholder="0 Label">
                            </td>
                            <td>
                                <input type="text" name="value_0_label" class="form-control m-input" value="<?=($status_kpi_data->value_0_label ?? '');?>" placeholder="0 Label">
                            </td>
                            <td>
                                <input type="text" name="value_1_label" class="form-control m-input" value="<?=($status_kpi_data->value_1_label ?? '');?>" placeholder="1 Label">
                            </td>
                            <td width="20%">
                                <input type="text" name="value_2_label" class="form-control m-input" value="<?=($status_kpi_data->value_2_label ?? '');?>" placeholder="2 Label">
                            </td>
                            <td width="20%">
                                <input type="text" name="value_3_label" class="form-control m-input" value="<?=($status_kpi_data->value_3_label ?? '');?>" placeholder="3 Label">
                            </td>
                            <td width="20%">
                                <input type="text" name="value_4_label" class="form-control m-input" value="<?=($status_kpi_data->value_4_label ?? '');?>" placeholder="4 Label">
                            </td>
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
            type: 'get',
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
            type: 'get',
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
    $(".add_unit_kpirow").on("click",function(){
        var htmlRowData = '<tr><td style="text-align:center;"><input type="hidden" name="id[]" value="" ><div class="form-group" style="display:inline-flex;"><input type="checkbox" name="graph_status[]" style="margin-top: 12px;" ></div></td><td style="text-align:center;"><div class="form-group" style="display:inline-flex;"><input type="checkbox" name="mobile_view[]" style="margin-top: 12px;" ></div></td><td id="status" style="text-align: center;"><div class="form-group" style="display:inline-flex;"><input type="checkbox" name="label_topfill[]"  style="margin-top: 12px;" /></div></td><td><select class="form-control m-input m-select2 DynamicSelect2" name="group_id[]" ><option value="">Select Group</option><?php if(!empty($group_list)) {foreach ($group_list as $gkey => $grow) { ?><option value="<?=$grow->group_id;?>" ><?=$grow->group_name;?></option><?php }} ?></select></td><td><select class="form-control m-input m-select2 DynamicSelect2" name="boolean_tag[]" ><option value="">Select tags</option><?php if(!empty($ank_tags)) {foreach ($ank_tags as $bkey => $brow) { ?><option value="<?=$brow->tag_id;?>" ><?=$brow->tag_id?> - <?=$brow->tag_type;?></option><?php }} ?></select></td><td><select class="form-control m-input m-select2 DynamicSelect2" name="formula[]" ><option value="">Select Formula</option><option value="sum">SUM</option><option value="avg">AVG</option><option value="min">MIN</option><option value="max">MAX</option><option value="count">COUNT</option></select></td><td><input type="text" name="dispaly_label[]" class="form-control m-input" value=""></td><td><select class="form-control m-input m-select2 DynamicSelect2" name="boolean_type[]" ><option value="">Select Type</option><option value="current_shift" >Current Shift</option><option value="current_hour" >Current Hour</option><option value="current_day" >Current Day</option></select></td><td><input  type="number" class="form-control m-input" value="" name="graph_order[]"></td><td><i style="float: left;cursor: pointer;" class="fa fa-close ml-3 unitkpideleterow" data-id="" data-rel="checkboxOptionTable"></i></td></tr>';
        $("#economics_kpi_table").append(htmlRowData);
        $(".DynamicSelect2").select2();
    });
    $("#economics_kpi_table").on('click','.unitkpideleterow',function(){
        var id = $(this).attr("data-id");
        if(typeof id !='undefined' && id != ''){
            var confirm_action = confirm("Are you sure to delete!");
            if (confirm_action == true) {
                $(this).parent().parent().remove();
                deletebooleanKPI(id);
            }else{
                return false;
            }
        }else{
            $(this).parent().parent().remove();
        }
    });
    function deletebooleanKPI(id){
        $.ajax({
            type: 'get',
            url: site_url+"admin/module/ModuleController/deleteBooleanKPI",
            data: {id:id},
            success: function (data) {

            }
        });
    }
</script>

<script type="text/javascript">
  
    $('#sample_11').dataTable({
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
    $('#sampleone_3').dataTable({
        "paging":   false,
        "ordering": false,
        "info":     false,
        "searching": false
    });
    $('#tableStatus').dataTable({
        "paging":   false,
        "ordering": false,
        "info":     false,
        "searching": false
    });
    $('#booleantableStatus').dataTable({
        "paging":   false,
        "ordering": false,
        "info":     false,
        "searching": false
    });
    $('#sampleone_4').dataTable({
        "paging":   false,
        "ordering": false,
        "info":     false,
        "searching": false
    });
    $('#sampleone_5').dataTable({
        "paging":   false,
        "ordering": false,
        "info":     false,
        "searching": false
    });
    $('#sampleone_2').dataTable({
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
            $('.DynamicSelect').select2({ dropdownParent: "#sample_3" });
        },
    });
    $('#economics_table').dataTable({
        "paging":   false,
        "ordering": false,
        "info":     false,
        "searching": false
    });
    $('#economics_table_kpi').dataTable({
        "paging":   false,
        "ordering": false,
        "info":     false,
        "searching": false
    });
    $('#economics_kpi_table').dataTable({
        "paging":   false,
        "ordering": false,
        "info":     false,
        "searching": false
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
            var rowHtml = '<tr valign="top"><td style="text-align: center;"><input type="hidden" name="label_id" value="" ><div class="form-group" style="display:inline-flex;"><input type="checkbox" name="label_status[]" style="margin-top: 12px;" ></div></td><td style="text-align: center;"><div class="form-group" style="display:inline-flex;"><input type="checkbox" name="mobile_view[]" style="margin-top: 12px;" ></div></td><td style="text-align: center;"><div class="form-group" style="display:inline-flex;"><input type="checkbox" name="second_scale[]"  style="margin-top: 12px;" ></div></td><td><select class="form-control m-input" name="graph_type[]" ><option>Select Graph Type</option><option value="row">Raw</option><option value="dashboard">Dashboard</option></select></td><td><select class="form-control m-input" name="group_id[]" ><option value="">Select Group</option><?php if(!empty($group_list)) {foreach ($group_list as $gkey => $grow) { ?><option value="<?=$grow->group_id;?>" <?=(!empty($row->group_id) && $row->group_id ==  $grow->group_id ? 'selected' : '');?> ><?=$grow->group_name;?></option><?php }} ?></select></td><td><input type="text" class="form-control m-input" name="graph_label[]" ></td><td style="text-align: center;"><div class="form-group" style="display:inline-flex;"><input type="checkbox" name="target[]" style="margin-top: 12px;" ></div></td><td><select class="form-control m-input m-select2 DynamicSelect " id="'+uniqueId+'" name="ank_tags['+i_countar+'][]" multiple ><option value="">Select tags</option><?php if(!empty($ank_tags)) { foreach ($ank_tags as $akey => $arow) { ?><option value="<?=$arow->tag_id;?>" ><?=$arow->tag_id;?> - <?=$arow->tag_type;?></option><?php }} ?></select></td><td><input type="number" class="form-control m-input" value="" name="graph_order[]" ></td><td style="display: flex;"><input type="number" class="form-control m-input" value="" placeholder="Min" name="limit_min[]" ><input type="number" class="form-control m-input" value="" placeholder="Max" name="limit_max[]" ><i style="float: left;cursor: pointer;" class="fa fa-close ml-3 removeCloneRow" data-rel="checkboxOptionTable"></i></td></tr>';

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
            var row_html = '<tr><td><select class="form-control m-input m-select2 DynamicSelect2" name="ank_tags[]" ><option value="">Select tags</option><?php if(!empty($ank_tags)) { foreach ($ank_tags as $akey => $arow) { ?><option value="<?=$arow->tag_id;?>" ><?=$arow->tag_id;?> - <?=$arow->tag_type;?></option><?php }} ?></select></td><td><select class="form-control m-input m-select2" name="operator[]"  ><option value="">Select Operator</option><option value="=" >=</option><option value="!=" >!=</option><option value="<=" ><=</option><option value=">=" >>=</option></select></td><td width="5%"><input type="number" class="form-control m-input" value="" name="tag_value[]" ></td><td><select class="form-control m-input m-select2" name="condition[]" ><option value="">Select Condition</option><option value="AND" >AND</option><option value="NA" >NA</option></select></td><td width="5%"><i style="float: left;cursor: pointer;" class="fa fa-close ml-3 removeCloneRowNew" data-id="" data-rel="checkboxOptionTable"></i></td></tr>';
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
            var row_html = '<tr><td><select class="form-control m-input DynamicSelect2" name="ank_tags[]" ><option value="">Select tags</option><?php if(!empty($boolean_tag)) {foreach ($boolean_tag as $bkey => $brow) { ?><option value="<?=$brow->tag_id;?>" ><?=$brow->tag_id;?> - <?=$brow->tag_type;?></option><?php }} ?></select></td><td><select class="form-control m-input m-select2" name="operator[]"  ><option value="">Select Operator</option><option value="=">=</option><option value="!=">!=</option><option value="<="><=</option><option value=">=">=</option></select></td><td><input type="text" name="tag_val[]" class="form-control m-input" value="" placeholder="value"></td><td><input type="color" name="tag_color[]" value="#FFFFFF" ></td><td width="5%"><i style="float: left;cursor: pointer;" class="fa fa-close ml-3 removebooleantag" data-id="" data-rel="checkboxOptionTable"></i></td></tr>';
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
            type: 'get',
            url: site_url+"admin/module/ModuleController/deleteTagsChart",
            data: {chart_id:chart_id},
            success: function (data) {

            }
        });
    }
    function deleteRowFromTable(id){
        $.ajax({
            type: 'get',
            url: site_url+"admin/module/ModuleController/deleteAnkTagLabel",
            data: {id:id},
            success: function (data) {

            }
        });
    }
    function deleteBooleanTag(id){
        $.ajax({
            type: 'get',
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
        var row_html = '<tr><td id="status"><i style="float: left;cursor: pointer;" class="fa fa-close ml-3 remove_kpi" data-id="" data-rel="checkboxOptionTable"></i></td><td id="status" style="text-align: center;"><input type="hidden" name="label_id[]" value="" ><div class="form-group" style="display:inline-flex;"><input type="checkbox" name="label_status[]" style="margin-top: 12px;" ></div></td><td id="status" style="text-align: center;"><div class="form-group" style="display:inline-flex;"><input type="checkbox" name="mobile_view[]" style="margin-top: 12px;" ></div></td><td id="status" style="text-align: center;"><div class="form-group" style="display:inline-flex;"><input type="checkbox" name="label_topfill[]"  style="margin-top: 12px;" /></div></td><td id="status" style="text-align: center;"><div class="form-group" style="display:inline-flex;"><input type="checkbox" name="is_alarm[]"  style="margin-top: 12px;" /></div></td><td id="status"><div class="form-group"><label><input type="checkbox" name="is_live[]" style="margin-top: 12px;" > is Live</label></div></td><td><select class="form-control m-input" name="group_id[]" ><option value="">Select Group</option><?php if(!empty($group_list)) {foreach ($group_list as $gkey => $grow) { ?><option value="<?=$grow->group_id;?>" ><?=$grow->group_name;?></option><?php }} ?></select></td><td><select class="form-control m-input DynamicSelect2" onchange="functionChangeTag(this,'+q_countar+')" name="tag_id[]" style="width:100% !important;" ><option value="">Select Tag</option><?php if(!empty($ankTagsAll)) : ?><?php foreach ($ankTagsAll as $tkey => $trow) : ?><option value="<?=$trow->tag_id;?>" data-parameter_name = "<?=$trow->parameter_name;?>" data-tag_classification = "<?=$trow->tag_classification;?>" ><?=$trow->tag_id;?> - <?=$trow->tag_type;?></option><?php endforeach; ?><?php endif;?></select></td><td ><div class="form-group" style="display:inline-flex;width: 100%;" id="tag_dashbord_'+q_countar+'" ><input type="text" class="form-control m-input" value="" name="label_name[]" style="width: 88%;" >  &nbsp;<input type="checkbox" name="tag_dashboard_status[]" style="margin-top: 12px;" ></div></td><td><div class="form-group" style="display:inline-flex; width: 100%;" id="tag_label_'+q_countar+'" ><input type="text" class="form-control m-input" value="" name="label_name_dashboard[]" style="width: 88%;" >&nbsp;<input type="checkbox" name="tag_label_status[]" style="margin-top: 12px;" ></div></td><td><div class="form-group" style="display:inline-flex; width: 100%;" id="tag_avg_'+q_countar+'"><input type="text" class="form-control m-input" value="" name="label_name_avg[]" style="width: 88%;" > &nbsp;<input type="checkbox" name="tag_avg_status[]" style="margin-top: 12px;" ></div></td><td><div class="form-group" style="display:inline-flex; width: 100%;" id="tag_max_'+q_countar+'"><input type="text" class="form-control m-input" value="" name="label_name_max[]" style="width: 88%;" > &nbsp;<input type="checkbox" name="tag_max_status[]" style="margin-top: 12px;" ></div></td><td><div class="form-group" style="display:inline-flex; width: 100%;" id="tag_min_'+q_countar+'"><input type="text" class="form-control m-input" value="" name="label_name_min[]" style="width: 88%;" > &nbsp;<input type="checkbox" name="tag_min_status[]" style="margin-top: 12px;" ></div></td><td id="order"><input type="number" class="form-control m-input" value="" name="label_order[]" ></td><td><input type="url" class="form-control m-input" value="" pattern="https?://.+" name="label_rul[]"></td><td id="order"><input type="text" class="form-control m-input" value="" name="label_limit[]"> </td><td id="order"><input type="text" class="form-control m-input" value="" name="upper_limit[]"> </td><td id="order"><input type="text" class="form-control m-input" value="" name="lowar_limit_per[]"></td><td id="order"><input type="text" class="form-control m-input" value="" name="uppar_limit_per[]"> </td><td id="tags"><select class="form-control m-input DynamicSelect2" name="tags[]"><option value="">Select Tag</option><?php if(!empty($ank_tags)) : ?><?php foreach ($ank_tags as $tkey => $trow) : ?><option value="<?=$trow->tag_id;?>" ><?=$trow->tag_id;?> - <?=$trow->tag_type;?> </option><?php endforeach; ?><?php endif;?></select></td><td id="tags"><select class="form-control m-input" name="resize[]"><option value="">Select kpi resize</option><option value="small">small</option><option value="large">large</option><option value="extra_large">extra large</option></select></td></tr>';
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
            type: 'get',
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
            // parameter_name == 'boolean'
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

    // grpah Label
    <?php if(!empty($graphLabel)) { ?>
        var g_countar = "<?=count($graphLabel);?>";
    <?php }else{ ?>
        var g_countar = 0;
    <?php } ?>
    $(".addNewGraphRow").click(function(){
        g_countar++;
        var row_html = '<tr><td id="status"><i style="float: left;cursor: pointer;" class="fa fa-close ml-3 remove_graph" data-id="" data-rel="checkboxOptionTable"></i></td><td id="status" style="text-align: center;"><div class="form-group" style="display:inline-flex;"><input type="checkbox" name="label_status[]" ></div></td><td id="status" style="text-align: center;"><div class="form-group" style="display:inline-flex;"><input type="checkbox" name="mobile_view[]" ></div></td><td id="status"><div class="form-group"><label><input type="checkbox" name="is_live[]" style="margin-top: 12px;" > is Live</label></div></td><td id="group"><div class="form-group"><select class="form-control m-input" name="group_id[]" ><option value="">Select Group</option><?php if(!empty($group_list)) {foreach ($group_list as $gkey => $grow) { ?><option value="<?=$grow->group_id;?>" ><?=$grow->group_name;?></option><?php }} ?></select></div></td><td><div class="form-group"><select class="form-control m-input DynamicSelect2" onchange="functionUpdateTag(this,'+g_countar+')" name="tag_id[]"><option value="">Select Tag</option><?php if(!empty($ankTags)) : ?><?php foreach ($ankTags as $tkey => $trow) : ?><option value="<?=$trow->tag_id;?>" data-parameter_name = "<?=$trow->parameter_name;?>" data-tag_classification = "<?=$trow->tag_classification;?>" ><?=$trow->tag_id;?> - <?=$trow->tag_type;?> </option><?php endforeach; ?><?php endif;?></select></div></td><td><div class="form-group" style="display:inline-flex; width: 100%;" id="graph_trend_'+g_countar+'" ><input type="text" class="form-control m-input" value="" name="graph_trend_label[]" style="width: 88%;" >  &nbsp;<input type="checkbox" name="graph_trend_label_status[]" style="margin-top: 12px;" ></div></td><td><div class="form-group" style="display:inline-flex;width: 100%;"><input type="text" class="form-control m-input" value="" name="graph_trend_label_second[]" style="width: 88%;" >&nbsp;  <input type="checkbox" name="graph_trend_label_second_status[]" style="margin-top: 12px;" ></div></td><td id="group"><input type="number" class="form-control m-input" value="" name="graph_order[]" ></td><td id="group"><input type="url" class="form-control m-input" value="" pattern="https?://.+" name="tag_link[]"></td></tr>';
        $("#sampleone_2").append(row_html);
        $(".DynamicSelect2").select2();
    });
    $("#sampleone_2").on('click','.remove_graph',function(){
        var id = $(this).attr("data-id");
        if(typeof id !='undefined' && id != ''){
            var confirm_action = confirm("Are you sure to delete!");
            if (confirm_action == true) {
                $(this).parent().parent().remove();
                delete_graph(id);
            }else{
                return false;
            }
        }else{
            $(this).parent().parent().remove();
        }
    });
    function delete_graph(id){
        $.ajax({
            type: 'get',
            url: site_url+"admin/module/ModuleController/deleteGraphLabel",
            data: {id:id},
            success: function (data) {

            }
        });
    }
    function functionUpdateTag(field,ids = '0'){
        var tag_ids = $(field).val();
        var parameter_name = $(field).find(':selected').data('parameter_name');
        var tag_classification = $(field).find(':selected').data('tag_classification');
        console.log("parameter_name = "+parameter_name);
        console.log("tag_classification = "+tag_classification);
        var graph_trend = "#graph_trend_"+ids;
        if(parameter_name == 'analog' && tag_classification == 'Sensor' || parameter_name == 'counter' && tag_classification == 'Sensor'){
            $(graph_trend).css('display', 'inline-flex');
        }else{
            $(graph_trend).hide();
        }
    }
    $(".addbooleanKpi").click(function(){
        var row_html = '<tr><td id="headList"><i style="float: left;cursor: pointer;" class="fa fa-close ml-3 remove_boolean_kpi" data-id="" data-rel="checkboxOptionTable"></i></td><td id="headList" style="text-align: center;"><div class="form-group" style="display:inline-flex;"><input type="checkbox" name="label_topfill[]" style="margin-top: 12px;" /></div></td><td id="headList" style="text-align: center;"><div class="form-group" style="display:inline-flex;"><input type="checkbox" name="tag_status[]" style="margin-top: 12px;" ></div></td><td id="headList" style="text-align: center;"><div class="form-group" style="display:inline-flex;"><input type="checkbox" name="mobile_view[]" style="margin-top: 12px;" ></div></td><td><select class="form-control m-input" name="group_id[]" ><option value="">Select Group</option><?php if(!empty($group_list)) {foreach ($group_list as $gkey => $grow) { ?><option value="<?=$grow->group_id;?>" ><?=$grow->group_name;?></option><?php }} ?></select></td><td><select class="form-control m-input m-select2 DynamicSelect2" name="ank_tags[]" ><option value="">Select tags</option><?php if(!empty($boolean_tag)) {foreach ($boolean_tag as $bkey => $brow) { ?><option value="<?=$brow->tag_id;?>" ><?=$brow->tag_id?> - <?=$brow->tag_type;?></option><?php }} ?></select></td><td><input type="text" name="kpi_label[]" class="form-control m-input" value=""></td><td><select class="form-control m-input m-select2" name="operator_type[]"  ><option value="">Select Operator</option><option value="=" >=</option><option value="!=" >!=</option><option value="<=" ><=</option><option value=">=" >=</option></select></td><td><input type="text" name="kpi_val[]" class="form-control m-input" value="" placeholder="value"></td><td width="20%"><div class="form-group" style="display:inline-flex;" ><input type="text" name="if_value[]" class="form-control m-input" value="" style="width: 70%;margin-right: 14px;" placeholder="value"><input type="color" name="if_color[]" value="#FFFFFF" ></div></td><td width="20%"><div class="form-group" style="display:inline-flex;"><input type="text" name="else_value[]" class="form-control m-input" value="" style="width: 70%;margin-right: 14px;" placeholder="Else Value" ><input type="color" name="else_color[]" value="#FFFFFF" ></div></td><td><input type="number" name="kpi_order[]" class="form-control m-input" value="" placeholder="kpi order" ></td></tr>';
        $("#sampleone_3").append(row_html);
        $(".DynamicSelect2").select2();
    });
    $("#sampleone_3").on('click','.remove_boolean_kpi',function(){
        var id = $(this).attr("data-id");
        if(typeof id !='undefined' && id != ''){
            var confirm_action = confirm("Are you sure to delete!");
            if (confirm_action == true) {
                $(this).parent().parent().remove();
                delete_boolean_kpi(id);
            }else{
                return false;
            }
        }else{
            $(this).parent().parent().remove();
        }
    });
    function delete_boolean_kpi(id){
        $.ajax({
            type: 'get',
            url: site_url+"admin/module/ModuleController/deleteBooleanLabel",
            data: {id:id},
            success: function (data) {

            }
        });
    }
    $(".addspcKpi").click(function(){
        var row_html = '<tr><td><i style="float: left;cursor: pointer;" class="fa fa-close ml-3 remove_boolean_kpi" data-id="" data-rel="checkboxOptionTable"></i></td><td style="text-align: center;"><div class="form-group" style="display:inline-flex;"><input type="checkbox" name="tag_status[]" style="margin-top: 12px;" ></div></td><td style="text-align: center;"><div class="form-group" style="display:inline-flex;"><input type="checkbox" name="mobile_view[]" style="margin-top: 12px;" ></div></td><td><select class="form-control m-input m-select2 DynamicSelect2 " name="report_form_type[]" ><option value="">Report type</option><option value="cp">Cp</option><option value="cpk_u">CpK-U</option><option value="cpk_l">CpK-L</option><option value="cpk_a">CpK-A</option><option value="sd">SD</option></select></td><td><select class="form-control m-input m-select2 DynamicSelect2" name="group_id[]" ><option value="">Select Group</option><?php if(!empty($group_list)) {foreach ($group_list as $gkey => $grow) { ?><option value="<?=$grow->group_id;?>" ><?=$grow->group_name;?></option><?php }} ?></select></td><td><select class="form-control m-input m-select2 DynamicSelect2" name="ank_tags[]" ><option value="">Select tags</option><?php if(!empty($analogtagList)) {foreach ($analogtagList as $bkey => $brow) { ?><option value="<?=$brow->tag_id;?>" ><?=$brow->tag_id?> - <?=$brow->tag_type;?></option><?php }} ?></select></td><td><input type="text" name="kpi_label[]" class="form-control m-input" value=""></td></tr>';
        $("#sampleone_4").append(row_html);
        $(".DynamicSelect2").select2();
    });
    $("#sampleone_4").on('click','.remove_boolean_kpi',function(){
        var id = $(this).attr("data-id");
        if(typeof id !='undefined' && id != ''){
            var confirm_action = confirm("Are you sure to delete!");
            if (confirm_action == true) {
                $(this).parent().parent().remove();
                delete_spc_report(id);
            }else{
                return false;
            }
        }else{
            $(this).parent().parent().remove();
        }
    });
    $(".addspcGraph").click(function(){
        var row_html = '<tr><td><i style="float: left;cursor: pointer;" class="fa fa-close ml-3 remove_spc_graph" data-id="" data-rel="checkboxOptionTable"></i></td><td style="text-align: center;"><div class="form-group" style="display:inline-flex;"><input type="checkbox" name="tag_status[]" style="margin-top: 12px;" ></div></td><td style="text-align: center;"><div class="form-group" style="display:inline-flex;"><input type="checkbox" name="mobile_view[]" style="margin-top: 12px;" ></div></td><td><select class="form-control m-input m-select2 DynamicSelect2 " name="report_form_type[]" ><option value="">Report type</option><option value="cp">Cp</option><option value="cpk_u">CpK-U</option><option value="cpk_l">CpK-L</option><option value="cpk_a">CpK-A</option><option value="sd">SD</option></select></td><td><select class="form-control m-input m-select2 DynamicSelect2" name="group_id[]" ><option value="">Select Group</option><?php if(!empty($group_list)) {foreach ($group_list as $gkey => $grow) { ?><option value="<?=$grow->group_id;?>" ><?=$grow->group_name;?></option><?php }} ?></select></td><td><select class="form-control m-input m-select2 DynamicSelect2" name="ank_tags[]" ><option value="">Select tags</option><?php if(!empty($analogtagList)) {foreach ($analogtagList as $bkey => $brow) { ?><option value="<?=$brow->tag_id;?>" ><?=$brow->tag_id?> - <?=$brow->tag_type;?></option><?php }} ?></select></td><td><input type="text" name="kpi_label[]" class="form-control m-input" value=""></td></tr>';
        $("#sampleone_5").append(row_html);
        $(".DynamicSelect2").select2();
    });
    $("#sampleone_5").on('click','.remove_spc_graph',function(){
        var id = $(this).attr("data-id");
        if(typeof id !='undefined' && id != ''){
            var confirm_action = confirm("Are you sure to delete!");
            if (confirm_action == true) {
                $(this).parent().parent().remove();
                delete_spc_report(id);
            }else{
                return false;
            }
        }else{
            $(this).parent().parent().remove();
        }
    });
    function delete_spc_report(id){
        $.ajax({
            type: 'get',
            url: site_url+"admin/module/ModuleController/deleteSpcReport",
            data: {id:id},
            success: function (data) {

            }
        });
    }
</script>
<!-- unit economics graph -->
<script type="text/javascript">
    $(".add_unit_ecorow").on("click",function(){
        var htmlRowData = '<tr><td style="text-align:center;"><input type="hidden" name="id[]" value="" ><div class="form-group" style="display:inline-flex;"><input type="checkbox" name="graph_status[]" style="margin-top: 12px;" ></div></td><td style="text-align: center;"><div class="form-group" style="display:inline-flex;"><input type="checkbox" name="mobile_view[]" style="margin-top: 12px;" ></div></td><td><select class="form-control m-input m-select2 DynamicSelect2" name="group_id[]" ><option value="">Select Group</option><?php if(!empty($group_list)) {foreach ($group_list as $gkey => $grow) { ?><option value="<?=$grow->group_id;?>" ><?=$grow->group_name;?></option><?php }} ?></select></td><td><select class="form-control m-input m-select2 DynamicSelect2" name="tag1[]" ><option value="">Select tags</option><?php if(!empty($counter_tag)) {foreach ($counter_tag as $bkey => $brow) { ?><option value="<?=$brow->tag_id;?>" ><?=$brow->tag_id?> - <?=$brow->tag_type;?></option><?php }} ?></select></td><td><select class="form-control m-input" name="operator_type[]" ><option value="">Select Operator</option><option value="addition">+</option><option value="subtraction">-</option><option value="multiplication">*</option><option value="division">/</option></select></td><td><select class="form-control m-input m-select2 DynamicSelect2" name="tag2[]" ><option value="">Select tags</option><?php if(!empty($counter_tag)) {foreach ($counter_tag as $bkey => $brow) { ?><option value="<?=$brow->tag_id;?>" ><?=$brow->tag_id?> - <?=$brow->tag_type;?></option><?php }} ?></select></td><td><input type="text" name="graph_label[]" class="form-control m-input" value=""></td><td><input type="text" name="legend_label[]" class="form-control m-input" value=""></td><td><input  type="number" class="form-control m-input" value="" name="graph_order[]"></td><td><i style="float: left;cursor: pointer;" class="fa fa-close ml-3 unitdeleterow" data-id="" data-rel="checkboxOptionTable"></i></td></tr>';
        $("#economics_table").append(htmlRowData);
        $(".DynamicSelect2").select2();
    });
    $("#economics_table").on('click','.unitdeleterow',function(){
        var id = $(this).attr("data-id");
        if(typeof id !='undefined' && id != ''){
            var confirm_action = confirm("Are you sure to delete!");
            if (confirm_action == true) {
                $(this).parent().parent().remove();
                deleteUnitGraph(id);
            }else{
                return false;
            }
        }else{
            $(this).parent().parent().remove();
        }
    });

    $(".add_unit_ecorow_kpi").on("click", function(){
        var htmlRowData = '<tr><td style="text-align:center;"><input type="hidden" name="id[]" value="" ><div class="form-group" style="display:inline-flex;"><input type="checkbox" name="graph_status[]" style="margin-top: 12px;" ></div></td><td style="text-align: center;"><div class="form-group" style="display:inline-flex;"><input type="checkbox" name="mobile_view[]" style="margin-top: 12px;" ></div></td><td><select class="form-control m-input m-select2 DynamicSelect2" name="group_id[]" ><option value="">Select Group</option><?php if(!empty($group_list)) {foreach ($group_list as $gkey => $grow) { ?><option value="<?=$grow->group_id;?>" ><?=$grow->group_name;?></option><?php }} ?></select></td><td><select class="form-control m-input m-select2 DynamicSelect2" name="tag1[]" ><option value="">Select tags</option><?php if(!empty($counter_tag)) {foreach ($counter_tag as $bkey => $brow) { ?><option value="<?=$brow->tag_id;?>" ><?=$brow->tag_id?> - <?=$brow->tag_type;?></option><?php }} ?></select></td><td><select class="form-control m-input" name="operator_type[]" ><option value="">Select Operator</option><option value="addition">+</option><option value="subtraction">-</option><option value="multiplication">*</option><option value="division">/</option></select></td><td><select class="form-control m-input m-select2 DynamicSelect2" name="tag2[]" ><option value="">Select tags</option><?php if(!empty($counter_tag)) {foreach ($counter_tag as $bkey => $brow) { ?><option value="<?=$brow->tag_id;?>" ><?=$brow->tag_id?> - <?=$brow->tag_type;?></option><?php }} ?></select></td><td><input type="text" name="graph_label[]" class="form-control m-input" value=""></td><td><input  type="number" class="form-control m-input" value="" name="graph_order[]"></td><td><i style="float: left;cursor: pointer;" class="fa fa-close ml-3 unitdeleterowkpi" data-id="" data-rel="checkboxOptionTable"></i></td></tr>';
        $("#economics_table_kpi").append(htmlRowData);
        $(".DynamicSelect2").select2();
    });
    $("#economics_table_kpi").on('click','.unitdeleterowkpi',function(){
        var id = $(this).attr("data-id");
        if(typeof id !='undefined' && id != ''){
            var confirm_action = confirm("Are you sure to delete!");
            if (confirm_action == true) {
                $(this).parent().parent().remove();
                deleteUnitGraph(id);
            }else{
                return false;
            }
        }else{
            $(this).parent().parent().remove();
        }
    });
    function deleteUnitGraph(id){
        $.ajax({
            type: 'get',
            url: site_url+"admin/module/ModuleController/deleteUnitGraph",
            data: {id:id},
            success: function (data) {

            }
        });
    }
    // unitdeleterow
</script>
<!-- end unit economics graph -->
