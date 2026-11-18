<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}
require APPPATH . '/libraries/REST_Controller.php';
//@kiran@27102025 - Hero moto vendor configuration via script or bulk upload
class FormCloneMultipleModuleController extends REST_Controller {
    
    public function __construct(){
        parent::__construct();
        $this->load->library('authorizationcheck');
    }
    
    public function clone_multiple_module_post() {
        try {
            $input = $this->input->post();
            $requiredFields = ['user_id', 'form_id', 'module_ids'];
            
            $param_error = $this->authorizationcheck->checkRequiredParameters($requiredFields,'post');
            if ($param_error):
                $this->response($param_error, 403);
            endif;

            $decodedToken = $this->validateHeaderToken($input['user_id']);
            if (!$decodedToken) :
                $response = ['status' => 'invalid', 'message' => SESSION_EXPIRE_MSG];
                $this->response($response, 403);
            endif;

            // Get form data
            $formData = $this->getFormDetails($input['form_id']);

            $module_ids = is_array($input['module_ids']) ? $input['module_ids'] : explode(',',$input['module_ids']);
            $input['module_ids'] = array_map('intval', $module_ids);
            
            // Get module data in single query
            $modulesList = $this->db->from('modules')
                ->select('module_id,company_id,module_name')
                ->where_in('module_id', $input['module_ids'])
                ->where('deleted_at','0000-00-00 00:00:00')
                ->get()
                ->result();
            if(empty($modulesList)){
                $response = ['status' => 'error', 'message' => 'Module Data not found'];
                $this->response($response, 400);
            }

            // Check existing forms in BULK
            $existingForms = $this->getExistingFormsBulk($modulesList, $formData->fvf_main_form_name);
            
            // Filter out modules that already have the form
            $modulesToProcess = $this->filterExistingModules($modulesList, $existingForms);
            
            if(empty($modulesToProcess)) {
                $response = [
                    'status' => 'success', 
                    'message' => 'Form already exists in all selected modules'
                ];
                $this->response($response, 200);
            }

            // PRELOAD ALL DATA ONCE - Key optimization (main call)
            $preloadedData = $this->preloadAllFormDataRecursive($formData->fvf_main_form_id);

            // Process in chunks
            $chunkSize = 10;
            $chunks = array_chunk($modulesToProcess, $chunkSize);
            
            $results = [
                'total_modules' => count($modulesList),
                'successful' => 0,
                'skipped' => count($modulesList) - count($modulesToProcess),
                'errors' => []
            ];
                        
            foreach($chunks as $chunkIndex => $chunk) {
                $chunkResult = $this->processModuleChunk($chunk, $formData, $preloadedData);
                $results['successful'] += $chunkResult['successful'];
                $results['errors'] = array_merge($results['errors'], $chunkResult['errors']);
                
                // Add delay between chunks
                if($chunkIndex < count($chunks) - 1) {
                    usleep(300000); // 0.3 second delay
                }
            }

            $response = [
                'status' => 'success',
                'message' => 'Cloning completed',
                'results' => $results
            ];
            $this->response($response, 200);

        } catch (Exception $e) {
            $response = ['status' => 'error', 'message' => $e->getMessage()];
            $this->response($response, 400);
        }
    }

