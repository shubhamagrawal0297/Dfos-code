<?php 
    $module_id = $this->session->userdata("is_user_logged_in")['module_id'];
    $report_columns = $this->ReportColumnDynamicModel->reportColumnsDisplay(array("module_id"=>$module_id,"report_type"=>"iot_hourly_production_mis"));
    
    $cl_date = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"date");
    $cl_shift = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"shift");
    $cl_hour = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"hour");
    $cl_line = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"line");
    $cl_model = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"model");
    $cl_sap_code = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"sap_code");
    $cl_uptime = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"uptime");
    $cl_available_min = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"available_min");
    $cl_npa = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"npa");
    $cl_planned_production = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"planned_production");
    $cl_production_weight = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"production_weight");
    $cl_actual_weight = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"actual_weight");
    $cl_actual_production = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"actual_production");
    $cl_actual_shot = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"actual_shot");
    $cl_difference = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"difference");
    $cl_achievement = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"achievement");
    $cl_total_rejection = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"total_rejection");
    $cl_rejection_per = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"rejection_per");
    $cl_stop_time = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"stop_time");
    $cl_downtime_min = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"downtime_min");
    $cl_downtime_per = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"downtime_per");
    $cl_oee = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"oee");
    $cl_availability = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"availability");
    $cl_performance = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"performance");
    $cl_quality = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"quality");

    $model_id = 0;
    $upArr = $aminArr = $planpArr = $weightArr = $actualpArr = $actualwgArr = $shotsArr = $diffArr = $achivArr = $rejecArr = $rejectprArr = $npaArr = $downtimeArr = $downtimeminArr = $downtimeperArr = $oeeArr = $availbArr = $performanceArr = $qualityArr = array();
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
    /* CSS to make the header sticky and scrollable */
    .dataTables_wrapper {
        position: relative;
    }
    .dataTables_scroll {
        position: relative;
        overflow: auto;
    }
    .dataTables_scrollHead {
        position: sticky;
        top: 0;
        z-index: 9999;
        /* background-color: white;  */
    }
    .dataTables_scrollBody {
        overflow: auto;
        height: 400px; /* Adjust as needed */
    }

    .dataTable > thead{
        background: rgb(17, 28, 49) !important;
        color: white;
    }
