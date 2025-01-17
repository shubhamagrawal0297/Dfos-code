<table class="m-datatable" id="html_table" width="100%">
    <thead>
        <tr>
            <th title="Field #2">
                Question Name
            </th>
            <th>
                Question Info
            </th>
            <th>
                Answer Type
            </th>
            <th title="Field #2">
                Section Name
            </th>
            <th title="Field #4">
                Action
            </th>
        </tr>
    </thead>
    <tbody>
        <?php
            if($question_list !=''){
                foreach ($question_list as $key => $value) {
        ?>
        <tr>
            <td>
                <?=$value->question_name;?>
            </td>
            <td>
                <?=$value->question_info;?>
            </td>
            <td>
                <?=$value->section_name;?>
            </td>
            <td>
                <?=$value->answer_type;?>
            </td>
            <td>
                <a href="<?=site_url();?>admin/question/list/<?=$checksheet_id;?>?question_id=<?=$value->question_id;?>"><i class="flaticon-edit-1 editIcon"></i></a>
                <a href="<?=site_url();?>admin/question/delete/<?=$value->question_id;?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon"></i></a>
            </td>
        </tr>
        <?php
                }
            }
        ?>
    </tbody>
</table>
<script src="<?=site_url();?>assets/demo/demo3/custom/components/datatables/base/html-table.js" type="text/javascript"></script>