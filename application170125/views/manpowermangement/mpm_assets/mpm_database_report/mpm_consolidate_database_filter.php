<?php
    $dylabels = $this->Sitefunction->getDynamicLables();
?>
<div class="form-group">
    <span class="btn btn-blueButton resetFilter">Reset</span>
</div>
<table class="table table-striped table-bordered table-hover" id="html_table" width="100%">
    <thead>
        <tr>
            <th><?=$dylabels->resource_label;?></th>
            <th>Shift</th>
            <th>Total Deployed Manpower</th>
        </tr>
    </thead>
    <tbody>
       <?php
        if(isset($locations) && $locations !=''){
            foreach ($locations as $key => $row) {
        ?>
        <tr>
            <td><?=(!empty($row->location_name) ? $row->location_name : "");?></td>
            <td><?=(!empty($row->shift_name) ? $row->shift_name : "");?></td>
            <td>
                <?=(!empty($row->user_count) && $row->user_count > 0 ? $row->user_count : "0");?>
            </td>
           
        </tr>
        <?php
                }
            }
        ?>
    </tbody>
</table>

<script type="text/javascript">
    var oTable = $('#html_table').dataTable({
        "paging":   false,
        stateSave: true,
        order: [],
        dom: 'lBfrtip',
        "scrollX": true,
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}  //'excel'
        ],
    }); 
    $(document).on('click', '.resetFilter', function(){
        $('#html_table').DataTable().destroy();

        $("#html_table").DataTable({
            "paging":   false,
            stateSave: true,
            order: [],
            dom: 'lBfrtip',
            "scrollX": true,
            buttons: [
                {extend: 'excel', text: 'Export to Excel'}  //'excel'
            ],
        });
    });
</script>