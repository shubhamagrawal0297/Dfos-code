<?php if (!empty($audit_form_dynamic_buttons)): ?>
    <?php foreach ($audit_form_dynamic_buttons as $audit_dynamic_button): ?>
        <?php
        //@kiran@05072024#botforbutton - BOT button 
        if ($audit_dynamic_button->button_url_type == 2):
        ?>
            <a href='javascript:void(0)' data-id="<?= $audit_dynamic_button->modules_url_id ?>"
                class="btn btn-dark float-right btn-dynamic ml-3 mr-3 botApibutton">
                <?= $audit_dynamic_button->title ?></a>
        <?php
        elseif ($audit_dynamic_button->disp_new_tab == 2):
        ?>
            <a href='javascript:void(0)' style="margin-top: -5px;" data-url="<?= $audit_dynamic_button->url ?>"
                class="btn btn-dark float-right btn-dynamic mb-2 mr-3 api-button">
                <?= $audit_dynamic_button->title ?> </a>
        <?php
        else:
            //@kiran@29122025 - Improvement - Button URL : question_answer_id to be passed as a new parameter using question mark
            $audit_dynamic_button->linked_mainaudit_id = $linked_mainaudit_id;
            $audit_dynamic_button->fvf_main_audit_id = $fvf_main_audit_id;
            $audit_dynamic_button->url = $this->FormViaFormMainModel->getButtonURLquestionAnswerID($audit_dynamic_button);
            //end@kiran@29122025
        ?>
            <a href='<?= $audit_dynamic_button->url ?>' style="margin-top: -5px;"
                class="btn btn-dark float-right mb-2 mr-3" <?= $audit_dynamic_button->disp_new_tab == 1 ? 'target="_blank" rel="noopener noreferrer"' : '' ?>> <?= $audit_dynamic_button->title ?> </a>
        <?php
        endif;
        ?>

    <?php endforeach; ?>
<?php endif; ?>