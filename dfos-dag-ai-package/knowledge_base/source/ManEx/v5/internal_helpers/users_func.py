"""Internal helper used by DFOS/PHP API functions: users_func."""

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



class UsersFuncMixin:
    @staticmethod
    def users_func(connection, user_id):
        try:
            cur = connection.cursor()

            sql_query = '''
                        SELECT us.Authorization, us.email
                        FROM users AS us
                        WHERE us.user_id = %s
                        AND us.deleted_at = "0000-00-00 00:00:00";
                            '''

            cur.execute(sql_query, (user_id))  # Passing audit_id as a parameter
            result = cur.fetchall()
            return result[0][0], result[0][1]

        except Exception as e:
            print(f"Error occurred in the func => users_func: {e}")
            raise
