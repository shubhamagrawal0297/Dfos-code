<!-- @mitesh@09012026#secondaryformtabularview -->
<?php if (!empty($secondary_form_list)): ?>
    <div class="table-container">
        <table class="table activity-table">
            <thead>
                <tr>
                    <th>Form Name</th>
                    <th><?=isset($dynamic_labels->ticket_no_list)?$dynamic_labels->ticket_no_list:'Ticket No'?></th>
                    <th><?=isset($dynamic_labels->audit_date_list)?$dynamic_labels->audit_date_list:'Audit Date'?></th>
                    <th>Audit Details</th>
                    <th><?=isset($dynamic_labels->submitted_by_list)?$dynamic_labels->submitted_by_list:'Submitted By'?></th>
                    <th>Answer</th>
                    <?php if (!empty($showNextSecondaryFormColumn)): ?>
                    <th><?= htmlspecialchars($nextSecondaryFormColumnLabel ?? 'Next Secondary Form', ENT_QUOTES, 'UTF-8') ?></th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody class="activity_list_data">
                <?php
                $this->load->view('form_via_form/webaudit/tasktome/task_to_me_secondary_form_list_table_view_tbody', [
                    'secondary_form_list' => $secondary_form_list,
                    'dynamic_labels' => $dynamic_labels,
                    'filter_status' => $filter_status ?? 1,
                    'showNextSecondaryFormColumn' => $showNextSecondaryFormColumn ?? false,
                    'nextSecondaryFormColumnLabel' => $nextSecondaryFormColumnLabel ?? '',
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
