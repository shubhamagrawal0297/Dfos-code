<?php $total_pp = 0;$total_ap = 0;$total_df = 0;$total_ac = 0;$total_rj = 0;$total_rp = 0;$total_dt = 0;$total_dp = 0;$total_oe = 0;$total_ab = 0;$total_pt = 0;$total_qt = 0;$total_up = 0;$total_st = 0; ?>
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
            <th>Total Planned Production</th>
            <th>Total Actual Production</th>
            <th>Actual Shot</th>
            <th>Difference</th>
            <th>%Achievement</th>
            <th>Total Rejection</th>
            <th>Rejection %</th>
            <th>Downtime (min.)</th>
            <th>Downtime %</th>
            <th>OEE %</th>
            <th>Availability %</th>
            <th>Performance %</th>
            <th>Quality %</th>
            <!-- <th>Uptime</th> -->
        </tr>
    </thead>
    <tbody>
        <?php 
        if(!empty($shift_hours)){
            $i_count = 0;
            $ac_count = 0;
            $rj_count = 0;
            $dt_count = 0;
            $d_count = 0;
        // echo "<pre>";print_r($shift_hours);exit();
        foreach ($shift_hours as $key => $srow) {  
            
            $npa_time = $srow->npa_time ?? 0;
            $minutes_diff = !empty($srow->MinuteDiff) ? $srow->MinuteDiff : 0;
            $hourly_prod = 0;
            $arr_arg = array("resource_id"=>$resource_id,"fromdate"=>$fromdate);
            $plannedProd_data = $this->ThingsConnectModel->getPlannedProduction($arr_arg);
            // echo $this->db->last_query().'<br>';
            $active_cavities = 1;
            $mould_name = '';
            if(!empty($plannedProd_data)){
                $model_id = !empty($plannedProd_data->mould_id) ? $plannedProd_data->mould_id : 0;
                $model_data = $this->SitefunctionIot->get_data_by_id("tbl_mould_planning","mould_id",$model_id,"*",array(),"","","","row");
                $mould_name = !empty($model_data) ? $model_data->mould_name : '';
                $active_cavities = !empty($model_data) ? $model_data->active_cavities : 1;
                $pln_p = !empty($plannedProd_data->total_plan_production) ? $plannedProd_data->total_plan_production : 0;

                $p_start_time = !empty($plannedProd_data->start_time) ? $plannedProd_data->start_time : '00:00:00';
                $p_start_date = !empty($plannedProd_data->start_date) ? $plannedProd_data->start_date : date("Y-m-d");
                $p_end_time = !empty($plannedProd_data->end_time) ? $plannedProd_data->end_time : '00:00:00';
                $p_end_date = !empty($plannedProd_data->end_date) ? $plannedProd_data->end_date : date("Y-m-d");
                $total_minutes_active = $this->DigitalTwinModel->get_minutes_diff($model_id,$p_start_time,$p_start_date,$p_end_time,$p_end_date,$this->company_id);
                // echo $this->db->last_query().'<br>';
                if($total_minutes_active > 0){
                    $tt_prod = round($pln_p / $total_minutes_active,2);
                    // $hourly_prod = $tt_prod * $minutes_diff;
                }
            }
            // print_r($hourly_prod);
              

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
            $shift_running_time = 0;
            if(strtotime($todate) <= strtotime(CURRENT_DATETIME)){
                $shift_running_time = $minutes_diff;
            }else{
                if(strtotime($formdate) <= strtotime(CURRENT_DATETIME)){
                    $totime = strtotime(CURRENT_DATETIME);
                    $fromtime = strtotime($formdate);
                    $shift_running_time = round((abs($totime - $fromtime) / 60) - $npa_time,2);
                }
            }
            $total_shot = $this->ThingsConnectModel->getActualShotFilter($resource_id,$production_tag,$formdate,$todate);
            $result_plant = $this->SitefunctionIot->get_data_by_id("tbl_production_planning_data","resource_id",$resource_id,"SUM(total_plan_production) AS total_plan_production",array("DATE(report_date)"=>$fromdate,"production_status"=>"0","shift_hour_start"=>$srow->hour_start_time,"shift_hour_end"=>$srow->hour_end_time),"","","","row");
            $hourly_prod = !empty($result_plant) ? $result_plant->total_plan_production : 0;

            $plant_list = $this->SitefunctionIot->get_data_by_id("tbl_production_planning_data","resource_id",$resource_id,"model_id,mould_name,total_plan_production,starttime_working,endtime_working",array("DATE(report_date)"=>$fromdate,"production_status"=>"0","shift_hour_start"=>$srow->hour_start_time,"shift_hour_end"=>$srow->hour_end_time));
            // echo "<pre>";print_r($plant_list);

            // echo $this->db->last_query();
            // echo "<pre>";


            $array_arg = array("table_name"=>$tablename,"fromdate"=>$formdate,"todate"=>$todate,"tag_id"=>$tag_id,"tag_status"=>"1");
            $total_timeup = $this->IOTModel->getUptime($array_arg);

            $array_downtime= array("table_name"=>$tablename,"fromdate"=>$formdate,"todate"=>$todate,"tag_id"=>$tag_id,"tag_status"=>"0");
            $downtime = $this->IOTModel->getUptime($array_downtime);
            // echo $this->db->last_query();echo "<br>";
            $total_downtime = !empty($downtime) ? $downtime - $npa_time : 0;
            $count_downtime = $this->SitefunctionIot->get_downtime_count($resource_id,$fromdate,$srow->id);
            $downtime_parcentage = 0;
            $total_downtime_count = 0;
            if($total_downtime > 0 && $hourly_prod > 0){
                $downtimecount = !empty($count_downtime) ? $count_downtime : 0;
                $total_downtime_count = $total_downtime + $downtimecount;
                // echo 'downtime = '.$total_downtime_count.'<br>';
                $minutes_diff = $minutes_diff > 0 ? $minutes_diff : 1;

                $downtime_parcentage  = round((($total_downtime / $minutes_diff)  * 100),2);
                $dt_count++;
            }
            $todayuptime = !empty($total_timeup) ? $total_timeup : 0;

            $array_arg2 = array("tablename"=>$tablename,"tag_id"=>$tag_id,"production_tag"=>$production_tag,"fromdate"=>$formdate,"todate"=>$todate,);
            $tag_data = $this->IOTModel->get_count_bool_data($array_arg2);
            $actual_production = !empty($tag_data->$production_tag) ? $tag_data->$production_tag * $active_cavities : 0;
            $total_today_production = !empty($tag_data->$production_tag) ? $tag_data->$production_tag : 0;
            $difference =  $hourly_prod - $actual_production;


            $reason_date = !empty($tag_data) ? date('Y-m-d',strtotime($tag_data->shift_time)) : '';
            $array_arg_new = array("resource_id"=>$resource_id,"tag_id"=>$tagid,"reason_date"=>$reason_date,"reason_hour"=>$reason_hours,"hour_id"=>$srow->id);
            $rejection_qty = $this->SitefunctionIot->rejected_qty($array_arg_new);

            $total_rejection = !empty($rejection_qty) ? $rejection_qty : 0;
            $rejection_parc = 0;
            if($total_rejection > 0){
                $rj_count++;
                $actualProd = $actual_production > 0 ? $actual_production : 1;
                $rejection_parc = round((($total_rejection / $actualProd) * 100),2);
            }

            $availability_total = 0;
            if(!empty($hourly_prod)){
                $shiftruninng = !empty($shift_running_time) ? $shift_running_time : 1;
                $availability_total = round((($todayuptime / $shiftruninng) * 100),2);
            }
            $parformance_today = 0;
            $ideal_cycle_time = $this->ThingsConnectModel->idealCycleTime($resource_id,$fromdate);
            // echo $this->db->last_query().'<br>';
            // echo $ideal_cycle_time.'<br>';
            if(!empty($ideal_cycle_time) && !empty($todayuptime)){
                // $totaltimeup = !empty($total_planned_production) ? $total_planned_production : 0;
                $production_tag_data = !empty($total_today_production) ? $total_today_production : 1;
                $parformance_today = round(((($ideal_cycle_time * $production_tag_data) / $todayuptime) * 100),2);
            }
            $total_quality = 0;
            if(!empty($total_today_production)){
                // $trjec = !empty($total_rejection) ? $total_rejection : 1;
                $total_quality = round(((($total_today_production - $total_rejection) / $total_today_production) * 100),2);
            }
            $achivement = 0;
            $achivetotal = 0;
            if(!empty($hourly_prod) && !empty($actual_production)){
                $ac_count++;
                $achivement = round(round($actual_production) / round($hourly_prod) * 100);
            }
            // $total_oee = 0;
            $total_oee = round(($availability_total * $parformance_today * $total_quality) / 10000,2); //
            if(!empty($total_oee) && $total_oee > 0){
                $i_count++;
            }
            $total_pp = $total_pp + $hourly_prod;
            $total_ap = $total_ap + $actual_production;
            $total_df = $total_df + $difference;
            $total_st = $total_st + $total_shot;
            $total_ac = $total_ac + $achivement;
            $total_rj = $total_rj + $total_rejection;
            $total_rp = $total_rp + $rejection_parc;
            $total_dt = $total_dt + $total_downtime_count;
            $total_dp = $total_dp + $downtime_parcentage;
            $total_oe = $total_oe + $total_oee;
            $total_ab = $total_ab + $availability_total;
            $total_pt = $total_pt + $parformance_today;
            $total_qt = $total_qt + $total_quality;
            $total_up = $total_up + $total_planned_production;
            ?>

            <tr>
                <td><?=$fromdate;?></td>
                <td><?=$srow->shift_name;?></td>
                <td><?=$srow->hour_start_time;?> - <?=$srow->hour_end_time;?></td>
                <td><?=$resource->location_name;?></td>
                <?php if(!empty($plant_list) && count($plant_list) > 1) : ?>
                <td style="padding:0;">
                    <table class="table table-bordered" style="width: 50%; margin-bottom: 0;">
                        <?php foreach ($plant_list as $pkey => $prow) : ?>
                            <tr>
                                <td><?=$prow->mould_name;?></td>
                                <td><?=$prow->total_plan_production;?></td>
                            </tr>
                        <?php endforeach; ?>
                    </table>
                </td>
                <?php else : ?>
                    <td><?=$mould_name;?></td>
                <?php endif;?>
                <td align="right"><?=round($hourly_prod);?></td>
                <td align="right"><?=round($actual_production);?></td>
                <td align="right"><?=!empty($total_shot) ? round($total_shot) : 0;?></td>
                <td align="right"><?=round($difference);?></td>
                <td align="right"><?=$achivement;?></td>
                <td align="right"><?=$total_rejection;?></td>
                <td align="right"><?=$rejection_parc;?></td>
                <!-- <td align="right"><?=$total_downtime;?></td> -->
                <td align="right"><?=$total_downtime_count;?></td>
                <td align="right"><?=$downtime_parcentage;?></td>
                <td align="right"><?=$total_oee;?></td>
                <td align="right"><?=$availability_total;?></td>
                <td align="right"><?=$parformance_today;?></td>
                <td align="right"><?=$total_quality;?></td>
                <!-- <td align="right"><?=$total_planned_production;?></td> -->
            </tr>
        <?php } ?>
        <tr>
            <td>&nbsp;</td> 
            <td>&nbsp;</td> 
            <td>&nbsp;</td> 
            <td>&nbsp;</td> 
            <td align="right"><strong>Total : </strong></td>
            <td align="right"><strong><?=round($total_pp);?></strong></td>
            <td align="right"><strong><?=round($total_ap);?></strong></td>
            <td align="right"><strong><?=round($total_st);?></strong></td>
            <td align="right"><strong><?=round($total_df);?></strong></td>
            <td align="right"><strong><?=(!empty($total_ac) ? round($total_ac / $ac_count,2) : 0);?> %</strong></td>
            <td align="right"><strong><?=$total_rj;?></strong></td>
            <td align="right"><strong><?=(!empty($total_rp) ? round($total_rp / $rj_count,2) : 0);?> %</strong></td>
            <td align="right"><strong><?=$total_dt;?></strong></td>
            <td align="right"><strong><?=(!empty($total_dp) ? round($total_dp / $dt_count,2) : 0);?> %</strong></td>
            <td align="right"><strong><?=(!empty($total_oe) ? round($total_oe / $i_count,2) : 0);?> %</strong></td>
            <td align="right"><strong><?=(!empty($total_ab) ? round($total_ab / $i_count,2) : 0);?> %</strong></td>
            <td align="right"><strong><?=(!empty($total_pt) ? round($total_pt / $i_count,2) : 0);?> %</strong></td>
            <td align="right"><strong><?=(!empty($total_qt) ? round($total_qt / $i_count,2) : 0);?> %</strong></td>
            <!-- <td align="right"><strong><?=$total_up;?></strong></td> -->
        </tr>
    <?php  }  ?>
      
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
