<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
?>
<?php $this->load->view("layout/header");?>
<div class="m-content">
    <div class="m-portlet m-portlet--mobile">
    	<div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title" style="width: 100%;">
                    <span class="m-portlet__head-icon m--hide">
                        <i class="la la-gear"></i>
                    </span>
                    <h3 class="m-portlet__head-text">
                        Consolidated Report
                    </h3>
                </div>
            </div>
        </div>
		<div class="m-portlet__body">
			<table id="sample_1" class="table-bordered display nowrap" style="width:100%">
				<thead>
					<tr>
						<th>ID</th>
						<th>Name</th>
						<th>Action</th>
					</tr>
				</thead>
				<tbody>
				<?php
					$i = 1;
					foreach ($form_list as $key => $value) {
				?>
					<tr>
						<td><?=$i++;?></td>
                        <td><?=$value['fvf_main_form_name'];?></td>
                        <td>
                        	<a href="<?=site_url()?>admin/formviaform/consolidated/report/view?form_id=<?=$value['fvf_main_form_id'];?>" class="btn btn-info" >View Details</a>
                        	<a href="<?=site_url();?>admin/formviaform/consolidated/report/generate?form_id=<?=$value['fvf_main_form_id'];?>" class="btn btn-primary">Excel</a>
                        </td>
					</tr>
				<?php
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
            {extend: 'excel', text: 'Export to Excel'}	//'excel'
        ],
    });
</script>
