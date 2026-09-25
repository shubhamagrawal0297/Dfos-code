"""Internal helper used by DFOS/PHP API functions: format_date_time."""

from datetime import datetime, timedelta, timezone, date, time as time_of_day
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



class FormatDateTimeMixin:
    @staticmethod
    def format_date_time(date_input, output_type="string", offset_days=0, output_format="ymd_hms"):
        """
        Format a date/time with optional offset and output style.
        """
        try:
            # --- Step 1: normalize input date ---
            if date_input == "today":
                dt = datetime.now()

            elif isinstance(date_input, datetime):
                dt = date_input

            elif isinstance(date_input, date):  # ✅ handles datetime.date
                dt = datetime.combine(date_input, time_of_day.min)  # 00:00:00

            elif isinstance(date_input, str):
                try:
                    dt = datetime.fromisoformat(date_input)  # supports "YYYY-MM-DD" too
                except Exception:
                    raise ValueError(f"Unsupported string format for date_input: {date_input}")

            else:
                raise TypeError("date_input must be datetime, date, str, or 'today'")

            # --- Step 2: apply offset ---
            dt = dt + timedelta(days=offset_days)

            # --- Step 3: handle output type ---
            format_map = {
                "ymd_hms": "%Y-%m-%d %H:%M:%S",
                "md_hms": "%m-%d %H:%M:%S",
                "d_hms": "%d %H:%M:%S",
                "hms": "%H:%M:%S",
                "ymd_words": "%Y %B %d",
                "dmy": "%d-%m-%Y",
                "ymd": "%Y-%m-%d",
            }

            fmt = format_map.get(output_format, output_format)

            if output_type in ("datetime", "sql"):
                return dt
            elif output_type in ("string", "text"):
                return dt.strftime(fmt)
            else:
                raise ValueError(f"Invalid output_type: {output_type}")

        except Exception as e:
            print("Error occured in the function format_date_time :- ", e)
            raise
