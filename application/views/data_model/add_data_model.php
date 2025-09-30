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
        right: auto !important;
    }
</style>
<div class="m-content">
	<?php $this->load->view('digital_twin_new/digital_twin_header'); ?>

	<div class="m-portlet m-portlet--mobile bg-white mt-20 rounded-12">
        <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <h3 class="m-portlet__head-text">Data-Model Add</h3>
                </div>
            </div>
        </div>
		<?php $this->load->view("layout/flash_messages"); ?>
		<div class="m-portlet__body">
			<form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url('admin/data/mode/store');?>">
				<input type="hidden" name="csrf_token" value="<?=$this->security->get_csrf_hash();?>" />
				<div class="m-portlet__body">
					<table id="sample_2" class="table table-bordered resourceTbl" style="width:100%;">
						<thead>
							<tr>
								<th>Data Model Name</th>
								<!-- <th>Data Model Table Name</th> -->
								<th>Action</th>
							</tr>
						</thead>
						<tbody>
							<tr>
								<td>
									<input type="hidden" value="<?=(!empty($edit_data) ? $edit_data->data_model_id : '');?>" name="id[]">
                                    <input class="form-control m-input" type="text" value="<?=!empty($edit_data) ? $edit_data->data_model_name : '';?>" id="data_model_name" name="data_model_name[]" required >
									
								</td>
								<!-- <td>
									<input class="form-control m-input" type="text" value="<?=!empty($edit_data) ? $edit_data->data_model_table_name : '';?>" id="data_model_table_name" name="data_model_table_name[]" required >
								</td> -->
								<td align="center">
                                    <img src="<?= site_url(); ?>assets/image_used/Delete.svg" class="deleteRow" data-rel="checkboxOptionTable" data-id="<?= (!empty($edit_data) ? $edit_data->data_model_id : ''); ?>">
								</td>
							</tr>
						</tbody>
					</table>
				</div>
				<div class="m-portlet__foot m-portlet__foot--fit">
                    <div class="m-form__actions">
                        <div class="row">
                            <div class="col-12">
                                <button type="button" class="btn btn-add addNewRow" id="btnAddUser" data-rel="checkboxOptionTable"><img src="<?=site_url();?>assets/image_used/Group 1182.svg" style="margin-right: 6px;">Add New</button>
                                <button type="Submit" class="btn btn-success">
                                    Submit
                                </button>
                                <button type="button" onclick="window.location.href='<?=site_url('admin/data/model/add');?>'" class="btn btn-secondary">Cancel</button>
                            </div>
                        </div>
                    </div>
                </div>
			</form>
		</div>
	</div>
	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__body">
			<table id="sample_1" class="table-bordered display nowrap hidden" style="width:100%">
					<thead>
					<tr>
						<th>Sr. No.</th>
                        <th>Data Model Name</th>
						<!-- <th>Data Model Table Name</th> -->
						<th>Created_At</th>
						<th>Action</th>
					</tr>
				</thead>
				<tbody>
					<?php if(!empty($model_list)) : ?>
                        <?php foreach ($model_list as $key => $value) : ?>
                        <tr>
                            <td><?=($key + 1);?></td>
                            <td><?=$value->data_model_name ?? '';?></td>
                            <!-- <td><?=$value->data_model_table_name ?? '';?></td> -->
                            <td><?=$value->created_at ?? '';?></td>
                            <td>
                                <div class="dropdown">
                                    <a href="#" class="btn m-btn m-btn--hover-accent m-btn--icon m-btn--icon-only m-btn--pill" data-toggle="dropdown">
                                        <img src="<?= site_url(); ?>assets/image_used/Frame 26086365.svg" style="margin-top: 4px">
                                    </a>
                                    <div class="dropdown-menu dropdown-menu-right">
                                        <a title="Edit" class="dropdown-item" href="<?=site_url('admin/data/model/add');?>?id=<?=$value->data_model_id; ?>" ><img src="<?= site_url(); ?>assets/image_used/edit.svg?>" alt="Edit"> Edit </a>
                                        
                                        <a title="Delete" class="dropdown-item" href="<?=site_url();?>admin/data/model/delete/<?=$value->data_model_id; ?>" onclick="return confirm('Are you sure want to delete?')"><img src="<?= site_url(); ?>assets/image_used/Delete.svg?>" alt="Delete" class="deleteIcon ml-0"> Delete </a>

										<a title="Edit" class="dropdown-item" href="<?=site_url('admin/data/model/tags/add/');?><?=$value->data_model_id; ?>" ><img src="<?= site_url(); ?>assets/image_used/Group 1182.svg?>" alt="Edit">Add Parameter</a>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
					<?php endif; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>	
<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/newDesignJsCss");?>
<?php $this->load->view("layout/DatatableJsCss");?>

<style type="text/css">
	#sample_1 tbody td {
	    max-width: 400px;
	    white-space: nowrap;
	}
</style>
<script type="text/javascript">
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
		"language": {
            "search": '<img src="<?=site_url();?>assets/image_used/Search.svg" width="16px" style="margin-right: 8px;">',
            "searchPlaceholder": "Search",
            "lengthMenu": '_MENU_ items per page',
            "info": '_START_ - _END_ of _TOTAL_ items',
        },
		// your DataTable options
		initComplete: function() {
			// Initialize dropdowns after table is loaded
			//initDropdowns();
			//DropdownManager.init();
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

    var j = 0;
	$(".addNewRow").on("click", function() {
		j++;
		var rowHtml = '<tr><td><input type="hidden" value="" name="id[]"><input class="form-control m-input" type="text" value="" id="data_model_name" name="data_model_name[]" required ></td><td align="center"><img src="<?= site_url(); ?>assets/image_used/Delete.svg" class="deleteRow" data-rel="checkboxOptionTable" data-id=""></td></tr>';
		$("#sample_2").append(rowHtml);
	});
	$("#sample_2").on('click', '.deleteRow', function() {
		var id = $(this).attr("data-id");
		if (typeof id != 'undefined' && id != '') {
			var confirm_action = confirm("Are you sure to delete!");
			if (confirm_action == true) {
				$(this).parent().parent().remove();
				delete_mould(id);
			} else {
				return false;
			}
		} else {
			$(this).parent().parent().remove();
		}
	});

	function delete_mould(id) {
        let url = site_url + "admin/data/model/add";
		$.ajax({
			type: 'get',
			url: site_url + "admin/data/model/delete/" + id,
			data: {
				id: id
			},
			success: function(data) {
				window.location.replace(url);
			}
		});
	}
	
</script>

