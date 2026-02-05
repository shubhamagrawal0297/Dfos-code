<?php $this->load->view("layout/header"); ?>

<link rel="stylesheet" href="<?= site_url(); ?>assets/externaljscss/jquery/jquery-ui.css">

<!-- @kiran@05022026 - Bug - UI bug in question change preview-->
<style>
/* ===============================
   Section Row Layout
   =============================== */
li.section {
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
    text-align: left;
}

/* Left icon */
li.section img:first-child {
    flex-shrink: 0;
}

/* Section name */
li.section strong {
    flex: 1 1 auto;
    min-width: 0;
    text-align: left;
    word-break: break-word;
}

/* Drag icon */
li.section .dragIcon {
    flex-shrink: 0;
    cursor: grab;
}

/* ===============================
   jQuery UI Sortable Overrides
   =============================== */
.ui-sortable li.section {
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

<div id="section-question-data">
    <div class="m-content">
        <div class="row ml-1">
            <a href="<?= site_url(); ?>/admin/formviaform/main/field/sections/<?= $fvf_main_form_id; ?>"
               class="btn btn-white float-left" style="width:75px;">Back</a>
        </div>

        <div class="m-portlet m-portlet--mobile bg-white mt-4 rounded-12">
            <div class="m-portlet__head">
                <div class="m-portlet__head-caption">
                    <div class="m-portlet__head-title">
                        <h3 class="m-portlet__head-text">Change Preview</h3>
                    </div>
                </div>
            </div>

            <div class="m-portlet__body">
                <div class="section-list-container sortable-sections p-3">

                    <?php foreach ($section_data as $value) : ?>
                        <a href="<?= site_url(); ?>admin/formviaform/main/field/questions/<?= $value->fvf_section_id ?>/<?= $value->fvf_main_form_id ?>" style="text-decoration: none;color:#6E7079;">
                            <li class="section"
                                id="<?= $value->fvf_section_id; ?>"
                                data-section-id="<?= $value->fvf_section_id ?>"
                                data-main-form-id="<?= $value->fvf_main_form_id ?>"
                                sort="<?= $value->order_sequence ? $value->order_sequence : $value->fvf_section_id; ?>">

                                <img src="<?= site_url(); ?>assets/image_used/Frame 1618873294.svg" />

                                <strong><?= $value->fvf_section_name ?></strong>

                                <img class="dragIcon"
                                     src="<?= site_url(); ?>assets/image_used/drag-icon.svg" />
                            </li>
                        </a>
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
</div>

<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view("layout/newDesignJsCss"); ?>

<script src="<?= site_url(); ?>assets/externaljscss/jquery/jquery-ui.js"></script>

<script>
$(function () {

    $('.sortable-sections').sortable({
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

            var oldView = $.map($(this).find('li'), function (el) {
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

            var newValue = $.map($(this).find('li'), function (el) {
                return el.id;
            });

            var sortArr = $(this).attr('data-sort').split(',');

            $.map(newValue, function (val, i) {
                $(".sectionDiv").find('li#' + val).attr('sort', sortArr[i]);
            });
        }
    });

});

/* old order */
var old_order = $.map($('.sortable-sections').find('li'), function (el) {
    return el.getAttribute("sort");
});

function saveOrder() {

    var selectedSectionData = [];

    var newValue = $.map($('.sortable-sections').find('li'), function (el) {
        return el.id;
    });

    $.map(newValue, function (val, i) {
        selectedSectionData.push({
            sort: old_order[i],
            section: val,
            type: 'section'
        });
    });

    $.ajax({
        url: site_url + "admin/form_via_form/FormViaFormMainController/changeMainFieldOrderSequenceNew",
        type: 'post',
        data: { section: selectedSectionData },
        success: function () {
            location.reload();
        }
    });
}
</script>
