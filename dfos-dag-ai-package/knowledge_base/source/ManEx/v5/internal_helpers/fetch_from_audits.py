"""Internal helper used by DFOS/PHP API functions: fetch_from_audits."""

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



class FetchFromAuditsMixin:
    @staticmethod
    def fetch_from_audits(connection, audit_id):
        try:
            cur = connection.cursor()
            sql_query = '''          
                                SELECT ans.module_id as your_name_dag_id, ans.linked_mainaudit_id, ans.fvf_main_form_id, ans.user_id
                                FROM form_via_form_main_audits AS ans
                                WHERE ans.deleted_at = 0 and ans.fvf_main_audit_id = %s;
                                '''
                # print(sql_query)
            cur.execute(sql_query, (audit_id))
            result = cur.fetchall()

            return result[0][0], result[0][1], result[0][3]

        except Exception as e:
            print(f"Error occurred in the func => fetch_from_audits: {e}")
            raise
