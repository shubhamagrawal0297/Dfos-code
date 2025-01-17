<?php
    $module_id = $this->session->userdata("is_user_logged_in")['module_id'];
    $report_columns = $this->ReportColumnDynamicModel->reportColumnsDisplay(array("module_id"=>$module_id,"report_type"=>"rejection_report"));   
    // echo "<pre>";print_r($report_columns);exit();

    $cl_date = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"date");
    $cl_shift = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"shift");
    $cl_hour = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"hour");
    $cl_machine_name = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"machine_name");
    $cl_production = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"production");
    $cl_shots = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"shots");
    $cl_rejection_qty = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"rejection_qty");
    $cl_rejection_weight = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"rejection_weight");
    $cl_rejection_reasons = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"rejection_reasons");
    $cl_station_master = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"station_master");
    $cl_rework_trial_qty = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"rework_trial_qty");
    $cl_rejection_action = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"rejection_action");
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
            <?php if($cl_production->is_display): ?>
                <th><?=$cl_production->columnName;?></th>
            <?php endif;?>
            <?php if($cl_shots->is_display): ?>
                <th><?=$cl_shots->columnName;?></th>
            <?php endif;?>
            <?php if($cl_rejection_qty->is_display): ?>
                <th><?=$cl_rejection_qty->columnName;?></th>
            <?php endif;?>
            <?php if($cl_rejection_weight->is_display): ?>
                <th><?=$cl_rejection_weight->columnName;?></th>
            <?php endif;?>
            <?php if($cl_rejection_reasons->is_display): ?>
                <th><?=$cl_rejection_reasons->columnName;?></th>
            <?php endif;?>
            <?php if($cl_station_master->is_display): ?>
                <th><?=$cl_station_master->columnName;?></th>
            <?php endif;?>
            <?php if($cl_rework_trial_qty->is_display): ?>
                <th><?=$cl_rework_trial_qty->columnName;?></th>
            <?php endif;?>
            <?php if($cl_rejection_action->is_display): ?>
                <th><?=$cl_rejection_action->columnName;?></th>
            <?php endif;?>
        </tr>
    </thead>
    <tbody>
        <?php 
        if(!empty($shift_hours)){
        $d_count = 0;
        foreach ($shift_hours as $key => $srow) {    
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
            $array_arg = array("table_name"=>$tablename,"fromdate"=>$formdate,"todate"=>$todate,"tag_id"=>$tag_id,"tag_status"=>"1");
            $total_timeup = $this->IOTModel->getUptime($array_arg);

            $array_arg2 = array("tablename"=>$tablename,"tag_id"=>$tag_id,"production_tag"=>$production_tag,"fromdate"=>$formdate,"todate"=>$todate,);
            $tag_data = $this->IOTModel->get_count_bool_data($array_arg2);

            $plant_list = $this->SitefunctionIot->get_data_by_id("tbl_production_planning_data","resource_id",$resource_id,"model_id,mould_name,total_plan_production,starttime_working,endtime_working",array("DATE(report_date)"=>$fromdate,"shift_hour_start"=>$srow->hour_start_time,"shift_hour_end"=>$srow->hour_end_time),"","","","row");
            $model_id = $plant_list->model_id ?? 0;
            $model_data = $this->SitefunctionIot->get_data_by_id("tbl_mould_planning","mould_id",$model_id,"*",array(),"","","","row");
            $active_cavities = !empty($model_data) ? $model_data->active_cavities : 1;
            $reason_date = !empty($tag_data) ? date('Y-m-d',strtotime($tag_data->shift_time)) : '';
            $array_arg_new = array("resource_id"=>$resource_id,"tag_id"=>$tagid,"reason_date"=>$fromdate,"reason_hour"=>$reason_hours,"hour_id"=>$srow->id);
            $rejection_qty = $this->SitefunctionIot->rejected_qty($array_arg_new);
            if($cl_rejection_weight->is_display):
                $rejection_weight = $this->SitefunctionIot->rejected_weight($array_arg_new);
            endif;
            if($cl_rejection_reasons->is_display):
                $rejection_reason = $this->SitefunctionIot->rejected_data($array_arg_new);
            endif;
            if($cl_station_master->is_display):
                $station_master_list = $this->SitefunctionIot->master_data($array_arg_new);
            endif;
            if($cl_rework_trial_qty->is_display):
                $rework_trail = $this->SitefunctionIot->get_data_by_id("tbl_up_down_time_reason","reason_id",123456,"SUM(rejection_quantity) AS rejection_quantity",array("resource_id"=>$resource_id,"tag_id"=>$tagid,"reason_date"=>$fromdate,"reason_hour"=>$reason_hours,"hour_id"=>$srow->id),"","","","row");
            endif;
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
                <?php if($cl_production->is_display): ?>
                    <td><?=!empty($tag_data) ? round($tag_data->$production_tag * $active_cavities) : '';?></td>
                <?php endif;?>
                <?php if($cl_shots->is_display): ?>
                    <td><?=!empty($tag_data) ? $tag_data->$production_tag : '';?></td>
                <?php endif;?>
                <?php if($cl_rejection_qty->is_display): ?>
                    <td align="right"><?=(!empty($rejection_qty) ? $rejection_qty : '');?></td>
                <?php endif;?>
                <?php if($cl_rejection_weight->is_display): ?>
                    <td align="right"><?=(!empty($rejection_weight) ? $rejection_weight : '');?></td>
                <?php endif;?>
                <?php if($cl_rejection_reasons->is_display): ?>
                    <td><?=!empty($rejection_reason) ? $rejection_reason : '';?></td>
                <?php endif;?>
                <?php if($cl_station_master->is_display): ?>
                    <td><?=!empty($station_master_list) ? $station_master_list : '';?></td>
                <?php endif;?>
                <?php if($cl_rework_trial_qty->is_display): ?>
                    <td><?=!empty($rework_trail) ? $rework_trail->rejection_quantity : 0;?></td>
                <?php endif;?>
                <?php if($cl_rejection_action->is_display): ?>
                    <td>
                        <a class="btn action_btn editModal" rel="<?=$fromdate;?>" data-id="<?=$reason_hours;?>" data-id2="<?=!empty($tag_data) ? $tag_data->$production_tag : '0';?>" data-id3="<?=$srow->id;?>" href="javascript:void(0)" title="Edit" ><i class="flaticon-edit-1"></i></a>
                        <?php if(!empty($rejection_qty) && $rejection_qty != false) : ?>
                            <i class="fa fa-check" aria-hidden="true" style="color: green;font-size: 18px;" ></i>
                        <?php endif; ?>
                    </td>
                <?php endif;?>
            </tr>
        <?php } } //} ?>
      
    </tbody>
</table>
<div class="modal fade" id="editModalData" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">
                    Hourly Rejection Entry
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
        "pageLength": 24,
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
