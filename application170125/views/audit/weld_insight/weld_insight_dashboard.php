<?php $this->load->view("layout/header");?>
<link rel="stylesheet" href="<?=site_url()?>assets/externaljscss/percircle/percircle.css">
<style type="text/css">
    div.m-content{
        padding-left: 24px !important;
        padding-top: 12px !important;
    }
    
    span#datetimeView {
        border: 1px solid #00a963;
        padding: 7px 8px;
        background-color: #00a963;
        color: #fff;
        border-radius: 4px;
        box-shadow: 2px 2px 4px 1px #b8b8b8;
    }
</style>
<div class="row">
    <div class="row col-md-12 m-section__content mt-4 pl-4 ml-4">
        <!-- <div class="col-md-10"> -->
            <!-- admin/dashboard/iot?resource_id=2090&view_type=dashboard -->
        <?php if(!empty($dashboard_list)) : $margin_left = "0"; ?>
        <?php foreach ($dashboard_list as $dkey => $drow) {
            if($drow->dashboard_id == '1'){
                $dashboard_url = site_url('admin/weld/insight/dashobard');
            }else{
        	   $url_data = $this->Sitefunction->getIdWiseData("tbl_weld_dashboard","id",$drow->dashboard_id);
        	   $dashboard_url = !empty($url_data) && !empty($url_data->dashboard_url) ? site_url().$url_data->dashboard_url : 'javascript:void(0)'; 
            }
            ?>
        	<a href="<?=$dashboard_url;?>" rel="<?=$drow->id;?>" style="border-color: <?=$drow->bg_color;?>; background-color:<?=$drow->bg_color;?>;margin-left: <?=$margin_left;?>" class="btn btn-success block_button" data-id="<?=$drow->dashboard_id;?>" ><?=$drow->dashboard_title;?></a>

        <?php $margin_left = "12px;"; } ?>
        <?php endif; ?>
    </div>
</div>
<div class="m-content" style="display: <?=!empty($dashboard_list) ? 'block;' : 'none;';?>" >
    <div class="row">
        <div class="col-md-12">
            <div class="m-portlet m-portlet--tab">
                <div class="m-portlet__head row " style="display:inline-flex;" >
                    <div class="col-md-5">
                        <div class="m-portlet__head-caption">
                            <div class="m-portlet__head-title mt-4" style="width:100%;">
                                <span class="m-portlet__head-icon m--hide"><i class="la la-gear"></i></span>
                                <h3 class="m-portlet__head-text"><?=!empty($active_dashboard) ? $active_dashboard->dashboard_title : '';?></h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2 text-right pt-4">
                        <select class="form-control m-input" id="module_id" >
                            <option value="">Select Module</option>
                            <?php if(!empty($module_list)) : ?>
                                <?php foreach ($module_list as $mkey => $mvalue) : ?>
                                    <option value="<?=$mvalue->module_id;?>" <?=$module_id == $mvalue->module_id ? 'selected' : '';?> ><?=$mvalue->module_name;?></option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                    <div class="col-md-2 text-right pt-4">
                        <input class="form-control form-control-inline" size="16" type="text" id="datepicker_fromdate" name="fromdate" value="<?=$fromdate;?>" placeholder="From Date" />
                    </div>
                    <div class="col-md-2 text-right pt-4">
                        <select class="form-control m-input" id="filter_type" >
                            <option value="machine">Machine Wise</option>
                            <option value="hours">Hours Wise</option>
                        </select>
                    </div>
                    <div class="col-md-1 text-right pt-4">
                        <input type="button" class="btn btn-default applyFilter" value="Apply" name="apply">
                    </div>
                    <!-- <div class="col-md-2 text-right pt-4"> -->
                        <!-- <span id="datetimeView" class="mt-4" style="background-color:#04d77f; border: 1px solid #04d77f;"><i class="fa fa-calendar" aria-hidden="true"></i> <?=CURRENT_DATETIME;?></span> -->
                    <!-- </div> -->
                </div>
                <div class="m-portlet__body  m-portlet__body--no-padding">
                    <div class="row m-row--no-padding ">
                        <div class="col-md-6 p-2 text-center">
                            <div class="m-portlet graph_box" style="margin-top: 5px;">
                                <div class="m-portlet__head">
                                    <div class="m-portlet__head-caption">
                                        <div class="m-portlet__head-title">
                                            <h3 class="m-portlet__head-text">
                                                Energy Consumption [KWH]
                                            </h3>
                                        </div>
                                    </div>
                                    <div class="m-portlet__head-tools">
                                    </div>
                                </div>
                                <div class="m-portlet__body">
                                    <div class="energy_box">
                                        <canvas id="energy_consumption_chart" width="600" height="300"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 p-2 text-center">
                            <div class="m-portlet graph_box" style="margin-top: 5px;">
                                <div class="m-portlet__head">
                                    <div class="m-portlet__head-caption">
                                        <div class="m-portlet__head-title">
                                            <h3 class="m-portlet__head-text">
                                                Wire Consumption [Kg]
                                            </h3>
                                        </div>
                                    </div>
                                    <div class="m-portlet__head-tools">
                                    </div>
                                </div>
                                <div class="m-portlet__body">
                                    <div class="wire_box">
                                        <canvas id="wire_consumption_chart" width="600" height="300"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="editModalData" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
           <!--  <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">
                    Hourly Uptime Reason
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">
                        &times;
                    </span>
                </button>
            </div>
            <div class="modal-body">
                <div class="rejection_div">
                    
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    Close
                </button>
            </div> -->
        </div>
    </div>
