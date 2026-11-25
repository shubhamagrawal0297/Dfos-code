<?php

class ImageUpload extends CI_Model
{
    public function __construct()
    {
        //$this->load->helper(array('file'));
    }

    public function do_upload()
    {
        $config['upload_path'] = COMPANY_LOGO_PATH;
        $config['allowed_types'] = IMAGE_ALLOWED_TYPES;

        $this->load->library('upload', $config);
        if (!$this->upload->do_upload('company_logo')) {
            $error = array('error' => $this->upload->display_errors());
        } else {
            $avatar_data = array('upload_data' => $this->upload->data());
            $company_logo = $avatar_data['upload_data']['file_name'];
        }
    }

    // @maulik@24122024 ## new function according to php 8 syntax
    public function file_upload(string $path, string $filename, ?string $imagename = null): string
    {
        // Check if the file exists in the $_FILES array
        if (!isset($_FILES[$filename]) || $_FILES[$filename]['error'] !== UPLOAD_ERR_OK) {
            return ""; // Return an empty string if there's no valid file
        }

        $tmp = $_FILES[$filename]['tmp_name'];
        $file = $_FILES[$filename]['name'];

        // Ensure file type is lowercased for comparison
        $fileType = strtolower(pathinfo($file, PATHINFO_EXTENSION));

        //@kiran@03032026#newvapt2026 - Call VAPT validation
        if (!$this->validateUploadedFile($tmp, $file)) {
            return "";
        }

        // Generate a unique image name if not provided
        if ($imagename === null) {
            $curr_time = time(); // Use `time()` instead of `strtotime(CURRENT_DATETIME)` for simplicity
            $imagename = $curr_time . random_int(10, 50) . '.' . $fileType;
        }

        // Ensure the target directory exists
        $array_cmd = ["pathInfo" => $path];
        $this->Sitefunction->createDirectoryMultiple($array_cmd);

        // Full path to move the uploaded file
        $movefilename = rtrim($path, '/') . '/' . $imagename;

        // Attempt to move the uploaded file
        if (move_uploaded_file($tmp, $movefilename)) {
            // @bhavesh@27032026#newvapt2026 - Strip EXIF data from images.
            //@mitesh@18112026#ImageCompression - compress in place only when this module uses compressed quality
            $compressed = $this->applyModuleImageCompression($movefilename, $fileType, null, $filename);
            if ($compressed === false) {
                $this->stripExifData($movefilename, $fileType);
            }
            
            return $imagename; // Return the uploaded file's name on success
        }

        return ""; // Return an empty string on failure
    }

    // backup @maulik@24122024
    public function file_upload_maulik24122024($path, $filename, $imagename = null)
    {

        $tmp = $_FILES[$filename]['tmp_name'];
        $file = $_FILES[$filename]['name'];

        $fileType = strtolower(pathinfo($file, PATHINFO_EXTENSION));

        // Define the allowed file types
        $allowedExtensions = array('jpg', 'jpeg', 'png', 'gif', 'pdf', 'mp4', 'webm', 'ogg', 'mov', 'wmv', 'avi', 'flv', 'f4v', 'swf', 'csv', 'xls', 'xlsx','json','ppt','octet-stream','docx','PDF','pptx');

        // Check if the uploaded file has an allowed extension
        if (!in_array($fileType, $allowedExtensions)) {
            return "";
            exit;
        }




        if ($imagename != null) {
            $imagename = $imagename;
        } else {
            $ext = explode(".", $file);
            $curr_time = strtotime(CURRENT_DATETIME);
            $imagename = $curr_time . random_int(10, 50) . "." . end($ext);
        }

        $movefilename = $path . $imagename;

        $array_cmd = array("pathInfo" => $path);
        $this->Sitefunction->createDirectoryMultiple($array_cmd);

        if (move_uploaded_file($tmp, $movefilename)) {
            return $imagename;
        } else {
            return "";
        }
    }

    // @maulik@30102024 - ## new function for backup
    public function file_upload_new($path, $filename, $imagename = null, $index)
    {
        $tmp = $_FILES[$filename]['tmp_name'][$index];
        $file = $_FILES[$filename]['name'][$index];
        
        $fileType = strtolower(pathinfo($file, PATHINFO_EXTENSION));
        // echo '<pre>';print_r($fileType);exit;
        // Define the allowed file types
        $allowedExtensions = array('jpg', 'jpeg', 'png', 'gif', 'pdf', 'mp4', 'webm', 'ogg', 'mov', 'wmv', 'avi', 'flv', 'f4v','csv', 'xls', 'xlsx','json','ppt','docx','PDF','pptx','txt','PNG','txt');

        //@kiran@03032026#newvapt2026 - Block multiple dots (double extension attack)
        if (substr_count($file, '.') > 1) {
            return "";
        }
        
        // Check if the uploaded file has an allowed extension
        if (!in_array($fileType, $allowedExtensions)) {
            return "";
            exit;
        }
        
        // echo '<pre>';print_r(123);exit;
        if ($imagename != null) {
            $imagename = $imagename;
        } else {
            $ext = explode(".", $file);
            $curr_time = strtotime(CURRENT_DATETIME);
            $imagename = $curr_time . random_int(10, 50) . "." . end($ext);
        }

        $movefilename = $path . $imagename;
        
        $array_cmd = array("pathInfo" => $path);
        $this->Sitefunction->createDirectoryMultiple($array_cmd);
        if (move_uploaded_file($tmp, $movefilename)) {
            return $imagename;
        } else {
            return "";
        }
    }
    // end
    
