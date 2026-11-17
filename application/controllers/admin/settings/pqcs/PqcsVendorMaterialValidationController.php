<?php
defined('BASEPATH') OR exit('No direct script access allowed');
//@mitesh@11072026#PQCS_Vendor_Material_Management

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

if (file_exists(FCPATH . 'vendor/autoload.php')) {
    require FCPATH . 'vendor/autoload.php';
}

class PqcsVendorMaterialValidationController extends CI_Controller {

    const IMPORT_HEADERS = array('Vendor Code', 'Plant', 'Material Name', 'Part Name');

    public function __construct() {
        parent::__construct();
        if (!isset($this->session->userdata('is_user_logged_in')['USER_ID'])) {
            redirect('login', 'refresh');
            die();
        }
        $this->user_id = $this->session->userdata('is_user_logged_in')['USER_ID'];
        $this->user_role = $this->session->userdata('is_user_logged_in')['USER_ROLE'];
        $this->load->model('settings/PqcsVendorMaterialValidationModel', 'PqcsVendorMaterialModel');
        $this->load->model('settings/PqcsMasterFormModel'); //@mitesh@25082026#PqcsVendorMaterialBot
    }

    /**
     * Generate the PQCS master forms for the affected rows and trigger the clone mail bot
     * with the form ids that were created. Used for a single manual add or edit.
     *
     * @param array<int> $ids
     * @return string Suffix appended to the response message, empty when nothing was generated
     */
    //@mitesh@25082026#PqcsVendorMaterialBot
    private function generateMasterFormsForIds($ids) {
        $ids = array_values(array_filter(array_map('intval', (array) $ids)));
        if (!$ids) {
            return '';
        }

        $result = $this->PqcsMasterFormModel->generateAndNotifyForIds($ids);
        if (empty($result['created'])) {
            return '';
        }

        return ' ' . $this->describeCreatedForms($result['created_forms']);
    }

    /**
     * Bulk imports can hold thousands of rows, so generation and the bot call are handed to the
     * background worker and the import response returns straight away.
     *
     * @param array<int> $ids
     * @return string Suffix appended to the response message, empty when nothing was queued
     */
    //@mitesh@25082026#PqcsVendorMaterialBot
    private function queueMasterFormsForIds($ids) {
        $ids = array_values(array_filter(array_map('intval', (array) $ids)));
        if (!$ids) {
            return '';
        }

        $queued = $this->PqcsMasterFormModel->queueGenerationForIds($ids);
        if (!$queued) {
            return '';
        }

        return ' PQCS form generation is running in the background for ' . count($ids) . ' record(s).';
    }

    private function validateHeroItAdminAccess() {
        if ($this->session->userdata('is_user_logged_in')['module_id'] ?? null) {
            $this->User->setSessionModuleId($this->user_id, null);
        }
        $this->UrlAccessModel->checkRoleBasedAccess(array(UrlAccessModel::ROLE_IT_ADMIN));
        if ($_SERVER['HTTP_HOST'] != HERO_URL) {
            $this->UrlAccessModel->redirectToDashboard();
        }
    }

    private function formatListingDateTime($dateTime) {
        if (empty($dateTime) || $dateTime === '0000-00-00 00:00:00') {
            return '-';
        }

        $timestamp = strtotime($dateTime);
        if ($timestamp === false) {
            return $dateTime;
        }

        return date('d-M-Y H:i:s', $timestamp);
    }

    public function index() {
        $this->validateHeroItAdminAccess();
        $this->load->view('settings/pqcs/pqcs_vendor_material_list');
    }

