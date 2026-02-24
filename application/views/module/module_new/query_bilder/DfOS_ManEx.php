<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Df-OS ManEx Automation Reference</title>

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

<h1>⚡ Df-OS ManEx Automation Reference</h1>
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
<td>Submit a form</td>
<td># Write Query from the query builder to get all the data from the previous form.  <br/>
# This data will be dynamically extracted from a form which is previously Filled  <br/>
# and all the answers will serve as the answers to the next form that the bot will fill. <br/>
 <br/>
query = f''' <br/>
WITH `SAP_Integration_New_t1` AS ( <br/>
    SELECT <br/>
    audit_id AS audit_id, <br/>
    main_form_id AS main_form_id, <br/>
    date_format(ANY_VALUE(created_at), '%Y-%b-%d') as created_at, <br/>
    date_format(ANY_VALUE(proxy_date), '%Y-%b-%d') as proxy_date, <br/>
    ANY_VALUE(linked_mainaudit_id) AS linked_mainaudit_id, <br/>
    ANY_VALUE(section_repeat_id) AS section_repeat_id, <br/>
    ANY_VALUE(user_id) AS user_id, <br/>
    MAX(CASE WHEN question_id = 1137 THEN answer END) AS `Plant`, <br/>
    MAX(CASE WHEN question_id = 1138 THEN answer END) AS `Process_Order_No_`, <br/>
    MAX(CASE WHEN question_id = 1139 THEN answer END) AS `Material_Description`, <br/>
    MAX(CASE WHEN question_id = 1140 THEN answer END) AS `Material_ID`, <br/>
    MAX(CASE WHEN question_id = 1141 THEN answer END) AS `Batch_No_`, <br/>
    MAX(CASE WHEN question_id = 1142 THEN answer END) AS `Batch_Size__KG_`, <br/>
    MAX(CASE WHEN question_id = 1143 THEN answer END) AS `Date_of_MFG` <br/>
    FROM `fvf_combined` <br/>
    WHERE main_form_id = 123 AND deleted_at=0 <br/>
    GROUP BY audit_id <br/>
) <br/>

SELECT * FROM `SAP_Integration_New_t1` <br/>
 <br/>
WHERE audit_id = {audit_id}; <br/>
''' <br/>
 <br/>
 <br/>
# My next query executor is a function that runs the query, Which gets in the query variable. <br/>
audit_data = ManEx_query_executor.call_runitme_data(query, rows = 1) <br/>
print(audit_data) <br/>
 <br/>
 <br/>
# Now we need to prepare a Dict which has all the question IDs as the keys & answers from the query as values. <br/>
question_dict1 = { <br/>
    "983": "{['Plant']}", <br/>
    "984": "{['Process_Order_No_']}", <br/>
    "985": "{['Material_Description']}", <br/>
    "986": "{['Batch_No_']}", <br/>
    "987": "{['Batch_Size__KG_']}", <br/>
    "988": "{['Date_of_MFG']}", <br/>
    "994": "{['Material_ID']}", <br/>
    "audit_id_of_the_workflow": "0" <br/>
} <br/>
 <br/>
 <br/>
# Now we need to pass the dict to convert that to a json. <br/>
abc2 = ManEx.json_convert(audit_data, json_mapping = question_dict1, number_of_submission = 1) <br/>
print("JSON :- ", abc2) <br/>
 <br/>
# Prepared Json is passed to the ManEx submit function <br/>
ManEx.submit_form( <br/>
    query_result = audit_data,  <br/>
    submission_form_id = 12673,  <br/>
    question_json = abc2,  <br/>
    bot_user_id = "1" <br/>
) <br/>
</td>
<td>This sample takes data from a just filled form <br>
    & submit next any form with the data<br>
</td>
</tr>


<tr>
<td>Submit a form</td>
<td># Write Query from the query builder to get all the data from the previous form.  <br>
# This data will be dynamically extracted from a form which is previously Filled  <br>
# and all the answers will serve as the parameters to the mail sent & will be displayed in the mail body. <br>
# You can also pass some static data as well in the mail body, <br>

