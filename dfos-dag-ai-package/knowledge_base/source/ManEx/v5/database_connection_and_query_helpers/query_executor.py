"""SQL helpers used by compiler DAGs to run frontend queries."""

import pymysql
import re


class query_executor:
    def __init__(self, connection):
        """
        Initialize DFOSBasicUtil with a database connection.
        Args:
            connection: Active pymysql connection object.
        """
        self.connection = connection
    
    @staticmethod
    def normalize_query(query: str) -> str:
        """Replace custom '?_?' placeholders with %s (PyMySQL style)."""
        # return re.sub(r'\?_\?', '%s', query)
        # or: 
        return query.replace('?_?', '%s')   # simplest & fastest

    def call_runitme_data(self, query: str,  rows = "all"):
        '''
        Executes a SQL query with provided variables using the given database connection
        and returns the result as JSON.

        Returns:
            str: JSON string of the executed query result.
                Returns {"error": "..."} if an error occurs.
        '''
        try:

            # 1) ensure autocommit and fresh snapshot
            try:
                self.connection.autocommit(True)
            except Exception:
                pass
            
            query = self.normalize_query(query)

            with self.connection.cursor(pymysql.cursors.DictCursor) as cur:

                # 2) make the session read committed (once per session is fine)
                cur.execute("SET SESSION TRANSACTION ISOLATION LEVEL READ COMMITTED;")
                # 3) if a transaction is open, end it so the next SELECT sees new data
                cur.execute("ROLLBACK;")

                cur.execute(query)
                result = cur.fetchall()

                print("Query executed successfully, fetched data -> ", result)

                result_ans = []

                if rows == "all":
                    return result
                elif int(rows) ==1:
                    return result[0]
                elif int(rows):
                    for ele in range(0,int(rows)):
                        result_ans.append(result[ele])
                    
                    return result_ans

        except Exception as e:
            print(f"Error occurred for function call_runitme_data: {e}")
            return [{"error": str(e)}]

    def call_save_data(self, query: str) -> list:
        '''
        Executes a SQL query using the given database connection
        and returns the result as JSON.

        Returns:
            str: JSON string of the executed query result.
                Returns {"error": "..."} if an error occurs.
        '''

        query = self.normalize_query(query)

        try:
            with self.connection.cursor(pymysql.cursors.DictCursor) as cur:
                cur.execute(query, )
                result = cur.fetchall()

                print("Query executed successfully, fetched data -> ", result)
                return result
        except Exception as e:
            print(f"Error occurred for function call_runitme_data: {e}")
            return [{"error": str(e)}]
    
    def email_ids_from_form_ids(self, form_id):
        try:
            cur = self.connection.cursor()
            
            email = ""

            if isinstance(form_id, int) or isinstance(form_id, str):
                sql_query = '''
                    SELECT forms.assigned_users
                    FROM form_via_form_main_forms AS forms
                    WHERE forms.deleted_at = 0 AND forms.fvf_main_form_id = %s;
'''
                cur.execute(sql_query, (form_id,))
                result = cur.fetchall()

                assigned_users = [int(tag.strip()) for tag in result[0][0].split(",") if tag.strip()]

                i= 0

                for users in assigned_users:
                    sql_query = '''
                    SELECT u.email
                    FROM users AS u
                    WHERE u.deleted_at = 0 AND u.user_id = %s;
'''
                    cur.execute(sql_query, (users,))
                    val = cur.fetchall()
                    if val:
                        if i == 0:
                            email = val[0][0]
                            i+=1
                        else:
                            email = email + "," + val[0][0]
                    else:
                        print("User Id does not exit:- ", users)
                
                print("Email Ids are :- ", email)
                return email
            elif isinstance(form_id, list):
                
                for forms in form_id:
                    
                    forms = int(forms)

                    sql_query = '''
                    SELECT forms.assigned_users
                    FROM form_via_form_main_forms AS forms
                    WHERE forms.deleted_at = 0 AND forms.fvf_main_form_id = %s;
'''
                    cur.execute(sql_query, (forms,))
                    result = cur.fetchall()

                    assigned_users = [int(tag.strip()) for tag in result[0][0].split(",") if tag.strip()]

                    i= 0

                    for users in assigned_users:
                        sql_query = '''
                                SELECT u.email
                                FROM users AS u
                                WHERE u.deleted_at = 0 AND u.user_id = %s;
'''
                        cur.execute(sql_query, (users,))
                        val = cur.fetchall()
                        if val:
                            if i == 0:
                                email = val[0][0]
                                i+=1
                            else:
                                email = email + "," + val[0][0]
                        else:
                            print("User Id does not exit:- ", users)
            elif isinstance(form_id, dict):
                for next_form, assigned_users in form_id.items():
                    for users in str(assigned_users).split(","):
                        users = int(users)

                        sql_query = '''
                            SELECT u.email
                            FROM users AS u
                            WHERE u.deleted_at = 0 AND u.user_id = %s;
                        '''
                        cur.execute(sql_query, (users,))
                        val = cur.fetchall()
                        if val:
                            if i == 0:
                                email = val[0][0]
                                i+=1
                            else:
                                email = email + "," + val[0][0]
                        else:
                            print("User Id does not exit:- ", users)
                
            print("Email Ids are :- ", email)
            return email  
        
        except Exception as e:
            print("Error occured in the function email_ids_from_form_ids :- ",e)
            raise
    
    def users_func(self, user_id):
        try:
            cur = self.connection.cursor()

            def _extract_ids(obj):
                """Return a list[int] from obj (int|str|list|dict). Silently skips junk."""
                out = []

                if obj is None:
                    return out

                # int -> [int]
                if isinstance(obj, int):
                    return [obj]

                # str -> split by comma
                if isinstance(obj, str):
                    for part in obj.split(","):
                        p = part.strip()
                        if p.isdigit():
                            out.append(int(p))
                    return out

                # list -> flatten each element recursively
                if isinstance(obj, list):
                    for el in obj:
                        out.extend(_extract_ids(el))
                    return out

                # dict -> look for common keys
                if isinstance(obj, dict):
                    # single id
                    if "user_id" in obj:
                        out.extend(_extract_ids(obj["user_id"]))
                    # plural / alternative inputs
                    for k in ("user_ids", "filter_user_ids"):
                        if k in obj:
                            out.extend(_extract_ids(obj[k]))
                    return out

                # anything else -> ignore
                return out

            # Normalize into unique int list (preserve order)
            raw_ids = _extract_ids(user_id)
            seen = set()
            user_ids = []
            for uid in raw_ids:
                if isinstance(uid, int) and uid not in seen:
                    seen.add(uid)
                    user_ids.append(uid)

            if not user_ids:
                print("No valid user IDs provided.")
                return {}

            placeholders = ",".join(["%s"] * len(user_ids))
            sql_query = f"""
                SELECT us.user_id, us.email
                FROM users AS us
                WHERE us.user_id IN ({placeholders})
                AND (us.deleted_at = '0000-00-00 00:00:00' OR us.deleted_at IS NULL);
            """

            cur.execute(sql_query, tuple(user_ids))
            result = cur.fetchall()

            # Return {user_id: email}
            return ", ".join([row[1] for row in result])

        except Exception as e:
            print(f"Error occurred in the func => users_func: {e}")
            raise

    
    def user_ids_email_from_department_id(self, query_result):
        try:
            cur = self.connection.cursor()  # keep your original cursor style

            area_ids = []

            # extract area ids (keeps your original logic)
            if isinstance(query_result, list):
                for row in query_result:
                    for key, value in row.items():
                        if key == "email_from_department_id" or key == "email_from_area_id":
                            area_ids.append(value)
            elif isinstance(query_result, dict):
                for key, value in query_result.items():
                    if key == "email_from_department_id" or key == "email_from_area_id":
                        area_ids.append(value)

            # ---- FIX: area_ids is a list of strings (maybe comma-separated). Normalize to ints ----
            # e.g. area_ids could be ["5,7", "9"] or ["5","7","9"]
            if not area_ids:
                return {}, ""  # no area ids found

            # flatten & convert to unique ints
            all_area_ids = []
            for tag in area_ids:
                if tag is None:
                    continue
                # ensure we treat tag as str
                for part in str(tag).split(","):
                    part = part.strip()
                    if part:
                        all_area_ids.append(int(part))
            all_area_ids = list(dict.fromkeys(all_area_ids))  # preserve order + dedupe

            if not all_area_ids:
                return {}, ""

            # ---- Step 1: get user_ids from user_areas ----
            placeholders = ",".join(["%s"] * len(all_area_ids))
            sql_query = f'''
                SELECT DISTINCT ua.user_id
                FROM user_areas AS ua
                WHERE ua.area_id IN ({placeholders}) AND (ua.deleted_at = 0 OR ua.deleted_at IS NULL);
            '''
            cur.execute(sql_query, tuple(all_area_ids))
            rows = cur.fetchall()
            # rows will be a list of tuples if using default cursor; extract user_ids
            user_ids = [r[0] for r in rows] if rows else []

            if not user_ids:
                return {}, ""

            # ---- Step 2: fetch user details ----
            placeholders = ",".join(["%s"] * len(user_ids))
            sql_users = f'''
                SELECT DISTINCT user_id, email, firstname, lastname
                FROM users
                WHERE user_id IN ({placeholders}) AND deleted_at = 0;
            '''
            cur.execute(sql_users, tuple(user_ids))
            users_rows = cur.fetchall()  # list of tuples like (user_id, email, firstname, lastname)

            # Build dictionary and email list
            user_dict = {}
            email_list = []
            for r in users_rows:
                # r may be (user_id, email, firstname, lastname)
                uid = r[0]
                email = r[1] or ""
                firstname = (r[2] or "").strip()
                lastname = (r[3] or "").strip()
                user_name = (firstname + " " + lastname).strip()
                user_dict[uid] = {"user_name": user_name, "email": email}
                if email:
                    email_list.append(email)

            email_string = ", ".join(email_list)

            return user_dict, email_string

        except Exception as e:
            print(f"Error occurred in the func => users_func: {e}")
            raise
    
    def fetch_user_ids(self, query_result, basis = None, static_value = None):

        try:
            cur = self.connection.cursor()


            if basis.lower() == "area" or basis.lower() == "department":

                area_ids = []

                if isinstance(query_result, list):
                        for row in query_result:
                            for key, value in row.items():
                                if key == "user_from_department" or key == "user_from_area":
                                    area_ids.append(value)
                elif isinstance(query_result, dict):
                    for key, value in query_result.items():
                        if key == "user_from_department" or key == "user_from_area":
                            area_ids.append(value)

                if static_value is not None:

                    if isinstance(static_value, list):
                        area_ids.extend(static_value)
                    else:
                        # if it's int or string (e.g. "12,322,44")
                        for part in str(static_value).split(","):
                            part = part.strip()
                            if part:
                                area_ids.append(int(part))
    
                # e.g. area_ids could be ["5,7", "9"] or ["5","7","9"]
                if not area_ids:
                    print("Error:- No Area or department found!!!")
                    raise  # no area ids found

                # flatten & convert to unique ints
                all_area_ids = []
                for tag in area_ids:

                    if tag is None:
                        continue

                    # ensure we treat tag as str
                    for part in str(tag).split(","):
                        part = part.strip()
                        if part:
                            all_area_ids.append(int(part))
                all_area_ids = list(dict.fromkeys(all_area_ids))  # preserve order + dedupe

                if not all_area_ids:
                    print("Error:- No Area or department found!!!")
                    raise  # no area ids found

                # ---- Step 1: get user_ids from user_areas ----
                placeholders = ",".join(["%s"] * len(all_area_ids))

                sql_query = f'''
                    SELECT DISTINCT ua.user_id
                    FROM user_areas AS ua
                    WHERE ua.area_id IN ({placeholders}) AND (ua.deleted_at = 0 OR ua.deleted_at IS NULL);
                '''

                with self.connection.cursor(pymysql.cursors.DictCursor) as cur:
                    cur.execute(sql_query, all_area_ids)
                    result = cur.fetchall()

                    print("User ids with the area_id given executed successfully, fetched data -> ", result)
                    return result

        except Exception as e:
            print(f"Error occurred in the func => fetch_user_ids: {e}")
            raise
            
    def filter_user_ids(self, query_result, basis=None, value=None, static_user_ids=None):
        try:
            user_basis_dict = {
                "user_role": {"approver": 5},
            }

            query_user_ids = []

            # ----------------------------
            # 🧩 1️⃣ Extract user IDs from query_result (handles all formats)
            # ----------------------------
            if isinstance(query_result, list):
                # Case 1: list of dicts
                if all(isinstance(row, dict) for row in query_result):
                    for row in query_result:
                        # Accept either key 'filter_user_ids' or 'user_id'
                        if "filter_user_ids" in row:
                            query_user_ids.append(row["filter_user_ids"])
                        elif "user_id" in row:
                            query_user_ids.append(row["user_id"])
                # Case 2: simple list of IDs
                elif all(isinstance(row, (int, str)) for row in query_result):
                    query_user_ids.extend(query_result)

            elif isinstance(query_result, dict):
                # single dict input
                if "filter_user_ids" in query_result:
                    query_user_ids.append(query_result["filter_user_ids"])
                elif "user_id" in query_result:
                    query_user_ids.append(query_result["user_id"])

            # ----------------------------
            # 🧩 2️⃣ Merge with static_user_ids
            # ----------------------------
            if static_user_ids is not None:
                if isinstance(static_user_ids, list):
                    query_user_ids.extend(static_user_ids)
                else:
                    for part in str(static_user_ids).split(","):
                        p = part.strip()
                        if p:
                            query_user_ids.append(p)

            # ----------------------------
            # 🧩 3️⃣ Flatten and normalize IDs to ints
            # ----------------------------
            flat_ids = []
            for item in query_user_ids:
                if isinstance(item, list):
                    flat_ids.extend(item)
                else:
                    for part in str(item).split(","):
                        p = part.strip()
                        if p.isdigit():
                            flat_ids.append(int(p))

            # Remove duplicates while keeping order
            seen = set()
            query_user_ids = []
            for uid in flat_ids:
                if uid not in seen:
                    seen.add(uid)
                    query_user_ids.append(uid)

            # ----------------------------
            # 🧩 4️⃣ Guard: if empty, stop
            # ----------------------------
            if not query_user_ids:
                print("⚠️ No user_ids found to filter.")
                return []

            # ----------------------------
            # 🧩 5️⃣ Handle basis / value mapping
            # ----------------------------
            basis_key = (basis or "").lower()
            inner_dict = user_basis_dict.get(basis_key)
            if not inner_dict:
                print("⚠️ Unsupported basis. Available:", list(user_basis_dict.keys()))
                return []
            
            placeholders = ",".join(["%s"] * len(query_user_ids))

            val_key = (value or "").lower()
            if val_key in inner_dict:
                value_id = inner_dict[val_key]
                print(f"value_id: {value_id}")
                if val_key == "approver":
                    print("This is for approver logic")

                    sql_query = f'''
                SELECT DISTINCT user_id
                FROM users
                WHERE user_id IN ({placeholders}) AND deleted_at = 0 and user_type = "Approver";
            '''

            else:
                print(f"⚠️ Value '{value}' not found in {list(inner_dict.keys())}")
                return []

            # ----------------------------
            # 🧩 6️⃣ Execute query
            # ----------------------------

            with self.connection.cursor(pymysql.cursors.DictCursor) as cur:
                cur.execute(sql_query, query_user_ids)
                result = cur.fetchall()

            print("✅ User IDs fetched successfully:", result)
            return result

        except Exception as e:
            print(f"❌ Error occurred in the func => filter_user_ids: {e}")
            return []
