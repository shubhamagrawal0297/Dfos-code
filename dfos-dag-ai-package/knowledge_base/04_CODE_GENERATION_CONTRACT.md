# Generation checklist

Before returning code:

1. Find the relevant ManEx implementation in `knowledge_base/manex_docs/docs.js` and the ManEx v5 source, then verify its exact signature.
2. Confirm every referenced runtime variable exists in `01_RUNTIME_CONTEXT.md` or is created in the snippet.
3. Return only the snippet that belongs at the developer marker, plus `blocks` that isolate each top-level variable and function. Match `knowledge_base/examples/`.
4. Keep the first column unindented; nested blocks use normal four-space indentation. Never wrap `code` in markdown fences.
5. Do not include imports already supplied by the compiler.
6. Do not print secrets, entire request payloads, or personal data.
7. Do not add empty-result fallback dictionaries, REPLACE_WITH_ scanners, or raise ValueError around mail or submit_form.
8. Use the user's exact recipient email only when the user supplied it.
9. State missing identifiers as assumptions/warnings; never silently fabricate them.
10. Reference the exact source paths used to decide the implementation.
11. If/else is a baseline construct. Whenever the use case branches, emit one top-level `if`/`elif`/`else` block. Nested ManEx calls stay inside that block. Never return empty `code` or empty block `code`.
12. When more than one data source is needed, emit one query assignment and one `call_runitme_data` per source. Each is its own block.
13. Always query first, execute with `ManEx_query_executor.call_runitme_data`, then call existing ManEx functions with those variables.
14. Do not invent ManEx or Python functions. Dicts and `ManEx.json_convert` are allowed to shape data.
15. Do not emit `for`, `while`, or comprehensions. If a loop is required and no ManEx function exists, emit `# Connect with the ManEx team to develop a function for this task: <short description>` and copy `knowledge_base/examples/12_NO_FOR_LOOP.md`.
16. Do not read the bot user, set the linked audit, or validate the linked audit. Start with data fetched by `{audit_id}`.
17. For `ManEx.submit_form`, copy `question_mapping` from `knowledge_base/examples/07_SUBMIT_FORM.md`, including `destination_question_id1` through `destination_question_id4`.
18. Every `fvf_combined` audit query must use the sample in `knowledge_base/examples/07_SUBMIT_FORM.md`: the four standard columns plus `MAX(CASE WHEN question_id = ... THEN answer END) AS ...` pivots.
19. Search `knowledge_base/manex_docs/docs.js` for how each documented function works before emitting it.
20. To get emails from user ids, call `ManEx_query_executor.users_func(user_id)`. Never query `users` for email. To get emails of everyone assigned to a form, call `ManEx_query_executor.email_ids_from_form_ids(form_id)`.

Generated code is a draft. A human must review it in the editor before the existing DfOS submit/create-DAG action is enabled.