    // SINGLE RECURSIVE METHOD TO LOAD ALL FORMS
    private function preloadAllFormDataRecursive($formId, $isSecondary = null, &$allData = []) {
        // Prevent infinite recursion
        if (isset($allData[$formId])) {
            return $allData;
        }
        
        // Load current form data
        $currentFormData = $this->loadSingleFormData($formId, $isSecondary);
        $allData[$formId] = $currentFormData;
        
        // Recursively load secondary forms
        if (!empty($currentFormData['secondary_forms'])) {
            foreach ($currentFormData['secondary_forms'] as $secondaryForm) {
                $this->preloadAllFormDataRecursive($secondaryForm->fvf_main_form_id, 1, $allData);
            }
        }
        
        // Recursively load information forms
        if (!empty($currentFormData['information_forms'])) {
            foreach ($currentFormData['information_forms'] as $infoForm) {
                $this->preloadAllFormDataRecursive($infoForm->fvf_main_form_id, 1, $allData);
            }
        }
        
        return $allData;
    }
    // Helper method to load single form data
    private function loadSingleFormData($formId, $isSecondary = null) {
        // Preload questions first to use in options query
        $questions = $this->db->from('form_via_form_main_fields')
            ->where('fvf_main_form_id', $formId)
            ->where('deleted_at', '0000-00-00 00:00:00')
            ->order_by('order_sequence', 'asc')
            ->get()->result();
        
        $questionIds = array_column($questions, 'fvf_main_field_id');
        
        $connectors = [];
        $if_conditions = [];
        $process_conditions = [];
        $secondary_forms = [];
        $information_forms = [];
        $sequence_approvers = [];
        $external_forms = [];
        
        if ($isSecondary == null) {
            $connectors = $this->db->get_where('form_via_form_node_connector', [
                'deleted_at' => '0000-00-00 00:00:00',
                'fvf_main_form_id' => $formId,
            ])->result();
            
            $if_conditions = $this->db->get_where('form_via_form_if_blocks', [
                'form_id' => $formId,
                'deleted_at' => null
            ])->result();
            
            $process_conditions = $this->db->get_where('form_via_form_processcate_conditions', [
                'form_id' => $formId,
            ])->result();
            
            $secondary_forms = $this->db->from('form_via_form_main_forms')
                ->where('linked_main_form', $formId)
                ->where('is_secondary', 1)
                ->where('deleted_at', '0000-00-00 00:00:00')
                ->get()->result();
            
            $information_forms = $this->db->from('form_via_form_main_forms')
                ->where('linked_main_form', $formId)
                ->where('is_informationform', 1)
                ->where('deleted_at', '0000-00-00 00:00:00')
                ->get()->result();
                
            $sequence_approvers = $this->db->get_where('form_via_form_main_approvers', [
                'form_id' => $formId,
                'deleted_at' => '0000-00-00 00:00:00'
            ])->result();
            
            $external_forms = $this->db->get_where('form_via_form_external_questions', [
                'form_id' => $formId,
                'deleted_at' => NULL
            ])->result();
        }
        
        return [
            'sections' => $this->db->from('form_via_form_main_sections')
                ->where('fvf_main_form_id', $formId)
                ->where('deleted_at', '0000-00-00 00:00:00')
                ->order_by('order_sequence', 'asc')
                ->get()->result(),
                
            'questions' => $questions,
            
            'questions_by_section' => $this->organizeQuestionsBySection($questions),
            
            'options' => !empty($questionIds) ? $this->db->from('form_via_form_main_field_options')
                ->where_in('fvf_main_field_id', $questionIds)
                ->where('deleted_at', '0000-00-00 00:00:00')
                ->get()->result() : [],
                
            'option_questions' => !empty($questionIds) ? $this->db->from('form_via_form_main_fields_opt_questions')
                ->where_in('question_id', $questionIds)
                ->where('deleted_at', '0000-00-00 00:00:00')
                ->get()->result() : [],
            
            'connectors' => $connectors,
            
            'if_conditions' => $if_conditions,
            
            'process_conditions' => $process_conditions,
            
            'secondary_forms' => $secondary_forms,
            
            'information_forms' => $information_forms,
                
            'sequence_approvers' => $sequence_approvers,
            
            'external_forms' => $external_forms
        ];
    }

    private function organizeQuestionsBySection($questions) {
        $organized = [];
        foreach ($questions as $question) {
            $organized[$question->fvf_section_id][] = $question;
        }
        return $organized;
    }

