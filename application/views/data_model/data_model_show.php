<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$this->load->view("layout/header");
?>
<link rel="stylesheet" type="text/css" href="<?=site_url();?>assets/css/datatable_custom.css">
<style>
    .table-bordered th{
        color: #6E7079 !important;
    }
    .dataTables_wrapper{
        /* margin-top: 0 !important; */
    }
</style>
<div class="m-content">
	<div class="m-portlet m-portlet--mobile bg-white mt-20 rounded-12">
		<div class="m-portlet__head">
			<div class="m-portlet__head-caption">
				<div class="m-portlet__head-title">
					<h3 class="m-portlet__head-text">
						<?=$data_model_label_data->label_name;?>
					</h3>
				</div>
			</div>
		</div>
        <?php $this->load->view("layout/flash_messages"); ?>
		<div class="m-portlet__body">
            <form method="post" action="<?=site_url('admin/data_model/DataModelController/updateTableData');?>" >
                <input type="hidden" name="data_model_id" value="<?=$data_model_id?>">
                <div class="m-portlet__body" style="padding-top: 0 !important;">
                    <table id="sample_2" class="table table-bordered" style="width:100%;">
                        <thead>
                            <tr>
                                <th>Action</th>
                                <?php foreach ($columns_list as $key => $value) : ?>
                                    <?php if($value != 'created_at' && $value != 'id' && $value != 'updated_at' && $value != 'deleted_at' && $value != 'reference_audit_id') : ?>
                                        <?php 
                                            if($value != 'id') {
                                                $column_name = $this->SitefunctionIot->get_data_by_id("data_model_tags","data_tag_column",$value,"data_tag_name",array("data_model_id"=>$data_model_id),"","","","row")->data_tag_name ?? ''; 
                                                $column_name = $column_name.'('.$value.')';
                                            }
                                        ?>
                                        <th><?=$column_name;?></th>
                                    <?php endif;?>
                                <?php endforeach; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($row_list as $rowindex => $row) : ?>
                                <tr>
                                    <td>
                                        <input type="hidden" name="id[<?=$rowindex;?>]" value="<?=$row->id?>">
                                        <i style="float: left;cursor: pointer;" class="fa fa-close ml-3 deleteRow" data-id="<?=(!empty($row->id) ? $row->id : '');?>" data-rel="checkboxOptionTable"></i>
                                    </td>
                                    <?php foreach ($columns_list as $key => $columnname) : ?>
                                        <?php if($columnname != 'created_at' && $columnname != 'id' && $columnname != 'updated_at' && $columnname != 'deleted_at' && $columnname != 'reference_audit_id') : ?>
                                            <td>
                                                <input type="text" class="form-control" name="<?=$columnname?>[<?=$rowindex;?>]" value="<?=$row->$columnname;?>" >
                                            </td>
                                        <?php endif;?>
                                    <?php endforeach; ?>
                                </tr>
                            <?php endforeach; ?>
                            
                        </tbody>
                    </table>
                <!--end: Datatable -->
                </div>
                <div class="m-portlet__foot m-portlet__foot--fit">
                    <div class="m-form__actions">
                        <div class="row">
                            <div class="col-12">
                                <button type="button" class="btn btn-add addValueNew" id="addValueNew" data-rel="checkboxOptionTable"><img src="<?=site_url();?>assets/image_used/Group 1182.svg" style="margin-right: 6px;">Add New Value</button>
                                <button type="Submit" class="btn btn-success">
                                    Submit
                                </button>
                                <button type="button" onclick="window.location.href='<?=site_url('admin/production/quantity/add/');?><?=$data_model_id;?>?type=<?=$type;?>'" class="btn btn-secondary">Cancel</button>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- <div class="group-btn" style="text-align: right;margin-top: 15px;">
                    <strong style="text-decoration: underline;cursor: pointer;" class="addValueNew" data-rel="checkboxOptionTable" >Add New Value</strong>
                    <input class="btn btn-success m-btn" type="submit" name="submit" value="Submit">
                </div> -->
            </form>
		</div>
	</div>
</div>	

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/newDesignJsCss");?>
<?php $this->load->view("layout/DatatableJsCss");?>

