<?php

defined('BASEPATH') or exit('No direct script access allowed');

$route['default_controller'] = 'welcome';

$route['404_override'] = '';

$route['translate_uri_dashes'] = FALSE;

$route['vendorlogin/(:any)']      = 'admin/user/UserController/vendorlogin/$1';
$route['admin/vendorloginAction'] = 'admin/user/UserController/VendorloginAction';
$route['admin/vendor_mom_report'] = 'admin/MomController/VendorMomreport';


/* 
** //@mitesh@27092024 - Old Login Screen
*
$route['login'] = 'admin/user/LoginController/login';
$route['logout'] = 'admin/user/LoginController/logout';
$route['admin'] = 'admin/user/LoginController/login';
$route['admin/loginAction'] = 'admin/user/LoginController/loginAction';
$route['admin/forgetPassword'] = 'admin/user/LoginController/forgetPassword';
$route['user/resetpassword'] = 'admin/user/LoginController/resetpassword';
$route['admin/resetpassword_action'] = 'admin/user/LoginController/resetpassword_action';
//Signup
$route['user/signup'] = 'admin/user/LoginController/registerUser';
$route['admin/user/register'] = 'admin/user/LoginController/registerUserStore';

*/

/* 
** @mitesh@27092024 - New Login Screen
*/
$route['login'] = 'admin/login/UserLoginController/login';
$route['logout'] = 'admin/login/UserLoginController/logout';
$route['admin'] = 'admin/login/UserLoginController/login';
$route['admin/loginAction'] = 'admin/login/UserLoginController/loginAction';
$route['forgot-password'] = 'admin/login/UserLoginController/forgotPassword';
$route['admin/forgetPassword'] = 'admin/login/UserLoginController/forgetPassword';
//Signup - existing routes (UserLoginController)
// $route['user/signup'] = 'admin/login/UserLoginController/registerUser';
// $route['admin/user/register'] = 'admin/login/UserLoginController/registerUserStore';
//@kiran@24072026#mobileOtpLogin - Web signup via SignUpWebController -> api/v1/signup
$route['user/signup'] = 'admin/login/SignUpWebController/index';
$route['admin/user/register'] = 'admin/login/SignUpWebController/store';

$route['user/resetpassword'] = 'admin/login/UserLoginController/resetpassword';
$route['admin/resetpassword_action'] = 'admin/login/UserLoginController/resetpassword_action';

/* 
** End of Routes for New Login Screen @mitesh@27092024 
*/

$route['admin/users'] = 'admin/user/UserController/userList';
$route['admin/user/add'] = 'admin/user/UserController/userAdd';
$route['admin/user/insert'] = 'admin/user/UserController/userInsert';
$route['admin/subuser/user/insert'] = 'admin/user/UserController/userInsertFromTemporary';
$route['admin/user/delete/(:any)'] = 'admin/user/UserController/userDelete/$1';
$route['admin/user/csv_upload'] = 'admin/user/UserController/userCSVupload';
$route['admin/user/insert/csv'] = 'admin/user/UserController/userInsertCSV';
$route['admin/user/mapping/csv'] = 'admin/user/UserController/userMappingUpdateCSV';
$route['admin/user/profile'] = 'admin/user/UserController/profile_edit';
$route['admin/user/inactive-account/(:any)'] = 'admin/user/UserController/inactiveAccount/$1';

//$route['admin/user/profile/store'] = 'admin/user/UserController/profile_store';
$route['admin/user/profile/store'] = 'admin/user/UserNewController/profile_store';//@kiran@24022026newvapt2026

$route['admin/user/profile/removeImage'] = 'admin/user/UserController/remove_image';
$route['admin/user/mapuser/store'] = 'admin/user/UserController/mapuserStore';

$route['admin/camera/list'] = 'admin/alarms/camera/CameraController/CameraList';
$route['admin/camera/store'] = 'admin/alarms/camera/CameraController/CameraStore';
//testing code
$route['admin/dashboard'] = 'admin/DashboardController/dashboardModuleNewDesign'; //'admin/DashboardController/dashboardModule';
$route['admin/dashboard/audit'] = 'admin/DashboardController/dashboard_new_design';
$route['admin/audit/dashboard'] = 'admin/DashboardController/dashboardOption';
$route['admin/dashboard/iot/audit'] = 'admin/DashboardController/dashboard_iot_new_design';
$route['admin/dashboard/tags'] = 'admin/DashboardTagsController/dashboardtags';
#$route['admin/dashboard/mom'] = 'admin/mom/webaudit/DashboardMomController/dashboardMom';
$route['admin/dashboard/material_management'] = 'admin/material/DashboardMaterialController/dashboardMaterial';
$route['admin/dashboard/man_power_management'] = 'admin/manpower/DashboardMpmController/dashboardMpm';
$route['admin/dashboard/training_videos'] = 'admin/DashboardTrainingVideoController/dashboardTraningVideo';
$route['admin/dashboard/assets_management'] = 'admin/DashboardAssetsManagementController/dashboardAssetsManagement';
$route['admin/dashboard/computer_vision'] = 'admin/DashboardComputerVisionController/computervisionDashboard';
$route['admin/dashboard/form_via_form'] = 'admin/form_via_form/DashboardFormViaFormController/dashboardFormviaform';
$route['admin/form_via_form/pm/dashboard'] = 'admin/form_via_form/DashboardFormViaFormController/pmDashobardFormviaform';
$route['admin/form_via_form/pm/machine/dashboard'] = 'admin/form_via_form/DashboardFormViaFormController/machineDashobardFormviaform';
$route['admin/formviaform/pm/dashboard'] = 'admin/OpenUrlController/pm_dashboard';
$route['admin/dashboard/module_add'] = 'admin/DashboardController/dashboardModuleAdd';
$route['admin/dashboard/material/report'] = 'admin/material/DashboardMaterialController/dashboardMaterialReport';
// dashboard routes updated on 21/11/2022
# $route['admin/dashboard/things_connect'] = 'admin/computervision/ThingsConnectController/dashboardThingsConnect';
// 04/11/2022
$route['admin/things_connect/dashboard'] = 'admin/computervision/ThingsConnectController/defaultDashboard';
$route['admin/dashboard/things_connect'] = 'admin/computervision/ThingsConnectController/performanceDashboardNew';
$route['admin/things_connect/tax/performance/dashboard'] = 'admin/computervision/ThingsConnectController/texPerformanceDashboard';
# $route['admin/dashboard/things_connect/shop/dashboard'] = 'admin/computervision/ThingsConnectController/shopDashboardNew';
/*@Nilesh 19/10/2023*/
$route['admin/dashboard/things_connect/shop/dashboard'] = 'admin/things_connect/ThingsConnectDashboardController/performanceDashboard';
$route['admin/things_connect/textile/dashboard'] = 'admin/computervision/ThingsConnectController/newTextileDashboard';
# $route['admin/things_connect/textile/dashboard'] = 'admin/computervision/ThingsConnectController/textileDashboard';

$route['admin/things_connect/dashboard/machine/open/view'] = 'admin/OpenUrlController/machineShow';
$route['admin/things_connect/dashboard/machine/data/show'] = 'admin/OpenUrlController/machineDataShow';
$route['admin/machine/api/data/list'] = 'admin/OpenUrlController/getMachineData';

$route['admin/things_connect/shop/dashboard/view/(:any)'] = 'admin/computervision/ThingsConnectController/shopView/$1';
$route['admin/things_connect/shop/dashboard/view/new/(:any)'] = 'admin/OpenUrlController/shopViewNew/$1';
$route['admin/dashboard/things/connect/dashboard/load/(:any)'] = 'admin/computervision/ThingsConnectController/dashboardView/$1';
//hectos dahboard

//hectos dahboard
$route['admin/realtime'] = 'admin/HectosDashboardController/index';  //to load plants
$route['admin/realtime/dashboard'] = 'admin/HectosDashboardController/plant_dashboard';


$route['admin/aichart'] = 'admin/alarms/ai/AIController/alarmingCheckpointsNotoK';



$route['admin/industry/list'] = 'admin/IndustryController/industry_list';

$route['admin/industry/insert'] = 'admin/IndustryController/industry_add';

$route['admin/industry/delete/(:any)'] = 'admin/IndustryController/industryDelete/$1';



$route['admin/site/list'] = 'admin/settings/infra/infraSettings/SiteController/site_list';

$route['admin/site/insert'] = 'admin/settings/infra/infraSettings/SiteController/site_add';

$route['admin/site/delete/(:any)'] = 'admin/settings/infra/infraSettings/SiteController/siteDelete/$1';



$route['admin/location/list/(:any)'] = 'admin/settings/infra/infraSettings/LocationController/locationList/$1';

$route['admin/location/insert'] = 'admin/settings/infra/infraSettings/LocationController/locationInsert';

$route['admin/location/delete/(:any)'] = 'admin/settings/infra/infraSettings/LocationController/locationDelete/$1';

$route['admin/location/list'] = 'admin/settings/infra/infraSettings/LocationController/locationList_menu';

$route['admin/mapmachine/store'] = 'admin/settings/infra/infraSettings/LocationController/mapmachineStore';

$route['admin/location/csv/add'] = 'admin/settings/infra/infraSettings/LocationController/locationCSV';
$route['admin/location/csv/store'] = 'admin/settings/infra/infraSettings/LocationController/locationCSVStore';
$route['admin/location/csv/map/add'] = 'admin/settings/infra/infraSettings/LocationController/machineMapCSV';
$route['admin/location/csv/map/store'] = 'admin/settings/infra/infraSettings/LocationController/machineMapCSVStore';

$route['admin/location/additionalinfo/add'] = 'admin/settings/infra/infraSettings/LocationController/locationAdditionalInfoAdd';
$route['admin/location/additionalinfo/store'] = 'admin/settings/infra/infraSettings/LocationController/additionalInfoStore';



$route['admin/department/list/(:any)'] = 'admin/settings/infra/infraSettings/DepartmentController/departmentList/$1';

$route['admin/department/insert'] = 'admin/settings/infra/infraSettings/DepartmentController/departmentInsert';

$route['admin/department/delete/(:any)'] = 'admin/settings/infra/infraSettings/DepartmentController/departmentDelete/$1';

$route['admin/department/list'] = 'admin/settings/infra/infraSettings/DepartmentController/departmentList_menu';

$route['admin/department/changeStatus'] = 'admin/settings/infra/infraSettings/DepartmentController/changeStatus';

$route['admin/department/csv/store'] = 'admin/settings/infra/infraSettings/DepartmentController/departmentCSVStore';
/* Line Route */
$route['admin/line/insert'] = 'admin/settings/infra/infraSettings/LineController/lineInsert';
$route['admin/line/delete/(:any)'] = 'admin/settings/infra/infraSettings/LineController/lineDelete/$1';


$route['admin/sublocation/list/(:any)'] = 'admin/settings/infra/infraSettings/SubLocationController/subLocationList/$1';

$route['admin/sublocation/insert'] = 'admin/settings/infra/infraSettings/SubLocationController/subLocationInsert';

$route['admin/sublocation/delete/(:any)'] = 'admin/settings/infra/infraSettings/SubLocationController/subLocationDelete/$1';



$route['admin/plant/list/(:any)'] = 'admin/settings/infra/infraSettings/PlantController/plant_list/$1';

$route['admin/plant/insert'] = 'admin/settings/infra/infraSettings/PlantController/plant_add';

$route['admin/plant/delete/(:any)'] = 'admin/settings/infra/infraSettings/PlantController/plantDelete/$1';

$route['admin/plant/list'] = 'admin/settings/infra/infraSettings/PlantController/plant_list_menu';



$route['admin/notification/list'] = 'admin/settings/notification/NotificationController/notification_list';

$route['admin/notification/insert'] = 'admin/settings/notification/NotificationController/notification_add';



$route['admin/emailtemplate/list/(:any)'] = 'admin/settings/emailTemplates/EmailTemplateController/email_template_list/$1';

$route['admin/emailtemplate/edit/(:any)'] = 'admin/settings/emailTemplates/EmailTemplateController/email_template_edit/$1';



$route['admin/module/list'] = 'admin/module/ModuleController/moduleList';

$route['admin/module/insert'] = 'admin/module/ModuleController/module_add';

$route['admin/module/delete/(:any)'] = 'admin/module/ModuleController/ModuleDelete/$1';

$route['admin/module/assign/list/(:any)'] = 'admin/module/ModuleController/ModuleAssignList/$1';

$route['admin/module/select/list'] = 'admin/module/ModuleController/ModuleSelectList';

$route['admin/module/menu_sidebar'] = 'admin/module/ModuleController/menuSelectSidebar';

$route['admin/module/dashboard/selection'] = 'admin/module/ModuleController/moduleSelectDashboard';
$route['admin/module/dashboard/aggregator'] = 'admin/module/ModuleController/moduleAggregatorDashboard';
$route['admin/module/schedule/selection'] = 'admin/module/ModuleController/moduleSelectionFromSchedule';
$route['admin/module/url'] = 'admin/module/ModuleController/moduleURL';
$route['admin/module/url/store'] = 'admin/module/ModuleController/moduleURLStore';
$route['api/v1/module/dashboard/list'] = "api/v1/ModuleController/moduleDashboardList";
$route['admin/settings/group/add/(:any)'] = 'admin/module/ModuleController/addModuleGroup/$1';
$route['admin/module/custom/report/add/(:any)'] = 'admin/module/ModuleController/addCustomReport/$1';

$route['admin/weld/insight/dashobard'] = 'admin/weld_insight/WeldInsightController/dashboard';
$route['admin/module/weld/insight/graph/list/(:any)'] = 'admin/weld_insight/WeldInsightController/graph_list/$1';

$route['admin/mom/add'] = 'admin/mom/MomController/momAdd';

$route['admin/shedule/add'] = 'admin/mom/MomController/sheduleAdd';

$route['admin/mom/list'] = 'admin/mom/MomController/momList';

$route['admin/mom/insert'] = 'admin/mom/MomController/momInsert';

$route['admin/momtask/insert'] = 'admin/mom/MomController/momTaskInsert';

$route['admin/mom/view/(:any)'] = 'admin/mom/MomController/momView/$1';

$route['admin/mom/delete/(:any)'] = 'admin/mom/MomController/momDelete/$1';

$route['admin/mom/pdf/(:any)/(:any)'] = 'admin/mom/MomController/momPdf/$1/$2';

$route['admin/mom/task/byme/view/(:any)'] = 'admin/mom/MomController/momTaskByMeView/$1';

$route['admin/mom/task/byme/insert'] = 'admin/mom/MomController/momTaskByMeInsert';

$route['admin/mom/task/tome/list'] = 'admin/mom/MomController/momTaskToMeList';

$route['admin/mom/task/tome/view/(:any)'] = 'admin/mom/MomController/momTaskToMeView/$1';

$route['admin/mom/task/tome/insertview/(:any)'] = 'admin/mom/MomController/momTaskToMeAInsertView/$1';

$route['admin/mom/task/tome/vendorinsertview/(:any)'] = 'admin/mom/MomController/momTaskToMeAInsertViewVendor/$1';

$route['admin/mom/task/tome/insert'] = 'admin/mom/MomController/momTaskToMeInsert';
$route['admin/mom/vendortask/tome/insert'] = 'admin/mom/MomController/momVendorTaskToMeInsert';

$route['admin/mom/email/report/(:any)'] = 'admin/mom/MomController/sendMOMpdfEmail/$1';

$route['admin/mom/public/url/(:any)'] = 'admin/mom/MomController/sendpublicURLtootherPEmail/$1';


$route['admin/module/plantwise/list'] = 'admin/module/ModuleController/modulePlantWiseList';

$route['admin/module/plantwise/insert'] = 'admin/module/ModuleController/modulePlantWise_add';

$route['admin/module/plantwise/delete/(:any)'] = 'admin/module/ModuleController/ModulePlantWiseDelete/$1';

$route['admin/module/prefix/list'] = 'admin/module/ModuleController/modulePrefixList';
$route['admin/module/prefix/insert'] = 'admin/module/ModuleController/modulePrefix_add';


/* schedule end */



/* Module Training Videos */

$route['admin/module/training_video/list'] = 'admin/TrainingVideoController/videoList';
$route['admin/module/training_video/insert'] = 'admin/TrainingVideoController/video_add';
$route['admin/module/training_video/versionupdate'] = 'admin/TrainingVideoController/versionupdate';
$route['admin/module/training_video/delete/(:any)'] = 'admin/TrainingVideoController/videoDelete/$1';
$route['admin/training_video/report'] = 'admin/TrainingVideoController/trainingVideosReportDatabase';

$route['admin/training_video/list'] = 'admin/dash_audit/TrainingVideoController/videoList';
$route['admin/training_video/detail/(:any)'] = 'admin/dash_audit/TrainingVideoController/videoDetail/$1';

/* end */



/* Audit Draft : 24-05-2019 */



/* End */



/* Company subscribe email setting */

$route['admin/email/subscribe/list'] = 'admin/settings/SettingController/companySubscribeList';

$route['admin/email/subscribe/changeStatus'] = 'admin/settings/SettingController/changeSubscribeStatus';

/* end */





/* Device Insert */

$route['admin/device/list'] = 'admin/DeviceController/device_list';

$route['admin/device/insert'] = 'admin/DeviceController/device_add';

$route['admin/device/delete/(:any)'] = 'admin/DeviceController/deviceDelete/$1';

/* end */



/* Api Start (15-02-2019) */


$route['api/v1/forgotpassword'] = "api/v1/UserController/forgotpasswordNew"; //logout

$route['api/v1/user/editprofile'] = "api/v1/UserController/editprofile"; //logout

$route['api/v1/user/profileview'] = "api/v1/UserController/profileview"; //logout

$route['api/v1/user/changepass'] = "api/v1/UserController/changePassword"; //logout

$route['api/v1/department/list'] = "api/v1/DepartmentController/departmentList"; //location list

$route['api/v1/location/list'] = "api/v1/LocationController/locationList"; //location list

$route['api/v1/module/location/list'] = "api/v1/LocationController/locationListModuleWise"; //location list Module Wise

$route['api/v1/location/row/data'] = "api/v1/LocationController/locationRowData"; //location row table data

$route['api/v1/module/list'] = "api/v1/ModuleController/moduleList";

//vipin@27032023

$route['api/v1/user/notificationUpdate'] = "api/v1/UserController/notificationUpdate";
$route['api/v1/user/notificationStatus'] = "api/v1/UserController/notificationStatus";


/* Mom api */



$route['api/v1/mom/list'] = "api/v1/MomController/momList";

$route['api/v1/mom/view'] = "api/v1/MomController/momView";

$route['api/v1/vendormom/view'] = "api/v1/MomController/vendormomView";

$route['api/v1/mom/task/tome/list'] = "api/v1/MomController/momTaskToMeList";

$route['api/v1/mom/vendortask/tome/insert'] = "api/v1/MomController/momVendorTaskToMeInsert";

$route['api/v1/mom/task/tome/view'] = "api/v1/MomController/momTaskToMeView";

$route['api/v1/mom/task/tome/insert'] = "api/v1/MomController/momTaskToMeInsert";

$route['api/v1/mom/insert'] = "api/v1/MomController/momInsert";

$route['api/v1/mom/task/tempImageUpload'] = "api/v1/MomController/MomTaskImage";

$route['api/v1/mom/person/insert'] = "api/v1/MomController/momPersonInsert";

$route['api/v1/mom/temp_vendor/delete'] = "api/v1/MomController/momtempPersondelete";



/* end */



/* training videos */

$route['api/v1/module/training_video/list'] = "api/v1/TrainingVideoController/videoList";

$route['api/v1/module/training_video/scan'] = "api/v1/TrainingVideoController/videoScanned";

/* end */



/* device control */

$route['api/v1/device/control'] = "api/v1/DeviceController/deviceControl";

$route['api/v1/device/list'] = "api/v1/DeviceController/deviceList";

$route['api/v1/device/detail'] = "api/v1/DeviceController/deviceDetail";

/* end */





/* tags */
$route['api/v1/tags/machine/list'] = "api/v1/TagsFormController/machineList"; //
$route['api/v1/tags/tag/list'] = "api/v1/TagsTagController/tagsListApi"; //not used
$route['api/v1/tags/audit/insert'] = "api/v1/TagsAuditController/tagsTagAuditInsert"; //
$route['api/v1/tags/audit/list'] = "api/v1/TagsAuditController/tagAuditList"; //
$route['api/v1/tags/audit/view'] = "api/v1/TagsAuditController/tagAuditView"; //

$route['api/v1/tags/form/list'] = "api/v1/TagsFormController/tagsFormListApi"; //

$route['api/v1/tags/task/list'] = "api/v1/TagsTaskController/tagTaskList"; //
$route['api/v1/tags/task/view'] = "api/v1/TagsTaskController/tagTaskView"; //
$route['api/v1/tags/task/insert'] = "api/v1/TagsTaskController/tagsTagTaskInsert"; //

$route['api/v1/tags/task/form'] = "api/v1/TagsTaskController/taskForm"; //

$route['api/v1/tags/task/re-assign/store'] = "api/v1/TagsTaskController/tagsTaskReAssignStore"; //

/* end */


/* Cron job route*/

$route['cronjob/audit/task_remainder'] = "admin/settings/cronJob/CronJobController/auditTaskSubmitRemainderCronJob";
$route['cronjob/audit/schedule_remainder'] = "admin/settings/cronJob/CronJobController/scheduleAuditRemainderCronJob";

$route['cronjob/task/detail_to_admin'] = "admin/settings/cronJob/CronJobController/auditTaskDetailToPlantAdminCronJob";
$route['cronjob/auditReport/company/(:num)'] = "admin/settings/cronJob/CronJobController/CronAuditEmailSend/$1";
$route['cronjob/audit/nc_report'] = "admin/settings/cronJob/CronJobController/SendNCAuditReportCron";
$route['cronjob/tag/report'] = "admin/settings/cronJob/CronJobController/SendTagsReportCron";
$route['cronjob/auto/mail/report/send'] = "admin/settings/cronJob/CronJobController/autoMailerReportSend";
$route['cronjob/report/ncreport/send'] = 'admin/settings/cronJob/CronJobController/sendNCReport';
$route['cronjob/auto/mail/madicine/report/send'] = "admin/settings/cronJob/CronJobController/autoMailerMadicineReportSend";
$route['cronjob/clear/trigger/notification'] = "admin/settings/cronJob/CronJobController/clearAnkTriggerPushNotification";


/* IOT start */

$route['admin/iot/location/list'] = 'admin/settings/digital_twin/DigitaltwinController/location';

$route['admin/iot/machine/list'] = 'admin/settings/digital_twin/DigitaltwinController/MachineList';

$route['admin/iot/digital_twin_machine'] = 'admin/settings/digital_twin/DigitaltwinController/Digital_Twin_Machine';

$route['admin/iot/machine/insert'] = 'admin/settings/digital_twin/DigitaltwinController/adddigitaltwin';  //add digital twin

$route['admin/iot/machine/edit'] = 'admin/settings/digital_twin/DigitaltwinController/Edit_digital_twin_machine'; // edit digital twin
$route['admin/iot/Processflow/insert'] = 'admin/settings/digital_twin/DigitaltwinController/AddProcessFlow';

$route['admin/iot/Processflow/view'] = 'admin/settings/digital_twin/DigitaltwinController/ProcessFlowview';

$route['admin/iot/Processflow/edit'] = 'admin/settings/digital_twin/DigitaltwinController/ProcessFlowedit';

$route['admin/iot/Processflow/update'] = 'admin/settings/digital_twin/DigitaltwinController/ProcessFlowUpdate';

$route['admin/iot/Process_Mapping/location'] = 'admin/settings/digital_twin/DigitaltwinController/Processmappinglocation';


/* IOT end  */








/* New Hectos Routes */



$route['admin/device/type/list'] = "admin/HectosDeviceController/deviceTypeList";

$route['admin/device/type/insert'] = "admin/HectosDeviceController/deviceTypeAdd";

$route['admin/device/type/delete/(:any)'] = 'admin/HectosDeviceController/deviceTypeDelete/$1';



$route['admin/sensor/type/list'] = "admin/HectosSensorController/sensorTypeList";

$route['admin/sensor/type/insert'] = "admin/HectosSensorController/sensorTypeAdd";

$route['admin/sensor/type/delete/(:any)'] = 'admin/HectosSensorController/sensorTypeDelete/$1';



$route['admin/sensor/list'] = "admin/HectosSensorController/sensorList";

$route['admin/sensor/insert'] = "admin/HectosSensorController/sensorAdd";

$route['admin/sensor/delete/(:any)'] = 'admin/HectosSensorController/sensorDelete/$1';



$route['admin/tag/list'] = "admin/HectosTagController/tagList";

$route['admin/tag/insert'] = "admin/HectosTagController/tagAdd";

$route['admin/tag/delete/(:any)'] = 'admin/HectosTagController/tagDelete/$1';



$route['admin/machine/list'] = "admin/HectosMachineController/machineList";

$route['admin/machine/insert'] = "admin/HectosMachineController/machineAdd";

$route['admin/machine/delete/(:any)'] = 'admin/HectosMachineController/machineDelete/$1';



$route['admin/device_hectos/list'] = "admin/HectosDeviceController/deviceList";

$route['admin/device_hectos/insert'] = "admin/HectosDeviceController/deviceAdd";

$route['admin/device_hectos/delete/(:any)'] = 'admin/HectosDeviceController/deviceDelete/$1';



$route['admin/mapasset/list'] = "admin/HectosMapassetsController/mapassetsList";

$route['admin/mapasset/insert'] = "admin/HectosMapassetsController/mapassetsAdd";

$route['admin/mapasset/delete/(:any)'] = 'admin/HectosMapassetsController/mapassetsDelete/$1';



$route['admin/setting/list'] = "admin/HectosSettingController/settingList";

$route['admin/setting/insert'] = "admin/HectosSettingController/settingAdd";

$route['admin/setting/delete/(:any)'] = 'admin/HectosSettingController/settingDelete/$1';

$route['admin/setting/view'] = "admin/HectosSettingController/settingView";





/* end*/

/* tag */
$route['admin/tags/tag/list'] = 'admin/TagsTagController/tagsTagList';
$route['admin/tags/tag/insert'] = 'admin/TagsTagController/tagsTagAdd';
$route['admin/tags/tag/delete/(:any)'] = 'admin/TagsTagController/tagsTagDelete/$1';


$route['admin/tags/audit/tags_generate'] = 'admin/dash_audit/TagsAuditDashboardController/tagsGenerateView';
$route['admin/tags/audit/tags_generate/insert'] = 'admin/dash_audit/TagsAuditDashboardController/tagsGenerateInsert';
$route['admin/tags/audit/list'] = 'admin/dash_audit/TagsAuditDashboardController/tagsAuditList';
$route['admin/tags/audit/view/(:any)'] = 'admin/dash_audit/TagsAuditDashboardController/tagsAuditView/$1';

$route['admin/tags/task/insert'] = 'admin/dash_audit/TagsTaskDashboardController/tagsTaskInsert';
$route['admin/tags/task/list'] = 'admin/dash_audit/TagsTaskDashboardController/tagsTaskList';
$route['admin/tags/task/view/(:any)'] = 'admin/dash_audit/TagsTaskDashboardController/tagsTaskView/$1';
$route['admin/tags/task/re-assgin'] = 'admin/dash_audit/TagsTaskDashboardController/tagsTaskReAssign';

/* end */


/* New QA And QC */
#$route['admin/viewcontrol'] = "admin/HectosQaController/ControlList";

$route['admin/control/insert'] = "admin/HectosQaController/AddControl";

$route['admin/qa/create'] = "admin/HectosQaController/CreateQA";

$route['admin/qa/insert'] = "admin/HectosQaController/AddQaList";

$route['admin/qa/view'] = "admin/HectosQaController/ViewQaList";


/* end QA and QC */

/* Tags Dynamic Form */
$route['admin/tags/form/list'] = 'admin/TagsFormController/tagsFormList';
$route['admin/tags/form/store'] = 'admin/TagsFormController/tagsFormStore';
$route['admin/tags/form/delete/(:any)'] = 'admin/TagsFormController/tagsFormDelete/$1';
$route['admin/tags/form/audit/report'] = 'admin/TagsFormController/tagsAuditListReport';
$route['admin/tags/send/audit/report'] = 'admin/TagsFormController/SendTagsReport';
$route['admin/tags/form/audit/report/view/(:any)'] = 'admin/TagsFormController/tagsAuditReportView/$1';
$route['admin/tags/form/orderchange'] = 'admin/TagsFormController/changeTagsFormOrder';
/* end */

/* Material Management */
$route['admin/material/type'] = 'admin/material/MaterialController/materialtypeList';
$route['admin/material/type/store'] = 'admin/material/MaterialController/materialTypeStore';
$route['admin/material/type/upload'] = 'admin/material/MaterialController/materialTypeUpload';
$route['admin/material/map/store'] = 'admin/material/MaterialController/materialModuleMapStore';

$route['admin/material/type/delete/(:any)'] = 'admin/material/MaterialController/materialTypeDelete/$1';
$route['admin/material/insert'] = 'admin/material/MaterialController/insertMaterial';
$route['admin/material/edit'] = 'admin/material/MaterialController/editMaterial';


$route['admin/material'] = 'admin/material/MaterialController/materialList';
$route['admin/material/store'] = 'admin/material/MaterialController/materialStore';
$route['admin/material/delete/(:any)'] = 'admin/material/MaterialController/materialDelete/$1';

$route['admin/material/subsku'] = 'admin/material/MaterialController/materialsubskuList';
$route['admin/material/subsku/store'] = 'admin/material/MaterialController/materialsubSkuStore';
$route['admin/material/subsku/delete/(:any)'] = 'admin/material/MaterialController/materialSubskuDelete/$1';
$route['admin/material/book'] = 'admin/material/MaterialReportController/book';
$route['admin/material/requirement'] = 'admin/material/MaterialReportController/requirementReport';
$route['admin/material/booked'] = 'admin/material/MaterialReportController/bookedReport';
$route['admin/material/emailReport'] = 'admin/material/MaterialReportController/sendMailReport';
$route['admin/material/unbook/(:any)'] = 'admin/material/MaterialReportController/unbook/$1';

$route['admin/material/map'] = 'admin/material/MaterialController/materialmapList';
$route['admin/materialmap/store'] = 'admin/material/MaterialController/materialmapStore';
$route['admin/materialmap/delete/(:any)'] = 'admin/material/MaterialController/materialmapDelete/$1';

$route['admin/material/stockupdate'] = 'admin/material/MaterialController/materialValueUpdate';
$route['admin/material/stockupdate/store'] = 'admin/material/MaterialController/materialValueUpdateStore';

$route['admin/material/store/list'] = 'admin/material/MaterialController/materialstoreList';
$route['admin/material/store/report'] = 'admin/material/MaterialController/materialstorereport';
$route['admin/material/report'] = 'admin/material/MaterialController/materialstorereport';

$route['admin/mapmaterial/store'] = 'admin/material/MaterialController/mapmaterialStore';

$route['admin/material_quantity/store'] = 'admin/material/MaterialController/materialquantitystore';

$route['admin/location/material_quantity/store'] = 'admin/material/MaterialController/locationmaterialquantitystore';

$route['admin/material/csv/add'] = 'admin/material/MaterialController/materialCSV';
$route['admin/material/csv/store'] = 'admin/material/MaterialController/materialCSVStore';

$route['admin/dash/material/location/list'] = "admin/material/webaudit/MaterialDashboardController/MaterialLocationList"; //
$route['admin/dash/material/list'] = "admin/material/webaudit/MaterialDashboardController/MaterialList"; //
$route['admin/dash/material/store'] = "admin/material/webaudit/MaterialDashboardController/MaterialStore"; //
$route['admin/material/material/dashboard'] = "admin/material/MaterialReportController/skuList"; //


$route['api/v1/material/location/list'] = "api/v1/MaterialController/mmLocationList"; //
$route['api/v1/material/list'] = "api/v1/MaterialController/materialList"; //
$route['api/v1/material/stock/insert'] = "api/v1/MaterialController/materialStockInsert"; //

$route['admin/material/database/report'] = 'admin/material/MaterialController/materialDatabase';

$route['api/v1/material/insert'] = "api/v1/MaterialController/materialInsert";

$route['api/v1/material_type/insert'] = "api/v1/MaterialController/materialTypeInsert";

$route['api/v1/material_type/list'] = "api/v1/MaterialController/MaterialTypeList";

$route['api/v1/create_material/list'] = "api/v1/MaterialController/CreateMaterialList";

$route['api/v1/material/map/insert'] = "api/v1/MaterialController/materialMapInsert";

$route['api/v1/material/map/list'] = "api/v1/MaterialController/MaterialMapList";

$route['api/v1/material/store/list'] = "api/v1/MaterialController/MaterialStoreList";

$route['api/v1/material_quantity/insert'] = "api/v1/MaterialController/materialQuantityInsert";

/* end*/

/* IOT start*/

$route['api/v1/trigger/list'] = "api/v1/IotController/triggerList";


/* IOT end */

/* Chat Controller */
$route['api/v1/chat/userList'] = "api/v1/ChatsController/userList";
$route['api/v1/chat/list'] = "api/v1/ChatsController/chatList";
$route['api/v1/chat/store'] = "api/v1/ChatsController/chatStore";
$route['api/v1/chat/msg/delete'] = "api/v1/ChatsController/chatMsgDelete";
$route['api/v1/chat/msg/reload'] = "api/v1/ChatsController/chatMsgReload";
$route['api/v1/chat/unreadCount'] = "api/v1/ChatsController/userChatUnreadCount";

/* end Chat Controller route */


/* New schedule */

/* end*/


/* Man power Management*/
$route['admin/mpm/assets/list'] = 'admin/manpower/ManPowerManagementController/mpmAssetsList';
$route['admin/mpm/assets/store'] = 'admin/manpower/ManPowerManagementController/mpmAssetsStore';
$route['admin/mpm/assets/delete/(:any)'] = 'admin/manpower/ManPowerManagementController/mpmAssetsDelete/$1';
$route['admin/mpm/assets/shift/update'] = 'admin/manpower/ManPowerManagementController/mpmUpdateShift';
$route['admin/mpm/assets/shift/update/store'] = 'admin/manpower/ManPowerManagementController/mpmUpdateStore';
$route['admin/mpm/rooster/traceability'] = 'admin/manpower/ManPowerManagementController/traceability';
$route['admin/mpm/rooster/quick/update'] = 'admin/manpower/ManPowerManagementController/quickUpdate';

$route['admin/mpm/assets/report/temperature'] = 'admin/manpower/ManPowerManagementController/mpmAssetsTemperatureDatabase';
$route['admin/mpm/assets/report/attendance'] = 'admin/manpower/ManPowerManagementController/mpmAssetsAttendanceDatabase';

$route['admin/mpm/assets/attendance/store'] = 'admin/manpower/ManPowerManagementController/mpmAttendaceStore';

$route['admin/mpm/assets/csv/store'] = 'admin/manpower/ManPowerManagementController/mpmAssetsCSVUpload';


$route['api/v1/mpm/assets/list'] = "api/v1/ManPowerManagementController/mpmAssetsList"; //
$route['api/v1/mpm/assets/detail'] = "api/v1/ManPowerManagementController/mpmAssetsDetail";
$route['api/v1/mpm/assets/temperature/store'] = "api/v1/ManPowerManagementController/mpmAssetsTemperatureStore";
$route['admin/mpm/assets/roaster'] = 'admin/manpower/ManPowerManagementController/mpmAssetsRoaster';
$route['admin/mpm/assets/shiftChangeModule'] = 'admin/manpower/ManPowerManagementController/shiftChangeModule';
$route['admin/mpm/shiftUpdate/store'] = 'admin/manpower/ManPowerManagementController/mpmShiftUpdate';
$route['admin/mpm/shiftUpdate/csv/store'] = 'admin/manpower/ManPowerManagementController/mpmShiftUpdateCsvStore';
$route['admin/mpm/assets/report/Consolidate'] = 'admin/manpower/ManPowerManagementController/mpmAssetsConsolidateAttendance';
$route['admin/mpm/assets/addRules'] = 'admin/manpower/ManPowerManagementController/mpmAssetsRules';
$route['admin/mpm/rules/store'] = 'admin/manpower/ManPowerManagementController/mpmAssetsRulesStore';
$route['admin/mpm/rooster/view'] = 'admin/manpower/ManPowerManagementController/mpmRoosterView';
$route['admin/mpm/rooster/view/report'] = 'admin/manpower/ManPowerManagementController/mpmRoosterViewReport';
/* end */


/* Module Group*/
$route['admin/module/group/assign'] = 'admin/ModuleGroupController/moduleGroupAssign';
$route['admin/module/group/assign/store'] = 'admin/ModuleGroupController/modulegroupAssign_store';

$route['api/v2/module/group/list'] = "api/v2/ModuleGroupController/modulegroupList"; //

/* end*/

/* Machine Location wise*/
$route['admin/location/machine/list/(:any)'] = 'admin/LocationMachineController/LocationmachineList/$1';
$route['admin/location/machine/store'] = "admin/LocationMachineController/LocationMachineStore";
$route['admin/location/machine/delete/(:any)'] = "admin/LocationMachineController/LocationMachineDelete/$1";
/* end */

/* General Task Form*/
$route['admin/general/task/form/list'] = 'admin/GeneralTaskFormController/generalTaskForm';
$route['admin/general/task/form/store'] = "admin/GeneralTaskFormController/generalTaskFormStore";
$route['admin/general/task/form/delete/(:any)'] = "admin/GeneralTaskFormController/generalTaskFormDelete/$1";

$route['admin/general/task/form/field/list/(:any)'] = 'admin/GeneralTaskFormController/generalTaskFormField/$1';
$route['admin/general/task/form/field/store'] = "admin/GeneralTaskFormController/generalTaskFormFieldStore";
$route['admin/general/task/form/field/delete/(:any)'] = "admin/GeneralTaskFormController/generalTaskFormFieldDelete/$1";

$route['admin/dash/general/task/form/(:any)/(:any)'] = "admin/dash_audit/GeneralTaskFormSubmitWebController/generalTaskForm/$1/$2";
$route['admin/dash/general/task/form_answer_submit'] = "admin/dash_audit/GeneralTaskFormSubmitWebController/generalTaskFormInsert";

$route['api/v2/general/task/form'] = "api/v2/GeneralTaskFormControllerApi/taskFormList"; //
$route['api/v2/general/task/form/fields'] = "api/v2/GeneralTaskFormControllerApi/taskFormFieldsList"; //
$route['api/v2/general/task/form/answer/insert'] = "api/v2/GeneralTaskFormControllerApi/taskFieldAnswerInsert"; //

/* end */

/* dashboard graph api*/
$route['api/v2/dashboard'] = "api/v2/DashboardApiController/dashboardapi"; //
/* end */

//$route['signin/google'] = 'admin/user/GoogleLoginController/GoogleLoginCallback';
$route['signin/google'] = 'admin/user/google/GoogleLoginNewController/GoogleLoginCallbackNew';//@kiran@02042025-Feature - 380432 - Sign in With Google SSG (same as outlook)

$route['admin/records/checksheet/list'] = 'admin/DashboardRecordsController/recordsChecksheetList';
$route['admin/records/checksheet/store'] = 'admin/DashboardRecordsController/recordChecksheetAdd';
$route['admin/records/checksheet/delete/(:any)'] = 'admin/DashboardRecordsController/recordChecksheetDelete/$1';

$route['admin/records/question/list/(:any)'] = 'admin/DashboardRecordsController/recordsQuestionList/$1'; //checksheet_id
$route['admin/records/question/insert'] = 'admin/DashboardRecordsController/recordsQuestionAdd';
$route['admin/records/question/delete/(:any)'] = 'admin/DashboardRecordsController/QuestionDelete/$1';