    private function getExistingFormsBulk($modulesList, $formName) {
        $moduleIds = array_column($modulesList, 'module_id');
        
        return $this->db->from('form_via_form_main_forms')
            ->select('module_id')
            ->where_in('module_id', $moduleIds)
            ->where('fvf_main_form_name', $formName)
            ->where('(linked_main_form IS NULL OR linked_main_form = 0)')
            ->where('deleted_at', '0000-00-00 00:00:00')
            ->get()
            ->result();
    }

    private function filterExistingModules($modulesList, $existingForms) {
        $existingModuleIds = array_column($existingForms, 'module_id');
        
        return array_filter($modulesList, function($module) use ($existingModuleIds) {
            return !in_array($module->module_id, $existingModuleIds);
        });
    }

    private function processModuleChunk($chunk, $formData, $preloadedData) {
        $result = ['successful' => 0, 'errors' => []];
        
        foreach($chunk as $moduleData) {
            try {
                // Individual transaction per module
                $this->db->trans_start();
                
                $this->cloneToSingleModule($formData, $moduleData, $preloadedData);
                
                $this->db->trans_commit();
                $result['successful']++;
                
            } catch (Exception $e) {
                $this->db->trans_rollback();
                $result['errors'][] = "Module {$moduleData->module_id} ({$moduleData->module_name}): " . $e->getMessage();
            }
        }
        
        return $result;
    }

    private function cloneToSingleModule($formData, $moduleData, $preloadedData) {

        $existingMainFormID = $formData->fvf_main_form_id;

        // Clone main form data
        $mainFormID = $this->cloneFormDataOptimized($formData, null, $moduleData, $preloadedData[$existingMainFormID]);
        
        if(!$formData->linked_main_form) {
            $this->cloneIFblockconditionsOptimized($formData, $mainFormID, $preloadedData[$existingMainFormID]['if_conditions']);
            $this->cloneProcessConditionsOptimized($formData, $mainFormID, $preloadedData[$existingMainFormID]['process_conditions']);
        }

        // Clone all related data using preloaded information
        $this->cloneConnectorDataOptimized($formData, $mainFormID, $preloadedData[$existingMainFormID]['connectors']);
        
        $this->cloneSequenceApproversOptimized($formData, $mainFormID, $preloadedData[$existingMainFormID]['sequence_approvers']);
        
        if(!$formData->is_informationform) {
            $this->cloneBotDataOptimized($formData, $mainFormID);
        }
        
        // Clone sections and questions
        $sectionIdMap = $this->cloneSectionQuestionsOptimized($formData, $mainFormID, $preloadedData[$existingMainFormID]);
        
        // Clone secondary and information forms
        $this->cloneSecondaryFormsOptimized($formData, $mainFormID, $moduleData, $preloadedData);
        $this->cloneInformationFormOptimized($formData, $mainFormID, $moduleData, $preloadedData);
        
        // Clone external forms
        $this->cloneExternalFormDataOptimized($formData, $mainFormID, $preloadedData[$existingMainFormID]['external_forms']);
    }

    // OPTIMIZED CLONE METHODS USING PRELOADED DATA

    private function cloneFormDataOptimized($formData, $linkedMainForm = null, $sendmoduleData = null, $preloadedData = null) {
        $formInsert = (array)$formData;
        unset($formInsert['fvf_main_form_id']);
        
        if($formData->linked_main_form){
            $formInsert['linked_main_form'] = $linkedMainForm ? $linkedMainForm : 0;
        } else {
            $formInsert['workflow_approve_status'] = $formData->fvf_main_form_name == 'NPD MASTER' ? 9 : 8; // 8-Hidden, 9-NPD master
        }

        $formInsert['company_id'] = $sendmoduleData ? $sendmoduleData->company_id : $formInsert['company_id'];
        $formInsert['module_id'] = $sendmoduleData ? $sendmoduleData->module_id : $formInsert['module_id'];
        $formInsert['created_at'] = CURRENT_DATETIME;
        $formInsert['updated_at'] = CURRENT_DATETIME;

        $this->db->insert("form_via_form_main_forms", $formInsert);
        $new_form_id = $this->db->insert_id();

        if(!$new_form_id){
            throw new Exception('Failed to clone form data');
        }
        
        return $new_form_id;
    }

