"""X-Report helper used by send_mail: export_report_with_filter_to_airflow."""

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



class ExportReportWithFilterToAirflowMixin:
    @staticmethod
    def export_report_with_filter_to_airflow(domain_name, tenant_name, auth, report_id,
                                             export_type, filter_data):
        try:

            api_type_map = {
                ".pdf": "pdf",
                ".xlsx": "excel",
                ".csv": "csv",
                ".dat": "dat"   # fallback
            }

            api_type = api_type_map.get(export_type.lower(), "dat")

            url = f"https://{domain_name}/reporting/api/site/{tenant_name}/v1.0/reports/{report_id}/{api_type}/export-filter"
            print(f"🌐 Export URL: {url}")
            print("📤 Filter Data:", filter_data)

            payload = json.dumps({
                "FilterParameters": json.dumps({
                    key: [str(value)] for key, value in filter_data.items()
                })
            })

            headers = {
                'Content-Type': 'application/json',
                'Authorization': f'Bearer {auth}'
            }

            response = requests.post(url, headers=headers, data=payload, verify=False)
            if response.status_code == 200:
                return response.json().get("FileContent", "NONE")
            else:
                print("❌ Failed to export report:", response.text)
                return None
        except Exception as e:
            print("❌ Error in export_report_with_filter_to_airflow:", e)
            raise
