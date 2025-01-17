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
<style>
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
        if(!empty($resource_id) && !empty($shift_data)) {
            foreach ($resource_id as $key => $rid) {
                $resource_name = $this->SitefunctionIot->get_data_by_id("locations","location_id",$rid,"location_name",array(),"","","","row")->location_name ?? "";

                foreach ($shift_data as $key => $value) {
                    $hour_id = $value->hour_id ?? 0;
                    $shift_id = $value->shift_id ?? 0;
                    $shift_name = $value->shift_name ?? 0;
                    $npa_time = $value->npa_time ?? 0;
                    $working_time = $value->MinuteDiff ?? 0;
                    $formdate = $value->starttime ?? "";
                    $todate = $value->endtime ?? "";
                    $start_hour = $value->hour_start_time ?? "";
                    $end_hour = $value->hour_end_time ?? "";

                    $plan_data = $this->SitefunctionIot->get_data_by_id("tbl_production_planning_data","resource_id",$rid,"id,model_id,production_status",array("DATE(report_date)"=>$fromdate,"starttime_working >= "=>$formdate,"endtime_working <= "=>$todate))[0] ?? "";
                    $model_id = $plan_data->model_id ?? 0;
                    $production_id = $plan_data->id ?? 0;
                    $production_status = $plan_data->production_status ?? 1;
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
                    $uptimeup = $downtime = 0;
                    if($tag_id != ''){
                        $array_arg_nw = array("table_name"=>$tablename,"fromdate"=>$formdate,"todate"=>$todate,"tag_id"=>$tag_id,"tag_status"=>"1");
                        $uptimedata = $this->IOTModel->getUptime($array_arg_nw);
                        $uptimeup = !empty($uptimedata) ? round($uptimedata * $ict_frequency) : 0; 
                        $array_arg = array("table_name"=>$tablename,"fromdate"=>$formdate,"todate"=>$todate,"tag_id"=>$tag_id,"tag_status"=>"0");
                        $total_timeup = $this->IOTModel->getUptime($array_arg);
                        // echo $this->db->last_query();echo "<br>";
                        // $downtime = $total_timeup ?? 0;

                        $downtime = !empty($total_timeup) && $total_timeup > 0 ? round($total_timeup - $npa_time) : 0; 
                    }
                    // @Nilesh@14082024 ##- hide all row with 0 dwontime 
                    if($downtime == 0 || $downtime <= 0){
                        continue;
                    }
                    // end
                    if($cl_planned_downtime_mins->is_display):
                        $downtime_data = $this->SitefunctionIot->get_data_by_id("tbl_hourly_downtime_reason","hour_id",$hour_id,"SUM(downtime_minutes) as downtime_minutes",array("resource_id"=>$rid,"DATE(rejection_date)"=>date('Y-m-d',strtotime($fromdate))),"","","","row");
                        $downtime_minutes = $downtime_data->downtime_minutes ?? 0;
                    endif;
                    if($cl_remark->is_display):
                        $downtime_remark = $this->SitefunctionIot->get_data_by_id("tbl_hourly_downtime_reason","hour_id",$hour_id,"GROUP_CONCAT(remark) as remark",array("resource_id"=>$rid,"DATE(rejection_date)"=>date('Y-m-d',strtotime($fromdate))),"","","","row");
                        
                        $downtimeRemark = $downtime_remark->remark ?? "";
                    endif;

                    if($cl_station_master->is_display):
                        $station_master = $this->SitefunctionIot->get_station_master($rid,$hour_id,$fromdate);
                    endif;
                    if($cl_downtime_reason->is_display):
                        $downtime_reason = $this->SitefunctionIot->get_data_by_id("tbl_hourly_downtime_reason","hour_id",$hour_id,"GROUP_CONCAT(rejection_id) as rejection_assigned",array("resource_id"=>$rid,"DATE(rejection_date)"=>date('Y-m-d',strtotime($fromdate))),"","","","row");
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
                    $downtime_count = round($working_time - $uptimeup);
                    ?>
                    <tr>
                        <?php if($cl_date->is_display): ?>
                            <td><?=date('d-m-Y',strtotime($fromdate));?></td>
                        <?php endif;?>
                        <?php if($cl_shift->is_display): ?>
                            <td><?=$shift_name;?></td>
                        <?php endif;?>
                        <?php if($cl_hour->is_display): ?>
                            <td><?=$start_hour;?> - <?=$end_hour;?></td>
                        <?php endif;?>
                        <?php if($cl_machine_name->is_display): ?>
                            <td><?=$resource_name;?></td>
                        <?php endif;?>
                        <?php if($cl_uptime->is_display): ?>
                            <td><?=$uptimeup;?></td>
                        <?php endif;?>
                        <?php if($cl_available_min->is_display): ?>
                            <td><?=$working_time;?></td>
                        <?php endif;?>
                        <?php if($cl_npa->is_display): ?>
                            <td><?=$npa_time;?></td>
                        <?php endif;?>
                        <?php if($cl_stop_time->is_display): ?>
                            <td><?=($downtime_count >= 0 ? $downtime_count : 0);?></td>
                        <?php endif;?>
                        <?php if($cl_total_downtime_mins->is_display): ?>
                            <td><?=($downtime >= 0 ? $downtime : 0);?></td>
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
                                <?php if ($uptimeup == 0 && !empty($production_id) && $production_id > 0 ) :  ?>
                                    <div class="form-check">
                                        <input class="form-check-input mark_no_plan" type="checkbox" value="" id="flexCheckDefault_<?=$production_id;?>" rel="<?=$production_id;?>" style="width:60%;height:100%;" <?=$production_status == 0 ? "checked" : "";?> >
                                        <label class="form-check-label" for="flexCheckDefault_<?=$production_id;?>">
                                        </label>
                                    </div>
                                <?php endif; ?>
                            </td>
                        <?php endif;?>
                        <td> 
                            <?php if(!empty($plan_data)) { ?>
                                <?php if(!empty($downtime) && $downtime > 0 ) : ?>
                                    <a class="btn action_btn editModal" data-id="<?=($downtime);?>" rel="<?=$hour_id;?>" href="javascript:void(0)" title="Edit" ><i class="flaticon-edit-1"></i></a>
                                <?php endif; ?>
                                <?php if($downtime == 0 && $uptimeup == 0) : ?>
                                    <a class="btn action_btn editModal" data-id="60" rel="<?=$hour_id;?>" href="javascript:void(0)" title="Edit" ><i class="flaticon-edit-1"></i></a>
                                <?php endif; ?>
                            <?php }else{ ?>
                                <span style="color: red;">No plan exists!</span>
                            <?php } ?>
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
        scrollY: '500px', /* Adjust as needed */
        scrollX: true,
        scrollCollapse: true,
        "pageLength": 25,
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
    var shift_id = $("#shift").find("option:selected").val();
    var fromdate = $('input[name=formdate').val();
    $.ajax({
        type: 'get',
        url: site_url+'admin/reason_master/ReasonMasterController/downtimeRejectedReason_new',
        data:{hour_id:hour_id,resource_id:resource_id,fromdate:fromdate,total_downtime:total_downtime,shift_id:shift_id},   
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
