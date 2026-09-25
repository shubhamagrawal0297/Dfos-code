"""Internal helper used by DFOS/PHP API functions: create_section_dict."""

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
from ManEx.v5.internal_helpers.get_section import GetSectionMixin
from ManEx.v5.internal_helpers.fields import FieldsMixin



class CreateSectionDictMixin:
    @staticmethod
    def create_section_dict(connection, submission_form_id):
        # Get sections
        section_id, section_name = GetSectionMixin.get_section(connection, submission_form_id)
        # print("Section ids:- ", section_id, " Section names:- ", section_name)

        # Get fields data
        data_dict = FieldsMixin.fields(connection, submission_form_id)
        # print("Data Dict:- ", data_dict)

        # Create the final dictionary
        final_dict = {}

        # Loop through each section
        for idx, sec_id in enumerate(section_id):
            section = {
                'section_id': sec_id,
                'section_name': section_name[idx],
                'fields': {}
            }

            # Loop through the fields and attach to the correct section
            for field_id, field_info in data_dict.items():
                if field_info.get('section_id') == sec_id:
                    section['fields'][field_id] = {
                        'field_name': field_info['field_name'],
                        'universal_tag_id': field_info['universal_tag_id'],
                        'field_type': field_info['fvf_main_field_type']
                    }

            # Add section to final_dict using its ID
            final_dict[f"{sec_id}"] = section

        return final_dict
