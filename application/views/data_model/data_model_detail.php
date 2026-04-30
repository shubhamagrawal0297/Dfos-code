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
    $convertedTare = (float) $data_model_detail->tare_Used;
    $formattedTare = number_format($convertedTare, 2, '.', '');
    $convertedNet = (float) $data_model_detail->Quantity_Required;
    $formattedNet = number_format($convertedNet, 2, '.', '');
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
        data-gross="<?= htmlspecialchars($formattedTare + $formattedNet) ?>" 
        data-unit="<?= htmlspecialchars($data_model_detail->Unit) ?>"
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
            unit: $btn.data('unit')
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
        
        // sum of tare and net weight
        tare_weight_value = parseFloat(tare_weight) || 0;
        net_weight_value = parseFloat(net_weight) || 0;
        const gross_weight = (tare_weight_value + net_weight_value).toFixed(2);
    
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
            // Final ZPL command for detailed material identification label - Adjusted layout for small roll printers with improved spacing
            const zpl = `
                        ^XA
                        ^PW700
                        ^LL400
                        ^LH0,0
                        ^LS0
                        ^CI28
                        ^MD15   // Darker print

                        // Outer border - adjusted to fit within print width
                        ^FO5,70
                        ^GB690,310,4^FS

                        // Header
                        ^FO20,100
                        ^A0N,40,40
                        ^FDMATERIAL IDENTIFICATION LABEL^FS

                        // Header underline
                        ^FO5,145
                        ^GB670,4,4^FS

                        // QR Code (reduced size)
                        ^FO30,170
                        ^BQN,2,6
                        ^FDLA,${qrString}^FS

                        // Vertical divider
                        ^FO180,160
                        ^GB4,180,4^FS

                        // Right-side text
                        ^FO200,165
                        ^A0N,28,28
                        ^FDMaterial Description: ^FS

                        // Right-side text
                        ^FO200,200
                        ^A0N,26,26
                        ^FD${material_description}^FS

                        ^FO200,230
                        ^A0N,25,25
                        ^FDP.O. No.: ${po_number}^FS

                        ^FO200,260
                        ^A0N,25,25
                        ^FDMaterial Code: ${material_code}^FS

                        ^FO200,290
                        ^A0N,25,25
                        ^FDRM Batch No.: ${batch_number}^FS

                        // Bottom divider
                        ^FO10,325
                        ^GB685,4,4^FS

                        // Weight information - positioned higher and with proper spacing
                        ^FO20,340
                        ^A0N,28,28
                        ^FDTare Wt: ${tare_weight} ${unit}^FS

                        ^FO235,340
                        ^A0N,28,28
                        ^FDGross Wt: ${gross_weight} ${unit}^FS

                        ^FO480,340
                        ^A0N,28,28
                        ^FDNet Wt: ${net_weight} ${unit}^FS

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