query = f""" <br>
 <br>
WITH `Insect_Monitoring_Trap_Checklist` AS ( <br>
                                SELECT <br>
                                audit_id AS audit_id, <br>
                                date_format(ANY_VALUE(created_at), '%Y-%b-%d') as submission_date, <br>
                                date_format(ANY_VALUE(proxy_date), '%Y-%b-%d') as proxy_date, <br>
                                ANY_VALUE(audit_id) AS linked_mainaudit_id, <br>
                                ANY_VALUE(section_repeat_id) AS section_repeat_id, <br>
                                ANY_VALUE(user_name) AS submission_user_name, <br>
                                main_form_name as form_name_submitted, <br>
                                 <br>
MAX(CASE WHEN question_id = 49473 THEN answer END) AS `question_PCI_Tech_Name`,  <br>
MAX(CASE WHEN question_id = 49474 THEN answer END) AS `question_Location_Station`,  <br>
MAX(CASE WHEN question_id = 49475 THEN answer END) AS `question_Status`,  <br>
GROUP_CONCAT(CASE WHEN question_id = 49485 THEN answer END) AS `Representative_Name`, <br>
GROUP_CONCAT(CASE WHEN question_id = 49485 THEN question_option_id END) AS `Representative_id` <br>
                                FROM `fvf_combined` <br>
                                WHERE main_form_id = 792 AND deleted_at='0000-00-00 00:00:00' <br>
                                GROUP BY audit_id <br>
                            ) <br>
                            SELECT * FROM `Insect_Monitoring_Trap_Checklist` <br>
 <br>
                                 <br>
where audit_id = {audit_id} <br>
""" <br>
 <br>
 <br>
# To capture the data from the above query and return the first row.  <br>
# In this case Representative_id variable has the user ID. <br>
# Above formation is part of the form design where you are selecting the users from a drop down. <br>
audit_data = ManEx_query_executor.call_runitme_data(query, rows=1) <br>
print(audit_data['Representative_id']) <br>
 <br>
 <br>
# user_func used is used to extract the email ID of the users based on the user ID gathered in the query. <br>
email_id_of_users_assigned_to_approval_form = ManEx_query_executor.users_func(audit_data['Representative_id']) <br>
print(email_id_of_users_assigned_to_approval_form)   <br>
 <br>
 <br>
 <br>
# send_mail function is used to send the mail. <br>
# Try different variations of the mails. <br>
ManEx.send_mail( <br>
    query_result = audit_data,  <br>
    subject = audit_data['form_name_submitted'],  <br>
    send_from = "donotreply2",  <br>
    message_type = 5,  <br>
    send_for_every_next_form = 2,  <br>
    re_email = f"{email_id_of_users_assigned_to_approval_form}",  <br>
    cc_email = None,  <br>
    bcc_email = "sample.user@dfos.ai") <br>
</td>
<td>This sample takes data from a just filled form <br>
    & send mail to specified users<br>
</td>
</tr>


<tr>
<td>Assign a form to a user</td>
<td>
# Write Query from the query builder to get all the data from the previous form.  <br>
# This data will be dynamically extracted from a form which is previously Filled  <br>
# and the answer will serve as user ID ti which the form needs to be allocated. <br>
 <br>
query = f""" <br>
 <br>
WITH `Insect_Monitoring_Trap_Checklist` AS ( <br>
                                SELECT <br>
                                audit_id AS audit_id, <br>
                                date_format(ANY_VALUE(created_at), '%Y-%b-%d') as submission_date, <br>
                                date_format(ANY_VALUE(proxy_date), '%Y-%b-%d') as proxy_date, <br>
                                ANY_VALUE(audit_id) AS linked_mainaudit_id, <br>
                                ANY_VALUE(section_repeat_id) AS section_repeat_id, <br>
                                ANY_VALUE(user_name) AS submission_user_name, <br>
                                main_form_name as form_name_submitted, <br>
                                 <br>
MAX(CASE WHEN question_id = 49473 THEN answer END) AS `question_PCI_Tech_Name`,  <br>
MAX(CASE WHEN question_id = 49474 THEN answer END) AS `question_Location_Station`,  <br>
MAX(CASE WHEN question_id = 49475 THEN answer END) AS `question_Status`,  <br>
GROUP_CONCAT(CASE WHEN question_id = 49485 THEN answer END) AS `Representative_Name`, <br>
GROUP_CONCAT(CASE WHEN question_id = 49485 THEN question_option_id END) AS users_which_needs_to_be_assigned  <br> 
                                FROM `fvf_combined` <br>
                                WHERE main_form_id = 792 AND deleted_at='0000-00-00 00:00:00' <br>
                                GROUP BY audit_id <br>
                            ) <br>
                            SELECT * FROM `Insect_Monitoring_Trap_Checklist` <br>
 <br>
                                 <br>
where audit_id = {audit_id} <br>
""" <br>
 <br>
 <br>
