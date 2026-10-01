<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_UpdateLicenseKeyToAllModule extends CI_Migration {

    // @Nilesh@24092026#up set license key for every existing module
    public function up() {
        if (!$this->db->field_exists('license_key', 'modules')) {
            echo "Column 'license_key' does not exist in 'modules' table.\n";
            return;
        }
        $this->updateModuleLicenseKeys();
        echo "License key updated for existing modules.\n";
    }

    // @Nilesh@24092026#down rollback for the module license key update
    public function down() {
       
    }

    // @Nilesh@24092026#updateModuleLicenseKeys load each module and save its license key
    private function updateModuleLicenseKeys()
    {
        $CI =& get_instance();
        $CI->load->model('Sitefunction');
        $modules = $this->db->select('module_id')->get('modules')->result();
        foreach ($modules as $module) {
            $this->saveModuleLicenseKey($CI->Sitefunction, $module->module_id);
        }
    }

    // @Nilesh@24092026#saveModuleLicenseKey build the key from the module id and store it
    private function saveModuleLicenseKey($sitefunction, $moduleId)
    {
        $licenseKey = $sitefunction->getLicenseKey($moduleId);
        if ($licenseKey === '') {
            return;
        }
        $this->db->where('module_id', $moduleId);
        $this->db->update('modules', array('license_key' => $licenseKey));
    }
}
