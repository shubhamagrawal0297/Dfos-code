<?php 
    $default_date = !empty($active_date) ? date("Y-m-d",strtotime($active_date)) : date('Y-m-d'); 
    $cl_downtime_min = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"downtime_min");
    $cl_downtime_reason = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"downtime_reason");
    $cl_station_master = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"station_master");
    $cl_remark = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"remark");
    $cl_action = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"action");
    $cl_sub_reason = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"sub_reason");
    // echo $this->db->last_query();
    $cl_model = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"model_plan");

    $is_sub_reason_show = $this->ThingsConnectReportModel->get_sub_reasons_by_company($this->company_id); 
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
<form id="downtimeForm" action="<?=site_url('admin/things_connect/ThingsConnectReportController/downtimeStore');?>" method="post">
    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
    <input type="hidden" name="default_date" value="<?=$default_date;?>">
    <input type="hidden" name="hours_start" value="<?=$hours_start;?>">
    <input type="hidden" name="hours_end" value="<?=$hours_end;?>">
    <input type="hidden" name="resource_id" value="<?=$resource_id;?>">
    <input type="hidden" name="fromdate" value="<?=$active_date;?>">
    <input type="hidden" name="machine_ids" value="<?=$machine_ids;?>">
    <input type="hidden" name="filterFrom" value="<?=$filterFrom;?>">
    <input type="hidden" name="filterTo" value="<?=$filterTo;?>">
    <input type="hidden" name="report_type" value="<?=$report_type;?>">
    <input type="hidden" name="downtime_count" id="downtime_count" value="<?=!empty($total_downtime) ? $total_downtime : 0;?>" >
    <label>
        <strong>DATE :</strong> <?=$default_date;?>
        <strong> | Total Downtime : </strong><span style="font-size:16px;"><strong><?=!empty($total_downtime) ? $total_downtime : 0;?></strong></span>
        <?php if(isset($report_type) && $report_type == 'fin_press') : ?>
            <strong> | Production Loss : </strong>
            <span style="font-size:16px;">
                <strong><?=!empty($balance_production) ? $balance_production : 0;?></strong>
            </span>
        <?php endif; ?>

    </label>
    <div class="row">
        <div class="col-md-12 table-responsive">
            <table class="table table-bordered display nowrap " style="width:100%" id="sample_2">
                <thead>
                    <tr>
                    <?php if($cl_model->is_display && $report_type != 'fin_press'): ?>
                        <th><?=$cl_model->columnName;?></th>
                    <?php endif;?>
                    <?php if($cl_downtime_min->is_display): ?>
                        <th><?=$cl_downtime_min->columnName;?></th>
                    <?php endif;?>
                    <?php if($cl_downtime_reason->is_display): ?>
                        <th><?=$cl_downtime_reason->columnName;?></th>
                    <?php endif;?>
                    <?php if($cl_sub_reason->is_display && $is_sub_reason_show && !$report_type): ?>
                        <th><?=$cl_sub_reason->columnName;?></th>
                    <?php endif;?>
                    <?php if($cl_station_master->is_display): ?>
                        <th><?=$cl_station_master->columnName;?></th>
                    <?php endif;?>
                    <?php if($cl_remark->is_display): ?>
                        <th><?=$cl_remark->columnName;?></th>
                    <?php endif;?>
                    <?php if(isset($report_type) && $report_type == 'fin_press') : ?>
                        <th>Production Loss Reason</th>
                    <?php endif;?>
                    <?php if($cl_action->is_display): ?>
                        <th><?=$cl_action->columnName;?></th>
                    <?php endif;?>
                        <!-- <th>Downtime Min</th>
                        <th>Downtime Reason</th>
                        <th>Station Master</th>
                        <th>Remark</th>
                        <th>Action</th> -->
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($dataList)) { ?>
                    <?php foreach ($dataList as $key => $row) { 
                        
                        $sub_reason_list = $this->SitefunctionIot->get_data_by_id("tbl_sub_reason","reason_id",$row->rejection_id);

                        ?>
                    <tr>
                        <?php if($cl_model->is_display && $report_type != 'fin_press'): ?>
                            <td>
                                <select class="form-control m-input" name="model_id[]" <?=($model_id ? 'required' : '');?> >
                                    <option value="">Select Model</option>
                                    <?php if(!empty($active_model)) : ?>
                                        <option value="<?=$active_model->model_id;?>" <?=$row->model_id == $active_model->model_id ? 'selected' : '';?>  ><?=$active_model->model_name;?></option>
                                    <?php endif; ?>
                                </select>
                            </td>
                        <?php endif;?>
                        <?php if($cl_downtime_min->is_display): ?>
                            <td>
                                <input type="hidden" name="id[]" value="<?=$row->id;?>">
                                <input type="hidden" class="form-control m-input" value="<?=(!empty($row->total_downtime) ? $row->total_downtime : 0);?>" name="total_downtime[]" readonly >
                                <input type="number" class="form-control m-input" value="<?=(!empty($row->downtime_minutes) ? $row->downtime_minutes : 0);?>" min="0" name="downtime_minutes[]" required >
                            </td>
                        <?php endif;?>
                        <?php if($cl_downtime_reason->is_display): ?>
                            <td>
                                <select class="form-control resonSelect m-input" name="rejection_id[]" onchange="updateSubReason(this,'<?=($key + 1);?>')" required style="width:100%" >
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
                        <?php endif;?>
                        <?php if($cl_sub_reason->is_display && $is_sub_reason_show && !$report_type): ?>
                            <td>
                                <select class="form-control m-input" id="sub_reason_<?=($key + 1);?>" name="sub_reason_id[]" >
                                    <option value="">Select SubReason</option>
                                    <?php if(!empty($sub_reason_list)) : ?>
                                        <?php foreach ($sub_reason_list as $skey => $svalue) : ?>
                                            <option value="<?=$svalue->id;?>" <?=(!empty($row->sub_reason_id) && $row->sub_reason_id == $svalue->id ? 'selected' : '');?> ><?=$svalue->reason_name;?></option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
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
                                <input type="text" class="form-control m-input" value="<?=(!empty($row->remark) ? $row->remark : "");?>" name="remark[]" >
                            </td>
                        <?php endif;?>
                        <?php if(isset($report_type) && $report_type == 'fin_press') : ?>
                            <td>
                                <input type="text" class="form-control m-input" value="<?=(!empty($row->production_loss_reason) ? $row->production_loss_reason : "");?>" name="production_loss_reason[]" >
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
                        <?php if($cl_model->is_display && $report_type != 'fin_press'): ?>
                            <td>
                                <select class="form-control m-input" name="model_id[]" <?=($model_id ? 'required' : '');?> >
                                    <option value="">Select Model</option>
                                    <?php if(!empty($active_model)) : ?>
                                        <option value="<?=$active_model->model_id;?>" selected ><?=$active_model->model_name;?></option>
                                    <?php endif; ?>
                                </select>
                            </td>
                        <?php endif;?>
                        <?php if($cl_downtime_min->is_display): ?>
                            <td>
                                <input type="hidden" name="id[]" value="">
                                <input type="hidden" class="form-control m-input" value="<?=!empty($total_downtime) ? $total_downtime : 0;?>" name="total_downtime[]" readonly >
                                <input type="number" class="form-control m-input" value="0" min="0" name="downtime_minutes[]" required >
                            </td>
                        <?php endif;?>
                        <?php if($cl_downtime_reason->is_display): ?>
                            <td>
                                <select class="form-control resonSelect m-input"  name="rejection_id[]" onchange="updateSubReason(this,1)" required style="width:100%" >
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
                        <?php endif;?>
                        <?php if($cl_sub_reason->is_display && $is_sub_reason_show && !$report_type): ?>
                            <td>
                                <select class="form-control m-input" name="sub_reason_id[]" id="sub_reason_1" >
                                    <option value="">Select SubReason</option>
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
                                <input type="text" class="form-control m-input" value="" name="remark[]" >
                            </td>
                        <?php endif;?>
                        <?php if(isset($report_type) && $report_type == 'fin_press') : ?>
                            <td>
                                <input type="text" class="form-control m-input" value="" name="production_loss_reason[]" >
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
        dropdownParent: $('#downtimeReasonModel')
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

        // alert(q_countar);

        var row_html = '<tr>';

        <?php if($cl_model->is_display && $report_type != 'fin_press'): ?>
            row_html += '<td><select class="form-control m-input" name="model_id[]" <?=($model_id ? "required" : "");?> ><option value="">Select Model</option><?php if(!empty($active_model)) : ?><option value="<?=$active_model->model_id;?>" selected ><?=$active_model->model_name;?></option><?php endif; ?></select></td>';
        <?php endif;?>

        <?php if($cl_downtime_min->is_display): ?>
            row_html += '<td><input type="hidden" name="id[]" value=""><input type="hidden" class="form-control m-input" value="" name="total_downtime[]" readonly ><input type="number" class="form-control m-input" value="0" name="downtime_minutes[]" min="0" required ></td>';
        <?php endif;?>

        <?php if($cl_downtime_reason->is_display): ?>
            row_html += '<td><select class="form-control m-input" id="resonSelect'+q_countar+'" name="rejection_id[]" onchange="updateSubReason(this,'+ q_countar +')" required style="width:100%" ><option value="">Select Reason</option><?php if(!empty($rejection_list)) : ?><?php foreach ($rejection_list as $rkey => $rvalue) : ?><option value="<?=$rvalue->id;?>"><?=$rvalue->reason;?></option><?php endforeach; ?><?php endif; ?><option value="123456">Planned Downtime</option><option value="123457">Preventive Maintenance</option><option value="123458">Tool Preventive Maintenance</option><option value="123459">Other Downtime No Plan</option></select></td>';
        <?php endif;?>

        <?php if($cl_sub_reason->is_display && $is_sub_reason_show && !$report_type): ?>
            row_html += '<td><select class="form-control m-input" name="sub_reason_id[]" id="sub_reason_'+ q_countar +'" ><option value="">Select SubReason</option></select></td>';
        <?php endif;?>

        <?php if($cl_station_master->is_display): ?>
            row_html += '<td><select class="form-control m-input" name="station_master_id[]" ><option value="">Select Station Master</option><?php if(!empty($station_master_list)) : ?><?php foreach ($station_master_list as $mkey => $mvalue) : ?><option value="<?=$mvalue->id;?>" ><?=$mvalue->master_name;?></option><?php endforeach; ?><?php endif; ?></select></td>';
        <?php endif;?>

        <?php if($cl_remark->is_display): ?>
            row_html += '<td><input type="text" class="form-control m-input" value="" name="remark[]" ></td>';
        <?php endif;?>
        <?php if(isset($report_type) && $report_type == 'fin_press') : ?>
            row_html += '<td><input type="text" class="form-control m-input" value="" name="production_loss_reason[]" ></td>';
        <?php endif;?>
        <?php if($cl_action->is_display): ?>
            row_html += '<td id="status"><i style="float: left;cursor: pointer;" class="fa fa-close ml-3 remove_kpi" data-id="" data-rel="checkboxOptionTable"></i></td>';
        <?php endif;?>

        row_html += '</tr>';

        // console.log(row_html);
        // 
        $("#sample_2").append(row_html);

        $("#resonSelect" + q_countar).select2({dropdownParent: $('#downtimeReasonModel')});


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

    // @Nilesh@280325##get sub reason list 
    function updateSubReason(selectElement, key) {
        var reason_id = selectElement.value; // Get selected rejection_id
        var subReasonDropdown = document.getElementById("sub_reason_" + key);

        // Clear existing options
        subReasonDropdown.innerHTML = '<option value="">Select SubReason</option>';

        if (reason_id) {
            $.ajax({
                url: "<?= base_url('admin/things_connect/ThingsConnectReportController/get_sub_reasons'); ?>",
                type: "POST",
                data: { reason_id: reason_id },
                dataType: "json",
                success: function(response) {
                    if (response.length > 0) {
                        response.forEach(function(subReason) {

                            console.log(subReason.reason_name);

                            var option = new Option(subReason.reason_name, subReason.id);
                            subReasonDropdown.add(option);
                        });
                    }
                }
            });
        }
    }
    

</script>
<script>
    // @Nilesh@05082025##-downtime form submit disable submit button and show loader image
    $('#downtimeForm').on('submit', function () {
        $('#loading_ajax').show();
        // alert("submitted....");
        $('#submitBtn').prop('disabled', true);
    });
</script>