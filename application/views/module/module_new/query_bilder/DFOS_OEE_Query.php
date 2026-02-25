
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Df-OS OEE Query Reference</title>

<style>
:root {
  --bg: #f8fafc;
  --card: #ffffff;
  --text: #1e293b;
  --muted: #64748b;
  --border: #e2e8f0;
  --primary: #2563eb;
  --code-bg: #0f172a;
}

body {
  margin: 0;
  font-family: system-ui, -apple-system, sans-serif;
  background: var(--bg);
  color: var(--text);
}

.container {
  max-width: 1900px;
  margin: 40px auto;
  padding: 20px;
}

.card {
  background: var(--card);
  padding: 30px;
  border-radius: 12px;
  border: 1px solid var(--border);
  box-shadow: 0 10px 30px rgba(0,0,0,0.05);
}

h1 { margin-bottom: 20px; }

table {
  width: 100%;
  border-collapse: collapse;
  table-layout: fixed;
}

th, td {
  padding: 14px;
  border-bottom: 1px solid var(--border);
  vertical-align: top;
}

thead {
  background: #f1f5f9;
}

thead th {
  color: #2563eb;
  font-weight: 600;
}

/* Column Ratios */
th:nth-child(1), td:nth-child(1) { width: 5%; }
th:nth-child(2), td:nth-child(2) { width: 10%; }
th:nth-child(3), td:nth-child(3) { width: 75%; }
th:nth-child(4), td:nth-child(4) { width: 10%; color: var(--muted); }

.query-box {
  background: var(--code-bg);
  color: #e2e8f0;
  font-family: Consolas, monospace;
  padding: 14px;
  border-radius: 8px;
  white-space: pre-wrap;
  word-break: break-word;
}

.copy-btn {
  margin-top: 8px;
  background: #10b981;
  border: none;
  color: white;
  padding: 6px 12px;
  border-radius: 6px;
  cursor: pointer;
  font-size: 13px;
}

body.dark {
  --bg: #0f172a;
  --card: #1e293b;
  --text: #f1f5f9;
  --muted: #94a3b8;
  --border: #334155;
  --primary: #3b82f6;
  --code-bg: #020617;
}


.toggle-btn {
  background: #2563eb;
  color: white;
  padding: 6px 12px;
  border-radius: 6px;
  border: none;
  cursor: pointer;
  margin-bottom: 20px;
}

</style>
</head>

<body>
<div class="container">
<div class="card">

<h1>⚡ Df-OS OEE Query Reference</h1>
<button class="toggle-btn" onclick="toggleDark()">🌙 Toggle Dark Mode</button>

<!DOCTYPE html>
<html>
<head>
<style>

  table {

    border-collapse: collapse;

    width: 100%;

    font-family: Arial, sans-serif;

  }

  th, td {

    border: 1px solid #ddd;

    padding: 12px;

    text-align: left;

  }

  th {

    background-color: #f2f2f2;

    font-weight: bold;

  }

  tr:nth-child(even) {

    background-color: #f9f9f9;

  }

body.dark {
  --bg: #0f172a;
  --card: #1e293b;
  --text: #f1f5f9;
  --muted: #94a3b8;
  --border: #334155;
  --primary: #3b82f6;
  --code-bg: #020617;
}


.toggle-btn {
  background: #2563eb;
  color: white;
  padding: 6px 12px;
  border-radius: 6px;
  border: none;
  cursor: pointer;
  margin-bottom: 20px;
}

</style>
</head>
<body>
 
<h2>Sample Filter Query</h2>
 
<table>
<thead>
<tr>
<th>Category</th>
<th>Topic</th>
<th>Query</th>
<th>Notes</th>
</tr>
</thead>
<tbody>


<tr>
<td>Machine Status</td>
<td>Machine Status (Running , Not Running , No Plan)
</td>
<td>WITH plan AS ( <br>
SELECT location_id, <br>
STR_TO_DATE(CONCAT(start_date, ' ', start_time), '%Y-%m-%d %H:%i:%s') AS New_start_date, <br>
CASE WHEN stopped_datetime IS NULL AND extended_datetime IS NULL THEN STR_TO_DATE(CONCAT(end_date, ' ', end_time), '%Y-%m-%d %H:%i:%s') <br>
WHEN stopped_datetime IS NULL AND extended_datetime IS NOT NULL THEN extended_datetime <br>
WHEN extended_datetime IS NULL AND stopped_datetime IS NOT NULL THEN stopped_datetime <br>
WHEN stopped_datetime IS NOT NULL AND extended_datetime IS NOT NULL AND extended_datetime > stopped_datetime <br>
THEN stopped_datetime ELSE STR_TO_DATE(CONCAT(end_date, ' ', end_time), '%Y-%m-%d %H:%i:%s') END AS New_end_date <br>
FROM tbl_production_planning <br>
WHERE location_id IN (15780,15781,15782,15783,15784,15785,15786,15787,15788,15789,15790,15791,15792,15793,15794,15795,15796, <br>
15797,15798,15799,16622,17239,17577)), <br>

active_plan AS ( <br>
SELECT DISTINCT location_id <br>
FROM plan WHERE NOW() + INTERVAL 330 MINUTE BETWEEN New_start_date AND New_end_date), <br>

