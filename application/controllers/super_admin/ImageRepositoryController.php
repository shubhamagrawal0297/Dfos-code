<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class ImageRepositoryController extends CI_Controller
{
    protected $user_id;
    protected $user_role;

    public function __construct()
    {
        parent::__construct();
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])) {
            redirect("login", 'refresh');
            die();
        }
        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $this->user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];

        if ($this->user_role != 1) #If not superadmin
        {
            redirect("admin/dashboard?clear=1");
        }
    }

    public function createZip()
    {
        $this->load->view('super_admin/image_repository');
    }

    public function downloadZip($companyId = null)
    {
        $storeInFolder = false;

        if ($companyId) {
            $storeInFolder = true;
        }

        $companyId = $companyId ? $companyId : $this->input->post('company_id');
        $start_date = $this->input->post('start_date');
        $end_date = $this->input->post('end_date');

        // @Nilesh@13102026 - form download only; valid ranges still use the same zip flow
        if (!$storeInFolder && $this->isEndDateBeforeStartDate($start_date, $end_date)) {
            $this->session->set_flashdata('error', 'End Date cannot be earlier than Start Date.');
            redirect('admin/image-repository');
        }

        if ($companyId) {
            ini_set('memory_limit', '-1');
            $this->load->library('zip');
            $this->load->model('super_admin/ImageRepositoryModel');

            #Download Fix List of Directories
            $directories = [
                MAIN_UPLOAD_PATH . 'uploads/alarmClosure',
                MAIN_UPLOAD_PATH . 'uploads/alarms',
                MAIN_UPLOAD_PATH . 'uploads/bmw_signature',
                MAIN_UPLOAD_PATH . 'uploads/checksheet',
                MAIN_UPLOAD_PATH . 'uploads/company_logos',
                MAIN_UPLOAD_PATH . 'uploads/dashboard',
                MAIN_UPLOAD_PATH . 'uploads/data_records_images',
                MAIN_UPLOAD_PATH . 'uploads/data_upload_csv',
                MAIN_UPLOAD_PATH . 'uploads/device_images',
                MAIN_UPLOAD_PATH . 'uploads/employee_image',
                MAIN_UPLOAD_PATH . 'uploads/iot_data_upload_csv',
                MAIN_UPLOAD_PATH . 'uploads/log_csv',
                MAIN_UPLOAD_PATH . 'uploads/machine_images',
                MAIN_UPLOAD_PATH . 'uploads/material_csv',
                MAIN_UPLOAD_PATH . 'uploads/material_images',
                MAIN_UPLOAD_PATH . 'uploads/material_log',
                MAIN_UPLOAD_PATH . 'uploads/model_image',
                MAIN_UPLOAD_PATH . 'uploads/module_image',
                MAIN_UPLOAD_PATH . 'uploads/mom',
                MAIN_UPLOAD_PATH . 'uploads/plant_images',
                MAIN_UPLOAD_PATH . 'uploads/profile_pic',
                MAIN_UPLOAD_PATH . 'uploads/qr_codes',
                MAIN_UPLOAD_PATH . 'uploads/resource',
                MAIN_UPLOAD_PATH . 'uploads/send_mail',
                MAIN_UPLOAD_PATH . 'uploads/service_images',
                MAIN_UPLOAD_PATH . 'uploads/tags_images',
                MAIN_UPLOAD_PATH . 'uploads/tickets',
                MAIN_UPLOAD_PATH . 'uploads/' . $companyId,
            ];

            foreach ($directories as $dir) {
                if (is_dir($dir)) {
                    $this->add_directory_to_zip($dir, $this->zip, str_replace(MAIN_UPLOAD_PATH, '', $dir));
                }
            }

            $addedFiles = []; // Array to track already added files

            #List of company wise files
            $companyAnswerImages = $this->ImageRepositoryModel->getCompanyAnswerImages($companyId, $start_date, $end_date);

            if ($companyAnswerImages) {
                foreach ($companyAnswerImages as $image) {
                    if ($image['fvf_main_field_type'] == 'MultipleImage') {
                        $answer = explode(",", $image['answer']);
                        foreach ($answer as $file) {
                            #Actual Image
                            $path = ANSWER_IMAGE_PATH . date('Y/m', strtotime($image['created_at'])) . '/' . $file;
                            if (!in_array($path, $addedFiles)) {
                                $this->add_files_to_zip($this->zip, $path);
                                $addedFiles[] = $path; // Track the added file
                            }
                        }
                    } else if ($image['fvf_main_field_type'] == 'Attachment') {
                        $answer = explode(",", $image['answer']);
                        foreach ($answer as $file) {
                            $path = MAIN_UPLOAD_PATH . 'uploads/form_via_form/answertype_attachment/' . $file;
                            if (!in_array($path, $addedFiles)) {
                                $this->add_files_to_zip($this->zip, $path);
                                $addedFiles[] = $path; // Track the added file
                            }
                        }
                    }

                    if ($image['answer_image']) {
                        $answer = explode(",", $image['answer_image']);
                        foreach ($answer as $file) {
                            $path = ANSWER_IMAGE_PATH . date('Y/m', strtotime($image['created_at'])) . '/' . $file;
                            if (!in_array($path, $addedFiles)) {
                                $this->add_files_to_zip($this->zip, $path);
                                $addedFiles[] = $path; // Track the added file
                            }
                        }
                    }

                    #audit_qrcodes
                    $path = MAIN_UPLOAD_PATH . 'uploads/form_via_form/audit_qrcodes/qrcodeaudit_' . $image['fvf_main_audit_id'] . '.png';
                    if (!in_array($path, $addedFiles)) {
                        $this->add_files_to_zip($this->zip, $path);
                        $addedFiles[] = $path; // Track the added file
                    }

                    #auditor_signature
                    if ($image['auditor_signature']) {
                        $answer = explode(",", $image['auditor_signature']);
                        foreach ($answer as $file) {
                            $path = MAIN_UPLOAD_PATH . 'uploads/form_via_form/auditor_signature/' . $file;
                            if (!in_array($path, $addedFiles)) {
                                $this->add_files_to_zip($this->zip, $path);
                                $addedFiles[] = $path; // Track the added file
                            }
                        }
                    }

                    #checksheet_gallery
                    $dir =  MAIN_UPLOAD_PATH . 'uploads/form_via_form/checksheet_gallery/' . $image['fvf_main_form_id'];
                    if (is_dir($dir)) {
                        $this->add_directory_to_zip($dir, $this->zip, str_replace(MAIN_UPLOAD_PATH, '', $dir));
                    }

                    #form_logo
                    if ($image['form_logo']) {
                        $answer = explode(",", $image['form_logo']);
                        foreach ($answer as $file) {
                            $path = MAIN_UPLOAD_PATH . 'uploads/form_via_form/form_logo/' . $file;
                            if (!in_array($path, $addedFiles)) {
                                $this->add_files_to_zip($this->zip, $path);
                                $addedFiles[] = $path; // Track the added file
                            }
                        }
                    }

                    #task_completion_image
                    if ($image['task_completion_image']) {
                        $answer = explode(",", $image['task_completion_image']);
                        foreach ($answer as $file) {
                            $path = MAIN_UPLOAD_PATH . 'uploads/form_via_form/task_images/' . $file;
                            if (!in_array($path, $addedFiles)) {
                                $this->add_files_to_zip($this->zip, $path);
                                $addedFiles[] = $path; // Track the added file
                            }
                        }
                    }
                }
            }

            #areaqrcodes
            $companyAnswerQR = $this->ImageRepositoryModel->getCompanyAnswerQrCode($companyId);
            if ($companyAnswerQR) {
                foreach ($companyAnswerQR as $image) {
                    #areaqrcodes
                    if ($image['qrcode']) {
                        $answer = explode(",", $image['qrcode']);
                        foreach ($answer as $file) {
                            $path = MAIN_UPLOAD_PATH . 'uploads/form_via_form/areaqrcodes/' . $file;
                            if (!in_array($path, $addedFiles)) {
                                $this->add_files_to_zip($this->zip, $path);
                                $addedFiles[] = $path; // Track the added file
                            }
                        }
                    }
                }
            }
            #List of company wise form files

            #option_image 
            $companyFormFieldOption = $this->ImageRepositoryModel->getCompanyFormFieldOption($companyId);
            if ($companyFormFieldOption) {
                foreach ($companyFormFieldOption as $image) {
                    $answer = explode(",", $image['fvf_main_field_option_image']);
                    foreach ($answer as $file) {
                        $path = MAIN_UPLOAD_PATH . 'uploads/form_via_form/option_image/' . $file;
                        if (!in_array($path, $addedFiles)) {
                            $this->add_files_to_zip($this->zip, $path);
                            $addedFiles[] = $path; // Track the added file
                        }
                    }
                }
            }

            #fvf_main_qrcode
            $companyFormMainQrCode = $this->ImageRepositoryModel->getCompanyFormMainQrCode($companyId);
            if ($companyFormMainQrCode) {
                foreach ($companyFormMainQrCode as $image) {
                    $answer = explode(",", $image['fvf_main_qrcode']);
                    foreach ($answer as $file) {
                        $path = MAIN_UPLOAD_PATH . 'uploads/form_via_form/qrcodes/' . $file;
                        if (!in_array($path, $addedFiles)) {
                            $this->add_files_to_zip($this->zip, $path);
                            $addedFiles[] = $path; // Track the added file
                        }
                    }
                }
            }

            #fvf_main_field_image
            $companyFormFieldImage = $this->ImageRepositoryModel->getCompanyFormFieldImage($companyId);
            if ($companyFormFieldImage) {
                foreach ($companyFormFieldImage as $image) {
                    $answer = explode(",", $image['fvf_main_field_image']);
                    foreach ($answer as $file) {
                        $path = MAIN_UPLOAD_PATH . 'uploads/form_via_form/question_image/' . $file;
                        if (!in_array($path, $addedFiles)) {
                            $this->add_files_to_zip($this->zip, $path);
                            $addedFiles[] = $path; // Track the added file
                        }
                    }
                }
            }

            #fvf_main_field_pdf
            $companyFormFieldPdf = $this->ImageRepositoryModel->getCompanyFormFieldPdf($companyId);
            if ($companyFormFieldPdf) {
                foreach ($companyFormFieldPdf as $image) {
                    $answer = explode(",", $image['fvf_main_field_pdf']);
                    foreach ($answer as $file) {
                        $path = MAIN_UPLOAD_PATH . 'uploads/form_via_form/question_pdf/' . $file;
                        if (!in_array($path, $addedFiles)) {
                            $this->add_files_to_zip($this->zip, $path);
                            $addedFiles[] = $path; // Track the added file
                        }
                    }
                }
            }

            #fvf_main_field_video
            $companyFormFieldVideo = $this->ImageRepositoryModel->getCompanyFormFieldVideo($companyId);
            if ($companyFormFieldVideo) {
                foreach ($companyFormFieldVideo as $image) {
                    $answer = explode(",", $image['fvf_main_field_video']);
                    foreach ($answer as $file) {
                        $path = MAIN_UPLOAD_PATH . 'uploads/form_via_form/question_video/' . $file;
                        if (!in_array($path, $addedFiles)) {
                            $this->add_files_to_zip($this->zip, $path);
                            $addedFiles[] = $path; // Track the added file
                        }
                    }
                }
            }

            // Set the name for the zip file
            $zip_name = 'uploads_' . $companyId . "__" . date("Y-m-d-H-i-s") . '.zip';

            if ($storeInFolder) {
                #### Save to Folder

                $storage_path = FCPATH . 'uploads_zips/'; // 'stored_zips' is the folder name in the root directory

                // Ensure the folder exists; create it if not
                if (!is_dir($storage_path)) {
                    mkdir($storage_path, DIR_WRITE_MODE, true); // Create the directory with full permissions
                }

                $zip_file_path = $storage_path . $zip_name;

                // Write the zip file to the specified location
                if ($this->zip->archive($zip_file_path)) {
                    echo "Zip file created successfully: " . $zip_file_path;
                } else {
                    echo "Failed to create the zip file.";
                }
                ###### Save to Folder

            } else {
                // Download the zip
                $this->zip->download($zip_name);
            }
        }
    }

    private function isEndDateBeforeStartDate($startDate, $endDate)
    {
        if (!$this->isIsoDate($startDate) || !$this->isIsoDate($endDate)) {
            return false;
        }
        return $endDate < $startDate;
    }

    private function isIsoDate($value)
    {
        if (!is_string($value) || preg_match('/^\d{4}-\d{2}-\d{2}$/', $value) !== 1) {
            return false;
        }
        $date = DateTime::createFromFormat('Y-m-d', $value);
        return $date instanceof DateTime && $date->format('Y-m-d') === $value;
    }

    function add_files_to_zip($zip, $path)
    {
        if (file_exists($path)) {
            // Extract relative path for the zip structure
            $relative_path = str_replace(MAIN_UPLOAD_PATH, '', $path);
            // Get the file content
            $file_content = file_get_contents($path);

            // Add the file with its relative path to the zip
            $zip->add_data($relative_path, $file_content);
        }
    }

    function add_directory_to_zip($dir, $zip, $base_path = '')
    {
        $files = scandir($dir);
        foreach ($files as $file) {
            if ($file === '.' || $file === '..') {
                continue;
            }

            $full_path = $dir . '/' . $file;
            $relative_path = ($base_path !== '') ? $base_path . '/' . $file : $file;

            if (is_dir($full_path)) {
                // Recursive call for subdirectories
                $this->add_directory_to_zip($full_path, $zip, $relative_path);
            } elseif (is_file($full_path)) {
                // Add file to zip
                $zip->add_data($relative_path, file_get_contents($full_path));
            }
        }
    }
}