</div>
<?php $this->load->view("layout/footer");?>
<script src="<?=site_url();?>assets/externaljscss/chart/chart.js"></script>
<script src="<?=site_url();?>assets/externaljscss/chart/gauge.min.js"></script>
<script src="<?=site_url();?>assets/externaljscss/chart/chartjs-plugin-labels.js"></script>
<!-- <script src="<?=site_url()?>assets/externaljscss/percircle/percircle.js"></script> -->
<script type="text/javascript">
    $('#datepicker_fromdate').datepicker();

    $(document).ready(function(){
        dashboard_filter();
    });

    $(".applyFilter").on("click", function (){
        dashboard_filter();
    });
    function randomColorNew(indexitem = 0) {
        const listof_color = ["#FF7400","#85C1E9","#7DCEA0","#F8C471","#808B96","#1E8449","#9A7D0A","#FFEE58","#80DEEA","#0000CC","#CCCC99","#00838F","#CC0099","#6A1B9A","#5499C7","#80B3FF"];
        return listof_color[indexitem];
    }

    function dashboard_filter(){
        var module_id = $("#module_id").find("option:selected").val();
        var filter_type = $("#filter_type").find("option:selected").val();
        var fromdate = $("input[name=fromdate]").val();
        $("canvas#energy_consumption_chart").remove();
        $("canvas#wire_consumption_chart").remove();
        $.ajax({
            url:site_url+"admin/weld_insight/WeldInsightController/dailyAnalysisFilter",
            type:"get",
            data:{module_id:module_id,filter_type:filter_type,fromdate:fromdate},
            success:function(data){
                if(data != false){
                    var jdata = $.parseJSON(data);
                    $("div.energy_box").append('<canvas id="energy_consumption_chart" width="600px" height="300px"></canvas>');
                    $("div.wire_box").append('<canvas id="wire_consumption_chart" width="600px" height="300px"></canvas>');
                    if(filter_type == 'machine')
                    {
                        var location_name = [];
                        var energy_total = [];
                        var wire_total = [];
                        var dataset_arr = [];
                        var dataset_arr2 = [];
                        for (var i in jdata) {
                            location_name.push(jdata[i].location_name);
                            energy_total.push(jdata[i].energy_total);
                            wire_total.push(jdata[i].wire_total);
                        }
                        var background_color = randomColorNew(1);
                        
                        var data_obj = {
                            label : 'Energy Consumption',
                            backgroundColor: background_color,
                            borderColor: background_color,
                            borderWidth: 1,
                            data : energy_total,
                            fill: false
                        };
                        dataset_arr.push(data_obj);
                        var background_color = randomColorNew(2);
                        var data_obj = {
                            label : 'Wire Consumption',
                            backgroundColor: background_color,
                            borderColor: background_color,
                            borderWidth: 1,
                            data : wire_total,
                            fill: false
                        };
                        dataset_arr2.push(data_obj);
                        new Chart(document.getElementById("energy_consumption_chart"), {
                            type: 'bar',
                            data: {
                              labels: location_name,
                              datasets: dataset_arr
                            },
                            options: {
                                plugins: { labels: false },
                                legend: { display: false },
                                title: {
                                    display: false,
                                    text: 'Hira Graph'
                                },
                                responsive: true,
                            }
                        });

                        new Chart(document.getElementById("wire_consumption_chart"), {
                            type: 'bar',
                            data: {
                              labels: location_name,
                              datasets: dataset_arr2
                            },
                            options: {
                                plugins: { labels: false },
                                legend: { display: false },
                                title: {
                                    display: false,
                                    text: 'Hira Graph'
                                },
                                responsive: true,
                            }
                        });
                    }else{
                        var graph_data = jdata.graph_data;
                        var machine_list = jdata.machine_list;
                        var hour = [];
                        var energy_total = [];
                        var wire_total = [];
                        var dataset_arr = [];
                        var dataset_arr2 = [];
                        for (var i in graph_data) {
                            hour.push(graph_data[i].hour);
                        }
                        $.each(machine_list, function(key,val) {
                            var location_name = val.location_name;
                            var data_obj_energy = val.energy_array;
                            var wire_array = val.wire_array;
                            var background_color = randomColorNew(key);
                            var data_obj = {
                                label : location_name,
                                backgroundColor: background_color,
                                borderColor: background_color,
                                borderWidth: 1,
                                data : data_obj_energy,
                                fill: false
                            };
                            dataset_arr.push(data_obj);

                            var data_objnew = {
                                label : location_name,
                                backgroundColor: background_color,
                                borderColor: background_color,
                                borderWidth: 1,
                                data : wire_array,
                                fill: false
                            };
                            dataset_arr2.push(data_objnew);
                        });
                       
                        new Chart(document.getElementById("energy_consumption_chart"), {
                            type: 'bar',
                            data: {
                              labels: hour,
                              datasets: dataset_arr
                            },
                            options: {
                                legend: { display: false },
                                title: {
                                    display: false,
                                    text: 'Hira Graph'
                                },
                                responsive: true,
                                scales: {
                                    x: {
                                        stacked: true,
                                    },
                                    y: {
                                        stacked: true
                                    }
                                }
                            }
                        });
                        new Chart(document.getElementById("wire_consumption_chart"), {
                            type: 'bar',
                            data: {
                              labels: hour,
                              datasets: dataset_arr2
                            },
                            options: {
                                legend: { display: false },
                                title: {
                                    display: false,
                                    text: 'Hira Graph'
                                },
                                responsive: true,
                                scales: {
                                    x: {
                                        stacked: true,
                                    },
                                    y: {
                                        stacked: true
                                    }
                                }
                            }
                        });
                    }
                }
            }
        });
    }