$route['admin/records/audit/mychecksheet'] = 'admin/DashboardRecordsController/recordsAuditMyChecksheet';
$route['admin/records/audit/question/list'] = 'admin/DashboardRecordsController/recordsAuditQuestionList';
$route['admin/records/audit/insert'] = 'admin/DashboardRecordsController/recordsAuditInsert';

$route['admin/records/section/list'] = 'admin/DashboardRecordsController/recordsSectionList';
$route['admin/records/section/insert'] = 'admin/DashboardRecordsController/recordsSectionAdd';
$route['admin/records/section/delete/(:any)'] = 'admin/DashboardRecordsController/recordSectionDelete/$1';
$route['admin/records/changeStatus'] = 'admin/DashboardRecordsController/changeStatus';
$route['admin/dashboard/records'] = 'admin/DashboardRecordsController/dashboardRecords';

///report audits records
$route['admin/records/audit/list'] = 'admin/DashboardRecordsReportController/audit_list';  //audit
$route['admin/records/audit/report1'] = 'admin/DashboardRecordsReportController/report1'; ///section wise
$route['admin/records/audit/report2'] = 'admin/DashboardRecordsReportController/report2'; ///question wise

$route['admin/records/audit/section/report'] = 'admin/DashboardRecordsReportController/reportSectionList'; ///section wise
$route['admin/records/audit/question/report'] = 'admin/DashboardRecordsReportController/reportQuestionList'; ///question wise

$route['admin/records/audit/section/detail'] = 'admin/DashboardRecordsReportController/reportSectionDetail'; ///section wise
$route['admin/records/audit/question/detail'] = 'admin/DashboardRecordsReportController/reportQuestionDetail'; ///question wise
///end of report audits records

$route['api/v1/records/checksheet/audit/insert'] = "api/v1/ChecksheetRecordsAuditController/recordsChecksheetAudit"; //audit from  web
$route['api/v1/checksheetrecord/list'] = "api/v1/ChecksheetRecordsController/checksheetrecordList"; //Records cheksheet list
$route['api/v1/recordquestion/list'] = "api/v1/RecordsQuestionController/recordsquestionList"; //Records Question list
$route['api/v1/recordchecksheet/audit/insert'] = "api/v1/ChecksheetRecordsAuditController/checksheetrecordAudit";  //insert via app
$route['api/v1/recordsaudit/list'] = "api/v1/ChecksheetRecordsController/recordauditList"; //Records  list NOT USED
$route['api/v1/recordschecksheetaudit/list'] = "api/v1/ChecksheetRecordsAuditController/recordchecksheetAuditList"; //Records checksheet audit list
$route['api/v1/records/checksheet/audit/viewdetail'] = "api/v1/ChecksheetRecordsController/checksheetAuditView"; //audit view list detail

/* kiran */
$route['admin/records/audit/myaudit/list'] = 'admin/DashboardRecordsController/recordsMyAuditList';
$route['admin/records/audit/myaudit/view/(:any)'] = 'admin/DashboardRecordsController/recordsMyAuditView/$1';
$route['api/v1/records/checksheet/audit/view'] = "api/v1/ChecksheetRecordsAuditController/recordChecksheetAuditView"; // used in web
$route['api/v1/records/checksheet/audit/detail'] = "api/v1/ChecksheetRecordsAuditController/recordChecksheetAuditDetail"; //used in mobile

$route['admin/records/question/dropdown/(:any)'] = 'admin/DashboardRecordsController/recordsDropdownChildList/$1';
$route['admin/records/question/option/delete/(:any)'] = 'admin/DashboardRecordsController/QuestionOptionDelete/$1';
$route['api/v1/recordquestion/relationDropdown'] = "api/v1/RecordsQuestionController/relationshipDropdownDataList"; //Relationship dropdown 


/* Global Tags*/
$route['admin/global/resource/tag/list'] = 'admin/settings/global_tags/GlobalTagsController/gtags_resource_list';
$route['admin/global/resource/tag/store'] = 'admin/settings/global_tags/GlobalTagsController/gtags_resource_store';
$route['admin/global/resource/tag/delete/(:any)'] = 'admin/settings/global_tags/GlobalTagsController/gtagsResourceDelete/$1';

$route['admin/global/question/tag/list'] = 'admin/settings/global_tags/GlobalTagsController/gtags_question_list';
$route['admin/global/question/tag/store'] = 'admin/settings/global_tags/GlobalTagsController/gtags_question_store';
$route['admin/global/question/tag/delete/(:any)'] = 'admin/settings/global_tags/GlobalTagsController/gtagsQuestionDelete/$1';

/* end */

/* Assets Management */
$route['admin/assetsmanagement/resource/list'] = 'admin/AssetsManagementController/assetsResourceList';
$route['admin/assetsmanagement/productivity/view'] = 'admin/AssetsManagementController/assetsProductivityDetail';
$route['admin/assetsmanagement/resource/detail'] = 'admin/AssetsManagementController/assetsResourceDetail';
$route['admin/assetsmanagement/resource/status_update'] = 'admin/AssetsManagementController/assetsResourceStatusUpdate';

# $route['api/v2/assetsmanagement/resource/detail'] = 'api/v2/AssetsManagementApiController/assetsResDetail';
$route['api/v2/assetsmanagement/resource/status_update'] = 'api/v2/AssetsManagementApiController/assetsResStatusUpdate';

$route['admin/assetsmanagement/reports'] = 'admin/AssetsManagementController/assetsReports';
$route['admin/assetsmanagement/reports/detail'] = 'admin/AssetsManagementController/assetsReportDetail';

/*api*/
$route['api/v2/assetsmanagement/reports/list'] = 'api/v2/AssetsManagementApiController/assetsReportsList';
$route['api/v2/assetsmanagement/reports/detail'] = 'api/v2/AssetsManagementApiController/assetsReportsDetail';

/* end assetsmanagement */


/*QuestionWise Audit */
$route['admin/question/audit/dashboard'] = 'admin/QuestionwiseAuditController/questionAuditDashboard';
$route['admin/question/audit/list'] = 'admin/QuestionwiseAuditController/questionAuditList';
$route['admin/question/audit/insert'] = 'admin/QuestionwiseAuditController/questionAuditAdd';
$route['admin/question/audit/delete/(:any)'] = 'admin/QuestionwiseAuditController/questionAuditDelete/$1';
$route['admin/question/audit/schedule/list'] = 'admin/QuestionwiseAuditController/schedule_list';
$route['admin/question/audit/schedule/insert'] = 'admin/QuestionwiseAuditController/schedule_add';
$route['admin/question/audit/schedule/delete/(:any)'] = 'admin/QuestionwiseAuditController/scheduleDelete/$1';
$route['admin/question/audit/area/resource'] = 'admin/QuestionwiseAuditController/areaResourceList';

$route['admin/question/audit/schedule/v2/list'] = 'admin/QuestionwiseAuditController/myScheduleList';
$route['api/v2/question/audit/schedule/list'] = "api/v2/QuestionwiseScheduleController/scheduleList";

$route['admin/questionwise/audit/question/list'] = 'admin/QuestionwiseAuditController/auditQuestionList';
$route['api/v2/questionwise/audit/question/list'] = "api/v2/QuestionwiseScheduleController/questionList";
$route['admin/questionwise/audit/insert'] = 'admin/QuestionwiseAuditController/auditInsert';
$route['api/v2/questionwise/audit/insert'] = "api/v2/QuestionwiseScheduleController/questionAudit";
$route['api/v2/questionwise/audit/task/responsibility_list'] = "api/v2/QuestionwiseScheduleController/TaskResponsibilityList";
$route['api/v2/questionwise/audit/tempImageUpload'] = "api/v2/QuestionwiseScheduleController/AuditNotOkImage";

$route['admin/questionwise/myaudit/list'] = 'admin/QuestionwiseAuditController/MyAudits';
$route['api/v2/questionwise/audit/list'] = "api/v2/QuestionwiseScheduleController/questionAuditList";
$route['admin/questionwise/myaudit/view/(:any)'] = 'admin/QuestionwiseAuditController/MyAuditsView/$1';
$route['api/v2/questionwise/audit/view/(:any)'] = "api/v2/QuestionwiseScheduleController/questionAuditView/$1";

//Draft Question
$route['admin/questionwise/draft/list'] = 'admin/QuestionwiseAuditController/MyQuestionDraftAudits';
$route['admin/questionwise/draft/view/(:any)'] = 'admin/QuestionwiseAuditController/MyQuestionDraftAuditsView/$1';
$route['api/v2/questionwise/audit_draft/list'] = "api/v2/QuestionwiseScheduleController/questionwiseAuditDraftList";
$route['api/v2/questionwise/audit_draft/view/(:any)'] = "api/v2/QuestionwiseScheduleController/questionAuditDraftView/$1";
$route['api/v2/questionwise/audit_draft/insert'] = "api/v2/QuestionwiseScheduleController/questionwiseAuditDraft";
$route['admin/question/audit/todays/checkpoint'] = 'admin/QuestionwiseAuditController/checkpoint';
$route['api/v2/questionwise/checkpoint'] = 'api/v2/QuestionwiseScheduleController/checkpoint';
$route['api/v2/questionwise/checkpointLocation'] = 'api/v2/QuestionwiseScheduleController/checkpointLocation';
$route['api/v2/questionwise/checkpointLocationScheduleList'] = 'api/v2/QuestionwiseScheduleController/checkPointLocationSchedule';
$route['api/v2/questionwise/checkpointLocationScheduleQuestionList'] = 'api/v2/QuestionwiseScheduleController/checkPointLocationScheduleQuestion';

/* Task */
$route['api/v2/question/audit/task/by_me'] = "api/v2/QuestionAuditTaskController/TaskAssignedByMe";
$route['api/v2/question/audit/task/to_me'] = "api/v2/QuestionAuditTaskController/TaskAssignedToMe";
$route['api/v2/question/audit/task/notok_view/(:any)'] = "api/v2/QuestionAuditTaskController/AuditNotOkView/$1";
$route['api/v2/question/audit/task/to_me_insert'] = "api/v2/QuestionAuditTaskController/TaskToMeInsert";

//Task Admin
$route['admin/questionaudit/taskbyme/list'] = 'admin/QuestionAuditTaskController/TaskByMeListNew';
$route['admin/questionaudit/taskbyme/view/(:any)'] = 'admin/QuestionAuditTaskController/TaskByMeView/$1';
$route['admin/questionaudit/taskbyme/assign_view/(:any)'] = 'admin/QuestionAuditTaskController/TaskByMeTaskAssignView/$1';
$route['admin/questionaudit/tasktome/list'] = 'admin/QuestionAuditTaskController/TaskToMeListNew';
$route['admin/questionaudit/tasktome/view/(:any)'] = 'admin/QuestionAuditTaskController/TaskToMeView/$1';
$route['admin/questionaudit/tasktome/assign_view/(:any)'] = 'admin/QuestionAuditTaskController/TaskToMeTaskAssignView/$1';
$route['admin/questionaudit/tasktome/task/insert'] = 'admin/QuestionAuditTaskController/TaskToMeTaskInsert';

/* end task*/

/* question End */

/* New mpm user mangement */
$route['admin/mpm/assets/users/list'] = 'admin/manpower/MpmUserManagementController/mpmManagement';
$route['admin/mpm/assets/adminmpm'] = 'admin/manpower/MpmUserManagementController/mpmAdminManagement';
$route['admin/mpm/assets/update/daily/roster'] = 'admin/manpower/MpmUserManagementController/rosterDailyUpdate';
$route['admin/mpm/assets/update/daily/attendance'] = 'admin/manpower/MpmUserManagementController/attendanceUpdate';

$route['admin/mpm/assets/users/shiftchange'] = 'admin/manpower/MpmUserManagementController/mpmUserShiftChange';
$route['admin/mpm/assets/users/detail/(:any)'] = 'admin/manpower/MpmUserManagementController/mpmUserDetail/$1';
$route['admin/mpm/assets/users/report'] = 'admin/manpower/MpmUserManagementController/mpmUserReport';
$route['admin/mpm/assets/users/report/detail'] = 'admin/manpower/MpmUserManagementController/mpmReportDetail';
$route['admin/mpm/assets/users/history/(:any)'] = 'admin/manpower/MpmUserManagementController/mpmUserHistory/$1';
$route['admin/mpm/assets/csv_upload'] = 'admin/manpower/MpmUserManagementController/mpmCSVupload';
$route['admin/mpm/assets/csv/upload'] = 'admin/manpower/MpmUserManagementController/userUpdateCSV';
/* end */

/* Sub Resource */
$route['admin/subresource/list/(:any)'] = 'admin/settings/infra/infraSettings/SubResourceController/subresourceList/$1';
$route['admin/subresource/store'] = 'admin/settings/infra/infraSettings/SubResourceController/subresourceStore';
$route['admin/subresource/delete/(:any)'] = 'admin/settings/infra/infraSettings/SubResourceController/subresourceDelete/$1';
$route['api/v2/subresource/list'] = "api/v2/SubResourceController/subResourceList";
/* end subresource*/


//Data Recording Report
$route['admin/records/data/report'] = 'admin/DashboardRecordsReportController/recording_report';

/* Checksheet workflow*/
$route['admin/checksheet/workflow/add'] = 'admin/audit/ChecksheetWorkflowController/checksheetworkflowadd';
$route['admin/checksheet/workflow/insert'] = 'admin/audit/ChecksheetWorkflowController/checksheetworkflowInsert';
/* end*/


//Question Audit Report
$route['admin/questionaudit/report'] = 'admin/QuestionwiseAuditController/questionAudit_report';
$route['admin/questionaudit/consolidate'] = 'admin/QuestionwiseAuditController/questionAudit_consolidate';

//Company Department
$route['admin/company/department'] = 'admin/CompanyDepartmentController/departmentList';
$route['admin/company/department/insert'] = 'admin/CompanyDepartmentController/departmentInsert';
$route['admin/company/department/delete/(:any)'] = 'admin/CompanyDepartmentController/departmentDelete/$1';

$route['admin/users/assigned/detail'] = 'admin/user/UserController/userAssignedDetail';
$route['admin/assigned/user/update'] = 'admin/user/UserController/userAssignedDetailUpdate';


//user attendance
$route['api/v1/mpm/user/attendance'] = "api/v1/ManPowerManagementController/mpmUserAttendanceStore";

/* Dynamic labeling*/
$route['admin/dynamiclabeling'] = 'admin/settings/dynamicLabeling/DynamicLabelingController/LabelAdd';
$route['admin/dynamiclabeling/store'] = 'admin/settings/dynamicLabeling/DynamicLabelingController/LabelStore';
/*end*/

/* Menu Dynamic labeling*/
$route['admin/menu/label'] = 'admin/settings/dynamicLabeling/DynamicLabelingController/MenuLabelAdd';
$route['admin/menu/labeling/store'] = 'admin/settings/dynamicLabeling/DynamicLabelingController/MenuLabelStore';
/*end*/


//Custom Notification
$route['admin/custom/notification'] = 'admin/settings/notification/NotificationController/customNotification';
$route['admin/custom/notification/sent'] = 'admin/settings/notification/NotificationController/customNotificationSent';

/* NC Approve Reject*/
$route['admin/audit/ncapprovereject'] = 'admin/audit/webaudit/TaskDashModuleController/NcApprovReject';
$route['api/v2/nc/approvereject'] = "api/v1/ChecksheetAuditTaskController/NCApproveReject";
/* end*/

/* Latlong users*/
$route['api/v2/users/latlong/store'] = "api/v2/UserLatLongApiController/latlongadd";
/* end*/


/* tags workflow*/
$route['admin/tags/workflow/add'] = 'admin/TagsWorkflowController/tagsworkflowadd';
$route['admin/tags/workflow/insert'] = 'admin/TagsWorkflowController/tagsworkflowInsert';
$route['admin/tags/workflow/delete/(:any)'] = 'admin/TagsWorkflowController/tagsworkflowDelete/$1';
$route['admin/tags/audit/taskassign/(:any)'] = "admin/dash_audit/TagsTaskDashboardController/tagsTaskAssignView/$1";
$route['admin/tags/audit/task-assign/store'] = "admin/dash_audit/TagsTaskDashboardController/tagsTaskAssignStore";
$route['api/v2/tags/task/assign/store'] = "api/v1/TagsTaskController/tagsTaskAssign"; //
/* end*/

// data upload

$route['admin/dashboard/data_upload'] = 'admin/dataupload/DashboardDataUploadController/datauploadDashboard';
$route['admin/data_upload/createtableList'] = 'admin/dataupload/DataUploadController/UploadTableList';
$route['admin/data_upload/createtable'] = 'admin/dataupload/DataUploadController/CreateTable';
$route['admin/data_upload/table_insert'] = 'admin/dataupload/DataUploadController/DataTableInsert';
$route['admin/data_upload/bulk_data_upload'] = 'admin/dataupload/DataUploadController/UploadBulkdata';
$route['admin/data_upload/sample_csv'] = 'admin/dataupload/DataUploadController/dataexports_data';
$route['admin/data_upload/insert/csv'] = 'admin/dataupload/DataUploadController/DataAddCSV';
$route['admin/data_upload/Report'] = 'admin/dataupload/DataUploadController/Report';
$route['admin/alter/column'] = 'admin/dataupload/DataUploadController/AlterTable';


$route['api/v2/records/audit/tempimageupload'] = "api/v1/ChecksheetRecordsAuditController/uploadTempImage";

/*SAP and BOT */
$route['admin/sap/list'] = "admin/alarms/sap/SAPController/sapList";
$route['admin/bot/list'] = "admin/alarms/bot/BOTController/botList";
/*End*/

//Shift
$route['admin/shift/insert'] = 'admin/settings/shift/ShiftController/shiftInsert';
$route['admin/shift/delete/(:any)'] = 'admin/settings/shift/ShiftController/shiftDelete/$1';
$route['admin/shift/list'] = 'admin/settings/shift/ShiftController/shiftList';

$route['admin/ncreport/taskupdate'] = 'admin/audit/AuditDatabaseController/NcReportTaskUpdate';

$route['admin/tags/auditreport/taskupdate'] = 'admin/TagsFormController/TagsReportTaskUpdate';



/* data record audit report*/
$route['admin/records/audit/report'] = "admin/RecordReportController/AuditReport";
$route['admin/records/audit/report/view/(:any)'] = "admin/RecordReportController/AuditReportDetail/$1";
$route['admin/records/audit/report/new'] = "admin/RecordReportController/AuditReportNew";
$route['admin/records/audit/report/image'] = "admin/RecordReportController/AuditReportImage";
/* end */



/* web end*/

/* end */

/*:::::::::::::::::Nilesh Work Start::::::::::::::*/


//API Routes
$route['api/v2/location/add'] = 'api/v2/RaastaApiController/locationAdd';
$route['api/v2/location/edit'] = 'api/v2/RaastaApiController/locationEdit';
$route['api/v2/location/hazard_list'] = 'api/v2/RaastaApiController/hazardList';
$route['api/v2/location/location_list'] = 'api/v2/RaastaApiController/locationList';
$route['api/v2/faq/list'] = 'api/v2/FaqController/FaqList';
// Web Routes
$route['admin/dashboard/raasta'] = 'admin/DashboardRaastaController/dashboardRaasta';
$route['admin/raasta/hazard/list'] = 'admin/RaastaController/hazardList';
$route['admin/raasta/hazard/insert'] = 'admin/RaastaController/hazardStore';
$route['admin/raasta/hazard/edit'] = 'admin/RaastaController/hazardList';
$route['admin/raasta/hazard/delete/(:any)'] = 'admin/RaastaController/hazardDelete/$1';
$route['admin/raasta/location/delete/(:any)'] = 'admin/DashboardRaastaController/locationDelete/$1';
$route['admin/raasta/location/update'] = 'admin/DashboardRaastaController/updateLocation';

$route['admin/dashboard/images/list'] = 'admin/settings/image/ImagesController/imageList';
$route['admin/dashboard/images/add'] = 'admin/settings/image/ImagesController/imageAdd';
$route['admin/dashboard/images/delete/(:any)'] = 'admin/settings/image/ImagesController/imageDelete/$1';
$route['admin/dashboard/grid/delete/(:any)'] = 'admin/settings/image/ImagesController/gridDelete/$1';
$route['admin/dashboard/grid/edit'] = 'admin/settings/image/ImagesController/gridEdit';
$route['admin/dashboard/grid/setting'] = 'admin/settings/image/ImagesController/gridSetting';
$route['admin/dashboard/grid/add'] = 'admin/settings/image/ImagesController/gridAdd';
$route['admin/dashboard/grid/images/(:any)'] = 'admin/settings/image/ImagesController/gridImages/$1';

$route['admin/dashboard/grid/setting/area'] = 'admin/AssetsManagementAreaController/gridSetting';
$route['admin/dashboard/grid/area/add'] = 'admin/AssetsManagementAreaController/gridAdd';
$route['admin/dashboard/grid/area/edit'] = 'admin/AssetsManagementAreaController/gridEdit';
$route['admin/dashboard/grid/area/delete/(:any)'] = 'admin/AssetsManagementAreaController/gridDelete/$1';
$route['admin/dashboard/area/images/delete/(:any)'] = 'admin/AssetsManagementAreaController/imageDelete/$1';
$route['admin/dashboard/grid/area/images/(:any)'] = 'admin/AssetsManagementAreaController/gridImages/$1';
$route['admin/dashboard/area/images/add'] = 'admin/AssetsManagementAreaController/imageAdd';

$route['admin/dashboard/grid/resource'] = 'admin/settings/infra/infraSettings/ResourceManagementController/gridSetting';
$route['admin/dashboard/grid/resource/add'] = 'admin/settings/infra/infraSettings/ResourceManagementController/resourceGridAdd';
$route['admin/dashboard/grid/resource/delete/(:any)'] = 'admin/settings/infra/infraSettings/ResourceManagementController/gridDelete/$1';
$route['admin/dashboard/grid/resource/images/(:any)'] = 'admin/settings/infra/infraSettings/ResourceManagementController/gridImages/$1';
$route['admin/dashboard/resource/images/delete/(:any)'] = 'admin/settings/infra/infraSettings/ResourceManagementController/imageDelete/$1';
$route['admin/dashboard/faq'] = 'admin/settings/faq/FaqController/faqList';
$route['admin/dashboard/faq/add'] = 'admin/settings/faq/FaqController/addFaq';
$route['admin/dashboard/faq/delete/(:any)'] = 'admin/settings/faq/FaqController/faqDelete/$1';

$route['admin/assetsmanagement/resource/system'] = 'admin/AssetsManagementController/assetsResourceSystemList';
$route['admin/assetsmanagement/resource/general'] = 'admin/AssetsManagementController/assetsResourceGeneralList';

$route['admin/dashboard/add/productivity'] = 'admin/AssetsManagementController/addProductivity';
$route['admin/dashboard/productivity/insert'] = 'admin/AssetsManagementController/storeProductivity';
$route['admin/dashboard/add/productivity/delete/(:any)'] = 'admin/AssetsManagementController/deleteProductivity/$1';
$route['admin/dashboard/add/productivityloss/delete/(:any)'] = 'admin/AssetsManagementController/deleteProductivityLoss/$1';
$route['admin/send/module/report'] = 'admin/settings/cronJob/CronJobController/sendReportListToMail';
$route['admin/send/module/iotreport'] = 'admin/settings/cronJob/CronJobController/sendIOTReportToMail';
$route['admin/send/module/kpi/report'] = 'admin/settings/cronJob/CronJobController/sendModuleKpiReport';

/*:::::::::::::::::Nilesh Work End::::::::::::::*/

/* Data-recording report flow*/
$route['admin/records/question/reportflow/(:any)'] = 'admin/RecordReportMailFlowController/recordReportFlowAssign/$1'; //checksheet_id
$route['admin/records/question/reportflow/assign/store'] = 'admin/RecordReportMailFlowController/recordReportFlowAssignStore'; //checksheet_id
$route['admin/records/question/reportflow/delete/(:any)'] = 'admin/RecordReportMailFlowController/recordReportFlowDelete/$1'; //checksheet_id
/* end */

/* Checksheet mobile preview*/
/* end*/

/* Checksheet audit view and update*/

/* end*/

/* Raasta route (kiran) */
$route['api/v2/raasta/route/create'] = 'api/v2/RaastaApiController/routeCreate';
$route['api/v2/raasta/route/list'] = 'api/v2/RaastaApiController/routesList';

$route['admin/web/raasta/routes'] = 'admin/dash_audit/RaastaWebController/raastaRoutesList';
$route['admin/web/raasta/route/store'] = 'admin/dash_audit/RaastaWebController/raastaRouteStore';
$route['admin/web/raasta/route/view/(:any)'] = 'admin/dash_audit/RaastaWebController/raastaRouteView/$1';
/* end*/


/** Resource Module **/
$route['admin/myresources'] = 'admin/settings/infra/infraSettings/ResourceController/myresources';
/* end */

/* Process flow */
$route['admin/processflow/add'] = 'admin/settings/processFlow/ProcessFlowController/processFlowAdd';
$route['admin/processflow/store'] = 'admin/settings/processFlow/ProcessFlowController/processFlowStore';
$route['admin/processflow/list'] = 'admin/settings/processFlow/ProcessFlowController/processFlowList';
$route['admin/processflow/delete/(:any)'] = 'admin/settings/processFlow/ProcessFlowController/processFlowDelete/$1';
$route['admin/processflow/modulewise/(:any)'] = 'admin/settings/processFlow/ProcessFlowController/processFlowModuleWise/$1';
$route['admin/processflow/create/flow/(:any)'] = 'admin/settings/processFlow/ProcessFlowController/processFlowDiagramModuleWise/$1';
/* end flow*/

/* Form via form report flow*/
$route['admin/formviaform/question/reportflow/(:any)'] = 'admin/form_via_form/FormViaFormMailFlowController/fvmFlowAssign/$1';
$route['admin/formviaform/question/reportflow/assign/store'] = 'admin/form_via_form/FormViaFormMailFlowController/fvmFlowAssignStore';
$route['admin/formviaform/question/reportflow/delete/(:any)'] = 'admin/form_via_form/FormViaFormMailFlowController/fvmFlowDelete/$1';
/* end */

/* Tags task approve*/
$route['api/v1/tags/task/approval/submit'] = 'api/v1/TagsTaskController/taskApprovalSubmit';
$route['admin/tags/task/approval/store'] = 'admin/dash_audit/TagsTaskDashboardController/tagsTaskApprove';
/* end*/

/* Tags conslidate report*/
$route['admin/tags/report/conslidate'] = "admin/TagsReportController/conslidateReport";
/* end */

/* Cronjob*/
$route['cronjob/targetdate/remainder'] = 'admin/settings/cronJob/CronJobController/targetDateRemainderCronJob';
/* end*/

/* shop*/
$route['admin/shop/view'] = "admin/shop/ShopController/shopview";
/* end */

/* Module groups*/
$route['api/v2/moduleandgroups'] = 'api/v2/ModuleGroupController/moduleWithGroups';
/* end*/

/* Option question checksheet*/

/* end */


/***************************** Ankit Code **********************************************/
$route['admin/computer_vision/list'] = 'admin/computervision/ComputerVisionController/computervision_list';
$route['admin/computervision/list'] = 'admin/computervision/ComputerVisionController/plcList';
$route['admin/computervision/insert'] = 'admin/computervision/ComputerVisionController/PlcInsert';
$route['admin/computervision/list(:any)'] = 'admin/computervision/ComputerVisionController/plcList/$1';
$route['admin/plcDelete/delete/(:any)'] = 'admin/computervision/ComputerVisionController/plcDelete/$1';
$route['admin/gateway/gateway_list'] = "admin/computervision/ComputerVisionController/gatewayLlist";
$route['admin/gateway/gatewayinsert'] = "admin/computervision/ComputerVisionController/gatewayInsert";
$route['admin/gateway/list/(:any)'] = 'admin/computervision/ComputerVisionController/gatewayDelete/$1';
$route['admin/gatewayEdit/edit/(:any)'] = 'admin/computervision/ComputerVisionController/gatewayLlist/$1';
$route['admin/tag_group/list'] = 'admin/computervision/ComputerVisionController/taggrouplist';
$route['admin/tag_group/insert'] = 'admin/computervision/ComputerVisionController/TagGroupinsert';
$route['admin/taggroupEdit/edit/(:any)'] = 'admin/computervision/ComputerVisionController/taggrouplist/$1';
$route['admin/tags/list'] = 'admin/computervision/ComputerVisionController/tagslist';
$route['admin/tags/insert'] = 'admin/computervision/ComputerVisionController/TagsInsert';
$route['admin/tagsEdit/(:any)'] = 'admin/computervision/ComputerVisionController/tagslist/$1';
$route['admin/tagsDelete/(:any)'] = 'admin/computervision/ComputerVisionController/tagDelete/$1';
$route['admin/tagDelete/list/(:any)'] = 'admin/computervision/ComputerVisionController/tagGroupDelete/$1';
$route['admin/resource_allocation/list'] = 'admin/computervision/ComputerVisionController/device_list';
$route['admin/deviceadd/insert'] = 'admin/computervision/ComputerVisionController/device_add';
$route['admin/devices/deletes/(:any)'] = 'admin/computervision/ComputerVisionController/resourceAllocationDeletes/$1';
$route['admin/dashboardNew'] = 'admin/computervision/ComputerVisionController/dashboard';

/********************************* New Update *********************************************/

$route['admin/resource_allocation/list_map/(:any)'] = 'admin/computervision/ComputerVisionController/device_list_map/$1';
$route['admin/devicesadd/insert'] = 'admin/computervision/ComputerVisionController/devices_add';
$route['admin/resource_allocation/lists/(:any)'] = 'admin/computervision/ComputerVisionController/tagslists/$1';
$route['admin/resource/allocation/view/(:any)'] = 'admin/computervision/ComputerVisionController/tagControlLimitHistory/$1';
$route['admin/tags/inserts'] = 'admin/computervision/ComputerVisionController/TagsInserts';
$route['admin/tagsEdits/(:any)'] = 'admin/computervision/ComputerVisionController/tagslists/$1';
$route['admin/tags/inserts_new'] = 'admin/computervision/ComputerVisionController/TagsInserts_new';
$route['admin/gateway/gatewayList'] = "admin/computervision/ComputerVisionController/gatewayList";
$route['admin/gateway/gatewayinserts'] = "admin/computervision/ComputerVisionController/gatewayinserts";
#$route['admin/gateway/list/(:any)'] = 'admin/computervision/ComputerVisionController/gatewayDelete/$1';
$route['admin/computervision/plcList'] = 'admin/computervision/ComputerVisionController/plcLists';
$route['admin/computervision/inserts'] = 'admin/computervision/ComputerVisionController/PlcInserts';
$route['admin/computervision/plcList/(:any)'] = 'admin/computervision/ComputerVisionController/plcLists/$1';


$route['admin/booleanList/(:any)'] = "admin/computervision/ComputerVisionController/booleanList/$1";
$route['admin/computervision/booleanInserts'] = "admin/computervision/ComputerVisionController/booleanInserts";
$route['admin/counterList/(:any)'] = "admin/computervision/ComputerVisionController/counterList";
$route['admin/temperatureList/(:any)'] = "admin/computervision/ComputerVisionController/temperatureList";
$route['admin/computervision/booleanListEdit/(:any)'] = "admin/computervision/ComputerVisionController/booleanList/$1";
$route['admin/computervision/counterInserts'] = "admin/computervision/ComputerVisionController/counterInserts";
$route['admin/computervision/CounterListEdit/(:any)'] = "admin/computervision/ComputerVisionController/counterList/$1";
$route['admin/computervision/analogInserts'] = "admin/computervision/ComputerVisionController/analogInserts";
$route['admin/computervision/AnalogListEdit/(:any)'] = "admin/computervision/ComputerVisionController/temperatureList/$1";
$route['admin/computervision/booleandelete/(:any)'] = "admin/computervision/ComputerVisionController/booleanDelete/$1";
$route['admin/computervision/counterDelete/(:any)'] = "admin/computervision/ComputerVisionController/counterDelete/$1";
$route['admin/computervision/analogdelete/(:any)'] = "admin/computervision/ComputerVisionController/analogDelete/$1";
/********************************* End New Update *****************************************/

$route['admin/iotControl/newIotControl'] = 'admin/computervision/ComputerVisionControllerNew/dashboardIotControl';
$route['admin/computervision/ComputerVisionControllerNew/dashboardIotControl/(:any)'] = 'admin/computervision/ComputerVisionControllerNew/dashboardIotControl/$1';

$route['admin/alarmMail/details/(:any)'] = 'admin/alarms/alarm/AlarmController/sendMailNotificationList/$1';
$route['admin/shift/create/list/(:any)'] = 'admin/settings/infra/infraSettings/LocationController/shiftList/$1';
# $route['admin/shift/insert'] = 'admin/settings/infra/infraSettings/LocationController/shiftInsert';
$route['admin/shift/list/edit'] = 'admin/settings/infra/infraSettings/LocationController/shiftList';
$route['admin/shift/delete/(:any)'] = 'admin/settings/infra/infraSettings/LocationController/shiftDelete/$1';

/****************************** End Ankit Code *********************************************/

/* form via form excel*/

/* end */

/* Module Work flow diagram*/
$route['admin/dashboard/module_work_flow'] = 'admin/DashboardAssetsManagementController/moduleWorkFlow';
/*end*/

$route['admin/digital/twin'] = 'admin/settings/digital_twin/DigitaltwinController/dashboardDigitalTwin';
// $route['admin/infra/view'] = 'admin/settings/infra/InfraController/infraView'; // commented by @maulik@18092024
$route['admin/resource/iot/matrix/setting/(:num)'] = 'admin/settings/digital_twin/DigitaltwinController/addMatrix/$1';
$route['admin/mould/add/(:num)'] = 'admin/settings/digital_twin/DigitaltwinController/addMould/$1';
$route['admin/production/add/(:num)'] = 'admin/settings/digital_twin/DigitaltwinController/addProduction/$1';
$route['admin/production/shift/wise/add/(:num)'] = 'admin/settings/digital_twin/DigitaltwinController/addShiftBaseProduction/$1';
$route['admin/production/quantity/add/(:num)'] = 'admin/settings/digital_twin/DigitaltwinController/addProductionQuantityBase/$1';
$route['admin/rejection/add'] = 'admin/settings/digital_twin/DigitaltwinController/addRejection';
$route['admin/shift/holidys/add'] = 'admin/settings/digital_twin/DigitaltwinController/add_holidays';
/* Form via form report flow subform*/

/* end */

/* Audit detail new*/

/* end*/

/*Approval new apis*/
$route['api/v2/approval/list'] = "api/v2/ChecksheetAuditControllerV2/approvalListNew";
$route['api/v2/approve/multiple/store'] = "api/v2/ChecksheetAuditControllerV2/approveMultiple";
/* end*/


/* Module Work flow diagram*/
$route['admin/module_work_flow'] = 'admin/DashboardAssetsManagementController/moduleWorkFlow';
/*end*/

/* checksheet level workflow*/

/* end */

/* Alarm */
$route['admin/alarm/list'] = 'admin/alarms/alarm/AlarmController/alarm_list';
$route['admin/alarm/store'] = 'admin/alarms/alarm/AlarmController/alarm_store';
$route['admin/alarm/delete/(:any)'] = 'admin/alarms/alarm/AlarmController/alarm_delete/$1';
$route['admin/alarm/create/gui'] = 'admin/alarms/alarm/AlarmController/alarm_gui_create';
$route['admin/alarm/create/gui/store'] = 'admin/alarms/alarm/AlarmController/saveAlarmGui';

$route['admin/alarm/flow/list'] = 'admin/alarms/alarm/AlarmController/alarm_flow_list';
$route['admin/alarm/flow/create'] = 'admin/alarms/alarm/AlarmController/alarm_flow_create';
$route['admin/alarm/flow/store'] = 'admin/alarms/alarm/AlarmController/alarm_flow_store';
$route['admin/alarm/report/list'] = 'admin/alarms/alarm/AlarmReportController/alarm_list';
$route['admin/alarmMail/report/details/(:any)'] = 'admin/alarms/alarm/AlarmReportController/sendMailNotificationList/$1';
$route['admin/alarmMail/report/upload/details/(:any)'] = 'admin/alarms/alarm/AlarmReportController/uploadDetails/$1';

/* end*/

/* Checksheet flow*/

/* end*/


/* module edit*/
$route['admin/module/new/list'] = 'admin/module/ModuleController/moduleNew_list';
$route['admin/module/dashboard/label/edit/(:any)'] = 'admin/module/ModuleController/moduleNew_resource/$1';
$route['admin/weld/dashboard/label/config/(:any)'] = 'admin/module/ModuleController/module_weld_dashboard/$1';

$route['admin/module/dashboard/label/resource/wise/add/(:any)'] = 'admin/module/ModuleController/moduleNewresourceList/$1';
$route['admin/module/dashboard/mom/setting/(:any)'] = 'admin/module/ModuleController/momDashboardSetting/$1';
$route['admin/module/dashboard/label/resource/wise/edit'] = 'admin/module/ModuleController/resourceWiseTagEdit';

$route['admin/module/dashboard/resource/label/edit'] = 'admin/module/ModuleController/resourceWiseTag';
$route['admin/module/dashboard/label/add/(:num)'] = 'admin/module/ModuleController/resourceWiseKPI/$1';
$route['admin/module/edit/dashboard/label/(:any)'] = 'admin/module/ModuleController/moduleLabelEdit/$1';
$route['admin/module/new/update'] = 'admin/module/ModuleController/moduleNew_update';
// $route['admin/module/new/delete/(:any)'] = 'admin/module/ModuleController/moduleNew_delete/$1';
$route['admin/module/new/delete'] = 'admin/module/ModuleController/moduleNew_delete'; //@mitesh@30102024 - Get route converted into post route
$route['admin/module/auto/mailer/report/send/(:any)'] = 'admin/module/ModuleController/addMailerReport/$1';
$route['admin/module/things_connect/mail/report/send/setting/(:any)'] = 'admin/module/ModuleController/autoMailReportSetting/$1';

$route['admin/module/shift/(:any)'] = 'admin/digital_twin_new/DigitalTwinNewShiftController/shiftModuleWiseView/$1';
$route['admin/module/shift/add'] = 'admin/digital_twin_new/DigitalTwinNewShiftController/shiftModuleStore';
/*end*/

$route['admin/process/flow/view'] = 'admin/audit/ChecksheetController/create_process_flow_view';
$route['admin/process/flow/create'] = 'admin/audit/ChecksheetController/process_flow_create';
$route['admin/process/flow/create/new'] = 'admin/audit/ChecksheetController/process_flow_create_new';

/* form via form new routes */


/* Alarm API */
$route['api/v2/alarm/list'] = "api/v2/AlarmControllerV2/AlarmList";
$route['api/v2/alarm/trigger/list'] = "api/v2/AlarmControllerV2/AlarmTriggerList";
$route['api/v2/alarm/trigger/detail'] = "api/v2/AlarmControllerV2/AlarmTriggerDetail";
$route['api/v2/alarm/trigger/action'] = "api/v2/AlarmControllerV2/AlarmTriggerAction";
$route['api/v2/alarm/trigger/approve'] = "api/v2/AlarmControllerV2/AlarmTriggerApprove";
/* Alarm API End */

/* Form via form work flow*/

/* end */

/* sample iot data upload */
$route['admin/iot_data_upload_list'] = 'admin/alarms/iot/IOTDataUploadController/IOTDataUpload';

$route['admin/iot_data_upload/insert/csv'] = 'admin/alarms/iot/IOTDataUploadController/IOTDataAddCSV';

