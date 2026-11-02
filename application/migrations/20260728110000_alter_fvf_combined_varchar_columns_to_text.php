<?php
defined('BASEPATH') OR exit('No direct script access allowed');
//@mitesh@28072026#fvf_combined-varchar-to-text - Online convert limited VARCHAR columns to TEXT without long table rebuild locks

/**
 * Converts selected VARCHAR columns on fvf_combined to TEXT using an online strategy:
 * 1) ADD shadow TEXT columns (ALGORITHM=INSTANT)
 * 2) Dual-write triggers so live inserts/updates stay in sync
 * 3) Chunked backfill (row updates only; no table copy lock)
 * 4) Brief metadata lock to swap column names + drop old VARCHAR columns
 *
 * Direct MODIFY VARCHAR→TEXT uses ALGORITHM=COPY and rebuilds the whole table,
 * which is unsafe on a very large fvf_combined.
 */
class Migration_Alter_fvf_combined_varchar_columns_to_text extends CI_Migration {

    protected $table = 'fvf_combined';
    protected $batchSize = 5000;
    protected $shadowSuffix = '_vt_mig';
    protected $oldSuffix = '_old_vt';
    protected $insertTrigger = 'fvf_combined_bi_varchar_to_text';
    protected $updateTrigger = 'fvf_combined_bu_varchar_to_text';

    /** @var array column => original varchar length (for down()) */
    protected $columns = array(
        'shift_name' => 255,
        'main_form_name' => 255,
        'approver_remark' => 255,
        'site_name' => 255,
        'plant_name' => 255,
        'department_name' => 255,
        'machine_name' => 255,
        'subresource_name' => 255,
        'line_name' => 255,
        'sku_name' => 255,
        'section_name' => 255,
        'answer_image' => 255,
        'question_option_id' => 255,
        'question_option_value' => 255,
        'answer_option_value' => 255,
        'nc_remark' => 255,
        'task_responsibility_name' => 50,
        'task_completion_image' => 255,
        'opt_questionname' => 255,
        'universal_tag_form' => 100,
        'universal_tag_section' => 100,
        'universal_tag_question' => 100,
        'ans_opt_question_id' => 255,
        'title' => 255,
        'tag_value' => 100,
        'answer_attachment' => 255,
        'bot_engine' => 250,
        'email' => 60,
    );

    protected function _runAlter($sql)
    {
        $dbDebug = $this->db->db_debug;
        $this->db->db_debug = FALSE;
        $result = $this->db->query($sql);
        $error = $this->db->error();
        $this->db->db_debug = $dbDebug;

        return array(
            'success' => ($result !== FALSE && (int) $error['code'] === 0),
            'message' => isset($error['message']) ? $error['message'] : '',
            'code' => isset($error['code']) ? (int) $error['code'] : 0,
        );
    }

    protected function _alterWithFallback(array $attempts)
    {
        foreach ($attempts as $label => $sql) {
            echo "Trying {$label}...\n";
            $result = $this->_runAlter($sql);
            if ($result['success']) {
                echo "Succeeded using {$label}.\n";
                return TRUE;
            }
            echo "Failed ({$result['message']}).\n";
        }
        return FALSE;
    }

    protected function _columnDataType($column)
    {
        $sql = "SELECT DATA_TYPE, CHARACTER_MAXIMUM_LENGTH
                FROM information_schema.COLUMNS
                WHERE TABLE_SCHEMA = DATABASE()
                  AND TABLE_NAME = ?
                  AND COLUMN_NAME = ?
                LIMIT 1";
        $row = $this->db->query($sql, array($this->table, $column))->row_array();
        if (empty($row)) {
            return NULL;
        }
        return strtolower($row['DATA_TYPE']);
    }

    protected function _shadowName($column)
    {
        return $column . $this->shadowSuffix;
    }

    protected function _oldName($column)
    {
        return $column . $this->oldSuffix;
    }

    protected function _columnsNeedingConversion()
    {
        $needed = array();
        foreach ($this->columns as $column => $length) {
            if (!$this->db->field_exists($column, $this->table)) {
                echo "Skip missing column '{$column}'.\n";
                continue;
            }
            $type = $this->_columnDataType($column);
            if ($type === 'text' || $type === 'mediumtext' || $type === 'longtext') {
                echo "Skip '{$column}' (already {$type}).\n";
                continue;
            }
            $needed[$column] = $length;
        }
        return $needed;
    }

    protected function _dropTriggerIfExists($triggerName)
    {
        $this->_runAlter("DROP TRIGGER IF EXISTS `{$triggerName}`");
    }

