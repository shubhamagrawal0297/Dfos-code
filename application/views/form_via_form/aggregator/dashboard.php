<?php 
    $this->load->view("layout/header");
?>
<style type="text/css">
    .btn_dash{
        border: 0px;
    }
    .active_btn_section , .active_btn_filter{
        border: 3px solid #000 !important;
    }
</style>
<div class="m-content">
<div class="row">
    <div class="col-md-12 row">
        <div class="col-md-3 mb-2">
            <select class="form-control m-input" id="fvf_main_form_id" name="fvf_main_form_id" >
                <option value="">Select Main Form</option>
                <?php foreach ($main_form_list as $key => $value)  : ?>
                    <option value="<?=$value->fvf_main_form_id;?>" <?=$value->fvf_main_form_id == $fvf_main_form_id ? "selected" : "";?> ><?=$value->form_name;?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-9"></div>
    </div>
</div>
    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__body p-4">
            <div class="row">
                <div class="col-md-12">
                    <div class="m-portlet__body p-0">
                        
                        <div class="row">
                            <div class="col-md-12 row">
                                <?php
                                    foreach($section_btns as $btns){
                                ?>
                                    <div class="col-md-2">
                                        <!-- <?=site_url();?>admin/dashboard/aggregator?section_btn=<?=$btns['key'];?> -->
                                        <a href="javascript:void(0)" class="btn btn-primary btn_dash mb-2 section_btn m-btn m-btn--custom btn-block <?=$section_btn == $btns['key'] ? 'active_btn_section' : '';?>" style="background: <?=$btns['background'];?>" rel="<?=$btns['key'];?>" onclick="$('#loading_ajax').show();"><?=$btns['value'];?></a>
                                    </div>
                                <?php } ?>
                            </div>
                        </div>
                        <hr><br>
                        <div class="row mt-2">
                            <div class="col-md-12 row">
                                <div class="col-md-2">
                                    <select class="form-control m-input" id="filter_type" >
                                        <option value="yearly" <?= $filter_btn == 'yearly' ? 'selected' : '';?> >Yearly</option>
                                        <option value="quaterly" <?= $filter_btn == 'quaterly' ? 'selected' : '';?> >Quaterly</option>
                                        <option value="monthly" <?= $filter_btn == 'monthly' ? 'selected' : '';?> >Monthly</option>
                                    </select>
                                    <!-- <button class="btn btn-primary m-btn m-btn--custom mb-2 btn-block btn_dash filter_btn <?=$filter_btn == 'yearly' ? 'active_btn_filter' : '';?>" rel="yearly" style="background: #369095;">Yearly</button> -->
                                </div>
                                <div class="col-md-2 " style="display: <?=$filter_btn == 'quaterly' ? 'block;' : 'none;';?>;" id="quaterlylist" >
                                    <select class="form-control m-input" id="quaterly_filter">
                                        <option value="">Select Quaterly</option>
                                        <option value="Q1">Q1</option>
                                        <option value="Q2">Q2</option>
                                        <option value="Q3">Q3</option>
                                        <option value="Q4">Q4</option>
                                    </select>
                                </div>
                                <div class="col-md-2 " style="display: <?=$filter_btn == 'monthly' ? 'block;' : 'none;';?>;" id="monthlylist" >
                                    <select class="form-control m-input" id="monthly_filter">
                                        <option value="">Select Monthly</option>
                                        <?php if(!empty($monthlist)) : ?>
                                            <?php foreach ($monthlist as $mkey => $mrow): ?>
                                                <option value="<?=$mrow;?>"><?=$mrow;?></option>
                                            <?php endforeach ?>
                                        <?php endif; ?>
                                    </select>
                                </div>
                                <div class="col-md-2 " style="display: <?=$filter_btn == 'yearly' ? 'none;' : 'block;';?>;" id="yearlist" >
                                    <select class="form-control m-input" id="year_filterid">
                                        <?php foreach($years as $keya => $year):?>
                                            <option value="<?=$keya;?>" <?=$year_filter == $year ? 'selected' : '';?> ><?=$year;?></option>
                                        <?php endforeach;?>
                                    </select>
                                </div>
                                <!-- <div class="col-md-2">
                                    <button class="btn btn-primary m-btn m-btn--custom mb-2 btn-block btn_dash filter_btn <?=$filter_btn == 'monthly' ? 'active_btn_filter' : '';?>" rel="monthly" style="background: #369095;">Monthly</button>
                                </div> -->
                                <div class="col-md-2 mb-2">
                                    <select class="form-control" id="area_ids" style="width:100%;">
                                        <option value="">All</option>
                                        <?php foreach($areas as $area):?>
                                            <option value="<?=$area->area_id;?>"><?=$area->area_name;?></option>
                                        <?php endforeach;?>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <button class="btn btn-primary m-btn m-btn--custom btn-block" id="applyFilter">Apply Filter</button>
                                </div>
                            </div>
                        </div>
                        <hr>
                        <div class="row mt-4">
                            <?php if(in_array($section_btn,['waste'])): ?>
                                <div class="col-lg-6 col-xxl-6 intensity_chart_new_div">
                                    <div class="card card-custom gutter-b">
                                        <div class="card-body">
                                            <div id="intensity_chart_new"></div>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>
                            <div class="col-lg-6 col-xxl-6 intensity_chart_div">
                                <div class="card card-custom gutter-b">
                                    <div class="card-body">
                                        <?php if($section_btn == 'safety'):?>
                                            <select class="form-control col-md-6" id="safety_drp1">
                                                <option value="safety_near_miss">Near miss</option>
                                                <option value="safety_first_aid">First aid</option>
                                                <option value="safety_rwc">RWC</option>
                                                <option value="safety_lta">LTA</option>
                                            </select>
                                        <?php endif;?>
                                        <div id="intensity_chart"></div>
                                    </div>
                                </div>
                            </div>
                            <?php if(!in_array($section_btn,['waste'])):?>
                            <div class="col-lg-6 col-xxl-6">
                                <div class="card card-custom gutter-b split_chart_div">
                                    <div class="card-body">
                                        <?php if($section_btn == 'safety'):?>
                                            <select class="form-control col-md-6" id="safety_drp2">
                                                <option value="safety_trfr">TRFR</option>
                                                <option value="safety_sr">SR</option>
                                                <option value="safety_air">AIR</option>
                                            </select>
                                        <?php endif;?>
                                        <div id="split_chart"></div>
                                    </div>
                                </div>
                            </div>
                            <?php endif;?>
                            <?php if(in_array($section_btn,['ghg'])):?>
                            <div class="col-lg-6 col-xxl-6 intensity2_chart_div mt-4">
                                <div class="card card-custom gutter-b">
                                    <div class="card-body">
                                        <div id="intensity2_chart"></div>
                                    </div>
                                </div>
                            </div>
                            <?php endif;?>
                            <?php if(!in_array($section_btn,['ghg','training','safety'])):?>
                            <div class="col-lg-6 col-xxl-6 distribution_chart_div mt-4">
                                <div class="card card-custom gutter-b">
                                    <div class="card-body">
                                        <select class="form-control col-md-6" id="year_distribution_chart">
                                            <?php foreach($years as $keya => $year):?>
                                            <option value="<?=$keya;?>" <?=$year_filter == $year ? 'selected' : '';?> ><?=$year;?></option>
                                            <?php endforeach;?>
                                        </select>
                                        <div id="distribution_chart"></div>
                                    </div>
                                </div>
                            </div>
                            <?php endif;?>
                            <?php if(in_array($section_btn,['water','energy'])):?>
                            <div class="col-lg-6 col-xxl-6 recycling_chart_div mt-4">
                                <div class="card card-custom gutter-b">
                                    <div class="card-body">
                                        <select class="form-control col-md-6" id="year_recycling_chart">
                                            <?php foreach($years as $keya => $year):?>
                                            <option value="<?=$keya;?>" <?=$year_filter == $year ? 'selected' : '';?> ><?=$year;?></option>
                                            <?php endforeach;?>
                                        </select>
                                        <div id="recycling_chart"></div>
                                    </div>
                                </div>
                            </div>
                            <?php endif;?>
                            <?php if(in_array($section_btn,['energy'])):?>
                            <div class="col-lg-6 col-xxl-6 energy_total_pie_chart_div mt-4">
                                <div class="card card-custom gutter-b">
                                    <div class="card-body">
                                        <select class="form-control col-md-6" id="year_energy_total_pie_chart">
                                            <?php foreach($years as $keya => $year):?>
                                            <option value="<?=$keya;?>" <?=$year_filter == $year ? 'selected' : '';?> ><?=$year;?></option>
                                            <?php endforeach;?>
                                        </select>
                                        <div id="energy_total_pie_chart"></div>
                                    </div>
                                </div>
                            </div>
                            <?php endif;?>
                            <?php if(in_array($section_btn,['ghg'])):?>
                            <div class="col-lg-6 col-xxl-6 intensity_new_chart_div mt-4">
                                <div class="card card-custom gutter-b">
                                    <div class="card-body">
                                       <!--  <select class="form-control col-md-6" id="tag_id">
                                            <option value="ghg_total_co2" <?=($ghg_tag == 'ghg_total_co2' ? 'selected' : '');?> >Total CO2 (MT)</option>
                                            <option value="ghg_total_ch4" <?=($ghg_tag == 'ghg_total_ch4' ? 'selected' : '');?>>Total CH4 (MT)</option>
                                            <option value="ghg_total_nox" <?=($ghg_tag == 'ghg_total_nox' ? 'selected' : '');?>>Total NOX (MT)</option>
                                        </select> -->
                                        <div id="ghg_intensity_co2"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6 col-xxl-6 ghg_intensity_ch4_div mt-4">
                                <div class="card card-custom gutter-b">
                                    <div class="card-body">
                                        <div id="ghg_intensity_ch4"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6 col-xxl-6 ghg_intensity_nox_div mt-4">
                                <div class="card card-custom gutter-b">
                                    <div class="card-body">
                                        <div id="ghg_intensity_nox"></div>
                                    </div>
                                </div>
                            </div>
                            <?php endif;?>
                        </div>
                        <?php if(in_array($section_btn,['water','energy','ghg','waste'])):?>
                        <hr>
                        <div class="row mt-4">
                            <div class="col-lg-12 col-xxl-12 area_intensity_div">
                                <div class="card card-custom gutter-b">
                                    <div class="card-body">
                                        <div class="row col-md-12">
                                            <div class="col-md-2">
                                                <select class="form-control" id="year_drp_intensity" multiple>
                                                    <?php foreach($years as $keya => $year):?>
                                                        <option value="<?=$keya;?>" <?=$year_filter == $year ? 'selected' : '';?>><?=$year;?></option>
                                                    <?php endforeach;?>
                                                </select>
                                            </div>
                                            <div class="col-md-2">
                                                <select class="form-control m-input" id="type_f" >
                                                    <option value="yearly" selected >Yearly</option>
                                                    <option value="quaterly" >Quaterly</option>
                                                    <option value="monthly" >Monthly</option>
                                                </select>
                                            </div>
                                            <div class="col-md-2 " style="display: none;" id="type_q" >
                                                <select class="form-control m-input" id="quater_v" multiple >
                                                    <!-- <option value="">Select Quaterly</option> -->
                                                    <option value="Q1" selected >Q1</option>
                                                    <option value="Q2">Q2</option>
                                                    <option value="Q3">Q3</option>
                                                    <option value="Q4">Q4</option>
                                                </select>
                                            </div>
                                            <div class="col-md-2 " style="display: none;" id="type_m" >
                                                <select class="form-control m-input" id="month_v">
                                                    <!-- <option value="">Select Monthly</option> -->
                                                    <?php if(!empty($monthlist)) : ?>
                                                        <?php foreach ($monthlist as $mkey => $mrow): ?>
                                                            <option value="<?=$mrow;?>" <?=date('M') == $mrow ? 'selected' : '';?> ><?=$mrow;?></option>
                                                        <?php endforeach ?>
                                                    <?php endif; ?>
                                                </select>
                                            </div>
                                            <div class="col-md-3">
                                                <select class="form-control" id="year_drp_parameter" multiple>
                                                    <?php foreach($parameter_tags as $rowp):?>
                                                        <!-- <option value="">Parameter</option> -->
                                                        <option value="<?=$rowp->global_tag_name;?>" <?=(is_array($parameter_selected) && in_array($rowp->global_tag_name,$parameter_selected) ? 'selected' : '');?> ><?=$rowp->fvf_main_field_name;?></option>
                                                        <!-- <?=is_array($parameter_ids) && in_array($parameter->fvf_main_field_id,$parameter_ids) ? 'selected' : '';?> -->
                                                    <?php endforeach;?>
                                                </select>
                                            </div>
                                            <div class="col-md-2">
                                                <select class="form-control" id="areaid" multiple>
                                                     <!-- <option value="">Area All</option> -->
                                                    <?php foreach($areas as $rowa):?>
                                                        <option value="<?=$rowa->area_id;?>" ><?=$rowa->area_name;?></option>
                                                    <?php endforeach;?>
                                                </select>
                                            </div>
                                            <div class="col-md-1 pl-0 pr-0">
                                                <button class="btn btn-primary m-btn m-btn--custom btn-block" id="applyFilterIntensity">Apply</button>
                                            </div>
                                        </div>
                                        <div id="area_intensity_chart"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endif;?>
                        <hr>
                        <div class="row mt-2">
                            <div class="col-md-12 row">
                                <div class="col-md-2 mb-2">
                                    <label>Year</label>
                                    <select class="form-control" id="year_ids" style="width:100%;" multiple>
                                        <?php foreach($years as $year): ?>
                                            <option value="<?=$year;?>" <?=$year_filter == $year ? "selected" : "";?>><?=$year;?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-2 mb-2">
                                    <label>Area</label>
                                    <select class="form-control" id="area_ids_prm" style="width:100%;" multiple >
                                        <option value="">All</option>
                                        <?php foreach($areas as $area):?>
                                            <option value="<?=$area->area_id;?>"><?=$area->area_name;?></option>
                                        <?php endforeach;?>
                                    </select>
                                </div>
                                <div class="col-md-5 mb-2">
                                    <label>Parameter</label>
                                    <select class="form-control" id="parameter_ids" style="width:100%;" multiple>
                                        <?php foreach($parameters as $parameter):?>
                                            <option value="<?=$parameter->fvf_main_field_id;?>" <?=is_array($parameter_ids) && in_array($parameter->fvf_main_field_id,$parameter_ids) ? 'selected' : '';?>><?=$parameter->fvf_main_field_name;?></option>
                                        <?php endforeach;?>
                                    </select>
                                </div>
                                <div class="col-md-2 mt-3">
                                    <button class="btn btn-primary m-btn m-btn--custom btn-block" id="applyFilterPrm">Filter</button>
                                </div>
                            </div>
                        </div>
                        <div class="row mt-4">
                            <div class="col-lg-12 col-xxl-12 area_intensity_div">
                                <div class="card card-custom gutter-b">
                                    <div class="card-body">
                                        <div id="parameter_chart"></div>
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
            
