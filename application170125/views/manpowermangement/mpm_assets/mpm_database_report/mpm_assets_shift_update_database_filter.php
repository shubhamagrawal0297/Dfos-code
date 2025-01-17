<?php
    $dylabels = $this->Sitefunction->getDynamicLables();
    $PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID']; 
?>
<div class="form-group">
    <span class="btn btn-blueButton resetFilter">Reset</span>
</div>
<table class="table table-striped table-bordered table-hover" id="html_table" width="100%">
    <thead>
        <tr>
            <th>
                <input type="checkbox" id="selectAll" form="form2" style="width: 20px;height: 20px;" />
            </th>
            <th title="Field #2">
                Name
            </th>
            <th>
                Gender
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
        </tr>
    </thead>
    <tbody>
        <?php
            if(isset($mpm_assets_list) && $mpm_assets_list !=''){
                foreach ($mpm_assets_list as $key => $value) {
                    $arg = array("user_id"=>$value->user_id,"department_id"=>$value->department_id,"location_id"=>$value->location_id,"shift_id"=>$value->user_shift,"plant_id"=>$PLANT_ID);
                    $undo = $this->MpmModel->checkLastUpdateUser($arg);
        ?>
        <tr <?= ($undo) ? 'style="background-color:lightgreen; color:#000"' : '';?>>
            <td>
                <input name="mpm_asset_ids[]" type="checkbox" value="<?=$value->user_id;?>" class="" form="form2" style="width: 20px;height: 20px;margin-left: 6px;">
            </td>
            <td>
                <?=$value->firstname." ".$value->lastname;?>
            </td>
            <td>
                <?= ($value->gender) ? ucfirst($value->gender) : '';?>
            </td>
            <td>
                <?=$value->employee_id;?>
            </td>
            <td>
                <input type="hidden" name="department_id_old[]" value="<?=$value->department_id;?>" form="form2">
                <?=$value->department_name;?>
            </td>
            <td>
                <input type="hidden" name="location_id_old[]" value="<?=$value->location_id;?>" form="form2">
                <?=$value->location_name;?>
            </td>
            <td>
                <?php 
                if($value->subresource_id){
                    $subres = explode(',',$value->subresource_id);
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
        "paging": false,
        buttons: [
            {extend: 'csv', text: 'Export to Csv'}  //'csv'
        ],
    }); 

    $(document).on('click', '.resetFilter', function(){
        $('#html_table').DataTable().destroy();

        $("#html_table").DataTable({
            stateSave: true,
            order: [],
            dom: 'lBfrtip',
            "scrollX": true,
            "paging": false,
            buttons: [
                {extend: 'csv', text: 'Export to Csv'}  //'csv'
            ],
        });
    });

    var allPages = oTable.fnGetNodes();
    
    $('#selectAll').click(function () {
        if ($(this).hasClass('allChecked')) {
            $(allPages).find('input[type="checkbox"]').prop('checked', false);
            $(".checker > span").removeClass("checked");
            //$(allPages).find('.checker > span').removeClass('checked'); // check all page
        } else {
            $(allPages).find('input[type="checkbox"]').prop('checked', true);
            $(".checker > span").addClass("checked");
            //$(allPages).find('.checker > span').addClass('checked'); // check all page
        }
        $(this).toggleClass('allChecked');
    });
</script>