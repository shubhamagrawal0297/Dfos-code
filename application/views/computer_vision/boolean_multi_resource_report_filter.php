<?php
    $whereArray = array();
    if(!empty($shift)){
        foreach ($shift as $sk => $sv) {
            $shift_data = $this->Sitefunction->getIdWiseData("tbl_shift","shift_id",$sv);
            $whereArray[$sk]['start_time'] = !empty($shift_data) && $shift_data->start_time != '' ? $shift_data->start_time : ''; 
            $whereArray[$sk]['end_time'] = !empty($shift_data) && $shift_data->end_time != '' ? $shift_data->end_time : ''; 
        } 
    }
?>
<table id="sample_1" class="table-responsive table-bordered display nowrap" style="width:100%">
    <thead>
        <tr>
            <th>Date</th>
            <th>shift</th>
            <th>Resource</th>
            <th>Alias</th>
            <th>Start Time</th>
            <th>Stop Time</th>
            <th>Total Duration</th>

            <th>Description</th>
            <th>Tag Data</th>
            <th>Time Span (in minutes)</th>
            <th>Target/Min</th>
            <th>Actual Production</th>
            <th>Efficiency % </th>
            <!-- <th>Operator</th> -->
            <!-- <th>Breakdown</th> -->
        </tr>
    </thead>
    <tbody>
        <?php if(!empty($resource_list)) : ?>
            <?php foreach ($resource_list as $r_key => $r_id) {
                $resource_data = $this->Sitefunction->getIdWiseData("locations","location_id",$r_id);
                if(!empty($resource_data)){
                    $tablename = "plc_floattable_".$r_id."_boolean_dashboard";
                    $fromdate = !empty($fromdate) ? date("Y-m-d",strtotime($fromdate)) : date("Y-m-d");
                    $dataList = $this->ComputerVisionModel->getBooleanData($tablename,$fromdate,$whereArray);
                    if(!empty($dataList)){
                        foreach ($dataList as $dkey => $drow) { 
                            // if($drow->time_span > 0){
                            $tag_id = substr($drow->tag, 3);
                            $alias = $this->Sitefunction->fetchDataSingleRow('tbl_boolean_tag_alias', array('tag_id'=>$tag_id, 'actual_value'=>$drow->tag_data, 'deleted_at'=>'0000-00-00 00:00:00'));
                            $tag_data = $this->Sitefunction->getIdWiseData("ank_tags","tag_id",$tag_id);
                            $efficiency_val = 0;
                            if(!empty($drow->actual_production) && !empty($alias) && !empty($alias->minutes_target)){
                                $target_d =   ($drow->time_span * $alias->minutes_target);
                                if($target_d == 0){
                                    $efficiency_val = "-";
                                }else{
                                    $efficiency_val = round((($drow->actual_production / $target_d) * 100),2);
                                }
                            }
                            $start_time = date('H:i',strtotime($drow->start_at));
                            $end_time = date('H:i',strtotime($drow->end_at));
                            $time_different = date_create($start_time)->diff(date_create($end_time))->format('%H:%i');
                            $timeformate_new = date('H',strtotime($time_different)).'Hr '.date('i',strtotime($time_different)).'Min';
                            $shift_data = $this->IOTModel->getShiftListCompanyWise($company_id,$drow->start_at,$drow->end_at);
                            if($time_different > date("H:i",strtotime('00:00'))){
                        ?>
                        <tr>
                            <td><span><?=(date('Y-m-d',strtotime($drow->start_at)));?></span></td>
                            <td><?=(!empty($shift_data) ? $shift_data->shift_name : '');?></td>
                            <td><?=(!empty($resource_data->location_name) ? $resource_data->location_name : '');?></td>
                            <td><?= $alias ? $alias->alias_value : ''?></td>
                            <td><span><?=($start_time);?></span></td>
                            <td><span><?=($end_time);?></span></td>
                            <td><?=$timeformate_new;?> </td>
                            <td><?= $alias ? $alias->description : ''?></td>
                            <td align="right"><?=$drow->tag_data?></td>
                            <td align="right"><?=$drow->time_span?></td>
                            <td align="right"><?= ($alias && $alias->minutes_target) ? ($drow->time_span * $alias->minutes_target) : 0?></td>
                            <td align="right"><?= ($drow->actual_production) ? $drow->actual_production : 0;?></td>
                            <td align="right"><?=$efficiency_val;?></td>
                            <!-- <td>-</td> -->
                            <!-- <td>-</td> -->
                        </tr>        
                    <?php }
                        }
                    }

                }

            } ?>
        <?php endif; ?>
    </tbody>
</table>

<script type="text/javascript">
    $('#sample_1').dataTable({
        dom: 'Bfrtip',
        // order: [],
        order: [[4, 'desc']],
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}  //'excel'
        ]
    });
    
</script>