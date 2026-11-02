# Example: multiple queries and executors

When the use case needs more than one *form or table* data source, emit one SQL variable and one `ManEx_query_executor.call_runitme_data` per source. Do not fold two sources into a single query. Each query and each executor result is its own block.

Do not add a SQL query to turn user ids into emails. Call `ManEx_query_executor.users_func(user_id)` instead. Do not add a SQL query to turn a form id into assignee emails. Call `ManEx_query_executor.email_ids_from_form_ids(form_id)` instead.

Use `rows=1` for a single row. Use `rows="all"` when the source is a list of rows.

One sample request: if the answer to question 23 is yes, email the users whose ids came from a pivoted question column.

Do not add empty-result fallbacks, placeholder scanners, or raise ValueError / RuntimeError.

The JSON code field must be this Python only. No markdown fences. No imports. No DAG wrapper.

query = f'''
SELECT
    audit_id AS audit_id,
    main_form_name AS form_name_submitted,
    date_format(ANY_VALUE(created_at), '%Y-%b-%d') AS submission_date,
    user_name AS submission_user_name,
    MAX(CASE WHEN question_id = 23 THEN answer END) AS question_23_answer,
    MAX(CASE WHEN question_id = REPLACE_WITH_SOURCE_QUESTION_ID THEN answer END) AS REPLACE_WITH_YOUR_VARIABLE,
    MAX(CASE WHEN question_id = REPLACE_WITH_SOURCE_QUESTION_ID THEN answer END) AS REPLACE_WITH_YOUR_VARIABLE
FROM `fvf_combined`
WHERE audit_id = {audit_id} AND deleted_at = 0
GROUP BY audit_id, main_form_name, user_name
'''

audit_data = ManEx_query_executor.call_runitme_data(query, rows=1)

recipient_emails = ManEx_query_executor.users_func(audit_data.get("REPLACE_WITH_YOUR_VARIABLE"))

question_23_answer = str(audit_data.get("question_23_answer") or "").strip().lower()

if question_23_answer == "yes":
    ManEx.send_mail(
        query_result=audit_data,
        subject="DAG has been triggered",
        send_from="donotreply",
        message_type="5",
        send_for_every_next_form="2",
        re_email=recipient_emails,
    )

Relevant implementations:
- source/ManEx/v5/database_connection_and_query_helpers/query_executor.py (`users_func`)
- source/ManEx/v5/mail_report_excel_and_data_models/frontend_email/send_mail.py
