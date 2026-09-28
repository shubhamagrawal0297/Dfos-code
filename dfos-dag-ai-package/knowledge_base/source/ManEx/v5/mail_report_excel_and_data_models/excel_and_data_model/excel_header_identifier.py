"""Excel / data-model function: excel_header_identifier."""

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



class ExcelHeaderIdentifierMixin:
    def excel_header_identifier(self, query_result, column_mapping):
        try:

            def _coerce_to_datetime_any(header_val):
                """
                Try hard to convert header (str/datetime/number) to a datetime.
                Supports:
                - str (e.g., '01-08-2025', '8/1/25', 'Aug 01, 2025', '2025-08-01')
                - datetime / date
                - Excel date serials (float/int) assuming 1899-12-30 origin
                """
                # Already a datetime/date?
                try:
                    import datetime as _dt  # likely already imported in your file
                    if isinstance(header_val, (_dt.datetime, _dt.date)):
                        return _dt.datetime(header_val.year, header_val.month, header_val.day)
                except Exception:
                    pass

                # Excel serial (int/float)?
                try:
                    if isinstance(header_val, (int, float)):
                        # Excel's serial date system (works for modern .xlsx). 25569 = 1970-01-01
                        # Pandas handles this well via to_datetime(..., origin='1899-12-30', unit='D')
                        return pd.to_datetime(header_val, unit="D", origin="1899-12-30").to_pydatetime()
                except Exception:
                    pass

                # String — try robust parsing with dayfirst, then fallback
                s = str(header_val).strip()
                if not s:
                    raise ValueError("Empty header cannot be parsed as date")

                # Try day-first first (common in your use-case), then fallback
                try:
                    return pd.to_datetime(s, errors="raise", dayfirst=True).to_pydatetime()
                except Exception:
                    return pd.to_datetime(s, errors="raise", dayfirst=False).to_pydatetime()


            def _slice_from_fetch_spec(fetch_spec: str, formatted: str) -> str:
                """fetch[1&&2] => positions 1..2 (1-based, inclusive); fetch[3] => pos 3."""
                spec = str(fetch_spec).strip()
                if "&&" in spec:
                    s, e = spec.split("&&", 1)
                    s_i = max(1, int(s))
                    e_i = max(s_i, int(e))
                    return formatted[s_i-1:e_i]
                else:
                    p = int(spec)
                    if p <= 0 or p > len(formatted):
                        return ""
                    return formatted[p-1:p]


            def _trim_leading_zero(num_str: str) -> str:
                try:
                    return str(int(num_str)) if num_str and num_str.strip("0") != "" else "0"
                except Exception:
                    return num_str

            connection = self.connection
            url = self.url
            next_form_dict = self.next_forms_dict

            # ---------- Resolve audit + file path ----------
            if isinstance(query_result, list):
                query_result = query_result[0]

            if not isinstance(query_result, dict):
                print("Error: query_result must be dict or list[dict]")
                raise

            if query_result.get("audit_id"):
                audit_id = query_result["audit_id"]
            elif query_result.get("fvf_main_audit_id"):
                audit_id = query_result["fvf_main_audit_id"]
            else:
                print("Error Audit Id Not Found!!!")
                raise

            excel_path = query_result.get("excel_path")
            if not excel_path:
                print("Error Excel Path Not Found!!!")
                raise

            if audit_id != 0:
                module_id, linked_main_audit_id, audit_user_id = self.fetch_from_audits(connection, audit_id)
                if linked_main_audit_id == 0:
                    linked_main_audit_id = audit_id

            file_path = f"//home/airflowdfos/attachments/ManEx/manage_data_in_data_model/{module_id}/{excel_path}"
            self.create_directory_for_file(file_path)
            _ = self.download_file(excel_path, file_path, url)

            print("File size:", os.path.getsize(file_path))

            # ---------- Read file ----------
            ext = os.path.splitext(file_path)[1].lower()
            if ext == '.csv':
                df = pd.read_csv(file_path, header=0)
            elif ext == ".xlsx":
                df = pd.read_excel(file_path, engine="openpyxl", header=0)

            elif ext == ".xls":
                df = pd.read_excel(file_path, engine="xlrd", header=0)  # requires xlrd==1.2.0
            else:
                self.delete_file(file_path)
                print("Error 404:- FIle format is wrong!!!")
                raise

            # Clean up temp
            self.delete_file(file_path)

            # ---------- Prepare mappings ----------
            column_mapping = column_mapping or {}

            # 0) Split mapping rules: literals vs placeholders
            exact_literal_keys = {}
            placeholder_rules = []   # list of dicts with parsed rule details

            for k, v in column_mapping.items():
                if isinstance(k, str) and (k.startswith("{") and k.endswith("}")):
                    # Expect pattern like: {date_format[dd-mm-yyyy]->fetch[1&&2]}
                    rule = k[1:-1].strip()  # strip { }
                    # very small parser for this specific grammar
                    # left part: date_format[...], right: fetch[...]
                    if "date_format[" in rule and "]->fetch[" in rule and rule.endswith("]"):
                        left, fetch_part = rule.split("]->fetch[", 1)
                        fetch_part = fetch_part[:-1]  # drop trailing ']'
                        fmt_token = left.split("date_format[", 1)[1]
                        fmt_token = fmt_token.rstrip("]")

                        # store destination template (may contain {fetch[...]})
                        placeholder_rules.append({
                            "format_spec": fmt_token,     # e.g., "dd-mm-yyyy"
                            "fetch_spec": fetch_part,     # e.g., "1&&2"
                            "dest_template": v            # e.g., "day_{fetch[1&&2]}"
                        })
                elif isinstance(k, str) and not (k.startswith("[") and k.endswith("]")):
                    exact_literal_keys[k] = v

            # 1) Build rename map starting with exact/literal matches
            orig_cols = list(df.columns)
            rename_map = {}
            for col in orig_cols:
                if col in exact_literal_keys:
                    rename_map[col] = exact_literal_keys[col]

            # --- Helpers for placeholder processing ---
            def _strftime_from_token(fmt_token: str) -> str:
                """
                Map tokens like 'dd-mm-yyyy' to strftime '%d-%m-%Y'.
                Supports dd, mm, yyyy, yy. Everything else passes through.
                """
                # ordered replacements to avoid collisions (yyyy before yy)
                out = fmt_token
                out = out.replace("yyyy", "%Y")
                out = out.replace("yy", "%y")
                out = out.replace("dd", "%d")
                out = out.replace("mm", "%m")
                return out

            def _slice_from_fetch_spec(fetch_spec: str, formatted: str) -> str:
                """
                fetch_spec examples:
                '1&&2'  -> substring positions 1..2 inclusive (1-based)
                '3'     -> just position 3 (1-based)
                """
                spec = fetch_spec.strip()
                if "&&" in spec:
                    s, e = spec.split("&&", 1)
                    try:
                        s_i = max(1, int(s))
                        e_i = max(s_i, int(e))
                    except:
                        return ""
                    # convert to 0-based indexing and slice inclusive end
                    return formatted[s_i-1:e_i]
                else:
                    # single position
                    try:
                        p = int(spec)
                    except:
                        return ""
                    if p <= 0 or p > len(formatted):
                        return ""
                    return formatted[p-1:p]

            def _apply_dest_template(template: str, token: str) -> str:
                """
                Replace {fetch[...]} marker inside template with the token,
                and trim leading zeros numerically (01 -> 1).
                """
                # reduce leading zeros robustly
                try:
                    trimmed = str(int(token)) if token and token.strip("0") != "" else "0"
                except:
                    trimmed = token

                # Replace any {fetch[...]} occurrence with trimmed token
                out = template
                # very permissive: replace any pattern like {fetch[...]}
                import re
                out = re.sub(r"\{fetch\[[^\]]*\]\}", trimmed, out)
                return out

            # 2) Apply placeholder rules (date_format -> fetch) to remaining headers
            if placeholder_rules:
                for col in orig_cols:
                    if col in rename_map:
                        continue

                    header_val = col
                    for rule in placeholder_rules:
                        fmt_token   = rule["format_spec"]      # we expect 'dd-mm-yyyy'
                        fetch_spec  = rule["fetch_spec"]       # e.g. '1&&2'
                        dest_tmpl   = rule["dest_template"]    # e.g. 'day_{fetch[1&&2]}'

                        # ✅ Normalize to dd-mm-yyyy regardless of original header format
                        try:
                            dt_val    = _coerce_to_datetime_any(header_val)
                            normalized = dt_val.strftime("%d-%m-%Y")  # <-- forced normalization
                        except Exception:
                            continue  # not a date-like header; try next rule or leave unmapped

                        # Apply fetch relative to normalized 'dd-mm-yyyy'
                        try:
                            token   = _slice_from_fetch_spec(fetch_spec, normalized)
                            token   = _trim_leading_zero(token)  # 01 -> 1
                            import re
                            dest    = re.sub(r"\{fetch\[[^\]]*\]\}", token, dest_tmpl)
                            rename_map[col] = dest
                            break
                        except Exception:
                            continue
            else:
                # no placeholder rules → keep your earlier default behavior:
                # map date-like headers to "day_dd"
                for col in orig_cols:
                    if col in rename_map:
                        continue
                    header = col if isinstance(col, str) else str(col)
                    try:
                        dt_val = pd.to_datetime(header, errors="raise", dayfirst=True)
                        dd = dt_val.strftime("%d")
                        rename_map[col] = f"day_{dd}"
                    except Exception:
                        pass  # non-date stays unmapped

            # 3) Apply renames
            if rename_map:
                df = df.rename(columns=rename_map)

            # 4) Duplicate detection — fail fast with helpful details
            dups = df.columns[df.columns.duplicated()].tolist()
            if dups:
                # Build reverse map: target -> [sources...] for clarity
                reverse_map = {}
                for src, tgt in rename_map.items():
                    reverse_map.setdefault(tgt, []).append(src)
                for c in df.columns:
                    reverse_map.setdefault(c, reverse_map.get(c, []))

                msg_lines = ["Duplicate column names detected after rename:"]
                for t in sorted(set(dups)):
                    sources = reverse_map.get(t, [])
                    if not sources:
                        # fallback reconstruction
                        new_cols = list(df.rename(columns=rename_map).columns)
                        sources = [s for s in orig_cols if new_cols[orig_cols.index(s)] == t]
                    msg_lines.append(f"  - '{t}' <= from headers: {sources}")
                err_msg = "\n".join(msg_lines)
                print("❌", err_msg)
                raise Exception(err_msg)

            print("Headers after identification:- ", list(df.columns))
            return df

        except Exception as e:
            print("Error occured in the function excel_header_identifier :- ", e)
            raise e
