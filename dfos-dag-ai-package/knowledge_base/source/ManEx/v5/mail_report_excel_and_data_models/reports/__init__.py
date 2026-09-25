"""X-Report download helpers used when send_mail attaches a report."""

from ManEx.v5.mail_report_excel_and_data_models.reports.fetch_auth_xreport import FetchAuthXreportMixin
from ManEx.v5.mail_report_excel_and_data_models.reports.export_report_with_filter_to_airflow import ExportReportWithFilterToAirflowMixin
from ManEx.v5.mail_report_excel_and_data_models.reports.decode_base64_and_save import DecodeBase64AndSaveMixin
from ManEx.v5.mail_report_excel_and_data_models.reports.fetch_and_save_attachment import FetchAndSaveAttachmentMixin

REPORT_MIXINS = [
    FetchAuthXreportMixin,
    ExportReportWithFilterToAirflowMixin,
    DecodeBase64AndSaveMixin,
    FetchAndSaveAttachmentMixin,
]
