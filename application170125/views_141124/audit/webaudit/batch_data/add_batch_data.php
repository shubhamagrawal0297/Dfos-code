<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
$dylabels = $this->Sitefunction->getDynamicLables();
?>
<?php $this->load->view("layout/header");?>
<style>
    #sample_2 thead th {
        max-width: 750px !important; 
        min-width: 200px !important;
        white-space: normal;
    }
    #sample_2 tbody td {
        max-width: 750px !important; 
        min-width: 200px !important;
        white-space: normal;
    }
</style>
<div class="m-content">

	<div style="display: block;text-align: right;">
		<a href="<?=site_url();?>admin/audit/mychecksheet" class="btn btn-primary" style="margin-bottom: 10px;text-align: right;display: none;">My checksheets</a>
	</div>
	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__head">
			<div class="m-portlet__head-caption">
				<div class="m-portlet__head-title">
					<h3 class="m-portlet__head-text">
						<!-- IOT Compability Reources -->
						IOT Compatible Resources / Batch Data Add/Edit
					</h3>
				</div>
			</div>
		</div>

		<div class="m-portlet__body">
            <form method="post" action="<?=site_url('admin/audit/webaudit/AuditDashModuleController/updateBatchTableData');?>" >
                <input type="hidden" name="resource_id" value="<?=$resource_id?>">
                <div class="table-responsive">
                    <table id="sample_2" class="table-bordered display nowrap">
                        <thead>
                            <tr>
                                <th>Action</th>
                                <?php foreach ($columns_list as $key => $value) : ?>
                                    <?php if($value != 'created_at' && $value != 'id') : ?>
                                        <?php 
                                            $tag_type = ucfirst($value);
                                            if($value != 'id') {
                                                $tag_type = $this->SitefunctionIot->get_data_by_id("ank_tags","tag_id",substr($value, 3),"tag_type",array(),"","","","row")->tag_type ?? ''; 
                                                $tag_type = $tag_type.'('.$value.')';
                                            }
                                        ?>
                                        <th><?=$tag_type;?></th>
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
                                    <?php foreach ($columns_list as $key => $tagname) : ?>
                                        <?php if($tagname != 'created_at' && $tagname != 'id') : ?>
                                            <td>
                                                <input type="text" class="form-control" name="<?=$tagname?>[<?=$rowindex;?>]" value="<?=$row->$tagname;?>" >
                                            </td>
                                        <?php endif;?>
                                    <?php endforeach; ?>
                                </tr>
                            <?php endforeach; ?>
                            
                        </tbody>
                    </table>
                <!--end: Datatable -->
                </div>
                <div class="group-btn" style="text-align: right;margin-top: 15px;">
                    <strong style="text-decoration: underline;cursor: pointer;" class="addValueNew" data-rel="checkboxOptionTable" >Add New Value</strong>
                    <input class="btn btn-success m-btn" type="submit" name="submit" value="Submit">
                </div>
            </form>
		</div>
	</div>
	
</div>
<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>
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
        <?php foreach ($columns_list as $key => $tagname) : ?>
            <?php if($tagname != 'created_at' && $tagname != 'id') : ?>
                row_html += '<td><input type="text" class="form-control" name="<?=$tagname?>['+total_count+']" value="" ></td>';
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
                batchDataDelete(id);
            }else{
                return false;
            }
        }else{
            $(this).parent().parent().remove();
        }
    });
    function batchDataDelete(id){
        var resource_id = "<?=$resource_id?>";
        $.ajax({
            type: 'get',
            url: site_url+"admin/audit/webaudit/AuditDashModuleController/deleteBatchTableRow",
            data: {id:id,resource_id:resource_id},
            success: function (data) {
                console.log(data);
            }
        });
    }
</script>