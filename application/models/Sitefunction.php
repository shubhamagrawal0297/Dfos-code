<?php
class SiteFunction extends CI_Model
{

    protected $table_users = 'users';
    protected $table_user_role = 'user_role';
    protected $table_companies = 'companies';
    protected $table_industries = 'industries';
    protected $table_sites = 'sites';

    protected $table_locations = 'locations';
    protected $table_location_matrix = 'location_matrix';
    protected $table_departments = 'departments';
    protected $table_plants = 'plants';
    protected $table_sublocations = 'sublocations';
    protected $table_checksheets = 'checksheets';
    protected $table_sections = 'sections';
    protected $table_questions = 'questions';
    protected $table_answer_types = 'answer_types';
    protected $table_question_answer_options = 'question_answer_options';
    protected $table_checksheet_department_locations = 'checksheet_department_locations';
    protected $table_user_department_locations = 'user_department_locations';
    protected $table_checksheet_audits = 'checksheet_audits';
    protected $table_checksheet_approvers = 'checksheet_approvers';
    protected $table_schedules = 'schedules';
    protected $table_email_templates = 'email_templates';
    protected $table_checksheet_audit_drafts = 'checksheet_audit_drafts';
    protected $table_modules = 'modules';
    protected $table_module_subscriptions = 'module_subscriptions';
    protected $table_module_payments = 'module_payments';
    protected $table_module_details = 'module_details';
    protected $table_module_assigned = "module_assigned";
    protected $table_notifications = "notifications";
    protected $table_mom_data = "mom_data";
    protected $table_training_videos = "training_videos";
    protected $table_training_videos_scanned = "training_videos_scanned";
    protected $table_training_videos_department_locations = "training_videos_department_locations";
    protected $table_module_plantwise = "module_plantwise";
    protected $table_module_prefix = "module_prefix";
    protected $table_module_static = "module_static";
    protected $table_audit_temp_image = "audit_temp_image";
    protected $table_sections_order = "sections_order";
    protected $table_devices = "devices";
    protected $table_mom_persons = "mom_persons";
    protected $table_mom_tasks = "mom_tasks";

    protected $table_device_types = "device_types";
    protected $table_sensor_types = "sensor_types";
    protected $table_tags = "tags";
    protected $table_machines = "machines";
    protected $table_machine_tags = "machine_tags";
    protected $table_sensors = "sensors";
    protected $table_device_hectos = "device_hectos";
    protected $table_mapassets = "mapassets";
    protected $table_site_settings_hec = "site_settings_hec";
    protected $table_view_LocationToCompany = "view_LocationToCompany";

    protected $table_tags_tag = "tags_tag";


    protected $table_ab_locations = 'ab_locations';
    protected $table_ab_controlls = 'ab_controlls';
    protected $table_digital_twin_sensors = 'digital_twin_sensors';
    protected $table_digital_twin_gadges = 'digital_twin_gadges';
    protected $table_digital_twin_sops = 'digital_twin_sops';
    protected $table_digital_twin_processflows = 'digital_twin_processflows';

    protected $table_tags_forms = "tags_forms";
    protected $table_tags_form_options = "tags_form_options";
    protected $table_tags_audits = "tags_audits";
    protected $table_tags_audit_forms = "tags_audit_forms";

    protected $table_tags_task_forms = 'tags_task_forms';
    protected $table_tags_task_form_input_type = 'tags_task_form_input_type';
    protected $table_tags_task_form_fields = 'tags_task_form_fields';
    protected $table_tags_audit_task_forms = 'tags_audit_task_forms';

    protected $table_material_types = "material_types";
    protected $table_materials = "materials";
    protected $table_material_stocks = "material_stocks";

    protected $table_chats = "chats";

    protected $table_mpm_assets = "mpm_assets";
    protected $table_mpm_assets_temperature = "mpm_assets_temperature";
    protected $table_mpm_assets_attendance = "mpm_assets_attendance";

    protected $table_mpm_shift_update = "mpm_shift_update";

    protected $table_location_machines = "location_machines";
    protected $table_mpm_line_speed = "mpm_line_speed";

    protected $table_general_task_forms = "general_task_forms";
    protected $table_general_task_form_fields = "general_task_form_fields";
    protected $table_general_task_field_types = "general_task_field_types";
    protected $table_general_task_form_field_options = "general_task_form_field_options";
    protected $table_general_task_form_answers = "general_task_form_answers";

    protected $table_records_checksheet = "records_checksheet";
    protected $table_records_section = "records_section";
    protected $table_records_questions = "records_questions";
    protected $table_records_question_option = "records_question_option";
    protected $table_records_checksheet_audits = "records_checksheet_audits";

    protected $table_view_record_audit_database = "view_record_audit_database";
    protected $table_view_record_section_wise = "view_record_section_wise";
    protected $table_view_record_question_wise = "view_record_question_wise";
    protected $table_mom_vendor_temp = "mom_vendor_temp";

    protected $table_global_tags = "global_tags";

    protected $table_resource_asset_types = "resource_asset_types";

    protected $table_training_videos_seen_count = "training_videos_seen_count";

    protected $table_questionaudit_question = "questionaudit_question";
    protected $table_questionaudit_question_option = "questionaudit_question_option";
    protected $table_questionwise_department_locations = "questionwise_department_locations";
    protected $table_questionwise_schedule = "questionwise_schedule";
    protected $table_questionwise_audit = 'questionwise_audit';
    protected $table_questionwise_audit_drafts = 'questionwise_audit_drafts';
    protected $table_questionwise_audit_temp_image = 'questionwise_audit_temp_image';
    protected $table_questionwise_scheduled_questions = 'questionwise_scheduled_questions';

    protected $table_subresources = 'subresources';
    protected $table_records_department_locations = 'records_department_locations';

    protected $table_checksheet_workflows = 'checksheet_workflows';
    protected $table_mom_task_temp_image = 'mom_task_temp_image';

    protected $table_company_department = 'company_department';
    protected $table_cameras = 'cameras';

    protected $table_user_attendance = 'user_attendance';

    protected $table_dynamic_labels = 'dynamic_labels';
    protected $table_temp_audit_report_email = 'temp_audit_report_email';

    protected $table_material_maps = 'material_maps';
    protected $table_material_store = 'material_store';

    protected $table_users_latitude_longitude = "users_latitude_longitude";

    protected $table_tags_workflows = "tags_workflows";

    protected $table_upload_data_table_detail = 'upload_data_table_detail';
    protected $table_upload_data_table_csv = 'upload_data_table_csv';
    protected $table_rooster_traceability = 'rooster_traceability';
    protected $table_shifts = 'shifts';
    protected $table_reschedule = 'reschedule';

    protected $table_form_via_form_field_types = 'form_via_form_field_types';

    protected $table_form_via_form_main_forms = 'form_via_form_main_forms';
    protected $table_form_via_form_main_fields = 'form_via_form_main_fields';
    protected $table_form_via_form_main_field_options = 'form_via_form_main_field_options';

    protected $table_form_via_form_sub_forms = 'form_via_form_sub_forms';
    protected $table_form_via_form_sub_fields = 'form_via_form_sub_fields';
    protected $table_form_via_form_sub_field_options = 'form_via_form_sub_field_options';

    protected $table_form_via_form_main_audits = 'form_via_form_main_audits';
    protected $table_form_via_form_main_audit_answers = 'form_via_form_main_audit_answers';

    protected $table_form_via_form_sub_audits = 'form_via_form_sub_audits';
    protected $table_form_via_form_sub_audit_answers = 'form_via_form_sub_audit_answers';

    /*Nilesh work start*/

    protected $table_raasta_locations = 'raasta_locations';
    protected $table_raasta_hazards = 'raasta_hazards';
    protected $table_raasta_routes = 'raasta_routes'; //kiran

    protected $table_assets_manage_dashboard_images = 'assets_manage_dashboard_images';
    protected $table_assets_manage_dashboard_grid = 'assets_manage_dashboard_grid';
    protected $table_assets_manage_area_grid = 'assets_manage_area_grid';
    protected $table_assets_manage_area_grid_images = 'assets_manage_area_grid_images';
    protected $table_assets_manage_resources_grid = 'assets_manage_resources_grid';
    protected $table_assets_manage_resources_grid_images = 'assets_manage_resources_grid_images';
    protected $table_app_faqs = 'app_faqs';

    protected $table_assets_manage_productivity = 'assets_manage_productivity';
    protected $table_assets_manage_productivity_losses = 'assets_manage_productivity_losses';
    /*Nilesh work end*/

    protected $table_module_processflow = 'module_processflow';
    protected $table_view_modules = 'view_modules';
    protected $table_menu_labels = 'menu_labels';

    protected $table_form_module_flow = 'form_module_flow';

    protected $table_quest_opt_questions = 'quest_opt_questions';
    protected $table_quest_opt_question_answer_options = 'quest_opt_question_answer_options';
    protected $table_checksheet_opt_quest_audits = 'checksheet_opt_quest_audits';

    protected $table_module_flowdiagram = 'module_flowdiagram';


    /******************* Ankit Code **************************/

    protected $table_device_add = "device_add";
    protected $table_ank_device_allocation = "ank_device_allocation";
    protected $table_ank_gateway = "ank_gateway";
    protected $table_plc_brand = 'plc_brand';
    protected $table_plc_models = 'plc_models';
    protected $table_ank_tag_groups = "ank_tag_groups";
    protected $table_ank_tags = "ank_tags";
    protected $table_ank_boolean = "ank_boolean";
    protected $table_ank_counter = "ank_counter";
    protected $table_ank_analog = "ank_analog";
    protected $table_ank_trigger_push_notification = "ank_trigger_push_notification";
    protected $table_ank_shift = "ank_shift";

    /******************* End Ankit Code **************************/

    protected $table_module_flow = 'module_flow';

    protected $table_alarms = 'alarms';
    protected $table_module_flow_alarms = 'module_flow_alarms';

    protected $table_modules_url = 'modules_url';
    protected $table_materials_new = 'materials_new';
    protected $table_material_map = 'material_map';
    protected $table_machine_maps = 'machine_maps';

    protected $table_form_via_form_workflows = "form_via_form_workflows";
    protected $table_iot_uploaded_data_table = 'iot_uploaded_data_table';
    protected $table_iot_uploaded_data_table_test = 'iot_uploaded_data_table_test';

    protected $table_form_via_form_main_fields_opt_questions = 'form_via_form_main_fields_opt_questions';
    protected $table_form_via_form_main_fields_opt_question_options = 'form_via_form_main_fields_opt_question_options';
    protected $table_form_via_form_main_opt_quest_audits = "form_via_form_main_opt_quest_audits";

    protected $table_form_via_form_schedules = 'form_via_form_schedules';
    protected $table_mpm_history = 'mpm_history';

    protected $table_form_via_form_main_sections = "form_via_form_main_sections";
    protected $table_form_via_form_node_connector = "form_via_form_node_connector";

    protected $table_sap = "sap";
    protected $table_bot = "bot";

    protected $table_form_via_form_qrcodes = "form_via_form_qrcodes";

    protected $table_form_via_form_sub_fields_opt_questions = 'form_via_form_sub_fields_opt_questions';
    protected $table_form_via_form_sub_fields_opt_question_options = 'form_via_form_sub_fields_opt_question_options';
    protected $table_form_via_form_sub_opt_quest_audits = "form_via_form_sub_opt_quest_audits";

    protected $table_dashboard_div_reports = "dashboard_div_reports";
    protected $table_dashboard_div_labels = "dashboard_div_labels";
    protected $table_dashboard_div_reports_subforms = "dashboard_div_reports_subforms";

    protected $table_form_via_form_reportflow_area = "form_via_form_reportflow_area";
    protected $table_iot_parameter_dataType = "iot_parameter_dataType";
    protected $table_analog_control_limits = "analog_control_limits";
    protected $table_analog_control_limits_log = "analog_control_limits_log";
    protected $table_tag_dropdown = "tag_dropdown";

