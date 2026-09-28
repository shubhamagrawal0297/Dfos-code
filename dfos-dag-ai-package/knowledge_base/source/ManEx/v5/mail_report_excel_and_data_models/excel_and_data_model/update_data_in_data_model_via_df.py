"""Excel / data-model function: update_data_in_data_model_via_df."""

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



class UpdateDataInDataModelViaDfMixin:
    def update_data_in_data_model_via_df(self,  query_result, df, table, column_mapping, basis, action, reference_column_name):
        try:

            now_ist = datetime.utcnow() + timedelta(hours=5, minutes=30)

            connection = self.connection
            url = self.url
            next_form_dict = self.next_forms_dict

            if isinstance(query_result, list):
                query_result = query_result[0]

                if query_result.get("audit_id"):
                    audit_id = query_result["audit_id"]
                elif query_result.get("fvf_main_audit_id"):
                    audit_id = query_result["fvf_main_audit_id"]
                else:
                    print("Error Audit Id Not Found!!!")
                    raise

                if query_result.get("excel_path"):
                    excel_path = query_result.get("excel_path")
                else:
                    print("Error Excel Path Not Found!!!")
                    raise

            elif isinstance(query_result, dict):

                if query_result.get("audit_id"):
                    audit_id = query_result["audit_id"]
                elif query_result.get("fvf_main_audit_id"):
                    audit_id = query_result["fvf_main_audit_id"]
                else:
                    print("Error Audit Id Not Found!!!")
                    raise

                if query_result.get("excel_path"):
                    excel_path = query_result.get("excel_path")
                else:
                    print("Error Excel Path Not Found!!!")
                    raise

            print("Audit_id:- ", audit_id)


            ref_audit_id = audit_id
            df["reference_audit_id"] = ref_audit_id

            if isinstance(reference_column_name, str):
                ref_cols = [reference_column_name]
            elif isinstance(reference_column_name, (list, tuple, set)):
                ref_cols = list(reference_column_name)
            else:
                raise TypeError("reference_column_name must be str or list[str]")


            # --- Handle reference columns dynamically from query_result ---
            row0 = query_result[0] if isinstance(query_result, list) and len(query_result) > 0 else query_result

            if not isinstance(row0, (dict, list)):
                raise TypeError("query_result must be a dict or list[dict]")

            # If query_result is a dict → single set of reference values
            # If it's a list[dict] → multiple rows corresponding to df rows
            for col in ref_cols:
                if col not in df.columns:
                    # Case 1: query_result is a list and length matches df
                    if isinstance(query_result, list) and len(query_result) == len(df):
                        df[col] = [qr.get(col, None) if isinstance(qr, dict) else None for qr in query_result]

                    # Case 2: query_result is a single dict
                    elif isinstance(query_result, dict) and col in query_result:
                        df[col] = query_result[col]

                    # Fallback (column not present in query_result)
                    else:
                        df[col] = None


            update_ids = []
            start_id = None
            end_id = None  

            with connection.cursor() as cur:

                try:
                    connection.autocommit(True)
                except Exception:
                    pass


                for i, row in df.iterrows():

                    # Build effective reference keys: provided keys + reference_audit_id (to avoid collisions)
                    if isinstance(reference_column_name, str):
                        ref_cols_eff = [reference_column_name]
                    else:
                        ref_cols_eff = list(reference_column_name)
                    if "reference_audit_id" not in ref_cols_eff:
                        ref_cols_eff.append("reference_audit_id")

                    where_parts = []
                    values = []
                    has_null_key = False

                    for col in ref_cols_eff:
                        val = row[col] if col in row else None
                        # Treat NaN as None
                        if val is None or (isinstance(val, float) and val != val):
                            has_null_key = True
                        else:
                            where_parts.append(f"`{col}` = %s")
                            values.append(val)

                    # If any reference key is NULL → do nothing for this row
                    if has_null_key:
                        print(f"[SKIP] Row {i+1}: one or more reference keys are NULL/NaN; no INSERT/UPDATE performed.")
                        continue

                    # Proceed only when all keys are non-null
                    where_conditions = " AND ".join(where_parts)
                    sql_check = f"SELECT id FROM {table} WHERE {where_conditions} AND deleted_at = 0 ORDER BY id DESC LIMIT 1;"

                    print("SQL Query :- ", sql_check)
                    print("Values being passed :- ", tuple(values))

                    cur.execute(sql_check, tuple(values))
                    exists = cur.fetchone()
                    row_df = df.loc[[i]].copy()

                    if exists:

                        if isinstance(exists, (tuple, list)):
                            record_id = exists[0]
                        elif isinstance(exists, dict):
                            record_id = exists.get("id")
                        else:  # likely int
                            record_id = exists

                        print(f"[UPDATION] Row {i+1}: id = {record_id} reference_audit_id={audit_id} exists in '{table}'.")

                        row_df["updated_at"] = now_ist

                        update_id_temp = self.update_data_into_table(url, row_df, column_mapping, table, record_id)

                        update_ids.append(update_id_temp)


                    else:
                        print(f"[INSERTION] Row {i+1}:  reference_audit_id={audit_id} not found in '{table}'.")   

                        row_df["created_at"] = now_ist

                        start_id_temp, end_id_temp = self.insert_data_into_table(url, row_df, column_mapping, table, audit_id)     

                        # add minimal logic for start/end tracking
                        if start_id is None:
                            start_id = start_id_temp
                        end_id = end_id_temp  # always keep last end_id


            print("Data Updated with start id :- ", start_id, " and end id :- ", end_id)
            print("Update IDs :- ", list(set(update_ids)))

            return start_id, end_id, list(set(update_ids))

        except Exception as e:
            print("Error occured in the function update_data_in_data_model_via_df :- ", e)
            raise e
