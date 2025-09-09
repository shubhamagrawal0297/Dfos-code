<!-- //@kiran@09092025#ncassigntab_itc -->
<?php $this->load->view("layout/header"); ?>
<style>
	.view-detailbtn {
		background-color: black;
		color: white;
	}
	.dynamic-buttons>a {
		margin-right: 10px;
	}
</style>
<div class="m-content">
	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__head">
			<div class="m-portlet__head-caption">
				<div class="m-portlet__head-title">
					<?php
					//@mitesh-14062024-Tasktome filter and and on click of card redirect it to applied filter when click on back button
					// Get the previous URL from the cookie
					$backUrl = get_ttm_previous_url_cookie();
					// Check if the cookie exists and set a default value if it doesn't
					if (!$backUrl) {
						$backUrl = site_url() . "admin/web/formviaform/approval/audit-list?activebtn={$approval_data->activebtn}";
						if ($screen == 'ttm') {
							$backUrl = site_url() . "admin/web/formviaform/tasktome/approval/audit-list";
						}
					}
                    if($_GET['backUrl']){
                        $backUrl = $_GET['backUrl'];
                    }
					?>
					<h3 class="m-portlet__head-text">
						<a href="<?= $backUrl; ?>" class="btn btn-secondary" style="background: #ccc">BACK</a>
					</h3>
				</div>
			</div>
		</div>
		<div class="m-portlet__body">
			<div class="">
				<div class="row">
					<div class="col-md-12 mb-2">
                        <table class="table table-bordered" id="sample_1">
                            <thead>
                                <tr>
                                    <th>Question</th>
                                    <th>Answer</th>
                                    <th>NC assign</th>
                                    <th>NC status</th>
                                    <th>OPS approval</th>
                                    <th>QPS approval</th>
                                    <th>CPS appproval</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    foreach($answers as $answerData) :
                                        $answerJson = json_encode($answerData);
                                ?>
                                    <tr>
                                        <td><?= $answerData->question_name ?></td>
                                        <td><?= $answerData->answer; ?></td>
                                        <td>
                                            <?php if($answerData->task_status > 0):?>
                                                <b>NC user :</b> <?=$answerData->task_responsibility_name;?>
                                            <?php else: ?>
                                                <button class="btn btn-sm btn-primary assignNCBtn" type="button" rel="<?=$answerData->fvf_main_ans_id;?>" data-rel='<?=$answerJson;?>'>Assign NC</button>
                                            <?php endif;?>
                                        </td>
                                        <td> <?=$answerData->nc_status_name;?> </td>
                                        <td> </td>
                                        <td> </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                        <script>
                            $(document).ready(function() {
                                $('.select2').select2();
                            });
                        </script>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<div id="modalContainer">
    <!-- Modal content will be loaded here via AJAX -->
</div>
<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view("layout/DatatableJsCss"); ?>
<script>
    $(document).ready(function() {
        $('#sample_1').DataTable({
            "paging":   false,
            "ordering": false,
            "info":     false
        });
    });
</script>
<script>
    // Assign NC button click handler
    $(".assignNCBtn").on('click', function(e) {
        e.preventDefault();
        let modalContainer = $('#modalContainer');
        // Clear any existing modal content
        modalContainer.html('');
        let answer_id = $(this).attr('rel');
        let answerJsonData = $(this).attr('data-rel');
        if(!answer_id) {
            alert('Invalid answer ID.');
            return;
        }
        // Assign NC button click handler
        let urlcall = '<?= site_url() ?>admin/web/formviaform/tasktome/ncassign/get_assign_nc_modal/' + answer_id + '?answerJson='+ answerJsonData;
        $.ajax({
            url: urlcall,
            type: 'GET',
            success: function(response) {
                $("body").append(response);
                // Show the modal
                $('#assignncmodal_' + answer_id).modal('show');
                // Remove the modal from the DOM when it's closed
                $('#assignncmodal_' + answer_id).on('hidden.bs.modal', function () {
                    $(this).remove();
                });
            },
            error: function() {
                alert('Failed to load the modal. Please try again.');
            }
        });
    });
</script>