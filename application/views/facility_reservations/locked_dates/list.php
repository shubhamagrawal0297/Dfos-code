<?php 
$this->load->view("layout/header");
?>
<style type="text/css">
    .action-switch {
    float: right;
    margin-top: -50px;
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
                                Facility Locked Dates
                            </h3>
                        </div>
                        <div class="action-switch">
                              <a href="<?=site_url();?>admin/facilities" class="btn btn-secondary">Back</a>
                        </div>
                    </div>
                </div>
                <?php $this->load->view("layout/flash_messages"); ?>
                
                <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/facilities/locked-dates/store">
                    
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                    
                    <?php if(isset($id)) { ?>
                        <input type="hidden" name="id" value="<?=$id;?>">
                    <?php } ?>

                    <div class="m-portlet__body">
                        <div class="col-md-12">
                            <div class="row col-md-12">
                                <div class="col-md-6">
                                    <label for="example-email-input" class="form-label">
                                        Date<span id="alert">*</span>
                                    </label>
                                    <input class="form-control m-input" type="date" value=""  name="locked_date" required="">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Remark</label>
                                    <textarea name="remark" class="form-control"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="m-portlet__foot m-portlet__foot--fit">
                        <div class="m-form__actions">
                            <div class="row">
                                <div class="col-12">
                                    <button type="Submit" class="btn btn-success">
                                        Submit
                                    </button>
                                    <a href="<?=site_url();?>admin/facilities/locked-dates" class="btn btn-secondary"> Cancel</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__body">
            <table id="sample_1" class="table-bordered display nowrap" style="width:100%">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Remark</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($records as $row):?>
                    <tr>
                        <td><?=date('d-m-Y',strtotime($row->locked_date));?></td>
                        <td><?=$row->remark;?></td>
                        <td>
                            <a href="<?=site_url();?>admin/facilities/locked-dates/delete/<?=$row->id;?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon"></i></a>
                        </td>
                    </tr>
                    <?php endforeach;?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>

<script type="text/javascript">
    $('#sample_1').dataTable({
        dom: 'Bfrtip',
        order: [],
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}  //'excel'
        ],
        aoColumnDefs: [
            {
                bSortable: false,
                aTargets: [ -1 ]
            }
        ]
    });
</script>