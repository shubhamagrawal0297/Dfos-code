"""Excel / data-model function: crud_data_model."""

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



class CrudDataModelMixin:
    def crud_data_model(self,table_name, df = None, operation = "read",reference_column_name = None, condition_column_name = None, condition_column_value = None, values_to_show = None):

        """
    CRUD utility for data_model tables.

    Parameters
    ----------
    table_name : str
        Target table name.
    df : pandas.DataFrame | None
        Payload for insert/update. If provided, must contain 'reference_audit_id'.
    operation : str
        One of: "read", "insert", "update", "delete".
    reference_column_name : list[str] | str | None
        Reference column(s) used in UPDATE/DELETE filters. (List for multiple conditions)
    condition_column_name : list[str] | str | None
        Column(s) to filter on in READ/DELETE. (List for multiple conditions)
    condition_column_value : list[Any] | Any | None
        Value(s) corresponding to condition_column_name. Must match 1:1.
    values_to_show : list[str] | str | None
        Columns to SELECT in READ. If None -> "*". If list -> joined by commas.

    Notes
    -----
    - This function prints "WORKING FOR <OP>" when a valid operation is chosen.
    - On invalid operation, prints "OPERATION IS WRONG!!!" and raises.
    - In READ, builds a dynamic WHERE clause using the lists provided.
            """
        try:

            connection_write = connection_for_data_model(self.url)
            cur_write = connection_write.cursor()

            if df is not None and not df.empty:
                if "reference_audit_id" not in df.columns:
                    raise ValueError("❌ Missing required column 'reference_audit_id' in DataFrame.")
                else:
                    print("DataFrame validated — contains 'reference_audit_id'.")


            operations_dict = {
            "read": {
                "condition_column_name": condition_column_name,
                "condition_column_value": condition_column_value,
                "values_to_show": values_to_show,
                "table": table_name,
            },
            "insert": {
                "table": table_name,
            },
            "update": {
                "table": table_name,
                "reference_column_name": reference_column_name,
            },
            "delete": {
                "table": table_name,
                "condition_column_name": condition_column_name,
                "condition_column_value": condition_column_value,
            },
        }


            op = (operation or "").lower()

            if op in operations_dict:
                print(f"WORKING FOR {op.upper()}")

                if op == "read":

                    op_data = operations_dict[op]
                    temp = op_data.get("values_to_show")
                    cond_cols = op_data.get("condition_column_name")
                    cond_vals = op_data.get("condition_column_value")
                    table = str(op_data.get("table"))

                    if temp is None or (isinstance(temp, str) and not temp.strip()):
                        temp =  "*"
                    if isinstance(temp, (list, tuple)):
                        temp = ", ".join(str(x) for x in temp)

                    if cond_cols and len(cond_cols) != len(cond_vals):
                        raise ValueError("condition_column_name and condition_column_value length mismatch")

                    # Build dynamic WHERE: "<col> = %s" for each provided condition
                    where_parts = []
                    params = []

                    for c, v in zip(cond_cols, cond_vals):
                        where_parts.append(f"{c} = %s")
                        params.append(v)

                    # Always add "deleted_at = 0" to the filter
                    where_parts.append("deleted_at = 0")

                    where_clause = " AND ".join(where_parts) if where_parts else "deleted_at = 0"

                    query = f"""
                        SELECT {temp}
                        FROM {table}
                        WHERE {where_clause};
                    """

                    with connection_write.cursor(pymysql.cursors.DictCursor) as cur_write:
                        # Debug prints (as requested)
                        print("Debugging 1 (Once tested, inform DFOS to not print this anymore!!!) :- ", query)
                        print("Debugging 2 (Once tested, inform DFOS to not print this anymore!!!) :- ", params)

                        cur_write.execute(query, tuple(params))
                        result = cur_write.fetchall()

                        print("Data fetched successfully ->", result)
                        return result

                elif op == 'insert':
                    if df is not None and not df.empty:
                        # Ensure created_at column exists
                        if "created_at" not in df.columns:
                            print("🕒 Adding 'created_at' column with current time (IST)...")
                            now_ist = datetime.utcnow() + timedelta(hours=5, minutes=30)
                            df["created_at"] = now_ist
                        else:
                            print("DataFrame validated — contains 'created_at'.")

                    op_data = operations_dict[op]
                    table = op_data.get("table")

                    # --- Clean and prepare DataFrame ---
                    df.columns = [str(col).strip().replace('\xa0', ' ') for col in df.columns]

                    # Replace NaN with None so they become NULL in SQL
                    insert_values = [
                        tuple(None if (pd.isna(x)) else x for x in row)
                        for row in df.itertuples(index=False, name=None)
                    ]

                    cols = list(df.columns)
                    placeholders = ", ".join(["%s"] * len(cols))
                    col_names = ", ".join([f"`{c}`" for c in cols])

                    query = f"""
                        INSERT INTO {table} ({col_names})
                        VALUES ({placeholders});
                    """

                    with connection_write.cursor(pymysql.cursors.DictCursor) as cur_write:
                        print("Debugging 3 (Once tested, inform DFOS to not print this anymore!!!) :- ", query)
                        print("Debugging 4 (Once tested, inform DFOS to not print this anymore!!!) :- ", f"Rows to insert -> {len(insert_values)}")

                        cur_write.executemany(query, insert_values)
                        connection_write.commit()

                        first_id = cur_write.lastrowid
                        rows_inserted = cur_write.rowcount

                        start_id = first_id if rows_inserted > 0 else None
                        end_id = (first_id + rows_inserted - 1) if rows_inserted > 0 else None

                        print(f"✅ Inserted {rows_inserted} rows into {table}")
                        print(f"🧾 Start ID: {start_id}, End ID: {end_id}")

                        return start_id, end_id


                elif op == "update":
                    op_data = operations_dict[op]
                    table   = op_data.get("table")
                    ref_cols = op_data.get("reference_column_name")

                    if df is None or df.empty:
                        print("⚠️ No DataFrame provided for update operation.")
                        return None, None, []

                    if not ref_cols:
                        raise ValueError("❌ 'reference_column_name' must be provided for update operation.")
                    if isinstance(ref_cols, str):
                        ref_cols = [ref_cols]

                    # ensure ref cols exist
                    missing_ref = [c for c in ref_cols if c not in df.columns]
                    if missing_ref:
                        raise ValueError(f"Missing reference columns in df: {missing_ref}")

                    print(f"🔍 Dynamic UPDATE on `{table}` using refs: {ref_cols}")

                    cols_to_fetch = ", ".join([f"`{c}`" for c in ref_cols] + ["`id`"])
                    query_existing = f"SELECT {cols_to_fetch} FROM `{table}` WHERE deleted_at = 0;"
                    existing_df = pd.read_sql(query_existing, connection_write)

                    # ✅ If table is empty, perform insert and also return inserted IDs as updated_ids
                    if existing_df.empty:
                        print("📄 No existing, treating all as inserts.")
                        ins_start_id, ins_end_id = self.crud_data_model(
                            table_name=table,
                            df=df,
                            operation="insert",
                        )
                        ins_ids = (
                            list(range(ins_start_id, ins_end_id + 1))
                            if (ins_start_id is not None and ins_end_id is not None and ins_end_id >= ins_start_id)
                            else []
                        )
                        return ins_start_id, ins_end_id, ins_ids

                    # robust keys (fillna, strip)
                    def _norm_frame_keys(frame, cols):
                        tmp = frame[cols].copy()
                        for c in cols:
                            tmp[c] = tmp[c].astype(str).fillna("").str.strip()
                        return tmp.astype(str).agg("__".join, axis=1)

                    df_keys       = _norm_frame_keys(df, ref_cols)
                    existing_keys = _norm_frame_keys(existing_df, ref_cols)
                    df["__key__"] = df_keys
                    existing_df["__key__"] = existing_keys

                    id_map = dict(zip(existing_df["__key__"], existing_df["id"]))

                    to_update = df[df["__key__"].isin(existing_df["__key__"])]
                    to_insert = df[~df["__key__"].isin(existing_df["__key__"])]

                    print(f"🟢 insert={len(to_insert)} | 🔵 update={len(to_update)}")

                    start_id = end_id = None
                    updated_ids = []

                    # ✅ Inserts (and treat them as affected IDs too)
                    if not to_insert.empty:
                        if "created_at" not in to_insert.columns:
                            now_ist = datetime.utcnow() + timedelta(hours=5, minutes=30)
                            to_insert = to_insert.copy()
                            to_insert["created_at"] = now_ist

                        ins_start_id, ins_end_id = self.crud_data_model(
                            table_name=table,
                            df=to_insert.drop(columns=["__key__"], errors="ignore"),
                            operation="insert",
                        )

                        # carry forward overall range
                        if ins_start_id is not None:
                            start_id = ins_start_id if start_id is None else min(start_id, ins_start_id)
                        if ins_end_id is not None:
                            end_id = ins_end_id if end_id is None else max(end_id, ins_end_id)

                        # add inserted IDs into updated_ids
                        if ins_start_id is not None and ins_end_id is not None and ins_end_id >= ins_start_id:
                            updated_ids.extend(list(range(ins_start_id, ins_end_id + 1)))

                    # Updates
                    if not to_update.empty:
                        now_ist = datetime.utcnow() + timedelta(hours=5, minutes=30)
                        # don’t update id/created_at/__key__
                        skip_cols = set(ref_cols + ["__key__", "id"])
                        update_cols = [c for c in df.columns if c not in skip_cols]

                        with connection_write.cursor(pymysql.cursors.DictCursor) as cur_write:
                            for _, row in to_update.iterrows():
                                set_clause = ", ".join([f"`{col}`=%s" for col in update_cols] + ["`updated_at`=%s"])
                                where_clause = " AND ".join([f"`{col}`=%s" for col in ref_cols])
                                sql = f"UPDATE `{table}` SET {set_clause} WHERE {where_clause};"

                                # convert NaN->None for params
                                set_params = [(None if (pd.isna(row[col])) else row[col]) for col in update_cols] + [now_ist]
                                where_params = [(None if (pd.isna(row[col])) else row[col]) for col in ref_cols]
                                params = set_params + where_params

                                cur_write.execute(sql, params)
                                key = row["__key__"]
                                if key in id_map:
                                    updated_ids.append(id_map[key])
                            connection_write.commit()

                        print(f"✅ Updated {len([i for i in updated_ids if isinstance(i, int)])} rows in `{table}`")

                    print(f"📊 Returned => start_id: {start_id}, end_id: {end_id}, updated_ids: {updated_ids}")
                    return start_id, end_id, updated_ids

                elif op == "delete":
                    pass



            else:
                print("OPERATION IS WRONG!!!")
                raise 


        except Exception as e:
            print("Error occured in the function crud_data_model :- ", e)
            raise
