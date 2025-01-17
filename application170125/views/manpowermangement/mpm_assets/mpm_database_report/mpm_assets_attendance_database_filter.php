<?php
    $dylabels = $this->Sitefunction->getDynamicLables();
?>
<div class="form-group">
    <span class="btn btn-blueButton resetFilter">Reset</span>
</div>
<table class="table table-striped table-bordered table-hover" id="html_table" width="100%">
    <thead>
        <tr>
            <th class="sticky-col first-col" style="min-width: 200px;">
                Name
            </th>
            <th>
                <?=$dylabels->area_label;?>
            </th>
            <th>
                <?=$dylabels->resource_label;?>
            </th>
            <th>
                Shift
            </th>
            <?php
                foreach ($dates as $key => $value) {
                    $date_d = date("d/m/Y",strtotime($value)); 
                    echo "<th style='background: grey !important;border-right: 1px solid white;min-width:100px;'>".$date_d."</th>";
                }
            ?>
        </tr>
    </thead>
    <tbody>
        <?php
            if(isset($mpm_assets_list) && $mpm_assets_list !=''){
                foreach ($mpm_assets_list as $key => $value) {
        ?>
        <tr>
            <td class="sticky-col first-col">
                <?=$value->firstname." ".$value->lastname;?>
            </td>
            <td>
                <?=$value->department_name;?>
            </td>
            <td>
                <?=$value->location_name;?>
            </td>
            <td>
                <?=ucfirst($value->mpm_asset_shift);?>
            </td>
            <?php
                foreach ($dates as $key1 => $value_date) {
                    $array_arg = array("mpm_asset_id"=>$value->mpm_asset_id,"date"=>$value_date);
                    $attendance_data = $this->MpmModel->getCurrentDateAttendance($array_arg);
                    if($attendance_data){
                        echo "<td style='color:green;'>".$attendance_data->in_time_text."</td>";
                    }else{
                        echo "<td style='color:red;'></td>";
                    }
                }
            ?>
        </tr>
        <?php
                }
            }
        ?>
    </tbody>
</table>

<script type="text/javascript">
    var oTable = $('#html_table').dataTable({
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