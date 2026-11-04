function fitLabelText(text, maxChars) {
    const value = String(text || '').trim();
    return value.length > maxChars ? value.substring(0, maxChars) : value;
}

function buildDataModelStickerZpl(data) {
    const source = data || {};
    const qrString = source.qrString || '';
    const header_text = fitLabelText(source.productName, 43);
    const description_text = fitLabelText(source.materialDesc, 29);
    const product_batch = source.productBatch || '';
    const po_number = source.po || '';
    const material_code = source.materialCode || '';
    const batch_number = source.batch || '';
    const batch_size = source.batchSize || '';
    const tare_weight = source.tare || '';
    const net_weight = source.net || '';
    const unit = source.unit || '';
    const tare_weight_value = parseFloat(tare_weight) || 0;
    const net_weight_value = parseFloat(net_weight) || 0;
    const gross_weight = (tare_weight_value + net_weight_value).toFixed(4);

    return `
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
}

function buildDataModelStickerJob(labels) {
    const blocks = [];
    (labels || []).forEach(function (label) {
        if (!label || !label.qrString) {
            return;
        }
        blocks.push(buildDataModelStickerZpl(label));
    });
    return blocks.join('');
}
