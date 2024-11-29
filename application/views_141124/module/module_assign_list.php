<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
?>
<?php $this->load->view("layout/header");?>

<div class="m-content">
    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__body">
            <!--begin: Search Form -->
            <div class="m-form m-form--label-align-right m--margin-top-20 m--margin-bottom-30">
                <div class="row align-items-center">
                    <div class="col-xl-8 order-2 order-xl-1">
                        <div class="form-group m-form__group row align-items-center">
                            <div class="col-md-4">
                                <div class="m-input-icon m-input-icon--left">
                                    <input type="text" class="form-control m-input m-input--solid" placeholder="Search..." id="generalSearch">
                                    <span class="m-input-icon__icon m-input-icon__icon--left">
                                        <span>
                                            <i class="la la-search"></i>
                                        </span>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--end: Search Form -->
            <!--begin: Datatable -->
            <div id="questionListFilter">
                <table class="m-datatable" id="html_table" width="100%">
                    <thead>
                        <tr>
                            <th title="Field #2">
                                module Name
                            </th>
                            <th title="Field #4">
                                Enable/Disable
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            if($module_list !=''){

                                foreach ($module_list as $key => $value) {

                                    $value->module_assigned = $this->ModuleModel->checkModuleAssignedToApp($value->module_id,$company_id);
                        ?>
                        <tr>
                            <td>
                                <?=$value->module_name;?>
                            </td>
                            <td>
                                <input data-switch="true" class="moduleassign_status_change make-switch" rel="<?=$value->module_id;?>" type="checkbox" data-on-text="Enable" data-off-text="Disable" <?php if(isset($value->module_assigned) && $value->module_assigned == 0){ ?> checked="checked"  <?php } ?>  data-on-color="brand" >
                            </td>
                        </tr>
                        <?php
                                }
                            }
                        ?>
                    </tbody>
                </table>
            </div>
            <!--end: Datatable -->
        </div>
    </div>
</div> 

<?php $this->load->view("layout/footer");?>


<script src="<?=site_url();?>assets/demo/demo3/custom/components/datatables/base/html-table.js" type="text/javascript"></script>
<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/bootstrap-switch.js" type="text/javascript"></script>

<script type="text/javascript">
    
    $('#html_table').on('switchChange.bootstrapSwitch', '.moduleassign_status_change', function(e, state) {
        
        var status = e.target.checked;
        var module_id = $(this).attr("rel");
        var company_id = "<?=$company_id;?>";

        status = status == true ? 'Enable' : 'Disable';

        $.ajax({
            type: 'get',
            url: site_url+'admin/module/ModuleController/assignModuleToCompany',
            data:{status:status,company_id:company_id,module_id:module_id},   
            success:function(data){
                location.reload();
            }
        });
    });
</script>