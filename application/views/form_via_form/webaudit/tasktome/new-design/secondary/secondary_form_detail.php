<!-- @kiran@06022026#secondaryformnewui -->
<?php $this->load->view("layout/header"); ?>

<style>
    .dynamic-buttons > a {
        margin-right: 5px;
    }
</style>

<div class="m-content">
    <div class="m-portlet m-portlet--mobile">

        <!-- Back button -->
        <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <h3 class="m-portlet__head-text">
                        <?php
                        $backUrl = get_ttm_previous_url_cookie();
                        if (!$backUrl) {
                            $backUrl = site_url().'admin/web/formviaform/tasktome/secondary-form-list';
                        }
                        ?>
                        <a href="<?= $backUrl; ?>" class="btn btn-secondary" style="background:#ccc">
                            BACK
                        </a>
                        <span class="ml-2">Secondary Form Detail #<?= $audit_id ?></span>
                    </h3>
                </div>
            </div>
        </div>
        <!-- End back button -->

        <div class="m-portlet__body">

            <!-- Dynamic Buttons -->
            <?php $this->load->view(
                "form_via_form/webaudit/tasktome/new-design/secondary/secondary_dynamic_button",
                compact('secondary_dynamic_buttons','linked_mainaudit_id','fvf_main_audit_id')
            ); ?>

            <!-- @mitesh@21062024-ttm_secondary_form_view - bind common view for main form details -->
            <?php if($filter_status != 1){ ?>
                <?php $this->load->view("form_via_form/webaudit/activity/audit_activity_main_form_details",[
                    'main_form'=>$main_form,
                    'secondary_forms'=>$secondaryFormList,
                    'dynamic_labels'=>$dynamic_labels,
                    'page_screen'=>'task_to_me_secondary'//@mitesh@27052025#AllowEditSecondaryForm - Value changed from secondary_form to task_to_me_secondary
                ]); ?>
            <?php } ?>
            <!-- /.@mitesh@21062024-ttm_secondary_form_view-bind common view for main form details -->

            <!-- Secondary Forms -->
            <?php
            $buttonData = [
                'module_id' => $module_id ?? '',
                'form_id'   => $form_id ?? '',
                'audit_id'  => $audit_id ?? '',
                'nc_id'     => $nc_id ?? '',
                'section_id' => $section_id ?? ''
            ];
            if($filter_status ==  1){
                $this->load->view(
                    "form_via_form/webaudit/tasktome/new-design/secondary/secondary_forms",
                    compact(
                        'filter_status',
                        'secondaryFormList',
                        'main_form',
                        'dynamic_labels',
                        'other_data'
                    )
                ); 
            }
            ?>

        </div>
    </div>
</div>

<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view("layout/DatatableJsCss"); ?>

<script src="<?= site_url(); ?>assets/externaljscss/dynamic-variable.js"></script>

<script>
var dynamicVariables = {
    module_id  : <?= json_encode($buttonData['module_id']) ?>,
    form_id    : <?= json_encode($buttonData['form_id']) ?>,
    audit_id   : <?= json_encode($buttonData['audit_id']) ?>,
    nc_id      : <?= json_encode($buttonData['nc_id']) ?>,
    section_id : <?= json_encode($buttonData['section_id']) ?>
};

replaceDynamicVariable(dynamicVariables);

$(document).ready(function () {
    $('.api-button').on('click', function () {
        callAPI($(this).data('url'));
    });
});
</script>

<script>
$(document).ready(function () {
    $('#formStatusTable').DataTable({
        responsive: true,
        searching: true,
        ordering: false,
        lengthChange: false,
        info: false
    });
});
</script>
