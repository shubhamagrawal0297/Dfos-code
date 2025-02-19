<?php
$this->load->view("layout/header");
?>
<style type="text/css">
    .buttons-excel {
        margin-left: 10px;
    }

    th {
        text-transform: uppercase;
    }

    .control_icons {
        cursor: pointer;
    }

    
    /* CSS to make the header sticky and scrollable */
    .dataTables_wrapper {
        position: relative;
    }
    .dataTables_scroll {
        position: relative;
        overflow: auto;
    }
    .dataTables_scrollHead {
        /* position: sticky; */
        position: static!important; 
        top: 0;
        z-index: 9999;
        /* background-color: white;  */
    }
    .dataTables_scrollBody {
        overflow: auto;
        /* height: 450px; */
    }

    .dataTable > thead{
        background: rgb(17, 28, 49) !important;
        color: white;
    }
    
    @media (min-width: 768px) {
        .custom-row > .custom-col {
            flex: 0 0 20%; /* Each column takes 20% of the row */
            max-width: 20%;
        }
    }

    .btn-twins{
        width: 100%;
        box-shadow: 1px 1px 5px 1px grey !important;
    }
    .btn-div{
        width: 15%;
        margin-right: 10px;
    }
    .btn-twin-header{
        display: flex;
    }
    @media only screen and (max-width: 600px) {
        .btn-twin-header {
            display: block;
        }
        .btn-div{
            width: 100%;
            margin-bottom: 10px;
        }
    }
</style>
<div class="m-content">

    <div class="row mb-3">
        <div class="col-md-12 btn-twin-header">
            <div class="btn-div">
                <a href="<?=site_url('admin/things/connect/manpower-planning');?>" class="btn btn-twins <?=$active_btn == 'planning' ? 'btn-success': 'btn-default';?> ">Manpower Planning</a>
            </div>
            <div class="btn-div">
                <a href="<?=site_url();?>admin/things/connect/manpower-planning-report" class="btn  btn-twins <?=$active_btn == 'report' ? 'btn-success': 'btn-default';?>">Planning Report</a>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-12">
            <div class="m-portlet m-portlet--tab">
				<?php $this->load->view("layout/flash_messages"); ?>
				<div class="m-portlet__body">
                    <div class="datefilter row">
                        <div class="col-md-9"></div>
                        <div class="col-md-2">
                            <!-- <label>Date</label> -->
                            <div class='input-group date' id='datefilter'>
                                <input type='text' class="form-control m-input" name="formdate" id="formdate" value="<?=date('Y-m-d');?>" readonly  placeholder="MM/DD/YYYY"/>
                                <span class="input-group-addon">
                                    <i class="la la-calendar"></i>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-1 text-right">
                            <button class="btn btn-blueButton" id="btnFilter">Apply</button>
                        </div>
                    </div>
                    <input type="hidden" name="shift_id" id="shift_id" value="<?=$current_shift->shift_id ?? 0;?>" >
                    <input type="hidden" name="module_id" id="module_id" value="<?=$module_id ?? 0;?>" >
                    <!--begin: Datatable -->
                    <div class="table-responsive">
                        <table id="sample_1" class="table-bordered display nowrap" style="width:100%">
                            <thead>
                                <tr>
                                    <th>Shift Date</th>
                                    <th>Shift</th>
                                    <th>Star Time</th>
                                    <th>End Time</th>
                                    <th>Quality Incharge</th>
                                    <th>Line No.</th>
                                    <th>Supervisor</th>
                                    <th>Machine</th>
                                    <th>Operator</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                    <!--end: Datatable -->
                </div>
            </div>
        </div>
    </div>
</div>


<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view("layout/DatatableJsCss"); ?>

<script type="text/javascript">

    $("#datefilter").datepicker({
        format: 'yyyy-mm-dd',
        // startDate: new Date(new_startdate),
        // endDate: new Date(new_enddate),
        keyboardNavigation: false,
        forceParse: false,
        calendarWeeks: true,
        autoclose: true
    });

    $(".machine-operator").select2({});

    $("#btnFilter").on("click",function(e){
        e.preventDefault();
		ajaxTableLoad();
    });

    <?php if(empty($current_hour)) : ?>
        alert("Shift Data Not found!");
    <?php endif;?>

    // defualt datatable load
    $(document).ready(function() {

        <?php if(!empty($active_shift_data)) : ?>
            ajaxTableLoad();
        <?php endif;?>
    });
    function ajaxTableLoad(is_filter = null) {
        var fromdate = $("#formdate").val();
        var module_id = $("#module_id").val();
        var shift_id = $("#shift_id").val();
        $('#sample_1').DataTable().destroy();
        $('#sample_1').dataTable({
            scrollY: '500px', /* Adjust as needed */
            scrollX: true,
            scrollCollapse: true,
            order: [],
            dom: 'lBfrtip',
            scrollX: true,
            buttons: [
                {
                    extend: 'excel', // Default Excel button
                    text: 'Export Excel'
                }
            ],
            // pageLength: 50,
            pageLength: -1,
            paging: false,
            "lengthMenu": [10, 50, 100, 200, 500],
            "bSort": false,
            'processing': true,
            'serverSide': true,
            "ordering": false,
            'serverMethod': 'post',
            'ajax': {
                'url': site_url + 'admin/things/connect/manpower-planning/filter',
                'data': function(data) {
                    data.fromdate = fromdate,
                    data.module_id = module_id
                    // data.shift_id = shift_id
                }
            },
            'columns': [
                
                {data: 'shift_date'},
                {data: 'shift_name'},
                {data: 'start_time'},
                {data: 'end_time'},
                {data: 'quality_incharge'},
                {data: 'line_name'}, //line 
                {data: 'shift_supervisor'}, // line incharge
                {data: 'location_name'},
                {data: 'machine_operator'},
            ]
        });
    }
</script>
