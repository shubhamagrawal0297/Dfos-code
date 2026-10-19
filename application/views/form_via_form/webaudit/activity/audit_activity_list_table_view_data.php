<!-- #@mitesh@07102025#ActivityScreenTableView -->
<?php if (!empty($activity_list)): ?>
    <div class="table-container">
        <table class="table table-bordered table-stripe activity-table">
            <thead>
                <tr>
                    <th>Form Name</th>
                    <th>Status</th>
                    <th><?=isset($dynamic_labels->ticket_no_list)?$dynamic_labels->ticket_no_list:'Ticket No'?></th>
                    <th><?=isset($dynamic_labels->audit_date_list)?$dynamic_labels->audit_date_list:'Audit Date'?></th>
                    <th>Audit Details</th>
                    <th><?=isset($dynamic_labels->submitted_by_list)?$dynamic_labels->submitted_by_list:'Submitted By'?></th>
                    <th>Answer</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody class="activity_list_data">
                <?php
                $this->load->view('form_via_form/webaudit/activity/audit_activity_list_table_view_tbody');
                ?>
            </tbody>
        </table>
        <div id="scrollSentinel"></div>
    </div>
<?php else: ?>
    <div class="col-md-12">
        <div class="activity-empty-state no-record-div">
            <img src="<?=site_url();?>assets/image_used/No_record_found.jpg" alt="No records found" />
        </div>
    </div>
<?php endif; ?>
