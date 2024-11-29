<?php $this->load->view("layout/header");?>
<!-- END: Left Aside -->
<!-- BEGIN: Subheader -->
<!-- <div class="m-subheader ">
    <div class="d-flex align-items-center">
        <div class="mr-auto">
            <h3 class="m-subheader__title m-subheader__title--separator">
                Dashboard
            </h3>
        </div>
    </div>
</div> -->

<div class="m-content">

    <div class="row">
        <div class="col-lg-12">
            <div class="m-portlet m-portlet--tab">
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title">
                            <span class="m-portlet__head-icon m--hide">
                                <i class="la la-gear"></i>
                            </span>
                            <h3 class="m-portlet__head-text">Filter Section</h3>
                        </div>
                    </div>
                </div>
                <?php
                $current_date = date("m/d/Y");
                $firstdate = date('m/01/Y', strtotime($current_date));
                ?>
                <div style="margin: 10px;display: flex;" class="col-md-12">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Checksheet</label>
                            <select class="form-control m-select2" id="checksheetList">
                                <?php
                                    foreach ($checksheet_list as $key => $value) {
                                ?>
                                    <option value="<?=$value->checksheet_id;?>"><?=$value->checksheet_name;?></option>
                                <?php 
                                    }
                                ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>From Date</label>
                            <input class="form-control form-control-inline date-picker" size="16" type="text" name="fromDate_t" placeholder="Date" value="<?=$firstdate;?>" required="required" value="" />
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>To Date</label>
                            <input class="form-control form-control-inline date-picker" size="16" type="text" name="toDate_t" placeholder="Date" value="<?=$current_date;?>" required="required" value="" />
                        </div>
                    </div>
                </div>
                <div style="margin: 10px;display: flex;padding-bottom: 10px;" class="col-md-12">
                    <div class="col-md-12">
                        <button class="btn default filterApplyButton" style="background: #28A8D2;color: #fff;font-size: 15px;">Apply</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="m-portlet m-portlet--tab">
                <div class="m-portlet__head" style="background-color:#039;">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title">
                            <span class="m-portlet__head-icon m--hide">
                                <i class="la la-gear"></i>
                            </span>
                            <h3 class="m-portlet__head-text" style=" color:#fff;">Alarming Checkpoints</h3>
                        </div>
                    </div>
                </div>
                <div class="AlarmingCheckpoints_container">
                    <canvas id="AlarmingCheckpoints" height="300"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__head">
                <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <span class="m-portlet__head-icon m--hide">
                        <i class="la la-gear"></i>
                    </span>
                    <h3 class="m-portlet__head-text">
                        Seasonal Alarming Checkpoints
                    </h3>
                </div>
            </div>
        </div>
        <div class="m-portlet__body">
            <div class="m-form m-form--label-align-right m--margin-top-20 m--margin-bottom-30">
                <div class="row align-items-center">
                    <div class="col-xl-8 order-2 order-xl-1">
                        <div class="form-group m-form__group row align-items-center">
                            <div class="col-md-4">
                                <div class="m-input-icon m-input-icon--left">
                                    <input type="text" class="form-control m-input m-input--solid" placeholder="Search..." id="generalSearch">
                                    <span class="m-input-icon__icon m-input-icon__icon--left">
                                        <span>
                                            <i class="la la-search"></i>
                                        </span>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="FilterDiv">
                <table class="m-datatable" id="html_table" width="100%">
                    <thead>
                        <tr>
                            <th>
                                Question Name
                            </th>
                            <th title="Field #2">
                                Total Audit
                            </th>
                            <th title="Field #2">
                                Total NotOk
                            </th>
                            <th title="Field #4">
                                Percentage
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            
                            foreach ($alarming_checkpoints_all as $key => $value) {
                        ?>
                        <tr>
                            <td>
                                <?=$value->question_name;?>
                            </td>
                            <td>
                                <?=$value->total_question;?>
                            </td>
                            <td>
                                <?=$value->notok_question;?>
                            </td>
                            <td>
                                <?=$value->percentage;?>
                            </td>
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
            
<?php $this->load->view("layout/footer");?>

<script src="<?=site_url();?>assets/demo/demo3/custom/components/datatables/base/html-table.js" type="text/javascript"></script>

<script type="text/javascript" src="<?=site_url();?>assets/chart-js/Chart.bundle.min.js"></script>

<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/bootstrap-datepicker.js" type="text/javascript"></script>
<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>
<script type="text/javascript">
    $('#checksheetList').select2({
        placeholder:"Select CheckSheet"
    });  
    $(".date-picker").datepicker({
        todayHighlight: true,
    });
</script>

<script type="text/javascript">

    var alarming_checkpoints = '<?=$alarming_checkpoints;?>';
    AlarmingCheckpointsChart(alarming_checkpoints);

    function AlarmingCheckpointsChart(data_preference)
    {
        jsonData = $.parseJSON(data_preference);
                
        var barPercentage = 0.4;
        if(jsonData.length < 2){
            var barPercentage = 0.1;
        }

        var labels = [];
        var notokaudit_percentage = [];

        for (var i = 0; i < jsonData.length; i++) 
        {
            labels[i] = jsonData[i].question_name;
            notokaudit_percentage[i] = jsonData[i].percentage;           
        }
        
        $('#AlarmingCheckpoints').remove(); // this is my <canvas> element
        $('.AlarmingCheckpoints_container').append('<canvas id="AlarmingCheckpoints" width="400" height="500"><canvas>');
        var ctx = document.getElementById("AlarmingCheckpoints").getContext("2d");
        var myChart = new Chart(ctx, {
            type: 'bar',
            scaleOverride : true,
            scaleSteps : 10,
            scaleStepWidth : 50,
            scaleStartValue : 0,
            labelLength: 15,
            multiTooltipTemplate: "<%= datasetLabel %> - <%= value %>",
            data: {
                labels: labels,
                datasets: [{
                    label: 'Alarming Checkpoints',
                    backgroundColor:
                        'rgba(48, 172, 215)',
                    borderColor:'rgba(48, 172, 215)',
                    data: notokaudit_percentage,
                }]
            },
            options: {
                scales: {
                    yAxes: [{
                        ticks: {
                            beginAtZero:true,
                            //stepSize: 1
                        },
                        scaleLabel: {
                            display: true,
                            labelString: 'Percentage Of NotOk'
                        },
                        gridLines: {//remove grid line on chart background
                            display:false
                        },
                    },],
                   xAxes: [{
                        ticks: {
                            callback: function(label) {
                                if (label.length > 35) {
                                    return splitInto(label, 35);
                                }else{
                                    return label;
                                }              
                            },
                            autoSkip: false,
                            maxTicksLimit: 27,
                        },
                        barPercentage: barPercentage,
                        gridLines: {//remove grid line on chart background
                            display:false
                        },
                        labelMaxWidth: 20

                    }]
                },
                "animation": {
                    "duration": 1,
                    "onComplete": function () {
                        var chartInstance = this.chart,
                        ctx = chartInstance.ctx;

                        var fontColor = "white";
                        
                        ctx.font = Chart.helpers.fontString(Chart.defaults.global.defaultFontSize, Chart.defaults.global.defaultFontStyle, Chart.defaults.global.defaultFontFamily);
                        ctx.textAlign = 'center';
                        ctx.textBaseline = 'top';
                        ctx.fillStyle = fontColor;

                        this.data.datasets.forEach(function (dataset, i) {
                            var meta = chartInstance.controller.getDatasetMeta(i);
                            meta.data.forEach(function (bar, index) {
                                var data = dataset.data[index];                            
                                ctx.fillText(data, bar._model.x, bar._model.y -0);
                            });
                        });
                    },
                },
                responsive: true,
                maintainAspectRatio: false,
                legend:{
                    display:true,   // Suppress interactive legend
                }
            }
        });
    }

    function splitInto(str, len) {
        var regex = new RegExp('.{' + len + '}|.{1,' + Number(len-1) + '}', 'g');
        return str.match(regex );
    }

    /*$('#monthList').on('change', function (e) {
        
        var month = $(this).val();
        var checksheet_id = $("#checksheetList option:selected").val();

        $.ajax({
            type: 'post',
            url: site_url+"admin/alarms/ai/AIController/alarmingCheckpointsNotoKFilter",
            data: {month:month,checksheet_id:checksheet_id,type:"alarming_checkpoints"},
            success: function (data) {
                AlarmingCheckpointsChart(data);
            }
        });
    });

    $('#checksheetList').on('change', function (e) {
        
        var checksheet_id = $(this).val();
        var month = $("#monthList option:selected").val();

        $.ajax({
            type: 'post',
            url: site_url+"admin/alarms/ai/AIController/alarmingCheckpointsNotoKFilter",
            data: {month:month,checksheet_id:checksheet_id,type:"alarming_checkpoints"},
            success: function (data) {
                AlarmingCheckpointsChart(data);
            }
        });
    });*/

</script>

<script type="text/javascript">

    $('.filterApplyButton').on('click',function(e){

        e.preventDefault();

        var fromDate = jQuery('input[name=fromDate_t').val();
        var toDate = jQuery('input[name=toDate_t]').val();
        var checksheet_id = $("#checksheetList option:selected").val();

        if(fromDate !='' && toDate !='' && checksheet_id !='')
        {
            $.ajax({
                type: 'GET',
                url: site_url+"admin/alarms/ai/AIController/alarmingCheckpointsNotoKFilter",
                data : {fromDate:fromDate,toDate:toDate,checksheet_id:checksheet_id},
                success: function (data)
                {
                    AlarmingCheckpointsChart(data);
                    $(".FilterDiv").html(jsonData.data_table);
                }
            });

            $.ajax({
                type: 'GET',
                url: site_url+"admin/alarms/ai/AIController/alarmingCheckpointsNotoKFilterTable",
                data : {fromDate:fromDate,toDate:toDate,checksheet_id:checksheet_id},
                success: function (data)
                {
                    $(".FilterDiv").html(data);
                }
            });
        }
        else{
            alert("Please Select Date");
        }
    });    
</script>