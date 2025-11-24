<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Queue extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        if (!is_cli()) {
            exit('Direct access not allowed');
        }
    }

    public function run()
    {
        $data = [
            'job_type' => 'manage_fvf_combined',
            'payload'  => json_encode([
                "fvf_combined_id" => 43207
            ]),
        ];

        $this->db->insert('jobs', $data);
    }
}
