<?php
defined('BASEPATH') OR exit('No direct script access allowed');
//@kiran@22082026#passwordHashMigration
class Migration_Migrate_passwords_to_hash extends CI_Migration {

    // Same key/algorithm as Sitefunction::decrypt() - inlined here since no
    // migration in this codebase loads a model via get_instance(), and this
    // migration must remain runnable standalone.
    private $key = "TechFilesKiran#12@4230";

    private function legacyDecrypt($string) {
        $result = '';
        $string = base64_decode($string);
        for ($i = 0; $i < strlen($string); $i++) {
            $char = substr($string, $i, 1);
            $keychar = substr($this->key, ($i % strlen($this->key)) - 1, 1);
            $char = chr(ord($char) - ord($keychar));
            $result .= $char;
        }
        return $result;
    }

    private function isBcryptHash($value) {
        return is_string($value) && preg_match('/^\$2[aby]\$/', $value) === 1;
    }

    public function up() {
        if ($this->db->table_exists('users')) {
            $this->migrateTable('users', 'user_id');
        }
        if ($this->db->table_exists('signup_temp')) {
            $this->migrateTable('signup_temp', 'id');
        }
        if ($this->db->table_exists('user_password_history')) {
            $this->migrateTable('user_password_history', 'id');
        }
    }

    private function migrateTable($table, $pkColumn) {
        $batchSize = 500;
        $lastId = 0;
        $converted = 0;
        $skippedEmpty = 0;
        $skippedAlready = 0;
        $skippedBad = 0;

        while (true) {
            $rows = $this->db->select("$pkColumn, password")
                ->from($table)
                ->where("$pkColumn >", $lastId)
                ->order_by($pkColumn, 'ASC')
                ->limit($batchSize)
                ->get()
                ->result();

            if (empty($rows)) {
                break;
            }

            $this->db->trans_start();

            foreach ($rows as $row) {
                $lastId = $row->$pkColumn;

                if (empty($row->password)) {
                    $skippedEmpty++;
                    continue;
                }

                if ($this->isBcryptHash($row->password)) {
                    $skippedAlready++;
                    continue;
                }

                try {
                    $plain = $this->legacyDecrypt($row->password);
                    $hash = password_hash($plain, PASSWORD_DEFAULT);
                    if ($hash === false) {
                        $skippedBad++;
                        continue;
                    }
                    $this->db->where($pkColumn, $row->$pkColumn)
                        ->update($table, array('password' => $hash));
                    $converted++;
                } catch (Exception $e) {
                    log_message('error', "passwordHashMigration: failed to convert $table.$pkColumn={$row->$pkColumn}: " . $e->getMessage());
                    $skippedBad++;
                }
            }

            $this->db->trans_complete();
        }

        echo "[$table] converted=$converted skipped_empty=$skippedEmpty skipped_already_hashed=$skippedAlready skipped_bad=$skippedBad\n";
    }

    public function down() {
        // Irreversible: original ciphertext is overwritten once hashed.
    }
}
