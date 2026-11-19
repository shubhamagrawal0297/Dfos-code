<form class="image-compression-form" action="<?= site_url(); ?>admin/module/ModuleController/updateImageCompression" method="post">
    <input type="hidden" name="csrf_token" value="<?= $this->security->get_csrf_hash(); ?>" />
    <input type="hidden" name="module_id" value="<?= (int) $module_id; ?>">
    <div class="image-compression-body">
        <label class="image-compression-option">
            <input type="radio" name="image_compression_quality" value="original" <?= (!isset($module_data->image_compression_quality) || $module_data->image_compression_quality !== 'compressed') ? 'checked' : '' ?>>
            <span class="image-compression-radio" aria-hidden="true"></span>
            <span class="image-compression-copy">
                <span class="image-compression-title">Original Quality</span>
                <span class="image-compression-hint">Keep the uploaded photo unchanged.</span>
            </span>
        </label>
        <label class="image-compression-option">
            <input type="radio" name="image_compression_quality" value="compressed" <?= (isset($module_data->image_compression_quality) && $module_data->image_compression_quality === 'compressed') ? 'checked' : '' ?>>
            <span class="image-compression-radio" aria-hidden="true"></span>
            <span class="image-compression-copy">
                <span class="image-compression-title">Compressed Quality</span>
                <span class="image-compression-hint">Reduce large photo size and keep the picture clear enough to view.</span>
            </span>
        </label>
    </div>
    <div class="image-compression-actions">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-success">Submit</button>
    </div>
</form>
