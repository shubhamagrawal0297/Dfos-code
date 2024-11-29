<?php

    $module_id = $this->session->userdata("is_user_logged_in")['module_id'];
    $report_columns = $this->ReportColumnDynamicModel->reportColumnsDisplay(array("module_id"=>$module_id,"report_type"=>"iot_daily_production_mis"));
    
    $cl_date = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"date");
    $cl_fromdate = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"fromdate");
    $cl_todate = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"todate");
    $cl_line = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"line");
    $cl_model = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"model");
    $cl_sap_code = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"sap_code");
    $cl_planned_production = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"plan_production");
    $cl_production_weight = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"production_weight");
    $cl_actual_production = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"actual_production");
    $cl_available_min = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"available_min");
    $cl_actual_shot = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"actual_shot");
    $cl_difference = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"difference");
    $cl_achievement = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"achievement");
    $cl_rejection = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"rejection");
    $cl_rejection_per = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"rejection_per");
    $cl_rejection_reason = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"rejection_reason");
    $cl_stop_time = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"stop_time");
    $cl_downtime_min = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"downtime_min");
    $cl_downtime_per = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"downtime_per");
    $cl_downtime_reason = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"downtime_reason");

    $cl_oee = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"oee");
    $cl_availability = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"availability");
    $cl_performance = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"performance");
    $cl_quality = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"quality");

    $total_pp = 0;$total_ap = 0;$total_df = 0;$total_ac = 0;$total_rj = 0;$total_rp = 0;$total_dt = 0;
    $total_dp = 0;$total_oe = 0;$total_ab = 0;$total_pt = 0;$total_qt = 0;$total_up = 0;$shots_total = 0;
    $dwtime = 0;$pweight = 0;$uptime_tot = 0;$rej_res = 0;$down_res = 0;
    $new_ideal_cycle_time =  $performance_average = $achivment_avg = $quality_average = $availability_average = $oee_new_formula = 0;
?>
<style type="text/css">
    table#sample_1 > thead th{
        max-width: 350px;
        min-width: 150px;
    }
    table#sample_1 > tbody td{
        max-width: 350px;
        min-width: 150px;
    }
