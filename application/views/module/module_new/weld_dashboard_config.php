<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$company_id = $this->session->userdata('company_data')['company_id'];
?>
<?php $this->load->view("layout/header");?>
<style type="text/css">
    select.m-select2{
        opacity: 1;
    }
    #sample_1 > thead {
        border: 0;
        background: rgb(30,62,158) !important;
        color: white;
        vertical-align: middle;
    }
    #sample_1 thead th{
        max-width: 750px !important; 
        min-width: 200px !important;
        white-space: normal;
    }
    #sample_1 tbody td{
        max-width: 750px !important; 
        min-width: 200px !important;
        white-space: normal;
    }
    #sample_1 tbody td#status{
        max-width: 750px !important; 
        white-space: normal;
        min-width: 60px !important;
    }
    #sample_1 thead th#status{
        max-width: 750px !important; 
        white-space: normal;
        min-width: 60px !important;
    }    
    #sample_1 tbody td#order{
        max-width: 750px !important; 
        white-space: normal;
        min-width: 70px !important;
    }
    #sample_1 thead th#order{
        max-width: 750px !important; 
        white-space: normal;
        min-width: 70px !important;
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
                            <?=(!empty($moduleData) ? $moduleData->module_name : '');?> / Weld Insight Dashboard Settings
                        </h3>
                    </div>
                </div>
                <div class="col-md-6 text-right">
                    <a href="<?=site_url('admin/module/new/list/')?>" style="margin-top: 12px;" class="btn btn-success">Back</a>
                </div>
                
               
            </div>
        </div>
        <div class="m-portlet__body">
            <?php $this->load->view("layout/flash_messages"); ?>
            <div id="questionListFilter">
                <form method="post" action="<?=site_url('admin/module/ModuleController/addWeldDashboardData');?>" >
                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                <input type="hidden" id="module_id" name="module_id" value="<?=$module_id;?>">
                <div class="table-responsive" id="divFilterTable" style="overflow-x: auto;max-height:550px;">
                <table id="sample_1" class="table-bordered display">
                    <thead id="tblHead">
                        <tr>
                            <th id="status">Action</th>
                            <th id="status">Status</th>
                            <th id="status">Mobile View</th>
                            <th>Resource</th>
                            <th>Energy consumption Tag</th>
                            <th>Wire consumption Tag</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if(!empty($edit_data)){
                            $e_counter = 0;
                            foreach ($edit_data as $key => $row) {
                                $e_counter++;
                                $active_tags = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$row->resource_id,"*",array("deleted_at"=>"0000-00-00 00:00:00"));
                        ?>
                        <tr>
                            <td id="status">
                                <i style="float: left;cursor: pointer;" class="fa fa-close ml-3 remove_kpi" data-id="<?=(!empty($row->id) ? $row->id : '');?>" data-rel="checkboxOptionTable"></i>
                            </td>
                            <td id="status" style="text-align: center;">
                                <input type="hidden" name="id[]" value="<?=$row->id;?>" >
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="status[<?=$key;?>]" <?=(!empty($row->label_status) && $row->label_status == "1" ? 'checked' : '');?> style="margin-top: 12px;" >
                                </div>
                            </td>
                            <td id="status" style="text-align: center;">
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="is_mobile_view[<?=$key;?>]" <?=(!empty($row->mobile_view) && $row->mobile_view == "1" ? 'checked' : '');?> style="margin-top: 12px;" >
                                </div>
                            </td>
                            <td>
                                <select class="form-control m-input" name="resource_id[]" onchange="functionChangeTag(this,<?=$e_counter;?>)" required >
                                    <option value="">Select Resource</option>
                                    <?php if(!empty($resource_list)) {
                                        foreach ($resource_list as $rkey => $rrow) { ?>
                                            <option value="<?=$rrow->location_id;?>" <?=($row->resource_id == $rrow->location_id ? 'selected' : '');?> ><?=$rrow->location_name;?></option>
                                        <?php }
                                    } ?>
                                </select>
                            </td>
                            <td>
                                <select class="form-control m-input " id="energy_tag_<?=$e_counter;?>" name="energy_tag[]" required >
                                    <option value="">Select Energy consumption Tag</option>
                                    <?php if(!empty($active_tags)) : ?>
                                        <?php foreach ($active_tags as $akey => $avalue) : ?>
                                            <option value="<?=$avalue->tag_id;?>" <?=$row->energy_tag_id == $avalue->tag_id ? 'selected' : '';?> ><?=$avalue->tag_type;?></option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                            </td>
                            <td>
                                <select class="form-control m-input" id="wire_tag_<?=$e_counter;?>" name="wire_tag[]" required >
                                    <option value="">Select Wire consumption Tag</option>
                                    <?php if(!empty($active_tags)) : ?>
                                        <?php foreach ($active_tags as $akey => $avalue) : ?>
                                            <option value="<?=$avalue->tag_id;?>" <?=$row->wire_tag_id == $avalue->tag_id ? 'selected' : '';?> ><?=$avalue->tag_type;?></option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                            </td>
                            
                        </tr>
                        <?php } }else{ ?>
                        <tr>
                            <td id="status"><i style="float: left;cursor: pointer;" class="fa fa-close ml-3 remove_kpi" data-id="" data-rel="checkboxOptionTable"></i></td>
                            <td id="status" style="text-align: center;">
                                <input type="hidden" name="id[]" value="" >
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="status[0]" style="margin-top: 12px;" >
                                </div>
                            </td>
                            <td id="status" style="text-align: center;">
                                <div class="form-group" style="display:inline-flex;">
                                    <input type="checkbox" name="is_mobile_view[0]" style="margin-top: 12px;" >
                                </div>
                            </td>
                            <td>
                                <select class="form-control m-input" name="resource_id[]" onchange="functionChangeTag(this,'0')" required >
                                    <option value="">Select Resource</option>
                                    <?php if(!empty($resource_list)) {
                                        foreach ($resource_list as $rkey => $rrow) { ?>
                                            <option value="<?=$rrow->location_id;?>" ><?=$rrow->location_name;?></option>
                                        <?php }
                                    } ?>
                                </select>
                            </td>
                            <td>
                                <select class="form-control m-input " id="energy_tag_0" name="energy_tag[]" required >
                                    <option value="">Select Energy consumption Tag</option>
                                </select>
                            </td>
                            <td>
                                <select class="form-control m-input" id="wire_tag_0" name="wire_tag[]" required >
                                    <option value="">Select Wire consumption Tag</option>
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
</div> 

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/bootstrap-switch.js" type="text/javascript"></script>
<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>
<script type="text/javascript">
    $('#sample_1').dataTable({
        "paging":   false,
        "ordering": false,
        "info":     false,
        "searching": false
    });
    
    <?php if(!empty($edit_data)) { ?>
        var q_countar = "<?=count($edit_data);?>";
    <?php }else{ ?>
        var q_countar = 0;
    <?php } ?>
    $(".addNewKpiRow").click(function(){
        q_countar++;
        var row_html = '<tr><td id="status"><i style="float: left;cursor: pointer;" class="fa fa-close ml-3 remove_kpi" data-id="" data-rel="checkboxOptionTable"></i></td><td id="status" style="text-align: center;"><input type="hidden" name="id[]" value="" ><div class="form-group" style="display:inline-flex;"><input type="checkbox" name="status['+q_countar+']" style="margin-top: 12px;" ></div></td><td id="status" style="text-align: center;"><div class="form-group" style="display:inline-flex;"><input type="checkbox" name="is_mobile_view['+q_countar+']" style="margin-top: 12px;" ></div></td><td><select class="form-control m-input" name="resource_id[]" onchange="functionChangeTag(this,'+q_countar+')" required ><option value="">Select Resource</option><?php if(!empty($resource_list)) {foreach ($resource_list as $rkey => $rrow) { ?><option value="<?=$rrow->location_id;?>" ><?=$rrow->location_name;?></option><?php }} ?></select></td><td><select class="form-control m-input" id="energy_tag_'+q_countar+'"  name="energy_tag[]" required ><option value="">Select Energy consumption Tag</option></select></td><td><select class="form-control m-input" id="wire_tag_'+q_countar+'" name="wire_tag[]" required ><option value="">Select Wire consumption Tag</option></select></td></tr>';
        $("#sample_1").append(row_html);
        $(".DynamicSelect2").select2();
    });
    $("#sample_1").on('click','.remove_kpi',function(){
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
            url: site_url+"admin/module/ModuleController/deleteWeldLabel",
            data: {id:id},
            success: function (data) {

            }
        });
    }
    function functionChangeTag(field,ids = '0'){
        var resource_id = $(field).val();
        var energyId = "#energy_tag_"+ids;
        var wireId = "#wire_tag_"+ids;
        if(resource_id) {
            $(energyId).empty();
            $(wireId).empty();
            $(energyId).append("<option value='' >Select Energy consumption Tag</option>");
            $(wireId).append("<option value='' >Select Wire consumption Tag</option>");
            $.ajax({
                type: 'GET',
                url: site_url+"admin/module/ModuleController/getConsumptionTag",
                data : {resource_id:resource_id},
                success: function (data){
                    $.each(JSON.parse(data), function(key, value) {
                        $(energyId).append("<option value="+ value.tag_id + " >" + value.tag_type+ "</option>");
                        $(wireId).append("<option value="+ value.tag_id + " >" + value.tag_type+ "</option>");
                    });
                }
            });
        }
    }
</script>