latest_status AS ( <br>
SELECT ims.machine_id, ims.virtual_status, ims.created_at, <br>
ROW_NUMBER() OVER (PARTITION BY ims.machine_id ORDER BY ims.created_at DESC) AS rn <br>
FROM iot_machine_status ims <br>
WHERE ims.module_id = 1357 <br>
AND ims.machine_id IN (15780,15781,15782,15783,15784,15785,15786,15787,15788,15789,15790,15791,15792,15793,15794,15795,15796, <br>
15797,15798,15799,16622,17239,17577)), <br>

cte1 AS ( <br>
SELECT machine_id, virtual_status, created_at FROM latest_status WHERE rn = 1) <br>

SELECT COUNT(DISTINCT c1.machine_id) AS Total_Machine, <br>
COUNT(DISTINCT CASE WHEN ap.location_id IS NOT NULL AND c1.virtual_status = 1 THEN c1.machine_id END) AS Running_Machine, <br>
COUNT(DISTINCT CASE WHEN ap.location_id IS NOT NULL AND c1.virtual_status = 0 THEN c1.machine_id END) AS Not_Running_Machine, <br>
COUNT(DISTINCT CASE WHEN ap.location_id IS NULL THEN c1.machine_id END) AS No_Plan_Machines <br>
FROM cte1 c1 <br>
LEFT JOIN active_plan ap ON ap.location_id = c1.machine_id; <br>
</td>
<td>Snapshot KPI used to show current machine status count  (Running / Not Running / No Plan).
</td>
</tr>

<tr>
<td>Machine Status</td>
<td>Machine Status Table (Running , Not Running , No Plan)</td>
<td>WITH plan AS ( <br>
SELECT location_id, <br>
STR_TO_DATE(CONCAT(start_date,' ',start_time), '%Y-%m-%d %H:%i:%s') AS plan_start, <br>
CASE WHEN extended_datetime IS NOT NULL THEN extended_datetime <br>
ELSE STR_TO_DATE(CONCAT(end_date,' ',end_time), '%Y-%m-%d %H:%i:%s') END AS scheduled_end, <br>
stopped_datetime, <br>
CASE WHEN stopped_datetime IS NULL AND extended_datetime IS NULL <br>
THEN STR_TO_DATE(CONCAT(end_date,' ',end_time), '%Y-%m-%d %H:%i:%s') WHEN stopped_datetime IS NULL AND extended_datetime IS NOT NULL <br>
THEN extended_datetime WHEN extended_datetime IS NULL AND stopped_datetime IS NOT NULL <br>
THEN stopped_datetime WHEN stopped_datetime IS NOT NULL AND extended_datetime IS NOT NULL <br>
AND extended_datetime > stopped_datetime THEN stopped_datetime <br>
ELSE STR_TO_DATE(CONCAT(end_date,' ',end_time), '%Y-%m-%d %H:%i:%s') END AS plan_end_effective <br>
FROM tbl_production_planning <br>
WHERE deleted_at = '0000-00-00 00:00:00' <br>
AND location_id IN (15780,15781,15782,15783,15784,15785,15786,15787,15788,15789,15790,15791,15792,15793,15794,15795,15796, <br>
15797,15798,15799,16622,17239,17577)), <br>

active_plan AS ( <br>
SELECT DISTINCT location_id FROM plan WHERE (NOW() + INTERVAL 330 MINUTE) BETWEEN plan_start AND plan_end_effective <br>
), <br>

plan_stopped AS ( <br>
SELECT location_id, MAX(stopped_datetime) AS stopped_datetime <br>
FROM plan <br>
WHERE stopped_datetime IS NOT NULL AND stopped_datetime <= (NOW() + INTERVAL 330 MINUTE) <br>
AND (NOW() + INTERVAL 330 MINUTE) BETWEEN plan_start AND scheduled_end <br>
GROUP BY location_id), <br>

latest_status AS ( <br>
SELECT ims.machine_id,ims.machine_name,ims.virtual_status,ims.last_running_date,ims.created_at, <br>
ROW_NUMBER() OVER (PARTITION BY ims.machine_id ORDER BY ims.created_at DESC) AS rn <br>
FROM iot_machine_status ims <br>
WHERE ims.module_id = 1357 <br>
AND ims.machine_id IN (15780,15781,15782,15783,15784,15785,15786,15787,15788,15789,15790,15791,15792,15793,15794,15795,15796, <br>
15797,15798,15799,16622,17239,17577)), <br>

cte1 AS ( <br>
SELECT machine_id, machine_name, virtual_status, last_running_date <br>
FROM latest_status WHERE rn = 1) <br>

SELECT c1.machine_id,c1.machine_name, <br>
CASE WHEN ap.location_id IS NOT NULL AND c1.virtual_status = 1 THEN c1.machine_name ELSE '' END AS running_machine, <br>

CASE WHEN ap.location_id IS NOT NULL AND c1.virtual_status = 1 <br>
THEN IFNULL(DATE_FORMAT(c1.last_running_date,'%Y-%m-%d %H:%i:%s'),'') ELSE '' END AS running_last_running, <br>

CASE WHEN ap.location_id IS NOT NULL AND c1.virtual_status = 0 THEN c1.machine_name ELSE '' END AS not_running_machine, <br>

