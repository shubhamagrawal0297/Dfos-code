# The code fetches the file path and based on the file path, it downloads the code.
# The code is then added with the boiler_plate (changed to compiler) and a dag is creaed or updated.

# Based on the dag id, find the file location of the dag and also fetch if the dag exists or not!!!
# If exist, change in that location, else create a new location

# Once it's done, deletes the file

# Created By Aviral_Tanwar 19_09_2025

# Updated by aviral_tanwar 29_03_2026 } Added the new send mail function (which is class)... No Attachment
# Updated by aviral_tanwar 29_03_2026 } Added import pymysql
# Last Updated } Trial DAG creator now wires generated DAGs to ManEx v5

from airflow import DAG
from airflow.operators.python_operator import PythonOperator, BranchPythonOperator
from airflow.operators.bash import BashOperator
from datetime import datetime, timedelta, time, date
from airflow.models import Variable

from ManEx.v5.database_connection_and_query_helpers.connections import connection_for_all_master
from dfos_api import DFOSAPI

import json
import pytz
import os
import re
import subprocess
import logging
import requests
import tempfile, subprocess
import shutil
import pymysql

from dotenv import load_dotenv

def fetch_vm_paths(var_name):
    try:
        load_dotenv("/var/ManEx/vm_paths.env")

        return os.getenv(var_name)

    except Exception as e:
        print("Error occured in the function fetch_vm_paths:- ", e)
        raise

def dags_basic_detail(url: str, dag_id: str) -> dict:
    """
    Fetch basic DAG details from Airflow REST API.
    
    Args:
        url (str): Base URL of the Airflow webserver
        dag_id (str): The DAG ID to query.
    
    Returns:
        dict: Parsed JSON response if success,
              {"error": "..."} if not found or request fails.
    """
    try:
        api_client = DFOSAPI(url)
        response = api_client.airflow_api_dag_basic_info(dag_id)

        if response.status_code == 200:
            print("✅ DAG found")
            data = response.json()
            return data
        else:
            print(f"⚠️ DAG fetch failed. Status Code: {response.status_code}")
            try:
                return response.json()  # usually {"detail": "...", "status": ...}
            except Exception:
                return {"error": f"Unexpected error with status {response.status_code}"}

    except requests.exceptions.RequestException as e:
        print(f"❌ Request error in dags_basic_detail: {e}")
        return {"error": str(e)}

    except Exception as e:
        print(f"❌ General error in dags_basic_detail: {e}")
        return {"error": str(e)}


def fetch_username(connection, user_id):
    try:
        cur = connection.cursor()

        sql_query = '''
            SELECT u.firstname, u.lastname
            FROM users AS u
            WHERE u.deleted_at = 0 and u.user_id = %s ;

'''
        # print("Debug:- ", sql_query)
        # print("debug:- ", user_id)

        cur.execute(sql_query, (user_id))
        result = cur.fetchall()
        # print("Result:- ", result )

        return result[0][0], result[0][1]
    
    except Exception as e:
        print("Error occured in the function fetch_username:- ", e)
        raise

def fetch_company_name(connection, company_id):
    try:
        cur = connection.cursor()

        sql_query = '''
            SELECT company_name
            FROM companies
            WHERE deleted_at = 0 and company_id = %s ;

'''
        cur.execute(sql_query, (company_id))
        result = cur.fetchall()
        return result[0][0]
    
    except Exception as e:
        print("Error occured in the function fetch_company_name:- ", e)
        raise

def create_directory_for_file(file_path):
    directory = os.path.dirname(file_path)
    print("Creating directory:- ", directory)
    if not os.path.exists(directory):
        try:
            subprocess.run(['sudo', 'mkdir', '-p', directory], check=True)
            print(f"Directory created: {directory}")
        except subprocess.CalledProcessError as e:
            print(f"Failed to create directory with sudo: {e}")
    else:
        print("Directory already exists.")


