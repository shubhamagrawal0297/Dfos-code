<style>
    table.dataTable tbody th,
    table.dataTable tbody tr td {
        padding: 13px 15px !important;
    }

    .table-view {
        /* margin-top: 10px;
        padding-left: 15px; */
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

    /* Style for the checkboxes in Select2 dropdown */
    /*.select2-container--default .select2-results__option[aria-selected=true] {
        background-color: #fff;
    }
    .select2-container--default .select2-results__option[aria-selected=true]:before {
        content: "✓";
        margin-right: 5px;
        background-color: #5570F1;
        color: #fff;
        border: 1px solid #716aca !important;
    }*/
    /* Select All option styling */
    /*.select-all-option {
        font-weight: bold;
        border-bottom: 1px solid #eee;
        padding-bottom: 3px;
        margin-bottom: 3px;
    }*/
    /* Hide Select All from selected items */
    /*.select2-selection__choice[title="Select All"] {
        display: none !important;
    }
    td ul.select2-selection__rendered{ visibility: hidden; height: 40px; }
    .select2-container--default .select2-results__option[aria-selected=false], .select2-container--default .select2-results__option[aria-selected=true] {
        display: flex;
        border-bottom: 1px solid #B2B2B240;
        height: 45px;
        line-height: 34px;
    }
    .select2-container--default .select2-results__option[aria-selected=false]:before, .select2-container--default .select2-results__option[aria-selected=true]:before {
        border: 1px solid #CFD3D4;
        border-radius: 8px;
        margin-right: 10px;
        width: 24px;
        height: 24px;
        padding: 0px 5px 0px;
        margin-top: 5px;
        line-height: 24px;
    }
    .select2-container--default .select2-results__option[aria-selected=false]:before {
        content:"";
        display: inline-block;
    }
    ul.selected_access {
        list-style: none;
        box-sizing: border-box;
        width: 100%;
        margin: 0;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        padding-left: 0;
    }
    ul.selected_access li {
        border: 1px solid #E1E2E9;
        background: #FAFBFF;
        color: #6C7D91;
        padding: 7px 10px;
        margin-right: 8px;
        margin-bottom: 8px; 
        position: relative;
        border-radius: 4px;
        float: left;
        white-space: nowrap;
        cursor: default;
    }*/
</style>
<div class="table-view">
    <div class="m-portlet m-portlet--mobile">
        <form id="controlsForm" action="<?= site_url() ?>admin/user-persona/save-controls" method="POST">
            <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" />
            <div class="m-portlet__body" style="overflow-x: auto;">
                <table id="sample_1" class="dataTable table-bordered display nowrap resourceTbl" style="width:100%">
                    <input type="hidden" name="group_id" value="<?= $group_id ?>">
                    <thead>
                        <tr>
                            <th style="width: 140px;">Screen Name</td>
                            <th colspan="6">Controls</td>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (isset($screen_data) && !empty($screen_data)) : ?>
                            <?php foreach ($access_level_datas as $title => $items): 
                                $chunks = array_chunk($items, 6);
                                ?>
                                <?php foreach ($chunks as $i => $chunk): ?>
                                    <tr>
                                        <td><?= $i === 0 ? htmlspecialchars($title) : '' ?></td>
                                        <?php foreach ($chunk as $perm): ?>
                                            <?php
                                            // Check if this access level is assigned to the group
                                            $checked = isset($assigned_levels[$perm->screen_id]) && is_array($assigned_levels[$perm->screen_id]) && in_array($perm->id, $assigned_levels[$perm->screen_id]) ? 'checked' : '';
                                            ?>
                                            <td>
                                                <div class="m-checkbox-inline mt-1">
                                                </div>
                                                <label for="access_level_<?= $perm->id ?>" class="m-checkbox m-checkbox--brand">
                                                    <input type="hidden" name="data[<?= $perm->screen_id ?>][<?= $group_id ?>][<?= $perm->id ?>][screen_id]" value="<?= $perm->screen_id ?>">
                                                    <input type="hidden" name="data[<?= $perm->screen_id ?>][<?= $group_id ?>][<?= $perm->id ?>][group_id]" value="<?= $group_id ?>">
                                                    <input type="hidden" name="data[<?= $perm->screen_id ?>][<?= $group_id ?>][<?= $perm->id ?>][access_level_id]" value="<?= $perm->id ?>">
                                                    <input type="checkbox" name="data[<?= $perm->screen_id ?>][<?= $group_id ?>][<?= $perm->id ?>][is_checked]" id="access_level_<?= $perm->id ?>" value="1" <?= $checked ?>> <?= htmlspecialchars($perm->name) ?>
                                                    <span></span>
                                                </label>
                                            </td>
                                        <?php endforeach; ?>
                                        <?php for ($j = count($chunk); $j < 6; $j++): ?>
                                            <td></td>
                                        <?php endfor; ?>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endforeach; ?>
                        <?php else : ?>
                            <tr>
                                <td colspan="7" align="center"><?= !empty($invalid_group) ? htmlspecialchars((string) ($group_error ?? 'The selected group is not valid.'), ENT_QUOTES, 'UTF-8') : 'No record found'; ?></td>
                            </tr>
                        <?php endif; ?>

                        <?php /*if (isset($screen_data) && !empty($screen_data)) : ?>
                            <?php foreach ($screen_data as $screen) : ?>
                                
                                <tr>
                                    <td><?= $screen->name ?? '' ?></td>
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
                        <?php endif; */?>
                    </tbody>
                </table>
                <!-- <button type="submit" class="btn btn-primary" style="margin-top: 15px;">Submit</button> -->
            </div>
            <div class="m-portlet__foot m-portlet__foot--fit">
                <div class="m-form__actions">
                    <div class="row">
                        <div class="col-md-12">
                            <button type="submit" class="btn btn-success" <?= !empty($invalid_group) ? 'disabled' : '' ?>>Submit</button>
                            <button type="button" onclick="window.location.href='<?=site_url();?>admin/user-persona/manage-controls'" class="btn btn-secondary">Cancel</button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
<!-- @Nilesh@28012026#responsive ui design for mobile screen -->
<style>
    @media (max-width: 767px) {
    /* 1. Force the container to stack items vertically */
    .dataTables_wrapper {
        display: flex;
        flex-direction: column;
    }

    /* 2. Position Buttons on the first row */
    .dt-buttons {
        width: 100% !important;
        float: none !important;
        display: flex !important;
        justify-content: flex-start; /* Aligns buttons to the left */
        margin-bottom: 10px !important;
    }

    /* 3. Position Search bar on the second row */
    .dataTables_filter {
        width: 100% !important;
        text-align: left !important;
        float: none !important;
        margin-left: 0 !important;
    }

    .dataTables_filter label {
        width: 100%;
        display: flex !important;
        align-items: center;
    }

    .dataTables_filter input {
        width: 100% !important;
        margin-left: 10px !important;
    }
    #sample_1_filter img{
        margin-top:0;
    }
    
    /* Ensure table scrolls horizontally if too wide */
    .dataTables_wrapper {
        overflow-x: auto;
    }
}
</style>
<!-- @end -->
<script>
    //$(".model-id").select2({placeholder:'Select Model'});
    
    /* checkbok and select all option inside dropdown
    $(document).ready(function() {
        $('.model-id').each(function() {
            var $select = $(this);
            
            // Initialize Select2
            $select.select2({
                closeOnSelect: false,
                templateSelection: function(data) {
                    return data.id === 'Select All' ? '' : data.text;
                }
            });
            
            // Check if all options are selected initially (edit mode)
            var $options = $select.find('option').not('[value="Select All"]');
            var allSelected = $options.length === $options.filter(':selected').length;
            
            // Set initial Select All state
            $select.find('[value="Select All"]').prop('selected', allSelected);
            
            // Refresh to show correct initial state
            $select.trigger('change');
            
            // Set up event handlers
            setupSelectAllHandlers($select);
        });
        
        function setupSelectAllHandlers($select) {
            // Handle selection changes
            $select.on('change', function() {
                var $options = $(this).find('option').not('[value="Select All"]');
                var allSelected = $options.length === $options.filter(':selected').length;
                
                // Update Select All state
                $(this).find('[value="Select All"]').prop('selected', allSelected);
                
                // Force refresh the display
                refreshSelect2($(this));
            });
            
            // Handle direct Select All clicks
            $select.on('select2:select select2:unselect', function(e) {
                if (e.params.data.id === 'Select All') {
                    var shouldSelect = e.type === 'select2:select';
                    $(this).find('option').not('[value="Select All"]')
                        .prop('selected', shouldSelect)
                        .trigger('change');
                }
            });
        }
        
        function refreshSelect2($select) {
            var select2 = $select.data('select2');
            if (select2) {
                $select.select2('close');
                setTimeout(function() {
                    $select.select2('open');
                }, 10);
            }
        }
    });*/

</script>
