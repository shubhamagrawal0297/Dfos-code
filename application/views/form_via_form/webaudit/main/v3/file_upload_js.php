<script>
    var video_data = {};
    var canvas;
    var answer_type_img;

    function updateAuditCsrfToken(token) {
        if (!token) {
            return;
        }
        $("input[name='csrf_token']").val(token);
        $("#csrf_token_id").val(token);
    }
    
    function fnStartCamera(question_id, cloneId, questionCounter = '0', callFrom) {
        let questionSelector = question_id + "_" + cloneId + "_" + questionCounter;

        var cameraDiv = ".cameraDiv_";
        var cameraView = ".cameraView_";
        var canvasView = ".canvasView_";
        var videoSelector = "#video_";
        if (callFrom == "MultipleImage") {
            cameraDiv = ".cameraDiv_ma_";
            cameraView = ".cameraView_ma_";
            canvasView = ".canvasView_ma_";
            videoSelector = "#video_ma_";
        }

        $(cameraDiv + questionSelector).css("display", 'flex');
        $(cameraView + questionSelector).css("display", 'block');
        $(canvasView + questionSelector).removeClass("p-0");
        video = document.querySelector(videoSelector + questionSelector);

        let mediaDevices = navigator.mediaDevices.getUserMedia({
            video: true,
            audio: false,
        }).then((stream) => {
            video.srcObject = stream;
            video.addEventListener("loadedmetadata", () => {
                video.play();
            });
            video_data[questionSelector] = video;
        }).catch((error) => {
            closeCamera(question_id, cloneId, questionCounter, callFrom);
            swal.fire('Error accessing camera, ' + error);
        });
    }

    function fnCapureImage(thisa, question_id, cloneId, questionCounter= '0', callFrom,  multi_imageupload_limit = null) {
        let questionSelector = question_id + "_" + cloneId + "_" + questionCounter;

        var cameraImagePreview = ".cameraImagePreview_";
        var answerFile = "#answer_file_";
        var auditTempImageSelector = "#audit_temp_image_id_";
        var captureSelector = "#capture_";
        if (callFrom == "MultipleImage") {
            cameraImagePreview = ".imagepreviewdiv_ma_"; //@mitesh@19052025#MultipleImageUpload-File+Camera
            answerFile = "#answer_file_ma_";
            auditTempImageSelector = "#audit_temp_image_id_ma_";
            captureSelector = "#capture_ma_";
        }

        var canvas = document.querySelector(captureSelector + questionSelector);
        var context = canvas.getContext('2d');
        context.drawImage(video, 0, 0, canvas.width, canvas.height);
        var data_base64 = canvas.toDataURL('image/png');
        var image_asfile = convertBase64File(data_base64);
        var this_preview = $(cameraImagePreview + questionSelector);
        var currentImages = this_preview.children('div').length;

        // Check if capturing the image would exceed the limit
        if (multi_imageupload_limit && multi_imageupload_limit >= 1) {
            if (currentImages >= multi_imageupload_limit) {
                // let message = 'Multiple Image Note : ' + multi_imageupload_limit + ' Images are required to select together'; 
                let message = 'All required images are uploaded, You can remove anyone and then reupload again';//@mitesh@19052025#MultipleImageUpload-File+Camera
                showSwalMessage('warning', message);
                return false;
            }
        }

        var image_name_div = $(auditTempImageSelector + questionSelector);
        uploadFileCamera(image_asfile).done(function(value,response) { //@mitesh@19052025#MultipleImageUpload-File+Camera - response argument name change due to conflict
            var data_return = JSON.parse(value);
            var old_names = image_name_div.val();
            var new_names = old_names != '' ? old_names + "," + data_return.audit_temp_image : data_return.audit_temp_image;            
            image_name_div.val(new_names);

            var image_html = `<div class="image-container">
            <span class="delete-icon camera-delete-icon" title="Delete"
            onclick='deleteCaptureImage(this,${question_id},${cloneId},"${questionCounter}","${callFrom}",${multi_imageupload_limit})' 
            rel="${data_return.audit_temp_image}">&times;</span>
            <img title="Click here to preview" onclick="showDetails('${data_base64}',false)" class="delete-upload-img cursor-pointer" src="${data_base64}" rel="${data_return.audit_temp_image}">
            </div>`;
            this_preview.append(image_html);

            var inputElement = document.querySelector(answerFile + questionSelector);
            let requiredImageCount = multi_imageupload_limit;
            let is_multiimage_mandatory_required = $(inputElement).attr('data-is_multiimage_mandatory_required') || 1; //@mitesh@13022025 - If atrribute exist then take its value else default true

            let conditionalCheck = requiredImageCount < (currentImages+1);
            if (is_multiimage_mandatory_required == 1) {
                conditionalCheck = requiredImageCount != (currentImages+1);
                //alert("multi_imageupload_limit = "+multi_imageupload_limit+", currentImages = "+(currentImages+1));
            }
            
            if (conditionalCheck)
            {
                $(inputElement).attr("image-upload-count-error",true);
            }
            else
            {
                $(inputElement).attr("image-upload-count-error",false);
            }

            if (inputElement && inputElement.hasAttribute('required')) {
                if(callFrom == "MultipleImage") //@mitesh@19052025#MultipleImageUpload-File+Camera
                {
                    if (conditionalCheck)
                    {
                        inputElement.setAttribute('required', 'true');
                        inputElement.removeAttribute('data-custom-validation11');
                    }
                    else
                    {
                        inputElement.setAttribute('data-custom-validation11', 'true');
                        inputElement.removeAttribute('required');
                    }

                }
                else
                {
                    inputElement.setAttribute('data-custom-validation11', 'true');
                    inputElement.removeAttribute('required');
                }
            }
        });
    }

    function deleteCaptureImage(thisa, question_id, cloneId, questionCounter = '0', callFrom, multi_imageupload_limit) {
        let questionSelector = question_id + "_" + cloneId + "_" + questionCounter;

        var answerFile = "#answer_file_";
        var auditTempImageSelector = "#audit_temp_image_id_";
        if (callFrom == "MultipleImage") {
            cameraImagePreview = ".cameraImagePreview_ma_";
            answerFile = "#answer_file_ma_";
            auditTempImageSelector = "#audit_temp_image_id_ma_";
        }

        //@mitesh@19052025#MultipleImageUpload-File+Camera
        Swal.fire({
            title: '<div class="row"><div class="col-md-12">Are you sure you want to delete this?</div>',
            text: "You won't be able to revert this!",
            // icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'No, cancel!',
            allowOutsideClick: false, // This prevents closing the modal on outside click
        }).then((result) => {
            if (result.isConfirmed) {

                $(thisa).parent('div').remove();

                var image_name = $(thisa).attr('rel');
                var image_name_div = $(auditTempImageSelector + questionSelector);
                var old_names = image_name_div.val();
                var string_ar = old_names.split(',');
                var filteredArray = string_ar.filter(function(e) {
                    return e !== image_name
                })
                var filterData = filteredArray.join(',');
                image_name_div.val(filterData);

                if (filterData == undefined || filterData == '') {
                    var inputElement = document.querySelector(answerFile + questionSelector);
                    if (inputElement && inputElement.hasAttribute('data-custom-validation11')) {
                        inputElement.setAttribute('required', 'true');
                        inputElement.removeAttribute('data-custom-validation11');
                    }
                }
                else if(callFrom == "MultipleImage")
                {
                    let markAsRequired = true; //Flag to mark attachment input as required ...
                    
                    if ($(answerFile + questionSelector).attr("data-is-attachment-required") == 0) {
                        markAsRequired = false
                    }
                    //@mitesh@13052025 - if data-is-attachment-required=1 but there is already uploaded image found for image_attachment then dont make it required
                    else if($(answerFile + questionSelector).attr("data-is-attachment-required") == 1 && $(auditTempImageSelector + questionSelector).val()) {
                        markAsRequired = false
                    }

                    let isMultipImageMandatoryRequired = $(answerFile + questionSelector).attr("data-is_multiimage_mandatory_required");
                    if(isMultipImageMandatoryRequired == 1)
                    {
                        $(answerFile + questionSelector).attr("image-upload-count-error",true);
                    }

                    if (markAsRequired) {
                        $(answerFile + questionSelector).attr("required", true); //Make input field required
                        $(answerFile + questionSelector).removeAttr("data-custom-validation11"); //Make input field required
                        $(".label_" + questionSelector).text("*"); //Make input field required by adding red star in UI
                    }
                    else
                    {
                        $(answerFile + questionSelector).removeAttr("required"); //Make input field non required
                        $(answerFile + questionSelector).attr("data-custom-validation11",true); //Make input field non required
                    }
                }
            }
        });
    }

    function convertBase64File(str) {
        var pos = str.indexOf(';base64,');
        var type = str.substring(5, pos);
        var b64 = str.substr(pos + 8);
        var imageContent = atob(b64);
        var buffer = new ArrayBuffer(imageContent.length);
        var view = new Uint8Array(buffer);
        for (var n = 0; n < imageContent.length; n++) {
            view[n] = imageContent.charCodeAt(n);
        }
        return new File([buffer], 'camera.png', {
            type: type
        });
    }

    function uploadFileCamera(image_asfile) {
        var data = new FormData();
        data.append('answer_image', image_asfile);
        return uploadImageAjaxWebcam(data).done(function(value) {});
    }

    function uploadImageAjaxWebcam(data) {
        return $.ajax({
            url: site_url + "admin/web/formviaform/tempimage/upload?is_open_url=<?= $is_open_url ?>",
            type: "POST",
            data: data,
            beforeSend: function() {
                $("#loading_ajax").show();
            },
            complete: function() {
                $("#loading_ajax").hide();
            },
            processData: false,
            contentType: false,
            success: function(res) {
                if(!res)
                {   
                    console.log('Error 1');
                    showFileUploadError();
                    return;
                }
                var data = JSON.parse(res);
                if ($.trim(data)) {

                } else {
                    console.log('Error 2');
                    showFileUploadError();
                }
            },
            error: function() {
                console.log('Error 3');
                showFileUploadError();
            }
        });
    }

    function closeCamera(question_id, cloneId, questionCounter = '0', callFrom) {
        let questionSelector = question_id + "_" + cloneId + "_" + questionCounter;

        var cameraView = ".cameraView_";
        var canvasView = ".canvasView_";
        var cameraDiv = ".cameraDiv_";
        var cameraDiv = ".cameraDiv_";
        var auditTempImageSelector = "#audit_temp_image_id_";
        var cameraImagePreview = ".cameraImagePreview_";

        if (callFrom == "MultipleImage") {
            cameraDiv = ".cameraDiv_ma_";
            cameraView = ".cameraView_ma_";
            canvasView = ".canvasView_ma_";
            auditTempImageSelector = "#audit_temp_image_id_ma_";
            cameraImagePreview = ".cameraImagePreview_ma_";
        }

        if (video_data && video_data[questionSelector]) {
            video_data[questionSelector].srcObject.getTracks().forEach(function(track) {
                track.stop();
            });
        }
        $(cameraView + questionSelector).css("display", 'none');
        $(canvasView + questionSelector).addClass("p-0");
        $(cameraDiv + questionSelector).css('display', 'none');
        if(callFrom!="MultipleImage") //@mitesh@19052025#MultipleImageUpload-File+Camera
        {
            $(auditTempImageSelector + questionSelector).val(''); //Empty the hidden values of camera clicked images
            $(cameraImagePreview + questionSelector).html(''); //Blank the uploaded images canvas on click of close camera
        }
    }

    function readImageUploadQues(input, id, cloneId, questionCounter='0', callFrom) {
        let multi_imageupload_limit = $(input).attr('data-multi_imageupload_limit');
        let is_multiimage_mandatory_required = $(input).attr('data-is_multiimage_mandatory_required') || 1; //@mitesh@13022025 - If atrribute exist then take its value else default true
        let max_upload_limit = $(input).attr('data-max_upload_limit');
        let questionSelector = id + "_" + cloneId + "_" + questionCounter;
        var totalSelectedImages = input.files.length;
        var allowedExtensions = /(\.jpg|\.jpeg|\.png|\.gif)$/i;

        var auditTempImageSelector = "#audit_temp_image_id_";
        var auditTempImageIdSelector = "#audit_temp_image_file_id_";
        var imgPreviewDiv = ".imagepreviewdiv_";
        var answerFileSelector = "#answer_file_";
        if (callFrom == "MultipleImage") {
            auditTempImageSelector = "#audit_temp_image_id_ma_";
            auditTempImageIdSelector = "#audit_temp_image_file_id_ma_";
            imgPreviewDiv = ".imagepreviewdiv_ma_";
            answerFileSelector = "#answer_file_ma_"
        }

        // @Maulik @24-05-2024 Check for image file types and total selected images
        if (allowedExtensions) {
            for (let i = 0; i < totalSelectedImages; i++) {
                if (!allowedExtensions.exec(input.files[i].name)) {
                    let message = 'Only image files are allowed to be upload.';
                    showSwalMessage('warning', message);

                    $(input).val('');
                    $(auditTempImageSelector + questionSelector).val('');
                    $(auditTempImageIdSelector + questionSelector).val('');

                    // Add custom validation attribute
                    $(input).attr('required', 'true');
                    return false;
                }
            }
        }
        // end

        //@mitesh@19052025#MultipleImageUpload-File+Camera
        let currentUploadedCount = $(auditTempImageSelector + questionSelector).val().split(",").map(v => v.trim())
                    .filter(v => v !== '')
                    .length;
        
        if (callFrom == "MultipleImage") {
            if(multi_imageupload_limit <= "0" || currentUploadedCount == max_upload_limit)
            {       
                /**
                 * When call from MultipleImage and user have already uploaded all required imgs
                 * Ex. There is 4 images required to be upload and user uploaded all 4 imgs then user should not allowed to upload any more images
                 * They can delete the image after clicking on Delete icon and then they can re-upload deleted imgs
                 * Ex. if user deleted 2 imgs then user will have option to upload 2 imgs only
                 * 
                 */
                let message = 'All required images are uploaded, You can remove anyone and then reupload again';
                showSwalMessage('warning', message);
                return false;
            }
        }

        if (typeof multi_imageupload_limit != 'undefined' && multi_imageupload_limit > 0) {

            let requiredImageCount = max_upload_limit - (currentUploadedCount);

            //alert("multi_imageupload_limit = "+multi_imageupload_limit+",requiredImageCount = "+(requiredImageCount))
            let conditionalCheck = requiredImageCount < totalSelectedImages;
            if (is_multiimage_mandatory_required == 1) {
                conditionalCheck = requiredImageCount != totalSelectedImages;
            }

            if (conditionalCheck) {
                //@mitesh@13022025 - Added condition to check if all required images are mandatory or not
                // let message = 'Multiple Image Note : ' + requiredImageCount + ' images are required to select together';
                // showSwalMessage('warning', message);
                // if (callFrom != "MultipleImage") {
                //     $(input).val('');
                //     $(auditTempImageSelector + questionSelector).val('');
                //     $(auditTempImageIdSelector + questionSelector).val('');
                // }
                // // Add custom validation attribute
                // $(input).attr('required', 'true').val(''); //@mitesh@17012025 - When required images are not uploaded then clear the selected image files from input box
                // return false;
                $(input).attr("image-upload-count-error",true);
            }
            else{
                $(input).attr("image-upload-count-error",false);
            }

            if((currentUploadedCount+totalSelectedImages)>max_upload_limit){
                let message = 'You can upload maximum of ' + max_upload_limit + ' images';
                showSwalMessage('warning', message);
                return false;
            }
        }

        if (callFrom == "MultipleImage" && multi_imageupload_limit == max_upload_limit) {
            /*When all images are uploaded and user try to upload all images again 
            (Ex: There is 4 img upload limit and user uploaded all 4 imgs and open the saved draft, 
            in taht case remove hidden value + previous uploaded preview and let user allow to upload all 4 imgs again )*/
            $(".attachment_preview_" + questionSelector).remove();
            //$(auditTempImageSelector + questionSelector).val(''); //Empty the hidden values of file name when user try to reupload the file in case of multiple image
            //$(imgPreviewDiv + questionSelector).html("");
        }

        for (let i = 0; i < totalSelectedImages; i++) {
            let randomNumber = Math.floor(Math.random() * 1000) + 1;
            let imgSelector = questionSelector + i + Date.now() + randomNumber; //Unique image selector -- Used for delete image class selector
            (function(index) {
                setTimeout(function() {
                    var reader = new FileReader();
                    reader.onload = function(e) {

                        var imgTag = $('<img>')
                            .attr('src', e.target.result) // Set the src attribute
                            .attr('onclick', `showDetails('${e.target.result}', false)`) // Set the onclick event
                            .addClass('cursor-pointer mr-2 pt-2') // Add class for cursor style
                            .attr('title', 'Click here to preview') // Set title attribute
                            .width(100) // Set the width
                            .height(100); // Set the height

                        let previewHtml = $('<div>')
                            .addClass('image-container') // Add image container div
                            .addClass(imgSelector + "_div")
                            .append(imgTag) // Append the image tag
                            .append($('<span>') // Create and append delete icon
                                .addClass('delete-icon')
                                .addClass(imgSelector)
                                .attr('data-class', imgSelector)
                                .attr('title', 'Delete')
                                .html('&times;') // Delete icon HTML
                                .attr('onclick', `deleteMedia(this,'${auditTempImageSelector}','${questionSelector}','${answerFileSelector}','realtime')`)
                            );

                        // Append the created element to the div with class 'imagepreviewdiv_<questionSelector>'
                        if (callFrom == "MultipleImage") {
                            $(imgPreviewDiv + questionSelector).append(previewHtml).show();
                        } else if (callFrom == "image_attachment") {
                            $(imgPreviewDiv + questionSelector).append(previewHtml).show();
                        } else {
                            $(imgPreviewDiv + questionSelector).html(previewHtml).show();
                        }
                    };
                    reader.readAsDataURL(input.files[index]);
                    uploadAnswerImage(input, input.files[index], id, index, cloneId, questionCounter, callFrom, imgSelector);
                }, index * 100); // 100ms delay between each image upload
            })(i);
        }
        //$('#imagepreview' + id).css("display", "block"); //#Pending // @maulik@04-06-2024 show image preview when upload from file control after unselect NA
    }

    function uploadAnswerImage(thisa, file, id, index, cloneId, questionCounter = '0', callFrom, imgSelector = null) {
        let questionSelector = id + "_" + cloneId + "_" + questionCounter;

        var answerFile = "#answer_file_";

        if (callFrom == "MultipleImage") {
            answerFile = "#answer_file_ma_";
        }

        var data = new FormData();
        data.append('answer_image', $(answerFile + questionSelector).get(0).files[index]);
        uploadImageAjax(thisa, data, id, index, cloneId, questionCounter, callFrom, imgSelector);
    }

    function uploadImageAjax(thisa, data, id, index, cloneId, questionCounter, callFrom, imgSelector = null) {
        let questionSelector = id + "_" + cloneId + "_" + questionCounter;

        var answerFile = "#answer_file_";
        var auditTempImageSelector = "#audit_temp_image_id_";
        var auditTempImageIdSelector = "#audit_temp_image_file_id_";
        var imgPreviewDiv = ".imagepreviewdiv_";

        if (callFrom == "MultipleImage") {
            answerFile = "#answer_file_ma_";
            auditTempImageSelector = "#audit_temp_image_id_ma_";
            auditTempImageIdSelector = "#audit_temp_image_file_id_ma_";
            imgPreviewDiv = ".imagepreviewdiv_ma_";
        }

        $.ajax({
            url: site_url + "admin/web/formviaform/tempimage/upload?is_open_url=<?= $is_open_url ?>",
            type: "POST",
            data: data,
            processData: false,
            contentType: false,
            beforeSend: function() {
                $("#loading_ajax").show();
            },
            complete: function() {
                $("#loading_ajax").hide();
            },
            success: function(res) {
                try {
                    var data = JSON.parse(res);
                    if ($.trim(data)) {

                        var image_name_div = $(auditTempImageSelector + questionSelector);
                        var image_file_name_div = $(auditTempImageIdSelector + questionSelector).val();

                        var old_names = (callFrom == "MultipleImage" || callFrom == "image_attachment") ? (image_name_div.val()) : ''; //If call from Multiple image then get old image name and append new uploaded image as comma seperated else pass old name as blank;
                        list = old_names.split(',')

                        if (callFrom != "MultipleImage") {
                            $(".answer_attachment_preview_" + questionSelector).remove();
                        }

                        //@mitesh@12012026#MultipleImageUpload-OneAtATime => || condition added
                        if (index == 0 &&
                            old_names && (callFrom != "image_attachment" || callFrom == "MultipleImage") 
                        ) {
                            image_file_name_div_array = image_file_name_div ? image_file_name_div.split(',') : '';
                            
                            //@mitesh@12012026#MultipleImageUpload-OneAtATime => if condition added 
                            if(callFrom !="MultipleImage")
                            {
                                list = list.filter(function(value) {
                                    return !image_file_name_div_array.includes(value);
                                });
                                list.splice(list.indexOf(image_file_name_div), 1);
                            }
                            old_names = list.join(',');
                        }

                        if (data.audit_temp_image != '' && data.audit_temp_image != undefined) {
                            updateAuditCsrfToken(data.csrf_token);
                            // concat image of camera uploaded. #vipin@15may2023
                            var new_names = old_names != '' ? old_names + "," + data.audit_temp_image : data
                                .audit_temp_image;
                            image_name_div.val(new_names);

                            var imageArray = new_names.split(",");

                            let currentMultipleImgCount = $(answerFile + questionSelector).attr("data-max_upload_limit");
                            // alert("Old Names = " + old_names);
                            // alert("currentMultipleImgCount = " + currentMultipleImgCount);
                            // alert("Uploaded Image Count = " + imageArray.length);

                            if (currentMultipleImgCount) {
                                $(answerFile + questionSelector).attr("data-multi_imageupload_limit", (currentMultipleImgCount - imageArray.length)); //Update the multiple image count
                            }

                            $(auditTempImageSelector + questionSelector).val(new_names);
                            if (index == 0) { //for multiimage #vipin@24Apr2024
                                if (callFrom == 'image_attachment' && image_file_name_div!='') {
                                    image_file_name_div_new = image_file_name_div + ',' + data.audit_temp_image;
                                } else {
                                    image_file_name_div_new = data.audit_temp_image;
                                }
                                $(auditTempImageIdSelector + questionSelector).val(data.audit_temp_image);
                            } else {
                                image_file_name_div_new = image_file_name_div + ',' + data.audit_temp_image;
                                $(auditTempImageIdSelector + questionSelector).val(image_file_name_div_new);
                            }

                            var inputElement = document.querySelector(answerFile + questionSelector);
                            if (inputElement && inputElement.hasAttribute('required')) {
                                inputElement.setAttribute('data-custom-validation11', 'true');
                                inputElement.removeAttribute('required');
                            }

                            if (imgSelector) //
                            {
                                $("." + imgSelector).attr("data-img-url", data.audit_temp_image_url).attr("data-img-name", data.audit_temp_image);
                            }
                        } else {
                            var uploadMessage = (data && data.message) ? data.message : 'Something went wrong while uploading image! Please try again';
                            swal.fire(uploadMessage);

                            $(auditTempImageIdSelector + questionSelector).val('');
                            image_file_name_div_array = image_file_name_div ? image_file_name_div.split(',') : '';

                            if (list) {
                                list = list.filter(function(value) {
                                    return !image_file_name_div_array.includes(value);
                                });
                            }

                            old_names_err = list.join(',');
                            $(auditTempImageSelector + questionSelector).val(old_names_err);
                            $(answerFile + questionSelector).val('');
                            if (old_names == undefined || old_names == '') {
                                var inputElement = document.querySelector(answerFile + questionSelector);
                                if (inputElement && inputElement.hasAttribute('data-custom-validation11')) {
                                    inputElement.setAttribute('required', 'true');
                                    inputElement.removeAttribute('data-custom-validation11');
                                }
                            }
                        }
                    } else {
                        console.log('Error 4');
                        showFileUploadError();
                        $(imgPreviewDiv + questionSelector).attr("src", "").hide(); //Clear Uploaded image via file select previews
                    }
                } catch (error) {
                    console.log('Error 5');
                    showFileUploadError();
                    console.log('An error occurred:', error);
                }
            },
            error: function() {
                console.log('Error 6');
                showFileUploadError();
            }
        });
    }

    //@Nilesh@07102026#EnableAttachmentImageForNoAnswerType - Allow image upload when Enable Attachment flag is ON for no_answer_type
    // Why: Enable Attachment was blocking png/jpeg/jpg/svg on all questions. For no_answer_type there is no answer field, so the same attachment control must accept image files as well. Other question types keep the existing image-block. Audit submit/save flow is unchanged.
    function readEnableAttachmentFileUploadQues(input, id, cloneId, questionCounter = '0') {
        const maxSize = 10 * 1024 * 1024;

        if (!input.files || !input.files[0]) {
            return;
        }

        const file = input.files[0];
        if (isEnableAttachmentImageBlocked(input, file)) {
            showSwalMessage('warning', 'Image files are not allowed. Please upload a different type file.');
            input.value = '';
            return;
        }

        if (file.size > maxSize) {
            showSwalMessage('warning', 'Selected file size exceeds 10 MB. Please upload a smaller file.');
            input.value = '';
            return;
        }

        // Same notice as the Attachment answer type. Image block and 10 MB check stay above this.
        if (!isAnswerAttachmentExtensionAllowed(file.name)) {
            notifyRejectedAttachmentExtension(file.name);
            input.value = '';
            return;
        }

        uploadEnableAttachmentAnswer(input, file, id, cloneId, questionCounter);
    }

    function answerAttachmentAllowedExtensions() {
        return ['xls', 'xlsx', 'csv', 'doc', 'docx', 'ppt', 'pptx', 'pdf', 'jpg', 'jpeg', 'png', 'gif', 'bmp', 'txt', 'mp4'];
    }

    function isAnswerAttachmentExtensionAllowed(fileName) {
        var extension = String(fileName || '').split('.').pop().toLowerCase();
        return answerAttachmentAllowedExtensions().indexOf(extension) !== -1;
    }

    function notifyRejectedAttachmentExtension(fileName) {
        var safeName = String(fileName || '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;');
        swal.fire('❌ Invalid file type: ' + safeName + '\n\nAllowed formats: ' + answerAttachmentAllowedExtensions().join(', '));
    }

    function isEnableAttachmentImageBlocked(input, file) {
        const fieldType = (input.getAttribute('data-field-type') || '').toLowerCase();
        if (fieldType === 'no_answer_type') {
            return false;
        }
        const disallowedTypes = ['image/png', 'image/jpeg', 'image/jpg', 'image/svg+xml'];
        return disallowedTypes.includes(file.type);
    }
    //end@Nilesh@07102026#EnableAttachmentImageForNoAnswerType

    function readFileUploadQues(input, id, cloneId = "0",questionCounter='0') {
        //@mitesh@25022024#MultipleAttachment
        let questionSelector = id + "_" + cloneId +"_" + questionCounter;

        var totalSelectedAttachments = input.files.length;
        var maxLimit = $(input).attr("data-max_upload_limit");
        var isMandatory = $(input).attr("data-is_mandatory");

        $("#audit_temp_file_id_" + questionSelector).val("");

        var conditionalCheck = totalSelectedAttachments != maxLimit;
        if (isMandatory == 0) {
            var conditionalCheck = totalSelectedAttachments > maxLimit;
        }
        if (conditionalCheck) {
            let message = 'Multiple Attachment Note : ' + maxLimit + ' attachment are required to select together';
            showSwalMessage('warning', message);

            $(input).val('');

            // Add custom validation attribute
            $(input).attr('required', 'true').val(''); //@mitesh@17012025 - When required images are not uploaded then clear the selected image files from input box
            return false;

        }
        // if (input.files && input.files[0]) {
        //     uploadAnswerAttachment(input, input.files[0], id, cloneId, questionCounter);
        // }

        //Extension Validation @mitesh@31102025
        for (let i = 0; i < input.files.length; i++) {
            let fileName = input.files[i].name;
            if (!isAnswerAttachmentExtensionAllowed(fileName)) {
                notifyRejectedAttachmentExtension(fileName);
                input.value = ""; // Reset the input
                return false; // Stop further execution
            }
        }

        //End -- Extension Validation @mitesh@31102025

        for (let i = 0; i < totalSelectedAttachments; i++) {
            (function(index) {
                setTimeout(function() {
                    uploadAnswerAttachment(input, input.files[index], id, cloneId, questionCounter, index);
                }, index * 100); // 100ms delay between each  upload
            })(i);
        }
    }

    function uploadAnswerAttachment(thisa, file, id, cloneId = "0", questionCounter = '0', index = 0) {
        let questionSelector = id + "_" + cloneId + "_" + questionCounter;

        // @mitesh@20022024#MultipleAttachment
        let max_upload_limit = $(thisa).attr('data-max_upload_limit');
        //alert(max_upload_limit);

        var data = new FormData();
        data.append('answer_attachment', $("#answer_attachment_file_" + questionSelector).get(0).files[index]);

        let previousAttachment = false;
        $.ajax({
            url: site_url + "admin/web/formviaform/tempfile/upload?is_open_url=<?= $is_open_url ?>",
            type: "POST",
            data: data,
            processData: false,
            contentType: false,
            beforeSend: function() {
                previousAttachment = $("#preview_attachment_" + questionSelector).attr('href');
                $("#loading_ajax").show();
            },
            complete: function() {
                $("#loading_ajax").hide();
            },
            success: function(res) {
                var data = null;
                try {
                    data = JSON.parse(res);
                } catch (e) {
                    data = null;
                }
                if (data && data.audit_temp_file) {
                    updateAuditCsrfToken(data.csrf_token);
                    //$("#audit_temp_file_id_" + questionSelector).val(data.audit_temp_file);

                    var existingValue = $("#audit_temp_file_id_" + questionSelector).val();
                    if (existingValue) {
                        // If a value exists, append the new value as comma-separated
                        $("#audit_temp_file_id_" + questionSelector).val(existingValue + ',' + data.audit_temp_file);
                    } else {
                        // If no value exists, directly bind the value
                        $("#audit_temp_file_id_" + questionSelector).val(data.audit_temp_file);
                    }

                    /*@mitesh@25022024#MultipleAttachment
                    if (previousAttachment) //If any previously file upload path found then delete it
                    {
                        $.ajax({
                            url: site_url + "admin/web/formviaform/delete-media",
                            type: "POST",
                            data: {
                                'file_path': previousAttachment
                            },
                            dataType: 'json',
                            success: function(res) {
                                //Previously uploaded attachment deleted
                            }
                        });
                    }
                    */
                    // $("#preview_attachment_" + questionSelector).attr("href", data.audit_temp_file_url).show();
                    $("#preview_attachment_" + questionSelector).attr("href", data.audit_temp_file_url);
                } else {
                    if (data && data.csrf_token) {
                        updateAuditCsrfToken(data.csrf_token);
                    }
                    console.log('Error 8');
                    showFileUploadError(data && data.message ? data.message : '');
                    //@kiran@03032026#newvapt2026
                    let fileInput = $("#answer_attachment_file_" + questionSelector);
                    fileInput.val(""); // clear selected file
                    //end@kiran@03032026#newvapt2026
                }
            },
            error: function() {
                console.log('Error 9');
                showFileUploadError();
                //@kiran@03032026#newvapt2026
                let fileInput = $("#answer_attachment_file_" + questionSelector);
                fileInput.val(""); // clear selected file
                //end@kiran@03032026#newvapt2026
            }
        });
    }

    function uploadEnableAttachmentAnswer(thisa, file, id, cloneId, questionCounter = '0') {
        let questionSelector = id + "_" + cloneId +"_" + questionCounter;

        var data = new FormData();
        data.append('answer_image', $("#answer_image_" + questionSelector).get(0).files[0]);
        $.ajax({
            url: site_url + "admin/web/formviaform/tempimage/upload?is_open_url=<?= $is_open_url ?>",
            type: "POST",
            data: data,
            processData: false,
            contentType: false,
            beforeSend: function() {
                $("#loading_ajax").show();
            },
            complete: function() {
                $("#loading_ajax").hide();
            },
            success: function(res) {
                var data = null;
                try {
                    data = JSON.parse(res);
                } catch (e) {
                    data = null;
                }
                if (data && data.csrf_token) {
                    updateAuditCsrfToken(data.csrf_token);
                }
                if (data && data.audit_temp_image) {
                    $("#ans_attachment_temp_file_id_" + questionSelector).val(data.audit_temp_image);
                    $(".attachment_container_" + questionSelector).show();
                    $("#preview_ans_attachment_" + questionSelector).attr("href", data.audit_temp_image_url);
                    $(".delete_attachment_" + questionSelector).attr("data-img-url", data.audit_temp_image_url).attr("data-img-name", data.audit_temp_image);
                    return;
                }
                console.log('Error 10');
                showFileUploadError(enableAttachmentUploadErrorText(data));
                $(thisa).val('');
            },
            error: function() {
                console.log('Error 11');
                showFileUploadError();
                $(thisa).val('');
            }
        });
    }

    function enableAttachmentUploadErrorText(data) {
        var message = data && data.message ? String(data.message) : '';
        if (message === '' || message === 'Something went wrong') {
            return '';
        }
        return message;
    }

    function showFileUploadError(message) {
        var text = "There is some issue with uploaded file! Please check and try again";
        if (message) {
            text = String(message);
        }
        swal.fire(text);
    }

    function deleteMedia(thiselement, auditTempImageSelector, questionSelector, answerFileSelector, callFrom, answerId = null, columnType = null) {
        let imageName = $(thiselement).attr('data-img-name');
        let imagePath = $(thiselement).attr('data-img-url');

        let viewAttachmentSwal = '<img class="swal-img" src="' + imagePath + '">';
        if (callFrom == "realtime_ans_attachment" || callFrom == "saved_ans_attachment" || callFrom == "saved_que_attachment") {
            viewAttachmentSwal = `<a class="swal_a" href="${imagePath}" target="_blank" rel="noopener noreferrer">Preview Attachment</a>`
        }
        Swal.fire({
            title: '<div class="row"><div class="col-md-12">Are you sure you want to delete this?</div><div class="col-md-12">' + viewAttachmentSwal + '</div>',
            text: "You won't be able to revert this!",
            // icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'No, cancel!',
            allowOutsideClick: false, // This prevents closing the modal on outside click
        }).then((result) => {
            if (result.isConfirmed) {
                if (callFrom == "realtime_ans_attachment") { //For Real Time Attachment (Without Save as Draft or Submit)
                    $("#ans_attachment_temp_file_id_" + questionSelector).val("");
                    $(".attachment_container_" + questionSelector).hide();
                    $("#preview_ans_attachment_" + questionSelector).attr("href", "javascript:void(0)");
                    $(".delete_attachment_" + questionSelector).removeAttr("data-img-url").removeAttr("data-img-name");
                    $(answerFileSelector + questionSelector).val(""); //Clear file input
                    if ($(answerFileSelector + questionSelector).attr("data-is-attachment-required") == 1) {
                        $(answerFileSelector + questionSelector).attr("required", true); //If attachment is deleted then based on attachment flag for required --- make it required
                        $(".label_" + questionSelector).text("*"); //Make input field required by adding red star in UI
                    }
                } else if (callFrom == "saved_ans_attachment") { //For Saved Attachment (In Case of Saved as Draft)
                    $(auditTempImageSelector + questionSelector).val(""); //@mitesh@28092026#clearSavedAnsAttachment - Same as realtime_ans_attachment; hidden name must empty or draft save re-posts the file
                    $(".view_attachment_" + questionSelector).remove();
                    $(".delete_saved_attachment_" + questionSelector).remove();
                    $(answerFileSelector + questionSelector).val("");
                    if ($(answerFileSelector + questionSelector).attr("data-is-attachment-required") == 1) {
                        $(answerFileSelector + questionSelector).attr("required", true); //If attachment is deleted then based on attachment flag for required --- make it required
                        $(".label_" + questionSelector).text("*"); //Make input field required by adding red star in UI
                    }
                } else if (callFrom == "saved_que_attachment") { //Answer type == attachment
                    $(".view_que_attachment_" + questionSelector).remove(); //Remove View Attachment a tag
                    $(".delete_que_saved_attachment_" + questionSelector).remove(); // Remove detele button beside a tag                    
                    $("#audit_temp_file_id_" + questionSelector).val(""); // Empty the hidden field value                    
                    $(answerFileSelector + questionSelector).attr("required", true);
                } else { //For image
                    let previewSelector = $(thiselement).data('class');
                    if ($("." + previewSelector + "_div").length) {
                        $("." + previewSelector + "_div").remove();
                    }

                    if(callFrom == "realtime")
                    {
                        let isMultipImageMandatoryRequired = $(answerFileSelector + questionSelector).attr("data-is_multiimage_mandatory_required");
                        if(isMultipImageMandatoryRequired == 1)
                        {
                            $(answerFileSelector + questionSelector).attr("image-upload-count-error",true);
                        }
                    }

                    let imageHiddenValueSelector = $(auditTempImageSelector + questionSelector);

                    var imageValue = imageHiddenValueSelector.val(); // Get the input value
                    var imageToRemove = imageName; // The value you want to remove
                    if (imageValue) { //Saved == DB Saved images
                        var newImageData = reBindHiddenValues(imageValue, imageToRemove);
                        imageHiddenValueSelector.val(newImageData.updatedValue);

                        $(answerFileSelector + questionSelector).val(""); //Clear file input
                        let currentMultipleImgCount = parseInt($(answerFileSelector + questionSelector).attr("data-max_upload_limit"));
                        if (currentMultipleImgCount) {
                            $(answerFileSelector + questionSelector).attr("data-multi_imageupload_limit", (currentMultipleImgCount - newImageData.count)); //Update the multiple image count
                        }

                        let markAsRequired = true; //Flag to mark attachment input as required ...
                        
                        if ($(answerFileSelector + questionSelector).attr("data-type") == "image_attachment") { // In case of image_attachment, if attachment is required based on that do it required or non required
                            if ($(answerFileSelector + questionSelector).attr("data-is-attachment-required") == 0) {
                                markAsRequired = false
                            }
                            //@mitesh@13052025 - if data-is-attachment-required=1 but there is already uploaded image found for image_attachment then dont make it required
                            else if($(answerFileSelector + questionSelector).attr("data-is-attachment-required") == 1 && $(auditTempImageSelector + questionSelector).val()) {
                                markAsRequired = false
                            }
                        }

                        if (markAsRequired) {
                            $(answerFileSelector + questionSelector).attr("required", true); //Make input field required
                            $(".label_" + questionSelector).text("*"); //Make input field required by adding red star in UI
                        }
                    }
                }
            }
        });
    }

    /*
     ** @mitesh@18092024
     ** below function deleteMediaAjax is replica of deleteMedia -- only difference is there is ajax call for delete image from folder... 
     ** This feature is skipped for now so function is renamed only with replica code 
     */
    function deleteMediaAjax(thiselement, auditTempImageSelector, questionSelector, answerFileSelector, callFrom, answerId = null, columnType = null) {
        let imageName = $(thiselement).attr('data-img-name');
        let imagePath = $(thiselement).attr('data-img-url');

        let viewAttachmentSwal = '<img class="swal-img" src="' + imagePath + '">';
        if (callFrom == "realtime_ans_attachment" || callFrom == "saved_ans_attachment") {
            viewAttachmentSwal = `<a class="swal_a" href="${imagePath}" target="_blank" rel="noopener noreferrer">Preview Attachment</a>`
        }
        Swal.fire({
            title: '<div class="row"><div class="col-md-12">Are you sure you want to delete this?</div><div class="col-md-12">' + viewAttachmentSwal + '</div>',
            text: "You won't be able to revert this!",
            // icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'No, cancel!',
            allowOutsideClick: false, // This prevents closing the modal on outside click
        }).then((result) => {
            if (result.isConfirmed) {

                let postData = {}

                <?php
                if ($is_clone_icon == 0) {
                ?>
                    postData = {
                        'file_path': imagePath,
                        'answer_id': answerId,
                        'column_type': columnType
                    };
                <?php } ?>

                $.ajax({
                    url: site_url + "admin/web/formviaform/delete-media",
                    type: "POST",
                    data: postData,
                    dataType: 'json',
                    beforeSend: function() {
                        $("#loading_ajax").show();
                    },
                    complete: function() {
                        $("#loading_ajax").hide();
                    },
                    success: function(res) {

                        if (callFrom == "realtime_ans_attachment") { //For Real Time Attachment (Without Save as Draft or Submit)
                            $("#ans_attachment_temp_file_id_" + questionSelector).val("");
                            $(".attachment_container_" + questionSelector).hide();
                            $("#preview_ans_attachment_" + questionSelector).attr("href", "javascript:void(0)");
                            $(".delete_attachment_" + questionSelector).removeAttr("data-img-url").removeAttr("data-img-name");
                            $(answerFileSelector + questionSelector).val(""); //Clear file input
                            if ($(answerFileSelector + questionSelector).attr("data-is-attachment-required") == 1) {
                                $(answerFileSelector + questionSelector).attr("required", true); //If attachment is deleted then based on attachment flag for required --- make it required
                                $(".label_" + questionSelector).text("*"); //Make input field required by adding red star in UI
                            }
                        } else if (callFrom == "saved_ans_attachment") { //For Saved Attachment (In Case of Saved as Draft)
                            $(auditTempImageSelector + questionSelector).val(""); //@mitesh@28092026#clearSavedAnsAttachment
                            $(".view_attachment_" + questionSelector).remove();
                            $(".delete_saved_attachment_" + questionSelector).remove();
                            $(answerFileSelector + questionSelector).val("");
                            if ($(answerFileSelector + questionSelector).attr("data-is-attachment-required") == 1) {
                                $(answerFileSelector + questionSelector).attr("required", true); //If attachment is deleted then based on attachment flag for required --- make it required
                                $(".label_" + questionSelector).text("*"); //Make input field required by adding red star in UI
                            }
                        } else if (callFrom == "saved_attachment") {
                            //alert("Pending");
                        } else { //For image
                            let previewSelector = $(thiselement).data('class');
                            if ($("." + previewSelector + "_div").length) {
                                $("." + previewSelector + "_div").remove();
                            }

                            let imageHiddenValueSelector = $(auditTempImageSelector + questionSelector);

                            //if (res.status) {
                            var imageValue = imageHiddenValueSelector.val(); // Get the input value
                            var imageToRemove = imageName; // The value you want to remove
                            if (imageValue) { //Saved == DB Saved images
                                var newImageData = reBindHiddenValues(imageValue, imageToRemove);
                                imageHiddenValueSelector.val(newImageData.updatedValue);

                                $(answerFileSelector + questionSelector).val(""); //Clear file input
                                let currentMultipleImgCount = parseInt($(answerFileSelector + questionSelector).attr("data-max_upload_limit"));
                                if (currentMultipleImgCount) {
                                    $(answerFileSelector + questionSelector).attr("data-multi_imageupload_limit", (currentMultipleImgCount - newImageData.count)); //Update the multiple image count
                                }

                                if ($(answerFileSelector + questionSelector).attr("data-type") == "image_attachment") {

                                } else {
                                    $(answerFileSelector + questionSelector).attr("required", true); //Make input field required
                                    $(".label_" + questionSelector).text("*"); //Make input field required by adding red star in UI
                                }
                            }
                            //}
                        }
                    },
                    error: function() {
                        showFileUploadError();
                    }
                });
            }
        });
    }

    function reBindHiddenValues(imageValue, imageToRemove) {
        // Convert the comma-separated string into an array
        var imageArray = imageValue.split(",");

        // Filter the array to remove the specific image
        imageArray = imageArray.filter(function(image) {
            return image.trim() !== imageToRemove;
        });

        // Convert the array back to a comma-separated string
        var updatedValue = imageArray.join(",");

        return {
            updatedValue: updatedValue,
            count: imageArray.length
        };
    }

    function showSwalMessage(type, message) {
        Swal.fire({
            title: message,
            icon: type,
            confirmButtonText: 'Ok'
        });
    }

    // @Nilesh@30062026## - Voice Recording File upload 
    function uploadVoiceRecordingFileQues(input, id, cloneId = "0", questionCounter = '0') {
        let questionSelector = id + "_" + cloneId + "_" + questionCounter;
        if (!input.files || input.files.length === 0) {
            return;
        }

        var data = new FormData();
        data.append('audit_temp_voice_record_file', input.files[0]);
        data.append('user_id', '<?= $user_id ?>');
        data.append('is_open_url', '<?= $is_open_url ? 1 : 0 ?>');

        $.ajax({
            url: site_url + "admin/web/formviaform/voice-recording/file/upload",
            type: "POST",
            data: data,
            processData: false,
            contentType: false,
            beforeSend: function() {
                $("#loading_ajax").show();
            },
            complete: function() {
                $("#loading_ajax").hide();
            },
            success: function(res) {
                var data = JSON.parse(res);
                if (data && data.status === "success") {
                    updateAuditCsrfToken(data.csrf_token);
                    $("#voice_recording_temp_file_id_" + questionSelector).val(data.Root.audit_temp_voice);
                    
                    let container = $("#voice_recording_preview_container_" + questionSelector);
                    container.find("audio").attr("src", data.Root.audit_temp_voice_url);
                    container.find(".delete-attachment-icon").attr("data-img-url", data.Root.audit_temp_voice_url);
                    container.find(".delete-attachment-icon").attr("data-img-name", data.Root.audit_temp_voice);
                    container.show();
                } else {
                    Swal.fire({
                        title: data && data.message ? data.message : "Failed to upload voice recording",
                        icon: 'warning',
                        confirmButtonText: 'Ok'
                    });
                    $(input).val("");
                }
            },
            error: function() {
                Swal.fire({
                    title: "Error uploading voice recording",
                    icon: 'error',
                    confirmButtonText: 'Ok'
                });
                $(input).val("");
            }
        });
    }

    // @Nilesh@30062026## - Delete Voice Recording
    function deleteVoiceRecording(thiselement, id, cloneId = "0", questionCounter = '0', answerId = null) {
        let questionSelector = id + "_" + cloneId + "_" + questionCounter;
        let fileUrl = $(thiselement).attr("data-img-url");
        
        if (!fileUrl) {
            $("#voice_recording_temp_file_id_" + questionSelector).val("");
            $("#voice_recording_file_" + questionSelector).val("");
            let container = $("#voice_recording_preview_container_" + questionSelector);
            container.find("audio").attr("src", "");
            container.hide();
            return;
        }

        Swal.fire({
            title: 'Are you sure you want to delete this voice recording?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'No, cancel!',
            allowOutsideClick: false
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: site_url + "admin/web/formviaform/delete-media",
                    type: "POST",
                    data: {
                        'file_path': fileUrl,
                        'answer_id': answerId,
                        'column_type': 3
                    },
                    dataType: 'json',
                    beforeSend: function() {
                        $("#loading_ajax").show();
                    },
                    complete: function() {
                        $("#loading_ajax").hide();
                    },
                    success: function(res) {
                        $("#voice_recording_temp_file_id_" + questionSelector).val("");
                        $("#voice_recording_file_" + questionSelector).val("");
                        $(thiselement).removeAttr("data-img-url").removeAttr("data-img-name");
                        
                        let container = $("#voice_recording_preview_container_" + questionSelector);
                        container.find("audio").attr("src", "");
                        container.hide();
                    },
                    error: function() {
                        Swal.fire({
                            title: "Error deleting voice recording from server",
                            icon: 'error',
                            confirmButtonText: 'Ok'
                        });
                    }
                });
            }
        });
    }
    // @Nilesh@30062026## - End
</script>