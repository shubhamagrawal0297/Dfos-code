"""Type 5 — Q&A only, no button."""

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



class BasicMessageWithQuestionsAnswersMixin:
    @staticmethod
    def basic_message_with_questions_answers(url, connection, query):
        try:
            questions = [] 
            answers = []

            if isinstance(query, list):
                form_name = query[0]["form_name_submitted"]
                date_time = query[0]["submission_date"]
                first_name = query[0]["submission_user_name"]

                row = query[0]
                linked_main_audit_id = row.get("linked_main_audit_id") or row.get("linked_mainaudit_id")

                for row in query:
                    for key, value in row.items():
                        if key.startswith("question_"):
                            questions.append(key.replace("question_", ""))   # the question key itself
                            answers.append(value)  

            elif isinstance(query, dict):

                form_name = query["form_name_submitted"]
                date_time = query["submission_date"]
                first_name = query["submission_user_name"]
                linked_main_audit_id = query.get("linked_main_audit_id") or query.get("linked_mainaudit_id")

                for key, value in query.items():
                    if key.startswith("question_"):
                        questions.append(key.replace("question_", ""))    # the question key itself
                        answers.append(value)    # its value


            message  = f'''
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Audit Notification</title>
    </head>
    <body style="font-family: Arial, sans-serif; color: #333; font-size: 14px; margin: 0; background-color: #f9f9f9; padding: 20px;">
        <div style="max-width: 600px; margin: auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);">

            <!-- Logo -->
            <div style="text-align: center; padding: 15px 0;">
                <img src="{url}assets/image_used/logo_name.png" alt="dfos-logo" width="100" style="display: block; margin: auto;">
            </div>

            <p style="font-size: 16px; color: #222;">Dear Sir/Ma'am,</p>
            <p style="line-height: 1.6;">
            <strong style="color: #0056b3;">{form_name}</strong>  has been submitted. Please review the details below:
            </p>

            <!-- Observation Details -->
            <table style="width: 100%; border-collapse: collapse; margin-bottom: 20px; font-size: 14px;">
                <tr>
                    <th style="padding: 10px; background-color: #f0f0f0; text-align: left; border-bottom: 1px solid #ddd;">Submitted By</th>
                    <td style="padding: 10px; border-bottom: 1px solid #ddd;">{first_name}</td>
                </tr>
                <tr>
                    <th style="padding: 10px; background-color: #f0f0f0; text-align: left; border-bottom: 1px solid #ddd;">Submission Date</th>
                    <td style="padding: 10px; border-bottom: 1px solid #ddd;">{date_time}</td>
                </tr>
        '''
            # Loop through questions and answers to add them dynamically
            for question, answer in zip(questions, answers):
                message += f'''
                <tr>
                    <th style="padding: 10px; background-color: #f0f0f0; text-align: left; border-bottom: 1px solid #ddd;">{question}</th>
                    <td style="padding: 10px; border-bottom: 1px solid #ddd;">{answer}</td>
                </tr>
                '''

            message += f'''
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
            print("Error occured in the function basic_message_with_questions_answers :- ", e)
            raise
