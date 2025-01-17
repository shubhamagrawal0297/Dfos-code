 <table id="sample_1" class="table-bordered display">
    <thead>
        <tr>
            <th width="5%;" id="status">Status</th>
            <th width="5%" id="group">Group</th>
            <th width="5%;" id="topFill">Top Fill</th>
            <th width="10%;" id="column">Column</th>
            <th width="5%;" id="alarm">Alarm</th>
            <th width="10%;">Default Label</th>
            <th width="10%;">Raw Display Label</th>
            <th width="10%;">Dashboard Label</th>
            <th width="10%;">Dashboard Avg Label</th>
            <th width="10%;">Dashboard Max Label</th>
            <th width="10%;">Dashboard Min Label</th>
            <th width="5%;" id="order">Order</th>
            <th width="10%;">Hyperlinked Report</th>
            <th width="10%;" id="limit">Lower limit</th>
            <th width="10%;" id="maxlimit">Upper limit</th>
            <th width="10%;" id="maxlimit">Lower limit % <!-- (in percentage) --></th>
            <th width="10%;" id="maxlimit">Upper limit %<!-- (in percentage) --></th>
            <th width="20%;" id="tags">Tags</th>
            <th width="20%;" id="tags">kpi resize</th>
        </tr>
    </thead>
    <tbody>
        <?php
        if(!empty($label)){
            foreach ($label as $key => $row) {
        ?>
        <tr>
            <td width="5%;" id="status">
                <input type="hidden" name="label_id[<?=$row->tag_id;?>]" value="<?=(!empty($row->label_id) ? $row->label_id : '');?>" >
                <input type="hidden" name="tag_id[<?=$row->tag_id;?>]" value="<?=($row->tag_id);?>" >
                <input type="hidden" name="default_label[<?=$row->tag_id;?>]" value="<?=$row->tag_type?>" >
                <div class="form-group" style="display:inline-flex;">
                    <input type="checkbox" name="label_status[<?=$row->tag_id;?>]" <?=(!empty($row->status) && $row->status == 1 ? 'checked' : '');?> style="margin-top: 12px;" >
                </div>
            </td>
            <td width="5%;" id="group">
                <select class="form-control m-input" name="group_id[<?=$row->tag_id;?>]" >
                    <option value="">Select Group</option>
                    <?php if(!empty($group_list)) {
                        foreach ($group_list as $gkey => $grow) { ?>
                            <option value="<?=$grow->group_id;?>" <?=(!empty($row->group_id) && $row->group_id ==  $grow->group_id ? 'selected' : '');?> ><?=$grow->group_name;?></option>
                        <?php }
                    } ?>
                </select>
            </td>
            <td width="5%;" id="topFill">
                <div class="form-group" style="display:inline-flex;">
                    <input type="checkbox" name="label_topfill[<?=$row->tag_id;?>]" <?=(!empty($row->topfill) && $row->topfill == 1 ? 'checked' : '');?> style="margin-top: 12px;" />
                </div>
            </td>
            <td width="10%;" id="column" >
                tag<?=$row->tag_id;?>
            </td>
            <td width="3%;">
                <div class="form-group" style="display:inline-flex;">
                    <input type="checkbox" name="is_alarm[<?=$row->tag_id;?>]" <?=(!empty($row->isalarm) && $row->isalarm == '1' ? 'checked' : '');?> style="margin-top: 12px;" />
                </div>
            </td>
            <td width="10%;">
                <input type="hidden" class="form-control m-input" value="<?=$row->tag_type;?>" name="default_name[<?=($row->tag_id);?>]" disabled > 
                    <p><?=ucfirst($row->tag_type);?></p>
            </td>
            <td width="10%;">
                <?php if($row->parameter_name == 'analog' && $row->tag_classification == 'Sensor' || $row->parameter_name == 'counter' && $row->tag_classification == 'Sensor') : ?>
                <div class="form-group" style="display:inline-flex;width: 100%;">
                <input type="text" class="form-control m-input" value="<?=(!empty($row->tag_dashboard) ? $row->tag_dashboard : '');?>" name="label_name[<?=($row->tag_id);?>]" style="width: 88%;" >  
                &nbsp;
                <input type="checkbox" name="tag_dashboard_status[<?=$row->tag_id;?>]" <?=(!empty($row->tag_dashboard_status) && $row->tag_dashboard_status == 1 ? 'checked' : '');?> style="margin-top: 12px;" >
                </div>
            <?php endif; ?>
            </td>
            <td width="10%;">
                <?php if($row->parameter_name == 'counter' && ($row->tag_classification == 'Sensor' || $row->tag_classification == "Manual")) : ?>
                <div class="form-group" style="display:inline-flex;width: 100%;">
                <input type="text" class="form-control m-input" value="<?=(!empty($row->tag_label) ? $row->tag_label : '');?>" name="label_name_dashboard[<?=($row->tag_id);?>]" style="width: 88%;" >&nbsp;  
                <input type="checkbox" name="tag_label_status[<?=$row->tag_id;?>]" <?=(!empty($row->tag_label_status) && $row->tag_label_status == 1 ? 'checked' : '');?> style="margin-top: 12px;" >
                </div>
                <?php endif; ?>
            </td>
            <td width="10%;">
                <?php if($row->parameter_name == 'analog' && $row->tag_classification == 'Sensor' || $row->parameter_name == 'analog' && $row->tag_classification == 'Manual') : ?>
                <div class="form-group" style="display:inline-flex;width: 100%;">
                <input type="text" class="form-control m-input" value="<?=(!empty($row->tag_avg) ? $row->tag_avg : '');?>" name="label_name_avg[<?=($row->tag_id);?>]" style="width: 88%;" > &nbsp;
                <input type="checkbox" name="tag_avg_status[<?=$row->tag_id;?>]" <?=(!empty($row->tag_avg_status) && $row->tag_avg_status == 1 ? 'checked' : '');?> style="margin-top: 12px;" >
                </div>
                <?php endif; ?> 
            </td>
            <td width="10%;">
                <?php if($row->parameter_name == 'analog' && $row->tag_classification == 'Sensor') : ?>
                <div class="form-group" style="display:inline-flex;width: 100%;">
                <input type="text" class="form-control m-input" value="<?=(!empty($row->tag_max) ? $row->tag_max : '');?>" name="label_name_max[<?=($row->tag_id);?>]" style="width: 88%;" > &nbsp;
                <input type="checkbox" name="tag_max_status[<?=$row->tag_id;?>]" <?=(!empty($row->tag_max_status) && $row->tag_max_status == 1 ? 'checked' : '');?> style="margin-top: 12px;" >
                </div>
                <?php endif; ?>  
            </td>
            <td width="10%;">
                <?php if($row->parameter_name == 'analog' && $row->tag_classification == 'Sensor') : ?>
                <div class="form-group" style="display:inline-flex;width: 100%;">
                <input type="text" class="form-control m-input" value="<?=(!empty($row->tag_min) ? $row->tag_min : '');?>" name="label_name_min[<?=($row->tag_id);?>]" style="width: 88%;" > &nbsp;

                <input type="checkbox" name="tag_min_status[<?=$row->tag_id;?>]" <?=(!empty($row->tag_min_status) && $row->tag_min_status == 1 ? 'checked' : '');?> style="margin-top: 12px;" >
                </div>
                <?php endif; ?> 
            </td>
            <td width="5%;" id="order">
                <input type="number" class="form-control m-input" value="<?=(!empty($row->order) && $row->order > 0 ? $row->order : $key+1);?>" name="label_order[<?=($row->tag_id);?>]" >
            </td>
            <td width="10%;">
                <input type="url" class="form-control m-input" value="<?=(!empty($row->tag_link) ? $row->tag_link : '');?>" pattern="https?://.+" name="label_rul[<?=($row->tag_id);?>]">        
            </td>
            <td width="10%;" id="limit">
                <input type="text" class="form-control m-input" value="<?=(!empty($row->label_limit) ? $row->label_limit : '');?>" name="label_limit[<?=($row->tag_id);?>]"> 
            </td>
            <td width="10%;" id="maxlimit">
                <input type="text" class="form-control m-input" value="<?=(!empty($row->label_limit_max) ? $row->label_limit_max : '');?>" name="upper_limit[<?=($row->tag_id);?>]"> 
            </td>
            <td width="10%;" id="maxlimit">
                <input type="text" class="form-control m-input" value="<?=(!empty($row->lowar_limit) ? $row->lowar_limit : '');?>" name="lowar_limit_per[<?=($row->tag_id);?>]"> 
            </td>
            <td width="10%;" id="maxlimit">
                <input type="text" class="form-control m-input" value="<?=(!empty($row->uppar_limit) ? $row->uppar_limit : '');?>" name="uppar_limit_per[<?=($row->tag_id);?>]"> 
            </td>
            <td width="20%;" id="tags">
                <select class="form-control m-input" name="tags[<?=($row->tag_id);?>]">
                    <option value="">Select Tag</option>
                    <?php if(!empty($ank_tags)) : ?>
                        <?php foreach ($ank_tags as $tkey => $trow) : ?>
                            <option value="<?=$trow->tag_id;?>" <?=($row->tags == $trow->tag_id ? 'selected' : '');?> > tag<?=$trow->tag_id;?> <?=$trow->tag_type;?> </option>
                        <?php endforeach; ?>
                    <?php endif;?>
                </select>
                <!-- <input type="text" class="form-control m-input" value="<?=(!empty($row->uppar_limit) ? $row->uppar_limit : '');?>" name="uppar_limit_per[<?=($row->tag_id);?>]">  -->
            </td>
            <td width="20%;" id="tags">
                <select class="form-control m-input" name="resize[<?=($row->tag_id);?>]">
                    <option value="">Select kpi resize</option>
                    <option value="small" <?=(!empty($row->kpi_resize) && $row->kpi_resize == 'small' ? 'selected' : '');?> >small</option>
                    <option value="large" <?=(!empty($row->kpi_resize) && $row->kpi_resize == 'large' ? 'selected' : '');?> >large</option>
                    <option value="extra_large" <?=(!empty($row->kpi_resize) && $row->kpi_resize == 'extra_large' ? 'selected' : '');?> >extra large</option>   
                </select>
            </td>
            <?php } } ?>
        </tr>
    </tbody>
</table>
<script type="text/javascript">
    $('#sample_1').dataTable({
        "paging":   false,
        "ordering": false,
        "info":     false,
        "searching": false
    });
</script>