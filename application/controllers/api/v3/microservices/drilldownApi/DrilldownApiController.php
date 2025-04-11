<?php
if ( ! defined('BASEPATH')) exit('No direct script access allowed');

require APPPATH . '/libraries/REST_Controller.php';

class DrilldownApiController extends REST_Controller {

    public function __construct()
    {  
        parent::__construct();
        $this->load->library('authorizationcheck');
        $this->load->model('Sitefunction');
        $techfiles = array();
    }

    //@gunjan@09112024 - get api for schedule date
    public function scheduleStartDate_get()
    { 
    	try { 
            
            //$startDate = $this->input->get("startDate");
            $plusDays = $this->input->get("days");
            
            $param_req = ['days'];
            $param_error = $this->authorizationcheck->checkRequiredParameters($param_req);
            if ($param_error):
                $this->response($param_error, 403);
            endif;

            // $decodedToken = $this->authorizationcheck->checkAuthorization();
            // if (!$decodedToken):
            //     $response = [
            //         'status' => 'invalid',
            //         'message' => SESSION_EXPIRE_MSG
            //     ];
            //     $this->response($response, 403);
            // endif;

            // $headers = $this->input->request_headers();
            // $filter_json = json_decode($headers['filter_json']);

            if (!is_numeric($plusDays) || $plusDays < 0) {
                $this->response(['status' => 'error', 'message' => 'Invalid "days" parameter. It must be a positive integer.'], 400);
                return;
            }
    
            // Current date
            $currentDate = date('Y-m-d');
            
            // Calculate schedule start date by adding the requested days
            $scheduleStartDate = date('Y-m-d', strtotime("+$plusDays days", strtotime($currentDate)));
            
            // Create an array of dates for one year starting from the schedule start date
            $dates = [];
            for ($i = 0; $i < 365; $i++) {
                $dateToAdd = date('Y-m-d', strtotime("+$i days", strtotime($scheduleStartDate)));
            
            // Check if the date is a Sunday (0 = Sunday)
            if (date('w', strtotime($dateToAdd)) == 0) {
                continue; // Skip Sundays
            }
            
            // Format the date and add it to the array
            $formattedDate = date('d M Y', strtotime($dateToAdd));
            $dates[] = ['id' => $formattedDate];
            }

            // Prepare and send the response
            // $response = [
            //     'status' => 'success',
            //     'start_date' => $dates
            // ];
            $this->response($dates, 200);
            
        }catch (Exception $e) {
            $response = [
                'status' => 'error',
                'message' => $e->getMessage()
            ];
            $this->response($response, 400);
        }
    }

       //@gunjan@09112024 - post drill down api to get one week date from schedule date
       public function scheduleEndDate_post($plusDays)
       { 
           header("Access-Control-Allow-Origin: *"); // Allow access from any domain
           header("Access-Control-Allow-Headers: Content-Type, Authorization"); // Allow specific headers
           header("Access-Control-Allow-Methods: POST, GET, OPTIONS"); // Allow specific HTTP methods
           try { 
               
               $startDate = $this->input->post("option_id");
            //   $plusDays = 7; // Static number of days to add
               
               
               // Check for required parameters
               // $param_req = ['startDate'];
               // $param_error = $this->authorizationcheck->checkRequiredParameters($param_req);
               // if ($param_error) {
               //     $this->response($param_error, 403);
               //     return;
               // }
   
               // $decodedToken = $this->authorizationcheck->checkAuthorization();
               // if (!$decodedToken):
               //     $response = [
               //         'status' => 'invalid',
               //         'message' => SESSION_EXPIRE_MSG
               //     ];
               //     $this->response($response, 403);
               // endif;
   
               // $headers = $this->input->request_headers();
               // $filter_json = json_decode($headers['filter_json']);
   
               // Convert startDate to Y-m-d format if it’s in 'd M Y' format (e.g., 17 Nov 2024)
               $formattedStartDate = date('Y-m-d', strtotime($startDate));
               
               if (!$formattedStartDate) {
                   $this->response(['status' => 'error', 'message' => 'Invalid startDate format.'], 400);
                   return;
               }
   
               // Generate dates from the start date for a specified number of days
               // $dates = [];
               // for ($i = 0; $i < $plusDays; $i++) {
               //     $dateValue = date('d M Y', strtotime("+$i days", strtotime($formattedStartDate)));
               //     $dates[] = array(
               //         "fvf_main_field_option_id" => $i + 1, // Example ID, you can change this
               //         "fvf_main_field_type" => "Date",
               //         "fvf_main_field_option_name" => $dateValue,
               //         "fvf_main_field_option_value" => $dateValue
               //     );
               // }
   
               $dates = [];
           $daysAdded = 0; // Counter to ensure we add exactly $plusDays dates excluding Sundays
           $i = 0; // Incremental day counter
           while ($daysAdded < $plusDays) {
               $dateValue = date('d M Y', strtotime("+$i days", strtotime($formattedStartDate)));
   
               // Check if the day is a Sunday (0 represents Sunday in PHP's `w` format)
               if (date('w', strtotime($dateValue)) == 0) {
                   $i++; // Skip this date and move to the next day
                   continue;
               }
   
               // Add date to array if it's not a Sunday
               $dates[] = array(
                   "fvf_main_field_option_id" => $daysAdded + 1, // Example ID, you can change this
                   "fvf_main_field_type" => "Date",
                   "fvf_main_field_option_name" => $dateValue,
                   "fvf_main_field_option_value" => $dateValue
               );
   
               $daysAdded++; // Increment only if date is added
               $i++; // Increment day counter
           }
               
               // Prepare and send the response
               $response = [
                   'status' => 'success',
                   'message' => "Generated Dates",
                   'data' => ['records' => $dates]
               ];
               
               //$this->response($dates, 200);
               $this->response($response, 200);
               // http_response_code(200); // Success response code
               // echo json_encode($response);
               // die;
       
               
           }catch (Exception $e) {
               $response = [
                   'status' => 'error',
                   'message' => $e->getMessage()
               ];
               $this->response($response, 400);
           }
       }
        

}