# Compiler runtime context

The insertion point is inside `main_code(**kwargs)` in `source/dag_compiler/automatic_dag_creation_process_on_submission_v1.py`.

These names already exist before the inserted code:

- `params`: `kwargs.get('dag_run').conf`
- `audit_id`: integer
- `form_id`: integer
- `url`: tenant URL from DAG-run configuration
- `nc_id`: integer, default `0`
- `next_forms_dict`: mapping derived from `params['conf']`
- `connection`: active tenant database connection
- `ManEx_query_executor`: `query_executor(connection)`
- `ManEx`: `functions_for_manex(connection, url, next_forms_dict)`
- imports: `datetime`, `timedelta`, `time`, `date`, `json`, `requests`, `pandas as pd`, `numpy as np`, and `pymysql`

The compiler adds four spaces to every line submitted by the frontend. Therefore `code` must start at column zero and must not be wrapped in `def main_code`, a DAG declaration, or a code fence.

The compiler owns `connection.close()` and `return "DesignX"`; do not repeat them.

Bot-user lookup, linked-audit assignment, and linked-audit validation are general validation before the developer marker. Do not re-implement `fetch_from_audits`, `users_func` for the bot user, `linked_main_audit_id` setup, or `if linked_main_audit_id == 0`. Start the snippet with a query on `{audit_id}`.

After that query, turning known user ids into emails is `ManEx_query_executor.users_func(user_id)`, not a SQL lookup on `users`.

