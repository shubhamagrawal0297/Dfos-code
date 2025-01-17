<?php 
    $tt1 = $tt2 = $tt3 = $tt4 = $tt5 = $tt6 = $tt7 = $tt8 = $tt9 = $tt10 = 0;
    $reportdata = !empty($report_data) && !empty($report_data[0]) ? $report_data[0] : array();
    if(!empty($quarter_table) && $quarter_table != 'current_q'){
    $tablename = "plc_floattable_".$resource_id."_".$quarter_table;
        if(!$this->db->table_exists($tablename)){
            $tablename = "plc_floattable_".$resource_id."_countbool";
        }
    }else{
        $tablename = "plc_floattable_".$resource_id."_countbool";
    }
    $tag1_data = $this->ThingsConnectModel->get_data($resource_id,"1",$reportdata->id);
    if(!empty($tag1_data)){
        $tag1 = $tag1_data->tag_id;
        $sql = "SELECT ";
        if($tag1_data->parameter_name == 'analog'){
            $sql .= "ROUND(AVG(tag".$tag1."),2) AS tag_data1 ";
        }else{
            $sql .= "SUM(tag".$tag1.") AS tag_data1 ";
        }
        $sql .= "FROM ".$tablename;
    }
    $tag2_data = $this->ThingsConnectModel->get_data($resource_id,"2",$reportdata->id);
    if(!empty($tag2_data)){
        $tag2 = $tag2_data->tag_id;
        $sql2 = "SELECT ";
        if($tag2_data->parameter_name == 'analog'){
            $sql2 .= "ROUND(AVG(tag".$tag2."),2) AS tag_data2 ";
        }else{
            $sql2 .= "SUM(tag".$tag2.") AS tag_data2 ";
        }
        $sql2 .= "FROM ".$tablename;
    }
    $tag3_data = $this->ThingsConnectModel->get_data($resource_id,"3",$reportdata->id);
    if(!empty($tag3_data)){
        $tag3 = $tag3_data->tag_id;
        $sql3 = "SELECT ";
        if($tag3_data->parameter_name == 'analog'){
            $sql3 .= "ROUND(AVG(tag".$tag3."),2) AS tag_data3 ";
        }else{
            $sql3 .= "SUM(tag".$tag3.") AS tag_data3 ";
        }
        $sql3 .= "FROM ".$tablename;
    }
    $tag4_data = $this->ThingsConnectModel->get_data($resource_id,"4",$reportdata->id);
    if(!empty($tag4_data)){
        $tag4 = $tag4_data->tag_id;
        $sql4 = "SELECT ";
        if($tag4_data->parameter_name == 'analog'){
            $sql4 .= "ROUND(AVG(tag".$tag4."),2) AS tag_data4 ";
        }else{
            $sql4 .= "SUM(tag".$tag4.") AS tag_data4 ";
        }
        $sql4 .= "FROM ".$tablename;
        
    }
    $tag5_data = $this->ThingsConnectModel->get_data($resource_id,"5",$reportdata->id);
    if(!empty($tag5_data)){
        $tag5 = $tag5_data->tag_id;
        $sql5 = "SELECT ";
        if($tag5_data->parameter_name == 'analog'){
            $sql5 .= "ROUND(AVG(tag".$tag5."),2) AS tag_data5 ";
        }else{
            $sql5 .= "SUM(tag".$tag5.") AS tag_data5 ";
        }
        $sql5 .= "FROM ".$tablename;
    }
    $tag6_data = $this->ThingsConnectModel->get_data($resource_id,"6",$reportdata->id);
    if(!empty($tag6_data)){
        $tag6 = $tag6_data->tag_id;
        $sql6 = "SELECT ";
        if($tag6_data->parameter_name == 'analog'){
            $sql6 .= "ROUND(AVG(tag".$tag6."),2) AS tag_data6 ";
        }else{
            $sql6 .= "SUM(tag".$tag6.") AS tag_data6 ";
        }
        $sql6 .= "FROM ".$tablename;
    }
    $tag7_data = $this->ThingsConnectModel->get_data($resource_id,"7",$reportdata->id);
    if(!empty($tag7_data)){
        $tag7 = $tag7_data->tag_id;
        $sql7 = "SELECT ";
        if($tag7_data->parameter_name == 'boolean'){
            $sql7 .= "GROUP_CONCAT(DISTINCT(tag".$tag7.")) AS tag_data7 ";
        }else{
            $sql7 .= "SUM(tag".$tag7.") AS tag_data7 ";
        }
        $sql7 .= "FROM ".$tablename;
    }
    $tag8_data = $this->ThingsConnectModel->get_data($resource_id,"8",$reportdata->id);
    if(!empty($tag8_data)){
        $tag8 = $tag8_data->tag_id;
        $sql8 = "SELECT ";
        if($tag8_data->parameter_name == 'boolean'){
            $sql8 .= "GROUP_CONCAT(DISTINCT(tag".$tag8.")) AS tag_data8 ";
        }else{
            $sql8 .= "SUM(tag".$tag8.") AS tag_data8 ";
        }
        $sql8 .= "FROM ".$tablename;
    }
    $tag9_data = $this->ThingsConnectModel->get_data($resource_id,"9",$reportdata->id);
    if(!empty($tag9_data)){
        $tag9 = $tag9_data->tag_id;
        $sql9 = "SELECT ";
        if($tag9_data->parameter_name == 'boolean'){
            $sql9 .= "GROUP_CONCAT(DISTINCT(tag".$tag9.")) AS tag_data9 ";
        }else{
            $sql9 .= "SUM(tag".$tag9.") AS tag_data9 ";
        }
        $sql9 .= "FROM ".$tablename;
    }
    $tag10_data = $this->ThingsConnectModel->get_data($resource_id,"10",$reportdata->id);
    if(!empty($tag10_data)){
        $tag10 = $tag10_data->tag_id;
        $sql10 = "SELECT ";
        if($tag10_data->parameter_name == 'boolean'){
            $sql10 .= "GROUP_CONCAT(DISTINCT(tag".$tag10.")) AS tag_data10 ";
        }else{
            $sql10 .= "SUM(tag".$tag10.") AS tag_data10 ";
        }
        $sql10 .= "FROM ".$tablename;
    }
