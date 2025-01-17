<div class="form-group">
    <span class="btn btn-blueButton resetFilter">Reset</span>
</div>
<table id="sample_1" class="table-bordered display nowrap" style="width:100%">
    <thead>
        <tr>
            <th width="500">Question</th>
            <th>Is volunteer</th>
            <th width="300">User</th>
            <th width="200">Date</th>
        </tr>
    </thead>
    <tbody>
        <?php
            foreach ($questionlist as $key => $value) {
                $already_assigned_date = "";
                $array_arg = array("question_id"=>$value->question_id);
                $already_assigned = $this->ChecksheetWorkflowModel->checkAlreadyAssigned($array_arg);
        ?>
        <tr>
            <input type="hidden" name="question_id[]" value="<?=$value->question_id;?>">
            <td><b><?=$value->question_name;?></b></td>
            <td><input type="checkbox" name="cw_is_volunteer[<?=$value->question_id;?>][]" value="1" style="width: 20px;height: 20px;" <?=$already_assigned && $already_assigned->cw_is_volunteer == 1 ? "checked" : "";?>></td>
            <td>
                <select class="form-control m-select2 DynamicSelect" name="user_id[<?=$value->question_id;?>][]" style="width: 100%;" multiple>
                    <option value="">Select User</option>
                    <?php
                        foreach ($userlist as $keyU => $value_u) {
                            $array_arg = array("question_id"=>$value->question_id,"user_id"=>$value_u->user_id);
                            $already_assigned = $this->ChecksheetWorkflowModel->checkAlreadyAssigned($array_arg);
                            if($already_assigned){
                                $already_assigned_date = $already_assigned->cw_targetdate; 
                            }
                    ?>
                    <option value="<?=$value_u->user_id;?>" <?=$already_assigned && $already_assigned->user_id == $value_u->user_id ? 'selected' : '';?> ><?=$value_u->name;?></option>
                    <?php }
                    ?>
                </select>
            </td>
            <td>
                <input type="text" name="cw_targetdate[<?=$value->question_id;?>][]" class="form-control" value="<?=$already_assigned_date ? $already_assigned_date : '';?>">
            </td>
        </tr>
        <?php
            }
        ?>
    </tbody>
</table>


<script type="text/javascript">
    $('#sample_1').dataTable({
        order: [],
        "drawCallback": function( settings ) {
            $('.DynamicSelect').select2({
                placeholder:"--- Select User ---"
            });
        },
        aoColumnDefs: [
            {
                bSortable: false,
                aTargets: [ -1 ]
            }
        ]
    });

    $(document).on('click', '.resetFilter', function(){
        $('#sample_1').DataTable().destroy();

        $("#sample_1").DataTable({
            order: [],
            "drawCallback": function( settings ) {
                $('.DynamicSelect').select2({
                    placeholder:"--- Select User ---"
                });
            },
            aoColumnDefs: [
                {
                    bSortable: false,
                    aTargets: [ -1 ]
                }
            ]
        });
    });
</script>

<script type="text/javascript">
    $('.DynamicSelect').select2({
        placeholder:"--- Select User ---"
    });
</script>