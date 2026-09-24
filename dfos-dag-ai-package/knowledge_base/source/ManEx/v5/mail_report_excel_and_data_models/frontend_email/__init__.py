"""Frontend email functions."""

from ManEx.v5.mail_report_excel_and_data_models.frontend_email.send_mail import SendMailMixin
from ManEx.v5.mail_report_excel_and_data_models.frontend_email.send_mail_for_schedule import SendMailForScheduleMixin

EMAIL_MIXINS = [SendMailMixin, SendMailForScheduleMixin]
