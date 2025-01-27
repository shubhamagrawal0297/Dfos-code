<table id="sample_1" class="table-bordered display nowrap" style="width:100%">
    <thead>
        <tr>
            <th>Sr.No   </th>
            <?php if(!empty($formquestions)) : ?>
                <?php foreach ($formquestions as $qkey => $qs) : ?>
                    <th><?=$qs->fvf_main_field_name ?? '';?></th>
                <?php endforeach; ?>
            <?php endif; ?>
            <th>Product Wise Output</th>
            <th>Actual Production</th>
            <th>Actual Runtime</th>
            <th>Target Run Time</th>
        </tr>
    </thead>
    <tbody>
        <?php if(!empty($resource_list)) : ?>
            <?php $i = 1; 
            $shift_arg = "";
            if(!empty($shift_data)){
                $start_time = $shift_data->start_time != '' ? $shift_data->start_time : '';
                $end_time = $shift_data->end_time != '' ? $shift_data->end_time : '';
                if($start_time != '' && $end_time != ''){
                    if($shift_id == 11){
                        $end_date = date('Y-m-d', strtotime($todate . ' +1 day'));
                        $date_arg = " where(timestamp(created_at) between '".$todate.' '.$start_time."' and '".$end_date.' '.$end_time."') ";
                    }else{
                        $date_arg = " where(timestamp(created_at) between '".$todate.' '.$start_time."' and '".$todate.' '.$end_time."') ";
                    }
                }
            }else{
                $date_arg = " where(date(created_at) between '".$todate."' and '".$todate."') ";
            }
            ?>
            <?php foreach ($resource_list as $key => $rc): ?>
                <?php 
                $location_id = $rc->location_id ?? 0;
                $tag_id = '';
                $tag_data = $this->db->query(" SELECT tag_id FROM ank_tags where resource_id = ".$location_id." AND tag_type = 'Machine ON' and deleted_at = '0000-00-00 00:00:00' ;");
                if($tag_data->num_rows() > 0){
                    $tag_id = $tag_data->row()->tag_id;
                }
                if($quarter_table == 'current_q'){
                    $table_name = "plc_floattable_".$location_id."_countbool"; 
                }else{
                    // $table_name = "plc_floattable_".$location_id.'_'.$quarter_table; 
                    $table_name = "plc_floattable_".$location_id.'_'.$quarter_table; 
                }
                $columns_name = !empty($tag_id) ? 'tag'.$tag_id : '';
                $array_arg = array("table_name"=>$table_name,"tagid"=>$columns_name,"date_arg"=>$date_arg);
                $actual_runtime = $this->IOTReportModel->get_actual_score($array_arg);

                // echo $this->db->last_query().'<br>';
                ?>
                <tr>
                    <td><?=$i++;?></td>
                    <td><?=$rc->location_name ?? '';?></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td><?=$actual_runtime ?? 0;?></td>
                    <td><?=$target_run_time;?></td>
                </tr>
            <?php endforeach ?>
        <?php endif; ?>
    </tbody>
</table>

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
