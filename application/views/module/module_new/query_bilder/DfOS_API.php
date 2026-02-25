<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Df-OS API Reference</title>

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

thead {
  background: #f1f5f9;
  position: sticky;
  top: 0;
}

thead th {
  color: #2563eb !important;
  font-weight: 600;
}

/* Column ratio 15 / 65 / 20 */
th:nth-child(1), td:nth-child(1) { width: 15%; font-weight: 600; color: var(--primary); }
th:nth-child(2), td:nth-child(2) { width: 65%; }
th:nth-child(3), td:nth-child(3) { width: 20%; color: var(--muted); line-height: 1.6; }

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
</style>
</head>

<body>
<div class="container">
<div class="card">

<h1>⚡ Df-OS API Reference</h1>
<button class="toggle-btn" onclick="toggleDark()">🌙 Toggle Dark Mode</button>

<table>
<thead>
<tr>
<th>Purpose</th>
<th>Sample Code</th>
<th>Explaination</th>
</tr>
</thead>
<tbody>



<tr>
<td>Get API</td>
<td>

WITH `PO_Journey_Tracker_t1` AS ( <br>
    SELECT <br>
    audit_id AS audit_id, <br>
    date_format(ANY_VALUE(created_at), '%Y-%b-%d') as created_at, <br>
    date_format(ANY_VALUE(proxy_date), '%Y-%b-%d') as proxy_date, <br>
    ANY_VALUE(linked_mainaudit_id) AS linked_mainaudit_id, <br>
    ANY_VALUE(section_repeat_id) AS section_repeat_id, <br>
    ANY_VALUE(user_id) AS user_id, <br>
    MAX(CASE WHEN question_id = 379734 THEN answer END) AS `14_PO_NO_`, <br>
    MAX(CASE WHEN question_id = 379734 THEN answer_id END) AS `id`, <br>
    MAX(CASE WHEN question_id = 379735 THEN answer END) AS `15_PO_Value`, <br>
    MAX(CASE WHEN question_id = 379736 THEN answer END) AS `16_Client` <br>
    FROM `fvf_combined` <br>
    WHERE main_form_id = 23932 AND deleted_at=0 <br>
    GROUP BY audit_id <br>
) <br>
SELECT id,  CONCAT(`14_PO_NO_`, ' - ', `15_PO_Value`, ' - ', `16_Client`) as po_summary   <br>
FROM `PO_Journey_Tracker_t1` ORDER BY id; <br>
</td>
<td>Notice that its basically a select query with atleast one parameter as id<br>
    which should be the ID of the values in the list that you are trying to get.
</td>
</tr>




<tr>
<td>Drill Down</td>
<td>WITH `Area_Owner_List_t1` AS ( <br>
    SELECT <br>
    audit_id AS id, <br>
    date_format(ANY_VALUE(created_at), '%Y-%b-%d') as created_at, <br>
    date_format(ANY_VALUE(proxy_date), '%Y-%b-%d') as proxy_date, <br>
    ANY_VALUE(linked_mainaudit_id) AS linked_mainaudit_id, <br>
    ANY_VALUE(section_repeat_id) AS section_repeat_id, <br>
    ANY_VALUE(user_id) AS user_id, <br>
    MAX(CASE WHEN question_id = 380272 THEN answer END) AS `fvf_main_field_option_name`, <br>
    MAX(CASE WHEN question_id = 380272 THEN answer_id END) AS `fvf_main_field_option_id`, <br>
    MAX(CASE WHEN question_id = 380273 THEN answer END) AS `2_Area_Owner`, <br>
    MAX(CASE WHEN question_id = 380273 THEN answer_id END) AS `question_option_id` <br>
    FROM `fvf_combined` <br>
    WHERE main_form_id = 24083 AND deleted_at=0 <br>
    GROUP BY audit_id <br>
) <br>
SELECT * FROM `Area_Owner_List_t1`  <br>
where question_option_id = {$option_id} <br>
ORDER BY id; <br>
</td>
<td>1. Here fvf_main_field_option_name & fvf_main_field_option_id are the fields belong to the data tht you want to see in the result dropdown. <br>
    2. question_option_id is the value that relates to the GET API (drilling down from the previous question)<br>
    3. $option_id is the varible you define to pass the values drilling down<br>
</td>
</tr>


<tr>
<td>Validation API</td>
<td>

<!-- Write form data --> <br>
[{"var1": "29867", "var2": "29872", "var3" : "29873", "var4" : "29874"}] <br>
<!-- End form data --> <br>
<!-- Write your query here --> <br>
select cl_balance, al_balance, emp_code from data_model_3 <br>
 where emp_code = '{$var1}' <br>
<!-- End your query --> <br>
<!-- Write your query here --> <br>
SELECT DATEDIFF('{$var3}', '{$var2}') as days_diff <br>
<!-- End your query --> <br>
 <br>
<!-- Write your condition here --> <br>
if ($var4 == "AL" &&  ($days_diff > $al_balance)){ <br>
 $message = "You dont have enough AL to apply AL, Available balance $al_balance ";  } <br>
 <br>
 if ($var4 == "CL" && ($days_diff > $cl_balance)){ <br>
 <br>
 $message = "You dont have enough CL to apply CL, Available balance $cl_balance ";  } <br>
<!-- End your condition --> <br>
</td>
<td>Notice the blocks of the codes<br>
</td>
</tr>



<tr>
<td>Post API for data models</td>
<td>The sample data will be json generated from the clomn names of teh datamodel table.
</td>
<td>WIP<br>
</td>
</tr>


<tr>
<td>QR Code API</td>
<td>Coming Up
</td>
<td>Coming Up<br>
</td>
</tr>



</tbody>
</table>

</div>
</div>

<script>
document.querySelectorAll("tbody tr").forEach((row) => {
    const codeCell = row.children[1];
    if(codeCell){
        const originalHTML = codeCell.innerHTML.trim();
        codeCell.innerHTML = "";

        const box = document.createElement("div");
        box.className = "query-box";
        box.innerHTML = originalHTML;

        const btn = document.createElement("button");
        btn.className = "copy-btn";
        btn.innerText = "Copy Code";

        btn.onclick = function(e){
            e.stopPropagation();
            const cleanText = box.innerText.trim();
            navigator.clipboard.writeText(cleanText);
            showTooltip(btn);
        };

        codeCell.appendChild(box);
        codeCell.appendChild(btn);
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
