<?php

class IOTModel extends CI_Model
{
    protected $table_departments = "departments";
    protected $table_locations = "locations";
    protected $table_ank_tags = "ank_tags";

    function fieldList($table_name = "")
    {

        if ($this->db->table_exists($table_name)) {
            $fields = $this->db->list_fields($table_name);
            return $fields;
        } else {
            return false;
        }
    }
    function dataList($array_arg = array())
    {
        if ($this->db->table_exists($array_arg['table_name'])) {
            //$this->db->select("*");
            // if($array_arg['fromdate'] && $array_arg['todate']){
            //     $this->db->where("(DATE(created_at) BETWEEN '".$array_arg['fromdate']."' AND '".$array_arg['todate']."')");
            // }
            if (isset($array_arg['todate']) && $array_arg['todate'] != '' && isset($array_arg['fromdate']) && $array_arg['fromdate'] != '') {
                if (isset($array_arg['startHour']) && $array_arg['startHour'] != '') {
                    $this->db->where("DATE_FORMAT(created_at, '%Y-%m-%d %H') >=", $array_arg['fromdate'] . ' ' . $array_arg['startHour']);
                    $this->db->where("DATE_FORMAT(created_at, '%Y-%m-%d %H') <=", $array_arg['todate'] . ' ' . $array_arg['endHour']);
                } else {
                    $this->db->where("DATE(created_at) >=", $array_arg['fromdate']);
                    $this->db->where("DATE(created_at) <=", $array_arg['todate']);
                }

                if (strtotime($array_arg['fromdate']) != strtotime($array_arg['todate'])) {
                    if (isset($array_arg['selected']) && count($array_arg['selected']) > 0) {
                        $sel = 'id, shift, shift_date, shift_hour, created_at, limit_tag, limit_value, limit_count, total_count, Target, remark, ';
                        foreach ($array_arg['selected'] as $key => $value) {
                            if ($key != 0) {
                                $sel .= ', ';
                            }
                            $sel .= "SUM(" . $value . ") as " . $value;
                        }
                        $this->db->select($sel);
                        $this->db->group_by('shift_date');
                    }
                }
            } else {
                if (isset($array_arg['todate']) && $array_arg['todate'] != '') {
                    $this->db->where("DATE(created_at)", $array_arg['todate']);
                }
            }


            $this->db->order_by("created_at", "desc");
            $res = $this->db->get($array_arg['table_name']);
            // echo $this->db->last_query();die();
            if ($res->num_rows() > 0) {
                return $res->result_array();
            } else {
                return array();
            }
        } else {
            return false;
        }
    }
    public function getLocationList($company_id)
    {
        $this->db->select('la.*,pl.plant_name,dpt.department_name');
        $this->db->from($this->table_locations . " la");
        $this->db->join("departments dpt", 'la.department_id = dpt.department_id', 'left');
        $this->db->join("plants pl", 'dpt.plant_id = pl.plant_id', 'left');
        $this->db->where("la.deleted_at", "0000-00-00 00:00:00");
        if (!empty($company_id) && $company_id > 0) {
            $this->db->where("la.company_id", $company_id);
            // $this->db->limit(1);
        }
        // $this->db->where("la.location_id","1010");
        $this->db->where("la.compatibility_status", "1");
        $this->db->group_by("la.location_id");
        $this->db->order_by("la.created_at", "DESC");
        $res = $this->db->get($this->table_locations);
        if ($res->num_rows() > 0) {
            return $res->result();
        } else {
            return false;
        }
    }
    public function getBooleanKpi($resource_id = 0, $group_id = 0, $topfill = "")
    {
        $this->db->select('*');
        // $this->db->select('bk.*,dt.tag_operator,dt.tag_value as boolean_val,dt.tag_color');
        $this->db->from('tbl_tag_boolean_kpi');
        // $this->db->join("tbl_ank_tag_boolean_type dt", 'dt.tag_id = bk.tag_id');
        $this->db->where("deleted_at", "0000-00-00 00:00:00");
        $this->db->where("resource_id", $resource_id);
        if (!empty($group_id) && $group_id > 0) {

            $this->db->where("group_id", $group_id);
        } else {
            $this->db->where("(group_id is null OR group_id = 0 )");
        }
        if (!empty($topfill)) {
            $this->db->where("topfill", $topfill);
        }
        $this->db->group_by("tag_id");
        $this->db->order_by("kpi_order", "asc");
        $res = $this->db->get();
        // echo $this->db->last_query();exit();
        if ($res->num_rows() > 0) {
            return $res->result();
        } else {
            return false;
        }
    }
    public function getBooleanKpiLabelNew($resource_id = 0, $group_id = 0)
    {
        $this->db->select('bk.*');
        // $this->db->select('bk.*,dt.tag_operator,dt.tag_value as boolean_val,dt.tag_color');
        $this->db->from('tbl_boolean_tag_kpi as bk');
        // $this->db->join("tbl_ank_tag_boolean_type dt", 'dt.tag_id = bk.tag_id');
        $this->db->where("bk.deleted_at", "0000-00-00 00:00:00");
        $this->db->where("bk.resource_id", $resource_id);
        $this->db->where("bk.kpi_status", "1");
        if (!empty($group_id) && $group_id > 0) {

            $this->db->where("bk.group_id", $group_id);
        } else {
            $this->db->where("(bk.group_id is null OR bk.group_id = 0)");
        }
        // $this->db->group_by("bk.tag_id");
        $this->db->order_by("bk.kpi_order", "asc");
        $res = $this->db->get();
        if ($res->num_rows() > 0) {
            return $res->result();
        } else {
            return false;
        }
    }
    public function getSPCKpiList($resource_id = 0, $group_id = 0, $report_type = "kpi")
    {
        $this->db->select('sp.*');
        $this->db->from('tbl_spc_report_label as sp');
        $this->db->where("sp.deleted_at", "0000-00-00 00:00:00");
        $this->db->where("sp.resource_id", $resource_id);
        if (!empty($group_id) && $group_id > 0) {
            $this->db->where("sp.group_id", $group_id);
        } else {
            $this->db->where("sp.group_id is null OR sp.group_id = 0");
        }
        $this->db->where("sp.spc_status", "1");
        $this->db->where("sp.report_type", $report_type);
        $this->db->order_by("sp.created_at", "DESC");
        $res = $this->db->get();
        if ($res->num_rows() > 0) {
            return $res->result();
        } else {
            return false;
        }
    }
    public function getSDRoute($table, $select, $formdate, $todate)
    {
        $columnsList = $this->fieldList($table);
        if (!empty($columnsList) &&  is_array($columnsList) && in_array($select, $columnsList)) {
            if ($formdate != "" && $todate != '') {
                $sql = "SELECT round(SQRT(SUM(" . $select . ")),2) as sd  FROM " . $table . " where date(shift_date) between '" . $formdate . "' and '" . $todate . "';";
            } else {
                $sql = "SELECT round(SQRT(SUM(" . $select . ")),2) as sd  FROM " . $table;
            }
            $res = $this->db->query($sql);
            if ($res->num_rows() > 0) {
                return $res->row()->sd;
            } else {
                return false;
            }
        } else {
            return false;
        }
    }
    public function getMEAN($table, $select, $formdate, $todate)
    {

        $columnsList = $this->fieldList($table);
        if (!empty($columnsList) && is_array($columnsList) && in_array($select, $columnsList)) {
            if ($formdate != "" && $todate != "") {
                $sql = "SELECT round(AVG(" . $select . "),2) as mean  FROM " . $table . "  where date(shift_date) between '" . $formdate . "' and '" . $todate . "';";
            } else {
                $sql = "SELECT round(AVG(" . $select . "),2) as mean  FROM " . $table;
            }
            $res = $this->db->query($sql);
            if ($res->num_rows() > 0) {
                return $res->row()->mean;
            } else {
                return false;
            }
        } else {
            return false;
        }
    }
    public function getAVGofTags($table, $select, $fromdate, $todate)
    {
        $columnsList = $this->fieldList($table);
        if (!empty($columnsList) && is_array($columnsList) && in_array($select, $columnsList)) {
            $sql = "SELECT round(AVG(" . $select . "),2) as average FROM " . $table . " WHERE timestamp(created_at) BETWEEN '" . $fromdate . "' AND '" . $todate . "';";
            // echo $sql;exit;
            $res = $this->db->query($sql);

            if ($res->num_rows() > 0) {
                return $res->row()->average;
            } else {
                return false;
            }
        } else {
            return false;
        }
    }
    public function getSumOfCountrTag($table, $select, $fromdate, $todate)
    {
        $columnsList = $this->fieldList($table);
        if (!empty($columnsList) && is_array($columnsList) && in_array($select, $columnsList)) {
            $sql = "SELECT sum(" . $select . ") as counter_sum FROM " . $table . " WHERE timestamp(created_at) BETWEEN '" . $fromdate . "' AND '" . $todate . "';";
            // echo $sql;exit;
            $res = $this->db->query($sql);

            if ($res->num_rows() > 0) {
                return $res->row()->counter_sum;
            } else {
                return false;
            }
        } else {
            return false;
        }
    }
    public function getTags($table, $fieldname, $id, $type = "analog")
    {
        $tablename = 'table_' . $table;
        $this->db->where($fieldname, $id);
        $this->db->where("parameter_name", $type);
        $res = $this->db->get($this->$tablename)->row();
        return $res;
    }
    public function lastDataRow($table = "", $select = "", $todate = "")
    {
        $columnsList = $this->fieldList($table);
        if (!empty($columnsList) && is_array($columnsList) && in_array($select, $columnsList)) {
            $this->db->select($select);
            if ($todate != '') {
                $this->db->where('date(created_at)', $todate);
            }
            $this->db->order_by("id", "desc");
            $this->db->limit(1);
            $res =  $this->db->get($table);
            if ($res->num_rows() > 0) {
                return $res->row()->$select;
            } else {
                return false;
            }
        } else {
            return false;
        }
    }
    public function getTagList($resource_id = 0)
    {

        $this->db->select('*');
        $this->db->where("deleted_at", "0000-00-00 00:00:00");
        $this->db->where("resource_id", $resource_id);
        $this->db->where("parameter_name", "counter");
        $this->db->order_by("created_at", "DESC");
        $res = $this->db->get($this->table_ank_tags);
        if ($res->num_rows() > 0) {
            return $res->result();
        } else {
            return false;
        }
    }
    public function getLastHourData($table = "", $select = "", $graph_type = "", $limit = "24", $selected_date = "", $table_type = "dashboard")
    {
        $columnsList = $this->fieldList($table);

        if (!empty($columnsList) && is_array($columnsList) &&  in_array($select, $columnsList)) {
            if (!empty($graph_type) && $graph_type == 'multiple') {
                if ($table_type == "dashboard") {

                    $sql = "(SELECT " . $select . " as tdata,created_at,shift_hour,shift_hour as x_axis FROM " . $table;
                    if (!empty($selected_date) && $selected_date != '') {
                        $sql .= " where DATE(shift_date) = '" . $selected_date . "'";
                    }
                    $sql .= " order by x_axis desc limit " . $limit . ")ORDER BY x_axis;";
                } else {
                    $sql = "(SELECT " . $select . " as tdata,created_at,time_format(time(created_at),'%H:%i') as x_axis FROM " . $table;
                    if (!empty($selected_date) && $selected_date != '') {
                        $sql .= " where DATE(created_at) = '" . $selected_date . "'";
                    }
                    $sql .= " order by time(x_axis) desc limit " . $limit . ")ORDER BY time(x_axis);";
                }
            } else {
                if ($table_type == "dashboard") {
                    $sql = "(SELECT " . $select . " as tdata,created_at,shift_hour as x_axis FROM " . $table;
                    if (!empty($selected_date) && $selected_date != '') {
                        $sql .= " where DATE(shift_date) = '" . $selected_date . "'";
                    }

                    $sql .= " order by x_axis desc limit " . $limit . ")ORDER BY x_axis;";
                } else {
                    $sql = "(SELECT " . $select . " as tdata,created_at,time_format(time(created_at),'%H:%i') as x_axis FROM " . $table;
                    if (!empty($selected_date) && $selected_date != '') {
                        $sql .= " where DATE(created_at) = '" . $selected_date . "'";
                    }
                    $sql .= " order by time(x_axis) desc limit " . $limit . ")ORDER BY time(x_axis);";
                }
            }
            // if($table_type == 'test'){

            //     echo $sql;exit;
            // }
            $res = $this->db->query($sql);
            if ($res->num_rows() > 0) {
                return $res->result();
            } else {
                return false;
            }
        } else {
            return false;
        }
    }
    public function dashboardTableData($post = array())
    {
        $columnsList = $this->fieldList($post['table']);
        if (!empty($columnsList) && is_array($columnsList) && in_array($post['select'], $columnsList)) {
            if (!empty($post['graph_type']) && $post['graph_type'] == 'multiple') {
                if (isset($post['x_axis']) && $post['x_axis'] == 'datetime') {
                    $sql = "(SELECT " . $post['select'] . " as tdata,created_at,shift_hour,concat(DATE(shift_date),' ',shift_hour,':00') as x_axis,remark FROM " . $post['table'];
                } else {
                    $sql = "(SELECT " . $post['select'] . " as tdata,created_at,shift_hour,shift_hour as x_axis,remark FROM " . $post['table'];
                }
                if (!empty($post['fromdate']) && $post['fromdate'] != '' && !empty($post['todate']) && $post['todate'] != '') {
                    $sql .= " where (DATE(shift_date) BETWEEN '" . $post['fromdate'] . "' AND '" . $post['todate'] . "') ";
                } else if (!empty($post['timewise']) && $post['timewise'] != '') {
                    $datetoday = date('Y-m-d');
                    $current_hour = date('H');
                    if ($post['timewise'] == '1') {
                        if ($current_hour >= 1) {
                            $tohours = $current_hour - 1;
                            $hours_sql = " and shift_hour between " . $tohours . " and " . $current_hour;
                        } else {
                            $hours_sql = " and shift_hour between 0 and 1";
                        }
                        $sql .= " where date(shift_date) = '" . $datetoday . "' " . $hours_sql;
                    } else if ($post['timewise'] == '3') {
                        if ($current_hour >= 3) {
                            $tohours = $current_hour - 3;
                            $hours_sql = " and shift_hour between " . $tohours . " and " . $current_hour;
                        } else {
                            $hours_sql = " and shift_hour between 0 and 3";
                        }
                        $sql .= " where date(shift_date) = '" . $datetoday . "'" . $hours_sql;
                    } else if ($post['timewise'] == '12') {
                        if ($current_hour >= 12) {
                            $tohours = $current_hour - 12;
                            $hours_sql = " and shift_hour between " . $tohours . " and " . $current_hour;
                        } else {
                            $hours_sql = " and shift_hour between 0 and 12";
                        }
                        $sql .= " where date(shift_date) = '" . $datetoday . "'" . $hours_sql;
                    }
                    // if($post['timewise'] == '1'){
                    //     $sql .= " where created_at > DATE_ADD(NOW(), INTERVAL -1 HOUR) ";
                    // }else if($post['timewise'] == '3'){
                    //     $sql .= " where created_at > DATE_ADD(NOW(), INTERVAL -3 HOUR) ";
                    // }else if($post['timewise'] == '12'){
                    //     $sql .= " where created_at > DATE_ADD(NOW(), INTERVAL -12 HOUR) ";
                    // }
                }
                if (isset($post['x_axis']) && $post['x_axis'] == 'datetime') {
                    $sql .= " order by cast(x_axis as datetime) desc ";
                } else {
                    $sql .= " order by x_axis desc ";
                }
                if (!empty($post['limit']) && $post['limit'] != '') {
                    $sql .= " limit " . $post['limit'] . " ";
                }
                if (isset($post['x_axis']) && $post['x_axis'] == 'datetime') {
                    // $sql .= ")ORDER BY x_axis;";
                    $sql .= ")ORDER BY cast(x_axis as datetime);";
                } else {
                    $sql .= ")ORDER BY x_axis;";
                }
            } else {
                if (isset($post['x_axis']) && $post['x_axis'] == 'datetime') {
                    $sql = "(SELECT " . $post['select'] . " as tdata,created_at,concat(DATE(shift_date),' ',shift_hour,':00') as x_axis,remark FROM " . $post['table'];
                } else {
                    $sql = "(SELECT " . $post['select'] . " as tdata,created_at,shift_hour as x_axis,remark FROM " . $post['table'];
                }
                if (!empty($post['fromdate']) && $post['fromdate'] != '' && !empty($post['todate']) && $post['todate'] != '') {
                    $sql .= " where (DATE(shift_date) BETWEEN '" . $post['fromdate'] . "' AND '" . $post['todate'] . "') ";
                } else if (!empty($post['timewise']) && $post['timewise'] != '') {
                    // $datetoday = date('Y-m-d',strtotime('2021-09-14'));
                    $datetoday = date('Y-m-d');
                    $current_hour = date('H');
                    if ($post['timewise'] == '1') {
                        if ($current_hour >= 1) {
                            $tohours = $current_hour - 1;
                            $hours_sql = " and shift_hour between " . $tohours . " and " . $current_hour;
                        } else {
                            $hours_sql = " and shift_hour between 0 and 1";
                        }
                        $sql .= " where date(shift_date) = '" . $datetoday . "' " . $hours_sql;
                    } else if ($post['timewise'] == '3') {
                        if ($current_hour >= 3) {
                            $tohours = $current_hour - 3;
                            $hours_sql = " and shift_hour between " . $tohours . " and " . $current_hour;
                        } else {
                            $hours_sql = " and shift_hour between 0 and 3";
                        }
                        $sql .= " where date(shift_date) = '" . $datetoday . "'" . $hours_sql;
                    } else if ($post['timewise'] == '12') {
                        if ($current_hour >= 12) {
                            $tohours = $current_hour - 12;
                            $hours_sql = " and shift_hour between " . $tohours . " and " . $current_hour;
                        } else {
                            $hours_sql = " and shift_hour between 0 and 12";
                        }
                        $sql .= " where date(shift_date) = '" . $datetoday . "'" . $hours_sql;
                    }
                }
                if (isset($post['x_axis']) && $post['x_axis'] == 'datetime') {
                    $sql .= " order by cast(x_axis as datetime) desc ";
                    // $sql .= " order by x_axis desc ";
                } else {
                    $sql .= " order by x_axis desc ";
                }
                if (!empty($post['limit']) && $post['limit'] != '') {
                    $sql .= " limit " . $post['limit'] . " ";
                }
                if (isset($post['x_axis']) && $post['x_axis'] == 'datetime') {
                    // $sql .= ")ORDER BY x_axis;";
                    $sql .= ")ORDER BY cast(x_axis as datetime);";
                } else {
                    $sql .= ")ORDER BY x_axis;";
                }
            }
            $res = $this->db->query($sql);
            // echo $this->db->last_query();exit();
            if ($res->num_rows() > 0) {
                return $res->result();
            } else {
                return false;
            }
        } else {
            return false;
        }
    }
    public function getLimitGraphData($post = array())
    {
        $columnsList = $this->fieldList($post['table']);
        if (!empty($columnsList) && is_array($columnsList) &&  in_array($post['select'], $columnsList)) {
            $sql = "(SELECT round((limit_count / total_count) * 100,2) as tdata,created_at,shift_hour as x_axis FROM " . $post['table'];
            if (!empty($post['fromdate']) && $post['fromdate'] != '' && !empty($post['todate']) && $post['todate'] != '') {
                $sql .= " where (DATE(shift_date) BETWEEN '" . $post['fromdate'] . "' AND '" . $post['todate'] . "') ";
            }
            $sql .= " order by x_axis desc)ORDER BY x_axis;";
            $res = $this->db->query($sql);
            if ($res->num_rows() > 0) {
                return $res->result();
            } else {
                return false;
            }
        } else {
            return false;
        }
    }
    public function rowTableData($post = array())
    {
        $columnsList = $this->fieldList($post['table']);
        if (!empty($columnsList) && is_array($columnsList) && in_array($post['select'], $columnsList)) {
            if (!empty($post['graph_type']) && $post['graph_type'] == 'multiple') {

                if (isset($post['x_axis']) && $post['x_axis'] == 'datetime') {
                    $sql = "(SELECT " . $post['select'] . " as tdata,created_at,concat(date(created_at),' ',time_format(time(created_at),'%H:%i')) as x_axis FROM " . $post['table'];
                } else {
                    $sql = "(SELECT " . $post['select'] . " as tdata,created_at,time_format(time(created_at),'%H:%i') as x_axis FROM " . $post['table'];
                }
                if (!empty($post['fromdate']) && $post['fromdate'] != '' && !empty($post['todate']) && $post['todate'] != '') {
                    $sql .= " where (DATE(created_at) BETWEEN '" . $post['fromdate'] . "' AND '" . $post['todate'] . "') ";
                } else if (!empty($post['timewise']) && $post['timewise'] != '') {
                    $datetoday = date('Y-m-d');
                    $current_hour = date('H');
                    if ($post['timewise'] == '1') {
                        if ($current_hour >= 1) {
                            $tohours = $current_hour - 1;
                            $hours_sql = " and hour(created_at) between " . $tohours . " and " . $current_hour;
                        } else {
                            $hours_sql = " and hour(created_at) between 0 and 1";
                        }
                        $sql .= " where date(created_at) = '" . $datetoday . "' " . $hours_sql;
                    } else if ($post['timewise'] == '3') {
                        if ($current_hour >= 3) {
                            $tohours = $current_hour - 3;
                            $hours_sql = " and hour(created_at) between " . $tohours . " and " . $current_hour;
                        } else {
                            $hours_sql = " and hour(created_at) between 0 and 3";
                        }
                        $sql .= " where date(created_at) = '" . $datetoday . "' " . $hours_sql;
                    } else if ($post['timewise'] == '12') {
                        if ($current_hour >= 12) {
                            $tohours = $current_hour - 12;
                            $hours_sql = " and hour(created_at) between " . $tohours . " and " . $current_hour;
                        } else {
                            $hours_sql = " and hour(created_at) between 0 and 12";
                        }
                        $sql .= " where date(created_at) = '" . $datetoday . "' " . $hours_sql;
                    }
                }
                if (isset($post['x_axis']) && $post['x_axis'] == 'datetime') {
                    $sql .= " order by cast(x_axis as datetime) desc ";
                } else {
                    $sql .= " order by x_axis desc ";
                }
                if (!empty($post['limit']) && $post['limit'] != '') {
                    $sql .= " limit " . $post['limit'] . " ";
                }
                if (isset($post['x_axis']) && $post['x_axis'] == 'datetime') {
                    $sql .= ")ORDER BY cast(x_axis as datetime);";
                } else {
                    $sql .= ")ORDER BY x_axis;";
                }
            } else {
                if (isset($post['x_axis']) && $post['x_axis'] == 'datetime') {
                    $sql = "(SELECT " . $post['select'] . " as tdata,created_at,concat(date(created_at),' ',time_format(time(created_at),'%H:%i')) as x_axis FROM " . $post['table'];
                } else {
                    $sql = "(SELECT " . $post['select'] . " as tdata,created_at,time_format(time(created_at),'%H:%i') as x_axis FROM " . $post['table'];
                }
                if (!empty($post['fromdate']) && $post['fromdate'] != '' && !empty($post['todate']) && $post['todate'] != '') {
                    $sql .= " where (DATE(created_at) BETWEEN '" . $post['fromdate'] . "' AND '" . $post['todate'] . "') ";
                } else if (!empty($post['timewise']) && $post['timewise'] != '') {
                    $datetoday = date('Y-m-d');
                    $current_hour = date('H');
                    if ($post['timewise'] == '1') {
                        if ($current_hour >= 1) {
                            $tohours = $current_hour - 1;
                            $hours_sql = " and hour(created_at) between " . $tohours . " and " . $current_hour;
                        } else {
                            $hours_sql = " and hour(created_at) between 0 and 1";
                        }
                        $sql .= " where date(created_at) = '" . $datetoday . "' " . $hours_sql;
                    } else if ($post['timewise'] == '3') {
                        if ($current_hour >= 3) {
                            $tohours = $current_hour - 3;
                            $hours_sql = " and hour(created_at) between " . $tohours . " and " . $current_hour;
                        } else {
                            $hours_sql = " and hour(created_at) between 0 and 3";
                        }
                        $sql .= " where date(created_at) = '" . $datetoday . "' " . $hours_sql;
                    } else if ($post['timewise'] == '12') {
                        if ($current_hour >= 12) {
                            $tohours = $current_hour - 12;
                            $hours_sql = " and hour(created_at) between " . $tohours . " and " . $current_hour;
                        } else {
                            $hours_sql = " and hour(created_at) between 0 and 12";
                        }
                        $sql .= " where date(created_at) = '" . $datetoday . "' " . $hours_sql;
                    }
                }
                if (isset($post['x_axis']) && $post['x_axis'] == 'datetime') {
                    $sql .= " order by cast(x_axis as datetime) desc ";
                } else {
                    $sql .= " order by x_axis desc ";
                }
                if (!empty($post['limit']) && $post['limit'] != '') {
                    $sql .= " limit " . $post['limit'] . " ";
                }
                if (isset($post['x_axis']) && $post['x_axis'] == 'datetime') {
                    $sql .= ")ORDER BY cast(x_axis as datetime);";
                } else {
                    $sql .= ")ORDER BY x_axis;";
                }
            }
            $res = $this->db->query($sql);
            if ($res->num_rows() > 0) {
                return $res->result();
            } else {
                return false;
            }
        } else {
            return false;
        }
    }
    public function getDateWiseTagSum($post = array())
    {
        $columnsList = $this->fieldList($post['table']);
        if (!empty($columnsList) && is_array($columnsList) && in_array($post['select'], $columnsList)) {
            $sql = "(SELECT sum(" . $post['select'] . ") as tdata,date(shift_date) as x_axis FROM  " . $post['table'];
            if (!empty($post['fromdate']) && $post['fromdate'] != '' && !empty($post['todate']) && $post['todate'] != '') {
                $sql .= " where (DATE(shift_date) BETWEEN '" . $post['fromdate'] . "' AND '" . $post['todate'] . "') ";
            } else if (!empty($post['timewise']) && $post['timewise'] != '') {
                if ($post['timewise'] == '1') {
                    $sql .= " where created_at > DATE_ADD(NOW(), INTERVAL -1 HOUR) ";
                } else if ($post['timewise'] == '3') {
                    $sql .= " where created_at > DATE_ADD(NOW(), INTERVAL -3 HOUR) ";
                } else if ($post['timewise'] == '12') {
                    $sql .= " where created_at > DATE_ADD(NOW(), INTERVAL -12 HOUR) ";
                }
            }

            $sql .= " group by shift_date order by date(shift_date) desc)order by date(x_axis) asc;";
            $res = $this->db->query($sql);
            if ($res->num_rows() > 0) {
                return $res->result();
            } else {
                return false;
            }
        } else {
            return false;
        }
    }
    public function getLastEigntHourData($table = "", $select = "")
    {
        $columnsList = $this->fieldList($table);
        if (!empty($columnsList) && is_array($columnsList) && in_array($select, $columnsList)) {
            $todate = date("Y-m-d");
            $hours = date('H');
            // $todate = '2021-07-20';
            $sql = "SELECT " . $select . " as tdata,shift_hour FROM " . $table . " where DATE(created_at) = '" . $todate . "' and shift_hour <= " . $hours . " order by created_at asc;";
            // $sql = "SELECT ".$select." as tdata FROM ".$table." where DATE(created_at) = '".$todate."' order by created_at asc;";
            $res = $this->db->query($sql);
            // echo $this->db->last_query();exit;
            if ($res->num_rows() > 0) {
                return $res->result();
            } else {
                return false;
            }
        } else {
            return false;
        }
    }
    public function getAnkLabel($tag_id = 0)
    {
        $sql = "SELECT ank.parameter_name,ank.tag_classification,l.* FROM ank_tags as ank join ank_tags_label as l on l.tag_id = ank.tag_id where ank.deleted_at = '0000-00-00 00:00:00' and ank.tag_id = " . $tag_id . " and l.status = '1';";
        $res = $this->db->query($sql);
        if ($res->num_rows() > 0) {
            return $res->row();
        } else {
            return false;
        }
    }
    public function iotKPIDashboardLabel($resuource_id = 0, $order_by = '')
    {
        // echo $this->module_id;exit();
        $sql = "select tag.tag_id,tag.tag_type,tag.resource_id,tag.parameter_name,tag.tag_classification,tag.parameter_datatype,ank.label_id,ank.default_label,ank.tag_dashboard,ank.tag_dashboard_status,ank.tag_label,ank.tag_label_status,ank.tag_avg,ank.tag_avg_status,ank.tag_max,ank.tag_max_status,ank.tag_min,ank.tag_min_status,ank.order,ank.tag_link,ank.status,ank.label_limit,ank.label_limit_max,ank.uppar_limit,ank.lowar_limit,ank.kpi_resize from ank_tags as tag left join ank_tags_label as ank on ank.tag_id = tag.tag_id where tag.deleted_at = '0000-00-00 00:00:00' and tag.resource_id = " . $resuource_id . " and (tag.parameter_name = 'counter' or tag.parameter_name = 'analog' or tag.parameter_name = 'boolean') and (tag.tag_classification = 'Manual' or tag.tag_classification = 'Sensor') ";
        $sql .= " AND ank.module_id = " . $this->module_id;
        // if(!empty($this->module_id)){
        // echo  $sql;exit();
        // }
        // and tag.tag_id not in (SELECT tag_id FROM analog_control_limits)
        if ($order_by != '') {
            $sql .= " and ank.status = '1' and (ank.uppar_limit != '' and ank.lowar_limit != '' or ank.label_limit != 0 and ank.label_limit_max != 0 or tag.tag_id not in (SELECT tag_id FROM analog_control_limits)) and ank.group_id = 0 order by ank.order " . $order_by;
            // $sql .= " and ank.status = '1' and ank.group_id = 0 order by ank.order ".$order_by;
        }
        // echo $sql;exit();
        $result = $this->db->query($sql);
        if ($result->num_rows() > 0) {
            return $result->result();
        } else {
            return false;
        }
    }
    public function iotGraphDashboardLabel($resuource_id = 0, $order_by = "", $label_id = 0, $module_id = 0)
    {
        $whr = '';
        if ($module_id > 0) {
            $whr = "AND ank.module_id = " . $module_id;
        }
        $sql = "select tag.tag_id,tag.tag_type,tag.resource_id,tag.parameter_name,tag.tag_classification,ank.label_id,ank.label_id,ank.default_label,ank.graph_trend_label,ank.graph_trend_label_status,ank.graph_trend_label_second,ank.graph_trend_label_second_status,ank.graph_order,ank.tag_link,ank.status,ank.graph_trend_type,ank.graph_trend_second_type,ank.is_live from ank_tags as tag left join ank_tags_graph_label as ank on ank.tag_id = tag.tag_id where tag.deleted_at = '0000-00-00 00:00:00' and tag.resource_id = " . $resuource_id . " " . $whr . " and (tag.parameter_name = 'counter' or tag.parameter_name = 'analog') and (tag.tag_classification = 'Manual' or tag.tag_classification = 'Sensor')";
        if ($label_id > 0) {
            $sql .= " and ank.label_id = " . $label_id;
        } else {
            $sql .= " and ank.group_id = 0 ";
        }
        if ($order_by != '') {
            $sql .= " and ank.status = '1' order by ank.graph_order " . $order_by;
        }
        // echo $sql;exit();
        $result = $this->db->query($sql);
        if ($result->num_rows() > 0) {
            return $result->result();
        } else {
            return false;
        }
    }
    public function iotChartLabel($resource_id = 0, $group_id = 0)
    {
        $sql = "select ank.group_id,tag.tag_id,tag.tag_type,tag.resource_id,tag.parameter_name,tag.tag_classification,ank.label_id,ank.label_id,ank.default_label,ank.graph_trend_label,ank.graph_trend_label_status,ank.graph_trend_label_second,ank.graph_trend_label_second_status,ank.graph_order,ank.tag_link,ank.status,ank.graph_trend_type,ank.graph_trend_second_type,ank.is_live from ank_tags as tag join ank_tags_graph_label as ank on ank.tag_id = tag.tag_id where tag.deleted_at = '0000-00-00 00:00:00' and tag.resource_id = " . $resource_id . " and  ank.group_id = " . $group_id . " and (tag.parameter_name = 'counter' or tag.parameter_name = 'analog') and (tag.tag_classification = 'Manual' or tag.tag_classification = 'Sensor') and ank.status = '1' order by ank.graph_order asc";
        $result = $this->db->query($sql);
        if ($result->num_rows() > 0) {
            return $result->result();
        } else {
            return false;
        }
    }
    public function groupChartList($resource_id = 0, $group_id = 0, $chart_id = 0)
    {
        if ($chart_id > 0) {
            $sql = "SELECT * FROM ank_tag_chart where resource_id = " . $resource_id . " and group_id = " . $group_id . " and chart_status = '1' and chart_id = " . $chart_id . "  and deleted_at = '0000-00-00 00:00:00' order by chart_order asc;";
        } else {
            $sql = "SELECT * FROM ank_tag_chart where resource_id = " . $resource_id . " and group_id = " . $group_id . " and chart_status = '1' and deleted_at = '0000-00-00 00:00:00' order by chart_order asc;";
        }
        $result = $this->db->query($sql);
        if ($result->num_rows() > 0) {
            return $result->result();
        } else {
            return false;
        }
    }
    public function getAnkTagChartList($resource_id = 0, $module_id = 0)
    {
        $sql = "SELECT * FROM ank_tag_chart where resource_id = " . $resource_id . " and module_id = " . $module_id . " and chart_status = '1' and group_id = '0' and deleted_at = '0000-00-00 00:00:00' order by chart_order asc;";
        $result = $this->db->query($sql);
        if ($result->num_rows() > 0) {
            return $result->result();
        } else {
            return false;
        }
    }
    public function getgroupWiseKpi($resuource_id = 0, $group_id = 0)
    {

        // ank.label_limit,ank.label_limit_max
        $sql = "select ank.group_id,tag.tag_id,tag.tag_type,tag.resource_id,tag.parameter_name,tag.tag_classification,tag.parameter_datatype,ank.label_id,ank.default_label,ank.tag_dashboard,ank.tag_dashboard_status,ank.tag_label,ank.tag_label_status,ank.tag_avg,ank.tag_avg_status,ank.tag_max,ank.tag_max_status,ank.tag_min,ank.tag_min_status,ank.order,ank.tag_link,ank.status,ank.label_limit,ank.label_limit_max,ank.uppar_limit,ank.lowar_limit,ank.tags,ank.kpi_resize,ank.tag_link from ank_tags as tag join ank_tags_label as ank on ank.tag_id = tag.tag_id where tag.deleted_at = '0000-00-00 00:00:00' and tag.resource_id = " . $resuource_id . " and (tag.parameter_name = 'counter' or tag.parameter_name = 'analog' or tag.parameter_name = 'boolean') and (tag.tag_classification = 'Manual' or tag.tag_classification = 'Sensor') and (ank.uppar_limit != '' and ank.lowar_limit != '' or ank.label_limit != 0 and ank.label_limit_max != 0 or tag.tag_id not in (SELECT tag_id FROM analog_control_limits)) and ank.group_id = " . $group_id . " and ank.status = '1' order by ank.order asc";
        // and (ank.label_limit != 0 and ank.label_limit_max != 0 or  tag.tag_id not in (SELECT tag_id FROM analog_control_limits))
        $result = $this->db->query($sql);
        // echo $this->db->last_query();exit();
        if ($result->num_rows() > 0) {
            return $result->result();
        } else {
            return false;
        }
    }
    public function getBooleanKpiGroupWise($resuource_id = 0, $group_id = 0)
    {
        $sql = "select ank.tag_dashboard,ank.group_id,tag.tag_id,tag.tag_type,tag.resource_id,tag.parameter_name,tag.tag_classification,tag.parameter_datatype,ank.label_id,ank.default_label,ank.tag_dashboard,ank.tag_dashboard_status,ank.tag_label,ank.tag_label_status,ank.tag_avg,ank.tag_avg_status,ank.tag_max,ank.tag_max_status,ank.tag_min,ank.tag_min_status,ank.order,ank.tag_link,ank.status,ank.label_limit,ank.label_limit_max,ank.uppar_limit,ank.lowar_limit,ank.tags,ank.kpi_resize,ank.tag_link from ank_tags as tag join ank_tags_label as ank on ank.tag_id = tag.tag_id where tag.deleted_at = '0000-00-00 00:00:00' and tag.resource_id = " . $resuource_id . " and tag.parameter_name = 'boolean' and ank.group_id = " . $group_id . " and ank.status = '1' order by ank.order asc";
        // echo $sql;exit();
        $result = $this->db->query($sql);
        if ($result->num_rows() > 0) {
            return $result->result();
        } else {
            return false;
        }
    }
    public function gaugeChartLabel($resuource_id = 0, $group_id = 0)
    {
        $sql = "select ank.group_id,lm.lower_limit,lm.upper_limit,lm.limit1 as min_val,lm.limit2 as max_val,tag.tag_id,tag.tag_type,tag.resource_id,tag.parameter_name,tag.tag_classification,tag.parameter_datatype,ank.label_id,ank.default_label,ank.tag_dashboard,ank.tag_dashboard_status,ank.tag_label,ank.tag_label_status,ank.tag_avg,ank.tag_avg_status,ank.tag_max,ank.tag_max_status,ank.tag_min,ank.tag_min_status,ank.order,ank.tag_link,ank.status,ank.is_live from ank_tags as tag join ank_tags_label as ank on ank.tag_id = tag.tag_id join module_label_group as mg on mg.group_id = ank.group_id join analog_control_limits as lm on lm.tag_id = tag.tag_id  where tag.deleted_at = '0000-00-00 00:00:00' and tag.resource_id = " . $resuource_id . " and (tag.parameter_name = 'counter' or tag.parameter_name = 'analog' or tag.parameter_name = 'boolean') and (tag.tag_classification = 'Manual' or tag.tag_classification = 'Sensor') and ank.group_id = " . $group_id . " and ank.status = '1' and((ank.uppar_limit = '' and ank.lowar_limit = '') and (ank.label_limit = 0 and ank.label_limit_max = 0))  order by ank.order asc";
        $result = $this->db->query($sql);
        // echo $this->db->last_query();exit();
        if ($result->num_rows() > 0) {
            return $result->result();
        } else {
            return false;
        }
    }
    public function gaugeChartLabel_temp($resuource_id = 0, $order_by = '', $module_id = 0)
    {
        $whr = '';
        if ($module_id > 0) {
            $whr = "AND ank.module_id = " . $module_id;
        }
        $sql = "select lm.lower_limit,lm.upper_limit,lm.limit1 as min_val,lm.limit2 as max_val,tag.tag_id,tag.tag_type,tag.resource_id,tag.parameter_name,tag.tag_classification,tag.parameter_datatype,ank.label_id,ank.default_label,ank.tag_dashboard,ank.tag_dashboard_status,ank.tag_label,ank.tag_label_status,ank.tag_avg,ank.tag_avg_status,ank.tag_max,ank.tag_max_status,ank.tag_min,ank.tag_min_status,ank.order,ank.tag_link,ank.status,ank.is_live from ank_tags as tag join analog_control_limits as lm on lm.tag_id = tag.tag_id left join ank_tags_label as ank on ank.tag_id = tag.tag_id where tag.deleted_at = '0000-00-00 00:00:00' and tag.resource_id = " . $resuource_id . " " . $whr . " and (tag.parameter_name = 'counter' or tag.parameter_name = 'analog' or tag.parameter_name = 'boolean') and (tag.tag_classification = 'Manual' or tag.tag_classification = 'Sensor') and ank.status = '1' and ank.group_id = 0 and((ank.uppar_limit = '' and ank.lowar_limit = '') and (ank.label_limit = 0 and ank.label_limit_max = 0)) order by ank.order asc";
        // echo $sql;exit();
        $result = $this->db->query($sql);
        if ($result->num_rows() > 0) {
            return $result->result();
        } else {
            return false;
        }
    }

