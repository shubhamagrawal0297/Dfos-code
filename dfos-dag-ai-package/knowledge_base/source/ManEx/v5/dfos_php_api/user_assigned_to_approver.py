"""Frontend-facing DFOS/PHP API: user_assigned_to_approver."""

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



class UserAssignedToApproverMixin:
    def user_assigned_to_approver(self,query_result, form_id, user_id, bot_user_id):
        try:
            connection = self.connection
            url = self.url
            next_form_dict = self.next_forms_dict

            if isinstance(query_result, list):

                row = query_result[0]

                if row.get("fvf_main_audit_id"):
                    audit_id = row['fvf_main_audit_id']
                elif row.get("audit_id"):
                    audit_id = row["audit_id"]
                else:
                    print("Error:- Audit id not found")

            elif isinstance(query_result, dict):

                if query_result.get("fvf_main_audit_id"):
                    audit_id = query_result.get("fvf_main_audit_id")
                elif query_result.get("audit_id"):
                    audit_id = query_result.get("audit_id")
                else:
                    print("Error:- Audit id not found")

            module_id, linked_main_audit_id, audit_user_id  = self.fetch_from_audits(connection, audit_id)

            if linked_main_audit_id == 0:
                linked_main_audit_id = audit_id


            audit_id_of_the_form = self.fetch_form_id_audit_id(connection, form_id, linked_main_audit_id)

            authorization, email_next = self.users_func(connection, bot_user_id)

            if isinstance(user_id, list):
                user_ids = []
                for i in user_id:
                    if isinstance(i, dict) and "user_id" in i:
                        user_ids.append(str(i["user_id"]))
                    else:
                        user_ids.append(str(i))
                user_id_str = ",".join(user_ids)

            elif isinstance(user_id, (int, float)):
                # Convert numeric to string
                user_id_str =   str(user_id)

            elif isinstance(user_id, str):
                # Already a string — just return stripped
                user_id_str = user_id.strip()
            else:
                print("Error occured in converting the user lists:- ", user_id)
                raise

            print("Updating the Approver node's Users")

            ist = timezone(timedelta(hours=5, minutes=30))
            current_ist_time = datetime.now(ist)

            print("Current IST:", current_ist_time)

            # ✅ Format it for MySQL (DATETIME format: YYYY-MM-DD HH:MM:SS)
            mysql_datetime = current_ist_time.strftime('%Y-%m-%d %H:%M:%S')

            try:
                response = self.api_client.audit_table_update(table_name = "form_via_form_main_audits",column_name = "audit_approvers",value= user_id_str, cond_field_name= "fvf_main_audit_id",cond_value = audit_id_of_the_form,user_id_bot = bot_user_id, token= authorization)
                if response.status_code == 200:

                    self.api_client.audit_table_update(table_name = "form_via_form_main_audits",column_name = "updated_at",value= mysql_datetime, cond_field_name= "fvf_main_audit_id",cond_value = audit_id_of_the_form,user_id_bot = bot_user_id, token= authorization)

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
                print("Execution of ASSIGNING USERS TO AN APPROVER NODE is complete.")       


        except Exception as e:
            print("Error occured in the function user_assigned_to_approver :- ", e)
            raise
