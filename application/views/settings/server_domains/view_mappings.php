<!-- 
	Added By : Maulik - 06-08-2024 view server mappings
-->
<?php
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$this->load->view("layout/header");
?>
<style>
    div.m-content {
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
            <a href="<?= site_url(); ?>admin/server-domain/list" class="btn btn-secondary mb-3"> Back</a>
            <div class="m-portlet m-portlet--tab">
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title" style="width: 100%;">
                            <span class="m-portlet__head-icon m--hide">
                                <i class="la la-gear"></i>
                            </span>
                            <h3 class="m-portlet__head-text">
                                View Mappings
                            </h3>
                        </div>
                    </div>
                </div>

                <?php $this->load->view("layout/flash_messages"); ?>
                <!--begin::Form-->
                <form class="m-form m-form--fit m-form--label-align-right" action="<?= site_url(); ?>admin/server-domain/getMappings" method="post" id="mappingForm">
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" />
                    <?php
                    if (isset($server_id) && $server_id) {
                    ?>
                        <input type="hidden" id="server_id_hidden" name="server_id_hidden" value="<?= $server_id; ?>">
                    <?php } ?>

                    <div class="m-portlet__body">
                        <div class="row col-md-12 mt-3">
                            <div class="col-md-6">
                                <div class="form-group m-form__group row">
                                    <label for="example-text-input" class="form-label">
                                        Server Name
                                    </label>
                                    <select id="server_id" name="server_id" class="form-control" required>
                                        <option></option>
                                        <?php foreach ($server_names as $server) : ?>
                                            <option value="<?= $server->server_id ?> <?= $server->server_id === $server_id ? 'selected' : '' ?>"><?= $server->server_name ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6" style="margin-top: 25px;">
                                <button type="Submit" class="btn btn-success">
                                    Submit
                                </button>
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
                            <th title="Field #2">
                                Action
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($domainDataArray != '') {
                            foreach ($domainDataArray as $key => $domain) {
                        ?>
                                <tr>
                                    <td>
                                        <?= $domain->id; ?>
                                    </td>
                                    <td>
                                        <?= $domain->domain; ?>
                                    </td>
                                    <td>
                                        <a href="javascript:void(0);" onclick="deleteMapping(<?= $server_id ?>,<?= $domain->id ?>);"><i class="fa fa-trash editIcon " title="Remove a domain maping from single server"></i></a>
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

<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view("layout/DatatableJsCss"); ?>


<script type="text/javascript">
    $("#server_id").select2({
        placeholder: 'Select Server Name'
    })
    $('#sample_1').dataTable({
        order: [],
        dom: 'Bfrtip',
        buttons: [
            'excel'
        ],
        aoColumnDefs: [{
            bSortable: false,
            aTargets: [-1]
        }]
    });
</script>
<script type="text/javascript">
    function deleteMapping(server_id, domain_id) {
        if (confirm('Are you sure you want to delete?')) {
            $.ajax({
                type: 'POST',
                url: '<?= site_url() ?>admin/server-domain/deleteMapping',
                data: {
                    domain_id: domain_id,
                    server_id: server_id,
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
<script type="text/javascript">

</script>