/* end */

/* report flow checksheet*/

/*end*/



/* form via form infra*/

/*end*/

/* question list new*/
$route['api/v2/question/list'] = "api/v1/QuestionController/questionListV2";
/* end*/

/* count data*/
$route['api/v2/module/pendingtask/count/data'] = "api/v2/CountApiController/countDataTaskPending";
/* end*/

/* Color insert*/
$route['admin/checksheet/option/color/insert'] = 'admin/audit/ChecksheetWorkflowController/optionColorInsert';
$route['admin/checksheet/option/color/delete/(:any)'] = 'admin/audit/ChecksheetWorkflowController/optionColorDelete/$1';
/*end*/



//Practical Test 
$route['api/v2/practical/question/list'] = "api/v1/QuestionController/questionListV2PracticalTest";



/* end */

/* assign user to module */
$route['admin/module/new/assignuser'] = "admin/module/ModuleController/assignUserStore";
/* end*/

/* assign user to module */
$route['admin/module/new/assignmaterial'] = "admin/module/ModuleController/assignMaterialStore";
/* end */

/* user list responsiblity new*/

/* end */


/* Material aval qty*/
$route['api/v2/material/availableQty'] = 'api/v2/MaterialControllerApiV2/getMaterialAvalQty';
/*end */



/* ----------------- Audit Module ----------------- */

/* ---------------- Admin --------------- */
$route['admin/checksheet/list'] = 'admin/audit/ChecksheetController/checksheet_list';
$route['admin/checksheet/insert'] = 'admin/audit/ChecksheetController/checksheet_add';
$route['admin/checksheet/delete/(:any)'] = 'admin/audit/ChecksheetController/checksheetDelete/$1';
$route['admin/checksheet/clone/(:any)'] = 'admin/audit/ChecksheetController/checksheetClone/$1';
$route['admin/question/list/(:any)'] = 'admin/audit/QuestionController/questionList/$1';
$route['admin/question/list/new/(:any)'] = 'admin/audit/QuestionController/questionListNew/$1';
$route['admin/question/insert'] = 'admin/audit/QuestionController/question_add';
$route['admin/question/new/insert'] = 'admin/audit/QuestionController/question_add_new';
$route['admin/question/delete/(:any)'] = 'admin/audit/QuestionController/QuestionDelete/$1';
$route['admin/question/insert/csv'] = 'admin/audit/QuestionController/questionAddCSV';
$route['admin/question/answertype/insert'] = 'admin/audit/QuestionController/question_answertype_add';
$route['admin/question/orderchange'] = 'admin/audit/QuestionController/changeQuestionOrder';
$route['admin/questionlist/withoutanswer/(:any)'] = 'admin/audit/QuestionController/questionlistwithoutanswer/$1';
$route['admin/questionwithoutanswer/insert/csv'] = 'admin/audit/QuestionController/questionAddCSVwithoutanswer';
$route['admin/questionwithoutanswer/edit'] = 'admin/audit/QuestionController/editquestionwithoutanswer';
$route['admin/section/list'] = 'admin/audit/SectionController/sectionList';
$route['admin/section/insert'] = 'admin/audit/SectionController/section_add';
$route['admin/section/delete/(:any)'] = 'admin/audit/SectionController/SectionDelete/$1';
$route['admin/audit/list'] = 'admin/audit/AuditDatabaseController/audit_list';
$route['admin/audit/detail/(:any)'] = 'admin/audit/AuditDatabaseController/audit_detail/$1';
$route['admin/audit/auditallquestion/(:any)'] = 'admin/audit/AuditDatabaseController/audit_AllquestionIdWise/$1';
$route['admin/audit/ncreport'] = 'admin/audit/AuditDatabaseController/audit_NCReport';
$route['admin/audit/report'] = 'admin/audit/webaudit/AuditReportController/AuditReportList';
$route['admin/audit/report/pdf'] = 'admin/audit/webaudit/AuditReportController/AuditReportPDF';
$route['admin/sendaudit/report'] = 'admin/audit/webaudit/AuditReportController/SendAuditReport';
$route['admin/sendncaudit/report'] = 'admin/audit/webaudit/AuditReportController/SendNCAuditReport';
$route['admin/audit/view/(:any)'] = 'admin/audit/webaudit/AuditReportController/approverView/$1';
$route['admin/schedule/list'] = 'admin/audit/ScheduleController/schedule_list';
$route['admin/schedule/insert'] = 'admin/audit/ScheduleController/schedule_add';
$route['admin/schedule/delete/(:any)'] = 'admin/audit/ScheduleController/scheduleDelete/$1';

$route['admin/task_form/list'] = 'admin/TagsTaskformController/taskformList';
$route['admin/task_form/insert'] = 'admin/TagsTaskformController/taskforminsert';
$route['admin/task/form_field/insert'] = 'admin/TagsTaskformController/taskformfieldinsert';
$route['admin/tags/task_form/delete/(:any)'] = 'admin/TagsTaskformController/taskFormDelete/$1';
$route['admin/audit/schedule/list'] = 'admin/audit/webaudit/ScheduleDashModuleController/ScheduleList';
$route['admin/audit/draft/list'] = 'admin/audit/webaudit/AuditDraftController/MyDraftAudits';
$route['admin/audit/draft/view/(:any)'] = 'admin/audit/webaudit/AuditDraftController/MyDraftAuditsView/$1';
$route['admin/audit/schedule/v2/list'] = 'admin/audit/webaudit/ScheduleV2DashModuleController/ScheduleList';
$route['admin/checksheet/mobilepreview/(:any)'] = 'admin/audit/ChecksheetController/checksheetMobilePreview/$1';

$route['admin/checksheet/workflow/checksheetlevel/add'] = 'admin/audit/ChecksheetWorkflowController/workflow_checksheet_add';
$route['admin/checksheet/workflow/checksheetlevel/insert'] = 'admin/audit/ChecksheetWorkflowController/workflow_checksheet_store';
$route['admin/checksheet/workflow/tab'] = 'admin/audit/ChecksheetWorkflowController/workflowTab';
$route['admin/checksheet/workflow/checksheetlevel/delete/(:any)'] = 'admin/audit/ChecksheetWorkflowController/workflowChecksheetDelete/$1';

$route['admin/audit/myaudit/update/view/(:any)'] = 'admin/audit/webaudit/AuditDashModuleController/auditUpdateView/$1';
$route['admin/checksheet/option/question/add/(:any)'] = "admin/audit/CheckOptionQuestionController/optionQuestionAdd/$1";
$route['admin/checksheet/option/question/store'] = "admin/audit/CheckOptionQuestionController/optionQuestionStore";
$route['admin/checksheet/option/question/delete/(:any)'] = "admin/audit/CheckOptionQuestionController/optionQuestionDelete/$1";

$route['admin/checksheet/flow/list'] = 'admin/audit/ChecksheetController/checksheet_flow_list';
$route['admin/checksheet/flow/create'] = 'admin/audit/ChecksheetController/checksheet_flow_create';
$route['admin/checksheet/flow/store'] = 'admin/audit/ChecksheetController/checksheet_flow_store';
$route['admin/checksheet/flow/add'] = 'admin/audit/ChecksheetController/checksheetAdd';

$route['admin/checksheet/reportflow/insert'] = 'admin/audit/ChecksheetWorkflowController/reportFlowStore';
$route['admin/checksheet/reportflow/delete/(:any)'] = 'admin/audit/ChecksheetWorkflowController/reportFlowDelete/$1';

$route['admin/checksheet/main/question/assign'] = "admin/audit/QuestionController/mainQuestionAssign";

$route['admin/checksheet/optionworkflow/insert'] = 'admin/audit/ChecksheetWorkflowController/optionworkFlowStore';
$route['admin/checksheet/optionworkflow/delete/(:any)'] = 'admin/audit/ChecksheetWorkflowController/optionworkFlowDelete/$1';

$route['admin/checksheet/infra/store'] = "admin/audit/QuestionController/checksheetInfraStore";

/* ------------- End admin ---------- */

/* ---------- Web audit ---------------- */
$route['admin/audit/mychecksheet'] = 'admin/audit/webaudit/AuditDashModuleController/auditMyChecksheet';
$route['admin/audit/department/list'] = 'admin/audit/webaudit/AuditDashModuleController/auditDepartment';
$route['admin/audit/location/list'] = 'admin/audit/webaudit/AuditDashModuleController/auditLocation';
$route['admin/audit/checksheet/list'] = 'admin/audit/webaudit/AuditDashModuleController/auditChecksheet';
$route['admin/audit/question/list'] = 'admin/audit/webaudit/AuditDashModuleController/auditQuestionList';
$route['admin/audit/insert'] = 'admin/audit/webaudit/AuditDashModuleController/auditInsert';
$route['admin/audit/myaudit/list'] = 'admin/audit/webaudit/AuditDashModuleController/MyAudits';
$route['admin/audit/myaudit/view/(:any)'] = 'admin/audit/webaudit/AuditDashModuleController/MyAuditsView/$1';
$route['admin/audit/section/list'] = 'admin/audit/webaudit/AuditDashModuleController/auditSectionWiseList';
$route['admin/audit/taskbyme/list'] = 'admin/audit/webaudit/TaskDashModuleController/TaskByMeList';
$route['admin/audit/taskbyme/view/(:any)'] = 'admin/audit/webaudit/TaskDashModuleController/TaskByMeView/$1';
$route['admin/audit/taskbyme/assign_view/(:any)'] = 'admin/audit/webaudit/TaskDashModuleController/TaskByMeTaskAssignView/$1';
$route['admin/audit/taskbyme/assign/insert'] = 'admin/audit/webaudit/TaskDashModuleController/TaskByMeTaskAssignInsert';
$route['admin/audit/tasktome/list'] = 'admin/audit/webaudit/TaskDashModuleController/TaskToMeList';
$route['admin/audit/tasktome/view/(:any)'] = 'admin/audit/webaudit/TaskDashModuleController/TaskToMeView/$1';
$route['admin/audit/tasktome/assign_view/(:any)'] = 'admin/audit/webaudit/TaskDashModuleController/TaskToMeTaskAssignView/$1';
$route['admin/audit/tasktome/task/insert'] = 'admin/audit/webaudit/TaskDashModuleController/TaskToMeTaskInsert';
$route['admin/audit/approver/list'] = 'admin/audit/webaudit/ApproverAuditDashModuleController/approverList';
$route['admin/audit/approver/view/(:any)'] = 'admin/audit/webaudit/ApproverAuditDashModuleController/approverView/$1';
$route['admin/audit/approver/insert'] = 'admin/audit/webaudit/ApproverAuditDashModuleController/approverInsert';
/* -------------End -----------------------*/

/* ------------- Audit Apis -----------------*/

$route['api/v1/checksheet/list'] = "api/v1/ChecksheetController/checksheetList";
$route['api/v1/question/list'] = "api/v1/QuestionController/questionList";
$route['api/v1/checksheet/audit/insert'] = "api/v1/ChecksheetAuditController/checksheetAudit";
$route['api/v1/checksheet/audit/list'] = "api/v1/ChecksheetAuditController/checksheetAuditList";
$route['api/v1/checksheet/audit/view/(:any)'] = "api/v1/ChecksheetAuditController/checksheetAuditView/$1";
$route['api/v1/checksheet/audit/approve/list'] = "api/v1/ChecksheetAuditApproveController/checksheetAuditApproveList";
$route['api/v1/checksheet/audit/approve/view/(:any)'] = "api/v1/ChecksheetAuditApproveController/checksheetAuditApproveView/$1";
$route['api/v1/checksheet/audit/approve/insert'] = "api/v1/ChecksheetAuditApproveController/checksheetApproveInsert";
$route['api/v1/schedule/list'] = "api/v1/ScheduleController/scheduleList";
$route['api/v1/schedule/audit_status/list'] = "api/v1/ScheduleController/scheduleAuditStatusList";
$route['api/v1/checksheet/audit/task/notok_view/(:any)'] = "api/v1/ChecksheetAuditTaskController/AuditNotOkView/$1";
$route['api/v1/checksheet/audit/task/by_me'] = "api/v1/ChecksheetAuditTaskController/TaskAssignedByMe";
$route['api/v1/checksheet/audit/task/to_me'] = "api/v1/ChecksheetAuditTaskController/TaskAssignedToMe";
$route['api/v1/checksheet/audit/task/by_me_insert'] = "api/v1/ChecksheetAuditTaskController/TaskByMeInsert";
$route['api/v1/checksheet/audit/task/to_me_insert'] = "api/v1/ChecksheetAuditTaskController/TaskToMeInsert";
$route['api/v1/checksheet/audit_draft/list'] = "api/v1/ChecksheetAuditDraftController/checksheetAuditDraftList";
$route['api/v1/checksheet/audit_draft/view/(:any)'] = "api/v1/ChecksheetAuditDraftController/checksheetAuditDraftView/$1";
$route['api/v1/checksheet/audit_draft/insert'] = "api/v1/ChecksheetAuditDraftController/checksheetAuditDraft";
$route['api/v1/checksheet/audit/tempImageUpload'] = "api/v1/ChecksheetAuditController/AuditNotOkImage";
$route['api/v1/section/list'] = "api/v1/SectionController/sectionList";
$route['api/v1/audit/fetchdata'] = "api/v1/HectosFetchDataController/fetchDataList";
$route['api/v2/schedule/list'] = "api/v2/ScheduleController/scheduleList";
$route['api/v2/today/schedule/list'] = "api/v2/ScheduleController/todayScheduleList";

$route['api/v2/checksheet/audit/tempimageupload'] = "api/v1/ChecksheetAuditController/uploadTempImage";
$route['api/v2/checksheet/audit/tempimagedelete'] = "api/v1/ChecksheetAuditController/uploadTempImageDelete";

$route['api/v1/checksheet/audit/update/view/(:any)'] = 'api/v2/ChecksheetAuditViewUpdateController/AuditUpdateView/$1';
$route['api/v2/checksheet/audit/update/view/(:any)'] = 'api/v2/ChecksheetAuditViewUpdateController/AuditUpdateViewV2/$1';

$route['api/v2/checksheet/audit/detail/(:any)'] = "api/v2/ChecksheetAuditControllerV2/AuditViewNew/$1";

$route['api/v2/checksheet/audit/task/reschedule'] = "api/v1/ChecksheetAuditTaskController/TaskReschedule";

$route['api/v2/infra/skulist'] = "api/v2/InfraApiController/skuList";
$route['api/v2/infra/sitelist'] = "api/v2/InfraApiController/siteList";
$route['api/v2/infra/plantlist'] = "api/v2/InfraApiController/plantList";
$route['api/v2/infra/arealist'] = "api/v2/InfraApiController/areaList";
//vipin@07Aug2023
$route['api/v2/infra/linelist'] = "api/v2/InfraApiController/lineList";
$route['api/v2/infra/resourcelinelist'] = "api/v2/InfraApiController/resourceLineList";
$route['api/v2/infra/resourcelist'] = "api/v2/InfraApiController/resourceList";
$route['api/v2/infra/subresourcelist'] = "api/v2/InfraApiController/subresourceList";


$route['api/v2/checksheet/audit/draft/insert'] = "api/v1/ChecksheetAuditController/checksheetAuditDraftSave";

$route['api/v1/checksheet/audit/task/responsibility_list'] = "api/v1/ChecksheetAuditTaskController/TaskResponsibilityListV2";

/* -------------- End ---------------*/


/*-----------------   End Audit --------------------*/

/*------------------ Form via form --------------------*/

/*----------- Admin----------------*/
$route['admin/formviaform/main/list'] = 'admin/form_via_form/FormViaFormMainController/formViaFormMain';
$route['admin/formviaform/main/store'] = "admin/form_via_form/FormViaFormMainController/formViaFormMainStore";
// $route['admin/formviaform/main/delete/(:any)'] = 'admin/form_via_form/FormViaFormMainController/formViaFormMainDelete/$1';
$route['admin/formviaform/main/delete'] = 'admin/form_via_form/FormViaFormMainController/formViaFormMainDelete'; //@mitesh@30102024

$route['admin/formviaform/main/field/create/(:any)'] = 'admin/form_via_form/FormViaFormMainController/formViaFormMainField/$1';
$route['admin/formviaform/main/field/create/new/(:any)'] = 'admin/form_via_form/FormViaFormMainController/formViaFormMainFieldNew/$1';
$route['admin/formviaform/main/field/store'] = 'admin/form_via_form/FormViaFormMainController/formViaFormMainFieldStore';
$route['admin/formviaform/main/field/store/new'] = 'admin/form_via_form/FormViaFormMainController/formViaFormMainFieldStoreNew';
$route['admin/formviaform/main/field/delete/(:any)'] = 'admin/form_via_form/FormViaFormMainController/formViaFormMainFieldDelete/$1';
$route['admin/formviaform/main/field/orderchange/(:any)'] = 'admin/form_via_form/FormViaFormMainController/formViaFormFieldMainOrderChange/$1';
$route['admin/formviaform/main/question/assign'] = "admin/form_via_form/FormViaFormMainController/formViaFormMainQuestionAssign";
//added #vipin@27mar2023
$route['admin/formviaform/main/masking/assign'] = "admin/form_via_form/FormViaFormMainController/formViaFormMainMaskingAssign";

$route['admin/formviaform/gui/list'] = 'admin/form_via_form/FormViaFormGuiController/formViaFormGui';
$route['admin/formviaform/gui/flow-old'] = 'admin/form_via_form/FormViaFormGuiController/formViaFormGuiFlow'; //@kiran@06112023-old-url-set
$route['admin/formviaform/gui/flow/create'] = 'admin/form_via_form/FormViaFormGuiController/form_flow_create';
$route['admin/formviaform/gui/flow/create/new'] = 'admin/form_via_form/FormViaFormGuiController/form_flow_create_new';
$route['admin/form_via_form/workflowStatus'] = 'admin/form_via_form/FormViaFormGuiController/updateformStatus'; //@pravesh@24052024 - Workflow Update status

$route['admin/formviaform/sub/list'] = 'admin/form_via_form/FormViaFormSubController/formViaFormSub';
$route['admin/formviaform/sub/store'] = "admin/form_via_form/FormViaFormSubController/formViaFormSubStore";
$route['admin/formviaform/sub/delete/(:any)'] = 'admin/form_via_form/FormViaFormSubController/formViaFormSubDelete/$1';

$route['admin/formviaform/sub/field/create/(:any)'] = 'admin/form_via_form/FormViaFormSubController/formViaFormSubField/$1';
$route['admin/formviaform/sub/field/create/new/(:any)'] = 'admin/form_via_form/FormViaFormSubController/formViaFormSubFieldNew/$1';
$route['admin/formviaform/sub/field/store'] = 'admin/form_via_form/FormViaFormSubController/formViaFormSubFieldStore';
$route['admin/formviaform/sub/field/store/new'] = 'admin/form_via_form/FormViaFormSubController/formViaFormSubFieldStoreNew';
$route['admin/formviaform/sub/field/delete/(:any)'] = 'admin/form_via_form/FormViaFormSubController/formViaFormSubFieldDelete/$1';
$route['admin/formviaform/sub/field/orderchange/(:any)'] = 'admin/form_via_form/FormViaFormSubController/formViaFormFieldSubOrderChange/$1';
$route['admin/formviaform/sub/form/orderchange'] = 'admin/form_via_form/FormViaFormSubController/formViaFormSubFormOrderChange';
$route['admin/formviaform/sub/form/manage-dfd/(:any)'] = 'admin/form_via_form/DFDController/index/$1';
$route['admin/formviaform/sub/form/save-dfd'] = 'admin/form_via_form/DFDController/saveDfd';

$route['admin/formviaform/report/list'] = 'admin/form_via_form/FormViaFormReportController/reportAuditList';
$route['admin/formviaform/report/view/(:any)'] = 'admin/form_via_form/FormViaFormReportController/reportAuditView/$1';
$route['admin/formviaform/report/datewise/list'] = 'admin/form_via_form/FormViaFormDateWiseReportController/reportAuditList';
$route['admin/formviaform/report/datewise/view/(:any)'] = 'admin/form_via_form/FormViaFormDateWiseReportController/reportAuditView/$1';

$route['admin/formviaform/supplier/audit/list'] = 'admin/form_via_form/FormViaFormReportController/reportSupplierAuditList';

$route['admin/hero/supplier/audit/view/(:any)'] = 'admin/form_via_form/FormViaFormReportController/reportSupplierAuditView/$1';
$route['admin/hero/parameter/audit/show/(:any)'] = 'admin/form_via_form/FormViaFormReportController/parameterReport/$1';
$route['admin/hero/nc-summary/audit/report'] = 'admin/form_via_form/FormViaFormReportController/ncSummaryReport';
$route['admin/hero/supplier/audit/show/(:any)'] = 'admin/form_via_form/FormViaFormReportController/showSupplierAudit/$1';
$route['admin/hero/supplier/audit/pdf/(:any)'] = 'admin/form_via_form/FormViaFormReportController/report_savepdf/$1';
$route['admin/hero/supplier/audit/show/pdf/(:any)'] = 'admin/form_via_form/FormViaFormReportController/show_reportpdf/$1';

$route['admin/formviaform/supplier/audit/report/pdf_view/(:any)'] = 'admin/OpenUrlController/auditReportView/$1';
$route['admin/formviaform/consolidated/report'] = 'admin/form_via_form/FormViaFormReportController/consolidatedAuditList';
$route['admin/formviaform/consolidated/report/generate'] = 'admin/form_via_form/FormViaFormReportController/consolidatedReportGenerate';
$route['admin/formviaform/consolidated/report/view'] = 'admin/form_via_form/FormViaFormReportController/consolidatedReportView';

$route['admin/formviaform/main/generate/excel/(:any)'] = 'admin/form_via_form/FormViaFormMainController/formExcelGenerate/$1';
$route['admin/web/formviaform/main/audit/insert_excel'] = 'admin/form_via_form/webaudit/FormViaFormWebController/auditMainFormByExcel';

$route['admin/formviaform/sub/generate/excel/(:any)'] = 'admin/form_via_form/FormViaFormSubController/formExcelGenerate/$1';
$route['admin/web/formviaform/sub/audit/insert_excel'] = 'admin/form_via_form/webaudit/FormViaFormWebController/auditSubFormByExcel';

$route['admin/formviaform/question/reportflow/subform/(:any)'] = 'admin/form_via_form/FormViaFormMailFlowController/fvmFlowAssignSubform/$1';
$route['admin/formviaform/question/reportflow/assign/store/subform'] = 'admin/form_via_form/FormViaFormMailFlowController/fvmFlowAssignStoreSubform';
$route['admin/formviaform/question/reportflow/delete/subform/(:any)'] = 'admin/form_via_form/FormViaFormMailFlowController/fvmFlowDeleteSubform/$1';


$route['admin/formviaform/workflow/list/(:any)'] = 'admin/form_via_form/FormViaFormWorkFlowController/fvmWorkFlowAssign/$1';
$route['admin/formviaform/workflow/store'] = 'admin/form_via_form/FormViaFormWorkFlowController/fvmWorkFlowAssignStore';
$route['admin/formviaform/workflow/delete/(:any)'] = 'admin/form_via_form/FormViaFormWorkFlowController/fvmWorkFlowDelete/$1';


$route['admin/formviaform/mainform/infra/store'] = 'admin/form_via_form/FormViaFormMainController/fvfMainInfraStore';
$route['admin/formviaform/subform/infra/store'] = 'admin/form_via_form/FormViaFormSubController/fvfSubInfraStore';

$route['admin/formviaform/terminationflow/store'] = 'admin/form_via_form/FormViaFormWorkFlowController/terminationFlowStore';
$route['admin/formviaform/terminationflow/delete/(:any)/(:any)'] = 'admin/form_via_form/FormViaFormWorkFlowController/terminationFlowDelete/$1/$2';

$route['admin/formviaform/workflow/optioncolor/store'] = 'admin/form_via_form/FormViaFormWorkFlowController/optioncolorFlowStore';
$route['admin/formviaform/workflow/optioncolor/delete/(:any)'] = 'admin/form_via_form/FormViaFormWorkFlowController/optioncolorFlowDelete/$1';

$route['admin/formviaform/option/question/add/(:any)'] = "admin/form_via_form/FormViaFormMainQuestionOptionController/optionQuestionAdd/$1";
//vipin@04Jan2023
$route['admin/formviaform/question/external/add/(:any)/(:any)/(:any)'] = "admin/form_via_form/FormViaFormMainQuestionExternalApiController/externalApiAdd/$1/$2/$3";
$route['admin/formviaform/question/external/api/store'] = "admin/form_via_form/FormViaFormMainQuestionExternalApiController/externalApiStore/$1";
$route['admin/formviaform/question/external/api/fetch'] = "admin/form_via_form/FormViaFormMainQuestionExternalApiController/externalApiFetch";
$route['api/v3/formviaform/question/external-api-fetch'] = "api/v3/formviaform/FormExternalApiControllerApi/fetchData";
//end
$route['admin/formviaform/option/question/store'] = "admin/form_via_form/FormViaFormMainQuestionOptionController/optionQuestionStore";
$route['admin/formviaform/option/question/delete/(:any)'] = "admin/form_via_form/FormViaFormMainQuestionOptionController/optionQuestionDelete/$1";

$route['admin/formviaform/workflow/formlevel/store'] = 'admin/form_via_form/FormViaFormWorkFlowController/formlevelWorkflowStore';
$route['admin/formviaform/workflow/questionlevel/store'] = 'admin/form_via_form/FormViaFormWorkFlowController/questionlevelWorkflowStore';
$route['admin/formviaform/workflow/optionlevel/store'] = 'admin/form_via_form/FormViaFormWorkFlowController/optionlevelWorkflowStore';
$route['admin/formviaform/workflow/optionlevel/ncuser/store'] = 'admin/form_via_form/FormViaFormWorkFlowController/optionlevelNCUserWorkflowStore';
$route['admin/formviaform/workflow/optionlevel/delete/(:any)'] = 'admin/form_via_form/FormViaFormWorkFlowController/optionlevelWorkflowDelete/$1';
$route['admin/formviaform/workflow/optionlevel/ncuser/delete/(:any)'] = 'admin/form_via_form/FormViaFormWorkFlowController/optionlevelNCUserWorkflowDelete/$1';

$route['admin/formviaform/schedule/list/(:any)'] = "admin/form_via_form/FormViaFormScheduleController/scheduleCreate/$1";
$route['admin/formviaform/schedule/store'] = "admin/form_via_form/FormViaFormScheduleController/scheduleStore";
$route['admin/formviaform/schedule/delete/(:any)'] = "admin/form_via_form/FormViaFormScheduleController/scheduleDelete/$1";

$route['admin/formviaform/main/imagequestion/assign'] = 'admin/form_via_form/FormViaFormMainController/formViaFormMainImageQuestionAssign';

$route['admin/formviaform/main/field/create/new/sectionwise/(:any)'] = 'admin/form_via_form/FormViaFormMainQuestionController/formViaFormMainFieldNew/$1';
$route['admin/formviaform/main/field/store/new/sectionwise'] = 'admin/form_via_form/FormViaFormMainQuestionController/formViaFormMainFieldStoreNew';

$route['admin/formviaform/qrcode/list/(:num)'] = 'admin/form_via_form/FormViaFormQRcodeController/qrcodeList/$1';
$route['admin/formviaform/qrcode/store'] = 'admin/form_via_form/FormViaFormQRcodeController/qrcodeStore';
$route['admin/formviaform/qrcode/delete/(:num)'] = 'admin/form_via_form/FormViaFormQRcodeController/qrcodeDelete/$1';


$route['admin/formviaform/report/detailed/forms'] = "admin/form_via_form/FormViaFormReportController/reportformlist";
$route['admin/formviaform/report/detailed/mtbfreport/filter'] = "admin/form_via_form/FormViaFormReportController/mtbfReportFilter";
$route['admin/formviaform/report/detailed/form/audits/(:num)'] = "admin/form_via_form/FormViaFormReportController/reportformaudits/$1";
$route['admin/formviaform/report/detailed/ncform/audits/(:num)'] = "admin/form_via_form/FormViaFormReportController/reportncformaudits/$1";
//vipin #04Oct2023
$route['admin/formviaform/report/detailed/ncsubform/audits/(:num)'] = "admin/form_via_form/FormViaFormReportController/reportncsubformaudits/$1";
//End
$route['admin/formviaform/report/detailed/mtbfreport/(:num)'] = "admin/form_via_form/FormViaFormReportController/mtbfReport/$1";
$route['admin/formviaform/cld/detailed/report'] = "admin/form_via_form/FormViaFormReportController/cldDetailedReport";
$route['admin/formviaform/mis/detailed/report'] = "admin/form_via_form/FormViaFormReportController/MISDetailedReport";
$route['admin/formviaform/mis/detailed/report/new'] = "admin/form_via_form/FormViaFormReportController/MISDetailedReportNew";

$route['admin/formviaform/report/machineaudit/list'] = "admin/form_via_form/FormViaFormReportController/machineReportAuditList";
$route['admin/formviaform/report/machineaudit/view/(:num)'] = "admin/form_via_form/FormViaFormReportController/machineReportAuditView/$1";

$route['admin/formviaform/report/checksheetaudit/list'] = "admin/form_via_form/FormViaFormReportController/checksheetAuditList";
$route['admin/formviaform/checksheet/qa/report'] = "admin/form_via_form/FormViaFormReportController/checksheetAuditList";
# $route['admin/formviaform/production/report'] = "admin/form_via_form/FormViaFormReportController/productionReportNew";
$route['admin/formviaform/production/report'] = "admin/computervision/IOTReportControllerNew/productionReport";
$route['admin/iot/shift/production/report'] = "admin/form_via_form/FormViaFormReportController/shiftProductionReport";
$route['admin/formviaform/daily/production/report'] = "admin/form_via_form/FormViaFormReportController/dailyProductionReport";
$route['admin/formviaform/report/checksheetaudit/filter'] = "admin/form_via_form/FormViaFormReportController/checksheetAuditFilter";

$route['admin/formviaform/report/ncreport/list'] = "admin/form_via_form/FormViaFormReportController/ncReportList";
#$route['admin/formviaform/report/ncreport/list/cron'] = "admin/form_via_form/FormViaFormReportController/ncReportListCron";





$route['admin/formviaform/report/ncreport/filter'] = "admin/form_via_form/FormViaFormReportController/ncReportListFilter";

$route['admin/formviaform/report/machinehistory/list'] = "admin/form_via_form/FormViaFormReportController/machineHistoryReportList";
$route['admin/formviaform/report/machinehistory/filter'] = "admin/form_via_form/FormViaFormReportController/machineHistoryReportListFilter";

$route['admin/formviaform/report/detailed/form/audits/filter'] = "admin/form_via_form/FormViaFormReportController/reportformauditsFilter";
$route['admin/formviaform/report/detailed/form/audits/strfilter'] = "admin/form_via_form/FormViaFormReportController/strreportformauditsFilter";

$route['admin/formviaform/workflow/new/list/(:any)'] = 'admin/form_via_form/FormViaFormWorkFlowController/subFormLevelWorkflowNew/$1';
$route['admin/formviaform/workflow/new/store'] = 'admin/form_via_form/FormViaFormWorkFlowController/fvmWorkFlowAssignStoreNew';

$route['admin/formviaform/main/field/store/new/sectionwise/excelupload'] = 'admin/form_via_form/FormViaFormMainQuestionController/excelUploadMainForm';
$route['admin/formviaform/sub/field/store/new/excelupload'] = 'admin/form_via_form/FormViaFormSubController/excelUploadSubForm';

// if block route #vipin@24May2023
$route['admin/formviaform/workflow/ifblock/list/(:any)'] = 'admin/form_via_form/FormViaFormWorkFlowController/ifBlockWorkflow/$1';
$route['admin/formviaform/workflow/ifblock/store'] = 'admin/form_via_form/FormViaFormWorkFlowController/ifBlockWorkflowStoreNew';
$route['admin/formviaform/workflow/ifblock/save_user'] = 'admin/form_via_form/FormViaFormWorkFlowController/ifBlockWorkflowSaveUser';
// ##Nilesh@27112026##- - IF block condition activity log page and existence check
$route['admin/formviaform/workflow/ifblock/activity-log/(:num)/(:num)'] = 'admin/form_via_form/FormViaFormWorkFlowController/ifBlockConditionActivityLog/$1/$2';
$route['admin/formviaform/workflow/ifblock/activity-log-exists/(:num)/(:num)'] = 'admin/form_via_form/FormViaFormWorkFlowController/ifBlockConditionActivityLogExists/$1/$2';
$route['admin/formviaform/ifBlockflow/delete/(:any)'] = 'admin/form_via_form/FormViaFormWorkFlowController/ifBlockFlowDelete/$1';

/*--------------------- Web Audit -----------------*/
// $route['admin/web/formviaform/main/formlist'] = 'admin/form_via_form/webaudit/FormViaFormWebController/formViaFormMainList';//@mitesh@11092024 (OLD URL)- Move New UI to Old Working URL - Comment this
// $route['admin/web/formviaform/main/formfields/(:any)'] = 'admin/form_via_form/webaudit/FormViaFormWebController/mainFormFields/$1';//@mitesh@11092024 (OLD URL)- Move New UI to Old Working URL - Comment this
$route['admin/web/formviaform/main/formaudit/store'] = 'admin/form_via_form/webaudit/FormViaFormWebController/mainFormAuditStore';
$route['admin/web/formviaform/main/formaudit/success'] = 'admin/form_via_form/webaudit/FormViaFormWebController/mainFormAuditSuccess';
#$route['admin/web/formviaform/main/auditedforms'] = 'admin/form_via_form/webaudit/FormViaFormWebController/formViaFormMainAuditedForm';//@kiran@14072023
$route['admin/web/formviaform/main/auditedform/detail/(:any)'] = 'admin/form_via_form/webaudit/FormViaFormWebController/formViaFormMainAuditedFormDetail/$1';
$route['admin/web/formviaform/main/get-hidden-question'] = 'admin/form_via_form/webaudit/FormViaFormWebController/getHiddenQuestions';

//@mitesh@09082024-v3 Web for Audit
// $route['admin/web/formviaform/main/audit/(:any)'] = 'admin/form_via_form/webaudit/v3web/FormViaFormWebAuditNewController/mainFormFields/$1';//@mitesh@11092024 (NEW URL)- Move New UI to Old Working URL - Comment this
$route['admin/web/formviaform/main/audit/(:any)'] = 'admin/form_via_form/webaudit/FormViaFormWebController/mainFormFields/$1'; //@mitesh@11092024 (NEW URL POINTED TO OLD CONTROLLER)- Move New UI to Old Working URL - UnComment this
$route['admin/web/formviaform/main/formfields/(:any)'] = 'admin/form_via_form/webaudit/v3web/FormViaFormWebAuditNewController/mainFormFields/$1'; //@mitesh@11092024 (OLD URL POINTED TO NEW CONTROLLER)- Move New UI to Old Working URL  - UnComment this
$route['admin/web/formviaform/main/formlist'] = 'admin/form_via_form/webaudit/v3web/FormViaFormWebAuditNewController/formViaFormMainList'; //@mitesh@11092024 (OLD URL POINTED TO NEW CONTROLLER)- Move New UI to Old Working URL  - UnComment this

$route['admin/web/formviaform/get_question'] = 'admin/form_via_form/webaudit/v3web/FormViaFormWebAuditNewController/getQuestionList';
$route['admin/web/formviaform/get_question_info'] = 'admin/form_via_form/webaudit/v3web/FormViaFormWebAuditNewController/questionInfoWeb';
$route['admin/web/formviaform/get_number_html'] = 'admin/form_via_form/webaudit/v3web/FormViaFormWebAuditNewController/getNumberHtml';
$route['admin/web/formviaform/get-hidden-question'] = 'admin/form_via_form/webaudit/v3web/FormViaFormWebAuditNewController/getHiddenQuestions';
$route['admin/web/formviaform/store-audit'] = 'admin/form_via_form/webaudit/v3web/FormViaFormWebAuditNewController/mainFormAuditStore';
$route['admin/web/formviaform/delete-media'] = 'admin/form_via_form/webaudit/v3web/FormViaFormWebAuditNewController/deleteMedia';

//@mitesh@09082024-v3 Web for Audit

#WebAudit-Style4@Mitesh - 15 April 2024
$route['admin/web/formviaform/main/auditformfields/(:any)'] = 'admin/form_via_form/webaudit/v3web/FormWebAuditController/mainFormFields/$1';
$route['admin/web/formviaform/main/auditform/store'] = 'admin/form_via_form/webaudit/v3web/FormWebAuditController/mainFormAuditStore';

$route['admin/web/formviaform/tempimage/upload'] = 'admin/form_via_form/webaudit/FormViaFormWebController/tempImageUpload';

$route['admin/web/formviaform/sub/formfields/(:any)'] = 'admin/form_via_form/webaudit/FormViaFormWebController/subFormFields/$1';
$route['admin/web/formviaform/sub/formaudit/store'] = 'admin/form_via_form/webaudit/FormViaFormWebController/subFormAuditStore';
$route['admin/web/formviaform/sub/auditedform/detail/(:any)'] = 'admin/form_via_form/webaudit/FormViaFormWebController/formViaFormSubAuditedFormDetail/$1';

$route['admin/web/formviaform/main/auditedforms/approval/list'] = 'admin/form_via_form/webaudit/FormViaFormWebController/formViaFormMainAuditedFormApproval';
$route['admin/web/formviaform/main/auditedform/approval/view/(:any)'] = 'admin/form_via_form/webaudit/FormViaFormWebController/formViaFormMainAuditedFormDetailApproval/$1';
$route['admin/web/formviaform/main/auditedform/approval/store'] = 'admin/form_via_form/webaudit/FormViaFormWebController/formViaFormMainAuditedFormApprovalStore';

$route['admin/web/formviaform/main/task/accept'] = 'admin/form_via_form/webaudit/FormViaFormWebController/formviaformTaskAccept';
$route['admin/web/formviaform/task/insert'] = 'admin/form_via_form/webaudit/FormViaFormWebController/formviaformTaskInsert';
$route['admin/web/formviaform/main/todolist'] = 'admin/form_via_form/webaudit/FormViaFormWebController/formviaformTodoList';
$route['admin/web/formviaform/main/task/list'] = 'admin/form_via_form/webaudit/FormViaFormWebController/formviaformTaskList';
//vipin@20052023
$route['admin/web/formviaform/main/task/list/new'] = 'admin/form_via_form/webaudit/FormViaFormWebController/formviaformTaskListNew';
$route['admin/web/formviaform/sub/auditedform/approval/store'] = 'admin/form_via_form/webaudit/FormViaFormWebController/formViaFormSubAuditedFormApprovalStore';
$route['admin/web/formviaform/main/section/(:num)'] = 'admin/form_via_form/webaudit/FormViaFormWebController/mainformSection/$1';
$route['admin/web/formviaform/schedule'] = 'admin/form_via_form/webaudit/FormViaFormWebController/formViaFormSchedule';
$route['admin/web/formviaform/schedule/filter'] = 'admin/form_via_form/webaudit/FormViaFormWebController/formViaFormScheduleFilter';

