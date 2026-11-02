# Example: email when the DAG is triggered

Business request: Send a mail whenever this DAG is triggered.

Required pattern:
1. Query `fvf_combined` with `{audit_id}`.
2. Call `ManEx_query_executor.call_runitme_data` with `rows=1`.
3. Call `ManEx.send_mail`.
4. Put the recipient from the user prompt into `re_email`.

Do not add an empty-result dictionary fallback.
Do not add REPLACE_WITH_ runtime guards or raise ValueError.

The JSON code field must be this Python only. No markdown fences. No imports. No DAG wrapper.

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

ManEx.send_mail(
    query_result=audit_data,
    subject="DAG has been triggered",
    send_from="donotreply",
    message_type="5",
    send_for_every_next_form="2",
    re_email="REPLACE_WITH_RECIPIENT_EMAIL",
)

Relevant implementation: source/ManEx/v5/mail_report_excel_and_data_models/frontend_email/send_mail.py
