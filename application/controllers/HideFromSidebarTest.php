<?php
defined('BASEPATH') OR exit('No direct script access allowed');

//@mitesh@24082026#hideFromSidebar - CLI tests for hide-from-sidebar; does not change persona save/load
class HideFromSidebarTest extends CI_Controller
{
    private $testGroupIds = array();
    private $groupA;
    private $groupB;
    private $groupC;
    private $groupD;
    private $groupE;
    private $passCount = 0;
    private $failCount = 0;

    private $screens = array(
        'setup' => array('setup_infra', 'setup_infra_hide_from_sidebar'),
        'twin' => array('man_digital_twin', 'man_digital_twin_hide_from_sidebar'),
        'settings' => array('settings', 'settings_hide_from_sidebar'),
    );

    public function __construct()
    {
        parent::__construct();
        if (php_sapi_name() !== 'cli') {
            show_error('This script can only be accessed via the command line.');
        }
        $this->load->library('unit_test');
        $this->unit->use_strict(TRUE);
    }

    public function index()
    {
        echo "Hide from sidebar — test run\n";
        echo "Business logic under test: isSidebarItemHidden(); getAccessLevelData() must stay unchanged.\n\n";

        try {
            $this->createTestGroups();
            $this->assignGroupControls();
            $this->runNoGroupCases();
            $this->runRoleShortcutCases();
            $this->runGroupIndependenceCases();
            $this->runExistingAddEditCases();
            $this->runUncheckHideCase();
        } catch (Exception $e) {
            echo "ERROR: ".$e->getMessage()."\n";
            $this->failCount++;
        }

        $this->cleanup();
        $this->printSummary();
        exit($this->failCount > 0 ? 1 : 0);
    }

    private function createTestGroups()
    {
        $prefix = '__tc_hide_sidebar_'.time().'_';
        $names = array('A', 'B', 'C', 'D', 'E');
        foreach ($names as $key) {
            $this->db->insert('user_persona_groups', array(
                'name' => $prefix.$key,
                'company_id' => 24,
                'created_at' => CURRENT_DATETIME,
            ));
            $id = $this->db->insert_id();
            $this->testGroupIds[] = $id;
            $this->{'group'.$key} = $id;
        }
        echo "Fixtures: groups A={$this->groupA} B={$this->groupB} C={$this->groupC} D={$this->groupD} E={$this->groupE}\n\n";
    }

    private function assignGroupControls()
    {
        $levels = $this->loadAccessLevelIds();

        // Group A: hide Setup Infra only + keep Add (independence of existing control)
        $this->UserPersona->addAccessLevel($levels['setup_screen'], $this->groupA, $levels['setup_hide']);
        $this->UserPersona->addAccessLevel($levels['setup_screen'], $this->groupA, $levels['setup_add']);

        // Group B: hide Digital Twin only
        $this->UserPersona->addAccessLevel($levels['twin_screen'], $this->groupB, $levels['twin_hide']);
        $this->UserPersona->addAccessLevel($levels['twin_screen'], $this->groupB, $levels['twin_add']);

        // Group C: hide Settings only
        $this->UserPersona->addAccessLevel($levels['settings_screen'], $this->groupC, $levels['settings_hide']);

        // Group D: hide all three
        $this->UserPersona->addAccessLevel($levels['setup_screen'], $this->groupD, $levels['setup_hide']);
        $this->UserPersona->addAccessLevel($levels['twin_screen'], $this->groupD, $levels['twin_hide']);
        $this->UserPersona->addAccessLevel($levels['settings_screen'], $this->groupD, $levels['settings_hide']);

        // Group E: no hide; Add on Setup Infra only
        $this->UserPersona->addAccessLevel($levels['setup_screen'], $this->groupE, $levels['setup_add']);
        $this->UserPersona->addAccessLevel($levels['setup_screen'], $this->groupE, $levels['setup_edit']);

        foreach ($this->testGroupIds as $groupId) {
            $this->UserPersona->deleteCache('access-level-'.$groupId);
        }
    }