    private function cloneSectionQuestionsOptimized($formData, $new_form_id, $preloadedData) {
        if (empty($preloadedData['sections'])) return [];
        
        $sectionIdMap = [];
        $questionIdMap = [];

        // First clone all sections
        foreach ($preloadedData['sections'] as $section) {
            $dataSection = $this->prepareInsertData((array)$section, [
                'fvf_section_id' => null,
                'fvf_main_form_id' => $new_form_id,
                'order_sequence' => $section->order_sequence,
                'created_at' => CURRENT_DATETIME,
                'updated_at' => CURRENT_DATETIME
            ]);

            $this->db->insert('form_via_form_main_sections', $dataSection);
            $new_section_id = $this->db->insert_id();
            $sectionIdMap[$section->fvf_section_id] = $new_section_id;
        }

        // Then clone all questions with section mapping
        foreach ($preloadedData['questions'] as $question) {
            $new_section_id = $sectionIdMap[$question->fvf_section_id] ?? null;
            if (!$new_section_id) continue;

            $data = $this->prepareInsertData((array)$question, [
                'fvf_main_field_id' => null,
                'fvf_main_form_id' => $new_form_id,
                'fvf_section_id' => $new_section_id,
                'created_at' => CURRENT_DATETIME,
                'updated_at' => CURRENT_DATETIME,
                'order_sequence' => $question->order_sequence,
            ]);

            // Handle API URL module_id update
            if($question->fvf_main_field_type == 'Api'){
                $data['api_url'] = $this->updateApiUrlModuleId($question->api_url, $new_form_id);
            }

            // Handle DrillDown relational question
            if($question->fvf_main_field_type == 'DrillDown'){
                $data = $this->updateDrillDownQuestion($data, $new_form_id);
            }
            
            $this->db->insert('form_via_form_main_fields', $data);
            $new_question_id = $this->db->insert_id();
            $questionIdMap[$question->fvf_main_field_id] = $new_question_id;

            // Update conditions with new question ID
            if ($new_question_id) {
                $this->updateConditionQuestionIds($new_form_id, $question->fvf_main_field_id, $new_question_id);
                // Handle ExternalApi question
                if($question->fvf_main_field_type == 'ExternalApi'){
                    $this->insertExternalApiQuestionData($question, $new_question_id);
                }
            }
        }

        // Clone options and option questions
        $this->cloneOptionsOptimized($preloadedData['options'], $questionIdMap, $preloadedData['option_questions']);

        return $sectionIdMap;
    }

    private function cloneOptionsOptimized($options, $questionIdMap, $optionQuestions) {
        $optionIdMap = [];
        
        // Clone options
        foreach ($options as $option) {
            $new_question_id = $questionIdMap[$option->fvf_main_field_id] ?? null;
            if (!$new_question_id) continue;

            $data = $this->prepareInsertData((array)$option, [
                'fvf_main_field_option_id' => null,
                'fvf_main_field_id' => $new_question_id,
                'created_at' => CURRENT_DATETIME,
                'updated_at' => CURRENT_DATETIME,
            ]);
            
            $this->db->insert('form_via_form_main_field_options', $data);
            $new_option_id = $this->db->insert_id();
            $optionIdMap[$option->fvf_main_field_option_id] = $new_option_id;
        }

        // Clone option questions
        foreach ($optionQuestions as $opt_question) {
            $new_question_id = $questionIdMap[$opt_question->question_id] ?? null;
            $new_option_id = $optionIdMap[$opt_question->option_id] ?? null;
            
            if (!$new_question_id || !$new_option_id) continue;

            $data = $this->prepareInsertData((array)$opt_question, [
                'opt_question_id' => null,
                'question_id' => $new_question_id,
                'option_id' => $new_option_id,
                'created_at' => CURRENT_DATETIME,
                'updated_at' => CURRENT_DATETIME
            ]);
            
            $this->db->insert('form_via_form_main_fields_opt_questions', $data);
        }
    }