CASE WHEN ap.location_id IS NOT NULL AND c1.virtual_status = 0 <br>
THEN IFNULL(DATE_FORMAT(c1.last_running_date,'%Y-%m-%d %H:%i:%s'),'') ELSE '' END AS not_running_last_running, <br>

CASE WHEN ap.location_id IS NULL THEN c1.machine_name ELSE '' END AS no_plan_machine, <br>

CASE WHEN ap.location_id IS NULL AND ps.location_id IS NOT NULL <br>
THEN IFNULL(DATE_FORMAT(ps.stopped_datetime,'%Y-%m-%d %H:%i:%s'),'') ELSE '' END AS plan_stopped_time <br>

FROM cte1 c1 <br>
LEFT JOIN active_plan ap ON ap.location_id = c1.machine_id <br>
LEFT JOIN plan_stopped ps ON ps.location_id = c1.machine_id <br>
ORDER BY SUBSTRING_INDEX(c1.machine_name , '-' , 1); <br>
</td>
<td>Detailed table view of machine status (Running / Not Running / No Plan) for sorting and drill‑down</td>
</tr>



<tr>
<td>Quality / Rejection</td>
<td>Production Summary(Planned,Actual,Diff,Downtime,Rejection,Uptime,Available Minutes)</td>
<td>SELECT ROUND(SUM(plan_production)) 'Plan_Production' , ROUND(SUM(actual_production)) 'Actual_Production' , ROUND(SUM(CASE WHEN npa = 1 THEN 0 WHEN ict_frequency > 1 THEN uptime * ict_frequency ELSE uptime END))  AS Uptime , SUM(available_minutes) AS 'Available Minutes', <br>
ROUND(SUM(plan_production) -  SUM(actual_production)) 'Difference' ,  SUM(downtime) 'Total Downtime' , SUM(rejection_quantity) as 'Recjection Quantity' <br>
FROM tbl_oee_1357_combined t1 <br>
WHERE shift_date BETWEEN '2026-02-11' AND '2026-02-11' <br>
AND shift in ('Shift A','Shift B') <br>
AND machine_id IN (15780,15781,15782,15783,15784,15785,15786,15787,15788,15789,15790,15791,15792,15793,15794,15795,15796, <br>
15797,15798,15799,16622,17239,17577) <br>
AND (model_npa_name !='No Plan' OR model_npa_name IS NULL) <br></td>
<td>Overall plan vs actual vs downtime/rejection KPI summary—used for top-level dashboard cards.</td>
</tr>


<tr>
<td>Quality / Rejection</td>
<td>Hourly Production Summary(Planned,Actual,Diff,Downtime,Rejection)</td>
<td>SELECT CONCAT(LPAD(HOUR(starttime_working), 2, '0'), ':00',' - ',LPAD(HOUR(starttime_working) + 1, 2, '0'), ':00') AS Hour_Range, <br>
ROUND(SUM(plan_production)) 'Plan_Production' , ROUND(SUM(actual_production)) 'Actual_Production' ,  <br>
ROUND(SUM(CASE WHEN npa = 1 THEN 0 WHEN ict_frequency > 1 THEN uptime * ict_frequency ELSE uptime END))  AS Uptime ,  <br>
SUM(available_minutes) AS 'Available Minutes', <br>
ROUND(SUM(plan_production) -  SUM(actual_production)) 'Difference' ,  SUM(downtime) 'Total Downtime' ,  <br>
SUM(rejection_quantity) as 'Recjection Quantity' <br>
FROM tbl_oee_1357_combined t1 <br>
WHERE shift_date = '2026-02-11'  <br>
AND shift in ('Shift A','Shift B') <br>
AND machine_id IN (15780,15781,15782,15783,15784,15785,15786,15787,15788,15789,15790,15791,15792,15793,15794,15795,15796, <br>
15797,15798,15799,16622,17239,17577) <br>
AND (model_npa_name !='No Plan' OR model_npa_name IS NULL) <br>
GROUP BY 1 <br>
</td>
<td>Hourly aggregated plan vs actual vs downtime/rejection—used for hourly trend chart</td>
</tr>



<tr>
<td>OEE</td>
<td>OEE Bifurcation (Availability, Performance, Quality & OEE)</td>
<td>WITH OEE_data AS ( <br>
WITH APQ_data AS ( <br>
SELECT SUM((actual_production * per_min_ideal_cycle_time_min) / active_multipler) AS Runtime, <br>
SUM(actual_production) AS Actual_Production, <br>
SUM(available_minutes) AS Available_Minutes, <br>
SUM(rejection_quantity) as Rejection_Quantity, <br>
IF(SUM(CASE WHEN npa = 1 THEN 0 WHEN ict_frequency > 1 THEN uptime * ict_frequency ELSE uptime END) > SUM(available_minutes), <br>
SUM(available_minutes), <br>
ROUND(SUM(CASE WHEN npa = 1 THEN 0 WHEN ict_frequency > 1 THEN uptime * ict_frequency ELSE uptime END)) ) AS Uptime , <br>
machine_id, shift_date <br>
FROM tbl_oee_1357_combined <br>
WHERE shift_date BETWEEN '2026-02-11' AND '2026-02-11' <br>
AND shift in ('Shift A','Shift B') <br>
AND machine_id IN (15780,15781,15782,15783,15784,15785,15786,15787,15788,15789,15790,15791,15792,15793,15794,15795,15796, <br>
15797,15798,15799,16622,17239,17577) <br>
AND (model_npa_name !='No Plan' OR model_npa_name IS NULL) <br>
GROUP BY shift_date,machine_id,model_id) <br>
SELECT ROUND((SUM(Runtime)/SUM(Uptime))*100,2) AS Performance, <br>
ROUND(SUM(Uptime)/SUM(Available_Minutes)*100,2) AS Availability, <br>
ROUND(((SUM(Actual_Production)-IFNULL(SUM(Rejection_Quantity),0))/SUM(Actual_Production))*100,2) AS Quality <br>
FROM APQ_data) <br>
SELECT * , ROUND(Performance*Availability*Quality/10000,2) AS OEE <br>
FROM OEE_data <br>
</td>
<td>Overall Availability/Performance/Quality/OEE—used for KPI tiles and OEE breakdown.</td>
</tr>








