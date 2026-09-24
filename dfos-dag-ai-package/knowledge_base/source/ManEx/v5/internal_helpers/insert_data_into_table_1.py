"""Internal helper used by DFOS/PHP API functions: insert_data_into_table_1."""

from datetime import datetime, timedelta, timezone, date
from decimal import Decimal
from urllib.parse import urlparse, quote
import copy
import json
import logging
import os
import subprocess
import time

import numpy as np
import pandas as pd
import requests

from ManEx.v5.database_connection_and_query_helpers.connections import connection_for_data_model



class InsertDataIntoTable1Mixin:
    @staticmethod
    def insert_data_into_table_1(url, df, column_mapping, table, audit_id):
        try:
            # Get current IST time (UTC + 5 hours 30 minutes)
            now_ist = datetime.utcnow() + timedelta(hours=5, minutes=30)

            print("URL:- ", url)

            # Establish a new DB connection for writing
            connection_write = connection_for_data_model(url)
            cur = connection_write.cursor()

            print("Cur:- ", cur)

            # Keep only the Excel columns mentioned in column_mapping
            # and rename them to match DB column names
            df.columns = [str(c).replace('\xa0', ' ').strip() for c in df.columns]
            df2 = df[list(column_mapping.keys())].rename(columns=column_mapping)
            # print("df2:- ", df2)

            # Add an extra column "created_at" with today's IST datetime
            df2["created_at"] = now_ist
            df2["reference_audit_id"] = audit_id

            # Prepare column list for SQL insert
            cols = list(df2.columns)
            print("Columns to Insert:- ", cols)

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

            print("SQL Query:- ", sql)
            # print("Values to Insert:- ", vals)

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
            print("Error occured in the function insert_data_into_table_1 :- ", e)
            raise
