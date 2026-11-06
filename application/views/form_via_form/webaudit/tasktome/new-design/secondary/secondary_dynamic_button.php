<!-- @kiran@06022026#secondaryformnewui -->
<?php if (!empty($secondary_dynamic_buttons)) : ?>
<div class="ttm-secondary-detail-dynamic-actions">
    <div class="dynamic-buttons">
        <?php foreach ($secondary_dynamic_buttons as $btn) : ?>
            <?php if ($btn->button_url_type == 2) : ?>
                <a href="javascript:void(0)"
                   data-id="<?= $btn->modules_url_id ?>"
                   class="btn btn-dark btn-dynamic botApibutton">
                    <?= $btn->title ?>
                </a>
            <?php elseif ($btn->disp_new_tab == 2) : ?>
                <a href="javascript:void(0)"
                   data-url="<?= $btn->url ?>"
                   class="btn btn-dark btn-dynamic api-button">
                    <?= $btn->title ?>
                </a>
            <?php else :
                $btn->linked_mainaudit_id = $linked_mainaudit_id;
                $btn->fvf_main_audit_id  = $fvf_main_audit_id;
                $btn->url = $this->FormViaFormMainModel
                                ->getButtonURLquestionAnswerID($btn);
            ?>
                <a href="<?= $btn->url ?>"
                   class="btn btn-dark btn-dynamic"
                   <?= $btn->disp_new_tab == 1 ? 'target="_blank" rel="noopener noreferrer"' : '' ?>>
                    <?= $btn->title ?>
                </a>
            <?php endif; ?>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>
