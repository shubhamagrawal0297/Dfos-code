function stickerValue(value) {
    if (value == null) {
        return '';
    }
    return String(value).replace(/[\r\n\^~]/g, ' ');
}

function fitLabelText(text, maxChars) {
    const value = stickerValue(text).trim();
    return value.length > maxChars ? value.substring(0, maxChars) : value;
}

function cleanDataModelStickerZpl(zpl) {
    const clean = [];
    String(zpl).split('\n').forEach(function (line) {
        const trimmed = line.trim();
        if (trimmed === '' || trimmed.indexOf('//') === 0) {
            return;
        }
        clean.push(trimmed.indexOf('^MD15') === 0 ? '^MD15' : trimmed);
    });
    return clean.join('\r\n') + '\r\n';
}

function buildSkuDataModelStickerZpl(data) {
    const source = data || {};
    const qrString = stickerValue(source.qrString);
    const skuName = fitLabelText(source.skuName, 52);
    const skuCode = fitLabelText(source.skuCode, 18);
    const batchNumber = fitLabelText(source.batchNumber, 16);
    const grnNumber = fitLabelText(source.grnNumber, 20);
    const mfgDate = fitLabelText(source.mfgDate, 16);
    const expDate = fitLabelText(source.expDate, 16);
    const testQuantity = fitLabelText(source.testQuantity, 16);
    const testType = fitLabelText(source.testType, 16);

    return cleanDataModelStickerZpl(`
                        ^XA
                        ^PW812
                        ^LL457
                        ^LH75,0
                        ^LT-6
                        ^LS0
                        ^CI28
                        ^MD15

                        ^FO10,24
                        ^GB640,420,4^FS

                        ^FO20,34
                        ^A0N,48,44
                        ^FB600,1,0,C
                        ^FDQC Lab Sample^FS
                        ^FO21,34
                        ^A0N,48,44
                        ^FB600,1,0,C
                        ^FDQC Lab Sample^FS

                        ^FO10,90
                        ^GB640,4,4^FS

                        ^FO30,168
                        ^BQN,2,6
                        ^FDLA,${qrString}^FS

                        ^FO185,94
                        ^GB4,342,4^FS

                        ^FO205,100
                        ^A0N,32,28
                        ^FB420,2,6,L
                        ^FDSKU Name: ${skuName}^FS

                        ^FO205,176
                        ^A0N,32,28
                        ^FDSKU Code: ${skuCode}^FS

                        ^FO205,210
                        ^A0N,32,28
                        ^FDBatch No: ${batchNumber}^FS

                        ^FO205,244
                        ^A0N,32,28
                        ^FDGRN No: ${grnNumber}^FS

                        ^FO205,278
                        ^A0N,32,28
                        ^FDMfg Date: ${mfgDate}^FS

                        ^FO205,312
                        ^A0N,32,28
                        ^FDExp Date: ${expDate}^FS

                        ^FO205,346
                        ^A0N,32,28
                        ^FDQTY: ${testQuantity}^FS

                        ^FO205,380
                        ^A0N,32,28
                        ^FDTest Type: ${testType}^FS

                        ^XZ
            `);
}

function buildDataModelStickerZpl(data) {
    if (window.dataModelStickerTemplate !== 'hri') {
        return buildSkuDataModelStickerZpl(data);
    }
    const source = data || {};
    const qrString = stickerValue(source.qrString);
    const material_description = source.materialDesc;
    const po_number = stickerValue(source.po);
    const material_code = stickerValue(source.materialCode);
    const batch_number = stickerValue(source.batch);
    const tare_weight = stickerValue(source.tare);
    const net_weight = stickerValue(source.net);
    const unit = stickerValue(source.unit);
    const product_name = source.productName || '';
    const product_batch = stickerValue(source.productBatch);
    const batch_size = stickerValue(source.batchSize);
    const header_text = fitLabelText(product_name, 43);
    const description_text = fitLabelText(material_description, 29);
    const tare_weight_value = parseFloat(tare_weight) || 0;
    const net_weight_value = parseFloat(net_weight) || 0;
    const gross_weight = (tare_weight_value + net_weight_value).toFixed(4);

    return cleanDataModelStickerZpl(`
                        ^XA
                        ^PW812
                        ^LL457
                        ^LH75,0
                        ^LT-6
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
            `);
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