    public function trainingVideoUpload($path, $filename, $id)
    {
        $tmp = $_FILES[$filename]['tmp_name'];
        $file = $_FILES[$filename]['name'];
        $file  = str_replace(" ", "", $file);

        $ext = explode(".", $file);

        //@kiran@03032026#newvapt2026 - Block multiple dots (double extension attack)
        if (substr_count($file, '.') > 1) {
            return "";
        }

        $imagename = "file_" . $id . "." . $ext[1];

        $movefilename = $path . $imagename;

        $array_cmd = array("pathInfo" => $path);
        $this->Sitefunction->createDirectoryMultiple($array_cmd);

        if (move_uploaded_file($_FILES[$filename]['tmp_name'], $movefilename)) {
            return $imagename;
        } else {
            return "";
        }
    }

    public function trainingVideoversionUpdate($path, $filename, $video_name, $version)
    {
        $tmp = $_FILES[$filename]['tmp_name'];
        $file = $_FILES[$filename]['name'];
        $file  = str_replace(" ", "", $file);

        if (file_exists($path . $video_name)) {

            $ext = explode(".", $video_name);
            $imagename = $ext[0] . '_' . $version . "." . $ext[1];
            if (rename($path . $video_name, $path . $imagename)) {
            } else {
            }
        }

        $imagename = $video_name;

        $movefilename = $path . $imagename;

        $array_cmd = array("pathInfo" => $path);
        $this->Sitefunction->createDirectoryMultiple($array_cmd);

        if (move_uploaded_file($_FILES[$filename]['tmp_name'], $movefilename)) {
            return $imagename;
        } else {
            return "";
        }
    }

    public function uploadbase64Image($img, $path, $imagename)
    {
        if (empty($img) || empty($path) || empty($imagename)) {
            return "";
        }

        $image_parts = explode(";base64,", $img);
        if (count($image_parts) < 2) {
            log_message('error', 'uploadbase64Image received invalid base64 image data.');
            return "";
        }

        $image_base64 = base64_decode($image_parts[1]);
        if ($image_base64 === false) {
            log_message('error', 'uploadbase64Image failed to decode base64 image data.');
            return "";
        }

        $file = $path . $imagename;

        $array_cmd = array("pathInfo" => $path);
        if (!$this->Sitefunction->createDirectoryMultiple($array_cmd)) {
            log_message('error', 'uploadbase64Image failed to prepare directory for path: ' . $path);
            return "";
        }

        if (file_put_contents($file, $image_base64) === false) {
            log_message('error', 'uploadbase64Image failed to write file: ' . $file);
            return "";
        }

        return $imagename;
    }

    //@kiran@28-6-23 Image upload new with directory
    public function imageUploadNewBackup_21112024($arg) //@gunjan@21112024 - backup taken by gunjan to implement Exif image validation
    {
        $is_date = $arg->is_date;
        $date = $arg->date ? $arg->date : date('Y-m-d', strtotime(CURRENT_DATETIME));
        $upload_path = $arg->upload_path;
        $fileName = $arg->fileName;
        $is_name = $arg->is_name;
        $original_name = $_FILES[$fileName]['name'];
        if ($is_name) :
            $new_filename = $original_name;
        else :
            $timestamp = time();
            $extension = pathinfo($original_name, PATHINFO_EXTENSION);
            $random_string = random_int(10, 50);
            $new_filename = $timestamp . $random_string . '.' . $extension;
        endif;
        if ($is_date === 1) :
            $year = date('Y', strtotime($date));
            $month = date('m', strtotime($date));
            $upload_path = $upload_path . $year . '/' . $month . '/';
            // if (!is_dir($upload_path)) {
            //     if (mkdir($upload_path, DIR_WRITE_MODE, true)) {
            //         echo "Directory created successfully";
            //     } else {
            //         echo "Failed to create directory";
            //     }
            // } else {
            //     echo "Directory already exists";
            // }
            if (!is_dir($upload_path)) :
                mkdir($upload_path, DIR_WRITE_MODE, true);
                $this->createIndexHtml($upload_path);
            endif;
        else :
            if (!is_dir($upload_path)) :
                mkdir($upload_path, DIR_WRITE_MODE, true);
                $this->createIndexHtml($upload_path);
            endif;
        endif;

        $config['upload_path'] = $upload_path;
        // $config['allowed_types'] = '*';
        $config['allowed_types'] = 'gif|jpg|png|jpeg|pdf|mp4|webm|ogg|mov|wmv|avi|flv|f4v|swf|svg|csv|xls|xlsx|ppt|octet-stream|docx|PDF|pptx|igs|ps2|stp|PNG';
        $config['file_name'] = $new_filename;
        $this->load->library('upload', $config);

        // if ($this->upload->do_upload($fileName)) {
        //     $data = $this->upload->data();
        //     return $data['file_name'];
        // }

        //@gunjan@20092024 - #vaptreport - Exif information is not being removed from uploaded images
        if ($this->upload->do_upload($fileName)) {
            $data = $this->upload->data();
            $uploaded_file = $upload_path . $data['file_name'];
    
            // Check if the uploaded file is an image and remove EXIF data
            $image_types = ['jpeg', 'jpg', 'png', 'gif'];
            $extension = strtolower(pathinfo($uploaded_file, PATHINFO_EXTENSION));
            
            if (in_array($extension, $image_types)) {
                // Use Imagick to remove EXIF data
                try {
                    $imagick = new \Imagick($uploaded_file);
                    $imagick->stripImage(); // Remove EXIF data
                    $imagick->writeImage($uploaded_file); // Save the image
                    $imagick->clear();
                    $imagick->destroy();
                } catch (Exception $e) {
                    return 'Error removing EXIF data: ' . $e->getMessage();
                }
            }
    
            return $data['file_name'];
        }
        //@end

        return false;
    }

