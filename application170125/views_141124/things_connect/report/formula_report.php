<?php $this->load->view("layout/header");?>
<style type="text/css">
	.AuditView{
		background: white;
	    padding: 16px;
	    border-radius: 14px;
	    margin-bottom: 15px;
	}
	.AuditView > p{
		font-size: 13px;
	}

	/* Status Color*/
	.Pending{
		background: orange;
	}
	.Approved{
		background:green;
		color: white;
	}
	.Rejected{
		background:red;
	}
	.contain_nc{
		background: red;
	}
	.allok{
		background: green;
		color:white;
	}
	h3.m-head-title{
		display: table-cell;
	    vertical-align: middle;
	    font-size: 1.3rem;
	    font-weight: 500;
	    font-family: Roboto;
	}
	div.m-demo__preview{
		border: none !important;
		padding: 0 !important;
		padding-top: 10px !important;
	}
</style>
<div class="m-content">
	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <span class="m-portlet__head-icon m--hide">
                        <i class="la la-gear"></i>
                    </span>
                    <h3 class="m-portlet__head-text">
                        <?=$report_data->report_name ?? 'Formula Report';?>
                    </h3>
                </div>
            </div>
        </div>
		<div class="m-portlet__body table-responsive">
			<table id="sample_1" class="table table-bordered display nowrap" style="width:100%">
				<thead>
					<tr> 
						<th>S.No.</th>
                        <th>Parameter name</th>
						<th>Formula</th>
					</tr>
				</thead>
				<tbody>
					<?php if(!empty($result)) : ?>
						<?php foreach ($result as $key => $row) : ?>
							<tr>
								<td><?=$row->id ?? 0;?></td>
								<td><?=$row->name ?? '';?></td>
								<td><?=$row->formula ?? '';?></td>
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
<script type="text/javascript">
	$('#sample_1').dataTable({
        order: [],
        dom: 'Bfrtip',
        buttons: [
            'excel'
        ],
        "drawCallback": function( settings ) {
            $(".company_status_change").bootstrapSwitch();
        },
        aoColumnDefs: [
            {
                bSortable: false,
                aTargets: [ -1 ]
            }
        ]
    });
</script>