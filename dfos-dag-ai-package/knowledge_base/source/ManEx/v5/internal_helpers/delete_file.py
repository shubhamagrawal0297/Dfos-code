"""Internal helper used by DFOS/PHP API functions: delete_file."""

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



class DeleteFileMixin:
    @staticmethod
    def delete_file(file_path):
        try:
            logger = logging.getLogger(__name__)

            if os.path.exists(file_path):
                try:
                    os.remove(file_path)
                    logger.info(f"File {file_path} successfully deleted.")
                except PermissionError:
                    logger.info(f"Permission denied for {file_path}, trying with sudo...")
                    subprocess.run(['sudo', 'rm', '-f', file_path], check=True)
                    logger.info(f"File {file_path} successfully deleted using sudo.")
            else:
                logger.warning(f"File {file_path} does not exist.")
        except Exception as e:
            logger.error(f"Error occurred while deleting file: {e}")
            raise