    public function imageUploadNew13122024($arg)
    {
        $is_date = $arg->is_date;
        $date = $arg->date ? $arg->date : date('Y-m-d', strtotime(CURRENT_DATETIME));
        $upload_path = $arg->upload_path;
        $fileName = $arg->fileName;
        $is_name = $arg->is_name;
        $original_name = $_FILES[$fileName]['name'];
        
        if ($is_name) :
            $new_filename = $original_name;
        else :
            $timestamp = time();
            $extension = pathinfo($original_name, PATHINFO_EXTENSION);
            $random_string = random_int(10, 50);
            $new_filename = $timestamp . $random_string . '.' . $extension;
        endif;

        if ($is_date === 1) :
            $year = date('Y', strtotime($date));
            $month = date('m', strtotime($date));
            $upload_path = $upload_path . $year . '/' . $month . '/';
            if (!is_dir($upload_path)) :
                mkdir($upload_path, DIR_WRITE_MODE, true);
                $this->createIndexHtml($upload_path);
            endif;
        else :
            if (!is_dir($upload_path)) :
                mkdir($upload_path, DIR_WRITE_MODE, true);
                $this->createIndexHtml($upload_path);
            endif;
        endif;

        $config['upload_path'] = $upload_path;
        $config['allowed_types'] = 'gif|jpg|png|jpeg|pdf|mp4|webm|ogg|mov|wmv|avi|flv|f4v|csv|xls|xlsx|ppt|octet-stream|docx|PDF|pptx|igs|ps2|stp'; //@gunjan@22112024 - removed svg,swf extention for #vapt - XSS Via SVG File Upload
        $config['file_name'] = $new_filename;
        $this->load->library('upload', $config);

        //@gunjan@20092024 - #vaptreport - Exif information is not being removed from uploaded images
        if ($this->upload->do_upload($fileName)) {
            $data = $this->upload->data();
            $uploaded_file = $upload_path . $data['file_name'];
        
            // Check if the uploaded file is an image and remove EXIF data
            $image_types = ['jpeg', 'jpg', 'png', 'gif'];
            $extension = strtolower(pathinfo($uploaded_file, PATHINFO_EXTENSION));
            if (in_array($extension, $image_types)) {
                if (extension_loaded('imagick')) {
                    // Use Imagick to remove EXIF data
                    try {
                        $imagick = new \Imagick($uploaded_file);
                        $imagick->stripImage(); // Remove EXIF data
                        $imagick->writeImage($uploaded_file); // Save the image
                        $imagick->clear();
                        $imagick->destroy();
                    } catch (Exception $e) {
                        return 'Error removing EXIF data with Imagick: ' . $e->getMessage();
                    }
                } else {
                    // Fallback to GD if Imagick is not available
                    try {
                        if ($extension === 'jpeg' || $extension === 'jpg') {
                            $image = imagecreatefromjpeg($uploaded_file);
                            imagejpeg($image, $uploaded_file, 100); // Save the image without EXIF data
                            imagedestroy($image);
                        } elseif ($extension === 'png') {
                            $image = imagecreatefrompng($uploaded_file);
                            imagepng($image, $uploaded_file); // Save the image
                            imagedestroy($image);
                        } elseif ($extension === 'gif') {
                            $image = imagecreatefromgif($uploaded_file);
                            imagegif($image, $uploaded_file); // Save the image
                            imagedestroy($image);
                        }
                    } catch (Exception $e) {
                        return 'Error removing EXIF data with GD: ' . $e->getMessage();
                    }
                }
            }
        
            return $data['file_name'];
        }
        //@end

        return false;
    }

    public function imageUploadNew($arg)
    {
        $is_date = $arg->is_date;
        $date = $arg->date ? $arg->date : date('Y-m-d', strtotime(CURRENT_DATETIME));
        $upload_path = $arg->upload_path;
        $fileName = $arg->fileName;
        $is_name = $arg->is_name ?? null;
        $original_name = $_FILES[$fileName]['name'];
        
        if ($is_name) :
            $new_filename = $original_name;
            else :
                $timestamp = time();
                $extension = pathinfo($original_name, PATHINFO_EXTENSION);
                $random_string = random_int(10, 50);
                $new_filename = $timestamp . $random_string . '.' . $extension;
            endif;
           
        if ($is_date === 1) :
            $year = date('Y', strtotime($date));
            $month = date('m', strtotime($date));
            $upload_path = $upload_path . $year . '/' . $month . '/';
            if (!is_dir($upload_path)) :
                mkdir($upload_path, DIR_WRITE_MODE, true);
                $this->createIndexHtml($upload_path);
            endif;
        else :
            if (!is_dir($upload_path)) :
                mkdir($upload_path, DIR_WRITE_MODE, true);
                $this->createIndexHtml($upload_path);
            endif;
        endif;
        
        //@kiran@03032026#newvapt2026 - Call VAPT validation
        if (!$this->validateUploadedFile($_FILES[$fileName]['tmp_name'], $_FILES[$fileName]['name'])) {
            log_message('error', 'Image upload rejected for file: ' . $original_name);
            return "";
        }
        $extensions = $this->allowedExtensions(true);

        $config['upload_path'] = $upload_path;
        $config['allowed_types'] = $extensions;
        $config['file_name'] = $new_filename;
        $config['allowed_types'] = '*'; //@kiran@25032026 - File upload issue resolved Amber xlsx file
        $this->load->library('upload', $config);

        //@gunjan@20092024 - #vaptreport - Exif information is not being removed from uploaded images
        if ($this->upload->do_upload($fileName)) {
            $data = $this->upload->data();
            $uploaded_file = $upload_path . $data['file_name'];
            
            // @bhavesh@27032026#newvapt2026 - Strip EXIF data after upload
            $fileType = strtolower(ltrim($data['file_ext'], '.')); // Remove the dot from .jpg
            //@mitesh@18112026#ImageCompression - same path and filename; only when the module setting is compressed
            $compressionModuleId = isset($arg->module_id) ? $arg->module_id : null;
            $compressed = $this->applyModuleImageCompression($uploaded_file, $fileType, $compressionModuleId, $fileName);
            if ($compressed === false) {
                $this->stripExifData($uploaded_file, $fileType);
            }
            // @bhavesh@27032026#newvapt2026 - End
            
            //@kiran@19062025 - Code commented related to image re-save exif remove
            // Check if the uploaded file is an image and remove EXIF data
            // $image_types = ['jpeg', 'jpg', 'png', 'gif'];
            // $extension = strtolower(pathinfo($uploaded_file, PATHINFO_EXTENSION));
            // if (in_array($extension, $image_types)) {
            //     if (extension_loaded('imagick')) {
            //         // Use Imagick to remove EXIF data
            //         try {
            //             $imagick = new \Imagick($uploaded_file);
            //             $imagick->stripImage(); // Remove EXIF data
            //             $imagick->writeImage($uploaded_file); // Save the image
            //             $imagick->clear();
            //             $imagick->destroy();
            //         } catch (Exception $e) {
            //             return 'Error removing EXIF data with Imagick: ' . $e->getMessage();
            //         }
            //     } else {
            //         // Fallback to GD if Imagick is not available
            //         try {
            //             if ($extension === 'jpeg' || $extension === 'jpg') {
            //                 $image = imagecreatefromjpeg($uploaded_file);
            //                 imagejpeg($image, $uploaded_file, 100); // Save the image without EXIF data
            //                 imagedestroy($image);
            //             } elseif ($extension === 'png') {
            //                 $image = imagecreatefrompng($uploaded_file);
            //                 imagealphablending($image, false); // @maulik@13122024 ## Disable alpha blending 
            //                 imagesavealpha($image, true); // @maulik@13122024 ## Save alpha channel (transparency)                            
            //                 imagepng($image, $uploaded_file); // Save the image
            //                 imagedestroy($image);
            //             } elseif ($extension === 'gif') {
            //                 $image = imagecreatefromgif($uploaded_file);
            //                 imagegif($image, $uploaded_file); // Save the image
            //                 imagedestroy($image);
            //             }
            //         } catch (Exception $e) {
            //             return 'Error removing EXIF data with GD: ' . $e->getMessage();
            //         }
            //     }
            // }
        
            return $data['file_name'];
        }
        //@end

        log_message('error', 'Image upload failed: ' . strip_tags($this->upload->display_errors('', '')));
        return false;
    }