    protected function _disableLongTransaction()
    {
        // Chunked UPDATEs must auto-commit. An outer `Migrate` transaction would hold undo/locks for hours.
        $this->db->query('SET SESSION autocommit = 1');
        while (isset($this->db->trans_depth) && (int) $this->db->trans_depth > 0) {
            $this->db->trans_commit();
        }
    }

    protected function _createDualWriteTriggers(array $columns)
    {
        // Single SET (no BEGIN/END) keeps this compatible with CI mysqli query().
        $assignments = array();
        foreach ($columns as $column => $length) {
            $shadow = $this->_shadowName($column);
            $assignments[] = "NEW.`{$shadow}` = NEW.`{$column}`";
        }
        $setSql = 'SET ' . implode(', ', $assignments);

        $this->_dropTriggerIfExists($this->insertTrigger);
        $this->_dropTriggerIfExists($this->updateTrigger);

        $insertSql = "CREATE TRIGGER `{$this->insertTrigger}`
            BEFORE INSERT ON `{$this->table}`
            FOR EACH ROW
            {$setSql}";

        $updateSql = "CREATE TRIGGER `{$this->updateTrigger}`
            BEFORE UPDATE ON `{$this->table}`
            FOR EACH ROW
            {$setSql}";

        $insertResult = $this->_runAlter($insertSql);
        if (!$insertResult['success']) {
            echo "Insert trigger unavailable ({$insertResult['message']}). Will use lock+catch-up instead.\n";
            return FALSE;
        }

        $updateResult = $this->_runAlter($updateSql);
        if (!$updateResult['success']) {
            $this->_dropTriggerIfExists($this->insertTrigger);
            echo "Update trigger unavailable ({$updateResult['message']}). Will use lock+catch-up instead.\n";
            return FALSE;
        }

        echo "Dual-write triggers created.\n";
        return TRUE;
    }

    protected function _buildSetSql(array $columns)
    {
        $setParts = array();
        foreach ($columns as $column => $length) {
            $shadow = $this->_shadowName($column);
            $setParts[] = "`{$shadow}` = IF(`{$shadow}` IS NULL, `{$column}`, `{$shadow}`)";
        }
        return implode(",\n", $setParts);
    }

    protected function _addShadowColumns(array $columns)
    {
        $addParts = array();
        foreach ($columns as $column => $length) {
            $shadow = $this->_shadowName($column);
            if ($this->db->field_exists($shadow, $this->table)) {
                echo "Shadow column '{$shadow}' already exists.\n";
                continue;
            }
            $addParts[] = "ADD COLUMN `{$shadow}` TEXT NULL DEFAULT NULL";
        }

        if (empty($addParts)) {
            echo "No shadow columns to add.\n";
            return;
        }

        $columnSql = implode(",\n", $addParts);
        $ok = $this->_alterWithFallback(array(
            'ALGORITHM=INSTANT' => "ALTER TABLE `{$this->table}`\n{$columnSql},\nALGORITHM=INSTANT",
            'ALGORITHM=INPLACE, LOCK=NONE' => "ALTER TABLE `{$this->table}`\n{$columnSql},\nALGORITHM=INPLACE, LOCK=NONE",
            'default ALTER' => "ALTER TABLE `{$this->table}`\n{$columnSql}",
        ));

        if (!$ok) {
            show_error("Failed to add shadow TEXT columns on '{$this->table}'.");
        }
    }

    protected function _backfillShadowColumns(array $columns, $setSql = NULL)
    {
        if ($setSql === NULL) {
            $setSql = $this->_buildSetSql($columns);
        }

        $range = $this->db->query("SELECT MIN(id) AS min_id, MAX(id) AS max_id FROM `{$this->table}`")->row_array();
        if (empty($range) || $range['min_id'] === NULL) {
            echo "Table is empty; nothing to backfill.\n";
            return array('min_id' => NULL, 'max_id' => NULL);
        }

        $minId = (int) $range['min_id'];
        $maxId = (int) $range['max_id'];
        echo "Backfilling ids {$minId}..{$maxId} in batches of {$this->batchSize}...\n";

        $dbDebug = $this->db->db_debug;
        $this->db->db_debug = FALSE;

        for ($start = $minId; $start <= $maxId; $start += $this->batchSize) {
            $end = $start + $this->batchSize - 1;
            $sql = "UPDATE `{$this->table}`
                    SET {$setSql}
                    WHERE `id` BETWEEN {$start} AND {$end}";
            $result = $this->db->query($sql);
            $error = $this->db->error();
            if ($result === FALSE || (int) $error['code'] !== 0) {
                $this->db->db_debug = $dbDebug;
                show_error("Backfill failed for id range {$start}-{$end}: {$error['message']}");
            }
            echo "Backfilled id {$start} - {$end}\n";
        }

        $this->db->db_debug = $dbDebug;
        echo "Backfill complete.\n";
        return array('min_id' => $minId, 'max_id' => $maxId);
    }