    public function getTagListDatatypewise($resuource_id = 0)
    {
        $sql = "select dt.p_name,tag.tag_id,tag.tag_type,tag.resource_id,tag.parameter_name,tag.tag_classification from ank_tags as tag join iot_parameter_dataType as dt on dt.p_datatype_id = tag.parameter_datatype where tag.deleted_at = '0000-00-00 00:00:00' and dt.p_name in('Losses1','Losses2','Losses3','Losses4','Losses5','Losses6','Losses7','Losses8','Losses9','Losses10','Losses11','Losses12','Losses13','Losses14','Losses15','Losses16','Losses17') and tag.resource_id = " . $resuource_id . " and tag.parameter_name = 'counter' and (tag.tag_classification = 'Sensor' OR tag.tag_classification = 'Manual') and tag.deleted_at = '0000-00-00 00:00:00' ";
        $result = $this->db->query($sql);
        if ($result->num_rows() > 0) {
            return $result->result();
        } else {
            return false;
        }
    }
    public function getTotalSumTagWise($table = "", $select = "", $todate = "")
    {
        $columnsList = $this->fieldList($table);
        if (!empty($columnsList) && is_array($columnsList) && in_array($select, $columnsList)) {
            $sql = "SELECT sum(" . $select . ") as total_sum FROM " . $table;
            if (!empty($todate) && $todate != '') {
                // $sql .= " where DATE(created_at) = '".$todate."'";
            }
            // echo $sql;exit;
            $res = $this->db->query($sql);
            if ($res->num_rows() > 0) {
                return $res->row()->total_sum;
            } else {
                return false;
            }
        } else {
            return false;
        }
    }

