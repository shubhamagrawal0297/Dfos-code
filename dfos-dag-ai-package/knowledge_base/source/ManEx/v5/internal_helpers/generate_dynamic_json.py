"""Internal helper used by DFOS/PHP API functions: generate_dynamic_json."""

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



class GenerateDynamicJsonMixin:
    @staticmethod
    def generate_dynamic_json(full_section_data):
        try:
            final_question_array = []

            for section_key, section_info in full_section_data.items():
                section_id = section_info['section_id']  # fixed
                section_name = section_info['section_name']  # fixed
                fields_dict = section_info.get('fields', {})
                field_ids = list(fields_dict.keys())

                for i in range(0, len(field_ids), 3):  # Group questions by 3
                    question_set = []

                    for j in range(3):
                        if i + j < len(field_ids):
                            field_id = field_ids[i + j]
                            field_data = fields_dict[field_id]

                            question = {
                                "fvf_main_field_name": field_data['field_name'],
                                "is_nc_hold": "0",
                                "fvf_main_ans_id": "",
                                "task_target_date": "",
                                "answer": field_data.get("answer", ""),
                                "is_na": "0",
                                "nc_remark": "",
                                "fvf_main_field_option_id": field_data.get("sku_id", ""),
                                "is_nc_marked": "0",
                                "is_rnc": "0",
                                "is_improvement": "0",
                                "answer_remark": "",
                                "audit_temp_image": "",
                                "answer_number_value": "",
                                "fvf_qrscan_answer_id": "",
                                "fvf_main_field_option_value": "",
                                "fvf_main_field_id": str(field_id),
                                "workflow_userids": "",
                                "task_responsibility_id": "",
                                "location_latlong": "",
                                "workflow_type": 0,
                                "option_question_answer": [],
                                "answer_attachment": "",
                                "workflow_ncform_id": "",
                                "is_value": "",
                                "fvf_main_field_type": field_data['field_type']  # fixed key here too
                            }

                            question_set.append(question)

                    final_question_array.append({
                        "question_array": [question_set],
                        "fvf_section_name": section_name,
                        "fvf_section_id": str(section_id)
                    })

            return final_question_array

        except Exception as e:
            print(f"Error in generate_dynamic_json: {e}")
            raise
