<?php 
$this->load->view("layout/header");
?>
<style type="text/css">
    .alert-danger{
        font-size: 15px;
    }
</style>
<div class="m-content">
    <div class="row">
        <div class="col-md-12">
            <div class="m-portlet m-portlet--tab">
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
                    <div class="reportColumns col-md-12 mt-3">
                        <?php $this->load->view("layout/flash_messages"); ?>
                        <form method="post" action="<?=site_url();?>admin/dynamiclabel/new/store">
                            
                            <input type="hidden" name="csrf_token" value="<?=$this->security->get_csrf_hash();?>" />

                            <input type="hidden" name="label_type" value="infra">

                            <style type="text/css">.table th{ font-weight: bold;}</style>

                            <table class="table table-bordered" style="width:100%">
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
                                        <td><?=ucfirst($value->default_label);?></td>
                                        <td>
                                            <input type="text" class="form-control" name="dynamic_label[<?=$key_lab;?>]" value="<?=$value->dynamic_label;?>">
                                        </td>
                                    </tr>
                                    <?php endforeach;?>
                                </tbody>
                            </table>

                            <button type="submit" class="btn btn-primary">Submit</button>

                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view("layout/footer");?>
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