    private string $uploadRejectReason = '';

    private function rejectUpload(string $reason): bool
    {
        $this->uploadRejectReason = $reason;
        return false;
    }

    public function uploadFailureReason(string $field): string
    {
        if ($this->uploadRejectReason !== '') {
            return $this->uploadRejectReason;
        }
        if (!isset($_FILES[$field]) || !is_array($_FILES[$field])) {
            return 'The file is too large. Maximum request size is ' . ini_get('post_max_size') . '.';
        }
        $error = isset($_FILES[$field]['error']) ? (int) $_FILES[$field]['error'] : UPLOAD_ERR_NO_FILE;
        if ($error === UPLOAD_ERR_INI_SIZE || $error === UPLOAD_ERR_FORM_SIZE) {
            return 'The file is too large. Maximum upload size is ' . ini_get('upload_max_filesize') . '.';
        }
        if ($error === UPLOAD_ERR_PARTIAL) {
            return 'The file was only partially uploaded. Please try again.';
        }
        if ($error === UPLOAD_ERR_NO_FILE) {
            return 'No file was received.';
        }
        if ($error !== UPLOAD_ERR_OK) {
            return 'The file could not be uploaded. Please try again.';
        }
        return 'The file could not be saved. Please try again.';
    }

    //@kiran@03032026#newvapt2026 - Block multiple dots (double extension attack)
    private function validateUploadedFile(string $tmpPath, string $originalName): bool
    {
        $this->uploadRejectReason = '';
        $allowedExtensions = $this->allowedExtensions();
        
        if (!file_exists($tmpPath)) {
            return $this->rejectUpload('The uploaded file was not received.');
        }      

        // 1️⃣ Block double extension
        $dangerousExtensions = ['php','php3','php4','php5','phtml','exe','js','sh','bat'];
        $nameParts = explode('.', strtolower($originalName));
        if (count($nameParts) > 2) {
            foreach ($nameParts as $part) {
                if (in_array($part, $dangerousExtensions, true)) {
                    return $this->rejectUpload('This file name is not allowed.');
                }
            }
        }

        $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

        // 2️⃣ Validate extension allowed
        if (!in_array($extension, $allowedExtensions, true)) {
            return $this->rejectUpload('This file type is not allowed.');
        }

        // Real JPEG/PNG/GIF files are accepted even when finfo reports a nonstandard MIME.
        if ($this->acceptedImageByContent($tmpPath, $extension)) {
            return true;
        }

        // 3️⃣ Block executable header (MZ)
        $handle = fopen($tmpPath, 'rb');
        $firstBytes = fread($handle, 4);
        fclose($handle);

        if (substr($firstBytes, 0, 2) === "MZ") {
            return $this->rejectUpload('This file is not allowed.');
        }

        // 4️⃣ MIME validation
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $realMime = finfo_file($finfo, $tmpPath);
        finfo_close($finfo);
  
        $mimeMap = [
            'jpg'  => ['image/jpeg', 'image/jpg', 'image/pjpeg', 'image/x-citrix-jpeg'],
            'jpeg' => ['image/jpeg', 'image/jpg', 'image/pjpeg', 'image/x-citrix-jpeg'],
            'png'  => ['image/png', 'image/x-png', 'image/x-citrix-png'],
            'gif'  => ['image/gif', 'image/x-gif'],
            'webp' => ['image/webp'],
            'pdf'  => ['application/pdf'],
            'mp4'  => ['video/mp4'],
            'webm' => ['video/webm', 'audio/webm'],
            'mov'  => ['video/quicktime'],
            'avi'  => ['video/x-msvideo'],
            'wmv'  => ['video/x-ms-wmv'],
            'csv'  => ['text/plain', 'text/csv'],
            'txt'  => ['text/plain'],
            'json' => ['application/json', 'text/plain'],
            'docx' => [
                'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                'application/zip',
                'application/octet-stream'
            ],
            'xlsx' => [
                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'application/zip',
                'application/octet-stream'
            ],
            'pptx' => [
                'application/vnd.openxmlformats-officedocument.presentationml.presentation',
                'application/zip',
                'application/octet-stream'
            ],
            'xls'  => ['application/vnd.ms-excel'],
            'ppt'  => ['application/vnd.ms-powerpoint'],
            'mp3'  => ['audio/mpeg', 'audio/mp3', 'audio/mpg', 'audio/x-mpeg', 'audio/x-mp3'],
            'wav'  => ['audio/wav', 'audio/x-wav', 'audio/wave', 'audio/x-pn-wav', 'audio/vnd.wave'],
            // Android m4a is MPEG-4 (ftyp mp42); finfo often reports video/mp4, not audio/mp4
            'm4a'  => ['audio/mp4', 'audio/x-m4a', 'audio/m4a', 'video/mp4', 'application/octet-stream'],
            'mp42' => ['audio/mp4', 'audio/x-m4a', 'audio/m4a', 'video/mp4', 'application/octet-stream'],
            'caf'  => ['audio/x-caf', 'audio/caf', 'application/octet-stream'],
            'amr'  => ['audio/amr'],
            'aac'  => ['audio/aac', 'audio/x-aac', 'application/octet-stream'],
            'acc'  => ['audio/aac', 'audio/x-aac', 'audio/acc', 'audio/x-acc', 'application/octet-stream'],
            '3gp'  => ['audio/3gpp', 'video/3gpp', 'audio/3gp'],
            'ogg'  => ['audio/ogg', 'application/ogg', 'video/ogg'],
        ];

        //@kiran@26032026 - Added mime map array and allowed multiple mime types (application/zip, application/octet-stream) for docx, xlsx, pptx

        // Normalize MIME
        $realMime = trim(strtolower($realMime));
        if (!isset($mimeMap[$extension])) {
            return $this->rejectUpload('This file type is not allowed.');
        }
        // Normalize allowed MIME list
        $allowedMimes = array_map('strtolower', $mimeMap[$extension]);
        if (!in_array($realMime, $allowedMimes, true)) {
            return $this->rejectUpload('The file content does not match the .' . $extension . ' format.');
        }

        // 5️⃣ Signature validation for critical types
        $signatures = [
            'jpg'  => ["\xFF\xD8\xFF"],
            'jpeg' => ["\xFF\xD8\xFF"],
            'png'  => ["\x89\x50\x4E\x47"],
            'gif'  => ["GIF87a", "GIF89a"],
            'pdf'  => ["%PDF"],
            'docx' => ["PK\x03\x04"],
            'xlsx' => ["PK\x03\x04"],
            'pptx' => ["PK\x03\x04"],
        ];

        if (isset($signatures[$extension])) {

            $handle = fopen($tmpPath, 'rb');
            $bytes = fread($handle, 8);
            fclose($handle);

            $valid = false;

            foreach ($signatures[$extension] as $sig) {
                if (strncmp($bytes, $sig, strlen($sig)) === 0) {
                    $valid = true;
                    break;
                }
            }

            if (!$valid) {
                return $this->rejectUpload('The file content does not match the .' . $extension . ' format.');
            }
        }

        return true;
    }

