<?php 
    foreach($alarm_notifications as $key => $row):
        $userdata = $this->User->getUserdataFromId($row->user_id);
?>
<tr>
    <td><?=$key+1;?></td>
    <td><?=$row->truck_name;?></td>
    <td><?=$row->alarm_name;?></td>
    <td><?=$userdata->name ?? "";?></td>
    <td><?=$row->message;?></td>
    <td><?=date('Y-m-d h:i A',strtotime($row->created_at));?></td>
    <td><?=$row->action_by_name;?></td>
    <td>
    <?php if($row->action_image):?>
      <a href="<?=$row->action_image;?>" target="_blank" rel="noopener noreferrer"><img src="<?=$row->action_image;?>" width="100"></a>
    <?php endif;?>
    </td>
    <td><?=$row->action_remark;?></td>
</tr>
<?php endforeach;?>