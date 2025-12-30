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
            //@kiran@29122025 - Improvement - Button URL : question_answer_id to be passed as a new parameter using question mark - Sample url https://web.dfos.co/hri/admin/data/model/data/edit/1?question_id=3433&&audit_id={audit_id}&question_answer_id={question_answer_id}
            $url_audit_id = $linked_mainaudit_id ?? ($fvf_main_audit_id ?: 0);
            $url_contains_placeholders = strpos($audit_dynamic_button->url, "{audit_id}") !== false 
                && strpos($audit_dynamic_button->url, "question_id") !== false 
                && strpos($audit_dynamic_button->url, "{question_answer_id}") !== false;
            if ($url_contains_placeholders && $url_audit_id > 0) 
            {
                // Extract question_id from URL first
                $question_id = 0;
                if (preg_match('/[?&]question_id=(\d+)/', $audit_dynamic_button->url, $matches)) {
                    $question_id = (int)$matches[1];
                }

                // Get question answer ID from database
                $buttonAnsData = $this->db->select("fvf_main_ans_id,answer")
                    ->from("form_via_form_main_audit_answers")
                    ->where("fvf_main_audit_id", $url_audit_id)
                    ->where("fvf_main_field_id", $question_id)
                    ->get()
                    ->row();
                $question_answer_id = $buttonAnsData->answer ?? 0;
                
                if($question_answer_id !== ''){
                    // Replace placeholders
                    $audit_dynamic_button->url = str_replace(
                        ["{audit_id}", "{question_id}", "{question_answer_id}"],
                        [$url_audit_id, $question_id, $question_answer_id],
                        $audit_dynamic_button->url
                    );
                }
            }
            //end@kiran@29122025
        ?>
            <a href='<?= $audit_dynamic_button->url ?>' style="margin-top: -5px;"
                class="btn btn-dark float-right mb-2 mr-3" <?= $audit_dynamic_button->disp_new_tab == 1 ? 'target="_blank"' : '' ?>> <?= $audit_dynamic_button->title ?> </a>
        <?php
        endif;
        ?>

    <?php endforeach; ?>
<?php endif; ?>