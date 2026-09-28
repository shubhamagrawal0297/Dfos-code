"""Frontend-facing DFOS/PHP API: assign_users_to_nc_form_from_master."""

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



class AssignUsersToNcFormFromMasterMixin:
    def assign_users_to_nc_form_from_master(self, query_result, bot_user_id, nc_assigned_method = None):
        try:

            connection = self.connection
            url = self.url
            next_form_dict = self.next_forms_dict

            assign_user_ids = []
            nc_ids_to_be_assigned = []


            if isinstance(query_result, list):
                query_result = query_result[0]

                if query_result.get("audit_id"):
                    audit_id = query_result["audit_id"]

                elif query_result.get("fvf_main_audit_id"):
                    audit_id = query_result["fvf_main_audit_id"]

                else:
                    print("Error Audit Id Not Found!!!")
                    raise

                for row in query_result:
                    for key, value in row.items():
                        if "users_to_be_assigned" in key:
                            assign_user_ids.append(value)

                for row in query_result:
                    for key, value in row.items():
                        if 'nc_id_to_be_triggered' in key:
                            nc_ids_to_be_assigned.append(value)

            elif isinstance(query_result, dict):

                if query_result.get("audit_id"):
                    audit_id = query_result["audit_id"]

                elif query_result.get("fvf_main_audit_id"):
                    audit_id = query_result["fvf_main_audit_id"]

                else:
                    print("Error Audit Id Not Found!!!")
                    raise

                for key, value in query_result.items():
                    if "users_to_be_assigned" in key:
                        assign_user_ids.append(value)

                for key, value in query_result.items():
                    if 'nc_id_to_be_triggered' in key:
                        nc_ids_to_be_assigned.append(value)

            print("Audit_id:- ", audit_id)

            if audit_id != 0:
                module_id, linked_main_audit_id, audit_user_id  = self.fetch_from_audits(connection, audit_id)

                if linked_main_audit_id == 0:
                    linked_main_audit_id = audit_id

            authorization, email_next = self.users_func(connection, bot_user_id)


            # ---- Clean nc_ids_to_be_assigned ----
            result = []
            for v in nc_ids_to_be_assigned:
                # print("NC IDs before cleaning:- ", v)
                if v is None:
                    continue

                if isinstance(v, list):
                    # flatten list + split comma strings
                    for i in v:
                        if i is None:
                            continue
                        result.extend(str(i).split(","))
                else:
                    # handle direct values (ints/strings)
                    result.extend(str(v).split(","))

            nc_ids_to_be_assigned = [item.strip() for item in result if item.strip()]
            print("NC IDs to be assigned after cleaning:- ", nc_ids_to_be_assigned)


            # ---- Clean assign_user_ids ----
            result = []
            for v in assign_user_ids:
                # print("Assign User IDs before cleaning:- ", v)
                if v is None:
                    continue

                if isinstance(v, list):
                    for i in v:
                        if i is None:
                            continue
                        result.extend(str(i).split(","))
                else:
                    result.extend(str(v).split(","))

            # remove empty + remove '0' if it's invalid
            assign_user_ids = [item.strip() for item in result if item.strip()]
            assign_user_ids_str = ",".join(assign_user_ids)
            print("Assign User IDs after cleaning:- ", assign_user_ids_str)

            if nc_assigned_method:
                if nc_assigned_method.lower() == "action":
                    columns_name = "workflow_userids"
                else:
                    print("ERROR 404:- NC Assigned Method is wrong!!!")
                    raise
            else:
                columns_name = "task_responsibility_id"
            print("Column Name:- ", columns_name)

            for nc_ids in nc_ids_to_be_assigned:
                print("NC IDs to be assigned:- ", nc_ids)
                try:
                    response = self.api_client.audit_table_update(table_name = "form_via_form_main_audit_answers",column_name = columns_name ,value= assign_user_ids_str, cond_field_name= "fvf_main_ans_id",cond_value = nc_ids ,user_id_bot = bot_user_id, token= authorization)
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
                        print(f"Error occurred in function 'Process Terminate': {e}")
                finally:
                    # Final block always executes, useful for cleanup or logging purposes
                    print("Execution of 'Process Terminate' is complete.")   


        except Exception as e:
            print("Error occured in the function assign_users_to_nc_form_from_master :- ", e)
            raise e
