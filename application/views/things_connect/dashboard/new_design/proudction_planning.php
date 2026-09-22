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
    a.planning-add-btn{
        background-color: #fff !important;
        border-color : #E4E9F2 !important;
        color: #6C7D91 !important;
        font-weight: 400;
        text-align: center;
        margin-bottom: 0;
        border-radius: 8px;
        padding: 4px 14px;
        font-size: 12px;
        width: 108px;
    }
    .active-color {
        color: #519C66 !important;
        background-color: #32936F29 !important;
        cursor: pointer;
    }
    .m-badge.m-badge--wide{
        width: 88px !important;
    }
</style>
<div class="m-content">
    <div class="m-portlet m-portlet--mobile">
        <div class="datefilter row mr-0 ml-0">
            <div class="col-md-12">
                <?php $this->load->view("layout/flash_messages"); ?>
            </div>
            <!-- <div class="col-md-12 pl-0 pr-0 d-flex justify-content-end">
                <div class="form-group mb-0" style="width: 25%;">
                   <select class="form-control m-input" id="status" name="status" >
                        <option value="" selected >All</option>
                        <option value="1">Active</option>
                        <option value="2">Expired</option>
                        <option value="3">Stopped</option>
                        <option value="4">No Plan</option>
                        <option value="5">Future Plan</option>
                    </select>
                </div>
            </div> -->
        </div>
        <div class="m-portlet__body ">
             <!-- @Nilesh@30042026 - planning status filter design updated..  -->
            <div class="col-md-3 pl-0 hidden md-filter pt-2" style="display: flex; position: absolute; margin-left: calc(16vw); maragin-top: -22px; z-index: 1;">
                <div class="form-group col-md-8 pl-0 mb-0 moduleSelect">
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
            <!-- @nilesh@end -->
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
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" />
					<input type="hidden" id="plan_id_input" name="planned_id" value="" >
					<input type="hidden" id="status_input" name="status" value="" >
                    <div class="m-portlet__body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="remark">Add a remark:</label>
                                    <input class="form-control m-input" type="text" name="remark" id="remark" required />		
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="m-portlet__foot m-portlet__foot--fit">
                        <div class="m-form__actions">
                            <div class="row">
                                <div class="col-12">
                                    <button type="Submit" class="btn btn-success" name="Update" value="Update" >
                                        Submit
                                    </button>
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                </div>
                            </div>
                        </div>
                    </div>
				</form>				
            </div>
        </div>
    </div>
</div>
<!-- end -->


<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/newDesignJsCss");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<style>
    div.dt-buttons{
        right: 0 !important;
        
    }
    button.dt-button{
        margin-right : 0 !important;
    }
    div.header-div{
        display:none;
    }
    .dataTables_wrapper {
        margin-top: 10px !important;
    }
    .m-checkbox.m-checkbox--brand.m-checkbox--solid > input:checked ~ span {
        background: #5670f1 !important;
        width: 24px !important;
        height: 24px !important;
    }
    
