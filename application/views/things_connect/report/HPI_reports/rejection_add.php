<?php 
    $mintime = !empty($dashboard_data) ? date("H:i:s a",strtotime($dashboard_data->start_at)) : '00:00:00'; 
    $maxtime = !empty($dashboard_data) ? date("H:i:s a",strtotime($dashboard_data->end_at)) : '00:00:00'; 
    $default_date = !empty($dashboard_data) ? date("Y-m-d",strtotime($dashboard_data->start_at)) : date('Y-m-d'); 

    // @Nilesh@21012025##-dynamic columns name header
    $cl_sku = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"sku");
    $cl_rejection_quantity = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"rejection_quantity");
    $cl_rejection_weight = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"rejection_weight");
    $cl_rejection_reason = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"rejection_reason");
    $cl_station_master = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"station_master");
    $cl_remark = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"remark");
    $cl_action = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"action");
    // end

?>
<style type="text/css">
    #sample_2 tbody td{
        max-width: 750px !important; 
        min-width: 150px !important;
        white-space: normal;
    }
    #sample_2 thead th{
        max-width: 750px !important; 
        min-width: 150px !important;
        white-space: normal;
    }
    @media (min-width: 992px){
        .modal-lg {
            max-width: 1150px !important;
        }
    }
    #sample_2 th:nth-child(4),
    #sample_2 td:nth-child(4) {
        width: 200px;
    }