<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<script type="text/javascript" src="<?=site_url();?>assets/externaljscss/apexChart/apexcharts.js"></script>

<script type="text/javascript">
    $("#area_ids").select2();
    $("#year_drp_intensity").select2();
    $("#year_drp_parameter").select2({placeholder:"Select Parameter"});
    $("#fvf_main_form_id").select2({placeholder:"Select Main Form"});
    $("#areaid").select2({placeholder:"Select Area"});
    $("#quater_v").select2();
    $("#year_distribution_chart").select2();
    $("#year_recycling_chart").select2();
    $("#year_energy_total_pie_chart").select2();
    $("#year_ids").select2();
    $("#area_ids_prm").select2();
    $("#parameter_ids").select2();
    $("#area_ids_prm").select2();
    $(".section_btn").on('click',function(e){
        $('.section_btn').removeClass('active_btn_section');
        $(this).toggleClass("active_btn_section");
    });
    $("#fvf_main_form_id").on("change", function(){
        $('#loading_ajax').show();
        var fvf_main_form_id = $(this).find("option:selected").val();
        var section_btn = $(".active_btn_section").attr('rel');
        var url = "<?=site_url('admin/dashboard/aggregator')?>?section_btn="+section_btn+"&fvf_main_form_id="+fvf_main_form_id;
        window.location.href = url;

    });
    $(".section_btn").on("click", function(){
        var section_btn = $(this).attr('rel');
        var fvf_main_form_id = document.getElementById("fvf_main_form_id").value;
        var url = "<?=site_url('admin/dashboard/aggregator')?>?section_btn="+section_btn+"&fvf_main_form_id="+fvf_main_form_id;
        window.location.href = url;
    });

    $(".filter_btn").on('click',function(e){
        $('.filter_btn').removeClass('active_btn_filter');
        $(this).toggleClass("active_btn_filter");
    });
    $("#type_f").on("change", function(e){
        var valtype = $(this).val();
        if(valtype == 'quaterly'){
            $("#type_q").show();
            $("#type_m").hide();
        }else if(valtype == 'monthly'){
            $("#type_m").show();
            $("#type_q").hide();
        }else{
            $("#type_q").hide();
            $("#type_m").hide();
        }
    });
    $("#filter_type").on("change", function (e){
        var typeval = $(this).val();
        if(typeval == 'yearly'){
            $("#yearlist").hide();
            $("#quaterlylist").hide();
            $("#monthlylist").hide();
        }else{
            $("#yearlist").show();
        }

        if(typeval == 'quaterly'){
            $("#quaterlylist").show();
            $("#quaterly_filter").val('');
        }else{
            $("#quaterlylist").hide();
        }

        if(typeval == 'monthly'){
            $("#monthlylist").show();
            $("#monthly_filter").val('');
        }else{
            $("#monthlylist").hide();
        }
    });
    $("#quaterly_filter").on("change", function(){
        var quater = $(this).val();
        if(quater){
            $("#yearlist").hide();
        }else{
            $("#yearlist").show();
        }
    });
    $("#monthly_filter").on("change", function(){
        var monthval = $(this).val();
        if(monthval){
            $("#yearlist").hide();
        }else{
            $("#yearlist").show();
        }
    });