    private function updateApiUrlModuleId($api_url, $new_form_id) {
        $parsed_url = parse_url($api_url);

        // Get the new module_id from the newly created form
        $new_module_id = $this->db->get_where('form_via_form_main_forms', [
            'fvf_main_form_id' => $new_form_id,
            'deleted_at' => '0000-00-00 00:00:00'
        ])->row()->module_id ?? null;
        if (!$new_module_id) {
            return $api_url;
        }
        
        // Handle the specific URL pattern: https://flask.dfos.co/heromotocorp/scheduling-request/getAllNPDForms.php/618
        if (isset($parsed_url['path'])) {
            $path = $parsed_url['path'];
            // Check if the path ends with a number (module ID)
            if (preg_match('#/(\d+)$#', $path, $matches)) {
                $old_module_id = $matches[1];
                // Replace the old module ID with the new one in the path
                $new_path = preg_replace('#/\d+$#', '/' . $new_module_id, $path);
                
                // Reconstruct the URL
                $new_url = (isset($parsed_url['scheme']) ? $parsed_url['scheme'] . '://' : '') .
                        (isset($parsed_url['host']) ? $parsed_url['host'] : '') .
                        $new_path .
                        (isset($parsed_url['query']) ? '?' . $parsed_url['query'] : '') .
                        (isset($parsed_url['fragment']) ? '#' . $parsed_url['fragment'] : '');
                
                return $new_url;
            }
        }

        // Fallback: Check for moduleId in query parameters (original logic)
        if (isset($parsed_url['query'])) {
            parse_str($parsed_url['query'], $query_params);
            if (isset($query_params['moduleId'])) {
                if ($new_module_id) {
                    $query_params['moduleId'] = $new_module_id;
                    $new_query_string = http_build_query($query_params);
                    return (isset($parsed_url['scheme']) ? $parsed_url['scheme'] . '://' : '') .
                           (isset($parsed_url['host']) ? $parsed_url['host'] : '') .
                           (isset($parsed_url['path']) ? $parsed_url['path'] : '') .
                           '?' . $new_query_string;
                }
            }
        }
        return $api_url;
    }

    private function updateDrillDownQuestion($data, $new_form_id) {
        $supplierNameQuestion = $this->db->get_where('form_via_form_main_fields', [
            'fvf_main_field_name' => 'Supplier Name',
            'fvf_main_field_type' => 'Api',
            'fvf_main_form_id' => $new_form_id,
            'deleted_at' => '0000-00-00 00:00:00'
        ])->row();
        
        if($supplierNameQuestion){
            $data['drilldown_relational_qn_id'] = $supplierNameQuestion->fvf_main_field_id;
        }
        
        return $data;
    }

    function insertExternalApiQuestionData($question, $new_question_id) {
        //Find externalApi data
        $externalApiData = $this->db->get_where('form_via_form_main_field_configurations', [
            'question_id' => $question->fvf_main_field_id
        ])->result();
        if(empty($externalApiData)) return;
        foreach($externalApiData as $extApi) {
            $insertExternalApiData = (array)$extApi;
            $insertExternalApiData['question_id'] = $new_question_id;
            $insertExternalApiData['created_at'] = CURRENT_DATETIME;
            $insertExternalApiData['updated_at'] = CURRENT_DATETIME;
            unset($insertExternalApiData['id']);
            $this->db->insert('form_via_form_main_field_configurations', $insertExternalApiData);
        }
    }

