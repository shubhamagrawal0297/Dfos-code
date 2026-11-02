<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Reads audit ids out of a write statement that can change activity Pending/Completed.
 */
class Audit_workflow_sql {

    public static function capture($sql)
    {
        $empty = array('ids' => array(), 'form_ids' => array());
        $statement = ltrim((string) $sql);
        $operation = strtoupper(substr($statement, 0, 6));
        if (!in_array($operation, array('INSERT', 'UPDATE', 'DELETE', 'REPLAC'), true)) {
            return $empty;
        }
        if (stripos($statement, 'fvf_audit_workflow_refresh') !== false
            || stripos($statement, 'audit_workflow_status') !== false) {
            return $empty;
        }

        $table = self::tableName($statement);
        if ($table === '') {
            return $empty;
        }
        if (!self::statementMatters($table, $operation, $statement)) {
            return $empty;
        }

        $ids = self::columnIds($statement, 'fvf_main_audit_id');
        $ids = array_merge($ids, self::columnIds($statement, 'linked_mainaudit_id'));
        if ($table === 'form_via_form_ifblock_status') {
            $ids = array_merge($ids, self::columnIds($statement, 'audit_id'));
        }
        if ($operation === 'INSERT' || $operation === 'REPLAC') {
            $ids = array_merge($ids, self::insertedIds($statement, $table));
        }

        return array(
            'ids' => self::uniqueIds($ids),
            'form_ids' => ($table === 'form_via_form_main_forms' || $table === 'form_via_form_main_audits')
                ? self::uniqueIds(self::columnIds($statement, 'fvf_main_form_id'))
                : array(),
        );
    }

    private static function tableName($sql)
    {
        $tables = array(
            'form_via_form_main_audit_answers',
            'form_via_form_main_audits',
            'form_via_form_ifblock_status',
            'form_via_form_main_forms',
        );
        foreach ($tables as $table) {
            if (preg_match('/\b' . preg_quote($table, '/') . '\b/i', $sql)) {
                return $table;
            }
        }
        return '';
    }

    private static function statementMatters($table, $operation, $sql)
    {
        if ($table === 'form_via_form_main_audits') {
            if ($operation === 'INSERT' || $operation === 'REPLAC' || $operation === 'DELETE') {
                return true;
            }
            return self::containsAny($sql, array('approve_status', 'approval_type', 'deleted_at', 'is_draft_save', 'linked_mainaudit_id'));
        }
        if ($table === 'form_via_form_main_audit_answers') {
            if ($operation === 'DELETE') {
                return true;
            }
            return self::containsAny($sql, array('is_nc_marked', 'task_status', 'deleted_at'));
        }
        if ($table === 'form_via_form_ifblock_status') {
            if ($operation === 'INSERT' || $operation === 'DELETE' || $operation === 'REPLAC') {
                return true;
            }
            return self::containsAny($sql, array('is_auditable', 'is_terminate', 'audit_id', 'form_id'));
        }
        if ($operation === 'DELETE') {
            return true;
        }
        return self::containsAny($sql, array('is_approval_required', 'is_secondary', 'deleted_at'));
    }

    private static function containsAny($sql, array $needles)
    {
        foreach ($needles as $needle) {
            if (preg_match('/\b' . preg_quote($needle, '/') . '\b/i', $sql)) {
                return true;
            }
        }
        return false;
    }

    private static function columnIds($sql, $column)
    {
        $ids = array();
        $pattern = '/(?<![A-Za-z0-9_])`?' . preg_quote($column, '/') . '`?(?![A-Za-z0-9_])\s*(?:=|IN)\s*\(?\s*([0-9,\s\'\"]+)\)?/i';
        if (preg_match_all($pattern, $sql, $matches)) {
            foreach ($matches[1] as $list) {
                $ids = array_merge($ids, self::numbersIn($list));
            }
        }
        return $ids;
    }

    private static function insertedIds($sql, $table)
    {
        if (!preg_match('/\binsert\s+into\s+`?' . preg_quote($table, '/') . '`?\s*\((.*?)\)\s*values\s*(.+)$/is', $sql, $match)) {
            return array();
        }
        $columns = array();
        foreach (explode(',', $match[1]) as $column) {
            $columns[] = strtolower(trim($column, " `\t\n\r"));
        }
        $wanted = array('fvf_main_audit_id', 'linked_mainaudit_id');
        if ($table === 'form_via_form_ifblock_status') {
            $wanted[] = 'audit_id';
        }
        $positions = array();
        foreach ($wanted as $column) {
            $position = array_search($column, $columns, true);
            if ($position !== false) {
                $positions[$column] = $position;
            }
        }
        if (!$positions) {
            return array();
        }

        $ids = array();
        foreach (self::valueTuples($match[2]) as $tuple) {
            $values = self::splitTuple($tuple);
            foreach ($positions as $position) {
                if (!isset($values[$position])) {
                    continue;
                }
                $number = self::numericValue($values[$position]);
                if ($number > 0) {
                    $ids[] = $number;
                }
            }
        }
        return $ids;
    }

    private static function valueTuples($valuesSql)
    {
        $tuples = array();
        $length = strlen($valuesSql);
        $depth = 0;
        $start = null;
        $inQuote = false;
        $quote = '';
        for ($i = 0; $i < $length; $i++) {
            $char = $valuesSql[$i];
            if ($inQuote) {
                if ($char === '\\') {
                    $i++;
                    continue;
                }
                if ($char === $quote) {
                    $inQuote = false;
                }
                continue;
            }
            if ($char === "'" || $char === '"') {
                $inQuote = true;
                $quote = $char;
                continue;
            }
            if ($char === '(') {
                if ($depth === 0) {
                    $start = $i + 1;
                }
                $depth++;
                continue;
            }
            if ($char === ')' && $depth > 0) {
                $depth--;
                if ($depth === 0 && $start !== null) {
                    $tuples[] = substr($valuesSql, $start, $i - $start);
                    $start = null;
                }
            }
        }
        return $tuples;
    }

    private static function splitTuple($tuple)
    {
        $values = array();
        $length = strlen($tuple);
        $start = 0;
        $depth = 0;
        $inQuote = false;
        $quote = '';
        for ($i = 0; $i < $length; $i++) {
            $char = $tuple[$i];
            if ($inQuote) {
                if ($char === '\\') {
                    $i++;
                    continue;
                }
                if ($char === $quote) {
                    $inQuote = false;
                }
                continue;
            }
            if ($char === "'" || $char === '"') {
                $inQuote = true;
                $quote = $char;
                continue;
            }
            if ($char === '(') {
                $depth++;
                continue;
            }
            if ($char === ')' && $depth > 0) {
                $depth--;
                continue;
            }
            if ($char === ',' && $depth === 0) {
                $values[] = trim(substr($tuple, $start, $i - $start));
                $start = $i + 1;
            }
        }
        $values[] = trim(substr($tuple, $start));
        return $values;
    }

    private static function numericValue($value)
    {
        $value = trim($value, " \t\n\r'\"");
        if ($value === '' || !ctype_digit($value)) {
            return 0;
        }
        return (int) $value;
    }

    private static function numbersIn($list)
    {
        $ids = array();
        if (preg_match_all('/\d+/', $list, $matches)) {
            foreach ($matches[0] as $number) {
                $ids[] = (int) $number;
            }
        }
        return $ids;
    }

    private static function uniqueIds(array $ids)
    {
        $unique = array();
        foreach ($ids as $id) {
            $id = (int) $id;
            if ($id > 0) {
                $unique[$id] = $id;
            }
        }
        return array_values($unique);
    }
}
