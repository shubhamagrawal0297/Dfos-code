<?php
if (!function_exists('get_react_asset')) {
    function get_react_asset($filename) {
        $manifest_path = FCPATH . 'build/asset-manifest.json';
        if (file_exists($manifest_path)) {
            $manifest = json_decode(file_get_contents($manifest_path), true);
            return isset($manifest['files'][$filename]) ? base_url('build' . $manifest['files'][$filename]) : '';
        }
        return '';
    }
}