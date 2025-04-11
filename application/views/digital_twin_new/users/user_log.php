<?php $this->load->view("layout/header"); ?>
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
                                User Log : <?= ucfirst($user->firstname) . ' ' . ucfirst($user->lastname) . " (" . $user->email . ")" ?>
                            </h3>
                            <a href="<?=site_url('admin/digital-twin-new/users')?>" class="float-right btn btn-primary m-3">Back</a>
                        </div>
                    </div>
                </div>
                <?php $this->load->view("layout/flash_messages"); ?>
            </div>

            <div class="m-portlet m-portlet--tab">
                <div class="m-portlet__body">
                    <table class="table-bordered display nowrap no-footer dataTable" id="sample_1" style="width: 100%;">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Time Stamp</th>
                                <th>IP Address</th>
                                <th class="text-center">Operation</th>
                                <th>Changed By</th>
                                <th>Change Log</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            foreach ($log_data as $value) :
                            ?>
                                <tr>
                                    <td><?= $value->id ?></td>
                                    <td><?= date("d-m-y H:i:s", strtotime($value->created_at)) ?></td>
                                    <td><?= $value->ip_address ?></td>
                                    <td class="text-center"><?=ucfirst($value->operation)?></td>
                                    <td><?= nl2br($value->changed_by . ' - ' . $value->changed_by_name."\n (".$value->changed_by_email.")") ?></td>
                                    <td class="scrollable-td">
                                        <?php
                                        $changeLog = json_decode($value->change_log);

                                        foreach ($changeLog as $field => $values) {
                                            echo nl2br("Field: " . ucfirst(str_replace('_', ' ', $field)) . "\n");
                                            echo nl2br("Old Value: " . $values->old_value . "\n");
                                            echo nl2br("New Value: " . $values->new_value . "\n\n");
                                        }
                                        ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view("layout/DatatableJsCss"); ?>
<script type="text/javascript">
    $('#sample_1').dataTable({
        order: [],
        dom: 'lBfrtip',
        "bSort": false,
        pageLength: 10,
        scrollX: true,
        autoWidth: false, // Disable auto width
        buttons: [{
            extend: 'excel',
            text: 'Excel', // Optional: Set the button text
            filename: 'UserLog-<?= date("d-m-Y") ?>', // Rename the exported file
            title: 'User Log', // Optional: Set the sheet title
            exportOptions: {
                format: {
                    body: function(data, row, column, node) {
                        // Replace newline characters with Excel's accepted line breaks
                        return data.replace(/\n/g, '\r\n');
                    }
                }
            }
        }, ]
    });
</script>