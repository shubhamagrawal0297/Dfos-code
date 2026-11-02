<?php $this->load->view("layout/header"); ?>
<style>
    
</style>
<link rel="stylesheet" href="<?= site_url(); ?>assets/externaljscss/jquery/jquery-ui.css">
<div class="m-content">
    <div class="row ml-1">
        <a href="<?= site_url('admin/department/master/add') ?>" class="btn btn-white float-left" style="width: 75px;"> Back </a>
    </div>
    <div class="m-portlet m-portlet--mobile bg-white mt-4 rounded-12">
        <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <h3 class="m-portlet__head-text">
                        Sort Department
                    </h3>
                </div>
            </div>
        </div>
        <div class="m-portlet__body">
            <div class="m-portlet__body">
                <div class="section-list-container sortable-departments">
                    <?php foreach($result as $key=>$value) : ?>
                        <div class="questions-name">
                            <li id="<?= $value->id ?>" class="department"" sort="<?=$value->order_sequence;?>">
                                <img src="<?= site_url(); ?>assets/image_used/Frame 1618873294.svg" />
                                <span><strong><?= $value->master_name ?></strong></span>
                                <img class="dragIcon" src="<?= site_url(); ?>assets/image_used/drag-icon.svg" />
                            </li>
                        </div>
                    <?php endforeach; ?>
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
        <div id="departments-container"></div>
    </div>
</div>
<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view("layout/newDesignJsCss");?>
<script src="<?= site_url(); ?>assets/externaljscss/jquery/jquery-ui.js"></script>

<script type="text/javascript">
    $('.sortable-departments').sortable({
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

        $("li.department").each(function() {
            selectedData.push({
                department: $(this).attr("id"),
                type: 'department'
            });
        });

        $.ajax({
            url: site_url + "admin/department/save-sorting",
            type: 'post',
            data: {
                department: selectedData
            },
            success: function(result) {
                console.log(result);
                location.reload();
            }
        })

    }
</script>