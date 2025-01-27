<?php
    //echo '<pre>'; print_r($raw_header); print_r($raw_data);die();
    $cols_pan = !empty($header_list) ? count($header_list) + 9 : 0;
?>
<table id="sample_1" class="table-responsive table-bordered display nowrap" style="width:100%">
    <thead>
        <tr>
            <th>Date</th>
            <th>Hour</th>
            <th>Shift</th>
            <th>Machine Name</th>
            <?php if(!empty($tag_id)) : ?>
                <th>Alias</th>
            <?php endif; ?>
            <?php if(!empty($disp_counter) && $disp_counter == '1' && !empty($tag_id)) : ?>
                <th>Tag Data</th>
            <?php endif;?>
            <!-- <th>Data COUNT</th> -->
            <?php if(!empty($header_list)) {
                foreach ($header_list as $hkey => $hval) { ?>
                    <th><?=$hval;?></th>
                <?php }
            } ?>
            <?php if(!empty($disp_total) && $disp_total == '1' && !empty($selectedTag) ){ ?>
                <th align="right">Total</th>
            <?php } ?>
            <th>Efficiency %</th>
            <th>Breakdown %</th>
        </tr>
    </thead>
    <tbody>
        <?php 
        if(!empty($result)){
        foreach ($result as $key => $value) {
                if(!empty($tag_id)){

                    $alias = $this->Sitefunction->fetchDataSingleRow('tbl_boolean_tag_alias', array('tag_id'=>$tagid, 'actual_value'=>$value->tag_data, 'deleted_at'=>'0000-00-00 00:00:00'));
                } 
                $shift_time = date('H:i:s',strtotime($value->shift_time));
                $shift_data = $this->db->query("select * from tbl_shift where company_id = ".$company_id." and  start_time <= '".$shift_time."' and end_time >= '".$shift_time."'")->row();
                // $shift_data = $this->IOTModel->getShiftListCompanyWise($company_id,$value->start_at,$value->end_at);
                // $start_time_new = date('H:i',strtotime($value->start_at));
                // $end_time_new = date('H:i',strtotime($value->end_at));
                // $time_different = date_create($start_time_new)->diff(date_create($end_time_new))->format('%H:%i');
                // $timeformate_new = date('H',strtotime($time_different)).'Hr '.date('i',strtotime($time_different)).'Min';
                $total_tag_data_new = 0;
                // if(!empty($shift_data)){
                if(isset($result[$key + 1]->created_hour) && $result[$key + 1]->created_hour != ''){
                    $next_hour = $result[$key + 1]->created_hour.':00';
                }else{
                    $next_hour = '00:00';
                }
                $newhour = $value->created_hour.':00';
                $newTime = date("H:i",strtotime($newhour));
                $printTime = date("H:i",strtotime($next_hour)).' - '.$newTime;
            ?>
            <tr>
                <td><span><?=(date('Y-m-d',strtotime($value->created_at)));?></span></td>
                <td align="right"><?=$printTime?></td>
                <td style="width: 15%;"><?=(!empty($shift_data) ? $shift_data->shift_name : '');?></td>
                <td><?=!empty($resource) ? $resource->location_name : '';?></td>
                <?php if(!empty($tag_id)) : ?>
                    <td ><?= $alias ? $alias->alias_value : ''?></td>
                <?php endif; ?>
                <?php if(!empty($disp_counter) && $disp_counter == '1' && !empty($tag_id)) : ?>
                    <td align="right"><?=$value->tag_data?></td>
                <?php endif; ?>
                <!-- <td align="right"><?=$value->data_count?></td> -->
                <?php if(!empty($selectedTag)) {
                    foreach ($selectedTag as $skey => $srow) { 
                        $tagnewid = 'tag'.$srow;
                        $totalArray[$srow] = $totalArray[$srow] + $value->$tagnewid;
                        $total_tag_data_new = $total_tag_data_new + $value->$tagnewid;
                    ?>
                        <td align="right"><?=(isset($value->$tagnewid) ? $value->$tagnewid : '');?></td>
                    <?php }
                }?>
                <?php if(!empty($disp_total) && $disp_total == '1' && !empty($selectedTag)){ ?>
                    <td align="right" ><?=$total_tag_data_new;?></td>
                <?php } ?>
                <td></td>
                <td></td>
            </tr>

            <?php } ?>
            <tr>
                <td></td>
                <td></td>
                <td></td>
                <td align="right" ><strong>Total : </strong></td>
                <?php if(!empty($tag_id)) : ?>
                    <td></td>
                <?php endif; ?>
                <?php if(!empty($disp_counter) && $disp_counter == '1' && !empty($tag_id)) : ?>
                    <td></td>
                <?php endif; ?>
                <?php if(!empty($selectedTag)) {
                    foreach ($selectedTag as $skey => $srow) { 
                        // foreach ($totalArray as $tokey => $to_val) { ?>
                            <td align="right"><strong><?=$totalArray[$srow];?></strong></td>
                    <?php 
                        // }    
                    }
                } ?>
                <?php if(!empty($disp_total) && $disp_total == '1' && !empty($selectedTag)){ ?>
                    <td></td>
                <?php } ?>
                <td></td>
                <td></td>
            </tr>
        <?php } ?>
      
    </tbody>
</table>
<?php $this->load->view("layout/DatatableJsCss");?>
<script type="text/javascript">
    $('#sample_1').dataTable({
        dom: 'Bfrtip',
        order: [],
        "ordering": false,
        // "paging":false,
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}  //'excel'
        ],
    });
</script>