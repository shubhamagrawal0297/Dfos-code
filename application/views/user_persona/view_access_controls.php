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
    .select2-container--default .select2-results__option[aria-selected=true] {
        background-color: #fff;
    }
    .select2-container--default .select2-results__option[aria-selected=true]:before {
        content: "✓";
        margin-right: 5px;
        background-color: #5570F1;
        color: #fff;
        border: 1px solid #716aca !important;
    }
    /* Select All option styling */
    .select-all-option {
        font-weight: bold;
        border-bottom: 1px solid #eee;
        padding-bottom: 3px;
        margin-bottom: 3px;
    }
    /* Hide Select All from selected items */
    .select2-selection__choice[title="Select All"] {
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
        /* display: inline-block; */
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
    }
</style>
<div class="table-view">
    <div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__body">
            <form id="controlsForm" action="<?= site_url() ?>admin/user-persona/save-controls" method="POST">
                <table id="sample_1" class="dataTable table-bordered display nowrap resourceTbl" style="width:100%">
                    <input type="hidden" name="group_id" value="<?= $group_id ?>">
                    <tbody>
                        <tr>
                            <td style="width: 140px;">Screen Name</td>
                            <td>Add</td>
                            <td>Edit</td>
                            <td>Delete</td>
                            <td>View</td>
                            <td>Special Permission</td>
                            <td>Active Permission</td>
                            <!-- <td>Controls</td> -->
                        </tr>

                        <?php if (isset($screen_data) && !empty($screen_data)) : ?>
                            <?php foreach ($screen_data as $screen) : ?>
                                <?php 
                                $arrayAsArray = json_decode(json_encode($access_level_data[$screen->id]), true);
                                $editIndex = array_search('Edit', array_column($arrayAsArray, 'name'));
                                $editId = $editIndex !== false ? $arrayAsArray[$editIndex]['id'] : null;

                                $addIndex = array_search('Add', array_column($arrayAsArray, 'name'));
                                $addId = $addIndex !== false ? $arrayAsArray[$addIndex]['id'] : null;   

                                $deleteIndex = array_search('Delete', array_column($arrayAsArray, 'name'));
                                $deleteId = $deleteIndex !== false ? $arrayAsArray[$deleteIndex]['id'] : null;

                                $viewIndex = array_search('View', array_column($arrayAsArray, 'name'));
                                $viewId = $viewIndex !== false ? $arrayAsArray[$viewIndex]['id'] : null;
                                
                                ?>
                                <tr>
                                    <td><?= $screen->name ?? '' ?></td>
                                    <td>
                                        <?php if (!empty($addId)) {?>
                                        <?php $checked = isset($assigned_levels[$screen->id]) && is_array($assigned_levels[$screen->id]) && in_array($addId, $assigned_levels[$screen->id]) ? 'checked' : ''; ?>
                                        <span class="m-switch m-switch--outline m-switch--warning">
											<label>
                                                <input type="hidden" name="data[<?= $screen->id ?>][<?= $group_id ?>][<?= $addId ?>][screen_id]" value="<?= $screen->id ?>">
                                                <input type="hidden" name="data[<?= $screen->id ?>][<?= $group_id ?>][<?= $addId ?>][group_id]" value="<?= $group_id ?>">
                                                <input type="hidden" name="data[<?= $screen->id ?>][<?= $group_id ?>][<?= $addId ?>][access_level_id]" value="<?= $addId ?>">
												<input type="checkbox" class="model_status" name="data[<?= $screen->id ?>][<?= $group_id ?>][<?= $addId ?>][is_checked]" <?= $checked ?> id="access_level_<?= $addId ?>" value="1">
												<span></span>
											</label>
										</span>
                                        <?php } ?>
                                    </td>
                                    <td>
                                        <?php if (!empty($editId)) {?>
                                        <?php $checked = isset($assigned_levels[$screen->id]) && is_array($assigned_levels[$screen->id]) && in_array($editId, $assigned_levels[$screen->id]) ? 'checked' : ''; ?>
                                        <span class="m-switch m-switch--outline m-switch--warning">
											<label>
                                                <input type="hidden" name="data[<?= $screen->id ?>][<?= $group_id ?>][<?= $editId ?>][screen_id]" value="<?= $screen->id ?>">
                                                <input type="hidden" name="data[<?= $screen->id ?>][<?= $group_id ?>][<?= $editId ?>][group_id]" value="<?= $group_id ?>">
                                                <input type="hidden" name="data[<?= $screen->id ?>][<?= $group_id ?>][<?= $editId ?>][access_level_id]" value="<?= $editId ?>">
												<input type="checkbox" class="model_status" name="data[<?= $screen->id ?>][<?= $group_id ?>][<?= $editId ?>][is_checked]" <?= $checked ?> id="access_level_<?= $editId ?>" value="1">
												<span></span>
											</label>
										</span>
                                        <?php } ?>
                                    </td>
                                    <td>
                                        <?php if (!empty($deleteId)) {?>
                                        <?php $checked = isset($assigned_levels[$screen->id]) && is_array($assigned_levels[$screen->id]) && in_array($deleteId, $assigned_levels[$screen->id]) ? 'checked' : ''; ?>
                                        <span class="m-switch m-switch--outline m-switch--warning">
											<label>
                                                <input type="hidden" name="data[<?= $screen->id ?>][<?= $group_id ?>][<?= $deleteId ?>][screen_id]" value="<?= $screen->id ?>">
                                                <input type="hidden" name="data[<?= $screen->id ?>][<?= $group_id ?>][<?= $deleteId ?>][group_id]" value="<?= $group_id ?>">
                                                <input type="hidden" name="data[<?= $screen->id ?>][<?= $group_id ?>][<?= $deleteId ?>][access_level_id]" value="<?= $deleteId ?>">
												<input type="checkbox" class="model_status" name="data[<?= $screen->id ?>][<?= $group_id ?>][<?= $deleteId ?>][is_checked]" <?= $checked ?> id="access_level_<?= $deleteId ?>" value="1">
												<span></span>
											</label>
										</span>
                                        <?php } ?>
                                    </td>
                                    <td>
                                        <?php if (!empty($viewId)) {?>
                                        <?php $checked = isset($assigned_levels[$screen->id]) && is_array($assigned_levels[$screen->id]) && in_array($viewId, $assigned_levels[$screen->id]) ? 'checked' : ''; ?>
                                        <span class="m-switch m-switch--outline m-switch--warning">
											<label>
                                                <input type="hidden" name="data[<?= $screen->id ?>][<?= $group_id ?>][<?= $viewId ?>][screen_id]" value="<?= $screen->id ?>">
                                                <input type="hidden" name="data[<?= $screen->id ?>][<?= $group_id ?>][<?= $viewId ?>][group_id]" value="<?= $group_id ?>">
                                                <input type="hidden" name="data[<?= $screen->id ?>][<?= $group_id ?>][<?= $viewId ?>][access_level_id]" value="<?= $viewId ?>">
												<input type="checkbox" class="model_status" name="data[<?= $screen->id ?>][<?= $group_id ?>][<?= $viewId ?>][is_checked]" <?= $checked ?> id="access_level_<?= $viewId ?>" value="1">
												<span></span>
											</label>
										</span>
                                        <?php } ?>
                                    </td>
                                    <td>
                                        <select class="form-control model-id m-input" name="access_id[]" multiple="multiple" style="width: 100%;">
                                            <option value="Select All" class="select-all-option">Select All</option>
                                            <?php if (isset($access_level_data[$screen->id]) && !empty($access_level_data[$screen->id])) : ?>
                                                <?php foreach ($access_level_data[$screen->id] as $key => $value) : ?>
                                                    <option value="<?=$value->id;?>" <?= in_array($value->id, $assigned_levels[$screen->id]) ? 'selected' : '';?> > <?= $value->name;?> </option>
                                                <?php endforeach; ?>
                                            <?php endif; ?>
                                        </select>
                                    </td>
                                    <td>
                                        <ul class="selected_access">
                                            <?php if (isset($access_level_data[$screen->id]) && !empty($access_level_data[$screen->id])) : ?>
                                                <?php foreach ($access_level_data[$screen->id] as $key => $value) : ?>
                                                    <?= in_array($value->id, $assigned_levels[$screen->id]) ? '<li>'. $value->name .'</li>' : '';?>
                                                <?php endforeach; ?>
                                            <?php endif; ?>
                                        </ul>
                                    </td>
                                    <!-- <td>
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
                                    </td> -->
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
                <!-- <button type="submit" class="btn btn-primary" style="margin-top: 15px;">Submit</button> -->
            </form>
        </div>
        <div class="m-portlet__foot m-portlet__foot--fit">
            <div class="m-form__actions">
                <div class="row">
                    <div class="col-md-12">
                        <button type="submit" class="btn btn-success">Submit</button>
                        <button type="button" onclick="window.location.href='<?=site_url();?>admin/material/type/tag'" class="btn btn-secondary">Cancel</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    //$(".model-id").select2({placeholder:'Select Model'});
    /*
    $(document).ready(function() {
        $('.model-id').select2({
            closeOnSelect: false,
            templateSelection: function(data, container) {
                // Don't show "Select All" in the selection area
                if (data.id === 'Select All') {
                    return '';
                }
                return data.text;
            }
        });

        // Handle Select All option
        $('.model-id').on('select2:select', function(e) {
            if (e.params.data.id === 'Select All') {
                var allSelected = areAllOptionsSelected();
                if (allSelected) {
                    // If all are selected, deselect all
                    $('.model-id option').prop('selected', false);
                } else {
                    // Otherwise select all
                    $('.model-id option').prop('selected', true);
                }
                $('.model-id').trigger('change');

                // Select all options except "Select All"
                // $('.model-id option').prop('selected', true);
                // $('.model-id option[value="Select All"]').prop('selected', false);
                // $('.model-id').trigger('change');
            } else {
                // Check if all options are selected (except "Select All")
                //checkSelectAllState();

                // For regular options, update Select All state
                updateSelectAllState();
            }
        });

        // Prevent unselecting all when "Select All" is the only selected option
        $('.model-id').on('select2:unselect', function(e) {
            if (e.params.data.id === 'Select All') {
                e.preventDefault();
                // Unselect all options when "Select All" is unchecked
                // $('.model-id option').prop('selected', false);
                // $('.model-id').trigger('change');
            } else {
                // If any option is unchecked, uncheck "Select All"
                // $('model-id option[value="Select All"]').prop('selected', false);
                // $('.model-id').trigger('change');

                // For regular options, update Select All state
                updateSelectAllState();
            }
        });

        function checkSelectAllState() {
            var allSelected = true;
            $('.model-id option').not('[value="Select All"]').each(function() {
                if (!$(this).prop('selected')) {
                    allSelected = false;
                    return false; // break loop
                }
            });
            
            // Update "Select All" state
            $('.model-id option[value="Select All"]').prop('selected', allSelected);
            $('.model-id').trigger('change');
        }

        function areAllOptionsSelected() {
            var allSelected = true;
            $('.model-id option').not('[value="Select All"]').each(function() {
                if (!$(this).prop('selected')) {
                    allSelected = false;
                    return false; // break loop
                }
            });
            return allSelected;
        }

        function updateSelectAllState() {
            var allSelected = areAllOptionsSelected();
            $('.model-id option[value="Select All"]').prop('selected', allSelected);
            // Need to manually refresh Select2 to show the updated state
            $('.model-id').trigger('change.select2');
        }
    });*/

    // $('#sample_1').dataTable({
    //     "bSort":false,
    //     "ordering": false,
    //     order: [],
    // });

    /*$(document).ready(function() {
        $('.model-id').each(function() {
            initSelectWithSelectAll($(this));
        });
    
        function initSelectWithSelectAll($select) {
            $select.select2({
                closeOnSelect: false,
                templateSelection: function(data, container) {
                    // Completely hide "Select All" from selected items area
                    if (data.id === 'Select All') return null;
                    return data.text;
                },
                escapeMarkup: function(markup) {
                    return markup;
                }
            }).on('select2:select', function(e) {
                var $currentSelect = $(this);
                if (e.params.data.id === 'Select All') {
                    // Select all regular options
                    $currentSelect.find('option').not('[value="Select All"]').prop('selected', true);
                    // Also select Select All (for visual state)
                    $currentSelect.find('option[value="Select All"]').prop('selected', true);
                    $currentSelect.trigger('change');
                    
                    // Force refresh dropdown to show checkmarks
                    refreshDropdown($currentSelect);
                } else {
                    updateSelectAllState($currentSelect);
                }
            }).on('select2:unselect', function(e) {
                var $currentSelect = $(this);
                if (e.params.data.id === 'Select All') {
                    // Deselect all regular options
                    $currentSelect.find('option').not('[value="Select All"]').prop('selected', false);
                    $currentSelect.trigger('change');
                    
                    // Force refresh dropdown
                    refreshDropdown($currentSelect);
                } else {
                    updateSelectAllState($currentSelect);
                }
            });
        }
        
        function refreshDropdown($select) {
            $select.select2('close');
            setTimeout(function() {
                $select.select2('open');
            }, 10);
        }
        
        function areAllOptionsSelected($select) {
            var allSelected = true;
            $select.find('option').not('[value="Select All"]').each(function() {
                if (!$(this).prop('selected')) {
                    allSelected = false;
                    return false;
                }
            });
            return allSelected;
        }
        
        function updateSelectAllState($select) {
            var allSelected = areAllOptionsSelected($select);
            var $selectAllOption = $select.find('option[value="Select All"]');
            
            // Update the actual option state
            $selectAllOption.prop('selected', allSelected);
            
            // Update the dropdown visual state
            var select2 = $select.data('select2');
            if (select2 && select2.dropdown) {
                var $selectAllElement = select2.dropdown.find('.select2-results__option[data-id="Select All"]');
                $selectAllElement.attr('aria-selected', allSelected);
            }
        }
    });*/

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
    });

    /*$(document).ready(function() {
        var $select = $('.model-id').select2({
            closeOnSelect: false,
            templateSelection: function(data) {
                // Completely hide "Select All" from selected items
                return data.id === 'Select All' ? '' : data.text;
            }
        });

        // Handle all selection changes
        $select.on('change', function() {
            var $options = $(this).find('option').not('[value="Select All"]');
            var allSelected = $options.length === $options.filter(':selected').length;
            
            // Update Select All state
            $(this).find('[value="Select All"]').prop('selected', allSelected);
            
            // Force refresh the dropdown to update checkmarks
            refreshSelect2($(this));
        });

        // Handle direct clicks on Select All
        $select.on('select2:select select2:unselect', function(e) {
            if (e.params.data.id === 'Select All') {
                var shouldSelect = e.type === 'select2:select';
                
                // Toggle all regular options
                $(this).find('option').not('[value="Select All"]')
                    .prop('selected', shouldSelect)
                    .trigger('change');
            }
        });

        function refreshSelect2($select) {
            var select2 = $select.data('select2');
            if (select2) {
                // Close and reopen to refresh checkmarks
                $select.select2('close');
                setTimeout(function() {
                    $select.select2('open');
                }, 10);
            }
        }
    });*/
</script>
