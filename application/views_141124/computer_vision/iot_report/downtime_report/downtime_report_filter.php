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
        if(!empty($data_array)) {
            foreach ($data_array as $key => $row) { 
                $hour_id = 0;
                $location_id = $row->machine_id ?? 0;
                $downtime_minutes = 0;
                if($cl_remark->is_display):
                    $downtime_remark = $this->SitefunctionIot->get_data_by_id("tbl_hourly_downtime_reason","hour_id",$hour_id,"GROUP_CONCAT(remark) as remark",array("resource_id"=>$location_id,"DATE(rejection_date)"=>date('Y-m-d',strtotime($fromdate))),"","","","row");
                    $downtimeRemark = $downtime_remark->remark ?? "";
                endif;

                if($cl_station_master->is_display):
                    $station_master = $this->SitefunctionIot->get_station_master($location_id,$hour_id,date('Y-m-d',strtotime($fromdate)));
                endif;
                if($cl_planned_downtime_mins->is_display):
                    $downtime_data = $this->SitefunctionIot->get_data_by_id("tbl_hourly_downtime_reason","hour_id",$hour_id,"SUM(downtime_minutes) as downtime_minutes",array("resource_id"=>$location_id,"DATE(rejection_date)"=>date('Y-m-d',strtotime($fromdate))),"","","","row");
                    $downtime_minutes = $downtime_data->downtime_minutes ?? 0;
                endif;

                if($cl_downtime_reason->is_display):
                    $downtime_reason = $this->SitefunctionIot->get_data_by_id("tbl_hourly_downtime_reason","hour_id",$hour_id,"GROUP_CONCAT(rejection_id) as rejection_assigned",array("resource_id"=>$location_id,"DATE(rejection_date)"=>date('Y-m-d',strtotime($fromdate))),"","","","row");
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
                            <td><?=$row->shift;?></td>
                        <?php endif;?>
                        <?php if($cl_hour->is_display): ?>
                            <td><?=$row->starttime;?> - <?=$row->endtime;?></td>
                        <?php endif;?>
                        <?php if($cl_machine_name->is_display): ?>
                            <td><?=$row->machine_name;?></td>
                        <?php endif;?>
                        <?php if($cl_uptime->is_display): ?>
                            <td><?=round($row->uptime);?></td>
                        <?php endif;?>
                        <?php if($cl_available_min->is_display): ?>
                            <td><?=round($row->available_minutes);?></td>
                        <?php endif;?>
                        <?php if($cl_npa->is_display): ?>
                            <td><?=round($row->npa);?></td>
                        <?php endif;?>
                        <?php if($cl_total_downtime_mins->is_display): ?>
                            <td><?=round($row->downtime);?></td>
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
                            </td>
                        <?php endif;?>
                        <td> 
                            <?php if(!empty($row->downtime) && $row->downtime > 0 ) : ?>
                                <a class="btn action_btn editModal" data-id="<?=($row->downtime);?>" rel="<?=$hour_id;?>" href="javascript:void(0)" title="Edit" ><i class="flaticon-edit-1"></i></a>
                            <?php endif; ?>
                            <?php if($row->downtime == 0 && $row->uptime == 0) : ?>
                                <a class="btn action_btn editModal" data-id="60" rel="<?=$hour_id;?>" href="javascript:void(0)" title="Edit" ><i class="flaticon-edit-1"></i></a>
                            <?php endif; ?>
                        </td>
                    </tr>
            <?php 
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