/*------------- End web -----------*/
$route['admin/web/formviaform/sub/audits/formfields/(:any)'] = 'admin/form_via_form/webaudit/FormViaFormWebController/subFormFieldsAudit/$1';
$route['admin/web/formviaform/sub/audits/formaudit/store'] = 'admin/form_via_form/webaudit/FormViaFormWebController/subFormStoreAudit';
$route['admin/web/formviaform/sub/audited/form/detail/(:any)'] = 'admin/form_via_form/webaudit/FormViaFormWebController/formViaFormSubAuditFormDetail/$1';
/* --------------------- Api------------------------- */
$route['api/v2/formviaform/mainform/list'] = 'api/v2/FormViaFormMainControllerApi/mainFormList';
$route['api/v2/formviaform/mainform/questions'] = 'api/v2/FormViaFormMainControllerApi/mainFormQuestionsList';
$route['api/v2/formviaform/mainform/audit/insert'] = 'api/v2/FormViaFormMainControllerApi/mainFormAuditInsert';
$route['api/v2/formviaform/mainform/audit/list'] = 'api/v2/FormViaFormMainControllerApi/mainFormAuditList';
$route['api/v2/formviaform/mainform/audit/detail'] = 'api/v2/FormViaFormMainControllerApi/mainFormAuditDetail';

// secondary form api
$route['admin/web/formviaform/secondary/auditedforms/(:num)'] = 'admin/form_via_form/webaudit/FormViaFormWebController/formViaFormSecondaryAuditedForm/$1';
$route['api/v2/formviaform/secondary-forms'] = 'api/v2/FormViaFormSecondaryFormControllerApi/secondaryFormList';
$route['api/v2/formviaform/secondary-forms/audit-list'] = 'api/v2/FormViaFormSecondaryFormControllerApi/secondaryFormAuditList';



//end of secondary form api

$route['api/v2/formviaform/tempimage/upload'] = 'api/v2/FormViaFormMainControllerApi/uploadTempImage';

$route['api/v2/formviaform/subform/list'] = 'api/v2/FormViaFormSubControllerApi/subFormList';
$route['api/v2/formviaform/subform/questions'] = 'api/v2/FormViaFormSubControllerApi/subFormQuestionsList';
$route['api/v2/formviaform/subform/audit/insert'] = 'api/v2/FormViaFormSubControllerApi/subFormAuditInsert';
$route['api/v2/formviaform/subform/audit/list'] = 'api/v2/FormViaFormSubControllerApi/subFormAuditList';
$route['api/v2/formviaform/subform/audit/detail'] = 'api/v2/FormViaFormSubControllerApi/subFormAuditDetail';

$route['api/v2/formviaform/subform/audit/detail/new'] = 'api/v2/FormViaFormSubControllerApi/subFormAuditDetailNew';

$route['api/v2/formviaform/mainform/approval/list'] = 'api/v2/FormViaFormMainControllerApi/myApprovals';
$route['api/v2/formviaform/mainform/approval/submit'] = 'api/v2/FormViaFormMainControllerApi/fvmAuditApprove';
$route['api/v2/formviaform/dashboard/count/list'] = 'api/v2/FormViaFormDashboardControllerApi/dashboardCountList';
$route['api/v2/formviaform/dashboard/tag/graph'] = 'api/v2/FormViaFormDashboardControllerApi/tagWiseGraph';
$route['api/v2/formviaform/dashboard/graph/list'] = 'api/v2/FormViaFormDashboardControllerApi/dashboardGraphList';
$route['api/v2/formviaform/dashboard/tabular/list'] = 'api/v2/FormViaFormDashboardControllerApi/dashboardTabularList';

$route['api/v2/formviaform/mainform/audit/detail/new'] = 'api/v2/FormViaFormMainControllerApi/mainFormAuditDetailNew';
$route['api/v2/formviaform/task/list'] = 'api/v2/FormViaFormTaskControllerApi/taskList';
$route['api/v2/formviaform/task/detail'] = 'api/v2/FormViaFormTaskControllerApi/taskDetail';
$route['api/v2/formviaform/task/submit'] = 'api/v2/FormViaFormTaskControllerApi/taskSubmit';
$route['api/v2/formviaform/subform/approval/submit'] = 'api/v2/FormViaFormSubControllerApi/fvmSubAuditApprove';
$route['api/v2/formviaform/subform/audit/detail/new/stepwise'] = 'api/v2/FormViaFormSubControllerApi/subFormAuditDetailStepWiseNew';
$route['api/v2/formviaform/subform/audit-detail-qrcode'] = 'api/v2/FormViaFormSubControllerApi/auditDetailQRCode';

$route['api/v2/formviaform/mainform/audit/todo/list'] = "api/v2/FormViaFormMainControllerApi/mainFormAuditTodoList";

$route['api/v2/formviaform/schedule/list'] = "api/v2/FormViaFormScheduleControllerApi/scheduleList";
$route['api/v2/formviaform/schedule/not-planned-mark'] = "api/v2/FormViaFormScheduleControllerApi/scheduleMarkedNotPlanned";

$route['api/v2/formviaform/mainform/questions/new'] = 'api/v2/FormViaFormMainControllerApi/mainFormQuestionsListV2';

$route['api/v2/formviaform/mainform/section/list'] = 'api/v2/FormViaFormMainSectionWiseControllerApi/mainFormSectionList';
$route['api/v2/formviaform/mainform/questions/new/sectionwise'] = 'api/v2/FormViaFormMainSectionWiseControllerApi/mainFormQuestionsListSectionV3';
$route['api/v2/formviaform/mainform/audit/insert/sectionwise'] = 'api/v2/FormViaFormMainSectionWiseControllerApi/mainformInsertSectionWise';

$route['api/v2/formviaform/mainform/audit/insert/repeatsection'] = 'api/v2/FormViaFormMainSectionWiseControllerApi/mainformInsertRepeatSection';
$route['api/v2/formviaform/mainform/audit/detail/new/repeatsection'] = 'api/v2/FormViaFormMainSectionWiseControllerApi/mainFormAuditDetailNewRepeat';

$route['api/v2/formviaform/task/accept/submit'] = 'api/v2/FormViaFormTaskControllerApi/taskAcceptSubmit';

$route['api/v2/formviaform/mainform/detail/(:num)'] = 'api/v2/FormViaFormMainControllerApi/formDetail/$1';

$route['api/v2/formviaform/subform/questions/new'] = 'api/v2/FormViaFormSubControllerApi/subFormQuestionsListNew';
$route['api/v2/formviaform/subform/audit/detail/new/stepwisenew'] = 'api/v2/FormViaFormSubControllerApi/subFormAuditDetailStepWiseNewV2';

/*------------------- End Form via form */
/* Outlook Api */
$route['api/v1/login/outlook'] = "api/v1/UserController/outlookLogin";

/* Super Apis */
$route['api/v1/login'] = "api/v1/UserController/login";
$route['api/v1/signup'] = "api/v1/SignupController/signUp";
$route['api/v1/login/gmail'] = "api/v1/UserController/gmailLogin"; //gmail login
$route['api/v1/logout'] = "api/v1/UserController/logout";
/* end */

/* Super urls admin */
$route['admin/company/register'] = 'admin/company/CompanyController/UserCompanyRegister';
$route['admin/company/list'] = 'admin/company/CompanyController/companyList';
$route['admin/company/list/in-active'] = 'admin/company/CompanyController/companyListInActive';
$route['admin/company/resource/view'] = 'admin/company/CompanyController/companyResourcesList';
$route['admin/company/resource/list'] = 'admin/company/CompanyController/companyResourcesListNew';
$route['admin/company/changeStatus'] = 'admin/company/CompanyController/changeStatus';
$route['admin/company/job/list'] = 'admin/company/CompanyController/companyJobList';
$route['admin/company/cron/job/list'] = 'admin/company/CronJobsController/jobList';
$route['admin/company/cron/job/log'] = 'admin/company/CronJobsController/jobLog';
$route['admin/company/email/log'] = 'admin/company/CronJobsController/mailList';
$route['admin/company/job/add'] = 'admin/company/CompanyController/addJobs';
$route['admin/company/job/view'] = 'admin/company/CompanyController/jobView';
$route['admin/company/job/type/add'] = 'admin/company/CompanyController/addJobType';
$route['admin/company/user/list'] = 'admin/company/CompanyController/companyUserList';
//$route['admin/company/in-active/delete'] = 'admin/company/CompanyController/deleteCompanyData'; //@mitesh@29102024 - Delete inactive company //@kiran@31082026#deleteCompanyData - Disable delete company data functionality

//route for industries
$route['admin/industry/list'] = 'admin/company/CompanyController/industryList';
$route['admin/industry/add'] = 'admin/company/CompanyController/addIndustry';
$route['admin/industry/delete'] = 'admin/company/CompanyController/deleteIndustry';


//route create for app users
$route['admin/company/app/user/list'] = 'admin/company/CompanyController/companyAppUserList';
/* end */

$route['admin/formviaform/report/detailed/form/straudits/(:num)'] = "admin/form_via_form/FormViaFormReportController/strreportformaudits/$1";

$route['admin/formviaform/report/detailed/form/iframeaudits/(:num)'] = "admin/form_via_form/FormViaFormReportController/reportformauditsiframe/$1";
$route['admin/formviaform/report/detailed/form/mttr/(:num)'] = "admin/form_via_form/FormViaFormReportController/reportformauditsmttr/$1";
$route['admin/formviaform/report/form/mttr/(:num)'] = "admin/form_via_form/FormViaFormReportController/reportformmttr/$1";

$route['admin/formviaform/tabularreport/(:num)'] = "admin/form_via_form/FormViaFormReportController/tabularreportforaudits/$1";
$route['admin/formviaform/tabular/breakdownopen/(:num)'] = "admin/form_via_form/FormViaFormReportController/tabularreportbreakdownopen/$1";

$route['admin/formviaform/tabular/breakdownclosed/(:num)'] = "admin/form_via_form/FormViaFormReportController/tabularreportbreakdownclosed/$1";
$route['admin/formviaform/tabular/breakdownabove/(:num)'] = "admin/form_via_form/FormViaFormReportController/tabularbreakdownabove/$1";


/* kiran  */
$route['admin/formviaform/report/audit/delete'] = 'admin/form_via_form/FormViaFormReportController/deleteFormAudit'; //@mitesh@30102024 - Converted to post method and remvoved get parameter from url
$route['admin/formviaform/report/audit/multipledelete'] = 'admin/form_via_form/FormViaFormReportController/deleteMultipleAuditData'; //@shraddha@27052024
$route['admin/module/new/assignreport'] = 'admin/module/ModuleController/assignReport';
/* end */

/*form_vai_form dashboard url*/
$route['admin/dashboard/form_via_form/form/list'] = 'admin/form_via_form/DashboardFormViaFormController/dashboardFormviaformList';
$route['admin/dashboard/form_via_form/form/audit/(:num)'] = "admin/form_via_form/DashboardFormViaFormController/reportformaudits/$1";
$route['admin/dashboard/formviaform/report/detailed/form/audits/(:num)'] = "admin/form_via_form/DashboardFormViaFormController/dashboardreportsubformwise/$1";
/*end*/

/* tabular report */
$route['admin/dashboard/tabular/report'] = "admin/form_via_form/TabularController/tabularReport";
$route['admin/dashboard/tabular/report/view/(:any)'] = "admin/form_via_form/TabularController/tabularReportView/$1";
/*end*/

/*form via form dashboard checksheet */
$route['admin/dashboard/report/checksheetaudit/list'] = "admin/form_via_form/DashboardFormViaFormController/DashboardchecksheetAuditList";
/*end*/

/* Sub form hide question */
$route['admin/formviaform/sub/option/question/add/(:any)'] = "admin/form_via_form/FormViaFormSubQuestionOptionController/optionQuestionAdd/$1";
$route['admin/formviaform/sub/option/question/store'] = "admin/form_via_form/FormViaFormSubQuestionOptionController/optionQuestionStore";
$route['admin/formviaform/sub/option/question/delete/(:any)'] = "admin/form_via_form/FormViaFormSubQuestionOptionController/optionQuestionDelete/$1";

/* end */

/* Scheduling report */
$route['admin/formviaform/report/schedulingreport'] = 'admin/form_via_form/FormViaFormReportController/schedulingReport';
/* end */

/* Area report flow */
$route['admin/formviaform/question/reportflow/assign/area/store'] = "admin/form_via_form/FormViaFormMailFlowController/fvfmAreaFlowStore";
$route['admin/formviaform/question/reportflow/area/delete/(:num)'] = "admin/form_via_form/FormViaFormMailFlowController/fvfmAreaFlowDelete/$1";
/* end*/

/* Form via form new reports : 09072021 */
$route['admin/formviaform/report/mttr'] = 'admin/form_via_form/FormViaFormReportController/mttrReport';
$route['admin/formviaform/report/mttr/filter'] = 'admin/form_via_form/FormViaFormReportController/mttrReportFilter';
$route['admin/formviaform/report/sectionperformance'] = 'admin/form_via_form/FormViaFormReportController/sectionPerformanceReport';
$route['admin/formviaform/report/sectionperformance/filter'] = 'admin/form_via_form/FormViaFormReportController/sectionPerformanceReportFilter';
$route['admin/formviaform/report/summaryreport'] = 'admin/form_via_form/FormViaFormReportController/summaryreportReport';
$route['admin/formviaform/report/summaryreport/filter'] = 'admin/form_via_form/FormViaFormReportController/summaryreportReportFilter';
$route['admin/formviaform/report/scoringreport'] = 'admin/form_via_form/FormViaFormReportController/scoringReport';
$route['admin/formviaform/report/scoringreport/filter'] = 'admin/form_via_form/FormViaFormReportController/scoringReportFilter';
/* end */

/* Form display resouce add */
$route['admin/formviaform/main/question/displayresource'] = "admin/form_via_form/FormViaFormMainController/displayResource";
/* end */

/*IOT Report*/
$route['admin/iot/audit/report'] = 'admin/alarms/iot/IOTReportController/IOTReportList';
$route['admin/iot/performance/audit/report'] = 'admin/alarms/iot/IOTReportController/IOTPerformanceReportList';
$route['admin/iot/audit/custom/report/(:num)'] = 'admin/alarms/iot/IOTReportController/IOTCustomReportList/$1';
$route['admin/iot/spc/audit/report'] = 'admin/alarms/iot/IOTReportController/IOTSPCReportList';
$route['admin/iot/consumption/audit/report'] = 'admin/alarms/iot/IOTReportController/consumptionReport';
$route['admin/iot/batch/audit/report'] = 'admin/alarms/iot/IOTReportController/IOTBatchReportList';
$route['admin/iot/spc/multiple/audit/report'] = 'admin/alarms/iot/IOTReportController/IOTSPCMultipleReportList';
$route['admin/iot/performance/multiple/audit/report'] = 'admin/alarms/iot/IOTReportController/IOTPerformanceMultipleReportList';
$route['admin/audit/iot/performance/report'] = 'admin/alarms/iot/IOTReportController/performanceReport';
$route['admin/iot/shift/dashboard/report'] = 'admin/alarms/iot/IOTReportController/shiftDashboardReport';
$route['admin/iot/hourly/running/report'] = 'admin/alarms/iot/IOTReportController/hourlyRunningtimeReport';
$route['admin/iot/hourly/cycle/report'] = 'admin/alarms/iot/IOTReportController/hourlyCycleReport';
$route['admin/iot/shift/dashboard'] = 'admin/alarms/iot/IOTReportController/dashboardShift';
$route['admin/water/balancing/dashboard'] = 'admin/alarms/iot/IOTReportController/waterBalancingDashboard';
/*end*/

/* Digital twin module wise */
$route['admin/digital/twin/modulwise'] = "admin/settings/digital_twin/DigitaltwinModulewiseController/digitaltwinModulewise";
/* end */

/* Form via form web audit new features 20-07-21*/
$route['admin/web/formviaform/findmaterialqty'] = 'admin/form_via_form/webaudit/FormViaFormWebController/findMaterialQty';
$route['admin/web/formviaform/infra/plantlist'] = 'admin/form_via_form/webaudit/FormViaFormWebController/infraPlantlist';
$route['admin/web/formviaform/infra/arealist'] = 'admin/form_via_form/webaudit/FormViaFormWebController/infraArealist';
$route['admin/web/formviaform/infra/resourcelist'] = 'admin/form_via_form/webaudit/FormViaFormWebController/infraResourcelist';
$route['admin/web/formviaform/infra/subresourcelist'] = 'admin/form_via_form/webaudit/FormViaFormWebController/infraSubResourcelist';
/* end*/

/* Digital area mapping */
$route['admin/digitaltwin/areamapping/store'] = "admin/settings/digital_twin/DigitaltwinController/areaMappingStore";
/* end */

/* IOT **/
$route['admin/iot/resource/list/(:any)'] = 'admin/computervision/ComputerVisionController/iotResourcePerformance/$1';
$route['api/v1/iot/resource/list'] = 'api/v1/IotController/getCompanyIoTCompatibleResources';
$route['admin/iot/raw/data/report'] = 'admin/computervision/IOTReportControllerNew/rowReport';
$route['admin/iot/on/change/report'] = 'admin/computervision/ComputerVisionController/onChangeReport';
$route['admin/iot/raw/production/report'] = 'admin/computervision/IOTReportControllerNew/processReport';
$route['admin/iot/performance/formula/report'] = 'admin/computervision/IOTReportControllerNew/formulaReport';
$route['admin/iot/raw/production/hourly/report'] = 'admin/alarms/iot/IOTReportController/iotHoulyProcessReport';
$route['admin/iot/raw/production/shift/wise/report'] = 'admin/alarms/iot/IOTReportController/iotShiftWiseProduction';
$route['admin/iot/boolean/tag/report'] = 'admin/computervision/ComputerVisionController/BooleanTagDataReportList';

$route['admin/iot/up/time/report'] = 'admin/computervision/ComputerVisionController/upTimeReport';
$route['admin/iot/down/time/report'] = 'admin/computervision/ComputerVisionController/downTimeReport';

$route['admin/iot/resources/boolean/report'] = 'admin/computervision/ComputerVisionController/booleanMultiResourceReport';
$route['admin/iot/boolean/hourly/report'] = 'admin/computervision/ComputerVisionController/booleanHourlyReportList';
$route['admin/iot/hourly/production/report'] = 'admin/computervision/ComputerVisionController/hourlyProductionReport';
$route['admin/iot/hourly/downtime/report'] = 'admin/computervision/ComputerVisionController/hourlyDowntimeReport';

/*Oee Report */
$route['admin/oee/production/mis/report'] = 'admin/computervision/ThingsConnectReportController/productionMISReport';
$route['admin/oee/production/mis/report-filter'] = 'admin/computervision/ThingsConnectReportController/productionMISReportFilter';
$route['admin/oee/textile/production/mis/report'] = 'admin/computervision/ThingsConnectReportController/textileMISReport';
$route['admin/oee/textile/production/mis/daily/report'] = 'admin/computervision/ThingsConnectReportController/textileDailyMISReport';
$route['admin/iot/production/mis/daily/report'] = 'admin/computervision/ThingsConnectReportController/dailyMISReport';
$route['admin/iot/row/consumption/report'] = 'admin/computervision/ThingsConnectReportController/iotConsumptionReport';
$route['admin/iot/row/hourly/consumption/report'] = 'admin/computervision/ThingsConnectReportController/iotConsumptionReportHourly';
$route['admin/iot/production/multi/resource/daily/report'] = 'admin/computervision/ThingsConnectReportController/multiMISReport';
$route['admin/performance/shift/wise-report'] = 'admin/computervision/ThingsConnectReportController/shiftMISReport';
$route['admin/iot/tex/production/multi/resource/report'] = 'admin/computervision/ThingsConnectReportController/texMultiMISReport';
$route['admin/plan/production/mis/report'] = 'admin/computervision/ThingsConnectReportController/plan_production';
$route['admin/iot/production/sku/report'] = 'admin/computervision/ThingsConnectReportController/skuPlanProductionReport';
$route['admin/iot/tex/production/sku/report'] = 'admin/computervision/ThingsConnectReportController/texSKUReport';
/*end*/

/* Form area qrcodes */
$route['admin/formviaform/areaqrcode/list/(:num)'] = 'admin/form_via_form/FormViaFormAreaQRcodeController/areaQrcodeList/$1';
$route['admin/formviaform/areaqrcode/store'] = 'admin/form_via_form/FormViaFormAreaQRcodeController/areaQrcodeStore';
$route['admin/formviaform/areaqrcode/delete/(:num)'] = 'admin/form_via_form/FormViaFormAreaQRcodeController/AreaQrcodeDelete/$1';
/* end*/

/* Report Column Dynamic*/
$route['admin/settings/reportcolumndynamic/(:num)'] = "admin/settings/reportcolumndynamic/ReportColumnDynamicController/columnDynamicList/$1";
$route['admin/settings/reportcolumndynamic/store'] = "admin/settings/reportcolumndynamic/ReportColumnDynamicController/columnDynamicStore";
$route['admin/settings/reportcolumndynamic/columndefault/store'] = "admin/settings/reportcolumndynamic/ReportColumnDynamicController/columnDefaultStore";
/* End */


/* Dynamic Label new #vipin@19102023 */
$route['admin/dynamiclabelnew'] = 'admin/settings/dynamicLabeling/NewDynamicLabelingController/LabelAdd';
$route['admin/dynamiclabelnew/store'] = 'admin/settings/dynamicLabeling/NewDynamicLabelingController/LabelStore';
$route['admin/dynamiclabelnew/dynamiclabelstore'] = 'admin/settings/dynamicLabeling/NewDynamicLabelingController/LabelDynamicStore';
/* END */

/* Form via form count query*/
$route['api/v2/formviaform/counts'] = "api/v2/CountApiController/fvfCounts";
/* end */

/* Form via form scheduling status report */
$route['admin/formviaform/report/schedulingstatusreport'] = 'admin/form_via_form/FormViaFormReportController/schedulingStatusReport';
$route['admin/formviaform/report/schedulingstatusreport/filter'] = 'admin/form_via_form/FormViaFormReportController/schedulingStatusReportFilter';
$route['admin/formviaform/report/schedulingstatusreport/view/(:num)'] = 'admin/form_via_form/FormViaFormReportController/schedulingStatusReportView/$1';
/* end */

/* IT admin Audit Delete*/
$route['admin/settings/audit/list'] = "admin/settings/SettingController/auditListDeleteOption";
$route['admin/settings/audit/list/filter'] = "admin/settings/SettingController/auditListDeleteOptionFilter";
/* End */

//iot cronjob
$route['admin/iot/cron'] = "admin/settings/cronJob/CronJobController/cronJobPlcData";
$route['admin/iot/batch/alarm/cron'] = "admin/settings/cronJob/CronJobController/batchAlaram";
$route['admin/iot/test/cron'] = "admin/settings/cronJob/CronJobController/cronJobTest";
$route['admin/iot/raw/data/movement'] = "admin/settings/cronJob/CronJobController/rawDataMovement";
$route['admin/iot/raw/data/dashboard/movement'] = "admin/settings/cronJob/CronJobController/rawDatatoDashboardMovement";
$route['admin/iot/raw/data/dashboard/transform'] = "admin/settings/cronJob/CronJobController/rawDatatoDashboarTransform";
$route['admin/iot/raw/data/movement/boolean'] = "admin/settings/cronJob/CronJobController/rawDataMovementForBoolean";
$route['admin/iot/raw/data/movement/boolean/new'] = "admin/settings/cronJob/CronJobController/rawDataMovementForBooleanNew";
$route['admin/iot/raw/data/movement/countbool'] = "admin/settings/cronJob/CronJobController/rawDataMovementForCountbool";
$route['admin/iot/raw/countbool/machine-wise'] = "admin/settings/cronJob/CronJobController/rawToCountBoolMachineWise";
$route['admin/iot/raw/transform/countbool'] = "admin/settings/cronJob/CronJobController/rowToCountBool";
$route['admin/cron/job/send'] = 'admin/settings/cronJob/CronJobController/sendDynamicCronJobReport';
$route['admin/cron/job/update/floattable/data'] = 'admin/settings/cronJob/CronJobController/updateFloattableData';
$route['admin/cron/job/countbool/toquarter'] = 'admin/settings/cronJob/CronJobController/countboolToQuarterTransform';
$route['admin/cron/job/send/super/dashboard'] = 'admin/settings/cronJob/CronJobController/sendSuperDashboard';
$route['admin/cron/job/send/super/daily/dashboard'] = 'admin/settings/cronJob/CronJobController/sendSuperDashboardDaily';
$route['admin/super/dashboard/report/view'] = 'admin/settings/cronJob/CronJobController/superDashboardView';
$route['admin/cron/job/send/machine/offline/list'] = 'admin/settings/cronJob/CronJobController/sendOfflineMachineReport';
$route['admin/cron/job/send/machine/offline/alert'] = 'admin/settings/cronJob/CronJobController/sendOfflineMachineAlert';
$route['admin/cron/job/transfer/data/nasik'] = 'admin/settings/cronJob/CronJobController/transferNasikData';
$route['admin/cron/job/transfer/data/cop'] = 'admin/settings/cronJob/CronJobController/transferCOPData';
$route['admin/cron/cop/data/transfer'] = 'admin/settings/cronJob/CronJobController/cop_data_transfer';
$route['admin/cron/job/send/ttat/data/report'] = 'admin/settings/cronJob/CronJobController/ttatDataReportSend';
$route['admin/cron/job/send/ttat/trip/report'] = 'admin/settings/cronJob/CronJobController/ttatTripReportSend';
$route['admin/cron/job/send/mom/meeting/report'] = 'admin/settings/cronJob/CronJobController/momMeetingReport';
$route['amdin/cron/job/plan/production/store'] = 'admin/settings/cronJob/CronJobController/storePlanProduction';
$route['amdin/cron/job/plan/production/update'] = 'admin/settings/cronJob/CronJobController/updatePlanProduction';
$route['admin/cron/job/plan/production/update'] = 'admin/settings/cronJob/CronJobController/get_production';
// $route['admin/plan/production/data/transfer'] = 'admin/settings/cronJob/CronJobController/planProductionTransfer';
$route['admin/cron/job/actual/actual/insert'] = 'admin/settings/cronJob/CronJobController/actualInsert';
$route['admin/cron/job/planned/audit/insert'] = 'admin/settings/cronJob/CronJobController/plannedInsert';
$route['admin/cron/job/production/multi/daily/report/send'] = 'admin/settings/cronJob/CronJobController/dailyReportSend';
$route['admin/cron/job/procedure/plan/send'] = 'admin/settings/cronJob/CronJobController/procedurePlan';
$route['admin/cron/job/procedure/plc/calculate'] = 'admin/settings/cronJob/CronJobController/plcCalculation';
$route['admin/cron/job/procedure/plc/sku/calculate'] = 'admin/settings/cronJob/CronJobController/plcSKUCalculation';
$route['admin/cron/job/send/mis/production/report'] = 'admin/settings/cronJob/CronJobController/misProductionReportSend';
$route['admin/cron/job/transfer/amli/data'] = 'admin/settings/cronJob/CronJobController/amliDataTransfer';

$route['admin/iot/dashboard/new'] = 'admin/iot/WebDashboardController/dashboard';
$route['admin/dashboard/iot'] = 'admin/DashboardController/iotDashboardKpi';
$route['admin/dashboard/iot/dashboard'] = 'admin/DashboardController/iotDashboard';
$route['admin/dashboard/iot/linespeed'] = 'admin/computervision/ComputerVisionController/lineSpeedTable';
$route['admin/dashboard/iot/view'] = 'admin/DashboardController/allTypeGraphFilter';
$route['admin/dashboard/iot/graph/view'] = 'admin/DashboardController/unitGraphZoom';
$route['admin/iot/combined/graph/zoom'] = 'admin/DashboardController/zoom_combined_graph';

$route['admin/spc/dashboard'] = 'admin/DashboardController/spcDashboard';

/* Form via form closure report */
$route['admin/formviaform/report/closuretime-formreport'] = 'admin/form_via_form/FormViaFormReportController/closureTimeFormReport';
$route['admin/formviaform/report/closuretime-formreport/filter'] = 'admin/form_via_form/FormViaFormReportController/closureTimeFormReportFilter';
$route['admin/formviaform/report/closuretime-taskreport'] = 'admin/form_via_form/FormViaFormReportController/closureTimeTaskReport';
$route['admin/formviaform/report/closuretime-taskreport/filter'] = 'admin/form_via_form/FormViaFormReportController/closureTimeTaskReportFilter';
/* end */

/* Clone form */
$route['admin/formviaform/form/clone/(:num)'] = 'admin/form_via_form/FormViaFormCloneFormController/cloneForm/$1';
//$route['admin/formviaform/form/clone-checksheet'] = 'admin/form_via_form/FormViaFormCloneFormController/cloneChecksheet';
/* End */

//@kiran@21012025
//$route['admin/formviaform/form/clone-checksheet'] = 'admin/form_via_form/FormCloneNewController/cloneFormNew'; //@kiran@20072026 - Line commented to use new workflow clone controller
$route['admin/formviaform/form/clone-checksheet'] = 'admin/form_via_form/FormWorkflowCloneController/cloneChecksheet'; //@kiran@20072026 - Line added to use new workflow clone controller
$route['admin/formviaform/form/clone-users'] = 'admin/form_via_form/FormWorkflowCloneController/getUsersList'; //@kiran@20072026 - Line added to use new workflow clone controller
$route['admin/formviaform/form/bulk-convert-workflow-versions'] = 'admin/form_via_form/FormWorkflowCloneController/bulkConvertWorkflowVersions'; //@mitesh@21082026#WorkflowIntegerVersionBulk
$route['admin/formviaform/form/bulk-clone-npd'] = 'admin/form_via_form/FormWorkflowBulkNpdCloneController/run'; //@mitesh@05102026#NpdBulkClone
//end

/* Form via form Advanced MTBF report */
$route['admin/formviaform/report/mtbfadvanced'] = 'admin/form_via_form/FormViaFormReportController/mtbfAdvanced';
$route['admin/formviaform/report/mtbfadvanced/filter'] = 'admin/form_via_form/FormViaFormReportController/mtbfAdvancedFilter';
/* end */

/* FVF Task remainder cronjob*/
$route['cronjob/formviaform/task/remainder'] = "admin/form_via_form/FormViaFormCronJobController/taskRemainder";
$route['admin/formviaform/cronsetting/store'] = "admin/form_via_form/FormViaFormGuiController/cronjobSetting";
/* End */

/* FVF NC Mail cronjob #vipin@05042023 */
$route['cronjob/formviaform/nc/mail'] = "admin/form_via_form/FormViaFormCronJobController/ncMail";
$route['cronjob/formviaform/nc/escalation'] = "admin/form_via_form/FormViaFormCronJobController/ncMailEscalation";
/* End */

// overdue reminder #vipin@06042023
$route['cronjob/formviaform/overdue/reminder'] = "admin/form_via_form/FormViaFormCronJobController/overdueReminder";


$route['admin/iot/dashboard/view'] = "admin/settings/cronJob/CronJobController/dashboardiOTiFrame";

/* Schedule maintenance report */
$route['admin/formviaform/report/schedulemaitenance'] = 'admin/form_via_form/FormViaFormReportController/scheduleMaintenanceReport';
$route['admin/formviaform/report/schedulemaitenance/filter'] = 'admin/form_via_form/FormViaFormReportController/scheduleMaintenanceReportFilter';
/* end */

/* Form via formRe-schedule Task */
$route['api/v2/formviaform/task/reschedule'] = 'api/v2/FormViaFormTaskControllerApi/taskReScheduleSubmit';
/* End */

/* Report Column Dynamic - 170921 */
$route['admin/settings/dynamiclabel/(:num)'] = "admin/settings/dynamicLabeling/DynamicLabelingNewController/labelDynamicList/$1";
$route['admin/settings/dynamiclabel/store'] = "admin/settings/dynamicLabeling/DynamicLabelingNewController/labelDynamicStore";
$route['admin/settings/dynamiclabel/labeldefault/store'] = "admin/settings/dynamicLabeling/DynamicLabelingNewController/labelDefaultStore";
$route['api/v2/dynamiclabels'] = "api/v2/DynamicLabelingApiController/dynamicLabels";
/* End */


$route['api/v2/alarm/trigger/closure'] = "api/v2/AlarmControllerV2/AlarmTriggerClosure";
$route['api/v1/alarm/list'] = "api/v1/IotController/alarmList";

/* Notification list api*/
$route['api/v2/notification/list'] = "api/v2/NotificationControllerApi/notificationList";
/* end */

/* Things Connect Performance */
$route['admin/things/connect/sku'] = 'admin/computervision/ThingsConnectController/dashboardThingsConnectSKU';
$route['api/v2/things/connect/store'] = "api/v2/ThingsConnectController/skuStore";
$route['admin/things/connect/schedule'] = 'admin/computervision/ThingsConnectController/thingsConnectSchedule';
$route['api/v2/things/connect/schedule/store'] = "api/v2/ThingsConnectController/scheduleStore";
$route['admin/things/connect/schedule/view'] = 'admin/computervision/ThingsConnectController/thingsConnectScheduleView';
$route['admin/things/connect/schedule/detail/view'] = 'admin/computervision/ThingsConnectController/thingsConnectScheduleDetailView';

$route['api/v2/things/connect/dashboard/graph'] = 'api/v2/ThingsConnectDashboardController/dashboardGraph';
/* End */

/* OPD Module*/
$route['admin/dashboard/opd'] = 'admin/opd/OPDDashboardController/dashboard';
$route['admin/opd/setting'] = 'admin/opd/OPDDashboardController/opdSetting';
$route['admin/opd/bmw/form'] = 'admin/opd/BMWController/bmwList';
$route['admin/opd/bmw/form/add'] = 'admin/opd/BMWController/bmwAdd';
$route['admin/opd/bmw/form/print'] = 'admin/opd/BMWController/formPrint';
$route['admin/opd/employee/visit/(:any)'] = 'admin/opd/OPDDashboardController/employeeVisit/$1';
$route['admin/opd/patients/list'] = 'admin/opd/OPDDashboardController/patientList';
$route['admin/opd/department/report'] = 'admin/opd/OPDDashboardController/departmentReport';
$route['admin/opd/user/visits/report'] = 'admin/opd/OPDDashboardController/userVisitsReport';
$route['admin/opd/medicine/report'] = 'admin/opd/OPDDashboardController/madecineReport';
$route['admin/opd/employee/bulk/upload'] = 'admin/opd/OPDDashboardController/bulkUploadEmp';
$route['admin/opd/employee/list'] = 'admin/opd/OPDDashboardController/employeeList';
/* End*/

/* Draft delete api */
$route['api/v2/formviaform/draft/delete'] = "api/v2/FormViaFormMainControllerApi/draftDelete";
/* end */

/* Audit edit checksheet report */
$route['admin/formviaform/mainaudit/edit/action'] = 'admin/form_via_form/FormViaFormReportController/auditMainEditAction';
$route['admin/formviaform/subaudit/edit/action'] = 'admin/form_via_form/FormViaFormReportController/auditSubEditAction';
/* end */

/* FVF answer attachement */
$route['api/v2/formviaform/tempfile/upload'] = 'api/v2/FormViaFormMainControllerApi/uploadTempFile';

$route['admin/web/formviaform/tempfile/upload'] = 'admin/form_via_form/webaudit/FormViaFormWebController/tempFileUpload';
/* end */

/* FVF schedule weekly report*/
$route['admin/formviaform/report/scheduleweekly'] = 'admin/form_via_form/FormViaFormReportController/scheduleWeeklyCleaningReport';
$route['admin/formviaform/report/scheduleweekly/filter'] = 'admin/form_via_form/FormViaFormReportController/scheduleWeeklyCleaningReportFilter';
/* end */

/* Form via form cronjob schedule remainder*/
$route['cronjob/formviaform/schedule/remainder'] = "admin/form_via_form/FormViaFormCronJobController/scheduleRemainder";
/* end */

/* IOT whatsup msg Cronjob*/
$route['cronjob/iot/whatsup/triggerpush'] = "admin/settings/cronJob/CronJobController/whatsupCronTriggerPush";
/* End */

/* Cronjob fvf mail flow report */
$route['cronjob/formviaform/audit/mailflowreport'] = "admin/form_via_form/FormViaFormCronJobController/cronjobMailFlowReport";
/* end */

/* Cronjob fvf Cleaning & Disinfection Report */
$route['cronjob/formviaform/audit/week/report/send'] = "admin/settings/cronJob/CronJobController/sendWeekReport";
/* end */

/* Cronjob fvf target date over reminder */
$route['cronjob/formviaform/audit/task/targetdateoverdue'] = "admin/form_via_form/FormViaFormCronJobController/taskTargetDateOverReminder";
/* end */

/* SAML SSO login callback*/
$route['login-saml/callback'] = "admin/user/google/GoogleLoginNewController/samlCallback";
/*end*/

/* Form via form file audit*/
$route['admin/formviaform/digitalaudit/add/(:any)'] = "admin/form_via_form/FormViaFormDigitalAuditController/digitalAudit/$1";
$route['admin/formviaform/digitalaudit/store'] = "admin/form_via_form/FormViaFormDigitalAuditController/digitalAuditStore";
/* end*/

/*IOT Dashboard Api*/
$route['api/v2/iot/boolean/dashboard/list'] = "api/v2/IOTDashboardApiController/booleanDataList";
$route['api/v2/iot/resource/topfill/kpi/list'] = "api/v2/IOTDashboardApiController/resourceTopFill";
/*end*/

/* Auto answer hidequestion */
$route['admin/web/formviaform/auto-answer/hide-question'] = 'admin/form_via_form/webaudit/FormViaFormWebController/hideQueAutoAnswer';
/* end */

/* schedule remark */
$route['api/v2/formviaform/schedule/remarkstore'] = 'api/v2/FormViaFormScheduleControllerApi/scheduleRemarkSubmit';
/* end */

/* Sub form color */
$route['admin/formviaform/workflow/subformcolor/store'] = 'admin/form_via_form/FormViaFormWorkFlowController/subformcolorFlowStore';
$route['admin/formviaform/workflow/subformcolor/delete/(:any)'] = 'admin/form_via_form/FormViaFormWorkFlowController/subformcolorFlowDelete/$1';
/* end */

/* schedule remark add web */
$route['admin/web/formviaform/schedule/remarkstore'] = 'admin/form_via_form/webaudit/FormViaFormWebController/scheduleRemarkStore';
/* end */

$route['api/v1/login/apple'] = "api/v1/UserController/appleLogin"; //apple login

/* NC users add*/
$route['admin/formviaform/mainform/ncusers/store'] = "admin/form_via_form/FormViaFormMainQuestionController/ncuserStore";
/* end */

/* NC Monitor users add*/
$route['admin/formviaform/mainform/ncmonitorusers/store'] = "admin/form_via_form/FormViaFormMainQuestionController/ncmonitoruserStore";
/* end */


/* Cronjob Push notification for form users */
$route['cronjob/formviaform/audit/formusers/pushnotifiy'] = "admin/form_via_form/FormViaFormCronJobController/cronjobAuditPushNotify";
/* end */

/* Audit form style check : kiran*/
$route['admin/module/settings/audit-form-style-add/(:num)'] = 'admin/module/ModuleController/audit_formstyle/$1';
$route['admin/module/settings/audit-form-style-store'] = 'admin/module/ModuleController/audit_formstyle_store';
/* end */


$route['admin/web/formviaform/open/file/upload'] = 'admin/form_via_form/webaudit/FormViaFormWebOpenUrlNewController/tempFileUpload';
$route['api/v2/formviaform/open/file/upload'] = 'api/v2/FormViaFormMainControllerApi/uploadOpenFile';
$route['admin/web/formviaform/open/image/upload'] = 'admin/form_via_form/webaudit/FormViaFormWebOpenUrlNewController/tempImageUpload';
$route['api/v2/formviaform/open/image/upload'] = 'api/v2/FormViaFormMainControllerApi/uploadOpenImage';


/* Performance Report Config: Nilesh*/
$route['admin/module/performance/report/setting/(:num)'] = 'admin/module/ModuleController/performanceReportSetting/$1';
/*end*/