    protected function _catchUpRecentRows(array $columns, $startedAt, $maxIdBefore)
    {
        $setParts = array();
        foreach ($columns as $column => $length) {
            $shadow = $this->_shadowName($column);
            $setParts[] = "`{$shadow}` = `{$column}`";
        }
        $setSql = implode(",\n", $setParts);
        $maxIdBefore = (int) $maxIdBefore;

        // Only new ids after migration start (uses PRIMARY KEY; avoids full-table scan).
        // Concurrent updates on existing rows are covered by dual-write triggers when available.
        $sql = "UPDATE `{$this->table}`
                SET {$setSql}
                WHERE `id` > {$maxIdBefore}";
        $result = $this->_runAlter($sql);
        if (!$result['success']) {
            show_error("Recent-row catch-up failed: {$result['message']}");
        }
        echo "Catch-up for ids > {$maxIdBefore} complete (started {$startedAt}).\n";
    }

    protected function _catchUpWithoutTriggers(array $columns, $startedAt, $maxIdBefore)
    {
        // Prefer granting TRIGGER privilege so dual-write covers concurrent UPDATEs.
        echo "WARNING: No triggers — concurrent UPDATEs to existing rows during backfill may be missed.\n";
        echo "Prefer: GRANT TRIGGER ON `{$this->table}` TO current DB user, then re-run.\n";
        echo "Proceeding with double catch-up of new ids + INSTANT swap...\n";
        $this->_catchUpRecentRows($columns, $startedAt, $maxIdBefore);
        $this->_catchUpRecentRows($columns, $startedAt, $maxIdBefore);
        $this->_swapAndDrop($columns, FALSE);
    }

    protected function _swapAndDrop(array $columns, $dropTriggers = TRUE)
    {
        // Critical section: drop triggers, rename columns, drop old VARCHAR columns.
        // Instant metadata ops only.
        if ($dropTriggers) {
            $this->_dropTriggerIfExists($this->insertTrigger);
            $this->_dropTriggerIfExists($this->updateTrigger);
        }

        $renameParts = array();

        foreach ($columns as $column => $length) {
            $shadow = $this->_shadowName($column);
            $old = $this->_oldName($column);

            if (!$this->db->field_exists($column, $this->table) || !$this->db->field_exists($shadow, $this->table)) {
                // Resumable: if already swapped, original may already be TEXT and shadow gone.
                $type = $this->_columnDataType($column);
                if (in_array($type, array('text', 'mediumtext', 'longtext'), TRUE)) {
                    echo "Column '{$column}' already swapped to TEXT.\n";
                    continue;
                }
                show_error("Cannot swap '{$column}': expected live + shadow columns.");
            }

            $renameParts[] = "RENAME COLUMN `{$column}` TO `{$old}`";
            $renameParts[] = "RENAME COLUMN `{$shadow}` TO `{$column}`";
        }

        if (!empty($renameParts)) {
            $renameSql = implode(",\n", $renameParts);
            $ok = $this->_alterWithFallback(array(
                'ALGORITHM=INSTANT' => "ALTER TABLE `{$this->table}`\n{$renameSql},\nALGORITHM=INSTANT",
                'default ALTER' => "ALTER TABLE `{$this->table}`\n{$renameSql}",
            ));
            if (!$ok) {
                show_error("Failed to rename/swap columns on '{$this->table}'.");
            }
            echo "Column names swapped (VARCHAR sidelined, TEXT now live).\n";
        }

        // Refresh drop list from current schema after rename.
        $dropParts = array();
        foreach ($columns as $column => $length) {
            $old = $this->_oldName($column);
            if ($this->db->field_exists($old, $this->table)) {
                $dropParts[] = "DROP COLUMN `{$old}`";
            }
            // Cleanup leftover shadow if swap partially applied on a previous run.
            $shadow = $this->_shadowName($column);
            if ($this->db->field_exists($shadow, $this->table) && $this->_columnDataType($column) === 'text') {
                $dropParts[] = "DROP COLUMN `{$shadow}`";
            }
        }

        if (empty($dropParts)) {
            echo "No old VARCHAR columns left to drop.\n";
            return;
        }

        $dropSql = implode(",\n", $dropParts);
        $ok = $this->_alterWithFallback(array(
            'ALGORITHM=INSTANT' => "ALTER TABLE `{$this->table}`\n{$dropSql},\nALGORITHM=INSTANT",
            'ALGORITHM=INPLACE, LOCK=NONE' => "ALTER TABLE `{$this->table}`\n{$dropSql},\nALGORITHM=INPLACE, LOCK=NONE",
            'default ALTER' => "ALTER TABLE `{$this->table}`\n{$dropSql}",
        ));
        if (!$ok) {
            show_error("Failed to drop old VARCHAR columns on '{$this->table}'.");
        }
        echo "Old VARCHAR columns dropped.\n";
    }