def download_file(excel_path, file_path):
    try:
        excel_url = excel_path
        print("Excel Url:- ", excel_url)

        response = requests.get(excel_url)
        response.raise_for_status()

        # Unique temp file; a fixed name under /tmp can be replaced by another user.
        with tempfile.NamedTemporaryFile(delete=False) as temp_file:
            temp_file.write(response.content)
            temp_path = temp_file.name

        # install keeps the file readable after a cross-filesystem copy as root
        subprocess.run(["sudo", "mkdir", "-p", os.path.dirname(file_path)], check=True)
        subprocess.run(["sudo", "install", "-m", "0644", temp_path, file_path], check=True)
        os.remove(temp_path)

        return f"File downloaded and saved to {file_path} (via sudo)"
    
    except requests.exceptions.RequestException as e:
        return f"Failed to download file: {e}"

def delete_file(file_path):
    try:
        logger = logging.getLogger(__name__)

        if os.path.exists(file_path):
            try:
                os.remove(file_path)
                logger.info(f"File {file_path} successfully deleted.")
            except PermissionError:
                logger.info(f"Permission denied for {file_path}, trying with sudo...")
                subprocess.run(['sudo', 'rm', '-f', file_path], check=True)
                logger.info(f"File {file_path} successfully deleted using sudo.")
        else:
            logger.warning(f"File {file_path} does not exist.")
    except Exception as e:
        logger.error(f"Error occurred while deleting file: {e}")
        raise

def fetch_the_code(var):
    try:
        with open(var, "r", encoding="utf-8") as f:
            temp = f.read()

        return temp
    except Exception as e:
        print("Error occured in the code fetch_code :- ", e)
        raise

def replace_dag_id(merged_code: str, new_dag_id: str) -> str:
    """
    Replace the first occurrence of dag_id="..." (or dag_id='...')
    anywhere (including inside `with DAG(...)` blocks).
    Keeps the original quote style.
    """

    # Match: dag_id = [optional f] "any chars until same quote"
    # Works across newlines as well.
    pattern = re.compile(r'(\bdag_id\s*=\s*)(?:f\s*)?([\'"])[^\'"]*\2', flags=re.DOTALL)

    def _repl(m: re.Match) -> str:
        before = m.group(1)      # 'dag_id = ' (with original spaces)
        quote  = m.group(2)      # original quote ' or "
        return f'{before}{quote}{new_dag_id}{quote}'

    new_code, n = pattern.subn(_repl, merged_code, count=1)

    if n == 0:
        # Optional: insert dag_id if it doesn't exist inside the first DAG(...) call
        # Find the first "with DAG(" block and inject dag_id as first kwarg.
        inject_pat = re.compile(r'(with\s+DAG\s*\(\s*)', flags=re.DOTALL)
        new_code, n2 = inject_pat.subn(rf'\1dag_id="{new_dag_id}", ', merged_code, count=1)
        if n2 == 0:
            raise ValueError("Could not locate dag_id or a DAG(...) block to inject into.")
    return new_code


