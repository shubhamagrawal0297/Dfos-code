# Expected generated-code shape

The API `code` field is only the unindented Python block inserted at this compiler marker:

# ---- DFOS DEVELOPER WRITES THE CODE FROM HERE!!!!

Never include in `code`:
- markdown code fences
- from/import lines
- def main_code
- with DAG(
- connection.close()
- return "DesignX"
- empty-result fallback dictionaries
- REPLACE_WITH_ runtime checks
- raise ValueError or raise RuntimeError around mail/submit

Keep sequential steps in order: query using {audit_id}, execute with ManEx_query_executor.call_runitme_data, then ManEx calls.
Do not read the bot user, set the linked audit, or validate the linked audit. Those are general validation.
If the use case branches, emit if/else. Copy knowledge_base/examples/10_IF_ELSE_BRANCH.md.
If more than one data source is needed, emit one query and one call_runitme_data per source. Copy knowledge_base/examples/11_MULTIPLE_QUERIES.md.
Never emit for/while/comprehensions. If a loop is required and no ManEx function exists, copy knowledge_base/examples/12_NO_FOR_LOOP.md.

Correct combined example, starting at column zero:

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

Copy the style of knowledge_base/examples/09_EMAIL_THEN_SUBMIT_FORM.md.
