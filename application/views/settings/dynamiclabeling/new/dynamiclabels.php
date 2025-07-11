<?php
$this->load->view("layout/header");
?>
<style type="text/css">
    .alert-danger {
        font-size: 15px;
    }
</style>
<div class="m-content">
    <?php $this->load->view('module/module_new/module_header'); ?>
    <br>
    <?php $this->load->view('module/module_new/module_sub_header'); ?>
    <br>
    <a href="<?= site_url(); ?>admin/module/list/controls/<?= $module_id ?>" class="btn btn-white mb-2 ml-0">Back</a>

    <div class="m-portlet m-portlet--mobile bg-white mt-20 rounded-12">
      
            <div class="col-md-12">
                <div class="m-portlet m-portlet--tab">

                    <div class="m-portlet__head">
                        <div class="m-portlet__head-caption">
                            <div class="m-portlet__head-title">
                                <span class="m-portlet__head-icon m--hide">
                                    <i class="la la-gear"></i>
                                </span>
                                <h3 class="m-portlet__head-text">
                                    Dynamic Labels : <?= $module_name; ?>
                                </h3>
                            </div>
                        </div>
                    </div>
                    <div class="m-portlet__body">
                        <div class="reportColumns col-md-12 mt-3">
                            <?php
                            $data_arg = array("dynamiclabels" => $dynamiclabels, "module_id" => $module_id);
                            $this->load->view('settings/dynamiclabeling/new/dynamiclabels_add', $data_arg);
                            ?>
                        </div>
                    </div>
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
        dom: 'fBrtlip',
        aoColumnDefs: [{
            bSortable: false,
            aTargets: [-1]
        }]
    });
</script>