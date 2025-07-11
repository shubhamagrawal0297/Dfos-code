<?php
$this->load->view("layout/header");
?>
<style type="text/css">
    .alert-danger {
        font-size: 15px;
    }
</style>
<?php if ($_GET['reportid'] == 'material_requirement') { ?>
    <style type="text/css">
        .isvisible {
            display: none;
        }
    </style>
<?php } ?>
<div class="m-content">
    <?php $this->load->view('module/module_new/module_header'); ?>
    <br>
    <?php $this->load->view('module/module_new/module_sub_header'); ?>
    <br>
    <a href="<?= site_url(); ?>admin/module/list/controls/<?= $module_id ?>" class="btn btn-white mb-3">Back</a>

    <div class="m-portlet m-portlet--mobile bg-white mt-20 rounded-12">




        <div class="m-portlet m-portlet--tab">
            <div class="m-portlet__head">
                <div class="m-portlet__head-caption">
                    <div class="m-portlet__head-title">
                        <span class="m-portlet__head-icon m--hide">
                            <i class="la la-gear"></i>
                        </span>
                        <h3 class="m-portlet__head-text">
                            Dynamic Report Columns : <?= $module_name; ?>
                        </h3>
                    </div>
                </div>
            </div>
            <div class="m-portlet__body">
                <div class="row col-md-12">
                    <div class="col-md-4">
                        <label class="form-label"></label>
                        <select class="form-control m-select2" id="report_name_id" name="report_name" style="width: 100%;">
                            <?php
                            foreach ($report_list as $key => $value) {
                            ?>
                                <option value="<?= $value->report_type; ?>" <?= $report_type == $value->report_type ? "selected" : ""; ?>><?= $value->report_name; ?></option>
                            <?php
                            }
                            ?>
                        </select>
                    </div>
                </div>
                <div class="reportColumns col-md-12 mt-3">
                    <?php
                    $data_arg = array("reportcolumns" => $reportcolumns, "module_id" => $module_id);
                    $this->load->view('settings/reportcolumndynamic/reportcolumndynamic_add', $data_arg);
                    ?>
                </div>
            </div>
        </div>


    </div>
</div>


<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view("layout/DatatableJsCss"); ?>
<?php $this->load->view("layout/newDesignJsCss"); ?>
<script type="text/javascript">
    $('#sample_1').dataTable({
        order: [],
        aoColumnDefs: [{
            bSortable: false,
            aTargets: [-1]
        }]
    });
</script>

<script type="text/javascript">
    $('#report_name_id').select2({
        placeholder: "Select Report"
    });
</script>
<script type="text/javascript">
    var module_id = "<?= $module_id; ?>";
    $("#report_name_id").on("change", function(e) {
        var report = $(this).find(":selected").val();
        window.location.href = site_url + "admin/settings/reportcolumndynamic/" + module_id + "?reportid=" + report;
    });
</script>