# Notice that in the query, the variable for the list of users that needs to assigned the form has to be named as <br>
# users_which_needs_to_be_assigned <br>
 <br>
audit_data = ManEx_query_executor.call_runitme_data(query, rows=1) <br>
print(audit_data['users_which_needs_to_be_assigned']) <br>
 <br>
 <br>
# This Function takes users_which_needs_to_be_assigned from the query and assignes that to given form_id <br>
ManEx.assign_users_to_a_form( <br>
    query_result=audit_data, <br>
    form_id="55", <br>
    static_user_ids="1" <br>
)  <br>
</td>
<td>This sample takes data from a just filled form <br>
    & assigns user based on selection in the form<br>
</td>
</tr>



<tr>
<td>Deactivate a form</td>
<td>
# Write Query from the query builder to get all the data from the previous form.  <br>
# This data will be dynamically extracted from a form which is previously Filled  <br>
# and the answer will serve as a condition to deactivate / activate a form. <br>
 <br>
query = f''' <br>
WITH `BMR___QA` AS ( <br>
                                SELECT <br>
                                audit_id AS audit_id, <br>
                                date_format(ANY_VALUE(created_at), '%Y-%b-%d') as created_at, <br>
                                date_format(ANY_VALUE(proxy_date), '%Y-%b-%d') as proxy_date, <br>
                                ANY_VALUE(linked_mainaudit_id) AS linked_mainaudit_id, <br>
                                ANY_VALUE(section_repeat_id) AS section_repeat_id, <br>
                                ANY_VALUE(user_id) AS user_id, <br>
                                 <br>
MAX(CASE WHEN question_id = 1335 THEN answer END) AS `BMR_Checklist`, <br>
MAX(CASE WHEN question_id = 1335 THEN question_option_id END) AS `BMR_Checklist_id`, <br>
MAX(CASE WHEN question_id = 1336 THEN answer END) AS `Issuance_Date` <br>
                                FROM `fvf_combined` <br>
                                WHERE main_form_id = 203 AND deleted_at='0000-00-00 00:00:00' <br>
                                GROUP BY audit_id <br>
                            ) <br>
                            SELECT * FROM `BMR___QA`  <br>
where audit_id = {audit_id} ; <br>
''' <br>
 <br>
 <br>
# Data is captured from the query executer function. <br>
audit_data = ManEx_query_executor.call_runitme_data(query, rows = 1) <br>
 <br>
 <br>
# If condition is applied and form is deactivated. <br>
if "1259" in str(audit_data["BMR_Checklist_id"]): <br>
    ManEx.deactivate_form(  <br>
        query_result = audit_data,  <br>
        form_id = 206 ,  <br>
        bot_user_id = 1) <br>
else: <br>
    print("Code moves ahead") <br>

</td>
<td>This sample takes data from a just filled form & <br>
    deactivate a form based on a condition<br>
</td>
</tr>



<tr>
<td>Update an answer value</td>
<td>
# Write Query from the query builder to get all the data from the previous form.  <br>
# This data will be dynamically extracted from a form which is previously Filled  <br>
# and the answer will serve as a value to update the answer of a field for that audit_id. <br>
 <br>
 <br>
query = f''' <br>
WITH `BMR___QA` AS ( <br>
                                SELECT <br>
                                audit_id AS audit_id, <br>
                                date_format(ANY_VALUE(created_at), '%Y-%b-%d') as created_at, <br>
                                date_format(ANY_VALUE(proxy_date), '%Y-%b-%d') as proxy_date, <br>
                                ANY_VALUE(linked_mainaudit_id) AS linked_mainaudit_id, <br>
 <br>
                                ANY_VALUE(t1.linked_mainaudit_id) AS answer_update_audit_id, <br>
 <br>
                                ANY_VALUE(section_repeat_id) AS section_repeat_id, <br>
                                ANY_VALUE(user_id) AS user_id, <br>
                                 <br>
MAX(CASE WHEN question_id = 1335 THEN answer END) AS `BMR_Checklist`, <br>
MAX(CASE WHEN question_id = 1335 THEN question_option_id END) AS `BMR_Checklist_id`, <br>
MAX(CASE WHEN question_id = 1336 THEN answer END) AS `new_answer`, <br>
MAX(CASE WHEN question_id = 1337 THEN answer END) AS `Select_Date` <br>
                                FROM `fvf_combined` <br>
                                WHERE main_form_id = 203 AND deleted_at='0000-00-00 00:00:00' <br>
                                GROUP BY audit_id <br>
                            ) <br>
                            SELECT * FROM `BMR___QA`  <br>
where audit_id = {audit_id} ; <br>
''' <br>
 <br>
 <br>
