# ManEx v5 callable surface

Use the source files and `knowledge_base/manex_docs/docs.js` as authority for behavior, signatures, and optional arguments. Frequently used frontend calls are:

Internal helpers such as `fetch_from_audits` are not frontend APIs. Do not emit bot-user lookup, linked-audit assignment, or linked-audit validation. Start with `call_runitme_data` on `{audit_id}`.

## Query helper

- `ManEx_query_executor.call_runitme_data(query, rows="all")`
- `ManEx_query_executor.call_save_data(query)`
- `ManEx_query_executor.email_ids_from_form_ids(form_id)`
- `ManEx_query_executor.users_func(user_id)` — turn user ids into comma-separated emails. Do not query the `users` table.
- `ManEx_query_executor.user_ids_email_from_department_id(query_result)`
- `ManEx_query_executor.fetch_user_ids(query_result, basis=None, static_value=None)`
- `ManEx_query_executor.filter_user_ids(query_result, basis=None, value=None, static_user_ids=None)`

## Data shaping on `ManEx`

- `ManEx.json_convert(query_result, json_mapping, number_of_submission=1)`

## DfOS actions on `ManEx`

- `send_mail(query_result, subject, send_from, message_type, send_for_every_next_form, re_email, cc_email=None, bcc_email=None, report_name=None, report_link=None, attachment_report_type=None, filter=None)`
- `send_mail_for_schedule(query_result, subject, send_from, message_type, today_date, attachment="no", re_email=None, cc_email=None, bcc_email=None, schedule_ids=None, link_of_form=None)`
- `submit_form(query_result, submission_form_id, question_json, bot_user_id)`
- `answer_update_in_an_audit(query_result, form_id=None, field_id=None, new_answer=None)`
- `create_schedule(query_result, bot_user_id, frequency, multiple_audit, form_id=None, static_schedule_user_ids=None, start_date=None, end_date=None, reference_audit_id=None, schedule_json=None)`
- `assign_users_to_a_form(query_result, assigning_next_form="no", form_id=None, static_user_ids="")`
- `assign_users_to_nc_form_from_master(query_result, bot_user_id, nc_assigned_method=None)`
- `activate_form(query_result, bot_user_id, form_id=None, universal_form_id=None)`
- `deactivate_form(query_result, bot_user_id, form_id=None, universal_form_id=None)`
- `enable_previous_form_resubmission(query_result, form_id, bot_user_id)`
- `process_terminate(query_result, form_id, bot_user_id)`
- `create_user_in_dfos(query_result, firstname, lastname, email, employee_id, bot_user_id, user_modules=None, user_forms=None)`
- `trigger_api_if_allowed(api_url, type="GET", payload=None, headers=None)`
- `upload_excel_to_table(query_result, table, column_mapping)`
- `user_assigned_to_approver(query_result, form_id, user_id, bot_user_id)`
- `task_to_me_card_colour(query_result, card_colour, bot_user_id)`
- `area_add_in_the_schedule_created(schedule_id, area_id, bot_user_id)`
- `machine_add_in_the_schedule_created(schedule_id, machine_id, bot_user_id)`

Also documented in `knowledge_base/manex_docs/docs.js` (search that file for signatures and parameters):

- `ManEx_query_executor.universal_filter(...)`
- `ManEx.excel_store_in_json(...)`
- `ManEx.excel_header_identifier(...)`
- `ManEx.excel_data_creation(...)`
- `ManEx.merge_json(...)`
- `ManEx.adjust_and_format_date_time(...)`
- `ManEx.app_notification(...)`
- `ManEx.schedule_assignment_notification(...)`
- `ManEx.manage_data_in_data_model(...)`
- `ManEx.crud_data_model(...)`
- `ManEx.update_data_in_data_model_via_df(...)`

Many helpers are mixed into `functions_for_manex`; consult `source/ManEx/v5/functions.py`, `knowledge_base/manex_docs/docs.js`, and each implementation rather than guessing signatures.

