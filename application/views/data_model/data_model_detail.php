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
    <img src="<?= site_url(); ?>assets/image_used/qrcode.png" width="50px" > <?= $qr_string ?>
    <button type="button" class="btn btn-blueButton" >Print QR</button>
</div>

<?php 
    $imagedir = QR_CODE_PATH . "resources/";
    if (!file_exists($imagedir)) {
        mkdir($imagedir, 0777, true);
    }
    $image_name = "resource_qr_" . $location_id . ".png";
    $codeContents = "";
    $codeContents .= "location_id:";
    $codeContents .= $location_id;
    $codeContents .= "\n";
    $codeContents .= "type:";
    $codeContents .= 'resource';
    $codeContents .= "\n";
    $data['codeContents'] = $codeContents;
    $data['image_name'] = $image_name;
    $data['imagedir'] = $imagedir;
    $image_name = $this->Sitefunction->generateQRcode($data);
?>