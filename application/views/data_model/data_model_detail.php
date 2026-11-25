<div class="modal-body">
    <div class="m-portlet__body">
        <div class="m-portlet__body" style="padding: 0 !important;">
            <table id="sample_1" class="table table-bordered display nowrap" style="width:100%">
                <thead>
                    <tr>
                        <th>Column</th>
                        <th>Value</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($tags_list as $key => $value) : 
                        //if(in_array($value->data_tag_column, array($data_model_detail))):
                            $tag_column = $value->data_tag_column; ?>
                        <tr>
                            <td><?= $tag_column; ?></td>
                            <td><?= $data_model_detail->$tag_column; ?></td>
                        </tr>
                    <?php 
                    // endif;
                    endforeach; ?>
                </tbody>

            </table>
        </div>
    </div>
</div>
<div class="modal-footer d-block">
    <?php
    if (!function_exists('dataModelLabelValue')) {
        // Column names differ per client data model (e.g. "Parent" vs "Parant"), so match case-insensitively.
        function dataModelLabelValue($row, array $columnNames)
        {
            foreach ((array) $row as $column => $value) {
                if (in_array(strtolower($column), $columnNames, true)) {
                    return (string) $value;
                }
            }
            return '';
        }
    }
    $convertedTare = (float) $data_model_detail->tare_Used;
    $formattedTare = number_format($convertedTare, 4, '.', '');
    $convertedNet = (float) $data_model_detail->Quantity_Required;
    $formattedNet = number_format($convertedNet, 4, '.', '');
    $formattedGross = number_format($convertedTare + $convertedNet, 4, '.', '');
    $productName = dataModelLabelValue($data_model_detail, ['parent_material_description', 'parant_material_description']);
    $productBatch = dataModelLabelValue($data_model_detail, ['parental_batch_no', 'parent_batch_no', 'parant_batch_no', 'parental_batch_number', 'parent_batch_number', 'parant_batch_number']);
    $batchSize = dataModelLabelValue($data_model_detail, ['batch_size']);
    ?>
    <?php if(isset($qr_string) && !empty($qr_string)):?>
    <img src="data:image/png;base64,<?=base64_encode($qrCode);?>" width="50px" > 
    <button type="button" class="btn btn-blueButton" 
        data-qr="<?= htmlspecialchars($qr_string) ?>"
        data-material-desc="<?= htmlspecialchars($data_model_detail->Material_Description) ?>"
        data-po="<?= htmlspecialchars($data_model_detail->Process_Order_No) ?>"
        data-material-code="<?= htmlspecialchars($data_model_detail->Material_Code) ?>"
        data-batch="<?= htmlspecialchars($data_model_detail->Batch_No) ?>"
        data-tare="<?= htmlspecialchars($formattedTare) ?>"
        data-net="<?= htmlspecialchars($formattedNet) ?>"
        data-gross="<?= htmlspecialchars($formattedGross) ?>" 
        data-unit="<?= htmlspecialchars($data_model_detail->Unit) ?>"
        data-product-name="<?= htmlspecialchars($productName) ?>"
        data-product-batch="<?= htmlspecialchars($productBatch) ?>"
        data-batch-size="<?= htmlspecialchars($batchSize) ?>"
        data-sku-name="<?= htmlspecialchars(dataModelLabelValue($data_model_detail, ['sku_name'])) ?>"
        data-sku-code="<?= htmlspecialchars(dataModelLabelValue($data_model_detail, ['sku_code'])) ?>"
        data-batch-number="<?= htmlspecialchars(dataModelLabelValue($data_model_detail, ['batch_number'])) ?>"
        data-grn-number="<?= htmlspecialchars(dataModelLabelValue($data_model_detail, ['grn_number', 'grn_no'])) ?>"
        data-mfg-date="<?= htmlspecialchars(dataModelLabelValue($data_model_detail, ['mfg_date'])) ?>"
        data-exp-date="<?= htmlspecialchars(dataModelLabelValue($data_model_detail, ['exp_date'])) ?>"
        data-test-quantity="<?= htmlspecialchars(dataModelLabelValue($data_model_detail, ['test_quantity'])) ?>"
        data-test-type="<?= htmlspecialchars(dataModelLabelValue($data_model_detail, ['test_type'])) ?>"
        onclick="printQR(this)" >Print QR</button>    
    <?php endif; ?>
