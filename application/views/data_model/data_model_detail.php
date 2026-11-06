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

    function fitLabelText(text, maxChars) {
        const value = String(text || '').trim();
        return value.length > maxChars ? value.substring(0, maxChars) : value;
    }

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
            batchSize: $btn.attr('data-batch-size')
        };

        console.log(data);
        const qrString = data.qrString;
        // Extract other data for label
        const material_description = data.materialDesc; //"LIGHT LIQUID PARAFFIN IP/IS 7299"; // Example description
        const po_number = data.po; //"100094"; // Example PO number
        const material_code = data.materialCode; //"BR2010610 23"; // Example material code
        const batch_number = data.batch; //"BR2010610 23"; // Example batch number
        const tare_weight = data.tare; //"LIGHT LIQUID PARAFFIN IP/IS 7299
        const net_weight = data.net;
        const unit = data.unit; //"KG"
        const product_name = data.productName || '';
        const product_batch = data.productBatch || '';
        const batch_size = data.batchSize || '';
        // ZPL overprints text that runs past one line, so long values are cut to what fits the label width
        const header_text = fitLabelText(product_name, 43);
        const description_text = fitLabelText(material_description, 29);
        
        // sum of tare and net weight
        tare_weight_value = parseFloat(tare_weight) || 0;
        net_weight_value = parseFloat(net_weight) || 0;
        const gross_weight = (tare_weight_value + net_weight_value).toFixed(4);
    
        if (!selectedPrinter) {
            //alert("Printer not ready. Initializing...");
            initializePrinter();
            return;
        }

        /*const zpl = `
            ^XA
            ^FO100,100
            ^BQN,2,18,H
            ^FDLA,${qrString}^FS
            ^XZ
            `;*/


        
        // Function to handle printing with current data
        const printWithCurrentData = () => {
            // Product label layout (product name header, parental batch, batch size, TWt/GWt/NWt) for small roll printers
            const zpl = `
                        ^XA
                        ^PW812
                        ^LL457
                        ^LH75,0
                        ^LS0
                        ^CI28
                        ^MD15   // Darker print

                        // Outer border - kept inside the printable width so the right edge prints
                        ^FO10,33
                        ^GB640,394,4^FS

                        // Header - product name
                        ^FO25,51
                        ^A0N,26,26
                        ^FD${header_text}^FS

                        // Header underline
                        ^FO10,91
                        ^GB640,4,4^FS

                        // QR Code (reduced size)
                        ^FO30,158
                        ^BQN,2,6
                        ^FDLA,${qrString}^FS

                        // Vertical divider
                        ^FO185,95
                        ^GB4,260,4^FS

                        // Right-side text
                        ^FO205,104
                        ^A0N,26,26
                        ^FDProduct Batch No.: ${product_batch}^FS

                        ^FO205,145
                        ^A0N,26,26
                        ^FD${description_text}^FS

                        ^FO205,186
                        ^A0N,26,26
                        ^FDP.O. No.: ${po_number}^FS

                        ^FO205,227
                        ^A0N,26,26
                        ^FDMaterial Code: ${material_code}^FS

                        ^FO205,268
                        ^A0N,26,26
                        ^FDRM Batch No.: ${batch_number}^FS

                        ^FO205,309
                        ^A0N,26,26
                        ^FDBatch Size: ${batch_size}^FS

                        // Bottom divider
                        ^FO10,355
                        ^GB640,4,4^FS

                        // Weight information
                        ^FO25,380
                        ^A0N,24,24
                        ^FDTWt: ${tare_weight} ${unit}^FS

                        ^FO230,380
                        ^A0N,24,24
                        ^FDGWt: ${gross_weight} ${unit}^FS

                        ^FO435,380
                        ^A0N,24,24
                        ^FDNWt: ${net_weight} ${unit}^FS

                        ^XZ
            `;
            

            console.log("Sending ZPL:", zpl);

            selectedPrinter.send(
                zpl,
                function () {
                    console.log("Print job sent successfully");
                },
                function (error) {
                    console.error("Print failed:", error);
                    alert("Print failed: " + error);
                }
            );
        };

        // Call the function to print
        printWithCurrentData();

        
    }
</script>
