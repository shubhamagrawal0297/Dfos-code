<?php $this->load->view("layout/header"); ?>

<link rel="stylesheet" href="<?= site_url(); ?>assets/externaljscss/jquery/jquery-ui.css">

<!-- Font Awesome -->
<link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>
/* ===============================
   Card Row Layout (Image Style)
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

/* Content block */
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

/* Right actions */
.section-actions {
    display: flex;
    align-items: center;
    gap: 12px;
}

/* Up / Down arrows */
.seq-arrows {
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.seq-arrows i {
    font-size: 14px;
    color: #9ca3af;
    cursor: pointer;
}

.seq-arrows i:hover {
    color: #5867dd;
}

.seq-arrow-box {
    width: 30px;
    height: 30px;
    min-width: 30px;
    border-radius: 6px;
    background: #eef2ff;
    color: #5867dd;
    font-size: 13px;
    font-weight: 600;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* Drag icon */
.dragIcon {
    cursor: grab;
    width: 20px;
    opacity: 0.7;
}

/* Sortable */
.ui-state-highlight {
    border: 2px dashed #c7d2fe;
    border-radius: 10px;
    background: #f8fafc;
}

/* ===============================
   Active / Move Highlight
   =============================== */
.section.active-move {
    border-color: #5867dd;
    box-shadow: 0 0 0 3px rgba(88, 103, 221, 0.15);
    background: #f5f7ff;
    transition: all 0.3s ease;
}

</style>

<div id="section-question-data">
    <div class="m-content">

        <div class="row ml-1">
            <a href="<?= site_url(); ?>/admin/formviaform/main/field/sections/<?= $fvf_main_form_id; ?>"
               class="btn btn-white" style="width:75px;">Back</a>
        </div>

        <div class="m-portlet m-portlet--mobile bg-white mt-4 rounded-12">
            <div class="m-portlet__head">
                <div class="m-portlet__head-caption">
                    <div class="m-portlet__head-title">
                        <h3 class="m-portlet__head-text" style="width: 85%;">Change Preview - <?=$main_form_data->fvf_main_form_name?></h3>
                    </div>
                </div>
            </div>
            <div class="m-portlet__body">
                <div class="sortable-sections p-3">

                    <?php foreach ($section_data as $key => $value) : ?>
                        <a href="<?= site_url(); ?>admin/formviaform/main/field/questions/<?= $value->fvf_section_id ?>/<?= $value->fvf_main_form_id ?>"
                           style="text-decoration:none;">

                            <li class="section"
                                id="<?= $value->fvf_section_id; ?>"
                                sort="<?= $value->order_sequence; ?>">

                                <img src="<?= site_url(); ?>assets/image_used/drag-icon.svg"
                                         class="dragIcon mt-0">

                                <!-- Content -->
                                <div class="section-content">
                                    <strong><?= $value->fvf_section_name ?></strong>
                                    <small><?= $value->section_description ?? '' ?></small>
                                </div>

                                <!-- Actions -->    
                                <div class="section-actions">
                                    <!-- Number -->
                                    <div class="order-badge">
                                        <?= $key + 1; ?>
                                    </div>
                                    
                                    <div class="seq-arrows">
                                        <i class="fa-solid fa-chevron-up move-up seq-arrow-box"></i>
                                    </div>
                                    <div class="seq-arrows">
                                        <i class="fa-solid fa-chevron-down move-down seq-arrow-box"></i>
                                    </div>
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
</div>

<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view("layout/newDesignJsCss"); ?>

<script src="<?= site_url(); ?>assets/externaljscss/jquery/jquery-ui.js"></script>

<script>
$(function () {

    $('.sortable-sections').sortable({
        items: '> a',
        placeholder: "ui-state-highlight",
        start: function (event, ui) {
            setActiveRow(ui.item);
        },
        stop: function (event, ui) {
            clearActiveRow();
        }
    });

});

function setActiveRow(row) {
    $('.section').removeClass('active-move');
    row.find('li.section').addClass('active-move');
}
function clearActiveRow() {
    $('.section').removeClass('active-move');
}

function highlightRow(row) {
    row.find('li.section').addClass('active-move');

    setTimeout(function () {
        row.find('li.section').removeClass('active-move');
    }, 600);
}

/* Move UP */
$(document).on('click', '.move-up', function (e) {
    e.preventDefault();
    e.stopPropagation();

    var row = $(this).closest('a');
    var prev = row.prev('a');

    if (prev.length) {
        row.insertBefore(prev);
        setActiveRow(row);
    }
});

/* Move DOWN */
$(document).on('click', '.move-down', function (e) {
    e.preventDefault();
    e.stopPropagation();

    var row = $(this).closest('a');
    var next = row.next('a');

    if (next.length) {
        row.insertAfter(next);
        setActiveRow(row);
    }
});

$(document).on('click', '.sortable-sections a', function () {
    setActiveRow($(this));
});

/* Save order */
function saveOrder() {

    var orderData = [];

    $('.sortable-sections li').each(function (index) {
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

$(document).on('click', '.sortable-sections a', function (e) {
    // If click is NOT inside content area → block navigation
    if (!$(e.target).closest('.section-content').length) {
        e.preventDefault();
        return false;
    }
    // Otherwise highlight selected row
    setActiveRow($(this));
});

</script>
