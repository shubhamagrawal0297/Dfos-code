/* ==========================================================================
   ManEx Documentation

   PART 1 — CONTENT (edit this part to change the documentation)
   PART 2 — RENDERER (builds the page from the content; rarely needs changes)

   ---------------------------------------------------------------------------
   How to edit the content
   ---------------------------------------------------------------------------
   • Text supports three small formats:
        `code`          -> inline code
        **bold**        -> bold
        [text](#id)     -> link to another topic / section by its id
   • Write apostrophes as ’ (typographic) so the single-quoted strings stay simple.

   • A SECTION (Heading 1) looks like:
        { id, title, tagline, intro: [paragraphs], blocks: [...], topics: [...] }

   • A TOPIC looks like:
        {
          id:        'send_mail',                 // used in links: #send_mail
          group:     'Users & Emails',            // optional sub-heading in the menu
          title:     'Send Mail',
          fn:        'send_mail',                 // function name (optional)
          on:        'ManEx',                     // object it is called on (optional)
          status:    'soon' | 'new',              // optional badge; 'soon' shows a Coming soon card
          summary:   'One line shown under the title',
          overview:  ['paragraph', ...],
          working:   ['step 1', 'step 2', ...],
          signature: `python code`,
          params:    [['name', 'Yes' | 'No' | 'custom text', 'description'], ...],
          paramsTitle, paramsHead,                // optional overrides
          columns:   [['column', 'Yes' | 'No', 'description'], ...],   // columns your data must have
          paramsExtra: [blocks],                  // extra tables / callouts under Parameters
          returns:   'What you get back',
          notes:     [{ type: 'tip' | 'note' | 'warning', text: '...' }],
          example:   { problem: '...', solution: `python code` },      // empty = placeholder
          preview:   { kind: 'email', types: ['1','2'], default: '1' } | { kind: 'app' }
        }

   • BLOCKS (for intros / extras):
        { type: 'para', text }
        { type: 'heading', id, text }             // headings with an id appear in the menu
        { type: 'cards', items: [{ icon, title, text, href, pill }] }
        { type: 'table', title, head: [...], rows: [[...], ...] }
        { type: 'callout', variant: 'tip' | 'note' | 'warning', title, text }
        { type: 'code', code, label }
        { type: 'steps', items: [...] }
        { type: 'list', items: [...] }
   ========================================================================== */

