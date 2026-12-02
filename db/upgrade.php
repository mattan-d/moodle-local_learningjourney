<?php

defined('MOODLE_INTERNAL') || die();

/**
 * Upgrade steps for local_learningjourney.
 *
 * @param int $oldversion
 * @return bool
 */
function xmldb_local_learningjourney_upgrade(int $oldversion): bool {
    global $DB;

    $dbman = $DB->get_manager();

    // Ensure 'sent' and 'senttime' fields exist (in case site was installed before they were added).
    if ($oldversion < 2026031601) {
        $table = new xmldb_table('local_learningjourney');

        $fieldsent = new xmldb_field('sent', XMLDB_TYPE_INTEGER, '1', null, XMLDB_NOTNULL, null, '0', 'enabled');
        if (!$dbman->field_exists($table, $fieldsent)) {
            $dbman->add_field($table, $fieldsent);
        }

        $fieldsenttime = new xmldb_field('senttime', XMLDB_TYPE_INTEGER, '10', null, null, null, null, 'sent');
        if (!$dbman->field_exists($table, $fieldsenttime)) {
            $dbman->add_field($table, $fieldsenttime);
        }

        upgrade_plugin_savepoint(true, 2026031601, 'local', 'learningjourney');
    }

    // Add manager-related fields.
    if ($oldversion < 2026031602) {
        $table = new xmldb_table('local_learningjourney');

        $fieldsendmanagers = new xmldb_field('sendmanagers', XMLDB_TYPE_INTEGER, '1', null, XMLDB_NOTNULL, null, '0', 'senttime');
        if (!$dbman->field_exists($table, $fieldsendmanagers)) {
            $dbman->add_field($table, $fieldsendmanagers);
        }

        $fieldmansubject = new xmldb_field('managersubject', XMLDB_TYPE_CHAR, '255', null, null, null, null, 'sendmanagers');
        if (!$dbman->field_exists($table, $fieldmansubject)) {
            $dbman->add_field($table, $fieldmansubject);
        }

        $fieldmanmsg = new xmldb_field('managermessage', XMLDB_TYPE_TEXT, null, null, null, null, null, 'managersubject');
        if (!$dbman->field_exists($table, $fieldmanmsg)) {
            $dbman->add_field($table, $fieldmanmsg);
        }

        upgrade_plugin_savepoint(true, 2026031602, 'local', 'learningjourney');
    }

    // Add targettype field (student/manager) and migrate from sendmanagers.
    if ($oldversion < 2026031603) {
        $table = new xmldb_table('local_learningjourney');

        $fieldtarget = new xmldb_field('targettype', XMLDB_TYPE_CHAR, '20', null, XMLDB_NOTNULL, null, 'student', 'managermessage');
        if (!$dbman->field_exists($table, $fieldtarget)) {
            $dbman->add_field($table, $fieldtarget);
        }

        // Migrate existing records: if sendmanagers = 1 then targettype = 'manager'.
        $DB->execute("UPDATE {local_learningjourney} SET targettype = 'manager' WHERE sendmanagers = 1");

        upgrade_plugin_savepoint(true, 2026031603, 'local', 'learningjourney');
    }

    // Add sentcount field to track how many users received each reminder.
    if ($oldversion < 2026031604) {
        $table = new xmldb_table('local_learningjourney');
        $fieldsentcount = new xmldb_field('sentcount', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0', 'senttime');

        if (!$dbman->field_exists($table, $fieldsentcount)) {
            $dbman->add_field($table, $fieldsentcount);
        }

        upgrade_plugin_savepoint(true, 2026031604, 'local', 'learningjourney');
    }

    // Add cmids field to support multiple activity selection.
    if ($oldversion < 2026031610) {
        $table = new xmldb_table('local_learningjourney');
        $fieldcmids = new xmldb_field('cmids', XMLDB_TYPE_TEXT, null, null, null, null, null, 'cmid');

        if (!$dbman->field_exists($table, $fieldcmids)) {
            $dbman->add_field($table, $fieldcmids);
        }

        // Backfill cmids from legacy cmid so existing reminders keep working.
        $records = $DB->get_records_select('local_learningjourney', 'cmids IS NULL', []);
        foreach ($records as $rec) {
            $cmid = isset($rec->cmid) ? (int)$rec->cmid : 0;
            $DB->set_field('local_learningjourney', 'cmids', json_encode([$cmid]), ['id' => $rec->id]);
        }

        upgrade_plugin_savepoint(true, 2026031610, 'local', 'learningjourney');
    }

    // Track partial send progress so reminders can be emailed in batches of 50.
    if ($oldversion < 2026120202) {
        $table = new xmldb_table('local_learningjourney');
        $fieldsendoffset = new xmldb_field('sendoffset', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0', 'sentcount');
        $fieldsentkeys = new xmldb_field('sentkeys', XMLDB_TYPE_TEXT, null, null, null, null, null, 'sendoffset');

        if (!$dbman->field_exists($table, $fieldsendoffset)) {
            $dbman->add_field($table, $fieldsendoffset);
        }
        if (!$dbman->field_exists($table, $fieldsentkeys)) {
            $dbman->add_field($table, $fieldsentkeys);
        }

        upgrade_plugin_savepoint(true, 2026120202, 'local', 'learningjourney');
    }

    return true;
}

