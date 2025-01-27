<?php 
$params   = $_SERVER['QUERY_STRING'];
$feture_url = site_url('admin/dashboard/iot/view?')."view_type=futureview&".$params;
//$this->load->view("layout/header"); ?>
<!DOCTYPE html>
<html lang="en" >
  <!-- begin::Head -->
<head>
    <meta charset="utf-8" />
    <title>
        <?=APP_TITLE;?> | Dashboard
    </title>
    <meta name="description" content="Latest updates and statistic charts">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <!--begin::Web font -->
    <script src="<?=site_url();?>assets/externaljscss/jquery/webfont.js"></script>
    <script>
        WebFont.load({
          google: {"families":["Montserrat:300,400,500,600,700","Roboto:300,400,500,600,700"]},
          active: function() {
              sessionStorage.fonts = true;
          }
        });
    </script>
    <link href="<?=site_url();?>assets/vendors/base/vendors.bundle.css" rel="stylesheet" type="text/css" />
    <link href="<?=site_url();?>assets/demo/demo3/base/style.bundle.css" rel="stylesheet" type="text/css" />
    <link rel="shortcut icon" href="<?=$login_logo;?>" />
    <link href="<?=site_url();?>assets/css/custom.css?<?=time();?>" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" type="text/css" href="<?=site_url();?>assets/js/TabStylesInspiration/css/normalize.css" />
    <style type="text/css">
        /*canvas{*/
            /*height:500px !important;*/
        /*}*/
        div#datepicker_todate{
            /*width: 65%;*/
        }
        label.m-radio{
            padding-left: 15px;
        }
        .radio-custom:checked ~ label {
          color: blue;
        }
        .m-radio{
            margin-right: 0px !important;
            border: 1px solid #e2e8f0 !important;
            padding-right: 12px !important;
            border-radius: 8px !important;
            --bg-opacity: 0 !important;
            padding-top: 4px !important;
            padding-bottom: 4px !important;
            box-shadow: 0 1px 3px 0 rgb(0 0 0 / 10%), 0 1px 2px 0 rgb(0 0 0 / 6%) !important;
            background-color: rgba(255,255,255,var(--bg-opacity)) !important;
            font-weight: 600;
            color: #575962;
        }
        .m-radio-inline{
            text-align: right;
            /*background-color: #edf2f7 !important;*/
            /*padding-top: 5px;
            margin-left: auto;
            display: table;
            margin-right: auto;
            padding-left: 16px;
            padding-right: 16px;
            border-radius: 9px;*/
        }
        .divfilter{
            display: flex;
            float: right;
        }

    </style>
</head>
    <body class="m-page--fluid m--skin- m-content--skin-light2 m-header--fixed m-header--fixed-mobile m-aside-left--enabled m-aside-left--skin-dark m-aside-left--fixed m-aside-left--offcanvas m-footer--push m-aside--offcanvas-default"  >
    <!-- <div id="loading_ajax"></div> -->
    <div class="m-content">
      	<div class="row">
            <?php if(!empty($graph[0])) : ?>
        	<div class="col-md-12">
                <div class="m-portlet m-portlet--tab">
                    <div class="m-portlet__head">
                        <div class="m-portlet__head-caption">
                            <div class="m-portlet__head-title" style="width: 100%;">
                                <div class="row">
                                    <div class="col-md-6 mt-4">
                                        <span class="m-portlet__head-icon m--hide">
                                            <i class="la la-gear"></i>
                                        </span>
                                        <h3 class="m-portlet__head-text">
                                            <?=(!empty($locationList) ? $locationList->location_name : '');?> / <?=(!empty($graph[0]['graph_label']) ? $graph[0]['graph_label'] : '');?>
                                        </h3>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="datefilter row mb-3">
                                            <div class="col-md-6">
                                            </div>
                                            <div class="col-md-6 mt-4">
                                                <input class="form-control form-control-inline" size="16" type="hidden" name="fromdate" id="fromdate" value="" />
                                                <input class="form-control form-control-inline" size="16" type="hidden" name="todate" id="todate" value=""  />
                                                <div id="datepicker_todate" style="background: #fff; cursor: pointer; padding: 5px 10px; border: 1px solid #ccc; width: 100%">
                                                    <i class="fa fa-calendar"></i>&nbsp;
                                                    <span></span> <i class="fa fa-caret-down"></i>
                                                </div>
                                            </div>
                                           <!--  <div class="col-md-2 mt-3">
                                                <button class="btn default applydatefilter mt-2">Apply</button>
                                            </div> -->
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="m-portlet__body" id="groupBox">
                        <canvas id="graph_IDS"></canvas>
                        <p id="error" style="display:none;color: red;">No Data Found!</p>
                    </div>
                </div>
        	</div>
            <?php endif; ?>
            <?php if(!empty($graphArray)) : ?>
            <div class="col-md-12">
                <div class="m-portlet m-portlet--tab">
                    <div class="m-portlet__head">
                        <div class="m-portlet__head-caption">
                            <div class="m-portlet__head-title" style="width: 100%;">
                                <div class="row">
                                    <div class="col-md-12 mt-4">
                                        <span class="m-portlet__head-icon m--hide">
                                            <i class="la la-gear"></i>
                                        </span>
                                        <h3 class="m-portlet__head-text">
                                           <?=(!empty($locationList) ? $locationList->location_name : '');?> / <?=(!empty($graphArray[1]['graph_label']) ? $graphArray[1]['graph_label'] : '');?>
                                        </h3>
                                        <!-- <button class="btn btn-default">Refresh</button> -->
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="datefilter row mb-3">
                                            <!-- <div class="col-md-1 mt-4">
                                                
                                            </div> -->

                                            <div class="col-md-4 mt-4" style="padding-left:0px;padding-right:0px;">
                                                <div class="divfilter">
                                                    <?php $width = "100%;"; ?>
                                                    <?php if(isset($dashboard_shift_view) && $dashboard_shift_view == true) { $width = "50%;"; ?>
                                                        <select class="form-control m-input" id="graphupdate" style="width:50%;">
                                                            <option value="default" selected="selected">Hourly</option>
                                                            <option value="shift">Date Wise</option>
                                                        </select>
                                                    <?php } //if(isset($view_filter_option) && $view_filter_option == true){ ?>
                                                        &nbsp;
                                                    <select class="form-control m-input m-select2" id="selectTag" style="width: <?=$width;?>" multiple>
                                                        <?php if(!empty($tag_list)) : ?>
                                                            <?php foreach ($tag_list as $key => $rowtag) : ?>
                                                                <option value="<?=$rowtag->tag_id;?>"><?=$rowtag->tag_id;?> - <?=$rowtag->tag_type;?></option>
                                                            <?php endforeach; ?>
                                                        <?php endif; ?>
                                                    </select>

                                                    <select class="form-control m-input m-select2" id="selectcounter" style="width: <?=$width;?>" multiple>
                                                        <?php if(!empty($counter_tag)) : ?>
                                                            <?php foreach ($counter_tag as $key => $rowtag) : ?>
                                                                <option value="<?=$rowtag->tag_id;?>"><?=$rowtag->tag_id;?> - <?=$rowtag->tag_type;?></option>
                                                            <?php endforeach; ?>
                                                        <?php endif; ?>
                                                    </select>
                                                    <?php //} ?>
                                                </div>
                                            </div>
                                            <div class="col-md-3 mt-4" style="padding-left:0px;padding-right:0px;">
                                                <div class="m-form__group form-group">
                                                    <!-- <label for="">
                                                        Inline Checkboxes
                                                    </label> -->
                                                    <div class="m-radio-inline">
                                                        <label class="m-radio" for="pickup-1" >
                                                            <input type="radio" id="pickup-1" class="radio-custom input-group-field" name="filterhours" value="1">
                                                            1h
                                                            <span style="display:none;" ></span>
                                                        </label>
                                                        <label class="m-radio" for="pickup-2">
                                                            <input type="radio" id="pickup-2" class="radio-custom input-group-field" name="filterhours" value="3">
                                                            3h
                                                            <span style="display:none;"></span>
                                                        </label>
                                                        <label class="m-radio" for="pickup-3">
                                                            <input type="radio" id="pickup-3" class="radio-custom input-group-field" name="filterhours" value="12">
                                                            12h
                                                            <span style="display:none;"></span>
                                                        </label>
                                                        <label class="m-radio" for="pickup-4">
                                                            <input type="radio" id="pickup-4" class="radio-custom input-group-field" name="filterhours" value="1d">
                                                            1d
                                                            <span style="display:none;"></span>
                                                        </label>
                                                        <label class="m-radio" for="pickup-5">
                                                            <input type="radio" id="pickup-5" class="radio-custom input-group-field" name="filterhours" value="3d">
                                                            3d
                                                            <span style="display:none;"></span>
                                                        </label>
                                                        <label class="m-radio" for="pickup-6">
                                                            <input type="radio" id="pickup-6" class="radio-custom input-group-field" name="filterhours" value="7d">
                                                            1w
                                                            <span style="display:none;"></span>
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-3 mt-4" style="padding-right:0px;">
                                                <input class="form-control form-control-inline" size="16" type="hidden" name="fromdate" id="fromdate" value="" />
                                                <input class="form-control form-control-inline" size="16" type="hidden" name="todate" id="todate" value=""  />
                                                <div id="datepicker_todate" style="background: #fff; cursor: pointer; padding: 5px 10px; border: 1px solid #ccc; width: 100%">
                                                    <i class="fa fa-calendar"></i>&nbsp;
                                                    <span></span> <i class="fa fa-caret-down"></i>
                                                </div>
                                            </div>
                                            <div class="col-md-2 mt-4" style="text-align:center;">
                                                <button class="btn btn-default" id="refresBtn" style="margin-right:3px;"><i class="fa fa-refresh" aria-hidden="true"></i> <!-- Refresh --></button>
                                                <?php if(!empty($selectedModule) && $selectedModule->future_dashboard_status == '1' && isset($futur_view) && $futur_view == true ) : ?>
                                                   <!--  <a href="<?=$feture_url;?>" class="btn btn-primary " style="margin-right:3px;">Predictive insight</a> -->
                                                <?php endif;?>
                                            </div>
                                            
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="m-portlet__body" id="groupBoxAll">
                        <canvas id="graph_IDS_ID"></canvas>
                        <p id="all_error" style="display:none;color: red;">No Data Found!</p>
                    </div>
                </div>
            </div>
            <?php endif; ?>
    	</div>
    </div>
    </body>