def main_code(**kwargs):

    params = kwargs.get('dag_run').conf

    url = params['url'] 
    dag_id = params['php_dag_id']
    date = params['date']
    dfos_file_path = params['dfos_file_path']
    description = params['description']
    user_id = params['user_id']
    company_id = params['company_id']

    print("::group:: PARAMS =====")

    for key, value in params.items():
        print(f"{key}: {value}")

    print("::endgroup::")

    manex_path = fetch_vm_paths(var_name = "dags_folder")
    basic_compiler_for_scheduling_process = os.path.abspath(os.path.join(
        os.path.dirname(__file__),
        "..",
        "..",
        "compiler",
        "v1",
        "automatic_dag_creation_process_on_submission_v1.py",
    ))
    print("Compiler path:- ", basic_compiler_for_scheduling_process)

    attachments_path = fetch_vm_paths(var_name="attachments")
    code_donwloaded_file_path = f"{attachments_path}dag_creator_trial_v5/new_dag/{dag_id}.txt"

    # All generated DAGs go under ManEx/qa, never under access_control.
    new_file_dir = os.path.join(manex_path, "ManEx", "qa")
    print("NEW / UPDATED DAGS WILL BE SAVED IN:- ", new_file_dir)

    connection = connection_for_all_master(url)
    db_name = connection.db.decode()
    print("Database name:", db_name)

    ist = pytz.timezone('Asia/Kolkata')
    today = datetime.now(ist)

    firstname, lastname = fetch_username(connection, user_id)
    company_name = fetch_company_name(connection, company_id)
    company_name = company_name.lower().replace(" ", "_")

    print("The user id which has done the submission :- ", user_id)
    print("Name of the user:- ", firstname, lastname)
    print("Time when this code ran:- ", today)
    print("Company Name:- ", company_name)

    file_name = os.path.splitext(dfos_file_path.split("/")[-1])[0]

        
    if dag_id == file_name:
        print("DAG ID AND FILE NAME IS SAME!!!!")
    else:
        print("DAG ID AND FILE NAME IS NOT SAME!!!")
        
        connection.close()
        return "DesignX"

    dag_details = dags_basic_detail(url, dag_id)
    print("DAG Details:- ", dag_details)

    file_location_of_dag = dag_details.get('fileloc', None)
    print("File location of the dag:- ", file_location_of_dag)

    if file_location_of_dag is None:
        print("File location is None, downloading the file...")
        print(f"{firstname} {lastname} has created a NEW DAG {dag_id}")
        print("DAG FOLDER PATH :- ", new_file_dir + '/'+ dag_id)

        response = download_file(dfos_file_path, code_donwloaded_file_path)
        print("File download response:- ", response)

        create_directory_for_file(code_donwloaded_file_path)

        new_filename = f'{file_name}.py'
        new_path = os.path.join(new_file_dir, new_filename)

        create_directory_for_file(new_path)

        boilerplate_code = fetch_the_code(basic_compiler_for_scheduling_process)
        manex_code = fetch_the_code(code_donwloaded_file_path)

        indented_extra = "\n".join(("    " + line) if line.strip() else line for line in manex_code.splitlines())
        
        # 1) Inject extra_code right after the connection line, with indentation and markers
        anchor = '''
# ---- DFOS DEVELOPER WRITES THE CODE FROM HERE!!!!
'''
        if anchor in boilerplate_code:
            merged_code = boilerplate_code.replace(
                anchor,
                f"{anchor}\n\n"
                f"    # --- BEGIN injected code from file_path ---\n"
                f"{indented_extra}\n"
                f"    # --- END injected code from file_path ---\n",
                1
            )
        else:
            # If anchor not found, append at the end with markers (still indented for clarity)
            merged_code = (
                f"{boilerplate_code}\n\n"
                f"# --- BEGIN injected code from file_path (anchor not found; appended) ---\n"
                f"{manex_code}\n"
                f"# --- END injected code from file_path ---\n"
            )

        header_comment = (
            f"# {description}\n"
            f"# {user_id}_{firstname}_{lastname}_{date}\n"
        )

        merged_code = f"{header_comment}\n{merged_code}"

        # 2) Fix dag_id to a concrete string (no f-string). Handle optional f prefix.
        new_dag_id = dag_id  # or any computed string
        merged_code = replace_dag_id(merged_code, new_dag_id)

        def _replace_dag_id(m):
            before = m.group(1)           # 'dag_id = ' (with spaces preserved)
            quote = m.group(2)            # the quote used ' or "
            return f"{before}{quote}{new_dag_id}{quote}"
        
        merged_code, _ = re.subn(
            r'(dag_id\s*=\s*)([\'"])automatic_dag_creation_process_on_submission_v1\2',
            _replace_dag_id,
            merged_code,
            count=1
        )

        merged_code, _ = re.subn(
            r'(tags\s*=\s*)\[[^\]]*\]',
            rf'\1["{company_name}", "{date}", "{db_name}", "{firstname.lower()}_{lastname.lower()}"]',
            merged_code,
            count=1
        )

        merged_code, _ = re.subn(
            r"('owner'\s*:\s*)([\"']).*?\2",
            rf"\1'{firstname.lower()}_{lastname.lower()}'",
            merged_code,
            count=1
        )       

        # === 5) Atomic write with sudo fallback ===
        try:
            tmp_path = f"{new_path}.tmp"
            with open(tmp_path, "w", encoding="utf-8") as f:
                f.write(merged_code)
            os.replace(tmp_path, new_path)
            os.chmod(new_path, 0o640)

        except PermissionError:
            with tempfile.NamedTemporaryFile("w", delete=False, encoding="utf-8") as tf:
                tf.write(merged_code)
                local_tmp = tf.name

            target_dir = os.path.dirname(new_path)
            subprocess.run(["sudo", "mkdir", "-p", target_dir], check=True)
            subprocess.run(["sudo", "install", "-m", "0640", local_tmp, new_path], check=True)
            subprocess.run(["sudo", "chown", "airflow:airflow", new_path], check=True)
            os.unlink(local_tmp)
               
        delete_file(code_donwloaded_file_path)

        return new_path

    else:
        print("File location is NOT None, downloading the file...")
        print(f"{firstname} {lastname} has updated an EXISTING DAG :- ", dag_id)
        print("DAG FOLDER PATH :- ", new_file_dir + '/'+ dag_id)


        if new_file_dir in file_location_of_dag:
            print("The file is in the right Path i.e. inside the ManEx folder and hence we can directly update the file there.")

            new_path = file_location_of_dag

        else:
            print("The file is NOT in the right Path i.e. it is NOT inside the ManEx folder and hence we need to move it to the ManEx folder and then update it.")

            new_filename = f'{file_name}.py'  
            new_path = os.path.join(new_file_dir, new_filename)

            create_directory_for_file(new_path)

            if os.path.exists(new_path):
                print("❌ Destination already exists, not overwriting:", new_path)
            else:
                try:
                    # try normal move first
                    shutil.move(file_location_of_dag, new_path)
                    print("✅ File moved successfully")
                except PermissionError:
                    # fallback: sudo move (if airflow user doesn't have permission)
                    try:
                        subprocess.run(["sudo", "mv", file_location_of_dag, new_path], check=True)
                        print("✅ File moved successfully using sudo mv")
                    except subprocess.CalledProcessError as e:
                        print("❌ Failed to move file with sudo mv:", e)

        response = download_file(dfos_file_path, code_donwloaded_file_path)
        print("File download response:- ", response)

        create_directory_for_file(code_donwloaded_file_path)

        boilerplate_code = fetch_the_code(basic_compiler_for_scheduling_process)
        manex_code = fetch_the_code(code_donwloaded_file_path)

        indented_extra = "\n".join(("    " + line) if line.strip() else line for line in manex_code.splitlines())

        # 1) Inject extra_code right after the connection line, with indentation and markers
        anchor = '''
# ---- DFOS DEVELOPER WRITES THE CODE FROM HERE!!!!
'''
        if anchor in boilerplate_code:
            merged_code = boilerplate_code.replace(
                anchor,
                f"{anchor}\n\n"
                f"    # --- BEGIN injected code from file_path ---\n"
                f"{indented_extra}\n"
                f"    # --- END injected code from file_path ---\n",
                1
            )
        else:
            # If anchor not found, append at the end with markers (still indented for clarity)
            merged_code = (
                f"{boilerplate_code}\n\n"
                f"# --- BEGIN injected code from file_path (anchor not found; appended) ---\n"
                f"{manex_code}\n"
                f"# --- END injected code from file_path ---\n"
            )


        header_comment = (
            f"# {description}\n"
            f"# {user_id}_{firstname}_{lastname}_{date}\n"
        )

        merged_code = f"{header_comment}\n{merged_code}"

        # 2) Fix dag_id to a concrete string (no f-string). Handle optional f prefix.
        new_dag_id = dag_id  # or any computed string
        merged_code = replace_dag_id(merged_code, new_dag_id)

        def _replace_dag_id(m):
            before = m.group(1)           # 'dag_id = ' (with spaces preserved)
            quote = m.group(2)            # the quote used ' or "
            return f"{before}{quote}{new_dag_id}{quote}"

        merged_code, _ = re.subn(
            r'(dag_id\s*=\s*)(?:f\s*)?([\'"])[^\'"]+\2',
            _replace_dag_id,
            merged_code,
            count=1
        )

        merged_code, _ = re.subn(
            r'(tags\s*=\s*)\[[^\]]*\]',
            rf'\1["{company_name}", "{date}", "{db_name}", "{firstname.lower()}_{lastname.lower()}"]',
            merged_code,
            count=1
        )

        merged_code, _ = re.subn(
            r"('owner'\s*:\s*)([\"']).*?\2",
            rf"\1'{firstname.lower()}_{lastname.lower()}'",
            merged_code,
            count=1
        )

        # === 5) Atomic write with sudo fallback ===
        try:
            tmp_path = f"{new_path}.tmp"
            with open(tmp_path, "w", encoding="utf-8") as f:
                f.write(merged_code)
            os.replace(tmp_path, new_path)
            os.chmod(new_path, 0o640)

        except PermissionError:
            with tempfile.NamedTemporaryFile("w", delete=False, encoding="utf-8") as tf:
                tf.write(merged_code)
                local_tmp = tf.name

            target_dir = os.path.dirname(new_path)
            subprocess.run(["sudo", "mkdir", "-p", target_dir], check=True)
            subprocess.run(["sudo", "install", "-m", "0640", local_tmp, new_path], check=True)
            subprocess.run(["sudo", "chown", "airflow:airflow", new_path], check=True)
            os.unlink(local_tmp)
               
        delete_file(code_donwloaded_file_path)

        return new_path


