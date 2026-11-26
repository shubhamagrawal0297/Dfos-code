<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$this->load->view("layout/header");
?>
<link rel="stylesheet" type="text/css" href="<?=site_url();?>assets/css/datatable_custom.css">
<style>
	.back-btn {
        float: right;
        margin-top: -48px;
    }
    .table-bordered th{
        color: #6E7079 !important;
    }
    div.dt-buttons{
        right: 175px !important;
    }
    .hidden{
        visibility:hidden;
    }
    #sample_1 td.data-model-multi-print-cell,
    #sample_1 th.data-model-multi-print-cell {
        vertical-align: middle;
        text-align: center;
    }
    #sample_1 .data-model-multi-print-cell .m-checkbox-list {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin: 0;
        line-height: 1;
    }
    #sample_1 .data-model-multi-print-cell .m-checkbox {
        display: inline-block;
        width: 24px;
        height: 24px;
        min-height: 24px;
        margin: 0;
        padding: 0;
        line-height: 24px;
        vertical-align: middle;
    }
    #sample_1 .data-model-multi-print-cell .m-checkbox > span {
        top: 0;
        left: 0;
        margin: 0;
    }
</style>
<div class="m-content">
	<?php $this->load->view('digital_twin_new/digital_twin_header'); ?>
	<div class="m-portlet m-portlet--mobile">
		<?php $this->load->view("layout/flash_messages"); ?>
		<div class="m-portlet__body">
			
			<table id="sample_1" class="table-bordered display nowrap hidden" style="width:100%">
				<thead>
					<tr>
						<th>ID</th>
						<th>Action</th>
                        <th>Data Model Name</th>
						<th>Table name</th>
						<th class="data-model-multi-print-cell">Multi Print</th>
						<th>Created_At</th>
					</tr>
				</thead>
				<tbody>
					<?php if(!empty($model_list)) : ?>
                        <?php foreach ($model_list as $key => $value) : ?>
                        <tr>
                            <td><?=$value->data_model_id; ?></td>
                            <td>
                                <div class="dropdown">
                                    <a href="#" class="btn m-btn m-btn--hover-accent m-btn--icon m-btn--icon-only m-btn--pill" data-toggle="dropdown">
                                        <img src="<?= site_url(); ?>assets/image_used/Frame 26086365.svg" style="margin-top: 4px">
                                    </a>
                                    <div class="dropdown-menu dropdown-menu-right">
										<!-- href="<?=site_url('admin/data/model/add');?>?id=<?=$value->data_model_id; ?>" -->
                                        <a title="Edit" class="dropdown-item editDataModelBtn" rel="<?=$value->data_model_id; ?>" ><img src="<?= site_url(); ?>assets/image_used/edit.svg?>" alt="Edit"> Edit </a>
                                        
                                        <a title="Delete" class="dropdown-item" href="<?=site_url();?>admin/data/model/delete/<?=$value->data_model_id; ?>" data-confirm-badge="Delete" data-confirm-message="Are you sure want to delete?" data-confirm-button="Yes, Delete"><img src="<?= site_url(); ?>assets/image_used/Delete.svg?>" alt="Delete" class="deleteIcon ml-0"> Delete </a>

										<a title="Edit" class="dropdown-item" href="<?=site_url('admin/data/model/tags/add/');?><?=$value->data_model_id; ?>" ><img src="<?= site_url(); ?>assets/image_used/Group 1182.svg?>" alt="Edit">Add Parameter</a>

										<a class="dropdown-item mapMachine" rel="<?=$value->data_model_id; ?>" href="#"><img src="<?= site_url(); ?>assets/image_used/Manage.svg?>" alt="Machine Map"> Data Model Map </a>
                                        <a class="dropdown-item mapUser" rel="<?=$value->data_model_id; ?>" href="#"><img src="<?= site_url(); ?>assets/image_used/Manage.svg?>" alt="Assign User"> Assigne Delete User </a>
                                    </div>
                                </div>
                            </td>
							<td><?= htmlspecialchars((string) ($value->data_model_name ?? ''), ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?=$value->data_model_table_name ?? '';?></td>
                            <td class="data-model-multi-print-cell">
                                <div class="m-checkbox-list">
                                    <label class="m-checkbox m-checkbox--brand">
                                        <input type="checkbox" class="data-model-multi-print" value="1" data-id="<?= (int) $value->data_model_id ?>" <?= (isset($value->multi_print) && (int) $value->multi_print === 1) ? 'checked' : '' ?>>
                                        <span></span>
                                    </label>
                                </div>
                            </td>
                            <td><?=$value->created_at ?? '';?></td>
                        </tr>
                        <?php endforeach; ?>
					<?php endif; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>	
<div class="modal fade" id="machineAddEditView" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    Data-Model Add
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">
                        &times;
                    </span>
                </button>
            </div>
            <div class="modal-body">
                <div class="add-machinediv">
					
				</div>
            </div>
        </div>
    </div>
</div>
<!-- Models View -->
<div class="modal fade" id="map-machinemodel" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    Map Model Data
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                        aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="machine-mapassigndiv">
                </div>
            </div>
        </div>
    </div>
</div>
<!-- //@bhavesh-02032026 assign user for editing data -->
<div class="modal fade" id="map-usermodel" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    User Assign
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                        aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="user-mapassigndiv">
                </div>
            </div>
        </div>
    </div>
</div>
<!-- //@bhavesh-02032026 assign user for editing data end -->
<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/newDesignJsCss");?>
<?php $this->load->view("layout/DatatableJsCss");?>

<style type="text/css">
	#sample_1 tbody td {
	    max-width: 400px;
	    white-space: nowrap;
	}
