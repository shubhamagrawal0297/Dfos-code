"""
ManEx v5 public entry point.

Frontend compiler DAGs still instantiate one object:

    from ManEx.v5.functions import functions_for_manex
    ManEx = functions_for_manex(connection, url, next_forms_dict)

The methods themselves live in separate folders so each frontend-facing
function can be maintained on its own.
"""

try:
    from dfos_api import DFOSAPI
except Exception:
    try:
        from ManEx.v4.static_functions.php_api.dfos_api import DFOSAPI
    except Exception:
        DFOSAPI = None

from ManEx.v5.internal_helpers import HELPER_MIXINS
from ManEx.v5.dfos_php_api import FRONTEND_MIXINS
from ManEx.v5.mail_report_excel_and_data_models.frontend_email import EMAIL_MIXINS
from ManEx.v5.mail_report_excel_and_data_models.message_templates import MESSAGE_TYPE_MIXINS
from ManEx.v5.mail_report_excel_and_data_models.reports import REPORT_MIXINS
from ManEx.v5.mail_report_excel_and_data_models.excel_and_data_model import EXCEL_DATA_MODEL_MIXINS


class functions_for_manex(
    *HELPER_MIXINS,
    *FRONTEND_MIXINS,
    *MESSAGE_TYPE_MIXINS,
    *REPORT_MIXINS,
    *EXCEL_DATA_MODEL_MIXINS,
    *EMAIL_MIXINS,
):
    def __init__(self, connection, url, next_forms_dict):
        """
        Args:
            connection: Active pymysql connection for the tenant.
            url: Tenant base URL, e.g. https://example.dfos.co/master/
            next_forms_dict: {next_form_id: assigned_user_ids} from the compiler DAG.
        """
        self.connection = connection
        self.url = url
        self.next_forms_dict = next_forms_dict
        self.api_client = None
        if DFOSAPI is not None:
            try:
                self.api_client = DFOSAPI(self.url)
            except Exception as e:
                print(f"Could not initialize DFOSAPI: {e}")
                self.api_client = None