    public function listFilter() {
        $this->validateHeroItAdminAccess();
        $post = $this->input->post();
        $rows = $this->PqcsVendorMaterialModel->getDatatableRows($post);
        $workflowStatus = $this->PqcsMasterFormModel->getWorkflowStatusMap($rows); //@mitesh@25082026#PqcsVendorMaterialBot
        $data = array();

        foreach ($rows as $row) {
            $checked = ((int) $row['status'] === 1) ? 'checked' : '';

            $data[] = array(
                'scp_vendor' => htmlspecialchars($row['scp_vendor'], ENT_QUOTES, 'UTF-8'),
                'plant' => htmlspecialchars($row['plant'], ENT_QUOTES, 'UTF-8'),
                'material' => htmlspecialchars($row['material'], ENT_QUOTES, 'UTF-8'),
                'part_name' => htmlspecialchars($row['part_name'], ENT_QUOTES, 'UTF-8'),
                'workflow_html' => $this->buildWorkflowCell($row, $workflowStatus[(int) $row['id']] ?? null), //@mitesh@25082026#PqcsVendorMaterialBot
                'remarks' => $this->formatRunLogRemark($row['run_log'] ?? ''), //@mitesh@03112026#PqcsBulkCreateWorkflow
                'status_toggle' => '<label class="sf-vc-switch">'
                    . '<input type="checkbox" class="pqcs-material-status-toggle" data-id="' . (int) $row['id'] . '" ' . $checked . '>'
                    . '<span class="sf-vc-switch__slider"></span>'
                    . '</label>',
                'created_at' => $this->formatListingDateTime($row['created_at']),
                'updated_at' => $this->formatListingDateTime($row['updated_at']),
                'actions' => '<div class="d-flex sf-flow-actions">'
                    . '<button type="button" class="btn action_btn pqcs-check-workflow-btn" '
                    . 'data-id="' . (int) $row['id'] . '" title="Check"><i class="flaticon-refresh editIcon"></i></button>'
                    . '<button type="button" class="btn action_btn pqcs-material-edit-btn" '
                    . 'data-id="' . (int) $row['id'] . '" '
                    . 'data-vendor="' . htmlspecialchars($row['scp_vendor'], ENT_QUOTES, 'UTF-8') . '" '
                    . 'data-plant="' . htmlspecialchars($row['plant'], ENT_QUOTES, 'UTF-8') . '" '
                    . 'data-material="' . htmlspecialchars($row['material'], ENT_QUOTES, 'UTF-8') . '" '
                    . 'data-part="' . htmlspecialchars($row['part_name'], ENT_QUOTES, 'UTF-8') . '" '
                    . 'title="Edit"><i class="flaticon-edit-1 editIcon"></i></button>'
                    . '</div>',
            );
        }

        echo json_encode(array(
            'draw' => isset($post['draw']) ? (int) $post['draw'] : 0,
            'recordsTotal' => $this->PqcsVendorMaterialModel->countAll(),
            'recordsFiltered' => $this->PqcsVendorMaterialModel->countFiltered(isset($post['search']['value']) ? trim($post['search']['value']) : ''),
            'data' => $data,
        ));
    }

    /**
     * Shows whether the row's workflow exists, and lets the user create it when it does not,
     * so a record skipped during import or generation can still be recovered from the listing.
     */
    //@mitesh@25082026#PqcsVendorMaterialBot
    private function buildWorkflowCell($row, $status) {
        if (!empty($status['created'])) {
            return '<span class="sf-status-badge sf-status-badge--active" title="Form ID ' . (int) $status['form_id'] . '">Created</span>';
        }

        return '<button type="button" class="btn sf-workflow-create-btn pqcs-create-workflow-btn" data-id="' . (int) $row['id'] . '">'
            . 'Create Workflow</button>';
    }

    /**
     * Human readable summary of what was generated, naming the form and the module it landed in.
     *
     * @param array<int,array{form_id:int, module_id:int, module_name:string}> $createdForms
     */
    //@mitesh@25082026#PqcsVendorMaterialBot
    private function describeCreatedForms($createdForms) {
        $createdForms = (array) $createdForms;
        if (!$createdForms) {
            return '';
        }

        if (count($createdForms) === 1) {
            $form = $createdForms[0];
            return 'Form ID #' . (int) $form['form_id'] . ' created in module ' . $form['module_name'] . '.';
        }

        $formsByModule = array();
        foreach ($createdForms as $form) {
            $formsByModule[$form['module_name']][] = '#' . (int) $form['form_id'];
        }

        $parts = array();
        foreach ($formsByModule as $moduleName => $formIds) {
            $parts[] = 'Form ID ' . implode(', ', $formIds) . ' created in module ' . $moduleName;
        }

        return implode('. ', $parts) . '.';
    }

    /**
     * Creates the workflow for a single record on demand. Runs the same generation and bot call
     * used by add, edit and import.
     */
    //@mitesh@25082026#PqcsVendorMaterialBot
    public function createWorkflow() {
        $this->validateHeroItAdminAccess();
        $id = (int) $this->input->post('id');

        if (!$id) {
            echo json_encode(array('success' => false, 'message' => 'Invalid request.'));
            return;
        }

        $existing = $this->PqcsVendorMaterialModel->getById($id);
        if (!$existing) {
            echo json_encode(array('success' => false, 'message' => 'Record not found.'));
            return;
        }

        $result = $this->PqcsMasterFormModel->generateAndNotifyForIds(array($id));

        if (empty($result['created'])) {
            echo json_encode(array(
                'success' => false,
                'message' => $result['messages'][0] ?? 'Unable to create the workflow for this record.',
            ));
            return;
        }

        echo json_encode(array(
            'success' => true,
            'message' => 'Workflow created successfully. ' . $this->describeCreatedForms($result['created_forms']),
        ));
    }

