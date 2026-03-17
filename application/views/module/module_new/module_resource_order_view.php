<?php $this->load->view("layout/header"); ?>
<link rel="stylesheet" href="<?= site_url(); ?>assets/externaljscss/jquery/jquery-ui.css">
<style>
    .action-switch {
		float: right;
		margin-top: -50px;
	}
</style>
<div id="section-question-data">
    <div class="m-content">
        <div class="m-portlet m-portlet--mobile bg-white mt-4 rounded-12">
            <div class="m-portlet__head">
                <div class="m-portlet__head-caption">
                    <div class="m-portlet__head-title">
                        <span class="m-portlet__head-icon m--hide">
                            <i class="la la-gear"></i>
                        </span>
                        <h3 class="m-portlet__head-text">
                            <?=!empty($module_data) ? $module_data->module_name.' / ' : '';?>Resources Order Preview
                        </h3>
                    </div>
                    <div class="action-switch">
                        <a href="<?= site_url('admin/module/list/controls/'); ?><?=$module_id;?>" class="btn btn-white hidden" style="background-color: #F8FAFC !important; margin-left: 7px; width:75px;" >Back</a>
                    </div>
                </div>
            </div>
            <div class="m-portlet__body">
                <div class="m-portlet__body">
                    <p style="font-size: 12px;color: #000;" ><b>Note</b> : You can reorder the machine sequence in the list using drag and drop, and the updated order will be reflected on the Production Planning screen of the Machine Manager</p>
                    <div class="section-list-container sortable-sections">
                        <table id="sections" class="table">
                            <?php foreach ($resource_list as $key => $value) : ?>
                                <div class="section-name">
                                    <a href="javascript:void(0);">
                                        <li class="section" id="<?= $value->location_id; ?>" data-section-id="<?= $value->location_id ?>" data-main-form-id="<?= $value->module_id ?>" sort="<?= $value->order_sequence ? $value->order_sequence : $value->location_id; ?>">
                                            <img src="<?= site_url(); ?>assets/image_used/Frame 1618873294.svg"  />
                                            <strong><?= $value->location_name ?></strong>
                                        </li>
                                    </a>
                                </div>
                            <?php endforeach; ?>
                        </table>
                    </div>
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
<style>
    .section-list-container .section-name, .section-list-container .questions-name{
        /* padding: 6px 10px; */
        /* margin-bottom: 6px; */
    }
</style>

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
                // console.log(selectedData);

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

        // console.log(selectedSectionData);

        $.ajax({
            url: site_url + "admin/module/ModuleController/changeResourceOrderSequence",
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