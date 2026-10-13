"""Frontend-facing DFOS/PHP API: process_terminate."""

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



class ProcessTerminateMixin:
    def process_terminate(self, query_result, form_id, bot_user_id):
        try:

            connection = self.connection
            url = self.url
            next_form_dict = self.next_forms_dict


            if isinstance(query_result, list):
                query_result = query_result[0]

                if query_result.get("audit_id"):
                    audit_id = query_result["audit_id"]

                elif query_result.get("fvf_main_audit_id"):
                    audit_id = query_result["fvf_main_audit_id"]

                else:
                    print("Error Audit Id Not Found!!!")
                    raise

            elif isinstance(query_result, dict):

                if query_result.get("audit_id"):
                    audit_id = query_result["audit_id"]

                elif query_result.get("fvf_main_audit_id"):
                    audit_id = query_result["fvf_main_audit_id"]

                else:
                    print("Error Audit Id Not Found!!!")
                    raise

            print("Audit_id:- ", audit_id)

            if audit_id != 0:
                module_id, linked_main_audit_id, audit_user_id  = self.fetch_from_audits(connection, audit_id)

                if linked_main_audit_id == 0:
                    linked_main_audit_id = audit_id

            authorization, email_next = self.users_func(connection, bot_user_id)

            try:
                response = self.api_client.audit_table_update(table_name = "form_via_form_ifblock_status",column_name = "Is_terminate",value= "1", cond_field_name= "audit_id",cond_value = linked_main_audit_id,user_id_bot = bot_user_id, token= authorization)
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
            print("Error occured in the function process_terminate :- ", e)
            raise e
