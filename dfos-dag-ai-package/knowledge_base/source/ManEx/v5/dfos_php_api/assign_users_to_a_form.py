"""Frontend-facing DFOS/PHP API: assign_users_to_a_form."""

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



class AssignUsersToAFormMixin:
    def assign_users_to_a_form(self, query_result, assigning_next_form = "no",  form_id = None, static_user_ids = ""):
        try:

            user_ids_to_be_assigned = ""

            if isinstance(query_result, list):
                row = query_result[0]
                linked_main_audit_id = row.get("linked_main_audit_id") or row.get("linked_mainaudit_id")

                for row in query_result:
                   if row.get("users_which_needs_to_be_assigned"):
                       val = row.get("users_which_needs_to_be_assigned")
                       user_ids_to_be_assigned = str(user_ids_to_be_assigned) + str(val)

            elif isinstance(query_result, dict):

                linked_main_audit_id = query_result.get("linked_main_audit_id") or query_result.get("linked_mainaudit_id")

                if query_result.get("users_which_needs_to_be_assigned"):
                    val = query_result.get("users_which_needs_to_be_assigned")
                    user_ids_to_be_assigned = str(user_ids_to_be_assigned) + str(val)

            user_ids_to_be_assigned = user_ids_to_be_assigned + ","+ static_user_ids

            unique_ids = []
            for v in user_ids_to_be_assigned.split(","):
                v = v.strip()
                if v and v not in unique_ids:   # preserve order, avoid set()
                    unique_ids.append(v)

            user_ids_to_be_assigned = ",".join(unique_ids)


            if assigning_next_form.lower() == "yes":
                for next_form, assigned_users in self.next_forms_dict.items():
                    try:
                        response = self.api_client.assign_user(user_ids_to_be_assigned, next_form, linked_main_audit_id)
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
                            print(f"Error occurred in function 'assign_users_to_a_form': {e}")

                    finally:
                        # Final block always executes, useful for cleanup or logging purposes
                        print("Execution of assinging users to a form is complete.")

            if form_id:
                if isinstance(form_id,int):
                    try:
                        response = self.api_client.assign_user(user_ids_to_be_assigned, form_id, linked_main_audit_id)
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
                            print(f"Error occurred in function 'assign_users_to_a_form': {e}")
                    finally:
                        # Final block always executes, useful for cleanup or logging purposes
                        print("Execution of assinging users to a form is complete.")

                if isinstance(form_id, str):
                    form_ids = [int(tag.strip()) for tag in form_id.split(",") if tag.strip()]

                    for form_id in form_ids:
                        try:
                            response = self.api_client.assign_user(user_ids_to_be_assigned, form_id, linked_main_audit_id)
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
                                print(f"Error occurred in function 'assign_users_to_a_form': {e}")
                        finally:
                            # Final block always executes, useful for cleanup or logging purposes
                            print("Execution of assinging users to a form is complete.")

        except Exception as e:
            print("Error occured in the function assign_users_to_a_form :- ", e)
            raise