<tr>
<td>OEE</td>
<td>Machine Wise OEE Bifurcation (Availability, Performance, Quality & OEE)</td>
<td>WITH OEE_data AS ( <br>
WITH APQ_data AS ( <br>
SELECT SUM((actual_production * per_min_ideal_cycle_time_min) / active_multipler) AS Runtime, <br>
SUM(actual_production) AS Actual_Production, <br>
SUM(available_minutes) AS Available_Minutes, <br>
SUM(rejection_quantity) as Rejection_Quantity, <br>
IF(SUM(CASE WHEN npa = 1 THEN 0 WHEN ict_frequency > 1 THEN uptime * ict_frequency ELSE uptime END) > SUM(available_minutes), <br>
SUM(available_minutes), <br>
ROUND(SUM(CASE WHEN npa = 1 THEN 0 WHEN ict_frequency > 1 THEN uptime * ict_frequency ELSE uptime END)) ) AS Uptime , <br>
machine_id, shift_date , machine_name  <br>
FROM tbl_oee_1357_combined <br>
WHERE shift_date BETWEEN '2026-02-11' AND '2026-02-11' <br>
AND shift in ('Shift A','Shift B') <br>
AND machine_id IN (15780,15781,15782,15783,15784,15785,15786,15787,15788,15789,15790,15791,15792,15793,15794,15795,15796, <br>
15797,15798,15799,16622,17239,17577) <br>
AND (model_npa_name !='No Plan' OR model_npa_name IS NULL) <br>
GROUP BY shift_date,machine_id,model_id) <br>
SELECT machine_name 'Machine_Name' ,  ROUND((SUM(Runtime)/SUM(Uptime))*100,2) AS Performance, <br>
ROUND(SUM(Uptime)/SUM(Available_Minutes)*100,2) AS Availability, <br>
ROUND(((SUM(Actual_Production)-IFNULL(SUM(Rejection_Quantity),0))/SUM(Actual_Production))*100,2) AS Quality <br>
FROM APQ_data <br>
GROUP BY 1) <br>
SELECT * , ROUND(Performance*Availability*Quality/10000 , 2) AS OEE <br>
FROM OEE_data <br>
</td>
<td>Machine-level Availability/Performance/Quality/OEE—used for comparison table/heatmap.</td>
</tr>



<tr>
<td>OEE</td>
<td>Previous 7 Days OEE Bifurcation (Availability, Performance, Quality & OEE)</td>
<td>WITH OEE_data AS ( <br>
WITH APQ_data AS ( <br>
SELECT SUM((actual_production * per_min_ideal_cycle_time_min) / active_multipler) AS Runtime, <br>
SUM(actual_production) AS Actual_Production, <br>
SUM(available_minutes) AS Available_Minutes, <br>
SUM(rejection_quantity) as Rejection_Quantity, <br>
IF(SUM(CASE WHEN npa = 1 THEN 0 WHEN ict_frequency > 1 THEN uptime * ict_frequency ELSE uptime END) > SUM(available_minutes), <br>
SUM(available_minutes), <br>
ROUND(SUM(CASE WHEN npa = 1 THEN 0 WHEN ict_frequency > 1 THEN uptime * ict_frequency ELSE uptime END)) ) AS Uptime , <br>
machine_id, shift_date <br>
FROM tbl_oee_1357_combined <br>
WHERE shift_date BETWEEN ('2026-02-11' - INTERVAL 6 DAY) AND '2026-02-11' <br>
AND shift in ('Shift A','Shift B') <br>
AND machine_id IN (15780,15781,15782,15783,15784,15785,15786,15787,15788,15789,15790,15791,15792,15793,15794,15795,15796, <br>
15797,15798,15799,16622,17239,17577) <br>
AND (model_npa_name !='No Plan' OR model_npa_name IS NULL) <br>
GROUP BY shift_date) <br>
SELECT shift_date 'Date',ROUND((SUM(Runtime)/SUM(Uptime))*100,2) AS Performance, <br>
ROUND(SUM(Uptime)/SUM(Available_Minutes)*100,2) AS Availability, <br>
ROUND(((SUM(Actual_Production)-IFNULL(SUM(Rejection_Quantity),0))/SUM(Actual_Production))*100,2) AS Quality <br>
FROM APQ_data <br>
GROUP BY shift_date <br>
) <br>
SELECT * , ROUND(Performance*Availability*Quality/10000,2) AS OEE <br>
FROM OEE_data
</td>
<td>Last 7 days APQ & OEE trend—used for weekly trend visualization.</td>
</tr>



