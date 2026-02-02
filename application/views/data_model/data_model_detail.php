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
    <?php if(isset($qr_string) && !empty($qr_string)):?>
    <img src="data:image/png;base64,<?=base64_encode($qrCode);?>" width="50px" > 
    <button type="button" class="btn btn-blueButton" onclick="printQR('<?=$qr_string?>')" >Print QR</button>    
    <?php endif; ?>
</div>

<script src="<?=site_url();?>assets/js/BrowserPrint-3.1.250.min.js"></script>
<script>
    function downloadQR() {
        window.location.href = '<?= site_url("admin/data_model/DataModelController/downloadQRDataModel?text=" . urlencode($qr_string)) ?>';
    }

    /*
    // First, let's check if the script is loading at all
    console.log("Script src:", '<?=site_url();?>assets/js/BrowserPrint-3.1.250.min.js');

    // Create a script element to load it dynamically
    function loadBrowserPrintDynamically() {
        return new Promise((resolve, reject) => {
            const script = document.createElement('script');
            script.src = '<?=site_url();?>assets/js/BrowserPrint-3.1.250.min.js';
            script.onload = () => {
                console.log("Script loaded dynamically, BrowserPrint:", BrowserPrint);
                resolve();
            };
            script.onerror = (error) => {
                console.error("Failed to load script:", error);
                reject(error);
            };
            document.head.appendChild(script);
        });
    }

    // Test loading
    loadBrowserPrintDynamically().catch(console.error);

    // Debug the BrowserPrint object
    function debugBrowserPrint() {
        console.log("=== BrowserPrint Debug ===");
        console.log("BrowserPrint object:", BrowserPrint);
        console.log("Type:", typeof BrowserPrint);
        
        // List all properties
        for (let prop in BrowserPrint) {
            console.log(prop + ":", typeof BrowserPrint[prop]);
        }
        
        // Check specific common methods
        const commonMethods = [
            'getDefaultDevice', 'getLocalDevices', 'getDefaultPrinter',
            'print', 'send', 'connect', 'disconnect'
        ];
        
        commonMethods.forEach(method => {
            console.log(method + " exists:", typeof BrowserPrint[method] === 'function');
        });
    }

    // Run debug when page loads
    document.addEventListener('DOMContentLoaded', debugBrowserPrint);
    */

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

    function printQR(qrString) {
        console.log("Printing QR Code:", qrString);
        const material_description = '<?=$data_model_detail->Material_Description?>'; //"LIGHT LIQUID PARAFFIN IP/IS 7299"; // Example description
        const po_number = '<?=$data_model_detail->Process_Order_No?>'; //"100094"; // Example PO number
        const material_code = '<?=$data_model_detail->Material_Code?>'; //"BR2010610 23"; // Example material code
        const batch_number = '<?=$data_model_detail->Batch_No?>'; //"BR2010610 23"; // Example batch number
        const tare_weight = '<?=$data_model_detail->tare_Used?>'; //"LIGHT LIQUID PARAFFIN IP/IS 7299
        const net_weight = '<?=$data_model_detail->Quantity_Required?>';
        const gross_weight = '<?=$data_model_detail->tare_Used + $data_model_detail->Quantity_Required?>'; //"23 KG"; // Example net weight
        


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

        // ZPL command to generate QR code with proper sizing and border
        /*const zpl = `
                    ^XA
                    ^PW1181      // label width in dots
                    ^LL591       // label height in dots
                    ^LH0,0
                    ^LS0

                    // Perfect border around QR with equal margins
                    ^FO315,25
                    ^GB535,535,5^FS   // 535 = QR + 2*margin, thickness = 5
                    
                    // QR code
                    ^FO328,33
                    ^BQN,N,24,H
                    ^FDLA,${qrString}^FS

                    ^XZ
                    `;*/
        
        
        // ZPL command for detailed material identification label
        /*const zpl = `
                    ^XA
                    ^PW1181
                    ^LL591
                    ^LH0,0
                    ^LS0

                    ^CI28

                    // Outer border
                    ^FO10,10
                    ^GB1160,570,3^FS

                    // Header
                    ^FO40,40
                    ^A0N,45,45
                    ^FDMATERIAL IDENTIFICATION LABEL^FS

                    // Header underline
                    ^FO40,95
                    ^GB1100,3,3^FS

                    // QR Code (REDUCED SIZE)
                    ^FO50,120
                    ^BQN,N,5,H
                    ^FDLA,${qrString}^FS        //replace with dynamic data

                    // Vertical divider
                    ^FO200,130
                    ^GB5,130,5^FS

                    // Right-side text
                    ^FO230,130
                    ^A0N,35,35
                    ^FDMaterial Description: ${material_description}^FS

                    ^FO230,170
                    ^A0N,35,35
                    ^FDP.O. No.: ${po_number}^FS

                    ^FO230,210
                    ^A0N,35,35
                    ^FDMaterial Code: ${material_code}^FS

                    ^FO230,250
                    ^A0N,35,35
                    ^FDBatch No.: ${batch_number}^FS

                    // Bottom divider
                    ^FO40,290
                    ^GB1100,3,3^FS

                    // Description
                    ^FO40,310
                    ^A0N,30,30
                    ^FDTare Wt: ${tare_weight} KG^FS

                    // Quantity
                    ^FO200,310
                    ^A0N,35,35
                    ^FDGross Wt: ${gross_weight} KG^FS

                    // Quantity
                    ^FO300,310
                    ^A0N,35,35
                    ^FDNet Wt: ${net_weight} KG^FS

                    

                    ^XZ
        `;*/

        // ZPL command for detailed material identification label - Adjusted layout for small roll printers
        /*const zpl = `
                    ^XA
                    ^PW700
                    ^LL350
                    ^LH0,0
                    ^LS0
                    ^CI28
                    ^MD15   // Darker print

                    // Outer border - adjusted to fit within print width
                    ^FO5,20
                    ^GB690,320,4^FS

                    // Header
                    ^FO20,40
                    ^A0N,40,40
                    ^FDMATERIAL IDENTIFICATION LABEL^FS

                    // Header underline
                    ^FO5,85
                    ^GB670,4,4^FS

                    // QR Code (reduced size)
                    ^FO30,110
                    ^BQN,2,5
                    ^FDLA,${qrString}^FS

                    // Vertical divider
                    ^FO180,100
                    ^GB4,180,4^FS

                    // Right-side text
                    ^FO200,110
                    ^A0N,28,28
                    ^FDMaterial Description: ${material_description}^FS

                    ^FO200,145
                    ^A0N,25,25
                    ^FDP.O. No.: ${po_number}^FS

                    ^FO200,175
                    ^A0N,25,25
                    ^FDMaterial Code: ${material_code}^FS

                    ^FO200,210
                    ^A0N,25,25
                    ^FDBatch No.: ${batch_number}^FS

                    // Bottom divider
                    ^FO10,280
                    ^GB685,4,4^FS

                    // Weight information - positioned higher and with proper spacing
                    ^FO20,295
                    ^A0N,22,22
                    ^FDTare Wt: ${tare_weight} KG^FS

                    ^FO250,295
                    ^A0N,22,22
                    ^FDGross Wt: ${gross_weight} KG^FS

                    ^FO480,295
                    ^A0N,22,22
                    ^FDNet Wt: ${net_weight} KG^FS

                    ^XZ
        `;*/

        const zpl = `
                    ^XA
                    ^PW700
                    ^LL350
                    ^LH0,0
                    ^LS0
                    ^CI28
                    ^MD15   // Darker print

                    // Outer border - adjusted to fit within print width
                    ^FO5,20
                    ^GB690,320,4^FS

                    // Header
                    ^FO20,40
                    ^A0N,40,40
                    ^FDMATERIAL IDENTIFICATION LABEL^FS

                    // Header underline
                    ^FO5,85
                    ^GB670,4,4^FS

                    // QR Code (reduced size)
                    ^FO30,110
                    ^BQN,2,6
                    ^FDLA,${qrString}^FS

                    // Vertical divider
                    ^FO180,100
                    ^GB4,180,4^FS

                    // Right-side text
                    ^FO200,105
                    ^A0N,28,28
                    ^FDMaterial Description:^FS

                    // Right-side text
                    ^FO200,140
                    ^A0N,26,26
                    ^FD${material_description}^FS

                    ^FO200,165
                    ^A0N,25,25
                    ^FDP.O. No.: ${po_number}^FS

                    ^FO200,195
                    ^A0N,25,25
                    ^FDMaterial Code: ${material_code}^FS

                    ^FO200,230
                    ^A0N,25,25
                    ^FDBatch No.: ${batch_number}^FS

                    // Bottom divider
                    ^FO10,280
                    ^GB685,4,4^FS

                    // Weight information - positioned higher and with proper spacing
                    ^FO20,295
                    ^A0N,22,22
                    ^FDTare Wt: ${tare_weight} KG^FS

                    ^FO250,295
                    ^A0N,22,22
                    ^FDGross Wt: ${gross_weight} KG^FS

                    ^FO480,295
                    ^A0N,22,22
                    ^FDNet Wt: ${net_weight} KG^FS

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
    }
</script>
