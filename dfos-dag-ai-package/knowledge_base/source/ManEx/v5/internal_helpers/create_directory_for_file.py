"""Internal helper used by DFOS/PHP API functions: create_directory_for_file."""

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



class CreateDirectoryForFileMixin:
    @staticmethod
    def create_directory_for_file(file_path):
        # Normalize path (removes double //)
        file_path = os.path.normpath(file_path)
        directory = os.path.dirname(file_path)

        if not os.path.exists(directory):
            try:
                subprocess.run(['sudo', 'mkdir', '-p', directory], check=True)
                print(f"Directory created: {directory}")
            except subprocess.CalledProcessError as e:
                print(f"Failed to create directory with sudo: {e}")
        else:
            print("Directory already exists.")
