<style type="text/css">
    table#sample_1 > thead th{
        max-width: 350px;
        min-width: 100px;
    }
    table#sample_1 > tbody td{
        max-width: 350px;
        min-width: 100px;
    }
</style>
<table id="sample_1" class="table-bordered display nowrap" style="width:100%">
    <thead>
        <tr>
            <th>Date</th>
            <th>Fromdate</th>
            <th>Todate</th>
            <th>Machine Name</th>
            <th>Model Name</th>
            <th>Actual Production</th>
            <th>Planned Production</th>
            <th>Rejection Action</th>
        </tr>
    </thead>
    <tbody>
        <?php if(!empty($result)) : ?>
            <?php foreach ($result as $key => $value) : ?>
                <?php 
                    $active_cavities = !empty($value->active_cavities) && $value->active_cavities >= 1 ? $value->active_cavities : 1;
                    $actual_shots = 0;
                    if($production_tag != "" && $table_name != ""){
                        $actual_shots = $this->ThingsConnectReportModel->getShots($table_name,$production_tag,$value->fromdate,$value->todate);
                        // echo $this->db->last_query();
                    } 

                    $actual_production = $actual_shots > 0 ? round($actual_shots * $active_cavities,2) : 0;
                ?>

                <tr>
                    <td><?=$value->report_date;?></td>
                    <td><?=$value->fromdate;?></td>
                    <td><?=$value->todate;?></td>
                    <td><?=$value->resource_name;?></td>
                    <td><?=$value->mould_name;?></td>
                    <td><?=$actual_production;?></td>
                    <td><?=$value->plan_production ?? 0;?></td>
                    <td>
                        <?php if($form_open_url != "") : ?>
                            <a class="btn action_btn editModal" href="<?=$form_open_url;?>" target="_blank" rel="noopener noreferrer" title="Edit" >
                                <i class="flaticon-edit-1"></i>
                            </a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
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
