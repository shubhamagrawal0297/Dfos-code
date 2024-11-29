<table id="sample_2" class="table-bordered display nowrap" style="width:100%;table-layout: fixed;">
    <thead>
        <tr>
            <th title="Field #2" width="5%">Status</th>
            <th width="15%" id="group">Group</th>
            <th width="5%">Column</th>
            <th width="15%">Default Label</th>
            <th width="15%">Graph1 Trend 1 Hour</th>
            <th width="15%">Graph2 Trend 8 Hours</th>
            <th width="10%">Order</th>
            <th width="20%">Hyperlinked Report</th>
        </tr>
    </thead>
    <tbody>
        <?php
        if(!empty($graph_label)){
            foreach ($graph_label as $key => $row) {
        ?>
        <tr>
            <td width="5%">
                <input type="hidden" name="label_id[<?=$row->tag_id;?>]" value="<?=(!empty($row->label_id) ? $row->label_id : '');?>" >
                <input type="hidden" name="tag_id[<?=$row->tag_id;?>]" value="<?=($row->tag_id);?>" >
                <div class="form-group" style="display:inline-flex;">
                    <input type="checkbox" name="label_status[<?=$row->tag_id;?>]" <?=(!empty($row->status) && $row->status == 1 ? 'checked' : '');?> style="margin-top: 12px;" >
                </div>
            </td>
            <td width="15%;" id="group">
                <select class="form-control m-input" name="group_id[<?=$row->tag_id;?>]" >
                    <option value="">Select Group</option>
                    <?php if(!empty($group_list)) {
                        foreach ($group_list as $gkey => $grow) { ?>
                            <option value="<?=$grow->group_id;?>" <?=(!empty($row->group_id) && $row->group_id ==  $grow->group_id ? 'selected' : '');?> ><?=$grow->group_name;?></option>
                        <?php }
                    } ?>
                </select>
            </td>
            <td>tag<?=$row->tag_id;?></td>
            <td width="15%">
                <input type="hidden" class="form-control m-input" value="<?=$row->tag_type;?>" name="default_label[<?=($row->tag_id);?>]" > 
                    <p><?=ucfirst($row->tag_type);?></p>
            </td>
            <td width="15%" >
                <?php if($row->parameter_name == 'analog' && $row->tag_classification == 'Sensor' || $row->parameter_name == 'counter' && $row->tag_classification == 'Sensor') : ?>
                <div class="form-group" style="display:inline-flex;width: 100%;">
                <input type="text" class="form-control m-input" value="<?=(!empty($row->graph_trend_label) ? $row->graph_trend_label : '');?>" name="graph_trend_label[<?=($row->tag_id);?>]" style="width: 88%;" >  
                &nbsp;
                <input type="checkbox" name="graph_trend_label_status[<?=$row->tag_id;?>]" <?=(!empty($row->graph_trend_label_status) && $row->graph_trend_label_status == 1 ? 'checked' : '');?> style="margin-top: 12px;" >
                </div>
            <?php endif; ?>
            </td>
            <td width="15%">
                <div class="form-group" style="display:inline-flex;width: 100%;">
                <input type="text" class="form-control m-input" value="<?=(!empty($row->graph_trend_label_second) ? $row->graph_trend_label_second : '');?>" name="graph_trend_label_second[<?=($row->tag_id);?>]" style="width: 88%;" >&nbsp;  
                <input type="checkbox" name="graph_trend_label_second_status[<?=$row->tag_id;?>]" <?=(!empty($row->graph_trend_label_second_status) && $row->graph_trend_label_second_status == 1 ? 'checked' : '');?> style="margin-top: 12px;" >
                </div>
            </td>
            <td width="10%">
                <input type="number" class="form-control m-input" value="<?=(!empty($row->graph_order) && $row->graph_order > 0 ? $row->graph_order : $key+1);?>" name="graph_order[<?=($row->tag_id);?>]" >
            </td>
            <td width="20%">
                <input type="url" class="form-control m-input" value="<?=(!empty($row->tag_link) ? $row->tag_link : '');?>" pattern="https?://.+" name="tag_link[<?=($row->tag_id);?>]">        
            </td>
            <?php } } ?>
        </tr>
    </tbody>
</table>
<script type="text/javascript">
    $('#sample_2').dataTable({
        "paging":   false,
        "ordering": false,
        "info":     false,
        "searching": false
    });
</script>