# -------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
# The following code is a mandatory structure for defining an Airflow DAG. It contains essential configurations for Airflow to recognize and manage this workflow.
# -------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
default_args = {
    'owner': 'aviral_tanwar',
    'retries': 0,
}

with DAG(
    dag_id='dag_creator_process_on_submission_v1',
    default_args=default_args,
    schedule=None,
    catchup=False,
    max_active_runs=1,
    concurrency=1,
    tags=["aviral_tanwar", "dag_creator"],
) as dag:

    select_mysql = PythonOperator(
        task_id="select",
        python_callable=main_code
    )

    git_push_task = BashOperator(
        task_id="git_push_to_github",
        bash_command="""
set -e

NEW_PATH="{{ ti.xcom_pull(task_ids='select') }}"
echo "New DAG path: $NEW_PATH"

source /var/ManEx/vm_paths.env
echo "Using DAG folder: $dags_folder"

# Read Git credentials
GIT_TOKEN="$(tr -d '\r\n' < /var/ManEx/git_creds/git_token_1)"
GIT_USERNAME="$(tr -d '\r\n' < /var/ManEx/git_creds/git_username_1)"

cd "$dags_folder"

git config user.name "${GIT_USERNAME}"
git config user.email "bot_enginer@dfos.ai"

# add only the newly created file
git add "$NEW_PATH"

git commit -m "Auto DAG creation commit" || echo "Nothing to commit"

REMOTE_URL="$(git config --get remote.origin.url)"
CLEAN_URL="${REMOTE_URL#https://}"

git -c credential.helper= push "https://${GIT_USERNAME}:${GIT_TOKEN}@${CLEAN_URL}" main
"""
    )

    select_mysql >> git_push_task