    /**
     * Checks this record's own form. A different part with the same vendor and material does not count.
     */
    //@mitesh@06112026#PqcsCheckWorkflow
    public function checkWorkflow() {
        $this->validateHeroItAdminAccess();
        $record = $this->workflowRecordFromPost();
        if (!$record) {
            return;
        }

        $found = $this->PqcsMasterFormModel->findExactWorkflow($record);
        if (!empty($found['exists'])) {
            $remark = 'This form is created in module ' . $found['module_name']
                . ' (module ID ' . (int) $found['module_id'] . '). Form ID #' . (int) $found['form_id'] . '.';
            $this->PqcsVendorMaterialModel->updateRunLog((int) $record->id, $remark);
            echo json_encode(array(
                'success' => true,
                'exists' => true,
                'message' => $remark,
            ));
            return;
        }

        echo json_encode(array(
            'success' => true,
            'exists' => false,
            'message' => 'This form does not exist. Do you want to create the workflow for this record?',
        ));
    }

    /**
     * Creates the missing form after the Check action. Uses the same clone and bot call as
     * createWorkflow, and only skips when this record's own form name already exists.
     */
    //@mitesh@06112026#PqcsCheckWorkflow
    public function createCheckedWorkflow() {
        $this->validateHeroItAdminAccess();
        $record = $this->workflowRecordFromPost();
        if (!$record) {
            return;
        }

        $result = $this->PqcsMasterFormModel->generateExactAndNotifyForIds(array((int) $record->id));
        if (empty($result['created'])) {
            echo json_encode(array(
                'success' => false,
                'message' => $result['messages'][0] ?? 'Unable to create the workflow for this record.',
            ));
            return;
        }

        echo json_encode(array(
            'success' => true,
            'message' => 'Workflow created successfully. ' . $this->describeCreatedForms($result['created_forms']),
        ));
    }

    /**
     * @return object|null
     */
    private function workflowRecordFromPost() {
        $id = (int) $this->input->post('id');
        if (!$id) {
            echo json_encode(array('success' => false, 'message' => 'Invalid request.'));
            return null;
        }

        $existing = $this->PqcsVendorMaterialModel->getById($id);
        if (!$existing) {
            echo json_encode(array('success' => false, 'message' => 'Record not found.'));
            return null;
        }

        return $existing;
    }

    /**
     * Queues workflow creation for every active record that does not already have one.
     * Records are taken newest first. Each record uses the same generation path as the row action,
     * and the work runs in the existing background job worker.
     */
    //@mitesh@03112026#PqcsBulkCreateWorkflow
    public function createWorkflowsForActive() {
        $this->validateHeroItAdminAccess();

        $ids = $this->collectActiveIdsWithoutWorkflow();
        if (!$ids) {
            echo json_encode(array(
                'success' => true,
                'queued' => 0,
                'count' => 0,
                'message' => 'There are no active records waiting for a workflow.',
            ));
            return;
        }

        $queued = $this->PqcsMasterFormModel->queueOrderedWorkflowCreation($ids);
        if (!$queued) {
            echo json_encode(array(
                'success' => false,
                'queued' => 0,
                'count' => count($ids),
                'message' => 'Unable to start workflow creation. Please try again.',
            ));
            return;
        }

        echo json_encode(array(
            'success' => true,
            'queued' => $queued,
            'count' => count($ids),
            'message' => 'Workflow creation has started in the background for ' . count($ids) . ' active record(s) that do not have a workflow yet.',
        ));
    }

    /**
     * @return array<int>
     */
    private function collectActiveIdsWithoutWorkflow() {
        $rows = $this->PqcsVendorMaterialModel->getActiveRowsOrderedDesc();
        $ids = array();

        foreach (array_chunk($rows, 200) as $chunk) {
            $ids = array_merge($ids, $this->pendingWorkflowIdsFromChunk($chunk));
        }

        return $ids;
    }

    /**
     * @param array<int,array<string,mixed>> $chunk
     * @return array<int>
     */
    private function pendingWorkflowIdsFromChunk($chunk) {
        $statusMap = $this->PqcsMasterFormModel->getWorkflowStatusMap($chunk);
        $ids = array();

        foreach ($chunk as $row) {
            $rowId = (int) $row['id'];
            $status = $statusMap[$rowId] ?? null;
            if (!empty($status['created'])) {
                continue;
            }
            $ids[] = $rowId;
        }

        return $ids;
    }

