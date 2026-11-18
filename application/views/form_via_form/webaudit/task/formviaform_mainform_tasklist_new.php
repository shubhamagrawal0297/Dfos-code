<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
$user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
$Authorization = $this->AuditDashModel->getUserAuthToken($user_id);
if(!empty($_GET['form_id'])){
	$select_form_status = $_GET['status'];
	$selected_form_id = $_GET['form_id'];
} else {
	$select_form_status = 0;
	$selected_form_id = $form_list[0]->form_id.'-'.$form_list[0]->type;
}

?>
<?php $this->load->view("layout/header");?>

<style type="text/css">
	.AuditView{
		background: white;
	    padding: 16px;
	    border-radius: 14px;
	    margin-bottom: 15px;
	}
	.dataTables_length {
      display: none; /* Hide the page length element */
    }
	.AuditView > p{
		font-size: 13px;
	}
	.Approved, .Approved > a{
		background: green;
		color: white;
	}
	.Rejected , .Rejected > a{
		background: red;
		color:white;
	}
	.Pending, .Pending > a{
		background: orange;
		color:black;
	}
	.line-connect{
	   	width: 5%;text-align: center;font-size: 30px;border-top: 3px dotted #7d7c7c; float: left; margin: 6% 2% 0 2%;/*height: 32px;*/
	}
	.line-connect:last-child{ display: none; }
	.subFormBtn{ color: #fff !important; }
	.subforminfo{
		float: right;
	    font-size: 18px;
	    cursor: pointer;
	}
	.subcircle{
		font-size: 25px;
	}
	.nav-item > .active{
		background: none;
		border-radius: 0;
	}
	.nav-item{
		border: 1px solid black;
	}
</style>
<div class="m-content">
	<!-- <div style="display: block;text-align: right;">
		<a href="<?=site_url();?>admin/web/formviaform/main/formlist" class="btn btn-primary" style="margin-bottom: 10px;text-align: right;">My Forms</a>

		<button onclick="check()" class="btn btn-primary" style="margin-bottom: 10px;text-align: right;">Check</a>
	</div> -->
	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title" style="float:left;">
                    <h3 class="m-portlet__head-text">
                        <?=$title_name;?>
                    </h3>
                </div>
				<div class="float-right mt-3">
					<a type="button" class="btn btn-primary" href="<?=site_url();?>admin/web/formviaform/tasktome/nc-list">Switch To New Screen</a>
				</div>
            </div>
        </div>
		<div class="m-portlet__body">
			<div class="mb-3">
				<select id="formList" style="width: 45%;" onchange="getNCForm()">
					<?php foreach ($form_list as $value) {
					$form_id =$value->form_id.'-'.$value->type; ?>
					<option value="<?=$form_id?>"><?=$value->form_name?></option>
					<?php } ?>
				</select>

				<select id="status" style="width: 45%;" onchange="getNCForm()">
					
					<option value="0">All</option>
					<option value="1">Pending</option>
					<option value="2">Completed</option>
					
				</select>&nbsp;&nbsp;&nbsp;
				<label><b>Pending Task:</b> <span id="total_pending_task">0</span></label>

			</div>
			<table id="sample_1" class="table-bordered display nowrap" style="width:100%">
				<thead>
					<tr>
						<th>
							ID
						</th>
						<th>
							Audit Date
						</th>
						<th>
							Main Form Name
						</th>
						<th>
							Task assigner
						</th>
						<th>
							Answer
						</th>
						<th>
							Answer Image
						</th>
					</tr>
				</thead>
			</table>
		</div>
	</div>
</div>

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<script type="text/javascript">

	var baseUrl = '<?=site_url(); ?>';
	$(document).ready(function() {
		$('#formList').select2();
		$('#status').select2();
	});
	$('#formList').val(<?= json_encode(htmlspecialchars((string) $selected_form_id, ENT_QUOTES, 'UTF-8')); ?>).trigger('change');
	$('#status').val(<?= json_encode(htmlspecialchars((string) $select_form_status, ENT_QUOTES, 'UTF-8')); ?>).trigger('change');
	var offset = 0;
	// $('#formList').change(function(){
    // var value = $(this).val();

    // // Set selected 
    // $('#formList').val(value);
    // $('#formList').select2().trigger('change');
    function getNCForm() {
    	var form_id = $('#formList').val();
    	var status = $('#status').val();
    	window.history.pushState('DFOS | Dashboard', 'Title', baseUrl+'admin/web/formviaform/main/task/list/new?form_id='+form_id+'&status='+status);
    	$('#sample_1').DataTable().destroy();
    	$('#sample_1').DataTable({
    		searching: false,
    		order: [],
    		pageLength : 20,
    		lengthChange : false,
    		'processing': true,
			'serverSide': true,
		    'deferRender': true,
		    ajax: {
			    url: '<?=site_url()?>/admin/form_via_form/webaudit/FormViaFormWebController/formviaformTaskListFilterNew?form_id='+form_id+'&status='+status+'&offset='+offset,
			    type: 'POST'
		    },
        	columns: [
	            { data: 'auditId' },
	            { data: 'auditDate' },
	            { data: 'formName' },
	            { data: 'auditedBy' },
	            { data: 'answer' },
	            { data: 'answerImage' },
	        ],
	        "fnRowCallback": function( nRow, aData, iDisplayIndex, iDisplayIndexFull ) {
	            if ( aData['status'] == "Pending" )
	            {

	            $('td', nRow).addClass('Pending');
	            }
	            else if ( aData['status'] == "Completed" )
	            {
	            $('td', nRow).addClass('Approved');
	            }
	        },
	        "initComplete": function(settings, json) {
      // Assuming your data has a 'value' property that you want to set
		      var valueFromDataTable = json.pending_task;

		      // Set the value in the 'dataTableValue' element
		      $("#total_pending_task").text(valueFromDataTable);
		    }
    	});
    	// offset = offset + 20;

    	// window.history.pushState('page2', 'Title', '/page2.php');
    }

</script>