    //@mitesh@13102026#ImageUploadContentCheck - Browser-previewable JPEG/PNG/GIF can report image/jpg or octet-stream
    private function acceptedImageByContent(string $tmpPath, string $extension): bool
    {
        $expectedTypes = [
            'jpg' => IMAGETYPE_JPEG,
            'jpeg' => IMAGETYPE_JPEG,
            'png' => IMAGETYPE_PNG,
            'gif' => IMAGETYPE_GIF,
        ];
        if (!isset($expectedTypes[$extension])) {
            return false;
        }

        $imageInfo = @getimagesize($tmpPath);
        return is_array($imageInfo) && isset($imageInfo[2]) && $imageInfo[2] === $expectedTypes[$extension];
    }

    function allowedExtensions($is_config = false){
        $allowedExtensions = [
            'jpg','jpeg','png', 'PNG','gif','webp','pdf','mp4','webm','ogg',
            'mov','wmv','avi','flv','f4v','csv','xls','xlsx',
            'json','ppt','docx','pptx','txt','mp3', 'wav', 'm4a', 'mp42', 'caf', 'amr', 'aac', '3gp', 'ogg', 'webm', 'acc'
        ];
        if($is_config){
            return implode('|', $allowedExtensions);
        }
        return $allowedExtensions;
    }
    //end@kiran@03032026#newvapt2026

    //@kiran@05072023 Tmp image move
    public function moveTempImage($arg)
    {
        $img_name = $arg->image_name;
        $actual_path = $arg->actual_path;
        $oldImagePath = ANSWER_IMAGE_PATH . $img_name;
        if (file_exists($oldImagePath)) :
            if (!is_dir($actual_path)) {
                mkdir($actual_path, DIR_WRITE_MODE, true);
                $this->createIndexHtml($actual_path);
            }
            $newImagePath = $actual_path . $img;
            rename($oldImagePath, $newImagePath);
        endif;
    }

    //@kiran@05072023 index.html for every dir
    function createIndexHtml($path)
    {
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
    }