</style>
<table id="sample_1" class="table-bordered display nowrap" style="width:100%">
    <thead>
        <tr>
            <?php if($cl_date->is_display): ?>
                <th><?=$cl_date->columnName;?></th>
            <?php endif;?>
            <?php if($cl_shift->is_display): ?>
                <th><?=$cl_shift->columnName;?></th>
            <?php endif;?>
            <?php if($cl_hour->is_display): ?>
                <th><?=$cl_hour->columnName;?></th>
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
            <?php if($cl_uptime->is_display): ?>
                <th><?=$cl_uptime->columnName;?></th>
            <?php endif;?>
            <?php if($cl_available_min->is_display): ?>
                <th><?=$cl_available_min->columnName;?></th>
            <?php endif;?>
            <?php if($cl_planned_production->is_display): ?>
                <th><?=$cl_planned_production->columnName;?></th>
            <?php endif;?>
            <?php if($cl_production_weight->is_display): ?>
                <th><?=$cl_production_weight->columnName;?></th>
            <?php endif;?>
            <?php if($cl_actual_production->is_display): ?>
                <th><?=$cl_actual_production->columnName;?></th>
            <?php endif;?>
            <?php if($cl_actual_weight->is_display): ?>
                <th><?=$cl_actual_weight->columnName;?></th>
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
            <?php if($cl_total_rejection->is_display): ?>
                <th><?=$cl_total_rejection->columnName;?></th>
            <?php endif;?>
            <?php if($cl_rejection_per->is_display): ?>
                <th><?=$cl_rejection_per->columnName;?></th>
            <?php endif;?>
            <?php if($cl_npa->is_display): ?>
                <th><?=$cl_npa->columnName;?></th>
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
        </tr>
    </thead>
    <tbody>
        <?php if(!empty($dataList['dataList']) && $dataList['dataList'] != false) : ?>
            <?php foreach ($dataList['dataList'] as $key => $row) : ?> 
                <?php 
                    $actual_weight_new = (!empty($row->actual_production) ? ($row->actual_production * 9) : 0);
                    if(!empty($row->model_id)){
                        $model_id = $row->model_id;
                    }

                    /*@Nilesh @06/02/2024 for average*/
                    $total_ap = $total_ap + $row->actual_production;
                    if($row->uptime) :
                        $upArr[] = round($row->uptime);
                    endif;
                    if($row->minutes_diff) :
                        $aminArr[] = round($row->minutes_diff);
                    endif;
                    if($row->plan_production) :
                        $planpArr[] = round($row->plan_production);
                    endif;
                    if($row->production_weight) :
                        $weightArr[] = round($row->production_weight);
                    endif;
                    if($row->actual_production) :
                        $actualpArr[] = round($row->actual_production);
                        $actualwgArr[] = round($row->actual_production * 9);
                    endif;
                    if($row->total_shot) :
                        $shotsArr[] = round($row->total_shot);
                    endif;
                    if($row->difference) :
                        $diffArr[] = round($row->difference);
                    endif;
                    if($row->achivement) :
                        $achivArr[] = round($row->achivement);
                    endif;
                    if($row->total_rejection) :
                        $rejecArr[] = round($row->total_rejection);
                    endif;
                    if($row->rejection_parc) :
                        $rejectprArr[] = round($row->rejection_parc);
                    endif;
                    if($row->npa_time) :
                        $npaArr[] = round($row->npa_time);
                    endif;
                    if($row->total_downtime) :
                        $downtimeArr[] = round($row->total_downtime);
                    endif;
                    if($row->downtime_new) :
                        $downtimeminArr[] = round($row->downtime_new);
                    endif;
                    if($row->downtime_new && $row->minutes_diff) :
                        $downtimeperArr[] = round(($row->downtime_new / $row->minutes_diff) * 100 ,2);
                    endif;
                    if($row->total_oee){
                        $oeeArr[] = round($row->total_oee,2);
                    }
                    if($row->availability_total){
                        $availbArr[] = round($row->availability_total,2);
                    }
                    if($row->parformance_today && $row->parformance_today > 0){
                        $performanceArr[] = round($row->parformance_today,2);
                    }
                    if($row->total_quality){
                        $qualityArr[] = round($row->total_quality,2);
                    }
                    /*end*/
                 ?>
                <tr>

                    <?php if($cl_date->is_display): ?>
                        <td><?=date('d-m-Y',strtotime($row->fromdate));?></td>
                    <?php endif;?>
                    <?php if($cl_shift->is_display): ?>
                        <td><?=$row->shift_name ?? ''?></td>
                    <?php endif;?>
                    <?php if($cl_hour->is_display): ?>
                        <td><?=$row->shift_hours ?? ''?></td>
                    <?php endif;?>
                    <?php if($cl_line->is_display): ?>
                        <td><?=$row->location_name ?? ''?></td>
                    <?php endif;?>
                    <?php if($cl_model->is_display): ?>
                        <td><?=$row->model_name ?? ''?></td>
                    <?php endif;?>
                    <?php if($cl_sap_code->is_display): ?>
                        <td><?=$row->sap_code ?? '';?></td>
                    <?php endif;?>
                    <?php if($cl_uptime->is_display): ?>
                        <td align="right"><?=round($row->uptime);?></td>
                    <?php endif;?>
                    <?php if($cl_available_min->is_display): ?>
                        <td align="right"><?=$row->minutes_diff;?></td>
                    <?php endif;?>
                    <?php if($cl_planned_production->is_display): ?>
                        <td align="right"><?=$row->plan_production ?? ''?></td>
                    <?php endif;?>
                    <?php if($cl_production_weight->is_display): ?>
                        <td align="right"><?=$row->production_weight ?? ''?></td>
                    <?php endif;?>
                    <?php if($cl_actual_production->is_display): ?>
                        <td align="right"><?=$row->actual_production ?? ''?></td>
                    <?php endif;?>
                    <?php if($cl_actual_weight->is_display): ?>
                        <td align="right"><?=$actual_weight_new ?? ''?></td>
                    <?php endif;?>
                    <?php if($cl_actual_shot->is_display): ?>
                        <td align="right"><?=$row->total_shot ?? ''?></td>
                    <?php endif;?>

                    <?php if($cl_difference->is_display): ?>
                        <td align="right"><?=$row->difference ?? ''?></td>
                    <?php endif;?>
                    <?php if($cl_achievement->is_display): ?>
                        <td align="right"><?=$row->achivement ?? ''?></td>
                    <?php endif;?>
                    <?php if($cl_total_rejection->is_display): ?>
                        <td align="right"><?=$row->total_rejection ?? ''?></td>
                    <?php endif;?>
                    <?php if($cl_rejection_per->is_display): ?>
                        <td align="right"><?=$row->rejection_parc ?? ''?></td>
                    <?php endif;?>
                    <?php if($cl_npa->is_display): ?>
                        <td align="right"><?=(!empty($row->npa_time) ? $row->npa_time : 0);?></td>
                    <?php endif;?>
                    <?php if($cl_stop_time->is_display): ?>
                        <td align="right"><?=$row->total_downtime ?? ''?></td>
                    <?php endif;?>
                    <?php if($cl_downtime_min->is_display): ?>
                        <td align="right"><?=$row->downtime_new ?? ''?></td>
                        <!-- <th><?=$cl_downtime_min->columnName;?></th> -->
                    <?php endif;?>
                    <?php if($cl_downtime_per->is_display): ?>
                        <td align="right"><?=$row->downtime_parcentage ?? ''?></td>
                    <?php endif;?>
                    <?php if($cl_oee->is_display): ?>
                        <td align="right"><?=$row->total_oee ?? ''?></td>
                    <?php endif;?>
                    <?php if($cl_availability->is_display): ?>
                        <td align="right"><?=$row->availability_total ?? ''?></td>
                    <?php endif;?>
                    <?php if($cl_performance->is_display): ?>
                        <td align="right"><?=$row->parformance_today ?? ''?></td>
                    <?php endif;?>
                    <?php if($cl_quality->is_display): ?>
                        <td align="right"><?=$row->total_quality ?? ''?></td>
                    <?php endif;?> 
                </tr>
            <?php endforeach; ?>
            <tr>
                <?php 
                    $qulity_sum = !empty($qualityArr) ? round(array_sum($qualityArr),2) : 0;
                    $oee_sum = !empty($oeeArr) ? round(array_sum($oeeArr),2) : 0;
                    $parformance_sum = !empty($performanceArr) ? round(array_sum($performanceArr),2) : 0;
                    $availability_sum = !empty($availbArr) ? round(array_sum($availbArr),2) : 0;

                    
                    if(!empty($dataList['model_ids_arr'])) :
                        $new_ideal_cycle_time = $this->ThingsConnectModel->idealCycleTimeAvg($dataList['model_ids_arr']);
                    endif;

                    if(!empty($new_ideal_cycle_time) && !empty($actualpArr) && !empty($upArr)) :
                        $performance_average = round(((array_sum($actualpArr) * $new_ideal_cycle_time) / array_sum($upArr)) * 100 ,2);
                    endif;
                    
                    if(!empty($planpArr) && !empty($actualpArr)) : 
                        $achivment_avg = round(array_sum($actualpArr) / array_sum($planpArr),2);
                    endif;

                    if(!empty($actualpArr)) :
                        $rejection_count = !empty($rejecArr) ? array_sum($rejecArr) : 0;
                        $quality_average = round(((array_sum($actualpArr) - $rejection_count) / array_sum($actualpArr)) * 100,2);
                    endif;
                    
                    if(!empty($upArr) && !empty($aminArr)) : 
                        $availability_average = round((array_sum($upArr) / array_sum($aminArr)) * 100,2);
                    endif;
 
                    if(!empty($performance_average) && !empty($quality_average) && !empty($availability_average)) :
                        $oee_new_formula = round(($availability_average * $performance_average * $quality_average) / 10000 ,2);
                    endif;

                    // @Nilesh@19032024-amber changes 
                    // $performance_new = round(array_sum($availbArr) /  );

                ?>
                <?php if($cl_date->is_display): ?>
                    <td>&nbsp;</td> 
                <?php endif;?>
                <?php if($cl_shift->is_display): ?>
                    <td>&nbsp;</td> 
                <?php endif;?>
                <?php if($cl_hour->is_display): ?>
                    <td>&nbsp;</td> 
                <?php endif;?>
                <?php if($cl_line->is_display): ?>
                    <td>&nbsp;</td> 
                <?php endif;?>
                <?php if($cl_sap_code->is_display): ?>
                    <td></td>
                <?php endif;?>
                <?php if($cl_model->is_display): ?>
                    <td align="right"><strong>Total : </strong></td>
                <?php endif;?>
                <?php if($cl_uptime->is_display): ?>
                     <td align="right"><strong><?=!empty($upArr) ? round(array_sum($upArr)) : 0;?></strong></td> 
                <?php endif;?>
                <?php if($cl_available_min->is_display): ?>
                    <td align="right"><strong><?=!empty($aminArr) ? round(array_sum($aminArr),2) : 0;?></strong></td> 
                <?php endif;?>
                <?php if($cl_planned_production->is_display): ?>
                    <td align="right"><strong><?=!empty($planpArr) ? round(array_sum($planpArr),2) : 0;?></strong></td>
                <?php endif;?>
                <?php if($cl_production_weight->is_display): ?>
                    <td align="right"><strong><?=!empty($weightArr) ? round(array_sum($weightArr),2) : 0;?></strong></td>
                <?php endif;?>
                <?php if($cl_actual_production->is_display): ?>
                    <td align="right"><strong><?=!empty($actualpArr) ? round(array_sum($actualpArr),2) : 0;?></strong></td>
                <?php endif;?>
                <?php if($cl_actual_weight->is_display): ?>
                    <td align="right"><strong><?=!empty($actualwgArr) ? round(array_sum($actualwgArr),2) : 0;?></strong></td>
                <?php endif;?>
                <?php if($cl_actual_shot->is_display): ?>
                    <td align="right"><strong><?=!empty($shotsArr) ? round(array_sum($shotsArr),2) : 0;?></strong></td>
                <?php endif;?>
                <?php if($cl_difference->is_display): ?>
                    <td align="right"><strong><?=!empty($diffArr) ? round(array_sum($diffArr),2) : 0;?></strong></td>
                <?php endif;?>
                <?php if($cl_achievement->is_display): ?>
                    <td align="right">
                        <strong>
                            <!-- <?=!empty($achivArr) ? round(array_sum($achivArr),2) : 0;?> -->
                            <?=$achivment_avg;?>%
                        </strong>
                    </td>
                <?php endif;?>
                <?php if($cl_total_rejection->is_display): ?>
                    <td align="right"><strong><?=!empty($rejecArr) ? round(array_sum($rejecArr),2) : 0;?></strong></td>
                <?php endif;?>
                <?php if($cl_rejection_per->is_display): ?>
                    <td align="right"><strong><?=!empty($rejectprArr) ? round(array_sum($rejectprArr),2) : 0;?></strong></td>
                <?php endif;?>
                <?php if($cl_npa->is_display): ?>
                    <td align="right"><strong><?=!empty($npaArr) ? round(array_sum($npaArr),2) : 0;?></strong></td>
                <?php endif;?>
                <?php if($cl_stop_time->is_display): ?>
                    <td align="right"><strong><?=!empty($downtimeArr) ? round(array_sum($downtimeArr),2) : 0;?></strong></td>
                <?php endif;?>
                <?php if($cl_downtime_min->is_display): ?>
                    <td align="right"><strong><?=!empty($downtimeminArr) ? round(array_sum($downtimeminArr),2) : 0;?></strong></td>
                <?php endif;?>
                <?php if($cl_downtime_per->is_display): ?>
                    <td align="right"><strong><?=!empty($downtimeperArr) ? round(array_sum($downtimeperArr),2) : 0;?></strong></td>
                <?php endif;?>
                <?php if($cl_oee->is_display): ?>
                    <td align="right">
                        <strong>
                            <!-- <?=(!empty($oee_sum) ? round($oee_sum,2) : 0);?> -->
                            <?=$oee_new_formula;?>%
                        </strong>
                    </td>
                <?php endif;?>
                <?php if($cl_availability->is_display): ?>
                    <td align="right">
                        <strong>
                            <!-- <?=(!empty($availability_sum) ? round($availability_sum,2) : 0);?> -->
                            <?=$availability_average;?>%
                        </strong>
                    </td>
                <?php endif;?>
                <?php if($cl_performance->is_display): ?>
                    <td align="right">
                        <strong>
                            <!-- <?=(!empty($parformance_sum) ? round($parformance_sum,2) : 0);?> -->
                            <?=$performance_average;?>%
                        </strong>
                    </td>
                <?php endif;?>
                <?php if($cl_quality->is_display): ?>
                    <td align="right">
                        <strong>
                            <!-- <?=(!empty($qulity_sum) ? round($qulity_sum,2) : 0);?> -->
                            <?=$quality_average;?>%
                        </strong>
                    </td>
                <?php endif;?>

            </tr>
            <tr>
                <?php 
                    $qulity_avg = !empty($qualityArr) ? round(array_sum($qualityArr) / count($qualityArr) ,2) : 0;
                    if($company_id == 113){
                        $total_ap = !empty($actualpArr) ? round(array_sum($actualpArr),2) : 0;
                        $uptime_total = !empty($upArr) ? round(array_sum($upArr)) : 0;
                        $available_minutes = !empty($aminArr) ? round(array_sum($aminArr),2) : 0;
                        if(!empty($uptime_total) && !empty($total_ap)){
                            $ideal_cycle_time = $this->ThingsConnectModel->get_ideal_cycle_time_new($model_id,$resource_id);
                            $parformance_avg = round(($total_ap / ($uptime_total / $ideal_cycle_time)) * 100,2);
                        }else{
                            $parformance_avg = 0;
                        }
                        if(!empty($uptime_total) && !empty($available_minutes)){
                            $availability_avg = round(($uptime_total / $available_minutes) * 100,2);
                        }else{
                            $availability_avg = 0;
                        }
                        
                        $oee_avg = round(($availability_avg * $parformance_avg * $qulity_avg) / 10000,2);
                    }else{
                        $oee_avg = !empty($oeeArr) ? round(array_sum($oeeArr) / count($oeeArr) ,2) : 0;
                        $availability_avg = !empty($availbArr) ? round(array_sum($availbArr) / count($availbArr) ,2) : 0;
                        $parformance_avg = !empty($performanceArr) ? round(array_sum($performanceArr) / count($performanceArr) ,2) : 0;

                    }

                    

                ?>
                <?php if($cl_date->is_display): ?>
                    <td>&nbsp;</td> 
                <?php endif;?>
                <?php if($cl_shift->is_display): ?>
                    <td>&nbsp;</td> 
                <?php endif;?>
                <?php if($cl_hour->is_display): ?>
                    <td>&nbsp;</td> 
                <?php endif;?>
                <?php if($cl_line->is_display): ?>
                    <td>&nbsp;</td> 
                <?php endif;?>
                <?php if($cl_sap_code->is_display): ?>
                    <td></td>
                <?php endif;?>
                <?php if($cl_model->is_display): ?>
                    <td align="right"><strong>Average : </strong></td>
                <?php endif;?>
                <?php if($cl_uptime->is_display): ?>
                     <td align="right"><strong><?=!empty($upArr) ? round(array_sum($upArr) / count($upArr) ,2) : 0;?></strong></td> 
                <?php endif;?>
                <?php if($cl_available_min->is_display): ?>
                    <td align="right"><strong><?=!empty($aminArr) ? round(array_sum($aminArr) / count($aminArr) ,2) : 0;?></strong></td> 
                <?php endif;?>
                <?php if($cl_planned_production->is_display): ?>
                    <td align="right"><strong><?=!empty($planpArr) ? round(array_sum($planpArr) / count($planpArr) ,2) : 0;?></strong></td>
                <?php endif;?>
                <?php if($cl_production_weight->is_display): ?>
                    <td align="right"><strong><?=!empty($weightArr) ? round(array_sum($weightArr) / count($weightArr) ,2) : 0;?></strong></td>
                <?php endif;?>
                <?php if($cl_actual_production->is_display): ?>
                    <td align="right"><strong><?=!empty($actualpArr) ? round(array_sum($actualpArr) / count($actualpArr) ,2) : 0;?></strong></td>
                <?php endif;?>
                <?php if($cl_actual_weight->is_display): ?>
                    <td align="right"><strong><?=!empty($actualwgArr) ? round(array_sum($actualwgArr) / count($actualwgArr) ,2) : 0;?></strong></td>
                <?php endif;?>
                <?php if($cl_actual_shot->is_display): ?>
                    <td align="right"><strong><?=!empty($shotsArr) ? round(array_sum($shotsArr) / count($shotsArr) ,2) : 0;?></strong></td>
                <?php endif;?>
                <?php if($cl_difference->is_display): ?>
                    <td align="right"><strong><?=!empty($diffArr) ? round(array_sum($diffArr) / count($diffArr) ,2) : 0;?></strong></td>
                <?php endif;?>
                <?php if($cl_achievement->is_display): ?>
                    <td align="right"><strong><?=$achivment_avg;?>%</strong></td>
                    <!-- <?=!empty($achivArr) ? round(array_sum($achivArr) / count($achivArr) ,2) : 0;?> -->
                <?php endif;?>
                <?php if($cl_total_rejection->is_display): ?>
                    <td align="right"><strong><?=!empty($rejecArr) ? round(array_sum($rejecArr) / count($rejecArr) ,2) : 0;?></strong></td>
                <?php endif;?>
                <?php if($cl_rejection_per->is_display): ?>
                    <td align="right"><strong><?=!empty($rejectprArr) ? round(array_sum($rejectprArr) / count($rejectprArr) ,2) : 0;?>%</strong></td>
                <?php endif;?>
                <?php if($cl_npa->is_display): ?>
                    <td align="right"><strong><?=!empty($npaArr) ? round(array_sum($npaArr) / count($npaArr) ,2) : 0;?></strong></td>
                <?php endif;?>
                <?php if($cl_stop_time->is_display): ?>
                    <td align="right"><strong><?=!empty($downtimeArr) ? round(array_sum($downtimeArr) / count($downtimeArr) ,2) : 0;?></strong></td>
                <?php endif;?>
                <?php if($cl_downtime_min->is_display): ?>
                    <td align="right"><strong><?=!empty($downtimeminArr) ? round(array_sum($downtimeminArr) / count($downtimeminArr) ,2) : 0;?></strong></td>
                <?php endif;?>
                <?php if($cl_downtime_per->is_display): ?>
                    <td align="right"><strong><?=!empty($downtimeperArr) ? round(array_sum($downtimeperArr) / count($downtimeperArr) ,2) : 0;?>%</strong></td>
                <?php endif;?>
                <?php if($cl_oee->is_display): ?>
                    <td align="right">
                        <strong>
                            <!-- <?=$oee_avg;?>% -->
                            <?=$oee_new_formula;?>%
                        </strong>
                    </td>
                <?php endif;?>
                <?php if($cl_availability->is_display): ?>
                    <td align="right">
                        <strong>
                            <!-- <?=$availability_avg;?>% -->
                            <?=$availability_average;?>%
                        </strong>
                    </td>
                <?php endif;?>
                <?php if($cl_performance->is_display): ?>
                    <td align="right">
                        <strong>
                            <!-- <?=$parformance_avg;?>% -->
                            <?=$performance_average;?>%
                        </strong>
                    </td>
                <?php endif;?>
                <?php if($cl_quality->is_display): ?>
                    <td align="right">
                        <strong>
                            <!-- <?=$qulity_avg;?>% -->
                            <?=$quality_average;?>%
                        </strong>
                    </td>
                <?php endif;?>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

<?php $this->load->view("layout/DatatableJsCss");?>
<script type="text/javascript">
    $('#sample_1').dataTable({
        scrollY: '400px', /* Adjust as needed */
        scrollX: true,
        scrollCollapse: true,
        dom: 'Bfrtip',
        order: [],
        "pageLength": 30,
        buttons: [
            {extend: 'excel', text: 'Excel'}  //'excel'
        ],
    });
</script>
