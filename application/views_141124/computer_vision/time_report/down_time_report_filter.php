<table id="sample_1" class=" table-bordered display nowrap" style="width:100%">
    <thead>
        <tr>
            <!-- <th>Downtime ID</th> -->
            <!-- <th>Date</th> -->
            <th>Machine</th>
            <th>Downtime Start</th>
            <th>Downtime End</th>
            <th>Total Downtime (mins)</th>
            <!-- <th>Planned Downtime</th> -->
            <!-- <th>Action</th> -->
        </tr>
    </thead>
    <tbody>
        <?php if(!empty($result)) : ?>
            <?php foreach ($result as $key => $row) {
                $start_diff = !empty($row->start_diff) ? $row->start_diff : 0;
                $end_diff = !empty($row->end_diff) ? $row->end_diff : 0;
                $total_out = ($start_diff + $end_diff);
                $downtime = !empty($row->total_downtime) ? ($row->total_downtime - $total_out) : 0;
                // $planned_data = $this->SitefunctionIot->get_data_by_id("tbl_up_down_time_reason","booean_dashboard_id",$row->id,"SUM(downtime_minutes) as planned_downtime",array("reason_id"=>123456),"","","","row");
                $planned_downtime = $this->SitefunctionIot->getPlannedDowntime($row->id);
                // echo $this->db->last_query();
                // $planned_downtime = !empty($planned_data->planned_downtime) ? $planned_data->planned_downtime : 0;

                // $to_time = strtotime($row->end_at);
                // $from_time = strtotime($row->start_at);
                // $minutesDiff = round(abs($to_time - $from_time) / 60);
                if($downtime > 0){
            ?>
            <tr>
                <!-- <td><?=$row->id;?></td> -->
                <!-- <td><?=date('Y-m-d',strtotime($row->start_at));?></td> -->
                <td><?=!empty($location->location_name) ? $location->location_name : '';?></td>
                <td><?=(date('Y-m-d H:i:s a',strtotime($row->start_at)));?></td>
                <td><?=(date('Y-m-d H:i:s a',strtotime($row->end_at)));?></td>
                <td><?=($downtime - $planned_downtime);?></td>
                <!-- <td><?=$planned_downtime;?></td> -->
                <!-- <td align="center">
                    <?php if($downtime >= 3) : ?>
                        <a class="btn action_btn editModal" data-id="<?=($downtime - $planned_downtime);?>" rel="<?=$row->id;?>" href="javascript:void(0)" title="Edit" ><i class="flaticon-edit-1"></i></a>
                    <?php endif; ?>                  
                </td> -->
            </tr>
            <?php } } ?>
        <?php endif; ?>
    </tbody>
</table>
<div class="modal fade" id="editModalData" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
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

<script type="text/javascript">
    $('#sample_1').dataTable({
        dom: 'Bfrtip',
        order: [],
        buttons: [
            {extend: 'excel', text: 'Excel'}  //'excel'
        ],
        "oLanguage": {
            "sEmptyTable": "No Data Found"
        }
    });
   
</script>

<script type="text/javascript">
  $("#sample_1").on("click", ".editModal", function(){
    var uptimeid = $(this).attr("rel");
    var downtime = $(this).attr("data-id");
    var resource_id = $("#resource_id").find("option:selected").val();
    // var fromdate = $('input[name=formdate').val();
    var fromdate = $('input[name=fromdate').val();
    var todate = $('input[name=todate]').val();
    var shift = $("#shift").val();
    var rid = "<?=$rid;?>";
    $.ajax({
        type: 'get',
        url: site_url+'admin/reason_master/ReasonMasterController/downtimeRejectedReason',
        data:{rid:rid,uptimeid:uptimeid,resource_id:resource_id,reason_type:"downtime",fromdate:fromdate,todate:todate,shift_id:shift,total_downtime:downtime},   
        success:function(data){
          $(".rejection_div").html(data);
            $('#editModalData').modal('toggle');
        }
    });
  });
</script>
