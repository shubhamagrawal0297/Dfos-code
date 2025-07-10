<?php
$this->load->view("layout/header");
?>
<style type="text/css">
    .alert-danger {
        font-size: 15px;
    }

    .modal thead {
        background: #012b57;
        color: white;
    }

    .modal .modal-header {
        padding: 15px 0px 10px 27px !important
    }

    .modal .close {
        padding: 25px 36px 25px 25px !important;
        cursor: pointer;
    }

    .modal .modal-xl {
        max-width: 95% !important;
    }

    .th-border {
        border-left: 1px solid;
    }

    .tooltip {
        position: relative !important;
        text-align: center !important;
        opacity: 1 !important;
    }

    .tooltip .tooltiptext {
        visibility: hidden;
        width: 140px;
        background-color: #555;
        color: #fff;
        text-align: center !important;
        border-radius: 6px;
        padding: 5px;
        position: absolute;
        z-index: 1;
        bottom: 126%;
        left: 50%;
        margin-left: -75px;
        /* opacity: 0; */
        transition: opacity 0.3s;
    }

    .tooltip .tooltiptext::after {
        content: "";
        position: absolute;
        top: 100%;
        left: 50%;
        margin-left: -5px;
        border-width: 5px;
        border-style: solid;
        border-color: #555 transparent transparent transparent;
    }

    .tooltip:hover .tooltiptext {
        visibility: visible;
        opacity: 1;
    }
