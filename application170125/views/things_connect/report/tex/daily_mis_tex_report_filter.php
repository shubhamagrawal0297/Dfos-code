<?php $total_pp = 0;$total_ap = 0;$total_df = 0;$total_ac = 0;$total_rj = 0;$total_rp = 0;$total_dt = 0;$total_dp = 0;$total_oe = 0;$total_ab = 0;$total_pt = 0;$total_qt = 0;$total_up = 0;$shots_total = 0;$dwtime = 0;$pweight = 0;?>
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
            <th>Fromdate</th>
            <th>Todate</th>
            <th>Line</th>
            <th>Model</th>
            <th>FG/SAP Code</th>
            <th>Planned Production Weight (Kg)</th>
            <!-- <th>Production Weight</th> -->
            <th>Actual Production Weight (Kg)</th>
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
            <th>Quality %</th>
        </tr>
    </thead>
    <tbody>
       
        <?php 
        if(!empty($data_array) ){
            $ac_count = 0;$rj_count = 0;$dt_count = 0;
            $i_counter = 0;
            $avilab_i = 0;$par_i = 0;$qut_i = 0;
            foreach ($data_array as $key => $row) { ?>
                <tr>
                    <td><?=$row->shift_date;?></td>
                    <td><?=$row->md_starttime;?></td>
                    <td><?=$row->md_endtime;?></td>
                    <td><?=$row->machine_name;?></td>
                    <td><?=$row->mould_name;?></td>
                    <td><?=$row->sap_code;?></td>
                    <td align="right"><?=round($row->total_planned_production,2);?></td>
                    <!-- <td align="right"><?=$row->production_weight ?? 0;?></td> -->
                    <td align="right"><?=round($row->total_actual_production,2);?></td>
                    <td align="right"><?=round($row->avaliable_minutes);?></td>
                    <td align="right"><?=!empty($row->total_shot) ? round($row->total_shot) : 0;?></td>
                    <td align="right"><?=round($row->total_difference);?></td>
                    <td align="right"><?=$row->total_achivement;?></td>
                    <td align="right"><?=round($row->total_rejection);?></td>
                    <td align="right"><?=$row->rejection_parcentage;?></td>
                    <!-- <td><?=$row->rejection_reason;?></td> -->
                    <td style="padding: 0;">
                        <?php if(!empty($row->rejection_array)) : ?>
                            <?php foreach ($row->rejection_array as $rkey => $rrow) : ?>
                                <p><?=$rrow->rejection_quantity;?> = <?=$rrow->rejection_reason;?></p>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </td>

                    <td align="right"><?=round($row->total_downtime);?></td>
                    <td align="right"><?=round($row->downtime_new);?></td>
                    <td align="right"><?=$row->downtime_parcentage;?></td>
                    <td style="padding: 0;">
                        <?=$row->downtime_array;?>
                    </td>
                    <td align="right"><?=round($row->total_oee,2);?></td>
                    <td align="right"><?=$row->availability_total;?></td>
                    <td align="right"><?=$row->parformance_today;?></td>
                    <td align="right"><?=$row->total_quality;?></td>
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
                $total_pp = $total_pp + round($row->total_planned_production,2);
                // $pweight = $pweight + $row->production_weight;
                $total_ap = $total_ap + round($row->total_actual_production,2);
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
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td align="right"><strong>Total : </strong></td>
                <td align="right"><?=$total_pp;?></td>
                <!-- <td align="right"><?=$pweight;?></td> -->
                <td align="right"><?=$total_ap;?></td>
                <td align="right"><?=$total_up;?></td>
                <td align="right"><?=$shots_total;?></td>
                <td align="right"><?=$total_df;?></td>
                <td align="right"><?=($total_ac > 0 ? round($total_ac / $ac_count,2) : 0);?></td>
                <td align="right"><?=$total_rj;?></td>
                <td align="right"><?=($total_rp > 0 ? round($total_rp / $rj_count,2) : 0);?></td>
                <td align="right"></td>
                <td align="right"><?=$total_dt;?></td>
                <td align="right"><?=$dwtime;?></td>
                <td align="right"><?=($total_dp > 0 ? round($total_dp / $dt_count,2) : 0);?></td>
                <td align="right"></td>
                <td align="right"><?=($total_oe > 0 ? round($total_oe / $i_counter,2) : 0);?></td>
                <td align="right"><?=($total_ab > 0 ? round($total_ab / $avilab_i,2) : 0);?></td>
                <td align="right"><?=($total_pt > 0 ? round($total_pt / $par_i,2) : 0);?></td>
                <td align="right"><?=($total_qt > 0 ? round($total_qt / $qut_i,2) : 0);?></td>
            </tr>
            <?php  
        } ?>
    </tbody>
</table>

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

