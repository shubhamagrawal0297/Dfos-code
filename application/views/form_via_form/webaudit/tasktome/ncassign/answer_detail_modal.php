<!-- //@kiran@29092025#ncassigntab_itc - Answer detail model -->
<?php $this->load->view('form_via_form/webaudit/tasktome/ncassign/sf_ncassign_modal_styles'); ?>
<style>
    .select2-dropdown {
        z-index: 100000;
    }
</style>
<div class="modal fade sf-formname-modal sf-ncassign-modal sf-ncassign-modal--wide" id="answerdetailmodal_<?= $fvf_main_ans_id ?>" tabindex="-1" role="dialog" aria-labelledby="answerdetailmodalLabel_<?= $fvf_main_ans_id ?>" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content sf-formname-modal__content">
            <div class="modal-header sf-formname-modal__header">
                <div class="sf-formname-modal__header-inner">
                    <div class="sf-formname-modal__icon">
                        <img src="<?= site_url(); ?>assets/image_used/view.svg" width="20" alt="">
                    </div>
                    <div>
                        <h3 class="modal-title sf-formname-modal__title" id="answerdetailmodalLabel_<?= $fvf_main_ans_id ?>">Answer Detail</h3>
                        <p class="sf-formname-modal__subtitle">Review checkpoint details and NC assignment history</p>
                    </div>
                </div>
                <button type="button" class="close sf-formname-modal__close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body sf-formname-modal__body">
                <?php
                if (!empty($answerData)) :
                    $qnAnswerData = $answerData->question_answers[0] ?? null;
                ?>
                    <div class="sf-ncassign-modal__detail-grid">
                        <div class="sf-ncassign-modal__detail-item">
                            <strong>Section Name</strong>
                            <span class="sf-ncassign-modal__detail-value"><?= htmlspecialchars($answerData->fvf_section_name ?? '') ?></span>
                        </div>
                        <div class="sf-ncassign-modal__detail-item">
                            <strong>Question Name</strong>
                            <span class="sf-ncassign-modal__detail-value"><?= htmlspecialchars($qnAnswerData->fvf_main_field_name ?? '') ?></span>
                        </div>
                        <div class="sf-ncassign-modal__detail-item">
                            <strong>Max score</strong>
                            <span class="sf-ncassign-modal__detail-value"><?= htmlspecialchars($qnAnswerData->fvf_max_question_number ?? '') ?></span>
                        </div>
                        <div class="sf-ncassign-modal__detail-item">
                            <strong>Observation by</strong>
                            <span class="sf-ncassign-modal__detail-value"><?= htmlspecialchars($qnAnswerData->answer_submitted_by_name ?? '') ?></span>
                        </div>
                        <div class="sf-ncassign-modal__detail-item">
                            <strong>Observation</strong>
                            <span class="sf-ncassign-modal__detail-value"><?= htmlspecialchars($qnAnswerData->answer_remark ?? '') ?></span>
                        </div>
                        <?php if (!empty($qnAnswerData->answer_image)) : ?>
                            <div class="sf-ncassign-modal__detail-item">
                                <strong>Answer Image</strong>
                                <span class="sf-ncassign-modal__detail-value">
                                    <?php
                                    $multi_ans = explode(',', $qnAnswerData->answer_image);
                                    foreach ($multi_ans as $img) :
                                    ?>
                                        <img src="<?= htmlspecialchars($img) ?>" alt="Answer Image" style="max-width:20%;width:20%;height:auto;margin-right:8px;">
                                    <?php endforeach; ?>
                                </span>
                            </div>
                        <?php endif; ?>

                        <?php if ($qnAnswerData->answer_attachment && $qnAnswerData->answer_attachment_fileurl) : ?>
                            <div class="sf-ncassign-modal__detail-item">
                                <strong>Attachment</strong>
                                <span class="sf-ncassign-modal__detail-value">
                                    <a href="<?= $qnAnswerData->answer_attachment_fileurl; ?>" target="_blank" rel="noopener noreferrer">View Attachment</a>
                                </span>
                            </div>
                        <?php endif; ?>
                    </div>

                    <?php if (!empty($qnAnswerData->option_audit)) : ?>
                        <div class="sf-ncassign-modal__detail-grid">
                            <ul style="list-style: none;padding-left:0;margin:0;" class="mb-0">
                                <?php foreach ($qnAnswerData->option_audit as $sub) : ?>
                                    <li class="sf-ncassign-modal__detail-item"><strong>Question</strong> <span class="sf-ncassign-modal__detail-value"><?= htmlspecialchars($sub->opt_question_name) ?></span></li>
                                    <li class="sf-ncassign-modal__detail-item mb-2"><span class="sf-ncassign-modal__detail-value"><?= htmlspecialchars($sub->fvf_main_op_quest_answer) ?></span></li>
                                    <?php foreach ($sub->next_level_question_data as $nextlevel) : ?>
                                        <li class="sf-ncassign-modal__detail-item"><strong>Question</strong> <span class="sf-ncassign-modal__detail-value"><?= htmlspecialchars($nextlevel->opt_question_name) ?></span></li>
                                        <li class="sf-ncassign-modal__detail-item mb-2"><span class="sf-ncassign-modal__detail-value"><?= htmlspecialchars($nextlevel->fvf_main_op_quest_answer) ?></span></li>
                                    <?php endforeach; ?>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <?php if ($qnAnswerData->is_nc_marked) : ?>
                        <?php
                        $task_assigned_by = isset($qnAnswerData->task_assigned_by) && $qnAnswerData->task_assigned_by ? $qnAnswerData->task_assigned_by->name : '';
                        $task_responsibility_name = isset($qnAnswerData->task_responsibility_name) && $qnAnswerData->task_responsibility_name ? $qnAnswerData->task_responsibility_name->name : '';
                        ?>
                        <div class="sf-ncassign-modal__detail-table-wrap">
                            <table class="table sf-ncassign-detail-table">
                                <thead>
                                    <tr>
                                        <?php if ($task_assigned_by) : ?><th>Assigned By</th><?php endif; ?>
                                        <?php if ($task_responsibility_name) : ?><th>Responsibility</th><?php endif; ?>
                                        <?php if ($qnAnswerData->task_target_date) : ?><th>Target Date</th><?php endif; ?>
                                        <?php if ($qnAnswerData->task_remark) : ?><th>NC Remark</th><?php endif; ?>
                                        <?php
                                        if (!empty($qnAnswerData->nc_closuredata)) :
                                            foreach ($qnAnswerData->nc_closuredata as $closureData) :
                                        ?>
                                            <th><?= $closureData->fvf_main_field_name; ?></th>
                                        <?php endforeach; endif; ?>
                                        <?php if ($qnAnswerData->task_status_name) : ?><th>NC Status</th><?php endif; ?>
                                        <?php if ($qnAnswerData->task_completion_date) : ?><th>Completion Date</th><?php endif; ?>
                                        <?php if (!empty($qnAnswerData->task_completion_image)) : ?><th class="text-center">Completion Image</th><?php endif; ?>
                                        <?php if (!empty($qnAnswerData->nc_approvaldata)) : ?>
                                            <th class="text-center">Status</th>
                                            <th class="text-center">Action By</th>
                                            <th class="text-center">Remark</th>
                                            <th class="text-center">Date</th>
                                        <?php endif; ?>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <?php if ($task_assigned_by) : ?><td><?= $task_assigned_by; ?></td><?php endif; ?>
                                        <?php if ($task_responsibility_name) : ?><td><?= $task_responsibility_name; ?></td><?php endif; ?>
                                        <?php if ($qnAnswerData->task_target_date) : ?><td><?= $qnAnswerData->task_target_date; ?></td><?php endif; ?>
                                        <?php if ($qnAnswerData->task_remark) : ?><td><?= $qnAnswerData->task_remark; ?></td><?php endif; ?>
                                        <?php
                                        if (!empty($qnAnswerData->nc_closuredata)) :
                                            foreach ($qnAnswerData->nc_closuredata as $closureData) :
                                        ?>
                                            <td><?= $closureData->answer; ?></td>
                                        <?php endforeach; endif; ?>
                                        <?php if ($qnAnswerData->task_status_name) : ?><td><?= $qnAnswerData->task_status_name; ?></td><?php endif; ?>
                                        <?php if ($qnAnswerData->task_completion_date) : ?><td><?= $qnAnswerData->task_completion_date; ?></td><?php endif; ?>
                                        <?php if (!empty($qnAnswerData->task_completion_image)) : ?>
                                            <td class="text-center">
                                                <img title="Click here to preview"
                                                    onclick="showDetails('<?= $qnAnswerData->task_completion_image; ?>')"
                                                    style="border: 1px solid #dbe3ee; border-radius: 8px; cursor: pointer;"
                                                    src="<?= $qnAnswerData->task_completion_image; ?>" width="100" height="100">
                                            </td>
                                        <?php endif; ?>
                                        <?php if (!empty($qnAnswerData->nc_approvaldata)) : ?>
                                            <td class="text-center"><?= $qnAnswerData->nc_approvaldata->nc_approve_status == 1 ? 'Approved' : 'Rejected'; ?></td>
                                            <td class="text-center"><?= $qnAnswerData->nc_approvaldata->nc_approvedby_name; ?></td>
                                            <td class="text-center"><?= $qnAnswerData->nc_approvaldata->nc_approver_remark; ?></td>
                                            <td class="text-center"><?= $qnAnswerData->nc_approvaldata->nc_approval_date; ?></td>
                                        <?php endif; ?>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>

                <?php else : ?>
                    <div class="sf-ncassign-modal__detail-item">No answer details available.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
