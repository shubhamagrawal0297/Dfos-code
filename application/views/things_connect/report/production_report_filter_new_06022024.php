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

    $total_pp = 0;$total_ap = 0;$total_df = 0;$total_ac = 0;$total_rj = 0;$total_rp = 0;$total_dt = 0;
    $total_dp = 0;$total_oe = 0;$total_ab = 0;$total_pt = 0;$total_qt = 0;$total_up = 0;$total_st = 0;
    $uptime_total = 0;$available_minutes = 0;$dtn = 0;$weight = 0;$acual_wg = 0; 
    $model_id = 0;
    $npa_count = 0;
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
        <?php if(!empty($dataList) && $dataList != false) : 
            $i_count = 0;$ac_count = 0;$rj_count = 0;$dt_count = 0;$d_count = 0;
            $qty_count = 0;$per_count = 0;$ava_count = 0; 
            ?>
            <?php foreach ($dataList as $key => $row) : ?> 
                <?php 
                    if(!empty($row->total_oee) && $row->total_oee > 0){
                        $i_count++;
                    }
                    if($row->achivement){
                        $ac_count++;
                    }
                    if($row->downtime_parcentage){
                        $dt_count++;
                    }
                    if($row->rejection_parc){
                        $rj_count++;
                    }
                    if($row->total_quality){
                        $qty_count++;
                    }
                    if($row->parformance_today){
                        $per_count++;
                    }
                    if($row->availability_total){
                        $ava_count++;
                    }
                    $actual_weight_new = (!empty($row->actual_production) ? ($row->actual_production * 9) : 0);
                    $weight = $weight + $row->production_weight;
                    $total_pp = $total_pp + $row->plan_production;
                    $total_ap = $total_ap + $row->actual_production;
                    $acual_wg = $acual_wg + $actual_weight_new;
                    $total_df = $total_df + $row->difference;
                    $total_st = $total_st + $row->total_shot;
                    $total_ac = $total_ac + $row->achivement;
                    $total_rj = $total_rj + $row->total_rejection;
                    $total_rp = $total_rp + $row->rejection_parc;
                    $total_dt = $total_dt + $row->total_downtime;
                    $total_dp = $total_dp + $row->downtime_parcentage;
                    $total_oe = $total_oe + $row->total_oee;
                    $total_ab = $total_ab + $row->availability_total;
                    $total_pt = $total_pt + $row->parformance_today;
                    $total_qt = $total_qt + $row->total_quality;
                    $uptime_total = $uptime_total + round($row->uptime);
                    $dtn = $dtn + $row->downtime_new;
                    $available_minutes = $available_minutes + $row->minutes_diff;
                    $npa_count = ($npa_count + (!empty($row->npa_time) ? $row->npa_time : 0));
                    if(!empty($row->model_id)){
                        $model_id = $row->model_id;
                    }

                    // $total_up = $total_up + $total_planned_production;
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
                    $dt_per = round(($dtn / $available_minutes) * 100 ,2);
                    $qulity = (!empty($total_qt) ? round($total_qt / $qty_count,2) : 0);
                    if($company_id == 113){
                        if(!empty($uptime_total) && !empty($total_ap)){
                            $ideal_cycle_time = $this->ThingsConnectModel->get_ideal_cycle_time_new($model_id,$resource_id);
                            // echo $this->db->last_query();
                            // $parformance_new = round(((($uptime_total * 60) / 50) / $total_ap) * 100 ,2);
                            $parformance_new = round(($total_ap / ($uptime_total / $ideal_cycle_time)) * 100,2);
                        }else{
                            $parformance_new = 0;
                        }
                        if(!empty($uptime_total) && !empty($available_minutes)){
                            $availability = round(($uptime_total / $available_minutes) * 100,2);
                        }else{
                            $availability = 0;
                        }
                        
                        $oee_sum = round(($availability * $parformance_new * $qulity) / 10000,2);
                    }else{
                        $parformance_new = (!empty($total_pt) ? round($total_pt / $per_count,2) : 0);
                        $availability = (!empty($total_ab) ? round($total_ab / $ava_count,2) : 0);
                        $oee_sum = (!empty($total_oe) ? round($total_oe / $i_count,2) : 0);

                    }
                ?>
                <?php if($cl_date->is_display): ?>
                    <td>&nbsp;<?='Ideal cycle time = '.$ideal_cycle_time;?></td> 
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
                     <td align="right"><?=$uptime_total;?></td> 
                <?php endif;?>
                <?php if($cl_available_min->is_display): ?>
                    <td align="right"><?=$available_minutes;?></td> 
                <?php endif;?>
                <?php if($cl_planned_production->is_display): ?>
                    <td align="right"><strong><?=round($total_pp);?></strong></td>
                <?php endif;?>
                <?php if($cl_production_weight->is_display): ?>
                    <td align="right"><strong><?=$weight ?? 0;?></strong></td>
                <?php endif;?>
                <?php if($cl_actual_production->is_display): ?>
                    <td align="right"><strong><?=round($total_ap);?></strong></td>
                <?php endif;?>
                <?php if($cl_actual_weight->is_display): ?>
                    <td align="right"><strong><?=round($acual_wg);?></strong></td>
                <?php endif;?>
                <?php if($cl_actual_shot->is_display): ?>
                    <td align="right"><strong><?=round($total_st);?></strong></td>
                <?php endif;?>
                <?php if($cl_difference->is_display): ?>
                    <td align="right"><strong><?=round($total_df);?></strong></td>
                <?php endif;?>
                <?php if($cl_achievement->is_display): ?>
                    <td align="right"><strong><?=(!empty($total_ac) ? round($total_ac / $ac_count,2) : 0);?> %</strong></td>
                <?php endif;?>
                <?php if($cl_total_rejection->is_display): ?>
                    <td align="right"><strong><?=$total_rj;?></strong></td>
                <?php endif;?>
                <?php if($cl_rejection_per->is_display): ?>
                    <td align="right"><strong><?=(!empty($total_rp) ? round($total_rp / $rj_count,2) : 0);?> %</strong></td>
                <?php endif;?>
                <?php if($cl_npa->is_display): ?>
                    <td align="right"><strong><?=$npa_count;?></strong></td>
                <?php endif;?>
                <?php if($cl_stop_time->is_display): ?>
                    <td align="right"><strong><?=$total_dt;?></strong></td>
                <?php endif;?>
                <?php if($cl_downtime_min->is_display): ?>
                    <td align="right"><strong><?=$dtn;?></strong></td>
                <?php endif;?>
                <?php if($cl_downtime_per->is_display): ?>
                    <td align="right"><strong><?=(!empty($dt_per) ? $dt_per : 0);?> %</strong></td>
                <?php endif;?>
                <?php if($cl_oee->is_display): ?>
                    <td align="right"><strong><?=(!empty($oee_sum) ? round($oee_sum,2) : 0);?> %</strong></td>
                <?php endif;?>
                <?php if($cl_availability->is_display): ?>
                    <td align="right"><strong><?=(!empty($availability) ? round($availability,2) : 0);?> %</strong></td>
                <?php endif;?>
                <?php if($cl_performance->is_display): ?>
                    <td align="right"><strong><?=(!empty($parformance_new) ? round($parformance_new,2) : 0);?> %</strong></td>
                <?php endif;?>
                <?php if($cl_quality->is_display): ?>
                    <td align="right"><strong><?=(!empty($qulity) ? round($qulity,2) : 0);?> %</strong></td>
                <?php endif;?>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

<?php $this->load->view("layout/DatatableJsCss");?>
<script type="text/javascript">
    $('#sample_1').dataTable({
        dom: 'Bfrtip',
        order: [],
        "pageLength": 26,
        buttons: [
            {extend: 'excel', text: 'Excel'}  //'excel'
        ],
    });
</script>
