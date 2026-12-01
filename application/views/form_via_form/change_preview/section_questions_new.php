<?php $this->load->view("layout/header"); ?>

<!-- jQuery UI -->
<link rel="stylesheet" href="<?= site_url(); ?>assets/externaljscss/jquery/jquery-ui.css">

<!-- Font Awesome -->
<?php $this->load->view('layout/cdn/font_awesome_6'); ?>

<style>
/* ===============================
   Question Card Layout
   =============================== */
li.question {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 14px 16px;
    list-style: none;
    border: 1px solid #edf0f5;
    border-radius: 10px;
    margin-bottom: 12px;
    background: #fff;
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

/* Content */
.question-content {
    flex: 1;
}

.question-content strong {
    display: block;
    font-size: 14px;
    color: #1f2937;
}

.question-content small {
    font-size: 12px;
    color: #6b7280;
}

/* Actions */
.question-actions {
    display: flex;
    gap: 10px;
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

/* Active states */
li.question.active-move {
    background: #f5f7ff;
    border-color: #5867dd;
}

li.question.keyboard-active {
    outline: 1px dashed #5867dd;
    outline-offset: 2px;
}
</style>

<div class="m-content">
    <div class="row ml-1">
        <a href="<?= $redirect; ?>" class="btn btn-white" style="width:75px;">Back</a>
    </div>

    <div class="m-portlet m-portlet--mobile bg-white mt-4 rounded-12">
        <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <h3 class="m-portlet__head-text">
                        Change Questions Sequence - <?= $section_data->fvf_section_name ?>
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
                or by <b>clicking name and using the keyboard ↑ / ↓ arrows</b>.
            </p>

            <div class="sortable-questions p-3">

                <?php foreach ($questions as $key => $question): ?>
                    <li class="question"
                        id="<?= $question->fvf_main_field_id; ?>">

                        <img src="<?= site_url(); ?>assets/image_used/drag-icon.svg"
                             class="dragIcon" alt="">

                        <div class="question-content">
                            <strong><?= $question->fvf_main_field_name ?></strong>
                            <small>(<?= $question->fvf_main_field_type ?>)</small>
                        </div>

                        <div class="question-actions">
                            <div class="order-badge"><?= $key + 1 ?></div>
                            <span class="move-up seq-arrow-box" role="button" aria-label="Move up"></span>
                            <span class="move-down seq-arrow-box" role="button" aria-label="Move down"></span>
                        </div>
                    </li>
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
let activeQuestion = null;

/* ===============================
   Sortable
   =============================== */
$('.sortable-questions').sortable({
    items: '> li',
    placeholder: "ui-state-highlight",
    start: function (e, ui) {
        setActive(ui.item);
    },
    stop: function () {
        clearMove();
    }
});

/* ===============================
   Icon click → activate ONLY
   =============================== */
$(document).on(
    'click',
    '.question',
    function (e) {
        e.preventDefault();
        e.stopPropagation();

        let row = $(this).closest('li.question');

        $('.question').removeClass('keyboard-active active-move');
        row.addClass('keyboard-active active-move');

        activeQuestion = row;
    }
);

/* ===============================
   Mouse arrows
   =============================== */
$(document).on('click', '.move-up', function (e) {
    let row = $(this).closest('li');
    let prev = row.prev('li');
    if (prev.length) row.insertBefore(prev);
});

$(document).on('click', '.move-down', function (e) {
    let row = $(this).closest('li');
    let next = row.next('li');
    if (next.length) row.insertAfter(next);
});

/* ===============================
   Keyboard UP / DOWN
   =============================== */
$(document).on('keydown', function (e) {

    if (!activeQuestion) return;

    if (e.key === 'ArrowUp' || e.key === 'ArrowDown') {
        e.preventDefault();
    }

    if (e.key === 'ArrowUp') {
        let prev = activeQuestion.prev('li');
        if (prev.length) {
            activeQuestion.insertBefore(prev);
            flash(activeQuestion);
        }
    }

    if (e.key === 'ArrowDown') {
        let next = activeQuestion.next('li');
        if (next.length) {
            activeQuestion.insertAfter(next);
            flash(activeQuestion);
        }
    }
});

/* ===============================
   Helpers
   =============================== */
function setActive(row) {
    $('.question').removeClass('keyboard-active active-move');
    row.addClass('keyboard-active active-move');
    activeQuestion = row;
}

function clearMove() {
    $('.question').removeClass('active-move');
}

function flash(row) {
    row.addClass('active-move');
    setTimeout(() => row.removeClass('active-move'), 300);
}

/* ===============================
   Save Order
   =============================== */
function saveOrder() {

    let orderData = [];

    $('.sortable-questions li.question').each(function (index) {
        orderData.push({
            question: this.id,
            sort: index + 1,
            type: 'question'
        });
    });

    $.ajax({
        url: site_url + "admin/form_via_form/FormViaFormMainController/changeMainFieldOrderSequenceNew",
        type: 'post',
        data: { question: orderData },
        success: function () {
            location.reload();
        }
    });
}
</script>
