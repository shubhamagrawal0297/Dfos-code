<?php 
    $default_date = !empty($active_date) ? date("Y-m-d",strtotime($active_date)) : date('Y-m-d'); 
?>
<style type="text/css">
    #sample_2 tbody td{
        max-width: 750px !important; 
        min-width: 100px !important;
        white-space: normal;
    }
    #sample_2 thead th{
        max-width: 750px !important; 
        min-width: 100px !important;
        white-space: normal;
    }
</style>
<form action="<?=site_url('admin/reason_master/ReasonMasterController/hourly_downtime_insert');?>" method="post">
    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
    <input type="hidden" name="default_date" value="<?=$default_date;?>">
    <input type="hidden" name="hour_id" value="<?=$hour_id;?>">
    <input type="hidden" name="shift_id" value="<?=$shift_id;?>">
    <input type="hidden" name="resource_id" value="<?=$resource_id;?>">
    <input type="hidden" name="downtime_count" id="downtime_count" value="<?=!empty($total_downtime) ? $total_downtime : 0;?>" >
    <label>
        <!-- <strong><?=($reason_type == 'rejection' ? 'Uptime Id' : 'Downtime Id');?> :</strong> <?=$uptimeid;?> -->
        <strong>DATE :</strong> <?=$default_date;?>
        <strong> | Total Downtime : </strong><span style="font-size:16px;"><strong><?=!empty($total_downtime) ? $total_downtime : 0;?></strong></span>
    </label>
    <div class="row">
        <div class="col-md-12 table-responsive">
            <table class="table table-bordered display nowrap" style="width:100%" id="sample_2">
                <thead>
                    <tr>
                        <th>Downtime Min</th>
                        <th>Downtime Reason</th>
                        <th>Station Master</th>
                        <th>Remark</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($dataList)) { ?>
                    <?php foreach ($dataList as $key => $row) { ?>
                    <tr>
                        <td>
                            <input type="hidden" name="id[]" value="<?=$row->id;?>">
                            <input type="hidden" class="form-control m-input" value="<?=(!empty($row->total_downtime) ? $row->total_downtime : 0);?>" name="total_downtime[]" readonly >
                            <input type="number" class="form-control m-input" value="<?=(!empty($row->downtime_minutes) ? $row->downtime_minutes : 0);?>" min="0" name="downtime_minutes[]" required >
                        </td>
                        <td>
                            <select class="form-control m-input" name="rejection_id[]" required >
                                <option value="">Select Reason</option>
                                <?php if(!empty($rejection_list)) : ?>
                                    <?php foreach ($rejection_list as $rkey => $rvalue) : ?>
                                        <option value="<?=$rvalue->id;?>" <?=(!empty($row->rejection_id) && $row->rejection_id == $rvalue->id ? 'selected' : '');?> ><?=$rvalue->reason;?></option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                                <option value="123456" <?=(!empty($row->rejection_id) && $row->rejection_id == 123456 ? 'selected' : '');?> >Planned Downtime</option>
                                <option value="123457"  <?=(!empty($row->rejection_id) && $row->rejection_id == 123457 ? 'selected' : '');?> >Preventive Maintenance</option>
                                <option value="123458"  <?=(!empty($row->rejection_id) && $row->rejection_id == 123458 ? 'selected' : '');?> >Tool Preventive Maintenance</option>
                                <option value="123459"  <?=(!empty($row->rejection_id) && $row->rejection_id == 123459 ? 'selected' : '');?> >Other Downtime No Plan</option>
                            </select>
                        </td>
                        <td>
                            <select class="form-control m-input" name="station_master_id[]" >
                                <option value="">Select Station Master</option>
                                <?php if(!empty($station_master_list)) : ?>
                                    <?php foreach ($station_master_list as $mkey => $mvalue) : ?>
                                        <option value="<?=$mvalue->id;?>" <?=(!empty($row->station_master_id) && $row->station_master_id == $mvalue->id ? 'selected' : '');?> ><?=$mvalue->master_name;?></option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </td>
                        <td>
                            <input type="text" class="form-control m-input" value="<?=(!empty($row->remark) ? $row->remark : "");?>" name="remark[]" required >
                        </td>
                        <td>
                            <i style="float: left;cursor: pointer;" class="fa fa-close ml-3 remove_kpi" data-id="<?=$row->id;?>" data-rel="checkboxOptionTable"></i>
                        </td>
                    </tr>
                    <?php } ?>
                    <?php }else { ?>
                    <tr>
                        <td>
                            <input type="hidden" name="id[]" value="">
                            <input type="hidden" class="form-control m-input" value="<?=!empty($total_downtime) ? $total_downtime : 0;?>" name="total_downtime[]" readonly >
                            <input type="number" class="form-control m-input" value="0" min="0" name="downtime_minutes[]" required >
                        </td>
                        <td>
                            <select class="form-control m-input" name="rejection_id[]" required >
                                <option value="">Select Reason</option>
                                <?php if(!empty($rejection_list)) : ?>
                                    <?php foreach ($rejection_list as $rkey => $rvalue) : ?>
                                        <option value="<?=$rvalue->id;?>"><?=$rvalue->reason;?></option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                                <option value="123456">Planned Downtime</option>
                                <option value="123457">Preventive Maintenance</option>
                                <option value="123458">Tool Preventive Maintenance</option>
                                <option value="123459">Other Downtime No Plan</option>
                            </select>
                        </td>
                        <td>
                            <select class="form-control m-input" name="station_master_id[]" >
                                <option value="">Select Station Master</option>
                                <?php if(!empty($station_master_list)) : ?>
                                    <?php foreach ($station_master_list as $mkey => $mvalue) : ?>
                                        <option value="<?=$mvalue->id;?>" ><?=$mvalue->master_name;?></option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </td>
                        <td>
                            <input type="text" class="form-control m-input" value="<?=(!empty($row->remark) ? $row->remark : "");?>" name="remark[]" required >
                        </td>
                        <td>
                            <i style="float: left;cursor: pointer;" class="fa fa-close ml-3 remove_kpi" data-id="" data-rel="checkboxOptionTable"></i>
                        </td>
                    </tr>
                    <?php } ?>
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
    $('#sample_2').dataTable({
        "paging":   false,
        "ordering": false,
        "info":     false,
        "searching": false
    });
    <?php if(!empty($dataList)) { ?>
        var q_countar = "<?=count($dataList);?>";
    <?php }else{ ?>
        var q_countar = 1;
    <?php } ?>
    var time_start = 'time_start';
    var time_end = 'time_end';
    $(".addNewRow").click(function(){
        q_countar++;
        var row_html = '<tr><td><input type="hidden" name="id[]" value=""><input type="hidden" class="form-control m-input" value="<?=!empty($total_downtime) ? $total_downtime : 0;?>" name="total_downtime[]" readonly ><input type="number" class="form-control m-input" value="0" name="downtime_minutes[]" min="0" required ></td><td><select class="form-control m-input" name="rejection_id[]" required ><option value="">Select Reason</option><?php if(!empty($rejection_list)) : ?><?php foreach ($rejection_list as $rkey => $rvalue) : ?><option value="<?=$rvalue->id;?>"><?=$rvalue->reason;?></option><?php endforeach; ?><?php endif; ?><option value="123456">Planned Downtime</option><option value="123457">Preventive Maintenance</option><option value="123458">Tool Preventive Maintenance</option><option value="123459">Other Downtime No Plan</option></select></td><td><select class="form-control m-input" name="station_master_id[]" ><option value="">Select Station Master</option><?php if(!empty($station_master_list)) : ?><?php foreach ($station_master_list as $mkey => $mvalue) : ?><option value="<?=$mvalue->id;?>" ><?=$mvalue->master_name;?></option><?php endforeach; ?><?php endif; ?></select></td><td><input type="text" class="form-control m-input" value="<?=(!empty($row->remark) ? $row->remark : "");?>" name="remark[]" required ></td><td id="status"><i style="float: left;cursor: pointer;" class="fa fa-close ml-3 remove_kpi" data-id="" data-rel="checkboxOptionTable"></i></td></tr>';
        // 
        $("#sample_2").append(row_html);
        $("input[type='number']").bind("input", function() {
            var total_usedtime = 0;
            $("input[name='downtime_minutes[]']").each(function () {
                var downtimeN = parseInt($(this).val());
                total_usedtime = total_usedtime + downtimeN;
            });
            var total_downtime = $("#downtime_count").val();
            var change_number = $(this).val();
            if(total_downtime < total_usedtime){
                alert("DownTime Sum Must Be Equal Or Less Than Total DownTime!");
                $(this).val(0);
                return false;
            }else{
                return true;
            }
        });
    });
   $("input[type='number']").bind("input", function() {

        var total_usedtime = 0;
        $("input[name='downtime_minutes[]']").each(function () {
            var downtimeN = parseInt($(this).val());
            total_usedtime = total_usedtime + downtimeN;
        });
        console.log("total usedtime = "+total_usedtime);
        var total_downtime = $("#downtime_count").val();
        var change_number = $(this).val();
        console.log(change_number);
        if(total_downtime < total_usedtime){
            alert("DownTime Sum Must Be Equal Or Less Than Total DownTime!");
            $(this).val(0);
            return false;
        }else{
            return true;
        }
    });
    $("#sample_2").on('click','.remove_kpi',function(){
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
            url: site_url+"admin/reason_master/ReasonMasterController/delete_hourly_reason_new",
            data: {id:id},
            success: function (data) {

            }
        });
    }
</script>