    private function updateConditionQuestionIds($new_form_id, $old_question_id, $new_question_id) {
        // Update IF blocks if matching records exist
        $cnt = $this->db->from('form_via_form_if_blocks')
            ->where('left_form_id', $new_form_id)
            ->where('question_id', $old_question_id)
            ->count_all_results();
        if ($cnt > 0) {
            $this->db->where('left_form_id', $new_form_id)
             ->where('question_id', $old_question_id)
             ->update('form_via_form_if_blocks', ['question_id' => $new_question_id]);
        }

        // Update process conditions if matching records exist
        $cnt = $this->db->from('form_via_form_processcate_conditions')
            ->where('left_form_id', $new_form_id)
            ->where('question_id', $old_question_id)
            ->count_all_results();
        if ($cnt > 0) {
            $this->db->where('left_form_id', $new_form_id)
             ->where('question_id', $old_question_id)
             ->update('form_via_form_processcate_conditions', ['question_id' => $new_question_id]);
        }
    }

    private function cloneConnectorDataOptimized($formData, $new_form_id, $connectors) {
        if(!$connectors) return;
        
        $connectorIdMap = [];
        
        foreach ($connectors as $connectorData) {
            $oldConnectorID = $connectorData->fvf_node_connector_id;
            $data = $this->prepareInsertData((array)$connectorData, [
                'fvf_node_connector_id' => null,
                'fvf_main_form_id' => $new_form_id,
                'left_node_id' => $connectorData->left_node_id == $formData->fvf_main_form_id ? $new_form_id : $connectorData->left_node_id,
                'created_at' => CURRENT_DATETIME,
                'updated_at' => CURRENT_DATETIME
            ]);
            
            $this->db->insert('form_via_form_node_connector', $data);
            $new_connector_id = $this->db->insert_id();
            $connectorIdMap[$oldConnectorID] = $new_connector_id;

            // Update IFblock conditions connectorID
            $this->db->where('connector_id', $oldConnectorID);
            $this->db->where('form_id', $new_form_id);
            $this->db->update('form_via_form_if_blocks', ['connector_id' => $new_connector_id]);
        }
    }

    private function cloneIFblockconditionsOptimized($formData, $new_form_id, $ifconditions) {
        if(!$ifconditions) return;
        
        foreach ($ifconditions as $ifblockdata) {
            $data = $this->prepareInsertData((array)$ifblockdata, [
                'id' => null,
                'form_id' => $new_form_id,
                'left_form_id' => $ifblockdata->left_form_id == $formData->fvf_main_form_id ? $new_form_id : $ifblockdata->left_form_id,
                'created_at' => CURRENT_DATETIME,
                'updated_at' => CURRENT_DATETIME
            ]);
            
            $this->db->insert('form_via_form_if_blocks', $data);
            $new_ifblock_id = $this->db->insert_id();
            
            // Update uniqueID to new entries
            $this->db->where('unique_id', $ifblockdata->unique_id);
            $this->db->where('form_id', $new_form_id);
            $this->db->update('form_via_form_if_blocks', ['unique_id' => $new_ifblock_id]);
        }
    }

    private function cloneProcessConditionsOptimized($formData, $new_form_id, $processconditions) {
        if(!$processconditions) return;
        
        foreach ($processconditions as $processdata) {
            $data = $this->prepareInsertData((array)$processdata, [
                'id' => null,
                'form_id' => $new_form_id,
                'left_form_id' => $processdata->left_form_id == $formData->fvf_main_form_id ? $new_form_id : $processdata->left_form_id,
                'edit_disable_form_id' => $processdata->edit_disable_form_id == $formData->fvf_main_form_id ? $new_form_id : $processdata->edit_disable_form_id,
                'created_at' => CURRENT_DATETIME,
                'updated_at' => CURRENT_DATETIME
            ]);
            
            unset($data['retrigger_form_id']);
            $this->db->insert('form_via_form_processcate_conditions', $data);
        }
    }

