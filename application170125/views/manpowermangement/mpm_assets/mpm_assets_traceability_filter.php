<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID']; 
$dylabels = $this->Sitefunction->getDynamicLables();
?>

<div class="form-group">
    <span class="btn btn-blueButton resetFilter">Reset</span>
</div>
<table class="table table-striped table-bordered table-hover" id="html_table" width="100%">
    <thead>
        <tr>
            <th title="Field #2">
                Name
            </th>
            <th title="Field #2">
                Employee Id
            </th>
            <th>
                <?=$dylabels->area_label;?>
            </th>
            <th>
                <?=$dylabels->resource_label;?>
            </th>
            <th>
                Sub Resources
            </th>
            <th>
                Shift
            </th>
            <th>
                Date
            </th>
        </tr>
    </thead>
    <tbody>
        <?php
            if(isset($traceability) && $traceability !=''){
                foreach ($traceability as $key => $value) {
                    $user = $this->CommonConnectionModel->getIdWiseData("users","user_id",$value->user_id);
                    $department = $this->Sitefunction->getIdWiseData("departments","department_id",$value->department_id);
                    $location = $this->Sitefunction->getIdWiseData("locations","location_id",$value->location_id);
        ?>
        <tr>
            <td>
                <?=$user->firstname." ".$user->lastname;?>
            </td>
            <td>
                <?=$user->employee_id;?>
            </td>
            <td>
                <?=$department->department_name;?>
            </td>
            <td>
                <?=$location->location_name;?>
            </td>
            <td>
                <?php 
                if($user->subresource_id){
                    $subres = explode(',',$user->subresource_id);
                    $subdata = array();
                    foreach ($subres as $subkey => $subvalue) {
                        $subresource = $this->Sitefunction->getIdWiseData("subresources","subresource_id",$subvalue);

                        $subdata[] = $subresource->subresource_name;
                    }
                    //print_r($subdata);
                    echo $subResources = implode(',', $subdata);
                }
                ?>
            </td>
            <td>
                <?php $shift = $this->Sitefunction->getIdWiseData("shifts","shift_id",$value->user_shift);?>
                <?=ucfirst($shift->shift_name);?>
            </td>
            <td>
                <?= date('d-m-Y', strtotime($value->created_at));?>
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
        stateSave: true,
        order: [],
        dom: 'lBfrtip',
        "paging": true,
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
            "paging": true,
            buttons: [
                {extend: 'excel', text: 'Export to Excel'}  //'excel'
            ],
        });
    });
</script>
