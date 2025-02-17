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
</script>