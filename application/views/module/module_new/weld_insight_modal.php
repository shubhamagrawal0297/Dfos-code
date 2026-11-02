<style type="text/css">
    #sample_weld tbody td{
        max-width: 750px !important; 
        min-width: 130px !important;
        white-space: normal;
    }
    #sample_weld thead th{
        max-width: 750px !important; 
        min-width: 130px !important;
        white-space: normal;
    }
    #sample_weld tbody td#status{
        max-width: 50px !important; 
        min-width: 40px !important;
        white-space: normal;
    }
    #sample_weld thead th#status{
        max-width: 50px !important; 
        min-width: 40px !important;
        white-space: normal;
    }
    #sample_weld > thead {
        border: 0;
        background: rgb(30,62,158) !important;
        color: white;
        vertical-align: middle;
    }
</style>
<form action="<?=site_url('admin/weld_insight/WeldInsightController/addResourcesData');?>" method="post">
    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
    <input type="hidden" name="module_id" value="<?=$module_id;?>">
    <input type="hidden" name="graph_id" value="<?=$graph_id;?>">
    <label>
        <strong>Module :</strong> <?=$module->module_name;?>
    </label>
   <!--  <div class="row">
        <div class="col-md-12">
            <div class="form-group m-form__group">
                <label class="form-label" style="margin-right:15px;">Weld Insight Graph Title :</label>
                <input type="text" name="graph_title" value="" >
            </div>
        </div>
    </div> -->
    <div class="row">
        <div class="col-md-12 table-responsive">
            <table class="table table-bordered display nowrap" style="width:100%" id="sample_weld">
                <thead>
                    <tr>
                        <th>Resource</th>
                        <th>Tag</th>
                        <th id="status">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($edit_data)) { ?>
                    <?php foreach ($edit_data as $key => $row) { 
                        $tag_list = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$row->resource_id,"*",array("deleted_at"=>"0000-00-00 00:00:00"));
                    ?>
                    <tr>
                        <td>
                            <input type="hidden" name="id[]" value="<?=$row->id;?>" >
                            <select class="form-control m-input" name="resource_id[]" onchange="functionUpdateTagList(this,0)" required >
                                <option value="" >Select Resouce</option>
                                <?php if(!empty($resources)) : ?>
                                    <?php foreach ($resources as $rkey => $rvalue) : ?>
                                        <option value="<?=$rvalue->location_id;?>" <?=$row->resource_id == $rvalue->location_id ? 'selected' : ''; ?> ><?=$rvalue->location_name;?></option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </td>
                        <td id="status">
                            <select class="form-control m-input" name="tag_id[]" id="tag_id_0" required>
                                <option value="">Select Tag</option>
                                <?php if(!empty($tag_list)) : ?>
                                    <?php foreach ($tag_list as $tkey => $tvalue) : ?>
                                        <option value="<?=$tvalue->tag_id;?>" <?=$row->tag_id == $tvalue->tag_id ? 'selected' : ''; ?> ><?=$tvalue->tag_type;?></option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </td>
                        <td id="status">
                            <i style="float: left;cursor: pointer;" class="fa fa-close ml-3 remove_kpi" data-id="<?=$row->id;?>" data-rel="checkboxOptionTable"></i>
                        </td>
                    </tr>
                    <?php } ?>
                    <?php }else { ?>
                    <tr>
                        <td>
                            <input type="hidden" name="id[]" value="" >
                            <select class="form-control m-input" name="resource_id[]" onchange="functionUpdateTagList(this,0)" required >
                                <option value="" >Select Resouce</option>
                                <?php if(!empty($resources)) : ?>
                                    <?php foreach ($resources as $rkey => $rvalue) : ?>
                                        <option value="<?=$rvalue->location_id;?>" ><?=$rvalue->location_name;?></option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </td>
                        <td id="status">
                            <select class="form-control m-input" name="tag_id[]" id="tag_id_0" required>
                                <option value="">Select Tag</option>
                            </select>
                        </td>
                        <td id="status">
                            <i style="float: left;cursor: pointer;" class="fa fa-close ml-3 remove_kpi" data-id="" data-rel="checkboxOptionTable"></i>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
        <div class="col-md-12  group-btn" style="text-align: right;margin-top: 15px;">
            <strong style="text-decoration: underline;cursor: pointer;" class="addNewRow" data-rel="checkboxOptionTable" >Add New Value</strong>
            <button type="submit" class="btn btn-success">Submit</button>
        </div>
    </div>
</form>

<script type="text/javascript">
    $('#sample_weld').dataTable({
        "paging":   false,
        "ordering": false,
        "info":     false,
        "searching": false
    });
    <?php if(!empty($edit_list)) { ?>
        var q_countar = "<?=count($edit_list);?>";
    <?php }else{ ?>
        var q_countar = 0;
    <?php } ?>
    $(".addNewRow").click(function(){
        q_countar++;

        var row_html = '<tr><td><input type="hidden" name="id[]" value="" ><select class="form-control m-input" name="resource_id[]" onchange="functionUpdateTagList(this,'+q_countar+')" required ><option value="" >Select Resouce</option><?php if(!empty($resources)) : ?><?php foreach ($resources as $rkey => $rvalue) : ?><option value="<?=$rvalue->location_id;?>" ><?=$rvalue->location_name;?></option><?php endforeach; ?><?php endif; ?></select></td><td id="status"><select class="form-control m-input" name="tag_id[]" id="tag_id_'+q_countar+'" required><option value="">Select Tag</option></select></td><td id="status"><i style="float: left;cursor: pointer;" class="fa fa-close ml-3 remove_kpi" data-id="" data-rel="checkboxOptionTable"></i></td></tr>';
        $("#sample_weld").append(row_html);
    });
    $("#sample_weld").on('click','.remove_kpi',function(){
        var id = $(this).attr("data-id");
        if(typeof id !='undefined' && id != ''){
            var confirm_action = confirm("Are you sure to delete!");
            if (confirm_action == true) {
                $(this).parent().parent().remove();
                delete_report(id);
            }else{
                return false;
            }
        }else{
            $(this).parent().parent().remove();
        }
    });
    function delete_report(id){
        $.ajax({
            type: 'get',
            url: site_url+"admin/weld_insight/WeldInsightController/resource_data",
            data: {id:id},
            success: function (data) {

            }
        });
    }
    function functionUpdateTagList(field,ids){
        var resource_id = $(field).val();
        var tagids = "#tag_id_"+ids;
        $.ajax({
            url : site_url+"admin/weld_insight/WeldInsightController/getResourceTagList",
            type : 'GET',
            data : {resource_id:resource_id},
            cache: false,
            timeout: 20000,
            success : function(data) { 
                $(tagids).find('option').remove();
                $(tagids).append($("<option></option>").attr("value",'').text("Select Tag"));              
                if(data && data !='' && data !='false'){
                    var data = JSON.parse(data);
                    $.each(data, function(key, value) {   
                        $(tagids).append($("<option></option>").attr("value",value.tag_id).text(value.tag_type)); 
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