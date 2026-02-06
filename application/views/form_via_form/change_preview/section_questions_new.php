<?php $this->load->view("layout/header"); ?>

<!-- jQuery UI -->
<link rel="stylesheet" href="<?= site_url(); ?>assets/externaljscss/jquery/jquery-ui.css">

<!-- Font Awesome -->
<link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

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
    width: 20px;
    cursor: grab;
    opacity: 0.7;
}

/* Content */
.question-content {
    flex: 1;
    min-width: 0;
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

/* Right actions */
.question-actions {
    display: flex;
    align-items: center;
    gap: 12px;
}


/* Number badge */
.order-badge {
    width: 35px;
    height: 35px;
    min-width: 35px;
    border-radius: 6px;
    background: #eef2ff;
    color: #5867dd;
    font-size: 13px;
    font-weight: 600;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* Arrow box */
.seq-arrow-box {
    width: 30px;
    height: 30px;
    min-width: 30px;
    border-radius: 6px;
    background: #eef2ff;
    color: #5867dd;
    font-size: 13px;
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
    border: 2px dashed #c7d2fe;
    border-radius: 10px;
    background: #f8fafc;
}

/* Active highlight */
li.question.active-move {
    border-color: #5867dd;
    box-shadow: 0 0 0 3px rgba(88, 103, 221, 0.15);
    background: #f5f7ff;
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
            <div class="sortable-questions p-3">

                <?php foreach ($questions as $key => $question) : ?>
                    <li class="question"
                        id="<?= $question->fvf_main_field_id; ?>"
                        sort="<?= $question->order_sequence; ?>">

                        <!-- Drag -->
                        <img src="<?= site_url(); ?>assets/image_used/drag-icon.svg"
                             class="dragIcon">

                        <!-- Content -->
                        <div class="question-content">
                            <strong><?= $question->fvf_main_field_name ?></strong>
                            <small>(<?= $question->fvf_main_field_type ?>)</small>
                        </div>

                        <!-- Actions -->
                        <div class="question-actions">
                            <div class="order-badge">
                                <?= $key + 1; ?>
                            </div>
                            <i class="fa-solid fa-chevron-up move-up seq-arrow-box"></i>
                            <i class="fa-solid fa-chevron-down move-down seq-arrow-box"></i>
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
/* ===============================
   Sortable
   =============================== */
$('.sortable-questions').sortable({
    items: '> li',
    placeholder: "ui-state-highlight",

    start: function (e, ui) {
        setActiveQuestion(ui.item);
    },
    stop: function () {
        clearActiveQuestion();
    }
});

function setActiveQuestion(row) {
    $('li.question').removeClass('active-move');
    row.addClass('active-move');
}

function clearActiveQuestion() {
    $('li.question').removeClass('active-move');
}

/* ===============================
   Move UP
   =============================== */
$(document).on('click', '.move-up', function (e) {
    e.preventDefault();
    e.stopPropagation();

    var row = $(this).closest('li');
    var prev = row.prev('li');

    if (prev.length) {
        row.insertBefore(prev);
        setActiveQuestion(row);
    }
});

/* ===============================
   Move DOWN
   =============================== */
$(document).on('click', '.move-down', function (e) {
    e.preventDefault();
    e.stopPropagation();

    var row = $(this).closest('li');
    var next = row.next('li');

    if (next.length) {
        row.insertAfter(next);
        setActiveQuestion(row);
    }
});

/* ===============================
   Save Order
   =============================== */
function saveOrder() {

    var orderData = [];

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
