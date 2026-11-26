<?php

Class NotificationTemplateModel extends CI_Model
{
    protected $table_module_email_templates = 'module_email_templates';
    protected $table_module_email_template_rules = 'module_email_template_rules';

    public function getModuleEmailTemplateList($array_arg)
    {
        $this->db->select('id,template_name,send_push,send_attachment,created_at');
        $this->db->from($this->table_module_email_templates);
        $this->db->where("deleted_at", "0000-00-00 00:00:00");
        $this->db->where("module_id", $array_arg['module_id']);

        if ($array_arg['searchValue']) {
            $this->db->having("(id LIKE " . $this->sqlSearchLike($array_arg['searchValue']) . " OR template_name LIKE " . $this->sqlSearchLike($array_arg['searchValue']) . ")", null, false);
        }

        if ($array_arg['sortName'] && $array_arg['sortValue']) {
            $this->db->order_by($array_arg['sortName'],$array_arg['sortValue']);
        }
        else
        {
            $this->db->order_by('created_at', 'DESC');
        }

        if ($array_arg['is_limit']) {
            $this->db->limit($array_arg['rowperpage'], $array_arg['start']);
        }

        $res = $this->db->get();

        if (!$res->num_rows() > 0) {
            return $array_arg['is_total'] ? 0 : array();
        }

        if ($array_arg['is_total']) {
            return count($res->result());
        }
        
        if ($res->num_rows() > 0) {
            return $res->result();
        } else {
            return array();
        }
    }

    public function getModuleEmailTemplateRules($array_arg)
    {
        $this->db->select(
            "etr.id as id,
            etr.rule_name as rule_name,
            etr.created_at as created_at,
            fvf.fvf_main_form_name,
            fvf.fvf_main_form_id,
            GROUP_CONCAT(CONCAT('#',fvf.fvf_main_form_id,'-',fvf.fvf_main_form_name) SEPARATOR '<br>') AS checksheet_name,
            met.template_name as template_name,
            met.id as template_id,
            etr.status as status
            ");
        $this->db->from($this->table_module_email_template_rules. " etr");
        $this->db->join('form_via_form_main_forms fvf', 'FIND_IN_SET(fvf.fvf_main_form_id, etr.checksheet_id)');
        $this->db->join('module_email_templates met', 'met.id=etr.template_id', 'INNER JOIN');
        $this->db->where("etr.deleted_at", "0000-00-00 00:00:00");
        $this->db->where("etr.module_id", $array_arg['module_id']);
        $this->db->group_by('etr.id');

        if ($array_arg['searchValue']) {
            $this->db->having("(etr.id LIKE " . $this->sqlSearchLike($array_arg['searchValue']) . " OR etr.rule_name LIKE " . $this->sqlSearchLike($array_arg['searchValue']) . " OR met.template_name LIKE " . $this->sqlSearchLike($array_arg['searchValue']) . " OR (fvf.fvf_main_form_name LIKE " . $this->sqlSearchLike($array_arg['searchValue']) . ") OR (fvf.fvf_main_form_id LIKE " . $this->sqlSearchLike($array_arg['searchValue']) . "))", null, false);
        }

        if ($array_arg['sortName'] && $array_arg['sortValue']) {
            $this->db->order_by($array_arg['sortName'],$array_arg['sortValue']);
        }
        else
        {
            $this->db->order_by('etr.created_at', 'DESC');
        }

        if ($array_arg['is_limit']) {
            $this->db->limit($array_arg['rowperpage'], $array_arg['start']);
        }

        $res = $this->db->get();

        if (!$res->num_rows() > 0) {
            return $array_arg['is_total'] ? 0 : array();
        }

        if ($array_arg['is_total']) {
            return count($res->result());
        }
        
        if ($res->num_rows() > 0) {
            return $res->result();
        } else {
            return array();
        }
    }

    private function sqlSearchLike($value)
    {
        return $this->db->escape('%' . (string) $value . '%');
    }

}
?> 