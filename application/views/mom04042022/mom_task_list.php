<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
$company_id = $this->session->userdata('company_data')['company_id'];
$this->load->view("layout/header");
?>
<div class="m-content">
	<div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__body">
            <div id="questionListFilter">
                <table class="m-datatable" id="html_table" width="100%">
                    <thead>
                        <tr>
                            <th title="Field #2">
                                Subject
                            </th>
                            <th title="Field #2">
                                MOM No
                            </th>
                            <th>
                                Assigned by
                            </th>
                            <th title="Field #4">
                                Date
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            if(isset($mom_list) && $mom_list !=''){
                                foreach ($mom_list as $key => $value) {
                        ?>
                        <tr>
                            <td>
                                <a href="<?=site_url();?>admin/mom/view/<?=$value->mom_id;?>"><?=$value->mom_subject;?></a>
                            </td>
                            <td>
                                <a href="<?=site_url();?>admin/mom/view/<?=$value->mom_id;?>"><?=$value->mom_no;?></a>
                            </td>
                            <td>
                                <?=$value->assigned_by;?>
                            </td>
                            <td>
                                <?=$value->mom_date;?>
                            </td>
                        </tr>
                        <?php
                                }
                            }
                        ?>
                    </tbody>
                </table>
            </div>
            <!--end: Datatable -->
        </div>
    </div>

</div>

	
<?php $this->load->view("layout/footer");?>

<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>

<script src="<?=site_url();?>assets/demo/demo3/custom/components/datatables/base/html-table.js" type="text/javascript"></script>

<script type="text/javascript">
	$('#userlistNoti').select2({
		placeholder:"Select User"
    }); 
</script>