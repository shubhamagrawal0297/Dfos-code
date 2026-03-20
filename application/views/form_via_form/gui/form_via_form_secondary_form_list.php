<?php $this->load->view("layout/header"); ?>
<link rel="stylesheet" type="text/css" href="<?=site_url();?>assets/css/datatable_custom.css">
<style>
    .hidden{
        visibility:hidden;
    }
</style>
<div class="m-content">
	<div class="m-portlet m-portlet--mobile bg-white mt-20 rounded-12">
		<div class="m-portlet__head">
			<div class="m-portlet__head-caption">
				<div class="m-portlet__head-title float-left">
					<h3 class="m-portlet__head-text">
						<?=$main_form->fvf_main_form_name;?> / Secondary Form List
					</h3>
				</div>
                <a href="<?=site_url('admin/formviaform/gui/flow');?>" class="btn btn-white hidden float-right" style="background-color: #F8FAFC !important;margin-top: 14px; margin-left: 7px; width:75px;" >Back</a>
			</div>
		</div>
    </div>
    <div class="m-portlet m-portlet--mobile">
        <?php $this->load->view("layout/flash_messages"); ?>
		<div class="m-portlet__body">  
            <table id="sample_1" class="table-bordered display nowrap hidden" style="width:100%;">
                <thead>
                    <tr>
                        <th>Id</th>
                        <th>Controls</th>
                        <th>Form Name</th>
                        <th>Assigned Users</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($secondary_forms as $rowindex => $row) : ?>
                        <tr>
                            <td>
                                <span><?=$row->fvf_main_form_id?></span>
                            </td>
                            <td>
                                <div class="d-flex">
                                    <a class="mr-2" style="padding: 11px;border-radius: 0.25rem; background:#F8FAFC" href="<?= site_url(); ?>admin/formviaform/main/field/sections/<?=$row->fvf_main_form_id?>" title="Section"><img src="<?= site_url(); ?>/assets/image_used/data-2.svg"  width="16px" ></a>
                                </div>
                            </td>
                            <td>
                                <span><?=$row->fvf_main_form_name?></span>
                            </td>
                            <td>
                                <span><?=$row->assigned_users?></span>
                            </td>
                            <td>
                                <span class="m-switch m-switch--outline m-switch--warning">
                                    <label>
                                        <input type="checkbox" class="secondary_form_status" name="secondary_form_status" rel="<?=$row->fvf_main_form_id?>" <?=($row->fvf_main_form_status == 0 ? 'checked' : '');?> >
                                        <span></span>
                                    </label>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    
                </tbody>
            </table>
	    </div>
    </div>
</div>	

<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view("layout/newDesignJsCss");?>
<?php $this->load->view("layout/DatatableJsCss"); ?>

<style type="text/css">
	#sample_1 tbody td {
	    max-width: 400px;
	    white-space: nowrap;
	}
    div.dt-buttons{
        right:0 !important;
    }
</style>
<script type="text/javascript">
    $(document).ready(function () {
        $('.hidden').css('visibility', 'visible');
    });

    $('#sample_1').DataTable({
        scrollX: true,       // horizontal scroll
        scrollCollapse: true,
        paging: true,
        fixedHeader: true,
        order: [],
        dom: 'fBrtlip',
        //scrollX: true,
        buttons: [
            //'excel'
            {
                extend: 'excelHtml5',
                text: '<img src="<?=site_url();?>assets/image_used/Group 1181.svg" width="16px" style="margin-right: 8px;"> EXCEL',
                titleAttr: 'Excel',
            }
        ],
        "language": {
            "search": '<img src="<?=site_url();?>assets/image_used/Search.svg" width="16px" style="margin-right: 8px;">',
            "searchPlaceholder": "Search",
            "lengthMenu": '_MENU_ items per page',
            "info": '_START_ - _END_ of _TOTAL_ items',
        },
        pageLength: 10,
        initComplete: function() {
        //  Append the QR button once the table initializes
            
        },
        "lengthMenu": [10, 50, 100, 200, 500],
    });
    
    $(document).on('change', '.secondary_form_status', function(e) {
        e.preventDefault(); // Prevent immediate toggle
        var $this = $(this);
        var fvf_main_form_id = $this.attr("rel");
        var status = e.target.checked;
        status = status == true ? 'Enable' : 'Disable';
        var csrf_token = '<?= $this->security->get_csrf_hash(); ?>';
        $.ajax({
            type: 'POST',
            url: site_url + 'admin/form_via_form/FormViaFormGuiController/secondaryformStatusAction',
            data: {
                status: status,
                id: fvf_main_form_id,
                'csrf_token': csrf_token
            },
            success: function(data) {
                // location.reload();
            }
        });
    });

</script>


