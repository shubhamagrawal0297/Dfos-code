"""Office365 SMTP senders (tag 0–8). Frontend DAGs should call send_mail, not these directly."""

import json
import os
import smtplib
import time
from email.mime.application import MIMEApplication
from email.mime.multipart import MIMEMultipart
from email.mime.text import MIMEText

from dotenv import load_dotenv

load_dotenv("/var/ManEx/email_credentials.env")

def send_mail_with_tag0(message, subject, re_email, cc_email = None, bcc_email = None):
    all_recipients = [] 
    try:

        u_n_t0 = os.getenv('u_n_t0')
        password = json.loads(os.getenv("password_tag0"))
        password_tag0 = password[u_n_t0]

        print("Sending Mail from email id:- ", u_n_t0)
        t0 = time.perf_counter()

        sender_email= u_n_t0
        sender_password = password_tag0

        smtp_server = "smtp.office365.com"
        port = 587 

        print(f"[{time.perf_counter() - t0:.3f}s] Creating SMTP connection...")
        server = smtplib.SMTP(smtp_server, port, timeout=30)

        print(f"[{time.perf_counter() - t0:.3f}s] Starting TLS...")
        server.starttls()

        print(f"[{time.perf_counter() - t0:.3f}s] Logging in...")
        server.login(sender_email, sender_password)

        print(f"[{time.perf_counter() - t0:.3f}s] Building message...")
        msg = MIMEMultipart()
        msg['From'] = sender_email
        msg['To'] = re_email
        msg['Cc'] = cc_email
        msg['Subject'] = subject
        body = message
        msg.attach(MIMEText(body, 'html'))

        if re_email:
            all_recipients += [e.strip() for e in re_email.split(",")]          # include CC only if not None / not empty
        if cc_email:
            all_recipients += [e.strip() for e in cc_email.split(",")]          # include BCC only if not None / not empty
        if bcc_email:
            all_recipients += [e.strip() for e in bcc_email.split(",")]

        print(f"[{time.perf_counter() - t0:.3f}s] Sending mail...")
        server.sendmail(sender_email, all_recipients, msg.as_string())
        print(f"[{time.perf_counter() - t0:.3f}s] Closing connection...")
        server.quit()
        print(f"[{time.perf_counter() - t0:.3f}s] Email sent successfully")

        print("Email sent successfully")

        return {
    "success": True,
    "recipients": all_recipients,
    "error": None
}
    except Exception as e:
        print(f"Error occurred in the func send_mail_with_to_tag0: {e}")
        return {
    "success": False,
    "recipients": all_recipients,
    "error_code": "NETWORK_ERROR",         # or some generic code
    "error_msg": str(e),
}


def send_mail_with_attach_tag0(message,subject, attachment, attachment_type, attachment_name, re_email, cc_email = None, bcc_email = None):
    all_recipients = [] 
    try:
        
        u_n_t0 = os.getenv('u_n_t0')
        password = json.loads(os.getenv("password_tag0"))
        password_tag0 = password[u_n_t0]

        print("Sending Mail from email id:- ", u_n_t0)
        t0 = time.perf_counter()

        sender_email= u_n_t0
        sender_password = password_tag0

        smtp_server = "smtp.office365.com"
        port = 587 

        print(f"[{time.perf_counter() - t0:.3f}s] Creating SMTP connection...")
        server = smtplib.SMTP(smtp_server, port, timeout=30)

        print(f"[{time.perf_counter() - t0:.3f}s] Starting TLS...")
        server.starttls()

        print(f"[{time.perf_counter() - t0:.3f}s] Logging in...")
        server.login(sender_email, sender_password)

        print(f"[{time.perf_counter() - t0:.3f}s] Building message...")
        msg = MIMEMultipart()
        msg['From'] = sender_email
        msg['To'] = re_email
        msg['Subject'] = subject
        body = message
        msg.attach(MIMEText(body, 'html'))
        
        part = MIMEApplication(attachment, _subtype=f"{attachment_type}")
        part.add_header('Content-Disposition', 'attachment', filename=f"{attachment_name}")
        msg.attach(part)

        if re_email:
            all_recipients += [e.strip() for e in re_email.split(",")]          # include CC only if not None / not empty
        if cc_email:
            all_recipients += [e.strip() for e in cc_email.split(",")]          # include BCC only if not None / not empty
        if bcc_email:
            all_recipients += [e.strip() for e in bcc_email.split(",")]

        print(f"[{time.perf_counter() - t0:.3f}s] Sending mail...")
        server.sendmail(sender_email, all_recipients, msg.as_string())
        print(f"[{time.perf_counter() - t0:.3f}s] Closing connection...")
        server.quit()
        print(f"[{time.perf_counter() - t0:.3f}s] Email sent successfully")

        print("Email sent successfully")

        return {
    "success": True,
    "recipients": all_recipients,
    "error": None
}
    except Exception as e:
        print(f"Error occurred in the func send_mail_with_to_attach_tag0: {e}")
        return {
    "success": False,
    "recipients": all_recipients,
    "error_code": "NETWORK_ERROR",         # or some generic code
    "error_msg": str(e),
}


