<?php
$this->load->view("layout/header");
?>
<style type="text/css">
    .alert-danger {
        font-size: 15px;
    }
</style>

<div class="m-content">
    <?php $this->load->view('module/module_new/module_header'); ?>
    <?php $this->load->view('module/module_new/module_sub_header'); ?>
    <br>
    <a class="btn btn-white mb-2" href="<?= site_url(); ?>admin/module/list/controls/<?= $module_id ?>">Back</a>


    <div class="m-portlet m-portlet--mobile bg-white mt-20 rounded-12">
        <div class="col-md-12">
            <div class="m-portlet m-portlet--tab">
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title">
                            <span class="m-portlet__head-icon m--hide">
                                <i class="la la-gear"></i>
                            </span>
                            <h3 class="m-portlet__head-text">
                                Barcode conditions : <?= $module_data->module_name; ?>
                            </h3>
                        </div>
                    </div>
                </div>
                <div class="m-portlet__body">
                    <?php $this->load->view("layout/flash_messages"); ?>
                    <div class="reportColumns col-md-12 mt-3">
                        <form method="post" action="<?= site_url(); ?>admin/module/barcode-conditions/store">
                            <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                            <input type="hidden" name="module_id" value="<?= $module_id; ?>">
                            <input type="hidden" name="delete_ids" id="delete_ids" value="">
                            <style type="text/css">
                                .table th {
                                    font-weight: bold;
                                }
                            </style>
                            <p>Note : For example, when a user scans the number "525252", you have implemented conditions where matching is done from index 1 to 4, which means matching starts from the beginning and checks for 4 characters. The final result after matching is "2525". Then the API compares this "2525" with the unique number column in the checklist and returns the data of the checklists that match the "2525" number.</p>
                            <div class="m-portlet__body">
                                <table class="table table-bordered resourceTbl " id="mytable" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th>Start</th>
                                            <th>Total Characters From Start</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($list as $key => $value) : ?>
                                            <tr>
                                                <td>
                                                    <input type="number" class="form-control" name="start[<?= $value->id . 'id'; ?>]" value="<?= $value->start; ?>" min="0">
                                                </td>
                                                <td>
                                                    <input type="number" class="form-control" name="end[<?= $value->id . 'id'; ?>]" value="<?= $value->end; ?>" min="0">
                                                </td>
                                                <td>
                                                    <img src="<?= site_url(); ?>assets/image_used/Delete.svg"
                                                        alt="Delete Icon"
                                                        onclick="deleteBtn(this,'<?= $value->id ?>')"
                                                        data-id=""
                                                        data-rel="checkboxOptionTable">
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                        <tr>
                                            <td>
                                                <input type="number" class="form-control" name="start[]" value="" min="0">
                                            </td>
                                            <td>
                                                <input type="number" class="form-control" name="end[]" value="" min="0">
                                            </td>
                                            <td>
                                                <!-- <i class="fa fa-plus-circle" style="font-size:30px;" onclick="cloneBtn(this)"></i> -->
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>

                            </div>
                            <div class="col-md-12 mt-3 mb-3">

                                <button type="button" onclick="cloneBtn(this)" class="btn btn-white addNewRow" style="border: 1px solid #6C7D91; border-radius: 6px;"><img src="<?= site_url(); ?>assets/image_used/Group 1182.svg" width="16px" style="margin-right: 4px;">Add New Value</button>
                            </div>
                            <div class="m-portlet__foot m-portlet__foot--fit">
                                <div class="m-form__actions">
                                    <div class="row">

                                        <div class="col-md-12 mt-3">
                                            <button type="submit" class="btn btn-success">Submit</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view("layout/DatatableJsCss"); ?>
<?php $this->load->view("layout/newDesignJsCss"); ?>
<script type="text/javascript">
    $('#sample_1').dataTable({
        order: [],
        aoColumnDefs: [{
            bSortable: false,
            aTargets: [-1]
        }]
    });
</script>


<script type="text/javascript">
    function cloneBtn(thisa) {
        var clonehtml = `<tr>
    <td>
        <input type="number" class="form-control" name="start[]" value="" min="0">
    </td>
    <td>
        <input type="number" class="form-control" name="end[]" value="" min="0">
    </td>
    <td>
        <img src="${site_url}assets/image_used/Delete.svg"
             alt="Delete Icon"
             style="width: 20px; height: 20px; cursor: pointer;"
             onclick="deleteBtn(this)"
             data-id=""
             data-rel="checkboxOptionTable">
    </td>
</tr>`;
        $('#mytable tr:last').before(clonehtml);
    }

    //@mitesh@01102025#BarcodeDeleteBug - JS alert replaced with swal 
    function deleteBtn(thisa, id = null) {
        Swal.fire({
            title: "Are you sure?",
            text: "Do you really want to delete this item?",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#d33",
            cancelButtonColor: "#3085d6",
            confirmButtonText: "Yes, delete it!",
            cancelButtonText: "Cancel"
        }).then((result) => {
            if (result.isConfirmed) {
                // Add ID to hidden field if provided
                if (id) {
                    $('#delete_ids').val(function(i, val) {
                        return val + (!val ? '' : ',') + id;
                    });
                }
                // Remove the table row
                $(thisa).closest('tr').remove();

                 // ✅ Show toast instead of popup
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'success',
                    title: 'Record will be deleted after submit!',
                    showConfirmButton: false,
                    timer: 2000,
                    timerProgressBar: true
                });
            }
        });
    }

</script>