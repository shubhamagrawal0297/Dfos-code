"""X-Report helper used by send_mail: fetch_and_save_attachment."""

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
from ManEx.v5.mail_report_excel_and_data_models.reports.fetch_auth_xreport import FetchAuthXreportMixin
from ManEx.v5.internal_helpers.create_directory_for_file import CreateDirectoryForFileMixin
from ManEx.v5.mail_report_excel_and_data_models.reports.export_report_with_filter_to_airflow import ExportReportWithFilterToAirflowMixin
from ManEx.v5.mail_report_excel_and_data_models.reports.decode_base64_and_save import DecodeBase64AndSaveMixin
from ManEx.v5.mail_report_excel_and_data_models.smtp import smtp_senders as bot_func_v2



class FetchAndSaveAttachmentMixin:
    @staticmethod
    def fetch_and_save_attachment(url, report_name, report_link, attachment_report_type, filter):
        try:
                parsed = urlparse(report_link)
                domain_name = parsed.netloc                      # xreport.dfos.co

                if domain_name == "xreport.dfos.co":
    # ManEx_foundation.fetch_and_save_xreport(report_url, filter, 'Kaizen_Report', 'sidwall_kaizen_submission_mail_with_report_attachment', "Pdf")
                    path_parts = parsed.path.split("/")              # split URL path
                    tenant_name = path_parts[3]                      # site1
                    report_id = path_parts[5]                        # UUID


                    # --- 2. Authentication ---
                    username = "msebotuser@designx.in"
                    password = "REDACTED_IN_KNOWLEDGE_BASE"
                    grant_type = "password"

                    export_exp_map = {
                        "Pdf": ".pdf",
                        "xlsx": ".xlsx",
                        "excel": ".xlsx",
                        "csv": ".csv"
                    }

                    auth = FetchAuthXreportMixin.fetch_auth_xreport(domain_name, tenant_name, username, password, grant_type)
                    # print("Airflow Auth Token:", auth)

                    if not auth:
                        raise Exception("Authentication failed, no token retrieved.")

                    file_path = f"/home/airflowdfos/attachments/{report_name}{export_exp_map.get(attachment_report_type, '.dat')}"

                    CreateDirectoryForFileMixin.create_directory_for_file(file_path)

                    # --- 5. Export report ---
                    file_content = ExportReportWithFilterToAirflowMixin.export_report_with_filter_to_airflow(
                        domain_name, tenant_name, auth, report_id,
                        export_exp_map.get(attachment_report_type, '.dat'), filter
                    )
                    if not file_content or file_content == "NONE":
                        raise Exception("Report export returned no content.")

                    # --- 6. Save file ---
                    print("File Content")
                    print(file_content)

                    saved_path = DecodeBase64AndSaveMixin.decode_base64_and_save(file_content, file_path)
                    print("Saved Path:- ", saved_path)

                    return saved_path, export_exp_map.get(attachment_report_type, '.dat'), report_name
        except Exception as e:
            print("Error occured in the function fetch_and_save_attachment :- ", e)
            raise
