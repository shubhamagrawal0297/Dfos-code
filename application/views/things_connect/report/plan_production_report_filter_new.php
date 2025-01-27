<?php $total_pp = 0;$total_ap = 0;$total_df = 0;$total_ac = 0;$total_rj = 0;$total_rp = 0;$total_dt = 0;$total_dp = 0;$total_oe = 0;$total_ab = 0;$total_pt = 0;$total_qt = 0;$total_up = 0; ?>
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
            <!-- <th>Shift</th> -->
            <td>Sr.No.</td>
            <th>Machine Name</th>
            <th>Date</th>
            <th>Hour</th>
            <th>SKU/Model</th>
            <th>Start Date</th>
            <th>End Date</th>
            <th>Total Planned Production</th>
            <th>Planned Production / Min</th>
            <th>Total Available Min</th>
            <th>NPA</th>
            <th>Planned DownTime</th>
        </tr>
    </thead>
    <tbody>
        <?php 
            if(!empty($result)) {
                $sr_no = 0;
                foreach ($result as $key => $row) {
                    $sr_no++;
                    ?>
                    <tr>
                        <td><?=$sr_no;?></td>
                        <td><?=$resource->location_name;?></td>
                        <td><?=date('d-m-Y',strtotime($row->starttime_working));?></td>
                        <td><?=$row->shift_hour_start;?> - <?=$row->shift_hour_end;?></td>
                        <td><?=$row->mould_name;?></td>
                        <td><?=date('d-m-Y H:i:s',strtotime($row->starttime_working));?></td>
                        <td><?=date('d-m-Y H:i:s',strtotime($row->endtime_working));?></td>
                        <td align="right"><?=$row->total_plan_production;?></td>
                        <td align="right"><?=$row->plan_production_minutes;?></td>
                        <td align="right"><?=$row->available_minutes;?></td>
                        <td align="right"><?=$row->total_hourly_npa;?></td>
                        <td align="right"><?=$row->downtime_rejection;?></td>
                    </tr>
                   <?php  
                }
            }
            ?>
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
