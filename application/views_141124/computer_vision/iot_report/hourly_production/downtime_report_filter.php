<?php
    $module_id = $this->session->userdata("is_user_logged_in")['module_id'];
    $report_columns = $this->ReportColumnDynamicModel->reportColumnsDisplay(array("module_id"=>$module_id,"report_type"=>"downtime_report"));    
    $cl_date = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"date");
    $cl_shift = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"shift");
    $cl_hour = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"hour");
    $cl_machine_name = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"machine_name");
    $cl_uptime = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"uptime");
    $cl_available_min = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"available_min");
    $cl_npa = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"npa");
    $cl_stop_time = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"stop_time");
    $cl_total_downtime_mins = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"total_downtime_mins");
    $cl_planned_downtime_mins = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"planned_downtime_mins");
    $cl_downtime_reason = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"downtime_reason");
    $cl_station_master = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"station_master");
    $cl_remark = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"remark");
    $mark_as_no_plan = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"mark_as_no_plan");

?>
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
            <?php if($cl_machine_name->is_display): ?>
                <th><?=$cl_machine_name->columnName;?></th>
            <?php endif;?>
            <?php if($cl_uptime->is_display): ?>
                <th><?=$cl_uptime->columnName;?></th>
            <?php endif;?>
            <?php if($cl_available_min->is_display): ?>
                <th><?=$cl_available_min->columnName;?></th>
            <?php endif;?>
            <?php if($cl_npa->is_display): ?>
                <th><?=$cl_npa->columnName;?></th>
            <?php endif;?>
            <?php if($cl_stop_time->is_display): ?>
                <th><?=$cl_stop_time->columnName;?></th>
            <?php endif;?>
            <?php if($cl_total_downtime_mins->is_display): ?>
                <th><?=$cl_total_downtime_mins->columnName;?></th>
            <?php endif;?>
            <?php if($cl_planned_downtime_mins->is_display): ?>
                <th><?=$cl_planned_downtime_mins->columnName;?></th>
            <?php endif;?>
            <?php if($cl_downtime_reason->is_display): ?>
                <th><?=$cl_downtime_reason->columnName;?></th>
            <?php endif;?>
            <?php if($cl_station_master->is_display): ?>
                <th><?=$cl_station_master->columnName;?></th>
            <?php endif;?>
            <?php if($cl_remark->is_display): ?>
                <th><?=$cl_remark->columnName;?></th>
            <?php endif;?>
            <?php if($mark_as_no_plan->is_display): ?>
                <th><?=$mark_as_no_plan->columnName;?></th>
            <?php endif;?>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php 
        if(!empty($resource_id) && !empty($shift_hours)) {
            foreach ($resource_id as $key => $rid) {
                $d_count = 0;
                $resource = $this->Sitefunction->getIdWiseData("locations","location_id",$rid);
                foreach ($shift_hours as $key => $srow) { 
                    $minutes_diff = !empty($srow->MinuteDiff) ? $srow->MinuteDiff : 0;
                    $npa_time = $srow->npa_time ?? 0;
                    $reason_hours = !empty($srow->hour_start_time) ? date('H',strtotime($srow->hour_start_time)) : 0;
                    $next_day = date('Y-m-d',strtotime($fromdate.'+1 day'));
                    if($d_count > 0){
                        $todate = date('Y-m-d H:i:s',strtotime($next_day.' '.$srow->hour_end_time));
                        $formdate = date('Y-m-d H:i:s',strtotime($next_day.' '.$srow->hour_start_time));
                    }else{
                        if(strtotime($srow->hour_start_time) >  strtotime($srow->hour_end_time) || $srow->hour_end_time == '23:59:59'){
                            // || $srow->hour_end_time == '00:45:00'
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
                    $plan_data = $this->SitefunctionIot->get_data_by_id("tbl_production_planning_data","resource_id",$rid,"id,model_id",array("DATE(report_date)"=>$fromdate,"starttime_working >= "=>$formdate,"endtime_working <= "=>$todate))[0] ?? "";
                    $model_id = $plan_data->model_id ?? 0;
                    $production_id = $plan_data->id ?? 0;
                    $model_data = $this->SitefunctionIot->get_data_by_id("tbl_mould_planning","mould_id",$model_id,"ict_frequency")[0] ?? "";

                    $ict_frequency = !empty($model_data->ict_frequency) ? $model_data->ict_frequency : 1;
                    if(!empty($quarter_table) && $quarter_table != 'current_q'){
                        $tablename = "plc_floattable_".$rid."_".$quarter_table;
                    }
                    else{
                        $tablename = "plc_floattable_".$rid."_countbool";
                    }
                    $tag_data = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$rid,'tag_id,tag_type',array("parameter_name"=>"boolean","deleted_at"=>"0000-00-00 00:00:00","virtual_production_status"=>"1"),"","","","row");
                    $tag_id = !empty($tag_data) ? 'tag'.$tag_data->tag_id : '';
                    $productionTagList = $this->Sitefunction->fetchDataSingleRow('ank_tags', array('deleted_at'=>'0000-00-00 00:00:00', 'resource_id'=>$rid, 'parameter_datatype'=>1,'parameter_name'=>'counter'));
                    $production_tag = "";
                    $rCheck = $this->db->query("SHOW COLUMNS FROM $tablename LIKE 'tag".$productionTagList->tag_id."' ");
                    if($rCheck->num_rows() > 0) {
                        $production_tag = "tag".$productionTagList->tag_id;
                    }
                    $array_arg = array("table_name"=>$tablename,"fromdate"=>$formdate,"todate"=>$todate,"tag_id"=>$tag_id,"tag_status"=>"0");
                    $total_timeup = $this->IOTModel->getUptime($array_arg);
                    $downtime = $total_timeup - $npa_time; 
                    $array_arg_nw = array("table_name"=>$tablename,"fromdate"=>$formdate,"todate"=>$todate,"tag_id"=>$tag_id,"tag_status"=>"1");
                    $uptimedata = $this->IOTModel->getUptime($array_arg_nw);
                    $uptimeup = !empty($uptimedata) ? round($uptimedata * $ict_frequency) : 0; 
                        
                    if($cl_remark->is_display):
                        $downtime_remark = $this->SitefunctionIot->get_data_by_id("tbl_hourly_downtime_reason","hour_id",$srow->id,"GROUP_CONCAT(remark) as remark",array("resource_id"=>$rid,"DATE(rejection_date)"=>date('Y-m-d',strtotime($fromdate))),"","","","row");
                        $downtimeRemark = $downtime_remark->remark ?? "";
                    endif;

                    if($cl_station_master->is_display):
                        $station_master = $this->SitefunctionIot->get_station_master($rid,$srow->id,date('Y-m-d',strtotime($fromdate)));
                    endif;
                    if($cl_planned_downtime_mins->is_display):
                        $downtime_data = $this->SitefunctionIot->get_data_by_id("tbl_hourly_downtime_reason","hour_id",$srow->id,"SUM(downtime_minutes) as downtime_minutes",array("resource_id"=>$rid,"DATE(rejection_date)"=>date('Y-m-d',strtotime($fromdate))),"","","","row");
                        $downtime_minutes = $downtime_data->downtime_minutes ?? 0;
                    endif;

                    if($cl_downtime_reason->is_display):
                        $downtime_reason = $this->SitefunctionIot->get_data_by_id("tbl_hourly_downtime_reason","hour_id",$srow->id,"GROUP_CONCAT(rejection_id) as rejection_assigned",array("resource_id"=>$rid,"DATE(rejection_date)"=>date('Y-m-d',strtotime($fromdate))),"","","","row");
                        $reasons_ids = explode(",",$downtime_reason->rejection_assigned) ?? array();
                        $static_reason = "";
                        if(!empty($reasons_ids) && in_array(123456,$reasons_ids)){
                            $static_reason .= "Planned Downtime,";
                        }
                        if(!empty($reasons_ids) && in_array(123457,$reasons_ids)){
                            $static_reason .= "Preventive Maintenance,";
                        }
                        if(!empty($reasons_ids) && in_array(123458,$reasons_ids)){
                            $static_reason .= "Tool Preventive Maintenance,";
                        }
                        if(!empty($reasons_ids) && in_array(123459,$reasons_ids)){
                            $static_reason .= "Other Downtime No Plan,";
                        }
                        // echo $static_reason.'<br>';
                        $reasons_list = $this->SitefunctionIot->get_reason_list($reasons_ids);
                    endif;
                    $downtime_count = round($minutes_diff - $uptimeup);
                    ?>
                    <tr>
                        <?php if($cl_date->is_display): ?>
                            <td><?=date('d-m-Y',strtotime($fromdate));?></td>
                        <?php endif;?>
                        <?php if($cl_shift->is_display): ?>
                            <td><?=$srow->shift_name;?></td>
                        <?php endif;?>
                        <?php if($cl_hour->is_display): ?>
                            <td><?=$srow->hour_start_time;?> - <?=$srow->hour_end_time;?></td>
                        <?php endif;?>
                        <?php if($cl_machine_name->is_display): ?>
                            <td><?=$resource->location_name;?></td>
                        <?php endif;?>
                        <?php if($cl_uptime->is_display): ?>
                            <td><?=$uptimeup;?></td>
                        <?php endif;?>
                        <?php if($cl_available_min->is_display): ?>
                            <td><?=$minutes_diff;?></td>
                        <?php endif;?>
                        <?php if($cl_npa->is_display): ?>
                            <td><?=$npa_time;?></td>
                        <?php endif;?>
                        <?php if($cl_stop_time->is_display): ?>
                            <td><?=($downtime >= 0 ? $downtime : 0);?></td>
                        <?php endif;?>
                        <?php if($cl_total_downtime_mins->is_display): ?>
                            <td><?=($downtime_count >= 0 ? $downtime_count : 0);?></td>
                        <?php endif;?>
                        <?php if($cl_planned_downtime_mins->is_display): ?>
                            <td><?=$downtime_minutes;?></td>
                        <?php endif;?>
                        <?php if($cl_downtime_reason->is_display): ?>
                            <td><?=$static_reason;?><?=$reasons_list;?></td>
                        <?php endif;?>
                        <?php if($cl_station_master->is_display): ?>
                            <td><?=$station_master;?></td>
                        <?php endif;?>
                        <?php if($cl_remark->is_display): ?>
                            <td><?=$downtimeRemark;?></td>
                        <?php endif;?>
                        <?php if($mark_as_no_plan->is_display): ?>
                            <td align="center">
                                <?php if (!empty($uptimeup) && $uptimeup >= 0 && !empty($production_id) && $production_id > 0 ) :  ?>
                                    <div class="form-check">
                                        <input class="form-check-input mark_no_plan" type="checkbox" value="" id="flexCheckDefault_<?=$production_id;?>" rel="<?=$production_id;?>" style="width:60%;height:100%;" >
                                        <label class="form-check-label" for="flexCheckDefault_<?=$production_id;?>">
                                        <!-- Default checkbox -->
                                        </label>
                                    </div>
                                <?php endif; ?>
                            </td>
                        <?php endif;?>
                        <td> 
                            <?php if(!empty($downtime_count) && $downtime_count > 0 ) : ?>
                                <a class="btn action_btn editModal" data-id="<?=($downtime_count);?>" rel="<?=$srow->id;?>" href="javascript:void(0)" title="Edit" ><i class="flaticon-edit-1"></i></a>
                            <?php endif; ?>
                            <?php if($downtime_count == 0 && $uptimeup == 0) : ?>
                                <a class="btn action_btn editModal" data-id="60" rel="<?=$srow->id;?>" href="javascript:void(0)" title="Edit" ><i class="flaticon-edit-1"></i></a>
                            <?php endif; ?>
                        </td>
                    </tr>
            <?php 
                } 
            } 
        } ?>
    </tbody>
</table>
<!-- downtime reason model -->
<div class="modal fade" id="downtimeReasonModel" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">
                    Downtime Reason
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
<!-- end -->

<?php $this->load->view("layout/DatatableJsCss");?>
<script type="text/javascript">
    $('#sample_1').dataTable({
        "pageLength": 24,
        dom: 'Bfrtip',
        order: [],
        buttons: [
            {extend: 'excel', text: 'Excel'}  //'excel'
        ],
    });
</script>
<script type="text/javascript">
  $("#sample_1").on("click", ".editModal", function(){
    var total_downtime = $(this).attr("data-id");
    var hour_id = $(this).attr("rel");
    var resource_id = $("#resource_id").find("option:selected").val();
    var fromdate = $('input[name=formdate').val();
    $.ajax({
        type: 'get',
        url: site_url+'admin/reason_master/ReasonMasterController/downtimeRejectedReason_new',
        data:{hour_id:hour_id,resource_id:resource_id,fromdate:fromdate,total_downtime:total_downtime},   
        success:function(data){
          $(".rejection_div").html(data);
            $('#downtimeReasonModel').modal('toggle');
        }
    });
  });
</script>
<script type="text/javascript">
    $('input.mark_no_plan:checkbox').click(function(){
        var plan_id = $(this).attr("rel");
        var checked = $(this).is(':checked');
        status = checked == true ? 0 : 1;
        if(checked) {
            if(confirm('Are you sure you want to Mark as No Plan?')){         
                // $(this).attr("checked", "checked");
                $(this).prop("checked",true);
            }else{
                $(this).prop("checked",false);
            }
        } 
        $.ajax({
            type: 'get',
            url: site_url+'admin/computervision/ComputerVisionController/updatePlan',
            data:{plan_id:plan_id,plan_status:status},   
            success:function(response){
                console.log(response);
            }
        });
    });
</script>
