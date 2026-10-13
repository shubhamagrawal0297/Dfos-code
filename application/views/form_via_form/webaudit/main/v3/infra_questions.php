<?php


$infra_answers = $other_data ? $other_data->audit_data : ''; //@mitesh@saveasdraft@09072024
?>
<!-- Infra question div -->
<div class="col-md-12">
    <div class="infraselection row">

        <?php if (!empty($other_data) && $other_data->is_fvf_main_site) : ?>
            <!-- Setup Infra - Site selection -->
            <div class="form-group col-md-4 mt-3">
                <?php
                $siteValue = $infra_answers ? $infra_answers->site_id : ''; //@mitesh@saveasdraft@09072024
                ?>
                <label><?= $other_data->infra_label->site; ?></label>
                <select class="infra_question form-control DynamicSelect" name="site_id" id="infra_siteid" required style="width: 100%;">
                    <option value="">Select Site</option>
                    <?php
                    $sitecount = count($sitelist);
                    foreach ($sitelist as $key => $value) { ?>
                        <option <?= $siteValue == $value->site_id ? 'selected' : '' ?> value="<?= $value->site_id; ?>" <?= $sitecount == 1 ? "selected" : ""; ?>><?= $value->site_name; ?></option>
                    <?php } ?>
                </select>
            </div>
        <?php endif;
        ?>

        <?php if (!empty($other_data) && $other_data->is_fvf_main_plant) : ?>
            <div class="form-group col-md-4 mt-3">
                <!-- Setup Infra - Plant selection -->
                <?php
                $plantValue = $infra_answers ? $infra_answers->plant_id : ''; //@mitesh@saveasdraft@09072024
                 if(empty($plantlist))
                 {
                    $plantlist =[];
                 }
                
                ?>
                <label><?= $other_data->infra_label->plant; ?></label>
                <select class="infra_question form-control DynamicSelect" name="plant_id" id="infra_plantid" required style="width: 100%;">
                    <?php if  (  count($plantlist) != 1) : ?>
                        <option value="">Select Plant</option>
                    <?php endif; ?>

                    <?php foreach ($plantlist as $key => $value) { ?>
                        <option <?= $plantValue == $value->plant_id ? 'selected' : '' ?> value="<?= $value->plant_id; ?>"><?= $value->plant_name; ?></option>
                    <?php } ?>
                </select>
            </div>
        <?php endif; 
        ?>
        <?php if (!empty($other_data) && $other_data->is_fvf_main_area) : ?>
            <div class="form-group col-md-4 mt-3">
                <!-- Setup Infra - Area selection -->
                <?php
                $areaValue = $infra_answers ? $infra_answers->area_id : ''; //@mitesh@saveasdraft@09072024
                if(empty($arealist))
                {
                    $arealist =[];
                }
                ?>
                <label><?= $other_data->infra_label->area; ?></label>
                <select class="infra_question form-control DynamicSelect" name="area_id" id="infra_areaid" required style="width: 100%;">

                    <?php if (count($arealist) != 1) : ?>
                        <option value="">Select Area</option>
                    <?php endif; ?>

                    <?php foreach ($arealist as $key => $value) { ?>
                        <option <?= $areaValue == $value->department_id ? 'selected' : '' ?> value="<?= $value->department_id; ?>"><?= $value->department_name; ?>
                        </option>
                    <?php } ?>
                </select>
            </div>
        <?php endif; ?>

        <?php if (!empty($other_data) && $other_data->is_fvf_main_line) : ?>
            <div class="form-group col-md-4 mt-3">
                <!-- Setup Infra - Line selection -->
                <?php
                $lineValue = $infra_answers ? $infra_answers->line_id : ''; //@mitesh@saveasdraft@09072024
                if(empty($linelist))
                {
                    $linelist =[];
                }
                
                ?>
                <label><?= $other_data->infra_label->line; ?></label>
                <select class="infra_question form-control DynamicSelect" name="line_id" id="infra_lineid" required style="width: 100%;">

                    <?php if (count($linelist) != 1) : ?>
                        <option value="">Select Line</option>
                    <?php endif; ?>

                    <?php foreach ($linelist as $key => $value) { ?>
                        <option <?= $lineValue == $value->line_id ? 'selected' : '' ?> value="<?= $value->line_id; ?>"><?= $value->line_name; ?></option>
                    <?php } ?>
                </select>
            </div>
        <?php endif; ?>

        <?php if (!empty($other_data) && $other_data->is_fvf_main_resource) : ?>
            <div class="form-group col-md-4 mt-3">
                <!-- Setup Infra - Resource selection -->
                <?php
                $resourceLabel = $other_data->fvf_main_resource_question?$other_data->fvf_main_resource_question:($other_data->infra_label->resource ? $other_data->infra_label->resource : 'Resource');
                $resourceQuestionValue = $infra_answers ? $infra_answers->resource_question : ''; //@mitesh@saveasdraft@09072024
                ?>
                <input class="infra_question" type="hidden" name="resource_question" value="<?= $other_data->fvf_main_resource_question; ?>">
                <label><?= $resourceLabel; ?></label>
                <select class="infra_question form-control DynamicSelect" name="resource_id" id="infra_resourceid" required style="width: 100%;">

                    <?php if (!$resourcelist || count($resourcelist) != 1) : ?>
                        <option value="">Select <?= $resourceLabel; ?></option>
                    <?php endif; ?>

                    <?php foreach ($resourcelist as $key => $value) { ?>
                        <option <?= $resourceQuestionValue == $value->resource_id ? 'selected' : '' ?> value="<?= $value->resource_id; ?>" <?= (!empty($location_id) && $location_id == $value->resource_id ? 'selected' : ''); ?>>
                            <?= $value->resource_name; ?></option>
                    <?php } ?>

                </select>
            </div>
        <?php endif; ?>

        <?php if (!empty($other_data) && $other_data->is_fvf_main_subresource) : ?>
            <div class="form-group col-md-4 mt-3">
                <!-- Setup Infra - Sub Resource selection -->
                <?php
                $subResourceLabel = $other_data->fvf_main_subresource_question?$other_data->fvf_main_subresource_question:($other_data->infra_label->subresource ? $other_data->infra_label->subresource : 'Sub Resource');
                $subResourceValue = $infra_answers ? $infra_answers->subresource_id : ''; //@mitesh@saveasdraft@09072024
                ?>
                <input class="infra_question" type="hidden" name="subresource_question" value="<?= $other_data->fvf_main_subresource_question; ?>">
                <label><?= $subResourceLabel; ?></label>
                <select class="infra_question form-control DynamicSelect" name="subresource_id" id="infra_subresourceid" required style="width: 100%;">

                    <?php if (!$subresourcelist || count($subresourcelist) != 1) : ?>
                        <option value="">Select <?= $other_data->infra_label->subresource; ?></option>
                    <?php endif; ?>

                    <?php foreach ($subresourcelist as $key => $value) { ?>
                        <option <?= $subResourceValue == $value->subresource_id ? 'selected' : '' ?> value="<?= $value->subresource_id; ?>"><?= $value->subresource_name; ?>
                        </option>
                    <?php } ?>

                </select>
            </div>
        <?php endif; ?>

        <?php if (!empty($other_data) && $other_data->is_fvf_main_proxydate) : ?>
            <div class="form-group col-md-4 mt-3">
                <!-- Setup Infra - Proxy date selection -->
                <input class="infra_question" type="hidden" name="proxydate_question" value="<?= $other_data->fvf_main_proxydate_question; ?>">
                <!-- //@mitesh@11072024-To identify if proxy_date is Month selected or date selected -->
                <input class="infra_question" type="hidden" name="is_fvf_main_proxydate" value="<?= $other_data->is_fvf_main_proxydate; ?>">
                <label><?= $other_data->fvf_main_proxydate_question ? $other_data->fvf_main_proxydate_question : ($other_data->is_fvf_main_proxydate == 1 ? 'Select Month' : 'Select Date'); ?></label>
                <?php
                if ($other_data->is_fvf_main_proxydate == 1) //@mitesh@11072024-Proxy date selection == 1 => show month selection
                {
                    $proxyDateValue = $infra_answers ? date("Y-m", strtotime($infra_answers->proxy_date)) : ''; //@mitesh@saveasdraft@09072024
                ?>
                    <input id="monthInput" class="infra_question form-control" name="proxy_date" type="text" onfocus="(this.type='month')" placeholder="Select Month" onblur="if(!this.value)this.type='text'" value="<?= $proxyDateValue; ?>" required>
                <?php
                } else if ($other_data->is_fvf_main_proxydate == 2) //@mitesh@11072024-Proxy date selection == 2 => show date selection
                {
                    $proxyDateValue = $infra_answers ? date("Y-m-d", strtotime($infra_answers->proxy_date)) : ''; //@mitesh@saveasdraft@09072024
                ?>
                    <input class="infra_question form-control" name="proxy_date" type="date" onfocus="(this.type='date')" placeholder="Select Date" value="<?= $proxyDateValue; ?>" required>
                <?php
                }
                ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($other_data) && $other_data->is_fvf_main_sku) : ?>
            <div class="form-group col-md-4 mt-3">
                <!-- Setup Infra - SKU selection -->
                <?php
                $skuValue = $infra_answers ? $infra_answers->sku_id : ''; //@mitesh@saveasdraft@09072024
                ?>
                <input class="infra_question" type="hidden" name="sku_question" value="<?= $other_data->fvf_main_sku_question; ?>">
                <label><?= $other_data->fvf_main_sku_question ? $other_data->fvf_main_sku_question : 'SKU'; ?></label>
                <select class="infra_question form-control DynamicSelect" id="sku_id" name="sku_id" required style="width: 100%;">
                    <option value=""></option>
                    <?php
                    $skucount = count($skulist);
                    foreach ($skulist as $key => $value) { ?>
                        <option <?= $skuValue == $value->sku_id ? 'selected' : '' ?> value="<?= $value->sku_id; ?>" <?= $skucount == 1 ? "selected" : ""; ?> jsonobject='<?= json_encode($value); ?>'><?= $value->sku_name; ?></option>
                    <?php } ?>
                </select>
            </div>
        <?php endif; ?>
    </div>