    //@kiran@28-6-23 return answer-image-url
    //@mitesh@05102026#DraftImageMonthMismatch - Reopening a draft uses answer created_at for the folder, while the file is stored in the upload month
    public function getAnswerImageUrl($name, $date = null)
    {
        $path = $this->resolveExistingAnswerImagePath($name, $date);
        return $path !== '' ? site_url() . $path : '';
    }

    //@mitesh@10092024 - get file name with full path
    public function getAnswerImagePath($name, $date = null)
    {
        $existingPath = $this->resolveExistingAnswerImagePath($name, $date);
        if ($existingPath !== '') {
            return $existingPath;
        }
        return $this->buildAnswerImagePath($name, $date);
    }

    //@mitesh@05102026#DraftImageMonthMismatch - Prefer the created_at folder, then the month encoded in the upload filename
    private function resolveExistingAnswerImagePath($name, $date = null)
    {
        $fileName = $this->answerImageFileName($name);
        if ($fileName === '') {
            return '';
        }

        $createdAtPath = $this->buildAnswerImagePath($fileName, $date);
        if (file_exists($createdAtPath)) {
            return $createdAtPath;
        }

        $uploadMonth = $this->answerImageMonthFromFileName($fileName);
        if ($uploadMonth === '') {
            return '';
        }

        $uploadPath = ANSWER_IMAGE_PATH . $uploadMonth . '/' . $fileName;
        if ($uploadPath !== $createdAtPath && file_exists($uploadPath)) {
            return $uploadPath;
        }

        return '';
    }

    private function buildAnswerImagePath($name, $date = null)
    {
        $fileName = $this->answerImageFileName($name);
        return ANSWER_IMAGE_PATH . date('Y/m', strtotime($date)) . '/' . $fileName;
    }

    private function answerImageFileName($name)
    {
        $name = trim((string) $name);
        if ($name === '') {
            return '';
        }
        return basename(str_replace('\\', '/', $name));
    }

    private function answerImageMonthFromFileName($fileName)
    {
        if (!preg_match('/^(\d{10})/', $fileName, $matches)) {
            return '';
        }

        $timestamp = (int) $matches[1];
        if ($timestamp < 1000000000) {
            return '';
        }

        return date('Y/m', $timestamp);
    }
    
    //@kiran@31102023 - return URL based on store-path in db
    public function getAnswerImageUrl_test($name, $date = null)
    {
        if (strpos($name, "form_via_form/answer_images") !== false) :
            $fileName = end(explode('/', $name));
            $path = ANSWER_IMAGE_PATH . date('Y/m', strtotime($date)) . '/' . $fileName;
            return file_exists($path) ? site_url() . $path : '';
        else :
            $path = ANSWER_IMAGE_PATH . date('Y/m', strtotime($date)) . '/' . $name;
            return file_exists($path) ? site_url() . $path : '';
        endif;
    }

    // @Nilesh @07/03/2024 base64 to image store
    public function saveBase64Image($base64Image,$path,$filename) {
        $binaryData = base64_decode($base64Image);
        $array_cmd = array("pathInfo" => $path);
        $this->Sitefunction->createDirectoryMultiple($array_cmd);
        $file = $path.$filename;
        // Save binary data to a file
        if (file_put_contents($file, $binaryData) !== FALSE) {
           return $file;
        } else {
            return false;
        }
    }
    // end


    // @bhavesh@27032026#newvapt2026 - Strip EXIF data from images.
    /**
     * Strip EXIF data from uploaded images (CI3 compatible)
     */
    private function stripExifData($filepath, $fileType) {
        // Only strip EXIF for image files
        $imageTypes = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        
        if (!in_array(strtolower($fileType), $imageTypes)) {
            return true;
        }
        
        if (!file_exists($filepath)) {
            return false;
        }
        
        // Method 1: Using Imagick (Recommended for CI3)
        if (extension_loaded('imagick')) {
            return $this->stripExifWithImagick($filepath);
        }
        
        // Method 2: Using GD (Fallback for CI3)
        if (extension_loaded('gd')) {
            return $this->stripExifWithGD($filepath, $fileType);
        }
        
        // Log that EXIF stripping wasn't possible (CI3 logging)
        log_message('error', 'No EXIF stripping method available for: ' . $filepath);
        
        return false;
    }
    
