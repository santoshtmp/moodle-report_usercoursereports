<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

/**
 * Navigation hooks for User Course Reports.
 *
 * @package    report_usercoursereports
 * @copyright  2025 santoshtmp
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

/**
 * Add this report to the course Reports navigation node.
 *
 * @param navigation_node $navigation The course reports navigation node.
 * @param stdClass $course The course.
 * @param context $context The course context.
 * @return void
 */
function report_usercoursereports_extend_navigation_course($navigation, $course, $context) {
    $url = new moodle_url('/report/usercoursereports/index.php', [
        'type' => 'course',
        'id' => $course->id,
    ]);
    $name = get_string('pluginname', 'report_usercoursereports');
    $navigation->add(
        $name,
        $url,
        navigation_node::TYPE_SETTING,
        null,
        'usercoursereports',
        new pix_icon('i/report', '')
    );
}