</div>
<!-- /.Infra question div -->

<!-- Total Score Div -->
<?php
//@mitesh@08072026#sub_sectionTitleParent - Parent main section label (left) + Total Score (right) on one line; parent label is conditional
$parentSectionTitleName = isset($parentSectionTitleName) ? trim((string) $parentSectionTitleName) : '';
$showParentSectionTitle = $parentSectionTitleName !== '';
$showTotalScore = !empty($other_data) && !empty($other_data->is_total_score);
?>
<div class="totalscorediv col-md-12 mt-2 audit-title-score-row"<?= ($showParentSectionTitle || $showTotalScore) ? '' : ' style="display: none;"' ?>>
    <div class="audit-title-score-row__left">
        <?php if ($showParentSectionTitle): ?>
            <div class="audit-parent-section-title is-collapsed" data-audit-parent-title>
                <span class="audit-parent-section-title__text"><?= htmlspecialchars($parentSectionTitleName, ENT_QUOTES, 'UTF-8'); ?></span>
                <button type="button" class="audit-parent-section-title__toggle" hidden aria-expanded="false">Read more</button>
            </div>
        <?php endif; ?>
    </div>
    <div class="audit-title-score-row__right">
        <strong class="audit-total-score-label" style="<?= $showTotalScore ? '' : 'display: none;' ?>">Total Score : <span id="totalscorevalue"></span></strong>
    </div>
