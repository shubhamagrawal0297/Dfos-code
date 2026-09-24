"""Internal helper used by DFOS/PHP API functions: download_file."""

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



class DownloadFileMixin:
    @staticmethod
    def download_file(excel_path, file_path, url):
        try:

            if url == "https://devn.dfos.co/master/":
                url = "https://devn.dfos.co/app/"
            # Normalize file path
            file_path = os.path.normpath(file_path)

            # Build URL safely
            if not url.endswith("/"):
                url += "/"
            excel_url = f"{url}uploads/form_via_form/answertype_attachment/{str(excel_path).lstrip('/')}"
            print("Excel Url:- ", excel_url)

            response = requests.get(excel_url, stream=True, timeout=30)
            response.raise_for_status()

            # Save to temp file first
            temp_path = f"/tmp/{os.path.basename(file_path)}"
            with open(temp_path, "wb") as f:
                for chunk in response.iter_content(chunk_size=1024 * 1024):
                    if chunk:
                        f.write(chunk)

            # Create target dir with sudo
            subprocess.run(["sudo", "mkdir", "-p", os.path.dirname(file_path)], check=True)

            # Move file with sudo
            subprocess.run(["sudo", "mv", temp_path, file_path], check=True)

            return f"File downloaded and saved to {file_path} (via sudo)"

        except requests.exceptions.RequestException as e:
            return f"Failed to download file: {e}"
        except subprocess.CalledProcessError as e:
            return f"Failed to move file with sudo: {e}"