</html>
<?php //$this->load->view("layout/footer");?>
<script type="text/javascript">
    var site_url = "<?=site_url();?>";
</script>   

<!--begin::Base Scripts -->
<script src="<?=site_url();?>assets/vendors/base/vendors.bundle.js" type="text/javascript"></script>
<script src="<?=site_url();?>assets/demo/demo3/base/scripts.bundle.js" type="text/javascript"></script>
<!--end::Base Scripts -->   
<!--begin::Page Snippets -->
<script src="<?=site_url();?>assets/app/js/dashboard.js" type="text/javascript"></script>
<!--end::Page Snippets -->

<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/bootstrap-datepicker.js" type="text/javascript"></script>

<script src="<?=site_url();?>assets/js/validator/validation.js?<?=time();?>" type="text/javascript"></script>
<script src="<?=site_url();?>assets/js/validator/jquery.validate.js" type="text/javascript"></script>
<script src="<?=site_url();?>assets/externaljscss/chart/Chart.min.js"></script>
<script src="<?=site_url();?>assets/externaljscss/chart/chartjs-plugin-labels.js"></script>
<script type="text/javascript">
    $(document).ready(function(){
        $('#selectcounter').next(".select2-container").hide();
    });
    $("#graphupdate").on("change", function(){
        var graphView = $(this).val();
        if(graphView == 'shift'){
            $('#selectTag').next(".select2-container").hide();
            $('#selectcounter').next(".select2-container").show();
            var daywisefilter = $('input[name="filterhours"]:checked').val();
            filterTagCount(daywisefilter);
        }else{
            $('#selectTag').next(".select2-container").show();
            $('#selectcounter').next(".select2-container").hide();
            var daywisefilter = $('input[name="filterhours"]:checked').val();
            filterIOTReport(daywisefilter);
        }

        // alert($(this).val());
    });
    $("#refresBtn").on("click",function(){
        // $("#selectTag").find("option:selected").prop("selected", false);
        // $("#selectTag option").prop("selected", false);
        // $("#selectTag").val([]);
        // $("#selectTag option:selected").removeAttr("selected");
        // $("#selectTag option:selected").each(function(){
        //     $(this).removeAttr("selected");
        // });
        // $("#selectTag option:selected").prop("selected", false);

        // $('input[name="filterhours"]:checked').each(function(){
        //     $(this).prop('checked', false);
        // });
        // $("#selectTag").find('option').removeAttr("selected");
        $("#selectTag").val("");
        $(".m-radio").css("color","#575962");
        $("#graphupdate").val('default');
        if(graphTypeTemp != 'undefined' && graphTypeTemp == "graph1" || graphTypeTemp == 'group_chart'){
            $('#datepicker_todate').daterangepicker({
                startDate: start,
                endDate: end,
                autoUpdateInput: false,
                locale: {
                    cancelLabel: 'Clear'
                },
                ranges: {
                   'Today': [moment(), moment()],
                   'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
                   'Last 7 Days': [moment().subtract(6, 'days'), moment()],
                   // 'Last 30 Days': [moment().subtract(29, 'days'), moment()],
                   // 'This Month': [moment().startOf('month'), moment().endOf('month')],
                   // 'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
                }
            }, cb);
        }else{
            $('#datepicker_todate').daterangepicker({
                startDate: start,
                endDate: end,
                autoUpdateInput: false,
                locale: {
                    cancelLabel: 'Clear'
                },
                ranges: {
                   'Today': [moment(), moment()],
                   'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
                   'Last 7 Days': [moment().subtract(6, 'days'), moment()],
                   'Last 30 Days': [moment().subtract(29, 'days'), moment()],
                   'This Month': [moment().startOf('month'), moment().endOf('month')],
                   'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
                }
            }, cb);
        }
        cb(start, end);
        filterIOTReport();
    });
    $("#selectTag").on("change", function(){
        var selectedVal = $(this).val();
        var graphupdate = $("#graphupdate").find("option:selected").val();
        // alert(graphupdate);
        if(graphupdate != 'undefined' && graphupdate == "shift"){
            // filterTagCount();
        }else{
            var daywisefilter = $('input[name="filterhours"]:checked').val();
            filterIOTReport(daywisefilter);
        }
    });
    $("#selectcounter").on("change", function(){
        var selectedVal = $(this).val();
        var graphupdate = $("#graphupdate").find("option:selected").val();
        // alert(graphupdate);
        if(graphupdate != 'undefined' && graphupdate == "shift"){
            var daywisefilter = $('input[name="filterhours"]:checked').val();
            filterIOTReport(daywisefilter);
        }else{
            var daywisefilter = $('input[name="filterhours"]:checked').val();
            filterIOTReport(daywisefilter);
        }
    });
    window.onload = function () {
        [].forEach.call(document.querySelectorAll(".radio-custom"), function (el) {
            el.addEventListener("click", function () {
                [].forEach.call(document.querySelectorAll(".m-radio"), function(label){
                    label.style.color = "#575962";
                });

                document.querySelector("label[for='" + this.id + "']").style.color = "blue";
            });
        });
    }