    public function checkAnkDatatype($datatype_id = 0)
    {
        $sql = "SELECT * FROM iot_parameter_dataType where p_datatype_id = " . $datatype_id . " and p_name in ('OEEE','Availability','Quality');";
        $result = $this->db->query($sql);
        if ($result->num_rows() > 0) {
            return $result->result();
        } else {
            return false;
        }
    }
    public function getGroupList($resource_id = 0, $module_id = 0, $group_id = 0)
    {
        $this->db->where("module_id", $module_id);
        $this->db->where("resource_id", $resource_id);
        // $this->db->where("group_id",$group_id);
        $this->db->where("deleted_at", "0000-00-00 00:00:00");
        $this->db->order_by("group_order", "ASC");
        $res = $this->db->get("module_label_group");
        // echo $this->db->last_query();exit();
        if ($res->num_rows() > 0) {
            return $res->result();
        } else {
            return array();
        }
    }
    public function getComplexKpi($resource_id = 0, $module_id = 0, $group_id = 0)
    {
        $this->db->where("module_id", $module_id);
        $this->db->where("resource_id", $resource_id);
        $this->db->where("group_id", $group_id);
        $this->db->where("tag_status", "1");
        $this->db->where("(tag_id is not null OR tag_id != 0)");
        $this->db->where("deleted_at", "0000-00-00 00:00:00");
        $res = $this->db->get("tbl_ank_tags_label");
        // echo $this->db->last_query();exit();
        if ($res->num_rows() > 0) {
            return $res->result();
        } else {
            return false;
        }
    }
    public function getLimitGraphLabel($resource_id = 0, $group_id = 0, $lebel_id = 0)
    {
        $this->db->where("resource_id", $resource_id);
        $this->db->where("group_id", $group_id);
        if (!empty($lebel_id) && $lebel_id > 0) {
            $this->db->where("id", $lebel_id);
        }
        $this->db->where("graph_status", "1");
        $this->db->where("deleted_at", "0000-00-00 00:00:00");
        $res = $this->db->get("tbl_limit_graph");
        if ($res->num_rows() > 0) {
            return $res->row();
        } else {
            return array();
        }
    }
    public function checkResourceStatus($resource_id)
    {
        $table_name_temp = 'plc_floattable_' . $resource_id;
        if ($this->db->table_exists($table_name_temp)) {
            $current_time = CURRENT_DATETIME;
            $convertedTime = date('Y-m-d H:i:s', strtotime('-20 minutes', strtotime(CURRENT_DATETIME)));
            $sql = "SELECT * FROM " . $table_name_temp . " where timestamp(created_at)  BETWEEN '" . $convertedTime . "' and '" . $current_time . "' ;";
            $res = $this->db->query($sql);
            if ($res->num_rows() > 0) {
                return $res->result();
            } else {
                return false;
            }
        } else {
            return false;
        }
    }
    public function checkMachinePlan($resource_id)
    {
        $today = date("Y-m-d");
        // $today = date("Y-m-d",strtotime('2022-06-27'));
        $sql = "SELECT * FROM tbl_production_planning_data WHERE NOW() BETWEEN starttime_working AND endtime_working AND resource_id = " . $resource_id;
        $res = $this->db->query($sql);
        if ($res->num_rows() > 0) {
            return $res->row();
        } else {
            return false;
        }
    }
    public function checkCountBoolStatus($resource_id)
    {
        $table_name = 'plc_floattable_' . $resource_id . '_countbool';
        if ($this->db->table_exists($table_name)) {
            $current_time = CURRENT_DATETIME;
            $convertedTime = date('Y-m-d H:i:s', strtotime('-20 minutes', strtotime(CURRENT_DATETIME)));

            // $current_time = date('Y-m-d H:i:s',strtotime('2022-06-27 17:09:00'));
            // $convertedTime = date('Y-m-d H:i:s', strtotime('-20 minutes', strtotime($current_time)));

            $sql = "SELECT * FROM " . $table_name . " where timestamp(created_at)  BETWEEN '" . $convertedTime . "' and '" . $current_time . "' order by id desc;";
            $res = $this->db->query($sql);
            if ($res->num_rows() > 0) {
                return $res->row();
            } else {
                return false;
            }
        } else {
            return false;
        }
    }
    // 23/05/2023 Nilesh 
    public function shopDashboardSatsu($resource_id, $tag_id = "")
    {
        $table_name = 'plc_floattable_' . $resource_id . '_countbool';
        if ($this->db->table_exists($table_name) && $tag_id != '') {
            $current_time = CURRENT_DATETIME;
            $convertedTime = date('Y-m-d H:i:s', strtotime('-5 minutes', strtotime(CURRENT_DATETIME)));
            $sql = "SELECT * FROM " . $table_name . " WHERE created_at  BETWEEN '" . $convertedTime . "' AND '" . $current_time . "' AND " . $tag_id . " = '1' ORDER BY id DESC";
            // echo $sql;
            $res = $this->db->query($sql);
            if ($res->num_rows() > 0) {
                return $res->row();
            } else {
                return false;
            }
        } else {
            return false;
        }
    }
    public function lastActiveStatusCountbool($resource_id, $vartual_tag = "")
    {
        $table_name = 'plc_floattable_' . $resource_id . '_countbool';
        if ($this->db->table_exists($table_name) && $vartual_tag != '') {
            $current_time = CURRENT_DATETIME;
            $convertedTime = date('Y-m-d H:i:s', strtotime('-10 minutes', strtotime(CURRENT_DATETIME)));
            $sql = "SELECT * FROM " . $table_name . " where timestamp(created_at)  BETWEEN '" . $convertedTime . "' and '" . $current_time . "' order by id desc;";
            // and ".$vartual_tag." = '1' //28/12/2022
            $res = $this->db->query($sql);
            // echo $sql;exit();
            if ($res->num_rows() > 0) {
                return $res->row();
            } else {
                return false;
            }
            // $sql = "SELECT * FROM ".$table_name." where timestamp(created_at)  BETWEEN '".$convertedTime."' and '".$current_time."' order by id desc;";
            // $res = $this->db->query($sql);
            // if($res->num_rows() > 0){
            //     return $res->row();
            // }else{
            //     return false;
            // }
        } else {
            return false;
        }
    }
    public function count_bool_status($resource_id, $tag_id)
    {
        $table_name = 'plc_floattable_' . $resource_id . '_countbool';
        if ($this->db->table_exists($table_name) && $tag_id != '') {
            $rCheck = $this->db->query("SHOW COLUMNS FROM $table_name LIKE '" . $tag_id . "' ");
            if ($rCheck->num_rows() > 0) {
                $new_date = date('Y-m-d');
                $current_time = CURRENT_DATETIME;
                $convertedTime = date('Y-m-d H:i:s', strtotime('-1 minutes', strtotime(CURRENT_DATETIME)));
                // $sql = "SELECT * FROM ".$table_name." where timestamp(created_at)  BETWEEN '".$convertedTime."' and '".$current_time."' AND ".$tag_id." IS NOT NULL AND ".$tag_id." != 0  order by id desc;";
                $sql = "SELECT * FROM " . $table_name . " where DATE(created_at) = '" . $new_date . "' ORDER BY id DESC LIMIT 1 ";

                // echo $sql;exit();
                $res = $this->db->query($sql);
                if ($res->num_rows() > 0) {
                    $dataresult =  $res->row();
                    if ($dataresult->$tag_id == '1') {
                        return $dataresult;
                    }
                } else {
                    return false;
                }
            } else {
                return false;
            }
        } else {
            return false;
        }
    }
    public function lastActiveStatus($resource_id)
    {
        $table_name = 'plc_floattable_' . $resource_id . '_countbool';
        if ($this->db->table_exists($table_name)) {
            $sql = "SELECT * FROM " . $table_name . " order by id desc limit 1";
            $res = $this->db->query($sql);
            if ($res->num_rows() > 0) {
                return $res->row();
            } else {
                return false;
            }
        } else {
            return false;
        }
    }
    public function checkLastSeenData($resource_id)
    {
        $table_name_temp = 'plc_floattable_' . $resource_id;
        if ($this->db->table_exists($table_name_temp)) {
            $this->db->select("*");
            $this->db->from($table_name_temp);
            $this->db->order_by("created_at", "DESC");
            $this->db->limit(1);
            $res = $this->db->get();
            if ($res->num_rows() > 0) {
                return $res->row();
            } else {
                return false;
            }
        } else {
            return false;
        }
    }
    public function getSampleCount($table = "", $select = "", $tag_dev, $startdate = "", $enddate = "")
    {
        $columnsList = $this->fieldList($table);
        if (!empty($columnsList) && is_array($columnsList) && in_array($select, $columnsList) && in_array($tag_dev, $columnsList)) {
            $sql = "select sum(" . $select . ") as sample from  " . $table . " where " . $tag_dev . " is not null and " . $tag_dev . " != '' and date(shift_date) between '" . $startdate . "' and '" . $enddate . "';";
            $res = $this->db->query($sql);
            if ($res->num_rows() > 0) {
                return $res->row()->sample;
            } else {
                return false;
            }
        } else {
            return false;
        }
    }
    public function getTagCount($table = "", $select = "", $startdate = "", $enddate = "")
    {
        $columnsList = $this->fieldList($table);
        if (!empty($columnsList) && is_array($columnsList) && in_array($select, $columnsList)) {
            $sql = "select " . $select . " from " . $table . " where date(shift_date) between '" . $startdate . "' and '" . $enddate . "' order by id desc limit 1;";
            $res = $this->db->query($sql);
            if ($res->num_rows() > 0) {
                return $res->row()->$select;
            } else {
                return false;
            }
        } else {
            return false;
        }
    }
    public function getAvgCount($table, $select, $startdate, $enddate)
    {
        $columnsList = $this->fieldList($table);
        if (!empty($columnsList) && is_array($columnsList) && in_array($select, $columnsList)) {
            $this->db->select('round(avg(' . $select . '),2) AS x_bar');
            $this->db->from($table);
            $this->db->where("date(shift_date) between '" . $startdate . "' and '" . $enddate . "'");
            $res = $this->db->get();
            // echo $this->db->last_query();exit();
            if ($res->num_rows() > 0) {
                return $res->row()->x_bar;
            } else {
                return false;
            }
        } else {
            return false;
        }
    }
    public function xAxisValue($table, $select, $startdate, $enddate)
    {
        $columnsList = $this->fieldList($table);
        if (!empty($columnsList) && is_array($columnsList) && in_array($select, $columnsList)) {
            $sql = "SELECT concat(shift_date,':',shift_hour,':00') as x_axis, " . $select . " as y_axis FROM " . $table . " WHERE date(shift_date) between '" . $startdate . "' and '" . $enddate . "' order by shift_hour;";
            // echo $sql;exit();
            $res = $this->db->query($sql);
            if ($res->num_rows() > 0) {
                return $res->result();
            } else {
                return false;
            }
        } else {
            return false;
        }
    }
    public function getSDTagList($resource_id = 0)
    {
        $this->db->join("analog_control_limits as ac", "ac.tag_id = at.tag_id");
        $this->db->where("at.resource_id", $resource_id);
        $this->db->where("at.parameter_name", "analog");
        $this->db->where("ac.is_deviation", "1");
        $this->db->where("at.deleted_at", "0000-00-00 00:00:00");
        $res = $this->db->get("ank_tags as at");
        // echo $this->db->last_query();exit();
        if ($res->num_rows() > 0) {
            return $res->result();
        } else {
            return false;
        }
    }
    public function getLastAliashVal($tag_id = 0, $actual_val = 0)
    {
        $this->db->select("*");
        $this->db->where("tag_id", $tag_id);
        $this->db->where("actual_value", $actual_val);
        $this->db->where("deleted_at", "0000-00-00 00:00:00");
        $res = $this->db->get("tbl_boolean_tag_alias");
        // echo $this->db->last_query();exit();
        if ($res->num_rows() > 0) {
            return $res->row();
        } else {
            return false;
        }
    }
    public function getShiftWiseData($table, $selectArray, $fromdate, $todate, $filtercol, $filterVal)
    {
        $columnsList = $this->fieldList($table);
        $select_list = array();
        $col_count = count($selectArray);
        $i = 0;
        foreach ($selectArray as $key => $col) {
            $i++;
            if (!empty($columnsList) && is_array($columnsList) && in_array($col, $columnsList)) {
                $select_list[] = $col;
            }
        }
        if (!empty($select_list)) {
            $this->db->select($select_list);
            $this->db->from($table);
            if (!empty($fromdate) && !empty($todate)) {
                $this->db->where("date(created_at) between '" . $fromdate . "' and '" . $todate . "'");
            }
            if (!empty($filtercol) && !empty($filterVal)) {
                if (is_string($filterVal)) {
                    $this->db->where($filtercol, $filterVal);
                } else {
                    $this->db->where($filtercol, (float)$filterVal);
                }
            }
            $this->db->order_by("timestamp(created_at)", "desc");
            $res = $this->db->get();
            // echo $this->db->last_query();exit();
            if ($res->num_rows() > 0) {
                return $res->result();
            } else {
                return false;
            }
        } else {
            return false;
        }
    }
    public function getLastDataList($table, $select, $fromdate, $todate)
    {
        $columnsList = $this->fieldList($table);
        if (!empty($columnsList) && is_array($columnsList) && in_array($select, $columnsList)) {
            $this->db->select("distinct(" . $select . ") as filter_val");
            $this->db->from($table);
            if (!empty($fromdate) && !empty($todate)) {
                $this->db->where("date(created_at) between '" . $fromdate . "' and '" . $todate . "'");
            }
            $res = $this->db->get();
            // echo $this->db->last_query();exit();
            if ($res->num_rows() > 0) {
                return $res->result();
            } else {
                return false;
            }
        } else {
            return false;
        }
    }
    public function getAvrageProduction($table, $tag_id)
    {
        $select = "tag" . $tag_id;
        $current_date = date('Y-m-d');
        $columnsList = $this->fieldList($table);
        if (!empty($columnsList) && is_array($columnsList) && in_array($select, $columnsList)) {
            $this->db->select("sum(" . $select . ") as avg");
            $this->db->from($table);
            $this->db->where("DATE(shift_date)", $current_date);
            $res = $this->db->get();
            // echo $this->db->last_query();exit();
            if ($res->num_rows() > 0) {
                return $res->row()->avg;
            } else {
                return false;
            }
        } else {
            return false;
        }
    }
    public function getLimitTagData($table, $select = "limit_tag")
    {
        $columnsList = $this->fieldList($table);
        if (empty($columnsList)) {
            $columnsList = [];
        }
        if (!empty($columnsList) && is_array($columnsList) && in_array($select, $columnsList)) {
            $this->db->select($select);
            $this->db->from($table);
            $this->db->order_by('id', 'desc');
            $this->db->limit(1);
            // $this->db->where("DATE(shift_date)",$current_date);
            $res = $this->db->get();
            // echo $this->db->last_query();exit();
            if ($res->num_rows() > 0) {
                return $res->row()->limit_tag;
            } else {
                return false;
            }
        } else {
            return false;
        }
    }
    public function getUnitGraphList($group_id, $resource_id, $type = "graph")
    {
        $this->db->where("group_id", $group_id);
        $this->db->where("resource_id", $resource_id);
        $this->db->where("label_type", $type);
        $this->db->order_by("graph_order", "ASC");
        $this->db->where("deleted_at", "0000-00-00 00:00:00");
        $res = $this->db->get("tbl_unit_economics_graphs");
        if ($res->num_rows() > 0) {
            return $res->result();
        } else {
            return false;
        }
    }
    public function getUnitGraphDataList($table, $select1, $select2, $formdate, $todate, $operator_type = "")
    {
        $columnsList = $this->fieldList($table);
        if (!empty($columnsList) && is_array($columnsList) &&  in_array($select1, $columnsList) && in_array($select2, $columnsList)) {
            if (!empty($operator_type) && $operator_type == 'addition') {
                $selectArray = array("shift_date", "round(" . $select1 . " + " . $select2 . ",2) as data");
            } else if (!empty($operator_type) && $operator_type == 'subtraction') {
                $selectArray = array("shift_date", "round(" . $select1 . " - " . $select2 . ",2) as data");
            } else if (!empty($operator_type) && $operator_type == 'multiplication') {
                $selectArray = array("shift_date", "round(" . $select1 . " * " . $select2 . ",2) as data");
            } else {
                $selectArray = array("shift_date", "round(" . $select1 . " / " . $select2 . ",2) as data");
            }
            $this->db->select($selectArray);
            if (!empty($formdate) && !empty($todate)) {
                $this->db->where("DATE(shift_date) BETWEEN '" . $formdate . "' and '" . $todate . "'");
            }
            // $this->db->where("DATE(shift_date)",$todate);
            $res = $this->db->get($table);
            // echo $this->db->last_query();exit();
            if ($res->num_rows() > 0) {
                return $res->result();
            } else {
                return false;
            }
        } else {
            return false;
        }
    }
    public function getUnitKPIDataList($table, $select1, $select2, $formdate, $todate, $operator_type = "")
    {
        $columnsList = $this->fieldList($table);
        if (!empty($columnsList) && is_array($columnsList) && in_array($select1, $columnsList) && in_array($select2, $columnsList)) {
            if (!empty($operator_type) && $operator_type == 'addition') {
                $selectArray = array("round(" . $select1 . " + " . $select2 . ",2) as tagdata");
            } else if (!empty($operator_type) && $operator_type == 'subtraction') {
                $selectArray = array("round(" . $select1 . " - " . $select2 . ",2) as tagdata");
            } else if (!empty($operator_type) && $operator_type == 'multiplication') {
                $selectArray = array("round(" . $select1 . " * " . $select2 . ",2) as tagdata");
            } else {
                $selectArray = array("round(" . $select1 . " / " . $select2 . ",2) as tagdata");
            }
            $this->db->select($selectArray);
            if (!empty($formdate) && !empty($todate)) {
                // $this->db->where("DATE(shift_date) BETWEEN '".$formdate."' and '".$todate."'");
            }
            // $this->db->where("DATE(shift_date)",$todate);
            $this->db->order_by("id", "desc");
            $this->db->limit(1);
            $res = $this->db->get($table);
            // echo $this->db->last_query();exit();
            if ($res->num_rows() > 0) {
                return $res->row()->tagdata;
            } else {
                return false;
            }
        } else {
            return false;
        }
    }
    /***** Bhavesh ****/
    public function iotResourceList($data)
    {
        $tablename = 'table_locations';
        $this->db->where('company_id', $data->company_id);
        $this->db->where("compatibility_status", '1');
        $this->db->order_by('location_id', 'DESC');
        $res = $this->db->get($this->$tablename)->result();
        return $res;
    }
    public function getAnkTagListResourcesWise($resource_ids, $tag_type = "analog")
    {
        $this->db->select("t.tag_id,concat(l.location_name,'-',t.tag_type) as tag_type,t.parameter_name");
        $this->db->from("ank_tags as t");
        $this->db->join("locations as l", "l.location_id = t.resource_id");
        $this->db->where_in("t.resource_id", $resource_ids);
        $this->db->where("t.parameter_name", $tag_type);
        $this->db->where("t.deleted_at", "0000-00-00 00:00:00");
        $res = $this->db->get();
        if ($res->num_rows() > 0) {
            return $res->result();
        } else {
            return false;
        }
    }
    public function ank_tag_list($resource_ids, $tagids)
    {
        $this->db->select("t.tag_id,concat(l.location_name,'-',t.tag_type) as tag_type,t.parameter_name");
        $this->db->from("ank_tags as t");
        $this->db->join("locations as l", "l.location_id = t.resource_id");
        $this->db->where_in("t.resource_id", $resource_ids);
        $this->db->where_in("t.tag_id", $tagids);
        $this->db->where("t.deleted_at", "0000-00-00 00:00:00");
        $res = $this->db->get();
        if ($res->num_rows() > 0) {
            return $res->result();
        } else {
            return false;
        }
    }
    function dataListNew($array_arg = array())
    {
        if ($this->db->table_exists($array_arg['table_name'])) {

            $this->db->select($array_arg['select_array']);
            $this->db->where("DATE(shift_date) BETWEEN '" . $array_arg['fromdate'] . "' AND '" . $array_arg['todate'] . "'");
            $this->db->order_by("created_at", "desc");
            $res = $this->db->get($array_arg['table_name']);
            // echo $this->db->last_query();die();
            if ($res->num_rows() > 0) {
                return $res->result_array();
            } else {
                return array();
            }
        } else {
            return false;
        }
    }
    public function getUserFilterHistory($user_id, $company_id, $module_id, $report_type)
    {
        $this->db->select("*");
        $this->db->from("tbl_multiple_resource_filter_log");
        $this->db->where("user_id", $user_id);
        $this->db->where("company_id", $company_id);
        $this->db->where("module_id", $module_id);
        $this->db->where("report_type", $report_type);
        $this->db->where("deleted_at", "0000-00-00 00:00:00");
        $this->db->order_by("id", "desc");
        $res = $this->db->get();
        if ($res->num_rows() > 0) {
            return $res->row();
        } else {
            return false;
        }
    }
    public function getShiftListCompanyWise($company_id, $start_time, $end_time)
    {
        $this->db->select("*");
        $this->db->from("tbl_shift");
        $this->db->where("company_id", $company_id);
        $condtion = " (time(start_time) <= '" . date('H:i:s', strtotime($start_time)) . "' AND time(end_time) >= '" . date('H:i:s', strtotime($end_time)) . "')";
        $this->db->where($condtion);
        // $this->db->where("time(start_time) <= ",date('H:i:s',strtotime($start_time)));
        // $this->db->where("time(end_time) <= ",date('H:i:s',strtotime($end_time)));
        $res = $this->db->get();
        // echo $this->db->last_query();
        if ($res->num_rows() > 0) {
            return $res->row();
        }
    }
    public function getBooleanSum($tablename, $select, $formdate)
    {
        $columnsList = $this->fieldList($tablename);
        if (!empty($columnsList) && is_array($columnsList) &&  in_array($select, $columnsList)) {
            $this->db->select("sum(distinct(" . $select . ")) as total_tag");
            $this->db->from($tablename);
            // $this->db->where("DATE(created_at)",date("Y-m-d",strtotime($formdate)));
            $res = $this->db->get();
            if ($res->num_rows() > 0) {
                return $res->row()->total_tag;
            } else {
                return false;
            }
        } else {
            return false;
        }
    }
    public function getLocationListShiftWise($company_id)
    {
        $this->db->select("l.*");
        $this->db->from("locations as l");
        $this->db->join("tbl_shift_dashboard_setting as s", "s.resource_id = l.location_id");
        $this->db->where("l.company_id", $company_id);
        $this->db->where("s.deleted_at", "0000-00-00 00:00:00");
        $this->db->where("l.deleted_at", "0000-00-00 00:00:00");
        $this->db->group_by("l.location_id");
        $res = $this->db->get();
        if ($res->num_rows() > 0) {
            return $res->result();
        } else {
            return false;
        }
    }
    public function getModuleWiseResourceList($company_id, $module_id, $group_by = "", $location_ids = "")
    {
        $this->db->select("ts.id,ts.company_id,mm.module_id,md.module_name,ts.resource_id,ls.location_name as resource_name,ts.key_tag,ts.value_tag,CONCAT('tag',ts.key_tag) keytagcol,CONCAT('tag',ts.value_tag) valuetagcol,ts.created_at,ts.updated_at");
        $this->db->from("tbl_shift_dashboard_setting as ts");
        $this->db->join("locations as ls", "ts.resource_id = ls.location_id");
        $this->db->join("machine_maps as mm", "ts.resource_id = mm.location_id");
        $this->db->join("modules as md", "mm.module_id = md.module_id");
        $this->db->where("ls.company_id", $company_id);
        if (!empty($module_id) && $module_id != '') {
            $this->db->where("md.module_id", $module_id);
        }
        if (!empty($location_ids) && $location_ids != "") {
            $this->db->where_in('ls.location_id', $location_ids);
        }
        $this->db->where("ts.deleted_at", "0000-00-00 00:00:00");
        $this->db->where("ls.deleted_at", "0000-00-00 00:00:00");
        if (!empty($group_by) && $group_by != '') {
            $this->db->group_by("md.module_id");
        }
        $res = $this->db->get();
        // echo $this->db->last_query();exit;
        if ($res->num_rows() > 0) {
            return $res->result();
        } else {
            return false;
        }
    }
    public function getTagResult($tablename, $keytagcol, $valuetagcol, $fromdate, $todate)
    {
        $columnsList = $this->fieldList($tablename);
        if (!empty($columnsList) && is_array($columnsList) &&  in_array($keytagcol, $columnsList) && in_array($valuetagcol, $columnsList)) {
            $this->db->select($keytagcol . ' as key_tag, MAX(' . $valuetagcol . ') as shift_data');
            $this->db->from($tablename);
            $this->db->where("created_at BETWEEN '" . $fromdate . "' AND '" . $todate . "'");
            $this->db->group_by($keytagcol);
            $res = $this->db->get();
            if ($res->num_rows() > 0) {
                return $res->result();
            } else {
                return false;
            }
        }
    }