</style>
<form id="rejectionForm"  action="<?=site_url('admin/things_connect/ThingsConnectReportController/rejectionStore');?>" method="post">
    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
    <input type="hidden" name="resource_id" value="<?=$resource_id;?>">
    <input type="hidden" name="reason_date" value="<?=$reason_date;?>">
    <input type="hidden" name="hours_start" value="<?=$hours_start;?>">
    <input type="hidden" name="hours_end" value="<?=$hours_end;?>">
    <input type="hidden" name="fromdate" value="<?=$reason_date;?>">
    <input type="hidden" name="machine_ids" value="<?=$machine_ids;?>">
    <input type="hidden" name="downtime_count" id="downtime_count" value="<?=!empty($total_downtime) ? $total_downtime : 0;?>" >
    <input type="hidden" name="filterFrom" value="<?=$filterFrom;?>">
    <input type="hidden" name="filterTo" value="<?=$filterTo;?>">
    <input type="hidden" name="report_type" value="<?=$report_type;?>">
    <label>
        <strong>Reason Date :</strong> <?=$reason_date;?>
        <strong> | Reason Hour :</strong> <?=$hours_start;?> - <?=$hours_end;?>
        <strong> | Total Production :</strong><span style="font-size:16px;"><strong> <?=!empty($total_downtime) ? $total_downtime : 0;?></strong></span>
    </label>
    <div class="row">
        <div class="col-md-12 table-responsive">
            <table class="table  table-bordered display nowrap" style="width:100%" id="sample_2">
                <thead>
                    <tr>
                    <?php if($cl_sku->is_display): ?>
                        <th><?=$cl_sku->columnName;?></th>
                    <?php endif;?>
                    <?php if($cl_rejection_quantity->is_display): ?>
                        <th><?=$cl_rejection_quantity->columnName;?></th>
                    <?php endif;?>
                    <?php if($cl_rejection_weight->is_display): ?>
                        <th><?=$cl_rejection_weight->columnName;?></th>
                    <?php endif;?>
                    <?php if($cl_rejection_reason->is_display): ?>
                        <th><?=$cl_rejection_reason->columnName;?></th>
                    <?php endif;?>
                    <?php if($cl_station_master->is_display): ?>
                        <th><?=$cl_station_master->columnName;?></th>
                    <?php endif;?>
                    <?php if($cl_remark->is_display): ?>
                        <th><?=$cl_remark->columnName;?></th>
                    <?php endif;?>
                    <?php if($cl_action->is_display): ?>
                        <th><?=$cl_action->columnName;?></th>
                    <?php endif;?>
                        <!-- <th>SKU</th>
                        <th>Rejection Quantity</th>
                        <th>Rejection Weight(In Gram)</th>
                        <th>Rejection Reason</th>
                        <th>Station Master</th>
                        <th>Remark</th>
                        <th>Action</th> -->
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($dataList)) { ?>
                    <?php foreach ($dataList as $key => $row) { ?>
                    <tr>
                        <?php if($cl_sku->is_display): ?>
                            <td>
                                <input type="hidden" name="id[]" value="<?=$row->id;?>">
                                <select class="form-control m-input" name="model_id[]" id="selectedModel_1" required >
                                    <option value="">Select Model</option>
                                    <?php if(!empty($model_list)) : ?>
                                        <?php foreach ($model_list as $mkey => $mvalue) : ?>
                                            <option value="<?=$mvalue->mould_id;?>" <?=(!empty($row->model_id) && $row->model_id == $mvalue->mould_id ? 'selected' : '');?> rel="<?=$mvalue->cavity_weight;?>" ><?=$mvalue->mould_name;?></option>
                                        <?php endforeach; ?>
                                    <?php endif;?>
                                </select>
                            </td>
                        <?php endif;?>
                        <?php if($cl_rejection_quantity->is_display): ?>
                            <td>
                                <input type="number" class="form-control m-input" value="<?=(!empty($row->rejection_quantity) ? $row->rejection_quantity : 0);?>" onchange="functionRejectionValue(this,<?=$key+1?>)" name="rejection_quantity[]" min="0" required >
                            </td>
                        <?php endif;?>
                        <?php if($cl_rejection_weight->is_display): ?>
                            <td>
                                <input type="number" class="form-control m-input"  value="<?=(!empty($row->rejection_weight) ? $row->rejection_weight : 0);?>" name="rejection_weight[]" id="rejectionWeight_<?=$key+1?>"  step="any" >
                                <!-- readonly -->
                            </td>
                        <?php endif;?>
                        <?php if($cl_rejection_reason->is_display): ?>
                            <td>
                                <select class="form-control resonSelect m-input" name="rejection_id[]" required style="width:100%;" >
                                    <option value="">Select Reason</option>
                                    <?php if(!empty($rejection_list)) : ?>
                                        <?php foreach ($rejection_list as $rkey => $rvalue) : ?>
                                            <option value="<?=$rvalue->id;?>" <?=(!empty($row->reason_id) && $row->reason_id == $rvalue->id ? 'selected' : '');?> ><?=$rvalue->reason;?></option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                    <option value="123456" <?=(!empty($row->reason_id) && $row->reason_id == 123456 ? 'selected' : '');?> >Rework/Trial</option>
                                </select>
                            </td>
                        <?php endif;?>
                        <?php if($cl_station_master->is_display): ?>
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
                        <?php endif;?>
                        <?php if($cl_remark->is_display): ?>
                            <td>
                                <input type="text" class="form-control m-input" value="<?=(!empty($row->remark) ? $row->remark : "");?>" name="rejection_remark[]" >
                            </td>
                        <?php endif;?>
                        <?php if($cl_action->is_display): ?>
                            <td>
                                <i style="float: left;cursor: pointer;" class="fa fa-close ml-3 remove_kpi" data-id="<?=$row->id;?>" data-rel="checkboxOptionTable"></i>
                            </td>
                        <?php endif;?>
                    </tr>
                    <?php } ?>
                    <?php }else { ?>
                    <tr>
                        <?php if($cl_sku->is_display): ?>
                            <td>
                                <input type="hidden" name="id[]" value="">
                                <select class="form-control m-input" name="model_id[]" id="selectedModel_1" required >
                                    <option value="">Select Model</option>
                                    <?php if(!empty($model_list)) : ?>
                                        <?php foreach ($model_list as $mkey => $mvalue) : ?>
                                            <option value="<?=$mvalue->mould_id;?>" rel="<?=$mvalue->cavity_weight;?>" ><?=$mvalue->mould_name;?></option>
                                        <?php endforeach; ?>
                                    <?php endif;?>
                                </select>
                            </td>
                        <?php endif;?>
                        <?php if($cl_rejection_quantity->is_display): ?>
                            <td>
                                <input type="number" class="form-control m-input" value="0" onchange="functionRejectionValue(this,1)" name="rejection_quantity[]" min="0" required >
                            </td>
                        <?php endif;?>
                        <?php if($cl_rejection_weight->is_display): ?>
                            <td>
                                <input type="number" class="form-control m-input" value="0" name="rejection_weight[]" id="rejectionWeight_1" step="any" > 
                                <!-- readonly -->
                            </td>
                        <?php endif;?>
                        <?php if($cl_rejection_reason->is_display): ?>
                            <td>
                                <select class="form-control resonSelect m-input" name="rejection_id[]" required style="width:100%;" >
                                    <option value="">Select Reason</option>
                                    <?php if(!empty($rejection_list)) : ?>
                                        <?php foreach ($rejection_list as $rkey => $rvalue) : ?>
                                            <option value="<?=$rvalue->id;?>"><?=$rvalue->reason;?></option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                    <option value="123456" >Rework/Trial</option>
                                </select>
                            </td>
                        <?php endif;?>
                        <?php if($cl_station_master->is_display): ?>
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
                        <?php endif;?>
                        <?php if($cl_remark->is_display): ?>
                            <td>
                                <input type="text" class="form-control m-input" value="" name="rejection_remark[]">
                            </td>
                        <?php endif;?>
                        <?php if($cl_action->is_display): ?>
                            <td>
                                <i style="float: left;cursor: pointer;" class="fa fa-close ml-3 remove_kpi" data-id="" data-rel="checkboxOptionTable"></i>
                            </td>
                        <?php endif;?>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
        <div class="col-md-12  group-btn" style="text-align: right;margin-top: 15px;">
            <strong style="text-decoration: underline;cursor: pointer;" class="addNewRow" data-rel="checkboxOptionTable" >Add New Value</strong>
            <button type="Submit" id="submitBtn" class="btn btn-success">Submit</button>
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

    $(".resonSelect").select2({
        dropdownParent: $('#editModalData')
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
        var row_html = '<tr>';
        <?php if($cl_sku->is_display): ?>
            row_html += '<td><input type="hidden" name="id[]" value=""><select class="form-control m-input" name="model_id[]" id="selectedModel_'+q_countar+'" required ><option value="">Select Model</option><?php if(!empty($model_list)) : ?><?php foreach ($model_list as $mkey => $mvalue) : ?><option value="<?=$mvalue->mould_id;?>" rel="<?=$mvalue->cavity_weight;?>" ><?=$mvalue->mould_name;?></option><?php endforeach; ?><?php endif;?></select></td>';
        <?php endif;?>
        <?php if($cl_rejection_quantity->is_display): ?>
            row_html += '<td><input type="number" class="form-control m-input" value="0" onchange="functionRejectionValue(this,'+q_countar+')" name="rejection_quantity[]" min="0" required ></td>';
        <?php endif;?>
        <?php if($cl_rejection_weight->is_display): ?>
            row_html += '<td><input type="number" class="form-control m-input" value="0" name="rejection_weight[]" id="rejectionWeight_'+q_countar+'"  step="any"></td>';
        <?php endif;?>
        <?php if($cl_rejection_reason->is_display): ?>
            row_html += '<td><select class="form-control m-input" id="resonSelect'+q_countar+'" name="rejection_id[]" required style="width:100%;" ><option value="">Select Reason</option><?php if(!empty($rejection_list)) : ?><?php foreach ($rejection_list as $rkey => $rvalue) : ?><option value="<?=$rvalue->id;?>"><?=$rvalue->reason;?></option><?php endforeach; ?><?php endif; ?><option value="123456" >Rework/Trial</option></select></td>';
        <?php endif;?>
        <?php if($cl_station_master->is_display): ?>
            row_html += '<td><select class="form-control m-input" name="station_master_id[]" ><option value="">Select Station Master</option><?php if(!empty($station_master_list)) : ?><?php foreach ($station_master_list as $mkey => $mvalue) : ?><option value="<?=$mvalue->id;?>" ><?=$mvalue->master_name;?></option><?php endforeach; ?><?php endif; ?></select></td>';
        <?php endif;?>
        <?php if($cl_remark->is_display): ?>
            row_html += '<td><input type="text" class="form-control m-input" value="" name="rejection_remark[]"></td>';
        <?php endif;?>
        <?php if($cl_action->is_display): ?>
            row_html += '<td id="status"><i style="float: left;cursor: pointer;" class="fa fa-close ml-3 remove_kpi" data-id="" data-rel="checkboxOptionTable"></i></td>';
        <?php endif;?>
        row_html += '</tr>';
        $("#sample_2").append(row_html);

        $("#resonSelect" + q_countar).select2({dropdownParent: $('#editModalData')});
        
        $("input[type='number']").bind("input", function() {
            var total_usedtime = 0;
            $("input[name='rejection_quantity[]']").each(function () {
                var downtimeN = parseInt($(this).val());
                total_usedtime = total_usedtime + downtimeN;
            });
            var total_downtime = $("#downtime_count").val();
            var change_number = $(this).val();
            if(total_downtime < total_usedtime){
                // return true;
                alert("Rejection Quantity Must Be Equal Or Less Than Total Production!");
                $(this).val(0);
                return false;
            }else{
                return true;
            }
        });
    });
    $("input[type='number']").bind("input", function() {
        var total_usedtime = 0;
        $("input[name='rejection_quantity[]']").each(function () {
            var downtimeN = parseInt($(this).val());
            total_usedtime = total_usedtime + downtimeN;
        });
        var total_downtime = $("#downtime_count").val();
        var change_number = $(this).val();

        console.log(total_downtime);

        if(total_downtime < total_usedtime){
            // return true;
            alert("Rejection Quantity Must Be Equal Or Less Than Total Production!");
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
            url: site_url+"admin/reason_master/ReasonMasterController/deleteReason",
            data: {id:id},
            success: function (data) {

            }
        });
    }
    function functionClear(indexCount = "1",timetype = "time_start"){
        if(timetype != undefined && timetype != ''){
            if(timetype == 'time_start'){
                var timeId = '.startTime_'+indexCount;
                var datetime = $(timeId).val();
            }else{
                var timeId = '.endTime_'+indexCount;
                var datetime = $(timeId).val();
            }
            var mintime = '<?=$mintime?>';
            var maxtime = '<?=$maxtime?>';
            var default_date = '<?=$default_date?>';
            var status = checkTimeValid(default_date,mintime,maxtime,datetime);
            if(status == false){
                $(timeId).val('');
            }
        }
    }

    function checkTimeValid(selectedDate,start_time, end_time,selectedtime) {
        var dt = new Date(selectedDate);
        //convert both time into timestamp
        var stt = new Date((dt.getMonth() + 1) + "/" + dt.getDate() + "/" + dt.getFullYear() + " " + start_time);
        stt = stt.getTime();
        var endt = new Date((dt.getMonth() + 1) + "/" + dt.getDate() + "/" + dt.getFullYear() + " " + end_time);
        endt = endt.getTime();
        // var time = dt.getTime();

        var sst = new Date((dt.getMonth() + 1) + "/" + dt.getDate() + "/" + dt.getFullYear() + " " + selectedtime);
        sst = sst.getTime();

        if (sst >= stt && sst <= endt) {
            return true;
        } else {
            alert("The selected time between uptime start and uptime end is allowed!");
            return false;
        }
    }

    function functionRejectionValue(object,numbCount){

        var cavity_weight = $("#selectedModel_"+numbCount).find("option:selected").attr('rel');
        // var cavity_weight = "<?=$cavity_weight?>";
        var rejection_quantity = $(object).val();
        var rejectionWeightId = "#rejectionWeight_"+numbCount;
        var rejection_weight_value = 0;
        if(cavity_weight > 0 && rejection_quantity > 0){
            rejection_weight_value = (rejection_quantity * cavity_weight);
        }
        $(rejectionWeightId).val(rejection_weight_value);
    }
</script>

<script>
    // @Nilesh@05082025##-rejection form submit disable submit button and show loader image
    $('#rejectionForm').on('submit', function () {
        $('#loading_ajax').show();
        $('#submitBtn').prop('disabled', true);
    });
</script>