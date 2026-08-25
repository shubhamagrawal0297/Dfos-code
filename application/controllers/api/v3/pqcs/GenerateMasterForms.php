<?php

if ( ! defined('BASEPATH')) exit('No direct script access allowed');
//@mitesh@25082026#PqcsVendorMaterialBot

require APPPATH . '/libraries/REST_Controller.php';

/**
 * Called by the background worker for a queued pqcs_generate_master_forms job.
 * Runs in a web context so the bot receives a usable site_url().
 */
class GenerateMasterForms extends REST_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('settings/PqcsMasterFormModel');
    }

    public function run_get($jobId = null) {
        set_time_limit(0);
        ini_set('memory_limit', '-1');

        $result = $this->PqcsMasterFormModel->runQueuedJob($jobId, $this->input->get('token'));

        if (empty($result['success'])) {
            log_message('error', 'PQCS_Master_Forms: Job ' . $jobId . ' rejected - ' . $result['message']);
            $this->output
                ->set_status_header(400)
                ->set_content_type('application/json')
                ->set_output(json_encode(array('status' => false, 'message' => $result['message'])));
            return;
        }

        log_message('info', 'PQCS_Master_Forms: Job ' . $jobId . ' done - created ' . $result['created']
            . ', skipped ' . $result['skipped'] . ', failed ' . $result['failed']
            . ', bot calls ' . $result['bot_calls']);

        $this->output
            ->set_status_header(200)
            ->set_content_type('application/json')
            ->set_output(json_encode(array(
                'status' => true,
                'message' => $result['message'],
                'created' => $result['created'],
                'skipped' => $result['skipped'],
                'failed' => $result['failed'],
                'form_ids' => $result['form_ids'],
                'bot_calls' => $result['bot_calls'],
            )));
    }
}
