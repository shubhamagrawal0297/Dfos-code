<?php $this->load->view("layout/header"); ?>

<link rel="stylesheet" href="<?= site_url(); ?>assets/externaljscss/jquery/jquery-ui.css">

<!-- Font Awesome -->
<?php $this->load->view('layout/cdn/font_awesome_6'); ?>

<style>
/* ===============================
   Section Card Layout
   =============================== */
li.section {
    display: flex;
    align-items: center;
    padding: 14px 16px;
    list-style: none;
    border: 1px solid #edf0f5;
    border-radius: 10px;
    margin-bottom: 12px;
    background: #fff;
    gap: 14px;
}

/* Drag icon */
.dragIcon {
    width: 26px;
    height: 26px;
    flex: 0 0 26px;
    cursor: grab;
    opacity: 1;
}
.change-preview-note {
    margin: 0;
    font-size: 14px;
    line-height: 1.5;
    color: #3f4254;
    margin-left: 25px;
}
.change-preview-note strong {
    color: #1f2937;
    font-weight: 600;
}
.seq-arrow-box {
    position: relative;
}
.seq-arrow-box::before {
    content: "";
    width: 8px;
    height: 8px;
    border-right: 2px solid #5867dd;
    border-bottom: 2px solid #5867dd;
    display: block;
}
.move-up::before {
    transform: rotate(-135deg);
    margin-top: 4px;
}
.move-down::before {
    transform: rotate(45deg);
    margin-top: -4px;
}

/* Content */
.section-content {
    flex: 1;
}

.section-content strong {
    display: block;
    font-size: 14px;
    color: #1f2937;
}

.section-content small {
    font-size: 12px;
    color: #6b7280;
}

/* Actions */
.section-actions {
    display: flex;
    align-items: center;
    gap: 12px;
}

/* Number badge */
.order-badge {
    width: 35px;
    height: 35px;
    border-radius: 6px;
    background: #dddde1;
    color: #5867dd;
    font-size: 13px;
    font-weight: 600;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
}

/* Arrow box */
.seq-arrow-box {
    width: 30px;
    height: 30px;
    border-radius: 6px;
    background: #eef2ff;
    color: #5867dd;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
}

.seq-arrow-box:hover {
    background: #dfe3ff;
}

/* Sort placeholder */
.ui-state-highlight {
    border: 1px dashed #c7d2fe;
    border-radius: 10px;
    background: #f8fafc;
}

/* Active highlight */
.section.active-move {
    border-color: #5867dd;
    box-shadow: 0 0 0 3px rgba(88, 103, 221, 0.15);
    background: #f5f7ff;
}

/* Keyboard focus */
.section.keyboard-active {
    outline: 1px dashed #5867dd;
    outline-offset: 2px;
}

.m-portlet .m-portlet__body
{
    padding: 10px 30px;
}
</style>

<div class="m-content">
    <div class="row ml-1">
        <a href="<?= site_url(); ?>/admin/formviaform/main/field/sections/<?= $fvf_main_form_id; ?>"
           class="btn btn-white" style="width:75px;">Back</a>
    </div>

    <div class="m-portlet m-portlet--mobile bg-white mt-4 rounded-12">
        <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <h3 class="m-portlet__head-text">
                        Change Preview - <?= $main_form_data->fvf_main_form_name ?>
                    </h3>
                </div>
            </div>
        </div>

        <div class="m-portlet__body">

            <p class="change-preview-note">
                <strong>Note:</strong>
                You can change the sequence using
                <b>drag &amp; drop</b>,
                the <b>Up / Down arrow icons</b>,
                or by <b>clicking the name and using the keyboard ↑ / ↓ arrows</b>.
            </p>
            
            <div class="sortable-sections p-3">

                <?php foreach ($section_data as $key => $value) : ?>
                    <a href="javascript:void(0)"
                       style="text-decoration:none;">

                        <li class="section"
                            id="<?= $value->fvf_section_id ?>"
                            sort="<?= $value->order_sequence ?>">

                            <img src="<?= site_url(); ?>assets/image_used/drag-icon.svg"
                                 class="dragIcon" alt="">

                            <div class="section-content">
                                <strong><?= $value->fvf_section_name ?></strong>
                                <small><?= $value->section_description ?? '' ?></small>
                            </div>

                            <div class="section-actions">
                                <div class="order-badge"><?= $key + 1 ?></div>
                                <span class="move-up seq-arrow-box" role="button" aria-label="Move up"></span>
                                <span class="move-down seq-arrow-box" role="button" aria-label="Move down"></span>
                            </div>

                        </li>
                    </a>
                <?php endforeach; ?>

            </div>
        </div>

        <div class="m-portlet__foot">
            <button class="btn btn-success" onclick="saveOrder()">Save Sequence</button>
        </div>
    </div>
