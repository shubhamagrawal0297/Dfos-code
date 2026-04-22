<script>
    //@mitesh@31012025 #StoreHiddenQuestionId
    function setHiddenQuestionData(
        currentElement,
        questionType,
        id,
        uniqueSectionCount = '0',
        uniqueQuestionCount = '0',
        hiddenQuestionId=null,
        hiddenQuestionVal=null
    ) {
        var hiddenQuestionId = hiddenQuestionId;
        var hiddenQuestionVal = hiddenQuestionVal;

        if (questionType == 'select' || questionType == 'material') {
            hiddenQuestionId = $(currentElement).find('option:selected').attr('data-ans_opt_question_id');
            hiddenQuestionVal = $(currentElement).find('option:selected').attr('data-ans_opt_question_value');
        }

        hiddenQuestionId = hiddenQuestionId ? hiddenQuestionId : null;
        hiddenQuestionVal = hiddenQuestionVal ? hiddenQuestionVal : null;

        //@mitesh@31012025 #StoreHiddenQuestionId
        $(".ans_opt_question_id_" + id + "_" + uniqueSectionCount+ "_" + uniqueQuestionCount).val(hiddenQuestionId ? hiddenQuestionId : "");
        $(".ans_opt_question_value_" + id + "_" + uniqueSectionCount+ "_" + uniqueQuestionCount).val(hiddenQuestionVal ? hiddenQuestionVal : "");
    }

    // @mitesh@24072025#NextLevelHiddenQuestionRemark
    function hideShowHiddenRemark(type,selectedElement,remarkClass)
    {
        if(type == 'dropdown') {
            $selectedElement = $(selectedElement);
            let isMandatory = $selectedElement.find('option:selected').attr('data-is-option-remark-mandatory');//@mitesh@13092025#HiddenQuestion-IsOptionRemarkMandatory
            if ($selectedElement.find('option:selected').attr('data-is-option-remark-required') == '1') {
                $("."+remarkClass).show();
                $("."+remarkClass).find('textarea').removeAttr('disabled');
                //@mitesh@13092025#HiddenQuestion-IsOptionRemarkMandatory
                if(isMandatory == '1') {
                    $("."+remarkClass).find('textarea').attr('required', 'required');
                } else {
                    $("."+remarkClass).find('textarea').removeAttr('required');
                }
            } else {
                $("."+remarkClass).hide();
                $("."+remarkClass).find('textarea').attr('disabled', 'disabled');
            }
        }
        else if(type == 'checkbox' || type == 'radio') {
            $selectedElement = selectedElement;
            var hasRemarkRequired = false;
            var isMandatory = false;//@mitesh@13092025#HiddenQuestion-IsOptionRemarkMandatory
            selectedElement.each(function () {
                if ($(this).attr('data-is-option-remark-required') == 1) {
                    hasRemarkRequired = true;
                }
                if ($(this).attr('data-is-option-remark-mandatory') == 1) {
                    isMandatory = true;
                }
            });

            if (hasRemarkRequired) {
                $("."+remarkClass).show();
                $("."+remarkClass).find('textarea').removeAttr('disabled');
            } else {
                $("."+remarkClass).hide();
                $("."+remarkClass).find('textarea').attr('disabled', 'disabled');
            }

            if(isMandatory == '1') {
                $("."+remarkClass).find('textarea').attr('required', 'required');
            } else {
                $("."+remarkClass).find('textarea').removeAttr('required');
            }
        }
    }

    //@mitesh@24072025#NextLevelHiddenQuestionRemark
    function checkboxCheckedOptionQuestion(thisa, id, uniqueSectionCount = '0', uniqueQuestionCount = '0') { //@mitesh@31012025 #StoreHiddenQuestionId - Added uniqueSectionCount for proper selection
        var selectedId = ".checkboxQuestionOpQuestion_" + id + "_" + uniqueSectionCount + "_" + uniqueQuestionCount;
        var $checkboxes = $(thisa).parents('.question-ans-options').find(selectedId + ':checked');

        hideShowHiddenRemark('checkbox', $checkboxes, 'remark-div-' + $(thisa).attr('data-class'));//@mitesh@24072025#NextLevelHiddenQuestionRemark

        var data = $(thisa).parents('.question-ans-options').find(selectedId + ':checked').map(function() {
            return this.value;
        }).get().join(',');

        //@mitesh@31012025 #StoreHiddenQuestionId
        var ansOptQuestionIds = $(selectedId + ':checked').map(function() {
            return $(this).attr('data-ans_opt_question_id');
        }).get().join(',');

        $(thisa).parents('.question-ans-options').find(".checkboxQuestionValueOpqn_" + id + "_" + uniqueSectionCount + "_" + uniqueQuestionCount).val(data ? data : "");

        //@mitesh@31012025 #StoreHiddenQuestionId
        $(".ans_opt_question_id_" + id + "_" + uniqueSectionCount + "_" + uniqueQuestionCount).val(ansOptQuestionIds ? ansOptQuestionIds : "");
    }

    //@mitesh@24072025#NextLevelHiddenQuestionRemark
    function radioCheckedOptionQuestion(thisa, id, uniqueSectionCount = '0',uniqueQuestionCount = '0') { //@mitesh@31012025 #StoreHiddenQuestionId - Added uniqueSectionCount for proper selection
        var selectedId = ".radioQuestionOpQuestion_" + id + "_" + uniqueSectionCount + "_" + uniqueQuestionCount;
        var $radios = $(thisa).parents('.question-ans-options').find(selectedId + ':checked');

        hideShowHiddenRemark('radio', $radios, 'remark-div-' + $(thisa).attr('data-class'));
    }

    // @mitesh@02072025#HiddenQuestionDrillDown
    function getNextLevelHiddenQuestion(param)
    {
        if(!param)
        {
            return;
        }

        var nextLevelHiddenQuestionSelector = $(`.answer-div-${param.question_id}-${param.selected_option_id}-${param.clone_id}-${param.question_counter}`); //@mitesh@10092025#RepeatQuestion
        $.ajax({
            url: site_url + `admin/web/formviaform/get-hidden-question`,
            type: "POST",
            dataType: 'JSON',
            beforeSend: function() {
                $("#loading_ajax").show();
            },
            data: {
                clone_id: param.clone_id,
                question_counter: param.question_counter,//@mitesh@10092025#RepeatQuestion
                section_id: param.section_id,
                question_id: param.question_id,
                selected_option_id: param.selected_option_id,
                fvf_main_ans_id: param.fvf_main_ans_id?param.fvf_main_ans_id:"",
                rel_option_id: param.rel_option_id?param.rel_option_id:"0",
                is_open_url: param.isOpenUrl?param.isOpenUrl:"0",
                is_clone_icon: param.is_clone_icon?param.is_clone_icon:"0"//@mitesh@31072025#HiddenQuestionDrillDown
            },
            success: function(res) {
                if (res.status) {
                    nextLevelHiddenQuestionSelector.html(res.view);
                    // Initialize select2
                    nextLevelHiddenQuestionSelector.find('.DynamicSelectHidden').select2({
                        placeholder: "--- Select Value ---",
                        width: 'style'
                    });
                    bindSliderJs();
                    bindCommonFunctions(); //@mitesh@02072025#HiddenQuestionDrillDown - Bind common functions for datepicker, timepicker, etc.

                    showRemarkInCloneAndDraft(nextLevelHiddenQuestionSelector);//@mitesh@25072025#NextLevelHiddenQuestionRemark
                } else {
                    nextLevelHiddenQuestionSelector.html("");
                }
            },
            complete: function() {
               $("#loading_ajax").hide();
            },
            error: function(jqXHR, exception) {
                console.log("Error while fetching hidden question data");
                console.log(jqXHR);
                nextLevelHiddenQuestionSelector.html("");
                $("#loading_ajax").hide();
            }
        });
    }

    //@mitesh@25072025#NextLevelHiddenQuestionRemark - Show remark in clone and draft
    function showRemarkInCloneAndDraft(hiddenQuestionSelector)
    {
        $(hiddenQuestionSelector).find('input[type="radio"]:checked, input[type="checkbox"]:checked, select').each(function () {
            var $el = $(this);
            var fieldType = $el.attr('type') || this.tagName.toLowerCase();
            var nameOrId = $el.attr('name') || $el.attr('id');
            var value;

            if (fieldType === 'select') {
                value = $el.val(); // selected option value
                selectedOption = $el.find('option:selected');
                if(selectedOption.length) {
                    hideShowHiddenRemark('dropdown',$el, 'remark-div-' + $el.attr('data-class'));
                }
            } else {
                hideShowHiddenRemark('checkbox',$el, 'remark-div-' + $el.attr('data-class'));
            }

            console.log("Field:", nameOrId, "| Type:", fieldType, "| Value:", value);
        });
    }
    
    //@mitesh@02072025#HiddenQuestionDrillDown - Moved from formviaform_mainform_audit_screen.php to here as it is common for all new form and edit form
    function bindCommonFunctions() {
        //DateTimePicker
        $(document).on('focus', '.m_datetimepicker_datetime', function() {
            $(this).datetimepicker({
                todayHighlight: true,
                autoclose: true,
                format: 'yyyy-mm-dd hh:ii', //@kiran@31052024
            })
        });

        //Date Only #@mitesh@16042025#DateInput=DatePicker
        $(document).on('focus', '.m_datetimepicker_date', function() {
            var $this = $(this);

            if ($this.data('datepicker')) {
                return; // already initialized
            }

            var startDate = $this.attr('data-start-date');
            var endDate = $this.attr('data-end-date');

            $this.datepicker({
                format: 'yyyy-mm-dd',
                todayHighlight: true,
                autoclose: true,
                startDate: startDate,
                endDate: endDate
            });
        });

        //Timepicker
        $(document).on('focus', '.m_datetimepicker_time', function() {
            // @bhavesh@05022025 - Time answer type setting popup
            var isFutureTimeAllowed = $(this).data('future-time-allowed');
            console.log("isFutureTimeAllowed:", isFutureTimeAllowed);
            var timepickerOptions = {
                showMeridian: false,
                minuteStep: 1,
                todayHighlight: true,
                //secondStep: 1, //@kiran@26022026#secondsselectionhide -commented
                showSeconds: false, //@kiran@26022026#secondsselectionhide - set false
                autoclose: true
            };
            
            // Only restrict to current time when is_future_time == 0
            if(isFutureTimeAllowed == 0) {
                var now = new Date();
                var currentTime = now.getHours() + ':' + now.getMinutes() + ':' + now.getSeconds();
                timepickerOptions.maxTime = currentTime;
            }
            console.log("Timepicker Options:", timepickerOptions);
            $(this).timepicker(timepickerOptions)
            .on('show.timepicker', function() {
                setTimeout(function() {
                    $('.bootstrap-timepicker-widget input.bootstrap-timepicker-hour').attr('readonly', true);
                    $('.bootstrap-timepicker-widget input.bootstrap-timepicker-minute').attr('readonly', true);
                    //$('.bootstrap-timepicker-widget input.bootstrap-timepicker-second').attr('readonly', true); //@kiran@26022026#secondsselectionhide - commented
                }, 10);
            });

            // Add changeTime event handler to validate against future time
            if(isFutureTimeAllowed == 0) {
                $(this).on('changeTime.timepicker', function(e) {
                    var selectedTime = e.time;
                    var selectedHours = selectedTime.hours || selectedTime.hours;
                    var selectedMinutes = selectedTime.minutes || selectedTime.minutes;
                    var selectedSeconds = selectedTime.seconds || selectedTime.seconds;
                    
                    var now = new Date();
                    var currentHours = now.getHours();
                    var currentMinutes = now.getMinutes();
                    var currentSeconds = now.getSeconds();
                    
                    // Convert times to total seconds for comparison
                    var selectedTotalSeconds = (selectedHours * 3600) + (selectedMinutes * 60) + selectedSeconds;
                    var currentTotalSeconds = (currentHours * 3600) + (currentMinutes * 60) + currentSeconds;
                    
                    // If selected time is in the future
                    if(selectedTotalSeconds > currentTotalSeconds) {
                        //alert('Future time selection is not allowed!');
                        
                        // Reset to current time
                        var currentTime = currentHours.toString().padStart(2, '0') + ':' + 
                                        currentMinutes.toString().padStart(2, '0') + ':' + 
                                        currentSeconds.toString().padStart(2, '0');
                        
                        $(this).timepicker('setTime', currentTime);
                    }
                });
            }

            // End @bhavesh@05022025 - Time answer type setting popup

            /*$(this).timepicker({
                showMeridian: false,
                minuteStep: 1,
                todayHighlight: true,
                secondStep: 1, //@kiran@31052024
                showSeconds: true, //@kiran@31052024
                autoclose: true
            })
            .on('show.timepicker', function() { //@mitesh@16062025
                // Make the hour, minute, and second inputs inside the popup readonly
                setTimeout(function() {
                    $('.bootstrap-timepicker-widget input.bootstrap-timepicker-hour').attr('readonly', true);
                    $('.bootstrap-timepicker-widget input.bootstrap-timepicker-minute').attr('readonly', true);
                    $('.bootstrap-timepicker-widget input.bootstrap-timepicker-second').attr('readonly', true);
                }, 10);
            });*/
        });

        // @bhavesh@05022025 - Time answer type setting popup
        $(document).on('click', '.refreshIcon', function() {
            var questionType = $(this).data('type');//@mitesh@21042026
            var questionId = $(this).attr('rel');
            var sectionCount = $(this).data('section');
            var questionCount = $(this).data('question');
            var currentTime = new Date();
            var hours = currentTime.getHours().toString().padStart(2, '0');
            var minutes = currentTime.getMinutes().toString().padStart(2, '0');
            var seconds = currentTime.getSeconds().toString().padStart(2, '0');
            var formattedTime = hours + ':' + minutes + ':' + seconds;
            var formattedDate = currentTime.getFullYear() + '-' + (currentTime.getMonth() + 1).toString().padStart(2, '0') + '-' + currentTime.getDate().toString().padStart(2, '0');
            var formattedDateTime = formattedDate + ' ' + hours + ':' + minutes;

            var $timeInput = $('.question_' + questionId + '_' + sectionCount + '_' + questionCount);
            // Set the time to current time

            // @mitesh@21042026 - if else condition added
            if(questionType == 'time') {
                $timeInput.timepicker('setTime', formattedTime);
                // console.log("Refreshing Time for Question ID:", questionId, "Formatted Time:", formattedTime);
                // console.log("Time Input Element:", $timeInput);

                // If timepicker is initialized, update it properly
                if($timeInput.data('timepicker')) {
                    // Destroy and reinitialize with proper format
                    $timeInput.timepicker('remove');
                    
                    // Reinitialize with 24-hour format
                    $timeInput.timepicker({
                        showMeridian: false, // Force 24-hour format
                        showSeconds: false, //@kiran@26022026#secondsselectionhide - set false
                        minuteStep: 1,
                        //secondStep: 1,    //@kiran@26022026#secondsselectionhide - commented
                        autoclose: true
                    }).timepicker('setTime', formattedTime);
                }

            } else if(questionType == 'date') {
                $timeInput.val(formattedDate);
                // $timeInput.datepicker('setDate', formattedDate);
            } else if(questionType == 'datetime') {
                // $timeInput.datetimepicker('setTime', formattedDateTime);
                $timeInput.val(formattedDateTime);
                // console.log("Refreshing DateTime for Question ID:", questionId, "Formatted DateTime:", formattedDateTime);
            }
            
            // Trigger events
            $timeInput.trigger('change');
            $timeInput.trigger('changeTime');

        });
        // End @bhavesh@05022025 - Time answer type setting popup
    }
</script>