<?php
if($module_menu_list){
    $menus = $module_menu_list[0]->menuLabels;
    $labels = json_decode($menus);
}
?>


<?php 
if($module_type == 'audit'){?>
    <div class="col-md-6">
        <div class="form-group m-form__group row">
            <label for="example-text-input" class="form-label">
                Dashboard
            </label>
            <input type="text" name="Dashboard" value="<?= (isset($labels[0]->Dashboard) && $labels[0]->Dashboard != '') ? $labels[0]->Dashboard : '';?>" class="form-control">
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group m-form__group row">
            <label for="example-text-input" class="form-label">
                Admin Control
            </label>
            <input type="text" name="Admin Control" value="<?= (isset($labels[0]->Admin_Control) && $labels[0]->Admin_Control != '') ? $labels[0]->Admin_Control : '';?>" class="form-control">
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group m-form__group row">
            <label for="example-text-input" class="form-label">
                Process flow
            </label>
            <input type="text" name="Process flow" value="<?= (isset($labels[0]->Process_flow) && $labels[0]->Process_flow != '') ? $labels[0]->Process_flow : '';?>" class="form-control">
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group m-form__group row">
            <label for="example-text-input" class="form-label">
                Workflow
            </label>
            <input type="text" name="Workflow" value="<?= (isset($labels[0]->Workflow) && $labels[0]->Workflow != '') ? $labels[0]->Workflow : '';?>" class="form-control">
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group m-form__group row">
            <label for="example-text-input" class="form-label">
                Audits
            </label>
            <input type="text" name="Audits" value="<?= (isset($labels[0]->Audits) && $labels[0]->Audits != '') ? $labels[0]->Audits : '';?>" class="form-control">
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group m-form__group row">
            <label for="example-text-input" class="form-label">
                My Tasks
            </label>
            <input type="text" name="My Tasks" value="<?= (isset($labels[0]->My_Tasks) && $labels[0]->My_Tasks != '') ? $labels[0]->My_Tasks : '';?>" class="form-control">
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group m-form__group row">
            <label for="example-text-input" class="form-label">
                Report
            </label>
            <input type="text" name="Report" value="<?= (isset($labels[0]->Report) && $labels[0]->Report != '') ? $labels[0]->Report : '';?>" class="form-control">
        </div>
    </div>
<?php 
}?>

<?php 
if($module_type == 'tags'){?>
    <div class="col-md-6">
        <div class="form-group m-form__group row">
            <label for="example-text-input" class="form-label">
                Dashboard
            </label>
            <input type="text" name="Dashboard" value="<?= (isset($labels[0]->Dashboard) && $labels[0]->Dashboard != '') ? $labels[0]->Dashboard : '';?>" class="form-control">
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group m-form__group row">
            <label for="example-text-input" class="form-label">
                Admin Control
            </label>
            <input type="text" name="Admin Control" value="<?= (isset($labels[0]->Admin_Control) && $labels[0]->Admin_Control != '') ? $labels[0]->Admin_Control : '';?>" class="form-control">
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group m-form__group row">
            <label for="example-text-input" class="form-label">
                Process flow
            </label>
            <input type="text" name="Process flow" value="<?= (isset($labels[0]->Process_flow) && $labels[0]->Process_flow != '') ? $labels[0]->Process_flow : '';?>" class="form-control">
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group m-form__group row">
            <label for="example-text-input" class="form-label">
                Workflow
            </label>
            <input type="text" name="Workflow" value="<?= (isset($labels[0]->Workflow) && $labels[0]->Workflow != '') ? $labels[0]->Workflow : '';?>" class="form-control">
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group m-form__group row">
            <label for="example-text-input" class="form-label">
                Tags
            </label>
            <input type="text" name="Tags" value="<?= (isset($labels[0]->Tags) && $labels[0]->Tags != '') ? $labels[0]->Tags : '';?>" class="form-control">
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group m-form__group row">
            <label for="example-text-input" class="form-label">
                My Tasks
            </label>
            <input type="text" name="My Tasks" value="<?= (isset($labels[0]->My_Tasks) && $labels[0]->My_Tasks != '') ? $labels[0]->My_Tasks : '';?>" class="form-control">
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group m-form__group row">
            <label for="example-text-input" class="form-label">
                Report
            </label>
            <input type="text" name="Report" value="<?= (isset($labels[0]->Report) && $labels[0]->Report != '') ? $labels[0]->Report : '';?>" class="form-control">
        </div>
    </div>
<?php }?>

