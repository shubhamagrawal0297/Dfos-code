<?php $this->load->view("layout/header"); ?>
<style>
    /* Right align DataTables search */
    div.dataTables_filter {
        float: right;
        text-align: right;
    }

</style>
<div class="m-content">
    <?php $this->load->view("layout/flash_messages"); ?>
    <div class="m-portlet m-portlet--mobile  bg-white ">
        <div class="m-portlet__head ">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <h3 class="m-portlet__head-text">
                        Bot Re-Trigger
                    </h3>
                </div>
            </div>
        </div>
        <div class="m-portlet__body">
            <table id="sample_1" class="table-bordered display nowrap">
                <thead>
                    <t>
                        <th>Form Data</th>
                        <th>Bot Name</th>
                        <th>Audit Data</th>
                        <th>Bot Status</th>
                        <th>Last Triggered Time</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    foreach($auditedForms as $record)
                    {
                        ?>
                        <tr>
                            <td>
                                <div>
                                    <b>Form ID:</b>
                                    <?=$record->fvf_main_form_id?><br>
                                    <b>Form Name:</b>
                                    <?=$record->fvf_main_form_name?><br>
                                    <b>Type:</b>
                                    <?=$record->is_secondary==1?'Secondary Form':'Main Form'?>
                                </div>    
                            </td>
                            <td><?=$record->bot_name?></td>
                            <td>
                                <div>
                                    <b>Audit ID :</b>
                                    <?=$record->fvf_main_audit_id?><br>
                                    <b>Audit Date :</b>
                                    <?=date('d-m-Y H:i:s A', strtotime($record->audit_created_at))?><br>
                                    <b>Audited By :</b>
                                    <?=$record->audited_by?>
                                </div>    
                            </td>
                            <td>
                                <?php
                                if($record->bot_status == 0)
                                {
                                    ?>
                                    <button type="button" id="" rel="" class="btn btn-status active-color">Success</button>
                                    <?php
                                }
                                else
                                {
                                    ?>
                                    <button type="button" id="" rel="" class="btn btn-danger active-color">Failed</button>
                                    <?php
                                }
                                ?>
                            </td>
                            <td><?=date('d-m-Y H:i:s A', strtotime($record->last_bot_triggered_time))?></td>
                            <td>
                                <a href="<?=site_url('admin/formviaform/report/bot-retrigger/'.$record->fvf_main_audit_id.'/'.$record->fvf_main_form_id.'/'.$record->bot_id)?>" style="color:#3BA8FE;background-color:#DAEEFF;    border-color: #DAEEFF;" class="btn font-weight-bold swal-retrigger">Re-Trigger</a>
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
<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view("layout/newDesignJsCss");?>
<?php $this->load->view("layout/DatatableJsCss"); ?>
<script type="text/javascript">
    $(document).ready(function() {
        $('#sample_1').DataTable({
            lengthChange: false,
            scrollX: false,
            "bSort": false,
            dom: '<"top"f>rtip',
            "language": {
                "search": '<img src="<?=site_url();?>assets/image_used/Search.svg" width="16px" style="margin-right: 8px;">',
                "searchPlaceholder": "Search",
                "lengthMenu": '_MENU_ items per page',
                "info": '_START_ - _END_ of _TOTAL_ items',
            }, 
        });
    });

    $(document).on('click', '.swal-retrigger', function (e) {
        e.preventDefault();

        let redirectUrl = $(this).attr('href');

        Swal.fire({
            title: "Are you sure?",
            text: "Do you want to re-trigger this bot?",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#9fc3e2ff",
            cancelButtonColor: "#dd3607a1",
            confirmButtonText: "Yes, re-trigger it!",
            cancelButtonText: "Cancel"
        }).then((willProceed) => {
            if (willProceed.isConfirmed) {
                window.location.href = redirectUrl;
            }
        });
    });

</script>
<!-- End making Pagination and Proxy date Edit/Show :changes by vipin@14Apr2023 -->