def send_mail_with_tag1(message, subject, re_email, cc_email = None, bcc_email = None):
    all_recipients = [] 
    try:

        u_n_t1 = os.getenv('u_n_t1')
        password = json.loads(os.getenv("password_tag1"))
        password_tag1 = password[u_n_t1]

        print("Sending Mail from email id:- ", u_n_t1)
        t0 = time.perf_counter()

        sender_email= u_n_t1
        sender_password = password_tag1

        smtp_server = "smtp.office365.com"
        port = 587 

        print(f"[{time.perf_counter() - t0:.3f}s] Creating SMTP connection...")
        server = smtplib.SMTP(smtp_server, port, timeout=30)

        print(f"[{time.perf_counter() - t0:.3f}s] Starting TLS...")
        server.starttls()

        print(f"[{time.perf_counter() - t0:.3f}s] Logging in...")
        server.login(sender_email, sender_password)

        print(f"[{time.perf_counter() - t0:.3f}s] Building message...")
        msg = MIMEMultipart()
        msg['From'] = sender_email
        msg['To'] = re_email
        msg['Cc'] = cc_email
        msg['Subject'] = subject
        body = message
        msg.attach(MIMEText(body, 'html'))

        if re_email:
            all_recipients += [e.strip() for e in re_email.split(",")]          # include CC only if not None / not empty
        if cc_email:
            all_recipients += [e.strip() for e in cc_email.split(",")]          # include BCC only if not None / not empty
        if bcc_email:
            all_recipients += [e.strip() for e in bcc_email.split(",")]

        print(f"[{time.perf_counter() - t0:.3f}s] Sending mail...")
        server.sendmail(sender_email, all_recipients, msg.as_string())

        print(f"[{time.perf_counter() - t0:.3f}s] Closing connection...")
        server.quit()

        print("Email sent successfully")
        print(f"[{time.perf_counter() - t0:.3f}s] Email sent successfully")

        return {
    "success": True,
    "recipients": all_recipients,
    "error": None
}
    except Exception as e:
        print(f"Error occurred in the func send_mail_with_to_tag1: {e}")
        return {
    "success": False,
    "recipients": all_recipients,
    "error_code": "NETWORK_ERROR",         # or some generic code
    "error_msg": str(e),
}


def send_mail_with_attach_tag1(message,subject, attachment, attachment_type, attachment_name, re_email, cc_email = None, bcc_email = None):
    all_recipients = [] 
    try:
        u_n_t1 = os.getenv('u_n_t1')
        password = json.loads(os.getenv("password_tag1"))
        password_tag1 = password[u_n_t1]

        print("Sending Mail from email id:- ", u_n_t1)
        t0 = time.perf_counter()

        sender_email= u_n_t1
        sender_password = password_tag1

        smtp_server = "smtp.office365.com"
        port = 587 

        print(f"[{time.perf_counter() - t0:.3f}s] Creating SMTP connection...")
        server = smtplib.SMTP(smtp_server, port, timeout=30)

        print(f"[{time.perf_counter() - t0:.3f}s] Starting TLS...")
        server.starttls()

        print(f"[{time.perf_counter() - t0:.3f}s] Logging in...")
        server.login(sender_email, sender_password)


        print(f"[{time.perf_counter() - t0:.3f}s] Building message...")
        msg = MIMEMultipart()
        msg['From'] = sender_email
        msg['To'] = re_email
        msg['Subject'] = subject
        body = message
        msg.attach(MIMEText(body, 'html'))
        
        part = MIMEApplication(attachment, _subtype=f"{attachment_type}")
        part.add_header('Content-Disposition', 'attachment', filename=f"{attachment_name}")
        msg.attach(part)

        if re_email:
            all_recipients += [e.strip() for e in re_email.split(",")]          # include CC only if not None / not empty
        if cc_email:
            all_recipients += [e.strip() for e in cc_email.split(",")]          # include BCC only if not None / not empty
        if bcc_email:
            all_recipients += [e.strip() for e in bcc_email.split(",")]

        print(f"[{time.perf_counter() - t0:.3f}s] Sending mail...")
        server.sendmail(sender_email, all_recipients, msg.as_string())

        print(f"[{time.perf_counter() - t0:.3f}s] Closing connection...")
        server.quit()

        print("Email sent successfully")
        print(f"[{time.perf_counter() - t0:.3f}s] Email sent successfully")

        return {
    "success": True,
    "recipients": all_recipients,
    "error": None
}
    except Exception as e:
        print(f"Error occurred in the func send_mail_with_to_attach_tag1: {e}")
        return {
    "success": False,
    "recipients": all_recipients,
    "error_code": "NETWORK_ERROR",         # or some generic code
    "error_msg": str(e),
}


