<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
?>
<?php $this->load->view("layout/header");?>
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
                                Section Add
                            </h3>
                        </div>
                    </div>
                </div>
                <?php $this->load->view("layout/flash_messages"); ?>
                <!--begin::Form-->
                <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/section/insert">
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                    <?php if(isset($section_id)) { ?>
                        <input type="hidden" name="section_id" value="<?=$section_id;?>">
                    <?php } ?>

                    <div class="m-portlet__body">
                        <div class="form-group m-form__group row">
                            <label for="example-email-input" class="form-label">
                                Name<span id="alert">*</span>
                            </label>
                            <input class="form-control m-input" type="text" value="<?=isset($section_id) ? $edit_data->section_name : '';?>" id="example-email-input" name="section_name" required="">
                        </div>
                    </div>
                    <div class="m-portlet__foot m-portlet__foot--fit">
                        <div class="m-form__actions">
                            <div class="row">
                                <div class="col-2"></div>
                                <div class="col-10">
                                    <button type="Submit" class="btn btn-success">
                                        Submit
                                    </button>
                                    <button type="reset" class="btn btn-secondary">
                                        Cancel
                                    </button>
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
            <div id="questionListFilter">
                <div class="form-group">
                    <span class="btn btn-blueButton resetFilter">Reset</span>
                </div>
                <table id="sample_1" class="table-bordered display nowrap" style="width:100%">
                    <thead>
                        <tr>
                            <th title="Field #2">
                                Section Name
                            </th>
                            <th title="Field #4">
                                Action
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            if($section_list !=''){
                                foreach ($section_list as $key => $value) {
                        ?>
                        <tr>
                            <td>
                                <?=$value->section_name;?>
                            </td>
                            <td>
                                <a href="<?=site_url();?>admin/section/list?section_id=<?=$value->section_id;?>"><i class="flaticon-edit-1 editIcon"></i></a>
                                <a href="<?=site_url();?>admin/section/delete/<?=$value->section_id;?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon"></i></a>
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

<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>