</style>
<table id="sample_1" class="table-bordered display nowrap" style="width:100%">
    <thead>
        <tr>
            <?php if($cl_date->is_display): ?>
                <th><?=$cl_date->columnName;?></th>
            <?php endif;?>
            <?php if($cl_fromdate->is_display): ?>
                <th><?=$cl_fromdate->columnName;?></th>
            <?php endif;?>
            <?php if($cl_todate->is_display): ?>
                <th><?=$cl_todate->columnName;?></th>
            <?php endif;?>
            <?php if($cl_line->is_display): ?>
                <th><?=$cl_line->columnName;?></th>
            <?php endif;?>
            <?php if($cl_model->is_display): ?>
                <th><?=$cl_model->columnName;?></th>
            <?php endif;?>
            <?php if($cl_sap_code->is_display): ?>
                <th><?=$cl_sap_code->columnName;?></th>
            <?php endif;?>
            <th>Uptime</th>
            <?php if($cl_planned_production->is_display): ?>
                <th><?=$cl_planned_production->columnName;?></th>
            <?php endif;?>
            <?php if($cl_production_weight->is_display): ?>
                <th><?=$cl_production_weight->columnName;?></th>
            <?php endif;?>
            <?php if($cl_actual_production->is_display): ?>
                <th><?=$cl_actual_production->columnName;?></th>
            <?php endif;?>
            <?php if($cl_available_min->is_display): ?>
                <th><?=$cl_available_min->columnName;?></th>
            <?php endif;?>
            <?php if($cl_actual_shot->is_display): ?>
                <th><?=$cl_actual_shot->columnName;?></th>
            <?php endif;?>
            <?php if($cl_difference->is_display): ?>
                <th><?=$cl_difference->columnName;?></th>
            <?php endif;?>
            <?php if($cl_achievement->is_display): ?>
                <th><?=$cl_achievement->columnName;?></th>
            <?php endif;?>
            <?php if($cl_rejection->is_display): ?>
                <th><?=$cl_rejection->columnName;?></th>
            <?php endif;?>
            <?php if($cl_rejection_per->is_display): ?>
                <th><?=$cl_rejection_per->columnName;?></th>
            <?php endif;?>
            <?php if($cl_rejection_reason->is_display): ?>
                <th><?=$cl_rejection_reason->columnName;?></th>
            <?php endif;?>
            <?php if($cl_stop_time->is_display): ?>
                <th><?=$cl_stop_time->columnName;?></th>
            <?php endif;?>
            <?php if($cl_downtime_min->is_display): ?>
                <th><?=$cl_downtime_min->columnName;?></th>
            <?php endif;?>
            <?php if($cl_downtime_per->is_display): ?>
                <th><?=$cl_downtime_per->columnName;?></th>
            <?php endif;?>
            <?php if($cl_downtime_reason->is_display): ?>
                <th><?=$cl_downtime_reason->columnName;?></th>
            <?php endif;?>
            <?php if($cl_oee->is_display): ?>
                <th><?=$cl_oee->columnName;?></th>
            <?php endif;?>
            <?php if($cl_availability->is_display): ?>
                <th><?=$cl_availability->columnName;?></th>
            <?php endif;?>
            <?php if($cl_performance->is_display): ?>
                <th><?=$cl_performance->columnName;?></th>
            <?php endif;?>
            <?php if($cl_quality->is_display): ?>
                <th><?=$cl_quality->columnName;?></th>
            <?php endif;?>

           <!--  <th>Date</th>
            <th>Fromdate</th>
            <th>Todate</th>
            <th>Line</th>
            <th>Model</th>
            <th>FG/SAP Code</th>
            <th>Planned Production</th>
            <th>Production Weight</th>
            <th>Actual Production</th>
            <th>Available Min</th>
            <th>Actual Shot</th>
            <th>Difference</th>
            <th>%Achievement</th>
            <th>Total Rejection</th>
            <th>Rejection %</th>
            <th>Rejection Reason</th>
            <th>Stop Time.</th>
            <th>Downtime (min.)</th>
            <th>Downtime %</th>
            <th>Downtime Reason</th>
            <th>OEE %</th>
            <th>Availability %</th>
            <th>Performance %</th>
            <th>Quality %</th> -->
        </tr>
    </thead>
    <tbody>
       
        <?php 
        if(!empty($data_array['dataList']) ){
            $ac_count = 0;$rj_count = 0;$dt_count = 0;
            $i_counter = 0;
            $avilab_i = 0;$par_i = 0;$qut_i = 0;
            foreach ($data_array['dataList'] as $key => $row) { ?>
                <tr>
                    <?php if($cl_date->is_display): ?>
                        <td><?=date('d-m-Y',strtotime($row->shift_date));?></td>
                    <?php endif;?>
                    <?php if($cl_fromdate->is_display): ?>
                        <td><?=date('d-m-Y H:i:s',strtotime($row->md_starttime));?></td>
                    <?php endif;?>
                    <?php if($cl_todate->is_display): ?>
                        <td><?=date('d-m-Y H:i:s',strtotime($row->md_endtime));?></td>
                    <?php endif;?>
                    <?php if($cl_line->is_display): ?>
                        <td><?=$row->machine_name;?></td>
                    <?php endif;?>
                    <?php if($cl_model->is_display): ?>
                        <td><?=$row->mould_name;?></td>
                    <?php endif;?>
                    <?php if($cl_sap_code->is_display): ?>
                        <td><?=$row->sap_code;?></td>
                    <?php endif;?>
                    <td><?=$row->uptime_new;?></td>
                    <?php if($cl_planned_production->is_display): ?>
                       <td align="right"><?=round($row->total_planned_production);?></td>
                    <?php endif;?>
                    <?php if($cl_production_weight->is_display): ?>
                        <td align="right"><?=$row->production_weight ?? 0;?></td>
                    <?php endif;?>
                    <?php if($cl_actual_production->is_display): ?>
                        <td align="right"><?=round($row->total_actual_production);?></td>
                    <?php endif;?>
                    <?php if($cl_available_min->is_display): ?>
                        <td align="right"><?=round($row->avaliable_minutes);?></td>
                    <?php endif;?>
                    <?php if($cl_actual_shot->is_display): ?>
                        <td align="right"><?=!empty($row->total_shot) ? round($row->total_shot) : 0;?></td>
                    <?php endif;?>
                    <?php if($cl_difference->is_display): ?>
                        <td align="right"><?=round($row->total_difference);?></td>
                    <?php endif;?>
                    <?php if($cl_achievement->is_display): ?>
                        <td align="right"><?=$row->total_achivement;?></td>
                    <?php endif;?>
                    <?php if($cl_rejection->is_display): ?>
                        <td align="right"><?=round($row->total_rejection);?></td>
                    <?php endif;?>
                    <?php if($cl_rejection_per->is_display): ?>
                        <td align="right"><?=$row->rejection_parcentage;?></td>
                    <?php endif;?>
                    <?php if($cl_rejection_reason->is_display): ?>
                        <td style="padding: 0;">
                            <?php if(!empty($row->rejection_array)) : ?>
                                <?php foreach ($row->rejection_array as $rkey => $rrow) : ?>
                                    <?php $rej_res = $rej_res + $rrow->rejection_quantity; ?>
                                    <p><?=$rrow->rejection_quantity;?> = <?=$rrow->rejection_reason;?></p>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </td>
                    <?php endif;?>
                    <?php if($cl_stop_time->is_display): ?>
                        <td align="right"><?=round($row->total_downtime);?></td>
                    <?php endif;?>
                    <?php if($cl_downtime_min->is_display): ?>
                        <td align="right"><?=round($row->downtime_new);?></td>
                    <?php endif;?>
                    <?php if($cl_downtime_per->is_display): ?>
                        <td align="right"><?=$row->downtime_parcentage;?></td>
                    <?php endif;?>
                    <?php if($cl_downtime_reason->is_display): ?>
                        <td style="padding: 0;">
                            <?php if(!empty($row->downtime_list)) : ?>
                                <?php foreach ($row->downtime_list as $dkey => $drow) : ?>
                                    <?php $down_res = $down_res + $drow->downtime_minutes; ?>
                                    <p><?=$drow->downtime_minutes;?> = <?=$drow->reason;?></p>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </td>
                    <?php endif;?>
                    <?php if($cl_oee->is_display): ?>
                        <td align="right"><?=round($row->total_oee,2);?></td>
                    <?php endif;?>
                    <?php if($cl_availability->is_display): ?>
                        <td align="right"><?=$row->availability_total;?></td>
                    <?php endif;?>
                    <?php if($cl_performance->is_display): ?>
                        <td align="right"><?=$row->parformance_today;?></td>
                    <?php endif;?>
                    <?php if($cl_quality->is_display): ?>
                        <td align="right"><?=$row->total_quality;?></td>
                    <?php endif;?>
                </tr>
            <?php 
                if($row->total_oee){
                    $i_counter++;
                }
                if($row->total_achivement){
                    $ac_count++;
                }
                if($row->rejection_parcentage){
                    $rj_count++;
                }
                if($row->downtime_parcentage){
                    $dt_count++;
                }
                if($row->availability_total){
                    $avilab_i++;
                }if($row->parformance_today){
                    $par_i++;
                }if($row->total_quality){
                    $qut_i++;
                }
                $uptime_tot = $uptime_tot + $row->uptime_new;
                $total_pp = $total_pp + round($row->total_planned_production);
                $pweight = $pweight + $row->production_weight;
                $total_ap = $total_ap + round($row->total_actual_production);
                $total_up = $total_up + round($row->avaliable_minutes);
                $shots_total = $shots_total + ($row->total_shot ?? 0);
                $total_df = $total_df + round($row->total_difference);
                $total_ac = $total_ac + $row->total_achivement;
                $total_rj = $total_rj + round($row->total_rejection);
                $total_rp = $total_rp + $row->rejection_parcentage;
                $total_dt = $total_dt + round($row->total_downtime);
                $dwtime = $dwtime + round($row->downtime_new);
                $total_dp = $total_dp + $row->downtime_parcentage;
                $total_oe = $total_oe + round($row->total_oee,2);
                $total_ab = $total_ab + $row->availability_total;
                $total_pt = $total_pt + $row->parformance_today;
                $total_qt = $total_qt + $row->total_quality;
            }
            ?>
            <tr>
                <?php 
                    if(!empty($data_array['model_ids_arr'])) :
                        $new_ideal_cycle_time = $this->ThingsConnectModel->idealCycleTimeAvg($data_array['model_ids_arr']);
                    endif;

                    if(!empty($new_ideal_cycle_time) && !empty($total_ap) && !empty($uptime_tot)) :
                        $performance_average = round((($total_ap * $new_ideal_cycle_time) / $uptime_tot) * 100 ,2);
                    endif;
                    
                    if(!empty($total_pp) && !empty($total_ap)) : 
                        $achivment_avg = round($total_ap / $total_pp,2);
                    endif;

                    if(!empty($total_ap)) :
                        $quality_average = round((($total_ap - $total_rj) / $total_ap) * 100,2);
                    endif;
                    
                    if(!empty($uptime_tot) && !empty($total_up)) : 
                        $availability_average = round(($uptime_tot / $total_up) * 100,2);
                    endif;
 
                    if(!empty($performance_average) && !empty($quality_average) && !empty($availability_average)) :
                        $oee_new_formula = round(($availability_average * $performance_average * $quality_average) / 10000 ,2);
                    endif;
                ?>
                <?php if($cl_date->is_display): ?>
                    <td></td>
                <?php endif;?>
                <?php if($cl_fromdate->is_display): ?>
                    <td></td>
                <?php endif;?>
                <?php if($cl_todate->is_display): ?>
                    <td></td>
                <?php endif;?>
                <?php if($cl_line->is_display): ?>
                    <td></td>
                <?php endif;?>
                <?php if($cl_model->is_display): ?>
                <td align="right"><strong>Total : </strong></td>
                <?php endif;?>
                <?php if($cl_sap_code->is_display): ?>
                    <td></td>
                <?php endif;?>
                <td align="right"><?=$uptime_tot;?></td>
                <?php if($cl_planned_production->is_display): ?>
                    <td align="right"><?=$total_pp;?></td>
                <?php endif;?>
                <?php if($cl_production_weight->is_display): ?>
                    <td align="right"><?=$pweight;?></td>
                <?php endif;?>
                <?php if($cl_actual_production->is_display): ?>
                    <td align="right"><?=$total_ap;?></td>
                <?php endif;?>
                <?php if($cl_available_min->is_display): ?>
                   <td align="right"><?=$total_up;?></td>
                <?php endif;?>
                <?php if($cl_actual_shot->is_display): ?>
                   <td align="right"><?=$shots_total;?></td>
                <?php endif;?>
                <?php if($cl_difference->is_display): ?>
                   <td align="right"><?=$total_df;?></td>
                <?php endif;?>
                <?php if($cl_achievement->is_display): ?>
                    <td align="right">
                        <?=$achivment_avg;?>%
                    </td>
                <?php endif;?>
                <?php if($cl_rejection->is_display): ?>
                    <td align="right"><?=$total_rj;?></td>
                <?php endif;?>
                <?php if($cl_rejection_per->is_display): ?>
                    <td align="right"><?=($total_rp > 0 ? round($total_rp / $rj_count,2) : 0);?></td>
                <?php endif;?>
                <?php if($cl_rejection_reason->is_display): ?>
                    <td align="right"><?=$rej_res;?></td>
                <?php endif;?>
                <?php if($cl_stop_time->is_display): ?>
                    <td align="right"><?=$total_dt;?></td>
                <?php endif;?>
                <?php if($cl_downtime_min->is_display): ?>
                    <td align="right"><?=$dwtime;?></td>
                <?php endif;?>
                <?php if($cl_downtime_per->is_display): ?>
                    <td align="right"><?=($total_dp > 0 ? round($total_dp / $dt_count,2) : 0);?></td>
                <?php endif;?>
                <?php if($cl_downtime_reason->is_display): ?>
                    <td align="right"><?=$down_res;?></td>
                <?php endif;?>
                <?php if($cl_oee->is_display): ?>
                    <td align="right">
                        <!-- <?=($total_oe > 0 ? round($total_oe / $i_counter,2) : 0);?> -->
                        <?=$oee_new_formula;?>%
                    </td>
                <?php endif;?>
                <?php if($cl_availability->is_display): ?>
                    <td align="right">
                        <!-- <?=($total_ab > 0 ? round($total_ab / $avilab_i,2) : 0);?> -->
                        <?=$availability_average;?>%
                    </td>
                <?php endif;?>
                <?php if($cl_performance->is_display): ?>
                    <td align="right">
                        <?=$performance_average;?>%
                    <!-- <?=($total_pt > 0 ? round($total_pt / $par_i,2) : 0);?> -->
                    </td>
                <?php endif;?>
                <?php if($cl_quality->is_display): ?>
                    <td align="right">
                        <!-- <?=($total_qt > 0 ? round($total_qt / $qut_i,2) : 0);?> -->
                        <?=$quality_average;?>%
                    </td>
                <?php endif;?>
            </tr>
            <?php  
        } ?>
    </tbody>
