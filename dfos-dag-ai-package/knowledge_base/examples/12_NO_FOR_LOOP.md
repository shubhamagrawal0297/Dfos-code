# No Python for loops

ManEx task functions already iterate internally. Frontend snippets must not use `for`, `while`, or list/dict comprehensions.

Required order:

1. Assign SQL to a query variable.
2. Run it with `ManEx_query_executor.call_runitme_data`.
3. Shape variables with a dict and/or `ManEx.json_convert` if needed.
4. Pass those variables into an existing ManEx function.

If the use case needs row-by-row work and no catalog function does it, emit a comment instead of a loop:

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

# Connect with the ManEx team to develop a function for this task: apply a custom calculation to every returned row

Do not invent `def` helpers to replace the loop. Do not write `for row in audit_data`.
