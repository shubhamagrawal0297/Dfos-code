<?php $total_pp = 0;$total_ap = 0;$total_df = 0;$total_ac = 0;$total_rj = 0;$total_rp = 0;$total_dt = 0;$total_dp = 0;$total_oe = 0;$total_ab = 0;$total_pt = 0;$total_qt = 0;$total_up = 0;$total_st = 0;$uptime_total = 0;$available_minutes = 0;$dtn = 0;$weight = 0; ?>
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
            <th>Date</th>
            <th>Shift</th>
            <th>Hour</th>
            <th>Line</th>
            <th>Model</th>
            <th>FG/SAP Code</th>
            <th>Uptime</th>
            <th>Available Min</th>
            <th>Planned Production Weight (Kg)</th>
            <!-- <th>Planned Production Weight</th> -->
            <th>Actual Production Weight (Kg)</th>
            <!-- <th>Actual Shot</th> -->
            <th>Difference</th>
            <th>%Achievement</th>
            <!-- <th>Total Rejection</th>
            <th>Rejection %</th> -->
            <th>Stop time.</th>
            <th>Downtime (min.)</th>
            <th>Downtime %</th>
            <th>OEE %</th>
            <th>Availability %</th>
            <th>Performance %</th>
            <th>Quality %</th>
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
                    $total_pp = $total_pp + $row->plan_production;
                    $total_ap = $total_ap + $row->actual_production;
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
                    $uptime_total = $uptime_total + $row->uptime;
                    $dtn = $dtn + $row->downtime_new;
                    $available_minutes = $available_minutes + $row->minutes_diff;
                 ?>
                <tr>
                    <td><?=$row->fromdate ?? ''?></td>
                    <td><?=$row->shift_name ?? ''?></td>
                    <td><?=$row->shift_hours ?? ''?></td>
                    <td><?=$row->location_name ?? ''?></td>
                    <td><?=$row->model_name ?? ''?></td>
                    <td><?=$row->sap_code ?? '';?></td>
                    <td align="right"><?=$row->uptime ?? ''?></td>
                    <td align="right"><?=$row->minutes_diff;?></td>
                    <td align="right"><?=round($row->plan_production,2)?></td>
                    <td align="right"><?=round($row->actual_production,2)?></td>
                    <td align="right"><?=$row->difference ?? ''?></td>
                    <td align="right"><?=$row->achivement ?? ''?></td>
                    <td align="right"><?=$row->total_downtime ?? ''?></td>
                    <td align="right"><?=$row->downtime_new ?? ''?></td>
                    <td align="right"><?=$row->downtime_parcentage ?? ''?></td>
                    <td align="right"><?=$row->total_oee ?? ''?></td>
                    <td align="right"><?=$row->availability_total ?? ''?></td>
                    <td align="right"><?=$row->parformance_today ?? ''?></td>
                    <td align="right"><?=$row->total_quality ?? ''?></td>
                </tr>
            <?php endforeach; ?>
            <tr>
                <td>&nbsp;</td> 
                <td>&nbsp;</td> 
                <td>&nbsp;</td> 
                <td>&nbsp;</td> 
                <td>&nbsp;</td> 
                <td align="right"><strong>Total : </strong></td>
                <td align="right"><?=$uptime_total;?></td> 
                <td align="right"><?=$available_minutes;?></td> 
                <td align="right"><strong><?=round($total_pp,2);?></strong></td>
                <td align="right"><strong><?=round($total_ap,2);?></strong></td>
                <td align="right"><strong><?=round($total_df,2);?></strong></td>
                <td align="right"><strong><?=(!empty($total_ac) ? round($total_ac / $ac_count,2) : 0);?> %</strong></td>
                <td align="right"><strong><?=$total_dt;?></strong></td>
                <td align="right"><strong><?=$dtn;?></strong></td>
                <td align="right"><strong><?=(!empty($total_dp) ? round($total_dp / $dt_count,2) : 0);?> %</strong></td>
                <td align="right"><strong><?=(!empty($total_oe) ? round($total_oe / $i_count,2) : 0);?> %</strong></td>
                <td align="right"><strong><?=(!empty($total_ab) ? round($total_ab / $ava_count,2) : 0);?> %</strong></td>
                <td align="right"><strong><?=(!empty($total_pt) ? round($total_pt / $per_count,2) : 0);?> %</strong></td>
                <td align="right"><strong><?=(!empty($total_qt) ? round($total_qt / $qty_count,2) : 0);?> %</strong></td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

<?php $this->load->view("layout/DatatableJsCss");?>
<script type="text/javascript">
    $('#sample_1').dataTable({
        dom: 'Bfrtip',
        order: [],
        "pageLength": 25,
        buttons: [
            {extend: 'excel', text: 'Excel'}  //'excel'
        ],
    });
</script>
