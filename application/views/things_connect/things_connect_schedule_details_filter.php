<table class="" style="width:100%; display: inline-block; overflow: auto;"> <!-- table-bordered display nowrap -->
    <thead>
        <tr>
            <th style="border-right: 1px solid #ccc; min-width: 150px;">Tags</th>
        <?php $start_date = date('Y-m-d'); ?>    
            <th style="width: 100%"><?= date('d-m-Y');?></th>
        </tr>
    </thead>
    <tbody>
        <?php
        if(!empty($resourceTags)) {
            foreach ($resourceTags as $key => $value) {
                $tag_id = 'tag'.$value->tag_id;
                $booleanData = $this->ComputerVisionModel->resourceTagBooleanValue(array('resource_id'=>$resource_id, 'date'=>$date, 'tag'=>$tag_id));
                $slabs = '';
                if($booleanData) {
                	//$divintopieces = count($booleanData)/100;
                    foreach ($booleanData as $bkey => $bvalue) {
                        //'status'=>$bvalue->tag_data, 
                        $boolColor = $this->ComputerVisionModel->resourceTagBooleanValueColor(array('resource_id'=>$resource_id, 'tag_id'=>$value->tag_id ));
                        $color = '#FBEC13';
                        if($boolColor) {
                            foreach ($boolColor as $ckey => $cvalue) {
                                $cond = $cvalue->tag_operator;
                                if($cond == '='){
                                    $condition = ($bvalue->tag_data == $cvalue->tag_value);
                                } else if($cond == '!='){
                                    $condition = ($bvalue->tag_data != $cvalue->tag_value);
                                } else if($cond == '>='){
                                    $condition = ($bvalue->tag_data >= $cvalue->tag_value);
                                } else if($cond == '<='){
                                    $condition = ($bvalue->tag_data <= $cvalue->tag_value);
                                }

                                if($condition) {
                                    $color = $cvalue->tag_color;
                                }
                            }
                        }

                        $percentage = ($bvalue->time_span > 0) ? number_format((($bvalue->time_span/1440)*100),2) : 0;
                        $slabs .= '<span title="'.$bvalue->tag_data.'" class="slabBox" style="width: '.$percentage.'%; background-color: '.$color.'; "></span>';
                    }
                }
                echo '<tr>';
                echo '<td style="border-right: 1px solid #ccc; background-color: rgb(30,62,158); color: #fff;">'.$value->tag_type.'</td>';
                echo '<td>'.$slabs.'</td>';
                echo '</tr>';
            }
        }
        ?>
    
    </tbody>
</table>

<script type="text/javascript">
    $('#sample_1').dataTable({
        dom: 'Bfrtip',
        order: [],
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}      //'excel'
        ],
        aoColumnDefs: [
            {
                bSortable: false,
                aTargets: [ -1 ]
            }
        ]
    });
</script>