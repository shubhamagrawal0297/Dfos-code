"""DFOS push-notification helpers."""

import requests
import time

def confirm_auths_batch(connection, notify_user_ids):
    try:
        cur = connection.cursor()

        # Fetch details for all notify_user_ids in a single query
        user_ids_str = ", ".join(map(str, notify_user_ids))
        sql_query = f''' 
            SELECT user_id, device_android, device_iphone, is_push_notification, deleted_at
            FROM users
            WHERE user_id IN ({user_ids_str});
        '''
        cur.execute(sql_query)
        results = cur.fetchall()

        # Filter valid user IDs
        valid_user_ids = []
        for row in results:
            user_id, device_android, device_iphone, push_notif, deleted_at = row
            if (
                push_notif == 1 and 
                (device_android != "" or device_iphone != "") and 
                deleted_at == "0000-00-00 00:00:00"
            ):
                valid_user_ids.append(user_id)
            else:
                print(f"ERROR: User ID {user_id} is invalid for push notifications.")

        return valid_user_ids

    except Exception as e:
        print(f"Error occurred in confirm_auths_batch: {e}")
        raise


def send_push_notification(connection, url, notify_user_ids, message, user_id):
    try:
        start_time = time.time()

        url = url + "api/v3/push-notification"
        
        # Fetch valid user IDs
        notify_user_ids = confirm_auths_batch(connection, notify_user_ids)
        if not notify_user_ids:
            print("No valid user IDs for notifications.")
            return

        # Batch user IDs into chunks of 50
        batch_size = 50
        batches = [notify_user_ids[i:i + batch_size] for i in range(0, len(notify_user_ids), batch_size)]

        # Fetch auth token for the user_id
        cur = connection.cursor()
        sql_query_auth = f'''
            SELECT Authorization
            FROM users
            WHERE user_id = {user_id};
        '''
        cur.execute(sql_query_auth)
        result_auth = cur.fetchone()
        if not result_auth:
            print("Failed to fetch authorization token.")
            return
        auth = result_auth[0]

        headers = {
            'Authorization': f'{auth}',
        }

        # Send notifications in batches
        for batch in batches:
            notify_user_ids_str = ", ".join(map(str, batch))
            params = {
            "notify_user_ids" : f"{notify_user_ids_str}",
            "notification_message": f"{message}",
            "user_id": f"{user_id}"
            }
            print("Params => ", params)

            try:
                response = requests.post(url, headers= headers, data=params)  # Use `json` to send JSON data
                if response.status_code == 200:
                    print("Request successful!")
                    print(response.json())  # Print response as JSON (if applicable)
                else:
                    print(f"Request failed with status code {response.status_code}: {response.text}")
            except Exception as e:
                print(f"An error occurred: {e}")


        print(f"Total execution time: {time.time() - start_time:.2f} seconds")

    except Exception as e:
        print(f"Error occurred in send_push_notification: {e}")
        raise
