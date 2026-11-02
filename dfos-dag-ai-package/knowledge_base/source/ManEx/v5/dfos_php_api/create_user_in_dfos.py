"""Frontend-facing DFOS/PHP API: create_user_in_dfos."""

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



class CreateUserInDfosMixin:
    def create_user_in_dfos(self, query_result, firstname, lastname, email, employee_id, bot_user_id, user_modules = None, user_forms  = None):
        try:

    # user_creation_api(self,firstname: str, lastname: str,email : str, employee_id: str, bot_user_id: str, auth_token: str,user_modules = None, user_forms  = None)

            connection = self.connection
            url = self.url
            next_form_dict = self.next_forms_dict

            records = query_result if isinstance(query_result, list) else [query_result]

            all_user_ids = []  # <-- added

            bot_user_id_val = int(bot_user_id)

            authorization, email_next = self.users_func(connection, bot_user_id_val)  # authorization == auth_token

            for qr in records:
                if not isinstance(qr, dict):
                    raise ValueError("Each item in query_result must be a dict.")

                first_name_val  =  qr.get(firstname)
                last_name_val   = qr.get(lastname)
                email_val       = qr.get(email)
                employee_id_val = qr.get(employee_id)

                for k,v in [
                    (firstname, first_name_val),
                    (lastname, last_name_val),
                    (email, email_val),
                    (employee_id, employee_id_val)
                ]:
                    if v is None:
                        raise ValueError(f"Missing required value for key '{k}' in query_result.")

                if user_modules is None:
                    modules_val = None
                else:
                    modules_source = qr.get(user_modules) if isinstance(user_modules, str) and user_modules in qr else user_modules
                    if modules_source is None:
                        modules_val = None
                    elif isinstance(modules_source, (list, tuple, set)):
                        modules_val = [str(x).strip() for x in modules_source if str(x).strip() != ""]
                        modules_val = modules_val or None
                    elif isinstance(modules_source, str):
                        parts = [p.strip() for p in modules_source.split(",")]
                        modules_val = [p for p in parts if p != ""] or None
                    else:
                        tmp = str(modules_source).strip()
                        modules_val = [tmp] if tmp != "" else None


                if user_forms is None:
                    forms_val = None
                else:
                    # If it's a string like "1245,34,567", keep it as-is
                    if isinstance(user_forms, str):
                        forms_val = user_forms.strip()
                    # If it’s list/tuple, convert to comma-separated string
                    elif isinstance(user_forms, (list, tuple, set)):
                        forms_val = ",".join(str(x).strip() for x in user_forms if str(x).strip())
                    else:
                        forms_val = str(user_forms).strip() or None

                # ------------------------
                # Call the API (4 cases)
                # ------------------------
                # Prefer self.api_client.user_creation_api if available; otherwise use self.user_creation_api
                _creator = getattr(getattr(self, "api_client", self), "user_creation_api", None)
                if _creator is None:
                    _creator = getattr(self, "user_creation_api")  # will raise if missing

                if not modules_val and not forms_val:
                    # Neither modules nor forms present
                    resp = _creator(
                        firstname=first_name_val,
                        lastname=last_name_val,
                        email=email_val,
                        employee_id=str(employee_id_val),
                        bot_user_id=str(bot_user_id_val),
                        auth_token=str(authorization)
                    )

                elif not modules_val and forms_val:
                    # Forms present only
                    resp = _creator(
                        firstname=first_name_val,
                        lastname=last_name_val,
                        email=email_val,
                        employee_id=str(employee_id_val),
                        bot_user_id=str(bot_user_id_val),
                        auth_token=str(authorization),
                        user_forms=forms_val
                    )

                elif modules_val and not forms_val:
                    # Modules present only
                    resp = _creator(
                        firstname=first_name_val,
                        lastname=last_name_val,
                        email=email_val,
                        employee_id=str(employee_id_val),
                        bot_user_id=str(bot_user_id_val),
                        auth_token=str(authorization),
                        user_modules=modules_val
                    )

                else:
                    # Both present
                    resp = _creator(
                        firstname=first_name_val,
                        lastname=last_name_val,
                        email=email_val,
                        employee_id=str(employee_id_val),
                        bot_user_id=str(bot_user_id_val),
                        auth_token=str(authorization),
                        user_modules=modules_val,
                        user_forms=forms_val
                    )

                print("Response:- ", resp)

                # ---------- Normalize to plain data ----------
                try:
                    data = resp.json() if hasattr(resp, "json") else resp
                    print("Response JSON:", data)
                except Exception:
                    # If not JSON or parsing failed, fall back to text/resp
                    try:
                        print("Response Text:", resp.text)
                    except Exception:
                        pass
                    data = resp  # keep whatever we have

                # ------------------------
                # Extract user_ids from resp
                # ------------------------
                extracted = []

                if isinstance(data, dict):
                    # ✅ Handle your specific API format first
                    if data.get("status") == "success" and isinstance(data.get("Root"), dict):
                        root_data = data["Root"]
                        user_id = root_data.get("user_id")
                        if user_id is not None:
                            extracted.append(str(user_id))

                    # ✅ Fallbacks (other possible formats)
                    elif isinstance(data.get("user_ids"), list):
                        for x in data["user_ids"]:
                            if x is not None:
                                extracted.append(str(x).strip())

                    elif isinstance(data.get("data"), dict):
                        d = data["data"]
                        if isinstance(d.get("user_ids"), list):
                            for x in d["user_ids"]:
                                if x is not None:
                                    extracted.append(str(x).strip())
                        elif isinstance(d.get("records"), list):
                            for r in d["records"]:
                                if isinstance(r, dict):
                                    uid = r.get("user_id") or r.get("id")
                                    if uid is not None:
                                        extracted.append(str(uid).strip())
                        else:
                            uid = d.get("user_id") or d.get("id")
                            if uid is not None:
                                extracted.append(str(uid).strip())

                    else:
                        uid = data.get("user_id") or data.get("id")
                        if uid is not None:
                            extracted.append(str(uid).strip())

                elif isinstance(data, list):
                    for item in data:
                        if isinstance(item, dict):
                            uid = item.get("user_id") or item.get("id")
                            if uid is not None:
                                extracted.append(str(uid).strip())
                        elif item is not None:
                            extracted.append(str(item).strip())

                elif data is not None:
                    # Last resort – stringify only the normalized data (not the Response object)
                    extracted.append(str(data).strip())

                # ✅ Add to main list
                all_user_ids.extend(extracted)

            # ✅ De-duplicate while preserving order
            seen, final = set(), []
            for _id in all_user_ids:
                if _id not in seen:
                    seen.add(_id)
                    final.append(_id)

            return final

        except Exception as e:
            print("Error occured in the function create_user_in_dfos :- ", e)
            raise e
