"""Frontend-facing DFOS/PHP API: upload_excel_to_table."""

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



class UploadExcelToTableMixin:
    def upload_excel_to_table(self, query_result, table, column_mapping):
        try:
            connection = self.connection
            url = self.url
            next_form_dict = self.next_forms_dict

            if isinstance(query_result, list):

                row = query_result[0]

                if row.get("audit_id"):
                    audit_id = row["audit_id"]

                elif row.get("fvf_main_audit_id"):
                    audit_id = row["fvf_main_audit_id"]

                if row.get("excel_path"):
                    excel_path = row['excel_path']

            elif isinstance(query_result, dict):

                if query_result.get("fvf_main_audit_id"):
                    audit_id = query_result.get("fvf_main_audit_id")
                elif query_result.get("audit_id"):
                    audit_id = query_result.get("audit_id")

                if query_result.get("excel_path"):
                    excel_path = query_result.get("excel_path")

            module_id, linked_main_audit_id, audit_user_id  = self.fetch_from_audits(connection, audit_id)

            if linked_main_audit_id == 0:
                linked_main_audit_id = audit_id

            authorization, email_next = self.users_func(connection, audit_user_id)

            file_path = f"//home/airflowdfos/attachments/ManEx/excel_upload_in_form/{module_id}/{excel_path}"

            self.create_directory_for_file(file_path)

            response = self.download_file(excel_path, file_path, url)

            ext = os.path.splitext(file_path)[1].lower()
            if ext == '.csv':
                df = pd.read_csv(file_path, header=0)
            elif ext in ['.xlsx', '.xls']:
                df = pd.read_excel(file_path, engine='openpyxl', header=0)
            else:
                self.delete_file(file_path)
                print("Error 404:- File format is wrong!!!")
                raise 

            self.delete_file(file_path)       

            start_id, end_id = self.insert_data_into_table_1(url, df, column_mapping, table, audit_id)
            print("Data Inserted with start id :- ", start_id, " and end id :- ", end_id)

            return start_id, end_id

        except Exception as e:
            print("Error occured in the function upload_excel_to_table :- ", e)
            raise
