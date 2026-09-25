# Repository and VM path map

The knowledge base mirrors the logical code structure, not necessarily the physical mount point on a VM.

These Airflow-VM paths were recorded on 2026-09-21 from `/var/ManEx/vm_paths.env` and the live `_new` DAG-creator pair.

| Knowledge-base path | Runtime/import meaning | VM path |
|---|---|---|
| `source/ManEx/v5/` | Python package imported as `ManEx.v5` | `/home/airflow/airflow/airflow-env/lib/python3.10/site-packages/ManEx/v5/` |
| `source/dag_compiler/automatic_dag_creation_process_on_submission_v1.py` | compiler template | `/home/airflow/airflow/dags/universal_standard_bots/automatic_dag_creation_for_access_control_new/compiler/v1/automatic_dag_creation_process_on_submission_v1.py` |
| `source/dag_compiler/dag_creator_process_on_submission_v1.py` | process that injects submitted frontend code | `/home/airflow/airflow/dags/universal_standard_bots/automatic_dag_creation_for_access_control_new/trial/v1/dag_creator_process_on_submission_v1.py` |
| generated DAG destination | compiler comment says `<dags_folder>/ManEx/qa/` | `/home/airflow/airflow/dags/ManEx/qa/` |

Related env values from `/var/ManEx/vm_paths.env`:

- `dags_folder=/home/airflow/airflow/dags/`
- `manex_folder=/home/airflow/airflow/airflow-env/lib/python3.10/site-packages/ManEx/`
- `attachments=/home/airflowdfos/attachments/`

Paths are metadata for generation and explanation only. The OpenAI API does not read those VM directories directly.

The DfOS VM sends prompts to OpenAI. The Airflow VM is not contacted during generation. Existing DfOS submission logic later receives the reviewed `code` and performs its normal DAG-creation flow.
