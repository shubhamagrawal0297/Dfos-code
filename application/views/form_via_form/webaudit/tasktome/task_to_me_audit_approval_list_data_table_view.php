<!-- #@bhavesh@08022026#Audit Approval Table View -->
<?php if (!empty($approvals)): ?>
    <div class="table-container">
        <table class="table activity-table">
            <thead>
                <tr>
                    <?php if($approvals[0]->approve_status == 0): ?>
                    <th class="th-checkbox-col">
                        <input type="checkbox" id="approvalSelectAll" class="approval_select_all" title="Select all" aria-label="Select all">
                    </th>
                    <?php endif; ?>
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
                $this->load->view('form_via_form/webaudit/tasktome/task_to_me_audit_approval_list_data_table_view_tbody', [
                    'approvals' => $approvals,
                    'dynamic_labels' => $dynamic_labels,
                ]);
                ?>
            </tbody>
        </table>
        <div id="scrollSentinel"></div>
    </div>
<?php else: ?>
    <div class="col-md-12">
        <div class="no-record-div">
            <img src="<?=site_url();?>assets/image_used/No_record_found.jpg" />
        </div> 
    </div>
<?php endif; ?>
