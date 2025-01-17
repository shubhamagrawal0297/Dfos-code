<?php $total_pp = 0;$total_ap = 0;$total_df = 0;$total_ac = 0;$total_rj = 0;$total_rp = 0;$total_dt = 0;$total_dp = 0;$total_oe = 0;$total_ab = 0;$total_pt = 0;$total_qt = 0;$total_up = 0; ?>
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
            <!-- <th>Shift</th> -->
            <td>Sr.No.</td>
            <th>Machine Name</th>
            <th>Date</th>
            <th>Hour</th>
            <th>SKU/Model</th>
            <th>Start Date</th>
            <th>End Date</th>
            <th>Total Planned Production</th>
            <th>Planned Production / Min</th>
            <th>Total Available Min</th>
            <th>NPA</th>
        </tr>
    </thead>
    <tbody>
        <?php 
        if(!empty($shift_hours)){
            $d_count = 0;$sr_no = 0;
            foreach ($shift_hours as $key => $srow) {  
                $i_count++;
                $minutes_diff = !empty($srow->MinuteDiff) ? $srow->MinuteDiff : 0;
                $hourly_prod = 0;
               
                $active_cavities = 1;
                $mould_name = '';
                $reason_hours = !empty($srow->hour_start_time) ? date('H',strtotime($srow->hour_start_time)) : 0;
                $next_day = date('Y-m-d',strtotime($fromdate.'+1 day'));
                if($d_count > 0){
                    $todate = date('Y-m-d H:i:s',strtotime($next_day.' '.$srow->hour_end_time));
                    $formdate = date('Y-m-d H:i:s',strtotime($next_day.' '.$srow->hour_start_time));
                }else{
                    if(strtotime($srow->hour_start_time) >  strtotime($srow->hour_end_time) || $srow->hour_end_time == '23:59:59' ){
                        if($srow->hour_end_time == '23:59:59'){
                            $todate = date('Y-m-d H:i:s',strtotime($fromdate.' '.$srow->hour_end_time));
                        }else{
                            $todate = date('Y-m-d H:i:s',strtotime($next_day.' '.$srow->hour_end_time));
                        }
                        $d_count++;
                    }else{
                        $todate = date('Y-m-d H:i:s',strtotime($fromdate.' '.$srow->hour_end_time));
                    }
                    $formdate = date('Y-m-d H:i:s',strtotime($fromdate.' '.$srow->hour_start_time));
                }

                // echo "<pre>";
                // print_r($plannedProd_data);

                $shift_running_time = 0;
                if(strtotime($todate) <= strtotime(CURRENT_DATETIME)){
                    $shift_running_time = $minutes_diff;
                }

                $arr_arg = array("resource_id"=>$resource_id,"fromdate"=>$formdate,"todate"=>$todate,"planned_type"=>$planned_type);
                $plannedProd_data = $this->ThingsConnectModel->getplanned_list($arr_arg);
                // echo $this->db->last_query().'<br><br>';
                if(!empty($plannedProd_data)) {
                    foreach ($plannedProd_data as $pkey => $prow) {    
                        $model_id = !empty($prow->mould_id) ? $prow->mould_id : 0;
                        $model_data = $this->SitefunctionIot->get_data_by_id("tbl_mould_planning","mould_id",$model_id,"*",array(),"","","","row");
                        $mould_name = !empty($model_data) ? $model_data->mould_name : '';
                        $active_cavities = !empty($model_data) ? $model_data->active_cavities : 1;
                        $ideal_cycle_time = !empty($model_data) ? round($model_data->ideal_cycle_time / 60000 ,2) : 1;

                        $planproduction = !empty($prow->total_plan_production) ? $prow->total_plan_production : 0;
                        $total_minutes_active = $this->DigitalTwinModel->get_minutes_diff($model_id,$prow->start_time,$prow->start_date,$prow->end_time,$prow->end_date,$this->company_id);
                        
                        $sr_no++;
                        $starttimeWorking = "";
                        $endtimeWorking = "";
                        if(strtotime($formdate) > strtotime($prow->start_date.' '.$prow->start_time)){
                            $starttimeWorking = $formdate; 
                        }else{
                            $starttimeWorking = $prow->start_date.' '.$prow->start_time; 
                        }

                        if(strtotime($todate) < strtotime($prow->end_date.' '.$prow->end_time)){
                            $endtimeWorking = $todate; 
                        }else{
                            $endtimeWorking = $prow->end_date.' '.$prow->end_time; 
                        }

                        $to_time = strtotime($endtimeWorking);
                        $from_time = strtotime($starttimeWorking);
                        $working_minutes = round(abs($to_time - $from_time) / 60);
                        $hourl_production = round(($working_minutes / $ideal_cycle_time) * $active_cavities,2);
                        $tt_prod = round($hourl_production / $working_minutes,2);



            ?>
            <tr>
                <td><?=$sr_no;?></td>
                <td><?=$resource->location_name;?></td>
                <td><?=date('Y-m-d',strtotime($formdate));?></td>
                <td><?=$srow->hour_start_time;?> - <?=$srow->hour_end_time;?></td>
                <td><?=$mould_name;?></td>
                <td><?=$starttimeWorking?></td>
                <td><?=$endtimeWorking?></td>
                <td align="right"><?=$hourl_production;?></td>
                <td align="right"><?=$tt_prod;?></td>
                <td align="right"><?=$working_minutes;?></td>
                <td align="right"><?=$srow->npa_time;?></td>
            </tr>
            <?php 
                }
            }
        } ?>
    <?php  }  ?>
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
