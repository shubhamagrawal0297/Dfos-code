<style type="text/css">
    #sample_22 tbody td{
        max-width: 750px !important; 
        min-width: 250px !important;
        white-space: normal;
    }
    #sample_22 thead th{
        max-width: 750px !important; 
        min-width: 250px !important;
        white-space: normal;
    }
    #sample_22 > thead {
        border: 0;
        background: rgb(30,62,158) !important;
        color: white;
        vertical-align: middle;
    }
    #sample_22 tbody td{
        max-width: 150px !important; 
        min-width: 150px !important;
        white-space: normal;
    }
    #sample_22 thead th{
        max-width: 150px !important; 
        min-width: 150px !important;
        white-space: normal;
    }
</style>
<form action="<?=site_url('admin/module/ModuleController/addConsumptionSetting');?>" method="post">
    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
    <input type="hidden" name="module_id" value="<?=$module_id;?>">
    <label>
        <strong>Module :</strong> <?=$module_data->module_name;?>
    </label>
    <div class="row">
        <div class="col-md-12 table-responsive">
            <table class="table table-bordered display nowrap" style="width:100%" id="sample_22">
                <thead>
                    <tr>
                        <th>Location</th>
                        <th>Counter Column-1</th>
                        <th>Counter Column-2</th>
                        <th>Counter Column-3</th>
                        <th>Counter Column-4</th>
                        <th>Counter Column-5</th>
                        <th>Counter Column-6</th>
                        <th>Boolean Column-7</th>
                        <th>Boolean Column-8</th>
                        <th>Boolean Column-9</th>
                        <th>Boolean Column-10</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($edit_data)) { ?>
                    <?php foreach ($edit_data as $key => $row) { 
                        $location_id = $row->location_id ?? 0;
                        $tag_list = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$location_id,"*",array("parameter_name"=>"counter","deleted_at"=>"0000-00-00 00:00:00"));
                        $boolean_list = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$location_id,"*",array("parameter_name"=>"boolean","deleted_at"=>"0000-00-00 00:00:00"));
                        $column1 = $this->SitefunctionIot->get_data_by_id("tbl_counsuption_location_taglist","location_id",$location_id,"",array("column_index"=>1),"","","","row");
                        $column2 = $this->SitefunctionIot->get_data_by_id("tbl_counsuption_location_taglist","location_id",$location_id,"",array("column_index"=>2),"","","","row");
                        $column3 = $this->SitefunctionIot->get_data_by_id("tbl_counsuption_location_taglist","location_id",$location_id,"",array("column_index"=>3),"","","","row");
                        $column4 = $this->SitefunctionIot->get_data_by_id("tbl_counsuption_location_taglist","location_id",$location_id,"",array("column_index"=>4),"","","","row");
                        $column5 = $this->SitefunctionIot->get_data_by_id("tbl_counsuption_location_taglist","location_id",$location_id,"",array("column_index"=>5),"","","","row");
                        $column6 = $this->SitefunctionIot->get_data_by_id("tbl_counsuption_location_taglist","location_id",$location_id,"",array("column_index"=>6),"","","","row");
                        $column7 = $this->SitefunctionIot->get_data_by_id("tbl_counsuption_location_taglist","location_id",$location_id,"",array("column_index"=>7),"","","","row");
                        $column8 = $this->SitefunctionIot->get_data_by_id("tbl_counsuption_location_taglist","location_id",$location_id,"",array("column_index"=>8),"","","","row");
                        $column9 = $this->SitefunctionIot->get_data_by_id("tbl_counsuption_location_taglist","location_id",$location_id,"",array("column_index"=>9),"","","","row");
                        $column10 = $this->SitefunctionIot->get_data_by_id("tbl_counsuption_location_taglist","location_id",$location_id,"",array("column_index"=>10),"","","","row");
                        ?>
                    <tr>
                        <td>
                            <select class="form-control m-input" onchange="functionGetTag(this,<?=$key;?>)" name="location_id[]" required >
                                <option value="">Select Tag</option>
                                <?php if(!empty($location_list)) : ?>
                                    <?php foreach ($location_list as $lk => $lr) : ?>
                                        <option value="<?=$lr->location_id;?>" <?=$lr->location_id == $location_id ? 'selected' : '';?> ><?=$lr->location_id;?> - <?=$lr->location_name;?> </option>
                                    <?php endforeach; ?>
                                <?php endif;?>
                            </select>
                        </td>
                        <td>
                            <select class="form-control m-input" id="tag1_counter_<?=$key;?>" name="tag_id1[]" required >
                                <option value="">Select Tag</option>
                                <?php if(!empty($tag_list)) : ?>
                                    <?php foreach ($tag_list as $tkey => $trow) : ?>
                                        <option value="<?=$trow->tag_id;?>" <?=!empty($column1) && $column1->tag_id == $trow->tag_id ? 'selected' : '';?> ><?=$trow->tag_type;?></option>
                                    <?php endforeach; ?>
                                <?php endif;?>
                            </select>
                        </td>
                        <td>
                            <select class="form-control m-input" id="tag2_counter_<?=$key;?>" name="tag_id2[]" >
                                <option value="">Select Tag</option>
                                <?php if(!empty($tag_list)) : ?>
                                    <?php foreach ($tag_list as $tkey => $trow) : ?>
                                        <option value="<?=$trow->tag_id;?>" <?=!empty($column2) && $column2->tag_id == $trow->tag_id ? 'selected' : '';?> ><?=$trow->tag_type;?></option>
                                    <?php endforeach; ?>
                                <?php endif;?>
                            </select>
                        </td>
                        <td>
                            <select class="form-control m-input" id="tag3_counter_<?=$key;?>" name="tag_id3[]" >
                                <option value="">Select Tag</option>
                                <?php if(!empty($tag_list)) : ?>
                                    <?php foreach ($tag_list as $tkey => $trow) : ?>
                                        <option value="<?=$trow->tag_id;?>" <?=!empty($column3) && $column3->tag_id == $trow->tag_id ? 'selected' : '';?> ><?=$trow->tag_type;?></option>
                                    <?php endforeach; ?>
                                <?php endif;?>
                            </select>
                        </td>
                        <td>
                            <select class="form-control m-input" id="tag4_counter_<?=$key;?>" name="tag_id4[]" >
                                <option value="">Select Tag</option>
                                <?php if(!empty($tag_list)) : ?>
                                    <?php foreach ($tag_list as $tkey => $trow) : ?>
                                        <option value="<?=$trow->tag_id;?>" <?=!empty($column4) && $column4->tag_id == $trow->tag_id ? 'selected' : '';?> ><?=$trow->tag_type;?></option>
                                    <?php endforeach; ?>
                                <?php endif;?>
                            </select>
                        </td>
                        <td>
                            <select class="form-control m-input" id="tag5_counter_<?=$key;?>" name="tag_id5[]" >
                                <option value="">Select Tag</option>
                                <?php if(!empty($tag_list)) : ?>
                                    <?php foreach ($tag_list as $tkey => $trow) : ?>
                                        <option value="<?=$trow->tag_id;?>" <?=!empty($column5) && $column5->tag_id == $trow->tag_id ? 'selected' : '';?> ><?=$trow->tag_type;?></option>
                                    <?php endforeach; ?>
                                <?php endif;?>
                            </select>
                        </td>
                        <td>
                            <select class="form-control m-input" id="tag6_counter_<?=$key;?>" name="tag_id6[]" >
                                <option value="">Select Tag</option>
                                <?php if(!empty($tag_list)) : ?>
                                    <?php foreach ($tag_list as $tkey => $trow) : ?>
                                        <option value="<?=$trow->tag_id;?>" <?=!empty($column6) && $column6->tag_id == $trow->tag_id ? 'selected' : '';?> ><?=$trow->tag_type;?></option>
                                    <?php endforeach; ?>
                                <?php endif;?>
                            </select>
                        </td>
                        <td>
                            <select class="form-control m-input" id="tag7_counter_<?=$key;?>" name="tag_id7[]" >
                                <option value="">Select Tag</option>
                                <?php if(!empty($boolean_list)) : ?>
                                    <?php foreach ($boolean_list as $tkey => $trow) : ?>
                                        <option value="<?=$trow->tag_id;?>" <?=!empty($column7) && $column7->tag_id == $trow->tag_id ? 'selected' : '';?> ><?=$trow->tag_type;?></option>
                                    <?php endforeach; ?>
                                <?php endif;?>
                            </select>
                        </td>
                        <td>
                            <select class="form-control m-input" id="tag8_counter_<?=$key;?>" name="tag_id8[]" >
                                <option value="">Select Tag</option>
                                <?php if(!empty($boolean_list)) : ?>
                                    <?php foreach ($boolean_list as $tkey => $trow) : ?>
                                        <option value="<?=$trow->tag_id;?>" <?=!empty($column8) && $column8->tag_id == $trow->tag_id ? 'selected' : '';?> ><?=$trow->tag_type;?></option>
                                    <?php endforeach; ?>
                                <?php endif;?>
                            </select>
                        </td>
                        <td>
                            <select class="form-control m-input" id="tag9_counter_<?=$key;?>" name="tag_id9[]" >
                                <option value="">Select Tag</option>
                                <?php if(!empty($boolean_list)) : ?>
                                    <?php foreach ($boolean_list as $tkey => $trow) : ?>
                                        <option value="<?=$trow->tag_id;?>" <?=!empty($column9) && $column9->tag_id == $trow->tag_id ? 'selected' : '';?> ><?=$trow->tag_type;?></option>
                                    <?php endforeach; ?>
                                <?php endif;?>
                            </select>
                        </td>
                        <td>
                            <select class="form-control m-input" id="tag10_counter_<?=$key;?>" name="tag_id10[]" >
                                <option value="">Select Tag</option>
                                <?php if(!empty($boolean_list)) : ?>
                                    <?php foreach ($boolean_list as $tkey => $trow) : ?>
                                        <option value="<?=$trow->tag_id;?>" <?=!empty($column10) && $column10->tag_id == $trow->tag_id ? 'selected' : '';?> ><?=$trow->tag_type;?></option>
                                    <?php endforeach; ?>
                                <?php endif;?>
                            </select>
                        </td>
                        <td>
                            <i style="float: left;cursor: pointer;" class="fa fa-close ml-3 unitkpideleterow" data-id="<?=$row->id;?>" data-rel="checkboxOptionTable"></i>
                        </td>
                    </tr>
                    <?php } 
                } ?>
                </tbody>
            </table>
        </div>
        <div class="col-md-12  group-btn" style="text-align: right;margin-top: 15px;">
            <strong style="text-decoration: underline;cursor: pointer;" class="addNewRow" data-rel="checkboxOptionTable" >Add New Value</strong>
            <button type="Submit" class="btn btn-success">Submit</button>
        </div>
    </div>
