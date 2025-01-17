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
            <th>Line</th>
            <th>Model / Planned</th>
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
        $total_pp = 0;$total_ap = 0;$total_st = 0;$total_df = 0;$total_ac = 0;$total_rj = 0;$total_rp = 0;$total_dt = 0;$total_dp = 0;$total_oe = 0;$total_ab = 0;$total_pt = 0;$total_qt = 0;$total_up = 0;$dwtime = 0;
        $rj_qty = 0;$dt_minutes = 0;$total_aminutes = 0; $weight = 0;
        if(!empty($data_array) ){
            $count = 0;$ac_count = 0;$rj_count = 0;$dt_count = 0;$qt_count = 0;
            foreach ($data_array as $key => $row) {
                
             ?>
                <tr>
                    <td><?=$row->shift_date;?></td>
                    <td><?=$row->machine_name;?></td>
                    <td><?=$row->mould_name;?></td>
                    <td align="right"><?=round($row->total_planned_production,2);?></td>
                    <td align="right"><?=round($row->total_actual_production,2);?></td>
                    <td align="right"><?=round($row->avaliable_minutes);?></td>
                    <td align="right"><?=!empty($row->total_shot) ? round($row->total_shot) : 0;?></td>
                    <td align="right"><?=round($row->total_difference);?></td>
                    <td align="right"><?=$row->total_achivement;?></td>
                    <td align="right"><?=round($row->total_rejection);?></td>
                    <td align="right"><?=$row->rejection_parcentage;?></td>
                    <td style="padding: 0;">
                        <?php if(!empty($row->rejection_array)) : ?>
                            <table class="table-bordered">
                            <?php foreach ($row->rejection_array as $rkey => $rrow) : 
                                $rj_qty = $rj_qty + $rrow->rejection_quantity;
                             ?>
                                <tr>
                                    <td><?=$rrow->rejection_quantity;?></td>
                                    <td><?=$rrow->rejection_reason;?></td>
                                </tr>
                            <?php endforeach; ?>
                            </table>
                        <?php endif; ?>
                    </td>
                    <td align="right"><?=round($row->total_downtime);?></td>
                    <td align="right"><?=round($row->downtime_new);?></td>
                    <td align="right"><?=$row->downtime_parcentage;?></td>
                    <!-- <td><?=$row->downtime_reason;?></td> -->
                    <td style="padding: 0;">
                        <?php if(!empty($row->downtime_array)) : ?>
                            <table class="table-bordered">
                            <?php foreach ($row->downtime_array as $dkey => $drow) : 
                                $dt_minutes = $dt_minutes + $drow->downtime_minutes; ?>
                                <tr>
                                    <td><?=$drow->downtime_minutes;?></td>
                                    <td><?=$drow->reason;?></td>
                                </tr>
                            <?php endforeach; ?>
                            </table>
                        <?php endif; ?>
                    </td>
                    <td align="right"><?=$row->total_oee;?></td>
                    <td align="right"><?=$row->availability_total;?></td>
                    <td align="right"><?=$row->parformance_today;?></td>
                    <td align="right"><?=$row->total_quality;?></td>
                </tr>
            <?php 
                if($row->total_oee){
                    $count++;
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
                if($row->total_quality){
                    $qt_count++;
                }
                $total_pp = $total_pp + $row->total_planned_production;
                $total_ap = $total_ap + $row->total_actual_production;
                $total_st = $total_st + $row->total_shot;
                $total_df = $total_df + $row->total_difference;
                $total_ac = $total_ac + $row->total_achivement;
                $total_rj = $total_rj + $row->total_rejection;
                $total_rp = $total_rp + $row->rejection_parcentage;
                $total_dt = $total_dt + $row->total_downtime;
                $dwtime = $dwtime + $row->downtime_new;
                $total_dp = $total_dp + $row->downtime_parcentage;
                $total_oe = $total_oe + $row->total_oee;
                $total_ab = $total_ab + $row->availability_total;
                $total_pt = $total_pt + $row->parformance_today;
                $total_qt = $total_qt + $row->total_quality;
                $total_aminutes = $total_aminutes + $row->avaliable_minutes;
            } ?>

            <tr>
                <td></td>
                <td></td>
                <td><strong>Total</strong></td>
                <td align="right"><strong><?=!empty($total_pp) ? round($total_pp,2) : 0;?></strong></td>
                <!-- <td align="right"><strong><?=$weight ?? 0;?></strong></td> -->
                <td align="right"><strong><?=!empty($total_ap) ? round($total_ap,2) : 0;?></strong></td>
                <td align="right"><strong><?=!empty($total_aminutes) ? $total_aminutes : 0;?></strong></td>
                <td align="right"><strong><?=!empty($total_st) ? $total_st : 0;?></strong></td>
                <td align="right"><strong><?=!empty($total_df) ? round($total_df) : 0;?></strong></td>
                <td align="right"><strong><?=!empty($total_ac) ? round($total_ac / $ac_count,2) : 0;?></strong></td>
                <td align="right"><strong><?=!empty($total_rj) ? $total_rj : 0;?></strong></td>
                <td align="right"><strong><?=!empty($total_rp) ? round($total_rp / $rj_count,2) : 0;?></strong></td>
                <td align="right"><strong><?=!empty($rj_qty) ? $rj_qty : 0;?></strong></td>
                <td align="right"><strong><?=!empty($total_dt) ? $total_dt : 0;?></strong></td>
                <td align="right"><strong><?=!empty($dwtime) ? $dwtime : 0;?></strong></td>
                <td align="right"><strong><?=!empty($total_dp) ? round($total_dp / $dt_count,2) : 0;?></strong></td>
                <td align="right"><strong><?=!empty($dt_minutes) ? $dt_minutes : 0;?></strong></td>
                <td align="right"><strong><?= !empty($total_oe) ? round($total_oe / $count,2) : 0;?></strong></td>
                <td align="right"><strong><?= !empty($total_ab) ? round($total_ab / $count,2) : 0;?></strong></td>
                <td align="right"><strong><?= !empty($total_pt) ? round($total_pt / $count,2) : 0;?></strong></td>
                <td align="right"><strong><?= !empty($total_qt) ? round($total_qt / $qt_count,2) : 0;?></strong></td>
            </tr>
        <?php } ?>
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
