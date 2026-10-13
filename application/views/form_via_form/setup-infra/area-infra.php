<?php $this->load->view("layout/header"); ?>
<link href="<?= site_url(); ?>assets/externaljscss/jquery/jquery-ui.css" rel="stylesheet">

<style type="text/css">
    .form-heading{
        color: #000000;
        padding: 10px;
    }
    .site-form{
        padding-top: 5px !important;
    }

    .enable-checkbox{
        width: 20px;
        height: 20px;
    }

    .action_btn {
        display: initial !important;
        background: rgba(239, 239, 239) !important;
        margin-right: 5px;
    }

    .action_btn>i {
        /* color: #74777b !important; */
        color: #111c31 !important;
    }

    table.dataTable tbody th,
    table.dataTable tbody td {
        padding: 12px 10px !important;
    }

    .editIcon,
    .deleteIcon,
    .qrcodeBtn {
        /* font-size: 16px !important; */
        margin-left: 0px !important;
    }

    #sample_1 tbody td{
        max-width: 400px;
        text-align: left;
    }
    .enableBox{
        display: flex;
        justify-items: center;
        padding-left: 0px;
    }
    /* @maulik@19092024 - ##eyeicon */
    .action_btn {
        display: initial !important;
        /* background: rgba(239, 239, 239) !important; */
        background: rgb(255 255 255) !important;
        margin-left: 5px;
    }
</style>

<div class="m-content">
    <h4 style="text-align: center;color: darkblue;"><?=$mainform_data->fvf_main_form_name. ' > '. $plant_name;?><div></h4>

    <div class="row" style="padding-top: 19px;">
        <div class="col-md-12">
            <?php $site_id = ($site_id)? $site_id: 0;?>
            <a href="<?=site_url();?>admin/formviaform/main/field/setup-infra-new-plant/<?= $fvf_main_form_id."/".$site_id; ?>" class="btn btn-primary mb-3">Back</a>
            <div class="m-portlet m-portlet--tab">
                <h4 class="form-heading">Setup <?=$infra_label->area;?> Infra</h4>
                <form class="" method="post" action="<?=site_url();?>admin/formviaform/main/field/setup-infra-new/store-area">
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                    <input type="hidden" name="fvf_main_form_id" value="<?= $fvf_main_form_id; ?>">
                    <div class="m-portlet__body site-form">
                        <div class="row">
                            <div class="col-md-10">
                                <label class="form-label"><?=$infra_label->area;?> Name<span id="alert">*</span></label>
                                <select class="form-control" name="fvf_main_areas[]" id="area_ids" multiple="" style="width: 100%">
                                    <?php if($result){?>
                                    <option value="">All</option>
                                    <?php foreach($result as $key => $value){ ?>
                                        <option value="<?=$value->department_id;?>" ><?=$value->department_name;?></option>
                                    <?php }
                                    }?>
                                </select>
                                <!-- <input class="form-control m-input" type="text" value="" name="fvf_section_name" required=""> -->
                            </div>
                            <div class="col-2 section-name-button">
                                <button type="Submit" class="btn btn-success" style="margin-top: 28px;">Submit</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="m-portlet m-portlet--mobile">
        <?php $this->load->view("layout/flash_messages"); ?>
        <div class="m-portlet__body">
            <div class="enableBox">
                <label>Enable Area </label>
                <input type="checkbox" class="enable-checkbox" name="is_fvf_main_area" value="<?= $mainform_data->is_fvf_main_area;?>" id="enableDisableCheck" <?php if($mainform_data->is_fvf_main_area == 1){ echo "checked";}?> style="margin-left: 5px;"/>
            </div>
            <table id="sample_1" class="table-bordered display nowrap" style="width:100%">
                <thead>
                    <tr>
                        <th>Area Name</th>
                        <th>Plant Name</th>
                        <th>Line</th>
                        <th>Resource</th>
                        <th>Action (Delete)</th>
                    </tr>
                </thead>
                <tbody>
                <?php if($allData){
                    foreach($allData as $value){ ?>
                    <tr>
                        <td><?= $value['department_name']; ?></td>
                        <td><?= $plant_name; ?></td>
                        <td>
                            <a href="<?=site_url().'admin/formviaform/main/field/setup-infra-new-line/'. $fvf_main_form_id.'/'.$value['department_id']; ?>" title="Add Line" class="ml-2"><i class="fa fa-solid fa-plus-square editIcon mt-2"></i></a>
                            <!-- @maulik@19092024 - ##eyeicon -->
                            <a href="<?=site_url().'admin/formviaform/main/field/setup-infra-new-line/'. $fvf_main_form_id.'/'.$value['department_id']; ?>" title="View Line" class="action_btn"><i class="fa fa-eye mt-2" aria-hidden="true" style="font-size: 22px;"></i></a>
                            <!-- end@maulik -->
                        </td>
                        <td>
                            <a href="<?=site_url().'admin/formviaform/main/field/setup-infra-new-area-resource/'. $fvf_main_form_id.'/'.$value['department_id']; ?>" title="Add Resource" class="ml-2"><i class="fa fa-solid fa-plus-square editIcon mt-2"></i></a>
                            <!-- @maulik@19092024 - ##eyeicon -->
                            <a href="<?=site_url().'admin/formviaform/main/field/setup-infra-new-area-resource/'. $fvf_main_form_id.'/'.$value['department_id']; ?>" title="View Resource" class="action_btn"><i class="fa fa-eye mt-2" aria-hidden="true" style="font-size: 22px;"></i></a>
                            <!-- end@maulik -->
                        </td>
                        <td><a href="javascript:void(0);" onclick="deleteInfra(<?= $value['department_id'];?>)" class="ml-2"><i class="fa fa-trash-o editIcon mt-2"></i></a></td>
                    </tr>
                    <?php } 
                } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view("layout/DatatableJsCss"); ?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.css" integrity="sha512-3pIirOrwegjM6erE5gPSwkUzO+3cTjpnV9lexlNZqvupR64iZBnOOTiiLPb9M36zpMScbmUNIcHUqKD47M719g==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js" integrity="sha512-VEd+nq25CkR676O+pLBnDW09R7VQX9Mdiij052gVCp5yVH3jGtH70Ho/UUv4mJDsEdTvqRCFZg0NKGiojGnUCw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="<?= site_url(); ?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>

