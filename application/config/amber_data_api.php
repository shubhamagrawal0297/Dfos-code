<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| Amber external partner API configuration.
| Isolated from getSecretApiKey() and other external integrations.
|
| Flow:
| 1. POST /api/v4/amber/authenticate with client_id + client_secret
| 2. Use returned Bearer token on all other Amber API calls (valid 24 hours)
|
| Company-scoped APIs (fixed company name in URL):
| - GET /api/v4/amber/Jhajjar-1/master-data
| - GET /api/v4/amber/Jhajjar-1/machine/latest-data
| - GET /api/v4/amber/Jhajjar-1/machine/history-data
| - GET /api/v4/amber/Jhajjar-2/master-data
| - GET /api/v4/amber/Jhajjar-2/machine/latest-data
| - GET /api/v4/amber/Jhajjar-2/machine/history-data
|
| Addendum A production context (Option B — 3 routes):
| - GET /api/v4/amber/production/runs
| - GET /api/v4/amber/shifts
| - GET /api/v4/amber/downtime
*/
$config['amber_client_id']     = 'amber_external';
$config['amber_client_secret'] = 'AmbrClnt9xP2vL7nM8wR4tY6uI1oH3jK0sDfG6cB';
$config['amber_jwt_secret']    = 'AmbrJwt3kQ8vL2nM5wR9tY4uI7oH1jK6sDfG0cX';
$config['amber_token_ttl']     = 86400; // 1 day in seconds

$config['amber_companies'] = [
    'Jhajjar-1' => [
        'company_id'              => 192,
        'module_ids'              => [1415, 1407,1410, 1416],
        'plant_id'                => 'JHAJJAR_1',
        'production_module_ids'   => [1415, 1407,1410, 1416],
        // 'production_data_tables'  => ['tbl_amber_plan_production_data', 'tbl_amber_plan_production_data_1415'],
        'production_data_tables'  => ['tbl_oee_1415_combined','tbl_oee_1407_combined','tbl_oee_1410_combined','tbl_oee_1416_combined'], //@Nilesh@01-09-2026##- Added new table for OEE data
    ],
    'Jhajjar-2' => [
        'company_id'              => 184,
        'module_ids'              => [1357,1358,1322,1321],
        'plant_id'                => 'JHAJJAR_2',
        'production_module_ids'   => [1357,1358,1322,1321],
        // 'production_data_tables'  => ['tbl_amber_plan_production_data', 'tbl_amber_plan_production_data_1407'],
        'production_data_tables'  => ['tbl_oee_1357_combined','tbl_oee_1358_combined','tbl_oee_1322_combined','tbl_oee_1321_combined'], //@Nilesh@01-09-2026##- Added new table for OEE data
    ],
];

$config['amber_production'] = [
    'timezone'                 => 'Asia/Kolkata',
    'quantity_unit'            => 'units',
    'cursor_default_limit'     => 1000,
    'cursor_max_limit'         => 10000,
    'process_hold_reason_ids'  => [123456],
    'machine_id_prefix'        => 'M',
    'machine_group_prefix'     => 'MG',
];

$config['amber_history_default_limit'] = 1000;
$config['amber_history_max_limit']     = 5000;
// 0 or omit = no date-range limit; positive integer = max days allowed per request
$config['amber_history_max_days']      = 0;
