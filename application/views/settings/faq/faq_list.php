<?php 
// echo "<pre>";print_r($faq_list);exit();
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
                                FAQ 
                            </h3>
                        </div>
                    </div>
                </div>
                <?php $this->load->view("layout/flash_messages"); ?>
                <!--begin::Form-->
                <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url('admin/dashboard/faq/add');?>" id="faq_form" enctype="multipart/form-data">

                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                    <input type="hidden" name="faq_id" id="faq_id" value="<?=$faq['faq_id']?>">
                    <div class="m-portlet__body">
                        <div class="form-group m-form__group row">
                            <div class="col-md-12">
                                <div class="form-group m-form__group row">
                                    <label for="example-text-input" class="form-label">
                                        FAQ Question <span class="required-star">*</span>
                                    </label>
                                    <input type="text" name="faq_question" value="<?=$faq['faq_question']?>" id="faq_question" class="form-control">
                                </div>
                            </div>  
                            <div class="col-md-12">
                                <div class="form-group m-form__group row">
                                    <label for="example-text-input" class="form-label">
                                        FAQ Answer <span class="required-star">*</span>
                                    </label>
                                    <textarea name="faq_answer" id="faq_answer" class="form-control" rows="5"><?=$faq['faq_answer']?></textarea>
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
                                        <a href="<?=site_url('admin/dashboard/faq');?>" class="btn btn-secondary"> Cancel</a>
                                    </div>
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
                        <th>FAQ ID</th>
                        <th>FAQ Question</th>
                        <th>FAQ Answer</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($faq_list)) :  $i = 1; ?>
                    <?php foreach ($faq_list as $key => $row): ?>
                    <tr>
                        <td><?=$i++;?></td>
                        <td><?=$row['faq_question'];?></td>
                        <td><?=$row['faq_answer'];?></td>
                        <td>
                            <a href="<?=site_url();?>admin/dashboard/faq/delete/<?=$row['faq_id'];?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon"></i></a>&nbsp;
                            <a href="<?=site_url();?>admin/dashboard/faq?faq_id=<?=$row['faq_id'];?>" id="editBtn"><i class="flaticon-edit-1 editIcon"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>
<script type="text/javascript">
    
</script>
<script type="text/javascript">
    $('#siteList_user').select2({
        placeholder:"Select Site"
    });  
    $('#plantList_user').select2({
        placeholder:"Select Plant"
    }); 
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
    function function_preview(img_id){
        $('#imagepreview_'+img_id).attr('src', $('#imageresource_'+img_id).attr('src')); 
        $('#imagemodal_'+img_id).modal('show');
    }
</script>
<script type="text/javascript">
    $('#siteList_user').on('change', function() {
        var site_id = $(this).val();
        var grid_id = $("#grid_id").val();
        getPlantList_Checksheet(site_id,grid_id);
    }).trigger("change");

    $('#plantList_user').on('change', function(){
        // var plant_id = $(this).val();
        // var site_id = $('#siteList_user').find(":selected").val();
        // checkGridList(site_id,plant_id);
    });
    
    function getPlantList_Checksheet(site_id,grid_id)
    {
        $.ajax({
            url : site_url+"admin/settings/image/ImagesController/plantListAjax",
            type : 'GET',
            data : {site_id:site_id,grid_id:grid_id},
            timeout: 10000,
            success : function(data) { 
                $('#plantList_user').find('option').remove(); 
                $('#plantList_user').append($("<option></option>").attr("value",'').text("---Select Plant---")); 
                if(data && data !='' && data !='false'){
                    var data = JSON.parse(data);
                    $.each(data, function(key, value) {   
                        $('#plantList_user').append($("<option></option>").attr("value",value.plant_id).text(value.plant_name));
                    });

                    if(typeof plant_id !='undefined'){
                        $('#plantList_user option[value="'+plant_id+'"]').attr("selected","selected");
                    }
                }
            },
            error : function(request,error)
            {
                alert("Request: "+JSON.stringify(request));
            }
        });
    }
    function checkGridList(site_id,plant_id){
        $.ajax({
            url : site_url+"admin/settings/image/ImagesController/GridListAjax",
            type : 'get',
            data : {site_id:site_id,plant_id:plant_id},
            // timeout: 10000,
            success : function(data) {  
                if(data && data != '' && data !='false')
                {
                    var data = JSON.parse(data);
                    $("#grid_id").val(data['grid_id']);
                    $("#name").val(data['name']);
                    $("#num_cols").val(data['num_cols']);
                    $("#num_rows").val(data['num_rows']);
                }
            },
            // error : function(request,error)
            // {
            //     alert("Request: "+JSON.stringify(request));
            // }
        });
    }

</script>
<script type="text/javascript">
  $(function() {
    var imagesPreview = function(input, placeToInsertImagePreview) {
        if (input.files) {
            var filesAmount = input.files.length;
            for (i = 0; i < filesAmount; i++) {
                var reader = new FileReader();
                reader.onload = function(event) {
                    $($.parseHTML('<img>')).attr('src', event.target.result).appendTo(placeToInsertImagePreview);
                }
                reader.readAsDataURL(input.files[i]);
            }
        }
    };
    $('#gallery-photo-add').on('change', function() {
        imagesPreview(this, 'div.gallery');
    });
});
</script>