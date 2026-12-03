<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Removes a trailing -Copy from a PQCS form name and keeps the generate-name
 * duplicate rule: same module, not deleted, not a cloned version row.
 * If the cleaned name is already used, the next free _1, _2, ... suffix is saved.
 */
//@mitesh@02122026#PqcsCopyFormName
class PqcsCopyFormNameModel extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Sitefunction');
    }

    /**
     * @return string Saved name when the form was renamed, otherwise an empty string.
     */
    public function renameIfNameEndsWithCopy($mainFormId, $moduleId = null)
    {
        $mainFormId = (int) $mainFormId;
        if ($mainFormId <= 0) {
            return '';
        }

        $row = $this->db->select('fvf_main_form_name, module_id')
            ->from('form_via_form_main_forms')
            ->where('fvf_main_form_id', $mainFormId)
            ->where('deleted_at', '0000-00-00 00:00:00')
            ->limit(1)
            ->get()
            ->row();
        if (!$row || !isset($row->fvf_main_form_name)) {
            return '';
        }

        $moduleId = ($moduleId === null || $moduleId === '') ? $row->module_id : $moduleId;
        $newName = $this->availableMainFormNameWithoutCopy($moduleId, $row->fvf_main_form_name, $mainFormId);
        if ($newName === '' || $newName === $row->fvf_main_form_name) {
            return '';
        }

        $this->Sitefunction->updateData(
            'form_via_form_main_forms',
            'fvf_main_form_id',
            $mainFormId,
            array(
                'fvf_main_form_name' => $newName,
                'gn_api_flg' => 1,
            )
        );

        return $newName;
    }

    public function availableMainFormNameWithoutCopy($moduleId, $formName, $formId)
    {
        $formName = rtrim((string) $formName);
        if (preg_match('/-copy$/i', $formName) !== 1) {
            return $formName;
        }

        $baseName = preg_replace('/(?:-copy)+$/i', '', $formName);
        $baseName = rtrim((string) $baseName);
        if ($baseName === '') {
            return $formName;
        }

        if (!$this->generatedMainFormNameExists($moduleId, $baseName, $formId)) {
            return $baseName;
        }

        for ($suffix = 1; $suffix <= 1000; $suffix++) {
            $candidate = $baseName . '_' . $suffix;
            if (!$this->generatedMainFormNameExists($moduleId, $candidate, $formId)) {
                return $candidate;
            }
        }

        return $formName;
    }

    private function generatedMainFormNameExists($moduleId, $formName, $ignoreFormId)
    {
        $rows = $this->Sitefunction->fetchData(
            'form_via_form_main_forms',
            array(
                'fvf_main_form_name' => $formName,
                'clone_reference_id' => 0,
                'module_id' => $moduleId,
                'deleted_at' => '0000-00-00 00:00:00',
            ),
            'fvf_main_form_id'
        );
        $ignoreFormId = (int) $ignoreFormId;
        foreach ($rows as $row) {
            if ((int) $row->fvf_main_form_id !== $ignoreFormId) {
                return true;
            }
        }

        return false;
    }
}
