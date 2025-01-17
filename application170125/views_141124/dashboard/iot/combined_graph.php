<?php $this->load->view("layout/header"); ?>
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
    div.m-portlet, div.box_element{
        border-radius: 10px !important;
    }
    div.box_portlet > div.m-portlet__head{
        border-top-left-radius: 10px;
        border-top-right-radius: 10px;

    }
    div.box_portlet > div.top_header_box{
        border-bottom-left-radius: 10px;
        border-bottom-right-radius: 10px;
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
                                <div class="col-md-12 mt-4">
                                    <span class="m-portlet__head-icon m--hide">
                                        <i class="la la-gear"></i>
                                    </span>
                                    <h3 class="m-portlet__head-text">
                                       <?=(!empty($combined_graph) ? $combined_graph->graph_title : '');?>
                                    </h3>
                                    <!-- <button class="btn btn-default">Refresh</button> -->
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="datefilter row mb-3">
                                        <!-- <div class="col-md-1 mt-4">
                                            
                                        </div> -->
                                        <div class="col-md-3"></div>
                                        <div class="col-md-3 mt-4">
                                            <select class="form-control m-input" id="resource_id" multiple >
                                                <option value="">Select Resource</option>
                                                <?php if(!empty($resource_list)) : ?>
                                                    <?php foreach ($resource_list as $rey => $rval) : ?>
                                                        <option value="<?=$rval->resource_id;?>" <?=$resource_list[0]->resource_id == $rval->resource_id ? 'selected' : '';?> ><?=$rval->location_name;?> - <?=$rval->tag_type;?></option>
                                                    <?php endforeach; ?>
                                                <?php endif; ?>
                                            </select>
                                        </div>
                                        <div class="col-md-2 mt-4" style="padding-left:0px;padding-right:0px;">
                                            <select class="form-control m-input" id="filter_type">
                                                <option value="hour_wise" selected="selected">Hourly</option>
                                                <option value="date_wise">Date Wise</option>
                                            </select>
                                        </div>
                                        <div class="col-md-2 mt-4" id="hour_selection_div" style="padding-left:0px;padding-right:0px;">
                                            <div class="m-form__group form-group"  >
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
                                                   <!--  <label class="m-radio" for="pickup-5">
                                                        <input type="radio" id="pickup-5" class="radio-custom input-group-field" name="filterhours" value="3d">
                                                        3d
                                                        <span style="display:none;"></span>
                                                    </label>
                                                    <label class="m-radio" for="pickup-6">
                                                        <input type="radio" id="pickup-6" class="radio-custom input-group-field" name="filterhours" value="7d">
                                                        1w
                                                        <span style="display:none;"></span>
                                                    </label> -->
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-2 mt-4" id="date_range_div" style="padding-right:0px; display: none;">
                                            <input class="form-control form-control-inline" size="16" type="hidden" name="fromdate" id="fromdate" value="" />
                                            <input class="form-control form-control-inline" size="16" type="hidden" name="todate" id="todate" value=""  />
                                            <div id="datepicker_todate" style="background: #fff; cursor: pointer; padding: 5px 10px; border: 1px solid #ccc; width: 100%">
                                                <i class="fa fa-calendar"></i>&nbsp;
                                                <span></span> <i class="fa fa-caret-down"></i>
                                            </div>
                                        </div>
                                        <div class="col-md-2 mt-4" style="text-align:left;">
                                            <button class="btn btn-primary" id="applyFilter" style="margin-right:3px;margin-left:3px;" >Apply</button>
                                            <button class="btn btn-default" id="refresBtn" style="margin-right:3px;margin-left:3px;"><i class="fa fa-refresh" aria-hidden="true"></i></button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="m-portlet__body">
                    <?php if(!empty($combined_graph)) : ?>
                        <div class="m-portlet__body" id="combined_box_1">
                            <canvas id="combined_graph_1" width="600px" height="350px"></canvas>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
	</div>
</div>
<?php $this->load->view("layout/footer");?>
<script src="<?=site_url();?>assets/externaljscss/chart/Chart.min.js"></script>
<script src="<?=site_url();?>assets/externaljscss/chart/chartjs-plugin-labels.js"></script>
<script type="text/javascript">
    $("#resource_id").select2({placeholder:"Select Resource"});
    var start = moment();   //moment().subtract(29, 'days');    //To pass default one month
    var end = moment();
    
    function cb(start, end) {
        $('#datepicker_todate span').html(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'));
        // console.log('start :'+start.format('MM/DD/YYYY'));
        // console.log('end :'+end.format('MM/DD/YYYY'));

        $('#fromdate').attr('value', start.format('MM/DD/YYYY'));
        $('#todate').attr('value', end.format('MM/DD/YYYY'));
        // var form_date = start.format('MM/DD/YYYY');
        // var todate = end.format('MM/DD/YYYY');
    }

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
   
    $("#refresBtn").on("click",function(){
        $(".m-radio").css("color","#575962");
        $("#filter_type").val('default');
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
    $("#filter_type").on("change", function (){
        var filter_type = $(this).val();
        if(filter_type == 'hour_wise'){
            $("#hour_selection_div").show();
            $("#date_range_div").hide();
        }else{
            $("#date_range_div").show();
            $("#hour_selection_div").hide();
        }
    });
</script>
<script type="text/javascript">
    function randomColorNew(indexitem = 0) {
        const listof_color = ["#1E8449","#80DEEA","#FFEE58","#0000CC","#CCCC99","#00838F","#CC0099","#6A1B9A","#5499C7","#80B3FF","#D98880","#C39BD3","#85C1E9","#7DCEA0","#F8C471","#808B96","#9A7D0A"];
        return listof_color[indexitem];
    }

    <?php if(!empty($combined_graph)) : ?>
        var canvas_ids = "combined_graph_1";
        var graph_titale = "<?=$combined_graph->graph_title;?>";
        var x_arr = [];
        var lab_xaxix = [];
        var data_y = [];
        var dataset_arr = [];
        var lables_x = "<?=$combined_graph->data_list['tag_label'];?>";
        var x_axis = "<?=$combined_graph->x_label;?>";
        var y_axis = "<?=$combined_graph->y_label;?>";

        <?php foreach ($combined_graph->data_list['tag_data'] as $key => $d_row) { ?>
            data_y.push("<?=$d_row->tag_data;?>");
            lab_xaxix.push("<?=$d_row->shift_hour;?>");
        <?php } ?>
        var background_color = randomColorNew('1');
        var data_obj = {
            label : lables_x,
            backgroundColor: background_color,
            borderColor: background_color,
            borderWidth: 1,
            data : data_y,
            fill: false
        };
        dataset_arr.push(data_obj);
        new Chart(document.getElementById(canvas_ids), {
            type: 'bar',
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
                    xAxes: [{
                        scaleLabel: {
                            display: true,
                            labelString: x_axis
                        }
                    }],
                    yAxes: [{
                        scaleLabel: {
                            display: true,
                            labelString: y_axis
                        }
                    }]
                }     
            }
        });
    <?php endif;?>
</script>
<script type="text/javascript">
    $("#applyFilter").on("click", function(){
        var resource_id = $("#resource_id").val();
        var filter_type = $("#filter_type").find("option:selected").val();
        var daywisefilter = $('input[name="filterhours"]:checked').val();
        // alert(daywisefilter);
        var fromdate = $("#fromdate").val();
        var todate = $("#todate").val();
        var graphid = "<?=$graphid;?>";
        $("canvas#combined_graph_1").remove();
        $.ajax({
            type:'GET',
            url:site_url+"admin/DashboardController/combinedGraphFilter",
            data:{graphid:graphid,resource_id:resource_id,fromdate:fromdate,todate:todate,daywisefilter:daywisefilter,filter_type:filter_type},
            global: false,
            success:function(dataRespons)
            {
                var graphData = JSON.parse(dataRespons);
                if(typeof graphData !== 'undefined' && graphData != null){
                    $("div#combined_box_1").append('<canvas id="combined_graph_1" width="600px" height="350px"></canvas>');
                    var canvas_ids = "combined_graph_1";
                    var x_axis = graphData.x_label;
                    var y_axis = graphData.y_label;
                    if(resource_id.length <= 1){
                        var graph_titale = graphData.graph_title;
                        var x_arr = [];
                        var lab_xaxix = [];
                        var data_y = [];
                        var dataset_arr = [];
                        var lables_x = graphData.data_list.tag_label;
                        var dataobj = graphData.data_list.tag_data;
                        for (let x in dataobj) {
                            if(filter_type == 'hour_wise'){
                                lab_xaxix.push(dataobj[x].shift_hour);
                            }else{
                                lab_xaxix.push(dataobj[x].shift_date);
                            }
                            data_y.push(dataobj[x].tag_data);
                        }
                        var background_color = randomColorNew('1');
                        var data_obj = {
                            label : lables_x,
                            backgroundColor: background_color,
                            borderColor: background_color,
                            borderWidth: 1,
                            data : data_y,
                            fill: false
                        };
                        dataset_arr.push(data_obj);
                        new Chart(document.getElementById(canvas_ids), {
                            type: 'bar',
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
                                    xAxes: [{
                                        scaleLabel: {
                                            display: true,
                                            labelString: x_axis
                                        }
                                    }],
                                    yAxes: [{
                                        scaleLabel: {
                                            display: true,
                                            labelString: y_axis
                                        }
                                    }]
                                }     

                            }
                        });
                    }else{
                        var graph_titale = graphData.graph_title;
                        var x_arr = [];
                        var i_count = 0;
                        var lab_xaxix = [];
                        var dataset_arr = [];
                        var resource_list = graphData.resource_list;
                        for(let y in resource_list){
                            var data_arr = [];
                            var lables_x = resource_list[y].tag_label;
                            var dataobj = resource_list[y].tag_data;
                            for (let x in dataobj) {
                                if(i_count == 0){
                                    if(filter_type == 'hour_wise'){
                                        lab_xaxix.push(dataobj[x].shift_hour);
                                    }else{
                                        lab_xaxix.push(dataobj[x].shift_date);
                                    }
                                }
                                data_arr.push(dataobj[x].tag_data);
                            }
                            var background_color = randomColorNew(i_count);
                            var data_obj = {
                                label : lables_x,
                                backgroundColor: background_color,
                                borderColor: background_color,
                                borderWidth: 1,
                                data : data_arr,
                                fill: false
                            };
                            dataset_arr.push(data_obj);
                            i_count++;
                        }
                        new Chart(document.getElementById(canvas_ids), {
                            type: 'bar',
                            data: {
                                labels: lab_xaxix,
                                datasets: dataset_arr,
                            },
                            options: {
                                responsive: true,
                                title: {
                                    display: false,
                                    text: graph_titale
                                },
                                scales: {
                                    xAxes: [{
                                        stacked: true,
                                        scaleLabel: {
                                            display: true,
                                            labelString: x_axis
                                        }
                                    }],
                                    yAxes: [{
                                        stacked: true,
                                        scaleLabel: {
                                            display: true,
                                            labelString: y_axis
                                        }
                                    }]
                                },
                                plugins: {
                                    labels: false
                                }
                            }
                        });
                    }
                }
            }
        });
    });
</script>