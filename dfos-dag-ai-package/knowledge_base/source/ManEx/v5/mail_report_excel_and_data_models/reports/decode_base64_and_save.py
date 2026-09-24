"""X-Report helper used by send_mail: decode_base64_and_save."""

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



class DecodeBase64AndSaveMixin:
    @staticmethod
    def decode_base64_and_save(file_content, file_path):
        try:
            with open(file_path, "wb") as file:
                file.write(base64.b64decode(file_content))
            print(f"✅ File saved: {file_path}")
            return file_path
        except PermissionError:
            print("⚠️ Permission denied. Retrying with sudo...")
            with tempfile.NamedTemporaryFile(delete=False) as tmp_file:
                tmp_file.write(base64.b64decode(file_content))
                tmp_path = tmp_file.name
            subprocess.run(["sudo", "mv", tmp_path, file_path], check=True)
            print(f"✅ File saved via sudo: {file_path}")
            return file_path
        except Exception as e:
            print("❌ Error saving file:", e)
            raise