</style>
<div class="m-content">
    <?php $this->load->view('module/module_new/module_header'); ?>
    <br>
    <?php $this->load->view('module/module_new/module_sub_header'); ?>
    <br>
    <div class="row">

        <div class="col-md-12">
            <a class="btn btn-secondary mb-2" href="<?= site_url(); ?>admin/formviaform/notification/template/manage-template/<?= $module_id ?>">Back</a>
            <a
                class="btn btn-white mr-3" style="width: 200px; float:right" data-toggle="modal" data-target="#dynamicVariableModal">View Dynamic Variables</a>

            <div class="m-portlet m-portlet--tab bg-white mt-20 rounded-12 ">
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title">
                            <span class="m-portlet__head-icon m--hide">
                                <i class="la la-gear"></i>
                            </span>
                            <h3 class="m-portlet__head-text">
                                Notify Templates : <?= $module_data->module_name; ?>
                            </h3>
                        </div>
                    </div>
                </div>
                <div class="m-portlet__body pt-0">
                    <div class="reportColumns col-md-12 mt-3">
                        <div class="row col-md-12 mb-2">
                            <div class="col-md-12">
                                <?php $this->load->view("layout/flash_messages"); ?>
                            </div>
                        </div>
                        <div class="row col-md-12 mb-2">
                            <!-- <div class="col-md-12">
                                <button type="button" class="btn btn-primary mr-3" data-toggle="modal" data-target="#dynamicVariableModal">View Dynamic Variables</a>
                            </div> -->
                        </div>
                        <?php
                        $oldData = isset($_SESSION['formFields']) ? $_SESSION['formFields'] : false;
                        $editData = $edit_data ? $edit_data : false;
                        ?>

                        <form method="post" action="<?= site_url(); ?>admin/formviaform/notification/template/save-template">
                            <input type="hidden" name="module_id" value="<?= $module_id; ?>">
                            <?php if ($editData) : ?>
                                <input type="hidden" name="id" value="<?= $editData->id; ?>">
                            <?php endif; ?>

                            <div class="m-portlet__body">
                                <div class="row col-md-12">
                                    <div class="col-md-6 mt-3">
                                        <label>Template Name</label>
                                        <input type="text" class="form-control" name="template_name" value="<?= $oldData ? $oldData['template_name'] : ($editData ? $editData->template_name : '') ?>">
                                    </div>

                                    <div class="col-md-6 mt-3">
                                        <label>Push Notification Message</label>
                                        <textarea class="form-control" name="push_message"><?= $oldData ? $oldData['push_message'] : ($editData ? $editData->push_message : '') ?></textarea>
                                    </div>
                                    <div class="col-md-6 mt-3">
                                        <label>Mail Subject</label>
                                        <textarea class="form-control" name="mail_subject"><?= $oldData ? $oldData['mail_subject'] : ($editData ? $editData->mail_subject : '') ?></textarea>
                                    </div>
                                    <div class="col-md-3 mt-3">
                                        <label class="col-form-label">
                                            Send Push Notification?
                                        </label>
                                        <div class="">
                                            <span class="m-switch m-switch--outline m-switch--primary">
                                                <label>
                                                    <input type="checkbox" name="send_push" value="1" <?= $oldData && $oldData['send_push'] ? 'checked' : (($editData && $editData->send_push == 1) ? 'checked' : '') ?>>
                                                    <span></span>
                                                </label>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="col-md-3 mt-3">
                                        <label class="col-form-label">
                                            Send Attachment?
                                        </label>
                                        <div class="">
                                            <span class="m-switch m-switch--outline m-switch--primary">
                                                <label>
                                                    <input type="checkbox" name="send_attachment" value="1" <?= $oldData && $oldData['send_attachment'] ? 'checked' : (($editData && $editData->send_attachment == 1) ? 'checked' : '') ?>>
                                                    <span></span>
                                                </label>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="col-md-12 mt-3">
                                        <label>Mail Content</label>
                                        <textarea class="summernote form-control" name="mail_content" rows="6"><?php echo $oldData ? $oldData['mail_content'] : ($editData ? $editData->mail_content : ''); ?></textarea>
                                    </div>
                                </div>


                            </div>
                            <div class="m-portlet__foot m-portlet__foot--fit">
                                <div class="m-form__actions">
                                    <div class="row">
                                        <div class="col-md-12 mt-3">
                                            <button type="submit" class="btn btn-success">
                                                <?= $editData ? 'Update' : 'Submit' ?>
                                            </button>
                                            <a class="btn btn-secondary" href="<?= site_url(); ?>admin/formviaform/notification/template/manage-template/<?= $module_id ?>">Cancel</a>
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
<!-- Modal -->
<div class="modal fade" id="dynamicVariableModal" role="dialog" aria-labelledby="dynamicVariableModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="dynamicVariableModalLabel">Dynamic Variable</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body p-10">
                <div class="m-portlet__body pt-0">
                    <div class="row col-md-12 " style="padding: 15px;">
                        <div id="copyText"></div>
                        <table class="table" id="sample_1">
                            <thead>
                                <tr>
                                    <th>Variable</th>
                                    <th class="text-center">Copy</th>
                                    <th class="th-border">Variable</th>
                                    <th class="text-center">Copy</th>
                                    <th class="th-border">Variable</th>
                                    <th class="text-center">Copy</th>
                                </tr>
                            </thead>
                            <tbody>

                                <tr>
                                    <?php
                                    $count = 0;
                                    foreach ($dynamicVariables as $key => $value):
                                        if ($count == 3) {
                                    ?>
                                </tr>
                                <tr>
                                <?php
                                            $count = 0;
                                        }
                                ?>

                                <td>
                                    <?= $key; ?>
                                    <br>
                                    <!-- <small><?= $value['description'] ?></small> -->
                                </td>
                                <td>
                                    <div class="tooltip">

                                        <img data-text="<?= $key; ?>" src="<?= site_url(); ?>assets/image_used/Frame 26086365.png" class="copy-btn" style="margin-top: 4px;width:30px;">
                                        <span class="tooltiptext">Click to Copy</span>
                                    </div>
                                </td>
                            <?php
                                        $count++;
                                    endforeach;
                            ?>
                                </tr>

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view("layout/newDesignJsCss"); ?>
<?php $this->load->view("layout/DatatableJsCss"); ?>
<script src="<?= site_url(); ?>assets/demo/demo3/custom/components/forms/widgets/summernote.js" type="text/javascript"></script>
<script src="<?= site_url(); ?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>
<script type="text/javascript">
    $("#cc_user_ids").select2();
    $('#sample_1').dataTable({
        "bSort": false,
        "ordering": false,
        order: [],
        dom: 'fBrtlip',
        aoColumnDefs: [{
            bSortable: false,
            aTargets: [-1]
        }]
    });
</script>
<script>
    $(function() {
        $(".copy-btn").click(function() {
            var copyText = $(this).data("text");
            var tempTextArea = $("<textarea class='temp_textarea'>" + copyText + "</textarea>");
            $("body").append(tempTextArea);
            tempTextArea.select();
            document.execCommand("copy");
            tempTextArea.remove();
            var tooltip = $(this).find("span").text(copyText);
        });
        $(".tooltip").hover(function() {
            $(".tooltiptext").text("Click to Copy");
        });
    });
</script>