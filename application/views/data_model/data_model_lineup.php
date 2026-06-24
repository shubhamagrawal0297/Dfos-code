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
    #sample_2_filter input { 
        border: 1px solid #dbe3ee !important;
        border-radius: 8px !important;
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
                <a href="<?=site_url('admin/data/model/view');?>" class="btn btn-white hidden float-right" style="background-color: #F8FAFC !important;margin-top: 14px; margin-left: 7px; width:75px;" >Back</a>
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
                                    <th><strong><?= $unique_column;?></strong></th>
                                    <th><strong>Action</strong></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($row_list as $rowindex => $row) : ?>
                                    <tr>
                                        <td>
                                            <a href="<?=site_url('admin/data/model/data/edit/');?><?=$data_model_id;?>?question_answer_id=<?=$row->$unique_column;?>" style="color: #1B7EBC;"><?=$row->$unique_column;?></a>
                                        </td>
                                        <td>
                                            <a href="<?=site_url('admin/data/model/data/edit/');?><?=$data_model_id;?>?question_answer_id=<?=$row->$unique_column;?>" class="btn btn-success">View</a>
                                        </td>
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
    $(document).ready(function () {
        $('.hidden').css('visibility', 'visible');
    });
    $('#sample_2').dataTable({
        "paging":   false,
        "ordering": false,
        "info":     false,
        //"searching": false,
        dom: 'frtlip',
        "language": {
            "search": '<img src="<?=site_url();?>assets/image_used/Search.svg" width="16px" style="margin-right: 8px;">',
            "searchPlaceholder": "Search",
        },
    });
    
</script>