# Data is captured from the query executer function. <br>
audit_data = ManEx_query_executor.call_runitme_data(query, rows = 1) <br>
 <br>
 <br>
 <br>
# This function will update the value of new_answer to field_id 1137 (which is Select_Date in this case) <br>
ManEx.answer_update_in_an_audit( <br>
    query_result = audit_data, <br>
    form_id = 203,  <br>
    field_id = 1337 <br>
) <br>
</td>
<td>This sample takes data from a just filled form <br>
    & update the answer for a given field<br>
</td>
</tr>




<tr>
<td>Create a schedule</td>
<td>
# Write Query from the query builder to get all the data from the previous form.  <br>
# This data will be dynamically extracted from a form which is previously Filled  <br>
# and the answer will serve as a schedule details for the specified form. <br>
 <br>
 <br>
query = f''' <br>
WITH `Scheduling_a_Form` AS ( <br>
    SELECT <br>
    fvf_main_audit_id AS reference_audit_id, <br>
    MAX(CASE WHEN question_id = 157276 THEN question_option_id END) AS `form_id_to_be_scheduled`, <br>
    MAX(CASE WHEN question_id = 157277 THEN answer END) AS `start_date`, <br>
    MAX(CASE WHEN question_id = 157278 THEN answer END) AS `end_date`, <br>
    MAX(CASE WHEN question_id = 157279 THEN answer END) AS `user_name_to_schedule_form`, <br>
    MAX(CASE WHEN question_id = 157279 THEN fvf_main_field_option_id END) AS `users_to_be_scheduled` <br>
    FROM form_via_form_main_audit_answers AS t1 <br>
    WHERE fvf_main_form_id = 8842 AND deleted_at = 0 <br>
    GROUP BY fvf_main_audit_id <br>
) <br>
SELECT * FROM `Scheduling_a_Form`  <br>
WHERE reference_audit_id = {audit_id}; <br>
''' <br>
 <br>
 <br>
# Data is captured from the query executer function. <br>
audit_data = ManEx_query_executor.call_runitme_data(query, rows = 1) <br>
 <br>
 <br>
# Creation of scheduled dict for passing to schedule creation function <br>
schedule_dict = { <br>
"Schedule to be performed by" : audit_data['user_name_to_schedule_form'] <br>
} <br>
 <br>
 <br>
# Creating a schedule using creator function <br>
ManEx.create_schedule( <br>
    audit_data,  <br>
    bot_user_id = 1,  <br>
    frequency = "end_date-start_date",  <br>
    multiple_audit= "No",  <br>
    static_schedule_user_ids = "7986",  <br>
    start_date = None,  <br>
    end_date = None,  <br>
    reference_audit_id = None,  <br>
    schedule_json= schedule_dict <br>
    ) <br>
</td>
<td>
Create schedule based on an audit from a form. <br>
Make sure that the form has all the relevant details to create schdedule.
</td>
</tr>




<tr>
<td>Excel Upload to data_model</td>
<td>
# Write Query from the query builder to get all the data from the previous form.  <br>
# This data will be dynamically extracted from a form which is previously Filled  <br>
# and the answer will serve as data for inserting into data model table. <br>
 <br>
query = f''' <br>
WITH `Excel_Upload` AS (
SELECT <br>
audit_id AS audit_id, <br>
audit_id AS answer_update_audit_id, <br>
MAX(CASE WHEN question_id = 157311 THEN answer END) AS `excel_path` <br>
FROM `fvf_combined` AS t1 <br>
WHERE fvf_main_form_id = 8850 AND deleted_at = 0 <br>
GROUP BY audit_id <br>
) <br>
SELECT * FROM `Excel_Upload`  <br>
WHERE audit_id = {audit_id}; <br>
''' <br>
 <br>
audit_data = ManEx_query_executor.call_runitme_data(query, rows = 1) <br>
 <br>
headers_column = { <br>
"first_name" : "first_name", <br>
"last_name" : "last_name", <br>
"employee_id" : "employee_id", <br>
"company_name": "company_name", <br>
"date_of_joining": "date_of_joining" <br>
 <br>
} <br>
 <br>
ManEx.upload_excel_to_table(  <br>
    query_result = audit_data,  <br>
    table = "data_model_1",  <br>
    column_mapping = headers_column <br>
    ) <br>
</td>
<td>This sample takes excel sheet from a just filled form <br>
    & submit the data into data_model<br>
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
