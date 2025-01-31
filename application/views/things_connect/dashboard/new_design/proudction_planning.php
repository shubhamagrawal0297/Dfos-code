<?php
$this->load->view("layout/header");
?>
<style type="text/css">
    /* #sample_1 th:nth-child(2) {
        min-width: 250px;
    }

    #sample_1 th:nth-child(4) {
        min-width: 100px;
    } */

    .buttons-excel {
        margin-left: 10px;
    }

    th {
        text-transform: uppercase;
    }

    .control_icons {
        cursor: pointer;
    }

    .resourceOperatorBtn {
        font-size: 20px;
    }

    table#sample_1 > thead th#actionCol{
        max-width: 550px;
        min-width: 450px;
    }
    table#sample_1 > thead th#mxwidcol{
        max-width: 450px;
        min-width: 130px;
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
    .m-checkbox > input ~ span{
        margin-top: 10px;
        margin-left: 2px;
    }
</style>
<div class="m-content">
    <div class="row mb-3">
        <div class="col-md-12 btn-twin-header">
            <div class="btn-div">
                <a href="<?=site_url();?>admin/things/connect/production-planning" class="btn btn-twins <?=$active_twin == 'production_planning' ? 'btn-success': 'btn-default';?> ">Production Planning</a>
            </div>
            <!-- <div class="btn-div">
                <a href="<?=site_url();?>admin/digital-twin-new/planning-machines" class="btn btn-twins <?=$active_twin == 'machine' ? 'btn-success' : 'btn-default';?>">MACHINE</a>
            </div> -->
        </div>
    </div>
    <div class="m-portlet m-portlet--mobile">
        <div class="datefilter row pt-4 mr-0 ml-0">
            <div class="col-md-10"></div>
            <!-- <div class="col-md-2">
                <div class='input-group date' id='datefilter'>
                    <input type='text' class="form-control m-input" name="formdate" id="formdate" value="<?=date('d-m-Y');?>" readonly  placeholder="DD-MM-YYYY"/>
                    <span class="input-group-addon">
                        <i class="la la-calendar"></i>
                    </span>
                </div>
            </div> -->
            <div class="col-md-2">
                <div class="form-group">
                    <select class="form-control m-input" id="status" name="status" >
                        <option value="" selected >All</option>
                        <option value="1">Active</option>
                        <option value="2">Expired</option>
                        <option value="3">Stopped</option>
                        <option value="4">No Plan</option>
                        <option value="5">Future Plan</option>
                    </select>
                </div>
            </div>
            <!-- @maulik@24012025 ## commented apply button -->
            <!-- <div class="col-md-1">
                <div class="form-group">
                    <button class="btn default applydatefilter ml-4">Apply</button>
                </div>
            </div> -->
        </div>
        <div class="m-portlet__body pt-0">
            <div class="table-responsive">
                <table id="sample_1" class="table-bordered display nowrap" style="width:100%">
                    <thead>
                        <tr>

                            <th>Action</th>
                            <th>Sr No.</th>
                            <th>Machine</th>
                            <th>QR Code</th>
                            <th>Model</th>
                            <th>Cycle Time</th>
                            <th>Model Code</th>
                            <th id="mxwidcol">Status</th>
                            <th id="mxwidcol">Planned Date Time</th>
                            <th>Plan Production</th>
                            <!-- <th>Actual Production</th> -->
                            <!-- <th>Balance Quantity</th> -->
                            <th>Multiplier</th>
                            <th>Active Multiplier</th>
                            <th id="mxwidcol">Start Date Time</th>
                            <th id="mxwidcol">End Date Time</th>
                            <th id="mxwidcol">Stopped Time</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="plan-info-model" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content" id="planInfoDiv">
           
        </div>
    </div>
</div>

