"""Internal helper used by DFOS/PHP API functions: fields."""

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



class FieldsMixin:
    @staticmethod
    def fields(connection, form_id):
        try:
            cur = connection.cursor()
            sql_query = f'''
                SELECT fiel.fvf_main_field_name, 
                    fiel.fvf_main_field_id, 
                    fiel.fvf_main_field_type,  
                    fiel.universal_tag_id,
                    fiel.fvf_section_id  -- Added section_id here
                FROM form_via_form_main_fields AS fiel
                WHERE fiel.fvf_main_form_id = {form_id}
                AND fiel.deleted_at = "0000-00-00 00:00:00";
            '''

            cur.execute(sql_query)
            result = cur.fetchall()

            data_dict = {
                row[1]: {
                    'field_name': row[0],
                    'fvf_main_field_type': row[2],
                    'universal_tag_id': row[3],
                    'section_id': row[4]  # Include section_id in the dictionary
                } for row in result
            }

            return data_dict
        except Exception as e:
            print(f"Error occurred in the func => fields: {e}")
            raise
