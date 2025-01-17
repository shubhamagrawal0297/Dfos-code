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

    button.dt-button.buttons-excel.buttons-html5 {
        margin-top: 20px;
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
                        Consolidate Attendance Report
                    </h3>
                </div>
            </div>
        </div>
        <div class="m-portlet__body">
            <?php if($this->session->flashdata('error_csv')){  ?>
                <div class="alert-danger" style="margin-top: 15px; padding: 5px;text-align:center;">
            <?php echo $this->session->flashdata('error_csv'); ?>
                </div> 
            <?php } ?>
            <div class="col-md-12 row">
                <div class="col-md-3">
                    <div class="form-group m-form__group">
                        <label for="example-email-input" class="form-label">
                            Attendance Date<span id="alert">*</span>
                        </label>
                        <input type="text" id="fromdate" class="form-control" value="<?= date('d/m/Y');?>">
                    </div>
                </div>

               <!--  <div class="col-md-3">
                    <div class="form-group m-form__group">
                        <label for="example-email-input" class="form-label">
                            Shift<span id="alert">*</span>
                        </label>
                        <select class="form-control" id="mpm_asset_shift_id" required>
                            <?php
                                foreach ($shift_list as $key => $values) {?>
                                <option value="<?=$values->shift_id;?>"><?=$values->shift_name?></option><?php 
                            }
                            ?>
                        </select>
                    </div>
                </div> -->
                
                <div class="col-md-3">
                    <button type="button" id="ApplyBtn" class="btn btn-primary" style="margin-top: 2em;">Apply</button>
                    <a href="" id="ResetBtn" class="btn btn-primary" style="margin-top: 2em;">Reset</a>
                </div>
            </div>
            <div id="TableData">
                <div class="form-group">
                    <span class="btn btn-blueButton resetFilter">Reset</span>
                </div>
                <table class="table table-striped table-bordered table-hover" id="html_table" width="100%">
                    <thead>
                        <tr>
                            <th><?=$dylabels->resource_label;?></th>
                            <th>Shift</th>
                            <th>Total Deployed Manpower</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            if(isset($locations) && $locations !=''){
                                foreach ($locations as $key => $row) {
                            ?>
                            <tr>
                                <td><?=(!empty($row->location_name) ? $row->location_name : "");?></td>
                                <td><?=(!empty($row->shift_name) ? $row->shift_name : "");?></td>
                                <td>
                                    <?=(!empty($row->user_count) && $row->user_count > 0 ? $row->user_count : "0");?>
                                </td>
                               
                            </tr>
                        <?php } } ?>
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
    $('#fromdate').datepicker({
        autoclose: true,
        format: 'dd/mm/yyyy',
    });
</script>
<script type="text/javascript">
    function consolidateAttendanceFilter()
    {
        var fromdate = $("#fromdate").val();
        var formatedDate = moment(fromdate, 'DD/MM/YYYY').format("YYYY-MM-DD");
        var shift = $('#mpm_asset_shift_id').val();
        if(fromdate){
            $.ajax({
                type:'get',
                url:site_url+'admin/manpower/ManPowerManagementController/mpmAssetsConsolidateAttendanceFilter',
                data:{fromdate:formatedDate, shift:shift},
                success:function(data) {
                    $("#TableData").html(data);
                }
            });
        }
    }
    $("#ApplyBtn").on("click",function(e){
        e.preventDefault();
        consolidateAttendanceFilter();
    });
</script>
<script type="text/javascript">
    var oTable = $('#html_table').dataTable({
        "paging":   false,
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
            "paging":   false,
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

