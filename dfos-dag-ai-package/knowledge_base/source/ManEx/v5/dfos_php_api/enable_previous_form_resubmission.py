"""Frontend-facing DFOS/PHP API: enable_previous_form_resubmission."""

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



class EnablePreviousFormResubmissionMixin:
    def enable_previous_form_resubmission(self, query_result, form_id, bot_user_id):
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

            cur = connection.cursor()

            query = '''
    SELECT aud.fvf_main_audit_id
    FROM form_via_form_main_audits AS aud
    WHERE aud.deleted_at = 0 AND aud.linked_mainaudit_id = %s AND aud.fvf_main_form_id = %s
    order by aud.fvf_main_audit_id DESC limit 1;
    '''
            cur.execute(query, (linked_main_audit_id, form_id))
            result = cur.fetchall()

            if result:
                audit_id_re_trigger = result[0][0]
            else:

                query = '''
    SELECT aud.fvf_main_audit_id
    FROM form_via_form_main_audits AS aud
    WHERE aud.deleted_at = 0 AND aud.fvf_main_audit_id = %s AND aud.fvf_main_form_id = %s
    order by aud.fvf_main_audit_id DESC limit 1;
    '''
                cur.execute(query, (linked_main_audit_id, form_id))
                print("Query Executed:- ", query)
                print("Parameters:- ", (linked_main_audit_id, form_id))
                result = cur.fetchall()
                audit_id_re_trigger = result[0][0]

            try:
                response = self.api_client.audit_table_update(table_name = "form_via_form_main_audits",column_name = "enable_audit_resubmission",value= "1", cond_field_name= "fvf_main_audit_id",cond_value = audit_id_re_trigger,user_id_bot = bot_user_id, token= authorization)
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
                    print(f"Error occurred in function 'enable_previous_form_resubmission': {e}")
            finally:
                # Final block always executes, useful for cleanup or logging purposes
                print("Execution of 'enable_previous_form_resubmission' is complete.")   


        except Exception as e:
            print("Error occured in the function enable_previous_form_resubmission :- ", e)
            raise e
