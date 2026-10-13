"""Frontend-facing DFOS / PHP API functions. One file per action."""

from ManEx.v5.dfos_php_api.submit_form import SubmitFormMixin
from ManEx.v5.dfos_php_api.assign_users_to_a_form import AssignUsersToAFormMixin
from ManEx.v5.dfos_php_api.answer_update_in_an_audit import AnswerUpdateInAnAuditMixin
from ManEx.v5.dfos_php_api.user_assigned_to_approver import UserAssignedToApproverMixin
from ManEx.v5.dfos_php_api.create_schedule import CreateScheduleMixin
from ManEx.v5.dfos_php_api.machine_add_in_the_schedule_created import MachineAddInTheScheduleCreatedMixin
from ManEx.v5.dfos_php_api.area_add_in_the_schedule_created import AreaAddInTheScheduleCreatedMixin
from ManEx.v5.dfos_php_api.process_terminate import ProcessTerminateMixin
from ManEx.v5.dfos_php_api.enable_previous_form_resubmission import EnablePreviousFormResubmissionMixin
from ManEx.v5.dfos_php_api.activate_form import ActivateFormMixin
from ManEx.v5.dfos_php_api.deactivate_form import DeactivateFormMixin
from ManEx.v5.dfos_php_api.assign_users_to_nc_form_from_master import AssignUsersToNcFormFromMasterMixin
from ManEx.v5.dfos_php_api.create_user_in_dfos import CreateUserInDfosMixin
from ManEx.v5.dfos_php_api.task_to_me_card_colour import TaskToMeCardColourMixin
from ManEx.v5.dfos_php_api.upload_excel_to_table import UploadExcelToTableMixin
from ManEx.v5.dfos_php_api.trigger_api_if_allowed import TriggerApiIfAllowedMixin

FRONTEND_MIXINS = [
    SubmitFormMixin,
    AssignUsersToAFormMixin,
    AnswerUpdateInAnAuditMixin,
    UserAssignedToApproverMixin,
    CreateScheduleMixin,
    MachineAddInTheScheduleCreatedMixin,
    AreaAddInTheScheduleCreatedMixin,
    ProcessTerminateMixin,
    EnablePreviousFormResubmissionMixin,
    ActivateFormMixin,
    DeactivateFormMixin,
    AssignUsersToNcFormFromMasterMixin,
    CreateUserInDfosMixin,
    TaskToMeCardColourMixin,
    UploadExcelToTableMixin,
    TriggerApiIfAllowedMixin,
]