/* FVF audit special barcode scan */
$route['api/v2/formviaform/mainform/audit/barcode-detail'] = 'api/v2/FormViaFormMainSectionWiseControllerApi/auditBarcodeDetail';
/* end */

/* TTAT dfos */

$route['admin/ttat/dashboard'] = 'admin/ttat/DashboardTTATController/dashboard';
$route['admin/ttat/dashboard/filter'] = 'admin/ttat/DashboardTTATController/dashboardTripTableFilter';

$route['admin/ttat/trucks'] = 'admin/ttat/TruckController/list';
$route['admin/ttat/truck/add'] = 'admin/ttat/TruckController/add';
$route['admin/ttat/truck/store'] = 'admin/ttat/TruckController/store';
$route['admin/ttat/truck/delete/(:num)'] = 'admin/ttat/TruckController/delete/$1';
$route['admin/ttat/truck/map-truck-devices/view'] = 'admin/ttat/TruckController/truck_device_view';
$route['admin/ttat/truck/map-truck-devices/store'] = 'admin/ttat/TruckController/device_map_store';
$route['admin/ttat/truck/map-truck-devices/delete'] = 'admin/ttat/TruckController/device_map_delete';

$route['admin/ttat/devices'] = 'admin/ttat/DeviceController/list';
$route['admin/ttat/device/add'] = 'admin/ttat/DeviceController/add';
$route['admin/ttat/device/store'] = 'admin/ttat/DeviceController/store';
$route['admin/ttat/device/delete/(:num)'] = 'admin/ttat/DeviceController/delete/$1';

$route['admin/ttat/trips'] = 'admin/ttat/TripController/list';
$route['admin/ttat/trip/add'] = 'admin/ttat/TripController/add';
$route['admin/ttat/trip/store'] = 'admin/ttat/TripController/store';
$route['admin/ttat/trip/delete/(:num)'] = 'admin/ttat/TripController/delete/$1';

$route['cronjob/ttat/devicelatlong/store'] = "admin/ttat/CronjobTTATController/latlongCronjob";
$route['cronjob/ttat/send-notification/vehicle-alert'] = "admin/ttat/CronjobTTATController/vehicle_alert";

$route['admin/ttat/report/trips'] = 'admin/ttat/ReportController/tripReport';
$route['admin/ttat/report/truck-monitoring'] = 'admin/ttat/ReportController/truckMonitoringReport';
$route['admin/ttat/report/alarm-closures'] = 'admin/ttat/ReportController/alarmClosureReport';

$route['admin/ttat/alarms/(:num)'] = 'admin/ttat/AlarmController/add/$1';
$route['admin/ttat/alarms/store'] = 'admin/ttat/AlarmController/store';
$route['admin/ttat/alarms/delete/(:num)'] = 'admin/ttat/AlarmController/delete/$1';

$route['admin/ttat/web/my-alarms'] = 'admin/ttat/webaudit/TTAT_AlarmWebController/myAlarms';
$route['admin/ttat/web/my-alarm/notifications/(:num)'] = 'admin/ttat/webaudit/TTAT_AlarmWebController/myNotifications/$1';
$route['admin/ttat/web/my-alarm/notifications-close-view'] = 'admin/ttat/webaudit/TTAT_AlarmWebController/alarmClosureView';
$route['admin/ttat/web/my-alarm/notifications-close-store'] = 'admin/ttat/webaudit/TTAT_AlarmWebController/alarmClosureStore';

$route['api/v2/ttat/alarms'] = 'api/v2/TTAT_AlarmControllerApi/list_alarms';
$route['api/v2/ttat/alarm/notifications'] = 'api/v2/TTAT_AlarmControllerApi/list_notifications';
$route['api/v2/ttat/alarm/notifications/closure-store'] = 'api/v2/TTAT_AlarmControllerApi/notificationClosureStore';
$route['api/v2/ttat/alarm/notifications/closure-detail'] = 'api/v2/TTAT_AlarmControllerApi/notificationClosureDetail';

/* end */

/* MOM New - 29-03-2022 */
$route['admin/formviaform/custom-report-audit-list'] = 'admin/form_via_form/FormViaFormReportController/reportAuditCeatCustomList';
$route['admin/formviaform/custom-report-audit/view'] = 'admin/form_via_form/FormViaFormReportController/reportAuditCeatCustomAuditView';
$route['admin/formviaform/custom-report-audit-view-list'] = 'admin/form_via_form/FormViaFormReportController/reportAuditCeatCustomListDetail';
$route['admin/formviaform/custom-report-audit-detail/view'] = 'admin/form_via_form/FormViaFormReportController/reportAuditCeatCustomAuditViewDetail';

$route['admin/dashboard/mom'] = 'admin/mom/DashboardMomController/dashboard';

$route['admin/mom/user-groups'] = 'admin/mom/UsergroupMomController/list';
$route['admin/mom/user-group/add'] = 'admin/mom/UsergroupMomController/add';
$route['admin/mom/user-group/store'] = 'admin/mom/UsergroupMomController/store';
$route['admin/mom/user-group/delete/(:num)'] = 'admin/mom/UsergroupMomController/delete/$1';

$route['admin/mom/projects'] = 'admin/mom/ProjectMomController/list';
$route['admin/mom/project/add'] = 'admin/mom/ProjectMomController/add';
$route['admin/mom/project/store'] = 'admin/mom/ProjectMomController/store';
$route['admin/mom/project/delete/(:num)'] = 'admin/mom/ProjectMomController/delete/$1';

$route['admin/mom/web/meetings'] = 'admin/mom/webaudit/MeetingWebController/list';
$route['admin/mom/web/meeting/add'] = 'admin/mom/webaudit/MeetingWebController/add';
$route['admin/mom/web/meeting/store'] = 'admin/mom/webaudit/MeetingWebController/store';
$route['admin/mom/web/meeting/delete/(:num)'] = 'admin/mom/webaudit/MeetingWebController/meetingDelete/$1';

$route['admin/mom/web/meetings/calendar'] = 'admin/mom/webaudit/MeetingWebController/calendarView';
$route['admin/mom/web/meetings/calendar-filter'] = 'admin/mom/webaudit/MeetingWebController/calendarFilter';

$route['admin/mom/web/meetings/closure/(:num)'] = 'admin/mom/webaudit/MeetingClosureWebController/add/$1';
$route['admin/mom/web/meetings/closure/store'] = 'admin/mom/webaudit/MeetingClosureWebController/store';
$route['admin/mom/web/meetings/cancel/store'] = 'admin/mom/webaudit/MeetingClosureWebController/cancelStore';

$route['admin/mom/reports/meetings-weekly'] = 'admin/mom/MomReportController/meetingsWeekly';
$route['admin/mom/reports/meetings-weekly/filter'] = 'admin/mom/MomReportController/meetingsWeeklyFilter';

$route['api/v2/mom/user-groups'] = 'api/v2/MeetingControllerApi/usergroups';
$route['api/v2/mom/projects'] = 'api/v2/MeetingControllerApi/projects';
$route['api/v2/mom/meetings/store'] = 'api/v2/MeetingControllerApi/meetingStore';
$route['api/v2/mom/meetings'] = 'api/v2/MeetingControllerApi/meetings';
$route['api/v2/mom/calendar/my-meetings'] = 'api/v2/MeetingControllerApi/myMeetingsCalendar';
$route['api/v2/mom/meeting/closure-data'] = 'api/v2/MeetingControllerApi/closureData';
$route['api/v2/mom/meeting/closure/store'] = 'api/v2/MeetingControllerApi/closureStore';
$route['api/v2/mom/meeting/cancel/store'] = 'api/v2/MeetingControllerApi/cancelStore';

/* end */

/* map area user*/
$route['admin/user/maparea/store'] = 'admin/user/UserController/mapAreaStore';
$route['admin/user/map/plant/store'] = 'admin/user/UserController/mapPlantStore';
/* end */

/* Subform multiple audit */

$route['admin/formviaform/sub/allow-multiple-store'] = 'admin/form_via_form/FormViaFormSubController/allowMultipleAuditStore';

//routes_added
$route['admin/formviaform/sub/ncform'] = 'admin/form_via_form/FormViaFormSubController/ncformStore';
//routes_added

$route['admin/web/formviaform/subform/audits/(:num)/(:num)'] = "admin/form_via_form/webaudit/FormViaFormWebController/subformAudits/$1/$2";

$route['api/v3/formviaform/subform/audit/list'] = 'api/v2/FormViaFormSubControllerApi/subFormAuditListNew';

/* end */

/* Cronjob Meeting Remainder */
$route['cronjob/mom/meetings/remainder'] = 'admin/settings/cronJob/CronJobController/meetingsRemainder';
/* end*/

/* TTAT stock */
$route['admin/ttat/stocks'] = 'admin/ttat/StockUpdateController/add';
$route['admin/ttat/stocks/store'] = 'admin/ttat/StockUpdateController/store';
/* end */

/* Trigger alarm list new */
$route['api/v2/trigger/list'] = "api/v1/IotController/triggerListV2";
/* end*/

/* New dynamic labels */
$route['admin/dynamiclabel/new'] = 'admin/settings/dynamicLabeling/DynamicLabelingNewController/LabelAddNew';
$route['admin/dynamiclabel/new/store'] = 'admin/settings/dynamicLabeling/DynamicLabelingNewController/LabelStoreNew';
/* end dynamic label */

/* service tickets */
$route['admin/service/tickets'] = "admin/service_ticket/ServiceTicketController/list";
$route['admin/service/tickets/closure-store'] = "admin/service_ticket/ServiceTicketController/closeTicket";

$route['api/v2/service/tickets'] = 'api/v2/ServiceTicketApiController/serviceTickets';
$route['api/v2/service/tickets/store'] = 'api/v2/ServiceTicketApiController/serviceTicketStore';
/* end */

/* FVF ESG custom report */
$route['admin/formviaform/report/esg-custom'] = 'admin/form_via_form/FormViaFormEsgMonitoringReportController/esgCustomReport';
$route['admin/formviaform/report/esg-custom-filter'] = 'admin/form_via_form/FormViaFormEsgMonitoringReportController/esgCustomReportFilter';
$route['admin/formviaform/main/question/esg-form-flag'] = 'admin/form_via_form/FormViaFormMainQuestionController/isEsgFormFlag';
#$route['admin/formviaform/report/esg-complied'] = 'admin/form_via_form/FormViaFormEsgMonitoringReportController/esgCompliedReport';
#$route['admin/formviaform/report/esg-complied-filter'] = 'admin/form_via_form/FormViaFormEsgMonitoringReportController/esgCompliedReportFilter';
$route['admin/formviaform/report/esg-aggregate'] = 'admin/form_via_form/FormViaFormEsgMonitoringReportController/esgAggregateReport';
/* end */


/*routes_added subhanshu */
$route['admin/formviaform/main/question/section-wise-flag'] = 'admin/form_via_form/FormViaFormMainQuestionController/isSequenceWiseAuditFlag';
$route['admin/formviaform/main/question/enable-signature-flag'] = 'admin/form_via_form/FormViaFormMainQuestionController/isEnableSignatureFlag';
$route['admin/formviaform/main/question/section-wise-audit'] = 'admin/form_via_form/FormViaFormMainQuestionController/isEnableSectionWiseFlag';
$route['admin/formviaform/main/question/hira-checksheet'] = 'admin/form_via_form/FormViaFormMainQuestionController/isEnableHiraCheckSheetFlag';
$route['admin/formviaform/main/question/ncclose-mandatory'] = 'admin/form_via_form/FormViaFormMainQuestionController/isEnableNcCloseMandatoryFlag';

/*Reason Master*/
$route['admin/reason/master'] = 'admin/reason_master/ReasonMasterController/addRejectionReason';
$route['admin/reason/master/csv_upload'] = 'admin/reason_master/ReasonMasterController/reasonMasterCSV';
$route['admin/station/master/add'] = 'admin/reason_master/ReasonMasterController/addStationMaster';
$route['admin/reason/master/downtime/reason/add'] = 'admin/reason_master/ReasonMasterController/addDowntimeReason';
$route['admin/reason/master/downtime/reason/csv_upload'] = 'admin/reason_master/ReasonMasterController/addDowntimeCSV';
$route['admin/model/add'] = 'admin/reason_master/ReasonMasterController/addModel';
$route['admin/model/qr/pdf'] = 'admin/reason_master/ReasonMasterController/modelQRPDF';
$route['admin/model/bulk/upload'] = 'admin/reason_master/ReasonMasterController/modelBulkUpload';
$route['admin/model/bulk/upload-new'] = 'admin/reason_master/ReasonMasterController/modelBulkUploadNew';
$route['admin/model/insert/csv'] = 'admin/reason_master/ReasonMasterController/uploadModelCSV';
$route['admin/model/interlock-mapping'] = 'admin/reason_master/ReasonMasterController/interLockMapping';
//vipin@28Sep2023
$route['admin/department/master/add'] = 'admin/reason_master/ReasonMasterController/addDepartmentMaster';
/*api*/
$route['api/v2/reason/master/store'] = "api/v2/ReasonMasterApiController/reasonStore";

/*end */
// public url 
$route['admin/iot/production/super/dashboard'] = "admin/form_via_form/FormViaFormWebController/superDashboard";

/* FVF schedule report */
$route['admin/formviaform/report/pm-schedule'] = 'admin/form_via_form/FormViaFormReportController/pmScheduleReport';
$route['admin/formviaform/report/pm-schedule-filter'] = 'admin/form_via_form/FormViaFormReportController/pmScheduleReportFilter';
/* end */
// pm compliance report
$route['admin/formviaform/report/pm-compliance'] = 'admin/form_via_form/ScheduleReportController/pmComplianceReport';
// end

/* Question Info view */
$route['api/v2/formviaform/mainform/question-info'] = "api/v2/FormViaFormMainSectionWiseControllerApi/questionInfoView";
$route['admin/web/formviaform/webaudit/mainform/question-info'] = 'admin/form_via_form/webaudit/FormViaFormWebController/questionInfoWeb';
/* end */

/* Answer Edit functionality */

$route['admin/web/formviaform/webaudit/mainform/audit-edit-view'] = 'admin/form_via_form/webaudit/FormViaFormWebController/auditEditView';
$route['admin/web/formviaform/webaudit/mainform/audit-edit-store'] = 'admin/form_via_form/webaudit/FormViaFormWebController/auditEditStore';

$route['api/v2/formviaform/mainform/answer-data-view'] = "api/v2/FormViaFormMainControllerApi/answerDataEditView";
$route['api/v2/formviaform/mainform/answer-data-store'] = "api/v2/FormViaFormMainControllerApi/answerDataEditStore";
/* end */

/* Clone audit */
$route['admin/web/formviaform/main/audit-clone/(:num)/(:num)'] = "admin/form_via_form/webaudit/FormViaFormWebController/cloneAuditView/$1/$2";
/* end */

/* Audit date change*/
$route['admin/formviaform/report/edit-audit-date'] = "admin/form_via_form/FormViaFormReportController/auditDateChangeStore";
/* end */

/* PLC latlong open url */
$route['admin/plc/latlong-view'] = 'admin/OpenUrlController/plcLatlongView';
/* end */

/* Sub resource csv */
$route['admin/subresource/csv/store'] = 'admin/settings/infra/infraSettings/SubResourceController/subresourceCSVStore';
/* end*/

/* setup infra new page*/
$route['admin/formviaform/main/field/setup-infra/(:num)'] = 'admin/form_via_form/FormViaFormMainController/fvfMainInfraView/$1';
/* end */

/* @shraddha@28052024 - setup infra new page/design */
// Site infra
$route['admin/formviaform/main/field/setup-infra-new/delete/(:num)'] = 'admin/form_via_form/setup-infra/SetupInfraController/deleteSetupInfra/$1';
$route['admin/formviaform/main/field/setup-infra-new/enable-infra'] = 'admin/form_via_form/setup-infra/SetupInfraController/enableSetupInfra';

$route['admin/formviaform/main/field/setup-infra-new/(:num)'] = 'admin/form_via_form/setup-infra/SetupInfraController/fvfMainInfraView/$1';
$route['admin/formviaform/main/field/setup-infra-new/store'] = 'admin/form_via_form/setup-infra/SetupInfraController/siteInfraStore';
// @maulik@12072024 - store proxy date and sku
$route['admin/formviaform/main/field/setup-infra/store'] = 'admin/form_via_form/setup-infra/SetupInfraController/infraDetailStore';
// end

// Plant Infra
$route['admin/formviaform/main/field/setup-infra-new-plant/(:num)/(:num)'] = 'admin/form_via_form/setup-infra/SetupInfraController/getAllPlantBySiteId/$1/$2';
$route['admin/formviaform/main/field/setup-infra-new/store-plant'] = 'admin/form_via_form/setup-infra/SetupInfraController/storePlantInfra';

// Area Infra
$route['admin/formviaform/main/field/setup-infra-new-area/(:num)/(:num)'] = 'admin/form_via_form/setup-infra/SetupInfraController/getAllAreaByPlantId/$1/$2';
$route['admin/formviaform/main/field/setup-infra-new/store-area'] = 'admin/form_via_form/setup-infra/SetupInfraController/storeAreaInfra';

// Line Infra
$route['admin/formviaform/main/field/setup-infra-new-line/(:num)/(:num)'] = 'admin/form_via_form/setup-infra/SetupInfraController/getAllLinesByAreaId/$1/$2';
$route['admin/formviaform/main/field/setup-infra-new/store-line'] = 'admin/form_via_form/setup-infra/SetupInfraController/storeLineInfra';

// Resource Infra
$route['admin/formviaform/main/field/setup-infra-new-area-resource/(:num)/(:num)'] = 'admin/form_via_form/setup-infra/SetupInfraController/getAllResourcesByAreaId/$1/$2';
$route['admin/formviaform/main/field/setup-infra-new-line-resource/(:num)/(:num)'] = 'admin/form_via_form/setup-infra/SetupInfraController/getAllResourcesByLineId/$1/$2';
$route['admin/formviaform/main/field/setup-infra-new/store-resource'] = 'admin/form_via_form/setup-infra/SetupInfraController/storeResourceInfra';
$route['admin/formviaform/main/field/setup-infra-new/add-resource-question'] = 'admin/form_via_form/setup-infra/SetupInfraController/addResourceQuestion'; //@shraddha31052024

// Sub Resource Infra
$route['admin/formviaform/main/field/setup-infra-new-subresource/(:num)/(:num)'] = 'admin/form_via_form/setup-infra/SetupInfraController/getAllSubResourcesByResourceId/$1/$2';
$route['admin/formviaform/main/field/setup-infra-new/store-subresource'] = 'admin/form_via_form/setup-infra/SetupInfraController/storeSubResourceInfra';
$route['admin/formviaform/main/field/setup-infra-new/add-subresource-question'] = 'admin/form_via_form/setup-infra/SetupInfraController/addSubResourceQuestion'; //@shraddha31052024
/* End of shraddha code */

/* Aggregator module */
$route['admin/dashboard/aggregator'] = 'admin/form_via_form/AggregatorController/aggregateDashboard';
$route['admin/dashboard/aggregator-filter'] = 'admin/form_via_form/AggregatorController/aggregateDashboardFilter';
$route['admin/dashboard/aggregator-filter-intensityarea'] = 'admin/form_via_form/AggregatorController/aggregateDashboardIntensityFilter';
$route['admin/dashboard/parameter-chart-filter'] = 'admin/form_via_form/AggregatorController/parameterChartFilter';
$route['admin/dashboard/aggregator-filter-intensityarea-new'] = 'admin/form_via_form/AggregatorController/aggregateDashboardIntensityFilterNew';
$route['admin/dashboard/parameter-chart-filter-new'] = 'admin/form_via_form/AggregatorController/parameterChartFilterNew';
/* End of Shraddha code */

/* Question section screen new */
//@mitesh@06072026#sub_section - Optional parent_section_id route for sub-section listing/create under a main section
$route['admin/formviaform/main/field/sections/(:num)/(:num)'] = 'admin/form_via_form/FormViaFormMainQuestionController/mainSections/$1/$2';
$route['admin/formviaform/main/field/sections/(:num)'] = 'admin/form_via_form/FormViaFormMainQuestionController/mainSections/$1';
$route['admin/formviaform/main/field/sections-questions/(:num)/(:num)'] = 'admin/form_via_form/FormViaFormMainQuestionController/mainSectionQuestionsNew/$1/$2';
/*Vipin #31Oct2023*/
$route['admin/formviaform/main/field/sections-questions/new-old/(:num)/(:num)'] = 'admin/form_via_form/FormViaFormMainQuestionController/mainSectionQuestionsOld/$1/$2';
$route['admin/formviaform/main/sections-store'] = 'admin/form_via_form/FormViaFormMainQuestionController/mainSectionStore';
$route['admin/formviaform/main/field/store/sectionwise/new'] = 'admin/form_via_form/FormViaFormMainQuestionController/formViaFormNewMainFieldStore';

$route['admin/formviaform/main/sections-question-information-store'] = 'admin/form_via_form/FormViaFormMainQuestionController/mainSectionQuestionInformationStore';


$route['admin/formviaform/main/sections-nc-label-store'] = 'admin/form_via_form/FormViaFormMainQuestionController/mainSectionNcLabelStore';

$route['admin/formviaform/main/field/section-delete/(:num)'] = 'admin/form_via_form/FormViaFormMainQuestionController/mainSectionDelete/$1';
/* end */

/* Hide question insert cron */
$route['cronjob/formviaform/hide-question-insert'] = 'admin/form_via_form/FormViaFormCronJobController/hideQuestionInsertCron';
$route['cronjob/formviaform/esg-yearly/hide-question-insert'] = 'admin/form_via_form/FormViaFormCronJobController/hideQuestionYearlyInsert';
/* end */

/* Detele account api*/
$route['api/v1/user/delete-account'] = "api/v1/UserController/deleteUserAccount";
/* End */

/* Map area approver */
$route['admin/digitaltwin/area_approver/store'] = "admin/settings/digital_twin/DigitaltwinController/mapAreaApproverStore";
/* end */

/* Cronjob fvf approval stage1 */
$route['cronjob/formviaform/audit/approver-mail'] = "admin/form_via_form/FormViaFormCronJobController/cronjobMailApprovers";
/* end */

/* Cronjob fvf schedule remainder */
$route['cronjob/formviaform/schedule/remaining-audit-remainder'] = "admin/form_via_form/FormViaFormCronJobController/cronjobScheduleRemainingAudit";
/* end */

/* fresh sync esg */
$route['admin/formviaform/report/esg-fresh-sync'] = 'admin/form_via_form/FormViaFormEsgMonitoringReportController/freshSyncEsg';
/* end */

/* send pm schedule report mail */
$route['admin/formviaform/pm-schedule-report/send-excel-mail'] = 'admin/form_via_form/FormViaFormReportController/pmScheduleReportMail';
/* end */

/* Checksheet gallery */
$route['admin/formviaform/main/checksheet-gallery/(:num)'] = 'admin/form_via_form/FormViaFormMainController/checksheetGallery/$1';
$route['admin/formviaform/main/checksheet-gallery-store'] = 'admin/form_via_form/FormViaFormMainController/checksheetGalleryStore';
$route['admin/formviaform/main/checksheet-gallery-delete'] = 'admin/form_via_form/FormViaFormMainController/checksheetGalleryDelete';
/* end */

$route['admin/formviaform/main/checksheet-control/(:num)'] = 'admin/form_via_form/FormViaFormMainQuestionController/checksheetControl/$1';
/* Checksheet Tags */
$route['admin/formviaform/main/global-tag-store'] = 'admin/form_via_form/FormViaFormMainController/checksheetTagStore';
/* end */

/* Checksheet mpcp flag */
$route['admin/formviaform/main/global-mpcpe-flag-store'] = 'admin/form_via_form/FormViaFormMainController/checksheetMpCpInfoStore';
/* end */

/* Task Hold to Release*/
$route['api/v2/formviaform/task/release/submit'] = 'api/v2/FormViaFormTaskControllerApi/taskReleaseSubmit';
$route['admin/web/formviaform/main/task/release'] = 'admin/form_via_form/webaudit/FormViaFormWebController/formviaformTaskRelease';
/* end */

/* Form Data By Unique Number */
$route['admin/web/formviaform/main/scan-unique-number'] = 'admin/form_via_form/webaudit/FormViaFormWebController/scanUniqueNumberView';
$route['admin/web/formviaform/main/scan-unique-number-submit'] = 'admin/form_via_form/webaudit/FormViaFormWebController/scanUniqueNumberSubmit';
/* end */

/* NC approve */
$route['api/v2/formviaform/task/nc-approve-submit'] = 'api/v2/FormViaFormMainControllerApi/fvmNCApprove';
$route['admin/web/formviaform/main/task/nc-approve'] = 'admin/form_via_form/webaudit/FormViaFormWebController/ncApproveStore';
/* NC end */

/* iot form submission */
$route['admin/web/resource/audit/fields/(:any)'] = 'admin/audit/resource_audit/ResourceAuditWebController/resourceAudit/$1';
/*end*/

/* Digital twin new*/

$route['admin/digital-twin-new/users'] = 'admin/digital_twin_new/DigitalTwinNewUserController/digitalTwinUsers';
$route['admin/digital-twin-new/users-filter'] = 'admin/digital_twin_new/DigitalTwinNewUserController/usersFilter';
$route['admin/digital-twin-new/users-add'] = 'admin/digital_twin_new/DigitalTwinNewUserController/userAddView';
$route['admin/digital-twin-new/show-log/(:num)'] = 'admin/digital_twin_new/DigitalTwinNewUserController/showUserLog/$1';//@mitesh@02042025#UserLog

//route_added
$route['admin/digital-twin-new/subusers'] = 'admin/digital_twin_new/DigitalTwinNewUserController/digitalTwinSubUsers';
$route['admin/digital-twin-new/subusers-filter'] = 'admin/digital_twin_new/DigitalTwinNewUserController/SubUsersFilter';
$route['admin/subuser/delete-subuser'] = 'admin/user/UserController/deleteSubUser';
$route['admin/subuser/delete/(:any)'] = 'admin/user/UserController/subUserDelete/$1';

$route['admin/digital-twin-new/subusers-add'] = 'admin/digital_twin_new/DigitalTwinNewUserController/subUserAddView';

$route['admin/digital-twin-new/machines'] = 'admin/digital_twin_new/DigitalTwinNewMachineController/digitalTwinMachines';
$route['admin/digital-twin-new/machines-filter'] = 'admin/digital_twin_new/DigitalTwinNewMachineController/machinesFilter';
$route['admin/digital-twin-new/machines-add'] = 'admin/digital_twin_new/DigitalTwinNewMachineController/machineAddView';
$route['admin/digital-twin-new/machines/machine-add-store'] = 'admin/digital_twin_new/DigitalTwinNewMachineController/machineInsert';

$route['admin/digital-twin-new/materials'] = 'admin/digital_twin_new/DigitalTwinNewController/digitalTwinMaterials';
$route['admin/digital-twin-new/materials-filter'] = 'admin/digital_twin_new/DigitalTwinNewController/materialFilter';
$route['admin/digital-twin-new/materials-delete/(:num)'] = 'admin/digital_twin_new/DigitalTwinNewController/materialDelete/$1';
$route['admin/digital-twin-new/materials-add'] = 'admin/digital_twin_new/DigitalTwinNewController/materialAddView';
$route['admin/digital-twin-new/materials/material-add-store'] = 'admin/digital_twin_new/DigitalTwinNewController/materialInsert';

$route['admin/digital-twin-new/areas'] = 'admin/digital_twin_new/DigitalTwinNewMachineController/digitalTwinAreas';
$route['admin/digital-twin-new/areas-filter'] = 'admin/digital_twin_new/DigitalTwinNewMachineController/areasFilter';
$route['admin/digital-twin-new/areas-add'] = 'admin/digital_twin_new/DigitalTwinNewMachineController/areaAddView';
$route['admin/digital-twin-new/areas/area-add-store'] = 'admin/digital_twin_new/DigitalTwinNewMachineController/areaInsert';
$route['admin/digital-twin-new/area-delete/(:num)'] = 'admin/digital_twin_new/DigitalTwinNewMachineController/areaDelete/$1';

// Add Line in digital Twin #vipin
$route['admin/digital-twin-new/lines'] = 'admin/digital_twin_new/DigitalTwinNewMachineController/digitalTwinLines';
$route['admin/digital-twin-new/lines-filter'] = 'admin/digital_twin_new/DigitalTwinNewMachineController/linesFilter';
$route['admin/digital-twin-new/line-delete/(:num)'] = 'admin/digital_twin_new/DigitalTwinNewMachineController/lineDelete/$1';
$route['admin/digitaltwin/linemapping/store'] = "admin/settings/digital_twin/DigitaltwinController/lineMappingStore";
$route['admin/web/formviaform/infra/linelist'] = 'admin/form_via_form/webaudit/FormViaFormWebController/infraLinelist';
$route['admin/web/formviaform/infra/resourcelinelist'] = 'admin/form_via_form/webaudit/FormViaFormWebController/infraResourceLinelist';
# $route['admin/digital-twin-new/areas-add'] = 'admin/digital_twin_new/DigitalTwinNewMachineController/areaAddView';
# $route['admin/digital-twin-new/areas/area-add-store'] = 'admin/digital_twin_new/DigitalTwinNewMachineController/areaInsert';

//end

$route['admin/digital-twin-new/sap'] = 'admin/digital_twin_new/DigitalTwinNewController/digitalTwinSap';
$route['admin/digital-twin-new/sap-filter'] = 'admin/digital_twin_new/DigitalTwinNewController/sapFilter';
$route['admin/digital-twin-new/sap-add'] = 'admin/digital_twin_new/DigitalTwinNewController/sapAddView';
$route['admin/digital-twin-new/sap-add-store'] = 'admin/digital_twin_new/DigitalTwinNewController/sapInsert';
$route['admin/digital-twin-new/sap-delete/(:num)'] = 'admin/digital_twin_new/DigitalTwinNewController/sapDelete/$1';

$route['admin/digital-twin-new/bot'] = 'admin/digital_twin_new/DigitalTwinNewController/digitalTwinBot';
$route['admin/digital-twin-new/bot-filter'] = 'admin/digital_twin_new/DigitalTwinNewController/botFilter';
$route['admin/digital-twin-new/bot-add'] = 'admin/digital_twin_new/DigitalTwinNewController/botAddView';
$route['admin/digital-twin-new/bot-add-store'] = 'admin/digital_twin_new/DigitalTwinNewController/botInsert';
$route['admin/digital-twin-new/bot-delete/(:num)'] = 'admin/digital_twin_new/DigitalTwinNewController/botDelete/$1';

$route['admin/digital-twin-new/shift'] = 'admin/digital_twin_new/DigitalTwinNewShiftController/digitalTwinShift';
$route['admin/digital-twin-new/shift-filter'] = 'admin/digital_twin_new/DigitalTwinNewShiftController/shiftFilter';
$route['admin/digital-twin-new/shift-add'] = 'admin/digital_twin_new/DigitalTwinNewShiftController/shiftAddView';
$route['admin/digital-twin-new/shift-add-store'] = 'admin/digital_twin_new/DigitalTwinNewShiftController/shiftInsert';
$route['admin/digital-twin-new/shift-delete/(:num)'] = 'admin/digital_twin_new/DigitalTwinNewShiftController/shiftDelete/$1';

/* end */

/* New checksheet audit report */
$route['admin/formviaform/checksheet-audit/forms'] = "admin/form_via_form/FormViaFormReportController/reportformlist";
$route['admin/formviaform/report/checksheetaudit-new/list/(:num)'] = "admin/form_via_form/FormViaFormReportController/checksheetAuditListNew/$1";
$route['admin/formviaform/report/combineChecksheetaudit/list'] = "admin/form_via_form/FormViaFormReportController/combineChecksheetAuditList";
$route['admin/formviaform/report/checksheetaudit/pdfreport/(:num)'] = "admin/form_via_form/FormViaFormReportController/checksheetAuditPDFreport/$1";
$route['admin/formviaform/report/checksheetaudit/view/(:any)'] = 'admin/form_via_form/FormViaFormReportController/checksheetAuditView/$1';
/* end */

/* All schedules */
$route['admin/formviaform/schedules-all'] = 'admin/form_via_form/FormViaFormScheduleController/scheduleAll';
$route['admin/formviaform/schedules-all-filter'] = 'admin/form_via_form/FormViaFormScheduleController/scheduleAllFilter';
$route['admin/formviaform/schedules-edit-view'] = 'admin/form_via_form/FormViaFormScheduleController/scheduleEditView';
/* End */

/* Approve Material Qty*/
$route['api/v2/formviaform/material-qty-approve'] = "api/v2/FormViaFormMainControllerApi/fvmMaterialQtyApprove";
$route['admin/web/formviaform/material-qty-approve-store'] = "admin/form_via_form/webaudit/FormViaFormWebController/materialqtyApproveStore";
/* End */

$route['admin/formviaform/main/field/export-excel/(:num)'] = "admin/form_via_form/FormViaFormMainQuestionController/exportQuestionExcel/$1";

/* Material process stock */
$route['admin/formviaform/report/process-stock-report'] = 'admin/form_via_form/FormViaFormReportController/processStockReport';
$route['admin/formviaform/report/process-report'] = 'admin/form_via_form/FormViaFormReportController/processReport';
$route['admin/formviaform/report/process-report-filter'] = 'admin/form_via_form/FormViaFormReportController/processReportFilter';
$route['admin/formviaform/report/material-rework-report'] = 'admin/form_via_form/FormViaFormReportController/materialReworkReport';
$route['admin/formviaform/report/material-rework-report-filter'] = 'admin/form_via_form/FormViaFormReportController/materialReworkReportFilter';
/* End */

$route['admin/formviaform/main/question/submit-btnhide-flag'] = 'admin/form_via_form/FormViaFormMainQuestionController/isHideSubmitBtnFlag';

/* Energy Consumtion report*/
$route['admin/formviaform/report/energy-consumption-report'] = 'admin/form_via_form/FormViaFormReportController/energyConsumption';
$route['admin/formviaform/report/energy-consumption-report-filter'] = 'admin/form_via_form/FormViaFormReportController/energyConsumptionFilter';
/* end */
/*external reports */
$route['admin/external/report/add'] = "admin/company/ExternalReportController/addExternalReports";
$route['admin/external/report/view/(:any)'] = "admin/company/ExternalReportController/reportView/$1";
/*end*/

/* Question planned target */
$route['admin/formviaform/main/field/planned-value/(:num)'] = 'admin/form_via_form/FormViaFormMainQuestionController/plannedValueView/$1';
$route['admin/formviaform/main/field/planned-value-store'] = 'admin/form_via_form/FormViaFormMainQuestionController/plannedValueStore';
$route['admin/iot/performance/multi/resource/report'] = 'admin/alarms/iot/IOTReportController/iotMultiResourceReport';
/* End*/

/* Nc approvers */
$route['admin/formviaform/mainform/ncapprovers/store'] = 'admin/form_via_form/FormViaFormMainQuestionController/ncapproverStore';
/* end */

/* Barcode conditions */
$route['admin/module/barcode-conditions/add/(:num)'] = "admin/settings/barcode_conditions/BarcodeConditionController/add/$1";
$route['admin/module/barcode-conditions/store'] = "admin/settings/barcode_conditions/BarcodeConditionController/store";
#$route['api/v2/formviaform/main/formdata-unique-number'] = 'api/v2/FormViaFormMainControllerApi/formDataUniqueNumber';//not used now
$route['api/v2/formviaform/main/formdata-unique-number'] = 'api/v2/BarcodeConditionApiController/formDataUniqueNumber';
/* end */

/* Facility Reservations */
$route['admin/dashboard/facilities'] = 'admin/facility_reservations/FacilityDashboardController/dashboard';
$route['admin/facilities'] = 'admin/facility_reservations/FacilityController/list';
$route['admin/facilities/store'] = 'admin/facility_reservations/FacilityController/store';
$route['admin/facilities/delete/(:num)'] = 'admin/facility_reservations/FacilityController/delete/$1';
$route['admin/facilities/questions/(:num)'] = 'admin/facility_reservations/FacilityQuestionController/questions/$1';
$route['admin/facilities/question/store'] = 'admin/facility_reservations/FacilityQuestionController/questionStore';
$route['admin/facilities/questions/delete/(:num)'] = 'admin/facility_reservations/FacilityQuestionController/questionDelete/$1';

$route['admin/facilities/locked-dates'] = 'admin/facility_reservations/FacilityLockedDateController/list';
$route['admin/facilities/locked-dates/store'] = 'admin/facility_reservations/FacilityLockedDateController/store';
$route['admin/facilities/locked-dates/delete/(:num)'] = 'admin/facility_reservations/FacilityLockedDateController/delete/$1';

$route['admin/facilities/web/facilities'] = 'admin/facility_reservations/web/FacilityWebController/facilities';
$route['admin/facilities/web/reservation-request/(:num)'] = 'admin/facility_reservations/web/FacilityWebController/questions/$1';
$route['admin/facilities/web/reservation-store'] = 'admin/facility_reservations/web/FacilityWebController/reservationStore';

$route['admin/facilities/web/reservations'] = 'admin/facility_reservations/web/FacilityWebController/myReservations';
$route['admin/facilities/web/reservations/calendar-view'] = 'admin/facility_reservations/web/FacilityWebController/reservationsCalendar';
$route['admin/facilities/web/reservations/calendar-filter'] = 'admin/facility_reservations/web/FacilityWebController/reservationsCalendarFilter';
$route['admin/facilities/web/reservations/table-view'] = 'admin/facility_reservations/web/FacilityWebController/reservationsTableView';
$route['admin/facilities/web/reservations/approvals'] = 'admin/facility_reservations/web/FacilityWebController/reservationApprovals';
$route['admin/facilities/web/reservations/approval-store'] = 'admin/facility_reservations/web/FacilityWebController/reservationApprovalStore';
$route['admin/facilities/web/reservations/check-already'] = 'admin/facility_reservations/web/FacilityWebController/checkAlready';
$route['admin/facilities/web/reservations/approvals/detail/(:num)'] = 'admin/facility_reservations/web/FacilityWebController/approvalDetail/$1';
$route['admin/facilities/web/reservations/locked-dates'] = 'admin/facility_reservations/web/FacilityWebController/lockedDates';
$route['admin/facilities/web/reservations/detail/(:num)'] = 'admin/facility_reservations/web/FacilityWebController/reservationDetail/$1';
$route['admin/facilities/web/reservations/cancel-store'] = 'admin/facility_reservations/web/FacilityWebController/reservationCancelStore';

$route['admin/facilities/reports/reservations'] = 'admin/facility_reservations/ReportController/reservationReport';
$route['admin/facilities/reports/reservations-filter'] = 'admin/facility_reservations/ReportController/reservationReportFilter';
$route['admin/facilities/reports/detail/(:num)'] = 'admin/facility_reservations/ReportController/reservationDetail/$1';
$route['admin/facilities/web/reservations/edit-booking-date'] = 'admin/facility_reservations/web/FacilityWebController/editBookingDate'; // vipin@19Apr2023
$route['cronjob/facility/reservations/notify'] = "admin/facility_reservations/FacilityCronjobController/cronjobBookingNotify"; // Cronjob Every 5minit
//vipin@26May2023
$route['cronjob/facility/reservations/weekly/notify'] = "admin/facility_reservations/FacilityCronjobController/cronjobWeeklyNotify"; // Cronjob Every Friday