<?php 
if($module_type == 'mom'){?>
    <div class="col-md-6">
        <div class="form-group m-form__group row">
            <label for="example-text-input" class="form-label">
                Dashboard
            </label>
            <input type="text" name="Dashboard" value="<?= (isset($labels[0]->Dashboard) && $labels[0]->Dashboard != '') ? $labels[0]->Dashboard : '';?>" class="form-control">
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group m-form__group row">
            <label for="example-text-input" class="form-label">
                Meetings
            </label>
            <input type="text" name="Meetings" value="<?= (isset($labels[0]->Meetings) && $labels[0]->Meetings != '') ? $labels[0]->Meetings : '';?>" class="form-control">
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group m-form__group row">
            <label for="example-text-input" class="form-label">
                Process flow
            </label>
            <input type="text" name="Process flow" value="<?= (isset($labels[0]->Process_flow) && $labels[0]->Process_flow != '') ? $labels[0]->Process_flow : '';?>" class="form-control">
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group m-form__group row">
            <label for="example-text-input" class="form-label">
                Report
            </label>
            <input type="text" name="Report" value="<?= (isset($labels[0]->Report) && $labels[0]->Report != '') ? $labels[0]->Report : '';?>" class="form-control">
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group m-form__group row">
            <label for="example-text-input" class="form-label">
                My Tasks
            </label>
            <input type="text" name="My Tasks" value="<?= (isset($labels[0]->My_Tasks) && $labels[0]->My_Tasks != '') ? $labels[0]->My_Tasks : '';?>" class="form-control">
        </div>
    </div>
<?php }?>

<?php 
if($module_type == 'question_audit'){?>
    <div class="col-md-6">
        <div class="form-group m-form__group row">
            <label for="example-text-input" class="form-label">
                Dashboard
            </label>
            <input type="text" name="Dashboard" value="<?= (isset($labels[0]->Dashboard) && $labels[0]->Dashboard != '') ? $labels[0]->Dashboard : '';?>" class="form-control">
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group m-form__group row">
            <label for="example-text-input" class="form-label">
                Admin Control
            </label>
            <input type="text" name="Admin Control" value="<?= (isset($labels[0]->Admin_Control) && $labels[0]->Admin_Control != '') ? $labels[0]->Admin_Control : '';?>" class="form-control">
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group m-form__group row">
            <label for="example-text-input" class="form-label">
                Process flow
            </label>
            <input type="text" name="Process flow" value="<?= (isset($labels[0]->Process_flow) && $labels[0]->Process_flow != '') ? $labels[0]->Process_flow : '';?>" class="form-control">
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group m-form__group row">
            <label for="example-text-input" class="form-label">
                Today's Checkpoints
            </label>
            <input type="text" name="Today Checkpoints" value="<?= (isset($labels[0]->Today_Checkpoints) && $labels[0]->Today_Checkpoints != '') ? $labels[0]->Today_Checkpoints : '';?>" class="form-control">
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group m-form__group row">
            <label for="example-text-input" class="form-label">
                Audits
            </label>
            <input type="text" name="Audits" value="<?= (isset($labels[0]->Audits) && $labels[0]->Audits != '') ? $labels[0]->Audits : '';?>" class="form-control">
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group m-form__group row">
            <label for="example-text-input" class="form-label">
                My Tasks
            </label>
            <input type="text" name="My Tasks" value="<?= (isset($labels[0]->My_Tasks) && $labels[0]->My_Tasks != '') ? $labels[0]->My_Tasks : '';?>" class="form-control">
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group m-form__group row">
            <label for="example-text-input" class="form-label">
                Report
            </label>
            <input type="text" name="Report" value="<?= (isset($labels[0]->Report) && $labels[0]->Report != '') ? $labels[0]->Report : '';?>" class="form-control">
        </div>
    </div>
<?php }?>

