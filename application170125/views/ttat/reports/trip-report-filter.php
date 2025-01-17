<?php foreach($trucktrips as $key => $value): ?>
<tr>
    <td><?=$key+1;?></td>
    <td><?= $value->truck_name ?? '';?></td>
    <td><?= date('d/m/Y',strtotime($value->source_return_time));?></td>
    <td><?= $value->source_time ? date('H:i',strtotime($value->source_time)) : '';?></td>
    <td><?= $value->destination_time ? date('H:i',strtotime($value->destination_time)) : '';?></td>
    <td><?= $value->source_return_time ? date('H:i',strtotime($value->source_return_time)) : '';?></td>
    <td>
        <?php
            $difftime = "";
            if($value->source_time && $value->source_return_time):
                
                $source_time = new DateTime($value->source_time);
                $source_return_time = new DateTime($value->source_return_time);
                
                $diff = $source_return_time->diff($source_time);

                $difftime = $diff->format('%H:%I');
                
            endif;
        ?>
        <?=$difftime;?>
    </td>
    <td>
        <?php
            $difftime = "";
            if($value->destination_time && $value->source_return_time):
                $destination_time = new DateTime($value->destination_time);
                $source_return_time = new DateTime($value->source_return_time);
                $diff = $source_return_time->diff($destination_time);
                $difftime = $diff->format('%H:%I');
            endif;
        ?>
        <?=$difftime;?>
    </td>
    <td>
        <?php
            $difftime2 = "";
            if($value->lastHulOut && $value->source_time):
                $lastHulOutTime = new DateTime($value->lastHulOut->created_at);
                $source_time = new DateTime($value->source_time);
                $diff = $source_time->diff($lastHulOutTime);
                $difftime2 = $diff->format('%H:%I');
            endif;
        ?>
        <?=$difftime2;?>
    </td>
</tr>
<?php endforeach; ?>