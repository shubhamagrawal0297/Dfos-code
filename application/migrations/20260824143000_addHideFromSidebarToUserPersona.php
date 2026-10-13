<?php
defined('BASEPATH') OR exit('No direct script access allowed');

//@mitesh@24082026#hideFromSidebar - Add Hide from sidebar controls for Setup Infra, Digital Twin (Man) and Settings
class Migration_AddHideFromSidebarToUserPersona extends CI_Migration {

    public function up() {
        $this->addHideFromSidebarAccess('setup_infra');
        $this->addHideFromSidebarAccess('man_digital_twin');
        $this->addHideFromSidebarAccess('settings', 'Settings');

        $this->db->where('name_slug', 'man_digital_twin');
        $this->db->update('user_persona_screens', array('name' => 'Digital Twin (Man)'));
    }

    public function down() {
        // Add your rollback logic here
    }

    private function addHideFromSidebarAccess($screen_slug, $create_screen_name = null)
    {
        $screen_id = $this->getScreenId($screen_slug, $create_screen_name);
        if (!$screen_id) {
            return;
        }

        $access_slug = $screen_slug . '_hide_from_sidebar';
        $existing = $this->db->get_where('user_persona_access_levels', array('name_slug_access' => $access_slug));
        if ($existing->num_rows() > 0) {
            return;
        }

        $this->db->insert('user_persona_access_levels', array(
            'screen_id' => $screen_id,
            'name' => 'Hide from sidebar',
            'name_slug_access' => $access_slug,
            'created_at' => date('Y-m-d H:i:s'),
        ));
    }

    private function getScreenId($screen_slug, $create_screen_name)
    {
        $screen = $this->db->get_where('user_persona_screens', array('name_slug' => $screen_slug))->row();
        if ($screen) {
            return $screen->id;
        }
        if ($create_screen_name === null) {
            return null;
        }

        $this->db->insert('user_persona_screens', array(
            'name' => $create_screen_name,
            'name_slug' => $screen_slug,
            'created_at' => date('Y-m-d H:i:s'),
        ));
        return $this->db->insert_id();
    }
}
