<!-- 
	Added By : Maulik - 02-08-2024 append domain names to the server
-->

<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$this->load->view("layout/header");
?>
<!-- <link rel="stylesheet" type="text/css" href="<?=site_url();?>assets/css/datatable_custom.css"> -->
<style>
	div.m-content{
		min-height: 585px !important;
	}
    .table-responsive {
        width: 100% !important;
        display: inline-table !important;
        overflow-x: auto;
    }
</style>

<div class="m-content">
    <div class="row">
        <div class="col-md-12">
            <div class="m-portlet m-portlet--tab">
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                        <a href="<?=site_url();?>admin/server-domain/bulk-upload" class="btn" style="float: right;position: relative;top: 40px"><b><img src="<?=site_url();?>assets/image_used/excel_img.png" width="20px">Bulk Upload</b></a>
                        <div class="m-portlet__head-title" style="width: 100%;">
                            <span class="m-portlet__head-icon m--hide">
                                <i class="la la-gear"></i>
                            </span>
                            <h3 class="m-portlet__head-text">
                                Add Domain Name
                            </h3>
                        </div>
                    </div>
                </div>

                <?php $this->load->view("layout/flash_messages"); ?>
                <!--begin::Form-->
                <form class="m-form m-form--fit m-form--label-align-right" action="<?=site_url();?>admin/server-domain/store" method="post" id="domainForm">
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" />            
                    <!-- <div class="m-portlet__body">
                        <div class="row col-md-12 mt-3">
							<div class="col-md-6">
                                <div class="form-group m-form__group row">
                                    <label for="example-text-input" class="form-label">
                                        Server Name
                                    </label>
                                    <select id="server_id" name="server_id" class="form-control" required>
										<option></option>
										<?php foreach($server_names as $server) :?>
											<option value="<?= $server->server_id ?>"><?= $server->server_name ?></option>
										<?php endforeach; ?>
									</select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group m-form__group row">
                                    <label for="example-text-input" class="form-label">
                                        Domain Name
                                    </label>
                                    <input type="text" name="domain_name" id="domain_name" class="form-control" autocomplete="off" required>
                                </div>
                            </div>
                        </div>
						<div class="m-form__actions">
                            <div class="row">
                                <div class="col-4"></div>
                                <div class="col-10">
                                    <button type="Submit" class="btn btn-success">
                                        Submit
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div> -->
                    <?php
						if(isset($domain_id) && $domain_id){
					?>
					<input type="hidden" name="domain_id" value="<?=$domain_id;?>">
					<?php } ?>

                    <div class="m-portlet__body">
                        <div class="row col-md-12">
                            <div class="col-md-6">
                                <div class="form-group m-form__group row">
                                    <label for="example-text-input" class="form-label">
                                        Domain Name
                                    </label>
                                    <input type="text" name="domain_name" id="domain_name" class="form-control" autocomplete="off" value="<?=isset($domain_id) ? $edit_data->domain : "";?>" required>
                                </div>
                            </div>
                            <div class="col-md-6" style="margin-top: 27px;">
                                <div class="form-group m-form__group row">
                                    <button type="Submit" class="btn btn-success">
                                        Submit
                                    </button>
                                    <a href="<?=site_url();?>admin/server-domain/list" class="btn btn-secondary ml-3"> Cancel</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <div class="m-portlet m-portlet--tab">
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title" style="width: 100%;">
                            <span class="m-portlet__head-icon m--hide">
                                <i class="la la-gear"></i>
                            </span>
                            <h3 class="m-portlet__head-text">
                                Map Domain With Server
                            </h3>
                        </div>
                    </div>
                </div>

                <!--begin::Form-->
                <form class="m-form m-form--fit m-form--label-align-right" action="<?=site_url();?>admin/server-domain/mapDomains" method="post" id="domainForm">
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" />
                    <div class="m-portlet__body">
                        <div class="row col-md-12 mt-3">
							<div class="col-md-6">
                                <div class="form-group m-form__group row">
                                    <label for="example-text-input" class="form-label">
                                        Server Name
                                    </label>
                                    <select id="server_id" name="server_id" class="form-control" required>
										<option></option>
										<?php foreach($server_names as $server) :?>
											<option value="<?= $server->server_id ?>"><?= $server->server_name ?></option>
										<?php endforeach; ?>
									</select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group m-form__group row">
                                    <label for="example-text-input" class="form-label">
                                        Domain Name
                                    </label>
                                    <select id="domain_ids" name="domain_ids[]" class="form-control" required multiple>
										<option></option>
										<?php foreach($domains as $domain) :?>
											<option value="<?= $domain->id ?>"><?= $domain->domain ?></option>
										<?php endforeach; ?>
									</select>
                                </div>
                            </div>
                        </div>
						<div class="m-form__actions">
                            <div class="row">
                                <div class="col-4"></div>
                                <div class="col-10">
                                    <button type="Submit" class="btn btn-success">
                                        Submit
                                    </button>
                                    <a href="<?=site_url();?>admin/server-domain/viewMappings" class="btn btn-primary btn-md ml-3"> View All Mappings</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                </form>
            </div>
            
        </div>
    </div>

    <div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__body">
			<!--begin: Datatable -->
            <div class="table-responsive" style="overflow: hidden;">
                <table id="sample_1" class="table-responsive table-bordered display nowrap" style="width:100%">
                    <thead>
                        <tr> 
                            <th>
                                Id
                            </th>
                            <th title="Field #2">
                                Domain
                            </th>
                            <!-- <th>Created At</th> -->
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            if($domains !=''){
                                foreach ($domains as $key => $domain) {
                        ?>
                        <tr> 
                            <td>
                                <?=$domain->id;?>
                            </td>
                            <td>
                                <?=$domain->domain;?>
                            </td>  
                            <!-- <td>
                                <?=date("d M, Y",strtotime($domain->created_at));?>
                            </td> -->
                            <td>
                                <a href="<?=site_url();?>admin/server-domain/list?domain_id=<?=$domain->id;?>"><i class="fa fa-pencil editIcon" title="Edit"></i></a>
                                <a href="javascript:void(0);" onclick="deleteDomain(<?=$domain->id?>);"><i class="fa fa-trash editIcon " title="Remove a domain from all the servers that are mapped with"></i></a>
                            </td>
                        </tr>
                        <?php
                                }
                            }
                        ?>
                    </tbody>
                </table>
            </div>
			
			<!--end: Datatable -->
		</div>
	</div>