    ///for super dashboard only
    public function getTagResultSuper($tablename, $keytagcol, $valuetagcol, $fromdate, $todate)
    {
        $columnsList = $this->fieldList($tablename);
        if (!empty($columnsList) && is_array($columnsList) &&  in_array($keytagcol, $columnsList) && in_array($valuetagcol, $columnsList)) {
            $this->db->select($keytagcol . ' as key_tag, SUM(' . $valuetagcol . ') as shift_data,created_at');
            $this->db->from($tablename);
            $this->db->where("created_at BETWEEN '" . $fromdate . "' AND '" . $todate . "'");
            $this->db->group_by($keytagcol);
            $res = $this->db->get();
            // echo $this->db->last_query();
            // echo "<br>";
            if ($res->num_rows() > 0) {
                return $res->result();
            } else {
                return false;
            }
        }
    }
    public function getShiftTiming($company_id, $formdate)
    {
        $sql = "SELECT shift_name, CONCAT('" . $formdate . "' ,' ', start_time) start_time,if(shift_name!='Shift-C', CONCAT('" . $formdate . "' ,' ', end_time), CONCAT(DATE_ADD('" . $formdate . "', INTERVAL 1 DAY) ,' ', end_time) )end_time FROM tbl_shift WHERE company_id = " . $company_id;
        // echo $sql;exit;
        $res = $this->db->query($sql);
        if ($res->num_rows() > 0) {
            return $res->result();
        } else {
            return false;
        }
    }
    public function getTotalShiftWiseData($tablename, $keytagcol, $valuetagcol, $fromdate, $todate, $code_data)
    {
        $columnsList = $this->fieldList($tablename);
        if (!empty($columnsList) && is_array($columnsList) &&   in_array($keytagcol, $columnsList) && in_array($valuetagcol, $columnsList)) {
            $this->db->select('SUM(' . $valuetagcol . ') as shift_data,' . $keytagcol . ' as key_tag');
            $this->db->from($tablename);
            $this->db->where("created_at BETWEEN '" . $fromdate . "' AND '" . $todate . "'");
            $this->db->where($keytagcol, $code_data);
            $res = $this->db->get();
            if ($res->num_rows() > 0) {
                return $res->row();
            } else {
                return false;
            }
        }
    }
    public function getModuleWiseUsers($company_id, $module_id)
    {
        $this->db->select("u.user_id,u.email,u.firstname,u.lastname,u.user_modules,u.Authorization,u.is_email_notification");
        $this->db->from("users u");
        $this->db->where("u.company_id", $company_id);
        $this->db->where("u.user_role", "5");
        $this->db->where("u.deleted_at", "0000-00-00 00:00:00");
        $this->db->where("FIND_IN_SET('502', u.user_modules)");
        $this->db->or_where("FIND_IN_SET('511', u.user_modules)");
        $res = $this->db->get();
        // echo $this->db->last_query();exit();
        if ($res->num_rows() > 0) {
            return $res->row();
        } else {
            return false;
        }
        // $sql = "SELECT u.user_id,u.email,u.firstname,u.lastname,u.user_modules,u.Authorization,u.is_email_notification FROM users as u where u.company_id = ".$company_id." and u.user_role = '5' and u.deleted_at = '0000-00-00 00:00:00'";
    }
    public function getAllLocationList($company_id = 0)
    {
        $this->db->select('la.*,pl.plant_name,dpt.department_name');
        $this->db->from($this->table_locations . " la");
        $this->db->join("departments dpt", 'la.department_id = dpt.department_id', 'left');
        $this->db->join("plants pl", 'dpt.plant_id = pl.plant_id', 'left');
        if (!empty($company_id) && $company_id > 0) {
            $this->db->where("la.company_id", $company_id);
        }
        $this->db->where("la.deleted_at", "0000-00-00 00:00:00");
        $this->db->where("la.asset_current_location != ' ' ");
        $this->db->where("la.compatibility_status", "1");
        $this->db->group_by("la.location_id");
        $this->db->order_by("la.created_at", "DESC");
        $res = $this->db->get($this->table_locations);
        // echo $this->db->last_query();exit;
        $result_list = array();
        if ($res->num_rows() > 0) {
            $data_list = $res->result();
            foreach ($data_list as $key => $value) {
                $resourceStatus = $this->IOTModel->checkResourceStatus($value->location_id);
                if ($resourceStatus) {
                    continue;
                }
                $result_list[] = $value;
            }
            return $result_list;
        } else {
            return false;
        }
    }
    public function getHourlyCycleData($todate)
    {
        $sql = "SELECT DATE(created_at) AS created_at,HOUR(created_at) taghour, SUM(tag1538) AS avg_pre_heating,SUM(tag1539) AS avg_heating_time,SUM(tag1553) AS avg_curing_time,SUM(tag1540) AS avg_pre_cooling_time,SUM(tag686) AS avg_cooling_time FROM plc_floattable_1960 WHERE DATE(created_at)='" . $todate . "' GROUP BY HOUR(created_at)";
        $res = $this->db->query($sql);
        if ($res->num_rows() > 0) {
            return $res->result();
        } else {
            return false;
        }
    }
    public function getquaeterList($company_id)
    {
        $this->db->select("*");
        $this->db->from("plc_floattable_table_list");
        $this->db->where("company_id", $company_id);
        $this->db->group_by("qtr_q,qtr_year");
        $result = $this->db->get();
        // echo $this->db->last_query();exit();
        if ($result->num_rows() > 0) {
            return $result->result();
        } else {
            return false;
        }
    }
    public function getSumOfKpi($array_arg)
    {
        // print_r($array_arg);
        $this->company_id = !empty($array_arg['company_id']) ? $array_arg['company_id'] : $this->company_id;
        $this->module_id = !empty($array_arg['module_id']) ? $array_arg['module_id'] : $this->module_id;
        // echo $this->company_id;exit();
        $todate = date('Y-m-d');
        $select_list = '';
        if (!empty($array_arg['operator_type']) && $array_arg['operator_type'] == 'avg') {
            $select_list  = "ROUND(AVG(" . $array_arg['kpi_tag'] . "),2) as total";
        } else if (!empty($array_arg['operator_type']) && $array_arg['operator_type'] == 'min') {
            $select_list  = "ROUND(MIN(" . $array_arg['kpi_tag'] . "),2) as total";
        } else if (!empty($array_arg['operator_type']) && $array_arg['operator_type'] == 'max') {
            $select_list  = "ROUND(MAX(" . $array_arg['kpi_tag'] . "),2) as total";
        } else if (!empty($array_arg['operator_type']) && $array_arg['operator_type'] == 'count') {
            $select_list  = "ROUND(COUNT(" . $array_arg['kpi_tag'] . "),2) as total";
        } else {
            $select_list  = "ROUND(SUM(" . $array_arg['kpi_tag'] . "),2) as total";
        }
        $where_array = '';
        if ($array_arg['kpi_type'] == 'current_day') {
            $where_array = " where date(created_at) = '" . $todate . "'";
        } else if ($array_arg['kpi_type'] == 'current_hour') {
            $hour = date('H');
            $where_array = " where hour(created_at) = '" . $hour . "' and date(created_at) = '" . $todate . "'";
        } else {
            $currenttime = date('H') . ':00:00';
            $orwhere = "select * from tbl_shift where company_id = " . $this->company_id . " and start_time < '" . $currenttime . "' and  end_time > '" . $currenttime . "'";
            $rowResult = $this->db->query($orwhere)->row();
            if (!empty($rowResult)) {
                $starttime = $rowResult->start_time;
                $endtime = $rowResult->end_time;
                $where_array = " where time(created_at) between  '" . $starttime . "' and '" . $endtime . "' and date(created_at) = '" . $todate . "'";
            }
        }
        $moduledata = $this->Sitefunction->getIdWiseData('modules', 'module_id', $this->module_id);
        if (!empty($moduledata) && $moduledata->row_table_reporting == '0') {
            $table_row = "plc_floattable_" . $array_arg['resource_id'];
        } else {
            $table_row = "plc_floattable_" . $array_arg['resource_id'] . "_countbool";
        }
        $sumResult = $this->db->query("select " . $select_list . " from " . $table_row . " " . $where_array);
        $total_sum = !empty($sumResult) ? $sumResult->row()->total : 0;
        return $total_sum;
    }
    public function getFormulaBaseKPILabel($resource_id, $group_id)
    {
        $this->db->select("*");
        $this->db->from("tbl_formula_based_kpi");
        $this->db->where("status", "1");
        if (!empty($group_id) && $group_id > 0) {
            $this->db->where("group_id", $group_id);
        } else {
            $this->db->where("(group_id = 0 OR group_id is null)");
        }
        $this->db->where("deleted_at", "0000-00-00 00:00:00");
        $this->db->order_by("kpi_order", "asc");
        $res = $this->db->get();
        if ($res->num_rows() > 0) {
            return $res->result();
        } else {
            return false;
        }
    }
    public function productionSum($table, $tag_id)
    {
        $select = "tag" . $tag_id;
        $current_date = date('Y-m-d'); //strtotime('2022-03-09')
        $columnsList = $this->fieldList($table);
        if (!empty($columnsList) && is_array($columnsList) &&  in_array($select, $columnsList)) {
            $this->db->select("sum(" . $select . ") as total_sum");
            $this->db->from($table);
            $this->db->where("DATE(created_at)", $current_date);
            $res = $this->db->get();
            // echo $this->db->last_query();exit();
            if ($res->num_rows() > 0) {
                return $res->row()->total_sum;
            } else {
                return false;
            }
        } else {
            return false;
        }
    }
    public function getPlanProductionTime()
    {
        $total_shift_minutes = 0;
        $shift_running_minutes = 0;
        $total_minutes = 0;
        $current_time = date('H:i:s');
        $this->db->select("*");
        $this->db->from("tbl_shift");
        $this->db->where("company_id", $this->company_id);
        $this->db->where("time(end_time) >= ", $current_time);
        $this->db->where("time(start_time) <= ", $current_time);
        $res = $this->db->get();
        $shift = ($res->num_rows() > 0 ? $res->row() : false);
        // echo "<pre>";print_r($shift);exit();
        if (!empty($shift)) {
            $start_time = (!empty($shift) ? $shift->start_time : false);
            $end_time = (!empty($shift) ? $shift->end_time : false);
            $to_time = strtotime($end_time);
            $from_time = strtotime($start_time);
            $total_shift_minutes = round(abs($to_time - $from_time) / 60, 2);

            $totime = strtotime($current_time);
            $fromtime = strtotime($start_time);
            $shift_running_minutes = round(abs($totime - $fromtime) / 60, 2);

            $total_minutes = round(($total_shift_minutes - $shift_running_minutes));
        }
        return $total_minutes;
    }
    public function plannedProduction($resource_id)
    {
        $current_time = date('H:i:s');
        $this->db->select("*");
        $this->db->from("tbl_shift");
        $this->db->where("company_id", $this->company_id);
        $this->db->where("time(end_time) >= ", $current_time);
        $this->db->where("time(start_time) <= ", $current_time);
        $res = $this->db->get();
        $shift = ($res->num_rows() > 0 ? $res->row() : false);
        $shift_id = (!empty($shift) ? $shift->shift_id : false);
        $start_time = (!empty($shift) ? $shift->start_time : false);

        $this->db->select("*");
        $this->db->from("location_matrix");
        $this->db->where("shift_id", $shift_id);
        $this->db->where("company_id", $this->company_id);
        $this->db->where("location_id", $resource_id);
        $this->db->where("DATE(matrix_date)", date("Y-m-d"));
        $result = $this->db->get();
        $matrix = ($result->num_rows() > 0 ? $result->row() : '');
        $planned_number = !empty($matrix) ? $matrix->planned_number : 0;

        $to_time = strtotime($current_time);
        $from_time = strtotime($start_time);
        $total_minutes = round(abs($to_time - $from_time) / 60, 2);

        return round(($planned_number / $total_minutes), 2);
    }
    public function okProduction($resource_id, $total_production)
    {
        $current_time = date('H:i:s');
        $this->db->select("*");
        $this->db->from("tbl_shift");
        $this->db->where("company_id", $this->company_id);
        $this->db->where("time(end_time) >= ", $current_time);
        $this->db->where("time(start_time) <= ", $current_time);
        $res = $this->db->get();
        $shift = ($res->num_rows() > 0 ? $res->row() : false);
        $shift_id = (!empty($shift) ? $shift->shift_id : false);
        $start_time = (!empty($shift) ? $shift->start_time : false);

        $this->db->select("*");
        $this->db->from("location_matrix");
        $this->db->where("shift_id", $shift_id);
        $this->db->where("company_id", $this->company_id);
        $this->db->where("location_id", $resource_id);
        $this->db->where("DATE(matrix_date)", date("Y-m-d"));
        $result = $this->db->get();
        $matrix = ($result->num_rows() > 0 ? $result->row() : '');
        $rejcted_number = !empty($matrix) ? $matrix->rejcted_number : 0;
        $ok_production = round(($total_production - $rejcted_number), 2);
        return $ok_production;
    }
    public function performanceFormula($tablename, $actual_tag, $ideal_tag)
    {
        if ($this->db->table_exists($tablename)) {
            $actual_production = $this->productionSum($tablename, $actual_tag);
            $ideal_production = $this->productionSum($tablename, $ideal_tag);
            if (!empty($actual_production) && !empty($ideal_production)) {
                $result = round((($ideal_production / $actual_production) * 100), 2);
                return $result;
            } else {
                return 0;
            }
        } else {
            return false;
        }
    }
    public function availablityFormula($tablename, $actual_tag, $resource_id)
    {
        if ($this->db->table_exists($tablename)) {
            $actual_production = $this->productionSum($tablename, $actual_tag);
            $planned_production = $this->plannedProduction($resource_id);
            if (!empty($actual_production) && !empty($planned_production)) {
                $result = round((($actual_production / $planned_production) * 100), 2);
                return $result;
            } else {
                return 0;
            }
        } else {
            return false;
        }
    }
    public function qualityFormula($tablename, $actual_tag, $resource_id)
    {
        if ($this->db->table_exists($tablename)) {
            $total_production = $this->productionSum($tablename, $actual_tag);
            $ok_production = $this->okProduction($resource_id, $total_production);
            if (!empty($total_production) && !empty($ok_production)) {
                $result = round((($ok_production / $total_production) * 100), 2);
                return $result;
            } else {
                return 0;
            }
        } else {
            return false;
        }
    }
    public function oeeFormula($tablename, $resource_id, $group_id = 0)
    {
        if ($this->db->table_exists($tablename)) {
            $performance_total = 0;
            $availablity_total = 0;
            $quality_total = 0;
            $performanceLabel = $this->Sitefunction->fetchData("tbl_formula_based_kpi", array("resource_id" => $resource_id, "kpi_type" => "performance", "group_id" => $group_id));
            if (!empty($performanceLabel) && !empty($performanceLabel[0])) {
                $actual_production_tag = $performanceLabel[0]->actual_production_tag;
                $ideal_production_tag = $performanceLabel[0]->ideal_production_tag;
                $performance_total =  $this->performanceFormula($tablename, $actual_production_tag, $ideal_production_tag);
            }
            $availablityLabel = $this->Sitefunction->fetchData("tbl_formula_based_kpi", array("resource_id" => $resource_id, "kpi_type" => "availablity", "group_id" => $group_id));
            if (!empty($availablityLabel) && !empty($availablityLabel[0])) {
                $actual_production_tag = $availablityLabel[0]->actual_production_tag;
                $availablity_total =  $this->availablityFormula($tablename, $actual_production_tag, $resource_id);
            }
            $qualityLabel = $this->Sitefunction->fetchData("tbl_formula_based_kpi", array("resource_id" => $resource_id, "kpi_type" => "quality", "group_id" => $group_id));
            if (!empty($qualityLabel) && !empty($qualityLabel[0])) {
                $actual_production_tag = $qualityLabel[0]->actual_production_tag;
                $quality_total =  $this->IOTModel->qualityFormula($tablename, $actual_production_tag, $resource_id);
            }
            if (!empty($performance_total) && !empty($availablity_total) && !empty($quality_total)) {
                $result = round((($performance_total * $availablity_total * $quality_total) / 10000), 2);
                return $result;
            } else {
                return 0;
            }
        } else {
            return false;
        }
    }
    public function downtimeFormula($tablename, $resource_id)
    {
        $plan_production_time = $this->getPlanProductionTime();
        if (!empty($plan_production_time)) {
            return $plan_production_time;
        } else {
            return 0;
        }
    }
    // 
    public function getBooleanTagKPIData($resource_id, $tag_id, $operator_type, $kpi_value, $if_value, $else_value)
    {
        $kpi_total = "";
        $todate = date('Y-m-d');
        $table_name = "plc_floattable_" . $resource_id;
        if ($this->db->table_exists($table_name)) {
            $columns = "tag" . $tag_id;
            $lastValue = $this->lastDataRow($table_name, $columns);
            // echo $lastValue;exit();
            if ($lastValue != '' && $kpi_value != '' && !empty($operator_type)) {
                if ($operator_type == '=') {
                    if ($lastValue == $kpi_value) {
                        $kpi_total = $if_value;
                    } else {
                        $kpi_total = $else_value;
                    }
                }
                if ($operator_type == '!=') {
                    if ($lastValue != $kpi_value) {
                        $kpi_total = $if_value;
                    } else {
                        $kpi_total = $else_value;
                    }
                }
                if ($operator_type == '<=') {
                    if ($lastValue <= $kpi_value) {
                        $kpi_total = $if_value;
                    } else {
                        $kpi_total = $else_value;
                    }
                }
                if ($operator_type == '>=') {
                    if ($lastValue >= $kpi_value) {
                        $kpi_total = $if_value;
                    } else {
                        $kpi_total = $else_value;
                    }
                }
            }
        }
        return $kpi_total;
    }
    public function calculateStatusBlink($resource_id, $module_id)
    {
        $dataArray = array();
        $this->db->select("*");
        $this->db->from("tbl_tag_status_blink");
        $this->db->where("resource_id", $resource_id);
        $this->db->where("module_id", $module_id);
        $this->db->where("deleted_at", '0000-00-00 00:00:00');
        $res = $this->db->get();
        if ($res->num_rows() > 0) {
            $result = $res->row();
            $columns = "tag" . $result->tag_id;
            $kpi_value = $result->kpi_value;
            $operator_type = $result->operator_type;
            $if_value = $result->if_value;
            $else_value = $result->else_kpi_value;
            $if_color = $result->if_color;
            $else_color = $result->else_color;
            $table_name = "plc_floattable_" . $resource_id;
            $lastValue = $this->lastDataRow($table_name, $columns);
            if ($lastValue != '' && $kpi_value != '' && !empty($operator_type)) {
                if ($operator_type == '=') {
                    if ($lastValue == $kpi_value) {
                        $dataArray['kpi_label'] = $if_value;
                        $dataArray['kpi_total'] = $if_value;
                        $dataArray['bgcolor'] = $if_color;
                    } else {
                        $dataArray['kpi_label'] = $else_value;
                        $dataArray['kpi_total'] = $else_value;
                        $dataArray['bgcolor'] = $else_color;
                    }
                }
                if ($operator_type == '!=') {
                    if ($lastValue != $kpi_value) {
                        $dataArray['kpi_label'] = $if_value;
                        $dataArray['kpi_total'] = $if_value;
                        $dataArray['bgcolor'] = $if_color;
                    } else {
                        $dataArray['kpi_label'] = $else_value;
                        $dataArray['kpi_total'] = $else_value;
                        $dataArray['bgcolor'] = $else_color;
                    }
                }
                if ($operator_type == '<=') {
                    if ($lastValue <= $kpi_value) {
                        $dataArray['kpi_label'] = $if_value;
                        $dataArray['kpi_total'] = $if_value;
                        $dataArray['bgcolor'] = $if_color;
                    } else {
                        $dataArray['kpi_label'] = $else_value;
                        $dataArray['kpi_total'] = $else_value;
                        $dataArray['bgcolor'] = $else_color;
                    }
                }
                if ($operator_type == '>=') {
                    if ($lastValue >= $kpi_value) {
                        $dataArray['kpi_label'] = $if_value;
                        $dataArray['kpi_total'] = $if_value;
                        $dataArray['bgcolor'] = $if_color;
                    } else {
                        $dataArray['kpi_label'] = $else_value;
                        $dataArray['kpi_total'] = $else_value;
                        $dataArray['bgcolor'] = $else_color;
                    }
                }
            }
            return $dataArray;
        } else {
            return false;
        }
    }
    public function cosumptionDataList($fromdate, $todate, $starttime, $endtime)
    {
        if ($this->db->table_exists('plc_floattable_2121')) {
            $where_array = "";
            if ($starttime != '' && $endtime != '') {
                $where_array = " where pc.created_at between  '" . $fromdate . " " . $starttime . "' and '" . $todate . " " . $endtime . "'";
            } else {
                $where_array = " where date(pc.created_at) between '" . $fromdate . "' and '" . $todate . "' ";
            }

            $res = $this->db->query("SELECT CONCAT(DATE(pc.created_at), ' ', SEC_TO_TIME(TIME_TO_SEC(pc.created_at)- TIME_TO_SEC(pc.created_at)%(30*60) + (30*60))) AS end_time,pc.id, pc.created_at as start_time, SUM(pc.tag1892) AS tag1892, SUM(pc.tag1893) AS tag1893, SUM(pc.tag1992) AS tag1992, SUM(pc.tag1993) AS tag1993,( SELECT sf.shift_name FROM tbl_shift AS sf WHERE TIME(pc.created_at) BETWEEN TIME(sf.start_time) AND TIME(sf.end_time) AND sf.company_id = " . $this->company_id . ") AS shift_name FROM plc_floattable_2121 AS pc " . $where_array . " GROUP BY end_time");
            // echo $this->db->last_query();exit();
            if ($res->num_rows() > 0) {
                return $res->result();
            } else {
                return false;
            }
        } else {
            return false;
        }
    }
    public function machineList($module_id)
    {
        $sql = "select l.location_id,l.location_name from locations as l join ank_tags as t on t.resource_id = l.location_id join machine_maps as mp on mp.location_id = l.location_id where l.deleted_at = '0000-00-00 00:00:00' and t.deleted_at = '0000-00-00 00:00:00' and mp.module_id = " . $module_id . " and l.location_status = '1' and l.compatibility_status = '1' and t.virtual_production_status = '1' group by l.location_id";
        $res = $this->db->query($sql);
        if ($res->num_rows() > 0) {
            return $res->result();
        } else {
            return false;
        }
    }
    public function machineList_New($module_id)
    {
        $user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
        $user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        if ($user_role == 3) {
            $sql = "select l.location_id,l.location_name from locations as l join ank_tags as t on t.resource_id = l.location_id join machine_maps as mp on mp.location_id = l.location_id join users as u on FIND_IN_SET(l.location_id, u.user_resources) where l.deleted_at = '0000-00-00 00:00:00' and t.deleted_at = '0000-00-00 00:00:00' and mp.module_id = " . $module_id . " and l.location_status = '1' and l.compatibility_status = '1' AND l.planning_required_status = 1 and u.user_id = " . $user_id . " group by l.location_id";
            //  and t.virtual_production_status = '1'
        } else {
            $sql = "select l.location_id,l.location_name from locations as l join ank_tags as t on t.resource_id = l.location_id join machine_maps as mp on mp.location_id = l.location_id where l.deleted_at = '0000-00-00 00:00:00' and t.deleted_at = '0000-00-00 00:00:00' and mp.module_id = " . $module_id . " and l.location_status = '1' and l.compatibility_status = '1' AND l.planning_required_status = 1 group by l.location_id";
            //  and t.virtual_production_status = '1'
        }
        $res = $this->db->query($sql);
        if ($res->num_rows() > 0) {
            return $res->result();
        } else {
            return false;
        }
    }
    public function moduleWiseLoction($module_id, $location_id = 0)
    {
        $cond = "";
        if ($location_id > 0) {
            $cond = " AND l.location_id = " . $location_id . " ";
        }
        $res = $this->db->query("select l.location_id,l.location_name,l.company_id from locations as l join machine_maps as mp on mp.location_id = l.location_id where l.deleted_at = '0000-00-00 00:00:00' " . $cond . " and mp.module_id = " . $module_id . " and l.location_status = '1' and l.compatibility_status = '1' AND l.planning_required_status = 1 group by l.location_id ORDER BY l.location_id");
        return $res->num_rows() > 0 ? $res->result() : array();
    }
    public function machineListCompanyWise($company_id, $user_role = 0, $user_id = 0, $resource_id = 0, $module_id = 0)
    {

        if ($user_role == 0) {
            $user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
        }
        if ($user_id == 0) {
            $user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        }
        $wh = "";
        if ($resource_id) {
            $wh = " AND l.location_id = " . $resource_id;
        }
        if ($user_role == 3) {
            if ($module_id) {
                $sql = "select l.* from locations as l join users as u on FIND_IN_SET(l.location_id, u.user_resources) join machine_maps mp on mp.location_id = l.location_id where l.deleted_at = '0000-00-00 00:00:00' and l.location_status = '1' and (l.compatibility_status = '1' || l.batch_compatible = '1') " . $wh . " and u.user_id = " . $user_id . " and l.company_id = " . $company_id . " and mp.module_id = " . $module_id . " group by l.location_id";
            } else {
                $sql = "select l.* from locations as l join users as u on FIND_IN_SET(l.location_id, u.user_resources) where l.deleted_at = '0000-00-00 00:00:00' and l.location_status = '1' and (l.compatibility_status = '1' || l.batch_compatible = '1') " . $wh . " and u.user_id = " . $user_id . " and l.company_id = " . $company_id . " group by l.location_id";
            }
        } else {
            if ($module_id) {
                $sql = "select l.* from locations as l join machine_maps mp on mp.location_id = l.location_id where l.deleted_at = '0000-00-00 00:00:00' and l.location_status = '1' " . $wh . " and (l.compatibility_status = '1' || l.batch_compatible = '1') and l.company_id = " . $company_id . " and mp.module_id = " . $module_id . " group by l.location_id";
            } else {
                $sql = "select l.* from locations as l where l.deleted_at = '0000-00-00 00:00:00' and l.location_status = '1' " . $wh . " and (l.compatibility_status = '1' || l.batch_compatible = '1') and l.company_id = " . $company_id . " group by l.location_id";
            }
        }
        $res = $this->db->query($sql);
        if ($res->num_rows() > 0) {
            return $res->result();
        } else {
            return false;
        }
    }
    public function getHWConsumption($shiftStart, $shiftEnd)
    {
        if (!empty($shiftStart) && !empty($shiftEnd)) {

            $res1 = $this->db->query("SELECT sum(tag2549) as tag_2549_total FROM plc_floattable_2121 where tag2548 = '1' and (created_at BETWEEN '" . $shiftStart . "' AND '" . $shiftEnd . "')");
            // echo $this->db->last_query().'<br>';
            $res2 = $this->db->query("SELECT sum(tag1890) as tag_1890_total FROM plc_floattable_2121 where tag1755 = '1' and (created_at BETWEEN '" . $shiftStart . "' AND '" . $shiftEnd . "')");
            // echo $this->db->last_query().'<br>';

            $res3 = $this->db->query("SELECT sum(tag1891) as tag_1891_total FROM plc_floattable_2121 where tag1755 = '1' and (created_at BETWEEN '" . $shiftStart . "' AND '" . $shiftEnd . "')");

            $result1 = $res1->num_rows() > 0 ? $res1->row()->tag_2549_total : 0;
            $result2 = $res2->num_rows() > 0 ? $res2->row()->tag_1890_total : 0;
            $result3 = $res3->num_rows() > 0 ? $res3->row()->tag_1891_total : 0;
            $total_cunsumption = ($result1 + $result2);
            return round((($total_cunsumption - $result3) / 1000), 2);
            // return round((($result1 + $result2) / 1000),2);
        } else {
            return 0;
        }
    }
    public function getUptimeData($array_arg)
    {
        $this->db->select("*");
        $this->db->from($array_arg['table_name']);

        $whereOr = "((start_at BETWEEN '" . $array_arg['fromdate'] . "' AND '" . $array_arg['todate'] . "' ) OR (end_at BETWEEN '" . $array_arg['fromdate'] . "' AND '" . $array_arg['todate'] . "' ))";
        $this->db->where($whereOr);
        $this->db->where("tag_data", $array_arg['tag_data']);
        $res = $this->db->get();
        if ($res->num_rows() > 0) {
            return $res->result();
        } else {
            return false;
        }
    }
    public function getUptimeData_new($array_arg)
    {

        $select_new = "*, CASE WHEN start_at <  '" . $array_arg['fromdate'] . "' THEN TIMESTAMPDIFF(MINUTE, start_at,'" . $array_arg['fromdate'] . "') ELSE 0 END AS start_diff, CASE WHEN end_at >  '" . $array_arg['todate'] . "' THEN TIMESTAMPDIFF(MINUTE, '" . $array_arg['todate'] . "',end_at) ELSE 0 END AS end_diff,TIMESTAMPDIFF(MINUTE, start_at,end_at) as total_downtime";
        $this->db->select($select_new);
        $this->db->from($array_arg['table_name']);
        $whereOr = "";
        // if(!empty($array_arg['date_arr'])){
        //     $i = 1;
        //     foreach ($array_arg['date_arr'] as $key => $value) {
        //         if($i == count($array_arg['date_arr'])){
        //             $whereOr .= "((TIMESTAMP(start_at) BETWEEN '".$value->start_time."' AND '".$value->end_time."' ) AND (TIMESTAMP(end_at) BETWEEN '".$value->start_time."' AND '".$value->end_time."' ))";
        //         }else{
        //             $whereOr .= "((TIMESTAMP(start_at) BETWEEN '".$value->start_time."' AND '".$value->end_time."' ) AND (TIMESTAMP(end_at) BETWEEN '".$value->start_time."' AND '".$value->end_time."' )) OR ";
        //         }
        //         $i++;
        //     }
        // }else{
        $whereOr = "((TIMESTAMP(start_at) BETWEEN '" . $array_arg['fromdate'] . "' AND '" . $array_arg['todate'] . "') OR (TIMESTAMP(end_at) BETWEEN '" . $array_arg['fromdate'] . "' AND '" . $array_arg['todate'] . "' ))";
        // }
        // echo $whereOr;exit();
        $this->db->where($whereOr);
        $this->db->where("tag_data", $array_arg['tag_data']);
        $this->db->order_by("start_at", "ASC");
        $res = $this->db->get();
        // echo $this->db->last_query();exit();
        if ($res->num_rows() > 0) {
            return $res->result();
        } else {
            return false;
        }
    }
    public function getMasterDowntime($array_arg)
    {
        $sql = "SELECT SUM(mst.diff_downtime) as total_downtime FROM (SELECT mt.total_downtime - (mt.start_diff + mt.end_diff + CASE WHEN mt.planned_downtime is not null THEN mt.planned_downtime ELSE 0 END) as diff_downtime FROM (SELECT bd.*,CASE WHEN bd.start_at < '" . $array_arg['fromdate'] . "' THEN TIMESTAMPDIFF(MINUTE, bd.start_at, '" . $array_arg['fromdate'] . "' ) ELSE 0 END AS start_diff, CASE WHEN bd.end_at > '" . $array_arg['todate'] . "' THEN TIMESTAMPDIFF(MINUTE, '" . $array_arg['todate'] . "', bd.end_at) ELSE 0 END AS end_diff, TIMESTAMPDIFF(MINUTE, bd.start_at, bd.end_at) as total_downtime,(select sum(downtime_minutes) FROM tbl_up_down_time_reason where booean_dashboard_id = bd.id and reason_id IN(123456, 123457, 123458, 123459)) as planned_downtime FROM " . $array_arg['table_name'] . " as bd WHERE ((TIMESTAMP(bd.start_at) BETWEEN '" . $array_arg['fromdate'] . "' AND '" . $array_arg['todate'] . "') OR (TIMESTAMP(bd.end_at) BETWEEN '" . $array_arg['fromdate'] . "' AND '" . $array_arg['todate'] . "' )) AND bd.tag_data = '" . $array_arg['tag_data'] . "' ORDER BY bd.start_at ASC) as mt) AS mst";
        $res = $this->db->query($sql);
        if ($res->num_rows() > 0) {
            return $res->row()->total_downtime;
        } else {
            return 0;
        }
    }
    public function getBooleanDashboardData($id, $resource_id)
    {
        $this->db->select("*");
        $this->db->from("plc_floattable_" . $resource_id . "_boolean_dashboard");
        $this->db->where("id", $id);
        $res = $this->db->get();
        if ($res->num_rows() > 0) {
            return $res->row();
        } else {
            return false;
        }
    }
    public function timeCalculation($array_arg)
    {
        $this->db->select("*");
        $this->db->from($array_arg['table_name']);
        $whereOr = "((start_at BETWEEN '" . $array_arg['fromdate'] . "' AND '" . $array_arg['todate'] . "' ) OR (end_at BETWEEN '" . $array_arg['fromdate'] . "' AND '" . $array_arg['todate'] . "' ))";
        $this->db->where($whereOr);
        if (!empty($array_arg['tag_id'])) {
            $this->db->where("tag", $array_arg['tag_id']);
        }
        $this->db->where("tag_data", $array_arg['tag_data']);
        $res = $this->db->get();
        // echo $this->db->last_query().'<br>';
        $total_time = 0;
        if ($res->num_rows() > 0) {
            $dataList = $res->result();
            foreach ($dataList as $key => $row) {
                $to_time = strtotime($row->end_at);
                $from_time = strtotime($row->start_at);
                $minutesDiff = round(abs($to_time - $from_time) / 60);
                $total_time = $total_time + $minutesDiff;
            }
        }
        return $total_time;
    }
    public function getUptime($array_arg)
    {
        $tablename = $array_arg['table_name'] ?? '';
        if ($this->db->table_exists($tablename) && $array_arg['tag_id'] != '') {
            $checkProd = $this->db->query("SHOW COLUMNS FROM $tablename LIKE '" . $array_arg['tag_id'] . "' ");
            if ($checkProd->num_rows() > 0) {
                $sql = "SELECT COUNT(t1." . $array_arg['tag_id'] . ") AS uptime FROM " . $array_arg['table_name'] . " t1 WHERE t1." . $array_arg['tag_id'] . " = " . $array_arg['tag_status'] . " AND (t1.created_at BETWEEN '" . $array_arg['fromdate'] . "' AND '" . $array_arg['todate'] . "') ";
                // echo $sql;exit();
                $res = $this->db->query($sql);

                if ($res->num_rows() > 0) {
                    return $res->row()->uptime;
                } else {
                    return 0;
                }
            } else {
                return 0;
            }
        } else {
            return false;
        }
    }
    public function get_count_bool_data($array_arg)
    {
        $sql = "SELECT ";
        if ($array_arg['production_tag'] != '') {
            $sql .= 'SUM(' . $array_arg['production_tag'] . ') as ' . $array_arg['production_tag'] . ',';
        }
        if ($array_arg['tag_id'] != '') {
            $sql .= ' created_at as shift_time,DATE(created_at) AS created_at ,HOUR(created_at) AS created_hour, ' . $array_arg['tag_id'] . ' as tag_data, COUNT(' . $array_arg['tag_id'] . ') as data_count FROM ' . $array_arg['tablename'] . ' WHERE ' . $array_arg['tag_id'] . ' IS NOT NULL  AND (timestamp(created_at) >= "' . $array_arg['fromdate'] . '" AND timestamp(created_at) <= "' . $array_arg['todate'] . '") order by id desc';
            // echo $sql; exit();
            $res = $this->db->query($sql);
            if ($res->num_rows() > 0) {
                return $res->row();
            } else {
                return false;
            }
        } else {
            return false;
        }
    }
    public function getActiveResourceList($graph_id)
    {
        $res = $this->db->query("SELECT wd.*,ls.location_name,tg.tag_type FROM tbl_weld_insight_resource_data as wd JOIN locations AS ls ON ls.location_id = wd.resource_id JOIN ank_tags AS tg ON tg.tag_id = wd.tag_id WHERE wd.graph_id = " . $graph_id . " GROUP BY wd.resource_id");
        if ($res->num_rows() > 0) {
            return $res->result();
        } else {
            return false;
        }
    }
    public function getPlannedSKUList($location_id, $fromdate, $starttime, $endtime)
    {
        $sql = "SELECT mould_name AS module_name FROM tbl_production_planning_data WHERE  resource_id = " . $location_id . " AND report_date = '" . $fromdate . "' AND (('" . $starttime . "' BETWEEN starttime_working AND endtime_working) OR ('" . $endtime . "' BETWEEN starttime_working AND endtime_working)) GROUP BY model_id";
        $res = $this->db->query($sql);
        if ($res->num_rows() > 0) {
            return $res->row()->module_name;
        } else {
            return false;
        }
    }
    public function get_top_fill_boolean_data($location_id)
    {
        $booleankpi = $this->getBooleanKpi($location_id, 0, '1');
        // echo $this->db->last_query();
        $module = $this->Sitefunction->getIdWiseData('modules', 'module_id', $this->module_id);
        if (!empty($module) && $module->row_table_reporting == '0') {
            $table_name_temp = "plc_floattable_" . $location_id;
        } else {
            $table_name_temp = "plc_floattable_" . $location_id . "_countbool";
        }
        $todate = date('Y-m-d');
        $dataArray = array();
        if (!empty($booleankpi) && $booleankpi != false) {
            foreach ($booleankpi as $key => $value) {
                $columns = "tag" . $value->tag_id;
                $tag_operator = $value->operator_type;
                $boolean_val = $value->kpi_value;
                $background_color = "#FFFFFF";
                $lastValue = $this->lastDataRow($table_name_temp, $columns, $todate);
                // echo $this->db->last_query();
                // if($lastValue != '' && $boolean_val != '' && !empty($tag_operator)){
                if ($tag_operator == '=') {
                    if ($lastValue == $boolean_val) {
                        $dataArray[$key]['kpi_value'] = $value->if_value;
                        $background_color = $value->if_color;
                    } else {
                        $dataArray[$key]['kpi_value'] = $value->else_kpi_value;
                        $background_color = $value->else_color;
                    }
                }
                if ($tag_operator == '!=') {
                    if ($lastValue != $boolean_val) {
                        $dataArray[$key]['kpi_value'] = $value->if_value;
                        $background_color = $value->if_color;
                    } else {
                        $dataArray[$key]['kpi_value'] = $value->else_kpi_value;
                        $background_color = $value->else_color;
                    }
                }
                if ($tag_operator == '<=') {
                    if ($lastValue <= $boolean_val) {
                        $dataArray[$key]['kpi_value'] = $value->if_value;
                        $background_color = $value->if_color;
                    } else {
                        $dataArray[$key]['kpi_value'] = $value->else_kpi_value;
                        $background_color = $value->else_color;
                    }
                }
                if ($tag_operator == '>=') {
                    if ($lastValue >= $boolean_val) {
                        $dataArray[$key]['kpi_value'] = $value->if_value;
                        $background_color = $value->if_color;
                    } else {
                        $dataArray[$key]['kpi_value'] = $value->else_kpi_value;
                        $background_color = $value->else_color;
                    }
                }
                $dataArray[$key]['kpi_label'] = $value->kpi_label;
                $dataArray[$key]['tag_color'] = $background_color;
                // }
            }
        }
        return $dataArray;
    }
    public function get_boolean_tag_status_kpi($array_arg = array())
    {
        if (!empty($array_arg)) {
            $kpi_data = array();
            $tablename = "plc_floattable_" . $array_arg['resource_id'] . "_countbool";
            $today = date('Y-m-d');
            $this->db->select("*");
            $this->db->from("tbl_boolean_status_tag_kpi");
            $this->db->where("module_id", $array_arg['module_id']);
            $this->db->where("resource_id", $array_arg['resource_id']);
            if ($array_arg['top_fill']) {
                $this->db->where("top_fill", $array_arg['top_fill']);
            } else {
                if ($array_arg['group_id']) {
                    $this->db->where("group_id", $array_arg['group_id']);
                }
            }
            $this->db->where("kpi_status", "1");
            $res = $this->db->get();
            if ($res->num_rows() > 0) {
                $result = $res->row();
                $tag_id = "tag" . $result->tag_id;
                $kpi_data['kpi_label'] = $result->kpi_label ?? '';
                if ($this->db->table_exists($tablename)) {
                    $this->db->select("*");
                    $this->db->from($tablename);
                    $this->db->where("DATE(created_at)", $today);
                    $this->db->order_by("id", "DESC");
                    $this->db->limit(1);
                    $sq = $this->db->get();
                    $data = $sq->num_rows() > 0 ? $sq->row() : false;
                    if (!empty($data) && $data->$tag_id != '') {
                        $lastValue = $data->$tag_id;
                        if ($lastValue == 0 || $lastValue == '0') {
                            $kpi_data['kpi_value'] = $result->value_0_label ?? '';
                            $kpi_data['background'] = '#FFFFFF';
                            $kpi_data['color'] = '#000000';
                        }
                        if ($lastValue == 1 || $lastValue == '1') {
                            $kpi_data['kpi_value'] = $result->value_1_label ?? '';
                            $kpi_data['background'] = '#0000ff';
                            $kpi_data['color'] = '#FFFFFF';
                        }
                        if ($lastValue == 2 || $lastValue == '2') {
                            $kpi_data['kpi_value'] = $result->value_2_label ?? '';
                            $kpi_data['background'] = '#008000';
                            $kpi_data['color'] = '#FFFFFF';
                        }
                        if ($lastValue == 3 || $lastValue == '3') {
                            $kpi_data['kpi_value'] = $result->value_3_label ?? '';
                            $kpi_data['background'] = '#ffa500';
                            $kpi_data['color'] = '#FFFFFF';
                        }
                        if ($lastValue == 4 || $lastValue == '4') {
                            $kpi_data['kpi_value'] = $result->value_4_label ?? '';
                            $kpi_data['background'] = '#ff0000';
                            $kpi_data['color'] = '#FFFFFF';
                        }
                    }
                }
            }
            return $kpi_data;
        }
    }

