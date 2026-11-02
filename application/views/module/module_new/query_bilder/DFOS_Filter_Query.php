
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>DFOS Filter Query Reference</title>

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
  margin-bottom: 30px;
}

th, td {
  padding: 14px;
  border-bottom: 1px solid var(--border);
  vertical-align: top;
}

thead {
  background: #f1f5f9;
  position: sticky;
  top: 0;
}

thead th {
  color: #2563eb;
  font-weight: 600;
}

/* 20% / 80% ratio */
th:first-child, td:first-child { width: 20%; }
th:nth-child(2), td:nth-child(2) { width: 80%; }

/* Query box styling */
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


/* Attractive Platform / Instruction Table */
.platform-table {
  border: 1px solid var(--border);
  border-radius: 10px;
  overflow: hidden;
  box-shadow: 0 6px 20px rgba(0,0,0,0.05);
}

.platform-table thead {
  background: linear-gradient(90deg, #2563eb, #3b82f6);
}

.platform-table thead th {
  color: white;
  font-size: 15px;
}

.platform-table td:first-child {
  font-weight: 600;
  color: #1e40af;
  background: #eff6ff;
}

.platform-table td:nth-child(2) {
  background: #f8fafc;
  color: #334155;
  line-height: 1.7;
  font-size: 14px;
}

</style>
</head>

<body>
<div class="container">
<div class="card">

<h1>⚡ DFOS Filter Query Reference</h1>
<button class="toggle-btn" onclick="toggleDark()">🌙 Toggle Dark Mode</button>

<table class="platform-table">
<thead>
<tr>
<th>Platform</th>
<th>Instruction</th>
</tr>
</thead>
<tbody>
<tr>
<td>Dashboard</td>
<td>For Dashboard filters, first create a variable in Settings by writing a query to generate the filter values,  <br>
    then use that variable name in KPIs and charts — use ='$date' for single selection and IN ($date) for multi-value selection. <br>
</td>
</tr>
<tr>
<td>Report</td>
<td>For XReports filters, pass the parameter using =@date for single value selection and IN (@date) for multi-value selection.</td>
</tr>
</tbody>
</table>
<br><br>
<table>
<thead>
<tr>
<th>Filter</th>
<th>Query</th>
</tr>
</thead>
<tbody>
<tr>
<td>Year</td>
<td>SELECT DISTINCT YEAR(DATE) <br>
FROM all_dates <br>
WHERE YEAR(DATE)>='2025'<br>
AND YEAR(DATE)<=YEAR(CURDATE())<br>
</td>
</tr>
<tr>
<td>Month</td>
<td>SELECT DISTINCT<br>
  CASE <br>
    WHEN DATE_FORMAT(date, '%Y-%m') = DATE_FORMAT(CURDATE(), '%Y-%m')<br>
      THEN 'Current Month'<br>
    ELSE DATE_FORMAT(date, '%b-%Y')<br>
  END AS __text,<br>
 
  DATE_FORMAT(date, '%Y-%m') AS __value<br>
FROM all_dates<br>
WHERE DATE_FORMAT(date, '%Y') = YEAR(CURDATE())<br>
  AND DATE_FORMAT(date, '%Y-%m') <= DATE_FORMAT(CURDATE(), '%Y-%m')<br>
ORDER BY __value DESC;<br>
</td>
</tr>
<tr>
<td>From Date</td>
<td>SELECT CASE WHEN DATE_FORMAT(date, '%Y-%m-%d') = DATE_FORMAT(CURDATE(), '%Y-%m-%d') THEN 'Current Date' ELSE DATE_FORMAT(date, '%Y-%m-%d') END AS __text, DATE_FORMAT(date, '%Y-%m-%d') AS __value FROM all_dates<br>
WHERE DATE_FORMAT(DATE,'%Y-%m') = DATE_FORMAT(CURDATE(),'%Y-%m')<br>
AND DATE < CURDATE()<br>
</td>
</tr>
<tr>
<td>To Date</td>
<td>SELECT DATE_FORMAT(DATE,'%Y-%m-%d') AS date_to FROM all_dates<br>
WHERE DATE_FORMAT(DATE,'%Y-%m') = DATE_FORMAT(CURDATE(),'%Y-%m')<br>
AND DATE <= CURDATE()<br>
ORDER BY 1 desc<br>

</td>
</tr>
<tr>
<td>Area</td>
<td>SELECT department_name AS __text,department_id AS __value FROM departments<br>
WHERE area_modules LIKE '%1405%'<br>
AND deleted_at=0<br>
</td>
</tr>
<tr>
<td>Machines</td>
<td>SELECT t2.location_name AS __text,t2.location_id AS __value FROM departments t1<br>
LEFT JOIN locations t2 ON t1.department_id=t2.department_id AND t2.deleted_at=0<br>
WHERE area_modules LIKE '%1405%'<br>
AND t1.deleted_at=0<br>
AND t1.department_id=3354<br>
</td>
</tr>
<tr>
<td>Plant</td>
<td>SELECT t2.plant_name AS __text,t2.plant_id AS __value FROM departments t1<br>
LEFT JOIN plants t2 ON t1.plant_id=t2.plant_id AND t2.deleted_at=0<br>
WHERE area_modules LIKE '%1405%'<br>
AND t1.deleted_at=0<br>
AND t1.department_id=3354<br>
</td>
</tr>
<tr>
<td>Lines</td>
<td>SELECT t2.line_name AS __text,t2.line_id AS __value FROM departments t1<br>
LEFT JOIN `lines` t2 ON t1.department_id=t2.department_id AND t2.deleted_at=0<br>
WHERE area_modules LIKE '%1405%'<br>
AND t1.deleted_at=0<br>
AND t1.department_id=3354<br>
</td>
</tr>
<tr>
<td>Forms</td>
<td>SELECT fvf_main_form_name __text,<br>
fvf_main_form_id AS __value<br>
FROM form_via_form_main_forms WHERE module_id=1405<br>
AND deleted_at=0<br>
</td>
</tr>
<tr>
<td>Question Answer</td>
<td>SELECT
DISTINCT answer AS __text,<br>
question_option_id AS __value<br>
FROM fvf_combined<br>
WHERE module_id=1405<br>
AND deleted_at=0<br>
and universal_tag_question=234 <br>
</td>
</tr>
</tbody>
</table>

</div>
</div>

<script>

document.querySelectorAll("table").forEach(table => {
    const headerText = table.querySelector("thead th:nth-child(2)")?.innerText.trim();

    // Only apply query styling + copy button if header is "Query"
    if(headerText && headerText.toLowerCase().includes("query")) {

        table.querySelectorAll("tbody tr").forEach(row => {
            const queryCell = row.children[1];
            if(queryCell){
                const originalHTML = queryCell.innerHTML.trim();
                queryCell.innerHTML = "";

                const box = document.createElement("div");
                box.className = "query-box";
                box.innerHTML = originalHTML;

                const btn = document.createElement("button");
                btn.className = "copy-btn";
                btn.innerText = "Copy Query";

                btn.onclick = function(e){
                    e.stopPropagation();
                    navigator.clipboard.writeText(box.innerText.trim());
                    showTooltip(btn);
                };

                queryCell.appendChild(box);
                queryCell.appendChild(btn);
            }
        });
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