    /**
     * Strip EXIF using Imagick
     */
    private function stripExifWithImagick($filepath) {
        try {
            $imagick = new Imagick($filepath);
            
            // Strip all metadata including EXIF
            $imagick->stripImage();
            
            // Preserve image quality
            $imagick->setImageCompressionQuality(90);
            
            // Save the stripped image
            $imagick->writeImage($filepath);
            $imagick->clear();
            $imagick->destroy();
            
            log_message('info', 'EXIF data stripped using Imagick: ' . $filepath);
            return true;
            
        } catch (Exception $e) {
            log_message('error', 'Imagick EXIF strip failed: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Strip EXIF using GD (Creates new image without metadata)
     */
    private function stripExifWithGD($filepath, $fileType) {
        try {
            // Create a temporary file
            $tempPath = $filepath . '.tmp';
            
            // Load image based on type
            switch (strtolower($fileType)) {
                case 'jpg':
                case 'jpeg':
                    $image = imagecreatefromjpeg($filepath);
                    if ($image) {
                        imagejpeg($image, $tempPath, 90);
                        imagedestroy($image);
                    }
                    break;
                    
                case 'png':
                    $image = imagecreatefrompng($filepath);
                    if ($image) {
                        // Preserve transparency for PNG
                        imagealphablending($image, true);
                        imagesavealpha($image, true);
                        imagepng($image, $tempPath, 9);
                        imagedestroy($image);
                    }
                    break;
                    
                case 'gif':
                    $image = imagecreatefromgif($filepath);
                    if ($image) {
                        imagegif($image, $tempPath);
                        imagedestroy($image);
                    }
                    break;
                    
                case 'webp':
                    if (function_exists('imagecreatefromwebp')) {
                        $image = imagecreatefromwebp($filepath);
                        if ($image) {
                            imagewebp($image, $tempPath, 90);
                            imagedestroy($image);
                        }
                    }
                    break;
                    
                default:
                    return false;
            }
            
            // Replace original with stripped version
            if (file_exists($tempPath)) {
                unlink($filepath);
                rename($tempPath, $filepath);
                log_message('info', 'EXIF data stripped using GD: ' . $filepath);
                return true;
            }
            
            return false;
            
        } catch (Exception $e) {
            log_message('error', 'GD EXIF strip failed: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Check if image contains GPS data (CI3 compatible)
     */
    public function hasGpsData($filepath) {
        if (!function_exists('exif_read_data')) {
            return false;
        }
        
        $exif = @exif_read_data($filepath);
        if ($exif === false) {
            return false;
        }
        
        return (isset($exif['GPSLatitude']) || isset($exif['GPSLongitude']) || 
                isset($exif['GPSLatitudeRef']) || isset($exif['GPSLongitudeRef']));
    }

    //@bhavesh@27032026#newvapt2026 - End

    //@mitesh@18112026#ImageCompression - WhatsApp-style size reduction, same stored path and filename
    private const IMAGE_COMPRESSION_MAX_EDGE = 1600;
    private const IMAGE_COMPRESSION_JPEG_QUALITY = 72;
    private const IMAGE_COMPRESSION_SKIP_BYTES = 204800;

    private function applyModuleImageCompression($filepath, $fileType, $explicitModuleId, $fileField): bool
    {
        $fileType = strtolower((string) $fileType);
        if (!in_array($fileType, ['jpg', 'jpeg', 'png', 'webp'], true)) {
            return false;
        }
        if (!is_string($filepath) || !is_file($filepath)) {
            return false;
        }
        if (!$this->imageNeedsCompression($filepath)) {
            return false;
        }
        $moduleId = $this->resolveImageCompressionModuleId($explicitModuleId, (string) $fileField);
        if (!$this->moduleUsesCompressedQuality($moduleId)) {
            return false;
        }
        if (extension_loaded('imagick')) {
            return $this->compressWithImagick($filepath, $fileType);
        }
        if (extension_loaded('gd')) {
            return $this->compressWithGd($filepath, $fileType);
        }
        return false;
    }

    private function imageNeedsCompression(string $filepath): bool
    {
        $info = @getimagesize($filepath);
        if (!is_array($info) || empty($info[0]) || empty($info[1])) {
            return false;
        }
        $oversizedEdge = $info[0] > self::IMAGE_COMPRESSION_MAX_EDGE || $info[1] > self::IMAGE_COMPRESSION_MAX_EDGE;
        $bytes = filesize($filepath);
        $heavyFile = $bytes !== false && $bytes >= self::IMAGE_COMPRESSION_SKIP_BYTES;
        return $oversizedEdge || $heavyFile;
    }

    private function resolveImageCompressionModuleId($explicitModuleId, string $fileField): int
    {
        $explicit = $this->positiveImageModuleId($explicitModuleId);
        if ($explicit > 0) {
            return $explicit;
        }
        $postedModule = $this->positiveImageModuleId($this->input->post('module_id'));
        if ($postedModule > 0) {
            return $postedModule;
        }
        $formModule = $this->moduleIdFromMainForm($this->input->post('fvf_main_form_id'));
        if ($formModule === 0) {
            $formModule = $this->moduleIdFromMainForm($this->input->post('form_id'));
        }
        if ($formModule > 0) {
            return $formModule;
        }
        $questionModule = $this->moduleIdFromChecksheetQuestion($this->input->post('question_id'));
        if ($questionModule > 0) {
            return $questionModule;
        }
        if ($fileField !== 'audit_temp_image') {
            return 0;
        }
        return $this->selectedModuleIdForUser($this->input->post('user_id'));
    }

    private function positiveImageModuleId($value): int
    {
        if ($value === null || $value === '' || !is_numeric($value)) {
            return 0;
        }
        $moduleId = (int) $value;
        return $moduleId > 0 ? $moduleId : 0;
    }

    private function moduleUsesCompressedQuality(int $moduleId): bool
    {
        static $columnReady = null;
        static $cache = [];
        if ($moduleId <= 0) {
            return false;
        }
        if (isset($cache[$moduleId])) {
            return $cache[$moduleId];
        }
        if ($columnReady === null) {
            $columnReady = $this->db->field_exists('image_compression_quality', 'modules');
        }
        if ($columnReady !== true) {
            $cache[$moduleId] = false;
            return false;
        }
        $row = $this->db->select('image_compression_quality')
            ->from('modules')
            ->where('module_id', $moduleId)
            ->limit(1)
            ->get()
            ->row();
        $cache[$moduleId] = isset($row->image_compression_quality) && $row->image_compression_quality === 'compressed';
        return $cache[$moduleId];
    }

    private function moduleIdFromMainForm($formId): int
    {
        $formId = $this->positiveImageModuleId($formId);
        if ($formId <= 0) {
            return 0;
        }
        $row = $this->db->select('module_id')
            ->from('form_via_form_main_forms')
            ->where('fvf_main_form_id', $formId)
            ->limit(1)
            ->get()
            ->row();
        return $row ? (int) $row->module_id : 0;
    }

    private function moduleIdFromChecksheetQuestion($questionId): int
    {
        $questionId = $this->positiveImageModuleId($questionId);
        if ($questionId <= 0) {
            return 0;
        }
        $row = $this->db->select('c.module_id')
            ->from('questions q')
            ->join('checksheets c', 'c.checksheet_id = q.checksheet_id', 'inner')
            ->where('q.question_id', $questionId)
            ->limit(1)
            ->get()
            ->row();
        return $row ? (int) $row->module_id : 0;
    }

    private function selectedModuleIdForUser($userId): int
    {
        $userId = $this->positiveImageModuleId($userId);
        if ($userId <= 0) {
            return 0;
        }
        $row = $this->db->select('selected_module_id')
            ->from('users')
            ->where('user_id', $userId)
            ->limit(1)
            ->get()
            ->row();
        return $row ? (int) $row->selected_module_id : 0;
    }

    private function compressWithImagick(string $filepath, string $fileType): bool
    {
        $tempPath = $filepath . '.cmp';
        $image = null;
        try {
            $image = new Imagick($filepath);
            if ($image->getNumberImages() > 1) {
                return false;
            }
            $this->prepareImagickImage($image, $fileType);
            $image->writeImage($tempPath);
            return $this->replaceWithSmallerFile($filepath, $tempPath);
        } catch (Exception $e) {
            log_message('error', 'Module image compression failed: ' . $e->getMessage());
            $this->deleteTempCompressionFile($tempPath);
            return false;
        } finally {
            if ($image instanceof Imagick) {
                $image->clear();
                $image->destroy();
            }
        }
    }

    private function prepareImagickImage(Imagick $image, string $fileType): void
    {
        if (method_exists($image, 'autoOrient')) {
            $image->autoOrient();
        }
        $image->stripImage();
        $width = $image->getImageWidth();
        $height = $image->getImageHeight();
        if ($width > self::IMAGE_COMPRESSION_MAX_EDGE || $height > self::IMAGE_COMPRESSION_MAX_EDGE) {
            $image->thumbnailImage(self::IMAGE_COMPRESSION_MAX_EDGE, self::IMAGE_COMPRESSION_MAX_EDGE, true);
        }
        $this->encodeImagickForType($image, $fileType);
    }

    private function encodeImagickForType(Imagick $image, string $fileType): void
    {
        if ($fileType === 'png') {
            $image->setImageFormat('png');
            $image->setImageCompression(Imagick::COMPRESSION_ZIP);
            $image->setOption('png:compression-level', '9');
            return;
        }
        if ($fileType === 'webp') {
            $image->setImageFormat('webp');
            $image->setImageCompressionQuality(self::IMAGE_COMPRESSION_JPEG_QUALITY);
            return;
        }
        $image->setImageFormat('jpeg');
        $image->setImageCompression(Imagick::COMPRESSION_JPEG);
        $image->setImageCompressionQuality(self::IMAGE_COMPRESSION_JPEG_QUALITY);
        $image->setInterlaceScheme(Imagick::INTERLACE_JPEG);
    }

    private function compressWithGd(string $filepath, string $fileType): bool
    {
        $tempPath = $filepath . '.cmp';
        $source = $this->gdImageFromFile($filepath, $fileType);
        if ($source === false) {
            return false;
        }
        $resized = $this->gdResizeImage($source, $fileType);
        imagedestroy($source);
        if ($resized === false) {
            return false;
        }
        $saved = $this->gdWriteImage($resized, $tempPath, $fileType);
        imagedestroy($resized);
        if ($saved !== true) {
            $this->deleteTempCompressionFile($tempPath);
            return false;
        }
        return $this->replaceWithSmallerFile($filepath, $tempPath);
    }

    private function gdImageFromFile(string $filepath, string $fileType)
    {
        if ($fileType === 'png') {
            return @imagecreatefrompng($filepath);
        }
        if ($fileType === 'webp' && function_exists('imagecreatefromwebp')) {
            return @imagecreatefromwebp($filepath);
        }
        if ($fileType === 'jpg' || $fileType === 'jpeg') {
            return @imagecreatefromjpeg($filepath);
        }
        return false;
    }

    private function gdResizeImage($source, string $fileType)
    {
        $width = imagesx($source);
        $height = imagesy($source);
        if ($width < 1 || $height < 1) {
            return false;
        }
        $scale = min(1, self::IMAGE_COMPRESSION_MAX_EDGE / max($width, $height));
        $newWidth = max(1, (int) round($width * $scale));
        $newHeight = max(1, (int) round($height * $scale));
        $canvas = imagecreatetruecolor($newWidth, $newHeight);
        if ($canvas === false) {
            return false;
        }
        if ($fileType === 'png' || $fileType === 'webp') {
            imagealphablending($canvas, false);
            imagesavealpha($canvas, true);
            $transparent = imagecolorallocatealpha($canvas, 0, 0, 0, 127);
            imagefilledrectangle($canvas, 0, 0, $newWidth, $newHeight, $transparent);
        }
        imagecopyresampled($canvas, $source, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
        return $canvas;
    }

    private function gdWriteImage($image, string $tempPath, string $fileType): bool
    {
        if ($fileType === 'png') {
            return imagepng($image, $tempPath, 9);
        }
        if ($fileType === 'webp' && function_exists('imagewebp')) {
            return imagewebp($image, $tempPath, self::IMAGE_COMPRESSION_JPEG_QUALITY);
        }
        return imagejpeg($image, $tempPath, self::IMAGE_COMPRESSION_JPEG_QUALITY);
    }

    private function replaceWithSmallerFile(string $originalPath, string $tempPath): bool
    {
        if (!is_file($tempPath)) {
            return false;
        }
        $newSize = filesize($tempPath);
        $oldSize = filesize($originalPath);
        if ($newSize === false || $oldSize === false || $newSize >= $oldSize) {
            $this->deleteTempCompressionFile($tempPath);
            return false;
        }
        if (!rename($tempPath, $originalPath)) {
            $this->deleteTempCompressionFile($tempPath);
            return false;
        }
        return true;
    }

    private function deleteTempCompressionFile(string $tempPath): void
    {
        if (is_file($tempPath)) {
            unlink($tempPath);
        }
    }

}