</style>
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
            order: [],
            dom: 'fBrtlip',
            scrollX: true,
            buttons: [
                {
                    extend: 'excelHtml5',
                    text: '<img src="<?=site_url();?>assets/image_used/Group 1181.svg" width="16px" style="margin-right: 8px;"> EXCEL',
                    titleAttr: 'Excel'
                },
            ],
            "language": {
                "search": '<img src="<?=site_url();?>assets/image_used/Search.svg" width="16px" style="margin-right: 8px;">',
                "searchPlaceholder": "Search",
                "lengthMenu": '_MENU_ items per page',
                "info": '_START_ - _END_ of _TOTAL_ items',
            },
            pageLength: 50,
            "drawCallback": function( settings ) {
                //
            },
            "lengthMenu": [ 10, 50 , 100 , 200 , 500 , 1000 ],
            "bSort":false,
            'processing': true,
            'serverSide': true,
            "ordering": false,
            'serverMethod': 'post',
            'ajax': {
                'url':site_url+'admin/things/connect/production-planning/filter',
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
                        html_action += `<a href="${plan_url}${detail.location_id}?type=p-role" class="btn btn-blueButton planning-add-btn" title="Add Plan" ><img src="<?=site_url();?>assets/image_used/matrix.svg?&gt;" alt="Add Plant" width="20px" > Add Plan</a>`;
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
                            html_action += `<a href="${detail.resource_qrcode_url}" class=" ml-2" target="_blank" rel="noopener noreferrer" title="Qrcode" style="padding: 15px 10px 12px 10px;"><img src="${detail.resource_qrcode_url}" width="30"></a>`;
                        }
                        return html_action;
                    },
                }, 
                {
                    data: '',
                    render: function(data, type, detail, meta) {
                        var html_action = '';
                        if(detail.model_name == 'No Plan'){
                            html_action += `<button type="button" id="" rel="" class="btn btn-status stopped-color">${detail.model_name}</button>`;
                        }else{
                            html_action += `<span>${detail.model_name}</span>`;
                        }
                        return html_action;
                    },
                },
                {data: 'ideal_cycle_time'},
                {data: 'model_code'},
                {
                    data: '',
                    render: function(data, type, detail, meta) {
                        var html_action = '';
                        var html_action = '<div class="d-flex align-items-center">';
                        if(detail.plan_status == 'Active'){

                            // html_action += `<span class="m-checkbox" title="Stop" style="color: #FFFFFF !important;background-color : green;padding : 10px;padding-left: 20px;"  ><input type="checkbox" class="status_btn" checked rel="${detail.id}" />Active<span></span></span>`;

                            // Metronic Styled Checkbox
                            // Metronic Styled Checkbox
                            html_action += `
                                <span class="m-badge m-badge--success m-badge--wide active-color"> ACTIVE</span>
                                <label class="m-checkbox m-checkbox--single m-checkbox--solid m-checkbox--brand mb-0 ml-3" title="Stop">
                                    <input type="checkbox" class="status_btn" checked rel="${detail.id}">
                                    <span></span>
                                </label>
                                `;
                            
                        }else{
                            html_action += detail.plan_status;
                            // if(detail.is_delete == true){

                            //     var deletemsg = "'Are you sure want to delete?'";
                            //     html_action += `<a href="${site_url}admin/things-connect/machine/plan/delete/${detail.id}?location_id=${detail.location_id}" title="Delete" onclick="return confirm(${deletemsg})"><i class="fa fa-trash-o deleteIcon control_icons"></i></a>`;
                            // }

                            // Logic for different status colors
                            // var badgeClass = 'm-badge--metal'; // Default
                            // if (detail.plan_status == 'Expired') badgeClass = 'm-badge--danger';
                            // if (detail.plan_status == 'Stopped') badgeClass = 'm-badge--warning';
                            // if (detail.plan_status == 'No Plan') badgeClass = 'm-badge--info';

                            // html_action += `<span class="m-badge ${badgeClass} m-badge--wide">${detail.plan_status.toUpperCase()}</span>`;

                            // // Improved Delete Button Design
                            if (detail.is_delete == true) {
                                var deletemsg = "'Are you sure you want to delete?'";
                                html_action += `
                                    <a href="${site_url}admin/things-connect/machine/plan/delete/${detail.id}?location_id=${detail.location_id}" 
                                    class="btn btn-outline-danger m-btn m-btn--icon m-btn--icon-only  btn-sm ml-3" 
                                    title="Delete" 
                                    onclick="return confirm(${deletemsg})">
                                        <i class="la la-trash"></i>
                                    </a>`;
                            }
                        }
                        html_action += '</div>';
                        return html_action;
                    },
                },
                {data: 'plan_datetime'},
                {
                    data: '',
                    render: function(data, type, detail, meta) {
                        var html_action = "";
                        if(detail.plan_production != '-' && detail.plan_production > 0){
                            // html_action += `<span>${detail.plan_production}<i class="fa fa-info-circle plan_info" rel="${detail.location_id}" data-id="${detail.start_datetime}" data-id1="${detail.end_datetime}" data-id2="${detail.active_multiplier}" data-id3="${detail.plan_production}" title="Plan Quantity Info" style="cursor: pointer; font-size: 24px;margin-left:4px;"></i></span>`;
                            html_action += `
                                <div class="d-flex align-items-center ">
                                    <span class="m--font-boldest m--font-brand mr-2">${detail.plan_production}</span>
                                    <button type="button" 
                                            class="btn btn-outline-info m-btn m-btn--icon m-btn--icon-only m-btn--pill btn-sm plan_info" 
                                            rel="${detail.location_id}" 
                                            data-id="${detail.start_datetime}" 
                                            data-id1="${detail.end_datetime}" 
                                            data-id2="${detail.active_multiplier}" 
                                            data-id3="${detail.plan_production}" 
                                            title="View Plan Details">
                                        <i class="la la-info"></i>
                                    </button>
                                </div>`;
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