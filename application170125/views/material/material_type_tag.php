<?php $this->load->view("layout/header");?>
<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID']; 
?>
<style>

    .action-switch{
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
                                 Add Material Tag
                            </h3>
                            
                        </div>
                        <div class="action-switch">
                              <a href="<?=site_url('admin/digital-twin-new/materials');?>" class="btn btn-secondary">Back</a>
                            </div>
                    </div>
                </div>
                <?php $this->load->view("layout/flash_messages"); ?>
                <!--begin::Form-->
                <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/material/tag/store">

                    <input type="hidden" name="csrf_token" value="<?=$this->security->get_csrf_hash();?>" />

                    <?php if(isset($materialtag_id)) { ?>
                        <input type="hidden" name="materialtag_id" value="<?=$materialtag_id;?>">
                    <?php } ?>
                    <input type="hidden" name="plant_id" value="<?=$PLANT_ID;?>">
                    <div class="m-portlet__body">
                        <div class="row col-md-12" style="margin-left: 1px;">
                            <div class="col-md-6">
                                    <label for="example-email-input" class="form-label">
                                       Material Tag
                                    </label>
                                    
                                    <input class="form-control m-input" type="text" value="<?=isset($materialtag_id) ? $edit_data[0]->material_tag : '';?>"  name="material_tag" required="">
                            </div>
                            <div class="col-md-6">
                                    <button type="Submit" class="btn btn-success" style="margin-top: 2rem;">
                                        Submit
                                    </button>
                                    <a href="<?=site_url();?>admin/material/type/tag" class="btn btn-secondary" style="margin-top: 2rem; margin-left: 10px;"> Cancel</a>
                                </div>
                          </div>
                         
                    </div>
                    <div class="m-portlet__foot m-portlet__foot--fit">
                        <div class="m-form__actions">
                            <div class="row">
                                <div class="col-2"></div>
                                
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__body">
            <div class="form-group">
                <span class="btn btn-blueButton resetFilter">Reset</span>
            </div>
            <table id="sample_1" class="table-bordered display nowrap" style="width:100%">
                <thead>
                    <tr>
                       
                        <th title="Field #2">
                            Material Tag
                        </th>
                        <th>
                            Action
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        if(isset($materialtag_list) && $materialtag_list !=''){
                            foreach ($materialtag_list as $key => $value) {
                    ?>
                    <tr>
                        <td>
                            <?=$value->material_tag;?>
                        </td>
                        <td>
                            <a href="<?=site_url();?>admin/material/type/tag?materialtag_id=<?=$value->materialtag_id;?>"><i class="flaticon-edit-1 editIcon"></i></a>
                            <a href="<?=site_url();?>admin/material/type/tag/delete/<?=$value->materialtag_id;?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon"></i></a>
                        </td>
                    </tr>
                    <?php
                            }
                        }
                    ?>
                </tbody>
            </table>
            <!--end: Datatable -->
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
    $(document).on('click', '.resetFilter', function(){
        $('#sample_1').DataTable().destroy();

        $("#sample_1").DataTable({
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
    });
</script>