<tr>
<td>OEE / Downtime Trend</td>
<td>Last 30 Days OEE & Downtime Trend</td>
<td>WITH OEE_data AS ( <br>
WITH APQ_data AS ( <br>
SELECT SUM((actual_production * per_min_ideal_cycle_time_min) / active_multipler) AS Runtime, <br>
SUM(actual_production) AS Actual_Production, <br>
SUM(available_minutes) AS Available_Minutes, <br>
SUM(rejection_quantity) as Rejection_Quantity, SUM(t1.downtime) 'Total Downtime' , <br>
IF(SUM(CASE WHEN npa = 1 THEN 0 WHEN ict_frequency > 1 THEN uptime * ict_frequency ELSE uptime END) > SUM(available_minutes), <br>
SUM(available_minutes), <br>
ROUND(SUM(CASE WHEN npa = 1 THEN 0 WHEN ict_frequency > 1 THEN uptime * ict_frequency ELSE uptime END)) ) AS Uptime , <br>
machine_id, shift_date <br>
FROM tbl_oee_1357_combined <br>
WHERE shift_date BETWEEN ('2026-02-11' - INTERVAL 30 DAY) AND '2026-02-11' <br>
AND shift in ('Shift A','Shift B') <br>
AND machine_id IN (15780,15781,15782,15783,15784,15785,15786,15787,15788,15789,15790,15791,15792,15793,15794,15795,15796, <br>
15797,15798,15799,16622,17239,17577) <br>
AND (model_npa_name !='No Plan' OR model_npa_name IS NULL) <br>
GROUP BY shift_date) <br>
SELECT shift_date 'Date',ROUND((SUM(Runtime)/SUM(Uptime))*100,2) AS Performance, <br>
ROUND(SUM(Uptime)/SUM(Available_Minutes)*100,2) AS Availability, <br>
ROUND(((SUM(Actual_Production)-IFNULL(SUM(Rejection_Quantity),0))/SUM(Actual_Production))*100,2) AS Quality , ROUND(SUM(`Total Downtime`),2) `Total Downtime` <br>
FROM APQ_data <br>
GROUP BY shift_date) <br>
SELECT ROUND(Performance*Availability*Quality/10000,2) AS OEE , `Total Downtime` <br>
FROM OEE_data <br>
</td>
<td>Daily OEE & downtime for last 30 days—used for trend chart and monitoring.</td>
</tr>





<tr>
<td> Rejection</td>
<td>Reason Wise Rejection Quantity</td>
<td>SELECT t1.reason_rejection 'Rejection Reason',  <br>
SUM(rejection_quantity) as 'Recjection Quantity'  <br>
FROM tbl_oee_1357_combined t1 <br>
WHERE shift_date = '2026-02-02'  <br>
AND shift in ('Shift A','Shift B') <br>
AND machine_id IN (15780,15781,15782,15783,15784,15785,15786,15787,15788,15789,15790,15791,15792,15793,15794,15795,15796, <br>
15797,15798,15799,16622,17239,17577) <br>
AND (model_npa_name !='No Plan' OR model_npa_name IS NULL) <br>
AND t1.reason_rejection  IS NOT NULL  <br>
GROUP BY 1 <br>
</td>
<td>Rejection reasons with quantities—used for Pareto/Top reasons analysis.</td>
</tr>




<tr>
<td>Production</td>
<td>Daily Production Report</td>
<td>WITH OEE_data AS (<br>
WITH APQ_data AS (<br>
SELECT t1.shift_date , -- CONCAT(LPAD(HOUR(starttime_working), 2, '0'), ':00',' - ',LPAD(HOUR(starttime_working) + 1, 2, '0'), ':00') AS Hour_Range,<br>
t1.shift,t1.machine_id , t1.machine_name , t1.model_id , t1.model_name , t1.model_npa_name , <br>
ROUND(SUM(plan_production)) 'Plan_Production' , ROUND(SUM(actual_production)) 'Actual_Production' , <br>
ROUND(SUM(CASE WHEN npa = 1 THEN 0 WHEN ict_frequency > 1 THEN uptime * ict_frequency ELSE uptime END))  AS Uptime , <br>
SUM(available_minutes) AS 'Available_Minutes',<br>
ROUND(SUM(plan_production) -  SUM(actual_production)) 'Difference' ,  <br>
SUM(downtime) 'Total_Downtime' , <br>
SUM(rejection_quantity) as 'Rejection_Quantity' ,<br>
SUM((actual_production * per_min_ideal_cycle_time_min) / active_multipler) AS Runtime <br>
FROM tbl_oee_1422_combined t1 <br>
WHERE shift_date Between '2026-02-11' and  '2026-02-11' <br>
AND t1.machine_id IN (17333)<br>
AND (model_npa_name !='No Plan' OR model_npa_name IS NULL)<br>
GROUP BY 1,2,3,5<br>
ORDER BY 1,2,3,5)<br>

SELECT * , ROUND(SUM(Uptime)/SUM(Available_Minutes)*100,2) AS Availability,<br>
ROUND((SUM(Runtime)/SUM(Uptime))*100,2) AS Performance,<br>
ROUND(((SUM(Actual_Production)-IFNULL(SUM(Rejection_Quantity),0))/SUM(Actual_Production))*100,2) AS Quality<br>
FROM APQ_data <br>
GROUP BY 1,2,3,5<br>
)<br>
SELECT * , ROUND(Performance*Availability*Quality/10000,2) AS OEE<br>
FROM OEE_data<br>
ORDER BY 1,3,2<br>
</td>
<td>Day-wise production/OEE report—used for daily table or export. With From , To and Single Machine Filters.</td>
</tr>




