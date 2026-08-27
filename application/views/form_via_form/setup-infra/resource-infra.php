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
<?php $prev_res_name = '';
if($fvf_main_areas){
    $prev_res_name = 'A1';
} else if($fvf_main_lines){
    $prev_res_name = 'L1';
}
?>
<div class="m-content">
    <h4 style="text-align: center;color: darkblue;"><?=$mainform_data->fvf_main_form_name. " > ". $source_name;?><div></h4>
    <div class="row" style="padding-top: 19px;">
        <div class="col-md-12">            
            <?php $backToUrl = ($backToUrl)? $backToUrl: 0;?>
            <a href="<?=site_url().$backToUrl;?>" class="btn btn-primary mb-3">Back</a>
            <div class="m-portlet m-portlet--tab">                
                <div class="m-portlet__body site-form">
                    <div class="row">
                        <div class="col-md-10">
                            <label><?=$infra_label->resource;?> Question</label>
                            <input type="text" name="fvf_main_resource_question" id="resource_question" class="form-control" placeholder="" value="<?=$mainform_data->fvf_main_resource_question;?>" style="width: 100%; margin-right: 10px;">
                            <!-- <span class="error" id="question_error"></span> -->
                        </div>
                        <div class="col-2 section-name-button">
                        <button type="button" class="btn btn-success" onclick="addQuestion();" style="margin-top: 28px;">Submit</button>
                        </div>
                    </div>
                </div>                
            </div>

            <div class="m-portlet m-portlet--tab">
                <h4 class="form-heading">Setup <?=$infra_label->resource;?> Infra</h4>
                <form class="" method="post" action="<?=site_url();?>admin/formviaform/main/field/setup-infra-new/store-resource">
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                    <input type="hidden" name="fvf_main_form_id" value="<?= $fvf_main_form_id; ?>">
                    <input type="hidden" name="fvf_main_areas" value="<?= $fvf_main_areas; ?>">
                    <input type="hidden" name="fvf_main_lines" value="<?= $fvf_main_lines; ?>">
                    <div class="m-portlet__body site-form">
                        <div class="row">
                            <div class="col-md-10">
                                <label class="form-label"><?=$infra_label->resource;?> Name<span id="alert">*</span></label>
                                <select class="form-control" name="fvf_main_resources[]" id="resource_ids" multiple="" style="width: 100%">
                                    <?php if($result){?>
                                    <option value="">All</option>
                                    <?php foreach($result as $key => $value){ ?>
                                        <option value="<?=$value->location_id;?>" ><?=$value->location_name;?></option>
                                    <?php }
                                    } ?>
                                </select>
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
            <div class="col-md-12 row">
                <div class="col-md-3 enableBox">
                <label>Enable Resource </label>
                <input type="checkbox" class="enable-checkbox" name="is_fvf_main_resource" value="<?= $mainform_data->is_fvf_main_resource;?>" id="enableDisableCheck" <?php if($mainform_data->is_fvf_main_resource == 1){ echo "checked";}?> style="margin-left: 5px;"/>
                </div>
            </div>
            

            
            <table id="sample_1" class="table-bordered display nowrap" style="width:100%">
                <thead>
                    <tr>
                        <th>Resource name</th>
                        <th>Area Name</th>
                        <?php if($fvf_main_lines){ ?>
                            <th>Line Name</th>
                        <?php } ?>
                        <th>Subresource</th>
                        <th>Action (Delete)</th>
                    </tr>
                </thead>
                <tbody>
                <?php if($allData){
                    foreach($allData as $value){ ?>
                    <tr>
                        <td><?= $value['location_name']; ?></td>
                        <td><?= !empty($value['department_name'])? $value['department_name']: ''; ?></td>
                        <?php if($fvf_main_lines){ ?>
                            <td><?= !empty($value['line_name'])? $value['line_name']: ''; ?></td>
                        <?php } ?>
                        <td>
                            <a href="<?=site_url().'admin/formviaform/main/field/setup-infra-new-subresource/'. $fvf_main_form_id.'/'.$value['location_id']."?type=".$prev_res_name; ?>" title="Add Sub Resource" class="ml-2"><i class="fa fa-solid fa-plus-square editIcon mt-2"></i></a>
                            <!-- @maulik@19092024 - ##eyeicon -->
                            <a href="<?=site_url().'admin/formviaform/main/field/setup-infra-new-subresource/'. $fvf_main_form_id.'/'.$value['location_id']."?type=".$prev_res_name; ?>" title="View Sub Resource" class="action_btn"><i class="fa fa-eye mt-2" aria-hidden="true" style="font-size: 22px;"></i></a>
                            <!-- end@maulik -->
                        </td>
                        <td><a href="javascript:void(0);" onclick="deleteInfra(<?= $value['location_id'];?>)" class="ml-2"><i class="fa fa-trash-o editIcon mt-2"></i></a></td>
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
    var fvf_main_form_id = "<?= $fvf_main_form_id; ?>";

    function addQuestion(){
        var resource_question = $("#resource_question").val();
        // $("#question_error").html('');
        // if(resource_question == ''){
        //     $("#question_error").html('Please enter subresource question.');
        // }else{
            $.ajax({
                url: SITEURL+'admin/formviaform/main/field/setup-infra-new/add-resource-question',
                type: "POST",
                data: { 
                    fvf_main_resource_question: resource_question,
                    fvf_main_form_id: fvf_main_form_id
                },
                success: function(data){
                    var result = $.parseJSON(data);                            
                    if(result.success == true){
                        Swal.fire({ title: "Success!", text: result.message, icon: "success",allowOutsideClick: false }).then(function(result){ if(result.value){ location.reload();} });
                    }else{
                        Swal.fire({ title: "Error", text: result.message });
                    }
                }
            });
        // }
    }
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
                        data: { fvf_main_field: 'fvf_main_resources', fvf_main_form_id: "<?= $fvf_main_form_id; ?>"},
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
    
    $('#enableDisableCheck').on('click', function(){
        this.value = this.checked ? 1 : 0;
        var msg = (this.value == 1)? 'Enabled':' Disabled';
        $.ajax({
            url: SITEURL+'admin/formviaform/main/field/setup-infra-new/enable-infra',
            type: "POST",
            data: { 
                field_name: 'is_fvf_main_resource',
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

    $("#resource_ids").select2({
        closeOnSelect: false
        //placeholder:"Select Site"
    })
    .on('select2:selecting', e => $(e.currentTarget).data('scrolltop', $('.select2-results__options').scrollTop()))
    .on('select2:select', e => $('.select2-results__options').scrollTop($(e.currentTarget).data('scrolltop')));

    $('#resource_ids').on("select2:select", function (e) { 
        var data = e.params.data.text;
        if(data == 'All'){
            $("#resource_ids > option").prop("selected","selected");
            $("#resource_ids").trigger("change");
        }
    }).trigger("change");
    
    let dataTable;
    $(document).ready(function() {        
        $('#sample_1').DataTable().destroy();
        // Initialize DataTable
        dataTable = $('#sample_1').DataTable();
    });
   
</script>