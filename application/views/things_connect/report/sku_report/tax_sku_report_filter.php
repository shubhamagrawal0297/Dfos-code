<style type="text/css">
    table#sample_1 > thead th{
        max-width: 200px;
        min-width: 100px;
    }
    table#sample_1 > tbody td{
        max-width: 200px;
        min-width: 100px;
    }
</style>
<table id="sample_1" class="table-bordered display nowrap" style="width:100%">
    <thead>
        <tr>
            <th>SKU</th>
            <th>Details</th>
            <?php for ( $i = $startTime; $i <= $endTime; $i = $i + 86400 ) { 
                $shift_date = date('Y-m-d', $i);?>
                <th><?=$shift_date;?></th>
            <?php } ?>
        </tr>
    </thead>
    <tbody>

        <?php 
        if(!empty($plann_data)) {
            $total_plan = count($plann_data);
            $datacount = 0;
            foreach ($plann_data as $key => $row) {
                $datacount++;
                $planned_array = array();$actual_array = array();
                $model_id = $row->mould_id ?? 0;
                $mould_name = $row->mould_name ?? 0;
                $active_cavities = $row->active_cavities ?? 0;
                // $ideal_cycle_time = $row->ideal_cycle_time ?? 0;
                $report_date = $row->report_date ?? 0;
                $model_data = $this->SitefunctionIot->get_data_by_id("tbl_mould_planning","mould_id",$model_id,"*",array(),"","","","row");
                $cavity_weight = !empty($model_data) && $model_data->cavity_weight > 0 ? round($model_data->cavity_weight / 1000,7) : 1;
                ?>
            
                <tr>
                   <td><?=$mould_name;?></td>
                   <th>Total Ok</th>
                   <?php for ( $i = $startTime; $i <= $endTime; $i = $i + 86400 ) {  
                        $shift_date = date('Y-m-d', $i);
                        $start_date = $shift_date.' '.$shift_starttime;
                        $end_date = date("Y-m-d H:i:s", strtotime('+'.$shift_hours.' hours', strtotime($start_date)));
                         $plann_dateList = $this->SitefunctionIot->get_production_row($resource_id,$model_id,$shift_date);
                        if(!empty($plann_dateList) && $plann_dateList != false){
                            $plan_starttime = !empty($plann_dateList) ? $plann_dateList->starttime : '';
                            $plan_endtime = !empty($plann_dateList) ? $plann_dateList->endtime : '';
                            $array_arg = array("tablename"=>$tablename,"tag_id"=>$tag_id,"production_tag"=>$production_tag,"fromdate"=>$plan_starttime,"todate"=>$plan_endtime,);
                            $tag_data = $this->IOTModel->get_count_bool_data($array_arg);
                            $reason_date = !empty($tag_data) && !empty($tag_data->shift_time) ? date('Y-m-d',strtotime($tag_data->shift_time)) : $shift_date;
                            $array_arg_new = array("resource_id"=>$resource_id,"tag_id"=>substr($tag_id, 3),"reason_date"=>$reason_date);
                            $rejection_qty = $this->SitefunctionIot->rejected_qty($array_arg_new);
                            $total_rejection = !empty($rejection_qty) ? $rejection_qty : 0;
                            // $actual_production = !empty($tag_data->$production_tag) ? $tag_data->$production_tag * $active_cavities : 0;
                            $actual_production = !empty($tag_data->$production_tag) ? round($tag_data->$production_tag * $cavity_weight,2) : 0;
                            
                            $okay_production = $actual_production - $total_rejection;
                        }else{
                            $okay_production = 0;
                        }
                        ?>
                        <td><?=($okay_production); ?></td>
                    <?php  } ?>
                </tr>
               <tr>
                   <td><?=$mould_name;?></td>
                   <th>Machine</th>
                   <?php for ( $i = $startTime; $i <= $endTime; $i = $i + 86400 ) {  
                        $shift_date = date('Y-m-d', $i);?>
                        <td><?=$locaiton->location_name ?? ''; ?></td>
                    <?php  } ?>
               </tr>
               <tr>
                   <td><?=$mould_name;?></td>
                   <th>Avg Cycle Time</th>
                   <?php for ( $i = $startTime; $i <= $endTime; $i = $i + 86400 ) {  
                        $shift_date = date('Y-m-d', $i);
                        $ideal_cycle_time = $this->ThingsConnectModel->idealCycleTime($resource_id,$shift_date);
                        $daywiseAvgCycle = !empty($ideal_cycle_time) ? $ideal_cycle_time : 0;
                        ?>
                        <td><?=$daywiseAvgCycle; ?></td>
                    <?php  } ?>
               </tr>
               <tr>
                   <td><?=$mould_name;?></td>
                   <th>Planned</th>
                   <?php for ( $i = $startTime; $i <= $endTime; $i = $i + 86400 ) {  
                        $shift_date = date('Y-m-d', $i);
                        $result_plant = $this->SitefunctionIot->get_data_by_id("tbl_production_planning_data","resource_id",$resource_id,"SUM(total_plan_production) AS total_plan_production,SUM(available_minutes) AS available_minutes",array("DATE(report_date)"=>$shift_date,"production_status"=>"0","model_id"=>$model_id),"","","","row");
                        $available_minutes = !empty($result_plant) ? round($result_plant->available_minutes) : 0;
                        $hourly_prod = round($cavity_weight * $available_minutes,2);

                        // $hourly_prod = !empty($result_plant) ? round($result_plant->total_plan_production) : 0;
                        $planned_array[$shift_date] = $hourly_prod;
                        ?>
                        <td><?=$hourly_prod ?? 0; ?></td>
                    <?php  } ?>
               </tr>
               <tr>
                   <td><?=$mould_name;?></td>
                   <th>Actual</th>
                   <?php for ( $i = $startTime; $i <= $endTime; $i = $i + 86400 ) {  
                        $shift_date = date('Y-m-d', $i);
                        $start_date = $shift_date.' '.$shift_starttime;
                        $end_date = date("Y-m-d H:i:s", strtotime('+'.$shift_hours.' hours', strtotime($start_date)));

                        $plann_dateList = $this->SitefunctionIot->get_production_row($resource_id,$model_id,$shift_date);
                        if(!empty($plann_dateList) && $plann_dateList != false){

                            $plan_starttime = !empty($plann_dateList) ? $plann_dateList->starttime : '';
                            $plan_endtime = !empty($plann_dateList) ? $plann_dateList->endtime : '';
                            $array_arg = array("tablename"=>$tablename,"tag_id"=>$tag_id,"production_tag"=>$production_tag,"fromdate"=>$plan_starttime,"todate"=>$plan_endtime,);
                            $tag_data = $this->IOTModel->get_count_bool_data($array_arg);
                            $actual_production = !empty($tag_data->$production_tag) ? round($tag_data->$production_tag * $cavity_weight,2) : 0;

                            // $actual_production = !empty($tag_data->$production_tag) ? $tag_data->$production_tag * $active_cavities : 0;
                        }else{
                            $actual_production = 0;
                        }
                        $actual_array[$shift_date] = $actual_production;
                        ?>
                        <td><?=$actual_production ?? 0; ?></td>
                    <?php  } ?>

               </tr>
               <tr>
                   <td><?=$mould_name;?></td>
                   <th>Difference</th>
                    <?php for ( $i = $startTime; $i <= $endTime; $i = $i + 86400 ) {  
                        $shift_date = date('Y-m-d', $i);
                        $planned = $planned_array[$shift_date] ?? 0;
                        $actual = $actual_array[$shift_date] ?? 0;
                        $diff_prod = $actual - $planned;
                        ?>
                        <td><?=$diff_prod ?? 0; ?></td>
                    <?php  } ?>
               </tr> 
               <?php if($datacount < $total_plan ) : ?>
                <tr style="background: rgb(30,62,158) !important;border: 0;color: white;">
                    <th>SKU</th>
                    <th>Details</th>
                    <?php for ( $i = $startTime; $i <= $endTime; $i = $i + 86400 ) { 
                        $shift_date = date('Y-m-d', $i);?>
                        <th><?=$shift_date;?></th>
                    <?php } ?>
                </tr>
                <?php endif; ?>
            <?php 
            }
        }
        
        ?>
      
    </tbody>
</table>
<?php $this->load->view("layout/DatatableJsCss");?>
<script type="text/javascript">
    $('#sample_1').dataTable({
        "bPaginate": false,
        "bInfo": false,
        "ordering": false,
        searching: false,
        dom: 'Bfrtip',
        order: [],
        buttons: [
            {extend: 'excel', text: 'Excel'}  //'excel'
        ],
    });
</script>