    private function formatRunLogRemark($remark) {
        $remark = trim((string) $remark);
        if ($remark === '') {
            return '-';
        }

        $safe = htmlspecialchars($remark, ENT_QUOTES, 'UTF-8');
        return '<span class="pqcs-remark" title="' . $safe . '">' . $safe . '</span>';
    }

    public function store() {
        $this->validateHeroItAdminAccess();
        $id = $this->input->post('id');
        $row = $this->PqcsVendorMaterialModel->normalizeRow(
            $this->input->post('scp_vendor'),
            $this->input->post('plant'),
            $this->input->post('material'),
            $this->input->post('part_name')
        );

        if ($row['scp_vendor'] === '' || $row['plant'] === '' || $row['material'] === '' || $row['part_name'] === '') {
            echo json_encode(array('success' => false, 'message' => 'All fields are required.'));
            return;
        }

        if ($this->PqcsVendorMaterialModel->duplicateExists($row, $id ? (int) $id : null)) {
            echo json_encode(array('success' => false, 'message' => $this->vendorMaterialExistsMessage()));
            return;
        }

        if ($id) {
            $existing = $this->PqcsVendorMaterialModel->getById($id);
            if (!$existing) {
                echo json_encode(array('success' => false, 'message' => 'Record not found.'));
                return;
            }
            $this->PqcsVendorMaterialModel->updateRow((int) $id, $row);
            $formInfo = $this->generateMasterFormsForIds(array($id)); //@mitesh@25082026#PqcsVendorMaterialBot
            echo json_encode(array('success' => true, 'message' => 'Record updated successfully.' . $formInfo));
            return;
        }

        $insertedId = $this->PqcsVendorMaterialModel->insertRow($row);
        $formInfo = $this->generateMasterFormsForIds(array($insertedId)); //@mitesh@25082026#PqcsVendorMaterialBot
        echo json_encode(array('success' => true, 'message' => 'Record added successfully.' . $formInfo));
    }

    public function updateStatus() {
        $this->validateHeroItAdminAccess();
        $id = (int) $this->input->post('id');
        $status = (int) $this->input->post('status');

        if (!$id || !in_array($status, array(0, 1), true)) {
            echo json_encode(array('success' => false, 'message' => 'Invalid request.'));
            return;
        }

        $existing = $this->PqcsVendorMaterialModel->getById($id);
        if (!$existing) {
            echo json_encode(array('success' => false, 'message' => 'Record not found.'));
            return;
        }

        $this->PqcsVendorMaterialModel->updateStatus($id, $status);
        echo json_encode(array(
            'success' => true,
            'message' => $status === 1 ? 'Record activated successfully.' : 'Record deactivated successfully.',
        ));
    }

    public function downloadTemplate() {
        $this->validateHeroItAdminAccess();
        $this->exportSpreadsheet(self::IMPORT_HEADERS, array(), 'pqcs_vendor_material_template.xlsx', true);
    }

    public function exportExcel() {
        $this->validateHeroItAdminAccess();

        if (ob_get_level()) {
            ob_end_clean();
        }

        $headers = array_merge(
            self::IMPORT_HEADERS,
            array('Status', 'Created At', 'Updated At')
        );

        $filename = 'pqcs_vendor_material_export_' . date('Ymd_His') . '.csv';
        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        header('Pragma: public');

        $output = fopen('php://output', 'w');
        // UTF-8 BOM so Excel opens the CSV with correct encoding
        fwrite($output, "\xEF\xBB\xBF");
        fputcsv($output, $headers);

        $chunkSize = 5000;
        $offset = 0;

        while (true) {
            $rows = $this->PqcsVendorMaterialModel->getExportRowsChunk($offset, $chunkSize);
            if (empty($rows)) {
                break;
            }

            foreach ($rows as $row) {
                fputcsv($output, array(
                    $row['scp_vendor'],
                    $row['plant'],
                    $row['material'],
                    $row['part_name'],
                    (int) $row['status'],
                    $row['created_at'],
                    $row['updated_at'],
                ));
            }

            $offset += $chunkSize;
            unset($rows);
        }

        fclose($output);
        exit;
    }