    // @Nilesh@12072024##- check last data status 
    public function checkLastIntervaldata($location_id)
    {
        $tablename = 'plc_floattable_' . $location_id;
        if ($this->db->table_exists($tablename)) {
            $minutesdiff = $this->db->query("SELECT TIMESTAMPDIFF(MINUTE, created_at, '" . CURRENT_DATETIME . "') AS minutes_difference FROM " . $tablename . " ORDER BY created_at DESC LIMIT 1")->row()->minutes_difference ?? 0;
            if ($minutesdiff >= 5) {
                // echo $this->db->last_query();exit;
                return true;
            } else {
                return false;
            }
        } else {
            return false;
        }
    }
    // @Nilesh@12072024##last notification check 
    public function lastNotiInterval($id, $location_id, $time_duration)
    {
        $minutesdiff = $this->db->query("SELECT TIMESTAMPDIFF(MINUTE, created_at, '" . CURRENT_DATETIME . "') AS minutes_difference FROM tbl_iot_trigger_notification WHERE alert_id = " . $id . " AND location_id = " . $location_id . " ORDER BY created_at DESC LIMIT 1")->row()->minutes_difference ?? 0;
        // echo $this->db->last_query();exit;
        if ($minutesdiff <= 0 ||  $minutesdiff >= $time_duration) {
            return true;
        } else {
            return false;
        }
    }

