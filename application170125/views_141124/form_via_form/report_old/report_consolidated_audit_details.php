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
                        <?php if(!empty($mainQue)) : ?>
                            <th>Username</th>
                            <th>Date</th>
                            <?php foreach ($mainQue as $key => $row) : ?>
                                <th><?=$row['fvf_main_field_name']?></th>
                            <?php endforeach; ?>                        
                        <?php endif;?>
					</tr>
				</thead>
				<tbody>
				<?php
					$i = 1;
					foreach ($audit_data as $key => $row) {
				?>
					<tr>
						<td><?=$row['username'];?> </td>
                        <td><?=$row['audit_date'];?></td>
                        <?php if(!empty($row['answer'])) {

                            foreach ($row['answer'] as $as_key => $as_row) { ?>
                                <td><?=$as_row;?></td>
                            <?php }
                        }?>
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
