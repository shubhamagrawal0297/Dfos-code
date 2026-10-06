"""Excel / data-model function: adjust_and_format_date_time."""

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



class AdjustAndFormatDateTimeMixin:
    def adjust_and_format_date_time(self, date_input = "today",offset_year=0,offset_month=0,offset_day=0,offset_hour=0,offset_min=0,offset_sec=0,output_type="string", output_format="ymd_hms" ):

        """
        🕓 Adjust and format a date/time with readable options
        -------------------------------------------------------

        ➤ You can pass any valid date (e.g., "2025-11-04 14:00") or just "now".
        ➤ You can move it forward or backward by years, months, days, hours, etc.
        ➤ You can choose a predefined format key to display the result.

        ⚙️ PARAMETERS:
            date_input: "now", "today", or a valid date/time string.
            offset_year / month / day / hour / min / sec: numbers to add (+) or subtract (-).
            output_type: "string"/"text" (normal readable text), "sql" (same), or "datetime" (raw object).
            output_format: one of the predefined format keys below.

        🗓️ AVAILABLE FORMAT KEYS:
            - "ymd_hms"      = 2025-11-04 15:22:10
            - "dmy_hms"      = 04-11-2025 15:22:10
            - "dmy_slash"    = 04/11/2025
            - "ymd"          = 2025-11-04
            - "dmy"          = 04-11-2025

            🔤 WORD FORMATS (with or without time):
            - "ymd_words"    = 2025 November 04
            - "ymd_words_hms"= 2025 November 04 15:22:10
            - "dmy_words"    = 04 November 2025
            - "dmy_words_hms"= 04 November 2025 15:22:10
            - "dow_dmy"      = Tuesday, 04-11-2025
            - "dow_dmy_hms"  = Tuesday, 04-11-2025 15:22:10

        ⚙️ RETURNS:
            - datetime (if output_type="datetime")
            - string (if output_type="string" or "sql")

        Example:
            adjust_and_format_datetime("now", offset_day=3, output_format="dmy_words_hms")
            ➜ "07 November 2025 15:30:45"
        """

        # --- Predefined format map (extensible) ---
        format_map = {

            # ISO-ish
            "ymd_hms": "%Y-%m-%d %H:%M:%S",
            "ymd_hm":  "%Y-%m-%d %H:%M",
            "ymd":     "%Y-%m-%d",
            "iso":     "%Y-%m-%dT%H:%M:%S",

            # UK-friendly (day-first)
            "dmy_hms": "%d-%m-%Y %H:%M:%S",
            "dmy_hm":  "%d-%m-%Y %H:%M",
            "dmy":     "%d-%m-%Y",
            "dmy_slash_hms": "%d/%m/%Y %H:%M:%S",
            "dmy_slash_hm":  "%d/%m/%Y %H:%M",
            "dmy_slash":     "%d/%m/%Y",

            # Words
            "ymd_words": "%Y %B %d",
            "ymd_words_hms": "%Y %B %d %H:%M:%S",
            "dmy_words": "%d %B %Y",
            "dmy_words_hms": "%d %B %Y %H:%M:%S",
            "dow_dmy": "%A, %d-%m-%Y",
            "dow_dmy_hms": "%A, %d-%m-%Y %H:%M:%S",

            # Time-only
            "hms": "%H:%M:%S",
            "hm":  "%H:%M",
        }

        try:

            def _parse_date_input(x):
                # Normalize to datetime (naive, local)
                if isinstance(x, datetime):
                    return x
                if isinstance(x, date):
                    return datetime(x.year, x.month, x.day)
                if isinstance(x, str):
                    s = x.strip().lower()
                    if s in ("now", "today"):
                        return datetime.now()
                    # Try a few common patterns (extend as needed)
                    for pat in (
                        "%Y-%m-%d %H:%M:%S",
                        "%Y-%m-%d %H:%M",
                        "%Y-%m-%d",
                        "%d-%m-%Y %H:%M:%S",
                        "%d-%m-%Y %H:%M",
                        "%d-%m-%Y",
                        "%d/%m/%Y %H:%M:%S",
                        "%d/%m/%Y %H:%M",
                        "%d/%m/%Y",
                        "%Y/%m/%d %H:%M:%S",
                        "%Y/%m/%d %H:%M",
                        "%Y/%m/%d",
                        "%Y-%m-%dT%H:%M:%S",
                    ):
                        try:
                            return datetime.strptime(x, pat)
                        except Exception:
                            print("_parse_date_input")
                            pass
                    try:
                        return datetime.fromisoformat(x)
                    except Exception:
                        raise ValueError(f"Unsupported string format for date_input (_parse_date_input): {x}")
                raise TypeError("date_input must be datetime, date, or a string (e.g. 'now'). (_parse_date_input)")


            def _add_year_month(dt: datetime, add_years: int, add_months: int) -> datetime:
                # Compute target year & month with rollover
                y = dt.year + add_years
                m = dt.month + add_months
                # normalize months to 1..12
                y += (m - 1) // 12
                m = ((m - 1) % 12) + 1
                # clamp day to last valid day in target month
                last_day = calendar.monthrange(y, m)[1]
                d = min(dt.day, last_day)
                return dt.replace(year=y, month=m, day=d)

            def _apply_offsets(dt: datetime) -> datetime:
                dt2 = _add_year_month(dt, offset_year, offset_month)
                dt2 = dt2 + timedelta(
                    days=offset_day,
                    hours=offset_hour,
                    minutes=offset_min,
                    seconds=offset_sec
                )
                return dt2


            # --- 1) Normalize input to datetime ---
            dt = _parse_date_input(date_input)


            # --- 2) Apply offsets across units ---
            dt = _apply_offsets(dt)

            # --- 3) Resolve formatting ---
            fmt = format_map.get(output_format, output_format)  # allow custom strftime


            if output_type == "datetime":
                return dt
            elif output_type in ("string", "text", "sql"):
                return dt.strftime(fmt)
            else:
                raise ValueError(f"(function:- adjust_and_format_date_time) Invalid output_type: {output_type}")

        except Exception as e:
            print("Error occured in the function adjust_and_format_date_time :- ", e)
            raise e