<script type="text/javascript">
    var SITEURL = "<?= site_url(); ?>";
    
    function deleteInfra(id)
    {
        if(id){
            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                type: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, delete it!'
            }).then(function(result) {
                if (result.value) {
                    $.ajax({
                        url: SITEURL+ 'admin/formviaform/main/field/setup-infra-new/delete/'+id,
                        type: "POST",
                        data: { fvf_main_field: 'fvf_main_areas', fvf_main_form_id: "<?= $fvf_main_form_id; ?>"},
                        success: function(data){
                            var result = $.parseJSON(data);
                            if(result.success == true){
                                Swal.fire({ title: "Deleted!", text: "Your file has been deleted.", icon: "success",allowOutsideClick: false }).then(function(result){ if(result.value){ location.reload();} });
                            }else{
                                Swal.fire({ title: "Cancelled", text: "Oops! Something wrong please try again :)", icon: "error" });
                            }
                        }
                    });
                }
            });
        }
    }
    
    var fvf_main_form_id = "<?= $fvf_main_form_id; ?>";
    $('#enableDisableCheck').on('click', function(){
        this.value = this.checked ? 1 : 0;
        var msg = (this.value == 1)? 'Enabled':' Disabled';
        $.ajax({
            url: SITEURL+'admin/formviaform/main/field/setup-infra-new/enable-infra',
            type: "POST",
            data: { 
                field_name: 'is_fvf_main_area',
                field_value: this.value,
                fvf_main_form_id: fvf_main_form_id
            },
            success: function(data){
                var result = $.parseJSON(data);
                    
                if(result.success == true){
                    Swal.fire({ title: msg+"!", text: "Successfully "+msg, icon: "success",allowOutsideClick: false }).then(function(result) { if (result.value) { location.reload();} });
                }else{
                    Swal.fire({ title: "Cancelled", text: "Oops! Something wrong please try again :)", icon: "error" });
                }
            }
        });
    }).change();

    $("#area_ids").select2({
        closeOnSelect: false
        //placeholder:"Select Site"
    })
    .on('select2:selecting', e => $(e.currentTarget).data('scrolltop', $('.select2-results__options').scrollTop()))
    .on('select2:select', e => $('.select2-results__options').scrollTop($(e.currentTarget).data('scrolltop')));

    $('#area_ids').on("select2:select", function (e) { 
        var data = e.params.data.text;
        if(data == 'All'){
            $("#area_ids > option").prop("selected","selected");
            $("#area_ids").trigger("change");
        }
    }).trigger("change");
    
    let dataTable;
    $(document).ready(function() {        
        $('#sample_1').DataTable().destroy();
        // Initialize DataTable
        dataTable = $('#sample_1').DataTable();
    });
   
</script>
<?php
    // $array_pass['checksheet_sites'] = $mainform_data->fvf_main_sites;
    // $array_pass['checksheet_plants'] = $mainform_data->fvf_main_plants;
    // $array_pass['checksheet_areas'] = $mainform_data->fvf_main_areas;
    // $array_pass['checksheet_lines'] = $mainform_data->fvf_main_lines;
    // $array_pass['checksheet_resources'] = $mainform_data->fvf_main_resources;
    // $array_pass['checksheet_subresources'] = $mainform_data->fvf_main_subresources;
    // $array_pass['is_sub_resource'] = 1;
    // $array_pass['is_select_call'] = 0;
    // $this->load->view("audit/question/infra_js",$array_pass);
?>