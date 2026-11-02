<?php
//@kiran@14122025#fvfQuestionCreateTableDesignV3
?>
<!-- Preview Text Section -->
<div class="row mb-4">
    <div class="col-md-12">
        <div class="form-group">
            <div class="card border-light">
                <div class="card-body bg-light">
                    <?php
                    // Calculate initial preview text based on stored value
                    $defaultText = "The quick brown fox jumps over 17 lazy dogs.";
                    $initialText = $defaultText;
                    $current_setting = $question_data->type_settings ?? '0';
                    
                    switch($current_setting) {
                        case '1': // As typed
                            $initialText = $defaultText;
                            break;
                        case '2': // UPPERCASE
                            $initialText = strtoupper($defaultText);
                            break;
                        case '3': // Lowercase
                            $initialText = strtolower($defaultText);
                            break;
                        case '4': // Title case
                            $initialText = ucwords(strtolower($defaultText));
                            break;
                    }
                    ?>
                    <p id="previewText_<?= $question_data->fvf_main_field_id ?>" class="mb-0 preview-text">
                        <?= $initialText ?>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Case Selection Footer -->
<div class="row w-100 align-items-center p-4">
    <div class="col-md-12">
        <!-- Hidden field for storing selected value -->
        <input type="hidden" id="typeSettingValue_<?= $question_data->fvf_main_field_id ?>" name="type_setting_value" value="<?= $current_setting ?>">
        
        <!-- Case selection buttons -->
        <div class="btn-group btn-group-toggle" data-toggle="buttons" style="width: 100%;" id="caseButtons_<?= $question_data->fvf_main_field_id ?>">
            <?php
            $case_options = [
                '1' => ['id' => 'as-typed', 'label' => '-', 'title' => 'As Typed (No change)', 'icon' => 'fa-minus'],
                '2' => ['id' => 'uppercase', 'label' => 'AG', 'title' => 'UPPERCASE', 'icon' => 'fa-text-height'],
                '3' => ['id' => 'lowercase', 'label' => 'ag', 'title' => 'lowercase', 'icon' => 'fa-text-height'],
                '4' => ['id' => 'titlecase', 'label' => 'Ag', 'title' => 'Title Case', 'icon' => 'fa-paragraph']
            ];
            ?>
            
            <?php foreach ($case_options as $value => $option): ?>
                <?php
                $is_active = ($current_setting == $value) ? 'active' : '';
                $is_default = ($value == 0) ? 'default-option' : '';
                ?>
                
                <label class="btn btn-outline-primary case-btn <?= $is_active ?> <?= $is_default ?>"
                        data-value="<?= $value ?>"
                        data-field-id="<?= $question_data->fvf_main_field_id ?>"
                        title="<?= $option['title'] ?>"
                        onclick="handleCaseButtonClick('<?= $question_data->fvf_main_field_id ?>', '<?= $value ?>', '<?= $option['title'] ?>')"
                        style="flex: 1; padding: 10px 5px; border-radius: 4px; margin: 0 2px;">
                    <input type="radio" 
                            name="text_case_<?= $question_data->fvf_main_field_id ?>"
                            value="<?= $value ?>"
                            autocomplete="off"
                            <?= $is_active ? 'checked' : '' ?>>
                    <i class="fa <?= $option['icon'] ?> me-1"></i>
                    <span class="case-label"><?= $option['label'] ?></span>
                </label>
            <?php endforeach; ?>
        </div>
        <small class="form-text text-muted mt-2 d-block text-center">
            Select text case formatting for this field
        </small>
    </div>
</div>

<style>
.preview-text {
    font-size: 16px;
    line-height: 1.6;
    padding: 12px;
    border-radius: 6px;
    background-color: #f8f9fa;
    border-left: 4px solid #007bff;
}

.case-btn {
    transition: all 0.3s ease;
    font-weight: 600;
    cursor: pointer;
    border: 2px solid #dee2e6;
    background-color: white;
}

.case-btn:hover:not(.active) {
    background-color: #f8f9fa;
    border-color: #007bff;
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}

.case-btn.active {
    background-color: #007bff;
    color: white;
    border-color: #007bff;
    box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
    transform: translateY(-2px);
}

.case-btn.default-option {
    border-color: #ffc107;
}

