"""Excel mapping and data-model CRUD used by frontend DAGs."""

from ManEx.v5.mail_report_excel_and_data_models.excel_and_data_model.json_convert import JsonConvertMixin
from ManEx.v5.mail_report_excel_and_data_models.excel_and_data_model.manage_data_in_data_model import ManageDataInDataModelMixin
from ManEx.v5.mail_report_excel_and_data_models.excel_and_data_model.update_data_in_data_model_via_df import UpdateDataInDataModelViaDfMixin
from ManEx.v5.mail_report_excel_and_data_models.excel_and_data_model.excel_header_identifier import ExcelHeaderIdentifierMixin
from ManEx.v5.mail_report_excel_and_data_models.excel_and_data_model.excel_data_creation import ExcelDataCreationMixin
from ManEx.v5.mail_report_excel_and_data_models.excel_and_data_model.crud_data_model import CrudDataModelMixin
from ManEx.v5.mail_report_excel_and_data_models.excel_and_data_model.insert_data_into_table import InsertDataIntoTableMixin
from ManEx.v5.mail_report_excel_and_data_models.excel_and_data_model.update_data_into_table import UpdateDataIntoTableMixin
from ManEx.v5.mail_report_excel_and_data_models.excel_and_data_model.adjust_and_format_date_time import AdjustAndFormatDateTimeMixin

EXCEL_DATA_MODEL_MIXINS = [
    JsonConvertMixin,
    ManageDataInDataModelMixin,
    UpdateDataInDataModelViaDfMixin,
    ExcelHeaderIdentifierMixin,
    ExcelDataCreationMixin,
    CrudDataModelMixin,
    InsertDataIntoTableMixin,
    UpdateDataIntoTableMixin,
    AdjustAndFormatDateTimeMixin,
]