    private function loadAccessLevelIds()
    {
        $map = array();
        $slugs = array(
            'setup_hide' => 'setup_infra_hide_from_sidebar',
            'twin_hide' => 'man_digital_twin_hide_from_sidebar',
            'settings_hide' => 'settings_hide_from_sidebar',
            'setup_add' => 'setup_infra_add',
            'setup_edit' => 'setup_infra_edit',
            'twin_add' => 'man_digital_twin_add',
        );
        foreach ($slugs as $key => $slug) {
            $row = $this->db->get_where('user_persona_access_levels', array('name_slug_access' => $slug))->row();
            if (!$row) {
                throw new Exception('Missing access level '.$slug);
            }
            $map[$key] = $row->id;
            if ($key === 'setup_hide' || $key === 'setup_add' || $key === 'setup_edit') {
                $map['setup_screen'] = $row->screen_id;
            }
            if ($key === 'twin_hide' || $key === 'twin_add') {
                $map['twin_screen'] = $row->screen_id;
            }
            if ($key === 'settings_hide') {
                $map['settings_screen'] = $row->screen_id;
            }
        }
        return $map;
    }

    private function runNoGroupCases()
    {
        echo "--- No group assigned ---\n";
        $this->loginAs(5, null, 99);
        $this->assertHide('setup', false, 'TC01 IT admin role 5, no group: Setup Infra stays visible');
        $this->assertHide('twin', false, 'TC02 IT admin role 5, no group: Digital Twin stays visible');
        $this->assertHide('settings', false, 'TC03 IT admin role 5, no group: Settings stays visible');

        $add = $this->UserPersona->getAccessLevelData(array(
            'group_id' => null,
            'screen_slug' => 'setup_infra',
            'access_level_slug' => 'setup_infra_add',
        ));
        $this->assertSame($add, true, 'TC04 No group: existing Add still allowed (getAccessLevelData returns true)');

        $this->loginAs(7, null, 0);
        $this->assertHide('setup', false, 'TC05 IT admin role 7, no group: Setup Infra stays visible');
        $this->assertHide('twin', false, 'TC06 IT admin role 7, no group: Digital Twin stays visible');
        $this->assertHide('settings', false, 'TC07 IT admin role 7, no group: Settings stays visible');
        echo "\n";
    }

    private function runRoleShortcutCases()
    {
        echo "--- Existing role shortcuts (must not change) ---\n";
        $this->loginAs(2, $this->groupD, 137);
        $this->assertHide('setup', false, 'TC08 Company admin never hides Setup Infra even if group D has hide');
        $this->assertHide('twin', false, 'TC09 Company admin never hides Digital Twin even if group D has hide');
        $this->assertHide('settings', false, 'TC10 Company admin never hides Settings even if group D has hide');

        $add = $this->UserPersona->getAccessLevelData(array(
            'group_id' => $this->groupD,
            'screen_slug' => 'setup_infra',
            'access_level_slug' => 'setup_infra_add',
        ));
        $this->assertSame($add, true, 'TC11 Company admin Add still returns true');

        $this->loginAs(3, $this->groupD, 233);
        $this->assertHide('setup', false, 'TC12 Normal user hide flag is not applied as hide (getAccessLevelData is false)');
        echo "\n";
    }

    private function runGroupIndependenceCases()
    {
        echo "--- Group independence ---\n";
        $this->loginAs(5, $this->groupA, 99);
        $this->assertHide('setup', true, 'TC13 Group A: Setup Infra hidden');
        $this->assertHide('twin', false, 'TC14 Group A: Digital Twin still visible');
        $this->assertHide('settings', false, 'TC15 Group A: Settings still visible');

        $this->loginAs(7, $this->groupB, 99);
        $this->assertHide('setup', false, 'TC16 Group B: Setup Infra still visible');
        $this->assertHide('twin', true, 'TC17 Group B: Digital Twin hidden');
        $this->assertHide('settings', false, 'TC18 Group B: Settings still visible');

        $this->loginAs(5, $this->groupC, 99);
        $this->assertHide('setup', false, 'TC19 Group C: Setup Infra still visible');
        $this->assertHide('twin', false, 'TC20 Group C: Digital Twin still visible');
        $this->assertHide('settings', true, 'TC21 Group C: Settings hidden');

        $this->loginAs(5, $this->groupD, 99);
        $this->assertHide('setup', true, 'TC22 Group D: Setup Infra hidden');
        $this->assertHide('twin', true, 'TC23 Group D: Digital Twin hidden');
        $this->assertHide('settings', true, 'TC24 Group D: Settings hidden');

        $this->loginAs(5, $this->groupE, 99);
        $this->assertHide('setup', false, 'TC25 Group E (no hide): Setup Infra visible');
        $this->assertHide('twin', false, 'TC26 Group E (no hide): Digital Twin visible');
        $this->assertHide('settings', false, 'TC27 Group E (no hide): Settings visible');
        echo "\n";
    }

