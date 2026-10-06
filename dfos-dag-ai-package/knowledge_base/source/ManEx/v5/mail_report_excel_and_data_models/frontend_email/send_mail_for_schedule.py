"""Frontend-facing: send schedule reminder emails."""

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



class SendMailForScheduleMixin:
    @staticmethod
    def _handle_schedule_reminder(query, connection, url, today_date):
        try:

            def message_handle_schedule_reminder(connection, url, schedule, today_date):
                try:

                    scheduled_form_id = schedule.get("scheduled_form_id", "")
                    send_for_start_date = schedule.get("send_for_start_date", "")

                    if isinstance(today_date, datetime):
                        today_dt = today_date
                    else:
                        today_dt = datetime.strptime(str(today_date)[:19], "%Y-%m-%d %H:%M:%S") \
                                if len(str(today_date)) > 10 else \
                                datetime.strptime(str(today_date), "%Y-%m-%d")

                    # ---------- Normalize send_for_start_date ----------
                    if isinstance(send_for_start_date, datetime):
                        start_dt = send_for_start_date
                    else:
                        start_dt = datetime.strptime(str(send_for_start_date)[:19], "%Y-%m-%d %H:%M:%S") \
                            if len(str(send_for_start_date)) > 10 else \
                            datetime.strptime(str(send_for_start_date), "%Y-%m-%d")

                    # ---------- Calculate difference ----------
                    x_days = (start_dt.date() - today_dt.date()).days

                    print("Days Difference :- ", x_days)


                    qa = schedule.get("question_answer") or {}
                    # print("QA:- ", qa)
                    # print("Scheudle:- ", schedule)


                    cur = connection.cursor()
                    query = '''
    SELECT forms.fvf_main_form_name
    FROM form_via_form_main_forms AS forms
    WHERE forms.deleted_at = 0 AND forms.fvf_main_form_id = %s ;                    
    '''
                    cur.execute(query, (scheduled_form_id))
                    result = cur.fetchall()
                    form_name = result[0][0]

                    qa_rows = ""

                    if qa:

                        for q, a in qa.items():
                            if isinstance(a, list):
                                a = ", ".join([str(x) for x in a if x is not None])
                            else:
                                a = "" if a is None else str(a)

                            qa_rows += f"""
                            <tr>
                                <th style="padding: 10px; background-color: #f9f9f9; text-align: left; border-bottom: 1px solid #ddd;">
                                    {q}
                                </th>
                                <td style="padding: 10px; border-bottom: 1px solid #ddd;">
                                    {a}
                                </td>
                            </tr>
                            """

                    message = f'''
    <!DOCTYPE html>
    <html>
    <body style="font-family: Arial, sans-serif; color: #333; font-size: 14px; background-color: #f9f9f9; padding: 20px;">

    <div style="max-width: 600px; margin: auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">

    <div style="text-align: center; padding: 15px 0;">
        <img src="{url}assets/image_used/logo_name.png" width="100">
    </div>

    <p style="font-size: 16px;">Dear Sir/Ma'am,</p>

    <p>
        This is a gentle reminder that the 
        <strong style="color:#0056b3;">{form_name}</strong> form 
        is scheduled to start in 
        <strong style="color:#0056b3;">{x_days}</strong> days.
    </p>

    <table style="width: 100%; border-collapse: collapse; margin: 12px 0 20px; font-size: 14px;">
        <tr>
            <th style="padding: 10px; background-color: #f0f0f0; text-align: left; border-bottom: 1px solid #ddd; width: 40%;">
                Scheduled Start Date
            </th>
            <td style="padding: 10px; border-bottom: 1px solid #ddd;">
                {send_for_start_date}
            </td>
        </tr>
        {qa_rows}
    </table>

            <p style="margin-top: 20px; font-size: 14px; color: #555;">Best Regards,</p>
            <p style="font-size: 14px; color: #222;">Df-OS</p>

        <!-- Footer -->
        <div style="background-color: #f8f9fa; color: #555; padding: 10px; margin-top: 20px; display: flex; justify-content: space-between; align-items: center; font-size: 12px; border-top: 1px solid #ddd; border-radius: 0 0 6px 6px;">
            <div>© Powered by Df-OS</div>
            <div>
                <img src="{url}assets/image_used/logo_name.png" alt="dfos-logo" width="60">
            </div>
        </div>

    </div>
    </body>
    </html>
                    '''
                    return message
                except Exception as e:
                    print("Error occured in the function  message_handle_schedule_reminder :- ", e)
                    raise




            ans_dict = {}

            final_mail_dict = {}

            to_email_id_flag = False
            cc_email_id_flag = False
            bcc_email_id_flag = False

            if isinstance(query, list):
                for row in query:

                    if not isinstance(row, dict):
                        print("Skipping one Index since it is not a dictionary")
                        continue

                    schedule_id = row.get("schedule_id_for_mail")
                    if schedule_id is None:
                        print("Schedule Id is showing None")
                        continue

                    if schedule_id not in ans_dict:
                        ans_dict[schedule_id] = {
                            "schedule_id_for_mail": int(schedule_id) if str(schedule_id).isdigit() else schedule_id,
                            "send_for_start_date": str(row.get("send_for_start_date") or ""),
                            "module_id_of_the_form": int(row.get("module_id_of_the_form")) if row.get("module_id_of_the_form") is not None else None,
                            "scheduled_form_id": int(row.get("scheduled_form_id")) if row.get("scheduled_form_id") is not None else None,
                            "question_answer": {}
                        }


                        if row.get("to_email_ids"):
                            ans_dict[schedule_id]["to_email_ids"] = str(row.get("to_email_ids"))
                            to_email_id_flag = True
                        elif row.get("to_user_ids"):
                            ans_dict[schedule_id]["to_user_ids"] = str(row.get("to_user_ids"))
                            to_email_id_flag = True
                        else:
                            print("Taking the To email ids from the parameter itself.")
                            to_email_id_flag = False


                        if row.get("cc_email_ids"):
                            ans_dict[schedule_id]["cc_email_ids"] = str(row.get("cc_email_ids"))
                            cc_email_id_flag = True
                        elif row.get("cc_user_ids"):
                            ans_dict[schedule_id]["cc_user_ids"] = str(row.get("cc_user_ids"))
                            cc_email_id_flag = True
                        else:
                            print("Taking the cc email ids from the parameter itself.")
                            cc_email_id_flag = False


                        if row.get("bcc_email_ids"):
                            ans_dict[schedule_id]["bcc_email_ids"] = str(row.get("bcc_email_ids"))
                            bcc_email_id_flag = True
                        elif row.get("bcc_user_ids"):
                            ans_dict[schedule_id]["bcc_user_ids"] = str(row.get("bcc_user_ids"))
                            bcc_email_id_flag = True
                        else:
                            print("Taking the bcc email ids from the parameter itself.")
                            bcc_email_id_flag = False


                    for key, value in row.items():
                        if isinstance(key, str) and key.startswith("question_"):

                            question = key.replace("question_", "", 1)
                            qa = ans_dict[schedule_id]["question_answer"]

                            if question in qa:
                                if isinstance(qa[question], list):
                                    qa[question].append(value)
                                else:
                                    qa[question] = [qa[question], value]
                            else:
                                qa[question] = value


                    # If repeated rows have missing base fields, you can "fill" them
                    # base = ans_dict[schedule_id]
                    # if not base["send_for_start_date"] and row.get("send_for_start_date"):
                    #     base["send_for_start_date"] = str(row.get("send_for_start_date"))
                    # if not base["to_user_ids"] and row.get("to_user_ids"):
                    #     base["to_user_ids"] = str(row.get("to_user_ids"))
                    # if not base["to_email_ids"] and row.get("to_email_ids"):
                    #     base["to_email_ids"] = str(row.get("to_email_ids"))
                    # if base["module_id_of_the_form"] is None and row.get("module_id_of_the_form") is not None:
                    #     base["module_id_of_the_form"] = int(row.get("module_id_of_the_form"))
                    # if base["scheduled_form_id"] is None and row.get("scheduled_form_id") is not None:
                    #     base["scheduled_form_id"] = int(row.get("scheduled_form_id"))

            elif isinstance(query, dict):

                schedule_id = query["schedule_id_for_mail"]

                if schedule_id is None:
                    print("Schedule Id is showing None")
                    return None

                ans_dict[schedule_id] = {
                    "schedule_id_for_mail": int(query[schedule_id]),
                    "send_for_start_date": str(query["send_for_start_date"]),
                    "module_id_of_the_form": int(query["module_id_of_the_form"]),
                    "scheduled_form_id": int(query["scheduled_form_id"]),
                    "question_answer": {}

                }

                if ans_dict["to_email_ids"]:
                    ans_dict[schedule_id]["to_email_ids"] = str(ans_dict["to_email_ids"])
                    to_email_id_flag = True
                elif ans_dict["to_user_ids"]:
                    ans_dict[schedule_id]["to_user_ids"] = str(ans_dict["to_user_ids"])
                    to_email_id_flag = True
                else:
                    print("Taking the To email ids from the parameter itself.")
                    to_email_id_flag = False


                if ans_dict["cc_email_ids"]:
                    ans_dict[schedule_id]["cc_email_ids"] = str(ans_dict["cc_email_ids"])
                    cc_email_id_flag = True
                elif ans_dict["cc_user_ids"]:
                    ans_dict[schedule_id]["cc_user_ids"] = str(ans_dict["cc_user_ids"])
                    cc_email_id_flag = True
                else:
                    print("Taking the cc email ids from the parameter itself.")
                    cc_email_id_flag = False


                if ans_dict["bcc_email_ids"]:
                    ans_dict[schedule_id]["bcc_email_ids"] = str(ans_dict["bcc_email_ids"])
                    bcc_email_id_flag = True
                elif ans_dict["bcc_user_ids"]:
                    ans_dict[schedule_id]["bcc_user_ids"] = str(ans_dict["bcc_user_ids"])
                    bcc_email_id_flag = True
                else:
                    print("Taking the bcc email ids from the parameter itself.")
                    bcc_email_id_flag = False

                for key, value in query.items():
                    if isinstance(key, str) and key.startswith("question_"):

                        question = key.replace("question_", "", 1)
                        qa = ans_dict[schedule_id]["question_answer"]

                        # if same question appears twice
                        if question in qa:
                            if isinstance(qa[question], list):
                                qa[question].append(value)
                            else:
                                qa[question] = [qa[question], value]
                        else:
                            qa[question] = value

            else:
                print("Error No JSON or a Array was passed and hence will not WORK!!!")
                return None

            # print(json.dumps(ans_dict, indent=4))

            for schedule_id, schedule in ans_dict.items():
                print("Getting Mail Created For Schedule Id :- ", schedule_id)

                final_mail_dict[schedule_id] = {
                    "mail_body" : message_handle_schedule_reminder(connection, url, ans_dict[schedule_id], today_date)
                }

                # TO
                if schedule.get("to_email_ids"):
                    final_mail_dict[schedule_id]["to_email_ids"] = schedule.get("to_email_ids")
                elif schedule.get("to_user_ids"):
                    final_mail_dict[schedule_id]["to_user_ids"] = schedule.get("to_user_ids")

                # CC
                if schedule.get("cc_email_ids"):
                    final_mail_dict[schedule_id]["cc_email_ids"] = schedule.get("cc_email_ids")
                elif schedule.get("cc_user_ids"):
                    final_mail_dict[schedule_id]["cc_user_ids"] = schedule.get("cc_user_ids")

                # BCC
                if schedule.get("bcc_email_ids"):
                    final_mail_dict[schedule_id]["bcc_email_ids"] = schedule.get("bcc_email_ids")
                elif schedule.get("bcc_user_ids"):
                    final_mail_dict[schedule_id]["bcc_user_ids"] = schedule.get("bcc_user_ids")


            return final_mail_dict, to_email_id_flag, cc_email_id_flag, bcc_email_id_flag



        except Exception as e:
            print("Error occured in the function _handle_schedule_reminder :- ", e)
            raise        

    def send_mail_for_schedule(self, query_result,subject, send_from, message_type ,today_date, attachment = "no", re_email = None, cc_email = None, bcc_email = None, schedule_ids = None, link_of_form = None):

        """

        """
        try:

            url, connection = self.url, self.connection

            message_type_dict = {
                "schedule_reminder": self._handle_schedule_reminder,
                # "schedule_reminder_today": self._handle_schedule_reminder_today,
                # "schedule_escalation": self._handle_schedule_escalation,
                }


            send_from_dict = {

                "donotreply": {
                    "without_attach": bot_func_v2.send_mail_with_tag0,
                    "with_attach": bot_func_v2.send_mail_with_attach_tag0
                },
                "donotreply2": {
                    "without_attach": bot_func_v2.send_mail_with_tag4,
                    "with_attach": bot_func_v2.send_mail_with_attach_tag4
                },
                "donotreply3": {
                    "without_attach": bot_func_v2.send_mail_with_tag5,
                    "with_attach": bot_func_v2.send_mail_with_attach_tag5
                },

            }

            if message_type not in message_type_dict:
                raise ValueError(f"Invalid message_type: {message_type}")

            print("Running for:- ", message_type)
            final_mail_dict, to_email_id_flag, cc_email_id_flag, bcc_email_id_flag = message_type_dict[message_type](query_result, connection, url, today_date)

            for schedule_id, mail_info in final_mail_dict.items():
                print("Sending Mail For Schedule Id :- ", schedule_id)

                if to_email_id_flag:
                    print("to email ids are in the query Result!!!")

                    if mail_info.get("to_email_ids"):
                        re_email = final_mail_dict[schedule_id]["to_email_ids"]

                    elif  mail_info.get("to_user_ids"):
                        user_ids = final_mail_dict[schedule_id]["to_user_ids"]

                        cur = connection.cursor()
                        query = '''
                                select email
                                from users as u
                                where u.deleted_at = 0 and u.user_id in (%s)
    '''
                        cur.execute(query, (user_ids))
                        result = cur.fetchall()

                        re_email = ",".join(
                                    str(row[0]).strip()
                                    for row in result
                                    if row and row[0]
                                )

                if cc_email_id_flag:
                    if mail_info.get("cc_email_ids"):
                        cc_email  = final_mail_dict[schedule_id]["cc_email_ids"] 
                    elif mail_info.get("cc_user_ids"):
                        user_ids = final_mail_dict[schedule_id]["cc_user_ids"]

                        cur = connection.cursor()
                        query = '''
                                select email
                                from users as u
                                where u.deleted_at = 0 and u.user_id in (%s)
    '''
                        cur.execute(query, (user_ids))
                        result = cur.fetchall()

                        cc_email = ",".join(
                                    str(row[0]).strip()
                                    for row in result
                                    if row and row[0]
                                )

                if bcc_email_id_flag:
                    if mail_info.get("bcc_email_ids"):
                        bcc_email = final_mail_dict[schedule_id]["bcc_email_ids"]
                    elif mail_info.get("bcc_user_ids"):
                        user_ids = final_mail_dict[schedule_id]["bcc_user_ids"]  

                        cur = connection.cursor()
                        query = '''
                                select email
                                from users as u
                                where u.deleted_at = 0 and u.user_id in (%s)
    '''
                        cur.execute(query, (user_ids))
                        result = cur.fetchall()                        

                        bcc_email = ",".join(
                                    str(row[0]).strip()
                                    for row in result
                                    if row and row[0]
                                )              

                print("Subject:- ", subject)

                if attachment.lower() == "no":
                    mail_dict = send_from_dict[send_from]["without_attach"](final_mail_dict[schedule_id]['mail_body'], subject, re_email, cc_email, bcc_email)

                print(mail_dict)

            # connection.close()


            return True

        except Exception as e:
            print("Error occured in the function send_mail_for_schedule :- ", e)
            raise
