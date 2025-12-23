<div class="m-portlet__body">
    <div class="m-portlet__body" style="padding: 0 !important;">
        <table id="sample_1" class="table table-bordered display nowrap" style="width:100%">
            <thead>
                <tr>
                    <th>Column</th>
                    <th>Value</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tags_list as $key => $value) : 
                    //if(in_array($value->data_tag_column, array($data_model_detail))):
                        $tag_column = $value->data_tag_column; ?>
                    <tr>
                        <td><?= $tag_column; ?></td>
                        <td><?= $data_model_detail->$tag_column; ?></td>
                    </tr>
                <?php 
                // endif;
                endforeach; ?>
            </tbody>

        </table>
    </div>
</div>