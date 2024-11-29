<table class="m-datatable" id="html_table" width="100%">
    <thead>
        <tr>
            <th>
                Question Name
            </th>
            <th title="Field #2">
                Total Audit
            </th>
            <th title="Field #2">
                Total NotOk
            </th>
            <th title="Field #4">
                Percentage
            </th>
        </tr>
    </thead>
    <tbody>
        <?php
            
            foreach ($alarming_checkpoints_all as $key => $value) {
        ?>
        <tr>
            <td>
                <?=$value->question_name;?>
            </td>
            <td>
                <?=$value->total_question;?>
            </td>
            <td>
                <?=$value->notok_question;?>
            </td>
            <td>
                <?=$value->percentage;?>
            </td>
        </tr>
        <?php
            }
        ?>
    </tbody>
</table>
<script src="<?=site_url();?>assets/demo/demo3/custom/components/datatables/base/html-table.js" type="text/javascript"></script>