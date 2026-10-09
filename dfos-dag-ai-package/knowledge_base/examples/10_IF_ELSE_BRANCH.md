# Example: if/else branch

If/else is a baseline frontend construct. Whenever the use case has two or more paths, emit a real Python `if` / `elif` / `else`. Do not flatten the branch into one linear sequence. Do not return empty `code`.

A top-level `if`/`elif`/`else` is one function block. Set `title` to a short action phrase such as "Choose the path". Nested ManEx calls stay inside that block.

When the branch depends on a form question, query `fvf_combined` with `MAX(CASE WHEN question_id = N THEN answer END)` and compare against the value from the prompt. Use the ManEx methods the prompt asked for.

One sample request: if the answer to question 23 is yes, send mail; else deactivate form 998.

Do not add empty-result fallbacks, placeholder scanners, or raise ValueError / RuntimeError.

The JSON code field must be this Python only. No markdown fences. No imports. No DAG wrapper.
If the prompt did not supply a recipient, keep `REPLACE_WITH_RECIPIENT_EMAIL` in `re_email` and list it under assumptions.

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

question_23_answer = str(audit_data.get("question_23_answer") or "").strip().lower()

if question_23_answer == "yes":
    ManEx.send_mail(
        query_result=audit_data,
        subject="DAG has been triggered",
        send_from="donotreply",
        message_type="5",
        send_for_every_next_form="2",
        re_email="REPLACE_WITH_RECIPIENT_EMAIL",
    )
else:
    ManEx.deactivate_form(
        query_result=audit_data,
        bot_user_id="1",
        form_id=998,
    )

Relevant implementations:
- source/ManEx/v5/mail_report_excel_and_data_models/frontend_email/send_mail.py
- source/ManEx/v5/dfos_php_api/deactivate_form.py