<!-- @Nilesh@27122024 plan status model  -->
<div class="modal fade" id="planned-status-model" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
					Are you sure want to <span id="stText"></span> ?
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
				<form method="get" action="<?=site_url('admin/settings/digital_twin/DigitaltwinController/updatePlanStatus');?>">
					<input type="hidden" id="plan_id_input" name="planned_id" value="" >
					<input type="hidden" id="status_input" name="status" value="" >
					<div class="form-group">
						<label for="remark">Add a remark:</label>
						<input class="form-control m-input" type="text" name="remark" id="remark" required />		
					</div>
					<div class="form-group text-right">
                		<input type="submit" class="btn btn-primary" name="Update" value="Update" />
                	</div>
				</form>				
            </div>
        </div>
    </div>
</div>
<!-- end -->


<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view("layout/DatatableJsCss"); ?>
<script type="text/javascript">

    $('#datefilter').datepicker({
    	format: 'dd-mm-yyyy',
    	todayBtn: "linked",
    	clearBtn: true,
        todayHighlight: true,
        orientation: "bottom left",
        templates: {
            leftArrow: '<i class="la la-angle-left"></i>',
            rightArrow: '<i class="la la-angle-right"></i>'
        }
    });
    // @maulik@24022025 ## commented
    // $('.applydatefilter').on('click',function(e){
	// 	e.preventDefault();
	// 	    ajaxTableLoad();
	// });

    // @maulik@21012025 ## filter data on change event
    $('#status').on('change',function(e){
        e.preventDefault();
		ajaxTableLoad();
    });
    // end@maulik
    var user_role = '<?= $user_role; ?>';
    $(document).ready(function() {
        ajaxTableLoad();
    });
    var plan_url = "";
    <?php if($production_type == "quantity") { ?>
        plan_url = site_url + "admin/production/quantity/add/";
    <?php } else if($production_type == "time") { ?>
        plan_url = site_url + "admin/production/add/";
    <?php }else{ ?>
        plan_url = site_url + "admin/production/shift/wise/add/";
    <?php } ?>

    function ajaxTableLoad(is_filter = null) {
        var fromdate = $('input[name=formdate').val();
        var status = $('#status').find("option:selected").val();
        $('#sample_1').DataTable().destroy();
        $('#sample_1').dataTable({
            scrollY: '500px', /* Adjust as needed */
            scrollX: true,
            scrollCollapse: true,
            order: [],
            dom: 'lBfrtip',
            scrollX: true,
            buttons: [
                'excel'
            ],
            // pageLength: 50,
            pageLength: -1,
            paging: false,
            "drawCallback": function(settings) {
                /* $(".resource_status").bootstrapSwitch();
                 $(".batch_status").bootstrapSwitch();
                 $(".location_compatibility").bootstrapSwitch();*/
            },
            "lengthMenu": [10, 50, 100, 200, 500],
            "bSort": false,
            'processing': true,
            'serverSide': true,
            "ordering": false,
            'serverMethod': 'post',
            'ajax': {
                // 'url': site_url + 'admin/digital-twin-new/machines-filter',
                'url': site_url + 'admin/things/connect/production-planning/filter',
                'data': function(data) {
                    data.fromdate = fromdate,
                    data.status = status
                }
            },
            'columns': [
                {
                    data: '',
                    render: function(data, type, detail, meta) {
                        var html_action = '';
                        html_action += `<a href="${plan_url}${detail.location_id}?type=p-role" class="btn btn-blueButton ml-2 mb-2" title="Add Plan" >Add Plan</a>`;
                        return html_action;
                    },
                },
                {data: 'location_id'},
                {data: 'location_name'},
                {
                    data: '',
                    render: function(data, type, detail, meta) {
                        var html_action = '';
                        if (detail.resource_qrcode_url && detail.resource_qrcode_url) {
                            html_action += `<a href="${detail.resource_qrcode_url}" class=" ml-2" target="_blank" title="Qrcode" style="padding: 15px 10px 12px 10px;"><img src="${detail.resource_qrcode_url}" width="30"></a>`;
                        }
                        return html_action;
                    },
                }, 
                {
                    data: '',
                    render: function(data, type, detail, meta) {
                        var html_action = '';
                        if(detail.model_name == 'No Plan'){
                            html_action += `<span style="color:red;">${detail.model_name}</span>`;
                        }else{
                            html_action += `<span>${detail.model_name}</span>`;
                        }
                        return html_action;
                    },
                },
                {data: 'ideal_cycle_time'},
                {data: 'model_code'},
                // {
                //     data: '',
                //     render: function(data, type, detail, meta) {
                //         var html_action = '';
                //         if(detail.plan_status == 'Stopped' || detail.plan_status == 'Expired'){
                //             html_action += `<span style="color:red;">${detail.plan_status}</span>`;
                //         }else{
                //             html_action += `<span style="color:green;">${detail.plan_status}</span>`;
                //         }
                //         return html_action;
                //     },
                // },
                // {data: 'plan_status'},
                {
                    data: '',
                    render: function(data, type, detail, meta) {
                        var html_action = '';
                        if(detail.plan_status == 'Active'){

                            html_action += `<span class="m-checkbox" title="Stop" style="color: #FFFFFF !important;background-color : green;padding : 10px;padding-left: 20px;"  ><input type="checkbox" class="status_btn" checked rel="${detail.id}" />Active<span></span></span>`;
                            
                        }else{
                            html_action += detail.plan_status;
                        }
                        return html_action;
                    },
                },
                {data: 'plan_datetime'},
                {
                    data: '',
                    render: function(data, type, detail, meta) {
                        var html_action = "";
                        if(detail.plan_production != '-' && detail.plan_production > 0){
                            html_action += `<span>${detail.plan_production}<i class="fa fa-info-circle plan_info" rel="${detail.location_id}" data-id="${detail.start_datetime}" data-id1="${detail.end_datetime}" data-id2="${detail.active_multiplier}" data-id3="${detail.plan_production}" title="Plan Quantity Info" style="cursor: pointer; font-size: 24px;margin-left:4px;"></i></span>`;
                        }else{
                            html_action += '-';
                        }
                        
                        return html_action;
                    },
                },
                // {data: 'plan_production'},
               // {data: 'actual_production'},
              //  {data: 'balance_quantity'},
                {data: 'multiplier'},
                {data: 'active_multiplier'},
                {data: 'start_datetime'},
                {data: 'end_datetime'},
                // {data: 'plan_status'},
                {data: 'stopped_time'},
                
            ],
            rowCallback: function(row, data, index) {
                // Check if the row's model_name is 'No Plan'
                if (data.plan_status == 'Active') {
                    // $(row).find('td:eq(7)').css({'background-color' : 'green','color': 'white','text-align' : 'center'});  // Apply to the first column
                    $(row).find('td:eq(7)').attr('rel', data.id); 
                    $(row).find('td:eq(7)').addClass('status_btn');

                }
            }

        });
    }
    $("#sample_1").on("click", ".status_btn", function(e, state){
    	var status = e.target.checked;
    	var planned_id = $(this).attr('rel');
    	status = status == true ? 'Active' : 'InActive';
		$("#stText").text(status);
		$("#plan_id_input").val(planned_id);
		$("#status_input").val(status);
		$('#planned-status-model').modal('toggle');
		return false;
    });
    $("#sample_1").on("click", ".plan_info", function() {
        var machine_id = $(this).attr('rel');
        var fromdate = $(this).data('id');
        var todate = $(this).data('id1');
        var active_multipler = $(this).data('id2');
        var plan_production = $(this).data('id3');
        // alert(plan_production);
        if(plan_production > 0){
            $.ajax({
                type: 'get',
                url: site_url + 'admin/things_connect/ThingsConnectDashboardController/planInfo',
                data: {machine_id: machine_id,fromdate:fromdate,todate:todate,active_multipler:active_multipler,plan_production:plan_production},
                success: function(data) {
                    $("#planInfoDiv").html(data);
                    $('#plan-info-model').modal('toggle');
                }
            });
        }
    });
</script>