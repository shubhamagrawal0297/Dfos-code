"""Excel / data-model function: manage_data_in_data_model."""

from datetime import datetime, timedelta, timezone, date
import base64
import calendar
import copy
import json
import os
import subprocess
import tempfile
from urllib.parse import urlparse

import pandas as pd
import requests

from ManEx.v5.database_connection_and_query_helpers.connections import (
    connection_for_data_model,
    connection_for_iot_data_transformation,
)
from ManEx.v5.mail_report_excel_and_data_models.smtp import smtp_senders as bot_func_v2



class ManageDataInDataModelMixin:
    def manage_data_in_data_model(self, query_result,table, column_mapping, bot_user_id = None, basis = None, action = None, reference_column_name = None, reference_column_value = None):
        try:

            connection = self.connection
            url = self.url
            next_form_dict = self.next_forms_dict

            # ---------- Normalize query_result ----------
            if isinstance(query_result, list):
                query_result = query_result[0] if query_result else {}
            if not isinstance(query_result, dict):
                print("Error: query_result must be dict or list[dict]")
                raise

            # ---------- Resolve audit_id ----------
            if query_result.get("audit_id"):
                audit_id = query_result["audit_id"]
            elif query_result.get("fvf_main_audit_id"):
                audit_id = query_result["fvf_main_audit_id"]
            else:
                print("Error Audit Id Not Found!!!")
                raise

            # define excel_path upfront
            excel_path = query_result.get("excel_path", None)

            crud_dict = {
                "insert": {
                    "form_submission": audit_id,
                    "excel_in_form": {
                        "excel_path": excel_path,
                        "reference_audit_id" : audit_id
                    }
                },
                "update": {
                    "form_submission": {
                        "audit_id": audit_id,
                        "reference_column_name": reference_column_name
                    },
                    "excel_in_form": {
                        "excel_path": excel_path,
                        "reference_column_name": reference_column_name,
                        "reference_audit_id" : audit_id
                    }
                }
            }


            print("Audit_id:- ", audit_id)

            if audit_id != 0:
                module_id, linked_main_audit_id, audit_user_id  = self.fetch_from_audits(connection, audit_id)

                if linked_main_audit_id == 0:
                    linked_main_audit_id = audit_id

            # authorization, email_next = self.users_func(connection, bot_user_id)

            # ----------------------------
            # 🧩 5️⃣ Handle basis / value mapping
            # ----------------------------
            action_key = (action or "").lower()
            inner_dict = crud_dict.get(action_key)

            if not inner_dict:
                print("Error Unsupported basis. Available:", list(crud_dict.keys()))
                raise

            basis_key = (basis or "").lower()
            if basis_key in inner_dict:

                basis_id = inner_dict[basis_key]
                print(f"Action:- {action_key} and Basis :- {basis_id}")

                if basis_key.lower() == "form_submission" and action_key.lower() == "insert":

                    if isinstance(column_mapping, dict):
                        df = pd.DataFrame([column_mapping])
                    elif isinstance(column_mapping, list):
                        # If it's a list of dicts
                        df = pd.DataFrame(column_mapping)
                    else:
                        print("Unsupported type for column_mapping:", type(column_mapping))
                        df = pd.DataFrame()
                        raise

                    print("✅ Column Mapping DataFrame:\n", df)

                    start_id, end_id = self.insert_data_into_table(url, df, column_mapping, table, audit_id)
                    print("Data Inserted with start id :- ", start_id, " and end id :- ", end_id)

                    return start_id, end_id

                elif basis_key.lower() == "excel_in_form" and action_key.lower() == "update":


                    file_path = f"//home/airflowdfos/attachments/ManEx/manage_data_in_data_model/{module_id}/{excel_path}"

                    self.create_directory_for_file(file_path)

                    response = self.download_file(excel_path, file_path, url)

                    # ext = os.path.splitext(file_path)[1].lower()
                    # if ext == '.csv':
                    #     df = pd.read_csv(file_path, header=0)
                    # elif ext in ['.xlsx', '.xls']:
                    #     df = pd.read_excel(file_path, engine='openpyxl', header=0)
                    # else:
                    #     self.delete_file(file_path)
                    #     print("Error 404:- FIle format is wrong!!!")
                    #     raise 

                    ext = os.path.splitext(file_path)[1].lower()
                    if ext == '.csv':
                        df = pd.read_csv(file_path, header=0)
                    elif ext == ".xlsx":
                        df = pd.read_excel(file_path, engine="openpyxl", header=0)

                    elif ext == ".xls":
                        df = pd.read_excel(file_path, engine="xlrd", header=0)  # requires xlrd==1.2.0
                    else:
                        self.delete_file(file_path)
                        print("Error 404:- FIle format is wrong!!!")
                        raise


                    self.delete_file(file_path) 

                    now_ist = datetime.utcnow() + timedelta(hours=5, minutes=30)

                    df2 = df[list(column_mapping.keys())].rename(columns=column_mapping)

                    ref_audit_id = crud_dict["update"]["excel_in_form"].get("reference_audit_id", audit_id)
                    df2["reference_audit_id"] = ref_audit_id

                    ref_col = crud_dict["update"]["excel_in_form"]["reference_column_name"]

                    if ref_col not in df2.columns:
                        # If ref_col was an Excel column name, try to map back
                        # otherwise raise a clear error
                        raise ValueError(f"Reference column '{ref_col}' not found in mapped dataframe columns: {list(df2.columns)}")

                    update_ids = []
                    start_id = None
                    end_id = None

                    with connection.cursor() as cur:

                        try:
                            connection.autocommit(True)
                        except Exception:
                            pass

                        for i, row in df2.iterrows():
                            ref_val = row.get(ref_col, None)
                            ref_aid = row.get("reference_audit_id", None)

                            # If ref value missing, treat as insert (new record)
                            if ref_val is None or (isinstance(ref_val, float) and pd.isna(ref_val)):
                                print(f"[INSERTION] Row {i+1}: missing {ref_col}; will insert into '{table}'.")
                                continue

                            # Check DB for existence on (reference_column_name, reference_audit_id)
                            sql_check = f"SELECT id FROM {table} WHERE {ref_col} = %s and deleted_at = 0 LIMIT 1;"
                            cur.execute(sql_check, (ref_val))

                            exists = cur.fetchone() 

                            row_df = df2.loc[[i]].copy()

                            if exists:

                                if isinstance(exists, (tuple, list)):
                                    record_id = exists[0]
                                elif isinstance(exists, dict):
                                    record_id = exists.get("id")
                                else:  # likely int
                                    record_id = exists

                                print(f"[UPDATION] Row {i+1}: {ref_col}={ref_val}, id = {record_id} reference_audit_id={ref_aid} exists in '{table}'.")

                                row_df["updated_at"] = now_ist

                                update_id_temp = self.update_data_into_table(url, row_df, column_mapping, table, record_id)

                                update_ids.append(update_id_temp)


                            else:
                                print(f"[INSERTION] Row {i+1}: {ref_col}={ref_val}, reference_audit_id={ref_aid} not found in '{table}'.")   

                                row_df["created_at"] = now_ist

                                start_id_temp, end_id_temp = self.insert_data_into_table(url, row_df, column_mapping, table, ref_aid)     

                                # add minimal logic for start/end tracking
                                if start_id is None:
                                    start_id = start_id_temp
                                end_id = end_id_temp  # always keep last end_id

                    # ✅ return values at the end of loop
                    return start_id, end_id, update_ids

                elif basis_key.lower() == "form_submission" and action_key.lower() == "update":

                    print("Updating the Data Model from Form Submission!!!")

                    if not reference_column_name or not reference_column_value:
                        print("Error Reference Column Name or Reference Column Value Not Found!!!")
                        raise
                    if len(reference_column_name) != len(reference_column_value):
                        print("Error: reference_column_name and reference_column_value must have the SAME length!")
                        raise

                    # Build WHERE safely
                    conditions = [f"{name} = %s" for name in reference_column_name]
                    conditions.append("deleted_at = 0")
                    where_clause = " AND ".join(conditions)
                    sql_query = f"""
                        SELECT id
                        FROM {table}
                        WHERE {where_clause};
                    """
                    params = tuple(reference_column_value)

                    print("✅ Safe SQL Query:")
                    print(sql_query)
                    print("✅ Parameters:", params)

                    with connection.cursor() as cur:
                        cur.execute(sql_query, params)
                        exists = cur.fetchall()

                    # Normalize column_mapping into a single-row dict
                    if isinstance(column_mapping, dict):
                        row_payload = column_mapping.copy()
                    elif isinstance(column_mapping, list) and column_mapping and isinstance(column_mapping[0], dict):
                        row_payload = column_mapping[0].copy()
                    else:
                        raise TypeError("column_mapping must be dict or list[dict] with at least one dict")

                    # Define IST timestamp for this branch
                    now_ist = datetime.utcnow() + timedelta(hours=5, minutes=30)

                    # Stamp fields if absent
                    row_payload.setdefault("updated_at", now_ist)
                    row_payload.setdefault("reference_audit_id", audit_id)

                    df = pd.DataFrame([row_payload])

                    if exists:
                        update_ids = []
                        start_id = None
                        end_id = None

                        for record in exists:
                            if isinstance(record, (tuple, list)):
                                record_id = record[0]
                            elif isinstance(record, dict):
                                record_id = record.get("id")
                            else:
                                record_id = record

                            print(f"[UPDATION] Record id = {record_id} exists in '{table}'.")
                            update_id_temp = self.update_data_into_table(url, df, column_mapping, table, record_id)
                            update_ids.append(update_id_temp)

                        return start_id, end_id, update_ids

                    else:
                        print("Error No matching records found for update.")
                        raise


            else:
                print("Error No action chosen!!!")
                raise


        except Exception as e:
            print("Error occured in the function manage_data_in_data_model :- ", e)
            raise e
