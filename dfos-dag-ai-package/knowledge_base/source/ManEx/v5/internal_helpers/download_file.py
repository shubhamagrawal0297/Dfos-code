"""Internal helper used by DFOS/PHP API functions: download_file."""

from datetime import datetime, timedelta, timezone, date
from decimal import Decimal
from urllib.parse import urlparse, quote
import copy
import json
import logging
import os
import subprocess
import tempfile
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

            # Unique temp file; a fixed name under /tmp can be replaced by another user.
            with tempfile.NamedTemporaryFile(delete=False) as temp_file:
                for chunk in response.iter_content(chunk_size=1024 * 1024):
                    if chunk:
                        temp_file.write(chunk)
                temp_path = temp_file.name

            # Create target dir with sudo
            subprocess.run(["sudo", "mkdir", "-p", os.path.dirname(file_path)], check=True)

            # install keeps the file readable after a cross-filesystem copy as root
            subprocess.run(["sudo", "install", "-m", "0644", temp_path, file_path], check=True)
            os.remove(temp_path)

            return f"File downloaded and saved to {file_path} (via sudo)"

        except requests.exceptions.RequestException as e:
            return f"Failed to download file: {e}"
        except subprocess.CalledProcessError as e:
            return f"Failed to move file with sudo: {e}"
