"""Frontend-facing DFOS/PHP API: answer_update_in_an_audit."""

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



class AnswerUpdateInAnAuditMixin:
    def answer_update_in_an_audit(self, query_result, form_id = None, field_id = None, new_answer = None):
        try:

                if isinstance(query_result, list):

                    audit_id = query_result[0]['answer_update_audit_id']
                    row = query_result[0]

                    if row.get("new_answer"):
                        new_answer = query_result[0]['new_answer']

                    if row.get("answer_update_form_id"):
                        form_id = query_result[0]['answer_update_form_id']

                    if row.get("answer_update_field_id"):
                        field_id = query_result[0]['answer_update_field_id']

                elif isinstance(query_result, dict):

                    audit_id = query_result.get("answer_update_audit_id")

                    if query_result.get("new_answer"):
                        new_answer = query_result.get("new_answer")

                    if query_result.get("answer_update_form_id"):
                        form_id = query_result.get("answer_update_form_id")

                    if query_result.get("answer_update_field_id"):
                        field_id = query_result.get("answer_update_field_id")


                if isinstance(new_answer, Decimal): 
                    new_answer = str(new_answer)     

                try:
                    response = self.api_client.update_answer(audit_id, form_id, field_id, new_answer)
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
                        print(f"Error occurred in function 'answer_update_in_an_audit': {e}")
                finally:
                    # Final block always executes, useful for cleanup or logging purposes
                    print("Execution of updating answers in an audit is complete.")

        except Exception as e:
            print("Error occured in the function answer_update_in_an_audit :- ", e)
            raise
