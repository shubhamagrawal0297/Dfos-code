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

    /*sampleone_2*/
    #sampleone_2 > thead, #sampleone_3 > thead, #sampleone_4 > thead, #sampleone_5 > thead{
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
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <h3 class="m-portlet__head-text">
                        <?=(!empty($moduleData) ? $moduleData->module_name : '');?> / <?=(!empty($resource_list) ? $resource_list->location_name : '');?> / Boolean  Tag Color Definition
                    </h3>
                </div>
            </div>
          
        </div>
        <div class="m-portlet__body">
            <?php $this->load->view("layout/flash_messages"); ?>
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
    $('#sample_new_1').dataTable({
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
    $(document).ready(function(){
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
    function deleteBooleanTag(id){
        $.ajax({
            type: 'GET',
            url: site_url+"admin/module/ModuleController/deleteAnkTagboolean",
            data: {id:id},
            success: function (data) {

            }
        });
    }
</script>