def send_mail_with_tag2(message, subject, re_email, cc_email = None, bcc_email = None):
    all_recipients = [] 
    try:
        u_n_t2 = os.getenv('u_n_t2')
        password = json.loads(os.getenv("password_tag2"))
        password_tag2 = password[u_n_t2]

        print("Sending Mail from email id:- ", u_n_t2)
        t0 = time.perf_counter()

        sender_email= u_n_t2
        sender_password = password_tag2

        smtp_server = "smtp.office365.com"
        port = 587 

        print(f"[{time.perf_counter() - t0:.3f}s] Creating SMTP connection...")
        server = smtplib.SMTP(smtp_server, port, timeout=30)

        print(f"[{time.perf_counter() - t0:.3f}s] Starting TLS...")
        server.starttls()

        print(f"[{time.perf_counter() - t0:.3f}s] Logging in...")
        server.login(sender_email, sender_password)

        print(f"[{time.perf_counter() - t0:.3f}s] Building message...")
        msg = MIMEMultipart()
        msg['From'] = sender_email
        msg['To'] = re_email
        msg['Cc'] = cc_email
        msg['Subject'] = subject
        body = message
        msg.attach(MIMEText(body, 'html'))

        if re_email:
            all_recipients += [e.strip() for e in re_email.split(",")]          # include CC only if not None / not empty
        if cc_email:
            all_recipients += [e.strip() for e in cc_email.split(",")]          # include BCC only if not None / not empty
        if bcc_email:
            all_recipients += [e.strip() for e in bcc_email.split(",")]

        print(f"[{time.perf_counter() - t0:.3f}s] Sending mail...")
        server.sendmail(sender_email, all_recipients, msg.as_string())
        print(f"[{time.perf_counter() - t0:.3f}s] Closing connection...")
        server.quit()
        print(f"[{time.perf_counter() - t0:.3f}s] Email sent successfully")

        print("Email sent successfully")

        return {
    "success": True,
    "recipients": all_recipients,
    "error": None
}
    except Exception as e:
        print(f"Error occurred in the func send_mail_with_to_tag2: {e}")
        return {
    "success": False,
    "recipients": all_recipients,
    "error_code": "NETWORK_ERROR",         # or some generic code
    "error_msg": str(e),
}


def send_mail_with_attach_tag2(message,subject, attachment, attachment_type, attachment_name, re_email, cc_email = None, bcc_email = None):
    all_recipients = [] 
    try:
        u_n_t2 = os.getenv('u_n_t2')
        password = json.loads(os.getenv("password_tag2"))
        password_tag2 = password[u_n_t2]

        print("Sending Mail from email id:- ", u_n_t2)
        t0 = time.perf_counter()

        sender_email= u_n_t2
        sender_password = password_tag2

        smtp_server = "smtp.office365.com"
        port = 587 

        print(f"[{time.perf_counter() - t0:.3f}s] Creating SMTP connection...")
        server = smtplib.SMTP(smtp_server, port, timeout=30)

        print(f"[{time.perf_counter() - t0:.3f}s] Starting TLS...")
        server.starttls()

        print(f"[{time.perf_counter() - t0:.3f}s] Logging in...")
        server.login(sender_email, sender_password)

        print(f"[{time.perf_counter() - t0:.3f}s] Building message...")
        msg = MIMEMultipart()
        msg['From'] = sender_email
        msg['To'] = re_email
        msg['Subject'] = subject
        body = message
        msg.attach(MIMEText(body, 'html'))
        
        part = MIMEApplication(attachment, _subtype=f"{attachment_type}")
        part.add_header('Content-Disposition', 'attachment', filename=f"{attachment_name}")
        msg.attach(part)

        if re_email:
            all_recipients += [e.strip() for e in re_email.split(",")]          # include CC only if not None / not empty
        if cc_email:
            all_recipients += [e.strip() for e in cc_email.split(",")]          # include BCC only if not None / not empty
        if bcc_email:
            all_recipients += [e.strip() for e in bcc_email.split(",")]

        print(f"[{time.perf_counter() - t0:.3f}s] Sending mail...")
        server.sendmail(sender_email, all_recipients, msg.as_string())
        print(f"[{time.perf_counter() - t0:.3f}s] Closing connection...")
        server.quit()
        print(f"[{time.perf_counter() - t0:.3f}s] Email sent successfully")

        print("Email sent successfully")

        return {
    "success": True,
    "recipients": all_recipients,
    "error": None
}
    except Exception as e:
        print(f"Error occurred in the func send_mail_with_to_attach_tag2: {e}")
        return {
    "success": False,
    "recipients": all_recipients,
    "error_code": "NETWORK_ERROR",         # or some generic code
    "error_msg": str(e),
}


def send_mail_with_tag3(message, subject, re_email, cc_email = None, bcc_email = None):
    all_recipients = [] 
    try:
        u_n_t3 = os.getenv('u_n_t3')
        password = json.loads(os.getenv("password_tag3"))
        password_tag3 = password[u_n_t3]

        print("Sending Mail from email id:- ", u_n_t3)
        t0 = time.perf_counter()

        sender_email= u_n_t3
        sender_password = password_tag3

        smtp_server = "smtp.office365.com"
        port = 587 

        print(f"[{time.perf_counter() - t0:.3f}s] Creating SMTP connection...")
        server = smtplib.SMTP(smtp_server, port, timeout=30)

        print(f"[{time.perf_counter() - t0:.3f}s] Starting TLS...")
        server.starttls()

        print(f"[{time.perf_counter() - t0:.3f}s] Logging in...")
        server.login(sender_email, sender_password)

        print(f"[{time.perf_counter() - t0:.3f}s] Building message...")
        msg = MIMEMultipart()
        msg['From'] = sender_email
        msg['To'] = re_email
        msg['Cc'] = cc_email
        msg['Subject'] = subject
        body = message
        msg.attach(MIMEText(body, 'html'))

        if re_email:
            all_recipients += [e.strip() for e in re_email.split(",")]          # include CC only if not None / not empty
        if cc_email:
            all_recipients += [e.strip() for e in cc_email.split(",")]          # include BCC only if not None / not empty
        if bcc_email:
            all_recipients += [e.strip() for e in bcc_email.split(",")]

        print(f"[{time.perf_counter() - t0:.3f}s] Sending mail...")
        server.sendmail(sender_email, all_recipients, msg.as_string())
        print(f"[{time.perf_counter() - t0:.3f}s] Closing connection...")
        server.quit()
        print(f"[{time.perf_counter() - t0:.3f}s] Email sent successfully")

        print("Email sent successfully")

        return {
    "success": True,
    "recipients": all_recipients,
    "error": None
}
    except Exception as e:
        print(f"Error occurred in the func send_mail_with_to_tag3: {e}")
        return {
    "success": False,
    "recipients": all_recipients,
    "error_code": "NETWORK_ERROR",         # or some generic code
    "error_msg": str(e),
}


