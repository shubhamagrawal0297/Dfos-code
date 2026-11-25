<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class DataApiController extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Sitefunction');
        $this->load->model('SitefunctionIot');
        $this->load->model('ImageUpload');
        $this->load->helper('directory');
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])) {
            redirect("login", 'refresh');
            die();
        } else {
            $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
            $this->company_id = $this->session->userdata('company_data')['company_id'];
            //$this->module_id = $this->session->userdata("is_user_logged_in")['module_id'];
            //$this->plant_id = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
            $this->user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
            $this->token = $this->session->userdata("is_user_logged_in")['token'];
        }
    }

    // @bhavesh@18092025 - Data API
    public function dataAPI()
    {
        $canAccessThis = true;
        if($this->user_role != 2)
        {
            $canAccessThis = false;
            $specialAccess = $this->UrlAccessModel->canAccessDataAPI($this->user_id);
            if($specialAccess && isset($specialAccess->can_access_data_api) && $specialAccess->can_access_data_api == 1)
            {
                $canAccessThis = true;
            }

        }
        
        if(!$canAccessThis)
        {
            show_error('Access Forbidden', 403);
            exit;
        }

        $userRole = $this->user_role;
        $this->UrlAccessModel->canAcessSettings($userRole); //@bhavesh@16012026#brokenaccesscontrol
        $editFile = $this->input->get("file");

        $data['list'] = $this->db->query('select * from dataAPi where deleted_at IS NULL AND (company_id IS NULL OR company_id = '.$this->company_id.') order by id desc')->result();
        // $data['list'] = $this->Sitefunction->fetchData(
        //     "dataApi",
        //     [
        //         "deleted_at" => NULL
        //     ],'', 'created_at', 'DESC'
        // );

         // If editing, load existing data
 
        if($editFile && $editFile != ''){ 
            // Load the file content for editing
            $save_path = FCPATH . "uploads/apis/"; // Ensure this directory exists and is writable
            $file_path = $save_path . $editFile;
            if (!file_exists($file_path)) {
                die("File not found: " . $file_path . " Error: " . print_r(error_get_last(), true));
            }
            $fileContent = file_get_contents($file_path);
            $queryCode = $this->extractQuery($fileContent);
            $userQuery = ''; // Initialize user query variable
            if ($queryCode) {
                foreach ($queryCode as $query) {
                    $updatedQuery = preg_replace(
                                    '/\$current_values\[\'([a-zA-Z0-9_]+)\'\]/',    // Pattern to match 
                                    '$$1',
                                    $query
                                );
                    $userQuery .= '<!-- Write your query here -->' . PHP_EOL . $updatedQuery . PHP_EOL . '<!-- End your query -->' . PHP_EOL;
                }
            }
            
            // If no query found, set a default message
            $additionalCode = $this->extractAdditionalCode($fileContent);
            $userFormCode = $this->extractUserFormCode($fileContent);
            $fileParts = explode('.', $editFile);
            $className = ucfirst($fileParts[0]);
            $fetchData = $this->Sitefunction->fetchDataSingleRow(
                            "dataApi",
                            ["name" => $className]
                        );
            $editData = (object) array(
                "api_name"     => $editFile,
                "bot_url"      => $fetchData->bot_url ?? '',
                "request_type" => $fetchData->method ?? '',
                "parameters"   => $fetchData->parameters ?? '[]',
                "description"  => $fetchData->description ?? '',
                "code"         => ( !in_array($fetchData->method, array('GET')) ? PHP_EOL .'<!-- Write form data -->' . PHP_EOL . $userFormCode . PHP_EOL . '<!-- End form data -->' : '') . PHP_EOL . $userQuery . (in_array($fetchData->method, array('VALIDATION','QR')) ? PHP_EOL .'<!-- Write your condition here -->' . PHP_EOL . $additionalCode . PHP_EOL . '<!-- End your condition -->' . PHP_EOL : "" )
            ); 
        }
        //echo '<pre>';print_r($editData);die;
        $this->load->view("module/module_new/data_api", ["edit_data" => $editData ?? '', 'list' => $data['list'] ]);
    }

    // Remove comment lines and block comments from code.
    public function removeCommentLines($content)
    {
        // Remove /* ... */ block comments (multiline safe)
        $content = preg_replace('/\/\*.*?\*\//s', '', $content);

        // Remove <!-- ... --> block comments (multiline safe)
        $content = preg_replace('/<!--.*?-->/s', '', $content);

        // Remove whole lines with // comments
        $content = preg_replace('/^\s*\/\/.*$/m', '', $content);

        // Remove whole lines with # comments
        $content = preg_replace('/^\s*#.*$/m', '', $content);

        // Clean up blank lines
        $content = preg_replace("/\n{2,}/", "\n", $content);

        return trim($content);
    }

    // Extract the SQL query from the provided code content.
    function extractQuery($content)
    {
        if (preg_match_all('/\$query\d*\s*=\s*"(.*?)";/s', $content, $matches)) {
            $snippets = array_map('trim', $matches[1]);
            return $snippets;
        }
        return '';
    }

    // Extract the condition from the provided code content.
    function extractAdditionalCode($content)
    {
        if (preg_match('/\/\/\s*User original code begin(.*?)\/\/\s*User original code end/s', $content, $matches)) {
            // Remove /* at the beginning if it exists
            $code = preg_replace('/^\s*\/\*\s*/', '', $matches[1]);
            
            // Remove */ at the end if it exists  
            $code = preg_replace('/\s*\*\/\s*$/', '', $code);
            
            // Remove any standalone /* and */ in the middle
            $code = str_replace(['/*', '*/'], '', $code);
            
            return trim($code);
        }
        
        if (preg_match('/\/\/\s*Write your condition here(.*?)\/\/\s*End your condition/s', $content, $matches)) {
            //return trim($matches[1]);

            // Pattern that matches any combination of these statements
            $pattern = '/(?:\s*http_response_code\([^)]*\);|\s*header\([^)]*\);|\s*echo\s+json_encode\([^;]*\);|\s*(?:die|exit);)+/';
            $cleanCode = preg_replace($pattern, '', $matches[1]);

            return trim($cleanCode);
        }
        return '';
    }

    function replaceQueryParameters($query, $formDataJson) {
        // Extract variable names from form data
        $userJson = json_decode($formDataJson, true);
        $variables = [];
        
        foreach ($userJson as $obj) {
            foreach ($obj as $key => $fieldId) {
                // Skip sum variables
                if(strpos($key, 'sum') === 0 ){ // starts with sum
                    continue; // Skip to next iteration
                }
                $variables[] = $key;
            }
        }
        
        // Replace variable references in query
        if(empty($variables)) {
            return $query; // No variables to replace
        }
        
        foreach ($variables as $var) {
            // Use regex with word boundary to avoid partial matches
            $query = preg_replace('/\$' . preg_quote($var, '/') . '\b/', '$current_values[\'' . $var . '\']', $query);
        }
        
        return $query;
    }

    private function processConditionsForRepeatedQuestions($conditionCode, $formDataJson, $querySections) {
        // Extract variable names from form data
        $userJson = json_decode($formDataJson, true);
        $variables = [];
        
        foreach ($userJson as $obj) {
            foreach ($obj as $key => $fieldId) {
                // Skip sum variables
                if(strpos($key, 'sum') === 0 ){ // starts with sum
                    continue; // Skip to next iteration
                }
                $variables[] = $key;
            }
        }
        
        // Build dynamic wrapper code
        $wrapperCode = '
            // Initialize validation variables
            $allConditionsPassed = true;
            $errorMessages = [];

            // Group all array data by repeat_id
            $grouped_data = [];
            $repeat_ids = [];
            $previous_values = []; // Store values from previous repetitions

            // Collect all repeat_ids from array variables
            ';

        // Add code to collect repeat_ids from all array variables
        foreach ($variables as $var) {
            $wrapperCode .= "if(isset(\${$var}) && is_array(\${$var})) {\n";
            $wrapperCode .= "    foreach(\${$var} as \$data) {\n";
            $wrapperCode .= "        \$repeat_id = \$data['repeat_id'];\n";
            $wrapperCode .= "        \$section_id = \$data['section_id'];\n";
            $wrapperCode .= "        // Group data by repeat_id and section id\n";
            $wrapperCode .= "        \$combined_key = \$section_id . '_' . \$repeat_id;\n";
            $wrapperCode .= "        if(!in_array(\$combined_key, \$repeat_ids)) {\n";
            $wrapperCode .= "            \$repeat_ids[] = \$combined_key;\n";
            $wrapperCode .= "        }\n";
            $wrapperCode .= "    }\n";
            $wrapperCode .= "}\n";
        }

        $wrapperCode .= '
            // Process each repeat_id
            foreach($repeat_ids as $repeat_id) {
                $current_values = [];
                $message = "";
                
                // Get current values for this repeat_id
                ';
                
                // Add code to get current values for each variable
                foreach ($variables as $var) {
                    $wrapperCode .= "// For variable \${$var}\n";
                    $wrapperCode .= "if(isset(\${$var}) && is_array(\${$var})) {\n";
                    $wrapperCode .= "    \$found = false;\n";
                    $wrapperCode .= "    foreach(\${$var} as \$data) {\n";
                    $wrapperCode .= "       \$compare_id = \$data['section_id'] . '_' . \$data['repeat_id'];\n";
                    $wrapperCode .= "        if(\$compare_id == \$repeat_id) {\n";
                    $wrapperCode .= "            \$current_values['{$var}'] = \$data['answer'];\n";
                    $wrapperCode .= "            \$previous_values['{$var}'] = \$data['answer']; // Update previous value\n";
                    $wrapperCode .= "            \$found = true;\n";
                    $wrapperCode .= "            break;\n";
                    $wrapperCode .= "        }\n";
                    $wrapperCode .= "    }\n";
                    $wrapperCode .= "    // If not found in current repeat, use previous value if available\n";
                    $wrapperCode .= "    if (!\$found && isset(\$previous_values['{$var}'])) {\n";
                    $wrapperCode .= "        \$current_values['{$var}'] = \$previous_values['{$var}'];\n";
                    $wrapperCode .= "    }\n";
                    $wrapperCode .= "} else {\n";
                    $wrapperCode .= "    \$current_values['{$var}'] = \${$var};\n";
                    $wrapperCode .= "    \$previous_values['{$var}'] = \${$var};\n";
                    $wrapperCode .= "}\n";
                }
                
                // Replace variable references in condition code
                $processedCondition = $conditionCode;
                // Sort variables by length (longest first) to avoid partial replacements
                usort($variables, function($a, $b) {
                    return strlen($b) - strlen($a);
                });
                
                foreach ($variables as $var) {
                    // Use regex with word boundary to avoid partial matches
                    $processedCondition = preg_replace('/\$' . preg_quote($var, '/') . '\b/', '$current_values[\'' . $var . '\']', $processedCondition);
                }
                
                $wrapperCode .= '
                // include query execution code
                ' . $querySections . '

                // Apply conditions for this repetition
                ' . $processedCondition . '
                
                // If any condition failed for this repetition, collect the error
                if($message !== "") {
                    $errorMessages[] = $message; //$message . " (Repetition: " . $repeat_id . ")";
                    $allConditionsPassed = false;
                }
            }

            // If any repetition failed validation, return all errors
            if(!$allConditionsPassed) {
                $combinedMessage = $errorMessages[0]; //implode("; ", $errorMessages);
                http_response_code(400); 
                header("Content-Type: application/json"); 
                echo json_encode(["status" => "error", "message" => $combinedMessage]);    
                die;
            }
        ';

        return $wrapperCode;
    }

    // Extract the user form data from the provided code content.
    function extractUserFormCode($content)
    {
        if (preg_match('/\/\/\s*Write form data(.*?)\/\/\s*End form data/s', $content, $matches)) {
            if ($matches[1]) {
                if (preg_match("/\\\$userJson\s*=\s*json_decode\s*\(\s*([\"'])(.*?)\\1\s*\)\s*;/s", $matches[1], $jsonCode)) {
                    return trim($jsonCode[2]);
                }
            }
        }
        return '';
    }

    //This method will save the API code to a file wrapped in a boilerplate template
    public function DataAPIStore()
    {
        $canAccessThis = true;
        if($this->user_role != 2)
        {
            $canAccessThis = false;
            $specialAccess = $this->UrlAccessModel->canAccessDataAPI($this->user_id);
            if($specialAccess && isset($specialAccess->can_access_data_api) && $specialAccess->can_access_data_api == 1)
            {
                $canAccessThis = true;
            }

        }
        
        if(!$canAccessThis)
        {
            show_error('Access Forbidden', 403);
            exit;
        }

        $userRole = $this->user_role;
        $this->UrlAccessModel->canAcessSettings($userRole); //@bhavesh@16012026#brokenaccesscontrol
        // Retrieve form data

        // Redirect to appropriate page
        $url_redirect = 'admin/data_api_builder';
        
        $api_name         = $this->input->post("api_url");
        $botUrl           = $this->input->post("bot_url");
        $api_description  = $this->input->post("api_description");
        $code             = $this->input->post("code");
        $edit_file        = $this->input->post("edit_file");
        $requested_method = $this->input->post("request_type") ?? 'GET';
        
         // Validate request method        
        if(!in_array($requested_method, ['GET', 'POST', 'PUT', 'VALIDATION', 'INSERT', 'DELETE', 'QR'])) {
            die("Invalid request type specified.");
        }

        // Process arguments
        // for arguments and their values - currently not in use
        /*
        $key   = $this->input->post("argument_key");
        $value = $this->input->post("argument_value");
        echo '<pre>';print_r($key);die;
        Process arguments
        $arguments = [];
        if (is_array($key) && is_array($value)) {
            foreach ($key as $index => $k) {
                $v = $value[$index] ?? '';
                if (!empty(trim($k))) {
                    $arguments[trim($k)] = trim($v);
                }
            }
        }
        $argument_key = json_encode(array_keys($arguments));
        $argument_value = json_encode(array_values($arguments));
        Replace argument placeholders in code
        foreach ($arguments as $key => $value) {
            $code = str_replace('{$'.$key.'}', $this->db->escape($value), $code);
        }*/
        
        // Ensure PHP tag exists
        if (strpos(trim($code), '<?php') !== 0) {
            $code = "<?php\n" . $code;
        }
        
        $api_name = ucfirst(str_replace(' ', '_', $api_name)); // Replace spaces with underscores
        if (strpos($api_name, '.') !== false) {
            // Split into name and extension
            $parts = explode('.', $api_name);
            $extension = array_pop($parts); // Get the last part as extension
            $name = implode('_', $parts);   // Rejoin the rest as filename
            
            $api_name = $name . '_' . date('Ymd_His') . '.php'; // Append timestamp to ensure uniqueness
        } else {
            // No extension found, append default extension
            $api_name = $api_name . '_' . date('Ymd_His') . '.php'; // Append timestamp to ensure uniqueness
        }

        if($edit_file && $edit_file != ''){
            $api_name = $edit_file; // Use existing file name for edits
        }

        // Extract name and extension for class name validation
        $fileParts = explode('.', $api_name);
        $className = ucfirst($fileParts[0]); // Class name should match file name without extension.

        // Replace placeholder with actual user code
        $code = trim(str_replace('<?php', '', $code)); // Remove any existing PHP tags from user code
        $modifiedCode = "";     // Initialize modified code variable for condition handling
        $formData = "";
        $querySections = '';
        $debugStatus = '';
        $dbConnction = "
                \$this->db = \$this->ci->load->database('readonly', TRUE);
            ";
        $botTrigger = "";   //Trigger bot for INSERT method, when url is presented
        
        // Extract user code
        if (preg_match('/<!--\s*Write form data\s*-->(.*?)<!--\s*End form data\s*-->/s', $code, $matches)) {
            $formData = trim(stripslashes($matches[1]));
        }

        if (in_array($requested_method, array('QR', 'VALIDATION') )) {
            // Extract Query
            if (preg_match_all('/<!--\s*Write your query here\s*-->(.*?)<!--\s*End your query\s*-->/s', $code, $matches)) {
                //$query = trim($matches[1]);
                // $matches[1] will contain all snippets
                $snippets = array_map('trim', $matches[1]);
                $query = $snippets ?? '';
            }

            // If no query found, set a default message
            // if (!$query || $query == '') {
            //     die("No query found in the provided code for VALIDATION method.");
            // }
            
            // set code to just the query for wrapping in template
            $i = 1;
            if (!empty($snippets) && is_array($snippets)) {
                foreach ($snippets as $snippet) {
                    if (empty($snippet)) {
                        continue;
                    }

                    // Build query execution sections
                    if (in_array($requested_method, array('VALIDATION') )) {
                        $snippet = $this->replaceQueryParameters($snippet, $formData);
                    }
                    $qrQueryResult = "";
                    if (in_array($requested_method, array('QR') )) {
                        $queryFind = array_unique(preg_match_all('/data_model_\d+/i', $snippet, $qmatches) ? $qmatches[0] : []);
                        if(!empty($queryFind)) {
                            // Else if conditon to return data for this query
                            $qrQueryResult = "
                            if(\$method == 'QR'){
                                \$data = \$data{$i};
                            }
                                            ";
                        }
                    }

                    //$code = $snippet; // Use the last snippet found
                    $querySections .= "
                        \$query{$i} = \"{$snippet}\";
                        \$trimmedQuery = ltrim(\$query{$i});

                        \$queryResult{$i} = \$this->db->query(\$query{$i});
                        // Check for database errors
                        if (!\$queryResult{$i}) {
                            http_response_code(500);
                            header('Content-Type: application/json');
                            echo json_encode([
                                'status' => 'error',
                                'message' => 'Database Error',
                                'error' => \$this->db->error(),
                                'data' => ['records' => []]
                            ]);
                            die;
                        }

                        \$data{$i} = \$queryResult{$i}->result_array();
                        //log_message('debug', 'Validation_api Query Result: Data' . $i . ' ' . print_r(\$data{$i}, true));
                        if(empty(\$data{$i})) {
                            if (\$method == 'VALIDATION') {
                                // Get field names
                                \$fields = \$queryResult{$i}->field_data();
                                foreach (\$fields as \$field) {
                                    \$fname = \$field->name;
                                    \$\$fname = (string)0; // Initialize variables to null
                                    //log_message('debug', 'Validation_api Query Result: FieldName' . $i . ' ' .  \$fname  . ' ' . \$\$fname);
                                }
                            }
                            else {
                                http_response_code(404);
                                header('Content-Type: application/json');
                                echo json_encode([
                                    'status' => 'error',
                                    'message' => 'No Data Found From Query..',
                                    'data' => ['records' => []]
                                ]);
                                die;
                            }
                        }

                        // Get all field names and values dynamically
                        \$queryVal{$i} = '';
                        //log_message('debug', 'Validation_api Query Result: Data' . $i . ' ' . print_r(\$data{$i}[0], true));
                        if (!empty(\$data{$i}[0])){
                            foreach (\$data{$i}[0] as \$fieldName => \$fieldValue) {
                                \$queryVal{$i} = \$fieldValue;
                                //log_message('debug', 'Validation_api Query Result: QueryVariable' . $i . ' ' . print_r(\$fieldName, true));
                                \$\$fieldName = \$fieldValue;
                                //log_message('debug', 'Validation_api Query Result: QueryVal' . $i . ' ' . print_r(\$queryVal{$i}, true));
                            }
                        }

                        {$qrQueryResult} 
                    ";
                    $i++;
                }
            }

            // Extract Condition
            if (preg_match_all('/<!--\s*Write your condition here\s*-->(.*?)<!--\s*End your condition\s*-->/s', $code, $matches)) {
                $condition = $matches[1];
                //echo '<pre>';print_r($condition);die;
                /*foreach ($condition as $cond) {
                    // Pattern to match if conditions
                    $pattern = '/if\s*\([^{]*\)\s*\{[^}]*\}/';
                    if (preg_match($pattern, $cond)) {
                        // Add JSON response inside the if block
                        $modifiedCode .= preg_replace(
                            '/(if\s*\([^{]*\)\s*\{)([^}]*)(\})/',
                            '$1$2 http_response_code(400); header("Content-Type: application/json"); echo json_encode(["status" => "error", "message" => $message]);    die;  $3',
                            $cond
                        ) . "\n";
                    }
                }*/

                // Repeat question processing
                $modifiedCode = '';
                
                foreach ($condition as $conditionBlock) {
                    // Clean up the condition block
                    $conditionBlock = trim($conditionBlock);
                    
                    // Process the condition for repeated questions
                    if (in_array($requested_method, array('VALIDATION') )) {
                        $processedCondition = $this->processConditionsForRepeatedQuestions($conditionBlock, $formData, $querySections);
                    } else {
                        $processedCondition = $conditionBlock;
                    }
                    $modifiedCode .= $processedCondition . "\n";
                }
                
            }
        }
        //echo '<pre>';print_r($querySections);die;
        if ($requested_method == 'POST') {
            // Remove the entire form data section including comments
            $pattern = '/<!--\s*Write form data\s*-->.*?<!--\s*End form data\s*-->/s';
            $code = preg_replace($pattern, '', $code);
        }

        // Clean up the code by removing comments
        $code = $this->removeCommentLines(!in_array($requested_method, array('VALIDATION', 'INSERT')) ? $code : '');

        $qrStringAppend = "";   // Initialize QR string append code
        if (in_array($requested_method, array('QR'))) {
            // Extract table names from the code for QR method
            $tables = array_unique(preg_match_all('/data_model_\d+/i', $code, $matches) ? $matches[0] : []);
            if (empty($tables)) {
                $this->session->set_flashdata('error', "No valid data model table found in the query for QR method.");
                if($edit_file && $edit_file != ''){
                    $url_redirect = $url_redirect.'?file='.$edit_file; // Use existing file name for edits
                }
                redirect($url_redirect);
            }
            // Validate each table
            foreach ($tables as $table) {
                // Check whether table exists
                if (!$this->db->table_exists($table)) {
                    $this->session->set_flashdata('error', "Specified table does not exist: " . $table);
                    if($edit_file && $edit_file != ''){
                        $url_redirect = $url_redirect.'?file='.$edit_file; // Use existing file name for edits
                    }
                    redirect($url_redirect);
                }
            }
            // Extract id from table name
            $tableFetch = $tables[0]; // Use the first table found
            // Extract numeric part from table name
            preg_match('/\d+/', $tableFetch, $matches);
            $data_model_id = $matches[0]; // 9
            $dataModel = $this->SitefunctionIot->get_data_by_id("data_model","data_model_id",$data_model_id,"*",array("deleted_at"=>"0000-00-00 00:00:00"),"","","","row");
            if(!$dataModel){
                $this->session->set_flashdata('error', "Data model not found for the specified table: " . $tableFetch);
                if($edit_file && $edit_file != ''){
                    $url_redirect = $url_redirect.'?file='.$edit_file; // Use existing file name for edits
                }
                redirect($url_redirect);
            }
            
            $qrStringAppend = "
            // Check whether table exists
            if (!\$this->db->table_exists(\"{$tableFetch}\")) {
                http_response_code(500);
                header('Content-Type: application/json');
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Specified table does not exist: ' . \"{$tableName}\",
                    'data' => ['records' => []]
                ]);
                die;
            }

            // Find the QR string columns for the data model from data_model_tags table
            \$queryColumns = \$this->db->select('data_tag_column')
                                ->from('data_model_tags')
                                ->where('data_model_id', \"{$data_model_id}\")
                                ->where('qr_string', 1)
                                ->where('deleted_at', '0000-00-00 00:00:00')
                                ->order_by('CASE WHEN (order_sequence = 0 OR order_sequence IS NULL) THEN data_tag_id ELSE order_sequence END', 'ASC');
            \$columns_result = \$queryColumns->get()->result_array();
            if(empty(\$columns_result)){
                http_response_code(404);
                header('Content-Type: application/json');
                echo json_encode([
                    'status' => 'error',
                    'message' => 'No string columns found for QR code generation..',
                    'data' => ['records' => []]
                ]);
                die;
            }

            \$part = explode('/',\$jsonFormData);   // Get parts from form data

            // Now for each string columns create a column name variable
            foreach (\$columns_result as \$key => \$col) {
                \$newKey = 'qr'.(\$key + 1);
                // \${\$col['data_tag_column']} = \$part[\$key] ?? ''; // Initialize variable for each column
                \$\$newKey = \$part[\$key] ?? '';    // For building QR string
            }

            ";
        }

        // If not validation api, wrap the query execution and response handling
        if (in_array($requested_method, array('POST','GET'))) {
            $querySections = "
            \$query = \"{$code}\";
            \$trimmedQuery = ltrim(\$query);
            if(\$method == 'POST') {
                \$query = \$this->sqlVariableProcessor(\$trimmedQuery);
            }
            \$queryResult = \$this->db->query(\$query);
            
            // Check for database errors
            if (!\$queryResult) {
                http_response_code(500);
                header('Content-Type: application/json');
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Database Error',
                    'error' => \$this->db->error(),
                    'data' => ['records' => []]
                ]);
                die;
            }

            \$data = \$queryResult->result_array();
            if(empty(\$data)){
                http_response_code(404);
                header('Content-Type: application/json');
                echo json_encode([
                    'status' => 'error',
                    'message' => 'No Data Found..',
                    'data' => ['records' => []]
                ]);
                die;
            }   
            ";
        }

        if(in_array($requested_method, array('INSERT'))) {
            // For INSERT method, the code is directly the query
            $tableFetch = $this->input->post("table_name");
            $tableName = $tableFetch[0] ?? '';
            // Validate table name
            if(empty($tableName) || !preg_match('/^[a-zA-Z0-9_]+$/', $tableName)) {
                $this->session->set_flashdata('error', "Invalid table name specified for INSERT method.");
                if($edit_file && $edit_file != ''){
                    $url_redirect = $url_redirect.'?file='.$edit_file; // Use existing file name for edits
                }
                redirect($url_redirect);
            }

            $dataModel = $this->SitefunctionIot->get_data_by_id("data_model","data_model_table_name",$tableName,"*",array("deleted_at"=>"0000-00-00 00:00:00"),"","","","row");
            if(!$dataModel){
                $this->session->set_flashdata('error', "Data model not found for the specified table: " . $tableName);
                if($edit_file && $edit_file != ''){
                    $url_redirect = $url_redirect.'?file='.$edit_file; // Use existing file name for edits
                }
                redirect($url_redirect);
            }

            // Check whether table exists
            if (!$this->db->table_exists($tableName)) {
                $this->session->set_flashdata('error', "Specified table does not exist: " . $tableName);
                if($edit_file && $edit_file != ''){
                    $url_redirect = $url_redirect.'?file='.$edit_file; // Use existing file name for edits
                }
                redirect($url_redirect);
            }

            $dbConnction = "
                \$this->db = \$this->ci->load->database('postApiUser', TRUE);
            ";
            $debugStatus = "
                \$this->db->db_debug = FALSE;
            ";
            $siteUrl = site_url(); // Get site URL for potential use in the query sections
            $querySections = " 
                \$tableName = \"{$tableName}\";

                // Check whether table exists
                if (!\$this->db->table_exists(\$tableName)) {
                    http_response_code(500);
                    header('Content-Type: application/json');
                    echo json_encode([
                        'status' => 'error',
                        'message' => 'Specified table does not exist: ' . \$tableName,
                        'data' => ['records' => []]
                    ]);
                    die;
                }

                // Get columns of the table
                \$allowed_columns = \$this->db->list_fields(\$tableName);

                // Prepare data array from form data
                \$data_array = json_decode(\$jsonFormData, true);

                // Prepare the POST data with conf wrapper
                \$postData = [
                    'conf' => array('audit_id' => (isset(\$audit_id) && \$audit_id) ? \$audit_id : 0, 'form_id' => (isset(\$form_id) && \$form_id) ? \$form_id : 0, 'url' => \"{$siteUrl}\" , 'nc_id' => (isset(\$nc_id) && \$nc_id) ? \$nc_id : 0, 'data' => \$data_array)
                ];

                // Convert to JSON
                \$postJsonData = json_encode(\$postData);

                \$referenceID = \$this->SitefunctionIot->get_data_by_id(\$tableName,'reference_audit_id','EX_','reference_audit_id',array('deleted_at'=>'0000-00-00 00:00:00'),'id','DESC','1','row',true);
                
                if(\$referenceID && !empty(\$referenceID->reference_audit_id)){
                    \$ref = explode('_',\$referenceID->reference_audit_id);
                    \$reference_audit_id = 'EX_'.intval(\$ref[1]+1);
                }else{
                    \$reference_audit_id = 'EX_1';
                }
                
                // Filter data to include only allowed columns
                \$filtered_data = [];
                foreach (\$data_array as \$record) {
                    // include created_at, updated_at, deleted_at fields in \$record
                    \$record['created_at'] = date(\"Y-m-d H:i:s\");
                    \$record['updated_at'] = date(\"Y-m-d H:i:s\");
                    \$record['deleted_at'] = \"0000-00-00 00:00:00\";
                    \$record['reference_audit_id'] = \$reference_audit_id;
                    \$filtered_record = array_intersect_key(\$record, array_flip(\$allowed_columns));
                    
                    // Then add missing columns with NULL
                    //\$missing_columns = array_diff(\$allowed_columns, array_keys(\$filtered_record));
                    // foreach (\$missing_columns as \$column) {
                    //     \$filtered_record[\$column] = ''; // or NULL based on your requirement
                    // }

                    if (!empty(\$filtered_record)) {
                        \$filtered_data[] = \$filtered_record;
                    }
                }
                // Now you can use \$filtered_data for your insert operation
                //echo '<pre>';print_r(\$filtered_data);die;
                if (empty(\$filtered_data)) {
                    http_response_code(404);
                    header('Content-Type: application/json');
                    echo json_encode([
                        'status' => 'error',
                        'message' => 'No valid data to insert...',
                        'data' => ['records' => []]
                    ]);
                    die;
                }
                
                try {
                    \$queryResult = \$this->db->insert_batch(\$tableName, \$filtered_data);
                    \$dbError = \$this->db->error();
                    if (!empty(\$dbError['code'])) {
                        http_response_code(500);
                        header('Content-Type: application/json');
                        echo json_encode([
                            'status' => 'error',
                            'message' => 'Some column are missing or invalid',
                            'error' => \$dbError,
                            'data' => ['records' => []]
                        ]);
                        die;
                    }
                    
                    if (\$queryResult === false) {
                        http_response_code(500);
                        header('Content-Type: application/json');
                        echo json_encode([
                            'status' => 'error',
                            'message' => 'Insert failed: ' . print_r(\$dbError, true),
                            'error' => \$dbError,
                            'data' => ['records' => []]
                        ]);
                        die;
                    }
                    \$result = ['status' => 'success', 'message' => 'Successfully inserted!', 'data' => ['records' => \$queryResult ]];
                    
                } catch (Exception \$e) {
                    http_response_code(500);
                    header('Content-Type: application/json');
                    echo json_encode([
                        'status' => 'error',
                        'message' => 'Insert failed: ' . \$e->getMessage(),
                        'error' => \$e->getMessage(),
                        'data' => ['records' => []]
                    ]);
                    die;
                }
            ";

            // Trigger bot if bot URL is provided. Credentials are read when the API runs.
            if(!empty($botUrl)) {
                $botTrigger = "
                    \$this->ci->load->library('integrations');
                    \$botEngineCreds = \$this->ci->integrations->botEngine();
                    \$apiUser = (isset(\$botEngineCreds['username']) && is_string(\$botEngineCreds['username'])) ? \$botEngineCreds['username'] : '';
                    \$apiPass = (isset(\$botEngineCreds['password']) && is_string(\$botEngineCreds['password'])) ? \$botEngineCreds['password'] : '';

                    if (\$apiUser === '' || \$apiPass === '') {
                        log_message('error', 'Bot engine credentials are not configured.');
                        http_response_code(500);
                        header('Content-Type: application/json');
                        echo json_encode([
                            'status' => 'error',
                            'message' => 'Failed to trigger bot: bot engine credentials are not configured.',
                            'error' => 'Bot engine credentials are not configured.',
                            'data' => ['records' => []]
                        ]);
                        die;
                    }

                    \$ch = curl_init('{$botUrl}');
                    curl_setopt(\$ch, CURLOPT_RETURNTRANSFER, true);
                    curl_setopt(\$ch, CURLOPT_ENCODING, '');
                    curl_setopt(\$ch, CURLOPT_MAXREDIRS, 10);
                    curl_setopt(\$ch, CURLOPT_TIMEOUT, 0);
                    curl_setopt(\$ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
                    curl_setopt(\$ch, CURLOPT_USERPWD, \"\$apiUser:\$apiPass\");
                    curl_setopt(\$ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
                    curl_setopt(\$ch, CURLOPT_SSL_VERIFYPEER, dfos_curl_ssl_verify_peer());

                    // Set POST method and POST fields
                    curl_setopt(\$ch, CURLOPT_POST, true);
                    curl_setopt(\$ch, CURLOPT_POSTFIELDS, \$postJsonData);

                    \$response = curl_exec(\$ch);
                    \$httpCode = curl_getinfo(\$ch, CURLINFO_HTTP_CODE);

                    if (curl_errno(\$ch)) {
                        \$error_msg = curl_error(\$ch);
                        log_message('error', 'Failed to trigger bot while running Data model POST API: \$error_msg');
                        curl_close(\$ch);

                        http_response_code(500);
                        header('Content-Type: application/json');
                        echo json_encode([
                            'status' => 'error',
                            'message' => 'Failed to trigger bot: ' . \$error_msg,
                            'error' => \$error_msg,
                            'data' => ['records' => []]
                        ]);
                        die;
                    }

                    curl_close(\$ch);
                    //\$result = json_decode(\$response, true);
                ";
            }
        }

        // Insert into database
        $insert_data = array(
            "name"          => $className,
            "description"   => $api_description,
            "query"         => $code,
            "company_id"  => $this->company_id ?? 0, // replace with your session value
            //"user_id"       => $this->user_id ?? 0,    // replace with your session value
            "method"        => $requested_method,
            "parameters"    => (in_array($requested_method, array('INSERT'))) ? json_encode($this->input->post("table_name")) : (json_encode($this->input->post("argument_key") ?? [])),
            "bot_url"       => $botUrl
        );

        if($edit_file && $edit_file != ''){
            // Update existing record
            $insert_data["updated_at"] = date("Y-m-d H:i:s");

            $this->db->where('name', $className);
            $this->db->update('dataAPi', $insert_data);
        } else {
            // Insert new record
            $insert_data["user_id"] = $this->user_id ?? 0;
            $insert_data["created_at"] = date("Y-m-d H:i:s");
            $this->db->insert('dataAPi', $insert_data);
        }

        $methodFunction = '';
        if(!in_array($requested_method, array('INSERT', 'QR'))){
            $methodFunction = <<<'CODE'
            // Extract answer by field ID from JSON data
            function getAnswerByFieldId($jsonData, $fieldId) {
                $formData = json_decode($jsonData, true);
                $answers = [];
                // loop through sections and questions to find the answer
                foreach ($formData as $section) {
                    $sectionId = 0; // Initialize section ID
                    // loop through question_array which is an array of arrays
                    foreach ($section['question_array'] as $questionGroup) {
                        // loop through each question in the group
                        foreach ($questionGroup as $question) {
                            // Check if the question has the desired field ID
                            if ($question['fvf_main_field_id'] == $fieldId) {
                                //return $question['answer']; // Return the answer if found
                                // Repeat question processing
                                $answers[] = [
                                    'answer' => $question['answer'],
                                    'repeat_id' => $question['question_repeat_id'],
                                    'section_id' => $sectionId++,   // Include section ID if needed
                                    'full_question' => $question
                                ];
                            }
                        }
                    }
                }
                //return null; // Return null if not found
                return $answers;
            }

            // Extract answer optional question ID from JSON data
            function getOptionQuestionAnswerByFieldId($jsonData, $optQuestionId) {
                $formData = json_decode($jsonData, true);
                $answers = []; 

                // loop through sections and questions to find the answer
                foreach ($formData as $section) {
                    $sectionId = 0; // Initialize section ID
                    // loop through question_array which is an array of arrays
                    foreach ($section['question_array'] as $questionGroup) {
                        // loop through each question in the group
                        foreach ($questionGroup as $question) {
                            // Check if this question has option_question_answer data
                            if (isset($question['option_question_answer']) && !empty($question['option_question_answer'])) {
                                // Loop through option_question_answer to find the matching opt_question_id
                                foreach ($question['option_question_answer'] as $optAnswer) {
                                    if ($optAnswer['opt_question_id'] == $optQuestionId) {
                                        //return $optAnswer['fvf_main_op_quest_answer'];
                                        // Repeat question processing
                                        $answers[] = [
                                            'answer' => $optAnswer['fvf_main_op_quest_answer'],
                                            'repeat_id' => $question['question_repeat_id'],
                                            'section_id' => $sectionId++,   // Include section ID if needed
                                            'main_answer' => $question['answer'], // Include main dropdown value
                                            'full_question' => $question
                                        ];
                                    }
                                }
                            }
                        }
                    }
                }
                //return null; // Return null if not found
                return $answers;
            }

            // Generic function to get value by key from JSON data
            function getValueFromJson($data, $key, $firstOnly = true) {
                // Decode JSON string if necessary
                if (is_string($data)) {
                    $data = json_decode($data, true);
                }

                if (!is_array($data)) {
                    return null; // not valid JSON
                }

                $results = [];

                // Recursive search helper
                $findKeyRecursive = function($array) use (&$findKeyRecursive, $key, &$results, $firstOnly) {
                    foreach ($array as $k => $v) { // Loop through each key-value pair
                        if ($k === $key) {  // Check for key match
                            $results[] = $v;    // Store the value
                            if ($firstOnly) 
                                return true; // stop after first match
                        }

                        if (is_array($v)) { // Recurse into arrays
                            $found = $findKeyRecursive($v);    // Recursive call
                            if ($firstOnly && $found) return true;
                        }
                    }
                    return false;
                };
                // Start recursive search
                $findKeyRecursive($data);

                if ($firstOnly) {
                    return !empty($results) ? reset($results) : null;
                }
                
                return $results;
            }

            // Sum values by field ID from JSON data
            function getSumByFieldId($jsonData, $fieldId) {
                $totalSum = 0;

                if (is_string($jsonData)) {
                    $jsonData = json_decode($jsonData, true);
                }

                if (!is_array($jsonData)) {
                    return 0; // not valid JSON
                }
                
                // Iterate through each section
                foreach ($jsonData as $section) {
                    // Iterate through each question in the question_array
                    foreach ($section['question_array'] as $questionGroup) {
                        foreach ($questionGroup as $question) {
                            // Check if this question matches the target field ID
                            if ($question['fvf_main_field_id'] == $fieldId) {
                                
                                // Check if this question has option_question_answer
                                if (isset($question['option_question_answer']) && !empty($question['option_question_answer'])) {
                                    // Sum from fvf_main_op_quest_answer
                                    foreach ($question['option_question_answer'] as $optionAnswer) {
                                        if (isset($optionAnswer['fvf_main_op_quest_answer']) && is_numeric($optionAnswer['fvf_main_op_quest_answer'])) {
                                            $totalSum += (float)$optionAnswer['fvf_main_op_quest_answer'];
                                        }
                                    }
                                } else {
                                    // Sum from answer field (if it's numeric)
                                    if (isset($question['answer']) && is_numeric($question['answer'])) {
                                        $totalSum += (float)$question['answer'];
                                    }
                                }
                            }
                        }
                    }
                }
                
                return $totalSum;
            }

            // Extract answer by question ID from JSON data
            function getAnswerByQuestionId($jsonData, $questionId) {
                if (is_string($jsonData)) {
                    $jsonData = json_decode($jsonData, true);
                }
                
                if (!is_array($jsonData)) {
                    return null;
                }
                
                foreach ($jsonData as $group) {
                    if (is_array($group)) {
                        foreach ($group as $item) {
                            if (isset($item['question_id']) && $item['question_id'] == $questionId) {
                                return $item['answer'] ?? null;
                            }
                        }
                    }
                }
                
                return null;
            }

CODE;

            if($requested_method == 'POST') {
                $methodFunction .= '
                function sqlVariableProcessor($query) {
                    $query = str_replace("\'\'", "\'", $query);
                    return $query;
                }
                ';
            }

        }

        $postSection = '';
        $excludeSameOption = '';
        if($requested_method == 'POST') {
            $postSection = <<<'CODE'
            if($method == 'POST') {
                $selecteValues = $this->ci->input->post('selected_values');
                $sectionKey = $this->ci->input->post('current_section_key');
                $exclude_same_option = false;

                if (!empty($selecteValues)) {
                    // Decode JSON to array
                    $selecteValues = json_decode($selecteValues, true);
                    if (json_last_error() !== JSON_ERROR_NONE) {
                        http_response_code(400);
                        header('Content-Type: application/json');
                        echo json_encode(['status' => 'error', 'message' => "Invalid JSON in selected_values.", 'data' => ['records' => []] ]);
                        die;
                    }
                    
                    // Create variables dynamically
                    foreach ($selecteValues as $key => $value) {
                        // Sanitize keys to be valid variable names
                        $safe_key = preg_replace('/[^a-zA-Z0-9_]/', '_', $key);
                        $$safe_key = $value;
                    }

                    $current_section_data = $selecteValues[$sectionKey];  // Get current section data.
                    $currentQuestions = $current_section_data[0]['question_id']; // Get current questions.
                    
                    
                    // Check if drilldoem exclude same option for current question is enabled from using query.
                    $drilldownExcludeQry = 'SELECT fvf_main_field_id FROM form_via_form_main_fields WHERE drilldown_relational_qn_id = '.$currentQuestions.' and drilldown_exclude_same_option = 1 LIMIT 1';
                    $drilldownExcludeResult = $this->db->query($drilldownExcludeQry);
                    if($drilldownExcludeResult && $drilldownExcludeResult->num_rows() > 0){
                        $exclude_same_option = true;
                        $drilldownExcludeData = $drilldownExcludeResult->row_array();
                        $drilldown_question = $drilldownExcludeData['fvf_main_field_id'];
                        
                        //Extract all answer values for question_id matching drilldown_question
                        $answersToRemove = [];

                        //log_message('debug', 'Drilldown Exclude Same Option Enabled for Question ID: ' . $drilldown_question);
                        // Collect answers to remove
                        foreach ($selecteValues as $group) {
                            foreach ($group as $item) {
                                if (isset($item['question_id']) && $item['question_id'] == $drilldown_question) {
                                    $answersToRemove[] = $item['answer'];
                                }
                            }
                        }

                        // Remove duplicates in case there are multiple same answers
                        $answersToRemove = array_unique($answersToRemove);
                    }

                    $selecteValues = array($current_section_data); // Override selecteValues with current section data for easier processing.
                } else {
                    $selecteValues = [];
                }
                //log_message('debug', 'form_data JSON: ' . print_r($selecteValues, true));
            }
CODE;

            $excludeSameOption = <<<'CODE'
            if($method == 'POST') {
                if($exclude_same_option && !empty($answersToRemove)){
                    // Filter out records with answers to remove
                    $filteredData = [];
                    foreach ($data as $record) {
                        if (!in_array($record['fvf_main_field_option_name'], $answersToRemove)) {
                            $filteredData[] = $record;
                        }
                    }
                    $data = $filteredData;
                }

                $result = ['status' => 'success', 'message' => 'Data fetched successfully!', 'data' => ['records' => $data]];
            }
CODE;

        }

        $infraDataSection = '';
        if(in_array($requested_method, array('GET', 'POST'))) {
            $infraDataSection = <<<'CODE'
            // Extract infra_data from request and create variables with infra_ prefix
            if(in_array($method, array('GET', 'POST'))) {
                $infra_data_raw = $this->ci->input->post('infra_data') ?? $this->ci->input->get('infra_data');
                if (!empty($infra_data_raw)) {
                    $infra_data = json_decode($infra_data_raw, true);
                    if (json_last_error() !== JSON_ERROR_NONE) {
                        http_response_code(400);
                        header('Content-Type: application/json');
                        echo json_encode(['status' => 'error', 'message' => "Invalid JSON in infra_data.", 'data' => ['records' => []] ]);
                        die;
                    }
                    foreach ($infra_data as $key => $value) {
                        $safe_key = preg_replace('/[^a-zA-Z0-9_]/', '_', $key);
                        ${'infra_' . $safe_key} = $value;
                    }
                }
            }
CODE;
        }

        $validationSection = '';
        if($requested_method == 'VALIDATION') {
            $validationSection = <<<'CODE'
            if($method == 'VALIDATION') {
                // Extract form data JSON from POST
                $form_data = $this->ci->input->post('form_answer_json');
                //$full_data = $this->ci->input->post('form_data');  // for full form data if needed
                //log_message('debug', 'form_data JSON: ' . print_r($form_data, true));
                 // Decode JSON to array and create variables dynamically
                if ($form_data) {
                    $form_data = json_decode($form_data, true);
                    if (json_last_error() !== JSON_ERROR_NONE) {
                        http_response_code(400);
                        header('Content-Type: application/json');
                        echo json_encode(['status' => 'error', 'message' => "Invalid JSON in form_answer_json.", 'data' => ['records' => []] ]);
                        die;
                    }
                    foreach ($form_data as $key => $value) {
                        // Sanitize keys to be valid variable names
                        $safe_key = preg_replace('/[^a-zA-Z0-9_]/', '_', $key);
                        $$safe_key = $value;
                    }
                }

                if (empty($form_data)) {
                    http_response_code(400);
                    header('Content-Type: application/json');
                    echo json_encode(['status' => 'error', 'message' => "form_answer_json cannot be empty for VALIDATION method.", 'data' => ['records' => []] ]);
                    die;
                }
                //echo '<pre>';print_r($form_data);die;
            }
CODE;
        }

        $formDataSection = '';
        if(in_array($requested_method, array('VALIDATION', 'POST'))){
            $formDataSection = <<<'CODE'
            // Write form data
            if(!in_array($method, array('GET', 'INSERT', 'QR'))) {
                $userJson = json_decode('{$formData}');
                
                if (is_array($userJson)) {
                    // Example: Extract specific fields if needed
                    // $exampleField = $this->getAnswerByFieldId('{$formData}', 'example_field_id');
                    // You can extract more fields as needed using the getAnswerByFieldId method
                    // Use $userJson as needed in your query
                    // Loop through all items in userJson
                    foreach ($userJson as $obj) {
                        foreach ($obj as $key => $fieldId) {
                            if($method == 'POST') {
                                $$key = $this->getAnswerByQuestionId(json_encode($selecteValues), $fieldId);
                            }
                            else 
                            {
                                // For VALIDATION method
                            
                                // Handle special case for option_question_id
                                if(strpos($key, 'option_question_id') === 0 ){ // starts with option_question_id
                                    // Try to get option question answer
                                    $$key = $this->getOptionQuestionAnswerByFieldId(json_encode($form_data), $fieldId);
                                    continue; // Skip to next iteration
                                }

                                if(strpos($key, 'sum') === 0 ){ // starts with sum
                                    // Try to get sum of answers for the field ID
                                    $$key = $this->getSumByFieldId($form_data, $fieldId);
                                    continue; // Skip to next iteration
                                }
                                
                                // Try to get main question answer
                                $$key = $this->getAnswerByFieldId(json_encode($form_data), $fieldId);
                                if(empty($$key)) {
                                    $$key = null;   // Set to null if no answers found
                                }
                                // if ($$key === null) {
                                //     // Fallback to generic value extraction
                                //     $$key = $this->getValueFromJson($full_data ?? $form_data, $fieldId);  // Fallback to getValueFromJson if not found
                                // }
                            }
                        }
                    }
                }
                //log_message('debug', 'Validation_api: Var1 ' . print_r($var1, true));
            }
            // End form data
CODE;
        }

        // Boilerplate template for API
        $template = <<<'PHP'
<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}
class {$className}
{
    public $ci;
    protected $db;
    public function __construct()
    {
        // Get CI instance from wrapper
        if (function_exists('get_instance')) {
            $this->ci =& get_instance();
            // Load database connection
            {$dbConnction}

            // Load necessary models, libraries, helpers
            $this->Sitefunction = $this->ci->Sitefunction;
            $this->SitefunctionIot = $this->ci->SitefunctionIot;
            
            // Get token and user_id from headers
            $this->token = $this->ci->input->get_request_header('Authorization', TRUE);
            $this->user_id = $this->ci->input->get_request_header('X-User-Id', TRUE);

            {$debugStatus}
        } 
    }
    
    {$methodFunction}
    
    public function index($token = "", $user_id="")
    {
        $method = '{$apiType}';
        
        // Default GET method check
        if ($_SERVER['REQUEST_METHOD'] !== '{$requested_method}') {
            http_response_code(405);
            header('Content-Type: application/json');
            echo json_encode(['status' => 'error', 'message' => "Method not allowed.", 'data' => ['records' => []] ]);
            die;
        }

        try {
            // Validate token
            if($_SERVER['HTTP_HOST'] != 'cdgn-iot.mindacorp.com'){ // Skip token validation for minda environments

                if(!$this->user_id && !$user_id){
                    $user_id = getHeaderDataByName("user_id"); //@kiran@29012026#headernamechangephpfpm
                }
                
                $decodedToken = $this->Sitefunction->validateHeaderToken($token ?? $this->token, $user_id ?? $this->user_id);
                if (!$decodedToken) {
                    http_response_code(401);
                    header('Content-Type: application/json');
                    echo json_encode(['status' => 'error', 'message' => "Invalid or expired token.", 'data' => ['records' => []] ]);
                    die;
                }
            }

            {$postSection}

            {$validationSection}

            {$infraDataSection}

            // Prepare argument handling code if needed
            {$arguments_code}
            //print_r(json_decode($jsonFormData));die;
            
            {$arguments_check_code}

            {$formDataSection}

            {$qrStringAppend}

            // Example query logic (replace with your own)
            {$userCode}
            
            // Write your condition here
            {$condition}
            // End your condition

            if(in_array($method, array('QR'))) {
                if(isset($message) && !empty($message)){
                    http_response_code(400);
                    header('Content-Type: application/json');
                    echo json_encode(['status' => 'error', 'message' => $message, 'data' => ['records' => []] ]);
                    die;
                }
            }

            if(in_array($method, array('GET', 'QR'))) {
                $result = $data;
            }

            {$excludeSameOption}

            if($method == 'VALIDATION') {
                $result = ['status' => 'success', 'message' => 'Successfully!', 'data' => ['records' => [] ]];
            }

            {$botTrigger}

            http_response_code(200);
            header('Content-Type: application/json');
            echo json_encode($result);
            die;   

        } catch (Exception $e) {
            http_response_code(500);
            header('Content-Type: application/json');
            echo json_encode(['status' => 'error', 'message' => $e->getMessage(), 'data' => ['records' => []] ]);

            die;
            // User original code begin
            {$userOriginalCode}
            // User original code end
        }
    }
}
PHP;
        // <-- PHP; closing template must be at start of line, no spaces otherwise it won't work
        
        // Replace placeholder with actual user code
        $template = str_replace('{$className}', $className, $template);
        $template = str_replace('{$methodFunction}', $methodFunction, $template);
        $template = str_replace('{$formDataSection}', $formDataSection, $template);
        $template = str_replace('{$postSection}', $postSection, $template);
        $template = str_replace('{$validationSection}', $validationSection, $template);
        $template = str_replace('{$infraDataSection}', $infraDataSection, $template);
        $template = str_replace('{$excludeSameOption}', $excludeSameOption, $template);
        $template = str_replace('{$requested_method}', ($requested_method == 'VALIDATION' || $requested_method == 'INSERT' ) ? 'POST' : ($requested_method == 'QR' ? 'GET' : $requested_method), $template);
        $template = str_replace('{$apiType}', $requested_method, $template);
        if ($requested_method != 'VALIDATION') {
            $template = str_replace('{$userCode}', $querySections, $template);
        } else {
            $template = str_replace('{$userCode}', '', $template);
        }
        $template = str_replace('{$qrStringAppend}', $qrStringAppend, $template);
        
        // Prepare argument handling code if needed
        $arguments   = $this->input->post("argument_key");
        $arguments_code = '';
        $arguments_check_code = '';
        
        if(!in_array($requested_method, array('INSERT'))){
            if (!empty($arguments) && is_array($arguments)) {
                foreach ($arguments as $arg) {
                    if (!empty($arg)) {
                        $arguments_code .= '$' . $arg . ' = $this->ci->input->post("' . $arg . '") ?? $this->ci->input->get("' . $arg . '");' . "\n";
                    }
                }
                $arguments_code .= "\n";
            }
            
            // Prepare argument handling code if needed --- IGNORE ---
            /*if (!empty($arguments_code)) {
                if(!in_array($requested_method, array('QR'))){
                    foreach ($arguments as $arg) {
                        if (!empty($arg)) {
                            $arguments_check_code .= 'if (empty($' . $arg . ')) { http_response_code(400); echo json_encode([\'status\' => \'error\', \'message\' => "Argument \'' . $arg . '\' cannot be empty.", \'data\' => [\'records\' => []] ]); die; }' . "\n";
                            $arguments_check_code .= 'if(is_array($' . $arg . ')){
                                                            if(count($' . $arg . ') == 0) { http_response_code(400); echo json_encode([\'status\' => \'error\', \'message\' => "Argument \'' . $arg . '\' cannot be empty.", \'data\' => [\'records\' => []] ]); die; }' . "\n";
                                                            $arguments_check_code .= '$' . $arg . ' = implode(",", $' . $arg . ');' . "\n";
                                                            $arguments_check_code .= '$answer = $' . $arg . ';'. "\n";
                                                            $arguments_check_code .= '"// Clean and quote the values
                                                                                        $clean_values = array_map(function($val) {
                                                                                            return "'" . strtolower(trim("'.$val.'")) . "'";
                                                                                        }, $answer);
                                                                                        
                                                                                        $arg = implode(',', $clean_values);"'."\n";
                                                            
                                                            
                                                            $arguments_check_code .= '}' . "/n";
                        }
                    }
                }
            }*/


            if (!empty($arguments_code)) {
                if(!in_array($requested_method, array('QR'))){
                    $arguments_check_code .= '$varArr = [];' . "\n";
                    foreach ($arguments as $arg) {
                        if (!empty($arg)) {
                            // Check if argument is empty
                            $arguments_check_code .= 'if (empty($' . $arg . ')) { ' . "\n";
                            $arguments_check_code .= '    http_response_code(400); ' . "\n";
                            $arguments_check_code .= '    echo json_encode([' . "\n";
                            $arguments_check_code .= '        \'status\' => \'error\', ' . "\n";
                            $arguments_check_code .= '        \'message\' => "Argument \'' . $arg . '\' cannot be empty.", ' . "\n";
                            $arguments_check_code .= '        \'data\' => [\'records\' => []] ' . "\n";
                            $arguments_check_code .= '    ]); ' . "\n";
                            $arguments_check_code .= '    die; ' . "\n";
                            $arguments_check_code .= '} ' . "\n";
                            
                            // Check if argument is array
                            $arguments_check_code .= 'if(is_array($' . $arg . ')){' . "\n";
                            $arguments_check_code .= '    if(count($' . $arg . ') == 0) { ' . "\n";
                            $arguments_check_code .= '        http_response_code(400); ' . "\n";
                            $arguments_check_code .= '        echo json_encode([' . "\n";
                            $arguments_check_code .= '            \'status\' => \'error\', ' . "\n";
                            $arguments_check_code .= '            \'message\' => "Argument \'' . $arg . '\' cannot be empty.", ' . "\n";
                            $arguments_check_code .= '            \'data\' => [\'records\' => []] ' . "\n";
                            $arguments_check_code .= '        ]); ' . "\n";
                            $arguments_check_code .= '        die; ' . "\n";
                            $arguments_check_code .= '    }' . "\n";
                            $arguments_check_code .= '    $varArr[] = $' . $arg . ';' . "\n";
                            //$arguments_check_code .= '    $' . $arg . ' = implode(",", $' . $arg . ');' . "\n";
                            //$arguments_check_code .= '    $answer = $' . $arg . ';' . "\n";
                            $arguments_check_code .= '    // Clean and quote the values' . "\n";
                            $arguments_check_code .= '    $clean_values = array_map(function($val) {' . "\n";
                            $arguments_check_code .= '        return "' . "'" . '" . strtolower(trim($val)) . "' . "'" . '";' . "\n";
                            $arguments_check_code .= '    }, $' . $arg . ');' . "\n";
                            $arguments_check_code .= '    $' . $arg . ' = implode(",", $clean_values);' . "\n";
                            $arguments_check_code .= '}' . "\n";
                        }
                    }
                }
            }
        }

        if($requested_method == 'INSERT'){
            //$arguments_code .= '$jsonFormData = $this->ci->input->post("form_answer_json");' . "\n";
            $arguments_code .= '$jsonFormData = $this->ci->input->raw_input_stream;' . "\n";
            $arguments_check_code .= 'if (empty($jsonFormData)) { http_response_code(400); echo json_encode([\'status\' => \'error\', \'message\' => "Argument form_answer_json cannot be empty.", \'data\' => [\'records\' => []] ]); die; }' . "\n";

            $arguments_code .= '$audit_id = $this->ci->input->post("audit_id");' . "\n";
            $arguments_code .= '$form_id = $this->ci->input->post("form_id");' . "\n";
            $arguments_code .= '$nc_id = $this->ci->input->post("nc_id");' . "\n";
        }
        if($requested_method == 'QR'){
            $arguments_code .= '$jsonFormData = $this->ci->input->get("answer");' . "\n";
            $arguments_check_code .= 'if (empty($jsonFormData)) { http_response_code(400); echo json_encode([\'status\' => \'error\', \'message\' => "answer field cannot be empty.", \'data\' => [\'records\' => []] ]); die; }' . "\n";
        }
        $template = str_replace('{$arguments_code}', $arguments_code, $template);
        $template = str_replace('{$arguments_check_code}', $arguments_check_code, $template);

        $template = str_replace('{$debugStatus}', $debugStatus, $template);

        // DB connection
        $template = str_replace('{$dbConnction}', $dbConnction, $template);

        // bot trigger
        $template = str_replace('{$botTrigger}', $botTrigger, $template);

        // Prepare condition code if needed
        if (!empty($modifiedCode)) {
            //$condition_code = '';
            //$condition_code .= 'if (!(' . $condition . ')) { http_response_code(400); echo json_encode([\'status\' => \'error\', \'message\' => "Condition failed.", \'data\' => [\'records\' => []] ]); die; }' . "\n";
            $template = str_replace('{$condition}', $modifiedCode, $template);
        } else {
            $template = str_replace('{$condition}', '', $template);
        }

        // Prepare user condition code if needed
        if (!empty($formData)) {
            $template = str_replace('{$formData}', $formData, $template);
        } else {
            $template = str_replace('{$formData}', '', $template);
        }

        // Store the original user code in a comment
        $userOriginalCode = $this->input->post("code");
        //$encodedUserCode = base64_encode($userOriginalCode); // Optional: encode to avoid syntax issues
        // In your template replacement:
        //$template = str_replace('{$userOriginalCode}', "/* " . $encodedUserCode . " */", $template);
        // OR store as plain comment (if no syntax issues)
        $originalConditionCode = '';
        if (preg_match_all('/<!--\s*Write your condition here\s*-->(.*?)<!--\s*End your condition\s*-->/s', $userOriginalCode, $matches)) {
            $condition = $matches[1];
            foreach ($condition as $cond) {
                // Pattern to match if conditions
                $pattern = '/if\s*\([^{]*\)\s*\{[^}]*\}/';
                if (preg_match($pattern, $cond)) {
                    // Add JSON response inside the if block
                    $originalConditionCode .= preg_replace(
                        '/(if\s*\([^{]*\)\s*\{)([^}]*)(\})/',
                        '$1$2  $3',
                        $cond
                    ) . "\n";
                }
            }
        }

        // Prepare condition code if needed
        if (!empty($originalConditionCode)) {
            //$condition_code = '';
            //$condition_code .= 'if (!(' . $condition . ')) { http_response_code(400); echo json_encode([\'status\' => \'error\', \'message\' => "Condition failed.", \'data\' => [\'records\' => []] ]); die; }' . "\n";
            $template = str_replace('{$userOriginalCode}', "/*\n" . $originalConditionCode . "\n*/", $template);
        } else {
            $template = str_replace('{$userOriginalCode}', '', $template);
        }


        //$template = str_replace('{$userOriginalCode}', "/*\n" . $userOriginalCode . "\n*/", $template);
        
        // If editing, keep the same file name
        // if($edit_file && $edit_file != ''){
        //     $template = $code; // Use existing file name for edits
        // }   
        
        // Save as a file
        $path = "uploads/apis";
        $directories = explode('/', $path);
        $fixpath = FCPATH; // Adjust the base path as per your requirement
        foreach ($directories as $directory) {
            $fixpath .= $directory . '/';
            $indexPath = $fixpath . 'index.html';
            if (!file_exists($indexPath)) {
                $indexContent = '<!DOCTYPE html><html><head><title>403 Forbidden</title></head><body><p>Directory access is forbidden.</p></body></html>';
                write_file($indexPath, $indexContent);
            }
        }

        $save_path = FCPATH . "uploads/apis/"; // Ensure this directory exists and is writable
        if (!is_dir($save_path)) {
            if (!mkdir($save_path, DIR_WRITE_MODE, true)) {
                die("Failed to create folder: " . $save_path . " Error: " . print_r(error_get_last(), true));
            }
        }
        if(!file_put_contents($save_path . $api_name, $template)) {
            die("Failed to write file: " . $save_path . $api_name . " Error: " . print_r(error_get_last(), true));
        }

        redirect($url_redirect);
    }

    public function dataEditAPI()
    {
        $this->UrlAccessModel->canAcessSettings([2,7]); //@mitesh@14112024#brokenaccesscontrol

        $editFile = $this->input->get("file");
        $save_path = FCPATH . "uploads/apis/"; // Ensure this directory exists and is writable
        $file_path = $save_path . $editFile;
        if (!file_exists($file_path)) {
            die("File not found: " . $file_path . " Error: " . print_r(error_get_last(), true));
        }
        $code = file_get_contents($file_path);
        $editData = (object) array("api_name" => $editFile, "code" => $code);

        $directory = "uploads/apis";
        $api_files = array();
        foreach (glob($directory . '/*.*') as $file):

            $name_ex = explode("/", $file);
            $file_name = end($name_ex);

            if ($file_name == "index.html"):
                continue;
            endif;

            $api_files[] = (object) array("file_url" => site_url() . $file, "file_name" => $file_name, "file_path" => $file);

        endforeach;
        
        $this->load->view("module/module_new/data_api_builder", ["api_files" => $api_files, "edit_data" => $editData ]);
    }

    public function botExternalAPI()
    {
        //@kiran@13012026#viewbotbuttonflowy
        $redirect = $this->input->get("redirect");
        $this->session->set_userdata("flowy_external_bot_api_redirect_url", '');// Add $redirect in session if you want to show back button
        //end@kiran
        
        $canAccessThis = true;
        if($this->user_role != 2)
        {
            $canAccessThis = false;
            $specialAccess = $this->UrlAccessModel->canAccessDataAPI($this->user_id);
            if($specialAccess && isset($specialAccess->can_access_external_bot_api) && $specialAccess->can_access_external_bot_api == 1)
            {
                $canAccessThis = true;
            }

        }
        
        if(!$canAccessThis)
        {
            show_error('Access Forbidden', 403);
            exit;
        }

        $userRole = $this->user_role;
        $this->UrlAccessModel->canAcessSettings($userRole,$notclearsession=1); //@bhavesh@25092026#brokenaccesscontrol //@kiran@13012026#viewbotbuttonflowy - Stop session clear for this page
        $editFile = $this->input->get("file");

        //$data['list'] = $this->db->query('select * from externalBotApi where deleted_at IS NULL AND (company_id IS NULL OR company_id = '.$this->company_id.') ORDER BY created_at DESC')->result(); // line commented @kiran@16012026#viewbotbuttonflowy
        
        // $data['list'] = $this->Sitefunction->fetchData(
        //     "externalBotApi",
        //     [
        //         "deleted_at" => NULL
        //     ],'', 'created_at', 'DESC'
        // );
        
        if($editFile && $editFile != ''){ 
            // Load the file content for editing
            $save_path = FCPATH . "uploads/botApis/"; // Ensure this directory exists and is writable
            $file_path = $save_path . $editFile;
            if (!file_exists($file_path)) {
                //die("File not found: " . $file_path . " Error: " . print_r(error_get_last(), true)); //@kiran@13012026#viewbotbuttonflowy - line commented
                $editFile = null; //@kiran@13012026#viewbotbuttonflowy - line added
            }else{
                $fileContent = file_get_contents($file_path);
                $fetchData = $this->Sitefunction->fetchDataSingleRow(
                                "externalBotApi",
                                ["name" => $editFile]
                            );
                
                $editData = (object) array("api_name" => $editFile, "dag_run_id" => $fetchData->dag_run_id ?? '', "description" => $fetchData->description ?? '', "code" => $fileContent ? $fileContent : '',"id" => $fetchData->id ?? '', "bot_type" => $fetchData->bot_type ?? '');
            }
        }

        if (!$redirect && !empty($editData) && !empty($editData->id)) {
            redirect(site_url('admin/bot_external_api/bot_runs?bot_id=' . (int) $editData->id));
            return;
        }
        
        //@kiran@16012026#viewbotbuttonflowy - Show only single api in list if redirection from flowy
        $listFilterId = ($redirect && !empty($editData) && !empty($editData->id)) ? (int) $editData->id : 0;
        if($redirect && $listFilterId){
            $data['list'] = $this->externalBotList($listFilterId);
        }else if($redirect && !$listFilterId){
            $data['list'] = [];
        }else{
            $data['list'] = $this->externalBotList();
        }
        $redirect = false; //No need to show back button if redirection from flowy
        //end@kiran

        $this->refreshPendingExternalBotDeploys(isset($data['list']) ? $data['list'] : array());
        if (!empty($data['list'])) {
            $data['list'] = $listFilterId ? $this->externalBotList($listFilterId) : $this->externalBotList();
        }

        $this->load->view("module/module_new/bot_external_api", ["edit_data" => '', 'list' => $data['list'], 'redirect' => $redirect ]);
    }

    public function validateCommandSafety($input) {
        $dangerousKeywords = [
            // 'sudo', 'rm', 'import os', 'import subprocess', 
            // 'import logging', 'subprocess', 'os.system'

            'sudo' => 'exact',       // Match even if part of larger word contains
            'rm' => 'exact',            // Only match standalone 'rm'
            'import os' => 'exact',     // Multi-word exact match
            'subprocess' => 'exact', // Match even if part of larger word
            'os.system' => 'exact',
            'import logging' => 'exact',
            'os.system' => 'exact',
        ];
        
        foreach ($dangerousKeywords as $keyword => $matchMode) {
            // if (stripos($input, $keyword) !== false) {
            //     return false; // Dangerous keyword found
            // }

            if ($matchMode === 'contains') {
                // Match anywhere in the string (even as part of larger words)
                if (stripos($input, $keyword) !== false) {
                    return false;
                }
            } else {

                // Create regex pattern with word boundaries
                $pattern = '/\b' . preg_quote($keyword, '/') . '\b/i';
                
                if (preg_match($pattern, $input)) {
                    return false; // Dangerous keyword found
                }
            }
        }
        
        return true;
    }

    public function botExternalAPIStore()
    {
        $userRole = $this->user_role;
        
        //$this->UrlAccessModel->canAcessSettings($userRole, $notclearsession=1); //@mitesh@14112024#brokenaccesscontrol
        $canAccessThis = true;
        if($this->user_role != 2)
        {
            $canAccessThis = false;
            $specialAccess = $this->UrlAccessModel->canAccessDataAPI($this->user_id);
            if($specialAccess && isset($specialAccess->can_access_external_bot_api) && $specialAccess->can_access_external_bot_api == 1)
            {
                $canAccessThis = true;
            }

        }
        
        if(!$canAccessThis)
        {
            show_error('Access Forbidden', 403);
            exit;
        }
        // Retrieve form data
        
        $api_name        = $this->input->post("api_url");
        $api_description = $this->input->post("api_description");
        $bot_type        = $this->normalizeExternalBotCreatorType(
            $this->input->post("api_type"),
            $this->input->post("api_type_main")
        );
        $code            = $this->input->post("code");
        $version_comment = $this->botVersionComment($this->input->post("version_comment"));
        $edit_file       = $this->input->post("edit_file");
        $edit_dag        = $this->input->post("dag_run_id");
        $redirect        = $this->input->post("redirect"); //@kiran@13012026#viewbotbuttonflowy - line added
        $botRunsReturn   = $this->botRunsReturnUrl();
        $isBotEditSave   = ($edit_file && $edit_file !== '');

        if ($isBotEditSave !== true) {
            $code = $this->defaultExternalBotStarterCode($bot_type);
            $api_description = '';
            if ($version_comment === '') {
                $version_comment = 'Initial bot created';
            }
        }

        if($this->validateCommandSafety($code) === false) {
            $this->session->set_flashdata('error', 'We have identified some keyword which are not allowed for further operation. Kindly check the code.');
            redirect($botRunsReturn !== '' ? $botRunsReturn : site_url('admin/bot_api_builder')); //@kiran@13012026#viewbotbuttonflowy - Redirect to flowy if coming from flowy
            die;
        }
        
        $api_name = str_replace(' ', '_', $api_name); // Replace spaces with underscores
        // Check if input contains a dot (potential extension)
        if (strpos($api_name, '.') !== false) {
            // Split into name and extension
            $parts = explode('.', $api_name);
            $extension = array_pop($parts); // Get the last part as extension
            $name = implode('', $parts);   // Rejoin the rest as filename
            $name = rtrim($name, "txt");
            $api_name = strtolower(preg_replace('/[^A-Za-z0-9_]/', '', $name)); // Clean to alphanumeric + underscores
            $api_name = $name . date('Ymd_His') . '.txt'; // Append timestamp to ensure uniqueness
        } else {
            $api_name = rtrim($api_name, "txt");
            $api_name = strtolower(preg_replace('/[^A-Za-z0-9_]/', '', $api_name)); // Clean to alphanumeric + underscores
            // No extension found, append default extension
            $api_name = $api_name . date('Ymd_His') . '.txt'; // Append timestamp to ensure uniqueness
        }
        
        if($edit_file && $edit_file != ''){
            $api_name = $edit_file; // Use existing file name for edits
        }

        // Insert into database
        $insert_data = array(
            "name"        => $api_name,
            "description" => $api_description,
            "bot_type"    => $bot_type,
            "query"       => $code,
            "user_id"     => $this->user_id ?? 0,    // replace with your session value
            "company_id"  => $this->company_id ?? 0,    // replace with your session value
        );
        
        $path = "uploads/botApis";
        $directories = explode('/', $path);
        $fixpath = FCPATH; // Adjust the base path as per your requirement
        foreach ($directories as $directory) {
            $fixpath .= $directory . '/';
            $indexPath = $fixpath . 'index.html';
            if (!file_exists($indexPath)) {
                $indexContent = '<!DOCTYPE html><html><head><title>403 Forbidden</title></head><body><p>Directory access is forbidden.</p></body></html>';
                write_file($indexPath, $indexContent);
            }
        }

        // Save as a file
        $save_path = FCPATH . "uploads/botApis/"; // Ensure this directory exists and is writable

        if (!is_dir($save_path)) {
            //mkdir($save_path, DIR_WRITE_MODE, true);
            if (!mkdir($save_path, DIR_WRITE_MODE, true)) {
                die("Failed to create folder: " . $save_path . " Error: " . print_r(error_get_last(), true));
            }
        }

        // Check if directory is writable
        if (!is_writable($save_path)) {
            die("Directory is not writable: " . $save_path);
        }

        //@nishant@29092026#botcodehistory - keep the previous file bytes before this save overwrites them
        $existingBot = null;
        $previousCode = null;
        if ($edit_file && $edit_file != '') {
            $existingBot = $this->db->where('dag_run_id', $edit_dag)->where('deleted_at', null)->get('externalBotApi')->row();
            $liveFile = $save_path . $api_name;
            if (is_file($liveFile)) {
                $previousCode = file_get_contents($liveFile);
            }
        }

        if ($version_comment === '' && $this->botCodeChangeNeedsComment($existingBot, $previousCode, $code)) {
            $this->session->set_flashdata('error', 'A version comment is required when the bot code changes.');
            if ($botRunsReturn !== '') {
                redirect($botRunsReturn);
                return;
            }
            $back = site_url('admin/bot_api_builder');
            if ($edit_file) {
                $back .= '?file=' . rawurlencode($edit_file);
            }
            redirect($back);
            return;
        }
        
        if (file_put_contents($save_path . $api_name, $code) === false) {
            die("Failed to write file: " . $save_path . $api_name . " Error: " . print_r(error_get_last(), true));
        }

        //DAG file create
        // Suppose you already handled upload
        $filePath = base_url('uploads/botApis/' . $api_name);
        $dag_run_id = $this->makeDagRunId();
        // Prepare payload (replace null with empty string)
        if($edit_file && $edit_file != ''){
            $payload = [
                "dag_run_id" => $dag_run_id,
                "conf" => [
                    "dfos_file_path" => $filePath ?? "",
                    "url"            => site_url(),
                    //"dag_id"       => $api_name ?? "",
                    "php_dag_id"     => str_replace('.txt', '', $api_name) ?? "", // Remove .txt for dag_id
                    "date"           => date("Y_m_d"), // or pass from form
                    "description"    => $api_description ?? "",
                    "user_id"        => $this->user_id ?? 0,    // replace with your session value
                    "company_id"     => $this->company_id ?? 0,    // replace with your session value   
                ]
            ];
            
            // Encode as JSON
            $jsonData = json_encode($payload);
            // API endpoint
            $burl = $this->externalBotAirflowBaseUrl($bot_type);
            $url = $burl . $this->externalBotCreatorDagRunsPath($bot_type, $this->input->post("api_type_main"));
            
            $botEngineCreds = $this->getBotEngineCredentials();
            $apiUser = $botEngineCreds['username'];
            $apiPass = $botEngineCreds['password'];
            // cURL init
            $ch = curl_init($url);

            curl_setopt($ch, CURLOPT_RETURNTRANSFER ,true);
            curl_setopt($ch, CURLOPT_ENCODING ,'');
            curl_setopt($ch, CURLOPT_MAXREDIRS ,10);
            curl_setopt($ch, CURLOPT_TIMEOUT ,0);
            curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
            if($apiUser && $apiPass):
                curl_setopt($ch, CURLOPT_USERPWD, "$apiUser:$apiPass");
            endif;
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonData);
            curl_setopt($ch, CURLOPT_HTTPHEADER, array(
                'Content-Type: application/json',
            ));
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, dfos_curl_ssl_verify_peer());

            $response = curl_exec($ch);

            if (curl_errno($ch)) {
                $error_msg = curl_error($ch);
                log_message('error', "BOT External DAG API error: $error_msg");
            }

            curl_close($ch);

            // Decode response
            $result = json_decode($response, true);
        }
        /*
        // Handle success / failure
        if (isset($result['dag_run_id'])) {
            if($edit_file && $edit_file != ''){
                // Update existing record
                $insert_data["updated_at"] = date("Y-m-d H:i:s");

                $this->db->where('dag_run_id', $edit_dag);
                $this->db->update('externalBotApi', $insert_data);
            } else {
                // Insert new record
                $insert_data["dag_run_id"] = $dag_run_id;
                $insert_data["created_at"] = date("Y-m-d H:i:s");

                $this->db->insert('externalBotApi', $insert_data);
            }

            echo "DAG triggered successfully! Run ID: " . $result['dag_run_id'];
        } else {
            echo "Failed to trigger DAG. Response: " . $response;
        }*/

        if($edit_file && $edit_file != ''){
            // Update existing record. Leave user_id as the original creator.
            $update_data = $insert_data;
            unset($update_data['user_id'], $update_data['company_id']);
            $update_data["updated_at"] = date("Y-m-d H:i:s");

            $this->db->where('dag_run_id', $edit_dag);
            $this->db->update('externalBotApi', $update_data);
            if ($existingBot) {
                $this->recordBotCodeRevision($existingBot, $previousCode, $code, $api_description, $bot_type, $version_comment);
            }
        } else {
            // Insert new record
            $insert_data["dag_run_id"] = $dag_run_id;
            $insert_data["created_at"] = date("Y-m-d H:i:s");

            $this->db->insert('externalBotApi', $insert_data);
            $newBotId = $this->db->insert_id();
            if ($newBotId) {
                $newBot = $this->db->get_where('externalBotApi', array('id' => $newBotId))->row();
                if ($newBot) {
                    $this->appendBotCodeHistory($newBot, $code, 'created', (int) $this->user_id, $newBot->created_at, $api_description, $bot_type, $version_comment);
                    $trigger = $this->triggerExternalBotDag($newBot, $dag_run_id);
                    if (!empty($trigger['ok'])) {
                        $this->saveExternalBotCreatorRunId($newBot, $trigger['message']);
                    }
                }
            }
        }

        if (isset($result) && is_array($result) && isset($result['dag_run_id'])) {
            echo "DAG created successfully! Run ID: " . $result['dag_run_id'];
            log_message('info', "BOT External DAG API response: " . $result['dag_run_id']);
        }
        // Redirect to appropriate page
        if ($botRunsReturn !== '') {
            redirect($botRunsReturn);
            return;
        }

        $url_redirect = 'admin/bot_api_builder';
        
        //@kiran@13012026#viewbotbuttonflowy
        $redirect = $this->session->userdata("flowy_external_bot_api_redirect_url");
        if($redirect){
            $url_redirect .= '?redirect=' . urlencode($redirect);
        }
        //end@kiran

        redirect($url_redirect);
    }

    public function botExternalAPIUpdateDetails()
    {
        if (!$this->canAccessExternalBotApi()) {
            $this->jsonBotHistory(array('success' => false, 'message' => 'Access forbidden.'), 403);
        }

        $bot = $this->findAccessibleBot((int) $this->input->post('bot_id'));
        if (!$bot) {
            $this->jsonBotHistory(array('success' => false, 'message' => 'Bot was not found.'));
        }

        $botType = $this->normalizeExternalBotCreatorType(
            $this->input->post('api_type'),
            $this->input->post('api_type_main')
        );
        $displayName = trim((string) $this->input->post('api_url'));
        if ($displayName === '' || $botType === '') {
            $this->jsonBotHistory(array('success' => false, 'message' => 'Bot name and type are required.'));
        }

        $update = array(
            'bot_type' => $botType,
            'updated_at' => date('Y-m-d H:i:s'),
        );

        $runStatus = (int) $bot->run_status;
        if ($runStatus === 0 || $runStatus === 5) {
            $newName = $this->externalBotFileNameFromDisplay($displayName, (string) $bot->name);
            if ($newName !== $bot->name) {
                if (!$this->renameExternalBotFile((string) $bot->name, $newName)) {
                    $this->jsonBotHistory(array('success' => false, 'message' => 'The bot file could not be renamed.'));
                }
                $update['name'] = $newName;
            }
        }

        $this->db->where('id', (int) $bot->id);
        $this->db->update('externalBotApi', $update);
        $this->session->set_flashdata('success', 'Bot details were saved.');
        $this->jsonBotHistory(array('success' => true));
    }

    public function run($fileName = '', $methodName = 'index')
    {
        $filePath = FCPATH . 'uploads/apis/' . $fileName . '.php';

        if (!file_exists($filePath)) {
            show_404();
            return;
        }

        require_once($filePath);

        $className = ucfirst($fileName);
        if (!class_exists($className)) {
            show_error("Class $className not found");
            return;
        }

        $api = new $className();

        if (!method_exists($api, $methodName)) {
            show_error("Method $methodName() not found in $className");
            return;
        }

        echo $api->$methodName();
    }

    // Trigger the DAG via Airflow API to deploy the bot API file created
    public function deployBotAPI()
    {
        $userRole = $this->user_role;
        //$this->UrlAccessModel->canAcessSettings($userRole); //@mitesh@14112024#brokenaccesscontrol
        $canAccessThis = true;
        if($this->user_role != 2)
        {
            $canAccessThis = false;
            $specialAccess = $this->UrlAccessModel->canAccessDataAPI($this->user_id);
            if($specialAccess && isset($specialAccess->can_access_external_bot_api) && $specialAccess->can_access_external_bot_api == 1)
            {
                $canAccessThis = true;
            }

        }
        
        if(!$canAccessThis)
        {
            show_error('Access Forbidden', 403);
            exit;
        }

        // Retrieve form data
        $dag_run_id        = $this->input->post("dag_run_id");
        $data = $this->Sitefunction->getIdWiseData("externalBotApi","dag_run_id",$dag_run_id);
        $airflowRunId = $this->makeDagRunId();
        // Insert into database
        try {
            $payload = [
                "dag_run_id" => $airflowRunId,
                "conf" => [
                    "dfos_file_path" => base_url('uploads/botApis/' . $data->name) ?? "",
                    "url"            => site_url(),
                    //"dag_id"       => $name ?? "",
                    "php_dag_id"     => str_replace('.txt', '', $data->name) ?? "", // Remove .txt for dag_id
                    "date"           => date("Y_m_d"), // or pass from form
                    "description"    => $data->description ?? "",
                    "user_id"        => $this->user_id ?? 0,    // replace with your session value
                    "company_id"     => $this->company_id ?? 0,    // replace with your session value
                ]
            ];
            //echo '<pre>';print_r($payload);exit;
            // Encode as JSON
            $jsonData = json_encode($payload);
            // API endpoint
            $burl = $this->externalBotAirflowBaseUrl($data->bot_type);
            $url = $burl . $this->externalBotCreatorDagRunsPath($data->bot_type);
            $botEngineCreds = $this->getBotEngineCredentials();
            $apiUser = $botEngineCreds['username'];
            $apiPass = $botEngineCreds['password'];
            // cURL init
            $ch = curl_init($url);

            /*curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POST, true);
            //curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                "Content-Type: application/json"
            ]);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonData);*/

            curl_setopt($ch, CURLOPT_RETURNTRANSFER ,true);
            curl_setopt($ch, CURLOPT_ENCODING ,'');
            curl_setopt($ch, CURLOPT_MAXREDIRS ,10);
            curl_setopt($ch, CURLOPT_TIMEOUT ,0);
            curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
            if($apiUser && $apiPass):
                curl_setopt($ch, CURLOPT_USERPWD, "$apiUser:$apiPass");
            endif;
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonData);
            curl_setopt($ch, CURLOPT_HTTPHEADER, array(
                'Content-Type: application/json',
            ));
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, dfos_curl_ssl_verify_peer());

            $response = curl_exec($ch);

            if (curl_errno($ch)) {
                $error_msg = curl_error($ch);
                log_message('error', "BOT External DAG API error: $error_msg");
            }

            curl_close($ch);

            // Decode response
            $result = json_decode($response, true);
            
            // Handle success / failure
            if (isset($result['dag_run_id'])) {
                $this->saveExternalBotCreatorRunId($data, $result['dag_run_id'], 1);
                echo "DAG triggered successfully! Run ID: " . $result['dag_run_id'];
                $this->session->set_flashdata('success', "DAG triggered successfully! Run ID: " . $result['dag_run_id']);
            } else {
                echo "Failed to trigger DAG. Response: " . $response;
                $this->session->set_flashdata('error', "Failed to trigger DAG. Response: " . $response);
            }
        } catch (Exception $e) {
            echo $e->getMessage();
        }
        
        // Redirect to appropriate page
        //$url_redirect = 'admin/bot_external_api';
        //redirect($url_redirect);
    }

    public function changeBotAPIStatus()
    {
        $userRole = $this->user_role;
        //$this->UrlAccessModel->canAcessSettings($userRole); //@mitesh@14112024#brokenaccesscontrol
        $canAccessThis = true;
        if($this->user_role != 2)
        {
            $canAccessThis = false;
            $specialAccess = $this->UrlAccessModel->canAccessDataAPI($this->user_id);
            if($specialAccess && isset($specialAccess->can_access_external_bot_api) && $specialAccess->can_access_external_bot_api == 1)
            {
                $canAccessThis = true;
            }

        }
        
        if(!$canAccessThis)
        {
            show_error('Access Forbidden', 403);
            exit;
        }

        // Retrieve form data
        $dag_run_id = $this->input->post("dag_run_id");
        $status    = $this->input->post("status"); // 2 = start, 3 = pause
        $data = $this->Sitefunction->getIdWiseData("externalBotApi","dag_run_id",$dag_run_id);
        $php_dag_id = str_replace('.txt', '', $data->name);

        // Validate DAG creation using curl (check if DAG exists)
        try {
            $burl = $this->externalBotAirflowBaseUrl($data->bot_type);

            // First, verify DAG exists
            $checkUrl = $burl . "api/v1/dags/" . $php_dag_id;
            $botEngineCreds = $this->getBotEngineCredentials();
            $apiUser = $botEngineCreds['username'];
            $apiPass = $botEngineCreds['password'];
            
            $ch = curl_init($checkUrl);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_ENCODING, '');
            curl_setopt($ch, CURLOPT_MAXREDIRS, 10);
            curl_setopt($ch, CURLOPT_TIMEOUT, 0);
            curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
            curl_setopt($ch, CURLOPT_USERPWD, "$apiUser:$apiPass");
            curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, dfos_curl_ssl_verify_peer());

            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

            if (curl_errno($ch)) {
                $error_msg = curl_error($ch);
                log_message('error', "Failed to verify DAG creation: $error_msg");
                curl_close($ch);
                echo "Failed to verify DAG creation: $error_msg"; die;
            }

            curl_close($ch);

            // Check if DAG exists (HTTP 200)
            if ($httpCode !== 200) {
                $this->session->set_flashdata('error', "DAG does not exist or is inaccessible.");
                echo "DAG does not exist or is inaccessible."; die;
            }

            $dagData = json_decode($response, true);
            if (!isset($dagData['dag_id'])) {
                echo "Invalid DAG response from server"; die;
            }

            // DAG exists, proceed with status change
            $payload = ["is_paused" => $status == 2 ? false : true];
            $jsonData = json_encode($payload);
            $url = $burl . "api/v1/dags/" . $php_dag_id;
            
            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_ENCODING, '');
            curl_setopt($ch, CURLOPT_MAXREDIRS, 10);
            curl_setopt($ch, CURLOPT_TIMEOUT, 0);
            curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
            curl_setopt($ch, CURLOPT_USERPWD, "$apiUser:$apiPass");
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "PATCH");
            curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonData);
            curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, dfos_curl_ssl_verify_peer());

            $response = curl_exec($ch);
            if (curl_errno($ch)) {
                $error_msg = curl_error($ch);
                log_message('error', "BOT External DAG API error: $error_msg");
                curl_close($ch);
                $this->session->set_flashdata('error', "BOT External DAG API error: $error_msg ");
                echo $error_msg; die;
            }

            curl_close($ch);
            $result = json_decode($response, true);
            log_message('info', "DAG status change response: " . print_r($result, true));
            if (isset($result['is_paused']) && $result['is_paused'] == true) {
                $this->db->where('dag_run_id', $dag_run_id);
                $this->db->update('externalBotApi', array("updated_at" => date("Y-m-d H:i:s"), "run_status" => 3, "dag_user" => $this->user_id));
                
                $this->session->set_flashdata('success', "DAG status changed successfully!");
                echo "DAG is paused!"; die;
            } if (isset($result['is_paused']) && $result['is_paused'] == false) {
                $this->db->where('dag_run_id', $dag_run_id);
                $this->db->update('externalBotApi', array("updated_at" => date("Y-m-d H:i:s"), "run_status" => 2, "dag_user" => $this->user_id));
                
                $this->session->set_flashdata('success', "DAG status changed successfully!");
                echo "DAG is started!"; die;
            } else {
                $this->session->set_flashdata('error', "Failed to change DAG status");
                echo "Failed to change DAG status"; die;
            }
        } catch (Exception $e) {
            log_message('error', "DAG operation failed: " . $e->getMessage());
            $this->session->set_flashdata('error', $e->getMessage());
            echo "Error: " . $e->getMessage(); die;
        }
    }

    public function checkDag()
    {
        $userRole = $this->user_role;
        //$this->UrlAccessModel->canAcessSettings($userRole); //@mitesh@14112024#brokenaccesscontrol

        $canAccessThis = true;
        if($this->user_role != 2)
        {
            $canAccessThis = false;
            $specialAccess = $this->UrlAccessModel->canAccessDataAPI($this->user_id);
            if($specialAccess && isset($specialAccess->can_access_external_bot_api) && $specialAccess->can_access_external_bot_api == 1)
            {
                $canAccessThis = true;
            }

        }
        
        if(!$canAccessThis)
        {
            show_error('Access Forbidden', 403);
            exit;
        }

        $dag_run_id = $this->input->post("dag_run_id");
        $data = $this->Sitefunction->getIdWiseData("externalBotApi", "dag_run_id", $dag_run_id);
        if (!$data) {
            $this->jsonBotHistory(array(
                'success' => false,
                'state' => 'missing',
                'reload' => false,
                'message' => 'Bot was not found.',
            ));
        }

        $this->jsonBotHistory($this->syncExternalBotCreatorRun($data));
    }

    //@nishant@29092026#botcodehistory
    private function canAccessExternalBotApi()
    {
        if ((int) $this->user_role === 2) {
            return true;
        }

        $specialAccess = $this->UrlAccessModel->canAccessDataAPI($this->user_id);
        return $specialAccess && isset($specialAccess->can_access_external_bot_api) && (int) $specialAccess->can_access_external_bot_api === 1;
    }

    private function externalBotList($botId = null)
    {
        $sql = 'SELECT b.*, TRIM(CONCAT(IFNULL(u.firstname, ""), " ", IFNULL(u.lastname, ""))) AS created_by_name
                FROM externalBotApi b
                LEFT JOIN users u ON u.user_id = b.user_id
                WHERE b.deleted_at IS NULL';
        $params = array();
        if ($botId) {
            $sql .= ' AND b.id = ?';
            $params[] = (int) $botId;
        } else {
            $sql .= ' AND (b.company_id IS NULL OR b.company_id = ?)';
            $params[] = $this->company_id;
        }
        $sql .= ' ORDER BY b.created_at DESC';

        return $this->db->query($sql, $params)->result();
    }

    private function jsonBotHistory($payload, $status = 200)
    {
        http_response_code($status);
        header('Content-Type: application/json');
        $json = json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        if ($json === false) {
            $json = json_encode(array('success' => false, 'message' => 'Unable to encode the response.'));
        }
        echo $json;
        exit;
    }

    private function formatBotHistoryDate($datetime)
    {
        if (empty($datetime) || $datetime === '0000-00-00 00:00:00') {
            return '';
        }

        $time = strtotime($datetime);
        if ($time === false) {
            return '';
        }

        return date('d M, Y', $time) . ' | ' . date('h:i A', $time);
    }

    private function botApiHistoryDir()
    {
        return rtrim(FCPATH, '/\\') . '/uploads/botApis/history/';
    }

    private function findAccessibleBot($botId)
    {
        $bot = $this->db->where('id', (int) $botId)->where('deleted_at', null)->get('externalBotApi')->row();
        if (!$bot) {
            return null;
        }
        if ($bot->company_id !== null && $bot->company_id !== '' && (int) $bot->company_id !== (int) $this->company_id) {
            return null;
        }

        return $bot;
    }

    private function findAccessibleHistory($historyId)
    {
        if (!$this->db->table_exists('externalBotApiHistory')) {
            return null;
        }

        $history = $this->db->get_where('externalBotApiHistory', array('id' => (int) $historyId))->row();
        if (!$history) {
            return null;
        }

        $bot = $this->findAccessibleBot($history->bot_id);
        if (!$bot) {
            return null;
        }

        $history->bot = $bot;
        return $history;
    }

    private function latestBotHistory($botId)
    {
        if (!$this->db->table_exists('externalBotApiHistory')) {
            return null;
        }

        return $this->db->where('bot_id', (int) $botId)->order_by('version', 'DESC')->limit(1)->get('externalBotApiHistory')->row();
    }

    private function readBotHistoryCode($relativeName)
    {
        $relativeName = str_replace(array('..', '\\'), '', (string) $relativeName);
        $relativeName = ltrim($relativeName, '/');
        if ($relativeName === '') {
            return null;
        }

        $base = $this->botApiHistoryDir();
        $full = $base . $relativeName;
        $realBase = realpath($base);
        $realFile = realpath($full);
        if ($realBase === false || $realFile === false) {
            return null;
        }
        if (strpos($realFile, $realBase . DIRECTORY_SEPARATOR) !== 0 && $realFile !== $realBase) {
            return null;
        }
        if (!is_file($realFile)) {
            return null;
        }

        $code = file_get_contents($realFile);
        return $code === false ? null : $code;
    }

    private function botCodeChangeNeedsComment($existingBot, $previousCode, $newCode)
    {
        if (!$existingBot) {
            return true;
        }

        $latest = $this->latestBotHistory($existingBot->id);
        if (!$latest) {
            $baseline = $previousCode !== null ? $previousCode : $newCode;
            return $baseline !== $newCode;
        }

        $latestCode = $this->readBotHistoryCode($latest->file_name);
        if ($latestCode !== null && $latestCode === $newCode) {
            return false;
        }

        return true;
    }

    private function botVersionComment($comment)
    {
        if (is_array($comment)) {
            return '';
        }
        $comment = trim((string) $comment);
        if ($comment === '') {
            return '';
        }
        if (function_exists('mb_substr')) {
            return mb_substr($comment, 0, 2000);
        }

        return substr($comment, 0, 2000);
    }

    private function appendBotCodeHistory($bot, $code, $action, $userId, $createdAt, $description, $botType, $comment = '')
    {
        if (!$bot || empty($bot->id) || !$this->db->table_exists('externalBotApiHistory')) {
            return false;
        }

        $historyRoot = $this->botApiHistoryDir();
        if (!is_dir($historyRoot) && !mkdir($historyRoot, DIR_WRITE_MODE, true) && !is_dir($historyRoot)) {
            log_message('error', 'BOT history folder could not be created: ' . $historyRoot);
            return false;
        }
        $rootIndex = $historyRoot . 'index.html';
        if (!file_exists($rootIndex)) {
            write_file($rootIndex, '<!DOCTYPE html><html><head><title>403 Forbidden</title></head><body><p>Directory access is forbidden.</p></body></html>');
        }

        $dir = $historyRoot . (int) $bot->id . '/';
        if (!is_dir($dir) && !mkdir($dir, DIR_WRITE_MODE, true) && !is_dir($dir)) {
            log_message('error', 'BOT history folder could not be created: ' . $dir);
            return false;
        }

        $indexPath = $dir . 'index.html';
        if (!file_exists($indexPath)) {
            write_file($indexPath, '<!DOCTYPE html><html><head><title>403 Forbidden</title></head><body><p>Directory access is forbidden.</p></body></html>');
        }

        $max = $this->db->select_max('version')->where('bot_id', (int) $bot->id)->get('externalBotApiHistory')->row();
        $version = ($max && $max->version) ? ((int) $max->version + 1) : 1;
        $storedName = 'v' . $version . '_' . date('Ymd_His') . '.txt';
        $written = file_put_contents($dir . $storedName, $code);
        if ($written === false) {
            log_message('error', 'BOT history file could not be written: ' . $dir . $storedName);
            return false;
        }

        $historyRow = array(
            'bot_id' => (int) $bot->id,
            'version' => $version,
            'file_name' => (int) $bot->id . '/' . $storedName,
            'action' => $action,
            'user_id' => (int) $userId,
            'description' => $description,
            'bot_type' => $botType,
            'created_at' => $createdAt ? $createdAt : date('Y-m-d H:i:s'),
        );
        $comment = $this->botVersionComment($comment);
        if ($comment !== '' && $this->db->field_exists('comment', 'externalBotApiHistory')) {
            $historyRow['comment'] = $comment;
        }

        $dbDebug = $this->db->db_debug;
        $this->db->db_debug = false;
        $saved = $this->db->insert('externalBotApiHistory', $historyRow);
        $dbError = $this->db->error();
        $this->db->db_debug = $dbDebug;
        if (!$saved) {
            @unlink($dir . $storedName);
            log_message('error', 'BOT history row could not be saved: ' . ($dbError['message'] ?? ''));
            return false;
        }

        return $version;
    }

    private function recordBotCodeRevision($bot, $previousCode, $newCode, $description, $botType, $comment = '')
    {
        $comment = $this->botVersionComment($comment);
        $latest = $this->latestBotHistory($bot->id);
        if (!$latest) {
            $baseline = $previousCode !== null ? $previousCode : $newCode;
            $baselineUser = !empty($bot->user_id) ? (int) $bot->user_id : (int) $this->user_id;
            $baselineAt = !empty($bot->created_at) ? $bot->created_at : date('Y-m-d H:i:s');
            $baselineComment = ($baseline === $newCode) ? $comment : '';
            $this->appendBotCodeHistory($bot, $baseline, 'created', $baselineUser, $baselineAt, $bot->description, $bot->bot_type, $baselineComment);
            if ($baseline === $newCode) {
                return;
            }
        } else {
            $latestCode = $this->readBotHistoryCode($latest->file_name);
            if ($latestCode !== null && $latestCode === $newCode) {
                return;
            }
        }

        $this->appendBotCodeHistory($bot, $newCode, 'updated', (int) $this->user_id, date('Y-m-d H:i:s'), $description, $botType, $comment);
    }

    private function ensureBotHistoryBaseline($bot)
    {
        if ($this->latestBotHistory($bot->id)) {
            return;
        }

        $live = rtrim(FCPATH, '/\\') . '/uploads/botApis/' . $bot->name;
        if (!is_file($live)) {
            return;
        }

        $code = file_get_contents($live);
        if ($code === false) {
            return;
        }

        $userId = !empty($bot->user_id) ? (int) $bot->user_id : 0;
        $when = !empty($bot->created_at) ? $bot->created_at : date('Y-m-d H:i:s');
        $this->appendBotCodeHistory($bot, $code, 'created', $userId, $when, $bot->description, $bot->bot_type);
    }

    private function botHistoryUserName($userId)
    {
        $userId = (int) $userId;
        if ($userId <= 0) {
            return 'Unknown';
        }

        $user = $this->db->select('firstname, lastname')->get_where('users', array('user_id' => $userId))->row();
        if (!$user) {
            return 'Unknown';
        }

        $name = trim($user->firstname . ' ' . $user->lastname);
        return $name !== '' ? $name : 'Unknown';
    }

    private function externalBotFileStem($fileName)
    {
        $base = preg_replace('/\.txt$/i', '', (string) $fileName);
        $stem = preg_replace('/\d{8}_\d{6}(_\d+)?$/', '', (string) $base);
        $stem = strtolower(preg_replace('/[^A-Za-z0-9_]/', '', (string) $stem));

        return $stem;
    }

    private function externalBotFileNameFromDisplay($displayName, $currentName)
    {
        $newStem = $this->externalBotFileStem(str_replace(' ', '_', (string) $displayName));
        if ($newStem === '') {
            $newStem = 'bot';
        }
        if ($newStem === $this->externalBotFileStem($currentName)) {
            return $currentName;
        }

        return $this->nextBotFileName($newStem . '.txt');
    }

    private function renameExternalBotFile($currentName, $newName)
    {
        if ($currentName === $newName) {
            return true;
        }

        $dir = rtrim(FCPATH, '/\\') . '/uploads/botApis/';
        $from = $dir . $currentName;
        $to = $dir . $newName;
        if (!is_file($from)) {
            return true;
        }

        return rename($from, $to);
    }

    private function nextBotFileName($currentName)
    {
        $base = preg_replace('/\.txt$/i', '', (string) $currentName);
        $base = preg_replace('/\d{8}_\d{6}$/', '', $base);
        $base = strtolower(preg_replace('/[^A-Za-z0-9_]/', '', (string) $base));
        if ($base === '') {
            $base = 'bot';
        }
        $base = substr($base, 0, 120);

        $savePath = rtrim(FCPATH, '/\\') . '/uploads/botApis/';
        for ($i = 0; $i < 20; $i++) {
            $name = $base . date('Ymd_His') . ($i ? '_' . $i : '') . '.txt';
            $taken = is_file($savePath . $name) || $this->db->where('name', $name)->count_all_results('externalBotApi') > 0;
            if (!$taken) {
                return $name;
            }
        }

        return $base . date('Ymd_His') . '_' . random_int(1000, 9999) . '.txt';
    }

    private function makeDagRunId()
    {
        return 'bot_' . date('YmdHis') . '_' . bin2hex(random_bytes(4));
    }

    private function triggerExternalBotDag($bot, $dagRunId)
    {
        $payload = array(
            'dag_run_id' => $dagRunId,
            'conf' => array(
                'dfos_file_path' => base_url('uploads/botApis/' . $bot->name),
                'url' => site_url(),
                'php_dag_id' => str_replace('.txt', '', $bot->name),
                'date' => date('Y_m_d'),
                'description' => $bot->description ?? '',
                'user_id' => $this->user_id ?? 0,
                'company_id' => $this->company_id ?? 0,
            ),
        );
        $jsonData = json_encode($payload);

        $burl = $this->externalBotAirflowBaseUrl($bot->bot_type);
        $url = $burl . $this->externalBotCreatorDagRunsPath($bot->bot_type);

        $botEngineCreds = $this->getBotEngineCredentials();
        $apiUser = $botEngineCreds['username'];
        $apiPass = $botEngineCreds['password'];
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_ENCODING, '');
        curl_setopt($ch, CURLOPT_MAXREDIRS, 10);
        curl_setopt($ch, CURLOPT_TIMEOUT, 0);
        curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
        curl_setopt($ch, CURLOPT_USERPWD, "$apiUser:$apiPass");
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonData);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));

        $response = curl_exec($ch);
        if (curl_errno($ch)) {
            $errorMsg = curl_error($ch);
            curl_close($ch);
            log_message('error', 'BOT history deploy DAG API error: ' . $errorMsg);
            return array('ok' => false, 'message' => $errorMsg);
        }
        curl_close($ch);

        $result = json_decode($response, true);
        if (isset($result['dag_run_id'])) {
            return array('ok' => true, 'message' => $result['dag_run_id']);
        }

        log_message('error', 'BOT history deploy DAG API response: ' . $response);
        return array('ok' => false, 'message' => 'The bot service did not accept this code.');
    }

    public function botExternalAPIHistory()
    {
        if (!$this->canAccessExternalBotApi()) {
            $this->jsonBotHistory(array('success' => false, 'message' => 'Access forbidden.'), 403);
        }
        if (!$this->db->table_exists('externalBotApiHistory')) {
            $this->jsonBotHistory(array('success' => false, 'message' => 'Code history is not available yet.'));
        }

        $bot = $this->findAccessibleBot((int) $this->input->post('bot_id'));
        if (!$bot) {
            $this->jsonBotHistory(array('success' => false, 'message' => 'Bot was not found.'));
        }

        $this->ensureBotHistoryBaseline($bot);

        $rows = $this->db->query(
            'SELECT h.*, TRIM(CONCAT(IFNULL(u.firstname, ""), " ", IFNULL(u.lastname, ""))) AS user_name
             FROM externalBotApiHistory h
             LEFT JOIN users u ON u.user_id = h.user_id
             WHERE h.bot_id = ?
             ORDER BY h.version DESC',
            array((int) $bot->id)
        )->result();

        $items = array();
        foreach ($rows as $row) {
            $userName = trim((string) $row->user_name);
            $fileParts = explode('/', (string) $row->file_name);
            $items[] = array(
                'id' => (int) $row->id,
                'version' => (int) $row->version,
                'action' => $row->action === 'created' ? 'Created' : 'Updated',
                'user_name' => $userName !== '' ? $userName : 'Unknown',
                'created_at' => $this->formatBotHistoryDate($row->created_at),
                'file_name' => end($fileParts),
                'comment' => isset($row->comment) ? (string) $row->comment : '',
            );
        }

        $fileParts = explode('.', (string) $bot->name);
        $this->jsonBotHistory(array(
            'success' => true,
            'bot_name' => $fileParts[0],
            'created_by' => $this->botHistoryUserName($bot->user_id),
            'created_at' => $this->formatBotHistoryDate($bot->created_at),
            'items' => $items,
        ));
    }

    public function botExternalAPIHistoryCode()
    {
        if (!$this->canAccessExternalBotApi()) {
            $this->jsonBotHistory(array('success' => false, 'message' => 'Access forbidden.'), 403);
        }

        $history = $this->findAccessibleHistory((int) $this->input->post('history_id'));
        if (!$history) {
            $this->jsonBotHistory(array('success' => false, 'message' => 'History version was not found.'));
        }

        $code = $this->readBotHistoryCode($history->file_name);
        if ($code === null) {
            $this->jsonBotHistory(array('success' => false, 'message' => 'Code file for this version is missing.'));
        }
        if (!mb_check_encoding($code, 'UTF-8')) {
            $code = mb_convert_encoding($code, 'UTF-8', 'UTF-8, ISO-8859-1, Windows-1252');
        }

        $this->jsonBotHistory(array(
            'success' => true,
            'history_id' => (int) $history->id,
            'version' => (int) $history->version,
            'code' => $code,
        ));
    }

    private function defaultExternalBotStarterCode($botType = '')
    {
        $typeLabel = trim(str_replace(array("\r", "\n"), ' ', (string) $botType));
        if ($typeLabel === '') {
            $typeLabel = 'Unknown';
        }

        // Per-type starter bodies can replace the hello-world sample below.
        return '# Bot type: ' . $typeLabel . "\n"
            . '# Sample starter code for this DAG type. Replace this with your bot logic.' . "\n"
            . "print(\"hello world\")\n";
    }

    private function getBotEngineCredentials()
    {
        $this->config->load('integrations', true);

        return array(
            'username' => $this->config->item('bot_engine_username', 'integrations'),
            'password' => $this->config->item('bot_engine_password', 'integrations'),
        );
    }

    private function externalBotAirflowBaseUrl($botType = '')
    {
        return external_bot_airflow_base_url($botType);
    }

    private function firstExternalBotTypeValue($botType)
    {
        if (!is_array($botType)) {
            return trim((string) $botType);
        }

        $preferred = '';
        foreach ($botType as $candidate) {
            $value = trim((string) $candidate);
            if ($value === 'Machine Offline Alert') {
                return $value;
            }
            if ($value !== '') {
                $preferred = $value;
            }
        }

        return $preferred;
    }

    private function normalizeExternalBotCreatorType($botType, $mainType = '')
    {
        $botType = $this->firstExternalBotTypeValue($botType);
        $mainType = trim((string) $mainType);
        if (strcasecmp($botType, 'Machine Offline Alert') === 0) {
            return 'Machine Offline Alert';
        }
        if ($mainType === 'IoT' && $botType === 'On Submission') {
            return '';
        }

        return $botType;
    }

    private function externalBotCreatorDagRunsPath($botType, $mainType = '')
    {
        $botType = $this->normalizeExternalBotCreatorType($botType, $mainType);
        if ($botType === 'Machine Offline Alert') {
            return 'api/v1/dags/universal_standard_automatic_dag_creator_iot_schedule_no_data_alert_v5_1/dagRuns';
        }
        if ($botType === 'Auto Run') {
            return 'api/v1/dags/universal_standard_automatic_dag_creator_manex_process_schedule_v5_1/dagRuns';
        }
        if ($botType === 'On Submission') {
            return 'api/v1/dags/dag_creator_process_on_submission_v1/dagRuns';
        }
        if ($botType === 'Iot' || $botType === 'IoT' || $botType === 'Ems') {
            return 'api/v1/dags/dag_creator_trial_v4_2_iot_schedule_ems/dagRuns';
        }

        return 'api/v1/dags/dag_creator_trial_v3_2/dagRuns';
    }

    private function externalBotCreatorDagId($botType)
    {
        if (!preg_match('#dags/([A-Za-z0-9_-]+)/dagRuns#', $this->externalBotCreatorDagRunsPath($botType), $matches)) {
            return '';
        }

        return $matches[1];
    }

    private function ensureCreatorDagRunIdColumn()
    {
        if ($this->db->field_exists('creator_dag_run_id', 'externalBotApi')) {
            return;
        }

        $this->load->dbforge();
        $this->dbforge->add_column('externalBotApi', array(
            'creator_dag_run_id' => array(
                'type' => 'VARCHAR',
                'constraint' => 80,
                'null' => TRUE,
                'after' => 'dag_run_id',
            ),
        ));
    }

    private function saveExternalBotCreatorRunId($bot, $creatorRunId, $runStatus = null)
    {
        if (empty($bot->id) && empty($bot->dag_run_id)) {
            return;
        }

        $this->ensureCreatorDagRunIdColumn();
        $update = array(
            'creator_dag_run_id' => (string) $creatorRunId,
            'updated_at' => date('Y-m-d H:i:s'),
            'dag_user' => $this->user_id,
        );
        if ($runStatus !== null) {
            $update['run_status'] = (int) $runStatus;
        }
        if (!empty($bot->id)) {
            $this->db->where('id', (int) $bot->id);
        } else {
            $this->db->where('dag_run_id', $bot->dag_run_id);
        }
        $this->db->update('externalBotApi', $update);
    }

    private function markExternalBotDeployFailed($bot)
    {
        $this->db->where('id', (int) $bot->id);
        $this->db->update('externalBotApi', array(
            'updated_at' => date('Y-m-d H:i:s'),
            'run_status' => 5,
            'dag_user' => $this->user_id,
        ));
    }

    private function failExternalBotDeploy($bot, $message)
    {
        $this->markExternalBotDeployFailed($bot);
        return array(
            'success' => true,
            'state' => 'failed',
            'reload' => true,
            'message' => $message,
        );
    }

    private function keepExternalBotDeploying($message)
    {
        return array(
            'success' => true,
            'state' => 'running',
            'reload' => false,
            'message' => $message,
        );
    }

    private function refreshPendingExternalBotDeploys($bots)
    {
        if (!is_array($bots)) {
            return;
        }
        foreach ($bots as $bot) {
            if ((int) $bot->run_status === 1) {
                $this->syncExternalBotCreatorRun($bot);
            }
        }
    }

    private function finishExternalBotDeployIfDagExists($bot)
    {
        $phpDagId = str_replace('.txt', '', (string) $bot->name);
        if ($phpDagId === '' || !preg_match('/^[A-Za-z0-9_-]+$/', $phpDagId)) {
            return $this->keepExternalBotDeploying('Waiting for the bot DAG id.');
        }

        $check = $this->airflowGetJson('api/v1/dags/' . rawurlencode($phpDagId), 20, $bot->bot_type);
        if (empty($check['ok']) || empty($check['data']['dag_id'])) {
            return $this->keepExternalBotDeploying('Creator succeeded. Waiting for the new DAG to appear.');
        }

        $isPaused = !empty($check['data']['is_paused']);
        $runStatus = $isPaused ? 3 : 2;
        $this->db->where('id', (int) $bot->id);
        $this->db->update('externalBotApi', array(
            'updated_at' => date('Y-m-d H:i:s'),
            'run_status' => $runStatus,
            'dag_user' => $this->user_id,
        ));

        return array(
            'success' => true,
            'state' => $isPaused ? 'paused' : 'active',
            'reload' => true,
            'message' => $isPaused ? 'DAG is created and paused.' : 'DAG is created and active.',
        );
    }

    private function syncExternalBotCreatorRun($bot)
    {
        $this->ensureCreatorDagRunIdColumn();
        $creatorRunId = isset($bot->creator_dag_run_id) ? trim((string) $bot->creator_dag_run_id) : '';
        if ($creatorRunId === '') {
            return $this->keepExternalBotDeploying('Waiting for the creator run id.');
        }

        $creatorDagId = $this->externalBotCreatorDagId($bot->bot_type);
        if ($creatorDagId === '') {
            return $this->keepExternalBotDeploying('Waiting for the creator DAG.');
        }

        $result = $this->airflowGetJson(
            'api/v1/dags/' . rawurlencode($creatorDagId) . '/dagRuns/' . rawurlencode($creatorRunId),
            20,
            $bot->bot_type
        );
        if (empty($result['ok'])) {
            return $this->keepExternalBotDeploying('Waiting for the creator run.');
        }

        $state = strtolower((string) ($result['data']['state'] ?? ''));
        if ($state === 'failed' || $state === 'upstream_failed') {
            return $this->failExternalBotDeploy($bot, 'Creator DAG failed. You can deploy again.');
        }
        if ($state !== 'success') {
            return $this->keepExternalBotDeploying('Creator DAG is still running.');
        }

        return $this->finishExternalBotDeployIfDagExists($bot);
    }

    private function fetchAirflowDagRunTotals($bots)
    {
        $jobs = array();
        foreach ($bots as $bot) {
            $dagId = str_replace('.txt', '', (string) $bot->name);
            if (!preg_match('/^[A-Za-z0-9_-]+$/', $dagId)) {
                continue;
            }
            $jobs[(int) $bot->id] = array(
                'dag_id' => $dagId,
                'bot_type' => isset($bot->bot_type) ? (string) $bot->bot_type : '',
            );
        }
        if (!$jobs) {
            return array();
        }

        $botEngineCreds = $this->getBotEngineCredentials();
        $apiUser = $botEngineCreds['username'];
        $apiPass = $botEngineCreds['password'];
        $queries = array(
            'total' => '',
            'success' => 'success',
            'failed' => 'failed',
        );
        $multi = curl_multi_init();
        $handles = array();

        foreach ($jobs as $botId => $job) {
            $base = $this->externalBotAirflowBaseUrl($job['bot_type']);
            foreach ($queries as $key => $state) {
                $url = $base . 'api/v1/dags/' . rawurlencode($job['dag_id']) . '/dagRuns?limit=1';
                if ($state !== '') {
                    $url .= '&state=' . rawurlencode($state);
                }
                $ch = curl_init($url);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_ENCODING, '');
                curl_setopt($ch, CURLOPT_MAXREDIRS, 3);
                curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
                curl_setopt($ch, CURLOPT_TIMEOUT, 8);
                curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
                curl_setopt($ch, CURLOPT_USERPWD, "$apiUser:$apiPass");
                curl_setopt($ch, CURLOPT_HTTPGET, true);
                curl_setopt($ch, CURLOPT_HTTPHEADER, array('Accept: application/json'));
                curl_multi_add_handle($multi, $ch);
                $handles[] = array('ch' => $ch, 'bot_id' => $botId, 'key' => $key);
            }
        }

        $running = null;
        do {
            $status = curl_multi_exec($multi, $running);
            if ($running) {
                curl_multi_select($multi, 1.0);
            }
        } while ($running && $status === CURLM_OK);

        $counts = array();
        foreach ($handles as $handle) {
            $ch = $handle['ch'];
            $botId = $handle['bot_id'];
            $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $body = curl_multi_getcontent($ch);
            if (!isset($counts[$botId])) {
                $counts[$botId] = array('total' => null, 'success' => null, 'failed' => null, 'ok' => false);
            }
            if ($httpCode === 200) {
                $payload = json_decode($body, true);
                $counts[$botId][$handle['key']] = (is_array($payload) && isset($payload['total_entries'])) ? (int) $payload['total_entries'] : 0;
                $counts[$botId]['ok'] = true;
            }
            curl_multi_remove_handle($multi, $ch);
            curl_close($ch);
        }
        curl_multi_close($multi);

        $items = array();
        foreach ($jobs as $botId => $job) {
            if (empty($counts[$botId]['ok']) || $counts[$botId]['total'] === null) {
                $items[] = array('bot_id' => $botId, 'available' => false);
                continue;
            }
            $items[] = array(
                'bot_id' => $botId,
                'available' => true,
                'total' => (int) $counts[$botId]['total'],
                'success_count' => $counts[$botId]['success'] === null ? 0 : (int) $counts[$botId]['success'],
                'failed_count' => $counts[$botId]['failed'] === null ? 0 : (int) $counts[$botId]['failed'],
            );
        }

        return $items;
    }

    public function botDagPerformance()
    {
        if (!$this->canAccessExternalBotApi()) {
            $this->jsonBotHistory(array('success' => false, 'message' => 'Access forbidden.'), 403);
        }

        $ids = $this->input->post('bot_ids');
        if (!is_array($ids)) {
            $ids = array();
        }
        $ids = array_slice(array_values(array_unique(array_filter(array_map('intval', $ids)))), 0, 50);
        $bots = array();
        foreach ($ids as $id) {
            $bot = $this->findAccessibleBot($id);
            if ($bot) {
                $bots[] = $bot;
            }
        }

        // Release the session before the Airflow calls so the rest of the page stays usable.
        session_write_close();

        $this->jsonBotHistory(array(
            'success' => true,
            'items' => $this->fetchAirflowDagRunTotals($bots),
        ));
    }

    private function externalBotAirflowAuth($botType = '')
    {
        $botEngineCreds = $this->getBotEngineCredentials();

        return array(
            'base' => $this->externalBotAirflowBaseUrl($botType),
            'user' => $botEngineCreds['username'],
            'pass' => $botEngineCreds['password'],
        );
    }

    private function airflowDagIdFromBot($bot)
    {
        $dagId = str_replace('.txt', '', (string) $bot->name);
        if (!preg_match('/^[A-Za-z0-9_-]+$/', $dagId)) {
            return '';
        }

        return $dagId;
    }

    private function airflowGetJson($path, $timeout = 20, $botType = '')
    {
        $auth = $this->externalBotAirflowAuth($botType);
        $url = rtrim($auth['base'], '/') . '/' . ltrim($path, '/');
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_ENCODING, '');
        curl_setopt($ch, CURLOPT_MAXREDIRS, 3);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
        curl_setopt($ch, CURLOPT_TIMEOUT, (int) $timeout);
        curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
        curl_setopt($ch, CURLOPT_USERPWD, $auth['user'] . ':' . $auth['pass']);
        curl_setopt($ch, CURLOPT_HTTPGET, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array('Accept: application/json'));
        $body = curl_exec($ch);
        $error = curl_error($ch);
        $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($body === false) {
            return array('ok' => false, 'status' => 0, 'data' => null, 'message' => $error !== '' ? $error : 'Airflow request failed.');
        }

        $decoded = json_decode($body, true);
        if ($httpCode !== 200 || !is_array($decoded)) {
            $message = 'Airflow returned HTTP ' . $httpCode . '.';
            if (is_array($decoded) && !empty($decoded['detail'])) {
                $message = is_string($decoded['detail']) ? $decoded['detail'] : $message;
            } elseif (is_array($decoded) && !empty($decoded['title'])) {
                $message = (string) $decoded['title'];
            }

            return array('ok' => false, 'status' => $httpCode, 'data' => $decoded, 'message' => $message);
        }

        return array('ok' => true, 'status' => $httpCode, 'data' => $decoded, 'message' => '');
    }

    private function formatAirflowDate($value)
    {
        if ($value === null || $value === '') {
            return '';
        }

        $time = strtotime((string) $value);
        if ($time === false) {
            return (string) $value;
        }

        return date('d M, Y', $time) . ' | ' . date('h:i A', $time);
    }

    private function humanizeAirflowDuration($seconds)
    {
        $seconds = (int) $seconds;
        if ($seconds < 60) {
            return $seconds . 's';
        }
        $minutes = (int) floor($seconds / 60);
        $remain = $seconds % 60;
        if ($minutes < 60) {
            return $remain === 0 ? $minutes . 'm' : $minutes . 'm ' . $remain . 's';
        }
        $hours = (int) floor($minutes / 60);
        $minutes = $minutes % 60;
        return $minutes === 0 ? $hours . 'h' : $hours . 'h ' . $minutes . 'm';
    }

    private function formatAirflowDuration($start, $end)
    {
        $startTs = ($start !== null && $start !== '') ? strtotime((string) $start) : false;
        if ($startTs === false) {
            return '—';
        }
        $endTs = ($end !== null && $end !== '') ? strtotime((string) $end) : false;
        if ($endTs === false) {
            $endTs = time();
        }

        return $this->humanizeAirflowDuration(max(0, $endTs - $startTs));
    }

    private function airflowErrorMessage($httpCode, $decoded, $fallback)
    {
        if (is_array($decoded) && isset($decoded['detail']) && is_string($decoded['detail']) && $decoded['detail'] !== '') {
            return $decoded['detail'];
        }
        if (is_array($decoded) && !empty($decoded['title'])) {
            return (string) $decoded['title'];
        }
        if ($fallback !== '') {
            return $fallback;
        }

        return 'Airflow returned HTTP ' . (int) $httpCode . '.';
    }

    private function isAirflowTaskId($taskId)
    {
        return is_string($taskId) && preg_match('/^[A-Za-z0-9._-]+$/', $taskId) === 1;
    }

    private function isAirflowDagRunId($dagRunId)
    {
        $dagRunId = (string) $dagRunId;
        return $dagRunId !== '' && strpos($dagRunId, '/') === false && strpos($dagRunId, '..') === false;
    }

    private function airflowPostJson($path, $payload, $timeout = 20, $botType = '')
    {
        $auth = $this->externalBotAirflowAuth($botType);
        $url = rtrim($auth['base'], '/') . '/' . ltrim($path, '/');
        $bodyJson = json_encode($payload, JSON_UNESCAPED_SLASHES);
        if ($bodyJson === false) {
            return array('ok' => false, 'status' => 0, 'data' => null, 'message' => 'Unable to encode the Airflow request.');
        }

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_ENCODING, '');
        curl_setopt($ch, CURLOPT_MAXREDIRS, 3);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
        curl_setopt($ch, CURLOPT_TIMEOUT, (int) $timeout);
        curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
        curl_setopt($ch, CURLOPT_USERPWD, $auth['user'] . ':' . $auth['pass']);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $bodyJson);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            'Accept: application/json',
            'Content-Type: application/json',
        ));
        $body = curl_exec($ch);
        $error = curl_error($ch);
        $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($body === false) {
            return array('ok' => false, 'status' => 0, 'data' => null, 'message' => $error !== '' ? $error : 'Airflow request failed.');
        }

        $decoded = json_decode($body, true);
        if (!in_array($httpCode, array(200, 201), true) || ($body !== '' && !is_array($decoded))) {
            return array(
                'ok' => false,
                'status' => $httpCode,
                'data' => $decoded,
                'message' => $this->airflowErrorMessage($httpCode, $decoded, $error),
            );
        }

        return array('ok' => true, 'status' => $httpCode, 'data' => is_array($decoded) ? $decoded : array(), 'message' => '');
    }

    private function airflowTriggerDagRun($dagId, $botType = '')
    {
        $path = 'api/v1/dags/' . rawurlencode($dagId) . '/dagRuns';
        $runId = 'manual__testrun__' . date('Ymd_His');
        $stamp = gmdate('Y-m-d\TH:i:s\Z');
        $payloads = array(
            array('dag_run_id' => $runId, 'conf' => array('source' => 'bot_runs_test')),
            array('dag_run_id' => $runId, 'execution_date' => $stamp, 'conf' => array('source' => 'bot_runs_test')),
            array('dag_run_id' => $runId, 'logical_date' => $stamp, 'conf' => array('source' => 'bot_runs_test')),
        );
        $last = array('ok' => false, 'message' => 'Unable to trigger this bot.', 'data' => null);
        foreach ($payloads as $payload) {
            $last = $this->airflowPostJson($path, $payload, 20, $botType);
            if ($last['ok']) {
                return $last;
            }
        }

        return $last;
    }

    private function airflowTaskTryCount($task)
    {
        $tryNumber = (int) ($task['try_number'] ?? 0);
        return $tryNumber > 0 ? $tryNumber : 1;
    }

    private function mapAirflowTaskInstance($task)
    {
        $taskId = (string) ($task['task_id'] ?? '');
        $tryCount = $this->airflowTaskTryCount($task);
        $tries = array();
        for ($i = 1; $i <= $tryCount; $i++) {
            $tries[] = $i;
        }

        return array(
            'task_id' => $taskId,
            'state' => (string) ($task['state'] ?? ''),
            'try_number' => $tryCount,
            'tries' => $tries,
            'start_date' => $this->formatAirflowDate($task['start_date'] ?? ''),
            'end_date' => $this->formatAirflowDate($task['end_date'] ?? ''),
            'duration' => $this->formatAirflowDuration($task['start_date'] ?? '', $task['end_date'] ?? ''),
            'execution_date' => (string) ($task['execution_date'] ?? ''),
        );
    }

    private function airflowListTaskInstances($dagId, $dagRunId, $botType = '')
    {
        $path = 'api/v1/dags/' . rawurlencode($dagId)
            . '/dagRuns/' . rawurlencode($dagRunId)
            . '/taskInstances';
        $result = $this->airflowGetJson($path, 20, $botType);
        if (!$result['ok']) {
            return $result;
        }

        $tasks = isset($result['data']['task_instances']) && is_array($result['data']['task_instances'])
            ? $result['data']['task_instances']
            : array();
        $items = array();
        foreach ($tasks as $task) {
            $taskId = (string) ($task['task_id'] ?? '');
            if (!$this->isAirflowTaskId($taskId)) {
                continue;
            }
            $items[] = $this->mapAirflowTaskInstance($task);
        }

        $result['items'] = $items;
        return $result;
    }

    private function airflowClearTasks($dagId, $dagRunId, $taskIds, $executionDate, $botType = '')
    {
        $path = 'api/v1/dags/' . rawurlencode($dagId) . '/clearTaskInstances';
        $attempts = array(
            array(
                'dry_run' => false,
                'task_ids' => array_values($taskIds),
                'dag_run_id' => $dagRunId,
                'only_failed' => false,
                'only_running' => false,
                'reset_dag_runs' => true,
            ),
            array(
                'dry_run' => false,
                'task_ids' => array_values($taskIds),
                'start_date' => $executionDate,
                'end_date' => $executionDate,
                'only_failed' => false,
                'reset_dag_runs' => true,
            ),
            array(
                'dry_run' => false,
                'start_date' => $executionDate,
                'end_date' => $executionDate,
                'only_failed' => false,
                'reset_dag_runs' => true,
            ),
        );

        $last = array('ok' => false, 'message' => 'Unable to rerun this task.');
        foreach ($attempts as $body) {
            if (isset($body['start_date']) && $body['start_date'] === '') {
                continue;
            }
            $last = $this->airflowPostJson($path, $body, 20, $botType);
            if ($last['ok']) {
                return $last;
            }
        }

        return $last;
    }

    private function requireAccessibleBotDagRun()
    {
        if (!$this->canAccessExternalBotApi()) {
            $this->jsonBotHistory(array('success' => false, 'message' => 'Access forbidden.'), 403);
        }

        $bot = $this->findAccessibleBot((int) $this->input->post('bot_id'));
        if (!$bot) {
            $this->jsonBotHistory(array('success' => false, 'message' => 'Bot was not found.'));
        }

        $dagId = $this->airflowDagIdFromBot($bot);
        $dagRunId = trim((string) $this->input->post('dag_run_id'));
        if ($dagId === '' || !$this->isAirflowDagRunId($dagRunId)) {
            $this->jsonBotHistory(array('success' => false, 'message' => 'This bot run is not valid.'));
        }

        return array(
            'dag_id' => $dagId,
            'dag_run_id' => $dagRunId,
            'bot_type' => isset($bot->bot_type) ? (string) $bot->bot_type : '',
        );
    }

    private function latestAirflowDagRuns($dagId, $limit = 5, $botType = '')
    {
        $path = 'api/v1/dags/' . rawurlencode($dagId) . '/dagRuns?limit=50';
        $result = $this->airflowGetJson($path, 20, $botType);
        if (!$result['ok']) {
            return $result;
        }

        $runs = isset($result['data']['dag_runs']) && is_array($result['data']['dag_runs'])
            ? $result['data']['dag_runs']
            : array();
        usort($runs, function ($left, $right) {
            $leftDate = (string) ($left['execution_date'] ?? $left['start_date'] ?? '');
            $rightDate = (string) ($right['execution_date'] ?? $right['start_date'] ?? '');
            return strcmp($rightDate, $leftDate);
        });
        $runs = array_slice($runs, 0, $limit);
        $items = array();
        foreach ($runs as $run) {
            $items[] = array(
                'dag_run_id' => (string) ($run['dag_run_id'] ?? ''),
                'state' => (string) ($run['state'] ?? ''),
                'run_type' => (string) ($run['run_type'] ?? ''),
                'execution_date' => $this->formatAirflowDate($run['execution_date'] ?? ''),
                'start_date' => $this->formatAirflowDate($run['start_date'] ?? ''),
                'end_date' => $this->formatAirflowDate($run['end_date'] ?? ''),
                'duration' => $this->formatAirflowDuration($run['start_date'] ?? '', $run['end_date'] ?? ''),
            );
        }

        $result['items'] = $items;
        return $result;
    }

    private function normalizeAirflowLogText($text)
    {
        $text = (string) $text;
        if ($text === '') {
            return '';
        }

        if ($text[0] === '"' || $text[0] === '[') {
            $decoded = json_decode($text, true);
            if (is_string($decoded)) {
                $text = $decoded;
            } elseif (is_array($decoded)) {
                $text = implode("\n", array_map('strval', $decoded));
            }
        }

        $text = str_replace(array("\r\n", "\r"), "\n", $text);
        $literalBreaks = substr_count($text, '\\n');
        $realBreaks = substr_count($text, "\n");
        if ($literalBreaks > 0 && $literalBreaks >= $realBreaks) {
            $text = str_replace(array('\\r\\n', '\\n', '\\t'), array("\n", "\n", "\t"), $text);
        }

        return $text;
    }

    private function airflowLogContent($payload)
    {
        if (!is_array($payload)) {
            return '';
        }
        if (isset($payload['content']) && is_string($payload['content'])) {
            return $this->normalizeAirflowLogText($payload['content']);
        }
        if (isset($payload['content']) && is_array($payload['content'])) {
            $lines = array();
            foreach ($payload['content'] as $row) {
                if (is_string($row)) {
                    $lines[] = $this->normalizeAirflowLogText($row);
                    continue;
                }
                if (!is_array($row)) {
                    continue;
                }
                $event = isset($row['event']) ? (string) $row['event'] : '';
                $timestamp = isset($row['timestamp']) ? (string) $row['timestamp'] : '';
                $lines[] = $this->normalizeAirflowLogText(trim($timestamp . ' ' . $event));
            }
            return implode("\n", $lines);
        }

        return '';
    }

    private function airflowLogGroupMarker($line)
    {
        if (preg_match('/::group::\s*(.+?)\s*$/', $line, $match)) {
            return array('kind' => 'start', 'title' => trim($match[1]));
        }
        if (preg_match('/(?:^|[\s-])start::\s*(.+?)\s*$/i', $line, $match)) {
            return array('kind' => 'start', 'title' => trim($match[1]));
        }
        if (preg_match('/::endgroup::|(?:^|[\s-])end::\s*$/i', $line)) {
            return array('kind' => 'end', 'title' => '');
        }

        return null;
    }

    private function airflowLogGroupSection($title)
    {
        if (preg_match('/^\s*pre[- ]?(task[- ]?)?execut/i', $title)) {
            return 'pre';
        }
        if (preg_match('/^\s*post[- ]?(task[- ]?)?execut/i', $title)) {
            return 'post';
        }

        return 'body';
    }

    private function extractAirflowGroupedBodyLog($text)
    {
        $kept = array();
        $skipDepth = 0;
        foreach (preg_split("/\n/", $text) as $line) {
            $marker = $this->airflowLogGroupMarker($line);
            if ($marker === null) {
                if ($skipDepth === 0) {
                    $kept[] = $line;
                }
                continue;
            }
            if ($marker['kind'] === 'start') {
                if ($skipDepth > 0) {
                    $skipDepth++;
                    continue;
                }
                if ($this->airflowLogGroupSection($marker['title']) !== 'body') {
                    $skipDepth = 1;
                    continue;
                }
                $kept[] = $line;
                continue;
            }
            if ($skipDepth > 0) {
                $skipDepth--;
                continue;
            }
            $kept[] = $line;
        }

        return implode("\n", $kept);
    }

    private function airflowLogLineIsFrameworkChrome($line)
    {
        $line = trim($line);
        if ($line === '') {
            return false;
        }
        if (strpos($line, '***') === 0) {
            return true;
        }
        if (preg_match('/\{(taskinstance|local_task_job(?:_runner)?|standard_task_runner|task_command|dagbag)\.py:\d+\}/i', $line)) {
            return true;
        }

        return (bool) preg_match('/\b(Dependencies all met|Starting attempt|Exporting (the following )?env vars|Marking task as|Task exited with return code|downstream tasks scheduled)\b/i', $line);
    }

    private function extractAirflowHeuristicBodyLog($text)
    {
        $lines = preg_split("/\n/", $text);
        $start = 0;
        $end = count($lines);
        while ($start < $end && (trim($lines[$start]) === '' || $this->airflowLogLineIsFrameworkChrome($lines[$start]))) {
            $start++;
        }
        while ($end > $start && (trim($lines[$end - 1]) === '' || $this->airflowLogLineIsFrameworkChrome($lines[$end - 1]))) {
            $end--;
        }

        return implode("\n", array_slice($lines, $start, $end - $start));
    }

    private function extractAirflowTaskBodyLog($text)
    {
        $text = $this->normalizeAirflowLogText($text);
        if (trim($text) === '') {
            return $text;
        }

        $body = preg_match('/::group::\s*(pre|post)/i', $text)
            ? $this->extractAirflowGroupedBodyLog($text)
            : $this->extractAirflowHeuristicBodyLog($text);
        $body = trim($body, "\n");
        if (trim($body) === '') {
            return 'No task body log was returned.';
        }

        return $body;
    }

    private function airflowFetchTaskLog($dagId, $dagRunId, $taskId, $tryNumber, $botType = '')
    {
        $basePath = 'api/v1/dags/' . rawurlencode($dagId)
            . '/dagRuns/' . rawurlencode($dagRunId)
            . '/taskInstances/' . rawurlencode($taskId)
            . '/logs/' . $tryNumber;
        $chunks = array();
        $token = '';
        $page = 0;
        while ($page < 20) {
            $path = $basePath . '?full_content=true';
            if ($token !== '') {
                $path .= '&token=' . rawurlencode($token);
            }
            $logResult = $this->airflowGetJson($path, 30, $botType);
            if (!$logResult['ok']) {
                if ($chunks !== array()) {
                    break;
                }
                return $logResult;
            }
            $chunks[] = $this->airflowLogContent($logResult['data']);
            $next = isset($logResult['data']['continuation_token']) && is_string($logResult['data']['continuation_token'])
                ? $logResult['data']['continuation_token']
                : '';
            if ($next === '' || $next === $token) {
                break;
            }
            $token = $next;
            $page += 1;
        }

        return array('ok' => true, 'log' => $this->extractAirflowTaskBodyLog(implode('', $chunks)), 'message' => '');
    }

    private function airflowTaskLogsForRun($dagId, $dagRunId, $botType = '')
    {
        $tasksPath = 'api/v1/dags/' . rawurlencode($dagId)
            . '/dagRuns/' . rawurlencode($dagRunId)
            . '/taskInstances';
        $tasksResult = $this->airflowGetJson($tasksPath, 20, $botType);
        if (!$tasksResult['ok']) {
            return $tasksResult;
        }

        $tasks = isset($tasksResult['data']['task_instances']) && is_array($tasksResult['data']['task_instances'])
            ? $tasksResult['data']['task_instances']
            : array();
        if ($tasks === []) {
            return array('ok' => true, 'log' => 'No task instances were found for this DAG run.', 'message' => '');
        }

        $parts = array();
        foreach ($tasks as $task) {
            $taskId = (string) ($task['task_id'] ?? '');
            if ($taskId === '' || !preg_match('/^[A-Za-z0-9._-]+$/', $taskId)) {
                continue;
            }
            $tryNumber = (int) ($task['try_number'] ?? 1);
            if ($tryNumber < 1) {
                $tryNumber = 1;
            }
            $logResult = $this->airflowFetchTaskLog($dagId, $dagRunId, $taskId, $tryNumber, $botType);
            $body = $logResult['ok'] ? $logResult['log'] : ('Unable to load this task log: ' . $logResult['message']);
            $state = (string) ($task['state'] ?? '');
            $parts[] = array(
                'task_id' => $taskId,
                'try_number' => $tryNumber,
                'state' => $state,
                'body' => $body,
            );
        }

        if ($parts === array()) {
            return array('ok' => true, 'log' => 'No readable task logs were found for this DAG run.', 'message' => '');
        }
        if (count($parts) === 1) {
            return array('ok' => true, 'log' => $parts[0]['body'], 'message' => '');
        }

        $chunks = array();
        foreach ($parts as $part) {
            $label = $part['task_id'] . ' (try ' . $part['try_number'] . ($part['state'] !== '' ? ', ' . $part['state'] : '') . ')';
            $chunks[] = '===== ' . $label . ' =====' . "\n" . $part['body'];
        }

        return array('ok' => true, 'log' => implode("\n\n", $chunks), 'message' => '');
    }

    public function botDagRuns()
    {
        if (!$this->canAccessExternalBotApi()) {
            $this->jsonBotHistory(array('success' => false, 'message' => 'Access forbidden.'), 403);
        }

        $bot = $this->findAccessibleBot((int) $this->input->post('bot_id'));
        if (!$bot) {
            $this->jsonBotHistory(array('success' => false, 'message' => 'Bot was not found.'));
        }

        $dagId = $this->airflowDagIdFromBot($bot);
        if ($dagId === '') {
            $this->jsonBotHistory(array('success' => false, 'message' => 'This bot does not have a valid DAG id.'));
        }

        session_write_close();
        $result = $this->latestAirflowDagRuns($dagId, 5, $bot->bot_type);
        if (!$result['ok']) {
            $this->jsonBotHistory(array('success' => false, 'message' => $result['message']));
        }

        $this->jsonBotHistory(array(
            'success' => true,
            'dag_id' => $dagId,
            'items' => $result['items'],
        ));
    }

    public function botDagRunLog()
    {
        if (!$this->canAccessExternalBotApi()) {
            $this->jsonBotHistory(array('success' => false, 'message' => 'Access forbidden.'), 403);
        }

        $bot = $this->findAccessibleBot((int) $this->input->post('bot_id'));
        if (!$bot) {
            $this->jsonBotHistory(array('success' => false, 'message' => 'Bot was not found.'));
        }

        $dagId = $this->airflowDagIdFromBot($bot);
        $dagRunId = trim((string) $this->input->post('dag_run_id'));
        if ($dagId === '' || $dagRunId === '' || strpos($dagRunId, '/') !== false || strpos($dagRunId, '..') !== false) {
            $this->jsonBotHistory(array('success' => false, 'message' => 'This DAG run is not valid.'));
        }

        session_write_close();
        $result = $this->airflowTaskLogsForRun($dagId, $dagRunId, $bot->bot_type);
        if (!$result['ok']) {
            $this->jsonBotHistory(array('success' => false, 'message' => $result['message']));
        }

        $this->jsonBotHistory(array(
            'success' => true,
            'dag_id' => $dagId,
            'dag_run_id' => $dagRunId,
            'log' => $result['log'],
        ));
    }

    public function botDagRunTasks()
    {
        $ctx = $this->requireAccessibleBotDagRun();
        session_write_close();
        $result = $this->airflowListTaskInstances($ctx['dag_id'], $ctx['dag_run_id'], $ctx['bot_type']);
        if (!$result['ok']) {
            $this->jsonBotHistory(array('success' => false, 'message' => $result['message']));
        }

        $this->jsonBotHistory(array(
            'success' => true,
            'dag_id' => $ctx['dag_id'],
            'dag_run_id' => $ctx['dag_run_id'],
            'items' => $result['items'],
        ));
    }

    public function botDagRunTaskLog()
    {
        $ctx = $this->requireAccessibleBotDagRun();
        $taskId = trim((string) $this->input->post('task_id'));
        $tryNumber = (int) $this->input->post('try_number');
        if (!$this->isAirflowTaskId($taskId) || $tryNumber < 1 || $tryNumber > 100) {
            $this->jsonBotHistory(array('success' => false, 'message' => 'This task try is not valid.'));
        }

        session_write_close();
        $result = $this->airflowFetchTaskLog($ctx['dag_id'], $ctx['dag_run_id'], $taskId, $tryNumber, $ctx['bot_type']);
        if (!$result['ok']) {
            $this->jsonBotHistory(array('success' => false, 'message' => $result['message']));
        }

        $this->jsonBotHistory(array(
            'success' => true,
            'dag_id' => $ctx['dag_id'],
            'dag_run_id' => $ctx['dag_run_id'],
            'task_id' => $taskId,
            'try_number' => $tryNumber,
            'log' => $result['log'],
        ));
    }

    public function botDagRunRerun()
    {
        $ctx = $this->requireAccessibleBotDagRun();
        $taskId = trim((string) $this->input->post('task_id'));
        if ($taskId !== '' && !$this->isAirflowTaskId($taskId)) {
            $this->jsonBotHistory(array('success' => false, 'message' => 'This task is not valid.'));
        }

        session_write_close();
        $listed = $this->airflowListTaskInstances($ctx['dag_id'], $ctx['dag_run_id'], $ctx['bot_type']);
        if (!$listed['ok']) {
            $this->jsonBotHistory(array('success' => false, 'message' => $listed['message']));
        }

        $taskIds = array();
        $executionDate = '';
        foreach ($listed['items'] as $item) {
            if ($taskId !== '' && $item['task_id'] !== $taskId) {
                continue;
            }
            $taskIds[] = $item['task_id'];
            if ($executionDate === '' && !empty($item['execution_date'])) {
                $executionDate = $item['execution_date'];
            }
        }
        if ($taskId !== '' && $taskIds === array()) {
            $taskIds[] = $taskId;
        }
        if ($taskIds === array()) {
            $this->jsonBotHistory(array('success' => false, 'message' => 'No task was found to rerun.'));
        }

        $cleared = $this->airflowClearTasks($ctx['dag_id'], $ctx['dag_run_id'], $taskIds, $executionDate, $ctx['bot_type']);
        if (!$cleared['ok']) {
            $this->jsonBotHistory(array('success' => false, 'message' => $cleared['message']));
        }

        $refreshed = $this->airflowListTaskInstances($ctx['dag_id'], $ctx['dag_run_id'], $ctx['bot_type']);
        $this->jsonBotHistory(array(
            'success' => true,
            'dag_id' => $ctx['dag_id'],
            'dag_run_id' => $ctx['dag_run_id'],
            'message' => 'Airflow cleared the task so it can run again.',
            'items' => $refreshed['ok'] ? $refreshed['items'] : $listed['items'],
        ));
    }

    public function botDagRunTest()
    {
        if (!$this->canAccessExternalBotApi()) {
            $this->jsonBotHistory(array('success' => false, 'message' => 'Access forbidden.'), 403);
        }

        $bot = $this->findAccessibleBot((int) $this->input->post('bot_id'));
        if (!$bot) {
            $this->jsonBotHistory(array('success' => false, 'message' => 'Bot was not found.'));
        }

        $dagId = $this->airflowDagIdFromBot($bot);
        if ($dagId === '') {
            $this->jsonBotHistory(array('success' => false, 'message' => 'This bot does not have a valid DAG id.'));
        }

        session_write_close();
        $result = $this->airflowTriggerDagRun($dagId, $bot->bot_type);
        if (!$result['ok']) {
            $this->jsonBotHistory(array('success' => false, 'message' => $result['message']));
        }

        $this->jsonBotHistory(array(
            'success' => true,
            'dag_id' => $dagId,
            'dag_run_id' => (string) (($result['data']['dag_run_id'] ?? '')),
            'state' => (string) (($result['data']['state'] ?? '')),
            'message' => 'A test run was triggered.',
        ));
    }

    private function botRunsReturnUrl()
    {
        $botId = (int) $this->input->post('bot_runs_id');
        if ($botId < 1) {
            return '';
        }
        if (!$this->findAccessibleBot($botId)) {
            return '';
        }

        return site_url('admin/bot_external_api/bot_runs?bot_id=' . $botId);
    }

    private function readLiveBotApiFile($fileName)
    {
        $fileName = str_replace(array('..', '\\'), '', (string) $fileName);
        $fileName = ltrim($fileName, '/');
        if ($fileName === '' || strpos($fileName, '/') !== false) {
            return '';
        }

        $path = FCPATH . 'uploads/botApis/' . $fileName;
        if (!is_file($path)) {
            return '';
        }
        $code = file_get_contents($path);
        return $code === false ? '' : $code;
    }

    public function botRunsPage()
    {
        if (!$this->canAccessExternalBotApi()) {
            show_error('Access Forbidden', 403);
            exit;
        }

        $this->UrlAccessModel->canAcessSettings($this->user_role, 1);
        $bot = $this->findAccessibleBot((int) $this->input->get('bot_id'));
        if (!$bot) {
            show_error('Bot was not found.', 404);
            exit;
        }

        if ((int) $bot->run_status === 1) {
            $this->syncExternalBotCreatorRun($bot);
            $bot = $this->findAccessibleBot((int) $bot->id);
            if (!$bot) {
                show_error('Bot was not found.', 404);
                exit;
            }
        }

        $botCode = $this->readLiveBotApiFile($bot->name);
        if ($botCode === '' && isset($bot->query)) {
            $botCode = (string) $bot->query;
        }

        $this->load->view('module/module_new/bot_runs', array(
            'bot' => $bot,
            'bot_id' => (int) $bot->id,
            'bot_name' => str_replace('.txt', '', (string) $bot->name),
            'bot_file' => (string) $bot->name,
            'bot_code' => $botCode,
            'bot_dag_run_id' => (string) $bot->dag_run_id,
            'bot_description' => (string) $bot->description,
            'bot_type' => (string) $bot->bot_type,
        ));
    }

    public function deployBotHistoryAsNew()
    {
        if (!$this->canAccessExternalBotApi()) {
            $this->jsonBotHistory(array('success' => false, 'message' => 'Access forbidden.'), 403);
        }

        $history = $this->findAccessibleHistory((int) $this->input->post('history_id'));
        if (!$history) {
            $this->jsonBotHistory(array('success' => false, 'message' => 'History version was not found.'));
        }

        $code = $this->readBotHistoryCode($history->file_name);
        if ($code === null) {
            $this->jsonBotHistory(array('success' => false, 'message' => 'Code file for this version is missing.'));
        }
        if ($this->validateCommandSafety($code) === false) {
            $this->jsonBotHistory(array('success' => false, 'message' => 'This version contains a keyword that is not allowed.'));
        }

        $source = $history->bot;
        $newName = $this->nextBotFileName($source->name);
        $dagRunId = $this->makeDagRunId();
        $savePath = rtrim(FCPATH, '/\\') . '/uploads/botApis/';
        if (!is_dir($savePath) && !mkdir($savePath, DIR_WRITE_MODE, true) && !is_dir($savePath)) {
            $this->jsonBotHistory(array('success' => false, 'message' => 'The bot folder could not be created.'));
        }
        if (file_put_contents($savePath . $newName, $code) === false) {
            $this->jsonBotHistory(array('success' => false, 'message' => 'The new bot file could not be saved.'));
        }

        $now = date('Y-m-d H:i:s');
        $dbDebug = $this->db->db_debug;
        $this->db->db_debug = false;
        $savedBot = $this->db->insert('externalBotApi', array(
            'name' => $newName,
            'description' => $source->description,
            'bot_type' => $source->bot_type,
            'query' => $code,
            'user_id' => (int) $this->user_id,
            'company_id' => $this->company_id ?? 0,
            'dag_run_id' => $dagRunId,
            'run_status' => 0,
            'created_at' => $now,
        ));
        $this->db->db_debug = $dbDebug;
        if (!$savedBot) {
            @unlink($savePath . $newName);
            $this->jsonBotHistory(array('success' => false, 'message' => 'The new bot could not be saved.'));
        }
        $newBotId = $this->db->insert_id();
        $newBot = $newBotId ? $this->db->get_where('externalBotApi', array('id' => $newBotId))->row() : null;
        if ($newBot) {
            $sourceComment = isset($history->comment) ? $history->comment : '';
            $this->appendBotCodeHistory($newBot, $code, 'created', (int) $this->user_id, $now, $newBot->description, $newBot->bot_type, $sourceComment);
        }

        $displayName = str_replace('.txt', '', $newName);
        $trigger = $newBot ? $this->triggerExternalBotDag($newBot, $dagRunId) : array('ok' => false, 'message' => 'The new bot record could not be saved.');
        if (!empty($trigger['ok'])) {
            $this->db->where('dag_run_id', $dagRunId);
            $this->db->update('externalBotApi', array(
                'updated_at' => date('Y-m-d H:i:s'),
                'run_status' => 1,
                'dag_user' => $this->user_id,
            ));
            $message = 'Version ' . (int) $history->version . ' was saved and deployed as a new bot: ' . $displayName . '.';
            $this->session->set_flashdata('success', $message);
            $this->jsonBotHistory(array(
                'success' => true,
                'saved' => true,
                'deployed' => true,
                'message' => $message,
                'name' => $displayName,
            ));
        }

        $message = 'Version ' . (int) $history->version . ' was saved as a new bot (' . $displayName . '). Deploy did not complete, so you can deploy it from the list.';
        $this->session->set_flashdata('error', $message);
        $this->jsonBotHistory(array(
            'success' => true,
            'saved' => true,
            'deployed' => false,
            'message' => $message,
            'name' => $displayName,
        ));
    }
    // @bhavesh@18092025 - End Data API

    // @bhavesh@11012026 - Query builder - Start
    public function queryBuilderView()
    {
        $this->UrlAccessModel->canAcessSettings([2,7]); 
        
        $data['module_list'] = $this->ModuleModel->getModulesFromCompanyIds(array('id' => $this->company_id));
        
        $this->load->view("module/module_new/query_builder", $data);
    }
    public function getFormsByModule()
    {
        if ($this->input->is_ajax_request()) {
            $module_id = $this->input->post('module_id');
            $forms = $this->Sitefunction->fetchData("form_via_form_main_forms", ["company_id" => $this->company_id, "module_id"=>$module_id, "is_secondary"=>0, 'fvf_main_form_name !='=>'', "deleted_at"=>"0000-00-00 00:00:00"], "fvf_main_form_id,fvf_main_form_name");
            echo json_encode([
                'status' => 'success',
                'data'  => $forms
            ]);
        } else {
            echo json_encode([
                'status' => 'error',
                'message' => 'Invalid request'
            ]);
        }
    }
    public function getSecondaryForms()
    {
        if ($this->input->is_ajax_request()) {
            $main_form_id = $this->input->post('main_form_id');
            $secondaryForms = $this->Sitefunction->fetchData("form_via_form_main_forms", ["company_id" => $this->company_id, "linked_main_form"=>$main_form_id, "is_secondary"=>1, 'fvf_main_form_name !='=>'', "deleted_at"=>"0000-00-00 00:00:00"], "fvf_main_form_id,fvf_main_form_name");
            echo json_encode([
                'status' => 'success',
                'data'  => $secondaryForms
            ]);
        } else {
            echo json_encode([
                'status' => 'error',
                'message' => 'Invalid request'
            ]);
        }
    }

    // Validate and sanitize form IDs
    function validate_form_id($id) {
        if (!is_numeric($id) || $id <= 0) {
            return false;
        }
        // Verify the ID exists in database
        $query = $this->db->select('fvf_main_form_id')
                        ->from('form_via_form_main_forms')
                        ->where('fvf_main_form_id', $id)
                        ->where('deleted_at', '0000-00-00 00:00:00')
                        ->get();
        return $query->num_rows() > 0 ? intval($id) : false;
    }

    // Validate and sanitize array of form IDs
    function validate_form_ids_array($ids) {
        if (empty($ids) || !is_array($ids)) {
            return [];
        }
        
        $validIds = [];
        foreach ($ids as $id) {
            $validId =  $this->validate_form_id($id);
            if ($validId !== false) {
                $validIds[] = $validId;
            }
        }
        return $validIds;
    }
    // Validate and sanitize form type
    function validate_form_type($type) {
        $allowedTypes = ['audit', 'schedule'];
        return in_array($type, $allowedTypes) ? $type : 'audit';
    }

    private function queryBuilderSkipGenericFields()
    {
        return [
            'main_form_name' => true,
            'user_name' => true,
            'created_at' => true,
        ];
    }

    private function queryBuilderGenericSelect($genericFields, $suffix)
    {
        if (empty($genericFields) || !is_array($genericFields)) {
            return '';
        }

        $skip = $this->queryBuilderSkipGenericFields();
        $parts = [];
        foreach ($genericFields as $field) {
            $field = (string) $field;
            if ($field === '' || isset($skip[$field])) {
                continue;
            }
            $parts[] = 'ANY_VALUE(' . $field . ') AS ' . $field . $suffix;
        }

        return $parts === [] ? '' : implode(', ', $parts);
    }

    private function queryBuilderQuestionColumnName($question, $suffix)
    {
        $columnName = substr($question->question_name, 0, 20) . '_' . $question->question_id . ($suffix ?? '');
        $columnName = preg_replace('/[^A-Za-z0-9_]/', '', str_replace(' ', '_', $columnName));

        return 'question_' . $columnName;
    }

    private function queryBuilderAuditIdWhere($alias, $suffix)
    {
        return "\n                WHERE " . $alias . ".audit_id" . ($suffix ?? '') . " = {audit_id}";
    }

    private function queryBuilderAuditMetaSelect($suffix)
    {
        $suffix = (string) $suffix;
        return "audit_id AS audit_id{$suffix},
                                date_format(ANY_VALUE(created_at), '%Y-%b-%d') as submission_date{$suffix},
                                date_format(ANY_VALUE(proxy_date), '%Y-%b-%d') as proxy_date{$suffix},
                                ANY_VALUE(linked_mainaudit_id) AS linked_mainaudit_id{$suffix},
                                ANY_VALUE(section_repeat_id) AS section_repeat_id{$suffix},
                                ANY_VALUE(user_id) AS user_id{$suffix},
                                ANY_VALUE(user_name) AS submission_user_name{$suffix},
                                ANY_VALUE(main_form_name) AS form_name_submitted{$suffix}";
    }

    public function generateQuery()
    {
        $this->UrlAccessModel->canAcessSettings([2,7]); 

        // Verify AJAX request
        if (!$this->input->is_ajax_request()) {
            return $this->jsonResponse('error', 'Invalid request');
        }

        if ($this->input->is_ajax_request()) {

            $mainFormId         = $this->input->post('main_form');
            $secondaryFormId    = $this->input->post('secondary_form');
            $genericFields      = $this->input->post('generic_fields'); // Array of generic fields to include
            $identify_by        = $this->input->post('identify_by');
            $suffix             = $this->input->post('suffix');
            $form_type          = $this->input->post('form_type'); // 'audit' or 'schedule'
            
            // Validate all inputs
            $mainFormId = $this->validate_form_id($mainFormId);
            if (!$mainFormId) {
                http_response_code(400);
                header('Content-Type: application/json');
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Invalid main form ID' 
                ]);
                return;
            }
            $secondaryFormId = $this->validate_form_ids_array($secondaryFormId);
            $form_type = $this->validate_form_type($form_type);

            $suffix = !empty($suffix) ? '_' . trim($suffix, '_') : '';
            $secondaryFormIds = [];   
            $genericSelect = '';
                     
            if($form_type == 'schedule'){
                //$mainFormName = $this->db->query('SELECT fvf_main_form_name FROM fvf_schedule_combined where fvf_main_form_id = '.$mainFormId)->row()->fvf_main_form_name ?? "";
                $mainForm = $this->Sitefunction->getIdWiseData("form_via_form_main_forms","fvf_main_form_id",$mainFormId);
                $mainFormName = $mainForm->fvf_main_form_name;
                if(empty($mainFormName)){
                    http_response_code(404);
                    header('Content-Type: application/json');
                    echo json_encode([
                        'status' => 'error',
                        'message' => 'Main form not found for the selected schedule form.'
                    ]);
                    return;
                } 

                /* // For schedule form, we will select all fields as is without pivoting as we don't have question_id and answer structure like audit forms. We will just append suffix to all column names to avoid conflicts in case of multiple schedule forms are selected.
                $cond = '';
                $fields = $this->db->list_fields('fvf_schedule_combined');
                foreach ($fields as $field) {
                    $cond .= "\n";
                    // echo $field . "<br>";
                    $columnName = $field . ($suffix ?? '');
                    $columnName = preg_replace('/[^A-Za-z0-9_]/', '_', str_replace(' ', '_', $columnName)); // Sanitize column name
                    $cond .= $field. ' AS ' . $columnName . ',';
                }
                $cond = rtrim($cond, ', ');*/
                $mainFormName = preg_replace('/[^A-Za-z0-9_]/', '_', $mainFormName) . ($suffix ?? '');  // Append suffix if

                //$questionList = $this->db->query('SELECT main_form_name,question_id,question_name FROM fvf_combined where main_form_id = '.$mainFormId.' group by question_id')->result();
                $questionList = $this->db->query('SELECT fvf_main_field_id as question_id, fvf_main_field_name as question_name FROM form_via_form_main_fields where fvf_main_form_id = '.$mainFormId.' and deleted_at = "0000-00-00 00:00:00" ')->result();
                //$scond = '';
                if($secondaryFormId){
                    $scond = ' AND fvf_main_form_id IN ('.implode(',', $secondaryFormId).')';
                    //$getSecondaryForms = $this->db->query('SELECT main_form_id, main_form_name FROM fvf_combined where company_id = '. $this->company_id . $scond .' and linked_main_form = '.$mainFormId.' and deleted_at="0000-00-00 00:00:00" group by main_form_id')->result_array();
                    $getSecondaryForms = $this->db->query('SELECT fvf_main_form_id as main_form_id, fvf_main_form_name as main_form_name FROM form_via_form_main_forms where company_id = '. $this->company_id .' and is_secondary = 1 ' . $scond . ' and linked_main_form = '.$mainFormId.' and deleted_at="0000-00-00 00:00:00" ')->result_array();
                    $secondaryFormIds = array_column($getSecondaryForms, 'main_form_id');
                }
                
                if(empty($questionList)){
                    http_response_code(404);
                    header('Content-Type: application/json');
                    echo json_encode([
                        'status' => 'error',
                        'message' => 'Data not found in the table. Pls do at least one submission for each form of the workflow.'
                    ]);
                    return;
                }

                $genericSelect = $this->queryBuilderGenericSelect($genericFields, $suffix);

                $cond = '';
                foreach($questionList as $question){
                    $columnName = $this->queryBuilderQuestionColumnName($question, $suffix ?? '');
                    $cond .= "
                            MAX(CASE WHEN question_id = ".$question->question_id." THEN answer END) AS `".$columnName."`, ";
                }

                // remove trailing comma and space
                $cond = rtrim($cond, ', ');
                
                // Example dynamic query generation
                $query = "
                    WITH Scheduled AS (
                        SELECT  
                            fvf_schedule_id          AS schedule_id,
                            interval_id              AS schedule_interval_id,
                            fvf_main_form_name       AS schedule_form,
                            fvf_schedule_users       AS schedule_user_id,
                            fvf_schedule_frequency   AS schedule_frequency,
                            fvf_schedule_startdate   AS schedule_startdate,
                            fvf_schedule_enddate     AS schedule_enddate,
                            user_id                  AS user_id,
                            user_name                AS user_name,
                            startdate                AS startdate,
                            enddate                  AS enddate,
                            audit_id                 AS schedule_audit_id
                        FROM `fvf_schedule_combined` 
                        WHERE fvf_main_form_id = ".$mainFormId." 
                        AND schedule_deleted_at='0000-00-00 00:00:00'
                    ),
                    `".$mainFormName."` AS (
                        SELECT 
                            audit_id                                  AS audit_id".($suffix ?? '').",
                            fvf_schedule_interval_id                  AS interval_id".($suffix ?? '').",
                            created_date                              AS audit_date".($suffix ?? '').",
                            DATE_FORMAT(created_at, '%Y-%m-%d')       AS submission_date".($suffix ?? '').",
                            DATE_FORMAT(proxy_date, '%Y-%m-%d')       AS proxy_date".($suffix ?? '').",
                            linked_mainaudit_id                       AS linked_mainaudit_id".($suffix ?? '').",
                            section_repeat_id                         AS section_repeat_id".($suffix ?? '').",
                            user_id                                   AS user_id".($suffix ?? '').",
                            user_name                                 AS submission_user_name".($suffix ?? '').",
                            main_form_name                            AS form_name_submitted".($suffix ?? '').(empty($cond) && empty($genericSelect) ? '' : ', ')."
                            ". ($genericSelect ? ($cond ? $genericSelect.', ' : $genericSelect) : '') ."
                            ".$cond."
                        FROM fvf_combined 
                        WHERE main_form_id = ".$mainFormId." 
                        AND deleted_at = '0000-00-00 00:00:00'
                        GROUP BY audit_id".($suffix ?? '')."
                    )
                ";

                if(!empty($secondaryFormIds)){
                    $query .= ", ";     // Add comma to separate CTEs if there are secondary forms

                    // Loop through secondary forms and create CTEs for each
                    foreach($secondaryFormIds as $index => $secId){
                        $suffixSecondary = $suffix.'_'.($index + 1) ?? '_'.($index + 1); // Append index to suffix for secondary forms
                        // Get the form name for the secondary form ID
                        $secFormName = array_filter($getSecondaryForms, function($item) use ($secId) {
                            return $item['main_form_id'] == $secId;
                        });
                        $secFormName = array_values($secFormName)[0]['main_form_name'] ?? 'secondary_form_'.$secId;
                        $secFormName = preg_replace('/[^A-Za-z0-9_]/', '', str_replace(' ', '_', $secFormName)) . ($suffix ?? '');
                        // Get questions for the secondary form
                        //$questionListSecondary = $this->db->query('SELECT main_form_name,question_id,question_name FROM fvf_combined where main_form_id = '.$secId.' group by question_id')->result();
                        $questionListSecondary = $this->db->query('SELECT fvf_main_field_id as question_id, fvf_main_field_name as question_name FROM form_via_form_main_fields where fvf_main_form_id = '.$secId.' and deleted_at = "0000-00-00 00:00:00" ')->result();
                        
                        if(empty($questionListSecondary)){
                            http_response_code(404);
                            header('Content-Type: application/json');
                            echo json_encode([
                                'status' => 'error',
                                'message' => 'No questions found for the selected secondary form: '.$secFormName
                            ]);
                            return;
                        }

                        $genericSecondarySelect = $this->queryBuilderGenericSelect($genericFields, $suffixSecondary);

                        $condSecondary = '';
                        foreach($questionListSecondary as $question){
                            $columnName = $this->queryBuilderQuestionColumnName($question, $suffixSecondary ?? '');
                            $condSecondary .= "
                            MAX(CASE WHEN question_id = ".$question->question_id." THEN answer END) AS `".$columnName."`, ";
                        }
                        $condSecondary = rtrim($condSecondary, ', ');
                        
                        $query .= "
                    `".$secFormName."` AS (
                        SELECT 
                            audit_id                                  AS audit_id".($suffixSecondary ?? '').",
                            fvf_schedule_interval_id                  AS interval_id".($suffixSecondary ?? '').",
                            created_date                              AS audit_date".($suffixSecondary ?? '').",
                            DATE_FORMAT(created_at, '%Y-%m-%d')       AS submission_date".($suffixSecondary ?? '').",
                            DATE_FORMAT(proxy_date, '%Y-%m-%d')       AS proxy_date".($suffixSecondary ?? '').",
                            linked_mainaudit_id                       AS linked_mainaudit_id".($suffixSecondary ?? '').",
                            section_repeat_id                         AS section_repeat_id".($suffixSecondary ?? '').",
                            user_id                                   AS user_id".($suffixSecondary ?? '').",
                            user_name                                 AS submission_user_name".($suffixSecondary ?? '').",
                            main_form_name                            AS form_name_submitted".($suffixSecondary ?? '').(empty($condSecondary) && empty($genericSecondarySelect) ? '' : ', ')."
                            ". ($genericSecondarySelect ? ($condSecondary ? $genericSecondarySelect.', ' : $genericSecondarySelect) : '') ."
                            ".$condSecondary."
                        FROM fvf_combined 
                        WHERE main_form_id = ".$secId." 
                        AND deleted_at = '0000-00-00 00:00:00'
                        GROUP BY audit_id".($suffixSecondary ?? '')."
                    )
                        ";
                    }
                }

                $query .= "
            SELECT * FROM Scheduled AS t1
                LEFT JOIN `".$mainFormName."` AS t2 ON t1.schedule_interval_id = t2.interval_id".($suffix ?? '');
                //$query .= "\n";
                foreach($secondaryFormIds as $index => $secId){
                    $suffixSecondary = $suffix.'_'.($index + 1) ?? '_'.($index + 1); // Append index to suffix for secondary forms
                    $secFormName = array_filter($getSecondaryForms, function($item) use ($secId) {
                        return $item['main_form_id'] == $secId;
                    });
                    $secFormName = array_values($secFormName)[0]['main_form_name'] ?? 'secondary_form_'.$secId;
                    $secFormName = preg_replace('/[^A-Za-z0-9_]/', '', str_replace(' ', '_', $secFormName)) . ($suffix ?? '');
                    $secondaryFormAlias = 't'.($index + 3); // Alias for secondary form tables (t2, t3, etc.)
                    $query .= " 
                LEFT JOIN `".$secFormName."` AS ".$secondaryFormAlias." ON `".$secondaryFormAlias."`.linked_mainaudit_id".$suffixSecondary." = t2.audit_id".($suffix ?? '');
                    //$query .= "\n";
                }
                $query .= $this->queryBuilderAuditIdWhere('t2', $suffix ?? '');

                http_response_code(200);
                header('Content-Type: application/json');
                echo json_encode([
                    'status' => 'success',
                    'query'  => trim($query)
                ]);
            }else{
                if($identify_by == 'universal_tag'){
                    //$questionList = $this->db->query('SELECT main_form_name,question_id,question_name,universal_tag_question FROM fvf_combined where main_form_id = '.$mainFormId.' and universal_tag_question != "" group by universal_tag_question')->result();
                    $questionList = $this->db->query('SELECT fvf_main_field_id as question_id, fvf_main_field_name as question_name, universal_tag_id as universal_tag_question FROM form_via_form_main_fields where fvf_main_form_id = '.$mainFormId.' and universal_tag_id != "" and deleted_at = "0000-00-00 00:00:00" ')->result();
                } else {
                    //$questionList = $this->db->query('SELECT main_form_name,question_id,question_name FROM fvf_combined where main_form_id = '.$mainFormId.' group by question_id')->result();
                    $questionList = $this->db->query('SELECT fvf_main_field_id as question_id, fvf_main_field_name as question_name FROM form_via_form_main_fields where fvf_main_form_id = '.$mainFormId.' and deleted_at = "0000-00-00 00:00:00" ')->result();
                }
                
                $scond = '';
                if(!empty($secondaryFormId)){
                    $scond = ' AND fvf_main_form_id IN ('.implode(',', $secondaryFormId).')';
                    //$getSecondaryForms = $this->db->query('SELECT main_form_id, main_form_name FROM fvf_combined where company_id = '. $this->company_id . $scond .' and linked_main_form = '.$mainFormId.' and deleted_at="0000-00-00 00:00:00" group by main_form_id')->result_array();
                    $getSecondaryForms = $this->db->query('SELECT fvf_main_form_id as main_form_id, fvf_main_form_name as main_form_name FROM form_via_form_main_forms where company_id = '. $this->company_id .' and is_secondary = 1 ' . $scond . ' and linked_main_form = '.$mainFormId.' and deleted_at="0000-00-00 00:00:00" ')->result_array();
                    $secondaryFormIds = array_column($getSecondaryForms, 'main_form_id');
                }
                
                if(empty($questionList)){
                    http_response_code(404);
                    header('Content-Type: application/json');
                    echo json_encode([
                        'status' => 'error',
                        'message' => 'Data not found in the table. Pls do at least one submission for each form of the workflow.' //'No questions found for the selected form.'
                    ]);
                    return;
                }

                $genericSelect = $this->queryBuilderGenericSelect($genericFields, $suffix);
                
                $cond = '';
                foreach($questionList as $question){
                    $columnName = $this->queryBuilderQuestionColumnName($question, $suffix ?? '');
                    if($identify_by == 'universal_tag'){
                        $cond .= "
                                MAX(CASE WHEN universal_tag_question = ".$question->universal_tag_question." THEN answer END) AS `".$columnName."`, ";
                    } else {
                        $cond .= "
                                MAX(CASE WHEN question_id = ".$question->question_id." THEN answer END) AS `".$columnName."`, ";
                    }
                }
                $mainForm = $this->Sitefunction->getIdWiseData("form_via_form_main_forms","fvf_main_form_id",$mainFormId);
                $mainFormName = $mainForm->fvf_main_form_name;

                // remove trailing comma and space
                $cond = rtrim($cond, ', ');

                // Sanitize main form name to be used as table alias
                $mainFormName = preg_replace('/[^A-Za-z0-9_]/', '', str_replace(' ', '_', $mainFormName)) . ($suffix ?? '');  // Append suffix if provided
                
                // Example dynamic query generation using CTEs for main form and joining with secondary forms if they exist
                $query = "
                            WITH `".$mainFormName."` AS (
                                SELECT
                                ".$this->queryBuilderAuditMetaSelect($suffix ?? '').(empty($cond) && empty($genericSelect) ? '' : ', ')."
                                ". ($genericSelect ? (empty($cond) ? $genericSelect : $genericSelect.', ') : '') ."
                                ".$cond."
                                FROM `fvf_combined`
                                WHERE main_form_id = ".$mainFormId." AND deleted_at='0000-00-00 00:00:00'
                                GROUP BY audit_id".($suffix ?? '')."
                            )
                            ";
                
                // If there are secondary forms, create CTEs for each of them
                if(!empty($secondaryFormIds)){
                    $query .= ", ";     // Add comma to separate CTEs if there are secondary forms

                    // Loop through secondary forms and create CTEs for each
                    foreach($secondaryFormIds as $index => $secId){
                        $suffixSecondary = $suffix.'_'.($index + 1) ?? '_'.($index + 1); // Append index to suffix for secondary forms
                        // Get the form name for the secondary form ID
                        $secFormName = array_filter($getSecondaryForms, function($item) use ($secId) {
                            return $item['main_form_id'] == $secId;
                        });
                        $secFormName = array_values($secFormName)[0]['main_form_name'] ?? 'secondary_form_'.$secId;
                        $secFormName = preg_replace('/[^A-Za-z0-9_]/', '', str_replace(' ', '_', $secFormName)) . ($suffix ?? '');
                        // Get questions for the secondary form
                        if($identify_by == 'universal_tag'){ // If identify_by is universal_tag, fetch universal_tag_question as well
                            //$secondaryQuestionList = $this->db->query('SELECT main_form_name,question_id,question_name,universal_tag_question FROM fvf_combined where main_form_id = '.$secId.' and universal_tag_question != "" group by universal_tag_question')->result();
                            $secondaryQuestionList = $this->db->query('SELECT fvf_main_field_id as question_id, fvf_main_field_name as question_name, universal_tag_id as universal_tag_question FROM form_via_form_main_fields where fvf_main_form_id = '.$secId.' and universal_tag_id != "" and deleted_at = "0000-00-00 00:00:00" ')->result();
                        } else {
                            //$secondaryQuestionList = $this->db->query('SELECT main_form_name,question_id,question_name FROM fvf_combined where main_form_id = '.$secId.' group by question_id')->result();
                            $secondaryQuestionList = $this->db->query('SELECT fvf_main_field_id as question_id, fvf_main_field_name as question_name FROM form_via_form_main_fields where fvf_main_form_id = '.$secId.' and deleted_at = "0000-00-00 00:00:00" ')->result();
                        }

                        $genericSecondarySelect = $this->queryBuilderGenericSelect($genericFields, $suffixSecondary);

                        // Build the select conditions for the secondary form based on its questions
                        $secondaryCond = '';
                        foreach($secondaryQuestionList as $question){   // Loop through questions of the secondary form to build select conditions
                            $secondaryColumnName = $this->queryBuilderQuestionColumnName($question, $suffixSecondary ?? ''); 
                            //$secondaryCond .= "\n";
                            if($identify_by == 'universal_tag'){    // If identify_by is universal_tag, use universal_tag_question in CASE statement
                                $secondaryCond .= "
                                MAX(CASE WHEN universal_tag_question = ".$question->universal_tag_question." THEN answer END) AS `".$secondaryColumnName."`, ";
                            } else {
                                $secondaryCond .= "
                                MAX(CASE WHEN question_id = ".$question->question_id." THEN answer END) AS `".$secondaryColumnName."`, ";
                            }
                        }
                        $secondaryCond = rtrim($secondaryCond, ', ');   // Remove trailing comma and space from secondary form conditions.

                        // Build the CTE for the secondary form
                        $query .= "
                            `".$secFormName."` AS (
                                SELECT 
                                ".$this->queryBuilderAuditMetaSelect($suffixSecondary).(empty($secondaryCond) && empty($genericSecondarySelect) ? '' : ', ')."
                                ". ($genericSecondarySelect ? ($secondaryCond ? $genericSecondarySelect.', ' : $genericSecondarySelect) : '') ."
                                ".$secondaryCond."
                                FROM `fvf_combined` 
                                WHERE main_form_id = ".$secId." AND deleted_at='0000-00-00 00:00:00'
                                GROUP BY audit_id".$suffixSecondary."
                            )";
                        if($index < count($secondaryFormIds) - 1){
                            $query .= ", ";     // Add comma between CTEs except after the last one
                        }
                    }
                }

                $query .= "\n";
                // Final select statement joining main form with secondary forms
                $query .= "
                SELECT * FROM `".$mainFormName."` AS t1";
                //$query .= "\n";
                if(!empty($secondaryFormIds)){
                    foreach($secondaryFormIds as $index => $secId){
                        $suffixSecondary = $suffix.'_'.($index + 1) ?? '_'.($index + 1); // Append index to suffix for secondary forms
                        // Get the form name for the secondary form ID
                        $secFormName = array_filter($getSecondaryForms, function($item) use ($secId) {
                            return $item['main_form_id'] == $secId;
                        });
                        $secFormName = array_values($secFormName)[0]['main_form_name'] ?? 'secondary_form_'.$secId;
                        $secFormName = preg_replace('/[^A-Za-z0-9_]/', '', str_replace(' ', '_', $secFormName)) . ($suffix ?? '');
                        // Assuming the join condition is based on linked_mainaudit_id and audit_id, adjust as necessary
                        $secondaryFormAlias = 't'.($index + 2); // Alias for the secondary form in the join
                        $query .= " 
                    LEFT JOIN `".$secFormName."` AS ".$secondaryFormAlias." ON `".$secondaryFormAlias."`.linked_mainaudit_id".($suffixSecondary ?? '')." = t1.audit_id".($suffix ?? '');
                        //$query .= "\n";
                    }
                }
                $query .= $this->queryBuilderAuditIdWhere('t1', $suffix ?? '');
                //echo '<pre>'; print_r($query);die;
                // @Nilesh@23012025#remove ORDER BY audit_id & add suffix to all selected variable name

                http_response_code(200);
                header('Content-Type: application/json');
                echo json_encode([
                    'status' => 'success',
                    'query'  => trim($query)
                ]);
            }

        } else {
            http_response_code(400);
            header('Content-Type: application/json');
            echo json_encode([
                'status' => 'error',
                'message' => 'Invalid request'
            ]);
        }
    }

    public function runQuery()
    {
        $this->UrlAccessModel->canAcessSettings([2,7]); 

        $this->ci =& get_instance();
        $this->db = $this->ci->load->database('queryBuilderRun', TRUE);

        // Store original debug setting
        $original_db_debug = $this->db->db_debug;
        
        // Disable DB debug for this method to prevent HTML errors
        $this->db->db_debug = false;
        
        // Also set db_exception to true to force exceptions
        $this->db->db_exception = true;
        
        // Clear any output buffers
        while (ob_get_level() > 0) {
            ob_end_clean();
        }
        
        // Set JSON header
        header('Content-Type: application/json');

        $query = $this->input->post('query');
        if (empty($query)) {
            http_response_code(404);
            header('Content-Type: application/json');
            echo json_encode([
                'status' => 'error',
                'message' => 'Query is required'
            ]);
            return;
        }

        try {
            $code = $this->db->query($query);
            if (!$code) {
                if (strpos($this->db->error()['message'], 'UPDATE command denied') !== FALSE) {
                    $custom_message = 'You do not have permission to update this record.';
                } else if (strpos($this->db->error()['message'], 'INSERT command denied') !== FALSE) {
                    $custom_message = 'You do not have permission to insert this record.';
                } else if (strpos($this->db->error()['message'], 'SELECT command denied') !== FALSE) {
                    $custom_message = 'You do not have permission to access this table.';
                } else if (strpos($this->db->error()['message'], 'DELETE command denied') !== FALSE) {
                    $custom_message = 'You do not have permission!.';
                } else {
                    $custom_message = $this->db->error()['message'];
                }
                http_response_code(500);
                header('Content-Type: application/json');
                echo json_encode([
                    'status' => 'error',
                    'message' => $custom_message // Return the database error message
                ]);
                //throw new Exception('Query execution failed');
            }

            $result = $code->result_array();

            //Get column names from the result set
            $columns = [];
            if (!empty($result)) {
                $columns = array_keys($result[0]);

                // Limit the number of rows returned to 20 for performance and usability in the frontend (you can adjust this as needed)
                $result = array_slice($result, 0, 20);
            }

            // Return both columns and data in the response
            http_response_code(200);
            header('Content-Type: application/json');
            echo json_encode([
                'status' => 'success',
                'columns' => $columns,
                'data' => $result
            ]);
        } catch (Exception $e) {
            // Set content type header to ensure JSON response
            http_response_code(500);
            header('Content-Type: application/json');
            echo json_encode([
                'status' => 'error',
                'message' => 'Query execution failed: ' . $e->getMessage()
            ]);
        }
    }

    // @Nilesh@19022026#access file if user can login 
    public function view_file($filename) {
        if($filename == 'manex') {
            $canAccessThis = true;
            if($this->user_role != 2)
            {
                $canAccessThis = false;
                $specialAccess = $this->UrlAccessModel->canAccessDataAPI($this->user_id);
                if($specialAccess && isset($specialAccess->can_access_external_bot_api) && $specialAccess->can_access_external_bot_api == 1)
                {
                    $canAccessThis = true;
                }

            }
            
            if(!$canAccessThis)
            {
                show_error('Access Forbidden', 403);
                exit;
            }
        }

        if($filename == 'api') {
            $canAccessThis = true;
            if($this->user_role != 2)
            {
                $canAccessThis = false;
                $specialAccess = $this->UrlAccessModel->canAccessDataAPI($this->user_id);
                if($specialAccess && isset($specialAccess->can_access_data_api) && $specialAccess->can_access_data_api == 1)
                {
                    $canAccessThis = true;
                }

            }
            
            if(!$canAccessThis)
            {
                show_error('Access Forbidden', 403);
                exit;
            }
        }

        if(in_array($filename, array('ems', 'filter', 'iot'))) {
            $this->UrlAccessModel->canAcessSettings([2,7]); 
        }
        

        // 1. Check if user is logged in
        // Adjust 'is_logged_in' to whatever key you use in your session

        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])) {
            redirect("login", 'refresh');
            die();
        }

        // 2. Define allowed files (Security: prevents Directory Traversal)
        $allowed_files = [
            'ems'    => 'DFOS_EMS_Query',
            'filter' => 'DFOS_Filter_Query',
            'iot'    => 'DFOS_OEE_Query',
            'api'    => 'DfOS_API',
            'manex'  => 'DfOS_ManEx'
        ];

        $this->load->view("module/module_new/query_bilder/".$allowed_files[$filename]);
    }
    // @Nilesh@end

    private function _canAccessDataApiTest()
    {
        if ($this->user_role == 2) {
            return true;
        }

        $specialAccess = $this->UrlAccessModel->canAccessDataAPI($this->user_id);
        return $specialAccess
            && isset($specialAccess->can_access_data_api)
            && $specialAccess->can_access_data_api == 1;
    }

    private function _getApiRecordForTest($apiName, $requestType = null)
    {
        if ($apiName === '' || !preg_match('/^[a-zA-Z0-9_]+$/', $apiName)) {
            return null;
        }

        $apiRecord = $this->Sitefunction->fetchDataSingleRow(
            'dataApi',
            [
                'name' => $apiName,
            ]
        );

        if (!$apiRecord || !empty($apiRecord->deleted_at)) {
            return null;
        }

        if ($requestType !== null && $apiRecord->method !== $requestType) {
            return null;
        }

        if (!empty($apiRecord->company_id) && (int) $apiRecord->company_id !== (int) $this->company_id) {
            return null;
        }

        return $apiRecord;
    }

    /**
     * User-written query/condition only (excludes API boilerplate such as infra_data parsing).
     */
    private function _extractInfraFieldKeysFromText($text)
    {
        if ($text === null || trim((string) $text) === '') {
            return [];
        }

        preg_match_all('/\{?\$infra_([a-zA-Z0-9_]+)\}?/', (string) $text, $infraMatches);

        $infraFields = array_values(array_unique($infraMatches[1] ?? []));
        $boilerplateInfraKeys = ['data', 'data_raw'];

        return array_values(array_diff($infraFields, $boilerplateInfraKeys));
    }

    private function _extractEditorQuerySectionsFromCode($code)
    {
        $sections = [];
        $code = (string) $code;

        if (preg_match_all('/<!--\s*Write your query here\s*!?-->(.*?)<!--\s*End your query\s*-->/is', $code, $matches)) {
            foreach ($matches[1] as $section) {
                $section = trim($section);
                if ($section !== '') {
                    $sections[] = $section;
                }
            }
        }

        if (empty($sections)) {
            $clean = $this->removeCommentLines($code);
            $clean = preg_replace('/^<\?php\s*/', '', $clean);
            $clean = trim((string) $clean);
            if ($clean !== '') {
                $sections[] = $clean;
            }
        }

        return $sections;
    }

    private function _extractUserAuthoredContentForInfraScan($fileContent, $apiRecord = null)
    {
        $parts = [];

        $queries = $this->extractQuery($fileContent);
        if (is_array($queries)) {
            foreach ($queries as $querySnippet) {
                $querySnippet = trim((string) $querySnippet);
                if ($querySnippet !== '') {
                    $parts[] = $querySnippet;
                }
            }
        }

        foreach ($this->_extractEditorQuerySectionsFromCode($fileContent) as $section) {
            $parts[] = $section;
        }

        $conditionCode = $this->extractAdditionalCode($fileContent);
        if ($conditionCode !== '') {
            $parts[] = $conditionCode;
        }

        if ($apiRecord && !empty($apiRecord->query)) {
            foreach ($this->_extractEditorQuerySectionsFromCode($apiRecord->query) as $section) {
                $parts[] = $section;
            }
        }

        return implode("\n", array_unique($parts));
    }

    private function _extractApiTestConfig($filePath, $apiRecord)
    {
        $content = file_get_contents($filePath);
        $variables = [];
        $formDataJson = $this->extractUserFormCode($content);

        if ($formDataJson !== '') {
            $decoded = json_decode($formDataJson, true);
            if (is_array($decoded)) {
                foreach ($decoded as $obj) {
                    if (!is_array($obj)) {
                        continue;
                    }

                    foreach ($obj as $key => $fieldId) {
                        if ($key === '' || $fieldId === '' || $fieldId === null) {
                            continue;
                        }

                        $variables[] = [
                            'key' => (string) $key,
                            'field_id' => (string) $fieldId,
                            'type' => $this->_getVariableTypeFromKey((string) $key),
                        ];
                    }
                }
            }
        }

        $userCodeForInfra = $this->_extractUserAuthoredContentForInfraScan($content, $apiRecord);
        $infraFields = $this->_extractInfraFieldKeysFromText($userCodeForInfra);

        $arguments = [];
        $parameters = json_decode($apiRecord->parameters ?? '[]', true);
        if (is_array($parameters)) {
            foreach ($parameters as $paramKey) {
                $paramKey = trim((string) $paramKey);
                if ($paramKey !== '') {
                    $arguments[] = $paramKey;
                }
            }
        }

        return [
            'variables' => $variables,
            'infra_fields' => $infraFields,
            'arguments' => $arguments,
        ];
    }

    private function _getVariableTypeFromKey($key)
    {
        if (strpos($key, 'option_question_id') === 0) {
            return 'option_question';
        }

        if (strpos($key, 'sum') === 0) {
            return 'sum';
        }

        return 'field';
    }

    private function _collectSimpleTestValues(array $postData = null)
    {
        $values = [
            'variables' => [],
            'arguments' => [],
            'infra' => [],
        ];

        if ($postData === null) {
            $postData = $this->input->post();
        }

        if (!is_array($postData)) {
            return $values;
        }

        foreach ($postData as $key => $value) {
            if (strpos($key, 'test_var_') === 0) {
                $values['variables'][substr($key, 9)] = $value;
            } elseif (strpos($key, 'test_infra_') === 0) {
                $values['infra'][substr($key, 11)] = $value;
            } elseif (strpos($key, 'test_arg_') === 0) {
                $values['arguments'][substr($key, 9)] = $value;
            }
        }

        return $values;
    }

    private function _applyTestArguments(array $argumentKeys, array $argValues, $requestType)
    {
        foreach ($argumentKeys as $paramKey) {
            if (!isset($argValues[$paramKey]) || $argValues[$paramKey] === '') {
                continue;
            }

            if ($requestType === 'GET') {
                $_GET[$paramKey] = $argValues[$paramKey];
            } else {
                $_POST[$paramKey] = $argValues[$paramKey];
            }
        }
    }

    private function _getMinimalValidationFormAnswerJson()
    {
        return json_encode([
            [
                'question_array' => [[]],
            ],
        ]);
    }

    private function _buildValidationFormAnswerJson(array $mapping, array $values)
    {
        $questions = [];
        $optionQuestions = [];

        foreach ($mapping as $item) {
            $key = $item['key'];
            if (!array_key_exists($key, $values) || $values[$key] === '') {
                continue;
            }

            $answerValue = $values[$key];

            if ($item['type'] === 'option_question') {
                $optionQuestions[] = [
                    'opt_question_id' => (string) $item['field_id'],
                    'fvf_main_op_quest_answer' => $answerValue,
                ];
                continue;
            }

            $questions[] = [
                'fvf_main_field_id' => (string) $item['field_id'],
                'answer' => $answerValue,
                'question_repeat_id' => 0,
            ];
        }

        if (!empty($optionQuestions)) {
            $questions[] = [
                'fvf_main_field_id' => '0',
                'answer' => '',
                'question_repeat_id' => 0,
                'option_question_answer' => $optionQuestions,
            ];
        }

        if (empty($questions)) {
            return null;
        }

        return json_encode([
            [
                'question_array' => [$questions],
            ],
        ]);
    }

    private function _buildDrilldownPayload(array $mapping, array $values)
    {
        $sectionKey = 'test_section';
        $items = [];

        foreach ($mapping as $item) {
            $key = $item['key'];
            if (!array_key_exists($key, $values) || $values[$key] === '') {
                continue;
            }

            $items[] = [
                'question_id' => (string) $item['field_id'],
                'answer' => $values[$key],
                'question_type' => 'dropdown',
                'option_id' => '',
                'option_value' => '',
            ];
        }

        if (empty($items)) {
            return null;
        }

        return [
            'selected_values' => json_encode([
                $sectionKey => $items,
            ]),
            'current_section_key' => $sectionKey,
        ];
    }

    private function _buildInfraDataJson(array $infraFields, array $values)
    {
        $data = [];

        foreach ($infraFields as $fieldKey) {
            if (array_key_exists($fieldKey, $values) && $values[$fieldKey] !== '') {
                $data[$fieldKey] = $values[$fieldKey];
            }
        }

        return empty($data) ? '' : json_encode($data);
    }

    public function getApiTestFields()
    {
        header('Content-Type: application/json');

        if (!$this->_canAccessDataApiTest()) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Access Forbidden',
            ]);
            return;
        }

        $this->UrlAccessModel->canAcessSettings($this->user_role);

        $apiName = trim((string) $this->input->post('api_name'));
        $requestType = strtoupper(trim((string) $this->input->post('request_type')));
        $apiRecord = $this->_getApiRecordForTest($apiName, $requestType);

        if (!$apiRecord) {
            echo json_encode([
                'status' => 'error',
                'message' => 'API not found or access denied.',
            ]);
            return;
        }

        if (!in_array($requestType, ['GET', 'VALIDATION', 'POST'], true)) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Testing is only supported for GET, Validation, and DrillDown APIs.',
            ]);
            return;
        }

        $filePath = FCPATH . 'uploads/apis/' . $apiName . '.php';
        if (!file_exists($filePath)) {
            echo json_encode([
                'status' => 'error',
                'message' => 'API file not found. Please save the API again.',
            ]);
            return;
        }

        $config = $this->_extractApiTestConfig($filePath, $apiRecord);

        echo json_encode([
            'status' => 'success',
            'variables' => $config['variables'],
            'infra_fields' => $config['infra_fields'],
            'arguments' => $config['arguments'],
            'has_simple_fields' => !empty($config['variables']) || !empty($config['arguments']) || !empty($config['infra_fields']),
        ]);
    }

    public function testDataAPI()
    {
        if (!$this->_canAccessDataApiTest()) {
            $this->_sendTestApiResponse([
                'status' => 'error',
                'http_code' => 403,
                'message' => 'Access Forbidden',
                'body' => null,
            ], 403);
            return;
        }

        $this->UrlAccessModel->canAcessSettings($this->user_role);

        header('Content-Type: application/json');

        $apiName = trim((string) $this->input->post('api_name'));
        $requestType = strtoupper(trim((string) $this->input->post('request_type')));
        $useAdvancedJson = $this->input->post('use_advanced_json') === '1';

        if (!in_array($requestType, ['GET', 'VALIDATION', 'POST'], true)) {
            $this->_sendTestApiResponse([
                'status' => 'error',
                'http_code' => 400,
                'message' => 'Testing is only supported for GET, Validation, and DrillDown APIs.',
                'body' => null,
            ], 400);
            return;
        }

        $apiRecord = $this->_getApiRecordForTest($apiName, $requestType);
        if (!$apiRecord) {
            $this->_sendTestApiResponse([
                'status' => 'error',
                'http_code' => 404,
                'message' => 'API not found or access denied.',
                'body' => null,
            ], 404);
            return;
        }

        $filePath = FCPATH . 'uploads/apis/' . $apiName . '.php';
        if (!file_exists($filePath)) {
            $this->_sendTestApiResponse([
                'status' => 'error',
                'http_code' => 404,
                'message' => 'API file not found. Please save the API again.',
                'body' => null,
            ], 404);
            return;
        }

        $testConfig = $this->_extractApiTestConfig($filePath, $apiRecord);
        $originalGet = $_GET;
        $originalPost = $_POST;
        $originalRequestMethod = $_SERVER['REQUEST_METHOD'] ?? 'GET';

        // Collect all test input before resetting superglobals for API execution.
        $testValues = $this->_collectSimpleTestValues($originalPost);
        // Test API: advanced infra / manual DrillDown JSON disabled — uncomment to restore
        // $advancedInfraData = trim((string) ($originalPost['infra_data'] ?? ''));
        $advancedFormAnswerJson = $originalPost['form_answer_json'] ?? '';
        // $advancedSelectedValues = $originalPost['selected_values'] ?? '';
        // $advancedCurrentSectionKey = $originalPost['current_section_key'] ?? null;

        $_GET = [];
        $_POST = [];

        if ($requestType === 'GET') {
            $_SERVER['REQUEST_METHOD'] = 'GET';
            $this->_applyTestArguments($testConfig['arguments'], $testValues['arguments'], $requestType);
        } else {
            $_SERVER['REQUEST_METHOD'] = 'POST';

            if ($useAdvancedJson) {
                $this->_applyTestArguments($testConfig['arguments'], $testValues['arguments'], $requestType);

                if ($requestType === 'VALIDATION') {
                    if (empty($advancedFormAnswerJson)) {
                        $this->_restoreTestApiRequest($originalGet, $originalPost, $originalRequestMethod);
                        $this->_sendTestApiResponse([
                            'status' => 'error',
                            'http_code' => 400,
                            'message' => 'form_answer_json is required for Validation APIs.',
                            'body' => null,
                        ], 400);
                        return;
                    }
                    $_POST['form_answer_json'] = $advancedFormAnswerJson;
                }

                /* Test API: manual DrillDown JSON + infra_data disabled — uncomment to restore
                if ($requestType === 'POST') {
                    if (empty($advancedSelectedValues) || $advancedCurrentSectionKey === null || $advancedCurrentSectionKey === '') {
                        $this->_restoreTestApiRequest($originalGet, $originalPost, $originalRequestMethod);
                        $this->_sendTestApiResponse([
                            'status' => 'error',
                            'http_code' => 400,
                            'message' => 'selected_values and current_section_key are required for DrillDown APIs.',
                            'body' => null,
                        ], 400);
                        return;
                    }

                    $_POST['selected_values'] = $advancedSelectedValues;
                    $_POST['current_section_key'] = $advancedCurrentSectionKey;
                }

                if ($advancedInfraData !== '') {
                    $_POST['infra_data'] = $advancedInfraData;
                }
                */
            } else {
                $this->_applyTestArguments($testConfig['arguments'], $testValues['arguments'], $requestType);

                if ($requestType === 'VALIDATION') {
                    $formAnswerJson = $this->_buildValidationFormAnswerJson($testConfig['variables'], $testValues['variables']);
                    if ($formAnswerJson === null && !empty($testConfig['variables'])) {
                        $this->_restoreTestApiRequest($originalGet, $originalPost, $originalRequestMethod);
                        $this->_sendTestApiResponse([
                            'status' => 'error',
                            'http_code' => 400,
                            'message' => 'Please enter at least one test value for the API variables.',
                            'body' => null,
                        ], 400);
                        return;
                    }

                    $_POST['form_answer_json'] = $formAnswerJson ?? $this->_getMinimalValidationFormAnswerJson();
                }

                if ($requestType === 'POST') {
                    $drilldownPayload = $this->_buildDrilldownPayload($testConfig['variables'], $testValues['variables']);
                    if ($drilldownPayload === null && !empty($testConfig['variables'])) {
                        $this->_restoreTestApiRequest($originalGet, $originalPost, $originalRequestMethod);
                        $this->_sendTestApiResponse([
                            'status' => 'error',
                            'http_code' => 400,
                            'message' => 'Please enter at least one test value for the API variables.',
                            'body' => null,
                        ], 400);
                        return;
                    }

                    if ($drilldownPayload !== null) {
                        $_POST['selected_values'] = $drilldownPayload['selected_values'];
                        $_POST['current_section_key'] = $drilldownPayload['current_section_key'];
                    }
                }

            }
        }

        if (in_array($requestType, ['GET', 'POST'], true)) {
            $infraData = $this->_buildInfraDataJson($testConfig['infra_fields'], $testValues['infra']);
            if ($infraData !== '') {
                if ($requestType === 'GET') {
                    $_GET['infra_data'] = $infraData;
                } else {
                    $_POST['infra_data'] = $infraData;
                }
            }
        }

        $authCredentials = $this->_getTestApiAuthCredentials();
        if ($authCredentials['token'] === '') {
            $this->_sendTestApiResponse([
                'status' => 'error',
                'http_code' => 401,
                'message' => 'Unable to resolve API token for the logged-in user.',
                'body' => null,
            ], 200);
            return;
        }

        $runContext = [
            'start_time' => microtime(true),
            'output' => '',
            'http_code' => 200,
            'error' => null,
            'response_sent' => false,
            'restore' => [
                'get' => $originalGet,
                'post' => $originalPost,
                'method' => $originalRequestMethod,
            ],
        ];

        try {
            require_once $filePath;

            $className = $apiName;
            if (!class_exists($className) && class_exists(ucfirst($apiName))) {
                $className = ucfirst($apiName);
            }

            if (!class_exists($className)) {
                throw new Exception('API class not found in generated file.');
            }

            $apiInstance = new $className();
            if (property_exists($apiInstance, 'ci')) {
                $apiInstance->ci =& get_instance();
            }

            $this->_applyTestApiAuthToInstance($apiInstance, $authCredentials);

            $this->_executeTestApiInstance(
                $apiInstance,
                $authCredentials['token'],
                $authCredentials['user_id'],
                $runContext
            );
        } catch (Throwable $e) {
            $runContext['error'] = $e->getMessage();
            $runContext['http_code'] = 500;
        }

        $this->_restoreTestApiRequest($originalGet, $originalPost, $originalRequestMethod);
        $this->_sendTestApiResponseFromContext($runContext);
    }

    private function _executeTestApiInstance($apiInstance, $token, $userId, array &$runContext)
    {
        $runContext['ob_level'] = ob_get_level();
        $controller = $this;

        ob_start(function ($buffer) use (&$runContext) {
            $runContext['output'] .= $buffer;

            return '';
        });

        register_shutdown_function(function () use (&$runContext, $controller) {
            if (!empty($runContext['response_sent'])) {
                return;
            }

            while (ob_get_level() > ($runContext['ob_level'] ?? 0)) {
                ob_end_clean();
            }

            if (!empty($runContext['restore'])) {
                $controller->_restoreTestApiRequest(
                    $runContext['restore']['get'],
                    $runContext['restore']['post'],
                    $runContext['restore']['method']
                );
            }

            $controller->_sendTestApiResponseFromContext($runContext);
        });

        try {
            $apiInstance->index($token, $userId);
        } catch (Throwable $e) {
            $runContext['error'] = $e->getMessage();
            $runContext['http_code'] = 500;
        }

        while (ob_get_level() > $runContext['ob_level']) {
            ob_end_clean();
        }

        if ($runContext['error'] === null) {
            $runContext['http_code'] = http_response_code() ?: 200;
        }
    }

    private function _sendTestApiResponseFromContext(array &$runContext)
    {
        if (!empty($runContext['response_sent'])) {
            return;
        }

        $runContext['response_sent'] = true;

        if (headers_sent() === false && function_exists('header_remove')) {
            header_remove();
        }

        $output = $runContext['output'] ?? '';
        $executionError = $runContext['error'] ?? null;
        $httpCode = $executionError !== null
            ? ($runContext['http_code'] ?? 500)
            : (http_response_code() ?: ($runContext['http_code'] ?? 200));
        $startTime = $runContext['start_time'] ?? microtime(true);
        $executionTimeMs = round((microtime(true) - $startTime) * 1000);

        if ($executionError !== null) {
            $this->_sendTestApiResponse([
                'status' => 'error',
                'http_code' => $httpCode,
                'message' => 'API execution failed: ' . $executionError,
                'body' => null,
                'execution_time_ms' => $executionTimeMs,
            ], 200);
            return;
        }

        $parsedBody = json_decode($output, true);
        $body = (json_last_error() === JSON_ERROR_NONE) ? $parsedBody : $output;
        $isSuccess = ($httpCode >= 200 && $httpCode < 300);

        $message = $isSuccess ? 'API test completed successfully.' : 'API returned an error response.';
        if (!$isSuccess && is_array($body) && !empty($body['message'])) {
            $message = $body['message'];
        } elseif (!$isSuccess && !is_array($body) && trim($output) !== '') {
            $message = trim($output);
        }

        $this->_sendTestApiResponse([
            'status' => $isSuccess ? 'success' : 'error',
            'http_code' => $httpCode,
            'message' => $message,
            'body' => ($body === '' || $body === null) ? null : $body,
            'execution_time_ms' => $executionTimeMs,
        ], 200);
    }

    private function _getTestApiAuthCredentials()
    {
        $userId = (int) $this->user_id;
        $token = trim((string) $this->token);

        $this->load->model('AuditDashModel');
        $dbToken = $this->AuditDashModel->getUserAuthToken($userId);
        if (!empty($dbToken)) {
            $token = trim((string) $dbToken);
        }

        if ($token === '') {
            $userRecord = $this->Sitefunction->fetchDataSingleRow(
                'users',
                [
                    'user_id' => $userId,
                    'deleted_at' => '0000-00-00 00:00:00',
                ]
            );

            if ($userRecord && !empty($userRecord->Authorization)) {
                $token = trim((string) $userRecord->Authorization);
            }
        }

        return [
            'token' => $token,
            'user_id' => $userId,
        ];
    }

    private function _applyTestApiAuthToInstance($apiInstance, array $authCredentials)
    {
        $token = $authCredentials['token'];
        $userId = (string) $authCredentials['user_id'];

        if (property_exists($apiInstance, 'token')) {
            $apiInstance->token = $token;
        }

        if (property_exists($apiInstance, 'user_id')) {
            $apiInstance->user_id = $userId;
        }

        if (property_exists($apiInstance, 'Sitefunction')) {
            $apiInstance->Sitefunction = get_instance()->Sitefunction;
        }
    }

    private function _restoreTestApiRequest($originalGet, $originalPost, $originalRequestMethod)
    {
        $_GET = $originalGet;
        $_POST = $originalPost;
        $_SERVER['REQUEST_METHOD'] = $originalRequestMethod;
    }

    private function _sendTestApiResponse($payload, $httpCode = 200)
    {
        http_response_code($httpCode);
        header('Content-Type: application/json');
        echo json_encode($payload);
    }

}