</script>

<script type="text/javascript">
    $("#resource_id").on("change", function(){
        var resource_id = $(this).val();
        if(resource_id){
            var url = site_url+"admin/dashboard/things_connect/shop/dashboard?module_id="+"<?=$module_id;?>"+"&resource_id="+resource_id;
            window.location.replace(url);
        }
    });
    $(document).ready(function(){
        $(".block_button").on("click", function (){
            var id = $(this).attr('rel');
            var dashboard_id = $(this).data('id');
            var audit_module_id = "<?=$audit_module_id;?>";
            var module_id = "<?=$module_id;?>";
            var resource_id = $("#resource_id").find("option:selected").val();
            // if(dashboard_id == 5){
            //     var url = site_url+"admin/dashboard/iot?resource_id="+resource_id+"&view_type=dashboard&module_id="+audit_module_id;
            //     window.open(url, '_blank');
            // }
            // if(dashboard_id == 4){
            //     var url = site_url+"admin/dashboard/things_connect?module_id="+module_id+"&dashboard=performance";
            //     window.open(url,'_self');
            // }
            // if(dashboard_id == 1){
            //     var url = site_url+"admin/dashboard/things_connect/shop/dashboard?module_id="+module_id;
            //     window.open(url,'_self');
            // }
        });
       
    });
</script>