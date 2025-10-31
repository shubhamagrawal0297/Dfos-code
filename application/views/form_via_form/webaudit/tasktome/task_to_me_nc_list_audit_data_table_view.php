<!-- #@kiran@30102025#ncauditstableview -->
<style>
    .table-ncaudit-list thead th:nth-child(1),
    .table-ncaudit-list tbody td:nth-child(1) {
        width: 300px !important; /* Adjust width as needed */
        min-width: 300px !important;
        max-width: 300px !important;
        word-wrap: break-word;
        white-space: normal !important;
    }
</style>
<?php if (!empty($nc_list)): ?>
    <div class="table-container">
        <table class="table table-bordered table-stripe table-ncaudit-list">
            <thead>
                <tr>
                    <th>Form Name</th>
                    <th><?=isset($dynamic_labels->ticket_no_list)?$dynamic_labels->ticket_no_list:'Ticket No'?></th>
                    <th><?=isset($dynamic_labels->audit_date_list)?$dynamic_labels->audit_date_list:'Audit Date'?></th>
                    <th>Audit Details</th>
                    <th><?=isset($dynamic_labels->submitted_by_list)?$dynamic_labels->submitted_by_list:'Submitted By'?></th>
                    <th>Answer</th>
                </tr>
            </thead>
            <tbody class="activity_list_data">
                <?php
                $this->load->view('form_via_form/webaudit/tasktome/task_to_me_nc_list_table_view_tbody', [
                    'nc_list' => $nc_list,
                    'dynamic_labels' => $dynamic_labels
                ]);
                ?>
            </tbody>
        </table>
    </div>
<?php else: ?>
    <div class="col-md-12">
        <div class="no-record-div">
            <img src="<?=site_url();?>assets/image_used/No_record_found.jpg" />
        </div> 
    </div>
<?php endif; ?>