    protected $table_form_via_form_areaqrcodes = "form_via_form_areaqrcodes";
    protected $table_ank_tags_label = "ank_tags_label";
    protected $table_module_label_group = "module_label_group";
    protected $table_ank_tags_graph_label = "ank_tags_graph_label";
    protected $table_ank_tag_chart = "ank_tag_chart";
    protected $table_machine_planned_hours = "machine_planned_hours";
    protected $table_tbl_ank_tags_label = "tbl_ank_tags_label";
    protected $table_tbl_limit_graph = "tbl_limit_graph";
    protected $table_tbl_module_report_users = "tbl_module_report_users";
    protected $table_tbl_option_kpi_label = "tbl_option_kpi_label";
    protected $table_tbl_ank_tag_boolean_type = "tbl_ank_tag_boolean_type";
    protected $table_tbl_tag_boolean_kpi = "tbl_tag_boolean_kpi";
    protected $table_tbl_spc_report_label = "tbl_spc_report_label";
    protected $table_tbl_boolean_tag_alias = "tbl_boolean_tag_alias";
    protected $table_tbl_module_report_list = "tbl_module_report_list";
    protected $table_tbl_module_report_tag_list = "tbl_module_report_tag_list";
    protected $table_tbl_top_fill_kpi = "tbl_top_fill_kpi";
    protected $table_tbl_company_jobs = "tbl_company_jobs";
    protected $table_tbl_company_job_log = "tbl_company_job_log";
    protected $table_tbl_company_job_type = "tbl_company_job_type";
    protected $table_tbl_form_via_form_main_fields_kpi = "tbl_form_via_form_main_fields_kpi";
    protected $table_tbl_form_via_form_main_fields_graph = "tbl_form_via_form_main_fields_graph";
    protected $table_tbl_auto_mailer_report = "tbl_auto_mailer_report";
    protected $table_tbl_unit_economics_graphs = "tbl_unit_economics_graphs";
    protected $table_tbl_multiple_resource_filter_log = "tbl_multiple_resource_filter_log";
    protected $table_tbl_shift = "tbl_shift";
    protected $table_tbl_shift_dashboard_setting = "tbl_shift_dashboard_setting";
    protected $table_tbl_iot_report_list = "tbl_iot_report_list";
    protected $table_tbl_iot_report_label = "tbl_iot_report_label";
    protected $table_plc_floattable_table_list = "plc_floattable_table_list";
    protected $table_top_dashboard = "top_dashboard";
    protected $table_tbl_auto_mailer_tag = "tbl_auto_mailer_tag";
    protected $table_tbl_location_log = "tbl_location_log";
    protected $table_tbl_boolean_tag_kpi = "tbl_boolean_tag_kpi";
    protected $table_tbl_formula_based_kpi = "tbl_formula_based_kpi";
    protected $table_tbl_mom_label_list = "tbl_mom_label_list";
    protected $table_tbl_tag_status_blink = "tbl_tag_status_blink";
    protected $table_tbl_mould_planning = "tbl_mould_planning";
    protected $table_tbl_production_planning = "tbl_production_planning";
    protected $table_tbl_rejection = "tbl_rejection";
    protected $table_tbl_reason_master = "tbl_reason_master";
    protected $table_tbl_station_master = "tbl_station_master";
    protected $table_tbl_department_master = "tbl_department_master";
    protected $table_tbl_up_down_time_reason = "tbl_up_down_time_reason";
    protected $table_tbl_tag_base_graph_label = "tbl_tag_base_graph_label";
    protected $table_tbl_shift_hours = "tbl_shift_hours";
    protected $table_tbl_shots_cavities = "tbl_shots_cavities";
    protected $table_tbl_things_connect_dashboard_labels = "tbl_things_connect_dashboard_labels";
    protected $table_tbl_weld_dashboard = "tbl_weld_dashboard";
    protected $table_tbl_weld_insight_dashboard_config = "tbl_weld_insight_dashboard_config";
    protected $table_tbl_weld_insight_label_config = "tbl_weld_insight_label_config";
    protected $table_tbl_performance_setting = "tbl_performance_setting";
    protected $table_tbl_production_planning_data = "tbl_production_planning_data";
    protected $table_tbl_shift_holidays = "tbl_shift_holidays";
    protected $table_tbl_resource_form_audit = "tbl_resource_form_audit";
    protected $table_tbl_cron_job_list = "tbl_cron_job_list";
    protected $table_tbl_cron_job_logs = "tbl_cron_job_logs";
    protected $table_tbl_external_reports = "tbl_external_reports";

    protected $table_report_columns = "report_columns";
    protected $table_report_column_modulwise = "report_column_modulwise";

    protected $table_dynamic_labels_default = "dynamic_labels_default";
    protected $table_dynamic_labels_modulewise = "dynamic_labels_modulewise";

    protected $table_alarm_closure = "alarm_closure";
    protected $table_sku = "sku";
    protected $table_performance_schedule = "performance_schedule";

    // OPD Module
    protected $table_opd_employee = "opd_employee";
    protected $table_opd_medicines = "opd_medicines";
    protected $table_opd_doctor = "opd_doctor";
    protected $table_opd_medicine_stock = "opd_medicine_stock";
    protected $table_opd_tags = "opd_tags";
    protected $table_opd_bmw_form = "opd_bmw_form";
    protected $table_opd_bmw_signature = "opd_bmw_signature";
    protected $table_opd_patient_visits = "opd_patient_visits";
    // end OPD

    protected $table_schedule_user_remarks = "schedule_user_remarks";

    //ttat
    protected $table_ttat_trucks = "ttat_trucks";
    protected $table_ttat_devices = "ttat_devices";
    protected $table_ttat_trips = "ttat_trips";
    protected $table_ttat_truck_trips = "ttat_truck_trips";
    protected $table_ttat_device_latlongs = "ttat_device_latlongs";
    protected $table_ttat_alarms = "ttat_alarms";
    protected $table_ttat_alarm_notifications = "ttat_alarm_notifications";
    protected $table_ttat_stocks = "ttat_stocks";

    //mom new
    protected $table_mom_user_groups = "mom_user_groups";
    protected $table_mom_projects = "mom_projects";
    protected $table_mom_meetings = "mom_meetings";
    protected $table_mom_meeting_closures = "mom_meeting_closures";
    protected $table_mom_meeting_attendances = "mom_meeting_attendances";

    //dynamic label new
    protected $table_dynamic_labels_new = "dynamic_labels_new";

    //service tickets
    protected $table_service_tickets = "service_tickets";

    //User areas
    protected $table_user_areas = "user_areas";
    protected $table_user_plants = "user_plants";

    protected $table_form_via_form_report_esg_yearly = "form_via_form_report_esg_yearly";

    protected $table_form_via_form_audit_approvers = "form_via_form_audit_approvers";

    protected $table_form_via_form_nc_approvers = "form_via_form_nc_approvers";

    protected $table_form_via_form_main_audit_answer_edit_logs = "form_via_form_main_audit_answer_edit_logs";

    protected $table_email_logs = "email_logs";

    protected $table_mom_project_types = "mom_project_types";

    protected $table_form_via_form_main_field_plannedvalues = "form_via_form_main_field_plannedvalues";

    protected $table_form_barcode_conditions = "form_barcode_conditions";

    protected $table_facilities = "facilities";
    protected $table_facility_questions = "facility_questions";
    protected $table_facility_question_options = "facility_question_options";
    protected $table_facility_reservations = "facility_reservations";
    protected $table_facility_reservation_answers = "facility_reservation_answers";

    protected $table_app_labels = "app_labels";
    protected $table_app_material_labels = "app_material_labels";
    protected $table_app_label_modulewise = "app_label_modulewise";
    protected $table_app_material_label_modulewise = "app_material_label_modulewise";
    protected $table_signup_temp = "signup_temp";

    protected $table_facility_locked_dates = "facility_locked_dates";
    protected $table_material_subSku = "material_subSku";
    protected $table_materials_description = "materials_description";
    protected $table_machine_tag_mappings = "machine_tag_mappings";

    protected $table_form_via_form_schedule_intervals = "form_via_form_schedule_intervals";


    protected $table_form_via_form_main_forms_mqtt_setting = 'form_via_form_main_forms_mqtt_setting';

    protected $table_form_via_form_external_questions = "form_via_form_external_questions";
    protected $table_form_via_form_if_blocks = "form_via_form_if_blocks";
    protected $table_form_via_form_ifblock_status = "form_via_form_ifblock_status";
    protected $table_lines = 'lines';
    protected $table_user_lines = 'user_lines';
    protected $table_form_via_form_processcate_conditions = "form_via_form_processcate_conditions";
    protected $table_notify_templates = "notify_templates";
    protected $table_form_via_form_action_node_conditions = "form_via_form_action_node_conditions";

    protected $table_app_versions = "app_versions";

    protected $table_form_via_form_schedule_reminders = "form_via_form_schedule_reminders";
    protected $table_new_dynamic_label = "new_dynamic_label";
    protected $table_new_dynamic_label_modulwise = "new_dynamic_label_modulwise";
    protected $table_form_via_form_main_field_configurations = "form_via_form_main_field_configurations";

    protected $table_form_via_form_api_responses = "form_via_form_api_responses";

    protected $table_form_via_form_main_approvers = "form_via_form_main_approvers"; #Table to save sequential approvers
    protected $table_form_via_form_main_audit_approvers = "form_via_form_main_audit_approvers";
    protected $table_module_email_templates = "module_email_templates";
    protected $table_email_triggers = "email_triggers";
    protected $table_module_email_template_rules = "module_email_template_rules";
    protected $table_bot_configurations = "bot_configurations"; //@kiran@01072024#botApiImplementation
    protected $table_user_persona_groups = "user_persona_groups"; //@maulik@16082024#userpersona
    protected $table_user_persona_screen_access = "user_persona_screen_access"; //@maulik@27082024#userpersona
    protected $table_user_persona_screens = "user_persona_screens"; //@maulik@27082024#userpersona
    protected $table_user_persona_access_levels = "user_persona_access_levels"; //@maulik@27082024#userpersona

    //@kiran@23102024#grafanalogin
    protected $table_grafana_codes = "grafana_codes";
    protected $table_grafana_clients = "grafana_clients";
    protected $table_grafana_tokens = "grafana_tokens";

    protected $table_failed_login_attempts = "failed_login_attempts";
    protected $table_operational_logs = "operational_logs";//@mitesh@01042025#UserLog

    protected $table_dataApi = "dataAPi";//@bhavsh@24092025#DataAPI
    protected $table_externalBotApi = "externalBotApi";//@bhavsh@25092025#ExternalBotAPI
    
    protected $table_dfos_credentials = "dfos_credentials";//@kiran@11112025
    protected $table_dashboard_highlights = "dashboard_highlights";//@mitesh@12122025
    protected $table_fvf_combined = "fvf_combined";//@kiran@15012026

    protected $table_form_via_form_audit_required_sections = "form_via_form_audit_required_sections"; //@kiran@22012026##conditionalsectionopen
    protected $table_custom_query = "custom_query"; //@mitesh@17022026#CustomQueryTable
    protected $table_pqcs_vendor_material_validation = "pqcs_vendor_material_validation"; //@mitesh@06032026#PQCSConfirmation
    
    public function __construct()
    {
        parent::__construct();
        $this->load->model('DynamicLabelingModel');
    }


    public function checkCompanyAndModuleSelect()
    {
        if ($this->session->userdata("is_user_logged_in")['USER_ID'] != '' && $this->session->userdata('company_data')['company_id'] != '' && $this->session->userdata('is_user_logged_in')['module_id'] != '') {
        } else {
            redirect("/logout");
        }
    }

    public function getchecksheetwisePlantid($checksheet_id)
    {
        $this->db->select("plant_id")
            ->where("checksheet_id", $checksheet_id)
            ->where("deleted_at", '0000-00-00 00:00:00');
        $res = $this->db->get("checksheets");
        if ($res->num_rows() > 0) {
            return $res->result();
        } else {
            return array();
        }
    }

    public function getTableData($table)
    {
        $tablename = 'table_' . $table;
        $this->db->select('*');
        $this->db->where("deleted_at", "0000-00-00 00:00:00");
        if(property_exists($this, $tablename)){
            $res_login = $this->db->get($this->$tablename);
        }else{
            $res_login = $this->db->get($table);
        }
        if ($res_login->num_rows() > 0) {
            return $res_login->result();
        } else {
            return false;
        }
    }

    public function checkAlreadyInserted($table, $fieldname, $id, $fieldname2 = null, $id2 = null)
    {
        $tablename = 'table_' . $table;
        $this->db->where($fieldname, $id);
        $this->db->where("deleted_at", "0000-00-00 00:00:00");
        if ($fieldname2 != null && $id2 != null) {
            $this->db->where($fieldname2, $id2);
        }
        if(property_exists($this, $tablename)){
            $res = $this->db->get($this->$tablename)->row();
        }else{
            $res = $this->db->get($table)->row();
        }
        return $res;
    }

    public function getIdWiseDataAllData($table, $fieldname, $id)
    {
        $tablename = 'table_' . $table;
        $this->db->where($fieldname, $id);
        $this->db->where("deleted_at", "0000-00-00 00:00:00");
        $this->db->select('*');
        if(property_exists($this, $tablename)){
            $res_login = $this->db->get($this->$tablename);
        }else{
            $res_login = $this->db->get($table);
        }
        if ($res_login->num_rows() > 0) {
            return $res_login->result();
        } else {
            return false;
        }
    }
    //@shraddha@28052024
    public function getAllSites($where, $fvf_main_sites)
    {
        $this->db->select("sites.site_id, sites.site_name");
        $this->db->from("sites");
        $this->db->where($where);
        $this->db->where_not_in('site_id', $fvf_main_sites);
        $result = $this->db->get();
        if ($result->num_rows() > 0) {
            return $result->result();
        } else {
            return false;
        }
        // $this->db->where("`sites`.`site_id` NOT IN $fvf_main_sites");
        //     $res = $this->db->get();
        //     // echo $this->db->last_query(); exit;
        //     print_r($res->num_rows()); die;
        //     if ($res->num_rows() > 0) {
        //         return $res->result();
        //     } else {
        //         return false;
        //     }
    } //End

    function tableFieldList($table_name = "")
    {
        
        if ($this->db->table_exists($table_name)) {
            $fields = $this->db->list_fields($table_name);
            return $fields;
        } else {
            return false;
        }
    }
    public function getIdWiseDeletedDataAllData($table, $fieldname, $id)
    {
        $tablename = 'table_' . $table;
        $this->db->where($fieldname, $id);
        $this->db->where("deleted_at !=", "0000-00-00 00:00:00");
        $this->db->select('*');
        // Check if this is one of the defined properties
        if (property_exists($this, $tablename)) {
            // Use the property value for backward compatibility
            $res_login = $this->db->get($this->$tablename);
        } else {
            // Use the tablename directly for dynamic tables
            $res_login = $this->db->get($table);
        }
        if ($res_login->num_rows() > 0) {
            return $res_login->result();
        } else {
            return false;
        }
    }

    public function insertData($table, $data1)
    {
        //remove html js tags //@kiran@12092025 - Bot conf added here to resolve json add issue
        $data = array();
        $exclude_fields = array("flowdata", "trigger_condition", "form_unique_number","bot_conf");
        $csrf_fields = array('csrf_token', 'ci_csrf_token');
        foreach ($data1 as $key => $value):
            if (in_array($key, $csrf_fields, true)) {
                continue;
            }
            if (!in_array($key, $exclude_fields) && is_string($value)):
                if ($value !== NULL): //@kiran@11082023
                    $value = trim(strip_tags($value));
                endif;
            endif;
            $data[$key] = $value;
        endforeach;

        $tablename = 'table_' . $table;
        $this->db->set($data);
        // Check if this is one of the defined properties
        if (property_exists($this, $tablename)) {
            // Use the property value for backward compatibility
            $this->db->insert($this->$tablename, $data);
        } else {
            // Use the tablename directly for dynamic tables
            $this->db->insert($table, $data);
        }
        return $this->db->insert_id();
    }
    
