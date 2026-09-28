"""Internal helper used by DFOS/PHP API functions: fetch_form_id_audit_id."""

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



class FetchFormIdAuditIdMixin:
    @staticmethod
    def fetch_form_id_audit_id(connection, form_id, audit_id):
        try:
            cur = connection.cursor()

            sql_query = '''

                SELECT aud.fvf_main_audit_id
                FROM form_via_form_main_audits AS aud
                WHERE aud.deleted_at = 0 AND aud.linked_mainaudit_id = %s AND aud.fvf_main_form_id = %s;
    '''    

            cur.execute(sql_query, (audit_id, form_id))
            result = cur.fetchall()

            if result:
                return result[0][0]

            else:
                sql_query = '''

                    SELECT aud.fvf_main_audit_id
                    FROM form_via_form_main_audits AS aud
                    WHERE aud.deleted_at = 0 AND aud.fvf_main_audit_id = %s AND aud.fvf_main_form_id = %s;
    '''    

                cur.execute(sql_query, (audit_id, form_id))
                result = cur.fetchall()       

                return result[0][0]

        except Exception as e:
            print("Error occured in the function fetch_form_id_audit_id :- ", e)
            raise
