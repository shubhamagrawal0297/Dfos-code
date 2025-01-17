<?php 
$params   = $_SERVER['QUERY_STRING'];
$feture_url = site_url('admin/dashboard/iot/view?')."view_type=futureview&".$params;
// echo $feture_url;exit();
$this->load->view("layout/header"); ?>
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
<!-- <div id="loading_ajax"></div> -->
<div class="m-content">
  	<div class="row">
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
                                        <?=(!empty($locationList) ? $locationList->location_name : '');?> / <?=(!empty($graph_title) ? $graph_title : '');?>
                                    </h3>
                                </div>
                                <div class="col-md-6">
                                    <div class="datefilter row mb-3">
                                        <div class="col-md-12 mt-4">
                                            <input class="form-control form-control-inline" size="16" type="hidden" name="fromdate" id="fromdate" value="" />
                                            <input class="form-control form-control-inline" size="16" type="hidden" name="todate" id="todate" value=""  />
                                            <div id="datepicker_todate" style="background: #fff; cursor: pointer; padding: 5px 10px; border: 1px solid #ccc; width: 52%;float: right;">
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
	</div>
</div>
<?php $this->load->view("layout/footer");?>
<script src="<?=site_url();?>assets/externaljscss/chart/Chart.min.js"></script>
<script src="<?=site_url();?>assets/externaljscss/chart/chartjs-plugin-labels.js"></script>
<script type="text/javascript">

</script>
<script type="text/javascript">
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
    
</script>
<script type="text/javascript">
    var canvas_ids = "graph_IDS";
    var graph_titale = "<?=$graph_title;?>";
    var lables_xt = "<?=$columns_label;?>";
    // var lables_xt = "Legend's Label";
    var dataset_arr2 = [];
    var lables_h = [];
    var data_yy = [];
    <?php foreach ($dataList as $key => $row) { ?>
        data_yy.push("<?=$row->data;?>");
        lables_h.push("<?=$row->shift_date;?>");
    <?php } ?>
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
    new Chart(document.getElementById(canvas_ids), {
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
</script>
<script type="text/javascript">
    var start = moment();   //moment().subtract(29, 'days');    //To pass default one month
    var end = moment();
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
    cb(start, end);
    function cb(start, end) {
        $('#datepicker_todate span').html(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'));
        // console.log('start :'+start.format('MM/DD/YYYY'));
        // console.log('end :'+end.format('MM/DD/YYYY'));

        $('#fromdate').attr('value', start.format('MM/DD/YYYY'));
        $('#todate').attr('value', end.format('MM/DD/YYYY'));
        var form_date = start.format('MM/DD/YYYY');
        var todate = end.format('MM/DD/YYYY');
        // filterReport();
        functionFilterUnitGraph();
    }
    
    var pageLoaded = 0;
    $(document).ready(function(){
        setTimeout(function () {
            pageLoaded++; 
        }, 3000);
    });

    function functionFilterUnitGraph(){
        if(pageLoaded == 0){
            return false;
        }
        var graph_ids = "graph_IDS";
        var boxDiv = "groupBox";
        var resource_id = "<?=$resource_id;?>";
        var graph_id = "<?=$id;?>";
        var fromdate = $('input[name=fromdate').val();
        var todate = $('input[name=todate]').val();
        $.ajax({
            type:'GET',
            url:site_url+"admin/DashboardController/filterUnitGraph",
            data:{graph_id:graph_id,resource_id:resource_id,fromdate:fromdate,todate:todate},
            global: false,
            success:function(dataRespons)
            {
                $("canvas#"+graph_ids).remove();
                var graphData = JSON.parse(dataRespons);

                // console.log(graphData);
                if(typeof graphData !== 'undefined' && graphData != null)
                {
                    $("div#"+boxDiv).append('<canvas id="'+graph_ids+'"></canvas>');
                    /*new func*/
                    var graph_titale = graphData.graph_title;
                    // console.log(graph_titale);
                    var dataset_arr2 = [];
                    var x_arr = [];
                    var lables_h = [];
                    var i_countar = 0;
                    var dataobj =  graphData.dataList;
                    // console.log(dataobj);
                    var k_counter = 0;
                    var lables_xt = graphData.columns_label;
                    // var lables_xt = "Legend's Label";
                    var data_yy = [];
                    for(let y in dataobj){
                        lables_h.push(dataobj[y].shift_date);
                        if(dataobj[y].data != null){
                            data_yy.push(dataobj[y].data);
                        }else{
                            data_yy.push(0);
                        }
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
                    // console.log(dataset_arr2);
                  
                    new Chart(document.getElementById(graph_ids), {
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
</script>