<?php $this->load->view("layout/header");?>
<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID']; 
?>
<style type="text/css">
    .col-md-12.row.ruleDiv {
        margin-bottom: 30px;
    }
    .item-actions {
        margin-top: 30px;
    }
</style>

<div class="m-content">
    
    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <span class="m-portlet__head-icon m--hide">
                        <i class="la la-gear"></i>
                    </span>
                    <h3 class="m-portlet__head-text">
                        Rules
                    </h3>
                </div>
            </div>
        </div>
        <div>
            <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/mpm/rules/store" enctype="multipart/form-data">

                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                
                <div class="m-portlet__body">
                    <?php if(isset($edit_data)) { ?>
                        <input type="hidden" name="mpm_rules_id" value="<?=$edit_data->id;?>">
                    <?php } ?>

                    <div class="addRules">
                        <div class="col-md-12 row ruleDiv">
                            <div class="col-md-4">
                                <div class="form-group m-form__group row">
                                    <label for="example-email-input" class="form-label">
                                        Attende (Range Ex.: 80-84)
                                    </label>
                                    <input class="form-control m-input" type="text" name="no_attende[]" value="<?=isset($edit_data) ? ($edit_data->min == $edit_data->max) ? $edit_data->min : $edit_data->min.'-'.$edit_data->max : '';?>" />
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group m-form__group row">
                                    <label for="example-email-input" class="form-label">
                                        Line up speed
                                    </label>
                                    <input class="form-control m-input" type="text" name="line_up_speed[]" value="<?=isset($edit_data) ? $edit_data->lineSpeed : '';?>" />
                                </div>
                            </div>
                            <?php if(!isset($edit_data)):?>
                            <div class="item-actions">
                                <i class="fa fa-times-circle removeIcon removeEmp"></i>
                            </div>
                            <?php endif;?>
                        </div>
                    </div>
                    <?php if(!isset($edit_data)):?>
                    <div class="" style="text-align: right;margin-right: 15px;">
                        <strong class="AddRulesRow" style="font-size: 15px;
                        text-decoration: underline;cursor: pointer;">Add Row</strong>
                    </div>
                    <?php endif;?>
                </div>
                <div class="m-portlet__foot m-portlet__foot--fit">
                    <div class="m-form__actions">
                        <div class="row">
                            <div class="col-2"></div>
                            <div class="col-10">
                                <button type="Submit" class="btn btn-success">
                                    Submit
                                </button>
                                <a href="<?=site_url();?>admin/mpm/assets/addRules" class="btn btn-secondary">
                                    Cancel
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
            <!--end: Search Form -->
            <!--begin: Datatable -->
            <?php $this->load->view("layout/flash_messages"); ?>
        </div>
        <div class="m-portlet__body">
            <div id="TableData">
                <div class="form-group">
                    <span class="btn btn-blueButton resetFilter">Reset</span>
                </div>
                <table class="table table-striped table-bordered table-hover" id="html_table" width="100%">
                    <thead>
                        <tr>
                            <th>Number of Attendes</th>
                            <th>Line up Speed</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody><?php
                        if(isset($mpm_line_speed) && $mpm_line_speed != ''){
                            foreach($mpm_line_speed as $values){?>
                        <tr>
                            <td>
                                <?= ($values->min == $values->max) ? $values->min : $values->min.'-'.$values->max;?>
                            </td>
                            <td><?= $values->lineSpeed;?></td>
                            <td>
                                <a href="<?=site_url();?>admin/mpm/assets/addRules?mpm_rules_id=<?=$values->id;?>"><i class="flaticon-edit-1 editIcon"></i></a>
                            </td>
                        </tr>
                        <?php  
                            }      
                        }?>
                    </tbody>
                </table>
            </div>
            <br>
            
            <!--end: Datatable -->
        </div>
    </div>
</div>

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>

<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>

<script type="text/javascript">
    var oTable = $('#html_table').dataTable({
        stateSave: true,
        order: [],
        dom: 'lBfrtip',
        "paging": false,
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}  //'excel'
        ],
    }); 
    $(document).on('click', '.resetFilter', function(){
        $('#html_table').DataTable().destroy();

        $("#html_table").DataTable({
            stateSave: true,
            order: [],
            dom: 'lBfrtip',
            "paging": false,
            buttons: [
                {extend: 'excel', text: 'Export to Excel'}  //'excel'
            ],
        });
    });

    var allPages = oTable.fnGetNodes();
    
    $('.AddRulesRow').click(function(){
        $trLast = $('.addRules').find(".ruleDiv:last"),
        $trNew = $trLast.clone();
        $trNew.find(':text').val('');
        $trLast.after($trNew);
    });

    $(document).on('click', '.removeEmp', function(e){
        if ( $('.ruleDiv').length === 1 ) return;
        $(this).parents(".ruleDiv").fadeOut('slow', function () {
            $(this).remove();
        });
    });
</script>