    private function cloneBotDataOptimized($formData, $new_form_id) {

        $botlist = $this->db->get_where('bot_configurations', [
            'form_id' => $formData->fvf_main_form_id,
            'modules_url_id' => null,
            'deleted_at' => null
        ])->result();
        
        if(!$botlist) return;
        
        foreach ($botlist as $botdata) {
            $data = (array)$botdata;
            unset($data['id'], $data['bot_user'], $data['bot_pass'], $data['bot_description'], $data['alarm_id']);
            
            $data = $this->prepareInsertData($data, [
                'form_id' => $new_form_id,
                'created_at' => CURRENT_DATETIME,
                'updated_at' => CURRENT_DATETIME
            ]);
            
            $this->db->insert('bot_configurations', $data);
        }
    }

    private function cloneSequenceApproversOptimized($formData, $new_form_id, $seqaprs) {
        if(!$seqaprs) return;
        
        foreach ($seqaprs as $seqapr) {
            $data = $this->prepareInsertData((array)$seqapr, [
                'id' => null,
                'form_id' => $new_form_id,
                'approver_id' => 0,
                'created_at' => CURRENT_DATETIME,
                'updated_at' => CURRENT_DATETIME,
                'deleted_at' => '0000-00-00 00:00:00'
            ]);
            
            $this->db->insert('form_via_form_main_approvers', $data);
        }
    }

    private function cloneSecondaryFormsOptimized($formData, $new_form_id, $moduleData, $preloadedData) {

        $secondaryForms = isset($preloadedData[$formData->fvf_main_form_id]['secondary_forms']) ? $preloadedData[$formData->fvf_main_form_id]['secondary_forms'] : null;
        
        if(!$secondaryForms) return;
        
        foreach($secondaryForms as $form){
            
            //Clone secondary form
            $new_secondary_form_id = $this->cloneFormDataOptimized($form, $new_form_id, $moduleData);
            
            //Clone secondary form questions
            $this->cloneSectionQuestionsOptimized($formData, $new_secondary_form_id, $preloadedData[$form->fvf_main_form_id]);

            //Clone main form bot data
            $this->cloneBotDataOptimized($form, $new_secondary_form_id);

            $this->updateIFblockProcessConditionsOptimized($form, $new_form_id, $new_secondary_form_id);
        }
    }

    private function cloneInformationFormOptimized($formData, $new_form_id, $moduleData, $preloadedData) {
        $informationForms = isset($preloadedData[$formData->fvf_main_form_id]['information_forms']) ? $preloadedData[$formData->fvf_main_form_id]['information_forms'] : null;
        
        foreach($informationForms as $form){
            
            //Clone information form
            $new_information_form_id = $this->cloneFormDataOptimized($form, $new_form_id, $moduleData);
            
            //Clone section questions
            $this->cloneSectionQuestionsOptimized($formData, $new_information_form_id, $preloadedData[$form->fvf_main_form_id]);

            //@kiran@11122025 - Update TypeID for information Form Node
            $this->db->query("UPDATE form_via_form_node_connector SET typeID = {$new_information_form_id} WHERE fvf_main_form_id = {$new_form_id} AND typeID = {$form->fvf_main_form_id}");
        }

    }

    private function cloneExternalFormDataOptimized($formData, $new_form_id, $externalForms) {
        if(!$externalForms) return;
        
        foreach ($externalForms as $externalFormQn) {
            $data = $this->prepareInsertData((array)$externalFormQn, [
                'id' => null,
                'form_id' => $new_form_id,
                'created_at' => CURRENT_DATETIME,
                'updated_at' => CURRENT_DATETIME
            ]);
            
            $this->db->insert('form_via_form_external_questions', $data);
        }
    }
    
