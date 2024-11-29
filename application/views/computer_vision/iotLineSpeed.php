<?php $this->load->view("layout/header");
$login_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
?>

<style type="text/css">
    th { text-align: center; }
	td {
	    width: 40px;
	    height: 40px;
	    margin: 7px;
	    /* padding: 5px; */
	    text-align: center;
	    /*background-color: gray;*/
	    border: 2px solid #fff;
	}
    td.green { background-color: darkgreen;  }
    td.orange { background-color: orange;  }
    td.red { background-color: red;  }
    td.gray { background-color: #efefef; }
    .redDot { width: 15px; height: 15px; border-radius: 50px; background-color: red; display: inline-block; margin-right: 5px; }
    .orangeDot { width: 15px; height: 15px; border-radius: 50px; background-color: orange; display: inline-block; margin-right: 5px; }
    .greenDot { width: 15px; height: 15px; border-radius: 50px; background-color: green; display: inline-block; margin-right: 5px; }
</style>
<div class="m-content" style="padding: 15px !important;">
    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <h3 class="m-portlet__head-text">
                        <?=(!empty($location) && $location->location_name != '' ? $location->location_name.' /' : '');?>
                        <?=(!empty($limitTag) && $limitTag != '' ? ucfirst($limitTag).' /' : '');?>
                        TimeLine
                        <!-- TimeLine -->
                    </h3>
                </div>
            </div>
        </div>
        <div class="m-portlet__body">
            <div class="datefilter row mb-3">
                <div class="col-md-6"></div>
                <div class="col-sm-2 col-md-2 col-lg-2">
                    <select class="form-control m-input" autocomplete="off" name="filter_month" id="filter_month" >
                        <?php $currentMonth = date("m"); ?>         
                        <option value="">--Select Month--</option>
                        <option value='01' <?php if ($currentMonth == '01') echo 'selected';  ?>>Janaury</option>
                        <option value='02' <?php if ($currentMonth == '02') echo 'selected'; ?>>February</option>
                        <option value='03' <?php if ($currentMonth == '03') echo 'selected'; ?>>March</option>
                        <option value='04' <?php if ($currentMonth == '04') echo 'selected'; ?>>April</option>
                        <option value='05' <?php if ($currentMonth == '05') echo 'selected'; ?>>May</option>
                        <option value='06' <?php if ($currentMonth == '06') echo 'selected'; ?>>June</option>
                        <option value='07' <?php if ($currentMonth == '07') echo 'selected'; ?>>July</option>
                        <option value='08' <?php if ($currentMonth == '08') echo 'selected'; ?>>August</option>
                        <option value='09' <?php if ($currentMonth == '09') echo 'selected'; ?>>September</option>
                        <option value='10' <?php if ($currentMonth == '10') echo 'selected'; ?>>October</option>
                        <option value='11' <?php if ($currentMonth == '11') echo 'selected'; ?>>November</option>
                        <option value='12' <?php if ($currentMonth == '12') echo 'selected'; ?>>December</option>
                    </select>
                </div>
                <div class="col-sm-2 col-md-2 col-lg-2">
                    <select class="form-control m-input" autocomplete="off" name="filter_year" id="filter_year">
                        <?php 
                            $current_year  = date('Y');
                            $starting_year = date("Y", strtotime(date("Y", strtotime($current_year)) . " - 4 year"));
                            for($starting_year; $starting_year <= $current_year; $starting_year++) { ?>
                                <option value="<?=$starting_year;?>" <?=($current_year == $starting_year ? 'selected' : '');?> ><?=$starting_year;?></option>

                           <?php  }
                        ?>
                    </select>
                </div>
                <div class="col-sm-2 col-md-2 col-lg-2">
                    <input type="button" value="Apply" id="filter_data" class="btn btn-success">
                </div>
                <input type="hidden" name="resource_id" id="location_id" value="<?=$location_id?>">
            </div>
            <div class="col-md-12 row">
                <div class="col-md-12">
                    <div class="row mb-5">
                        <div class="col-md-2" style="text-align: center;"><span class="redDot"></span> Value OK < 85% </div>
                        <div class="col-md-4" style="text-align: center;"><span class="orangeDot"></span> Value OK > 85% to < 95% </div>
                        <div class="col-md-4" style="text-align: center;"><span class="greenDot"></span> Value OK > 95% </div>
                    </div>
                    <div id="filter_div">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $this->load->view("layout/footer");?>

<script src="<?=site_url();?>assets/js/TabStylesInspiration/js/modernizr.custom.js"></script>
<script type="text/javascript">
    $('document').ready(function(){
        filterReport();
    });
    $('.applydatefilter').on('click',function(e){
        e.preventDefault();
        filterReport();
    });
    $("#filter_data").on("click", function(){
        filterReport();
    });
    function filterReport(){
        var resource_id = $("#location_id").val();
        var month = $("#filter_month").val();
        var year = $("#filter_year").val();
        if(resource_id) {
            $.ajax({
                type: 'GET',
                url: site_url+"admin/computervision/ComputerVisionController/lineSpeedFilterData",
                data : {resource_id:resource_id,month:month,year:year},
                success: function (data){
                    $("#filter_div").html(data);
                }
            });
        }
    }
</script>