</div>

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@9"></script>
<script type="text/javascript">
	$("#server_id").select2({
		placeholder: 'Select Server Name'
	})
    $("#domain_ids").select2({
        placeholder: 'Select Domains'
    });
    $('#sample_1').dataTable({
        order: [],
        dom: 'Bfrtip',
        buttons: [
            'excel'
        ],
        aoColumnDefs: [
            {
                bSortable: false,
                aTargets: [ -1 ]
            }
        ]
    });
</script>
<script>
$(document).ready(function() {
    $('#domainForm').submit(function(e) {
        e.preventDefault(); // Prevent the form from submitting the traditional way 

        $.ajax({
            type: 'POST',
            url: $(this).attr('action'),
            data: $(this).serialize(),
            success: function(response) {
				$('#server_id').val(null).trigger('change');
				$("#domain_name").val('');
                location.reload();
            },
            error: function(response) {
                Swal.fire({
                    title: 'Error',
                    text: 'An error occurred while inserting the record.',
                    icon: 'error',
                    confirmButtonText: 'Okay'
                });
            }
        });
    });
});

// function deleteDomain(domainId) {
//     var csrf_token = $('[name="csrf_token"]').val();
//     $.ajax({
//         type: 'POST',
//         url: '<?= site_url()?>admin/server-domain/delete',
//         data: {
//             domain_id: domainId,
//             csrf_token: csrf_token
//         },
//         success: function(response) {
//             location.reload();
//         }
//     });
// }
function deleteDomain(domainId) {
    if (confirm('Are you sure you want to delete?')) {
        $.ajax({
            type: 'POST',
            url: '<?= site_url()?>admin/server-domain/delete/'+domainId,
            data: {
                // domain_id: domainId,
                csrf_token: $('[name="csrf_token"]').val()
            },
            success: function(response) {
                location.reload(); // Reload the page after successful deletion
            },
            error: function() {
                alert('An error occurred while deleting the domain.');
            }
        });
    }
}
</script>