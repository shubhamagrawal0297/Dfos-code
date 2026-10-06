"""Internal helper used by DFOS/PHP API functions: create_full_json."""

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
from ManEx.v5.internal_helpers.convert import ConvertMixin



class CreateFullJsonMixin:
    @staticmethod
    def create_full_json(question_array, submission_module_id, bot_user_id,site_id, plant_id, area_id, line_id, resource_id, linkedmain_audit_id_of_form_to_be_submitted, form_id):

        if linkedmain_audit_id_of_form_to_be_submitted != "":
            is_secondary_audit = 0
        else:
            is_secondary_audit = 1

        try:
            json_payload = {
        'plant_id': f'{plant_id}',
        'fvf_schedule_id': ' ',
        'form_unique_number': ' ',
        'linked_mainaudit_id': f'{linkedmain_audit_id_of_form_to_be_submitted}',
        'fvf_section_id': '',
        'is_secondary_audit': f'{is_secondary_audit}',
        'subresource_question': ' ',
        'sku_id': ' ',
        'is_process_termination': ' 0',
        'resource_question': ' ',
        'alarm_type': ' ',
        'audit_duration': '0.5',
        'fvf_main_audit_id': ' ',
        'form_material': ' ',
        'subresource_id': ' ',
        'area_id': f'{area_id}',
        'site_id': f'{site_id}',
        'form_answer_json': '',
        'sku_question': ' ',
        'alarm_notification_id': ' ',
        'reference_answer_id': '',
        'proxy_date': ' ',
        'proxydate_question': ' ',
        'nc_id': ' ',
        'fvf_main_form_id': f'{form_id}',
        'line_id': f'{line_id}',
        'fvf_qrcode_id': ' ',
        'module_id': f'{submission_module_id}', 
        'resource_id': f'{resource_id}',
        'user_id': f'{bot_user_id}',
        'form_resource': '',
        'form_answer_json': json.dumps(question_array, default=ConvertMixin.convert)

    }
            return json_payload
        except Exception as e:
            print(f"Error occurred in the function create_full_json: {e}")
            raise