</script>

<script type="text/javascript">

    const primary = '#6993FF';
    var colorArray = ['#FF6633', '#CD00CD', '#809900', '#00B3E6', 
      '#E6B333', '#3366E6', '#999966', '#99FF99', '#B34D4D',
      '#80B300', '#FF33FF', '#E6B3B3', '#6680B3', '#66991A', '#CCFF1A', '#FF1A66', '#E6331A', '#33FFCC',
      '#66994D', '#B366CC', '#4D8000', '#B33300', '#CC80CC', 
      '#66664D', '#991AFF', '#E666FF', '#4DB3FF', '#1AB399',
      '#E666B3', '#33991A', '#CC9999', '#B3B31A', '#00E680', 
      '#4D8066', '#809980', '#E6FF80', '#1AFF33', '#999933',
      '#FF3380', '#CCCC00', '#66E64D', '#4D80CC', '#9900B3', 
      '#E64D66', '#4DB380', '#99E6E6', '#6666FF'];

    var bar_chart = '';
    var pie_chart = '';

    var section_btn = '<?=$section_btn;?>';
    // alert(section_btn);
    $(function() {

        fnBarChart('<?=$parameter_graph_data;?>','parameter_chart');
        if(section_btn == 'water'){
            fnBarChart('<?=$intensity_data;?>','intensity_chart');
            fnBarChart('<?=$split_data;?>','split_chart');
            fnPieChart('<?=$distribution_data;?>','distribution_chart');
            fnPieChart('<?=$recycling_data;?>','recycling_chart');
            fnBarChart('<?=$area_intensity_data;?>','area_intensity_chart');
        }
        if(section_btn == 'energy'){
            fnBarChart('<?=$intensity_data;?>','intensity_chart');
            fnBarChart('<?=$split_data;?>','split_chart');
            fnPieChart('<?=$distribution_data;?>','distribution_chart');
            fnPieChart('<?=$recycling_data;?>','recycling_chart');
            fnBarChart('<?=$area_intensity_data;?>','area_intensity_chart');
            fnPieChart('<?=$energy_totalpie_data;?>','energy_total_pie_chart');
        }
        if(section_btn == 'ghg'){
            fnBarChart('<?=$intensity_data;?>','intensity_chart');
            fnBarChart('<?=$split_data;?>','split_chart');
            fnBarChart('<?=$intensity2_data;?>','intensity2_chart');
            fnBarChart('<?=$area_intensity_data;?>','area_intensity_chart');
            fnBarChart('<?=$ghg_intensity_co2;?>','ghg_intensity_co2');
            fnBarChart('<?=$ghg_intensity_ch4;?>','ghg_intensity_ch4');
            fnBarChart('<?=$ghg_intensity_nox;?>','ghg_intensity_nox');
        }
        if(section_btn == 'waste'){
            fnBarChart('<?=$intensity_data;?>','intensity_chart');
            fnBarChart('<?=$intensity_data_new;?>','intensity_chart_new');
            fnPieChart('<?=$distribution_data;?>','distribution_chart');
            fnBarChart('<?=$area_intensity_data;?>','area_intensity_chart');
        }
        if(section_btn == 'training'){
            fnBarChart('<?=$intensity_data;?>','intensity_chart');
            fnBarChart('<?=$split_data;?>','split_chart');
        }
        if(section_btn == 'safety'){
            fnBarChart('<?=$intensity_data;?>','intensity_chart');
            fnBarChart('<?=$split_data;?>','split_chart');
        }
    });
    
    function fnBarChart(data_ar,htmlid,is_update=null){
        
        var graphdata = JSON.parse(data_ar);
        var series_data = graphdata.count_data ?? [];
        console.log(graphdata);
        var serise_nameY = series_data[2] !== undefined ? series_data[2].name : '';
        // console.log(serise_nameY);
        var labels = graphdata.labels ?? [];
        var title = graphdata.title ?? '';
        var is_stacked = graphdata.is_stacked ?? false;
        var is_multi_yaxis = graphdata.is_multi_yaxis ?? false;
        var graph_type = graphdata.graph_type ?? false;
        
        if(is_update){
            bar_chart.updateOptions({
                series:series_data,
                xaxis: {
                    categories: labels,
                },
                chart: {
                    stacked: is_stacked
                },
                yaxis: [
                    {
                        title: {
                            text: title
                        }
                    },
                    {
                        opposite: true
                    }
                ],
            });
            return;
        }
        
        $('#'+htmlid).empty();

        const apexChart = "#"+htmlid;

        var height = 350;
        if(htmlid == 'parameter_chart'){
            height = 450;
        }

        var options = {
            series: series_data,
            chart: {
                height: height,
                type: graph_type,
                stacked: is_stacked,
                toolbar:{
                    show:false
                },
            },
            plotOptions: {
              bar: {
                horizontal: false,
                columnWidth: '55%',
                endingShape: 'rounded'
              },
            },
            dataLabels: {
                enabled: true
            },
            stroke: {
                width: [4, 4, 4]
            },
            colors: colorArray,
            xaxis: {
                categories: labels,
            },
            yaxis: [
                {
                    seriesName: series_data.length > 0 ? series_data[0].name : "",
                    axisTicks: {
                      show: true
                    },
                    axisBorder: {
                      show: true,
                    },
                    title: {
                      text: title
                    }
                }
            ],
            fill: {
              opacity: 1
            },
            tooltip: {
                fixed: {
                    enabled: true,
                    position: 'topLeft', // topRight, topLeft, bottomRight, bottomLeft
                    offsetY: 30,
                    offsetX: 60
                },
            },
            legend: {
                horizontalAlign: 'left',
                offsetX: 40
            }
        };

        if(is_multi_yaxis){

            options.dataLabels.enabledOnSeries = [2]; // hide datalabel for other series
            
            options.yaxis.push({
                seriesName: series_data.length > 0 ? series_data[0].name : "",
                show: false
            });
            options.yaxis.push({
                opposite: true,
                // seriesName: series_data[2].name,
                // seriesName: series_data.length >= 2 ? series_data[2].name : "",
                seriesName: serise_nameY,
                axisTicks: {
                  show: true
                },
                axisBorder: {
                  show: true,
                },
                title: {
                  text: ""
                }
            });
        }

        bar_chart = new ApexCharts(document.querySelector(apexChart), options);
        bar_chart.render();
    }
    function fnPieChart(data_ar,htmlid,is_update=null){

        var graphdata = JSON.parse(data_ar);
        var series_data = graphdata.count_data ?? [];
        var labels = graphdata.labels ?? [];
        var title = graphdata.title ?? '';
        var colors = graphdata.colors ?? [];

        if(is_update){
            pie_chart.updateOptions({
                series:series_data,
                labels:labels,
                colors:colors,
                title:{
                    text:title
                }
            });
            return;
        }
        
        $('#'+htmlid).empty();
        const apexChart = "#"+htmlid;
        
        var options = {
            series: series_data,
            chart: {
              type: 'donut',
              width: 450,
            },
            labels:labels,
            colors:colors,
            title: {
              text: title
            },
            legend: {
                position: 'bottom'
            },
            responsive: [{
                breakpoint: 480,
                options: {
                    chart: {
                        width: 300
                    },
                    legend: {
                        position: 'bottom'
                    }
                }
            }]
        };

        pie_chart = new ApexCharts(document.querySelector(apexChart), options);
        pie_chart.render();
    }