def send_mail_with_attach_tag3(message,subject, attachment, attachment_type, attachment_name, re_email, cc_email = None, bcc_email = None):
    all_recipients = [] 
    try:
        u_n_t3 = os.getenv('u_n_t3')
        password = json.loads(os.getenv("password_tag3"))
        password_tag3 = password[u_n_t3]

        print("Sending Mail from email id:- ", u_n_t3)
        t0 = time.perf_counter()

        sender_email= u_n_t3
        sender_password = password_tag3

        smtp_server = "smtp.office365.com"
        port = 587 

        print(f"[{time.perf_counter() - t0:.3f}s] Creating SMTP connection...")
        server = smtplib.SMTP(smtp_server, port, timeout=30)

        print(f"[{time.perf_counter() - t0:.3f}s] Starting TLS...")
        server.starttls()

        print(f"[{time.perf_counter() - t0:.3f}s] Logging in...")
        server.login(sender_email, sender_password)

        print(f"[{time.perf_counter() - t0:.3f}s] Building message...")
        msg = MIMEMultipart()
        msg['From'] = sender_email
        msg['To'] = re_email
        msg['Subject'] = subject
        body = message
        msg.attach(MIMEText(body, 'html'))
        
        part = MIMEApplication(attachment, _subtype=f"{attachment_type}")
        part.add_header('Content-Disposition', 'attachment', filename=f"{attachment_name}")
        msg.attach(part)

        if re_email:
            all_recipients += [e.strip() for e in re_email.split(",")]          # include CC only if not None / not empty
        if cc_email:
            all_recipients += [e.strip() for e in cc_email.split(",")]          # include BCC only if not None / not empty
        if bcc_email:
            all_recipients += [e.strip() for e in bcc_email.split(",")]

        print(f"[{time.perf_counter() - t0:.3f}s] Sending mail...")
        server.sendmail(sender_email, all_recipients, msg.as_string())
        print(f"[{time.perf_counter() - t0:.3f}s] Closing connection...")
        server.quit()
        print(f"[{time.perf_counter() - t0:.3f}s] Email sent successfully")

        print("Email sent successfully")

        return {
    "success": True,
    "recipients": all_recipients,
    "error": None
}
    except Exception as e:
        print(f"Error occurred in the func send_mail_with_to_attach_tag3: {e}")
        return {
    "success": False,
    "recipients": all_recipients,
    "error_code": "NETWORK_ERROR",         # or some generic code
    "error_msg": str(e),
}


def send_mail_with_tag4(message, subject, re_email, cc_email = None, bcc_email = None):
    all_recipients = [] 
    try:
        u_n_t4 = os.getenv('u_n_t4')
        password = json.loads(os.getenv("password_tag4"))
        password_tag4 = password[u_n_t4]

        print("Sending Mail from email id:- ", u_n_t4)
        t0 = time.perf_counter()

        sender_email= u_n_t4
        sender_password = password_tag4

        smtp_server = "smtp.office365.com"
        port = 587 

        print(f"[{time.perf_counter() - t0:.3f}s] Creating SMTP connection...")
        server = smtplib.SMTP(smtp_server, port, timeout=30)

        print(f"[{time.perf_counter() - t0:.3f}s] Starting TLS...")
        server.starttls()

        print(f"[{time.perf_counter() - t0:.3f}s] Logging in...")
        server.login(sender_email, sender_password)

        print(f"[{time.perf_counter() - t0:.3f}s] Building message...")
        msg = MIMEMultipart()
        msg['From'] = sender_email
        msg['To'] = re_email
        msg['Cc'] = cc_email
        msg['Subject'] = subject
        body = message
        msg.attach(MIMEText(body, 'html'))

        if re_email:
            all_recipients += [e.strip() for e in re_email.split(",")]          # include CC only if not None / not empty
        if cc_email:
            all_recipients += [e.strip() for e in cc_email.split(",")]          # include BCC only if not None / not empty
        if bcc_email:
            all_recipients += [e.strip() for e in bcc_email.split(",")]

        print(f"[{time.perf_counter() - t0:.3f}s] Sending mail...")
        server.sendmail(sender_email, all_recipients, msg.as_string())
        print(f"[{time.perf_counter() - t0:.3f}s] Closing connection...")
        server.quit()
        print(f"[{time.perf_counter() - t0:.3f}s] Email sent successfully")

        print("Email sent successfully")

        return {
    "success": True,
    "recipients": all_recipients,
    "error": None
}
    except Exception as e:
        print(f"Error occurred in the func send_mail_with_to_tag4: {e}")
        return {
    "success": False,
    "recipients": all_recipients,
    "error_code": "NETWORK_ERROR",         # or some generic code
    "error_msg": str(e),
}


