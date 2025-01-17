<?php $this->load->view("layout/header");?>
<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID']; 
$dylabels = $this->Sitefunction->getDynamicLables();
?>

<style type="text/css">
    .sticky-col {
      position: sticky;
      position: -webkit-sticky;
      background-color: white;
    }

    .first-col {
      width: 200px;
      min-width: 200px;
      max-width: 200px;
      left: 0px;
    }
</style>
<div class="m-content">
    
    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <span class="m-portlet__head-icon m--hide">
                        <i class="la la-gear"></i>
                    </span>
                    <h3 class="m-portlet__head-text">
                        Temperature Report
                    </h3>
                </div>
            </div>
        </div>
        <div class="m-portlet__body">
            <div class="filter_area col-md-4">
                <div class="form-group m-form__group">
                    <label for="example-email-input" class="form-label">
                        Date
                    </label>
                    <input type="text" id="date_filter" class="form-control" placeholder="<?=date("m/d/Y");?>">
                </div>
            </div>
            <div id="TableData">
                <div class="form-group">
                    <span class="btn btn-blueButton resetFilter">Reset</span>
                </div>
                <table class="table table-striped table-bordered table-hover" id="html_table" width="100%">
                    <thead>
                        <tr>
                            <th class="sticky-col first-col" style="min-width: 200px;">
                                Name
                            </th>
                            <th>
                                <?=$dylabels->area_label;?>
                            </th>
                            <th>
                                <?=$dylabels->resource_label;?>
                            </th>
                            <?php
                                $h = 0;
                                while ($h < 24) {
                                    $key = date('H:i', strtotime(date('Y-m-d') . ' + ' . $h . ' hours'));
                                    $value = date('h:i A', strtotime(date('Y-m-d') . ' + ' . $h . ' hours'));
                                    $formatter[$key] = $value;
                                    $second_value = explode(":", $key);
                                    $value_display = $key." - ".$second_value[0].":59";
                                    echo "<th style='background: grey !important;border-right: 1px solid white;min-width:100px;'>".$value_display."</th>";
                                    $h++;
                                }
                            ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            if(isset($mpm_assets_list) && $mpm_assets_list !=''){
                                foreach ($mpm_assets_list as $key => $value) {
                        ?>
                        <tr>
                            <td class="sticky-col first-col">
                                <?=$value->firstname." ".$value->lastname;?>
                            </td>
                            <td>
                                <?=$value->department_name;?>
                            </td>
                            <td>
                                <?=$value->location_name;?>
                            </td>
                            <?php
                                $h = 0;
                                while ($h < 24) {
                                    $hour = date('H', strtotime(date('Y-m-d') . ' + ' . $h . ' hours'));
                                    $array_arg = array("mpm_asset_id"=>$value->mpm_asset_id,"hour"=>$hour,"date"=>$current_date);
                                    $temp_data = $this->MpmModel->getCurrentTemperature($array_arg);
                                    if($temp_data){
                                        echo "<td>".$temp_data->temperature."</td>";
                                    }else{
                                        echo "<td></td>";
                                    }
                                    $h++;
                                }
                            ?>
                        </tr>
                        <?php
                                }
                            }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>

<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/bootstrap-datepicker.js" type="text/javascript"></script>

<script type="text/javascript">
    $('#date_filter').datepicker({
        autoclose: true,
    });
    $('#date_filter').datepicker().on('changeDate', function(ev){
        temperatureReportFilter();
    });
</script>
<script type="text/javascript">
    function temperatureReportFilter()
    {
        var date = $("#date_filter").val();
        $.ajax({
            type:'get',
            url:site_url+'/admin/manpower/ManPowerManagementController/mpmAssetsTemperatureDatabaseFilter',
            data:{date:date},
            success:function(data) {
                $("#html_table > tbody").html(data);
            }
        });
    }
</script>
<script type="text/javascript">
    var oTable = $('#html_table').dataTable({
        stateSave: true,
        order: [],
        dom: 'lBfrtip',
        "scrollX": true,
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}  //'excel'
        ],
    }); 
    $(document).on('click', '.resetFilter', function(){
        $('#html_table').DataTable().destroy();

        $("#html_table").DataTable({
            stateSave: true,
            order: [],
            dom: 'lBfrtip',
            "scrollX": true,
            buttons: [
                {extend: 'excel', text: 'Export to Excel'}  //'excel'
            ],
        });
    });
</script>