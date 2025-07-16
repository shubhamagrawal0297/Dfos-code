<script>
    //@mitesh@31012025 #StoreHiddenQuestionId
    function setHiddenQuestionData(
        currentElement,
        questionType,
        id,
        uniqueSectionCount = '0',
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
        $(".ans_opt_question_id_" + id + "_" + uniqueSectionCount).val(hiddenQuestionId ? hiddenQuestionId : "");
        $(".ans_opt_question_value_" + id + "_" + uniqueSectionCount).val(hiddenQuestionVal ? hiddenQuestionVal : "");
    }

    function checkboxCheckedOptionQuestion(thisa, id, uniqueSectionCount = '0') { //@mitesh@31012025 #StoreHiddenQuestionId - Added uniqueSectionCount for proper selection
        var selectedId = ".checkboxQuestionOpQuestion_" + id + "_" + uniqueSectionCount;
        var data = $(thisa).parents('.question-ans-options').find(selectedId + ':checked').map(function() {
            return this.value;
        }).get().join(',');

        //@mitesh@31012025 #StoreHiddenQuestionId
        var ansOptQuestionIds = $(selectedId + ':checked').map(function() {
            return $(this).attr('data-ans_opt_question_id');
        }).get().join(',');

        $(thisa).parents('.question-ans-options').find(".checkboxQuestionValueOpqn_" + id + "_" + uniqueSectionCount).val(data ? data : "");

        //@mitesh@31012025 #StoreHiddenQuestionId
        $(".ans_opt_question_id_" + id + "_" + uniqueSectionCount).val(ansOptQuestionIds ? ansOptQuestionIds : "");
    }

    // @mitesh@02072025#HiddenQuestionDrillDown
    function getNextLevelHiddenQuestion(param)
    {
        if(!param)
        {
            return;
        }
    
        var nextLevelHiddenQuestionSelector = $(`.answer-div-${param.question_id}-${param.selected_option_id}-${param.clone_id}`);
        $.ajax({
            url: site_url + `admin/web/formviaform/get-hidden-question`,
            type: "POST",
            dataType: 'JSON',
            beforeSend: function() {
                $("#loading_ajax").show();
            },
            data: {
                clone_id: param.clone_id,
                section_id: param.section_id,
                question_id: param.question_id,
                selected_option_id: param.selected_option_id,
                fvf_main_ans_id: param.fvf_main_ans_id?param.fvf_main_ans_id:"",
                rel_option_id: param.rel_option_id?param.rel_option_id:"0",
                is_open_url: param.isOpenUrl?param.isOpenUrl:"0"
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
                } else {
                    nextLevelHiddenQuestionSelector.html("");
                    $("#loading_ajax").show();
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
</script>