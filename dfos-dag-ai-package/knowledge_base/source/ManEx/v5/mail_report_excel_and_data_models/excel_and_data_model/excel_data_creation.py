"""Excel / data-model function: excel_data_creation."""

from datetime import datetime, timedelta, timezone, date
import base64
import calendar
import copy
import json
import os
import subprocess
import tempfile
from urllib.parse import urlparse

import pandas as pd
import requests

from ManEx.v5.database_connection_and_query_helpers.connections import (
    connection_for_data_model,
    connection_for_iot_data_transformation,
)
from ManEx.v5.mail_report_excel_and_data_models.smtp import smtp_senders as bot_func_v2



class ExcelDataCreationMixin:
    def excel_data_creation(self, query_result, operation, headers_creation):
        """
        Create a single normalized row/rows of data from an Excel/CSV based on a strict column mapping.

        headers_creation: { alias/new_name : excel_header_in_file }
        Example:
            {
            "to_be_del_q": "To be del.",
            "to_be_del_amt": "To be del.",
            "to_be_inv_q": "To be inv.",
            "to_be_inv_amt": "To be inv.",
            ...
            }
        """
        try:
            import os, re
            import pandas as pd

            if not isinstance(headers_creation, dict) or not headers_creation:
                raise ValueError("headers_creation must be a non-empty dict of {alias: excel_header}.")

            # Normalize input to a single dict (we only use the first record if a list is given)
            rec = (query_result[0] if isinstance(query_result, list) and query_result else query_result)
            if not isinstance(rec, dict):
                raise ValueError("query_result must be a dict or a non-empty list[dict].")

            # Resolve audit_id
            audit_id = rec.get("audit_id") or rec.get("fvf_main_audit_id")
            if not audit_id:
                raise ValueError("Error Audit Id Not Found!!!")

            # Must read from excel
            if "excel" not in (operation or "").lower():
                raise ValueError("operation must include 'excel' for excel_data_creation.")

            excel_path = rec.get("excel_path")
            if not excel_path:
                raise ValueError("Error Excel Path Not Found!!! (required for 'excel')")

            # Download to a temp path (your existing helpers)
            file_path = f"//home/airflowdfos/attachments/ManEx/manage_data_in_data_model/{audit_id}/{excel_path}"
            self.create_directory_for_file(file_path)
            _ = self.download_file(excel_path, file_path, self.url)

            try:
                ext = os.path.splitext(file_path)[1].lower()
                if ext == ".csv":
                    df = pd.read_csv(file_path, header=0)
                elif ext in (".xlsx", ".xls"):
                    df = pd.read_excel(file_path, engine="openpyxl", header=0)
                else:
                    raise ValueError("Unsupported file format. Use .csv, .xlsx, or .xls")

                # Clean header whitespace / non-breaking spaces
                df.columns = [str(c).replace("\xa0", " ").strip() for c in df.columns]

                # ---- Build alias queues per target Excel header (order matters) ----
                # e.g. {"To be del.": ["to_be_del_q", "to_be_del_amt"], "To be inv.": ["to_be_inv_q", "to_be_inv_amt"], ...}
                alias_queue_by_header = {}
                for alias, header in headers_creation.items():
                    alias_queue_by_header.setdefault(header, []).append(alias)

                # Count how many occurrences we actually have for each base header in the file
                # (pandas mangles dups like 'Header', 'Header.1', 'Header.2'...)
                def base_header(name):
                    # strip trailing ".digits" (handles 'To be inv..1' too)
                    return re.sub(r"\.\d+$", "", name)

                occur_count_by_header = {}
                for col in df.columns:
                    bh = base_header(col)
                    occur_count_by_header[bh] = occur_count_by_header.get(bh, 0) + 1

                # Validate we have enough occurrences for requested aliases
                missing = []
                for hdr, queue in alias_queue_by_header.items():
                    if occur_count_by_header.get(hdr, 0) < len(queue):
                        missing.append(f"'{hdr}' (need {len(queue)}, found {occur_count_by_header.get(hdr, 0)})")
                if missing:
                    raise ValueError(
                        "Missing expected Excel header occurrences: "
                        + "; ".join(missing)
                        + f". Available columns: {list(df.columns)}"
                    )

                # ---- Single left-to-right pass to assign aliases deterministically ----
                new_cols = []
                # keep a working copy of queues we can pop from
                work_queues = {h: q.copy() for h, q in alias_queue_by_header.items()}

                for col in df.columns:
                    bh = base_header(col)
                    if bh in work_queues and work_queues[bh]:
                        # assign next alias in queue for this header occurrence
                        alias = work_queues[bh].pop(0)
                        new_cols.append(alias)
                    else:
                        # leave untouched (will be dropped later if not in keep list)
                        new_cols.append(col)

                df.columns = new_cols

                # ---- Keep only the aliases, in the exact order provided by headers_creation ----
                keep_aliases = [alias for alias in headers_creation.keys() if alias in df.columns]
                df = df[keep_aliases].copy()

                # ---- Final guard: if any alias still appears twice, drop later duplicates ----
                if df.columns.duplicated().any():
                    dups = df.columns[df.columns.duplicated()].tolist()
                    print(f"⚠️ Duplicate aliases after mapping; keeping first occurrence and dropping next: {dups}")
                    df = df.loc[:, ~df.columns.duplicated()].copy()

                # Add audit reference
                df["reference_audit_id"] = audit_id

                print("Data Headers:- ")
                print(df.columns.tolist())

                return df

            finally:
                self.delete_file(file_path)

        except Exception as e:
            print("Error occured in the function excel_data_creation :- ", e)
            raise