.case-btn.default-option:hover:not(.active) {
    border-color: #ffc107;
    background-color: #fff3cd;
}

.case-btn .case-label {
    font-size: 14px;
    font-weight: bold;
}

.btn-group-toggle .btn input[type="radio"] {
    position: absolute;
    clip: rect(0, 0, 0, 0);
    pointer-events: none;
}

.modal-header {
    border-bottom: 2px solid rgba(255, 255, 255, 0.1);
}

.modal-footer {
    border-top: 1px solid #dee2e6;
}
</style>

<script>
// Global function to handle button clicks
function handleCaseButtonClick(fieldId, value, title) {
    console.log('Button clicked:', fieldId, value, title);
    
    const previewText = document.getElementById('previewText_' + fieldId);
    const typeSettingValue = document.getElementById('typeSettingValue_' + fieldId);
    
    if (!previewText || !typeSettingValue) {
        console.error('Elements not found for field:', fieldId);
        return;
    }
    
    // Default preview text
    const defaultText = "The quick brown fox jumps over 17 lazy dogs.";
    
    let formattedText = defaultText;

    // Update text based on selected case
    switch(value) {
        case '1': // As typed
            formattedText = defaultText;
            break;
        case '2': // UPPERCASE
            formattedText = defaultText.toUpperCase();
            break;
        case '3': // Lowercase
            formattedText = defaultText.toLowerCase();
            break;
        case '4': // Title case
            formattedText = toTitleCase(defaultText);
            break;
        default:
            formattedText = defaultText;
    }
    
    // Update preview text
    previewText.textContent = formattedText;
    
    // Update hidden field value
    typeSettingValue.value = value;
    
    // Update button active state
    updateActiveButtonState(fieldId, value);
    
    // Update text styling
    updateTextStyle(fieldId, value);
    
    // Show notification
    if (typeof Swal !== 'undefined') {
        Swal.fire({
            icon: 'success',
            title: 'Case Changed',
            text: title,
            timer: 1500,
            showConfirmButton: false,
            position: 'top-end',
            toast: true
        });
    }
    
    console.log('Text updated to:', formattedText);
    console.log('Hidden value set to:', value);
}

// Function to convert to title case
function toTitleCase(str) {
    return str.toLowerCase().split(' ').map(function(word) {
        return word.charAt(0).toUpperCase() + word.slice(1);
    }).join(' ');
}

// Function to update active button state
function updateActiveButtonState(fieldId, value) {
    // Remove active class from all buttons for this field
    const buttons = document.querySelectorAll(`.case-btn[data-field-id="${fieldId}"]`);
    buttons.forEach(btn => {
        btn.classList.remove('active');
    });
    
    // Add active class to selected button
    const selectedButton = document.querySelector(`.case-btn[data-field-id="${fieldId}"][data-value="${value}"]`);
    if (selectedButton) {
        selectedButton.classList.add('active');
    }
}

// Function to update text styling
function updateTextStyle(fieldId, caseType) {
    const previewText = document.getElementById('previewText_' + fieldId);
    if (!previewText) return;
    
    previewText.classList.remove('text-uppercase', 'text-lowercase', 'text-capitalize');
    
    switch(caseType) {
        case '2': // UPPERCASE
            previewText.classList.add('text-uppercase');
            break;
        case '3': // Lowercase
            previewText.classList.add('text-lowercase');
            break;
        case '4': // Title case
            previewText.classList.add('text-capitalize');
            break;
    }
}

// Initialize when modal loads
document.addEventListener('DOMContentLoaded', function() {
    const fieldId = "<?= $question_data->fvf_main_field_id ?>";
    const typeSettingValue = document.getElementById('typeSettingValue_' + fieldId);
    
    if (typeSettingValue) {
        const currentCase = typeSettingValue.value || '0';
        
        // Set initial active button
        updateActiveButtonState(fieldId, currentCase);
        
        // Set initial text styling
        updateTextStyle(fieldId, currentCase);
        
        console.log('Initialized with case:', currentCase);
    }
});

// Helper function to get button title
function getButtonTitle(fieldId, value) {
    const button = document.querySelector(`.case-btn[data-field-id="${fieldId}"][data-value="${value}"]`);
    return button ? button.getAttribute('title') : '';
}
</script>