<?php $this->load->view("layout/header"); ?>
<style>
    #questionsTable td {
        padding: 4px 8px !important;     /* reduce vertical + horizontal padding */
        line-height: 1.5 !important;
    }
    #questionsTable th {
        padding: 4px 8px !important;     /* reduce vertical + horizontal padding */
        line-height: 2 !important;
    }
    /* Optional: reduce radio-label spacing */
    #questionsTable .m-radio {
        margin-right: 6px;
    }
    /* Make the search label + input inline */
    #questionsTable_filter{
        margin-top: 20px;
        float: right !important;
    }
    #questionsTable_filter .row{
        background-color: #f2f3f8;
    }
    #questionsTable_filter label {
        display: flex !important;
        align-items: center;
        gap: 8px; /* space between text and input */
        margin-bottom: 0;
    }

    /* Keep search input small and inline */
    #questionsTable_filter input {
        background-color: #e9e9e9c4 !important;
        display: inline-block !important;
        width: auto !important;
        border-radius: 4px !important;
        padding: 2px 7px 2px 7px !important;
        width: calc(15vw);
        border: transparent !important;
        font-size: 14px;
        color: #6C7D91;
        height: 38px;
    }

    #questionsTable_wrapper .dataTables_length select {
        height: 32px !important;
    }

    .fixed-width-ui {
        width: 100%  !important;
        max-width: 100% !important;
        word-break: break-word !important;
        white-space: normal !important;
        overflow-wrap: break-word !important;
    }
</style>

<link rel="stylesheet" href="<?= site_url(); ?>assets/externaljscss/jquery/jquery-ui.css">
<div class="m-content">
    <?php $this->load->view("layout/flash_messages"); ?>
    <div class="row ml-1">
        <a href="<?=$redirect;?>" class="btn btn-white float-left" style="width: 75px;"> Back </a>
    </div>
    <div class="m-portlet m-portlet--mobile bg-white mt-4 rounded-12">
        <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <h3 class="m-portlet__head-text">
                        Change Questions UI - <?= $section_data->fvf_section_name ?>
                    </h3>
                </div>
                <small class=""><b>Note:</b> If the Repeat Question option is enabled for any question, that question will not be listed here and will instead be shown as a single row on the audit screen.</small>
            </div>
        </div>
        <div class="m-portlet__body">
            <div class="row mt-5 float-right">
                <div class="col-md-12 pr-5">
                        <a href="javascript:void(0)" 
                        id="clearAllLink" 
                        data-href="<?= site_url('admin/formviaform/main/field/customized-ui/clear/'.$section_data->fvf_section_id.'?fvf_main_form_id='.(int)$fvf_main_form_id.($redirect ? '&redirect='.rawurlencode($redirect) : '')) ?>">
                        <button id="clearAllBtn" class="btn btn-white btn-sm">Clear All UI Options</button>
                        </a>
                </div>
            </div>
            <form method="post" action="<?=site_url('admin/formviaform/main/field/customized-ui/save')?>">
                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                <input type="hidden" name="fvf_main_form_id" value="<?= (int) $fvf_main_form_id; ?>">
                <input type="hidden" name="fvf_section_id" value="<?= (int) $section_data->fvf_section_id; ?>">
                <?php if (!empty($redirect)) : ?>
                <input type="hidden" name="redirect" value="<?= htmlspecialchars($redirect, ENT_QUOTES, 'UTF-8'); ?>">
                <?php endif; ?>
                <div class="m-portlet__body pt-0">
                    <table id="questionsTable" class="table-bordered display nowrap hidden dataTable no-footer">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Question</th>
                                <th class="text-center">UI Options</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($questions as $key => $question) : ?>
                                <?php
                                $checkedValue = "";
                                if($question->customized_question_view == 1) {
                                    $checkedValue = $question->customized_question_ui_value;
                                }
                                ?>
                                <tr>
                                    <td><?= $key+1 ?></td>
                                    <td class="fixed-width-ui">
                                        <?= $question->fvf_main_field_name ?> (<?= $question->fvf_main_field_type ?>)
                                    </td>

                                    <td>
                                        <div class="m-radio-inline">

                                            <label class="m-radio">
                                                <input type="radio" 
                                                    name="customized_question_ui_value[<?= $question->fvf_main_field_id ?>]"
                                                    value="col-md-12"
                                                    <?= $checkedValue == "col-md-12" ? 'checked': '' ?>> 
                                                1 in Row
                                                <span></span>
                                            </label>

                                            <label class="m-radio">
                                                <input type="radio" 
                                                    name="customized_question_ui_value[<?= $question->fvf_main_field_id ?>]"
                                                    value="col-md-6"
                                                    <?= $checkedValue == "col-md-6" ? 'checked': '' ?>> 
                                                2 in Row
                                                <span></span>
                                            </label>

                                            <label class="m-radio">
                                                <input type="radio" 
                                                    name="customized_question_ui_value[<?= $question->fvf_main_field_id ?>]"
                                                    value="col-md-4"
                                                    <?= $checkedValue == "col-md-4" ? 'checked': '' ?>> 
                                                3 in Row
                                                <span></span>
                                            </label>

                                            <label class="m-radio">
                                                <input type="radio" 
                                                    name="customized_question_ui_value[<?= $question->fvf_main_field_id ?>]"
                                                    value="col-md-3"
                                                    <?= $checkedValue == "col-md-3" ? 'checked': '' ?>> 
                                                4 in Row
                                                <span></span>
                                            </label>

                                            <?php
                                            if(false)
                                            {
                                            ?>
                                            <label class="m-radio">
                                                <input type="radio" 
                                                    name="customized_question_ui_value[<?= $question->fvf_main_field_id ?>]"
                                                    value="col-md-2"
                                                    <?= $checkedValue == "col-md-2" ? 'checked': '' ?>> 
                                                6 in Row
                                                <span></span>
                                            </label>
                                            <?php
                                            }
                                            ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>


                    <!-- <input type='button' value='Save Sequence' class="btn btn-primary" style="float: right;" onclick='saveOrder();' /> -->
                </div>
                <div class="m-portlet__foot m-portlet__foot--fit">
                    <div class="m-form__actions text-left">
                        <div class="row">
                            <div class="col-12">
                                <button type="submit" class="btn btn-success">
                                    Save
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view("layout/newDesignJsCss");?>
<script src="<?= site_url(); ?>assets/externaljscss/jquery/jquery-ui.js"></script>
<?php $this->load->view("layout/DatatableJsCss");?>
<script>
$(document).ready(function() {
    $('#questionsTable').DataTable({
        pageLength: 10,
        ordering: false,   // disable sorting (optional)
        searching: true,   // allow search
        lengthChange: true // show "show x entries"
    });
});
$('#clearAllLink').on('click', function (e) {
    e.preventDefault();

    let url = $(this).data('href'); // get URL from data-href

    Swal.fire({
        title: "Are you sure?",
        text: "Are you sure you want to clear all entries?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Yes, clear all",
        cancelButtonText: "Cancel"
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = url; // 🔥 URL hit on confirmation
        }
    });
});
</script>