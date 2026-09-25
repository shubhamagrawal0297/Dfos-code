"""Frontend-facing DFOS/PHP API: trigger_api_if_allowed."""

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



class TriggerApiIfAllowedMixin:
    def trigger_api_if_allowed(self, api_url, type="GET", payload=None, headers=None):
        """
        Trigger an API (GET or POST) only if the domain is in the allowed master list.

        Args:
            api_url (str): API endpoint URL.
            type (str): "GET" or "POST" (default: GET)
            payload (dict, optional): JSON or params to send.
            headers (dict, optional): Headers to include.

        Returns:
            dict | None: JSON response if successful; None if blocked or failed.
        """

        try:
            # --- Internal master domain list ---
            allowed_domains_master = [
                "cdgn-iot.mindacorp.com"
            ]

            parsed_url = urlparse(api_url)
            domain = parsed_url.netloc

            # --- Check domain permission ---
            if not any(allowed_domain in domain for allowed_domain in allowed_domains_master):
                print(f"🚫 Domain '{domain}' not allowed. Skipping API trigger.")
                return None

            # --- Prepare the request ---
            try:
                if type.lower() == "post":
                    if payload and headers:
                        response = requests.post(api_url, json=payload, headers=headers, timeout=10)
                    elif payload:
                        response = requests.post(api_url, json=payload, timeout=10)
                    elif headers:
                        response = requests.post(api_url, headers=headers, timeout=10)
                    else:
                        response = requests.post(api_url, timeout=10)

                elif type.lower() == "get":
                    if payload and headers:
                        response = requests.get(api_url, params=payload, headers=headers, timeout=10)
                    elif payload:
                        response = requests.get(api_url, params=payload, timeout=10)
                    elif headers:
                        response = requests.get(api_url, headers=headers, timeout=10)
                    else:
                        response = requests.get(api_url, timeout=10)

                else:
                    print(f"⚠️ Unsupported request type '{type}'. Only GET or POST allowed.")
                    return None

                # --- Validate response ---
                response.raise_for_status()
                print(f"✅ {type.upper()} API triggered successfully for {domain}")
                return response.json()

            except requests.exceptions.RequestException as e:
                print(f"❌ Failed to call API {api_url}: {e}")
                raise

        except Exception as e:
            print("Error occurred in function trigger_api_if_allowed:", e)
            raise
