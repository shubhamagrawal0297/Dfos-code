"""Internal helpers used by DFOS/PHP API functions. Frontend users do not call these directly."""

from ManEx.v5.internal_helpers.convert import ConvertMixin
from ManEx.v5.internal_helpers.create_full_json import CreateFullJsonMixin
from ManEx.v5.internal_helpers.generate_dynamic_json import GenerateDynamicJsonMixin
from ManEx.v5.internal_helpers.get_section import GetSectionMixin
from ManEx.v5.internal_helpers.fields import FieldsMixin
from ManEx.v5.internal_helpers.create_section_dict import CreateSectionDictMixin
from ManEx.v5.internal_helpers.delete_file import DeleteFileMixin
from ManEx.v5.internal_helpers.download_file import DownloadFileMixin
from ManEx.v5.internal_helpers.create_directory_for_file import CreateDirectoryForFileMixin
from ManEx.v5.internal_helpers.insert_data_into_table_1 import InsertDataIntoTable1Mixin
from ManEx.v5.internal_helpers.users_func import UsersFuncMixin
from ManEx.v5.internal_helpers.fetch_from_audits import FetchFromAuditsMixin
from ManEx.v5.internal_helpers.fetch_form_id_audit_id import FetchFormIdAuditIdMixin
from ManEx.v5.internal_helpers.format_date_time import FormatDateTimeMixin
from ManEx.v5.internal_helpers.fetch_from_forms import FetchFromFormsMixin

HELPER_MIXINS = [
    ConvertMixin,
    CreateFullJsonMixin,
    GenerateDynamicJsonMixin,
    GetSectionMixin,
    FieldsMixin,
    CreateSectionDictMixin,
    DeleteFileMixin,
    DownloadFileMixin,
    CreateDirectoryForFileMixin,
    InsertDataIntoTable1Mixin,
    UsersFuncMixin,
    FetchFromAuditsMixin,
    FetchFormIdAuditIdMixin,
    FormatDateTimeMixin,
    FetchFromFormsMixin,
]
