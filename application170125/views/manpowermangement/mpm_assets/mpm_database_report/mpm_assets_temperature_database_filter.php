<?php
    if(isset($mpm_assets_list) && $mpm_assets_list !=''){
        foreach ($mpm_assets_list as $key => $value) {
?>
<tr>
    <td class="sticky-col first-col">
        <?=$value->firstname." ".$value->lastname;?>
    </td>
    <?php
        $h = 0;
        while ($h < 24) {
            $hour = date('H', strtotime(date('Y-m-d') . ' + ' . $h . ' hours'));
            $array_arg = array("mpm_asset_id"=>$value->mpm_asset_id,"hour"=>$hour,"date"=>$current_date);
            $temp_data = $this->MpmModel->getCurrentTemperature($array_arg);
            echo "<td>".$temp_data->temperature."</td>";
            $h++;
        }
    ?>
</tr>
<?php
        }
    }
?>