<?php 
if($module_type == 'training_videos'){?>
    <div class="col-md-6">
        <div class="form-group m-form__group row">
            <label for="example-text-input" class="form-label">
                Dashboard
            </label>
            <input type="text" name="Dashboard" value="<?= (isset($labels[0]->Dashboard) && $labels[0]->Dashboard != '') ? $labels[0]->Dashboard : '';?>" class="form-control">
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group m-form__group row">
            <label for="example-text-input" class="form-label">
                Upload SOP
            </label>
            <input type="text" name="Upload SOP" value="<?= (isset($labels[0]->Upload_SOP) && $labels[0]->Upload_SOP != '') ? $labels[0]->Upload_SOP : '';?>" class="form-control">
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group m-form__group row">
            <label for="example-text-input" class="form-label">
                Process flow
            </label>
            <input type="text" name="Process flow" value="<?= (isset($labels[0]->Process_flow) && $labels[0]->Process_flow != '') ? $labels[0]->Process_flow : '';?>" class="form-control">
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group m-form__group row">
            <label for="example-text-input" class="form-label">
                My SOP
            </label>
            <input type="text" name="My SOP" value="<?= (isset($labels[0]->My_SOP) && $labels[0]->My_SOP != '') ? $labels[0]->My_SOP : '';?>" class="form-control">
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group m-form__group row">
            <label for="example-text-input" class="form-label">
                Report
            </label>
            <input type="text" name="Report" value="<?= (isset($labels[0]->Report) && $labels[0]->Report != '') ? $labels[0]->Report : '';?>" class="form-control">
        </div>
    </div>
<?php }?>

<?php 
if($module_type == 'material_management'){?>
    <div class="col-md-6">
        <div class="form-group m-form__group row">
            <label for="example-text-input" class="form-label">
                Dashboard
            </label>
            <input type="text" name="Dashboard" value="<?= (isset($labels[0]->Dashboard) && $labels[0]->Dashboard != '') ? $labels[0]->Dashboard : '';?>" class="form-control">
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group m-form__group row">
            <label for="example-text-input" class="form-label">
                Admin Control
            </label>
            <input type="text" name="Admin Control" value="<?= (isset($labels[0]->Admin_Control) && $labels[0]->Admin_Control != '') ? $labels[0]->Admin_Control : '';?>" class="form-control">
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group m-form__group row">
            <label for="example-text-input" class="form-label">
                Process flow
            </label>
            <input type="text" name="Process flow" value="<?= (isset($labels[0]->Process_flow) && $labels[0]->Process_flow != '') ? $labels[0]->Process_flow : '';?>" class="form-control">
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group m-form__group row">
            <label for="example-text-input" class="form-label">
                Inventory Update
            </label>
            <input type="text" name="Inventory Update" value="<?= (isset($labels[0]->Inventory_Update) && $labels[0]->Inventory_Update != '') ? $labels[0]->Inventory_Update : '';?>" class="form-control">
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group m-form__group row">
            <label for="example-text-input" class="form-label">
                Report
            </label>
            <input type="text" name="Report" value="<?= (isset($labels[0]->Report) && $labels[0]->Report != '') ? $labels[0]->Report : '';?>" class="form-control">
        </div>
    </div>
<?php }?>

<?php 
if($module_type == 'man_power_management'){?>
    <div class="col-md-6">
        <div class="form-group m-form__group row">
            <label for="example-text-input" class="form-label">
                Dashboard
            </label>
            <input type="text" name="Dashboard" value="<?= (isset($labels[0]->Dashboard) && $labels[0]->Dashboard != '') ? $labels[0]->Dashboard : '';?>" class="form-control">
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group m-form__group row">
            <label for="example-text-input" class="form-label">
                ManPower Admin
            </label>
            <input type="text" name="ManPower Admin" value="<?= (isset($labels[0]->ManPower_Admin) && $labels[0]->ManPower_Admin != '') ? $labels[0]->ManPower_Admin : '';?>" class="form-control">
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group m-form__group row">
            <label for="example-text-input" class="form-label">
                Roster
            </label>
            <input type="text" name="Roster" value="<?= (isset($labels[0]->Roster) && $labels[0]->Roster != '') ? $labels[0]->Roster : '';?>" class="form-control">
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group m-form__group row">
            <label for="example-text-input" class="form-label">
                Shift change Request
            </label>
            <input type="text" name="Shift change Request" value="<?= (isset($labels[0]->Shift_change_Request) && $labels[0]->Shift_change_Request != '') ? $labels[0]->Shift_change_Request : '';?>" class="form-control">
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group m-form__group row">
            <label for="example-text-input" class="form-label">
                Process flow
            </label>
            <input type="text" name="Process flow" value="<?= (isset($labels[0]->Process_flow) && $labels[0]->Process_flow != '') ? $labels[0]->Process_flow : '';?>" class="form-control">
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group m-form__group row">
            <label for="example-text-input" class="form-label">
                Report
            </label>
            <input type="text" name="Report" value="<?= (isset($labels[0]->Report) && $labels[0]->Report != '') ? $labels[0]->Report : '';?>" class="form-control">
        </div>
    </div>
<?php }?>

