<?php foreach($list as $key => $value): ?>
<tr>
    <td><?=$value->fvf_main_form_name;?></td>
    <td><?=$value->area_id;?></td>
    <td><?=$value->area_name;?></td>
    <td><?=$value->resource_id;?></td>
    <td><?=$value->resource_name;?></td>
    <td><?=$value->subresource_id;?></td>
    <td><?=$value->subresource_name;?></td>
    <td><?=$value->fvf_schedule_frequency;?></td>
    <td><?=$value->fvf_schedule_startdate;?></td>
    <td><?=$value->fvf_schedule_enddate;?></td>
    <td><?=$value->last_audit->created_at ? date('m/d/Y',strtotime($value->last_audit->created_at)) : "";?></td>
    <td><?=$value->fvf_schedule_users;?></td>
    <td><?=$value->approver_users;?></td>
    <td>
        <?php if($value->last_audit):?>
            <a href="<?=site_url();?>admin/formviaform/report/checksheetaudit/view/<?=$value->last_audit->fvf_main_audit_id;?>" class="btn btn-primary" target="_blank" rel="noopener noreferrer">View</a>
        <?php endif;?>
    </td>
</tr>
<?php endforeach; ?>