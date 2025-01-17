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
</style>

<div class="m-content">
    <div class="row">
        <div class="col-md-12">
            <div class="m-portlet m-portlet--tab">
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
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
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view("layout/footer");?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@9"></script>
<script type="text/javascript">
	$("#server_id").select2({
		placeholder: 'Select Server Name'
	})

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
                Swal.fire({
                    title: 'Success',
                    text: 'Record updated successfully.',
                    icon: 'success',
                    confirmButtonText: 'Okay, Thank You'
                });
				$('#server_id').val(null).trigger('change');
				$("#domain_name").val('');
            },
            error: function(response) {
                Swal.fire({
                    title: 'Error',
                    text: 'An error occurred while updating the record.',
                    icon: 'error',
                    confirmButtonText: 'Okay'
                });
            }
        });
    });
});
</script>