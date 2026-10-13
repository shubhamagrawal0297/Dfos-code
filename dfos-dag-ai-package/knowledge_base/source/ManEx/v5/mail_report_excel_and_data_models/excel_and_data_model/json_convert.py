"""Excel / data-model function: json_convert."""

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



class JsonConvertMixin:
    def json_convert(self, query_result, json_mapping, number_of_submission = 1):
        try:
            connection = self.connection
            url = self.url
            next_form_dict = self.next_forms_dict

            final_list = []

            # Support dict OR list of dicts; replicate each item number_of_submission times
            items = query_result if isinstance(query_result, list) else [query_result]

            for row in items:
                if not isinstance(row, dict):
                    raise TypeError("Each item in query_result must be a dict.")

                for i in range(number_of_submission):
                    submission_json = {}

                    for key_id, mapping in json_mapping.items():

                        if isinstance(mapping, str) and mapping.startswith("{") and mapping.endswith("}"):

                            expr = mapping[1:-1]  # remove {}

                            # Replace [field] → query_result["field"]
                            for key in row.keys():
                                expr = expr.replace(f"['{key}']", f"row['{key}']")


                            try:
                                # value = eval(expr, {"row": query_result})
                                value = eval(expr, {"row": row})

                                submission_json[key_id] = value
                            except Exception as e:
                                print(f"Error evaluating expression {expr}: {e}")
                                raise 

                        else:

                            submission_json[key_id] = mapping

                    final_list.append(submission_json)

            return final_list


        except Exception as e:
            print("Error occured in the function json_convertor :- ", e)
            raise
