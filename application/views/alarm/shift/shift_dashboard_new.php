<?php 
$company_id = $this->session->userdata('company_data') ['company_id'];
$login_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
$current_time = date('H:i:s');
// echo $current_time;exit;
$allshiftcount = 0;
$this->load->view("layout/header");

?>
<style type="text/css">
    .table-bordered {
        border: 1px solid #cacfdf !important;
    }
</style>
<script src="<?=site_url();?>assets/vendors/base/vendors.bundle.js" type="text/javascript"></script>
<div class="m-content">
    <div class="row">
        <div class="col-md-12">
            <div class="m-portlet m-portlet--tab">
                <div class="m-portlet__head" style="background:#4473C5;">
                    <div class="m-portlet__head-caption row" style="display:flex;">
                        <div class="col-md-8">
                            <div class="m-portlet__head-title" style="width:100%;">
                                <span class="m-portlet__head-icon m--hide">
                                    <i class="la la-gear"></i>
                                </span>
                                <h3 class="m-portlet__head-text text-left" style="color: #FFF;font-size: 20px;">
                                    HPC Total : <span id="all_shift_count"></span>
                                </h3>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <!-- <label>Date</label> -->
                            <div class='input-group date' id='datefilter' style="margin-top:14px;">
                                <input type='text' class="form-control m-input" id="formdate" value="<?=date('m/d/Y');?>" readonly style="color: #FFF;"  placeholder="MM/DD/YYYY"/>
                                <span class="input-group-addon">
                                    <i class="la la-calendar"></i>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <!-- <label>Quarter</label> -->
                            <select class="form-control m-input" id="quarter_table" style="width:100%;margin-left: 5px;margin-top: 14px;" >
                                <!-- <option value="">Select Quarter</option> -->
                                <option value="current_q" data-id="current_quarter" selected >Current Quarter</option>
                                <?php if(!empty($quarter_data)){
                                    foreach ($quarter_data as $qtkey => $qtval) { 
                                        $printQ = "";
                                        if($qtval->qtr_q == 'q1'){
                                            $printQ = "Q1-January,February,March-".$qtval->qtr_year;
                                        }else if($qtval->qtr_q == 'q2'){
                                            $printQ = "Q2-April,May,June-".$qtval->qtr_year;
                                        }else if($qtval->qtr_q == 'q3'){
                                            $printQ = "Q3-July,August,September-".$qtval->qtr_year;
                                        }else{
                                            $printQ = "Q4-October,November,December-".$qtval->qtr_year;
                                        }
                                     ?>
                                        <option value="<?=$qtval->qtr_year;?>" data-id="<?=$qtval->qtr_q;?>" data-id2="<?=$qtval->qtr_year;?>" ><?=$printQ;?></option>
                                    <?php }
                                } ?>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="m-portlet__body" id="filter_div">
                  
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

    $("#formdate").on("change", function(){
        filterReport();
    });
    $("#quarter_table").on("change", function(){
        filterReport();
    });

    $(document).ready(function(){
        filterReport();
    });

    // setInterval(function() {
    //     filterReport();
    // }, 60000); 


    function filterReport(){
        // var resource_id = $("#resource_id").val();
        var formdate = $("#formdate").val();
        var q_value = $("#quarter_table").find("option:selected").data('id');
        var quarter_year = $("#quarter_table").find("option:selected").val();
        if(formdate){
            $.ajax({
                type: 'GET',
                url: site_url+"admin/alarms/iot/IOTReportController/dashboardShiftFilter",
                data : {formdate:formdate,quarter_value:q_value,quarter_year:quarter_year},
                success: function (data){
                    $("#filter_div").html(data);
                }
            });
        }
        
    }
</script>
