"""Excel / data-model function: update_data_into_table."""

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



class UpdateDataIntoTableMixin:
    @staticmethod
    def update_data_into_table(url, df, column_mapping, table, record_id):
        try:

            df2 = df
            # DB connection for writing
            connection_write = connection_for_data_model(url)
            cur = connection_write.cursor()

            if df is None or df.empty:
                print("⚠️ DataFrame is empty. No data to update.")
                return record_id

            # Columns to update
            cols = list(df2.columns)

            # print(cols)

            # Build dynamic UPDATE with placeholders
            set_clause = ", ".join([f"{c} = %s" for c in cols])
            sql = f"UPDATE {table} SET {set_clause} WHERE id = %s AND deleted_at = 0;"

            # print("SQL:-", sql)

            # We expect a single-row DF here; use the first row
            row = next(df2.itertuples(index=False, name=None))

            # Sanitize row values: NaN/NaT -> None, Timestamp -> datetime
            cleaned = []
            for x in row:
                if 'pd' in globals():
                    try:

                        if pd.isna(x):
                            cleaned.append(None)
                            continue
                        if isinstance(x, pd.Timestamp):
                            cleaned.append(x.to_pydatetime())
                            continue
                    except Exception:
                        pass
                cleaned.append(x)

            # Execute and commit
            cur.execute(sql, [*cleaned, record_id])
            # print([*cleaned, record_id])
            connection_write.commit()

            print(f"✅ Updated id={record_id} in '{table}' (WHERE id = %s AND deleted_at = 0).")
            return record_id

        except Exception as e:
            print("❌ Error in update_data_into_table:", e)
            raise
        finally:
            try:
                cur.close()
                connection_write.close()
            except:
                pass
