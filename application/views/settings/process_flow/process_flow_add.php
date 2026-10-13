<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$company_id = $this->session->userdata('company_data')['company_id'];
$plant_id = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
$this->load->view("layout/header");
?>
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
                                Process flow Add
                            </h3>
                        </div>
                    </div>
                </div>
                <?php $this->load->view("layout/flash_messages"); ?>
                <!--begin::Form-->
                <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/processflow/store" enctype="multipart/form-data">

                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                    
                    <div class="m-portlet__body">
                        <div class="row col-md-12">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">File Type<span id="alert">*</span></label>
                                <select class="form-control m-select2" id="process_file_type" name="process_file_type" required>
                                	<option value="pdf">PDF</option>
                                	<option value="video">VIDEO</option>
                                    <option value="image">IMAGE</option>
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Module<span id="alert">*</span></label>
                                <select class="form-control m-select2" name="module_id" id="module_id_id" required>
                                    <?php                                        foreach ($module_list as $key => $value) {
                                    ?>
                                        <option value="<?=$value->module_id;?>"><?=$value->module_name;?></option>
                                    <?php
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="col-md-12">
                                <label class="form-label">File<span id="alert">*</span>
                                </label>
                                <input type="file" name="process_flow_file" class="form-control" id="process_flow_file_id" accept="application/pdf" required="">
                            </div>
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
                                    <a href="<?=site_url();?>admin/processflow/add" class="btn btn-secondary">
                                        Cancel
                                    </a>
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
            <div class="form-group">
                <span class="btn btn-blueButton resetFilter">Reset</span>
            </div>
            <table id="sample_1" class="table-bordered display nowrap" style="width:100%">
                <thead>
                    <tr>
                        <th>File Name</th>
                        <th>Module</th>
                        <th>File Type</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        foreach ($list as $key => $value) {
                    ?>
                    <tr>
                        <td><?=$value->process_flow_file;?></td>
                        <td><?=$value->module_name;?></td>
                        <td><?=strtoupper($value->process_file_type);?></td>
                        <td>
                            <!-- <a href="<?=site_url();?>admin/formviaform/main/list?id=<?=$value->fvf_main_form_id;?>"><i class="flaticon-edit-1 editIcon"></i></a> -->
                            <a href="<?=site_url();?>admin/processflow/delete/<?=$value->process_id;?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon"></i></a>
                        </td>
                    </tr>
                    <?php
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
        order: [],
        aoColumnDefs: [
            {
                bSortable: false,
                aTargets: [ -1 ]
            }
        ]
    });
</script>

<script type="text/javascript">
    $('#module_id_id').select2({
        placeholder:"Select Module"
    });
    $('#process_file_type').select2({
        placeholder:"Select Type"
    });
</script>
<script type="text/javascript">
    $('#process_file_type').change(function() {
        var val_se = $(this).val();
        var accept;
        if(val_se == 'pdf'){
            accept = "application/pdf";
        }else if(val_se == 'image'){
            accept = "image/*";
        }else{
            accept = "video/mp4,video/x-m4v,video/*";
        }
        $('#process_flow_file_id').attr("accept", accept)
	})
</script>