$route['api/v2/facilities'] = 'api/v2/FacilityControllerApi/list';
$route['api/v2/facilities/questions/(:num)'] = 'api/v2/FacilityControllerApi/questionslist/$1';
$route['api/v2/facilities/reservations/store'] = 'api/v2/FacilityControllerApi/reservationStore';
$route['api/v2/facilities/reservations/edit-booking-date'] = 'api/v2/FacilityControllerApi/editBookingDate'; //vipin@19Apr2023
$route['api/v2/facilities/reservations'] = 'api/v2/FacilityControllerApi/reservationList';
$route['api/v2/facilities/reservations/calendar'] = 'api/v2/FacilityControllerApi/calendarReservation';
$route['api/v2/facilities/reservations/approvals'] = 'api/v2/FacilityControllerApi/approvalList';
$route['api/v2/facilities/reservations/approvals/store'] = 'api/v2/FacilityControllerApi/approvalStore';
$route['api/v2/facilities/reservations/check-isalready'] = 'api/v2/FacilityControllerApi/checkalready';
$route['api/v2/facilities/reservations/detail/(:num)'] = 'api/v2/FacilityControllerApi/reservationDetail/$1';
$route['api/v2/facilities/reservations/locked-dates'] = 'api/v2/FacilityControllerApi/lockedDates';
$route['api/v2/facilities/reservations/approvals/reopen'] = 'api/v2/FacilityControllerApi/approvalReopen';
$route['api/v2/facilities/reservations/cancel/store'] = 'api/v2/FacilityControllerApi/reservationCancel';
/* end */

// dyanmic Labels setting
$route['admin/setting/module/label/column/(:any)'] = 'admin/settings/label_setting/LabelSettingController/addModuleLabel/$1';
$route['admin/setting/module/label/store'] = 'admin/settings/label_setting/LabelSettingController/storeLabel';
// api
$route['api/v2/module/label/list'] = 'api/v2/DashboardLabelSettingController/labelList';
$route['api/v2/alarm/tag/data/list'] = 'api/v2/AlarmControllerV2/AlarmTagDataList';
// end


// material dyanmic Labels setting
$route['admin/setting/module/material/label/column/(:any)'] = 'admin/settings/label_setting/MaterialLabelSettingController/addModuleLabel/$1';
$route['admin/setting/module/material/label/store'] = 'admin/settings/label_setting/MaterialLabelSettingController/storeLabel';
// api
$route['api/v2/module/material/label/list'] = 'api/v2/MaterialLabelSettingController/labelList';
# $route['api/v2/alarm/tag/data/list'] = 'api/v2/AlarmControllerV2/AlarmTagDataList';
// end

$route['admin/module/new/settings'] = 'admin/module/ModuleController/moduleSetting';
$route['admin/cron/send/plant/alert'] = "admin/settings/cronJob/CronJobController/sendPlantExpireAlert";
$route['admin/cron/send/mail/plant-expiry-alert/to-planner'] = "admin/settings/cronJob/CronJobController/sendPlantExpireAlertForPlanner";
$route['admin/cron/send/plant/downtime/alert'] = "admin/settings/cronJob/CronJobController/sendPlantDowntimeAlert";

/* NC form */
$route['admin/formviaform/mainform/ncform/store'] = 'admin/form_via_form/FormViaFormMainQuestionController/ncformStore';
/* end */

/* default ans accept*/
$route['admin/formviaform/main/question/defaultans-accept-flag'] = 'admin/form_via_form/FormViaFormMainQuestionController/defaultAnsAcceptStore';
/* end */


/* cron for migration in aplc table */

$route['admin/dashboard/cron'] = 'admin/DashboardController/cron';

$route['admin/cron'] = 'admin/user/CronController/cron';

$route['admin/formviaform/report/ncreport/list/cron/(:any)'] = "admin/form_via_form/FormViaFormReportCronController/ncReportListCron/$1";
#$route['admin/formviaform/openurl/(:num)/(:num)'] = "admin/form_via_form/FormViaFormReportCronController/openurlform/$1/$2";

$route['admin/web/formviaform/nc/form/openurl/(:num)/(:num)'] = 'admin/form_via_form/webaudit/FormViaFormOpenUrlWebController/mainFormFields/$1/$2';
$route['api/v2/formviaform/mainform/questions/new/sectionwise/openurl'] = 'api/v2/FormViaFormMainSectionWiseFormOpenUrlControllerApi/mainFormQuestionsListSectionV3';
$route['admin/web/formviaform/nc/form/openurl/store'] = 'admin/form_via_form/webaudit/FormViaFormOpenUrlWebController/store';

//added
$route['admin/web/formviaform/openurl/(:any)'] = 'admin/form_via_form/webaudit/FormViaFormWebOpenUrlNewController/openUrlFormFields/$1';
$route['api/v2/formviaform/mainform/questions/new/sectionwise/openurl/new'] = 'api/v2/FormViaFormMainSectionWiseOpenUrlNewControllerApi/mainFormQuestionsListSectionV3';
$route['api/v1/checksheet/audit/task/responsibility_list/openurl/new'] = "api/v1/ChecksheetAuditTaskOpenUrlNewController/TaskResponsibilityListV2";
$route['admin/web/formviaform/main/openurl/store'] = 'admin/form_via_form/webaudit/FormViaFormWebOpenUrlNewController/mainFormAuditOpenUrlStore';
$route['api/v2/formviaform/subform/audit/openurl/insert'] = 'api/v2/FormViaFormSubOpenUrlControllerApi/subFormAuditOpenUrlInsert';
$route['api/v2/formviaform/mainform/audit/insert/repeatsection/openurl'] = 'api/v2/FormViaFormMainSectionWiseOpenUrlNewControllerApi/mainformInsertRepeatSection';

/*add material tag*/
$route['admin/material/store/tag/list'] = 'admin/material/MaterialTagController/materialstoreList';
$route['admin/material/type/tag'] = 'admin/material/MaterialTagController/materialtypetagList';
$route['admin/material/type/tag/delete/(:any)'] = 'admin/material/MaterialTagController/materialTypeTagDelete/$1';
$route['admin/material/tag/store'] = 'admin/material/MaterialTagController/materialTagStore';

/*add sku material production lists*/
$route['admin/material/sku/material/production/list'] = 'admin/material/MaterialSKUController/addProductionQuantityBase';
$route['admin/material/sku/material/production/upload'] = 'admin/material/MaterialSKUController/uploadProductionQuantityBase';
$route['admin/material/store/production/list'] = 'admin/material/MaterialSKUController/uploadProductionsList';
$route['admin/material/store/production/upload'] = 'admin/material/MaterialSKUController/uploadProductions';



/* signin using outlook */
$route['signin/outlook'] = 'admin/user/outlook/OutlookLoginController/OutlookLogin';
$route['signin/data'] = 'admin/user/outlook/OutlookLoginController/OutlookLoginCallback';
$route['admin/formviaform/mpcp/report/view'] = 'admin/form_via_form/FormViaFormReportmpcpController/reportAuditView';


$route['admin/data_upload/insert/excel'] = 'admin/material/MaterialTagController/DataAddexcel';

//Resource Data
$route['api/v2/assetsmanagement/resource/detail'] = 'api/v2/ResourceApiController/resourceDetail';
$route['admin/fun_detail'] = 'admin/form_via_form/FormViaFormGuiController/fun_detail';

//Ticket

$route['admin/raise/ticket'] = 'admin/TicketController/serviceTicket';
$route['api/v1/material/skuList'] = 'api/v1/MaterialSKUController/materialList';
$route['api/v1/material/planList'] = 'api/v1/MaterialSKUController/materialPlanList';
$route['api/v1/material/addPlan'] = 'api/v1/MaterialSKUController/materialAddPlan';
$route['api/v1/material/deletePlan'] = 'api/v1/MaterialSKUController/materialDeletePlan';
$route['api/v1/material/mapUser'] = 'api/v1/MaterialSKUController/digitalTwinUser';
$route['api/v1/material/productionPlaning'] = 'api/v1/MaterialSKUController/productionPlaningMaterial';
$route['api/v1/material/materialRequirement'] = 'api/v1/MaterialSKUController/materialRequirement';

//Schedule New api
$route['api/v2/formviaform/schedule/list/new'] = "api/v2/FormViaFormScheduleControllerApi/scheduleListNew";

//Form via via mould 
$route['microservice/formviaform/testing'] = "microservice/FormViaFormModulePlanningController/transposeDetailsForMouldDataPlanning";

/*Rework type total record report*/
$route['admin/formviaform/report/material-rework-total-report'] = 'admin/form_via_form/FormViaFormReportController/materialReworkTotalReport';
/* end */

$route['admin/formviaform/main/question/subform-disabled-hide'] = 'admin/form_via_form/FormViaFormMainQuestionController/subformDisabledHideStore';

/* Form report facility reservations*/
$route['admin/facilities/reports/form-report/forms'] = 'admin/facility_reservations/ReportController/formList';
$route['admin/facilities/reports/form-report/form-bookings/(:num)'] = 'admin/facility_reservations/ReportController/formBookings/$1';
$route['admin/facilities/reports/form-report/form-bookings-release/(:num)'] = 'admin/facility_reservations/ReportController/releaseBooking/$1';
/* end */

/* @kiran Facility Room bookings report*/
$route['admin/facilities/reports/booking-reports/form-bookings/(:num)'] = 'admin/facility_reservations/ReportController/bookingReport/$1';
$route['admin/facilities/reports/booking-reports/filter'] = 'admin/facility_reservations/ReportController/bookingReportFilter';
/* end*/

// corn send MIS Multi-Resource Report
$route['admin/cron/job/send/mis-report'] = "admin/settings/cronJob/CronJobController/misMultiReportSend";

/* Qrcode scan submissions */
$route['api/v2/subform-audit-qrcode/submissions/check'] = 'api/v2/FormViaFormSubControllerApi/subqrcodeSubmission';
/* End*/
// checksheet qrcode scanner
$route['admin/checksheet/audit/qrcode/scanner/(:num)'] = 'admin/form_via_form/FormViaFormReportController/showAuditQrCode/$1';
// end

/* Schedule skip store*/
$route['admin/schedule/skip-schedule/store'] = "admin/form_via_form/FormViaFormScheduleController/scheduleSkipStore";
$route['admin/schedule/skip-schedule/multiple'] = "admin/form_via_form/FormViaFormScheduleController/scheduleSkipMultiple";//@mitesh@17042025#MultipleSkipSchedule
/* end */
// RM Entry Custom Report 
$route['admin/formviaform/report/rm-entry'] = 'admin/form_via_form/FormViaFormReportController/rmEntryReport';
// end

$route['admin/formviaform/fields/pdf/(:any)'] = "admin/form_via_form/FormViaFormMainQuestionController/questionPdf/$1";

$route['admin/formviaform/mainform/external-form/(:any)'] = "admin/form_via_form/FormViaFormExternalformController/index/$1";
$route['admin/formviaform/mainform/external-form-store'] = "admin/form_via_form/FormViaFormExternalformController/store";

/* Form via form task-list new apis @kiran@26-4-23*/
$route['api/v2/formviaform/tasklist/new'] = 'api/v2/FormViaFormTaskControllerApi/taskListNew';
//@kiran@22-5-23 Form list filter
$route['api/v2/formviaform/tasklist/filter/forms'] = 'api/v2/FormViaFormTaskControllerApi/taskFormList';
/* end*/

// @Nilesh 29/05/2023 row data transfer
$route['admin/cron/row/data-transfer'] = 'admin/settings/cronJob/CronJobController/rowDataTransfer';
$route['admin/cron/mis/row/data-transfer'] = 'admin/settings/cronJob/CronJobController/singleMachineTransform';
// end


/* Form via form New cronjob @kiran@6-5-2023 */
$route['cronjob/formviaform/audit-push-notify'] = 'admin/form_via_form/FormViaFormNotificationController/auditPushNotification';
$route['cronjob/formviaform/audit-mail-notify'] = 'admin/form_via_form/FormViaFormNotificationController/auditMailNotification';
$route['cronjob/formviaform/audit-task-raise-notify'] = 'admin/form_via_form/FormViaFormNotificationController/auditTaskRaiseNotification';
$route['cronjob/formviaform/audit-task-close-notify'] = 'admin/form_via_form/FormViaFormNotificationController/auditTaskCloseNotification';
$route['cronjob/formviaform/audit-approver-notify'] = 'admin/form_via_form/FormViaFormNotificationController/auditApprovalNotification';
$route['cronjob/formviaform/audit-auditor-approval-notify'] = 'admin/form_via_form/FormViaFormNotificationController/auditApprovalActionNotification';
$route['cronjob/formviaform/audit-mail-notify-icon'] = 'admin/form_via_form/FormViaFormNotificationController/auditNotifyIcon';
/* end */

/*@Nilesh thing connect api @ 12/06/2023*/
$route['api/v2/things_connect/planning-list'] = "api/v2/ThingsConnectController/iotPlanningList";
$route['api/v2/things_connect/model-list'] = "api/v2/ThingsConnectController/iotModelList";
$route['api/v2/things_connect/planning-update'] = "api/v2/ThingsConnectController/iotPlanningUpdate";
/*@Nilesh 04/07/2023*/
$route['api/v2/things_connect/shift/list'] = "api/v2/DowntimeApiController/shiftList";
$route['api/v2/things_connect/machine/quarter/list'] = "api/v2/DowntimeApiController/machineQuarterList";
$route['api/v2/things_connect/machine/downtime/list'] = "api/v2/DowntimeApiController/downtimeList";
$route['api/v2/things_connect/machine/downtime/reason/list'] = "api/v2/DowntimeApiController/reasonList";
$route['api/v2/things_connect/machine/downtime/station/master/list'] = "api/v2/DowntimeApiController/stationMasterList";
$route['api/v2/things_connect/machine/downtime/data/insert'] = "api/v2/DowntimeApiController/downtimeInsert";
$route['api/v2/things_connect/machine/downtime/reason/delete'] = "api/v2/DowntimeApiController/downtimeDelete";

$route['api/v2/things_connect/machine/rejection/sku/list'] = "api/v2/DowntimeApiController/rejectionSkuList";
$route['api/v2/things_connect/machine/rejection/data/list'] = "api/v2/DowntimeApiController/rejectionList";
$route['api/v2/things_connect/machine/rejection/data/insert'] = "api/v2/DowntimeApiController/rejectionInsert";
$route['api/v2/things_connect/machine/rejection/reason/delete'] = "api/v2/DowntimeApiController/rejectionDelete";
$route['api/v2/things_connect/model/data-list'] = "api/v2/ThingsConnectController/modelDataList";

/*@Nilesh 11/08/2023*/
$route['api/v2/things_connect/mis-dpr/report'] = "api/v2/ThingsConnectController/dprMISReport";
$route['api/v2/things_connect/location/tag/data'] = "api/v2/ThingsConnectController/locationTagData";
/*end*/

/*@Kiran@26-6-2023 //Secondary form-status*/
$route['cronjob/formviaform/secondary-ifblock-status'] = 'admin/form_via_form/FormViaFormCronJobNewController/auditStatusSecondaryForm';
/*end*/

/*@kiran@11072023 - Process Categorization*/
$route['admin/formviaform/process-categorization/checksheet-level-store'] = 'admin/form_via_form/FormViaFormMainQuestionController/processCateChecksheetStore';
$route['admin/formviaform/process-categorization/question-level/(:num)'] = 'admin/form_via_form/FormViaFormWorkFlowController/processCateQuestionLevel/$1';
$route['admin/formviaform/process-categorization/question-level-store'] = 'admin/form_via_form/FormViaFormWorkFlowController/processCateQuestionLevelStore';
$route['admin/formviaform/process-categorization/question-level-delete/(:num)'] = 'admin/form_via_form/FormViaFormWorkFlowController/processCateQuestionLevelDelete/$1';
# $route['cronjob/formviaform/process-categorization-color'] = 'admin/form_via_form/FormViaFormCronJobNewController/processCategorizationColor';
/*end*/

/*@kiran@13072023 - activity audits listnew*/
#$route['admin/web/formviaform/main/audits-list'] = "admin/form_via_form/webaudit/FormViaFormWebController/auditsListNew";
// $route['admin/web/formviaform/main/auditedforms'] = "admin/form_via_form/webaudit/FormViaFormWebController/auditsListNew";  //commented by vipin #25Apr2024
/*end*/

/*@kiran@14072023 - Notification Template */
$route['admin/formviaform/notification/template/(:num)'] = 'admin/form_via_form/NotificationTemplateController/index/$1';
$route['admin/formviaform/notification/template/manage-template/(:num)'] = 'admin/form_via_form/NotificationTemplateController/manageTemplate/$1';
$route['admin/formviaform/notification/template/manage-template-list'] = 'admin/form_via_form/NotificationTemplateController/manageTemplateAjaxList/$1';
$route['admin/formviaform/notification/template/create-new-template/(:num)'] = 'admin/form_via_form/NotificationTemplateController/createNewTemplate/$1';
$route['admin/formviaform/notification/template/edit-new-template/(:num)'] = 'admin/form_via_form/NotificationTemplateController/editNewTemplate/$1';
$route['admin/formviaform/notification/template/delete-new-template/(:num)'] = 'admin/form_via_form/NotificationTemplateController/deleteNewTemplate/$1';

$route['admin/formviaform/notification/template/save-template'] = 'admin/form_via_form/NotificationTemplateController/saveNewTemplate';
$route['admin/formviaform/notification/template/add-new-rule/(:num)/(:any)'] = 'admin/form_via_form/NotificationTemplateController/addNewRule/$1/$2';
$route['admin/formviaform/notification/template/save-new-rule'] = 'admin/form_via_form/NotificationTemplateController/saveNewRule';
$route['admin/formviaform/notification/template/delete-new-rule/(:num)'] = 'admin/form_via_form/NotificationTemplateController/deleteNewRule/$1';
$route['admin/formviaform/notification/template/change-rule-status/(:num)/(:any)'] = 'admin/form_via_form/NotificationTemplateController/changeRuleStatus/$1/$2';

$route['admin/formviaform/notification/template/list-data'] = 'admin/form_via_form/NotificationTemplateController/ajaxListData';
$route['admin/formviaform/notification/template/view/(:num)'] = 'admin/form_via_form/NotificationTemplateController/list/$1';
$route['admin/formviaform/notification/template-store'] = 'admin/form_via_form/NotificationTemplateController/store';

$route['admin/formviaform/notification/template/change-push-notification-status/(:num)/(:any)'] = 'admin/form_via_form/NotificationTemplateController/changePushNotificationStatus/$1/$2';
$route['admin/formviaform/notification/template/change-attachment-status/(:num)/(:any)'] = 'admin/form_via_form/NotificationTemplateController/changeAttachmentStatus/$1/$2';


/*end */

/*@kiran@19072023 - Answer-images zip-download combined report*/
$route['admin/formviaform/report/checksheet-combined/img-zip-download'] = "admin/form_via_form/FormViaFormReportController/checksheetCombinedImgZipDownload";
/*end*/
/*@Nilesh 02/08/2023 - onchange to quarter*/
$route['admin/onchange/data/transfer'] = 'admin/settings/cronJob/CronJobController/onChangeDatatransferQuarter';
$route['admin/mis/report/data/update'] = 'admin/settings/cronJob/CronJobController/updateMISHourlyData';
$route['admin/mis/daily/report/data/update'] = 'admin/settings/cronJob/CronJobController/updateMISHDailyData';
$route['admin/plan/production/update'] = 'admin/settings/cronJob/CronJobController/planProductionUpdateDateWise';
/*end*/


/*@kiran@25072023-Activity audits status-data-api*/
$route['api/v2/formviaform/main-form/audit-status-data'] = "api/v2/FormViaFormMainControllerApi/auditlistStatusData";
$route['admin/web/formviaform/main/secondary-forms'] = "admin/form_via_form/webaudit/FormViaFormWebController/secondaryForms";
/*end*/

/*@kiran@26072023 - Hide-question-edit-functionlity*/
$route['api/v2/formviaform/mainform/hide-answer-data-view'] = "api/v2/FormViaFormMainControllerApi/hideAnswerView";
$route['api/v2/formviaform/mainform/hide-answer-data-store'] = "api/v2/FormViaFormMainControllerApi/hideAnswerStore";

$route['admin/web/formviaform/webaudit/mainform/audit-hide-edit-view'] = 'admin/form_via_form/webaudit/FormViaFormWebController/auditHideEditView';
$route['admin/web/formviaform/webaudit/mainform/audit-hide-edit-store'] = 'admin/form_via_form/webaudit/FormViaFormWebController/auditHideEditStore';
/*end*/

/*@kiran@07082023 - action-node new*/
$route['admin/formviaform/workflow/action-node-form/(:num)'] = "admin/form_via_form/FormViaFormWorkFlowController/actionNodeForm/$1";
$route['admin/formviaform/workflow/action-node-form-store'] = "admin/form_via_form/FormViaFormWorkFlowController/actionNodeFormStore";

$route['admin/formviaform/workflow/action-node-question/(:num)'] = "admin/form_via_form/FormViaFormWorkFlowController/actionNodeQuestion/$1";
$route['admin/formviaform/workflow/action-node-question-store'] = "admin/form_via_form/FormViaFormWorkFlowController/actionNodeQuestionStore";

$route['admin/formviaform/workflow/action-node-option/(:num)'] = "admin/form_via_form/FormViaFormWorkFlowController/actionNodeOption/$1";
$route['admin/formviaform/workflow/action-node-option-store'] = "admin/form_via_form/FormViaFormWorkFlowController/actionNodeOptionStore";
$route['admin/formviaform/workflow/action-node-option-delete/(:num)'] = "admin/form_via_form/FormViaFormWorkFlowController/actionNodeOptionDelete/$1";

$route['admin/formviaform/workflow/action-node-answer/(:num)'] = "admin/form_via_form/FormViaFormWorkFlowController/actionNodeAnswer/$1";
$route['admin/formviaform/workflow/action-node-store'] = "admin/form_via_form/FormViaFormWorkFlowController/actionNodeStore/$1";
$route['admin/formviaform/workflow/action-node-delete/(:num)'] = "admin/form_via_form/FormViaFormWorkFlowController/actionNodeDelete/$1";
/*end*/
/*@kiran@09-08-2023 - New workflow check api*/
$route['api/v2/formviaform/find-action-workflow'] = "api/v2/FormViaFormWorkflowControllerApi/findActionWorkflowApi";
/*end*/

/*@kiran@18082023 - Esg report sync buttons new*/
$route['admin/formviaform/esg-report/fresh-sync'] = 'admin/form_via_form/FormViaFormEsgMonitoringReportController/esgSyncFresh';
$route['admin/formviaform/esg-report/monthly-sync'] = 'admin/form_via_form/FormViaFormEsgMonitoringReportController/esgSyncMonthly';
$route['admin/formviaform/esg-report/yearly-sync'] = 'admin/form_via_form/FormViaFormEsgMonitoringReportController/esgSyncYearly';
/*end*/

/*@kiran@24082023 - App-version-manage*/
$route['admin/app-version/view'] = 'admin/company/CompanyController/appVersionView';
$route['admin/app-version/store'] = 'admin/company/CompanyController/appVersionStore';
$route['api/v2/app-version'] = 'api/v2/AppVersionControllerApi/appVersion';
/*end*/

/*@kiran@16082023 - Ifblock secondary-form status api*/
$route['api/v2/formviaform/secondary/ifblock-status'] = 'api/v2/FormViaFormSecondaryFormControllerApi/ifblockSecondaryFormStatus';
# $route['api/v2/formviaform/secondary/ifblock-status-new'] = 'api/v2/FormViaFormSecondaryFormStatusControllerApi/ifblockSecondaryFormStatus';
/*end*/

/*@kiran@04092023 - Secondary-forms new*/
$route['api/v2/formviaform/secondary-forms-new'] = 'api/v2/FormViaFormSecondaryFormControllerApi/secondaryFormsNew';
/*end*/

/*@kiran@13092023- schedule-bulk-upload*/
$route['admin/formviaform/schedules/bulk-upload-store'] = 'admin/form_via_form/FormViaFormScheduleController/scheduleBulkUpload';
$route['admin/formviaform/schedules/re-order-store'] = 'admin/form_via_form/FormViaFormScheduleController/scheduleReOrderSave';//@mitesh@29102025#ScheduleReorder
/*end*/

/*@kiran@18092023 - Schedule reminder*/
$route['admin/formviaform/schedule/reminder/(:num)'] = 'admin/form_via_form/FormViaFormScheduleController/scheduleReminderNew/$1';
$route['admin/formviaform/schedule/reminder-store'] = 'admin/form_via_form/FormViaFormScheduleController/scheduleReminderStore';
$route['admin/formviaform/schedule/reminder-delete/(:num)'] = 'admin/form_via_form/FormViaFormScheduleController/scheduleReminderDelete/$1';
//@kiran//Cronjob
$route['cronjob/formviaform/schedule-notify/reminder-escalation'] =
    'admin/form_via_form/FormViaFormNotificationController/scheduleNotify';

/*end*/
/*@Nilesh*/
$route['admin/line/model/plan/(:num)'] = 'admin/settings/digital_twin/DigitaltwinController/lineModel/$1';
$route['admin/line/time-base-plan/(:num)'] = 'admin/settings/digital_twin/DigitaltwinController/timeBasePlan/$1';
$route['admin/line/quantity-base-plan/(:num)'] = 'admin/settings/digital_twin/DigitaltwinController/quantityBasePlan/$1';
$route['admin/line/shift-base-plan/(:num)'] = 'admin/settings/digital_twin/DigitaltwinController/shiftBasePlan/$1';
/*end*/

/*@kiran@13102023*/
$route['cronjob/formviaform/audit-delay-notify-icon'] = 'admin/form_via_form/FormViaFormNotificationController/auditDelayNotify';
/*end*/

/*@Nilesh performance dashboard new 18/10/2023*/
$route['admin/things-connect/performance/dashboard'] = 'admin/things_connect/ThingsConnectDashboardController/performanceDashboard';
/*End*/


/* --------- @kiran@19102023 - Version 3 Apis ------------- */

//Activity-screen
$route['api/v3/formviaform/audits'] = 'api/v3/formviaform/FormAuditControllerApi/auditList';
$route['api/v3/formviaform/audits-new'] = 'api/v3/formviaform/FormAuditControllerApi/auditListNew'; //@kiran@28032024#activityadvancedfilter
$route['api/v3/formviaform/audit-detail/(:num)'] = 'api/v3/formviaform/FormAuditControllerApi/auditDetail/$1';
$route['api/v3/formviaform/audit-detail-nc/(:num)'] = 'api/v3/formviaform/FormAuditControllerApi/auditDetailNC/$1';
$route['api/v3/formviaform/audit-detail-secondary-forms/(:num)'] = 'api/v3/formviaform/FormAuditControllerApi/auditDetailSecondaryforms/$1';
$route['api/v3/formviaform/audit-detail-sub-forms/(:num)'] = 'api/v3/formviaform/FormAuditControllerApi/auditDetailSubforms/$1';

//@kiran@29-11-2023
$route['api/v3/formviaform/audit-detail-forms/(:num)'] = 'api/v3/formviaform/FormAuditControllerApi/auditdetailForms/$1';
$route['api/v3/formviaform/sub-audit-detail/(:num)'] = 'api/v3/formviaform/FormAuditControllerApi/subauditDetail/$1';

//Task-to-me screen
$route['api/v3/formviaform/task-to-me/nc-list'] = 'api/v3/formviaform/FormTaskControllerApi/auditNCList';
$route['api/v3/formviaform/task-to-me/nc-subaudits-list'] = 'api/v3/formviaform/FormTaskControllerApi/subauditNCList';
$route['api/v3/formviaform/task-to-me/nc-detail-subform/(:num)'] = 'api/v3/formviaform/FormTaskControllerApi/subNCDetail/$1';

$route['api/v3/formviaform/task-to-me/nc-list-audits'] = 'api/v3/formviaform/FormTaskControllerApi/allAuditNCList'; #List of main form which has NC or secondary form having NC

//Task-to-me sub-form-closure
$route['api/v3/formviaform/task-to-me/sub-closure-audit-list'] = 'api/v3/formviaform/FormTaskControllerApi/subclosureAuditList';
$route['api/v3/formviaform/task-to-me/sub-closure-forms/(:num)'] = 'api/v3/formviaform/FormTaskControllerApi/subFormsClosure/$1';
$route['api/v3/formviaform/task-to-me/secondary-closure-audit-list'] = 'api/v3/formviaform/FormTaskControllerApi/secondaryclosureAuditList';
$route['api/v3/formviaform/task-to-me/secondary-closure-forms/(:num)'] = 'api/v3/formviaform/FormTaskControllerApi/secondaryFormsClosure/$1';

//Task-to-me Approval Screen
$route['api/v3/formviaform/task-to-me/audits-approval'] = 'api/v3/formviaform/FormApprovalControllerApi/auditsApproval';
$route['api/v3/formviaform/task-to-me/nc-approval'] = 'api/v3/formviaform/FormApprovalControllerApi/ncApprovals';
$route['api/v3/formviaform/task-to-me/material-qty-approval'] = 'api/v3/formviaform/FormApprovalControllerApi/materialQtyApprovals';

//Secondary-form status new-api
//$route['api/v3/formviaform/secondar-status-store'] = 'api/v3/formviaform/FormSecondaryStatusControllerApi/secondaryStatus';
$route['api/v2/formviaform/secondary/ifblock-status-new'] = 'api/v3/formviaform/FormSecondaryStatusControllerApi/secondaryStatus'; //@kiran@03112023

//NC-multiple-audit list
$route['api/v3/formviaform/task-to-me/nc-form-audits'] = 'api/v3/formviaform/FormTaskControllerApi/ncFormaudits';

/* ------------ end@kiran --------------- */

/* Vipin@28Oct2023 - Dynamic Label*/
$route['api/v3/common/dynamiclabel/label-list'] = 'api/v3/common/DynamicLabelControllerApi/labelList';

/* @Maulik@23102023 - Workflow ajax pagination*/
$route['admin/formviaform/gui/flow'] = 'admin/form_via_form/FormViaFormGuiNewController/formViaFormGuiFlowNew'; //Working
/*Pravesh@08052024- Rename Form Name*/
$route['admin/formviaform/gui/update-form-name'] = 'admin/form_via_form/FormViaFormGuiNewController/formViaFormGuiFlowNewFNameUpdate';
//@Pravesh@07062024- update remark from module list
$route['admin/formviaform/gui/update-form-remark'] = 'admin/form_via_form/FormViaFormGuiNewController/formViaFormGuiFlowNewRemarkUpdate';
//Pravesh@10052024- Rename Secondary Form Name
$route['admin/formviaform/gui/update-sec-form-name'] = 'admin/form_via_form/FormViaFormGuiNewController/formViaFormGuiFlowNewSecFNameUpdate';
/* @pravesh@29052024 - Workflow version update */
$route['admin/formviaform/gui/flow/version/(:num)/(:any)'] = 'admin/form_via_form/FormViaFormGuiNewController/workflowVersion/$1/$2';

$route['admin/formviaform/gui/flow-new/view-controls/(:num)'] = 'admin/form_via_form/FormViaFormGuiNewController/formViaFormViewControls/$1';
/* end */

/*@Nilesh@30/10/2023*/
$route['admin/cron/transfer/main-audit/images'] = 'admin/form_via_form/ImageMigrationNewController/transferMainAuditImages';
$route['admin/cron/transfer/sub-audit/images'] = 'admin/form_via_form/ImageMigrationNewController/transferSubAuditImages';
$route['admin/cron/transfer/hide-audit/images'] = 'admin/form_via_form/ImageMigrationNewController/transferHideQuestionImage';
/*end*/
/*Nilesh @03/11/2023*/
$route['admin/module/edit/(:any)'] = 'admin/module/ModuleController/editModule/$1';
$route['admin/module/list/new'] = 'admin/module/ModuleController/listModule';
$route['admin/cronjob/row/data/update'] = "admin/settings/cronJob/CronJobController/rawdataUpdateCron";
/*end*/

/*Maulik @07/11/2023 - Module list move controls to new page*/
$route['admin/module/list/controls/(:any)'] = 'admin/module/ModuleController/viewControls/$1';
/*end*/

/*Schedule bulk-all*/
$route['admin/formviaform/schedules/bulk-upload'] = 'admin/form_via_form/FormViaFormScheduleController/scheduleBulkUploadView';
$route['admin/formviaform/schedules/re-order'] = 'admin/form_via_form/FormViaFormScheduleController/scheduleReOrderView';//@mitesh@29102025#ScheduleReorder
/*end*/
/* for multiple nc form audit #vipin@04dec2023*/
$route['admin/web/formviaform/nc/auditedforms/(:num)'] = 'admin/form_via_form/webaudit/FormViaFormWebController/formViaFormNCAuditedForm/$1';
/*end*/
/*@Nilesh @13/12/2023 line plan expiry alert/mail */
$route['admin/cron/job/line/plan/expiry-alert'] = "admin/settings/cronJob/CronJobController/linePlanExpiryAlert";
/*end*/

/*@kiran@19122023 - oauth dfos */
#oAuth - DB Login - #Mitesh 13 Feb 2024
$route['oauth/dbLogin']['get'] = 'api/v3/oauth/AuthApiController/dbLoginFn';
#End -- oAuth - DB Login - #Mitesh 13 Feb 2024
/*end*/

/*@kiran@27122023-pending-task count api*/
$route['api/v3/formviaform/task-count'] = 'api/v3/formviaform/FormTaskControllerApi/taskCountApi';
/*end*/

/*@kiran@11-jan-24- ESG complied report new*/
$route['admin/formviaform/report/esg-complied'] = 'admin/form_via_form/esg-report/FormEsgController/compliedReport';
$route['admin/formviaform/report/esg-complied/sync-data'] = 'admin/form_via_form/esg-report/FormEsgController/syncData';
/*end*/

/*@maulik@17-jan-24- Dynamic Qr with special description*/
$route['admin/formviaform/dynamic-qr/(:num)'] = 'admin/form_via_form/webaudit/FormViaFormWebController/dynamicQR/$1';
/*end*/

// for QrCode api #vipin@25Jan2024
$route['api/v3/formviaform/getQrCodeDetail'] = 'api/v3/formviaform/FormQrCodeControllerApi/qrCodeDetail';
$route['api/v3/formviaform/getQrCodeValid'] = 'api/v3/formviaform/FormQrCodeControllerApi/qrCodeValid';
//end

//for designx-contact-us #vipin27012024
// Retired: saveContactDetail does not store or send mail.
$route['api/v3/designx-contact-us'] = 'api/v3/designx-website/ContactControllerApi/saveContactDetail';
//end

//@kiran@31012024-reservation-delete
$route['admin/facilities/reports/reservation-delete/(:num)'] = "admin/facility_reservations/ReportController/deleteReservation/$1";
//End

//@Nilesh@01/02/2024 mutliple database machine status update
$route['api/v3/multi/machine/status-update'] = "api/v3/cronjob-apis/DashboardMultipleDatabaseControllerApi/machineUpdate";
$route['api/v3/main/form/submission/data-update'] = "api/v3/cronjob-apis/DashboardMultipleDatabaseControllerApi/submissionUpdate";
$route['admin/cronJob/company/machine/data-update'] = "admin/settings/cronJob/CronJobController/multiMachineStatusUpdate";
// end

// @maulik
$route['admin/formviaform/report/checksheetaudit/pdfreportnew/(:num)'] = "admin/form_via_form/FormViaFormReportController/checksheetAuditPDFreportNew/$1";
//end 
// @Nilesh @13/02/2024 get single machine oee data
$route['api/v2/things/connect/machine/oee/data'] = 'api/v2/ThingsConnectDashboardController/getMachineOEE';
$route['api/v2/things/connect/machine/last-row/data'] = 'api/v2/ThingsConnectDashboardController/getLastRowData';
// end

// @Nilesh @16/02/2024 energy consumption data transform
$route['admin/cron/job/energy-data/consumption-update'] = 'admin/settings/cronJob/CronJobController/energyDataUpdate';
$route['admin/cron/hul-nesa-api/image-data-update'] = 'admin/settings/cronJob/IOTDataTransferController/daynamicApiDataUpdate';
$route['admin/cron/hul-nesa-api/image-delete-api'] = 'admin/settings/cronJob/IOTDataTransferController/removeImaged';

// #vipin@19Feb2024 api to check expiry of modules 
$route['api/v3/module/expiry'] = 'api/v3/module/ModuleControllerApi/moduleExpiry';

// #vipin@19Feb2024 cronjob for whatsapp in pcro report of hulnesa 
$route['cronjob/formviaform/pcro/audit-whatsapp'] = 'admin/form_via_form/FormViaFormNotificationController/auditWhatsAppNotificationPCRO';

// #vipin@19Feb2024 cronjob for whatsapp in crqs report of hulnesa 
$route['cronjob/formviaform/crqs/audit-whatsapp'] = 'admin/form_via_form/FormViaFormNotificationController/auditWhatsAppNotificationCRQS';

// #vipin@19Feb2024 url for whatsapp for app 
$route['formviaform/wp_url'] = 'admin/form_via_form/FormViaFormNotificationController/wp_url';

// #vipin@08Mar2024 new ajax pagination report 
$route['admin/formviaform/report/detailed/form/audits/new/(:num)'] = "admin/form_via_form/FormViaFormReportController/newreportformaudits/$1";

/*@Nilesh@29-feb-24- ESG complied report new*/
$route['admin/formviaform/report/esg-complied-report/amber'] = 'admin/form_via_form/esg-report/FormEsgController/esgCompliedReportAmber';
/*end*/

//@kiran@050302024-#sequenceapproval-Multiple-approval history
$route['api/v3/formviaform/approval-history'] = 'api/v3/formviaform/FormApprovalControllerApi/historyApprovals';
$route['api/v3/formviaform/approval-store'] = 'api/v3/formviaform/FormApprovalControllerApi/approvalSubmitNew';
//Web
$route['admin/web/formviaform/approval/audit-list'] = 'admin/form_via_form/webaudit/v3web/FormWebApprovalController/approvalList';
$route['admin/web/formviaform/approval/audit-detail/(:num)'] = 'admin/form_via_form/webaudit/v3web/FormWebApprovalController/approvalDetail/$1';
$route['admin/web/formviaform/approval/audit-store'] = 'admin/form_via_form/webaudit/v3web/FormWebApprovalController/approvalStore';
//End@kiran#sequenceapproval

/*------------------ Module Subscription -------------------*/
//@maulik@11Mar2024-#module subscription
$route['admin/module/module-subscription/(:num)'] = 'admin/form_via_form/ModuleSubscriptionController/getSubscriptionPage/$1';
$route['admin/module/module-subscription/renew-mail-notification/(:num)'] = 'admin/form_via_form/ModuleSubscriptionController/subscriptionRenewMailNotification/$1';
$route['admin/module/module-subscription/store'] = 'admin/form_via_form/ModuleSubscriptionController/moduleSubscriptionStore';
// End@maulik@11Mar2024-#module subscription
// @maulik@10April2024-#module subscription renew form
$route['admin/module/module-subscription/renew/(:num)'] = 'admin/form_via_form/ModuleSubscriptionController/renewSubscriptionPage/$1';
// @maulik@12April2024-#module subscription payment form
$route['admin/module/module-subscription/payment/(:num)'] = 'admin/module/ModuleSubscriptionPaymentController/moduleSubscriptionPayment/$1';
$route['admin/module/module-subscription/payment/store'] = 'admin/module/ModuleSubscriptionPaymentController/moduleSubscriptionPaymentStore';
// $route['admin/module/module-subscription/payment/list(:num)'] = 'admin/module/ModuleSubscriptionPaymentController/getSubscriptionPayments/$1';
// End 
/*------------------ End Module Subscription -------------------*/