    private function runExistingAddEditCases()
    {
        echo "--- Existing Add/Edit must stay independent of hide ---\n";
        $this->loginAs(5, $this->groupA, 99);
        $addA = $this->UserPersona->getAccessLevelData(array(
            'group_id' => $this->groupA,
            'screen_slug' => 'setup_infra',
            'access_level_slug' => 'setup_infra_add',
        ));
        $this->assertTrue(is_object($addA), 'TC28 Group A hide + Add: Add is still granted (object)');

        $editA = $this->UserPersona->getAccessLevelData(array(
            'group_id' => $this->groupA,
            'screen_slug' => 'setup_infra',
            'access_level_slug' => 'setup_infra_edit',
        ));
        $this->assertTrue($editA === null, 'TC29 Group A: Edit not assigned, still null (not affected by hide)');

        $this->loginAs(5, $this->groupE, 99);
        $addE = $this->UserPersona->getAccessLevelData(array(
            'group_id' => $this->groupE,
            'screen_slug' => 'setup_infra',
            'access_level_slug' => 'setup_infra_add',
        ));
        $editE = $this->UserPersona->getAccessLevelData(array(
            'group_id' => $this->groupE,
            'screen_slug' => 'setup_infra',
            'access_level_slug' => 'setup_infra_edit',
        ));
        $this->assertTrue(is_object($addE), 'TC30 Group E: Add still granted');
        $this->assertTrue(is_object($editE), 'TC31 Group E: Edit still granted');
        $this->assertHide('setup', false, 'TC32 Group E: hide not set, Setup Infra not hidden');
        echo "\n";
    }

    private function runUncheckHideCase()
    {
        echo "--- Uncheck hide restores visibility ---\n";
        $levels = $this->loadAccessLevelIds();
        $this->UserPersona->removeAccessLevel($levels['setup_screen'], $this->groupA, $levels['setup_hide']);
        $this->UserPersona->deleteCache('access-level-'.$this->groupA);

        $this->loginAs(5, $this->groupA, 99);
        $this->assertHide('setup', false, 'TC33 After unchecking hide on Group A, Setup Infra is visible again');

        $addA = $this->UserPersona->getAccessLevelData(array(
            'group_id' => $this->groupA,
            'screen_slug' => 'setup_infra',
            'access_level_slug' => 'setup_infra_add',
        ));
        $this->assertTrue(is_object($addA), 'TC34 After unchecking hide, Add is still granted');
        echo "\n";
    }

    private function loginAs($role, $groupId, $userId)
    {
        $this->session->set_userdata('is_user_logged_in', array(
            'USER_ROLE' => $role,
            'USER_ID' => $userId,
            'group_id' => $groupId,
        ));
    }

    private function assertHide($screenKey, $expected, $title)
    {
        $pair = $this->screens[$screenKey];
        $actual = $this->UserPersona->isSidebarItemHidden($pair[0], $pair[1]);
        $this->assertSame($actual, $expected, $title);
    }

    private function assertTrue($condition, $title)
    {
        $this->assertSame((bool) $condition, true, $title);
    }

    private function assertSame($actual, $expected, $title)
    {
        $ok = ($actual === $expected);
        if ($ok) {
            $this->passCount++;
            echo "PASS  ".$title."\n";
            return;
        }
        $this->failCount++;
        echo "FAIL  ".$title."\n";
        echo "      expected=".var_export($expected, true)." actual=".var_export($actual, true)."\n";
    }

    private function cleanup()
    {
        if (empty($this->testGroupIds)) {
            return;
        }
        $this->db->where_in('group_id', $this->testGroupIds);
        $this->db->delete('user_persona_screen_access');
        $this->db->where_in('id', $this->testGroupIds);
        $this->db->delete('user_persona_groups');
        foreach ($this->testGroupIds as $groupId) {
            $this->UserPersona->deleteCache('access-level-'.$groupId);
        }
        $this->session->unset_userdata('is_user_logged_in');
        echo "Cleanup: removed test groups and access rows.\n";
    }

    private function printSummary()
    {
        $total = $this->passCount + $this->failCount;
        echo "\nResult: {$this->passCount}/{$total} passed";
        if ($this->failCount > 0) {
            echo ", {$this->failCount} failed";
        }
        echo ".\n";
    }
}
