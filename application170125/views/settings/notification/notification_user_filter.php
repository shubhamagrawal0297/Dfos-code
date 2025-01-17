<div class="form-group">
                <span class="btn btn-blueButton resetFilter">Reset</span>
            </div>
<table id="sample_1" class="table-bordered display nowrap" style="width:100%">
    <thead>
        <tr>
            <th>
                <input type="checkbox" id="selectAll" form="form2" style="width: 20px;height: 20px;" />
            </th>
            <th title="Field #2">
                Name
            </th>
            <th title="Field #2">
                Email
            </th>
            <th>
                Phone
            </th>
            <th>
                Employee ID
            </th>
            <th>
                Comapny
            </th>
        </tr>
    </thead>
    <tbody>
    <?php
    //print_r($user_list);
    if(isset($user_list) && $user_list !=''){
        foreach ($user_list as $key => $value) {?>
    <tr>
        <td>
            <input name="user_ids[]" type="checkbox" value="<?=$value->user_id;?>" class="" form="form2" style="width: 20px;height: 20px;margin-left: 6px;">
        </td>
        <td>
            <?=$value->firstname." ".$value->lastname;?>
        </td>
        <td>
            <?=$value->email;?>
        </td>
        <td>
            <?=$value->unique_id;?>
        </td>
        <td>
            <?=$value->employee_id;?>
        </td>
        <td><?php 
            if($value->company_id != 0){
                $company = $this->CommonConnectionModel->getIdWiseData("companies","company_id",$value->company_id);
                echo $company->company_name;
            }?>
        </td>
    </tr>
    <?php
        }
    }?>
    </tbody>
</table>


<script type="text/javascript">
    var oTable = $('#sample_1').dataTable({
        stateSave: true,
        responsive: true,
        order: [],
        dom: 'lBfrtip',
        "paging": false,
        buttons: [
            
        ],
    }); 

    $(document).on('click', '.resetFilter', function(){
        $('#sample_1').DataTable().destroy();

        $("#sample_1").DataTable({
            stateSave: true,
            responsive: true,
            order: [],
            dom: 'lBfrtip',
            "paging": false,
            buttons: [
                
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