<tr>
<td>Production</td>
<td>Daily Production Report Aggregate</td>
<td>WITH OEE_data AS ( <br>
WITH APQ_data AS ( <br>
SELECT t1.shift_date , -- CONCAT(LPAD(HOUR(starttime_working), 2, '0'), ':00',' - ',LPAD(HOUR(starttime_working) + 1, 2, '0'), ':00') AS Hour_Range, <br>
t1.shift,t1.machine_id , t1.machine_name , t1.model_id , t1.model_name , t1.model_npa_name ,  <br>
ROUND(SUM(plan_production)) 'Plan_Production' , ROUND(SUM(actual_production)) 'Actual_Production' ,  <br>
ROUND(SUM(CASE WHEN npa = 1 THEN 0 WHEN ict_frequency > 1 THEN uptime * ict_frequency ELSE uptime END))  AS Uptime ,  <br>
SUM(available_minutes) AS 'Available_Minutes', <br>
ROUND(SUM(plan_production) -  SUM(actual_production)) 'Difference' ,   <br>
SUM(downtime) 'Total_Downtime' ,  <br>
SUM(rejection_quantity) as 'Rejection_Quantity' , <br>
SUM((actual_production * per_min_ideal_cycle_time_min) / active_multipler) AS Runtime  <br>
FROM tbl_oee_1422_combined t1  <br>
WHERE shift_date Between '2026-02-11' and  '2026-02-11'  <br>
AND t1.machine_id IN (17333) <br>
AND (model_npa_name !='No Plan' OR model_npa_name IS NULL) <br>
GROUP BY 1,2,3,5 <br>
ORDER BY 1,2,3,5) <br>

SELECT * , ROUND(SUM(Uptime)/SUM(Available_Minutes)*100,2) AS Availability, <br>
ROUND((SUM(Runtime)/SUM(Uptime))*100,2) AS Performance, <br>
ROUND(((SUM(Actual_Production)-IFNULL(SUM(Rejection_Quantity),0))/SUM(Actual_Production))*100,2) AS Quality <br>
FROM APQ_data  <br>
GROUP BY 3 <br>
) <br>
SELECT * , ROUND(Performance*Availability*Quality/10000,2) AS OEE <br>
FROM OEE_data <br>
</td>
<td>Daily report aggregated totals—used for summary tiles/cards.With From , To and Single Machine Filters.</td>
</tr>



<tr>
<td>Production</td>
<td>Hourly Production Report</td>
<td>WITH OEE_data AS ( <br>
WITH APQ_data AS ( <br>
SELECT t1.shift_date , CONCAT(LPAD(HOUR(starttime_working), 2, '0'), ':00',' - ',LPAD(HOUR(starttime_working) + 1, 2, '0'), ':00') AS Hour_Range, <br>
t1.shift,t1.machine_id , t1.machine_name , t1.model_id , t1.model_name , t1.model_npa_name ,  <br>
ROUND(SUM(plan_production)) 'Plan_Production' , ROUND(SUM(actual_production)) 'Actual_Production' ,  <br>
ROUND(SUM(CASE WHEN npa = 1 THEN 0 WHEN ict_frequency > 1 THEN uptime * ict_frequency ELSE uptime END))  AS Uptime ,  <br>
SUM(available_minutes) AS 'Available_Minutes', <br>
ROUND(SUM(plan_production) -  SUM(actual_production)) 'Difference' ,   <br>
SUM(downtime) 'Total_Downtime' ,  <br>
SUM(rejection_quantity) as 'Rejection_Quantity' , <br>
SUM((actual_production * per_min_ideal_cycle_time_min) / active_multipler) AS Runtime  <br>
FROM tbl_oee_1422_combined t1  <br>
WHERE shift_date = '2026-02-11' <br>
AND t1.machine_id IN (17333) <br>
AND (model_npa_name !='No Plan' OR model_npa_name IS NULL) <br>
GROUP BY 1,2,3,4,6 <br>
ORDER BY 1,2,3,4) <br>

SELECT * , ROUND(SUM(Uptime)/SUM(Available_Minutes)*100,2) AS Availability, <br>
ROUND((SUM(Runtime)/SUM(Uptime))*100,2) AS Performance, <br>
ROUND(((SUM(Actual_Production)-IFNULL(SUM(Rejection_Quantity),0))/SUM(Actual_Production))*100,2) AS Quality <br>
FROM APQ_data  <br>
GROUP BY 1,2,3,4,6 <br>
) <br>
SELECT * , ROUND(Performance*Availability*Quality/10000,2) AS OEE <br>
FROM OEE_data <br>
ORDER BY 1,3,2 <br>
</td>
<td>Hourly production report—used for hour-wise table in dashboard/export.With Single day and Single Machine Filters.</td>
</tr>



