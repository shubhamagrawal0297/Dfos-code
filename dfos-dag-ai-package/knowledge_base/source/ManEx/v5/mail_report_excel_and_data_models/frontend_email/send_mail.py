"""Frontend-facing: send mail with message types 1–5."""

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

import airflow_library as bot_func



class SendMailMixin:
    def send_mail(self,query_result, subject, send_from, message_type, send_for_every_next_form, re_email, cc_email = None, bcc_email = None, report_name = None, report_link = None, attachment_report_type = None, filter = None):

        def _clean(emails: str) -> str:
            return ",".join([e.strip() for e in (emails or "").split(",") if e.strip()])


        def _build_attachment(file_loc, attachment_type, attachment_name):
            # sanity checks
            assert os.path.exists(file_loc), f"Path not found: {file_loc}"
            print("exists:", os.path.exists(file_loc), "size_on_disk:", os.path.getsize(file_loc))

            # read BYTES
            with open(file_loc, "rb") as f:
                attachment_bytes = f.read()
            print("len_bytes:", len(attachment_bytes))

            # subtype (e.g., 'pdf' from 'application/pdf')
            subtype = (attachment_type.split("/", 1)[1]
                    if "/" in str(attachment_type) else str(attachment_type) or "octet-stream")

            # filename with extension
            filename = attachment_name or os.path.basename(file_loc) or "report.pdf"
            if "." not in os.path.basename(filename) and subtype == "pdf":
                filename += ".pdf"

            print("subtype:", subtype, "filename:", filename)
            return attachment_bytes, subtype, filename

        try:

            message_type = str(message_type)
            send_from = str(send_from).lower()

            message = ""

            url, connection = self.url, self.connection

            message_type_dict  = {
                "1" : "basic_message_with_questions_answers_and_next_form_button",
                "2" : "message_template_with_questions_and_report_as_attachment",
                "3" : "message_template_with_questions_to_approver_node",
                "4" : "user_creation_static_mail",
                "5" : "basic_message_with_questions_answers"
            }


            send_from_dict = {

                "donotreply": {
                    "without_attach_to_cc_bcc": 'send_mail_with_to_cc_bcc_tag0',
                    "without_attach_to_bcc": 'send_mail_with_to_bcc_tag0',
                    "without_attach_to_cc": 'send_mail_with_to_cc_tag0',
                    "without_attach_to": 'send_mail_with_to_tag0',

                    "with_attach_to": 'send_mail_with_to_attach_tag0',
                    "with_attach_to_cc": 'send_mail_with_to_cc_attach_tag0',
                    "with_attach_to_bcc": 'send_mail_with_to_bcc_attach_tag0',
                    "with_attach_to_cc_bcc": 'send_mail_with_to_cc_bcc_attach_tag0'
                },
                "donotreply1": {
                    "without_attach_to_cc_bcc": 'send_mail_with_to_cc_bcc_tag1',
                    "without_attach_to_bcc": 'send_mail_with_to_bcc_tag1',
                    "without_attach_to_cc": 'send_mail_with_to_cc_tag1',
                    "without_attach_to": 'send_mail_with_to_tag1',

                    "with_attach_to": 'send_mail_with_to_attach_tag1',
                    "with_attach_to_cc": 'send_mail_with_to_cc_attach_tag1',
                    "with_attach_to_bcc": 'send_mail_with_to_bcc_attach_tag1',
                    "with_attach_to_cc_bcc": 'send_mail_with_to_cc_bcc_attach_tag1'
                },
                "donotreply2": {
                    "without_attach_to_cc_bcc": 'send_mail_with_to_cc_bcc_tag4',
                    "without_attach_to_bcc": 'send_mail_with_to_bcc_tag4',
                    "without_attach_to_cc": 'send_mail_with_to_cc_tag4',
                    "without_attach_to": 'send_mail_with_to_tag4',

                    "with_attach_to": 'send_mail_with_to_attach_tag4',
                    "with_attach_to_cc": 'send_mail_with_to_cc_attach_tag4',
                    "with_attach_to_bcc": 'send_mail_with_to_bcc_attach_tag4',
                    "with_attach_to_cc_bcc": 'send_mail_with_to_cc_bcc_attach_tag4'
                },
                "donotreply3": {
                    "without_attach_to_cc_bcc": 'send_mail_with_to_cc_bcc_tag5',
                    "without_attach_to_bcc": 'send_mail_with_to_bcc_tag5',
                    "without_attach_to_cc": 'send_mail_with_to_cc_tag5',
                    "without_attach_to": 'send_mail_with_to_tag5',

                    "with_attach_to": 'send_mail_with_to_attach_tag5',
                    "with_attach_to_cc": 'send_mail_with_to_cc_attach_tag5',
                    "with_attach_to_bcc": 'send_mail_with_to_bcc_attach_tag5',
                    "with_attach_to_cc_bcc": 'send_mail_with_to_cc_bcc_attach_tag5'
                },

            }

            print("Subject:- ", subject)

            message_content = message_type_dict.get(message_type.lower())
            if message_content:
                print("Sending mail with meesage :- ", message_content)
            else:
                print("Message Content ", message_type, "does not exist!!!")
                return "DesignX"

            if int(send_for_every_next_form) == 1:
                print("Sending for every next form")

                for next_form, assigned_users in self.next_forms_dict.items():
                    if message_content == "basic_message_with_questions_answers_and_next_form_button":
                        message = self.basic_message_with_questions_answers_and_next_form_button(url, connection, query_result, next_form)

                    elif message_content == "basic_message_with_questions_answers":
                        message = self.basic_message_with_questions_answers(url, connection, query_result)

                    elif message_content == "message_template_with_questions_and_report_as_attachment":
                        message = self.basic_v1_message_template_with_questions_and_report_as_attachment(url, query_result, report_name)

                    elif message_content == "user_creation_static_mail":
                        message = self.user_creation_static_mail(url, query_result)

                        attachment_path = "/home/airflowdfos/attachments/universal_standard_bot_user_onboarding_mail/DFOS_Welcome_Video.mp4"

                        with open(attachment_path, "rb") as f:
                            attachment_bytes = f.read()

                        # Attachment details
                        attachment_report_type = "mp4"
                        attachment_filename = "DFOS_Welcome_Video.mp4"

                        if send_from.lower() == "donotreply":

                            if cc_email is None and bcc_email is None:
                                bot_func.send_mail_with_to_attach_tag0(re_email, subject, message, attachment_bytes, attachment_report_type, attachment_filename)

                            elif cc_email != None and bcc_email is None:
                                bot_func.send_mail_with_to_cc_attach_tag0(re_email,cc_email, subject, message, attachment_bytes, attachment_report_type, attachment_filename)

                            elif cc_email is None and bcc_email != None:
                                bot_func.send_mail_with_to_bcc_attach_tag0(re_email,bcc_email, subject, message, attachment_bytes, attachment_report_type, attachment_filename)

                            elif cc_email and bcc_email:
                                bot_func.send_mail_with_to_cc_bcc_attach_tag0(re_email,cc_email,bcc_email, subject, message, attachment_bytes, attachment_report_type, attachment_filename)

                        elif send_from.lower() == "donotreply1": 

                            if cc_email is None and bcc_email is None:
                                bot_func.send_mail_with_to_attach_tag1(re_email, subject, message, attachment_bytes, attachment_report_type, attachment_filename)

                            elif cc_email != None and bcc_email is None:
                                bot_func.send_mail_with_to_cc_attach_tag1(re_email,cc_email, subject, message, attachment_bytes, attachment_report_type, attachment_filename)

                            elif cc_email is None and bcc_email != None:
                                bot_func.send_mail_with_to_bcc_attach_tag1(re_email,bcc_email, subject, message, attachment_bytes, attachment_report_type, attachment_filename)

                            elif cc_email and bcc_email:
                                bot_func.send_mail_with_to_cc_bcc_attach_tag1(re_email,cc_email,bcc_email, subject, message, attachment_bytes, attachment_report_type, attachment_filename)
                        elif send_from.lower() == "donotreply2": 

                                if cc_email is None and bcc_email is None:
                                    bot_func.send_mail_with_to_attach_tag4(re_email, subject, message, attachment_bytes, attachment_report_type, attachment_filename)

                                elif cc_email != None and bcc_email is None:
                                    bot_func.send_mail_with_to_cc_attach_tag4(re_email,cc_email, subject, message, attachment_bytes, attachment_report_type, attachment_filename)

                                elif cc_email is None and bcc_email != None:
                                    bot_func.send_mail_with_to_bcc_attach_tag4(re_email,bcc_email, subject, message, attachment_bytes, attachment_report_type, attachment_filename)

                                elif cc_email and bcc_email:
                                    bot_func.send_mail_with_to_cc_bcc_attach_tag4(re_email,cc_email,bcc_email, subject, message, attachment_bytes, attachment_report_type, attachment_filename)

                        elif send_from.lower() == "donotreply3": 

                                if cc_email is None and bcc_email is None:
                                    bot_func.send_mail_with_to_attach_tag5(re_email, subject, message, attachment_bytes, attachment_report_type, attachment_filename)

                                elif cc_email != None and bcc_email is None:
                                    bot_func.send_mail_with_to_cc_attach_tag5(re_email,cc_email, subject, message, attachment_bytes, attachment_report_type, attachment_filename)

                                elif cc_email is None and bcc_email != None:
                                    bot_func.send_mail_with_to_bcc_attach_tag5(re_email,bcc_email, subject, message, attachment_bytes, attachment_report_type, attachment_filename)

                                elif cc_email and bcc_email:
                                    bot_func.send_mail_with_to_cc_bcc_attach_tag5(re_email,cc_email,bcc_email, subject, message, attachment_bytes, attachment_report_type, attachment_filename)

                        return "DesignX"



                    # Choose key based on presence of attachment + cc/bcc
                    has_attach = any([report_name, report_link, attachment_report_type, filter])

                    if has_attach:
                        file_loc, attachment_type, attachment_name = self.fetch_and_save_attachment(url, report_name, report_link, attachment_report_type, filter)
                        print("DOwnload the attach now!!:- ", file_loc)

                    key = f"{'with_attach' if has_attach else 'without_attach'}_to"
                    if cc_email: 
                        key += "_cc"
                    if bcc_email: 
                        key += "_bcc"

                    if send_from in send_from_dict:
                        func_name = (send_from_dict.get(send_from) or {}).get(key)

                        if has_attach:

                            with open(file_loc, "rb") as f:
                                attachment_bytes = f.read()

                            attachment_report_type = attachment_report_type.lower()   

                            attachment_filename = report_name + '.' +  attachment_report_type                   


                        if not func_name:
                            print("Sender Email is not present or key not found :-", send_from, key)

                            return "DesignX"

                        if func_name == "send_mail_with_to_cc_bcc_tag0":
                            bot_func.send_mail_with_to_cc_bcc_tag0(re_email, cc_email, bcc_email, subject, message)
                        elif func_name == "send_mail_with_to_bcc_tag0":                            
                            bot_func.send_mail_with_to_bcc_tag0(re_email, bcc_email, subject, message)
                        elif func_name == "send_mail_with_to_cc_tag0":
                            bot_func.send_mail_with_to_cc_tag0(re_email, cc_email, subject, message)
                        elif func_name == "send_mail_with_to_tag0":
                            bot_func.send_mail_with_to_tag0(re_email, subject, message)
                        elif func_name == "send_mail_with_to_attach_tag0":
                            bot_func.send_mail_with_to_attach_tag0(re_email, subject, message, attachment_bytes, attachment_report_type, attachment_filename)
                        elif func_name == "send_mail_with_to_cc_attach_tag0":
                            bot_func.send_mail_with_to_cc_attach_tag0(re_email,cc_email, subject, message, attachment_bytes, attachment_report_type, attachment_filename)
                        elif func_name == "send_mail_with_to_bcc_attach_tag0":
                            bot_func.send_mail_with_to_bcc_attach_tag0(re_email,bcc_email, subject, message, attachment_bytes, attachment_report_type, attachment_filename)
                        elif func_name == "send_mail_with_to_cc_bcc_attach_tag0":
                            bot_func.send_mail_with_to_cc_bcc_attach_tag0(re_email,cc_email, bcc_email, subject, message, attachment_bytes, attachment_report_type, attachment_filename)

                        elif func_name == "send_mail_with_to_cc_bcc_tag1":
                            bot_func.send_mail_with_to_cc_bcc_tag1(re_email, cc_email, bcc_email, subject, message)
                        elif func_name == "send_mail_with_to_bcc_tag1":
                            bot_func.send_mail_with_to_bcc_tag1(re_email, bcc_email, subject, message)
                        elif func_name == "send_mail_with_to_cc_tag1":
                            bot_func.send_mail_with_to_cc_tag1(re_email, cc_email, subject, message)
                        elif func_name == "send_mail_with_to_tag1":
                            bot_func.send_mail_with_to_tag1(re_email, subject, message)
                        elif func_name == "send_mail_with_to_attach_tag1":
                            bot_func.send_mail_with_to_attach_tag1(re_email, subject, message, attachment_bytes, attachment_report_type, attachment_filename)
                        elif func_name == "send_mail_with_to_cc_attach_tag1":
                            bot_func.send_mail_with_to_cc_attach_tag1(re_email,cc_email, subject, message, attachment_bytes, attachment_report_type, attachment_filename)
                        elif func_name == "send_mail_with_to_bcc_attach_tag1":
                            bot_func.send_mail_with_to_bcc_attach_tag1(re_email,bcc_email, subject, message, attachment_bytes, attachment_report_type, attachment_filename)
                        elif func_name == "send_mail_with_to_cc_bcc_attach_tag1":
                            bot_func.send_mail_with_to_cc_bcc_attach_tag1(re_email,cc_email, bcc_email, subject, message, attachment_bytes, attachment_report_type, attachment_filename)

                        elif func_name == "send_mail_with_to_cc_bcc_tag5":
                            bot_func.send_mail_with_to_cc_bcc_tag5(re_email, cc_email, bcc_email, subject, message)
                        elif func_name == "send_mail_with_to_bcc_tag5":
                            bot_func.send_mail_with_to_bcc_tag5(re_email, bcc_email, subject, message)
                        elif func_name == "send_mail_with_to_cc_tag5":
                            bot_func.send_mail_with_to_cc_tag5(re_email, cc_email, subject, message)
                        elif func_name == "send_mail_with_to_tag5":
                            bot_func.send_mail_with_to_tag5(re_email, subject, message)
                        elif func_name == "send_mail_with_to_attach_tag5":
                            bot_func.send_mail_with_to_attach_tag5(re_email, subject, message, attachment_bytes, attachment_report_type, attachment_filename)
                        elif func_name == "send_mail_with_to_cc_attach_tag5":
                            bot_func.send_mail_with_to_cc_attach_tag5(re_email,cc_email, subject, message, attachment_bytes, attachment_report_type, attachment_filename)
                        elif func_name == "send_mail_with_to_bcc_attach_tag5":
                            bot_func.send_mail_with_to_bcc_attach_tag5(re_email,bcc_email, subject, message, attachment_bytes, attachment_report_type, attachment_filename)
                        elif func_name == "send_mail_with_to_cc_bcc_attach_tag5":
                            bot_func.send_mail_with_to_cc_bcc_attach_tag5(re_email,cc_email, bcc_email, subject, message, attachment_bytes, attachment_report_type, attachment_filename)


                        elif func_name == "send_mail_with_to_cc_bcc_tag4":
                            bot_func.send_mail_with_to_cc_bcc_tag4(re_email, cc_email, bcc_email, subject, message)
                        elif func_name == "send_mail_with_to_bcc_tag4":
                            bot_func.send_mail_with_to_bcc_tag4(re_email, bcc_email, subject, message)
                        elif func_name == "send_mail_with_to_cc_tag4":
                            bot_func.send_mail_with_to_cc_tag4(re_email, cc_email, subject, message)
                        elif func_name == "send_mail_with_to_tag4":
                            bot_func.send_mail_with_to_tag4(re_email, subject, message)
                        elif func_name == "send_mail_with_to_attach_tag4":
                            bot_func.send_mail_with_to_attach_tag4(re_email, subject, message, attachment_bytes, attachment_report_type, attachment_filename)
                        elif func_name == "send_mail_with_to_cc_attach_tag4":
                            bot_func.send_mail_with_to_cc_attach_tag4(re_email, cc_email, subject, message, attachment_bytes, attachment_report_type, attachment_filename)
                        elif func_name == "send_mail_with_to_bcc_attach_tag4":
                            bot_func.send_mail_with_to_bcc_attach_tag4(re_email, bcc_email, subject, message, attachment_bytes, attachment_report_type, attachment_filename)
                        elif func_name == "send_mail_with_to_cc_bcc_attach_tag4":
                            bot_func.send_mail_with_to_cc_bcc_attach_tag4(re_email, cc_email, bcc_email, subject, message, attachment_bytes, attachment_report_type, attachment_filename)

                        if has_attach:
                            self.delete_file(file_loc)
                            # pass
            elif int(send_for_every_next_form) == 2:
                print("Sending Mail to the approver Node")

                if message_content == "basic_message_with_questions_answers_and_next_form_button":
                    message = self.basic_message_with_questions_answers_and_next_form_button(url, connection, query_result, next_form)


                elif message_content == "basic_message_with_questions_answers":
                    message = self.basic_message_with_questions_answers(url, connection, query_result)

                elif message_content == "message_template_with_questions_and_report_as_attachment":
                    message = self.basic_v1_message_template_with_questions_and_report_as_attachment(url, query_result, report_name)
                elif message_content == "message_template_with_questions_to_approver_node":
                    message = self.message_template_with_questions_to_approver_node(url, connection, query_result)
                    print("Message Content:- ", message_content)

                elif message_content == "user_creation_static_mail":
                    message = self.user_creation_static_mail(url, query_result)

                    attachment_path = "/home/airflowdfos/attachments/universal_standard_bot_user_onboarding_mail/DFOS_Welcome_Video.mp4"

                    with open(attachment_path, "rb") as f:
                        attachment_bytes = f.read()

                    # Attachment details
                    attachment_report_type = "mp4"
                    attachment_filename = "DFOS_Welcome_Video.mp4"

                    if send_from.lower() == "donotreply":

                        if cc_email is None and bcc_email is None:
                            bot_func.send_mail_with_to_attach_tag0(re_email, subject, message, attachment_bytes, attachment_report_type, attachment_filename)

                        elif cc_email != None and bcc_email is None:
                            bot_func.send_mail_with_to_cc_attach_tag0(re_email,cc_email, subject, message, attachment_bytes, attachment_report_type, attachment_filename)

                        elif cc_email is None and bcc_email != None:
                            bot_func.send_mail_with_to_bcc_attach_tag0(re_email,bcc_email, subject, message, attachment_bytes, attachment_report_type, attachment_filename)

                        elif cc_email and bcc_email:
                            bot_func.send_mail_with_to_cc_bcc_attach_tag0(re_email,cc_email,bcc_email, subject, message, attachment_bytes, attachment_report_type, attachment_filename)

                    elif send_from.lower() == "donotreply1": 

                        if cc_email is None and bcc_email is None:
                            bot_func.send_mail_with_to_attach_tag1(re_email, subject, message, attachment_bytes, attachment_report_type, attachment_filename)

                        elif cc_email != None and bcc_email is None:
                            bot_func.send_mail_with_to_cc_attach_tag1(re_email,cc_email, subject, message, attachment_bytes, attachment_report_type, attachment_filename)

                        elif cc_email is None and bcc_email != None:
                            bot_func.send_mail_with_to_bcc_attach_tag1(re_email,bcc_email, subject, message, attachment_bytes, attachment_report_type, attachment_filename)

                        elif cc_email and bcc_email:
                            bot_func.send_mail_with_to_cc_bcc_attach_tag1(re_email,cc_email,bcc_email, subject, message, attachment_bytes, attachment_report_type, attachment_filename)
                    elif send_from.lower() == "donotreply2": 

                            if cc_email is None and bcc_email is None:
                                bot_func.send_mail_with_to_attach_tag4(re_email, subject, message, attachment_bytes, attachment_report_type, attachment_filename)

                            elif cc_email != None and bcc_email is None:
                                bot_func.send_mail_with_to_cc_attach_tag4(re_email,cc_email, subject, message, attachment_bytes, attachment_report_type, attachment_filename)

                            elif cc_email is None and bcc_email != None:
                                bot_func.send_mail_with_to_bcc_attach_tag4(re_email,bcc_email, subject, message, attachment_bytes, attachment_report_type, attachment_filename)

                            elif cc_email and bcc_email:
                                bot_func.send_mail_with_to_cc_bcc_attach_tag4(re_email,cc_email,bcc_email, subject, message, attachment_bytes, attachment_report_type, attachment_filename)

                    elif send_from.lower() == "donotreply3": 

                            if cc_email is None and bcc_email is None:
                                bot_func.send_mail_with_to_attach_tag5(re_email, subject, message, attachment_bytes, attachment_report_type, attachment_filename)

                            elif cc_email != None and bcc_email is None:
                                bot_func.send_mail_with_to_cc_attach_tag5(re_email,cc_email, subject, message, attachment_bytes, attachment_report_type, attachment_filename)

                            elif cc_email is None and bcc_email != None:
                                bot_func.send_mail_with_to_bcc_attach_tag5(re_email,bcc_email, subject, message, attachment_bytes, attachment_report_type, attachment_filename)

                            elif cc_email and bcc_email:
                                bot_func.send_mail_with_to_cc_bcc_attach_tag5(re_email,cc_email,bcc_email, subject, message, attachment_bytes, attachment_report_type, attachment_filename)
                    return "DesignX"


                # Choose key based on presence of attachment + cc/bcc
                has_attach = any([report_name, report_link, attachment_report_type, filter])

                if has_attach:
                    file_loc, attachment_type, attachment_name = self.fetch_and_save_attachment(url, report_name, report_link, attachment_report_type, filter)

                    print("DOwnload the attach now!!")

                key = f"{'with_attach' if has_attach else 'without_attach'}_to"
                if cc_email: 
                    key += "_cc"
                if bcc_email: 
                    key += "_bcc"


                if send_from in send_from_dict:

                    func_name = (send_from_dict.get(send_from) or {}).get(key)

                    if not func_name:
                        print("Sender Email is not present or key not found :-", send_from, key)

                        return "DesignX"

                    if has_attach:
                        with open(file_loc, "rb") as f:
                            attachment_bytes = f.read()

                        attachment_report_type = attachment_report_type.lower()

                        attachment_filename = report_name + '.' +  attachment_report_type  

                    if func_name == "send_mail_with_to_cc_bcc_tag0":
                        bot_func.send_mail_with_to_cc_bcc_tag0(re_email, cc_email, bcc_email, subject, message)
                    elif func_name == "send_mail_with_to_bcc_tag0":                            
                        bot_func.send_mail_with_to_bcc_tag0(re_email, bcc_email, subject, message)
                    elif func_name == "send_mail_with_to_cc_tag0":
                        bot_func.send_mail_with_to_cc_tag0(re_email, cc_email, subject, message)
                    elif func_name == "send_mail_with_to_tag0":
                        bot_func.send_mail_with_to_tag0(re_email, subject, message)
                    elif func_name == "send_mail_with_to_attach_tag0":
                        bot_func.send_mail_with_to_attach_tag0(re_email, subject, message, attachment_bytes, attachment_report_type, attachment_filename)
                    elif func_name == "send_mail_with_to_cc_attach_tag0":
                        bot_func.send_mail_with_to_cc_attach_tag0(re_email,cc_email, subject, message, attachment_bytes, attachment_report_type, attachment_filename)
                    elif func_name == "send_mail_with_to_bcc_attach_tag0":
                        bot_func.send_mail_with_to_bcc_attach_tag0(re_email,bcc_email, subject, message, attachment_bytes, attachment_report_type, attachment_filename)
                    elif func_name == "send_mail_with_to_cc_bcc_attach_tag0":
                        bot_func.send_mail_with_to_cc_bcc_attach_tag0(re_email,cc_email, bcc_email, subject, message, attachment_bytes, attachment_report_type, attachment_filename)

                    elif func_name == "send_mail_with_to_cc_bcc_tag1":
                        bot_func.send_mail_with_to_cc_bcc_tag1(re_email, cc_email, bcc_email, subject, message)
                    elif func_name == "send_mail_with_to_bcc_tag1":
                        bot_func.send_mail_with_to_bcc_tag1(re_email, bcc_email, subject, message)
                    elif func_name == "send_mail_with_to_cc_tag1":
                        bot_func.send_mail_with_to_cc_tag1(re_email, cc_email, subject, message)
                    elif func_name == "send_mail_with_to_tag1":
                        bot_func.send_mail_with_to_tag1(re_email, subject, message)
                    elif func_name == "send_mail_with_to_attach_tag1":
                        bot_func.send_mail_with_to_attach_tag1(re_email, subject, message, attachment_bytes, attachment_report_type, attachment_filename)
                    elif func_name == "send_mail_with_to_cc_attach_tag1":
                        bot_func.send_mail_with_to_cc_attach_tag1(re_email,cc_email, subject, message, attachment_bytes, attachment_report_type, attachment_filename)
                    elif func_name == "send_mail_with_to_bcc_attach_tag1":
                        bot_func.send_mail_with_to_bcc_attach_tag1(re_email,bcc_email, subject, message, attachment_bytes, attachment_report_type, attachment_filename)
                    elif func_name == "send_mail_with_to_cc_bcc_attach_tag1":
                        bot_func.send_mail_with_to_cc_bcc_attach_tag1(re_email,cc_email, bcc_email, subject, message, attachment_bytes, attachment_report_type, attachment_filename)

                    elif func_name == "send_mail_with_to_cc_bcc_tag4":
                        bot_func.send_mail_with_to_cc_bcc_tag4(re_email, cc_email, bcc_email, subject, message)
                    elif func_name == "send_mail_with_to_bcc_tag4":
                        bot_func.send_mail_with_to_bcc_tag4(re_email, bcc_email, subject, message)
                    elif func_name == "send_mail_with_to_cc_tag4":
                        bot_func.send_mail_with_to_cc_tag4(re_email, cc_email, subject, message)
                    elif func_name == "send_mail_with_to_tag4":
                        bot_func.send_mail_with_to_tag4(re_email, subject, message)
                    elif func_name == "send_mail_with_to_attach_tag4":
                        bot_func.send_mail_with_to_attach_tag4(re_email, subject, message, attachment_bytes, attachment_report_type, attachment_filename)
                    elif func_name == "send_mail_with_to_cc_attach_tag4":
                        bot_func.send_mail_with_to_cc_attach_tag4(re_email, cc_email, subject, message, attachment_bytes, attachment_report_type, attachment_filename)
                    elif func_name == "send_mail_with_to_bcc_attach_tag4":
                        bot_func.send_mail_with_to_bcc_attach_tag4(re_email, bcc_email, subject, message, attachment_bytes, attachment_report_type, attachment_filename)
                    elif func_name == "send_mail_with_to_cc_bcc_attach_tag4":
                        bot_func.send_mail_with_to_cc_bcc_attach_tag4(re_email, cc_email, bcc_email, subject, message, attachment_bytes, attachment_report_type, attachment_filename)


                    elif func_name == "send_mail_with_to_cc_bcc_tag5":
                        bot_func.send_mail_with_to_cc_bcc_tag5(re_email, cc_email, bcc_email, subject, message)
                    elif func_name == "send_mail_with_to_bcc_tag5":
                        bot_func.send_mail_with_to_bcc_tag5(re_email, bcc_email, subject, message)
                    elif func_name == "send_mail_with_to_cc_tag5":
                        bot_func.send_mail_with_to_cc_tag5(re_email, cc_email, subject, message)
                    elif func_name == "send_mail_with_to_tag5":
                        bot_func.send_mail_with_to_tag5(re_email, subject, message)
                    elif func_name == "send_mail_with_to_attach_tag5":
                        bot_func.send_mail_with_to_attach_tag5(re_email, subject, message, attachment_bytes, attachment_report_type, attachment_filename)
                    elif func_name == "send_mail_with_to_cc_attach_tag5":
                        bot_func.send_mail_with_to_cc_attach_tag5(re_email,cc_email, subject, message, attachment_bytes, attachment_report_type, attachment_filename)
                    elif func_name == "send_mail_with_to_bcc_attach_tag5":
                        bot_func.send_mail_with_to_bcc_attach_tag5(re_email,bcc_email, subject, message, attachment_bytes, attachment_report_type, attachment_filename)
                    elif func_name == "send_mail_with_to_cc_bcc_attach_tag5":
                        bot_func.send_mail_with_to_cc_bcc_attach_tag5(re_email,cc_email, bcc_email, subject, message, attachment_bytes, attachment_report_type, attachment_filename)

                    if has_attach:
                        self.delete_file(file_loc)
                        # pass

                    return "DesignX"

        except Exception as e:
            print("Error occured in the function send_mail_with_to :- ", e)
            if has_attach:
                self.delete_file(file_loc)

            raise