    public function updateData($table, $id_field_name, $id, $data1)
    {
        //remove html js tags //@kiran@12092025 - Bot conf added here to resolve json add issue
        $data = array();
        $exclude_fields = array("flowdata", "trigger_condition", "form_unique_number","bot_conf");
        $csrf_fields = array('csrf_token', 'ci_csrf_token');
        foreach ($data1 as $key => $value):
            if (in_array($key, $csrf_fields, true)) {
                continue;
            }
            if (!in_array($key, $exclude_fields) && is_string($value)):
                if ($value !== NULL): //@kiran@11082023
                    $value = trim(strip_tags($value));
                endif;
            endif;
            $data[$key] = $value;
        endforeach;

        $tablename = 'table_' . $table;
        $this->db->where($id_field_name, $id);
        // Check if this is one of the defined properties
        if (property_exists($this, $tablename)) {
            // Use the property value for backward compatibility
            $this->db->update($this->$tablename, $data);
        } else {
            // Use the tablename directly for dynamic tables
            $this->db->update($table, $data);
        }
        //$this->db->update($this->$tablename, $data);
        return true;
    }

    public function deleteData($table, $id_field_name, $id)
    {
        $tablename = 'table_' . $table;
        $this->db->where($id_field_name, $id);
        // Check if this is one of the defined properties
        if (property_exists($this, $tablename)) {
            // Use the property value for backward compatibility
            return $this->db->delete($this->$tablename);
        } else {
            // Use the tablename directly for dynamic tables
            return $this->db->delete($table);
        }
        //return $this->db->delete($this->$tablename);
    }

    //@mitesh@14072025
    public function softDeleteData($table, $id_field_name, $id)
    {
        $tablename = 'table_' . $table;
        $this->db->where($id_field_name, $id);
        $updateData = [
            'deleted_at'=>date("Y-m-d H:i:s")
        ];
        // Check if this is one of the defined properties
        if (property_exists($this, $tablename)) {
            // Use the property value for backward compatibility
            $this->db->update($this->$tablename, $updateData);
        } else {
            // Use the tablename directly for dynamic tables
            $this->db->update($table, $updateData);
        }
        //$this->db->update($this->$tablename,$updateData);

        return $this->db->affected_rows();
    }

    public function getIdWiseData($table, $fieldname, $id)
    {
        $tablename = 'table_' . $table;
        $this->db->where($fieldname, $id);
        // Check if this is one of the defined properties
        if (property_exists($this, $tablename)) {
            // Use the property value for backward compatibility
            $res = $this->db->get($this->$tablename)->row();
        } else {
            // Use the tablename directly for dynamic tables
            $res = $this->db->get($table)->row();
        }
        //$res = $this->db->get($this->$tablename)->row();
        return $res;
    }

    public function checkValueAlreadyExits($table, $fieldname, $id, $fieldname2, $id2)
    {
        $tablename = 'table_' . $table;
        if (($table === 'companies' || $table === 'table_companies') && $fieldname === 'company_name') {
            $normalized_name = strtolower(trim(preg_replace('/\s+/', ' ', (string)$id)));
            $this->db->where("LOWER(TRIM(REGEXP_REPLACE(company_name, '[[:space:]]+', ' '))) = " . $this->db->escape($normalized_name), NULL, FALSE);
        } else {
            $this->db->where($fieldname, $id);
        }
        if ($fieldname2 != null && $id2 != null) {
            $this->db->where($fieldname2 . "!=", $id2);
        }
        $this->db->where("deleted_at", "0000-00-00 00:00:00");
        // Check if this is one of the defined properties
        if (property_exists($this, $tablename)) {
            // Use the property value for backward compatibility
            $res = $this->db->get($this->$tablename)->row();
        } else {
            // Use the tablename directly for dynamic tables
            $res = $this->db->get($table)->row();
        }
        //$res = $this->db->get($this->$tablename)->row();
        return $res;
    }

    public function checkValueAlreadyExitsCompanyWise($site_id, $table, $fieldname, $id, $fieldname2, $id2)
    {
        $company_id = $this->session->userdata('company_data')['company_id'];

        $tablename = 'table_' . $table;
        $this->db->where($fieldname, $id);
        if ($fieldname2 != null && $id2 != null) {
            $this->db->where($fieldname2 . "!=", $id2);
        }
        $this->db->where("deleted_at", "0000-00-00 00:00:00");
        $this->db->where("company_id", $company_id);
        $this->db->where("site_id", $site_id);
        if (property_exists($this, $tablename)) {
            $res = $this->db->get($this->$tablename)->row();
        } else {
            $res = $this->db->get($table)->row();
        }
        return $res;
    }

    function encrypt($string)
    {

        $result = '';

        $key = "TechFilesKiran#12@4230";

        for ($i = 0; $i < strlen($string); $i++) {

            $char = substr($string, $i, 1);

            $keychar = substr($key, ($i % strlen($key)) - 1, 1);

            $char = chr(ord($char) + ord($keychar));

            $result .= $char;
        }



        return base64_encode($result);
    }

    function decrypt($string)
    {

        $result = '';
        $key = "TechFilesKiran#12@4230";
        $string = base64_decode($string);
        for ($i = 0; $i < strlen($string); $i++) {

            $char = substr($string, $i, 1);

            $keychar = substr($key, ($i % strlen($key)) - 1, 1);

            $char = chr(ord($char) - ord($keychar));

            $result .= $char;
        }
        return $result;
    }

    //@kiran@22082026#passwordHashMigration
    public function hashPassword($plainPassword)
    {
        return password_hash($plainPassword, PASSWORD_BCRYPT);
    }

    public function verifyPassword($plainPassword, $hash)
    {
        return password_verify($plainPassword, $hash);
    }

    public function isBcryptHash($value)
    {
        return is_string($value) && preg_match('/^\$2[aby]\$/', $value) === 1;
    }
    //@kiran@22082026#passwordHashMigration

    public function getRoleList()
    {
        $user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];

        if ($user_role == 4) {
            $this->db->where("role_id !=", 4);
        } else if ($user_role == 5) {
            $this->db->where("role_id !=", 5);
            $this->db->where("role_id !=", 4);
        }

        $this->db->where("role_id !=", 1);
        $this->db->where("role_id !=", 2);
        $this->db->select('*');

