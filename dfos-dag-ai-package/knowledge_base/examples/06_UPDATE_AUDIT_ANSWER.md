# Example: update an answer in an audit

Business request: Update one field on the current audit from a query result.

The JSON code field must be this Python only. No markdown fences. No imports. No DAG wrapper.
Do not reuse IDs from another customer. Use REPLACE_WITH_* when the prompt did not supply them.

query = f'''
SELECT
    audit_id AS audit_id,
    main_form_name AS form_name_submitted,
    date_format(ANY_VALUE(created_at), '%Y-%b-%d') AS submission_date,
    user_name AS submission_user_name,
    MAX(CASE WHEN question_id = REPLACE_WITH_SOURCE_QUESTION_ID THEN answer END) AS REPLACE_WITH_YOUR_VARIABLE,
    MAX(CASE WHEN question_id = REPLACE_WITH_SOURCE_QUESTION_ID THEN answer END) AS REPLACE_WITH_YOUR_VARIABLE,
    MAX(CASE WHEN question_id = REPLACE_WITH_SOURCE_QUESTION_ID THEN answer END) AS REPLACE_WITH_YOUR_VARIABLE
FROM `fvf_combined`
WHERE audit_id = {audit_id} AND deleted_at = 0
GROUP BY audit_id, main_form_name, user_name
'''

audit_data = ManEx_query_executor.call_runitme_data(query, rows=1)

ManEx.answer_update_in_an_audit(
    query_result=audit_data,
    form_id=REPLACE_WITH_FORM_ID,
    field_id=REPLACE_WITH_FIELD_ID
)

Relevant implementation: source/ManEx/v5/dfos_php_api/answer_update_in_an_audit.py