<tr>
<td>Production</td>
<td>Houly Production Report Aggregate</td>
<td>WITH OEE_data AS ( <br>
WITH APQ_data AS ( <br>
SELECT t1.shift_date , -- CONCAT(LPAD(HOUR(starttime_working), 2, '0'), ':00',' - ',LPAD(HOUR(starttime_working) + 1, 2, '0'), ':00') AS Hour_Range, <br>
t1.shift,t1.machine_id , t1.machine_name , t1.model_id , t1.model_name , t1.model_npa_name ,  <br>
ROUND(SUM(plan_production)) 'Plan_Production' , ROUND(SUM(actual_production)) 'Actual_Production' ,  <br>
ROUND(SUM(CASE WHEN npa = 1 THEN 0 WHEN ict_frequency > 1 THEN uptime * ict_frequency ELSE uptime END))  AS Uptime ,  <br>
SUM(available_minutes) AS 'Available_Minutes', <br>
ROUND(SUM(plan_production) -  SUM(actual_production)) 'Difference' ,  <br> 
SUM(downtime) 'Total_Downtime' ,  <br>
SUM(rejection_quantity) as 'Rejection_Quantity' , <br>
SUM((actual_production * per_min_ideal_cycle_time_min) / active_multipler) AS Runtime  <br>
FROM tbl_oee_1422_combined t1  <br>
WHERE shift_date = '2026-02-11' <br>
AND t1.machine_id IN (17333) <br>
AND (model_npa_name !='No Plan' OR model_npa_name IS NULL) <br>
GROUP BY 1,2,3,5 <br>
ORDER BY 1,2,3,5) <br>

SELECT * , ROUND(SUM(Uptime)/SUM(Available_Minutes)*100,2) AS Availability, <br>
ROUND((SUM(Runtime)/SUM(Uptime))*100,2) AS Performance, <br>
ROUND(((SUM(Actual_Production)-IFNULL(SUM(Rejection_Quantity),0))/SUM(Actual_Production))*100,2) AS Quality <br>
FROM APQ_data  <br>
GROUP BY 1,2,3,5 <br>
) <br>
SELECT * , ROUND(Performance*Availability*Quality/10000,2) AS OEE <br>
FROM OEE_data <br>
ORDER BY 1,3,2 <br>
</td>
<td>Hourly report aggregated totals—used for summary tiles/cards.With Singlr day and Single Machine Filters.</td>
</tr>



<tr>
<td>Downtime</td>
<td>Reason Wise Downtime Minutes</td>
<td>SELECT t1.reason_downtime 'Downtime Reason',  <br>
SUM(t1.downtime_minutes) as 'Downtime Quantity' <br> 
FROM tbl_oee_1357_combined t1 <br>
WHERE shift_date = '2026-02-02'  <br>
AND shift in ('Shift A','Shift B') <br>
AND machine_id IN (15780,15781,15782,15783,15784,15785,15786,15787,15788,15789,15790,15791,15792,15793,15794,15795,15796, <br>
15797,15798,15799,16622,17239,17577) <br>
AND (model_npa_name !='No Plan' OR model_npa_name IS NULL) <br>
AND t1.reason_downtime  IS NOT NULL  <br>
GROUP BY 1 <br>
</td>
<td>Downtime reasons with minutes—used for Pareto/Top downtime reasons analysis.</td>
</tr>


<tr>
<td>Multi Resource</td>
<td>Multi Resource Report</td>
<td>WITH OEE_data AS ( <br>
WITH APQ_data AS ( <br>
SELECT t1.shift_date , -- CONCAT(LPAD(HOUR(starttime_working), 2, '0'), ':00',' - ',LPAD(HOUR(starttime_working) + 1, 2, '0'), ':00') AS Hour_Range, <br>
t1.shift,t1.machine_id , t1.machine_name , t1.model_id , t1.model_name , t1.model_npa_name ,  <br>
ROUND(SUM(plan_production)) 'Plan_Production' , ROUND(SUM(actual_production)) 'Actual_Production' ,  <br>
ROUND(SUM(CASE WHEN npa = 1 THEN 0 WHEN ict_frequency > 1 THEN uptime * ict_frequency ELSE uptime END))  AS Uptime ,  <br>
SUM(available_minutes) AS 'Available_Minutes', <br>
ROUND(SUM(plan_production) -  SUM(actual_production)) 'Difference' ,   <br>
SUM(downtime) 'Total_Downtime' ,  <br>
SUM(rejection_quantity) as 'Rejection_Quantity' , <br>
SUM((actual_production * per_min_ideal_cycle_time_min) / active_multipler) AS Runtime  <br>
FROM tbl_oee_1422_combined t1  <br>
WHERE shift_date = '2026-02-11'  <br>
AND t1.machine_id IN (17333,17334,17335,17336,17337,17338,17339,17340,17341,17342,17343,17344,17345, <br>
17346,17347,17348,17349,17350,17351,17352,17353,17354,17355,17356,17357,17358, <br>
17359,17360,17361,17362,17363,17364,17365,17366,17367,17368,17915,17916,17917,17918) <br>
AND (model_npa_name !='No Plan' OR model_npa_name IS NULL) <br>
GROUP BY 1,2,3,5 <br>
ORDER BY 1,2,3,5) <br>

SELECT * , ROUND(SUM(Uptime)/SUM(Available_Minutes)*100,2) AS Availability, <br>
ROUND((SUM(Runtime)/SUM(Uptime))*100,2) AS Performance, <br>
ROUND(((SUM(Actual_Production)-IFNULL(SUM(Rejection_Quantity),0))/SUM(Actual_Production))*100,2) AS Quality <br>
FROM APQ_data  <br>
GROUP BY 1,2,3,5 <br>
) <br>
SELECT * , ROUND(Performance*Availability*Quality/10000,2) AS OEE <br>
FROM OEE_data <br>
ORDER BY 1,3,2 <br>
</td>
<td>Multi-resource comparison report—used when multiple machines/resources are selected.</td>
</tr>