def send_mail_with_attach_tag4(message,subject, attachment, attachment_type, attachment_name, re_email, cc_email = None, bcc_email = None):
    all_recipients = [] 
    try:
        u_n_t4 = os.getenv('u_n_t4')
        password = json.loads(os.getenv("password_tag4"))
        password_tag4 = password[u_n_t4]

        print("Sending Mail from email id:- ", u_n_t4)
        t0 = time.perf_counter()

        sender_email= u_n_t4
        sender_password = password_tag4

        smtp_server = "smtp.office365.com"
        port = 587 

        print(f"[{time.perf_counter() - t0:.3f}s] Creating SMTP connection...")
        server = smtplib.SMTP(smtp_server, port, timeout=30)

        print(f"[{time.perf_counter() - t0:.3f}s] Starting TLS...")
        server.starttls()

        print(f"[{time.perf_counter() - t0:.3f}s] Logging in...")
        server.login(sender_email, sender_password)

        print(f"[{time.perf_counter() - t0:.3f}s] Building message...")
        msg = MIMEMultipart()
        msg['From'] = sender_email
        msg['To'] = re_email
        msg['Subject'] = subject
        body = message
        msg.attach(MIMEText(body, 'html'))
        
        part = MIMEApplication(attachment, _subtype=f"{attachment_type}")
        part.add_header('Content-Disposition', 'attachment', filename=f"{attachment_name}")
        msg.attach(part)

        if re_email:
            all_recipients += [e.strip() for e in re_email.split(",")]          # include CC only if not None / not empty
        if cc_email:
            all_recipients += [e.strip() for e in cc_email.split(",")]          # include BCC only if not None / not empty
        if bcc_email:
            all_recipients += [e.strip() for e in bcc_email.split(",")]

        print(f"[{time.perf_counter() - t0:.3f}s] Sending mail...")
        server.sendmail(sender_email, all_recipients, msg.as_string())
        print(f"[{time.perf_counter() - t0:.3f}s] Closing connection...")
        server.quit()
        print(f"[{time.perf_counter() - t0:.3f}s] Email sent successfully")

        print("Email sent successfully")

        return {
    "success": True,
    "recipients": all_recipients,
    "error": None
}
    except Exception as e:
        print(f"Error occurred in the func send_mail_with_to_attach_tag4: {e}")
        return {
    "success": False,
    "recipients": all_recipients,
    "error_code": "NETWORK_ERROR",         # or some generic code
    "error_msg": str(e),
}


def send_mail_with_tag5(message, subject, re_email, cc_email = None, bcc_email = None):
    all_recipients = [] 
    try:
        u_n_t5 = os.getenv('u_n_t5')
        password = json.loads(os.getenv("password_tag5"))
        password_tag5 = password[u_n_t5]

        print("Sending Mail from email id:- ", u_n_t5)
        t0 = time.perf_counter()

        sender_email= u_n_t5
        sender_password = password_tag5

        smtp_server = "smtp.office365.com"
        port = 587 

        print(f"[{time.perf_counter() - t0:.3f}s] Creating SMTP connection...")
        server = smtplib.SMTP(smtp_server, port, timeout=30)

        print(f"[{time.perf_counter() - t0:.3f}s] Starting TLS...")
        server.starttls()

        print(f"[{time.perf_counter() - t0:.3f}s] Logging in...")
        server.login(sender_email, sender_password)

        print(f"[{time.perf_counter() - t0:.3f}s] Building message...")
        msg = MIMEMultipart()
        msg['From'] = sender_email
        msg['To'] = re_email
        msg['Cc'] = cc_email
        msg['Subject'] = subject
        body = message
        msg.attach(MIMEText(body, 'html'))

        if re_email:
            all_recipients += [e.strip() for e in re_email.split(",")]          # include CC only if not None / not empty
        if cc_email:
            all_recipients += [e.strip() for e in cc_email.split(",")]          # include BCC only if not None / not empty
        if bcc_email:
            all_recipients += [e.strip() for e in bcc_email.split(",")]

        print(f"[{time.perf_counter() - t0:.3f}s] Sending mail...")
        server.sendmail(sender_email, all_recipients, msg.as_string())
        print(f"[{time.perf_counter() - t0:.3f}s] Closing connection...")
        server.quit()
        print(f"[{time.perf_counter() - t0:.3f}s] Email sent successfully")

        print("Email sent successfully")

        return {
    "success": True,
    "recipients": all_recipients,
    "error": None
}
    except Exception as e:
        print(f"Error occurred in the func send_mail_with_to_tag5: {e}")
        return {
    "success": False,
    "recipients": all_recipients,
    "error_code": "NETWORK_ERROR",         # or some generic code
    "error_msg": str(e),
}


