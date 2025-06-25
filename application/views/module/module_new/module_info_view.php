<!-- By Maulik 22April2024 Created for module details -->
<?php
$login_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
$this->load->view("layout/header");
?>
<style>
    .action-switch {
		float: right;
		margin-top: -50px;
	}
    #sample_1>tbody>tr>td {
        word-break: break-all;
    }
</style>

<div class="m-content">
    <div class="m-portlet m-portlet--mobile">
        <?php $this->load->view("layout/flash_messages"); ?>
        <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <span class="m-portlet__head-icon m--hide">
                        <i class="la la-gear"></i>
                    </span>
                    <h3 class="m-portlet__head-text">
                        Module Info Report
                    </h3>
                </div>
                <div class="action-switch">
                    <a href="<?= site_url('admin/module/list/new'); ?>" class="btn btn-secondary">Back</a>
                </div>
            </div>
        </div>
        <div class="m-portlet__body table-responsive">
            <div class="from-goup mb-4">
                <select class="form-control m-input select2" id="module_id" name="module_id" style="width: 250px;" >
                    <option value="0">Select Module</option>
                    <?php if(!empty($module_list)) : ?>
                        <?php foreach ($module_list as $key => $value) : ?>
                            <option value="<?=$value->module_id;?>"><?=$value->module_name;?></option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
            </div>
            <table id="sample_1" class="table table-bordered display nowrap" style="width:100%">
                <thead>
                    <tr>
                        <th>Module Id</th>
                        <th>Module Name</th>
                        <th>Title</th>
                        <th>Description</th>
                        <th>Attachment File</th>
                    </tr>
                </thead>
               
            </table>
        </div>
    </div>
    <!-- end -->
</div>
<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view("layout/DatatableJsCss"); ?>

<script type="text/javascript">

    $("#module_id").select2({
        placeholder : 'Select Module'
    });

    $("#module_id").on("change", function(){
        var module_id = $(this).find("option:selected").val();
        ajaxTableLoad(module_id);
    });

    $(document).ready(function() {
        ajaxTableLoad();
    });

      base_url = '<?= site_url(); ?>';

    function ajaxTableLoad(module_id = null) {
        $('#sample_1').dataTable({
            destroy: true, 
            order: [],
            dom: 'lBfrtip',
            // scrollX: true,
            buttons: [
                'excel'
            ],
            scrollY: false, //'50vh',       // Enable vertical scroll
            scrollCollapse: true,  // Allow table to collapse if fewer rows
            scrollX: false,        // Disable horizontal scroll
            pageLength: 10,
            "lengthMenu": [10, 50, 100, 200, 500, 1000, 2000],
            "bSort": false,
            'processing': true,
            'serverSide': true,
            "ordering": false,
            'serverMethod': 'post',
            'ajax': {
                'url': site_url + 'admin/module/ModuleController/moduleInfolistFilter',
                'data': function(data) {
                    data.module_id = module_id; // Pass the module_id here
                },

            },
            'deferRender': true,
            'columns': [{
                    data: 'module_id'
                },
                {
                    data: 'module_name'
                },
                {
                    data: 'info_title'
                },
                {
                    data: 'info_description'
                },
                {
                    data: 'image_url'
                },
             
            ]
        });
    }

</script>