<style type="text/css">
	#sample_1 tbody td {
	    max-width: 400px;
	    white-space: nowrap;
	}
</style>
<script type="text/javascript">
    $('#sample_2').dataTable({
        "paging":   false,
        "ordering": false,
        "info":     false,
        "searching": false
    });
    var total_count = "<?=count($row_list) ?? 0;?>";
    total_count--;
    $(".addValueNew").click(function(){
        total_count++;
        var row_html = '<tr><td><input type="hidden" name="id['+total_count+']" value="0"><i style="float: left;cursor: pointer;" class="fa fa-close ml-3 deleteRow" data-id="" data-rel="checkboxOptionTable"></i></td>';
        <?php foreach ($columns_list as $key => $columnname) : ?>
            <?php if($columnname != 'created_at' && $columnname != 'id' && $columnname != 'updated_at' && $columnname != 'deleted_at' && $columnname != 'reference_audit_id') : ?>
                row_html += '<td><input type="text" class="form-control" name="<?=$columnname?>['+total_count+']" value="" ></td>';
            <?php endif;?>
        <?php endforeach; ?>
        row_html += '<tr>';
        // var row_html += '<tr>';
        $("#sample_2").append(row_html);
    });
    $("#sample_2").on('click','.deleteRow',function(){
        var id = $(this).attr("data-id");
        if(typeof id !='undefined' && id != ''){
            var confirm_action = confirm("Are you sure to delete!");
            if (confirm_action == true) {
                $(this).parent().parent().remove();
                DataDelete(id);
            }else{
                return false;
            }
        }else{
            $(this).parent().parent().remove();
        }
    });
    function DataDelete(id){
        var data_model_id = "<?=$data_model_id?>";
        $.ajax({
            type: 'get',
            url: site_url+"admin/data_model/DataModelController/deleteTableRow",
            data: {id:id,data_model_id:data_model_id},
            success: function (data) {
                console.log(data);
            }
        });
    }

    $(".btn-export").on("click",  function(){
        var data_model_id = $(this).attr("rel");
        $.ajax({
            type: 'get',
            url: site_url+'admin/data_model/DataModelController/exportRowTable',
            data:{data_model_id:data_model_id},   
            success:function(data){
                var respons = JSON.parse(data);
                var filename = respons.name;
                var fileurl = respons.file;
                // console.log(respons.file);
                // window.open(respons.file,'_blank',filename);

                var downloadLink = document.createElement("a");
                downloadLink.href = fileurl;
                downloadLink.download = filename;

                document.body.appendChild(downloadLink);
                downloadLink.click();
                document.body.removeChild(downloadLink);
            }
        });
    });
    $(".btn-tag-ref").on("click", function(){
        var data_model_id = $(this).attr("rel");
        $.ajax({
            type: 'get',
            url: site_url+'admin/data_model/DataModelController/exportTagRef',
            data:{data_model_id:data_model_id},   
            success:function(data){
                var respons = JSON.parse(data);
                var filename = respons.name;
                var fileurl = respons.file;
                var downloadLink = document.createElement("a");
                downloadLink.href = fileurl;
                downloadLink.download = filename;
                document.body.appendChild(downloadLink);
                downloadLink.click();
                document.body.removeChild(downloadLink);
            }
        });
    });
    $(".custom-file-input").on("change", function(){
        var data_model_id = $(this).attr("rel");
        // alert(location_id);
        if(!data_model_id){
            return false;
        }
        var files = $(this)[0].files;
        if(files.length <= 0){
            return false;
        }
        var data = {data_model_id:data_model_id};
        var formData = new FormData();
        formData.append("data", JSON.stringify(data));
        formData.append('machine_data_file',files[0]);
        $.ajax({
            type: "POST",
            url: site_url+'admin/data_model/DataModelController/uploadMachineData',
            data: formData,
            // dataType: 'json',
            contentType: false,
            processData: false,
            success: function (response) {
                var res = JSON.parse(response);
                if(confirm(res.message)){
					// location.reload();
				}
				location.reload();
                // console.log(response);                      
            }
        });
        // var newfile = document.getElementById("file2");
        // newfile.value = newfile.defaultValue;
    });
</script>


