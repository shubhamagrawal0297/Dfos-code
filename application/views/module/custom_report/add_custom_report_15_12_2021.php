<?php 
$this->load->view("layout/header");
?>
<style type="text/css">
    table.dynamicTable > thead {
        border: 0;
        background: rgb(30,62,158) !important;
        color: white;
        vertical-align: middle;
    }
    table.dynamicTable thead th {
        /*border: 0;*/
        background: rgb(30,62,158) !important;
        color: white;
        vertical-align: middle;
    }
</style>
<div class="m-content">
    <h4 style="text-align: center;color: darkblue;"><?=(!empty($moduleData) ? $moduleData->module_name : '');?><div></h4>
    <!-- Mainform infra start -->
    <div class="row">
        <div class="col-md-12">
            <div class="m-portlet m-portlet--tab">
                <?php $this->load->view("layout/flash_messages"); ?>
                <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url('admin/module/ModuleController/addModuleCustomReport');?>">

                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                    <input type="hidden" name="module_id" value="<?=$module_id;?>">
                    <input type="hidden" name="id" value="<?=(!empty($reportedit) && $reportedit->id != '' ? $reportedit->id : '');?>" >
                    <div class="m-portlet__head">
                        <div class="m-portlet__head-caption">
                            <div class="m-portlet__head-title">
                                <span class="m-portlet__head-icon m--hide">
                                    <i class="la la-gear"></i>
                                </span>
                                <h3 class="m-portlet__head-text">
                                    Add Custom Report
                                </h3>
                            </div>
                        </div>
                    </div>
                    <div class="m-portlet__body">
                        <div class="col-md-12 row">
                            <div class="form-group col-md-12">
                                <label for="report_name">Report Name</label>
                                <input type="text" class="form-control m-input" name="report_name" value="<?=(!empty($reportedit) && $reportedit->report_name != '' ? $reportedit->report_name : '');?>" style="width:100%;" placeholder="Report Name" > 
                            </div>
                            <div class="form-group col-md-12">
                                <label class="m-checkbox m-checkbox--air m-checkbox--solid m-checkbox--state-success" style="margin-top:6px;">
                                    <input type="checkbox" name="plc_address" value="1" <?=(!empty($reportedit) && $reportedit->plc_address == '1' ? "checked" : '');?> >PLC Address<span></span>
                                </label>
                            </div>
                            <div class="form-group col-md-12">
                                <label for="resource_id">Resource Name</label>
                                <select class="form-control m-input m-select2" name="resource_id[]" id="resource_id" multiple >
                                    <option value="" >Select Resource</option>
                                    <?php if(!empty($resource_list)) : ?>
                                        <?php foreach ($resource_list as $rkey => $rrow) {
                                            $checkResourceMap = $this->ModuleModel->checkModuleMap($module_id,$rrow->location_id);
                                            $resourceIds = !empty($reportedit) ? explode(",",$reportedit->resource_id) : array();
                                            if(!empty($checkResourceMap) && $checkResourceMap != false){ ?>

                                                <option value="<?=$rrow->location_id;?>" <?=(!empty($resourceIds) && in_array($rrow->location_id,$resourceIds) ? 'selected' : '');?> ><?=$rrow->location_id;?> - <?=$rrow->location_name;?></option>
                                           <?php }
                                        } ?>
                                    <?php endif; ?>
                                </select>
                            </div>
                            <div class="form-group col-md-12">
                                <label for="tag_id">Select Filter Tag</label>
                                <select class="form-control m-input" name="tag_id" id="tag_id" >
                                    <option value="" >---Select Filter Tag---</option>
                                    <?php if(!empty($tagList)) : ?>
                                        <?php foreach ($tagList as $tag_key => $tag_row) : ?>
                                            <option value="<?=$tag_row->tag_id;?>" <?=(!empty($reportedit) && $reportedit->tag_id == $tag_row->tag_id ? 'selected' : '');?> ><?=$tag_row->tag_type;?></option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                            </div>
                            <div class="form-group col-md-12">
                                <label for="tag_name">Display Label</label>
                                <input type="text" class="form-control m-input" name="tag_name" value="<?=(!empty($reportedit) && $reportedit->tag_name != '' ? $reportedit->tag_name : '');?>" >
                            </div>
                        </div>
                        <div class="col-12 row">
                            <div class="col-12 mt-3 text-right" >
                                 <!-- <strong style="text-decoration: underline;cursor: pointer;" class="cloneTableRow" data-rel="checkboxOptionTable" >Add New Value</strong> -->
                                <button type="Submit" class="btn btn-success ">Submit</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- infat end -->
    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__body">
            <div id="questionListFilter" class="table-responsive">
                <div class="form-group">
                    <span class="btn btn-blueButton resetFilter">Reset</span>
                </div>
                <table id="sample_1" class="table table-bordered display nowrap" style="width:100%;">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Report Name</th>
                            <th>Resource Name</th>
                            <th>PLC Address</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($report_list)) : $i_counter = 0; ?>
                            <?php foreach ($report_list as $key => $row) : ?>
                                <?php 
                                    $location_name = "";
                                    $resourceIdsList = !empty($row->resource_id) ? explode(",",$row->resource_id) : array();
                                    if(!empty($resourceIdsList)){
                                        $tagList = $this->ModuleModel->getAnkTagListResourcesWise($resourceIdsList);
                                        $ji_count = 1;
                                        foreach ($resourceIdsList as $rkey => $r_row) {
                                            $resource_data = $this->Sitefunction->getIdWiseData("locations","location_id",$row->resource_id);
                                            if($ji_count == count($resourceIdsList)){
                                                $location_name .= $resource_data->location_name;
                                            }else{
                                                $location_name .= $resource_data->location_name.',';
                                            }
                                            $ji_count++;
                                        }
                                    }
                                    $i_counter++;
                                ?>
                                <tr>
                                    <td><?=$i_counter;?></td>
                                    <td><?=$row->report_name;?></td>
                                    <td><?=$location_name;?></td>
                                    <td><?=(!empty($row->plc_address) && $row->plc_address == '1' ? 'Yes':'No');?></td>
                                    <td>
                                        <a class="btn action_btn" href="<?=site_url();?>admin/module/custom/report/add/<?=$row->module_id;?>?report_id=<?=$row->id;?>"><i class="flaticon-edit-1"></i></a>
                                        <a class="btn action_btn" href="<?=site_url('admin/module/ModuleController/deleteReportIdWise');?>?report_id=<?=$row->id;?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o"></i></a>
                                        <a href="javascript:void(0)" class="btn action_btn" title="Add Tag Report">
                                            <i class="fa fa-file" data-toggle="modal" data-target="#addLimit-<?=$row->id?>"></i>
                                        </a>
                                        <div class="modal fade" id="addLimit-<?=$row->id?>" tabindex="-1" role="dialog" aria-hidden="true" data-rel="<?=$row->id?>">
                                            <div class="modal-dialog modal-lg">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">
                                                            <?=ucfirst($row->report_name)?> / Add Tag Label
                                                        </h5>
                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                            <span aria-hidden="true">
                                                            &times;
                                                            </span>
                                                        </button>
                                                    </div>
                                                    <form name="limitForm" method="post" action="<?=site_url('admin/module/ModuleController/addReportTagList');?>">

                                                        <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                                                        <?php 
                                                        // $tagList = $this->Sitefunction->getIdWiseDataAllData("ank_tags","resource_id",$row->resource_id);
                                                        $tagreportList = $this->Sitefunction->getIdWiseDataAllData("tbl_module_report_tag_list","report_id",$row->id); //echo "<pre>";print_r($alias_list); ?>
                                                        <input type="hidden" name="report_id" value="<?=$row->id;?>">
                                                        <div class="modal-body">
                                                            <table class="table-bordered display nowrap dynamicTable" id="table_<?=$row->id;?>" style="width:100%">
                                                                <thead>
                                                                    <tr>
                                                                        <th>Tag</th>
                                                                        <th>Display Name</th>
                                                                        <th>Action</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    <?php if(!empty($tagreportList)) {
                                                                        $j_icount = 0;
                                                                        foreach ($tagreportList as $a_key => $a_row) { $j_icount++; ?>
                                                                    <tr>
                                                                        <input type="hidden" name="id[<?=$a_key;?>]" value="<?=$a_row->id;?>">
                                                                        <td>
                                                                            <select class="form-control m-input" id="select_data_<?=$row->id;?>_<?=$j_icount;?>" name="tag_id[<?=$a_key;?>]">
                                                                                <option value="">Select Tag</option>
                                                                                <?php if(!empty($tagList)){
                                                                                    foreach ($tagList as $tk => $tv) { ?>
                                                                                        <option value="<?=$tv->tag_id;?>" <?=(!empty($a_row->tag_id) && $a_row->tag_id == $tv->tag_id ? 'selected' : '');?> ><?=$tv->tag_id;?> - <?=$tv->tag_type;?></option>
                                                                                        
                                                                                    <?php }
                                                                                }?>
                                                                            </select>
                                                                        </td>
                                                                        <td>
                                                                            <input type="text" class="form-control m-input" name="display_name[<?=$a_key;?>]" value="<?=(!empty($a_row->tag_name) ? $a_row->tag_name : '');?>" >
                                                                        </td>
                                                                        <td>
                                                                            <i style="float: left;cursor: pointer;" class="fa fa-close ml-3 removeLabel" onclick="functionRemoveLabel(this)" data-id="<?=$a_row->id;?>" data-rel="<?=$row->id;?>"></i>
                                                                        </td>
                                                                    </tr>
                                                                            
                                                                        <?php }
                                                                    }else{ ?>
                                                                    <tr>
                                                                        <td>
                                                                            <select class="form-control m-input" id="select_data_<?=$row->id;?>_1" name="tag_id[]">
                                                                                <option value="">Select Tag</option>
                                                                                <?php if(!empty($tagList)){
                                                                                    foreach ($tagList as $tk => $tv) { ?>
                                                                                        <option value="<?=$tv->tag_id;?>"><?=$tv->tag_id;?> - <?=$tv->tag_type;?></option>
                                                                                        
                                                                                    <?php }
                                                                                }?>
                                                                            </select>
                                                                        </td>
                                                                        <td>
                                                                            <input type="text" class="form-control m-input" name="display_name[]" >
                                                                        </td>
                                                                        <td>
                                                                            
                                                                        </td>
                                                                    </tr>
                                                                    <?php }?>
                                                                </tbody>
                                                            </table>
                                                            <div class="text-right"><strong style="text-decoration: underline;cursor: pointer;" class="addNewKpiRow" data-id="<?=$row->id;?>" data-rel="checkboxOptionTable" >Add New Value</strong></div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="Submit" class="btn btn-success">Submit</button>
                                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <!--end: Datatable -->
        </div>
    </div>