    // @Nilesh@24052024##check machine status 
    public function machineStatusCheck($resource_id, $time_duration, $status_tag, $last_created_at)
    {
        $table_name_temp = 'plc_floattable_' . $resource_id;
        if ($this->db->table_exists($table_name_temp)) {
            $current_time = CURRENT_DATETIME;
            if ($last_created_at == "") {
                $last_created_at = date('Y-m-d H:i:s', strtotime('-' . $time_duration . ' minutes', strtotime(CURRENT_DATETIME)));
            }
            // $convertedTime = date('Y-m-d H:i:s', strtotime('-'.$time_duration.' minutes', strtotime(CURRENT_DATETIME)));
            // $sql = "SELECT * FROM ".$table_name_temp." WHERE timestamp(created_at)  BETWEEN '".$convertedTime."' AND '".$current_time."' AND ".$status_tag." = 0 ORDER BY id DESC LIMIT ".$time_duration;

            $result = $this->db->query("SELECT * FROM " . $table_name_temp . " WHERE timestamp(created_at)  BETWEEN '" . $last_created_at . "' AND '" . $current_time . "' ORDER BY id DESC LIMIT " . $time_duration)->result() ?? array();
            // echo $this->db->last_query();echo "<br>";
            if (!empty($result)) {
                $status_return = true;
                if (count($result) == $time_duration) {
                    foreach ($result as $key => $value) {
                        if ($value->$status_tag != 0) {
                            $status_return = false;
                        }
                    }
                }
                return $status_return;
            } else {
                return false;
            }

            // echo $status_return;exit;
            // $res = $this->db->query($sql);
            // if($res->num_rows() > 0){
            //     return $res->result();
            // }else{
            //     return false;
            // }
        } else {
            return false;
        }
    }
    // end

    // @Nilesh@19022025##location list module wise
    public function machine_list_module_wise($module_id, $location_id = 0)
    {
        $cond = "";
        if ($location_id > 0) {
            $cond = " AND l.location_id = " . $location_id . " ";
        }
        $res = $this->db->query("select l.location_id,l.location_name,l.company_id from locations as l join machine_maps as mp on mp.location_id = l.location_id where l.deleted_at = '0000-00-00 00:00:00' " . $cond . " and mp.module_id = " . $module_id . " and l.location_status = '1' and l.compatibility_status = '1'  group by l.location_id ORDER BY l.location_id");
        return $res->num_rows() > 0 ? $res->result() : array();
    }
    // end
}
