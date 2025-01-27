<table>
    <thead>
        <tr>
        <?php 
        echo '<th>Date.</th>';
        for ($k=0; $k <= 23 ; $k++) {
            echo '<th>'.$k.'</th>';
        }
        echo '<th width="6%">Avg</th>';
        ?>
        </tr>
    </thead>
    <tbody>
        <?php
        while (strtotime($start_date) >= strtotime($end_date)) {
            $timestamp = strtotime($start_date);
            $day = date('D', $timestamp);
            echo '<tr>'; 
            echo '<td>'.date('j',strtotime($start_date)).'</td>';
            $total_avg = 0; 
            for ($i=0; $i <= 23 ; $i++) {
                $raw_arg = array('date'=>date('Y-m-d', strtotime(date('Y-m', strtotime($start_date)).'-'.date('j',strtotime($start_date)) )), 'limit'=>$linespeed_limit, 'tag'=>$tag_id, 'resource_id'=>$location_id, 'hour'=>$i);
                $linespeedData = $this->ComputerVisionModel->linespeedGivenHourDataNew($raw_arg);
                $range = ($linespeedData) ? ($linespeedData->limit_count ? $linespeedData->limit_count : 0) : '';
                $color = 'gray';
                $per = '';
                if($range) {
                    $per = ($linespeedData->total_count && $linespeedData->total_count != 0 ) ? (($range/$linespeedData->total_count)*100) : 0;
                    if($per > 95) {
                        $color = 'green';
                    }

                    if($per >= 85 && $per <= 95) {
                        $color = 'orange';
                    }

                    if($per < 85) {
                        $color = 'red';
                    }    
                }
                $total_avg = $total_avg + $per;
                echo '<td class="'.$color.'" title="'.round($per,2).'%"></td>';
            }
            $avg_count = round($total_avg / 24,2);
            echo '<td width="6%" style="text-align:right;padding-right: 7px;" class="gray" title="Avg">'.$avg_count.'%</td>';
            $start_date = date ("Y-m-d", strtotime("-1 days", strtotime($start_date)));
            echo '</tr>';
        }?>
    </tbody>
</table>