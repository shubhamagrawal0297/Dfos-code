<!-- //@kiran@29092025#ncassigntab_itc - Answer detail model -->
<style>
    .select2-dropdown {
        z-index: 100000;
    }
</style>
<div class="modal fade" id="answerdetailmodal_<?= $fvf_main_ans_id ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document" style="max-width: 700px;">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Approve NC</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <?php 
                    if (!empty($answerData)): 
                        $qnAnswerData = $answerData->question_answers[0] ?? null;
                ?>
                    <div class="mb-2">
                        <strong>Section Name:</strong> <?= htmlspecialchars($answerData->fvf_section_name ?? '') ?>
                    </div>
                    <div class="mb-2">
                        <strong>Question Name:</strong> <?= htmlspecialchars($qnAnswerData->fvf_main_field_name ?? '') ?>
                    </div>
                    <div class="mb-2">
                        <strong>Max score:</strong> <?= htmlspecialchars($qnAnswerData->fvf_max_question_number ?? '') ?>
                    </div>
                    <div class="mb-2">
                        <strong>Observation by:</strong> <?= htmlspecialchars($qnAnswerData->answer_submitted_by_name ?? '') ?>
                    </div>
                    <div class="mb-2">
                        <strong>Obsevation:</strong> <?= htmlspecialchars($qnAnswerData->answer_remark ?? '') ?>
                    </div>
                    <?php if (!empty($qnAnswerData->answer_image)): ?>
                        <div class="mb-2">
                        <strong>Answer Image:</strong><br>
                        <?php 
                            $multi_ans = explode(',', $qnAnswerData->answer_image);
                            foreach($multi_ans as $img): 
                        ?>
                            <img src="<?= htmlspecialchars($img) ?>" alt="Answer Image" style="max-width:20%;width:20%;height:auto;">
                        <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($qnAnswerData->answer_attachment && $qnAnswerData->answer_attachment_fileurl) : ?>
                        <div class="mb-2">
                            <strong>Attachment : </strong>
                            <?php
                            if (!empty($qnAnswerData->answer_attachment_fileurl)) {
                            ?>
                                <a href="<?= $qnAnswerData->answer_attachment_fileurl; ?>" target="_blank">View Attachment</a>
                            <?php
                            }
                            ?>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($qnAnswerData->option_audit)): ?>
                        <div class="mb-2">
                            <ul style="list-style: none;padding-left:0px;" class="mb-2">
                                <?php foreach ($qnAnswerData->option_audit as $sub): ?>
                                    <li><b>Question</b> : <?= htmlspecialchars($sub->opt_question_name) ?></li>
                                    <li class="mb-2"><?= htmlspecialchars($sub->fvf_main_op_quest_answer) ?></li>
                                    
                                    <?php foreach ($sub->next_level_question_data as $nextlevel): ?>
                                        <li><b>Question</b> : <?= htmlspecialchars($nextlevel->opt_question_name) ?></li>
                                        <li class="mb-2"><?= htmlspecialchars($nextlevel->fvf_main_op_quest_answer) ?></li>
                                    <?php endforeach; ?>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <?php if ($qnAnswerData->is_nc_marked): ?>
                        <?php
                            $task_assigned_by        = isset($qnAnswerData->task_assigned_by) && $qnAnswerData->task_assigned_by ? $qnAnswerData->task_assigned_by->name : '';
                            $task_responsibility_name = isset($qnAnswerData->task_responsibility_name) && $qnAnswerData->task_responsibility_name ? $qnAnswerData->task_responsibility_name->name : '';
                        ?>
                        <table class="table table-bordered table-sm table-responsive mt-2 mb-2">
                            <thead class="table-dark text-white">
                                <tr>
                                    <?php if ($task_assigned_by): ?>
                                        <th>Assigned By</th>
                                    <?php endif; ?>

                                    <?php if ($task_responsibility_name): ?>
                                        <th>Responsibility</th>
                                    <?php endif; ?>

                                    <?php if ($qnAnswerData->task_target_date): ?>
                                        <th>Target Date</th>
                                    <?php endif; ?>

                                    <?php if ($qnAnswerData->task_remark): ?>
                                        <th>Remark</th>
                                    <?php endif; ?>

                                    <!-- //@kiran@25092025#ShowTaskDetailsInAuditDetail - Show approval and NC closure data -->
                                    <?php 
                                        if(!empty($qnAnswerData->nc_closuredata)) : 
                                            foreach($qnAnswerData->nc_closuredata as $nckey => $closureData):
                                    ?>
                                        <th><?=$closureData->fvf_main_field_name;?>
                                    <?php endforeach; endif;?>
                                    <!-- end -->

                                    <?php if ($qnAnswerData->task_status_name): ?>
                                        <th>Status</th>
                                    <?php endif; ?>

                                    <?php if ($qnAnswerData->task_completion_date): ?>
                                        <th>Completion Date</th>
                                    <?php endif; ?>
                                    
                                    <?php if (!empty($qnAnswerData->task_completion_image)): ?>
                                        <th class="text-center">Completion Image</th>
                                    <?php endif; ?>

                                    <!-- //@kiran@25092025#ShowTaskDetailsInAuditDetail - NC Show approval -->
                                    <?php 
                                        if(!empty($qnAnswerData->nc_approvaldata)) : 
                                    ?>
                                        <th class="text-center">Approval status</th>
                                        <th class="text-center">Approval by</th>
                                        <th class="text-center">Approval remark</th>
                                        <th class="text-center">Approval date</th>
                                    <?php endif;?>
                                    <!-- end -->
                                    
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <?php if ($task_assigned_by): ?>
                                        <td><?= $task_assigned_by; ?></td>
                                    <?php endif; ?>

                                    <?php if ($task_responsibility_name): ?>
                                        <td><?= $task_responsibility_name; ?></td>
                                    <?php endif; ?>

                                    <?php if ($qnAnswerData->task_target_date): ?>
                                        <td><?= $qnAnswerData->task_target_date; ?></td>
                                    <?php endif; ?>

                                    <?php if ($qnAnswerData->task_remark): ?>
                                        <td><?= $qnAnswerData->task_remark; ?></td>
                                    <?php endif; ?>

                                    <!-- //@kiran@25092025#ShowTaskDetailsInAuditDetail - Show approval and NC closure data -->
                                    <?php
                                        if(!empty($qnAnswerData->nc_closuredata)) : 
                                            foreach($qnAnswerData->nc_closuredata as $nckey => $closureData):
                                    ?>
                                        <th><?=$closureData->answer;?>
                                    <?php endforeach; endif;?>
                                    <!-- end -->

                                    <?php if ($qnAnswerData->task_status_name): ?>
                                        <td><?= $qnAnswerData->task_status_name; ?></td>
                                    <?php endif; ?>

                                    <?php if ($qnAnswerData->task_completion_date): ?>
                                        <td><?= $qnAnswerData->task_completion_date; ?></td>
                                    <?php endif; ?>

                                    <?php if (!empty($qnAnswerData->task_completion_image)): ?>
                                        <td class="text-center">
                                            <img title="Click here to preview"
                                                onclick="showDetails('<?= $qnAnswerData->task_completion_image; ?>')"
                                                style="border: 1px solid black; cursor: pointer;"
                                                src="<?= $qnAnswerData->task_completion_image; ?>" width="100" height="100">
                                        </td>
                                    <?php endif; ?>

                                    <!-- //@kiran@25092025#ShowTaskDetailsInAuditDetail - NC Show approval -->
                                    <?php 
                                        if(!empty($qnAnswerData->nc_approvaldata)) : 
                                    ?>
                                        <td class="text-center"><?=$qnAnswerData->nc_approvaldata->nc_approve_status == 1 ? 'Approved' : 'Rejected';?></td>
                                        <td class="text-center"><?=$qnAnswerData->nc_approvaldata->nc_approvedby_name;?></td>
                                        <td class="text-center"><?=$qnAnswerData->nc_approvaldata->nc_approver_remark;?></td>
                                        <td class="text-center"><?=$qnAnswerData->nc_approvaldata->nc_approval_date;?></td>
                                    <?php endif;?>
                                    <!-- end -->
                                    
                                </tr>
                            </tbody>
                        </table>
                    <?php endif; ?>

                <?php else: ?>
                    <div class="mb-2">No answer details available.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>