<?php 
if($module_type == 'assets_management'){?>
    <div class="col-md-6">
        <div class="form-group m-form__group row">
            <label for="example-text-input" class="form-label">
                Dashboard
            </label>
            <input type="text" name="Dashboard" value="<?= (isset($labels[0]->Dashboard) && $labels[0]->Dashboard != '') ? $labels[0]->Dashboard : '';?>" class="form-control">
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group m-form__group row">
            <label for="example-text-input" class="form-label">
                Assets Management
            </label>
            <input type="text" name="Assets Management" value="<?= (isset($labels[0]->Assets_Management) && $labels[0]->Assets_Management != '') ? $labels[0]->Assets_Management : '';?>" class="form-control">
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group m-form__group row">
            <label for="example-text-input" class="form-label">
                Process flow
            </label>
            <input type="text" name="Process flow" value="<?= (isset($labels[0]->Process_flow) && $labels[0]->Process_flow != '') ? $labels[0]->Process_flow : '';?>" class="form-control">
        </div>
    </div>
<?php }?>

<?php 
if($module_type == 'form_via_form'){?>
    <div class="col-md-6">
        <div class="form-group m-form__group row">
            <label for="example-text-input" class="form-label">
                Dashboard
            </label>
            <input type="text" name="Dashboard" value="<?= (isset($labels[0]->Dashboard) && $labels[0]->Dashboard != '') ? $labels[0]->Dashboard : '';?>" class="form-control">
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group m-form__group row">
            <label for="example-text-input" class="form-label">
                Admin Control
            </label>
            <input type="text" name="Admin Control" value="<?= (isset($labels[0]->Admin_Control) && $labels[0]->Admin_Control != '') ? $labels[0]->Admin_Control : '';?>" class="form-control">
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group m-form__group row">
            <label for="example-text-input" class="form-label">
                Process flow
            </label>
            <input type="text" name="Process flow" value="<?= (isset($labels[0]->Process_flow) && $labels[0]->Process_flow != '') ? $labels[0]->Process_flow : '';?>" class="form-control">
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group m-form__group row">
            <label for="example-text-input" class="form-label">
                Process
            </label>
            <input type="text" name="Process" value="<?= (isset($labels[0]->Process) && $labels[0]->Process != '') ? $labels[0]->Process : '';?>" class="form-control">
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group m-form__group row">
            <label for="example-text-input" class="form-label">
                Report
            </label>
            <input type="text" name="Report" value="<?= (isset($labels[0]->Report) && $labels[0]->Report != '') ? $labels[0]->Report : '';?>" class="form-control">
        </div>
    </div>
<?php }?>

