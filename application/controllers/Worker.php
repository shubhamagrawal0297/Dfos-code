<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Worker extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        if (!is_cli()) {
            exit('Direct access not allowed');
        }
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

            echo "Processing Job ID: " . $job->id . "\n";

            // Mark processing
            $this->db->where('id', $job->id)->update('jobs', [
                'status' => 'processing',
                'updated_at' => date("Y-m-d H:i:s"),
                'attempts' => $job->attempts + 1
            ]);

            try {
                $payload = json_decode($job->payload, true);

                switch ($job->job_type) {
                    case 'send_email':
                        $argmail = (object) $payload;

                        for($i=0; $i<=20; $i++)
                        {
                            $isSent = $this->EmailModel->sendMailNew($argmail);
                        }
                        if ($isSent) {
                            // Mark done
                            $this->db->where('id', $job->id)->update('jobs', [
                                'status' => 'done',
                                'updated_at' => date("Y-m-d H:i:s"),

                            ]);
                            echo "Job completed\n";
                        } else {
                            throw new Exception("Email sending failed.");
                        }
                        break;
                    case 'manage_fvf_combined' :
                        $auditId = $payload['audit_id'];
                        $url = site_url()."api/v3/queue-job-worker/$auditId";
                        $curl = curl_init();
                        curl_setopt($curl, CURLOPT_URL, $url);
                        curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
                        curl_setopt($curl, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
                        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);   //@gunjan@20012025 - Disable SSL verification #sslverifyfalse
                        // EXECUTE:
                        $result = curl_exec($curl);
                        log_message("info",$result);
                        break;
                    default:
                        throw new Exception("Unknown job type");
                }

            } catch (Exception $e) {
                // If attempts < 3, set status back to pending
                if ($job->attempts < 3) {
                    $this->db->where('id', $job->id)->update('jobs', [
                        'status' => 'pending',
                        'updated_at' => date("Y-m-d H:i:s"),
                    ]);
                    echo "Job failed, will retry: " . $e->getMessage() . "\n";
                } else {
                    // Max attempts reached, mark failed and send email
                    $this->db->where('id', $job->id)->update('jobs', [
                        'status' => 'failed',
                        'updated_at' => date("Y-m-d H:i:s")
                    ]);
                    $this->sendFailedJobEmail($job);
                    echo "Job failed permanently: " . $e->getMessage() . "\n";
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
        $subject = "Job ID {$job->id} Failed";
        $message = "Job ID {$job->id} failed after 3 attempts. Job type: {$job->job_type}. Payload: {$job->payload}";
        
        $argmail = [
            "email"=>"mitesh.panchal@dfos.ai",
            "subject"=>$subject,
            "message"=>$message
        ];

        $isSent = $this->EmailModel->sendMailNew($argmail);
    }

}