def send_mail_with_attach_tag5(message,subject, attachment, attachment_type, attachment_name, re_email, cc_email = None, bcc_email = None):
    all_recipients = [] 
    try:
        u_n_t5 = os.getenv('u_n_t5')
        password = json.loads(os.getenv("password_tag5"))
        password_tag5 = password[u_n_t5]

        print("Sending Mail from email id:- ", u_n_t5)
        t0 = time.perf_counter()

        sender_email= u_n_t5
        sender_password = password_tag5

        smtp_server = "smtp.office365.com"
        port = 587 

        print(f"[{time.perf_counter() - t0:.3f}s] Creating SMTP connection...")
        server = smtplib.SMTP(smtp_server, port, timeout=30)

        print(f"[{time.perf_counter() - t0:.3f}s] Starting TLS...")
        server.starttls()

        print(f"[{time.perf_counter() - t0:.3f}s] Logging in...")
        server.login(sender_email, sender_password)

        print(f"[{time.perf_counter() - t0:.3f}s] Building message...")
        msg = MIMEMultipart()
        msg['From'] = sender_email
        msg['To'] = re_email
        msg['Subject'] = subject
        body = message
        msg.attach(MIMEText(body, 'html'))
        
        part = MIMEApplication(attachment, _subtype=f"{attachment_type}")
        part.add_header('Content-Disposition', 'attachment', filename=f"{attachment_name}")
        msg.attach(part)

        if re_email:
            all_recipients += [e.strip() for e in re_email.split(",")]          # include CC only if not None / not empty
        if cc_email:
            all_recipients += [e.strip() for e in cc_email.split(",")]          # include BCC only if not None / not empty
        if bcc_email:
            all_recipients += [e.strip() for e in bcc_email.split(",")]
        
        print(f"[{time.perf_counter() - t0:.3f}s] Sending mail...")
        server.sendmail(sender_email, all_recipients, msg.as_string())
        print(f"[{time.perf_counter() - t0:.3f}s] Closing connection...")
        server.quit()
        print(f"[{time.perf_counter() - t0:.3f}s] Email sent successfully")

        print("Email sent successfully")

        return {
    "success": True,
    "recipients": all_recipients,
    "error": None
}
    except Exception as e:
        print(f"Error occurred in the func send_mail_with_to_attach_tag5: {e}")
        return {
    "success": False,
    "recipients": all_recipients,
    "error_code": "NETWORK_ERROR",         # or some generic code
    "error_msg": str(e),
}


def send_mail_with_tag6(message, subject, re_email, cc_email = None, bcc_email = None):
    all_recipients = [] 
    try:
        u_n_t6 = os.getenv('u_n_t6')
        password = json.loads(os.getenv("password_tag6"))
        password_tag6 = password[u_n_t6]

        print("Sending Mail from email id:- ", u_n_t6)
        t0 = time.perf_counter()

        sender_email= u_n_t6
        sender_password = password_tag6

        smtp_server = "smtp.office365.com"
        port = 587 

        print(f"[{time.perf_counter() - t0:.3f}s] Creating SMTP connection...")
        server = smtplib.SMTP(smtp_server, port, timeout=30)

        print(f"[{time.perf_counter() - t0:.3f}s] Starting TLS...")
        server.starttls()

        print(f"[{time.perf_counter() - t0:.3f}s] Logging in...")
        server.login(sender_email, sender_password)

        print(f"[{time.perf_counter() - t0:.3f}s] Building message...")
        msg = MIMEMultipart()
        msg['From'] = sender_email
        msg['To'] = re_email
        msg['Cc'] = cc_email
        msg['Subject'] = subject
        body = message
        msg.attach(MIMEText(body, 'html'))

        if re_email:
            all_recipients += [e.strip() for e in re_email.split(",")]          # include CC only if not None / not empty
        if cc_email:
            all_recipients += [e.strip() for e in cc_email.split(",")]          # include BCC only if not None / not empty
        if bcc_email:
            all_recipients += [e.strip() for e in bcc_email.split(",")]

        print(f"[{time.perf_counter() - t0:.3f}s] Sending mail...")
        server.sendmail(sender_email, all_recipients, msg.as_string())
        print(f"[{time.perf_counter() - t0:.3f}s] Closing connection...")
        server.quit()
        print(f"[{time.perf_counter() - t0:.3f}s] Email sent successfully")

        print("Email sent successfully")

        return {
    "success": True,
    "recipients": all_recipients,
    "error": None
}
    except Exception as e:
        print(f"Error occurred in the func send_mail_with_to_tag6: {e}")
        return {
    "success": False,
    "recipients": all_recipients,
    "error_code": "NETWORK_ERROR",         # or some generic code
    "error_msg": str(e),
}


def send_mail_with_attach_tag6(message,subject, attachment, attachment_type, attachment_name, re_email, cc_email = None, bcc_email = None):
    all_recipients = [] 
    try:
        
        u_n_t6 = os.getenv('u_n_t6')
        password = json.loads(os.getenv("password_tag6"))
        password_tag6 = password[u_n_t6]

        print("Sending Mail from email id:- ", u_n_t6)
        t0 = time.perf_counter()

        sender_email= u_n_t6
        sender_password = password_tag6

        smtp_server = "smtp.office365.com"
        port = 587 

        print(f"[{time.perf_counter() - t0:.3f}s] Creating SMTP connection...")
        server = smtplib.SMTP(smtp_server, port, timeout=30)

        print(f"[{time.perf_counter() - t0:.3f}s] Starting TLS...")
        server.starttls()

        print(f"[{time.perf_counter() - t0:.3f}s] Logging in...")
        server.login(sender_email, sender_password)

        print(f"[{time.perf_counter() - t0:.3f}s] Building message...")
        msg = MIMEMultipart()
        msg['From'] = sender_email
        msg['To'] = re_email
        msg['Subject'] = subject
        body = message
        msg.attach(MIMEText(body, 'html'))
        
        part = MIMEApplication(attachment, _subtype=f"{attachment_type}")
        part.add_header('Content-Disposition', 'attachment', filename=f"{attachment_name}")
        msg.attach(part)

        if re_email:
            all_recipients += [e.strip() for e in re_email.split(",")]          # include CC only if not None / not empty
        if cc_email:
            all_recipients += [e.strip() for e in cc_email.split(",")]          # include BCC only if not None / not empty
        if bcc_email:
            all_recipients += [e.strip() for e in bcc_email.split(",")]

        print(f"[{time.perf_counter() - t0:.3f}s] Sending mail...")
        server.sendmail(sender_email, all_recipients, msg.as_string())
        print(f"[{time.perf_counter() - t0:.3f}s] Closing connection...")
        server.quit()
        print(f"[{time.perf_counter() - t0:.3f}s] Email sent successfully")

        print("Email sent successfully")

        return {
    "success": True,
    "recipients": all_recipients,
    "error": None
}
    except Exception as e:
        print(f"Error occurred in the func send_mail_with_to_attach_tag6: {e}")
        return {
    "success": False,
    "recipients": all_recipients,
    "error_code": "NETWORK_ERROR",         # or some generic code
    "error_msg": str(e),
}