<?php 
if($module_type == 'records'){?>
    <div class="col-md-6">
        <div class="form-group m-form__group row">
            <label for="example-text-input" class="form-label">
                Dashboard
            </label>
            <input type="text" name="Dashboard" value="<?= (isset($labels[0]->Dashboard) && $labels[0]->Dashboard != '') ? $labels[0]->Dashboard : '';?>" class="form-control">
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group m-form__group row">
            <label for="example-text-input" class="form-label">
                Admin Control
            </label>
            <input type="text" name="Admin Control" value="<?= (isset($labels[0]->Admin_Control) && $labels[0]->Admin_Control != '') ? $labels[0]->Admin_Control : '';?>" class="form-control">
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group m-form__group row">
            <label for="example-text-input" class="form-label">
                Process flow
            </label>
            <input type="text" name="Process flow" value="<?= (isset($labels[0]->Process_flow) && $labels[0]->Process_flow != '') ? $labels[0]->Process_flow : '';?>" class="form-control">
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group m-form__group row">
            <label for="example-text-input" class="form-label">
                Data Records
            </label>
            <input type="text" name="Data Records" value="<?= (isset($labels[0]->Data_Records) && $labels[0]->Data_Records != '') ? $labels[0]->Data_Records : '';?>" class="form-control">
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group m-form__group row">
            <label for="example-text-input" class="form-label">
                Report
            </label>
            <input type="text" name="Report" value="<?= (isset($labels[0]->Report) && $labels[0]->Report != '') ? $labels[0]->Report : '';?>" class="form-control">
        </div>
    </div>
<?php }?>

<?php 
if($module_type == 'data_upload'){?>
    <div class="col-md-6">
        <div class="form-group m-form__group row">
            <label for="example-text-input" class="form-label">
                Dashboard
            </label>
            <input type="text" name="Dashboard" value="<?= (isset($labels[0]->Dashboard) && $labels[0]->Dashboard != '') ? $labels[0]->Dashboard : '';?>" class="form-control">
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group m-form__group row">
            <label for="example-text-input" class="form-label">
                Admin Control
            </label>
            <input type="text" name="Admin Control" value="<?= (isset($labels[0]->Admin_Control) && $labels[0]->Admin_Control != '') ? $labels[0]->Admin_Control : '';?>" class="form-control">
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group m-form__group row">
            <label for="example-text-input" class="form-label">
                Report
            </label>
            <input type="text" name="Report" value="<?= (isset($labels[0]->Report) && $labels[0]->Report != '') ? $labels[0]->Report : '';?>" class="form-control">
        </div>
    </div>
<?php }?>

<?php 
if($module_type == 'computer_vision'){?>
    <div class="col-md-6">
        <div class="form-group m-form__group row">
            <label for="example-text-input" class="form-label">
                Dashboard
            </label>
            <input type="text" name="Dashboard" value="<?= (isset($labels[0]->Dashboard) && $labels[0]->Dashboard != '') ? $labels[0]->Dashboard : '';?>" class="form-control">
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group m-form__group row">
            <label for="example-text-input" class="form-label">
                Camera
            </label>
            <input type="text" name="Camera" value="<?= (isset($labels[0]->Camera) && $labels[0]->Camera != '') ? $labels[0]->Camera : '';?>" class="form-control">
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group m-form__group row">
            <label for="example-text-input" class="form-label">
                Report
            </label>
            <input type="text" name="Report" value="<?= (isset($labels[0]->Report) && $labels[0]->Report != '') ? $labels[0]->Report : '';?>" class="form-control">
        </div>
    </div>
<?php }?>

<?php 
if($module_type == 'raasta'){?>
    <div class="col-md-6">
        <div class="form-group m-form__group row">
            <label for="example-text-input" class="form-label">
                Dashboard
            </label>
            <input type="text" name="Dashboard" value="<?= (isset($labels[0]->Dashboard) && $labels[0]->Dashboard != '') ? $labels[0]->Dashboard : '';?>" class="form-control">
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group m-form__group row">
            <label for="example-text-input" class="form-label">
                Raasta Hazard
            </label>
            <input type="text" name="Raasta Hazard" value="<?= (isset($labels[0]->Raasta_Hazard) && $labels[0]->Raasta_Hazard != '') ? $labels[0]->Raasta_Hazard : '';?>" class="form-control">
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group m-form__group row">
            <label for="example-text-input" class="form-label">
                Process flow
            </label>
            <input type="text" name="Process flow" value="<?= (isset($labels[0]->Process_flow) && $labels[0]->Process_flow != '') ? $labels[0]->Process_flow : '';?>" class="form-control">
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group m-form__group row">
            <label for="example-text-input" class="form-label">
                Create Routes
            </label>
            <input type="text" name="Create Routes" value="<?= (isset($labels[0]->Create_Routes) && $labels[0]->Create_Routes != '') ? $labels[0]->Create_Routes : '';?>" class="form-control">
        </div>
    </div>
<?php }?>
