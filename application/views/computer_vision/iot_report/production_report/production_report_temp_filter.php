<table id="sample_1" class="table-bordered display nowrap" style="width:100%">
    <thead>
        <tr>
            <th>Sr.No   </th>
            <?php if(!empty($formquestions)) : ?>
                <?php foreach ($formquestions as $qkey => $qs) : ?>
                    <th><?= htmlspecialchars((string) ($qs->fvf_main_field_name ?? ''), ENT_QUOTES, 'UTF-8'); ?></th>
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
            $date_mode = '';
            $range_start = '';
            $range_end = '';
            if(!empty($shift_data)){
                $start_time = $shift_data->start_time != '' ? $shift_data->start_time : '';
                $end_time = $shift_data->end_time != '' ? $shift_data->end_time : '';
                if($start_time != '' && $end_time != ''){
                    $date_mode = 'timestamp';
                    if(isset($shift_id) && $shift_id == 11){
                        $end_date = date('Y-m-d', strtotime($todate . ' +1 day'));
                        $range_start = $todate.' '.$start_time;
                        $range_end = $end_date.' '.$end_time;
                    }else{
                        $range_start = $todate.' '.$start_time;
                        $range_end = $todate.' '.$end_time;
                    }
                }
            }else{
                $date_mode = 'date';
                $range_start = $todate;
                $range_end = $todate;
            }
            ?>
            <?php foreach ($resource_list as $key => $rc): ?>
                <?php
                $location_id = (int) ($rc->location_id ?? 0);
                $tag_id = 0;
                $tag_data = $this->db->query(
                    "SELECT tag_id FROM ank_tags WHERE resource_id = ? AND tag_type = 'Machine ON' AND deleted_at = '0000-00-00 00:00:00'",
                    array($location_id)
                );
                if($tag_data->num_rows() > 0){
                    $tag_id = (int) $tag_data->row()->tag_id;
                }
                $actual_runtime = $this->IOTReportModel->get_actual_score(array(
                    'location_id' => $location_id,
                    'quarter_table' => $quarter_table,
                    'tag_id' => $tag_id,
                    'date_mode' => $date_mode,
                    'range_start' => $range_start,
                    'range_end' => $range_end,
                ));

                // echo $this->db->last_query().'<br>';
                ?>
                <tr>
                    <td><?= (int) $i++; ?></td>
                    <td><?= htmlspecialchars((string) ($rc->location_name ?? ''), ENT_QUOTES, 'UTF-8'); ?></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td><?= htmlspecialchars((string) ($actual_runtime ?? 0), ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?= htmlspecialchars((string) $target_run_time, ENT_QUOTES, 'UTF-8'); ?></td>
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