    public function up()
    {
        if (!$this->db->table_exists($this->table)) {
            echo "Table '{$this->table}' does not exist.\n";
            return;
        }

        $this->_disableLongTransaction();

        $columns = $this->_columnsNeedingConversion();
        if (empty($columns)) {
            // Still cleanup leftover migration artifacts if a previous run stopped mid-way.
            $this->_cleanupArtifacts();
            echo "All target columns are already TEXT (or missing). Nothing to convert.\n";
            return;
        }

        echo "Converting " . count($columns) . " column(s) on '{$this->table}' to TEXT (online).\n";

        $this->_addShadowColumns($columns);

        $startedAt = date('Y-m-d H:i:s');
        $maxBefore = $this->db->query("SELECT MAX(id) AS max_id FROM `{$this->table}`")->row_array();
        $maxIdBefore = isset($maxBefore['max_id']) && $maxBefore['max_id'] !== NULL ? (int) $maxBefore['max_id'] : 0;

        $hasTriggers = $this->_createDualWriteTriggers($columns);
        $this->_backfillShadowColumns($columns);

        if ($hasTriggers) {
            $this->_catchUpRecentRows($columns, $startedAt, $maxIdBefore);
            $this->_swapAndDrop($columns, TRUE);
        } else {
            $this->_catchUpWithoutTriggers($columns, $startedAt, $maxIdBefore);
        }

        $this->_cleanupArtifacts();

        echo "Done. Columns are now TEXT without a full-table COPY rebuild.\n";
    }

    protected function _cleanupArtifacts()
    {
        $this->_dropTriggerIfExists($this->insertTrigger);
        $this->_dropTriggerIfExists($this->updateTrigger);

        $dropParts = array();
        foreach ($this->columns as $column => $length) {
            $shadow = $this->_shadowName($column);
            $old = $this->_oldName($column);
            if ($this->db->field_exists($shadow, $this->table)) {
                $dropParts[] = "DROP COLUMN `{$shadow}`";
            }
            if ($this->db->field_exists($old, $this->table)) {
                $dropParts[] = "DROP COLUMN `{$old}`";
            }
        }

        if (empty($dropParts)) {
            return;
        }

        $dropSql = implode(",\n", $dropParts);
        $this->_alterWithFallback(array(
            'ALGORITHM=INSTANT' => "ALTER TABLE `{$this->table}`\n{$dropSql},\nALGORITHM=INSTANT",
            'default ALTER' => "ALTER TABLE `{$this->table}`\n{$dropSql}",
        ));
    }

