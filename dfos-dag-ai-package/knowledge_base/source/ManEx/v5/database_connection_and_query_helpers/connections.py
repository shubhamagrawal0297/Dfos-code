"""Standalone tenant database connections used by ManEx v5."""

import json
import os

import pymysql
from dotenv import load_dotenv


def connection_for_all_master(base_url):
    try:
        load_dotenv('/var/env_var/testing/secure_credentials.env')

        user_name = os.getenv('adb_db_u_n')
        password = json.loads(os.getenv("adb_db_p_r"))
        password_read = password[user_name]

        # Connect to the master DB to fetch replica details
        master_connection = pymysql.connect(
            host=os.getenv('adb_db_host'),
            user=user_name,
            password=password_read,
            database="dfos_master_qa"
        )

        with master_connection.cursor() as cursor:
            query = """
            SELECT dd.host as aviral_connection_for_all_replica, dd.database_name
            FROM database_details AS dd
            WHERE dd.base_url = %s
            """
            cursor.execute(query, (base_url,))

            result = cursor.fetchone()

        master_connection.close()

        ip = result[0]
        database = result[1]
        
        connection = pymysql.connect(
            host=f"{ip}",
            user= f"{user_name}",
            password=f"{password_read}",
            database=f"{database}"
        )
        print(f"Authentication successful on the url {base_url}")
        return connection
    except Exception as e:
        print(f"Error occurred while establishing connection: {e}")
        return None


def connection_for_iot_data_transformation(base_url):
    try:
        load_dotenv('/var/ManEx/db_credentials.env')

        user_name = os.getenv('adb_db_u_n')
        password = json.loads(os.getenv("adb_db_p_r"))
        password_read = password[user_name]

        # Connect to the master DB to fetch replica details
        master_connection = pymysql.connect(
            host=os.getenv('adb_db_host'),
            user=user_name,
            password=password_read,
            database="dfos_master_qa"
        )

        with master_connection.cursor() as cursor:
            query = """
            SELECT dd.host as aviral_connection_for_all_replica, dd.database_name
            FROM database_details AS dd
            WHERE dd.base_url = %s
            """
            cursor.execute(query, (base_url,))

            result = cursor.fetchone()

        master_connection.close()

        ip = result[0]
        database = result[1]
        
        user_name = os.getenv('airflow_db_approver_user')
        print(user_name)
        password = os.getenv('airflow_db_approver_psswd')

        connection = pymysql.connect(
            host=f"{ip}",
            user= f"{user_name}",
            password=f"{password}",
            database=f"{database}"
        )
        print(f"Authentication successful on the url {base_url}")
        return connection
    except Exception as e:
        print(f"Error occurred while establishing connection: {e}")
        return None


def connection_for_data_model(base_url):
    try:
        
        load_dotenv('/var/env_var/testing/secure_credentials.env')

        user_name = os.getenv('adb_db_u_n')
        password = json.loads(os.getenv("adb_db_p_r"))
        password_read = password[user_name]

        # Connect to the master DB to fetch replica details
        master_connection = pymysql.connect(
            host=os.getenv('adb_db_host'),
            user=user_name,
            password=password_read,
            database="dfos_master_qa"
        )

        with master_connection.cursor() as cursor:
            query = """
            SELECT dd.host as aviral_connection_for_all_replica, dd.database_name
            FROM database_details AS dd
            WHERE dd.base_url = %s
            """
            cursor.execute(query, (base_url,))

            result = cursor.fetchone()

        master_connection.close()

        ip = result[0]
        database = result[1]
        
        user_name = os.getenv('adb_db_tag_68')
        password = json.loads(os.getenv("adb_db_tag_68_p"))
        password_read = password[user_name]

        connection = pymysql.connect(
            host=f"{ip}",
            user= f"{user_name}",
            password=f"{password_read}",
            database=f"{database}"
        )
        print(f"Authentication successful on the url {base_url}")
        return connection
    except Exception as e:
        print(f"Error occurred while establishing connection: {e}")
        return None
