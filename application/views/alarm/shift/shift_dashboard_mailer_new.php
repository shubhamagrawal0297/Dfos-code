<style>
    table {
        font-family: arial, sans-serif;
        border-collapse: collapse;
        width: 100%;
    }
    td, th {
        border: 1px solid #dddddd;
        text-align: left;
        padding: 10px;
    }
    tr:nth-child(even) {
        background-color: #dddddd;
    }
</style>
<?php $background_color = array("#FE66CB","#34278F"); ?>
<div class="row">
    <?php if(!empty($moduleList)) : ?>
        <?php foreach ($moduleList as $mkey => $mrow) :
            $shift_total = 0;
            $shift_name = ""; 
            $shiftA_count = 0;
            $shiftB_count = 0;
            $shiftC_count = 0;
            $module_count = 0;
        ?>
        <div class="col-md-6">
            <br>
            <div class="m-portlet m-portlet--tab" style="background-color: #f7f7f7;padding: 20px 20px 50px 20;">
                <div class="m-portlet__head" style="background: <?=$background_color[$mkey];?>;color: #fff;width: 930px;">
                    <div class="m-portlet__head-caption mt-4 row" style="display:flex;">
                        <div class="col-md-6">
                            <div class="m-portlet__head-title">
                                <span class="m-portlet__head-icon m--hide">
                                    <i class="la la-gear"></i>
                                </span>
                                <h3 class="m-portlet__head-text" style="color: #fff;margin-left: 14px;">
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
                    <div class="row">
                        <div class="col-md-12" style="padding:0;" >
                            <table class="table table-striped table-bordered" border="1" style="font-family: arial, sans-serif;border-collapse: collapse;width: 1000px;">
                                <thead style="color:#FFF;"  >
                                    <tr>
                                        <td style="background:#4473C5;"><strong>CBU Code</strong></td>
                                        <td style="background:#538234;text-align: right;" ><strong>A Count</strong></td>
                                        <td style="background:#C55B11;text-align: right;"><strong>B Count</strong></td>
                                        <td style="background:#01B0F1;text-align: right;"><strong>C Count</strong></td>
                                        <td style="background:#FE66CB;text-align: right;"><strong>Day Total</strong></td>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $resourceList = $this->IOTModel->getModuleWiseResourceList($company_id,$mrow->module_id);
                                    if(!empty($resourceList)){
                                        foreach ($resourceList as $rkey => $rrow) { 
                                            $today = date('Y-m-d',strtotime($formdate));
                                            $tablename = "plc_floattable_".$rrow->resource_id;
                                          
                                            $fromdate1 = !empty($shift_active[0]) ? $shift_active[0]->start_time : '';
                                            $todate1 = !empty($shift_active[0]) ? $shift_active[0]->end_time : '';

                                            $fromdate2 = !empty($shift_active[1]) ? $shift_active[1]->start_time : '';
                                            $todate2 = !empty($shift_active[1]) ? $shift_active[1]->end_time : '';

                                            $fromdate3 = !empty($shift_active[2]) ? $shift_active[2]->start_time : '';
                                            $todate3 = !empty($shift_active[2]) ? $shift_active[2]->end_time : '';

                                            $resultList = $this->IOTModel->getTagResultSuper($tablename,$rrow->keytagcol,$rrow->valuetagcol,$fromdate1,$todate3);
                                            if(!empty($resultList)){
                                                foreach ($resultList as $rkey => $rval) {
                                                    $alias = $this->Sitefunction->fetchDataSingleRow('tbl_boolean_tag_alias', array('tag_id'=>$rrow->key_tag, 'actual_value'=>$rval->key_tag, 'deleted_at'=>'0000-00-00 00:00:00'));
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
                                                    
                                                ?>
                                                    <tr>
                                                        <td><?=$alias_value;?></td>
                                                        <td style="text-align: right;" ><?=$shift_A;?></td>
                                                        <td style="text-align: right;" ><?=$shift_B;?></td>
                                                        <td style="text-align: right;" ><?=$shift_C;?></td>
                                                        <td style="text-align: right;" ><?=$all_shift_count;?></td>
                                                    </tr>
                                                <?php }
                                            }
                                        }
                                    }
                                ?>
                                    <tr style="background: <?=$background_color[$mkey];?>;color: #fff;font-size: 18px;">
                                        <td><strong>Grand Total:</strong></td>
                                        <td style="text-align: right;" ><strong><?=$shiftA_count;?></strong></td>
                                        <td style="text-align: right;" ><strong><?=$shiftB_count;?></strong></td>
                                        <td style="text-align: right;" ><strong><?=$shiftC_count;?></strong></td>
                                        <td style="text-align: right;" ><strong><?=$module_count;?></strong></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>