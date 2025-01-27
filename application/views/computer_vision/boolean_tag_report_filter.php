<?php
    //echo '<pre>'; print_r($raw_header); print_r($raw_data);die();
    $cols_pan = !empty($header_list) ? count($header_list) + 9 : 0;
?>
<table id="sample_1" class="table-responsive table-bordered display nowrap" style="width:100%">
    <thead>
        <tr>
            <th>Date &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</th>
            <th>Shift</th>
            <th>Machine Name</th>
            <th>Alias</th>
            <th>Start Time</th>
            <th>Stop Time</th>
            <th>Total Duration(In Min)</th>
            <?php if(!empty($disp_tag_data) && $disp_tag_data == '1') : ?>
                <th>Tag Data</th>
            <?php endif;?>
            <th>Target/Min</th>
            <?php if(!empty($header_list)) {
                foreach ($header_list as $hkey => $hval) { ?>
                    <th><?=$hval;?></th>
                <?php }
            } ?>

            <?php if(!empty($disp_total) && $disp_total == '1' && !empty($selectedTag) ){ ?>
                <th>Total Production</th>
            <?php } ?>
            <th>Efficiency %</th>
            <th>Breakdown %</th>
        </tr>
    </thead>
    <tbody>
          <?php if(!empty($data_dashboard)) : ?>
            <tr style="background-color:#1d6e1d;color:#fff;">
                <?php 
                    $tag_dta = $data_dashboard['tagdata'];
                    $start_time = !empty($data_dashboard['start_time']) ? $data_dashboard['start_time'] : '';
                    $end_time = !empty($data_dashboard['end_time']) ? $data_dashboard['end_time'] : '';
                    $alias = $this->Sitefunction->fetchDataSingleRow('tbl_boolean_tag_alias', array('tag_id'=>$tagid, 'actual_value'=>$tag_dta, 'deleted_at'=>'0000-00-00 00:00:00'));
                    $time_span = !empty($data_dashboard['time_span']) ? $data_dashboard['time_span'] : '';
                    $target_data = ($alias && $alias->minutes_target) ? ($time_span * $alias->minutes_target) : 0;
                    $shift_data = $this->IOTModel->getShiftListCompanyWise($company_id,$start_time,$end_time);
                    $start_time_new = date('H:i',strtotime($start_time));
                    $end_time_new = date('H:i',strtotime($end_time));
                    $time_different = date_create($start_time_new)->diff(date_create($end_time_new))->format('%H:%i');
                    $time = explode(':', $time_different);
                    $timeformate_new = ($time[0]*60) + ($time[1]) + ($time[2]/60);
                    // $timeformate_new = date('H',strtotime($time_different)).'Hr '.date('i',strtotime($time_different)).'Min';
                    $total_tag_data = 0;
                ?>
                <td><span><?=(date('d-m-Y',strtotime($start_time)));?></span></td>
                <td style="width: 15%;"><?=(!empty($shift_data) ? $shift_data->shift_name : '');?></td>
                <td><?=!empty($resource) ? $resource->location_name : '';?></td>
                <td><?= $alias ? $alias->alias_value : ''?></td>
                <td><?=$start_time_new;?></td>
                <td><?=$end_time_new;?></td>
                <td><?=$timeformate_new;?></td>
                <!-- <td><?= $alias ? $alias->description : ''?></td> -->
                <?php if(!empty($disp_tag_data) && $disp_tag_data == '1') : ?>
                    <td><?=$tag_dta;?></td>
                <?php endif;?>
                <!-- <td style="text-align:right;" ><?=$time_span?></td> -->
                <td style="text-align:right;"><?=$target_data;?></td>
                <!-- <td></td> -->
                <!-- <td></td> -->
                <?php if(!empty($selectedTag)) {
                    foreach ($selectedTag as $skey => $srow) { 
                        $total_tag_data = $total_tag_data + $data_dashboard[$srow];
                     ?>
                        <td style="text-align:right;"><?=(isset($data_dashboard[$srow]) ? $data_dashboard[$srow] : '');?></td>
                    <?php }
                }?>
                <?php if(!empty($disp_total) && $disp_total == '1' && !empty($selectedTag)){ ?>
                    <td><?=$total_tag_data;?></td>
                <?php } ?>
                <td></td>
                <td></td>
            </tr>
        <?php endif; ?>
        <?php 
        foreach ($result as $key => $value) {
                $alias = $this->Sitefunction->fetchDataSingleRow('tbl_boolean_tag_alias', array('tag_id'=>$tagid, 'actual_value'=>$value->tag_data, 'deleted_at'=>'0000-00-00 00:00:00'));
                $efficiency_val = 0;
                if(!empty($value->actual_production) && !empty($alias) && !empty($alias->minutes_target)){
                    $target_d =   ($value->time_span * $alias->minutes_target);
                    if($target_d == 0){
                        $efficiency_val = "-";
                    }else{
                        $efficiency_val = round((($value->actual_production / $target_d) * 100),2);
                    }
                }
                $shift_data = $this->IOTModel->getShiftListCompanyWise($company_id,$value->start_at,$value->end_at);
                $start_time_new = date('H:i',strtotime($value->start_at));
                $end_time_new = date('H:i',strtotime($value->end_at));
                $time_different = date_create($start_time_new)->diff(date_create($end_time_new))->format('%H:%i');
                $time = explode(':', $time_different);
                $timeformate_new = ($time[0]*60) + ($time[1]) + ($time[2]/60);
                // $timeformate_new = date('H',strtotime($time_different)).'Hr '.date('i',strtotime($time_different)).'Min';
                $total_tag_data_new = 0;
                if($time_different > date("H:i",strtotime('00:00'))){
            ?>
            <tr>
                <td><span><?=(date('Y-m-d',strtotime($value->start_at)));?></span></td>
                <td style="width: 15%;"><?=(!empty($shift_data) ? $shift_data->shift_name : '');?></td>
                <td><?=!empty($resource) ? $resource->location_name : '';?></td>
                <td><?= $alias ? $alias->alias_value : ''?></td>
                <td><?=$start_time_new?></td>
                <td><?=$end_time_new?></td>
                <td><?=$timeformate_new;?></td>
                <!-- <td><?= $alias ? $alias->description : ''?></td> -->
                <?php if(!empty($disp_tag_data) && $disp_tag_data == '1') : ?>
                <td><?=$value->tag_data?></td>
                <?php endif;?>
                <!-- <td align="right"><?=$value->time_span?></td> -->
                <td align="right"><?= ($alias && $alias->minutes_target) ? ($value->time_span * $alias->minutes_target) : 0?></td>
                <!-- <td align="right"><?= ($value->actual_production) ? $value->actual_production : 0;?></td> -->
                <!-- <td align="right"><?=$efficiency_val;?></td> -->
                <?php if(!empty($selectedTag)) {
                    foreach ($selectedTag as $skey => $srow) { 
                        $total_tag_data_new = $total_tag_data_new + $value->$srow;
                    ?>
                        <td align="right"><?=(isset($value->$srow) ? $value->$srow : '');?></td>
                    <?php }
                }?>
                <?php if(!empty($disp_total) && $disp_total == '1' && !empty($selectedTag)){ ?>
                    <td><?=$total_tag_data_new;?></td>
                <?php } ?>
                <td></td>
                <td></td>
            </tr>

        <?php }
        }
        ?>
      
    </tbody>
</table>

<script type="text/javascript">
    $('#sample_1').dataTable({
        dom: 'Bfrtip',
        order: [],
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}  //'excel'
        ],
        "oLanguage": {
            "sEmptyTable": "No Data Found"
        }
    });
    //var coulmnData = JSON.parse('<?=$encodehr?>');
    //console.log(coulmnData);
    /*$('#sample_1').dataTable({
        'processing': true,
        'serverSide': true,
        dom: 'Bfrtip',
        order: [],
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}  //'excel'
        ],
        'ajax': {
            'url':site_url+'admin/computervision/ComputerVisionController/BooleanTagReportFilteredData',
            "type": "POST",
            'data': function(data){
                var resource_id = $("#resource_id").find("option:selected").val();
                var tag_id = $("#tag_id").find("option:selected").val();

                data.resource_id = resource_id;
                data.tag_id = tag_id;
            }
        },
        "columns": [
            { "data": "tag_data" },
            { "data": "start_at" },
            { "data": "end_at" },
            { "data": "time_span" },
        ]
    });*/
</script>