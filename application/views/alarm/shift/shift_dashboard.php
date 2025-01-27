<?php 
$company_id = $this->session->userdata('company_data') ['company_id'];
$login_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
$current_time = date('H:i:s');
// echo $current_time;exit;
$this->load->view("layout/header");

?>
<script src="<?=site_url();?>assets/vendors/base/vendors.bundle.js" type="text/javascript"></script>
<div class="m-content">
    <div class="row">
        <div class="col-md-12">
            <div class="m-portlet m-portlet--tab">
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption row" style="display:flex;">
                        <div class="col-md-6">
                            <div class="m-portlet__head-title">
                                <span class="m-portlet__head-icon m--hide">
                                    <i class="la la-gear"></i>
                                </span>
                                <h3 class="m-portlet__head-text">
                                    Super Dashboard
                                </h3>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <!-- <label>Date</label> -->
                            <div class='input-group date' id='datefilter' style="margin-top:14px;">
                                <input type='text' class="form-control m-input" id="formdate" value="<?=date('m/d/Y');?>" readonly  placeholder="MM/DD/YYYY"/>
                                <span class="input-group-addon">
                                    <i class="la la-calendar"></i>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group" style="margin-top:14px;">
                                <!-- <label>Shift</label> -->
                                <select class="form-control m-input m-select2" name="shift_id" id="shift_id" style="width:100%;" >
                                    <?php if(!empty($shift_data)) : ?>
                                        <?php foreach ($shift_data as $key => $s_row)  :
                                            $begintime = date("H:i:s",strtotime($s_row->start_time));
                                            $endtime = date("H:i:s",strtotime($s_row->end_time));
                                        ?>
                                        <!--  <?=($shift_data[0]->shift_id == $s_row->shift_id ? 'selected' : '');?> -->
                                            <option value="<?=($s_row->shift_id);?>" <?=($current_time >= $begintime && $current_time <= $endtime ? "selected" : "" );?> ><?=($s_row->shift_name);?></option>
                                        <?php endforeach;?>
                                    <?php endif; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-1">
                            <button class="btn default applydatefilter mt-3">Apply</button>
                        </div>
                    </div>
                </div>
                <div class="m-portlet__body" id="filter_div">
                    <div class="row">
                        <?php if(!empty($moduleList)) : ?>
                            <?php foreach ($moduleList as $mkey => $mrow) : 
                                $shift_total = 0;
                                $shift_name = "";
                            ?>
                                <div class="col-md-6">
                                    <div class="m-portlet m-portlet--tab">
                                        <div class="m-portlet__head" style="background: #133472;color: #fff;">
                                            <div class="m-portlet__head-caption mt-4 row" style="display:flex;">
                                                <div class="col-md-6">
                                                    <div class="m-portlet__head-title">
                                                        <span class="m-portlet__head-icon m--hide">
                                                            <i class="la la-gear"></i>
                                                        </span>
                                                        <h3 class="m-portlet__head-text" style="color: #fff;">
                                                            <?=$mrow->module_name;?>
                                                        </h3>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 text-right">
                                                    <strong><span id="sample_<?=$mrow->module_id;?>"></span></strong>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="m-portlet__body">
                                            <div class="row">
                                                <?php $resourceList = $this->IOTModel->getModuleWiseResourceList($company_id,$mrow->module_id);
                                                if(!empty($resourceList)){
                                                    foreach ($resourceList as $rkey => $rrow) { 
                                                        $today = date('Y-m-d');
                                                        $tablename = "plc_floattable_".$rrow->resource_id;
                                                        $shift_id = !empty($shift_data) ? $shift_data[0]->shift_id : '';
                                                        $getShift = $this->Sitefunction->getIdWiseData("tbl_shift","shift_id",$shift_id);
                                                        $shift_name = !empty($getShift) ? 'Total '.$getShift->shift_name.' Production : ' : ''; 
                                                        $fromdate = !empty($getShift) ? $today.' '.$getShift->start_time : '';
                                                        $todate = !empty($getShift) ? $today.' '.$getShift->end_time : '';
                                                        $resultList = $this->IOTModel->getTagResultSuper($tablename,$rrow->keytagcol,$rrow->valuetagcol,$fromdate,$todate);
                                                    ?>
                                                        <?php if(!empty($resultList)){
                                                            foreach ($resultList as $rkey => $r_val) {
                                                                $alias = $this->Sitefunction->fetchDataSingleRow('tbl_boolean_tag_alias', array('tag_id'=>$rrow->key_tag, 'actual_value'=>$r_val->key_tag, 'deleted_at'=>'0000-00-00 00:00:00'));
                                                                $alias_value = !empty($alias) && !empty($alias->alias_value) ? $alias->alias_value : "Undefined";
                                                                $shift_dtat = !empty($r_val->shift_data) ? $r_val->shift_data : 0;
                                                                $shift_total = $shift_total + $shift_dtat;
                                                            ?>
                                                            <div class="col-md-4" style="margin-bottom: 5px;">
                                                                <div style="box-shadow: 0px 1px 15px 1px rgb(69 65 78 / 35%);background-color: #ffffff;padding-left:6px;padding-right:6px; padding: 6px 10px;"  >
                                                                    <p style="margin-bottom:5px;font-size: 15px;"><strong><?=$alias_value;?></strong></p>
                                                                    <p style="margin-bottom:5px;"><?=$shift_dtat;?></p>
                                                                </div>
                                                            </div>
                                                            <?php }
                                                        }?>                 
                                                    
                                                    <?php }
                                                }
                                                ?>
                                                
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <script type="text/javascript">
                                    var ids = "#sample_<?=$mrow->module_id;?>";
                                    var textval = "<?=$shift_name.$shift_total;?>";
                                    $(ids).text(textval);
                                </script>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view("layout/footer");?>
<script>
    $("#shift_id").select2({
        placeholder:"Select Shift"
    });
    var BootstrapDatepicker = function () {
        
        //== Private functions
        var demos = function () {
            // input group layout 
            $('#datefilter').datepicker({
                'dateFormat': 'dd-mm-yy',
                todayBtn: "linked",
                clearBtn: true,
                todayHighlight: true,
                orientation: "bottom left",
                templates: {
                    leftArrow: '<i class="la la-angle-left"></i>',
                    rightArrow: '<i class="la la-angle-right"></i>'
                }
            });
        }

        return {
            // public functions
            init: function() {
                demos(); 
            }
        };
    }();

    jQuery(document).ready(function() {    
        BootstrapDatepicker.init();
    });

    $('.applydatefilter').on('click',function(e){
        e.preventDefault();
        filterReport();
    });

    $(document).ready(function(){
        filterReport();
    });

    setInterval(function() {
        filterReport();
    }, 60000); 


    function filterReport(){
        // var resource_id = $("#resource_id").val();
        var formdate = $("#formdate").val();
        var shift_id = $("#shift_id").find("option:selected").val();
        if(shift_id && formdate){
            $.ajax({
                type: 'GET',
                url: site_url+"admin/alarms/iot/IOTReportController/dashboardShiftFilter",
                data : {shift_id:shift_id,formdate:formdate},
                success: function (data){
                    $("#filter_div").html(data);
                }
            });
        }
        
    }
</script>
