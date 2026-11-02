"""send_mail message types 1–5."""

from ManEx.v5.mail_report_excel_and_data_models.message_templates.type_1_basic_message_with_questions_answers_and_next_form_button import BasicMessageWithQuestionsAnswersAndNextFormButtonMixin
from ManEx.v5.mail_report_excel_and_data_models.message_templates.type_2_questions_and_report_as_attachment import BasicV1MessageTemplateWithQuestionsAndReportAsAttachmentMixin
from ManEx.v5.mail_report_excel_and_data_models.message_templates.type_3_questions_to_approver_node import MessageTemplateWithQuestionsToApproverNodeMixin
from ManEx.v5.mail_report_excel_and_data_models.message_templates.type_4_user_creation_static_mail import UserCreationStaticMailMixin
from ManEx.v5.mail_report_excel_and_data_models.message_templates.type_5_basic_message_with_questions_answers import BasicMessageWithQuestionsAnswersMixin

MESSAGE_TYPE_MIXINS = [
    BasicMessageWithQuestionsAnswersAndNextFormButtonMixin,
    BasicV1MessageTemplateWithQuestionsAndReportAsAttachmentMixin,
    MessageTemplateWithQuestionsToApproverNodeMixin,
    UserCreationStaticMailMixin,
    BasicMessageWithQuestionsAnswersMixin,
]

MESSAGE_TYPE_MAP = {
    "1": "basic_message_with_questions_answers_and_next_form_button",
    "2": "message_template_with_questions_and_report_as_attachment",
    "3": "message_template_with_questions_to_approver_node",
    "4": "user_creation_static_mail",
    "5": "basic_message_with_questions_answers",
}