    public function importExcel() {
        $this->validateHeroItAdminAccess();

        if (empty($_FILES['import_file']['tmp_name'])) {
            echo json_encode(array('success' => false, 'message' => 'Please select a file to import.'));
            return;
        }

        $ext = strtolower(pathinfo($_FILES['import_file']['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, array('xlsx', 'xls'), true)) {
            echo json_encode(array('success' => false, 'message' => 'Only Excel files (.xlsx, .xls) are allowed.'));
            return;
        }

        try {
            $spreadsheet = IOFactory::load($_FILES['import_file']['tmp_name']);
            $sheet = $spreadsheet->getActiveSheet();
            $highestRow = $sheet->getHighestDataRow();

            if ($highestRow < 2) {
                echo json_encode(array('success' => false, 'message' => 'The import file has no data rows.'));
                return;
            }

            $headerRow = array();
            for ($col = 1; $col <= 4; $col++) {
                $headerRow[] = trim((string) $sheet->getCellByColumnAndRow($col, 1)->getValue());
            }

            if ($headerRow !== self::IMPORT_HEADERS) {
                echo json_encode(array(
                    'success' => false,
                    'message' => 'Invalid file format. Please use the provided template with columns: ' . implode(', ', self::IMPORT_HEADERS) . '.',
                ));
                return;
            }

            $inserted = 0;
            $skipped = 0;
            $alreadyExists = 0;
            $errors = array();
            $seenInFile = array();
            $insertedIds = array(); //@mitesh@25082026#PqcsVendorMaterialBot

            for ($rowNum = 2; $rowNum <= $highestRow; $rowNum++) {
                $row = $this->PqcsVendorMaterialModel->normalizeRow(
                    $sheet->getCellByColumnAndRow(1, $rowNum)->getValue(),
                    $sheet->getCellByColumnAndRow(2, $rowNum)->getValue(),
                    $sheet->getCellByColumnAndRow(3, $rowNum)->getValue(),
                    $sheet->getCellByColumnAndRow(4, $rowNum)->getValue()
                );

                if ($row['scp_vendor'] === '' && $row['plant'] === '' && $row['material'] === '' && $row['part_name'] === '') {
                    continue;
                }

                if ($row['scp_vendor'] === '' || $row['plant'] === '' || $row['material'] === '' || $row['part_name'] === '') {
                    $errors[] = 'Row ' . $rowNum . ': all fields are required.';
                    $skipped++;
                    continue;
                }

                $rowKey = strtolower($row['scp_vendor'] . '|' . $row['material']);
                if (isset($seenInFile[$rowKey]) || $this->PqcsVendorMaterialModel->duplicateExists($row)) {
                    $errors[] = 'Row ' . $rowNum . ': ' . $this->vendorMaterialExistsMessage();
                    $alreadyExists++;
                    $seenInFile[$rowKey] = true;
                    continue;
                }
                $seenInFile[$rowKey] = true;

                $insertedIds[] = $this->PqcsVendorMaterialModel->insertRow($row);
                $inserted++;
            }

            $message = $inserted . ' record(s) imported successfully.';
            if ($alreadyExists > 0) {
                $message .= ' ' . $alreadyExists . ' record(s) are skipped as they already exist.';
            }
            if ($skipped > 0) {
                $message .= ' ' . $skipped . ' row(s) skipped.';
            }
            $message .= $this->queueMasterFormsForIds($insertedIds); //@mitesh@25082026#PqcsVendorMaterialBot

            echo json_encode(array(
                'success' => true,
                'message' => $message,
                'errors' => array_slice($errors, 0, 10),
            ));
        } catch (Exception $e) {
            echo json_encode(array('success' => false, 'message' => 'Unable to read the import file. Please verify the format.'));
        }
    }

    private function vendorMaterialExistsMessage() {
        return 'A record with the same Vendor Code and Material Name already exists.';
    }

    private function exportSpreadsheet($headers, $rows, $filename, $isTemplate) {
        if (ob_get_level()) {
            ob_end_clean();
        }

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('PQCS Vendor Material');

        foreach ($headers as $index => $header) {
            $sheet->setCellValueByColumnAndRow($index + 1, 1, $header);
        }

        $rowIndex = 2;
        foreach ($rows as $row) {
            foreach ($row as $colIndex => $value) {
                $sheet->setCellValueByColumnAndRow($colIndex + 1, $rowIndex, $value);
            }
            $rowIndex++;
        }

        if ($isTemplate) {
            $sheet->setCellValueByColumnAndRow(1, 2, '102109');
            $sheet->setCellValueByColumnAndRow(2, 2, 'HM60');
            $sheet->setCellValueByColumnAndRow(3, 2, '43300-ABG-0100');
            $sheet->setCellValueByColumnAndRow(4, 2, 'CCB ASSEMBLY');
        }

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }
}
