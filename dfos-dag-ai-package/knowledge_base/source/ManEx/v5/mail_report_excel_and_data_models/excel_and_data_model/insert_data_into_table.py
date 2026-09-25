"""Excel / data-model function: insert_data_into_table."""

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



class InsertDataIntoTableMixin:
    @staticmethod
    def insert_data_into_table(url, df, column_mapping, table, audit_id):
        try:

            df2 = df
            # Establish a new DB connection for writing
            connection_write = connection_for_data_model(url)
            cur = connection_write.cursor()

            # Prepare column list for SQL insert
            cols = list(df2.columns)

            # Build dynamic INSERT SQL with placeholders (%s for each column)
            sql = f"INSERT INTO {table} ({','.join(cols)}) VALUES ({','.join(['%s']*len(cols))})"

            # Convert DataFrame rows into list of tuples
            # Replace NaN values with None so they become NULL in SQL
            vals = [
                tuple(
                    None if (isinstance(x, float) and pd.isna(x)) else x
                    for x in row
                )
                for row in df2.itertuples(index=False, name=None)
            ]

            # Insert all rows in one go
            cur.executemany(sql, vals)

            # Commit the transaction
            connection_write.commit()

            first_id = cur.lastrowid                 # first AUTO_INCREMENT value of this batch
            rows = cur.rowcount                      # how many rows were inserted

            start_id = first_id if rows > 0 else None
            end_id   = (first_id + rows - 1) if rows > 0 else None


            # Close cursor and connection
            cur.close()
            connection_write.close()

            return start_id, end_id


        except Exception as e:
            print("Error occured in the function insert_data_into_table :- ", e)
            raise