</div>

<script src="<?=site_url();?>assets/js/BrowserPrint-3.1.250.min.js"></script>
<script>
    function downloadQR() {
        window.location.href = '<?= site_url("admin/data_model/DataModelController/downloadQRDataModel?text=" . urlencode($qr_string)) ?>';
    }

    // Store the printer device globally
    let selectedPrinter = null;

    // Initialize BrowserPrint when the page loads
    document.addEventListener('DOMContentLoaded', function() {
        initializePrinter();
    });

    // Initialize the printer connection
    function initializePrinter() {
        // Create a BrowserPrint object
        //const browserPrint = new BrowserPrint();
        
        // Get the default printer
        BrowserPrint.getDefaultDevice("printer", function(device) {
            if (device) {
                selectedPrinter = device;
                console.log("Printer initialized:", device);
            } else {
                console.warn("No default printer found or access denied");
            }
        }, function(error) {
            console.error("Error getting printer:", error);
        });
    }

    // Print QR Code using Zebra Browser Print
    /*function printQR(qrString) {
        console.log("Printing QR Code:", qrString);
        
        // Check if printer is initialized
        if (!selectedPrinter) {
            alert("Please wait for printer initialization or check printer connection.");
            // Try to reinitialize
            initializePrinter();
            //debugBrowserPrint();
            return;
        }

        // ZPL command to generate QR code
        const zpl = `
                    ^XA
                    ^FO50,50
                    ^BQN,2,6
                    ^FDLA,${qrString}^FS
                    ^XZ
                    `;
        console.log("Sending ZPL:", zpl);

        // Get the default printer and send the ZPL command
        // BrowserPrint.getDefaultDevice("printer", function(printer) {
        //     if (!printer) {
        //         alert("Zebra printer not found");
        //         return;
        //     }
        //     printer.send(zpl);
        // });

        // Send the ZPL to printer
        selectedPrinter.send(zpl, undefined, function(response) {
            console.log("Print response:", response);
            if (response && response.error) {
                alert("Print error: " + response.error);
            } else {
                console.log("Print job sent successfully");
            }
        }, function(error) {
            console.error("Send error:", error);
            alert("Failed to send to printer: " + error);
        });
    }*/

    function printQR(el) {
        const $btn = $(el);

        const data = {
            qrString: $btn.data('qr'),
            materialDesc: $btn.data('material-desc'),
            po: $btn.data('po'),
            materialCode: $btn.data('material-code'),
            batch: $btn.data('batch'),
            tare: $btn.data('tare'),
            net: $btn.data('net'),
            gross: $btn.data('gross'),
            unit: $btn.data('unit'),
            productName: $btn.attr('data-product-name'),
            productBatch: $btn.attr('data-product-batch'),
            batchSize: $btn.attr('data-batch-size'),
            skuName: $btn.attr('data-sku-name'),
            skuCode: $btn.attr('data-sku-code'),
            batchNumber: $btn.attr('data-batch-number'),
            grnNumber: $btn.attr('data-grn-number'),
            mfgDate: $btn.attr('data-mfg-date'),
            expDate: $btn.attr('data-exp-date'),
            testQuantity: $btn.attr('data-test-quantity'),
            testType: $btn.attr('data-test-type')
        };

        if (!selectedPrinter) {
            initializePrinter();
            return;
        }
        if (typeof buildDataModelStickerZpl !== 'function') {
            alert('Print is not available. Reload the page and try again.');
            return;
        }

        selectedPrinter.send(
            buildDataModelStickerZpl(data),
            function () {},
            function (error) {
                alert("Print failed: " + error);
            }
        );
    }
</script>
