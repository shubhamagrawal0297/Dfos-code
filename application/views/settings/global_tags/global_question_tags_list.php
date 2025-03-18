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
                                Question Tags Add
                            </h3>
                        </div>
                    </div>
                </div>
                <?php $this->load->view("layout/flash_messages"); ?>
                <!--begin::Form-->
                <form class="m-form m-form--fit m-form--label-align-right" id="que_tag_form" method="post" action="<?=site_url();?>admin/global/question/tag/store">

                    <input type="hidden" name="csrf_token" value="<?=$this->security->get_csrf_hash();?>" />

                    <?php if(isset($global_tag_id)) { ?>
                        <input type="hidden" name="global_tag_id" value="<?=$global_tag_id;?>">
                    <?php } ?>
                    <div class="m-portlet__body">
                        
                        <div class="form-group m-form__group row">
                            <label for="example-email-input" class="form-label">
                                Tag Name <span class="required-star">*</span>
                            </label>
                            <input class="form-control m-input" type="text" value="<?=isset($global_tag_id) ? $edit_data->global_tag_name : '';?>" id="example-email-input" name="global_tag_name" required="">
                        </div>
                       <!--  <div class="form-group m-form__group row">
                            <label for="example-email-input" class="form-label">
                                Tag Module Type <span class="required-star">*</span>
                            </label>
                            <select name="global_tag_module_type[]" id="global_tag_module_type" class="form-control m-select2" multiple required="">
                                <option value="">Select Tag Module Type</option>
                                <?php
                                    foreach ($tagtype_list as $key => $value) {
                                ?>
                                    <option value="<?=$value->module_name;?>" <?=isset($global_tag_id) && in_array($value->module_name, explode(',',$edit_data->global_tag_module_type)) ? "selected" : "";?>><?=$value->module_name;?></option>
                                <?php
                                    }
                                ?>
                            </select>
                        </div> -->
                        <div class="form-group m-form__group row">
                            <label for="example-email-input" class="form-label">
                                Tag Type <span class="required-star">*</span>
                            </label>
                            <select name="global_tag_type" id="global_tag_type" class="form-control m-select2" required="">
                                <!-- @Maulik@18062024 add blank option tag for select2 -->
                                <option></option> 
                                <option value="question" <?=isset($global_tag_id) && $edit_data->global_tag_type == 'question' ? 'selected' : '';?>>Question</option>
                                <option value="checksheet" <?=isset($global_tag_id) && $edit_data->global_tag_type == 'checksheet' ? 'selected' : '';?>>Checksheet</option>
                                <!-- @maulik@25092024 - ##sectionTags -->
                                <option value="section" <?=isset($global_tag_id) && $edit_data->global_tag_type == 'section' ? 'selected' : '';?>>Section</option>
                            </select>
                        </div>
                        <div class="form-group m-form__group row">
                            <label for="example-email-input" class="form-label">
                                Tag Module <span class="required-star">*</span>
                            </label>
                            <!-- @pravesh@10062024 - Multiple selection -->
                            <select name="module_id[]" id="module_id" class="form-control m-select2" required="" multiple>
                                <option value="">Select Tag Module Type</option>
                                <?php
                                    foreach ($module_list as $key => $mvalue) {
                                ?>
                                    <option value="<?=$mvalue->module_id;?>" <?=isset($global_tag_id) && in_array($mvalue->module_id, explode(',',$edit_data->module_id)) ? "selected" : "";?>><?=$mvalue->module_name;?></option>
                                <?php
                                    }
                                ?>
                            </select>
                        </div>
                    </div>
                    <div class="m-portlet__foot m-portlet__foot--fit">
                        <div class="m-form__actions">
                            <div class="row">
                                <div class="col-12">
                                    <button type="Submit" class="btn btn-success">
                                        Submit
                                    </button>
                                    <a href="<?=site_url();?>admin/global/question/tag/list" class="btn btn-secondary">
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
            <!-- Remove reset button form here  #Maulik@22-03-2024 -->
            <table id="sample_1" class="table-bordered display nowrap" style="width:100%">
                <thead>
                    <tr>
                        <th>Tag Name</th>
                        <th>Tag Type</th>
                        <th>Tag Module</th>
                        <th>Tag Module Type</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        if($gtags_list !=''){
                            foreach ($gtags_list as $key => $value) {
                                if($value->module_id != null){ //@pravesh@10062024 - Multiple selection
                                    $module_ids = rtrim($value->module_id, ','); //@gunjan@15032025 - removed , from the end 
                                    $module_data = $this->db->query("SELECT group_concat(module_name) as moduleName FROM modules where module_id IN ($module_ids) ")->row_array(); 
                                    //$module_data = $this->db->query("SELECT group_concat(module_name) as moduleName FROM modules where module_id IN ($value->module_id) ")->row_array();  //@gunjan@15032025 - code commented by gunjan 
                                }else{$module_data = [];}
                               
                        ?>
                    <tr>
                        <td><?=$value->global_tag_name;?></td>
                        <td><?=$value->global_tag_type;?></td>
                        <td><?=(!empty($module_data) ? $module_data['moduleName'] : '');?></td>
                        <td><?=$value->global_tag_module_type;?></td>
                        <td>
                            <a href="<?=site_url();?>admin/global/question/tag/list?global_tag_id=<?=$value->global_tag_id;?>"><i class="flaticon-edit-1 editIcon"></i></a>
                            <!-- <a href="<?=site_url();?>admin/global/question/tag/delete/<?=$value->global_tag_id;?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon"></i></a> -->
                            <!-- @Maulik@18062024 - remove data from controls when clicking on delete after click on edit -->
                            <a href="<?=site_url();?>admin/global/question/tag/delete/<?=$value->global_tag_id;?>" onclick="return confirmDelete();" id="deleteIcon"><i class="fa fa-trash-o deleteIcon"></i></a> 
                        </td>
                    </tr>
                    <?php
                            }
                        }
                    ?>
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
            {extend: 'excel', text: 'Export to Excel'}      //'excel'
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
                {extend: 'excel', text: 'Export to Excel'}      //'excel'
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
<script type="text/javascript">
    $('#global_tag_module_type').select2({
        placeholder:"Select Tag Module Type"
    });
    $('#module_id').select2({
        placeholder:"Select Tag Module"
    });
    $("#global_tag_type").select2({
        placeholder:"Select Tag Type"
    })
</script>
<!-- @Maulik@18062024 - remove data selected for edit after clicking on delete -->
<script type="text/javascript">
    function confirmDelete() {
        if (confirm('Are you sure want to delete?')) {
            $.ajax({
                type: 'GET',
                success: function(data) {
                    window.location.href = "<?=site_url();?>admin/global/question/tag/list";
                },
            });
            return true;
        } else {
            // Cancel deletion
            return false;
        }
    }
</script>