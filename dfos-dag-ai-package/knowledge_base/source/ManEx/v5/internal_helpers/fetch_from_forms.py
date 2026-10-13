"""Internal helper used by DFOS/PHP API functions: fetch_from_forms."""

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



class FetchFromFormsMixin:
    @staticmethod
    def fetch_from_forms(connection, form_id):
        try:
            cur = connection.cursor()

            sql_query = '''
            SELECT forms.module_id, forms.company_id
            FROM form_via_form_main_forms AS forms
            WHERE forms.deleted_at = 0 AND forms.fvf_main_form_id = %s ;
    '''            
            cur.execute(sql_query, (form_id))
            result = cur.fetchall()

            return result[0][0], result[0][1]

        except Exception as e:
            print("Error occured in the function fetch_from_forms:- ", e)
            raise