def send_mail_with_tag7(message, subject, re_email, cc_email = None, bcc_email = None):
    all_recipients = [] 
    try:
        u_n_t7 = os.getenv('u_n_t7')
        password = json.loads(os.getenv("password_tag7"))
        password_tag7 = password[u_n_t7]

        print("Sending Mail from email id:- ", u_n_t7)
        t0 = time.perf_counter()

        sender_email= u_n_t7
        sender_password = password_tag7

        smtp_server = "smtp.office365.com"
        port = 587 

        print(f"[{time.perf_counter() - t0:.3f}s] Creating SMTP connection...")
        server = smtplib.SMTP(smtp_server, port, timeout=30)

        print(f"[{time.perf_counter() - t0:.3f}s] Starting TLS...")
        server.starttls()

        print(f"[{time.perf_counter() - t0:.3f}s] Logging in...")
        server.login(sender_email, sender_password)

        print(f"[{time.perf_counter() - t0:.3f}s] Building message...")
        msg = MIMEMultipart()
        msg['From'] = sender_email
        msg['To'] = re_email
        msg['Cc'] = cc_email
        msg['Subject'] = subject
        body = message
        msg.attach(MIMEText(body, 'html'))

        if re_email:
            all_recipients += [e.strip() for e in re_email.split(",")]          # include CC only if not None / not empty
        if cc_email:
            all_recipients += [e.strip() for e in cc_email.split(",")]          # include BCC only if not None / not empty
        if bcc_email:
            all_recipients += [e.strip() for e in bcc_email.split(",")]

        print(f"[{time.perf_counter() - t0:.3f}s] Sending mail...")
        server.sendmail(sender_email, all_recipients, msg.as_string())
        print(f"[{time.perf_counter() - t0:.3f}s] Closing connection...")
        server.quit()
        print(f"[{time.perf_counter() - t0:.3f}s] Email sent successfully")

        print("Email sent successfully")

        return {
    "success": True,
    "recipients": all_recipients,
    "error": None
}
    except Exception as e:
        print(f"Error occurred in the func send_mail_with_to_tag7: {e}")
        return {
    "success": False,
    "recipients": all_recipients,
    "error_code": "NETWORK_ERROR",         # or some generic code
    "error_msg": str(e),
}


def send_mail_with_attach_tag7(message,subject, attachment, attachment_type, attachment_name, re_email, cc_email = None, bcc_email = None):
    all_recipients = [] 
    try:
        u_n_t7 = os.getenv('u_n_t7')
        password = json.loads(os.getenv("password_tag7"))
        password_tag7 = password[u_n_t7]

        print("Sending Mail from email id:- ", u_n_t7)
        t0 = time.perf_counter()

        sender_email= u_n_t7
        sender_password = password_tag7

        smtp_server = "smtp.office365.com"
        port = 587 

        print(f"[{time.perf_counter() - t0:.3f}s] Creating SMTP connection...")
        server = smtplib.SMTP(smtp_server, port, timeout=30)

        print(f"[{time.perf_counter() - t0:.3f}s] Starting TLS...")
        server.starttls()

        print(f"[{time.perf_counter() - t0:.3f}s] Logging in...")
        server.login(sender_email, sender_password)

        print(f"[{time.perf_counter() - t0:.3f}s] Building message...")
        msg = MIMEMultipart()
        msg['From'] = sender_email
        msg['To'] = re_email
        msg['Cc'] = cc_email
        msg['Subject'] = subject
        body = message
        msg.attach(MIMEText(body, 'html'))
        
        part = MIMEApplication(attachment, _subtype=f"{attachment_type}")
        part.add_header('Content-Disposition', 'attachment', filename=f"{attachment_name}")
        msg.attach(part)

        if re_email:
            all_recipients += [e.strip() for e in re_email.split(",")]          # include CC only if not None / not empty
        if cc_email:
            all_recipients += [e.strip() for e in cc_email.split(",")]          # include BCC only if not None / not empty
        if bcc_email:
            all_recipients += [e.strip() for e in bcc_email.split(",")]

        print(f"[{time.perf_counter() - t0:.3f}s] Sending mail...")
        server.sendmail(sender_email, all_recipients, msg.as_string())
        print(f"[{time.perf_counter() - t0:.3f}s] Closing connection...")
        server.quit()
        print(f"[{time.perf_counter() - t0:.3f}s] Email sent successfully")

        print("Email sent successfully")

        return {
    "success": True,
    "recipients": all_recipients,
    "error": None
}
    except Exception as e:
        print(f"Error occurred in the func send_mail_with_to_attach_tag7: {e}")
        return {
    "success": False,
    "recipients": all_recipients,
    "error_code": "NETWORK_ERROR",         # or some generic code
    "error_msg": str(e),
}


