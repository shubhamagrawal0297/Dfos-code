<table id="sample_1" class="table-bordered display nowrap" style="width:100%">
    <thead>
        <tr>
            <!-- <th>Uptime ID</th> -->
            <th>Date</th>
            <th>Machine</th>
            <th>Shots</th>
            <th>Actual Production</th>
            <th>Uptime Start</th>
            <th>Uptime End</th>
            <th>Total Uptime</th>
            <th>Planned SKU</th>
            <th>SKU</th>
            <!-- <th>Action</th> -->
        </tr>
    </thead>
    <tbody>
        <?php if(!empty($result)) : ?>
            <?php foreach ($result as $key => $row) {
                $plannedSKU = $this->IOTModel->getPlannedSKUList($location_id,$fromdate,$row->start_at,$row->end_at);
                // echo $this->db->last_query().'<br><br>';
                $to_time = strtotime($row->end_at);
                $from_time = strtotime($row->start_at);
                $minutesDiff = round(abs($to_time - $from_time) / 60);
                if($minutesDiff > 0){
                    $shots_cavity = $this->Sitefunction->getIdWiseData("tbl_shots_cavities","data_id",$row->id);
                    $shot_id = !empty($shots_cavity) ? $shots_cavity->id : 0;
                    $model_id = !empty($shots_cavity) ? $shots_cavity->model_id : 0;
                    $model = $this->Sitefunction->getIdWiseData("tbl_mould_planning","mould_id",$model_id);
                    $cavities = !empty($model) && !empty($model->active_cavities) ? $model->active_cavities : 1;
                    $actul_data = !empty($row->actual_production) ? $row->actual_production : 0;
                    if($actul_data > 0){
                        $actual_production = round($actul_data * $cavities,2);
                    }else{
                        $actual_production = 0;
                    }
            ?>
            <tr>
                <!-- <td><?=$row->id;?></td> -->
                <td><?=date('Y-m-d',strtotime($row->start_at));?></td>
                <td><?=!empty($location->location_name) ? $location->location_name : '';?></td>
                <td><?=round($actul_data,2)?></td>
                <td><?=round($actual_production,2)?></td>
                <td><?=(date('H:i:s a',strtotime($row->start_at)));?></td>
                <td><?=(date('H:i:s a',strtotime($row->end_at)));?></td>
                <td><?=$minutesDiff.' mins.';?></td>
                <td><?=$plannedSKU;?></td>
                <th>
                    <select class="form-control m-input" onchange="functionUpdateData(this,'<?=$row->id;?>','<?=$shot_id;?>')">
                        <option value="" >Select SKU</option>
                        <?php if(!empty($shot_list)) : ?>
                            <?php foreach ($shot_list as $skey => $sval) : ?>
                                <option value="<?=$sval->mould_id;?>" <?=$model_id == $sval->mould_id ? 'selected' : '';?> ><?=$sval->mould_name;?> - <?=$sval->active_cavities;?></option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </th>
                <!-- <td align="center"> -->
                    <!-- <a class="btn action_btn editModal" rel="<?=$row->id;?>" href="javascript:void(0)" title="Edit" ><i class="flaticon-edit-1"></i></a> -->

                    <!-- <a class="btn action_btn" href="javascript:void(0)" title="View" ><i class="fa fa-eye"></i></a> -->
                  
                <!-- </td> -->
            </tr>
            <?php } } ?>
        <?php endif; ?>
    </tbody>
</table>
<div class="modal fade" id="editModalData" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" style="max-width: 1000px !important;" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">
                    Uptime Rejection Reason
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
        var resource_id = $("#resource_id").find("option:selected").val();
        var fromdate = $('input[name=formdate').val();
        var shift = $("#shift").val();
        var rid = "<?=$rid;?>";
        $.ajax({
            type: 'get',
            url: site_url+'admin/reason_master/ReasonMasterController/uptimeRejectedReason',
            data:{uptimeid:uptimeid,resource_id:resource_id,reason_type:"rejection",fromdate:fromdate,shift_id:shift,rid:rid},
            success:function(data){
              $(".rejection_div").html(data);
                $('#editModalData').modal('toggle');
            }
        });
    });
    function functionUpdateData(object,id,shot_id){
        var modal_id = $(object).val();
        var resource_id = $("#resource_id").find("option:selected").val();
        var fromdate = $('input[name=formdate').val();
        var shift = $("#shift").val();
        var rid = "<?=$rid;?>";
        if(modal_id){
            $.ajax({
                type: 'get',
                url: site_url+'admin/computervision/ComputerVisionController/updateCavitiesData',
                data:{modal_id:modal_id,data_id:id,shot_id:shot_id},
                success:function(data){
                    var url = site_url+"admin/iot/up/time/report?resource_id="+resource_id+"&fromdate="+fromdate+"&shift_id="+shift+"&rid="+rid;
                    location.replace(url);
                }
            });
        }
    }
</script>
