"""Internal helper used by DFOS/PHP API functions: get_section."""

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



class GetSectionMixin:
    @staticmethod
    def get_section(connection, form_id):
        try:
            cur = connection.cursor()
            sql_query = f'''
                    SELECT sec.fvf_section_id, sec.fvf_section_name
                    FROM form_via_form_main_sections AS sec
                    WHERE sec.fvf_main_form_id = {form_id}
                    AND sec.deleted_at = "0000-00-00 00:00:00";
                            '''

            cur.execute(sql_query)  # Passing audit_id as a parameter
            result = cur.fetchall()
            section_id = [row[0] for row in result]
            section_name = [row[1] for row in result]

            return section_id, section_name
        except Exception as e:
            print(f"Error occurred in the func => get_section: {e}")
            raise
