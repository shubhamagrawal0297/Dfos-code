<?php 
$this->load->view("layout/header");
?>
<style type="text/css">
    .alert-danger{
        font-size: 15px;
    }
</style>
<div class="m-content">
    <?php $this->load->view('settings/dynamiclabeling/new/dynamic_label_header'); ?>
    <!-- <div class="row">
        <div class="col-md-12"> -->
            <div class="m-portlet m-portlet--mobile bg-white mt-20 rounded-12">
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title">
                            <span class="m-portlet__head-icon m--hide">
                                <i class="la la-gear"></i>
                            </span>
                            <h3 class="m-portlet__head-text">
                                Dynamic Infra Labels
                            </h3>
                        </div>
                    </div>
                </div>
                <div class="m-portlet__body">
                    <div class="reportColumns">
                        <?php $this->load->view("layout/flash_messages"); ?>
                        <form method="post" action="<?=site_url();?>admin/dynamiclabel/new/store">
                            <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                            <input type="hidden" name="label_type" value="infra">
                            <style type="text/css">.table th{ font-weight: bold;}</style>
                            <div class="m-portlet__body">
                                <table class="table table-bordered resourceTbl" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th>Label</th>
                                            <th>New Label</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach($dynamic_labels as $key => $value):
                                            $key_lab = strtolower($value->default_label);
                                        ?>
                                        <input type="hidden" name="default_label[]" value="<?=$key_lab;?>">
                                        
                                       <tr>
                                            <td style="vertical-align: middle;">
                                                <?=ucfirst($value->default_label);?>
                                            </td>
                                            <td style="vertical-align: middle;">
                                                <input type="text" class="form-control m-input" placeholder="Enter Dynamic Label Value" name="dynamic_label[<?=$key_lab;?>]" value="<?=$value->dynamic_label;?>">
                                            </td>
                                        </tr>
                                        <?php endforeach;?>
                                    </tbody>
                                </table>
                            </div>
                            <div class="m-portlet__foot m-portlet__foot--fit">
                                <div class="m-form__actions">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <button type="submit" class="btn btn-success">Submit</button>
                                            <button type="button" onclick="window.location.href='<?=site_url();?>admin/dynamiclabel/new'" class="btn btn-secondary">Cancel</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        <!-- </div>
    </div> -->
</div>

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/newDesignJsCss");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<script type="text/javascript">
    $('#sample_1').dataTable({
        order: [],
        aoColumnDefs: [
            {
                bSortable: false,
                aTargets: [ -1 ]
            }
        ]
    });
</script>