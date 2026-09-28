# Example: multiple queries and executors

When the use case needs more than one data source, emit one SQL variable and one `ManEx_query_executor.call_runitme_data` per source. Do not fold two sources into a single query. Each query and each executor result is its own block.

Use `rows=1` for a single row. Use `rows="all"` when the source is a list of rows. Name the variables by purpose (`query` / `audit_data`, `user_list_query` / `user_list_data`, or `query_3` / `result_3`).

If a list form ID is missing from the prompt, keep `REPLACE_WITH_LIST_FORM_ID` in the second query and list it under assumptions.

One sample request: send a mail to the users from another list if the answer to question 23 is yes.

Do not add empty-result fallbacks, placeholder scanners, or raise ValueError / RuntimeError.

The JSON code field must be this Python only. No markdown fences. No imports. No DAG wrapper.

query = f'''
SELECT
    audit_id AS audit_id,
    main_form_name AS form_name_submitted,
    date_format(ANY_VALUE(created_at), '%Y-%b-%d') AS submission_date,
    user_name AS submission_user_name,
    MAX(CASE WHEN question_id = 23 THEN answer END) AS question_23_answer
FROM `fvf_combined`
WHERE audit_id = {audit_id} AND deleted_at = 0
GROUP BY audit_id, main_form_name, user_name
'''

audit_data = ManEx_query_executor.call_runitme_data(query, rows=1)

user_list_query = f'''
SELECT
    GROUP_CONCAT(DISTINCT u.email) AS recipient_emails
FROM form_via_form_main_forms AS forms
INNER JOIN users AS u
    ON FIND_IN_SET(u.user_id, forms.assigned_users)
WHERE forms.deleted_at = 0
  AND u.deleted_at = 0
  AND forms.fvf_main_form_id = REPLACE_WITH_LIST_FORM_ID
'''

user_list_data = ManEx_query_executor.call_runitme_data(user_list_query, rows=1)

question_23_answer = str(audit_data.get("question_23_answer") or "").strip().lower()

if question_23_answer == "yes":
    ManEx.send_mail(
        query_result=audit_data,
        subject="DAG has been triggered",
        send_from="donotreply",
        message_type="5",
        send_for_every_next_form="2",
        re_email=user_list_data.get("recipient_emails"),
    )

Relevant implementations:
- source/ManEx/v5/database_connection_and_query_helpers/query_executor.py
- source/ManEx/v5/mail_report_excel_and_data_models/frontend_email/send_mail.py
