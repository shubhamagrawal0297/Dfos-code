<?php
$nameLabel = "API";
?>
<?php $this->load->view("layout/header"); ?>
<style type="text/css">
    .buttons-excel {
        margin-left: 10px;
    }
    th {
        text-transform: uppercase;
    }
    .control_icons {
        cursor: pointer;
    }

</style>
<div class="m-content">
    <div class="row">
        <div class="col-md-12">
            <div class="m-portlet m-portlet--tab">
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title" style="width: 100%;">
                            <span class="m-portlet__head-icon m--hide">
                                <i class="la la-gear"></i>
                            </span>
                            <h3 class="m-portlet__head-text">
                                API Master
                            </h3>
                        </div>
                    </div>
                </div>
                <?php $this->load->view("layout/flash_messages"); ?>
                <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?= site_url(); ?>admin/api-master/store" autocomplete="off">
                    <div class="m-portlet__body">
                        <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" />
                        <input type="hidden" name="module_id" value="<?= $module_id; ?>">
                        <input type="hidden" name="api_url_id" value="<?= $api_url_id; ?>">

                        <div class="row col-md-12 urlSection">
                            <div class="col-md-4">
                                <div class="form-group col-md-12 m-form__group">
                                    <label for="title" class="form-label">Modules</label>
                                    <select class="form-control m-input" id="module_id" name="module_id" required>
                                        <option value="0">No Module</option>
                                        <?php foreach ($modules_list as $keyM => $value): ?>
                                            <option value="<?= $value->module_id; ?>" <?= $value->module_id === $edit_data->module_id ? 'selected' : '' ?>>
                                                <?= $value->module_name; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group col-md-12 m-form__group">
                                    <label for="url" class="form-label">
                                        <?= $nameLabel; ?> Title
                                    </label>
                                    <input class="form-control m-input" id="api_title" value="<?= !empty($edit_data) ? $edit_data->api_title : '' ?>" type="text" name="api_title" placeholder="Enter Api Title" required="" autocomplete="off">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group col-md-12 m-form__group">
                                    <label for="title" class="form-label"><?= $nameLabel; ?> Type</label>
                                    <select class="form-control m-input" id="api_type" name="api_type" required>
                                        <option value="0" disabled>-- Select -- </option>
                                        <?php foreach ($api_types as $keyM => $value): ?>
                                            <option value="<?= $keyM ?>" <?= $keyM === $edit_data->api_type ? 'selected' : '' ?>>
                                                <?= $value; ?> 
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row col-md-12 urlSection mt-2">
                            <div class="col-md-12">
                                <div class="form-group col-md-12 m-form__group">
                                    <label for="url" class="form-label">
                                        <?= $nameLabel; ?> URL
                                    </label>
                                    <input class="form-control m-input" id="api_url" type="url" value="<?= !empty($edit_data) ? $edit_data->api_url : '' ?>" name="api_url" placeholder="Enter <?= $nameLabel; ?> Url" <?= !empty($edit_data) ? 'required' : 'required' ?>>
                                </div>
                            </div>
                        </div>
                        <div class="row col-md-12 urlSection mt-2">
                            <div class="col-md-4">
                                <div class="col-md-12 form-group m-form__group">
                                    <label><?= $nameLabel; ?> Note</label>
                                    <input type="text" name="api_note" id="apinote" value="<?= $edit_data ? $edit_data->api_note : ''; ?>" placeholder="<?= $nameLabel; ?> Note" class="form-control" autocomplete="off" />
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="m-portlet__foot m-portlet__foot--fit">
                        <div class="m-form__actions">
                            <div class="row">
                                <div class="col-10">
                                    <button type="Submit" class="btn btn-success">
                                        Submit
                                    </button>
                                    <a href="<?= site_url(); ?>admin/api-master/list" class="btn btn-secondary">
                                        Cancel
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <div class="m-portlet m-portlet--tab">
                <div class="m-portlet__body">
                    <table class="table-bordered display nowrap no-footer dataTable" id="sample_1" style="width: 100%;">
                        <thead>
                            <tr>
                                <th>Module</th>
                                <th><?= $nameLabel; ?> Title</th>
                                <th><?= $nameLabel; ?> Method</th>
                                <th><?= $nameLabel; ?> URL</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($api_data as $data) :
                                $module_data = $this->Sitefunction->fetchData("modules", array("module_id" => $data->module_id), "module_id,module_name")[0] ?? '';
                            ?>
                                <tr>
                                    <td style="word-wrap: break-word;"><?= $module_data->module_name??'No Module' ?></td>
                                    <td style="word-wrap: break-word;"><?= $data->api_title ?? '' ?></td>
                                    <td style="word-wrap: break-word;"><?= strtoupper($data->api_type) ?? '' ?></td>
                                    <td style="word-wrap: break-word;"><?= $data->api_url ?? '' ?></td>
                                    <td>
                                        <div style="display: flex;">
                                            <a href="<?= site_url(); ?>admin/api-master/list?api_url_id=<?= $data->id ?>"><i style="font-size:20px;color: #878282;" class="fa fa-pencil control_icons"></i></a>
                                            <?php
                                            if($this->user_role == 2)#CompanyAdmin
                                            {
                                            ?>
                                                <a href="javascript:void(0)" style="margin-left:5px;" onclick="showSweetAlert('<?= site_url(); ?>admin/api-master/delete/<?= $data->id ?>')"><i style="font-size:20px;color: #878282;" class="fa fa-trash control_icons"></i></a>
                                            <?php
                                            }
                                            ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view("layout/DatatableJsCss"); ?>
<script type="text/javascript">
    $('#module_id').select2({
        placeholder: 'Select Module',
        width: '100%'
    });
    $('#api_type').select2({
        placeholder: 'Select API Type',
        width: '100%'
    });

    function confirmDelete(link) {
        if (confirm("Are you sure you want to delete?")) {
            return true; // Proceed with the deletion
        } else {
            return false; // Cancel the deletion
        }
    }

    $('#sample_1').dataTable({
        order: [],
        dom: 'lBfrtip',
        "bSort": false,
        pageLength: 10,
        scrollX: true,
        autoWidth: false, // Disable auto width
        buttons: [
            'excel'
        ]
    });
</script>