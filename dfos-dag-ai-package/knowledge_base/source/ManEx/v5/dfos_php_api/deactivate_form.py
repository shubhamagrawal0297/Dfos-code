"""Frontend-facing DFOS/PHP API: deactivate_form."""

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



class DeactivateFormMixin:
    def deactivate_form(self,query_result, bot_user_id, form_id = None, universal_form_id = None):

        try:

            connection = self.connection
            cur = connection.cursor()

            url = self.url
            next_form_dict = self.next_forms_dict

            raw_form_ids = None
            raw_universal_form_ids = None

            form_ids_list = []
            universal_form_ids_list = []

            id_forms = []
            id_universal_forms = []

            if isinstance(query_result, list):
                query_result = query_result[0] if query_result else {}

            if not isinstance(query_result, dict):
                print("Error: query_result must be dict or non-empty list of dicts")
                raise ValueError("Invalid query_result type")

            if query_result.get("audit_id"):
                audit_id = query_result["audit_id"]
            elif query_result.get("fvf_main_audit_id"):
                audit_id = query_result["fvf_main_audit_id"]
            else:
                print("Error Audit Id Not Found!!!")
                raise ValueError("Audit id not found in query_result")

            print("Audit_id:- ", audit_id)

            if audit_id != 0:
                module_id, linked_main_audit_id, audit_user_id  = self.fetch_from_audits(connection, audit_id)

                if linked_main_audit_id == 0:
                    linked_main_audit_id = audit_id

            authorization, email_next = self.users_func(connection, bot_user_id)

            if form_id is not None:
                raw_form_ids = form_id
            elif "form_which_needs_to_be" in query_result:
                raw_form_ids = query_result.get("form_which_needs_to_be")

            if universal_form_id is not None:
                raw_universal_form_ids  = universal_form_id
            elif "universal_form_which_needs_to_be" in query_result:
                raw_universal_form_ids = query_result.get("universal_form_which_needs_to_be")

            if raw_form_ids is not None:
                temp_values = raw_form_ids
                if not isinstance(temp_values, (list, tuple, set)):
                    temp_values = [temp_values]

                for v in temp_values:
                    if v is None:
                        continue
                    if isinstance(v, (int, float)):
                        form_ids_list.append(int(v))
                    elif isinstance(v, str):
                        # Split comma-separated strings
                        parts = v.split(",")
                        for p in parts:
                            p = p.strip()
                            if not p:
                                continue
                            try:
                                form_ids_list.append(int(p))
                            except ValueError:
                                # If conversion fails, keep raw string
                                form_ids_list.append(p)

            # ---- helper-style inline parsing for universal_form_ids ----
            if raw_universal_form_ids is not None:
                temp_values = raw_universal_form_ids
                if not isinstance(temp_values, (list, tuple, set)):
                    temp_values = [temp_values]

                for v in temp_values:
                    if v is None:
                        continue
                    if isinstance(v, (int, float)):
                        universal_form_ids_list.append(int(v))
                    elif isinstance(v, str):
                        parts = v.split(",")
                        for p in parts:
                            p = p.strip()
                            if not p:
                                continue
                            try:
                                universal_form_ids_list.append(int(p))
                            except ValueError:
                                universal_form_ids_list.append(p)

            # 3) Debug prints where you can plug your own function later if needed
            if form_ids_list:
                print("working for form id:", form_ids_list)


                for form_id in form_ids_list:

                    query = '''
    SELECT id
    from form_via_form_ifblock_status AS f
    WHERE f.audit_id = %s AND f.form_id = %s
    ORDER BY id DESC LIMIT 1;
    '''
                    cur.execute(query, (linked_main_audit_id, form_id))
                    result = cur.fetchone()

                    if result:
                        id_forms.append(result[0])


            if universal_form_ids_list:
                print("working for universal form id:", universal_form_ids_list)

                for universal_form_id in universal_form_ids_list:

                    query = '''
    SELECT id
    from form_via_form_ifblock_status AS f
    JOIN form_via_form_main_forms AS forms ON forms.fvf_main_form_id = f.form_id
    WHERE f.audit_id = %s AND forms.universal_tag_id = %s AND  forms.deleted_at = 0
    ORDER BY id DESC LIMIT 1;
                    '''
                    cur.execute(query, (linked_main_audit_id, universal_form_id))
                    result = cur.fetchone()
                    print("Query Result for universal_form_id", universal_form_id, ":", result)
                    if result:
                        id_universal_forms.append(result[0])

            print("IDs for form_ids_list:", id_forms)
            print("IDs for universal_form_ids_list:", id_universal_forms)
            # ----- Activate normal form ids -----
            for id in id_forms:
                try:
                    resp = self.api_client.audit_table_update(
                        table_name="form_via_form_ifblock_status",
                        column_name="is_auditable",
                        value="0",
                        cond_field_name="id",   # change if needed
                        cond_value=id,
                        user_id_bot=bot_user_id,
                        token=authorization
                    )
                    if resp.status_code == 200:
                        print(f"Activated form (is_auditable=1) for fvf_main_form_id={id}")
                    else:
                        print(
                            f"Failed to activate form for fvf_main_form_id={id}. "
                            f"Status Code: {resp.status_code}, Response: {resp.text}"
                        )
                except requests.exceptions.RequestException as e:
                    print(f"Error while activating form id {id}: {e}")

            # ----- Activate universal form ids -----
            for id in id_universal_forms:
                try:
                    resp = self.api_client.audit_table_update(
                        table_name="form_via_form_ifblock_status",
                        column_name="is_auditable",
                        value="0",
                        cond_field_name="id",  # change if needed
                        cond_value=id,
                        user_id_bot=bot_user_id,
                        token=authorization
                    )
                    if resp.status_code == 200:
                        print(f"Activated universal form (is_auditable=1) for universal_fvf_main_form_id={id}")
                        print(f"Response: {resp.text}")
                    else:
                        print(
                            f"Failed to activate universal form for universal_fvf_main_form_id={id}. "

                            f"Status Code: {resp.status_code}, Response: {resp.text}"
                        )
                except requests.exceptions.RequestException as e:
                    print(f"Error while activating universal form id {id}: {e}")
            # =================== END NEW LOGIC ===================

            # you can choose what to return; keeping your old pattern:
            return True

        except Exception as e:
            print("Error occurred in function deactivate_form:", e)
            raise
