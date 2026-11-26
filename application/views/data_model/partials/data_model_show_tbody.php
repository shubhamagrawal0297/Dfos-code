<?php foreach ($row_list as $rowindex => $row) : ?>
    <tr data-row-id="<?=$row->id?>">
        <td>
            <?php if (!empty($multi_print)) : ?>
            <div class="m-checkbox-list data-model-print-check"><label class="m-checkbox m-checkbox--brand"><input type="checkbox" class="data-model-print-row" value="<?= (int) $row->id ?>" title="Select for print"><span></span></label></div>
            <?php endif; ?>
            <a href="javascript:void(0)" class="action-icon editRow" title="Edit"><img src="<?=site_url()?>assets/image_used/edit.svg" width="16px"></a>
            <a href="javascript:void(0)" class="mr-2 action-icon saveRow" style="display:none;" title="Save"><img src="<?=site_url();?>assets/image_used/document-text-active.svg" width="16px"></a>
            <?php if(isset($assignee_delete) && !empty($assignee_delete) && in_array($this->user_id, explode(',', $assignee_delete))):?>
            <a class="deleteRow" data-id="<?=(!empty($row->id) ? $row->id : '');?>" data-rel="checkboxOptionTable"><img src="<?= site_url(); ?>assets/image_used/Delete.svg?>" alt="Delete" class="deleteIcon ml-0"></a>
            <?php endif;?>
            <a class="viewDetail" data-rel="<?=$data_model_id?>" data-id="<?=(!empty($row->id) ? $row->id : '');?>"><img src="<?= site_url(); ?>assets/image_used/view.svg?>" alt="View"></a>
        </td>
        <td><?= $row->reference_audit_id?></td>
        <?php foreach ($tags_list as $key => $value) : ?>
            <?php if(in_array($value->data_tag_column, $columns_list)) : ?>
                <?php $columnname = $value->data_tag_column; ?>
                <?php if($value->editable == 1 && !empty($value->assign_users) && in_array($this->user_id, explode(',', $value->assign_users))) :?>
                    <td>
                        <span class="cell-display"><?= htmlspecialchars($row->$columnname); ?></span>
                        <input type="text" class="form-control cell-edit" style="display:none;" data-column="<?=$columnname?>" value="<?= htmlspecialchars($row->$columnname); ?>">
                    </td>
                <?php else: ?>
                    <td><?= htmlspecialchars($row->$columnname); ?></td>
                <?php endif;?>
            <?php endif;?>
        <?php endforeach; ?>
    </tr>
<?php endforeach; ?>