</form>

<script type="text/javascript">
    $('#sample_22').dataTable({
        "paging":   false,
        "ordering": false,
        "info":     false,
        "searching": false
    });
    var i = "<?=!empty($edit_data) && count($edit_data) > 0 ? count($edit_data) : 1;?>";
    $(".addNewRow").on("click", function(){
        // alert("added New row function......");
        i++;
        var htmlRowData = '<tr><td><select class="form-control m-input" onchange="functionGetTag(this,'+i+')"  name="location_id[]" required ><option value="">Select Tag</option><?php if(!empty($location_list)) : ?><?php foreach ($location_list as $lk => $lr) : ?><option value="<?=$lr->location_id;?>" ><?=$lr->location_id;?> - <?=$lr->location_name;?></option><?php endforeach; ?><?php endif;?></select></td><td><select class="form-control m-input" id="tag1_counter_'+i+'" name="tag_id1[]" required ><option value="">Select Tag</option></select></td><td><select class="form-control m-input" id="tag2_counter_'+i+'" name="tag_id2[]" ><option value="">Select Tag</option></select></td><td><select class="form-control m-input" id="tag3_counter_'+i+'" name="tag_id3[]" ><option value="">Select Tag</option></select></td><td><select class="form-control m-input" id="tag4_counter_'+i+'" name="tag_id4[]" ><option value="">Select Tag</option></select></td><td><select class="form-control m-input" id="tag5_counter_'+i+'" name="tag_id5[]" ><option value="">Select Tag</option></select></td><td><select class="form-control m-input" id="tag6_counter_'+i+'" name="tag_id6[]" ><option value="">Select Tag</option></select></td><td><select class="form-control m-input" id="tag7_counter_'+i+'" name="tag_id7[]" ><option value="">Select Tag</option></select></td><td><select class="form-control m-input" id="tag8_counter_'+i+'" name="tag_id8[]" ><option value="">Select Tag</option></select></td><td><select class="form-control m-input" id="tag9_counter_'+i+'" name="tag_id9[]" ><option value="">Select Tag</option></select></td><td><select class="form-control m-input" id="tag10_counter_'+i+'" name="tag_id10[]" ><option value="">Select Tag</option></select></td><td><i style="float: left;cursor: pointer;" class="fa fa-close ml-3 unitkpideleterow" data-id="" data-rel="checkboxOptionTable"></i></td></tr>';
        $("#sample_22").append(htmlRowData);
        $(".DynamicSelect2").select2();
    });
    $("#sample_22").on('click','.unitkpideleterow',function(){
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
            url: site_url+"admin/module/ModuleController/delete_setting",
            data: {id:id},
            success: function (data) {

            }
        });
    }
    function functionGetTag(obj,index_id){
        var tagid1 = "#tag1_counter_"+index_id;
        var tagid2 = "#tag2_counter_"+index_id;
        var tagid3 = "#tag3_counter_"+index_id;
        var tagid4 = "#tag4_counter_"+index_id;
        var tagid5 = "#tag5_counter_"+index_id;
        var tagid6 = "#tag6_counter_"+index_id;
        var tagid7 = "#tag7_counter_"+index_id;
        var tagid8 = "#tag8_counter_"+index_id;
        var tagid9 = "#tag9_counter_"+index_id;
        var tagid10 = "#tag10_counter_"+index_id;

        var location_id = $(obj).find("option:selected").val();
        if(location_id){
            $(tagid1).empty();$(tagid2).empty();$(tagid3).empty();$(tagid4).empty();$(tagid5).empty();$(tagid6).empty();$(tagid7).empty();$(tagid8).empty();$(tagid9).empty();$(tagid10).empty();
            $.ajax({
                type: 'get',
                url: site_url+"admin/module/ModuleController/get_tag_data",
                data: {location_id:location_id},
                success: function (response) {
                    var data_option = JSON.parse(response);
                    $(tagid1).append(data_option.counter_option);
                    $(tagid2).append(data_option.counter_option);
                    $(tagid3).append(data_option.counter_option);
                    $(tagid4).append(data_option.counter_option);
                    $(tagid5).append(data_option.counter_option);
                    $(tagid6).append(data_option.counter_option);
                    $(tagid7).append(data_option.boolean_option);
                    $(tagid8).append(data_option.boolean_option);
                    $(tagid9).append(data_option.boolean_option);
                    $(tagid10).append(data_option.boolean_option);
                }
            });
        }
        
    }
</script>