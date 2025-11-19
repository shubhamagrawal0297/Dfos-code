<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

class DataApiController extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Sitefunction');
        $this->load->model('ImageUpload');
        $this->load->helper('directory');
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])) {
            redirect("login", 'refresh');
            die();
        }

        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $this->company_id = $this->session->userdata('company_data')['company_id'];
        //$this->module_id = $this->session->userdata("is_user_logged_in")['module_id'];
        //$this->plant_id = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
        $this->user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
        $this->token = $this->session->userdata("is_user_logged_in")['token'];
    }

    // @bhavesh@18092025 - Data API
    public function dataAPI()
    {
        $canAccessThis = true;
        if($this->user_role == 7)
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
        $this->UrlAccessModel->canAcessSettings($userRole); //@mitesh@14112024#brokenaccesscontrol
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
                    $userQuery .= '<!-- Write your query here -->' . PHP_EOL . $query . PHP_EOL . '<!-- End your query -->' . PHP_EOL;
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
                "request_type" => $fetchData->method ?? '',
                "parameters"   => $fetchData->parameters ?? '[]',
                "description"  => $fetchData->description ?? '',
                "code"         => ($fetchData->method == 'VALIDATION' ? PHP_EOL .'<!-- Write form data -->' . PHP_EOL . $userFormCode . PHP_EOL . '<!-- End form data -->' : '') . PHP_EOL . $userQuery . ($fetchData->method == 'VALIDATION' ? PHP_EOL .'<!-- Write your condition here -->' . PHP_EOL . $additionalCode . PHP_EOL . '<!-- End your condition -->' . PHP_EOL : "" )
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

    /*
    private function processConditionsForRepeatedQuestions($conditionCode) {
        // Replace variable references in the condition code to use current repetition values
        $conditionCode = str_replace('$var1', '$current_var1', $conditionCode);
        $conditionCode = str_replace('$option_question_id', '$current_option_id', $conditionCode);
        $conditionCode = str_replace('$option_question_id_2', '$current_option_id_2', $conditionCode);

        $wrapperCode = '
            // Initialize validation variables
            $allConditionsPassed = true;
            $errorMessages = [];

            // Process all repeated questions
            if(isset($var1) && is_array($var1)) {
                foreach($var1 as $var1_data) {
                    $current_repeat_id = $var1_data[\'repeat_id\'];
                    $current_var1 = $var1_data[\'answer\'];
                    
                    // Find corresponding option values for this repeat_id
                    $current_option_id = null;
                    $current_option_id_2 = null;
                    
                    if(isset($option_question_id) && is_array($option_question_id)) {
                        foreach($option_question_id as $opt_data) {
                            if($opt_data[\'repeat_id\'] == $current_repeat_id) {
                                $current_option_id = $opt_data[\'answer\'];
                                break;
                            }
                        }
                    }
                    
                    if(isset($option_question_id_2) && is_array($option_question_id_2)) {
                        foreach($option_question_id_2 as $opt_data) {
                            if($opt_data[\'repeat_id\'] == $current_repeat_id) {
                                $current_option_id_2 = $opt_data[\'answer\'];
                                break;
                            }
                        }
                    }
                    
                    // Apply conditions for this specific repetition
                    $message = "";
                    ' . $conditionCode . '
                    
                    // If any condition failed for this repetition, collect the error
                    if($message !== "") {
                        $errorMessages[] = $message . " (Repetition: " . $current_repeat_id . ")";
                        $allConditionsPassed = false;
                    }
                }
            }

            // If any repetition failed validation, return all errors
            if(!$allConditionsPassed) {
                $combinedMessage = implode("; ", $errorMessages);
                http_response_code(400); 
                header("Content-Type: application/json"); 
                echo json_encode(["status" => "error", "message" => $combinedMessage]);    
                die;
            }
        ';

        return $wrapperCode;
    }*/

    private function processConditionsForRepeatedQuestions_old($conditionCode, $formDataJson) {
        // Extract variable names from form data
        $userJson = json_decode($formDataJson, true);
        $variables = [];
        
        foreach ($userJson as $obj) {
            foreach ($obj as $key => $fieldId) {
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

            // Collect all repeat_ids from array variables
            ';

        // Add code to collect repeat_ids from all array variables
        foreach ($variables as $var) {
            $wrapperCode .= "if(isset(\${$var}) && is_array(\${$var})) {\n";
            $wrapperCode .= "    foreach(\${$var} as \$data) {\n";
            $wrapperCode .= "        \$repeat_id = \$data['repeat_id'];\n";
            $wrapperCode .= "        if(!in_array(\$repeat_id, \$repeat_ids)) {\n";
            $wrapperCode .= "            \$repeat_ids[] = \$repeat_id;\n";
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
                    $wrapperCode .= "    foreach(\${$var} as \$data) {\n";
                    $wrapperCode .= "        if(\$data['repeat_id'] == \$repeat_id) {\n";
                    $wrapperCode .= "            \$current_values['{$var}'] = \$data['answer'];\n";
                    $wrapperCode .= "            break;\n";
                    $wrapperCode .= "        }\n";
                    $wrapperCode .= "    }\n";
                    $wrapperCode .= "} else {\n";
                    $wrapperCode .= "    \$current_values['{$var}'] = \${$var};\n";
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

    private function processConditionsForRepeatedQuestions($conditionCode, $formDataJson) {
        // Extract variable names from form data
        $userJson = json_decode($formDataJson, true);
        $variables = [];
        
        foreach ($userJson as $obj) {
            foreach ($obj as $key => $fieldId) {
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

            // Collect all repeat_ids from array variables
            ';

        // Add code to collect repeat_ids from all array variables
        foreach ($variables as $var) {
            $wrapperCode .= "if(isset(\${$var}) && is_array(\${$var})) {\n";
            $wrapperCode .= "    foreach(\${$var} as \$data) {\n";
            $wrapperCode .= "        \$repeat_id = \$data['repeat_id'];\n";
            $wrapperCode .= "        if(!in_array(\$repeat_id, \$repeat_ids)) {\n";
            $wrapperCode .= "            \$repeat_ids[] = \$repeat_id;\n";
            $wrapperCode .= "        }\n";
            $wrapperCode .= "    }\n";
            $wrapperCode .= "}\n";
        }

        $wrapperCode .= '
            // Process each repeat_id
            foreach($repeat_ids as $repeat_id) {
                $current_values = [];
                $message = "";
                
                // Get current values for this repeat_id - ONLY IF THEY EXIST
                ';
                
                // Add code to get current values for each variable - FIXED VERSION
                foreach ($variables as $var) {
                    $wrapperCode .= "// For variable \${$var}\n";
                    $wrapperCode .= "if(isset(\${$var}) && is_array(\${$var})) {\n";
                    $wrapperCode .= "    \$found = false;\n";
                    $wrapperCode .= "    foreach(\${$var} as \$data) {\n";
                    $wrapperCode .= "        if(\$data['repeat_id'] == \$repeat_id) {\n";
                    $wrapperCode .= "            \$current_values['{$var}'] = \$data['answer'];\n";
                    $wrapperCode .= "            \$found = true;\n";
                    $wrapperCode .= "            break;\n";
                    $wrapperCode .= "        }\n";
                    $wrapperCode .= "    }\n";
                    $wrapperCode .= "    // Only set if found, otherwise leave unset\n";
                    $wrapperCode .= "    if (!\$found) {\n";
                    $wrapperCode .= "        // Variable does not exist for this repeat_id - leave unset\n";
                    $wrapperCode .= "    }\n";
                    $wrapperCode .= "} else {\n";
                    $wrapperCode .= "    // For non-array variables, set for all repeat_ids\n";
                    $wrapperCode .= "    \$current_values['{$var}'] = \${$var};\n";
                    $wrapperCode .= "}\n";
                }
                
                // Replace variable references in condition code with SAFE ACCESS
                $processedCondition = $conditionCode;
                
                // Sort variables by length (longest first) to avoid partial replacements
                usort($variables, function($a, $b) {
                    return strlen($b) - strlen($a);
                });
                
                foreach ($variables as $var) {
                    // Use regex with word boundary to avoid partial matches
                    // Replace $var with safe access: isset($current_values['var']) ? $current_values['var'] : null
                    $safeAccess = "(isset(\$current_values['{$var}']) ? \$current_values['{$var}'] : null)";
                    $processedCondition = preg_replace('/\$' . preg_quote($var, '/') . '\b/', $safeAccess, $processedCondition);
                }
                
                $wrapperCode .= '
                // Debug: Log current values for this repetition
                // log_message(\'debug\', \'Current values for repeat_id \' . $repeat_id . \': \' . print_r($current_values, true));
                
                // Apply conditions for this repetition
                ' . $processedCondition . '
                
                // If any condition failed for this repetition, collect the error
                if($message !== "") {
                    $errorMessages[] = $message;
                    $allConditionsPassed = false;
                }
            }

            // If any repetition failed validation, return all errors
            if(!$allConditionsPassed) {
                $combinedMessage = $errorMessages[0];
                http_response_code(400); 
                header("Content-Type: application/json"); 
                echo json_encode(["status" => "error", "message" => $combinedMessage]);    
                die;
            }
        ';

        return $wrapperCode;
    }

    /*private function processConditionsForRepeatedQuestions($conditionCode, $formDataJson) {
        // Extract variable names from form data
        $userJson = json_decode($formDataJson, true);
        $variables = [];
        
        foreach ($userJson as $obj) {
            foreach ($obj as $key => $fieldId) {
                $variables[] = $key;
            }
        }
        
        // Build dynamic wrapper code with DEBUGGING
        $wrapperCode = '
            // Initialize validation variables
            $allConditionsPassed = true;
            $errorMessages = [];

            // DEBUG: Log all extracted variables
            // log_message("debug", "Extracted variables: " . print_r(' . var_export($variables, true) . ', true));
            ';

        foreach ($variables as $var) {
            $wrapperCode .= "// log_message('debug', 'Variable {$var}: ' . (isset(\${$var}) ? print_r(\${$var}, true) : 'NOT SET'));\n";
        }

        $wrapperCode .= '
            // Group all array data by repeat_id
            $grouped_data = [];
            $repeat_ids = [];

            // Collect all repeat_ids from array variables
            ';

        // Add code to collect repeat_ids from all array variables
        foreach ($variables as $var) {
            $wrapperCode .= "if(isset(\${$var}) && is_array(\${$var})) {\n";
            $wrapperCode .= "    foreach(\${$var} as \$data) {\n";
            $wrapperCode .= "        \$repeat_id = \$data[\'repeat_id\'];\n";
            $wrapperCode .= "        if(!in_array(\$repeat_id, \$repeat_ids)) {\n";
            $wrapperCode .= "            \$repeat_ids[] = \$repeat_id;\n";
            $wrapperCode .= "        }\n";
            $wrapperCode .= "    }\n";
            $wrapperCode .= "}\n";
        }

        $wrapperCode .= '
            // log_message("debug", "All repeat_ids found: " . print_r($repeat_ids, true));
            
            // Process each repeat_id
            foreach($repeat_ids as \$repeat_id) {
                \$current_values = [];
                \$message = "";
                
                // log_message("debug", "Processing repeat_id: " . \$repeat_id);
                
                // Get current values for this repeat_id
                ';
                
                foreach ($variables as $var) {
                    $wrapperCode .= "// For variable \${$var}\n";
                    $wrapperCode .= "if(isset(\${$var}) && is_array(\${$var})) {\n";
                    $wrapperCode .= "    foreach(\${$var} as \$data) {\n";
                    $wrapperCode .= "        if(\$data[\'repeat_id\'] == \$repeat_id) {\n";
                    $wrapperCode .= "            \$current_values[\'{$var}\'] = \$data[\'answer\'];\n";
                    $wrapperCode .= "            break;\n";
                    $wrapperCode .= "        }\n";
                    $wrapperCode .= "    }\n";
                    $wrapperCode .= "} else if (isset(\${$var})) {\n";
                    $wrapperCode .= "    \$current_values[\'{$var}\'] = \${$var};\n";
                    $wrapperCode .= "}\n";
                }
                
                $wrapperCode .= '
                // DEBUG: Log current values for this repetition
                // log_message("debug", "Current values for repeat_id " . $repeat_id . ": " . print_r($current_values, true));
                ';
                
                // Replace variable references
                $processedCondition = $conditionCode;
                foreach ($variables as $var) {
                    $safeAccess = "(isset(\$current_values[\'{$var}\']) ? \$current_values[\'{$var}\'] : null)";
                    $processedCondition = str_replace('$' . $var, $safeAccess, $processedCondition);
                }
                
                $wrapperCode .= '
                // Apply conditions for this repetition
                ' . $processedCondition . '
                
                // If any condition failed for this repetition, collect the error
                if($message !== "") {
                    $errorMessages[] = $message;
                    $allConditionsPassed = false;
                    // log_message("debug", "Validation failed for repeat_id " . $repeat_id . ": " . $message);
                } else {
                    // log_message("debug", "Validation passed for repeat_id " . $repeat_id);
                }
            }

            // If any repetition failed validation, return all errors
            if(!$allConditionsPassed) {
                $combinedMessage = $errorMessages[0];
                // log_message("debug", "Final validation failed: " . $combinedMessage);
                http_response_code(400); 
                header("Content-Type: application/json"); 
                echo json_encode(["status" => "error", "message" => $combinedMessage]);    
                die;
            } else {
                // log_message("debug", "All validations passed");
            }
        ';

        return $wrapperCode;
    }*/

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
        $userRole = $this->user_role;
        $this->UrlAccessModel->canAcessSettings($userRole); //@mitesh@14112024#brokenaccesscontrol
        // Retrieve form data
        
        $api_name         = $this->input->post("api_url");
        $api_description  = $this->input->post("api_description");
        $code             = $this->input->post("code");
        $edit_file        = $this->input->post("edit_file");
        $requested_method = $this->input->post("request_type") ?? 'GET';
        
         // Validate request method        
        if(!in_array($requested_method, ['GET', 'POST', 'PUT', 'VALIDATION', 'DELETE'])) {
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
        // Check if input contains a dot (potential extension)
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
        if ($requested_method == 'VALIDATION') {
            // Extract user code
            if (preg_match('/<!--\s*Write form data\s*-->(.*?)<!--\s*End form data\s*-->/s', $code, $matches)) {
                $formData = trim(stripslashes($matches[1]));
            }

            // Extract Query
            if (preg_match_all('/<!--\s*Write your query here\s*-->(.*?)<!--\s*End your query\s*-->/s', $code, $matches)) {
                //$query = trim($matches[1]);
                // $matches[1] will contain all snippets
                $snippets = array_map('trim', $matches[1]);
                $query = $snippets ?? '';
            }

            // Extract Condition
            if (preg_match_all('/<!--\s*Write your condition here\s*-->(.*?)<!--\s*End your condition\s*-->/s', $code, $matches)) {
                $condition = $matches[1];
                //echo '<pre>';print_r($condition);die;
                foreach ($condition as $cond) {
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
                }

                /* Repeat question processing
                $modifiedCode = '';
                
                foreach ($condition as $conditionBlock) {
                    // Clean up the condition block
                    $conditionBlock = trim($conditionBlock);
                    
                    // Process the condition for repeated questions
                    $processedCondition = $this->processConditionsForRepeatedQuestions($conditionBlock, $formData);
                    $modifiedCode .= $processedCondition . "\n";
                }
                */
                // Pattern to match if conditions
                // $pattern = '/if\s*\([^{]*\)\s*\{[^}]*\}/';

                // if (preg_match($pattern, $condition)) {
                //     // Add JSON response inside the if block
                //     $modifiedCode = preg_replace(
                //         '/(if\s*\([^{]*\)\s*\{)([^}]*)(\})/',
                //         '$1$2 http_response_code(200); header("Content-Type: application/json"); echo json_encode(["status" => "success", "message" => $message]);    die;  $3',
                //         $condition
                //     );
                    
                //     //echo $modifiedCode;
                // }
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
                            } else {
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
                    ";
                    $i++;
                }
            }
        }

        // Clean up the code by removing comments
        $code = $this->removeCommentLines(($requested_method != 'VALIDATION') ? $code : '');

        // If not validation api, wrap the query execution and response handling
        if ($requested_method != 'VALIDATION') {
            $querySections = "
            \$query = \"{$code}\";
            \$trimmedQuery = ltrim(\$query);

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

        // Insert into database
        $insert_data = array(
            "name"          => $className,
            "description"   => $api_description,
            "query"         => $code,
            "company_id"  => $this->company_id ?? 0, // replace with your session value
            //"user_id"       => $this->user_id ?? 0,    // replace with your session value
            "method"        => $requested_method,
            "parameters"    => json_encode($this->input->post("argument_key") ?? []),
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

        // Boilerplate template for API
        $template = <<<'PHP'
<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');
class {$className}
{
    public $ci;
    protected $db;
    public function __construct()
    {
        // Get CI instance from wrapper
        if (function_exists('get_instance')) {
            $this->ci =& get_instance();
            $this->db = $this->ci->load->database('readonly', TRUE);
            $this->Sitefunction = $this->ci->Sitefunction;
            
            // Get token and user_id from headers
            $this->token = $this->ci->input->get_request_header('Authorization', TRUE);
            $this->user_id = $this->ci->input->get_request_header('user_id', TRUE);
        } 
    }

    // Extract answer by field ID from JSON data
    function getAnswerByFieldId($jsonData, $fieldId) {
        $formData = json_decode($jsonData, true);
        $answers = [];
        // loop through sections and questions to find the answer
        foreach ($formData as $section) {
            // loop through question_array which is an array of arrays
            foreach ($section['question_array'] as $questionGroup) {
                // loop through each question in the group
                foreach ($questionGroup as $question) {
                    // Check if the question has the desired field ID
                    if ($question['fvf_main_field_id'] == $fieldId) {
                        return $question['answer']; // Return the answer if found
                        /* Repeat question processing
                        $answers[] = [
                            'answer' => $question['answer'],
                            'repeat_id' => $question['question_repeat_id'],
                            'full_question' => $question
                        ];*/
                    }
                }
            }
        }
        return null; // Return null if not found
        //return $answers;
    }

    // Extract answer optional question ID from JSON data
    function getOptionQuestionAnswerByFieldId($jsonData, $optQuestionId) {
        $formData = json_decode($jsonData, true);
        $answers = []; 

        // loop through sections and questions to find the answer
        foreach ($formData as $section) {
            // loop through question_array which is an array of arrays
            foreach ($section['question_array'] as $questionGroup) {
                // loop through each question in the group
                foreach ($questionGroup as $question) {
                    // Check if this question has option_question_answer data
                    if (isset($question['option_question_answer']) && !empty($question['option_question_answer'])) {
                        // Loop through option_question_answer to find the matching opt_question_id
                        foreach ($question['option_question_answer'] as $optAnswer) {
                            if ($optAnswer['opt_question_id'] == $optQuestionId) {
                                return $optAnswer['fvf_main_op_quest_answer'];
                                /* Repeat question processing
                                $answers[] = [
                                    'answer' => $optAnswer['fvf_main_op_quest_answer'],
                                    'repeat_id' => $question['question_repeat_id'],
                                    'main_answer' => $question['answer'], // Include main dropdown value
                                    'full_question' => $question
                                ];*/
                            }
                        }
                    }
                }
            }
        }
        return null; // Return null if not found
        //return $answers;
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
                $decodedToken = $this->Sitefunction->validateHeaderToken($this->token ?? $token, $this->user_id ?? $user_id);
                if (!$decodedToken) {
                    http_response_code(401);
                    header('Content-Type: application/json');
                    echo json_encode(['status' => 'error', 'message' => "Invalid or expired token.", 'data' => ['records' => []] ]);
                    die;
                }
            }

            // Prepare arguments
            if($method == 'VALIDATION') {
                // Extract form data JSON from POST
                $form_data = $this->ci->input->post('form_answer_json');
                $full_data = $this->ci->input->post('form_data');  // for full form data if needed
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


            // Prepare argument handling code if needed
            {$arguments_code}
            
            {$arguments_check_code}

            // Write form data
            if($method == 'VALIDATION') {
                $userJson = json_decode('{$formData}');
                if (json_last_error() !== JSON_ERROR_NONE) {
                    http_response_code(400);
                    header('Content-Type: application/json');
                    echo json_encode(['status' => 'error', 'message' => "Invalid JSON in form data section.", 'data' => ['records' => []] ]);
                    die;
                }
                    
                // Example: Extract specific fields if needed
                // $exampleField = $this->getAnswerByFieldId('{$formData}', 'example_field_id');
                // You can extract more fields as needed using the getAnswerByFieldId method
                // Use $userJson as needed in your query
                // Loop through all items in userJson
                foreach ($userJson as $obj) {
                    foreach ($obj as $key => $fieldId) {
                        // Handle special case for option_question_id
                        if(strpos($key, 'option_question_id') === 0 ){ // starts with option_question_id
                            // Try to get option question answer
                            $$key = $this->getOptionQuestionAnswerByFieldId(json_encode($form_data), $fieldId);
                            continue; // Skip to next iteration
                        }
                        
                        // Try to get main question answer
                        $$key = $this->getAnswerByFieldId(json_encode($form_data), $fieldId);
                        if ($$key === null) {
                            // Fallback to generic value extraction
                            $$key = $this->getValueFromJson($full_data ?? $form_data, $fieldId);  // Fallback to getValueFromJson if not found
                        }
                    }
                }
                    
                //log_message('debug', 'Validation_api: Var1 ' . print_r($var1, true));
            }
            // End form data

            // Example query logic (replace with your own)
            {$userCode}
            
            // Write your condition here
            {$condition}
            // End your condition

            $result = $data;
            if($method == 'POST') {
                $result = ['status' => 'success', 'message' => 'Data fetched successfully!', 'data' => ['records' => $data]];
            }
            if($method == 'VALIDATION') {
                $result = ['status' => 'success', 'message' => 'Successfully!', 'data' => ['records' => [] ]];
            }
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
        $template = str_replace('{$requested_method}', $requested_method == 'VALIDATION' ? 'POST' : $requested_method, $template);
        $template = str_replace('{$apiType}', $requested_method, $template);
        $template = str_replace('{$userCode}', $querySections, $template);
        
        // Prepare argument handling code if needed
        $arguments   = $this->input->post("argument_key");
        $arguments_code = '';
        if (!empty($arguments) && is_array($arguments)) {
            foreach ($arguments as $arg) {
                if (!empty($arg)) {
                    $arguments_code .= '$' . $arg . ' = $this->ci->input->post("' . $arg . '") ?? $this->ci->input->get("' . $arg . '");' . "\n";
                }
            }
            $arguments_code .= "\n";
        }
        $template = str_replace('{$arguments_code}', $arguments_code, $template);

        // Prepare argument handling code if needed --- IGNORE ---
        if (!empty($arguments_code)) {
            $arguments_check_code = '';
            foreach ($arguments as $arg) {
                if (!empty($arg)) {
                    $arguments_check_code .= 'if (empty($' . $arg . ')) { http_response_code(400); echo json_encode([\'status\' => \'error\', \'message\' => "Argument \'' . $arg . '\' cannot be empty.", \'data\' => [\'records\' => []] ]); die; }' . "\n";
                }
            }
            $template = str_replace('{$arguments_check_code}', $arguments_check_code, $template);
        } else {
            $template = str_replace('{$arguments_check_code}', '', $template);
        }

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
            if (!mkdir($save_path, 0777, true)) {
                die("Failed to create folder: " . $save_path . " Error: " . print_r(error_get_last(), true));
            }
        }
        if(!file_put_contents($save_path . $api_name, $template)) {
            die("Failed to write file: " . $save_path . $api_name . " Error: " . print_r(error_get_last(), true));
        }
        // Redirect to appropriate page
        $url_redirect = 'admin/data_api';
        redirect($url_redirect);
    }

    //This method will save the API code to a file after processing and validation
    public function DataAPIStore_old()
    {
        $this->UrlAccessModel->canAcessSettings([2,7]); //@mitesh@14112024#brokenaccesscontrol
        // Retrieve form data
        
        $api_name        = $this->input->post("api_url");
        $api_description = $this->input->post("api_description");
        $code            = $this->input->post("code");
        $edit_file       = $this->input->post("edit_file");
        
        // Ensure PHP tag exists
        if (strpos(trim($code), '<?php') !== 0) {
            $code = "<?php\n" . $code;
        }
        
        $api_name = ucfirst(str_replace(' ', '_', $api_name)); // Replace spaces with underscores
        // Check if input contains a dot (potential extension)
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

        // Insert into database
        $insert_data = array(
            "api_name"        => $api_name,
            "api_description" => $api_description,
            "code"            => $code,
            "company_id"      => $this->company_id ?? 0, // replace with your session value
            "created_by"      => $this->user_id ?? 0,    // replace with your session value
            "created_at"      => date("Y-m-d H:i:s")
        );
        //echo '<pre>';print_r($insert_data);exit;

        //$userCode = trim(str_replace('<?php', '', $code)); // Remove any existing PHP tags from user code
        // Template for API
//         $template = <<<'PHP'
// <?php
// defined('BASEPATH') OR exit('No direct script access allowed');

// class {$className} extends CI_Controller {

//     protected $db;

//     public function __construct()
//     {
//         $CI =& get_instance();
//         // Load readonly DB connection
//         $this->db = $CI->load->database('readonly', TRUE);
//     }

//     public function index()
//     {
//         {$userCode}
//     }
// }
// PHP;
        // <-- PHP; closing template must be at start of line, no spaces otherwise it won't work
        // Replace placeholder with actual user code
        //$userCode = trim(str_replace('<?php', '', $code)); // Remove any existing PHP tags from user code
        //$code = str_replace('{$userCode}', $userCode, $template);

        // if($edit_file && $edit_file != ''){
        //     $template = $code; // Use existing file name for edits
        // }

        //$template = $code;

        // Raw content from editor
        $userContent = $code;
        
        // Remove PHP tags and duplicates
        $userContent = preg_replace('/^\s*<\?(php)?/i', '', $userContent);
        $userContent = preg_replace('/\?>\s*$/', '', $userContent);
        // Remove BASEPATH line
        $userContent = preg_replace('/if\s*\(\s*!\s*defined\s*\(\s*[\'"]BASEPATH[\'"]\s*\)\s*\)\s*exit\s*\([^\)]*\)\s*;\s*/i', '', $userContent);
        // Remove any require/import for REST_Controller added by user
        $userContent = preg_replace(
            '/require\s+.*REST_Controller\.php.*;\s*/i',
            '',
            $userContent
        );
        // Remove any existing class declarations and closing braces
        $userContent = preg_replace('/class\s+[a-zA-Z0-9_]+\s*(extends\s+[a-zA-Z0-9_]+)?\s*\{/', '', $userContent);
        $userContent = preg_replace('/}\s*$/', '', trim($userContent));
        
        // Remove any user-defined $ci property and constructor
        $userContent = preg_replace('/public\s+\$ci;/', '', $userContent);

        // Remove any user-defined constructor and $db property
        $userContent = preg_replace('/protected\s+\$db;/', '', $userContent);
        
        //$userContent = preg_replace('/public\s+function\s+__construct\s*\([^)]*\)\s*\{[^}]*\}/s', '', $userContent);
        $userContent = preg_replace('/public\s+function\s+__construct\s*\([^)]*\)\s*(\{[^{}]*(?:\{[^{}]*\}[^{}]*)*\})/s', '', $userContent);
        
        // Remove validate token code from editor
        /*$userContent = preg_replace(
            '/\/\/\s*Validate token.*?\$decodedToken.*?die;\s*}/is',
            '',
            $userContent
        );*/
        
        // Remove any preg_match / query security code from editor
        /*$userContent = preg_replace(
            '/if\s*\(\s*!preg_match\s*\(.*?\)\s*\)\s*\{.*?die;\s*\}/is',
            '',
            $userContent
        );
        
        // Remove any $this->db->query() calls that have custom checks
        $userContent = preg_replace(
            '/\/\/\s*Query security check.*?\$this->db->query.*?;/is',
            '',
            $userContent
        );*/
        //echo '<pre>';print_r($userContent);die;
        
        // Block direct DB connections
        $patternsToBlock = [
            '/mysqli_connect\s*\(/i',
            '/new\s+PDO\s*\(/i',
            '/mysql_connect\s*\(/i',
            '/->\s*load\s*->\s*database\s*\(/i'
        ];
        $userContent = preg_replace($patternsToBlock, '// [BLOCKED UNSAFE DB CALL]', $userContent);

        // Enforce our SELECT-only check on all db->query()
        /*$userContent = preg_replace_callback(
            '/(\$this->db->query\s*\(\s*)([\'"])(.*?)([\'"]\s*\))/is',
            function ($matches) {
                $query = $matches[3];
                return <<<PHP
// Query security check (injected by generator)
if (!preg_match('/^SELECT\\s/i', trim("{$query}"))) {
http_response_code(400);
echo json_encode(['status' => 'error', 'message' => 'Only SELECT queries are allowed.']);
die;
}
{$matches[1]}{$matches[2]}{$query}{$matches[4]}
PHP;
            },
            $userContent
        );*/

        // Block Query Builder methods too
        $qbPatterns = [
            '/\$this->db->insert\s*\(/i',
            '/\$this->db->update\s*\(/i',
            '/\$this->db->delete\s*\(/i',
            '/\$this->db->replace\s*\(/i',
            '/\$this->db->truncate\s*\(/i',
            '/\$this->db->empty_table\s*\(/i',
            '/\$this->db->query\s*\(\s*("|\')\s*(INSERT|UPDATE|DELETE|REPLACE|TRUNCATE)\s+/i'
        ];

        foreach ($qbPatterns as $pattern) {
            $userContent = preg_replace(
                $pattern,
                'throw new Exception("Only SELECT queries are allowed (blocked by generator)."); // [BLOCKED]',
                $userContent
            );
        }

        // Trim whitespace
        $userContent = trim($userContent);

        // Check if index() method exists
        $indexSignature = 'public function index($token = "", $user_id="")';
        
        // Find all public functions
        preg_match_all('/public\s+function\s+([a-zA-Z0-9_]+)\s*\(/', $userContent, $matches);
        $functions = $matches[1] ?? [];

        // Ensure token validation exists
        //$tokenValidationCode = '';
        $tokenValidationCode = <<<PHP
        // Validate token
        \$decodedToken = \$this->Sitefunction->validateHeaderToken(\$this->token ?? \$token, \$this->user_id ?? \$user_id);
        if (!\$decodedToken) {
            http_response_code(401);
            echo json_encode(['status' => 'error', 'message' => "Invalid or expired token."]);
            die;
        }

PHP;

        //echo '<pre>';print_r($userContent);die;
        // Wrap code in index() if not present
        if (in_array('index', $functions)) {
            // User already has index() → inject token check if not present
            if (!preg_match('/\$this->Sitefunction->validateHeaderToken/', $userContent)) {
                // Inject after first opening brace of index()
                $userContent = preg_replace(
                    '/public\s+function\s+index\s*\([^)]*\)\s*\{/',
                    "{\$indexSignature} {\n$tokenValidationCode",
                    $userContent,
                    1
                );
            } else {
                // Ensure index() has correct signature
                $userContent = preg_replace(
                    '/public\s+function\s+index\s*\([^)]*\)/',
                    $indexSignature,
                    $userContent,
                    1
                );
            }
            //$userContent = $userContent; // Use modified user code
        } else {
            // If index() doesn't exist, create it and call the first function if available
            if (!empty($functions)) {
                $mainMethod = $functions[0];
                $indexWrapper = <<<PHP
{$indexSignature}
{
    // Default GET method check
    if (\$_SERVER['REQUEST_METHOD'] !== 'GET') {
        http_response_code(405);
        echo json_encode(['status' => 'error', 'message' => "Method not allowed."]);
        die;
    }
    
    try {
        // Validate token
        {$tokenValidationCode}

        \$this->{$mainMethod}(\$token, \$user_id);
    } catch (Exception \$e) {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => \$e->getMessage()]);
    }
}
PHP;
        $userContent .= $indexWrapper;
    } else {
        // Wrap all code in index() if no functions exist
        $indentedUserCode = preg_replace('/^/m', '        ', $userContent);
        $userContent = <<<PHP

{$indexSignature}
{
    // Default GET method check
    if (\$_SERVER['REQUEST_METHOD'] !== 'GET') {
        http_response_code(405);
        echo json_encode(['status' => 'error', 'message' => "Method not allowed."]);
        die;
    }

    try {
        // Validate token
        {$tokenValidationCode}

        {$indentedUserCode}
    } catch (Exception \$e) {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => \$e->getMessage()]);
    }
}
PHP;
    }
}

// Indent user code for class scope
$indentedCode = preg_replace('/^/m', '    ', $userContent);
//$indentedCode = $userContent;

// Build final template
$finalContent = <<<PHP
<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

class {$className}
{
    public \$ci;
    protected \$db;

    public function __construct()
    {
        // Get CI instance from wrapper
        if (function_exists('get_instance')) {
            \$this->ci =& get_instance();
            \$this->db = \$this->ci->load->database('readonly', TRUE);
            \$this->Sitefunction = \$this->ci->Sitefunction;
            
            // Get token and user_id from headers
            \$this->token = \$this->ci->input->get_request_header('Authorization', TRUE);
            \$this->user_id = \$this->ci->input->get_request_header('user_id', TRUE);
        }
    }

    
    
{$indentedCode}
}
PHP;
        // <-- PHP; closing template must be at start of line, no spaces otherwise it won't work
        
        // Save as a file
        $save_path = FCPATH . "uploads/apis/"; // Ensure this directory exists and is writable

        if (!is_dir($save_path)) {
            //mkdir($save_path, 0777, true);
            if (!mkdir($save_path, 0777, true)) {
                die("Failed to create folder: " . $save_path . " Error: " . print_r(error_get_last(), true));
            }
        }
        
        if(!file_put_contents($save_path . $api_name, $finalContent)) {
            die("Failed to write file: " . $save_path . $api_name . " Error: " . print_r(error_get_last(), true));
        }

        
        // Redirect to appropriate page
        $url_redirect = 'admin/data_api';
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
        
        $this->load->view("module/module_new/data_api", ["api_files" => $api_files, "edit_data" => $editData ]);
    }

    public function botExternalAPI()
    {
        $canAccessThis = true;
        if($this->user_role == 7)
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
        $this->UrlAccessModel->canAcessSettings($userRole); //@bhavesh@25092025#brokenaccesscontrol
        $editFile = $this->input->get("file");

        $data['list'] = $this->db->query('select * from externalBotApi where deleted_at IS NULL AND (company_id IS NULL OR company_id = '.$this->company_id.') ORDER BY created_at DESC')->result();
        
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
                die("File not found: " . $file_path . " Error: " . print_r(error_get_last(), true));
            }
            $fileContent = file_get_contents($file_path);
            $fetchData = $this->Sitefunction->fetchDataSingleRow(
                            "externalBotApi",
                            ["name" => $editFile]
                        );
            
            $editData = (object) array("api_name" => $editFile, "dag_run_id" => $fetchData->dag_run_id ?? '', "description" => $fetchData->description ?? '', "code" => $fileContent ? $fileContent : '');
        }

        $this->load->view("module/module_new/bot_external_api", ["edit_data" => $editData ?? '', 'list' => $data['list'] ]);
    }

    public function botExternalAPIStore()
    {
        $userRole = $this->user_role;
        
        $this->UrlAccessModel->canAcessSettings($userRole); //@mitesh@14112024#brokenaccesscontrol
        // Retrieve form data
        
        $api_name        = $this->input->post("api_url");
        $api_description = $this->input->post("api_description");
        $code            = $this->input->post("code");
        $edit_file       = $this->input->post("edit_file");
        $edit_dag        = $this->input->post("dag_run_id");

        // Ensure PHP tag exists
        // if (strpos(trim($code), '<?php') !== 0) {
        //     $code = "<?php\n" . $code;
        // }
        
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
            "query"       => $code,
            "user_id"     => $this->user_id ?? 0,    // replace with your session value
            "company_id"     => $this->company_id ?? 0,    // replace with your session value
        );
        //echo '<pre>';print_r($insert_data);exit;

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
            //mkdir($save_path, 0777, true);
            if (!mkdir($save_path, 0777, true)) {
                die("Failed to create folder: " . $save_path . " Error: " . print_r(error_get_last(), true));
            }
        }
        
        if(!file_put_contents($save_path . $api_name, $code)) {
            die("Failed to write file: " . $save_path . $api_name . " Error: " . print_r(error_get_last(), true));
        }


        //DAG file create
        // Suppose you already handled upload
        $filePath = base_url('uploads/botApis/' . $api_name);
        $miliseconds = substr(str_replace('.', '', microtime(true)), -3); 
        $randomNo = rand(100, 999);
        $dag_run_id = $miliseconds.$randomNo;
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
                ]
            ];
            //echo '<pre>';print_r($payload);//exit;
            // Encode as JSON
            $jsonData = json_encode($payload);

            if($_SERVER['HTTP_HOST'] == 'devn.dfos.co' || $_SERVER['HTTP_HOST'] == 'qa.dfos.co'){
                // API endpoint
                $burl = "https://qabot.dfos.co:8080/";
            } else {
                // API endpoint
                $burl = "https://bot.dfos.co:8080/";
            }

            // API endpoint
            $url = $burl . "api/v1/dags/dag_creator_trial_v3_2/dagRuns";
            $apiUser = 'bot_engine';
            $apiPass = ')zY^D9z=5;j`vHyh';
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
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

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

        echo "DAG created successfully! Run ID: " . $result['dag_run_id'];
        
        // Redirect to appropriate page
        $url_redirect = 'admin/bot_external_api';
        redirect($url_redirect);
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
        $this->UrlAccessModel->canAcessSettings($userRole); //@mitesh@14112024#brokenaccesscontrol

        // Retrieve form data
        $dag_run_id        = $this->input->post("dag_run_id");
        $data = $this->Sitefunction->getIdWiseData("externalBotApi","dag_run_id",$dag_run_id);
        // Insert into database
        try {
            $payload = [
                "dag_run_id" => $dag_run_id,
                "conf" => [
                    "dfos_file_path" => base_url('uploads/botApis/' . $data->name) ?? "",
                    "url"            => site_url(),
                    //"dag_id"       => $name ?? "",
                    "php_dag_id"     => str_replace('.txt', '', $data->name) ?? "", // Remove .txt for dag_id
                    "date"           => date("Y_m_d"), // or pass from form
                    "description"    => $data->description ?? "",
                    "user_id"        => $this->user_id ?? 0,    // replace with your session value
                ]
            ];
            //echo '<pre>';print_r($payload);exit;
            // Encode as JSON
            $jsonData = json_encode($payload);

            if($_SERVER['HTTP_HOST'] == 'devn.dfos.co' || $_SERVER['HTTP_HOST'] == 'qa.dfos.co'){
                // API endpoint
                $burl = "https://qabot.dfos.co:8080/";
            } else {
                // API endpoint
                $burl = "https://bot.dfos.co:8080/";
            }

            // API endpoint
            $url = $burl . "api/v1/dags/dag_creator_trial_v3_2/dagRuns";
            $apiUser = 'bot_engine';
            $apiPass = ')zY^D9z=5;j`vHyh';
            // cURL init
            $ch = curl_init($url);

            /*curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POST, true);
            //curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                "Content-Type: application/json",
                "Authorization: Basic " . base64_encode("bot_engine:)zY^D9z=5;j`vHyh")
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
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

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
                $this->db->where('dag_run_id', $dag_run_id);
                $this->db->update('externalBotApi', array("updated_at" => date("Y-m-d H:i:s"), "run_status" => 1, "dag_user" => $this->user_id));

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
        $this->UrlAccessModel->canAcessSettings($userRole); //@mitesh@14112024#brokenaccesscontrol

        // Retrieve form data
        $dag_run_id = $this->input->post("dag_run_id");
        $status    = $this->input->post("status"); // 2 = start, 3 = pause
        $data = $this->Sitefunction->getIdWiseData("externalBotApi","dag_run_id",$dag_run_id);
        $php_dag_id = str_replace('.txt', '', $data->name);

        // Validate DAG creation using curl (check if DAG exists)
        try {
            if($_SERVER['HTTP_HOST'] == 'devn.dfos.co' || $_SERVER['HTTP_HOST'] == 'qa.dfos.co'){
                $burl = "https://qabot.dfos.co:8080/";
            } else {
                $burl = "https://bot.dfos.co:8080/";
            }

            // First, verify DAG exists
            $checkUrl = $burl . "api/v1/dags/" . $php_dag_id;
            $apiUser = 'bot_engine';
            $apiPass = ')zY^D9z=5;j`vHyh';
            
            $ch = curl_init($checkUrl);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_ENCODING, '');
            curl_setopt($ch, CURLOPT_MAXREDIRS, 10);
            curl_setopt($ch, CURLOPT_TIMEOUT, 0);
            curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
            curl_setopt($ch, CURLOPT_USERPWD, "$apiUser:$apiPass");
            curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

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
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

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
        $this->UrlAccessModel->canAcessSettings($userRole); //@mitesh@14112024#brokenaccesscontrol

        // Retrieve form data
        $dag_run_id = $this->input->post("dag_run_id");
        $data = $this->Sitefunction->getIdWiseData("externalBotApi","dag_run_id",$dag_run_id);
        $php_dag_id = str_replace('.txt', '', $data->name);

        // Validate DAG creation using curl (check if DAG exists)
        try {
            if($_SERVER['HTTP_HOST'] == 'devn.dfos.co' || $_SERVER['HTTP_HOST'] == 'qa.dfos.co'){
                $burl = "https://qabot.dfos.co:8080/";
            } else {
                $burl = "https://bot.dfos.co:8080/";
            }

            // First, verify DAG exists
            $checkUrl = $burl . "api/v1/dags/" . $php_dag_id;
            $apiUser = 'bot_engine';
            $apiPass = ')zY^D9z=5;j`vHyh';
            
            $ch = curl_init($checkUrl);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_ENCODING, '');
            curl_setopt($ch, CURLOPT_MAXREDIRS, 10);
            curl_setopt($ch, CURLOPT_TIMEOUT, 0);
            curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
            curl_setopt($ch, CURLOPT_USERPWD, "$apiUser:$apiPass");
            curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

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
            
            $this->db->where('dag_run_id', $dag_run_id);
            $this->db->update('externalBotApi', array("updated_at" => date("Y-m-d H:i:s"), "run_status" => 4, "dag_user" => $this->user_id));
            
            $this->session->set_flashdata('success', "DAG is active now start dag!");
            echo "DAG is active now start DAG"; die;
        } catch (Exception $e) {
            log_message('error', "DAG operation failed: " . $e->getMessage());
            $this->session->set_flashdata('error', $e->getMessage());
            echo "Error: " . $e->getMessage(); die;
        }
    }
     
    // @bhavesh@18092025 - End Data API
}
