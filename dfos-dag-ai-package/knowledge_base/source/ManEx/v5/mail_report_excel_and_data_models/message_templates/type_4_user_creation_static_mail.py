"""Type 4 — welcome mail for a newly created DFOS user."""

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



class UserCreationStaticMailMixin:
    @staticmethod
    def user_creation_static_mail(url, query_result):
        try:

            if isinstance(query_result, list):
                f_name = query_result[0]["first_name"]
                l_name = query_result[0]["last_name"]
                email = query_result[0]["email"]

            elif isinstance(query_result, dict):

                f_name = query_result["first_name"]
                l_name = query_result["last_name"]
                email = query_result["email"]


            base_url = url
            password = "REDACTED_IN_KNOWLEDGE_BASE"
            app_store_url = "https://apps.apple.com/us/app/dfos/id1458479861"
            google_play_store_url = "https://play.google.com/store/apps/details?id=com.designx.techfiles&hl=en-US"

            message = f'''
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
            <img src="{base_url}assets/image_used/logo_name.png" alt="dfos-logo" width="100" style="display: block; margin: auto;">
        </div>

        <p style="font-size: 16px; color: #222;">Dear {f_name} {l_name},</p>
        <p style="line-height: 1.6;">Welcome to DFOS!</p> 
        <p style="line-height: 1.6;">
            We’re excited to have you onboard and look forward to supporting you with a seamless and powerful digital operations experience.
        </p>

        <p style="line-height: 1.6;">
            Please find below your login credentials to get started:
        </p>  

    		<!-- Observation Details -->
        <table style="width: 100%; border-collapse: collapse; margin-bottom: 20px; font-size: 14px;">
            <tr>
                <th style="padding: 10px; background-color: #f0f0f0; text-align: left; border-bottom: 1px solid #ddd;">Email</th>
                <td style="padding: 10px; border-bottom: 1px solid #ddd;">{email}</td>
            </tr>
            <tr>
                <th style="padding: 10px; background-color: #f0f0f0; text-align: left; border-bottom: 1px solid #ddd;">Password</th>
                <td style="padding: 10px; border-bottom: 1px solid #ddd;">{password}</td>
            </tr>
    		</table>

    		<p style="line-height: 1.6;">
            <b>Note</b> - Please use the below mentioned URL in your mobile application config while following the steps shown in the below video.
        </p>  

    		<table style="width: 100%; border-collapse: collapse; margin-bottom: 20px; font-size: 14px;">
                <th style="padding: 10px; background-color: #f0f0f0; text-align: left; border-bottom: 1px solid #ddd;">URL</th>
                <td style="padding: 10px; border-bottom: 1px solid #ddd;">{base_url}</td>
            </tr>
    		</table>



    		<p style="line-height: 1.6;"><b>Mobile App Downloads</b></p> 


        <!-- Steps to Follow -->

    		<table style="width: 100%; border-collapse: collapse; margin-bottom: 20px; font-size: 14px;">
    <thead>
        <tr>
            <th style="padding: 10px; background-color: #f0f0f0; border-bottom: 2px solid #ddd; text-align: left;">DFOS on the App Store</th>
            <th style="padding: 10px; background-color: #f0f0f0; border-bottom: 2px solid #ddd; text-align: center;">DFOS - Apps on Google Play</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td style="padding: 10px; border-bottom: 1px solid #ddd; text-align: center; border-right: 1px solid #ccc;">
                <a href="{app_store_url}" 
                style="display: inline-block; padding: 8px 14px; background-color: #007bff; color: white; text-decoration: none; border-radius: 4px; font-weight: bold; font-size: 14px;">
                    App Store
                </a>						
            </td>
            <td style="padding: 10px; border-bottom: 1px solid #ddd; text-align: center;">
                <a href="{google_play_store_url}" 
                style="display: inline-block; padding: 8px 14px; background-color: #007bff; color: white; text-decoration: none; border-radius: 4px; font-weight: bold; font-size: 14px;">
                    Google Play
                </a>						
            </td>
        </tr>
    </tbody>
        </table>


        <p style="line-height: 1.6;"><b>You can watch the demo video attached to this email.</b></p> 



    		<p style="line-height: 1.6;">If you have any questions or need assistance, feel free to reach out.</p> 

        <p style="margin-top: 20px; font-size: 14px; color: #555;">Best Regards,</p>
        <p style="font-size: 14px; color: #222;">Df-OS</p>

        <!-- Footer -->
        <div style="background-color: #f8f9fa; color: #555; padding: 10px; margin-top: 20px; display: flex; justify-content: space-between; align-items: center; font-size: 12px; border-top: 1px solid #ddd; border-radius: 0 0 6px 6px;">
            <div>© Powered by Df-OS</div>
            <div>
                <img src="{base_url}assets/image_used/logo_name.png" alt="dfos-logo" width="60">
            </div>
        </div>

    </div>
    </body>
    </html> 

    '''
            return message



        except Exception as e:
            print("Error occured in the function user_creation_static_mail:- ", e)
            raise