</script>

<script type="text/javascript">
    $(document).on('click', '#applyFilter', function(e){
        e.preventDefault();
        var area_id = $("#area_ids").val();
        var filter_btn = $("#filter_type").val();
        var year_filter = $("#year_filterid").val();
        var quaterly_filter = $("#quaterly_filter").val();
        var monthly_filter = $("#monthly_filter").val();
        var fvf_main_form_id = $("#fvf_main_form_id").find("option:selected").val();
        var ghg_tag = '';
        var safety_tag = '';
        var safety_tag2 = '';
        if(section_btn == 'safety'){
            var safety_tag = $("#safety_drp1 option:selected").val();
            var safety_tag2 = $("#safety_drp2 option:selected").val();
        }
        if(section_btn == 'ghg'){
            var ghg_tag = $("#tag_id option:selected").val();
        }
        // 
        $.ajax({
            type: 'get',
            url: site_url+"admin/dashboard/aggregator-filter",
            async: true,
            cache: false,
            data : {area_id:area_id,section_btn:section_btn,filter_btn:filter_btn,safety_tag:safety_tag,safety_tag2:safety_tag2,year_filter:year_filter,quaterly_filter:quaterly_filter,monthly_filter:monthly_filter,ghg_tag:ghg_tag,fvf_main_form_id:fvf_main_form_id},
            success: function (data){

                var data_new = JSON.parse(data);
                if(section_btn == 'water'){
                    $('#distribution_chart').empty();
                    $('#recycling_chart').empty();
                    $('#intensity_chart').empty();
                    $('#split_chart').empty();
                    fnBarChart(data_new.intensity_data,'intensity_chart');
                    fnBarChart(data_new.split_data,'split_chart');
                    fnPieChart(data_new.distribution_data,'distribution_chart');
                    fnPieChart(data_new.recycling_data,'recycling_chart');
                }
                if(section_btn == 'energy'){
                    $('#distribution_chart').empty();
                    $('#recycling_chart').empty();
                    $('#energy_total_pie_chart').empty();
                    $('#intensity_chart').empty();
                    $('#split_chart').empty();
                    fnBarChart(data_new.intensity_data,'intensity_chart');
                    fnBarChart(data_new.split_data,'split_chart');
                    fnPieChart(data_new.distribution_data,'distribution_chart');
                    fnPieChart(data_new.recycling_data,'recycling_chart');
                    fnPieChart(data_new.energy_totalpie_data,'energy_total_pie_chart');
                }
                if(section_btn == 'ghg'){
                    $('#intensity_chart').empty();
                    $('#split_chart').empty();
                    $('#ghg_intensity_co2').empty();
                    $('#ghg_intensity_ch4').empty();
                    $('#ghg_intensity_nox').empty();
                    fnBarChart(data_new.intensity_data,'intensity_chart');
                    fnBarChart(data_new.split_data,'split_chart');
                    fnBarChart(data_new.intensity2_data,'intensity2_chart');
                    fnBarChart(data_new.ghg_intensity_co2,'ghg_intensity_co2');
                    fnBarChart(data_new.ghg_intensity_ch4,'ghg_intensity_ch4');
                    fnBarChart(data_new.ghg_intensity_nox,'ghg_intensity_nox');
                }
                if(section_btn == 'waste'){
                    $('#distribution_chart').empty();
                    $('#intensity_chart').empty();
                    fnBarChart(data_new.intensity_data,'intensity_chart');
                    fnBarChart(data_new.intensity_data_new,'intensity_chart_new');
                    fnPieChart(data_new.distribution_data,'distribution_chart');
                }
                if(section_btn == 'training'){
                    $('#intensity_chart').empty();
                    $('#split_chart').empty();
                    fnBarChart(data_new.intensity_data,'intensity_chart');
                    fnBarChart(data_new.split_data,'split_chart');
                }
                if(section_btn == 'safety'){
                    $('#intensity_chart').empty();
                    $('#split_chart').empty();
                    fnBarChart(data_new.intensity_data,'intensity_chart');
                    fnBarChart(data_new.split_data,'split_chart');
                }

            }
        });
    });
    $(document).on('click', '#applyFilterIntensity', function(e){
        e.preventDefault();
        var section_btn = $(".active_btn_section").attr('rel');
        var filter_btn = $(".active_btn_filter").attr('rel');
        var parameterids = $("#year_drp_parameter").val();
        var filter_type = $("#type_f").val();
        var areaid = $("#areaid").val();
        var fvf_main_form_id = $("#fvf_main_form_id").find("option:selected").val();
        var quater_v = $("#quater_v").val();
        if(filter_type == 'quaterly'){
            if(quater_v.length == 0){
                alert('Please Select Quater!');
                return false;
            }
        }
        var month_v = $("#month_v").val();
        var year_filter = $('#year_drp_intensity').val();
        $.ajax({
            type: 'get',
            // url: site_url+"admin/dashboard/aggregator-filter-intensityarea",
            url: site_url+"admin/dashboard/aggregator-filter-intensityarea-new",
            async: true,
            cache: false,
            data : {section_btn:section_btn,filter_btn:filter_btn,year_filter:year_filter,parameterids:parameterids,filter_type:filter_type,quater_v:quater_v,month_v:month_v,area_ids:areaid,fvf_main_form_id:fvf_main_form_id},
            success: function (data){
                var data_new = JSON.parse(data);
                console.log(data_new);
                $('#area_intensity_chart').empty();
                if(section_btn == 'water'){
                    fnBarChart(data_new.area_intensity_data,'area_intensity_chart');
                }
                if(section_btn == 'energy'){
                    fnBarChart(data_new.area_intensity_data,'area_intensity_chart');
                }
                if(section_btn == 'ghg'){
                    fnBarChart(data_new.area_intensity_data,'area_intensity_chart');
                }
                if(section_btn == 'waste'){
                    fnBarChart(data_new.area_intensity_data,'area_intensity_chart');
                }
            }
        });
    });
    $(document).on('change', '#year_distribution_chart', function(e){
        e.preventDefault();
        var section_btn = $(".active_btn_section").attr('rel');
        var filter_btn = $(".active_btn_filter").attr('rel');
        var fvf_main_form_id = $("#fvf_main_form_id").find("option:selected").val();
        var year_filter = $(this).val();
        $.ajax({
            type: 'get',
            url: site_url+"admin/form_via_form/AggregatorController/AggregateDashboardWaterFilter",
            async: true,
            cache: false,
            data : {section_btn:section_btn,filter_btn:filter_btn,year_filter:year_filter,fvf_main_form_id:fvf_main_form_id},
            success: function (data){
                var data_new = JSON.parse(data);
                $('#distribution_chart').empty();
                if(section_btn == 'water'){
                    fnPieChart(data_new.distribution_data,'distribution_chart');
                }
                if(section_btn == 'energy'){
                    fnPieChart(data_new.distribution_data,'distribution_chart');
                }
                if(section_btn == 'ghg'){
                    fnPieChart(data_new.distribution_data,'distribution_chart');
                }
                if(section_btn == 'waste'){
                    fnPieChart(data_new.distribution_data,'distribution_chart');
                }
            }
        });
    });
    $(document).on('change', '#year_recycling_chart', function(e){
        e.preventDefault();
        var section_btn = $(".active_btn_section").attr('rel');
        var filter_btn = $(".active_btn_filter").attr('rel');
        var fvf_main_form_id = $("#fvf_main_form_id").find("option:selected").val();
        var year_filter = $(this).val();
        $.ajax({
            type: 'get',
            url: site_url+"admin/form_via_form/AggregatorController/AggregateRecyclingFilter",
            async: true,
            cache: false,
            data : {section_btn:section_btn,filter_btn:filter_btn,year_filter:year_filter,fvf_main_form_id:fvf_main_form_id},
            success: function (data){
                var data_new = JSON.parse(data);
                $('#recycling_chart').empty();
                if(section_btn == 'water'){
                    fnPieChart(data_new.recycling_data,'recycling_chart');
                }
                if(section_btn == 'energy'){
                    fnPieChart(data_new.recycling_data,'recycling_chart');
                }
            }
        });
    });
    $(document).on('change', '#year_energy_total_pie_chart', function(e){
        e.preventDefault();
        var section_btn = $(".active_btn_section").attr('rel');
        var filter_btn = $(".active_btn_filter").attr('rel');
        var fvf_main_form_id = $("#fvf_main_form_id").find("option:selected").val();
        var year_filter = $(this).val();
        $.ajax({
            type: 'get',
            url: site_url+"admin/form_via_form/AggregatorController/AggregateEnergyTotalPieChart",
            async: true,
            cache: false,
            data : {section_btn:section_btn,filter_btn:filter_btn,year_filter:year_filter,fvf_main_form_id:fvf_main_form_id},
            success: function (data){
                var data_new = JSON.parse(data);
                $('#energy_total_pie_chart').empty();
                if(section_btn == 'energy'){
                    fnPieChart('<?=$energy_totalpie_data;?>','energy_total_pie_chart');
                    fnPieChart(data_new.energy_totalpie_data,'energy_total_pie_chart');
                }
            }
        });
    });
    $(document).on('click', '#applyFilterPrm', function(e){
        e.preventDefault();
        var year_filter = $("#year_ids").val();
        var area_id = $("#area_ids_prm").val();
        var parameter_ids = $("#parameter_ids").val();
        var fvf_main_form_id = $("#fvf_main_form_id").find("option:selected").val();
        $.ajax({
            type: 'get',
            // url: site_url+"admin/dashboard/parameter-chart-filter",
            url: site_url+"admin/dashboard/parameter-chart-filter-new",
            async: true,
            cache: false,
            data : {year_filter:year_filter,area_id:area_id,parameter_ids:parameter_ids,fvf_main_form_id:fvf_main_form_id},
            success: function (data){
                var data_new = JSON.parse(data);
                $('#parameter_chart').empty();
                fnBarChart(data_new.parameter_graph_data,'parameter_chart');
            }
        });
    });

    $(document).on('change', '#tag_id', function(e){
        e.preventDefault();
        var ghg_tag = $(this).val();
        var area_id = $("#area_ids").val();
        var section_btn = $(".active_btn_section").attr('rel');
        var filter_btn = $("#filter_type").val();
        var year_filter = $("#year_filterid").val();
        var quaterly_filter = $("#quaterly_filter").val();
        var monthly_filter = $("#monthly_filter").val();
        var fvf_main_form_id = $("#fvf_main_form_id").find("option:selected").val();
        $.ajax({
            type: 'get',
            url: site_url+"admin/form_via_form/AggregatorController/ghg_filter",
            async: true,
            cache: false,
            data : {area_id:area_id,section_btn:section_btn,filter_btn:filter_btn,year_filter:year_filter,quaterly_filter:quaterly_filter,monthly_filter:monthly_filter,ghg_tag:ghg_tag,fvf_main_form_id:fvf_main_form_id},
            success: function (data){
                var data_new = JSON.parse(data);
                $('#ghg_intensity_co2').empty();
                fnBarChart(data_new.intensity_new_data,'ghg_intensity_co2');
            }
        });
    });
</script>