</style>
<!-- @Nilesh@22012026# mobile responsive css  -->
<style>
    div.dt-buttons{
        right: 0 !important;
    }
    @media (max-width: 767px) {
        /* Make the DataTable Search bar full width on mobile */
        .dataTables_filter {
            text-align: left !important;
            width: 100%;
        }
        .dataTables_filter label {
            width: 100%;
            display: flex !important;
            align-items: center;
        }
        .dataTables_filter input {
            width: 100% !important;
            margin-left: 10px !important;
        }
        /* Ensure the table doesn't break the container */
        .dataTables_wrapper {
            overflow-x: auto;
        }

        #sample_1_wrapper{
            margin-top: 0px;
        }
        button.dt-button.buttons-excel{
            margin-left: 0;
            margin-bottom: 0.5rem !important;
        }
        div.dt-buttons{
            float: left !important;
            text-align: left !important;
        }

        .dropdown-menu.dropdown-menu-right{
            left: 100px !important;
        }
        #sample_1_filter img, #sample_2_filter img{
            margin-top:0px !important;
        }
    }
</style>
<!-- #end -->
<script type="text/javascript">
    $(document).ready(function () {
        $('.hidden').css('visibility', 'visible');
    });
    $('#sample_1').dataTable({
		"bSort":false,
        "ordering": false,
        dom: 'fBrtlip',
        order: [],
        buttons: [
            //'excel'
            {
                extend: 'excelHtml5',
                text: '<img src="<?=site_url();?>assets/image_used/Group 1181.svg" width="16px" style="margin-right: 8px;"> EXCEL',
                titleAttr: 'Excel',
                exportOptions: {
                    columns: ':not(:last-child)', // Export all columns except the last one (Action column)
                }
            },
        ],
        'processing': true,
		"language": {
            "search": '<img src="<?=site_url();?>assets/image_used/Search.svg" width="16px" style="margin-right: 8px;">',
            "searchPlaceholder": "Search",
            "lengthMenu": '_MENU_ items per page',
            "info": '_START_ - _END_ of _TOTAL_ items',
        },
		// your DataTable options
		initComplete: function() {
			$("div.dt-buttons").append(
                '<button type="button" class="btn btn-white mb-1 mr-2" id="btnAddDataModel" style="width:160px;" ><img src="<?=site_url();?>assets/image_used/Group 1182.svg" width="16px" style="margin-right: 8px;">Add Data Model</button>'
            );
		},
        "drawCallback": function( settings ) {
	        $(".checksheet_status_change").bootstrapSwitch();
			// Reinitialize dropdowns after each table redraw
        	//initDropdowns();
			//DropdownManager.init();
	    },
        aoColumnDefs: [
            {
                bSortable: false,
                aTargets: [ 0 ]
            }
        ]
    });
    $(document).on('click', '.resetFilter', function(){
    	$('#sample_1').DataTable().destroy();

    	$("#sample_1").DataTable({
	      	dom: 'Bfrtip',
	        order: [],
	        buttons: [
	            {extend: 'excel', text: 'Export to Excel'}	//'excel'
	        ],
	        "drawCallback": function( settings ) {
		        $(".checksheet_status_change").bootstrapSwitch();
		    },
	        aoColumnDefs: [
	            {
	                bSortable: false,
	                aTargets: [ 0 ]
	            }
	        ]
	    });
    });

	$("#btnAddDataModel").on("click", function (e) {
        e.preventDefault();
        addEditDataModel();
    });
    $(document).on("click", ".editDataModelBtn", function (e) {
        e.preventDefault();
        var data_model_id = $(this).attr("rel");
        addEditDataModel(data_model_id);
    });

	function addEditDataModel(data_model_id = null) {
        $.ajax({
            type: 'get',
            url: site_url + 'admin/data/model/add/edit/show',
            data: {
                id:data_model_id
            },
            success: function (data) {
                $(".add-machinediv").html(data);
                $('#machineAddEditView').modal('toggle');
            }
        });
    }

	$(document).on("click", ".mapMachine", function () {
        var data_model_id = $(this).attr("rel");
        $.ajax({
            type: 'get',
            url: site_url + 'admin/data_model/DataModelController/machineMapView',
            data: {
                data_model_id: data_model_id
            },
            success: function (data) {
                $(".machine-mapassigndiv").html(data);
                $('#map-machinemodel').modal('toggle');
            }
        });
    });

    //@bhavesh-22062026 assign user for deleting data
	$(document).on("click", ".mapUser", function () {
        var tag_id = $(this).attr("rel");
        $.ajax({
            type: 'get',
            url: site_url + 'admin/data_model/DataModelController/assignDeleteUserView',
            data: {
                tag_id: tag_id
            },
            success: function (data) {
                $(".user-mapassigndiv").html(data);
                $('#map-usermodel').modal('toggle');
            }
        });
    });
	//@bhavesh-22062026 assign user for deleting data end

    $(document).on('change', '.data-model-multi-print', function () {
        var $input = $(this);
        var enabled = $input.is(':checked') ? 1 : 0;
        $.ajax({
            type: 'POST',
            url: site_url + 'admin/data_model/DataModelController/multiPrintChange',
            data: {
                data_model_id: $input.data('id'),
                multi_print: enabled
            },
            dataType: 'json',
            success: function (response) {
                if (!response || response.status !== 'success') {
                    $input.prop('checked', enabled !== 1);
                    alert((response && response.message) ? response.message : 'Could not update multi print.');
                }
            },
            error: function () {
                $input.prop('checked', enabled !== 1);
                alert('Could not update multi print.');
            }
        });
    });
	
</script>
<?php //@Nilesh@16102026##-Shared Digital Twin confirm popup ?>
<?php $this->load->view('digital_twin_new/confirm_popup_assets'); ?>