</script>
<script type="text/javascript">
    // $("#loading_ajax").show();
    $("#selectTag").select2({
        placeholder:'select tags'
    });
    $("#selectcounter").select2({
        placeholder:'select tags'
    });
    $(document).ajaxStop(function () {
        $("#loading_ajax").hide();
    });

    $(document).ajaxStart(function () {
        $("#loading_ajax").show();
    });
</script>
<script type="text/javascript">
    var pageLoaded = 0;
    $(document).ready(function(){
        setTimeout(function () {
            pageLoaded++; 
        }, 1000);
    });
    var graphTypeTemp = '<?=$graph_default;?>';
    // alert(graphTypeTemp);
    var scriptType = "";
    function getRandomColor() {
        const colorsArray = ["rgba(255, 99, 132, 0.2)","rgba(54, 162, 235, 0.2)","rgba(255, 206, 86, 0.2)","rgba(75, 192, 192, 0.2)","rgba(153, 102, 255, 0.2)","rgba(255, 159, 64, 0.2)"];
        const random = Math.floor(Math.random() * colorsArray.length);
        return colorsArray[random];
    }
    function getRandomBorderColor(back_color){
        var objArray = {"rgba(255, 99, 132, 0.2)":"rgba(255, 99, 132, 1)", "rgba(54, 162, 235, 0.2)":"rgba(54, 162, 235, 1)","rgba(255, 206, 86, 0.2)":"rgba(255, 206, 86, 1)","rgba(75, 192, 192, 0.2)":"rgba(75, 192, 192, 1)","rgba(153, 102, 255, 0.2)":"rgba(153, 102, 255, 1)","rgba(255, 159, 64, 0.2)":"rgba(255, 159, 64, 1)"};
        return objArray[back_color];
    }
    var start = moment();   //moment().subtract(29, 'days');    //To pass default one month
    var end = moment();
    
    function cb(start, end) {
        $('#datepicker_todate span').html(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'));
        // console.log('start :'+start.format('MM/DD/YYYY'));
        // console.log('end :'+end.format('MM/DD/YYYY'));

        $('#fromdate').attr('value', start.format('MM/DD/YYYY'));
        $('#todate').attr('value', end.format('MM/DD/YYYY'));
        var form_date = start.format('MM/DD/YYYY');
        var todate = end.format('MM/DD/YYYY');
        var graphupdate = $("#graphupdate").find("option:selected").val();
        if(graphupdate != 'undefined' && graphupdate == "shift"){
            $('input[name="filterhours"]:checked').each(function(){
                $(this).prop('checked', false);
            });
            $(".m-radio").css("color","#575962");
            // var daywisefilter = $('input[name="filterhours"]:checked').val();
            filterTagCount();
        }else{
            $('input[name="filterhours"]:checked').each(function(){
                $(this).prop('checked', false);

            });
            $(".m-radio").css("color","#575962");
            filterDateWise(form_date,todate);
        }

        // alert(graphupdate);
    }

    function filterDateWise(fromdate,todate){
        if(pageLoaded == 0){
            return false;
        }
        if(graphTypeTemp != 'undefined' && graphTypeTemp == "graph1" || graphTypeTemp == 'group_chart' ){
            // var fromdate = $('input[name=fromdate').val();
            // var todate = $('input[name=todate]').val();
            var date1 = new Date(fromdate);
            var date2 = new Date(todate);
            var Difference_In_Time = date2.getTime() - date1.getTime();
            var Difference_In_Days = Difference_In_Time / (1000 * 3600 * 24);
            if(Difference_In_Days <= 6){
                if(scriptType == 'group'){
                    filterReport();
                }else{
                    filterIOTReport();
                }
            }else{
                alert("You are Trying to Load Too Much Data, Date range can not be more than 7 days.");
            }
        }else{
            if(scriptType == 'group'){
                filterReport();
            }else{
                filterIOTReport();
            }
        }
        // alert(fromdate+" "+todate);
    }

    if(graphTypeTemp != 'undefined' && graphTypeTemp == "graph1" || graphTypeTemp == 'group_chart'){
        $('#datepicker_todate').daterangepicker({
            startDate: start,
            endDate: end,
            autoUpdateInput: false,
            locale: {
                cancelLabel: 'Clear'
            },
            ranges: {
               'Today': [moment(), moment()],
               'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
               'Last 7 Days': [moment().subtract(6, 'days'), moment()],
               // 'Last 30 Days': [moment().subtract(29, 'days'), moment()],
               // 'This Month': [moment().startOf('month'), moment().endOf('month')],
               // 'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
            }
        }, cb);
    }else{
        $('#datepicker_todate').daterangepicker({
            startDate: start,
            endDate: end,
            autoUpdateInput: false,
            locale: {
                cancelLabel: 'Clear'
            },
            ranges: {
               'Today': [moment(), moment()],
               'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
               'Last 7 Days': [moment().subtract(6, 'days'), moment()],
               'Last 30 Days': [moment().subtract(29, 'days'), moment()],
               'This Month': [moment().startOf('month'), moment().endOf('month')],
               'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
            }
        }, cb);
    }

    cb(start, end);
</script>
<script type="text/javascript">
	
    <?php if(!empty($graph[0])) { ?>
    var graph_titale = '<?=$graph[0]['graph_label'];?>';
    scriptType = "group";
    <?php if(!empty($graph[0]['dataArray'])) : ?>
        var dataset_arr2 = [];
        var x_arr = [];
        var lables_h = [];
        var i_countar = 0;
        var total_tags = "<?=count($graph[0]['dataArray']);?>";
        <?php foreach ($graph[0]['dataArray'] as $key => $row) { ?>
            var k_counter = 0;
            var lables_xt = "<?=$row['label'];?>";
            x_arr.push("<?=$row['label'];?>");
            var data_yy = [];

            <?php foreach ($row['data'] as $key => $d_row) { ?>
                k_counter++;
                data_yy.push("<?=$d_row->tdata;?>");
                if(i_countar == 0){
                    lables_h.push("<?=$d_row->x_axis;?>");
                }
            <?php } ?>
            i_countar++;
            var yaxisIds = 'y'+i_countar;
            var back_ground_color = getRandomColor();
            var border_color = getRandomBorderColor(back_ground_color);
            if(total_tags >= 2){
                if(i_countar > 2){
                    var yaxixs_val = "y1";
                }else{
                    var yaxixs_val = yaxisIds;
                }
                var data_obj_t = {
                    label : lables_xt,
                    backgroundColor: back_ground_color,
                    borderColor: border_color,
                    borderWidth: 1,
                    data : data_yy,
                    yAxisID: yaxixs_val,
                    fill: false
                };
                dataset_arr2.push(data_obj_t);
            }else{
                var data_obj_t = {
                    label : lables_xt,
                    backgroundColor: back_ground_color,
                    borderColor: border_color,
                    borderWidth: 1,
                    data : data_yy,
                    fill: false
                };
                dataset_arr2.push(data_obj_t);
            }
        <?php } ?>
        <?php if(!empty($graph[0]['limit'])) : ?>
            var arrayLength = lables_h.length;
            <?php foreach ($graph[0]['limit'] as $key => $row) { ?>
                var data_yy = [];
                var lables_xt = "<?=$row['label'];?>";
                for (var i = 0; i < arrayLength; i++) {
                    data_yy.push("<?=$row['value'];?>");
                } 
                var back_ground_color = getRandomColor();
                var border_color = getRandomBorderColor(back_ground_color);
                var data_obj_t = {
                    label : lables_xt,
                    backgroundColor: back_ground_color,
                    borderColor: border_color,
                    borderWidth: 1,
                    data : data_yy,
                    fill: false
                };
                dataset_arr2.push(data_obj_t);
            <?php } ?>
        <?php endif;?>
        if(total_tags >= 2){

            new Chart(document.getElementById('graph_IDS'), {
                type: 'line',
                data: {
                    labels: lables_h,
                    datasets: dataset_arr2,
                },
                options: {
                    // responsive: true,
                    // maintainAspectRatio: false,
                    title: {
                        display: false,
                        text: graph_titale
                    },
                    plugins: {
                        labels: false
                    },
                    scales: {
                        yAxes: [{
                            id: 'y1',
                            type: 'linear',
                            position: 'left',
                        }, {
                            id: 'y2',
                            type: 'linear',
                            position: 'right',
                        }]
                    }
                }
            });
        }else{
             new Chart(document.getElementById('graph_IDS'), {
                type: 'line',
                data: {
                    labels: lables_h,
                    datasets: dataset_arr2,
                },
                options: {
                    // responsive: true,
                    // maintainAspectRatio: false,
                    title: {
                        display: false,
                        text: graph_titale
                    },
                    // plugins: {
                    //     labels: false
                    // },
                    scales: {
                        yAxes: [{
                            scaleLabel: {
                                display: false,
                                labelString: "Temperature"
                            }
                         }],
                        xAxes: [{
                            scaleLabel: {
                                display: false,
                                labelString: "Hours "
                            }
                        }]
                    },
                }
            });
        }
           
    <?php endif; ?>
    <?php }else { ?>
        $("#error").show();
    <?php }?>

    <?php if(!empty($graphArray)) { ?>
        scriptType = "multiple";
        var graph_titale = '<?=$graphArray[1]['graph_label'];?>';
        <?php if($graphArray[1]['graph_type'] == 'graph2') { ?>
            var graph_type = '<?=$graphArray[1]['graph_trend_second_type'];?>';
        <?php }else{ ?>
            var graph_type = '<?=$graphArray[1]['graph_trend_type'];?>';
        <?php }?>
        <?php if($graphArray[1]['type'] == 'single') : ?>
            var x_arr = [];
            var lab_xaxix = [];
            var data_y = [];
            var dataset_arr = [];
            var lables_x = '<?=$graphArray[1]['label'];?>';

            <?php foreach ($graphArray[1]['data'] as $key => $d_row) { ?>
                data_y.push("<?=$d_row->tdata;?>");
                lab_xaxix.push("<?=$d_row->x_axis;?>");
               /* lab_xaxix.push("<?=date("H:i",strtotime($d_row->created_at));?>");*/
            <?php } ?>
            var back_ground_color = getRandomColor();
            var border_color = getRandomBorderColor(back_ground_color);
            var data_obj = {
                label : lables_x,
                backgroundColor: back_ground_color,
                borderColor: border_color,
                borderWidth: 1,
                data : data_y,
                fill: false
            };
            dataset_arr.push(data_obj);
            <?php if(!empty($graphArray[1]['analog_limit'])) : ?>
                var arrayLength = lab_xaxix.length;

                <?php foreach ($graphArray[1]['analog_limit'] as $key => $row) { ?>
                    var data_y = [];
                    var lables_x = "<?=$row['label'];?>";
                    for (var i = 0; i < arrayLength; i++) {
                        data_y.push("<?=$row['value'];?>");
                    } 
                    var back_ground_color = getRandomColor();
                    var border_color = getRandomBorderColor(back_ground_color);
                    var data_obj = {
                        label : lables_x,
                        backgroundColor: back_ground_color,
                        borderColor: border_color,
                        borderWidth: 1,
                        data : data_y,
                        fill: false
                    };
                    dataset_arr.push(data_obj);
                <?php } ?>
            <?php endif;?>
            <?php if(!empty($graphArray[1]['analoglimit'])) : ?>
                <?php foreach ($graphArray[1]['analoglimit'] as $key => $row) { ?>
                    var data_y = [];
                    var lables_x = "<?=$row['label'];?>";
                    <?php foreach ($row['value'] as $key => $d_row) { ?>
                        data_y.push("<?=$d_row;?>");
                    <?php } ?>
                    var back_ground_color = getRandomColor();
                    var border_color = getRandomBorderColor(back_ground_color);
                    var data_obj = {
                        label : lables_x,
                        backgroundColor: back_ground_color,
                        borderColor: border_color,
                        borderWidth: 1,
                        data : data_y,
                        fill: false
                    };
                    dataset_arr.push(data_obj);
                <?php } ?>
            <?php endif;?>
            if(graph_type == 'line'){
                new Chart(document.getElementById('graph_IDS_ID'), {
                    type: graph_type,
                    data: {
                        labels: lab_xaxix,
                        datasets: dataset_arr,
                    },
                    options: {
                        title: {
                            display: false,
                            text: graph_titale
                        },
                        scales: {
                            yAxes: [{
                                scaleLabel: {
                                    display: false,
                                    labelString: "Temperature"
                                }
                             }],
                            xAxes: [{
                                scaleLabel: {
                                    display: false,
                                    labelString: "Hours "
                                }
                            }]
                        },
                    }
                });
            }else{
                new Chart(document.getElementById('graph_IDS_ID'), {
                    type: graph_type,
                    data: {
                        labels: lab_xaxix,
                        datasets: dataset_arr,
                    },
                    options: {
                        title: {
                            display: false,
                            text: graph_titale
                        },
                        plugins: {
                            labels: false
                        },
                        scales: {
                            yAxes: [{
                                scaleLabel: {
                                    display: false,
                                    labelString: "Temperature"
                                }
                             }],
                            xAxes: [{
                                scaleLabel: {
                                    display: false,
                                    labelString: "Hours "
                                }
                            }]
                        },
                    }
                });
            }
            
        <?php else : ?>
            <?php if($graphArray[1]['type'] == 'multiple' && !empty($graphArray[1]['dataArray'])) : ?>
                var dataset_arr2 = [];
                var x_arr = [];
                var lables_h = [];
                var i_countar = 0;
                <?php foreach ($graphArray[1]['dataArray'] as $key => $row) { ?>
                    var k_counter = 0;
                    var lables_xt = "<?=$row['label'];?>";
                    x_arr.push("<?=$row['label'];?>");
                    var data_yy = [];

                    <?php foreach ($row['data'] as $key => $d_row) { ?>
                        k_counter++;
                        data_yy.push("<?=$d_row->tdata;?>");
                        if(i_countar == 0){
                            lables_h.push("<?=$d_row->x_axis;?>");
                            // lables_h.push("<?=$d_row->shift_hour;?>");
                        }
                    <?php } ?>
                    i_countar++;
                    var back_ground_color = getRandomColor();
                    var border_color = getRandomBorderColor(back_ground_color);
                    var data_obj_t = {
                        label : lables_xt,
                        backgroundColor: back_ground_color,
                        borderColor: border_color,
                        borderWidth: 1,
                        data : data_yy,
                        fill: false
                    };
                    dataset_arr2.push(data_obj_t);

                <?php } ?>
                <?php if(!empty($graphArray[1]['analog_limit'])) : ?>
                    var arrayLength = lables_h.length;

                    <?php foreach ($graphArray[1]['analog_limit'] as $key => $row) { ?>
                        var data_yy = [];
                        var lables_xt = "<?=$row['label'];?>";
                        for (var i = 0; i < arrayLength; i++) {
                            data_yy.push("<?=$row['value'];?>");
                        } 
                        var back_ground_color = getRandomColor();
                        var border_color = getRandomBorderColor(back_ground_color);
                        var data_obj_t = {
                            label : lables_xt,
                            backgroundColor: back_ground_color,
                            borderColor: border_color,
                            borderWidth: 1,
                            data : data_yy,
                            fill: false
                        };
                        dataset_arr2.push(data_obj_t);
                    <?php } ?>
                <?php endif;?>
                if(graph_type == 'line'){
                    new Chart(document.getElementById('graph_IDS_ID'), {
                        type: graph_type,
                        data: {
                            labels: lables_h,
                            datasets: dataset_arr2,
                        },
                        options: {
                            title: {
                                display: false,
                                text: graph_titale
                            },
                            scales: {
                                yAxes: [{
                                    scaleLabel: {
                                        display: false,
                                        labelString: "Temperature"
                                    }
                                 }],
                                xAxes: [{
                                    scaleLabel: {
                                        display: false,
                                        labelString: "Hours "
                                    }
                                }]
                            },
                        }
                    });
                }else{
                    new Chart(document.getElementById('graph_IDS_ID'), {
                        type: graph_type,
                        data: {
                            labels: lables_h,
                            datasets: dataset_arr2,
                        },
                        options: {
                            title: {
                                display: false,
                                text: graph_titale
                            },
                            plugins: {
                                labels: false
                            },
                            scales: {
                                yAxes: [{
                                    scaleLabel: {
                                        display: false,
                                        labelString: "Temperature"
                                    }
                                 }],
                                xAxes: [{
                                    scaleLabel: {
                                        display: false,
                                        labelString: "Hours "
                                    }
                                }]
                            },
                        }
                    });
                }
                
            <?php endif;?>
        <?php endif; ?>
    <?php }else{ ?>
        $("#all_error").show();
    <?php } ?>
</script>
<script type="text/javascript">
    function filterReport(){
        $("#loading_ajax").show();
        var resource_id = '<?=$resource_id;?>';
        var chart_id = '<?=$chart_id;?>';
        var group_id = '<?=$group_id;?>';
        var fromdate = $('input[name=fromdate').val();
        var todate = $('input[name=todate]').val();
        var limit = "all";
        $.ajax({
            type:'GET',
            url:site_url+"admin/DashboardController/filterCombinedGraph",
            data:{resource_id:resource_id,chart_id:chart_id,group_id:group_id,fromdate:fromdate,todate:todate,limit:limit},
            // global: false,
            success:function(dataRespons)
            {
                $("canvas#graph_IDS").remove();
                var graphData = JSON.parse(dataRespons);
                // console.log(graphData[0]);
                if(typeof graphData[0] !== 'undefined' && graphData[0] != null)
                {
                    $("div#groupBox").append('<canvas id="graph_IDS"></canvas>');
                    /*new func*/
                    var graph_titale = graphData[0].graph_label;
                    var dataset_arr2 = [];
                    var x_arr = [];
                    var lables_h = [];
                    var i_countar = 0;
                    var dataobj =  graphData[0].dataArray;
                    var limit_row =  graphData[0].limit;
                    var total_tags = dataobj.length;
                    for (let x in dataobj) {
                        var k_counter = 0;
                        var lables_xt = dataobj[x].label;
                        x_arr.push(dataobj[x].label);
                        var data_yy = [];
                        var rowData = dataobj[x].data;
                        for(let y in rowData){
                            k_counter++;
                            data_yy.push(rowData[y].tdata);
                            if(i_countar == 0){
                                lables_h.push(rowData[y].x_axis);
                            }
                        }
                        i_countar++;
                        var yaxisIds = 'y'+i_countar;
                        var back_ground_color = getRandomColor();
                        var border_color = getRandomBorderColor(back_ground_color);

                        if(total_tags >= 2){
                            if(i_countar > 2){
                                var yaxixs_val = "y1";
                            }else{
                                var yaxixs_val = yaxisIds;
                            }
                            var data_obj_t = {
                                label : lables_xt,
                                backgroundColor: back_ground_color,
                                borderColor: border_color,
                                borderWidth: 1,
                                data : data_yy,
                                yAxisID: yaxixs_val,
                                fill: false
                            };
                            dataset_arr2.push(data_obj_t);
                        }else{
                            var data_obj_t = {
                                label : lables_xt,
                                backgroundColor: back_ground_color,
                                borderColor: border_color,
                                borderWidth: 1,
                                data : data_yy,
                                fill: false
                            };
                            dataset_arr2.push(data_obj_t);
                        }
                    } 

                    
                    if(limit_row){
                        var arrayLength = lables_h.length;
                        $.each(limit_row, function(ankey, anvalue) {
                            var data_y = [];
                            var lables_x = anvalue['label'];
                            for (var i = 0; i <= arrayLength; i++) {
                                data_y.push(anvalue['value']);
                            } 
                            var back_ground_color = getRandomColor();
                            var border_color = getRandomBorderColor(back_ground_color);
                            var data_obj = {
                                label : lables_x,
                                backgroundColor: back_ground_color,
                                borderColor: border_color,
                                borderWidth: 1,
                                data : data_y,
                                // type: "line",
                                fill: false
                            };
                            dataset_arr2.push(data_obj);
                        });
                    }

                    if(total_tags >= 2){
                        new Chart(document.getElementById('graph_IDS'), {
                            type: 'line',
                            data: {
                                labels: lables_h,
                                datasets: dataset_arr2,
                            },
                            options: {
                                responsive: true,
                                title: {
                                    display: false,
                                    text: graph_titale
                                },
                                scales: {
                                    yAxes: [{
                                        id: 'y1',
                                        type: 'linear',
                                        position: 'left',
                                    }, {
                                        id: 'y2',
                                        type: 'linear',
                                        position: 'right',
                                    }]
                                }
                            }
                        });
                    }else{
                        new Chart(document.getElementById('graph_IDS'), {
                            type: 'line',
                            data: {
                                labels: lables_h,
                                datasets: dataset_arr2,
                            },
                            options: {
                                responsive: true,
                                title: {
                                    display: false,
                                    text: graph_titale
                                },
                                // plugins: {
                                //     labels: false
                                // },
                                scales: {
                                    yAxes: [{
                                        scaleLabel: {
                                            display: false,
                                            labelString: "Temperature"
                                        }
                                     }],
                                    xAxes: [{
                                        scaleLabel: {
                                            display: false,
                                            labelString: "Hours "
                                        }
                                    }]
                                },
                            }
                        });
                    }
                }
                $("#loading_ajax").hide();
            },
            error : function(request,error)
            {
                $("#loading_ajax").hide();
                return;
            }
        });
    }
    $('input[type=radio][name=filterhours]').change(function() {
        var daywisefilter = $('input[name="filterhours"]:checked').val();
        filterIOTReport(daywisefilter);
    });
    function filterIOTReport(daywisefilter = ""){
        $("#loading_ajax").show();
        var resource_id = '<?=$resource_id;?>';
        var label_id = '<?=$label_id;?>';
        var dataType = '<?=$dataType;?>';
        var graph_default = '<?=$graph_default;?>';
        var graph_type = '<?=$graph_type;?>';
        var fromdate = $('input[name=fromdate').val();
        var todate = $('input[name=todate]').val();
        var limit = "all";
        var ganaralTag = $("#selectTag").val();
        var counterTag = $("#selectcounter").val();
        if(ganaralTag && ganaralTag.length != 0){
            var filterTag = ganaralTag;
        }else{
            var filterTag = counterTag;
        }
        
        // console.log(filterTag);

        $.ajax({
            type:'GET',
            url:site_url+"admin/DashboardController/filterDashboarGraph",
            data:{resource_id:resource_id,label_id:label_id,dataType:dataType,graph_default:graph_default,fromdate:fromdate,todate:todate,graph_type:graph_type,limit:limit,daywisefilter:daywisefilter,filter_tag:filterTag},
            global: false,
            success:function(dataRespons)
            {
                $("canvas#graph_IDS_ID").remove();
                var graphData = JSON.parse(dataRespons);
                // console.log(graphData);
                if(typeof graphData !== 'undefined' && graphData != null){
                    $("div#groupBoxAll").append('<canvas id="graph_IDS_ID"></canvas>');
                    $.each(graphData, function(key, value) {
                        var graph_titale = value['graph_label']
                        var lables_h = [];
                        var yaxixs_val = "";
                        if(value['tagList'] && value['tagList'].length != 0){
                            yaxixs_val = "y1";
                        }
                        if(value['type'] == 'single'){
                            var x_arr = [];
                            var lab_xaxix = [];
                            var data_y = [];
                            var dataset_arr = [];
                            var lables_x = value['label'];
                            var dataobj=  value['data'];
                            for (let x in dataobj) {
                                data_y.push(dataobj[x].tdata);
                                var mydate = new Date(dataobj[x].created_at);
                                var hour = mydate.getHours();
                                var minutes = mydate.getMinutes();
                                lab_xaxix.push(dataobj[x].x_axis);
                            }
                            var back_ground_color = getRandomColor();
                            var border_color = getRandomBorderColor(back_ground_color);
                            if(yaxixs_val == 'y1'){
                                var data_obj = {
                                    label : lables_x,
                                    backgroundColor: back_ground_color,
                                    borderColor: border_color,
                                    borderWidth: 1,
                                    data : data_y,
                                    yAxisID: yaxixs_val,
                                    fill: false
                                };
                            }else{
                                var data_obj = {
                                    label : lables_x,
                                    backgroundColor: back_ground_color,
                                    borderColor: border_color,
                                    borderWidth: 1,
                                    data : data_y,
                                    fill: false
                                };
                            }
                            
                            dataset_arr.push(data_obj);
                            if(value['analog_limit']){
                                var arrayLength = lab_xaxix.length;
                                $.each(value['analog_limit'], function(ankey, anvalue) {
                                    var data_y = [];
                                    var lables_x = anvalue['label'];
                                    for (var i = 0; i <= arrayLength; i++) {
                                        data_y.push(anvalue['value']);
                                    } 
                                    var back_ground_color = getRandomColor();
                                    var border_color = getRandomBorderColor(back_ground_color);
                                    if(yaxixs_val == 'y1'){
                                        var data_obj = {
                                            label : lables_x,
                                            backgroundColor: back_ground_color,
                                            borderColor: border_color,
                                            borderWidth: 1,
                                            data : data_y,
                                            yAxisID: yaxixs_val,
                                            fill: false
                                        };
                                    }else{
                                        var data_obj = {
                                            label : lables_x,
                                            backgroundColor: back_ground_color,
                                            borderColor: border_color,
                                            borderWidth: 1,
                                            data : data_y,
                                            fill: false
                                        };
                                    }
                                    dataset_arr.push(data_obj);
                                });
                            }
                            if(value['analoglimit']){
                                $.each(value['analoglimit'], function(ankey, anvalue) {
                                    var data_y = [];
                                    var lables_x = anvalue['label'];
                                    var dataobj=  anvalue['value'];
                                    for (let x in dataobj) {
                                        data_y.push(dataobj[x]);
                                    }
                                    var back_ground_color = getRandomColor();
                                    var border_color = getRandomBorderColor(back_ground_color);
                                    if(yaxixs_val == 'y1'){
                                        var data_obj = {
                                            label : lables_x,
                                            backgroundColor: back_ground_color,
                                            borderColor: border_color,
                                            borderWidth: 1,
                                            data : data_y,
                                            yAxisID: yaxixs_val,
                                            fill: false
                                        };
                                    }else{
                                        var data_obj = {
                                            label : lables_x,
                                            backgroundColor: back_ground_color,
                                            borderColor: border_color,
                                            borderWidth: 1,
                                            data : data_y,
                                            fill: false
                                        };
                                    }
                                    
                                    dataset_arr.push(data_obj);
                                });
                            }
                            if(value['tagList'] && value['tagList'].length != 0){
                                var yaxixs_second = 'y2';
                                var arrayLength = lab_xaxix.length;
                                $.each(value['tagList'], function(ankey, anvalue) {
                                    var data_y = [];
                                    var lables_x = anvalue['label'];
                                    var dataArray=  anvalue['data'];
                                    for (let x in dataArray) {
                                        data_y.push(dataArray[x].tdata);
                                    }
                                    var back_ground_color = getRandomColor();
                                    var border_color = getRandomBorderColor(back_ground_color);
                                    var data_obj = {
                                        label : lables_x,
                                        backgroundColor: back_ground_color,
                                        borderColor: border_color,
                                        borderWidth: 1,
                                        data : data_y,
                                        yAxisID: yaxixs_second,
                                        fill: false
                                    };
                                    dataset_arr.push(data_obj);
                                });
                            }
                            if(yaxixs_val == 'y1'){
                                if(graph_type == 'bar'){
                                    new Chart(document.getElementById('graph_IDS_ID'), {
                                        type: 'bar',
                                        data: {
                                            labels: lab_xaxix,
                                            datasets: dataset_arr
                                        },
                                        options: {
                                            // legend: { display: false },
                                            plugins: {
                                                labels: false
                                            },
                                            title: {
                                                display: true,
                                                text: graph_titale
                                            },
                                            scales: {
                                                yAxes: [{
                                                    id: 'y1',
                                                    type: 'linear',
                                                    position: 'left',
                                                }, {
                                                    id: 'y2',
                                                    type: 'linear',
                                                    position: 'right',
                                                }]
                                            },
                                        }
                                    });
                                }  
                                if(graph_type == 'line'){
                                    new Chart(document.getElementById('graph_IDS_ID'), {
                                        type: 'line',
                                        data: {
                                            labels: lab_xaxix,
                                            datasets: dataset_arr,
                                        },
                                        options: {
                                            // legend: { display: false },
                                            title: {
                                                display: false,
                                                text: graph_titale
                                            },
                                            scales: {
                                                yAxes: [{
                                                    id: 'y1',
                                                    type: 'linear',
                                                    position: 'left',
                                                }, {
                                                    id: 'y2',
                                                    type: 'linear',
                                                    position: 'right',
                                                }]
                                            },
                                        }
                                    });
                                }
                            }else{
                                if(graph_type == 'bar'){
                                    new Chart(document.getElementById('graph_IDS_ID'), {
                                        type: 'bar',
                                        data: {
                                            labels: lab_xaxix,
                                            datasets: dataset_arr
                                        },
                                        options: {
                                            // legend: { display: false },
                                            plugins: {
                                                labels: false
                                            },
                                            title: {
                                                display: true,
                                                text: graph_titale
                                            },
                                            scales: {
                                                yAxes: [{
                                                    scaleLabel: {
                                                        display: false,
                                                        labelString: "Temperature"
                                                    }
                                                 }],
                                                xAxes: [{
                                                    scaleLabel: {
                                                        display: false,
                                                        labelString: "Hours "
                                                    }
                                                }]
                                            },
                                        }
                                    });
                                }  
                                if(graph_type == 'line'){
                                    new Chart(document.getElementById('graph_IDS_ID'), {
                                        type: 'line',
                                        data: {
                                            labels: lab_xaxix,
                                            datasets: dataset_arr,
                                        },
                                        options: {
                                            // legend: { display: false },
                                            title: {
                                                display: false,
                                                text: graph_titale
                                            },
                                            scales: {
                                                yAxes: [{
                                                    scaleLabel: {
                                                        display: false,
                                                        labelString: "Temperature"
                                                    }
                                                 }],
                                                xAxes: [{
                                                    scaleLabel: {
                                                        display: false,
                                                        labelString: "Hours "
                                                    }
                                                }]
                                            },
                                        }
                                    });
                                }
                            }
                            
                        }else{
                            var dataset_arr2 = [];
                            var x_arr = [];
                            var i_countar = 0;
                            var dataobj=  value['dataArray'];
                            
                            for (let x in dataobj) {
                                var k_counter = 0;
                                var lables_xt = dataobj[x].label;
                                x_arr.push(dataobj[x].label);
                                var data_yy = [];
                                var rowData = dataobj[x].data;
                                for(let y in rowData){
                                    k_counter++;
                                    data_yy.push(rowData[y].tdata);
                                    if(i_countar == 0){
                                        lables_h.push(rowData[y].x_axis);
                                    }
                                }
                                i_countar++;
                                var back_ground_color = getRandomColor();
                                var border_color = getRandomBorderColor(back_ground_color);
                                if(yaxixs_val == 'y1'){
                                    var data_obj_t = {
                                        label : lables_xt,
                                        backgroundColor: back_ground_color,
                                        borderColor: border_color,
                                        borderWidth: 1,
                                        data : data_yy,
                                        yAxisID: yaxixs_val,
                                        fill: false
                                    };
                                }else{
                                    var data_obj_t = {
                                        label : lables_xt,
                                        backgroundColor: back_ground_color,
                                        borderColor: border_color,
                                        borderWidth: 1,
                                        data : data_yy,
                                        fill: false
                                    };
                                }
                                
                                dataset_arr2.push(data_obj_t);
                            }
                            if(value['analog_limit']){
                                var arrayLength = lables_h.length;
                                $.each(value['analog_limit'], function(ankey, anvalue) {
                                    var data_yy = [];
                                    var lables_xt = anvalue.label;
                                    for (var i = 0; i < arrayLength; i++) {
                                        data_yy.push(anvalue.value);
                                    } 
                                    var back_ground_color = getRandomColor();
                                    var border_color = getRandomBorderColor(back_ground_color);
                                    if(yaxixs_val == 'y1'){
                                        var data_obj_t = {
                                            label : lables_xt,
                                            backgroundColor: back_ground_color,
                                            borderColor: border_color,
                                            borderWidth: 1,
                                            data : data_yy,
                                            yAxisID: yaxixs_val,
                                            fill: false
                                        };
                                    }else{
                                        var data_obj_t = {
                                            label : lables_xt,
                                            backgroundColor: back_ground_color,
                                            borderColor: border_color,
                                            borderWidth: 1,
                                            data : data_yy,
                                            fill: false
                                        };
                                    }
                                    
                                    dataset_arr2.push(data_obj_t);
                                });
                            }
                            if(value['tagList'] && value['tagList'].length != 0){
                                var yaxixs_second = 'y2';
                                var arrayLength = lables_h.length;
                                $.each(value['tagList'], function(ankey, anvalue) {
                                    var data_yy = [];
                                    var lables_xt = anvalue['label'];
                                    var dataArray=  anvalue['data'];
                                    for (let x in dataArray) {
                                        data_yy.push(dataArray[x].tdata);
                                    }
                                    var back_ground_color = getRandomColor();
                                    var border_color = getRandomBorderColor(back_ground_color);
                                    var data_obj_t = {
                                        label : lables_xt,
                                        backgroundColor: back_ground_color,
                                        borderColor: border_color,
                                        borderWidth: 1,
                                        data : data_yy,
                                        yAxisID: yaxixs_second,
                                        fill: false
                                    };
                                    dataset_arr2.push(data_obj_t);
                                });
                            }
                            if(yaxixs_val == 'y1'){
                                if(graph_type == 'line'){
                                    new Chart(document.getElementById('graph_IDS_ID'), {
                                        type: 'line',
                                        data: {
                                            labels: lables_h,
                                            datasets: dataset_arr2,
                                        },
                                        options: {
                                            title: {
                                                display: false,
                                                text: graph_titale
                                            },
                                            scales: {
                                                yAxes: [{
                                                    id: 'y1',
                                                    type: 'linear',
                                                    position: 'left',
                                                }, {
                                                    id: 'y2',
                                                    type: 'linear',
                                                    position: 'right',
                                                }]
                                            },
                                        }
                                    });
                                }
                                if(graph_type == 'bar'){
                                    new Chart(document.getElementById('graph_IDS_ID'), {
                                        type: 'bar',
                                        data: {
                                            labels: lables_h,
                                            datasets: dataset_arr2
                                        },
                                        options: {
                                            legend: { display: false },
                                            title: {
                                                display: false,
                                                text: graph_titale
                                            },
                                            plugins: {
                                                labels: false
                                            },
                                            scales: {
                                                yAxes: [{
                                                    id: 'y1',
                                                    type: 'linear',
                                                    position: 'left',
                                                }, {
                                                    id: 'y2',
                                                    type: 'linear',
                                                    position: 'right',
                                                }]
                                            },
                                        }
                                    });
                                }
                            }else{
                                if(graph_type == 'line'){
                                    new Chart(document.getElementById('graph_IDS_ID'), {
                                        type: 'line',
                                        data: {
                                            labels: lables_h,
                                            datasets: dataset_arr2,
                                        },
                                        options: {
                                            title: {
                                                display: false,
                                                text: graph_titale
                                            },
                                            scales: {
                                                yAxes: [{
                                                    scaleLabel: {
                                                        display: false,
                                                        labelString: "Temperature"
                                                    }
                                                 }],
                                                xAxes: [{
                                                    scaleLabel: {
                                                        display: false,
                                                        labelString: "Hours "
                                                    }
                                                }]
                                            },
                                        }
                                    });
                                }
                                if(graph_type == 'bar'){
                                    new Chart(document.getElementById('graph_IDS_ID'), {
                                        type: 'bar',
                                        data: {
                                            labels: lables_h,
                                            datasets: dataset_arr2
                                        },
                                        options: {
                                            legend: { display: false },
                                            title: {
                                                display: false,
                                                text: graph_titale
                                            },
                                            plugins: {
                                                labels: false
                                            },
                                            scales: {
                                                yAxes: [{
                                                    scaleLabel: {
                                                        display: false,
                                                        labelString: "Temperature"
                                                    }
                                                 }],
                                                xAxes: [{
                                                    scaleLabel: {
                                                        display: false,
                                                        labelString: "Hours "
                                                    }
                                                }]
                                            },
                                        }
                                    });
                                }
                            }
                            
                        }
                    });
                }
                $("#loading_ajax").hide();
            },
            error : function(request,error)
            {
                $("#loading_ajax").hide();
                return;
            }
        });
    }
    function filterTagCount(daywisefilter = ""){
        // alert("graphupdate");
        $("#loading_ajax").show();
        var resource_id = '<?=$resource_id;?>';
        var label_id = '<?=$label_id;?>';
        var dataType = '<?=$dataType;?>';
        var graph_default = '<?=$graph_default;?>';
        var graph_type = '<?=$graph_type;?>';
        var fromdate = $('input[name=fromdate').val();
        var todate = $('input[name=todate]').val();
        var limit = "all";

        $.ajax({
            type:'GET',
            url:site_url+"admin/DashboardController/getTagWiseCount",
            data:{resource_id:resource_id,label_id:label_id,dataType:dataType,graph_default:graph_default,fromdate:fromdate,todate:todate,graph_type:graph_type,limit:limit,daywisefilter:daywisefilter},
            global: false,
            success:function(dataRespons)
            {
                $("canvas#graph_IDS_ID").remove();
                var graphData = JSON.parse(dataRespons);
                // console.log(graphData);
                if(typeof graphData !== 'undefined' && graphData != null){
                    $("div#groupBoxAll").append('<canvas id="graph_IDS_ID"></canvas>');
                    $.each(graphData, function(key, value) {
                        var graph_titale = value['graph_label']
                        var lables_h = [];

                        if(value['type'] == 'single'){
                            var x_arr = [];
                            var lab_xaxix = [];
                            var data_y = [];
                            var dataset_arr = [];
                            var lables_x = value['label'];
                            var dataobj=  value['data'];
                            for (let x in dataobj) {
                                data_y.push(dataobj[x].tdata);
                                var mydate = new Date(dataobj[x].created_at);
                                var hour = mydate.getHours();
                                var minutes = mydate.getMinutes();
                                lab_xaxix.push(dataobj[x].x_axis);
                            }
                            var back_ground_color = getRandomColor();
                            var border_color = getRandomBorderColor(back_ground_color);
                            var data_obj = {
                                label : lables_x,
                                backgroundColor: back_ground_color,
                                borderColor: border_color,
                                borderWidth: 1,
                                data : data_y,
                                fill: false
                            };
                            dataset_arr.push(data_obj);
                            if(value['analog_limit']){
                                var arrayLength = lab_xaxix.length;
                                $.each(value['analog_limit'], function(ankey, anvalue) {
                                    var data_y = [];
                                    var lables_x = anvalue['label'];
                                    for (var i = 0; i <= arrayLength; i++) {
                                        data_y.push(anvalue['value']);
                                    } 
                                    var back_ground_color = getRandomColor();
                                    var border_color = getRandomBorderColor(back_ground_color);
                                    var data_obj = {
                                        label : lables_x,
                                        backgroundColor: back_ground_color,
                                        borderColor: border_color,
                                        borderWidth: 1,
                                        data : data_y,
                                        // type: "line",
                                        fill: false
                                    };
                                    dataset_arr.push(data_obj);
                                });
                            }
                            if(value['analoglimit']){
                                $.each(value['analoglimit'], function(ankey, anvalue) {
                                    var data_y = [];
                                    var lables_x = anvalue['label'];
                                    var dataobj=  anvalue['value'];
                                    for (let x in dataobj) {
                                        data_y.push(dataobj[x]);
                                    }
                                    var back_ground_color = getRandomColor();
                                    var border_color = getRandomBorderColor(back_ground_color);
                                    var data_obj = {
                                        label : lables_x,
                                        backgroundColor: back_ground_color,
                                        borderColor: border_color,
                                        borderWidth: 1,
                                        data : data_y,
                                        fill: false
                                    };
                                    dataset_arr.push(data_obj);
                                });
                            }
                            // console.log(dataset_arr);
                            if(graph_type == 'bar'){
                                new Chart(document.getElementById('graph_IDS_ID'), {
                                    type: 'bar',
                                    data: {
                                        labels: lab_xaxix,
                                        datasets: dataset_arr
                                    },
                                    options: {
                                        // legend: { display: false },
                                        plugins: {
                                            labels: false
                                        },
                                        title: {
                                            display: true,
                                            text: graph_titale
                                        },
                                        scales: {
                                            yAxes: [{
                                                scaleLabel: {
                                                    display: false,
                                                    labelString: "Temperature"
                                                }
                                             }],
                                            xAxes: [{
                                                scaleLabel: {
                                                    display: false,
                                                    labelString: "Hours "
                                                }
                                            }]
                                        },
                                    }
                                });
                            }
                            
                            if(graph_type == 'line'){
                                new Chart(document.getElementById('graph_IDS_ID'), {
                                    type: 'line',
                                    data: {
                                        labels: lab_xaxix,
                                        datasets: dataset_arr,
                                    },
                                    options: {
                                        // legend: { display: false },
                                        title: {
                                            display: false,
                                            text: graph_titale
                                        },
                                        scales: {
                                            yAxes: [{
                                                scaleLabel: {
                                                    display: false,
                                                    labelString: "Temperature"
                                                }
                                             }],
                                            xAxes: [{
                                                scaleLabel: {
                                                    display: false,
                                                    labelString: "Hours "
                                                }
                                            }]
                                        },
                                    }
                                });
                            }
                        }else{
                            var dataset_arr2 = [];
                            var x_arr = [];
                            var i_countar = 0;
                            var dataobj=  value['dataArray'];
                            for (let x in dataobj) {
                                var k_counter = 0;
                                var lables_xt = dataobj[x].label;
                                x_arr.push(dataobj[x].label);
                                var data_yy = [];
                                var rowData = dataobj[x].data;
                                for(let y in rowData){
                                    k_counter++;
                                    data_yy.push(rowData[y].tdata);
                                    if(i_countar == 0){
                                        lables_h.push(rowData[y].x_axis);
                                    }
                                }
                                i_countar++;
                                var back_ground_color = getRandomColor();
                                var border_color = getRandomBorderColor(back_ground_color);
                                var data_obj_t = {
                                    label : lables_xt,
                                    backgroundColor: back_ground_color,
                                    borderColor: border_color,
                                    borderWidth: 1,
                                    data : data_yy,
                                    fill: false
                                };
                                dataset_arr2.push(data_obj_t);
                            }
                            if(value['analog_limit']){
                                var arrayLength = lables_h.length;
                                $.each(value['analog_limit'], function(ankey, anvalue) {
                                    var data_yy = [];
                                    var lables_xt = anvalue.label;
                                    for (var i = 0; i < arrayLength; i++) {
                                        data_yy.push(anvalue.value);
                                    } 
                                    var back_ground_color = getRandomColor();
                                    var border_color = getRandomBorderColor(back_ground_color);
                                    var data_obj_t = {
                                        label : lables_xt,
                                        backgroundColor: back_ground_color,
                                        borderColor: border_color,
                                        borderWidth: 1,
                                        data : data_yy,
                                        fill: false
                                    };
                                    dataset_arr2.push(data_obj_t);
                                });
                            }
                            if(graph_type == 'line'){
                                new Chart(document.getElementById('graph_IDS_ID'), {
                                    type: 'line',
                                    data: {
                                        labels: lables_h,
                                        datasets: dataset_arr2,
                                    },
                                    options: {
                                        // legend: { display: false },
                                        title: {
                                            display: false,
                                            text: graph_titale
                                        },
                                        // plugins: {
                                        //     labels: false
                                        // },
                                        scales: {
                                            yAxes: [{
                                                scaleLabel: {
                                                    display: false,
                                                    labelString: "Temperature"
                                                }
                                             }],
                                            xAxes: [{
                                                scaleLabel: {
                                                    display: false,
                                                    labelString: "Hours "
                                                }
                                            }]
                                        },
                                    }
                                });
                            }
                            if(graph_type == 'bar'){
                                new Chart(document.getElementById('graph_IDS_ID'), {
                                    type: 'bar',
                                    data: {
                                        labels: lables_h,
                                        datasets: dataset_arr2
                                    },
                                    options: {
                                        legend: { display: false },
                                        title: {
                                            display: false,
                                            text: graph_titale
                                        },
                                        plugins: {
                                            labels: false
                                        },
                                        scales: {
                                            yAxes: [{
                                                scaleLabel: {
                                                    display: false,
                                                    labelString: "Temperature"
                                                }
                                             }],
                                            xAxes: [{
                                                scaleLabel: {
                                                    display: false,
                                                    labelString: "Hours "
                                                }
                                            }]
                                        },
                                    }
                                });
                            }
                        }
                    });
                }
                $("#loading_ajax").hide();
            },
            error : function(request,error)
            {
                $("#loading_ajax").hide();
                return;
            }
        });
    }
</script>