        $role_list = $this->db->get($this->table_user_role);
        if ($role_list->num_rows() > 0) {
            return $role_list->result();
        } else {
            return false;
        }
    }

    public function validateHeaderToken($token, $user_id, $screenName = null)
    {
        //@kiran@08052025 - Pass login type in all every 1 : social login , 0 : normal login #socialloginenable
        //$headers = $this->input->request_headers();
        //$login_method = isset($headers['login_method']) && $headers['login_method'] ? $headers['login_method'] : 0;
        //end@kiran

        //@kiran@29012026#headernamechangephpfpm
        $login_method = getHeaderDataByName("login_method"); 
        $login_method = $login_method ? $login_method : 0; 
        //@end@kiran@29012026#headernamechangephpfpm

        //@kiran@01102024 - Logout user from app in case of delete or disable user from admin
        $this->db->where("user_status", 0);
        $this->db->where("deleted_at", '0000-00-00 00:00:00');

        $this->db->where("Authorization", $token);

        //@kiran@08052025 - Pass login type in all every 1 : social login , 0 : normal login #socialloginenable
        if ($screenName == null && !$login_method) {
            $this->applyMandatoryPasswordTokenFilter();
        }
        
        $this->db->where("user_id", $user_id);
        $this->db->select('*');
        $token_list = $this->db->get($this->table_users);

        if ($token_list->num_rows() > 0) {
            return $token_list->row();
        } else {
            return false;
        }
    }

    /**
     * Keep open-url and social login as login method 1.
     * A follow-up API call has no browser session, so reuse the login method already on this request.
     */
    private function resolveOutboundLoginMethod($url)
    {
        $isSocialLogin = $this->session->userdata('is_sociallogin');
        //@kiran@03082026#is_open_url - Check if the URL contains is_open_url=1 and set the is_sociallogin to 1 to bypass is_new_password related checkw thewholetruth client
        if (strpos((string) $url, 'is_open_url=1') !== false) {
            $isSocialLogin = 1;
        }
        if ($isSocialLogin) {
            return '1';
        }

        $incomingLoginMethod = getHeaderDataByName('login_method');
        if ($incomingLoginMethod !== null && $incomingLoginMethod !== '') {
            return (string) $incomingLoginMethod;
        }

        return '0';
    }

    /**
     * Mandatory password still blocks a user who has never updated a password.
     * A completed password update must keep the same token valid when the reset flag stays on.
     */
    private function applyMandatoryPasswordTokenFilter()
    {
        $this->db->group_start();
        $this->db->where('is_new_password', 0); //@gunjan@10122024 - Mandatory password validation
        $this->db->or_where('password_updated_at >', '0000-00-00 00:00:00');
        $this->db->group_end();
    }

    //added
    public function validateHeaderTokenGenerateForReact($token, $user_id)
    {


        $this->db->where("authorization", $token);
        $this->db->where("user_id", $user_id);
        $this->db->select('*');
        $token_list = $this->db->get($this->table_users);

        if ($token_list->num_rows() > 0) {
            return $token_list->row();
        } else {
            return false;
        }
    }

    public function getQuestionOptionValues($question_id, $type)
    {
        $this->db->where("question_id", $question_id);
        $this->db->where("answer_type", $type);
        $this->db->select('*');
        $res_login = $this->db->get($this->table_question_answer_options);
        if ($res_login->num_rows() > 0) {
            return $res_login->result();
        } else {
            return false;
        }
    }

    public function checkAlreadyExitsName($array_arg)
    {
        $tablename = 'table_' . $array_arg['table'];
        $this->db->select("*", false);
        $this->db->where($array_arg['fieldname'], $array_arg['id']);
        if (isset($array_arg['fieldname2']) && isset($array_arg['id2']) && $array_arg['fieldname2'] != null && $array_arg['id2'] != null) {
            $this->db->where($array_arg['fieldname2'], $array_arg['id2']);
        }
        if (isset($array_arg['fieldname3']) && isset($array_arg['id3']) && $array_arg['fieldname3'] != null && $array_arg['id3'] != null) {
            $this->db->where($array_arg['fieldname3'], $array_arg['id3']);
        }
        if (isset($array_arg['fieldname4']) && isset($array_arg['id4']) && $array_arg['fieldname4'] != null && $array_arg['id4'] != null) {
            $this->db->where($array_arg['fieldname4'], $array_arg['id4']);
        }
        if ($array_arg['fieldnotequal'] != null && $array_arg['fieldnotid'] != null && $array_arg['fieldnotid'] != '') {
            $this->db->where($array_arg['fieldnotequal'] . "!=", $array_arg['fieldnotid']);
        }
        $this->db->where("(deleted_at = '0000-00-00 00:00:00' OR deleted_at IS NULL)");
        $res = $this->db->get($this->$tablename)->row();
        // echo $this->db->last_query();die();
        return $res;
    }

    public function generatePdf($data)
    {
        $this->load->library('pdf');
        $dompdf = new Dompdf\Dompdf();
        $dompdf->loadHtml($data['html']);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();
        $pdf = $dompdf->output();
        if (isset($data['emailsend'])) {
            return $pdf;
        }
        return $dompdf->stream($data['filename'] . ".pdf");
    }

    public function generateQRcode_03122024($data)
    {
        $this->load->library('ci_qr_code');
        $this->config->load('qr_code');

        if (isset($data['imagedir']) && $data['imagedir']) {
            $imagedir = $data['imagedir'];
        } else {
            $imagedir = $this->config->item('imagedir');
        }

        $qr_code_config = array();
        $qr_code_config['cacheable'] = $this->config->item('cacheable');
        $qr_code_config['cachedir'] = $this->config->item('cachedir');
        $qr_code_config['imagedir'] = $imagedir;
        $qr_code_config['errorlog'] = $this->config->item('errorlog');
        $qr_code_config['ciqrcodelib'] = $this->config->item('ciqrcodelib');
        $qr_code_config['quality'] = $this->config->item('quality');
        $qr_code_config['size'] = $this->config->item('size');
        $qr_code_config['black'] = $this->config->item('black');
        $qr_code_config['white'] = $this->config->item('white');
        $this->ci_qr_code->initialize($qr_code_config);
        $params['data'] = $data['codeContents'];
        $params['level'] = 'H';
        $params['size'] = 2;

        $array_cmd = array("pathInfo" => $qr_code_config['imagedir']);
        $this->createDirectoryMultiple($array_cmd);

        $params['savename'] = FCPATH . $qr_code_config['imagedir'] . $data['image_name'];
        $this->ci_qr_code->generate($params);
        $file = $params['savename'];

        return $data['image_name'];
    }

    //@kiran@03122024 - Check is GD library loaded for QR-generate
    public function generateQRcode($data)
    {
        try {

            // Check if the GD library is installed and enabled
            if (!extension_loaded('gd')) {
                //throw new Exception('GD library is not installed or enabled. Please install/enable it to generate QR codes.');
                return false;
            }

            // Load the necessary libraries and configurations
            $this->load->library('ci_qr_code');
            $this->config->load('qr_code');

            // Set up the image directory
            $imagedir = isset($data['imagedir']) && $data['imagedir'] ? $data['imagedir'] : $this->config->item('imagedir');

            // Configure QR code settings
            $qr_code_config = array(
                'cacheable' => $this->config->item('cacheable'),
                'cachedir' => $this->config->item('cachedir'),
                'imagedir' => $imagedir,
                'errorlog' => $this->config->item('errorlog'),
                'ciqrcodelib' => $this->config->item('ciqrcodelib'),
                'quality' => $this->config->item('quality'),
                'size' => $this->config->item('size'),
                'black' => $this->config->item('black'),
                'white' => $this->config->item('white'),
            );
            $this->ci_qr_code->initialize($qr_code_config);

            // Set QR code parameters
            $params['data'] = $data['codeContents'];
            $params['level'] = 'H'; // Error correction level
            $params['size'] = 2; // Size of the QR code

            // Create the directory if it doesn't exist
            $this->createDirectoryMultiple(['pathInfo' => $qr_code_config['imagedir']]);

            // Generate the QR code
            $params['savename'] = FCPATH . $qr_code_config['imagedir'] . $data['image_name'];
            $this->ci_qr_code->generate($params);

            // Return the image name if successful
            return $data['image_name'];
        } catch (Exception $e) {
            log_message('error', 'QR Code generation failed: ' . $e->getMessage());
            return false;
        }
    }

    public function createDirectoryMultiple($array_arg)
    {
        $pathInfo = $array_arg['pathInfo'];
        $splitPath = $pathInfo && is_string($pathInfo) ? explode('/', $pathInfo) : [];
        $splitPath = array_filter($splitPath);
        if (!count($splitPath) > 0) {
            return false;
        }
        $initialPath = '/';
        foreach ($splitPath as $paths) {
            $initialPath = $initialPath . $paths . '/';
            $fullPath = FCPATH . $initialPath;
            if (!file_exists($fullPath)) {
                if (!@mkdir($fullPath, 0777, true) && !is_dir($fullPath)) {
                    log_message('error', 'createDirectoryMultiple failed to create directory: ' . $fullPath);
                    return false;
                }
                @chmod($fullPath, 0777); //Set Permission

                $content = "<!DOCTYPE html><html><head>
                    <title>403 Forbidden</title></head>
                <body><p>Directory access is forbidden.</p></body></html>";
                $fp = @fopen($fullPath . "index.html", "wb");
                if ($fp === false) {
                    log_message('error', 'createDirectoryMultiple failed to create index.html in: ' . $fullPath);
                    return false;
                }
                fwrite($fp, $content);
                fclose($fp);
            }
        }
        return true;
    }
    public function fetchData1($table, $data, $fields = null)
    {
        $tablename = 'table_' . $table;
        if ($fields) {
            $this->db->select($fields);
        }
        if(property_exists($this, $tablename)){
            $result = $this->db->get_where($this->$tablename, $data);
        }else{
            $result = $this->db->get_where($table, $data);
        }
        //echo $this->db->last_query();die();
        return $result->result();
    }
    public function fetchData($table, $data, $fields = null, $orderByKey = false, $orderByValue = false)
    {
        $tablename = 'table_' . $table;
        if ($fields) {
            $this->db->select($fields);
        }
        
        if ($orderByKey && $orderByValue) {
            $this->db->order_by($orderByKey, $orderByValue);
        }
        
        if(property_exists($this, $tablename)){
            $result = $this->db->get_where($this->$tablename, $data);
        }else{
            $result = $this->db->get_where($table, $data);
        }
        // echo $this->db->last_query();die();
        return $result->result();
    }
    // // @pravesh @22052024 @ for get single row data
    // public function fetchRowData($table, $data, $fields = null, $orderByKey = false, $orderByValue = false)
    // {
    //     $tablename = 'table_' . $table;
    //     if ($fields) {
    //         $this->db->select($fields);
    //     } 
    //     if ($orderByKey && $orderByValue) {
    //         $this->db->order_by($orderByKey, $orderByValue);
    //     } 
    //     $result = $this->db->get_where($this->$tablename, $data); 
    //     return $result->row_array();
    // }

    // Start code by Pravesh for row count
    public function countData($table, $condition)
    {
        return $result = $this->db->get_where($table, $condition)->num_rows();
    }
    // Start code by Pravesh for row count

    public function getTableRowCount($table, $where)
    {
        $tablename = 'table_' . $table;
        if(property_exists($this, $tablename)){
            $result = $this->db->get_where($this->$tablename, $where);
        }else{
            $result = $this->db->get_where($table, $where);
        }
        return $result->num_rows();
    }

    public function getTableRowCountWithFindInSet($table, $where, $findInSet = false)
    {
        $tablename = 'table_' . $table;
        $findInSetID = $findInSet['value'];
        $findInSetColumn = $findInSet['column'];
        $this->db->group_start();
        foreach ($findInSetID as $recordId) {
            $this->db->or_where("FIND_IN_SET('$recordId',$findInSetColumn) > 0");
        }
        $this->db->group_end();
        if(property_exists($this, $tablename)){
            $result = $this->db->get_where($this->$tablename, $where);
        }else{
            $result = $this->db->get_where($table, $where);
        }
        return $result->num_rows();
    }

    public function fetchDataWhereIn($table, $data, $fields = null)
    {
        if (!$data['value']) {
            return array();
        }
        $tablename = 'table_' . $table;
        if ($fields) {
            $this->db->select($fields);
        }
        $this->db->where_in($data['field'], $data['value']);
        if(property_exists($this, $tablename)){
            $result = $this->db->get($this->$tablename);
        }else{
            $result = $this->db->get($table);
        }
        return $result->result();
    }

    public function fetchDataSingleRow($table, $data, $fields = null, $findInSet = false)
    {
        $tablename = 'table_' . $table;
        if ($fields) {
            $this->db->select($fields);
        }
        if ($findInSet) {
            $findInSetID = $findInSet['value'];
            $findInSetColumn = $findInSet['column'];
            $this->db->where("FIND_IN_SET('$findInSetID',$findInSetColumn) > 0");
        }
        if(property_exists($this, $tablename)){
            $result = $this->db->get_where($this->$tablename, $data);
        }else{
            $result = $this->db->get_where($table, $data);
        }
        if ($result->num_rows() > 0) {
            return $result->row();
        } else {
            return false;
        }
    }

    public function getDynamicLables($array_arg = null)
    {
        $module_type = $this->session->userdata("is_user_logged_in")['module_type'];
        $company_id = $this->session->userdata('company_data')['company_id'];
        $module_id = $this->session->userdata("is_user_logged_in")['module_id'];
        //$user_id = $this->session->userdata("is_user_logged_in")['user_id'];
        if ($module_type == "general_module") {
            return $data = (object) array("dlabel_id" => "0", "area_label" => "Area", "resource_label" => "Resource");
        } else {
            $this->db->select('dlabel_id,area_label,resource_label');
            $this->db->where("FIND_IN_SET('" . $module_id . "', module_id)");
            $this->db->where("company_id", $company_id);
            //$this->db->where("user_id", $user_id);
            $this->db->where("is_deleted", 0);
            $res = $this->db->get($this->table_dynamic_labels);

            if ($res->num_rows() > 0) {
                return $res->row();
            } else {
                return $data = (object) array("dlabel_id" => "0", "area_label" => "Area", "resource_label" => "Resource");
            }
        }
    }

    public function getDynamicLabelsApi($array_arg = null)
    {
        $module_id = $array_arg['module_id'];
        $module_group_id = $array_arg['module_group_id'];

        $this->db->select('dlabel_id,area_label,resource_label');
        $this->db->where("FIND_IN_SET('" . $module_id . "', module_id)");
        $this->db->where("module_group_id", $module_group_id);
        $this->db->where("is_deleted", 0);
        $res = $this->db->get($this->table_dynamic_labels);
        if ($res->num_rows() > 0) {
            return $res->row();
        } else {
            return $data = (object) array("dlabel_id" => "0", "area_label" => "Area", "resource_label" => "Resource");
        }
    }

    function callAPI($method, $url, $data, $token, $return_status = null, $header = null)
    {
        $curl = curl_init();

        $loginMethod = $this->resolveOutboundLoginMethod($url);

        //@kiran@29012026#headernamechangephpfpm
        $curlHeader = [
            'Authorization: ' . $token,
            'Content-Type: multipart/form-data',
            'X-Platform-Type: 1',  // 1 indicates web platform
            'X-Api-Version: 7',    // Required for external API validation
            'X-Login-Method: ' . $loginMethod  // 1 for social login, 0 for regular #socialloginenable
        ];

        if ($header && isset($header['filter_json'])) {
            $curlHeader[] = 'X-Filter-Json: ' . $header['filter_json'];
        }
        //@mitesh@20072026#TTM_Search - Pass listing quick search to API via X-General-Search header (independent of filter_json)
        if ($header && isset($header['general_search']) && $header['general_search'] !== '') {
            $curlHeader[] = 'X-General-Search: ' . $header['general_search'];
        }

        switch ($method) {

            case "POST":
                curl_setopt($curl, CURLOPT_POST, 1);
                if ($data)
                    curl_setopt($curl, CURLOPT_POSTFIELDS, $data);

                break;
            case "PUT":
                curl_setopt($curl, CURLOPT_CUSTOMREQUEST, "PUT");
                if ($data)
                    curl_setopt($curl, CURLOPT_POSTFIELDS, $data);
                break;
            default:
                if ($data)
                    $url = sprintf("%s?%s", $url, http_build_query($data));
        }
        // OPTIONS:
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_HTTPHEADER, $curlHeader);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($curl, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
        // curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);   //@gunjan@20012025 - Disable SSL verification #sslverifyfalse

        // EXECUTE:
        $result = curl_exec($curl);

        //@kiran@18022026#handleapierror
        $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);

        if ($url == 'https://apache.dfos.co/app2/api/v3/formviaform/audit-detail-nc/86464?user_id=8841&module_id=1793&fvf_main_ans_id=1342532&screen_name=nc_closure') {
            // print_r($result);
            // die();
        }
        curl_close($curl);

        //@kiran@18022026#handleapierror
        if ($httpCode == 504) {
            return array(
                'status'  => 'error',
                'message' => '504 Gateway timeout error',
                'Root'    => []
            );
        }
        //@kiran@18022026#handleapierror
        if ($httpCode == 500) {
            return array(
                'status'  => 'error',
                'message' => '500 Internal Server Error',
                'Root'    => []
            );
        }

        if ($result) {
            $result_data = json_decode($result);
            //$result_data = $result;
            if ($return_status) {
                return $result_data;
            } else {
                return $result_data->status == 'success' ? $result_data->Root : array();
            }
        } else {
            return array();
        }

        //print_r($result);die();

        /*if(!$result){die("Connection Failure");}
        curl_close($curl);

        if($result){
            $result_data = json_decode($result);
            if($return_status){
                return $result_data;
            }else{
                return $result_data->status == 'success' ? $result_data->Root : array();
            }
        }else{
            return array();
        }*/
    }

    function callAPIv5($method, $url, $data, $token, $return_status = null)
    {
        $curl = curl_init();
        switch ($method) {

            case "POST":
                curl_setopt($curl, CURLOPT_POST, 1);
                if ($data)
                    curl_setopt($curl, CURLOPT_POSTFIELDS, $data);

                break;
            case "PUT":
                curl_setopt($curl, CURLOPT_CUSTOMREQUEST, "PUT");
                if ($data)
                    curl_setopt($curl, CURLOPT_POSTFIELDS, $data);
                break;
            default:
                if ($data)
                    $url = sprintf("%s?%s", $url, http_build_query($data));
        }
        // OPTIONS:
        curl_setopt($curl, CURLOPT_URL, $url);

        $is_sociallogin = $this->session->userdata('is_sociallogin');//@kiran@08052025

        #socialloginenable //@kiran@29012026#headernamechangephpfpm
        $curlHeader = [
            'Authorization: ' . $token,
            'Content-Type: multipart/form-data',
            'X-Platform-Type: 1',  // 1 indicates web platform
            'X-Api-Version: 7',    // Required for external API validation
            'X-Login-Method: ' . ($is_sociallogin ? 1 : 0)  // 1 for social login, 0 for regular #socialloginenable
        ];

        curl_setopt($curl, CURLOPT_HTTPHEADER, $curlHeader);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($curl, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
        // curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);   //@gunjan@20012025 - Disable SSL verification #sslverifyfalse

        // EXECUTE:
        $result = curl_exec($curl);

        //@kiran@18022026#handleapierror
        $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);

        //print_r($result);die();

        if (!$result) {
            print_r($result);
        }
        curl_close($curl);

        //@kiran@18022026#handleapierror
        if ($httpCode == 504) {
            return array(
                'status'  => 'error',
                'message' => '504 Gateway timeout error',
                'Root'    => []
            );
        }
        //@kiran@18022026#handleapierror
        if ($httpCode == 500) {
            return array(
                'status'  => 'error',
                'message' => '500 Internal Server Error',
                'Root'    => []
            );
        }

        if ($result) {
            $result_data = json_decode($result);
            if ($return_status) {
                return $result_data;
            } else {
                return $result_data->status == 'success' ? $result_data->Root : array();
            }
        } else {
            return array();
        }

        //print_r($result);die();

        /*if(!$result){die("Connection Failure");}
        curl_close($curl);

        if($result){
            $result_data = json_decode($result);
            if($return_status){
                return $result_data;
            }else{
                return $result_data->status == 'success' ? $result_data->Root : array();
            }
        }else{
            return array();
        }*/
    }

    public function checkIsUserLogin()
    {
        if (!$this->session->userdata("is_user_logged_in")['USER_ID']) {
            redirect('/', 'refresh');
        }
    }

    public function deleteRow($id, $table = '', $key = '', $isHard = true)
    {
        $content = array();
        $content['status'] = 400;
        $condition = $this->db->where($key, $id);
        if ($isHard) {
            $this->db->delete($table);
        } else {
            $this->db->update($table, array('deleted_at' => CURRENT_DATETIME));
        }
        if ($this->db->affected_rows() > 0) {
            $content['status'] = 200;
        }
        return $content;
    }


    /****************** Ankit Code ***************************/

    public function getDeviceList($device_brand_id)
    {
        $this->db->select('*');
        $this->db->where("plc_brand_id", $device_brand_id);
        $this->db->where("deleted_at", "0000-00-00 00:00:00");
        $res = $this->db->get($this->table_plc_models);

        if ($res->num_rows() > 0) {
            return $res->result();
        } else {
            return false;
        }
    }

    public function getPlcBrandList($company_id)
    {
        $this->db->distinct();
        $this->db->select('device_add.plc_name,device_add.device_id as did,plc_models.plc_model_id,plc_models.model_no,plc_brand.brand_name,plc_brand.plc_brand_id');
        $this->db->from('device_add');
        $this->db->join('plc_models', 'plc_models.plc_model_id=device_add.plc_model_id and device_add.device_id NOT IN (select ank_device_allocation.plc_id from ank_device_allocation)', 'INNER JOIN');
        $this->db->join('plc_brand', 'plc_brand.plc_brand_id=plc_models.plc_brand_id', 'INNER JOIN');
        $this->db->where("device_add.deleted_at", "0000-00-00 00:00:00");
        $this->db->where("device_add.company_id", $company_id);
        $query = $this->db->get();
        return $query->result();
    }

    public function getPLCResourceAllocation($company_id)
    {
        //echo $company_id; die;
        $this->db->select('ank_device_allocation.plc_id,ank_device_allocation.device_id,ank_device_allocation.location_id,ank_device_allocation.status,device_add.plc_name,plc_models.model_no,ank_gateway.gateway_name');
        $this->db->from('ank_device_allocation');
        $this->db->join('device_add', 'device_add.device_id = ank_device_allocation.plc_id', 'INNER JOIN');
        $this->db->join('plc_models', 'plc_models.plc_model_id = device_add.plc_model_id', 'INNER JOIN');
        $this->db->join('ank_gateway', 'ank_gateway.gateway_id = ank_device_allocation.gateway_id', 'INNER JOIN');
        $this->db->where("ank_device_allocation.deleted_at", "0000-00-00 00:00:00");
        $this->db->where("ank_device_allocation.company_id", $company_id);
        $query = $this->db->get();
        return $query->result();
    }

    public function getPLCDeviceList($company_id, $alreaycheck = null, $checksheet_id = null)
    {
        $this->db->select('*');
        $this->db->where("company_id", $company_id);
        $this->db->where("deleted_at", "0000-00-00 00:00:00");
        if ($alreaycheck != null) {
            if ($checksheet_id != null && $checksheet_id != '') {
                $this->db->where("device_id NOT IN (SELECT device_id FROM checksheets WHERE deleted_at = '0000-00-00 00:00:00' AND checksheet_id != '" . $checksheet_id . "')");
            } else {
                $this->db->where("device_id NOT IN (SELECT device_id FROM checksheets WHERE deleted_at = '0000-00-00 00:00:00')");
            }
        }

        $res = $this->db->get($this->table_ank_device_allocation);

        //echo $this->db->last_query();die();

        if ($res->num_rows() > 0) {
            return $res->result();
        } else {
            return false;
        }
    }

    public function getTagDeviceName($company_id)
    {

        $this->db->select('device_id,plc_name');
        $this->db->where("deleted_at", "0000-00-00 00:00:00");
        $res = $this->db->get($this->table_device_add);

        if ($res->num_rows() > 0) {
            return $res->result();
        } else {
            return false;
        }
    }


    public function getTagEdit($tag_id)
    {
        $this->db->select('ank_tags.tag_group_id,ank_tags.tag_type,ank_tags.function_call,ank_tags.register_address,ank_tags.data_type,ank_tags.data_type_endian,ank_tags.data_type_byteswap,ank_tags.data_size,ank_tags.multiplication_factor,ank_tags.scaling_1,ank_tags.scaling_2,ank_tags.scaling_3,ank_tags.scaling_4,ank_tag_groups.device_id,ank_device_allocation.location_id,ank_device_allocation.plc_id');
        $this->db->from('ank_tags');
        $this->db->join('ank_tag_groups', 'ank_tag_groups.tag_group_id = ank_tags.tag_group_id', 'INNER JOIN');
        $this->db->join('ank_device_allocation', 'ank_device_allocation.device_id=ank_tag_groups.device_id', 'INNER JOIN');
        $this->db->where("ank_device_allocation.deleted_at", "0000-00-00 00:00:00");
        $this->db->where("ank_tags.tag_id", $tag_id);
        $query = $this->db->get();
        return $query->result();
    }

    public function dashboardDataCount($id, $counts, $company_id, $table, $user_id)
    {

        $this->db->select("COUNT($id) as $counts");
        $this->db->where("company_id", $company_id);
        $this->db->where("user_id", $user_id);
        $this->db->where("deleted_at", "0000-00-00 00:00:00");
        if ($table == "users") {
            $this->db->where("user_status", "0");
        }
        $res = $this->db->get($table);
        if ($res->num_rows() > 0) {
            return $res->row()->$counts;
        } else {
            return false;
        }
    }

    public function dashboardPlantDataCount($company_id, $user_id)
    {

        $this->db->select('count(plants.plant_id) as total_plant_count');
        $this->db->join('sites', 'plants.site_id = sites.site_id', 'INNER JOIN');
        $this->db->where("plants.deleted_at", "0000-00-00 00:00:00");
        $this->db->where("sites.company_id", $company_id);
        $this->db->where("plants.user_id", $user_id);
        $query = $this->db->get('plants');
        if ($query->num_rows() > 0) {
            return $query->row()->total_plant_count;
        } else {
            return false;
        }
    }

    public function dashboardDepartmentDataCount($company_id, $user_id)
    {

        $this->db->select('count(departments.department_id) as total_departments_count');
        $this->db->join('plants', 'departments.plant_id = plants.plant_id', 'INNER JOIN');
        $this->db->join('sites', 'plants.site_id = sites.site_id', 'INNER JOIN');
        $this->db->where("departments.deleted_at", "0000-00-00 00:00:00");
        $this->db->where("departments.user_id", $user_id);
        $this->db->where("sites.company_id", $company_id);
        $query = $this->db->get('departments');
        if ($query->num_rows() > 0) {
            return $query->row()->total_departments_count;
        } else {
            return false;
        }
    }

    public function dashboardResourceDataCount($company_id, $user_id)
    {

        $this->db->select('COUNT(locations.location_id) as total_resource_count');
        $this->db->join('departments', 'locations.department_id = departments.department_id', 'INNER JOIN');
        $this->db->join('plants', 'plants.plant_id = departments.plant_id', 'INNER JOIN');
        $this->db->join('sites', 'sites.site_id = plants.site_id', 'INNER JOIN');
        $this->db->where("locations.deleted_at", "0000-00-00 00:00:00");
        $this->db->where("locations.user_id", $user_id);
        $this->db->where("sites.company_id", $company_id);
        $query = $this->db->get('locations');
        if ($query->num_rows() > 0) {
            return $query->row()->total_resource_count;
        } else {
            return false;
        }
    }

    public function getBooleanListData($company_id, $user_id, $list_id, $alarm_id)
    {

        $this->db->select("`ank_analog`.counter_type,`ank_analog`.`interval_time_min`,`ank_analog`.`trigger_condition` as trigger_name,`ank_analog`.`counter_time`,`ank_analog`.`alarm_id`,`ank_analog`.`message`,`ank_analog`.`analog_id` as ank_boolean_id, `ank_analog`.`tag_id`, `ank_analog`.`user_id` as admin_login_user_id, `ank_analog`.`company_id`, `ank_analog`.`analog_trigger_name` as to, `ank_tags`.`tag_type`, `ank_tags`.`parameter_name`,ank_tags.resource_id,ank_tags.tag_id,ank_analog.alarm_type");
        $this->db->join('ank_tags', 'ank_tags.tag_id = ank_analog.tag_id', 'INNER JOIN');
        $this->db->where("ank_analog.deleted_at", "0000-00-00 00:00:00");
        $this->db->where("ank_analog.company_id", $company_id);
        $this->db->where("ank_analog.alarm_id", $alarm_id);
        // $this->db->where("ank_analog.user_id", $user_id); //commented by Nilesh show all alaram trigger list company id wise to all it admin changes by himanshu
        $this->db->where("ank_tags.tag_id", $list_id);
        $this->db->where("ank_analog.alarm_type", 'boolean');
        $query = $this->db->get('ank_analog');
        // echo $this->db->last_query(); exit;
        if ($query->num_rows() > 0) {
            return $query->result();
        } else {
            return false;
        }
    }

    public function getCounterListData($company_id, $user_id, $list_id, $alarm_id)
    {

        $this->db->select("`ank_analog`.`interval_time_min`,ank_analog.alarm_id,`ank_analog`.counter_type,`ank_analog`.`analog_trigger_name` as counter_value,`ank_analog`.`message`,`ank_analog`.`analog_id` as counter_id, `ank_analog`.`trigger_condition` as trigger_name, `ank_analog`.`counter_time`, `ank_analog`.`user_id`, `ank_analog`.`company_id`, `ank_analog`.`tag_id`, `ank_tags`.`tag_type`, `ank_tags`.`parameter_name`,ank_tags.resource_id,ank_tags.tag_id,ank_analog.alarm_type");
        $this->db->join('ank_tags', 'ank_analog.tag_id = ank_tags.tag_id', 'INNER JOIN');
        $this->db->where("ank_analog.deleted_at", "0000-00-00 00:00:00");
        $this->db->where("ank_analog.company_id", $company_id);
        // $this->db->where("ank_analog.user_id", $user_id); //@Nilesh@190525##show all triger list to all to users
        $this->db->where("ank_analog.alarm_id", $alarm_id);
        $this->db->where("ank_tags.tag_id", $list_id);
        $this->db->where("ank_analog.alarm_type", 'counter');
        $query = $this->db->get('ank_analog');

        if ($query->num_rows() > 0) {
            return $query->result();
        } else {
            return false;
        }
    }

    public function getAnalogListData($company_id, $user_id, $list_id, $alarm_id)
    {

        $this->db->select("`ank_analog`.counter_type,`ank_analog`.`interval_time_min`,ank_analog.alarm_id,ank_analog.counter_time,`ank_analog`.`message`,`ank_analog`.`analog_id`, `ank_analog`.`analog_trigger_name`, `ank_analog`.`user_id`, `ank_analog`.`company_id`, `ank_analog`.`tag_id`, `ank_tags`.`tag_type`, `ank_tags`.`parameter_name`, `ank_analog`.`trigger_condition`,ank_tags.resource_id,ank_tags.tag_id,ank_analog.alarm_type");
        $this->db->join('ank_tags', 'ank_analog.tag_id = ank_tags.tag_id', 'INNER JOIN');
        $this->db->where("ank_analog.deleted_at", "0000-00-00 00:00:00");
        $this->db->where("ank_analog.company_id", $company_id);
        // $this->db->where("ank_analog.user_id", $user_id); //@Nilesh@190525##show all triger list to all to users
        $this->db->where("ank_tags.tag_id", $list_id);
        $this->db->where("ank_analog.alarm_id", $alarm_id);
        $this->db->where("ank_analog.alarm_type", 'analog');
        $query = $this->db->get('ank_analog');

        if ($query->num_rows() > 0) {
            return $query->result();
        } else {
            return false;
        }
    }


    /***** plc data table changes as per new structure********/

    public function getTablePlc($colname, $id, $order, $tablename)
    {
        $this->db->select('' . $colname . ' as tag_data, created_at'); //$colname." as tag_data", created_at
        $data = $this->db->order_by($id, $order);
        $data = $this->db->limit(1, 0);
        $data = $this->db->get($tablename);;
        //echo $this->db->last_query();
        if ($data->num_rows() > 0) {
            return $data->result();
        } else {
            return false;
        }
    }

    /***** end of plc data table changes as per new structure********/


    public function getTableDataNew($condition, $id, $order, $tablename)
    {
        $this->db->select('*');
        $data = $this->db->where($condition);
        $data = $this->db->order_by($id, $order);
        $data = $this->db->limit(1, 0);
        $data = $this->db->get($tablename);;
        //echo $this->db->last_query();
        if ($data->num_rows() > 0) {
            return $data->result();
        } else {
            return false;
        }
    }

    public function getEmailData($user_id, $table_name, $tag_id)
    {

        //echo $table_name; exit;
        $data = $this->db->query('SELECT DISTINCT users.firstname,users.lastname,users.email,' . $table_name . '.created_at,' . $table_name . '.tag_data FROM ank_counter INNER JOIN ank_tags ON ank_tags.tag_id = ank_counter.tag_id INNER JOIN ' . $table_name . ' ON ' . $table_name . '.tag_id = ank_tags.tag_type INNER JOIN users ON users.user_id = ank_counter.trigger_user_id WHERE users.user_id = ' . $user_id . ' AND ' . $table_name . '.tag_id = "' . $tag_id . '" ORDER BY ' . $table_name . '.id DESC LIMIT 1');
        if ($data->num_rows() > 0) {
            return $data->result();
        } else {
            return false;
        }
    }

    public function getCounterListEmailData()
    {

        $this->db->select("ank_counter.counter_id, ank_counter.trigger_name,ank_counter.counter_time, ank_counter.trigger_user_id, ank_counter.user_id, ank_counter.company_id, ank_counter.tag_id,users.user_id as uid,users.firstname,users.lastname,users.email,ank_tags.tag_type,ank_tags.parameter_name,view_plc_details_techfiles.plc_table_name");
        $this->db->join('users', 'ank_counter.trigger_user_id = users.user_id', 'INNER JOIN');
        $this->db->join('ank_tags', 'ank_counter.tag_id = ank_tags.tag_id', 'INNER JOIN');
        $this->db->join('view_plc_details_techfiles', 'view_plc_details_techfiles.tag_type = ank_tags.tag_type AND view_plc_details_techfiles.company_id=ank_counter.company_id', 'INNER JOIN');
        $query = $this->db->get('ank_counter');
        if ($query->num_rows() > 0) {
            return $query->result();
        } else {
            return false;
        }
    }

    public function getBooleanListEmailData()
    {

        $this->db->select("ank_boolean.ank_boolean_id, ank_boolean.tag_id,ank_boolean.admin_login_user_id, ank_boolean.company_id , ank_boolean.from, ank_boolean.to, ank_boolean.user_id,users.user_id,users.firstname,users.lastname,ank_tags.tag_type,ank_tags.parameter_name,users.email");
        $this->db->join('users', 'users.user_id = ank_boolean.user_id', 'INNER JOIN');
        $this->db->join('ank_tags', 'ank_tags.tag_id = ank_boolean.tag_id', 'INNER JOIN');
        $query = $this->db->get('ank_boolean');
        if ($query->num_rows() > 0) {
            return $query->result();
        } else {
            return false;
        }
    }

    public function getBooleanEmailData($user_id, $trigger_name, $tag_id)
    {

        $data = $this->db->query('SELECT DISTINCT users.firstname,users.lastname,users.email,plc_floattable_1.created_at,plc_floattable_1.tag_data FROM ank_boolean INNER JOIN ank_tags ON ank_tags.tag_id = ank_boolean.tag_id INNER JOIN plc_floattable_1 ON plc_floattable_1.tag_id = ank_tags.tag_type INNER JOIN users ON users.user_id = ank_boolean.user_id WHERE users.user_id = ' . $user_id . ' AND plc_floattable_1.tag_id = "' . $tag_id . '" ORDER BY plc_floattable_1.id DESC LIMIT 1');
        //echo $this->db->last_query(); exit;

        #exit; plc_floattable_1.tag_data >= '.$trigger_name.' AND
        if ($data->num_rows() > 0) {
            return $data->result();
        } else {
            return false;
        }
    }

    public function getAnalogListEmailData()
    {

        $this->db->select("ank_analog.analog_id, ank_analog.analog_trigger_name,ank_analog.trigger_condition, ank_analog.trigger_user_id, ank_analog.user_id, ank_analog.company_id, ank_analog.tag_id,users.user_id as uid,users.firstname,users.lastname,users.email,ank_tags.tag_type,ank_tags.parameter_name,view_plc_details_techfiles.plc_table_name");
        $this->db->join('users', 'ank_analog.trigger_user_id = users.user_id', 'INNER JOIN');
        $this->db->join('ank_tags', 'ank_analog.tag_id = ank_tags.tag_id', 'INNER JOIN');
        $this->db->join('view_plc_details_techfiles', 'view_plc_details_techfiles.tag_type = ank_tags.tag_type AND view_plc_details_techfiles.company_id=ank_analog.company_id', 'INNER JOIN');
        $query = $this->db->get('ank_analog');
        if ($query->num_rows() > 0) {
            return $query->result();
        } else {
            return false;
        }
    }

    public function getAnalogEmailData($user_id, $trigger_name, $tag_id, $table_name)
    {

        $data = $this->db->query('SELECT DISTINCT users.firstname,users.lastname,users.email,' . $table_name . '' . '.created_at,' . $table_name . '' . '.tag_data FROM ank_analog INNER JOIN ank_tags ON ank_tags.tag_id = ank_analog.tag_id INNER JOIN ' . $table_name . ' ON ' . $table_name . '' . '.tag_id = ank_tags.tag_type INNER JOIN users ON users.user_id = ank_analog.trigger_user_id WHERE users.user_id = ' . $user_id . ' AND ' . $table_name . '' . '.tag_id = "' . $tag_id . '" ORDER BY ' . $table_name . '' . '.id DESC LIMIT 1');

        if ($data->num_rows() > 0) {
            return $data->result();
        } else {
            return false;
        }
    }

    public function getIdWiseDataLimit($table, $fieldname, $id)
    {
        $tablename = 'table_' . $table;
        $this->db->limit(5);
        $this->db->where($fieldname, $id);
        $this->db->where("deleted_at", "0000-00-00 00:00:00");
        $this->db->select('*');
        $res_login = $this->db->get($this->$tablename);
        if ($res_login->num_rows() > 0) {
            return $res_login->result();
        } else {
            return false;
        }
    }

    public function getTableUserDataDesc($user_id, $alarm_id = null, $offset = null)
    {
        $cond = '';
        if ($alarm_id) {
            $cond = ' AND alarm_id = "' . $alarm_id . '" ';
        }
        $limit = "";
        if ($offset != null && $offset >= 0) {
            $limit = ' LIMIT ' . $offset . ', 10 ';
        }

        $query = $this->db->query("select * from ank_trigger_push_notification join ank_numbers on char_length(user_id) - char_length(replace(user_id, ',', '')) >= n - 1 where substring_index( substring_index(user_id, ',', n), ',', -1 ) = '" . $user_id . "' " . $cond . " ORDER by id desc" . $limit);
        if ($query->num_rows() > 0) {
            return $query->result();
        } else {
            return false;
        }
    }

    /***************** End Ankit Code ****************************/

    public function gettableAllData($table)
    {
        $tablename = 'table_' . $table;
        $this->db->select('*');
        if(property_exists($this, $tablename)){
            $res_login = $this->db->get($this->$tablename);
        }else{
            $res_login = $this->db->get($table);
        }
        if ($res_login->num_rows() > 0) {
            return $res_login->result();
        } else {
            return false;
        }
    }
    public function get_data_by_id($table_name = '', $column_name = '', $column_value = '', $data = '*', $condition_array = array(), $order_by = '', $sort_by = 'ASC', $limit = '', $result = 'array')
    {
        $tablename = 'table_' . $table_name;
        $this->db->select($data);
        if(property_exists($this, $tablename)){
            $this->db->from($this->$tablename);
        }else{
            $this->db->from($table_name);
        }
        $this->db->where($column_name, $column_value);
        // $this->db->where("deleted_at","0000-00-00 00:00:00");
        if (!empty($condition_array)) {
            $this->db->where($condition_array);
        }
        if ($order_by != '' && $sort_by != '') {
            $this->db->order_by($order_by, $sort_by);
        } else {
            $this->db->order_by('created_at', 'DESC');
        }
        if (!empty($limit))
            $this->db->limit($limit);
        if ($result == 'row') {
            return $this->db->get()->row();
        } elseif ($result == "number") {
            return $this->db->get()->num_rows();
        } else {
            return $this->db->get()->result();
        }
    }

    public function gettableAllDataDesc($table, $column_name, $order_by, $where = [])
    {
        $tablename = 'table_' . $table;
        $this->db->select('*');
        $this->db->order_by($column_name, $order_by);
        if (!empty($where)) {
            $this->db->where($where);
            $this->db->limit(10);
        }
        if(property_exists($this, $tablename)){
            $res_login = $this->db->get($this->$tablename);
        }else{
            $res_login = $this->db->get($table);
        }
        if ($res_login->num_rows() > 0) {
            return $res_login->result();
        } else {
            return false;
        }
    }

    public function convertSecondsToFormats($arg_seconds)
    {

        $seconds = $arg_seconds['seconds'];
        $is_seconds = $arg_seconds['is_seconds'];

        $ret = "";

        /*** get the days ***/
        $days = intval(intval($seconds) / (3600 * 24));
        if ($days > 0) {
            $ret .= "$days days ";
        }

        /*** get the hours ***/
        $hours = (intval($seconds) / 3600) % 24;
        if ($hours > 0) {
            $ret .= "$hours hours ";
        }

        /*** get the minutes ***/
        $minutes = (intval($seconds) / 60) % 60;
        if ($minutes > 0) {
            if (!$is_seconds) {
                $seconds = intval($seconds) % 60;
                if ($seconds > 0) {
                    $minutes = $minutes + 1;
                }
            }
            $ret .= "$minutes minutes ";
        }

        /*** get the seconds ***/
        $seconds = intval($seconds) % 60;
        if ($seconds > 0) {
            if ($is_seconds) {
                $ret .= "$seconds seconds";
            }
        }

        return $ret;
    }

    public function convertSecondsToHMS($time_seconds)
    {
        $hours = (intval($time_seconds) / 3600) % 24;
        $format = $hours ? $hours . " hours " : "";
        $minutes = (intval($time_seconds) / 60) % 60;
        $format .= $minutes ? $minutes . " minutes " : "";
        $seconds = intval($time_seconds) % 60;
        $format .= $seconds ? $seconds . " seconds " : "";
        return $format;
    }

    public function findDateDiffInMinutes($seconds)
    {
        $interval = abs($seconds);
        $minutes = round($interval / 60);
        return $minutes . " minutes";
    }

    public function logoUrlsDynamic($array_arg)
    {
        $data = array();
        if (isset($array_arg['name_logo']) && $array_arg['name_logo']) {
            $company_logo = site_url() . "assets/image_used/logo_name.png";
            $company_logo_session = $this->session->userdata("company_data")['company_logo'];
            if ($company_logo_session):
                $company_logo_url = IMAGES_UPLOAD_DISPLAY_PATH . "company_logos/" . $company_logo_session;
                if (file_exists($company_logo_url)):
                    $company_logo = site_url() . $company_logo_url;
                endif;
            endif;
            $data['name_logo'] = $company_logo;
        }
        if ($array_arg['login_logo'] && isset($array_arg['login_logo']) && $array_arg['login_logo']) {
            $login_logo = getPageLogo();
            $serverhost = $_SERVER['HTTP_HOST'];
            if (strpos($serverhost, 'stl') !== false):
                $login_logo = site_url() . "assets/image_used/company_logos/stl_logo.png";
            endif;
            $data['login_logo'] = $login_logo;
        }
        return $data;
    }
    /*Nilesh Work */
    // 27/10/2021
    public function getCompanyList()
    {
        $this->db->select("jb.*");
        $this->db->from("tbl_company_jobs as jb");
        $this->db->join("tbl_company_job_type as jt", "jt.id = jb.job_id");
        $this->db->where("jb.job_status", "1");
        $this->db->where("jt.job_status", "1");
        $this->db->group_by("jb.company_id");
        $res = $this->db->get();
        if ($res->num_rows() > 0) {
            return $res->result();
        } else {
            return false;
        }
    }
    public function getJobListComapnyWise($company_id = 0)
    {
        $this->db->select("jb.*");
        $this->db->from("tbl_company_jobs as jb");
        $this->db->join("tbl_company_job_type as jt", "jt.id = jb.job_id");
        $this->db->where("jb.job_status", "1");
        $this->db->where("jt.job_status", "1");
        $this->db->where("jb.company_id", $company_id);
        $res = $this->db->get();
        if ($res->num_rows() > 0) {
            return $res->result();
        } else {
            return false;
        }
    }
    public function getIOTReportList($module_id = 0, $report_type = "audit", $notIn = array())
    {

        $this->db->select("lb.id,lb.report_id,lb.module_id,lb.report_name,st.report_name as static_name,st.report_url,st.report_version");
        $this->db->from("tbl_iot_report_label as lb");
        $this->db->join("tbl_iot_report_list as st", "st.id = lb.report_id");
        if (!empty($notIn)) {
            $this->db->where_not_in('st.id', $notIn);
        }
        $this->db->where("lb.module_id", $module_id);
        if ($report_type != 'things_connect_performance') {
            $this->db->where("lb.report_type", $report_type);
            $this->db->where("st.module_type", $report_type);
        }
        $this->db->where("st.report_status", "1");
        $this->db->where("lb.report_status", "1");
        $this->db->where("lb.deleted_at", "0000-00-00 00:00:00");
        $this->db->order_by("lb.id", "asc");
        $res = $this->db->get();
        // echo $this->db->last_query();
        if ($res->num_rows() > 0) {
            return $res->result();
        } else {
            return false;
        }
    }
    public function getIOTReportListNew($module_id = 0, $report_type = "audit", $notIn = array())
    {

        $this->db->select("lb.id,lb.module_id,lb.report_name,lb.user_ids,st.report_name as static_name,st.report_url,st.report_type,st.report_version");
        $this->db->from("tbl_iot_report_label as lb");
        $this->db->join("tbl_iot_report_list as st", "st.id = lb.report_id");
        if (!empty($notIn)) {
            $this->db->where_in('st.id', $notIn);
        }
        $this->db->where("lb.module_id", $module_id);
        $this->db->where("lb.report_type", $report_type);
        $this->db->where("st.module_type", $report_type);
        $this->db->where("st.report_status", "1");
        $this->db->where("lb.report_status", "1");
        $this->db->where("lb.deleted_at", "0000-00-00 00:00:00");
        $this->db->order_by("id", "desc");
        $res = $this->db->get();
        // echo $this->db->last_query();
        if ($res->num_rows() > 0) {
            return $res->result();
        } else {
            return false;
        }
    }
    /*End Nilesh Work*/

    function sendWhatsupMessage($postfields, $otherparam = null)
    {
        $apiKey = "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpZCI6IjYxODBkZTUyMzI2NGNhMGU1ZGFhZTczNCIsIm5hbWUiOiJERk9TIiwiYXBwTmFtZSI6Ik5SVkRlc2lnbnhQdnRMdGQiLCJjbGllbnRJZCI6IjYxODBkZTRkMzI2NGNhMGU1ZGFhZTczMyIsImFjdGl2ZVBsYW4iOiJMSVRFIiwiaWF0IjoxNjM1OTEzNzA3fQ.f4u7HmbMJZn2s_DblMaJn-AI5NY8hdMV4joEtocfxlI";

        $postfields['apiKey'] = $apiKey;

        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => "https://backend.aisensy.com/campaign/t1/api",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => json_encode($postfields),
            CURLOPT_HTTPHEADER => array(
                "Content-Type: application/json"
            ),
        ));

        $response = curl_exec($curl);

        curl_close($curl);

        return $response;
    }

    public function infraLabels($arg)
    {

        $label_result = $this->DynamicLabelingModel->getDynamicLabelCompany(array("company_id" => $arg['company_id'], "label_type" => $arg['label_type']));
        $infra_object = array();
        foreach ($label_result as $value) {
            $infra_object[$value->default_label] = $value->dynamic_label;
        }
        return (object) $infra_object;
    }

    public function getDirectoryImages($path)
    {
        $directory_images = array_diff(scandir($path), array('.', '..'));
        $filetype = '*.{jpg,jpeg,png,gif}*';
        $directory_images = glob($path . $filetype, GLOB_BRACE);
        if (!$directory_images) {
            return array();
        }
        $image_data = array();
        foreach ($directory_images as $img):
            $img_ex = explode('.', $img);
            $image = base64_encode(file_get_contents($img));
            $img_final = 'data:image/' . $img_ex[1] . ';base64,' . $image;
            $img_ar = (object) array("image_name" => $img, "image_url" => $img_final);
            $image_data[] = $img_ar;
        endforeach;
        return $image_data;
    }
    function base64_to_jpeg($base64_string, $output_file)
    {
        $ifp = fopen($output_file, 'wb');
        $data = explode(',', $base64_string);
        fwrite($ifp, base64_decode($data[1]));
        fclose($ifp);
        return $output_file;
    }


    public function updateForMainFieldsData($table, $id_field_name, $id, $data1)
    {
        $data = array();
        $exclude_fields = array("flowdata", "trigger_condition", "form_unique_number");
        foreach ($data1 as $key => $value):
            if ($key == "csrf_token") {
                continue;
            }
            if (!in_array($key, $exclude_fields)):
                $value = trim($value);
            endif;
            $data[$key] = $value;
        endforeach;

        $tablename = 'table_' . $table;
        $this->db->where($id_field_name, $id);
        $this->db->update($this->$tablename, $data);
        return true;
    }



    public function insertForMainFieldsData($table, $data1)
    {
        //remove html js tags
        $data = array();
        $exclude_fields = array("flowdata", "trigger_condition", "form_unique_number");
        foreach ($data1 as $key => $value):
            if ($key == "csrf_token") {
                continue;
            }
            if (!in_array($key, $exclude_fields) && $value):
                $value = trim($value);
            endif;
            $data[$key] = $value;
        endforeach;

        $tablename = 'table_' . $table;
        $this->db->set($data);
        $this->db->insert($this->$tablename, $data);
        return $this->db->insert_id();
    }
    /*  To check validity of upload file
     *   created By: Vipin
     *   created At: 19june2023
     */
    public function uploadFileExtensionValidity($fileName, $fileType)
    {
        //excel,csv,ppt,word,txt,
        $arr_val['image'] = array("png", "jpg", "jpeg","webp");
        // $arr_val['pdf'] = array("pdf");
        $arr_val['pdf'] = array("pdf", "PDF");
        $arr_val['excel'] = array("xlsx", "xls","XLSX","XLS"); //@mitesh@27012026#question_excel
        $arr_val['video'] = array("mp4", "webm", "ogg", "mov", "wmv", "avi", "flv", "f4v");
        $arr_val['all'] = array("pdf", "png", "jpg", "jpeg", "mp4", "webm", "ogg", "mov", "wmv", "avi", "flv", "f4v","PNG","webp");
        $file_extension = pathinfo($fileName, PATHINFO_EXTENSION);

        //@kiran@03032026#newvapt2026 - Block multiple dots (double extension attack) // 1️⃣ Block double extension
        $dangerousExtensions = ['php','php3','php4','php5','phtml','exe','js','sh','bat'];
        $nameParts = explode('.', strtolower($fileName));
        if (count($nameParts) > 2) {
            foreach ($nameParts as $part) {
                if (in_array($part, $dangerousExtensions, true)) {
                    echo "Invalid file extension: .$file_extension for type $fileType";
                    die();
                    return false;
                }
            }
        }

        if (in_array(strtolower($file_extension), $arr_val[$fileType])) {
            return true;
        } else {
            // print_r($file_extension);
            echo "Invalid file extension: .$file_extension for type $fileType";
            die();
            return false;
        }
    }



    /*public function checkChecksheetwiseMqttSettingExists($checksheet_id)
    {
        $this->db->select("id")
                 ->where("checksheet_id",$fvf_main_form_id)
        $res = $this->db->get("form_via_form_main_forms_mqtt_setting");
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return array();
        }
    }*/

    //@kiran@02082023 - Twilio send message
    function send_text_message($to, $message)
    {
        $accountSid = 'AC2dcd61cafa9c6f2fcc1ef41b9fcffb4f';
        $authToken = 'ddf11affc72b0eded495faf2ef0c458b';
        $twilioNumber = '+12185629790';

        $url = 'https://api.twilio.com/2010-04-01/Accounts/' . $accountSid . '/Messages.json';
        $data = array(
            'To' => $to,
            'From' => $twilioNumber,
            'Body' => $message,
        );

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_USERPWD, $accountSid . ':' . $authToken);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));

        $response = curl_exec($ch);
        curl_close($ch);

        $json_response = json_decode($response, true);
        return isset($json_response['sid']);
    }
    function send_text_message_countryapi($to, $message = null)
    {

        $authKey = "D8CwoF3GokkQ7QRfkySF";
        $authToken = "hoPh2rqbUy1ovjMBNJlYJiNMItOYwgT1fhvrNWFJ";
        $authorization = base64_encode($authKey . ":" . $authToken);

        // SMS Country API URL
        $apiUrl = "https://restapi.smscountry.com/v0.1/Accounts/{$authKey}/SMSes/";

        // Recipient's mobile number (with country code, e.g., +1 for the United States)
        $mobileNumber = $to;

        // Sender ID (if supported)
        $senderId = 'NRVDEX';
        $message = "Hello, Safety Challan has been generated on your name for the non-compliance observed.Please follow the compliance & use proper PPE's while working. Thanks. DFOS Powered by DesignX.";
        // Create an associative array with your API parameters
        $params = array(
            'Number' => $mobileNumber,
            'Text' => $message,
            'SenderId' => $senderId,
            'tool' => 'API',
            'DRNotifyHttpMethod' => 'post'
        );

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $apiUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
        curl_setopt($ch, CURLOPT_HEADER, FALSE);
        curl_setopt($ch, CURLOPT_POST, TRUE);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($params));
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            "Content-Type: application/json",
            'Authorization:Basic ' . $authorization,
        ));

        $response = curl_exec($ch);
        curl_close($ch);

        $json_response = json_decode($response, true);
        return isset($json_response['ApiId']);
    }
    function validateAndFormatPhoneNumber($number)
    {
        // Remove any non-numeric characters from the number
        $number = preg_replace('/[^0-9]/', '', $number);
        // If the number does not start with '+91', append '+91' to it
        if (substr($number, 0, 3) !== '91') {
            $number = '91' . $number;
        }
        // Check if the number is a valid Indian mobile number with 10 digits
        if (preg_match('/^91[0-9]{10}$/', $number)) {
            return '+' . $number;
        } else {
            // Invalid number, return false or handle the error as needed
            return false;
        }
    }

    /*
    //@kiran@21112023 
    //Returns dynamic label name based on slug key
    */
    public function dynamicLabelAdmin($arg)
    {
        $labelKey = $arg['labelKey'];
        $module_id = $arg['module_id'];
        $company_id = $arg['company_id'];
        $this->db->select('IFNULL(dldm.web_name, dld.label_name) as label_name')->from('new_dynamic_label dld')->join('new_dynamic_label_modulwise dldm', 'dld.id = dldm.dynamic_label_id', 'LEFT');
        $this->db->where('dld.label_slug', $labelKey);
        if ($module_id):
            $this->db->where('dldm.module_id', $module_id);
        endif;
        if ($company_id):
            $this->db->where('dldm.company_id', $company_id);
        endif;
        $query = $this->db->get();
        $columndata = $query->row();
        return $columndata->label_name ?? "";
    }

    /*
     *#vipin@20Feb2024
     *Returns dynamic label name and is_display based on slug key
     */
    public function dynamicLabelWithDisplay($arg)
    {
        $labelKey = $arg['labelKey'];
        $module_id = $arg['module_id'] ?? 0;
        $company_id = $arg['company_id'];
        $this->db->select('IFNULL(dldm.web_name, dld.label_name) as label_name,IFNULL(dldm.is_column_display, 1) as is_display,dldm.is_column_display')->from('new_dynamic_label dld');
        if ($module_id):
            $this->db->join('new_dynamic_label_modulwise dldm', '(dld.id = dldm.dynamic_label_id AND dldm.module_id = ' . $module_id . ')', 'LEFT');
            $this->db->where('dld.label_type', 2);
        else:
            $this->db->join('new_dynamic_label_modulwise dldm', '(dld.id = dldm.dynamic_label_id AND dldm.company_id = ' . $company_id . ')', 'LEFT');
            $this->db->where('dld.label_type', 1);
        endif;
        $this->db->where('dld.label_slug', $labelKey);
        // echo $this->db->last_query();die;
        $query = $this->db->get();
        $columndata = $query->row();
        return $columndata;
    }

    public function CheckExpireDate($dateToCompare)
    {  //format yyyy-mm-dd
        $today = new DateTime();
        $compareDate = new DateTime($dateToCompare);
        if ($today > $compareDate) {  //if compare date is previous date from today 
            return true;
        }
        return false;
    }

    // @Maulik @10-05-2024 Get count if nc + secondary + sub + audit approvals + nc approvals
    public function getPendingTasksCount($pend_arg)
    {
        return 0; //@kiran@27052024-code removed

        // nc main
        $formvia_taskcount_main = $this->FormViaFormTaskModel->getMainformTaskListApi($pend_arg);
        $formvia_taskcount_main = empty($formvia_taskcount_main) ? '0' : $formvia_taskcount_main;

        // nc sub
        $formvia_taskcount_sub = $this->FormViaFormTaskModel->getSubformTaskListApi($pend_arg);
        $formvia_taskcount_sub = empty($formvia_taskcount_sub) ? '0' : $formvia_taskcount_sub;

        // secondary
        $formvia_taskcount_secondary = $this->FormViaFormTaskModel->getSecondaryTaskListAPI($pend_arg);
        $formvia_taskcount_secondary = empty($formvia_taskcount_secondary) ? '0' : $formvia_taskcount_secondary;

        // sub
        $formvia_taskcount_subTask = $this->FormViaFormTaskModel->getSubTaskListApi($pend_arg);
        $formvia_taskcount_subTask = empty($formvia_taskcount_subTask) ? '0' : $formvia_taskcount_subTask;

        //audit approval
        $formvia_taskcount_approval_audit = $this->FormViaFormTaskModel->auditsTaskApprovalList($pend_arg);
        $formvia_taskcount_approval_audit = empty($formvia_taskcount_approval_audit) ? '0' : $formvia_taskcount_approval_audit;

        // nc approval
        $formvia_taskcount_ncApprovals = $this->FormViaFormTaskModel->ncAuditApprovalList($pend_arg);
        $formvia_taskcount_ncApprovals = empty($formvia_taskcount_ncApprovals) ? '0' : $formvia_taskcount_ncApprovals;

        $totalCount = $formvia_taskcount_main + $formvia_taskcount_sub + $formvia_taskcount_secondary + $formvia_taskcount_subTask + $formvia_taskcount_approval_audit + $formvia_taskcount_ncApprovals;
        // $totalCount = $formvia_taskcount_main .' '.
        // $formvia_taskcount_sub .' '.
        // $formvia_taskcount_secondary .' '. 
        // $formvia_taskcount_subTask .' '.
        // $formvia_taskcount_approval_audit .' '. 
        // $formvia_taskcount_ncApprovals;
        return $totalCount;
    }

    public function getDynamicLabel($user_id, $module_id)
    {
        $labelApi = site_url() . "api/v3/common/dynamiclabel/label-list?user_id=" . $user_id . "&module_id=" . $module_id . "&is_web=1"; //."&is_flag=1"
        $labelData = $this->callAPI("GET", $labelApi, "", "");
        if (empty($labelData)) {
            $labelData = (object) array(
                "approval_date_details" => "Approval Date",
                "approved_by_details" => "Approved By",
                "approval_remark_details" => "Approval Remark",
                "approval_status_details" => "Approval Status",
                "audit_qr_details" => "Audit QR",
                "audit_date_details" => "Audit Date",
                "submitted_by_details" => "Submitted By",
                "submission_duration_details" => "Submission Duration",
                "app_question" => "Question",
                "app_answer" => "Answer",
                "main_form_answer" => "Main Form Answer"
            );
        } elseif (is_object($labelData) && empty($labelData->main_form_answer) && $module_id) {
            $mainFormAnswerLabel = $this->dynamicLabelWithDisplay([
                'labelKey' => 'main_form_answer',
                'module_id' => $module_id,
                'company_id' => $this->session->userdata('company_data')['company_id'] ?? 0
            ]);
            $labelData->main_form_answer = !empty($mainFormAnswerLabel->label_name) ? $mainFormAnswerLabel->label_name : 'Main Form Answer';
        }
        return $labelData;
    }

    //@mitesh@15112024 For Sidebar_new.php
    public function multipleDynamicLabelWithDisplay($arg)
    {
        $labelKey = $arg['labelKey'];
        $module_id = $arg['module_id'] ?? 0;
        $company_id = $arg['company_id'];

        //@mitesh@18112024#QueryCaching - Implementing cache for common quiries
        // Generate a unique cache key
        $cache_key = $this->getLabelCacheKey($module_id, $company_id);
        // Check if the result is cached
        $cached_data = $this->getCache($cache_key);

        if ($cached_data) {
            // Return the cached result
            return $cached_data;
        }

        $this->db->select('IFNULL(dldm.web_name, dld.label_name) as label_name,IFNULL(dldm.is_column_display, 1) as is_display,dld.label_slug')->from('new_dynamic_label dld');
        if ($module_id):
            $this->db->join('new_dynamic_label_modulwise dldm', '(dld.id = dldm.dynamic_label_id AND dldm.module_id = ' . $module_id . ')', 'LEFT');
            $this->db->where('dld.label_type', 2);
        else:
            $this->db->join('new_dynamic_label_modulwise dldm', '(dld.id = dldm.dynamic_label_id AND dldm.company_id = ' . $company_id . ')', 'LEFT');
            $this->db->where('dld.label_type', 1);
        endif;
        $this->db->where_in('dld.label_slug', $labelKey);
        // echo $this->db->last_query();die;
        $query = $this->db->get();
        $result = $query->result();

        $output = [];

        foreach ($result as $row) {
            $output[$row->label_slug] = $row->label_name;
        }

        //setcache //@mitesh@18112024#QueryCaching
        $this->setCache($cache_key, $output);

        return $output;
    }

    //@mitesh@18112024#QueryCaching
    public function setCache($cache_key, $cache_data, $time = 86400) //(e.g., cache for 1 day)
    {
        $this->load->driver('cache');
        if ($this->cache->file) {
            // Cache the result for future use (e.g., cache for 1 hour)
            $this->cache->file->save($cache_key, $cache_data, $time);
        }
    }

    //@mitesh@18112024#QueryCaching
    public function getCache($cache_key)
    {
        $this->load->driver('cache');
        if ($this->cache->file) {
            return $this->cache->file->get($cache_key);
        }
    }

    //@mitesh@18112024#QueryCaching
    public function deleteCache($cache_key)
    {
        $this->load->driver('cache');
        if ($this->cache->file) {
            $this->cache->file->delete($cache_key);
        }
    }

    //@mitesh@18112024#QueryCaching - Get label cache key. Unique function so easily managed in case of name change
    public function getLabelCacheKey($module_id, $company_id)
    {
        $module_id = $module_id ? $module_id : "0";
        return 'labels_' . md5($module_id . "_" . $company_id);
    }

    //@mitesh@18112024#QueryCaching - Delete the cache on Update of labels
    public function deleteLabelCache($module_id, $company_id)
    {
        $module_id = $module_id ? $module_id : "0";
        $cache_key = $this->getLabelCacheKey($module_id, $company_id);
        $this->deleteCache($cache_key);
    }


    public function update_data($table, $where_conditions, $data1)
    {
        // Remove HTML and JS tags
        $data = array();
        $exclude_fields = array("flowdata", "trigger_condition", "form_unique_number");
        foreach ($data1 as $key => $value) {
            if ($key == "csrf_token") {
                continue;
            }
            if (!in_array($key, $exclude_fields)) {
                if ($value !== NULL) {
                    $value = trim(strip_tags($value));
                }
            }
            $data[$key] = $value;
        }

        $tablename =  $table;
        $this->db->where($where_conditions);
        $this->db->update($tablename, $data);
        return true;
    }

    public function getAirflowUrl($type = null)
    {
        $slugName = ($type == "qa" ? 'airflow_qa_url' : 'airflow_prod_url');
        $this->db->select("value");
        $this->db->from('dfos_credentials');
        $this->db->where('slug',$slugName);
        $this->db->where('cred_type','airflow');
        $data = $this->db->get();
        $data = $data->row();
        return $data->value;
    }

    public function processJob($jobId)
    {        
        // PHP CLI path
        $phpPath = trim(shell_exec('which php'));

        $currentWorkingDirectory = getcwd();
        // Path to your CI index.php
        $indexPath = $currentWorkingDirectory.'/index.php';

        // Worker command with specific jobId
        $command = "$phpPath $indexPath Worker run $jobId";

        // Execute in background (non-blocking)
        if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
            // Windows
            // PHP CLI path
            $phpPath = trim(shell_exec('where php'));
            $indexPath = realpath(FCPATH . 'index.php');
            $command = "\"{$phpPath}\" \"{$indexPath}\" Worker run {$jobId}";
            exec($command);
        } else {
            // Linux / Unix
            exec("$command > /dev/null 2>&1 &");
        }

        log_message('info',"Job ID {$jobId} triggered successfully!\nCommand = ".$command);
    }

    //@mitesh@09122025#ProcessQueueForFvfCombined
    public function addQueueForFvfCombined($auditId,$call_from = '')
    {
        if(isWorkspaceUrl())
        {
            //@mitesh@19112025#ProcessJob
            
            //For TESTING sending 20 emails
            // $insertJob = [
            //     'job_type' => 'send_email',
            //     'payload'  => json_encode([
            //         'email'=>'mitesh.panchal@dfos.ai',
            //         'subject'=>'Dynamic Queue Testing '.date("Y-m-d H:i:s"),
            //         'message'=>'Testing from Mitesh Panchal',
            //     ]),
            // ];

            $insertJob = [
                'job_type' => 'manage_fvf_combined',
                'created_at' => date('Y-m-d H:i:s'),
                'payload'  => json_encode([
                    'call_from'=>$call_from,
                    'audit_id'=>$auditId,
                    'api_url'=>site_url() . "api/v3/queue-job-worker/".$auditId //passing api url to be call as there is issue in creating dynamic api url in cli 
                ]),
            ];

            //Insert the Job
            $this->db->insert('jobs', $insertJob);
            $jobId = $this->db->insert_id();
            
            //Process the Job
            if(!isPhpFpmRequest()) //It will process the job in cli if it is not a php fpm request
            {
                $this->Sitefunction->processJob($jobId);
            }
            //end@mitesh@19112025
        }
    }

    public function addQueueForDeleteCompany($id,$field)
    {
        if(isWorkspaceUrl())
        {
            // $fvfCombinedTable = "fvf_combined_product";
            $fvfCombinedTable = "fvf_combined";
            $this->db->where($field, $id)->update($fvfCombinedTable, [
                'deleted_at' => date("Y-m-d H:i:s"),
            ]);
        }
    }

    public function getAuditId($answerId)
    {
        $where = ['fvf_main_ans_id'=>$answerId];
        $auditId = $this->Sitefunction->fetchDataSingleRow('form_via_form_main_audit_answers',$where,'fvf_main_audit_id');

        if($auditId)
        {
            return $auditId->fvf_main_audit_id;
        }
        return false;
    }

    public function getAuditIdFromLinkedAuditId($id)
    {
        $where = ['linked_mainaudit_id'=>$id];
        $auditId = $this->Sitefunction->fetchDataSingleRow('form_via_form_main_audit_answers',$where,'fvf_main_audit_id');

        if($auditId)
        {
            return $auditId->fvf_main_audit_id;
        }
        return false;
    }

    //@mitesh@22012026#ScheduleJobWorker
    public function addQueueForFvfScheduleCombined($fvfScheduleId,$call_from = '')
    {
        if(isWorkspaceUrl())
        {
            $insertJob = [
                'job_type' => 'manage_fvf_schedule_combined',
                'created_at' => date('Y-m-d H:i:s'),
                'payload'  => json_encode([
                    'call_from'=>$call_from,
                    'schedule_id'=>$fvfScheduleId,
                    'api_url'=>site_url() . "api/v3/schedule-job-worker/".$fvfScheduleId //passing api url to be call as there is issue in creating dynamic api url in cli 
                ]),
            ];

            //Insert the Job
            $this->db->insert('jobs', $insertJob);
            $jobId = $this->db->insert_id();
            
            //Process the Job
            $this->Sitefunction->processJob($jobId);
        }
    }

    //@mitesh@22012026#ScheduleJobWorker
    public function addQueueForDeleteSchedule($id,$field)
    {
        $fvfScheduleCombinedTable = "fvf_schedule_combined";
        $this->db->where($field, $id)->delete($fvfScheduleCombinedTable);
    }

    public function getScheduleIdFromAuditId($auditId)
    {
        $where = ['audit_id'=>$auditId];
        $scheduleId = $this->Sitefunction->fetchDataSingleRow('form_via_form_schedule_intervals',$where,'fvf_schedule_id');

        if($scheduleId)
        {
            return $scheduleId->fvf_schedule_id;
        }
        return false;
    }

    public function getScheduleIdFromIntervalId($intervalId)
    {
        $where = ['id'=>$intervalId];
        $scheduleId = $this->Sitefunction->fetchDataSingleRow('form_via_form_schedule_intervals',$where,'fvf_schedule_id');

        if($scheduleId)
        {
            return $scheduleId->fvf_schedule_id;
        }
        return false;
    }

    //@kiran@11022026#tableviewuisession - Store one parameter in session to check if user is coming from card view or table view
    function handleViewTypeTableUISession($session_key, $default_switch_value = 'card_view') {
        $CI =& get_instance();
        
        $is_uiSwitch = $CI->input->get("is_uiSwitch");
        $current_view_type = $CI->session->userdata($session_key);

        // If already in table view, redirect
        if ($current_view_type && $current_view_type == 'table_view' && $default_switch_value == 'card_view' && !$is_uiSwitch) {
            $table_view_url = "";
            if($session_key == 'secondary_form_view_type'){
                $table_view_url = "admin/web/formviaform/tasktome/secondary-form-list-table-view";
            }
            if($session_key == 'nc_audit_view_type'){
                $table_view_url = "admin/web/formviaform/tasktome/nc-audit-list-table-view";
            }
            if($session_key == 'audit_approval_view_type'){
                $table_view_url = "admin/web/formviaform/tasktome/approval/audit-list-table-view";
            }
            if($session_key == 'activity_view_type'){
                $table_view_url = "admin/web/formviaform/main/auditedforms-table-view";
            }
            redirect(site_url($table_view_url));
            exit;
        }

        // If UI switch triggered, update session
        if ($is_uiSwitch) {
            $CI->session->set_userdata([
                $session_key => $default_switch_value
            ]);
        }
    }
    //end@kiran@11022026#tableviewuisession

    //@bhavesh-26022026#user_password_history
    //@kiran@22082026#passwordHashMigration - $data['password'] is now plaintext, compared via password_verify against stored hashes (bcrypt hashes are salted, never string-equal for the same plaintext); $data['oldPassword'] is already a hash (users.password), inserted as-is
    public function verifyPasswordHistory($data)
    {
        $user = $this->db->get_where('users', ['user_id' => $data['user_id']])->row();
        $password = $data['password'];

        //Verifying against password history
        $this->db->select('*');
        $this->db->from('user_password_history');
        $this->db->where('user_id', $data['user_id']);
        $this->db->order_by('id', 'desc');
        $this->db->limit(5);
        $query = $this->db->get();
        $history = $query->result();

        if(!empty($history))
        {
            foreach($history as $key => $value)
            {
                if($this->verifyPassword($password, $value->password))
                {
                    return false;
                }
            }
        } else {
            // If already user register than store thas previous password in history
            $insertData = [
                'user_id' => $data['user_id'],
                'password' => $data['oldPassword'],
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ];
            $this->db->insert('user_password_history', $insertData);
        }

        //Store current password into password history table
        $insertData = [
            'user_id' => $data['user_id'],
            'password' => $this->hashPassword($password),
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ];
        $this->db->insert('user_password_history', $insertData);

        //Keep only last 5 password history
        $this->db->select('*');
        $this->db->from('user_password_history');
        $this->db->where('user_id', $data['user_id']);
        $this->db->order_by('id', 'desc');
        //$this->db->limit(5);
        $query = $this->db->get();
        $history = $query->result();

        if(!empty($history))
        {
            foreach($history as $key => $value)
            {
                if($key >= 5)
                {
                    $this->db->where('id', $value->id)->delete('user_password_history');
                }
            }
        }

        return true;
    }
    //@bhavesh-26022026#user_password_history

    // @Nilesh@02042026##static secrete api key
    function getSecretApiKey(){
        return "N1D2PK1aJ25QBsTqk7kmEFREyUzhkuPgC48cbwO";
    }

    //@mitesh@10042026#preview-all-sections
    function get_total_sections($fvf_main_form_id)
    {
        $this->db->select('COUNT(fvf_section_id) as total_sections');
        $this->db->from('form_via_form_main_fields');
        $this->db->where('fvf_main_form_id', $fvf_main_form_id);
        $this->db->where('deleted_at', '0000-00-00 00:00:00');
        $this->db->group_by('fvf_section_id');
        $query = $this->db->get();
        $result = $query->result();
        return count($result);
    }

    //@mitesh@10042026#preview-all-sections
    function get_total_audited_sections($fvf_main_audit_id)
    {
        $this->db->select('COUNT(fvf_section_id) as total_audited_sections');
        $this->db->from('form_via_form_main_audit_answers');
        $this->db->where('fvf_main_audit_id', $fvf_main_audit_id);
        $this->db->where('is_draft_answer', 0);
        $this->db->where('deleted_at', '0000-00-00 00:00:00');
        $this->db->group_by('fvf_section_id');
        $query = $this->db->get();
        $result = $query->result();
        return count($result);
    }

    // @Nilesh@24092026#getLicenseKey build a unique 20 character license key from module id
    public function getLicenseKey($module_id)
    {
        $moduleId = trim((string) $module_id);
        if ($moduleId === '' || ctype_digit($moduleId) !== true) {
            return '';
        }
        $idBytes = pack('J', (int) $moduleId);
       
        $checksum = pack('n', crc32($idBytes) & 0xFFFF);
      
        $licenseKey = strtoupper(bin2hex($this->applyLicenseKeyMask($idBytes . $checksum)));
        return implode('-', str_split($licenseKey, 4));
    }
    // @Nilesh@24092026#decryptLicenseKey return the original module id from a license key
    public function decryptLicenseKey($licenseKey)
    {
        $licenseKey = strtoupper(str_replace('-', '', trim((string) $licenseKey)));
        if (strlen($licenseKey) !== 20 || ctype_xdigit($licenseKey) !== true) {
            return '';
        }
        $bytes = $this->applyLicenseKeyMask(hex2bin($licenseKey));
        if (strlen($bytes) !== 10) {
            return '';
        }
        $idBytes = substr($bytes, 0, 8);
        $checksum = substr($bytes, 8, 2);
        if ($checksum !== pack('n', crc32($idBytes) & 0xFFFF)) {
            return '';
        }
        $unpacked = unpack('Jid', $idBytes);
        if (!isset($unpacked['id'])) {
            return '';
        }
        return (string) $unpacked['id'];
    }
    
    // @Nilesh@24092026#applyLicenseKeyMask mask and unmask license key bytes
    private function applyLicenseKeyMask($bytes)
    {
        $mask = 'DFOSLICKEY2026';
        $length = strlen($bytes);
        $masked = '';
        for ($i = 0; $i < $length; $i++) {
            $masked .= chr(ord($bytes[$i]) ^ ord($mask[$i % strlen($mask)]));
        }
        return $masked;
    }
    // end @Nilesh@24092026#license-key
}