//activity detail new screen #vipin@14Mar2024
$route['admin/web/formviaform/main/auditedform/detail/new/(:any)'] = 'admin/form_via_form/webaudit/v3web/FormWebActivityController/activityDetail/$1';
$route['admin/web/formviaform/webaudit/mainform/audit-nc-detail'] = 'admin/form_via_form/webaudit/v3web/FormWebActivityController/ncDetail';

//@maulik@13Mar2024-#module flag Activity list and detailed screen content to be dynamic
$route['admin/module/module-flag/(:num)'] = 'admin/module/ModuleFlagController/moduleFlag/$1';
$route['admin/module/dynamiclabelstore'] = 'admin/module/ModuleFlagController/LabelDynamicStore';
//End@maulik@13Mar2024-#module flag 

// @Nilesh@13032024-picl data transfer api
$route['admin/cron-job/picl-data-transfer'] = 'admin/settings/cronJob/IOTDataTransferController/rowDataTransfer';
// end

//check Already Audit api #vipin@19Mar2024
$route['api/v3/formviaform/audit/already'] = "api/v3/formviaform/FormQuestionControllerApi/alreadyAuditCheck";

// @Nilesh@23032024-things connect report list 
$route['api/v3/things-connect/houry-report-api'] = 'api/v3/things_connect/ThingsConnectReportController/HPRReport';

$route['admin/cron/job/hul-nesa/store-procedure'] = 'admin/settings/cronJob/CronJobController/nesaStoreProcedure';
// end

// @Maulik@28032024-module subscription modifications cronjob mail
$route['admin/cron-job/modules-expiration'] = 'admin/module/ModuleCronjobController/sendModuleExpirationMail';
// end

// @Maulik@02042024-api for module expiry
$route['api/v3/module/expiry-new'] = 'api/v3/module/ModuleControllerApi/moduleExpiryNew';
// end
$route['admin/cron/job/count-bool/to-quarter-table'] = 'admin/settings/cronJob/CronJobController/countboolToQuarterTable';
//$route['admin/formviaform/main/field/store/new/sectionwise/excelupload/new'] = 'admin/form_via_form/FormViaFormMainQuestionController/excelUploadMainFormNew'; //@kiran@26082025#standardexcelupload - line commented
// end

#Mitesh@08April2024
$route['admin/formviaform/main/field/excel-upload/(:num)'] = 'admin/form_via_form/FormViaFormMainQuestionController/uploadExcel/$1';
$route['admin/formviaform/main/field/mismatch-pqcs-view/(:num)'] = 'admin/form_via_form/FormViaFormMainQuestionController/viewMismatchPqcs/$1'; //@mitesh@16092026#MismatchPqcsViewReport
$route['admin/formviaform/main/field/process-excel'] = 'admin/form_via_form/FormViaFormMainQuestionController/processExcel';
#Mitesh@08April2024

//#vipin task to me new screen as app
$route['admin/web/formviaform/tasktome/nc-list'] = 'admin/form_via_form/webaudit/v3web/FormWebTaskToMeController/ncTaskList';
$route['admin/web/formviaform/tasktome/approval/audit-list'] = 'admin/form_via_form/webaudit/v3web/FormWebTaskToMeController/auditApprovals';
$route['admin/web/formviaform/tasktome/nc-audit-list'] = 'admin/form_via_form/webaudit/v3web/FormWebTaskToMeController/ncAuditTaskList';
$route['admin/web/formviaform/tasktome/nc-audit-list-detail/(:num)'] = 'admin/form_via_form/webaudit/v3web/FormWebTaskToMeController/ncAuditTaskListDetail/$1';
$route['admin/web/formviaform/tasktome/nc-detail'] = 'admin/form_via_form/webaudit/v3web/FormWebTaskToMeController/ncDataDetail';
$route['admin/web/formviaform/tasktome/secondary-form-list'] = 'admin/form_via_form/webaudit/v3web/FormWebTaskToMeController/secondaryFormTaskList';
$route['admin/web/formviaform/tasktome/secondary-form-detail'] = 'admin/form_via_form/webaudit/v3web/FormWebTaskToMeController/secondaryFormlist';
$route['admin/web/formviaform/tasktome/sub-form-list'] = 'admin/form_via_form/webaudit/v3web/FormWebTaskToMeController/subFormTaskList';
$route['admin/web/formviaform/tasktome/sub-form-detail'] = 'admin/form_via_form/webaudit/v3web/FormWebTaskToMeController/subFormlist';
// @nilesh@15042024-batch data edit
$route['admin/audit/batch/data/edit/(:num)'] = 'admin/audit/webaudit/AuditDashModuleController/editBatchData/$1';
$route['api/audit-data/upload/to/iot/data'] = "api/v3/cronjob-apis/OpenApiController/updateAuditDataToIotData";
$route['api/hero/send/sap/data'] = 'admin/settings/cronJob/IOTDataTransferController/sendSapData';
$route['api/hero/sap/send/data/new'] = 'admin/settings/cronJob/IOTDataTransferController/sapDataSendNew';
$route['admin/amber/production/data/insert'] = "admin/settings/cronJob/IOTDataTransferController/insertMinutesData";
$route['admin/dellorto/production/data/insert'] = "admin/settings/cronJob/IOTDataTransferController/dellortoProductionDataTransfer";
$route['admin/dabur/production/data/insert'] = "admin/settings/cronJob/IOTDataTransferController/daburProductionDataTransfer";
// $route['admin/company/data/deletion/cron'] = "admin/settings/cronJob/CronJobController/companydataDeleteCron";
// end

//@maulik@22April2024- Module details form creation
$route['admin/module/details/(:num)'] = 'admin/module/ModuleController/moduleDetails/$1';
$route['admin/module/details/storeDetails'] = 'admin/module/ModuleController/storeDetails';
$route['admin/module/details/storeDetails/delete/(:num)'] = 'admin/module/ModuleController/moduleDetailDelete/$1'; //@kiran@01042025#moduledetailnewrow
//End 
//activity detail new screen #vipin@12Apr2024
$route['admin/web/formviaform/main/auditedform/list'] = "admin/form_via_form/webaudit/FormViaFormWebController/auditsListNew";
$route['admin/web/formviaform/main/auditedforms'] = 'admin/form_via_form/webaudit/v3web/FormWebActivityController/activityList';
$route['admin/web/formviaform/main/delete_draft/(:num)'] = 'admin/form_via_form/webaudit/v3web/FormWebActivityController/deleteDraft/$1';
$route['admin/web/formviaform/main/auditedform/list/detail/(:any)'] = 'admin/form_via_form/webaudit/v3web/FormWebActivityController/activityDataDetail/$1';
$route['admin/web/formviaform/main/draft/section/list/(:any)/(:any)'] = 'admin/form_via_form/webaudit/v3web/FormWebActivityController/draftSectionList/$1/$2';


//for mandatory password change #vipin@24Apr2024
//$route['user/reset/mandatorypassword/(:any)'] =  'admin/user/UserController/mandatoryNewPassword/$1';
//$route['user/reset/mandatorypassword_store'] =  'admin/user/UserController/mandatoryNewPasswordStore';

//@kiran@24022026#newvapt2026
$route['user/reset/mandatorypassword/(:any)'] =  'admin/user/UserNewController/mandatoryNewPassword/$1';
$route['user/reset/mandatorypassword_store'] =  'admin/user/UserNewController/mandatoryNewPasswordStore';
//end@kiran

// end
// @Nilesh@30042024#iot cron url 
$route['admin/iot/on-change/cron'] = 'admin/settings/cronJob/IOTCronJobController/cronJobOnChnagePlcData';
$route['admin/iot/cron/offline/machine/alert'] = 'admin/settings/cronJob/IOTCronJobController/sendOfflineMachineReport';
$route['admin/iot/cron/plan-expiry-alert'] = 'admin/settings/cronJob/IOTCronJobController/planExpiryAlert';
$route['admin/things-connect/iot/downtime/report'] = 'admin/computervision/ThingsConnectReportController/downtimeReport';
$route['admin/picl/line/data/store'] = 'admin/settings/cronJob/IOTDataTransferController/piclLineDataStore';
$route['admin/amber-pr/plan/production/data/insert'] = "admin/settings/cronJob/IOTDataTransferController/amberPrPlanDataInsert";
$route['admin/pravartaka/plan/production/data/insert'] = "admin/settings/cronJob/IOTDataTransferController/pravartakaPlanDataInsert";
$route['admin/minda/plan/production/data/insert'] = "admin/settings/cronJob/IOTDataTransferController/mindaPlanDataInsert";
$route['admin/amber/kasna/plan/production/data/insert'] = "admin/settings/cronJob/IOTDataTransferController/amberkasnaPlanDataInsert";
$route['admin/dabur/micro/services/data/store'] = 'admin/settings/cronJob/IOTDataTransferController/microServiceDaburDataTransfer';
$route['admin/pravartaka/ems/data/transfer'] = 'admin/settings/cronJob/IOTDataTransferController/parvartakaEMSDataTransfer';
$route['admin/amber/auto-brazing/data/transfer'] = 'admin/settings/cronJob/IOTDataTransferController/amberAutoBrazingData';
$route['admin/cron/amber/dehradun/data/transfer'] = 'admin/settings/cronJob/IOTDataTransferController/amberDehradunPlanData';
$route['admin/cron/amber/rudrapur/data/transfer'] = 'admin/settings/cronJob/IOTDataTransferController/amberRudrapurPlanData';
$route['admin/cron/amber/rajpura/data/transfer'] = 'admin/settings/cronJob/IOTDataTransferController/amberRajpuraPlanData';
$route['admin/cron/amber/jhajjar/data/transfer'] = 'admin/settings/cronJob/IOTDataTransferController/amberAmberjhajjarPlanData';
// end

//@kiran@17052024 - Fresh sync button ESG
$route['admin/formviaform/report/freshSync'] = 'admin/form_via_form/esg-report/FormEsgController/freshSync';

//@Maulik@25052024 - TTM dynamic button for report linkage
$route['admin/module/formviaform/ttm-dynamic-button'] = 'admin/module/ModuleDynamicButtonController/dynamiButtonScreen';
//@Maulik@27052024 - TTM dynamic button for report linkage
$route['admin/module/ttm/dynamic-button/store'] = 'admin/module/ModuleDynamicButtonController/dynamiButtonStore';
$route['admin/module/formviaform/ttm-dynamic-button/delete/(:any)'] = 'admin/module/ModuleDynamicButtonController/dynamiButtonDelete/$1';

//24/05/2024 mutliple database machine status update
$route['api/v3/multi/machine/status-update1'] = "api/v3/cronjob-apis/DashboardMultipleDatabaseReportControllerApi/machineUpdate";
$route['api/v3/main/form/submission/data-update1'] = "api/v3/cronjob-apis/DashboardMultipleDatabaseReportControllerApi/submissionUpdate";
$route['admin/cronJob/company/machine/data-update1'] = "admin/settings/cronJob/CronJobReportController/multiMachineStatusUpdate1";
$route['api/v3/multi/machine/po-detail-update'] = "api/v3/cronjob-apis/DashboardMultipleDatabaseReportControllerApi/poDetails";
$route['admin/cronJob/company/machine/po-detail-update1'] = "admin/settings/cronJob/CronJobReportController/multiPoDetailUpdate";
$route['api/v3/multi/machine/main-form-submission-data'] = "api/v3/cronjob-apis/DashboardMultipleDatabaseReportControllerApi/mainFormSubmissionData";
$route['admin/cronJob/company/machine/main-form-submission-update1'] = "admin/settings/cronJob/CronJobReportController/formSubmissionUpdate";
$route['api/v3/multi/machine/form-detail-data'] = "api/v3/cronjob-apis/DashboardMultipleDatabaseReportControllerApi/formDetails";
$route['admin/cronJob/company/machine/form-detail-data-update'] = "admin/settings/cronJob/CronJobReportController/formDetailUpdate";


//@prem@14/06/2024 mutliple opd medicine stock
$route['api/v3/multi/machine/opd-medicine-stock-data'] = "api/v3/cronjob-apis/DashboardMultipleDatabaseReportControllerApi/opdMedicineStockData";
$route['admin/cronJob/company/machine/opd-medicine-stock-update'] = "admin/settings/cronJob/CronJobReportController/opdMedicineStockUpdate";

$route['api/v3/multi/machine/dellorto-plan-production-data'] = "api/v3/cronjob-apis/DashboardDellortoMultipleDatabaseReportControllerApi/dellortoPlanProductionData";
$route['admin/cronJob/company/machine/dellorto-plan-production-update-data'] = "admin/settings/cronJob/CronJobDellortoReportController/dellortoPlanProductionUpdateData";
// end

//@kiran@05062024#hidequestionapi - Hide question api based
$route['api/v3/formviaform/question/hide-questions'] = 'api/v3/formviaform/FormQuestionNewControllerApi/hideQuestionApi';
$route['api/v3/formviaform/questions'] = 'api/v3/formviaform/FormQuestionNewControllerApi/questionListApi';
//End
// @Nilesh@12062024 module data dwonload
$route['admin/module/data/download/(:any)'] = 'admin/module/ModuleController/downloadModuleExcel/$1';
$route['admin/module/offline/machine/alert/(:any)'] = "admin/module/ModuleController/machineOfflineSetting/$1";
$route['admin/module/offline/machine/delete/(:any)'] = "admin/module/ModuleController/machineOfflineAlertDelete/$1";
$route['admin/things/connect/external/dashboard/(:any)'] = "admin/things_connect/ThingsConnectDashboardController/externalDashboard/$1";
$route['admin/amber/micro/services/cron'] = "admin/settings/cronJob/IOTCronJobController/amberMicroService";
$route['admin/amber/breakdown/micro/service'] = "admin/settings/cronJob/IOTCronJobController/amberBreakdownMicroService";
$route['admin/amber/micro/service/secondry/form/sumission/testing'] = "admin/settings/cronJob/IOTCronJobController/ambermicroserviceSecondryFormSumbissionTest";
$route['admin/amber/micro/service/secondry/form/sumission'] = "admin/settings/cronJob/IOTCronJobController/ambermicroserviceSecondryFormSumbission";

$route['admin/module/plan/expiry/alert/(:any)'] = "admin/module/ModuleController/planExpiryConfig/$1";
// end

//@gunjan@17062024 - PCQS excel upload
$route['admin/formviaform/main/field/store/new/sectionwise/excelupload/newPCQS'] = 'admin/form_via_form/FormViaFormMainQuestionController/excelUploadMainFormNewPQCS';
//@gunjan@20062024 - api for creating schedule
$route['api/v3/schedule'] = "api/v3/microservices/MicroservicesApiController/scheduleStores";
//@gunjan@20062024 - api for updating workflow status
$route['api/v3/workflow'] = "api/v3/microservices/MicroservicesApiController/workFlowStatus";
//@gunjan@20062024 - api for approving audit
$route['api/v3/auditApprove'] = "api/v3/microservices/MicroservicesApiController/auditApprove";
//@gunjan@20062024 - api for approving audit
$route['api/v3/formNameAppend'] = "api/v3/microservices/MicroservicesApiController/formNameAppend";

$route['api/v3/formAnswerUpdate'] = "api/v3/microservices/MicroservicesApiController/formAnswerUpdate";

//@maulik@21022025 - api for updating task responsibility id, task_assigned_At
$route['api/v3/taskResponsibilyUpdate'] = "api/v3/microservices/MicroservicesApiController/updateResponsibilityId";

//@gunjan@24062024 - for approving multiple NC audit with checkbox
$route['admin/web/formviaform/auditApprove'] = 'admin/form_via_form/webaudit/FormViaFormWebController/formviaformApproveAudit';

//@kiran@25062024#ncapprovalweb - NC approval fuctionality in web
$route['admin/web/formviaform/tasktome/nc-approval-list'] = "admin/form_via_form/webaudit/v3web/FormWebTaskToMeController/ncApprovalList";
$route['admin/web/formviaform/tasktome/nc-approval-detail'] = "admin/form_via_form/webaudit/v3web/FormWebTaskToMeController/ncApprovalDetail";
$route['admin/web/formviaform/tasktome/nc-approval-store'] = "admin/form_via_form/webaudit/v3web/FormWebTaskToMeController/ncApprovalStore";
//End@kiran

//@prem@29/06/2024 Amber plan production data
$route['api/v3/multi/machine/amber-plan-production-data'] = "api/v3/cronjob-apis/DashboardAmberPlanDataControllerApi/amberPlanProductionData";
$route['admin/cronJob/company/machine/amber-plan-data-update'] = "admin/settings/cronJob/CronJobAmberReportController/amberPlanDataUpdate";

// @Nilesh@04072024 EMS Data Transfer fro amber 
$route['admin/amber/ems/data/transfer'] = 'admin/settings/cronJob/IOTDataTransferController/amberEMSDataTransfer';
$route['admin/amber/ems/data/transfer/module'] = 'admin/settings/cronJob/IOTDataTransferController/amberEMSDataTransferNew';
$route['admin/amber/injection-molding/ems-data-transfer'] = 'admin/settings/cronJob/IOTDataTransferController/amberInjectionMoldingEMSDataTransferNew';
$route['admin/amber/heat-exchanger/ems-data-transfer'] = 'admin/settings/cronJob/IOTDataTransferController/amberHeatExchangerEMSDataTransferNew';
$route['admin/amberj/plan/production/data/transfer'] = 'admin/settings/cronJob/IOTDataTransferController/amberAmberrjPlanData';
// end

//@gunjan@01072024 - NC Approval Audit tab for task to me section
$route['admin/web/formviaform/tasktome/nc-audit-approval-list'] = 'admin/form_via_form/webaudit/v3web/FormWebNcAuditApprovalController/ncAuditApprovalTaskList';
$route['api/v3/formviaform/task-to-me/nc-list-audits-approval'] = 'api/v3/formviaform/FormTaskAuditApprovalControllerApi/allAuditNCList'; #List of main form which has NC
$route['admin/web/formviaform/tasktome/nc-audit-approval-list-detail/(:num)'] = 'admin/form_via_form/webaudit/v3web/FormWebNcAuditApprovalController/ncAuditTaskListDetail/$1';
$route['api/v3/formviaform/task-to-me/nc-sentforapproval-list'] = 'api/v3/formviaform/FormTaskAuditApprovalControllerApi/auditNCList';

//@gunjan@24062024 - for approving multiple NC audit with checkbox
$route['admin/web/formviaform/auditStatus'] = 'admin/form_via_form/webaudit/v3web/FormWebNcAuditApprovalController/formviaformApproveRejectAudit';

//@gunjan@24062024 - for approving multiple NC audit with checkbox
$route['api/v3/bot/users/secondary-auditable'] = "api/v3/microservices/MicroservicesApiController/secondaryAuditable";

//@kiran@05072024#botforbutton - Dynamic bot button click api call
$route['api/v3/bot-button/api-call'] = "api/v3/formviaform/BotControllerApi/botBtnApi";
//End

//@Nilesh@09072024#date wise rejection report
$route['admin/things/connect/rejection/report'] = "admin/computervision/ThingsConnectReportController/rejectionReport";
// end

//@kiran@10072024#boldreportdfos
$route['admin/bold-report/view'] = 'admin/bold-report/BoldReportController/index';
//End

$route['admin/things/connect/downtime/report'] = "admin/computervision/ThingsConnectReportController/dailyDowntimeReport";
$route['admin/minda/vertical-moulding/plan-data-transfer/cron'] = "admin/settings/cronJob/IOTDataTransferController/mindaVerticalMouldingPlanData";
$route['admin/minda/press-shop/plan-data-transfer/cron'] = "admin/settings/cronJob/IOTDataTransferController/mindaPressShopData";
// end

//@maulik@11072024 - Save section settings
$route['admin/formviaform/main/field/store/section-setting'] = 'admin/form_via_form/FormViaFormMainQuestionController/formViaFormMainSectionSettingsStore';
//end

//@mitesh@23042025#SaveSectionImageNew
$route['admin/formviaform/main/section/upload-section-image'] = 'admin/form_via_form/FormViaFormMainQuestionController/saveSectionImage';
$route['admin/formviaform/main/section/delete-section-image'] = 'admin/form_via_form/FormViaFormMainQuestionController/deleteSectionImage';
//end

//@gunjan@16072024 - Api for multiple appove and reject NCS form NC Audit Approve Tab
$route['api/v3/formviaform/task-to-me/nc-sentforapproval'] = 'api/v3/formviaform/FormTaskAuditApprovalControllerApi/formviaformApproveAudit';
//end

//@maulik@15072024 - Section Clone
$route['admin/formviaform/main/section/clone-section/(:any)/(:any)'] = 'admin/form_via_form/FormViaFormMainSectionCloneController/sectionClone/$1/$2';
//end

// @Nilesh@16072024##-downtime add form 
$route['admin/things/connect/downtime/add'] = "admin/computervision/ThingsConnectReportController/downtimeAdd";
// end

// @Nilesh@26072024##-hourly plan production report 
$route['admin/things-connect/hourly-plan-production/report'] = "admin/things_connect/ThingsConnectReportController/hourlyReport";
$route['admin/things-connect/hourly-plan-production/report-filter'] = "admin/things_connect/ThingsConnectReportController/hourlyReportFilter";
// @Nilesh@31072024##-daily plan production report
$route['admin/things-connect/daily-plan-production/report'] = "admin/things_connect/ThingsConnectReportController/dailyReport";
$route['admin/things-connect/daily-plan-production/report-filter'] = "admin/things_connect/ThingsConnectReportController/dailyReportFilter";
// @Nilesh@31072024##-multi resource plan production report
$route['admin/things-connect/multi-machine/plan-production/report'] = "admin/things_connect/ThingsConnectReportController/multiMachineReport";
$route['admin/things-connect/multi-machine/plan-production/report-filter'] = "admin/things_connect/ThingsConnectReportController/multiMachineReportFilter";
// end
// @Nilesh@31072024 ##- minute wise plan production transfer for all server and module cron url 
$route['admin/cron-job/minute-wise/plan-production-update'] = 'admin/settings/cronJob/IOTDataTransferController/planProductionTransfer';
$route['admin/cron-job/ems-monitoring-data-transfer'] = 'admin/settings/cronJob/IOTDataTransferController/emsDataTransfer';
// end

//@kiran@02082024#saveasdraftapikiran
$route['api/v3/formviaform/sections'] = 'api/v3/formviaform/FormQuestionNewControllerApi/sectionListApi';
//End

// @Maulik@02082024 - route for adding server domain 
$route['admin/server-domain/list'] = 'admin/settings/EmailDomainController/addServerDomain';
$route['admin/server-domain/store'] = 'admin/settings/EmailDomainController/serverDomainStore';
$route['admin/server-domain/delete/(:any)'] = 'admin/settings/EmailDomainController/deleteDomain/$1';

$route['admin/server-domain/mapDomains'] = 'admin/settings/EmailDomainController/mapServerDomain';
$route['admin/server-domain/viewMappings'] = 'admin/settings/EmailDomainController/viewMappings';
$route['admin/server-domain/getMappings'] = 'admin/settings/EmailDomainController/getMappingData';
$route['admin/server-domain/deleteMapping'] = 'admin/settings/EmailDomainController/deleteMapping';

$route['admin/server-domain/bulk-upload'] = 'admin/settings/EmailDomainController/domainUploadCSV';
$route['admin/server-domain/insert/csv'] = 'admin/settings/EmailDomainController/domainInsertCSV';

// end
//@maulik@07082024 - Api for update tag serial id
$route['api/v3/formviaform/update/tag_serial_id'] = 'api/v3/formviaform/FormAuditControllerApi/updateTagSerialId';
//end
// end

// @mitesh@05082024 - Audit store new API for save as draft
$route['api/v3/formviaform/mainform/audit/insert/repeatsection'] = 'api/v2/FormViaFormMainSectionWiseControllerApiV3/mainformInsertRepeatSection';

// @Nilesh@06082024##- houlry data and daily transfer cron 
$route['admin/cron-job/hourly-plan-data-transfer'] = 'admin/settings/cronJob/IOTDataTransferController/hourlyPlanProductionCron';
$route['admin/cron-job/daily-plan-data-transfer'] = 'admin/settings/cronJob/IOTDataTransferController/dailyPlanProductionCron';
// end

// @Nilesh@08082024##- production planning for plan manger role
$route['admin/things/connect/production-planning'] = 'admin/things_connect/ThingsConnectDashboardController/productionPlanning';
$route['admin/things/connect/production-planning/filter'] = 'admin/things_connect/ThingsConnectDashboardController/productionPlanningFilter';
$route['admin/digital-twin-new/planning-machines'] = 'admin/things_connect/ThingsConnectDashboardController/machinePlan';
$route['admin/digital-twin-new/planning-machines/machines-filter'] = 'admin/things_connect/ThingsConnectDashboardController/machinePlanFilter';
// end

// @Nilesh@09082024## downtime & Rejection Report
$route['admin/things-connect/downtime-report'] = 'admin/things_connect/ThingsConnectReportController/downtimeReport';
$route['admin/things-connect/downtime-report-filter'] = 'admin/things_connect/ThingsConnectReportController/downtimeReportFilter';
// end

//@gunjan@14-08-2024
$route['api/v4/formviaform/audit-detail-forms-new/(:num)'] = 'api/v4/formviaform/FormAuditControllerNewApi/auditdetailFormsNew/$1'; //Api for activity list
$route['api/v4/formviaform/task-to-me/nc-closure-secondary-forms/(:num)'] = 'api/v4/formviaform/FormNCDetailController/NcClosureForm/$1'; // API for NC audit closure,secondary and pending forms
$route['api/v4/formviaform/secondary-forms-audit-list'] = 'api/v4/formviaform/FormNCDetailController/secondaryFormAuditList'; // API for NC audit closure,secondary and pending forms
$route['api/v4/formviaform/task-to-me/secondaryClosureForms/(:num)'] = 'api/v4/formviaform/FormNCDetailController/secondaryFormsClosure/$1'; //Api for NC audit secondary closure forms
// end

$route['admin/things-connect/rejection-report'] = 'admin/things_connect/ThingsConnectReportController/rejectionReport';
$route['admin/things-connect/rejection-report-filter'] = 'admin/things_connect/ThingsConnectReportController/rejectionReportFilter';
// end

// @maulik@16-08-2024 #userperson
$route['admin/user-persona/user-group-add'] = 'admin/user_persona/UserPersonaController/userGroupAddView';
$route['admin/user-persona/group/insert'] = 'admin/user_persona/UserPersonaController/userGroupStore';

$route['admin/user-persona/manage-groups'] = 'admin/user_persona/UserPersonaController/manageGroups';
$route['admin/user-persona/group/delete/(:any)'] = 'admin/user_persona/UserPersonaController/userGroupDelete/$1';

$route['admin/user-persona/manage-controls'] = 'admin/user_persona/UserPersonaController/manageControls';
$route['admin/user-persona/save-controls'] = 'admin/user_persona/UserPersonaController/saveControls';

// end

// @Maulik@21082024## setup infra new ui changes
$route['admin/infra/view/new'] = 'admin/settings/infra/SetupInfraNewController/setupInfraView';
// end@Maulik

// @Gunjan@24082024## api to update tag_serial_id on basis of audit id.
$route['api/v3/audit-tag'] = "api/v3/microservices/MicroservicesApiController/updateTagSerialID";
// end

//@kiran@28082024#labauditreport
$route['admin/formviaform/lab/audit/list'] = 'admin/form_via_form/FormViaFormReportController/reportLabAuditList';
//end

// @Maulik@03092024 -##changepreview Change preview new UI
$route['admin/formviaform/main/field/orderchange/new/(:any)'] = 'admin/form_via_form/change_preview/ChangePreviewController/formViaFormFieldMainOrderChange/$1';
$route['admin/formviaform/main/field/questions/(:any)/(:any)'] = 'admin/form_via_form/change_preview/ChangePreviewController/getQuestionsBySection/$1/$2';
//end
// @Nilesh@06092024##-amber jhajjar micro server for main form submission & secondry form submission
$route['admin/micro/service/main-form-submission'] = "admin/settings/cronJob/IOTCronJobController/formsubmissiontriggercheck";
// end

//@kiran@09092024 - Refresh Device token api re-added
$route['api/v1/refresh/devicetoken'] = 'api/v1/UserController/refreshToken';
//end

//@gunjan@10092024 - API to remove media from folder
$route['api/v4/media/removeImage'] = 'api/v4/formviaform/MediaController/removeImage';
//end

// @Maulik@11092024##botapinewmenu- Bot api new page
$route['admin/bot-api/add'] = "admin/module/BotApiAdminController/botAPIAdd";
$route['admin/bot-api/store'] = "admin/module/BotApiAdminController/botAPIStore";
$route['admin/bot-api/delete/(:any)'] = "admin/module/BotApiAdminController/botApiDelete/$1";
// end

// @Nilesh@11092024##-machine plan production calculation cron (transfer data to houlry basis)
$route['admin/iot/cron/plan/data/transfer'] = 'admin/settings/cronJob/IOTCronJobController/iotPlanProductionTransfer';
$route['admin/iot/combined/oee/data'] = 'admin/OpenUrlController/machineOeedata';
// end

//@kiran@13092024#newsubmissionapi
$route['api/v4/formviaform/audit-submission'] = 'api/v4/formviaform/FormAuditSubmissionControllerApi/auditSubmit';
//end

//@kiran@25042024 - Feature - Audit History with NC details On (i) button - API 
$route['api/v3/formviaform/mainform/question-info'] = "api/v3/formviaform/FormQuestionNewControllerApi/questionInfoViewApi";
//end

//@mitesh@25092024
$route['api/v3/question-info-web-view'] = "api/v3/formviaform/FormQuestionNewControllerApi/questionInfoWeb";

// @Nilesh@01102024##-combined oee data api
$route['api/v3/things-connect/combined/oee/data'] = 'api/v3/things_connect/ThingsConnectReportController/combinedOEEData';
// @maulik@30092024 ##changePasswordNewForm
$route['admin/user/change-password'] = "admin/user/UserController/changePassword";
//$route['admin/user/change-password-store'] = "admin/user/UserController/changePasswordStore";
$route['admin/user-new/change-password-store'] = "admin/user/UserNewController/changePasswordStore";//@kiran@24022026newvapt2026

//@kiran@01102024
$route['api/v3/module-list'] = 'api/v3/formviaform/ModuleControllerApi/moduleList';
//end

//@gunjan@08102024 - Send push notification - Api
$route['api/v3/push-notification'] = 'api/v3/PushNotificationApi/pushNotification';
//end
// @Nilesh@10102024##Wip Traceability Assembly Line-5 data transfer cron-url
$route['admin/wip/traceablility-assembly-line-5/data/transfer'] = 'admin/settings/cronJob/IOTCronJobController/wipTraceabilityAssemblyLine5';
// end

//@gunjan@30092024 - MFA feature
//$route['api/v4/verify_otp'] = "api/v4/UserController/verify_otp"; // Api for verify otp 
//$route['user/verifyOtp'] = "admin/user/LoginController/verifyOtp"; // verify otp view
$route['user/verifyOtp'] = "admin/login/UserLoginController/verifyOtp"; // verify otp view
$route['user/cancelOtp'] = "admin/login/UserLoginController/cancelMfaOtp"; // abandon MFA, back to sign in
//$route['api/v4/send_otp'] = "api/v4/UserController/resend_otp"; // Api for resend otp
//@end

$route['api/v4/verify_otp'] = "api/v4/UserController/verify_otp"; // Api for verify otp 
$route['api/v4/send_otp'] = "api/v4/UserController/resend_otp"; // Api for resend otp

//@gunjan@16102024 - screen for 90 days password policy
// $route['user/reset/newpassword/(:any)'] =  'admin/user/LoginController/newPassword/$1';
// $route['user/reset/newPasswordStore'] =  'admin/user/LoginController/newPasswordStore';
$route['user/reset/newpassword/(:any)'] =  'admin/login/UserLoginController/newPassword/$1';
$route['user/reset/newPasswordStore'] =  'admin/login/UserLoginController/newPasswordStore';


//@gunjan@17102024 - NDP PQCS Upload
$route['admin/formviaform/main/field/ndp-excel'] = 'admin/form_via_form/FormViaFormMainQuestionController/PqcsNdpExcelUpload';
//@end
$route['admin/wip/traceablility-assembly-line/data/transfer'] = 'admin/settings/cronJob/IOTCronJobController/wipTraceabilityAssemblyLine';
// end

// @maulik@17102024 - ##workflowassignusers
$route['admin/formviaform/assigned-users/store'] = 'admin/form_via_form/FormViaFormGuiNewController/updateAssignedUser';


// @maulik@22102024 - ##multiple delete ifblock conditions
$route['admin/formviaform/ifblock/multipledelete'] = 'admin/form_via_form/FormViaFormWorkFlowController/multipleIfBlockConditionsDelete';
// end

//@kiran@23102024#grafanalogin
$route['admin/grafana/authorize'] = 'admin/user/grafana/GrafanaLoginController/authorize';
$route['admin/grafana/token'] = 'admin/user/grafana/GrafanaLoginController/grafanaToken';
$route['admin/grafana/userinfo'] = 'admin/user/grafana/GrafanaLoginController/userInfo';
$route['admin/grafana/clients'] = 'admin/user/grafana/GrafanaClientController/index';
$route['admin/grafana/clients/store'] = 'admin/user/grafana/GrafanaClientController/store';
//end

//@gunjan@20062024 - Get api for getting schedule start date with dynamic days addition
$route['api/v3/scheduleDate'] = "api/v3/microservices/drilldownApi/DrilldownApiController/scheduleStartDate";
$route['api/v3/scheduleEndDate/(:num)'] = "api/v3/microservices/drilldownApi/DrilldownApiController/scheduleEndDate/$1";

//@mitesh@15112024#notificationCountViaAjax
$route['admin/ttm_notification_count'] = 'admin/DashboardController/getNotificationCount';

// @Nilesh@15112024##-minute wise plan production transfer for all modules 
$route['api/v3/plan/production/transfer'] = "api/v3/things_connect/ThingConnectDataTransferController/iotPlanDataTransfer";

// @Maulik@04122024##-seperate page for add company 
$route['admin/company/add-company'] = 'admin/company/CompanyController/addCompany';

$route['api/v4/sample-post-api'] = "api/v4/UserController/sampleApi"; // Api for resend otp

// @maulik@15102024 - ## service ticket escalation api
$route['admin/setting/ticket/escalation/(:num)'] = 'admin/TicketController/serviceTicketEscalation/$1';
$route['api/v3/setting/ticket/escalation'] = 'api/v3/setting/RaiseTicketEscalationcontrollerApi/escalateTicket';
// end

//@gunjan@11122024 - Mandatory Password Alert view
$route['admin/mandatoryPasswordAlert'] = "admin/user/UserController/mandatoryPasswordAlert";

#@mitesh@19122024 - Image Repository - SuperAdmin
$route['admin/image-repository'] = "super_admin/ImageRepositoryController/createZip";
$route['admin/download-image-zip'] = "super_admin/ImageRepositoryController/downloadZip";
$route['api/download-image-zip/(:num)'] = "super_admin/ImageRepositoryController/downloadZip/$1";
// @maulik@24122024 - ## Module Image Upload
$route['admin/module-images/upload'] = 'admin/settings/ModuleImageController/addModuleImage';
$route['admin/module-images/store'] = 'admin/settings/ModuleImageController/storeModuleImage';

//@gunjan@27012025 - Nomenclature api for NPD 
$route['api/v3/formNameAppendNpd'] = "api/v3/microservices/MicroservicesApiController/formNameAppendNpd";
//@end

// @Nilesh@28012025##-manpower planning
$route['admin/things/connect/manpower-planning'] = 'admin/things_connect/ManPowerController/mapPlanningPlanning';
$route['admin/things/connect/manpower-planning/filter'] = 'admin/things_connect/ManPowerController/mapPlanningPlanningFilter';
$route['admin/things/connect/manpower-planning/store'] = 'admin/things_connect/ManPowerController/mapPlanningPlanningStore';
$route['admin/things/connect/manpower-planning/edit/(:num)/(:num)'] = 'admin/things_connect/ManPowerController/mapPlanningPlanningEdit/$1/$2';
$route['admin/things/connect/manpower-planning/update'] = 'admin/things_connect/ManPowerController/mapPlanningPlanningUpdate';
$route['admin/things/connect/manpower-planning/delete/(:num)'] = 'admin/things_connect/ManPowerController/mapPlanningPlanningDelete/$1';
$route['admin/things/connect/manpower-planning-report'] = 'admin/things_connect/ManPowerController/mapPlanningPlanningReport';
$route['admin/things_connect/machine-oee-show'] = 'admin/OpenUrlController/machine_oee_data';
// end

//@bhavesh - React implementation
$route['admin/user-profile'] = 'Welcome/userProfile';
$route['admin/session'] = 'Welcome/getSessionData';
$route['admin/bot-editor'] = 'Welcome/botEditor';
 
//CodeIgniter routing file to direct all unmatched routes to a specific controller or view.
//you can use a wildcard route to capture everything and pass it to the React app:
// $route['(:any)'] = 'Welcome/reactTest'; // React catch-all
$route['api/v4/save-bot-url'] = 'api/v4/BotApiController/saveBotUrl'; // @mitesh@08022025

// @Nilesh@17022025##-partitioned data report 
$route['admin/things-connect/partition-data-report'] = "admin/things_connect/PartitionController/partitionReport";
$route['admin/things-connect/partition-data-report-filter'] = "admin/things_connect/PartitionController/partitionReportFilter";
// end

//@gunjan@27012025 - Form status update api
$route['api/v3/formStatusUpdate'] = "api/v3/microservices/MicroservicesApiController/formStatusUpdate";


// @Nilesh@18022025##- production planning report for machine manager 
$route['admin/things/connect/production-planning-report'] = 'admin/things_connect/ThingsConnectReportController/productionPlanningReport';
$route['admin/things/connect/production-planning-report/filter'] = 'admin/things_connect/ThingsConnectReportController/productionPlanningReportFilter';
// end

// @Nilesh@28022025##-Onchange downtime and rejection report 
$route['admin/things-connect/on-change-rejection-report'] = "admin/things_connect/ThingsConnectReportController/onChangeRejectionReport";
$route['admin/things-connect/on-change-rejection-report-filter'] = "admin/things_connect/ThingsConnectReportController/onChangeRejectionReportFilter";
$route['admin/things-connect/on-change-downtime-report'] = "admin/things_connect/ThingsConnectReportController/onChangeDowntimeReport";
$route['admin/things-connect/on-change-downtime-report-filter'] = "admin/things_connect/ThingsConnectReportController/onChangeDowntimeReportFilter";
// end

//@gunjan@12032025 - Api to update closed_at,updated_at,bau_username,closed_remark in service_tickets table to close raise ticket with bot
$route['api/v3/closedServiceTicket'] = "api/v3/microservices/MicroservicesApiController/closedServiceTicket";
// @Nilesh@190325##-delete plan data 
$route['admin/things-connect/machine/plan/delete/(:num)'] = 'admin/things_connect/ThingsConnectDashboardController/deletePlan/$1';
$route['admin/reason/master/downtime-sub-reason/add/(:num)'] = 'admin/reason_master/ReasonMasterController/subReasonAdd/$1';
// end

// @Nilesh@250325## fin press downtime & production loss report
$route['admin/things-connect/fin-press-downtime/production-loss-report'] = 'admin/things_connect/ThingsConnectReportController/finPressDowntimeReport';
$route['admin/things-connect/fin-press-downtime/production-loss-report-filter'] = 'admin/things_connect/ThingsConnectReportController/finPressDowntimeReportFilter';
// end

// @maulik@01042024 ## verify auth and user_id ## append user_id and token
$route['api/v3/checkauth'] = "api/v3/microservices/MicroservicesApiController/checkAuth";