    private function updateIFblockProcessConditionsOptimized($formData, $linkedMainForm, $new_form_id) {
        // Ensure IDs are integers
        $linked = (int)$linkedMainForm;
        $old   = (int)$formData->fvf_main_form_id;
        $new   = (int)$new_form_id;

        // Update connectors: left_node_id
        $cnt = $this->db->from('form_via_form_node_connector')
            ->where('fvf_main_form_id', $linked)
            ->where('left_node_id', $old)
            ->count_all_results();
        if ($cnt > 0) {
            $this->db->where('fvf_main_form_id', $linked)
                 ->where('left_node_id', $old)
                 ->update('form_via_form_node_connector', ['left_node_id' => $new]);
        }

        // Update connectors: typeID
        $cnt = $this->db->from('form_via_form_node_connector')
            ->where('fvf_main_form_id', $linked)
            ->where('typeID', $old)
            ->count_all_results();
        if ($cnt > 0) {
            $this->db->where('fvf_main_form_id', $linked)
                 ->where('typeID', $old)
                 ->update('form_via_form_node_connector', ['typeID' => $new]);
        }

        // Update IF blocks: left_form_id
        $cnt = $this->db->from('form_via_form_if_blocks')
            ->where('form_id', $linked)
            ->where('left_form_id', $old)
            ->where('deleted_at',null)
            ->count_all_results();
        if ($cnt > 0) {
            $this->db->where('form_id', $linked)
                 ->where('left_form_id', $old)
                 ->update('form_via_form_if_blocks', ['left_form_id' => $new]);
        }

        // Update IF blocks: right_form_id
        $cnt = $this->db->from('form_via_form_if_blocks')
            ->where('form_id', $linked)
            ->where('right_form_id', $old)
            ->where('deleted_at',null)
            ->count_all_results();
        if ($cnt > 0) {
            $this->db->where('form_id', $linked)
                 ->where('right_form_id', $old)
                 ->update('form_via_form_if_blocks', ['right_form_id' => $new]);
        }

        // Update process conditions: left_form_id
        $cnt = $this->db->from('form_via_form_processcate_conditions')
            ->where('form_id', $linked)
            ->where('left_form_id', $old)
            ->count_all_results();
        if ($cnt > 0) {
            $this->db->where('form_id', $linked)
                 ->where('left_form_id', $old)
                 ->update('form_via_form_processcate_conditions', ['left_form_id' => $new]);
        }

        // Update process conditions: edit_disable_form_id
        $cnt = $this->db->from('form_via_form_processcate_conditions')
            ->where('form_id', $linked)
            ->where('edit_disable_form_id', $old)
            ->count_all_results();
        if ($cnt > 0) {
            $this->db->where('form_id', $linked)
                 ->where('edit_disable_form_id', $old)
                 ->update('form_via_form_processcate_conditions', ['edit_disable_form_id' => $new]);
        }
    }

    // KEEP EXISTING HELPER METHODS
    private function validateHeaderToken($user_id) {
        $headers = $this->input->request_headers();
        $token = $headers['Authorization'] ?? $headers['authorization'];
        if(!$token){
            $response = ['status' => 'invalid', 'message' => SESSION_EXPIRE_MSG];
            $this->response($response, 403);
        }

        $this->db->select('*');
        $this->db->where("user_status", 0);
        $this->db->where("deleted_at", '0000-00-00 00:00:00');
        $this->db->where("Authorization", $token);
        $this->db->where("user_id", $user_id);
        $this->db->limit(1);
        $tokenData = $this->db->get('users');

        if($tokenData->num_rows() == 0){
            $response = ['status' => 'invalid', 'message' => SESSION_EXPIRE_MSG];
            $this->response($response, 403);   
        }
        
        return $tokenData->row();
    }

    private function getFormDetails($formId) {
        $formDetails = $this->db->from('form_via_form_main_forms')
            ->select('*')
            ->where('is_secondary',0)
            ->where('fvf_main_form_id', $formId)
            ->limit(1)
            ->get()
            ->row();
        if (!$formDetails) {
            $response = ['status' => 'error', 'message' => 'Checksheet not found'];
            $this->response($response, 404);
        }
        return $formDetails;
    }

    private function prepareInsertData($data, $overrides) {
        foreach ($overrides as $key => $value) {
            $data[$key] = $value;
        }
        return $data;
    }
}
?>