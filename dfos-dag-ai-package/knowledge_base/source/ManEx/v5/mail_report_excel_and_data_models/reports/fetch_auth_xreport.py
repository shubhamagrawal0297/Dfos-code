"""X-Report helper used by send_mail: fetch_auth_xreport."""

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



class FetchAuthXreportMixin:
    @staticmethod
    def fetch_auth_xreport(domain_name, tenant_name, username, password, grant_type):
        try:
            api_endpoint = f'https://{domain_name}/reporting/api/site/{tenant_name}/token'
            payload = json.dumps({
                "username": username,
                "password": password,
                "grant_type": grant_type
            })
            headers = {'Content-Type': 'application/json'}

            response = requests.post(api_endpoint, headers=headers, data=payload, verify=False)
            if response.status_code == 200:
                return response.json().get("access_token", "NONE")
            else:
                print("❌ Failed to fetch token:", response.text)
                return None
        except Exception as e:
            print("❌ Error in fetch_auth_xreport:", e)
            raise
