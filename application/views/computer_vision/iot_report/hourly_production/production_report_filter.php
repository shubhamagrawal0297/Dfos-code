<?php
    //echo '<pre>'; print_r($raw_header); print_r($raw_data);die();
    $cols_pan = !empty($header_list) ? count($header_list) + 9 : 0;
?>
<table id="sample_1" class="table-bordered display nowrap" style="width:100%">
    <thead>
        <tr>
            <th>Date</th>
            <th>Hour</th>
            <!-- <th>Shift</th> -->
            <th>Machine Name</th>
            <th>Total UpTime (mins.)</th>
            <th>Production</th>
            <th>Rejection Qty</th>
            <th>Rejection Action</th>
        </tr>
    </thead>
    <tbody>
        <?php 
        if(!empty($result)){
        foreach ($result as $key => $value) {

                if($value->tag_data != '0') {

                $created_at = !empty($value->created_at) ? $value->created_at : date('Y-m-d');
                $created_time = $value->created_hour >= 0 ? $value->created_hour.":00:00" : date('H:i:s');
                $array_arg_new = array("resource_id"=>$resource_id,"tag_id"=>$tagid,"reason_date"=>$created_at,"reason_hour"=>$value->created_hour);

                $rejection_qty = $this->SitefunctionIot->rejected_qty($array_arg_new);

                $formdate = date('Y-m-d H:i:s',strtotime($created_at.' '.$created_time));
                $todate = date('Y-m-d H:i:s',strtotime($formdate.' +1 hour '));

                $array_arg = array("table_name"=>"plc_floattable_".$resource_id."_countbool","fromdate"=>$formdate,"todate"=>$todate,"tag_id"=>$tag_id);
                $total_timeup = $this->IOTModel->getUptime($array_arg);
                $sql = $this->db->last_query();
                $currenthour = $value->created_hour;
                if(!empty($tag_id)){
                    $alias = $this->Sitefunction->fetchDataSingleRow('tbl_boolean_tag_alias', array('tag_id'=>$tagid, 'actual_value'=>$value->tag_data, 'deleted_at'=>'0000-00-00 00:00:00'));
                } 
                // $shift_time = date('H:i:s',strtotime($value->shift_time));
                // $shift_data = $this->db->query("select * from tbl_shift where company_id = ".$company_id." and  start_time <= '".$shift_time."' and end_time >= '".$shift_time."'")->row();
                // $sql = $this->db->last_query();
                $total_tag_data_new = 0;
                if(isset($result[$key + 1]->created_hour) && $result[$key + 1]->created_hour != ''){
                    $next_hour = $result[$key + 1]->created_hour.':00';
                }else{
                    $next_hour = '00:00';
                }
                $newhour = $value->created_hour.':00';
                $newTime = date("H:i",strtotime($newhour));
                $printTime = $newTime.' - '.date("H:i",strtotime($newTime.' + 1 hour'));
                // $printTime = date("H:i",strtotime($next_hour)).' - '.$newTime;

            ?>
            <tr>
                <td><span><?=(date('Y-m-d',strtotime($fromdate)));?></span></td>
                <td ><?=$printTime?></td>
                <!-- <td style="width: 15%;"><?=(!empty($shift_data) ? $shift_data->shift_name : '');?></td> -->
                <td><?=!empty($resource) ? $resource->location_name : '';?></td>
                <td align="right"><?=$total_timeup;?></td>
                
                <?php if(!empty($selectedTag)) {
                    foreach ($selectedTag as $skey => $srow) { 
                        $tagnewid = 'tag'.$srow;
                        $totalArray[$srow] = $totalArray[$srow] + $value->$tagnewid;
                        $total_tag_data_new = $total_tag_data_new + $value->$tagnewid;
                    ?>
                        <td align="right"><?=(isset($value->$tagnewid) ? $value->$tagnewid : '');?></td>
                    <?php }
                }?>
                <td align="right"><?=(!empty($rejection_qty) ? $rejection_qty : 0);?></td>
                <td>
                    <a class="btn action_btn editModal" rel="<?=date('Y-m-d',strtotime($value->shift_time));?>" data-id="<?=$currenthour;?>" data-id2="<?=$total_timeup;?>" href="javascript:void(0)" title="Edit" ><i class="flaticon-edit-1"></i></a>
                    <?php if(!empty($rejection_qty) && $rejection_qty != false) : ?>
                        <i class="fa fa-check" aria-hidden="true" style="color: green;font-size: 18px;" ></i>
                    <?php endif; ?>
                </td>
            </tr>
            <?php }
            } ?>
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
        // "ordering": false,
        // "paging":false,
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}  //'excel'
        ],
    });
</script>
<script type="text/javascript">
  $("#sample_1").on("click", ".editModal", function(){
    var fromdate = $(this).attr("rel");
    var active_hour = $(this).attr("data-id");
    var total_timeup = $(this).attr("data-id2");
    var filter_date = $('input[name=formdate').val();
    var resource_id = $("#resource_id").find("option:selected").val();
    var tag_id = "<?=$tagid;?>";
    // var tag_id = $("#tag_id").find("option:selected").val();
    $.ajax({
        type: 'get',
        url: site_url+'admin/reason_master/ReasonMasterController/hourlyRejectedReason',
        data:{resource_id:resource_id,tag_id:tag_id,fromdate:fromdate,active_hour:active_hour,total_timeup:total_timeup,filter_date:filter_date},   
        success:function(data){
          $(".rejection_div").html(data);
            $('#editModalData').modal('toggle');
        }
    });
  });
</script>
