"""Frontend-facing DFOS/PHP API: machine_add_in_the_schedule_created."""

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



class MachineAddInTheScheduleCreatedMixin:
    def machine_add_in_the_schedule_created(self,schedule_id,machine_id, bot_user_id):

        try:

            connection = self.connection
            url = self.url
            next_form_dict = self.next_forms_dict

            authorization, email_next = self.users_func(connection, bot_user_id)

            try:
                response = self.api_client.audit_table_update(table_name = "form_via_form_schedules",column_name = "resource_id" ,value= machine_id, cond_field_name= "fvf_schedule_id",cond_value = schedule_id ,user_id_bot = bot_user_id, token= authorization)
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
                print(f"Error occurred in function 'machine_add_in_the_schedule_created': {e}")
            finally:
                # Final block always executes, useful for cleanup or logging purposes
                print("Execution of 'machine_add_in_the_schedule_created' is complete.")   


        except Exception as e:
            print("Error occurred in function machine_add_in_the_schedule_created:", e)
            raise
