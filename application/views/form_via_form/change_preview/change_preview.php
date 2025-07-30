<?php $this->load->view("layout/header"); ?>
<style type="text/css">
    .section-name {
        background: lightgrey;
        padding: 5px;
        margin-bottom: 10px;
    }

    .section-name>a>li {
        list-style: none;
    }

    .section-name>a>li>strong {
        padding: 5px;
        color: black;
        font-weight: bold;
        margin-bottom: 0;
    }

    .section-name>a {
        text-decoration: none;
    }
    .section-name {
        background-color: lightgray;
        padding: 15px;
        border-radius: 10px;
        font-size: 15px;
        margin-bottom: 15px;
        cursor: pointer;
    }

    .ui-state-highlight {
        height: 3.2rem;
        /* Adjust height to match your sections */
        background-color: #f0f0f0;
        /* Light background color */
        border: 2px dashed #ccc;
        /* Dashed border */
        margin-bottom: 10px;
    }
    img.dragIcon {
        float: right;
        margin-top: 7px;
    }
</style>
<link rel="stylesheet" href="<?= site_url(); ?>assets/externaljscss/jquery/jquery-ui.css">

<div id="section-question-data">
    <div class="m-content">
        <div class="row ml-1">
            <a href="<?= site_url(); ?>/admin/formviaform/main/field/sections/<?= $fvf_main_form_id; ?>" class="btn btn-white float-left" style="width: 75px;"> Back </a>
        </div>
        <?php /*
        <div class="row">
            <div class="col-md-2">
                <a href="<?= site_url(); ?>/admin/formviaform/main/field/sections/<?= $fvf_main_form_id; ?>" class="btn btn-default mb-3">BACK</a>
                <!-- <a href="<?= site_url(); ?>admin/formviaform/main/field/orderchange/new/<?= $fvf_main_form_id; ?>" class="btn btn-default mb-3">BACK</a> -->
            </div>
            <!-- <div class="col-md-8" style="text-align: center; font-size: 20px;">
                Change Section Sequence - <?= $main_form_data->fvf_main_form_name ?>
            </div>
            <div class="col-md-2">
                <input type='button' value='Save Sequence' class="btn btn-primary mb-3" style="float: right;" onclick='saveOrder();' />
            </div> -->
        </div> */?>

        <div class="m-portlet m-portlet--mobile bg-white mt-4 rounded-12">
            <div class="m-portlet__head">
                <div class="m-portlet__head-caption">
                    <div class="m-portlet__head-title">
                        <h3 class="m-portlet__head-text">
                            Change Preview
                        </h3>
                    </div>
                </div>
            </div>
            <div class="m-portlet__body">
                <div class="m-portlet__body">
                    <div class="section-list-container sortable-sections">
                        <table id="sections" class="table">
                            <?php foreach ($section_data as $key => $value) : ?>
                                <div class="section-name">
                                    <a href="<?= site_url(); ?>admin/formviaform/main/field/questions/<?= $value->fvf_section_id ?>/<?= $value->fvf_main_form_id ?>">
                                        <li class="section" id="<?= $value->fvf_section_id; ?>" data-section-id="<?= $value->fvf_section_id ?>" data-main-form-id="<?= $value->fvf_main_form_id ?>" sort="<?= $value->order_sequence ? $value->order_sequence : $value->fvf_section_id; ?>">
                                            <img src="<?= site_url(); ?>assets/image_used/Frame 1618873294.svg" />
                                            <strong><?= $value->fvf_section_name ?></strong>
                                            <img class="dragIcon" src="<?= site_url(); ?>assets/image_used/drag-icon.svg" />
                                        </li>
                                    </a>
                                </div>
                            <?php endforeach; ?>
                        </table>
                    </div>
                    <!-- <input type='button' value='Save Sequence' class="btn btn-primary" style="float: right;" onclick='saveOrder();' /> -->
                </div>
                <div class="m-portlet__foot m-portlet__foot--fit">
                    <div class="m-form__actions text-left">
                        <div class="row">
                            <div class="col-12">
                                <button type="button" class="btn btn-success" onclick='saveOrder();'>
                                    Save
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view("layout/newDesignJsCss");?>

<script src="<?= site_url(); ?>assets/externaljscss/jquery/jquery-ui.js"></script>




<script type="text/javascript">
    $(function() {
        $('.sortable-sections').sortable({
            placeholder: "ui-state-highlight",
            start: function(e, ui) {
                var oldView = $.map($(this).find('li'), function(el, i) {
                    return el.id;
                });

                var sortArray = new Array();
                $(this).find('li').each(function() {
                    sortArray.push($(this).attr("sort"));
                });


                // console.log('old IDS' + oldView);
                // console.log('old sort' + sortArray);

                $(this).attr('data-previndex', oldView);
                $(this).attr('data-sort', sortArray);
            },

            stop: function(e, ui) {
                var selectedData = new Array();

                var newSortArray = new Array();
                $(this).find('li').each(function() {
                    newSortArray.push($(this).attr("sort"));
                });


                var newValue = $.map($(this).find('li'), function(el, i) {
                    return el.id;
                });

                var oldIndex = $(this).attr('data-previndex');
                var oldArr = oldIndex.split(',');

                var sortIndex = $(this).attr('data-sort');
                var sortArr = sortIndex.split(',');
                // console.log('new IDS' + newValue);

                // console.log('new sort' + newSortArray);

                $.map(newValue, function(val, i) { //console.log(oldArr);
                    selectedData.push({
                        sort: sortArr[i],
                        section: val,
                        type: 'section'
                    });

                    $(".sectionDiv").find('li#' + val).attr('sort', sortArr[i]);
                });
                console.log(selectedData);

            }
        });

    });


    //add by vipin@03May2023
    var old_order = $.map($('.sortable-sections').find('li'), function(el, i) {
        return el.getAttribute("sort");
    });

    //add by vipin@03May2023
    function saveOrder() {

        var selectedData = new Array();
        var selectedSectionData = new Array();
        $("li.question").each(function() {
            selectedData.push({
                question: $(this).attr("id"),
                type: 'question'
            });
        });

        var newValue = $.map($('.sortable-sections').find('li'), function(el, i) {
            return el.id;
        });

        $.map(newValue, function(val, i) {
            selectedSectionData.push({
                sort: old_order[i],
                section: val,
                type: 'section'
            });
        });

        $.ajax({
            url: site_url + "admin/form_via_form/FormViaFormMainController/changeMainFieldOrderSequenceNew",
            type: 'post',
            data: {
                question: selectedData,
                section: selectedSectionData
            },
            success: function(result) {
                console.log(result);
                location.reload();
            }
        })

    }
</script>