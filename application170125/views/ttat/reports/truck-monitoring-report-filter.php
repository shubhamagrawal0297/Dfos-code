<?php
    $avg_trip_ar = array();
    $avg_time_ar = array();
    foreach($truckmonitoring as $key => $truckmnt):
?>
<tr>
    <td><?=date('d-m-Y',strtotime($key));?></td>
    <?php
        $avg_trip_ar_tr = array();
        foreach($truckmnt as $trucktrp): 
            if($trucktrp->truck_trips):
                $avg_trip_ar[$key][$trucktrp->truck_id] = $trucktrp->truck_trips;
            endif;
            if($trucktrp->truck_trips):
                $avg_time_ar[$key][$trucktrp->truck_id] = $trucktrp->avgTripHrs;
            endif;
    ?>
        <td><?=$trucktrp->truck_trips ? $trucktrp->truck_trips : '-';?></td>
        <td><?=$trucktrp->avgTripHrs ? $trucktrp->avgTripHrs : '-';?></td>
    <?php endforeach; ?>
</tr>
<?php endforeach; ?>

<tr style="background:#2964E8;color:white;">
    <td><strong>AVG</strong></td>
    <?php 
        foreach($trucks as $truck):
            
            $trip_clm = array_column($avg_trip_ar, $truck->id) ?? array();
            $trip_sum = array_sum($trip_clm);
            $trip_avg = number_format($trip_sum / count($trip_clm),2);

            $time_clm = array_column($avg_time_ar, $truck->id) ?? array();
            $trip_sum = array_sum($time_clm);
            $time_avg = number_format($trip_sum / count($time_clm),2);
    ?>
        <td><?=is_numeric($trip_avg) ? $trip_avg : '';?></td>
        <td><?=is_numeric($time_avg) ? $time_avg : '';?></td>
    <?php endforeach;?>
</tr>