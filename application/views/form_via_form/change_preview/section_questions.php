<?php $this->load->view("layout/header"); ?>
<style>
    .questions-name {
        background-color: lightgray;
        padding: 15px;
        border-radius: 10px;
        font-size: 15px;
        margin-bottom: 15px;
        cursor: pointer;
    }
    .questions-name > li{
        list-style: none;
    }
    .questions-name>li>span>strong {
        padding: 5px;
        color: black;
        font-weight: bold;
        margin-bottom: 0;
    }
    .questions-name > li > strong{
        padding: 5px;color: black;font-weight: bold;margin-bottom: 0;
    }
    .ui-state-highlight {
        height: 3.2rem; /* Adjust height to match your sections */
        background-color: #f0f0f0; /* Light background color */
        border: 2px dashed #ccc; /* Dashed border */
        margin-bottom: 10px;
    }
</style>
<link rel="stylesheet" href="<?= site_url(); ?>assets/externaljscss/jquery/jquery-ui.css">
<div class="m-content">
    <div class="row">
        <div class="col-md-2">
            <!-- @kiran@10092024 - Bug :- change preview button in question list screen not working  -->
            <a href="<?=$redirect;?>" class="btn btn-default mb-3">BACK</a>
        </div>
        <div class="col-md-8" style="text-align: center;font-size: 20px;">
            Change Questions Sequence - <?= $section_data->fvf_section_name ?>
        </div>
        <div class="col-md-2">
            <input type='button' value='Save Sequence' class="btn btn-primary mb-3" style="float: right;" onclick='saveOrder();'/>
        </div>
    </div>

    <!-- <input type='button' value='Save Sequence' class="btn btn-primary mb-3" style="float: right;" onclick='saveOrder();'/> -->

    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__body" style="padding-bottom: 3.2rem ;">
            <div class="section-list-container sortable-questions">
                <?php foreach($questions as $key=>$question) : ?>
                    <div class="questions-name">
                        <li id="<?= $question->fvf_main_field_id ?>" class="question" data-section-id="<?= $question->fvf_section_id ?>" sort="<?=$question->order_sequence;?>">
                            <span><strong><?= $question->fvf_main_field_name ?></strong></span>
                            <span style="float: right;"><strong>(<?= $question->fvf_main_field_type ?>)</strong></span>
                        </li>
                    </div>
                <?php endforeach; ?>
            </div>
            <input type='button' value='Save Sequence' class="btn btn-primary" style="float: right;" onclick='saveOrder();'/>
        </div>
        <div id="questions-container"></div>
    </div>
</div>
<?php $this->load->view("layout/footer"); ?>
<script src="<?= site_url(); ?>assets/externaljscss/jquery/jquery-ui.js"></script>

<script type="text/javascript">
    $('.sortable-questions').sortable({
        placeholder: "ui-state-highlight",
        start: function(e, ui) {
            var oldView = $.map($(this).find('li'), function(el, i) {
                return el.id;
            });

            var sortArray = new Array();
            $(this).find('li').each(function() {
                sortArray.push($(this).attr("sort"));
            });

            console.log('old IDS'+ oldView);
            console.log('old sort'+ sortArray);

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
            // console.log('new IDS'+ newValue);

            // console.log('new sort'+ newSortArray);

            $.map(newValue, function(val, i) {//console.log(oldArr);
                    //return 'new value ' + val + ' Old value '+ oldArr[i];

                selectedData.push({sort:sortArr[i], section:val, type:'section'});

                $(".sectionDiv").find('li#'+val).attr('sort',sortArr[i]);
            });

        }
    });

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