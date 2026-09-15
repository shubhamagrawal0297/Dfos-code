<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Worker extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();

        // ====> Make sure to change this line =>>>> $job->attempts >= 100
        if (!is_cli()) {
            exit('Direct access not allowed');
        }
        // error_reporting(-1);
        // ini_set('display_errors', 1);
    }

    public function listen()
    {
        while (true) {

            $this->db->trans_begin();

            $job = $this->db->query("
                SELECT *
                FROM jobs
                WHERE status = 'pending'
                ORDER BY id ASC
                LIMIT 1
                FOR UPDATE SKIP LOCKED
            ")->row();

            if (!$job) {
                $this->db->trans_commit();
                sleep(2);
                continue;
            }

            $this->db->where('id', $job->id)->update('jobs', [
                'status'     => 'processing',
                'attempts'   => $job->attempts + 1,
                'updated_at' => date('Y-m-d H:i:s')
            ]);

            $this->db->trans_commit();

            try {
                $success = $this->process($job);

                $update = [
                    'status'     => $success ? 'done' : 'failed',
                    'updated_at' => date('Y-m-d H:i:s')
                ];

                if (!$success) {
                    $update['attempts'] = $job->attempts + 1;
                }

                $this->db->where('id', $job->id)->update('jobs', $update);

            } catch (\Throwable $e) {

                $this->db->where('id', $job->id)->update('jobs', [
                    'status'     => 'failed',
                    'attempts'   => $job->attempts + 1,
                    'updated_at' => date('Y-m-d H:i:s')
                ]);

                log_message('error', $e->getMessage());
            }

            // Prevent memory leaks in long workers
            if (memory_get_usage(true) > 512 * 1024 * 1024) {
                exit; // Supervisor will restart
            }

            usleep(300000); // 300ms
        }
    }

    private function process($job)
    {
        $payload = json_decode($job->payload, true);

        switch ($job->job_type) {

            case 'send_email':
                return $this->processEmailJob($payload);

            case 'manage_fvf_combined':
                return $this->processApiJob($payload);

            case 'manage_fvf_schedule_combined':
                return $this->processApiJob($payload);

            //@mitesh@25082026#PqcsVendorMaterialBot
            case 'pqcs_generate_master_forms':
                return $this->processApiJob($payload);

            default:
                return false;
        }
    }

    private function processEmailJob(array $payload): bool
    {
        $argmail = (object) $payload;

        // Original logic preserved: try up to 20 times
        for ($i = 0; $i < 20; $i++) {
            if ($this->EmailModel->sendMailNew($argmail)) {
                //return true;
            }
        }

        return true;
    }

    private function processApiJob(array $payload): bool
    {
        $curl = curl_init();

        curl_setopt_array($curl, [
            CURLOPT_URL            => $payload['api_url'],
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPAUTH       => CURLAUTH_BASIC,
            // CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_TIMEOUT        => 60,
        ]);

        $result = curl_exec($curl);

        if ($result === false) {
            log_message('error', 'Supervisor Worker Payload = ' . $job->payload);
            log_message('error', 'cURL Error: ' . curl_error($curl));
        }

        curl_close($curl);

        return (bool) $result;
    }

    public function run($jobId = null)
    {
        while (true) {
            if ($jobId) {
                // Fetch specific job
                $job = $this->db->where('id', $jobId)
                    ->get('jobs')
                    ->row();

                // Stop loop if job not found
                if (!$job) {
                    echo "Job ID {$jobId} not found.\n";
                    break;
                }
            } else {
                // Fetch next pending job
                $job = $this->db->where_in('status', ['pending'])
                    ->order_by('id', 'ASC')
                    ->limit(1)
                    ->get('jobs')
                    ->row();

                if (!$job) {
                    echo "No jobs… waiting...\n";
                    sleep(3);
                    continue;
                }
            }

            // Check attempts
            if ($job->attempts >= 3) {
                echo "Job ID {$job->id} reached max attempts.\n";

                // Send email notification
                $this->sendFailedJobEmail($job);

                // Mark as failed permanently
                $this->db->where('id', $job->id)->update('jobs', [
                    'status' => 'failed',
                    'updated_at' => date("Y-m-d H:i:s"),
                ]);

                // Stop if specific job
                if ($jobId) break;

                continue; // For general loop, move to next job
            }

            //echo "Processing Job ID: " . $job->id . "\n";

            // Mark processing
            $this->db->where('id', $job->id)->update('jobs', [
                'status' => 'processing',
                'updated_at' => date("Y-m-d H:i:s"),
                'attempts' => $job->attempts + 1
            ]);

            try {
                $payload = json_decode($job->payload, true);

                //log_message("info", "Worker Payload = " . $job->payload);
                
                switch ($job->job_type) {
                    case 'send_email':
                        $argmail = (object) $payload;
                        $isSent = $this->EmailModel->sendMailNew($argmail);
                        if ($isSent) {
                            // Mark done
                            $this->db->where('id', $job->id)->update('jobs', [
                                'status' => 'done',
                                'updated_at' => date("Y-m-d H:i:s"),

                            ]);
                            //echo "Job completed\n";
                        } else {
                            $this->db->where('id', $job->id)->update('jobs', [
                                'status' => 'failed',
                                'updated_at' => date("Y-m-d H:i:s"),

                            ]);
                            //throw new Exception("Email sending failed.");
                        }
                        break;

                    case 'manage_fvf_combined':

                        $this->db->where('id', $job->id)->update('jobs', [
                            'status' => 'queued',
                            'updated_at' => date("Y-m-d H:i:s"),
                        ]);
                        
                        $auditId = $payload['audit_id'];
                        $apiUrl = $payload['api_url'];

                        $curl = curl_init();
                        curl_setopt($curl, CURLOPT_URL, $apiUrl);
                        curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
                        curl_setopt($curl, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
                        // curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);   //@gunjan@20012025 - Disable SSL verification #sslverifyfalse
                        // EXECUTE:
                        $result = curl_exec($curl);
                        $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
                        $curlErr  = curl_error($curl);
                        curl_close($curl);

                        $updateData = [
                            'updated_at' => date("Y-m-d H:i:s"),
                        ];

                        // ✅ Check for curl error OR bad HTTP response
                        if ($result === false || !empty($curlErr) || $httpCode !== 200) {
                            log_message('error', "Job ID {$job->id} API Failed | HTTP: {$httpCode} | Curl Error: {$curlErr}");
                            $updateData['status'] = 'failed';
                            $this->sendFailedJobEmail($job);
                        } else {
                            $updateData['status'] = 'done';
                        }

                        $this->db->where('id', $job->id)->update('jobs', $updateData);
                        
                        break;

                    case 'manage_fvf_schedule_combined':

                        $this->db->where('id', $job->id)->update('jobs', [
                            'status' => 'queued',
                            'updated_at' => date("Y-m-d H:i:s"),
                        ]);

                        $fvfScheduleId = $payload['fvf_schedule_id'];
                        $apiUrl = $payload['api_url'];
                        
                        $curl = curl_init();
                        curl_setopt($curl, CURLOPT_URL, $apiUrl);
                        curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
                        curl_setopt($curl, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
                        // curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);   //@gunjan@20012025 - Disable SSL verification #sslverifyfalse
                        // EXECUTE:
                        $result   = curl_exec($curl);
                        $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
                        $curlErr  = curl_error($curl);
                        curl_close($curl);

                        $updateData = [
                            'updated_at' => date("Y-m-d H:i:s"),
                        ];

                        // ✅ Check for curl error OR bad HTTP response
                        if ($result === false || !empty($curlErr) || $httpCode !== 200) {
                            log_message('error', "Job ID {$job->id} API Failed | HTTP: {$httpCode} | Curl Error: {$curlErr}");
                            $updateData['status'] = 'failed';
                        } else {
                            $updateData['status'] = 'done';
                        }

                        $this->db->where('id', $job->id)->update('jobs', $updateData);
                        
                        break;
                    //@mitesh@25082026#PqcsVendorMaterialBot
                    case 'pqcs_generate_master_forms':

                        $this->db->where('id', $job->id)->update('jobs', [
                            'status' => 'queued',
                            'updated_at' => date("Y-m-d H:i:s"),
                        ]);

                        $apiUrl = $payload['api_url'];

                        $curl = curl_init();
                        curl_setopt($curl, CURLOPT_URL, $apiUrl);
                        curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
                        curl_setopt($curl, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
                        $result   = curl_exec($curl);
                        $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
                        $curlErr  = curl_error($curl);
                        curl_close($curl);

                        $updateData = [
                            'updated_at' => date("Y-m-d H:i:s"),
                        ];

                        if ($result === false || !empty($curlErr) || $httpCode !== 200) {
                            log_message('error', "Job ID {$job->id} PQCS master form generation failed | HTTP: {$httpCode} | Curl Error: {$curlErr}");
                            $updateData['status'] = 'failed';
                        } else {
                            $updateData['status'] = 'done';
                        }

                        $this->db->where('id', $job->id)->update('jobs', $updateData);

                        break;
                    default:
                        $this->db->where('id', $job->id)->update('jobs', [
                            'status' => 'unknown',
                            'updated_at' => date("Y-m-d H:i:s"),
                        ]);
                        //throw new Exception("Unknown job type");
                }
            } catch (Exception $e) {
                // If attempts < 3, set status back to pending
                if ($job->attempts < 3) {
                    $this->db->where('id', $job->id)->update('jobs', [
                        'status' => 'pending',
                        'updated_at' => date("Y-m-d H:i:s"),
                    ]);
                    //echo "Job failed, will retry: " . $e->getMessage() . "\n";
                } else {
                    // Max attempts reached, mark failed and send email
                    $this->db->where('id', $job->id)->update('jobs', [
                        'status' => 'failed',
                        'updated_at' => date("Y-m-d H:i:s")
                    ]);
                    $this->sendFailedJobEmail($job);
                    //echo "Job failed permanently: " . $e->getMessage() . "\n";
                }
            }

            // Stop if specific job
            if ($jobId) break;

            sleep(1);
        }
    }

    /**
     * Send email when job fails permanently
     */
    private function sendFailedJobEmail($job)
    {
        $payload = json_decode($job->payload, true);
        $subject = "Job ID {$job->id} Failed For API = ".$payload['api_url'];
        $message = "Job ID {$job->id} failed after 3 attempts. Job type: {$job->job_type}. Payload: {$job->payload}";

        $argmail = [
            "email" => "mitesh.panchal@dfos.ai",
            "subject" => $subject,
            "message" => $message
        ];

        $isSent = $this->EmailModel->sendMailNew($argmail);
    }
}
