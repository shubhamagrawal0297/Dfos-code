"""Frontend-facing DFOS/PHP API: create_schedule."""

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



class CreateScheduleMixin:
    def create_schedule(self, query_result, bot_user_id, frequency, multiple_audit, form_id = None, static_schedule_user_ids = None, start_date = None, end_date = None, reference_audit_id = None, schedule_json = None):
        try:

            scheduled_users = None

            if isinstance(query_result, list):

                row = query_result[0]

                if row.get("form_id_to_be_scheduled"):
                    form_id = row['form_id_to_be_scheduled']

                if row.get("start_date"):
                    start_date = row['start_date']

                if row.get("end_date"):
                    end_date = row['end_date']

                if row.get("reference_audit_id"):
                    reference_audit_id = row['reference_audit_id']

                if row.get("users_to_be_scheduled"):
                    scheduled_users = row['users_to_be_scheduled']

            elif isinstance(query_result, dict):

                if query_result.get("form_id_to_be_scheduled"):
                    form_id = query_result.get("form_id_to_be_scheduled")

                if query_result.get("start_date"):
                    start_date = query_result.get("start_date")

                if query_result.get("end_date"):
                    end_date = query_result.get("end_date")

                if query_result.get("reference_audit_id"):
                    reference_audit_id = query_result['reference_audit_id']

                if query_result.get("users_to_be_scheduled"):
                    scheduled_users = query_result['users_to_be_scheduled']            

            bot_user_id = int(bot_user_id)

            if frequency.lower() == "daily":
                frequency = "Daily"
            elif frequency.lower() == "monthly":
                frequency = "Monthly"
            elif frequency.lower() == "yearly":
                frequency = "Yearly"
            elif frequency.lower() == "custom":
                frequency = "Custom"

            if multiple_audit.lower() == "yes":
                allow_once = 0
            elif multiple_audit.lower() == "no":
                allow_once = 1

            if form_id:
                form_id = int(form_id)

            if static_schedule_user_ids and scheduled_users:
                scheduled_users = scheduled_users + "," + static_schedule_user_ids
            elif static_schedule_user_ids:
                scheduled_users = static_schedule_user_ids

            if reference_audit_id:
                reference_audit_id = int(reference_audit_id)

            module_id, company_id  = self.fetch_from_forms(self.connection, form_id)

            start_date = self.format_date_time( start_date, output_type="string",offset_days=0,output_format="ymd")
            print("Start Date:- ", start_date)

            end_date = self.format_date_time( end_date, output_type="string",offset_days=0,output_format="ymd")
            print("End Date:- ", end_date)

            # Normalize frequency
            if isinstance(frequency, str):
                f = frequency.strip().lower()
            else:
                f = frequency  # could be int

            if isinstance(f, str) and f == "daily":
                frequency = "Daily"
                frequency_days = "0"
            elif isinstance(f, str) and f == "monthly":
                frequency = "Monthly"
                frequency_days = "0"
            elif isinstance(f, str) and f == "yearly":
                frequency = "Yearly"  
                frequency_days = "0"
            else:
                frequency = "Custom"
                if isinstance(f, (int, float)) or (isinstance(f, str) and f.isdigit()):
                    frequency_days = int(f)
                elif isinstance(f, str) and f.replace(" ", "") == "end_date-start_date":
                    if start_date is None or end_date is None:
                        raise ValueError("start_date and end_date must be provided for frequency='end_date-start_date'")

                    sd_dt = self.format_date_time(start_date, output_type="datetime", output_format="ymd")
                    ed_dt = self.format_date_time(end_date,   output_type="datetime", output_format="ymd")

                    sd = sd_dt.date()
                    ed = ed_dt.date()

                    print("Start Date 1:- ", sd)
                    print("End Date 1:- ", ed)

                    frequency_days = int((ed - sd).days)

            if isinstance(schedule_json, dict):
                try:
                    schedule_json_data = json.dumps(schedule_json, ensure_ascii=False)
                except Exception as e:
                    raise ValueError(f"Could not convert schedule_json to string: {e}")
            else:
                schedule_json_data = ""

            try:
                response = self.api_client.schedule_insert(bot_user_id, module_id, form_id, scheduled_users, "1", company_id, start_date, end_date, frequency, frequency_days, allow_once, reference_audit_id, schedule_json_data)
                if response.status_code == 200:
                    print("Data posted successfully:", response.status_code)  # Successful update
                    print("Response Status:- ", response.text)
                    return True
                else:
                    print(f"Failed to post data. Status Code: {response.status_code}")  # Handle API failure

                print("Response Status:- ", response.text)
                return False
            except requests.exceptions.RequestException as e:
                # Handle any request-related errors (e.g., network issues, API downtime)
                    print(f"Error occurred in function 'creating schedule': {e}")
            finally:
                # Final block always executes, useful for cleanup or logging purposes
                print("Execution of creation of schedule is complete.")       

        except Exception as e:
            print("Error occured in the function create_schedule :- ", e)
            raise