    public function down()
    {
        if (!$this->db->table_exists($this->table)) {
            echo "Table '{$this->table}' does not exist.\n";
            return;
        }

        $this->_disableLongTransaction();

        // Reverse uses the same online pattern (TEXT -> VARCHAR shadow) to avoid COPY locks.
        $toRevert = array();
        foreach ($this->columns as $column => $length) {
            if (!$this->db->field_exists($column, $this->table)) {
                continue;
            }
            $type = $this->_columnDataType($column);
            if ($type === 'text' || $type === 'mediumtext' || $type === 'longtext') {
                $toRevert[$column] = $length;
            }
        }

        if (empty($toRevert)) {
            echo "No TEXT target columns to revert.\n";
            return;
        }

        echo "Reverting " . count($toRevert) . " column(s) back to VARCHAR (online).\n";
        echo "WARNING: values longer than original VARCHAR lengths will be truncated.\n";

        // Add VARCHAR shadows
        $addParts = array();
        foreach ($toRevert as $column => $length) {
            $shadow = $this->_shadowName($column);
            if ($this->db->field_exists($shadow, $this->table)) {
                continue;
            }
            $addParts[] = "ADD COLUMN `{$shadow}` VARCHAR({$length}) NULL DEFAULT NULL";
        }
        if (!empty($addParts)) {
            $columnSql = implode(",\n", $addParts);
            if (!$this->_alterWithFallback(array(
                'ALGORITHM=INSTANT' => "ALTER TABLE `{$this->table}`\n{$columnSql},\nALGORITHM=INSTANT",
                'ALGORITHM=INPLACE, LOCK=NONE' => "ALTER TABLE `{$this->table}`\n{$columnSql},\nALGORITHM=INPLACE, LOCK=NONE",
                'default ALTER' => "ALTER TABLE `{$this->table}`\n{$columnSql}",
            ))) {
                show_error("Failed to add VARCHAR shadow columns for down().");
            }
        }

        // Dual-write TEXT -> VARCHAR (truncated)
        $assignments = array();
        foreach ($toRevert as $column => $length) {
            $shadow = $this->_shadowName($column);
            $assignments[] = "NEW.`{$shadow}` = LEFT(NEW.`{$column}`, {$length})";
        }
        $setSql = 'SET ' . implode(', ', $assignments);
        $this->_dropTriggerIfExists($this->insertTrigger);
        $this->_dropTriggerIfExists($this->updateTrigger);
        $insertResult = $this->_runAlter("CREATE TRIGGER `{$this->insertTrigger}` BEFORE INSERT ON `{$this->table}` FOR EACH ROW {$setSql}");
        if (!$insertResult['success']) {
            show_error("Failed to create down() insert trigger: {$insertResult['message']}");
        }
        $updateResult = $this->_runAlter("CREATE TRIGGER `{$this->updateTrigger}` BEFORE UPDATE ON `{$this->table}` FOR EACH ROW {$setSql}");
        if (!$updateResult['success']) {
            $this->_dropTriggerIfExists($this->insertTrigger);
            show_error("Failed to create down() update trigger: {$updateResult['message']}");
        }

        // Backfill
        $setParts = array();
        foreach ($toRevert as $column => $length) {
            $shadow = $this->_shadowName($column);
            $setParts[] = "`{$shadow}` = IF(`{$shadow}` IS NULL, LEFT(`{$column}`, {$length}), `{$shadow}`)";
        }
        $setSql = implode(",\n", $setParts);
        $range = $this->db->query("SELECT MIN(id) AS min_id, MAX(id) AS max_id FROM `{$this->table}`")->row_array();
        if (!empty($range) && $range['min_id'] !== NULL) {
            for ($start = (int) $range['min_id']; $start <= (int) $range['max_id']; $start += $this->batchSize) {
                $end = $start + $this->batchSize - 1;
                $this->db->query("UPDATE `{$this->table}` SET {$setSql} WHERE `id` BETWEEN {$start} AND {$end}");
                echo "Down backfill id {$start} - {$end}\n";
            }
        }

        $this->_dropTriggerIfExists($this->insertTrigger);
        $this->_dropTriggerIfExists($this->updateTrigger);

        $renameParts = array();
        foreach ($toRevert as $column => $length) {
            $shadow = $this->_shadowName($column);
            $old = $this->_oldName($column);
            $renameParts[] = "RENAME COLUMN `{$column}` TO `{$old}`";
            $renameParts[] = "RENAME COLUMN `{$shadow}` TO `{$column}`";
        }
        $renameSql = implode(",\n", $renameParts);
        if (!$this->_alterWithFallback(array(
            'ALGORITHM=INSTANT' => "ALTER TABLE `{$this->table}`\n{$renameSql},\nALGORITHM=INSTANT",
            'default ALTER' => "ALTER TABLE `{$this->table}`\n{$renameSql}",
        ))) {
            show_error("Failed to swap columns back to VARCHAR.");
        }

        $dropParts = array();
        foreach ($toRevert as $column => $length) {
            $old = $this->_oldName($column);
            if ($this->db->field_exists($old, $this->table)) {
                $dropParts[] = "DROP COLUMN `{$old}`";
            }
        }
        if (!empty($dropParts)) {
            $dropSql = implode(",\n", $dropParts);
            $this->_alterWithFallback(array(
                'ALGORITHM=INSTANT' => "ALTER TABLE `{$this->table}`\n{$dropSql},\nALGORITHM=INSTANT",
                'default ALTER' => "ALTER TABLE `{$this->table}`\n{$dropSql}",
            ));
        }

        echo "Reverted columns to VARCHAR.\n";
    }
}
