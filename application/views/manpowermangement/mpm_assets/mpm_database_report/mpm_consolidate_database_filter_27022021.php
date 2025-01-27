<?php
    $dylabels = $this->Sitefunction->getDynamicLables();
?>
<div class="form-group">
    <span class="btn btn-blueButton resetFilter">Reset</span>
</div>
<table class="table table-striped table-bordered table-hover" id="html_table" width="100%">
    <thead>
        <tr>
           <!--  <th>
                <?=$dylabels->area_label;?>
            </th> -->
            <th>
                <?=$dylabels->resource_label;?>
            </th>
            <th>
                Shift
            </th>
            <th>
                Total Number of Attendance
            </th>
            <th>Total</th>
            <th>
                Total Present
            </th>
            <th>
                Lineup Speed
            </th>
        </tr>
    </thead>
    <tbody>
        <?php
            
            // if(isset($department_list) && $department_list !=''){
                $this->load->model('MpmModel');
                // foreach ($department_list as $key => $value) {
                    // $location_data = $this->Sitefunction->getIdWiseDataAllData("locations","department_id",$value->department_id);
                    $i=1;
                    foreach ($location_data as $lkey => $lvalue) {
                        ?>
                        <tr>
                            
                           <!--  <td >
                                <?php if($i == 1):?> <?=$value->department_name;?> <?php endif;?>
                            </td> -->
                            
                            <td >
                                <?=$lvalue->location_name;?>
                            </td>
                            
                            
                            <td>
                                <?php $shifts = $this->Sitefunction->getIdWiseData("shifts","shift_id",$shift);?>
                                <?= $shifts->shift_name;?>
                            </td>
                            <td>
                                <?php 
                                    $zoneAttende = $this->MpmModel->getAssetsListLocationShiftWise($lvalue->location_id, $shift); 
                                    echo count($zoneAttende);
                                    ?>
                            </td>
                            <td>
                                <?php
                                $totalDepartmentShiftAttende = $this->MpmModel->getTotalAttendeInDepartmentShift($value->department_id, $shift);?>
                                <?= ($i == 1) ? count($totalDepartmentShiftAttende) : '';?>
                            </td>
                            <td>
                                <?php
                                
                                $presentCount = $this->MpmModel->getConsolidateAttendance($lvalue->location_id, $shift, $date);
                                echo $presentCount;
                                ?>
                            </td>   
                            <td>
                                <?php
                                $presentCountTotal = $this->MpmModel->getTotalPresentAttendeInDepartmentShift($value->department_id, $shift, $date);
                                //echo count($presentCountTotal);
                                $LineupSpeed = $this->MpmModel->getPresentAttendanceLineupSpeed(count($presentCountTotal));
                                ?>
                                <?= ($i == 1) ? (count($presentCountTotal) == 0) ? 0 : ($LineupSpeed != 0) ? $LineupSpeed->lineSpeed : 0 : '';?>
                            </td>  
                        </tr>
                        <?php
                        $i++;
                    
                    }
                // }
            // }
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