//@udit@29042025 - a dynamic Api to update any field using dynamic condition    
$route['api/v3/update_data'] = "api/v3/microservices/MicroservicesApiController/updateData";


//@kiran@03042025#companyselectscreenapp - Feature - Company Listing to be shown if IT Admin mapped with multiple companies - API
$route['api/v4/user/companies'] = 'api/v4/CompanySelectionControllerApi/userCompaniesList';
$route['api/v4/user/company-user-data'] = 'api/v4/CompanySelectionControllerApi/companyUserData';
//End@kiran

//@gunjan@04042025# PQCS2 for NPD 
$route['admin/formviaform/main/field/process-excel-npd'] = 'admin/form_via_form/FormViaFormMainQuestionController/processExcelNPD';
//End@gunjan

#@mitesh@14042025#DeletePQCSWorkFlow
$route['admin/formviaform/main/pqcs/delete/(:any)'] = "admin/form_via_form/FormViaFormMainQuestionController/deletePqcs/$1";

//@kiran@25042025 - Feature - 382122 - Route card view button in DFOS phone app - API
$route['api/v4/external-reports/list'] = 'api/v4/ExternalReportApiController/listReport';

#Nilesh@01022025##external api for downtime store
$route['api/v3/downtime/store'] = "api/v3/things_connect/ThingsConnectReportController/downtimeStore";

//@udit@29042025 - a dynamic Api to get data from single table  
$route['api/v3/single_table'] = "api/v3/microservices/MicroservicesApiController/singleTable";

//@udit@13052025 - a dynamic Api to get data from join table  
$route['api/v3/join_table'] = "api/v3/microservices/MicroservicesApiController/joinTable";

//@maulik@19052025 - Api to change task status  
$route['api/v3/changeTaskStatus'] = "api/v3/microservices/MicroservicesApiController/changeTaskStatus";

//@maulik@19052025 - Api to change task status  
$route['api/v3/changeTaskStatus'] = "api/v3/microservices/MicroservicesApiController/changeTaskStatus";

//@bhavesh - React implementation
$route['admin/Dcode'] = 'Welcome/reactDemo';
//@kiran@22052025#botcallsubmit - BOT call on audit submit
$route['api/v3/audit/bot-call-submit'] = 'api/v3/formviaform/BotAuditSubmissionController/botHandleSubmission';
//end

//@bhavesh@04062025 - Machine Add/Edit Info break into multiple pages
$route['admin/vendor/info'] = 'admin/settings/infra/infraSettings/LocationController/locationVendorInfoAdd';
$route['admin/xkonnect/info'] = 'admin/settings/infra/infraSettings/LocationController/locationXKonnectInfoAdd';
//@udit@12062025 - a dynamic Api to update any field using dynamic condition    
$route['api/v3/update_audit_approvers'] = "api/v3/microservices/MicroservicesApiController/updateAuditApprovers";

// NIlesh@13062025## module info add/edit screen 
$route['admin/module/info/(:any)'] = 'admin/module/ModuleController/moduleInfoEdit/$1';
$route['admin/module/info/data/store'] = 'admin/module/ModuleController/moduleInfoStore';
$route['admin/module/info/data/delete/(:num)'] = 'admin/module/ModuleController/moduleInfoDelete/$1';
$route['admin/module/info/data/view'] = 'admin/module/ModuleController/moduleInfoView';
// end

//@mitesh@19062025#MixPanelForImageClick
$route['admin/mixpanel-image-preview'] = 'admin/DashboardController/triggerMixPanelForImagePreview';

//@bhavesh26062025 - dynamic ui labels 
$route['admin/dynamiclabel/ui'] = 'admin/module/ModuleFlagController/dynamicUILabels';
//@kiran@25062025#qrlabelredirection - 386950 - Client requires a QR code printed on each route card to show the current state. - (Audit QR)
$route['admin/module/formviaform/qrlabel-redirection'] = 'admin/module/QRLabelRedirectController/index';
$route['admin/module/formviaform/qrlabel-redirection/store'] = 'admin/module/QRLabelRedirectController/store';
$route['admin/module/formviaform/qrlabel-redirection/delete'] = 'admin/module/QRLabelRedirectController/delete';
$route['api/v4/formviaform/validate/scanned-qrcode'] = 'api/v4/formviaform/QRcodeValidateController/QrcodeValidate';
//end@kiran
//@mitesh@19062025#MixPanelForImageClick
$route['admin/mixpanel-image-preview'] = 'admin/DashboardController/triggerMixPanelForImagePreview';

//@udit@24062025 - aicreation 
$route['api/v4/ai-generate'] = "api/v4/AICreationController/targetCreate";


//@udit@01072025#389429 - Digital Twin Welcome email Mail to be triggered on Send Email Button to users

$route['admin/digital-twin-new/send-mail'] = 'admin/digital_twin_new/DigitalTwinNewUserController/sendDigitalTwinWelcomeEmail';

// @Nilesh@09072025# module CR view 
$route['admin/module/cr/view/(:num)'] = "admin/module/ModuleController/CRView/$1";
$route['admin/module/cr/data/store'] = "admin/module/ModuleController/CRStore";
$route['admin/module/cr/data/delete/(:num)'] = 'admin/module/ModuleController/CRDelete/$1';
$route['admin/module/cr/points/add/(:num)/(:num)'] = "admin/module/ModuleController/CRPointAdd/$1/$2";
$route['admin/module/cr/points/data/store'] = "admin/module/ModuleController/CRPointsStore";
$route['admin/module/cr/points/data/delete/(:num)'] = "admin/module/ModuleController/CRPointDelete/$1";
// end

// @maulik@25072025 ## insert query script
$route['api/v3/insertData'] = "api/v3/microservices/MicroservicesApiController/insertScript";
//@bhavesh@08072025 - New Dashboard for Module Listing
$route['admin/dashboard/new'] = 'admin/DashboardController/dashboardModuleNewDesign';

// @nilesh@14072025# dashboard count api 
$route['api/v3/dashboard/data/api'] = 'api/v3/module/ModuleControllerApi/getCompanyActiveData';

// @Nilesh@21072025#tags creation bulk upload 
$route['admin/resource/tag/add'] = "admin/computervision/ComputerVisionController/tagCSV";
$route['admin/resource/tag/csv/store'] = "admin/computervision/ComputerVisionController/tagCSVStore";

//@kiran@26082025#standardexcelupload - Standard excel upload new-code
$route['admin/formviaform/main/field/store/new/sectionwise/excelupload/new'] = 'admin/form_via_form/FormStandardExcelController/standardExcelUpload';
//end@kiran

//@kiran@09092025#ncassigntab_itc
$route['admin/web/formviaform/tasktome/nc-assign-audit-list'] = 'admin/form_via_form/webaudit/v3web/FormNCassignController/ncAssignAuditList';
$route['admin/web/formviaform/tasktome/nc-assign-audit-list/detail/(:num)'] = 'admin/form_via_form/webaudit/v3web/FormNCassignController/ncAssignAuditListDetail/$1';

$route['admin/web/formviaform/tasktome/ncassign/get_assign_nc_modal/(:any)'] = 'admin/form_via_form/webaudit/v3web/FormNCassignController/getAssignNcModal/$1';
$route['admin/web/formviaform/tasktome/ncassign/assign_nc'] = 'admin/form_via_form/webaudit/v3web/FormNCassignController/ncAssignStore/$1';

$route['admin/web/formviaform/tasktome/ncassign/get_appprove_nc_modal/(:any)'] = 'admin/form_via_form/webaudit/v3web/FormNCassignController/getApproveNcModal/$1';
$route['admin/web/formviaform/tasktome/ncassign/approve_nc'] = 'admin/form_via_form/webaudit/v3web/FormNCassignController/ncassignApproveStore/$1';

$route['admin/web/formviaform/tasktome/get_answerdetail_model/(:any)'] = 'admin/form_via_form/webaudit/v3web/FormNCassignController/getAnswerdetailModel/$1'; //@kiran@29092025

$route['api/v3/formviaform/task-to-me/ncassign/audit-list'] = 'api/v3/formviaform/FormNCassignApiController/ncassignAudits';
$route['api/v3/formviaform/task-to-me/ncassign/audit-detail'] = 'api/v3/formviaform/FormNCassignApiController/ncassignAuditDetail';
$route['api/v3/formviaform/task-to-me/ncassign/assign-nc'] = 'api/v3/formviaform/FormNCassignApiController/ncassignRaiseNC';
$route['api/v3/formviaform/task-to-me/ncassign/approve-nc'] = 'api/v3/formviaform/FormNCassignApiController/ncassignApproveNC';
$route['api/v3/formviaform/task-to-me/ncassign/enable-factoryapr-form'] = 'api/v3/formviaform/FormNCassignApiController/ncassignEnableFactoryaprform';
$route['api/v3/formviaform/bot-api/factory-admin-action'] = 'api/v3/formviaform/FormNCassignApiController/adminFactoryActionDelete';
$route['api/v3/formviaform/bot-api/admineditapr-user-action'] = 'api/v3/formviaform/FormNCassignApiController/adminEditRejectMarkDraft'; //@kiran@28092025
//end@kiran

//@mitesh@24092025#HiddenQuestionAnswerInAuditDetailCard
$route['admin/formviaform/main/checksheet-control/get-hidden-questions'] = 'admin/form_via_form/FormViaFormMainQuestionController/getHiddenQuestions';
$route['admin/formviaform/main/hidden-question/assign'] = 'admin/form_via_form/FormViaFormMainQuestionController/saveHiddenQuestions';
//end@mitesh@24092025#HiddenQuestionAnswerInAuditDetailCard
//@bhavesh@18092025 - Data & Bot External API
$route['admin/data_api_builder'] = "admin/DataApiController/dataAPI";
$route['admin/data_api/store'] = "admin/DataApiController/DataAPIStore";
$route['admin/data_api/test'] = "admin/DataApiController/testDataAPI";
$route['admin/data_api/test_fields'] = "admin/DataApiController/getApiTestFields";

$route['admin/bot_api_builder'] = "admin/DataApiController/botExternalAPI";
$route['admin/bot_external_api/store'] = "admin/DataApiController/botExternalAPIStore";
$route['admin/bot_external_api/update_details'] = "admin/DataApiController/botExternalAPIUpdateDetails";
$route['admin/bot_external_api/history'] = "admin/DataApiController/botExternalAPIHistory";
$route['admin/bot_external_api/history_code'] = "admin/DataApiController/botExternalAPIHistoryCode";
$route['admin/bot_external_api/history_deploy'] = "admin/DataApiController/deployBotHistoryAsNew";
$route['admin/bot_external_api/dag_performance'] = "admin/DataApiController/botDagPerformance";
$route['admin/bot_external_api/bot_runs'] = "admin/DataApiController/botRunsPage";
$route['admin/bot_external_api/dag_runs'] = "admin/DataApiController/botDagRuns";
$route['admin/bot_external_api/dag_run_log'] = "admin/DataApiController/botDagRunLog";
$route['admin/bot_external_api/dag_run_tasks'] = "admin/DataApiController/botDagRunTasks";
$route['admin/bot_external_api/dag_run_task_log'] = "admin/DataApiController/botDagRunTaskLog";
$route['admin/bot_external_api/dag_run_rerun'] = "admin/DataApiController/botDagRunRerun";
$route['admin/bot_external_api/dag_run_test'] = "admin/DataApiController/botDagRunTest";
$route['api/dag-ai/generate']['post'] = 'dag_ai/generate';

// Fixed route for custom APIs - this will catch all URLs starting with /data/api/v1/custom/
//$route['api/v6/custom/data/(:any)'] = 'admin/DataApiController/run/$1';
$route['api/v6/custom/data/(:any)'] = 'api/DynamicDataApiController/dataApi/$1'; // Handle URLs with custom names after /data/api/v1/custom/
$route['api/v6/custom/drilldown/(:any)'] = 'api/DynamicDataApiController/drillDown/$1'; // Handle URLs with custom names after /data/api/v1/custom/
$route['api/v6/custom/validation/(:any)'] = 'api/DynamicDataApiController/validation/$1';
//@bhavesh@18092025 - End Data & Bot External API
// @mitesh@03092025
$route['admin/web/formviaform/main/form/repeat-question'] = 'admin/form_via_form/webaudit/v3web/FormViaFormWebAuditNewController/cloneQuestion';
// end@mitesh@03092025

// @Nilesh@29092025##-data-model tags add 
$route['admin/data/model/add'] = "admin/data_model/DataModelController/dataModelAdd";
$route['admin/data/mode/store'] = "admin/data_model/DataModelController/dataModelStore";
$route['admin/data/model/delete/(:num)'] = "admin/data_model/DataModelController/dataModelDelete/$1";
$route['admin/data/model/tags/add/(:num)'] = "admin/data_model/DataModelController/dataTagsAdd/$1";
$route['admin/data/model/tags/order/(:num)'] = "admin/data_model/DataModelController/tagsOrderChange/$1";
$route['admin/data/mode/tags/store'] = "admin/data_model/DataModelController/dataTagStore";
$route['admin/data/model/tag/delete/(:num)'] = "admin/data_model/DataModelController/dataTagDelete/$1";
$route['admin/data/model/tag/csv_upload/(:num)'] = "admin/data_model/DataModelController/tagCSVUpload/$1";
$route['admin/data/model/add/edit/show'] = "admin/data_model/DataModelController/dataModelAddView";
$route['admin/data/model/module/map/store'] = "admin/data_model/DataModelController/dataModelMap";
$route['admin/data/model/data/edit/(:num)/(:any)'] = "admin/data_model/DataModelController/showDataModelData/$1/$2";
$route['admin/data/model/data/edit/list/(:num)'] = "admin/data_model/DataModelController/ajaxDataModelShowList/$1";
$route['admin/data/model/view'] = "admin/data_model/DataModelController/dataModelList";
$route['admin/model/sap-qr-code/generate/(:num)'] = 'admin/reason_master/ReasonMasterController/sapQrCodeGenerate/$1';
$route['admin/digital-twin-new/machines/qr-code-pdf'] = 'admin/digital_twin_new/DigitalTwinNewMachineController/machineQRCodePDF';
// end

//@kiran@30102025#ncauditstableview 
$route['admin/web/formviaform/tasktome/nc-audit-list-table-view'] = 'admin/form_via_form/webaudit/v3web/FormWebTaskToMeController/ncAuditTaskListTableView';
//end
#@mitesh@07102025#ActivityScreenTableView
$route['admin/web/formviaform/main/auditedforms-table-view'] = 'admin/form_via_form/webaudit/v3web/FormWebActivityController/activityListTableView';

#@mitesh@04112025#PQCS_Custom_Script
$route['admin/pqcs_custom_script/(:num)'] = 'admin/form_via_form/FormViaFormMainQuestionController/create_pqcs1_checksheet/$1';
$route['admin/bulk_run_legacy_data'] = 'admin/form_via_form/FormViaFormMainQuestionController/bulk_run_legacy_data';
$route['admin/delete_pqcs_processed_forms'] = 'admin/form_via_form/FormViaFormMainQuestionController/delete_pqcs_processed_forms';
#@Nilesh@03112025#insert user api
$route['api/v3/user/insert'] = 'api/v3/microservices/UserCreateControllerApi/insertUser';

// @Nilesh@29102025#api to store data in data-model table
$route['api/v4/data/model/data/store'] = "api/v4/DataModelApiController/storeDataModelData";
#@mitesh@15102025#BotRetrigger
$route['admin/formviaform/report/get-bot/(:num)/(:num)'] = "admin/form_via_form/FormViaFormReportController/getBot/$1/$2";
$route['admin/formviaform/report/bot-retrigger/(:num)/(:num)/(:num)'] = "admin/form_via_form/FormViaFormReportController/botRetrigger/$1/$2/$3";
#end@mitesh@15102025

#@Nilesh@11112025#parameter sorting - re-order set
$route['admin/machine/parameter/order/(:num)'] = "admin/computervision/ComputerVisionController/sortParameter/$1";

#@mitesh@25082026#PqcsVendorMaterialBot
$route['api/v3/pqcs/generate-master-forms/(:num)'] = "api/v3/pqcs/GenerateMasterForms/run/$1";

#@mitesh@20112025#QueueJobWorkerAPI
$route['api/v3/queue-job-worker/(:num)'] = "api/v3/job-worker/ManageFvfCombined/run/$1";
$route['api/v3/queue-job-worker/process-missed-audits'] = "api/v3/job-worker/ManageFvfCombined/processMissedAudits"; //@mitesh@13022026
#@Nilesh@20112025#- qrlable file upload
$route['admin/module/formviaform/qrlabel/file-upload'] = 'admin/module/QRLabelRedirectController/qrLabelFileUpload';
$route['admin/module/formviaform/qrlabel/file-upload/store'] = "admin/module/QRLabelRedirectController/qrLabelStore";

#@mitesh@28112025#QuestionScreenCustomizedUI
$route['admin/formviaform/main/field/customized-ui/(:num)/(:num)'] = 'admin/form_via_form/change_preview/ChangePreviewController/customizedQuestionUi/$1/$2';
$route['admin/formviaform/main/field/customized-ui/save'] = 'admin/form_via_form/change_preview/ChangePreviewController/saveData';
$route['admin/formviaform/main/field/customized-ui/clear/(:num)'] = 'admin/form_via_form/change_preview/ChangePreviewController/clearAllUiOptions/$1';
#end@mitesh@28112025#QuestionScreenCustomizedUI
#@mitesh@01122025#DepartmentSorting
$route['admin/department/sorting'] = 'admin/reason_master/ReasonMasterController/sortDepartment';
$route['admin/department/save-sorting'] = 'admin/reason_master/ReasonMasterController/saveDepartmentSorting';

//@kiran@01102024
$route['api/v4/module-list'] = 'api/v4/formviaform/ModuleControllerNewApi/moduleList';
$route['api/v4/formviaform/clone-rejected-form'] = 'api/v4/formviaform/FormRejectedCopyCloneController/cloneRejectedForm'; //@mitesh@07102026#RejectedFormCopyApi
//end

#@mitesh@11122025#DashboardHighlights
$route['admin/settings/manage_highlights'] = 'admin/settings/HighlightController/index';
$route['admin/settings/save_highlights'] = 'admin/settings/HighlightController/store';
$route['admin/settings/highlights/edit/(:num)'] = 'admin/settings/HighlightController/index/$1';
$route['admin/settings/highlights/delete/(:num)'] = 'admin/settings/HighlightController/delete/$1';
$route['admin/settings/highlights/toggle-status'] = 'admin/settings/HighlightController/toggle_status';
#end@mitesh@11122025#DashboardHighlights

#@mitesh@31082026#Announcements
$route['admin/settings/announcements'] = 'admin/settings/AnnouncementController/index';
$route['admin/settings/announcements/create'] = 'admin/settings/AnnouncementController/create';
$route['admin/settings/announcements/store'] = 'admin/settings/AnnouncementController/store';
$route['admin/settings/announcements/edit/(:num)'] = 'admin/settings/AnnouncementController/edit/$1';
$route['admin/settings/announcements/update/(:num)'] = 'admin/settings/AnnouncementController/update/$1';
$route['admin/settings/announcements/delete/(:num)'] = 'admin/settings/AnnouncementController/delete/$1';
$route['admin/settings/announcements/toggle-status'] = 'admin/settings/AnnouncementController/toggle_status';
$route['admin/settings/announcements/stats/(:num)'] = 'admin/settings/AnnouncementController/stats/$1';
$route['admin/settings/announcements/users'] = 'admin/settings/AnnouncementController/users';
$route['admin/settings/announcements/modules'] = 'admin/settings/AnnouncementController/modules';
$route['api/announcement/pending'] = 'api/AnnouncementApi/pending';
$route['api/announcement/list'] = 'api/AnnouncementApi/list_items';
$route['api/announcement/remember'] = 'api/AnnouncementApi/remember';
$route['api/announcement/mark-viewed'] = 'api/AnnouncementApi/mark_viewed';
#end@mitesh@31082026#Announcements

//@bhavesh@01122025 - Predco API
$route['api/v1/predco'] = "api/v1/UserController/predcoApi"; // Api for Predco integration

$route['admin/data/model/lineup/(:num)'] = "admin/data_model/DataModelController/dataModelLineup/$1";
$route['admin/data/model/lineup/list/(:num)'] = "admin/data_model/DataModelController/ajaxDataModelLineupList/$1";
$route['admin/data/model/data/edit/(:num)'] = "admin/data_model/DataModelController/showDataModelData/$1";
#@mitesh@02012026#ManageFvfCombined
$route['api/v3/cronjob/manage-failed-jobs-fvf-combined'] = "api/v3/job-worker/ManageFvfCombined/getCronJobData";
#mitesh@07012026#ManageFvfCombined
$route['api/v3/formviaform/task-to-me/get-line-list'] = 'api/v3/formviaform/FormTaskControllerApi/getLineList';
#@mitesh@09012026#secondaryformtabularview
$route['admin/web/formviaform/tasktome/secondary-form-list-table-view'] = 'admin/form_via_form/webaudit/v3web/FormWebTaskToMeController/secondaryFormTaskListTableView';

$route['admin/builder'] = "admin/DataApiController/queryBuilderView";
//@bhavesh@12012026 - Data model post api
$route['api/v6/custom/post/(:any)'] = 'api/DynamicDataApiController/drillDown/$1';
//@bhavesh@19012026 - QR Data api
$route['api/v6/custom/qr-data/(:any)'] = 'api/DynamicDataApiController/dataApi/$1';
#@mitesh@22012026#ScheduleJobWorker
$route['api/v3/schedule-job-worker/(:num)'] = "api/v3/job-worker/ManageScheduleJobWorker/run/$1";
$route['api/v3/manual-run-schedule-job-worker'] = "api/v3/job-worker/ManageScheduleJobWorker/manual/$1";

//@bhavesh@01012026 - DFOS Chat AI API
$route['api/v1/dfos/chat/ai'] = "api/v1/UserController/dfosChatAiApi"; // Api for DFOS Chat AI integration
//end

//@bhavesh@08022026 - Audit approval table view
$route['admin/web/formviaform/tasktome/approval/audit-list-table-view'] = 'admin/form_via_form/webaudit/v3web/FormWebTaskToMeController/auditApprovalsTableView';
//@bhavesh@10022026 - Area list
$route['api/v3/formviaform/task-to-me/get-area-list'] = 'api/v3/formviaform/FormTaskControllerApi/getAreaList';
//@mitesh@13022026 - Create missing npd pqcs forms
//$route['admin/pqcs/create-missing-pqcs-forms'] = 'admin/form_via_form/FormViaFormMainQuestionController/create_missing_pqcs_forms';

// @Nilesh@19022026## access file if user login 
$route['query/view_file/(:any)'] = "admin/DataApiController/view_file/$1";

//@mitesh@19022026#PQCSConfirmation
$route['admin/form_via_form/main/pqcs/confirmation'] = "admin/form_via_form/FormViaFormMainQuestionController/pqcsConfirmation";

//@mitesh@22082026#QavChecklistOptionBulkUpdate
$route['admin/formviaform/qav-checklist/bulk-update-options'] = "admin/form_via_form/QavChecklistOptionBulkUpdateController/bulkUpdateOptions";

//@mitesh@07092026#GeneralHighlightsOptionBulkUpdate
$route['admin/formviaform/general-highlights/bulk-update-options'] = "admin/form_via_form/GeneralHighlightsOptionBulkUpdateController/bulkUpdateOptions";

//@mitesh@26082026#QavChecklistTraceabilityQuestionBulkUpdate
$route['admin/formviaform/qav-checklist/bulk-add-traceability-questions'] = "admin/form_via_form/QavChecklistTraceabilityQuestionBulkUpdateController/bulkAddQuestions";

//@mitesh@26082026#PqcsAcceptanceL2ExcelAudit
$route['admin/formviaform/pqcs-acceptance-l2/submit-from-excel'] = "admin/form_via_form/PqcsAcceptanceL2ExcelAuditController/submitFromExcel";

//@mitesh@24082026#ReasonOfChangeOptionBulkUpdate
$route['admin/formviaform/reason-of-change/bulk-update-options'] = "admin/form_via_form/ReasonOfChangeOptionBulkUpdateController/bulkUpdateOptions";

//@mitesh@27082026#PqcsVendorFieldNaRncBulkUpdate
$route['admin/formviaform/pqcs-vendor/bulk-update-na-rnc-not-audited'] = "admin/form_via_form/PqcsVendorFieldNaRncBulkUpdateController/bulkUpdate";

//@mitesh@06032026#GenerateMasterForms
$route['admin/pqcs/generate-master-forms'] = "admin/form_via_form/PqcsController/generateMasterForms";
$route['admin/pqcs/save-linkage'] = "admin/form_via_form/PqcsController/saveLinkage";
$route['api/v3/pqcs/get-linked-forms'] = "admin/form_via_form/PqcsController/getLinkedForms";
//@mitesh@12022026
$route['api/v3/schedule-job-worker/process-missed-schedule'] = "api/v3/job-worker/ManageScheduleJobWorker/processMissedSchedules"; //@mitesh@13022026

//@kiran@16032026#secondaryformopenurl - Secondary form should also access via open url
$route['go/(:num)'] = "admin/form_via_form/webaudit/FormViaFormWebOpenUrlNewController/openUrlFormFieldsNew/$1";

// @Nilesh@16032026#-machine order preview module base
$route['admin/module/resource/order/preview/(:num)'] = 'admin/module/ModuleController/resourceOrderPreview/$1';
//@Nilesh@20032026#secondaryFormListView
$route['admin/formviaform/secondary/form/list/(:num)'] = 'admin/form_via_form/FormViaFormGuiNewController/secondaryFormList/$1';
//@mitesh@26052026#secondaryFormStatusUpdate
$route['admin/formviaform/secondary/form/status'] = 'admin/form_via_form/FormViaFormGuiController/secondaryformStatusAction';
// @Nilesh@31032026##raised-ticket-get-data-api
$route['api/v2/service/ticket/data'] = 'api/v2/ServiceTicketApiController/serviceTicketsData';
// @Nilesh@30032026#service ticket feedback store
$route['admin/raise/ticket/feedback'] = 'admin/TicketController/serviceTicketFeedbackStore';
// @Nilesh@02042026##qr-label dynamic redirection 
$route['admin/qr/label/(:any)/(:num)'] = 'admin/module/QRLabelRedirectController/qrLabelIFrameeView/$1/$2';
//@mitesh@09042026#preview-all-sections
$route['admin/web/formviaform/main/form/preview-all'] = 'admin/form_via_form/webaudit/v3web/FormViaFormWebAuditNewController/previewAllSections';
//@end@mitesh@09042026#preview-all-sections
//@Nilesh@27042026#analytics api for hero & minda
$route['api/v4/process/module/submission/data'] = "api/v4/OpenApiController/processSubmissionData";
$route['api/v4/iot/module/planning/data'] = "api/v4/OpenApiController/IotPlanningData";

// end@nilesh

//@mitesh@20052026#QuestionScreenNewUICompulsory
$route['admin/formviaform/main/field/section-details/(:num)/(:num)'] = 'admin/form_via_form/v3/FormQuestionCreateController/create_question/$1/$2';
//@kiran@07072026#fvfMobilePreview
$route['admin/formviaform/main/field/mobile-preview/(:num)/(:num)'] = 'admin/form_via_form/v3/FormMobilePreviewController/mobilePreviewPopup/$1/$2';
//@kiran@21072026#fvfMobilePreviewSectionList
$route['admin/formviaform/main/field/mobile-preview-section/(:num)/(:num)'] = 'admin/form_via_form/v3/FormMobilePreviewController/mobilePreviewSectionDetail/$1/$2';

//@bhavesh@14052026 - SJOT user forcefully login based on token
$route['api/v1/external-url-login-verify'] = 'api/v1/UserController/externalUrlLoginVerify';
//end@bhavesh

// @Nilesh@28042026##-service ticket api list,acknowledgement,closure,feedback,reopen,severity,category,user list
$route['api/v2/service/ticket/user/list'] = 'api/v2/ServiceTicketApiController/serviceTicketUsers';
$route['api/v2/service/ticket/severity/list'] = 'api/v2/ServiceTicketApiController/serviceSeverity';
$route['api/v2/service/ticket/severity/category/list'] = 'api/v2/ServiceTicketApiController/serviceSeverityCategory';
$route['api/v2/service/ticket/acknowledgement'] = 'api/v2/ServiceTicketApiController/serviceTicketAcknowledgement';
$route['api/v2/service/ticket/closure'] = 'api/v2/ServiceTicketApiController/serviceTicketClosure';
$route['api/v2/service/ticket/feedback/share'] = 'api/v2/ServiceTicketApiController/serviceTicketFeedback';
$route['api/v2/service/ticket/reopen'] = 'api/v2/ServiceTicketApiController/serviceTicketReopen';
// end
// @mitesh@08052026#AuditScreenSettings
$route['admin/save-checksheet-setting'] = "admin/form_via_form/FormViaFormGuiController/checksheetSettingStore";
//end@mitesh@08052026#AuditScreenSettings
// @Nilesh@22052026##-service ticket history data view 
$route['admin/service/ticket/history/view/(:num)'] = 'admin/TicketController/serviceTicketHistory/$1';
// end
//@mitesh@13052026#ChangeUserButtonForWorkspaceOnly
$route['admin/formviaform/get-forms/(:num)'] = 'admin/form_via_form/FormViaFormReportController/getFormsForChangeUser/$1';
$route['admin/formviaform/report/assignUser'] = 'admin/form_via_form/FormViaFormReportController/assignUser';
//end@mitesh@13052026#ChangeUserButtonForWorkspaceOnly
// @Nilesh@28052026##machine Production data API
$route['api/v4/machine/production/data'] = 'api/v4/OpenApiController/machineProductionData';
// end

// @Nilesh@01062026## - question date type option update
$route['admin/formviaform/option/question/date-option/update'] = "admin/form_via_form/FormViaFormMainQuestionOptionController/updateDateOption";
// @Nilesh@02062026##-service ticket get api for bot
$route['api/v4/service/ticket/get'] = "api/v4/OpenApiController/getServiceTicketDataForBot";
// @Nilesh@04062026## - picl production data report
$route['admin/production/data/report'] = 'admin/things_connect/ThingsConnectReportController/productionDataReport';
$route['admin/production/data/report/filter'] = 'admin/things_connect/ThingsConnectReportController/productionDataReportFilter';
// end
// @Nilesh@11062026##- service ticket history data get 
$route['api/v2/service/ticket/history/get'] = 'api/v2/ServiceTicketApiController/serviceTicketHistory';
// @Nilesh@29062026##- formviaform upload voice recording file
$route['api/v2/formviaform/voice-recording/file/upload'] = "api/v2/FormViaFormMainControllerApi/uploadVoiceRecordingFile";
$route['admin/web/formviaform/voice-recording/file/upload'] = 'admin/form_via_form/webaudit/v3web/FormViaFormWebAuditNewController/tempVoiceUpload'; //@Nilesh@06072026@##fileUpload
// end

//@mitesh@22092026#ManageFvfCombinedJobs
$route['admin/settings/manage-fvf-combined'] = 'admin/settings/ManageFvfCombinedJobsController/index';
$route['admin/settings/manage-fvf-combined/list-filter'] = 'admin/settings/ManageFvfCombinedJobsController/listFilter';
$route['admin/settings/manage-fvf-combined/rerun'] = 'admin/settings/ManageFvfCombinedJobsController/rerun';
$route['admin/settings/manage-fvf-combined/run-utility'] = 'admin/settings/ManageFvfCombinedJobsController/runUtility';
$route['admin/settings/manage-fvf-combined/missed-audits-status'] = 'admin/settings/ManageFvfCombinedJobsController/missedAuditsStatus';
$route['admin/settings/manage-fvf-combined/view-by-audit'] = 'admin/settings/ManageFvfCombinedJobsController/viewByAuditIds';
$route['admin/settings/manage-fvf-combined/view-details/(:num)'] = 'admin/settings/ManageFvfCombinedJobsController/viewDetails/$1';
//end@mitesh@22092026#ManageFvfCombinedJobs

//@mitesh@26102026#BulkAssignment
$route['admin/settings/bulk-assignment'] = 'admin/settings/BulkAssignmentController/index';
$route['admin/settings/bulk-assignment/modules'] = 'admin/settings/BulkAssignmentController/modules';
$route['admin/settings/bulk-assignment/main-forms'] = 'admin/settings/BulkAssignmentController/mainForms';
$route['admin/settings/bulk-assignment/secondary-forms'] = 'admin/settings/BulkAssignmentController/secondaryForms';
$route['admin/settings/bulk-assignment/form-sections'] = 'admin/settings/BulkAssignmentController/formSections';
$route['admin/settings/bulk-assignment/nc-users'] = 'admin/settings/BulkAssignmentController/ncUsers';
$route['admin/settings/bulk-assignment/fetch'] = 'admin/settings/BulkAssignmentController/fetchIds';
$route['admin/settings/bulk-assignment/assign'] = 'admin/settings/BulkAssignmentController/assign';
//end@mitesh@26102026#BulkAssignment

//@mitesh@11072026#PQCS_Vendor_Material_Management
$route['admin/pqcs/vendor-material/list'] = 'admin/settings/pqcs/PqcsVendorMaterialValidationController/index';
$route['admin/pqcs/vendor-material/list-filter'] = 'admin/settings/pqcs/PqcsVendorMaterialValidationController/listFilter';
$route['admin/pqcs/vendor-material/store'] = 'admin/settings/pqcs/PqcsVendorMaterialValidationController/store';
$route['admin/pqcs/vendor-material/update-status'] = 'admin/settings/pqcs/PqcsVendorMaterialValidationController/updateStatus';
$route['admin/pqcs/vendor-material/create-workflow'] = 'admin/settings/pqcs/PqcsVendorMaterialValidationController/createWorkflow'; //@mitesh@25082026#PqcsVendorMaterialBot
$route['admin/pqcs/vendor-material/check-workflow'] = 'admin/settings/pqcs/PqcsVendorMaterialValidationController/checkWorkflow'; //@mitesh@06112026#PqcsCheckWorkflow
$route['admin/pqcs/vendor-material/create-checked-workflow'] = 'admin/settings/pqcs/PqcsVendorMaterialValidationController/createCheckedWorkflow'; //@mitesh@06112026#PqcsCheckWorkflow
$route['admin/pqcs/vendor-material/create-workflow-all'] = 'admin/settings/pqcs/PqcsVendorMaterialValidationController/createWorkflowsForActive'; //@mitesh@03112026#PqcsBulkCreateWorkflow
$route['admin/pqcs/vendor-material/export'] = 'admin/settings/pqcs/PqcsVendorMaterialValidationController/exportExcel';
$route['admin/pqcs/vendor-material/import'] = 'admin/settings/pqcs/PqcsVendorMaterialValidationController/importExcel';
$route['admin/pqcs/vendor-material/template'] = 'admin/settings/pqcs/PqcsVendorMaterialValidationController/downloadTemplate';
//end@mitesh@11072026#PQCS_Vendor_Material_Management

//@kiran@23072026#mobileOtpLogin - "Login with mobile number" OTP API (Android/iOS/Web)
$route['api/v1/auth/otp/country-codes'] = "api/v1/auth/OtpAuthController/countryCodes";
$route['api/v1/auth/otp/send'] = "api/v1/auth/OtpAuthController/send";
$route['api/v1/auth/otp/verify'] = "api/v1/auth/OtpAuthController/verify";
$route['api/v1/auth/otp/resend'] = "api/v1/auth/OtpAuthController/resend";
$route['api/v1/auth/reset-password'] = "api/v1/auth/OtpAuthController/resetPassword";
//@end

//@bhavesh@23072026 - Amber API's
// Amber external partner APIs (isolated auth/config)
$route['api/v4/amber/authenticate'] = 'api/v4/AmberDataApiController/authenticate';
$route['api/v4/amber/Jhajjar-1/master-data'] = 'api/v4/AmberDataApiController/masterData/Jhajjar-1';
$route['api/v4/amber/Jhajjar-1/machine/latest-data'] = 'api/v4/AmberDataApiController/latestData/Jhajjar-1';
$route['api/v4/amber/Jhajjar-1/machine/history-data'] = 'api/v4/AmberDataApiController/historyData/Jhajjar-1';
$route['api/v4/amber/Jhajjar-2/master-data'] = 'api/v4/AmberDataApiController/masterData/Jhajjar-2';
$route['api/v4/amber/Jhajjar-2/machine/latest-data'] = 'api/v4/AmberDataApiController/latestData/Jhajjar-2';
$route['api/v4/amber/Jhajjar-2/machine/history-data'] = 'api/v4/AmberDataApiController/historyData/Jhajjar-2';
$route['api/v4/amber/production/runs'] = 'api/v4/AmberProductionApiController/productionRuns';
$route['api/v4/amber/shifts'] = 'api/v4/AmberProductionApiController/shifts';
$route['api/v4/amber/downtime'] = 'api/v4/AmberProductionApiController/downtime';
//@end@bhavesh@23072026 - Amber API's
// @Nilesh@07082026## - picl winding line tracebility report
$route['admin/winding/line/tracebility/report'] = 'admin/things_connect/ThingsConnectReportController/windingLineTracebilityReport';
$route['admin/winding/line/tracebility/report/filter'] = 'admin/things_connect/ThingsConnectReportController/windingLineTracebilityReportFilter';
// end
// @Nilesh@26112026## - BLDC loss production report
$route['admin/bldc/loss/production/report'] = 'admin/things_connect/ThingsConnectReportController/bldcLossProductionReport';
$route['admin/bldc/loss/production/report/filter'] = 'admin/things_connect/ThingsConnectReportController/bldcLossProductionReportFilter';
$route['admin/bldc/loss/production/report/update'] = 'admin/things_connect/ThingsConnectReportController/bldcLossProductionUpdate';
// end
// @Nilesh@18082026## - api for module wise submission data
$route['api/v4/module/submission/data/get'] = 'api/v4/OpenApiController/moduleSubmissionData';
$route['api/v4/module/user/submission/data/get'] = 'api/v4/OpenApiController/moduleUserSubmissionData';
// end
//@mitesh@02092026#UserTaskActivityTransfer
$route['admin/formviaform/task-transfer'] = 'admin/form_via_form/UserTaskTransferController/index';
$route['admin/formviaform/task-transfer/preview'] = 'admin/form_via_form/UserTaskTransferController/preview';
$route['admin/formviaform/task-transfer/users'] = 'admin/form_via_form/UserTaskTransferController/users';
$route['admin/formviaform/task-transfer/details'] = 'admin/form_via_form/UserTaskTransferController/details';
$route['admin/formviaform/task-transfer/store'] = 'admin/form_via_form/UserTaskTransferController/store';
//end
// @Nilesh@08092026## - api for amber production runs
$route['api/v4/amber/production/runs/new'] = 'api/v4/AmberProductionApiController/productionRunsNew';
// @Nilesh@10092026## - user acknowledgement add 
$route['admin/user/acknowledgement/list'] = 'admin/company/CompanyController/userAcknowledgementList';
$route['admin/user/acknowledgement/add'] = 'admin/company/CompanyController/userAcknowledgementAdd';
$route['admin/user/acknowledgement/change-status'] = 'admin/company/CompanyController/userAcknowledgementChangeStatus';
$route['admin/user/acknowledgement/delete'] = 'admin/company/CompanyController/userAcknowledgementDelete';
$route['admin/user/acknowledgement/launch'] = 'admin/company/CompanyController/userAcknowledgementLaunch';
$route['api/v4/user/acknowledgement/status/check'] = 'api/v4/UserAcknowledgmentController/userAcknowledgementStatusCheck';
$route['api/v4/user/acknowledgement/update'] = 'api/v4/UserAcknowledgmentController/userAcknowledgementUpdate';
?>