</div>
<script>
(function () {
    //@mitesh@14072026#sub_sectionTitleParent - Truncate long parent section title with read more/less; keep Total Score on same row
    function initAuditParentSectionTitleToggle() {
        var nodes = document.querySelectorAll('[data-audit-parent-title]');
        if (!nodes.length) {
            return;
        }
        nodes.forEach(function (wrap) {
            var textEl = wrap.querySelector('.audit-parent-section-title__text');
            var toggleBtn = wrap.querySelector('.audit-parent-section-title__toggle');
            if (!textEl || !toggleBtn) {
                return;
            }

            wrap.classList.remove('is-expanded');
            wrap.classList.add('is-collapsed');
            // Force reflow so line-clamp can be measured accurately
            void textEl.offsetHeight;

            var isOverflowing = textEl.scrollHeight > (textEl.clientHeight + 1);
            if (!isOverflowing) {
                toggleBtn.hidden = true;
                wrap.classList.remove('is-collapsed');
                return;
            }

            toggleBtn.hidden = false;
            toggleBtn.setAttribute('aria-expanded', 'false');
            toggleBtn.textContent = 'Read more';
            toggleBtn.onclick = function (e) {
                e.preventDefault();
                e.stopPropagation();
                var expanded = wrap.classList.contains('is-expanded');
                if (expanded) {
                    wrap.classList.remove('is-expanded');
                    wrap.classList.add('is-collapsed');
                    toggleBtn.setAttribute('aria-expanded', 'false');
                    toggleBtn.textContent = 'Read more';
                } else {
                    wrap.classList.add('is-expanded');
                    wrap.classList.remove('is-collapsed');
                    toggleBtn.setAttribute('aria-expanded', 'true');
                    toggleBtn.textContent = 'Read less';
                }
            };
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initAuditParentSectionTitleToggle);
    } else {
        initAuditParentSectionTitleToggle();
    }
    window.addEventListener('resize', function () {
        clearTimeout(window.__auditParentTitleToggleTimer);
        window.__auditParentTitleToggleTimer = setTimeout(initAuditParentSectionTitleToggle, 150);
    });
})();
</script>
<!-- /.Total Score Div -->

<!-- Min max average div -->
<div style="<?= !empty($other_data) && $other_data->is_min_max_avg ? '' : 'display: none;' ?>" class="minmaxavgdiv col-md-12 mt-2">
    <div class="row">
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <strong>Min : <span id="minValue">0</span></strong>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <strong>Avg : <span id="avgValue">0</span></strong>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <strong>Max : <span id="maxValue">0</span></strong>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Min max average div -->