</div>


<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<script type="text/javascript" src="<?=site_url();?>assets/externaljscss/jquery/jquery.serializejson.min.js"> </script>

<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>
<script type="text/javascript">
    $("#resource_id").select2({
        placeholder:'Select Resource'
    });
    $('#sample_1').dataTable({
        dom: 'Bfrtip',
        order: [],
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}  //'excel'
        ],
        aoColumnDefs: [
            {
                bSortable: false,
                aTargets: [ -1 ]
            }
        ]
    });
    $(document).on('click', '.resetFilter', function(){
        $('#sample_1').DataTable().destroy();

        $("#sample_1").DataTable({
            dom: 'Bfrtip',
            order: [],
            buttons: [
                {extend: 'excel', text: 'Export to Excel'}  //'excel'
            ],
            aoColumnDefs: [
                {
                    bSortable: false,
                    aTargets: [ -1 ]
                }
            ]
        });
    });
</script>
<!-- end -->
<script type="text/javascript">
    var j_count = 0;
    $(".addNewKpiRow").click(function(){
        j_count++;
        var data_id = $(this).data("id");
        var table_id = "#table_"+data_id;
        var select_data = "#select_data_"+data_id+"_1 > option";
        var options = $(select_data).clone();
        var table_html = '<tr><td><select class="form-control m-input" id="selectedId_'+j_count+'" name="tag_id[]"></select></td><td><input type="text" class="form-control m-input" name="display_name[]" ></td><td><i style="float: left;cursor: pointer;" class="fa fa-close ml-3 removeLabel" onclick="functionRemoveLabel(this)" data-id="" data-rel="'+data_id+'"></i></td></tr>';
        $(table_id).append(table_html);
        $('#selectedId_'+j_count).append(options);
    });
    function functionRemoveLabel(fields){
        var data_id = $(fields).data("rel");
        var id = $(fields).attr("data-id");
        var table_id = "#table_"+data_id;
        if(typeof id !='undefined' && id != ''){
            var confirm_action = confirm("Are you sure to delete!");
            if (confirm_action == true) {
                $(fields).parent().parent().remove();
                deleteTagReport(id);
            }else{
                return false;
            }
        }else{
            $(fields).parent().parent().remove();
        }
    }
    function deleteTagReport(id){
        $.ajax({
            type: 'get',
            url: site_url+"admin/module/ModuleController/deleteTagReport",
            data: {id:id},
            success: function (data) {

            }
        });
    }
    $("#resource_id").on("change",function(){
        var resource_id = $(this).val();
        // alert(resource_id);
        functionGetResourceWiseTagList(resource_id);

    });
    function functionGetResourceWiseTagList(resource_id = 0){
        // console.log(resource_id);
        $.ajax({
            url : site_url+"admin/module/ModuleController/resourceWiseTagList",
            type : 'GET',
            data : {resource_id:resource_id},
            cache: false,
            timeout: 20000,
            success : function(data) { 
                $("#tag_id").find('option').remove();
                $("#tag_id").append($("<option></option>").attr("value",'').text("---Select Tag---"));              
                if(data && data !='' && data !='false'){
                    var data = JSON.parse(data);
                    $.each(data, function(key, value) {   
                        $("#tag_id").append($("<option></option>").attr("value",value.tag_id).text(value.tag_type)); 
                    });
                }
            },
            error : function(request,error)
            {
                $("#loading_ajax").hide();
                return;
            }
        });
        return false;
    }
</script>
