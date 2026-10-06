# TEMPLATE used by dag_creator_process_on_submission_v1.
# This file does not write DAG files to disk.
# Generated DAG files are saved to: <dags_folder>/ManEx/qa/

# Updated by aviral_tanwar 29_03_2026 } Added the new send mail function (which is class)... No Attachment
# Updated by aviral_tanwar 29_03_2026 } Added import pymysql
# Last Updated } Switched compiler boilerplate from ManEx v3 to ManEx v5

from airflow import DAG
from airflow.operators.python_operator import PythonOperator, BranchPythonOperator
from airflow.operators.bash import BashOperator
from airflow.models import Variable
from airflow.operators.trigger_dagrun import TriggerDagRunOperator
# -----------------------------------------------------------------
from ManEx.v5.database_connection_and_query_helpers.connections import connection_for_all_master
from ManEx.v5.database_connection_and_query_helpers.query_executor import query_executor
from ManEx.v5.functions import functions_for_manex

# -----------------------------------------------------------------

from datetime import datetime,timedelta,time,date
import time
import json
import requests
import pandas as pd
import numpy as np

import pymysql
# -----------------------------------------------------------------
# -----------------------------------------------------------------
# -----------------------------------------------------------------
# -----------------------------------------------------------------

def main_code(**kwargs):

    params = kwargs.get('dag_run').conf
    audit_id =  params['audit_id']                              
    form_id = params['form_id'] 
    url = params['url'] 

    if 'nc_id' in params:
        nc_id = params['nc_id'] 
        if nc_id == None:
            nc_id = 0
    else:
        nc_id = 0

    audit_id = int(audit_id)
    form_id = int(form_id)
    nc_id = int(nc_id)

    next_forms_dict = {}

    if 'conf' in params and params['conf']:
        try:
            conf = json.loads(params['conf'])
            if isinstance(conf, list):
                for item in conf:
                    form = item.get('next_form_id')
                    users = item.get('form_users', '')
                    next_forms_dict[form] = users
        except json.JSONDecodeError:
            pass  # Invalid JSON, ignore

    # -----------------------------------------------------------------------
    # -----------------------------------------------------------------------
    # -----------------------------------------------------------------------
    # -----------------------------------------------------------------------

    print("::group:: PARAMS =====")

    for key, value in params.items():
        print(f"{key}: {value}")
    print("NEXT FORMS DICT: ", next_forms_dict)

    print("::endgroup::")

    # -----------------------------------------------------------------------
    # -----------------------------------------------------------------------
    # -----------------------------------------------------------------------
    # -----------------------------------------------------------------------

    connection = connection_for_all_master(url)

    ManEx_query_executor = query_executor(connection)
    ManEx = functions_for_manex(connection, url, next_forms_dict)
    # -----------------------------------------------------------------------
    # -----------------------------------------------------------------------
    # -----------------------------------------------------------------------
    # -----------------------------------------------------------------------
# ---- DFOS DEVELOPER WRITES THE CODE FROM HERE!!!!
    # -----------------------------------------------------------------------

    connection.close()
    return "DesignX"



default_args={
    'owner': '',
    'retries': 0,
}

with DAG(
    dag_id= "automatic_dag_creation_process_on_submission_v1",
    default_args = default_args,
    schedule = None,
    catchup=False,
    max_active_runs=1,                                   
    concurrency=1,    
    tags=[""],
) as dag:

    first_task = PythonOperator(
        task_id="first_task",
        python_callable=main_code
    )