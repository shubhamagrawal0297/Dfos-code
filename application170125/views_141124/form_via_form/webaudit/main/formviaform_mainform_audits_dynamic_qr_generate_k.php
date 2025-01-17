<?php $this->load->view("layout/header"); ?>
<!-- <style>
    .detailblock {
        padding: 10px;
        box-shadow: 0px 1px 7px -1px black;
        margin-bottom: 15px;
    }

    @page {
        size: 120mm 36mm; /* Set the desired dimensions */
        margin: 0; /* Set margins to zero for full-width printing */
    }

    @media print {
        body {
            margin: 0;
            padding: 0;
        }

        .m-portlet__head,
        .m-header,
        .m-footer,
        .print-only,
        .m-aside-left {
            display: none;
        }

        /* .print-content {
            size: 140mm * 36mm;
            transform-origin: top left;
            width: 150.33%;
            font-size: 15px;
        } */

        .print-content {
            /* width: 120mm;
            height: 36mm; */
            width: 220mm;
            height: 100mm;
            font-size: 15px;
        }

        .print-table {
            float: left;
            width: 50%;
        }

        .print-qrcode {
            float: right;
            width: 50%;
            position: relative;
            /* top: 4rem; */
            left: 1rem;
        }

        .print-preview::before {
            content: attr(data-print-date);
        }
    }
</style> -->
<style type="text/css">
    @media print {
        body * {
            visibility: hidden;
        }
        .print-content, .print-content * {
            visibility: visible;
        }
        .print-content {
            position: absolute;
            left: 0;
            top: 0;
        }
        .print-content > * {
            page-break-before: auto; /* Ensure page break before each element */
            page-break-after: auto;  /* Ensure page break after each element */
        }
        .print-content > :last-child {
            page-break-after: avoid; /* Avoid page break after the last element */
        }
        @page {
            custom-page-counter : 1;
            size: 120mm 36mm;
            margin: 0;
            page-break-after: avoid; /* Avoid page break after the first page */
        }
        @page :not(:first) {
            display: none;
        }
    }

    .print-content{
        width: 449px;
        display: inline-flex;
        box-shadow: 1px 0px 3px 1px lightgray;
        padding: 5px;
        overflow: hidden;
        height: 135.8268px 
    }
    .question-div{
        width: 350px;
        float: left;
    }
    .content-table td strong {
        font-size: 10px;
    }
    .content-table td span {
        font-size: 10px;
    }
    .content-table td{
        display: block;
        line-height: 15px;
    }
</style>
<div class="m-content">
    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="row">
                    <div class="col-sm-6">
                        <?php if ($linked_main_audit) : ?>
                            <!-- <a href="<?= site_url() ?>admin/web/formviaform/main/auditedforms" class="btn btn-secondary print-only" style="background: #ccc">Back</a>&nbsp; &nbsp;&nbsp; &nbsp; -->
                            <button class="btn btn-secondary mb-2 print-only" onclick="history.go(-1)">Back</button>
                        <?php else : ?>
                            <a href="<?= site_url() ?>admin/web/formviaform/main/auditedforms" class="btn btn-secondary print-only" style="background: #ccc">Back</a>&nbsp; &nbsp;&nbsp; &nbsp;
                        <?php endif; ?>
                    </div>
                    <div class="col-sm-6">
                        <a class="btn btn-success text-white print print-only" style="position: relative; left: 1rem;" onclick="window.print();">Print</a>&nbsp; &nbsp;&nbsp; &nbsp;
                    </div>
                </div>
            </div>
        </div>
        <div class="m-portlet__body">
            <div class="print-content">
                <div class="question-div">
                    <table class="content-table">
                        <tbody>
                            <?php foreach ($audit_detail as $key => $value): ?>
                            <tr>
                                <td><strong><?= $value->fvf_main_field_name ?> : </strong><span><?=$value->answer;?></span></td>
                            </tr>
                            <?php endforeach;?>
                            <?php foreach ($linked_main_audit as $key => $value): ?>
                            <tr>
                                <td><strong><?= $value->fvf_main_field_name ?> : </strong><span><?=$value->answer;?></span></td>
                            </tr>
                            <?php endforeach;?>
                            <tr>
                                <td><strong>Serial No : </strong><span><?=$fvf_main_audit_id;?></span></td>
                            </tr>
                            <tr>
                                <?php
                                $auditDate = date('D, jS M h:i A', strtotime($main_audit_data->created_at));
                                $currentDate = date('D, jS M h:i A', strtotime(CURRENT_DATETIME));
                                ?>
                                <td class="print-preview" id="date_time_audit" data-print-date="<?=$currentDate;?>"><strong>Printed On : </strong><span>
                                        <?=$auditDate;?></span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div style="width: 99px;">
                    <a href="<?= $audit_qrcode ?>" target="_blank"><img src="<?= $audit_qrcode ?>" style="width: 80px;"/></a>
                </div>
            </div>
            <!-- <div class="print-content">
                <div class="row">
                    <div class="col-lg-6 print-table">
                        <table class="table table-bordered">
                            <tbody>
                                <?php foreach ($audit_detail as $key => $value) : ?>
                                    <tr>
                                        <td><?= $value->fvf_main_field_name ?></td>
                                        <td><?= $value->answer ?></td>
                                    </tr>
                                <?php endforeach; ?>

                                <?php foreach ($linked_main_audit as $key => $linked_audit) : ?>
                                    <tr>
                                        <td><?= $linked_audit->fvf_main_field_name ?></td>
                                        <td><?= $linked_audit->answer ?></td>
                                    </tr>
                                <?php endforeach; ?>
                                <tr>
                                    <td>Serial No</td>
                                    <td><?= $fvf_main_audit_id ?></td>
                                </tr>
                                <tr>
                                    <td>Printed On</td>
                                    <td style="width: 50%;" class="print-preview" id="date_time_audit" data-print-date="" data-audit-date="<?= date('D, jS M h:i A', strtotime($main_audit_data->created_at)) ?>">
                                        <?= date('D, jS M h:i A', strtotime($main_audit_data->created_at)) ?>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="col-lg-6 print-qrcode">
                        <div id="qr-code">
                            <a href="<?= $audit_qrcode ?>" target="_blank"><img src="<?= $audit_qrcode ?>" style="width: 34%;" /></a>
                        </div>
                    </div>
                </div>
            </div> -->
        </div>
    </div>
</div>

<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view("layout/DatatableJsCss"); ?>

<script>
    function updatePrintDate() {
        var currentDateTimeFormatted = $('#date_time_audit').attr('data-print-date');
        $('#date_time_audit')
            .attr('data-print-date', currentDateTimeFormatted)
            .addClass('print-preview')
            .empty();

        // $('#date_time_audit').text(currentDateTimeFormatted);

        setTimeout(() => {
            $('#date_time_audit').removeClass('print-preview').text($('#date_time_audit').data('audit-date'));
        }, 100);
    }

</script>