?>

<style type="text/css">
    table#sample_1 > thead th{
        max-width: 350px;
        min-width: 150px;
    }
    table#sample_1 > tbody td{
        max-width: 350px;
        min-width: 150px;
    }
</style>
<table id="sample_1" class="table-bordered display nowrap" style="width:100%">
    <thead>
        <tr>
            <th>Date</th>
            <th>Hour</th>
            <th>Resource</th>
            <?php  
            // $col1 = $this->ThingsConnectModel->get_header_exists($module_id,"1");
            $header1 = $this->ThingsConnectModel->get_data($resource_id,"1");
            if(!empty($header1)){ ?>
                <th><?=$header1->tag_type ?? 'Columns1';?></th>
            <?php } ?>
            <?php  
            // $col2 = $this->ThingsConnectModel->get_header_exists($module_id,"2");
            $header2 = $this->ThingsConnectModel->get_data($resource_id,"2");
            if(!empty($header2)){ ?>
                <th><?=$header2->tag_type ?? 'Columns2';?></th>
            <?php } ?>
            <?php  
            // $col3 = $this->ThingsConnectModel->get_header_exists($module_id,"3");
            $header3 = $this->ThingsConnectModel->get_data($resource_id,"3");
            if(!empty($header3)){ ?>
                <th><?=$header3->tag_type ?? 'Columns3';?></th>
            <?php } ?>
            <?php  
            // $col4 = $this->ThingsConnectModel->get_header_exists($module_id,"4");
            $header4 = $this->ThingsConnectModel->get_data($resource_id,"4");
            if(!empty($header4)){ ?>
                <th><?=$header4->tag_type ?? 'Columns4';?></th>
            <?php } ?>
            <?php  
            // $col5 = $this->ThingsConnectModel->get_header_exists($module_id,"5");
            $header5 = $this->ThingsConnectModel->get_data($resource_id,"5");
            if(!empty($header5)){ ?>
                <th><?=$header5->tag_type ?? 'Columns5';?></th>
            <?php } ?>
            <?php  
            // $col6 = $this->ThingsConnectModel->get_header_exists($module_id,"6");
            $header6 = $this->ThingsConnectModel->get_data($resource_id,"6");
            if(!empty($header6)){ ?>
                <th><?=$header6->tag_type ?? 'Columns6';?></th>
            <?php } ?>
            <?php  
            // $col7 = $this->ThingsConnectModel->get_header_exists($module_id,"7");
            $header7 = $this->ThingsConnectModel->get_data($resource_id,"7");
            if(!empty($header7)){ ?>
                <th><?=$header7->tag_type ?? 'Columns7';?></th>
            <?php } ?>        
            <?php  
            // $col8 = $this->ThingsConnectModel->get_header_exists($module_id,"8");
            $header8 = $this->ThingsConnectModel->get_data($resource_id,"8");
            if(!empty($header8)){ ?>
                <th><?=$header8->tag_type ?? 'Columns8';?></th>
            <?php } ?>        
            <?php  
            // $col9 = $this->ThingsConnectModel->get_header_exists($module_id,"9");
            $header9 = $this->ThingsConnectModel->get_data($resource_id,"9");
            if(!empty($header9)){ ?>
                <th><?=$header9->tag_type ?? 'Columns9';?></th>
            <?php } ?>        
            <?php  
            // $col10 = $this->ThingsConnectModel->get_header_exists($module_id,"10");
            $header10 = $this->ThingsConnectModel->get_data($resource_id,"10");
            if(!empty($header10)){ ?>
                <th><?=$header10->tag_type ?? 'Columns10';?></th>
            <?php } ?>   
        </tr>
    </thead>
    <tbody>
        <?php 
        if(!empty($shift_hours) && !empty($reportdata) && !empty($resource)){
        $d_count = 0;
        // echo "<pre>";
        foreach ($shift_hours as $key => $srow) {    
            $reason_hours = !empty($srow->hour_start_time) ? date('H',strtotime($srow->hour_start_time)) : 0;
            $next_day = date('Y-m-d',strtotime($from_date.'+1 day'));
            if($d_count > 0){
                $todate = date('Y-m-d H:i:s',strtotime($next_day.' '.$srow->hour_end_time));
                $formdate = date('Y-m-d H:i:s',strtotime($next_day.' '.$srow->hour_start_time));
            }else{
                if(strtotime($srow->hour_start_time) >  strtotime($srow->hour_end_time) || $srow->hour_end_time == '23:59:59' ){
                    if($srow->hour_end_time == '23:59:59'){
                        $todate = date('Y-m-d H:i:s',strtotime($from_date.' '.$srow->hour_end_time));
                    }else{
                        $todate = date('Y-m-d H:i:s',strtotime($next_day.' '.$srow->hour_end_time));
                    }
                    $d_count++;
                }else{
                    $todate = date('Y-m-d H:i:s',strtotime($from_date.' '.$srow->hour_end_time));
                }
                $formdate = date('Y-m-d H:i:s',strtotime($from_date.' '.$srow->hour_start_time));
            }
            $current_date = $formdate;
            foreach ($report_data as $key => $value):
                
                $data1 = 0;$data2 = 0;$data3 = 0;$data4 = 0;$data5 = 0;$data6 = 0;$data7 = 0;$data8 = 0;$data9 = 0;$data10 = 0;
                if(isset($sql) && !empty($header1)){
                    $where1 = " WHERE created_at BETWEEN '".$formdate."' AND '".$todate."'";
                    $res1 = $this->db->query($sql.$where1);
                    $data1 = $res1->num_rows() > 0 ? $res1->row()->tag_data1 : 0;
                    $tt1 = $tt1 + $data1; 
                }
                if(isset($sql2) && !empty($header2)){
                    $where2 = " WHERE created_at BETWEEN '".$formdate."' AND '".$todate."'";
                    $res2 = $this->db->query($sql2.$where2);
                    $data2 = $res2->num_rows() > 0 ? $res2->row()->tag_data2 : 0;
                    $tt2 = $tt2 + $data2; 
                }
                if(isset($sql3) && !empty($header3)){
                    $where3 = " WHERE created_at BETWEEN '".$formdate."' AND '".$todate."'";
                    $res3 = $this->db->query($sql3.$where3);
                    $data3 = $res3->num_rows() > 0 ? $res3->row()->tag_data3 : 0;
                    $tt3 = $tt3 + $data3; 
                }
                if(isset($sql4) && !empty($header4)){
                    $where4 = " WHERE created_at BETWEEN '".$formdate."' AND '".$todate."'";
                    $res4 = $this->db->query($sql4.$where4);
                    $data4 = $res4->num_rows() > 0 ? $res4->row()->tag_data4 : 0;
                    $tt4 = $tt4 + $data4; 
                }
                if(isset($sql5) && !empty($header5)){
                    $where5 = " WHERE created_at BETWEEN '".$formdate."' AND '".$todate."'";
                    $res5 = $this->db->query($sql5.$where5);
                    $data5 = $res5->num_rows() > 0 ? $res5->row()->tag_data5 : 0;
                    $tt5 = $tt5 + $data5; 
                }
                if(isset($sql6) && !empty($header6)){
                    $where6 = " WHERE created_at BETWEEN '".$formdate."' AND '".$todate."'";
                    $res6 = $this->db->query($sql6.$where6);
                    $data6 = $res6->num_rows() > 0 ? $res6->row()->tag_data6 : 0;
                    $tt6 = $tt6 + $data6; 
                }
                if(isset($sql7) && !empty($header7)){
                    $where7 = " WHERE created_at BETWEEN '".$formdate."' AND '".$todate."'";
                    $res7 = $this->db->query($sql7.$where7);
                    $data7 = $res7->num_rows() > 0 ? $res7->row()->tag_data7 : 0;
                    $tt7 = $tt7 + $data7; 
                }
                if(isset($sql8) && !empty($header8)){
                    $where8 = " WHERE created_at BETWEEN '".$formdate."' AND '".$todate."'";
                    $res8 = $this->db->query($sql8.$where8);
                    $data8 = $res8->num_rows() > 0 ? $res8->row()->tag_data8 : 0;
                    $tt8 = $tt8 + $data8; 
                }
                if(isset($sql9) && !empty($header9)){
                    $where9 = " WHERE created_at BETWEEN '".$formdate."' AND '".$todate."'";
                    $res9 = $this->db->query($sql9.$where9);
                    $data9 = $res9->num_rows() > 0 ? $res9->row()->tag_data9 : 0;
                    $tt9 = $tt9 + $data9; 
                }
                if(isset($sql10) && !empty($header10)){
                    $where10 = " WHERE created_at BETWEEN '".$formdate."' AND '".$todate."'";
                    $res10 = $this->db->query($sql10.$where10);
                    $data10 = $res10->num_rows() > 0 ? $res10->row()->tag_data10 : 0;
                    $tt10 = $tt10 + $data10; 
                }
                

            ?>
            <tr>
                <td><?=date('d-m-Y',strtotime($from_date));?></td>
                <td><?=$srow->hour_start_time;?> - <?=$srow->hour_end_time;?></td>
                <td><?=$resource->location_name ?? '';?></td>
                <?php if(!empty($header1)) : ?>
                    <td><?=$data1 ?? 0;?></td>
                <?php endif; ?>
                <?php if(!empty($header2)) : ?>
                    <td><?=$data2 ?? 0;?></td>
                <?php endif; ?>
                <?php if(!empty($header3)) : ?>
                    <td><?=$data3 ?? 0;?></td>
                <?php endif; ?>
                <?php if(!empty($header4)) : ?>
                    <td><?=$data4 ?? 0;?></td>
                <?php endif; ?>
                <?php if(!empty($header5)) : ?>
                    <td><?=$data5 ?? 0;?></td>
                <?php endif; ?>
                <?php if(!empty($header6)) : ?>
                    <td><?=$data6 ?? 0;?></td>
                <?php endif; ?>
                <?php if(!empty($header7)) : ?>
                    <td><?=$data7 ?? 0;?></td>
                <?php endif; ?>
                <?php if(!empty($header8)) : ?>
                    <td><?=$data8 ?? 0;?></td>
                <?php endif; ?>
                <?php if(!empty($header9)) : ?>
                    <td><?=$data9 ?? 0;?></td>
                <?php endif; ?>
                <?php if(!empty($header10)) : ?>
                    <td><?=$data10 ?? 0;?></td>
                <?php endif; ?>
            </tr>
        <?php endforeach; ?>
        <?php } ?> 

        <tr>
            <td></td>
            <td></td>
            <td align="right"><strong>Total</strong></td>
            <?php if(!empty($header1)) : ?>
                <td><?=$tt1 ?? 0;?></td>
            <?php endif; ?>
            <?php if(!empty($header2)) : ?>
                <td><?=$tt2 ?? 0;?></td>
            <?php endif; ?>
            <?php if(!empty($header3)) : ?>
                <td><?=$tt3 ?? 0;?></td>
            <?php endif; ?>
            <?php if(!empty($header4)) : ?>
                <td><?=$tt4 ?? 0;?></td>
            <?php endif; ?>
            <?php if(!empty($header5)) : ?>
                <td><?=$tt5 ?? 0;?></td>
            <?php endif; ?>
            <?php if(!empty($header6)) : ?>
                <td>
                    <!-- <?=$tt6 ?? 0;?> -->
                </td>
            <?php endif; ?>
            <?php if(!empty($header7)) : ?>
                <td>
                    <!-- <?=$tt7 ?? 0;?>         -->
                </td>
            <?php endif; ?>
            <?php if(!empty($header8)) : ?>
                <td>
                    <!-- <?=$tt8 ?? 0;?> -->
                </td>
            <?php endif; ?>
            <?php if(!empty($header9)) : ?>
                <td>
                    <!-- <?=$tt9 ?? 0;?> -->
                </td>
            <?php endif; ?>
            <?php if(!empty($header10)) : ?>
                <td>
                    <!-- <?=$tt10 ?? 0;?>         -->
                </td>
            <?php endif; ?>
        </tr>
    <?php } ?>
      
    </tbody>
</table>
<?php $this->load->view("layout/DatatableJsCss");?>
<script type="text/javascript">
    $('#sample_1').dataTable({
        dom: 'Bfrtip',
        order: [],
        "pageLength": 10,
        buttons: [
            {extend: 'excel', text: 'Excel'}  //'excel'
        ],
    });
</script>