def send_mail_with_tag8(message, subject, re_email, cc_email = None, bcc_email = None):
    all_recipients = [] 
    try:
        u_n_t8 = os.getenv('u_n_t8')
        password = json.loads(os.getenv("password_tag8"))
        password_tag8 = password[u_n_t8]

        print("Sending Mail from email id:- ", u_n_t8)
        t0 = time.perf_counter()

        sender_email= u_n_t8
        sender_password = password_tag8

        smtp_server = "smtp.office365.com"
        port = 587 

        print(f"[{time.perf_counter() - t0:.3f}s] Creating SMTP connection...")
        server = smtplib.SMTP(smtp_server, port, timeout=30)

        print(f"[{time.perf_counter() - t0:.3f}s] Starting TLS...")
        server.starttls()

        print(f"[{time.perf_counter() - t0:.3f}s] Logging in...")
        server.login(sender_email, sender_password)

        print(f"[{time.perf_counter() - t0:.3f}s] Building message...")
        msg = MIMEMultipart()
        msg['From'] = sender_email
        msg['To'] = re_email
        msg['Cc'] = cc_email
        msg['Subject'] = subject
        body = message
        msg.attach(MIMEText(body, 'html'))

        if re_email:
            all_recipients += [e.strip() for e in re_email.split(",")]          # include CC only if not None / not empty
        if cc_email:
            all_recipients += [e.strip() for e in cc_email.split(",")]          # include BCC only if not None / not empty
        if bcc_email:
            all_recipients += [e.strip() for e in bcc_email.split(",")]

        print(f"[{time.perf_counter() - t0:.3f}s] Sending mail...")
        server.sendmail(sender_email, all_recipients, msg.as_string())
        print(f"[{time.perf_counter() - t0:.3f}s] Closing connection...")
        server.quit()
        print(f"[{time.perf_counter() - t0:.3f}s] Email sent successfully")

        print("Email sent successfully")

        return {
    "success": True,
    "recipients": all_recipients,
    "error": None
}
    except Exception as e:
        print(f"Error occurred in the func send_mail_with_to_tag8: {e}")
        return {
    "success": False,
    "recipients": all_recipients,
    "error_code": "NETWORK_ERROR",         # or some generic code
    "error_msg": str(e),
}


def send_mail_with_attach_tag8(message,subject, attachment, attachment_type, attachment_name, re_email, cc_email = None, bcc_email = None):
    all_recipients = [] 
    try:
        u_n_t8 = os.getenv('u_n_t8')
        password = json.loads(os.getenv("password_tag8"))
        password_tag8 = password[u_n_t8]

        print("Sending Mail from email id:- ", u_n_t8)
        t0 = time.perf_counter()

        sender_email= u_n_t8
        sender_password = password_tag8

        smtp_server = "smtp.office365.com"
        port = 587 

        print(f"[{time.perf_counter() - t0:.3f}s] Creating SMTP connection...")
        server = smtplib.SMTP(smtp_server, port, timeout=30)

        print(f"[{time.perf_counter() - t0:.3f}s] Starting TLS...")
        server.starttls()

        print(f"[{time.perf_counter() - t0:.3f}s] Logging in...")
        server.login(sender_email, sender_password)

        print(f"[{time.perf_counter() - t0:.3f}s] Building message...")
        msg = MIMEMultipart()
        msg['From'] = sender_email
        msg['To'] = re_email
        msg['Cc'] = cc_email
        msg['Subject'] = subject
        body = message
        msg.attach(MIMEText(body, 'html'))
        
        part = MIMEApplication(attachment, _subtype=f"{attachment_type}")
        part.add_header('Content-Disposition', 'attachment', filename=f"{attachment_name}")
        msg.attach(part)

        if re_email:
            all_recipients += [e.strip() for e in re_email.split(",")]          # include CC only if not None / not empty
        if cc_email:
            all_recipients += [e.strip() for e in cc_email.split(",")]          # include BCC only if not None / not empty
        if bcc_email:
            all_recipients += [e.strip() for e in bcc_email.split(",")]

        print(f"[{time.perf_counter() - t0:.3f}s] Sending mail...")
        server.sendmail(sender_email, all_recipients, msg.as_string())
        print(f"[{time.perf_counter() - t0:.3f}s] Closing connection...")
        server.quit()
        print(f"[{time.perf_counter() - t0:.3f}s] Email sent successfully")

        print("Email sent successfully")

        return {
    "success": True,
    "recipients": all_recipients,
    "error": None
}
    except Exception as e:
        print(f"Error occurred in the func send_mail_with_to_attach_tag8: {e}")
        return {
    "success": False,
    "recipients": all_recipients,
    "error_code": "NETWORK_ERROR",         # or some generic code
    "error_msg": str(e),
}
