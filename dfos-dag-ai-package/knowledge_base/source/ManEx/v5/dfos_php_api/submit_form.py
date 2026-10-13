"""Frontend-facing DFOS/PHP API: submit_form."""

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



class SubmitFormMixin:
    def submit_form(self, query_result, submission_form_id, question_json, bot_user_id ):
        try:

            connection = self.connection
            url = self.url
            next_form_dict = self.next_forms_dict

            print("Debug :- ", query_result)

            audit_id = 0
            linked_main_audit_id = 0
            id = 0

            site_id = None
            plant_id = None
            area_id = None
            line_id = None
            resource_id = None

            if isinstance(query_result, list):
                query_result = query_result[0]

                if query_result.get("audit_id"):
                    audit_id = query_result["audit_id"]

                elif query_result.get("fvf_main_audit_id"):
                    audit_id = query_result["fvf_main_audit_id"]

                elif query_result.get("id"):
                    id = query_result["id"]
                    audit_id = 0

            elif isinstance(query_result, dict):

                if query_result.get("audit_id"):
                    audit_id = query_result["audit_id"]

                elif query_result.get("fvf_main_audit_id"):
                    audit_id = query_result["fvf_main_audit_id"]

                elif query_result.get("id"):
                    id = query_result["id"]
                    audit_id = 0

            else:
                audit_id = 0

            print("Audit_id:- ", audit_id)

            if audit_id != 0:
                module_id, linked_main_audit_id, audit_user_id  = self.fetch_from_audits(connection, audit_id)

                if linked_main_audit_id == 0:
                    linked_main_audit_id = audit_id


            final_dict = self.create_section_dict(connection, submission_form_id)
            print("Final Dict:- ", final_dict)

            if len(question_json) < 50:
                print("Submission is starting. Please wait!!!")
            else:
                print(f"The number of times forms are being submitted is {len(question_json)} and hence stopping the ACTION!!!")
                raise

            i = 0

            for question_dict in question_json:

                if not isinstance(question_dict, dict):
                    raise TypeError("Each item in question_json must be a dict.")

                i = i+1
                print("Submission Number :- ", i)

                linkedmain_audit_id_of_form_to_be_submitted = question_dict["audit_id_of_the_workflow"]

                site_id     = question_dict.get("site_id", 0)
                plant_id    = question_dict.get("plant_id", 0)
                area_id     = question_dict.get("area_id", 0)
                line_id     = question_dict.get("line_id", 0)
                resource_id = question_dict.get("resource_id", 0)

                updated_dict = copy.deepcopy(final_dict)  # Deepcopy so original doesn't get modified

                for section_key, section_data in updated_dict.items():
                    fields = section_data.get('fields', {})

                    for field_id, field_meta in fields.items():

                        if str(field_id) in question_dict:

                            # write the code here
                            answer = question_dict[str(field_id)]

                            # Add answer below fvf_main_field_type
                            field_meta['answer'] = answer

                question_array=  self.generate_dynamic_json(updated_dict)

                module_id, company_id = self.fetch_from_forms(connection, submission_form_id)

                authorization, email_next = self.users_func(connection, bot_user_id)

                json_payload = self.create_full_json(question_array, module_id, bot_user_id, site_id, plant_id, area_id, line_id, resource_id, linkedmain_audit_id_of_form_to_be_submitted, submission_form_id)

                try:
                    response = self.api_client.form_submission(json_payload, bot_user_id, authorization)

                    data = response.json()
                    value_temp =  {"status":"error","message":"No secondary form found"}

                    if response.status_code == 200 or data == value_temp:

                        print("Data posted successfully:", response.status_code)  # Successful update
                        print("Response Status:- ", response.text)

                        data = response.json()

                        fvf_main_audit_id = data.get('Root', {}).get('fvf_main_audit_id')

                        try:
                            if audit_id != 0:
                                response = self.api_client.audit_table_update(table_name = "form_via_form_main_audits",column_name = "bot_engine",value = linked_main_audit_id, cond_field_name = "fvf_main_audit_id",cond_value= fvf_main_audit_id,user_id_bot= bot_user_id, token= authorization)
                            else:
                                response = self.api_client.audit_table_update(table_name = "form_via_form_main_audits",column_name = "bot_engine",value = id, cond_field_name = "fvf_main_audit_id",cond_value= fvf_main_audit_id,user_id_bot= bot_user_id, token= authorization)

                            if response.status_code == 200:
                                print("Data posted successfully:", response.status_code)  # Successful update
                                print("Response Status:- ", response.text)
                            else:
                                print(f"Failed to post data. Status Code: {response.status_code}")  # Handle API failure

                            print("Response Status:- ", response.text)
                        except requests.exceptions.RequestException as e:
                            # Handle any request-related errors (e.g., network issues, API downtime)
                                print(f"Error occurred in function 'answer_update_in_an_audit': {e}")
                        finally:
                            # Final block always executes, useful for cleanup or logging purposes
                            print("Execution of updating answers in an audit is complete.")

                    else:
                        print(f"Failed to post data. Status Code: {response.status_code}")  # Handle API failure

                        print("Response Status:- ", response.text)
                        return False
                except requests.exceptions.RequestException as e:
                    # Handle any request-related errors (e.g., network issues, API downtime)
                        print(f"Error occurred in function 'submitting the form': {e}")
                finally:
                    # Final block always executes, useful for cleanup or logging purposes
                    print("Execution of submitting a form is complete.")    

            return True


        except Exception as e:
            print("Error occured in the function submit_a_form :- ", e)
            raise e
