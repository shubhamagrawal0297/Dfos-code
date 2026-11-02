
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>DFOS EMS Query Reference</title>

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

body.dark {
  --bg: #0f172a;
  --card: #1e293b;
  --text: #f1f5f9;
  --muted: #94a3b8;
  --border: #334155;
  --primary: #3b82f6;
  --code-bg: #020617;
}

body {
  margin: 0;
  font-family: system-ui, -apple-system, sans-serif;
  background: var(--bg);
  color: var(--text);
}

.container {
  max-width: 1800px;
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

.toggle-btn {
  background: var(--primary);
  color: white;
  padding: 6px 12px;
  border-radius: 6px;
  border: none;
  cursor: pointer;
  margin-bottom: 20px;
}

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

thead th {
  font-family: system-ui, -apple-system, sans-serif;
  color: #2563eb !important;
  font-weight: 600;
}

thead {
  background: #f1f5f9;
  position: sticky;
  top: 0;
}

body.dark thead th {
  font-family: system-ui, -apple-system, sans-serif;
  color: #2563eb !important;
  font-weight: 600;
}

thead {
  background: #f1f5f9;
  position: sticky;
  top: 0;
}

/* Column ratio 10 / 65 / 25 */
th:nth-child(1), td:nth-child(1) { width: 10%; font-weight: 600; color: var(--primary); }
th:nth-child(2), td:nth-child(2) { width: 65%; }
th:nth-child(3), td:nth-child(3) { width: 25%; color: var(--muted); line-height: 1.6; }

/* Query box */
.query-box {
  background: var(--code-bg);
  color: #e2e8f0;
  font-family: Consolas, monospace;
  padding: 14px;
  border-radius: 8px;
  white-space: pre-wrap;   /* keep formatting */
  word-break: break-word;  /* ensure full visibility */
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

.tooltip {
  position: absolute;
  background: #111827;
  color: #fff;
  padding: 4px 8px;
  font-size: 12px;
  border-radius: 6px;
  opacity: 0;
  transition: 0.2s ease;
  pointer-events: none;
}

.tooltip.show { opacity: 1; }

</style>
</head>

<body>
<div class="container">
<div class="card">

<h1>⚡ DFOS EMS Query Reference</h1>
<button class="toggle-btn" onclick="toggleDark()">🌙 Toggle Dark Mode</button>

<table>
<thead>
<tr>
<th>Filter</th>
<th>Query</th>
<th>Details</th>
</tr>
</thead>
<tbody>
<tr>
<td>KWH</td>
<td>SELECT sum(kwh) as kWh <br>
FROM tbl_ems_partitioned_1413 <br>
WHERE resource_id IN (16601,16585,16595,16584,16620,16619,16597,16583,16577,16580,16594,16598,16595,16591) <br>
AND report_date = date(CONVERT_TZ(CURDATE(), 'UTC', 'Asia/Kolkata')); <br>
</td>
<td>Calculates total kWh consumption for selected machines for the current date (IST) <br>
  by summing `kwh` values filtered by `resource_id` <br>
  and today’s converted timezone date.<br>
</td>
</tr>
<tr>
<td>Power Cost
</td>
<td>SELECT sum(kWh)*7.2 as 'Power Cost' 
FROM tbl_ems_partitioned_1413
WHERE resource_id IN (16601,16585,16595,16584,16620,16619,16597,16583,16577,16580,16594,16598,16595,16591)
AND report_date = date(CONVERT_TZ(CURDATE(), 'UTC', 'Asia/Kolkata'));
</td>
<td>Calculates total power cost for selected machines for the current date (IST) 
  by summing `kwh` values and multiplying by 7.2 as the per-unit electricity rate, 
  filtered by `resource_id` and today’s converted timezone date.
</td>
</tr>
<tr>
<td>Frequency</td>
<td>select tag7711  as 'Frequency' from plc_floattable_16619 order by id desc limit 1
</td>
<td>Fetches the latest frequency reading by selecting `tag7711` 
  from the table and returning the most recent record 
  based on descending `id` order (latest entry).
</td>
</tr>
<tr>
<td>KVAH</td>
<td>SELECT
sum(kvah) as 'kvah' 
FROM tbl_ems_partitioned_1413
WHERE resource_id IN (16601,16585,16595,16584,16620,16619,16597,16583,16577,16580,16594,16598,16595,16591)
AND report_date = date(CONVERT_TZ(CURDATE(), 'UTC', 'Asia/Kolkata'));
</td>
<td>Calculates total kVAh consumption for selected machines for the current date (IST) 
  by summing `kvah` values 
  filtered by specific `resource_id`s and today’s converted timezone date.
</td>
</tr>
<tr>
<td>Solar</td>
<td>with png as (select *,
date(created_at- interval 510 minute) as 'Shift_Date'
from plc_floattable_18240)
select max(tag10586)-min(tag10586) as 'PNG' from png
where Shift_Date=date(now()+ interval 330 minute)
</td>
<td>Calculates today’s PNG consumption 
  by adjusting `created_at` for shift timing, 
  filtering records for the current shift date (IST), 
  and subtracting the minimum reading from the maximum reading of `tag Id`.
</td>
</tr>
<tr>
<td>Power Factor</td>
<td>SELECT tag7562 AS 'Power Factor FROM plc_floattable_16593 ORDER BY id DESC LIMIT 1
</td>
<td>Fetches the latest power factor reading by selecting `tag7562` 
  from the table 
  and returning the most recent record based on descending `id` order.
</td>
</tr>
<tr>
<td>Line Voltage</td>
<td>select tag7511 as 'Line Voltage'  from plc_floattable_16585 order by id desc limit 1
</td>
<td>Fetches the latest line voltage reading by selecting `tag7511` from the table 
  and returning the most recent record based on descending `id` order.
</td>
</tr>
<tr>
<td>Neutral Voltage</td>
<td>select tag7514 as 'Line to Neutral Voltage' from plc_floattable_16585 order by id desc limit 1
</td>
<td>Fetches the latest line-to-neutral voltage reading by selecting `tag7514` 
  from the table 
  and returning the most recent record based on descending `id` order.
</td>
</tr>
<tr>
<td>Hourly KWH</td>
<td>SELECT 
concat(DATE_FORMAT(starttime,'%H:%i'),' - ',DATE_FORMAT(endtime,'%H:%i')) AS 'Date',
SUM(kwh) AS 'KWH'
FROM tbl_ems_partitioned_1410
WHERE report_date=DATE((NOW()+INTERVAL 330 MINUTE)-interval 510 MINUTE)
AND resource_id IN (12343,12334)
GROUP BY 1
</td>
<td>Calculates hourly energy consumption 
  by summing `kwh` for selected resources, 
  grouping the data by formatted start and end time intervals, 
  and filtering records for the adjusted current shift date (IST).
</td>
</tr>
<tr>
<td>Machine Wise Power Consumotion</td>
<td>SELECT 
  devise_name AS Machine,
    round(SUM(kwh),2) AS kWh
FROM tbl_ems_partitioned_1413
WHERE resource_id IN (16601,16585,16595,16584,16620,16619,16597,16583,16577,16580,16594,16598,16578,16591)
  AND report_date BETWEEN 
        DATE_FORMAT(CONVERT_TZ(NOW(), 'UTC', 'Asia/Kolkata'), '%Y-%m-01')
    AND LAST_DAY(CONVERT_TZ(NOW(), 'UTC', 'Asia/Kolkata'))
GROUP BY 1;
</td>
<td>Calculates month-to-date energy consumption for selected machines 
  by summing `kwh`, 
  grouping by machine name, 
  and filtering records between the first 
  and last day of the current month based on IST timezone.
</td>
</tr>
<tr>
<td>EMS Report</td>
<td>SELECT  
   device_name AS Machine,
    report_date,
    ROUND(SUM(kwh), 2) AS 'total_kwh',
    MAX(pf) AS max_pf,
    MIN(pf) AS min_pf,
    ROUND(SUM(kwh)*7.2, 2) AS power_consumption_cost
FROM tbl_ems_partitioned_1413
WHERE report_date BETWEEN CURDATE() AND CURDATE()
AND resource_id IN (16577, 16579, 16582, 16584, 16589, 16586, 16587, 16580, 16581, 16578, 16583, 16585, 16617, 16618)
GROUP BY resource_id, report_date
order by report_date ;
</td>
<td>Generates a daily machine-wise energy report 
  by summing total `kwh`, calculating power cost (kWh × 7.2), 
  capturing maximum and minimum power factor values, 
  and grouping results by resource and report date for the selected machines.
</td>
</tr>

</tbody>
</table>

</div>
</div>

<script>

document.querySelectorAll("tbody tr").forEach((row) => {
    const queryCell = row.children[1];
    if(queryCell){
        const originalHTML = queryCell.innerHTML.trim();
        queryCell.innerHTML = "";

        const box = document.createElement("div");
        box.className = "query-box";
        box.innerHTML = originalHTML; // KEEP EXACT formatting

        const btn = document.createElement("button");
        btn.className = "copy-btn";
        btn.innerText = "Copy Query";

        btn.onclick = function(e){
            e.stopPropagation();
            const cleanText = box.innerText.trim();
            navigator.clipboard.writeText(cleanText);
            showTooltip(btn);
        };

        queryCell.appendChild(box);
        queryCell.appendChild(btn);
    }
});

function showTooltip(button){
    const tooltip = document.createElement("div");
    tooltip.className = "tooltip show";
    tooltip.innerText = "Copied ✓";
    document.body.appendChild(tooltip);

    const rect = button.getBoundingClientRect();
    tooltip.style.left = (rect.left + window.scrollX) + "px";
    tooltip.style.top = (rect.bottom + window.scrollY + 6) + "px";

    setTimeout(()=> tooltip.remove(), 1000);
}

function toggleDark(){
    document.body.classList.toggle("dark");
}

</script>

</body>
</html>
