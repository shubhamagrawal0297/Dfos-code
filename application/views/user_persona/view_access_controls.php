<style>
    table.dataTable tbody th,
    table.dataTable tbody tr td {
        padding: 13px 15px !important;
    }

    .table-view {
        margin-top: 10px;
        padding-left: 15px;
    }

    .controls {
        scale: 1.3;
    }

    .inline-checkbox {
        display: inline-block;
        margin-right: 2rem;
        position: relative;
        margin-bottom: 15px;
        top: 7px;
    }

    .checkbox-round {
        width: 1.6em;
        height: 1.6em;
        background-color: white;
        border-radius: 50%;
        vertical-align: middle;
        border: 1px solid #ddd;
        appearance: none;
        -webkit-appearance: none;
        outline: none;
        cursor: pointer;
        margin-right: 1rem;
    }

    .checkbox-round:checked {
        background-color: #2585ff;
        border-color: #2585ff;
    }

    .checkbox-round:checked::before {
        content: '\2713';
        /* Unicode checkmark */
        color: white;
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-55%, -47%);
        font-size: 1.3rem;
    }

    #sample_1 tbody td {
        max-width: 100% !important;
    }

    .screen-type {
        border-bottom: 1px solid #111;
        background: rgb(17, 28, 49) !important;
        color: white;
        font-weight: 600;
    }
</style>
<div class="table-view">
    <form id="controlsForm" action="<?= site_url() ?>admin/user-persona/save-controls" method="POST">
        <table id="sample_1" class="dataTable table-bordered display nowrap" style="width:100%">
            <input type="hidden" name="group_id" value="<?= $group_id ?>">
            <tbody>
                <tr class="screen-type">
                    <td style="width: 140px;">Screen Name</td>
                    <td>Add</td>
                    <td>Edit</td>
                    <td>Delete</td>
                    <td>View</td>
                    <td>Special Permission</td>
                    <td>Active Permission</td>
                    <td>Controls</td>
                </tr>

                <?php if (isset($screen_data) && !empty($screen_data)) : ?>
                    <?php foreach ($screen_data as $screen) : ?>
                        <tr>
                            <td><?= $screen->name ?? '' ?></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td>
                                <?php if (isset($access_level_data[$screen->id]) && !empty($access_level_data[$screen->id])) : ?>
                                    <?php foreach ($access_level_data[$screen->id] as $data) : ?>
                                        <?php
                                        // Check if this access level is assigned to the group
                                        $checked = isset($assigned_levels[$screen->id]) && is_array($assigned_levels[$screen->id]) && in_array($data->id, $assigned_levels[$screen->id]) ? 'checked' : '';
                                        ?>
                                        <div class="form-check inline-checkbox">
                                            <input class="controls checkbox-round" type="checkbox" name="data[<?= $screen->id ?>][<?= $group_id ?>][<?= $data->id ?>][is_checked]" id="access_level_<?= $data->id ?>" value="1" <?= $checked ?>>
                                            <input type="hidden" name="data[<?= $screen->id ?>][<?= $group_id ?>][<?= $data->id ?>][screen_id]" value="<?= $screen->id ?>">
                                            <input type="hidden" name="data[<?= $screen->id ?>][<?= $group_id ?>][<?= $data->id ?>][group_id]" value="<?= $group_id ?>">
                                            <input type="hidden" name="data[<?= $screen->id ?>][<?= $group_id ?>][<?= $data->id ?>][access_level_id]" value="<?= $data->id ?>">
                                            <label for="access_level_<?= $data->id ?>"><?= $data->name ?></label>
                                        </div>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
        <button type="submit" class="btn btn-primary" style="margin-top: 15px;">Submit</button>
    </form>
</div>