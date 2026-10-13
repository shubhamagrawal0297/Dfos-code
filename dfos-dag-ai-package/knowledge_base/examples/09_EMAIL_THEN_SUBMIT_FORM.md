# Example: send mail then submit the next form

Business request: Send a mail to the user, then fill form 23 whenever the DAG is triggered.

Keep four steps only:
1. Query fvf_combined.
2. Send mail.
3. Build question JSON.
4. Submit the form.

Do not add empty-result fallbacks, placeholder scanners, or raise ValueError / RuntimeError around submit_form.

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

question_mapping = {
    "audit_id_of_the_workflow": "{['audit_id']}",
    "destination_question_id1" : "source_question_id1",
    "destination_question_id2" : "source_question_id2",
    "destination_question_id3" : "source_question_id3",
    "destination_question_id4" : "source_question_id4"
}

question_json = ManEx.json_convert(
    audit_data,
    json_mapping=question_mapping,
    number_of_submission=1,
)

ManEx.submit_form(
    query_result=audit_data,
    submission_form_id=23,
    question_json=question_json,
    bot_user_id="1",
)

Relevant implementations:
- source/ManEx/v5/mail_report_excel_and_data_models/frontend_email/send_mail.py
- source/ManEx/v5/mail_report_excel_and_data_models/excel_and_data_model/json_convert.py
- source/ManEx/v5/dfos_php_api/submit_form.py