if (window.__MANEX_DOCS_LOADED) { /* already loaded from the other path */ }
else {
window.__MANEX_DOCS_LOADED = true;

/* __MANEX_DOCS_GIT_SYNC__
 * commit: 822d6928b615b5e28e8aa04de40c7b303c9d9cef
 * synced_at: 2026-10-19
 * (agent-only; do not bind to UI)
 */
const DOCS = {
  meta: {
    title: 'ManEx',
    subtitle: 'Documentation',
    version: 'v5',
    updated: 'October 2026',
    footer: 'ManEx · Low-code automation for DF-OS',
  },

  sections: [
    /* ------------------------------------------------------------------ INTRO */
    {
      id: 'introduction',
      title: 'Introduction',
      hero: {
        eyebrow: 'DF-OS · Low-code automation',
        heading: 'ManEx Documentation',
        text: 'This documentation provides a comprehensive guide to understanding and using ManEx—a low‑code automation layer for DF‑OS that lets developers orchestrate everything that happens after a form is submitted. With ManEx you can send emails, assign or submit next forms based on conditions, schedule forms, update answers, push data into tables from Excel, and build domain transforms (OEE, EMS, or custom ETL). If you can think of a post‑form action, ManEx is designed to do it.',
        actions: [
          { text: 'Get started', href: '#types' },
          { text: 'Browse actions', href: '#actions', ghost: true },
        ],
      },
      blocks: [
        { type: 'heading', id: 'what-you-can-do', text: 'What you can do with ManEx' },
        {
          type: 'cards',
          items: [
            { icon: '✉️', title: 'Send emails', text: 'Ready-designed mails with the submitted answers, buttons and reports.', href: '#send_mail' },
            { icon: '📱', title: 'App notifications', text: 'Pop up a message on users’ DF-OS mobile app.', href: '#app_notification' },
            { icon: '👥', title: 'Assign next forms', text: 'Decide who fills the next form, based on any condition.', href: '#assign_users_to_a_form' },
            { icon: '📝', title: 'Submit forms', text: 'Fill and submit forms automatically.', href: '#submit_form' },
            { icon: '📅', title: 'Schedule forms', text: 'Create daily, weekly or monthly schedules in one go.', href: '#create_schedule' },
            { icon: '✏️', title: 'Update answers', text: 'Change an answer in a form that was already submitted.', href: '#answer_update_in_an_audit' },
            { icon: '📊', title: 'Excel to tables', text: 'Push an uploaded Excel straight into a data table.', href: '#upload_excel_to_table' },
            { icon: '⚙️', title: 'Domain transforms', text: 'OEE, EMS or your own data transforms.', href: '#process_tool_die_preventive_maintenaince' },
          ],
        },

        { type: 'heading', id: 'words', text: 'Words you’ll see often' },
        {
          type: 'table',
          head: ['Word', 'Meaning'],
          rows: [
            ['Submission / audit', 'One filled-in form. Its id is the **audit id**.'],
            ['Workflow', 'A chain of forms that belong together (for example: Report → Review → Closure).'],
            ['Next form', 'The form that comes after the current one in a workflow.'],
            ['`query_result`', 'The rows you fetched with a [query](#call_runitme_data). Most functions take these rows as their first input.'],
            ['Column name', 'The name you give a value in your query with `AS` (for example `AS audit_id`). Functions recognise their inputs by these names.'],
            ['`bot_user_id`', 'The DF-OS user that ManEx acts as. This user is shown as the one who did the action.'],
            ['Data table', 'A custom table in your DF-OS site where you can store your own data (also called a data model).'],
          ],
        },

        { type: 'heading', id: 'how-to-read', text: 'How each topic is organised' },
        {
          type: 'cards',
          items: [
            { icon: '🧭', title: 'Overview', text: 'What it is and when to use it.' },
            { icon: '⚙️', title: 'Working', text: 'What happens, step by step.' },
            { icon: '⌨️', title: 'Signature', text: 'How to write it in your code.' },
            { icon: '🧾', title: 'Parameters', text: 'What each input means, and what you get back.' },
            { icon: '💡', title: 'Example', text: 'A real problem and its solution.' },
          ],
        },
      ],
    },

    /* ------------------------------------------------------------------ TYPES */
    {
      id: 'types',
      title: 'Types of ManEx Code',
      tagline: 'Choose when your code should run.',
      intro: [],
      blocks: [
        {
          type: 'cards',
          items: [
            { icon: '🔁', title: 'Process', text: 'For forms and workflows. Runs when a form is submitted or edited, or automatically at a frequency you choose.', href: '#on_submission' },
            { icon: '📡', title: 'IOT', text: 'For machine and sensor data.', href: '#iot' },
          ],
        },
      ],
      topics: [
        {
          id: 'on_submission',
          group: 'Process',
          title: 'On-Submission',
          summary: 'Runs automatically every time a form is submitted or edited.',
          overview: [
            'On-Submission code is linked to a form. Whenever someone **submits** that form — or **edits** an earlier submission — your code starts by itself.',
            'Use it for anything that should happen right after a form is filled: send a mail, assign the next form, submit another form, update an answer, push data into a table, and so on.',
          ],
          working: [
            'A user submits (or edits) the form in the DF-OS web or mobile app.',
            'ManEx starts your code and gives it the details of that submission: which form it was (`form_id`) and which submission it was (`audit_id`).',
            'Your code fetches any extra data it needs with a [query](#call_runitme_data).',
            'Your code then does whatever you want — send mails, assign users, create schedules, and so on.',
            'Everything your code prints is saved in the run log, so you can check what happened for every submission.',
          ],
          signature: `query = f'''SELECT
    src.audit_id AS audit_id,
    COALESCE(src.linked_mainaudit_id, src.linked_mainaudit_id, src.audit_id) AS linked_mainaudit_id,
    MAX(CASE WHEN src.question_id = 382194 THEN src.answer END) AS selected_user_id,
    MAX(CASE WHEN src.question_id = 382194 THEN src.answer END) AS users_which_needs_to_be_assigned,
    (
        SELECT COUNT(DISTINCT prior.audit_id)
        FROM \`fvf_combined\` AS prior
        WHERE prior.deleted_at = 0
          AND COALESCE(prior.linked_mainaudit_id, prior.linked_mainaudit_id, prior.audit_id) =
              COALESCE(src.linked_mainaudit_id, src.linked_mainaudit_id, src.audit_id)
    ) AS linked_submission_count
FROM \`fvf_combined\` AS src
WHERE src.audit_id = {audit_id}
  AND src.deleted_at = 0
GROUP BY
    src.audit_id,
    COALESCE(src.linked_main_audit_id, src.linked_mainaudit_id, src.audit_id)
'''

audit_data = ManEx_query_executor.call_runitme_data(query, rows=1)`,
          paramsTitle: 'Ready-to-use values',
          paramsHead: ['Name', 'What it is'],
          params: [
            ['audit_id', 'The id of the submission that started the code.'],
            ['form_id', 'The id of the form that was submitted.'],
            ['nc_id', 'The id of the non-conformance (NC), if the code was started from one. Otherwise `0`.'],
            ['url', 'The web address of your DF-OS site.'],
            ['dag_id', 'Airflow DAG id of this run. Passed into ManEx (v5) and stored as `ManEx.dag_id`.'],
            ['dag_run_id', 'Airflow DAG run id of this run. Passed into ManEx (v5) and stored as `ManEx.dag_run_id`.'],
            ['ManEx_query_executor', 'Fetch data. Example: `ManEx_query_executor.call_runitme_data(...)`'],
            ['ManEx', 'Helpers, notifications and actions. Example: `ManEx.send_mail(...)`. Built as `functions_for_manex(connection, url, next_forms_dict, dag_id, dag_run_id)`.'],
          ],
          notes: [
            { type: 'tip', text: 'Editing a submission runs the code again for that same submission. Make sure that running twice is not a problem — for example, that the same mail is not a surprise when it arrives twice.' },
            { type: 'note', text: 'On v5, the compiler passes `dag_id` and `dag_run_id` into ManEx so outbound mail can stamp `X-DFOS-Dag-Id` and `X-DFOS-Dag-Run-Id` (see [Send Raw HTML Mail](#dfos_mail_send_functions)).' },
          ],
        },
        {
          id: 'auto_run',
          group: 'Process',
          title: 'Process Schedule',
          status: 'new',
          summary: 'Runs on its own at a frequency you choose — every minute, every hour, every morning…',
          overview: [
            'Process Schedule code is not linked to a form submission. It runs on a timer that you set (Airflow cron), for example every minute or every day at 6 AM.',
            'The v5 compiler (`basic_compiler_process_schedule_v5_1`) builds ManEx with `connection`, `url`, `dag_id` and `dag_run_id` — the same pattern as On-Submission and IOT.',
            'Use it for regular jobs: module submission summary mails ([Send Schedule Summary Mail](#send_mail_for_schedule)), reminders, closing overdue tasks, or bringing in data from another system.',
          ],
          working: [
            'Write queries and helpers as usual (`ManEx_query_executor`, `ManEx.merge_json`, …).',
            'Send tabular summaries with [Send Schedule Summary Mail](#send_mail_for_schedule) (message type `"8"`), which goes out through [Send Raw HTML Mail](#dfos_mail_send_functions).',
          ],
          notes: [
            { type: 'tip', text: 'A common pattern: query 7-day and 30-day counts → [Combine Data](#merge_json) with `sort` → [Send Schedule Summary Mail](#send_mail_for_schedule).' },
          ],
        },
        {
          id: 'iot',
          group: 'IOT',
          title: 'IOT',
          status: 'new',
          summary: 'Scheduled jobs for machine and sensor data — not tied to a form submission.',
          overview: [
            'IOT ManEx code runs on a schedule against machine / PLC data (through the IoT database connection), not against a form submission.',
            'Use it for jobs such as rolling OEE production into a preventive tool-die table, or alerting when a machine stops sending data.',
          ],
          working: [
            'The compiler still builds a ManEx object with `connection`, `url`, `next_forms_dict`, plus `dag_id` and `dag_run_id` on v5.',
            'Your code calls an IoT method on ManEx — for example [Machine Offline Alert](#no_data_alert) or [Tool-Die Preventive Maintenance](#process_tool_die_preventive_maintenaince).',
            'Reads and writes for machine data go through the IoT connection for your tenant URL.',
          ],
          notes: [
            { type: 'tip', text: 'Offline alerts: [Machine Offline Alert](#no_data_alert). Shot counts: [Tool-Die Preventive Maintenance](#process_tool_die_preventive_maintenaince).' },
          ],
        },
      ],
    },

    /* ------------------------------------------------------------------ QUERY */
    {
      id: 'query',
      title: 'Query',
      tagline: 'Fetch data — read only, nothing is changed.',
      intro: [
        'Use a query whenever you need information from DF-OS — the answers of a submission, a list of users, open schedules and so on.',
        'A query **only reads**. It never changes data and never notifies anyone, so it is always safe to run.',
      ],
      topics: [
        {
          id: 'call_runitme_data',
          title: 'Run a Query',
          fn: 'call_runitme_data',
          on: 'ManEx_query_executor',
          summary: 'Runs your SQL query and gives you back the rows.',
          overview: [
            'This is the starting point of almost every ManEx code. You write a normal SQL `SELECT` query, and ManEx gives you the result as a list of rows that you can use right away or pass to other ManEx functions.',
            'The data is always fresh: a form submitted a moment ago is already included.',
          ],
          working: [
            'Write your query as text. To put a value such as the current submission id into it, use an f-string: `f"... WHERE id = {audit_id}"`.',
            'Give each column a clear name with `AS` (for example `AS audit_id`). Many ManEx functions look for columns with specific names — this is how you provide them.',
            'Choose how many rows you want with `rows`: all of them, only the first one, or the first few.',
            'You get the rows back. Each row is like a small card: column names on the left, values on the right.',
            'If the query has a mistake, your code does **not** stop. You get back `[{"error": "..."}]` with the reason, so you can check for it.',
          ],
          signature: `query = f'''

'''

ManEx_query_executor.call_runitme_data(query, rows="all")`,
          params: [
            ['query', 'Yes', 'Your SQL query, as text.'],
            ['rows', 'No', '`"all"` (default) — every row, as a list. `1` — only the first row, on its own (not in a list). Any other number, e.g. `5` — the first 5 rows.'],
          ],
          returns: 'A list of rows, for example `[{"audit_id": 5012, "machine": "CNC-04"}]`. With `rows=1` you get just the row: `{"audit_id": 5012, "machine": "CNC-04"}`.',
          notes: [
            { type: 'note', text: 'The name is spelled `call_runitme_data` (with “runitme”). Type it exactly like that.' },
            { type: 'warning', text: 'With `rows=1`, make sure the query finds at least one row — otherwise you get the error result instead of a row.' },
          ],
        },
      ],
    },

    /* ------------------------------------------------------------------ HELPERS */
    {
      id: 'helpers',
      title: 'Helpers',
      tagline: 'Ready-made lookups. They find things for you — they never change anything.',
      intro: [
        'Helpers save you from writing long queries for common questions like “who is assigned to this form?” or “what are the emails of these users?”. They also read uploaded Excel files and shape your data before you use it in an action.',
        'Like queries, helpers only **read** — nothing in DF-OS is changed and nobody is notified.',
      ],
      topics: [
        /* ---- Users & Emails */
        {
          id: 'email_ids_from_form_ids',
          group: 'Users & Emails',
          title: 'Emails of Form Users',
          fn: 'email_ids_from_form_ids',
          on: 'ManEx_query_executor',
          summary: 'Gives you the email addresses of everyone assigned to a form.',
          overview: ['Perfect for building the recipient list of a mail: “send this to everyone who works on form X”.'],
          working: [
            'You pass the form id.',
            'ManEx finds everyone assigned to that form. Deleted users are left out.',
            'You get one text with all their emails, separated by commas — ready to use as `re_email` in [Send Mail](#send_mail).',
          ],
          signature: `ManEx_query_executor.email_ids_from_form_ids(form_id)`,
          params: [['form_id', 'Yes', 'The form id, for example `24386` or `"24386"`.']],
          returns: '`"ravi@company.com,neha@company.com"`',
        },
        {
          id: 'users_func',
          group: 'Users & Emails',
          title: 'Emails of Users',
          fn: 'users_func',
          on: 'ManEx_query_executor',
          summary: 'Turns user ids into email addresses.',
          overview: ['Use it when you already know **who** (their user ids) and need their emails.'],
          working: [
            'Pass the user ids in almost any shape — one id, a comma-separated text, a list, or rows from a query or another helper.',
            'Repeated ids are counted once, and deleted users are skipped.',
            'You get their emails joined by commas.',
          ],
          signature: `ManEx_query_executor.users_func(user_id)`,
          params: [['user_id', 'Yes', '`101`, `"101,102"`, `[101, 102]`, a row with a `user_id`, `user_ids` or `filter_user_ids` column, or a list of such rows (for example the result of [Users of an Area](#fetch_user_ids)).']],
          returns: '`"ravi@company.com, neha@company.com"`. If no valid id was given you get `{}`.',
        },
        {
          id: 'user_ids_email_from_department_id',
          group: 'Users & Emails',
          title: 'Users & Emails of an Area',
          fn: 'user_ids_email_from_department_id',
          on: 'ManEx_query_executor',
          summary: 'Finds everyone in one or more areas / departments, with their names and emails.',
          overview: ['Handy when a mail should go to “everyone in the area where the problem happened”.'],
          working: [
            'Fetch the area id(s) with a query and name that column `email_from_area_id` (or `email_from_department_id`).',
            'Pass those rows to this helper.',
            'ManEx finds every active user of those areas.',
            'You get two things back: the users with their names and emails, and one ready-to-use email text.',
          ],
          signature: `users, emails = ManEx_query_executor.user_ids_email_from_department_id(query_result)`,
          params: [['query_result', 'Yes', 'The rows from your query.']],
          columns: [['email_from_area_id  or  email_from_department_id', 'Yes', 'Area / department id(s). A list like `"5,7"` is fine.']],
          returns: 'Two values. `users` looks like `{101: {"user_name": "Ravi Kumar", "email": "ravi@company.com"}}` and `emails` looks like `"ravi@company.com, neha@company.com"`. If nobody is found: `{}` and `""`.',
        },
        {
          id: 'fetch_user_ids',
          group: 'Users & Emails',
          title: 'Users of an Area',
          fn: 'fetch_user_ids',
          on: 'ManEx_query_executor',
          summary: 'Gives you the user ids of everyone in one or more areas / departments.',
          overview: ['Use it to find people by **where they work**, then pass them to an action — for example assign them to the next form.'],
          working: [
            'Tell ManEx which areas to look in: from your query rows (column `user_from_area`), as fixed ids (`static_value`), or both.',
            'ManEx collects everyone in those areas — each person only once.',
            'You get a list of user ids, which you can pass straight to [Approvers Only](#filter_user_ids), [Emails of Users](#users_func) or an action.',
          ],
          signature: `ManEx_query_executor.fetch_user_ids(query_result, basis="area", static_value=None)`,
          params: [
            ['query_result', 'Yes', 'Rows containing the area column. Use `[]` if you only use `static_value`.'],
            ['basis', 'Yes', '`"area"` or `"department"` — both mean the same.'],
            ['static_value', 'No', 'Extra area ids: `12`, `"12,14"` or `[12, 14]`.'],
          ],
          columns: [['user_from_area  or  user_from_department', 'No', 'Area / department id(s).']],
          returns: '`[{"user_id": 101}, {"user_id": 102}]`',
          notes: [{ type: 'warning', text: 'If no area id is found at all, the code stops with an error.' }],
        },
        {
          id: 'filter_user_ids',
          group: 'Users & Emails',
          title: 'Approvers Only',
          fn: 'filter_user_ids',
          on: 'ManEx_query_executor',
          summary: 'From a list of users, keeps only the approvers.',
          overview: ['Use it before [Set Approvers](#user_assigned_to_approver) so only people who are allowed to approve are picked.'],
          working: [
            'Pass a list of users — for example the result of [Users of an Area](#fetch_user_ids).',
            'Optionally add more ids with `static_user_ids`.',
            'ManEx keeps only the users whose user type is **Approver**.',
            'You get the approvers back as a list.',
          ],
          signature: `ManEx_query_executor.filter_user_ids(query_result, basis="user_role", value="approver", static_user_ids=None)`,
          params: [
            ['query_result', 'Yes', 'Rows with a `user_id` (or `filter_user_ids`) column, or a plain list like `[101, 102]`.'],
            ['basis', 'Yes', '`"user_role"`'],
            ['value', 'Yes', '`"approver"` (the only role available today).'],
            ['static_user_ids', 'No', 'More ids to check: `"101,102"` or a list.'],
          ],
          returns: '`[{"user_id": 101}]` — an empty list `[]` if nobody matched.',
        },

        /* ---- Lookup */
        {
          id: 'universal_filter',
          group: 'Forms & Users Lookup',
          title: 'Universal Lookup',
          fn: 'universal_filter',
          on: 'ManEx',
          summary: 'Look up forms or users by id and get back exactly the details you ask for.',
          overview: [
            'Give it a list of ids — for example a column from an uploaded Excel — and tell it what you want to know about each one, such as the users assigned to each form. It works like a VLOOKUP against DF-OS.',
            'You can match on more than one thing at once, for example universal form id **and** module id.',
          ],
          working: [
            'Say what kind of ids you have with `filter_type`.',
            'Pass the ids with `match_value` — one id, a list, or a column of your data.',
            'List the details you want back with `return_value`.',
            'You get one row per match. An id that is not found still appears in the result with empty values, so nothing silently disappears.',
          ],
          signature: `ManEx.universal_filter(filter_type, match_value, source_data=None, return_value=None)`,
          params: [
            ['filter_type', 'Yes', '`"form_id"`, `"universal_form_id"`, `"module_id"`, `"company_id"` or `"user_id"`. Combine form filters with a comma: `"universal_form_id, module_id"`.'],
            ['match_value', 'Yes', 'The ids to look up: `1231`, `"122,1332"`, a list, or a column like `rows["Form ID"]`. With two filters, give a list with one entry per filter.'],
            ['source_data', 'No', 'The rows your `match_value` column comes from.'],
            ['return_value', 'No', 'The details you want back (see the table below).'],
          ],
          paramsExtra: [
            {
              type: 'table',
              title: 'Details you can ask for',
              head: ['Looking up', 'You can ask for'],
              rows: [
                ['Forms', '`form_id`, `universal_form_id`, `assigned_user` (users assigned to the form), `wokrflow_status` (spelled exactly like this)'],
                ['Users', '`user_name` (first + last name), `first_name`, `last_name`, `email`'],
              ],
            },
          ],
          returns: 'One row per match, e.g. `[{"form_id": 24386, "assigned_user": "9684,10621"}]`.',
          notes: [{ type: 'note', text: 'When you combine filters, they must all be about forms. Forms and users can’t be mixed in one lookup.' }],
        },

        /* ---- Excel & Data */
        {
          id: 'excel_store_in_json',
          group: 'Excel & Data',
          title: 'Read an Uploaded Excel',
          fn: 'excel_store_in_json',
          on: 'ManEx',
          summary: 'Reads the Excel / CSV file uploaded in a form and gives you its rows.',
          overview: ['The first step whenever a user uploads a sheet in a form and you want to use what is inside.'],
          working: [
            'Fetch the uploaded file of the submission with a query, and name that column `excel_path`.',
            'Pass it to this helper. `.xlsx`, `.xls` and `.csv` files all work.',
            'Optionally rename the Excel headers with `mapping`.',
            'You get one row per line of the Excel. You can also pick out a whole column: `rows["Form ID"]` gives every value of that column.',
          ],
          signature: `ManEx.excel_store_in_json(path, mapping=None, type=None, audit_data=None)`,
          params: [
            ['path', 'Yes', 'The `excel_path` value from your query.'],
            ['mapping', 'No', 'Rename headers: `{"Excel Header": "new name"}`. Without it, the Excel headers are kept.'],
            ['type', 'No', 'Leave empty to get rows. `"df"` gives a table (pandas DataFrame) for advanced use.'],
            ['audit_data', 'No', 'The submission row. Its id is added to every Excel row as `reference_audit_id`, so you always know where the data came from.'],
          ],
          returns: 'The Excel rows, e.g. `[{"Form ID": 24386, "End Date": "2026-12-31", "reference_audit_id": 5012}, ...]`.',
          notes: [{ type: 'note', text: 'The first row of the Excel must be the header row.' }],
        },
        {
          id: 'excel_header_identifier',
          group: 'Excel & Data',
          title: 'Read Excel with Date Columns',
          fn: 'excel_header_identifier',
          on: 'ManEx',
          summary: 'Reads the uploaded Excel, renames headers, and turns date headers into simple names like day_1, day_2.',
          overview: ['Made for plans that have **one column per day** (01-08-2025, 02-08-2025, …). The date headers become clean names you can store in a table.'],
          working: [
            'Your query row must contain `audit_id` and `excel_path`.',
            'List the normal renames, like `"Part No": "part_no"`.',
            'Add a date rule to say how date headers should be renamed (see the note below). Without a rule, date headers become `day_DD`.',
            'You get the Excel as a table with the new headers. Columns you didn’t mention stay as they are.',
          ],
          signature: `ManEx.excel_header_identifier(query_result, column_mapping)`,
          params: [
            ['query_result', 'Yes', 'The submission row (or rows — the first one is used).'],
            ['column_mapping', 'Yes', '`{"Excel Header": "new_name"}` plus an optional date rule, e.g. `{"{date_format[dd-mm-yyyy]->fetch[1&&2]}": "day_{fetch[1&&2]}"}`.'],
          ],
          columns: [
            ['audit_id', 'Yes', 'The submission the Excel was uploaded in.'],
            ['excel_path', 'Yes', 'The uploaded file.'],
          ],
          returns: 'A table (pandas DataFrame) with the renamed headers. A header like `05-08-2025` becomes `day_5`.',
          notes: [
            { type: 'tip', text: '`fetch[1&&2]` takes characters 1 to 2 of the date written as dd-mm-yyyy — the day. `fetch[4&&5]` would take the month. Leading zeros are removed.' },
            { type: 'warning', text: 'If two headers end up with the same new name, the code stops with an error.' },
          ],
        },
        {
          id: 'excel_data_creation',
          group: 'Excel & Data',
          title: 'Pick Columns from Excel',
          fn: 'excel_data_creation',
          on: 'ManEx',
          summary: 'Reads the uploaded Excel and keeps only the columns you list, under new names.',
          overview: ['Works even when the Excel has the **same header twice** (for example two columns called “Qty”) — they are picked from left to right.'],
          working: [
            'Your query row must contain `audit_id` and `excel_path`.',
            'List the columns you want as `{"new_name": "Excel Header"}`. To pick the 2nd column with the same header, simply list that header again.',
            'You get a table with exactly those columns, in that order, plus `reference_audit_id`.',
          ],
          signature: `ManEx.excel_data_creation(query_result, operation="excel", headers_creation={...})`,
          params: [
            ['query_result', 'Yes', 'The submission row (or rows — the first one is used).'],
            ['operation', 'Yes', '`"excel"`'],
            ['headers_creation', 'Yes', '`{"new_name": "Excel Header"}`.'],
          ],
          columns: [
            ['audit_id', 'Yes', 'The submission the Excel was uploaded in.'],
            ['excel_path', 'Yes', 'The uploaded file.'],
          ],
          returns: 'A table (pandas DataFrame) with only the listed columns.',
        },
        {
          id: 'merge_json',
          group: 'Excel & Data',
          title: 'Combine Data',
          fn: 'merge_json',
          on: 'ManEx',
          summary: 'Joins two or more lists of rows on a common value — like VLOOKUP in a spreadsheet.',
          overview: ['Typically used to combine Excel rows with details from [Universal Lookup](#universal_filter) or a query, so each row has everything an action needs.'],
          working: [
            'Pass the lists to combine. The **first** list is the base.',
            'Tell ManEx which column links them in each list, e.g. `["Form ID", "form_id"]`.',
            'Rows with the same value are joined. `101`, `101.0` and `"101"` count as the same value.',
            'If a column exists in several lists, the first non-empty value is kept.',
            'Optionally sort the merged rows with `sort` — a column name (ascending) or a list of `[column, "asc"|"desc"]` pairs.',
          ],
          signature: `ManEx.merge_json(jsons, keys, how="left", sort=None)`,
          params: [
            ['jsons', 'Yes', 'A list of row lists, e.g. `[excel_rows, forms]`.'],
            ['keys', 'Yes', 'One linking column per list, e.g. `["Form ID", "form_id"]`. Or one name if all lists use the same.'],
            ['how', 'No', '`"left"` (default) keeps every base row. `"inner"` keeps only rows found in all lists.'],
            ['sort', 'No', '`None` (default) keeps merge order. A string sorts that column ascending. Or e.g. `[["total_cnt", "asc"], ["module_name", "desc"]]` for multi-column sort. Directions: `"asc"` / `"inc"`, `"desc"` / `"dec"`.'],
          ],
          returns: 'The combined (and optionally sorted) rows. You can pick a whole column too: `merged["assigned_user"]`.',
          notes: [
            { type: 'tip', text: 'Example after combining period summaries: `ManEx.merge_json([rows_30d, rows_7d], keys="merge_key", how="left", sort="total_cnt")`.' },
          ],
          example: {
            problem: 'Join 30-day and 7-day module counts, then sort by total submissions.',
            solution: `final_summary = ManEx.merge_json(
    jsons=[summary_for_30_days, summary_for_7_days],
    keys="merge_key",
    how="left",
    sort="total_cnt",
)`,
          },
        },
        {
          id: 'json_convert',
          group: 'Excel & Data',
          title: 'Build Answers for Submit Form',
          fn: 'json_convert',
          on: 'ManEx',
          summary: 'Turns your rows into the answers list that Submit Form needs.',
          overview: ['Instead of building the answers by hand, describe once which value goes into which question, and ManEx builds it for every row.'],
          working: [
            'Write a mapping: each key is a question (field id), each value is either a fixed answer or a column of your row written as `"{[\'column\']}"`.',
            'ManEx creates one set of answers per row.',
            'Pass the result to [Submit Form](#submit_form) as `question_json`.',
          ],
          signature: `ManEx.json_convert(query_result, json_mapping, number_of_submission=1)`,
          params: [
            ['query_result', 'Yes', 'The rows (or one row).'],
            ['json_mapping', 'Yes', '`{"881234": "{[\'machine_name\']}", "881235": "Auto generated"}`'],
            ['number_of_submission', 'No', 'Repeat each row this many times (default `1`).'],
          ],
          returns: 'A list of answer sets, ready for `question_json`.',
        },
        {
          id: 'adjust_and_format_date_time',
          group: 'Excel & Data',
          title: 'Dates Made Easy',
          fn: 'adjust_and_format_date_time',
          on: 'ManEx',
          summary: 'Moves a date forwards or backwards and writes it in the format you need.',
          overview: ['Use it for “7 days from today”, “last month”, or simply to show a date nicely in a mail.'],
          working: [
            'Start from `"today"` / `"now"` or any date, like `"2026-10-03"` or `"03/10/2026 14:00"`.',
            'Add or subtract time with the `offset_` options (use negative numbers to go back).',
            'Choose how it should be written with `output_format`.',
          ],
          signature: `ManEx.adjust_and_format_date_time(date_input="today", offset_year=0, offset_month=0, offset_day=0,
                                  offset_hour=0, offset_min=0, offset_sec=0,
                                  output_type="string", output_format="ymd_hms")`,
          params: [
            ['date_input', 'No', '`"today"`, `"now"`, a date, or a text date.'],
            ['offset_year … offset_sec', 'No', 'How much to add. `offset_day=-1` is yesterday. Moving by months keeps the date inside the month (31 Jan + 1 month = 28/29 Feb).'],
            ['output_type', 'No', '`"string"` (default) for text, or `"datetime"` for a date value.'],
            ['output_format', 'No', 'One of the formats below.'],
          ],
          paramsExtra: [
            {
              type: 'table',
              title: 'Formats (for 6 October 2026, 2:30 PM)',
              head: ['Format', 'Result'],
              rows: [
                ['`ymd_hms`', '2026-10-06 14:30:00'],
                ['`ymd_hm`', '2026-10-06 14:30'],
                ['`ymd`', '2026-10-06'],
                ['`iso`', '2026-10-06T14:30:00'],
                ['`dmy_hms` / `dmy_hm` / `dmy`', '06-10-2026 14:30:00 / 06-10-2026 14:30 / 06-10-2026'],
                ['`dmy_slash_hms` / `dmy_slash_hm` / `dmy_slash`', '06/10/2026 14:30:00 / 06/10/2026 14:30 / 06/10/2026'],
                ['`ymd_words` / `ymd_words_hms`', '2026 October 06 / 2026 October 06 14:30:00'],
                ['`dmy_words` / `dmy_words_hms`', '06 October 2026 / 06 October 2026 14:30:00'],
                ['`dow_dmy` / `dow_dmy_hms`', 'Tuesday, 06-10-2026 / Tuesday, 06-10-2026 14:30:00'],
                ['`hms` / `hm`', '14:30:00 / 14:30'],
              ],
            },
          ],
          returns: 'The date as text (or as a date value with `output_type="datetime"`).',
        },
      ],
    },

    /* ------------------------------------------------------------------ NOTIFICATIONS */
    {
      id: 'notifications',
      title: 'Notifications',
      tagline: 'Tell people what happened — by email or on their phone.',
      intro: ['Notifications keep people informed. Each one comes with a live preview so you know exactly what the receiver will see.'],
      topics: [
        {
          id: 'send_mail',
          title: 'Send Mail',
          fn: 'send_mail',
          on: 'ManEx',
          summary: 'Sends a neat, ready-designed email built from your data — optionally with a report attached.',
          overview: [
            'You don’t write any HTML. Pick one of the ready-made **mail designs** (message types), give ManEx the data, and it sends a professional, DF-OS branded email.',
            'You can also attach a report from X-Report as PDF, Excel or CSV.',
          ],
          working: [
            'Fetch the data for the mail with a [query](#call_runitme_data), naming the columns the chosen design needs (see the table below).',
            'Every column you name `question_<something>` becomes a line in the mail — `question_Machine Name` shows as **Machine Name**.',
            'Pick the design with `message_type` and the sender with `send_from`.',
            'Choose who gets it: `re_email` (To), and optionally `cc_email` and `bcc_email`.',
            'ManEx builds the mail and sends it. Use the preview to see how each design looks.',
          ],
          signature: `ManEx.send_mail(query_result, subject, send_from, message_type, send_for_every_next_form, re_email,
                cc_email=None, bcc_email=None,
                report_name=None, report_link=None, attachment_report_type=None, filter=None)`,
          params: [
            ['query_result', 'Yes', 'The rows that fill the mail. Needed columns depend on the design.'],
            ['subject', 'Yes', 'Subject line of the mail.'],
            ['send_from', 'Yes', 'Sender mailbox: `"donotreply"`, `"donotreply1"`, `"donotreply2"` or `"donotreply3"`.'],
            ['message_type', 'Yes', 'Mail design: `"1"` to `"5"` (see the table below).'],
            ['send_for_every_next_form', 'Yes', '`1` — send one mail for **each next form** of the workflow (needed for type 1). `2` — send **one** mail (needed for type 3, fine for 2, 4 and 5).'],
            ['re_email', 'Yes', 'To addresses, comma-separated: `"a@company.com,b@company.com"`.'],
            ['cc_email', 'No', 'CC addresses, comma-separated.'],
            ['bcc_email', 'No', 'BCC addresses, comma-separated.'],
            ['report_name', 'No', 'File name of the attached report (without extension).'],
            ['report_link', 'No', 'Link of the X-Report report to attach.'],
            ['attachment_report_type', 'No', '`"Pdf"`, `"xlsx"` or `"csv"`.'],
            ['filter', 'No', 'Report filters, e.g. `{"AuditId": audit_id}`.'],
          ],
          paramsExtra: [
            {
              type: 'table',
              title: 'Mail designs (message_type)',
              head: ['Type', 'What the mail shows', 'Columns your query needs'],
              rows: [
                ['`"1"`', 'Submission details + **Take Action** button that opens the next form', '`form_name_submitted`, `submission_date`, `submission_user_name`, `module_id_of_the_next_form`, `linked_main_audit_id`, `question_…`'],
                ['`"2"`', 'Submission details + a report attached', '`form_name_submitted`, `submission_date`, `submission_user_name`, `question_…`'],
                ['`"3"`', 'Submission details + **Take Action** button that opens the approval screen', '`form_name_submitted`, `submission_date`, `submission_user_name`, `module_id_of_the_workflow`, `audit_id`, `question_…`'],
                ['`"4"`', 'Welcome mail for a new user — login details, app links and a welcome video', '`first_name`, `last_name`, `email`'],
                ['`"5"`', 'Submission details only', '`form_name_submitted`, `submission_date`, `submission_user_name`, `linked_main_audit_id`, `question_…`'],
              ],
            },
          ],
          returns: 'Nothing you need to use. If something goes wrong, the reason is shown in the run log.',
          notes: [
            { type: 'note', text: 'With `send_for_every_next_form=1`, one mail is sent per next form. If the submission has no next forms, no mail is sent.' },
            { type: 'tip', text: 'For PDF attachments write `"Pdf"` with a capital P.' },
          ],
          preview: { kind: 'email', types: ['1', '2', '3', '4', '5'], default: '1' },
        },
        {
          id: 'dfos_mail_send_functions',
          title: 'Send Raw HTML Mail',
          fn: 'send_mail',
          on: 'dfos_mail_send_functions',
          status: 'new',
          summary: 'Sends HTML you already built over Office 365 SMTP — separate from ManEx.send_mail templates.',
          overview: [
            'This is a **standalone** Airflow mail helper. It does **not** replace [Send Mail](#send_mail). Use ManEx.send_mail when you want the ready-made DF-OS designs (types 1–6). Types 7–8 are built as HTML then sent through this helper ([Machine Offline Alert](#no_data_alert), [Send Schedule Summary Mail](#send_mail_for_schedule)).',
            'Use `dfos_mail_send_functions` when your DAG already has the HTML body and only needs to send it, stamping the Airflow DAG id and run id on the message.',
          ],
          working: [
            'Build ManEx as usual so you have `connection`, `url`, `dag_id` and `dag_run_id` from the compiler.',
            'Create the mailer: `dfos_mail_send_functions(connection, url, dag_run_id, dag_id)`.',
            'Call `send_mail` with your HTML `message`, `subject`, To (`re_email`), and optional CC / BCC.',
            'Pick the sender with `sender_key` and `tag_number` — these map to keys in `/var/ManEx/email_credentials.env` (for example `dnr` + `0` → `dnr_tag_0` / `dnr_psswd_0`).',
            'The mail is sent via `smtp.office365.com` and includes headers `X-DFOS-Dag-Id` and `X-DFOS-Dag-Run-Id`.',
          ],
          signature: `from ManEx.v5.mail_report_excel_and_data_models.send_mail import dfos_mail_send_functions

mailer = dfos_mail_send_functions(connection, url, dag_run_id, dag_id)
result = mailer.send_mail(
    message, subject, re_email,
    cc_email=None, bcc_email=None,
    sender_key="dnr", tag_number=0,
)`,
          params: [
            ['connection', 'Yes', 'Tenant DB connection (same one ManEx uses; logged, not queried for sending).'],
            ['url', 'Yes', 'Tenant base URL, same value as on ManEx.'],
            ['dag_run_id', 'Yes', 'Airflow DAG run id — stamped as `X-DFOS-Dag-Run-Id`.'],
            ['dag_id', 'Yes', 'Airflow DAG id — stamped as `X-DFOS-Dag-Id`.'],
            ['message', 'Yes', 'Full HTML body of the mail.'],
            ['subject', 'Yes', 'Subject line.'],
            ['re_email', 'Yes', 'To addresses, comma-separated.'],
            ['cc_email', 'No', 'CC addresses, comma-separated.'],
            ['bcc_email', 'No', 'BCC addresses, comma-separated.'],
            ['sender_key', 'No', 'Sender map key. Default `"dnr"`. Also includes `"dfos_int"`, `"dfos_cr"`, `"dfos_support"`, `"dnr_amber"`, `"dnr_itc"`, `"dnr_dabur"`, `"ceat"`.'],
            ['tag_number', 'No', 'Credential tag index. Default `0`.'],
          ],
          returns: 'On success: `{"success": True, "recipients": [...], "error": None}`. On failure: `{"success": False, "recipients": [...], "error_code": "NETWORK_ERROR", "error_msg": "..."}`.',
          notes: [
            { type: 'note', text: 'Credentials are read from `/var/ManEx/email_credentials.env`. Missing keys raise an error before sending.' },
            { type: 'warning', text: 'This class is not mixed into ManEx. Import it from `ManEx.v5.mail_report_excel_and_data_models.send_mail`.' },
            { type: 'note', text: 'For `"dnr_itc"` / `"dnr_amber"`, a warning is printed if `url` is not the expected tenant (`https://web.dfos.co/itc/` or `https://amber.dfos.co/app/`). Sending still proceeds.' },
          ],
        },
        {
          id: 'app_notification',
          title: 'App Notification',
          fn: 'app_notification',
          on: 'ManEx',
          status: 'new',
          summary: 'Sends a push notification to users’ DF-OS mobile app.',
          overview: ['Pops up a message on the phones of the users you choose — great for urgent alerts like a breakdown or a pending approval.'],
          working: [
            'Choose the users: from your query rows (column `app_notification_user_ids`), as fixed ids (`static_user_ids`), or both.',
            'Write the message.',
            'ManEx checks every user. Only users who exist, are logged in on the app and have notifications turned on can receive it.',
            'Everyone who can receive it gets the notification. Users who can’t are skipped — they never stop the others.',
            'You get a list telling you, for each user, whether it was sent — and if not, why.',
          ],
          signature: `ManEx.app_notification(source=None, static_user_ids=None, message=None, bot_user_id=None)`,
          params: [
            ['source', 'No', 'Rows with an `app_notification_user_ids` column — `101`, `"101,102"` or `[101, 102]`. Rows without that column are skipped.'],
            ['static_user_ids', 'No', 'Users notified in addition, e.g. `"9684,10621"`.'],
            ['message', 'Yes', 'The text of the notification.'],
            ['bot_user_id', 'Yes', 'The DF-OS user the notification is sent from.'],
          ],
          paramsExtra: [
            {
              type: 'table',
              title: 'Why a user might not get it',
              head: ['Reason', 'What to do'],
              rows: [
                ['Not logged in on the app', 'Ask the user to log in on the DF-OS mobile app.'],
                ['Notifications turned off', 'Ask the user to turn on notifications for DF-OS.'],
                ['User is deleted / does not exist', 'Check the user id.'],
                ['Not a valid user id', 'Use numbers only, e.g. `101`.'],
              ],
            },
          ],
          returns: 'One line per user: `{"status": "success", "user_id": 101, "user_name": "Ravi Kumar"}` or `{"status": "failed", "user_id": 102, "user_name": "Neha Singh", "reason": "..."}`.',
          notes: [{ type: 'warning', text: 'The code stops with an error if `message` or `bot_user_id` is missing, or if no user id is given at all.' }],
          preview: { kind: 'app' },
        },
        {
          id: 'sms_notification',
          title: 'SMS Notification',
          status: 'soon',
          summary: 'Send text messages to users’ mobile numbers.',
        },
        {
          id: 'schedule_assignment_notification',
          title: 'Schedule Assignment Mail',
          fn: 'schedule_assignment_notification',
          on: 'ManEx',
          summary: 'Mails every scheduled user once, listing all the schedules assigned to them.',
          overview: ['Use it right after [Create Schedules](#create_schedule). Instead of one mail per schedule, each person gets **one** tidy mail with a table of everything assigned to them.'],
          working: [
            'Pass the result of [Create Schedules](#create_schedule) as `source`.',
            'Schedules that failed to create are skipped automatically.',
            'ManEx groups the schedules by person and sends each person one mail with the process name, frequency, start date and end date.',
            'You get a list telling you, for each person, whether the mail was sent.',
          ],
          signature: `ManEx.schedule_assignment_notification(type="mail", source=None, send_from="donotreply",
                                       message_type="6", subject=None,
                                       to_email=None, cc_email=None, bcc_email=None)`,
          params: [
            ['type', 'No', '`"mail"` (the only option today).'],
            ['source', 'Yes', 'The result of [Create Schedules](#create_schedule).'],
            ['send_from', 'No', '`"donotreply"` (default), `"donotreply1"`, `"donotreply2"` or `"donotreply3"`.'],
            ['message_type', 'No', '`"6"` (default) — the schedule table design.'],
            ['subject', 'No', 'Default: “Schedules Assigned to You”.'],
            ['to_email / cc_email / bcc_email', 'No', 'Extra addresses added to every mail, comma-separated.'],
          ],
          returns: 'One line per person: `{"user_id": 101, "email": "...", "status": "sent", "schedule_ids": [75661, 75662]}`.',
          preview: { kind: 'email', types: ['6'], default: '6' },
        },
        {
          id: 'send_mail_for_schedule',
          title: 'Send Schedule Summary Mail',
          fn: 'send_mail_for_schedule',
          on: 'ManEx',
          status: 'new',
          summary: 'Sends one HTML summary mail with a table whose columns you choose — built for Process Schedule jobs.',
          overview: [
            'Ideal for a [Process Schedule](#auto_run) DAG that mails a module submission summary (or any tabular report).',
            'You pass the rows (`source`) and a `column_mapping` of header label → field name. ManEx builds message type **`"8"`** (summary table) and sends it through [Send Raw HTML Mail](#dfos_mail_send_functions).',
          ],
          working: [
            'Prepare rows — often from queries plus [Combine Data](#merge_json) (with optional `sort`).',
            'Define `column_mapping`: keys are table headers (in order), values are field names on each row.',
            'Pick `send_from` (mailbox alias or sender key), recipients, and `message_type="8"`.',
            'ManEx sanitises the subject (newlines/tabs → spaces), builds the HTML, and sends via `dfos_mail_send_functions` using `ManEx.dag_id` / `ManEx.dag_run_id`.',
          ],
          signature: `ManEx.send_mail_for_schedule(
    source, subject, send_from, re_email,
    cc_email=None, bcc_email=None,
    message_type="8", column_mapping=None,
)`,
          params: [
            ['source', 'Yes', 'Rows for the table: list of dicts, one dict, JSON string, DataFrame, or the result of [Combine Data](#merge_json). `None` is rejected.'],
            ['subject', 'Yes', 'Subject line (newlines / tabs are replaced with spaces).'],
            ['send_from', 'Yes', 'Mailbox alias: `"donotreply"`, `"donotreply1"`, `"donotreply2"`, `"donotreply3"`, `"donotreply.itc"` → `dnr_itc`. Or a known sender key such as `"dnr_itc"`, `"dnr_amber"`.'],
            ['re_email', 'Yes', 'To addresses, comma-separated.'],
            ['cc_email', 'No', 'CC addresses, comma-separated.'],
            ['bcc_email', 'No', 'BCC addresses, comma-separated.'],
            ['message_type', 'No', 'Must be `"8"` (default) — the summary tabular design.'],
            ['column_mapping', 'Yes', 'Dict `{header_label: field_name}`. Dict order is the column order.'],
          ],
          returns: 'The result dict from [Send Raw HTML Mail](#dfos_mail_send_functions) (`success`, `recipients`, …).',
          notes: [
            { type: 'note', text: 'Only `message_type="8"` is supported here. Empty `source` or missing `column_mapping` / `re_email` / `send_from` stops with an error.' },
            { type: 'tip', text: 'The older schedule-reminder mail is now `ManEx.send_mail_for_schedule_redundant(...)` — see [Schedule Reminder Mail (legacy)](#send_mail_for_schedule_redundant).' },
          ],
          example: {
            problem: 'Mail an ITC module submission summary sorted by total count.',
            solution: `column_mapping = {
    "Module Name": "module_name",
    "Latest Submission User": "last_submission_user",
    "Latest Submission Date": "last_submission_date",
    "Submissions (Last 7 Days)": "total_submission_7days",
    "Submissions (Last 30 Days)": "total_submission_30day",
    "Total Submissions Till Date": "total_cnt",
}

ManEx.send_mail_for_schedule(
    source=final_summary,
    subject="ITC Module Submission Report – Latest Updates",
    send_from="donotreply.itc",
    re_email="ops@company.com",
    message_type="8",
    column_mapping=column_mapping,
)`,
          },
          preview: { kind: 'email', types: ['8'], default: '8' },
        },
        {
          id: 'send_mail_for_schedule_redundant',
          title: 'Schedule Reminder Mail (legacy)',
          fn: 'send_mail_for_schedule_redundant',
          on: 'ManEx',
          summary: 'Reminds people that a scheduled form starts in a few days. Kept for older DAGs.',
          overview: [
            'Previously named `send_mail_for_schedule`. The active `send_mail_for_schedule` is now the [summary table mail](#send_mail_for_schedule) (type 8).',
            'Use this legacy helper only if an existing Auto-Run still sends “Form X starts in N days” reminders.',
          ],
          working: [
            'Fetch the upcoming schedules with a query, using the column names below.',
            'Rows with the same schedule id are combined into one mail.',
            'Extra columns named `question_<label>` become extra lines in the mail.',
            'ManEx works out how many days are left and sends one mail per schedule.',
          ],
          signature: `ManEx.send_mail_for_schedule_redundant(query_result, subject, send_from, message_type, today_date,
                             attachment="no", re_email=None, cc_email=None, bcc_email=None)`,
          params: [
            ['query_result', 'Yes', 'The rows of the upcoming schedules.'],
            ['subject', 'Yes', 'Subject line.'],
            ['send_from', 'Yes', '`"donotreply"`, `"donotreply2"` or `"donotreply3"`.'],
            ['message_type', 'Yes', '`"schedule_reminder"`'],
            ['today_date', 'Yes', 'The date to count from, e.g. `"2026-10-06"`.'],
            ['attachment', 'No', '`"no"` (the only option today).'],
            ['re_email / cc_email / bcc_email', 'No', 'Used when your rows don’t contain recipients.'],
          ],
          columns: [
            ['schedule_id_for_mail', 'Yes', 'The schedule.'],
            ['send_for_start_date', 'Yes', 'When the schedule starts.'],
            ['scheduled_form_id', 'Yes', 'The scheduled form (its name is shown in the mail).'],
            ['module_id_of_the_form', 'Yes', 'The module of that form.'],
            ['to_email_ids  or  to_user_ids', 'No', 'Recipients as emails or user ids. Same pattern for `cc_…` and `bcc_…`.'],
            ['question_<label>', 'No', 'Extra lines in the mail, e.g. `question_Machine`.'],
          ],
          returns: '`True` when all mails are processed.',
          preview: { kind: 'email', types: ['reminder'], default: 'reminder' },
        },
      ],
    },

    /* ------------------------------------------------------------------ ACTIONS */
    {
      id: 'actions',
      title: 'Actions',
      tagline: 'Make things happen in DF-OS.',
      intro: [
        'Actions **change** something in DF-OS: submit a form, assign users, update an answer, create a schedule, add data to a table and more.',
        'Every action is done in the name of a **bot user** (`bot_user_id`). That user is shown as the one who did it.',
      ],
      blocks: [
        { type: 'callout', variant: 'tip', title: 'Most actions need to know the submission.', text: 'Fetch it with a [query](#call_runitme_data) and name the column `audit_id`. ManEx finds the workflow it belongs to by itself.' },
      ],
      topics: [
        /* ---- Forms & Workflow */
        {
          id: 'submit_form',
          group: 'Forms & Workflow',
          title: 'Submit Form',
          fn: 'submit_form',
          on: 'ManEx',
          summary: 'Fills and submits a form automatically, with the answers you give.',
          overview: [
            'Use it when one form should create another, for example a breakdown report that automatically raises a maintenance job.',
            'You can submit the same form several times in one go — one submission per answer set.',
          ],
          working: [
            'Prepare the answers: one set per submission. Each set says which workflow it belongs to and the answer for each question. [Build Answers for Submit Form](#json_convert) can do this for you.',
            'Pass the submission that started your code, the form to submit, the answers and the bot user.',
            'ManEx submits the form once per answer set, linked to the submission that started your code.',
          ],
          signature: `ManEx.submit_form(query_result, submission_form_id, question_json, bot_user_id)`,
          params: [
            ['query_result', 'Yes', 'The submission row that started your code. Use `{}` if there is none.'],
            ['submission_form_id', 'Yes', 'The form to submit.'],
            ['question_json', 'Yes', 'A list of answer sets — at most 49 per call. See the table below.'],
            ['bot_user_id', 'Yes', 'The user shown as the submitter.'],
          ],
          columns: [
            ['audit_id', 'Yes', 'The submission that started your code.'],
          ],
          paramsExtra: [
            {
              type: 'table',
              title: 'What goes inside each answer set',
              head: ['Key', 'Required', 'Meaning'],
              rows: [
                ['`audit_id_of_the_workflow`', 'Yes', 'The workflow this new submission belongs to. Use `0` to start a new workflow.'],
                ['`"<field id>"`', 'Yes', 'The answer for that question, e.g. `"881234": "Line 3"`.'],
                ['`site_id` / `plant_id` / `area_id` / `line_id` / `resource_id`', 'No', 'Location or machine of the submission.'],
              ],
            },
          ],
          returns: '`True` when all submissions went through, `False` if one was rejected.',
          notes: [{ type: 'warning', text: 'If you pass 50 or more answer sets, the code stops — this protects you from submitting hundreds of forms by mistake.' }],
        },
        {
          id: 'assign_users_to_a_form',
          group: 'Forms & Workflow',
          title: 'Assign Users to a Form',
          fn: 'assign_users_to_a_form',
          on: 'ManEx',
          summary: 'Decides who should fill a form in the workflow — it then shows up in their task list.',
          overview: ['The classic use: pick who handles the next step based on the answers, e.g. “if Severity is High, assign the Plant Head”.'],
          working: [
            'Fetch the submission and name the workflow column `linked_main_audit_id`.',
            'Choose the form: the **next** form(s) of the workflow (`assigning_next_form="yes"`) or a specific form (`form_id`).',
            'Choose the users: from your rows (column `users_which_needs_to_be_assigned`), with `static_user_ids`, or both.',
            'The form appears in the “Task to me” list of those users.',
          ],
          signature: `ManEx.assign_users_to_a_form(query_result, assigning_next_form="no", form_id=None, static_user_ids="")`,
          params: [
            ['query_result', 'Yes', 'The submission row(s).'],
            ['assigning_next_form', 'No', '`"yes"` — assign to the next form(s). Default `"no"`.'],
            ['form_id', 'No', 'Assign to this form instead (one id).'],
            ['static_user_ids', 'No', 'User ids, e.g. `"101,102"`.'],
          ],
          columns: [
            ['linked_main_audit_id', 'Yes', 'The workflow the form belongs to.'],
            ['users_which_needs_to_be_assigned', 'No', 'User ids to assign, e.g. `"101,102"`.'],
          ],
          returns: '`True` on success, `False` otherwise.',
        },
        {
          id: 'answer_update_in_an_audit',
          group: 'Forms & Workflow',
          title: 'Update an Answer',
          fn: 'answer_update_in_an_audit',
          on: 'ManEx',
          summary: 'Changes one answer in a form that was already submitted.',
          overview: ['Use it to correct or complete a submission automatically — for example mark a status question as “Closed” once the closure form is filled.'],
          working: [
            'Tell ManEx which submission to change (column `answer_update_audit_id`).',
            'Tell it which form and question, and the new answer.',
            'The answer is replaced in that submission.',
          ],
          signature: `ManEx.answer_update_in_an_audit(query_result, form_id=None, field_id=None, new_answer=None)`,
          params: [
            ['query_result', 'Yes', 'A row with the submission to change.'],
            ['form_id', 'Yes*', 'The form of that submission. *Can also come from the row.'],
            ['field_id', 'Yes*', 'The question to change. *Can also come from the row.'],
            ['new_answer', 'Yes*', 'The new answer. *Can also come from the row.'],
          ],
          columns: [
            ['answer_update_audit_id', 'Yes', 'The submission whose answer is changed.'],
            ['answer_update_form_id', 'No', 'Used instead of `form_id`.'],
            ['answer_update_field_id', 'No', 'Used instead of `field_id`.'],
            ['new_answer', 'No', 'Used instead of `new_answer`.'],
          ],
          returns: '`True` on success, `False` otherwise.',
        },
        {
          id: 'user_assigned_to_approver',
          group: 'Forms & Workflow',
          title: 'Set Approvers',
          fn: 'user_assigned_to_approver',
          on: 'ManEx',
          summary: 'Chooses who approves an approval step in the workflow.',
          overview: ['Pair it with [Approvers Only](#filter_user_ids) to pick the right approvers for each submission — for example the approvers of the area where the issue happened.'],
          working: [
            'Fetch the submission (column `audit_id`).',
            'Pass the approval form and the approvers.',
            'Those users become the approvers of that step for this workflow.',
          ],
          signature: `ManEx.user_assigned_to_approver(query_result, form_id, user_id, bot_user_id)`,
          params: [
            ['query_result', 'Yes', 'The submission row(s).'],
            ['form_id', 'Yes', 'The approval form.'],
            ['user_id', 'Yes', 'Approvers: `101`, `"101,102"`, `[101, 102]` or the result of [Approvers Only](#filter_user_ids).'],
            ['bot_user_id', 'Yes', 'The user shown as the one who made the change.'],
          ],
          columns: [['audit_id', 'Yes', 'Any submission of the workflow.']],
          returns: '`True` on success, `False` otherwise.',
        },
        {
          id: 'assign_users_to_nc_form_from_master',
          group: 'Forms & Workflow',
          title: 'Assign Users to an NC',
          fn: 'assign_users_to_nc_form_from_master',
          on: 'ManEx',
          summary: 'Assigns people to a non-conformance (NC) raised in a submission.',
          overview: ['Choose whether the people become **responsible** for the NC, or the **action owners** who fix it.'],
          working: [
            'Fetch one row with the submission, the NC and the users (see columns below).',
            'Choose the role with `nc_assigned_method`.',
            'The users are assigned to that NC.',
          ],
          signature: `ManEx.assign_users_to_nc_form_from_master(query_result, bot_user_id, nc_assigned_method=None)`,
          params: [
            ['query_result', 'Yes', 'One row (fetch it with `rows=1`).'],
            ['bot_user_id', 'Yes', 'The user shown as the one who made the change.'],
            ['nc_assigned_method', 'No', 'Leave empty to set the **responsible** users. `"action"` sets the **action** users.'],
          ],
          columns: [
            ['audit_id', 'Yes', 'The submission where the NC was raised.'],
            ['…users_to_be_assigned…', 'Yes', 'Any column whose name contains `users_to_be_assigned`: user ids, e.g. `"101,102"`.'],
            ['…nc_id_to_be_triggered…', 'Yes', 'Any column whose name contains `nc_id_to_be_triggered`: the NC id(s).'],
          ],
          returns: '`True` on success, `False` otherwise.',
        },
        {
          id: 'enable_previous_form_resubmission',
          group: 'Forms & Workflow',
          title: 'Send Back for Correction',
          fn: 'enable_previous_form_resubmission',
          on: 'ManEx',
          summary: 'Re-opens an earlier form of the workflow so it can be filled again.',
          overview: ['Use it when a reviewer rejects something and the earlier step must be redone.'],
          working: [
            'Fetch the submission (column `audit_id`).',
            'Pass the earlier form to re-open.',
            'Its latest submission in this workflow opens up again for editing.',
          ],
          signature: `ManEx.enable_previous_form_resubmission(query_result, form_id, bot_user_id)`,
          params: [
            ['query_result', 'Yes', 'The submission row(s).'],
            ['form_id', 'Yes', 'The earlier form to re-open.'],
            ['bot_user_id', 'Yes', 'The user shown as the one who did it.'],
          ],
          columns: [['audit_id', 'Yes', 'Any submission of the workflow.']],
          returns: '`True` on success, `False` otherwise.',
        },
        {
          id: 'activate_form',
          group: 'Forms & Workflow',
          title: 'Activate Forms',
          fn: 'activate_form',
          on: 'ManEx',
          summary: 'Makes one or more forms of the workflow available to fill.',
          overview: ['Use it to open up a step only when a condition is met — for example open the “Root Cause” form only for High severity issues.'],
          working: [
            'Fetch the submission (column `audit_id`).',
            'Pass the forms — by form id or by universal form id.',
            'Those forms become available in this workflow.',
          ],
          signature: `ManEx.activate_form(query_result, bot_user_id, form_id=None, universal_form_id=None)`,
          params: [
            ['query_result', 'Yes', 'The submission row(s).'],
            ['bot_user_id', 'Yes', 'The user shown as the one who did it.'],
            ['form_id', 'No', 'Form id(s): `24386`, `"24386,24387"` or a list.'],
            ['universal_form_id', 'No', 'Universal form id(s), same formats.'],
          ],
          columns: [
            ['audit_id', 'Yes', 'Any submission of the workflow.'],
            ['form_which_needs_to_be', 'No', 'Used when `form_id` is not given.'],
            ['universal_form_which_needs_to_be', 'No', 'Used when `universal_form_id` is not given.'],
          ],
          returns: '`True` when done.',
        },
        {
          id: 'deactivate_form',
          group: 'Forms & Workflow',
          title: 'Deactivate Forms',
          fn: 'deactivate_form',
          on: 'ManEx',
          summary: 'Makes one or more forms of the workflow unavailable.',
          overview: ['The opposite of [Activate Forms](#activate_form) — use it to hide steps that are not needed for this submission.'],
          working: [
            'Fetch the submission (column `audit_id`).',
            'Pass the forms — by form id or by universal form id.',
            'Those forms can no longer be filled in this workflow.',
          ],
          signature: `ManEx.deactivate_form(query_result, bot_user_id, form_id=None, universal_form_id=None)`,
          params: [
            ['query_result', 'Yes', 'The submission row(s).'],
            ['bot_user_id', 'Yes', 'The user shown as the one who did it.'],
            ['form_id', 'No', 'Form id(s): `24386`, `"24386,24387"` or a list.'],
            ['universal_form_id', 'No', 'Universal form id(s), same formats.'],
          ],
          columns: [
            ['audit_id', 'Yes', 'Any submission of the workflow.'],
            ['form_which_needs_to_be', 'No', 'Used when `form_id` is not given.'],
            ['universal_form_which_needs_to_be', 'No', 'Used when `universal_form_id` is not given.'],
          ],
          returns: '`True` when done.',
        },
        {
          id: 'process_terminate',
          group: 'Forms & Workflow',
          title: 'Stop the Workflow',
          fn: 'process_terminate',
          on: 'ManEx',
          summary: 'Ends the whole workflow. No further forms in it will open.',
          overview: ['Use it when the process should not continue — for example when an inspection is marked “Not applicable”.'],
          working: [
            'Fetch the submission (column `audit_id`).',
            'Call this action.',
            'The whole workflow is closed.',
          ],
          signature: `ManEx.process_terminate(query_result, form_id, bot_user_id)`,
          params: [
            ['query_result', 'Yes', 'The submission row(s).'],
            ['form_id', 'Yes', 'The current form.'],
            ['bot_user_id', 'Yes', 'The user shown as the one who did it.'],
          ],
          columns: [['audit_id', 'Yes', 'Any submission of the workflow.']],
          returns: '`True` on success, `False` otherwise.',
          notes: [{ type: 'warning', text: 'This can’t be undone from your code. Double-check the condition before calling it.' }],
        },
        {
          id: 'task_to_me_card_colour',
          group: 'Forms & Workflow',
          title: 'Colour the Task Card',
          fn: 'task_to_me_card_colour',
          on: 'ManEx',
          summary: 'Changes the colour of the workflow’s card in the “Task to me” list.',
          overview: ['Make important items stand out — for example red for critical or overdue tasks.'],
          working: [
            'Fetch the submission (column `audit_id`).',
            'Pass a colour like `"#FF0000"`.',
            'The card of that workflow shows in the new colour.',
          ],
          signature: `ManEx.task_to_me_card_colour(query_result, card_colour, bot_user_id)`,
          params: [
            ['query_result', 'Yes', 'The submission row(s).'],
            ['card_colour', 'Yes', 'A colour code, e.g. `"#FF0000"` for red.'],
            ['bot_user_id', 'Yes', 'The user shown as the one who did it.'],
          ],
          columns: [['audit_id', 'Yes', 'Any submission of the workflow.']],
          returns: '`True` on success, `False` otherwise.',
        },

        /* ---- Schedules */
        {
          id: 'create_schedule',
          group: 'Schedules',
          title: 'Create Schedules',
          fn: 'create_schedule',
          on: 'ManEx',
          summary: 'Creates one or many schedules — a form assigned to people, repeating at a frequency.',
          overview: [
            'Create a single schedule, or one schedule per row of an uploaded Excel in one call.',
            'Every input can be a fixed value or a column of your rows (like `rows["form_id"]`), so each row can have its own form, users and dates.',
          ],
          working: [
            'Prepare your rows — often an Excel combined with form details using [Combine Data](#merge_json).',
            'Pass the rows as `source` and say where each value comes from.',
            'ManEx creates one schedule per row. A row that fails does not stop the others.',
            'You get a result for every row. Pass it to [Schedule Assignment Mail](#schedule_assignment_notification) to inform people.',
          ],
          signature: `ManEx.create_schedule(source=None, bot_user_id=..., frequency=..., multiple_audit=...,
                      form_id=None, schedule_user_ids=None, static_schedule_user_ids=None,
                      start_date=None, end_date=None, reference_audit_id=None, schedule_json=None)`,
          params: [
            ['source', 'No', 'Your rows — one schedule per row. Leave empty to create a single schedule.'],
            ['bot_user_id', 'Yes', 'The user shown as the creator.'],
            ['frequency', 'Yes', '`"daily"`, `"weekly"`, `"monthly"`, `"yearly"`, a number of days (e.g. `15`), or `"end_date-start_date"` (repeats every N days, where N is the gap between the two dates).'],
            ['multiple_audit', 'Yes', '`"yes"` — can be filled more than once per occurrence. `"no"` — only once.'],
            ['form_id', 'Yes*', 'The form to schedule. *Can come from the column `form_id_to_be_scheduled`.'],
            ['schedule_user_ids', 'Yes*', 'Who is scheduled, e.g. `rows["assigned_user"]` or `"9684,10621"`. *Or use `static_schedule_user_ids`.'],
            ['static_schedule_user_ids', 'No', 'Users added to every schedule.'],
            ['start_date / end_date', 'Yes', '`"YYYY-MM-DD"`, `"YYYY-MM-DD HH:MM:SS"`, a date, or `"today"`.'],
            ['reference_audit_id', 'No', 'The submission to link the schedule to.'],
            ['schedule_json', 'No', 'Extra information stored with the schedule.'],
          ],
          columns: [
            ['form_id_to_be_scheduled', 'No', 'Used instead of `form_id` for that row.'],
            ['users_to_be_scheduled', 'No', 'Used when `schedule_user_ids` is not given.'],
            ['start_date / end_date / reference_audit_id', 'No', 'Used instead of the inputs for that row.'],
          ],
          returns: 'One result per row, in order: `{"row": 1, "form_id": 24386, "status": "success", "schedule_id": "75661"}` or `{"row": 2, "status": "failed", "message": "..."}`.',
          notes: [{ type: 'note', text: '`query_result` still works in place of `source`, but `source` is recommended.' }],
        },
        {
          id: 'machine_add_in_the_schedule_created',
          group: 'Schedules',
          title: 'Add Machine to Schedule',
          fn: 'machine_add_in_the_schedule_created',
          on: 'ManEx',
          summary: 'Links a machine to a schedule that was already created.',
          overview: ['Use it after [Create Schedules](#create_schedule) so the schedule shows which machine it is for.'],
          working: ['Take the `schedule_id` from the result of Create Schedules.', 'Pass it with the machine id.', 'The machine is added to that schedule.'],
          signature: `ManEx.machine_add_in_the_schedule_created(schedule_id, machine_id, bot_user_id)`,
          params: [
            ['schedule_id', 'Yes', 'The schedule.'],
            ['machine_id', 'Yes', 'The machine.'],
            ['bot_user_id', 'Yes', 'The user shown as the one who did it.'],
          ],
          returns: '`True` on success, `False` otherwise.',
        },
        {
          id: 'area_add_in_the_schedule_created',
          group: 'Schedules',
          title: 'Add Area to Schedule',
          fn: 'area_add_in_the_schedule_created',
          on: 'ManEx',
          summary: 'Links an area to a schedule that was already created.',
          overview: ['Use it after [Create Schedules](#create_schedule) so the schedule shows which area it is for.'],
          working: ['Take the `schedule_id` from the result of Create Schedules.', 'Pass it with the area id.', 'The area is added to that schedule.'],
          signature: `ManEx.area_add_in_the_schedule_created(schedule_id, area_id, bot_user_id)`,
          params: [
            ['schedule_id', 'Yes', 'The schedule.'],
            ['area_id', 'Yes', 'The area.'],
            ['bot_user_id', 'Yes', 'The user shown as the one who did it.'],
          ],
          returns: '`True` on success, `False` otherwise.',
        },

        /* ---- Users */
        {
          id: 'create_user_in_dfos',
          group: 'Users',
          title: 'Create Users',
          fn: 'create_user_in_dfos',
          on: 'ManEx',
          summary: 'Creates new DF-OS users from your rows — for example from an onboarding form or an Excel.',
          overview: ['Optionally give the new users access to modules and forms straight away. Then send them the welcome mail with [Send Mail](#send_mail) type 4.'],
          working: [
            'Fetch the rows with the users’ details.',
            'Tell ManEx **which columns** hold the first name, last name, email and employee id.',
            'One user is created per row.',
            'You get the ids of the new users.',
          ],
          signature: `ManEx.create_user_in_dfos(query_result, firstname, lastname, email, employee_id, bot_user_id,
                          user_modules=None, user_forms=None)`,
          params: [
            ['query_result', 'Yes', 'One row or a list of rows — one user per row.'],
            ['firstname', 'Yes', 'The **name of the column** with the first name.'],
            ['lastname', 'Yes', 'The **name of the column** with the last name.'],
            ['email', 'Yes', 'The **name of the column** with the email.'],
            ['employee_id', 'Yes', 'The **name of the column** with the employee id.'],
            ['bot_user_id', 'Yes', 'The user shown as the creator.'],
            ['user_modules', 'No', 'Modules to give access to: a column name, `"12,13"` or a list.'],
            ['user_forms', 'No', 'Forms to give access to: `"1245,1246"` or a list.'],
          ],
          returns: 'The new user ids, e.g. `["10650", "10651"]`.',
          notes: [{ type: 'warning', text: 'Every row needs all four details. If one is missing, the code stops and tells you which column is empty.' }],
        },

        /* ---- Data Tables */
        {
          id: 'upload_excel_to_table',
          group: 'Data Tables',
          title: 'Excel to Table',
          fn: 'upload_excel_to_table',
          on: 'ManEx',
          summary: 'Takes the Excel uploaded in a form and adds its rows to a data table.',
          overview: ['The quickest way to load a plan, a price list or a master sheet into DF-OS.'],
          working: [
            'Fetch the submission with `audit_id` and `excel_path`.',
            'Say which Excel header goes into which table column.',
            'Every Excel row is added to the table. The date and the submission it came from are saved with each row.',
          ],
          signature: `ManEx.upload_excel_to_table(query_result, table, column_mapping)`,
          params: [
            ['query_result', 'Yes', 'The submission row(s). Every row with a file is uploaded.'],
            ['table', 'Yes', 'The data table name.'],
            ['column_mapping', 'Yes', '`{"Excel Header": "table_column"}`. Only these columns are added.'],
          ],
          columns: [
            ['audit_id', 'Yes', 'The submission the Excel was uploaded in.'],
            ['excel_path', 'Yes', 'The uploaded file.'],
          ],
          returns: 'The first and last id of the added rows, e.g. `(1201, 1250)`.',
        },
        {
          id: 'manage_data_in_data_model',
          group: 'Data Tables',
          title: 'Save to a Table',
          fn: 'manage_data_in_data_model',
          on: 'ManEx',
          summary: 'Adds or updates rows in a data table — from form answers or from an uploaded Excel.',
          overview: ['One action, three ways of saving. Pick the one you need with `action` and `basis` (see the table below).'],
          working: [
            'Choose where the data comes from with `basis`: the form answers or the uploaded Excel.',
            'Choose what to do with `action`: add new rows or update existing ones.',
            'For updates, say which column(s) identify a row with `reference_column_name`.',
            'ManEx saves the data and tells you which rows were added or changed.',
          ],
          signature: `ManEx.manage_data_in_data_model(query_result, table, column_mapping, bot_user_id=None,
                                basis=..., action=..., reference_column_name=None,
                                reference_column_value=None)`,
          params: [
            ['query_result', 'Yes', 'The submission row. Must have `audit_id` (and `excel_path` when using Excel).'],
            ['table', 'Yes', 'The data table name.'],
            ['column_mapping', 'Yes', 'Depends on the way of saving — see below.'],
            ['basis', 'Yes', '`"form_submission"` or `"excel_in_form"`.'],
            ['action', 'Yes', '`"insert"` or `"update"`.'],
            ['reference_column_name', 'For updates', 'Column(s) that identify a row, e.g. `"part_no"`.'],
            ['reference_column_value', 'For form updates', 'The values of those columns, e.g. `["P-100"]`.'],
            ['bot_user_id', 'No', 'Not needed.'],
          ],
          paramsExtra: [
            {
              type: 'table',
              title: 'The three ways of saving',
              head: ['You want to…', 'Use', 'column_mapping looks like', 'You get back'],
              rows: [
                ['Add a row from the answers', '`action="insert"`, `basis="form_submission"`', '`{"table_column": value}` (or a list of them for several rows)', 'First and last id added'],
                ['Add / update rows from the Excel', '`action="update"`, `basis="excel_in_form"`', '`{"Excel Header": "table_column"}`', 'First and last id added, and the ids updated'],
                ['Update existing rows from the answers', '`action="update"`, `basis="form_submission"`', '`{"table_column": new_value}`', 'The ids updated'],
              ],
            },
          ],
          returns: 'See the last column of the table above.',
          notes: [{ type: 'note', text: 'When updating from the Excel, rows that already exist are updated and new ones are added.' }],
        },
        {
          id: 'crud_data_model',
          group: 'Data Tables',
          title: 'Read & Write a Table',
          fn: 'crud_data_model',
          on: 'ManEx',
          summary: 'Reads, adds or updates rows of a data table directly.',
          overview: ['The all-round tool for data tables: look up a value, add a batch of rows or update rows you prepared yourself.'],
          working: [
            'Choose the `operation`: `"read"`, `"insert"` or `"update"`.',
            'To **read**, give the conditions (which columns must have which values).',
            'To **add** or **update**, give your rows as a table (pandas DataFrame).',
            'For updates, rows that already exist are updated and the rest are added.',
          ],
          signature: `ManEx.crud_data_model(table_name, df=None, operation="read", reference_column_name=None,
                      condition_column_name=None, condition_column_value=None, values_to_show=None)`,
          params: [
            ['table_name', 'Yes', 'The data table name.'],
            ['operation', 'Yes', '`"read"`, `"insert"` or `"update"`.'],
            ['condition_column_name', 'For read', 'Columns to filter on, e.g. `["part_no", "line"]`.'],
            ['condition_column_value', 'For read', 'Their values, e.g. `["P-100", "L3"]`.'],
            ['values_to_show', 'No', 'Columns to return in a read. Default: all.'],
            ['df', 'For insert / update', 'Your rows as a table. Must include a `reference_audit_id` column.'],
            ['reference_column_name', 'For update', 'Column(s) that identify a row, e.g. `"part_no"`.'],
          ],
          returns: '**read**: the matching rows. **insert**: first and last id added. **update**: first and last id added, and the ids updated.',
          notes: [{ type: 'note', text: 'Deleted rows are ignored. Created and updated dates are filled in for you. A read needs at least one condition.' }],
        },
        {
          id: 'update_data_in_data_model_via_df',
          group: 'Data Tables',
          title: 'Save a Prepared Table',
          fn: 'update_data_in_data_model_via_df',
          on: 'ManEx',
          summary: 'Adds or updates rows from a table you prepared — for example from Read Excel with Date Columns.',
          overview: ['A row is updated if the same row **from the same submission** already exists; otherwise it is added.'],
          working: [
            'Prepare your table, e.g. with [Read Excel with Date Columns](#excel_header_identifier).',
            'Say which column(s) identify a row.',
            'ManEx adds new rows and updates existing ones.',
          ],
          signature: `ManEx.update_data_in_data_model_via_df(query_result, df, table, column_mapping, basis, action, reference_column_name)`,
          params: [
            ['query_result', 'Yes', 'The submission row, with `audit_id` and `excel_path`.'],
            ['df', 'Yes', 'Your table. Its column names must match the data table.'],
            ['table', 'Yes', 'The data table name.'],
            ['reference_column_name', 'Yes', 'Column(s) that identify a row: `"part_no"` or a list.'],
            ['column_mapping / basis / action', 'Yes', 'Not used — pass `None`.'],
          ],
          returns: 'First and last id added, and the ids updated.',
          notes: [{ type: 'note', text: 'Rows with an empty value in the identifying column are skipped.' }],
        },

        /* ---- Other systems */
        {
          id: 'trigger_api_if_allowed',
          group: 'Other Systems',
          title: 'Call an External System',
          fn: 'trigger_api_if_allowed',
          on: 'ManEx',
          summary: 'Sends or fetches data from another system (API) — only if that system is approved.',
          overview: ['Use it to connect DF-OS with your ERP, an IoT platform or any web service.'],
          working: [
            'Give the address of the API and whether you want to fetch (`"GET"`) or send (`"POST"`).',
            'ManEx checks that the address is on the approved list. Addresses that are not approved are skipped.',
            'You get the reply of the other system.',
          ],
          signature: `ManEx.trigger_api_if_allowed(api_url, type="GET", payload=None, headers=None)`,
          params: [
            ['api_url', 'Yes', 'The full address of the API.'],
            ['type', 'No', '`"GET"` (default) or `"POST"`.'],
            ['payload', 'No', 'The data to send.'],
            ['headers', 'No', 'Extra headers the other system needs (e.g. a key).'],
          ],
          returns: 'The reply of the other system. `None` if the address is not approved.',
          notes: [
            { type: 'tip', text: 'To get a new address approved, contact the DF-OS team.' },
            { type: 'warning', text: 'If the other system doesn’t answer within 10 seconds or returns an error, the code stops.' },
          ],
        },

        /* ---- IoT */
        {
          id: 'no_data_alert',
          group: 'IoT',
          title: 'Machine Offline Alert',
          fn: 'no_data_alert',
          on: 'ManEx',
          status: 'new',
          summary: 'Mails configured users when a machine has sent no IoT data for exactly N minutes.',
          overview: [
            'An [IOT](#iot) job: for a module, it checks active machines and mails when silence has lasted **exactly** `time_interval` minutes (so a one-minute schedule sends the alert once).',
            'Builds the type **`"7"`** machine-offline HTML, then sends it through [Send Raw HTML Mail](#dfos_mail_send_functions) using `ManEx.dag_id` / `ManEx.dag_run_id`.',
          ],
          working: [
            'Pass the module id. Optionally exclude machines with `machine`, set `time_interval`, and choose `send_from`.',
            'ManEx reads the IoT DB for the tenant URL and finds machines that match the silence window.',
            'Recipient emails come from the tenant users configured for that module.',
            'HTML is built for `message_type="7"` only, then sent via `dfos_mail_send_functions`.',
          ],
          signature: `ManEx.no_data_alert(
    module_id, machine=None, time_interval=10,
    send_from="donotreply", bcc_email=None, message_type=7,
)`,
          params: [
            ['module_id', 'Yes', 'One module id — int or numeric string, e.g. `12221` or `"12221"`.'],
            ['machine', 'No', 'Location ids to skip. `None` checks every active machine on the module.'],
            ['time_interval', 'No', 'Silence length in minutes. Default `10`. Mail is sent only when the gap is exactly this many minutes.'],
            ['send_from', 'No', 'Mailbox alias. Default `"donotreply"` → sender key `dnr` tag 0. Also `"donotreply1"` / `"2"` / `"3"`, or a company key such as `"dnr_itc"` / `"dnr_amber"`.'],
            ['bcc_email', 'No', 'Optional BCC address or comma-separated addresses.'],
            ['message_type', 'No', 'HTML template number. Default `7` (`machine_offline_alert`). Only type 7 is supported here.'],
          ],
          returns: '`{"module_id", "module_name", "message_type", "machine_ids", "machine_name", "mail_to", "mail_cc", "mail_bcc", "alerts_sent", "issue"}`. `issue` is `null` when every checked machine that needed mail was sent; otherwise a list of reasons.',
          notes: [
            { type: 'warning', text: 'Needs a working IoT DB connection and valid `/var/ManEx/email_credentials.env` keys for the chosen sender.' },
            { type: 'note', text: 'Alias map: `donotreply`→`(dnr,0)`, `donotreply1`→`(dnr,1)`, `donotreply2`→`(dnr,4)`, `donotreply3`→`(dnr,5)`. Any other string is used as `sender_key` with tag `0`.' },
          ],
        },
        {
          id: 'process_tool_die_preventive_maintenaince',
          group: 'IoT',
          title: 'Tool-Die Preventive Maintenance',
          fn: 'process_tool_die_preventive_maintenaince',
          on: 'ManEx',
          status: 'new',
          summary: 'Adds OEE machine production onto each mould’s shot count in a preventive tool-die table.',
          overview: [
            'An [IOT](#iot) job: for every mould in a master data model, it finds matching OEE production since the last run and adds those shots to the preventive tool-die table.',
            'The tool-die table is created automatically if it does not exist. New moulds are inserted; existing moulds have their shot counts updated.',
          ],
          working: [
            'Pass the OEE module id, the preventive-maintenance module id (for logging), the master mould table name, and the tool-die table name.',
            'ManEx opens the IoT database connection for your tenant URL.',
            'It ensures the tool-die table exists, reads the latest transformed id already stored, then loads new OEE rows from `tbl_oee_partitioned_<module_id_oee>`.',
            'Matching moulds in the data model get their shot counts increased; results are written back to the tool-die table.',
          ],
          signature: `ManEx.process_tool_die_preventive_maintenaince(
    module_id_oee,
    module_id_preventive_maintainenece,
    data_model,
    preventive_transformed_table,
)`,
          params: [
            ['module_id_oee', 'Yes', 'OEE module id. Reads from `tbl_oee_partitioned_<module_id_oee>`.'],
            ['module_id_preventive_maintainenece', 'Yes', 'Preventive-maintenance module id (printed in the run log).'],
            ['data_model', 'Yes', 'Master mould table name, e.g. `"data_model_37"`.'],
            ['preventive_transformed_table', 'Yes', 'Tool-die table to create, insert into, and update. (Parameter was renamed from `prevetive_transformed_table`.)'],
          ],
          returns: 'Nothing you need to use. Progress and totals are written to the run log.',
          notes: [
            { type: 'note', text: 'The method name is spelled `process_tool_die_preventive_maintenaince` (with “maintenaince”). Type it exactly like that.' },
            { type: 'warning', text: 'Needs a working IoT DB connection via `connection_for_iot_data_transformation` and `/var/ManEx/db_credentials.env`.' },
          ],
          example: {
            problem: 'Roll today’s OEE shots into the Amber tool-die preventive table.',
            solution: `ManEx.process_tool_die_preventive_maintenaince(
    module_id_oee=12221,
    module_id_preventive_maintainenece=13001,
    data_model="data_model_37",
    preventive_transformed_table="preventive_transformed_table",
)`,
          },
        },
      ],
    },
  ],

  /* ---------------------------------------------------------------- PREVIEW DATA */
  previews: {
    email: {
      from: 'DF-OS <donotreply>',
      to: 'qa.team@company.com',
      sample: {
        form: 'Machine Breakdown Report',
        by: 'Ravi Kumar',
        date: '06-10-2026 14:32',
        questions: [
          ['Machine Name', 'CNC-04'],
          ['Line', 'Line 3'],
          ['Issue', 'Spindle overheating'],
          ['Severity', 'High'],
        ],
        report: 'Breakdown_Report',
        newUser: { first: 'Neha', last: 'Singh', email: 'neha.singh@company.com', password: '••••••••', site: 'https://yoursite.dfos.co/' },
        schedules: [
          ['Daily Machine Checklist', 'Daily', '07-10-2026', '31-12-2026'],
          ['Weekly Safety Audit', 'Weekly', '12-10-2026', '31-03-2027'],
          ['Monthly 5S Audit', 'Monthly', '01-11-2026', '30-10-2027'],
        ],
        reminder: { form: 'Weekly Safety Audit', days: 3, extra: [['Machine', 'CNC-04'], ['Area', 'Assembly']] },
        summaryRows: [
          ['Safety Walk', 'Ravi Kumar', '18-10-2026 09:12', '4', '12', '186'],
          ['Line Checklist', 'Neha Singh', '17-10-2026 16:40', '1', '8', '94'],
          ['5S Audit', 'Amit Shah', '15-10-2026 11:05', '0', '3', '41'],
        ],
        summaryHead: ['Module Name', 'Latest Submission User', 'Latest Submission Date', 'Last 7 Days', 'Last 30 Days', 'Total Till Date'],
      },
      types: {
        '1': { label: 'Type 1', caption: 'Submission details + a “Take Action” button that opens the next form.', subject: 'Machine Breakdown Report submitted' },
        '2': { label: 'Type 2', caption: 'Submission details with the report attached.', subject: 'Machine Breakdown Report — report attached' },
        '3': { label: 'Type 3', caption: 'Submission details + a “Take Action” button that opens the approval screen.', subject: 'Approval needed: Machine Breakdown Report' },
        '4': { label: 'Type 4', caption: 'Welcome mail for a new user, with the welcome video attached.', subject: 'Welcome to DF-OS' },
        '5': { label: 'Type 5', caption: 'Submission details only.', subject: 'Machine Breakdown Report submitted' },
        '6': { label: 'Type 6', caption: 'One mail per person, listing all the schedules assigned to them.', subject: 'Schedules Assigned to You' },
        '7': { label: 'Type 7', caption: 'Machine offline alert table for IoT no-data jobs.', subject: 'Machine Offline Alert' },
        '8': { label: 'Type 8', caption: 'Static summary mail with a table built from column_mapping.', subject: 'Module Submission Report – Latest Updates' },
        reminder: { label: 'Reminder', caption: 'One mail per upcoming schedule (legacy).', subject: 'Upcoming: Weekly Safety Audit' },
      },
    },
    app: {
      title: 'DF-OS',
      message: 'Breakdown reported on CNC-04 (Line 3). Please check immediately.',
    },
  },
};

/* ==========================================================================
   PART 2 — RENDERER
   ========================================================================== */

(function () {
  'use strict';

  const $ = (sel, root = document) => root.querySelector(sel);
  const $$ = (sel, root = document) => Array.from(root.querySelectorAll(sel));

  const ESC = { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' };
  const esc = (s) => String(s == null ? '' : s).replace(/[&<>"']/g, (c) => ESC[c]);

  function fmt(text) {
    if (text == null) return '';
    return String(text)
      .split(/(`[^`]+`)/g)
      .map((part) => {
        if (part.length > 1 && part.startsWith('`') && part.endsWith('`')) {
          return `<code>${esc(part.slice(1, -1))}</code>`;
        }
        return esc(part)
          .replace(/\*\*([^*]+)\*\*/g, '<strong>$1</strong>')
          .replace(/\[([^\]]+)\]\(([^)\s]+)\)/g, '<a href="$2">$1</a>');
      })
      .join('');
  }

  const plain = (text) => String(text == null ? '' : text).replace(/`|\*\*/g, '').replace(/\[([^\]]+)\]\([^)]+\)/g, '$1');

  /* ---------------------------------------------------------- python highlight */

  const PY_RE = new RegExp(
    [
      '(#[^\\n]*)',
      '((?:[rRfFbB]{1,2})?(?:"""[\\s\\S]*?"""|\'\'\'[\\s\\S]*?\'\'\'|"(?:\\\\.|[^"\\\\\\n])*"|\'(?:\\\\.|[^\'\\\\\\n])*\'))',
      '\\b(\\d+(?:\\.\\d+)?)\\b',
      '\\b(def|return|if|elif|else|for|while|in|not|and|or|is|None|True|False|import|from|as|with|try|except|finally|raise|lambda|pass|continue|break)\\b',
      '\\b(ManEx_query_executor|ManEx)\\b',
      '\\b([A-Za-z_]\\w*)(?=\\s*\\()',
      '\\b([A-Za-z_]\\w*)(?=\\s*=(?!=))',
    ].join('|'),
    'g'
  );
  const TOK = ['com', 'str', 'num', 'kw', 'obj', 'fn', 'param'];

  function highlight(src) {
    let out = '';
    let last = 0;
    src.replace(PY_RE, (match, ...groups) => {
      const offset = groups[TOK.length];
      const kind = TOK[groups.slice(0, TOK.length).findIndex((g) => g !== undefined)];
      out += esc(src.slice(last, offset)) + `<span class="tok-${kind}">${esc(match)}</span>`;
      last = offset + match.length;
      return match;
    });
    return out + esc(src.slice(last));
  }

  function codeBlock(code, label = 'python') {
    return `
      <div class="code">
        <div class="code-head"><span>${esc(label)}</span><button class="copy-btn" type="button">Copy</button></div>
        <pre><code>${highlight(code.replace(/^\n+|\s+$/g, ''))}</code></pre>
      </div>`;
  }

  /* ---------------------------------------------------------- generic blocks */

  function reqBadge(req) {
    if (req === 'Yes') return '<span class="req req-yes">Required</span>';
    if (req === 'No') return '<span class="req req-no">Optional</span>';
    if (req === 'Ready') return '<span class="req req-no">Ready</span>';
    return `<span class="req req-cond">${esc(req)}</span>`;
  }

  function table(head, rows, opts = {}) {
    const isParam = opts.param;
    const body = rows
      .map((row) => {
        const cells = row.map((cell, i) => {
          let html;
          if (isParam && i === 0) html = `<code>${esc(cell)}</code>`;
          else if (isParam && row.length === 3 && i === 1) html = reqBadge(cell);
          else html = fmt(cell);
          return `<td data-label="${esc(head[i] || '')}">${html}</td>`;
        });
        return `<tr>${cells.join('')}</tr>`;
      })
      .join('');
    return `
      <div class="table-wrap">
        <table class="doc-table">
          <thead><tr>${head.map((h) => `<th>${esc(h)}</th>`).join('')}</tr></thead>
          <tbody>${body}</tbody>
        </table>
      </div>`;
  }

  const CALLOUT_ICON = { tip: '💡', note: 'ℹ️', warning: '⚠️' };

  function callout(variant, text, title) {
    const v = CALLOUT_ICON[variant] ? variant : 'note';
    return `
      <div class="callout callout-${v}">
        <span class="callout-icon">${CALLOUT_ICON[v]}</span>
        <div><p>${title ? `<span class="callout-title">${fmt(title)}</span>` : ''}${fmt(text)}</p></div>
      </div>`;
  }

  function renderBlock(b) {
    switch (b.type) {
      case 'para':
        return `<p>${fmt(b.text)}</p>`;
      case 'heading':
        return `<h3 class="group-title" ${b.id ? `id="${esc(b.id)}" data-spy` : ''}>${esc(b.text)}</h3>`;
      case 'cards':
        return `<div class="cards">${b.items
          .map((c) => {
            const tag = c.href ? 'a' : 'div';
            const pill = c.pill ? `<span class="pill pill-soon">${esc(c.pill)}</span>` : '';
            return `<${tag} class="card"${c.href ? ` href="${esc(c.href)}"` : ''}>
                ${c.icon ? `<div class="card-icon">${c.icon}</div>` : ''}
                <h4>${esc(c.title)} ${pill}</h4>
                <p>${fmt(c.text)}</p>
              </${tag}>`;
          })
          .join('')}</div>`;
      case 'table':
        return `${b.title ? `<div class="part-sub">${esc(b.title)}</div>` : ''}${table(b.head, b.rows)}`;
      case 'callout':
        return callout(b.variant, b.text, b.title);
      case 'code':
        return codeBlock(b.code, b.label);
      case 'steps':
        return `<ol class="steps">${b.items.map((s) => `<li>${fmt(s)}</li>`).join('')}</ol>`;
      case 'list':
        return `<ul class="bullets">${b.items.map((s) => `<li>${fmt(s)}</li>`).join('')}</ul>`;
      default:
        return '';
    }
  }

  const renderBlocks = (blocks) => (blocks || []).map(renderBlock).join('');

  /* ---------------------------------------------------------- previews */

  const PREVIEW = DOCS.previews;

  function mailShell(inner, attachments = '') {
    return `
      <div class="mail-canvas">
        <div class="mail-card">
          <div class="mail-logo"><span>Df<i>-</i>OS</span></div>
          ${inner}
          <p style="margin-top:14px;color:#555">Best Regards,</p>
          <p style="color:#222">Df-OS</p>
          <div class="mail-foot"><span>© Powered by Df-OS</span><b>Df-OS</b></div>
        </div>
      </div>
      ${attachments}`;
  }

  function qaTable(s) {
    const rows = [['Submitted By', s.by], ['Submission Date', s.date], ...s.questions];
    return `<table class="mail-table">${rows.map(([q, a]) => `<tr><th>${esc(q)}</th><td>${esc(a)}</td></tr>`).join('')}</table>`;
  }

  function actionTable(text) {
    return `
      <table class="mail-table wide">
        <tr><th>SNo.</th><th>Details</th><th style="text-align:center">Button</th></tr>
        <tr><td>1</td><td>${esc(text)}</td><td style="text-align:center"><span class="mail-btn">Take Action</span></td></tr>
      </table>`;
  }

  const attachment = (cls, ext, name, size) => `
    <div class="mail-attach">
      <span class="mail-attach-icon ${cls}">${ext}</span>
      <span>${esc(name)}<small>${esc(size)}</small></span>
    </div>`;

  const MAIL_BODY = {
    '1': (s) => mailShell(`
        <p class="mail-hi">Dear Sir/Ma'am,</p>
        <p><strong class="blue">${esc(s.form)}</strong> has been submitted. Please review the details below:</p>
        ${qaTable(s)}${actionTable('Please fill the form to provide Closure')}`),
    '2': (s) => mailShell(`
        <p class="mail-hi">Dear Sir/Ma'am,</p>
        <p><strong class="blue">${esc(s.form)}</strong> has been submitted. Please review the details below:</p>
        ${qaTable(s)}
        <p>Report <strong>${esc(s.report)}</strong> has been attached in the mail for your reference.</p>`,
      attachment('', 'PDF', `${s.report}.pdf`, '248 KB')),
    '3': (s) => mailShell(`
        <p class="mail-hi">Dear Sir/Ma'am,</p>
        <p><strong class="blue">${esc(s.form)}</strong> Form has been submitted. Please review the details below:</p>
        ${qaTable(s)}${actionTable('Please review and approve')}`),
    '4': (s) => {
      const u = s.newUser;
      return mailShell(`
        <p class="mail-hi">Dear ${esc(u.first)} ${esc(u.last)},</p>
        <p><strong>Welcome to DFOS!</strong></p>
        <p>We’re excited to have you onboard and look forward to supporting you with a seamless and powerful digital operations experience.</p>
        <p>Please find below your login credentials to get started:</p>
        <table class="mail-table"><tr><th>Email</th><td>${esc(u.email)}</td></tr><tr><th>Password</th><td>${esc(u.password)}</td></tr></table>
        <p><b>Note</b> - Please use the below mentioned URL in your mobile application config while following the steps shown in the below video.</p>
        <table class="mail-table"><tr><th>URL</th><td>${esc(u.site)}</td></tr></table>
        <p><b>Mobile App Downloads</b></p>
        <table class="mail-table wide">
          <tr><th>DFOS on the App Store</th><th>DFOS - Apps on Google Play</th></tr>
          <tr><td><span class="mail-btn dark">App Store</span></td><td><span class="mail-btn green">Google Play</span></td></tr>
        </table>
        <p><b>You can watch the demo video attached to this email.</b></p>
        <p>If you have any questions or need assistance, feel free to reach out.</p>`,
        attachment('vid', 'MP4', 'DFOS_Welcome_Video.mp4', '12.4 MB'));
    },
    '5': (s) => mailShell(`
        <p class="mail-hi">Dear Sir/Ma'am,</p>
        <p><strong class="blue">${esc(s.form)}</strong> has been submitted. Please review the details below:</p>
        ${qaTable(s)}`),
    '6': (s) => mailShell(`
        <p class="mail-hi">Dear ${esc(s.by)},</p>
        <p><strong class="blue">${s.schedules.length}</strong> schedules have been assigned to you. Please find the details below:</p>
        <table class="mail-table wide">
          <tr><th>Process Name</th><th>Frequency</th><th>Start Date</th><th>End Date</th></tr>
          ${s.schedules.map((r) => `<tr>${r.map((c) => `<td>${esc(c)}</td>`).join('')}</tr>`).join('')}
        </table>`),
    reminder: (s) => mailShell(`
        <p class="mail-hi">Dear Sir/Ma'am,</p>
        <p><strong class="blue">${esc(s.reminder.form)}</strong> form is scheduled to start in <strong>${s.reminder.days}</strong> days.</p>
        <table class="mail-table">${s.reminder.extra.map(([q, a]) => `<tr><th>${esc(q)}</th><td>${esc(a)}</td></tr>`).join('')}</table>`),
    '7': (s) => mailShell(`
        <p class="mail-hi">Dear Sir/Ma'am,</p>
        <p>The following machine(s) have sent <strong class="blue">no data</strong> for the configured interval. Please check:</p>
        <table class="mail-table wide">
          <tr><th>Machine</th><th>Location</th><th>Last data (IST)</th></tr>
          <tr><td>CNC-04</td><td>Line 3</td><td>${esc(s.date)}</td></tr>
          <tr><td>Press-02</td><td>Line 1</td><td>06-10-2026 14:05</td></tr>
        </table>`),
    '8': (s) => mailShell(`
        <p class="mail-hi">Hello Team,</p>
        <p>Please find below the module submission summary:</p>
        <table class="mail-table wide summary-tabular">
          <tr>${s.summaryHead.map((h) => `<th>${esc(h)}</th>`).join('')}</tr>
          ${s.summaryRows.map((r) => `<tr>${r.map((c) => `<td>${esc(c)}</td>`).join('')}</tr>`).join('')}
        </table>
        <p>Regards,<br>DfOS Team</p>`),
  };

  function renderMail(type) {
    const cfg = PREVIEW.email.types[type];
    return `
      <p class="type-caption">${fmt(cfg.caption)}</p>
      <div class="mail">
        <div class="mail-bar"><span></span><span></span><span></span></div>
        <div class="mail-meta">
          <div class="mail-subject">${esc(cfg.subject)}</div>
          <div><b>From</b> ${esc(PREVIEW.email.from)}</div>
          <div><b>To</b> ${esc(type === '4' ? PREVIEW.email.sample.newUser.email : PREVIEW.email.to)}</div>
        </div>
        ${MAIL_BODY[type](PREVIEW.email.sample)}
      </div>`;
  }

  function emailPreview(topicId, p) {
    const types = p.types || ['5'];
    const current = p.default || types[0];
    const tabs = types.length > 1
      ? `<div class="type-tabs" role="tablist">${types
          .map((t) => `<button type="button" role="tab" class="type-tab${t === current ? ' is-active' : ''}" data-mail-type="${esc(t)}" data-target="${esc(topicId)}">${esc(PREVIEW.email.types[t].label)}</button>`)
          .join('')}</div>`
      : '';
    return `
      <div class="preview-label">How the mail looks</div>
      ${tabs}
      <div class="mail-slot" id="mail-${esc(topicId)}">${renderMail(current)}</div>`;
  }

  function appPreview(topicId) {
    const now = new Date();
    const time = now.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit', hour12: false });
    const date = now.toLocaleDateString([], { weekday: 'long', day: 'numeric', month: 'long' });
    return `
      <div class="preview-label">How the notification looks</div>
      <div class="phone">
        <div class="phone-screen">
          <div class="phone-notch"></div>
          <div class="phone-status"><span>${esc(time)}</span><span>5G ▮▮▮</span></div>
          <div class="phone-clock"><div class="time">${esc(time)}</div><div class="date">${esc(date)}</div></div>
          <div class="notif">
            <div class="notif-top"><span class="notif-app">M</span><span>${esc(PREVIEW.app.title)}</span><span class="notif-when">now</span></div>
            <div class="notif-msg" id="notif-${esc(topicId)}">${esc(PREVIEW.app.message)}</div>
          </div>
        </div>
      </div>
      <div class="try-box">
        <label for="try-${esc(topicId)}">Try your own message</label>
        <textarea id="try-${esc(topicId)}" data-notif-target="notif-${esc(topicId)}" maxlength="240">${esc(PREVIEW.app.message)}</textarea>
      </div>`;
  }

  /* ---------------------------------------------------------- topic */

  function part(icon, title, html) {
    return `<div class="part"><h3 class="part-title"><span class="part-icon">${icon}</span>${esc(title)}</h3>${html}</div>`;
  }

  function renderTopic(t, section) {
    const crumb = [section.title, t.group].filter(Boolean).join(' › ');
    const pill = t.status === 'new' ? '<span class="pill pill-new">New</span>' : t.status === 'soon' ? '<span class="pill pill-soon">Coming soon</span>' : '';
    const fnLine = t.fn ? `<span class="topic-fn">${esc(t.on ? t.on + '.' : '')}<b>${esc(t.fn)}</b>()</span>` : '';

    const head = `
      <div class="topic-head">
        <div class="topic-crumb">${esc(crumb)}</div>
        <div class="topic-title-row">
          <h2>${esc(t.title)}</h2>${pill}
          <a class="topic-anchor" href="#${esc(t.id)}" aria-label="Link to ${esc(t.title)}">#</a>
        </div>
        ${fnLine}
        ${t.summary ? `<p class="topic-summary">${fmt(t.summary)}</p>` : ''}
      </div>`;

    if (t.status === 'soon') {
      const overview = t.overview
        ? part('🧭', 'Overview', t.overview.map((p) => `<p>${fmt(p)}</p>`).join(''))
        : '';
      return `
        <article class="topic" id="${esc(t.id)}" data-spy>
          ${head}
          <div class="topic-body">
            <div class="topic-main">${overview}</div>
          </div>
          <div class="soon">
            <div class="soon-icon">🚧</div>
            <div><h4>Coming soon</h4><p>${fmt(t.soonText || 'This part of ManEx is being built. Its documentation will appear here once it is ready.')}</p></div>
          </div>
        </article>`;
    }

    let main = '';
    if (t.overview) main += part('🧭', 'Overview', t.overview.map((p) => `<p>${fmt(p)}</p>`).join(''));
    if (t.working) main += part('⚙️', 'Working', `<ol class="steps">${t.working.map((s) => `<li>${fmt(s)}</li>`).join('')}</ol>`);
    if (t.signature) main += part('⌨️', 'Signature', codeBlock(t.signature));

    let params = '';
    if (t.params && t.params.length) {
      const threeCols = t.params[0].length === 3;
      const headRow = t.paramsHead || (threeCols ? ['Parameter', 'Required', 'What it means'] : ['Name', 'What it is']);
      params += table(headRow, t.params, { param: true });
    }
    if (t.columns && t.columns.length) {
      params += `<div class="part-sub">${esc(t.columnsTitle || 'Columns your data must have')}</div>`;
      params += table(['Column name', 'Required', 'What it means'], t.columns, { param: true });
    }
    params += renderBlocks(t.paramsExtra);
    if (t.returns) params += `<div class="returns"><span class="returns-label">You get back</span><span>${fmt(t.returns)}</span></div>`;
    if (params) main += part('🧾', t.paramsTitle || 'Parameters', params);

    if (t.notes) main += t.notes.map((n) => callout(n.type, n.text)).join('');

    const ex = t.example || {};
    main += part('💡', 'Example', `
      <div class="example-grid">
        <div class="example-box${ex.problem ? ' filled' : ''}">
          <h5>Problem statement</h5>
          ${ex.problem ? `<p>${fmt(ex.problem)}</p>` : '<p class="placeholder">Coming soon.</p>'}
        </div>
        <div class="example-box${ex.solution ? ' filled' : ''}">
          <h5>Solution</h5>
          ${ex.solution ? codeBlock(ex.solution) : '<p class="placeholder">Coming soon.</p>'}
        </div>
      </div>`);

    let preview = '';
    if (t.preview && t.preview.kind === 'email') preview = emailPreview(t.id, t.preview);
    if (t.preview && t.preview.kind === 'app') preview = appPreview(t.id);

    return `
      <article class="topic" id="${esc(t.id)}" data-spy>
        ${head}
        <div class="topic-body${preview ? ' has-preview' : ''}">
          <div class="topic-main">${main}</div>
          ${preview ? `<aside class="topic-preview"><div class="preview-sticky">${preview}</div></aside>` : ''}
        </div>
      </article>`;
  }

  /* ---------------------------------------------------------- sections */

  function renderSection(s, index) {
    if (s.hero) {
      const h = s.hero;
      return `
        <section class="doc-section" id="${esc(s.id)}" data-spy>
          <div class="hero">
            <span class="hero-eyebrow">${esc(h.eyebrow)}</span>
            <h1>${esc(h.heading)}</h1>
            <p>${fmt(h.text)}</p>
            <div class="hero-actions">${(h.actions || [])
              .map((a) => `<a class="hero-btn${a.ghost ? ' ghost' : ''}" href="${esc(a.href)}">${esc(a.text)} →</a>`)
              .join('')}</div>
          </div>
          ${renderBlocks(s.blocks)}
        </section>`;
    }

    let topics = '';
    let lastGroup = null;
    (s.topics || []).forEach((t) => {
      if (t.group && t.group !== lastGroup) {
        topics += `<h3 class="group-title">${esc(t.group)}</h3>`;
        lastGroup = t.group;
      }
      topics += renderTopic(t, s);
    });

    return `
      <section class="doc-section" id="${esc(s.id)}" data-spy>
        <div class="section-head">
          <div class="section-num">${index + 1}</div>
          <div>
            <h1>${esc(s.title)}</h1>
            ${s.tagline ? `<p class="section-tagline">${fmt(s.tagline)}</p>` : ''}
          </div>
        </div>
        ${(s.intro || []).map((p) => `<p class="section-intro">${fmt(p)}</p>`).join('')}
        ${renderBlocks(s.blocks)}
        ${topics}
      </section>`;
  }

  /* ---------------------------------------------------------- navigation */

  const navItemsFor = (s) => {
    const items = [];
    (s.blocks || []).forEach((b) => {
      if (b.type === 'heading' && b.id) items.push({ id: b.id, title: b.text });
    });
    (s.topics || []).forEach((t) => items.push({ id: t.id, title: t.title, group: t.group, status: t.status }));
    return items;
  };

  const CHEV = '<svg class="chev" viewBox="0 0 24 24" width="14" height="14"><path d="m9 6 6 6-6 6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>';

  function renderNav() {
    return DOCS.sections
      .map((s, i) => {
        let lastGroup = null;
        const items = navItemsFor(s)
          .map((it) => {
            let html = '';
            if (it.group && it.group !== lastGroup) {
              html += `<div class="nav-group">${esc(it.group)}</div>`;
              lastGroup = it.group;
            }
            const pill = it.status === 'soon' ? '<span class="pill pill-soon">Soon</span>' : it.status === 'new' ? '<span class="pill pill-new">New</span>' : '';
            return html + `<a class="nav-link" href="#${esc(it.id)}" data-nav="${esc(it.id)}">${esc(it.title)}${pill}</a>`;
          })
          .join('');
        return `
          <div class="nav-section" data-section="${esc(s.id)}">
            <button class="nav-section-btn" type="button" data-goto="${esc(s.id)}">
              <span class="nav-num">${i + 1}</span><span>${esc(s.title)}</span>${items ? CHEV : ''}
            </button>
            ${items ? `<div class="nav-items">${items}</div>` : ''}
          </div>`;
      })
      .join('');
  }

  /* ---------------------------------------------------------- search */

  function buildIndex() {
    const index = [];
    DOCS.sections.forEach((s) => {
      index.push({ id: s.id, title: s.title, crumb: 'Section', fn: '', text: plain([s.tagline, ...(s.intro || []), s.hero && s.hero.text].filter(Boolean).join(' ')) });
      (s.blocks || []).forEach((b) => {
        if (b.type === 'heading' && b.id) index.push({ id: b.id, title: b.text, crumb: s.title, fn: '', text: '' });
      });
      (s.topics || []).forEach((t) => {
        const text = [
          t.summary,
          ...(t.overview || []),
          ...(t.working || []),
          ...(t.params || []).map((p) => p.join(' ')),
          ...(t.columns || []).map((p) => p.join(' ')),
          t.returns,
          ...(t.notes || []).map((n) => n.text),
        ].filter(Boolean).join(' ');
        index.push({ id: t.id, title: t.title, crumb: [s.title, t.group].filter(Boolean).join(' › '), fn: t.fn || '', text: plain(text) });
      });
    });
    return index.map((e) => ({ ...e, hay: `${e.title} ${e.fn} ${e.crumb} ${e.text}`.toLowerCase() }));
  }

  function snippet(text, terms) {
    if (!text) return '';
    const lower = text.toLowerCase();
    let pos = -1;
    terms.some((t) => (pos = lower.indexOf(t)) !== -1);
    const start = Math.max(0, pos - 50);
    let s = (start > 0 ? '…' : '') + text.slice(start, start + 150) + (start + 150 < text.length ? '…' : '');
    return markTerms(esc(s), terms);
  }

  function markTerms(html, terms) {
    if (!terms.length) return html;
    const re = new RegExp(`(${terms.map((t) => esc(t).replace(/[.*+?^${}()|[\]\\]/g, '\\$&')).join('|')})`, 'gi');
    return html.replace(re, '<mark>$1</mark>');
  }

  function search(index, query) {
    const terms = query.toLowerCase().split(/\s+/).filter(Boolean);
    if (!terms.length) return { terms, results: [] };
    const results = index
      .filter((e) => terms.every((t) => e.hay.includes(t)))
      .map((e) => {
        let score = 0;
        const title = e.title.toLowerCase();
        const fn = e.fn.toLowerCase();
        terms.forEach((t) => {
          if (title.startsWith(t)) score += 14;
          else if (title.includes(t)) score += 10;
          if (fn.includes(t)) score += 8;
          if (e.crumb.toLowerCase().includes(t)) score += 2;
          if (e.text.toLowerCase().includes(t)) score += 1;
        });
        return { ...e, score };
      })
      .sort((a, b) => b.score - a.score)
      .slice(0, 30);
    return { terms, results };
  }

  /* ---------------------------------------------------------- boot */

  function init() {
    try {
      $$('[data-bind]').forEach((el) => (el.textContent = DOCS.meta[el.dataset.bind] || ''));
      document.title = `${DOCS.meta.title} ${DOCS.meta.subtitle}`;

      $('#docRoot').innerHTML = DOCS.sections.map(renderSection).join('');
      $('#nav').innerHTML = renderNav();
      $('#docFooter').innerHTML = `<span>${esc(DOCS.meta.footer)}</span><span>${esc(DOCS.meta.version)} · Updated ${esc(DOCS.meta.updated)}</span>`;

      setupInteractions();
      setupScrollSpy();
      setupSearch();

      if (location.hash) {
        const target = document.getElementById(decodeURIComponent(location.hash.slice(1)));
        if (target) requestAnimationFrame(() => target.scrollIntoView());
      }
    } catch (err) {
      var root = document.getElementById('docRoot');
      if (root) root.innerHTML = '<p style="padding:32px">Could not render the docs: ' + String(err && err.message ? err.message : err) + '</p>';
    }
  }

  /* ---------- drawer, theme, copy, previews, links */

  function setupInteractions() {
    const body = document.body;
    const menuBtn = $('#menuToggle');
    const setDrawer = (open) => {
      body.classList.toggle('nav-open', open);
      menuBtn.setAttribute('aria-expanded', String(open));
    };

    menuBtn.addEventListener('click', () => setDrawer(!body.classList.contains('nav-open')));
    $('#overlay').addEventListener('click', () => setDrawer(false));
    $('#searchShortcut').addEventListener('click', () => {
      setDrawer(true);
      setTimeout(() => $('#searchInput').focus(), 150);
    });

    $('#themeToggle').addEventListener('click', () => {
      const next = document.documentElement.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
      document.documentElement.setAttribute('data-theme', next);
      try { localStorage.setItem('manex-theme', next); } catch (err) {}
    });

    document.addEventListener('click', (e) => {
      const copy = e.target.closest('.copy-btn');
      if (copy) {
        const text = copy.closest('.code').querySelector('pre').innerText;
        const done = () => {
          copy.textContent = 'Copied';
          copy.classList.add('copied');
          setTimeout(() => { copy.textContent = 'Copy'; copy.classList.remove('copied'); }, 1500);
        };
        const fallback = () => {
          const ta = Object.assign(document.createElement('textarea'), { value: text });
          ta.setAttribute('readonly', '');
          ta.style.position = 'fixed';
          ta.style.left = '-9999px';
          document.body.appendChild(ta);
          ta.select();
          try { document.execCommand('copy'); done(); } catch (err) {}
          ta.remove();
        };
        if (navigator.clipboard && window.isSecureContext) {
          navigator.clipboard.writeText(text).then(done).catch(fallback);
        } else {
          fallback();
        }
        return;
      }

      const tab = e.target.closest('.type-tab');
      if (tab) {
        $$('.type-tab', tab.parentElement).forEach((t) => t.classList.toggle('is-active', t === tab));
        $(`#mail-${tab.dataset.target}`).innerHTML = renderMail(tab.dataset.mailType);
        return;
      }

      const sectionBtn = e.target.closest('.nav-section-btn');
      if (sectionBtn) {
        const wrap = sectionBtn.parentElement;
        if (e.target.closest('.chev')) {
          wrap.classList.toggle('is-open');
          wrap.dataset.manual = wrap.classList.contains('is-open') ? 'open' : 'closed';
          return;
        }
        wrap.classList.add('is-open');
        goTo(sectionBtn.dataset.goto);
        setDrawer(false);
        return;
      }

      const link = e.target.closest('a[href^="#"]');
      if (link) {
        const id = decodeURIComponent(link.getAttribute('href').slice(1));
        if (id === 'top') {
          e.preventDefault();
          window.scrollTo({ top: 0 });
          history.pushState(null, '', location.pathname);
          return;
        }
        if (document.getElementById(id)) {
          e.preventDefault();
          goTo(id);
          setDrawer(false);
        }
      }
    });

    document.addEventListener('input', (e) => {
      const ta = e.target.closest('[data-notif-target]');
      if (ta) document.getElementById(ta.dataset.notifTarget).textContent = ta.value.trim() || ' ';
    });

    document.addEventListener('keydown', (e) => {
      const typing = /^(INPUT|TEXTAREA|SELECT)$/.test(document.activeElement.tagName);
      if ((e.key === '/' && !typing) || (e.key.toLowerCase() === 'k' && (e.metaKey || e.ctrlKey))) {
        e.preventDefault();
        if (window.matchMedia('(max-width: 960px)').matches) setDrawer(true);
        $('#searchInput').focus();
      }
      if (e.key === 'Escape') setDrawer(false);
    });

    window.addEventListener('popstate', () => {
      const el = location.hash && document.getElementById(decodeURIComponent(location.hash.slice(1)));
      if (el) el.scrollIntoView();
    });
  }

  function goTo(id) {
    const el = document.getElementById(id);
    if (!el) return;
    if (location.hash !== `#${id}`) history.pushState(null, '', `#${id}`);
    el.scrollIntoView({ behavior: 'smooth', block: 'start' });
    if (el.classList.contains('topic')) {
      el.classList.remove('flash');
      void el.offsetWidth;
      el.classList.add('flash');
      setTimeout(() => el.classList.remove('flash'), 1400);
    }
  }

  /* ---------- scroll spy, progress bar, back to top */

  function setupScrollSpy() {
    const targets = $$('[data-spy]');
    const nav = $('#nav');
    const progress = $('#progress');
    const toTop = $('#toTop');
    let currentId = null;
    let ticking = false;

    toTop.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));

    function update() {
      ticking = false;
      const offset = parseInt(getComputedStyle(document.documentElement).getPropertyValue('--topbar-h'), 10) + 90;
      let active = targets[0];
      for (const el of targets) {
        if (el.getBoundingClientRect().top - offset <= 0) active = el;
        else break;
      }
      const atBottom = window.innerHeight + window.scrollY >= document.documentElement.scrollHeight - 4;
      if (atBottom) active = targets[targets.length - 1];

      const max = document.documentElement.scrollHeight - window.innerHeight;
      progress.style.transform = `scaleX(${max > 0 ? window.scrollY / max : 0})`;
      toTop.classList.toggle('show', window.scrollY > 600);

      if (!active || active.id === currentId) return;
      currentId = active.id;

      const section = active.closest('.doc-section');
      $$('.nav-section', nav).forEach((s) => {
        const isCurrent = section && s.dataset.section === section.id;
        s.classList.toggle('is-current', isCurrent);
        if (isCurrent) s.classList.add('is-open');
        else if (s.dataset.manual !== 'open') s.classList.remove('is-open');
      });

      $$('.nav-link.is-active', nav).forEach((l) => l.classList.remove('is-active'));
      const link = $(`.nav-link[data-nav="${CSS.escape(active.id)}"]`, nav);
      if (link) {
        link.classList.add('is-active');
        const nr = nav.getBoundingClientRect();
        const lr = link.getBoundingClientRect();
        if (lr.top < nr.top + 40 || lr.bottom > nr.bottom - 40) {
          nav.scrollTop += lr.top - nr.top - nr.height / 2;
        }
      }
    }

    const onScroll = () => {
      if (!ticking) {
        ticking = true;
        requestAnimationFrame(update);
      }
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    window.addEventListener('resize', onScroll);
    update();
  }

  /* ---------- search */

  function setupSearch() {
    const index = buildIndex();
    const input = $('#searchInput');
    const box = $('#searchResults');
    const nav = $('#nav');
    let activeIdx = -1;

    function render() {
      const q = input.value.trim();
      if (!q) {
        box.hidden = true;
        nav.hidden = false;
        box.innerHTML = '';
        return;
      }
      const { terms, results } = search(index, q);
      activeIdx = results.length ? 0 : -1;
      nav.hidden = true;
      box.hidden = false;
      box.innerHTML = results.length
        ? `<div class="search-meta">${results.length} result${results.length === 1 ? '' : 's'}</div>` +
          results
            .map((r, i) => `
              <button type="button" class="search-item${i === 0 ? ' is-active' : ''}" data-id="${esc(r.id)}">
                <span class="search-item-title">${markTerms(esc(r.title), terms)}</span>
                <span class="search-item-crumb">${esc(r.crumb)}${r.fn ? ` · ${markTerms(esc(r.fn), terms)}` : ''}</span>
                ${r.text ? `<span class="search-item-snippet">${snippet(r.text, terms)}</span>` : ''}
              </button>`)
            .join('')
        : `<div class="search-empty">No results for “${esc(q)}”.<br>Try a simpler word, like “mail”, “schedule” or “excel”.</div>`;
    }

    function choose(id) {
      input.value = '';
      render();
      document.body.classList.remove('nav-open');
      goTo(id);
    }

    function move(delta) {
      const items = $$('.search-item', box);
      if (!items.length) return;
      activeIdx = (activeIdx + delta + items.length) % items.length;
      items.forEach((el, i) => el.classList.toggle('is-active', i === activeIdx));
      items[activeIdx].scrollIntoView({ block: 'nearest' });
    }

    input.addEventListener('input', render);
    input.addEventListener('keydown', (e) => {
      if (e.key === 'ArrowDown') { e.preventDefault(); move(1); }
      else if (e.key === 'ArrowUp') { e.preventDefault(); move(-1); }
      else if (e.key === 'Enter') {
        const el = $$('.search-item', box)[activeIdx];
        if (el) choose(el.dataset.id);
      } else if (e.key === 'Escape') {
        input.value = '';
        render();
        input.blur();
      }
    });
    box.addEventListener('click', (e) => {
      const item = e.target.closest('.search-item');
      if (item) choose(item.dataset.id);
    });
  }

  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
  else init();
})();

}
