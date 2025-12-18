<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$this->load->view("layout/header");
?>
<link rel="stylesheet" type="text/css" href="<?=site_url();?>assets/css/datatable_custom.css">
<style>
    .table-bordered th{
        color: #6E7079 !important;
    }
    .hidden{
        visibility:hidden;
    }
    .pagination-container {
        display: flex;
        justify-content: left;
        align-items: center;
        gap: 6px;
        margin-top: 20px;
    }

    .pagination-container a,
    .pagination-container strong {
        display: inline-block;
        padding: 6px 14px;
        border-radius: 6px;
        text-decoration: none;
        font-size: 14px;
        color: #4a4a4a;
        border: 1px solid #e0e0e0;
        background-color: #fff;
        transition: all 0.2s ease;
    }

    .pagination-container a:hover {
        background-color: #f5f5f5;
        border-color: #bdbdbd;
    }

    .pagination-container strong {
        background-color: #4f46e5; /* your blue tone */
        border-color: #4f46e5;
        color: white;
    }

</style>
<div class="m-content">
	<div class="m-portlet m-portlet--mobile bg-white mt-20 rounded-12">
		<div class="m-portlet__head">
			<div class="m-portlet__head-caption">
				<div class="m-portlet__head-title float-left">
					<h3 class="m-portlet__head-text">
						<?=$data_model_label_data->label_name;?>
					</h3>
				</div>
                <a href="<?=site_url('admin/data/model/lineup/');?><?=$data_model_id?>" class="btn btn-white hidden float-right" style="background-color: #F8FAFC !important;margin-top: 14px; margin-left: 7px; width:75px;" >Back</a>
			</div>
		</div>
        <?php $this->load->view("layout/flash_messages"); ?>
		<div class="m-portlet__body">
            <form method="post" action="<?=site_url('admin/data_model/DataModelController/updateTableData');?>" >
                <input type="hidden" name="data_model_id" value="<?=$data_model_id?>">
                <div class="m-portlet__body" style="padding-top: 0 !important;">
                    <div class="table-responsive">
                        <table id="sample_2" class="table-bordered display nowrap hidden" style="width:100%;">
                            <thead>
                                <tr>
                                    <th>Action</th>

                                    <?php foreach ($tags_list as $key => $value) : ?>
                                        <?php if(in_array($value->data_tag_column,$columns_list)) : ?>
                                            <th><?=$value->data_tag_name;?></th>
                                        <?php endif;?>
                                    <?php endforeach; ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($row_list as $rowindex => $row) : ?>
                                    <tr>
                                        <td>
                                            <input type="hidden" name="id[<?=$rowindex;?>]" value="<?=$row->id?>">
                                            <!-- <i style="float: left;cursor: pointer;" class="fa fa-close ml-3 deleteRow" data-id="<?=(!empty($row->id) ? $row->id : '');?>" data-rel="checkboxOptionTable"></i> -->
                                            <a class="deleteRow" data-id="<?=(!empty($row->id) ? $row->id : '');?>" data-rel="checkboxOptionTable"><img src="<?= site_url(); ?>assets/image_used/Delete.svg?>" alt="Delete" class="deleteIcon ml-0">  </a>
                                            <a class="viewDetail" data-rel="<?=$data_model_id?>" data-id="<?=(!empty($row->id) ? $row->id : '');?>"><img src="<?= site_url(); ?>assets/image_used/view.svg?>" alt="Machine Map"> </a>
                                        </td>
                                        <?php foreach ($tags_list as $key => $value) : ?>
                                            <?php if(in_array($value->data_tag_column,$columns_list)) : ?>
                                                <?php $columnname = $value->data_tag_column; ?>
                                                <td>
                                                    <input type="text" class="form-control" name="<?=$columnname?>[<?=$rowindex;?>]" value="<?=$row->$columnname;?>" >
                                                </td>
                                            <?php endif;?>
                                        <?php endforeach; ?>
                                    </tr>
                                <?php endforeach; ?>
                                
                            </tbody>
                        </table>
                    </div>
                    <div class="pagination-container" style="margin-top:15px;">
                        <?=$pagination_links;?>
                    </div>
                <!--end: Datatable -->
                </div>
                <div class="m-portlet__foot m-portlet__foot--fit">
                    <div class="m-form__actions">
                        <div class="row">
                            <div class="col-12">
                                <button type="button" class="btn btn-add addValueNew" id="addValueNew" data-rel="checkboxOptionTable"><img src="<?=site_url();?>assets/image_used/Group 1182.svg" style="margin-right: 6px;">Add New</button>
                                <button type="Submit" class="btn btn-success">
                                    Submit
                                </button>
                                <button type="button" onclick="window.location.href='<?=site_url('admin/data/model/lineup/');?><?=$data_model_id;?>'" class="btn btn-secondary">Cancel</button>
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

<div class="modal fade" id="dataModeldata" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">
            Data Model Details
        </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">
            &times;
          </span>
        </button>
      </div>
      <div class="modal-body">
          <div class="data-modeldata"></div>
      </div>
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
    $(document).ready(function () {
        $('.hidden').css('visibility', 'visible');
    });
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
        <?php foreach ($tags_list as $key => $value) : ?>
            <?php if(in_array($value->data_tag_column,$columns_list)) : ?>
                <?php $columnname = $value->data_tag_column; ?>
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

    $("#sample_2").on("click", ".viewDetail", function(){
	    var id = $(this).attr("data-id");
        var data_model_id = $(this).attr("data-rel");
	    $.ajax({
	        type: 'get',
	        url: site_url+'admin/data_model/DataModelController/dataModelDetail',
	        data:{data_model_id:data_model_id, id:id},
	        success:function(data){
	            $(".data-modeldata").html(data);
	            $('#dataModeldata').modal('toggle');
	        }
	    });
	});
</script>


