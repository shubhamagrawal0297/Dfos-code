<?php 

$company_id = $this->session->userdata('company_data') ['company_id'];
$login_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
$background_color = array("#FE66CB","#34278F");
?>
<style type="text/css">
    .table-bordered {
        border: 1px solid #cacfdf !important;
    }
    .table-bordered th, .table-bordered td{
        border: 1px solid #cacfdf !important;
    }
</style>
<div class="row">
    <?php if(!empty($moduleList)) : ?>
        <?php foreach ($moduleList as $mkey => $mrow) :
            $shift_total = 0;
            $shift_name = ""; 
            $shiftA_count = 0;
            $shiftB_count = 0;
            $shiftC_count = 0;
            $module_count = 0;

            $undefind_a = 0;
            $undefind_b = 0;
            $undefind_c = 0;
            $undefind_status = false;
        ?>
            <div class="col-md-6">
                <div class="m-portlet m-portlet--tab">
                    <div class="m-portlet__head" style="background: <?=$background_color[$mkey];?>;color: #fff;">
                        <div class="m-portlet__head-caption mt-4 row" style="display:flex;">
                            <div class="col-md-6">
                                <div class="m-portlet__head-title">
                                    <span class="m-portlet__head-icon m--hide">
                                        <i class="la la-gear"></i>
                                    </span>
                                    <h3 class="m-portlet__head-text" style="color: #fff;">
                                        <?=$mrow->module_name;?> : <span id="module_count_<?=$mrow->module_id;?>"></span>
                                    </h3>
                                </div>
                            </div>
                            <div class="col-md-6 text-right">
                                <!-- <strong><span id="sample_<?=$mrow->module_id;?>"></span></strong> -->
                            </div>
                        </div>
                    </div>
                    <div class="m-portlet__body">
                        <div class="row" style="margin-left: auto;margin-right: auto;">
                            <div class="col-md-4" style="background:#538234;max-width: 30% !important;margin: 0px 6px;">
                                <h3 class="m-portlet__head-text" style="color: #fff;margin-top: 7px;" >A : 
                                    <span id="shift_a_<?=$mrow->module_id;?>">0</span></h3>
                            </div>
                            <div class="col-md-4" style="background:#C55B11;max-width: 30% !important;margin: 0px 6px;">
                                <h3 class="m-portlet__head-text" style="color: #fff;margin-top: 7px;" >B : 
                                    <span id="shift_b_<?=$mrow->module_id;?>">0</span></h3>
                            </div>
                            <div class="col-md-4" style="background:#01B0F1;max-width: 30% !important;margin: 0px 6px;">
                                <h3 class="m-portlet__head-text" style="color: #fff;margin-top: 7px;" >C : 
                                    <span id="shift_c_<?=$mrow->module_id;?>">0</span></h3>
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-md-12" style="padding:0;" >
                                <table class="table table-striped table-bordered">
                                    <thead style="color:#FFF;">
                                        <tr>
                                            <td style="background:#4473C5;"><strong>CBU Code</strong></td>
                                            <td style="background:#538234;" ><strong>A Count</strong></td>
                                            <td style="background:#C55B11;"><strong>B Count</strong></td>
                                            <td style="background:#01B0F1;"><strong>C Count</strong></td>
                                            <td style="background:#FE66CB;"><strong>Day Total</strong></td>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $resourceList = $this->IOTModel->getModuleWiseResourceList($company_id,$mrow->module_id);
                                        if(!empty($resourceList)){
                                            foreach ($resourceList as $rkey => $rrow) { 
                                                if(!empty($quarter_year) && $quarter_year != 'current_q' && !empty($quarter_value) && $quarter_value != 'current_quarter'){
                                                    $tablename = "plc_floattable_".$rrow->resource_id."_".$quarter_value."_".$quarter_year;
                                                    // echo $tablename;
                                                    if(!$this->db->table_exists($tablename)){
                                                        $tablename = "plc_floattable_".$rrow->resource_id;
                                                    }
                                                }else{
                                                    $tablename = "plc_floattable_".$rrow->resource_id;
                                                }

                                                $today = date('Y-m-d',strtotime($formdate));
                                              
                                                $fromdate1 = !empty($shift_active[0]) ? $shift_active[0]->start_time : '';
                                                $todate1 = !empty($shift_active[0]) ? $shift_active[0]->end_time : '';

                                                $fromdate2 = !empty($shift_active[1]) ? $shift_active[1]->start_time : '';
                                                $todate2 = !empty($shift_active[1]) ? $shift_active[1]->end_time : '';

                                                $fromdate3 = !empty($shift_active[2]) ? $shift_active[2]->start_time : '';
                                                $todate3 = !empty($shift_active[2]) ? $shift_active[2]->end_time : '';

                                                $resultList = $this->IOTModel->getTagResultSuper($tablename,$rrow->keytagcol,$rrow->valuetagcol,$fromdate1,$todate3);
                                                if(!empty($resultList)){
                                                    foreach ($resultList as $rkey => $rval) {
                                                        $alias = $this->Sitefunction->fetchDataSingleRow('tbl_boolean_tag_alias', array('tag_id'=>$rrow->key_tag, 'actual_value'=>trim($rval->key_tag), 'deleted_at'=>'0000-00-00 00:00:00'));
                                                        // echo $this->db->last_query();exit;
                                                        $alias_value = !empty($alias) && !empty($alias->alias_value) ? $alias->alias_value : "Undefined";

                                                        $shift_data1 = $this->IOTModel->getTotalShiftWiseData($tablename,$rrow->keytagcol,$rrow->valuetagcol,$fromdate1,$todate1,$rval->key_tag);
                                                        $shift_data2 = $this->IOTModel->getTotalShiftWiseData($tablename,$rrow->keytagcol,$rrow->valuetagcol,$fromdate2,$todate2,$rval->key_tag);
                                                        $shift_data3 = $this->IOTModel->getTotalShiftWiseData($tablename,$rrow->keytagcol,$rrow->valuetagcol,$fromdate3,$todate3,$rval->key_tag);
                                                        // echo $this->db->last_query();echo "<br>";
                                                        $shift_A = !empty($shift_data1) ? $shift_data1->shift_data : 0;
                                                        $shift_B = !empty($shift_data2) ? $shift_data2->shift_data : 0;
                                                        $shift_C = !empty($shift_data3) ? $shift_data3->shift_data : 0;

                                                        $all_shift_count = $shift_A + $shift_B + $shift_C;
                                                        $module_count = $module_count + $all_shift_count;

                                                        $shiftA_count = $shiftA_count + $shift_A;
                                                        $shiftB_count = $shiftB_count + $shift_B;
                                                        $shiftC_count = $shiftC_count + $shift_C;

                                                        if($alias_value == 'Undefined'){
                                                            $undefind_status = true;
                                                            $undefind_a = $undefind_a + $shift_A;
                                                            $undefind_b = $undefind_b + $shift_B;
                                                            $undefind_c = $undefind_c + $shift_C;
                                                        }else{
                                                    ?>
                                                        <tr>
                                                            <td><?=$alias_value;?></td>
                                                            <td><?=$shift_A;?></td>
                                                            <td><?=$shift_B;?></td>
                                                            <td><?=$shift_C;?></td>
                                                            <td><?=$all_shift_count;?></td>
                                                        </tr>
                                                    <?php } 
                                                    }
                                                }
                                            }
                                        }
                                        if($undefind_status == true){ 
                                            $total_all_shift_undefind = $undefind_a + $undefind_b + $undefind_c;
                                        ?>
                                            <tr>
                                                <td>Undefined</td>
                                                <td><?=$undefind_a;?></td>
                                                <td><?=$undefind_b;?></td>
                                                <td><?=$undefind_c;?></td>
                                                <td><?=$total_all_shift_undefind;?></td>
                                            </tr>
                                        <?php 
                                        }
                                    ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <script type="text/javascript">
                var shiftA_ids = "#shift_a_<?=$mrow->module_id;?>"; 
                var shiftB_ids = "#shift_b_<?=$mrow->module_id;?>"; 
                var shiftC_ids = "#shift_c_<?=$mrow->module_id;?>"; 
                var module_ids = "#module_count_<?=$mrow->module_id;?>";

                $(shiftA_ids).text('<?=$shiftA_count;?>');
                $(shiftB_ids).text('<?=$shiftB_count;?>');
                $(shiftC_ids).text('<?=$shiftC_count;?>');
                $(module_ids).text('<?=$module_count;?>');
            </script>
            <?php $allshiftcount = $allshiftcount + $module_count; ?>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
<script type="text/javascript">
    $("#all_shift_count").text('<?=$allshiftcount;?>');
</script>