</div>

<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view("layout/newDesignJsCss"); ?>

<script src="<?= site_url(); ?>assets/externaljscss/jquery/jquery-ui.js"></script>

<script>
let activeSection = null;

/* ===============================
   Sortable
   =============================== */
$('.sortable-sections').sortable({
    items: '> a',
    placeholder: "ui-state-highlight",

    start: function (e, ui) {
        setActiveSection(ui.item);
    },
    stop: function () {
        clearActiveMove();
    }
});

/* ===============================
   ICON CLICK → ACTIVATE ONLY
   =============================== */
$(document).on(
    'click',
    '.section',
    function (e) {
        e.preventDefault();
        e.stopPropagation();

        let row = $(this).closest('a');

        $('.section').removeClass('keyboard-active active-move');

        row.find('.section')
            .addClass('keyboard-active active-move');

        activeSection = row;
    }
);

/* ===============================
   TEXT CLICK → NAVIGATE
   =============================== */
$(document).on('click', '.section-content', function () {
    return true;
});

/* ===============================
   BLOCK OTHER CLICKS
   =============================== */
$(document).on('click', '.sortable-sections a', function (e) {
    if (!$(e.target).closest('.section-content').length) {
        e.preventDefault();
        return false;
    }
});

/* ===============================
   Mouse arrows (move)
   =============================== */
$(document).on('click', '.move-up', function () {
    let row = $(this).closest('a');
    let prev = row.prev('a');

    if (prev.length) {
        row.insertBefore(prev);
        flashActive(row);
    }
});

$(document).on('click', '.move-down', function () {
    let row = $(this).closest('a');
    let next = row.next('a');

    if (next.length) {
        row.insertAfter(next);
        flashActive(row);
    }
});

/* ===============================
   Keyboard ↑ / ↓
   =============================== */
$(document).on('keydown', function (e) {

    if (!activeSection) return;

    if (e.key === 'ArrowUp' || e.key === 'ArrowDown') {
        e.preventDefault();
    }

    if (e.key === 'ArrowUp') {
        let prev = activeSection.prev('a');
        if (prev.length) {
            activeSection.insertBefore(prev);
            flashActive(activeSection);
        }
    }

    if (e.key === 'ArrowDown') {
        let next = activeSection.next('a');
        if (next.length) {
            activeSection.insertAfter(next);
            flashActive(activeSection);
        }
    }
});

/* ===============================
   Helpers
   =============================== */
function setActiveSection(row) {
    $('.section').removeClass('keyboard-active active-move');
    row.find('.section').addClass('keyboard-active active-move');
    activeSection = row;
}

function clearActiveMove() {
    $('.section').removeClass('active-move');
}

function flashActive(row) {
    row.find('.section').addClass('active-move');
    setTimeout(() => {
        row.find('.section').removeClass('active-move');
    }, 300);
}

/* ===============================
   Save Order
   =============================== */
function saveOrder() {

    let orderData = [];

    $('.sortable-sections li.section').each(function (index) {
        orderData.push({
            section: this.id,
            sort: index + 1,
            type: 'section'
        });
    });

    $.ajax({
        url: site_url + "admin/form_via_form/FormViaFormMainController/changeMainFieldOrderSequenceNew",
        type: 'post',
        data: { section: orderData },
        success: function () {
            location.reload();
        }
    });
}
</script>
