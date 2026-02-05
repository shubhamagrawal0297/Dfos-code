<?php $this->load->view("layout/header"); ?>
<!-- @kiran@05022026 - Bug - UI bug in question change preview-->
<style>
/* ===============================
   Question Row Layout
   =============================== */
li.question {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 14px;
    list-style: none;
    border: 1px solid #eee;
    border-radius: 8px;
    margin-bottom: 10px;
    background: #fff;
    flex-wrap: nowrap;
}

/* Left icon */
li.question img:first-child {
    flex-shrink: 0;
}

/* Question text */
li.question .question-text {
    flex: 1 1 auto;
    min-width: 0;
    text-align: left;
    word-break: break-word;
}

/* Question type */
li.question .question-type {
    flex-shrink: 0;
    white-space: nowrap;
}

/* Drag icon */
li.question .dragIcon {
    flex-shrink: 0;
    cursor: grab;
}

/* ===============================
   jQuery UI Sortable Overrides
   =============================== */
.ui-sortable li.question {
    display: flex !important;
    align-items: center;
}

.ui-sortable-helper {
    display: flex !important;
}

.ui-state-highlight {
    height: auto !important;
    border: 2px dashed #ccc;
    border-radius: 8px;
    background: #f9f9f9;
}
</style>

<link rel="stylesheet" href="<?= site_url(); ?>assets/externaljscss/jquery/jquery-ui.css">

<div class="m-content">
    <div class="row ml-1">
        <a href="<?=$redirect;?>" class="btn btn-white float-left" style="width: 75px;">Back</a>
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
            <div class="section-list-container sortable-questions p-3">
                <?php foreach($questions as $question) : ?>
                    <li id="<?= $question->fvf_main_field_id ?>"
                        class="question"
                        data-section-id="<?= $question->fvf_section_id ?>"
                        sort="<?= $question->order_sequence; ?>">

                        <img src="<?= site_url(); ?>assets/image_used/Frame 1618873294.svg" />

                        <span class="question-text">
                            <strong><?= $question->fvf_main_field_name ?></strong>
                        </span>

                        <span class="question-type">
                            <strong>(<?= $question->fvf_main_field_type ?>)</strong>
                        </span>

                        <img class="dragIcon"
                             src="<?= site_url(); ?>assets/image_used/drag-icon.svg" />
                    </li>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="m-portlet__foot m-portlet__foot--fit">
            <div class="m-form__actions text-left">
                <button type="button" class="btn btn-success" onclick="saveOrder();">
                    Save
                </button>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view("layout/newDesignJsCss"); ?>

<script src="<?= site_url(); ?>assets/externaljscss/jquery/jquery-ui.js"></script>

<script>
$('.sortable-questions').sortable({
    placeholder: "ui-state-highlight",
    forcePlaceholderSize: true,

    helper: function (e, ui) {
        ui.children().each(function () {
            $(this).width($(this).width());
        });
        return ui;
    },

    start: function (e, ui) {
        ui.item.css('display', 'flex');

        var oldView = $.map($(this).find('li'), function(el) {
            return el.id;
        });

        var sortArray = [];
        $(this).find('li').each(function () {
            sortArray.push($(this).attr("sort"));
        });

        $(this).attr('data-previndex', oldView);
        $(this).attr('data-sort', sortArray);
    },

    stop: function (e, ui) {
        ui.item.css('display', 'flex');

        var newValue = $.map($(this).find('li'), function(el) {
            return el.id;
        });

        var sortArr = $(this).attr('data-sort').split(',');

        $.map(newValue, function (val, i) {
            $(".sectionDiv").find('li#' + val).attr('sort', sortArr[i]);
        });
    }
});

function saveOrder() {
    var selectedData = [];

    $("li.question").each(function() {
        selectedData.push({
            question: $(this).attr("id"),
            type: 'question'
        });
    });

    $.ajax({
        url: site_url + "admin/form_via_form/FormViaFormMainController/changeMainFieldOrderSequenceNew",
        type: 'post',
        data: { question: selectedData },
        success: function () {
            location.reload();
        }
    });
}
</script>