<tr>
<td>Multi Resource</td>
<td>Multi Resource Report Aggregate</td>
<td>WITH OEE_data AS ( <br>
WITH APQ_data AS ( <br>
SELECT t1.shift_date , -- CONCAT(LPAD(HOUR(starttime_working), 2, '0'), ':00',' - ',LPAD(HOUR(starttime_working) + 1, 2, '0'), ':00') AS Hour_Range, <br>
t1.shift,t1.machine_id , t1.machine_name , t1.model_id , t1.model_name , t1.model_npa_name ,  <br>
ROUND(SUM(plan_production)) 'Plan_Production' , ROUND(SUM(actual_production)) 'Actual_Production' ,  <br>
ROUND(SUM(CASE WHEN npa = 1 THEN 0 WHEN ict_frequency > 1 THEN uptime * ict_frequency ELSE uptime END))  AS Uptime , <br> 
SUM(available_minutes) AS 'Available_Minutes', <br>
ROUND(SUM(plan_production) -  SUM(actual_production)) 'Difference' ,   <br>
SUM(downtime) 'Total_Downtime' ,  <br>
SUM(rejection_quantity) as 'Rejection_Quantity' , <br>
SUM((actual_production * per_min_ideal_cycle_time_min) / active_multipler) AS Runtime  <br>
FROM tbl_oee_1422_combined t1  <br>
WHERE shift_date = '2026-02-11'  <br>
AND t1.machine_id IN (17333,17334,17335,17336,17337,17338,17339,17340,17341,17342,17343,17344,17345, <br>
17346,17347,17348,17349,17350,17351,17352,17353,17354,17355,17356,17357,17358, <br>
17359,17360,17361,17362,17363,17364,17365,17366,17367,17368,17915,17916,17917,17918) <br>
AND (model_npa_name !='No Plan' OR model_npa_name IS NULL) <br>
GROUP BY 1,2,3,5 <br>
ORDER BY 1,2,3,5) <br>

SELECT * , ROUND(SUM(Uptime)/SUM(Available_Minutes)*100,2) AS Availability, <br>
ROUND((SUM(Runtime)/SUM(Uptime))*100,2) AS Performance, <br>
ROUND(((SUM(Actual_Production)-IFNULL(SUM(Rejection_Quantity),0))/SUM(Actual_Production))*100,2) AS Quality <br>
FROM APQ_data  <br>
GROUP BY 1 <br>
) <br>
SELECT * , ROUND(Performance*Availability*Quality/10000,2) AS OEE <br>
FROM OEE_data <br>
ORDER BY 1,3,2 <br>
</td>
<td>Multi-resource aggregated KPIs—used for consolidated summary view.</td>
</tr>

</div>
</div>


<script>
document.addEventListener("DOMContentLoaded", function() {

  document.querySelectorAll("tbody tr").forEach(function(row) {
      var queryCell = row.children[2];
      if(queryCell) {

          var originalHTML = queryCell.innerHTML;
          queryCell.innerHTML = "";

          var box = document.createElement("div");
          box.className = "query-box";
          box.innerHTML = originalHTML;

          var btn = document.createElement("button");
          btn.className = "copy-btn";
          btn.innerText = "Copy Query";

          btn.addEventListener("click", function(e) {
              e.stopPropagation();
              navigator.clipboard.writeText(box.innerText.trim()).then(function() {
                  showTooltip(btn);
              });
          });

          queryCell.appendChild(box);
          queryCell.appendChild(btn);
      }
  });

});

function showTooltip(button) {
    var tooltip = document.createElement("div");
    tooltip.className = "tooltip show";
    tooltip.innerText = "Copied ✓";
    document.body.appendChild(tooltip);

    var rect = button.getBoundingClientRect();
    tooltip.style.position = "absolute";
    tooltip.style.left = (rect.left + window.scrollX) + "px";
    tooltip.style.top = (rect.bottom + window.scrollY + 6) + "px";
    tooltip.style.background = "#111827";
    tooltip.style.color = "#fff";
    tooltip.style.padding = "4px 8px";
    tooltip.style.fontSize = "12px";
    tooltip.style.borderRadius = "6px";
    tooltip.style.opacity = "1";

    setTimeout(function() {
        tooltip.remove();
    }, 1000);
}

function toggleDark() {
    document.body.classList.toggle("dark");
}
</script>


</body>
</html>