</table>
<div class="modal fade" id="editModalData" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">
                    Hourly Uptime Reason
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">
                        &times;
                    </span>
                </button>
            </div>
            <div class="modal-body">
                <div class="rejection_div">
                    
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    Close
                </button>
            </div>
        </div>
    </div>
</div>
<?php $this->load->view("layout/DatatableJsCss");?>
<script type="text/javascript">
    $('#sample_1').dataTable({
        dom: 'Bfrtip',
        order: [],
        buttons: [
            {extend: 'excel', text: 'Excel'}  //'excel'
        ],
    });
</script>
<script type="text/javascript">
  $("#sample_1").on("click", ".editModal", function(){
    var fromdate = $(this).attr("rel");
    var active_hour = $(this).attr("data-id");
    var total_timeup = $(this).attr("data-id2");
    var hour_id = $(this).attr("data-id3");
    var filter_date = $('input[name=formdate').val();
    var resource_id = $("#resource_id").find("option:selected").val();
    var tag_id = "<?=$tagid;?>";
    // var tag_id = $("#tag_id").find("option:selected").val();
    $.ajax({
        type: 'get',
        url: site_url+'admin/reason_master/ReasonMasterController/hourlyRejectedReason',
        data:{resource_id:resource_id,tag_id:tag_id,hour_id:hour_id,fromdate:fromdate,active_hour:active_hour,total_timeup:total_timeup,filter_date:filter_date},   
        success:function(data){
          $(".rejection_div").html(data);
            $('#editModalData').modal('toggle');
        }
    });
  });
</script>
